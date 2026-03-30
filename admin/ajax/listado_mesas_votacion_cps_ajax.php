<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) { ob_clean(); }

ini_set('display_errors', '0');
error_reporting(E_ALL);

require_once __DIR__ . '/_db.php';

function col(PDO $pdo, string $table, array $cands): string {
  foreach ($cands as $c) {
    $st = $pdo->prepare("SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME=:t AND COLUMN_NAME=:c LIMIT 1");
    $st->execute([':t'=>$table, ':c'=>$c]);
    if ($st->fetchColumn()) return $c;
  }
  return '';
}

function tableExists(PDO $pdo, string $table): bool {
  $st = $pdo->prepare("SELECT 1 FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME=:t LIMIT 1");
  $st->execute([':t'=>$table]);
  return (bool)$st->fetchColumn();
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
  $pdo = pdo();

  $tL  = 'tbl_lideres';
  $tC  = 'tbl_cps';
  $tS  = 'tbl_secretarias';
  $tA  = 'tbl_puesto_cps_asignado';
  $tAL = 'tbl_puesto_cps_lideres_asignado';

  if (!tableExists($pdo, $tL)) throw new Exception('No existe tbl_lideres.');
  if (!tableExists($pdo, $tC)) throw new Exception('No existe tbl_cps.');

  // Lideres columns
  $cLId      = col($pdo, $tL, ['id', 'lider_id', 'tbl_lideres_id', 'id_lider']);
  $cNombre   = col($pdo, $tL, ['nombre', 'nombres']);
  $cApellido = col($pdo, $tL, ['apellido', 'apellidos']);
  $cNuip     = col($pdo, $tL, ['nuip', 'cedula', 'documento', 'num_documento', 'identificacion']);
  $cDep      = col($pdo, $tL, ['departamento', 'depto', 'dep']);
  $cMun      = col($pdo, $tL, ['municipio', 'municipio_puesto', 'ciudad', 'municipio_lider']);
  $cPuesto   = col($pdo, $tL, ['puesto', 'puesto_lider', 'puesto_nombre']);
  $cPuestoV  = col($pdo, $tL, ['puesto_votacion', 'puesto_votacion_lider', 'puesto']);
  $cDir      = col($pdo, $tL, ['direccion_puesto', 'direccion', 'dir_puesto']);
  $cMesa     = col($pdo, $tL, ['mesa']);
  $cTel      = col($pdo, $tL, ['telefono', 'celular', 'whatsapp', 'movil', 'telefono_contacto', 'phone']);

  // CPS columns
  $cCpsId    = col($pdo, $tC, ['id']);
  $cCpsNom   = col($pdo, $tC, ['nombre']);
  $cCpsApe   = col($pdo, $tC, ['apellido']);
  $cCpsTel   = col($pdo, $tC, ['telefono', 'celular', 'whatsapp', 'movil']);
  $cCpsPV    = col($pdo, $tC, ['puesto_votacion']);
  $cCpsSecId = col($pdo, $tC, ['tbl_secretarias_id', 'secretaria_id']);

  if ($cPuestoV === '') throw new Exception('tbl_lideres no tiene campo puesto_votacion (o equivalente).');
  if ($cCpsPV === '') throw new Exception('tbl_cps no tiene campo puesto_votacion.');

  // 1) Lideres (incluye ID real)
  $sqlL = "
    SELECT
      ".($cLId      ? "l.`$cLId`"      : "NULL")." AS id,
      ".($cNombre   ? "l.`$cNombre`"   : "''")." AS nombre,
      ".($cApellido ? "l.`$cApellido`" : "''")." AS apellido,
      ".($cNuip     ? "l.`$cNuip`"     : "''")." AS nuip,
      ".($cDep      ? "l.`$cDep`"      : "''")." AS departamento,
      ".($cMun      ? "l.`$cMun`"      : "''")." AS municipio,
      ".($cPuesto   ? "l.`$cPuesto`"   : "''")." AS puesto,
      l.`$cPuestoV` AS puesto_votacion,
      ".($cDir      ? "l.`$cDir`"      : "''")." AS direccion_puesto,
      ".($cMesa     ? "l.`$cMesa`"     : "''")." AS mesa,
      ".($cTel      ? "l.`$cTel`"      : "''")." AS telefono
    FROM $tL l
    WHERE l.`$cPuestoV` IS NOT NULL AND TRIM(l.`$cPuestoV`) <> ''
    ORDER BY l.`$cPuestoV`, ".($cMesa ? "l.`$cMesa`" : "l.`$cPuestoV`")."
  ";
  $lideres = $pdo->query($sqlL)->fetchAll(PDO::FETCH_ASSOC);

  // 2) CPS + secretaría
  $joinSec = '';
  $selSec  = "'' AS secretariacps";
  $tS_id  = col($pdo, $tS, ['id']);
  $tS_sec = col($pdo, $tS, ['secretaria', 'nombre']);

  if ($cCpsSecId && tableExists($pdo, $tS) && $tS_id && $tS_sec) {
    $joinSec = " LEFT JOIN $tS s ON s.`$tS_id` = c.`$cCpsSecId` ";
    $selSec  = "s.`$tS_sec` AS secretariacps";
  }

  $sqlC = "
    SELECT
      c.`$cCpsId` AS id,
      ".($cCpsNom ? "c.`$cCpsNom`" : "''")." AS nombrecps,
      ".($cCpsApe ? "c.`$cCpsApe`" : "''")." AS apellidocps,
      ".($cCpsTel ? "c.`$cCpsTel`" : "''")." AS telefonocps,
      c.`$cCpsPV`  AS puesto_votacion,
      $selSec
    FROM $tC c
    $joinSec
    WHERE c.`$cCpsPV` IS NOT NULL AND TRIM(c.`$cCpsPV`) <> ''
    ORDER BY c.`$cCpsPV`, ".($cCpsApe ? "c.`$cCpsApe`" : "c.`$cCpsId`")."
  ";
  $cps = $pdo->query($sqlC)->fetchAll(PDO::FETCH_ASSOC);

  $cpsByPV = [];
  $cpsById = [];
  foreach ($cps as $c) {
    $pv = (string)($c['puesto_votacion'] ?? '');
    $id = (string)($c['id'] ?? '');
    if ($id !== '') $cpsById[$id] = $c;
    if ($pv === '') continue;
    if (!isset($cpsByPV[$pv])) $cpsByPV[$pv] = [];
    $cpsByPV[$pv][] = $c;
  }

  // 3) CPS guardadas por puesto
  $savedIdsByKey = [];
  if (tableExists($pdo, $tA)) {
    $aCpsId = col($pdo, $tA, ['cps_id', 'tbl_cps_id', 'id_cps']);
    if ($aCpsId === '') $aCpsId = 'cps_id';

    $aDep = col($pdo, $tA, ['departamento', 'depto', 'dep']);
    $aMun = col($pdo, $tA, ['municipio', 'ciudad', 'municipio_puesto']);
    $aPV  = col($pdo, $tA, ['puesto_votacion', 'puesto']);
    $aDir = col($pdo, $tA, ['direccion_puesto', 'direccion', 'dir_puesto']);

    $selA = [];
    $selA[] = ($aDep ? "`$aDep` AS departamento" : "'' AS departamento");
    $selA[] = ($aMun ? "`$aMun` AS municipio" : "'' AS municipio");
    $selA[] = ($aPV  ? "`$aPV`  AS puesto_votacion" : "'' AS puesto_votacion");
    $selA[] = ($aDir ? "`$aDir` AS direccion_puesto" : "'' AS direccion_puesto");
    $selA[] = "`$aCpsId` AS cps_id";

    $sqlA = "SELECT ".implode(',', $selA)." FROM $tA";
    foreach ($pdo->query($sqlA)->fetchAll(PDO::FETCH_ASSOC) as $r) {
      $dep = (string)($r['departamento'] ?? '');
      $mun = (string)($r['municipio'] ?? '');
      $pv  = (string)($r['puesto_votacion'] ?? '');
      $dir = (string)($r['direccion_puesto'] ?? '');
      $cid = (string)($r['cps_id'] ?? '');
      if ($cid === '') continue;

      $k = makeKey($dep, $mun, $pv, $dir);
      if ($k === makeKey('', '', '', '')) {
        $k = mb_strtolower(norm($mun).'|'.norm($pv), 'UTF-8');
      }
      if (!isset($savedIdsByKey[$k])) $savedIdsByKey[$k] = [];
      $savedIdsByKey[$k][] = $cid;
    }

    foreach ($savedIdsByKey as $k => $arr) {
      $savedIdsByKey[$k] = array_values(array_unique($arr));
    }
  }

  // 4) ✅ Líderes guardados + asignaciones por CPS
  $savedLeaderIdsByKey = [];
  $savedAsignacionesByKey = []; // key => cps_id => [leaders...]

  if (tableExists($pdo, $tAL)) {
    // OJO: tu guardar ya creó estas columnas (con el fix)
    $alDep  = col($pdo, $tAL, ['departamento', 'depto', 'dep']);
    $alMun  = col($pdo, $tAL, ['municipio', 'ciudad', 'municipio_puesto']);
    $alPV   = col($pdo, $tAL, ['puesto_votacion', 'puesto']);
    $alDir  = col($pdo, $tAL, ['direccion_puesto', 'direccion', 'dir_puesto']);
    $alKey  = col($pdo, $tAL, ['puesto_key']); // debe existir
    $alCps  = col($pdo, $tAL, ['cps_id', 'tbl_cps_id', 'id_cps']);
    $alLid  = col($pdo, $tAL, ['lider_id', 'tbl_lider_id', 'id_lider']);
    $alMesa = col($pdo, $tAL, ['mesa']);
    $alNom  = col($pdo, $tAL, ['nombre']);
    $alTel  = col($pdo, $tAL, ['telefono']);
    $alNuip = col($pdo, $tAL, ['nuip']);

    $sel = [];
    $sel[] = ($alDep ? "`$alDep` AS departamento" : "'' AS departamento");
    $sel[] = ($alMun ? "`$alMun` AS municipio" : "'' AS municipio");
    $sel[] = ($alPV  ? "`$alPV`  AS puesto_votacion" : "'' AS puesto_votacion");
    $sel[] = ($alDir ? "`$alDir` AS direccion_puesto" : "'' AS direccion_puesto");
    $sel[] = ($alKey ? "`$alKey` AS puesto_key" : "'' AS puesto_key");
    $sel[] = ($alCps ? "`$alCps` AS cps_id" : "0 AS cps_id");
    $sel[] = ($alLid ? "`$alLid` AS lider_id" : "0 AS lider_id");
    $sel[] = ($alMesa ? "`$alMesa` AS mesa" : "'' AS mesa");
    $sel[] = ($alNom ? "`$alNom` AS nombre" : "'' AS nombre");
    $sel[] = ($alTel ? "`$alTel` AS telefono" : "'' AS telefono");
    $sel[] = ($alNuip ? "`$alNuip` AS nuip" : "'' AS nuip");

    $sqlAL = "SELECT ".implode(',', $sel)." FROM $tAL ORDER BY cps_id, id";
    foreach ($pdo->query($sqlAL)->fetchAll(PDO::FETCH_ASSOC) as $r) {
      $dep = (string)($r['departamento'] ?? '');
      $mun = (string)($r['municipio'] ?? '');
      $pv  = (string)($r['puesto_votacion'] ?? '');
      $dir = (string)($r['direccion_puesto'] ?? '');
      $k   = (string)($r['puesto_key'] ?? '');

      if ($k === '') {
        $k = makeKey($dep, $mun, $pv, $dir);
        if ($k === makeKey('', '', '', '')) $k = mb_strtolower(norm($mun).'|'.norm($pv), 'UTF-8');
      }

      $lid = (string)($r['lider_id'] ?? '');
      $cid = (string)($r['cps_id'] ?? '');
      if ($lid === '' || $lid === '0') continue;

      if (!isset($savedLeaderIdsByKey[$k])) $savedLeaderIdsByKey[$k] = [];
      $savedLeaderIdsByKey[$k][] = $lid;

      if ($cid !== '' && $cid !== '0') {
        if (!isset($savedAsignacionesByKey[$k])) $savedAsignacionesByKey[$k] = [];
        if (!isset($savedAsignacionesByKey[$k][$cid])) $savedAsignacionesByKey[$k][$cid] = [];

        // max 15 por cps
        if (count($savedAsignacionesByKey[$k][$cid]) < 15) {
          $savedAsignacionesByKey[$k][$cid][] = [
            'leader_id' => $lid,
            'mesa'      => (string)($r['mesa'] ?? ''),
            'name'      => (string)($r['nombre'] ?? ''),
            'phone'     => (string)($r['telefono'] ?? ''),
            'nuip'      => (string)($r['nuip'] ?? ''),
          ];
        }
      }
    }

    foreach ($savedLeaderIdsByKey as $k => $arr) {
      $savedLeaderIdsByKey[$k] = array_values(array_unique(array_map('strval', $arr)));
    }
  }

  // 5) Agrupar por key
  $map = [];

  foreach ($lideres as $l) {
    $dep = (string)($l['departamento'] ?? '');
    $mun = (string)($l['municipio'] ?? '');
    $pv  = (string)($l['puesto_votacion'] ?? '');
    $dir = (string)($l['direccion_puesto'] ?? '');

    $key = makeKey($dep, $mun, $pv, $dir);

    if (!isset($map[$key])) {
      $savedIds = $savedIdsByKey[$key] ?? null;
      if ($savedIds === null) {
        $fallback = mb_strtolower(norm($mun).'|'.norm($pv), 'UTF-8');
        $savedIds = $savedIdsByKey[$fallback] ?? [];
      }

      $savedLeaderIds = $savedLeaderIdsByKey[$key] ?? null;
      if ($savedLeaderIds === null) {
        $fallback = mb_strtolower(norm($mun).'|'.norm($pv), 'UTF-8');
        $savedLeaderIds = $savedLeaderIdsByKey[$fallback] ?? [];
      }

      // saved_cps full
      $savedCps = [];
      foreach ($savedIds as $cid) {
        if (isset($cpsById[$cid])) {
          $x = $cpsById[$cid];
          $savedCps[] = [
            'cps_id' => (string)$cid,
            'nombrecps' => (string)($x['nombrecps'] ?? ''),
            'apellidocps' => (string)($x['apellidocps'] ?? ''),
            'telefonocps' => (string)($x['telefonocps'] ?? ''),
            'secretariacps' => (string)($x['secretariacps'] ?? ''),
          ];
        } else {
          $savedCps[] = [
            'cps_id' => (string)$cid,
            'nombrecps' => '',
            'apellidocps' => '',
            'telefonocps' => '',
            'secretariacps' => '',
          ];
        }
      }

      // cps disponibles (sin guardadas)
      $cpsAvail = $cpsByPV[$pv] ?? [];
      if (!empty($savedIds)) {
        $savedSet = array_flip(array_map('strval', $savedIds));
        $cpsAvail = array_values(array_filter($cpsAvail, function($c) use ($savedSet){
          $id = (string)($c['id'] ?? '');
          return $id === '' ? true : !isset($savedSet[$id]);
        }));
      }

      // saved_asignaciones
      $savedAsign = $savedAsignacionesByKey[$key] ?? null;
      if ($savedAsign === null) {
        $fallback = mb_strtolower(norm($mun).'|'.norm($pv), 'UTF-8');
        $savedAsign = $savedAsignacionesByKey[$fallback] ?? [];
      }

      $map[$key] = [
        'head' => [
          'departamento'     => $dep,
          'municipio'        => $mun,
          'puesto'           => (string)($l['puesto'] ?? ''),
          'puesto_votacion'  => $pv,
          'direccion_puesto' => $dir,
        ],
        'rows' => [],
        'cps'  => $cpsAvail,
        'saved_cps' => $savedCps,
        'saved_leader_ids' => array_values(array_unique(array_map('strval', $savedLeaderIds))),
        'saved_asignaciones' => $savedAsign, // ✅ cps_id => [leaders...]
      ];
    }

    // filtrar líderes guardados
    $lidStr = (string)($l['id'] ?? '');
    $savedLeaderSet = array_flip($map[$key]['saved_leader_ids'] ?? []);
    if ($lidStr !== '' && isset($savedLeaderSet[$lidStr])) {
      continue;
    }

    $map[$key]['rows'][] = [
      'id'              => (string)($l['id'] ?? ''),
      'nombre'          => (string)($l['nombre'] ?? ''),
      'apellido'        => (string)($l['apellido'] ?? ''),
      'nuip'            => (string)($l['nuip'] ?? ''),
      'departamento'    => (string)($l['departamento'] ?? ''),
      'municipio'       => (string)($l['municipio'] ?? ''),
      'puesto'          => (string)($l['puesto'] ?? ''),
      'puesto_votacion' => (string)($l['puesto_votacion'] ?? ''),
      'mesa'            => (string)($l['mesa'] ?? ''),
      'telefono'        => (string)($l['telefono'] ?? ''),
    ];
  }

  echo json_encode([
    'ok' => true,
    'data' => array_values($map),
    'count' => count($lideres),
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