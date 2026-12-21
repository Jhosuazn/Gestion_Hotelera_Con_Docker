<?php

$recorrido = ControladorRecorrido::ctrMostrarRecorrido();

/* Textos provisionales de portada para Killari B&B.
   Las fichas editables del panel conservan sus datos originales. */
$kbRecorridoTextos = array(
	array(
		"titulo" => "Ollantaytambo histórico",
		"descripcion" => "Recorre sus calles de piedra y descubre la historia viva de uno de los pueblos más emblemáticos del Valle Sagrado."
	),
	array(
		"titulo" => "Paisajes del Valle Sagrado",
		"descripcion" => "Montañas, terrazas y cielos abiertos acompañan cada recorrido por el entorno de Ollantaytambo."
	),
	array(
		"titulo" => "Cultura y sabor",
		"descripcion" => "Artesanía, mercados y sabores locales para acercarte a la vida cotidiana de los Andes."
	)
);

$kbRecorridoIndice = 0;

?>

<!--=====================================
RECORRIDO POR EL PUEBLO
======================================-->

<div class="recorridoPueblo container-fluid bg-white pb-5" id="pueblo">
	
	<div class="container">

		<h1 class="pt-5 text-center" data-reveal>RECORRIDO POR OLLANTAYTAMBO</h1>	

			<div class="jd-slider slidePueblo" data-reveal>
				
				<div class="slide-inner">
					
					<ul class="slide-area">

						<?php foreach ($recorrido as $key => $value): ?>

						<?php
							$kbTextoRecorrido = isset($kbRecorridoTextos[$kbRecorridoIndice])
								? $kbRecorridoTextos[$kbRecorridoIndice]
								: array("titulo" => "Ollantaytambo", "descripcion" => "Déjate sorprender por el paisaje y la vida cotidiana del Valle Sagrado.");
						?>

						<li>
						
							<div class="grid-container">
				
								<div class="grid-item rec-media">
									
									<img src="<?php echo htmlspecialchars($servidor.$value["foto_grande"], ENT_QUOTES, "UTF-8"); ?>" class="img-fluid" width="100%" alt="<?php echo htmlspecialchars($kbTextoRecorrido["titulo"], ENT_QUOTES, "UTF-8"); ?>">

								</div>

								<div class="grid-item rec-small">
									
									<img src="<?php echo htmlspecialchars($servidor.$value["foto_peq"], ENT_QUOTES, "UTF-8"); ?>" class="img-fluid" width="100%" alt="">

								</div>

								<div class="grid-item rec-texto">
									
									<span class="section-eyebrow">Descubre</span>

									<h1><?php echo htmlspecialchars($kbTextoRecorrido["titulo"], ENT_QUOTES, "UTF-8"); ?></h1>

									<p><?php echo htmlspecialchars($kbTextoRecorrido["descripcion"], ENT_QUOTES, "UTF-8"); ?></p>

								</div>
								
							</div>

						</li>

						<?php $kbRecorridoIndice++; ?>

						<?php endforeach ?>
							
						
					</ul>

				</div>

				<a class="d-none d-md-block prev" href="#">
	            	<i class="fas fa-angle-left fa-2x" style="color:#3E92BD"></i>
		        </a>

		        <a class="d-none d-md-block next" href="#">
		            <i class="fas fa-angle-right fa-2x" style="color:#3E92BD"></i>
		        </a>

		        <div class="controller">
		            <div class="indicate-area"></div>
		        </div>

			</div>	
	
	</div>

</div>
