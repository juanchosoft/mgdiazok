$(document).on('ready', init);

let qConfig = {};
let informacionMunicipio = {};

function init() {
    qConfig = {};
}

const CONFIGURACION = {
    getMunicipios: function () {
        return new Promise((resolve) => {
            const departamentoId = $("#departamentoId").val();
            if (departamentoId !== "seleccione" && departamentoId !== null && departamentoId !== "") {
                const q = {
                    op: "ciudadget",
                    codigo_departamento: departamentoId
                };

                UTIL.callAjaxRqstPOST(q, (data) => {
                    CONFIGURACION.getMunicipiosHandler(data);
                    resolve();
                });
            } else {
                $("#tbl_municipio_id").empty().append('<option value="" disabled selected>Seleccione...</option>');
                resolve();
            }
        });
    },

    getMunicipiosHandler: function (data) {
        UTIL.cursorNormal();

        if (data.output.valid) {
            const res = data.output.response;
            let info = '';
            for (let j in res) {
                info += `<option value="${res[j].codigo_muncipio}">${res[j].municipio}</option>`;
            }

            $("#tbl_municipio_id").empty().append(
                '<option value="" disabled selected>Seleccione...</option>' + info
            );
        } else {
            UTIL.mostrarMensajeError(data.output.response.content);
        }
    },

    getVeredasByMunicipioId: function () {
        return new Promise((resolve) => {
            const municipioId = $("#tbl_municipio_id").val();
            if (municipioId !== "seleccione" && municipioId !== null && municipioId !== "") {
                const q = {
                    op: "veredaget",
                    municipio_id: municipioId
                };

                UTIL.callAjaxRqstPOST(q, (data) => {
                    CONFIGURACION.getVeredasByMunicipioIdHandler(data);
                    resolve();
                });
            } else {
                $("#tbl_vereda_id").empty().append('<option value="" disabled selected>Seleccione...</option>');
                resolve();
            }
        });
    },

    getVeredasByMunicipioIdHandler: function (data) {
        informacionMunicipio = {};
        UTIL.cursorNormal();

        if (data.output.valid) {
            const res = data.output.response;
            informacionMunicipio = data.output.municipio[0];
            let info = '';
            for (let j in res) {
                info += `<option value="${res[j].id}">${res[j].nombre_vereda}</option>`;
            }
            $("#tbl_vereda_id").empty().append(
                '<option value="" disabled selected>Seleccione...</option>' + info
            );
        } else {
            UTIL.mostrarMensajeError(data.output.response.content);
        }
    },

    editdata: function () {
        qConfig = { op: "pms_getconf" };
        UTIL.callAjaxRqstPOST(qConfig, CONFIGURACION.editdatahandler);
    },

    editdatahandler: async function (data) {
        UTIL.cursorNormal();
        if (!data.output.valid) {
            UTIL.mostrarMensajeError(data.output.response.content);
            return;
        }

        const res = data.output.response[0];

        $("#idConfig").val(res.id);
        $("#nombre_proyecto").val(res.nombre_proyecto).trigger("change");
        $("#tipo_configuracion_colores").val(res.tipo_configuracion_colores).trigger("change");
        $("#secretariaId").val(res.tbl_secretaria_id).trigger("change");
        $("#pilarId").val(res.tbl_pilar_id).trigger("change");
        $("#comentarios").val(res.comentarios).trigger("change");
        if (res.logo) {
            const logoUrl = `${res.logo}`; 
            $("#logoPreview").attr("src", logoUrl);
            $("#divLogoActual").show(); // Mostrar div
        } else {
            $("#logoPreview").attr("src", "");
            $("#divLogoActual").hide(); 
        }

        await cargarUbicacionEdicion(res);
    },

    successMessage: function () {
        UTIL.mostrarMensajeExitoso('Información guardada correctamente');
        setTimeout(function () {
            window.location = return_page;
        }, 1000);
    },

    savedata: function () {
        const iframe1 = $("#ifm1").attr("data-url") || null;

        const q = {
            op: "pms_confsave",
            id: $("#idConfig").val(),
            nombre_proyecto: $("#nombre_proyecto").val(),
            comentarios: $("#comentarios").val(),
            tipo_configuracion_colores: $("#tipo_configuracion_colores").val(),
            codigo_departamento: $("#departamentoId").val(),
            codigo_municipio: $("#tbl_municipio_id").val(),
            tbl_vereda_id: $("#tbl_vereda_id").val(),
            secretariaId: $("#secretariaId").val(),
            pilarId: $("#pilarId").val(),
            logo: iframe1
        };

        UTIL.callAjaxRqstPOST(q, CONFIGURACION.savedataHandler);
    },

    savedataHandler: function (data) {
        UTIL.cursorNormal();
        if (data.output.valid) {
            CONFIGURACION.successMessage();
        } else {
            UTIL.mostrarMensajeError(data.output.response.content);
        }
    }
};

// ==========================
// FUNCIONES DE SOPORTE
// ==========================

async function cargarUbicacionEdicion(res) {
    $("#departamentoId").val(res.codigo_departamento);

    await CONFIGURACION.getMunicipios();

    await esperarOpcionYSeleccionar("#tbl_municipio_id", res.codigo_municipio);

    await CONFIGURACION.getVeredasByMunicipioId();

    await esperarOpcionYSeleccionar("#tbl_vereda_id", res.tbl_vereda_id);
}

function esperarOpcionYSeleccionar(selector, valorBuscado) {
    return new Promise((resolve) => {
        const maxRetries = 50; // 5 segundos si interval = 100ms
        let tries = 0;

        const interval = setInterval(() => {
            const $select = $(selector);
            const optionExiste = $select.find(`option[value='${valorBuscado}']`).length > 0;

            if (optionExiste) {
                $select.val(valorBuscado).trigger("change");
                clearInterval(interval);
                resolve();
            } else if (++tries >= maxRetries) {
                clearInterval(interval);
                resolve(); // resolvemos igual para no bloquear
            }
        }, 100);
    });
}
