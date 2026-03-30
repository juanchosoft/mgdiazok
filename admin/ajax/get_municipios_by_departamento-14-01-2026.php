<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) { ob_clean(); }

require_once __DIR__ . '/_db.php';

try {
  // ✅ Acepta POST o GET (para pruebas directas)
  $departamento = 0;
  if (isset($_POST['departamento'])) $departamento = (int)$_POST['departamento'];
  elseif (isset($_GET['departamento'])) $departamento = (int)$_GET['departamento'];

  if ($departamento <= 0) {
    echo json_encode([
      'ok' => true,
      'data' => [],
      'debug' => [
        'departamento' => $departamento,
        'hint' => 'Envía departamento por POST o prueba con ?departamento=68'
      ]
    ], JSON_UNESCAPED_UNICODE);
    exit;
  }

  $db  = new DbConection();
  $pdo = $db->openConect();

  $sql = "
    SELECT
      c.codigo_muncipio AS id,
      c.municipio       AS nombre
    FROM tbl_ciudades_accion_unificada c
    WHERE c.codigo_departamento = :dep
    ORDER BY c.municipio ASC
  ";

  $st = $pdo->prepare($sql);
  $st->bindValue(':dep', $departamento, PDO::PARAM_INT);
  $st->execute();
  $rows = $st->fetchAll(PDO::FETCH_ASSOC);

  // debug útil
  $currentDb = null;
  try { $currentDb = $pdo->query("SELECT DATABASE()")->fetchColumn(); } catch (Throwable $x) {}

  echo json_encode([
    'ok' => true,
    'data' => $rows,
    'debug' => [
      'departamento' => $departamento,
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
