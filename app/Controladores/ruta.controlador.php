<?php

require_once __DIR__ . '/../../config.php';

class ControladorRuta{

	static public function ctrRuta(){

		return URL_SITIO . "/";

	}

	static public function ctrServidor(){

		return URL_BACKEND . "/";

	}

	static public function ctrRutaBackend(){

		return URL_BACKEND . "/";

	}

}
