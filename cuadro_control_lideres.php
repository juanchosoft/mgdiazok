<?php
include './admin/include/head.php';
require './admin/include/generic_classes.php';

// Permisos
$view   = SessionData::getPermission(8);
$create = SessionData::getPermission(9);
$edit   = SessionData::getPermission(10);

// Validación
if (!$view) {
  require 'permiso_denegado.php';
  exit;
}

include './admin/classes/Lider.php';
include './admin/classes/Departamento.php';
include './admin/classes/Secretarias.php';

/* ============================================================
   FILTRO VERIFICADOS (POR DEFECTO: NO VERIFICADOS)
   - ?ver=all  => todos
   - ?ver=no   => no verificados (default)
   - ?ver=si   => verificados
============================================================ */
$ver = isset($_GET['ver']) ? trim((string)$_GET['ver']) : 'no';
if (!in_array($ver, ['all', 'no', 'si'], true)) {
  $ver = 'no';
}

// Información
$rq = [];
if ($ver !== 'all') {
  $rq['verificado'] = $ver; // 'no' o 'si'
}
$arrPack = Lideres::getAll($rq);
$isvalid = $arrPack['output']['valid'] ?? false;
$arr     = $arrPack['output']['response'] ?? [];
$modulo  = 'Registro Visitas';

// Departamentos
$optionDep   = Util::getDepartamentoPrincipal();
$arrDepResp  = Departamento::getAll(null);
$isvalidDep  = isset($arrDepResp['output']['valid']) ? (bool)$arrDepResp['output']['valid'] : false;
$arrDepList  = (isset($arrDepResp['output']['response']) && is_array($arrDepResp['output']['response'])) ? $arrDepResp['output']['response'] : [];
if ($isvalidDep) {
  foreach ($arrDepList as $val) {
    if (!isset($val['codigo_departamento'], $val['departamento'])) continue;
    $cod  = htmlspecialchars((string)$val['codigo_departamento'], ENT_QUOTES, 'UTF-8');
    $name = htmlspecialchars((string)$val['departamento'], ENT_QUOTES, 'UTF-8');
    $optionDep .= "<option value=\"{$cod}\">{$cod} - {$name}</option>";
  }
}

// Secretarías
$optionSec  = '<option value="">Seleccione</option>';
$arrSecResp = Secretarias::getAll(null);
$isvalidSec = isset($arrSecResp['output']['valid']) ? (bool)$arrSecResp['output']['valid'] : false;
$arrSecList = (isset($arrSecResp['output']['response']) && is_array($arrSecResp['output']['response'])) ? $arrSecResp['output']['response'] : [];
if ($isvalidSec) {
  foreach ($arrSecList as $val) {
    if (!isset($val['id'], $val['secretaria'])) continue;
    $id   = (int)$val['id'];
    $name = htmlspecialchars((string)$val['secretaria'], ENT_QUOTES, 'UTF-8');
    $optionSec .= "<option value=\"{$id}\">{$name}</option>";
  }
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script>
  window.__BASE_PATH__ = "<?= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') ?>";
</script>

<body>
<style>
  div.dataTables_wrapper .dataTables_length,
  div.dataTables_wrapper .dataTables_filter,
  div.dataTables_wrapper .dataTables_info,
  div.dataTables_wrapper .dataTables_paginate{
    display:block !important;
    visibility:visible !important;
    opacity:1 !important;
    height:auto !important;
    overflow:visible !important;
  }
  div.dataTables_wrapper .dataTables_paginate{
    float:none !important;
    text-align:right !important;
    padding-top:.5rem !important;
  }
  #dynamictable{
    display:table !important;
    visibility:visible !important;
    opacity:1 !important;
    height:auto !important;
    width:100% !important;
  }
  #dynamictable_wrapper,
  .dataTables_wrapper{
    display:block !important;
    visibility:visible !important;
    opacity:1 !important;
    height:auto !important;
  }
  #dynamictable_wrapper{
    position:relative !important;
    z-index:1 !important;
  }
</style>

<div class="loader-bg">
  <div class="loader-track">
    <div class="loader-fill"></div>
  </div>
</div>

<?php include './admin/include/navbar.php'; ?>
<?php include './admin/include/header.php'; ?>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAbqZVEnSpIPF5dKe89pju2rmQaM58wvY0&"></script>

