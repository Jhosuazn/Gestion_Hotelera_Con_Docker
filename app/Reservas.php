<?php
require_once __DIR__ . '/Conexion.php';

class Reservas {
	public static function fechasValidas($ingreso, $salida, $futuras = true) {
		if (!is_string($ingreso) || !is_string($salida)) { return false; }
		$a = DateTimeImmutable::createFromFormat('!Y-m-d', $ingreso);
		$b = DateTimeImmutable::createFromFormat('!Y-m-d', $salida);
		return $a && $b && $a->format('Y-m-d') === $ingreso && $b->format('Y-m-d') === $salida && $b > $a && (!$futuras || $ingreso >= date('Y-m-d')) && $a->diff($b)->days <= 365;
	}

	public static function disponible($habitacion, $ingreso, $salida, $excluir = 0) {
		if (!self::fechasValidas($ingreso, $salida, false)) { return false; }
		$stmt = Conexion::conectar()->prepare("SELECT COUNT(*) FROM reservas WHERE id_habitacion = ? AND id_reserva <> ? AND estado_reserva = 'activa' AND estado_pago <> 'rechazado' AND fecha_ingreso < ? AND fecha_salida > ?");
		$stmt->execute(array($habitacion, $excluir, $salida, $ingreso));
		return (int)$stmt->fetchColumn() === 0;
	}

	private static function bloquearHabitacion($db, $id) {
		$stmt = $db->prepare('SELECT id_h FROM habitaciones WHERE id_h = ? FOR UPDATE');
		$stmt->execute(array($id));
		if (!$stmt->fetchColumn()) { throw new InvalidArgumentException('Habitación no válida.'); }
	}

	private static function evento($db, $id, $accion, $detalle, $admin = null) {
		$stmt = $db->prepare('INSERT INTO reserva_eventos (id_reserva, id_admin, accion, detalle) VALUES (?, ?, ?, ?)');
		$stmt->execute(array($id, $admin, $accion, json_encode($detalle, JSON_UNESCAPED_UNICODE)));
	}

