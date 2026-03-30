$(document).on("ready", init);

var q = {};
var VISITAS = {};
var return_page = "cuadro_control_visitas.php";

function init() {
  q = {};
}

VISITAS = {
  editData: function (id) {
    q = {};
    q.op = "pms_visitasget";
    q.id = id;
    UTIL.cursorBusy();
    $.ajax({
      data: q,
      type: "POST",
      dataType: "json",
      url: "admin/ajax/rqst.php",
      success: this.editDataHandler,
      error: function () {
        UTIL.cursorNormal();
        UTIL.mostrarMensajeError("No se pudo obtener la información.");
      },
    });
  },

  editDataHandler: function (data) {
    UTIL.cursorNormal();
    if (!data || !data.output || !data.output.valid) {
      return UTIL.mostrarMensajeError(
        data?.output?.response?.content || "No se pudo cargar la visita."
      );
    }

    // getAll() te devuelve un arreglo; si pediste por id, toma el primero
    var res = Array.isArray(data.output.response)
      ? data.output.response[0]
      : data.output.response;

    if (!res) {
      return UTIL.mostrarMensajeError("No hay datos para ese registro.");
    }

    // Mapea a tus IDs reales del HTML:
    $("#id").val(res.id || "");
    $("#date").val(res.date || "");                       // Y-m-d idealmente
    $("#tipo").val(res.tipo || "");                       // Tipo de registro
    $("#tipo_persona").val(res.tipo_persona || "");                     // Consecuencias
    $("#observaciones").val(res.observaciones || ""); 
    $("#email").val(res.email || "");
    $("#celular").val(res.celular || "");
    $("#respuesta").val(res.respuesta || "");
    $("#beneficiario").val(res.beneficiario || "");       // Estado
    $("#subregion").val(res.provincia || "");             // Subregión/Provincia

    // Departamento y municipio (carga asíncrona)
    var dep = res.tbl_departamento_id || "";
    var mun = res.tbl_municipio_id || "";
    $("#tbl_departamento_id").val(dep).trigger("change");

    setTimeout(function () {
      $("#tbl_municipio_id").val(mun).trigger("change");
    }, 1200);
  },

  validateData: function () {

    if (!$("#date").val()) {
      UTIL.mostrarMensajeValidacion("Seleccione una fecha");
      $("#date").focus();
      return;
    }
    if (!$("#tipo").val() || $("#tipo").val() === "Seleccione") {
      UTIL.mostrarMensajeValidacion("Seleccione el tipo de registro");
      $("#tipo").focus();
      return;
    }

    if (!$("#tbl_departamento_id").val() || $("#tbl_departamento_id").val() === "Seleccione") {
      UTIL.mostrarMensajeValidacion("Seleccione el departamento");
      $("#tbl_departamento_id").focus();
      return;
    }
    const $mun = $("#tbl_municipio_id");
    if (!$mun[0] || !$mun[0].options || $mun[0].options.length === 0) {
      UTIL.mostrarMensajeValidacion("Cargando municipios… intenta de nuevo en un momento");
      return;
    }
    if (!$mun.val() || $mun.val() === "Seleccione") {
      UTIL.mostrarMensajeValidacion("Seleccione el municipio");
      $mun.focus();
      return;
    }
    if (!$("#entidad").val() || $("#entidad").val() === "Seleccione") {
      UTIL.mostrarMensajeValidacion("Seleccione el tipo de visita");
      $("#entidad").focus();
      return;
    }

    if (!$("#tbl_secretarias_id").val() || $("#tbl_secretarias_id").val() === "Seleccione") {
      UTIL.mostrarMensajeValidacion("Seleccione la secretaría o dependencia");
      $("#tbl_secretarias_id").focus();
      return;
    }

    if (!$("#beneficiario").val() || $("#beneficiario").val() === "Seleccione") {
      UTIL.mostrarMensajeValidacion("Seleccione el estado");
      $("#beneficiario").focus();
      return;
    }

    if (!$("#observaciones").val().trim()) {
      UTIL.mostrarMensajeValidacion("Ingrese la descripción del hecho");
      $("#observaciones").focus();
      return;
    }
    if (!$("#compromisos").val().trim()) {
      UTIL.mostrarMensajeValidacion("Ingrese las acciones tomadas");
      $("#compromisos").focus();
      return;
    }
    if (!$("#respuesta").val().trim()) {
      UTIL.mostrarMensajeValidacion("Ingrese la respuesta al compromiso");
      $("#respuesta").focus();
      return;
    }

    VISITAS.savedata();
  },

  savedata: function () {

  const $btn = $("#btnGuardar, #guardaVisita"); // usa el id real de tu botón
  $btn.prop("disabled", true);

  q = {};
  q.op  = $("#id").val() ? "pms_update_visita" : "pms_save_visita";
  q.id  = $("#id").val() || "";

  // === Campos de tbl_visitas ===
  q.date               = $("#date").val();              
  q.tipo               = $("#tipo").val();
  q.entidad            = $("#entidad").val();
  q.cargo              = $("#cargo").val();
  q.beneficiario       = $("#beneficiario").val();
  q.provincia          = $("#subregion").val();
  q.observaciones      = $("#observaciones").val();
  q.compromisos        = $("#compromisos").val();
  q.compromisopac      = $("#compromisopac").val();
  q.respuesta          = $("#respuesta").val();
  q.tbl_secretarias_id = $("#tbl_secretarias_id").val();
  q.tbl_departamento_id= $("#tbl_departamento_id").val();
  q.tbl_municipio_id   = $("#tbl_municipio_id").val();

  UTIL.cursorBusy();

  $.ajax({
    data: q,
    type: "POST",
    dataType: "json",
    url: "admin/ajax/rqst.php",
    timeout: 30000,
    success: function (data) {
      try {
        if (data && data.output && data.output.valid) {
          // Limpia y notifica
          if (document.getElementById("formusuarios")) {
            UTIL.clearForm("formusuarios");
          }
  
          Swal.fire({
            icon: "success",
            title: "¡Guardado!",
            text: "Información guardada correctamente ",
            confirmButtonColor: "#28a745",
          }).then(() => {

            window.location = "cuadro_control_visitas.php";
          });
        } else {
          const msg = data?.output?.response?.content || "Ha ocurrido un error.";
          Swal.fire({ icon: "error", title: "Error", text: msg });
        }
      } catch (e) {
        console.error("Error en success:", e);
        Swal.fire({ icon: "error", title: "Error", text: "Error al procesar la respuesta." });
      }
    },
    error: function (xhr, status) {
      const msg = (status === "timeout") ? "La solicitud tardó demasiado." : "No se pudo conectar con el servidor.";
      Swal.fire({ icon: "error", title: "Error de red", text: msg });
    },
    complete: function () {
      UTIL.cursorNormal();
      $btn.prop("disabled", false);
    }
  });
}
,
};

// Conmutador (si lo usas): ajustado a #tipo
$("#tipo").on("change", function () {
  var tipo = $(this).val();
  if (tipo === "Visita") {
    $(".campo-visita").show();
    $(".campo-compromiso").hide();
  } else if (tipo === "Compromiso") {
    $(".campo-visita").hide();
    $(".campo-compromiso").show();
  } else {
    $(".campo-visita, .campo-compromiso").hide();
  }
});
$("#tipo").trigger("change");

// Nota: Se eliminó el manejo de #img / #guardaVisita porque tu subida es por iframe upload.php