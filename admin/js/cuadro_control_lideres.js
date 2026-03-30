$(function () {

  let validarId = null;
  let validarAccion = null;
  let eliminarId = null;

  // =========================================================
  // ✅ BLINDAJE: evita el popup de "Invalid JSON response"
  // - NO rompe nada, solo evita el warning visual
  // - y además loguea el mensaje para saber qué endpoint falla
  // =========================================================
  if ($.fn && $.fn.dataTable) {
    $.fn.dataTable.ext.errMode = 'none';
  }

  const $dt = $('#dynamictable');

  // Si DataTables lanza error, lo capturamos y mostramos datos útiles
  $dt.on('error.dt', function (e, settings, techNote, message) {
    console.warn('⚠️ DataTables error:', message);

    // Si hay ajax configurado en algún lado, aquí lo verás
    try {
      console.warn('📌 settings.ajax =', settings && settings.ajax ? settings.ajax : '(sin ajax)');
      console.warn('📌 techNote =', techNote);
    } catch (err) {}
  });

  // Si DataTables llega a disparar XHR, loguea la URL y respuesta
  $dt.on('xhr.dt', function (e, settings, json, xhr) {
    try {
      console.warn('⚠️ DataTables hizo XHR. URL:', settings.ajax);
      console.warn('📌 status:', xhr && xhr.status);
      console.warn('📌 response (primeros 200 chars):', (xhr && xhr.responseText ? xhr.responseText.substring(0, 200) : ''));
    } catch (err) {}
  });

  // ==========================
  // DATATABLES (CLIENT-SIDE)
  // ==========================
  function initDT() {
    if (!$.fn || !$.fn.DataTable) {
      console.error('DataTables NO está cargado.');
      return null;
    }

    // Si ya está inicializada, reutilizarla (NO destruir)
    if ($.fn.DataTable.isDataTable($dt)) {
      return $dt.DataTable();
    }

    return null;
  }

  let table = null;

  // ✅ filtro estado verificado (si/no/todos) con default "no"
  function getFiltroVerificadoActual() {
    const $f = $('#filtroVerificado');
    if ($f.length) return String($f.val() || 'no').trim(); // todos|si|no
    return 'no';
  }

  function aplicarFiltroVerificadosDefault() {
    if (!table) return;
    const colValidacion = 5; // tu columna "Validación" (0-index)
    if (table.columns().count() <= colValidacion) return;

    const v = getFiltroVerificadoActual();
    if (v === 'todos') {
      table.column(colValidacion).search('', true, false).draw();
    } else if (v === 'si') {
      table.column(colValidacion).search('Verificado', true, false).draw();
    } else {
      table.column(colValidacion).search('No Verificado', true, false).draw();
    }
  }

  $(window).on('load', function () {
    table = initDT();
    setTimeout(aplicarFiltroVerificadosDefault, 120);
  });

  $(document).on('change', '#filtroVerificado', function () {
    aplicarFiltroVerificadosDefault();
  });

  // ==========================
  // FILTRO TIPO PERSONA
  // ==========================
  $('#filtroTipoPersona').on('change', function () {
    if (!table) return;

    const valor = $(this).val();
    const idxOriginal = 4;
    const cols = table.columns().count();

    if (idxOriginal < cols) {
      table
        .column(idxOriginal)
        .search(valor ? '^' + valor + '$' : '', true, false)
        .draw();
      return;
    }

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
        op: 'pms_lidervalidate',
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
  // ELIMINAR (SIN RECARGAR)
  // ==========================
  $(document).on('click', '.btn-eliminar', function (e) {
    e.preventDefault();

    eliminarId = $(this).data('id');
    if (!eliminarId) return;

    const $btn = $(this);
    const nombre = $btn.data('nombre') || '';

    if (typeof Swal === 'undefined') {
      if (!confirm('¿Está seguro de eliminar?')) return;
      doDelete(eliminarId, $btn);
      return;
    }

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
      doDelete(eliminarId, $btn);
    });
  });

  function doDelete(id, $btn) {
    $btn.prop('disabled', true);

    $.ajax({
      url: 'admin/ajax/rqst.php',
      type: 'POST',
      dataType: 'json',
      data: { op: 'pms_liderdelete', id: id },
      success: function (resp) {
        if (resp.output && resp.output.valid) {
          if (table && $.fn.DataTable.isDataTable('#dynamictable')) {
            const dt = $('#dynamictable').DataTable();
            dt.row($btn.closest('tr')).remove().draw(false);
          } else {
            $btn.closest('tr').remove();
          }

          if (typeof Swal !== 'undefined') {
            Swal.fire({
              title: 'Eliminado',
              text: 'El registro fue eliminado correctamente.',
              icon: 'success',
              timer: 1600,
              showConfirmButton: false
            });
          }
        } else {
          if (typeof Swal !== 'undefined') {
            Swal.fire({
              title: 'No se pudo eliminar',
              text: resp.output?.message || 'Intenta nuevamente.',
              icon: 'error'
            });
          } else {
            alert(resp.output?.message || 'No se pudo eliminar');
          }
        }
      },
      error: function () {
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            title: 'Error',
            text: 'Error al eliminar. Verifica conexión o intenta de nuevo.',
            icon: 'error'
          });
        } else {
          alert('Error al eliminar');
        }
      },
      complete: function () {
        $btn.prop('disabled', false);
        eliminarId = null;
      }
    });
  }

  // ==========================
  // VERIFICAR (si / no) SIN RECARGAR
  // ==========================
  $(document).on('click', '.btn-verificar', function (e) {
    e.preventDefault();
    e.stopPropagation();

    const id = $(this).data('id');
    const accion = $(this).data('accion'); // 'si' | 'no'
    const $btn = $(this);

    if (!id || !accion) return;

    const $tr = $btn.closest('tr');
    const $celda = $('#verificado-' + id);
    const $celdaValidadoPor = $('#validado-por-' + id);

    $btn.prop('disabled', true);

    $.ajax({
      url: 'admin/ajax/rqst.php',
      type: 'POST',
      dataType: 'json',
      data: {
        op: 'pms_liderverificar',
        id: id,
        verificado: accion
      },
      success: function (resp) {
        if (!(resp.output && resp.output.valid)) {
          const msg = resp.output?.message || 'No se pudo actualizar la verificación';
          if (typeof Swal !== 'undefined') Swal.fire({ icon: 'error', title: 'Error', text: msg });
          else alert(msg);
          return;
        }

        const usuario_verificador = resp.output.data?.usuario_verificador || '';
        const filtro = getFiltroVerificadoActual();

        if (accion === 'si' && filtro === 'no') {
          if (table && $.fn.DataTable.isDataTable('#dynamictable')) {
            const dt = $('#dynamictable').DataTable();
            dt.row($tr).remove().draw(false);
          } else {
            $tr.remove();
          }
          if (typeof Swal !== 'undefined') {
            Swal.fire({
              icon: 'success',
              title: 'Verificado',
              text: 'Quedó verificado y se ocultó del listado.',
              timer: 1400,
              showConfirmButton: false
            });
          }
          return;
        }

        if (accion === 'no' && filtro === 'si') {
          if (table && $.fn.DataTable.isDataTable('#dynamictable')) {
            const dt = $('#dynamictable').DataTable();
            dt.row($tr).remove().draw(false);
          } else {
            $tr.remove();
          }
          if (typeof Swal !== 'undefined') {
            Swal.fire({
              icon: 'info',
              title: 'No verificado',
              text: 'Se ocultó del listado por el filtro actual.',
              timer: 1400,
              showConfirmButton: false
            });
          }
          return;
        }

        if (accion === 'si') {
          let html = `
            <div class="d-flex flex-column align-items-center gap-1">
              <span class="badge bg-success">Verificado</span>
          `;
          if (usuario_verificador) {
            html += `<small class="text-muted" style="font-size:0.75rem;">por ${usuario_verificador}</small>`;
          }
          html += `
              <button
                class="btn btn-warning btn-sm btn-verificar"
                data-id="${id}"
                data-accion="no"
                title="Marcar como No Verificado"
              >
                <i class="bi bi-x-circle"></i>
              </button>
            </div>
          `;
          $celda.html(html);

          if ($celdaValidadoPor.length) $celdaValidadoPor.text(usuario_verificador || '-');

        } else {
          $celda.html(`
            <div class="d-flex flex-column align-items-center gap-1">
              <span class="badge bg-secondary">No Verificado</span>
              <button
                class="btn btn-success btn-sm btn-verificar"
                data-id="${id}"
                data-accion="si"
                title="Marcar como Verificado"
              >
                <i class="bi bi-check-circle"></i>
              </button>
            </div>
          `);

          if ($celdaValidadoPor.length) $celdaValidadoPor.text('-');
        }

        setTimeout(aplicarFiltroVerificadosDefault, 30);
      },
      error: function () {
        if (typeof Swal !== 'undefined') Swal.fire({ icon: 'error', title: 'Error', text: 'Error al actualizar la verificación' });
        else alert('Error al actualizar la verificación');
      },
      complete: function () {
        $btn.prop('disabled', false);
      }
    });
  });

  // ==========================
  // EDITAR (igual que tu código)
  // ==========================
  $(document).on('click', '.btn-editar', function () {
    const id = $(this).data('id');
    if (!id) return;

    $.ajax({
      url: 'admin/ajax/rqst.php',
      type: 'POST',
      dataType: 'json',
      data: {
        op: 'pms_liderget',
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