<div class="content">
  <?php include 'admin/include/submenu_lideres.php'; ?>

  <h2 class="mb-2">Cuadro Control Registros Colaboradores y Líderes</h2>
  <h5 class="text-body-tertiary fw-semibold">
    Aquí encontrarás todos los registros de líderes y colaboradores
  </h5>

  <div class="card mb-3 border shadow-sm mt-4">
    <div class="card-body py-3">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
          <h6 class="mb-1 fw-semibold">Filtro de verificación</h6>
          <small class="text-muted">
            Por defecto se muestran solo <b>No verificados</b> para cargar más rápido
          </small>
        </div>

        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-funnel-fill text-primary fs-5"></i>
          <select
            id="filtroVerificados"
            class="form-select form-select-sm fw-semibold"
            style="min-width:220px;"
            onchange="window.location.search='?ver='+this.value"
          >
            <option value="no" <?= ($ver === 'no' ? 'selected' : '') ?>>No verificados</option>
            <option value="si" <?= ($ver === 'si' ? 'selected' : '') ?>>Verificados</option>
            <option value="all" <?= ($ver === 'all' ? 'selected' : '') ?>>Todos</option>
          </select>
        </div>
      </div>
    </div>
  </div>

  <div class="table-responsive mt-3">
    <table id="dynamictable" class="table table-striped table-sm mb-0 align-middle">
      <thead>
        <tr class="border-1">
          <th style="width:70px">Id</th>
          <th style="width:140px">Doc</th>
          <th>Nombre</th>
          <th style="width:140px">Tel</th>
          <th style="width:170px" class="text-center">Puesto votación</th>
          <th style="width:180px" class="text-center">Validación</th>
          <th style="width:110px" class="text-center">Acciones</th>
        </tr>
      </thead>

      <tbody>
        <?php if (!empty($isvalid) && !empty($arr) && is_array($arr)): ?>
          <?php
            $h = static function($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };

            foreach ($arr as $item):
              $id      = (int)($item['id'] ?? 0);
              $doc     = $h($item['identificacion_num'] ?? '');
              $nombre  = trim(($item['nombre'] ?? '') . ' ' . ($item['apellido'] ?? ''));
              $nombreH = $h($nombre);
              $tel     = $h($item['telefono'] ?? '');

              $verificado = (string)($item['verificado'] ?? 'no');
              $usuarioVerificador = trim((string)($item['usuario_verificador'] ?? ''));
          ?>
          <tr>
            <td class="fw-semibold"><?= $id ?></td>
            <td><?= $doc ?></td>
            <td><?= $nombreH ?></td>
            <td><?= $tel ?></td>

            <td class="text-center">
              <div class="btn-group btn-group-sm" role="group">
                <button
                  type="button"
                  class="btn btn-info btn-donde-vota"
                  data-bs-toggle="modal"
                  data-bs-target="#modalDondeVota"
                  data-cedula="<?= $doc ?>"
                  data-nombre="<?= $nombreH ?>"
                  title="Consultar puesto de votación (Registraduría)"
                ><i class="bi bi-geo-alt"></i></button>

                <button
                  type="button"
                  class="btn btn-outline-primary btn-puesto"
                  data-bs-toggle="modal"
                  data-bs-target="#modalPuestoVotacion"
                  data-id="<?= $id ?>"
                  data-doc="<?= $doc ?>"
                  data-nombre="<?= $nombreH ?>"
                  title="Pegar y guardar puesto de votación"
                ><i class="bi bi-clipboard-check"></i></button>
              </div>
            </td>

            <td class="text-center" id="verificado-<?= $id ?>">
              <?php if ($verificado === 'si'): ?>
                <span class="badge bg-success mb-1">Verificado</span>
                <?php if ($usuarioVerificador !== ''): ?>
                  <div class="text-muted" style="font-size:.78rem; line-height:1.1;">
                    por <?= $h($usuarioVerificador) ?>
                  </div>
                <?php endif; ?>
                <button type="button" class="btn btn-warning btn-sm btn-verificar mt-2" data-id="<?= $id ?>" data-accion="no">
                  <i class="bi bi-x-circle"></i>
                </button>
              <?php else: ?>
                <span class="badge bg-secondary mb-1">No Verificado</span>
                <button type="button" class="btn btn-success btn-sm btn-verificar mt-2" data-id="<?= $id ?>" data-accion="si">
                  <i class="bi bi-check-circle"></i>
                </button>
              <?php endif; ?>
            </td>

            <td class="text-center">
              <button type="button" class="btn btn-danger btn-sm btn-eliminar" data-id="<?= $id ?>" data-nombre="<?= $nombreH ?>">
                <i class="bi bi-trash"></i>
              </button>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ===========================
     MODALES (tuyos)
