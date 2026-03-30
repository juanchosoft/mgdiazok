<?php
include './admin/include/head.php';
require './admin/include/generic_classes.php';

// Permisos
$view = SessionData::getPermission(1);
if (!$view) { require 'permiso_denegado.php'; exit; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <?php include './admin/include/generic_head.php'; ?>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

  <style>
    :root{
      --radius-xl: 20px;
      --radius-lg: 16px;
      --shadow-soft: 0 10px 30px rgba(2, 6, 23, .08);
      --shadow-mid:  0 16px 40px rgba(2, 6, 23, .12);
      --border: 1px solid rgba(2, 6, 23, .10);

      --ink: #0f172a;
      --muted: #64748b;
      --bg: #f6f8fb;

      --primary: #0d6efd;
      --success: #20c997;
      --warning: #ffb020;
      --danger: #ff4d4f;
    }

    body{
      background:
        radial-gradient(1200px 520px at 12% 0%, rgba(13,110,253,.12), transparent 60%),
        radial-gradient(900px 460px at 88% 12%, rgba(32,201,151,.12), transparent 55%),
        radial-gradient(800px 400px at 50% 100%, rgba(99,102,241,.10), transparent 60%),
        var(--bg);
    }

    .page-wrap{ padding: 14px 14px 26px 14px; }

    .hero{
      background: linear-gradient(135deg, rgba(255,255,255,.92), rgba(255,255,255,.86));
      border: var(--border);
      border-radius: var(--radius-xl);
      box-shadow: var(--shadow-soft);
      padding: 16px 16px;
      position: relative;
      overflow: hidden;
      margin-bottom: 12px;
    }
    .hero:before{
      content:"";
      position:absolute; inset:-2px;
      background: linear-gradient(135deg, rgba(13,110,253,.18), rgba(32,201,151,.14), rgba(99,102,241,.16));
      filter: blur(26px);
      opacity:.9;
      z-index:0;
    }
    .hero .inner{
      position: relative;
      z-index: 1;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:12px;
      flex-wrap: wrap;
    }
    .hero-title{
      display:flex;
      align-items:center;
      gap:12px;
      min-width: 260px;
    }
    .hero-badge{
      width:44px; height:44px;
      border-radius: 16px;
      display:flex; align-items:center; justify-content:center;
      background:#fff;
      border: 1px solid rgba(2,6,23,.10);
      box-shadow: 0 10px 20px rgba(2,6,23,.08);
    }
    .hero h4{
      margin:0;
      font-weight: 950;
      letter-spacing: -.6px;
      color: var(--ink);
      line-height: 1.05;
    }
    .hero .subtitle{
      margin: 4px 0 0 0;
      color: var(--muted);
      font-weight: 700;
      font-size: .92rem;
    }

    .meta-badges{
      display:flex;
      gap:8px;
      flex-wrap:wrap;
      justify-content:flex-end;
    }
    .badge-soft{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding: 10px 12px;
      border-radius: 999px;
      background: rgba(255,255,255,.92);
      border: var(--border);
      box-shadow: 0 10px 18px rgba(2,6,23,.06);
      color: var(--ink);
      font-weight: 900;
      font-size: .82rem;
      white-space: nowrap;
    }

    .filters-card{
      background: rgba(255,255,255,.92);
      border: var(--border);
      border-radius: var(--radius-xl);
      box-shadow: var(--shadow-soft);
      overflow:hidden;
      position: sticky;
      top: 86px;
      z-index: 10;
      backdrop-filter: blur(10px);
    }

    .filters-head{
      padding: 14px 16px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:10px;
      background: linear-gradient(135deg, rgba(13,110,253,.12), rgba(32,201,151,.10));
      border-bottom: 1px solid rgba(2,6,23,.08);
    }

    .filters-head .left{
      display:flex;
      align-items:center;
      gap:10px;
      min-width: 240px;
    }
    .filters-head .icon{
      width:42px;height:42px;border-radius:16px;
      display:flex;align-items:center;justify-content:center;
      background:#fff;
      border: 1px solid rgba(2,6,23,.10);
      box-shadow: 0 10px 18px rgba(2,6,23,.08);
    }
    .filters-head .title{
      margin:0;
      font-weight: 950;
      letter-spacing:-.4px;
      color: var(--ink);
      font-size: 1.02rem;
    }

    .filters-actions{
      display:flex;
      gap:8px;
      flex-wrap: wrap;
      justify-content:flex-end;
      align-items:center;
    }

    .btn-modern{
      border-radius: 14px !important;
      padding: 10px 12px !important;
      font-weight: 950 !important;
      letter-spacing: -.2px;
      display:inline-flex;
      align-items:center;
      gap:8px;
      border: 1px solid rgba(2,6,23,.12) !important;
      box-shadow: 0 12px 20px rgba(2,6,23,.08);
      transition: transform .06s ease, box-shadow .15s ease;
    }
    .btn-modern:active{ transform: translateY(1px); }

    .filters-body{ padding: 14px 16px 10px 16px; }

    .field{ position: relative; }
    .field .bi{
      position:absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      opacity:.85;
      pointer-events:none;
    }
    .form-label{
      font-weight: 950;
      color: var(--ink);
      margin-bottom: 7px;
      font-size: .86rem;
    }
    .form-select{
      border-radius: 16px !important;
      border: 1px solid rgba(2,6,23,.14) !important;
      padding: 12px 12px 12px 40px !important;
      font-weight: 850;
      color: var(--ink);
      background-color:#fff;
      box-shadow: 0 10px 18px rgba(2,6,23,.06);
    }
    .form-select:disabled{
      background:#f1f5f9 !important;
      color:#64748b !important;
      box-shadow:none;
      cursor:not-allowed;
    }

    /* Mostrar/ocultar campos cascada */
    .d-none-soft{ display:none !important; }

    .table-card{
      margin-top: 14px;
      background: rgba(255,255,255,.92);
      border: var(--border);
      border-radius: var(--radius-xl);
      box-shadow: var(--shadow-soft);
      overflow:hidden;
      backdrop-filter: blur(10px);
    }

    .table-head{
      padding: 14px 16px;
      display:flex;
      flex-wrap:wrap;
      gap:10px;
      align-items:center;
      justify-content:space-between;
      border-bottom: 1px solid rgba(2,6,23,.08);
      background: rgba(255,255,255,.8);
    }

    .table-head .t-left{
      display:flex;
      align-items:center;
      gap:10px;
      min-width: 240px;
    }
    .table-head .t-icon{
      width:42px;height:42px;border-radius:16px;
      display:flex;align-items:center;justify-content:center;
      background: linear-gradient(135deg, rgba(13,110,253,.14), rgba(32,201,151,.12));
      border: 1px solid rgba(2,6,23,.10);
      box-shadow: 0 10px 18px rgba(2,6,23,.07);
    }
    .t-title{
      margin:0;
      font-weight: 950;
      letter-spacing:-.4px;
      color: var(--ink);
      font-size: 1.02rem;
    }
    .t-sub{
      margin:2px 0 0 0;
      color: var(--muted);
      font-size:.86rem;
      font-weight: 800;
    }

    .table thead th{
      white-space: nowrap;
      font-weight: 950;
      color: var(--ink);
      background:#f8fafc !important;
      border-bottom: 1px solid rgba(2,6,23,.10) !important;
    }
    .table tbody td{
      vertical-align: middle;
      font-weight: 800;
      color: var(--ink);
    }

    div.dataTables_wrapper div.dataTables_filter input{
      border-radius: 16px !important;
      border: 1px solid rgba(2,6,23,.14) !important;
      padding: 10px 12px !important;
      box-shadow: 0 10px 18px rgba(2,6,23,.06);
      font-weight: 800;
    }
    div.dataTables_wrapper div.dataTables_length select{
      border-radius: 16px !important;
      border: 1px solid rgba(2,6,23,.14) !important;
      padding: 8px 10px !important;
      box-shadow: 0 10px 18px rgba(2,6,23,.06);
      font-weight: 900;
    }

    /* ===== Loader pro ===== */
    .loading-overlay{
      position: fixed;
      inset: 0;
      background: rgba(2,6,23,.34);
      backdrop-filter: blur(8px);
      z-index: 99999;
      display:none;
      align-items:center;
      justify-content:center;
      padding: 16px;
    }
    .loading-card{
      width: min(600px, 94vw);
      background:#fff;
      border-radius: 24px;
      border: 1px solid rgba(2,6,23,.12);
      box-shadow: var(--shadow-mid);
      padding: 18px;
    }
    .loading-top{ display:flex; gap:12px; align-items:center; }
    .spinner{
      width:46px;height:46px;border-radius: 16px;
      border: 4px solid rgba(13,110,253,.18);
      border-top-color: rgba(13,110,253,.85);
      animation: spin 1s linear infinite;
      flex: 0 0 auto;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    .loading-text h6{
      margin:0;
      font-weight: 950;
      letter-spacing:-.2px;
      color: var(--ink);
    }
    .loading-text p{
      margin:4px 0 0 0;
      color: var(--muted);
      font-weight: 800;
      font-size: .92rem;
    }
    .loading-bar{
      height: 10px;
      background: rgba(2,6,23,.08);
      border-radius: 999px;
      overflow:hidden;
      margin-top: 14px;
    }
    .loading-bar > span{
      display:block;
      height: 100%;
      width: 45%;
      background: rgba(13,110,253,.55);
      animation: indet 1.1s ease-in-out infinite;
    }
    @keyframes indet{
      0%{ transform: translateX(-120%); width:45%; }
      50%{ width:65%; }
      100%{ transform: translateX(220%); width:45%; }
    }

    .loading-error{
      display:none;
      margin-top: 14px;
      border: 1px solid rgba(255,77,79,.28);
      background: rgba(255,77,79,.08);
      border-radius: 16px;
      padding: 12px;
    }
    .loading-error .title{
      font-weight: 950;
      color: #b42318;
      margin:0 0 6px 0;
    }
    .loading-error .msg{
      margin:0;
      color:#7a271a;
      font-weight: 800;
      font-size: .92rem;
    }

    /* ===== Responsive pro ===== */
    .filters-toggle{ display:none; }

    @media (max-width: 768px){
      .page-wrap{ padding: 10px 10px 18px 10px; }
      .filters-card{ position: static; top:auto; }
      .meta-badges{ justify-content:flex-start; }
      .badge-soft{ padding: 8px 10px; font-size:.78rem; }

      .filters-toggle{ display:inline-flex; }
      .filters-body{ padding: 12px 14px 8px 14px; }
      .hero-title{ min-width: 0; }
      .hero h4{ font-size: 1.05rem; }
      .hero .subtitle{ font-size: .86rem; }
      .table-head{ padding: 12px 14px; }
      .card-body{ padding: 12px !important; }
    }

    .table-responsive{
      border-radius: 16px;
      overflow:auto;
    }
    .table-responsive::-webkit-scrollbar{ height: 10px; }
    .table-responsive::-webkit-scrollbar-thumb{
      background: rgba(2,6,23,.14);
      border-radius: 999px;
    }

    /* =========================
       ✅ Selección actual (chips)
    ========================= */
    .selection-strip{
      background: linear-gradient(135deg, rgba(13,110,253,.10), rgba(32,201,151,.10));
      border-bottom: 1px solid rgba(2,6,23,.08);
      padding: 10px 14px;
    }
    .selection-inner{
      display:flex;
      align-items:flex-start;
      justify-content:space-between;
      gap:12px;
      flex-wrap:wrap;
    }
    .sel-title{
      display:inline-flex;
      align-items:center;
      gap:8px;
      font-weight: 950;
      color: var(--ink);
      letter-spacing: -.2px;
      padding: 8px 10px;
      border-radius: 999px;
      background: rgba(255,255,255,.92);
      border: 1px solid rgba(2,6,23,.10);
      box-shadow: 0 10px 18px rgba(2,6,23,.06);
      white-space: nowrap;
    }
    .sel-chips{
      display:flex;
      gap:8px;
      flex-wrap:wrap;
      align-items:center;
      justify-content:flex-end;
      flex: 1 1 auto;
    }
    .sel-chip{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding: 8px 10px;
      border-radius: 999px;
      font-weight: 950;
      letter-spacing: -.2px;
      border: 1px solid rgba(2,6,23,.10);
      box-shadow: 0 10px 18px rgba(2,6,23,.06);
      background: rgba(255,255,255,.92);
      color: var(--ink);
      max-width: 100%;
    }
    .sel-chip .k{ opacity: .9; font-weight: 950; }
    .sel-chip .v{
      font-weight: 950;
      overflow:hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
      max-width: 220px;
    }
    .sel-chip.pais { background: rgba(13,110,253,.12); border-color: rgba(13,110,253,.35); }
    .sel-chip.dpto { background: rgba(32,201,151,.14); border-color: rgba(32,201,151,.40); }
    .sel-chip.mun  { background: rgba(255,176,32,.18); border-color: rgba(255,176,32,.45); }
    .sel-chip.sec  { background: rgba(99,102,241,.18); border-color: rgba(99,102,241,.45); }
    .sel-chip.cont { background: rgba(255,77,79,.12); border-color: rgba(255,77,79,.35); }

    @media (max-width: 768px){
      .selection-strip{ padding: 10px 12px; }
      .sel-chips{ justify-content:flex-start; }
      .sel-chip .v{ max-width: 160px; }
    }

    /* Tabla de contratistas - fila activa */
    #tablaContratistas tbody tr.table-active{
      background-color: rgba(13,110,253,.15) !important;
      border-left: 4px solid var(--primary);
    }
    #tablaContratistas tbody tr{
      transition: background-color 0.15s ease;
    }
    #tablaContratistas tbody tr:hover{
      background-color: rgba(13,110,253,.08);
    }
  </style>
