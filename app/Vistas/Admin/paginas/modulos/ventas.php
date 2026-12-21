<?php 

$respuesta = ControladorReservas::ctrMostrarReservas(null, null);

$arrayFechas = array();
$sumaPagosMes = array();

	foreach ($respuesta as $key => $value){
	if ($value['estado_pago'] !== 'pagado' || empty($value['fecha_pago'])) { continue; }

	#Capturamos año y mes
	$fecha = substr($value["fecha_pago"],0,7);

	#Introducir las fechas en arrayFechas
	array_push($arrayFechas, $fecha);
	
	#Capturamos las ventas
	$arrayVentas = array($fecha => $value["pago_reserva"]);
	
	#Sumamos los pagos que ocurrieron el mismo mes

	foreach ($arrayVentas as $key2 => $value2) {

		$sumaPagosMes[$key2] = ($sumaPagosMes[$key2] ?? 0) + $value2;
		
	
	}
	
}

$noRepetirFechas = array_unique($arrayFechas);

 ?>

<div class="card bg-gradient-info m-2">
	
	<div class="card-header no-border">
		
		<h3 class="card-title">
			<i class="fas fa-th mr-1"></i>
			LINEA DE VENTAS
		</h3>

	</div>

	<div class="card-body">
		
		<div class="chart" id="line-chart-ventas"></div>

		</div>

	</div>

<script>
	
	var line = new Morris.Line({
    element          : 'line-chart-ventas',
    resize           : true,
    data             : [

    	<?php

    if($noRepetirFechas != null){

    	 foreach($noRepetirFechas as $key){

    	 	echo "{ y: '".$key."', ventas: ".$sumaPagosMes[$key]." },";

    	 }

    }else{

    	 echo "{ y: '0', ventas: '0' }";

    }

    ?>

    ],

    xkey             : 'y',
    ykeys            : ['ventas'],
    labels           : ['ventas'],
    lineColors       : ['#E8C37A'],
    lineWidth        : 2.5,
    hideHover        : 'auto',
    gridTextColor    : '#9fb0c4',
    gridStrokeWidth  : 0.4,
    pointSize        : 4,
    pointStrokeColors: ['#E8C37A'],
    gridLineColor    : 'rgba(255,255,255,.08)',
    gridTextFamily   : 'Inter, Segoe UI, sans-serif',
    preUnits         : 'S/',
    gridTextSize     : 10

});


</script>
