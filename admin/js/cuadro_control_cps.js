$(function () {

  let validarId = null;
  let validarAccion = null;
  let eliminarId = null;

  // ==========================
  // DATATABLES (más rápido)
  // ==========================
   // ==========================
  // DATATABLES: FORZAR PAGINACIÓN SI O SI
  // ==========================
  const $dt = $('#dynamictable');

  function initDT() {
    if (!$.fn || !$.fn.DataTable) {
      return null;
    }

    // Si ya está inicializada, reutilizarla (NO destruir)
    if ($.fn.DataTable.isDataTable($dt)) {
      return $dt.DataTable();
    }

    return null;
  }

  // IMPORTANTÍSIMO:
  // Inicializa en window.load para ganarle a cualquier init previo del template
  let table = null;
  $(window).on('load', function () {
    table = initDT();
  });

  // ==========================
  // FILTRO TIPO PERSONA
  // ==========================
  // Nota: tu tabla actual NO tiene una columna "Tipo Persona".
  // Mantengo la lógica column(4) como pediste, pero agrego fallback
  // para no dejar el filtro inservible.
  $('#filtroTipoPersona').on('change', function () {
    const valor = $(this).val();

    // 1) Intenta tu lógica original (col 4)
    const idxOriginal = 4;
    const cols = table.columns().count();

    if (idxOriginal < cols) {
      table
        .column(idxOriginal)
        .search(valor ? '^' + valor + '$' : '', true, false)
        .draw();
      return;
    }

    // 2) Fallback: busca por texto en nombre (col 2)
    const idxNombre = 2;
    table
      .column(idxNombre)
      .search(valor ? valor : '', true, false)
      .draw();
  });

  // ==========================
  // VALIDAR (aprobado / rechazado)
  // ==========================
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

    const $btn = $(this);
    $btn.prop('disabled', true);

    $.ajax({
      url: 'admin/ajax/rqst.php',
      type: 'POST',
      dataType: 'json',
      data: {
        op: 'pms_cpsvalidate',
        id: validarId,
        estado: validarAccion
      },
      success: function (resp) {
        if (resp.output && resp.output.valid) {
          location.reload();
        } else {
          alert(resp.output?.message || 'No se pudo validar');
        }
      },
      error: function () {
        alert('Error al validar');
      },
      complete: function () {
        $btn.prop('disabled', false);
      }
    });

    $('#modalConfirmarValidacion').modal('hide');
  });

  // ==========================
  // ELIMINAR
  // ==========================
  // ==========================
