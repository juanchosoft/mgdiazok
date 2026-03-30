<?php

class Inscritos
{
  public static function getServerSide($rqst)
  {
    $draw   = intval($rqst['draw'] ?? 1);
    $start  = intval($rqst['start'] ?? 0);
    $length = intval($rqst['length'] ?? 25);
    $search = $rqst['search']['value'] ?? '';

    $orderColumnIndex = $rqst['order'][0]['column'] ?? 0;
    $orderDir         = $rqst['order'][0]['dir'] ?? 'desc';

    $columns = [
      'id',
      'nombre',
      'cedula',
      'telefono',
      'email',
      'municipio_id',
      'comentario',
      'validacion_estado',
      'dtcreate_at'
    ];

    $orderColumn = $columns[$orderColumnIndex] ?? 'id';

    $db  = new DbConection();
    $pdo = $db->openConect();

    // TOTAL
    $total = $pdo->query(
      "SELECT COUNT(*) total FROM " . $db->getTable('comentarios')
    )->fetch(PDO::FETCH_ASSOC)['total'];

    // FILTRO
    $where = '';
    $params = [];

    if ($search !== '') {
      $where = "WHERE nombre LIKE :s
                OR cedula LIKE :s
                OR telefono LIKE :s
                OR email LIKE :s
                OR comentario LIKE :s";
      $params[':s'] = "%$search%";
    }

    // TOTAL FILTRADO
    $qCount = "SELECT COUNT(*) total
               FROM " . $db->getTable('comentarios') . "
               $where";
    $stmt = $pdo->prepare($qCount);
    $stmt->execute($params);
    $totalFiltered = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // DATA
   $q = "
  SELECT
    C.id,
    C.nombre,
    C.cedula,
    C.telefono,
    C.email,
    C.comentario,
    C.validacion_estado,
    C.dtcreate_at,
    M.municipio,
    CONCAT(U.nombre, ' ', U.apellido) AS validado_nombre
  FROM " . $db->getTable('comentarios') . " C
  LEFT JOIN " . $db->getTable('tbl_ciudades_accion_unificada') . " M
    ON C.municipio_id = M.id
  LEFT JOIN " . $db->getTable('tbl_usuarios') . " U
    ON C.validado_por = U.id
  $where
  ORDER BY $orderColumn $orderDir
  LIMIT $start, $length
";


    $stmt = $pdo->prepare($q);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $data = [];
    foreach ($rows as $r) {
      $data[] = [
  'id' => $r['id'],
  'nombre' => $r['nombre'],
  'cedula' => $r['cedula'],
  'telefono' => $r['telefono'],
  'email' => $r['email'],
  'municipio' => $r['municipio'],
  'comentario' => mb_strimwidth($r['comentario'], 0, 80, '...'),
  'validacion_estado' => $r['validacion_estado'],
  'validado_nombre' => $r['validado_nombre'] ?: '—',
  'dtcreate_at' => $r['dtcreate_at']
];

    }

    $db->closeConect();

    return [
      'draw' => $draw,
      'recordsTotal' => $total,
      'recordsFiltered' => $totalFiltered,
      'data' => $data
    ];
  }
  public static function validar($rqst)
{
  $id      = isset($rqst['id']) ? intval($rqst['id']) : 0;
  $estado  = $rqst['estado'] ?? '';
  $usuario = SessionData::getUserId();

  if (!$id || !in_array($estado, ['aprobado', 'rechazado'])) {
    return Util::error_general('Datos de validación inválidos');
  }

  $db  = new DbConection();
  $pdo = $db->openConect();

  try {
    $q = "
      UPDATE " . $db->getTable('comentarios') . "
      SET validacion_estado = :estado,
          validado_por = :usuario,
          validado_fecha = NOW()
      WHERE id = :id
    ";

    $stmt = $pdo->prepare($q);
    $stmt->execute([
      ':estado'  => $estado,
      ':usuario' => $usuario,
      ':id'      => $id
    ]);

    if ($stmt->rowCount() === 0) {
      return Util::error_general('No se actualizó ningún registro');
    }

    $resp = ['output' => ['valid' => true]];

  } catch (Throwable $e) {
    $resp = Util::error_general('Error al validar inscrito: ' . $e->getMessage());
  }

  $db->closeConect();
  return $resp;
}

}
