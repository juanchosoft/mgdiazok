<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) { ob_clean(); }

ini_set('display_errors', '0');
error_reporting(E_ALL);

require_once __DIR__ . '/_db.php';

/**
 * Intenta detectar el nombre de la base de datos desde varias fuentes del proyecto.
 */
function detectDatabaseName(): string
{
  if (class_exists('DbConection')) {
    try {
      $dbc = new DbConection();

      if (method_exists($dbc, 'getDbName')) {
        $v = (string)$dbc->getDbName();
        if (trim($v) !== '') return trim($v);
      }

      foreach (['db', 'dbname', 'database', 'DB', 'DB_NAME'] as $prop) {
        if (property_exists($dbc, $prop)) {
          $v = (string)($dbc->$prop ?? '');
          if (trim($v) !== '') return trim($v);
        }
      }
    } catch (Throwable $e) {
      // continuar
    }
  }

  foreach (['DB_NAME', 'DATABASE', 'DB', 'MYSQL_DB', 'DB_DATABASE'] as $c) {
    if (defined($c)) {
      $v = (string)constant($c);
      if (trim($v) !== '') return trim($v);
    }
  }

  foreach (['DB', 'db', 'dbname', 'database', 'DB_NAME'] as $g) {
    if (isset($GLOBALS[$g])) {
      $v = (string)$GLOBALS[$g];
      if (trim($v) !== '') return trim($v);
    }
  }

  return '';
}

/**
 * Asegura que el PDO tenga base de datos seleccionada.
 */
function ensureDatabaseSelected(PDO $pdo): void
{
  try {
    $cur = $pdo->query("SELECT DATABASE()")->fetchColumn();
    if (!empty($cur)) return;
  } catch (Throwable $e) {}

  $dbName = detectDatabaseName();
  if ($dbName === '') {
    throw new Exception('No database selected y no se pudo detectar el nombre de la base de datos automáticamente.');
  }

  $pdo->exec("USE `{$dbName}`");

  $cur2 = $pdo->query("SELECT DATABASE()")->fetchColumn();
  if (empty($cur2)) {
    throw new Exception("Se intentó seleccionar la BD `{$dbName}` pero sigue sin base seleccionada.");
  }
}

/**
 * Devuelve true si una tabla existe en la BD actual.
 */
function tableExists(PDO $pdo, string $table): bool
{
  $sql = "SELECT 1
          FROM INFORMATION_SCHEMA.TABLES
          WHERE TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = :t
          LIMIT 1";
  $st = $pdo->prepare($sql);
  $st->execute([':t' => $table]);
  return (bool)$st->fetchColumn();
}

/**
 * Devuelve true si una columna existe en una tabla.
 */
function columnExists(PDO $pdo, string $table, string $column): bool
{
  $sql = "SELECT 1
          FROM INFORMATION_SCHEMA.COLUMNS
          WHERE TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = :t
            AND COLUMN_NAME = :c
          LIMIT 1";
  $st = $pdo->prepare($sql);
  $st->execute([':t' => $table, ':c' => $column]);
  return (bool)$st->fetchColumn();
}

/**
 * Selecciona el mejor campo de teléfono disponible.
 */
function pickPhoneColumn(PDO $pdo, string $table): string
{
  $candidates = [
    'telefono',
    'celular',
    'whatsapp',
    'telefono_contacto',
    'movil',
    'phone'
  ];

  foreach ($candidates as $col) {
    if (columnExists($pdo, $table, $col)) return $col;
  }
  return '';
}

/**
 * Detecta cómo sacar el DEPARTAMENTO:
 * 1) Si existe en tbl_lideres como texto -> lo usamos directo
 * 2) Si existe un código/ID en tbl_lideres y existe tbl_departamentos -> hacemos JOIN
 * 3) Si no, devolvemos vacío (no rompe el front)
 *
 * Retorna: [selectExpr, joinSql, debugInfo]
 */
