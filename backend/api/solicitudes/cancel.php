<?php
declare(strict_types=1);

require_once __DIR__.'/../../config/app.php';
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../helpers/response.php';
require_once __DIR__.'/../../helpers/request.php';
require_once __DIR__.'/../../helpers/auth.php';
require_once __DIR__.'/../../helpers/solicitudes.php';

$user = requireRole(['CLIENTE', 'ADMIN_SISTEMA', 'ADMIN_SERVICIOS']);
$id = (int)($_GET['id'] ?? 0);
$data = readJson();
$comentario = trim((string)($data['observaciones'] ?? ''));

if ($id <= 0) {
    jsonResponse(422, ['ok' => false, 'message' => 'Solicitud no válida']);
}

try {
    $pdo = getPDO();
    $pdo->beginTransaction();

    $solicitud = obtenerSolicitudBloqueada($pdo, $id);

    if (!$solicitud) {
        rollbackJson($pdo, 404, 'Solicitud no encontrada');
    }

    $esCliente = $user['rol'] === 'CLIENTE';

    if ($esCliente && (int)$solicitud['usuario_id'] !== (int)$user['id']) {
        rollbackJson($pdo, 403, 'No puede cancelar una solicitud que no le pertenece');
    }

    $estadosPermitidos = $esCliente
        ? ['SOLICITADA', 'AUTORIZADA']
        : ['SOLICITADA', 'AUTORIZADA', 'PROGRAMADA'];

    if (!in_array($solicitud['estado'], $estadosPermitidos, true)) {
        rollbackJson($pdo, 409, 'No es posible cancelar la solicitud en su estado actual');
    }

    $stmt = $pdo->prepare(
        'UPDATE solicitudes_servicio
         SET estado = "CANCELADA"
         WHERE id = :id'
    );

    $stmt->execute([':id' => $id]);

    registrarHistorial(
        $pdo,
        $id,
        (int)$user['id'],
        $solicitud['estado'],
        'CANCELADA',
        $comentario !== '' ? $comentario : 'Solicitud cancelada'
    );

    $pdo->commit();

    jsonResponse(200, [
        'ok' => true,
        'message' => 'Solicitud cancelada correctamente'
    ]);

} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    jsonResponse(500, [
        'ok' => false,
        'message' => 'No fue posible cancelar la solicitud'
    ]);
}