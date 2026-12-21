<?php
require_once __DIR__ . "/verificar-sesion.php";

header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");

require_once __DIR__ . '/../../Controladores/Admin/restaurante.controlador.php';
require_once __DIR__ . '/../../Modelos/restaurante.modelo.php';

class TablaRestaurante{

	public function mostrarTabla(){

		$restaurante = ControladorRestaurante::ctrMostrarRestaurante(null, null);

		if(count($restaurante) == 0){

			echo json_encode(array("data" => array()));

			return;

		}

		$datos = array();

		foreach ($restaurante as $key => $value) {

			$id = (int)$value["id"];
			$descripcion = htmlspecialchars((string)$value["descripcion"], ENT_QUOTES, "UTF-8");
			$img = htmlspecialchars((string)$value["img"], ENT_QUOTES, "UTF-8");

			$imagen = "<img src='".$img."' class='img-fluid rounded-circle' width='100px' alt='".$descripcion."'>";

			$acciones = "<div class='btn-group'>"
				."<button class='btn btn-warning btn-sm editarRestaurante' data-toggle='modal' data-target='#editarRestaurante' idRestaurante='".$id."'><i class='fas fa-edit text-white'></i></button>"
				."<button class='btn btn-danger btn-sm eliminarRestaurante' idRestaurante='".$id."' imgRestaurante='".$img."'><i class='fas fa-trash-alt'></i></button>"
				."</div>";

			$datos[] = array(($key + 1), $imagen, $descripcion, $acciones);

		}

		echo json_encode(array("data" => $datos));

	}

}

$tabla = new TablaRestaurante();
$tabla -> mostrarTabla();
