<?php
include './admin/include/head.php';
require './admin/include/generic_classes.php';

// =========================================================
// Permisos
// =========================================================
$view = SessionData::getPermission(23);
if (!$view) { require 'permiso_denegado.php'; exit; }

$userType = SessionData::getUserType();
$isAdmin = ($userType === Util::Administrador() || $userType === Util::SuperAdministrador());
if(!$isAdmin){ require 'permiso_denegado.php'; exit; }

$modulo = 'Dashboard Líderes - Reportes';

// =========================================================
// ✅ DB (TU ARCHIVO REAL + TU CLASE REAL)
// Ruta: admin/classes/DbConection.php
// Clase: DbConection
// Método: openConect() -> PDO
// =========================================================
function sp_require_db(){
  $paths = [
    __DIR__ . '/admin/classes/DbConection.php',  // ✅
    __DIR__ . '/admin/classes/Dbconection.php',
    __DIR__ . '/admin/include/DbConection.php',
    __DIR__ . '/admin/include/Dbconection.php',
  ];
  foreach ($paths as $p){
    if (file_exists($p) && is_readable($p)) {
      require_once $p;
      return $p;
    }
  }
  return null;
}

function sp_get_pdo_and_db(){
  $dbFile = sp_require_db();
  if (!$dbFile) {
    throw new Exception("No se encontró el archivo de conexión (DbConection.php) en rutas esperadas.");
  }
  if (!class_exists('DbConection')) {
    throw new Exception("No se detectó la clase DbConection dentro de: {$dbFile}");
  }

  $db = new DbConection();

  if (!method_exists($db, 'openConect')) {
    throw new Exception("DbConection no tiene método openConect(). Revisa el nombre exacto.");
  }

  $pdo = $db->openConect();
  if (!($pdo instanceof PDO)) {
    throw new Exception("openConect() no retornó un PDO válido.");
  }

  // ✅ Seleccionar DB (tu clase NO la selecciona en el DSN)
  $dbName = method_exists($db, 'getDbName') ? $db->getDbName() : null;
  if (!$dbName) $dbName = 'tiempo';

  // Evitar inyección: solo allowlist básico
  if (!preg_match('/^[a-zA-Z0-9_]+$/', $dbName)) {
    throw new Exception("Nombre de BD inválido: {$dbName}");
  }

  $pdo->exec("USE `{$dbName}`");

  // Mejor práctica (si tu servidor lo soporta)
  try { $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); } catch(Exception $e){}

  return [$pdo, $dbName, $dbFile];
}

function sp_query_all(PDO $pdo, $sql){
  $st = $pdo->prepare($sql);
  $st->execute();
  return $st->fetchAll(PDO::FETCH_ASSOC);
}
function sp_query_one(PDO $pdo, $sql){
  $rows = sp_query_all($pdo, $sql);
  return $rows[0] ?? [];
}
function sp_top($rows, $n=10){ return array_slice($rows, 0, $n); }
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// =========================================================
// ✅ Consultas SQL (las tuyas)
// =========================================================
$errorDb = null;

$secretarias = $descentralizados = $hospitales = $asesores = $oficinas = [];
$totalLideres = 0;

$dbDebug = [
  'db_file'   => '',
  'db_name'   => '',
  'conn_type' => 'PDO',
];

try{
  [$pdo, $dbName, $dbFile] = sp_get_pdo_and_db();
  $dbDebug['db_file'] = $dbFile;
  $dbDebug['db_name'] = $dbName;

  $sqlSecretarias = "SELECT s.id, s.secretaria, COUNT(l.id) AS total_registros
    FROM tbl_lideres l
    INNER JOIN tbl_secretarias s ON l.tbl_secretarias_id = s.id
    GROUP BY s.id, s.secretaria
    ORDER BY total_registros DESC";

  $sqlDescentralizados = "SELECT d.id, d.nombre AS desentralizado, COUNT(l.id) AS total_registros
    FROM tbl_lideres l
    INNER JOIN tbl_desentralizados_gob d ON l.tbl_desentralizados = d.id
    GROUP BY d.id, d.nombre
    ORDER BY total_registros DESC";

  $sqlHospitales = "SELECT h.id, h.nombre AS hospital, COUNT(l.id) AS total_registros
    FROM tbl_lideres l
    INNER JOIN tbl_hospitales h ON l.tbl_hospitales = h.id
    GROUP BY h.id, h.nombre
    ORDER BY total_registros DESC";

  $sqlAsesores = "SELECT a.id, a.nombre AS asesor, COUNT(l.id) AS total_registros
    FROM tbl_lideres l
    INNER JOIN tbl_asesores a ON l.tbl_asesores = a.id
    GROUP BY a.id, a.nombre
    ORDER BY total_registros DESC";

  $sqlOficinas = "SELECT o.id, o.nombre AS oficina, COUNT(l.id) AS total_registros
    FROM tbl_lideres l
    INNER JOIN tbl_oficinas_gob o ON l.tbl_oficina_id = o.id
    GROUP BY o.id, o.nombre
    ORDER BY total_registros DESC";

  $sqlTotal = "SELECT COUNT(*) AS total_lideres FROM tbl_lideres";

  $secretarias      = sp_query_all($pdo, $sqlSecretarias);
  $descentralizados = sp_query_all($pdo, $sqlDescentralizados);
  $hospitales       = sp_query_all($pdo, $sqlHospitales);
  $asesores         = sp_query_all($pdo, $sqlAsesores);
  $oficinas         = sp_query_all($pdo, $sqlOficinas);

  $t = sp_query_one($pdo, $sqlTotal);
  $totalLideres = (int)($t['total_lideres'] ?? 0);

}catch(Exception $e){
  $errorDb = $e->getMessage();
}

