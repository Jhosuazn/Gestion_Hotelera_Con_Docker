<?php
require_once __DIR__ . '/Conexion.php';

class Seguridad {
	public static function iniciar() {
		if (PHP_SAPI === 'cli') { return; }
		if (session_status() !== PHP_SESSION_ACTIVE) {
			ini_set('session.use_strict_mode', '1');
			session_set_cookie_params(array('lifetime' => 0, 'path' => '/', 'httponly' => true,
				'secure' => parse_url(URL_SITIO, PHP_URL_SCHEME) === 'https', 'samesite' => 'Lax'));
			session_start();
		}
		if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
		header('Cache-Control: no-store');
		if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', array('GET', 'HEAD', 'OPTIONS'), true)) {
			$token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['_csrf'] ?? '');
			if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
				self::abortar(403, 'La sesión del formulario venció. Recarga la página e inténtalo otra vez.');
			}
		}
		if (isset($_SESSION['id']) && ($_SESSION['validarSesion'] ?? '') === 'ok') {
			$stmt = Conexion::conectar()->prepare('SELECT version_sesion FROM usuarios WHERE id_u = ?');
			$stmt->execute(array((int)$_SESSION['id']));
			$version = $stmt->fetchColumn();
			if ($version === false || (int)$version !== (int)($_SESSION['versionSesion'] ?? 0)) {
				self::cerrarUsuario();
			}
		}
		foreach ($_FILES as &$archivo) {
			if (is_array($archivo['error'] ?? null) || ($archivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) { continue; }
			$info = ($archivo['error'] === UPLOAD_ERR_OK && is_uploaded_file($archivo['tmp_name'])) ? @getimagesize($archivo['tmp_name']) : false;
			if (!$info || !in_array($info[2], array(IMAGETYPE_JPEG, IMAGETYPE_PNG), true) || $archivo['size'] > 8388608 || $info[0] * $info[1] > 24000000) {
				self::abortar(400, 'Usa imágenes JPG o PNG de hasta 8 MB y 24 megapíxeles.');
			}
			$archivo['type'] = image_type_to_mime_type($info[2]);
		}
		unset($archivo);
	}

	public static function campoCsrf() {
		return '<input type="hidden" name="_csrf" value="' . htmlspecialchars($_SESSION['csrf'] ?? '', ENT_QUOTES, 'UTF-8') . '">';
	}

	public static function abortar($estado, $mensaje) {
		http_response_code($estado);
		if (stripos($_SERVER['SCRIPT_NAME'] ?? '', '/ajax/') !== false ||
			strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest') {
			header('Content-Type: application/json; charset=utf-8');
			echo json_encode(array('ok' => false, 'error' => $mensaje), JSON_UNESCAPED_UNICODE);
		} else {
			header('Content-Type: text/html; charset=utf-8');
			echo '<!doctype html><html lang="es"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>Killari B&B</title><main><h1>No se pudo completar la solicitud</h1><p>' . htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') . '</p><a href="' . htmlspecialchars(URL_SITIO . '/', ENT_QUOTES, 'UTF-8') . '">Volver al inicio</a></main></html>';
		}
		exit;
	}

	public static function cerrarUsuario() {
		foreach (array('validarSesion', 'id', 'nombre', 'foto', 'email', 'modo', 'versionSesion', 'reservaPendiente') as $clave) {
			unset($_SESSION[$clave]);
		}
	}

	public static function autenticarUsuario($usuario) {
		if (session_status() === PHP_SESSION_ACTIVE) { session_regenerate_id(true); }
		$_SESSION['validarSesion'] = 'ok';
		$_SESSION['id'] = (int)$usuario['id_u'];
		foreach (array('nombre', 'foto', 'email', 'modo') as $clave) { $_SESSION[$clave] = $usuario[$clave]; }
		$_SESSION['versionSesion'] = (int)$usuario['version_sesion'];
	}

	public static function passwordValida($password) {
		return is_string($password) && strlen($password) >= 10 && strlen($password) <= 72;
	}

	/* Limitación persistente por IP y cuenta; no depende de la cookie del visitante. */
	public static function limitar($accion, $identidad = '', $maximo = 10, $ventana = 900) {
		$db = Conexion::conectar();
		$ahora = time();
		foreach (array('ip:' . ($_SERVER['REMOTE_ADDR'] ?? 'cli'), 'cuenta:' . strtolower($identidad)) as $parte) {
			$clave = hash('sha256', $accion . '|' . $parte . '|' . intdiv($ahora, $ventana));
			$stmt = $db->prepare('INSERT INTO limites_acceso (clave, intentos, expira) VALUES (?, 1, ?) ON DUPLICATE KEY UPDATE intentos = intentos + 1');
			$stmt->execute(array($clave, $ahora + $ventana));
			$stmt = $db->prepare('SELECT intentos FROM limites_acceso WHERE clave = ?');
			$stmt->execute(array($clave));
			if ((int)$stmt->fetchColumn() > $maximo) { return false; }
		}
		$db->prepare('DELETE FROM limites_acceso WHERE expira < ?')->execute(array($ahora));
		return true;
	}

	public static function eliminarImagen($ruta, $directorio) {
		$base = realpath($directorio);
		$archivo = realpath($ruta);
		if (!$base || !$archivo || !is_file($archivo) || is_link($ruta)) { return false; }
		$prefijo = $base . DIRECTORY_SEPARATOR;
		if (strncmp($archivo, $prefijo, strlen($prefijo)) !== 0 || !in_array(strtolower(pathinfo($archivo, PATHINFO_EXTENSION)), array('jpg', 'jpeg', 'png', 'webp'), true)) { return false; }
		return unlink($archivo);
	}

	public static function registroContenido($tabla, $id) {
		if (!in_array($tabla, array('banner', 'planes', 'categorias', 'recorrido', 'restaurante'), true) || (int)$id <= 0) { return false; }
		$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id = ?");
		$stmt->execute(array((int)$id)); return $stmt->fetch();
	}

	/* Se llama después de guardar/eliminar el registro; conserva imágenes compartidas. */
	public static function eliminarImagenSinUso($ruta) {
		if (!is_string($ruta) || strpos($ruta, 'vistas/img/') !== 0) { return false; }
		$db = Conexion::conectar();
		foreach (array('banner' => array('img'), 'categorias' => array('img'), 'planes' => array('img'),
			'restaurante' => array('img'), 'recorrido' => array('foto_peq', 'foto_grande'), 'usuarios' => array('foto')) as $tabla => $columnas) {
			foreach ($columnas as $columna) {
				$stmt = $db->prepare("SELECT 1 FROM $tabla WHERE $columna = ? LIMIT 1");
				$stmt->execute(array($ruta));
				if ($stmt->fetchColumn()) { return false; }
			}
		}
		$stmt = $db->prepare("SELECT 1 FROM habitaciones WHERE recorrido_virtual = ? OR REPLACE(galeria, CHAR(92), '') LIKE ? LIMIT 1");
		$stmt->execute(array($ruta, '%' . $ruta . '%'));
		if ($stmt->fetchColumn()) { return false; }
		return self::eliminarImagen(RUTA_IMAGENES_ADMIN . '/' . substr($ruta, strlen('vistas/img/')), RUTA_IMAGENES_ADMIN);
	}
}
