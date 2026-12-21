<?php
require_once __DIR__ . '/../../../../Controladores/Cliente/pagos.controlador.php';
$seleccionReserva = ControladorPagos::ctrDatosReservaPendiente();

$item = "id_u";
$valor = $_SESSION["id"];

$usuario = ControladorUsuarios::ctrMostrarUsuario($item, $valor);
$reservas = ControladorReservas::ctrMostrarReservasUsuario($valor);

$hoy = date("Y-m-d");
$noVencidas = 0;
$vencidas = 0;

foreach ($reservas as $key => $value) {
	
	if($value['estado_reserva'] === 'cancelada' || $value['estado_pago'] === 'rechazado'){

		continue;

	}

	if($hoy >= $value["fecha_ingreso"]){

		++$vencidas;		
	
	}else{

		++$noVencidas;

	}

}

?>


<!--=====================================
					INFO PERFIL
======================================-->

<div class="infoPerfil container-fluid bg-white p-0 pb-5 pb-5">
	
	<div class="container">
		
		<div class="row">

			<!--=====================================
							BLOQUE IZQ
			======================================-->
			
			<div class="col-12 col-lg-4 colIzqPerfil p-0 px-lg-3">
				
				<div class="cabeceraPerfil pt-4">

				<?php if ($usuario["modo"] == "facebook"): ?>

					<a href="#" class="float-left lead text-white pt-1 px-3 mb-4 salir">
						<h5><i class="fas fa-chevron-left"></i> SALIR</h5>
					</a>

				<?php else: ?>
					
					<a href="<?php echo $ruta;  ?>salir" class="float-left lead text-white pt-1 px-3 mb-4">
						<h5><i class="fas fa-chevron-left"></i> SALIR</h5>
					</a>

				<?php endif ?>
					
					

					<div class="clearfix"></div>

					<h1 class="text-white p-2 pb-lg-5 text-center text-lg-left">MI PERFIL</h1>	
				</div>

				<!--=====================================
									PERFIL
				======================================-->

				<div class="descripcionPerfil">
					
					<figure class="text-center imgPerfil">

					<?php if ($usuario["foto"] == ""): ?>

						<img src="<?php echo $servidor; ?>vistas/img/usuarios/default/default.png" class="img-fluid rounded-circle">

					<?php else: ?>

						<?php if ($usuario["modo"] == "directo"): ?>

											<img src="<?php echo htmlspecialchars($servidor.$usuario["foto"], ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid rounded-circle" alt="Foto de perfil">
						
						<?php else: ?>	

											<img src="<?php echo htmlspecialchars($usuario['foto'], ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid rounded-circle" alt="Foto de perfil">
							
						<?php endif ?>
						
					<?php endif ?>
										
					</figure>

					<div id="accordion">

						<div class="card">

							<div class="card-header">
								<a class="card-link" data-toggle="collapse" href="#collapseOne">
									MIS RESERVAS
								</a>
							</div>

							<div id="collapseOne" class="collapse show" data-parent="#accordion">

								<ul class="card-body p-0">

									<li class="px-2 misReservas" style="background:#FFFDF4"> <?php echo $noVencidas; ?> Por vencerse</li>
									<li class="px-2 text-white misReservas" style="background:#CEC5B6"> <?php echo $vencidas; ?> vencidas</li>

								</ul>

								<!--=====================================
										TABLA RESERVAS MÓVIL
								======================================-->


								<?php

								 	if(!$reservas){

								     	echo ' <div class="d-lg-none d-flex py-2">Aún no tiene reservas realizadas</div>';

								     }
		   

								    foreach ($reservas as $key => $value) {
								    	
								    		$habitacion = ControladorHabitaciones::ctrMostrarHabitacion($value["id_habitacion"]) ?: array('tipo_h' => 0, 'estilo' => 'Histórica');
						    			$categoria = ControladorCategorias::ctrMostrarCategoria($habitacion["tipo_h"]) ?: array('tipo' => 'Habitación');
						    			$testimonio = ControladorReservas::ctrMostrarTestimonios("id_res", $value["id_reserva"]);

						    			if($value["fecha_ingreso"] == "0000-00-00"){

						    				continue;

						    			}

						    			$descHabitacionMovil = htmlspecialchars($categoria["tipo"]." ".$habitacion["estilo"], ENT_QUOTES, "UTF-8");
						    			$fechaIngresoMovil = htmlspecialchars($value["fecha_ingreso"] ?? 'Sin fecha histórica', ENT_QUOTES, "UTF-8");
						    			$fechaSalidaMovil = htmlspecialchars($value["fecha_salida"] ?? 'Sin fecha histórica', ENT_QUOTES, "UTF-8");
						    			$estadoPagoMovil = (isset($value["estado_pago"]) && $value["estado_pago"] !== "") ? $value["estado_pago"] : "pagado";
										if ($value['estado_reserva'] === 'cancelada') { $estadoPagoMovil = 'Cancelada · ' . $estadoPagoMovil; }
						    			$claseEstadoMovil = ($estadoPagoMovil === "pagado") ? "success" : (($estadoPagoMovil === "pendiente" || $estadoPagoMovil === "por confirmar") ? "warning" : "danger");
						    			$badgeEstadoMovil = '<span class="badge badge-'.$claseEstadoMovil.'">'.htmlspecialchars($estadoPagoMovil, ENT_QUOTES, "UTF-8").'</span>';
						    			$idTestimonioMovil = (int)($testimonio[0]["id_testimonio"] ?? 0);
						    			$textoTestimonioMovil = htmlspecialchars($testimonio[0]["testimonio"] ?? '', ENT_QUOTES, "UTF-8");

						    			echo '<div class="d-lg-none d-flex py-2">
									
												<div class="p-2 flex-grow-1">

													<h5>'.$descHabitacionMovil.'</h5>
													<h5 class="small text-gray-dark">Del '.$fechaIngresoMovil.' al '.$fechaSalidaMovil.'</h5>
													<div class="small">'.$badgeEstadoMovil.'</div>

												</div>

												<div class="p-2">

													  <button type="button" class="btn btn-dark text-white actualizarTestimonio" data-toggle="modal" data-target="#actualizarTestimonio" idTestimonio="'.$idTestimonioMovil.'"
													     verTestimonio="'.$textoTestimonioMovil.'">

													  	<i class="fas fa-pencil-alt"></i>

													  </button>

													  <button type="button" class="btn btn-warning text-white verTestimonio" data-toggle="modal" data-target="#verTestimonio" verTestimonio="'.$textoTestimonioMovil.'">

													  	<i class="fas fa-eye"></i>

													  </button>

												</div>

											</div>

											<hr class="my-0">';


						    		}

						    	?>

							</div>

						</div>

						<div class="card">

							<div class="card-header">
								<a class="collapsed card-link" data-toggle="collapse" href="#collapseTwo">
									MIS DATOS
								</a>
							</div>

							<div id="collapseTwo" class="collapse" data-parent="#accordion">
								<div class="card-body p-0">

									<ul class="list-group">
										
																		<li class="list-group-item small"><?php echo htmlspecialchars($usuario["nombre"], ENT_QUOTES, 'UTF-8'); ?></li>
																		<li class="list-group-item small"><?php echo htmlspecialchars($usuario["email"], ENT_QUOTES, 'UTF-8'); ?></li>
										
										<?php if ($usuario["modo"] == "directo"): ?>											
										
										<li class="list-group-item small">

											<button class="btn btn-dark btn-sm" data-toggle="modal" data-target="#cambiarPassword">Cambiar Contraseña</button>

										</li>

										<!--=====================================
										MODAL PARA CAMBIAR CONTRASEÑA
										======================================-->

										<div class="modal formulario" id="cambiarPassword">
											
											<div class="modal-dialog">

										 		<div class="modal-content">

										 			<form method="post">
													<?php echo Seguridad::campoCsrf(); ?>

										 				<div class="modal-header">

									 				 		<h4 class="modal-title">CAMBIAR PASSWORD</h4>

        													<button type="button" class="close" data-dismiss="modal">&times;</button>

										 				</div>

										 				<div class="modal-body">
										 					
															<input type="hidden" name="idUsuarioPassword" value="<?php echo $usuario["id_u"]; ?>">

															<div class="form-group">
  
																<label for="passwordActual">Contraseña actual</label>
																<input id="passwordActual" type="password" class="form-control mb-3" name="passwordActual" autocomplete="current-password" required>
																<label for="editarPassword">Nueva contraseña (10 a 72 caracteres)</label>
																<input id="editarPassword" type="password" class="form-control" name="editarPassword" autocomplete="new-password" minlength="10" maxlength="72" required>

															</div>

										 				</div>

										 				<div class="modal-footer d-flex justify-content-between"> 

														 	<div>

													        	<button type="button" class="btn btn-danger" data-dismiss="modal">CERRAR</button>

													        </div>

												         	<div>
         
												         		<button type="submit" class="btn btn-primary">Enviar</button>

											        	 	</div>

										 				</div>

									 				 	<?php

															$cambiarPassword = new ControladorUsuarios();
															$cambiarPassword -> ctrCambiarPassword();

														?>

										 			</form>

										 		</div>

											</div>

										</div>

										<?php endif ?>

										<li class="list-group-item small">
											<button class="btn btn-primary btn-lg" data-toggle="modal" data-target="#cambiarFotoPerfil">CAMBIAR IMAGEN</button>
										</li>

										<!--=====================================
										MODAL PARA CAMBIAR FOTO DE PERFIL
										======================================-->

										<div class="modal formulario" id="cambiarFotoPerfil">

											<div class="modal-dialog">

												<div class="modal-content">

													<form method="post" enctype="multipart/form-data">
														<?php echo Seguridad::campoCsrf(); ?>

														<div class="modal-header">

															 <h4 class="modal-title">CAMBIAR IMAGEN</h4>

															 <button type="button" class="close" data-dismiss="modal">&times;</button>

														</div>

														<div class="modal-body">

															<input type="hidden" name="idUsuarioFoto" value="<?php echo $usuario["id_u"]; ?>">

															<div class="form-group">

																<input type="file" class="form-control-file border" name="cambiarImagen" required>

																<input type="hidden" name="fotoActual" value="<?php echo $usuario["foto"]; ?>">

															</div>	

														</div>

														<div class="modal-footer d-flex justify-content-between">  

														 	<div>

												        		<button type="button" class="btn btn-danger" data-dismiss="modal">CERRAR</button>

												        	</div>

												        	<div>
         
													         	<button type="submit" class="btn btn-primary">ENVIAR</button>

													         </div>

														</div>

														<?php

															$cambiarImagen = new ControladorUsuarios();
															$cambiarImagen -> ctrCambiarFotoPerfil();


														?>

													</form>

												</div>

											</div>

										</div>

									</ul>

								</div>

							</div>

						</div>

					</div>

				</div>

			</div>

			<!--=====================================
							BLOQUE DER
			======================================-->

			<div class="col-12 col-lg-8 colDerPerfil">

				<div class="row">

					<div class="col-6 d-none d-lg-block">
						
						<h4 class="float-left">Hola <?php echo htmlspecialchars($usuario["nombre"], ENT_QUOTES, 'UTF-8'); ?></h4>

					</div>

					<!--=====================================
					MERCADO PAGO
					======================================-->					

					<div class="col-12">

					<?php

						/*=============================================
						¿LA SELECCIÓN YA SE CONVIRTIÓ EN RESERVA?
						=============================================
						Las cookies de reserva son del navegador, no
						de la cuenta: si otra persona inicia sesión
						en el mismo equipo no debe ver ni pagar la
						reserva de la cuenta anterior.
						=============================================*/

						$codigoPendiente = $seleccionReserva['codigo_reserva'] ?? '';

						$reservaPendienteExistente = false;

						if($codigoPendiente !== "" && preg_match('/^[A-Za-z0-9\-]{4,40}$/', $codigoPendiente)){

							$reservaPendienteExistente = ControladorReservas::ctrMostrarCodigoReserva($codigoPendiente);

						}

						$reservaPendienteDeOtro = ($reservaPendienteExistente && isset($_SESSION["id"]) && (int)$reservaPendienteExistente["id_usuario"] !== (int)$_SESSION["id"]);

					?>

					<script>

						function limpiarCookiesReservaPendiente(){

							var nombres = ["idHabitacion", "imgHabitacion", "infoHabitacion", "pagoReserva",
										   "planReserva", "personasReserva", "codigoReserva", "fechaIngreso", "fechaSalida"];

							for(var i = 0; i < nombres.length; i++){

								document.cookie = nombres[i] + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/";
								document.cookie = nombres[i] + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC";

							}

						}

					</script>

					<?php if ($seleccionReserva && !$reservaPendienteExistente): ?>

						
						<?php

							$validarPagoReserva = false;

							/*=============================================
							RECALCULAMOS EL MONTO EN EL SERVIDOR
							(nunca confiamos en el precio enviado por el cliente)
							=============================================*/

							$planReserva = "Plan Continental";
							$personasReserva = 2;

							if(isset($_COOKIE["planReserva"])){

								$planReserva = $_COOKIE["planReserva"];

							}else if(isset($_COOKIE["infoHabitacion"])){

								$partes = explode(" - ", $_COOKIE["infoHabitacion"]);

								if(isset($partes[1])){ $planReserva = $partes[1]; }

								if(isset($partes[2])){ $personasReserva = (int)$partes[2]; }

							}

							if(isset($_COOKIE["personasReserva"])){

								$personasReserva = (int)$_COOKIE["personasReserva"];

							}

							$montoReal = ControladorReservas::ctrCalcularPrecioReserva(array(
								"id_habitacion" => $_COOKIE["idHabitacion"],
								"fecha_ingreso" => $_COOKIE["fechaIngreso"],
								"fecha_salida"  => $_COOKIE["fechaSalida"],
								"plan"          => $planReserva,
								"personas"      => $personasReserva
							));

							$hoy = date("Y-m-d");

							if($montoReal === false){

								echo '<div class="alert alert-danger">No pudimos calcular el precio de la reserva, vuelve a intentarlo.</div><script>limpiarCookiesReservaPendiente();</script>';

								$validarPagoReserva = false;

							}else if($hoy > $_COOKIE["fechaIngreso"] || $hoy >= $_COOKIE["fechaSalida"]){

								echo '<div class="alert alert-danger">Lo sentimos, las fechas de la reserva no pueden ser igual o inferiores al día de hoy, vuelve a intentarlo.</div><script>limpiarCookiesReservaPendiente();</script>';

								$validarPagoReserva = false;

							}else if(!ControladorReservas::ctrReservaDisponible(array(
										"id_habitacion" => $_COOKIE["idHabitacion"],
										"fecha_ingreso" => $_COOKIE["fechaIngreso"],
										"fecha_salida"  => $_COOKIE["fechaSalida"]))){

								echo '<div class="alert alert-danger">Lo sentimos, la habitación ya no está disponible para esas fechas. <a href="'.$ruta.'" class="btn btn-danger btn-sm">vuelve a intentarlo</a></div><script>limpiarCookiesReservaPendiente();</script>';

								$validarPagoReserva = false;

							}else{

								$validarPagoReserva = true;
							}


							/* La disponibilidad se valida arriba con
							   ControladorReservas::ctrReservaDisponible() */

						?>

					<?php if ($validarPagoReserva): ?>
													
							<div class="card">

								<div class="card-header">
									
									<h4>Tienes una reserva pendiente por pagar:</h4> 

								</div>
							 	
							 	<div class="card-body text-center">
							   
									<figure>

							  			<img src="<?php echo htmlspecialchars($seleccionReserva['imagen'], ENT_QUOTES, 'UTF-8'); ?>" class="img-thumbnail w-50" alt="Habitación seleccionada">

							  		</figure>

							  		<h5><strong><?php echo htmlspecialchars($seleccionReserva['descripcion'], ENT_QUOTES, 'UTF-8'); ?></strong></h5>

							  		<h6> Fechas <?php echo htmlspecialchars($_COOKIE["fechaIngreso"], ENT_QUOTES, "UTF-8"); ?> - <?php echo htmlspecialchars($_COOKIE["fechaSalida"], ENT_QUOTES, "UTF-8"); ?></h6>

							  		<h4>S/<?php echo number_format($montoReal, 2, ".", ","); ?></h4>



							  	</div>

									<div class="card-footer bg-white">

										<p class="text-center mb-2"><strong>Elige tu forma de pago:</strong></p>

										<div class="row justify-content-center">

											<div class="col-6 col-lg-3 mb-2">
												<button type="button" class="btn btn-outline-secondary btn-block metodoPago" data-metodo="efectivo">
													<i class="fas fa-money-bill-wave"></i><br>Efectivo
												</button>
											</div>

											<div class="col-6 col-lg-3 mb-2">
												<button type="button" class="btn btn-outline-success btn-block metodoPagoManual" data-toggle="modal" data-target="#modalPagoQR" data-billetera="yape" <?php echo ControladorPagos::metodoDisponible('yape') ? '' : 'disabled'; ?>>
													<i class="fas fa-mobile-alt"></i><br>YAPE <?php echo ControladorPagos::qrDisponible('yape') ? '(QR)' : '(celular)'; ?>
												</button>
											</div>

											<div class="col-6 col-lg-3 mb-2">
												<button type="button" class="btn btn-outline-info btn-block metodoPagoManual" data-toggle="modal" data-target="#modalPagoQR" data-billetera="plin" <?php echo ControladorPagos::metodoDisponible('plin') ? '' : 'disabled'; ?>>
													<i class="fas fa-qrcode"></i><br>PLIN <?php echo ControladorPagos::qrDisponible('plin') ? '(QR)' : '(celular)'; ?>
												</button>
											</div>

										</div>

										<p class="text-center text-warning small mb-2">
											El efectivo se paga en recepción. Yape y Plin se habilitan cuando el hotel configura su celular y titular (con QR si está disponible); toda transferencia requiere confirmación.
										</p>

										<p id="mensajePago" class="text-center mt-3 mb-0" role="status" aria-live="polite"></p>

										<input type="hidden" id="pago_ruta" value="<?php echo $ruta; ?>">
										<input type="hidden" id="pago_monto" value="<?php echo $montoReal; ?>">
										<input type="hidden" id="pago_nombre" value="<?php echo htmlspecialchars($usuario["nombre"], ENT_QUOTES, "UTF-8"); ?>">
										<input type="hidden" id="pago_email" value="<?php echo htmlspecialchars($usuario["email"], ENT_QUOTES, "UTF-8"); ?>">

									</div>

						<?php endif ?>

					<?php endif ?>

					<?php if($reservaPendienteExistente): ?>

						<?php if($reservaPendienteDeOtro): ?>

							<div class="alert alert-warning">
								Ya existe una reserva con ese código en otra cuenta de este navegador. Elige nuevamente la habitación y las fechas para continuar.
							</div>

						<?php else: ?>

							<div class="alert alert-success">
								Tu reserva <strong><?php echo htmlspecialchars($codigoPendiente, ENT_QUOTES, "UTF-8"); ?></strong> ya fue registrada. Revisa su estado en la lista de “Mis reservas”.
							</div>

						<?php endif; ?>

						<script>limpiarCookiesReservaPendiente();</script>

					<?php endif; ?>

					</div>

					<div class="col-6 d-none d-lg-block"></div>

					<div class="col-12 mt-3">
						
						<table class="table table-striped">
					    <thead>
					      <tr>
					      	<th>#</th>
					      	<th>Codigo</th>
					        <th>Habitación</th>
					        <th>Fecha de Ingreso</th>
					        <th>Fecha de Salida</th>
					        <th>Estado</th>
					        <th>Testimonios</th>
					      </tr>
					    </thead>
					    <tbody>
					     
					     <?php

					     if(!$reservas){

				     	echo ' <tr><td colspan="7">Aún no tiene reservas realizadas</td></tr>';

				     	// no cortar el HTML: los divs deben cerrarse siempre

				     }else{

					     foreach ($reservas as $key => $value) {

						     	$habitacion = ControladorHabitaciones::ctrMostrarHabitacion($value["id_habitacion"]) ?: array('tipo_h' => 0, 'estilo' => 'Histórica');
						     	$categoria = ControladorCategorias::ctrMostrarCategoria($habitacion["tipo_h"]) ?: array('tipo' => 'Habitación');
					     	$testimonio = ControladorReservas::ctrMostrarTestimonios("id_res", $value["id_reserva"]);

						     	if($value){

					     		$codigoReserva = htmlspecialchars($value["codigo_reserva"], ENT_QUOTES, "UTF-8");
					     		$descHabitacion = htmlspecialchars($categoria["tipo"]." ".$habitacion["estilo"], ENT_QUOTES, "UTF-8");
						     		$fechaIngresoTexto = htmlspecialchars($value["fecha_ingreso"] ?? 'Sin fecha histórica', ENT_QUOTES, "UTF-8");
						     		$fechaSalidaTexto = htmlspecialchars($value["fecha_salida"] ?? 'Sin fecha histórica', ENT_QUOTES, "UTF-8");

						     		$estadoPago = (isset($value["estado_pago"]) && $value["estado_pago"] !== "") ? $value["estado_pago"] : "pagado";
									if ($value['estado_reserva'] === 'cancelada') { $estadoPago = 'Cancelada · ' . $estadoPago; }
					     		$claseEstado = ($estadoPago === "pagado") ? "success" : (($estadoPago === "pendiente" || $estadoPago === "por confirmar") ? "warning" : "danger");
					     		$badgeEstado = '<span class="badge badge-'.$claseEstado.'">'.htmlspecialchars($estadoPago, ENT_QUOTES, "UTF-8").'</span>';

						     		$idTestimonio = (int)($testimonio[0]["id_testimonio"] ?? 0);
						     		$textoTestimonio = htmlspecialchars($testimonio[0]["testimonio"] ?? '', ENT_QUOTES, "UTF-8");
					     		     	
						     		echo '<tr>

						     		<td>'.($key+1).'</td>
						     		<td>'.$codigoReserva.'</td>
						     		<td class="text-uppercase">'.$descHabitacion.'</td>
						     		<td>'.$fechaIngresoTexto.'</td>
						     		<td>'.$fechaSalidaTexto.'</td>
						     		<td>'.$badgeEstado.'</td>
						     		<td>
						     			
						     			<button type="button" class="btn btn-dark text-white actualizarTestimonio" data-toggle="modal" data-target="#actualizarTestimonio" idTestimonio="'.$idTestimonio.'"
						     			verTestimonio="'.$textoTestimonio.'">

						     			<i class="fas fa-pencil-alt"></i>

						     		</button>

						     		<button type="button" class="btn btn-warning text-white verTestimonio" data-toggle="modal" data-target="#verTestimonio" verTestimonio="'.$textoTestimonio.'">

						     			<i class="fas fa-eye"></i>

						     		</button>
						     		
						     	</td>
						     	
						     </tr>';

						 }

					   }

					     echo '<p class="help-block small">

							Para modificar o cancelar una reserva, contacta con recepción. Las cancelaciones conservan el historial y no implican un reembolso automático.

					     </p>';

					 }



					     ?>

					    </tbody>

					  </table>

					</div>

				</div>
			
			</div>

		</div>

	</div>

