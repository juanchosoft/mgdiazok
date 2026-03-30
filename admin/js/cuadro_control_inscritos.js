let tablaInscritos = null;

$.fn.dataTable.pipeline = function (opts) {
  const conf = $.extend(
    { pages: 2, url: '', data: null, method: 'POST' },
    opts
  );

  let cacheLower = -1;
  let cacheUpper = null;
  let cacheLastRequest = null;
  let cacheLastJson = null;

  return function (request, drawCallback, settings) {
    let ajax = false;
    const requestStart = request.start;
    const requestLength = request.length;
    const requestEnd = requestStart + requestLength;

    if (
      settings.clearCache ||
      cacheLower < 0 ||
      requestStart < cacheLower ||
      requestEnd > cacheUpper ||
      JSON.stringify(request.search) !== JSON.stringify(cacheLastRequest?.search) ||
      request.estado !== cacheLastRequest?.estado
    ) {
      ajax = true;
      settings.clearCache = false;
    }

    cacheLastRequest = $.extend(true, {}, request);

    if (ajax) {
      cacheLower = requestStart;
      cacheUpper = requestStart + requestLength * conf.pages;

      request.start = requestStart;
      request.length = requestLength * conf.pages;

      if ($.isFunction(conf.data)) {
        const d = conf.data(request);
        if (d) $.extend(request, d);
      }

      $('#modalLoading').modal('show');

      return $.ajax({
        type: conf.method,
        url: conf.url,
        data: request,
        dataType: 'json',
        success: function (json) {
          cacheLastJson = $.extend(true, {}, json);

          if (cacheLower !== requestStart) {
            json.data.splice(0, requestStart - cacheLower);
          }
          json.data.splice(requestLength, json.data.length);

          $('#modalLoading').modal('hide');
          drawCallback(json);
        },
        error: function () {
          $('#modalLoading').modal('hide');
        }
      });
    }

    const json = $.extend(true, {}, cacheLastJson);
    json.draw = request.draw;
    json.data.splice(0, requestStart - cacheLower);
    json.data.splice(requestLength, json.data.length);
    drawCallback(json);
  };
};

$.fn.dataTable.Api.register('clearPipeline()', function () {
  return this.iterator('table', function (settings) {
    settings.clearCache = true;
  });
});

$(function () {
  let validarId = null;
  let validarAccion = null;
  let filtroEstado = '';

  tablaInscritos = $('#tablaInscritos').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    pageLength: 25,
    lengthMenu: [25],
    deferRender: true,
    searching: false,
    ordering: false,
    dom: 'lrtip',

    ajax: $.fn.dataTable.pipeline({
      url: 'admin/ajax/rqst.php',
      pages: 2,
      data: function (d) {
        d.op = 'getInscritosServerSide';
        d.estado = filtroEstado;
      }
    }),

    columns: [
      { data: 'id' },
      { data: 'nombre' },
      { data: 'cedula' },
      { data: 'telefono' },
      { data: 'email' },
      { data: 'municipio' },
      { data: 'comentario' },
      {
        data: 'validacion_estado',
        render: function (data, type, row) {
          if (data === 'pendiente') {
            return `
              <div class="d-inline-flex">
                <button class="btn btn-success btn-sm btn-validar" data-id="${row.id}" data-accion="aprobado">
                  <i class="bi bi-check-circle"></i>
                </button>
                <button class="btn btn-danger btn-sm btn-validar ms-2" data-id="${row.id}" data-accion="rechazado">
                  <i class="bi bi-x-circle"></i>
                </button>
              </div>
            `;
          }
          if (data === 'aprobado') return '<span class="badge bg-success">Aprobado</span>';
          return '<span class="badge bg-danger">Rechazado</span>';
        }
      },
      { data: 'validado_nombre' }
    ],

    language: {
      emptyTable: 'No hay registros para el filtro seleccionado',
      url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
    }
  });

  $('#filtroEstado').on('change', function () {
    filtroEstado = $(this).val();
    tablaInscritos.clearPipeline();
    tablaInscritos.ajax.reload();
  });

  $(document).on('click', '.btn-validar', function () {
    validarId = $(this).data('id');
    validarAccion = $(this).data('accion');

    const texto =
      validarAccion === 'aprobado'
        ? '¿Estás seguro de aprobar este registro?'
        : '¿Estás seguro de rechazar este registro?';

    $('#textoConfirmacion').text(texto);
    $('#modalConfirmarValidacion').modal('show');
  });

 $('#btnConfirmarValidacion').on('click', function () {
  if (!validarId || !validarAccion) return;

  $.ajax({
    url: 'admin/ajax/rqst.php',
    type: 'POST',
    dataType: 'json',
    data: {
      op: 'pms_inscritovalidate',
      id: validarId,
      estado: validarAccion
    },
    success: function (resp) {
  if (resp.output && resp.output.valid) {

    const mensaje =
      validarAccion === 'aprobado'
        ? 'Registro aprobado con éxito'
        : 'Registro rechazado con éxito';

    $('#textoResultadoValidacion').text(mensaje);
    $('#modalResultadoValidacion').modal('show');

    const paginaActual = tablaInscritos.page();

    tablaInscritos.ajax.reload(function () {
      tablaInscritos.page(paginaActual).draw(false);
    }, false);

  } else {
    alert(resp.output?.message || 'No se pudo validar');
  }
}
,
    error: function () {
      alert('Error al validar');
    }
  });

  $('#modalConfirmarValidacion').modal('hide');
});

});