</head>

<body>
  <?php include './admin/include/navbar.php'; ?>
  <?php include './admin/include/header.php'; ?>

<!-- Loader -->
<div class="loading-overlay" id="loadingOverlay" aria-hidden="true">
  <div class="loading-card">
    <div class="loading-top">
      <div class="spinner" aria-label="Cargando"></div>
      <div class="loading-text">
        <h6 id="loadingTitle">Cargando información…</h6>
        <p id="loadingDesc">Estamos consultando filtros y resultados.</p>
      </div>
    </div>

    <div class="loading-bar" aria-hidden="true"><span></span></div>

    <div class="loading-error" id="loadingError">
      <p class="title"><i class="bi bi-exclamation-triangle-fill"></i> No se pudo cargar</p>
      <p class="msg" id="loadingErrorMsg">Hubo un problema consultando la información. Reintenta.</p>
      <div class="d-flex gap-2 mt-2 flex-wrap">
        <button type="button" class="btn btn-danger btn-modern" id="btnRetry">
          <i class="bi bi-arrow-repeat"></i> Reintentar
        </button>
        <button type="button" class="btn btn-outline-secondary btn-modern" id="btnCloseLoader">
          <i class="bi bi-x-lg"></i> Cerrar
        </button>
      </div>
    </div>
  </div>
