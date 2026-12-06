<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/auth.php';
require_once __DIR__ . '/../../helpers/request.php';

$user = requireRole(['ADMIN_SISTEMA', 'ADMIN_SERVICIOS']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(405, [
        'ok' => false,
        'message' => 'Metodo no permitido'
    ]);
}

$data = readJson();

$id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
$accion = strtoupper(trim($data['accion'] ?? ''));

if (!$id || $id < 1 || !in_array($accion, ['APROBAR', 'RECHAZAR'], true)) {
    jsonResponse(400, [
        'ok' => false,
        'message' => 'Datos de revision no validos'
    ]);
}

$pdo = getPDO();

try {
    $pdo->beginTransaction();

    $consulta = $pdo->prepare(
        'SELECT id, palabra_nahuatl, traduccion_espanol, descripcion, estado
         FROM sugerencias
         WHERE id = :id
         FOR UPDATE'
    );
    $consulta->execute([':id' => $id]);
    $sugerencia = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$sugerencia) {
        $pdo->rollBack();
        jsonResponse(404, [
            'ok' => false,
            'message' => 'La sugerencia no existe'
        ]);
    }

    if ($sugerencia['estado'] !== 'PENDIENTE') {
        $pdo->rollBack();
        jsonResponse(409, [
            'ok' => false,
            'message' => 'Esta sugerencia ya fue revisada'
        ]);
    }

    if ($accion === 'APROBAR') {
        $nahuatl = trim($sugerencia['palabra_nahuatl'] ?? '');
        $espanol = trim($sugerencia['traduccion_espanol'] ?? '');

        if ($nahuatl === '' || $espanol === '') {
            $pdo->rollBack();
            jsonResponse(400, [
                'ok' => false,
                'message' => 'No se puede aprobar una sugerencia sin palabra y traduccion'
            ]);
        }

        $duplicado = $pdo->prepare(
            'SELECT id
             FROM diccionario
             WHERE BINARY LOWER(TRIM(palabra_nahuatl)) = BINARY LOWER(TRIM(:palabra))
               AND BINARY LOWER(TRIM(traduccion_espanol)) = BINARY LOWER(TRIM(:traduccion))
             LIMIT 1'
        );

        $duplicado->execute([
            ':palabra' => $nahuatl,
            ':traduccion' => $espanol
        ]);

        if (!$duplicado->fetch(PDO::FETCH_ASSOC)) {
            $insertar = $pdo->prepare(
                'INSERT INTO diccionario
                 (palabra_nahuatl, traduccion_espanol, descripcion, creado_por)
                 VALUES (:nahuatl, :espanol, :descripcion, :usuario)'
            );

            $insertar->execute([
                ':nahuatl' => $nahuatl,
                ':espanol' => $espanol,
                ':descripcion' => trim($sugerencia['descripcion'] ?? '') ?: null,
                ':usuario' => $user['id']
            ]);
        }

        $nuevoEstado = 'APROBADA';
    } else {
        $nuevoEstado = 'RECHAZADA';
    }

    $actualizar = $pdo->prepare(
        'UPDATE sugerencias
         SET estado = :estado
         WHERE id = :id AND estado = "PENDIENTE"'
    );

    $actualizar->execute([
        ':estado' => $nuevoEstado,
        ':id' => $id
    ]);

    if ($actualizar->rowCount() !== 1) {
        $pdo->rollBack();
        jsonResponse(409, [
            'ok' => false,
            'message' => 'No fue posible actualizar la sugerencia'
        ]);
    }

    $pdo->commit();

    jsonResponse(200, [
        'ok' => true,
        'message' => $accion === 'APROBAR'
            ? 'Sugerencia aprobada correctamente'
            : 'Sugerencia rechazada correctamente',
        'estado' => $nuevoEstado
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Error al revisar sugerencia: ' . $e->getMessage());

    jsonResponse(500, [
        'ok' => false,
        'message' => 'Ocurrio un error al revisar la sugerencia'
    ]);
}