// Top 10 para charts
$secTop  = sp_top($secretarias, 10);
$desTop  = sp_top($descentralizados, 10);
$hosTop  = sp_top($hospitales, 10);
$aseTop  = sp_top($asesores, 10);
$ofiTop  = sp_top($oficinas, 10);

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    .dash-kpi{
      border: 1px solid rgba(2,6,23,.10);
      border-radius: 14px;
      padding: 14px;
      background:#fff;
      box-shadow: 0 10px 26px rgba(2,6,23,.06);
    }
    .dash-kpi .label{ color:#64748b; font-weight:800; font-size:12px; }
    .dash-kpi .value{ color:#0f172a; font-weight:900; font-size:22px; }
    .chart-card{
      border: 1px solid rgba(2,6,23,.10);
      border-radius: 14px;
      overflow:hidden;
      background:#fff;
      box-shadow: 0 10px 26px rgba(2,6,23,.06);
    }
    .chart-card .head{
      padding: 12px 14px;
      border-bottom: 1px solid rgba(2,6,23,.08);
      display:flex; align-items:center; justify-content:space-between;
      gap: 10px; flex-wrap:wrap;
      background:#f8fafc;
    }
    .chart-card .head .t{ font-weight:900; color:#0f172a; }
    .chart-card .head .s{ font-size:12px; color:#64748b; font-weight:700; }
    .chart-card .body{ padding: 12px 14px; }
    .table-wrap{
      border: 1px solid rgba(2,6,23,.10);
      border-radius: 14px;
      overflow:hidden;
      background:#fff;
      box-shadow: 0 10px 26px rgba(2,6,23,.06);
    }
    .table-wrap .head{
      padding: 12px 14px;
      border-bottom: 1px solid rgba(2,6,23,.08);
      background:#f8fafc;
      font-weight:900;
      color:#0f172a;
    }
  </style>
</head>

<body class="">
  <div class="loader-bg">
    <div class="loader-track">
      <div class="loader-fill"></div>
    </div>
  </div>

  <?php include './admin/include/navbar.php'; ?>
  <?php include './admin/include/header.php'; ?>

  <div class="content">
    <div>
      <div class="col-11 col-xl-11 mx-auto">

        <div class="card shadow-none border my-4" data-component-card="data-component-card">
          <div class="card-header p-4 border-bottom bg-body">
            <div class="row g-3 justify-content-between align-items-center">
              <div class="col-12 col-md">
                <h4 class="text-body mb-0 d-flex align-items-center">
                  <i style="color:black !important;font-size: 1.9rem !important;" class="uil uil-chart-line me-2 fs-4 text-primary"></i>
                  Dashboard de Líderes (Reportes)
                </h4>
                <div class="text-muted mt-1" style="font-size:13px;">
                  Consolidado por Secretaría, Descentralizado, Hospital, Asesor y Oficina.
                </div>
              </div>
              <div class="col-auto">
                <div class="dash-kpi">
                  <div class="label">Total Colaboradores</div>
                  <div class="value"><?= number_format($totalLideres) ?></div>
                </div>
              </div>
            </div>
          </div>

          <div class="card-body p-0">
            <div class="p-4 code-to-copy">

              <?php if($errorDb): ?>
                <div class="alert alert-danger">
                  <b>Error conectando/consultando:</b> <?= h($errorDb) ?>
                  <hr class="my-2">
                  <b>DEBUG DB:</b><br>
                  Db file: <?= h($dbDebug['db_file']) ?><br>
                  DB name: <?= h($dbDebug['db_name']) ?><br>
                  Tipo conexión: <?= h($dbDebug['conn_type']) ?><br>
                </div>
              <?php endif; ?>

              <div class="row g-3">
                <div class="col-12 col-xl-8">
                  <div class="chart-card">
                    <div class="head">
                      <div>
                        <div class="t">Top 10 Secretarías</div>
                        <div class="s">Registros por secretaría</div>
                      </div>
                    </div>
                    <div class="body">
                      <div style="height:320px">
                        <canvas id="chartSecretarias"></canvas>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-xl-4">
                  <div class="chart-card">
                    <div class="head">
                      <div>
                        <div class="t">Top 10 Oficinas</div>
                        <div class="s">Registros por oficina</div>
                      </div>
                    </div>
                    <div class="body">
                      <div style="height:320px">
                        <canvas id="chartOficinas"></canvas>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-xl-4">
                  <div class="chart-card">
                    <div class="head"><div class="t">Top 10 Descentralizados</div></div>
                    <div class="body">
                      <div style="height:300px"><canvas id="chartDescentralizados"></canvas></div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-xl-4">
                  <div class="chart-card">
                    <div class="head"><div class="t">Top 10 Hospitales</div></div>
                    <div class="body">
                      <div style="height:300px"><canvas id="chartHospitales"></canvas></div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-xl-4">
                  <div class="chart-card">
                    <div class="head"><div class="t">Top 10 Asesores</div></div>
                    <div class="body">
                      <div style="height:300px"><canvas id="chartAsesores"></canvas></div>
                    </div>
                  </div>
                </div>
              </div><!-- row -->
            </div><!-- p-4 -->
          </div><!-- card-body -->
        </div><!-- card -->

        <div class="table-wrap mb-4">
          <div class="head">Ranking Secretarías (Detalle)</div>
          <div class="p-3">
            <div class="table-responsive">
              <table id="dynamictable" class="table table-striped table-sm fs-9 mb-0">
                <thead>
                  <tr class="border-1">
                    <th>Ranking</th>
                    <th>Secretaría</th>
                    <th>Total registros</th>
                  </tr>
                </thead>
                <tbody class="list">
                  <?php if (!empty($secretarias)): ?>
                    <?php foreach ($secretarias as $i => $row): ?>
                      <tr>
                        <td><b><?= $i + 1 ?></b></td>
                        <td><?= h($row['secretaria'] ?? '') ?></td>
                        <td><b><?= number_format((int)($row['total_registros'] ?? 0)) ?></b></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr><td colspan="3" class="text-muted">Sin información.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <?php include './admin/include/footer.php'; ?>
      </div>
    </div>
  </div>

  <?php include 'admin/include/gerenic_script.php'; ?>
  <script src="assets/js/vendor-all.min.js"></script>
  <script src="assets/js/plugins/bootstrap.min.js"></script>
  <script src="assets/js/pcoded.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <?php include './admin/include/generic_dataTables.php'; ?>
  <?php include 'admin/include/scriptsgober360.php'; ?>

  <script>
    const DATA = {
      secretarias: <?= json_encode($secTop, JSON_UNESCAPED_UNICODE) ?>,
      descentralizados: <?= json_encode($desTop, JSON_UNESCAPED_UNICODE) ?>,
      hospitales: <?= json_encode($hosTop, JSON_UNESCAPED_UNICODE) ?>,
      asesores: <?= json_encode($aseTop, JSON_UNESCAPED_UNICODE) ?>,
      oficinas: <?= json_encode($ofiTop, JSON_UNESCAPED_UNICODE) ?>
    };

    function labelsFrom(key, field){
      return (DATA[key] || []).map(x => String(x[field] ?? '').trim());
    }
    function valuesFrom(key){
      return (DATA[key] || []).map(x => Number(x.total_registros ?? 0));
    }

    function makeBarChart(canvasId, labels, values){
      const el = document.getElementById(canvasId);
      if(!el) return;

      return new Chart(el, {
        type: 'bar',
        data: {
          labels,
          datasets: [{
            label: 'Total registros',
            data: values,
            borderWidth: 1,
            borderRadius: 10,
            barThickness: 22
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              callbacks: {
                label: (item) => ' ' + Number(item.raw ?? 0).toLocaleString('es-CO') + ' registros'
              }
            }
          },
          scales: {
            x: { ticks: { color: '#334155', font: { weight: '700' } }, grid: { color: 'rgba(2,6,23,.06)' } },
            y: { ticks: { color: '#334155', font: { weight: '700' } }, grid: { color: 'rgba(2,6,23,.06)' } }
          }
        }
      });
    }

    document.addEventListener('DOMContentLoaded', () => {
      makeBarChart('chartSecretarias', labelsFrom('secretarias','secretaria'), valuesFrom('secretarias'));
      makeBarChart('chartDescentralizados', labelsFrom('descentralizados','desentralizado'), valuesFrom('descentralizados'));
      makeBarChart('chartHospitales', labelsFrom('hospitales','hospital'), valuesFrom('hospitales'));
      makeBarChart('chartAsesores', labelsFrom('asesores','asesor'), valuesFrom('asesores'));
      makeBarChart('chartOficinas', labelsFrom('oficinas','oficina'), valuesFrom('oficinas'));
    });
  </script>
</body>
</html>
