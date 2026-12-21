<?php
require_once __DIR__ . '/../Conexion.php';

class ModeloUsuarios {

	/*=============================================
		REGISTRO DE USUARIO (INTERFAZ PÚBLICA)
	=============================================*/

	public static function mdlRegistroUsuario($tabla, $datos) {
		try {
			$stmt = Conexion::conectar()->prepare('INSERT INTO usuarios (nombre, password, email, foto, modo, verificacion, email_encriptado) VALUES (?, ?, ?, ?, ?, ?, ?)');
			$stmt->execute(array($datos['nombre'], $datos['password'], strtolower(trim($datos['email'])), $datos['foto'], $datos['modo'], $datos['verificacion'], ''));
			return 'ok';
		} catch (PDOException $e) { if ($e->getCode() === '23000') { return 'existe'; } throw $e; }
	}

	public static function mdlMostrarUsuario($tabla, $item, $valor) {
		if (!in_array($item, array('id_u', 'email'), true)) { return false; }
		$stmt = Conexion::conectar()->prepare("SELECT * FROM usuarios WHERE $item = ?");
		$stmt->execute(array($valor));
		return $stmt->fetch();
	}

	public static function mdlActualizarUsuario($tabla, $id, $item, $valor) {
		if (!in_array($item, array('foto', 'nombre'), true)) { return 'error'; }
		$stmt = Conexion::conectar()->prepare("UPDATE usuarios SET $item = ? WHERE id_u = ?");
		return $stmt->execute(array($valor, (int)$id)) ? 'ok' : 'error';
	}

	/*=============================================
		MOSTRAR USUARIOS (ADMINISTRACIÓN)
	=============================================*/

	static public function mdlMostrarUsuarios($tabla, $item = null, $valor = null){

		if($item != null && $valor != null){

			$stmt = Conexion::conectar()->prepare("SELECT  * FROM $tabla WHERE $item = :$item");

			$stmt->bindParam(":".$item, $valor, PDO::PARAM_STR);

			$stmt->execute();

			return $stmt->fetch();

		}else{

			$stmt = Conexion::conectar()->prepare("SELECT  * FROM $tabla ORDER BY id_u DESC");

			$stmt->execute();

			return $stmt->fetchAll();

		}

		$stmt = null;

	}

}
