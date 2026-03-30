<?php
include './admin/include/head.php';

require './admin/include/generic_classes.php';
include './admin/classes/Usuario.php';
include './admin/classes/Departamento.php';

// Permisos
$view = SessionData::getPermission(1);
$create = SessionData::getPermission(2);
$edit = SessionData::getPermission(3);
$permits = SessionData::getPermission(4);
if (!$view) {
    require 'permiso_denegado.php';
}
$userType = SessionData::getUserType();
$isAdmin = ($userType === Util::Administrador() || $userType === Util::SuperAdministrador() || $userType === Util::Alcalde());
if(!$isAdmin){
    require 'permiso_denegado.php';
}

//Información de Usuarios
$arr = Usuario::getAll(null);
$isvalid = $arr['output']['valid'];
$arr = $arr['output']['response'];
$modulo = 'Usuarios del sistema';



// Información de Departamentos
$arrDep = Departamento::getAll(null);
$isvalid = $arrDep['output']['valid'];
$arrDep = $arrDep['output']['response'];
$optionDep = Util::getDepartamentoPrincipal();
foreach ($arrDep as $val) {
    $optionDep .= "<option " . ($val["codigo_departamento"] == Util::getDepartamentoPrincipal() ? "selected" : "") . " value='" . $val['codigo_departamento'] . "'>" . $val['codigo_departamento'] . " - " . $val['departamento'] . "</option>";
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
        <div>
          <div class="col-11 col-xl-11 mx-auto">
            <div class="card shadow-none border my-4" data-component-card="data-component-card">
              <div class="card-header p-4 border-bottom bg-body">
                <div class="row g-3 justify-content-between align-items-center">
                  <div class="col-12 col-md">
                  <h4 class="text-body mb-0 d-flex align-items-center" >
                  <i style="color:black !important;font-size: 1.9rem !important;" class="uil uil-user me-2 fs-4 text-primary"></i> Formulario usuarios
                  </div>
                </div>
              </div>
              <div class="card-body p-0">
                <div class="p-4 code-to-copy">

                  <form class="row g-3 mb-6" id="formusuarios" role="form" autocomplete="false">
                    <input type="hidden" name="op" id="op" />
                    <input type="hidden" name="id" id="id" />

                    <div class="col-sm-6 col-md-8">
                      <div class="form-floating">
                        <input class="form-control" type="text" id="nombre" name="nombre" placeholder="Ingrese nombres" required />
                        <label for="nombre">Nombres Completos<span class="text-danger">*</span></label>
                      </div>
                    </div>

                     <div class="col-sm-6 col-md-4">
                      <div class="form-floating">
                         <select class="form-select" id="tipo" name="tipo">
                          <option value=""></option>
                          <option value="call">Callcenter</option>
                          <option value="inscripcion">Inscripción</option>
                          <option value="superadministrador">superadministrador</option>
                        </select>
                        <label for="tipo">Tipo</label>
                      </div>
                    </div>


                    
                    <div class="col-md-6">
                      <div class="form-floating">
                        <input type="email" class="form-control" id="nickname" name="nickname" placeholder="Usuario" required>
                        <label for="nickname">Correo<span class="text-danger">*</span></label>
                        <input type="hidden" id="nickname2" name="nickname2">
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-floating position-relative">
                        <input type="password" class="form-control" id="hashpass" name="hashpass" placeholder="Contraseña" required>
                        <label for="hashpass">Contraseña<span class="text-danger">*</span></label>
                        <button type="button" class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-3 border-0 bg-transparent" onclick="togglePassword('hashpass', this)">
                          <i class="fas fa-eye text-secondary"></i>
                        </button>
                      </div>
                    </div>


                    <div class="col-md-6">
                      <div class="form-floating position-relative">
                        <input type="password" autocomplete="new-password" class="form-control" id="hashpass1" name="hashpass1" placeholder="Repite la contraseña" required>
                        <label for="hashpass1">Repita la Contraseña<span class="text-danger">*</span></label>
                        <button type="button" class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-3 border-0 bg-transparent" onclick="togglePassword('hashpass1', this)">
                          <i class="fas fa-eye text-secondary"></i>
                        </button>
                      </div>
                    </div>

                    <div class="col-md-2">
                      <div class="form-floating">
                        <select class="form-select" id="habilitado" name="habilitado">
                          <option value="si">Sí</option>
                          <option value="no">No</option>
                        </select>
                        <label for="habilitado">Habilitado</label>
                      </div>
                    </div>

                    <?php if ($create && $edit): ?>
                    <div class="col-12">
                      <label class="form-label">Foto</label>
                      <div class="dropzone dropzone-multiple p-0 mb-5" id="my-awesome-dropzone" data-dropzone="data-dropzone" style="min-height: 100px; padding: 10px;">
                        <iframe id="ifm" name="ifm" src="upload.php" width="100%" height="200" scrolling="no" frameborder="0" style="border: none;"></iframe>
                      </div>
                    </div>
                    <?php endif; ?>

                    <div class="col-12">
                      <div class="row g-3 justify-content-end">
                        <div class="col-auto">
                          <button type="button" onclick="UTIL.clearForm('formusuarios');" class="btn btn-phoenix-secondary px-5">Cancelar</button>
                        </div>
                        <?php if ($create && $edit): ?>
                        <div class="col-auto">
                          <button class="btn btn-primary px-5" type="button" onclick="USUARIO.validateData();">Guardar</button>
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

<!-- TABLA DE USUARIOS -->
        <div class="p-4 code-to-copy">      
           <div class="table-responsive">
                          <table id="dynamictable" class="table table-striped table-sm fs-9 mb-0">
                            <thead>
                              <tr>
                                <th>Editar</th>
                                <th>Asignar Permisos</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Tipo</th>
                                <th>Secretaria o entidad</th>
                                <th>Usuario</th>
                                <th>Habilitado</th>
                                <th>Foto</th>
                              </tr>
                            </thead>
                            <tbody class="list">
                            <?php if ($isvalid && !empty($arr)): ?>
                              <?php foreach ($arr as $item): ?>
                              <?php
                              $img = !empty($item["img"]) ? "assets/img/admin/" . htmlspecialchars($item["img"]) : 'assets/images/logorelsinf.png';
                              ?>
                              <tr>
                                  <td>
                                  <button type="button" class="btn btn-sm btn-primary"
                                      title="Editar"
                                      onclick="USUARIO.editData(<?= htmlspecialchars($item['id']) ?>)">
                                      <i class="uil uil-edit"></i>
                                  </button>

                                  </td>
                                  <td>
                                  <button type="button" class="btn btn-sm btn-phoenix-warning"
                                      title="Asignar Permisos"
                                      data-bs-toggle="modal"
                                      data-bs-target="#myModalPermisos"
                                      onclick="PERMISOS.editpermission(<?= htmlspecialchars($item['id']) ?>);">
                                      <i style="color:blue" class="fas fa-sitemap"></i>
                                      </button>
                                  </td>
                                  <td><?= htmlspecialchars($item['nombre']) ?></td>
                                  <td><?= htmlspecialchars($item['apellido']) ?></td>
                                  <td><?= htmlspecialchars($item['tipo']) ?></td>
                                  <td><?= htmlspecialchars($item['secretaria'] ?? 'N/A') ?></td>
                                  <td><?= htmlspecialchars($item['nickname']) ?></td>
                                  <td><?= htmlspecialchars($item['habilitado']) ?></td>
                                  <td class="text-primary">
                                      <img width="60" height="60" src="<?= $img ?>" alt="Imagen">
                                  </td>
                              </tr>
                              <?php endforeach; ?>
                              <?php else: ?>
                              <tr>
                                  <td colspan="9" class="text-center">No se encontraron registros.
                                  </td>
                              </tr>
                              <?php endif; ?>
                            </tbody>
                          </table>
                        </div>
                    </div>
                    <!-- MODAL DE PERMISOS -->
                    <div class="modal fade" id="myModalPermisos" tabindex="-1" data-bs-backdrop="static" aria-labelledby="modalPermisosLabel" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                        <div class="modal-content">

                          <!-- Header -->
                          <div class="modal-header bg-primary justify-content-between">
                            <h5 class="modal-title text-white" id="modalPermisosLabel">Permisos de Usuario</h5>
                            <button class="btn p-1" type="button" data-bs-dismiss="modal" aria-label="Close" onclick="UTIL.clearForm('formpermission');">
                              <span class="fas fa-times fs-9 text-white"></span>
                            </button>
                          </div>

                          <!-- Body con scroll interno -->
                          <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                            <form id="formpermission" autocomplete="off">
                              <div class="table-responsive">
                                <table class="table table-sm table-striped mb-0">
                                  <thead class="bg-light">
                                    <tr>
                                      <th style="width: 50px;">
                                        <div class="form-check">
                                          <input class="form-check-input" type="checkbox" id="check_permisos" onchange="PERMISOS.checkAll();">
                                          <label class="form-check-label" for="check_permisos"></label>
                                        </div>
                                      </th>
                                      <th>Permisos</th>
                                    </tr>
                                  </thead>
                                  <tbody id="permission">

                                  </tbody>
                                </table>
                              </div>
                            </form>
                          </div>

                          <!-- Footer -->
                          <div class="modal-footer">
                            <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
                            <button class="btn btn-success" type="button" onclick="PERMISOS.savepermission();">Asignar</button>
                          </div>

                        </div>
                      </div>
                    </div>
                    <?php
        include './admin/include/footer.php';
        ?>
      </div>
    </main>
    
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
        paging: true, pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Todos"]],
        pagingType: "simple_numbers", searching: true, ordering: true, info: true,
        order: [[0, 'desc']], deferRender: true, autoWidth: false, responsive: false,
        dom: "<'row g-2 align-items-center'<'col-12 col-md-6'l><'col-12 col-md-6'f>><'row'<'col-12'tr>><'row g-2 align-items-center'<'col-12 col-md-5'i><'col-12 col-md-7'p>>",
        language: { search: "Buscar:", lengthMenu: "Mostrar _MENU_ registros",
          info: "Mostrando _START_ a _END_ de _TOTAL_ registros", infoEmpty: "Sin registros",
          infoFiltered: "(filtrado de _MAX_)", zeroRecords: "No se encontraron resultados",
          paginate: { first: "Primero", last: "&Uacute;ltimo", next: "&rarr;", previous: "&larr;" }, processing: "Procesando..." }
      });
    });
    </script>

    <script type="text/javascript" src="admin/js/departamento.js"></script>
    <script type="text/javascript" src="./admin/js/lib/data-md5.js"></script>
    <script type="text/javascript" src="admin/js/usuario.js"></script>
    <script type="text/javascript" src="admin/js/permisos.js"></script>
    <script>
        setTimeout(function() {
            DEPARTAMENTO.getMunicipios();
        }, 1000);
    </script>
  </body>

</html>