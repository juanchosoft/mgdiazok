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
}

include './admin/classes/Lider.php';
include './admin/classes/Departamento.php';
include './admin/classes/Secretarias.php';

// Información
$arr     = Lideres::getAll(null);
$isvalid = $arr['output']['valid'];
$arr     = $arr['output']['response'];
$modulo  = 'Registro Visitas';

// Departamentos
$optionDep = Util::getDepartamentoPrincipal();
$arrDepResp = Departamento::getAll(null);
$isvalidDep = isset($arrDepResp['output']['valid']) ? (bool)$arrDepResp['output']['valid'] : false;
$arrDepList = (isset($arrDepResp['output']['response']) && is_array($arrDepResp['output']['response'])) ? $arrDepResp['output']['response'] : [];
if ($isvalidDep) {
    foreach ($arrDepList as $val) {
        if (!isset($val['codigo_departamento'], $val['departamento'])) continue;
        $cod  = htmlspecialchars((string)$val['codigo_departamento'], ENT_QUOTES, 'UTF-8');
        $name = htmlspecialchars((string)$val['departamento'], ENT_QUOTES, 'UTF-8');
        $optionDep .= "<option value=\"{$cod}\">{$cod} - {$name}</option>";
    }
}

// Secretarías
$optionSec = '<option value="">Seleccione</option>';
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

<body>
<!-- Pre-loader -->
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
          <h6 class="mb-1 fw-semibold">Filtro por tipo de persona</h6>
          <small class="text-muted">
            Selecciona líderes o colaboradores
          </small>
        </div>

        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-funnel-fill text-primary fs-5"></i>
          <select
            id="filtroTipoPersona"
            class="form-select form-select-sm fw-semibold"
            style="min-width:200px;"
          >
            <option value="">Todos</option>
            <option value="Líder">Líder</option>
            <option value="Colaborador">Colaborador</option>
          </select>
        </div>

      </div>
    </div>
  </div>

  <div class="table-responsive mt-3">
    <table id="dynamictable" class="table table-striped table-sm fs-9 mb-0">
      <thead>
  <tr class="border-1">
    <th>Id</th>
    <th>Doc</th>
    <th>Nombre</th>
    <th>Tel</th>
    <th>Municipio</th>
    <th>Fecha</th>
    <th>Imagen</th>
    <th>Puesto votación</th>
    <th>Validación</th>
    <th>Ingresado por</th>
    <th>Acciones</th>
  </tr>
</thead>


      <tbody>
<?php if ($isvalid): ?>
  <?php
  $imgBasePath = "assets/img/admin/";
  foreach ($arr as $item):
    $img = !empty($item["img"])
      ? $imgBasePath . htmlspecialchars($item["img"])
      : 'assets/images/logorelsinf.png';

    $verificado = $item['verificado'] ?? 'no';
    $usuario_verificador = $item['usuario_verificador'] ?? '';
    $usuario_creador = $item['usuario_creador'] ?? '';
    $tipo_ingreso = $item['tipo_ingreso'] ?? 'manual';
  ?>
  <tr>
    <!-- ID -->
    <td><?= htmlspecialchars($item['id']) ?></td>

    <!-- DOCUMENTO -->
    <td><?= htmlspecialchars($item['identificacion_num']) ?></td>

    <!-- NOMBRE -->
    <td><?= htmlspecialchars($item['nombre'].' '.$item['apellido']) ?></td>

    <!-- TEL -->
    <td><?= htmlspecialchars($item['telefono']) ?></td>

    <!-- MUNICIPIO -->
    <td><?= htmlspecialchars($item['municipio']) ?></td>

    <!-- FECHA -->
    <td><?= htmlspecialchars($item['created_at']) ?></td>

    <!-- IMAGEN -->
    <td>
      <img
        src="<?= $img ?>"
        width="60"
        height="60"
        class="rounded shadow-sm"
        style="cursor:pointer"
        data-toggle="modal"
        data-target="#imageModal<?= $item['id'] ?>"
      >
    </td>

