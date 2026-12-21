<?php

/*=============================================
BÚFER DE SALIDA
Permite reenviar cabeceras y regenerar el ID
de sesión al iniciar sesión (evita fijación de
sesión), aunque el HTML ya se esté generando.
=============================================*/
ob_start();
require_once __DIR__ . '/app/bootstrap.php';

require_once __DIR__ . '/app/Controladores/Cliente/plantilla.controlador.php';
require_once __DIR__ . '/app/Controladores/ruta.controlador.php';

require_once __DIR__ . '/app/Controladores/Cliente/banner.controlador.php';
require_once __DIR__ . '/app/Modelos/banner.modelo.php';

require_once __DIR__ . '/app/Controladores/Cliente/planes.controlador.php';
require_once __DIR__ . '/app/Modelos/planes.modelo.php';

require_once __DIR__ . '/app/Controladores/Cliente/categorias.controlador.php';
require_once __DIR__ . '/app/Modelos/categorias.modelo.php';

require_once __DIR__ . '/app/Controladores/Cliente/recorrido.controlador.php';
require_once __DIR__ . '/app/Modelos/recorrido.modelo.php';

require_once __DIR__ . '/app/Controladores/Cliente/restaurante.controlador.php';
require_once __DIR__ . '/app/Modelos/restaurante.modelo.php';

require_once __DIR__ . '/app/Controladores/Cliente/habitaciones.controlador.php';
require_once __DIR__ . '/app/Modelos/habitaciones.modelo.php';

require_once __DIR__ . '/app/Controladores/Cliente/reservas.controlador.php';
require_once __DIR__ . '/app/Modelos/reservas.modelo.php';

require_once __DIR__ . '/app/Controladores/Cliente/usuarios.controlador.php';
require_once __DIR__ . '/app/Modelos/usuarios.modelo.php';

require_once __DIR__ . '/extensiones/vendor/autoload.php';
require_once __DIR__ . '/app/Google.php';

$plantilla = new ControladorPlantilla();
$plantilla -> ctrPlantilla();
