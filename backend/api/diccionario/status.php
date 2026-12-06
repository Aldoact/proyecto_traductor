<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/auth.php';
require_once __DIR__ . '/../../helpers/request.php';

$user = requireRole(['ADMIN_SISTEMA', 'ADMIN_SERVICIOS']);

if ($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
    jsonResponse(405, [
        'ok' => false,
        'message' => 'Método no permitido'
    ]);
}

$data = readJson();

$id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
$activo = filter_var($data['activo'] ?? null, FILTER_VALIDATE_INT);

if (!$id || !in_array($activo, [0, 1], true)) {
    jsonResponse(400, [
        'ok' => false,
        'message' => 'ID y estado válido son obligatorios'
    ]);
}

try {
    $pdo = getPDO();

    $stmt = $pdo->prepare(
        'UPDATE diccionario
         SET activo = :activo
         WHERE id = :id'
    );

    $stmt->execute([
        ':activo' => $activo,
        ':id' => $id
    ]);

    if ($stmt->rowCount() === 0) {
        $check = $pdo->prepare('SELECT id, activo FROM diccionario WHERE id = :id');
        $check->execute([':id' => $id]);
        $existente = $check->fetch();

        if (!$existente) {
            jsonResponse(404, [
                'ok' => false,
                'message' => 'Palabra no encontrada'
            ]);
        }
    }

    jsonResponse(200, [
        'ok' => true,
        'message' => $activo === 1
            ? 'Palabra activada correctamente'
            : 'Palabra desactivada correctamente'
    ]);

} catch (PDOException $e) {
    jsonResponse(500, [
        'ok' => false,
        'message' => 'Error al cambiar el estado de la palabra'
    ]);
}