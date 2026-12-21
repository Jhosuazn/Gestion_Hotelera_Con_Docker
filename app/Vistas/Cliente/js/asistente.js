/* Asistente FAQ basado en reglas. Sin API, almacenamiento ni operaciones de reserva. */
(function () {
	"use strict";
	var root = document.getElementById("kb-chat");
	if (!root) { return; }
	var toggle = root.querySelector(".kb-chat-toggle");
	var panel = root.querySelector(".kb-chat-panel");
	var messages = root.querySelector(".kb-chat-messages");
	var input = root.querySelector("input");
	var home = root.getAttribute("data-home");
	var greeted = false;
	var compactScreen = window.matchMedia("(max-width: 600px), (pointer: coarse)");

	function focusWithoutJump(element) {
		element.focus({ preventScroll: true });
	}

	function fitViewport() {
		var viewport = window.visualViewport;
		var height = viewport ? viewport.height : window.innerHeight;
		var keyboard = viewport ? Math.max(0, window.innerHeight - height - viewport.offsetTop) : 0;
		root.style.setProperty("--kb-chat-viewport", height + "px");
		root.style.setProperty("--kb-chat-keyboard", keyboard + "px");
		root.classList.toggle("kb-chat--compact", height < 480);
	}

	function showTurn(question) {
		// Desplazar solo el historial, conservando visible el inicio de la pregunta.
		var top = question.getBoundingClientRect().top - messages.getBoundingClientRect().top + messages.scrollTop - 14;
		messages.scrollTop = Math.max(0, top);
	}

	function append(speaker, text, links) {
		var item = document.createElement("div");
		item.className = "kb-chat-message" + (speaker === "Tú" ? " kb-chat-message--user" : "");
		var name = document.createElement("strong");
		name.textContent = speaker;
		var body = document.createElement("p");
		body.textContent = text;
		item.appendChild(name);
		item.appendChild(body);
		(links || []).forEach(function (data) {
			var link = document.createElement("a");
			link.href = data.external ? data.href : home + data.href;
			link.textContent = data.label;
			if (data.external) {
				link.target = "_blank";
				link.rel = "noopener noreferrer";
			} else {
				link.addEventListener("click", function () { setOpen(false); });
			}
			item.appendChild(link);
		});
		messages.appendChild(item);
		while (messages.children.length > 40) { messages.removeChild(messages.firstChild); }
		return item;
	}

	function setOpen(open) {
		panel.hidden = !open;
		toggle.setAttribute("aria-expanded", open ? "true" : "false");
		fitViewport();
		if (open) {
			if (!greeted) {
				append("Killari", "¡Hola! ¿En qué te ayudo? Escribe tu pregunta o elige una opción de abajo.");
				greeted = true;
			}
			// En móvil el teclado se abre solo cuando la persona toca el campo.
			focusWithoutJump(compactScreen.matches ? root.querySelector(".kb-chat-close") : input);
		} else { focusWithoutJump(toggle); }
	}

	function answer(text) {
		var q = text.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
		if (/\b(cancel|cancelar|cancelacion|devolucion|reembolso|check|horario|mascota)/.test(q)) {
			return { text: "Para confirmar horarios, cancelaciones o solicitudes especiales, consulta directamente al alojamiento.", links: [{ href: "#contactenos", label: "Ir a contacto" }] };
		}
		if (/\b(disponib|precio|tarifa|costo|cuesta)/.test(q)) {
			return { text: "El precio y la disponibilidad dependen de tus fechas y la habitación. Elígelas en el buscador para consultar. No puedo comprobarlas desde este chat.", links: [{ href: "#buscar", label: "Consultar fechas" }] };
		}
		if (/\b(reserv|booking)/.test(q)) {
			return { text: "Para empezar tu reserva:\n1. Elige habitación y fechas.\n2. Indica cuántos huéspedes van.\n3. Pulsa Buscar y sigue los pasos.\n\nPuedes hacerlo desde este enlace:", links: [{ href: "#buscar", label: "Buscar habitación" }] };
		}
		if (/\b(habitacion|cuarto|room|suite|alojamiento)/.test(q)) {
			return { text: "Puedes ver fotos, servicios y precios en Habitaciones. Pulsa Ver detalles en la opción que te interese.", links: [{ href: "#habitaciones", label: "Ver habitaciones" }] };
		}
		if (/\b(ubicacion|direccion|donde|llegar|mapa|maps|google)/.test(q)) {
			return {
				text: "Estamos en Calle del Medio 148, Ollantaytambo, Cusco, Perú, a una cuadra de la Plaza de Armas.\nAbre el mapa para ver la ubicación y cómo llegar.",
				links: [
					{ href: "https://www.google.com/maps/place/Hostal+Killari/@-13.2580121,-72.2635163,17z/data=!4m9!3m8!1s0x916dea6bae9798f1:0xf16b84da51abb499!5m2!4m1!1i2!8m2!3d-13.2580121!4d-72.2635163!16s%2Fg%2F11f4wvhbsd", label: "Abrir en Google Maps", external: true },
					{ href: "#contactenos", label: "Ver contacto" }
				]
			};
		}
		if (/\b(experiencia|machu|picchu|pichu|tour|recorrido|visitar|pueblo)/.test(q)) {
			return { text: "En Experiencias encontrarás información sobre Ollantaytambo y sus alrededores. Las entradas y traslados a Machu Picchu se coordinan por separado.", links: [{ href: "#pueblo", label: "Ver experiencias" }] };
		}
		if (/\b(pago|pagar|yape|plin|efectivo|tarjeta)/.test(q)) {
			return { text: "Verás las opciones de pago al continuar tu reserva. Los pagos manuales necesitan verificación del administrador. No se paga por este chat.", links: [{ href: "#buscar", label: "Ir a reservar" }] };
		}
		if (/\b(contacto|contactar|telefono|correo|persona|ayuda)/.test(q)) {
			return { text: "Puedes abrir la sección Contacto para consultar al alojamiento. El formulario de correo todavía requiere configurar su envío.", links: [{ href: "#contactenos", label: "Ir a contacto" }] };
		}
		if (/\b(hola|buenos|buenas|saludos)\b/.test(q)) { return { text: "¡Hola! ¿Te interesa reservar, conocer las habitaciones o saber dónde estamos? Puedes escribir tu pregunta o elegir una consulta sugerida." }; }
		if (/\b(gracias|adios|chau)\b/.test(q)) { return { text: "¡Gracias por visitar Killari! Si necesitas orientación sobre tu estadía, aquí estaré." }; }
		return { text: "No entendí esa consulta. Prueba con «¿Cómo reservar?» o «¿Dónde están?». También puedes consultar al alojamiento.", links: [{ href: "#contactenos", label: "Ir a contacto" }] };
	}

	function send(text, fromForm) {
		text = text.trim().slice(0, 300);
		if (!text) { return; }
		var question = append("Tú", text);
		var response = answer(text);
		append("Killari", response.text, response.links);
		input.value = "";
		showTurn(question);
		if (fromForm && !compactScreen.matches) { focusWithoutJump(input); }
	}

	toggle.hidden = false;
	fitViewport();
	window.addEventListener("resize", fitViewport);
	if (window.visualViewport) {
		window.visualViewport.addEventListener("resize", fitViewport);
		window.visualViewport.addEventListener("scroll", fitViewport);
	}
	toggle.addEventListener("click", function () { setOpen(panel.hidden); });
	root.querySelector(".kb-chat-close").addEventListener("click", function () { setOpen(false); });
	root.addEventListener("keydown", function (event) {
		if (event.key === "Escape" && !panel.hidden) { event.preventDefault(); setOpen(false); }
	});
	root.querySelector("form").addEventListener("submit", function (event) { event.preventDefault(); send(input.value, true); });
	root.querySelectorAll("[data-question]").forEach(function (button) {
		button.addEventListener("click", function () { send(button.getAttribute("data-question")); });
	});
})();