</div>

<!--=====================================
	MODAL PAGO CON QR (YAPE/PLIN ASISTIDO)
======================================-->

<div class="modal" id="modalPagoQR">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-success text-white">
				<h4 class="modal-title">Pago con <span class="billeteraNombre">YAPE</span></h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>

			<div class="modal-body text-center">
				<p>Paga directamente al celular del hotel o escanea su código QR si está disponible.</p>
				<?php $hayQrYape = ControladorPagos::qrDisponible('yape'); $hayQrPlin = ControladorPagos::qrDisponible('plin'); ?>
				<figure class="figuraPagoQR<?php echo ($hayQrYape || $hayQrPlin) ? '' : ' d-none'; ?>">
					<?php if ($hayQrYape): ?><img src="<?php echo htmlspecialchars(YAPE_QR, ENT_QUOTES, 'UTF-8'); ?>" class="img-thumbnail w-75 d-none qrYape" alt="QR Yape del hotel"><?php endif; ?>
					<?php if ($hayQrPlin): ?><img src="<?php echo htmlspecialchars(PLIN_QR, ENT_QUOTES, 'UTF-8'); ?>" class="img-thumbnail w-75 d-none qrPlin" alt="QR Plin del hotel"><?php endif; ?>
				</figure>
				<p class="small mb-1"><strong>Monto a pagar:</strong> <span class="montoPagoQR">S/ 0.00</span></p>
				<p class="small mb-1"><strong>Número de teléfono:</strong> <span class="telefonoPago"><?php echo htmlspecialchars(PAGO_TELEFONO, ENT_QUOTES, 'UTF-8'); ?></span></p>
				<p class="small mb-1"><strong>Titular:</strong> <?php echo htmlspecialchars(PAGO_TITULAR, ENT_QUOTES, 'UTF-8'); ?></p>
				<p class="small text-muted mb-2">Una vez realizado el pago, copia el <strong>N° de Operación</strong> que aparece en tu app y envíalo para validar tu reserva.</p>

				<div class="form-group text-left">
					<label for="operacionPago">N° de Operación <span class="text-danger">*</span></label>
					<input type="text" class="form-control" id="operacionPago" placeholder="Ej: 00000012345" required aria-required="true" maxlength="30" autocomplete="off">
					<small class="form-text text-muted">Obligatorio, de 4 a 30 caracteres. Aparece en tu app de pagos.</small>
				</div>
				<p class="text-warning small mb-0">Tu reserva quedará <strong>pendiente de verificación</strong> por recepción. Te confirmaremos lo antes posible.</p>
			</div>

			<div class="modal-footer d-flex justify-content-between">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
				<button type="button" class="btn btn-success confirmarPagoManual">Ya pagué</button>
			</div>
		</div>
	</div>
