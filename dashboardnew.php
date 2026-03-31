<?php
include './admin/include/head.php';

require_once './admin/include/generic_classes.php';
include './admin/db/colores.php';
include './admin/classes/Main.php';
include './admin/include/menu_movil_vistas.php';

// ===============================
// PERMISOS
// ===============================
$permissions = [
  'view'   => SessionData::getPermission(70),
  'create' => SessionData::getPermission(71),
  'edit'   => SessionData::getPermission(72),
];

if (!$permissions['view']) {
  require_once 'permiso_denegado.php';
  exit;
}

// ===============================
// CONFIG GENERAL
// ===============================
$config = Util::getInformacionConfiguracion();
$nombreProyecto = $config[0]['nombre_proyecto'] ?? 'Panel Estratégico';
$logo = $config[0]['logo'] ?? '';

$totalBeneficiarios = 0;
$totalSecretarias   = 0;
$totalMesActual     = 0;

$secretariasData = [];
$mesesLabels = [];
$mesesValues = [];

function nombreMesEs($numeroMes)
{
    $meses = [
        1 => 'Enero',
        2 => 'Febrero',
        3 => 'Marzo',
        4 => 'Abril',
        5 => 'Mayo',
        6 => 'Junio',
        7 => 'Julio',
        8 => 'Agosto',
        9 => 'Septiembre',
        10 => 'Octubre',
        11 => 'Noviembre',
        12 => 'Diciembre'
    ];

    return $meses[(int)$numeroMes] ?? '';
}