</div>

<div class="content">
  <div class="pcoded-content">
    <div class="page-wrap">

      <div class="hero">
        <div class="inner">
          <div class="hero-title">
            <div class="hero-badge"><i class="bi bi-diagram-3" style="font-size:1.2rem;"></i></div>
            <div>
              <h4>Referidos · Consulta avanzada</h4>
              <div class="subtitle">País → Departamento → Municipio → (Bucaramanga) Secretaría → Contratista</div>
            </div>
          </div>

          <div class="meta-badges">
            <span class="badge-soft"><i class="bi bi-lightning-charge"></i> Auto-recarga</span>
            <span class="badge-soft"><i class="bi bi-diagram-3"></i> Cascada</span>
            <span class="badge-soft"><i class="bi bi-table"></i> DataTable</span>

            <button class="btn btn-primary btn-modern filters-toggle"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#filtersCollapse"
                    aria-expanded="false"
                    aria-controls="filtersCollapse">
              <i class="bi bi-funnel-fill"></i> Filtros
            </button>
          </div>
        </div>
      </div>

      <div class="filters-card">

        <!-- ✅ Header limpio + botones arriba -->
        <div class="filters-head">
          <div class="left">
            <div class="icon"><i class="bi bi-funnel-fill"></i></div>
            <div>
              <div class="title">Filtros</div>
            </div>
          </div>

          <div class="filters-actions">
            <button type="button" class="btn btn-outline-secondary btn-modern" id="btnClear">
              <i class="bi bi-eraser"></i> Limpiar
            </button>
            <button type="button" class="btn btn-outline-secondary btn-modern" id="btnReload">
              <i class="bi bi-arrow-clockwise"></i> Recargar
            </button>
          </div>
        </div>

        <!-- ✅ Chips en cascada (debajo del header, arriba de selects) -->
        <div class="selection-strip" id="selectionStrip" style="display:none;">
          <div class="selection-inner">
            <div class="sel-title">
              <i class="bi bi-check2-circle"></i> Selección actual
            </div>
            <div class="sel-chips" id="selChips"></div>
          </div>
        </div>

        <div class="collapse show" id="filtersCollapse">
          <div class="filters-body">
            <div class="row g-3">

              <div class="col-md-3" id="wrap_pais">
                <label class="form-label">País</label>
                <div class="field">
                  <i class="bi bi-globe-americas"></i>
                  <select id="f_pais" class="form-select">
                    <option value="">Cargando países…</option>
                  </select>
                </div>
              </div>

              <div class="col-md-3 d-none-soft" id="wrap_departamento">
                <label class="form-label">Departamento</label>
                <div class="field">
                  <i class="bi bi-geo-alt"></i>
                  <select id="f_departamento" class="form-select" disabled>
                    <option value="">Seleccione país</option>
                  </select>
                </div>
              </div>

              <div class="col-md-3 d-none-soft" id="wrap_tipo_gob">
                <label class="form-label">Tipo de Entidad</label>
                <div class="field">
                  <i class="bi bi-diagram-3"></i>
                  <select id="f_tipo_gob" class="form-select" disabled>
                    <option value="">Seleccione departamento</option>
                  </select>
                </div>
              </div>

              <div class="col-md-3 d-none-soft" id="wrap_item_gob">
                <label class="form-label" id="label_item_gob">Entidad</label>
                <div class="field">
                  <i class="bi bi-building-fill" id="icon_item_gob"></i>
                  <select id="f_item_gob" class="form-select" disabled>
                    <option value="">Seleccione tipo</option>
                  </select>
                </div>
              </div>

              <div class="col-md-3 d-none-soft" id="wrap_oficina">
                <label class="form-label">Oficina</label>
                <div class="field">
                  <i class="bi bi-briefcase"></i>
                  <select id="f_oficina" class="form-select" disabled>
                    <option value="">Seleccione entidad</option>
                  </select>
                </div>
              </div>

            </div>
          </div>
        </div>

      </div>

      <!-- Tabla de Contratistas (Principal) -->
      <div class="table-card d-none-soft" id="wrap_contratistas_table">
        <div class="table-head">
          <div class="t-left">
            <div class="t-icon"><i class="bi bi-person-badge"></i></div>
            <div>
              <div class="t-title">Contratistas</div>
              <div class="t-sub">Haz clic en "Ver Referidos" para ver detalles</div>
            </div>
          </div>
        </div>

        <div class="card-body p-3">
          <div class="table-responsive">
            <table id="tablaContratistas" class="table table-bordered table-striped w-100 mb-0">
              <thead>
                <tr>
                  <th>Contratista</th>
                  <th style="width: 150px;">Acciones</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Modal de Referidos -->
