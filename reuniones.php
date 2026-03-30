<?php
include './admin/include/head.php';
require './admin/include/generic_classes.php';

//Permisos
$view = SessionData::getPermission(29);
$create = SessionData::getPermission(30);
$edit = SessionData::getPermission(131);

//Validación
if (!$view) {
    require 'permiso_denegado.php';
}

include './admin/classes/Departamento.php';

include './admin/classes/Candidatos.php';



$modulo = 'Registro Visitas';

// Información de Actores
$arrCandidatos = Candidatos::getAll(null);
$isvalid = $arrCandidatos['output']['valid'];
$arrCandidatos = $arrCandidatos['output']['response'];
$optionCandidatos = '<option value="seleccione">Seleccione...</option>';
foreach ($arrCandidatos as $val) {
    $optionCandidatos .= "<option value='" . $val['id'] . "'>" . $val['nombre'] . "</option>";
}
// Información de Departamentos
$arrDep = Departamento::getAll(null);
$isvalid = $arrDep['output']['valid'];
$arrDep = $arrDep['output']['response'];
$optionDep = Util::getDepartamentoPrincipal();
foreach ($arrDep as $val) {
  //if($val['codigo_departamento'] == Util::getDepartamentoPrincipal()){
    $optionDep .= "<option " . ($val["codigo_departamento"] == Util::getDepartamentoPrincipal() ? "selected" : "") . " value='" . $val['codigo_departamento'] . "'>" . $val['codigo_departamento'] . " - " . $val['departamento'] . "</option>";
  //}
}
?>

<!DOCTYPE html>
<html lang="en-US" dir="ltr" data-navigation-type="default" data-navbar-horizontal-shape="default">

<body>
  <main class="main" id="top">
    <?php
    include './admin/include/navbar.php';
    ?>
    <?php
    include './admin/include/header.php';
    ?>
    <div class="content">
       <?php include 'admin/include/submenu_reuniones.php'; ?>
      <div>
        <div class="col-11 col-xl-11 mx-auto">
          <div class="card shadow-none border my-4" data-component-card="data-component-card">
            <div class="card-header p-4 border-bottom bg-body">
              <div class="row g-3 justify-content-between align-items-center">
                <div class="col-12 col-md">
                  <h4 class="text-body mb-0 d-flex align-items-center">
                    <i style="color:black !important;font-size: 1.9rem !important;"
                      class="uil uil-user me-2 fs-4 text-primary"></i> Ingreso Reuniones
                </div>
              </div>
            </div>
            <div class="card-body p-0">
              <div class="p-4 code-to-copy">

                <form class="row g-3 mb-6" id="formusuarios" role="form" autocomplete="false">
                  <input type="hidden" name="op" id="op" />
                  <input type="hidden" name="id" id="id" />

                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <input class="form-control datetimepicker flatpickr-input" name="date" id="date" type="date"
                        placeholder="dd/mm/yyyy"
                        data-options="{&quot;disableMobile&quot;:true,&quot;dateFormat&quot;:&quot;d/m/Y&quot;}"
                        readonly="readonly">
                      <label for="validationCustom01">Fecha<span class="text-danger">*</span></label>
                    </div>
                  </div>

                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <select class="form-select" id="tbl_candidato_id" name="tbl_candidato_id">
                        <?php echo $optionCandidatos; ?>
                      </select>
                      <label for="validationCustom01">Con Candidato:</label>
                    </div>
                  </div>

                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <select class="form-select" id="tipo" name="tipo">
                        <option value="Visita">Visita</option>
                        <option value="Compromiso">Compromiso</option>
                      </select>
                      <label for="validationCustom01">Tipo De Registro</label>
                    </div>
                  </div>

                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <select class="form-select" style="width: 100%;" style="display: none;"
                        onchange="DEPARTAMENTO.getMunicipios();" id="tbl_departamento_id" name="tbl_departamento_id">
                        <?php echo $optionDep; ?>
                      </select>
                      <label for="validationCustom01">Departamento<span class="text-danger">*</span></label>
                    </div>
                  </div>

                  <!-- FIN DE SELECT PROVINCIAS -->
                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <select class="form-select" style="width: 100%;"
                        onchange="DEPARTAMENTO.getVeredasByMunicipioId();" id="tbl_municipio_id"
                        name="tbl_municipio_id">
                      </select>
                      <label for="validationCustom01">Municipio<span class="text-danger">*</span></label>
                    </div>
                  </div>

                  <div class="col-sm-6 col-md-4">
                    <div class="form-floating">
                      <input required="" class="form-control" id="cantidad" name="cantidad" onKeyPress="return soloNumeros(event);"
                        placeholder="Ingrese la cantidad de personas reunidas" value="">
                      <label for="validationCustom01">Cantidad de Personas Reunidas<span class="text-danger">*</span></label>
                    </div>
                  </div>

                  <div class="col-sm-6 col-md-12">
                    <div class="form-floating">
                      <input autocomplete="false" type="text" placeholder="Ingrese el motivo de la reunión"
                        class="form-control" id="temas" name="temas">
                      <label for="validationCustom01">Temas Tratados<span class="text-danger">*</span></label>
                    </div>
                  </div>
                  <div class="col-sm-6 col-md-12">
                    <div class="form-floating">
                      <textarea required="" placeholder="Ingrese el compromiso de la reunion" type="text"
                        class="form-control" id="observaciones" name="observaciones"></textarea>
                      <label for="apellido">Observaciones</label>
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
                          onclick="REUNIONES.validateData();">Guardar</button>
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

      <?php
        include './admin/include/footer.php';
        ?>
    </div>
  </main>

  <!-- Required Js -->
  <script>
    setTimeout(function() {
      $("#tbl_departamento_id").val('68')
    }, 500);
    setTimeout(function() {
      DEPARTAMENTO.getMunicipios();
    }, 1000);
  </script>
  <?php include 'admin/include/gerenic_script.php'; ?>
  <script type="text/javascript" src="admin/js/departamento.js"></script>
  <script type="text/javascript" src="admin/js/reuniones.js"></script>
  <script src="assets/js/vendor-all.min.js"></script>
  <script src="assets/js/plugins/bootstrap.min.js"></script>
  <script src="assets/js/pcoded.min.js"></script>
  <?php include 'admin/include/scriptsgober360.php'; ?>
  <script src="vendors/flatpickr/flatpickr.min.js"></script>

</body>

</html>