<?php
require_once __DIR__ . '/../../bootstrap.php';
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../Controladores/Cliente/habitaciones.controlador.php';
require_once __DIR__ . '/../../Modelos/habitaciones.modelo.php';


class AjaxHabitaciones{

	public $ruta;

	public function ajaxTraerHabitacion(){

		$valor = $this->ruta;

		$respuesta = ControladorHabitaciones::ctrMostrarHabitaciones($valor);

		echo json_encode($respuesta);

	}

}

if(isset($_POST["ruta"])){

	$ruta = new AjaxHabitaciones();
	$ruta -> ruta = $_POST["ruta"];
	$ruta -> ajaxTraerHabitacion();

}
