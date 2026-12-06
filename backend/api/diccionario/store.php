<?php
ob_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/auth.php';
require_once __DIR__ . '/../../helpers/request.php';

$user = requireRole(['ADMIN_SISTEMA', 'ADMIN_SERVICIOS']);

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

if ($nahuatl === '' || $espanol === '') {
    jsonResponse(400, [
        'ok' => false,
        'message' => 'La palabra en náhuatl y su traducción son obligatorias'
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

    // Comprobar si ya existe la misma palabra con la misma traducción.
    $consulta = $pdo->prepare(
        'SELECT id
         FROM diccionario
         WHERE BINARY LOWER(TRIM(palabra_nahuatl)) = BINARY LOWER(TRIM(:palabra))
           AND BINARY LOWER(TRIM(traduccion_espanol)) = BINARY LOWER(TRIM(:traduccion))
         LIMIT 1'
    );

    $consulta->execute([
        ':palabra' => $nahuatl,
        ':traduccion' => $espanol
    ]);

    if ($consulta->fetch(PDO::FETCH_ASSOC)) {
        jsonResponse(409, [
            'ok' => false,
            'message' => 'Esta palabra y traducción ya existen en el diccionario'
        ]);
    }

    $insertar = $pdo->prepare(
        'INSERT INTO diccionario
        (palabra_nahuatl, traduccion_espanol, descripcion, creado_por)
        VALUES (:nahuatl, :espanol, :descripcion, :usuario)'
    );

    $insertar->execute([
        ':nahuatl' => $nahuatl,
        ':espanol' => $espanol,
        ':descripcion' => $descripcion !== '' ? $descripcion : null,
        ':usuario' => $user['id']
    ]);

    jsonResponse(201, [
        'ok' => true,
        'message' => 'Palabra agregada correctamente',
        'id' => $pdo->lastInsertId()
    ]);

} catch (PDOException $e) {
    error_log('Error diccionario store: ' . $e->getMessage());

    jsonResponse(500, [
        'ok' => false,
        'message' => 'Error al guardar la palabra'
    ]);
}
