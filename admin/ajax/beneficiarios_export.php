<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../include/generic_classes.php';
require_once __DIR__ . '/../classes/DbConection.php';

$view = SessionData::getPermission(73);
if (!$view) {
    http_response_code(403);
    exit('Acceso denegado.');
}

$entrega_id = isset($_GET['entrega_id']) ? (int)$_GET['entrega_id'] : 0;

try {
    $db  = new DbConection();
    $pdo = $db->openConect();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $where  = $entrega_id > 0 ? 'WHERE b.tbl_entrega_id = :entrega_id' : '';
    $params = $entrega_id > 0 ? [':entrega_id' => $entrega_id] : [];

    $sql = "SELECT
                b.id,
                b.tbl_entrega_id,
                b.tbl_requerimiento_id,
                s.secretaria AS secretaria_entrega,
                b.cc,
                b.tipo_documento,
                b.nombre,
                b.celular,
                b.fecha_nacimiento,
                b.fecha_recibido,
                sec2.secretaria AS secretaria_beneficiario,
                b.programa,
                b.tipo_beneficio,
                b.correo,
                b.municipio,
                d.departamento,
                c.municipio AS municipio_entrega,
                b.dtcreate
            FROM tbl_beneficiarios_requerimiento b
            LEFT JOIN tbl_secretarias s
                ON b.tbl_secretaria_id = s.id
            LEFT JOIN tbl_secretarias sec2
                ON b.secretaria_beneficiario_id = sec2.id
            LEFT JOIN tbl_departamentos d
                ON b.tbl_departamento_id = d.codigo_departamento
            LEFT JOIN tbl_ciudades_accion_unificada c
                ON b.tbl_municipio_id = c.codigo_muncipio
            $where
            ORDER BY b.id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    http_response_code(500);
    exit('Error al consultar los beneficiarios: ' . $e->getMessage());
}

header('Content-Type: text/csv; charset=utf-8');
$sufijo = $entrega_id > 0 ? 'entrega_' . $entrega_id : 'todos';
header('Content-Disposition: attachment; filename=beneficiarios_' . $sufijo . '_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

fputcsv($output, [
    'ID',
    '# Entrega',
    '# Requerimiento',
    'Secretaría entrega',
    'CC',
    'Tipo documento',
    'Nombre',
    'Celular',
    'Fecha nacimiento',
    'Fecha recibido',
    'Secretaría beneficiario',
    'Programa',
    'Tipo beneficio',
    'Correo',
    'Municipio beneficiario',
    'Departamento entrega',
    'Municipio entrega',
    'Fecha registro'
], ';');

foreach ($rows as $row) {
    fputcsv($output, [
        $row['id'],
        $row['tbl_entrega_id'],
        $row['tbl_requerimiento_id'],
        $row['secretaria_entrega']      ?? '',
        $row['cc'],
        $row['tipo_documento']          ?? '',
        $row['nombre'],
        $row['celular']                 ?? '',
        $row['fecha_nacimiento']        ?? '',
        $row['fecha_recibido']          ?? '',
        $row['secretaria_beneficiario'] ?? '',
        $row['programa']                ?? '',
        $row['tipo_beneficio']          ?? '',
        $row['correo']                  ?? '',
        $row['municipio']               ?? '',
        $row['departamento']            ?? '',
        $row['municipio_entrega']       ?? '',
        $row['dtcreate']                ?? '',
    ], ';');
}

fclose($output);
exit;
