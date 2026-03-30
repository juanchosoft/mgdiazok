<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../classes/DbConection.php';

try {
  $db  = new DbConection();
  $pdo = $db->openConect();

  $sql = "SELECT id, nombre FROM tbl_paises ORDER BY nombre ASC";
  $st  = $pdo->prepare($sql);
  $st->execute();

  echo json_encode(['ok'=>true,'data'=>$st->fetchAll(PDO::FETCH_ASSOC)], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok'=>false,'data'=>[],'error'=>$e->getMessage()], JSON_UNESCAPED_UNICODE);
}
exit;
