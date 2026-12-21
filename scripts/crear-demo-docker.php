<?php
/* Ejecucion explicita: crea dos cuentas nuevas, nunca reemplaza las importadas. */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../app/Conexion.php';

try {
    if (getenv('HOTEL_DOCKER') !== '1' || DB_HOST !== 'db' || DB_PORT !== 3306) {
        throw new RuntimeException('Este comando solo se permite dentro del entorno Docker db:3306.');
    }
    $db = Conexion::conectar();
    $admin = 'demodocker';
    $cliente = 'demo.docker@example.test';
    $stmt = $db->prepare('SELECT COUNT(*) FROM administradores WHERE usuario = ?');
    $stmt->execute(array($admin));
    $existeAdmin = (bool)$stmt->fetchColumn();
    $stmt = $db->prepare('SELECT COUNT(*) FROM usuarios WHERE email = ?');
    $stmt->execute(array($cliente));
    if ($existeAdmin || $stmt->fetchColumn()) {
        throw new RuntimeException('Ya existe alguna cuenta de demostracion. No se ha modificado ninguna cuenta ni contraseña.');
    }
    $passwordAdmin = 'Demo!' . bin2hex(random_bytes(10));
    $passwordCliente = 'Demo!' . bin2hex(random_bytes(10));
    $db->beginTransaction();
    $db->prepare('INSERT INTO administradores (perfil,nombre,usuario,password,estado) VALUES (?,?,?,?,1)')
        ->execute(array('Administrador', 'Administrador Demo Docker', $admin, password_hash($passwordAdmin, PASSWORD_DEFAULT)));
    $db->prepare('INSERT INTO usuarios (nombre,password,email,foto,modo,verificacion,email_encriptado) VALUES (?,?,?,?,?,1,?)')
        ->execute(array('Cliente Demo Docker', password_hash($passwordCliente, PASSWORD_DEFAULT), $cliente, '', 'directo', ''));
    $db->commit();
    echo json_encode(array(
        'admin' => array('usuario' => $admin, 'password' => $passwordAdmin),
        'cliente' => array('usuario' => $cliente, 'password' => $passwordCliente)
    ), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), PHP_EOL;
} catch (Throwable $error) {
    if (isset($db) && $db->inTransaction()) { $db->rollBack(); }
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
