<?php 

if(session_status() === PHP_SESSION_NONE){

	/*=============================================
	COOKIE DE SESIÓN SEGURA
	=============================================*/

	$https = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
		|| (!empty($_SERVER["HTTP_X_FORWARDED_PROTO"]) && strtolower($_SERVER["HTTP_X_FORWARDED_PROTO"]) === "https");

	session_set_cookie_params(array(
		"lifetime" => 0,
		"path"     => "/",
		"httponly" => true,
		"secure"   => $https,
		"samesite" => "Lax"
	));

	session_start();
}

/*=============================================
EXPIRACIÓN DEL PANEL POR INACTIVIDAD (2 HORAS)
=============================================*/

if(isset($_SESSION["validarSesionBackend"]) && $_SESSION["validarSesionBackend"] === "ok"){

	if(isset($_SESSION["ultimaActividadBackend"]) && (time() - (int)$_SESSION["ultimaActividadBackend"]) > 7200){

		$_SESSION = array();

		session_destroy();

	}else{

		$_SESSION["ultimaActividadBackend"] = time();

	}

}

$ruta = ControladorRuta::ctrRuta();
$rutaBackend = ControladorRuta::ctrRutaBackend();

$sesionBackendActiva = isset($_SESSION["validarSesionBackend"]) && $_SESSION["validarSesionBackend"] === "ok";

if($sesionBackendActiva && isset($_SESSION["idBackend"])){

	$admin = ControladorAdministradores::ctrMostrarAdministradores("id", $_SESSION["idBackend"]);

	if(!$admin || (int)$admin["estado"] !== 1 || !hash_equals($_SESSION['firmaAdmin'] ?? '', hash('sha256', $admin['password']))){

		$_SESSION = array();

		session_destroy();

		$sesionBackendActiva = false;

		unset($admin);

	}

}else{

	$sesionBackendActiva = false;

}

?>


<!DOCTYPE html>

<html lang="es">

<head>
	<meta charset="UTF-8">
	<meta name="csrf-token" content="<?php echo htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
  	<meta http-equiv="x-ua-compatible" content="ie=edge">

	<title>Killari B&amp;B | Panel de administración</title>
	<link rel="icon" type="image/svg+xml" href="<?php echo $ruta; ?>vistas/img/favicon-killari.svg">

	<!--=====================================
				VÍNCULOS CSS
	======================================-->
	<!-- Latest compiled and minified CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" >

	<!-- Font Awesome -->
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.10.2/css/all.css" crossorigin="anonymous">

	 <!-- Google Fonts -->
  	<link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:300;400;600;700&family=Sora:wght@300;400;600;700&family=Playfair+Display:wght@500;600;700&family=Great+Vibes&display=swap" rel="stylesheet">

	<!-- Theme style AdmninLTE -->
  	<link rel="stylesheet" href="vistas/css/plugins/adminlte.min.css">

  	<!-- DataTables -->
	<link rel="stylesheet" href="vistas/css/plugins/dataTables.bootstrap4.min.css">	
	<link rel="stylesheet" href="vistas/css/plugins/responsive.bootstrap.min.css">

	<!-- Bootstrap Color Picker -->
	 <link rel="stylesheet" href="vistas/css/plugins/bootstrap-colorpicker.min.css">

	<!-- iCheck -->
  	<link rel="stylesheet" href="vistas/css/plugins/iCheck-flat-blue.css">	

  	<!-- Pano -->
	<link rel="stylesheet" href="vistas/css/plugins/jquery.pano.css">

	<!-- bootstrap datepicker -->
	<link rel="stylesheet" href="vistas/css/plugins/bootstrap-datepicker.standalone.min.css">

	 <!-- fullCalendar -->
	<link rel="stylesheet" href="vistas/css/plugins/fullcalendar.min.css">

	<!-- Morris chart -->
  	<link rel="stylesheet" href="vistas/css/plugins/morris.css">

	<!-- Identidad visual Killari B&B para el panel -->
	<link rel="stylesheet" href="vistas/css/killari-admin.css?v=20261022a">


	<!--=====================================
			VÍNCULOS JAVASCRIPT
	======================================-->

	<!-- jQuery library -->
	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script src="<?php echo $ruta; ?>vistas/js/seguridad.js?v=20261217"></script>

	<!-- Popper JS -->
	<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

	<!-- Latest compiled JavaScript -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
	
	<!-- AdminLTE App -->
	<script src="vistas/js/plugins/adminlte.min.js"></script>

	<!-- DataTables 
	https://datatables.net/-->
  	<script src="vistas/js/plugins/jquery.dataTables.min.js"></script>
  	<script src="vistas/js/plugins/dataTables.bootstrap4.min.js"></script> 
	<script src="vistas/js/plugins/dataTables.responsive.min.js"></script>
  	<script src="vistas/js/plugins/responsive.bootstrap.min.js"></script>	

  	<!-- SWEET ALERT 2 -->	
	<!-- https://sweetalert2.github.io/ -->
	<script src="vistas/js/plugins/sweetalert2.all.js"></script>

	<!-- CKEDITOR -->
	<!-- https://ckeditor.com/ckeditor-5/#classic -->
	<script src="vistas/js/plugins/ckeditor.js"></script>

	<!-- bootstrap color picker 
	https://farbelous.github.io/bootstrap-colorpicker/v2/-->
  	<script src="vistas/js/plugins/bootstrap-colorpicker.min.js"></script>

  	<!-- iCheck -->
	<!-- http://icheck.fronteed.com/ -->
	<script src="vistas/js/plugins/icheck.min.js"></script>

	<!-- Pano -->
	<!-- https://www.jqueryscript.net/other/360-Degree-Panoramic-Image-Viewer-with-jQuery-Pano.html -->
	<script src="vistas/js/plugins/jquery.pano.js"></script>

	<!-- bootstrap datepicker -->
	<!-- https://bootstrap-datepicker.readthedocs.io/en/latest/ -->
	<script src="vistas/js/plugins/bootstrap-datepicker.min.js"></script>

	<!-- fullCalendar -->
	<!-- https://momentjs.com/ -->
	<script src="vistas/js/plugins/moment.js"></script>
	<!-- https://fullcalendar.io/docs/background-events-demo -->	
	<script src="vistas/js/plugins/fullcalendar.min.js"></script>

	<!-- Morris.js charts -->
	<!-- https://morrisjs.github.io/morris.js/ -->
	<script src="vistas/js/plugins/raphael-min.js"></script>
	<script src="vistas/js/plugins/morris.min.js"></script>

	<style>
		
	.fc-today{
		background:rgba(255,255,255,0) !important;
	}

	</style>


