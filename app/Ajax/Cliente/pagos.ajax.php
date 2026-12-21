<?php
require_once __DIR__ . '/../../bootstrap.php';
require_once __DIR__ . '/../../Controladores/Cliente/pagos.controlador.php';
header('Content-Type: application/json; charset=utf-8');
if (($_SESSION['validarSesion'] ?? '') !== 'ok' || empty($_SESSION['id'])) { Seguridad::abortar(403, 'Inicia sesión para registrar tu reserva.'); }
$accion = $_POST['accion'] ?? '';
if (!in_array($accion, array('pagoEfectivo', 'pagoManualQR'), true)) { Seguridad::abortar(400, 'La opción de pago solicitada no está disponible.'); }
$reserva = ControladorPagos::ctrDatosReservaPendiente();
if (!$reserva) { Seguridad::abortar(400, 'Selecciona una habitación y fechas válidas antes de reservar.'); }
$metodo = 'Efectivo'; $estado = 'pendiente'; $operacion = 'EFECTIVO-' . $reserva['codigo_reserva'];
if ($accion === 'pagoManualQR') {
	$billetera = $_POST['billetera'] ?? '';
	if (!ControladorPagos::metodoDisponible($billetera)) { Seguridad::abortar(400, 'Esta billetera todavía no está configurada. Puedes pagar en efectivo en recepción.'); }
	$numero = trim((string)($_POST['operacion'] ?? ''));
	if (!preg_match('/^[A-Za-z0-9-]{4,30}$/D', $numero)) { Seguridad::abortar(400, 'Introduce el número de operación de tu transferencia (4 a 30 caracteres).'); }
	$operacion = 'OP-' . $numero; $metodo = strtoupper($billetera); $estado = 'por confirmar';
}
$monto = ControladorPagos::ctrMontoReserva($reserva);
if ($monto === false || $monto <= 0) { Seguridad::abortar(400, 'No se pudo calcular el precio. Vuelve a elegir la habitación.'); }
$resultado = ControladorPagos::ctrRegistrarReserva($reserva, $monto, $operacion, $metodo, $estado, (int)$_SESSION['id']);
if ($resultado !== 'ok' && $resultado !== 'existente') { Seguridad::abortar(409, $resultado === 'nodisponible' ? 'La habitación ya no está disponible para esas fechas. Elige otras fechas.' : 'No se pudo registrar la reserva. Revisa tu selección.'); }
if ($resultado === 'ok') { ControladorPagos::ctrEnviarCorreoReserva($reserva, $monto, $metodo, $estado, $_SESSION['email'], $_SESSION['nombre']); }
echo json_encode(array('ok' => true, 'codigo' => $reserva['codigo_reserva'], 'estado' => $estado));
