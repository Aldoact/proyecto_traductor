<?php
ob_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/auth.php';
require_once __DIR__ . '/../../helpers/request.php';

$user = requireRole(['CLIENTE']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(405, [
        'ok' => false,
        'message' => 'Método no permitido'
    ]);
}

$data = readJson();

$nahuatl = trim($data['palabra_nahuatl'] ?? '');
$espanol = trim($data['traduccion_espanol'] ?? '');
$descripcion = trim($data['descripcion'] ?? '');
$tipo = strtoupper(trim($data['tipo'] ?? 'NUEVA_PALABRA'));

$tiposValidos = [
    'NUEVA_PALABRA',
    'CORRECCION_TRADUCCION',
    'CORRECCION_ESCRITURA',
    'OTRA'
];

if ($nahuatl === '' || $descripcion === '') {
    jsonResponse(400, [
        'ok' => false,
        'message' => 'La palabra y la descripción son obligatorias'
    ]);
}

if (!in_array($tipo, $tiposValidos, true)) {
    jsonResponse(400, [
        'ok' => false,
        'message' => 'Tipo de sugerencia no válido'
    ]);
}

if (mb_strlen($nahuatl) > 150 || mb_strlen($espanol) > 255) {
    jsonResponse(400, [
        'ok' => false,
        'message' => 'La palabra o traducción excede el límite permitido'
    ]);
}

try {
    $pdo = getPDO();

    $sql = 'INSERT INTO sugerencias
            (usuario_id, palabra_nahuatl, traduccion_espanol,
             descripcion, tipo, estado)
            VALUES
            (:usuario, :nahuatl, :espanol, :descripcion,
             :tipo, "PENDIENTE")';

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':usuario' => $user['id'],
        ':nahuatl' => $nahuatl,
        ':espanol' => $espanol !== '' ? $espanol : null,
        ':descripcion' => $descripcion,
        ':tipo' => $tipo
    ]);

    jsonResponse(201, [
        'ok' => true,
        'message' => 'Sugerencia enviada correctamente. Está pendiente de revisión.',
        'id' => $pdo->lastInsertId()
    ]);

} catch (PDOException $e) {
    error_log('Error sugerencias store: ' . $e->getMessage());

    jsonResponse(500, [
        'ok' => false,
        'message' => 'Error al guardar la sugerencia'
    ]);
}
