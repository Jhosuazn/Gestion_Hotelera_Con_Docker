/* El registro, los permisos y la identidad se validan en el servidor. */

/* Los modales dentro de .colIzqPerfil quedan atrapados en su contexto de
   apilamiento (z-index:3): el backdrop de Bootstrap los cubre y bloquea.
   Se reubican en <body> para mostrarse por encima del backdrop. */
$(function () {
	$('.colIzqPerfil .modal').appendTo('body');
});

$('.modal.formulario').on('hidden.bs.modal', function () {
	$(this).find('form').each(function () { this.reset(); });
});
$('.salir').on('click', function (event) {
	event.preventDefault();
	window.location = urlPrincipal + 'salir';
});
