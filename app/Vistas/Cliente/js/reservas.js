/* Selección pública. Disponibilidad, precio y código final se validan en el servidor. */
$('.datepicker.entrada').datepicker({ startDate: '0d', format: 'yyyy-mm-dd', todayHighlight: true });
$('.datepicker.salida').datepicker({ startDate: '0d', format: 'yyyy-mm-dd' });
$('.datepicker.entrada').on('change', function () {
	$('.datepicker.salida').prop('readonly', false).datepicker('setStartDate', $(this).val());
});
$('.selectTipoHabitacion').on('change', function () {
	var rutaCategoria = $(this).val();
	$('.selectTemaHabitacion').empty();
	if (!rutaCategoria) { return; }
	$.ajax({ url: urlPrincipal + 'ajax/habitaciones.ajax.php', method: 'POST', dataType: 'json', data: { ruta: rutaCategoria } }).done(function (filas) {
		if (!filas.length) { return; }
		$('input[name="ruta"]').val(filas[0].ruta);
		filas.forEach(function (fila) { $('.selectTemaHabitacion').append($('<option>').val(fila.id_h).text(fila.estilo)); });
	});
});
var bloqueReserva = $('.infoReservas');
var dias = Number(bloqueReserva.attr('dias')) || 1;
if (bloqueReserva.length) {
	var ingreso = bloqueReserva.attr('fechaIngreso');
	var salida = bloqueReserva.attr('fechaSalida');
	$('.colDerReservas').hide();
	$.ajax({ url: urlPrincipal + 'ajax/reservas.ajax.php', method: 'POST', dataType: 'json', data: { idHabitacion: bloqueReserva.attr('idHabitacion') } }).done(function (filas) {
		var ocupada = filas.some(function (r) { return ingreso < r.fecha_salida && salida > r.fecha_ingreso; });
		var eventos = filas.map(function (r) { return { start: r.fecha_ingreso, end: r.fecha_salida, rendering: 'background', color: '#847059' }; });
		if (!ocupada) { eventos.push({ start: ingreso, end: salida, rendering: 'background', color: '#FFCC29' }); }
		$('#calendar').fullCalendar({ defaultDate: ingreso, header: { left: 'prev', center: 'title', right: 'next' }, events: eventos });
		$('.infoDisponibilidad').text(ocupada ? 'No hay disponibilidad para esas fechas. Elige otras fechas.' : 'Habitación disponible');
		$('.colDerReservas').toggle(!ocupada);
		if (!ocupada) {
			var bytes = new Uint8Array(12); window.crypto.getRandomValues(bytes);
			var seleccion = Array.from(bytes, function (b) { return b.toString(16).padStart(2, '0'); }).join('');
			$('.codigoReserva').text('Se asignará al confirmar');
			$('.pagarReserva').attr('codigoReserva', seleccion);
			cambioPlanesPersonas();
		}
	}).fail(function () { $('.infoDisponibilidad').text('No se pudo consultar la disponibilidad. Recarga la página para intentarlo de nuevo.'); });
}
$('.elegirPlan, .cantidadPersonas').on('change', cambioPlanesPersonas);
function cambioPlanesPersonas() {
	var valores = String($('.elegirPlan').val() || '').split(',');
	var base = Number(valores[0]);
	var personas = Number($('.cantidadPersonas').val()) || 2;
	var extra = base * (personas - 2) * 0.25;
	var total = base * dias + extra;
	$('.precioReserva span').text(total.toLocaleString('es-PE', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
	$('.pagarReserva').attr({ pagoReserva: total, plan: valores[1], personas: personas });
	$('.precioDetalle').text(dias + (dias === 1 ? ' noche' : ' noches') + ' × S/ ' + base.toLocaleString('es-PE') + (extra ? ' + S/ ' + extra.toLocaleString('es-PE') + ' por personas adicionales' : ''));
}
$('.pagarReserva').on('click', function () {
	var boton = $(this);
	var datos = { idHabitacion: boton.attr('idHabitacion'), imgHabitacion: boton.attr('imgHabitacion'), infoHabitacion: boton.attr('infoHabitacion'), pagoReserva: boton.attr('pagoReserva'), codigoReserva: boton.attr('codigoReserva'), fechaIngreso: boton.attr('fechaIngreso'), fechaSalida: boton.attr('fechaSalida'), planReserva: boton.attr('plan'), personasReserva: boton.attr('personas') };
	Object.keys(datos).forEach(function (nombre) {
		document.cookie = nombre + '=' + encodeURIComponent(datos[nombre] || '') + '; Max-Age=86400; path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
	});
});
