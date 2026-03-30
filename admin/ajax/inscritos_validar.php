<?php
require_once __DIR__ . '/../admin/include/generic_classes.php';

header('Content-Type: application/json; charset=utf-8');

if (!SessionData::isLoggedIn()) {
  http_response_code(401);
  echo json_encode(['ok'=>false,'msg'=>'No autorizado']);
  exit;
}

$raw = file_get_contents('php://input');
$body = json_decode($raw, true);

$id = isset($body['id']) ? (int)$body['id'] : 0;
$estado = isset($body['estado']) ? trim($body['estado']) : '';

if ($id <= 0 || $estado === '') {
  echo json_encode(['ok'=>false,'msg'=>'Datos inválidos']);
  exit;
}

$db  = new DbConection();
$pdo = $db->openConect();

$table = $db->getTable('tbl_inscritos'); // ajusta si cambia

try {
  $sql = "UPDATE {$table} SET estado = :estado, validado_por = :vp WHERE id = :id LIMIT 1";
  $stmt = $pdo->prepare($sql);
  $stmt->bindValue(':estado', $estado, PDO::PARAM_STR);
  $stmt->bindValue(':vp', SessionData::getNombreUsuario(), PDO::PARAM_STR);
  $stmt->bindValue(':id', $id, PDO::PARAM_INT);
  $stmt->execute();

  echo json_encode(['ok'=>true]);

} catch (PDOException $e) {
  http_response_code(500);
  echo json_encode(['ok'=>false,'msg'=>$e->getMessage()]);
} finally {
  $db->closeConect();
}
