<?php
/* HTTP real y CRUD. Ejecutar SOLO en el proyecto desechable de verificar-funcional.ps1. */
if (PHP_SAPI !== 'cli') { exit(1); }
require_once __DIR__ . '/../app/Conexion.php';
if (getenv('HOTEL_DOCKER') !== '1' || DB_HOST !== 'db' || strpos(DB_NAME, 'killari_revision_') !== 0) {
	fwrite(STDERR, "Esta prueba requiere una base desechable killari_revision_* en Docker.\n"); exit(1);
}
$db = Conexion::conectar();
$total = 0;
function verificar($ok, $mensaje) {
	global $total;
	if (!$ok) { throw new RuntimeException($mensaje); }
	$total++; echo "[OK] $mensaje\n";
}
function navegador() {
	$c = curl_init();
	curl_setopt_array($c, array(CURLOPT_RETURNTRANSFER => true, CURLOPT_COOKIEFILE => '', CURLOPT_TIMEOUT => 30, CURLOPT_FOLLOWLOCATION => false));
	return $c;
}
function pedir($c, $ruta, $datos = null, $token = '') {
	curl_setopt_array($c, array(CURLOPT_URL => 'http://127.0.0.1' . $ruta, CURLOPT_POST => $datos !== null,
		CURLOPT_HTTPHEADER => $token !== '' ? array('X-CSRF-Token: ' . $token) : array()));
	if ($datos !== null) { curl_setopt($c, CURLOPT_POSTFIELDS, $datos); }
	$html = curl_exec($c);
	if ($html === false) { throw new RuntimeException(curl_error($c)); }
	clearstatcache(); // Apache modifica archivos desde otro proceso.
	return array((int)curl_getinfo($c, CURLINFO_RESPONSE_CODE), $html);
}
function token($html) {
	if (!preg_match('/name="csrf-token" content="([a-f0-9]+)"/', $html, $m)) { throw new RuntimeException('Falta CSRF'); }
	return $m[1];
}
function fila($tabla, $id, $clave = 'id') {
	global $db;
	$s = $db->prepare("SELECT * FROM $tabla WHERE $clave = ?"); $s->execute(array($id)); return $s->fetch();
}
function archivoImagen($ruta) { return RUTA_IMAGENES_ADMIN . '/' . substr($ruta, strlen('vistas/img/')); }

