<?php
$verificar = ($_GET['pagina'] ?? '') === 'verificar-cuenta';
$tokenCuenta = (string)($_GET['token'] ?? '');
$mensajeCuenta = '';
$cuentaOk = false;
if (isset($_POST['confirmarCuenta'])) {
	if (!Seguridad::limitar('token-cuenta', $tokenCuenta, 10)) {
		$mensajeCuenta = 'Demasiados intentos. Espera 15 minutos.';
	} else {
		$cuentaOk = Cuentas::consumirToken($tokenCuenta, $verificar ? 'verificacion' : 'recuperacion', $_POST['nuevaPassword'] ?? '');
		$mensajeCuenta = $cuentaOk ? ($verificar ? 'Correo verificado. Ya puedes ingresar.' : 'Contraseña actualizada. Ingresa con tu nueva contraseña.') : 'No se pudo completar la solicitud. El enlace puede haber vencido o ya fue utilizado. Solicita uno nuevo y comprueba que la contraseña tenga entre 10 y 72 caracteres.';
	}
}
?>
<main class="container py-5" style="padding-top:8rem!important;max-width:640px">
	<h1><?php echo $verificar ? 'Verificar correo' : 'Elegir nueva contraseña'; ?></h1>
	<?php if ($mensajeCuenta): ?><p role="status" class="alert alert-<?php echo $cuentaOk ? 'success' : 'warning'; ?>"><?php echo htmlspecialchars($mensajeCuenta, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
	<?php if (!$cuentaOk && preg_match('/^[a-f0-9]{64}$/D', $tokenCuenta)): ?>
	<form method="post" action="<?php echo htmlspecialchars($ruta . ($verificar ? 'verificar-cuenta' : 'recuperar-cuenta') . '?token=' . $tokenCuenta, ENT_QUOTES, 'UTF-8'); ?>">
		<?php echo Seguridad::campoCsrf(); ?>
		<?php if (!$verificar): ?><div class="form-group"><label for="nuevaPassword">Nueva contraseña</label><input class="form-control" id="nuevaPassword" name="nuevaPassword" type="password" autocomplete="new-password" minlength="10" maxlength="72" required><small>Entre 10 y 72 caracteres; se permiten espacios y símbolos.</small></div><?php endif; ?>
		<button class="btn btn-primary" name="confirmarCuenta" value="1" type="submit"><?php echo $verificar ? 'Verificar mi correo' : 'Guardar contraseña'; ?></button>
	</form>
	<?php elseif (!$cuentaOk): ?><p>Este enlace no es válido. Solicita uno nuevo desde Recuperar acceso.</p><?php endif; ?>
	<a class="d-inline-block mt-4" href="#modalIngreso" data-toggle="modal">Ingresar</a>
</main>
