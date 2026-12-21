<?php

class ControladorRestaurante{

	/*=============================================
	Mostrar Restaurante
	=============================================*/

	static public function ctrMostrarRestaurante($item, $valor){

		$tabla = "restaurante";

		$respuesta = ModeloRestaurante::mdlMostrarRestaurante($tabla, $item, $valor);

		return $respuesta;

	}

	/*=============================================
	Registro Restaurante
	=============================================*/

	public function ctrRegistroRestaurante(){

		if(isset($_POST["descripcionRestaurante"])){

			if(preg_match('/^[\/\=\\&\\;\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["descripcionRestaurante"])){

				$ruta = "";

				if(isset($_FILES["subirImgRestaurante"]["tmp_name"]) && !empty($_FILES["subirImgRestaurante"]["tmp_name"])){

					$infoImagen = @getimagesize($_FILES["subirImgRestaurante"]["tmp_name"]);

					if(!$infoImagen){

						echo '<script>swal({type:"error",title:"¡CORREGIR!",text:"La imagen del plato no es válida.",showConfirmButton:true,confirmButtonText:"Cerrar"}).then(function(result){if(result.value){history.back();}});</script>';

						return;

					}

					list($ancho, $alto) = $infoImagen;

					$nuevoAncho = 169;
					$nuevoAlto = 169;

					/*=============================================
					NOMBRAMOS EL DIRECTORIO
					=============================================*/

					$directorio = "vistas/img/restaurante";
					$directorioFisico = RUTA_IMAGENES_ADMIN . "/restaurante";

					if(!is_dir($directorioFisico)){

						@mkdir($directorioFisico, 0755, true);

					}

					/*=============================================
					DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
					=============================================*/

					if($_FILES["subirImgRestaurante"]["type"] == "image/jpeg"){

						$aleatorio = bin2hex(random_bytes(16));

						$ruta = $directorio."/".$aleatorio.".jpg";
						$archivoDestino = $directorioFisico."/".$aleatorio.".jpg";

						$origen = imagecreatefromjpeg($_FILES["subirImgRestaurante"]["tmp_name"]);

						$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);	

						imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

						imagejpeg($destino, $archivoDestino);	

					}

					else if($_FILES["subirImgRestaurante"]["type"] == "image/png"){

						$aleatorio = bin2hex(random_bytes(16));

						$ruta = $directorio."/".$aleatorio.".png";
						$archivoDestino = $directorioFisico."/".$aleatorio.".png";

						$origen = imagecreatefrompng($_FILES["subirImgRestaurante"]["tmp_name"]);						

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

				if($ruta === ""){

					echo '<script>swal({type:"error",title:"¡CORREGIR!",text:"Debes seleccionar una imagen para el plato.",showConfirmButton:true,confirmButtonText:"Cerrar"}).then(function(result){if(result.value){history.back();}});</script>';

					return;

				}

				$tabla = "restaurante";

				$datos = array("descripcion" => $_POST["descripcionRestaurante"],
							   "img" => $ruta);

				$respuesta = ModeloRestaurante::mdlRegistroRestaurante($tabla, $datos);

				if($respuesta == "ok"){

					echo '<script>

						swal({
							type:"success",
						  	title: "¡CORRECTO!",
						  	text: "¡El plato del restaurante ha sido creado exitosamente!",
						  	showConfirmButton: true,
							confirmButtonText: "Cerrar"
						  
						}).then(function(result){

								if(result.value){   
								    window.location = "restaurante";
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

							window.location = "restaurante";

						}

					});	

				</script>';

			}

		}

	}

	/*=============================================
	Editar Restaurante
	=============================================*/

	public function ctrEditarRestaurante(){

		if(isset($_POST["idRestaurante"])){
			$anterior = Seguridad::registroContenido('restaurante', $_POST['idRestaurante']);
			if (!$anterior) { return; }
			$_POST['imgRestauranteActual'] = $anterior['img'];

			if(preg_match('/^[\/\=\\&\\;\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["editarDescripcionRestaurante"])){

				$rutaAnterior = isset($_POST["imgRestauranteActual"]) ? $_POST["imgRestauranteActual"] : "";
				$ruta = $rutaAnterior;

				if(isset($_FILES["editarImgRestaurante"]["tmp_name"]) && !empty($_FILES["editarImgRestaurante"]["tmp_name"])){

					$infoImagen = @getimagesize($_FILES["editarImgRestaurante"]["tmp_name"]);

					if(!$infoImagen){

						echo '<script>swal({type:"error",title:"¡CORREGIR!",text:"La imagen del plato no es válida.",showConfirmButton:true,confirmButtonText:"Cerrar"}).then(function(result){if(result.value){history.back();}});</script>';

						return;

					}

					list($ancho, $alto) = $infoImagen;

					$nuevoAncho = 169;
					$nuevoAlto = 169;

					/*=============================================
					NOMBRAMOS EL DIRECTORIO
					=============================================*/

					$directorio = "vistas/img/restaurante";
					$directorioFisico = RUTA_IMAGENES_ADMIN . "/restaurante";

					if(!is_dir($directorioFisico)){

						@mkdir($directorioFisico, 0755, true);

					}

					/*=============================================
					DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
					=============================================*/

					if($_FILES["editarImgRestaurante"]["type"] == "image/jpeg"){

						$aleatorio = bin2hex(random_bytes(16));

						$ruta = $directorio."/".$aleatorio.".jpg";
						$archivoDestino = $directorioFisico."/".$aleatorio.".jpg";

						$origen = imagecreatefromjpeg($_FILES["editarImgRestaurante"]["tmp_name"]);

						$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);	

						imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

						imagejpeg($destino, $archivoDestino);	

					}

					else if($_FILES["editarImgRestaurante"]["type"] == "image/png"){

						$aleatorio = bin2hex(random_bytes(16));

						$ruta = $directorio."/".$aleatorio.".png";
						$archivoDestino = $directorioFisico."/".$aleatorio.".png";

						$origen = imagecreatefrompng($_FILES["editarImgRestaurante"]["tmp_name"]);						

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

				$tabla = "restaurante";

				$datos = array("id" => $_POST["idRestaurante"],
								"descripcion" => $_POST["editarDescripcionRestaurante"],
							   "img" => $ruta);

				$respuesta = ModeloRestaurante::mdlEditarRestaurante($tabla, $datos);
				if ($respuesta === 'ok' && $anterior['img'] !== $ruta) { Seguridad::eliminarImagenSinUso($anterior['img']); }

				if($respuesta == "ok"){

					echo '<script>

						swal({
							type:"success",
						  	title: "¡CORRECTO!",
						  	text: "¡El plato del restaurante ha sido editado exitosamente!",
						  	showConfirmButton: true,
							confirmButtonText: "Cerrar"
						  
						}).then(function(result){

								if(result.value){   
								    window.location = "restaurante";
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

							window.location = "restaurante";

						}

					});	

				</script>';

			}

		}

	}

	/*=============================================
				Eliminar Restaurante
	=============================================*/

	static public function ctrEliminarRestaurante($id, $ruta){
		$anterior = Seguridad::registroContenido('restaurante', $id);
		if (!$anterior) { return 'error'; }
		$ruta = $anterior['img'];
		
		$archivo = (strpos($ruta, "vistas/img/") === 0)
			? RUTA_IMAGENES_ADMIN . "/" . substr($ruta, strlen("vistas/img/"))
			: "";


		$tabla = "restaurante";

		$respuesta = ModeloRestaurante::mdlEliminarRestaurante($tabla, $id);
		if ($respuesta === 'ok') { Seguridad::eliminarImagenSinUso($ruta); }

		return $respuesta;

	}

}
