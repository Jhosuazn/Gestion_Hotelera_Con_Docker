/*=============================================
KILLARI B&B — INTERFAZ DEL PANEL
Sin cambios en la lógica de negocio.
=============================================*/

(function ($) {

	"use strict";

	$(function () {

		/*=============================================
		BUSCADOR SUPERIOR (Ctrl + K)
		=============================================*/

		var $buscador = $("#kbTopSearch");

		if ($buscador.length) {

			$(document).on("keydown", function (evento) {

				if ((evento.ctrlKey || evento.metaKey) && evento.key.toLowerCase() === "k") {
					evento.preventDefault();
					$buscador.trigger("focus").select();
				}

			});

		}

		/*=============================================
		FILTRO DE LA TABLA DE RESERVAS
		=============================================*/

		var parametros = new URLSearchParams(window.location.search);
		var busqueda = parametros.get("buscar");

		if (busqueda && $(".tablaReservas").length && $.fn.dataTable.isDataTable(".tablaReservas")) {

			var tabla = $(".tablaReservas").DataTable();

			tabla.search(busqueda).draw();

		}

		/*=============================================
		CERRAR MENÚ LATERAL EN MÓVIL
		=============================================*/

		$(".kb-sidebar .nav-link").on("click", function () {

			if (window.matchMedia("(max-width: 991px)").matches) {
				$("body").removeClass("sidebar-open");
			}

		});

		$(document).on("click", function (evento) {

			if (!window.matchMedia("(max-width: 991px)").matches) {
				return;
			}

			if (!$("body").hasClass("sidebar-open")) {
				return;
			}

			if ($(evento.target).closest(".main-sidebar, .kb-pushmenu").length) {
				return;
			}

			$("body").removeClass("sidebar-open");

		});

		$(document).on("keydown", function (evento) {

			if (evento.key === "Escape" && $("body").hasClass("sidebar-open")) {
				$("body").removeClass("sidebar-open");
			}

		});

	});

})(jQuery);
