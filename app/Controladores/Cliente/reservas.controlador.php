<?php
require_once __DIR__ . '/../../Reservas.php';

class ControladorReservas {
	public static function ctrMostrarReservas($valor) { return ModeloReservas::mdlMostrarReservasHabitacion($valor); }
	public static function ctrMostrarCodigoReserva($valor) { return ModeloReservas::mdlMostrarCodigoReserva('reservas', $valor); }
	public static function ctrMostrarReservasUsuario($valor) { return ModeloReservas::mdlMostrarReservasUsuario('reservas', $valor); }
	public static function ctrMostrarTestimonios($item, $valor) { return ModeloReservas::mdlMostrarTestimonios('testimonios', 'habitaciones', 'reservas', 'usuarios', $item, $valor); }

	public function ctrActualizarTestimonio() {
		if (!isset($_POST['actualizarTestimonio'])) { return; }
		$id = (int)($_SESSION['id'] ?? 0);
		$texto = trim((string)$_POST['actualizarTestimonio']);
		$ok = $id && $texto !== '' && mb_strlen($texto) <= 2000 && ModeloReservas::mdlActualizarTestimonio('testimonios', array('id_testimonio' => (int)($_POST['idTestimonio'] ?? 0), 'id_usuario' => $id, 'testimonio' => $texto)) === 'ok';
		echo '<div role="alert" class="alert alert-' . ($ok ? 'success' : 'warning') . '">' . ($ok ? 'Testimonio guardado. Se publicará después de su revisión.' : 'No se pudo actualizar. Comprueba que sea tu testimonio y tenga entre 1 y 2000 caracteres.') . '</div>';
	}

	public static function normalizarPlan($plan) {
		if (!is_string($plan)) { return false; }
		if (preg_match('/^plan:[1-9][0-9]*$/D', $plan)) { return $plan; }
		$plan = str_replace(array('á', 'é', 'í', 'ó', 'ú', ' ', '-'), array('a', 'e', 'i', 'o', 'u', '', ''), mb_strtolower(trim($plan)));
		$plan = preg_replace('/^plan/', '', $plan);
		return in_array($plan, array('continental', 'americano', 'romantico', 'lunademiel', 'aventura', 'spa'), true) ? $plan : false;
	}

	public static function ctrPreciosPorPlan($datos) {
		$habitacion = ModeloReservas::mdlMostrarHabitacionPrecio('habitaciones', 'categorias', (int)$datos['id_habitacion']);
		$fecha = DateTimeImmutable::createFromFormat('!Y-m-d', (string)$datos['fecha_ingreso']);
		if (!$habitacion || !$fecha || $fecha->format('Y-m-d') !== $datos['fecha_ingreso']) { return false; }
		$planes = ModeloReservas::mdlMostrarPlanes('planes');
		$mes = (int)$fecha->format('n'); $dia = (int)$fecha->format('j');
		$alta = ($mes === 12 && $dia >= 15) || ($mes === 1 && $dia <= 15) || ($mes === 6 && $dia >= 15) || ($mes === 7 && $dia <= 15);
		$temporada = $alta ? 'alta' : 'baja';
		$americano = (float)$habitacion['americano_' . $temporada];
		$precios = array('continental' => (float)$habitacion['continental_' . $temporada], 'americano' => $americano);
		foreach ($planes as $plan) {
			$precio = $americano + (float)$plan['precio_' . $temporada];
			$precios['plan:' . $plan['id']] = $precio;
			// Compatibilidad con selecciones anteriores; nunca asociar por posición.
			$nombre = self::normalizarPlan($plan['tipo']);
			if (in_array($nombre, array('romantico', 'lunademiel', 'aventura', 'spa'), true)) { $precios[$nombre] = $precio; }
		}
		return $precios;
	}

	public static function ctrCalcularPrecioReserva($datos) {
		if (!Reservas::fechasValidas($datos['fecha_ingreso'] ?? '', $datos['fecha_salida'] ?? '')) { return false; }
		$plan = self::normalizarPlan($datos['plan'] ?? 'continental');
		$personas = (int)($datos['personas'] ?? 2);
		if (!$plan || $personas < 2 || $personas > 5) { return false; }
		$precios = self::ctrPreciosPorPlan($datos);
		if (!$precios || !isset($precios[$plan])) { return false; }
		$dias = (new DateTimeImmutable($datos['fecha_ingreso']))->diff(new DateTimeImmutable($datos['fecha_salida']))->days;
		$base = $precios[$plan];
		return round($base * $dias + $base * (($personas - 2) * 0.25), 2);
	}

	public static function ctrReservaDisponible($datos) { return Reservas::disponible($datos['id_habitacion'], $datos['fecha_ingreso'], $datos['fecha_salida']); }
}
