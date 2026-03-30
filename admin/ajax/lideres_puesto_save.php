<?php
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../include/generic_classes.php';

try {
    // 1) Leer JSON
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);

    if (!is_array($data)) {
        echo json_encode(['ok' => false, 'msg' => 'JSON inválido.']);
        exit;
    }

    // 2) Capturar campos
    $id               = isset($data['id']) ? (int)$data['id'] : 0;

    $nuip             = trim((string)($data['nuip'] ?? ''));
    $departamento     = trim((string)($data['departamento'] ?? ''));
    $municipio_puesto = trim((string)($data['municipio_puesto'] ?? ''));
    $puesto_votacion  = trim((string)($data['puesto_votacion'] ?? ''));
    $direccion_puesto = trim((string)($data['direccion_puesto'] ?? ''));
    $mesa             = trim((string)($data['mesa'] ?? ''));

    // ✅ NUEVO: lat/lng
    $lat = isset($data['lat']) ? (float)$data['lat'] : null;
    $lng = isset($data['lng']) ? (float)$data['lng'] : null;

    // 3) Validaciones
    if ($id <= 0) {
        echo json_encode(['ok' => false, 'msg' => 'ID inválido.']);
        exit;
    }

    if ($nuip === '' || $departamento === '' || $municipio_puesto === '' || $puesto_votacion === '' || $direccion_puesto === '' || $mesa === '') {
        echo json_encode(['ok' => false, 'msg' => 'Faltan campos obligatorios.']);
        exit;
    }

    // Lat/Lng obligatorios (según tu requerimiento)
    if ($lat === null || $lng === null || !is_finite($lat) || !is_finite($lng)) {
        echo json_encode(['ok' => false, 'msg' => 'Faltan coordenadas (lat/lng) o son inválidas.']);
        exit;
    }

    // Validación rango coordenadas
    if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
        echo json_encode(['ok' => false, 'msg' => 'Coordenadas fuera de rango (lat/lng).']);
        exit;
    }

    // 4) Guardar en BD
    $db  = new DbConection();
    $pdo = $db->openConect();

    // IMPORTANTE: tu DbConection no selecciona DB con USE, así que usamos getTable
    $table = $db->getTable('tbl_lideres');

    // Ajusta nombres de columnas si en tu tabla son diferentes
    $sql = "
        UPDATE {$table}
        SET
            nuip = :nuip,
            departamento = :departamento,
            municipio_puesto = :municipio_puesto,
            puesto_votacion = :puesto_votacion,
            direccion_puesto = :direccion_puesto,
            mesa = :mesa,
            lat = :lat,
            lng = :lng
        WHERE id = :id
        LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);
    $ok = $stmt->execute([
        ':nuip' => $nuip,
        ':departamento' => $departamento,
        ':municipio_puesto' => $municipio_puesto,
        ':puesto_votacion' => $puesto_votacion,
        ':direccion_puesto' => $direccion_puesto,
        ':mesa' => $mesa,
        ':lat' => $lat,
        ':lng' => $lng,
        ':id' => $id
    ]);

    if (!$ok) {
        // Log interno
        Util::trace_log_error($data, 'lideres_puesto_save UPDATE', $stmt->errorInfo());
        echo json_encode(['ok' => false, 'msg' => 'No se pudo guardar (SQL).']);
        exit;
    }

    // Si no afectó filas, puede ser id inexistente o mismos datos
    if ($stmt->rowCount() === 0) {
        echo json_encode(['ok' => true, 'msg' => 'Guardado (sin cambios) o ID no encontró cambios.']);
        exit;
    }

    echo json_encode(['ok' => true, 'msg' => '✅ Guardado correctamente (incluye coordenadas).']);
    exit;

} catch (Throwable $e) {
    // Log interno
    if (class_exists('Util')) {
        Util::trace_log_error([], 'lideres_puesto_save EXCEPTION', ['exception' => $e->getMessage()]);
    }
    echo json_encode(['ok' => false, 'msg' => 'Error del servidor.']);
    exit;
}
