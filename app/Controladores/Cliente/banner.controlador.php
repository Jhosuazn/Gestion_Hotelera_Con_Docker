<?php

Class ControladorBanner{

	/*=============================================
	Mostrar banner
	=============================================*/

	static public function ctrMostrarBanner(){

		$tabla = "banner";

		$respuesta = ModeloBanner::mdlMostrarBanner($tabla, null, null, null);

		return $respuesta;

	}

}