<td class="text-center">
  <div class="d-flex justify-content-center gap-1 flex-wrap">

    <!-- 1) Botón Registraduría (NO SE TOCA: sigue igual) -->
    <button
      type="button"
      class="btn btn-info btn-sm btn-donde-vota"
      data-bs-toggle="modal"
      data-bs-target="#modalDondeVota"
      data-cedula="<?= htmlspecialchars($item['identificacion_num']) ?>"
      data-nombre="<?= htmlspecialchars($item['nombre'].' '.$item['apellido']) ?>"
      title="Consultar puesto de votación (Registraduría)"
    >
      <i class="bi bi-geo-alt"></i>
    </button>

    <!-- 2) Botón NUEVO: Pegar/Guardar -->
    <button
      type="button"
      class="btn btn-outline-primary btn-sm btn-puesto"
      data-bs-toggle="modal"
      data-bs-target="#modalPuestoVotacion"
      data-id="<?= (int)$item['id'] ?>"
      data-doc="<?= htmlspecialchars($item['identificacion_num']) ?>"
      data-nombre="<?= htmlspecialchars($item['nombre'].' '.$item['apellido']) ?>"
      title="Pegar y guardar puesto de votación"
    >
      <i class="bi bi-clipboard-check"></i>
    </button>

  </div>
</td>



    <td class="text-center" id="verificado-<?= $item['id'] ?>">
      <?php if ($verificado === 'si'): ?>
        <div class="d-flex flex-column align-items-center gap-1">
          <span class="badge bg-success">Verificado</span>
          <?php if (!empty($usuario_verificador)): ?>
            <small class="text-muted" style="font-size:0.75rem;">
              por <?= htmlspecialchars($usuario_verificador) ?>
            </small>
          <?php endif; ?>
          <button
            class="btn btn-warning btn-sm btn-verificar"
            data-id="<?= $item['id'] ?>"
            data-accion="no"
            title="Marcar como No Verificado"
          >
            <i class="bi bi-x-circle"></i>
          </button>
        </div>
      <?php else: ?>
        <div class="d-flex flex-column align-items-center gap-1">
          <span class="badge bg-secondary">No Verificado</span>
          <button
            class="btn btn-success btn-sm btn-verificar"
            data-id="<?= $item['id'] ?>"
            data-accion="si"
            title="Marcar como Verificado"
          >
            <i class="bi bi-check-circle"></i>
          </button>
        </div>
      <?php endif; ?>
    </td>

    <!-- VALIDADO POR -->
<!-- <td id="validado-por-<?= $item['id'] ?>">
  <?= !empty($item['usuario_verificador'])
      ? htmlspecialchars($item['usuario_verificador'])
      : '-' ?>
</td> -->




    <!-- INGRESADO POR -->
    <td>
      <?php
        if ($tipo_ingreso === 'excel') {
            echo 'Excel - ' . htmlspecialchars($usuario_creador ?: 'Sistema');
        } else {
            echo htmlspecialchars($usuario_creador ?: 'Manual');
        }
      ?>
    </td>

    <!-- ACCIONES -->
    <td class="text-center">
      <button
        class="btn btn-danger btn-sm btn-eliminar"
        data-id="<?= $item['id'] ?>"
        data-nombre="<?= htmlspecialchars($item['nombre'].' '.$item['apellido']) ?>"
        title="Eliminar"
      >
        <i class="bi bi-trash"></i>
      </button>
    </td>
  </tr>

  <!-- MODAL IMAGEN -->
  <div class="modal fade" id="imageModal<?= $item['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">
            Foto del municipio de <?= htmlspecialchars($item['municipio']) ?>
          </h5>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body text-center">
          <img src="<?= $img ?>" class="img-fluid">
        </div>
      </div>
    </div>
  </div>

  <?php endforeach; ?>
<?php endif; ?>
</tbody>

    </table>
  </div>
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

