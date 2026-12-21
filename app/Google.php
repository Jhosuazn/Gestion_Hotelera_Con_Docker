<?php
/* OAuth únicamente cuando el propietario configuró su propio cliente. */
if (GOOGLE_CONFIGURADO && (isset($_GET['oauth']) || isset($_GET['code']))) {
	$cliente = new Google\Client();
	$cliente->setClientId(GOOGLE_CLIENT_ID);
	$cliente->setClientSecret(GOOGLE_CLIENT_SECRET);
	$cliente->setRedirectUri(URL_SITIO . '/');
	$cliente->setScopes(array('openid', 'email', 'profile'));
	if (($_GET['oauth'] ?? '') === 'google') {
		$_SESSION['google_state'] = bin2hex(random_bytes(32));
		$_SESSION['google_state_expira'] = time() + 600;
		$cliente->setState($_SESSION['google_state']);
		header('Location: ' . $cliente->createAuthUrl()); exit;
	}
	$state = $_GET['state'] ?? '';
	if (!is_string($state) || empty($_SESSION['google_state']) || !hash_equals($_SESSION['google_state'], $state) || time() > (int)($_SESSION['google_state_expira'] ?? 0)) {
		Seguridad::abortar(403, 'El enlace de acceso con Google venció. Inicia el acceso nuevamente.');
	}
	unset($_SESSION['google_state'], $_SESSION['google_state_expira']);
	try {
		$token = $cliente->fetchAccessTokenWithAuthCode((string)$_GET['code']);
		$identidad = !empty($token['id_token']) ? $cliente->verifyIdToken($token['id_token']) : false;
		if (!$identidad || empty($identidad['email_verified'])) { throw new RuntimeException('Identidad no válida.'); }
		$datos = array('nombre' => mb_substr($identidad['name'] ?? 'Huésped', 0, 100), 'email' => $identidad['email'], 'foto' => '', 'modo' => 'google', 'verificacion' => 1, 'identidadVerificada' => true);
		if (ControladorUsuarios::ctrRegistroRedesSociales($datos) !== 'ok') { throw new RuntimeException('Cuenta con otro método de acceso.'); }
		header('Location: ' . URL_SITIO . '/perfil'); exit;
	} catch (Throwable $e) { Seguridad::abortar(400, 'No se pudo iniciar sesión con Google. Si ya tienes una cuenta por correo, utiliza tu contraseña.'); }
}
