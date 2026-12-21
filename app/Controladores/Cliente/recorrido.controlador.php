<?php

Class ControladorRecorrido{

	/*=============================================
	Mostrar Recorrido
	=============================================*/

	static public function ctrMostrarRecorrido(){

		$tabla = "recorrido";

		$respuesta = ModeloRecorrido::mdlMostrarRecorrido($tabla, null, null, 'ASC');

		return $respuesta;

	}

}