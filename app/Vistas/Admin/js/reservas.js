(function ($) {
	'use strict';
	$('.tablaReservas').DataTable({ ajax: 'ajax/tablaReservas.ajax.php', deferRender: true, retrieve: true, processing: true,
		language: { search: 'Buscar:', lengthMenu: 'Mostrar _MENU_ registros', info: '_START_–_END_ de _TOTAL_', infoEmpty: 'Sin reservas', zeroRecords: 'No se encontraron reservas', emptyTable: 'Aún no hay reservas', loadingRecords: 'Cargando…', paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' } } });
	$('.datepicker.entrada, .datepicker.salida').datepicker({ startDate: '0d', format: 'yyyy-mm-dd', todayHighlight: true });
	var seleccion = null;
	function aviso(texto) { swal({ type: 'error', title: 'No se pudo completar', text: texto, confirmButtonText: 'Cerrar' }); }
	function calendario(filas, ingreso, salida) {
		$('.agregarCalendario').html('<div id="calendar"></div>');
		var eventos = filas.filter(function (r) { return String(r.id_reserva) !== String(seleccion.id); }).map(function (r) { return { start: r.fecha_ingreso, end: r.fecha_salida, rendering: 'background', color: '#847059' }; });
		if (ingreso && salida) { eventos.push({ start: ingreso, end: salida, rendering: 'background', color: '#FFCC29' }); }
		$('#calendar').fullCalendar({ defaultDate: ingreso || new Date(), header: { left: 'prev', center: 'title', right: 'next' }, events: eventos });
	}
	function comprobar() {
		if (!seleccion) { return; }
		var ingreso = $('.datepicker.entrada').val(); var salida = $('.datepicker.salida').val();
		$('.guardarNuevaReserva').prop('disabled', true);
		if (!/^\d{4}-\d{2}-\d{2}$/.test(ingreso) || !/^\d{4}-\d{2}-\d{2}$/.test(salida) || salida <= ingreso) { $('.infoDisponibilidad').text('Elige una salida posterior al ingreso.'); return; }
		$.ajax({ url: 'ajax/reservas.ajax.php', method: 'POST', dataType: 'json', data: { idHabitacion: seleccion.habitacion } }).done(function (filas) {
			var ocupada = filas.some(function (r) { return String(r.id_reserva) !== String(seleccion.id) && ingreso < r.fecha_salida && salida > r.fecha_ingreso; });
			calendario(filas, ingreso, salida);
			$('.infoDisponibilidad').text(ocupada ? 'Otra reserva ocupa esas fechas.' : 'Disponible. La reprogramación conserva el importe acordado.');
			$('.guardarNuevaReserva').prop('disabled', ocupada);
		}).fail(function (xhr) { aviso((xhr.responseJSON && xhr.responseJSON.error) || 'No se pudo consultar la disponibilidad.'); });
	}
	$(document).on('click', '.editarReserva', function () {
		seleccion = { id: $(this).attr('idReserva'), habitacion: $(this).attr('idHabitacion') };
		$('#editarReserva .modal-title span').text($(this).attr('descripcion'));
		$('.datepicker.entrada').val($(this).attr('fechaIngreso'));
		$('.datepicker.salida').prop('readonly', false).val($(this).attr('fechaSalida'));
		comprobar();
	});
	$('.datepicker.entrada, .datepicker.salida').on('change', function () { $('.guardarNuevaReserva').prop('disabled', true); $('.infoDisponibilidad').text('Comprueba la disponibilidad de las nuevas fechas.'); });
	$(document).on('click', '.verDisponibilidad', comprobar);
	function guardar(datos, boton) {
		$(boton).prop('disabled', true);
		$.ajax({ url: 'ajax/reservas.ajax.php', method: 'POST', data: datos }).done(function (resultado) {
			if (resultado === 'ok') { $('#editarReserva').modal('hide'); $('.tablaReservas').DataTable().ajax.reload(null, false); return; }
			var mensajes = { nodisponible: 'Otra reserva ocupa esas fechas.', fechas: 'Comprueba las fechas: ingreso desde hoy, salida posterior y máximo 365 noches.', cancelada: 'La reserva ya está cancelada.' };
			aviso(mensajes[resultado] || 'No se pudo actualizar la reserva.');
		}).fail(function (xhr) { aviso((xhr.responseJSON && xhr.responseJSON.error) || 'No se pudo conectar. Inténtalo otra vez.'); }).always(function () { $(boton).prop('disabled', false); });
	}
	$(document).on('click', '.guardarNuevaReserva', function () { if (seleccion) { guardar({ idReserva: seleccion.id, fechaIngreso: $('.datepicker.entrada').val(), fechaSalida: $('.datepicker.salida').val() }, this); } });
	$(document).on('click', '.eliminarReserva', function () {
		var boton = this; var id = $(this).attr('idReserva');
		swal({ type: 'warning', title: '¿Cancelar la reserva?', text: 'Se liberarán las fechas y se conservará el historial. Esta acción no realiza un reembolso.', showCancelButton: true, cancelButtonText: 'Volver', confirmButtonText: 'Cancelar reserva' }).then(function (r) { if (r.value) { guardar({ idReserva: id, accion: 'cancelar' }, boton); } });
	});
	$(document).on('click', '.confirmarPagoReserva, .rechazarPagoReserva', function () {
		var boton = $(this); var confirmar = boton.hasClass('confirmarPagoReserva');
		swal({ type: 'warning', title: confirmar ? '¿Confirmar el pago recibido?' : '¿Rechazar el pago?', text: confirmar ? 'Comprueba el abono recibido antes de confirmarlo.' : 'El rechazo liberará la disponibilidad. El historial se conservará.', showCancelButton: true, cancelButtonText: 'Volver', confirmButtonText: confirmar ? 'Confirmar pago' : 'Rechazar pago' }).then(function (r) {
			if (!r.value) { return; } boton.prop('disabled', true);
			$.ajax({ url: 'ajax/confirmarPagoReserva.ajax.php', method: 'POST', dataType: 'json', data: { idReserva: boton.attr('idReserva'), accion: confirmar ? 'confirmar' : 'rechazar' } }).done(function () { $('.tablaReservas').DataTable().ajax.reload(null, false); }).fail(function (xhr) { aviso((xhr.responseJSON && xhr.responseJSON.error) || 'No se pudo actualizar el pago.'); }).always(function () { boton.prop('disabled', false); });
		});
	});
})(jQuery);
