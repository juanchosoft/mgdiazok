<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../classes/DbConection.php';

$response = [
    'valid' => false,
    'message' => 'Operación no válida',
    'response' => [],
    'debug' => []
];

try {
    $op = $_POST['op'] ?? '';

    if ($op !== 'getMunicipios') {
        throw new Exception('Operación no válida');
    }

    $departamento = trim($_POST['departamento'] ?? '');
    if ($departamento === '') {
        throw new Exception('Debe enviar el departamento');
    }

    $db  = new DbConection();
    $pdo = $db->openConect();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT 
                codigo_muncipio,
                municipio
            FROM tbl_ciudades_accion_unificada
            WHERE codigo_departamento = :codigo_departamento
            ORDER BY municipio ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':codigo_departamento' => $departamento
    ]);

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $response['valid'] = true;
    $response['message'] = 'Municipios cargados correctamente';
    $response['response'] = $data;
    $response['debug'] = [
        'departamento' => $departamento,
        'total' => count($data)
    ];

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode(['output' => $response], JSON_UNESCAPED_UNICODE);
exit;