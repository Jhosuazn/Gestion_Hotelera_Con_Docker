/*=============================================
KILLARI B&B — INTERACCIONES DE INTERFAZ
Solo mejoras visuales y de usabilidad. No altera
la lógica de reservas, pagos ni autenticación.
=============================================*/

(function ($) {

	"use strict";

	/*=============================================
	SELECCIÓN DE HABITACIÓN -> RUTA DE CATEGORÍA
	=============================================*/

	function actualizarRutaHabitacion($select) {

		var $form = $select.closest("form");
		var ruta = $select.find("option:selected").data("ruta") || "";

		$form.find(".kb-ruta").val(ruta);

	}

	$(document).on("change", ".kb-room-select", function () {

		actualizarRutaHabitacion($(this));

	});

	$(document).on("submit", ".kb-search, .kb-mobile-form", function () {

		var $select = $(this).find(".kb-room-select");

		if ($select.length) {
			actualizarRutaHabitacion($select);
		}

	});

	$(".kb-room-select").each(function () {

		if ($(this).val()) {
			actualizarRutaHabitacion($(this));
		}

	});

	/*=============================================
	MENÚ MÓVIL
	=============================================*/

	$(".kb-menu-toggle").on("click", function () {

		var $boton = $(this);
		var abierto = $boton.attr("aria-expanded") !== "true";

		$boton.attr("aria-expanded", abierto ? "true" : "false");

	});

	$(".kb-mobile-nav a, .kb-mobile-account").on("click", function () {

		if (window.matchMedia("(max-width: 992px)").matches) {
			$(".menuMovil").slideUp("fast");
			$(".kb-menu-toggle").attr("aria-expanded", "false");
		}

	});

	/*=============================================
	CARTA DEL RESTAURANTE
	La portada muestra la carta desde el inicio;
	el botón lleva al bloque sin ocultarlo.
	=============================================*/

	var $cartaRestaurante = $(".restaurante .carta");

	if ($cartaRestaurante.length) {

		$cartaRestaurante.children(".row").show();
		$cartaRestaurante.find(".row > .col-6").show();

		$(".restaurante .verCarta").off("click").on("click", function (evento) {

			evento.preventDefault();

			var destino = $cartaRestaurante.offset();

			if (destino) {
				$("html, body").animate({ scrollTop: destino.top - 92 }, 550);
			}

		});

		$(".restaurante .volverCarta").off("click").on("click", function (evento) {

			evento.preventDefault();

			var destino = $(".restaurante .bloqueRestaurante").offset();

			if (destino) {
				$("html, body").animate({ scrollTop: destino.top - 92 }, 550);
			}

		});

	}

	/*=============================================
	ACCESOS AL BUSCADOR
	=============================================*/

	$('a[href$="#buscar"]').on("click", function () {

		var $destino = $("#buscar");

		if ($destino.length) {

			window.setTimeout(function () {

				$destino.find("select, input").first().trigger("focus");

			}, 450);

		}

	});

})(jQuery);
