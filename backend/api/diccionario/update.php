<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/auth.php';
require_once __DIR__ . '/../../helpers/request.php';

$user = requireRole(['ADMIN_SISTEMA', 'ADMIN_SERVICIOS']);

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    jsonResponse(405, [
        'ok' => false,
        'message' => 'Método no permitido'
    ]);
}

$data = readJson();

$id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
$nahuatl = trim((string)($data['palabra_nahuatl'] ?? ''));
$espanol = trim((string)($data['traduccion_espanol'] ?? ''));
$descripcion = trim((string)($data['descripcion'] ?? ''));

if (!$id || $nahuatl === '' || $espanol === '') {
    jsonResponse(400, [
        'ok' => false,
        'message' => 'ID, palabra en náhuatl y traducción son obligatorios'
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

    // Comprobar que el registro exista.
    $stmt = $pdo->prepare(
        'SELECT id FROM diccionario WHERE id = :id LIMIT 1'
    );

    $stmt->execute([
        ':id' => $id
    ]);

    if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
        jsonResponse(404, [
            'ok' => false,
            'message' => 'Palabra no encontrada'
        ]);
    }

    // Evitar repetir la misma combinación en otro registro.
    $stmt = $pdo->prepare(
        'SELECT id
         FROM diccionario
         WHERE BINARY LOWER(TRIM(palabra_nahuatl)) = BINARY LOWER(TRIM(:palabra))
           AND BINARY LOWER(TRIM(traduccion_espanol)) = BINARY LOWER(TRIM(:traduccion))
           AND id <> :id
         LIMIT 1'
    );

    $stmt->execute([
        ':palabra' => $nahuatl,
        ':traduccion' => $espanol,
        ':id' => $id
    ]);

    if ($stmt->fetch(PDO::FETCH_ASSOC)) {
        jsonResponse(409, [
            'ok' => false,
            'message' => 'Esta palabra y traducción ya existen en otro registro'
        ]);
    }

    // Actualizar registro.
    $stmt = $pdo->prepare(
        'UPDATE diccionario
         SET palabra_nahuatl = :nahuatl,
             traduccion_espanol = :espanol,
             descripcion = :descripcion
         WHERE id = :id'
    );

    $stmt->execute([
        ':nahuatl' => $nahuatl,
        ':espanol' => $espanol,
        ':descripcion' => $descripcion !== '' ? $descripcion : null,
        ':id' => $id
    ]);

    jsonResponse(200, [
        'ok' => true,
        'message' => 'Palabra actualizada correctamente'
    ]);

} catch (PDOException $e) {
    error_log('Error diccionario update: ' . $e->getMessage());

    jsonResponse(500, [
        'ok' => false,
        'message' => 'Error al actualizar la palabra'
    ]);
}