function buildDepartamentoSelect(PDO $pdo, string $table): array
{
  // ✅ 1) Departamento directo en tbl_lideres (texto)
  $directCandidates = [
    'departamento',
    'departamento_puesto',
    'depto',
    'dep'
  ];
  foreach ($directCandidates as $c) {
    if (columnExists($pdo, $table, $c)) {
      return ["t.`{$c}`", "", ['mode' => 'direct', 'column' => $c]];
    }
  }

  // ✅ 2) Código/ID de departamento en tbl_lideres + JOIN a tbl_departamentos
  $depTable = 'tbl_departamentos';
  if (tableExists($pdo, $depTable)) {

    // Caso A: tbl_lideres.codigo_departamento  -> tbl_departamentos.codigo_departamento
    if (columnExists($pdo, $table, 'codigo_departamento') && columnExists($pdo, $depTable, 'codigo_departamento')) {
      $nameCol = columnExists($pdo, $depTable, 'departamento') ? 'departamento' : null;

      $join = " LEFT JOIN {$depTable} d ON d.codigo_departamento = t.codigo_departamento ";
      $select = $nameCol ? "d.`{$nameCol}`" : "t.`codigo_departamento`";

      return [$select, $join, ['mode' => 'join_codigo', 'lideres_col' => 'codigo_departamento', 'departamentos_col' => $nameCol ?? 'codigo_departamento']];
    }

    // Caso B: tbl_lideres.tbl_departamento_id  -> tbl_departamentos.codigo_departamento (muy común en tus proyectos)
    if (columnExists($pdo, $table, 'tbl_departamento_id') && columnExists($pdo, $depTable, 'codigo_departamento')) {
      $nameCol = columnExists($pdo, $depTable, 'departamento') ? 'departamento' : null;

      $join = " LEFT JOIN {$depTable} d ON d.codigo_departamento = t.tbl_departamento_id ";
      $select = $nameCol ? "d.`{$nameCol}`" : "t.`tbl_departamento_id`";

      return [$select, $join, ['mode' => 'join_tbl_departamento_id', 'lideres_col' => 'tbl_departamento_id', 'departamentos_col' => $nameCol ?? 'codigo_departamento']];
    }

    // Caso C: tbl_lideres.departamento_id -> tbl_departamentos.id (si existe id)
    if (columnExists($pdo, $table, 'departamento_id') && columnExists($pdo, $depTable, 'id')) {
      $nameCol = columnExists($pdo, $depTable, 'departamento') ? 'departamento' : null;

      $join = " LEFT JOIN {$depTable} d ON d.id = t.departamento_id ";
      $select = $nameCol ? "d.`{$nameCol}`" : "t.`departamento_id`";

      return [$select, $join, ['mode' => 'join_id', 'lideres_col' => 'departamento_id', 'departamentos_col' => $nameCol ?? 'id']];
    }
  }

  // ✅ 3) No hay forma segura -> vacío
  return ["''", "", ['mode' => 'none']];
}

try {
  $pdo = pdo();
  ensureDatabaseSelected($pdo);

  $table = 'tbl_lideres';

  // ✅ detectar columna teléfono disponible
  $phoneCol = pickPhoneColumn($pdo, $table);
  $phoneSelect = $phoneCol !== '' ? ", t.`{$phoneCol}` AS telefono" : ", '' AS telefono";

  // ✅ armar select/join para departamento
  [$depExpr, $depJoin, $depDebug] = buildDepartamentoSelect($pdo, $table);
  $depSelect = ", {$depExpr} AS departamento";

  $sql = "
    SELECT
      t.mesa,
      t.direccion_puesto,
      t.puesto_votacion,
      t.municipio_puesto,
      t.nombre,
      t.apellido,
      t.contratista
      {$phoneSelect}
      {$depSelect}
    FROM {$table} t
    {$depJoin}
    WHERE t.mesa IS NOT NULL AND TRIM(t.mesa) <> ''
    ORDER BY t.municipio_puesto, t.puesto_votacion, t.direccion_puesto, t.mesa, t.apellido, t.nombre
  ";

  $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

  // ✅ Agrupar por cabecera
  $map = [];
  foreach ($rows as $r) {
    $dep       = (string)($r['departamento'] ?? '');
    $mesa      = (string)($r['mesa'] ?? '');
    $direccion = (string)($r['direccion_puesto'] ?? '');
    $puesto    = (string)($r['puesto_votacion'] ?? '');
    $mun       = (string)($r['municipio_puesto'] ?? '');

    // ✅ include departamento en la llave por seguridad
    $key = $dep . '|' . $mesa . '|' . $direccion . '|' . $puesto . '|' . $mun;

    if (!isset($map[$key])) {
      $map[$key] = [
        'head' => [
          'departamento'     => $dep,     // ✅ YA VA EN EL JSON
          'mesa'             => $mesa,
          'direccion_puesto' => $direccion,
          'puesto_votacion'  => $puesto,
          'municipio_puesto' => $mun,
        ],
        'rows' => []
      ];
    }

    $telefono = trim((string)($r['telefono'] ?? ''));

    $map[$key]['rows'][] = [
      'nombre'      => (string)($r['nombre'] ?? ''),
      'apellido'    => (string)($r['apellido'] ?? ''),
      'telefono'    => $telefono,
      'contratista' => (string)($r['contratista'] ?? ''),
    ];
  }

  $currentDb = $pdo->query("SELECT DATABASE()")->fetchColumn();

  echo json_encode([
    'ok' => true,
    'data' => array_values($map),
    'count' => count($rows),
    'debug' => [
      'database' => $currentDb,
      'phone_column' => $phoneCol !== '' ? $phoneCol : null,
      'departamento' => $depDebug
    ]
  ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode([
    'ok' => false,
    'msg' => 'Error al consultar el listado.',
    'debug' => $e->getMessage()
  ], JSON_UNESCAPED_UNICODE);
}
exit;
