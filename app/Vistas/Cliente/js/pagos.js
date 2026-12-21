(function ($) {
	'use strict';
	var billetera = 'yape';
	var enviando = false;
	$(document).on('click', '.metodoPagoManual', function () {
		billetera = $(this).attr('data-billetera');
		$('.billeteraNombre').text(billetera.toUpperCase());
		$('.qrYape').toggleClass('d-none', billetera !== 'yape');
		$('.qrPlin').toggleClass('d-none', billetera !== 'plin');
		$('.figuraPagoQR').toggleClass('d-none', $('.qrYape:not(.d-none), .qrPlin:not(.d-none)').length === 0);
		$('#operacionPago').val('');
		$('.montoPagoQR').text('S/ ' + Number($('#pago_monto').val()).toFixed(2));
	});
	function enviar(datos) {
		if (enviando) { return; }
		enviando = true;
		var botones = $('.metodoPago, .metodoPagoManual, .confirmarPagoManual').filter(':enabled');
		botones.prop('disabled', true);
		$('#mensajePago').text('Registrando tu reserva…');
		$.ajax({ url: $('#pago_ruta').val() + 'ajax/pagos.ajax.php', method: 'POST', dataType: 'json', data: datos })
			.done(function (resp) {
				if (!resp || !resp.ok) { $('#mensajePago').text((resp && resp.error) || 'No se pudo registrar la reserva.'); return; }
				$('#modalPagoQR').modal('hide');
				['idHabitacion', 'imgHabitacion', 'infoHabitacion', 'pagoReserva', 'planReserva', 'personasReserva', 'codigoReserva', 'fechaIngreso', 'fechaSalida'].forEach(function (nombre) {
					document.cookie = nombre + '=; Max-Age=0; path=/';
					document.cookie = nombre + '=; Max-Age=0';
				});
				swal({ type: 'success', title: 'Reserva registrada', text: 'Código: ' + resp.codigo + '. El pago queda ' + resp.estado + '.', confirmButtonText: 'Ver mis reservas' }).then(function () { location.reload(); });
			})
			.fail(function (xhr) { $('#mensajePago').text((xhr.responseJSON && xhr.responseJSON.error) || 'No se pudo conectar. Puedes volver a intentarlo sin duplicar la reserva.'); })
			.always(function () { enviando = false; botones.prop('disabled', false); });
	}
	$(document).on('click', '.metodoPago', function () { if ($(this).attr('data-metodo') === 'efectivo') { enviar({ accion: 'pagoEfectivo' }); } });
	$(document).on('click', '.confirmarPagoManual', function () {
		var numero = $.trim($('#operacionPago').val());
		if (!/^[A-Za-z0-9-]{4,30}$/.test(numero)) { $('#operacionPago').attr('aria-invalid', 'true').focus(); $('#mensajePago').text('Introduce el número de operación (4 a 30 caracteres).'); return; }
		$('#operacionPago').removeAttr('aria-invalid');
		enviar({ accion: 'pagoManualQR', billetera: billetera, operacion: numero });
	});
})(jQuery);
