<?php
include './admin/include/head.php';
require_once './admin/include/generic_classes.php';
include './admin/classes/Lideres.php';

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
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    #map-container{
      width: 100%;
      height: calc(100vh - 220px);
      border: 3px solid #0d6efd;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,.2);
      background: #f8f9fa;
      position: relative;
    }
    #map{ width:100%; height:100%; }

    .text-body-small{ font-size:12px; }

    /* Leyenda */
    .map-legend{
      position:absolute;
      bottom:12px;
      left:12px;
      z-index:5;
      background:rgba(255,255,255,.95);
      border:1px solid rgba(0,0,0,.15);
      border-radius:10px;
      padding:10px 12px;
      box-shadow:0 8px 20px rgba(0,0,0,.15);
      max-width:320px;
      max-height:220px;
      overflow:auto;
      font-size:12px;
      display:none;
    }
    .legend-title{ font-weight:700; margin-bottom:6px; }
    .legend-row{ display:flex; align-items:center; gap:8px; margin:4px 0; white-space:nowrap; }
    .legend-color{ width:14px; height:14px; border-radius:4px; border:1px solid rgba(0,0,0,.2); flex:0 0 auto; }
    .modal { z-index: 20000 !important; }
.modal-backdrop { z-index: 19990 !important; }

  </style>
</head>

<body>
<main class="main" id="top">
  <?php include './admin/include/navbar.php'; ?>
  <?php include './admin/include/header.php'; ?>

  <div class="content">
    <div class="pb-5">
      <div class="col-12 col-xxl-20">

        <div class="mb-4">
          <div class="d-flex align-items-center mb-2">
            <h2 class="mb-0">Mapa Geolocalización de Mesas</h2>
          </div>
        </div>

        <div class="row mt-3">
          <div class="col-12">
            <div id="map-container">
              <div id="map"></div>

              <div class="map-legend" id="mapLegend">
                <div class="legend-title">Departamentos</div>
                <div id="legendBody"></div>
              </div>

            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Modal detalle cluster -->
  <div class="modal fade" id="modalClusterInfo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header py-2">
          <h6 class="modal-title mb-0">Detalle del cluster</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body" style="max-height:320px; overflow:auto;">
          <div id="clusterBody" class="small"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal detalle punto -->
  <div class="modal fade" id="modalPuntoInfo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header py-2">
          <h6 class="modal-title mb-0">Detalle del punto</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div id="puntoInfoHead" class="small mb-3"></div>
          <div id="puntoInfoBody"></div>
        </div>
      </div>
    </div>
  </div>

</main>

<!-- Bootstrap 5 JS -->
<script src="vendors/bootstrap/bootstrap.min.js"></script>
<!-- Feather Icons -->
<script src="vendors/feather-icons/feather.min.js"></script>
<script>
  feather.replace();
</script>

<!-- SOLO estas externas -->
<script src="https://unpkg.com/@googlemaps/markerclusterer/dist/index.min.js"></script>
<script src="https://unpkg.com/topojson-client@3/dist/topojson-client.min.js"></script>

<script>
'use strict';

let map, clusterer;
const markers = [];
const markerMeta = new Map();

const ENDPOINT_LIDERES     = "admin/ajax/lideres_geo.php";
const ENDPOINT_POR_COORDS  = "admin/ajax/lideres_por_coordenadas.php";
const GEOJSON_MUNICIPIOS   = "assets/geo/colombia_municipios.geojson";

const legendEl = document.getElementById("mapLegend");
const legendBodyEl = document.getElementById("legendBody");

function esc(s){
  return String(s ?? "").replace(/[&<>"']/g, c => ({
    "&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#039;"
  }[c]));
}
function setHtml(id, html){
  const el = document.getElementById(id);
  if(el) el.innerHTML = html;
}

