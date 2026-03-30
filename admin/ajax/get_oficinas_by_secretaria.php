<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) { ob_clean(); }

require_once __DIR__ . '/_db.php';

try {
  $secretaria = isset($_POST['secretaria']) ? (int)$_POST['secretaria'] : 0;

  if ($secretaria <= 0) {
    echo json_encode(['ok' => true, 'data' => []], JSON_UNESCAPED_UNICODE);
    exit;
  }

  $db  = new DbConection();
  $pdo = $db->openConect();

  // Lista de TODAS las oficinas de la secretaría seleccionada
  $sql = "
    SELECT
      o.id             AS id,
      o.nombre_oficina AS nombre
    FROM tbl_oficinas o
    WHERE o.tbl_secretaria_id = :sec
    ORDER BY o.nombre_oficina ASC
  ";

  $st = $pdo->prepare($sql);
  $st->bindValue(':sec', $secretaria, PDO::PARAM_INT);
  $st->execute();
  $rows = $st->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode([
    'ok' => true,
    'data' => $rows,
    'debug' => [
      'secretaria' => $secretaria,
      'count' => count($rows)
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
