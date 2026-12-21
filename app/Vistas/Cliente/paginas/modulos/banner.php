<?php

$banner = ControladorBanner::ctrMostrarBanner();

/*=============================================
HABITACIONES REALES PARA EL BUSCADOR DEL HERO
=============================================*/

if (!isset($categorias) || !is_array($categorias)) {
	$categorias = ControladorCategorias::ctrMostrarCategorias();
}

$kbHabitacionesHero = array();

foreach ($categorias as $categoria) {

	$habitacionesCategoria = ControladorHabitaciones::ctrMostrarHabitaciones($categoria["ruta"]);

	$kbHabitacionesHero[] = array(
		"tipo" => $categoria["tipo"],
		"ruta" => $categoria["ruta"],
		"habitaciones" => $habitacionesCategoria ? $habitacionesCategoria : array()
	);
}

?>

<!--=====================================
BANNER / HERO
====================================-->

<section class="banner kb-hero" id="inicio">

	<div class="jd-slider fade-slider">

		<div class="slide-inner">

			<ul class="slide-area">

				<?php if (!empty($banner)): ?>

					<?php foreach ($banner as $key => $value): ?>

						<?php
							/* El backend guarda el banner en backend/vistas/img/banner.
							   Se conserva el dato original y solo se resuelve la ruta pública. */
							$imagenBanner = $value["img"];
							$srcBanner = (strpos($imagenBanner, "vistas/img/banner/") === 0)
								? $servidor.$imagenBanner
								: $ruta.$imagenBanner;
						?>

						<li>
							<img src="<?php echo htmlspecialchars($srcBanner, ENT_QUOTES, "UTF-8"); ?>" alt="Killari B&amp;B, Ollantaytambo, Cusco">
						</li>

					<?php endforeach; ?>

				<?php else: ?>

					<li>
						<img src="img/banner01.jpg" alt="Killari B&amp;B, Ollantaytambo, Cusco">
					</li>

				<?php endif; ?>

			</ul>

		</div>

		<div class="controller d-none">

			<a class="auto" href="#">
				<i class="fas fa-play fa-xs"></i>
				<i class="fas fa-pause fa-xs"></i>
			</a>

			<div class="indicate-area"></div>

		</div>

	</div>

	<!--=====================================
	VELO CINEMATOGRÁFICO
	======================================-->

	<div class="hero-overlay kb-hero-overlay">

		<div class="container kb-hero-container">

			<div class="hero-content kb-hero-copy">

				<h1 class="hero-title kb-hero-title">
					Más que una estadía,<br>
					<span class="kb-script">una experiencia inolvidable</span>
				</h1>

				<p class="hero-sub">Hospitalidad andina, naturaleza y momentos inolvidables en el corazón del Valle Sagrado.</p>

				<a href="#habitaciones" class="kb-hero-btn">Descubre Killari B&amp;B <i class="fas fa-arrow-right"></i></a>

			</div>

			<!--=====================================
			BUSCADOR HORIZONTAL
			======================================-->

			<form class="kb-search" id="buscar" action="<?php echo $ruta; ?>reservas" method="post">
				<?php echo Seguridad::campoCsrf(); ?>

				<div class="kb-search-grid">

					<label class="kb-field kb-field--room">

						<span class="kb-field-icon"><i class="fas fa-bed"></i></span>

						<span class="kb-field-content">
							<span class="kb-field-label">Habitación</span>
							<select class="kb-select kb-room-select" name="id-habitacion" required>
								<option value="">Elige tu habitación</option>
								<?php foreach ($kbHabitacionesHero as $grupo): ?>
									<?php if (!empty($grupo["habitaciones"])): ?>
										<optgroup label="<?php echo htmlspecialchars($grupo["tipo"], ENT_QUOTES, "UTF-8"); ?>">
											<?php foreach ($grupo["habitaciones"] as $habitacion): ?>
												<option value="<?php echo (int)$habitacion["id_h"]; ?>" data-ruta="<?php echo htmlspecialchars($grupo["ruta"], ENT_QUOTES, "UTF-8"); ?>">
													<?php echo htmlspecialchars($habitacion["estilo"], ENT_QUOTES, "UTF-8"); ?>
												</option>
											<?php endforeach; ?>
										</optgroup>
									<?php endif; ?>
								<?php endforeach; ?>
							</select>
						</span>

					</label>

					<label class="kb-field">

						<span class="kb-field-icon"><i class="far fa-calendar-alt"></i></span>

						<span class="kb-field-content">
							<span class="kb-field-label">Entrada</span>
							<input type="text" class="kb-input datepicker entrada" name="fecha-ingreso" placeholder="Selecciona fecha" autocomplete="off" readonly required>
						</span>

					</label>

					<label class="kb-field">

						<span class="kb-field-icon"><i class="far fa-calendar-check"></i></span>

						<span class="kb-field-content">
							<span class="kb-field-label">Salida</span>
							<input type="text" class="kb-input datepicker salida" name="fecha-salida" placeholder="Selecciona fecha" autocomplete="off" readonly required>
						</span>

					</label>

					<label class="kb-field">

						<span class="kb-field-icon"><i class="far fa-user"></i></span>

						<span class="kb-field-content">
							<span class="kb-field-label">Huéspedes</span>
							<select class="kb-select" name="personas">
								<option value="2">2 huéspedes</option>
								<option value="3">3 huéspedes</option>
								<option value="4">4 huéspedes</option>
								<option value="5">5 huéspedes</option>
							</select>
						</span>

					</label>

					<input type="hidden" class="kb-ruta" name="ruta" value="">

					<button type="submit" class="kb-search-btn">
						<span>Buscar</span>
					</button>

				</div>

			</form>

			<!--=====================================
			CUATRO ACCESOS INFERIORES
			======================================-->

			<div class="kb-features" aria-label="Servicios de Killari B&B">

				<a href="#habitaciones" class="kb-feature">
					<span class="kb-feature-icon"><i class="fas fa-bed"></i></span>
					<span class="kb-feature-copy">
						<strong>Habitaciones únicas</strong>
						<small>Confort andino y calidez</small>
					</span>
				</a>

				<a href="#pueblo" class="kb-feature">
					<span class="kb-feature-icon"><i class="fas fa-mountain"></i></span>
					<span class="kb-feature-copy">
						<strong>Experiencias locales</strong>
						<small>Cultura, naturaleza y aventura</small>
					</span>
				</a>

				<a href="#restaurante" class="kb-feature">
					<span class="kb-feature-icon"><i class="fas fa-utensils"></i></span>
					<span class="kb-feature-copy">
						<strong>Desayuno andino</strong>
						<small>Sabores de nuestra tierra</small>
					</span>
				</a>

				<a href="#planes" class="kb-feature">
					<span class="kb-feature-icon"><i class="fas fa-spa"></i></span>
					<span class="kb-feature-copy">
						<strong>Bienestar y relax</strong>
						<small>Un lugar para reconectar</small>
					</span>
				</a>

			</div>

		</div>

	</div>

</section>
