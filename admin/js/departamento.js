var q = {};
var informacionMunicipio = {};

function initDepartamento() {
    q = {};
    console.log('departamento.js cargado correctamente');
}

var DEPARTAMENTO = {
    init: function () {
        initDepartamento();
    },

    setDepartamentoDefault: function (codigoDepartamento = '68') {
        const $departamento = $('#tbl_departamento_id');

        if ($departamento.length === 0) {
            console.error('No existe el select #tbl_departamento_id');
            return;
        }

        $departamento.val(codigoDepartamento).trigger('change');
        console.log('Departamento por defecto seteado:', codigoDepartamento);
    },

    getMunicipiosConParametros: function () {
        if (typeof depSelect !== 'undefined' && depSelect !== "") {
            $("#tbl_departamento_id").val(depSelect).trigger("change");
        }

        if ($("#tbl_departamento_id").val() !== "" && $("#tbl_departamento_id").val() !== "seleccione") {
            q = {
                op: "ciudadget",
                codigo_departamento: $("#tbl_departamento_id").val()
            };

            DEPARTAMENTO.ajaxMunicipios(q);
        } else {
            $("#tbl_municipio_id").empty().append('<option value="">Seleccione</option>');
        }
    },

    getMunicipiosConDepartamentoPrincipal: function () {
        let codigoDepartamento = '68';

        if (typeof UTIL !== 'undefined' && typeof UTIL.getDepartamentoPrincipal === 'function') {
            codigoDepartamento = UTIL.getDepartamentoPrincipal();
        }

        q = {
            op: "ciudadget",
            codigo_departamento: codigoDepartamento
        };

        DEPARTAMENTO.ajaxMunicipios(q);
    },

    getMunicipios: function () {
        const codigoDepartamento = $("#tbl_departamento_id").val();

        if (codigoDepartamento !== "" && codigoDepartamento !== "seleccione" && codigoDepartamento !== null) {
            q = {
                op: "ciudadget",
                codigo_departamento: codigoDepartamento
            };

            DEPARTAMENTO.ajaxMunicipios(q);
        } else {
            $("#tbl_municipio_id").empty().append('<option value="">Seleccione un departamento</option>');
        }
    },

    ajaxMunicipios: function (params) {
        if (typeof UTIL !== 'undefined' && typeof UTIL.cursorBusy === 'function') {
            UTIL.cursorBusy();
        }

        $.ajax({
            url: "admin/ajax/rqst.php",
            type: "GET",
            dataType: "json",
            data: params,
            success: function (data) {
                DEPARTAMENTO.getMunicipiosHandler(data);
            },
            error: function (xhr, status, error) {
                if (typeof UTIL !== 'undefined' && typeof UTIL.cursorNormal === 'function') {
                    UTIL.cursorNormal();
                }

                console.error("Error al obtener municipios:", xhr.responseText, status, error);

                $("#tbl_municipio_id").empty().append('<option value="">Error al cargar municipios</option>');

                if (typeof UTIL !== 'undefined' && typeof UTIL.mostrarMensajeError === 'function') {
                    UTIL.mostrarMensajeError("Error al obtener municipios.");
                }
            }
        });
    },

    getMunicipiosHandler: function (data) {
        const depto = $("#tbl_departamento_id").val();
        const municipioDelUsuario = $("#municipioUsuario").val();
        const tipoUsuario = $("#tipoUsuario").val();

        if (typeof UTIL !== 'undefined' && typeof UTIL.cursorNormal === 'function') {
            UTIL.cursorNormal();
        }

        if (data.output && data.output.valid) {
            const res = data.output.response;
            let info = '<option value="">Seleccione un municipio</option>';

            const generarOpcion = (municipio, rutaMapa, seleccionado) => {
                return `<option value="${municipio.codigo_muncipio}" data-mapa="${rutaMapa || ''}" ${seleccionado}>${municipio.municipio}</option>`;
            };

            res.forEach((municipio) => {
                let rutaMapa = municipio.carpeta_mapa
                    ? municipio.carpeta_mapa.replace("mapa-veredas/", `mapa-veredas/${depto}/`)
                    : "";

                if (
                    (tipoUsuario === "Alcalde" || tipoUsuario === "Auxiliar_Alcalde") &&
                    municipioDelUsuario &&
                    municipioDelUsuario !== municipio.codigo_muncipio
                ) {
                    return;
                }

                const seleccionado =
                    (typeof munSelect !== "undefined" && munSelect == municipio.codigo_muncipio)
                        ? "selected"
                        : "";

                info += generarOpcion(municipio, rutaMapa, seleccionado);
            });

            $("#tbl_municipio_id").empty().append(info);

            console.log('Municipios cargados correctamente:', res.length);

            if ($("#filtro").length && $("#filtro").val() === "vereda") {
                DEPARTAMENTO.getVeredasByMunicipioId();
            }
        } else {
            console.error("Respuesta inválida al obtener municipios:", data);

            $("#tbl_municipio_id").empty().append('<option value="">No hay municipios disponibles</option>');

            if (
                typeof UTIL !== 'undefined' &&
                typeof UTIL.mostrarMensajeError === 'function' &&
                data.output &&
                data.output.response &&
                data.output.response.content
            ) {
                UTIL.mostrarMensajeError(data.output.response.content);
            }
        }
    },

    getVeredasByMunicipioIdInformacionMapa: function (municipioId, veredaIdASetar = 0) {
        q = {
            op: "veredaget",
            municipio_id: municipioId
        };

        if (typeof UTIL !== 'undefined' && typeof UTIL.cursorBusy === 'function') {
            UTIL.cursorBusy();
        }

        $.ajax({
            data: q,
            type: "GET",
            dataType: "json",
            url: "admin/ajax/rqst.php",
            success: function (data) {
                q = {};

                if (typeof UTIL !== 'undefined' && typeof UTIL.cursorNormal === 'function') {
                    UTIL.cursorNormal();
                }

                if (data.output.valid) {
                    var info = "";
                    var res = data.output.response;

                    for (var j in res) {
                        info += "<option value='" + res[j].id + "'>" + res[j].nombre_vereda + "</option>";
                    }

                    $("#tbl_vereda_id").empty().append(info);

                    if (veredaIdASetar && veredaIdASetar > 0) {
                        $("#tbl_vereda_id").val(veredaIdASetar).trigger("change");
                    }
                } else {
                    if (typeof UTIL !== 'undefined' && typeof UTIL.mostrarMensajeError === 'function') {
                        UTIL.mostrarMensajeError(data.output.response.content);
                    }
                }
            },
            error: function (xhr, status, error) {
                if (typeof UTIL !== 'undefined' && typeof UTIL.cursorNormal === 'function') {
                    UTIL.cursorNormal();
                }
                console.error("Error al obtener veredas:", xhr.responseText, status, error);
            }
        });
    },

    getVeredasByMunicipioId: function (changeValue = false) {
        if (changeValue && typeof URLToArray !== 'undefined' && typeof ACTUAL_URL !== 'undefined') {
            let urlParts = URLToArray(ACTUAL_URL);
            urlParts.mun = $("#tbl_municipio_id").val();

            var newURL = window.location.href.split("?")[0] + "?" + $.param(urlParts);
            location.href = newURL;
            return;
        }

        if ($("#tbl_departamento_id").val() !== "seleccione" && $("#tbl_municipio_id").val() !== "") {
            q = {
                op: "veredaget",
                municipio_id: $("#tbl_municipio_id").val()
            };

            if (typeof UTIL !== 'undefined' && typeof UTIL.callAjaxRqstPOST === 'function') {
                UTIL.callAjaxRqstPOST(q, this.getVeredasByMunicipioIdHandler);
            } else {
                $.ajax({
                    url: "admin/ajax/rqst.php",
                    type: "POST",
                    dataType: "json",
                    data: q,
                    success: this.getVeredasByMunicipioIdHandler,
                    error: function (xhr, status, error) {
                        console.error("Error al obtener veredas:", xhr.responseText, status, error);
                    }
                });
            }
        } else {
            $("#tbl_vereda_id").empty().append('<option value="">Seleccione</option>');
        }
    },

    getVeredasByMunicipioIdHandler: function (data) {
        informacionMunicipio = {};

        if (typeof UTIL !== 'undefined' && typeof UTIL.cursorNormal === 'function') {
            UTIL.cursorNormal();
        }

        if (data.output.valid) {
            var res = data.output.response;
            informacionMunicipio = data.output.municipio ? data.output.municipio[0] : {};

            var info = '<option value="">Seleccione una vereda</option>';

            for (var j in res) {
                if ($("#filtroVeredaById").length && $("#filtroVeredaById").val() === "si") {
                    info += "<option value='" + res[j].id + "'>" + res[j].nombre_vereda + "</option>";
                } else {
                    if (typeof veredaSelect !== "undefined" && veredaSelect == res[j].nombre_vereda) {
                        info += "<option value='" + res[j].nombre_vereda + "' selected>" + res[j].nombre_vereda + "</option>";
                    } else {
                        info += "<option value='" + res[j].nombre_vereda + "'>" + res[j].nombre_vereda + "</option>";
                    }
                }
            }

            $("#tbl_vereda_id").empty().append(info);
        } else {
            if (typeof UTIL !== 'undefined' && typeof UTIL.mostrarMensajeError === 'function') {
                UTIL.mostrarMensajeError(data.output.response.content);
            }
        }
    },

    getMunicipiosByDepartamentoIdV2SeteraCodigoMunicipio: function (departamentoId, municipioSetear = 0) {
        if (typeof UTIL !== 'undefined' && typeof UTIL.cursorBusy === 'function') {
            UTIL.cursorBusy();
        }

        $.ajax({
            url: "admin/ajax/rqst.php",
            type: "GET",
            dataType: "json",
            data: {
                op: "ciudadget",
                codigo_departamento: departamentoId
            },
            success: function (data) {
                if (typeof UTIL !== 'undefined' && typeof UTIL.cursorNormal === 'function') {
                    UTIL.cursorNormal();
                }

                if (!data.output.valid) {
                    if (typeof UTIL !== 'undefined' && typeof UTIL.mostrarMensajeError === 'function') {
                        UTIL.mostrarMensajeError(data.output.response.content);
                    }
                    return;
                }

                const res = data.output.response;
                const $municipioSelect = $("#tbl_municipio_id");

                let opciones = '<option value="">Seleccione un municipio</option>';

                opciones += res.map(
                    (m) => `<option value="${m.codigo_muncipio}">${m.municipio}</option>`
                ).join("");

                $municipioSelect.empty().append(opciones);

                if (municipioSetear > 0) {
                    setTimeout(() => $municipioSelect.val(municipioSetear).trigger("change"), 10);
                }
            },
            error: function (xhr, status, error) {
                if (typeof UTIL !== 'undefined' && typeof UTIL.cursorNormal === 'function') {
                    UTIL.cursorNormal();
                }
                console.error("Error al obtener municipios V2:", xhr.responseText, status, error);
            }
        });
    },

    getMunicipiosOpcionSelectTodos: function () {
        let codigoDepartamento = '68';

        if (typeof UTIL !== 'undefined' && typeof UTIL.getDepartamentoPrincipal === 'function') {
            codigoDepartamento = UTIL.getDepartamentoPrincipal();
        }

        let q = {
            op: "ciudadget",
            codigo_departamento: codigoDepartamento
        };

        if (typeof UTIL !== 'undefined' && typeof UTIL.cursorBusy === 'function') {
            UTIL.cursorBusy();
        }

        $.ajax({
            data: q,
            type: "GET",
            dataType: "json",
            url: "admin/ajax/rqst.php",
            success: function (data) {
                if (typeof UTIL !== 'undefined' && typeof UTIL.cursorNormal === 'function') {
                    UTIL.cursorNormal();
                }

                if (!data.output.valid) {
                    if (typeof UTIL !== 'undefined' && typeof UTIL.mostrarMensajeError === 'function') {
                        UTIL.mostrarMensajeError(data.output.response.content);
                    }
                    return;
                }

                const res = data.output.response;
                const depto = $("#tbl_departamento_id").val();
                const municipioDelUsuario = $("#municipioUsuario").val();
                const tipoUsuario = $("#tipoUsuario").val();
                const $municipio = $("#tbl_municipio_id");
                let optionsHtml = "";

                if (
                    tipoUsuario === "Secretario_Despacho" ||
                    tipoUsuario === "Administrador" ||
                    tipoUsuario === "SuperAdministrador"
                ) {
                    optionsHtml += `<option value="todos">Todos</option>`;
                }

                const generarOpcion = (municipio, rutaMapa, seleccionado) =>
                    `<option value="${municipio.codigo_muncipio}" data-mapa="${rutaMapa || ''}" ${seleccionado}>${municipio.municipio}</option>`;

                res.forEach((municipio) => {
                    if (
                        (tipoUsuario === "Alcalde" || tipoUsuario === "Auxiliar_Alcalde") &&
                        municipioDelUsuario &&
                        municipioDelUsuario !== municipio.codigo_muncipio
                    ) {
                        return;
                    }

                    const rutaMapa = municipio.carpeta_mapa
                        ? municipio.carpeta_mapa.replace("mapa-veredas/", `mapa-veredas/${depto}/`)
                        : "";

                    const seleccionado =
                        typeof munSelect !== "undefined" && munSelect === municipio.codigo_muncipio
                            ? "selected"
                            : "";

                    optionsHtml += generarOpcion(municipio, rutaMapa, seleccionado);
                });

                $municipio.empty().append(optionsHtml);
            },
            error: function (xhr, status, error) {
                if (typeof UTIL !== 'undefined' && typeof UTIL.cursorNormal === 'function') {
                    UTIL.cursorNormal();
                }

                console.error("Error al obtener municipios:", xhr.responseText, status, error);

                if (typeof UTIL !== 'undefined' && typeof UTIL.mostrarMensajeError === 'function') {
                    UTIL.mostrarMensajeError("Error al obtener municipios.");
                }
            }
        });
    }
};

if (typeof jQuery !== 'undefined') {
    $(document).ready(function () {
        DEPARTAMENTO.init();
    });
} else {
    document.addEventListener('DOMContentLoaded', function () {
        console.error('jQuery no está cargado antes de departamento.js');
    });
}