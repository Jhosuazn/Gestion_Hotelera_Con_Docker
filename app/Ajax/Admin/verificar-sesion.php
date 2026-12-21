<?php
require_once __DIR__ . '/../../bootstrap.php';
require_once __DIR__ . '/../../Modelos/administradores.modelo.php';
if (($_SESSION['validarSesionBackend'] ?? '') !== 'ok' || empty($_SESSION['idBackend'])) { Seguridad::abortar(403, 'Inicia sesión en el panel.'); }
$adminActual = ModeloAdministradores::mdlMostrarAdministradores('administradores', 'id', (int)$_SESSION['idBackend']);
if (!$adminActual || (int)$adminActual['estado'] !== 1 || time() - (int)($_SESSION['ultimaActividadBackend'] ?? 0) > 7200 || !hash_equals($_SESSION['firmaAdmin'] ?? '', hash('sha256', $adminActual['password']))) {
	unset($_SESSION['validarSesionBackend'], $_SESSION['idBackend'], $_SESSION['firmaAdmin']);
	Seguridad::abortar(403, 'La sesión del panel venció. Vuelve a ingresar.');
}
$_SESSION['ultimaActividadBackend'] = time();
