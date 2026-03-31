<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../classes/Requerimiento.php';

try {
    $op = $_POST['op'] ?? '';

    switch ($op) {
        case 'save':
            $result = Requerimiento::save($_POST, $_FILES);
            echo json_encode($result, JSON_UNESCAPED_UNICODE);
            break;

        case 'getAll':
            $result = Requerimiento::getAll($_POST);
            echo json_encode($result, JSON_UNESCAPED_UNICODE);
            break;

        case 'processEstado':
            $result = Requerimiento::processEstado($_POST);
            echo json_encode($result, JSON_UNESCAPED_UNICODE);
            break;

        default:
            echo json_encode([
                'output' => [
                    'valid' => false,
                    'message' => 'Operación no válida.',
                    'response' => null
                ]
            ], JSON_UNESCAPED_UNICODE);
            break;
    }
} catch (Exception $e) {
    echo json_encode([
        'output' => [
            'valid' => false,
            'message' => $e->getMessage(),
            'response' => null
        ]
    ], JSON_UNESCAPED_UNICODE);
}
exit;