	public static function crear($datos) {
		if (!self::fechasValidas($datos['fecha_ingreso'], $datos['fecha_salida']) || (float)$datos['pago_reserva'] <= 0 || !in_array($datos['estado_pago'], array('pendiente', 'por confirmar'), true)) { return 'error'; }
		$db = Conexion::conectar();
		$db->beginTransaction();
		try {
			self::bloquearHabitacion($db, (int)$datos['id_habitacion']);
			$stmt = $db->prepare('SELECT id_usuario, id_habitacion, fecha_ingreso, fecha_salida FROM reservas WHERE codigo_reserva = ?');
			$stmt->execute(array($datos['codigo_reserva']));
			$existente = $stmt->fetch();
			if ($existente) {
				$misma = (int)$existente['id_usuario'] === (int)$datos['id_usuario'] && (int)$existente['id_habitacion'] === (int)$datos['id_habitacion'] && $existente['fecha_ingreso'] === $datos['fecha_ingreso'] && $existente['fecha_salida'] === $datos['fecha_salida'];
				$db->rollBack(); return $misma ? 'existente' : 'error';
			}
			if (!self::disponible($datos['id_habitacion'], $datos['fecha_ingreso'], $datos['fecha_salida'])) { $db->rollBack(); return 'nodisponible'; }
			$stmt = $db->prepare('INSERT INTO reservas (id_habitacion, id_usuario, pago_reserva, numero_transaccion, codigo_reserva, descripcion_reserva, fecha_ingreso, fecha_salida, metodo_pago, estado_pago, personas, plan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
			$stmt->execute(array($datos['id_habitacion'], $datos['id_usuario'], number_format($datos['pago_reserva'], 2, '.', ''), $datos['numero_transaccion'], $datos['codigo_reserva'], $datos['descripcion_reserva'], $datos['fecha_ingreso'], $datos['fecha_salida'], $datos['metodo_pago'], $datos['estado_pago'], $datos['personas'], $datos['plan']));
			$id = $db->lastInsertId();
			$db->prepare("INSERT INTO testimonios (id_res, id_us, id_hab, testimonio, aprobado) VALUES (?, ?, ?, '', 0)")->execute(array($id, $datos['id_usuario'], $datos['id_habitacion']));
			$db->exec("UPDATE notificaciones SET cantidad = cantidad + 1 WHERE tipo = 'reservas'");
			self::evento($db, $id, 'creada', array('estado_pago' => $datos['estado_pago']));
			$db->commit(); return 'ok';
		} catch (Throwable $e) { if ($db->inTransaction()) { $db->rollBack(); } throw $e; }
	}

	public static function modificar($id, $accion, $datos, $admin) {
		$db = Conexion::conectar();
		$stmt = $db->prepare('SELECT id_habitacion FROM reservas WHERE id_reserva = ?');
		$stmt->execute(array($id));
		$habitacion = $stmt->fetchColumn();
		if (!$habitacion) { return 'error'; }
		$db->beginTransaction();
		try {
			/* Todas las escrituras toman primero el mismo bloqueo de habitación. */
			self::bloquearHabitacion($db, (int)$habitacion);
			$stmt = $db->prepare('SELECT * FROM reservas WHERE id_reserva = ? FOR UPDATE');
			$stmt->execute(array($id));
			$reserva = $stmt->fetch();
			if (!$reserva || $reserva['estado_reserva'] === 'cancelada') { $db->rollBack(); return 'cancelada'; }
			if ($accion === 'fechas') {
				if (!self::fechasValidas($datos['fecha_ingreso'], $datos['fecha_salida'])) { $db->rollBack(); return 'fechas'; }
				if (!self::disponible($habitacion, $datos['fecha_ingreso'], $datos['fecha_salida'], $id)) { $db->rollBack(); return 'nodisponible'; }
				// Una reprogramación mantiene el importe acordado, no hace un nuevo cobro.
				$db->prepare('UPDATE reservas SET fecha_ingreso = ?, fecha_salida = ? WHERE id_reserva = ?')->execute(array($datos['fecha_ingreso'], $datos['fecha_salida'], $id));
				$detalle = array('antes' => array($reserva['fecha_ingreso'], $reserva['fecha_salida']), 'despues' => array($datos['fecha_ingreso'], $datos['fecha_salida']), 'importe_conservado' => $reserva['pago_reserva']);
			} elseif ($accion === 'cancelar') {
				$db->prepare("UPDATE reservas SET estado_reserva = 'cancelada' WHERE id_reserva = ?")->execute(array($id));
				$detalle = array('fechas_conservadas' => true, 'estado_pago' => $reserva['estado_pago']);
			} elseif ($accion === 'confirmar' || $accion === 'rechazar') {
				if ($reserva['estado_pago'] === 'pagado') { $db->rollBack(); return $accion === 'confirmar' ? 'ok' : 'pagada'; }
				if ($accion === 'confirmar' && !self::disponible($habitacion, $reserva['fecha_ingreso'], $reserva['fecha_salida'], $id)) { $db->rollBack(); return 'nodisponible'; }
				$estado = $accion === 'confirmar' ? 'pagado' : 'rechazado';
				$db->prepare('UPDATE reservas SET estado_pago = ?, fecha_pago = ? WHERE id_reserva = ?')->execute(array($estado, $accion === 'confirmar' ? date('Y-m-d H:i:s') : null, $id));
				$detalle = array('antes' => $reserva['estado_pago'], 'despues' => $estado);
			} else { $db->rollBack(); return 'error'; }
			self::evento($db, $id, $accion, $detalle, $admin);
			$db->commit(); return 'ok';
		} catch (Throwable $e) { if ($db->inTransaction()) { $db->rollBack(); } throw $e; }
	}
}
