<?php
include './admin/include/head.php';

require_once './admin/include/generic_classes.php';
include './admin/db/colores.php';
include './admin/classes/Main.php';
include './admin/include/menu_movil_vistas.php';

// ===============================
// CONTADORES DASHBOARD (PHP)
// ===============================
try {
  $db  = new DbConection();
  $pdo = $db->openConect();

  $tblL = $db->getTable('tbl_lideres');
  $tblC = $db->getTable('tbl_cps');

  // Contratistas total (DISTINCT)
  $contratistas_total = (int)$pdo
    ->query("SELECT COUNT(DISTINCT contratista) AS total FROM {$tblL}")
    ->fetch(PDO::FETCH_ASSOC)['total'];

  // Colaboradores
  $inscritos_total = (int)$pdo->query("
    SELECT COUNT(*) AS total
    FROM {$tblL}
    WHERE tipo = 'Colaborador'
  ")->fetch(PDO::FETCH_ASSOC)['total'];

  // Líderes validados en mesa
  $lideres_validados_mesa = (int)$pdo->query("
    SELECT COUNT(municipio_puesto) AS total
    FROM {$tblL}
  ")->fetch(PDO::FETCH_ASSOC)['total'];

  // CPS validados en mesa
  $cps_validados_mesa = (int)$pdo->query("
    SELECT COUNT(municipio_puesto) AS total
    FROM {$tblC}
  ")->fetch(PDO::FETCH_ASSOC)['total'];

  // Total CPS
  $cps_total = (int)$pdo->query("
    SELECT COUNT(*) AS total
    FROM {$tblC}
  ")->fetch(PDO::FETCH_ASSOC)['total'];

  $db->closeConect();

} catch (PDOException $e) {
  error_log('Error contadores dashboard: ' . $e->getMessage());
  $contratistas_total = $inscritos_total = 0;
  $cps_total = $cps_validados_mesa = $lideres_validados_mesa = 0;
}

// Permisos
$permissions = [
  'view'   => SessionData::getPermission(70),
  'create' => SessionData::getPermission(71),
  'edit'   => SessionData::getPermission(72),
];

if (!$permissions['view']) {
  require_once 'permiso_denegado.php';
  exit;
}

$mapa = "admin/mapa_colombia/mapa.php";

// Tipo mapa
$tipoMapa = $_GET['tipo'] ?? 'colaboradores';
$tiposPermitidos = ['colaboradores', 'lideres', 'reuniones', 'candidatos'];
if (!in_array($tipoMapa, $tiposPermitidos, true)) {
  $tipoMapa = 'colaboradores';
}

// Info proyecto
$config = Util::getInformacionConfiguracion();
$nombreProyecto = $config[0]['nombre_proyecto'] ?? 'Panel Estratégico';
$logo = $config[0]['logo'] ?? '';
?>
<!DOCTYPE html>
<html lang="es" dir="ltr" data-navigation-type="default" data-navbar-horizontal-shape="default">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dashboard <?= htmlspecialchars($nombreProyecto) ?></title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    :root{
      --dash-primary:#2563eb;
      --dash-primary-2:#4f46e5;
      --dash-success:#10b981;
      --dash-warning:#f59e0b;
      --dash-danger:#ef4444;
      --dash-dark:#0f172a;
      --dash-dark-2:#162033;
      --dash-text:#334155;
      --dash-muted:#64748b;
      --dash-border:#dbe4f0;
      --dash-white:#ffffff;
      --dash-bg:#f4f8ff;
      --dash-radius-xl:30px;
      --dash-radius-lg:22px;
      --dash-radius-md:16px;
      --dash-shadow:0 20px 55px rgba(15,23,42,.09);
      --dash-shadow-soft:0 14px 34px rgba(15,23,42,.07);
      --dash-shadow-strong:0 30px 80px rgba(15,23,42,.18);
    }

    body{
      background:
        radial-gradient(circle at top left, rgba(37,99,235,.06), transparent 20%),
        radial-gradient(circle at bottom right, rgba(16,185,129,.05), transparent 22%),
        linear-gradient(180deg, #f7fbff 0%, #f4f8ff 100%);
    }

    .dash-page-wrap{
      padding-bottom: 30px;
    }

    .dash-hero{
      position: relative;
      overflow: hidden;
      border-radius: 32px;
      padding: 32px;
      background:
        radial-gradient(circle at top right, rgba(96,165,250,.22), transparent 26%),
        radial-gradient(circle at bottom left, rgba(16,185,129,.16), transparent 26%),
        linear-gradient(135deg, #0b1220 0%, #162033 48%, #1d2b46 100%);
      color: #fff;
      box-shadow: var(--dash-shadow-strong);
      border: 1px solid rgba(255,255,255,.08);
      margin-bottom: 24px;
    }

    .dash-hero::before{
      content:"";
      position:absolute;
      inset:0;
      background: linear-gradient(135deg, rgba(255,255,255,.05), rgba(255,255,255,0));
      pointer-events:none;
    }

    .dash-badge{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding:10px 15px;
      border-radius:999px;
      background:rgba(255,255,255,.10);
      border:1px solid rgba(255,255,255,.12);
      font-size:.84rem;
      font-weight:800;
      margin-bottom:14px;
    }

    .dash-hero-head{
      display:flex;
      justify-content:space-between;
      align-items:flex-start;
      gap:20px;
      flex-wrap:wrap;
    }

    .dash-hero-left{
      display:flex;
      align-items:flex-start;
      gap:16px;
      flex-wrap:wrap;
    }

    .dash-top-logo{
      width:72px;
      height:72px;
      object-fit:contain;
      border-radius:18px;
      background:rgba(255,255,255,.10);
      border:1px solid rgba(255,255,255,.14);
      padding:8px;
      box-shadow:0 10px 24px rgba(0,0,0,.18);
    }

    .dash-title{
      font-size:clamp(1.9rem, 3vw, 2.8rem);
      line-height:1.05;
      font-weight:900;
      letter-spacing:-.04em;
      margin:0 0 10px;
      color:#fff;
    }

    .dash-subtitle{
      color:rgba(255,255,255,.78);
      margin:0;
      font-size:1rem;
      max-width:760px;
    }

    .dash-hero-mini{
      display:grid;
      grid-template-columns:repeat(2, minmax(120px,1fr));
      gap:12px;
      min-width:280px;
    }

    .dash-mini-card{
      border-radius:18px;
      padding:14px;
      background:rgba(255,255,255,.10);
      border:1px solid rgba(255,255,255,.10);
      backdrop-filter:blur(12px);
    }

    .dash-mini-card small{
      display:block;
      color:rgba(255,255,255,.72);
      font-weight:800;
      text-transform:uppercase;
      margin-bottom:6px;
      letter-spacing:.03em;
      font-size:.72rem;
    }

    .dash-mini-card strong{
      display:block;
      color:#fff;
      font-size:1.15rem;
      line-height:1.15;
      font-weight:900;
    }

    .dash-card{
      position:relative;
      border-radius:var(--dash-radius-xl);
      background:rgba(255,255,255,.96);
      border:1px solid rgba(219,228,240,.95);
      box-shadow:var(--dash-shadow);
      overflow:hidden;
      margin-bottom:24px;
    }

    .dash-card::before{
      content:"";
      position:absolute;
      top:0;
      left:0;
      width:100%;
      height:5px;
      background:linear-gradient(90deg, var(--dash-primary), var(--dash-primary-2), var(--dash-success));
    }

    .dash-card-body{
      padding:24px;
    }

    .dash-card-title{
      margin:0 0 6px;
      color:var(--dash-dark);
      font-weight:900;
      font-size:1.25rem;
      letter-spacing:-.03em;
    }

    .dash-card-subtitle{
      margin:0;
      color:var(--dash-muted);
      font-size:.95rem;
    }

    .dash-filter-wrap{
      margin-top:22px;
      display:flex;
      flex-wrap:wrap;
      gap:10px;
    }

    .dash-filter-btn{
      border:none;
      border-radius:999px;
      padding:11px 16px;
      background:rgba(255,255,255,.10);
      color:#fff;
      font-weight:800;
      display:inline-flex;
      align-items:center;
      gap:8px;
      transition:all .18s ease;
      border:1px solid rgba(255,255,255,.10);
      box-shadow:none;
    }

    .dash-filter-btn:hover{
      transform:translateY(-1px);
      background:rgba(255,255,255,.16);
    }

    .dash-filter-btn.active{
      background:#fff;
      color:var(--dash-primary);
      box-shadow:0 12px 24px rgba(0,0,0,.14);
    }

    .dash-layout{
      display:grid;
      grid-template-columns: minmax(0, 1.2fr) minmax(360px, .8fr);
      gap:24px;
      align-items:stretch;
    }

    .dash-map-shell{
      height:100%;
      min-height:700px;
    }

    .dash-map-head{
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:12px;
      flex-wrap:wrap;
      margin-bottom:18px;
    }

    .dash-chip{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:8px 12px;
      border-radius:999px;
      background:rgba(37,99,235,.10);
      color:var(--dash-primary);
      font-size:.78rem;
      font-weight:800;
      border:1px solid rgba(37,99,235,.12);
    }

    .dash-map-frame{
      position:relative;
      border-radius:22px;
      border:1px solid #edf3fa;
      background:
        radial-gradient(circle at top right, rgba(37,99,235,.05), transparent 20%),
        linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
      box-shadow:var(--dash-shadow-soft);
      min-height:610px;
      overflow:hidden;
      padding:18px;
    }

    .dash-map-inner{
      width:100%;
      height:100%;
      min-height:570px;
      border-radius:18px;
      overflow:hidden;
      background:#fff;
    }

    .dash-metrics-shell{
      height:100%;
      min-height:700px;
    }

    .dash-metrics-head{
      display:flex;
      justify-content:space-between;
      align-items:flex-end;
      gap:12px;
      flex-wrap:wrap;
      margin-bottom:18px;
    }

    .dash-pill{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding:9px 14px;
      border-radius:999px;
      background:linear-gradient(135deg, rgba(37,99,235,.10), rgba(79,70,229,.10));
      color:var(--dash-primary);
      font-size:.82rem;
      font-weight:800;
    }

    .dash-kpi-grid{
      display:grid;
      grid-template-columns:repeat(2, minmax(0,1fr));
      gap:16px;
      margin-bottom:18px;
    }

    .dash-kpi-box,
    .dash-donut-box{
      border-radius:22px;
      padding:18px;
      background:linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
      border:1px solid #edf3fa;
      box-shadow:var(--dash-shadow-soft);
      min-height:220px;
      position:relative;
      overflow:hidden;
    }

    .dash-kpi-box::after,
    .dash-donut-box::after{
      content:"";
      position:absolute;
      top:-80px;
      right:-80px;
      width:160px;
      height:160px;
      border-radius:50%;
      background:radial-gradient(circle, rgba(37,99,235,.08) 0%, rgba(37,99,235,0) 70%);
      pointer-events:none;
    }

    .dash-kpi-head,
    .dash-donut-head{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:10px;
      margin-bottom:14px;
      font-weight:900;
      color:var(--dash-dark);
      font-size:.95rem;
    }

    .dash-kpi-head span,
    .dash-donut-head span{
      display:inline-flex;
      align-items:center;
      gap:8px;
    }

    .dash-chart{
      width:100%;
      min-height:150px;
    }

    .dash-donut-row{
      display:grid;
      grid-template-columns:1fr;
      gap:16px;
    }

    .dash-badge-mini{
      width:24px;
      height:24px;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      border-radius:999px;
      background:linear-gradient(135deg, rgba(37,99,235,.15), rgba(79,70,229,.15));
      color:var(--dash-primary);
      font-size:.72rem;
      font-weight:900;
    }

    @media (max-width: 1400px){
      .dash-layout{
        grid-template-columns:1fr;
      }

      .dash-map-shell,
      .dash-metrics-shell{
        min-height:auto;
      }
    }

    @media (max-width: 991.98px){
      .dash-hero{
        padding:24px;
      }

      .dash-card-body{
        padding:18px;
      }

      .dash-kpi-grid{
        grid-template-columns:1fr;
      }

      .dash-hero-mini{
        grid-template-columns:repeat(2, minmax(120px,1fr));
        width:100%;
      }

      .dash-map-frame{
        min-height:500px;
      }

      .dash-map-inner{
        min-height:460px;
      }
    }

    @media (max-width: 575.98px){
      .dash-filter-wrap{
        display:grid;
        grid-template-columns:1fr 1fr;
      }

      .dash-filter-btn{
        justify-content:center;
        width:100%;
      }

      .dash-hero-mini{
        grid-template-columns:1fr 1fr;
      }

      .dash-title{
        font-size:1.65rem;
      }
    }
    .dash-chart{
  width:100%;
  min-height:150px;
  height:150px;
  display:block;
}

.dash-chart svg{
  overflow: visible;
}

.dash-kpi-fallback{
  height:150px;
  display:flex;
  align-items:center;
  justify-content:center;
  flex-direction:column;
  text-align:center;
}

.dash-kpi-fallback-value{
  font-size:2.1rem;
  font-weight:900;
  line-height:1;
  color:var(--dash-primary);
  margin-bottom:8px;
}

.dash-kpi-fallback-label{
  font-size:.9rem;
  font-weight:700;
  color:var(--dash-muted);
}
  </style>
</head>

<body>
<main class="main" id="top">
  <?php include './admin/include/navbar.php'; ?>
  <?php include './admin/include/header.php'; ?>

  <div class="content">
    <div class="dash-page-wrap">
      <div class="col-12 col-xxl-11 mx-auto">

        <!-- HERO -->
        <div class="dash-hero">
          <div class="dash-badge">
            <i class="bi bi-bar-chart-line-fill"></i>
            Panel estratégico nacional
          </div>

          <div class="dash-hero-head">
            <div class="dash-hero-left">
              <?php if (!empty($logo)): ?>
                <img src="<?= htmlspecialchars($logo) ?>" class="dash-top-logo" alt="Logo del proyecto">
              <?php endif; ?>

              <div>
                <h1 class="dash-title">Dashboard <?= htmlspecialchars($nombreProyecto) ?></h1>
                <p class="dash-subtitle">
                  Visualización Colombia • KPIs ejecutivos • Distribución operativa por mapa, mesas y candidatos.
                </p>
              </div>
            </div>

            <div class="dash-hero-mini">
              <div class="dash-mini-card">
                <small>Total CPS</small>
                <strong><?= (int)$cps_total ?></strong>
              </div>
              <div class="dash-mini-card">
                <small>Colaboradores</small>
                <strong><?= (int)$inscritos_total ?></strong>
              </div>
              <div class="dash-mini-card">
                <small>CPS en mesa</small>
                <strong><?= (int)$cps_validados_mesa ?></strong>
              </div>
              <div class="dash-mini-card">
                <small>Líderes en mesa</small>
                <strong><?= (int)$lideres_validados_mesa ?></strong>
              </div>
            </div>
          </div>

          <div class="dash-filter-wrap" id="mapFilterButtons">
            <button type="button"
              class="dash-filter-btn <?= $tipoMapa==='colaboradores' ? 'active' : '' ?>"
              data-tipo="colaboradores">
              <i class="bi bi-people-fill"></i> Colaboradores
            </button>

            <button type="button"
              class="dash-filter-btn <?= $tipoMapa==='lideres' ? 'active' : '' ?>"
              data-tipo="lideres">
              <i class="bi bi-person-badge-fill"></i> Mesas Validadas CPS
            </button>

            <button type="button"
              class="dash-filter-btn <?= $tipoMapa==='reuniones' ? 'active' : '' ?>"
              data-tipo="reuniones">
              <i class="bi bi-calendar-event-fill"></i> Mesas Validadas
            </button>

            <button type="button"
              class="dash-filter-btn <?= $tipoMapa==='candidatos' ? 'active' : '' ?>"
              data-tipo="candidatos">
              <i class="bi bi-megaphone-fill"></i> Candidatos
            </button>
          </div>
        </div>

        <!-- LAYOUT -->
        <div class="dash-layout">

          <!-- MAPA -->
          <div class="dash-card dash-map-shell">
            <div class="dash-card-body">
              <div class="dash-map-head">
                <div>
                  <h3 class="dash-card-title">Mapa interactivo de Colombia</h3>
                  <p class="dash-card-subtitle">Explora la distribución geográfica según el filtro seleccionado.</p>
                </div>
                <span class="dash-chip">
                  <i class="bi bi-geo-alt-fill"></i>
                  Vista: <?= htmlspecialchars(ucfirst($tipoMapa)) ?>
                </span>
              </div>

              <div class="dash-map-frame">
                <div class="dash-map-inner">
                  <div class="cuerpoMapa w-100 h-100">
                    <div class="santander munis w-100 h-100" id="mapContainer">
                      <?php $_GET['tipo'] = $tipoMapa; require $mapa; ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- MÉTRICAS -->
          <div class="dash-card dash-metrics-shell">
            <div class="dash-card-body">
              <div class="dash-metrics-head">
                <div>
                  <h3 class="dash-card-title">Métricas y distribución</h3>
                  <p class="dash-card-subtitle">KPIs principales y gráficas de comportamiento del tablero.</p>
                </div>
                <span class="dash-pill">
                  <i class="bi bi-graph-up-arrow"></i>
                  Seguimiento ejecutivo
                </span>
              </div>

              <div class="dash-kpi-grid">
                <div class="dash-kpi-box">
                  <div class="dash-kpi-head">
                    <span><i class="bi bi-briefcase-fill"></i> Total CPS</span>
                  </div>
                  <div class="dash-chart" id="chartVisitas"></div>
                </div>

                <div class="dash-kpi-box">
                  <div class="dash-kpi-head">
                    <span><i class="bi bi-people-fill"></i> Colaboradores</span>
                  </div>
                  <div class="dash-chart" id="chartColaboradores"></div>
                </div>

                <div class="dash-kpi-box">
                  <div class="dash-kpi-head">
                    <span><i class="bi bi-check2-square"></i> CPS validados en mesa</span>
                  </div>
                  <div class="dash-chart" id="chartReuniones"></div>
                </div>

                <div class="dash-kpi-box">
                  <div class="dash-kpi-head">
                    <span><i class="bi bi-person-check-fill"></i> Líderes validados en mesa</span>
                  </div>
                  <div class="dash-chart" id="chartLideres"></div>
                </div>
              </div>

              <div class="dash-donut-row">
                <div class="dash-donut-box">
                  <div class="dash-donut-head">
                    <span><span class="dash-badge-mini">A</span> Distribución Colaboradores</span>
                  </div>
                  <div class="dash-chart" id="chartDonutA"></div>
                </div>

                <div class="dash-donut-box">
                  <div class="dash-donut-head">
                    <span><span class="dash-badge-mini">B</span> Distribución Candidatos</span>
                  </div>
                  <div class="dash-chart" id="chartDonutB"></div>
                </div>

                <div class="dash-donut-box">
                  <div class="dash-donut-head">
                    <span><span class="dash-badge-mini">C</span> Distribución Reuniones</span>
                  </div>
                  <div class="dash-chart" id="chartDonutC"></div>
                </div>
              </div>

            </div>
          </div>

        </div>

      </div>
    </div>
  </div>
</main>

<?php include './admin/include/footer.php'; ?>
<?php include 'admin/include/gerenic_script.php'; ?>
<?php include 'admin/include/scriptsgober360.php'; ?>

<script src="assets/js/plugins/apexcharts.min.js"></script>
<script src="admin/js/dashboard.js"></script>
<script src="admin/js/dashboard-graficos.js"></script>

<script>
  window.DASHBOARD_DATA = {
    visitas: <?= (int)$cps_total ?>,
    colaboradores: <?= (int)$inscritos_total ?>,
    reuniones: <?= (int)$cps_validados_mesa ?>,
    mesascpsvalidadas: <?= (int)$cps_validados_mesa ?>,
    lideres: <?= (int)$lideres_validados_mesa ?>,
    contratistas_total: <?= (int)$contratistas_total ?>
  };

  function renderKpiFallback() {
    const fallbackMap = [
      { id: 'chartVisitas', value: window.DASHBOARD_DATA.visitas, label: 'Total CPS' },
      { id: 'chartColaboradores', value: window.DASHBOARD_DATA.colaboradores, label: 'Colaboradores' },
      { id: 'chartReuniones', value: window.DASHBOARD_DATA.reuniones, label: 'CPS validados' },
      { id: 'chartLideres', value: window.DASHBOARD_DATA.lideres, label: 'Líderes validados' }
    ];

    fallbackMap.forEach(item => {
      const el = document.getElementById(item.id);
      if (!el) return;

      if (el.dataset.rendered === '1') return;

      el.innerHTML = `
        <div class="dash-kpi-fallback">
          <div class="dash-kpi-fallback-value">${item.value}</div>
          <div class="dash-kpi-fallback-label">${item.label}</div>
        </div>
      `;
    });
  }

  function initDashboardKpisSafe() {
    try {
      if (
        typeof ApexCharts !== 'undefined' &&
        typeof DashboardGraficos !== 'undefined' &&
        typeof DashboardGraficos.initKpis === 'function'
      ) {
        DashboardGraficos.initKpis(window.DASHBOARD_DATA);

        ['chartVisitas','chartColaboradores','chartReuniones','chartLideres'].forEach(id => {
          const el = document.getElementById(id);
          if (el) el.dataset.rendered = '1';
        });

        console.log('KPIs renderizados correctamente');
      } else {
        console.warn('No se pudo inicializar DashboardGraficos; usando fallback visual.');
        renderKpiFallback();
      }
    } catch (error) {
      console.error('Error inicializando KPIs:', error);
      renderKpiFallback();
    }
  }

  window.addEventListener('load', function () {
    setTimeout(initDashboardKpisSafe, 250);
    setTimeout(() => window.dispatchEvent(new Event('resize')), 500);
    setTimeout(() => window.dispatchEvent(new Event('resize')), 1000);
  });

  console.log('DASHBOARD_DATA:', window.DASHBOARD_DATA);
</script>

<script>
  // Filtro de mapa
  document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('#mapFilterButtons .dash-filter-btn');

    buttons.forEach(btn => {
      btn.addEventListener('click', () => {
        const tipo = btn.dataset.tipo;
        const url = new URL(window.location.href);
        url.searchParams.set('tipo', tipo);
        window.location.href = url.toString();
      });
    });

    setTimeout(() => window.dispatchEvent(new Event('resize')), 250);
    setTimeout(() => window.dispatchEvent(new Event('resize')), 900);
  });
</script>

<script>
  // Donuts
  if (typeof loadChartData === 'function') {
    loadChartData();
  }
</script>

</body>
</html>