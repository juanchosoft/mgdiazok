<?php
include './admin/include/head.php';

require_once './admin/include/generic_classes.php';
include './admin/classes/Colombia.php';
include './admin/classes/Ciudad.php';
require './admin/classes/Departamento.php';
include './admin/db/colores.php';
include './admin/classes/Main.php';
include './admin/classes/Detalle.php';
include './admin/classes/Cuenta.php';
include './admin/classes/Munnovisitados.php';
include './admin/include/menu_movil_vistas.php';

/** Permisos **/
$permissions = [
  'view'   => SessionData::getPermission(14),
  'create' => SessionData::getPermission(15),
  'edit'   => SessionData::getPermission(16),
];
if (!$permissions['view']) {
  require_once 'permiso_denegado.php';
  exit;
}

/** Seguros **/
$logo = $logo ?? '';
$code = $code ?? null;

/** Data **/
$arr = Main::getDataMain(null);
$out = $arr['output'] ?? [];

$visitas     = (int)($out['visitas'] ?? 0);
$municipios  = (int)($out['municipios'] ?? 0);
$inscritos   = (int)($out['inscritos'] ?? 0);
$reserva     = (int)($out['reserva'] ?? 0);
$civiles     = (int)($out['civiles'] ?? 0);
$candidatos  = (int)($out['candidatos'] ?? 0);
$porcentaje_municipios = (float)($out['porcentaje_municipios'] ?? 0);

/** Filtro mapa **/
$filtro = $_REQUEST['filtro'] ?? 'lideres';
$data = Colombia::getInformacionByFiltro(['filtro' => $filtro]);
$santander = $data['output']['response'] ?? [];

/** Link por filtro **/
$url_link = "listado_lideres.php";
if ($filtro === 'reuniones')  $url_link = "listado_reuniones.php";
if ($filtro === 'candidatos') $url_link = "listado_candidatos.php";

/** KPIs **/
$max = max($inscritos, $reserva, $civiles, $visitas, $candidatos, 1);
function pct($v, $max){ return $max>0 ? (int)round(((int)$v/$max)*100) : 0; }

