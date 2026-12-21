<?php
require_once __DIR__ . "/verificar-admin.php";

header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");

require_once __DIR__ . '/../../Controladores/Admin/reservas.controlador.php';
require_once __DIR__ . '/../../Modelos/reservas.modelo.php';

class TablaReservas{

	/*=============================================
					Tabla Reservas
	=============================================*/ 

	public function mostrarTabla(){

		$reservas = ControladorReservas::ctrMostrarReservas(null, null);

		if(count($reservas) == 0){

			echo json_encode(array("data" => array()));

			return;

		}

		$datos = array();

		foreach ($reservas as $key => $value) {

			$cancelada = $value['estado_reserva'] === 'cancelada';

			$dias = 0;

			if(!$cancelada){

				$fechaIngreso = DateTime::createFromFormat("!Y-m-d", (string)$value["fecha_ingreso"]);
				$fechaSalida  = DateTime::createFromFormat("!Y-m-d", (string)$value["fecha_salida"]);

				if($fechaIngreso && $fechaSalida){

					$dias = $fechaIngreso->diff($fechaSalida)->days;

				}

			}

			$metodo = (isset($value["metodo_pago"]) && $value["metodo_pago"] != "") ? $value["metodo_pago"] : "—";
			$estado = (isset($value["estado_pago"]) && $value["estado_pago"] != "") ? $value["estado_pago"] : "pagado";

			$claseEstado = ($estado === "pagado") ? "success" : (($estado === "pendiente" || $estado === "por confirmar") ? "warning" : "danger");

			$badgeEstado = '<span class="badge badge-'.$claseEstado.'">'.htmlspecialchars($estado, ENT_QUOTES, "UTF-8").'</span>';

			$metodoTexto = htmlspecialchars($metodo, ENT_QUOTES, "UTF-8");

			/*=============================================
						ACCIONES
			=============================================*/

			if($cancelada){

				$acciones = "<button class='btn btn-dark btn-sm'>CANCELADA</button>";

			}else{

				$botonesPago = "";

				if($estado === "pendiente" || strtolower($estado) === "por confirmar"){

					$botonesPago = "<button class='btn btn-success btn-sm confirmarPagoReserva' idReserva='".(int)$value["id_reserva"]."' title='Confirmar pago'><i class='fas fa-check'></i></button><button class='btn btn-outline-danger btn-sm rechazarPagoReserva' idReserva='".(int)$value["id_reserva"]."' title='Rechazar pago'><i class='fas fa-times'></i></button>";

				}

				$descripcionAttr = htmlspecialchars((string)($value["descripcion_reserva"] ?? ""), ENT_QUOTES, "UTF-8");
				$fechaIngresoAttr = htmlspecialchars((string)($value["fecha_ingreso"] ?? ""), ENT_QUOTES, "UTF-8");
				$fechaSalidaAttr = htmlspecialchars((string)($value["fecha_salida"] ?? ""), ENT_QUOTES, "UTF-8");

				$acciones = $botonesPago."
					<button class='btn btn-warning btn-sm editarReserva' data-toggle='modal' data-target='#editarReserva' idReserva='".(int)$value["id_reserva"]."' idHabitacion='".(int)$value["id_habitacion"]."' fechaIngreso='".$fechaIngresoAttr."' fechaSalida='".$fechaSalidaAttr."' descripcion='".$descripcionAttr."' diasReserva='".(int)$dias."'><i class='fas fa-edit text-white'></i></button>
					<button class='btn btn-danger btn-sm eliminarReserva' idReserva='".(int)$value["id_reserva"]."'><i class='fas fa-trash-alt'></i></button>";

			}

			$datos[] = array(
				($key + 1),
				htmlspecialchars((string)$value["codigo_reserva"], ENT_QUOTES, "UTF-8"),
				htmlspecialchars((string)$value["descripcion_reserva"], ENT_QUOTES, "UTF-8"),
				htmlspecialchars((string)($value["nombre"] ?? 'Usuario histórico'), ENT_QUOTES, "UTF-8"),
				"S/ ".number_format((float)$value["pago_reserva"], 2, ".", ","),
				htmlspecialchars((string)$value["numero_transaccion"], ENT_QUOTES, "UTF-8"),
				$metodoTexto." ".$badgeEstado,
				htmlspecialchars(!empty($value["fecha_ingreso"]) ? (string)$value["fecha_ingreso"] : 'Sin fecha histórica', ENT_QUOTES, "UTF-8"),
				htmlspecialchars(!empty($value["fecha_salida"]) ? (string)$value["fecha_salida"] : 'Sin fecha histórica', ENT_QUOTES, "UTF-8"),
				$acciones
			);

		}

		echo json_encode(array("data" => $datos));

	}

}

/*=============================================
				Tabla Reservas
=============================================*/ 

$tabla = new TablaReservas();
$tabla -> mostrarTabla();
