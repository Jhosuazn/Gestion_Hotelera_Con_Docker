<?php
require_once __DIR__ . '/verificar-admin.php';
require_once __DIR__ . '/../../Controladores/Admin/reservas.controlador.php';
require_once __DIR__ . '/../../Modelos/reservas.modelo.php';
if (isset($_POST['idHabitacion'])) {
	header('Content-Type: application/json; charset=utf-8');
	$filas = ControladorReservas::ctrMostrarReservas('id_habitacion', (int)$_POST['idHabitacion']);
	echo json_encode(array_values(array_filter($filas, function ($r) { return $r['estado_reserva'] === 'activa' && $r['estado_pago'] !== 'rechazado'; })));
	exit;
}
if (!isset($_POST['idReserva'])) { Seguridad::abortar(400, 'Falta identificar la reserva.'); }
header('Content-Type: text/plain; charset=utf-8');
$datos = array('id_reserva' => (int)$_POST['idReserva']);
if (($_POST['accion'] ?? '') === 'cancelar') {
	$datos['accion'] = 'cancelar';
} else {
	$datos['fecha_ingreso'] = (string)($_POST['fechaIngreso'] ?? '');
	$datos['fecha_salida'] = (string)($_POST['fechaSalida'] ?? '');
}
echo ControladorReservas::ctrCambiarReserva($datos);
