<?php
require_once __DIR__ . '/../config.php';

class Conexion {
	private static $conexion;

	public static function conectar() {
		if (!self::$conexion) {
			self::$conexion = new PDO(
				'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
				DB_USER, DB_PASS,
				array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
					PDO::ATTR_EMULATE_PREPARES => false, PDO::ATTR_TIMEOUT => 5)
			);
			self::$conexion->exec("SET time_zone = '-05:00'");
		}
		return self::$conexion;
	}
}
