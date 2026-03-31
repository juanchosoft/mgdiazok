var REQUERIMIENTO = {

    init: function () {
        this.bindEvents();
        this.initDefaultDepartamento();
        this.getAll();
    },

    bindEvents: function () {
        const departamento = document.getElementById('tbl_departamento_id');
        const municipios = document.getElementById('tbl_municipio_id');
        const cantidad = document.getElementById('cantidad');
        const documento = document.getElementById('documento');

        if (departamento) {
            departamento.addEventListener('change', function () {
                REQUERIMIENTO.loadMunicipios();
            });
        }

        if (municipios) {
            municipios.addEventListener('change', function () {
                REQUERIMIENTO.updateMunicipiosStatus();
            });
        }

        if (cantidad) {
            cantidad.addEventListener('input', function () {
                this.value = (this.value || '').replace(/\D/g, '');
            });
        }

        if (documento) {
            documento.addEventListener('change', function () {
                REQUERIMIENTO.updateDocumentoInfo(this);
            });
        }
    },

    initDefaultDepartamento: function () {
        const departamento = document.getElementById('tbl_departamento_id');

        if (!departamento) {
            console.error('No existe #tbl_departamento_id');
            return;
        }

        departamento.value = '68';

        const statusDepartamento = document.getElementById('statusDepartamento');
        if (statusDepartamento) {
            statusDepartamento.textContent = 'Departamento activo: Santander (68)';
        }

        this.loadMunicipios();
    },

    loadMunicipios: async function () {
        const departamento = (document.getElementById('tbl_departamento_id')?.value || '').trim();
        const municipioSelect = document.getElementById('tbl_municipio_id');
        const statusMunicipio = document.getElementById('statusMunicipio');

        if (!municipioSelect) {
            console.error('No existe #tbl_municipio_id');
            return;
        }

        if (departamento === '') {
            municipioSelect.innerHTML = '';
            if (statusMunicipio) {
                statusMunicipio.textContent = 'Debe seleccionar un departamento.';
            }
            return;
        }

        municipioSelect.innerHTML = '';
        if (statusMunicipio) {
            statusMunicipio.textContent = 'Cargando municipios del departamento ' + departamento + '...';
        }

        try {
            const body = new URLSearchParams();
            body.append('op', 'getMunicipios');
            body.append('departamento', departamento);

            const response = await fetch('admin/ajax/departamento.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                },
                body: body.toString()
            });

            const resp = await response.json();
            console.log('Respuesta municipios:', resp);

            if (
                resp &&
                resp.output &&
                resp.output.valid &&
                Array.isArray(resp.output.response)
            ) {
                const municipios = resp.output.response;

                if (municipios.length > 0) {
                    let options = '';

                    municipios.forEach(function (item) {
                        const codigo = item.codigo_muncipio || '';
                        const nombre = item.municipio || '';

                        if (codigo !== '' && nombre !== '') {
                            options += '<option value="' + codigo + '">' + nombre + '</option>';
                        }
                    });

                    municipioSelect.innerHTML = options;

                    if (statusMunicipio) {
                        statusMunicipio.textContent = 'Municipios cargados correctamente. Total: ' + municipios.length;
                    }
                } else {
                    municipioSelect.innerHTML = '';
                    if (statusMunicipio) {
                        statusMunicipio.textContent = 'No se encontraron municipios para este departamento.';
                    }
                }
            } else {
                municipioSelect.innerHTML = '';
                if (statusMunicipio) {
                    statusMunicipio.textContent = 'La consulta no devolvió municipios.';
                }
            }

            this.updateMunicipiosStatus();
        } catch (error) {
            console.error('Error al cargar municipios:', error);
            municipioSelect.innerHTML = '';
            if (statusMunicipio) {
                statusMunicipio.textContent = 'Error al cargar municipios.';
            }
        }
    },

    updateMunicipiosStatus: function () {
        const municipioSelect = document.getElementById('tbl_municipio_id');
        const statusMunicipio = document.getElementById('statusMunicipio');

        if (!municipioSelect || !statusMunicipio) {
            return;
        }

        const seleccionados = Array.from(municipioSelect.selectedOptions).map(function (opt) {
            return opt.value;
        }).filter(function (val) {
            return val !== '';
        });

        if (seleccionados.length === 0) {
            return;
        }

        statusMunicipio.textContent = 'Municipios seleccionados: ' + seleccionados.length;
    },

    updateDocumentoInfo: function (input) {
        const info = document.getElementById('documentoInfo');

        if (!info) return;

        if (input && input.files && input.files.length > 0) {
            const file = input.files[0];
            const sizeKb = Math.round(file.size / 1024);

            info.innerHTML =
                '<span style="color:#0f172a;font-weight:800;">Archivo seleccionado:</span> ' +
                file.name +
                ' <span style="color:#64748b;">(' + sizeKb + ' KB)</span>';
        } else {
            info.innerHTML = 'No has seleccionado ningún archivo.';
        }
    },

    validateData: function () {
        const partido = (document.getElementById('partido')?.value || '').trim();
        const departamento = (document.getElementById('tbl_departamento_id')?.value || '').trim();
        const requerimiento = (document.getElementById('requerimiento')?.value || '').trim();

        const cantidadInput = document.getElementById('cantidad');
        let cantidad = (cantidadInput?.value || '').replace(/\D/g, '').trim();
        if (cantidadInput) cantidadInput.value = cantidad;

        const municipioSelect = document.getElementById('tbl_municipio_id');
        const municipios = municipioSelect
            ? Array.from(municipioSelect.selectedOptions).map(opt => opt.value).filter(v => v !== '')
            : [];

        if (partido === '') {
            this.showMessage('Atención', 'Debe seleccionar la secretaría.', 'warning');
            return false;
        }

        if (departamento === '') {
            this.showMessage('Atención', 'Debe seleccionar el departamento.', 'warning');
            return false;
        }

        if (municipios.length === 0) {
            this.showMessage('Atención', 'Debe seleccionar al menos un municipio.', 'warning');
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

    save: async function () {
        const form = document.getElementById('formrequerimiento');

        if (!form) {
            this.showMessage('Error', 'No se encontró el formulario.', 'error');
            return false;
        }

        const formData = new FormData(form);

        this.showLoading('Guardando información', 'Por favor espera un momento...');

        try {
            const response = await fetch('admin/ajax/requerimiento.php', {
                method: 'POST',
                body: formData
            });

            const resp = await response.json();
            this.closeLoading();

            if (resp && resp.output && resp.output.valid) {
                this.showMessage('Éxito', resp.output.message || 'Registro guardado correctamente.', 'success');
                this.clearFormCustom();
                this.getAll();
            } else {
                let msg = 'No fue posible guardar.';
                if (resp && resp.output && resp.output.message) {
                    msg = resp.output.message;
                }
                this.showMessage('Error', msg, 'error');
            }
        } catch (error) {
            this.closeLoading();
            console.error('Error AJAX save:', error);
            this.showMessage('Error', 'Ocurrió un error al guardar.', 'error');
        }
    },

    getAll: async function () {
        const tbody = document.getElementById('tbodyRequerimiento');
        if (!tbody) return;

        try {
            const body = new URLSearchParams();
            body.append('op', 'getAll');

            const response = await fetch('admin/ajax/requerimiento.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                },
                body: body.toString()
            });

            const resp = await response.json();
            let html = '';

            if (resp && resp.output && resp.output.valid && Array.isArray(resp.output.response) && resp.output.response.length > 0) {
                resp.output.response.forEach(function (item) {
                    let documento = '<span class="text-muted">Sin adjunto</span>';

                    if (item.documento_ruta && item.documento_ruta !== '') {
                        documento = '<a href="' + item.documento_ruta + '" target="_blank" class="rq-doc-btn"><i class="uil uil-file-alt"></i> Ver documento</a>';
                    }

                    html += '<tr>' +
                        '<td><strong>' + (item.id || '') + '</strong></td>' +
                        '<td>' + (item.secretaria || '') + '</td>' +
                        '<td>' + (item.departamento || item.tbl_departamento_id || '') + '</td>' +
                        '<td>' + (item.municipios || '') + '</td>' +
                        '<td>' + (item.requerimiento || '') + '</td>' +
                        '<td>' + (item.cantidad || 0) + '</td>' +
                        '<td>' + (item.beneficiados || '') + '</td>' +
                        '<td>' + documento + '</td>' +
                        '<td>' + (item.dtcreate || '') + '</td>' +
                        '</tr>';
                });
            } else {
                html = '<tr><td colspan="9" class="rq-empty">No hay registros guardados actualmente.</td></tr>';
            }

            tbody.innerHTML = html;
        } catch (error) {
            console.error('Error al consultar requerimientos:', error);
            tbody.innerHTML = '<tr><td colspan="9" class="rq-empty text-danger">Error al consultar la información.</td></tr>';
        }
    },

    clearFormCustom: function () {
        const form = document.getElementById('formrequerimiento');
        if (form) form.reset();

        const id = document.getElementById('id');
        const op = document.getElementById('op');
        const documentoInfo = document.getElementById('documentoInfo');
        const departamento = document.getElementById('tbl_departamento_id');
        const statusDepartamento = document.getElementById('statusDepartamento');

        if (id) id.value = '';
        if (op) op.value = 'save';
        if (documentoInfo) documentoInfo.innerHTML = 'No has seleccionado ningún archivo.';
        if (departamento) departamento.value = '68';
        if (statusDepartamento) statusDepartamento.textContent = 'Departamento activo: Santander (68)';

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

document.addEventListener('DOMContentLoaded', function () {
    REQUERIMIENTO.init();
});