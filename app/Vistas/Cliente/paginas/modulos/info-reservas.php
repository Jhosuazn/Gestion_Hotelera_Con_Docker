<?php

if(isset($_POST["id-habitacion"])){

	$idHabitacionPost = (int)$_POST["id-habitacion"];

	$rutaPost = isset($_POST["ruta"]) ? (string)$_POST["ruta"] : "";

	$valor = $idHabitacionPost;

	$reservas = array(ModeloReservas::mdlMostrarHabitacionPrecio('habitaciones', 'categorias', $valor));

	$indice = 0;

	if(!$reservas[0]){

		$valor = $rutaPost;

		$reservas = ControladorHabitaciones::ctrMostrarHabitaciones($valor);

		$indice = null;

		if(is_array($reservas)){

			foreach ($reservas as $key => $value) {

				if((int)$value["id_h"] === $idHabitacionPost){

					$indice = $key;
					break;

				}
			}
		}
	}

	/* La habitación debe existir realmente; de lo contrario se vuelve al inicio. */

	if(!is_array($reservas) || $indice === null || !isset($reservas[$indice]) || (int)$reservas[$indice]["id_h"] !== $idHabitacionPost){

		echo '<script> window.location="'.$ruta.'"</script>';

		return;

	}

	$planes = ModeloReservas::mdlMostrarPlanes('planes');

	/*=============================================
	HUÉSPEDES INICIALES DEL BUSCADOR
	=============================================*/

	$personasIniciales = 2;

	if (isset($_POST["personas"])) {

		$personasSolicitadas = (int)$_POST["personas"];

		if ($personasSolicitadas >= 2 && $personasSolicitadas <= 5) {
			$personasIniciales = $personasSolicitadas;
		}
	}

	/*=============================================
	DEFINIR PRECIOS DE TEMPORADA (CALCULADOS EN EL SERVIDOR)
	=============================================*/

	date_default_timezone_set("America/Lima");

	/*=============================================
	VALIDAR LAS FECHAS RECIBIDAS
	=============================================*/

	$ingresoTexto = isset($_POST["fecha-ingreso"]) ? trim((string)$_POST["fecha-ingreso"]) : "";
	$salidaTexto  = isset($_POST["fecha-salida"])  ? trim((string)$_POST["fecha-salida"])  : "";

	$fechaIngreso = DateTime::createFromFormat("!Y-m-d", $ingresoTexto);
	$fechaSalida  = DateTime::createFromFormat("!Y-m-d", $salidaTexto);

	if(!$fechaIngreso || !$fechaSalida ||
	   $fechaIngreso->format("Y-m-d") !== $ingresoTexto ||
	   $fechaSalida->format("Y-m-d") !== $salidaTexto ||
	   $fechaSalida <= $fechaIngreso || !Reservas::fechasValidas($ingresoTexto, $salidaTexto)){

		echo '<script> window.location="'.$ruta.'"</script>';

		return;

	}

	$preciosPlan = ControladorReservas::ctrPreciosPorPlan(array(
		"id_habitacion" => $_POST["id-habitacion"],
		"fecha_ingreso" => $_POST["fecha-ingreso"]
	));

	if($preciosPlan === false){

		echo '<script> window.location="'.$ruta.'"</script>';

		return;

	}

	$precioContinental = $preciosPlan["continental"];
	$precioAmericano   = $preciosPlan["americano"];

	/*=============================================
	DEFINIR CANTIDAD DE DIAS DE LA RESERVA
	=============================================*/

	$diff = $fechaIngreso->diff($fechaSalida);
	$dias = $diff->days;

	if($dias == 0){

		$dias = 1;
	}

	/* Total inicial coherente con la fórmula vigente:
	   base × noches + base × ((personas - 2) × 0.25), recargo una vez por estadía. */
	$totalInicial = ($precioContinental * $dias) + ($precioContinental * (($personasIniciales - 2) * 0.25));

	/*=============================================
	DATOS SEGUROS PARA LA VISTA
	=============================================*/

	$galeriaReserva = json_decode((string)$reservas[$indice]["galeria"], true);

	$imagenReserva = (is_array($galeriaReserva) && !empty($galeriaReserva[0]))
		? $servidor.$galeriaReserva[0]
		: "";

	$nombreHabitacion = (string)$reservas[$indice]["tipo"]." ".(string)$reservas[$indice]["estilo"];

}else{

	echo '<script> window.location="'.$ruta.'"</script>';

	return;

}