/* =========================
   MODAL (BS5 / BS4 / fallback)
========================= */
function showModal(id){
  const el = document.getElementById(id);
  if(!el) return;

  // Bootstrap 5
  if (window.bootstrap && bootstrap.Modal){
    const m = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
    m.show();
    return;
  }

  // Bootstrap 4 (jQuery)
  if (window.jQuery && typeof jQuery(el).modal === 'function'){
    jQuery(el).modal('show');
    return;
  }

  // Fallback
  forceShowModal(el);
}

function forceShowModal(el){
  let bd = document.getElementById("forceModalBackdrop");
  if(!bd){
    bd = document.createElement("div");
    bd.id = "forceModalBackdrop";
    bd.style.position = "fixed";
    bd.style.left = 0;
    bd.style.top = 0;
    bd.style.right = 0;
    bd.style.bottom = 0;
    bd.style.background = "rgba(0,0,0,.5)";
    bd.style.zIndex = 19990;
    document.body.appendChild(bd);
  }

  el.style.display = "block";
  el.classList.add("show");
  el.style.zIndex = 20000;
  el.setAttribute("aria-modal","true");
  el.removeAttribute("aria-hidden");

  el.querySelectorAll('[data-bs-dismiss="modal"], [data-dismiss="modal"], .btn-close, .close').forEach(btn=>{
    btn.addEventListener("click", ()=>forceHideModal(el), { once:false });
  });

  bd.onclick = ()=>forceHideModal(el);
}
function forceHideModal(el){
  const bd = document.getElementById("forceModalBackdrop");
  if(bd) bd.remove();
  el.classList.remove("show");
  el.style.display = "none";
  el.setAttribute("aria-hidden","true");
}

/* =========================
   COLOR
========================= */
function colorFromString(str){
  const s = (str || "SIN").toUpperCase();
  let hash = 0;
  for (let i=0;i<s.length;i++) hash = s.charCodeAt(i) + ((hash<<5) - hash);
  const h = Math.abs(hash) % 360;
  return `hsl(${h}, 70%, 50%)`;
}

/* =========================
   GEOJSON NORMALIZER (swap + mercator)
========================= */

// mercator meters -> lat/lng
function mercatorToLngLat(x, y){
  const R = 6378137;
  const lng = (x / R) * (180 / Math.PI);
  const lat = (2 * Math.atan(Math.exp(y / R)) - Math.PI/2) * (180 / Math.PI);
  return [lng, lat];
}

function collectSamples(geo, limit=2000){
  const sample = [];
  const take = (coords) => {
    if (!Array.isArray(coords)) return;
    if (typeof coords[0] === 'number' && typeof coords[1] === 'number') {
      sample.push([coords[0], coords[1]]);
      return;
    }
    for (const c of coords) take(c);
  };

  for (const f of (geo?.features || [])) {
    const coords = f?.geometry?.coordinates;
    if (coords) take(coords);
    if (sample.length >= limit) break;
  }
  return sample;
}

// Colombia box aproximado
function inColombiaBox(lng, lat){
  return (lng >= -90 && lng <= -55 && lat >= -15 && lat <= 25);
}

function scoreVariant(sample, transformFn){
  let ok = 0;
  for (const p of sample){
    const [a,b] = p;
    const [lng,lat] = transformFn(a,b);
    if (Number.isFinite(lng) && Number.isFinite(lat) && inColombiaBox(lng,lat)) ok++;
  }
  return ok / Math.max(1, sample.length);
}

function applyTransformAll(geo, transformCoord){
  const mapCoords = (coords) => {
    if (!Array.isArray(coords)) return coords;
    if (typeof coords[0] === 'number' && typeof coords[1] === 'number') {
      const [lng,lat] = transformCoord(coords[0], coords[1]);
      return [lng, lat, ...coords.slice(2)];
    }
    return coords.map(mapCoords);
  };

  geo.features.forEach(f => {
    if (f?.geometry?.coordinates) {
      f.geometry.coordinates = mapCoords(f.geometry.coordinates);
    }
  });
  return geo;
}

