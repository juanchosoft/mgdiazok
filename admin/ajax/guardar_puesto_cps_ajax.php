<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once '../include/generic_classes.php';

function tableExists(PDO $pdo, string $table): bool {
  $st = $pdo->prepare("SELECT 1 FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME=:t LIMIT 1");
  $st->execute([':t' => $table]);
  return (bool)$st->fetchColumn();
}

function col(PDO $pdo, string $table, array $cands): string {
  foreach ($cands as $c) {
    $st = $pdo->prepare("SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME=:t AND COLUMN_NAME=:c LIMIT 1");
    $st->execute([':t' => $table, ':c' => $c]);
    if ($st->fetchColumn()) return $c;
  }
  return '';
}

function ensureColumn(PDO $pdo, string $table, string $colName, string $ddl): void {
  $st = $pdo->prepare("SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME=:t AND COLUMN_NAME=:c LIMIT 1");
  $st->execute([':t'=>$table, ':c'=>$colName]);
  if (!$st->fetchColumn()) {
    $pdo->exec("ALTER TABLE {$table} ADD COLUMN {$ddl}");
  }
}

function ensureIndex(PDO $pdo, string $table, string $indexName, string $indexSql): void {
  $st = $pdo->prepare("SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME=:t AND INDEX_NAME=:i LIMIT 1");
  $st->execute([':t'=>$table, ':i'=>$indexName]);
  if (!$st->fetchColumn()) {
    $pdo->exec("ALTER TABLE {$table} ADD {$indexSql}");
  }
}

function norm(string $s): string {
  $s = trim($s);
  $s = preg_replace('/\s+/u', ' ', $s) ?? $s;
  return $s;
}

function makeKey(string $dep, string $mun, string $pv, string $dir): string {
  $raw = norm($dep).'|'.norm($mun).'|'.norm($pv).'|'.norm($dir);
  return mb_strtolower($raw, 'UTF-8');
}

