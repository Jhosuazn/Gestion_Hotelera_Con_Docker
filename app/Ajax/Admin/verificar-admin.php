<?php
/*=============================================
PROTECCIÓN DE ENDPOINTS EXCLUSIVOS DE ADMINISTRADOR
=============================================
Requiere sesión iniciada y perfil "Administrador".
Se usa en reservas, usuarios y administradores.
=============================================*/

require_once __DIR__ . "/verificar-sesion.php";
require_once __DIR__ . "/../../Modelos/administradores.modelo.php";

$idAdminActual = isset($_SESSION["idBackend"]) ? (int)$_SESSION["idBackend"] : 0;

$adminActual = $idAdminActual > 0
	? ModeloAdministradores::mdlMostrarAdministradores("administradores", "id", $idAdminActual)
	: false;

if(!$adminActual || $adminActual["perfil"] !== "Administrador" || (int)$adminActual["estado"] !== 1){

	http_response_code(403);

	header("Content-Type: application/json; charset=utf-8");

	echo json_encode(array("error" => "No autorizado"));

	exit;

}
