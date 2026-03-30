<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) { ob_clean(); }

require_once __DIR__ . '/_db.php';

try {
  $secretaria = isset($_POST['secretaria']) ? (int)$_POST['secretaria'] : 0;
  $departamento = isset($_POST['departamento']) ? (int)$_POST['departamento'] : 0;
  $oficina = isset($_POST['oficina']) ? (int)$_POST['oficina'] : 0;
  $tipoGob = isset($_POST['tipo_gob']) ? (int)$_POST['tipo_gob'] : 0;
  $itemGob = isset($_POST['item_gob']) ? (int)$_POST['item_gob'] : 0;
  $tipoRelacion = isset($_POST['tipo_relacion']) ? trim($_POST['tipo_relacion']) : '';

/*   if ($secretaria <= 0) {
    echo json_encode(['ok' => true, 'data' => []], JSON_UNESCAPED_UNICODE);
    exit;
  } */

  $db  = new DbConection();
  $pdo = $db->openConect();

  // ✅ contratista sale de tbl_lideres, filtrando por secretaría, departamento, oficina y tipo de entidad
  $where = ["l.contratista IS NOT NULL", "l.contratista <> ''"];

  if ($departamento > 0) {
    $where[] = "l.tbl_departamento_id = :dep";
  }

  if ($secretaria > 0) {
    $where[] = "l.tbl_secretarias_id = :sec";
  }

  if ($oficina > 0) {
    $where[] = "l.tbl_oficina_secretaria_id = :ofi";
  }

  // Mapeo de tabla a columna en tbl_lideres
  $columnaMap = [
    'tbl_secretarias' => 'tbl_secretarias_id',
    'tbl_desentralizados' => 'tbl_desentralizados',
    'tbl_hospitales' => 'tbl_hospitales',
    'tbl_lideres_amigos' => 'tbl_lideres_amigos',
    'tbl_empesas' => 'tbl_empresas_amigas',
    'tbl_empresas_amigas' => 'tbl_empresas_amigas',
    'tbl_oficinas' => 'tbl_oficina_id',
    'tbl_oficinas_gob' => 'tbl_oficina_secretaria_id',
    'tbl_asesores' => 'tbl_asesores'
  ];

  // Filtro dinámico por tipo de entidad (hospitales, desentralizados, etc.)
  if ($itemGob > 0 && $tipoRelacion !== '' && isset($columnaMap[$tipoRelacion])) {
    $columna = $columnaMap[$tipoRelacion];
    $where[] = "l.$columna = :item_gob";
  }

  $sql = "
    SELECT
      l.contratista AS id,
      l.contratista AS nombre,
      COUNT(*) AS total_referidos
    FROM tbl_lideres l
    WHERE " . implode(" AND ", $where) . "
    GROUP BY l.contratista
    ORDER BY l.contratista ASC
  ";
  $st = $pdo->prepare($sql);

  if($secretaria > 0){
    $st->bindValue(':sec', $secretaria, PDO::PARAM_INT);
  }
  if ($departamento > 0) {
    $st->bindValue(':dep', $departamento, PDO::PARAM_INT);
  }
  if ($oficina > 0) {
    $st->bindValue(':ofi', $oficina, PDO::PARAM_INT);
  }
  if ($itemGob > 0 && $tipoRelacion !== '' && isset($columnaMap[$tipoRelacion])) {
    $st->bindValue(':item_gob', $itemGob, PDO::PARAM_INT);
  }
  $st->execute();

  $data = $st->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode([
    'ok'   => true,
    'data' => $data,
    'debug' => [
      'secretaria' => $secretaria,
      'departamento' => $departamento,
      'oficina_filtro' => $oficina,
      'tipo_gob' => $tipoGob,
      'item_gob' => $itemGob,
      'tipo_relacion' => $tipoRelacion,
      'columna_usada' => isset($columnaMap[$tipoRelacion]) ? $columnaMap[$tipoRelacion] : 'ninguna',
      'sql' => $sql
    ]
  ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode([
    'ok'    => false,
    'data'  => [],
    'error' => $e->getMessage()
  ], JSON_UNESCAPED_UNICODE);
}
exit;
