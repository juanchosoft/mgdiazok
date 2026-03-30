<?php
declare(strict_types=1);

ini_set('display_errors', '0');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) { ob_clean(); }

require_once __DIR__ . '/../include/generic_classes.php';

try {
    $db  = new DbConection();
    $pdo = $db->openConect();

    $tableL = $db->getTable('tbl_lideres');
    $tableS = $db->getTable('tbl_secretarias');

    // ✅ Trae SOLO los que tengan coordenadas válidas + info del punto
    $sql = "
        SELECT
            l.id,
            l.nombre,
            l.apellido,
            l.contratista,

            l.puesto_votacion,
            l.mesa,
            l.departamento,
            l.municipio_puesto,
            l.direccion_puesto,

            l.lat,
            l.lng,

            s.secretaria
        FROM {$tableL} l
        LEFT JOIN {$tableS} s
            ON s.id = l.tbl_secretarias_id
        WHERE l.lat IS NOT NULL AND l.lng IS NOT NULL
          AND TRIM(l.lat) <> '' AND TRIM(l.lng) <> ''
          AND l.lat <> '0' AND l.lng <> '0'
        ORDER BY l.id DESC
        LIMIT 5000
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$rows || count($rows) === 0) {
        echo json_encode(Util::error_no_result());
        exit;
    }

    echo json_encode([
        'output' => [
            'valid'    => true,
            'response' => $rows
        ]
    ]);
    exit;

} catch (Throwable $e) {
    if (class_exists('Util')) {
        Util::trace_log_error([], 'lideres_geo.php', ['exception' => $e->getMessage()]);
    }
    echo json_encode(Util::error_general('Error obteniendo coordenadas'));
    exit;
}
