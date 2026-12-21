<?php
require_once __DIR__ . "/verificar-sesion.php";

header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");

require_once __DIR__ . '/../../Controladores/Admin/testimonios.controlador.php';
require_once __DIR__ . '/../../Modelos/testimonios.modelo.php';

class TablaTestimonios{

	/*=============================================
				Tabla Testimonios
	=============================================*/ 

	public function mostrarTabla(){

		$testimonios = ControladorTestimonios::ctrMostrarTestimonios(null, null);

		if(count($testimonios) == 0){

			echo json_encode(array("data" => array()));

			return;

		}

		$datos = array();

		foreach ($testimonios as $key => $value) {

			$reservaUsuario = ControladorTestimonios::ctrMostrarTestimoniosInnerJoin("id_testimonio", $value["id_testimonio"]);

			/*=============================================
								ESTADO
			=============================================*/	

			$idTestimonio = (int)$value["id_testimonio"];

			if($value["aprobado"] == 0){

				$estado = "<button class='btn btn-danger btn-sm btnAprobar' estadoTestimonio='1' idTestimonio='".$idTestimonio."'>APROBAR</button>";

			}else{

				$estado = "<button class='btn btn-success btn-sm btnAprobar' estadoTestimonio='0' idTestimonio='".$idTestimonio."'>APROBADO</button>";
			}

			$datos[] = array(
				($key + 1),
				htmlspecialchars(isset($reservaUsuario["codigo_reserva"]) ? $reservaUsuario["codigo_reserva"] : "", ENT_QUOTES, "UTF-8"),
				htmlspecialchars(isset($reservaUsuario["nombre"]) ? $reservaUsuario["nombre"] : "", ENT_QUOTES, "UTF-8"),
				htmlspecialchars(isset($reservaUsuario["descripcion_reserva"]) ? $reservaUsuario["descripcion_reserva"] : "", ENT_QUOTES, "UTF-8"),
				htmlspecialchars($value["testimonio"], ENT_QUOTES, "UTF-8"),
				$estado,
				htmlspecialchars($value["fecha"], ENT_QUOTES, "UTF-8")
			);

		}

		echo json_encode(array("data" => $datos));

	}

}

/*=============================================
			Tabla Testimonios
============================================*/ 

$tabla = new TablaTestimonios();
$tabla -> mostrarTabla();
