<?php
include './admin/include/head.php';
require './admin/include/generic_classes.php';

// Permisos
$view   = SessionData::getPermission(73);
$create = SessionData::getPermission(74);
$edit   = SessionData::getPermission(75);

// Validación
if (!$view) {
    require 'permiso_denegado.php';
    exit;
}

include './admin/classes/Departamento.php';
include './admin/classes/Secretarias.php';

$modulo = 'Registro Requerimiento';

// Departamentos
$arrDep = Departamento::getAll(null);
$arrDep = $arrDep['output']['response'];
$optionDep = '<option value="">Seleccione departamento</option>';
foreach ($arrDep as $val) {
    $selected = ($val['codigo_departamento'] == '68') ? 'selected' : '';
    $optionDep .= "<option value='" . $val['codigo_departamento'] . "' $selected>" . $val['codigo_departamento'] . " - " . $val['departamento'] . "</option>";
}

// Secretarías
$arrSecretaria = Secretarias::getAll(null);
$arrSecretaria = $arrSecretaria['output']['response'];
$optionSecretaria = '<option value="">Seleccione</option>';
foreach ($arrSecretaria as $val) {
    $optionSecretaria .= "<option value='" . $val['id'] . "'>" . $val['secretaria'] . "</option>";
}
?>

<!DOCTYPE html>
<html lang="es" dir="ltr" data-navigation-type="default" data-navbar-horizontal-shape="default">
<head>
  <meta charset="UTF-8">
  <title>Registro de Requerimientos</title>

  <style>
    :root{
      --rq-primary:#2563eb;
      --rq-primary-2:#4f46e5;
      --rq-info:#0ea5e9;
      --rq-success:#10b981;
      --rq-dark:#0f172a;
      --rq-dark-2:#162033;
      --rq-text:#334155;
      --rq-muted:#64748b;
      --rq-border:#dbe4f0;
      --rq-bg:#f4f8ff;
      --rq-white:#fff;
      --rq-radius-xl:30px;
      --rq-radius-lg:22px;
      --rq-radius-md:18px;
      --rq-shadow:0 20px 55px rgba(15,23,42,.09);
      --rq-shadow-strong:0 30px 80px rgba(15,23,42,.18);
    }

    body{
      background:
        radial-gradient(circle at top left, rgba(37,99,235,.06), transparent 20%),
        radial-gradient(circle at bottom right, rgba(16,185,129,.05), transparent 22%),
        linear-gradient(180deg, #f7fbff 0%, #f4f8ff 100%);
    }

    .rq-page-wrap{
      padding-bottom:30px;
    }

    .rq-hero{
      position:relative;
      overflow:hidden;
      border-radius:32px;
      padding:34px;
      background:
        radial-gradient(circle at top right, rgba(96,165,250,.22), transparent 26%),
        radial-gradient(circle at bottom left, rgba(16,185,129,.16), transparent 26%),
        linear-gradient(135deg, #0b1220 0%, #162033 48%, #1d2b46 100%);
      color:#fff;
      box-shadow:var(--rq-shadow-strong);
      border:1px solid rgba(255,255,255,.08);
      margin-bottom:24px;
    }

    .rq-hero::before{
      content:"";
      position:absolute;
      inset:0;
      background:linear-gradient(135deg, rgba(255,255,255,.07), rgba(255,255,255,0));
      pointer-events:none;
    }

    .rq-badge{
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

    .rq-hero-title{
      font-size:clamp(1.8rem, 3vw, 2.7rem);
      line-height:1.05;
      font-weight:900;
      letter-spacing:-.04em;
      margin-bottom:12px;
      color:rgba(255,255,255,.78);
    }

    .rq-hero-text{
      color:rgba(255,255,255,.78);
      max-width:760px;
      margin:0;
      font-size:1rem;
    }

    .rq-mini{
      border-radius:20px;
      padding:18px;
      background:rgba(255,255,255,.10);
      border:1px solid rgba(255,255,255,.10);
      backdrop-filter:blur(12px);
      height:100%;
    }

    .rq-mini small{
      display:block;
      color:rgba(255,255,255,.72);
      font-weight:700;
      text-transform:uppercase;
      margin-bottom:7px;
      letter-spacing:.04em;
    }

    .rq-mini strong{
      display:block;
      color:#fff;
      font-size:1.25rem;
      line-height:1.1;
      font-weight:900;
    }

    .rq-card{
      position:relative;
      border-radius:var(--rq-radius-xl);
      background:rgba(255,255,255,.95);
      border:1px solid rgba(219,228,240,.95);
      box-shadow:var(--rq-shadow);
      overflow:hidden;
      margin-bottom:24px;
    }

    .rq-card::before{
      content:"";
      position:absolute;
      top:0;
      left:0;
      width:100%;
      height:5px;
      background:linear-gradient(90deg, var(--rq-primary), var(--rq-primary-2), var(--rq-success));
    }

    .rq-card-header{
      padding:26px 28px 10px;
    }

    .rq-card-title{
      margin:0 0 6px 0;
      color:var(--rq-dark);
      font-weight:900;
      font-size:1.35rem;
      letter-spacing:-.03em;
    }

    .rq-card-subtitle{
      color:var(--rq-muted);
      margin:0;
      font-size:.95rem;
    }

    .rq-card-body{
      padding:18px 28px 28px;
    }

    .rq-pill{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding:9px 14px;
      border-radius:999px;
      background:linear-gradient(135deg, rgba(37,99,235,.10), rgba(79,70,229,.10));
      color:var(--rq-primary);
      font-size:.82rem;
      font-weight:800;
      margin-bottom:18px;
    }

    .rq-form-block{
      border-radius:22px;
      padding:22px;
      background:linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
      border:1px solid #edf3fa;
      box-shadow:0 10px 28px rgba(15,23,42,.04);
    }

    .rq-form-title{
      display:flex;
      align-items:center;
      gap:10px;
      font-size:1rem;
      font-weight:800;
      color:var(--rq-dark);
      margin-bottom:18px;
    }

    .rq-form-title i{
      width:40px;
      height:40px;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      border-radius:12px;
      background:linear-gradient(135deg, rgba(37,99,235,.12), rgba(14,165,233,.12));
      color:var(--rq-primary);
    }

    .form-floating > .form-control,
    .form-floating > .form-select{
      min-height:60px;
      border-radius:18px;
      border:1px solid var(--rq-border);
      box-shadow:none !important;
      background:#fff;
    }

    .form-floating > .form-control:focus,
    .form-floating > .form-select:focus{
      border-color:rgba(37,99,235,.45);
      box-shadow:0 0 0 5px rgba(37,99,235,.10) !important;
    }

    .form-floating > textarea.form-control{
      min-height:135px;
      border-radius:20px;
    }

    .form-floating > label{
      color:var(--rq-muted);
      font-weight:600;
    }

    .rq-upload{
      border-radius:22px;
      border:1.5px dashed #bfd0e6;
      background:
        radial-gradient(circle at top right, rgba(37,99,235,.06), transparent 20%),
        linear-gradient(180deg, #fbfdff 0%, #f4f9ff 100%);
      padding:22px;
      transition:.25s ease;
    }

    .rq-upload:hover{
      border-color:var(--rq-primary);
      transform:translateY(-1px);
      box-shadow:0 16px 34px rgba(37,99,235,.08);
    }

    .rq-upload h5{
      margin-bottom:6px;
      font-weight:900;
      color:var(--rq-dark);
    }

    .rq-upload p{
      margin-bottom:14px;
      color:var(--rq-muted);
      font-size:.92rem;
    }

    .rq-upload input[type=file]{
      border-radius:16px;
      border:1px solid var(--rq-border);
      padding:12px 14px;
      background:#fff;
    }

    .rq-file-status{
      margin-top:10px;
      color:var(--rq-muted);
      font-size:.88rem;
      font-weight:600;
    }

    .rq-actions{
      display:flex;
      justify-content:flex-end;
      gap:14px;
      flex-wrap:wrap;
    }

    .btn-rq-secondary{
      border:none;
      border-radius:15px;
      padding:13px 22px;
      background:#eef4ff;
      color:#1e3a8a;
      font-weight:800;
    }

    .btn-rq-primary{
      border:none;
      border-radius:15px;
      padding:13px 24px;
      color:#fff;
      font-weight:800;
      background:linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #0ea5e9 100%);
      box-shadow:0 16px 34px rgba(37,99,235,.26);
    }

    .btn-rq-primary:hover,
    .btn-rq-secondary:hover{
      transform:translateY(-1px);
    }

    .rq-table-wrap{
      border-radius:22px;
      overflow:hidden;
      border:1px solid #edf2f8;
      background:#fff;
    }

    .rq-table thead th{
      background:linear-gradient(135deg, #0f172a, #162033);
      color:#fff;
      border:none;
      font-size:.83rem;
      font-weight:800;
      text-transform:uppercase;
      padding:15px 14px;
      white-space:nowrap;
    }

    .rq-table tbody td{
      padding:14px;
      vertical-align:middle;
      border-color:#edf2f8;
      color:var(--rq-text);
      white-space:nowrap;
    }

    .rq-table tbody tr:hover{
      background:#f8fbff;
    }

    .rq-chip{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:8px 12px;
      border-radius:999px;
      background:rgba(37,99,235,.10);
      color:var(--rq-primary);
      font-size:.78rem;
      font-weight:800;
      border:1px solid rgba(37,99,235,.12);
    }

    .rq-doc-btn{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:8px 12px;
      border-radius:999px;
      background:#f5f9ff;
      color:var(--rq-primary);
      font-size:.82rem;
      font-weight:800;
      text-decoration:none;
      border:1px solid rgba(37,99,235,.18);
    }

    .rq-empty{
      text-align:center;
      padding:34px 18px !important;
      color:var(--rq-muted) !important;
      font-weight:600;
    }

    .rq-select-status{
      margin-top:8px;
      font-size:.82rem;
      color:var(--rq-muted);
      font-weight:700;
    }

    @media (max-width: 991.98px){
      .rq-hero{padding:24px;}
      .rq-card-header,.rq-card-body{padding-left:18px;padding-right:18px;}
    }

    @media (max-width: 575.98px){
      .rq-actions{flex-direction:column;}
      .btn-rq-primary,.btn-rq-secondary{width:100%;}
      .rq-hero-title{font-size:1.55rem;}
    }
  </style>
</head>

<body>
  <main class="main" id="top">
    <?php include './admin/include/navbar.php'; ?>
    <?php include './admin/include/header.php'; ?>

    <div class="content">
     

      <div class="rq-page-wrap">
        <div class="col-12 col-xxl-11 mx-auto">

          <div class="rq-hero">
            <div class="row g-4 align-items-center">
              <div class="col-lg-8">
                <div class="rq-badge">
                  <i class="uil uil-briefcase-alt"></i>
                  Gestión estratégica de requerimientos
                </div>
                <h1 class="rq-hero-title">Registro de requerimientos</h1>
                <p class="rq-hero-text">
                  
                </p>
              </div>
              <div class="col-lg-4">
                <div class="row g-3">
                  <div class="col-6">
                    <div class="rq-mini">
                      <small>Estado</small>
                      <strong>Activo</strong>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="rq-mini">
                      <small>Adjuntos</small>
                      <strong>OK</strong>
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="rq-mini">
                      <small>Capacidad</small>
                      <strong>Registro + soporte + consulta</strong>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="rq-card">
            <div class="rq-card-header">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                  <h3 class="rq-card-title">Nuevo requerimiento</h3>
                  <p class="rq-card-subtitle">Completa la información y adjunta el soporte documental si aplica.</p>
                </div>
                <span class="rq-chip"><i class="uil uil-layer-group"></i> SaaS UI Experience</span>
              </div>
            </div>

            <div class="rq-card-body">
              <div class="rq-pill">
                <i class="uil uil-edit-alt"></i>
                Formulario de registro
              </div>

              <form class="row g-4" id="formrequerimiento" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="op" id="op" value="save">
                <input type="hidden" name="id" id="id">

                <div class="col-12">
                  <div class="rq-form-block">
                    <div class="rq-form-title">
                      <i class="uil uil-file-info-alt"></i>
                      Información principal
                    </div>

                    <div class="row g-4">
                      <div class="col-sm-6 col-lg-4">
                        <div class="form-floating">
                          <select class="form-select" id="partido" name="partido" required>
                            <?php echo $optionSecretaria; ?>
                          </select>
                          <label>Secretaría <span class="text-danger">*</span></label>
                        </div>
                      </div>

                      <div class="col-sm-6 col-lg-4">
                        <div class="form-floating">
                          <select class="form-select"
                                  id="tbl_departamento_id"
                                  name="tbl_departamento_id"
                                  required>
                            <?php echo $optionDep; ?>
                          </select>
                          <label>Departamento <span class="text-danger">*</span></label>
                        </div>
                        <div class="rq-select-status" id="statusDepartamento">
                          Departamento por defecto: Santander (68)
                        </div>
                      </div>

                      <div class="col-sm-6 col-lg-4">
                        <div class="form-floating">
                          <select class="form-select"
                                  id="tbl_municipio_id"
                                  name="tbl_municipio_id"
                                  required>
                            <option value="">Cargando municipios...</option>
                          </select>
                          <label>Municipio <span class="text-danger">*</span></label>
                        </div>
                        <div class="rq-select-status" id="statusMunicipio">
                          Esperando carga de municipios...
                        </div>
                      </div>

                      <div class="col-md-6 col-lg-4">
                        <div class="form-floating">
                          <input type="text"
                                 class="form-control"
                                 id="requerimiento"
                                 name="requerimiento"
                                 placeholder="Requerimiento"
                                 required>
                          <label>Requerimiento <span class="text-danger">*</span></label>
                        </div>
                      </div>

                      <div class="col-md-6 col-lg-4">
                        <div class="form-floating">
                          <input type="text"
                                 class="form-control"
                                 id="cantidad"
                                 name="cantidad"
                                 placeholder="Cantidad"
                                 inputmode="numeric"
                                 pattern="[0-9]*"
                                 maxlength="10"
                                 oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                 required>
                          <label>Cantidad <span class="text-danger">*</span></label>
                        </div>
                      </div>

                      <div class="col-md-12 col-lg-4">
                        <div class="form-floating">
                          <input type="text"
                                 class="form-control"
                                 id="beneficiados"
                                 name="beneficiados"
                                 placeholder="Beneficiados">
                          <label>Beneficiados</label>
                        </div>
                      </div>

                      <div class="col-12">
                        <div class="form-floating">
                          <textarea class="form-control"
                                    id="observaciones"
                                    name="observaciones"
                                    placeholder="Observaciones"></textarea>
                          <label>Observaciones</label>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12">
                  <div class="rq-upload">
                    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-2">
                      <div>
                        <h5>Documento soporte</h5>
                        <p>Adjunta PDF, Word, Excel o imagen como respaldo del requerimiento. Tamaño máximo sugerido: 10MB.</p>
                      </div>
                      <span class="rq-chip"><i class="uil uil-paperclip"></i> Adjunto opcional</span>
                    </div>

                    <input type="file"
                           class="form-control"
                           id="documento"
                           name="documento"
                           accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">

                    <div class="rq-file-status" id="documentoInfo">
                      No has seleccionado ningún archivo.
                    </div>
                  </div>
                </div>

                <div class="col-12">
                  <div class="rq-actions">
                    <button type="button" class="btn-rq-secondary" onclick="REQUERIMIENTO.clearFormCustom();">
                      <i class="uil uil-refresh me-1"></i> Limpiar
                    </button>

                    <?php if ($create || $edit): ?>
                    <button type="button" class="btn-rq-primary" onclick="return REQUERIMIENTO.validateData();">
                      <i class="uil uil-save me-1"></i> Guardar requerimiento
                    </button>
                    <?php endif; ?>
                  </div>
                </div>
              </form>
            </div>
          </div>          
        </div>
      </div>

      <?php include './admin/include/footer.php'; ?>
    </div>
  </main>
  <script>
document.addEventListener('DOMContentLoaded', function () {
  const cantidadInput = document.getElementById('cantidad');

  if (cantidadInput) {
    cantidadInput.addEventListener('input', function () {
      this.value = this.value.replace(/[^0-9]/g, '');
    });
  }
});
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php include 'admin/include/gerenic_script.php'; ?>

<script src="admin/js/lib/util.js"></script>
<script src="admin/js/departamento.js"></script>
<script src="admin/js/requerimiento.js"></script>

<?php include 'admin/include/scriptsgober360.php'; ?>





  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const inputDocumento = document.getElementById('documento');
      const infoDocumento = document.getElementById('documentoInfo');

      if (inputDocumento && infoDocumento) {
        inputDocumento.addEventListener('change', function () {
          if (this.files && this.files.length > 0) {
            const file = this.files[0];
            const sizeKb = Math.round(file.size / 1024);
            infoDocumento.innerHTML =
              '<span style="color:#0f172a;font-weight:800;">Archivo seleccionado:</span> ' +
              file.name +
              ' <span style="color:#64748b;">(' + sizeKb + ' KB)</span>';
          } else {
            infoDocumento.innerHTML = 'No has seleccionado ningún archivo.';
          }
        });
      }
    });
  </script>
</body>
</html>