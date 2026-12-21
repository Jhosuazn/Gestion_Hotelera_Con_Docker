<?php
// Copiar a config.local.php. No incluir ese archivo en entregas ni repositorios.
return array(
	'DB_HOST' => '127.0.0.1',
	'DB_PORT' => 3306,
	'DB_NAME' => 'reservas-hotel',
	'DB_USER' => 'root',
	'DB_PASS' => '',
	'URL_SITIO' => 'http://localhost/reservas-hotel',
	'SMTP_ACTIVO' => false,
	'SMTP_HOST' => '',
	'SMTP_USER' => '',
	'SMTP_PASS' => '',
	'SMTP_PORT' => 587,
	'SMTP_SEGURO' => 'tls',
	'MAIL_REMITENTE' => '',
	'MAIL_RESPONDER' => '',
	'MAIL_CONTACTO' => '',
	'GOOGLE_CLIENT_ID' => '',
	'GOOGLE_CLIENT_SECRET' => '',
	// Rutas relativas a vistas/, por ejemplo img/pagos/yape.png.
	// El pago se habilita con PAGO_TELEFONO y PAGO_TITULAR; el QR es opcional.
	'YAPE_QR' => '',
	'PLIN_QR' => '',
	'PAGO_TELEFONO' => '',
	'PAGO_TITULAR' => '',
);
