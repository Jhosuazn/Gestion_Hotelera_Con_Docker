<?php
require_once __DIR__ . "/verificar-sesion.php";

header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");

require_once __DIR__ . '/../../Controladores/Admin/planes.controlador.php';
require_once __DIR__ . '/../../Modelos/planes.modelo.php';

class TablaPlanes{

	public function mostrarTabla(){

		$planes = ControladorPlanes::ctrMostrarPlanes(null, null);

		if(count($planes) == 0){

			echo json_encode(array("data" => array()));

			return;

		}

		$datos = array();

		foreach ($planes as $key => $value) {

			$id = (int)$value["id"];
			$tipo = htmlspecialchars((string)$value["tipo"], ENT_QUOTES, "UTF-8");
			$descripcion = htmlspecialchars((string)$value["descripcion"], ENT_QUOTES, "UTF-8");
			$img = htmlspecialchars((string)$value["img"], ENT_QUOTES, "UTF-8");

			$imagen = "<img src='".$img."' class='img-fluid' alt='".$tipo."'>";

			$acciones = "<div class='btn-group'>"
				."<button class='btn btn-warning btn-sm editarPlan' data-toggle='modal' data-target='#editarPlan' idPlan='".$id."'><i class='fas fa-edit text-white'></i></button>"
				."<button class='btn btn-danger btn-sm eliminarPlan' idPlan='".$id."' imgPlan='".$img."'><i class='fas fa-trash-alt'></i></button>"
				."</div>";

			$datos[] = array(
				($key + 1),
				$tipo,
				$imagen,
				$descripcion,
				"S/ ".number_format((float)$value["precio_alta"], 2, ".", ","),
				"S/ ".number_format((float)$value["precio_baja"], 2, ".", ","),
				$acciones
			);

		}

		echo json_encode(array("data" => $datos));

	}

}

$tabla = new TablaPlanes();
$tabla -> mostrarTabla();
