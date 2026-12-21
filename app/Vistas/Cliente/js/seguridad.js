(function ($) {
	'use strict';
	var token = document.querySelector('meta[name="csrf-token"]');
	$.ajaxPrefilter(function (options, original, xhr) {
		var target = new URL(options.url, document.baseURI);
		if (token && target.origin === window.location.origin && !/^(GET|HEAD|OPTIONS)$/i.test(options.type || 'GET')) {
			xhr.setRequestHeader('X-CSRF-Token', token.content);
		}
	});
	$(document).ajaxError(function (event, xhr) {
		if (xhr.status !== 403 && xhr.status !== 429 && xhr.status !== 503) { return; }
		var message = xhr.responseJSON && xhr.responseJSON.error;
		if (!message) { return; }
		var notice = document.getElementById('aviso-solicitud');
		if (!notice) {
			notice = document.createElement('div');
			notice.id = 'aviso-solicitud'; notice.className = 'alert alert-warning'; notice.setAttribute('role', 'alert');
			notice.style.cssText = 'position:fixed;bottom:16px;left:16px;right:16px;z-index:1100;max-width:640px;margin:auto';
			document.body.appendChild(notice);
		}
		notice.textContent = message;
	});
})(jQuery);