function normalizeGeoJsonToColombia(geo){
  const sample = collectSamples(geo, 2500);
  if (!sample.length) return geo;

  // Variantes a probar:
  const variants = [
    { name:"normal", fn:(x,y)=>[x,y] },                 // [lng,lat]
    { name:"swapped", fn:(x,y)=>[y,x] },                // [lat,lng]
    { name:"mercator", fn:(x,y)=>mercatorToLngLat(x,y) },
    { name:"mercator_swapped", fn:(x,y)=>mercatorToLngLat(y,x) },
  ];

  let best = variants[0];
  let bestScore = -1;

  for (const v of variants){
    const sc = scoreVariant(sample, v.fn);
    if (sc > bestScore){
      bestScore = sc;
      best = v;
    }
  }

  console.warn("GeoJSON normalize elegido:", best.name, "score:", bestScore);

  // si ya está bien, no tocar
  if (best.name === "normal") return geo;

  return applyTransformAll(geo, best.fn);
}

/* =========================
   INIT MAP
========================= */
async function initMap(){
  const colombiaCenter = { lat: 4.5709, lng: -74.2973 };

  map = new google.maps.Map(document.getElementById("map"), {
    center: colombiaCenter,
    zoom: 6,
    mapTypeId: "roadmap",
    mapTypeControl: true,
    fullscreenControl: true,
    streetViewControl: false
  });

  await cargarMunicipiosPorDepartamento();
  await cargarLideresYClusters();
}

/* =========================
   MUNICIPIOS
========================= */
async function cargarMunicipiosPorDepartamento(){
  try{
    const res = await fetch(GEOJSON_MUNICIPIOS, { cache:"no-store" });
    if(!res.ok) throw new Error("HTTP " + res.status);

    const data = await res.json();

    let geo = data;
    if (data?.type === "Topology" && window.topojson){
      const objName = data.objects?.mpios ? "mpios" : Object.keys(data.objects || {})[0];
      geo = topojson.feature(data, data.objects[objName]);
    }

    if(!geo || geo.type !== "FeatureCollection" || !Array.isArray(geo.features)){
      console.log("Geo recibido:", geo);
      throw new Error("GeoJSON no válido");
    }

    // ✅ NORMALIZA (swap/mercator)
    geo = normalizeGeoJsonToColombia(geo);

    // limpiar capa
    map.data.forEach(f => map.data.remove(f));

    const added = map.data.addGeoJson(geo);
    console.log("Municipios agregados:", added.length);

    // colores por departamento (dpt)
    const deptoColor = new Map();
    const getColor = (dpt) => {
      const k = (dpt || "SIN").toUpperCase().trim();
      if(!deptoColor.has(k)) deptoColor.set(k, colorFromString(k));
      return deptoColor.get(k);
    };

    map.data.setStyle((feature) => {
      const dpt = (feature.getProperty("dpt")
                || feature.getProperty("DPT")
                || feature.getProperty("departamento")
                || "SIN").toString().trim();

      const fill = getColor(dpt);

      return {
        fillColor: fill,
        fillOpacity: 0.35,
        strokeColor: "#ffffff",
        strokeOpacity: 0.9,
        strokeWeight: 1.2,
        clickable: false
      };
    });

    // leyenda
    legendBodyEl.innerHTML = "";
    const deptos = Array.from(deptoColor.keys()).sort((a,b)=>a.localeCompare(b));
    deptos.forEach(d => {
      const row = document.createElement("div");
      row.className = "legend-row";
      row.innerHTML = `<span class="legend-color" style="background:${getColor(d)}"></span><span>${esc(d)}</span>`;
      legendBodyEl.appendChild(row);
    });
    legendEl.style.display = deptos.length ? "block" : "none";

  }catch(err){
    console.error("Error GeoJSON:", err);
  }
}

