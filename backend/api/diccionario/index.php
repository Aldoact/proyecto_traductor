<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/auth.php';

$user = requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(405, [
        'ok' => false,
        'message' => 'Método no permitido'
    ]);
}

try {
    $pdo = getPDO();

    $sql = 'SELECT id, palabra_nahuatl, traduccion_espanol,
                   descripcion, activo, created_at, updated_at
            FROM diccionario';

    if ($user['rol'] === 'CLIENTE') {
        $sql .= ' WHERE activo = 1';
    }

    $sql .= ' ORDER BY palabra_nahuatl ASC';

    $stmt = $pdo->query($sql);
    $palabras = $stmt->fetchAll();

    jsonResponse(200, [
        'ok' => true,
        'data' => $palabras
    ]);

} catch (PDOException $e) {
    jsonResponse(500, [
        'ok' => false,
        'message' => 'Error al consultar el diccionario'
    ]);
}