<?php

class ControladorAdministradores {

	/*=============================================
				Ingreso Administradores
	=============================================*/

	public function ctrIngresoAdministradores(){

		if(isset($_POST["ingresoUsuario"])){

			$usuarioIngreso = isset($_POST["ingresoUsuario"]) ? trim((string)$_POST["ingresoUsuario"]) : "";
			$passwordIngreso = isset($_POST["ingresoPassword"]) ? (string)$_POST["ingresoPassword"] : "";
			if (!Seguridad::limitar('login-admin', $usuarioIngreso)) {
				echo '<div role="alert" class="alert alert-warning">Demasiados intentos. Espera 15 minutos.</div>';
				return;
			}

			if(preg_match('/^[a-zA-Z0-9]+$/', $usuarioIngreso) && $passwordIngreso !== ""){

			   	$tabla = "administradores";
			    $item = "usuario";
			    $valor = $usuarioIngreso;

			   	$respuesta = ModeloAdministradores::mdlMostrarAdministradores($tabla, $item, $valor);

			   		/*=============================================
					VALIDAMOS USUARIO, ESTADO Y CONTRASEÑA
					(password_verify compara en tiempo constante y
					sirve tanto para hashes nuevos como antiguos)
					=============================================*/

			   		if($respuesta &&
			   		   $respuesta["estado"] == 1 &&
			   		   password_verify($_POST["ingresoPassword"], $respuesta["password"])){

			   			/* Evita fijación de sesión */
			   			session_regenerate_id(true);

			   			$_SESSION["validarSesionBackend"] = "ok";
				 		$_SESSION["idBackend"] = $respuesta["id"];
						$_SESSION['firmaAdmin'] = hash('sha256', $respuesta['password']);
				 		$_SESSION["ultimaActividadBackend"] = time();

				 		echo '<script>

							window.location = "'.URL_BACKEND.'/inicio";

				 		</script>';
			   		
			 		}else{

			 	usleep(700000);

			 	echo "<div class='alert alert-danger mt-3 small'>ERROR: Usuario y/o contraseña incorrectos</div>";

			 		}


			}else{

				echo "<div class='alert alert-danger mt-3 small'>ERROR: No se permiten caracteres especiales</div>";
			}
		}
	}

/*=============================================
		Mostrar Administradores
=============================================*/

static public function ctrMostrarAdministradores($item, $valor){

		$tabla = "administradores";

		$respuesta = ModeloAdministradores::mdlMostrarAdministradores($tabla, $item, $valor);

		return $respuesta;

	}

	/*=============================================
				Registro de administrador
	=============================================*/
	public function ctrRegistroAdministrador(){

		if(isset($_POST["registroNombre"])){

			$passwordRegistro = isset($_POST["registroPassword"]) ? (string)$_POST["registroPassword"] : "";
			$perfilRegistro = isset($_POST["registroPerfil"]) ? (string)$_POST["registroPerfil"] : "";

			if(preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/', $_POST["registroNombre"]) &&
			   preg_match('/^[a-zA-Z0-9]+$/', $_POST["registroUsuario"]) &&
			   strlen($passwordRegistro) >= 8 &&
			   in_array($perfilRegistro, array("Administrador", "Empleado"), true)){

			   	$encriptarPassword = password_hash($passwordRegistro, PASSWORD_DEFAULT);

				$tabla = "administradores";

				$datos = array("nombre" => $_POST["registroNombre"],
							   "usuario" =>  $_POST["registroUsuario"],
							   "password" => $encriptarPassword,
							   "perfil" => $perfilRegistro,
							   "estado" => 0);

				
				$respuesta = ModeloAdministradores::mdlRegistroAdministradores($tabla, $datos);
				
				if($respuesta == "ok"){

					echo'<script>

						swal({
								type:"success",
							  	title: "¡CORRECTO!",
							  	text: "El administrador ha sido creado correctamente",
							  	showConfirmButton: true,
								confirmButtonText: "Cerrar"
							  
						}).then(function(result){

								if(result.value){   
								    window.location = "administradores";
								  } 
						});

					</script>';

				}


			}else{

				echo "<div class='alert alert-danger mt-3 small'>ERROR: Revisa el nombre, usuario, perfil y usa una contraseña de al menos 8 caracteres</div>";
			}

		}


	}


	/*=============================================
				Editar administrador
	=============================================*/
	public function ctrEditarAdministrador(){

		if(isset($_POST["editarNombre"])){

			$idEditar = isset($_POST["editarId"]) ? (int)$_POST["editarId"] : 0;
			$perfilEditar = isset($_POST["editarPerfil"]) ? (string)$_POST["editarPerfil"] : "";
			$passwordEditar = isset($_POST["editarPassword"]) ? (string)$_POST["editarPassword"] : "";

			if(preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/', $_POST["editarNombre"]) &&
			   preg_match('/^[a-zA-Z0-9]+$/', $_POST["editarUsuario"]) &&
			   $idEditar > 0 &&
			   in_array($perfilEditar, array("Administrador", "Empleado"), true)){

				if($idEditar === 1 && $perfilEditar !== "Administrador"){

					echo "<div class='alert alert-danger mt-3 small'>ERROR: El administrador principal debe conservar el perfil Administrador</div>";

					return;

				}

			   	if($passwordEditar !== ""){

			   		if(strlen($passwordEditar) >= 8){

			   			$password = password_hash($passwordEditar, PASSWORD_DEFAULT);  			

			   		}else{

			   			echo "<div class='alert alert-danger mt-3 small'>ERROR: La contraseña debe tener al menos 8 caracteres</div>";

			   			return;

			   		}

			   	}else{

			   		$adminActual = ModeloAdministradores::mdlMostrarAdministradores("administradores", "id", $idEditar);

			   		if(!$adminActual){

			   			echo "<div class='alert alert-danger mt-3 small'>ERROR: El administrador no existe</div>";

			   			return;

			   		}

			   		$password = $adminActual["password"];
			   	}

				$tabla = "administradores";

				$datos = array("id"=> $idEditar,
							   "nombre" => $_POST["editarNombre"],
							   "usuario" =>  $_POST["editarUsuario"],
							   "password" => $password,
							   "perfil" => $perfilEditar);

				
				$respuesta = ModeloAdministradores::mdlEditarAdministrador($tabla, $datos);
				
				if($respuesta == "ok"){

					echo'<script>

						swal({
								type:"success",
							  	title: "¡CORRECTO!",
							  	text: "El administrador ha sido editado correctamente",
							  	showConfirmButton: true,
								confirmButtonText: "Cerrar"
							  
						}).then(function(result){

								if(result.value){   
								    window.location = "administradores";
								  } 
						});

					</script>';

				}


			}else{

				echo "<div class='alert alert-danger mt-3 small'>ERROR: Revisa el nombre, usuario, perfil y la contraseña (mínimo 8 caracteres)</div>";
			}

		}

	}

	/*=============================================
				Eliminar Administrador
	=============================================*/

	static public function ctrEliminarAdministrador($id){

		$id = (int)$id;

		if($id <= 0){

			return "error";

		}

		if($id === 1 || (isset($_SESSION["idBackend"]) && $id === (int)$_SESSION["idBackend"])){

			return "protegido";

		}

		$tabla = "administradores";

		$respuesta = ModeloAdministradores::mdlEliminarAdministrador($tabla, $id);

		return $respuesta;

	}



}
