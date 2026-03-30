<?php
require_once __DIR__ . '/../admin/include/generic_classes.php';

// Seguridad básica: solo usuarios logueados (ajusta según tu sistema)
if (!SessionData::isLoggedIn()) {
  http_response_code(401);
  echo json_encode(['error' => 'No autorizado']);
  exit;
}

header('Content-Type: application/json; charset=utf-8');

$db  = new DbConection();
$pdo = $db->openConect();

// DataTables params
$draw   = isset($_POST['draw']) ? (int)$_POST['draw'] : 1;
$start  = isset($_POST['start']) ? max(0, (int)$_POST['start']) : 0;
$length = isset($_POST['length']) ? max(10, (int)$_POST['length']) : 25;

$searchValue = trim($_POST['search']['value'] ?? '');

$orderColIdx = (int)($_POST['order'][0]['column'] ?? 0);
$orderDir    = strtolower($_POST['order'][0]['dir'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';

// Mapea columnas permitidas (anti SQL injection)
$columns = [
  0 => 'i.id',
  1 => 'i.nombre',
  2 => 'i.cedula',
  3 => 'i.telefono',
  4 => 'i.email',
  5 => 'i.municipio',
  6 => 'i.observacion',
  7 => 'i.estado',
  8 => 'i.validado_por'
];
$orderBy = $columns[$orderColIdx] ?? 'i.id';

// TABLA (ajusta el nombre real)
$table = $db->getTable('tbl_inscritos'); // <-- CAMBIA si tu tabla se llama distinto

// WHERE de búsqueda (server-side)
$where = "";
$params = [];

if ($searchValue !== '') {
  $where = "WHERE (
    i.nombre LIKE :q OR
    i.cedula LIKE :q OR
    i.telefono LIKE :q OR
    i.email LIKE :q OR
    i.municipio LIKE :q
  )";
  $params[':q'] = '%' . $searchValue . '%';
}

try {
  // Total registros (sin filtro)
  $sqlTotal = "SELECT COUNT(*) FROM {$table} i";
  $totalRecords = (int)$pdo->query($sqlTotal)->fetchColumn();

  // Total filtrados
  if ($where !== '') {
    $sqlFiltered = "SELECT COUNT(*) FROM {$table} i {$where}";
    $stmt = $pdo->prepare($sqlFiltered);
    foreach ($params as $k => $v) $stmt->bindValue($k, $v, PDO::PARAM_STR);
    $stmt->execute();
    $totalFiltered = (int)$stmt->fetchColumn();
  } else {
    $totalFiltered = $totalRecords;
  }

  // Datos paginados
  $sqlData = "
    SELECT
      i.id,
      i.nombre,
      i.cedula,
      i.telefono,
      i.email,
      i.municipio,
      i.observacion,
      i.estado,
      i.validado_por
    FROM {$table} i
    {$where}
    ORDER BY {$orderBy} {$orderDir}
    LIMIT :len OFFSET :st
  ";

  $stmt = $pdo->prepare($sqlData);
  foreach ($params as $k => $v) $stmt->bindValue($k, $v, PDO::PARAM_STR);
  $stmt->bindValue(':len', $length, PDO::PARAM_INT);
  $stmt->bindValue(':st', $start, PDO::PARAM_INT);
  $stmt->execute();

  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // Agrega columna acción (sin afectar búsquedas)
  foreach ($rows as &$r) {
    $id = (int)$r['id'];
    $r['accion'] = '
      <button class="btn btn-sm btn-outline-success btn-validar" data-id="'.$id.'" data-estado="VALIDADO" title="Validar">
        <i class="bi bi-check2-circle"></i>
      </button>
    ';
  }

  echo json_encode([
    'draw'            => $draw,
    'recordsTotal'    => $totalRecords,
    'recordsFiltered' => $totalFiltered,
    'data'            => $rows
  ]);

} catch (PDOException $e) {
  http_response_code(500);
  echo json_encode(['error' => 'Error SQL', 'msg' => $e->getMessage()]);
} finally {
  $db->closeConect();
}