=========================== -->

  <!-- Modal Confirmación Validación -->
  <div class="modal fade" id="modalConfirmarValidacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Confirmar acción</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body text-center">
          <p id="textoConfirmacion" class="mb-0"></p>
        </div>

        <div class="modal-footer justify-content-center">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
            Cancelar
          </button>
          <button type="button" class="btn btn-primary btn-sm" id="btnConfirmarValidacion">
            Confirmar
          </button>
        </div>

      </div>
    </div>
  </div>

  <!-- Modal Confirmación Eliminar -->
  <div class="modal fade" id="modalConfirmarEliminar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Confirmar eliminación</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body text-center">
          <p id="textoConfirmacionEliminar" class="mb-0"></p>
        </div>

        <div class="modal-footer justify-content-center">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
            Cancelar
          </button>
          <button type="button" class="btn btn-danger btn-sm" id="btnConfirmarEliminar">
            Eliminar
          </button>
        </div>

      </div>
    </div>
  </div>

  <!-- Modal Dónde Vota -->
  <div class="modal fade" id="modalDondeVota" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Consulta puesto de votación</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-2">
            <div class="fw-semibold" id="dvNombre">—</div>
            <div class="text-muted" style="font-size:0.9rem;">
              Cédula: <span class="fw-semibold" id="dvCedulaText">—</span>
            </div>
          </div>

          <div class="alert alert-info py-2 mb-2" style="font-size:0.9rem;">
            Te abriremos la consulta oficial de la Registraduría.
            Copiaremos la cédula para que solo la pegues allá.
          </div>

          <div class="d-grid gap-2">
            <button type="button" class="btn btn-outline-secondary" id="dvCopiar">
              <i class="bi bi-clipboard"></i> Copiar cédula
            </button>

            <a href="https://wsp.registraduria.gov.co/censo/" target="_blank" rel="noopener noreferrer" class="btn btn-primary" id="dvAbrir">
              <i class="bi bi-box-arrow-up-right"></i> Abrir consulta oficial
            </a>
          </div>

          <div class="mt-3 text-muted" style="font-size:0.85rem;">
            Nota: Este sistema no consulta datos directamente; se redirige al sitio oficial.
          </div>

          <div id="dvMsg" class="mt-2" style="font-size:0.9rem;"></div>
        </div>

      </div>
    </div>
  </div>

  <!-- Modal Puesto de Votación -->
  <div class="modal fade" id="modalPuestoVotacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content">

        <div class="modal-header">
          <div>
            <h5 class="modal-title mb-0">Puesto de votación</h5>
            <small class="text-muted">
              <span class="fw-semibold" id="pvNombre">—</span> · Documento: <span class="fw-semibold" id="pvDoc">—</span>
            </small>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <div class="alert alert-light border mb-3" style="font-size:.9rem;">
            Pega el texto en una sola línea (Excel con TAB). Ejemplo:<br>
            <code>5668451	SANTANDER	BUCARAMANGA	IE CAMPO HERMOSO	CR 9A OCC # 49-24 BARRIO CAMPO HERMOSO	1</code>
          </div>

          <input type="hidden" id="pvId" value="0">

          <div class="row g-3">
            <div class="col-12">
              <label class="form-label fw-semibold">Texto pegado</label>
              <textarea id="pvTexto" class="form-control" rows="3" placeholder="Pega aquí..."></textarea>

              <div class="d-flex gap-2 mt-2 flex-wrap">
                <button type="button" class="btn btn-outline-secondary btn-sm" id="pvBtnSeparar">
                  <i class="bi bi-split"></i> Separar campos
                </button>

                <button type="button" class="btn btn-outline-primary btn-sm" id="pvBtnGeo">
                  <i class="bi bi-geo-alt"></i> Obtener coordenadas
                </button>

                <button type="button" class="btn btn-outline-dark btn-sm" id="pvBtnCopiar">
                  <i class="bi bi-clipboard"></i> Copiar texto
                </button>
                <button type="button" class="btn btn-outline-danger btn-sm" id="pvBtnLimpiar">
                  <i class="bi bi-eraser"></i> Limpiar
                </button>
              </div>

              <div id="pvMsg" class="mt-2"></div>
            </div>

            <div class="col-md-4">
              <label class="form-label">NUIP</label>
              <input type="text" id="pvNuip" class="form-control" placeholder="NUIP">
            </div>

            <div class="col-md-4">
              <label class="form-label">Departamento</label>
              <input type="text" id="pvDepartamento" class="form-control" placeholder="DEPARTAMENTO">
            </div>

            <div class="col-md-4">
              <label class="form-label">Municipio</label>
              <input type="text" id="pvMunicipio" class="form-control" placeholder="MUNICIPIO">
            </div>

            <div class="col-md-6">
              <label class="form-label">Puesto</label>
              <input type="text" id="pvPuesto" class="form-control" placeholder="PUESTO">
            </div>

            <div class="col-md-6">
              <label class="form-label">Dirección</label>
              <input type="text" id="pvDireccion" class="form-control" placeholder="DIRECCIÓN">
            </div>

            <div class="col-md-4">
              <label class="form-label">Mesa</label>
              <input type="text" id="pvMesa" class="form-control" placeholder="MESA">
            </div>

            <div class="col-md-4">
              <label class="form-label">Latitud *</label>
              <input type="text" id="pvLat" class="form-control" placeholder="Ej: 7.119349" readonly>
            </div>

            <div class="col-md-4">
              <label class="form-label">Longitud *</label>
              <input type="text" id="pvLng" class="form-control" placeholder="Ej: -73.122741" readonly>
            </div>

            <div class="col-12">
              <div class="d-flex align-items-center justify-content-between">
                <small class="text-muted">
                  Tip: si la ubicación queda cerca pero no exacta, mueve el marcador y eso ajusta lat/lng.
                </small>
                <button type="button" class="btn btn-outline-secondary btn-sm" id="pvBtnMapaToggle">
                  <i class="bi bi-map"></i> Ver mapa
                </button>
              </div>

              <div id="pvMapWrap" class="mt-2" style="display:none;">
                <div id="pvMap" style="width:100%; height:320px; border-radius:12px; border:1px solid #e5e7eb;"></div>
              </div>
            </div>

          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
          <button type="button" class="btn btn-primary" id="pvBtnGuardar">
            <i class="bi bi-save"></i> Guardar en BD
          </button>
        </div>

      </div>
    </div>
  </div>

<?php include './admin/include/footer.php'; ?>
</div>

<!-- ===========================
     MODAL DÓNDE VOTA (OK)
=========================== -->
<!-- ===========================
     MODAL DÓNDE VOTA (OK)
