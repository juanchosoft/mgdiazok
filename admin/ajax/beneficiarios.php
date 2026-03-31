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

function normalizeText($value)
{
    return trim((string)$value);
}

function normalizeDate($value)
{
    $value = trim((string)$value);

    if ($value === '') {
        return null;
    }

    $formats = ['Y-m-d', 'd/m/Y', 'm/d/Y', 'd-m-Y', 'm-d-Y'];

    foreach ($formats as $format) {
        $dt = DateTime::createFromFormat($format, $value);
        if ($dt && $dt->format($format) === $value) {
            return $dt->format('Y-m-d');
        }
    }

    $timestamp = strtotime($value);
    if ($timestamp !== false) {
        return date('Y-m-d', $timestamp);
    }

    return null;
}

try {
    $op = $_POST['op'] ?? '';

    $db  = new DbConection();
    $pdo = $db->openConect();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($op === 'getAllSimple') {
        $sql = "SELECT
                    id,
                    nombre,
                    tipo_documento,
                    cc,
                    secretaria_entrega AS secretaria,
                    municipio_entrega AS municipio,
                    programa
                FROM tbl_beneficiarios_entrega
                ORDER BY id DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        jsonResponse(true, 'Consulta realizada correctamente.', $rows);
    }

    if ($op !== 'saveRows') {
        jsonResponse(false, 'Operación no válida.');
    }

    $tbl_entrega_id       = (int)($_POST['tbl_entrega_id'] ?? 0);
    $tbl_requerimiento_id = (int)($_POST['tbl_requerimiento_id'] ?? 0);
    $tbl_secretaria_id    = (int)($_POST['tbl_secretaria_id'] ?? 0);
    $tbl_departamento_id  = trim($_POST['tbl_departamento_id'] ?? '');
    $tbl_municipio_id     = trim($_POST['tbl_municipio_id'] ?? '');
    $rowsJson             = $_POST['rows_json'] ?? '';
    $tbl_usuario_id       = getSessionUserId();

    if ($tbl_entrega_id <= 0) {
        jsonResponse(false, 'La entrega no es válida.');
    }

    if ($tbl_requerimiento_id <= 0) {
        jsonResponse(false, 'El requerimiento no es válido.');
    }

    if ($tbl_secretaria_id <= 0) {
        jsonResponse(false, 'La secretaría no es válida.');
    }

    if ($tbl_departamento_id === '') {
        jsonResponse(false, 'El departamento no es válido.');
    }

    if ($rowsJson === '') {
        jsonResponse(false, 'No se recibió información de beneficiarios.');
    }

    if ($tbl_usuario_id <= 0) {
        jsonResponse(false, 'No se encontró el usuario de sesión.');
    }

    $rows = json_decode($rowsJson, true);

    if (!is_array($rows) || empty($rows)) {
        jsonResponse(false, 'El archivo no contiene filas válidas.');
    }

    $pdo->beginTransaction();

    $insertados = 0;
    $omitidos   = [];

    $sqlInsert = "INSERT INTO tbl_beneficiarios_entrega
                    (
                        tbl_entrega_id,
                        tbl_requerimiento_id,
                        tbl_secretaria_id,
                        tbl_departamento_id,
                        tbl_municipio_id,
                        secretaria_entrega,
                        departamento_entrega,
                        municipio_entrega,
                        cc,
                        tipo_documento,
                        nombre,
                        celular,
                        fecha_nacimiento,
                        fecha_recibido,
                        correo,
                        programa,
                        tipo_beneficiario,
                        secretaria_beneficiario,
                        municipio_beneficiario,
                        departamento_beneficiario,
                        tbl_usuario_id,
                        dtcreate
                    )
                  VALUES
                    (
                        :tbl_entrega_id,
                        :tbl_requerimiento_id,
                        :tbl_secretaria_id,
                        :tbl_departamento_id,
                        :tbl_municipio_id,
                        :secretaria_entrega,
                        :departamento_entrega,
                        :municipio_entrega,
                        :cc,
                        :tipo_documento,
                        :nombre,
                        :celular,
                        :fecha_nacimiento,
                        :fecha_recibido,
                        :correo,
                        :programa,
                        :tipo_beneficiario,
                        :secretaria_beneficiario,
                        :municipio_beneficiario,
                        :departamento_beneficiario,
                        :tbl_usuario_id,
                        NOW()
                    )";

    $stmtInsert = $pdo->prepare($sqlInsert);

    foreach ($rows as $index => $row) {
        $fila = $index + 2;

        $cc                = normalizeText($row['cc'] ?? '');
        $nombre            = normalizeText($row['nombre'] ?? '');
        $celular           = normalizeText($row['celular'] ?? '');
        $tipoDocumento     = normalizeText($row['tipo_documento'] ?? $row['tipo documento'] ?? '');
        $fechaNacimiento   = normalizeDate($row['fecha_nacimiento'] ?? $row['fecha nacim'] ?? '');
        $fechaRecibido     = normalizeDate($row['fecha_recibido'] ?? $row['fecha recibid'] ?? '');
        $correo            = normalizeText($row['correo'] ?? '');
        $programa          = normalizeText($row['programa'] ?? '');
        $tipoBeneficiario  = normalizeText($row['tipo_beneficiario'] ?? $row['tipo benefic'] ?? '');
        $secBeneficiario   = normalizeText($row['secretaria_beneficiario'] ?? $row['secretaría beneficiario'] ?? '');
        $munBeneficiario   = normalizeText($row['municipio_beneficiario'] ?? $row['municipio beneficiario'] ?? $row['municipio benef'] ?? '');
        $depBeneficiario   = normalizeText($row['departamento_beneficiario'] ?? $row['departamento'] ?? '');

        $secretariaEntrega = normalizeText(
            $row['secretaria_entrega']
            ?? $row['secretaria']
            ?? $row['secretaría entrega']
            ?? ''
        );

        $departamentoEntrega = normalizeText(
            $row['departamento_entrega']
            ?? $row['departamento entrega']
            ?? ''
        );

        $municipioEntrega = normalizeText(
            $row['municipio_entrega']
            ?? $row['municipio entrega']
            ?? ''
        );

        if ($cc === '') {
            $omitidos[] = [
                'fila' => $fila,
                'cc' => '',
                'nombre' => $nombre,
                'motivo' => 'No tiene cédula.'
            ];
            continue;
        }

        if ($nombre === '') {
            $omitidos[] = [
                'fila' => $fila,
                'cc' => $cc,
                'nombre' => '',
                'motivo' => 'No tiene nombre.'
            ];
            continue;
        }

        if ($celular === '') {
            $omitidos[] = [
                'fila' => $fila,
                'cc' => $cc,
                'nombre' => $nombre,
                'motivo' => 'No tiene celular.'
            ];
            continue;
        }

        if ($secretariaEntrega === '') {
            $secretariaEntrega = 'N/D';
        }

        if ($departamentoEntrega === '') {
            $departamentoEntrega = 'N/D';
        }

        if ($municipioEntrega === '') {
            $municipioEntrega = 'N/D';
        }

        $sqlExiste = "SELECT id
                      FROM tbl_beneficiarios_entrega
                      WHERE tbl_entrega_id = :tbl_entrega_id
                        AND cc = :cc
                      LIMIT 1";

        $stmtExiste = $pdo->prepare($sqlExiste);
        $stmtExiste->execute([
            ':tbl_entrega_id' => $tbl_entrega_id,
            ':cc'             => $cc
        ]);

        if ($stmtExiste->fetch(PDO::FETCH_ASSOC)) {
            $omitidos[] = [
                'fila' => $fila,
                'cc' => $cc,
                'nombre' => $nombre,
                'motivo' => 'La cédula ya está registrada en esta entrega.'
            ];
            continue;
        }

        $stmtInsert->execute([
            ':tbl_entrega_id'            => $tbl_entrega_id,
            ':tbl_requerimiento_id'      => $tbl_requerimiento_id,
            ':tbl_secretaria_id'         => $tbl_secretaria_id,
            ':tbl_departamento_id'       => $tbl_departamento_id,
            ':tbl_municipio_id'          => $tbl_municipio_id !== '' ? $tbl_municipio_id : null,
            ':secretaria_entrega'        => $secretariaEntrega,
            ':departamento_entrega'      => $departamentoEntrega,
            ':municipio_entrega'         => $municipioEntrega,
            ':cc'                        => $cc,
            ':tipo_documento'            => $tipoDocumento !== '' ? $tipoDocumento : null,
            ':nombre'                    => $nombre,
            ':celular'                   => $celular,
            ':fecha_nacimiento'          => $fechaNacimiento,
            ':fecha_recibido'            => $fechaRecibido,
            ':correo'                    => $correo !== '' ? $correo : null,
            ':programa'                  => $programa !== '' ? $programa : null,
            ':tipo_beneficiario'         => $tipoBeneficiario !== '' ? $tipoBeneficiario : null,
            ':secretaria_beneficiario'   => $secBeneficiario !== '' ? $secBeneficiario : null,
            ':municipio_beneficiario'    => $munBeneficiario !== '' ? $munBeneficiario : null,
            ':departamento_beneficiario' => $depBeneficiario !== '' ? $depBeneficiario : null,
            ':tbl_usuario_id'            => $tbl_usuario_id
        ]);

        $insertados++;
    }

    $pdo->commit();

    jsonResponse(true, 'Beneficiarios procesados correctamente.', [
        'insertados' => $insertados,
        'omitidos'   => $omitidos
    ]);

} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    jsonResponse(false, $e->getMessage());
}