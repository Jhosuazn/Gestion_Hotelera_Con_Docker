<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Seguridad.php';
if (PHP_SAPI !== 'cli') {
	set_exception_handler(function (Throwable $error) {
		error_log(get_class($error) . ': ' . $error->getMessage());
		Seguridad::abortar(503, 'El servicio no está disponible en este momento. Inténtalo de nuevo en unos minutos.');
	});
	Seguridad::iniciar();
}
