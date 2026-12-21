<?php
require_once __DIR__ . '/../Conexion.php';
require_once __DIR__ . '/../Reservas.php';

class ModeloReservas {

	/*=============================================
		DISPONIBILIDAD DE UNA HABITACIÓN (PÚBLICO)
	=============================================*/

	public static function mdlMostrarReservasHabitacion($valor) {
		$stmt = Conexion::conectar()->prepare("SELECT id_habitacion AS id_h, fecha_ingreso, fecha_salida FROM reservas WHERE id_habitacion = ? AND estado_reserva = 'activa' AND estado_pago <> 'rechazado'");
		$stmt->execute(array((int)$valor));
		return $stmt->fetchAll();
	}

	/*=============================================
		MOSTRAR RESERVAS CON USUARIO (ADMINISTRACIÓN)
	=============================================*/

	public static function mdlMostrarReservas($tabla1, $tabla2, $item = null, $valor = null) {
		$sql = 'SELECT r.*, u.nombre, u.email, u.id_u FROM reservas r LEFT JOIN usuarios u ON u.id_u = r.id_usuario';
		$params = array();
		if ($item !== null) {
			if (!in_array($item, array('id_habitacion', 'id_usuario', 'id_reserva'), true)) { return array(); }
			$sql .= " WHERE r.$item = ?"; $params[] = (int)$valor;
		}
		$stmt = Conexion::conectar()->prepare($sql . ' ORDER BY r.id_reserva DESC');
		$stmt->execute($params);
		return $stmt->fetchAll();
	}

	public static function mdlMostrarCodigoReserva($tabla, $valor) {
		$stmt = Conexion::conectar()->prepare('SELECT * FROM reservas WHERE codigo_reserva = ?');
		$stmt->execute(array($valor));
		return $stmt->fetch();
	}

	public static function mdlMostrarReservasUsuario($tabla, $valor) {
		$stmt = Conexion::conectar()->prepare('SELECT * FROM reservas WHERE id_usuario = ? ORDER BY id_reserva DESC');
		$stmt->execute(array((int)$valor));
		return $stmt->fetchAll();
	}

	public static function mdlMostrarTestimonios($tabla1, $tabla2, $tabla3, $tabla4, $item, $valor) {
		$sql = 'SELECT t.id_testimonio, t.testimonio, t.aprobado, u.nombre, u.foto, u.modo FROM testimonios t INNER JOIN usuarios u ON u.id_u = t.id_us';
		if ($item === 'id_hab') {
			$sql .= ' WHERE t.id_hab = ? AND t.aprobado = 1'; $params = array((int)$valor);
		} elseif ($item === 'id_res' && !empty($_SESSION['id'])) {
			$sql .= ' WHERE t.id_res = ? AND t.id_us = ?'; $params = array((int)$valor, (int)$_SESSION['id']);
		} else { return array(); }
		$stmt = Conexion::conectar()->prepare($sql . ' ORDER BY t.id_testimonio DESC');
		$stmt->execute($params);
		return $stmt->fetchAll();
	}

	public static function mdlActualizarTestimonio($tabla, $datos) {
		$stmt = Conexion::conectar()->prepare('UPDATE testimonios SET testimonio = ?, aprobado = 0 WHERE id_testimonio = ? AND id_us = ?');
		$stmt->execute(array($datos['testimonio'], $datos['id_testimonio'], $datos['id_usuario']));
		return $stmt->rowCount() === 1 ? 'ok' : 'error';
	}

	public static function mdlMostrarHabitacionPrecio($tablaH, $tablaC, $id) {
		$stmt = Conexion::conectar()->prepare('SELECT h.*, c.* FROM habitaciones h INNER JOIN categorias c ON h.tipo_h = c.id WHERE h.id_h = ?');
		$stmt->execute(array((int)$id));
		return $stmt->fetch();
	}

	public static function mdlMostrarPlanes($tabla) {
		return Conexion::conectar()->query('SELECT * FROM planes ORDER BY id ASC')->fetchAll();
	}

	/*=============================================
		GESTIÓN ADMINISTRATIVA DE RESERVAS
	=============================================*/

	public static function mdlMostrarReservaPorId($tabla, $id) {
		$stmt = Conexion::conectar()->prepare('SELECT * FROM reservas WHERE id_reserva = ?');
		$stmt->execute(array((int)$id));
		return $stmt->fetch();
	}

	public static function mdlCambiarEstadoPago($tabla, $id, $estado) {
		if (!in_array($estado, array('pagado', 'rechazado'), true)) { return 'error'; }
		return Reservas::modificar((int)$id, $estado === 'pagado' ? 'confirmar' : 'rechazar', array(), (int)($_SESSION['idBackend'] ?? 0));
	}

	public static function mdlContarReservasCruzadasEditando($tabla, $id, $habitacion, $ingreso, $salida) {
		return Reservas::disponible($habitacion, $ingreso, $salida, $id) ? 0 : 1;
	}

	public static function mdlCambiarReserva($tabla, $datos) {
		return Reservas::modificar((int)$datos['id_reserva'], $datos['accion'] ?? 'fechas', $datos, (int)($_SESSION['idBackend'] ?? 0));
	}

}
