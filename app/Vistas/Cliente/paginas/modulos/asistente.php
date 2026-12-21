<!-- Asistente informativo local: no registra mensajes ni realiza transacciones. -->
<aside class="kb-chat" id="kb-chat" data-home="<?php echo htmlspecialchars($ruta, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Asistente de Killari">
	<button type="button" class="kb-chat-toggle" aria-controls="kb-chat-panel" aria-expanded="false" hidden>¿Te ayudamos?</button>
	<section class="kb-chat-panel" id="kb-chat-panel" aria-labelledby="kb-chat-title" hidden>
		<div class="kb-chat-heading">
			<div><h2 id="kb-chat-title">Asistente Killari</h2><p>¿Qué necesitas para tu estadía?</p></div>
			<button type="button" class="kb-chat-close" aria-label="Cerrar asistente">×</button>
		</div>
		<div class="kb-chat-messages" role="log" aria-live="polite" aria-relevant="additions" aria-label="Conversación" tabindex="0"></div>
		<div class="kb-chat-topics" aria-label="Consultas sugeridas">
			<button type="button" data-question="¿Cómo reservar?">Reservar</button>
			<button type="button" data-question="¿Qué habitaciones tienen?">Habitaciones</button>
			<button type="button" data-question="¿Dónde están?">Ubicación</button>
			<button type="button" data-question="¿Qué experiencias ofrecen?">Experiencias</button>
		</div>
		<form class="kb-chat-form">
			<label for="kb-chat-input">Tu mensaje</label>
			<div class="kb-chat-compose">
				<input id="kb-chat-input" type="text" maxlength="300" placeholder="Escribe aquí…" autocomplete="off" enterkeyhint="send" required>
				<button type="submit">Enviar</button>
			</div>
			<p>Asistente informativo · No confirma reservas.</p>
		</form>
	</section>
</aside>
