<?php
/* Configuración compartida. Credenciales en variables de entorno o config.local.php. */
$configLocal = is_file(__DIR__ . '/config.local.php') ? require __DIR__ . '/config.local.php' : array();
function hotelConfig($clave, $defecto = '') {
	global $configLocal;
	$valor = getenv($clave);
	return $valor !== false ? $valor : ($configLocal[$clave] ?? $defecto);
}
define('MODO_DESARROLLO', filter_var(hotelConfig('MODO_DESARROLLO', false), FILTER_VALIDATE_BOOLEAN));
error_reporting(E_ALL);
ini_set('display_errors', MODO_DESARROLLO ? '1' : '0');
ini_set('log_errors', '1');
define('ZONA_HORARIA', 'America/Lima');
date_default_timezone_set(ZONA_HORARIA);
define('DB_HOST', hotelConfig('DB_HOST', '127.0.0.1'));
define('DB_PORT', (int)hotelConfig('DB_PORT', 3306));
define('DB_NAME', hotelConfig('DB_NAME', 'reservas-hotel'));
define('DB_USER', hotelConfig('DB_USER', 'root'));
define('DB_PASS', hotelConfig('DB_PASS'));
/* Nunca construir enlaces de acceso usando el encabezado Host del visitante. */
define('URL_SITIO', rtrim(hotelConfig('URL_SITIO', 'http://localhost/reservas-hotel'), '/'));
define('URL_BACKEND', URL_SITIO . '/backend');

/* Rutas internas del sistema (nunca se exponen directamente por HTTP). */
define('RUTA_APP', __DIR__ . '/app');
define('RUTA_VISTAS_CLIENTE', RUTA_APP . '/Vistas/Cliente');
define('RUTA_VISTAS_ADMIN', RUTA_APP . '/Vistas/Admin');
define('RUTA_IMAGENES_CLIENTE', RUTA_VISTAS_CLIENTE . '/img');
define('RUTA_IMAGENES_ADMIN', RUTA_VISTAS_ADMIN . '/img');
define('GOOGLE_CLIENT_ID', hotelConfig('GOOGLE_CLIENT_ID'));
define('GOOGLE_CLIENT_SECRET', hotelConfig('GOOGLE_CLIENT_SECRET'));
define('GOOGLE_CONFIGURADO', GOOGLE_CLIENT_ID !== '' && GOOGLE_CLIENT_SECRET !== '');
define('SMTP_ACTIVO', filter_var(hotelConfig('SMTP_ACTIVO', false), FILTER_VALIDATE_BOOLEAN));
define('SMTP_HOST', hotelConfig('SMTP_HOST'));
define('SMTP_USER', hotelConfig('SMTP_USER'));
define('SMTP_PASS', hotelConfig('SMTP_PASS'));
define('SMTP_PORT', (int)hotelConfig('SMTP_PORT', 587));
define('SMTP_SEGURO', hotelConfig('SMTP_SEGURO', 'tls'));
define('MAIL_REMITENTE', hotelConfig('MAIL_REMITENTE'));
define('MAIL_REMITENTE_NOM', hotelConfig('MAIL_REMITENTE_NOM', 'Killari B&B'));
define('MAIL_RESPONDER', hotelConfig('MAIL_RESPONDER', MAIL_REMITENTE));
define('MAIL_CONTACTO', hotelConfig('MAIL_CONTACTO', MAIL_RESPONDER));
define('YAPE_QR', hotelConfig('YAPE_QR'));
define('PLIN_QR', hotelConfig('PLIN_QR'));
define('PAGO_TELEFONO', hotelConfig('PAGO_TELEFONO'));
define('PAGO_TITULAR', hotelConfig('PAGO_TITULAR'));
