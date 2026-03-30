<?php
include './admin/include/head.php';
require './admin/include/generic_classes.php';

// Permisos
$view   = SessionData::getPermission(8);
$create = SessionData::getPermission(9);
$edit   = SessionData::getPermission(10);

// Validación permisos
if (!$view) {
    require 'permiso_denegado.php';
    exit;
}

include './admin/classes/Departamento.php';
include './admin/classes/Secretarias.php';

$modulo = 'Lideres';

// ===============================
// Información de Departamentos
// ===============================
$optionDep = Util::getDepartamentoPrincipal();

$arrDepResp = Departamento::getAll(null);
$isvalidDep = isset($arrDepResp['output']['valid']) ? (bool)$arrDepResp['output']['valid'] : false;
$arrDepList = (isset($arrDepResp['output']['response']) && is_array($arrDepResp['output']['response']))
    ? $arrDepResp['output']['response']
    : [];

if ($isvalidDep) {
    foreach ($arrDepList as $val) {
        if (!isset($val['codigo_departamento'], $val['departamento'])) {
            continue;
        }

        $cod  = htmlspecialchars((string)$val['codigo_departamento'], ENT_QUOTES, 'UTF-8');
        $name = htmlspecialchars((string)$val['departamento'], ENT_QUOTES, 'UTF-8');

        $optionDep .= "<option value=\"{$cod}\">{$cod} - {$name}</option>";
    }
}

// ===============================
// Información de Secretarias
// ===============================
$optionSec = '<option value="" selected>Seleccione</option>';

$arrSecResp = Secretarias::getAll(null);
$isvalidSec = isset($arrSecResp['output']['valid']) ? (bool)$arrSecResp['output']['valid'] : false;
$arrSecList = (isset($arrSecResp['output']['response']) && is_array($arrSecResp['output']['response']))
    ? $arrSecResp['output']['response']
    : [];

