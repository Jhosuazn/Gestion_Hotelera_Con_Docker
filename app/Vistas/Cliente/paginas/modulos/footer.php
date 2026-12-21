<!--=====================================
FRANJA ANIMADA
======================================-->

<div class="marquee kb-marquee" aria-hidden="true">

	<div class="marquee-track">

		<span>Valle Sagrado <i class="fas fa-circle"></i></span>
		<span>Habitaciones con encanto <i class="fas fa-circle"></i></span>
		<span>Desayuno andino <i class="fas fa-circle"></i></span>
		<span>Experiencias locales <i class="fas fa-circle"></i></span>
		<span>Ollantaytambo · Cusco · Perú <i class="fas fa-circle"></i></span>

		<span>Valle Sagrado <i class="fas fa-circle"></i></span>
		<span>Habitaciones con encanto <i class="fas fa-circle"></i></span>
		<span>Desayuno andino <i class="fas fa-circle"></i></span>
		<span>Experiencias locales <i class="fas fa-circle"></i></span>
		<span>Ollantaytambo · Cusco · Perú <i class="fas fa-circle"></i></span>

	</div>

</div>

<!--=====================================
LLAMADO A LA ACCIÓN
======================================-->

<section class="banda-cta kb-cta" data-reveal="zoom">

	<span class="section-eyebrow">Tu viaje empieza aquí</span>

	<h2>El Valle Sagrado te espera, <em>nosotros te recibimos</em></h2>

	<p>Elige tus fechas, consulta la disponibilidad real y reserva directamente con Killari B&amp;B. Sin intermediarios innecesarios y con atención cercana antes de tu llegada.</p>

	<div class="banda-acciones">

		<a href="<?php echo $ruta; ?>#buscar" class="btn btn-lg hero-btn-primary">Buscar disponibilidad</a>

		<a href="<?php echo $kbUrlActual; ?>#contactenos" class="btn btn-lg hero-btn-ghost">Escribir a Killari</a>

	</div>

</section>

<!--=====================================
CONTÁCTENOS
======================================-->

<section class="contactenos kb-contact" id="contactenos">

	<div class="container text-center">

		<span class="kb-eyebrow">Hablemos de tu estadía</span>
		<h2 class="kb-section-title" data-reveal>Contáctenos</h2>
		<p class="subtitulo" data-reveal>Cuéntanos qué necesitas y te responderemos por el mismo formulario.</p>

		<form method="post" data-reveal>
			<?php echo Seguridad::campoCsrf(); ?>

			<div class="input-group input-group-lg flex-wrap flex-md-nowrap">

				<input type="text" class="form-control mb-3 mr-md-2 form-control-lg" placeholder="Nombre" name="nombreContactenos" required>

				<input type="text" class="form-control mb-3 ml-md-2 form-control-lg" placeholder="Apellido" name="apellidoContactenos" required>

			</div>

			<div class="input-group input-group-lg flex-wrap flex-md-nowrap">

				<input type="text" class="form-control mb-3 mr-md-2 form-control-lg" placeholder="Móvil" name="movilContactenos" required>

				<input type="email" class="form-control mb-3 ml-md-2 form-control-lg" placeholder="Correo electrónico" name="emailContactenos" required>

			</div>

			<textarea class="form-control" rows="5" placeholder="Escribe aquí tu mensaje" name="mensajeContactenos" required></textarea>

			<button type="submit" class="btn btn-dark my-4 btn-lg py-2 text-uppercase w-100">Enviar mensaje</button>

			<?php

				$contactenos = new ControladorUsuarios();
				$contactenos -> ctrFormularioContactenos();

			?>

		</form>

	</div>

</section>

<!--=====================================
UBICACIÓN
======================================-->

<section class="kb-location">

	<div class="container">

		<div class="kb-location-grid">

			<div class="kb-location-copy" data-reveal>

				<span class="kb-eyebrow">Dónde encontrarnos</span>
				<h2 class="kb-section-title">Ollantaytambo, Cusco</h2>
				<p>Estamos en el Valle Sagrado, en Ollantaytambo, a una cuadra de la Plaza de Armas. Escríbenos para coordinar tu llegada y resolver cualquier duda sobre tu estadía.</p>

				<ul class="kb-location-list">
					<li><i class="fas fa-map-marker-alt"></i> Calle del Medio 148 · Ollantaytambo · Cusco · Perú</li>
					<li><i class="fas fa-mountain"></i> Valle Sagrado de los Incas</li>
					<li><i class="fas fa-concierge-bell"></i> Atención directa de Killari B&amp;B</li>
				</ul>

				<div class="kb-location-actions">
					<a href="https://www.openstreetmap.org/?mlat=-13.2580121&amp;mlon=-72.2635163#map=18/-13.2580121/-72.2635163" target="_blank" rel="noopener" class="kb-btn-gold">Abrir mapa <i class="fas fa-arrow-right"></i></a>
					<a href="https://www.booking.com/hotel/pe/killari-hostal.es.html" target="_blank" rel="noopener" class="kb-section-link">Ver en Booking.com <i class="fas fa-external-link-alt"></i></a>
				</div>

			</div>

			<div class="kb-map-frame" data-reveal>

				<iframe
					src="https://www.openstreetmap.org/export/embed.html?bbox=-72.2695%2C-13.2635%2C-72.2575%2C-13.2525&amp;layer=mapnik&amp;marker=-13.2580121%2C-72.2635163"
					title="Ubicación de Killari B&amp;B en OpenStreetMap"
					loading="lazy"
					referrerpolicy="no-referrer-when-downgrade"></iframe>

			</div>

		</div>

	</div>

</section>

<!--=====================================
FOOTER
======================================-->

<footer class="container-fluid p-0 kb-footer">

	<div class="container kb-footer-inner">

		<div class="kb-footer-brand">

			<a href="<?php echo $ruta; ?>" class="kb-brand kb-brand--footer">
				<img src="img/logo-killari-mark.svg" class="kb-brand-mark" alt="">
				<span class="kb-brand-copy">
					<span class="kb-brand-name">Killari <em>B&amp;B</em></span>
					<span class="kb-brand-place">Ollantaytambo · Cusco · Perú</span>
				</span>
			</a>

			<p>Un refugio andino para viajeros que buscan descanso, cultura y una atención cercana.</p>

		</div>

		<nav class="kb-footer-nav" aria-label="Enlaces del pie de página">
			<a href="<?php echo $ruta; ?>#habitaciones">Habitaciones</a>
			<a href="<?php echo $ruta; ?>#planes">Planes</a>
			<a href="<?php echo $ruta; ?>#pueblo">Experiencias</a>
			<a href="<?php echo $ruta; ?>#restaurante">Restaurante</a>
			<a href="<?php echo $kbUrlActual; ?>#contactenos">Contacto</a>
		</nav>

		<div class="kb-footer-meta">
			<a href="https://www.booking.com/hotel/pe/killari-hostal.es.html" target="_blank" rel="noopener">Booking.com <i class="fas fa-external-link-alt"></i></a>
			<p>&copy; <?php echo date("Y"); ?> Killari B&amp;B. Todos los derechos reservados.</p>
		</div>

	</div>

</footer>
