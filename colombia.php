<?php
include './admin/include/head.php';
require_once './admin/include/generic_classes.php';
include './admin/classes/Colombia.php';
include './admin/include/menu_movil_vistas.php';

// Permisos
$permissions = [
  'view'   => SessionData::getPermission(17),
  'create' => SessionData::getPermission(18),
  'edit'   => SessionData::getPermission(19),
];

if (!$permissions['view']) {
  require_once 'permiso_denegado.php';
  exit;
}

$logo = $logo ?? '';

// ===============================
// FILTRO TIPO MAPA (FUNCIONAL)
// ===============================
$tipoMapa = $_GET['tipo'] ?? 'colaboradores';
$tiposPermitidos = ['colaboradores', 'lideres', 'reuniones', 'candidatos'];
if (!in_array($tipoMapa, $tiposPermitidos, true)) $tipoMapa = 'colaboradores';
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>

  <style>
    :root{
      --radius: 18px;
      --radius-sm: 14px;
      --border: rgba(15,23,42,.10);
      --shadow: 0 12px 30px rgba(15,23,42,.10);
      --shadow-soft: 0 6px 16px rgba(15,23,42,.08);
      --muted: #64748b;

      /* se calcula por JS */
      --topOffset: 160px;

      /* altura cómoda para mapa */
      --mapMin: 520px;
      --mapMax: 760px;
    }

    html, body{ height:100%; }
    body{
      font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      overflow-x:hidden;
    }

    /* Contenedor principal */
    .dash-wrap{
      min-height: calc(100vh - var(--topOffset));
      padding: 14px;
      display:grid;
      grid-template-rows: auto 1fr;
      gap: 12px;
      min-height: 0;
    }

    /* Header */
    .page-head{
      display:flex;
      align-items:flex-start;
      justify-content:space-between;
      gap:12px;
      flex-wrap:wrap;
    }
    .head-left{
      display:flex;
      align-items:center;
      gap:12px;
      min-width: 260px;
    }
    .page-title{
      margin:0;
      font-family: Poppins, Inter, sans-serif;
      font-weight: 950;
      letter-spacing:-.6px;
      font-size: 1.55rem;
      line-height:1.1;
      color:#0f172a;
    }
    .hint{
      font-size:.85rem;
      color: var(--muted);
      margin-top: 4px;
      font-weight: 650;
    }

    /* Layout: PC tabla 360 / mapa 1fr
       iPad: 6 / 6
       móvil: stack */
    .dash-main{
      min-height:0;
      display:grid;
      grid-template-columns: 360px minmax(0, 1fr);
      gap: 14px;
      align-items: stretch;
    }
    @media (min-width:768px) and (max-width:1024px){
      .dash-main{ grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 991px){
      .dash-main{
        grid-template-columns: 1fr;
        grid-template-rows: 360px minmax(520px, 1fr);
      }
    }

    /* Panel */
    .panel{
      border-radius: var(--radius);
      border: 1px solid var(--border);
      box-shadow: var(--shadow);
      background:#fff;
      overflow:hidden;
      display:flex;
      flex-direction:column;
      min-height:0;
      position:relative;
    }

    .panel-head{
      padding: 12px 12px;
      border-bottom: 1px solid var(--border);
      background: linear-gradient(180deg, #fff, #fbfbfb);
      display:flex;
      align-items:flex-start;
      justify-content:space-between;
      gap:10px;
    }
    .panel-title{
      margin:0;
      font-size: .98rem;
      font-weight: 950;
      color:#0f172a;
      line-height:1.15;
    }
    .panel-sub{
      font-size:.78rem;
      color: var(--muted);
      line-height:1.1;
      margin-top:3px;
      font-weight: 650;
    }

    .panel-body{
      padding: 10px;
      min-height:0;
      overflow:hidden;
      display:flex;
      flex-direction:column;
      gap:10px;
    }

    /* Tabla */
    .tabla-wrap{
      flex:1;
      min-height:0;
      overflow:hidden;
    }
    .tabla-wrap .table-responsive{ overflow: visible !important; }

    /* Filtros tipo segmented */
    .map-filter-wrap{
      background: rgba(255,255,255,.72);
      border: 1px solid rgba(15,23,42,.10);
      border-radius: 999px;
      padding: 6px;
      box-shadow: var(--shadow-soft);
      backdrop-filter: blur(10px);
      overflow:auto;
      -webkit-overflow-scrolling: touch;
    }
    .map-filter-buttons{
      display:flex;
      gap: 6px;
      flex-wrap: nowrap;
      white-space: nowrap;
      user-select:none;
    }
    .map-btn{
      border: 1px solid rgba(15,23,42,.10);
      border-radius: 999px;
      padding: 10px 14px;
      font-weight: 950;
      font-size: 13px;
      display:inline-flex;
      align-items:center;
      gap: 8px;
      cursor:pointer;
      background: rgba(248,250,252,.95);
      transition: transform .15s ease, box-shadow .15s ease, background .15s ease;
      box-shadow: 0 4px 10px rgba(0,0,0,.08);
      color:#0f172a;
    }
    .map-btn i{ font-size: 14px; }
    .map-btn:hover{
      transform: translateY(-1px);
      box-shadow: 0 10px 22px rgba(0,0,0,.14);
    }
    /* Activo: NEGRO + subrayado */
    .map-btn.active{
      background: #0b0b0b;
      color:#fff;
      box-shadow: 0 14px 28px rgba(0,0,0,.22), 0 0 0 4px rgba(0,0,0,.10);
      transform: translateY(-2px);
      text-decoration: underline;
      text-underline-offset: 4px;
      text-decoration-thickness: 2px;
      border-color:#0b0b0b;
    }

    /* MAPA */
    .map-col{ min-height:0; overflow:hidden !important; position:relative; }

    .map-wrap{
      flex:1;
      min-height:0;
      border-radius: var(--radius-sm);
      border: 1px solid rgba(0,0,0,.06);
      background:#f8fafc;
      overflow:hidden;
      display:flex;
      position:relative;
      height: clamp(var(--mapMin), 62vh, var(--mapMax));
    }
    @media (max-width: 991px){
      .map-wrap{ height: clamp(520px, 70vh, 780px); }
    }

    .map-inner{
      width:100%;
      height:100%;
      padding: 6px;
      display:flex;
      align-items:stretch;
      justify-content:stretch;
    }
    .map-inner svg{
      width:100% !important;
      height:100% !important;
      display:block;
    }

    .contenido-transformado,
    .cuerpoMapa,
    .santander.munis{
      height: 100%;
      min-height: 0;
    }

    /* Hover municipios */
    .mapaClick{
      transition: all 0.18s ease-in-out;
      transform-origin: center;
      cursor:pointer;
    }
    .mapaClick:hover{
      stroke: #000;
      stroke-width: 1.6px;
      filter: drop-shadow(0 10px 18px rgba(0,0,0,.20));
    }

    /* Tools dentro del mapa */
    .map-tools{
      position:absolute;
      top:10px;
      right:10px;
      z-index:5;
      display:flex;
      gap:8px;
    }
    .map-tools .btn{ border-radius: 12px; }
  </style>
</head>

<body class="dashboard-body">

  <!-- Loader -->
  <div class="loader-bg">
    <div class="loader-track"><div class="loader-fill"></div></div>
  </div>

  <?php include './admin/include/navbar.php'; ?>
  <?php include './admin/include/header.php'; ?>

  <div class="content">
    <div class="dash-wrap">

      <!-- HEADER de página -->
      <div class="page-head">
        <div class="head-left">
          <div>
            <h2 class="page-title">Mapa Colombia</h2>
            <div class="hint">Selecciona el tipo de información y haz clic en un municipio</div>
          </div>

          <?php if (!empty($logo)): ?>
            <img src="<?= htmlspecialchars($logo) ?>" alt="Logo" style="height:48px;" class="img-fluid rounded-3 shadow-sm">
          <?php endif; ?>
        </div>

        <!-- ✅ FILTROS FUNCIONALES -->
        <div class="map-filter-wrap">
          <div class="map-filter-buttons" id="mapFilterButtons">
            <button type="button" class="map-btn <?= $tipoMapa==='colaboradores'?'active':'' ?>" data-tipo="colaboradores">
              <i class="bi bi-people-fill"></i> Colaboradores
            </button>
            <button type="button" class="map-btn <?= $tipoMapa==='lideres'?'active':'' ?>" data-tipo="lideres">
              <i class="bi bi-person-badge-fill"></i> Líderes
            </button>
            <button type="button" class="map-btn <?= $tipoMapa==='reuniones'?'active':'' ?>" data-tipo="reuniones">
              <i class="bi bi-calendar-event-fill"></i> Reuniones
            </button>
            <button type="button" class="map-btn <?= $tipoMapa==='candidatos'?'active':'' ?>" data-tipo="candidatos">
              <i class="bi bi-megaphone-fill"></i> Candidatos
            </button>
          </div>
        </div>
      </div>

      <!-- MAIN -->
      <div class="dash-main">

        <!-- TABLA -->
        <div class="panel">
          <div class="panel-head">
            <div>
              <h5 class="panel-title mb-0">
                <i class="bi bi-sliders2-vertical me-1"></i> Tabla de Cantidad
              </h5>
              <div class="panel-sub">Resumen por rangos</div>
            </div>
          </div>

          <div class="panel-body">
            <div class="tabla-wrap" id="tablaPuntajes" name="tablaPuntajes">
              <?php include __DIR__ . '/admin/include/tbl_colores_lideres.php'; ?>
            </div>
          </div>
        </div>

        <!-- MAPA -->
        <div class="panel">
          <div class="panel-head">
            <div>
              <h5 class="panel-title mb-0">
                <i class="bi bi-geo-alt me-1"></i> Información Mapa Colombia
              </h5>
              <div class="panel-sub">Una sola vista, sin scroll</div>
            </div>
          </div>

          <div class="panel-body map-col">
            <div class="map-wrap">

              <div class="map-tools">
                <button class="btn btn-outline-dark btn-sm usa-map-reset" type="button" title="Reset">
                  <i class="bi bi-arrow-counterclockwise"></i>
                </button>
              </div>

              <div class="map-inner" id="contenidoTransformado">
                <div class="contenido-transformado w-100 h-100">
                  <div class="cuerpoMapa w-100 h-100">
                    <div class="santander munis w-100 h-100">

                      <?php
                        // ✅ CLAVE: forzamos el tipo antes del include
                        $_GET['tipo'] = $tipoMapa;
                        include './admin/mapa_colombia/mapa.php';
                      ?>

                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>

      </div><!-- /dash-main -->

      <?php include './admin/include/footer.php'; ?>

    </div><!-- /dash-wrap -->
  </div>

  <?php include './admin/include/asistentevirtual.php'; ?>
  <?php include 'admin/include/gerenic_script.php'; ?>

  <!-- Si ya lo cargas en gerenic_script.php, NO repitas -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="assets/js/plugins/bootstrap.min.js"></script>
  <script src="vendors/fontawesome/all.min.js"></script>
  <script src="vendors/feather-icons/feather.min.js"></script>

  <script src="admin/js/mapa_visitas_departamento_filtro.js"></script>
  <script src="assets/js/phoenix.js"></script>
  <?php include 'admin/include/scriptsgober360.php'; ?>

  <script>
    // ✅ Ajusta automáticamente el topOffset según tu header/navbar reales
    (function(){
      function calcOffset(){
        const nav = document.querySelector('.navbar, nav.navbar');
        const hdr = document.querySelector('header, .page-header, .header, .navbar-top');
        const extra = 24;
        const offset = (nav?.offsetHeight || 0) + (hdr?.offsetHeight || 0) + extra;
        document.documentElement.style.setProperty('--topOffset', offset + 'px');
      }
      window.addEventListener('resize', calcOffset);
      calcOffset();
    })();

    // ✅ Filtros funcionales (URL -> recarga segura)
    document.addEventListener('DOMContentLoaded', () => {
      const buttons = document.querySelectorAll('#mapFilterButtons .map-btn');

      buttons.forEach(btn => {
        btn.addEventListener('click', () => {
          const tipo = btn.dataset.tipo;
          const url = new URL(window.location.href);
          url.searchParams.set('tipo', tipo);
          window.location.href = url.toString();
        });
      });
    });

    // Click municipio (si tu mapa trae data-url)
    $(document).on('click', '.mapaClick', function(){
      const url = $(this).data('url');
      if(url) location.href = url;
    });
  </script>

</body>
</html>
