<?php

class ControladorReservas{

		/*=============================================
	MOSTRAR USUARIOS-RESERVAS CON INNER JOINs
	=============================================*/

	static public function ctrMostrarReservas($item, $valor){

		$tabla1 = "usuarios";
		$tabla2 = "reservas";

		$respuesta = ModeloReservas::mdlMostrarReservas($tabla1, $tabla2, $item, $valor);

		return $respuesta;

	}

	/*=============================================
			MOSTRAR UNA RESERVA POR ID
	=============================================*/

	static public function ctrMostrarReservaPorId($id){

		return ModeloReservas::mdlMostrarReservaPorId("reservas", $id);

	}

	/*=============================================
			CAMBIAR EL ESTADO DEL PAGO
	=============================================*/

	static public function ctrCambiarEstadoPago($id, $estado){

		$permitidos = array("pendiente", "por confirmar", "pagado", "rechazado");

		if(!in_array($estado, $permitidos, true)){

			return "error";

		}

		return ModeloReservas::mdlCambiarEstadoPago("reservas", $id, $estado);

	}

	/*=============================================
		DISPONIBILIDAD AL EDITAR UNA RESERVA
	=============================================*/

	static public function ctrReservaDisponibleEditando($datos){

		$cruce = ModeloReservas::mdlContarReservasCruzadasEditando(
			"reservas",
			$datos["id_reserva"],
			$datos["id_habitacion"],
			$datos["fecha_ingreso"],
			$datos["fecha_salida"]
		);

		return $cruce == 0;

	}

	/*=============================================
				Cambiar Reserva
	=============================================*/

	static public function ctrCambiarReserva($datos){

		$tabla = "reservas";

		$respuesta = ModeloReservas::mdlCambiarReserva($tabla, $datos);

		return $respuesta;

	}

}