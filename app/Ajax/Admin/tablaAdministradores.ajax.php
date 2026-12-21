<?php
require_once __DIR__ . "/verificar-admin.php"; 

header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");


require_once __DIR__ . '/../../Controladores/Admin/administradores.controlador.php';
require_once __DIR__ . '/../../Modelos/administradores.modelo.php';

class TablaAdmin{

	/*=============================================
					Tabla Administradores
	=============================================*/ 

	public function mostrarTabla(){

		$respuesta = ControladorAdministradores::ctrMostrarAdministradores(null, null);

		if(count($respuesta) == 0){

			echo json_encode(array("data" => array()));

			return;

		}

		$datos = array();
		$adminActual = isset($_SESSION["idBackend"]) ? (int)$_SESSION["idBackend"] : 0;

		foreach ($respuesta as $key => $value) {

			$idAdmin = (int)$value["id"];

			if($idAdmin != 1){

				if($value["estado"] == 0){

					$estado = "<button class='btn btn-dark btn-sm btnActivar' estadoAdmin='1' idAdmin='".$idAdmin."'>DESACTIVADO</button>";

				}else{

					$estado = "<button class='btn btn-info btn-sm btnActivar' estadoAdmin='0' idAdmin='".$idAdmin."'>ACTIVADO</button>";
				}

			}else{

				$estado = "<button class='btn btn-info btn-sm'>ACTIVADO</button>";
			}

			$acciones = "<div class='btn-group'><button class='btn btn-warning btn-sm editarAdministrador' data-toggle='modal' data-target='#editarAdministrador' idAdministrador='".$idAdmin."'><i class='fas fa-edit text-white'></i></button>";

			if($idAdmin !== 1 && $idAdmin !== $adminActual){

				$acciones .= "<button class='btn btn-danger btn-sm eliminarAdministrador' idAdministrador='".$idAdmin."'><i class='fas fa-trash-alt'></i></button>";

			}

			$acciones .= "</div>";

			$datos[] = array(
				($key + 1),
				htmlspecialchars($value["nombre"], ENT_QUOTES, "UTF-8"),
				htmlspecialchars($value["usuario"], ENT_QUOTES, "UTF-8"),
				htmlspecialchars($value["perfil"], ENT_QUOTES, "UTF-8"),
				$estado,
				$acciones
			);

		}

		echo json_encode(array("data" => $datos));

	}

}


/*=============================================
		Tabla Administradores
=============================================*/ 

$tabla = new TablaAdmin();
$tabla -> mostrarTabla();