if ($isvalidSec) {
    foreach ($arrSecList as $val) {
        if (!isset($val['id'], $val['secretaria'])) {
            continue;
        }

        $id   = htmlspecialchars((string)$val['id'], ENT_QUOTES, 'UTF-8');
        $name = htmlspecialchars((string)$val['secretaria'], ENT_QUOTES, 'UTF-8');

        $optionSec .= "<option value=\"{$id}\">{$name}</option>";
    }
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!DOCTYPE html>
<html lang="en-US" dir="ltr" data-navigation-type="default" data-navbar-horizontal-shape="default">

<body>
  <main class="main" id="top">
    <?php include './admin/include/navbar.php'; ?>
    <?php include './admin/include/header.php'; ?>

    <div class="content">
      <div>
        <?php include 'admin/include/submenu_lideres.php'; ?>

        <div class="col-11 col-xl-11 mx-auto">
          <div class="card shadow-none border my-4" data-component-card="data-component-card">
            <div class="card-header p-4 border-bottom bg-body">
              <div class="row g-3 justify-content-between align-items-center">
                <div class="col-12 col-md">
                  <h4 class="text-body mb-0 d-flex align-items-center">
                    <i style="color:black !important;font-size: 1.9rem !important;"
                      class="uil uil-user me-2 fs-4 text-primary"></i>
                    Ingreso Líderes y Colaboradores
                  </h4>
                </div>
              </div>
            </div>

            <div class="card-body p-0">
              <div class="p-4 code-to-copy">
              <div class="d-flex justify-content-end mb-3">
                <button
                  type="button"
                  class="btn btn-outline-primary d-flex align-items-center"
                  data-bs-toggle="modal"
                  data-bs-target="#modalSubirLideres"
                >
                  <i class="bi bi-cloud-upload" style="font-size: x-large; margin-right:4px;"></i>
                  Subir Colaboradores
                </button>
              </div>


                <form class="row g-3 mb-6" id="formusuarios" role="form" autocomplete="off">
                  <input type="hidden" name="op" id="op" />
                  <input type="hidden" name="id" id="id" />

                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <input type="text" class="form-control" id="nombre" name="nombre"
                        placeholder="Ingrese nombre completo" value="">
                      <label for="nombre">Nombre Completo<span class="text-danger">*</span></label>
                    </div>
                  </div>

                 <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <select class="form-select" id="identificacion_tipo" name="identificacion_tipo">
                        <option value="CC">CC</option>
                        <option value="CE">CE</option>
                      </select>
                      <label for="identificacion_tipo">Tipo De Identificación<span class="text-danger">*</span></label>
                    </div>
                  </div>
                     <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <input type="text" class="form-control" id="identificacion_num" name="identificacion_num"
                        onKeyPress="return soloNumeros(event);"
                        placeholder="Ingrese identificación" value="">
                      <label for="identificacion_num">Numero Identificación<span class="text-danger">*</span></label>
                    </div>
                  </div>
                     <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <input type="text" class="form-control" id="profesion" name="profesion"
                        placeholder="Ingrese profesión" value="">
                      <label for="profesion">Profesión</label>
                    </div>
                  </div>


                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento">
                      <label for="fecha_nacimiento">Fecha Nacimiento</label>
                    </div>
                  </div>

                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <select class="form-select" id="tbl_secretarias_id" name="tbl_secretarias_id">
                        <?php echo $optionSec; ?>
                      </select>
                      <label for="tbl_secretarias_id">Referenciado<span class="text-danger">*</span></label>
                    </div>
                  </div>
                   
                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <input type="text" class="form-control" id="contratista" name="contratista"
                        placeholder="Nombre Contratista" value="">
                      <label for="contratista">Contratista<span class="text-danger">*</span></label>
                    </div>
                  </div>

                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <input type="email" class="form-control" id="email" name="email"
                        placeholder="Ingrese el correo electronico" value="">
                      <label for="email">Email</label>
                    </div>
                  </div>

                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <input type="text" class="form-control" id="telefono" name="telefono"
                        onKeyPress="return soloNumeros(event);"
                        placeholder="Ingrese celular">
                      <label for="telefono">Celular<span class="text-danger">*</span></label>
                    </div>
                  </div>

                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <select class="form-select" style="width:100%;"
                        onchange="DEPARTAMENTO.getMunicipios();"
                        id="tbl_departamento_id" name="tbl_departamento_id" required>
                        <?php echo $optionDep; ?>
                      </select>
                      <label for="tbl_departamento_id">Departamento<span class="text-danger">*</span></label>
                    </div>
                  </div>

                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <select class="form-select" style="width:100%;"
                        onchange="DEPARTAMENTO.getVeredasByMunicipioId();"
                        id="tbl_municipio_id" name="tbl_municipio_id" required>
                      </select>
                      <label for="tbl_municipio_id">Municipio<span class="text-danger">*</span></label>
                    </div>
                  </div>

                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <select class="form-select" id="senado" name="senado">
                        <option value="si">Si</option>
                        <option value="no">NO</option>
                      </select>
                      <label for="senado">Participa en Senado<span class="text-danger">*</span></label>
                    </div>
                  </div>

                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <select class="form-select" id="camara" name="camara">
                        <option value="si">Si</option>
                        <option value="no">NO</option>
                      </select>
                      <label for="camara">Participa en Camara<span class="text-danger">*</span></label>
                    </div>
                  </div>
              

               
        

           

                  <div class="col-sm-6 col-md-4 d-none" id="wrap-comuna">
                    <div class="form-floating">
                      <select class="form-select" id="tbl_comuna_id" name="tbl_comuna_id">
                        <option value="">Seleccione comuna</option>
                      </select>
                      <label for="tbl_comuna_id">Comuna</label>
                    </div>
                  </div>

                  <div class="col-sm-6 col-md-4 d-none" id="wrap-barrio">
                    <div class="form-floating">
                      <select class="form-select" id="tbl_barrio_id" name="tbl_barrio_id">
                        <option value="">Seleccione barrio</option>
                      </select>
                      <label for="tbl_barrio_id">Barrio</label>
                    </div>
                  </div>

              

           

                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <select class="form-select" id="habilitado" name="habilitado" required>
                        <option value="si">Si</option>
                        <option value="no">No</option>
                      </select>
                      <label for="habilitado">Habilitado<span class="text-danger">*</span></label>
                    </div>
                  </div>

                  <div class="col-sm-6 col-md-8">
                    <div class="form-floating">
                      <textarea placeholder="Ingrese observaciones" class="form-control" id="observaciones" name="observaciones"></textarea>
                      <label for="observaciones">Observaciones</label>
                    </div>
                  </div>

                  <?php if ($create && $edit): ?>
                    <div class="col-12">
                      <label class="form-label">Foto</label>
                      <div class="dropzone dropzone-multiple p-0 mb-5" id="my-awesome-dropzone"
                        data-dropzone="data-dropzone" style="min-height: 100px; padding: 10px;">
                        <iframe id="ifm" name="ifm" src="upload.php" width="100%" height="200" scrolling="no"
                          frameborder="0" style="border: none;"></iframe>
                      </div>
                    </div>
                  <?php endif; ?>

                  <div class="col-12">
                    <div class="row g-3 justify-content-end">
                      <div class="col-auto">
                        <button type="button" onclick="UTIL.clearForm('formusuarios');"
                          class="btn btn-phoenix-secondary px-5">Cancelar</button>
                      </div>

                      <?php if ($create && $edit): ?>
                        <div class="col-auto">
                          <button class="btn btn-primary px-5" type="button"
                            onclick="LIDERES.validateData();">Guardar</button>
                        </div>
                      <?php endif; ?>
                    </div>
                  </div>

                </form>

              </div>
            </div>

          </div>
        </div>
      </div>
<div class="modal fade" id="modalSubirLideres" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Carga masiva</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <div class="mb-4 text-center">
          <p class="mb-2">
            Descargar formato de ingreso de información
          </p>


         <a
            href="admin/formatos_excel/formato_ingreso_lideres.xlsx"
            class="btn btn-success btn-sm"
            download
          >
            Descargar formato
          </a>

        </div>

        <hr>

        <form id="formSubirExcel" enctype="multipart/form-data">
          <div class="mb-3">
            <label for="archivo_excel" class="form-label">
              Subir archivo Excel
            </label>
            <input
              type="file"
              class="form-control"
              id="archivo_excel"
              name="archivo_excel"
              accept=".xlsx,.xls"
            >
          </div>

          <div class="text-end">
            <button
              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal"
            >
              Cancelar
            </button>

            <button
              type="button"
              class="btn btn-primary"
              id="btnSubirExcel"
              disabled
            >
              Subir archivo
            </button>
          </div>
        </form>

      </div>

    </div>
  </div>
</div>
<div class="modal fade" id="modalResultadoImportacion" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Resultado de la importación</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <div id="resumenImportacion" class="mb-3"></div>

        <div id="erroresImportacion" class="d-none">
          <h6 class="mt-3">Registros omitidos</h6>
          <ul class="list-group" id="listaErrores"></ul>
        </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
          Aceptar
        </button>
      </div>

    </div>
  </div>
</div>

      <?php include './admin/include/footer.php'; ?>
    </div>
  </main>

  <!-- Required Js -->
  <script>
    setTimeout(function () {
      const dep = document.getElementById("tbl_departamento_id");
      if (dep) {
        dep.value = "68";
        if (typeof $ !== "undefined") {
          $("#tbl_departamento_id").trigger("change");
        } else {
          dep.dispatchEvent(new Event("change"));
        }
      }
    }, 300);

    setTimeout(function () {
      if (window.DEPARTAMENTO && typeof DEPARTAMENTO.getMunicipios === "function") {
        DEPARTAMENTO.getMunicipios();
      }
    }, 700);
  </script>
 <script>
(function () {
  const btn = document.getElementById('btnSubirExcel');
  const input = document.getElementById('archivo_excel');

  if (!btn || !input) return;

  input.addEventListener('change', function () {
    btn.disabled = !this.files.length;
  });

  btn.addEventListener('click', async function (e) {
    e.preventDefault(); // evita submit si está dentro de form
    e.stopPropagation();

    if (!input.files.length) {
      alert('Debe seleccionar un archivo');
      return;
    }

    const formData = new FormData();
    formData.append('op', 'importar_lideres_excel');
    formData.append('archivo_excel', input.files[0]);

    btn.disabled = true;
    const textoOriginal = btn.innerText;
    btn.innerText = 'Subiendo...';

    try {
      const response = await fetch('admin/ajax/rqst.php', {
        method: 'POST',
        body: formData
      });

      const text = await response.text();
      console.log('Respuesta cruda:', text);

      if (!response.ok) {
        throw new Error(`HTTP ${response.status} - ${text.slice(0, 200)}`);
      }

      let json;
      try {
        json = JSON.parse(text);
      } catch {
        throw new Error('El servidor NO devolvió JSON válido. Mira la consola (Respuesta cruda).');
      }

      if (!json.output || !json.output.valid) {
        throw new Error(json.output?.response?.content || 'Error al importar el archivo');
      }

      const { insertados, omitidos, errores } = json.output.response;

      document.getElementById('resumenImportacion').innerHTML = `
        <div class="alert alert-success">
          <strong>Importación finalizada</strong><br>
          Insertados: <b>${insertados}</b><br>
          Omitidos: <b>${omitidos}</b>
        </div>
      `;

      const lista = document.getElementById('listaErrores');
      lista.innerHTML = '';

      if (errores && errores.length) {
        errores.forEach(err => {
          const li = document.createElement('li');
          li.className = 'list-group-item';
          li.innerHTML = `
            <strong style="color:white">${err.nombre || 'Sin nombre'}</strong><br>
            <small style="color:white">Fila ${err.fila}</small><br>
            <span style="color:red">${err.motivo}</span>
          `;
          lista.appendChild(li);
        });
        document.getElementById('erroresImportacion').classList.remove('d-none');
      } else {
        document.getElementById('erroresImportacion').classList.add('d-none');
      }

      new bootstrap.Modal(document.getElementById('modalResultadoImportacion')).show();

      // if(response.ok) {
      //   input.value = '';
      //   btn.disabled = true;
      //   setTimeout(() => {
      //     window.location.reload();
      //   }, 2500);
      // }
    } catch (error) {
      console.error('Error real:', error);
      alert(error.message || 'Error de comunicación con el servidor');
    } finally {
      btn.disabled = false;
      btn.innerText = textoOriginal;
    }
  });
})();
</script>



  <?php include 'admin/include/gerenic_script.php'; ?>
  <script type="text/javascript" src="admin/js/departamento.js"></script>
  <script type="text/javascript" src="admin/js/lideres.js"></script>
  <script src="assets/js/vendor-all.min.js"></script>
  <script src="assets/js/plugins/bootstrap.min.js"></script>
  <script src="assets/js/pcoded.min.js"></script>
  <?php include 'admin/include/scriptsgober360.php'; ?>
  <script src="vendors/flatpickr/flatpickr.min.js"></script>

</body>
</html>
