<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/request.php';
require_once __DIR__ . '/../../helpers/auth.php';
requireRole(['ADMIN_SISTEMA', 'ADMIN_SERVICIOS']);
if ($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
    jsonResponse(405, ['ok' => false, 'message' => 'Método no permitido']);
}
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    jsonResponse(400, ['ok' => false, 'message' => 'ID de servicio no válido']);
}
$data = readJson();
if (!array_key_exists('activo', $data) || !in_array($data['activo'], [0, 1, '0', '1'], true)) {
    jsonResponse(422, ['ok' => false, 'message' => 'Estado no válido']);
}
$activo = (int)$data['activo'];
try {
    $pdo = getPDO();
    $stmt = $pdo->prepare('UPDATE servicios SET activo = :activo WHERE id = :id');
    $stmt->execute([':activo' => $activo, ':id' => $id]);
    $stmtResultado = $pdo->prepare('SELECT id, nombre, descripcion, precio, duracion_minutos, activo, created_at, updated_at FROM servicios WHERE id = :id LIMIT 1');
    $stmtResultado->execute([':id' => $id]);
    jsonResponse(200, ['ok' => true, 'message' => 'Estado del servicio modificado', 'data' => $stmtResultado->fetch()]);
} catch (PDOException $e) {
    jsonResponse(500, ['ok' => false, 'message' => 'Error interno']);
}