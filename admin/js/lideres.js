$(document).on("ready", init);

var q = {};
var return_page = "lideres.php";

function init() {
  q = {};

  $("#tbl_municipio_id").on("change", onMunicipioChange);
  $("#tbl_comuna_id").on("change", onComunaChange);
  $("#fecha_nacimiento").on("change", function () {
  $("#fecha_nacimiento_hidden").val(this.value);
});

}

var LIDERES = {
  editData: function (id) {
    q = { op: "pms_liderget", id };
    UTIL.callAjaxRqstPOST(q, this.editDataHandler);
  },

editDataHandler: function (data) {
  UTIL.cursorNormal();

  if (!data.output.valid) {
    UTIL.mostrarMensajeError(data.output.response.content);
    return;
  }

  const r = data.output.response[0];

  $("#id").val(r.id);
  $("#nombre").val(r.nombre);
  $("#telefono").val(r.telefono);
  $("#email").val(r.email);
  $("#profesion").val(r.profesion);
  $("#contratista").val(r.contratista);
  $("#identificacion_tipo").val(r.identificacion_tipo);
  $("#identificacion_num").val(r.identificacion_num);
  $("#habilitado").val(r.habilitado);
  $("#observaciones").val(r.observaciones);
  $("#fecha_nacimiento").val(r.fecha_nacimiento);

  $("#tbl_secretarias_id").val(r.tbl_secretarias_id);
  $("#tbl_departamento_id").val(r.tbl_departamento_id).trigger("change");

  setTimeout(() => {
    $("#tbl_municipio_id").val(r.tbl_municipio_id).trigger("change");
  }, 600);

  if (r.tbl_comuna_id) {
    setTimeout(() => {
      $("#tbl_comuna_id").val(r.tbl_comuna_id).trigger("change");
    }, 1200);
  }

  if (r.tbl_barrio_id) {
    setTimeout(() => {
      $("#tbl_barrio_id").val(r.tbl_barrio_id);
    }, 1800);
  }
},


validateData: function () {
  if (
    !$("#tbl_departamento_id").val() ||
    !$("#tbl_municipio_id").val() ||
    !$("#tbl_secretarias_id").val() ||
    !$("#nombre").val() ||
    !$("#telefono").val() ||
    !$("#identificacion_tipo").val() ||
    !$("#identificacion_num").val() ||
    !$("#habilitado").val()
  ) {
    UTIL.mostrarMensajeValidacion(
      "Falta ingresar información obligatoria, marcada con asterisco."
    );
    return;
  }

  LIDERES.savedata();
},

savedata: function () {
  q = {
    op: "pms_lidersave",
    id: $("#id").val() || null,

    nombre: $("#nombre").val(),
    telefono: $("#telefono").val(),
    email: $("#email").val() || null,
    profesion: $("#profesion").val() || null,
    contratista: $("#contratista").val() || null,

    identificacion_tipo: $("#identificacion_tipo").val(),
    identificacion_num: $("#identificacion_num").val(),

    tbl_secretarias_id: $("#tbl_secretarias_id").val(),
    tbl_departamento_id: $("#tbl_departamento_id").val(),
    tbl_municipio_id: $("#tbl_municipio_id").val(),
    tbl_comuna_id: $("#tbl_comuna_id").val() || null,
    tbl_barrio_id: $("#tbl_barrio_id").val() || null,

    fecha_nacimiento: $("#fecha_nacimiento").val() || null,
    habilitado: $("#habilitado").val(),
    observaciones: $("#observaciones").val() || null,
    senado: $("#senado").val(),
    camara: $("#camara").val()
  };

  UTIL.callAjaxRqstPOST(q, LIDERES.savedatahandler);
},


  savedatahandler: function (data) {
    UTIL.cursorNormal();

    if (!data.output.valid) {
      UTIL.mostrarMensajeError(data.output.response.content);
      return;
    }

    UTIL.mostrarMensajeExitoso("Información guardada correctamente");
    setTimeout(function () {
      window.location = return_page;
    }, 1000);
  },
};

function onMunicipioChange() {
  var dep = $("#tbl_departamento_id").val();
  var mun = $("#tbl_municipio_id").val();

  resetComunaBarrio();

  if (dep == 68 && mun == 843) {
    cargarComunas(mun);
  }
}

function onComunaChange() {
  var comunaId = $("#tbl_comuna_id").val();

  $("#wrap-barrio").addClass("d-none");
  $("#tbl_barrio_id").html('<option value="">Seleccione barrio</option>');

  if (comunaId) {
    cargarBarrios(comunaId);
  }
}

function resetComunaBarrio() {
  $("#wrap-comuna").addClass("d-none");
  $("#wrap-barrio").addClass("d-none");

  $("#tbl_comuna_id").html('<option value="">Seleccione comuna</option>');
  $("#tbl_barrio_id").html('<option value="">Seleccione barrio</option>');
}

function cargarComunas(municipioId) {
  q = { op: "getComunasByMunicipio", municipio: municipioId };

  UTIL.callAjaxRqstPOST(q, function (data) {
    if (!data.output.valid) return;

    var html = '<option value="">Seleccione comuna</option>';

    data.output.response.forEach(function (c) {
      html += `<option value="${c.id}">${c.comuna}</option>`;
    });

    $("#tbl_comuna_id").html(html);
    $("#wrap-comuna").removeClass("d-none");
  });
}

function cargarBarrios(comunaId) {
  q = { op: "getBarriosByComuna", comuna: comunaId };

  UTIL.callAjaxRqstPOST(q, function (data) {
    if (!data.output.valid) return;

    var html = '<option value="">Seleccione barrio</option>';

    data.output.response.forEach(function (b) {
      html += `<option value="${b.id}">${b.barrio}</option>`;
    });

    $("#tbl_barrio_id").html(html);
    $("#wrap-barrio").removeClass("d-none");
  });
}

