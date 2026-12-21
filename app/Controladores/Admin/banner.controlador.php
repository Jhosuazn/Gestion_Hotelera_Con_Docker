<?php

class ControladorBanner {

	/*=============================================
				Mostrar Banner
	=============================================*/

	static public function ctrMostrarBanner($item, $valor){

		$tabla = "banner";

		$respuesta = ModeloBanner::mdlMostrarBanner($tabla, $item, $valor);

		return $respuesta;
	
	}

	/*=============================================
				Registro de Banner
	=============================================*/

	public function ctrRegistroBanner(){

		if(isset($_FILES["subirBanner"]["tmp_name"]) && !empty($_FILES["subirBanner"]["tmp_name"])){

			$infoImagen = @getimagesize($_FILES["subirBanner"]["tmp_name"]);

			if(!$infoImagen || !in_array($_FILES["subirBanner"]["type"], array("image/jpeg", "image/png"), true)){

				echo '<script>swal({type:"error",title:"¡CORREGIR!",text:"El banner debe ser una imagen JPG o PNG válida.",showConfirmButton:true,confirmButtonText:"Cerrar"}).then(function(result){if(result.value){history.back();}});</script>';

				return;

			}

			list($ancho, $alto) = $infoImagen;

			$nuevoAncho = 1440;
			$nuevoAlto = 600;

			/*=============================================
			CREAMOS EL DIRECTORIO DONDE VAMOS A GUARDAR LA FOTO DEL BANNER
			=============================================*/

			$directorio = "vistas/img/banner";
			$directorioFisico = RUTA_IMAGENES_ADMIN . "/banner";

			if(!is_dir($directorioFisico)){
				@mkdir($directorioFisico, 0755, true);
			}

			/*=============================================
			DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
			=============================================*/

			if($_FILES["subirBanner"]["type"] == "image/jpeg"){

				$aleatorio = bin2hex(random_bytes(16));

				$ruta = $directorio."/".$aleatorio.".jpg";
				$archivoDestino = $directorioFisico."/".$aleatorio.".jpg";

				$origen = imagecreatefromjpeg($_FILES["subirBanner"]["tmp_name"]);

				$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);	

				imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

				imagejpeg($destino, $archivoDestino);	

			}

			else if($_FILES["subirBanner"]["type"] == "image/png"){

				$aleatorio = bin2hex(random_bytes(16));

				$ruta = $directorio."/".$aleatorio.".png";
				$archivoDestino = $directorioFisico."/".$aleatorio.".png";

				$origen = imagecreatefrompng($_FILES["subirBanner"]["tmp_name"]);						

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

			$tabla = "banner";

			$respuesta = ModeloBanner::mdlRegistroBanner($tabla, $ruta);

			if($respuesta == "ok"){

				echo '<script>

					swal({
						type:"success",
					  	title: "¡CORRECTO!",
					  	text: "¡La imagen del banner ha sido creada exitosamente!",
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

			echo '<script>swal({type:"error",title:"¡CORREGIR!",text:"Debes seleccionar una imagen para el banner.",showConfirmButton:true,confirmButtonText:"Cerrar"}).then(function(result){if(result.value){history.back();}});</script>';

		}

	
	}

	/*=============================================
	Editar Banner
	=============================================*/

	public function ctrEditarBanner(){

		if(isset($_POST["idBanner"])){
			$anterior = Seguridad::registroContenido('banner', $_POST['idBanner']);
			if (!$anterior) { return; }
			$_POST['bannerActual'] = $anterior['img'];
			
			if(isset($_FILES["editarBanner"]["tmp_name"]) && !empty($_FILES["editarBanner"]["tmp_name"])){				

				$infoImagen = @getimagesize($_FILES["editarBanner"]["tmp_name"]);

				if(!$infoImagen || !in_array($_FILES["editarBanner"]["type"], array("image/jpeg", "image/png"), true)){

					echo '<script>swal({type:"error",title:"¡CORREGIR!",text:"El banner debe ser una imagen JPG o PNG válida.",showConfirmButton:true,confirmButtonText:"Cerrar"}).then(function(result){if(result.value){history.back();}});</script>';

					return;

				}

				list($ancho, $alto) = $infoImagen;

				$nuevoAncho = 1440;
				$nuevoAlto = 600;

				/*=============================================
				CREAMOS EL DIRECTORIO DONDE VAMOS A GUARDAR LA FOTO DEL BANNER
				=============================================*/

				$directorio = "vistas/img/banner";
				$directorioFisico = RUTA_IMAGENES_ADMIN . "/banner";

				if(!is_dir($directorioFisico)){
					@mkdir($directorioFisico, 0755, true);
				}
			
				/*=============================================
				PRIMERO PREGUNTAMOS SI EXISTE OTRA IMAGEN EN LA BD
				=============================================*/

				$rutaActual = (string)($_POST["bannerActual"] ?? "");

				/*=============================================
				DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
				=============================================*/

				if($_FILES["editarBanner"]["type"] == "image/jpeg"){

					$aleatorio = bin2hex(random_bytes(16));

					$ruta = $directorio."/".$aleatorio.".jpg";
					$archivoDestino = $directorioFisico."/".$aleatorio.".jpg";

					$origen = imagecreatefromjpeg($_FILES["editarBanner"]["tmp_name"]);

					$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);	

					imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

					imagejpeg($destino, $archivoDestino);	

				}

				else if($_FILES["editarBanner"]["type"] == "image/png"){

					$aleatorio = bin2hex(random_bytes(16));

					$ruta = $directorio."/".$aleatorio.".png";
					$archivoDestino = $directorioFisico."/".$aleatorio.".png";

					$origen = imagecreatefrompng($_FILES["editarBanner"]["tmp_name"]);						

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

				$tabla = "banner";
				$id = $_POST["idBanner"];

				$respuesta = ModeloBanner::mdlEditarBanner($tabla, $id, $ruta);
				if ($respuesta === 'ok' && $rutaActual !== $ruta) { Seguridad::eliminarImagenSinUso($rutaActual); }

				if($respuesta == "ok"){

					echo '<script>

						swal({
							type:"success",
						  	title: "¡CORRECTO!",
						  	text: "¡La imagen del banner ha sido actualizada!",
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

	}

	/*=============================================
					Eliminar Banner
	=============================================*/

	static public function ctrEliminarBanner($id, $ruta){
		$anterior = Seguridad::registroContenido('banner', $id);
		if (!$anterior) { return 'error'; }
		$ruta = $anterior['img'];
		
		$archivo = (strpos($ruta, "vistas/img/") === 0)
			? RUTA_IMAGENES_ADMIN . "/" . substr($ruta, strlen("vistas/img/"))
			: "";


		$tabla = "banner";

		$respuesta = ModeloBanner::mdlEliminarBanner($tabla, $id);
		if ($respuesta === 'ok') { Seguridad::eliminarImagenSinUso($ruta); }

		return $respuesta;

	}

}



	
