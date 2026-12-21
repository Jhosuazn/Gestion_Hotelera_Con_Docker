<?php
require_once __DIR__ . "/verificar-sesion.php";

header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");

require_once __DIR__ . '/../../Controladores/Admin/recorrido.controlador.php';
require_once __DIR__ . '/../../Modelos/recorrido.modelo.php';

class TablaRecorrido{

	public function mostrarTabla(){

		$recorrido = ControladorRecorrido::ctrMostrarRecorrido(null, null);

		if(count($recorrido) == 0){

			echo json_encode(array("data" => array()));

			return;

		}

		$datos = array();

		foreach ($recorrido as $key => $value) {

			$id = (int)$value["id"];
			$titulo = htmlspecialchars((string)$value["titulo"], ENT_QUOTES, "UTF-8");
			$descripcion = htmlspecialchars((string)$value["descripcion"], ENT_QUOTES, "UTF-8");
			$fotoPeq = htmlspecialchars((string)$value["foto_peq"], ENT_QUOTES, "UTF-8");
			$fotoGrande = htmlspecialchars((string)$value["foto_grande"], ENT_QUOTES, "UTF-8");

			$fotoGrandeHtml = "<img src='".$fotoGrande."' class='img-fluid' alt='".$titulo."'>";
			$fotoPeqHtml = "<img src='".$fotoPeq."' class='img-fluid' alt='".$titulo."'>";

			$acciones = "<div class='btn-group'>"
				."<button class='btn btn-warning btn-sm editarRecorrido' data-toggle='modal' data-target='#editarRecorrido' idRecorrido='".$id."'><i class='fas fa-edit text-white'></i></button>"
				."<button class='btn btn-danger btn-sm eliminarRecorrido' idRecorrido='".$id."' imgGrandeRecorrido='".$fotoGrande."' imgPeqRecorrido='".$fotoPeq."'><i class='fas fa-trash-alt'></i></button>"
				."</div>";

			$datos[] = array(
				($key + 1),
				$titulo,
				$descripcion,
				$fotoGrandeHtml,
				$fotoPeqHtml,
				$acciones
			);

		}

		echo json_encode(array("data" => $datos));

	}

}

$tabla = new TablaRecorrido();
$tabla -> mostrarTabla();
