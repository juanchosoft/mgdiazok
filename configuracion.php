<?php
include './admin/include/head.php';
require './admin/include/generic_classes.php';
include './admin/classes/Configuracion.php';
include './admin/classes/Departamento.php';
include './admin/classes/Secretarias.php';
include './admin/classes/Pilar.php';

// Permisos
$view = SessionData::getPermission(80);
$create = SessionData::getPermission(81);
$edit = SessionData::getPermission(82);

if (!$view) {
    require 'permiso_denegado.php';
}
//Información de Configuracion
$arr = Configuracion::getAll(null);
$isvalid = $arr['output']['valid'];
$arr = $arr['output']['response'];
$modulo = 'Configuración Aplicación';

// Información de Departamentos
$departamentos = Departamento::getAll(null);
$isValidDep = $departamentos['output']['valid'] ?? false;
$departamentosResponse = $departamentos['output']['response'] ?? [];
$optionDep = '<option value="" disabled selected>Seleccione...</option>';
foreach ($departamentosResponse as $dep) {
    $optionDep .= "<option value='" . $dep['codigo_departamento'] . "'>" . $dep['codigo_departamento'] . " - " . $dep['departamento'] . "</option>";
}




?>

<body class="">

  <div class="loader-bg">
    <div class="loader-track">
      <div class="loader-fill"></div>
    </div>
  </div>

  <?php
    include './admin/include/navbar.php';
    ?>

  <?php
    include './admin/include/header.php';
    ?>

  <div class="content">
    <!--  <h2 class="mb-2 lh-sm">Formulario Configuración</h2> -->
    <!-- <p class="text-body-tertiary lead mb-2">Configura por puntaje o rango de puntaje</span></a> -->
    <div class="mt-4">
      <div class="row g-4">
        <div class="col-11 col-xl-11 mx-auto">
          <div class="mb-9">
            <div class="card shadow-none border my-4" data-component-card="data-component-card">
              <div class="card-header p-4 border-bottom bg-body">
                <div class="row g-3 justify-content-between align-items-center">
                  <div class="col-12 col-md">
                    <h4 class="text-body mb-0 d-flex align-items-center">
                      <i class="uil uil-slider-h me-2 fs-4 text-warning"></i> Configuración
                    </h4>
                  </div>
                </div>
              </div>
              <div class="card-body p-0">
                <div class="p-4 code-to-copy">

                  <form action="">

                    <input type="hidden" name="op" id="op" />
                    <input type="hidden" name="idConfig" id="idConfig" />
                    <input type="hidden" name="filtro" id="filtro" value="vereda" />
                    <input type="hidden" name="filtroVeredaById" id="filtroVeredaById" value="si" />

                    <div class="row g-3">
                      <!-- Tipo configuración colores -->
                      <div class="col-12 col-sm-6 col-md-4">
                        <div class="form-floating">
                          <input class="form-control" type="text" id="nombre_proyecto" name="nombre_proyecto"
                            placeholder="Ingrese nombre proyecto" required />
                          <label for="nombre">Nombres proyecto<span class="text-danger">*</span></label>
                        </div>
                      </div>

                      <!-- Departamento -->
                      <div class="col-12 col-sm-6 col-md-4">
                        <div class="form-floating">
                          <select class="form-select ocultar-select" id="departamentoId" name="departamentoId"
                            onchange="CONFIGURACION.getMunicipios();">
                            <?php echo $optionDep; ?>
                          </select>
                          <label for="departamentoId">Departamento principal <span class="text-danger">*</span></label>
                        </div>
                      </div>

                      <!-- Municipio -->
                      <div class="col-12 col-sm-6 col-md-4">
                        <div class="form-floating">
                          <select class="form-select" id="tbl_municipio_id" name="tbl_municipio_id"
                            onchange="CONFIGURACION.getVeredasByMunicipioId();">
                          </select>
                          <label for="tbl_municipio_id">Municipio principal<span class="text-danger">*</span></label>
                        </div>
                      </div>

                      <!-- Vereda -->
                      <div class="col-12 col-sm-6 col-md-4">
                        <div class="form-floating">
                          <select class="form-select" id="tbl_vereda_id" name="tbl_vereda_id">
                          </select>
                          <label for="tbl_vereda_id">Vereda principal<span class="text-danger">*</span></label>
                        </div>
                      </div>

                      <!-- Tipo configuración colores -->
                      <div class="col-12 col-sm-6 col-md-4">
                        <div class="form-floating">
                          <select class="form-select" id="tipo_configuracion_colores" name="tipo_configuracion_colores">
                            <option value="Rango">Rango de Puntaje</option>
                            <option value="Puntaje">Puntaje</option>
                          </select>
                          <label for="tipo_configuracion_colores">Tipo configuración colores <span
                              class="text-danger">*</span></label>
                        </div>
                      </div>

                      <!-- Secretaria principal -->
                      <div class="col-12 col-sm-6 col-md-4">
                        <div class="form-floating">
                          <select class="form-select" id="secretariaId" name="secretariaId">
                            <?php echo $optionSecretarias; ?>
                          </select>
                          <label for="tipo_configuracion_colores">Secretaria principal <span
                              class="text-danger">*</span></label>
                        </div>
                      </div>

                      <!-- Pilar principal -->
                      <div class="col-12 col-sm-6 col-md-4">
                        <div class="form-floating">
                          <select class="form-select" id="pilarId" name="pilarId">
                            <?php echo $optionPilar; ?>
                          </select>
                          <label for="tipo_configuracion_colores">Pilar principal <span
                              class="text-danger">*</span></label>
                        </div>
                      </div>

                      <!-- Comentarios -->
                      <div class="col-12">
                        <label class="form-label" for="comentarios">Comentarios</label>
                        <textarea class="form-control" id="comentarios" name="comentarios" placeholder="Comentario"
                          rows="3"></textarea>
                      </div>

                      <div class="col-sm-12">
                        <!-- Previsualización del logo -->
                        <div id="divLogoActual" class="col-12 col-md-6" style="display: block">
                          <label for="logoPreview" class="form-label">
                            <p class="text-center mb-2 fw-bold">Logo actual</p>
                          </label>

                          <div>
                            <img id="logoPreview" src="" alt="Logo" style="max-height: 100px;" class="img-thumbnail" />
                          </div>
                        </div>
                      </div>

                      <div class="col-sm-12">
                        <div class="d-flex flex-wrap gap-3 justify-content-center">
                          <div style="width: 240px;">
                            <p class="text-center mb-2 fw-bold">Logo Departamento</p>
                            <iframe id="ifm1" name="ifm1" src="upload.php" scrolling="no" frameborder="0"
                              style="width: 100%; height: 250px; overflow: visible;"></iframe>
                          </div>
                        </div>
                      </div>
                      <!-- Botón Guardar -->
                      <div class="col-12 text-end">
                        <?php if ($create && $edit) { ?>
                        <button type="button" onclick="CONFIGURACION.savedata();"
                          class="btn btn-primary mt-3 px-5">Guardar</button>
                        <?php } ?>
                      </div>
                    </div>

                  </form>

                </div>
              </div>

            </div>
          </div>
          <?php
        include './admin/include/footer.php';
        ?>
        </div>
        <?php include 'admin/include/gerenic_script.php'; ?>
        <!-- Required Js -->
        <script src="assets/js/vendor-all.min.js"></script>
        <script src="assets/js/plugins/bootstrap.min.js"></script>
        <script src="assets/js/pcoded.min.js"></script>
        <script type="text/javascript" src="admin/js/configuracion.js"></script>
        <script>
          setTimeout(() => {
            CONFIGURACION.editdata();
          }, 1500); // Aumenta si lo ves necesario
        </script>
        <?php include 'admin/include/scriptsgober360.php'; ?>
</body>

</html>