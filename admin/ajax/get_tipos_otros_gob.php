<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) { ob_clean(); }

require_once __DIR__ . '/_db.php';

try {
  $db  = new DbConection();
  $pdo = $db->openConect();

  // Obtener todos los tipos de tbl_otros_gob
  $sql = "
    SELECT
      id,
      nombre,
      tbl_relacion
    FROM tbl_otros_gob
    WHERE tbl_relacion IS NOT NULL AND tbl_relacion <> ''
    ORDER BY nombre ASC
  ";

  $st = $pdo->prepare($sql);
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
