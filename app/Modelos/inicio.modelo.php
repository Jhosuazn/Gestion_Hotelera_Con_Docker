<?php

require_once __DIR__ . '/../Conexion.php';

class ModeloInicio{

	/*=============================================
					Sumar Ventas
	=============================================*/

	static public function mdlSumarVentas($tabla){

		$stmt = Conexion::conectar()->prepare("SELECT COALESCE(SUM(pago_reserva),0) as total FROM $tabla WHERE estado_pago = 'pagado' AND estado_reserva = 'activa'");

		$stmt -> execute();

		return $stmt -> fetch();

		$stmt = null;

	}

	/*=============================================
				Mejor Habitación
	=============================================*/

	static public function mdlMejorHabitacion($tabla){

		$stmt = Conexion::conectar()->prepare("SELECT MAX(descripcion_reserva) as mejor FROM $tabla WHERE estado_reserva = 'activa' AND estado_pago <> 'rechazado' GROUP BY id_habitacion ORDER BY COUNT(*) DESC, id_habitacion LIMIT 1");

		$stmt -> execute();

		return $stmt -> fetch();

		$stmt = null;

	}

	/*=============================================
					Peor Habitación
	=============================================*/

	static public function mdlPeorHabitacion($tabla){

		$stmt = Conexion::conectar()->prepare("SELECT MIN(descripcion_reserva) as peor FROM $tabla WHERE estado_reserva = 'activa' AND estado_pago <> 'rechazado' GROUP BY id_habitacion ORDER BY COUNT(*) ASC, id_habitacion LIMIT 1");

		$stmt -> execute();

		return $stmt -> fetch();

		$stmt = null;

	}

	/*=============================================
				Traer Foto Habitación
	=============================================*/

	static public function mdlTraerFotoHabitacion($tabla1, $tabla2, $valor){

		$stmt = Conexion::conectar()->prepare("SELECT $tabla1.*, $tabla2.* FROM $tabla1 INNER JOIN $tabla2 ON $tabla1.id_habitacion = $tabla2.id_h WHERE descripcion_reserva = :descripcion_reserva");

		$stmt -> bindParam(":descripcion_reserva", $valor, PDO::PARAM_STR);

		$stmt -> execute();

		return $stmt -> fetch();

		$stmt = null;

	}

	/*=============================================
				Mostrar Notificaciones
	=============================================*/

	static public function mdlMostrarNotificaciones($tabla){

		$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla");

		$stmt -> execute();

		return $stmt -> fetchAll();

		$stmt = null;

	}

	/*=============================================
				Actualizar notificaciones
	=============================================*/

	static public function mdlActualizarNotificaciones($tabla, $tipo, $cantidad){

		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET cantidad = :cantidad WHERE tipo = :tipo");

		$stmt -> bindParam(":cantidad", $cantidad, PDO::PARAM_STR);
		$stmt -> bindParam(":tipo", $tipo, PDO::PARAM_STR);

		if($stmt -> execute()){

			return "ok";

		}else{

			echo "\nPDO::errorInfo():\n";
			print_r(Conexion::conectar()->errorInfo());

		}

		$stmt = null;

	}

	/*=============================================
				RESUMEN DEL DASHBOARD
	=============================================*/

	static public function mdlResumenDashboard(){

		$stmt = Conexion::conectar()->prepare("
			SELECT
				(SELECT COUNT(*) FROM habitaciones) AS total_habitaciones,
				(SELECT COUNT(DISTINCT id_habitacion)
					FROM reservas
					WHERE fecha_ingreso <= CURDATE()
					  AND fecha_salida > CURDATE()
					  AND estado_reserva = 'activa'
					  AND estado_pago <> 'rechazado') AS habitaciones_ocupadas,
				(SELECT COUNT(*)
					FROM reservas
					WHERE DATE(fecha_reserva) = CURDATE()
					  AND estado_reserva = 'activa' AND estado_pago <> 'rechazado') AS reservas_hoy,
				(SELECT COALESCE(SUM(pago_reserva), 0)
					FROM reservas
					WHERE estado_pago = 'pagado'
					  AND DATE(fecha_pago) = CURDATE()) AS ingresos_hoy,
				(SELECT COUNT(*)
					FROM reservas
					WHERE fecha_ingreso = CURDATE() AND estado_reserva = 'activa'
					  AND estado_pago <> 'rechazado') AS checkins_hoy,
				(SELECT COUNT(*)
					FROM reservas
					WHERE fecha_salida = CURDATE() AND estado_reserva = 'activa'
					  AND estado_pago <> 'rechazado') AS checkouts_hoy,
				(SELECT COUNT(*) FROM usuarios) AS total_usuarios
		");

		$stmt -> execute();

		return $stmt -> fetch();

	}

	/*=============================================
			RESERVAS ACTIVAS HOY (HUÉSPEDES)
	=============================================*/

	static public function mdlReservasActivasHoy(){

		$stmt = Conexion::conectar()->prepare("
			SELECT descripcion_reserva, personas
			FROM reservas
			WHERE fecha_ingreso <= CURDATE()
			  AND fecha_salida > CURDATE()
			  AND estado_reserva = 'activa'
			  AND estado_pago <> 'rechazado'
		");

		$stmt -> execute();

		return $stmt -> fetchAll();

	}

	/*=============================================
			ESTADO REAL DE HABITACIONES
	=============================================*/

	static public function mdlEstadoHabitaciones(){

		$stmt = Conexion::conectar()->prepare("
			SELECT
				h.id_h,
				h.estilo,
				h.galeria,
				c.tipo AS categoria,
				COALESCE((
					SELECT COUNT(*)
					FROM reservas r
					WHERE r.id_habitacion = h.id_h
					  AND r.fecha_ingreso <= CURDATE()
					  AND r.fecha_salida > CURDATE()
					  AND r.estado_reserva = 'activa'
					  AND r.estado_pago <> 'rechazado'
				), 0) AS ocupada,
				COALESCE((
					SELECT COUNT(*)
					FROM reservas r
					WHERE r.id_habitacion = h.id_h
					  AND r.fecha_salida = CURDATE() AND r.estado_reserva = 'activa'
					  AND r.estado_pago <> 'rechazado'
				), 0) AS salida_hoy
			FROM habitaciones h
			INNER JOIN categorias c ON h.tipo_h = c.id
			ORDER BY h.id_h ASC
		");

		$stmt -> execute();

		return $stmt -> fetchAll();

	}

	/*=============================================
			ACTIVIDAD RECIENTE (RESERVAS REALES)
	=============================================*/

	static public function mdlActividadReciente(){

		$stmt = Conexion::conectar()->prepare("
			SELECT
				r.id_reserva,
				r.codigo_reserva,
				r.descripcion_reserva,
				r.fecha_ingreso,
				r.fecha_salida,
				r.fecha_reserva,
				r.pago_reserva,
				r.estado_pago,
				r.metodo_pago,
				u.nombre AS cliente
			FROM reservas r
			LEFT JOIN usuarios u ON r.id_usuario = u.id_u
			ORDER BY r.fecha_reserva DESC, r.id_reserva DESC
			LIMIT 8
		");

		$stmt -> execute();

		return $stmt -> fetchAll();

	}

}
