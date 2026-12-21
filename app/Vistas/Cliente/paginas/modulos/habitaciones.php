<?php

$categorias = ControladorCategorias::ctrMostrarCategorias();

?>

<!--=====================================
HABITACIONES
======================================-->

<section class="habitaciones kb-rooms" id="habitaciones" style="scroll-margin-top:110px">

	<div class="container">

		<header class="kb-section-head" data-reveal>

			<div>
				<h2 class="kb-section-title">Nuestras habitaciones</h2>
				<p class="kb-section-sub">Espacios acogedores con el encanto andino, diseñados para tu descanso en Ollantaytambo.</p>
			</div>

			<a href="<?php echo $ruta; ?>#buscar" class="kb-section-link">Ver todas <i class="fas fa-arrow-right"></i></a>

		</header>

		<div class="kb-room-grid">

			<?php foreach ($categorias as $key => $value): ?>

				<?php
					$amenidades = array();

					if (!empty($value["incluye"])) {
						$incluye = json_decode($value["incluye"], true);

						if (is_array($incluye)) {
							$vistas = array();

							foreach ($incluye as $item) {
								if (!is_array($item) || empty($item["item"]) || isset($vistas[$item["item"]])) {
									continue;
								}

								$icono = isset($item["icono"]) ? trim((string)$item["icono"]) : "";

								if ($icono !== "" && !preg_match('/^fa[bsr]?\s+fa-[a-z0-9-]+$/', $icono)) {
									$icono = "fas fa-check";
								}

								$amenidades[] = array(
									"item" => $item["item"],
									"icono" => $icono
								);

								$vistas[$item["item"]] = true;

								if (count($amenidades) >= 3) {
									break;
								}
							}
						}
					}
				?>

				<article class="kb-room-card" data-reveal>

					<a class="kb-room-media" href="<?php echo $ruta.htmlspecialchars($value["ruta"], ENT_QUOTES, "UTF-8"); ?>" aria-label="Ver <?php echo htmlspecialchars($value["tipo"], ENT_QUOTES, "UTF-8"); ?>">

						<img src="<?php echo $servidor.htmlspecialchars($value["img"], ENT_QUOTES, "UTF-8"); ?>" alt="<?php echo htmlspecialchars($value["tipo"], ENT_QUOTES, "UTF-8"); ?> en Killari B&amp;B">

					</a>

					<div class="kb-room-body">

						<h3 class="kb-room-name">Habitación <?php echo htmlspecialchars($value["tipo"], ENT_QUOTES, "UTF-8"); ?></h3>

						<p class="kb-room-desc"><?php echo htmlspecialchars($value["descripcion"], ENT_QUOTES, "UTF-8"); ?></p>

						<?php if (!empty($amenidades)): ?>

							<ul class="kb-room-amenities">
								<?php foreach ($amenidades as $amenidad): ?>
									<li>
										<i class="<?php echo htmlspecialchars($amenidad["icono"] !== "" ? $amenidad["icono"] : "fas fa-check", ENT_QUOTES, "UTF-8"); ?>"></i>
										<?php echo htmlspecialchars($amenidad["item"], ENT_QUOTES, "UTF-8"); ?>
									</li>
								<?php endforeach; ?>
							</ul>

						<?php endif; ?>

						<div class="kb-room-foot">

							<span class="kb-room-from">
								<small>Desde</small>
								<strong>S/<?php echo number_format((float)$value["continental_baja"]); ?></strong>
								<em>/ noche</em>
							</span>

							<a class="kb-room-link" href="<?php echo $ruta.htmlspecialchars($value["ruta"], ENT_QUOTES, "UTF-8"); ?>">
								Ver detalles <i class="fas fa-arrow-right"></i>
							</a>

						</div>

					</div>

				</article>

			<?php endforeach; ?>

		</div>

	</div>

</section>