=========================== -->
<script>
(() => {
  const URL_CENSO = "https://wsp.registraduria.gov.co/censo/";

  const modalEl = document.getElementById("modalDondeVota");
  if (!modalEl) return;

  const dvNombre = document.getElementById("dvNombre");
  const dvCedulaText = document.getElementById("dvCedulaText");
  const dvCopiar = document.getElementById("dvCopiar");
  const dvAbrir = document.getElementById("dvAbrir");
  const dvMsg = document.getElementById("dvMsg");

  let cedulaActual = "";

  function setMsg(html, type="info") {
    if (!dvMsg) return;
    dvMsg.innerHTML = `<div class="alert alert-${type} py-2 mb-0">${html}</div>`;
  }

  function normalizarCedula(v){
    return (v || "").toString().replace(new RegExp("\\\\D+","g"), "");
  }

  async function copyText(text){
    const t = (text || "").toString();
    if(!t) return false;

    try{
      if(navigator.clipboard && window.isSecureContext){
        await navigator.clipboard.writeText(t);
        return true;
      }
    }catch(e){}

    try{
      const ta=document.createElement("textarea");
      ta.value=t;
      ta.setAttribute("readonly","");
      ta.style.position="fixed";
      ta.style.left="-9999px";
      ta.style.top="-9999px";
      document.body.appendChild(ta);
      ta.select();
      ta.setSelectionRange(0, ta.value.length);
      const ok=document.execCommand("copy");
      document.body.removeChild(ta);
      return !!ok;
    }catch(e){
      return false;
    }
  }

  function setDatos(btn){
    if(!btn) return;
    const cedula = normalizarCedula(btn.getAttribute("data-cedula"));
    const nombre = btn.getAttribute("data-nombre") || "—";

    cedulaActual = cedula;

    if (dvNombre) dvNombre.textContent = nombre;
    if (dvCedulaText) dvCedulaText.textContent = cedula || "—";
    if (dvAbrir) dvAbrir.href = URL_CENSO;

    if (dvMsg) dvMsg.innerHTML = "";
  }

  document.addEventListener("click", async (e) => {
    const btn = e.target.closest(".btn-donde-vota");
    if(!btn) return;

    setDatos(btn);

    if(cedulaActual){
      const ok = await copyText(cedulaActual);
      if(ok) setMsg("✅ Cédula copiada. Abre la consulta oficial y pégala.", "success");
    }
  }, true);

  modalEl.addEventListener("show.bs.modal", async (event) => {
    const btn = event.relatedTarget || document.activeElement;
    setDatos(btn);

    if(cedulaActual){
      const ok = await copyText(cedulaActual);
      if(ok) setMsg("✅ Cédula copiada. Abre la consulta oficial y pégala.", "success");
    }
  });

  dvCopiar?.addEventListener("click", async () => {
    if (!cedulaActual) return setMsg("No hay cédula para copiar.", "warning");
    const ok = await copyText(cedulaActual);
    if(ok) setMsg("✅ Cédula copiada al portapapeles.", "success");
    else setMsg("Tu navegador bloqueó el copiado automático. Copia manualmente la cédula.", "warning");
  });

})();
</script>

<!-- ===========================
     MODAL PUESTO: PARSE FLEXIBLE
     ✅ (TU SCRIPT ORIGINAL COMPLETO)
     - Separar campos FUNCIONA
