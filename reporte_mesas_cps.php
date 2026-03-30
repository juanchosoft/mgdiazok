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
$ajaxUrl  = $basePath . '/admin/ajax/listado_mesas_votacion_cps_ajax.php';
$saveUrl  = $basePath . '/admin/ajax/guardar_puesto_cps_ajax.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    /* === TU MISMO CSS (SIN CAMBIOS) === */
    .listado-wrap{margin-top:18px;background:#fff;border:1px solid rgba(2,6,23,.10);border-radius:14px;padding:14px;box-shadow:0 10px 26px rgba(2,6,23,.06);}
    .listado-topbar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:12px;}
    .listado-title{margin:0;font-weight:800;font-size:18px;color:#0f172a;}
    .listado-subtitle{margin:0;color:#64748b;font-size:13px;}
    .filters-pro{border:1px solid rgba(2,6,23,.10);border-radius:16px;padding:12px;background:#f8fafc;box-shadow:inset 0 0 0 1px rgba(255,255,255,.6);margin-bottom:12px;}
    .filters-pro .form-label{font-size:12px;color:#334155;margin-bottom:4px;font-weight:800;}
    .filters-pro .form-select,.filters-pro .form-control{border-radius:12px;}
    .filters-actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center;justify-content:space-between;margin-top:10px;}
    .counter-badge{display:inline-flex;align-items:center;gap:8px;padding:6px 10px;border-radius:999px;background:#fff;border:1px solid rgba(2,6,23,.10);color:#0f172a;font-weight:800;font-size:12px;}
    .group-card{border:1px solid rgba(2,6,23,.10);border-radius:14px;padding:12px;margin-bottom:14px;background:#fff;page-break-inside:avoid;}
    .group-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:10px;flex-wrap:wrap;}
    .head-left{display:flex;flex-direction:column;gap:4px;min-width:280px;}
    .head-right{display:flex;flex-direction:column;gap:8px;min-width:360px;align-items:flex-end;flex:1;}
    .chip{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:999px;background:rgba(13,110,253,.10);border:1px solid rgba(13,110,253,.18);color:#0b5ed7;font-weight:800;font-size:12px;width:fit-content;}
    .chip-ok{background:rgba(25,135,84,.10);border:1px solid rgba(25,135,84,.25);color:#146c43;}
    .head-meta{color:#334155;font-size:13px;line-height:1.35;}
    .head-meta b{color:#0f172a;}
    .table thead th{white-space:nowrap;font-size:12px;color:#334155;}
    .table td{font-size:13px;vertical-align:middle;}
    .name-phone{display:flex;flex-direction:column;gap:2px;}
    .name-phone .n{font-weight:800;color:#0f172a;line-height:1.15;}
    .name-phone .p{font-size:12px;color:#64748b;line-height:1.15;}
    .mini-loader{display:flex;align-items:center;gap:10px;padding:12px;border:1px dashed rgba(2,6,23,.18);border-radius:12px;color:#334155;background:#f8fafc;}
    .mini-spin{width:18px;height:18px;border-radius:50%;border:3px solid rgba(2,6,23,.15);border-top-color:rgba(13,110,253,.85);animation:spin 1s linear infinite;}
    @keyframes spin{to{transform:rotate(360deg);}}
    .cps-box{width:100%;border:1px solid rgba(2,6,23,.10);border-radius:12px;padding:10px;background:#f8fafc;}
    .cps-label{font-size:12px;font-weight:900;color:#0f172a;margin-bottom:6px;display:flex;align-items:center;justify-content:space-between;gap:8px;}
    .cps-picked{font-size:12px;color:#111827;background:#fff;border:1px solid rgba(2,6,23,.10);border-radius:10px;padding:8px 10px;line-height:1.25;margin-bottom:8px;}
    .cps-picked b{font-weight:900;}
    .cps-item{display:flex;gap:10px;align-items:flex-start;padding:8px 10px;border:1px solid rgba(2,6,23,.10);border-radius:12px;background:#fff;margin-bottom:8px;cursor:pointer;user-select:none;}
    .cps-item:hover{border-color:rgba(13,110,253,.35);}
    .cps-item .t1{font-weight:900;color:#0f172a;line-height:1.2;}
    .cps-item .t2{font-size:12px;color:#334155;line-height:1.2;margin-top:2px;}
    .cps-num{width:26px;height:26px;min-width:26px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;font-weight:900;font-size:12px;color:#0f172a;background:rgba(13,110,253,.10);border:1px solid rgba(13,110,253,.20);margin-top:2px;}
    .btn-save{border-radius:12px;font-weight:900;}
    .toast-mini{position:fixed;right:18px;bottom:18px;z-index:99999;max-width:340px;display:none;background:#0f172a;color:#fff;padding:10px 12px;border-radius:12px;box-shadow:0 10px 26px rgba(2,6,23,.35);font-size:13px;line-height:1.25;}
    .toast-mini.ok{background:#146c43;}
    .toast-mini.bad{background:#b02a37;}
    @media print{.no-print{display:none!important;}}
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
              <p class="listado-title mb-0">Listado por Puesto / Ciudad</p>
              <p class="listado-subtitle">Selecciona CPS por puesto, guárdalos y luego imprime. Máximo <b>15</b> líderes por CPS.</p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
              <button type="button" class="btn btn-outline-primary" id="btnReloadListado">
                <i class="bi bi-arrow-clockwise"></i> Actualizar
              </button>

              <!-- ✅ NUEVO: imprimir seleccionados -->
              <button type="button" class="btn btn-secondary" id="btnPrintSelected">
                <i class="bi bi-printer"></i> Imprimir seleccionados
              </button>

              <!-- ✅ NUEVO: imprimir guardados -->
              <button type="button" class="btn btn-primary" id="btnPrintSaved">
                <i class="bi bi-printer-fill"></i> Imprimir guardados
              </button>
            </div>
          </div>

          <div class="filters-pro no-print">
            <div class="row g-2">
              <div class="col-12 col-lg-4">
                <label class="form-label" for="fBuscar"><i class="bi bi-search"></i> Buscar CPS</label>
                <input type="text" class="form-control" id="fBuscar" placeholder="Nombre o apellido de la CPS...">
              </div>

              <div class="col-12 col-md-6 col-lg-2">
                <label class="form-label" for="fDepartamento"><i class="bi bi-map"></i> Departamento</label>
                <select class="form-select" id="fDepartamento"><option value="">Todos</option></select>
              </div>

              <div class="col-12 col-md-6 col-lg-2">
                <label class="form-label" for="fCiudad"><i class="bi bi-geo-alt"></i> Ciudad</label>
                <select class="form-select" id="fCiudad"><option value="">Todas</option></select>
              </div>

              <div class="col-12 col-md-6 col-lg-2">
                <label class="form-label" for="fPuesto"><i class="bi bi-building"></i> Puesto</label>
                <select class="form-select" id="fPuesto"><option value="">Todos</option></select>
              </div>

              <div class="col-12 col-md-6 col-lg-2">
                <label class="form-label" for="fMesa"><i class="bi bi-list-ol"></i> Mesa</label>
                <select class="form-select" id="fMesa"><option value="">Todas</option></select>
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

<div class="toast-mini" id="toastMini"></div>

<script src="vendors/bootstrap/bootstrap.min.js"></script>
<script src="vendors/feather-icons/feather.min.js"></script>
<script>feather.replace();</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
(function(){
  const ajaxUrl = <?= json_encode($ajaxUrl, JSON_UNESCAPED_SLASHES) ?>;
  const saveUrl = <?= json_encode($saveUrl, JSON_UNESCAPED_SLASHES) ?>;

  const $box     = $('#listadoContainer');
  const $fBuscar = $('#fBuscar');
  const $fDep    = $('#fDepartamento');
  const $fCiudad = $('#fCiudad');
  const $fPuesto = $('#fPuesto');
  const $fMesa   = $('#fMesa');
  const $counter = $('#counterText');
  const $toast   = $('#toastMini');

  const MAX_LIDERES_POR_CPS = 15;

  let originalData = [];

  // ✅ Memoria de guardados para imprimir guardados (NO depende del DOM)
  // savedStore[gk] = { head, saved_cps:[...], saved_asignaciones:{cps_id:[leaders...] } }
  const savedStore = {};

  function toast(msg, type){
    $toast.removeClass('ok bad').addClass(type || '').text(msg).fadeIn(150);
    setTimeout(()=> $toast.fadeOut(250), 2200);
  }

  function esc(s){
    return String(s ?? '')
      .replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;')
      .replaceAll('"','&quot;').replaceAll("'","&#039;");
  }

  function normalizeKey(s){ return String(s ?? '').trim(); }
  function fullName(n,a){ return (String(n||'') + ' ' + String(a||'')).replace(/\s+/g,' ').trim(); }

  function uniqueSorted(arr){
    const set = new Set();
    arr.forEach(v => { const x = normalizeKey(v); if (x) set.add(x); });
    return Array.from(set).sort((a,b)=>a.localeCompare(b,'es',{sensitivity:'base'}));
  }

  function getDep(h){ return normalizeKey(h.departamento ?? h.departamento_puesto ?? h.dep ?? h.depto ?? ''); }
  function getMun(h){ return normalizeKey(h.municipio ?? h.municipio_puesto ?? ''); }
  function getPuesto(h){ return normalizeKey(h.puesto_votacion ?? h.puesto ?? ''); }
  function getDir(h){ return normalizeKey(h.direccion_puesto ?? h.direccion ?? ''); }

  function makeGroupKey(h){
    return [getDep(h), getMun(h), getPuesto(h), getDir(h)].join('||').toLowerCase();
  }

  function setSelectOptions($sel, items, defaultLabel, keepValue=true){
    const prev = keepValue ? ($sel.val() || '') : '';
    const opts = ['<option value="">' + esc(defaultLabel) + '</option>']
      .concat(items.map(v => `<option value="${esc(v)}">${esc(v)}</option>`))
      .join('');
    $sel.html(opts);

    if (keepValue && prev && items.includes(prev)) $sel.val(prev);
    else $sel.val('');
  }

  function rebuildDependentFilters(){
    const depSel = $fDep.val() || '';

    const ciudades = [];
    originalData.forEach(g=>{
      const h = g.head || {};
      const dep = getDep(h);
      const mun = getMun(h);
      if (depSel && dep !== depSel) return;
      if (mun) ciudades.push(mun);
    });
    setSelectOptions($fCiudad, uniqueSorted(ciudades), 'Todas', true);

    const ciudadSel = $fCiudad.val() || '';

    const puestos = [];
    originalData.forEach(g=>{
      const h = g.head || {};
      const dep = getDep(h);
      const mun = getMun(h);
      const pue = getPuesto(h);
      if (depSel && dep !== depSel) return;
      if (ciudadSel && mun !== ciudadSel) return;
      if (pue) puestos.push(pue);
    });
    setSelectOptions($fPuesto, uniqueSorted(puestos), 'Todos', true);

    const puestoSel = $fPuesto.val() || '';

    const mesas = [];
    originalData.forEach(g=>{
      const h = g.head || {};
      const dep = getDep(h);
      const mun = getMun(h);
      const pue = getPuesto(h);
      if (depSel && dep !== depSel) return;
      if (ciudadSel && mun !== ciudadSel) return;
      if (puestoSel && pue !== puestoSel) return;

      const rows = Array.isArray(g.rows) ? g.rows : [];
      rows.forEach(r=>{
        const m = normalizeKey(r.mesa);
        if (m) mesas.push(m);
      });
    });
    setSelectOptions($fMesa, uniqueSorted(mesas), 'Todas', true);
  }

  function normText(s){
    s = String(s ?? '').toLowerCase().trim();
    try { s = s.normalize('NFD').replace(/[\u0300-\u036f]/g, ''); } catch(e){}
    s = s.replace(/[_\-\/\\.,;:(){}\[\]|]+/g, ' ');
    s = s.replace(/\s+/g, ' ').trim();
    return s;
  }

  function applyCpsOnlySearch(){
    const qRaw = ($fBuscar.val() || '').trim();
    const q = normText(qRaw);
    const tokens = q ? q.split(' ').filter(Boolean) : [];

    let totalCpsVisibles = 0;
    let totalPuestosVisibles = 0;

    $box.find('.group-card').each(function(){
      const $group = $(this);
      const $items = $group.find('.cps-item');

      if (!$items.length){
        if (tokens.length) $group.hide();
        else $group.show();
        return;
      }

      if (!tokens.length){
        $items.show();
        $group.show();
        totalPuestosVisibles++;
        totalCpsVisibles += $items.length;
        return;
      }

      let visibles = 0;
      $items.each(function(){
        const $it = $(this);
        const nombreCps = String($it.find('.t1').text() || '').trim();
        const hay = normText(nombreCps);

        let ok = true;
        for (const t of tokens){
          if (!hay.includes(t)) { ok = false; break; }
        }
        $it.toggle(ok);
        if (ok) visibles++;
      });

      if (visibles === 0){
        $group.hide();
      } else {
        $group.show();
        totalPuestosVisibles++;
        totalCpsVisibles += visibles;
      }
    });

    if (tokens.length){
      $counter.text(`${totalPuestosVisibles} puestos · ${totalCpsVisibles} CPS`);
    }
  }

  function applyFilters(data){
    const dep    = $fDep.val() || '';
    const ciudad = $fCiudad.val() || '';
    const puesto = $fPuesto.val() || '';
    const mesa   = $fMesa.val() || '';

    return (data || []).filter(g=>{
      const h = g.head || {};
      const d = getDep(h);
      const c = getMun(h);
      const p = getPuesto(h);

      if (dep && d !== dep) return false;
      if (ciudad && c !== ciudad) return false;
      if (puesto && p !== puesto) return false;

      if (mesa){
        const rows = Array.isArray(g.rows) ? g.rows : [];
        if (!rows.some(r => normalizeKey(r.mesa) === mesa)) return false;
      }

      return true;
    });
  }

  function buildLeaderListFromGroup(groupEl){
    const trs = Array.from(groupEl.querySelectorAll('table tbody tr'))
      .filter(tr => tr && tr.offsetParent !== null);

    const list = [];
    trs.forEach(tr => {
      const tds = tr.querySelectorAll('td');
      if (!tds || tds.length < 4) return;
      if ((tr.textContent || '').toLowerCase().includes('sin registros')) return;

      const leaderId = String(tr.getAttribute('data-leaderid') || '').trim();
      if (!leaderId) return; // ✅ SI NO HAY ID NO SE USA

      const mesa = (tds[1]?.textContent || '').trim();
      const name = (tds[2]?.querySelector('.name-phone .n')?.textContent || '').trim();
      const phone = (tds[2]?.querySelector('.name-phone .p')?.textContent || '').replace(/^📞\s*/,'').trim();
      const nuip = (tds[3]?.textContent || '').trim();

      list.push({ leader_id: leaderId, mesa, name, phone, nuip });
    });

    return list;
  }

  function assignLeadersToCps(cpsList, leaderList){
    const buckets = cpsList.map(() => []);
    if (!cpsList.length) return buckets;

    let idx = 0;
    leaderList.forEach(ldr => {
      let safety = 0;
      while (safety < cpsList.length){
        const b = buckets[idx % cpsList.length];
        if (b.length < MAX_LIDERES_POR_CPS){
          b.push(ldr);
          idx++;
          return;
        }
        idx++;
        safety++;
      }
    });

    return buckets;
  }

  function render(data){
    if(!Array.isArray(data) || !data.length){
      $counter.text('0 resultados');
      $box.html('<div class="alert alert-warning mb-0">No hay información para mostrar con esos filtros.</div>');
      return;
    }

    let html = '';
    let totalLideres = 0;

    data.forEach(g=>{
      const h = g.head || {};
      const dep = getDep(h);
      const mun = getMun(h);
      const pue = getPuesto(h);
      const dir = getDir(h);

      let rows = Array.isArray(g.rows) ? g.rows : [];
      let cps  = Array.isArray(g.cps) ? g.cps : [];

      const gk = makeGroupKey(h);

      // ✅ cargar guardados en memoria (SIEMPRE)
      const savedList = Array.isArray(g.saved_cps) ? g.saved_cps : [];
      const savedAsign = (g.saved_asignaciones && typeof g.saved_asignaciones === 'object') ? g.saved_asignaciones : {};
      savedStore[gk] = { head: h, saved_cps: savedList, saved_asignaciones: savedAsign };

      const savedText = savedList.length
        ? savedList.map(x=>{
            const nm = fullName(x.nombrecps, x.apellidocps);
            const tel = String(x.telefonocps ?? '').trim();
            const sec = String(x.secretariacps ?? '').trim();
            return nm + (tel ? (' · ' + tel) : '') + (sec ? (' · ' + sec) : '');
          }).join(' | ')
        : '';

      totalLideres += rows.length;

      html += `
        <div class="group-card" data-groupkey="${esc(gk)}">
          <div class="group-head">
            <div class="head-left">
              <div class="chip ${savedList.length ? 'chip-ok' : ''}">
                <i class="bi bi-building"></i> Puesto: ${esc(pue || '—')}
                ${savedList.length ? ' · CPS guardado' : ''}
              </div>

              <div class="head-meta">
                ${dep ? `<div><b>Departamento:</b> ${esc(dep)}</div>` : ``}
                <div><b>Ciudad:</b> ${esc(mun || '—')}</div>
                <div><b>Dirección:</b> ${esc(dir || '—')}</div>
              </div>
            </div>

            <div class="head-right">
              <div class="cps-box">
                <div class="cps-label">
                  <span><i class="bi bi-person-badge"></i> CPS del puesto</span>
                  <button type="button"
                          class="btn btn-success btn-sm btn-save no-print"
                          data-groupkey="${esc(gk)}"
                          data-dep="${esc(dep)}"
                          data-mun="${esc(mun)}"
                          data-puesto="${esc(pue)}"
                          data-dir="${esc(dir)}">
                    <i class="bi bi-box-arrow-in-down"></i> Guardar
                  </button>
                </div>

                <div class="cps-picked" data-picked="${esc(gk)}">
                  ${savedText
                    ? `<b>Guardados:</b> ${esc(savedText)}`
                    : `<span class="text-muted">No hay CPS guardado para este puesto</span>`
                  }
                </div>

                ${cps.length ? `
                  <div class="no-print">
                    ${cps.map((c, idx) => {
                      const id = String(c.id ?? '').trim();
                      const nm = fullName(c.nombrecps, c.apellidocps);
                      const tel = String(c.telefonocps ?? '').trim();
                      const sec = String(c.secretariacps ?? '').trim();
                      const rid = 'cps_' + gk.replaceAll('|','_') + '_' + idx;

                      return `
                        <label class="cps-item" for="${esc(rid)}">
                          <span class="cps-num">${idx + 1}</span>
                          <input
                            id="${esc(rid)}"
                            type="checkbox"
                            class="cps-check"
                            data-groupkey="${esc(gk)}"
                            data-cpsid="${esc(id)}"
                            data-nombre="${esc(c.nombrecps ?? '')}"
                            data-apellido="${esc(c.apellidocps ?? '')}"
                            data-telefono="${esc(c.telefonocps ?? '')}"
                            data-secretaria="${esc(c.secretariacps ?? '')}"
                            style="margin-top:2px"
                          />
                          <div>
                            <div class="t1">${esc(nm || '—')}</div>
                            <div class="t2">
                              ${tel ? '📞 ' + esc(tel) : '<span class="text-muted">Sin teléfono</span>'}
                              ${sec ? ' · 🏛️ ' + esc(sec) : ''}
                            </div>
                          </div>
                        </label>
                      `;
                    }).join('')}
                  </div>
                ` : `
                  <div class="no-print text-muted" style="font-size:12px;">Este puesto no tiene CPS disponibles (o ya fueron guardadas).</div>
                `}
              </div>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
              <thead class="table-light">
                <tr>
                  <th style="width:60px">#</th>
                  <th style="width:80px">Mesa</th>
                  <th>Nombre completo / Teléfono</th>
                  <th style="width:160px">NUIP</th>
                </tr>
              </thead>
              <tbody>
                ${rows.length ? rows.map((r, i)=>{
                  const nm = fullName(r.nombre, r.apellido);
                  const tel = String(r.telefono ?? '').trim();
                  const nuip = String(r.nuip ?? '').trim();
                  const mesa = String(r.mesa ?? '').trim();
                  const leaderId = String(r.id ?? '').trim(); // ✅ SIEMPRE r.id

                  return `
                    <tr data-leaderid="${esc(leaderId)}">
                      <td>${i+1}</td>
                      <td>${esc(mesa)}</td>
                      <td>
                        <div class="name-phone">
                          <div class="n">${esc(nm || '—')}</div>
                          <div class="p">${tel ? ('📞 ' + esc(tel)) : '<span class="text-muted">Sin teléfono</span>'}</div>
                        </div>
                      </td>
                      <td>${esc(nuip || '')}</td>
                    </tr>
                  `;
                }).join('') : `<tr><td colspan="4" class="text-muted">Sin registros.</td></tr>`}
              </tbody>
            </table>
          </div>
        </div>
      `;
    });

    $counter.text(`${data.length} puestos · ${totalLideres} líderes`);
    $box.html(html);
    applyCpsOnlySearch();
  }

  function renderFromOriginal(){
    rebuildDependentFilters();
    const filtered = applyFilters(originalData);
    render(filtered);
  }

  function debounce(fn, ms){
    let t=null; return function(){ clearTimeout(t); const args=arguments; t=setTimeout(()=>fn.apply(null,args), ms); };
  }

  function load(){
    $box.html(`<div class="mini-loader"><span class="mini-spin"></span><span>Cargando listado…</span></div>`);

    $.ajax({ url: ajaxUrl, method: 'POST', dataType: 'json', timeout: 30000 })
      .done(function(res){
        if(!res || res.ok !== true){
          $box.html('<div class="alert alert-danger mb-0">No se pudo cargar el listado.</div>');
          return;
        }

        originalData = Array.isArray(res.data) ? res.data : [];

        const deps = [];
        originalData.forEach(g=>{
          const d = getDep(g.head || {});
          if (d) deps.push(d);
        });
        setSelectOptions($fDep, uniqueSorted(deps), 'Todos', true);

        renderFromOriginal();
      })
      .fail(function(xhr){
        let msg = 'Error de comunicación con el servidor.';
        if(xhr && xhr.responseJSON && xhr.responseJSON.msg) msg = xhr.responseJSON.msg;
        $box.html('<div class="alert alert-danger mb-0">'+esc(msg)+'</div>');
      });
  }

  // =========================
  // ✅ IMPRESIÓN (GENÉRICA)
  // =========================
  function openPrintWindow(pages){
    if (!pages.length){
      alert('No hay nada para imprimir con los filtros actuales.');
      return;
    }

    const htmlPages = pages.map((p, idx) => {
      const leadersHtml = (p.leaders && p.leaders.length)
        ? `
          <table>
            <thead>
              <tr>
                <th style="width:55px">#</th>
                <th style="width:70px">Mesa</th>
                <th>Nombre</th>
                <th style="width:120px">Teléfono</th>
                <th style="width:140px">NUIP</th>
              </tr>
            </thead>
            <tbody>
              ${p.leaders.map((l, k) => `
                <tr>
                  <td>${k+1}</td>
                  <td>${esc(l.mesa || '')}</td>
                  <td>${esc(l.name || '')}</td>
                  <td>${esc(l.phone || '')}</td>
                  <td>${esc(l.nuip || '')}</td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        `
        : `<div class="empty">Sin líderes asignados para esta CPS.</div>`;

      return `
        <section class="page">
          <div class="puesto">${esc(p.puesto || '')}</div>
          <div class="meta">
            ${p.dep ? `<div><b>Departamento:</b> ${esc(p.dep)}</div>` : ``}
            ${p.mun ? `<div><b>Ciudad:</b> ${esc(p.mun)}</div>` : ``}
            ${p.dir ? `<div><b>Dirección:</b> ${esc(p.dir)}</div>` : ``}
          </div>

          <div class="cps-card">
            <div class="cps-name">${esc(p.cps_nombre || '—')}</div>
            <div class="cps-sub">
              <div>📞 ${p.cps_tel ? esc(p.cps_tel) : '—'}</div>
           
            </div>
            <div class="cps-role">LÍDER DE PUESTO</div>
          </div>

          <div class="block-title">Líderes asignados (máx ${MAX_LIDERES_POR_CPS})</div>
          ${leadersHtml}

          <div class="footer">Página ${idx+1} de ${pages.length}</div>
        </section>
      `;
    }).join('');

    const w = window.open('', '_blank', 'width=980,height=720');
    if(!w){ window.print(); return; }

    w.document.open();
    w.document.write(`<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Impresión CPS</title>
  <style>
    *{ box-sizing:border-box; }
    body{ margin:0; font-family: Arial, Helvetica, sans-serif; color:#000; }
    .page{ padding:12mm; page-break-after: always; }
    .puesto{ font-weight:900; font-size:12px; text-transform:uppercase; margin-bottom:6px; }
    .meta{ font-size:11.5px; line-height:1.35; margin-bottom:10px; }
    .cps-card{ border:2px solid #000; padding:10px 12px; border-radius:8px; }
    .cps-name{ font-size:18px; font-weight:900; text-transform:uppercase; margin-bottom:6px; }
    .cps-sub{ display:flex; justify-content:space-between; gap:10px; font-size:12.5px; font-weight:700; margin-bottom:8px; }
    .cps-role{ font-size:13px; font-weight:900; text-transform:uppercase; padding-top:6px; border-top:1px solid #000; margin-top:6px; letter-spacing:.6px; }
    .block-title{ margin:10px 0 6px 0; font-weight:900; font-size:12px; text-transform:uppercase; letter-spacing:.3px; }
    table{ width:100%; border-collapse:collapse; font-size:12px; }
    th, td{ border:1px solid #000; padding:6px 7px; vertical-align:top; }
    th{ background:#f2f2f2; font-weight:900; }
    .empty{ border:1px dashed #000; padding:10px; border-radius:8px; font-size:12px; }
    .footer{ position:fixed; bottom:8mm; left:12mm; right:12mm; font-size:10px; display:flex; justify-content:flex-end; }
    @page{ size: A4 portrait; margin:0; }
  </style>
</head>
<body>
  ${htmlPages}
  <script>
    window.onload = function(){ window.print(); window.onafterprint = function(){ window.close(); }; };
  <\/script>
</body>
</html>`);
    w.document.close();
  }

  // =========================
  // ✅ IMPRIMIR SELECCIONADOS (lo que marcas AHORA)
  // =========================
  function printSelectedNow(){
    const pages = [];

    const groups = Array.from(document.querySelectorAll('#listadoContainer .group-card'))
      .filter(g => g && g.offsetParent !== null);

    groups.forEach(groupEl => {
      const gk = String(groupEl.getAttribute('data-groupkey') || '').trim();
      if (!gk) return;

      // solo los checked
      const cpsChecked = Array.from(groupEl.querySelectorAll('.cps-check:checked'))
        .filter(chk => chk && chk.closest('.cps-item') && chk.closest('.cps-item').offsetParent !== null);

      if (!cpsChecked.length) return;

      const leaderList = buildLeaderListFromGroup(groupEl);

      const cpsList = cpsChecked.map(chk => ({
        cps_id: String(chk.getAttribute('data-cpsid') || '').trim(),
        cps_nombre: fullName(chk.getAttribute('data-nombre')||'', chk.getAttribute('data-apellido')||''),
        cps_tel: String(chk.getAttribute('data-telefono') || '').trim(),
        cps_sec: String(chk.getAttribute('data-secretaria') || '').trim(),
      }));

      const buckets = assignLeadersToCps(cpsList, leaderList);

      // head info
      const head = (savedStore[gk] && savedStore[gk].head) ? savedStore[gk].head : {};
      const dep = getDep(head), mun = getMun(head), puesto = getPuesto(head), dir = getDir(head);

      cpsList.forEach((cps, i) => {
        pages.push({
          dep, mun, puesto: `PUESTO: ${puesto}`,
          dir,
          cps_nombre: cps.cps_nombre,
          cps_tel: cps.cps_tel,
          cps_sec: cps.cps_sec,
          leaders: (buckets[i] || []).slice(0, MAX_LIDERES_POR_CPS)
        });
      });
    });

    if(!pages.length){
      alert('Selecciona al menos una CPS para imprimir.');
      return;
    }
    openPrintWindow(pages);
  }

  // =========================
  // ✅ IMPRIMIR GUARDADOS (SOLO BD / savedStore)
  // =========================
  function printSaved(){
    const depF    = $fDep.val() || '';
    const ciudadF = $fCiudad.val() || '';
    const puestoF = $fPuesto.val() || '';
    const mesaF   = $fMesa.val() || '';

    const pages = [];

    Object.keys(savedStore).forEach(gk => {
      const pack = savedStore[gk];
      if (!pack) return;

      const head = pack.head || {};
      const dep = getDep(head);
      const mun = getMun(head);
      const puesto = getPuesto(head);
      const dir = getDir(head);

      // aplicar filtros actuales a guardados
      if (depF && dep !== depF) return;
      if (ciudadF && mun !== ciudadF) return;
      if (puestoF && puesto !== puestoF) return;

      const savedCps = Array.isArray(pack.saved_cps) ? pack.saved_cps : [];
      const savedAsg = (pack.saved_asignaciones && typeof pack.saved_asignaciones === 'object') ? pack.saved_asignaciones : {};

      savedCps.forEach(c => {
        const cid = String(c.cps_id ?? '').trim();
        if (!cid) return;

        let leaders = Array.isArray(savedAsg[cid]) ? savedAsg[cid] : [];

        // filtro mesa en guardados (si está)
        if (mesaF){
          leaders = leaders.filter(l => String(l.mesa||'').trim() === mesaF);
          if (!leaders.length) return;
        }

        leaders = leaders.slice(0, MAX_LIDERES_POR_CPS);

        pages.push({
          dep, mun, puesto: `PUESTO: ${puesto}`,
          dir,
          cps_nombre: fullName(c.nombrecps, c.apellidocps),
          cps_tel: String(c.telefonocps || '').trim(),
          cps_sec: String(c.secretariacps || '').trim(),
          leaders: leaders.map(x => ({
            mesa: x.mesa, name: x.name, phone: x.phone, nuip: x.nuip
          }))
        });
      });
    });

    if (!pages.length){
      alert('No hay CPS guardadas para imprimir con los filtros actuales.');
      return;
    }

    openPrintWindow(pages);
  }

  // Eventos filtros
  $fDep.on('change', renderFromOriginal);
  $fCiudad.on('change', renderFromOriginal);
  $fPuesto.on('change', renderFromOriginal);
  $fMesa.on('change', renderFromOriginal);
  $fBuscar.on('input', debounce(applyCpsOnlySearch, 120));

  $('#btnClearFilters').on('click', function(){
    $fBuscar.val('');
    $fDep.val('');
    $fCiudad.val('');
    $fPuesto.val('');
    $fMesa.val('');
    renderFromOriginal();
  });

  $('#btnReloadListado').on('click', load);
  $('#btnPrintSelected').on('click', printSelectedNow);
  $('#btnPrintSaved').on('click', printSaved);

  // UI: al marcar checks
  $box.on('change', '.cps-check', function(){
    const gk = String($(this).data('groupkey') || '').trim();
    if (!gk) return;

    const $checks = $box.find('.cps-check[data-groupkey="'+CSS.escape(gk)+'"]:checked');
    if (!$checks.length){
      $box.find('[data-picked="'+CSS.escape(gk)+'"]').html('<span class="text-muted">No hay CPS seleccionado</span>');
      return;
    }

    const parts = [];
    $checks.each(function(){
      const $c = $(this);
      const nm = (String($c.data('nombre')||'') + ' ' + String($c.data('apellido')||'')).replace(/\s+/g,' ').trim();
      const tel = String($c.data('telefono')||'').trim();
      const sec = String($c.data('secretaria')||'').trim();
      parts.push(nm + (tel ? (' · ' + tel) : '') + (sec ? (' · ' + sec) : ''));
    });

    $box.find('[data-picked="'+CSS.escape(gk)+'"]').html('<b>Seleccionados:</b> ' + esc(parts.join(' | ')));
  });

  // =========================
  // ✅ GUARDAR (oculta CPS + líderes Y NO reaparecen)
  // =========================
  $box.on('click', '.btn-save', function(){
    const $btn = $(this);
    const gk   = String($btn.data('groupkey') || '').trim();
    if (!gk) return;

    const $group = $box.find('.group-card[data-groupkey="'+CSS.escape(gk)+'"]').first();
    if (!$group.length){
      toast('No se encontró el grupo para guardar.', 'bad');
      return;
    }

    const $checks = $box.find('.cps-check[data-groupkey="'+CSS.escape(gk)+'"]:checked')
      .filter(function(){
        const item = this.closest('.cps-item');
        return item && item.offsetParent !== null;
      });

    if (!$checks.length){
      toast('Selecciona uno o varios CPS antes de guardar.', 'bad');
      return;
    }

    const cpsList = [];
    $checks.each(function(){
      const $c = $(this);
      cpsList.push({
        cps_id: String($c.data('cpsid') || ''),
        nombrecps: String($c.data('nombre') || ''),
        apellidocps: String($c.data('apellido') || ''),
        telefonocps: String($c.data('telefono') || ''),
        secretariacps: String($c.data('secretaria') || '')
      });
    });

    const leaderList = buildLeaderListFromGroup($group.get(0));
    if (!leaderList.length){
      toast('No hay líderes con ID real para asignar.', 'bad');
      return;
    }

    const buckets = assignLeadersToCps(
      cpsList.map(c => ({
        cps_id: c.cps_id,
        nombre: (String(c.nombrecps||'') + ' ' + String(c.apellidocps||'')).replace(/\s+/g,' ').trim(),
        telefono: String(c.telefonocps||'').trim(),
        secretaria: String(c.secretariacps||'').trim()
      })),
      leaderList
    );

    const asignaciones = [];
    const leaderIdsGuardados = [];

    buckets.forEach((leaders, i) => {
      const cps = cpsList[i];
      if (!cps) return;

      const topLeaders = (leaders || []).slice(0, MAX_LIDERES_POR_CPS);

      topLeaders.forEach(l => {
        const lid = String(l.leader_id || '').trim();
        if (lid) leaderIdsGuardados.push(lid);
      });

      asignaciones.push({
        cps_id: String(cps.cps_id || ''),
        lideres: topLeaders.map(l => ({
          leader_id: String(l.leader_id || ''),
          mesa: String(l.mesa || ''),
          nombre: String(l.name || ''),
          telefono: String(l.phone || ''),
          nuip: String(l.nuip || '')
        }))
      });
    });

    const payload = {
      departamento: String($btn.data('dep') || ''),
      municipio: String($btn.data('mun') || ''),
      puesto_votacion: String($btn.data('puesto') || ''),
      direccion_puesto: String($btn.data('dir') || ''),
      cps: JSON.stringify(cpsList),
      asignaciones: JSON.stringify(asignaciones),
      leader_ids: JSON.stringify(leaderIdsGuardados)
    };

    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Guardando...');

    $.ajax({
      url: saveUrl,
      method: 'POST',
      dataType: 'json',
      timeout: 30000,
      data: payload
    })
    .done(function(res){
      if(res && res.ok === true){
        toast('Guardado ✅ (CPS y líderes ocultos)', 'ok');

        // ✅ actualizar memoria de guardados (para imprimir guardados sin depender del DOM)
        if (!savedStore[gk]) savedStore[gk] = { head: {}, saved_cps: [], saved_asignaciones: {} };

        const savedCps = Array.isArray(res.saved_cps) ? res.saved_cps : cpsList;
        const savedAsg = (res.saved_asignaciones && typeof res.saved_asignaciones === 'object') ? res.saved_asignaciones : {};

        // merge CPS
        const existing = new Map((savedStore[gk].saved_cps || []).map(x => [String(x.cps_id||''), x]));
        savedCps.forEach(x => existing.set(String(x.cps_id||''), x));
        savedStore[gk].saved_cps = Array.from(existing.values());

        // merge asignaciones
        savedStore[gk].saved_asignaciones = savedStore[gk].saved_asignaciones || {};
        Object.keys(savedAsg).forEach(cid => {
          savedStore[gk].saved_asignaciones[cid] = (savedAsg[cid] || []).slice(0, MAX_LIDERES_POR_CPS);
        });

        // ✅ Quitar CPS del DOM
        $checks.each(function(){
          const $c = $(this);
          $c.prop('checked', false);
          const item = $c.closest('.cps-item');
          if (item) $(item).remove();
        });

        // ✅ Quitar líderes del DOM
        const idsSet = new Set((Array.isArray(res.saved_leader_ids) ? res.saved_leader_ids : leaderIdsGuardados)
          .map(x => String(x||'').trim()).filter(Boolean));

        $group.find('table tbody tr').each(function(){
          const lid = String(this.getAttribute('data-leaderid') || '').trim();
          if (lid && idsSet.has(lid)) $(this).remove();
        });

        // ✅ Quitar también del originalData (para que NO reaparezcan al filtrar)
        originalData.forEach(g => {
          const hgk = makeGroupKey(g.head || {});
          if (hgk !== gk) return;

          // quitar cps guardadas del array
          const savedSetCps = new Set(savedCps.map(x => String(x.cps_id||'').trim()).filter(Boolean));
          g.cps = Array.isArray(g.cps) ? g.cps.filter(c => !savedSetCps.has(String(c.id||'').trim())) : [];

          // quitar líderes guardados del array
          g.rows = Array.isArray(g.rows) ? g.rows.filter(r => !idsSet.has(String(r.id||'').trim())) : [];

          // actualizar saved_cps / saved_asignaciones
          g.saved_cps = savedStore[gk].saved_cps;
          g.saved_asignaciones = savedStore[gk].saved_asignaciones;
        });

        // actualizar caja guardados
        const txt = savedStore[gk].saved_cps.map(x=>{
          const nm = fullName(x.nombrecps, x.apellidocps);
          const tel = String(x.telefonocps||'').trim();
          const sec = String(x.secretariacps||'').trim();
          return nm + (tel ? (' · ' + tel) : '') + (sec ? (' · ' + sec) : '');
        }).join(' | ');
        $box.find('[data-picked="'+CSS.escape(gk)+'"]').html('<b>Guardados:</b> ' + esc(txt));
        $box.find('[data-groupkey="'+CSS.escape(gk)+'"] .chip').addClass('chip-ok');

        // si ya no queda CPS, ocultar grupo
        if ($group.find('.cps-item').length === 0){
          // si tampoco quedan líderes, ocultar completo
          const trCount = $group.find('table tbody tr').length;
          if (trCount === 0) $group.hide();
        }

      } else {
        const msg = (res && res.msg) ? res.msg : 'No se pudo guardar.';
        toast(msg, 'bad');
      }
    })
    .fail(function(xhr){
      let msg = 'Error al guardar.';
      if(xhr && xhr.responseJSON && xhr.responseJSON.msg) msg = xhr.responseJSON.msg;
      toast(msg, 'bad');
    })
    .always(function(){
      $btn.prop('disabled', false).html('<i class="bi bi-box-arrow-in-down"></i> Guardar');
    });
  });

  $(document).ready(load);
})();
</script>

</body>
</html>