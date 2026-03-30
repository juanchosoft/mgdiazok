var REQUERIMIENTO = {

    init: function () {
        console.log('Inicializando módulo requerimiento...');
        this.bindEvents();
        this.initDefaultDepartamento();
        this.getAll();
    },

    bindEvents: function () {
        $('#tbl_departamento_id').off('change').on('change', function () {
            REQUERIMIENTO.loadMunicipios();
        });
    },

    initDefaultDepartamento: function () {
        const $departamento = $('#tbl_departamento_id');

        if ($departamento.length === 0) {
            console.error('No existe #tbl_departamento_id');
            return;
        }

        if ($departamento.val() === '' || $departamento.val() === null) {
            $departamento.val('68');
        } else {
            $departamento.val('68');
        }

        $('#statusDepartamento').text('Departamento activo: Santander (68)');
        this.loadMunicipios();
    },

    loadMunicipios: function () {
        const departamento = ($('#tbl_departamento_id').val() || '').trim();

        if (departamento === '') {
            $('#tbl_municipio_id').html('<option value="">Seleccione departamento primero</option>');
            $('#statusMunicipio').text('Debe seleccionar un departamento.');
            return;
        }

        $('#statusMunicipio').text('Cargando municipios del departamento ' + departamento + '...');
        $('#tbl_municipio_id').html('<option value="">Cargando municipios...</option>');

        try {
            if (typeof DEPARTAMENTO !== 'undefined' && typeof DEPARTAMENTO.getMunicipios === 'function') {
                DEPARTAMENTO.getMunicipios();

                setTimeout(function () {
                    const totalOptions = $('#tbl_municipio_id option').length;

                    if (totalOptions > 1) {
                        $('#statusMunicipio').text('Municipios cargados correctamente.');
                    } else {
                        $('#statusMunicipio').text('No se cargaron municipios. Revisa la ruta AJAX de departamento.js');
                    }
                }, 1200);
            } else {
                console.error('DEPARTAMENTO.getMunicipios no existe');
                $('#statusMunicipio').text('La función para cargar municipios no está disponible.');
            }
        } catch (error) {
            console.error('Error cargando municipios:', error);
            $('#statusMunicipio').text('Error al cargar municipios.');
        }
    },

    validateData: function () {
        console.log('Ejecutando validateData...');

        let partido = ($('#partido').val() || '').trim();
        let departamento = ($('#tbl_departamento_id').val() || '').trim();
        let municipio = ($('#tbl_municipio_id').val() || '').trim();
        let requerimiento = ($('#requerimiento').val() || '').trim();
        let cantidad = ($('#cantidad').val() || '').replace(/\D/g, '').trim();

        $('#cantidad').val(cantidad);

        if (partido === '') {
            this.showMessage('Atención', 'Debe seleccionar la secretaría.', 'warning');
            return false;
        }

        if (departamento === '') {
            this.showMessage('Atención', 'Debe seleccionar el departamento.', 'warning');
            return false;
        }

        if (municipio === '') {
            this.showMessage('Atención', 'Debe seleccionar el municipio.', 'warning');
            return false;
        }

        if (requerimiento === '') {
            this.showMessage('Atención', 'Debe ingresar el requerimiento.', 'warning');
            return false;
        }

        if (cantidad === '' || parseInt(cantidad, 10) <= 0) {
            this.showMessage('Atención', 'Debe ingresar una cantidad válida.', 'warning');
            return false;
        }

        this.save();
        return true;
    },

    save: function () {
        let form = document.getElementById('formrequerimiento');

        if (!form) {
            alert('No se encontró el formulario.');
            return false;
        }

        let formData = new FormData(form);

        this.showLoading('Guardando información', 'Por favor espera un momento...');

        $.ajax({
            url: 'admin/ajax/requerimiento.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (resp) {
                REQUERIMIENTO.closeLoading();
                console.log('Respuesta guardar:', resp);

                if (resp && resp.output && resp.output.valid) {
                    REQUERIMIENTO.showMessage('Éxito', resp.output.message || 'Registro guardado correctamente.', 'success');
                    REQUERIMIENTO.clearFormCustom();
                    REQUERIMIENTO.getAll();
                } else {
                    let msg = 'No fue posible guardar.';
                    if (resp && resp.output && resp.output.message) {
                        msg = resp.output.message;
                    }
                    REQUERIMIENTO.showMessage('Error', msg, 'error');
                }
            },
            error: function (xhr, status, error) {
                REQUERIMIENTO.closeLoading();
                console.error('Error AJAX save:', xhr.responseText, status, error);
                REQUERIMIENTO.showMessage('Error', 'Ocurrió un error al guardar. Revisa consola y ruta del archivo PHP.', 'error');
            }
        });
    },

    getAll: function () {
        $.ajax({
            url: 'admin/ajax/requerimiento.php',
            type: 'POST',
            data: { op: 'getAll' },
            dataType: 'json',
            success: function (resp) {
                let html = '';

                if (resp && resp.output && resp.output.valid && resp.output.response.length > 0) {
                    $.each(resp.output.response, function (i, item) {
                        let documento = '<span class="text-muted">Sin adjunto</span>';

                        if (item.documento_ruta && item.documento_ruta !== '') {
                            documento = `
                                <a href="${item.documento_ruta}" target="_blank" class="rq-doc-btn">
                                    <i class="uil uil-file-alt"></i> Ver documento
                                </a>
                            `;
                        }

                        html += `
                            <tr>
                                <td><strong>${item.id || ''}</strong></td>
                                <td>${item.secretaria || ''}</td>
                                <td>${item.departamento || item.tbl_departamento_id || ''}</td>
                                <td>${item.municipio || ''}</td>
                                <td>${item.requerimiento || ''}</td>
                                <td>${item.cantidad || 0}</td>
                                <td>${item.beneficiados || ''}</td>
                                <td>${documento}</td>
                                <td>${item.dtcreate || ''}</td>
                            </tr>
                        `;
                    });
                } else {
                    html = `
                        <tr>
                            <td colspan="9" class="rq-empty">
                                No hay registros guardados actualmente.
                            </td>
                        </tr>
                    `;
                }

                $('#tbodyRequerimiento').html(html);
            },
            error: function (xhr, status, error) {
                console.error('Error AJAX getAll:', xhr.responseText, status, error);
                $('#tbodyRequerimiento').html(`
                    <tr>
                        <td colspan="9" class="rq-empty text-danger">
                            Error al consultar la información.
                        </td>
                    </tr>
                `);
            }
        });
    },

    clearFormCustom: function () {
        let form = document.getElementById('formrequerimiento');

        if (form) {
            form.reset();
        }

        $('#id').val('');
        $('#op').val('save');
        $('#documentoInfo').html('No has seleccionado ningún archivo.');
        $('#tbl_departamento_id').val('68');
        $('#statusDepartamento').text('Departamento activo: Santander (68)');

        this.loadMunicipios();
    },

    showLoading: function (title, text) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: title,
                text: text,
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
        }
    },

    closeLoading: function () {
        if (typeof Swal !== 'undefined') {
            Swal.close();
        }
    },

    showMessage: function (title, text, icon) {
        if (typeof Swal !== 'undefined') {
            Swal.fire(title, text, icon);
        } else {
            alert(title + ': ' + text);
        }
    }
};

$(document).ready(function () {
    REQUERIMIENTO.init();
});