<div class="modal fade" id="modalReferidos" tabindex="-1" aria-labelledby="modalReferidosLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, rgba(13,110,253,.12), rgba(32,201,151,.10));">
        <h5 class="modal-title" id="modalReferidosLabel" style="font-weight: 950; letter-spacing: -.4px;">
          <i class="bi bi-people-fill"></i> Referidos de: <span id="nombreContratistaModal"></span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
          <table id="tablaReferidosModal" class="table table-bordered table-striped w-100 mb-0">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nombre referido</th>
                <th>Teléfono</th>
                <th>Subido por</th>
                <th>Municipio / Puesto</th>
                <th>Puesto votación</th>
                <th>Dirección puesto</th>
                <th>Mesa</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-modern" data-bs-dismiss="modal">
          <i class="bi bi-x-lg"></i> Cerrar
        </button>
      </div>
    </div>
  </div>
</div>

<?php include './admin/include/gerenic_footer.php'; ?>

<!-- jQuery (asegurar que esté cargado) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Feather Icons (para el sidebar) -->
<script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>
// Inicializar Feather Icons
if (typeof feather !== 'undefined') {
  feather.replace();
}

$(function(){

  const AJAX_BASE = "admin/ajax/";
  const DEFAULT_PAIS_ID = 52; // Colombia
  const DEFAULT_DPTO_ID = 68; // Santander
  const MUNICIPIO_OBJETIVO = "BUCARAMANGA";

  // =========================
  // LOADER PRO
  // =========================
  const $overlay = $('#loadingOverlay');
  const $title   = $('#loadingTitle');
  const $desc    = $('#loadingDesc');
  const $errBox  = $('#loadingError');
  const $errMsg  = $('#loadingErrorMsg');

  const activeTokens = new Set();
  let lastRetryFn = null;

  function loaderShow(t="Cargando…", d="Procesando información…"){
    $title.text(t);
    $desc.text(d);
    $errBox.hide();
    $overlay.stop(true,true).fadeIn(120).attr('aria-hidden','false');
  }

  function loaderHideIfDone(){
    if(activeTokens.size === 0){
      $overlay.stop(true,true).fadeOut(140).attr('aria-hidden','true');
    }
  }

  function loaderStart(token, t, d, retryFn){
    activeTokens.add(token);
    if(typeof retryFn === 'function') lastRetryFn = retryFn;
    loaderShow(t, d);
  }

  function loaderEnd(token){
    activeTokens.delete(token);
    loaderHideIfDone();
  }

  function loaderResetHard(){
    activeTokens.clear();
    $errBox.hide();
    loaderHideIfDone();
  }

  function loaderError(msg, retryFn){
    if(typeof retryFn === 'function') lastRetryFn = retryFn;
    activeTokens.add('ERROR');
    loaderShow("No se pudo cargar", "Revisa tu conexión o el endpoint. Puedes reintentar.");
    $errMsg.text(msg || "Hubo un problema consultando la información. Reintenta.");
    $errBox.stop(true,true).fadeIn(120);
  }

  function startFailsafe(token, ms = 30000){
    setTimeout(() => {
      if(activeTokens.has(token)){
        activeTokens.delete(token);
        loaderHideIfDone();
      }
    }, ms);
  }

  $('#btnRetry').on('click', function(){
    $errBox.hide();
    activeTokens.delete('ERROR');
    loaderHideIfDone();
    if(typeof lastRetryFn === "function") lastRetryFn();
  });

  $('#btnCloseLoader').on('click', function(){
    loaderResetHard();
  });

  // =========================
  // HELPERS
  // =========================
  function normalizeResponse(res){
    if (Array.isArray(res)) return res;
    if (res && Array.isArray(res.data)) return res.data;
    return [];
  }

  function resetSelect($sel, placeholder){
    $sel.html(`<option value="">${placeholder}</option>`).prop('disabled', true);
  }

  function showWrap($wrap, show){
    $wrap.toggleClass('d-none-soft', !show);
  }

  function loadSelect(url, data, $select, placeholder, mapper){
    const token = `SEL:${url}:${Date.now()}`;
    $select.prop('disabled', true).html(`<option value="">Cargando...</option>`);
    loaderStart(token, "Cargando filtros…", "Estamos consultando opciones para los select.", null);
    startFailsafe(token, 25000);

    return $.ajax({
      url, type:'POST', data, dataType:'json',
      cache:false, timeout: 25000
    }).done(function(res){
      const rows = normalizeResponse(res);
      let opt = `<option value="">${placeholder}</option>`;
      rows.forEach(r => opt += mapper(r));
      $select.html(opt).prop('disabled', false);
    }).fail(function(xhr){
      console.error('AJAX error', url, xhr.responseText);
      $select.html(`<option value="">Error (${xhr.status}) al cargar</option>`).prop('disabled', true);
      loaderError(`Error cargando filtros (${xhr.status}).`, null);
    }).always(function(){
      loaderEnd(token);
      updateSelectionChips(); // ✅ refresca chips al terminar cualquier select
    });
  }

  // =========================
  // SELECTS
  // =========================
  const $pais       = $('#f_pais');
  const $dpto       = $('#f_departamento');
  const $tipoGob    = $('#f_tipo_gob');
  const $itemGob    = $('#f_item_gob');
  const $oficina    = $('#f_oficina');

  const $wrapDpto = $('#wrap_departamento');
  const $wrapTipoGob = $('#wrap_tipo_gob');
  const $wrapItemGob = $('#wrap_item_gob');
  const $wrapOfi  = $('#wrap_oficina');
  const $wrapConTable = $('#wrap_contratistas_table');

  let selectedContratista = null; // Variable para guardar el contratista seleccionado
  let tableReferidosModal = null; // DataTable del modal
  let tiposGobData = []; // Guardar datos de tipos para acceder al nombre
  let currentTipoRelacion = ''; // Guardar la relación del tipo actual

  // Mapeo de iconos por tipo
  const iconosPorTipo = {
    'tbl_secretarias': 'bi-building',
    'tbl_secretarias_gob': 'bi-building',
    'tbl_desentralizados': 'bi-diagram-2',
    'tbl_desentralizados_gob': 'bi-diagram-2',
    'tbl_hospitales': 'bi-hospital',
    'tbl_lideres_amigos': 'bi-people',
    'tbl_empresas': 'bi-briefcase-fill',
    'tbl_oficinas': 'bi-door-open',
    'tbl_oficinas_gob': 'bi-door-open',
    'tbl_asesores': 'bi-person-badge'
  };

  // Tipos que tienen oficinas asociadas (solo secretarías)
  const tiposConOficina = ['tbl_secretarias'];

  function resetCascadeFrom(level){
    if(level === 'pais'){
      resetSelect($dpto,'Seleccione país');
      resetSelect($tipoGob,'Seleccione departamento');
      resetSelect($itemGob,'Seleccione tipo');
      resetSelect($oficina,'Seleccione entidad');
      selectedContratista = null;
      currentTipoRelacion = '';

      showWrap($wrapDpto, false);
      showWrap($wrapTipoGob, false);
      showWrap($wrapItemGob, false);
      showWrap($wrapOfi, false);
      showWrap($wrapConTable, false);
      clearContratistasTable();
    }
    if(level === 'dpto'){
      resetSelect($tipoGob,'Seleccione departamento');
      resetSelect($itemGob,'Seleccione tipo');
      resetSelect($oficina,'Seleccione entidad');
      selectedContratista = null;
      currentTipoRelacion = '';

      showWrap($wrapTipoGob, false);
      showWrap($wrapItemGob, false);
      showWrap($wrapOfi, false);
      showWrap($wrapConTable, false);
      clearContratistasTable();
    }
    if(level === 'tipo_gob'){
      resetSelect($itemGob,'Seleccione tipo');
      resetSelect($oficina,'Seleccione entidad');
      selectedContratista = null;
      currentTipoRelacion = '';

      showWrap($wrapItemGob, false);
      showWrap($wrapOfi, false);
      showWrap($wrapConTable, false);
      clearContratistasTable();
    }
    if(level === 'item_gob'){
      resetSelect($oficina,'Seleccione entidad');
      showWrap($wrapOfi, false);
      showWrap($wrapConTable, false);
      clearContratistasTable();
    }
  }

  function esColombia(){
    return String($pais.val() || "") === String(DEFAULT_PAIS_ID);
  }

  // =========================
  // TABLA DE CONTRATISTAS
  // =========================
  function clearContratistasTable(){
    $('#tablaContratistas tbody').empty();
  }

  function loadContratistasTable(secretaria, oficina = 0){
    loadContratistasTableFull(secretaria, oficina, 0, 0, '');
  }

  function loadContratistasTableFull(secretaria, oficina = 0, tipoGob = 0, itemGob = 0, tipoRelacion = ''){
    const token = `CONTRAT:${Date.now()}`;
    loaderStart(token, "Cargando contratistas…", "Consultando lista de contratistas.", null);
    startFailsafe(token, 25000);

    $.ajax({
      url: AJAX_BASE + 'get_contratistas_by_secretaria.php',
      type: 'POST',
      data: {
        secretaria: secretaria,
        departamento: $dpto.val(),
        oficina: oficina || 0,
        tipo_gob: tipoGob || 0,
        item_gob: itemGob || 0,
        tipo_relacion: tipoRelacion || ''
      },
      dataType: 'json',
      cache: false,
      timeout: 25000
    }).done(function(res){
      const rows = normalizeResponse(res);
      let html = '';

      if(rows.length === 0){
        html = '<tr><td colspan="2" class="text-center text-muted">No hay contratistas disponibles</td></tr>';
      } else {
        rows.forEach(r => {
          const nombre = r.nombre || r.id || '';
          const totalReferidos = parseInt(r.total_referidos || 0);
          const hasReferidos = totalReferidos > 0;

          html += `
            <tr>
              <td>
                <strong>${nombre}</strong>
              </td>
              <td class="text-center">
                <button type="button"
                        class="btn btn-${hasReferidos ? 'primary' : 'secondary'} btn-sm btn-modern btn-ver-referidos"
                        data-contratista="${nombre}"
                        ${!hasReferidos ? 'disabled' : ''}>
                  <i class="bi bi-eye"></i> Ver Referidos
                </button>
              </td>
            </tr>
          `;
        });
      }

      $('#tablaContratistas tbody').html(html);
      showWrap($wrapConTable, true);

    }).fail(function(xhr){
      console.error('Error loading contratistas', xhr.responseText);
      $('#tablaContratistas tbody').html(
        '<tr><td colspan="2" class="text-center text-danger">Error al cargar contratistas</td></tr>'
      );
      loaderError(`Error cargando contratistas (${xhr.status}).`, null);
    }).always(function(){
      loaderEnd(token);
    });
  }

  // Event delegation para botones de Ver Referidos
  $(document).on('click', '.btn-ver-referidos', function(){
    const contratista = $(this).data('contratista');
    selectedContratista = contratista;

    // Actualizar nombre en el modal
    $('#nombreContratistaModal').text(contratista);

    // Abrir modal
    const modal = new bootstrap.Modal(document.getElementById('modalReferidos'));
    modal.show();

    // Cargar datos en la tabla del modal
    loadReferidosModal(contratista);
  });

  function loadReferidosModal(contratista){
    // Destruir tabla existente si ya fue inicializada
    if(tableReferidosModal){
      tableReferidosModal.destroy();
      $('#tablaReferidosModal tbody').empty();
    }

    console.log('Loading referidos for contratista:', contratista); // DEBUG

    // Inicializar DataTable del modal
    tableReferidosModal = $('#tablaReferidosModal').DataTable({
      processing: true,
      serverSide: false,
      responsive: false,
      scrollX: true,
      deferRender: true,
      pageLength: 25,
      lengthMenu: [[10,25,50,100],[10,25,50,100]],
      order: [],
      language: {
        url: "https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json",
        emptyTable: "No hay referidos para este contratista."
      },
      ajax: function(dtData, callback, settings){
        const token = "MODAL_DT";
        loaderStart(token, "Cargando referidos…", "Consultando referidos del contratista.", null);
        startFailsafe(token, 30000);

        const esSecretaria = (currentTipoRelacion === 'tbl_secretarias' || currentTipoRelacion === 'tbl_secretarias_gob');
        const payload = {
          ...dtData,
          pais: $pais.val(),
          departamento: $dpto.val(),
          municipio: 0,
          secretaria: (esSecretaria ? $itemGob.val() : 0),
          oficina: $oficina.val() || 0,
          contratista: contratista,
          tipo_relacion: currentTipoRelacion,
          item_gob: $itemGob.val() || 0,
          // Compatibilidad
          dep: $dpto.val(),
          mun: 0,
          sec: (esSecretaria ? $itemGob.val() : 0),
          ofi: $oficina.val() || 0,
          cont: contratista
        };

        console.log('Payload enviado:', payload); // DEBUG

        $.ajax({
          url: AJAX_BASE + 'referidos_list.php',
          type: 'POST',
          dataType: 'json',
          data: payload,
          cache: false,
          timeout: 30000
        }).done(function(json){
          console.log('Response recibido:', json); // DEBUG
          callback(json && json.data ? json : { data: (Array.isArray(json) ? json : []) });
        }).fail(function(xhr, status){
          console.error('Modal DT Ajax error', status, xhr.responseText);
          callback({ data: [] });
          loaderError("Error cargando referidos en el modal.", null);
        }).always(function(){
          loaderEnd(token);
        });
      },
      columns: [
        { data: 'id', defaultContent: '' },
        { data: 'nombre_referido', defaultContent: '' },
        { data: 'telefono', defaultContent: '' },
        { data: 'subido_por', defaultContent: '' },
        { data: 'municipio_puesto', defaultContent: '' },
        { data: 'puesto_votacion', defaultContent: '' },
        { data: 'direccion_puesto', defaultContent: '' },
        { data: 'mesa', defaultContent: '' }
      ]
    });
  }

  // =========================
  // CHIPS (en cascada)
  // =========================
  function txtSel($sel){
    const t = ($sel.find('option:selected').text() || '').trim();
    if(!t) return '';
    if(/cargando|seleccione/i.test(t)) return '';
    return t;
  }
  function hasVal($sel){
    return (($sel.val() || '').toString().trim() !== '');
  }

  function updateSelectionChips(){
    const chips = [];

    if(hasVal($pais)){
      chips.push(`<span class="sel-chip pais"><i class="bi bi-globe-americas"></i><span class="k">País:</span><span class="v">${txtSel($pais)}</span></span>`);
    }
    if(hasVal($dpto)){
      chips.push(`<span class="sel-chip dpto"><i class="bi bi-geo-alt"></i><span class="k">Departamento:</span><span class="v">${txtSel($dpto)}</span></span>`);
    }
    if(hasVal($tipoGob)){
      chips.push(`<span class="sel-chip mun"><i class="bi bi-diagram-3"></i><span class="k">Tipo:</span><span class="v">${txtSel($tipoGob)}</span></span>`);
    }
    if(hasVal($itemGob)){
      const tipoNombre = txtSel($tipoGob) || 'Entidad';
      const iconClass = iconosPorTipo[currentTipoRelacion] || 'bi-building-fill';
      chips.push(`<span class="sel-chip sec"><i class="bi ${iconClass}"></i><span class="k">${tipoNombre}:</span><span class="v">${txtSel($itemGob)}</span></span>`);
    }
    if(hasVal($oficina)){
      chips.push(`<span class="sel-chip cont"><i class="bi bi-briefcase"></i><span class="k">Oficina:</span><span class="v">${txtSel($oficina)}</span></span>`);
    }

    $('#selChips').html(chips.join(''));
    $('#selectionStrip').toggle(chips.length > 0);
  }

  // Ya no hay tabla principal de referidos
  // Todo se maneja en el modal

  // =========================
  // INIT
  // =========================
  resetCascadeFrom('pais');
  updateSelectionChips();

  loadSelect(
    AJAX_BASE + 'get_paises.php',
    {},
    $pais,
    'Seleccione país',
    r => `<option value="${r.id}">${r.nombre}</option>`
  ).done(function(){
    $pais.val(DEFAULT_PAIS_ID);
    $pais.trigger('change');
  });

  // =========================
  // CASCADA
  // =========================
  $pais.on('change', function(){
    resetCascadeFrom('pais');
    updateSelectionChips();

    const pais = $(this).val();
    if(!pais) return;

    showWrap($wrapDpto, true);

    loadSelect(
      AJAX_BASE + 'get_departamentos_by_pais.php',
      {pais},
      $dpto,
      'Seleccione departamento',
      r => `<option value="${r.id}" data-nombre="${(r.nombre||'').toUpperCase()}">${r.nombre}</option>`
    ).done(function(){
      // Si es Colombia, seleccionar Santander por defecto
      if(String(pais) === String(DEFAULT_PAIS_ID)){
        $dpto.val(DEFAULT_DPTO_ID);
        $dpto.trigger('change');
      }
    }).always(function(){
      updateSelectionChips();
    });
  });

  $dpto.on('change', function(){
    resetCascadeFrom('dpto');
    updateSelectionChips();

    const departamento = $(this).val();
    if(!departamento) return;

    // Mostrar y cargar tipos de entidad
    showWrap($wrapTipoGob, true);
    loadTiposGob();
  });

  // Función para cargar tipos de gobierno
  function loadTiposGob(){
    const token = `TIPO_GOB:${Date.now()}`;
    $tipoGob.prop('disabled', true).html(`<option value="">Cargando...</option>`);
    loaderStart(token, "Cargando tipos…", "Consultando tipos de entidad.", null);
    startFailsafe(token, 25000);

    $.ajax({
      url: AJAX_BASE + 'get_tipos_otros_gob.php',
      type: 'POST',
      data: {},
      dataType: 'json',
      cache: false,
      timeout: 25000
    }).done(function(res){
      const rows = normalizeResponse(res);
      tiposGobData = rows;
      let opt = `<option value="">Seleccione tipo</option>`;
      rows.forEach(r => {
        opt += `<option value="${r.id}" data-relacion="${r.tbl_relacion}">${r.nombre}</option>`;
      });
      $tipoGob.html(opt).prop('disabled', false);
    }).fail(function(xhr){
      console.error('AJAX error tipos gob', xhr.responseText);
      $tipoGob.html(`<option value="">Error al cargar</option>`).prop('disabled', true);
    }).always(function(){
      loaderEnd(token);
      updateSelectionChips();
    });
  }

  // Evento cambio de tipo de gobierno
  $tipoGob.on('change', function(){
    resetCascadeFrom('tipo_gob');
    updateSelectionChips();

    const tipoId = $(this).val();
    const tipoRelacion = $(this).find('option:selected').data('relacion');
    const tipoNombre = $(this).find('option:selected').text();

    if(!tipoId) return;

    currentTipoRelacion = tipoRelacion;

    // Actualizar label e icono del siguiente filtro
    $('#label_item_gob').text(tipoNombre);
    const iconClass = iconosPorTipo[tipoRelacion] || 'bi-building-fill';
    $('#icon_item_gob').attr('class', `bi ${iconClass}`);

    // Mostrar y cargar items del tipo seleccionado
    showWrap($wrapItemGob, true);

    loadSelect(
      AJAX_BASE + 'get_items_by_tipo_gob.php',
      {tipo_id: tipoId},
      $itemGob,
      `Seleccione ${tipoNombre.toLowerCase()}`,
      r => `<option value="${r.id}">${r.nombre}</option>`
    ).always(function(){
      updateSelectionChips();
    });
  });

  // Evento cambio de item (entidad seleccionada)
  $itemGob.on('change', function(){
    resetCascadeFrom('item_gob');
    updateSelectionChips();

    const itemId = $(this).val();
    if(!itemId) return;

    // Si el tipo es SECRETARIAS u OFICINAS, mostrar el filtro de oficinas
    if(tiposConOficina.includes(currentTipoRelacion)){
      showWrap($wrapOfi, true);

      loadSelect(
        AJAX_BASE + 'get_oficinas_by_secretaria.php',
        {secretaria: itemId},
        $oficina,
        'Seleccione oficina',
        r => `<option value="${r.id}">${r.nombre}</option>`
      ).always(function(){
        updateSelectionChips();
      });
    }

    // Cargar tabla de contratistas
    const esSecretariaItem = (currentTipoRelacion === 'tbl_secretarias' || currentTipoRelacion === 'tbl_secretarias_gob');
    loadContratistasTableFull(
      esSecretariaItem ? itemId : 0,
      0,
      $tipoGob.val(),
      itemId,
      currentTipoRelacion
    );
    showWrap($wrapConTable, true);
  });

  $oficina.on('change', function(){
    // Filtro de oficina - recargar tabla de contratistas con filtro
    updateSelectionChips();
    reloadContratistasWithFilters();
  });

  // Función para recargar contratistas con todos los filtros
  function reloadContratistasWithFilters(){
    const itemId = $itemGob.val();
    if(!itemId) return;

    const oficina = $oficina.val() || 0;
    const tipoGob = $tipoGob.val() || 0;
    const esSecretariaReload = (currentTipoRelacion === 'tbl_secretarias' || currentTipoRelacion === 'tbl_secretarias_gob');

    loadContratistasTableFull(
      esSecretariaReload ? itemId : 0,
      oficina,
      tipoGob,
      itemId,
      currentTipoRelacion
    );
  }

  $('#btnReload').on('click', function(){
    const itemId = $itemGob.val();
    if(itemId){
      reloadContratistasWithFilters();
    }
  });

  $('#btnClear').on('click', function(){
    $pais.val(DEFAULT_PAIS_ID);
    resetCascadeFrom('pais');
    $pais.trigger('change');
    updateSelectionChips();
  });

});
</script>

</body>
</html>
