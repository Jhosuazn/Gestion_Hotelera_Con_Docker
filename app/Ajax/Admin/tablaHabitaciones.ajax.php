<?php
require_once __DIR__ . "/verificar-sesion.php";

header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");

require_once __DIR__ . '/../../Controladores/Admin/habitaciones.controlador.php';
require_once __DIR__ . '/../../Modelos/habitaciones.modelo.php';

class TablaHabitaciones{

	public function mostrarTabla(){

		$habitaciones = ControladorHabitaciones::ctrMostrarHabitaciones(null);

		if(count($habitaciones) == 0){

			echo json_encode(array("data" => array()));

			return;

		}

		$datos = array();

		foreach ($habitaciones as $key => $value) {

			$id = (int)$value["id_h"];
			$tipo = htmlspecialchars((string)$value["tipo"], ENT_QUOTES, "UTF-8");
			$estilo = htmlspecialchars((string)$value["estilo"], ENT_QUOTES, "UTF-8");

			$acciones = "<a href='index.php?pagina=habitaciones&id_h=".$id."' class='btn btn-success'><i class='far fa-eye'></i></a>";

			$datos[] = array(($key + 1), $tipo, $estilo, $acciones);

		}

		echo json_encode(array("data" => $datos));

	}

}

$tabla = new TablaHabitaciones();
$tabla -> mostrarTabla();
