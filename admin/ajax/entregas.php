<?php
header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../include/generic_classes.php';
require_once '../classes/Entregas.php';

$op = isset($_POST['op']) ? $_POST['op'] : '';

switch ($op) {
    case 'getRequerimientosAprobados':
        echo json_encode(Entregas::getRequerimientosAprobados($_POST));
        break;

    case 'save':
        echo json_encode(Entregas::save($_POST, $_FILES));
        break;

    case 'getAll':
        echo json_encode(Entregas::getAll($_POST));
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