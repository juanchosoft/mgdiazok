<?php
include './admin/include/head.php';
require_once './admin/include/generic_classes.php';

// Permisos
$permissions = [
  'view'   => SessionData::getPermission(23),
  'create' => SessionData::getPermission(24),
  'edit'   => SessionData::getPermission(25),
];

if (!$permissions['view']) {
  require_once 'permiso_denegado.php';
  exit;
}

$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$ajaxUrl  = $basePath . '/admin/ajax/listado_mesas_votacion_ajax.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    .listado-wrap{
      margin-top: 18px;
      background: #fff;
      border: 1px solid rgba(2,6,23,.10);
      border-radius: 14px;
      padding: 14px;
      box-shadow: 0 10px 26px rgba(2,6,23,.06);
    }
    .listado-topbar{
      display:flex; align-items:center; justify-content:space-between;
      gap: 12px; flex-wrap: wrap; margin-bottom: 12px;
    }
    .listado-title{ margin:0; font-weight: 800; font-size: 18px; color:#0f172a; }
    .listado-subtitle{ margin:0; color:#64748b; font-size: 13px; }

    /* ✅ FILTRO PRO */
    .filters-pro{
      border: 1px solid rgba(2,6,23,.10);
      border-radius: 16px;
      padding: 12px;
      background: #f8fafc;
      box-shadow: inset 0 0 0 1px rgba(255,255,255,.6);
      margin-bottom: 12px;
    }
    .filters-pro .form-label{
      font-size: 12px; color:#334155; margin-bottom: 4px; font-weight: 800;
    }
    .filters-pro .form-select,
    .filters-pro .form-control{
      border-radius: 12px;
    }
    .filters-pro .btn{ border-radius: 12px; }
    .filters-actions{
      display:flex; gap:10px; flex-wrap:wrap; align-items:center; justify-content:space-between;
      margin-top: 10px;
    }
    .counter-badge{
      display:inline-flex; align-items:center; gap:8px;
      padding: 6px 10px;
      border-radius: 999px;
      background: #fff;
      border: 1px solid rgba(2,6,23,.10);
      color:#0f172a;
      font-weight: 800;
      font-size: 12px;
    }

    .group-card{
      border: 1px solid rgba(2,6,23,.10);
      border-radius: 14px;
      padding: 12px;
      margin-bottom: 14px;
      background: #fff;
      page-break-inside: avoid;
    }
    .group-head{ display:flex; align-items:flex-start; justify-content:space-between; gap: 12px; margin-bottom: 10px; flex-wrap: wrap; }
    .head-left{ display:flex; flex-direction:column; gap: 4px; min-width: 280px; }
    .chip{
      display:inline-flex; align-items:center; gap: 6px;
      padding: 6px 10px; border-radius: 999px;
      background: rgba(13,110,253,.10);
      border: 1px solid rgba(13,110,253,.18);
      color:#0b5ed7; font-weight: 800; font-size: 12px; width: fit-content;
    }
    .head-meta{ color:#334155; font-size: 13px; line-height: 1.35; }
    .head-meta b{ color:#0f172a; }

    .table thead th{ white-space: nowrap; font-size: 12px; color:#334155; }
    .table td{ font-size: 13px; vertical-align: middle; }

    .name-phone{ display:flex; flex-direction:column; gap:2px; }
    .name-phone .n{ font-weight: 800; color:#0f172a; line-height:1.15; }
    .name-phone .p{ font-size: 12px; color:#64748b; line-height:1.15; }

    .print-line{ display:none; border-top: 2px solid #111; margin: 10px 0 0 0; }

    .mini-loader{
      display:flex; align-items:center; gap:10px; padding: 12px;
      border: 1px dashed rgba(2,6,23,.18); border-radius: 12px;
      color:#334155; background: #f8fafc;
    }
    .mini-spin{
      width:18px;height:18px;border-radius:50%;
      border:3px solid rgba(2,6,23,.15);
      border-top-color: rgba(13,110,253,.85);
      animation: spin 1s linear infinite;
    }
    @keyframes spin{ to{ transform: rotate(360deg); } }

    @media print{
      .no-print{ display:none !important; }
      .group-card{ border: 0 !important; border-radius: 0 !important; padding: 0 !important; margin-bottom: 18px !important; }
      .print-line{ display:block !important; }
      @page{ margin: 12mm; }
    }
  </style>
</head>

<body>
<main class="main" id="top">
  <?php include './admin/include/navbar.php'; ?>
  <?php include './admin/include/header.php'; ?>

  <div class="content">
    <div class="pb-5">
      <div class="col-12 col-xxl-20">

        <div class="listado-wrap" id="printArea">
          <div class="listado-topbar no-print">
            <div>
              <p class="listado-title mb-0">Listado por Mesa / Puesto / Ciudad</p>
              <p class="listado-subtitle">Filtra por departamento, ciudad, puesto, mesa o busca por nombre/teléfono.</p>
            </div>

            <div class="d-flex gap-2">
              <button type="button" class="btn btn-outline-primary" id="btnReloadListado">
                <i class="bi bi-arrow-clockwise"></i> Actualizar
              </button>
              <button type="button" class="btn btn-primary" id="btnPrintListado">
                <i class="bi bi-printer"></i> Imprimir limpio
              </button>
            </div>
          </div>

          <!-- ✅ FILTROS PRO -->
          <div class="filters-pro no-print">
            <div class="row g-2">
              <div class="col-12 col-lg-4">
                <label class="form-label" for="fBuscar"><i class="bi bi-search"></i> Buscar</label>
                <input type="text" class="form-control" id="fBuscar"
                       placeholder="Nombre, teléfono, contratista, mesa, dirección...">
              </div>

              <!-- ✅ NUEVO: DEPARTAMENTO -->
              <div class="col-12 col-md-6 col-lg-2">
                <label class="form-label" for="fDepartamento"><i class="bi bi-map"></i> Departamento</label>
                <select class="form-select" id="fDepartamento">
                  <option value="">Todos</option>
                </select>
              </div>

              <div class="col-12 col-md-6 col-lg-2">
                <label class="form-label" for="fCiudad"><i class="bi bi-geo-alt"></i> Ciudad</label>
                <select class="form-select" id="fCiudad">
                  <option value="">Todas</option>
                </select>
              </div>

              <div class="col-12 col-md-6 col-lg-2">
                <label class="form-label" for="fPuesto"><i class="bi bi-building"></i> Puesto</label>
                <select class="form-select" id="fPuesto">
                  <option value="">Todos</option>
                </select>
              </div>

              <div class="col-12 col-md-6 col-lg-2">
                <label class="form-label" for="fMesa"><i class="bi bi-list-ol"></i> Mesa</label>
                <select class="form-select" id="fMesa">
                  <option value="">Todas</option>
                </select>
              </div>
            </div>

            <div class="filters-actions">
              <div class="d-flex gap-2 flex-wrap">
                <button type="button" class="btn btn-outline-secondary" id="btnClearFilters">
                  <i class="bi bi-x-circle"></i> Limpiar filtros
                </button>
              </div>

              <div class="counter-badge" id="counterBadge">
                <i class="bi bi-funnel"></i> <span id="counterText">0 resultados</span>
              </div>
            </div>
          </div>

          <div id="listadoContainer">
            <div class="mini-loader">
              <span class="mini-spin"></span>
              <span>Cargando listado…</span>
            </div>
          </div>

        </div>

      </div>
    </div>
  </div>
</main>

<script src="vendors/bootstrap/bootstrap.min.js"></script>
<script src="vendors/feather-icons/feather.min.js"></script>
<script>feather.replace();</script>

<script src="https://unpkg.com/@googlemaps/markerclusterer/dist/index.min.js"></script>
<script src="https://unpkg.com/topojson-client@3/dist/topojson-client.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
(function(){
  const ajaxUrl = <?= json_encode($ajaxUrl, JSON_UNESCAPED_SLASHES) ?>;

  const $box     = $('#listadoContainer');
  const $fBuscar = $('#fBuscar');
  const $fDep    = $('#fDepartamento');
  const $fCiudad = $('#fCiudad');
  const $fPuesto = $('#fPuesto');
  const $fMesa   = $('#fMesa');
  const $counter = $('#counterText');

  let originalData = [];

  function esc(s){
    return String(s ?? '')
      .replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;')
      .replaceAll('"','&quot;').replaceAll("'","&#039;");
  }

  function normalizeFullName(nombre, apellido){
    const n = String(nombre ?? '').trim();
    const a = String(apellido ?? '').trim();
    return (n + ' ' + a).replace(/\s+/g,' ').trim();
  }

  function normalizeKey(s){ return String(s ?? '').trim(); }

  function uniqueSorted(arr){
    const set = new Set();
    arr.forEach(v => { const x = normalizeKey(v); if (x) set.add(x); });
    return Array.from(set).sort((a,b)=>a.localeCompare(b,'es',{sensitivity:'base'}));
  }

  // ✅ Detecta el campo "departamento" aunque venga con otro nombre
  function getDepartamentoFromHead(h){
    if (!h) return '';
    return normalizeKey(
      h.departamento ??
      h.codigo_departamento ??
      h.departamento_puesto ??
      h.depto ??
      h.dep ??
      ''
    );
  }

  // ✅ Construye un "blob" para búsqueda full-text (grupo + filas)
  function makeSearchBlob(g){
    const h = g.head || {};
    const rows = g.rows || [];
    const dep = getDepartamentoFromHead(h);

    const headBlob = [
      dep,
      h.mesa,
      h.direccion_puesto,
      h.puesto_votacion,
      h.municipio_puesto
    ].map(v=>String(v??'')).join(' | ');

    const rowsBlob = rows.map(r=>{
      const fullName = normalizeFullName(r.nombre, r.apellido);
      const tel = String(r.telefono ?? '').trim();
      const con = String(r.contratista ?? '').trim();
      return [fullName, tel, con].join(' ');
    }).join(' || ');

    return (headBlob + ' || ' + rowsBlob).toLowerCase();
  }

  // ✅ UTIL: set options de un select preservando valor si sigue existiendo
  function setSelectOptions($sel, items, defaultLabel, keepValue){
    const prev = keepValue ? ($sel.val() || '') : '';
    const opts = ['<option value="">' + esc(defaultLabel) + '</option>']
      .concat(items.map(v => `<option value="${esc(v)}">${esc(v)}</option>`))
      .join('');
    $sel.html(opts);

    if (keepValue && prev && items.includes(prev)) $sel.val(prev);
    else if (!keepValue) $sel.val('');
    else if (prev && !items.includes(prev)) $sel.val('');
  }

  /**
   * ✅ Filtros en cascada:
   * - opciones de Ciudad dependen de Departamento
   * - opciones de Puesto dependen de Departamento + Ciudad
   * - opciones de Mesa dependen de Departamento + Ciudad + Puesto
   */
  function rebuildDependentFilters(){
    const depSel    = $fDep.val() || '';
    const ciudadSel = $fCiudad.val() || '';
    const puestoSel = $fPuesto.val() || '';

    // 0) Ciudades disponibles según departamento
    const ciudades = [];
    originalData.forEach(g=>{
      const h = g.head || {};
      const dep = getDepartamentoFromHead(h);
      const c = normalizeKey(h.municipio_puesto);
      if (depSel && dep !== depSel) return;
      if (c) ciudades.push(c);
    });

    const ciudadesUni = uniqueSorted(ciudades);
    setSelectOptions($fCiudad, ciudadesUni, 'Todas', true);

    const ciudadNow = $fCiudad.val() || '';

    // 1) Puestos disponibles según departamento + ciudad
    const puestos = [];
    originalData.forEach(g=>{
      const h = g.head || {};
      const dep = getDepartamentoFromHead(h);
      const c = normalizeKey(h.municipio_puesto);
      const p = normalizeKey(h.puesto_votacion);
      if (depSel && dep !== depSel) return;
      if (ciudadNow && c !== ciudadNow) return;
      if (p) puestos.push(p);
    });

    const puestosUni = uniqueSorted(puestos);
    setSelectOptions($fPuesto, puestosUni, 'Todos', true);

    const puestoNow = $fPuesto.val() || '';

    // 2) Mesas disponibles según departamento + ciudad + puesto
    const mesas = [];
    originalData.forEach(g=>{
      const h = g.head || {};
      const dep = getDepartamentoFromHead(h);
      const c = normalizeKey(h.municipio_puesto);
      const p = normalizeKey(h.puesto_votacion);
      const m = normalizeKey(h.mesa);
      if (depSel && dep !== depSel) return;
      if (ciudadNow && c !== ciudadNow) return;
      if (puestoNow && p !== puestoNow) return;
      if (m) mesas.push(m);
    });

    const mesasUni = uniqueSorted(mesas);
    setSelectOptions($fMesa, mesasUni, 'Todas', true);
  }

  /**
   * ✅ Aplica filtros actuales a los grupos:
   * - Departamento / Ciudad / Puesto / Mesa (cascada)
   * - Buscar (full-text)
   */
  function applyFilters(data){
    const dep    = $fDep.val() || '';
    const ciudad = $fCiudad.val() || '';
    const puesto = $fPuesto.val() || '';
    const mesa   = $fMesa.val() || '';
    const q      = ($fBuscar.val() || '').trim().toLowerCase();

    return (data || []).filter(g=>{
      const h = g.head || {};
      const d = getDepartamentoFromHead(h);
      const c = normalizeKey(h.municipio_puesto);
      const p = normalizeKey(h.puesto_votacion);
      const m = normalizeKey(h.mesa);

      if (dep    && d !== dep) return false;
      if (ciudad && c !== ciudad) return false;
      if (puesto && p !== puesto) return false;
      if (mesa   && m !== mesa) return false;

      if (q){
        const blob = makeSearchBlob(g);
        if (!blob.includes(q)) return false;
      }
      return true;
    });
  }

  function render(data){
    if(!data || !data.length){
      $counter.text('0 resultados');
      $box.html('<div class="alert alert-warning mb-0">No hay información para mostrar con esos filtros.</div>');
      return;
    }

    let html = '';
    let totalRows = 0;

    data.forEach((g) => {
      const h = g.head || {};
      const rows = g.rows || [];
      const dep = getDepartamentoFromHead(h);

      totalRows += rows.length;

      html += `
        <div class="group-card">
          <div class="group-head">
            <div class="head-left">
              <div class="chip"><i class="bi bi-list-ol"></i> Mesa: ${esc(h.mesa)}</div>
              <div class="head-meta">
                ${dep ? `<div><b>Departamento:</b> ${esc(dep)}</div>` : ``}
                <div><b>Ciudad:</b> ${esc(h.municipio_puesto)}</div>
                <div><b>Puesto:</b> ${esc(h.puesto_votacion)}</div>
                <div><b>Dirección:</b> ${esc(h.direccion_puesto)}</div>
              </div>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
              <thead class="table-light">
                <tr>
                  <th style="width:60px">#</th>
                  <th>Nombre completo / Teléfono</th>
                  <th style="width:260px">Contratista</th>
                </tr>
              </thead>
              <tbody>
      `;

      if(rows.length){
        rows.forEach((r, i) => {
          const fullName = normalizeFullName(r.nombre, r.apellido);
          const phone    = String(r.telefono ?? '').trim();

          html += `
            <tr>
              <td>${i + 1}</td>
              <td>
                <div class="name-phone">
                  <div class="n">${esc(fullName || '—')}</div>
                  <div class="p">${phone ? ('📞 ' + esc(phone)) : '<span class="text-muted">Sin teléfono</span>'}</div>
                </div>
              </td>
              <td>${esc(r.contratista ?? '')}</td>
            </tr>
          `;
        });
      } else {
        html += `<tr><td colspan="3" class="text-muted">Sin registros.</td></tr>`;
      }

      html += `
              </tbody>
            </table>
          </div>

          <div class="print-line"></div>
        </div>
      `;
    });

    $counter.text(`${data.length} grupos · ${totalRows} personas`);
    $box.html(html);
  }

  function renderFromOriginal(){
    rebuildDependentFilters();
    const filtered = applyFilters(originalData);
    render(filtered);
  }

  function debounce(fn, ms){
    let t = null;
    return function(){
      clearTimeout(t);
      const args = arguments;
      t = setTimeout(()=>fn.apply(null,args), ms);
    };
  }

  function load(){
    $box.html(`
      <div class="mini-loader">
        <span class="mini-spin"></span>
        <span>Cargando listado…</span>
      </div>
    `);

    $.ajax({
      url: ajaxUrl,
      method: 'POST',
      dataType: 'json',
      timeout: 30000
    })
    .done(function(res){
      if(!res || res.ok !== true){
        $box.html('<div class="alert alert-danger mb-0">No se pudo cargar el listado.</div>');
        return;
      }

      originalData = res.data || [];

      // ✅ Cargar Departamentos (top-level)
      const deps = [];
      originalData.forEach(g=>{
        const h = g.head || {};
        const d = getDepartamentoFromHead(h);
        if (d) deps.push(d);
      });

      const depsUni = uniqueSorted(deps);
      setSelectOptions($fDep, depsUni, 'Todos', true);

      // ✅ Si no existe departamento en data, no rompemos nada (queda en "Todos")
      // (Opcional) si quieres ocultarlo cuando no haya data:
      // if(!depsUni.length){ $fDep.closest('.col-12').hide(); }

      renderFromOriginal();
    })
    .fail(function(xhr){
      let msg = 'Error de comunicación con el servidor.';
      if(xhr && xhr.responseJSON && xhr.responseJSON.msg) msg = xhr.responseJSON.msg;
      $box.html('<div class="alert alert-danger mb-0">'+esc(msg)+'</div>');
    });
  }

  function printClean(){
    const area = document.getElementById('printArea');
    if(!area){ window.print(); return; }

    const clone = area.cloneNode(true);
    clone.querySelectorAll('.no-print').forEach(el => el.remove());

    const htmlToPrint = clone.innerHTML;

    const w = window.open('', '_blank', 'width=980,height=720');
    if(!w){ window.print(); return; }

    w.document.open();
    w.document.write(`<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Impresión listado</title>
  <style>
    *{ box-sizing:border-box; }
    body{ margin:0; padding:12mm; font-family: Arial, Helvetica, sans-serif; color:#0f172a; }
    .group-card{ page-break-inside: avoid; margin:0 0 14px 0; padding:0 0 14px 0; border-bottom:2px solid #111; }
    .chip{ display:inline-block; font-weight:800; font-size:12px; margin-bottom:6px; }
    .head-meta{ font-size:12px; line-height:1.35; margin-bottom:8px; color:#111; }
    table{ width:100%; border-collapse:collapse; font-size:12px; }
    th, td{ border:1px solid #111; padding:6px 8px; vertical-align:top; }
    th{ text-align:left; font-weight:800; }
    .name-phone .n{ font-weight:700; }
    .name-phone .p{ font-size:11px; color:#333; }
    @page{ margin:12mm; }
  </style>
</head>
<body>
  ${htmlToPrint}
  <script>
    window.onload = function(){
      window.print();
      window.onafterprint = function(){ window.close(); };
    };
  <\/script>
</body>
</html>`);
    w.document.close();
  }

  // ✅ Eventos cascada
  $fDep.on('change', function(){
    // al cambiar departamento, ciudad/puesto/mesa se recalculan y se limpian si no aplican
    renderFromOriginal();
  });

  $fCiudad.on('change', function(){
    renderFromOriginal();
  });

  $fPuesto.on('change', function(){
    renderFromOriginal();
  });

  $fMesa.on('change', function(){
    renderFromOriginal();
  });

  $fBuscar.on('input', debounce(renderFromOriginal, 180));

  $('#btnClearFilters').on('click', function(){
    $fBuscar.val('');
    $fDep.val('');
    $fCiudad.val('');
    $fPuesto.val('');
    $fMesa.val('');
    renderFromOriginal();
  });

  $('#btnReloadListado').on('click', load);
  $('#btnPrintListado').on('click', printClean);

  $(document).ready(load);
})();
</script>

</body>
</html>