/* =========================
   LIDERES + CLUSTERS
========================= */
async function cargarLideresYClusters(){
  try{
    const res = await fetch(ENDPOINT_LIDERES, { cache:"no-store" });
    const json = await res.json();

    if(!json?.output?.valid){
      console.warn("lideres_geo.php:", json);
      throw new Error(json?.output?.response?.content || "Sin líderes");
    }

    const rows = json.output.response || [];

    // limpiar
    markers.length = 0;
    markerMeta.clear();

    for (const row of rows){
      const lat = parseFloat(row.lat);
      const lng = parseFloat(row.lng);
      if(!Number.isFinite(lat) || !Number.isFinite(lng)) continue;

      // ✅ clave estable (evita temas de precisión)
      const key = `${lat.toFixed(6)}|${lng.toFixed(6)}`;

markerMeta.set(key, {
  puesto_votacion: row.puesto_votacion ?? "",
  mesa: row.mesa ?? "",
  departamento: row.departamento ?? "",
  municipio_puesto: row.municipio_puesto ?? "",
  direccion_puesto: row.direccion_puesto ?? "",
  lat: lat.toFixed(6),
  lng: lng.toFixed(6),
});


      const marker = new google.maps.Marker({
        position: { lat, lng },
        title: `${row.nombre ?? ''} ${row.apellido ?? ''}`.trim()
      });

      markers.push(marker);

      marker.addListener("click", () => abrirModalPunto(lat, lng, key));

     
    }

    if (clusterer){
      clusterer.clearMarkers();
      clusterer = null;
    }

    clusterer = new markerClusterer.MarkerClusterer({
      map,
      markers,
      onClusterClick: (event, cluster) => {
        const total = cluster.markers?.length || 0;
        setHtml(
          "clusterBody",
          `<div><b>Registros en cluster:</b> ${total}</div><div class="text-muted">Acerca el zoom para ver puntos.</div>`
        );
        showModal("modalClusterInfo");
      }
    });

    console.log("Markers cargados:", markers.length);

  }catch(err){
    console.error("Error líderes:", err);
  }
  marker.__meta = {
  puesto_votacion: row.puesto_votacion || row.puesto || "",
  mesa: row.mesa || "",
  departamento: row.departamento || "",
  municipio_puesto: row.municipio_puesto || row.municipio || "",
  direccion_puesto: row.direccion_puesto || row.direccion || ""
};

}



