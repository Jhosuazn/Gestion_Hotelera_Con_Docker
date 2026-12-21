<?php

class ControladorRecorrido{

	/*=============================================
				Mostrar Recorrido
	=============================================*/

	static public function ctrMostrarRecorrido($item, $valor){

		$tabla = "recorrido";

		$respuesta = ModeloRecorrido::mdlMostrarRecorrido($tabla, $item, $valor);

		return $respuesta;

	}

	/*=============================================
	Registro Recorrido
	=============================================*/

	public function ctrRegistroRecorrido(){

		if(isset($_POST["tituloRecorrido"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["tituloRecorrido"]) && 
			   preg_match('/^[\/\=\\&\\;\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["descripcionRecorrido"])){

				$imgPeqTmp = isset($_FILES["subirImgPeqRecorrido"]["tmp_name"]) ? $_FILES["subirImgPeqRecorrido"]["tmp_name"] : "";
				$imgGrandeTmp = isset($_FILES["subirImgGrandeRecorrido"]["tmp_name"]) ? $_FILES["subirImgGrandeRecorrido"]["tmp_name"] : "";

				if($imgPeqTmp === "" || $imgGrandeTmp === ""){

					echo '<script>
						swal({
							type:"error",
							title: "¡CORREGIR!",
							text: "Debes seleccionar la imagen pequeña y la imagen grande del recorrido.",
							showConfirmButton: true,
							confirmButtonText: "Cerrar"
						}).then(function(result){
							if(result.value){ history.back(); }
						});
					</script>';

					return;

				}

				$infoImgPeq = @getimagesize($imgPeqTmp);
				$infoImgGrande = @getimagesize($imgGrandeTmp);

				if(!$infoImgPeq || !$infoImgGrande){

					echo '<script>
						swal({
							type:"error",
							title: "¡CORREGIR!",
							text: "Las imágenes seleccionadas no son válidas.",
							showConfirmButton: true,
							confirmButtonText: "Cerrar"
						}).then(function(result){
							if(result.value){ history.back(); }
						});
					</script>';

					return;

				}

				if(isset($_FILES["subirImgPeqRecorrido"]["tmp_name"]) && !empty($_FILES["subirImgPeqRecorrido"]["tmp_name"])){

					list($ancho, $alto) = $infoImgPeq;

					$nuevoAncho = 455;
					$nuevoAlto = 280;

					/*=============================================
					NOMBRAMOS EL DIRECTORIO
					=============================================*/

					$directorio = "vistas/img/recorrido";
					$directorioFisico = RUTA_IMAGENES_ADMIN . "/recorrido";

					if(!is_dir($directorioFisico)){

						@mkdir($directorioFisico, 0755, true);

					}

					/*=============================================
					DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
					=============================================*/

					if($_FILES["subirImgPeqRecorrido"]["type"] == "image/jpeg"){

						$aleatorio = bin2hex(random_bytes(16));

						$rutaImgPeq = $directorio."/".$aleatorio.".jpg";
						$archivoDestino = $directorioFisico."/".$aleatorio.".jpg";

						$origen = imagecreatefromjpeg($_FILES["subirImgPeqRecorrido"]["tmp_name"]);

						$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);	

						imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

						imagejpeg($destino, $archivoDestino);	

					}

					else if($_FILES["subirImgPeqRecorrido"]["type"] == "image/png"){

						$aleatorio = bin2hex(random_bytes(16));

						$rutaImgPeq = $directorio."/".$aleatorio.".png";
						$archivoDestino = $directorioFisico."/".$aleatorio.".png";

						$origen = imagecreatefrompng($_FILES["subirImgPeqRecorrido"]["tmp_name"]);						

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

				if(isset($_FILES["subirImgGrandeRecorrido"]["tmp_name"]) && !empty($_FILES["subirImgGrandeRecorrido"]["tmp_name"])){

					list($ancho, $alto) = getimagesize($_FILES["subirImgGrandeRecorrido"]["tmp_name"]);

					$nuevoAncho = 650;
					$nuevoAlto = 450;

					/*=============================================
					NOMBRAMOS EL DIRECTORIO
					=============================================*/

					$directorio = "vistas/img/recorrido";
					$directorioFisico = RUTA_IMAGENES_ADMIN . "/recorrido";

					if(!is_dir($directorioFisico)){

						@mkdir($directorioFisico, 0755, true);

					}

					/*=============================================
					DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
					=============================================*/

					if($_FILES["subirImgGrandeRecorrido"]["type"] == "image/jpeg"){

						$aleatorio = bin2hex(random_bytes(16));

						$rutaImgGrande = $directorio."/".$aleatorio.".jpg";
						$archivoDestino = $directorioFisico."/".$aleatorio.".jpg";

						$origen = imagecreatefromjpeg($_FILES["subirImgGrandeRecorrido"]["tmp_name"]);

						$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);	

						imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

						imagejpeg($destino, $archivoDestino);	

					}

					else if($_FILES["subirImgGrandeRecorrido"]["type"] == "image/png"){

						$aleatorio = bin2hex(random_bytes(16));

						$rutaImgGrande = $directorio."/".$aleatorio.".png";
						$archivoDestino = $directorioFisico."/".$aleatorio.".png";

						$origen = imagecreatefrompng($_FILES["subirImgGrandeRecorrido"]["tmp_name"]);						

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

				$tabla = "recorrido";

				$datos = array("titulo" => strtoupper($_POST["tituloRecorrido"]),
							   "descripcion" => $_POST["descripcionRecorrido"],
							   "foto_peq" => $rutaImgPeq,
							   "foto_grande" => $rutaImgGrande);

				$respuesta = ModeloRecorrido::mdlRegistroRecorrido($tabla, $datos);

				if($respuesta == "ok"){

					echo '<script>

						swal({
							type:"success",
						  	title: "¡CORRECTO!",
						  	text: "¡El recorrido ha sido creado exitosamente!",
						  	showConfirmButton: true,
							confirmButtonText: "Cerrar"
						  
						}).then(function(result){

								if(result.value){   
								    window.location = "recorrido";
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

							window.location = "recorrido";

						}

					});	

				</script>';

			}

		}

	}

	/*=============================================
					Editar Recorrido
	=============================================*/

	public function ctrEditarRecorrido(){

		if(isset($_POST["idRecorrido"])){
			$anterior = Seguridad::registroContenido('recorrido', $_POST['idRecorrido']);
			if (!$anterior) { return; }
			$_POST['imgPeqRecorridoActual'] = $anterior['foto_peq'];
			$_POST['imgGrandeRecorridoActual'] = $anterior['foto_grande'];

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["editarRecorrido"]) && 
			   preg_match('/^[\/\=\\&\\;\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["editarDescripcionRecorrido"])){

			   	$rutaImgPeq = $_POST["imgPeqRecorridoActual"];
			   	$rutaImgGrande = $_POST["imgGrandeRecorridoActual"];
			
				if(isset($_FILES["editarImgPeqRecorrido"]["tmp_name"]) && !empty($_FILES["editarImgPeqRecorrido"]["tmp_name"])){				

					$infoPeq = @getimagesize($_FILES["editarImgPeqRecorrido"]["tmp_name"]);

					if(!$infoPeq){

						echo '<script>swal({type:"error",title:"¡CORREGIR!",text:"La imagen pequeña no es válida.",showConfirmButton:true,confirmButtonText:"Cerrar"}).then(function(result){if(result.value){history.back();}});</script>';

						return;

					}

					list($ancho, $alto) = $infoPeq;

					$nuevoAncho = 455;
					$nuevoAlto = 280;

					/*=============================================
					CREAMOS EL DIRECTORIO DONDE VAMOS A GUARDAR LA FOTO DEL USUARIO
					=============================================*/

					$directorio = "vistas/img/recorrido";
					$directorioFisico = RUTA_IMAGENES_ADMIN . "/recorrido";

					if(!is_dir($directorioFisico)){

						@mkdir($directorioFisico, 0755, true);

					}
				
					/*=============================================
					PRIMERO PREGUNTAMOS SI EXISTE OTRA IMAGEN EN LA BD
					=============================================*/

					$rutaActual = (string)($_POST["imgPeqRecorridoActual"] ?? "");

					/*=============================================
					DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
					=============================================*/

					if($_FILES["editarImgPeqRecorrido"]["type"] == "image/jpeg"){

						$aleatorio = bin2hex(random_bytes(16));

						$rutaImgPeq = $directorio."/".$aleatorio.".jpg";
						$archivoDestino = $directorioFisico."/".$aleatorio.".jpg";

						$origen = imagecreatefromjpeg($_FILES["editarImgPeqRecorrido"]["tmp_name"]);

						$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);	

						imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

						imagejpeg($destino, $archivoDestino);	

					}

					else if($_FILES["editarImgPeqRecorrido"]["type"] == "image/png"){

						$aleatorio = bin2hex(random_bytes(16));

						$rutaImgPeq = $directorio."/".$aleatorio.".png";
						$archivoDestino = $directorioFisico."/".$aleatorio.".png";

						$origen = imagecreatefrompng($_FILES["editarImgPeqRecorrido"]["tmp_name"]);						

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

				if(isset($_FILES["editarImgGrandeRecorrido"]["tmp_name"]) && !empty($_FILES["editarImgGrandeRecorrido"]["tmp_name"])){				

					$infoGrande = @getimagesize($_FILES["editarImgGrandeRecorrido"]["tmp_name"]);

					if(!$infoGrande){

						echo '<script>swal({type:"error",title:"¡CORREGIR!",text:"La imagen grande no es válida.",showConfirmButton:true,confirmButtonText:"Cerrar"}).then(function(result){if(result.value){history.back();}});</script>';

						return;

					}

					list($ancho, $alto) = $infoGrande;

					$nuevoAncho = 650;
					$nuevoAlto = 450;

					/*=============================================
					CREAMOS EL DIRECTORIO DONDE VAMOS A GUARDAR LA FOTO DEL USUARIO
					=============================================*/

					$directorio = "vistas/img/recorrido";
					$directorioFisico = RUTA_IMAGENES_ADMIN . "/recorrido";

					if(!is_dir($directorioFisico)){

						@mkdir($directorioFisico, 0755, true);

					}
				
					/*=============================================
					PRIMERO PREGUNTAMOS SI EXISTE OTRA IMAGEN EN LA BD
					=============================================*/

					$rutaActual = (string)($_POST["imgGrandeRecorridoActual"] ?? "");

					/*=============================================
					DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
					=============================================*/

					if($_FILES["editarImgGrandeRecorrido"]["type"] == "image/jpeg"){

						$aleatorio = bin2hex(random_bytes(16));

						$rutaImgGrande = $directorio."/".$aleatorio.".jpg";
						$archivoDestino = $directorioFisico."/".$aleatorio.".jpg";

						$origen = imagecreatefromjpeg($_FILES["editarImgGrandeRecorrido"]["tmp_name"]);

						$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);	

						imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

						imagejpeg($destino, $archivoDestino);	

					}

					else if($_FILES["editarImgGrandeRecorrido"]["type"] == "image/png"){

						$aleatorio = bin2hex(random_bytes(16));

						$rutaImgGrande = $directorio."/".$aleatorio.".png";
						$archivoDestino = $directorioFisico."/".$aleatorio.".png";

						$origen = imagecreatefrompng($_FILES["editarImgGrandeRecorrido"]["tmp_name"]);						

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

				$tabla = "recorrido";

				$datos = array("id"=> $_POST["idRecorrido"],
					           "titulo" => $_POST["editarRecorrido"],
							   "descripcion" => $_POST["editarDescripcionRecorrido"],
							   "foto_peq" => $rutaImgPeq,
							   "foto_grande" => $rutaImgGrande);

				$respuesta = ModeloRecorrido::mdlEditarRecorrido($tabla, $datos);
				if ($respuesta === 'ok') {
					Seguridad::eliminarImagenSinUso($anterior['foto_peq']);
					Seguridad::eliminarImagenSinUso($anterior['foto_grande']);
				}

				if($respuesta == "ok"){

					echo '<script>

						swal({
							type:"success",
						  	title: "¡CORRECTO!",
						  	text: "¡El Recorrido ha sido actualizado!",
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
					Eliminar Recorrido
	=============================================*/

	static public function ctrEliminarRecorrido($id, $rutaPeq, $rutaGrande){
		$anterior = Seguridad::registroContenido('recorrido', $id);
		if (!$anterior) { return 'error'; }
		$rutaPeq = $anterior['foto_peq']; $rutaGrande = $anterior['foto_grande'];
		
		$archivoPeq = (strpos($rutaPeq, "vistas/img/") === 0)
			? RUTA_IMAGENES_ADMIN . "/" . substr($rutaPeq, strlen("vistas/img/"))
			: "";
		$archivoGrande = (strpos($rutaGrande, "vistas/img/") === 0)
			? RUTA_IMAGENES_ADMIN . "/" . substr($rutaGrande, strlen("vistas/img/"))
			: "";


		$tabla = "recorrido";

		$respuesta = ModeloRecorrido::mdlEliminarRecorrido($tabla, $id);
		if ($respuesta === 'ok') {
			Seguridad::eliminarImagenSinUso($rutaPeq);
			Seguridad::eliminarImagenSinUso($rutaGrande);
		}

		return $respuesta;

	}

}

	
