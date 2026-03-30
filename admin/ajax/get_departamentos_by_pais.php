<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) { ob_clean(); }

require_once __DIR__ . '/_db.php';

try {
  // acepta POST o GET (para pruebas)
  $pais = 0;
  if (isset($_POST['pais'])) $pais = (int)$_POST['pais'];
  elseif (isset($_GET['pais'])) $pais = (int)$_GET['pais'];

  if ($pais <= 0) {
    echo json_encode([
      'ok' => true,
      'data' => [],
      'debug' => ['pais' => $pais, 'hint' => 'Envía pais por POST o prueba con ?pais=52']
    ], JSON_UNESCAPED_UNICODE);
    exit;
  }

  $db  = new DbConection();
  $pdo = $db->openConect();

  $sql = "
    SELECT
      d.codigo_departamento AS id,
      d.departamento        AS nombre
    FROM tbl_departamentos d
    WHERE d.tbl_paises_id = :pais
    ORDER BY d.departamento ASC
  ";

  $st = $pdo->prepare($sql);
  $st->bindValue(':pais', $pais, PDO::PARAM_INT);
  $st->execute();
  $rows = $st->fetchAll(PDO::FETCH_ASSOC);

  // debug útil (te dice si hay DB seleccionada o no)
  $currentDb = null;
  try {
    $currentDb = $pdo->query("SELECT DATABASE()")->fetchColumn();
  } catch (Throwable $x) {}

  echo json_encode([
    'ok' => true,
    'data' => $rows,
    'debug' => [
      'pais' => $pais,
      'count' => count($rows),
      'database_selected' => $currentDb
    ]
  ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode([
    'ok' => false,
    'data' => [],
    'error' => $e->getMessage()
  ], JSON_UNESCAPED_UNICODE);
}
exit;