</div>

<!--=====================================
	MODAL PARA VER TESTIMONIO
======================================-->

<div class="modal" id="verTestimonio">
	
	<div class="modal-dialog">

		<div class="modal-content">

			<div class="modal-header">

				<h4 class="modal-title">Testimonio</h4>

				<button type="button" class="close" data-dismiss="modal">&times;</button>

			</div>

			<div class="modal-body visorTestimonios">

				<script>
					
				$(".verTestimonio").click(function(){

					var testimonio = $(this).attr("verTestimonio");

					if(testimonio != ""){

						$(".modal-body.visorTestimonios").empty().append($("<p>").text(testimonio))

					}else{

						$(".modal-body.visorTestimonios").html('<p>Aún no tiene testimonios de esta reserva</p>');

					}


				})

				</script>			

			</div>

		</div>

	</div>

</div>


<!--=====================================
MODAL PARA EDITAR TESTIMONIO
======================================-->

<div class="modal" id="actualizarTestimonio">
	
	<div class="modal-dialog">

		<div class="modal-content">

			<div class="modal-header">

				<h4 class="modal-title">Testimonio</h4>

				<button type="button" class="close" data-dismiss="modal">&times;</button>

			</div>

			<div class="modal-body">

			<script>

				$(".actualizarTestimonio").click(function(){

					var testimonio = $(this).attr("verTestimonio");
					var idTestimonio = $(this).attr("idTestimonio");

					if(testimonio != ""){

						$(".modal-body textarea").val(testimonio);

					}else{

						$(".modal-body textarea").val("");

					}

					$("input[name='idTestimonio']").val(idTestimonio);


				})


			</script>

				<form method="post">
					<?php echo Seguridad::campoCsrf(); ?>

					<input type="hidden" value="" name="idTestimonio">
				
					<textarea class="form-control" rows="3" name="actualizarTestimonio" required></textarea>

					<input class="btn btn-primary my-3 float-right" type="submit" value="Guardar testimonio">

					<?php

						$actualizarTestimonio = new ControladorReservas();
						$actualizarTestimonio -> ctrActualizarTestimonio();

					?>

				</form>

			</div>

		</div>

	</div>

</div>


