<?php

$categorias = ControladorCategorias::ctrMostrarCategorias();

/*=============================================
HABITACIONES REALES PARA LOS BUSCADORES
=============================================*/

$kbHabitacionesPorCategoria = array();

foreach ($categorias as $categoria) {

	$habitacionesCategoria = ControladorHabitaciones::ctrMostrarHabitaciones($categoria["ruta"]);

	$kbHabitacionesPorCategoria[] = array(
		"tipo" => $categoria["tipo"],
		"ruta" => $categoria["ruta"],
		"habitaciones" => $habitacionesCategoria ? $habitacionesCategoria : array()
	);
}

if(isset($_SESSION["validarSesion"])){

	if($_SESSION["validarSesion"] == "ok"){

		$item = "id_u";
		$valor = $_SESSION["id"];

		$usuario = ControladorUsuarios::ctrMostrarUsuario($item, $valor);

	}

}

$kbEsInicio = !isset($_GET["pagina"]);

?>

<!--=====================================
				HEADER
======================================-->

<header class="kb-header <?php echo $kbEsInicio ? 'kb-header--transparent' : 'kb-header--solid'; ?>">

	<div class="kb-header-inner">

		<!-- MARCA -->

		<a class="kb-brand" href="<?php echo $ruta; ?>" aria-label="Killari B&amp;B, ir al inicio">

			<img src="img/logo-killari-mark.svg" class="kb-brand-mark" alt="">

			<span class="kb-brand-copy">

				<span class="kb-brand-name">Killari <em>B&amp;B</em></span>
				<span class="kb-brand-place">Ollantaytambo · Cusco · Perú</span>

			</span>

		</a>

		<!-- NAVEGACIÓN PRINCIPAL -->

		<nav class="kb-nav" aria-label="Navegación principal">

			<a href="<?php echo $ruta; ?>" class="<?php echo $kbEsInicio ? 'is-active' : ''; ?>">Inicio</a>
			<a href="<?php echo $ruta; ?>#habitaciones">Habitaciones</a>
			<a href="<?php echo $ruta; ?>#pueblo">Experiencias</a>
			<a href="<?php echo $kbUrlActual; ?>#contactenos">Contacto</a>

		</nav>

		<!-- ACCIONES -->

		<div class="kb-actions">

			<?php if (isset($_SESSION["validarSesion"]) && $_SESSION["validarSesion"] == "ok"): ?>

				<a href="<?php echo $ruta.'perfil'; ?>" class="kb-icon-btn kb-account-btn" aria-label="Mi cuenta">

					<?php if (!empty($usuario["foto"])): ?>

						<?php if ($usuario["modo"] == "directo"): ?>
							<img src="<?php echo $servidor.htmlspecialchars($usuario["foto"], ENT_QUOTES, "UTF-8"); ?>" class="kb-avatar" alt="Mi cuenta">
						<?php else: ?>
							<img src="<?php echo htmlspecialchars($usuario["foto"], ENT_QUOTES, "UTF-8"); ?>" class="kb-avatar" alt="Mi cuenta">
						<?php endif; ?>

					<?php else: ?>
						<i class="far fa-user"></i>
					<?php endif; ?>

				</a>

			<?php else: ?>

				<a href="#modalIngreso" data-toggle="modal" class="kb-icon-btn kb-account-btn" aria-label="Ingresar a mi cuenta">
					<i class="far fa-user"></i>
				</a>

			<?php endif; ?>

			<a href="<?php echo $ruta; ?>#buscar" class="kb-btn-gold">Reservar ahora <i class="fas fa-arrow-right"></i></a>

			<button type="button" class="kb-menu-toggle botonMenu" aria-label="Abrir menú" aria-expanded="false">
				<i class="fas fa-bars"></i>
			</button>

		</div>

	</div>

</header>

<!--=====================================
				MENÚ MÓVIL
======================================-->

<div class="menuMovil kb-mobile-menu">

	<div class="kb-mobile-top">

		<?php if (isset($_SESSION["validarSesion"]) && $_SESSION["validarSesion"] == "ok"): ?>

			<a href="<?php echo $ruta.'perfil'; ?>" class="kb-mobile-account">
				<i class="far fa-user"></i> Mi cuenta
			</a>

		<?php else: ?>

			<a href="#modalIngreso" data-toggle="modal" class="kb-mobile-account">
				<i class="far fa-user"></i> Ingresar
			</a>

		<?php endif; ?>

		<div class="idiomas kb-mobile-idiomas">
			<span class="idiomaEs is-active">ES</span>
			<span class="idiomaEn">EN</span>
		</div>

	</div>

	<form class="kb-mobile-form" action="<?php echo $ruta; ?>reservas" method="post">
		<?php echo Seguridad::campoCsrf(); ?>

		<p class="kb-mobile-label">Encuentra tu habitación</p>

		<div class="form-group">
			<select class="form-control kb-room-select" name="id-habitacion" required>
				<option value="">Elige tu habitación</option>
				<?php foreach ($kbHabitacionesPorCategoria as $grupo): ?>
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
		</div>

		<input type="hidden" class="kb-ruta" name="ruta" value="">

		<div class="form-row">

			<div class="col-6">
				<input type="text" class="form-control datepicker entrada" name="fecha-ingreso" placeholder="Entrada" autocomplete="off" required>
			</div>

			<div class="col-6">
				<input type="text" class="form-control datepicker salida" name="fecha-salida" placeholder="Salida" autocomplete="off" readonly required>
			</div>

		</div>

		<div class="form-group mt-3">
			<select class="form-control" name="personas" aria-label="Huéspedes">
				<option value="2">2 huéspedes</option>
				<option value="3">3 huéspedes</option>
				<option value="4">4 huéspedes</option>
				<option value="5">5 huéspedes</option>
			</select>
		</div>

		<button type="submit" class="kb-btn-gold kb-btn-block">Ver disponibilidad <i class="fas fa-arrow-right"></i></button>

	</form>

	<nav class="kb-mobile-nav" aria-label="Navegación móvil">
		<a href="<?php echo $ruta; ?>">Inicio</a>
		<a href="<?php echo $ruta; ?>#habitaciones">Habitaciones</a>
		<a href="<?php echo $ruta; ?>#planes">Planes</a>
		<a href="<?php echo $ruta; ?>#pueblo">Experiencias</a>
		<a href="<?php echo $ruta; ?>#restaurante">Restaurante</a>
		<a href="<?php echo $kbUrlActual; ?>#contactenos">Contacto</a>
	</nav>

</div>
