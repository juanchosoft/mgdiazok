<?php
require_once __DIR__ . '/../include/generic_classes.php';
header('Content-Type: application/json; charset=utf-8');

try {
  $pdo = Database::getCon();
  $sql = "SELECT id, nombre FROM tbl_paises ORDER BY nombre ASC";
  $st = $pdo->prepare($sql);
  $st->execute();
  $rows = $st->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode(['data' => array_map(function($r){
    return ['id' => $r['id'], 'nombre' => $r['nombre']];
  }, $rows)]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['data'=>[], 'error'=>$e->getMessage()]);
}
