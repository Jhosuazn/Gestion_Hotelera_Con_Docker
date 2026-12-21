<?php

class ControladorCategorias{

	/*=============================================
				Mostrar Categorías
	=============================================*/

	static public function ctrMostrarCategorias($item, $valor){

		$tabla = "categorias";

		$respuesta = ModeloCategorias::mdlMostrarCategorias($tabla, $item, $valor);

		return $respuesta;

	}

	/*=============================================
				Registro de Categorías
	=============================================*/

	public function ctrRegistroCategoria(){

		if(isset($_POST["rutaCategoria"])){

			if(preg_match('/^[a-zA-Z0-9-]+$/', $_POST["rutaCategoria"]) && 
			   preg_match('/^[a-zA-Z0-9]+$/', $_POST["tipoCategoria"]) && 
			   preg_match('/^[0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["descripcionCategoria"]) &&
			   preg_match('/^[0-9.]+$/', $_POST["continental_alta"]) &&
			   preg_match('/^[0-9.]+$/', $_POST["continental_baja"]) &&
			   preg_match('/^[0-9.]+$/', $_POST["americano_alta"]) &&
			   preg_match('/^[0-9.]+$/', $_POST["americano_baja"])){

				if(isset($_FILES["subirImgCategoria"]["tmp_name"]) && !empty($_FILES["subirImgCategoria"]["tmp_name"])){

					$infoImagen = @getimagesize($_FILES["subirImgCategoria"]["tmp_name"]);

					if(!$infoImagen || !in_array($_FILES["subirImgCategoria"]["type"], array("image/jpeg", "image/png"), true)){

						echo '<script>swal({type:"error",title:"¡CORREGIR!",text:"La imagen de la categoría debe ser JPG o PNG válida.",showConfirmButton:true,confirmButtonText:"Cerrar"}).then(function(result){if(result.value){history.back();}});</script>';

						return;

					}

					list($ancho, $alto) = $infoImagen;

					$nuevoAncho = 359;
					$nuevoAlto = 254;

					/*=============================================
					Creamos el directorio donde vamos a guardar la imagen
					=============================================*/

					$directorio = "vistas/img/".strtolower($_POST["tipoCategoria"]);
					$directorioFisico = RUTA_IMAGENES_ADMIN . "/" . strtolower($_POST["tipoCategoria"]);

					if(!is_dir($directorioFisico)){

						@mkdir($directorioFisico, 0755, true);

					}

					/*=============================================
					DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
					=============================================*/

					if($_FILES["subirImgCategoria"]["type"] == "image/jpeg"){

						$aleatorio = bin2hex(random_bytes(16));

						$ruta = $directorio."/".$aleatorio.".jpg";
						$archivoDestino = $directorioFisico."/".$aleatorio.".jpg";

						$origen = imagecreatefromjpeg($_FILES["subirImgCategoria"]["tmp_name"]);

						$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);	

						imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

						imagejpeg($destino, $archivoDestino);	

					}

					else if($_FILES["subirImgCategoria"]["type"] == "image/png"){

						$aleatorio = bin2hex(random_bytes(16));

						$ruta = $directorio."/".$aleatorio.".png";
						$archivoDestino = $directorioFisico."/".$aleatorio.".png";

						$origen = imagecreatefrompng($_FILES["subirImgCategoria"]["tmp_name"]);						

						$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

						imagealphablending($destino, FALSE);
			
						imagesavealpha($destino, TRUE);

						imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

						imagepng($destino, $archivoDestino);

					}else{

						echo'<script>

							swal({
									type:"error",
								  	title: "¡CORREGIR!",
								  	text: "¡No se permiten formatos diferentes a JPG y/o PNG!",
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

					$tabla = "categorias";

					$datos = array("ruta" => $_POST["rutaCategoria"],
								   "color" => $_POST["colorCategoria"],
								   "tipo" => $_POST["tipoCategoria"],
								   "img" => $ruta,
								   "descripcion" => $_POST["descripcionCategoria"],
								   "incluye" => $_POST["caracteristicasCategoria"],
								   "continental_alta" => $_POST["continental_alta"],
								   "continental_baja" => $_POST["continental_baja"],
								   "americano_alta" => $_POST["americano_alta"],
								   "americano_baja" => $_POST["americano_baja"]);

					$respuesta = ModeloCategorias::mdlRegistroCategoria($tabla, $datos);

					if($respuesta == "ok"){

						echo '<script>

							swal({
								type:"success",
							  	title: "¡CORRECTO!",
							  	text: "¡La Categoria ha sido creada exitosamente!",
							  	showConfirmButton: true,
								confirmButtonText: "Cerrar"
							  
							}).then(function(result){

									if(result.value){   
									    history.back();
									  } 
							});

						</script>';

					}	

				}else{

					echo '<script>swal({type:"error",title:"¡CORREGIR!",text:"Debes seleccionar una imagen para la categoría.",showConfirmButton:true,confirmButtonText:"Cerrar"}).then(function(result){if(result.value){history.back();}});</script>';

					return;

				}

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

	}

	/*=============================================
					Editar Categoria
	=============================================*/

	public function ctrEditarCategoria(){

		if(isset($_POST["idCategoria"])){
			$anterior = Seguridad::registroContenido('categorias', $_POST['idCategoria']);
			if (!$anterior || !preg_match('/^[a-zA-Z0-9 _-]+$/D', $anterior['tipo'])) { return; }
			$_POST['imgCategoriaActual'] = $anterior['img'];
			$_POST['editarTipoCategoria'] = $anterior['tipo'];

			if(preg_match('/^[a-zA-Z0-9-]+$/', $_POST["editarRutaCategoria"]) &&
			   preg_match('/^[0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["editarDescripcionCategoria"]) &&
			   preg_match('/^[0-9.]+$/', $_POST["editar_continental_alta"]) &&
			   preg_match('/^[0-9.]+$/', $_POST["editar_continental_baja"]) &&
			   preg_match('/^[0-9.]+$/', $_POST["editar_americano_alta"]) &&
			   preg_match('/^[0-9.]+$/', $_POST["editar_americano_baja"])){

			   	$ruta = $_POST["imgCategoriaActual"];
			
				if(isset($_FILES["editarImgCategoria"]["tmp_name"]) && !empty($_FILES["editarImgCategoria"]["tmp_name"])){				

					$infoImagen = @getimagesize($_FILES["editarImgCategoria"]["tmp_name"]);

					if(!$infoImagen || !in_array($_FILES["editarImgCategoria"]["type"], array("image/jpeg", "image/png"), true)){

						echo '<script>swal({type:"error",title:"¡CORREGIR!",text:"La imagen de la categoría debe ser JPG o PNG válida.",showConfirmButton:true,confirmButtonText:"Cerrar"}).then(function(result){if(result.value){history.back();}});</script>';

						return;

					}

					list($ancho, $alto) = $infoImagen;

					$nuevoAncho = 359;
					$nuevoAlto = 254;

					$directorio = "vistas/img/".strtolower($_POST["editarTipoCategoria"]);
					$directorioFisico = RUTA_IMAGENES_ADMIN . "/" . strtolower($_POST["editarTipoCategoria"]);

					if(!is_dir($directorioFisico)){

						@mkdir($directorioFisico, 0755, true);

					}
				
					/*=============================================
					PRIMERO PREGUNTAMOS SI EXISTE OTRA IMAGEN EN LA BD
					=============================================*/

					$rutaActual = (string)($_POST["imgCategoriaActual"] ?? "");

					/*=============================================
					DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
					=============================================*/

					if($_FILES["editarImgCategoria"]["type"] == "image/jpeg"){

						$aleatorio = bin2hex(random_bytes(16));

						$ruta = $directorio."/".$aleatorio.".jpg";
						$archivoDestino = $directorioFisico."/".$aleatorio.".jpg";

						$origen = imagecreatefromjpeg($_FILES["editarImgCategoria"]["tmp_name"]);

						$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);	

						imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

						imagejpeg($destino, $archivoDestino);	

					}

					else if($_FILES["editarImgCategoria"]["type"] == "image/png"){

						$aleatorio = bin2hex(random_bytes(16));

						$ruta = $directorio."/".$aleatorio.".png";
						$archivoDestino = $directorioFisico."/".$aleatorio.".png";

						$origen = imagecreatefrompng($_FILES["editarImgCategoria"]["tmp_name"]);						

						$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

						imagealphablending($destino, FALSE);
			
						imagesavealpha($destino, TRUE);

						imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

						imagepng($destino, $archivoDestino);

					}else{

						echo'<script>

							swal({
									type:"error",
								  	title: "¡CORREGIR!",
								  	text: "¡No se permiten formatos diferentes a JPG y/o PNG!",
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

				$tabla = "categorias";

			   	$datos = array("id"=> $_POST["idCategoria"],
			   		           "ruta" => $_POST["editarRutaCategoria"],
							   "color" => $_POST["editarColorCategoria"],
							   "tipo" => $_POST["editarTipoCategoria"],
							   "img" => $ruta,
							   "descripcion" => $_POST["editarDescripcionCategoria"],
							   "incluye" => $_POST["editarCaracteristicasCategoria"],
							   "continental_alta" => $_POST["editar_continental_alta"],
							   "continental_baja" => $_POST["editar_continental_baja"],
							   "americano_alta" => $_POST["editar_americano_alta"],
							   "americano_baja" => $_POST["editar_americano_baja"]);

				$respuesta = ModeloCategorias::mdlEditarCategoria($tabla, $datos);
				if ($respuesta === 'ok' && $anterior['img'] !== $ruta) { Seguridad::eliminarImagenSinUso($anterior['img']); }

				if($respuesta == "ok"){

					echo '<script>

						swal({
							type:"success",
						  	title: "¡CORRECTO!",
						  	text: "¡la Categoria ha sido actualizada!",
						  	showConfirmButton: true,
							confirmButtonText: "Cerrar"
						  
						}).then(function(result){

								if(result.value){   
								    history.back();
								  } 
						});

					</script>';
					
				}	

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
	
	}

	/*=============================================
	Validar existencia de habitaciones en categoría
	=============================================*/

	static public function ctrValidarCategoria($item, $valor){

		$tabla = "habitaciones";

		$respuesta = ModeloCategorias::mdlValidarCategoria($tabla, $item, $valor);

		return $respuesta;

	}

	/*=============================================
				Eliminar Categoria
	=============================================*/

	static public function ctrEliminarCategoria($id, $ruta, $tipo){
		$anterior = Seguridad::registroContenido('categorias', $id);
		if (!$anterior) { return 'error'; }
		$ruta = $anterior['img'];
		$tipo = $anterior['tipo'];
		
		$id = (int)$id;

		$habitaciones = ModeloCategorias::mdlValidarCategoria("habitaciones", "tipo_h", $id);

		if(is_array($habitaciones) && count($habitaciones) > 0){

			return "habitaciones";

		}

		$archivo = (strpos($ruta, "vistas/img/") === 0)
			? RUTA_IMAGENES_ADMIN . "/" . substr($ruta, strlen("vistas/img/"))
			: "";

		$respuesta = ModeloCategorias::mdlEliminarCategoria('categorias', $id);
		if ($respuesta !== 'ok') { return $respuesta; }
		Seguridad::eliminarImagenSinUso($ruta);

		$directorio = "";
		if(preg_match('/^[a-zA-Z0-9 _-]+$/D', $tipo)){
			$directorio = RUTA_IMAGENES_ADMIN . "/" . strtolower($tipo);
		}

		if($directorio !== "" && is_dir($directorio) && !is_link($directorio) && count(scandir($directorio)) === 2){

			@rmdir($directorio);

		}

		$tabla = "categorias";

		return $respuesta;

	}

}
