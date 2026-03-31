<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../classes/DbConection.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('America/Bogota');

function jsonResponse($valid, $message, $response = null)
{
    echo json_encode([
        'output' => [
            'valid' => $valid,
            'message' => $message,
            'response' => $response
        ]
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function getSessionUserId()
{
    if (isset($_SESSION['session_user']['id'])) {
        return (int) $_SESSION['session_user']['id'];
    }

    if (isset($_SESSION['id'])) {
        return (int) $_SESSION['id'];
    }

    if (isset($_SESSION['tbl_usuario_id'])) {
        return (int) $_SESSION['tbl_usuario_id'];
    }

    return 0;
}

try {
    $op = $_POST['op'] ?? '';

    $db  = new DbConection();
    $pdo = $db->openConect();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($op === 'getRequerimientosAprobados') {

        $sql = "SELECT
                    r.id,
                    r.tbl_secretaria_id,
                    s.secretaria,
                    r.tbl_departamento_id,
                    d.departamento,
                    GROUP_CONCAT(DISTINCT c.municipio ORDER BY c.municipio SEPARATOR ', ') AS municipios,
                    GROUP_CONCAT(DISTINCT rm.tbl_municipio_id ORDER BY rm.tbl_municipio_id SEPARATOR ',') AS municipios_ids,
                    r.requerimiento,
                    r.documento_ruta,
                    r.fecha_proceso
                FROM tbl_requerimiento r
                LEFT JOIN tbl_secretarias s
                    ON s.id = r.tbl_secretaria_id
                LEFT JOIN tbl_departamentos d
                    ON d.codigo_departamento = r.tbl_departamento_id
                LEFT JOIN tbl_requerimiento_municipio rm
                    ON rm.tbl_requerimiento_id = r.id
                LEFT JOIN tbl_ciudades_accion_unificada c
                    ON c.codigo_muncipio = rm.tbl_municipio_id
                WHERE r.estado = 1
                  AND r.estado_proceso = 2
                GROUP BY
                    r.id,
                    r.tbl_secretaria_id,
                    s.secretaria,
                    r.tbl_departamento_id,
                    d.departamento,
                    r.requerimiento,
                    r.documento_ruta,
                    r.fecha_proceso
                ORDER BY r.fecha_proceso DESC, r.id DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        jsonResponse(true, 'Consulta realizada correctamente.', $rows);
    }

    if ($op === 'save') {
        $tbl_requerimiento_id = (int)($_POST['tbl_requerimiento_id'] ?? 0);
        $tbl_secretaria_id    = (int)($_POST['tbl_secretaria_id'] ?? 0);
        $tbl_departamento_id  = trim($_POST['tbl_departamento_id'] ?? '');
        $tbl_municipio_id     = trim($_POST['tbl_municipio_id'] ?? '');
        $requerimiento        = trim($_POST['requerimiento'] ?? '');
        $documento_ruta       = trim($_POST['documento_ruta'] ?? '');
        $entrega_detallada    = trim($_POST['entrega_detallada'] ?? '');
        $tbl_usuario_id       = getSessionUserId();

        if ($tbl_requerimiento_id <= 0) {
            jsonResponse(false, 'El requerimiento no es válido.');
        }

        if ($tbl_secretaria_id <= 0) {
            jsonResponse(false, 'La secretaría no es válida.');
        }

        if ($tbl_departamento_id === '') {
            jsonResponse(false, 'El departamento no es válido.');
        }

        if ($entrega_detallada === '') {
            jsonResponse(false, 'La entrega detallada es obligatoria.');
        }

        if ($tbl_usuario_id <= 0) {
            jsonResponse(false, 'No se encontró el usuario de sesión.');
        }

        $pdo->beginTransaction();

        $sqlEntrega = "INSERT INTO tbl_entregas_requerimiento
                        (
                            tbl_requerimiento_id,
                            tbl_secretaria_id,
                            tbl_departamento_id,
                            tbl_municipio_id,
                            requerimiento,
                            documento_ruta,
                            entrega_detallada,
                            tbl_usuario_id,
                            dtcreate
                        )
                        VALUES
                        (
                            :tbl_requerimiento_id,
                            :tbl_secretaria_id,
                            :tbl_departamento_id,
                            :tbl_municipio_id,
                            :requerimiento,
                            :documento_ruta,
                            :entrega_detallada,
                            :tbl_usuario_id,
                            NOW()
                        )";

        $stmtEntrega = $pdo->prepare($sqlEntrega);
        $stmtEntrega->execute([
            ':tbl_requerimiento_id' => $tbl_requerimiento_id,
            ':tbl_secretaria_id'    => $tbl_secretaria_id,
            ':tbl_departamento_id'  => $tbl_departamento_id,
            ':tbl_municipio_id'     => $tbl_municipio_id !== '' ? $tbl_municipio_id : null,
            ':requerimiento'        => $requerimiento,
            ':documento_ruta'       => $documento_ruta !== '' ? $documento_ruta : null,
            ':entrega_detallada'    => $entrega_detallada,
            ':tbl_usuario_id'       => $tbl_usuario_id
        ]);

        $entregaId = (int)$pdo->lastInsertId();

        if (isset($_FILES['fotos']) && !empty($_FILES['fotos']['name'][0])) {
            $basePath = __DIR__ . '/../../uploads/entregas/';
            if (!is_dir($basePath)) {
                mkdir($basePath, 0777, true);
            }

            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

            foreach ($_FILES['fotos']['name'] as $index => $originalName) {
                if (empty($originalName)) {
                    continue;
                }

                $tmpName = $_FILES['fotos']['tmp_name'][$index];
                $error   = (int)$_FILES['fotos']['error'][$index];
                $size    = (int)$_FILES['fotos']['size'][$index];

                if ($error !== 0) {
                    continue;
                }

                $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                if (!in_array($extension, $allowedExtensions, true)) {
                    continue;
                }

                if ($size > 10 * 1024 * 1024) {
                    continue;
                }

                $safeName = 'entrega_' . $entregaId . '_' . uniqid() . '.' . $extension;
                $fullPath = $basePath . $safeName;

                if (move_uploaded_file($tmpName, $fullPath)) {
                    $sqlFoto = "INSERT INTO tbl_entregas_requerimiento_fotos
                                (
                                    tbl_entrega_id,
                                    foto_ruta,
                                    dtcreate
                                )
                                VALUES
                                (
                                    :tbl_entrega_id,
                                    :foto_ruta,
                                    NOW()
                                )";

                    $stmtFoto = $pdo->prepare($sqlFoto);
                    $stmtFoto->execute([
                        ':tbl_entrega_id' => $entregaId,
                        ':foto_ruta'      => 'uploads/entregas/' . $safeName
                    ]);
                }
            }
        }

        $pdo->commit();

        jsonResponse(true, 'Entrega guardada correctamente.', [
            'id' => $entregaId
        ]);
    }

    jsonResponse(false, 'Operación no válida.');
} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    jsonResponse(false, $e->getMessage());
}