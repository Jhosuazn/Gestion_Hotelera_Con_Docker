<?php

class ControladorHabitaciones{

	/*=============================================
	MOSTRAR CATEGORIAS-HABITACIONES CON INNER JOIN
	=============================================*/

	static public function ctrMostrarHabitaciones($valor){

		$tabla1 = "categorias";
		$tabla2 = "habitaciones";

		$respuesta = ModeloHabitaciones::mdlMostrarHabitaciones($tabla1, $tabla2, $valor);

		return $respuesta;

	}


	/*=============================================
				Nueva habitación
	=============================================*/

	static public function ctrNuevaHabitacion($datos){

		if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ _-]+$/', $datos["tipo"]) && 
		   preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $datos["estilo"]) && 
		   preg_match('/^[_\\a-zA-Z0-9]+$/', $datos["video"]) && 
		   preg_match('/^[\/\=\\&\\$\\;\\_\\|\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $datos["descripcion"])){

		   	if($datos["galeria"] != ""){

			   	$guardarRuta = array();

				$galeria = json_decode($datos["galeria"], true);

				if(!is_array($galeria) || count($galeria) == 0){

					echo'<script>

							swal({
									type:"error",
								  	title: "¡CORREGIR!",
								  	text: "¡La galería no es válida!",
								  	showConfirmButton: true,
									confirmButtonText: "Cerrar"
								  
							}).then(function(result){

									if(result.value){   
									    history.back();
									  } 
							});

					</script>';

					return;

				}

				/*=============================================
				Directorio en minúsculas (compatible con Linux)
				=============================================*/

				$directorioRelativo = "vistas/img/" . strtolower(trim($datos["tipo"]));
				$directorioFisico = RUTA_IMAGENES_ADMIN . "/" . strtolower(trim($datos["tipo"]));

				if(!is_dir($directorioFisico)){

					@mkdir($directorioFisico, 0755, true);

				}

				for($i = 0; $i < count($galeria); $i++){

					$nombreArchivo = bin2hex(random_bytes(16)) . '.jpg';
					$rutaImagenRelativa = $directorioRelativo."/".$nombreArchivo;
					$rutaImagenFisica = $directorioFisico."/".$nombreArchivo;

					if(self::guardarImagenRedimensionada($galeria[$i], $rutaImagenFisica, 940, 480)){

						array_push($guardarRuta, $rutaImagenRelativa);

					}

				}

				if(count($guardarRuta) == 0){

					echo'<script>

							swal({
									type:"error",
								  	title: "¡CORREGIR!",
								  	text: "¡No se pudieron procesar las imágenes de la galería!",
								  	showConfirmButton: true,
									confirmButtonText: "Cerrar"
								  
							}).then(function(result){

									if(result.value){   
									    history.back();
									  } 
							});

					</script>';

					return;

				}

			}else{

				echo'<script>

						swal({
								type:"error",
							  	title: "¡CORREGIR!",
							  	text: "¡La galería no puede estar vacía",
							  	showConfirmButton: true,
								confirmButtonText: "Cerrar"
							  
						}).then(function(result){

								if(result.value){   
								    history.back();
								  } 
						});

				</script>';

				return;
			}

			if($datos["recorrido_virtual"] != "" && $datos["recorrido_virtual"] != "undefined"){

				$directorioRelativo = "vistas/img/" . strtolower(trim($datos["tipo"]));
				$directorioFisico = RUTA_IMAGENES_ADMIN . "/" . strtolower(trim($datos["tipo"]));

				if(!is_dir($directorioFisico)){

					@mkdir($directorioFisico, 0755, true);

				}

				$nombre360 = bin2hex(random_bytes(16)) . '-360.jpg';
				$ruta360Relativa = $directorioRelativo."/".$nombre360;
				$ruta360Fisica = $directorioFisico."/".$nombre360;

				if(!self::guardarImagenRedimensionada($datos["recorrido_virtual"], $ruta360Fisica, 4030, 1144)){

					echo'<script>

							swal({
									type:"error",
								  	title: "¡CORREGIR!",
								  	text: "¡No se pudo procesar la imagen 360°!",
								  	showConfirmButton: true,
									confirmButtonText: "Cerrar"
								  
							}).then(function(result){

									if(result.value){   
									    history.back();
									  } 
							});

					</script>';

					return;

				}

			}else{

				echo'<script>

						swal({
								type:"error",
							  	title: "¡CORREGIR!",
							  	text: "¡El recorrido virtual no puede estar vacío",
							  	showConfirmButton: true,
								confirmButtonText: "Cerrar"
							  
						}).then(function(result){

								if(result.value){   
								    history.back();
								  } 
						});

				</script>';

				return;
			}


			$tabla = "habitaciones";

			$datos = array("tipo_h" => $datos["tipo_h"],
							"estilo" => $datos["estilo"],
							"galeria" => json_encode($guardarRuta),
							"video" => $datos["video"],
							"recorrido_virtual" => $ruta360Relativa,
							"descripcion_h" => $datos["descripcion"]);

			$respuesta = ModeloHabitaciones::mdlNuevaHabitacion($tabla, $datos);

			return $respuesta; 

		}else{

			echo '<script>

					swal({

						type:"error",
						title: "¡CORREGIR!",
						text: "¡No se permiten caracteres especiales en ninguno de los campos!",
						showConfirmButton: true,
						confirmButtonText: "Cerrar"

					}).then(function(result){

						if(result.value){

							history.back();

						}

					});	

				</script>';
		}

	}

	/*=============================================
					Editar habitación
	=============================================*/

	static public function ctrEditarHabitacion($datos){
		$original = ModeloHabitaciones::mdlMostrarHabitaciones('categorias', 'habitaciones', (int)$datos['idHabitacion']);
		if (!$original) { return 'error'; }
		$permitidas = json_decode($original['galeria'], true) ?: array();
		$solicitadas = array_map(function ($v) { return str_replace('\\/', '/', trim($v)); }, explode(',', $datos['galeriaAntigua']));
		$datos['galeriaAntigua'] = implode(',', array_intersect($permitidas, $solicitadas));
		$datos['antiguoRecorrido'] = $original['recorrido_virtual'];

		if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ _-]+$/', $datos["tipo"]) && 
		   preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $datos["estilo"]) && 
		   preg_match('/^[-\\_\\a-zA-Z0-9]+$/', $datos["video"]) && 
		   preg_match('/^[\/\=\\&\\$\\;\\_\\-\\|\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $datos["descripcion"])){
		   	
			//Validamos que la galería no venga vacía

		   	if($datos["galeriaAntigua"] == "" && $datos["galeria"] == ""){

				echo'<script>

						swal({
								type:"error",
							  	title: "¡CORREGIR!",
							  	text: "¡La galería no puede estar vacía",
							  	showConfirmButton: true,
								confirmButtonText: "Cerrar"
							  
						}).then(function(result){

								if(result.value){   
								    history.back();
								  } 
						});

				</script>';

				return;
			}

			//Eliminar las fotos de la galería de la carpeta

			$traerHabitacion = ModeloHabitaciones::mdlMostrarHabitaciones("categorias", "habitaciones", $datos["idHabitacion"]);

			if(!$traerHabitacion){

				echo "error";

				return;

			}

			$galeriaBD = json_decode($traerHabitacion["galeria"], true);

			if(!is_array($galeriaBD)){

				$galeriaBD = array();

			}

			$guardarRuta = array();

			if($datos["galeriaAntigua"] != ""){	

				$galeriaAntigua = array_filter(explode("," , $datos["galeriaAntigua"]), function($valor){

					return trim($valor) !== "";

				});

				// Normalizar barras escapadas que puedan venir del cliente (JSON escape)
				$galeriaAntigua = array_map(function($v){ return str_replace('\\/', '/', $v); }, $galeriaAntigua);

				$guardarRuta = array_values(array_intersect($galeriaBD, $galeriaAntigua));
		
			}
		   	
		   	// Cuando vienen fotos nuevas

		   	if($datos["galeria"] != ""){

			   	$guardarRuta = array();

				$galeria = json_decode($datos["galeria"], true);

				$directorioRelativo = "vistas/img/" . strtolower(trim($datos["tipo"]));
				$directorioFisico = RUTA_IMAGENES_ADMIN . "/" . strtolower(trim($datos["tipo"]));

				if(!is_dir($directorioFisico)){

					@mkdir($directorioFisico, 0755, true);

				}

				if(is_array($galeria)){

					for($i = 0; $i < count($galeria); $i++){

						$aleatorio = bin2hex(random_bytes(16));

						$nombreArchivo = strtolower($datos["estilo"].$aleatorio.".jpg");
						$rutaImagenRelativa = $directorioRelativo."/".$nombreArchivo;
						$rutaImagenFisica = $directorioFisico."/".$nombreArchivo;

						if(self::guardarImagenRedimensionada($galeria[$i], $rutaImagenFisica, 940, 480)){

							array_push($guardarRuta, $rutaImagenRelativa);

						}

					}

				}

				// Agregamos las fotos antiguas

				$galeriaAntigua = array_filter(explode("," , $datos["galeriaAntigua"]), function($valor){

					return trim($valor) !== "";

				});

				$galeriaAntigua = array_map(function($v){ return str_replace('\\/', '/', $v); }, $galeriaAntigua);
				foreach (array_intersect($galeriaBD, $galeriaAntigua) as $key => $value) {

					array_push($guardarRuta, $value);

				}

				if(count($guardarRuta) == 0){

					echo'<script>

							swal({
									type:"error",
								  	title: "¡CORREGIR!",
								  	text: "¡No se pudieron procesar las imágenes de la galería!",
								  	showConfirmButton: true,
									confirmButtonText: "Cerrar"
								  
							}).then(function(result){

									if(result.value){   
									    history.back();
									  } 
							});

					</script>';

					return;

				}

			}

			//Cuando viene recorrido virtual nuevo

			if($datos["recorrido_virtual"] != "undefined" && $datos["recorrido_virtual"] != ""){	

				$directorioRelativo = "vistas/img/" . strtolower(trim($datos["tipo"]));
				$directorioFisico = RUTA_IMAGENES_ADMIN . "/" . strtolower(trim($datos["tipo"]));

				if(!is_dir($directorioFisico)){

					@mkdir($directorioFisico, 0755, true);

				}

				$nombre360 = bin2hex(random_bytes(16)) . '-360.jpg';
				$ruta360Relativa = $directorioRelativo."/".$nombre360;
				$ruta360Fisica = $directorioFisico."/".$nombre360;

				if(self::guardarImagenRedimensionada($datos["recorrido_virtual"], $ruta360Fisica, 4030, 1144)){

					$ruta360 = $ruta360Relativa;	

				}else{

					$ruta360 = $datos["antiguoRecorrido"];

				}

			}else{

				$ruta360 = $datos["antiguoRecorrido"];
				
			}

			if (!$guardarRuta) { return 'error'; }
			$tabla = "habitaciones";

			$datos = array("id_h" => $datos["idHabitacion"],
						   "tipo_h" => $datos["tipo_h"],
						   "estilo" => $datos["estilo"],
						   "galeria" => json_encode($guardarRuta),
						   "video" => $datos["video"],
						   "recorrido_virtual" => $ruta360,
						   "descripcion_h" => $datos["descripcion"]);

			$respuesta = ModeloHabitaciones::mdlEditarHabitacion($tabla, $datos);
			if ($respuesta === 'ok') {
				foreach ($galeriaBD as $foto) { Seguridad::eliminarImagenSinUso($foto); }
				Seguridad::eliminarImagenSinUso($traerHabitacion['recorrido_virtual']);
			}

			return $respuesta; 

		}else{

			echo '<script>

					swal({

						type:"error",
						title: "¡CORREGIR!",
						text: "¡No se permiten caracteres especiales en ninguno de los campos!",
						showConfirmButton: true,
						confirmButtonText: "Cerrar"

					}).then(function(result){

						if(result.value){

							history.back();

						}

					});	

				</script>';
		}

	}

	/*=============================================
				Eliminar Habitación
	=============================================*/

	static public function ctrEliminarHabitacion($datos){
		$original = ModeloHabitaciones::mdlMostrarHabitaciones('categorias', 'habitaciones', (int)($datos['idEliminar'] ?? 0));
		if (!$original) { return 'error'; }
		$datos['galeriaHabitacion'] = implode(',', json_decode($original['galeria'], true) ?: array());
		$datos['recorridoHabitacion'] = $original['recorrido_virtual'];
		
		$idHabitacion = isset($datos["idEliminar"]) ? (int)$datos["idEliminar"] : 0;

		if($idHabitacion <= 0){

			return "error";

		}

		$totalReservas = ModeloHabitaciones::mdlContarReservasHabitacion("reservas", $idHabitacion);

		if($totalReservas > 0){

			return "reservas";

		}

		$respuesta = ModeloHabitaciones::mdlEliminarHabitacion('habitaciones', $idHabitacion);
		if ($respuesta !== 'ok') { return $respuesta; }
		// Eliminamos fotos sin referencias después de eliminar la habitación.

		$galeriaHabitacion = array_filter(explode("," , $datos["galeriaHabitacion"]), function($valor){

			return trim($valor) !== "";

		});

		foreach ($galeriaHabitacion as $key => $value) {

			if(strpos($value, "vistas/img/") === 0){

				$archivo = RUTA_IMAGENES_ADMIN . "/" . substr($value, strlen("vistas/img/"));

				if(file_exists($archivo)){

					Seguridad::eliminarImagenSinUso($value);

				}

			}
		
		}

		// Eliminamos imagen 360°

		$recorridoHabitacion = (string)$datos["recorridoHabitacion"];
		if($recorridoHabitacion !== "" && strpos($recorridoHabitacion, "vistas/img/") === 0){

			$archivo360 = RUTA_IMAGENES_ADMIN . "/" . substr($recorridoHabitacion, strlen("vistas/img/"));
			if(file_exists($archivo360)){

				Seguridad::eliminarImagenSinUso($recorridoHabitacion);

			}

		}

		$tabla = "habitaciones";

		return $respuesta;

	}

	/*=============================================
	GUARDAR Y REDIMENSIONAR UNA IMAGEN (JPG O PNG)
	=============================================*/

	static private function guardarImagenRedimensionada($origenRuta, $destinoRuta, $nuevoAncho, $nuevoAlto){
		if (!is_string($origenRuta) || strlen($origenRuta) > 12000000 || !preg_match('~^data:image/(?:jpeg|png);base64,([A-Za-z0-9+/=\r\n]+)$~D', $origenRuta, $m)) { return false; }
		$binario = base64_decode($m[1], true);
		if ($binario === false || strlen($binario) > 8388608) { return false; }
		$info = @getimagesizefromstring($binario);
		if (!$info || $info[0] * $info[1] > 24000000) { return false; }

		if(!$info || empty($info[0]) || empty($info[1]) || empty($info[2])){

			return false;

		}

		if($info[2] == IMAGETYPE_JPEG){

			$origen = @imagecreatefromstring($binario);

		}else if($info[2] == IMAGETYPE_PNG){

			$origen = @imagecreatefromstring($binario);

		}else{

			return false;

		}

		if(!$origen){

			return false;

		}

		$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

		if(!$destino){

			imagedestroy($origen);

			return false;

		}

		$carpetaDestino = dirname($destinoRuta);

		if(!is_dir($carpetaDestino)){

			@mkdir($carpetaDestino, 0755, true);

		}

		/* Fondo blanco para que los PNG con transparencia no queden negros */

		$blanco = imagecolorallocate($destino, 255, 255, 255);

		imagefill($destino, 0, 0, $blanco);

		imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $info[0], $info[1]);

		$guardado = imagejpeg($destino, $destinoRuta, 90);

		imagedestroy($origen);

		imagedestroy($destino);

		return $guardado;

	}

}
