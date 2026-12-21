<?php
require_once __DIR__ . '/Seguridad.php';
require_once __DIR__ . '/Correo.php';

class Cuentas {
	public static function enviarToken($usuario, $tipo) {
		$token = bin2hex(random_bytes(32));
		$db = Conexion::conectar();
		$expira = date('Y-m-d H:i:s', time() + ($tipo === 'verificacion' ? 86400 : 3600));
		$stmt = $db->prepare('INSERT INTO tokens_cuenta (id_usuario, tipo, token_hash, expira) VALUES (?, ?, ?, ?)');
		$stmt->execute(array($usuario['id_u'], $tipo, hash('sha256', $token), $expira));
		$id = $db->lastInsertId();
		$ruta = $tipo === 'verificacion' ? 'verificar-cuenta' : 'recuperar-cuenta';
		$asunto = $tipo === 'verificacion' ? 'Verifica tu correo — Killari B&B' : 'Restablece tu contraseña — Killari B&B';
		$texto = "Hola,\n\nAbre este enlace para " . ($tipo === 'verificacion' ? 'verificar tu correo' : 'elegir una nueva contraseña') . ":\n" . URL_SITIO . '/' . $ruta . '?token=' . $token . "\n\nEl enlace vence " . ($tipo === 'verificacion' ? 'en 24 horas' : 'en una hora') . ". Si no lo solicitaste, puedes ignorar este mensaje. Tu contraseña actual sigue siendo válida.";
		if (!Correo::enviar($usuario['email'], $asunto, $texto)) {
			$db->prepare('DELETE FROM tokens_cuenta WHERE id = ?')->execute(array($id));
			return false;
		}
		return true;
	}

	public static function consumirToken($token, $tipo, $password = '') {
		if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/D', $token) || !in_array($tipo, array('verificacion', 'recuperacion'), true)) { return false; }
		if ($tipo === 'recuperacion' && !Seguridad::passwordValida($password)) { return false; }
		$db = Conexion::conectar();
		$db->beginTransaction();
		try {
			$stmt = $db->prepare('SELECT * FROM tokens_cuenta WHERE token_hash = ? AND tipo = ? AND usado = 0 AND expira > NOW() FOR UPDATE');
			$stmt->execute(array(hash('sha256', $token), $tipo));
			$fila = $stmt->fetch();
			if (!$fila) { $db->rollBack(); return false; }
			if ($tipo === 'verificacion') {
				$db->prepare('UPDATE usuarios SET verificacion = 1 WHERE id_u = ?')->execute(array($fila['id_usuario']));
			} else {
				$db->prepare('UPDATE usuarios SET password = ?, version_sesion = version_sesion + 1 WHERE id_u = ? AND modo = ?')->execute(array(password_hash($password, PASSWORD_DEFAULT), $fila['id_usuario'], 'directo'));
			}
			$db->prepare('UPDATE tokens_cuenta SET usado = 1 WHERE id_usuario = ? AND tipo = ?')->execute(array($fila['id_usuario'], $tipo));
			$db->commit();
			return true;
		} catch (Throwable $e) { if ($db->inTransaction()) { $db->rollBack(); } throw $e; }
	}

	public static function cambiarPassword($id, $actual, $nueva) {
		if (!Seguridad::passwordValida($nueva)) { return false; }
		$db = Conexion::conectar();
		$stmt = $db->prepare('SELECT password FROM usuarios WHERE id_u = ? AND modo = ?');
		$stmt->execute(array($id, 'directo'));
		$hash = $stmt->fetchColumn();
		if (!$hash || !password_verify($actual, $hash)) { return false; }
		$stmt = $db->prepare('UPDATE usuarios SET password = ?, version_sesion = version_sesion + 1 WHERE id_u = ? AND password = ?');
		$stmt->execute(array(password_hash($nueva, PASSWORD_DEFAULT), $id, $hash));
		if ($stmt->rowCount() !== 1) { return false; }
		$db->prepare('UPDATE tokens_cuenta SET usado = 1 WHERE id_usuario = ? AND tipo = ?')->execute(array($id, 'recuperacion'));
		return true;
	}
}
