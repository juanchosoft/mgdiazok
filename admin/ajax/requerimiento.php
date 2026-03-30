<?php
header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../include/generic_classes.php';
require_once '../classes/Requerimiento.php';

$op = isset($_POST['op']) ? $_POST['op'] : '';

switch ($op) {
    case 'save':
        $result = Requerimiento::save($_POST, $_FILES);
        echo json_encode($result);
        break;

    case 'getAll':
        $result = Requerimiento::getAll($_POST);
        echo json_encode($result);
        break;

    case 'processEstado':
        $result = Requerimiento::processEstado($_POST);
        echo json_encode($result);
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