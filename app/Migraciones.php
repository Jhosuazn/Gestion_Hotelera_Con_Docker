<?php
require_once __DIR__ . '/Conexion.php';

class Migraciones {
	public static function ejecutar() {
		$db = Conexion::conectar();
		$db->exec("CREATE TABLE IF NOT EXISTS migraciones (version VARCHAR(80) PRIMARY KEY, aplicada_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
		$lock = $db->query("SELECT GET_LOCK('killari_migraciones', 10)")->fetchColumn();
		if ((int)$lock !== 1) { throw new RuntimeException('Otra migración está en curso.'); }
		try {
			if ($db->query("SELECT COUNT(*) FROM migraciones WHERE version = '20261217_seguridad_reservas'")->fetchColumn()) { return array('La base ya está actualizada.'); }
			/* Las migraciones DDL son reanudables: MySQL confirma cada ALTER automáticamente. */
			foreach (array('usuarios' => array('version_sesion' => 'INT NOT NULL DEFAULT 1'), 'reservas' => array(
				'estado_reserva' => "VARCHAR(20) NOT NULL DEFAULT 'activa'",
				'actualizada_en' => 'TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP',
				'fecha_pago' => 'DATETIME NULL', 'personas' => 'INT NULL', 'plan' => 'VARCHAR(60) NULL'
			)) as $tabla => $columnas) {
				foreach ($columnas as $columna => $definicion) {
					$stmt = $db->prepare('SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?');
					$stmt->execute(array($tabla, $columna));
					if (!$stmt->fetchColumn()) { $db->exec("ALTER TABLE $tabla ADD COLUMN $columna $definicion"); }
				}
			}
			$modo = $db->query('SELECT @@SESSION.sql_mode')->fetchColumn();
			$db->exec("SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION'");
			try {
				$db->exec("ALTER TABLE reservas MODIFY fecha_reserva TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, MODIFY fecha_ingreso DATE NULL, MODIFY fecha_salida DATE NULL, MODIFY pago_reserva DECIMAL(12,2) NOT NULL");
				$db->exec("UPDATE reservas SET estado_reserva = 'cancelada' WHERE fecha_ingreso IS NULL OR fecha_salida IS NULL OR fecha_ingreso = '0000-00-00' OR fecha_salida = '0000-00-00'");
				$db->exec("UPDATE reservas SET fecha_ingreso = NULL WHERE fecha_ingreso = '0000-00-00'");
				$db->exec("UPDATE reservas SET fecha_salida = NULL WHERE fecha_salida = '0000-00-00'");
			} finally { $db->exec('SET SESSION sql_mode = ' . $db->quote($modo)); }
			$db->exec("CREATE TABLE IF NOT EXISTS tokens_cuenta (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_usuario INT NOT NULL, tipo VARCHAR(20) NOT NULL, token_hash CHAR(64) NOT NULL UNIQUE, expira DATETIME NOT NULL, usado TINYINT NOT NULL DEFAULT 0, INDEX idx_usuario_tipo (id_usuario, tipo)) ENGINE=InnoDB");
			$db->exec("CREATE TABLE IF NOT EXISTS limites_acceso (clave CHAR(64) PRIMARY KEY, intentos INT NOT NULL, expira BIGINT NOT NULL, INDEX idx_expira (expira)) ENGINE=InnoDB");
			$db->exec("CREATE TABLE IF NOT EXISTS reserva_eventos (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_reserva INT NOT NULL, id_admin INT NULL, accion VARCHAR(40) NOT NULL, detalle TEXT NOT NULL, creada_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX idx_reserva (id_reserva)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
			$avisos = array();
			self::indice($db, 'reservas', 'idx_hab_fechas', '(id_habitacion, fecha_ingreso, fecha_salida)');
			self::indice($db, 'usuarios', 'idx_email', '(email(100))');
			if (!$db->query('SELECT COUNT(*) FROM (SELECT LEFT(codigo_reserva,50) FROM reservas GROUP BY LEFT(codigo_reserva,50) HAVING COUNT(*) > 1) d')->fetchColumn()) {
				self::indice($db, 'reservas', 'uniq_codigo', '(codigo_reserva(50))', true);
			} else { throw new RuntimeException('Hay códigos de reserva duplicados. Reconcílialos antes de continuar; no se han borrado reservas.'); }
			if (!$db->query('SELECT COUNT(*) FROM (SELECT LOWER(TRIM(email)) FROM usuarios GROUP BY LOWER(TRIM(email)) HAVING COUNT(*) > 1) d')->fetchColumn() && !$db->query('SELECT COUNT(*) FROM usuarios WHERE CHAR_LENGTH(email) > 254')->fetchColumn()) {
				$db->exec('ALTER TABLE usuarios MODIFY email VARCHAR(254) NOT NULL');
				$db->exec('UPDATE usuarios SET email = LOWER(TRIM(email))');
				self::indice($db, 'usuarios', 'uniq_email', '(email)', true);
			} else { throw new RuntimeException('Hay correos duplicados o demasiado largos. Revisa las cuentas antes de continuar; no se han eliminado usuarios.'); }
			foreach (array(
				array('reservas', 'id_usuario', 'usuarios', 'id_u'),
				array('reservas', 'id_habitacion', 'habitaciones', 'id_h'),
				array('habitaciones', 'tipo_h', 'categorias', 'id'),
				array('testimonios', 'id_res', 'reservas', 'id_reserva'),
				array('testimonios', 'id_us', 'usuarios', 'id_u'),
				array('testimonios', 'id_hab', 'habitaciones', 'id_h'),
				array('tokens_cuenta', 'id_usuario', 'usuarios', 'id_u'),
				array('reserva_eventos', 'id_reserva', 'reservas', 'id_reserva')
			) as $relacion) {
				list($t, $c, $padre, $pk) = $relacion;
				$nombre = 'fk_' . $t . '_' . $c;
				$stmt = $db->prepare('SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ?');
				$stmt->execute(array($t, $nombre));
				if ($stmt->fetchColumn()) { continue; }
				if ($db->query("SELECT COUNT(*) FROM $t h LEFT JOIN $padre p ON h.$c = p.$pk WHERE p.$pk IS NULL")->fetchColumn()) {
					$avisos[] = "Relación pendiente $t.$c: existen registros históricos huérfanos; se conservaron.";
				} else { $db->exec("ALTER TABLE $t ADD CONSTRAINT $nombre FOREIGN KEY ($c) REFERENCES $padre ($pk) ON DELETE RESTRICT ON UPDATE RESTRICT"); }
			}
			$db->exec("INSERT INTO migraciones (version) VALUES ('20261217_seguridad_reservas')");
			return array_merge(array('Migración aplicada. Las fechas históricas ya perdidas no se reconstruyeron.'), $avisos);
		} finally { $db->query("SELECT RELEASE_LOCK('killari_migraciones')"); }
	}

	private static function indice($db, $tabla, $nombre, $columnas, $unico = false) {
		$stmt = $db->prepare('SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?');
		$stmt->execute(array($tabla, $nombre));
		if (!$stmt->fetchColumn()) { $db->exec("ALTER TABLE $tabla ADD " . ($unico ? 'UNIQUE ' : '') . "INDEX $nombre $columnas"); }
	}
}
