<?php
require_once __DIR__ . '/../../Reservas.php';
require_once __DIR__ . '/../../Correo.php';
require_once __DIR__ . '/../../Modelos/reservas.modelo.php';
require_once __DIR__ . '/reservas.controlador.php';

class ControladorPagos {
	public static function ctrDatosReservaPendiente() {
		$id = (int)($_COOKIE['idHabitacion'] ?? 0);
		$ingreso = $_COOKIE['fechaIngreso'] ?? '';
		$salida = $_COOKIE['fechaSalida'] ?? '';
		$plan = ControladorReservas::normalizarPlan($_COOKIE['planReserva'] ?? 'continental');
		$personas = (int)($_COOKIE['personasReserva'] ?? 2);
		if (!$id || !$plan || $personas < 2 || $personas > 5 || !Reservas::fechasValidas($ingreso, $salida)) { return false; }
		$habitacion = ModeloReservas::mdlMostrarHabitacionPrecio('habitaciones', 'categorias', $id);
		if (!$habitacion) { return false; }
		$datos = array('id_habitacion' => $id, 'fecha_ingreso' => $ingreso, 'fecha_salida' => $salida, 'plan' => $plan, 'personas' => $personas);
		/* Código aleatorio emitido por el servidor y vinculado a esta cuenta y selección. */
		$huella = hash('sha256', json_encode(array($datos, (int)($_SESSION['id'] ?? 0), $_COOKIE['codigoReserva'] ?? '')));
		if (($_SESSION['reservaPendiente']['huella'] ?? '') !== $huella) {
			$_SESSION['reservaPendiente'] = array('huella' => $huella, 'codigo' => strtoupper(bin2hex(random_bytes(12))));
		}
		$datos['codigo_reserva'] = $_SESSION['reservaPendiente']['codigo'];
		$nombrePlan = $plan;
		if (strpos($plan, 'plan:') === 0) {
			$encontrado = false;
			foreach (ModeloReservas::mdlMostrarPlanes('planes') as $opcion) {
				if ($plan === 'plan:' . $opcion['id']) { $nombrePlan = $opcion['tipo']; $encontrado = true; break; }
			}
			if (!$encontrado) { return false; }
		}
		$datos['descripcion'] = $habitacion['tipo'] . ' ' . $habitacion['estilo'] . ' - ' . $nombrePlan . ' - ' . $personas . ' personas';
		$galeria = json_decode($habitacion['galeria'], true);
		$datos['imagen'] = URL_BACKEND . '/' . ($galeria[0] ?? 'vistas/img/usuarios/default/default.png');
		return $datos;
	}

	public static function ctrMontoReserva($reserva) { return ControladorReservas::ctrCalcularPrecioReserva($reserva); }

	private static function rutaQrConfigurada($metodo) {
		return $metodo === 'yape' ? trim((string)YAPE_QR) : ($metodo === 'plin' ? trim((string)PLIN_QR) : '');
	}

	public static function qrDisponible($metodo) {
		$ruta = self::rutaQrConfigurada($metodo);
		if ($ruta === '' || trim((string)PAGO_TELEFONO) === '' || trim((string)PAGO_TITULAR) === '' || !preg_match('~^img/[a-zA-Z0-9_./-]+\.(png|jpg|jpeg|webp)$~D', $ruta)) { return false; }
		$archivo = realpath(RUTA_VISTAS_CLIENTE . '/' . $ruta);
		$base = realpath(RUTA_IMAGENES_CLIENTE) . DIRECTORY_SEPARATOR;
		return $archivo && strncmp($archivo, $base, strlen($base)) === 0 && is_file($archivo);
	}

	/* Un método se habilita si el hotel configuró celular y titular. Con QR
	   válido se muestra el código; si la billetera no tiene QR configurado,
	   se indica el pago directo al celular. */
	public static function metodoDisponible($metodo) {
		if (!in_array($metodo, array('yape', 'plin'), true)) { return false; }
		if (trim((string)PAGO_TELEFONO) === '' || trim((string)PAGO_TITULAR) === '') { return false; }
		if (self::qrDisponible($metodo)) { return true; }
		return self::rutaQrConfigurada($metodo) === '';
	}

	public static function ctrRegistrarReserva($reserva, $monto, $transaccion, $metodo, $estado, $usuario) {
		return Reservas::crear(array(
			'id_habitacion' => $reserva['id_habitacion'], 'id_usuario' => $usuario, 'pago_reserva' => $monto,
			'numero_transaccion' => mb_substr($transaccion, 0, 120), 'codigo_reserva' => $reserva['codigo_reserva'],
			'descripcion_reserva' => $reserva['descripcion'], 'fecha_ingreso' => $reserva['fecha_ingreso'], 'fecha_salida' => $reserva['fecha_salida'],
			'metodo_pago' => $metodo, 'estado_pago' => $estado, 'personas' => $reserva['personas'], 'plan' => $reserva['plan']
		));
	}

	public static function ctrEnviarCorreoReserva($reserva, $monto, $metodo, $estado, $email, $nombre) {
		return Correo::enviar($email, 'Reserva ' . $reserva['codigo_reserva'] . ' — Killari B&B',
			'Hola ' . $nombre . ",\n\nTu reserva " . $reserva['codigo_reserva'] . " está registrada.\n" . $reserva['descripcion'] . "\nIngreso: " . $reserva['fecha_ingreso'] . "\nSalida: " . $reserva['fecha_salida'] . "\nTotal: S/ " . number_format($monto, 2, '.', '') . "\nMétodo: " . $metodo . "\nEstado del pago: " . $estado . "\nLos pagos pendientes requieren confirmación del hotel.");
	}
}
