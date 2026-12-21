<?php
if (PHP_SAPI !== 'cli' || !str_starts_with(getenv('DB_NAME') ?: '', 'killari_test_')) { exit(1); }
require_once __DIR__ . '/../app/Reservas.php';
$datos = json_decode(stream_get_contents(STDIN), true, 512, JSON_THROW_ON_ERROR);
echo Reservas::crear($datos);