try {
    $db  = new DbConection();
    $pdo = $db->openConect();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $totalBeneficiarios = (int)$pdo->query("
        SELECT COUNT(*) AS total
        FROM tbl_beneficiarios_entrega
    ")->fetch(PDO::FETCH_ASSOC)['total'];

    $totalSecretarias = (int)$pdo->query("
        SELECT COUNT(DISTINCT secretaria_entrega) AS total
        FROM tbl_beneficiarios_entrega
        WHERE secretaria_entrega IS NOT NULL
          AND secretaria_entrega <> ''
    ")->fetch(PDO::FETCH_ASSOC)['total'];

    $totalMesActual = (int)$pdo->query("
        SELECT COUNT(*) AS total
        FROM tbl_beneficiarios_entrega
        WHERE YEAR(dtcreate) = YEAR(CURDATE())
          AND MONTH(dtcreate) = MONTH(CURDATE())
    ")->fetch(PDO::FETCH_ASSOC)['total'];

    // Mini gráficos por secretaría
    $stmtSecretarias = $pdo->query("
        SELECT 
            secretaria_entrega AS secretaria,
            COUNT(*) AS total
        FROM tbl_beneficiarios_entrega
        WHERE secretaria_entrega IS NOT NULL
          AND secretaria_entrega <> ''
        GROUP BY secretaria_entrega
        ORDER BY secretaria_entrega ASC
    ");
    $rowsSecretarias = $stmtSecretarias->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rowsSecretarias as $row) {
        $secretaria = trim((string)$row['secretaria']);
        $total = (int)$row['total'];

        $stmtSerie = $pdo->prepare("
            SELECT 
                YEAR(dtcreate) AS anio,
                MONTH(dtcreate) AS mes,
                COUNT(*) AS total
            FROM tbl_beneficiarios_entrega
            WHERE secretaria_entrega = :secretaria
            GROUP BY YEAR(dtcreate), MONTH(dtcreate)
            ORDER BY YEAR(dtcreate), MONTH(dtcreate)
        ");
        $stmtSerie->execute([':secretaria' => $secretaria]);
        $serieRows = $stmtSerie->fetchAll(PDO::FETCH_ASSOC);

        $serieLabels = [];
        $serieValues = [];

        foreach ($serieRows as $srow) {
            $serieLabels[] = nombreMesEs($srow['mes']) . ' ' . $srow['anio'];
            $serieValues[] = (int)$srow['total'];
        }

        $secretariasData[] = [
            'secretaria' => $secretaria,
            'total'      => $total,
            'labels'     => $serieLabels,
            'values'     => $serieValues
        ];
    }

    // Gráfico grande: meses vs registros
    $stmtMeses = $pdo->query("
        SELECT 
            YEAR(dtcreate) AS anio,
            MONTH(dtcreate) AS mes,
            COUNT(*) AS total
        FROM tbl_beneficiarios_entrega
        GROUP BY YEAR(dtcreate), MONTH(dtcreate)
        ORDER BY YEAR(dtcreate), MONTH(dtcreate)
    ");
    $rowsMeses = $stmtMeses->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rowsMeses as $row) {
        $mesesLabels[] = nombreMesEs($row['mes']) . ' ' . $row['anio'];
        $mesesValues[] = (int)$row['total'];
    }

    $db->closeConect();

} catch (PDOException $e) {
    error_log('Error dashboard beneficiarios: ' . $e->getMessage());
}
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
      --dash-dark:#0f172a;
      --dash-muted:#64748b;
      --dash-shadow:0 20px 55px rgba(15,23,42,.09);
      --dash-shadow-strong:0 30px 80px rgba(15,23,42,.18);
      --dash-radius-xl:30px;
    }

    body{
      background:
        radial-gradient(circle at top left, rgba(37,99,235,.06), transparent 20%),
        radial-gradient(circle at bottom right, rgba(16,185,129,.05), transparent 22%),
        linear-gradient(180deg, #f7fbff 0%, #f4f8ff 100%);
    }

    .dash-page-wrap{ padding-bottom:30px; }

    .dash-hero{
      position:relative;
      overflow:hidden;
      border-radius:32px;
      padding:32px;
      background:
        radial-gradient(circle at top right, rgba(96,165,250,.22), transparent 26%),
        radial-gradient(circle at bottom left, rgba(16,185,129,.16), transparent 26%),
        linear-gradient(135deg, #0b1220 0%, #162033 48%, #1d2b46 100%);
      color:#fff;
      box-shadow:var(--dash-shadow-strong);
      border:1px solid rgba(255,255,255,.08);
      margin-bottom:24px;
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
      grid-template-columns:repeat(3, minmax(140px,1fr));
      gap:12px;
      min-width:420px;
    }

    .dash-mini-card-top{
      border-radius:18px;
      padding:14px;
      background:rgba(255,255,255,.10);
      border:1px solid rgba(255,255,255,.10);
      backdrop-filter:blur(12px);
    }

    .dash-mini-card-top small{
      display:block;
      color:rgba(255,255,255,.72);
      font-weight:800;
      text-transform:uppercase;
      margin-bottom:6px;
      letter-spacing:.03em;
      font-size:.72rem;
    }

    .dash-mini-card-top strong{
      display:block;
      color:#fff;
      font-size:1.2rem;
      line-height:1.15;
      font-weight:900;
    }

    .dash-grid-secretarias{
      display:grid;
      grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));
      gap:18px;
      margin-bottom:24px;
    }

    .dash-secretaria-card,
    .dash-big-card{
      position:relative;
      border-radius:var(--dash-radius-xl);
      background:rgba(255,255,255,.96);
      border:1px solid rgba(219,228,240,.95);
      box-shadow:var(--dash-shadow);
      overflow:hidden;
    }

    .dash-secretaria-card::before,
    .dash-big-card::before{
      content:"";
      position:absolute;
      top:0;
      left:0;
      width:100%;
      height:5px;
      background:linear-gradient(90deg, #2563eb, #4f46e5, #10b981);
    }

    .dash-card-body{
      padding:22px;
    }

    .dash-secretaria-title{
      margin:0 0 6px;
      font-size:1rem;
      font-weight:900;
      color:#0f172a;
      line-height:1.3;
    }

    .dash-secretaria-total{
      margin:0 0 12px;
      font-size:1.7rem;
      font-weight:900;
      color:#2563eb;
      line-height:1;
    }

    .dash-secretaria-sub{
      margin:0 0 12px;
      color:#64748b;
      font-size:.88rem;
      font-weight:700;
    }

    .dash-mini-chart{
      width:100%;
      min-height:150px;
      height:150px;
    }

    .dash-big-title{
      margin:0 0 6px;
      color:#0f172a;
      font-weight:900;
      font-size:1.25rem;
      letter-spacing:-.03em;
    }

    .dash-big-subtitle{
      margin:0 0 18px;
      color:#64748b;
      font-size:.95rem;
    }

    .dash-big-chart{
      width:100%;
      min-height:420px;
      height:420px;
      display:block;
    }

    .dash-empty-chart{
      min-height:420px;
      border:1px dashed #cbd5e1;
      border-radius:18px;
      display:flex;
      align-items:center;
      justify-content:center;
      flex-direction:column;
      gap:10px;
      background:linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
      text-align:center;
      color:#64748b;
    }

    .dash-empty-chart-icon{
      width:64px;
      height:64px;
      border-radius:18px;
      display:flex;
      align-items:center;
      justify-content:center;
      background:rgba(37,99,235,.08);
      color:#2563eb;
      font-size:1.5rem;
    }

    .dash-empty-chart strong{
      color:#0f172a;
      font-size:1.05rem;
    }

    .dash-apex-missing{
      min-height:150px;
      display:flex;
      align-items:center;
      justify-content:center;
      text-align:center;
      color:#dc2626;
      font-weight:800;
      border:1px dashed #fecaca;
      background:#fff5f5;
      border-radius:14px;
      padding:14px;
    }

    @media (max-width: 1200px){
      .dash-hero-mini{
        grid-template-columns:repeat(2, minmax(140px,1fr));
        min-width:unset;
        width:100%;
      }
    }

    @media (max-width: 991.98px){
      .dash-hero{ padding:24px; }
      .dash-card-body{ padding:18px; }
      .dash-big-chart{ min-height:340px; height:340px; }
    }

    @media (max-width: 575.98px){
      .dash-hero-mini{
        grid-template-columns:1fr;
      }
      .dash-title{
        font-size:1.7rem;
      }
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

        <div class="dash-hero">
          <div class="dash-badge">
            <i class="bi bi-bar-chart-line"></i>
            Dashboard de beneficiarios
          </div>

          <div class="dash-hero-head">
            <div class="dash-hero-left">
              <?php if (!empty($logo)) : ?>
                <img src="<?= htmlspecialchars($logo) ?>" alt="Logo" class="dash-top-logo">
              <?php endif; ?>

              <div>
                <h1 class="dash-title">Panel estadístico de beneficiarios</h1>
                <p class="dash-subtitle">
                  Visualiza mini gráficos por secretaría y el comportamiento mensual de registros ingresados.
                </p>
              </div>
            </div>

            <div class="dash-hero-mini">
              <div class="dash-mini-card-top">
                <small>Total registros</small>
                <strong><?= number_format($totalBeneficiarios, 0, ',', '.') ?></strong>
              </div>

              <div class="dash-mini-card-top">
                <small>Secretarías</small>
                <strong><?= number_format($totalSecretarias, 0, ',', '.') ?></strong>
              </div>

              <div class="dash-mini-card-top">
                <small>Mes actual</small>
                <strong><?= number_format($totalMesActual, 0, ',', '.') ?></strong>
              </div>
            </div>
          </div>
        </div>

        <div class="dash-grid-secretarias">
          <?php foreach ($secretariasData as $index => $item): ?>
            <div class="dash-secretaria-card">
              <div class="dash-card-body">
                <h3 class="dash-secretaria-title"><?= htmlspecialchars($item['secretaria']) ?></h3>
                <div class="dash-secretaria-total"><?= number_format($item['total'], 0, ',', '.') ?></div>
                <p class="dash-secretaria-sub">Total de registros de esta secretaría</p>
                <div id="miniChartSecretaria<?= $index ?>" class="dash-mini-chart"></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="dash-big-card">
          <div class="dash-card-body">
            <h3 class="dash-big-title">Meses vs registros ingresados</h3>
            <p class="dash-big-subtitle">
              Comportamiento general de ingresos mensuales en el sistema.
            </p>

            <div id="chartMeses" class="dash-big-chart"></div>

            <div id="chartMesesFallback" class="dash-empty-chart" style="display:none;">
              <div class="dash-empty-chart-icon"><i class="bi bi-bar-chart-line"></i></div>
              <strong>No hay datos para graficar</strong>
              <span>Aún no existen registros mensuales en la tabla de beneficiarios.</span>
            </div>
          </div>
        </div>

      </div>
    </div>

    <?php include './admin/include/footer.php'; ?>
  </div>
</main>

<?php include 'admin/include/gerenic_script.php'; ?>
<?php include 'admin/include/scriptsgober360.php'; ?>

<script src="assets/js/plugins/apexcharts.min.js"></script>

<script>
(function () {
  'use strict';

  const secretariasData = <?= json_encode($secretariasData, JSON_UNESCAPED_UNICODE) ?>;
  const mesesLabels = <?= json_encode($mesesLabels, JSON_UNESCAPED_UNICODE) ?>;
  const mesesValues = <?= json_encode($mesesValues, JSON_UNESCAPED_UNICODE) ?>;

  document.addEventListener('DOMContentLoaded', function () {
    console.log('typeof ApexCharts =>', typeof ApexCharts);
    console.log('secretariasData =>', secretariasData);
    console.log('mesesLabels =>', mesesLabels);
    console.log('mesesValues =>', mesesValues);

    if (typeof ApexCharts === 'undefined') {
      console.error('ApexCharts no cargó. Revisa la ruta: assets/js/plugins/apexcharts.min.js');

      document.querySelectorAll('.dash-mini-chart').forEach(function(el) {
        el.innerHTML = '<div class="dash-apex-missing">ApexCharts no cargó.</div>';
      });

      const chartMesesEl = document.getElementById('chartMeses');
      if (chartMesesEl) {
        chartMesesEl.innerHTML = '<div class="dash-apex-missing" style="min-height:420px;">ApexCharts no cargó. Revisa la ruta del archivo JS.</div>';
      }
      return;
    }

    // MINI GRÁFICOS POR SECRETARÍA
    secretariasData.forEach(function(item, index) {
      const container = document.getElementById('miniChartSecretaria' + index);

      if (!container) {
        return;
      }

      if (!Array.isArray(item.values) || item.values.length === 0) {
        container.innerHTML = '<div style="display:flex;height:150px;align-items:center;justify-content:center;color:#64748b;font-weight:700;">Sin datos</div>';
        return;
      }

      const optionsMini = {
        chart: {
          type: 'area',
          height: 150,
          sparkline: { enabled: true },
          toolbar: { show: false }
        },
        series: [{
          name: 'Registros',
          data: item.values
        }],
        stroke: {
          curve: 'smooth',
          width: 3
        },
        fill: {
          type: 'gradient',
          gradient: {
            shadeIntensity: 1,
            opacityFrom: 0.35,
            opacityTo: 0.08
          }
        },
        tooltip: {
          x: {
            formatter: function(value, opts) {
              return item.labels[opts.dataPointIndex] || '';
            }
          },
          y: {
            formatter: function(val) {
              return val + ' registros';
            }
          }
        },
        colors: ['#2563eb']
      };

      container.innerHTML = '';
      new ApexCharts(container, optionsMini).render();
    });

    // GRÁFICO GRANDE
    const chartMesesEl = document.getElementById('chartMeses');
    const fallbackEl = document.getElementById('chartMesesFallback');

    if (!chartMesesEl) {
      return;
    }

    if (!Array.isArray(mesesLabels) || !Array.isArray(mesesValues) || mesesLabels.length === 0 || mesesValues.length === 0) {
      chartMesesEl.style.display = 'none';
      if (fallbackEl) fallbackEl.style.display = 'flex';
      return;
    }

    const optionsMeses = {
      chart: {
        type: 'bar',
        height: 420,
        toolbar: { show: false }
      },
      series: [{
        name: 'Registros',
        data: mesesValues
      }],
      xaxis: {
        categories: mesesLabels,
        labels: {
          rotate: -35,
          style: {
            fontSize: '12px'
          }
        }
      },
      yaxis: {
        min: 0,
        title: {
          text: 'Cantidad de registros'
        }
      },
      dataLabels: {
        enabled: true
      },
      plotOptions: {
        bar: {
          borderRadius: 8,
          columnWidth: '45%'
        }
      },
      grid: {
        borderColor: '#e5e7eb'
      },
      noData: {
        text: 'Sin datos'
      },
      tooltip: {
        y: {
          formatter: function(val) {
            return val + ' registros';
          }
        }
      },
      colors: ['#10b981']
    };

    chartMesesEl.innerHTML = '';
    new ApexCharts(chartMesesEl, optionsMeses).render();
  });
})();
</script>

</body>
</html>