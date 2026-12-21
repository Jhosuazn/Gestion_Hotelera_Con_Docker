<?php

$valor = isset($_GET["pagina"]) ? $_GET["pagina"] : "";

$habitaciones = ControladorHabitaciones::ctrMostrarHabitaciones($valor);

$testimonios = array();

if($habitaciones){

	$todosLosTestimonios = ControladorReservas::ctrMostrarTestimonios("id_hab", $habitaciones[0]["id_h"]);

	foreach ($todosLosTestimonios as $value) {

		if($value["aprobado"] != 0){

			$testimonios[] = $value;

		}

	}

}

?>

<!--=====================================
TESTIMONIOS
======================================-->
<div class="testimonios container-fluid py-5 text-white">
	
	<div class="container mb-3">
			
		<h1 class="text-center py-5">TESTIMONIOS</h1>

		<div class="row">

		<?php

		foreach ($testimonios as $value) {

			$nombre = htmlspecialchars($value["nombre"], ENT_QUOTES, "UTF-8");
			$textoTestimonio = htmlspecialchars($value["testimonio"], ENT_QUOTES, "UTF-8");

			if($value["foto"] == ""){

				$foto = $servidor."vistas/img/usuarios/default/default.png";

			}else if($value["modo"] == "directo"){

				$foto = $servidor.$value["foto"];

			}else{

				$foto = $value["foto"];

			}

			$foto = htmlspecialchars($foto, ENT_QUOTES, "UTF-8");

			echo '<div class="col-12 col-lg-3 text-center p-4">

					<img src="'.$foto.'" class="img-fluid rounded-circle w-50" alt="'.$nombre.'">

					<h4 class="py-4">'.$nombre.'</h4>

					<p>'.$textoTestimonio.'</p>

				</div>';

		}

		if(count($testimonios) == 0){

			echo '<div class="col-12 text-white text-center">¡Esta habitación aún no tiene testimonios!</div>';

		}

		echo '</div>';

		if(count($testimonios) > 4){

			echo '<button class="btn btn-default float-right px-4 verMasTestimonios">VER MÁS</button>';

		}

		?>

	</div>

</div>
