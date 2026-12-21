<?php

require_once __DIR__ . '/../Conexion.php';

class ModeloRestaurante{

	/*=============================================
			Mostrar Restaurante
	=============================================*/

	static public function mdlMostrarRestaurante($tabla, $item = null, $valor = null, $orden = 'DESC'){

		if($item != null && $valor != null){

			$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item");

			$stmt->bindParam(":".$item, $valor, PDO::PARAM_STR);

			$stmt->execute();

			return $stmt->fetch();

		}else{

			$orden = strtoupper($orden) === 'ASC' ? 'ASC' : 'DESC';

			$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla ORDER BY id $orden");

			$stmt->execute();

			return $stmt->fetchAll();

		}

		$stmt->close();

		$stmt = null;

	}

	/*=============================================
				Registro Restaurante
	=============================================*/

	static public function mdlRegistroRestaurante($tabla, $datos){

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(descripcion, img) VALUES (:descripcion, :img)");

		$stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
		$stmt->bindParam(":img", $datos["img"], PDO::PARAM_STR);

		if($stmt->execute()){

			return "ok";

		}else{

			echo "\nPDO::errorInfo():\n";
			print_r(Conexion::conectar()->errorInfo());

		}

		$stmt->close();
		$stmt = null;

	}

	/*=============================================
			Editar Restaurante
	=============================================*/

	static public function mdlEditarRestaurante($tabla, $datos){

		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET descripcion = :descripcion, img = :img  WHERE id = :id");

		$stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
		$stmt->bindParam(":img", $datos["img"], PDO::PARAM_STR);
		$stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

		if($stmt->execute()){

			return "ok";

		}else{

			echo "\nPDO::errorInfo():\n";
			print_r(Conexion::conectar()->errorInfo());

		}

		$stmt->close();

		$stmt = null;

	}

	/*=============================================
				Eliminar Restaurante
	=============================================*/

	static public function mdlEliminarRestaurante($tabla, $id){

		$stmt = Conexion::conectar()->prepare("DELETE FROM $tabla WHERE id = :id");

		$stmt->bindParam(":id", $id, PDO::PARAM_INT);

		if($stmt->execute()){

			return "ok";

		}else{

			echo "\nPDO::errorInfo():\n";
			print_r(Conexion::conectar()->errorInfo());

		}

		$stmt = null;

	}

}
