<?php

class ControladorInicio{

	/*=============================================
				SUMAR VENTAS
	=============================================*/

	static public function ctrSumarVentas(){

		$tabla = "reservas";

		$respuesta = ModeloInicio::mdlSumarVentas($tabla);
		
		return $respuesta;

	}	

	/*=============================================
					MEJOR HABITACIÓN
	=============================================*/

	static public function ctrMejorHabitacion(){

		$tabla = "reservas";

		$respuesta = ModeloInicio::mdlMejorHabitacion($tabla);
		
		return $respuesta;

	}	

	/*=============================================
					PEOR HABITACIÓN
	=============================================*/

	static public function ctrPeorHabitacion(){

		$tabla = "reservas";

		$respuesta = ModeloInicio::mdlPeorHabitacion($tabla);
		
		return $respuesta;

	}	

	/*=============================================
	TRAER FOTO HABITACIÓN
	=============================================*/

	static public function ctrTraerFotoHabitacion($valor){

		$tabla1 = "reservas";
		$tabla2 = "habitaciones";

		$respuesta = ModeloInicio::mdlTraerFotoHabitacion($tabla1, $tabla2, $valor);
		
		return $respuesta;

	}	

	/*=============================================
	Mostrar notificaciones
	=============================================*/

	static public function ctrMostrarNotificaciones(){

		$tabla = "notificaciones";

		$respuesta = ModeloInicio::mdlMostrarNotificaciones($tabla);
		
		return $respuesta;

	}	

	/*=============================================
	Actualizar notificaciones
	=============================================*/

	static public function ctrActualizarNotificaciones($tipo, $cantidad){

		$tabla = "notificaciones";

		$respuesta = ModeloInicio::mdlActualizarNotificaciones($tabla, $tipo, $cantidad);
		
		return $respuesta;

	}	

	/*=============================================
			RESUMEN REAL DEL DASHBOARD
	=============================================*/

	static public function ctrResumenDashboard(){

		$resumen = ModeloInicio::mdlResumenDashboard();

		if(!$resumen){

			$resumen = array(
				"total_habitaciones" => 0,
				"habitaciones_ocupadas" => 0,
				"reservas_hoy" => 0,
				"ingresos_hoy" => 0,
				"checkins_hoy" => 0,
				"checkouts_hoy" => 0,
				"total_usuarios" => 0
			);

		}

		$activas = ModeloInicio::mdlReservasActivasHoy();

		$huespedes = 0;

		foreach ($activas as $reserva) {

			if (!empty($reserva['personas'])) {
				$huespedes += (int)$reserva['personas'];
			} elseif (preg_match('/(\d+)\s*personas?/iu', (string)$reserva["descripcion_reserva"], $coincidencia)) {
				$huespedes += (int)$coincidencia[1];
			}

		}

		$totalHabitaciones = (int)$resumen["total_habitaciones"];
		$ocupadas = (int)$resumen["habitaciones_ocupadas"];

		$resumen["huespedes_en_casa"] = $huespedes;
		$resumen["ocupacion_pct"] = ($totalHabitaciones > 0)
			? round(($ocupadas / $totalHabitaciones) * 100, 1)
			: 0;

		return $resumen;

	}

	/*=============================================
			ESTADO REAL DE HABITACIONES
	=============================================*/

	static public function ctrEstadoHabitaciones(){

		$respuesta = ModeloInicio::mdlEstadoHabitaciones();

		return $respuesta ? $respuesta : array();

	}

	/*=============================================
			ACTIVIDAD RECIENTE
	=============================================*/

	static public function ctrActividadReciente(){

		$respuesta = ModeloInicio::mdlActividadReciente();

		return $respuesta ? $respuesta : array();

	}


}
