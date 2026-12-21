<?php

$planes = ControladorPlanes::ctrMostrarPlanes();

?>

<!--=====================================
PLANES
=============================================-->

<section class="planes" id="planes">
	
	<div class="container">
		
		<header class="section-head" data-reveal>

			<span class="section-eyebrow">Planes y paquetes</span>

			<h2 class="section-title">Elige tu experiencia</h2>

			<p class="section-sub">Cada plan está diseñado para que tu estancia sea única. Reserva el que más te guste y déjanos cuidar el resto.</p>

		</header>

		<div class="planes-grid">
			
			<?php foreach ($planes as $key => $value): ?>

			<article class="grid-item plan-card d-none d-lg-block" data-toggle="modal" data-target="#modalPlanes" data-reveal="zoom" data-tilt>
				
				<!-- figure = portador de datos para el modal (invisible, la lee el JS) -->
				<figure class="plan-card__data">
					
					<h1 descripcion="<?php echo htmlspecialchars($value['descripcion'], ENT_QUOTES, 'UTF-8'); ?>">PLAN <?php echo htmlspecialchars($value['tipo'], ENT_QUOTES, 'UTF-8'); ?></h1>

				</figure>

				<img src="<?php echo htmlspecialchars($servidor.$value['img'], ENT_QUOTES, 'UTF-8'); ?>" alt="Plan <?php echo htmlspecialchars($value['tipo'], ENT_QUOTES, 'UTF-8'); ?>">

				<div class="plan-card__body">
					
					<span class="plan-card__tag">Plan</span>

					<h3><?php echo htmlspecialchars($value['tipo'], ENT_QUOTES, 'UTF-8'); ?></h3>

					<span class="plan-card__cta">Ver plan <i class="fas fa-arrow-right"></i></span>

				</div>

			</article>
				
			<?php endforeach ?>	
			
		</div>

	</div>

</section>
