<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) { ob_clean(); }

require_once __DIR__ . '/_db.php';

try {
  $db  = new DbConection();
  $pdo = $db->openConect();

  // ✅ Todas las secretarías de la tabla tbl_secretarias (sin filtros ni JOIN)
  $sql = "
    SELECT
      id          AS id,
      secretaria  AS nombre
    FROM tbl_secretarias
    ORDER BY secretaria ASC
  ";

  $st = $pdo->prepare($sql);
  $st->execute();
  $rows = $st->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode([
    'ok' => true,
    'data' => $rows,
    'debug' => [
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
