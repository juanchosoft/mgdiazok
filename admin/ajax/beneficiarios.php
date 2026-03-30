<?php
header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../include/generic_classes.php';
require_once '../classes/Beneficiarios.php';

$op = isset($_POST['op']) ? $_POST['op'] : '';

switch ($op) {
    case 'getEntregas':
        echo json_encode(Beneficiarios::getEntregas());
        break;

    case 'saveRows':
        $rowsJson = isset($_POST['rows_json']) ? $_POST['rows_json'] : '[]';
        $rows = json_decode($rowsJson, true);
        echo json_encode(Beneficiarios::saveRows($_POST, $rows));
        break;

    case 'getAllByEntrega':
        echo json_encode(Beneficiarios::getAllByEntrega($_POST));
        break;

    default:
        echo json_encode([
            'output' => [
                'valid' => false,
                'message' => 'Operación no válida',
                'response' => []
            ]
        ]);
        break;
}