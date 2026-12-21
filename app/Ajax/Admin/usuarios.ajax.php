<?php
require_once __DIR__ . "/verificar-admin.php";

require_once __DIR__ . '/../../Controladores/Admin/reservas.controlador.php';
require_once __DIR__ . '/../../Modelos/reservas.modelo.php';

require_once __DIR__ . '/../../Controladores/Admin/testimonios.controlador.php';
require_once __DIR__ . '/../../Modelos/testimonios.modelo.php';

class AjaxUsuarios{

	/*=============================================
			Sumar reservas de usuarioss
	=============================================*/	

	public $idUsuarioR;

	public function ajaxSumarReservas(){

		$respuesta = ControladorReservas::ctrMostrarReservas("id_usuario", $this->idUsuarioR);

		echo json_encode($respuesta);

	}

	/*=============================================
			Sumar testimonios de usuarios
	=============================================*/	

	public $idUsuarioT;

	public function ajaxSumarTestimonios(){

		$respuesta = ControladorTestimonios::ctrMostrarTestimonios("id_us", $this->idUsuarioT);

		echo json_encode($respuesta);

	}

}

/*=============================================
		Sumar reservas de usuarios
=============================================*/	

if(isset($_POST["idUsuarioR"])){

	$sumaReserva = new AjaxUsuarios();
	$sumaReserva -> idUsuarioR = $_POST["idUsuarioR"];
	$sumaReserva -> ajaxSumarReservas();

}

/*=============================================
			Sumar reservas de usuarios
=============================================*/	

if(isset($_POST["idUsuarioT"])){

	$sumaTestimonio = new AjaxUsuarios();
	$sumaTestimonio -> idUsuarioT = $_POST["idUsuarioT"];
	$sumaTestimonio -> ajaxSumarTestimonios();

}