<?php

$restaurante = ControladorRestaurante::ctrMostrarRestaurante();

?>

<!--=====================================
RESTAURANTE
=============================================-->

<div class="fondoRestaurante container-fluid">

</div>

<div class="restaurante container-fluid" id="restaurante">
	
	<div class="container">

		<div class="grid-container">
		
			<div class="grid-item bloqueRestaurante" data-reveal="left">
				
				<span class="section-eyebrow light">Gastronomía</span>

				<h1>RESTAURANTE</h1>

				<p>Sabores locales y cocina casera con ingredientes frescos del Valle Sagrado. Una mesa cálida para compartir el desayuno, el almuerzo o una cena tranquila en Killari.</p>

				<button class="btn btn-warning text-uppercase verCarta">Ver la carta</button>

			</div>

			<div class="grid-item carta" data-reveal="right">
				
				<div class="row">

					<?php foreach ($restaurante as $key => $value): ?>
	
					<div class="col-6 col-md-4 text-center p-3">
						
						<img src="<?php echo htmlspecialchars($servidor.$value["img"], ENT_QUOTES, "UTF-8"); ?>" class="img-fluid w-50 rounded-circle" alt="<?php echo htmlspecialchars($value["descripcion"], ENT_QUOTES, "UTF-8"); ?>">

						<p class="py-2 mb-0"><?php echo htmlspecialchars($value["descripcion"], ENT_QUOTES, "UTF-8"); ?></p>

					</div>

					<?php endforeach ?>


					<div class="col-12 text-center d-block d-lg-none p-3">
					
						<button class="btn btn-warning text-uppercase volverCarta">Volver</button>

					</div>
					
				</div>

			</div>
			
		</div>		

	</div>

</div>
