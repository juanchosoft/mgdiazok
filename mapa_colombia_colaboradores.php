<?php
include './admin/include/head.php';

require_once './admin/include/generic_classes.php';
include './admin/classes/Colombia.php';
include './admin/classes/Ciudad.php';
require './admin/classes/Departamento.php';
include './admin/classes/Lideres.php';
include './admin/db/colores.php';
include './admin/classes/Main.php';

// Permisos
$permissions = [
  'view'   => SessionData::getPermission(20),
  'create' => SessionData::getPermission(21),
  'edit'   => SessionData::getPermission(22),
];
if (!$permissions['view']) {
  require_once 'permiso_denegado.php';
  exit;
}

// Data
$arr = Main::getDataMain(null);
$totalNacional = (int)($arr['output']['total_nacional_colaboradores'] ?? 0);
$lideres = $arr['output']['lideres'] ?? 0;

// Config proyecto
$config = Util::getInformacionConfiguracion();
$nombreProyecto = $config[0]['nombre_proyecto'] ?? '';
$logo = $config[0]['logo'] ?? '';
?>
<!DOCTYPE html>
<html lang="es" dir="ltr" data-navigation-type="default" data-navbar-horizontal-shape="default">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    html, body{ height:100%; }
    body{
      overflow:hidden;
      background:
        radial-gradient(1200px 800px at 20% 10%, rgba(37,99,235,.08), transparent 60%),
        radial-gradient(900px 700px at 90% 20%, rgba(34,197,94,.08), transparent 60%),
        radial-gradient(1000px 700px at 50% 95%, rgba(249,115,22,.08), transparent 60%),
        #f6f8fb;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    :root{
      --topOffset: 160px;
      --radius: 18px;
      --border: rgba(15,23,42,.10);
      --shadow: 0 18px 45px rgba(2,6,23,.12);
      --shadow-soft: 0 10px 28px rgba(2,6,23,.10);
      --glass: rgba(255,255,255,.72);
    }

    /* Layout full-height sin scroll */
    .dash-wrap{
      height: calc(100vh - var(--topOffset));
      padding: 12px 14px 10px;
      display:grid;
      grid-template-rows: auto 1fr;
      gap: 10px;
      min-height:0;
    }

    /* Header compacto */
    .page-head{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:12px;
      flex-wrap:wrap;
    }
    .page-title{
      display:flex;
      align-items:center;
      gap:12px;
      min-width:260px;
    }
    .page-title h2{
      margin:0;
      font-weight:950;
      font-size:1.55rem;
      line-height:1.1;
      letter-spacing:-.7px;
      color:#0f172a;
    }
    .page-title .sub{
      margin-top:3px;
      font-size:.9rem;
      color:#64748b;
      font-weight:700;
    }

    /* MAIN: mapa protagonista + panel lateral */
    .dash-main{
      min-height:0;
      display:grid;
      grid-template-columns: minmax(0, 1fr) 360px;
      gap:12px;
      align-items:stretch;
    }
    @media(max-width:1200px){
      body{ overflow:auto; } /* en tablet/móvil sí permitimos scroll */
      .dash-wrap{ height:auto; }
      .dash-main{ grid-template-columns: 1fr; grid-template-rows: 520px auto; }
    }

    /* Panel base */
    .panel{
      background: rgba(255,255,255,.86);
      border:1px solid rgba(15,23,42,.10);
      border-radius:var(--radius);
      box-shadow: var(--shadow);
      overflow:hidden;
      display:flex;
      flex-direction:column;
      min-height:0;
      position:relative;
      backdrop-filter: blur(10px);
    }

    /* Panel header */
    .panel-head{
      padding:10px 12px;
      border-bottom:1px solid rgba(0,0,0,.06);
      background: linear-gradient(180deg, rgba(255,255,255,.95), rgba(248,250,252,.9));
      display:flex;
      align-items:flex-start;
      justify-content:space-between;
      gap:10px;
    }
    .panel-title{
      margin:0;
      font-weight:950;
      font-size:.98rem;
      color:#0f172a;
      line-height:1.15;
    }
    .panel-sub{
      margin-top:2px;
      font-size:.82rem;
      color:#64748b;
      line-height:1.1;
      font-weight:800;
    }

    .panel-body{
      padding:10px;
      min-height:0;
      overflow:hidden;
      display:flex;
      flex-direction:column;
      gap:10px;
    }

    /* MAPA GRANDE */
    .map-panel{ z-index:2; }
    .map-body{ padding:8px; }
    .map-wrap{
      flex:1;
      min-height:0;
      border-radius:14px;
      border:1px solid rgba(0,0,0,.06);
      background: linear-gradient(180deg, #ffffff, #f8fafc);
      overflow:hidden;
      position:relative;
      display:flex;
      box-shadow: inset 0 0 0 1px rgba(2,6,23,.05);
    }
    .map-inner{
      width:100%;
      height:100%;
      padding:6px;
      display:flex;
      align-items:stretch;
      justify-content:stretch;
    }
    .map-inner svg{
      width:100% !important;
      height:100% !important;
      display:block;
      transform: translateZ(0);
      will-change: transform;
    }

    /* Leyenda flotante moderna */
    .leyenda-mapa{
      position:absolute;
      top:12px;
      right:12px;
      z-index:10;
      background: var(--glass);
      border: 1px solid rgba(2,6,23,.10);
      border-radius: 14px;
      padding: 10px 12px;
      box-shadow: var(--shadow-soft);
      backdrop-filter: blur(14px);
      font-size: .78rem;
      min-width: 190px;
    }
    .leyenda-mapa h6{
      margin:0 0 8px 0;
      font-weight:950;
      font-size:.82rem;
      color:#0f172a;
      letter-spacing:.2px;
    }
    .legend-row{ display:flex; align-items:center; justify-content:space-between; gap:10px; padding:3px 0; }
    .legend-left{ display:flex; align-items:center; gap:8px; }
    .swatch{
      width:12px;height:12px;border-radius:4px;
      box-shadow: 0 0 0 1px rgba(0,0,0,.12);
      flex: 0 0 12px;
    }

    /* Finger */
    #fingerClick{
      position:absolute;
      width:56px;
      top:50%;
      left:60%;
      z-index:9;
      pointer-events:none;
      animation: tapAnim 2s infinite;
      opacity:.9;
    }
    .hide-finger{ display:none !important; }
    @keyframes tapAnim{ 0%,100%{transform:scale(1);opacity:.8} 50%{transform:scale(.86);opacity:.5} }

    /* Hover glow municipios/departamentos */
    .mapaClick{
      transition: transform .14s ease, filter .14s ease, stroke-width .14s ease, opacity .14s ease;
      cursor:pointer;
      transform-origin:center;
    }
    .mapaClick:hover{
      stroke: rgba(0, 238, 255, 1) !important;
      stroke-width: 2px !important;
      filter: drop-shadow(0 14px 18px rgba(2,6,23,.18)) drop-shadow(0 0 18px rgba(0,238,255,.25));
    }

    /* Label flotante (tooltip pro) */
    .map-hover-label{
      position:absolute;
      z-index: 12;
      pointer-events:none;
      transform: translate(-50%, calc(-100% - 10px));
      padding: 8px 10px;
      border-radius: 12px;
      background: rgba(15,23,42,.88);
      color: #fff;
      border: 1px solid rgba(255,255,255,.12);
      box-shadow: 0 18px 40px rgba(2,6,23,.25);
      backdrop-filter: blur(8px);
      font-size: .78rem;
      font-weight: 900;
      letter-spacing: .2px;
      white-space: nowrap;
      opacity: 0;
      transition: opacity .12s ease, transform .12s ease;
    }
    .map-hover-label.show{
      opacity: 1;
      transform: translate(-50%, calc(-100% - 12px));
    }
    .map-hover-label .muted{
      display:block;
      font-size:.72rem;
      font-weight:700;
      opacity:.75;
      margin-top:2px;
      letter-spacing:.1px;
    }

    /* Panel lateral */
    .side-panel .panel-body{ overflow:auto; }
    @media(min-width:1200px){
      .side-panel .panel-body{ overflow:hidden; }
    }

    /* Filtro pills */
    .filter-box{
      border:1px solid rgba(0,0,0,.06);
      border-radius:16px;
      padding:10px;
      background: rgba(255,255,255,.92);
      box-shadow: var(--shadow-soft);
    }
    .filter-top{
      display:flex; align-items:flex-start; justify-content:space-between; gap:10px;
      margin-bottom:8px;
    }
    .filter-top h6{
      margin:0; font-weight:950; font-size:.95rem; color:#0f172a;
    }
    .filter-top small{ display:block; color:#64748b; font-size:.8rem; margin-top:2px; font-weight:700; }

    .pill-row{ display:flex; gap:8px; flex-wrap:wrap; }
    .pill{
      display:inline-flex; align-items:center; justify-content:center;
      padding:.38rem .75rem;
      border-radius:999px;
      font-size:.78rem;
      font-weight:950;
      border:1px solid rgba(0,0,0,.10);
      background:rgba(0,0,0,.03);
      cursor:pointer;
      user-select:none;
      transition:.14s ease;
      box-shadow: 0 8px 18px rgba(2,6,23,.08);
    }
    .pill:hover{ transform:translateY(-1px); box-shadow:0 14px 26px rgba(2,6,23,.12); }
    .pill-blue{ background:rgba(37,99,235,.12); color:#1d4ed8; border-color:rgba(37,99,235,.25); }
    .pill-green{ background:rgba(34,197,94,.14); color:#15803d; border-color:rgba(34,197,94,.25); }
    .pill-orange{ background:rgba(249,115,22,.14); color:#c2410c; border-color:rgba(249,115,22,.28); }
    .btn-check:checked + .pill-blue{ background:#1d4ed8; color:#fff; border-color:#1d4ed8; }
    .btn-check:checked + .pill-green{ background:#15803d; color:#fff; border-color:#15803d; }
    .btn-check:checked + .pill-orange{ background:#ea580c; color:#fff; border-color:#ea580c; }

    /* KPIs mini charts */
    .mini-grid{
      display:grid;
      grid-template-columns: 1fr 1fr;
      gap:10px;
    }
    .mini-card{
      border:1px solid rgba(0,0,0,.06);
      border-radius:16px;
      background: rgba(255,255,255,.92);
      box-shadow: var(--shadow-soft);
      overflow:hidden;
    }
    .mini-card .mini-head{
      padding:8px 10px;
      border-bottom:1px solid rgba(0,0,0,.06);
      background:linear-gradient(180deg, rgba(255,255,255,.95), rgba(248,250,252,.9));
      font-weight:950;
      font-size:.82rem;
      text-align:center;
      color:#0f172a;
    }
    .mini-card .mini-body{
      padding:6px 8px;
    }
    .mini-card .mini-body > div{
      height:150px !important;
    }

    /* Top 5 */
    .top5-card{
      border:1px solid rgba(0,0,0,.06);
      border-radius:16px;
      background: rgba(255,255,255,.92);
      box-shadow: var(--shadow-soft);
      overflow:hidden;
    }
    .top5-head{
      padding:10px 12px;
      border-bottom:1px solid rgba(0,0,0,.06);
      background:linear-gradient(180deg, rgba(255,255,255,.95), rgba(248,250,252,.9));
      display:flex;
      align-items:center;
      gap:8px;
      font-weight:950;
      color:#0f172a;
    }
    #top5Departamentos{ height: 260px; }

    /* ===== MODAL: slide-up + blur ===== */
    .modal-backdrop.show{ opacity: .55; }
    .modal .modal-dialog{
      transform: translateY(18px) scale(.985);
      opacity: 0;
      transition: transform .22s ease, opacity .22s ease;
    }
    .modal.show .modal-dialog{
      transform: translateY(0) scale(1);
      opacity: 1;
    }
    .modal-content{
      border-radius: 18px !important;
      background: linear-gradient(180deg, #ffffff, #f8fafc) !important;
      border: 1px solid rgba(2,6,23,.10) !important;
      box-shadow: 0 28px 70px rgba(2,6,23,.28) !important;
    }
    .modal-header{
      background: rgba(255,255,255,.92) !important;
      backdrop-filter: blur(10px);
    }
    .progress.progress-soft{
      height: 8px;
      border-radius: 999px;
      background: rgba(2,6,23,.06);
      overflow:hidden;
    }

    /* En iPad / tablet landscape, evita rarezas de scroll */
    @media (min-width: 768px) and (max-width: 1200px){
      .dash-main{ grid-template-columns: 1fr; grid-template-rows: 560px auto; }
    }
  </style>
</head>

<body>
<main class="main" id="top">
  <?php include './admin/include/navbar.php'; ?>
  <?php include './admin/include/header.php'; ?>

  <div class="content">
    <div class="dash-wrap">

      <!-- Header -->
      <div class="page-head">
        <div class="page-title">
          <?php if (!empty($logo)): ?>
            <img src="<?= htmlspecialchars($logo) ?>" alt="Logo" style="height:48px;" class="img-fluid rounded-3 shadow-sm">
          <?php endif; ?>
          <div>
            <h2>Mapa Nacional de Encuestas</h2>
            <div class="sub">Explora por departamento • click para ver detalle</div>
          </div>
        </div>
      </div>

      <!-- Main -->
      <div class="dash-main">

        <!-- MAPA (Protagonista) -->
        <div class="panel map-panel">
          <div class="panel-head">
            <div>
              <!-- ✅ Sin el título “Mapa Encuesta” -->
              <div class="panel-sub">
                <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                Click en un departamento para ver estadísticas
              </div>
            </div>
          </div>

          <div class="panel-body map-body">
            <div class="map-wrap" id="mapWrap">

              <img id="fingerClick" src="assets/img/admin/finger.png" alt="Interactivo">

              <!-- Label flotante -->
              <div id="mapHoverLabel" class="map-hover-label">
                DEPARTAMENTO
                <span class="muted">Click para ver detalle</span>
              </div>

              <div class="map-inner" id="mapaContainer">
                <?php include './admin/mapa_colombia_v2/mapa_index.php'; ?>
              </div>

              <div class="leyenda-mapa">
                <h6>Cantidad de Colaboradores</h6>

                <div class="legend-row">
                  <div class="legend-left">
                    <span class="swatch" style="background:#ffffff;border:1px solid rgba(0,0,0,.35)"></span>
                    <span>Sin datos</span>
                  </div>
                </div>

                <div class="legend-row">
                  <div class="legend-left">
                    <span class="swatch" style="background:#dc3545"></span>
                    <span>1 - 50</span>
                  </div>
                </div>

                <div class="legend-row">
                  <div class="legend-left">
                    <span class="swatch" style="background:#ffc107"></span>
                    <span>51 - 100</span>
                  </div>
                </div>

                <div class="legend-row">
                  <div class="legend-left">
                    <span class="swatch" style="background:#0d6efd"></span>
                    <span>101 - 150</span>
                  </div>
                </div>

                <div class="legend-row">
                  <div class="legend-left">
                    <span class="swatch" style="background:#198754"></span>
                    <span>151+</span>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>

        <!-- LATERAL -->
        <div class="panel side-panel">
          <div class="panel-head">
            <div>
              <h5 class="panel-title mb-0"><i class="bi bi-funnel-fill text-primary me-2"></i>Filtro</h5>
              <div class="panel-sub">Tipo de corporación</div>
            </div>
          </div>

          <div class="panel-body">

            <!-- Filtro pills -->
            <div class="filter-box">
              <div class="filter-top">
                <div>
                  <h6>Filtro de Corporación</h6>
                  <small>Selecciona qué visualizar</small>
                </div>
              </div>

              <div class="pill-row">
                <input type="radio" class="btn-check" name="filtroLideres" id="filtroTodos" value="todos" checked>
                <label class="pill pill-blue" for="filtroTodos"><i class="bi bi-grid-3x3-gap me-1"></i>Todos</label>

                <input type="radio" class="btn-check" name="filtroLideres" id="filtroSenado" value="senado">
                <label class="pill pill-green" for="filtroSenado"><i class="bi bi-check2-circle me-1"></i>Senado</label>

                <input type="radio" class="btn-check" name="filtroLideres" id="filtroCamara" value="camara">
                <label class="pill pill-orange" for="filtroCamara"><i class="bi bi-person-badge me-1"></i>Cámara</label>
              </div>
            </div>

            <!-- Mini charts -->
            <div class="mini-grid">
              <div class="mini-card">
                <div class="mini-head">Total Nacional</div>
                <div class="mini-body"><div id="chartTotalNacional"></div></div>
              </div>

              <div class="mini-card">
                <div class="mini-head">Total Senado</div>
                <div class="mini-body"><div id="chartSenado"></div></div>
              </div>

              <div class="mini-card">
                <div class="mini-head">Total Cámara</div>
                <div class="mini-body"><div id="chartCamara"></div></div>
              </div>

              <div class="mini-card">
                <div class="mini-head">Departamentos</div>
                <div class="mini-body"><div id="chartDepartamentos"></div></div>
              </div>
            </div>

            <!-- Top 5 -->
            <div class="top5-card">
              <div class="top5-head">
                <i class="bi bi-trophy-fill text-warning"></i>
                Top 5 Departamentos
              </div>
              <div style="padding:8px 10px;">
                <div id="top5Departamentos"></div>
              </div>
            </div>

          </div>
        </div>

      </div><!-- /dash-main -->

    </div><!-- /dash-wrap -->
  </div>
</main>

<!-- MODAL (misma estructura, pero ahora 100% blindado) -->
<div class="modal fade" id="modalDepartamento" tabindex="-1" aria-labelledby="modalDepartamentoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden bg-light">

      <div class="modal-header border-0 px-4 px-md-5 pt-4 pb-3 bg-white">
        <div class="w-100 position-relative text-center">
          <button type="button" class="btn-close position-absolute top-0 end-0 mt-1" data-bs-dismiss="modal" aria-label="Close"></button>

          <h4 id="modalDepartamentoLabel" class="fw-bold text-uppercase mb-1" style="letter-spacing:1.2px; color:#2c3e50;">
            SANTANDER
          </h4>

          <p class="text-muted small mb-0">Distribución</p>
        </div>
      </div>

      <div class="modal-body px-4 px-md-5 pt-0 pb-4">
        <div class="d-flex flex-column gap-3">

          <div class="estadistica-card">
            <div class="d-flex align-items-center mb-2">
              <div class="icon-stat me-3">
                <img src="assets/img/icons/senado/todosli.png" alt="Colaboradores">
              </div>
              <div class="flex-grow-1">
                <h6 class="mb-0 fw-semibold text-dark">Total de Colaboradores</h6>
                <small class="text-muted">Cantidad</small>
              </div>
              <div class="text-end">
                <h5 class="mb-0 fw-bold text-primary" style="font-size:25px" id="modalDepTotal">0</h5>
              </div>
            </div>
            <div class="progress progress-soft">
              <div class="progress-bar bg-gradient-primary" role="progressbar" style="width:100%"></div>
            </div>
          </div>

          <div class="estadistica-card">
            <div class="d-flex align-items-center mb-2">
              <div class="icon-stat me-3">
                <img src="assets/img/icons/senado/iconolider.png" alt="Líderes">
              </div>
              <div class="flex-grow-1">
                <h6 class="mb-0 fw-semibold text-dark">Total de Líderes</h6>
                <small class="text-muted">Cantidad</small>
              </div>
              <div class="text-end">
                <h5 class="mb-0 fw-bold text-secondary" style="font-size:25px" id="modalDepLideres">0</h5>
              </div>
            </div>
            <div class="progress progress-soft">
              <div class="progress-bar bg-gradient-secondary" id="modalProgressLideres" role="progressbar" style="width:0%"></div>
            </div>
          </div>

          <div class="estadistica-card">
            <div class="d-flex align-items-center mb-2">
              <div class="icon-stat me-3" style="background: linear-gradient(135deg, #2563eb, #1e40af);">
                <img src="assets/img/icons/senado/senado.png" alt="Senado">
              </div>
              <div class="flex-grow-1">
                <h6 class="mb-0 fw-semibold text-dark">Senado</h6>
                <small class="text-muted">Porcentaje</small>
              </div>
              <div class="text-end">
                <h5 class="mb-0 fw-bold text-success" style="font-size:25px" id="modalDepSenado">0</h5>
                <small class="text-muted fw-semibold" style="font-size:15px" id="modalPorcentajeSenado">0%</small>
              </div>
            </div>
            <div class="progress progress-soft">
              <div class="progress-bar bg-gradient-success" id="modalProgressSenado" role="progressbar" style="width:0%"></div>
            </div>
          </div>

          <div class="estadistica-card">
            <div class="d-flex align-items-center mb-2">
              <div class="icon-stat me-3" style="background: linear-gradient(135deg, #2563eb, #1e40af);">
                <img src="assets/img/icons/senado/camara.png" alt="Cámara">
              </div>
              <div class="flex-grow-1">
                <h6 class="mb-0 fw-semibold text-dark">Cámara de Representantes</h6>
                <small class="text-muted">Porcentaje</small>
              </div>
              <div class="text-end">
                <h5 class="mb-0 fw-bold text-danger" style="font-size:25px" id="modalDepCamara">0</h5>
                <small class="text-muted fw-semibold" style="font-size:15px" id="modalPorcentajeCamara">0%</small>
              </div>
            </div>
            <div class="progress progress-soft">
              <div class="progress-bar bg-gradient-danger" id="modalProgressCamara" role="progressbar" style="width:0%"></div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'admin/include/gerenic_script.php'; ?>

<!-- ✅ OJO: Bootstrap bundle debe estar disponible (modal) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/vendor-all.min.js"></script>
<script src="assets/js/pcoded.min.js"></script>
<script src="vendors/echarts/echarts.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
  const TOTAL_NACIONAL_COLABORADORES = <?= (int)$totalNacional ?>;
</script>

<!-- Tu JS original (no lo rompo) -->
<script src="admin/js/mapa_nacional_lideres.js"></script>
<?php include 'admin/include/scriptsgober360.php'; ?>

<script>
/* ✅ Offset dinámico real */
(function(){
  function calcOffset(){
    const nav = document.querySelector('.navbar, nav.navbar');
    const hdr = document.querySelector('header, .page-header, .header, .navbar-top');
    const extra = 24;
    const offset = (nav?.offsetHeight || 0) + (hdr?.offsetHeight || 0) + extra;
    document.documentElement.style.setProperty('--topOffset', offset + 'px');
  }
  window.__calcOffset = calcOffset;
  window.addEventListener('resize', calcOffset);
  calcOffset();
})();

/* ✅ Reflow fuerte del mapa (iPad/Safari friendly) */
function forceMapReflow(){
  const mapRoot = document.getElementById('mapaContainer');
  if(!mapRoot) return;

  if (typeof window.__calcOffset === 'function') window.__calcOffset();
  window.dispatchEvent(new Event('resize'));

  const svg = mapRoot.querySelector('svg');
  if(svg){
    svg.style.display = 'none';
    void svg.offsetHeight; // reflow
    svg.style.display = '';
  }
}

/* ✅ Hover label flotante + click modal blindado */
document.addEventListener('DOMContentLoaded', () => {
  if (typeof bootstrap === 'undefined') {
    console.warn('Bootstrap no está disponible. Revisa orden de scripts.');
    return;
  }

  const modalEl = document.getElementById('modalDepartamento');
  if (!modalEl) {
    console.warn('No existe #modalDepartamento');
    return;
  }

  const modal = bootstrap.Modal.getOrCreateInstance(modalEl, { backdrop: true, keyboard: true });

  // Tooltips
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));

  // ✅ Al cerrar modal: limpiar + reflow mapa (siempre queda bien)
  modalEl.addEventListener('hidden.bs.modal', () => {
    document.body.classList.remove('modal-open');
    document.body.style.removeProperty('overflow');
    document.body.style.removeProperty('padding-right');
    document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());

    setTimeout(forceMapReflow, 30);
    setTimeout(forceMapReflow, 220);
    setTimeout(forceMapReflow, 700);
  });

  const finger = document.getElementById('fingerClick');
  const hideFinger = () => finger && finger.classList.add('hide-finger');

  const label = document.getElementById('mapHoverLabel');
  const wrap  = document.getElementById('mapWrap');
  const mapRoot = document.getElementById('mapaContainer');

  function setLabelText(name){
    if(!label) return;
    const title = (name || 'DEPARTAMENTO').toString().trim();
    label.firstChild && (label.firstChild.textContent = title.toUpperCase());
  }

  function showLabel(x, y){
    if(!label || !wrap) return;
    const rect = wrap.getBoundingClientRect();
    label.style.left = (x - rect.left) + 'px';
    label.style.top  = (y - rect.top) + 'px';
    label.classList.add('show');
  }

  function hideLabel(){
    if(!label) return;
    label.classList.remove('show');
  }

  // Hover label (mousemove dentro del mapa)
  document.addEventListener('mousemove', (e) => {
    if(!mapRoot || !wrap || !label) return;
    if(!mapRoot.contains(e.target)) { hideLabel(); return; }

    const node = e.target.closest('.mapaClick, path, g');
    if(!node) { hideLabel(); return; }

    // Intenta leer nombre del departamento desde atributos típicos
    const name =
      node.getAttribute('data-nombre') ||
      node.getAttribute('data-departamento') ||
      node.getAttribute('title') ||
      node.getAttribute('name') ||
      node.getAttribute('id') ||
      'Departamento';

    setLabelText(name);
    showLabel(e.clientX, e.clientY);
  }, { passive: true });

  // Cuando sale del contenedor, ocultar label
  wrap && wrap.addEventListener('mouseleave', hideLabel);

  // ✅ CLICK: abre modal SIEMPRE (sin depender del JS externo)
  document.addEventListener('click', async (e) => {
    if(!mapRoot || !mapRoot.contains(e.target)) return;

    const node = e.target.closest('.mapaClick, path, g');
    if(!node) return;

    e.preventDefault();
    hideFinger();

    const depId =
      node.getAttribute('data-dep') ||
      node.getAttribute('data-id') ||
      node.getAttribute('id') ||
      '';

    const depNombre =
      node.getAttribute('data-nombre') ||
      node.getAttribute('data-departamento') ||
      node.getAttribute('title') ||
      depId ||
      'DEPARTAMENTO';

    const titleEl = document.getElementById('modalDepartamentoLabel');
    if (titleEl) titleEl.textContent = String(depNombre).toUpperCase();

    // ✅ Compat: si tu JS original tiene función de carga, se intenta sin romper
    try{
      if (typeof window.cargarDepartamento === 'function') {
        await window.cargarDepartamento(depId, depNombre);
      } else if (typeof window.loadDepartamento === 'function') {
        await window.loadDepartamento(depId);
      } else if (typeof window.getDataDepartamento === 'function') {
        await window.getDataDepartamento(depId);
      }
    }catch(err){
      console.warn('Error cargando data del departamento:', err);
    }

    modal.show();
  }, true);

  // Primer ajuste
  setTimeout(forceMapReflow, 160);
  setTimeout(forceMapReflow, 900);
});
</script>

</body>
</html>