=========================== -->
<script>
(() => {
  'use strict';

  const modalEl = document.getElementById('modalPuestoVotacion');
  if (!modalEl) return;

  const pvId = document.getElementById('pvId');
  const pvNombre = document.getElementById('pvNombre');
  const pvDoc = document.getElementById('pvDoc');
  const pvTexto = document.getElementById('pvTexto');
  const pvMsg = document.getElementById('pvMsg');

  const pvNuip = document.getElementById('pvNuip');
  const pvDepartamento = document.getElementById('pvDepartamento');
  const pvMunicipio = document.getElementById('pvMunicipio');
  const pvPuesto = document.getElementById('pvPuesto');
  const pvDireccion = document.getElementById('pvDireccion');
  const pvMesa = document.getElementById('pvMesa');

  const pvLat = document.getElementById('pvLat');
  const pvLng = document.getElementById('pvLng');

  const pvBtnSeparar = document.getElementById('pvBtnSeparar');
  const pvBtnGeo = document.getElementById('pvBtnGeo');
  const pvBtnCopiar = document.getElementById('pvBtnCopiar');
  const pvBtnLimpiar = document.getElementById('pvBtnLimpiar');
  const pvBtnGuardar = document.getElementById('pvBtnGuardar');

  // evita doble bind si se incluye 2 veces
  if (pvBtnGuardar && pvBtnGuardar.dataset.bound === '1') return;
  if (pvBtnGuardar) pvBtnGuardar.dataset.bound = '1';

  function setMsg(text, type = 'info') {
    if (!pvMsg) return;
    pvMsg.innerHTML = `<div class="alert alert-${type} py-2 mb-0">${text}</div>`;
  }
  function clearMsg() {
    if (pvMsg) pvMsg.innerHTML = '';
  }

  function limpiarCampos() {
    pvTexto.value = '';
    pvNuip.value = '';
    pvDepartamento.value = '';
    pvMunicipio.value = '';
    pvPuesto.value = '';
    pvDireccion.value = '';
    pvMesa.value = '';
    if (pvLat) pvLat.value = '';
    if (pvLng) pvLng.value = '';
    clearMsg();
  }

  function normalizeText(s) {
    return (s || '').toString().replace(/\r/g, '').trim();
  }

  function digitsOnly(s) {
    return (s || '').toString().replace(/\D+/g, '');
  }

  function normKey(s) {
    return (s || '')
      .toString()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .toLowerCase()
      .replace(/\s+/g, ' ')
      .trim();
  }

  function parseLineaFlexible(texto) {
    const raw = normalizeText(texto);
    if (!raw) return null;

    const oneLine = raw.split('\n').map(l => l.trim()).find(l => l.length) || '';
    if (oneLine) {
      let parts = oneLine.split('\t').map(x => x.trim()).filter(Boolean);
      if (parts.length < 6) parts = oneLine.split(/\s{2,}/).map(x => x.trim()).filter(Boolean);
      if (parts.length < 6) parts = oneLine.split(/\s+/).map(x => x.trim()).filter(Boolean);

      if (parts.length >= 6) {
        const nuip = parts[0];
        const dep = parts[1];
        const mun = parts[2];
        const puesto = parts[3];
        const mesa = parts[parts.length - 1];
        const direccion = parts.slice(4, parts.length - 1).join(' ');
        return { nuip, dep, mun, puesto, direccion, mesa };
      }
    }

    const lines = raw
      .split('\n')
      .map(l => l.replace(/\s+/g, ' ').trim())
      .filter(Boolean);

    const out = { nuip:'', dep:'', mun:'', puesto:'', direccion:'', mesa:'', zona:'' };

    for (const line of lines) {
      const k = normKey(line);

      if (k.startsWith('documento de identidad')) { out.nuip = digitsOnly(line); continue; }
      if (k.startsWith('c.c') || k.startsWith('cc')) { out.nuip = digitsOnly(line); continue; }
      if (k.startsWith('nuip')) { out.nuip = digitsOnly(line); continue; }

      if (k.startsWith('zona')) { out.zona = digitsOnly(line); continue; }
      if (k.startsWith('mesa')) { out.mesa = digitsOnly(line); continue; }

      if (k.startsWith('departamento')) {
        out.dep = line.replace(/^Departamento\s*[:\-]?\s*/i, '').replace(/^Departamento/i, '').trim();
        continue;
      }
      if (k.startsWith('municipio')) {
        out.mun = line.replace(/^Municipio\s*[:\-]?\s*/i, '').replace(/^Municipio/i, '').trim();
        continue;
      }

      if (k.startsWith('direccion') || k.startsWith('dirección') || k.startsWith('direccion ')) {
        out.direccion = line
          .replace(/^Direcci[oó]n\s*[:\-]?\s*/i, '')
          .replace(/^Direccion\s*[:\-]?\s*/i, '')
          .replace(/^Direcci[oó]n/i, '')
          .replace(/^Direccion/i, '')
          .trim();
        continue;
      }

      if (k.startsWith('puesto')) {
        out.puesto = line.replace(/^Puesto\s*[:\-]?\s*/i, '').replace(/^Puesto/i, '').trim();
        continue;
      }
    }

    if (!out.dep && !out.mun && !out.direccion && !out.puesto && !out.mesa && !out.nuip) return null;

    return {
      nuip: out.nuip || '',
      dep: out.dep || '',
      mun: out.mun || '',
      puesto: out.puesto || '',
      direccion: out.direccion || '',
      mesa: out.mesa || ''
    };
  }

  let geocoder = null;
  let geoTimer = null;

  function googleReady() {
    return !!(window.google && google.maps && typeof google.maps.Geocoder === 'function');
  }

  function setLatLng(lat, lng) {
    if (pvLat) pvLat.value = String(lat);
    if (pvLng) pvLng.value = String(lng);
  }

  function buildAddress() {
    const dep = (pvDepartamento.value || '').trim();
    const mun = (pvMunicipio.value || '').trim();
    const dir = (pvDireccion.value || '').trim();
    const pto = (pvPuesto.value || '').trim();

    if (!dep || !mun || !dir) return '';

    const parts = [];
    if (pto) parts.push(pto);
    parts.push(dir);
    parts.push(mun);
    parts.push(dep);
    parts.push('Colombia');

    return parts.join(', ');
  }

  // ✅✅✅ NUEVO: geocode que retorna PROMISE (para poder await en Guardar)
  function geocodePromise() {
    const addr = buildAddress();

    return new Promise((resolve) => {
      if (!addr) {
        setMsg('⚠️ Para coordenadas faltan: Departamento, Municipio y Dirección.', 'warning');
        return resolve({ ok:false, msg:'faltan_campos' });
      }
      if (!googleReady()) {
        setMsg('⚠️ No está cargada la API de Google Maps, no puedo obtener coordenadas.', 'warning');
        return resolve({ ok:false, msg:'no_google' });
      }
      if (!geocoder) geocoder = new google.maps.Geocoder();

      setMsg('📍 Obteniendo coordenadas…', 'info');

      geocoder.geocode({ address: addr, region: 'CO' }, (results, status) => {
        if (status !== 'OK' || !results || !results[0]) {
          console.error('Geocode:', status, results);
          setMsg('⚠️ No encontré coordenadas con esa dirección. Ajusta dirección/municipio/depto.', 'warning');
          return resolve({ ok:false, msg:'no_match' });
        }

        const loc = results[0].geometry.location;
        const lat = loc.lat().toFixed(8);
        const lng = loc.lng().toFixed(8);
        setLatLng(lat, lng);

        setMsg('✅ Coordenadas listas. Ya puedes guardar.', 'success');
        return resolve({ ok:true, lat, lng });
      });
    });
  }

  function geocodeDebounced(ms = 700) {
    clearTimeout(geoTimer);
    geoTimer = setTimeout(() => {
      if (buildAddress()) geocodePromise();
    }, ms);
  }

  pvDepartamento?.addEventListener('input', () => geocodeDebounced(700));
  pvMunicipio?.addEventListener('input', () => geocodeDebounced(700));
  pvDireccion?.addEventListener('input', () => geocodeDebounced(700));
  pvPuesto?.addEventListener('input', () => geocodeDebounced(700));

  modalEl.addEventListener('show.bs.modal', (ev) => {
    const btn = ev.relatedTarget;
    if (btn) {
      pvId.value = btn.getAttribute('data-id') || '0';
      pvNombre.textContent = btn.getAttribute('data-nombre') || '—';
      pvDoc.textContent = btn.getAttribute('data-doc') || '—';
    }
    limpiarCampos();
  });

  pvBtnLimpiar?.addEventListener('click', (e) => {
    e.preventDefault();
    e.stopPropagation();
    limpiarCampos();
  });

  pvBtnCopiar?.addEventListener('click', async (e) => {
    e.preventDefault();
    e.stopPropagation();

    const txt = pvTexto.value || '';
    if (!txt.trim()) return setMsg('No hay texto para copiar.', 'warning');

    try {
      await navigator.clipboard.writeText(txt);
      setMsg('✅ Texto copiado al portapapeles.', 'success');
    } catch (err) {
      setMsg('Tu navegador bloqueó el copiado automático. Copia manualmente.', 'warning');
    }
  });

  pvBtnGeo?.addEventListener('click', async (e) => {
    e.preventDefault();
    e.stopPropagation();
    await geocodePromise();
  });

  pvBtnSeparar?.addEventListener('click', (e) => {
    e.preventDefault();
    e.stopPropagation();

    clearMsg();

    const parsed = parseLineaFlexible(pvTexto.value);
    if (!parsed) {
      return setMsg(
        'No pude separar. Pega con TAB (Excel) o pega el formato nuevo (Zona/Departamento/Municipio/Dirección/Puesto/Mesa).',
        'warning'
      );
    }

    if (!parsed.nuip) parsed.nuip = digitsOnly(pvDoc?.textContent || '');

    if (pvNuip && parsed.nuip) pvNuip.value = parsed.nuip;
    if (pvDepartamento && parsed.dep) pvDepartamento.value = parsed.dep;
    if (pvMunicipio && parsed.mun) pvMunicipio.value = parsed.mun;
    if (pvPuesto && parsed.puesto) pvPuesto.value = parsed.puesto;
    if (pvDireccion && parsed.direccion) pvDireccion.value = parsed.direccion;
    if (pvMesa && parsed.mesa) pvMesa.value = parsed.mesa;

    setMsg('✅ Campos separados. Buscando coordenadas…', 'info');
    geocodeDebounced(150);
  });

  pvBtnGuardar?.addEventListener('click', async (e) => {
    e.preventDefault();
    e.stopPropagation();
    clearMsg();

    const id = parseInt(pvId.value || '0', 10);
    if (!id) return setMsg('ID inválido del registro.', 'danger');

    // Autoparse si faltan campos
    if (!pvDepartamento.value.trim() || !pvMunicipio.value.trim() || !pvDireccion.value.trim() || !pvMesa.value.trim()) {
      const parsedAuto = parseLineaFlexible(pvTexto.value);
      if (parsedAuto) {
        if (!pvNuip.value.trim()) pvNuip.value = parsedAuto.nuip || digitsOnly(pvDoc?.textContent || '');
        if (!pvDepartamento.value.trim()) pvDepartamento.value = parsedAuto.dep || '';
        if (!pvMunicipio.value.trim()) pvMunicipio.value = parsedAuto.mun || '';
        if (!pvPuesto.value.trim()) pvPuesto.value = parsedAuto.puesto || '';
        if (!pvDireccion.value.trim()) pvDireccion.value = parsedAuto.direccion || '';
        if (!pvMesa.value.trim()) pvMesa.value = parsedAuto.mesa || '';
      }
      if (!pvNuip.value.trim()) pvNuip.value = digitsOnly(pvDoc?.textContent || '');
    }

    // Validación obligatoria por tu PHP
    if (!pvNuip.value.trim() || !pvDepartamento.value.trim() || !pvMunicipio.value.trim() || !pvPuesto.value.trim() || !pvDireccion.value.trim() || !pvMesa.value.trim()) {
      return setMsg('Faltan campos obligatorios (NUIP, Departamento, Municipio, Puesto, Dirección y Mesa).', 'warning');
    }

    // ✅✅✅ Si no hay coordenadas, las pedimos y ESPERAMOS de verdad
    if ((!pvLat?.value.trim()) || (!pvLng?.value.trim())) {
      const g = await geocodePromise();
      if (!g.ok) {
        return setMsg('No pude obtener coordenadas. Ajusta dirección/municipio/depto y vuelve a intentar.', 'warning');
      }
    }

    const latVal = pvLat ? pvLat.value.trim() : '';
    const lngVal = pvLng ? pvLng.value.trim() : '';
    if (!latVal || !lngVal) {
      return setMsg('Faltan coordenadas (lat/lng). Da click en "Obtener coordenadas".', 'warning');
    }

    const latNum = Number(latVal);
    const lngNum = Number(lngVal);
    if (!Number.isFinite(latNum) || !Number.isFinite(lngNum)) {
      return setMsg('Lat/Lng inválidos. Vuelve a obtener coordenadas.', 'warning');
    }

    const payload = {
      id,
      nuip: pvNuip.value.trim(),
      departamento: pvDepartamento.value.trim(),
      municipio_puesto: pvMunicipio.value.trim(),
      puesto_votacion: pvPuesto.value.trim(),
      direccion_puesto: pvDireccion.value.trim(),
      mesa: pvMesa.value.trim(),
      lat: latNum,
      lng: lngNum
    };

    const oldHtml = pvBtnGuardar.innerHTML;
    pvBtnGuardar.disabled = true;
    pvBtnGuardar.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Guardando…';

    try {
      const res = await fetch('admin/ajax/lideres_puesto_save.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(payload)
      });

      const text = await res.text();
      let json;

      try { json = JSON.parse(text); }
      catch (err) {
        console.error('NO JSON:', text);
        setMsg('El servidor devolvió una respuesta inválida (no JSON).', 'danger');
        return;
      }

      if (json && json.ok) {
        setMsg(json.msg || '✅ Guardado correctamente (incluye coordenadas).', 'success');

        try {
          if (window.jQuery && window.$ && $.fn && $.fn.DataTable && $.fn.DataTable.isDataTable('#dynamictable')) {
            $('#dynamictable').DataTable().draw(false);
          }
        } catch (e) {}

        try {
          const modalInstance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
          setTimeout(() => modalInstance.hide(), 900);
        } catch (e) {}

      } else {
        setMsg((json && json.msg) ? json.msg : 'No se pudo guardar.', 'danger');
      }

    } catch (err) {
      console.error(err);
      setMsg('Error de red o servidor al guardar.', 'danger');
    } finally {
      pvBtnGuardar.disabled = false;
      pvBtnGuardar.innerHTML = oldHtml;
    }
  });

})();
</script>

