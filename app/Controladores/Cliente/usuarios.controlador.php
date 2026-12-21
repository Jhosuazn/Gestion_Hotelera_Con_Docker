<?php
require_once __DIR__ . '/../../Cuentas.php';

class ControladorUsuarios {
	private static function aviso($texto, $tipo = 'warning') {
		echo '<div class="alert alert-' . $tipo . '" role="alert">' . htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') . '</div>';
	}

	public function ctrRegistroUsuario() {
		if (!isset($_POST['registroNombre'])) { return; }
		$email = strtolower(trim((string)($_POST['registroEmail'] ?? '')));
		$nombre = trim((string)$_POST['registroNombre']);
		$password = $_POST['registroPassword'] ?? '';
		if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254 || mb_strlen($nombre) < 2 || mb_strlen($nombre) > 100 || !Seguridad::passwordValida($password)) {
			self::aviso('Revisa tu nombre y correo. La contraseña debe tener entre 10 y 72 caracteres.'); return;
		}
		if (!Seguridad::limitar('registro', $email, 5)) { self::aviso('Demasiados intentos. Espera 15 minutos.'); return; }
		if (!Correo::disponible()) { self::aviso('El registro requiere verificar tu correo. El hotel todavía debe configurar el envío de mensajes.'); return; }
		$existe = self::ctrMostrarUsuario('email', $email);
		if ($existe) { self::aviso('Si ya tienes una cuenta, ingresa o solicita un enlace de recuperación.'); return; }
		$datos = array('nombre' => $nombre, 'email' => $email, 'password' => password_hash($password, PASSWORD_DEFAULT), 'foto' => '', 'modo' => 'directo', 'verificacion' => 0);
		if (ModeloUsuarios::mdlRegistroUsuario('usuarios', $datos) !== 'ok') { self::aviso('No se pudo crear la cuenta. Revisa si ya tienes una.'); return; }
		$usuario = self::ctrMostrarUsuario('email', $email);
		$enviado = Cuentas::enviarToken($usuario, 'verificacion');
		self::aviso($enviado ? 'Cuenta creada. Revisa tu correo para verificarla; el enlace vence en 24 horas.' : 'Cuenta creada, pero el correo no se pudo enviar. Puedes solicitar otro enlace en Recuperar acceso.', $enviado ? 'success' : 'warning');
	}

	public static function ctrMostrarUsuario($item, $valor) { return ModeloUsuarios::mdlMostrarUsuario('usuarios', $item, $valor); }
	public static function ctrActualizarUsuario($id, $item, $valor) { return ModeloUsuarios::mdlActualizarUsuario('usuarios', $id, $item, $valor); }

	public function ctrIngresoUsuario() {
		if (!isset($_POST['ingresoEmail'])) { return; }
		$email = strtolower(trim((string)$_POST['ingresoEmail']));
		$password = (string)($_POST['ingresoPassword'] ?? '');
		if (!Seguridad::limitar('login-publico', $email)) { self::aviso('Demasiados intentos. Espera 15 minutos.'); return; }
		$usuario = filter_var($email, FILTER_VALIDATE_EMAIL) ? self::ctrMostrarUsuario('email', $email) : false;
		if (!$usuario || $usuario['modo'] !== 'directo' || !password_verify($password, $usuario['password'])) {
			self::aviso('El correo o la contraseña no coinciden.'); return;
		}
		if (!(int)$usuario['verificacion']) { self::aviso('Verifica tu correo antes de ingresar. Puedes reenviar el enlace desde Recuperar acceso.'); return; }
		Seguridad::autenticarUsuario($usuario);
		header('Location: ' . URL_SITIO . '/perfil'); exit;
	}

	/* Solo se invoca tras validar la identidad con el proveedor en el servidor. */
	public static function ctrRegistroRedesSociales($datos) {
		if (($datos['modo'] ?? '') !== 'google' || empty($datos['identidadVerificada'])) { return 'error'; }
		$email = strtolower(trim($datos['email']));
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { return 'error'; }
		$usuario = self::ctrMostrarUsuario('email', $email);
		if (!$usuario) {
			$datos['password'] = password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT);
			$datos['email'] = $email;
			if (ModeloUsuarios::mdlRegistroUsuario('usuarios', $datos) !== 'ok') { return 'error'; }
			$usuario = self::ctrMostrarUsuario('email', $email);
		}
		if (!$usuario || $usuario['modo'] !== 'google') { return 'error'; }
		Seguridad::autenticarUsuario($usuario);
		return 'ok';
	}

	public function ctrCambiarPassword() {
		if (!isset($_POST['editarPassword'])) { return; }
		$id = (int)($_SESSION['id'] ?? 0);
		if (!$id || ($_SESSION['validarSesion'] ?? '') !== 'ok' || (isset($_POST['idUsuarioPassword']) && (int)$_POST['idUsuarioPassword'] !== $id)) {
			self::aviso('No tienes permiso para modificar esa cuenta.'); return;
		}
		if (!Seguridad::limitar('cambiar-password', (string)$id, 5)) { self::aviso('Demasiados intentos. Espera 15 minutos.'); return; }
		if (!Cuentas::cambiarPassword($id, (string)($_POST['passwordActual'] ?? ''), $_POST['editarPassword'])) {
			self::aviso('Comprueba tu contraseña actual y usa una nueva de 10 a 72 caracteres.'); return;
		}
		Seguridad::autenticarUsuario(self::ctrMostrarUsuario('id_u', $id));
		self::aviso('Contraseña actualizada. Las demás sesiones quedarán cerradas.', 'success');
	}

	public function ctrRecuperarPassword() {
		if (!isset($_POST['emailRecuperarPassword'])) { return; }
		$email = strtolower(trim((string)$_POST['emailRecuperarPassword']));
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { self::aviso('Introduce un correo válido.'); return; }
		if (!Seguridad::limitar('recuperar', $email, 5)) { self::aviso('Demasiadas solicitudes. Espera 15 minutos.'); return; }
		if (!Correo::disponible()) { self::aviso('El correo todavía no está configurado. Contacta al hotel; tu contraseña actual no ha cambiado.'); return; }
		$usuario = self::ctrMostrarUsuario('email', $email);
		if ($usuario && $usuario['modo'] === 'directo') { Cuentas::enviarToken($usuario, (int)$usuario['verificacion'] ? 'recuperacion' : 'verificacion'); }
		self::aviso('Si el correo corresponde a una cuenta de esta página, recibirás un enlace para recuperar el acceso o verificarla. Tu contraseña actual sigue siendo válida.', 'info');
	}

	public function ctrCambiarFotoPerfil() {
		if (!isset($_POST['idUsuarioFoto'])) { return; }
		$id = (int)($_SESSION['id'] ?? 0);
		if (!$id || $id !== (int)$_POST['idUsuarioFoto']) { self::aviso('No tienes permiso para cambiar esa foto.'); return; }
		$usuario = self::ctrMostrarUsuario('id_u', $id);
		$archivo = $_FILES['cambiarImagen'] ?? array();
		if (!$usuario || $usuario['modo'] !== 'directo' || ($archivo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($archivo['tmp_name'])) {
			self::aviso('Selecciona una imagen JPG o PNG.'); return;
		}
		$info = @getimagesize($archivo['tmp_name']);
		if (!$info || !in_array($info[2], array(IMAGETYPE_JPEG, IMAGETYPE_PNG), true) || $archivo['size'] > 8388608 || $info[0] * $info[1] > 24000000) {
			self::aviso('Usa una imagen JPG o PNG de hasta 8 MB y 24 megapíxeles.'); return;
		}
		$directorio = RUTA_IMAGENES_ADMIN . '/usuarios/' . $id;
		if (!is_dir($directorio)) { mkdir($directorio, 0755, true); }
		$nombre = bin2hex(random_bytes(16)) . '.jpg';
		$origen = $info[2] === IMAGETYPE_JPEG ? imagecreatefromjpeg($archivo['tmp_name']) : imagecreatefrompng($archivo['tmp_name']);
		$destino = imagecreatetruecolor(500, 500);
		imagefill($destino, 0, 0, imagecolorallocate($destino, 255, 255, 255));
		imagecopyresampled($destino, $origen, 0, 0, 0, 0, 500, 500, $info[0], $info[1]);
		$guardada = imagejpeg($destino, $directorio . '/' . $nombre, 90);
		imagedestroy($origen); imagedestroy($destino);
		if (!$guardada) { self::aviso('No se pudo guardar la imagen. Inténtalo otra vez.'); return; }
		$ruta = 'vistas/img/usuarios/' . $id . '/' . $nombre;
		if (self::ctrActualizarUsuario($id, 'foto', $ruta) === 'ok') {
			$fotoAnterior = (string)($usuario['foto'] ?? '');
			if (strpos($fotoAnterior, 'vistas/img/') === 0) {
				$archivoAnterior = RUTA_IMAGENES_ADMIN . '/' . substr($fotoAnterior, strlen('vistas/img/'));
				Seguridad::eliminarImagen($archivoAnterior, $directorio);
			}
			$_SESSION['foto'] = $ruta;
			header('Location: ' . URL_SITIO . '/perfil'); exit;
		}
	}

	public function ctrFormularioContactenos() {
		if (!isset($_POST['mensajeContactenos'])) { return; }
		$email = trim((string)($_POST['emailContactenos'] ?? ''));
		$nombre = trim((string)($_POST['nombreContactenos'] ?? '') . ' ' . (string)($_POST['apellidoContactenos'] ?? ''));
		$mensaje = trim((string)$_POST['mensajeContactenos']);
		if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($nombre) < 2 || mb_strlen($nombre) > 150 || $mensaje === '' || mb_strlen($mensaje) > 5000) { self::aviso('Revisa tu nombre, correo y mensaje (máximo 5000 caracteres).'); return; }
		if (!Seguridad::limitar('contacto', $email, 5)) { self::aviso('Demasiados mensajes. Espera 15 minutos.'); return; }
		$ok = Correo::enviar(MAIL_CONTACTO, 'Consulta desde la web — Killari B&B', $nombre . "\n" . $email . "\nTeléfono: " . substr((string)($_POST['movilContactenos'] ?? ''), 0, 40) . "\n\n" . $mensaje, $email);
		self::aviso($ok ? 'Mensaje enviado. El hotel responderá a tu correo.' : 'No se pudo enviar el mensaje. El hotel debe comprobar su configuración de correo.', $ok ? 'success' : 'warning');
	}
}
