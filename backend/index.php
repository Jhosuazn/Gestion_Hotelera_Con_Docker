<?php 

	/*=============================================
	BÚFER DE SALIDA
	Permite reenviar cabeceras y regenerar el ID
	de sesión al iniciar sesión (evita fijación de
	sesión), aunque el HTML ya se esté generando.
	=============================================*/
	ob_start();
	require_once __DIR__ . '/../app/bootstrap.php';

	require_once __DIR__ . '/../app/Controladores/Admin/plantilla.controlador.php';
	require_once __DIR__ . '/../app/Controladores/ruta.controlador.php';

	require_once __DIR__ . '/../app/Controladores/Admin/administradores.controlador.php';
	require_once __DIR__ . '/../app/Modelos/administradores.modelo.php';

	require_once __DIR__ . '/../app/Controladores/Admin/banner.controlador.php';
	require_once __DIR__ . '/../app/Modelos/banner.modelo.php';

	require_once __DIR__ . '/../app/Controladores/Admin/planes.controlador.php';
	require_once __DIR__ . '/../app/Modelos/planes.modelo.php';

	require_once __DIR__ . '/../app/Controladores/Admin/categorias.controlador.php';
	require_once __DIR__ . '/../app/Modelos/categorias.modelo.php';

	require_once __DIR__ . '/../app/Controladores/Admin/habitaciones.controlador.php';
	require_once __DIR__ . '/../app/Modelos/habitaciones.modelo.php';

	require_once __DIR__ . '/../app/Controladores/Admin/reservas.controlador.php';
	require_once __DIR__ . '/../app/Modelos/reservas.modelo.php';

	require_once __DIR__ . '/../app/Controladores/Admin/testimonios.controlador.php';
	require_once __DIR__ . '/../app/Modelos/testimonios.modelo.php';

	require_once __DIR__ . '/../app/Controladores/Admin/usuarios.controlador.php';
	require_once __DIR__ . '/../app/Modelos/usuarios.modelo.php';

	require_once __DIR__ . '/../app/Controladores/Admin/recorrido.controlador.php';
	require_once __DIR__ . '/../app/Modelos/recorrido.modelo.php';

	require_once __DIR__ . '/../app/Controladores/Admin/restaurante.controlador.php';
	require_once __DIR__ . '/../app/Modelos/restaurante.modelo.php';

	require_once __DIR__ . '/../app/Controladores/Admin/inicio.controlador.php';
	require_once __DIR__ . '/../app/Modelos/inicio.modelo.php';


	$plantilla = new ControladorPlantilla();
	$plantilla -> ctrPlantilla();
 