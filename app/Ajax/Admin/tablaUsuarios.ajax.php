<?php
require_once __DIR__ . "/verificar-admin.php"; 

header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");

require_once __DIR__ . '/../../Controladores/Admin/usuarios.controlador.php';
require_once __DIR__ . '/../../Modelos/usuarios.modelo.php';

class TablaUsuarios{

	/*=============================================
				Tabla Usuarios
	=============================================*/ 

	public function mostrarTabla(){

		$usuarios = ControladorUsuarios::ctrMostrarUsuarios(null, null);

		if(count($usuarios) == 0){

			echo json_encode(array("data" => array()));

			return;

		}

		$datos = array();

		foreach ($usuarios as $key => $value) {

			/*=============================================
			IMAGEN
			=============================================*/	

			if($value["foto"] != ""){

				$foto = "<img src='".htmlspecialchars($value["foto"], ENT_QUOTES, "UTF-8")."' class='rounded-circle' width='50px'>";

			}else{

				$foto = "<img src='vistas/img/usuarios/default/default.png' class='rounded-circle' width='50px'>";
			}

			/*=============================================
			CANTIDAD DE RESERVAS Y TESTIMONIOS
			=============================================*/	

			$idUsuario = (int)$value["id_u"];

			$reservas = "<div class='sumarReservas' idUsuario='".$idUsuario."'>0</div>";
			$testimonios = "<div class='sumarTestimonios' idUsuario='".$idUsuario."'>0</div>";

			$datos[] = array(
				($key + 1),
				$foto,
				htmlspecialchars($value["nombre"], ENT_QUOTES, "UTF-8"),
				htmlspecialchars($value["email"], ENT_QUOTES, "UTF-8"),
				$reservas,
				$testimonios
			);

		}

		echo json_encode(array("data" => $datos));

	}

}

/*=============================================
				Tabla Usuarios
============================================*/ 

$tabla = new TablaUsuarios();
$tabla -> mostrarTabla();
