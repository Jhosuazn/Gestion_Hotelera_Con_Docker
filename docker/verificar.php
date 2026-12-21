<?php
/* Diagnostico CLI. Las credenciales opcionales llegan por stdin, nunca por URL. */
if (PHP_SAPI !== 'cli') { exit(1); }
require_once '/var/www/html/app/Conexion.php';

function comprobarDocker($condicion, $mensaje) {
    if (!$condicion) { throw new RuntimeException($mensaje); }
    echo '[OK] ', $mensaje, PHP_EOL;
}

function solicitarDocker($curl, $url, $datos = null) {
    curl_setopt_array($curl, array(
        CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false, CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 30, CURLOPT_POST => $datos !== null,
    ));
    if ($datos !== null) { curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($datos)); }
    $cuerpo = curl_exec($curl);
    if ($cuerpo === false) { throw new RuntimeException('HTTP: ' . curl_error($curl)); }
    return array((int)curl_getinfo($curl, CURLINFO_RESPONSE_CODE), $cuerpo);
}

function csrfDocker($html) {
    if (!preg_match('/<meta name="csrf-token" content="([a-f0-9]+)"/', $html, $m)) {
        throw new RuntimeException('No se encontro el token CSRF del formulario.');
    }
    return $m[1];
}

try {
    comprobarDocker(getenv('HOTEL_DOCKER') === '1' && DB_HOST === 'db' && DB_PORT === 3306, 'Conexion limitada a db:3306 de Docker');
    foreach (array('pdo_mysql', 'curl', 'gd', 'mbstring', 'openssl', 'fileinfo', 'json', 'session') as $extension) {
        comprobarDocker(extension_loaded($extension), 'Extension PHP: ' . $extension);
    }
    $gd = gd_info();
    comprobarDocker($gd['JPEG Support'] && $gd['PNG Support'], 'GD permite imagenes JPEG y PNG');
    require_once '/var/www/html/extensiones/vendor/autoload.php';
    comprobarDocker(class_exists('PHPMailer\\PHPMailer\\PHPMailer') && class_exists('Google\\Client'), 'Autoload de PHPMailer y Google');
    $db = Conexion::conectar();
    echo 'PHP ', PHP_VERSION, '; MySQL ', $db->query('SELECT VERSION()')->fetchColumn(), '; base ', DB_NAME, PHP_EOL;
    comprobarDocker($db->query('SELECT DATABASE()')->fetchColumn() === DB_NAME, 'Base de datos seleccionada');
    $tablas = array('administradores', 'agenda', 'banner', 'categorias', 'habitaciones', 'notificaciones', 'planes', 'recorrido', 'reservas', 'reservas2', 'restaurante', 'testimonios', 'usuarios', 'migraciones', 'tokens_cuenta', 'limites_acceso', 'reserva_eventos');
    foreach ($tablas as $tabla) {
        $total = $db->query('SELECT COUNT(*) FROM `' . $tabla . '`')->fetchColumn();
        echo '[OK] Tabla ', $tabla, ': ', $total, ' filas', PHP_EOL;
    }
    comprobarDocker((bool)$db->query("SELECT COUNT(*) FROM migraciones WHERE version = '20261217_seguridad_reservas'")->fetchColumn(), 'Migracion existente aplicada');
    comprobarDocker(is_writable(RUTA_IMAGENES_ADMIN), 'Directorio de imagenes escribible para el usuario que ejecuta la prueba');
    comprobarDocker(ini_get('session.name') === 'KILLARI_DOCKER_SESSION', 'Cookie de sesion independiente de XAMPP');

    $http = curl_init();
    curl_setopt($http, CURLOPT_COOKIEFILE, ''); // Almacen de cookies en memoria.
    foreach (array('/' => 'Killari', '/backend/' => 'ingresoUsuario', '/habitacion-tipo-suite' => 'csrf-token',
        '/vistas/css/killari.css' => '', '/vistas/js/seguridad.js' => '',
        '/backend/vistas/css/killari-admin.css' => '', '/backend/vistas/img/banner/banner01.jpg' => '',
        '/vistas/img/pagos/yape.png' => '', '/vistas/img/pagos/plin.png' => '') as $ruta => $marca) {
        list($estado, $html) = solicitarDocker($http, 'http://127.0.0.1' . $ruta);
        comprobarDocker($estado === 200 && $html !== '' && ($marca === '' || strpos($html, $marca) !== false), 'HTTP y ruta: ' . $ruta);
    }
    foreach (array('/config.php', '/database/reservas-hotel.sql', '/app/Conexion.php') as $ruta) {
        list($estado) = solicitarDocker($http, 'http://127.0.0.1' . $ruta);
        comprobarDocker($estado === 403, 'Archivo interno protegido: ' . $ruta);
    }
    $pma = curl_init();
    list($estado, $html) = solicitarDocker($pma, 'http://phpmyadmin/');
    comprobarDocker($estado === 200 && stripos($html, 'phpMyAdmin') !== false, 'Interfaz de phpMyAdmin disponible');
    curl_close($pma);

    if (in_array('--login', $argv, true)) {
        $cuentas = json_decode(stream_get_contents(STDIN), true, 512, JSON_THROW_ON_ERROR);
        comprobarDocker(!empty($cuentas['admin']['usuario']) && !empty($cuentas['admin']['password']), 'Credenciales de administrador recibidas');
        list(, $html) = solicitarDocker($http, 'http://127.0.0.1/backend/');
        list($estado, $html) = solicitarDocker($http, 'http://127.0.0.1/backend/', array(
            '_csrf' => csrfDocker($html), 'ingresoUsuario' => $cuentas['admin']['usuario'], 'ingresoPassword' => $cuentas['admin']['password']));
        comprobarDocker($estado === 200 && strpos($html, URL_BACKEND . '/inicio') !== false, 'Inicio de sesion administrativo');
        foreach (array('inicio', 'administradores', 'banner', 'planes', 'categorias', 'habitaciones', 'reservas', 'testimonios', 'usuarios', 'recorrido', 'restaurante') as $modulo) {
            list($estado, $html) = solicitarDocker($http, 'http://127.0.0.1/backend/' . $modulo);
            comprobarDocker($estado === 200 && strpos($html, 'sidebar-mini kb-admin') !== false && strpos($html, 'name="ingresoUsuario"') === false, 'Pagina autenticada: ' . $modulo);
        }
        foreach (array('Administradores', 'Banner', 'Planes', 'Categorias', 'Habitaciones', 'Reservas', 'Testimonios', 'Usuarios', 'Recorrido', 'Restaurante') as $modulo) {
            list($estado, $json) = solicitarDocker($http, 'http://127.0.0.1/backend/ajax/tabla' . $modulo . '.ajax.php');
            $datos = json_decode($json, true);
            comprobarDocker($estado === 200 && is_array($datos) && isset($datos['data']) && is_array($datos['data']), 'Listado AJAX: ' . $modulo);
        }
        if (!empty($cuentas['cliente']['usuario']) && !empty($cuentas['cliente']['password'])) {
            $cliente = curl_init();
            curl_setopt($cliente, CURLOPT_COOKIEFILE, '');
            list(, $html) = solicitarDocker($cliente, 'http://127.0.0.1/');
            list($estado) = solicitarDocker($cliente, 'http://127.0.0.1/', array(
                '_csrf' => csrfDocker($html), 'ingresoEmail' => $cuentas['cliente']['usuario'], 'ingresoPassword' => $cuentas['cliente']['password']));
            comprobarDocker($estado === 302, 'Inicio de sesion de cliente');
            list($estado, $html) = solicitarDocker($cliente, 'http://127.0.0.1/perfil');
            comprobarDocker($estado === 200 && strpos($html, 'name="passwordActual"') !== false, 'Perfil autenticado del cliente');
            curl_close($cliente);
        } else { echo '[PENDIENTE] Login de cliente: no se proporcionaron credenciales.', PHP_EOL; }
    } else {
        echo '[PENDIENTE] Login y listados autenticados: ejecutar scripts/verificar-docker.ps1 -Login.', PHP_EOL;
    }
    curl_close($http);
    echo '[PENDIENTE] Revisar en navegador altas/ediciones, reservas, pagos, SMTP/Google y administracion desde phpMyAdmin segun DOCKER.md.', PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, '[ERROR] ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
