<?php
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=plantilla_beneficiarios.csv');

$output = fopen('php://output', 'w');

fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

fputcsv($output, [
    'cc',
    'nombre',
    'celular',
    'fecha_nacimiento',
    'fecha_recibido',
    'secretaria',
    'tipo_documento',
    'programa',
    'tipo_beneficio',
    'correo',
    'municipio'
], ';');

fputcsv($output, [
    '',
    '',
    '',
    'YYYY-MM-DD',
    'YYYY-MM-DD',
    'ID o nombre de secretaria',
    'CC, CE o TI',
    '',
    '',
    '',
    'Nombre exacto del municipio'
], ';');

fclose($output);
exit;