try {
	$sufijo = bin2hex(random_bytes(5));
	$usuario = 'revision' . $sufijo; $email = $usuario . '@example.test'; $password = 'Revision!' . bin2hex(random_bytes(12));
	$db->prepare("INSERT INTO administradores (perfil,nombre,usuario,password,estado) VALUES ('Administrador','Revision Automatizada',?,?,1)")
		->execute(array($usuario, password_hash($password, PASSWORD_DEFAULT)));
	$db->prepare("INSERT INTO usuarios (nombre,password,email,foto,modo,verificacion,email_encriptado) VALUES ('Revision Automatizada',?,?,'','directo',1,'')")
		->execute(array(password_hash($password, PASSWORD_DEFAULT), $email));
	$idCliente = (int)$db->lastInsertId();
	file_put_contents('/tmp/killari-revision-cuentas.json', json_encode(array('admin' => array('usuario' => $usuario, 'password' => $password), 'cliente' => array('usuario' => $email, 'password' => $password))));
	chmod('/tmp/killari-revision-cuentas.json', 0600);
	$anonimo = navegador();
	list($status) = pedir($anonimo, '/backend/ajax/tablaReservas.ajax.php'); verificar($status === 403, 'Listados privados exigen sesión');
	list($status) = pedir($anonimo, '/ajax/pagos.ajax.php', array('accion' => 'pagoEfectivo')); verificar($status === 403, 'POST sin CSRF rechazado');
	$admin = navegador(); list(, $html) = pedir($admin, '/backend/'); $csrf = token($html);
	list($status, $html) = pedir($admin, '/backend/', array('ingresoUsuario' => $usuario, 'ingresoPassword' => $password), $csrf);
	verificar($status === 200 && strpos($html, URL_BACKEND . '/inicio') !== false, 'Login administrativo con formulario real');
	foreach (array('inicio', 'administradores', 'usuarios', 'habitaciones', 'categorias', 'banner', 'planes', 'reservas', 'testimonios', 'recorrido', 'restaurante') as $pagina) {
		list($status, $html) = pedir($admin, '/backend/' . $pagina);
		verificar($status === 200 && strpos($html, 'sidebar-mini kb-admin') !== false, 'Página administrativa: ' . $pagina);
	}
	foreach (array('Administradores', 'Usuarios', 'Habitaciones', 'Categorias', 'Banner', 'Planes', 'Reservas', 'Testimonios', 'Recorrido', 'Restaurante') as $modulo) {
		list($status, $json) = pedir($admin, '/backend/ajax/tabla' . $modulo . '.ajax.php');
		verificar($status === 200 && isset(json_decode($json, true)['data']), 'Listado AJAX: ' . $modulo);
	}
	$foto = new CURLFile(RUTA_IMAGENES_ADMIN . '/usuarios/default/default.png', 'image/png', 'revision.png');
	$casos = array(
		'banner' => array('crear' => array('subirBanner' => $foto), 'editar' => array('editarBanner' => $foto), 'id' => 'idBanner', 'borrar' => array('rutaBanner' => ''), 'fotos' => array('img')),
		'planes' => array('crear' => array('tipoPlan' => 'Plan Revision', 'descripcionPlan' => 'Prueba funcional', 'precio_alta' => '50.25', 'precio_baja' => '40.50', 'subirImgPlan' => $foto),
			'editar' => array('editarPlan' => 'Plan Revisado', 'editarDescripcionPlan' => 'Actualizado', 'editar_precio_alta' => '60.75', 'editar_precio_baja' => '45.50', 'editarImgPlan' => $foto), 'id' => 'idPlan', 'borrar' => array('imgPlan' => ''), 'fotos' => array('img')),
		'categorias' => array('crear' => array('rutaCategoria' => 'revision-' . $sufijo, 'tipoCategoria' => 'Revision', 'descripcionCategoria' => 'Prueba funcional', 'colorCategoria' => '#112233', 'caracteristicasCategoria' => 'WiFi', 'continental_alta' => '120', 'continental_baja' => '100', 'americano_alta' => '150', 'americano_baja' => '130', 'subirImgCategoria' => $foto),
			'editar' => array('editarRutaCategoria' => 'revision-' . $sufijo, 'editarDescripcionCategoria' => 'Actualizado', 'editarColorCategoria' => '#223344', 'editarCaracteristicasCategoria' => 'WiFi', 'editar_continental_alta' => '125', 'editar_continental_baja' => '105', 'editar_americano_alta' => '155', 'editar_americano_baja' => '135', 'editarImgCategoria' => $foto), 'id' => 'idCategoria', 'borrar' => array('imgCategoria' => '', 'tipoCategoria' => 'Revision'), 'fotos' => array('img')),
		'restaurante' => array('crear' => array('descripcionRestaurante' => 'Plato de prueba', 'subirImgRestaurante' => $foto), 'editar' => array('editarDescripcionRestaurante' => 'Plato actualizado', 'editarImgRestaurante' => $foto), 'id' => 'idRestaurante', 'borrar' => array('imgRestaurante' => ''), 'fotos' => array('img')),
		'recorrido' => array('crear' => array('tituloRecorrido' => 'Recorrido Revision', 'descripcionRecorrido' => 'Prueba funcional', 'subirImgPeqRecorrido' => $foto, 'subirImgGrandeRecorrido' => $foto), 'editar' => array('editarRecorrido' => 'Recorrido Revisado', 'editarDescripcionRecorrido' => 'Actualizado', 'editarImgPeqRecorrido' => $foto, 'editarImgGrandeRecorrido' => $foto), 'id' => 'idRecorrido', 'borrar' => array('imgPeqRecorrido' => '', 'imgGrandeRecorrido' => ''), 'fotos' => array('foto_peq', 'foto_grande'))
	);
	foreach ($casos as $tabla => $caso) {
		$antes = (int)$db->query("SELECT COALESCE(MAX(id),0) FROM $tabla")->fetchColumn();
		list($status) = pedir($admin, '/backend/' . $tabla, $caso['crear'], $csrf);
		$id = (int)$db->query("SELECT MAX(id) FROM $tabla")->fetchColumn(); $creada = fila($tabla, $id);
		verificar($status === 200 && $id > $antes, 'Crear contenido: ' . $tabla);
		foreach ($caso['fotos'] as $campo) { verificar(is_file(archivoImagen($creada[$campo])), 'Imagen creada: ' . $tabla . '.' . $campo); }
		list($status) = pedir($admin, '/backend/' . $tabla, array_merge($caso['editar'], array($caso['id'] => $id)), $csrf);
		$editada = fila($tabla, $id);
		foreach ($caso['fotos'] as $campo) {
			verificar($status === 200 && $creada[$campo] !== $editada[$campo] && is_file(archivoImagen($editada[$campo])) && !is_file(archivoImagen($creada[$campo])), 'Reemplazo y limpieza de imagen: ' . $tabla . '.' . $campo);
		}
		list($status, $respuesta) = pedir($admin, '/backend/ajax/' . $tabla . '.ajax.php', array_merge($caso['borrar'], array('idEliminar' => $id)), $csrf);
		verificar($status === 200 && trim($respuesta) === 'ok' && !fila($tabla, $id), 'Eliminar contenido: ' . $tabla);
		foreach ($caso['fotos'] as $campo) { verificar(!is_file(archivoImagen($editada[$campo])), 'Limpieza al eliminar: ' . $tabla . '.' . $campo); }
	}
	// Galería y recorrido virtual por el mismo endpoint usado por el panel.
	$imagen = 'data:image/png;base64,' . base64_encode(file_get_contents($foto->getFilename()));
	$habitacion = array('tipo_h' => '1', 'tipo' => 'Suite', 'estilo' => 'Revision', 'galeria' => json_encode(array($imagen)), 'video' => 'revision', 'recorrido_virtual' => $imagen, 'descripcion' => 'Prueba funcional', 'galeriaAntigua' => '', 'antiguoRecorrido' => '', 'idHabitacion' => '');
	list($status, $respuesta) = pedir($admin, '/backend/ajax/habitaciones.ajax.php', $habitacion, $csrf);
	verificar($status === 200 && trim($respuesta) === 'ok', 'Crear habitación con galería y recorrido virtual');
	$idHabitacion = (int)$db->query('SELECT MAX(id_h) FROM habitaciones')->fetchColumn(); $creada = fila('habitaciones', $idHabitacion, 'id_h');
	$habitacion['idHabitacion'] = $idHabitacion; $habitacion['estilo'] = 'Revision Editada';
	list($status, $respuesta) = pedir($admin, '/backend/ajax/habitaciones.ajax.php', $habitacion, $csrf);
	$editada = fila('habitaciones', $idHabitacion, 'id_h');
	verificar($status === 200 && trim($respuesta) === 'ok' && $editada['estilo'] === 'Revision Editada' && $editada['galeria'] !== $creada['galeria'], 'Editar habitación y reemplazar galería');
	verificar(!is_file(archivoImagen(json_decode($creada['galeria'], true)[0])) && !is_file(archivoImagen($creada['recorrido_virtual'])), 'Fotos antiguas de habitación retiradas tras guardar');
	list($status, $respuesta) = pedir($admin, '/backend/ajax/habitaciones.ajax.php', array('idEliminar' => $idHabitacion, 'galeriaHabitacion' => '', 'recorridoHabitacion' => ''), $csrf);
	verificar($status === 200 && trim($respuesta) === 'ok' && !fila('habitaciones', $idHabitacion, 'id_h'), 'Eliminar habitación sin reservas');

	// Crear/editar/activar y eliminar un empleado, manteniendo al administrador de prueba.
	$empleado = 'empleado' . $sufijo;
	pedir($admin, '/backend/administradores', array('registroNombre' => 'Empleado Revision', 'registroUsuario' => $empleado, 'registroPassword' => $password, 'registroPerfil' => 'Empleado'), $csrf);
	$idEmpleado = (int)$db->query('SELECT MAX(id) FROM administradores')->fetchColumn();
	verificar(fila('administradores', $idEmpleado)['usuario'] === $empleado, 'Crear empleado');
	pedir($admin, '/backend/administradores', array('editarId' => $idEmpleado, 'editarNombre' => 'Empleado Revisado', 'editarUsuario' => $empleado, 'editarPassword' => '', 'editarPerfil' => 'Empleado'), $csrf);
	verificar(fila('administradores', $idEmpleado)['nombre'] === 'Empleado Revisado', 'Editar empleado sin cambiar contraseña');
	pedir($admin, '/backend/ajax/administradores.ajax.php', array('estadoAdmin' => '1', 'idAdmin' => $idEmpleado), $csrf);
	$sesionEmpleado = navegador(); list(, $html) = pedir($sesionEmpleado, '/backend/');
	pedir($sesionEmpleado, '/backend/', array('ingresoUsuario' => $empleado, 'ingresoPassword' => $password), token($html));
	list($status) = pedir($sesionEmpleado, '/backend/ajax/tablaReservas.ajax.php'); verificar($status === 403, 'Empleado no accede a reservas privadas');
	pedir($admin, '/backend/ajax/administradores.ajax.php', array('idEliminar' => $idEmpleado), $csrf);
	verificar(!fila('administradores', $idEmpleado), 'Eliminar empleado');

	$cliente = navegador(); list(, $html) = pedir($cliente, '/'); $csrfCliente = token($html);
	list($status) = pedir($cliente, '/', array('ingresoEmail' => $email, 'ingresoPassword' => $password), $csrfCliente);
	verificar($status === 302, 'Login cliente');
	list($status, $html) = pedir($cliente, '/perfil'); verificar($status === 200 && strpos($html, 'passwordActual') !== false, 'Perfil autenticado');
	pedir($cliente, '/perfil', array('idUsuarioFoto' => $idCliente, 'cambiarImagen' => $foto), $csrfCliente);
	$perfil = fila('usuarios', $idCliente, 'id_u'); verificar($perfil['foto'] !== '' && is_file(archivoImagen($perfil['foto'])), 'Subir foto de perfil');
	foreach (array('Efectivo', 'yape', 'plin') as $indice => $metodo) {
		$ingreso = date('Y-m-d', strtotime('+' . (100 + $indice * 4) . ' days')); $salida = date('Y-m-d', strtotime($ingreso . ' +2 days'));
		curl_setopt($cliente, CURLOPT_COOKIE, 'idHabitacion=1; fechaIngreso=' . $ingreso . '; fechaSalida=' . $salida . '; planReserva=continental; personasReserva=2; codigoReserva=' . $sufijo . $indice);
		$datos = $metodo === 'Efectivo' ? array('accion' => 'pagoEfectivo') : array('accion' => 'pagoManualQR', 'billetera' => $metodo, 'operacion' => 'REVISION-' . $sufijo);
		list($status, $json) = pedir($cliente, '/ajax/pagos.ajax.php', $datos, $csrfCliente); $pago = json_decode($json, true);
		verificar($status === 200 && !empty($pago['ok']), 'Registrar reserva: ' . $metodo);
		$s = $db->prepare('SELECT * FROM reservas WHERE codigo_reserva = ?'); $s->execute(array($pago['codigo'])); $reserva = $s->fetch();
		if ($indice === 0) {
			$s = $db->prepare('SELECT id_testimonio FROM testimonios WHERE id_res = ?'); $s->execute(array($reserva['id_reserva'])); $idTestimonio = (int)$s->fetchColumn();
			pedir($cliente, '/perfil', array('idTestimonio' => $idTestimonio, 'actualizarTestimonio' => 'Excelente estancia de prueba'), $csrfCliente);
			verificar(fila('testimonios', $idTestimonio, 'id_testimonio')['testimonio'] === 'Excelente estancia de prueba', 'Cliente publica su testimonio para revisión');
			pedir($admin, '/backend/ajax/testimonios.ajax.php', array('idTestimonio' => $idTestimonio, 'estadoTestimonio' => '1'), $csrf);
			verificar((int)fila('testimonios', $idTestimonio, 'id_testimonio')['aprobado'] === 1, 'Administrador aprueba testimonio');
			list(, $json) = pedir($cliente, '/ajax/reservas.ajax.php', array('id_h' => 1), $csrfCliente);
			verificar(strpos($json, 'Excelente estancia de prueba') !== false, 'Testimonio aprobado visible en el listado público');
			list(, $json) = pedir($admin, '/backend/ajax/usuarios.ajax.php', array('idUsuarioR' => $idCliente), $csrf);
			verificar(count(json_decode($json, true)) === 1, 'Consulta administrativa de reservas del huésped');
			list(, $respuesta) = pedir($admin, '/backend/ajax/reservas.ajax.php', array('idReserva' => $reserva['id_reserva'], 'fechaIngreso' => $ingreso, 'fechaSalida' => date('Y-m-d', strtotime($salida . ' +1 day'))), $csrf);
			verificar(trim($respuesta) === 'ok' && fila('reservas', $reserva['id_reserva'], 'id_reserva')['pago_reserva'] === $reserva['pago_reserva'], 'Reprogramar reserva conserva el importe acordado');
		}
		list($status, $json) = pedir($admin, '/backend/ajax/confirmarPagoReserva.ajax.php', array('idReserva' => $reserva['id_reserva'], 'accion' => 'confirmar'), $csrf);
		verificar($status === 200 && !empty(json_decode($json, true)['ok']) && fila('reservas', $reserva['id_reserva'], 'id_reserva')['estado_pago'] === 'pagado', 'Confirmar pago: ' . $metodo);
		list(, $html) = pedir($cliente, '/perfil'); verificar(strpos($html, $pago['codigo']) !== false, 'Reserva visible en el perfil: ' . $metodo);
		list(, $respuesta) = pedir($admin, '/backend/ajax/reservas.ajax.php', array('idReserva' => $reserva['id_reserva'], 'accion' => 'cancelar'), $csrf);
		verificar(trim($respuesta) === 'ok' && fila('reservas', $reserva['id_reserva'], 'id_reserva')['estado_reserva'] === 'cancelada', 'Cancelar conservando historial: ' . $metodo);
	}
	echo "RESULTADO: $total comprobaciones HTTP/CRUD correctas.\n";
} catch (Throwable $e) { fwrite(STDERR, '[ERROR] ' . $e->getMessage() . "\n"); exit(1); }
