<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../app/Migraciones.php';
try {
	foreach (Migraciones::ejecutar() as $mensaje) { echo $mensaje, PHP_EOL; }
} catch (Throwable $e) { fwrite(STDERR, 'No se pudo completar la migración: ' . $e->getMessage() . PHP_EOL); exit(1); }
