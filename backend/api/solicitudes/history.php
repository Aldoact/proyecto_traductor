<?php
declare(strict_types=1);

require_once __DIR__.'/../../config/app.php';
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../helpers/response.php';
require_once __DIR__.'/../../helpers/auth.php';

$user = requireRole(['CLIENTE', 'ADMIN_SISTEMA', 'ADMIN_SERVICIOS']);
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    jsonResponse(422, ['ok' => false, 'message' => 'Solicitud no válida']);
}

try {
    $pdo = getPDO();

    $stmt = $pdo->prepare(
        'SELECT h.id, h.solicitud_id, h.usuario_id,
                u.nombre AS usuario,
                h.estado_anterior, h.estado_nuevo,
                h.comentario, h.fecha
         FROM historial_solicitud h
         INNER JOIN usuarios u ON u.id = h.usuario_id
         INNER JOIN solicitudes_servicio ss ON ss.id = h.solicitud_id
         WHERE h.solicitud_id = :id
           AND (:es_admin = 1 OR ss.usuario_id = :usuario)
         ORDER BY h.fecha ASC, h.id ASC'
    );

    $esAdmin = in_array(
        $user['rol'],
        ['ADMIN_SISTEMA', 'ADMIN_SERVICIOS'],
        true
    );

    $stmt->execute([
        ':id' => $id,
        ':es_admin' => $esAdmin ? 1 : 0,
        ':usuario' => $user['id']
    ]);

    jsonResponse(200, [
        'ok' => true,
        'data' => $stmt->fetchAll()
    ]);

} catch (Throwable $e) {
    jsonResponse(500, [
        'ok' => false,
        'message' => 'No fue posible consultar el historial'
    ]);
}