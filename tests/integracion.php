<?php
/* Crea una base nueva y aislada. Nunca importa ni vacía la base configurada del hotel. */
if (PHP_SAPI !== 'cli') { exit(1); }
$host = getenv('TEST_DB_HOST') ?: '127.0.0.1';
$port = (int)(getenv('TEST_DB_PORT') ?: 3307);
$user = getenv('TEST_DB_USER') ?: 'root';
$pass = getenv('TEST_DB_PASS');
if ($pass === false) { fwrite(STDERR, "Define TEST_DB_PASS para el servidor de pruebas.\n"); exit(1); }
$nombre = 'killari_test_' . bin2hex(random_bytes(6));
$adminDb = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $user, $pass, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
$adminDb->exec("CREATE DATABASE `$nombre` CHARACTER SET utf8mb4");
foreach (array('DB_HOST' => $host, 'DB_PORT' => $port, 'DB_USER' => $user, 'DB_PASS' => $pass, 'DB_NAME' => $nombre, 'SMTP_ACTIVO' => 'false', 'YAPE_QR' => '', 'PLIN_QR' => '', 'PAGO_TELEFONO' => '', 'PAGO_TITULAR' => '') as $clave => $valor) { putenv($clave . '=' . $valor); }
require_once __DIR__ . '/../app/Migraciones.php';
require_once __DIR__ . '/../app/Cuentas.php';
require_once __DIR__ . '/../app/Controladores/Cliente/pagos.controlador.php';
require_once __DIR__ . '/../app/Controladores/Cliente/usuarios.controlador.php';
require_once __DIR__ . '/../app/Modelos/usuarios.modelo.php';
$pruebas = array();
function comprobar($condicion, $nombrePrueba) {
	global $pruebas;
	$pruebas[] = array('prueba' => $nombrePrueba, 'ok' => (bool)$condicion);
	if (!$condicion) { throw new RuntimeException($nombrePrueba); }
}
function datosReserva($codigo, $ingreso = null, $salida = null) {
	return array('id_habitacion' => 1, 'id_usuario' => 1, 'pago_reserva' => 240.25, 'numero_transaccion' => 'PRUEBA', 'codigo_reserva' => $codigo,
		'descripcion_reserva' => 'Habitación de prueba - continental - 2 personas', 'fecha_ingreso' => $ingreso ?: date('Y-m-d', strtotime('+30 days')), 'fecha_salida' => $salida ?: date('Y-m-d', strtotime('+32 days')),
		'metodo_pago' => 'Efectivo', 'estado_pago' => 'pendiente', 'personas' => 2, 'plan' => 'continental');
}
$salida = 0;
try {
	$db = Conexion::conectar();
	// Solo DDL del SQL original: ningún dato personal entra en la base de pruebas.
	$sql = file_get_contents(__DIR__ . '/../database/reservas-hotel.sql');
	preg_match_all('/CREATE TABLE `[^`]+`\s*\(.*?;|ALTER TABLE `[^`]+`.*?;/s', $sql, $sentencias);
	foreach ($sentencias[0] as $sentencia) { $db->exec($sentencia); }
	Migraciones::ejecutar();
	comprobar(count(Migraciones::ejecutar()) === 1, 'Migración reejecutable sin duplicar cambios');
	$db->exec("INSERT INTO categorias (id, ruta, color, tipo, img, descripcion, incluye, continental_alta, continental_baja, americano_alta, americano_baja) VALUES (1, 'habitacion-tipo-standar', '#fff', 'Standar', '', 'Prueba', '', 120, 100, 150, 130)");
	$db->exec("INSERT INTO habitaciones (id_h, tipo_h, estilo, galeria, video, recorrido_virtual, descripcion_h) VALUES (1, 1, 'Prueba', '[]', '', '', 'Habitación de prueba')");
	foreach (array(1 => 'SPA', 2 => 'Romántico', 3 => 'Aventura', 4 => 'Luna de miel') as $i => $tipo) { $db->prepare('INSERT INTO planes (id, tipo, img, descripcion, precio_alta, precio_baja) VALUES (?, ?, ?, ?, ?, ?)')->execute(array($i, $tipo, '', 'Prueba', $i * 30, $i * 20)); }
	$fechaTarifa = date('Y-m-d', strtotime('+30 days'));
	$tarifas = ControladorReservas::ctrPreciosPorPlan(array('id_habitacion' => 1, 'fecha_ingreso' => $fechaTarifa));
	comprobar($tarifas['romantico'] === $tarifas['plan:2'] && $tarifas['spa'] === $tarifas['plan:1'], 'Tarifas asociadas al plan correcto aunque cambie el orden');
	$db->exec('DELETE FROM planes WHERE id = 2');
	$tarifas = ControladorReservas::ctrPreciosPorPlan(array('id_habitacion' => 1, 'fecha_ingreso' => $fechaTarifa));
	comprobar(isset($tarifas['continental'], $tarifas['americano'], $tarifas['plan:1']) && !isset($tarifas['romantico']), 'Eliminar un plan no bloquea las reservas ni desplaza las tarifas');
	$seleccion = array('id_habitacion' => 1, 'fecha_ingreso' => $fechaTarifa, 'fecha_salida' => date('Y-m-d', strtotime('+32 days')), 'personas' => 2, 'plan' => 'plan:2');
	comprobar(ControladorReservas::ctrCalcularPrecioReserva($seleccion) === false, 'Una selección de plan eliminado no se cobra');
	$db->exec("INSERT INTO planes (id,tipo,img,descripcion,precio_alta,precio_baja) VALUES (20,'Escapada familiar','','Prueba',50,40)");
	$seleccion['plan'] = 'plan:20';
	comprobar(ControladorReservas::ctrCalcularPrecioReserva($seleccion) > 0, 'Los planes nuevos se pueden reservar por su identificador');
	$db->exec('DELETE FROM planes');
	$seleccion['plan'] = 'continental';
	comprobar(ControladorReservas::ctrCalcularPrecioReserva($seleccion) > 0, 'El plan continental funciona sin paquetes adicionales');
	$db->exec("INSERT INTO notificaciones (tipo,cantidad) VALUES ('reservas',0),('testimonios',0)");
	foreach (array(1, 2) as $id) {
		$db->prepare('INSERT INTO usuarios (id_u, nombre, email, password, foto, modo, verificacion, email_encriptado) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')->execute(array($id, 'Usuario Prueba ' . $id, 'prueba' . $id . '@example.test', password_hash('PruebaSegura2026!', PASSWORD_DEFAULT), '', 'directo', 1, ''));
	}
	$db->prepare("INSERT INTO administradores (id, perfil, nombre, usuario, password, estado) VALUES (1, 'Administrador', 'Prueba Administrador', 'pruebaadmin', ?, 1), (2, 'Empleado', 'Prueba Empleado', 'pruebaempleado', ?, 1)")->execute(array(password_hash('PruebaSegura2026!', PASSWORD_DEFAULT), password_hash('PruebaSegura2026!', PASSWORD_DEFAULT)));
	$_SESSION = array('id' => 1, 'validarSesion' => 'ok', 'versionSesion' => 1);
	$hashAjeno = $db->query('SELECT password FROM usuarios WHERE id_u = 2')->fetchColumn();
	$_POST = array('editarPassword' => 'OtraSegura2026!', 'passwordActual' => 'PruebaSegura2026!', 'idUsuarioPassword' => 2);
	ob_start(); (new ControladorUsuarios())->ctrCambiarPassword(); ob_end_clean();
	comprobar($hashAjeno === $db->query('SELECT password FROM usuarios WHERE id_u = 2')->fetchColumn(), 'Un usuario no puede cambiar la contraseña de otro');
	comprobar(!Cuentas::cambiarPassword(1, 'incorrecta', 'OtraSegura2026!'), 'Cambio exige contraseña actual');
	comprobar(Cuentas::cambiarPassword(1, 'PruebaSegura2026!', 'Nueva segura ! 2026'), 'Contraseñas con espacios y símbolos');
	comprobar((int)$db->query('SELECT version_sesion FROM usuarios WHERE id_u = 1')->fetchColumn() === 2, 'Cambio invalida las sesiones anteriores');
	comprobar(ControladorUsuarios::ctrRegistroRedesSociales(array('modo' => 'facebook', 'email' => 'prueba2@example.test')) === 'error', 'No se autentica una identidad Facebook enviada por el navegador');
	$antes = $db->query('SELECT password FROM usuarios WHERE id_u = 2')->fetchColumn();
	comprobar(!Cuentas::enviarToken(ModeloUsuarios::mdlMostrarUsuario('usuarios', 'id_u', 2), 'recuperacion'), 'SMTP desactivado produce fallo controlado');
	comprobar($antes === $db->query('SELECT password FROM usuarios WHERE id_u = 2')->fetchColumn(), 'Fallo de correo conserva la contraseña');
	comprobar((int)$db->query('SELECT COUNT(*) FROM tokens_cuenta')->fetchColumn() === 0, 'No quedan tokens de mensajes no enviados');
	$token = bin2hex(random_bytes(32));
	$db->prepare("INSERT INTO tokens_cuenta (id_usuario,tipo,token_hash,expira) VALUES (2,'recuperacion',?,DATE_ADD(NOW(), INTERVAL 1 HOUR))")->execute(array(hash('sha256', $token)));
	comprobar(Cuentas::consumirToken($token, 'recuperacion', 'NuevaPrueba2026!'), 'Token válido permite recuperar acceso');
	comprobar(!Cuentas::consumirToken($token, 'recuperacion', 'OtraPrueba2026!'), 'Token de recuperación de un solo uso');
	$expirado = bin2hex(random_bytes(32));
	$db->prepare("INSERT INTO tokens_cuenta (id_usuario,tipo,token_hash,expira) VALUES (2,'recuperacion',?,DATE_SUB(NOW(), INTERVAL 1 SECOND))")->execute(array(hash('sha256', $expirado)));
	comprobar(!Cuentas::consumirToken($expirado, 'recuperacion', 'OtraPrueba2026!'), 'Token vencido rechazado');
	comprobar(!Reservas::fechasValidas('2027-02-30', '2027-03-03'), 'Fecha inexistente rechazada');
	$r = datosReserva('PRUEBA-UNO');
	comprobar(Reservas::crear($r) === 'ok', 'Reserva manual creada pendiente');
	comprobar(Reservas::crear($r) === 'existente', 'Reintento idempotente');
	$rAjena = $r; $rAjena['id_usuario'] = 2;
	comprobar(Reservas::crear($rAjena) === 'error', 'Idempotencia vinculada al dueño de la reserva');
	$id = (int)$db->query("SELECT id_reserva FROM reservas WHERE codigo_reserva='PRUEBA-UNO'")->fetchColumn();
	$fechaCreacion = $db->query("SELECT fecha_reserva FROM reservas WHERE id_reserva=$id")->fetchColumn();
	comprobar(Reservas::crear(datosReserva('PRUEBA-DOS')) === 'nodisponible', 'Cruce de fechas impedido');
	$pub = ModeloReservas::mdlMostrarReservasHabitacion(1);
	comprobar(array_keys($pub[0]) === array('id_h', 'fecha_ingreso', 'fecha_salida'), 'Calendario público solo devuelve disponibilidad');
	$testimonio = (int)$db->query("SELECT id_testimonio FROM testimonios WHERE id_res=$id")->fetchColumn();
	comprobar(ModeloReservas::mdlActualizarTestimonio('', array('id_testimonio' => $testimonio, 'id_usuario' => 2, 'testimonio' => 'Ajeno')) === 'error', 'Testimonios protegidos por propietario');
	comprobar(ModeloReservas::mdlMostrarTestimonios('', '', '', '', 'id_hab', 1) === array(), 'Testimonios no aprobados no son públicos');
	comprobar(Reservas::modificar($id, 'rechazar', array(), 1) === 'ok', 'Rechazo de pago registrado');
	comprobar(Reservas::disponible(1, $r['fecha_ingreso'], $r['fecha_salida']), 'Rechazo libera la disponibilidad');
	comprobar(Reservas::crear(datosReserva('PRUEBA-DOS')) === 'ok', 'Nueva reserva ocupa fechas liberadas');
	comprobar(Reservas::modificar($id, 'confirmar', array(), 1) === 'nodisponible', 'No confirmar un pago rechazado sobre otra reserva');
	$id2 = (int)$db->query("SELECT id_reserva FROM reservas WHERE codigo_reserva='PRUEBA-DOS'")->fetchColumn();
	comprobar(Reservas::modificar($id2, 'confirmar', array(), 1) === 'ok', 'Confirmación de pago');
	comprobar(Reservas::modificar($id2, 'confirmar', array(), 1) === 'ok', 'Confirmación idempotente');
	comprobar(Reservas::modificar($id2, 'rechazar', array(), 1) === 'pagada', 'No rechazar un pago confirmado');
	comprobar(Reservas::modificar($id2, 'cancelar', array(), 1) === 'ok', 'Cancelar conserva la reserva');
	$cancelada = $db->query("SELECT * FROM reservas WHERE id_reserva=$id2")->fetch();
	comprobar($cancelada['fecha_ingreso'] === $r['fecha_ingreso'] && $cancelada['fecha_salida'] === $r['fecha_salida'] && $cancelada['estado_reserva'] === 'cancelada', 'Cancelación conserva fechas e historial');
	comprobar($fechaCreacion === $db->query("SELECT fecha_reserva FROM reservas WHERE id_reserva=$id")->fetchColumn(), 'Fecha de creación inmutable al modificar');
	comprobar((int)$db->query('SELECT COUNT(*) FROM reserva_eventos')->fetchColumn() >= 5, 'Operaciones con trazabilidad');
	comprobar(!ControladorPagos::qrDisponible('yape'), 'QR sin configurar no acepta pagos');
	comprobar(!ControladorPagos::metodoDisponible('yape') && !ControladorPagos::metodoDisponible('plin'), 'Método de pago sin celular ni titular no se habilita');
	$carpeta = sys_get_temp_dir() . '/killari_archivos_' . bin2hex(random_bytes(4)); mkdir($carpeta);
	file_put_contents($carpeta . '/protegido.php', 'prueba');
	comprobar(!Seguridad::eliminarImagen($carpeta . '/protegido.php', $carpeta), 'No se borran archivos PHP mediante rutas de imagen');
	unlink($carpeta . '/protegido.php'); rmdir($carpeta);
	$imagenPrueba = 'vistas/img/revision-' . bin2hex(random_bytes(8)) . '.png';
	$archivoPrueba = RUTA_IMAGENES_ADMIN . '/' . substr($imagenPrueba, strlen('vistas/img/'));
	file_put_contents($archivoPrueba, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aWQAAAABJRU5ErkJggg=='));
	try {
		$db->prepare('INSERT INTO banner (img) VALUES (?)')->execute(array($imagenPrueba));
		$idBanner = $db->lastInsertId();
		comprobar(!Seguridad::eliminarImagenSinUso($imagenPrueba) && is_file($archivoPrueba), 'Una imagen referenciada no se elimina');
		$db->prepare('DELETE FROM banner WHERE id = ?')->execute(array($idBanner));
		comprobar(Seguridad::eliminarImagenSinUso($imagenPrueba) && !is_file($archivoPrueba), 'Una imagen sin referencias se elimina tras confirmar el cambio');
	} finally { if (is_file($archivoPrueba)) { unlink($archivoPrueba); } }
	comprobar(Seguridad::limitar('prueba-limite', 'usuario', 1), 'Primer intento permitido');
	comprobar(!Seguridad::limitar('prueba-limite', 'usuario', 1), 'Reintentos limitados en base de datos');
	// Dos procesos independientes compiten por la misma habitación.
	$procesos = array();
	foreach (array('CONCURRENTE-A', 'CONCURRENTE-B') as $codigo) {
		$p = proc_open(array(PHP_BINARY, __DIR__ . '/concurrente.php'), array(0 => array('pipe', 'r'), 1 => array('pipe', 'w'), 2 => array('pipe', 'w')), $pipes);
		fwrite($pipes[0], json_encode(datosReserva($codigo, date('Y-m-d', strtotime('+60 days')), date('Y-m-d', strtotime('+62 days'))))); fclose($pipes[0]);
		$procesos[] = array($p, $pipes);
	}
	$resultados = array();
	foreach ($procesos as $proceso) { $resultados[] = trim(stream_get_contents($proceso[1][1])); $error = stream_get_contents($proceso[1][2]); fclose($proceso[1][1]); fclose($proceso[1][2]); comprobar(proc_close($proceso[0]) === 0, 'Proceso concurrente termina correctamente'); }
	sort($resultados);
	comprobar($resultados === array('nodisponible', 'ok'), 'Concurrencia real: solo una reserva ocupa el intervalo');
	if (in_array('--conservar', $argv, true)) {
		// Restaurar solo las contraseñas de las cuentas de prueba para la revisión de navegador.
		$db->prepare('UPDATE usuarios SET password = ?')->execute(array(password_hash('PruebaSegura2026!', PASSWORD_DEFAULT)));
	}
} catch (Throwable $e) { $salida = 1; $pruebas[] = array('error' => $e->getMessage()); }
finally {
	$conservar = $salida === 0 && in_array('--conservar', $argv, true);
	if (!$conservar) { $adminDb->exec("DROP DATABASE `$nombre`"); }
	echo json_encode(array('base_temporal' => $nombre, 'conservada' => $conservar, 'pruebas' => $pruebas), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), PHP_EOL;
}
exit($salida);
