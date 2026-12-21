<?php
require_once __DIR__ . "/verificar-sesion.php";

header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");

require_once __DIR__ . '/../../Controladores/Admin/banner.controlador.php';
require_once __DIR__ . '/../../Modelos/banner.modelo.php';

class TablaBanner {

	public function mostrarTabla(){

		$banner = ControladorBanner::ctrMostrarBanner(null, null);

		if(count($banner) == 0){

			echo json_encode(array("data" => array()));

			return;

		}

		$datos = array();

		foreach ($banner as $key => $value) {

			$id = (int)$value["id"];
			$img = htmlspecialchars((string)$value["img"], ENT_QUOTES, "UTF-8");

			$imagen = "<img src='".$img."' class='img-fluid' alt='Banner ".$id."'>";

			$acciones = "<div class='btn-group'>"
				."<button class='btn btn-warning btn-sm editarBanner' data-toggle='modal' data-target='#editarBanner' idBanner='".$id."'><i class='fas fa-edit text-white'></i></button>"
				."<button class='btn btn-danger btn-sm eliminarBanner' idBanner='".$id."' rutaBanner='".$img."'><i class='fas fa-trash-alt'></i></button>"
				."</div>";

			$datos[] = array(($key + 1), $imagen, $acciones);

		}

		echo json_encode(array("data" => $datos));

	}

}

$tabla = new TablaBanner();
$tabla -> mostrarTabla();
