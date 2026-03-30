<?php
include './admin/include/head.php';
require './admin/include/generic_classes.php';

// Permisos
$view   = SessionData::getPermission(76);
$create = SessionData::getPermission(77);
$edit   = SessionData::getPermission(79);

if (!$view) {
  require 'permiso_denegado.php';
  exit;
}

$modulo = 'Registro Visitas';
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<body>

<div class="loader-bg">
  <div class="loader-track"><div class="loader-fill"></div></div>
</div>

<?php include './admin/include/navbar.php'; ?>
<?php include './admin/include/header.php'; ?>

<div class="content">

  <div class="card shadow-sm">
    <div class="card-header d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center">
      <h5 class="mb-0">Inscritos</h5>

      <div class="d-flex align-items-center gap-2" style="max-width:420px; width:100%;">
        <div class="input-group input-group-sm">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input id="customSearch" class="form-control" placeholder="Buscar: nombre / cédula / teléfono / email / municipio">
        </div>
        <button id="btnRefresh" class="btn btn-sm btn-outline-secondary" type="button" title="Recargar">
          <i class="bi bi-arrow-clockwise"></i>
        </button>
      </div>
    </div>

    <div class="card-body">
      <div class="table-responsive">
        <table id="tablaInscritos" class="table table-striped table-bordered w-100 align-middle">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Cédula</th>
              <th>Teléfono</th>
              <th>Email</th>
              <th>Municipio</th>
              <th>Observación</th>
              <th>Estado</th>
              <th>Validado por</th>
              <th style="width:90px;">Acción</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>

      <small class="text-body-secondary d-block mt-2">
        * La tabla carga por páginas (server-side) para máximo rendimiento.
      </small>
    </div>
  </div>

  <!-- Modal confirmar -->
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
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary btn-sm" id="btnConfirmarValidacion">Confirmar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal loading -->
  <div class="modal fade" id="modalLoading" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content text-center p-4">
        <div class="spinner-border text-primary mb-3" role="status"></div>
        <div>Procesando…</div>
      </div>
    </div>
  </div>

  <!-- Modal resultado -->
  <div class="modal fade" id="modalResultadoValidacion" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content text-center p-4">
        <div id="textoResultadoValidacion" class="fw-semibold"></div>
        <button type="button" class="btn btn-primary btn-sm mt-3" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>

  <?php include './admin/include/footer.php'; ?>
</div>

<?php include 'admin/include/gerenic_script.php'; ?>
<?php include 'admin/include/scriptsgober360.php'; ?>

<!-- DataTables (usa tu include, pero ojo: el generic_dataTables.php que ajustamos era para #dynamictable.
     Esta página usa #tablaInscritos, así que inicializamos aquí con serverSide. -->
<script type="text/javascript" src="admin/js/datatables/jquery.dataTables.min.js"></script>
<link href="admin/js/datatables/jquery.dataTables.min.css" rel="stylesheet" />

<script>
  (function () {
    if (!window.jQuery || !$.fn.DataTable) return;

    const $table = $('#tablaInscritos');
    const $search = $('#customSearch');

    // Debounce para no disparar búsquedas cada tecla
    function debounce(fn, wait) {
      let t;
      return function (...args) {
        clearTimeout(t);
        t = setTimeout(() => fn.apply(this, args), wait);
      }
    }

    // DataTable server-side
    const dt = $table.DataTable({
      serverSide: true,
      processing: true,
      deferRender: true,     // clave: no renderiza DOM innecesario
      pageLength: 25,
      lengthMenu: [10, 25, 50, 100],
      order: [[0, 'desc']],  // últimos primero por ID
      searching: true,
      searchDelay: 350,      // reduce carga
      autoWidth: false,
      responsive: true,

      ajax: {
        url: 'ajax/inscritos_list.php',
        type: 'POST',
        data: function (d) {
          // aquí puedes mandar filtros extra si los agregas luego
          return d;
        }
      },

      columns: [
        { data: 'id' },
        { data: 'nombre' },
        { data: 'cedula' },
        { data: 'telefono' },
        { data: 'email' },
        { data: 'municipio' },
        { data: 'observacion' },
        { data: 'estado' },
        { data: 'validado_por' },
        { data: 'accion', orderable: false, searchable: false }
      ],

      language: {
        processing: "Cargando…",
        search: "Buscar:",
        lengthMenu: "Mostrar _MENU_",
        info: "Mostrando _START_ a _END_ de _TOTAL_",
        infoEmpty: "Mostrando 0 a 0 de 0",
        zeroRecords: "No se encontraron registros",
        paginate: {
          previous: '<i class="bi bi-chevron-left"></i>',
          next: '<i class="bi bi-chevron-right"></i>'
        }
      }
    });

    // Search custom (usa el search de DT pero con debounce)
    $search.on('input', debounce(function () {
      dt.search(this.value).draw();
    }, 350));

    $('#btnRefresh').on('click', function(){
      dt.ajax.reload(null, false);
    });

    // Ejemplo de acción en botón por fila (delegado)
    $table.on('click', '.btn-validar', function(){
      const id = $(this).data('id');
      const estado = $(this).data('estado');

      $('#textoConfirmacion').text(`¿Deseas cambiar el estado del inscrito #${id} a "${estado}"?`);
      const modal = new bootstrap.Modal(document.getElementById('modalConfirmarValidacion'));
      modal.show();

      $('#btnConfirmarValidacion').off('click').on('click', async function(){
        modal.hide();
        const loading = new bootstrap.Modal(document.getElementById('modalLoading'));
        loading.show();

        try{
          const res = await fetch('ajax/inscritos_validar.php', {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify({ id, estado })
          });
          const json = await res.json();

          loading.hide();

          const modalRes = new bootstrap.Modal(document.getElementById('modalResultadoValidacion'));
          document.getElementById('textoResultadoValidacion').textContent = json.ok ? 'Actualizado correctamente' : (json.msg || 'No se pudo actualizar');
          modalRes.show();

          if(json.ok) dt.ajax.reload(null, false);

        } catch(e){
          loading.hide();
          const modalRes = new bootstrap.Modal(document.getElementById('modalResultadoValidacion'));
          document.getElementById('textoResultadoValidacion').textContent = 'Error de red o servidor';
          modalRes.show();
        }
      });
    });

  })();
</script>

</body>
</html>
