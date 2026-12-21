<?php
require_once __DIR__ . '/verificar-admin.php';
require_once __DIR__ . '/../../Reservas.php';
header('Content-Type: application/json; charset=utf-8');
$accion = $_POST['accion'] ?? '';
$id = (int)($_POST['idReserva'] ?? 0);
if (!$id || !in_array($accion, array('confirmar', 'rechazar'), true)) { Seguridad::abortar(400, 'Reserva o acción no válida.'); }
$resultado = Reservas::modificar($id, $accion, array(), (int)$_SESSION['idBackend']);
$mensajes = array('cancelada' => 'La reserva está cancelada.', 'pagada' => 'No se puede rechazar una reserva pagada.', 'nodisponible' => 'Otra reserva ocupa esas fechas. No se confirmó el pago.');
if ($resultado !== 'ok') { Seguridad::abortar(409, $mensajes[$resultado] ?? 'No se pudo actualizar la reserva.'); }
echo json_encode(array('ok' => true, 'estado' => $accion === 'confirmar' ? 'pagado' : 'rechazado'));