try {
  $db  = new DbConection();
  $pdo = $db->openConect();
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // =========================
  // INPUT
  // =========================
  $departamento     = trim($_POST['departamento'] ?? '');
  $municipio        = trim($_POST['municipio'] ?? '');
  $puesto_votacion  = trim($_POST['puesto_votacion'] ?? '');
  $direccion_puesto = trim($_POST['direccion_puesto'] ?? '');

  $cpsJson = $_POST['cps'] ?? '[]';
  $asgJson = $_POST['asignaciones'] ?? '[]';

  $cps          = json_decode($cpsJson, true);
  $asignaciones = json_decode($asgJson, true);

  if (!is_array($cps)) $cps = [];
  if (!is_array($asignaciones)) $asignaciones = [];

  if ($puesto_votacion === '' || $municipio === '') {
    echo json_encode(['ok' => false, 'msg' => 'Datos incompletos (municipio/puesto_votacion).'], JSON_UNESCAPED_UNICODE);
    exit;
  }

  if (count($cps) === 0) {
    echo json_encode(['ok' => false, 'msg' => 'No hay CPS para guardar.'], JSON_UNESCAPED_UNICODE);
    exit;
  }

  $puesto_key = makeKey($departamento, $municipio, $puesto_votacion, $direccion_puesto);
  $MAX = 15;

  // =========================
  // TABLAS
  // =========================
  $tA  = 'tbl_puesto_cps_asignado';
  $tAL = 'tbl_puesto_cps_lideres_asignado';

  if (!tableExists($pdo, $tA)) {
    throw new Exception("No existe la tabla {$tA}. (Tu listado la usa).");
  }

  // Crear tabla líderes asignados si no existe
  if (!tableExists($pdo, $tAL)) {
    $pdo->exec("
      CREATE TABLE IF NOT EXISTS {$tAL} (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        departamento VARCHAR(150) NULL,
        municipio VARCHAR(150) NULL,
        puesto_votacion VARCHAR(255) NULL,
        direccion_puesto VARCHAR(255) NULL,
        puesto_key VARCHAR(255) NOT NULL,
        cps_id BIGINT NULL,
        lider_id BIGINT NOT NULL,
        mesa VARCHAR(50) NULL,
        nombre VARCHAR(255) NULL,
        telefono VARCHAR(80) NULL,
        nuip VARCHAR(80) NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY idx_puesto_key (puesto_key),
        KEY idx_lider_id (lider_id),
        KEY idx_cps_id (cps_id)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
  }

  // ✅ Asegurar columnas si la tabla ya existía sin ellas
  ensureColumn($pdo, $tAL, 'nombre',   "nombre VARCHAR(255) NULL");
  ensureColumn($pdo, $tAL, 'telefono', "telefono VARCHAR(80) NULL");
  ensureColumn($pdo, $tAL, 'nuip',     "nuip VARCHAR(80) NULL");

  // ✅ Evitar duplicados: un líder no se repite en la misma CPS/puesto
  ensureIndex($pdo, $tAL, 'uq_puesto_cps_lider', "UNIQUE KEY uq_puesto_cps_lider (puesto_key, cps_id, lider_id)");

  // =========================
  // DETECTAR COLUMNAS EN tbl_puesto_cps_asignado
  // =========================
  $aCpsId = col($pdo, $tA, ['cps_id', 'tbl_cps_id', 'id_cps']);
  if ($aCpsId === '') $aCpsId = 'cps_id';

  $aDep  = col($pdo, $tA, ['departamento', 'depto', 'dep']);
  $aMun  = col($pdo, $tA, ['municipio', 'ciudad', 'municipio_puesto']);
  $aPV   = col($pdo, $tA, ['puesto_votacion', 'puesto']);
  $aDir  = col($pdo, $tA, ['direccion_puesto', 'direccion', 'dir_puesto']);

  // Insert dinámico CPS guardadas
  $cols = [];
  $vals = [];
  $baseBind = [];

  if ($aDep) { $cols[] = "`$aDep`"; $vals[] = ":dep"; $baseBind[':dep'] = $departamento; }
  if ($aMun) { $cols[] = "`$aMun`"; $vals[] = ":mun"; $baseBind[':mun'] = $municipio; }
  if ($aPV)  { $cols[] = "`$aPV`";  $vals[] = ":pv";  $baseBind[':pv']  = $puesto_votacion; }
  if ($aDir) { $cols[] = "`$aDir`"; $vals[] = ":dir"; $baseBind[':dir'] = $direccion_puesto; }

  $cols[] = "`$aCpsId`";
  $vals[] = ":cps_id";

  $sqlInsCps = "INSERT INTO {$tA} (".implode(',', $cols).") VALUES (".implode(',', $vals).")";
  $stInsCps = $pdo->prepare($sqlInsCps);

  // ✅ Verificar si CPS ya existe para ese puesto (para no duplicar)
  $where = [];
  $whereBindBase = [];

  if ($aDep) { $where[] = "`$aDep` = :w_dep"; $whereBindBase[':w_dep'] = $departamento; }
  if ($aMun) { $where[] = "`$aMun` = :w_mun"; $whereBindBase[':w_mun'] = $municipio; }
  if ($aPV)  { $where[] = "`$aPV`  = :w_pv";  $whereBindBase[':w_pv']  = $puesto_votacion; }
  if ($aDir) { $where[] = "`$aDir` = :w_dir"; $whereBindBase[':w_dir'] = $direccion_puesto; }

  // si no hay columnas de contexto, al menos por cps_id
  $where[] = "`$aCpsId` = :w_cps_id";

  $sqlExistsCps = "SELECT 1 FROM {$tA} WHERE ".implode(' AND ', $where)." LIMIT 1";
  $stExistsCps = $pdo->prepare($sqlExistsCps);

  // Insert líderes asignados (con detalle)
  $sqlInsL = "
    INSERT INTO {$tAL}
      (departamento, municipio, puesto_votacion, direccion_puesto, puesto_key, cps_id, lider_id, mesa, nombre, telefono, nuip)
    VALUES
      (:dep, :mun, :pv, :dir, :pkey, :cps_id, :lider_id, :mesa, :nombre, :telefono, :nuip)
  ";
  $stInsL = $pdo->prepare($sqlInsL);

  // =========================
  // NORMALIZAR ASIGNACIONES (máx 15 + detalle)
  // =========================
  $cleanAsignaciones = []; // [{cps_id, lideres:[{leader_id, mesa, nombre, telefono, nuip}]}]
  $savedLeaderIds = [];

  foreach ($asignaciones as $a) {
    $cps_id = (int)($a['cps_id'] ?? 0);
    $lideres = $a['lideres'] ?? [];
    if ($cps_id <= 0 || !is_array($lideres)) continue;

    $lideres = array_slice($lideres, 0, $MAX);

    $tmp = [];
    foreach ($lideres as $l) {
      $lider_id = (int)($l['leader_id'] ?? 0);
      if ($lider_id <= 0) continue;

      $mesa = trim((string)($l['mesa'] ?? ''));
      $nombre = trim((string)($l['nombre'] ?? $l['name'] ?? ''));
      $telefono = trim((string)($l['telefono'] ?? $l['phone'] ?? ''));
      $nuip = trim((string)($l['nuip'] ?? ''));

      $tmp[] = [
        'lider_id' => $lider_id,
        'mesa' => $mesa,
        'nombre' => $nombre,
        'telefono' => $telefono,
        'nuip' => $nuip
      ];
      $savedLeaderIds[] = (string)$lider_id;
    }

    $cleanAsignaciones[] = ['cps_id' => $cps_id, 'lideres' => $tmp];
  }

  $savedLeaderIds = array_values(array_unique(array_filter($savedLeaderIds)));

  // =========================
  // GUARDAR (TRANSACTION)
  // =========================
  $pdo->beginTransaction();

  // 1) Guardar CPS en tbl_puesto_cps_asignado (sin duplicar)
  foreach ($cps as $c) {
    $cps_id = (int)($c['cps_id'] ?? 0);
    if ($cps_id <= 0) continue;

    $bindExists = $whereBindBase;
    $bindExists[':w_cps_id'] = $cps_id;

    $stExistsCps->execute($bindExists);
    if ($stExistsCps->fetchColumn()) {
      continue; // ya existe
    }

    $b = $baseBind;
    $b[':cps_id'] = $cps_id;
    $stInsCps->execute($b);
  }

  // 2) Guardar líderes asignados por CPS (sin duplicar por índice único)
  foreach ($cleanAsignaciones as $a) {
    $cps_id = (int)$a['cps_id'];

    foreach ($a['lideres'] as $l) {
      // con UNIQUE KEY, si existe, no debe romper: usamos try/catch por duplicado
      try {
        $stInsL->execute([
          ':dep'  => $departamento,
          ':mun'  => $municipio,
          ':pv'   => $puesto_votacion,
          ':dir'  => $direccion_puesto,
          ':pkey' => $puesto_key,
          ':cps_id'   => $cps_id,
          ':lider_id' => (int)$l['lider_id'],
          ':mesa'     => (string)$l['mesa'],
          ':nombre'   => (string)$l['nombre'],
          ':telefono' => (string)$l['telefono'],
          ':nuip'     => (string)$l['nuip'],
        ]);
      } catch (Throwable $ex) {
        // Duplicate entry -> ignorar
        if (stripos($ex->getMessage(), 'Duplicate') !== false) {
          continue;
        }
        throw $ex;
      }
    }
  }

  $pdo->commit();

  // ✅ Construir saved_asignaciones (para imprimir guardados con datos completos sin recargar)
  $saved_asignaciones = [];
  foreach ($cleanAsignaciones as $a) {
    $cid = (string)$a['cps_id'];
    $saved_asignaciones[$cid] = [];
    foreach ($a['lideres'] as $l) {
      $saved_asignaciones[$cid][] = [
        'leader_id' => (string)$l['lider_id'],
        'mesa'      => (string)$l['mesa'],
        'name'      => (string)$l['nombre'],
        'phone'     => (string)$l['telefono'],
        'nuip'      => (string)$l['nuip'],
      ];
      if (count($saved_asignaciones[$cid]) >= $MAX) break;
    }
  }

  echo json_encode([
    'ok' => true,
    'msg' => 'Guardado correcto',
    'saved_cps' => $cps,
    'saved_leader_ids' => $savedLeaderIds,
    'saved_asignaciones' => $saved_asignaciones
  ], JSON_UNESCAPED_UNICODE);
  exit;

} catch (Throwable $e) {
  if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) $pdo->rollBack();
  http_response_code(500);
  echo json_encode([
    'ok' => false,
    'msg' => 'Error: '.$e->getMessage()
  ], JSON_UNESCAPED_UNICODE);
  exit;
}
