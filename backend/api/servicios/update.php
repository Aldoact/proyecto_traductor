<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/request.php';
require_once __DIR__ . '/../../helpers/auth.php';
requireRole(['ADMIN_SISTEMA', 'ADMIN_SERVICIOS']);
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    jsonResponse(405, ['ok' => false, 'message' => 'Método no permitido']);
}
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    jsonResponse(400, ['ok' => false, 'message' => 'ID de servicio no válido']);
}
$data = readJson();
$nombre = trim((string)($data['nombre'] ?? ''));
$descripcion = trim((string)($data['descripcion'] ?? ''));
$precioRaw = $data['precio'] ?? null;
$duracionRaw = $data['duracion_minutos'] ?? null;
$activoRaw = $data['activo'] ?? 1;
$errors = [];
if ($nombre === '') $errors['nombre'] = 'El nombre es obligatorio';
if ($descripcion === '') $errors['descripcion'] = 'La descripción es obligatoria';
if (!is_numeric($precioRaw) || (float)$precioRaw < 0) $errors['precio'] = 'Precio no válido';
if (filter_var($duracionRaw, FILTER_VALIDATE_INT) === false || (int)$duracionRaw <= 0) $errors['duracion_minutos'] = 'Duración no válida';
$activo = in_array($activoRaw, [0, 1, '0', '1'], true) ? (int)$activoRaw : 1;
if (!empty($errors)) {
    jsonResponse(422, ['ok' => false, 'message' => 'Existen datos incorrectos', 'errors' => $errors]);
}
try {
    $pdo = getPDO();
    $stmt = $pdo->prepare('UPDATE servicios SET nombre = :nombre, descripcion = :descripcion, precio = :precio, duracion_minutos = :duracion_minutos, activo = :activo WHERE id = :id');
    $stmt->execute([':nombre' => $nombre, ':descripcion' => $descripcion, ':precio' => round((float)$precioRaw, 2), ':duracion_minutos' => (int)$duracionRaw, ':activo' => $activo, ':id' => $id]);
    $stmtResultado = $pdo->prepare('SELECT id, nombre, descripcion, precio, duracion_minutos, activo, created_at, updated_at FROM servicios WHERE id = :id LIMIT 1');
    $stmtResultado->execute([':id' => $id]);
    jsonResponse(200, ['ok' => true, 'message' => 'Servicio actualizado correctamente', 'data' => $stmtResultado->fetch()]);
} catch (PDOException $e) {
    jsonResponse(500, ['ok' => false, 'message' => 'Error interno al actualizar el servicio']);
}