// ELIMINAR (SIN RECARGAR)
// ==========================
$(document).on('click', '.btn-eliminar', function (e) {
  e.preventDefault();

  eliminarId = $(this).data('id');
  if (!eliminarId) return;

  const $btn = $(this);
  const nombre = $btn.data('nombre') || '';

  // ✅ Swal de confirmación
  Swal.fire({
    title: '¿Está seguro de eliminar?',
    text: nombre ? `Se eliminará: ${nombre}` : 'Esta acción no se puede deshacer.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar',
    reverseButtons: true,
    allowOutsideClick: false
  }).then((result) => {
    if (!result.isConfirmed) return;

    $btn.prop('disabled', true);

    $.ajax({
      url: 'admin/ajax/rqst.php',
      type: 'POST',
      dataType: 'json',
      data: {
        op: 'pms_liderdelete',
        id: eliminarId
      },
      success: function (resp) {
        if (resp.output && resp.output.valid) {

          // ✅ Quitar fila sin recargar
          // Si tienes DataTable inicializada en "table"
          if (table && $.fn.DataTable.isDataTable('#dynamictable')) {
            const dt = $('#dynamictable').DataTable();
            dt.row($btn.closest('tr')).remove().draw(false);
          } else {
            // Fallback si por algo no hay DT: quita el <tr>
            $btn.closest('tr').remove();
          }

          Swal.fire({
            title: 'Eliminado',
            text: 'El registro fue eliminado correctamente.',
            icon: 'success',
            timer: 1800,
            showConfirmButton: false
          });

        } else {
          Swal.fire({
            title: 'No se pudo eliminar',
            text: resp.output?.message || 'Intenta nuevamente.',
            icon: 'error'
          });
        }
      },
      error: function () {
        Swal.fire({
          title: 'Error',
          text: 'Error al eliminar. Verifica conexión o intenta de nuevo.',
          icon: 'error'
        });
      },
      complete: function () {
        $btn.prop('disabled', false);
        eliminarId = null;
      }
    });
  });
});

  // ==========================
  // EDITAR
  // ==========================
  $(document).on('click', '.btn-editar', function () {
    const id = $(this).data('id');
    if (!id) return;

    $.ajax({
      url: 'admin/ajax/rqst.php',
      type: 'POST',
      dataType: 'json',
      data: {
        op: 'pms_cpsget',
        id: id
      },
      success: function (resp) {
        if (resp.output && resp.output.valid && resp.output.response.length > 0) {
          const lider = resp.output.response[0];

          $('#edit_id').val(lider.id);
          $('#edit_nombre').val(lider.nombre);
          $('#edit_identificacion_tipo').val(lider.identificacion_tipo);
          $('#edit_identificacion_num').val(lider.identificacion_num);
          $('#edit_profesion').val(lider.profesion);
          $('#edit_fecha_nacimiento').val(lider.fecha_nacimiento);
          $('#edit_telefono').val(lider.telefono);
          $('#edit_email').val(lider.email);
          $('#edit_contratista').val(lider.contratista);
          $('#edit_habilitado').val(lider.habilitado);
          $('#edit_senado').val(lider.senado || 'no');
          $('#edit_camara').val(lider.camara || 'no');
          $('#edit_observaciones').val(lider.observaciones);
          $('#edit_tbl_secretarias_id').val(lider.tbl_secretarias_id);
          $('#edit_tbl_departamento_id').val(lider.tbl_departamento_id);

          if (lider.tbl_departamento_id) {
            $.ajax({
              url: 'admin/ajax/rqst.php',
              type: 'POST',
              dataType: 'json',
              data: {
                op: 'pms_municipioget',
                tbl_departamento_id: lider.tbl_departamento_id
              },
              success: function (resp2) {
                if (resp2.output && resp2.output.valid) {
                  let html = '<option value="">Seleccione</option>';
                  resp2.output.response.forEach(function (m) {
                    html += `<option value="${m.codigo_muncipio}">${m.municipio}</option>`;
                  });
                  $('#edit_tbl_municipio_id').html(html);
                  $('#edit_tbl_municipio_id').val(lider.tbl_municipio_id);
                }
              }
            });
          }

          $('#modalEditarLider').modal('show');

        } else {
          alert('No se pudo cargar la información');
        }
      },
      error: function () {
        alert('Error al cargar datos');
      }
    });
  });

  // Municipios en edición
  $('#edit_tbl_departamento_id').on('change', function () {
    const depId = $(this).val();

    if (depId) {
      $.ajax({
        url: 'admin/ajax/rqst.php',
        type: 'POST',
        dataType: 'json',
        data: {
          op: 'pms_municipioget',
          tbl_departamento_id: depId
        },
        success: function (resp) {
          if (resp.output && resp.output.valid) {
            let html = '<option value="">Seleccione</option>';
            resp.output.response.forEach(function (m) {
              html += `<option value="${m.codigo_muncipio}">${m.municipio}</option>`;
            });
            $('#edit_tbl_municipio_id').html(html);
          }
        }
      });
    } else {
      $('#edit_tbl_municipio_id').html('<option value="">Seleccione</option>');
    }
  });

  // Guardar edición
  $('#btnGuardarEdicion').on('click', function () {
    const $btn = $(this);
    $btn.prop('disabled', true);

    const formData = {
      op: 'pms_lidersave',
      id: $('#edit_id').val(),
      nombre: $('#edit_nombre').val(),
      identificacion_tipo: $('#edit_identificacion_tipo').val(),
      identificacion_num: $('#edit_identificacion_num').val(),
      profesion: $('#edit_profesion').val(),
      fecha_nacimiento: $('#edit_fecha_nacimiento').val(),
      telefono: $('#edit_telefono').val(),
      email: $('#edit_email').val(),
      contratista: $('#edit_contratista').val(),
      habilitado: $('#edit_habilitado').val(),
      senado: $('#edit_senado').val(),
      camara: $('#edit_camara').val(),
      observaciones: $('#edit_observaciones').val(),
      tbl_secretarias_id: $('#edit_tbl_secretarias_id').val(),
      tbl_departamento_id: $('#edit_tbl_departamento_id').val(),
      tbl_municipio_id: $('#edit_tbl_municipio_id').val(),
      tbl_comuna_id: 0,
      tbl_barrio_id: 0,
      tipo: 'Líder',
      tipo_persona: 'Civil'
    };

    $.ajax({
      url: 'admin/ajax/rqst.php',
      type: 'POST',
      dataType: 'json',
      data: formData,
      success: function (resp) {
        if (resp.output && resp.output.valid) {
          $('#modalEditarLider').modal('hide');
          location.reload();
        } else {
          alert(resp.output?.message || 'No se pudo guardar');
        }
      },
      error: function () {
        alert('Error al guardar');
      },
      complete: function () {
        $btn.prop('disabled', false);
      }
    });
  });

});