<?php include 'admin/include/gerenic_script.php'; ?>
<script>window.jQuery || document.write('<script src="https://code.jquery.com/jquery-3.7.1.min.js"><\/script>')</script>
<?php include 'admin/include/scriptsgober360.php'; ?>

<!-- DataTables -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(function(){
  var $t = $('#dynamictable');
  if (!$t.length || $.fn.DataTable.isDataTable($t)) return;

  $t.DataTable({
    paging: true,
    pageLength: 25,
    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Todos"]],
    pagingType: "simple_numbers",
    searching: true,
    ordering: true,
    info: true,
    order: [[0, 'desc']],
    deferRender: true,
    autoWidth: false,
    responsive: false,
    dom:
      "<'row g-2 align-items-center'<'col-12 col-md-6'l><'col-12 col-md-6'f>>" +
      "<'row'<'col-12'tr>>" +
      "<'row g-2 align-items-center'<'col-12 col-md-5'i><'col-12 col-md-7'p>>",
    language: {
      search: "Buscar:",
      lengthMenu: "Mostrar _MENU_ registros",
      info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
      infoEmpty: "Sin registros",
      infoFiltered: "(filtrado de _MAX_)",
      zeroRecords: "No se encontraron resultados",
      paginate: { first: "Primero", last: "&Uacute;ltimo", next: "&rarr;", previous: "&larr;" },
      processing: "Procesando..."
    }
  });
});
</script>

