<?php
declare(strict_types=1);

ini_set('display_errors', '0');
error_reporting(0);

if (function_exists('ob_get_level')) {
  while (ob_get_level() > 0) { @ob_end_clean(); }
}
header_remove();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../include/generic_classes.php';

function jexit(array $payload, int $code = 200): void
{
  http_response_code($code);
  echo json_encode($payload, JSON_UNESCAPED_UNICODE);
  exit;
}

try {
  // Acepta JSON o form-urlencoded (por compatibilidad)
  $raw = file_get_contents('php://input');
  $data = json_decode((string)$raw, true);

  if (!is_array($data)) {
    $data = $_POST ?? [];
  }
  if (!is_array($data)) {
    jexit(['ok' => false, 'msg' => 'Datos inválidos.'], 400);
  }

  $id = isset($data['id']) ? (int)$data['id'] : 0;

  // acepta varios nombres por si el front manda distinto
  $accion = (string)($data['verificado'] ?? $data['accion'] ?? $data['estado'] ?? '');
  $accion = strtolower(trim($accion));

  if ($id <= 0) {
    jexit(['ok' => false, 'msg' => 'ID inválido.'], 400);
  }

  if ($accion !== 'si' && $accion !== 'no') {
    jexit(['ok' => false, 'msg' => 'Acción inválida (si/no).'], 400);
  }

  $db  = new DbConection();
  $pdo = $db->openConect();
  $table = $db->getTable('tbl_lideres');

  // Verifica que exista el registro
  $check = $pdo->prepare("SELECT id FROM {$table} WHERE id = :id LIMIT 1");
  $check->execute([':id' => $id]);
  $exists = (bool)$check->fetchColumn();
  if (!$exists) {
    jexit(['ok' => false, 'msg' => 'El ID no existe en tbl_lideres.'], 404);
  }

  // Usuario que verifica (desde sesión)
  $usuario_id = (int)($_SESSION['session_user']['id'] ?? 0);

  // Actualiza verificado + quién verificó + fecha
  $sql = "UPDATE {$table}
          SET verificado = :verificado,
              tbl_usuario_id_verificado = :usuario_id,
              fecha_verificacion = NOW()
          WHERE id = :id LIMIT 1";
  $stmt = $pdo->prepare($sql);
  $ok = $stmt->execute([
    ':verificado' => $accion,
    ':usuario_id' => $usuario_id,
    ':id' => $id
  ]);

  if (!$ok) {
    if (class_exists('Util')) {
      Util::trace_log_error($data, 'lideres_verificar_ajax UPDATE', $stmt->errorInfo());
    }
    jexit(['ok' => false, 'msg' => 'No se pudo actualizar (SQL).'], 500);
  }

  // Obtener nombre del usuario verificador
  $tblUsuarios = $db->getTable('tbl_usuarios');
  $qUser = $pdo->prepare("SELECT nombre FROM {$tblUsuarios} WHERE id = :uid LIMIT 1");
  $qUser->execute([':uid' => $usuario_id]);
  $usuario_verificador = (string)($qUser->fetchColumn() ?: '');

  // Si no cambia filas, igual es OK (ya estaba igual)
  if ($stmt->rowCount() === 0) {
    jexit(['ok' => true, 'msg' => '✅ Actualizado (sin cambios): ya estaba en ese estado.', 'usuario_verificador' => $usuario_verificador]);
  }

  jexit(['ok' => true, 'msg' => '✅ Verificación actualizada correctamente.', 'usuario_verificador' => $usuario_verificador]);

} catch (Throwable $e) {
  if (class_exists('Util')) {
    Util::trace_log_error([], 'lideres_verificar_ajax EXCEPTION', [
      'exception' => $e->getMessage()
    ]);
  }
  jexit(['ok' => false, 'msg' => 'Error del servidor.'], 500);
}