?>

<!--=====================================
			INFO RESERVAS
======================================-->

<div class="infoReservas container-fluid bg-white p-0 pb-5" idHabitacion="<?php echo $idHabitacionPost; ?>" fechaIngreso="<?php echo htmlspecialchars($ingresoTexto, ENT_QUOTES, "UTF-8"); ?>" fechaSalida="<?php echo htmlspecialchars($salidaTexto, ENT_QUOTES, "UTF-8"); ?>" dias="<?php echo (int)$dias; ?>">
	
	<div class="container">
		
		<div class="row">

			<!--=====================================
			BLOQUE IZQ
			======================================-->
			
			<div class="col-12 col-lg-8 colIzqReservas p-0">
				
				<!--=====================================
				CABECERA RESERVAS
				======================================-->
				
				<div class="pt-4 cabeceraReservas">
					
					<a href="javascript:history.back()" class="float-left lead text-white pt-1 px-3">
						<h5><i class="fas fa-chevron-left"></i> Regresar</h5>
					</a>

					<div class="clearfix"></div>

					<h1 class="float-left text-white p-2 pb-lg-5">RESERVAS</h1>	

					<h6 class="float-right px-3">

					<?php if (isset($_SESSION["validarSesion"])): ?>

						<?php if ($_SESSION["validarSesion"] == "ok"): ?>

							<br>
							<a href="<?php echo $ruta;  ?>perfil" style="color:#FFCC29">Ver tus reservas</a>

						<?php endif ?>

					<?php else: ?>
						
						<br>
						<a href="#modalIngreso" data-toggle="modal" style="color:#FFCC29">Ver tus reservas</a>
						
					<?php endif ?>						

					</h6>

					<div class="clearfix"></div>

				</div>

				<!--=====================================
				CALENDARIO RESERVAS
				======================================	-->

				<div class="bg-white p-4 calendarioReservas">

				<?php if ($valor === $rutaPost): ?>

					<h1 class="pb-5 float-left">¡Está Disponible!</h1>

				<?php else: ?>

					<div class="infoDisponibilidad"></div>
					
				<?php endif ?>

					<div class="float-right pb-3">
							
						<ul>
							<li>
								<i class="fas fa-square-full" style="color:#847059"></i> NO DISPONIBLE
							</li>

							<li>
								<i class="fas fa-square-full" style="color:#eee"></i> DISPONIBLE
							</li>

							<li>
								<i class="fas fa-square-full" style="color:#FFCC29"></i> TU RESERVA
							</li>
						</ul>

					</div>

					<div class="clearfix"></div>
			
					<div id="calendar"></div>

					<!--=====================================
					MODIFICAR FECHAS
					======================================	-->

					<h6 class="lead pt-4 pb-2">Puede modificar la fecha de acuerdo a los días disponibles:</h6>

					<form action="<?php echo $ruta; ?>reservas" method="post">
						<?php echo Seguridad::campoCsrf(); ?>

						<input type="hidden" name="id-habitacion" value="<?php echo $idHabitacionPost; ?>">

						<input type="hidden" name="ruta" value="<?php echo htmlspecialchars($rutaPost, ENT_QUOTES, "UTF-8"); ?>">

						<div class="container mb-3">

							<div class="row py-2" style="background:var(--bg-soft)">

								 <div class="col-6 col-md-3 input-group pr-1">
								
									<input type="text" class="form-control datepicker entrada" autocomplete="off" placeholder="Entrada" name="fecha-ingreso" value="<?php echo htmlspecialchars($ingresoTexto, ENT_QUOTES, "UTF-8"); ?>"  required>

									<div class="input-group-append">
										
										<span class="input-group-text"><i class="far fa-calendar-alt small text-gray-dark"></i></span>
									
									</div>

								</div>

							 	<div class="col-6 col-md-3 input-group pl-1">
								
									<input type="text" class="form-control datepicker salida" autocomplete="off" placeholder="Salida" name="fecha-salida"  value="<?php echo htmlspecialchars($salidaTexto, ENT_QUOTES, "UTF-8"); ?>" readonly required>

									<div class="input-group-append">
										
										<span class="input-group-text"><i class="far fa-calendar-alt small text-gray-dark"></i></span>
									
									</div>

								</div>

								<div class="col-12 col-md-6 mt-2 mt-lg-0 input-group">
																
									<input type="submit" class="btn btn-block btn-md text-white" value="Ver disponibilidad" style="background:var(--primary);border:none;border-radius:var(--radius-pill);font-weight:600">										
								</div>

							</div>

						</div>

					</form>

				</div>

			</div>

			<!--=====================================
							BLOQUE DER
			======================================-->

			<div class="col-12 col-lg-4 colDerReservas" style="display:none">

				<h4 class="mt-lg-5">Código de la Reserva:</h4>
				<h2 class="colorTitulos"><strong class="codigoReserva"></strong></h2>

				<div class="form-group">
				  <label>Ingreso 3:00 pm:</label>
				  <input type="text" class="form-control" value="<?php echo htmlspecialchars($ingresoTexto, ENT_QUOTES, "UTF-8");?>" readonly>
				</div>

				<div class="form-group">
				  <label>Salida 1:00 pm:</label>
				  <input type="text" class="form-control" value="<?php echo htmlspecialchars($salidaTexto, ENT_QUOTES, "UTF-8");?>"  readonly>
				</div>

				<div class="form-group">
				  <label>Habitación:</label>
			<input type="text" class="form-control" value="Habitación <?php echo htmlspecialchars($nombreHabitacion, ENT_QUOTES, "UTF-8"); ?>" readonly>

				  <?php if ($imagenReserva !== ""): ?>

				  	<img src="<?php echo htmlspecialchars($imagenReserva, ENT_QUOTES, "UTF-8"); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($nombreHabitacion, ENT_QUOTES, "UTF-8"); ?>">

				  <?php endif; ?>

				   <!-- ESCENARIO 2 Y 3 DE RESERVAS -->
				   <!-- <input type="text" class="form-control tituloReserva" value="" readonly>   -->

				</div>

				<div class="form-group">
				  <label><a href="#infoPlanes" data-toggle="modal">Escoge tu Plan:</a> <small>(Precio por noche para 2 personas)</small></label>
				  <select class="form-control elegirPlan">
				  	
					<option value="<?php echo $precioContinental;?>,Plan Continental">Plan Continental · S/<?php echo number_format($precioContinental); ?> por noche</option>
					<option value="<?php echo $precioAmericano;?>,Plan Americano">Plan Americano · S/<?php echo number_format($precioAmericano); ?> por noche</option>
					<?php foreach ($planes as $opcion): $clavePlan = 'plan:' . $opcion['id']; ?>
					<option value="<?php echo $preciosPlan[$clavePlan] . ',' . $clavePlan; ?>">Plan <?php echo htmlspecialchars($opcion['tipo'], ENT_QUOTES, 'UTF-8'); ?> · S/<?php echo number_format($preciosPlan[$clavePlan], 2); ?> por noche</option>
					<?php endforeach; ?>

				  </select>
				</div>

				<div class="resumenEstancia">

					<span><i class="far fa-calendar-alt"></i> <?php echo $fechaIngreso->format("d/m/Y"); ?> → <?php echo $fechaSalida->format("d/m/Y"); ?></span>

					<strong><?php echo $dias; ?> noche<?php echo ($dias == 1 ? "" : "s"); ?></strong>

					<a href="javascript:history.back()" class="cambiarFechas">Cambiar fechas</a>

				</div>
				
				<div class="form-group">
				  <label>Personas:</label>
				  <select class="form-control cantidadPersonas">
				  	
					<option value="2" <?php echo ($personasIniciales == 2 ? "selected" : ""); ?>>2</option>
					<option value="3" <?php echo ($personasIniciales == 3 ? "selected" : ""); ?>>3</option>
					<option value="4" <?php echo ($personasIniciales == 4 ? "selected" : ""); ?>>4</option>
					<option value="5" <?php echo ($personasIniciales == 5 ? "selected" : ""); ?>>5</option>

				  </select>
				</div>

				<div class="row py-4">

					<div class="col-12 col-lg-6 col-xl-7 text-center text-lg-left">
						
						<h1 class="precioReserva">S/<span><?php echo number_format($totalInicial);?></span></h1>

						<small class="precioDetalle"><?php echo $dias; ?> noche<?php echo ($dias == 1 ? "" : "s"); ?> × S/<?php echo number_format($precioContinental); ?></small>

					</div>
					
					<div class="col-12 col-lg-6 col-xl-5">


					<?php if (isset($_SESSION["validarSesion"])): ?>

						<?php if ($_SESSION["validarSesion"] == "ok"): ?>

							<a href="<?php echo $ruta;?>perfil" 
								class="pagarReserva" 
								idHabitacion="<?php echo (int)$reservas[$indice]["id_h"]; ?>"
								imgHabitacion="<?php echo htmlspecialchars($imagenReserva, ENT_QUOTES, "UTF-8"); ?>"
								infoHabitacion="Habitación <?php echo htmlspecialchars($nombreHabitacion, ENT_QUOTES, "UTF-8"); ?>"
								pagoReserva="<?php echo $totalInicial;?>"
								codigoReserva=""
								fechaIngreso="<?php echo htmlspecialchars($ingresoTexto, ENT_QUOTES, "UTF-8");?>"
								fechaSalida="<?php echo htmlspecialchars($salidaTexto, ENT_QUOTES, "UTF-8");?>"
								plan="Plan Continental" 
								personas="<?php echo $personasIniciales; ?>">
									<button type="button" class="btn btn-warning btn-lg w-100"><strong>PAGAR <br> RESERVA</strong> </button>
							</a>	


						<?php endif ?>
									
					<?php else: ?>

							<a href="#modalIngreso" data-toggle="modal"  
								class="pagarReserva" 
								idHabitacion="<?php echo (int)$reservas[$indice]["id_h"]; ?>"
								imgHabitacion="<?php echo htmlspecialchars($imagenReserva, ENT_QUOTES, "UTF-8"); ?>"
								infoHabitacion="Habitación <?php echo htmlspecialchars($nombreHabitacion, ENT_QUOTES, "UTF-8"); ?>"
								pagoReserva="<?php echo $totalInicial;?>"
								codigoReserva=""
								fechaIngreso="<?php echo htmlspecialchars($ingresoTexto, ENT_QUOTES, "UTF-8");?>"
								fechaSalida="<?php echo htmlspecialchars($salidaTexto, ENT_QUOTES, "UTF-8");?>"
								plan="Plan Continental" 
								personas="<?php echo $personasIniciales; ?>">
									<button type="button" class="btn btn-warning btn-lg w-100"><strong>PAGAR <br> RESERVA</strong> </button>
							</a>						

					<?php endif ?>

					</div>
			
				</div>

			</div>

		</div>

	</div>