<!-- Modal Editar Líder -->
<div class="modal fade" id="modalEditarLider" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Editar Líder / Colaborador</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form id="formEditarLider" class="row g-3">
          <input type="hidden" id="edit_id" name="id">

          <div class="col-md-4">
            <label for="edit_nombre" class="form-label">Nombre Completo<span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="edit_nombre" name="nombre" required>
          </div>

          <div class="col-md-4">
            <label for="edit_identificacion_tipo" class="form-label">Tipo Identificación<span class="text-danger">*</span></label>
            <select class="form-select" id="edit_identificacion_tipo" name="identificacion_tipo" required>
              <option value="CC">CC</option>
              <option value="CE">CE</option>
              <option value="TI">TI</option>
            </select>
          </div>

          <div class="col-md-4">
            <label for="edit_identificacion_num" class="form-label">Número Identificación<span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="edit_identificacion_num" name="identificacion_num" required>
          </div>

          <div class="col-md-4">
            <label for="edit_profesion" class="form-label">Profesión</label>
            <input type="text" class="form-control" id="edit_profesion" name="profesion">
          </div>

          <div class="col-md-4">
            <label for="edit_fecha_nacimiento" class="form-label">Fecha Nacimiento</label>
            <input type="date" class="form-control" id="edit_fecha_nacimiento" name="fecha_nacimiento">
          </div>

          <div class="col-md-4">
            <label for="edit_tbl_secretarias_id" class="form-label">Referenciado<span class="text-danger">*</span></label>
            <select class="form-select" id="edit_tbl_secretarias_id" name="tbl_secretarias_id" required>
              <?php echo $optionSec; ?>
            </select>
          </div>

          <div class="col-md-4">
            <label for="edit_contratista" class="form-label">Contratista<span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="edit_contratista" name="contratista" required>
          </div>

          <div class="col-md-4">
            <label for="edit_email" class="form-label">Email</label>
            <input type="email" class="form-control" id="edit_email" name="email">
          </div>

          <div class="col-md-4">
            <label for="edit_telefono" class="form-label">Celular<span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="edit_telefono" name="telefono" required>
          </div>

          <div class="col-md-4">
            <label for="edit_tbl_departamento_id" class="form-label">Departamento<span class="text-danger">*</span></label>
            <select class="form-select" id="edit_tbl_departamento_id" name="tbl_departamento_id" required>
              <?php echo $optionDep; ?>
            </select>
          </div>

          <div class="col-md-4">
            <label for="edit_tbl_municipio_id" class="form-label">Municipio<span class="text-danger">*</span></label>
            <select class="form-select" id="edit_tbl_municipio_id" name="tbl_municipio_id" required>
              <option value="">Seleccione</option>
            </select>
          </div>

          <div class="col-md-4">
            <label for="edit_senado" class="form-label">Participa en Senado</label>
            <select class="form-select" id="edit_senado" name="senado">
              <option value="no">NO</option>
              <option value="si">Si</option>
            </select>
          </div>

          <div class="col-md-4">
            <label for="edit_camara" class="form-label">Participa en Cámara</label>
            <select class="form-select" id="edit_camara" name="camara">
              <option value="no">NO</option>
              <option value="si">Si</option>
            </select>
          </div>

          <div class="col-md-4">
            <label for="edit_habilitado" class="form-label">Habilitado<span class="text-danger">*</span></label>
            <select class="form-select" id="edit_habilitado" name="habilitado" required>
              <option value="si">Si</option>
              <option value="no">No</option>
            </select>
          </div>

          <div class="col-md-8">
            <label for="edit_observaciones" class="form-label">Observaciones</label>
            <textarea class="form-control" id="edit_observaciones" name="observaciones" rows="3"></textarea>
          </div>

        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" id="btnGuardarEdicion">Guardar Cambios</button>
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

          <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-primary" id="dvAbrir">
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

<!-- Modal Puesto de Votación (pegar / separar / guardar) -->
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
          <!-- Texto pegado -->
          <div class="col-12">
            <label class="form-label fw-semibold">Texto pegado</label>
            <textarea id="pvTexto" class="form-control" rows="3" placeholder="Pega aquí..."></textarea>

            <div class="d-flex gap-2 mt-2 flex-wrap">
              <button type="button" class="btn btn-outline-secondary btn-sm" id="pvBtnSeparar">
                <i class="bi bi-split"></i> Separar campos
              </button>

              <!-- ✅ NUEVO: geocodificar -->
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

          <!-- Campos -->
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

          <!-- ✅ NUEVO: coordenadas -->
          <div class="col-md-4">
            <label class="form-label">Latitud *</label>
            <input type="text" id="pvLat" class="form-control" placeholder="Ej: 7.119349" readonly>
          </div>

          <div class="col-md-4">
            <label class="form-label">Longitud *</label>
            <input type="text" id="pvLng" class="form-control" placeholder="Ej: -73.122741" readonly>
          </div>

          <!-- ✅ NUEVO: mapa -->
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

<!-- JS -->
 <script>
