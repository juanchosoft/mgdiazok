<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) { ob_clean(); }

require_once __DIR__ . '/_db.php';

try {
  $pais        = isset($_POST['pais']) ? (int)$_POST['pais'] : 0;
  $dep         = isset($_POST['departamento']) ? (int)$_POST['departamento'] : 0;
  $mun         = isset($_POST['municipio']) ? (int)$_POST['municipio'] : 0;
  $secretaria  = isset($_POST['secretaria']) ? (int)$_POST['secretaria'] : 0;
  $oficina     = isset($_POST['oficina']) ? (int)$_POST['oficina'] : 0;
  $contratista = isset($_POST['contratista']) ? (int)$_POST['contratista'] : 0;

  $db  = new DbConection();
  $pdo = $db->openConect();

  $where = [];
  $bind  = [];

  if ($pais > 0) {
    $where[] = "l.tbl_paises_id = :pais";
    $bind[':pais'] = $pais;
  }
  if ($dep > 0) {
    $where[] = "l.tbl_departamento_id = :dep";
    $bind[':dep'] = $dep;
  }
  if ($mun > 0) {
    $where[] = "l.tbl_municipio_id = :mun";
    $bind[':mun'] = $mun;
  }
  if ($secretaria > 0) {
    $where[] = "l.tbl_secretarias_id = :sec";
    $bind[':sec'] = $secretaria;
  }
  if ($oficina > 0) {
    $where[] = "l.tbl_oficina_id = :oficina";
    $bind[':oficina'] = $oficina;
  }
  if ($contratista > 0) {
    $where[] = "l.contratista = :contratista";
    $bind[':contratista'] = $contratista;
  }

 
    $sql = "
  SELECT
    l.id AS id,
    TRIM(CONCAT_WS(' ', l.nombre, l.apellido)) AS nombre_referido,
    l.telefono AS telefono,
    u.nombre AS subido_por,
    CONCAT(c.municipio, ' / ', IFNULL(l.puesto_votacion,'')) AS municipio_puesto,
    l.puesto_votacion,
    l.direccion_puesto,
    l.mesa
  FROM tbl_lideres l
    INNER JOIN tbl_usuarios u
      ON l.tbl_usuario_id = u.id
    INNER JOIN tbl_paises p
      ON l.tbl_paises_id = p.id
    INNER JOIN tbl_departamentos d
      ON l.tbl_departamento_id = d.codigo_departamento
    INNER JOIN tbl_secretarias s
      ON l.tbl_secretarias_id = s.id
    INNER JOIN tbl_ciudades_accion_unificada c
      ON l.tbl_municipio_id = c.codigo_muncipio
  ";

  if (count($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
  }

  $sql .= " ORDER BY l.id DESC";

  $st = $pdo->prepare($sql);
  foreach ($bind as $k => $v) {
    $st->bindValue($k, $v, PDO::PARAM_INT);
  }
  $st->execute();

  echo json_encode([
    'data' => $st->fetchAll(PDO::FETCH_ASSOC),

    // ✅ debug útil (si no lo quieres, lo borras)
    'debug' => [
      'filters' => [
        'pais' => $pais,
        'departamento' => $dep,
        'municipio' => $mun,
        'secretaria' => $secretaria,
        'oficina' => $oficina,
        'contratista' => $contratista
      ],
      'database' => $pdo->query("SELECT DATABASE()")->fetchColumn()
    ]
  ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode([
    'data'  => [],
    'error' => $e->getMessage()
  ], JSON_UNESCAPED_UNICODE);
}
exit;
