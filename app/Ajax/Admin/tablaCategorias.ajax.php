<?php
require_once __DIR__ . "/verificar-sesion.php";

header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");

require_once __DIR__ . '/../../Controladores/Admin/categorias.controlador.php';
require_once __DIR__ . '/../../Modelos/categorias.modelo.php';

class TablaCategorias{

	public function mostrarTabla(){

		$categorias = ControladorCategorias::ctrMostrarCategorias(null, null);

		if(count($categorias) == 0){

			echo json_encode(array("data" => array()));

			return;

		}

		$datos = array();

		foreach ($categorias as $key => $value) {

			$id = (int)$value["id"];
			$ruta = htmlspecialchars((string)$value["ruta"], ENT_QUOTES, "UTF-8");
			$tipo = htmlspecialchars((string)$value["tipo"], ENT_QUOTES, "UTF-8");
			$descripcion = htmlspecialchars((string)$value["descripcion"], ENT_QUOTES, "UTF-8");
			$img = htmlspecialchars((string)$value["img"], ENT_QUOTES, "UTF-8");

			$color = (string)$value["color"];

			if(!preg_match('/^(#[0-9a-fA-F]{3,8}|[a-zA-Z]+)$/', $color)){

				$color = "#6c757d";

			}

			$colorHtml = "<i style='color:".htmlspecialchars($color, ENT_QUOTES, "UTF-8")."' class='fas fa-square'></i>";
			$imagenHtml = "<img src='".$img."' class='img-fluid' alt='".$tipo."'>";

			$caracteristicas = "";
			$jsonIncluye = json_decode((string)$value["incluye"], true);

			if(is_array($jsonIncluye)){

				foreach ($jsonIncluye as $indice => $valor) {

					if(!is_array($valor)){

						continue;

					}

					$icono = isset($valor["icono"]) ? (string)$valor["icono"] : "";
					$item = isset($valor["item"]) ? (string)$valor["item"] : "";

					if(!preg_match('/^[a-zA-Z0-9 _-]+$/', $icono)){

						$icono = "fas fa-check";

					}

					$caracteristicas .= "<div class='badge badge-secondary mx-1'><i class='".htmlspecialchars($icono, ENT_QUOTES, "UTF-8")."'></i> ".htmlspecialchars($item, ENT_QUOTES, "UTF-8")."</div>";

				}

			}

			$acciones = "<div class='btn-group'>"
				."<button class='btn btn-warning btn-sm editarCategoria' data-toggle='modal' data-target='#editarCategoria' idCategoria='".$id."'><i class='fas fa-edit text-white'></i></button>"
				."<button class='btn btn-danger btn-sm eliminarCategoria' idCategoria='".$id."' imgCategoria='".$img."' tipoCategoria='".$tipo."'><i class='fas fa-trash-alt'></i></button>"
				."</div>";

			$datos[] = array(
				($key + 1),
				$ruta,
				$colorHtml,
				$tipo,
				$imagenHtml,
				$descripcion,
				$caracteristicas,
				"S/ ".number_format((float)$value["continental_alta"], 2, ".", ","),
				"S/ ".number_format((float)$value["continental_baja"], 2, ".", ","),
				"S/ ".number_format((float)$value["americano_alta"], 2, ".", ","),
				"S/ ".number_format((float)$value["americano_baja"], 2, ".", ","),
				$acciones
			);

		}

		echo json_encode(array("data" => $datos));

	}

}

$tabla = new TablaCategorias();
$tabla -> mostrarTabla();