(() => {
  // URL oficial de consulta
  const URL_CENSO = "https://wsp.registraduria.gov.co/censo/"; // 

  const modalEl = document.getElementById("modalDondeVota");
  if (!modalEl) return;

  const dvNombre = document.getElementById("dvNombre");
  const dvCedulaText = document.getElementById("dvCedulaText");
  const dvCopiar = document.getElementById("dvCopiar");
  const dvAbrir = document.getElementById("dvAbrir");
  const dvMsg = document.getElementById("dvMsg");

  let cedulaActual = "";

  function setMsg(html, type="info") {
    dvMsg.innerHTML = `<div class="alert alert-${type} py-2 mb-0">${html}</div>`;
  }

  // Cuando abren el modal desde un botón de la tabla
  modalEl.addEventListener("show.bs.modal", async (event) => {
    const btn = event.relatedTarget;
    if (!btn) return;

    const cedula = (btn.getAttribute("data-cedula") || "").replace(/\D+/g, "");
    const nombre = btn.getAttribute("data-nombre") || "—";

    cedulaActual = cedula;

    dvNombre.textContent = nombre;
    dvCedulaText.textContent = cedula || "—";
    dvAbrir.href = URL_CENSO;

    dvMsg.innerHTML = "";

    // Intentar copiar automáticamente al abrir (si el navegador lo permite)
    if (cedulaActual) {
      try {
        await navigator.clipboard.writeText(cedulaActual);
        setMsg("✅ Cédula copiada. Abre la consulta oficial y pégala.", "success");
      } catch (e) {
        setMsg("Abre la consulta oficial y pega la cédula. (Si deseas, usa el botón Copiar).", "info");
      }
    }
  });

  dvCopiar.addEventListener("click", async () => {
    if (!cedulaActual) return setMsg("No hay cédula para copiar.", "warning");

    try {
      await navigator.clipboard.writeText(cedulaActual);
      setMsg("✅ Cédula copiada al portapapeles.", "success");
    } catch (e) {
      setMsg("Tu navegador bloqueó el copiado automático. Copia manualmente la cédula.", "warning");
    }
  });
})();
</script>

    <!-- //  INICIO SCRIPT PARA GUARDAR -->
