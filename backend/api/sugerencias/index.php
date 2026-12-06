<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/auth.php';

requireRole(['ADMIN_SISTEMA', 'ADMIN_SERVICIOS']);

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(405, [
        'ok' => false,
        'message' => 'Metodo no permitido'
    ]);
}

try {
    $pdo = getPDO();

    $stmt = $pdo->query(
        'SELECT
            s.id,
            s.usuario_id,
            u.nombre AS usuario,
            u.email AS usuario_email,
            s.palabra_nahuatl,
            s.traduccion_espanol,
            s.descripcion,
            s.tipo,
            s.estado,
            s.created_at
         FROM sugerencias s
         LEFT JOIN usuarios u ON u.id = s.usuario_id
         ORDER BY s.id DESC'
    );

    jsonResponse(200, [
        'ok' => true,
        'data' => $stmt->fetchAll()
    ]);

} catch (Throwable $e) {
    error_log('Error al consultar sugerencias: ' . $e->getMessage());

    jsonResponse(500, [
        'ok' => false,
        'message' => 'No fue posible consultar las sugerencias'
    ]);
}