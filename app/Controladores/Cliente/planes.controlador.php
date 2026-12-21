<?php

Class ControladorPlanes{

	/*=============================================
	Mostrar Planes
	=============================================*/

	static public function ctrMostrarPlanes(){

		$tabla = "planes";

		$respuesta = ModeloPlanes::mdlMostrarPlanes($tabla, null, null, 4);

		return $respuesta;

	}

}