/* =========================
   MODAL POR PUNTO
========================= */
async function abrirModalPunto(lat, lng, key){
  const lat6 = Number(lat).toFixed(6);
  const lng6 = Number(lng).toFixed(6);

  // ✅ key estable (si no lo mandas, lo calculo)
  const k = key || `${lat6}|${lng6}`;

  const local = markerMeta.get(k) || {};

  // Header inicial
  setHtml("puntoInfoHead", `
    <div class="row g-2">
      <div class="col-12 col-md-6"><b>Puesto:</b> ${esc(local.puesto_votacion || '')}</div>
      <div class="col-12 col-md-6"><b>Mesa:</b> ${esc(local.mesa || '')}</div>
      <div class="col-12"><b>Departamento:</b> ${esc(local.departamento || '')}</div>
      <div class="col-12"><b>Municipio:</b> ${esc(local.municipio_puesto || '')}</div>
      <div class="col-12"><b>Dirección:</b> ${esc(local.direccion_puesto || '')}</div>
      <div class="col-12 text-muted"><b>Coordenadas:</b> ${esc(lat6)}, ${esc(lng6)}</div>
      <div class="col-12"><b>Total registros:</b> <span id="totalRegPunto">…</span></div>
    </div>
  `);

  setHtml("puntoInfoBody", `<div class="text-muted">Consultando…</div>`);
  showModal("modalPuntoInfo");

  try{
    const res = await fetch(ENDPOINT_POR_COORDS, {
      method:"POST",
      headers:{
        "Content-Type":"application/json",
        "Accept":"application/json",
        "X-Requested-With":"XMLHttpRequest"
      },
      body: JSON.stringify({ lat: lat6, lng: lng6 })
    });

    // ✅ leer como texto primero (por si el servidor devuelve HTML/error)
    const raw = await res.text();
    let json = null;
    try { json = JSON.parse(raw); } catch(e) {}

    if(!res.ok){
      const msg = json?.msg || `HTTP ${res.status} - ${raw.slice(0, 300)}`;
      setHtml("puntoInfoBody", `<div class="alert alert-danger mb-0">${esc(msg)}</div>`);
      const totalEl = document.getElementById("totalRegPunto");
      if(totalEl) totalEl.textContent = "0";
      return;
    }

    if(!json || json.ok !== true){
      const msg = json?.msg || raw.slice(0, 300) || "Respuesta inválida";
      setHtml("puntoInfoBody", `<div class="alert alert-danger mb-0">${esc(msg)}</div>`);
      const totalEl = document.getElementById("totalRegPunto");
      if(totalEl) totalEl.textContent = "0";
      return;
    }

    const meta = { ...local, ...(json.meta || {}) };
    const rows = Array.isArray(json.data) ? json.data : [];
    const total = Number(meta.total ?? rows.length ?? 0);

    const totalEl = document.getElementById("totalRegPunto");
    if(totalEl) totalEl.textContent = String(total);

    // ✅ repinta head final
    setHtml("puntoInfoHead", `
      <div class="row g-2">
        <div class="col-12 col-md-6"><b>Puesto:</b> ${esc(meta.puesto_votacion || '')}</div>
        <div class="col-12 col-md-6"><b>Mesa:</b> ${esc(meta.mesa || '')}</div>
        <div class="col-12"><b>Departamento:</b> ${esc(meta.departamento || '')}</div>
        <div class="col-12"><b>Municipio:</b> ${esc(meta.municipio_puesto || '')}</div>
        <div class="col-12"><b>Dirección:</b> ${esc(meta.direccion_puesto || '')}</div>
        <div class="col-12 text-muted"><b>Coordenadas:</b> ${esc(meta.lat ?? lat6)}, ${esc(meta.lng ?? lng6)}</div>
        <div class="col-12"><b>Total registros:</b> ${esc(total)}</div>
      </div>
    `);

    if(!rows.length){
      setHtml("puntoInfoBody", `<div class="alert alert-warning mb-0">No hay registros en este punto.</div>`);
      return;
    }

    setHtml("puntoInfoBody", `
      <div class="table-responsive">
        <table class="table table-sm table-striped align-middle">
          <thead class="table-light">
            <tr>
              <th style="width:60px;">ID</th>
              <th style="width:160px;">Secretaría</th>
              <th style="width:240px;">Contratista</th>
              <th>Nombre Apellidos</th>
            </tr>
          </thead>
          <tbody class="text-body-small">
            ${rows.map(r => {
              const full = `${(r.nombre||'').trim()} ${(r.apellido||'').trim()}`.trim();
              return `
                <tr>
                  <td>${esc(r.id ?? '')}</td>
                  <td>${esc(r.secretaria ?? '—')}</td>
                  <td>${esc((r.contratista||'').trim() || '—')}</td>
                  <td>${esc(full || '—')}</td>
                </tr>
              `;
            }).join('')}
          </tbody>
        </table>
      </div>
    `);

  }catch(e){
    setHtml("puntoInfoBody", `<div class="alert alert-danger mb-0">Error consultando el servidor.</div>`);
    const totalEl = document.getElementById("totalRegPunto");
    if(totalEl) totalEl.textContent = "0";
    console.error(e);
  }
}



window.initMap = initMap;
</script>


<script
  src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAbqZVEnSpIPF5dKe89pju2rmQaM58wvY0&v=weekly&libraries=geometry&callback=initMap&loading=async"
  async defer>
</script>




</body>
</html>