$kpis = [
  ['Total inscritos',    $inscritos,  'kpi--green',  'fa-user-check'],
  ['En reserva',         $reserva,    'kpi--orange', 'fa-hourglass-half'],
  ['Inscritos civiles',  $civiles,    'kpi--red',    'fa-user-xmark'],
  ['Visitas generales',  $visitas,    'kpi--blue',   'fa-chart-line'],
  ['Total candidatos',   $candidatos, 'kpi--purple', 'fa-user-tie'],
];
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<body class="dashboard-body">

  <div class="loader-bg">
    <div class="loader-track"><div class="loader-fill"></div></div>
  </div>

  <?php include './admin/include/navbar.php'; ?>
  <?php include './admin/include/header.php'; ?>

  <style>
    :root{
      --radius: 18px;
      --radius-sm: 14px;
      --border: rgba(15,23,42,.08);
      --shadow: 0 12px 30px rgba(15, 23, 42, .10);
      --shadow-soft: 0 6px 16px rgba(15, 23, 42, .08);
      --muted: rgba(49, 55, 74, .70);

      /* Altura aproximada navbar+header (ajusta si tu layout cambia) */
      --top-offset: 160px;
    }

    html, body{ height:100%; }
    /* ✅ Quitamos overflow hidden global (eso rompe en iPad/trackpad y modales) */
    body{ overflow-x:hidden; }

    /* Contenedor principal */
    .dash-wrap{
      min-height: calc(100vh - var(--top-offset));
      padding: 14px;
      display: grid;
      grid-template-rows: auto auto 1fr;
      gap: 12px;
      min-height: 0;
      position: relative;
      z-index: 0;
    }

    /* Header */
    .dash-head{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:12px;
      flex-wrap:wrap;
    }
    .dash-head h2{ margin:0; font-weight:950; letter-spacing:-.4px; }
    .dash-sub{ font-size:.86rem; opacity:.75; }

    /* KPIs */
    .kpi-strip{
      display:grid;
      grid-template-columns: repeat(12, 1fr);
      gap:12px;
      align-items:stretch;
    }
    .kpi{
      grid-column: span 12;
      border-radius: var(--radius);
      border: 1px solid var(--border);
      box-shadow: var(--shadow);
      padding: 12px;
      min-height: 92px;
      background:#fff;
      position: relative;
      overflow:hidden;
    }

    @media(min-width:768px){ .kpi{ grid-column: span 6; } }
    @media(min-width:1200px){ .kpi{ grid-column: span 3; } }
    @media(min-width:1400px){ .kpi{ grid-column: span 2; } }

    .kpi--green  { background: linear-gradient(135deg, #dcfce7 0%, #ffffff 55%, #bbf7d0 100%); }
    .kpi--orange { background: linear-gradient(135deg, #ffedd5 0%, #ffffff 55%, #fed7aa 100%); }
    .kpi--red    { background: linear-gradient(135deg, #ffe4e6 0%, #ffffff 55%, #fecdd3 100%); }
    .kpi--blue   { background: linear-gradient(135deg, #dbeafe 0%, #ffffff 55%, #bfdbfe 100%); }
    .kpi--purple { background: linear-gradient(135deg, #ede9fe 0%, #ffffff 55%, #ddd6fe 100%); }

    .kpi-top{ display:flex; align-items:center; justify-content:space-between; gap:10px; }
    .kpi-title{ margin:0; font-weight:950; font-size:.92rem; white-space:nowrap; }
    .kpi-value{ font-weight:950; font-size:1.35rem; letter-spacing:-.6px; margin-top:2px; }
    .kpi-sub{ font-size:.75rem; opacity:.75; }
    .donut{ width:48px; height:48px; }
    .donut text{ font-size:9px; font-weight:900; }
    .kpi-icon{
      width:40px;height:40px;border-radius:14px;
      display:grid;place-items:center;
      background: rgba(255,255,255,.75);
      border: 1px solid var(--border);
    }

    /* MAIN: TABLA + MAPA */
    .dash-main{
      min-height:0;
      display:grid;
      grid-template-columns: 340px minmax(0, 1fr);
      gap: 12px;
      align-items: stretch;
      position: relative;
      z-index: 1;
    }

    /* ✅ iPad / Tablet: tabla más ancha y layout cómodo */
    @media (min-width: 768px) and (max-width: 1024px){
      .dash-main{ grid-template-columns: 380px minmax(0,1fr); }
    }

    /* ✅ móvil: apila y asegura altura bonita */
    @media(max-width:1200px){
      .dash-main{
        grid-template-columns: 1fr;
        grid-template-rows: 360px minmax(460px, 1fr);
      }
    }

    .panel{
      border-radius: var(--radius);
      border: 1px solid var(--border);
      box-shadow: var(--shadow);
      background:#fff;
      overflow:hidden;
      display:flex;
      flex-direction:column;
      min-height:0;
      position: relative;
    }

    .panel-head{
      padding: 10px 12px;
      border-bottom: 1px solid var(--border);
      background: linear-gradient(180deg, #fff, #fbfbfb);
    }

    .panel-head-stacked{
      display:flex;
      flex-direction:column;
      gap:10px;
    }

    .panel-title{ margin:0; font-size:.95rem; font-weight:950; color:#0f172a; }
    .panel-sub{ font-size:.74rem; color:#64748b; margin-top:2px; }

    .panel-actions-row{
      display:flex;
      gap:8px;
      flex-wrap:wrap;
      align-items:center;
    }

    .pill{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      padding:.36rem .78rem;
      border-radius:999px;
      font-size:.76rem;
      font-weight:950;
      text-decoration:none;
      border: 1px solid rgba(0,0,0,.10);
      box-shadow: var(--shadow-soft);
      white-space:nowrap;
      transition: transform .12s ease, box-shadow .12s ease, background .12s ease;
    }
    .pill:hover{ transform: translateY(-1px); box-shadow: var(--shadow); }

    .pill-black{ background: rgba(2,6,23,.06); color:#0b0b0b; border-color: rgba(2,6,23,.18); }
    .pill-black.active{ background:#0b0b0b; color:#fff; border-color:#0b0b0b; }

    /* Body panel */
    .panel-body{
      padding: 10px;
      min-height:0;
      display:flex;
      flex-direction:column;
      gap:10px;
      overflow:hidden;
    }

    /* MAPA contenedor */
    .map-wrap{
      flex:1;
      min-height:0;
      border-radius: var(--radius-sm);
      border: 1px solid var(--border);
      background:#f8fafc;
      overflow:hidden;
      position: relative;
      display:flex;
    }
    .map-inner{
      width:100%;
      height:100%;
      padding:6px;
      display:flex;
    }
    .map-inner svg{
      width:100%;
      height:100%;
      display:block;
      touch-action: none; /* ✅ para pan/zoom */
    }

    .municipio-text{
      font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      font-size:11px;
      font-weight:900;
      fill:#111827;
      pointer-events:none;
      paint-order: stroke;
      stroke: rgba(255,255,255,.85);
      stroke-width: 2px;
      stroke-linejoin: round;
    }
    .mapaClick{ transition: all .18s ease-in-out; transform-origin:center; }
    .mapaClick:hover{
      stroke: rgb(0,0,0);
      stroke-width: 1.2px;
      filter: drop-shadow(0 10px 18px rgba(0,0,0,.22));
      cursor:pointer;
    }

    /* Botones mapa */
    .map-tools{
      display:flex; gap:8px; align-items:center;
    }
    .map-tools .btn{ border-radius: 12px; }

    /* Modal full (responsive) */
    .modal .modal-header{
      border-bottom: 1px solid var(--border);
    }
    .map-full-stage{
      width:100%;
      height: calc(100vh - 64px);
      background: #f7f7fb;
      display:flex;
      padding: 10px;
      gap:10px;
      overflow:hidden;
    }
    .map-full-canvas{
      flex:1;
      border-radius: 16px;
      border: 1px solid var(--border);
      background:#fff;
      overflow:hidden;
      position: relative;
      min-height:0;
    }
    .map-full-canvas svg{ width:100%; height:100%; display:block; touch-action:none; }

    .map-full-controls{
      width: 56px;
      display:flex;
      flex-direction:column;
      gap:10px;
    }
    .map-full-controls .btn{
      width: 56px;
      height: 56px;
      border-radius: 16px;
      box-shadow: var(--shadow-soft);
    }
    @media(max-width: 767px){
      .map-full-controls{ width: 46px; }
      .map-full-controls .btn{ width:46px; height:46px; border-radius:14px; }
    }
  </style>

  <div class="content">
    <div class="dash-wrap">

      <!-- Header -->
      <div class="dash-head">
        <div class="d-flex align-items-center gap-3">
          <div>
            <h2>Información General</h2>
            <div class="dash-sub">Líderes • Reuniones • Candidatos</div>
          </div>

          <?php if (!empty($logo)): ?>
            <img src="<?= htmlspecialchars($logo) ?>" alt="Logo" style="height:52px;" class="img-fluid rounded-3 shadow-sm">
          <?php endif; ?>
        </div>

        <div class="d-flex gap-2 flex-wrap">
          <span class="badge rounded-pill text-bg-light">
            <i class="bi bi-geo-alt me-1"></i> Municipios: <b><?= number_format($municipios) ?></b>
          </span>
          <span class="badge rounded-pill text-bg-light">
            <i class="bi bi-check2-circle me-1"></i> Cobertura: <b><?= number_format($porcentaje_municipios, 1) ?>%</b>
          </span>
        </div>
      </div>

      <!-- KPIs -->
      <div class="kpi-strip">
        <?php foreach($kpis as $k):
          [$label,$val,$klass,$icon] = $k;
          $p = pct($val, $max);
        ?>
          <div class="kpi <?= $klass ?>" data-pct="<?= $p ?>">
            <div class="kpi-top">
              <div>
                <div class="kpi-title"><?= htmlspecialchars($label) ?></div>
                <div class="kpi-value"><?= number_format((int)$val) ?></div>
                <div class="kpi-sub">Comparativo vs máximo</div>
              </div>

              <div class="d-flex align-items-center gap-2">
                <svg class="donut" viewBox="0 0 42 42" aria-label="Donut">
                  <circle cx="21" cy="21" r="15.915" fill="none" stroke="rgba(0,0,0,.10)" stroke-width="6"></circle>
                  <circle class="donut-meter" cx="21" cy="21" r="15.915" fill="none" stroke="currentColor" stroke-width="6"
                    stroke-dasharray="0 100" stroke-linecap="round" transform="rotate(-90 21 21)"></circle>
                  <text x="21" y="23" text-anchor="middle" fill="#0f172a">0%</text>
                </svg>
                <div class="kpi-icon"><i class="fa-solid <?= $icon ?>"></i></div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- TABLA + MAPA -->
      <div class="dash-main">

        <!-- TABLA -->
        <div class="panel panel-table">
          <div class="panel-head panel-head-stacked">
            <div>
              <h6 class="panel-title mb-0">
                <i class="bi bi-sliders2-vertical me-1"></i> Tabla de Cantidad
              </h6>
              <div class="panel-sub">Vista rápida</div>
            </div>

            <div class="panel-actions-row">
              <a class="pill pill-black <?= $filtro==='lideres'?'active':'' ?>" href="?filtro=lideres">Líderes</a>
              <a class="pill pill-black <?= $filtro==='reuniones'?'active':'' ?>" href="?filtro=reuniones">Reuniones</a>
              <a class="pill pill-black <?= $filtro==='candidatos'?'active':'' ?>" href="?filtro=candidatos">Candidatos</a>
            </div>
          </div>

          <div class="panel-body">
            <?php include __DIR__ . '/admin/include/tbl_colores_lideres.php'; ?>
          </div>
        </div>

        <!-- MAPA -->
        <div class="panel panel-map">
          <div class="panel-head">
            <div class="d-flex align-items-start justify-content-between gap-2">
              <div>
                <h6 class="panel-title mb-0"><i class="bi bi-geo-alt me-1"></i> Mapa Santander</h6>
                <div class="panel-sub">Click en municipio → abre listado</div>
              </div>

              <div class="map-tools">
                <button id="btnOpenMapFull" class="btn btn-outline-dark btn-sm" type="button"
                        data-bs-toggle="modal" data-bs-target="#modalSvgFull">
                  <i class="bi bi-arrows-fullscreen"></i>
                </button>
              </div>
            </div>
          </div>

          <div class="panel-body">
            <div class="map-wrap">
              <div class="map-inner">
                <svg id="svgMapMain" xmlns="http://www.w3.org/2000/svg" viewBox="-50 30 1250 1200" preserveAspectRatio="xMidYMid meet">
                  <?php foreach ($santander as $value):
                    $num = isset($value['num_val']) ? (int)$value['num_val'] : 0;
                    $fill = getColorByNum($num);
                    $claseColor = getClaseColorVeredas($fill);

                    $urlListado = $url_link . '?mun=' . urlencode($value['codigo_muncipio']) .
                                  '&dep=' . urlencode($value['codigo_departamento']) .
                                  '&nombre=' . urlencode($value['municipio']);
                  ?>
                    <g id="<?= strtoupper($value['id']) ?>">
                      <path
                        id="<?= strtoupper($value['path']) ?>"
                        d="<?= $value['d'] ?>"
                        fill="<?= $fill ?>"
                        class="municipios mapaClick <?= $claseColor ?: 'neutro' ?>"
                        data-url="<?= $urlListado ?>"
                        title="<?= strtoupper(str_replace("-", " ", $value['nombre_mapa'])) ?>"
                        stroke="#000" stroke-width="0.25"></path>

                      <text transform="matrix(<?= $value['transform'] ?>)" class="municipio-text">
                        <?= htmlspecialchars($value['municipio'], ENT_QUOTES, 'UTF-8') ?>
                      </text>
                    </g>
                  <?php endforeach; ?>
                </svg>
              </div>
            </div>
          </div>
        </div>

      </div><!-- /dash-main -->

    </div>
  </div>

  <?php include './admin/include/footer.php'; ?>

  <!-- MODAL MAPA FULL (RESPONSIVE) -->
  <div class="modal fade" id="modalSvgFull" tabindex="-1" aria-labelledby="modalSvgFullLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-lg-down modal-xl modal-dialog-centered">
      <div class="modal-content bg-white border-0" style="border-radius: 18px; overflow:hidden;">
        <div class="modal-header bg-dark text-white justify-content-between align-items-center">
          <div>
            <h5 class="modal-title text-white m-0" id="modalSvgFullLabel">Vista completa del mapa</h5>
            <small class="opacity-75">Arrastra para mover • Rueda/trackpad para zoom • Botones para control</small>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>

        <div class="modal-body p-0">
          <div class="map-full-stage">
            <div class="map-full-controls">
              <button class="btn btn-light" type="button" id="btnZoomIn" title="Zoom +">
                <i class="bi bi-plus-lg"></i>
              </button>
              <button class="btn btn-light" type="button" id="btnZoomOut" title="Zoom -">
                <i class="bi bi-dash-lg"></i>
              </button>
              <button class="btn btn-light" type="button" id="btnReset" title="Reiniciar">
                <i class="bi bi-arrow-counterclockwise"></i>
              </button>
            </div>

            <div class="map-full-canvas">
              <div id="svg-container-full" style="width:100%; height:100%;">
                <!-- se clona aquí -->
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <?php include './admin/include/asistentevirtual.php'; ?>
  <?php include 'admin/include/gerenic_script.php'; ?>

  <!-- Si ya cargas jQuery/Bootstrap en gerenic_script.php, NO repitas.
       Si NO los tienes allá, deja estas líneas: -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="vendors/fontawesome/all.min.js"></script>

  <script>
    // ==========================
    // Donuts animados
    // ==========================
    (function(){
      document.querySelectorAll('.kpi').forEach(card=>{
        const pct = Math.max(0, Math.min(100, parseInt(card.dataset.pct||'0',10)));
        const meter = card.querySelector('.donut-meter');
        const label = card.querySelector('.donut text');
        if(!meter) return;

        let cur = 0;
        const step = () => {
          cur += 2;
          if(cur > pct) cur = pct;
          meter.setAttribute('stroke-dasharray', `${cur} ${100-cur}`);
          if(label) label.textContent = `${cur}%`;
          if(cur < pct) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
      });
    })();

    // ==========================
    // Click municipio (evita click si fue drag)
    // ==========================
    (function(){
      let dragging = false;
      let downX = 0, downY = 0;
      const TH = 6;

      document.addEventListener('pointerdown', (e)=>{
        if(!e.target.closest('#svgMapMain')) return;
        dragging = false;
        downX = e.clientX; downY = e.clientY;
      }, {passive:true});

      document.addEventListener('pointermove', (e)=>{
        if(!e.target.closest('#svgMapMain')) return;
        if(Math.abs(e.clientX-downX) > TH || Math.abs(e.clientY-downY) > TH) dragging = true;
      }, {passive:true});

      $(document).on('click', '.mapaClick', function(e){
        if(dragging) { e.preventDefault(); return; }
        const url = $(this).data('url');
        if(url) location.href = url;
      });
    })();

    // ==========================
    // Pan & Zoom (modal)
    // ==========================
    function makePanZoom(containerEl){
      const svg = containerEl.querySelector('svg');
      if(!svg) return null;

      // Envuelve el contenido dentro de un <g> transformable
      let viewport = svg.querySelector('g.__viewport__');
      if(!viewport){
        viewport = document.createElementNS('http://www.w3.org/2000/svg','g');
        viewport.setAttribute('class','__viewport__');

        // Mover todos los hijos existentes al viewport
        const children = Array.from(svg.childNodes);
        children.forEach(n => {
          if(n.nodeType === 1 || n.nodeType === 3) viewport.appendChild(n);
        });
        svg.appendChild(viewport);
      }

      let state = { x: 0, y: 0, scale: 1 };
      let isDown = false;
      let start = { x:0, y:0 };
      let startState = { x:0, y:0 };

      const apply = () => {
        viewport.setAttribute('transform', `translate(${state.x} ${state.y}) scale(${state.scale})`);
      };
      const clampScale = (s) => Math.min(6, Math.max(0.7, s));

      // Pointer pan
      svg.addEventListener('pointerdown', (e)=>{
        isDown = true;
        svg.setPointerCapture(e.pointerId);
        start.x = e.clientX;
        start.y = e.clientY;
        startState.x = state.x;
        startState.y = state.y;
      });

      svg.addEventListener('pointermove', (e)=>{
        if(!isDown) return;
        const dx = e.clientX - start.x;
        const dy = e.clientY - start.y;
        state.x = startState.x + dx;
        state.y = startState.y + dy;
        apply();
      });

      svg.addEventListener('pointerup', ()=>{ isDown = false; });
      svg.addEventListener('pointercancel', ()=>{ isDown = false; });

      // Wheel zoom (trackpad/mouse)
      svg.addEventListener('wheel', (e)=>{
        e.preventDefault();
        const delta = -e.deltaY;
        const factor = delta > 0 ? 1.08 : 0.92;
        const newScale = clampScale(state.scale * factor);

        // Zoom around pointer
        const rect = svg.getBoundingClientRect();
        const px = e.clientX - rect.left;
        const py = e.clientY - rect.top;

        // Ajuste pan para mantener el punto bajo el cursor
        const k = newScale / state.scale;
        state.x = px - k * (px - state.x);
        state.y = py - k * (py - state.y);
        state.scale = newScale;
        apply();
      }, { passive:false });

      const api = {
        zoomIn(){
          state.scale = clampScale(state.scale * 1.12);
          apply();
        },
        zoomOut(){
          state.scale = clampScale(state.scale / 1.12);
          apply();
        },
        reset(){
          state = { x: 0, y: 0, scale: 1 };
          apply();
        }
      };

      apply();
      return api;
    }

    // ==========================
    // Modal: clonar SVG y activar pan/zoom
    // ==========================
    (function(){
      const modalEl = document.getElementById('modalSvgFull');
      if(!modalEl) return;

      const containerFull = document.getElementById('svg-container-full');
      const svgMain = document.getElementById('svgMapMain');

      let panzoom = null;

      modalEl.addEventListener('show.bs.modal', function(){
        containerFull.innerHTML = '';
        if(!svgMain) return;

        const clone = svgMain.cloneNode(true);
        clone.setAttribute('id','svgMapFull');
        clone.style.width = '100%';
        clone.style.height = '100%';

        containerFull.appendChild(clone);

        // Reenganchar clicks dentro del modal
        $(containerFull).off('click', '.mapaClick').on('click', '.mapaClick', function(){
          const url = $(this).data('url');
          if(url) location.href = url;
        });

        panzoom = makePanZoom(containerFull);
      });

      modalEl.addEventListener('hidden.bs.modal', function(){
        containerFull.innerHTML = '';
        panzoom = null;
      });

      // Botones de control
      document.getElementById('btnZoomIn')?.addEventListener('click', ()=> panzoom?.zoomIn());
      document.getElementById('btnZoomOut')?.addEventListener('click', ()=> panzoom?.zoomOut());
      document.getElementById('btnReset')?.addEventListener('click', ()=> panzoom?.reset());
    })();
  </script>

</body>
</html>
