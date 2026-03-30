<?php
declare(strict_types=1);

ini_set('display_errors', '0');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) { ob_clean(); }

require_once __DIR__ . '/../include/generic_classes.php';

function respond(array $payload, int $code = 200): void {
  http_response_code($code);
  echo json_encode($payload, JSON_UNESCAPED_UNICODE);
  exit;
}

try {
  // =========================
  // 1) Leer lat/lng (JSON o POST)
  // =========================
  $lat = null;
  $lng = null;

  $contentType = $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';
  $contentType = strtolower(trim(explode(';', $contentType)[0]));

  if ($contentType === 'application/json') {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (is_array($data)) {
      $lat = isset($data['lat']) ? (float)$data['lat'] : null;
      $lng = isset($data['lng']) ? (float)$data['lng'] : null;
    }
  }

  if ($lat === null || $lng === null) {
    if (isset($_POST['lat'], $_POST['lng'])) {
      $lat = (float)$_POST['lat'];
      $lng = (float)$_POST['lng'];
    }
  }

  if ($lat === null || $lng === null || !is_finite($lat) || !is_finite($lng)) {
    respond(['ok' => false, 'msg' => 'Lat/Lng inválidos.'], 400);
  }

  // =========================
  // 2) Conexión
  // =========================
  $db  = new DbConection();
  $pdo = $db->openConect();

  // Forzar modo excepción si no está
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  $tableL = $db->getTable('tbl_lideres');
  $tableS = $db->getTable('tbl_secretarias');

  // =========================
  // 3) Query con tolerancia
  // =========================
  $eps = 0.00002; // ~2m aprox

  // ⚠️ Si en tu tabla el FK no se llama tbl_secretarias_id, cámbialo aquí
  $fkSecretaria = 'tbl_secretarias_id';

  // Armar SQL
  $sql = "
    SELECT
      l.id,
      l.nombre,
      l.apellido,
      l.contratista,
      s.secretaria,
      l.puesto_votacion,
      l.mesa,
      l.departamento,
      l.municipio_puesto,
      l.direccion_puesto,
      l.lat, l.lng
    FROM {$tableL} l
    LEFT JOIN {$tableS} s ON s.id = l.{$fkSecretaria}
    WHERE l.lat BETWEEN :lat1 AND :lat2
      AND l.lng BETWEEN :lng1 AND :lng2
    ORDER BY l.apellido, l.nombre
  ";

  $stmt = $pdo->prepare($sql);
  $stmt->execute([
    ':lat1' => $lat - $eps,
    ':lat2' => $lat + $eps,
    ':lng1' => $lng - $eps,
    ':lng2' => $lng + $eps,
  ]);

  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

  $meta = [
    'lat'   => $lat,
    'lng'   => $lng,
    'total' => count($rows),
  ];

  if (!empty($rows)) {
    $first = $rows[0];
    $meta['puesto_votacion']  = $first['puesto_votacion'] ?? '';
    $meta['mesa']             = $first['mesa'] ?? '';
    $meta['departamento']     = $first['departamento'] ?? '';
    $meta['municipio_puesto'] = $first['municipio_puesto'] ?? '';
    $meta['direccion_puesto'] = $first['direccion_puesto'] ?? '';
  }

  respond([
    'ok'   => true,
    'meta' => $meta,
    'data' => $rows
  ]);

} catch (Throwable $e) {
  // ✅ devuelve el error real para que NO quede en HTTP 500 ciego
  if (class_exists('Util')) {
    Util::trace_log_error([], 'lideres_por_coordenadas.php', [
      'exception' => $e->getMessage(),
      'file' => $e->getFile(),
      'line' => $e->getLine(),
    ]);
  }

  respond([
    'ok'   => false,
    'msg'  => 'Error del servidor al consultar el punto.',
    'debug'=> $e->getMessage()
  ], 500);
}
