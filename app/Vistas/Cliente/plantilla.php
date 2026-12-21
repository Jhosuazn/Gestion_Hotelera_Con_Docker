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

$ruta = ControladorRuta::ctrRuta();
$servidor = ControladorRuta::ctrServidor();

/* URL de la página actual para enlaces internos (#ancla): con <base href="vistas/">
   un href="#..." se resolvería contra /vistas/ y no contra esta página. */
$kbPaginaActual = (isset($_GET["pagina"]) && preg_match('/^[A-Za-z0-9-]+$/', (string)$_GET["pagina"])) ? (string)$_GET["pagina"] : "";
$kbUrlActual = htmlspecialchars($ruta . $kbPaginaActual, ENT_QUOTES, "UTF-8");

?>

<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="csrf-token" content="<?php echo htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8'); ?>">

	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>

	<title>Killari B&B | Ollantaytambo · Cusco · Perú</title>

	<meta name="description" content="Killari B&B en Ollantaytambo, Cusco. Habitaciones con encanto, desayuno andino y experiencias en el Valle Sagrado. Reserva directamente.">
	<meta name="theme-color" content="#07111f">

	<base href="vistas/">

	<link rel="icon" type="image/svg+xml" href="img/favicon-killari.svg">

	<!--=====================================
	VÍNCULOS CSS
	======================================-->

	<!-- Latest compiled and minified CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

	<!-- Font Awesome -->
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">

	<!-- Fuentes: Open Sans y Ubuntu + tipografías premium (Sora / Playfair Display / Great Vibes) -->
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400&family=Ubuntu:wght@300;400;500;700&family=Sora:wght@200;300;400;600;700;800&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Great+Vibes&display=swap" rel="stylesheet">

	<!-- bootstrap datepicker -->
	<link rel="stylesheet" href="css/plugins/bootstrap-datepicker.standalone.min.css">

	<!-- datetimepicker -->
	<link rel="stylesheet" href="css/plugins/jquery.datetimepicker.css">

	<!-- jdSlider -->
	<link rel="stylesheet" href="css/plugins/jquery.jdSlider.css">

	<!-- Pano -->
	<link rel="stylesheet" href="css/plugins/jquery.pano.css">

	 <!-- fullCalendar -->
	<link rel="stylesheet" href="css/plugins/fullcalendar.min.css">

	<!-- Hoja de estilo personalizada -->
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/habitaciones.css">
	<link rel="stylesheet" href="css/reservas.css">
	<link rel="stylesheet" href="css/perfil.css">

	<!-- Tema premium (oscuro · cristal · aurora) — se carga al final a propósito -->
	<link rel="stylesheet" href="css/premium.css?v=20261221a">

	<!-- Identidad visual Killari B&B (adaptación de las referencias aprobadas) -->
	<link rel="stylesheet" href="css/killari.css?v=20261221a">
	<link rel="stylesheet" href="css/asistente.css?v=20261205c">

	<!-- Movimiento: sólo se oculta el contenido si el motor de animaciones
	     está disponible. Si algo falla, el script retira el modo animado
	     y la página se ve igual (sin animaciones). -->
	<script>
		(function(){
			var html = document.documentElement;

			if(!("IntersectionObserver" in window)){ return; }
			if(window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches){ return; }

			html.className += " motion-ready";

			function revisar(){
				if(!window.__motionInit){
					html.className = html.className.replace(/\s*motion-ready\b/, "");
				}
			}

			window.setTimeout(revisar, 1800);
			document.addEventListener("DOMContentLoaded", function(){ window.setTimeout(revisar, 500); });
		})();
	</script>

	<!--=====================================
	VÍNCULOS JAVASCRIPT
	======================================-->

	<!-- jQuery library -->
	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script src="js/seguridad.js?v=20261217"></script>

	<!-- Popper JS -->
	<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

	<!-- Latest compiled JavaScript -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

	<!-- bootstrap datepicker -->
	<!-- https://bootstrap-datepicker.readthedocs.io/en/latest/ -->
	<script src="js/plugins/bootstrap-datepicker.min.js"></script>

	<!-- datetimepicker -->
	<!-- https://xdsoft.net/jqplugins/datetimepicker/ -->
	<script src="js/plugins/jquery.datetimepicker.full.min.js"></script>

	<!-- https://easings.net/es# -->
	<script src="js/plugins/jquery.easing.js"></script>

	<!-- https://markgoodyear.com/labs/scrollup/ -->
	<script src="js/plugins/scrollUP.js"></script>

	<!-- jdSlider -->
	<!-- https://www.jqueryscript.net/slider/Carousel-Slideshow-jdSlider.html -->
	<script src="js/plugins/jquery.jdSlider-latest.js"></script>

	<!-- Pano -->
	<!-- https://www.jqueryscript.net/other/360-Degree-Panoramic-Image-Viewer-with-jQuery-Pano.html -->
	<script src="js/plugins/jquery.pano.js"></script>

	<!-- fullCalendar -->
	<!-- https://momentjs.com/ -->
	<script src="js/plugins/moment.js"></script>
	<!-- https://fullcalendar.io/docs/background-events-demo -->	
	<script src="js/plugins/fullcalendar.min.js"></script>

	<!-- JQUERY NUMBER -->	
	<!-- https://plugins.jquery.com/df-number-format/ -->
	<script src="js/plugins/jquerynumber.js"></script>

	<!-- SWEET ALERT 2 -->	
	<!-- https://sweetalert2.github.io/ -->
	<script src="js/plugins/sweetalert2.all.js"></script>


