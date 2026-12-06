<?php
declare(strict_types=1);

require_once __DIR__.'/../../config/app.php';
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../helpers/response.php';
require_once __DIR__.'/../../helpers/request.php';
require_once __DIR__.'/../../helpers/auth.php';
require_once __DIR__.'/../../helpers/solicitudes.php';

$user = requireRole(['ADMIN_SISTEMA', 'ADMIN_SERVICIOS']);
$data = readJson();

$id = (int)($_GET['id'] ?? 0);
$fecha = trim((string)($data['fecha_programada'] ?? ''));

if ($id <= 0 || $fecha === '') {
    jsonResponse(422, [
        'ok' => false,
        'message' => 'Debe indicar una solicitud y una fecha de programación'
    ]);
}

// datetime-local del navegador llega como YYYY-MM-DDTHH:mm.
$fechaValidada = DateTimeImmutable::createFromFormat('!Y-m-d\\TH:i', $fecha);
$erroresFecha = DateTimeImmutable::getLastErrors();

if (
    !$fechaValidada ||
    ($erroresFecha !== false &&
        ($erroresFecha['warning_count'] > 0 || $erroresFecha['error_count'] > 0)) ||
    $fechaValidada->format('Y-m-d\\TH:i') !== $fecha ||
    $fechaValidada <= new DateTimeImmutable()
) {
    jsonResponse(422, [
        'ok' => false,
        'message' => 'La fecha programada debe ser válida y futura'
    ]);
}
$fecha = $fechaValidada->format('Y-m-d H:i:s');

try {
    $pdo = getPDO();
    $pdo->beginTransaction();

    $solicitud = obtenerSolicitudBloqueada($pdo, $id);

    if (!$solicitud) {
        rollbackJson($pdo, 404, 'Solicitud no encontrada');
    }

    if ($solicitud['estado'] !== 'AUTORIZADA') {
        rollbackJson($pdo, 409, 'La solicitud debe estar AUTORIZADA para programarse');
    }

    $stmt = $pdo->prepare(
        'UPDATE solicitudes_servicio
         SET estado = "PROGRAMADA", fecha_programada = :fecha,
             administrador_id = :admin
         WHERE id = :id'
    );

    $stmt->execute([
        ':fecha' => $fecha,
        ':admin' => $user['id'],
        ':id' => $id
    ]);

    registrarHistorial(
        $pdo,
        $id,
        (int)$user['id'],
        'AUTORIZADA',
        'PROGRAMADA',
        'Servicio programado para '.$fecha
    );

    $pdo->commit();

    jsonResponse(200, [
        'ok' => true,
        'message' => 'Solicitud programada correctamente'
    ]);

} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    jsonResponse(500, [
        'ok' => false,
        'message' => 'No fue posible programar la solicitud'
    ]);
}