</head>

<?php if (!$sesionBackendActiva): 

	include "paginas/login.php";

?>

<?php else: ?>


<body class="hold-transition sidebar-mini kb-admin">

	<div class="wrapper">

		<?php 

			include "paginas/modulos/header.php";

			include "paginas/modulos/menu.php";

		/*=============================================
					Navegación de páginas
		=============================================*/			

			if(isset($_GET["pagina"])){

				if($_GET["pagina"] == "inicio" ||
				 $_GET["pagina"] == "administradores" ||
				   $_GET["pagina"] == "banner" ||
				   $_GET["pagina"] == "planes" ||
				   $_GET["pagina"] == "categorias" ||
				   $_GET["pagina"] == "habitaciones" ||
				   $_GET["pagina"] == "reservas" ||
				   $_GET["pagina"] == "testimonios" ||
				   $_GET["pagina"] == "usuarios" ||
				   $_GET["pagina"] == "recorrido" ||
				   $_GET["pagina"] == "restaurante" ||
				   $_GET["pagina"] == "cerrar-sesion"){
					
					include "paginas/".$_GET["pagina"].".php";

				}else{

				include "paginas/error404.php";

				}
			
			}else{

				include "paginas/inicio.php";

			}

				include "paginas/modulos/footer.php";

		 ?>

	</div>

	<script src="vistas/js/administradores.js"></script>
	<script src="vistas/js/banner.js"></script>
	<script src="vistas/js/planes.js"></script>
	<script src="vistas/js/categorias.js"></script>
	<script src="vistas/js/habitaciones.js"></script>
	<script src="vistas/js/reservas.js"></script>
	<script src="vistas/js/testimonios.js"></script>
	<script src="vistas/js/usuarios.js"></script>
	<script src="vistas/js/recorrido.js"></script>
	<script src="vistas/js/restaurante.js"></script>
	<script src="vistas/js/killari-admin.js?v=20261022a"></script>
	
</body>

<?php endif ?>

</html>