</head>
<body class="kb-site <?php echo isset($_GET["pagina"]) ? 'kb-inner' : 'kb-home'; ?>">

<!--=====================================
FONDO AMBIENTAL (aurora · rejilla · grano)
======================================-->

<div class="ambient" aria-hidden="true">
	<span class="orb orb-1"></span>
	<span class="orb orb-2"></span>
	<span class="orb orb-3"></span>
	<span class="grid-lines"></span>
	<span class="grain"></span>
</div>

<!--=====================================
PANTALLA DE CARGA (se oculta sola)
======================================-->

<div class="preloader" aria-hidden="true">
	<span class="preloader-mark">KILLARI B&amp;B</span>
	<span class="preloader-bar"></span>
	<span class="preloader-text">Ollantaytambo · Cusco · Perú</span>
</div>

<!--=====================================
PROGRESO DE LECTURA
======================================-->

<div class="scroll-progress" aria-hidden="true"><span></span></div>

<?php

include "paginas/modulos/header.php";
include "paginas/modulos/modal.php";

/*=============================================
PÁGINAS
=============================================*/

if(isset($_GET["pagina"])){

	$rutasCategorias = ControladorCategorias::ctrMostrarCategorias();

	$validarRuta = "";

	foreach ($rutasCategorias as $key => $value) {

		if($_GET["pagina"] == $value["ruta"]){

			$validarRuta = "habitaciones";

		}
		
	}

	/*=============================================
	VALIDAR CORREO
	=============================================*/


	/*=============================================
	LISTA BLANCA DE PÁGINAS INTERNAS
	=============================================*/

	if (in_array($_GET['pagina'], array('verificar-cuenta', 'recuperar-cuenta'), true)) {
		include 'paginas/cuenta.php';
	}else if($_GET["pagina"] == "reservas" || $_GET["pagina"] == "perfil" || $_GET["pagina"] == "salir"){

		include "paginas/".$_GET["pagina"].".php";
		
	}else if($validarRuta != ""){

		include "paginas/habitaciones.php";

	}else{

		echo '<script>

		window.location = "'.$ruta.'";

		</script>';
	}

}else{

	include "paginas/inicio.php";

}


/*=============================================
PÁGINAS
=============================================*/


include "paginas/modulos/footer.php";
include "paginas/modulos/asistente.php";



?>


<input type="hidden" value="<?php echo $ruta; ?>" id="urlPrincipal">
<input type="hidden" value="<?php echo $servidor; ?>" id="urlServidor">

<script src="js/plantilla.js?v=20261221"></script>
<script src="js/menu.js"></script>
<script src="js/idiomas.js"></script>
<script src="js/habitaciones.js?v=20261020a"></script>
<script src="js/reservas.js?v=20261020b"></script>
<script src="js/pagos.js"></script>
<script src="js/usuarios.js?v=20261218a"></script>

<!-- Motor de movimiento (revelados, contadores, inclinación 3D, parallax) -->
<script src="js/motion.js?v=20261020a"></script>

<!-- Interacciones de la identidad Killari B&B (solo interfaz) -->
<script src="js/killari.js?v=20261024b"></script>
<script src="js/asistente.js?v=20261205e"></script>

	
</body>
</html>
