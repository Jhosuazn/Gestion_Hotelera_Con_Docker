<div class="modal" id="modalPlanes" tabindex="-1" aria-label="Detalle del plan">
	<div class="modal-dialog"><div class="modal-content">
		<div class="modal-header"><h4 class="modal-title text-uppercase"></h4><button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">&times;</button></div>
		<div class="modal-body"><img class="img-thumbnail" alt="Plan del alojamiento"><p class="py-3"></p><div class="text-center"><a href="#habitaciones" class="btn btn-primary btnModalPlan" data-dismiss="modal">Ver habitaciones</a></div></div>
		<div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button></div>
	</div></div>
</div>

<div class="modal formulario" id="modalIngreso" tabindex="-1" aria-labelledby="tituloIngreso">
	<div class="modal-dialog"><div class="modal-content">
		<div class="modal-header bg-info text-white"><h4 class="modal-title" id="tituloIngreso">Ingresar</h4><button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">&times;</button></div>
		<div class="modal-body">
			<?php if (GOOGLE_CONFIGURADO): ?><a class="btn btn-outline-dark btn-block mb-3" href="<?php echo $ruta; ?>?oauth=google">Continuar con Google</a><?php endif; ?>
			<form method="post">
				<?php echo Seguridad::campoCsrf(); ?>
				<div class="form-group"><label for="ingresoEmail">Correo electrónico</label><input id="ingresoEmail" type="email" class="form-control" name="ingresoEmail" autocomplete="username" maxlength="254" required></div>
				<div class="form-group"><label for="ingresoPassword">Contraseña</label><input id="ingresoPassword" type="password" class="form-control" name="ingresoPassword" autocomplete="current-password" required></div>
				<button type="submit" class="btn btn-dark btn-block">Ingresar</button>
				<?php (new ControladorUsuarios())->ctrIngresoUsuario(); ?>
			</form>
			<a class="d-block mt-3" href="#modalRecuperarPassword" data-toggle="modal" data-dismiss="modal">Recuperar acceso o verificar mi correo</a>
		</div>
		<div class="modal-footer"><a href="#modalRegistro" data-toggle="modal" data-dismiss="modal">Crear una cuenta</a></div>
	</div></div>
</div>

<div class="modal formulario" id="modalRegistro" tabindex="-1" aria-labelledby="tituloRegistro">
	<div class="modal-dialog"><div class="modal-content">
		<div class="modal-header bg-info text-white"><h4 class="modal-title" id="tituloRegistro">Crear cuenta</h4><button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">&times;</button></div>
		<div class="modal-body">
			<?php if (!Correo::disponible()): ?><p class="alert alert-info">El registro por correo estará disponible cuando el hotel configure el envío de verificaciones.</p><?php endif; ?>
			<?php if (GOOGLE_CONFIGURADO): ?><a class="btn btn-outline-dark btn-block mb-3" href="<?php echo $ruta; ?>?oauth=google">Continuar con Google</a><?php endif; ?>
			<form method="post">
				<?php echo Seguridad::campoCsrf(); ?>
				<div class="form-group"><label for="registroNombre">Nombre</label><input id="registroNombre" class="form-control" name="registroNombre" autocomplete="name" minlength="2" maxlength="100" required></div>
				<div class="form-group"><label for="registroEmail">Correo electrónico</label><input id="registroEmail" type="email" class="form-control" name="registroEmail" autocomplete="email" maxlength="254" required></div>
				<div class="form-group"><label for="registroPassword">Contraseña</label><input id="registroPassword" type="password" class="form-control" name="registroPassword" autocomplete="new-password" minlength="10" maxlength="72" aria-describedby="ayudaPassword" required><small id="ayudaPassword">Entre 10 y 72 caracteres. Puedes usar espacios y símbolos.</small></div>
				<button type="submit" class="btn btn-dark btn-block" <?php echo Correo::disponible() ? '' : 'disabled'; ?>>Crear cuenta y enviar verificación</button>
				<?php (new ControladorUsuarios())->ctrRegistroUsuario(); ?>
			</form>
		</div>
		<div class="modal-footer"><a href="#modalIngreso" data-toggle="modal" data-dismiss="modal">Ya tengo cuenta</a></div>
	</div></div>
</div>

<div class="modal formulario" id="modalRecuperarPassword" tabindex="-1" aria-labelledby="tituloRecuperar">
	<div class="modal-dialog"><div class="modal-content">
		<div class="modal-header bg-info text-white"><h4 class="modal-title" id="tituloRecuperar">Recuperar acceso</h4><button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">&times;</button></div>
		<div class="modal-body">
			<p>Te enviaremos un enlace para elegir una nueva contraseña o verificar tu correo. Tu contraseña actual seguirá funcionando hasta que completes el cambio.</p>
			<form method="post">
				<?php echo Seguridad::campoCsrf(); ?>
				<div class="form-group"><label for="emailRecuperarPassword">Correo electrónico</label><input id="emailRecuperarPassword" type="email" class="form-control" name="emailRecuperarPassword" autocomplete="email" maxlength="254" required></div>
				<button type="submit" class="btn btn-dark btn-block">Enviar enlace</button>
				<?php (new ControladorUsuarios())->ctrRecuperarPassword(); ?>
			</form>
		</div>
	</div></div>
</div>
<?php
$modalRespuesta = isset($_POST['registroNombre']) ? 'modalRegistro' : (isset($_POST['ingresoEmail']) ? 'modalIngreso' : (isset($_POST['emailRecuperarPassword']) ? 'modalRecuperarPassword' : ''));
if ($modalRespuesta) { echo '<script>jQuery(function(){jQuery("#' . $modalRespuesta . '").modal("show");});</script>'; }
?>
