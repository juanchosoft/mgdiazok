<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) { ob_clean(); }

// Evita que warnings/notice rompan el JSON
ini_set('display_errors', '0');
error_reporting(E_ALL);

require_once __DIR__ . '/../admin/include/generic_classes.php';

try {
  // ✅ Permisos
  if (class_exists('SessionData')) {
    $view = SessionData::getPermission(1);
    if (!$view) {
      http_response_code(403);
      echo json_encode([
        'ok'  => false,
        'msg' => 'Sin permisos para ver este módulo.'
      ], JSON_UNESCAPED_UNICODE);
      exit;
    }
  }

  // ✅ Conexión
  if (!class_exists('DbConection')) {
    throw new Exception('No existe la clase DbConection. Revisa includes o _db.php.');
  }

  $db  = new DbConection();
  $pdo = $db->openConect();

  if (!$pdo || !($pdo instanceof PDO)) {
    throw new Exception('La conexión PDO no se pudo inicializar (openConect no devolvió PDO).');
  }

  // ✅ Consulta (COALESCE por si municipio_puesto viene NULL)
  $sql = "
    SELECT 
      mesa,
      puesto_votacion,
      municipio_puesto,
      direccion_puesto,
      nombre,
      apellido,
      contratista
    FROM tbl_lideres
    ORDER BY COALESCE(municipio_puesto,''), COALESCE(puesto_votacion,''), COALESCE(mesa,''), COALESCE(apellido,''), COALESCE(nombre,'')
  ";

  $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

  // ✅ Agrupar por Mesa + Puesto + Municipio
  $map = [];
  foreach ($rows as $r) {
    $mesa   = (string)($r['mesa'] ?? '');
    $puesto = (string)($r['puesto_votacion'] ?? '');
    $mun    = (string)($r['municipio_puesto'] ?? '');
    $key    = $mesa . '|' . $puesto . '|' . $mun;

    if (!isset($map[$key])) {
      $map[$key] = [
        'info' => [
          'mesa'      => $mesa,
          'puesto'    => $puesto,
          'municipio' => $mun,
          'direccion' => (string)($r['direccion_puesto'] ?? '')
        ],
        'personas' => []
      ];
    }

    $nombreCompleto = trim(((string)($r['nombre'] ?? '')) . ' ' . ((string)($r['apellido'] ?? '')));
    $contratista    = (string)($r['contratista'] ?? '');

    // Evitar meter filas vacías
    if ($nombreCompleto === '' && $contratista === '') {
      continue;
    }

    // ✅ Evitar duplicados dentro de la misma mesa (por si la tabla trae repetidos)
    $dupeKey = mb_strtolower($nombreCompleto . '|' . $contratista, 'UTF-8');
    if (!isset($map[$key]['_dupes'])) $map[$key]['_dupes'] = [];

    if (!isset($map[$key]['_dupes'][$dupeKey])) {
      $map[$key]['personas'][] = [
        'nombre' => $nombreCompleto,
        'contratista' => $contratista
      ];
      $map[$key]['_dupes'][$dupeKey] = true;
    }
  }

  // quitar helper interno _dupes
  foreach ($map as &$g) {
    unset($g['_dupes']);
  }
  unset($g);

  echo json_encode([
    'ok'    => true,
    'data'  => array_values($map),
    'count' => count($rows) // ✅ útil para saber si trae filas
  ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode([
    'ok'    => false,
    'msg'   => 'Error al consultar el listado.',
    'debug' => $e->getMessage()
  ], JSON_UNESCAPED_UNICODE);
}
exit;
