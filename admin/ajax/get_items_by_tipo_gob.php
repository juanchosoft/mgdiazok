<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) { ob_clean(); }

require_once __DIR__ . '/_db.php';

try {
  $tipo_id = isset($_POST['tipo_id']) ? (int)$_POST['tipo_id'] : 0;
  $secretaria = isset($_POST['secretaria']) ? (int)$_POST['secretaria'] : 0;

  if ($tipo_id <= 0) {
    echo json_encode(['ok' => true, 'data' => []], JSON_UNESCAPED_UNICODE);
    exit;
  }

  $db  = new DbConection();
  $pdo = $db->openConect();

  // Primero obtener el nombre de la tabla relacionada
  $sqlTipo = "SELECT tbl_relacion FROM tbl_otros_gob WHERE id = :tipo_id";
  $stTipo = $pdo->prepare($sqlTipo);
  $stTipo->bindValue(':tipo_id', $tipo_id, PDO::PARAM_INT);
  $stTipo->execute();
  $tipoRow = $stTipo->fetch(PDO::FETCH_ASSOC);

  if (!$tipoRow || empty($tipoRow['tbl_relacion'])) {
    echo json_encode(['ok' => true, 'data' => [], 'msg' => 'Tipo no encontrado'], JSON_UNESCAPED_UNICODE);
    exit;
  }

  $tableName = $tipoRow['tbl_relacion'];

  // Corrección de nombres de tablas (mapeo de tbl_relacion a tabla real)
  $tablaCorreccion = [
    'tbl_secretarias' => 'tbl_secretarias',
    'tbl_oficinas' => 'tbl_oficinas_gob',
    'tbl_desentralizados' => 'tbl_desentralizados_gob',
    'tbl_empresas_amigas' => 'tbl_empesas'
  ];

  if (isset($tablaCorreccion[$tableName])) {
    $tableName = $tablaCorreccion[$tableName];
  }

  // Validar que el nombre de la tabla sea seguro (solo letras, números y guiones bajos)
  if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $tableName)) {
    echo json_encode(['ok' => false, 'data' => [], 'error' => 'Nombre de tabla inválido'], JSON_UNESCAPED_UNICODE);
    exit;
  }

  // Verificar si la tabla existe
  $checkTable = $pdo->query("SHOW TABLES LIKE '$tableName'");
  if ($checkTable->rowCount() === 0) {
    echo json_encode(['ok' => true, 'data' => [], 'msg' => "Tabla $tableName no existe"], JSON_UNESCAPED_UNICODE);
    exit;
  }

  // Obtener columnas de la tabla para saber cuál usar como nombre
  $cols = $pdo->query("DESCRIBE $tableName")->fetchAll(PDO::FETCH_COLUMN);

  // Buscar columna de nombre (prioridad según tipo de tabla)
  $nombreCol = 'id';

  // Mapeo específico de tablas a columnas de nombre
  $tablaColumnaNombre = [
    'tbl_secretarias' => 'secretaria',
    'tbl_secretarias_gob' => 'nombre_secretaria',
    'tbl_oficinas' => 'nombre_oficina',
    'tbl_oficinas_gob' => 'nombre_oficina',
    'tbl_hospitales' => 'nombre_hospital',
    'tbl_desentralizados' => 'nombre_desentralizado',
    'tbl_desentralizados_gob' => 'nombre_desentralizado',
    'tbl_empresas' => 'nombre_empresa',
    'tbl_empesas' => 'nombre',
    'tbl_lideres_amigos' => 'nombre',
    'tbl_asesores' => 'nombre'
  ];

  // Si existe un mapeo específico para esta tabla, usarlo
  if (isset($tablaColumnaNombre[$tableName]) && in_array($tablaColumnaNombre[$tableName], $cols)) {
    $nombreCol = $tablaColumnaNombre[$tableName];
  } else {
    // Búsqueda genérica
    foreach ($cols as $col) {
      if ($col === 'nombre') {
        $nombreCol = 'nombre';
        break;
      } elseif (strpos($col, 'nombre_') === 0) {
        $nombreCol = $col;
        break;
      } elseif ($col === 'descripcion') {
        $nombreCol = 'descripcion';
      }
    }
  }

  // Verificar si la tabla tiene columna tbl_secretaria_id o tbl_secretarias_id para filtrar
  $hasSecretaria = in_array('tbl_secretaria_id', $cols) || in_array('tbl_secretarias_id', $cols);
  $secretariaCol = in_array('tbl_secretaria_id', $cols) ? 'tbl_secretaria_id' : 'tbl_secretarias_id';

  // Construir consulta
  $sql = "SELECT id, $nombreCol AS nombre FROM $tableName";

  if ($hasSecretaria && $secretaria > 0) {
    $sql .= " WHERE $secretariaCol = :sec";
  }

  $sql .= " ORDER BY $nombreCol ASC";

  $st = $pdo->prepare($sql);
  if ($hasSecretaria && $secretaria > 0) {
    $st->bindValue(':sec', $secretaria, PDO::PARAM_INT);
  }
  $st->execute();

  echo json_encode([
    'ok'   => true,
    'data' => $st->fetchAll(PDO::FETCH_ASSOC),
    'debug' => [
      'tabla' => $tableName,
      'columna_nombre' => $nombreCol,
      'filtro_secretaria' => $hasSecretaria
    ]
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