<script type="text/javascript" src="admin/js/cuadro_control_lideres.js"></script>

<!-- ===========================
     ✅ FIX BOTÓN VERIFICAR (se queda)
=========================== -->
<script>
(() => {
  'use strict';
  if (window.__LIDERES_VERIFY_BOUND__) return;
  window.__LIDERES_VERIFY_BOUND__ = true;

  const modalEl = document.getElementById('modalConfirmarValidacion');
  const txtEl   = document.getElementById('textoConfirmacion');
  const btnOk   = document.getElementById('btnConfirmarValidacion');

  if (!modalEl || !txtEl || !btnOk) return;

  // ✅ Endpoint REAL (según tu Network)
 const VERIFY_URL = 'admin/ajax/lideres_verificar_ajax.php';



  let pending = null;
  let modalInstance = null;

  function getModal(){
    try { return bootstrap.Modal.getOrCreateInstance(modalEl); }
    catch(e){ return new bootstrap.Modal(modalEl); }
  }

  function setLoading(btn, loading){
    if (!btn) return;
    if (loading) {
      btn.dataset._oldHtml = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Procesando...';
    } else {
      btn.disabled = false;
      if (btn.dataset._oldHtml) btn.innerHTML = btn.dataset._oldHtml;
    }
  }

  function escapeHtml(s){
    return (s ?? '').toString()
      .replace(/&/g,'&amp;')
      .replace(/</g,'&lt;')
      .replace(/>/g,'&gt;')
      .replace(/"/g,'&quot;')
      .replace(/'/g,'&#039;');
  }

  function renderCell(id, accion, usuarioVerificador = '') {
    const cell = document.getElementById('verificado-' + id);
    if (!cell) return;

    if (accion === 'si') {
      cell.innerHTML = `
        <span class="badge bg-success mb-1">Verificado</span>
        ${usuarioVerificador ? `<div class="text-muted" style="font-size:.78rem; line-height:1.1;">por ${escapeHtml(usuarioVerificador)}</div>` : ''}
        <button type="button" class="btn btn-warning btn-sm btn-verificar mt-2" data-id="${id}" data-accion="no">
          <i class="bi bi-x-circle"></i>
        </button>
      `;
    } else {
      cell.innerHTML = `
        <span class="badge bg-secondary mb-1">No Verificado</span>
        <button type="button" class="btn btn-success btn-sm btn-verificar mt-2" data-id="${id}" data-accion="si">
          <i class="bi bi-check-circle"></i>
        </button>
      `;
    }
  }

  function textForAction(accion){
    return (accion === 'si')
      ? '¿Seguro que deseas marcar este registro como <b>Verificado</b>?'
      : '¿Seguro que deseas marcar este registro como <b>No verificado</b>?';
  }

  function injectDebugMsg(html, type='warning'){
    // lo mostramos debajo del texto del modal (sin dañar nada)
    const boxId = 'verifyDebugMsg';
    let box = document.getElementById(boxId);
    if (!box) {
      box = document.createElement('div');
      box.id = boxId;
      box.className = 'mt-2';
      txtEl.parentNode.appendChild(box);
    }
    box.innerHTML = `<div class="alert alert-${type} py-2 mb-0" style="text-align:left">${html}</div>`;
  }

  async function postVerify(id, accion){
    // ⚠️ Mandamos TODO lo típico (por si el backend espera nombres distintos)
    const payload = {
      id: String(id),
      verificado: String(accion),
      accion: String(accion),
      estado: String(accion),
      value: String(accion),
      op: 'verificar'
    };

    // 1) form-urlencoded (lo más compatible con PHP clásico)
    const body = new URLSearchParams();
    Object.keys(payload).forEach(k => body.append(k, payload[k]));

    const res = await fetch(VERIFY_URL, {
      method: 'POST',
      credentials: 'same-origin',
      cache: 'no-store',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
        'Accept': 'application/json, text/plain, */*',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: body.toString()
    });

    const text = await res.text();
    const trimmed = (text || '').trim();

    // Intentar JSON si viene
    let json = null;
    try { json = JSON.parse(trimmed); } catch(e) {}

    // ✅ Caso A: JSON OK
    const okJson = (
      json?.ok === true ||
      json?.success === true ||
      json?.valid === true ||
      json?.output?.valid === true ||
      json?.output?.ok === true
    );
    if (res.status >= 200 && res.status < 300 && okJson) {
      return { ok:true, json, status:res.status, raw:text };
    }

    // ✅ Caso B: Texto plano OK
    const low = trimmed.toLowerCase();
    if (res.status >= 200 && res.status < 300 && (low === '1' || low === 'ok' || low === 'true' || low === 'success')) {
      return { ok:true, json:{ ok:true }, status:res.status, raw:text };
    }

    // ❌ Fallo: devolvió HTML / permiso / 404 / login / etc
    return { ok:false, json, status:res.status, raw:text };
  }

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.btn-verificar');
    if (!btn) return;

    e.preventDefault();
    e.stopPropagation();

    const id = parseInt(btn.getAttribute('data-id') || '0', 10);
    const accion = (btn.getAttribute('data-accion') || '').toLowerCase();

    if (!id || (accion !== 'si' && accion !== 'no')) return;

    pending = { id, accion, btn };
    txtEl.innerHTML = textForAction(accion);
    injectDebugMsg('', 'secondary'); // limpia

    modalInstance = getModal();
    modalInstance.show();
  }, true);

  btnOk.addEventListener('click', async () => {
    if (!pending) return;

    const { id, accion, btn } = pending;

    setLoading(btnOk, true);
    try {
      if (btn) btn.disabled = true;

      const result = await postVerify(id, accion);

      if (result.ok) {
        const usuario =
          result.json?.usuario_verificador ||
          result.json?.output?.response?.usuario_verificador ||
          result.json?.response?.usuario_verificador ||
          '';

        renderCell(id, accion, usuario);

        try { modalInstance?.hide(); } catch(e) {}
        return;
      }

      // 🔥 DEBUG REAL
      const snippet = (result.raw || '').toString().replace(/\s+/g,' ').slice(0, 300);
      console.error('VERIFY FAIL:', {
        url: VERIFY_URL,
        status: result.status,
        raw_first_300: snippet
      });

      injectDebugMsg(
        `No se pudo confirmar la verificación.<br>
         <b>Status:</b> ${result.status}<br>
         <b>Respuesta:</b> <code>${escapeHtml(snippet)}</code><br>
         Abre consola para ver el detalle.`,
        'warning'
      );

    } catch (err) {
      console.error(err);
      injectDebugMsg('Error de red/servidor al verificar. Revisa consola.', 'danger');
    } finally {
      setLoading(btnOk, false);
      if (btn) btn.disabled = false;
      pending = null;
    }
  });

})();
</script>

<!-- ===========================
     MODAL PUESTO (tu JS)
=========================== -->
<script>
/* ... TU BLOQUE COMPLETO DEL MODAL PUESTO QUEDA IGUAL ... */
</script>

</body>
</html>