</div>


<!--=====================================
		VENTANA MODAL PLANES
======================================-->

<div class="modal" id="infoPlanes">
	
	 <div class="modal-dialog modal-lg">
			
		<div class="modal-content">

			<div class="modal-header">
	        	<h4 class="modal-title text-uppercase">Habitación <?php echo htmlspecialchars($nombreHabitacion, ENT_QUOTES, "UTF-8"); ?></h4>
	        	<button type="button" class="close" data-dismiss="modal">&times;</button>
	      	</div>

	      	<div class="modal-body">

				<figure class="text-center">

       				<?php if ($imagenReserva !== ""): ?>
       				<img src="<?php echo htmlspecialchars($imagenReserva, ENT_QUOTES, "UTF-8"); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($nombreHabitacion, ENT_QUOTES, "UTF-8"); ?>">
       				<?php endif; ?>

       			</figure>

				<p class="px-2"><?php echo nl2br(htmlspecialchars((string)$reservas[$indice]["descripcion_h"], ENT_QUOTES, "UTF-8")); ?></p>

				<hr>

       			<div class="row">

       			<?php foreach ($planes as $key => $value): ?>

					<div class="col-12 col-md-6">
						
						<h2 class="text-uppercase p-2">Plan <?php echo htmlspecialchars($value["tipo"], ENT_QUOTES, "UTF-8"); ?></h2>

						<figure class="center">
	       					<img src="<?php echo htmlspecialchars($servidor.$value["img"], ENT_QUOTES, "UTF-8"); ?>" class="img-fluid" alt="Plan <?php echo htmlspecialchars($value["tipo"], ENT_QUOTES, "UTF-8"); ?>">
	       				</figure>

	       				<p class="p-2"><?php echo nl2br(htmlspecialchars($value["descripcion"], ENT_QUOTES, "UTF-8")); ?></p>

	       				<h4 class="px-2">Precio por pareja</h4>

       					<p class="px-2">

	       				Temporada Baja: Plan Americano + S/ <?php echo number_format($value["precio_baja"]); ?> <br>

	       				Temporada Alta: Plan Americano + S/ <?php echo number_format($value["precio_alta"]); ?> 

	       				</p>


					</div>
       				
       			<?php endforeach ?>
       			
       			</div>

	      	</div>

	      	<div class="modal-footer">
        		<button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
      		</div>

		</div>

	</div>

</div>
