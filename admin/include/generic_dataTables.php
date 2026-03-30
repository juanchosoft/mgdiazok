<!-- DataTables (core) -->
<link href="admin/js/datatables/jquery.dataTables.min.css" rel="stylesheet" />
<script type="text/javascript" src="admin/js/datatables/jquery.dataTables.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  /* Asegura que la paginación y controles se vean (algunas plantillas los esconden) */
  div.dataTables_wrapper .dataTables_length,
  div.dataTables_wrapper .dataTables_filter,
  div.dataTables_wrapper .dataTables_info,
  div.dataTables_wrapper .dataTables_paginate{
    display:block !important;
    visibility:visible !important;
    opacity:1 !important;
  }
  div.dataTables_wrapper .dataTables_paginate{
    float:none !important;
    text-align:right !important;
    padding-top:.5rem !important;
  }
</style>

<script>
(function () {
  if (!window.jQuery) return;

  $(function () {
    const tableId = '#dynamictable';
    const $t = $(tableId);

    // Si no existe tabla en la vista, salir
    if (!$t.length) return;

    // Si DataTables no está cargado, salir
    if (!$.fn || !$.fn.DataTable) return;

    // ✅ Si ya la inicializó tu JS propio, NO tocar
    if ($.fn.DataTable.isDataTable($t)) {
      try {
        $t.DataTable().order([0, 'desc']).draw(false);
      } catch (e) {}
      return;
    }

    // ✅ Inicialización “global segura”, pero con PAGINACIÓN garantizada
    $t.DataTable({
      paging: true,
      pageLength: 25,
      lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Todos"]],
      pagingType: "simple_numbers",

      searching: true,
      ordering: true,
      info: true,
      order: [[0, 'desc']],

      // rendimiento
      deferRender: true,
      processing: true,
      autoWidth: false,
      searchDelay: 350,

      // ⚠️ OJO: responsive en tablas grandes puede volverla lenta.
      // Dejalo en false por performance general.
      responsive: false,

      // DOM con paginador visible
      dom:
        "<'row g-2 align-items-center'<'col-12 col-md-6'l><'col-12 col-md-6'f>>" +
        "<'row'<'col-12'tr>>" +
        "<'row g-2 align-items-center'<'col-12 col-md-5'i><'col-12 col-md-7'p>>",

      columnDefs: [{
        targets: '_all',
        className: 'mdc-data-table__cell'
      }],

      language: {
        paginate: {
          previous: '<i class="fas fa-chevron-left"></i>',
          next: '<i class="fas fa-chevron-right"></i>'
        },
        search: "Buscar:",
        zeroRecords: "No se encontraron registros",
        info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
        infoEmpty: "Mostrando 0 a 0 de 0 registros",
        infoFiltered: "(filtrado de _MAX_ registros)",
        lengthMenu: "Mostrar _MENU_ registros",
        processing: "Procesando..."
      }
    });

    // Fuerza a que se pinten controles aunque haya CSS agresivo
    setTimeout(() => {
      $('.dataTables_paginate, .dataTables_info, .dataTables_length, .dataTables_filter')
        .css({ display:'block', visibility:'visible', opacity:1 });
    }, 50);
  });
})();
</script>
