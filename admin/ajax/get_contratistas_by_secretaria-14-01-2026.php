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

  // ✅ contratista sale de tbl_lideres, y devolvemos id + nombre
  $sql = "
   SELECT DISTINCT
  l.contratista AS id,
  l.contratista AS nombre
FROM tbl_lideres l
INNER JOIN tbl_secretarias s
  ON s.id = l.tbl_secretarias_id
WHERE l.tbl_secretarias_id = :sec
  AND l.contratista IS NOT NULL
  AND l.contratista <> ''
ORDER BY l.contratista ASC;

  ";

  $st = $pdo->prepare($sql);
  $st->bindValue(':sec', $secretaria, PDO::PARAM_INT);
  $st->execute();

  echo json_encode([
    'ok'   => true,
    'data' => $st->fetchAll(PDO::FETCH_ASSOC)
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
