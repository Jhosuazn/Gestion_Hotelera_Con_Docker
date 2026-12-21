<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../extensiones/vendor/autoload.php';

class Correo {
	public static function disponible() {
		return SMTP_ACTIVO && SMTP_HOST !== '' && filter_var(MAIL_REMITENTE, FILTER_VALIDATE_EMAIL);
	}

	public static function enviar($destino, $asunto, $texto, $respuesta = '') {
		if (!self::disponible() || !filter_var($destino, FILTER_VALIDATE_EMAIL)) { return false; }
		try {
			$mail = new \PHPMailer\PHPMailer\PHPMailer(true);
			$mail->CharSet = 'UTF-8';
			$mail->isSMTP();
			$mail->Host = SMTP_HOST;
			$mail->SMTPAuth = SMTP_USER !== '';
			$mail->Username = SMTP_USER;
			$mail->Password = SMTP_PASS;
			$mail->SMTPSecure = SMTP_SEGURO;
			$mail->Port = SMTP_PORT;
			$mail->Timeout = 10;
			$mail->setFrom(MAIL_REMITENTE, MAIL_REMITENTE_NOM);
			$reply = $respuesta ?: MAIL_RESPONDER;
			if (filter_var($reply, FILTER_VALIDATE_EMAIL)) { $mail->addReplyTo($reply); }
			$mail->addAddress($destino);
			$mail->Subject = $asunto;
			$mail->Body = $texto;
			$mail->isHTML(false);
			return $mail->send();
		} catch (Throwable $e) {
			error_log('No se pudo entregar un correo SMTP.');
			return false;
		}
	}
}