<script>
(() => {
  'use strict';

  const modalEl = document.getElementById('modalPuestoVotacion');
  if (!modalEl) return;

  // ====== Campos del modal ======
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

  // ✅ Coordenadas (deben existir en el modal)
  const pvLat = document.getElementById('pvLat');
  const pvLng = document.getElementById('pvLng');

  // ====== Botones ======
  const pvBtnSeparar = document.getElementById('pvBtnSeparar');
  const pvBtnCopiar = document.getElementById('pvBtnCopiar');
  const pvBtnLimpiar = document.getElementById('pvBtnLimpiar');
  const pvBtnGuardar = document.getElementById('pvBtnGuardar');

  // ✅ Evita doble binding si el script se carga dos veces
  if (pvBtnGuardar && pvBtnGuardar.dataset.bound === '1') return;
  if (pvBtnGuardar) pvBtnGuardar.dataset.bound = '1';

  // ====== UI Helpers ======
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

  // ====== Parser robusto ======
  function normalizeLine(s) {
    return (s || '').replace(/\r/g, '').trim();
  }

  function parseLinea(linea) {
    const line = normalizeLine(linea);
    if (!line) return null;

    // 1) Tabs (Excel)
    let parts = line.split('\t').map(x => x.trim()).filter(x => x !== '');
    // 2) 2+ espacios
    if (parts.length < 6) parts = line.split(/\s{2,}/).map(x => x.trim()).filter(x => x !== '');
    // 3) 1+ espacios
    if (parts.length < 6) parts = line.split(/\s+/).map(x => x.trim()).filter(x => x !== '');

    if (parts.length < 6) return null;

    const nuip = parts[0];
    const dep = parts[1];
    const mun = parts[2];
    const puesto = parts[3];
    const mesa = parts[parts.length - 1];
    const direccion = parts.slice(4, parts.length - 1).join(' ');

    return { nuip, dep, mun, puesto, direccion, mesa };
  }

  function firstNonEmptyLine(text) {
    return (text || '').split('\n').map(l => l.trim()).find(l => l.length) || '';
  }

  // ====== Geocoding automático ======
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

    // Requisito: dep + mun + dir
    if (!dep || !mun || !dir) return '';

    // Más preciso si incluye puesto
    const parts = [];
    if (pto) parts.push(pto);
    parts.push(dir);
    parts.push(mun);
    parts.push(dep);
    parts.push('Colombia');

    return parts.join(', ');
  }

  function geocodeNow() {
    const addr = buildAddress();
    if (!addr) return;

    if (!googleReady()) {
      setMsg('⚠️ No está cargada la API de Google Maps, no puedo obtener coordenadas.', 'warning');
      return;
    }

    if (!geocoder) geocoder = new google.maps.Geocoder();

    setMsg('📍 Obteniendo coordenadas automáticamente…', 'info');

    geocoder.geocode({ address: addr }, (results, status) => {
      if (status !== 'OK' || !results || !results[0]) {
        console.error('Geocode:', status, results);
        // No bloqueamos el guardado, pero avisamos
        setMsg('⚠️ No encontré coordenadas con esa dirección. Ajusta dirección/municipio/depto.', 'warning');
        return;
      }

      const loc = results[0].geometry.location;
      const lat = loc.lat().toFixed(8);
      const lng = loc.lng().toFixed(8);
      setLatLng(lat, lng);

      setMsg('✅ Coordenadas listas. Ya puedes guardar.', 'success');
    });
  }

  function geocodeDebounced(ms = 900) {
    clearTimeout(geoTimer);
    geoTimer = setTimeout(() => {
      // Solo intenta si ya tengo dep+mun+dir
      if (buildAddress()) geocodeNow();
    }, ms);
  }

  // Cada vez que cambie dep/mun/dir/puesto, recalcula automático
  pvDepartamento?.addEventListener('input', () => geocodeDebounced(900));
  pvMunicipio?.addEventListener('input', () => geocodeDebounced(900));
  pvDireccion?.addEventListener('input', () => geocodeDebounced(900));
  pvPuesto?.addEventListener('input', () => geocodeDebounced(900));

  // ====== Eventos modal ======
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

  // ✅ Separar campos (arreglado) + geocoding automático al final
  pvBtnSeparar?.addEventListener('click', (e) => {
    e.preventDefault();
    e.stopPropagation();

    clearMsg();

    const linea = firstNonEmptyLine(pvTexto.value);
    const parsed = parseLinea(linea);

    if (!parsed) {
      return setMsg(
        'No pude separar. Pega 6 columnas: NUIP, DEP, MUN, PUESTO, DIRECCIÓN, MESA (ideal con TAB desde Excel).',
        'warning'
      );
    }

    pvNuip.value = parsed.nuip;
    pvDepartamento.value = parsed.dep;
    pvMunicipio.value = parsed.mun;
    pvPuesto.value = parsed.puesto;
    pvDireccion.value = parsed.direccion;
    pvMesa.value = parsed.mesa;

    setMsg('✅ Campos separados. Buscando coordenadas…', 'info');

    // ✅ Automático: apenas tenga dep+mun+dir, geocodifica
    geocodeDebounced(200);
  });

  // ====== Guardar ======
  pvBtnGuardar?.addEventListener('click', async (e) => {
    e.preventDefault();
    e.stopPropagation();
    clearMsg();

    const id = parseInt(pvId.value || '0', 10);
    if (!id) return setMsg('ID inválido del registro.', 'danger');

    // Auto-separar si pegó texto y no separó
    if (!pvNuip.value.trim() && pvTexto.value.trim()) {
      const linea = firstNonEmptyLine(pvTexto.value);
      const parsed = parseLinea(linea);
      if (parsed) {
        pvNuip.value = parsed.nuip;
        pvDepartamento.value = parsed.dep;
        pvMunicipio.value = parsed.mun;
        pvPuesto.value = parsed.puesto;
        pvDireccion.value = parsed.direccion;
        pvMesa.value = parsed.mesa;
      }
    }

    // Validación campos base
    if (!pvDepartamento.value.trim() || !pvMunicipio.value.trim() || !pvDireccion.value.trim()) {
      return setMsg('Faltan datos mínimos: Departamento, Municipio y Dirección.', 'warning');
    }

    // ✅ Si no hay coords, intenta geocodificar una vez antes de enviar
    if ((!pvLat || !pvLat.value.trim()) || (!pvLng || !pvLng.value.trim())) {
      if (buildAddress() && googleReady()) {
        geocodeNow();
        // espera corta para que el geocode responda (no bloquea infinito)
        await new Promise(r => setTimeout(r, 900));
      }
    }

    const latVal = pvLat ? pvLat.value.trim() : '';
    const lngVal = pvLng ? pvLng.value.trim() : '';

    if (!latVal || !lngVal) {
      return setMsg('No pude obtener coordenadas. Revisa la dirección o carga Google Maps.', 'warning');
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

      try {
        json = JSON.parse(text);
      } catch (err) {
        console.error('NO JSON:', text);
        setMsg('El servidor devolvió una respuesta inválida (no JSON).', 'danger');
        return;
      }

      if (json && json.ok) {
        setMsg(json.msg || '✅ Guardado correctamente (incluye coordenadas).', 'success');

        // recargar datatable si existe
        try {
          if (window.jQuery && window.$ && $.fn?.DataTable?.isDataTable('#dynamictable')) {
            $('#dynamictable').DataTable().ajax.reload(null, false);
          }
        } catch (e) {}

        // cerrar modal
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






<!-- //  FIN SCRIPT PARA GUARDAR -->

<?php include 'admin/include/gerenic_script.php'; ?>
<?php include './admin/include/generic_dataTables.php'; ?>
<?php include 'admin/include/scriptsgober360.php'; ?>
<script type="text/javascript" src="admin/js/cuadro_control_lideres.js"></script>

</body>
</html>
