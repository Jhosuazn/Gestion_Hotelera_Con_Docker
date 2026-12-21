<?php
require_once __DIR__ . "/verificar-admin.php";

require_once __DIR__ . '/../../Controladores/Admin/administradores.controlador.php';
require_once __DIR__ . '/../../Modelos/administradores.modelo.php';

class AjaxAdministradores{

	/*=============================================
			Editar Administrador
	=============================================*/	

	public $idAdministrador;

	public function ajaxMostrarAdministradores(){

		$item = "id";
		$valor = (int)$this->idAdministrador;

		$respuesta = ControladorAdministradores::ctrMostrarAdministradores($item, $valor);

		if($respuesta){

			unset($respuesta["password"]);

		}

		echo json_encode($respuesta);

	}

	/*=============================================
		Activar o desactivar administrador
	=============================================*/	

	public $idAdmin;
	public $estadoAdmin;

	public function ajaxActivarAdministrador(){

		$idAdmin = (int)$this->idAdmin;
		$estadoAdmin = (string)$this->estadoAdmin;

		if($idAdmin <= 0 || !in_array($estadoAdmin, array("0", "1"), true)){

			echo "error";

			return;

		}

		if($idAdmin === 1 && $estadoAdmin === "0"){

			echo "protegido";

			return;

		}

		if(isset($_SESSION["idBackend"]) && $idAdmin === (int)$_SESSION["idBackend"] && $estadoAdmin === "0"){

			echo "protegido";

			return;

		}

		$tabla = "administradores";

		$item1 = "id";
		$valor1 = $idAdmin;

		$item2 = "estado";
		$valor2 = $estadoAdmin;

		$respuesta = ModeloAdministradores::mdlActualizarAdministrador($tabla, $item1, $valor1, $item2, $valor2);

		echo $respuesta;

	}

	/*=============================================
				Eliminar Administrador
	=============================================*/	

	public $idEliminar;

	public function ajaxEliminarAdministrador(){

		$respuesta = ControladorAdministradores::ctrEliminarAdministrador($this->idEliminar);

		echo $respuesta;

	}

}

/*=============================================
			Editar Administrador
=============================================*/
if(isset($_POST["idAdministrador"])){

	$editar = new AjaxAdministradores();
	$editar -> idAdministrador = $_POST["idAdministrador"];
	$editar -> ajaxMostrarAdministradores();

}

/*=============================================
		Activar o desactivar administrador
=============================================*/	

if(isset($_POST["estadoAdmin"])){

	$activarAdmin = new AjaxAdministradores();
	$activarAdmin -> idAdmin = $_POST["idAdmin"];
	$activarAdmin -> estadoAdmin = $_POST["estadoAdmin"];
	$activarAdmin -> ajaxActivarAdministrador();

}

/*=============================================
			Eliminar Administrador
=============================================*/	

if(isset($_POST["idEliminar"])){

	$eliminar = new AjaxAdministradores();
	$eliminar -> idEliminar = $_POST["idEliminar"];
	$eliminar -> ajaxEliminarAdministrador();

}