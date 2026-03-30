$(function () {
  initusuario();
});

var q = {};
var return_page = 'usuarios.php';

function initusuario() {
  q = {};
}

/** Helpers */
function getVal(sel) {
  return $.trim($(sel).val() || "");
}
function setBusy(on) {
  if (on) UTIL.cursorBusy();
  else UTIL.cursorNormal();
}
function isMD5(v) {
  return /^[a-f0-9]{32}$/i.test(v);
}
function md5IfNeeded(v) {
  return isMD5(v) ? v : hex_md5(v);
}

var USUARIO = {

  editData: function (id) {
    q = { op: "pms_usrget", id: id };
    UTIL.callAjaxRqstPOST(q, USUARIO.editDataHandler);
  },

  editDataHandler: function (data) {
    UTIL.cursorNormal();

    if (!data?.output?.valid) {
      UTIL.mostrarMensajeError(data?.output?.response?.content || "No se pudo cargar el usuario.");
      return;
    }

    var res = data.output.response[0];

    $("#id").val(res.id);
    $("#tbl_departamento_id").val(res.tbl_departamento_id);
    $("#nombre").val(res.nombre);
    $("#nickname").val(res.nickname).data("original", res.nickname);
    $("#nickname2").val(res.nickname);

    // En edición NO se carga password
    $("#hashpass").val("");
    $("#hashpass1").val("");

    $("#tipo").val(res.tipo);
    $("#habilitado").val(res.habilitado);

    // Municipio: esperar a que el select tenga opciones
    var muniId = res.tbl_municipio_id;

    $("#tbl_departamento_id").trigger("change");

    var tries = 0;
    var timer = setInterval(function () {
      tries++;
      var $muni = $("#tbl_municipio_id");
      if ($muni.find("option").length > 1 || tries >= 20) {
        clearInterval(timer);
        $muni.val(muniId).trigger("change");
      }
    }, 150);
  },

  validateData: function () {
    var nombre = getVal("#nombre");
    var nickname = getVal("#nickname");
    var tipo = getVal("#tipo");
    var id = getVal("#id");
    var pass = getVal("#hashpass");
    var pass2 = getVal("#hashpass1");

    if (nombre === "" || nickname === "" || tipo === "") {
      UTIL.mostrarMensajeValidacion("Falta ingresar información obligatoria, marcada con asterisco.");
      return;
    }

    if (nickname !== "" && !UTIL.isEmail(nickname)) {
      UTIL.mostrarMensajeValidacion("El nombre de usuario debe ser un email válido.");
      return;
    }

    // Password:
    // - creación: obligatorio
    // - edición: opcional, pero si escribe, debe coincidir
    if (id === "") {
      if (pass === "") { UTIL.mostrarMensajeValidacion("Ingrese su contraseña"); return; }
      if (pass2 === "") { UTIL.mostrarMensajeValidacion("Debe confirmar su contraseña"); return; }
      if (pass !== pass2) { UTIL.mostrarMensajeError("Las contraseñas no coinciden."); return; }
    } else {
      if (pass !== "" || pass2 !== "") {
        if (pass === "" || pass2 === "") {
          UTIL.mostrarMensajeValidacion("Si vas a cambiar la contraseña, debes ingresar y confirmar.");
          return;
        }
        if (pass !== pass2) {
          UTIL.mostrarMensajeError("Las contraseñas no coinciden.");
          return;
        }
      }
    }

    USUARIO.savedata();
  },

  savedata: function () {
    var id = getVal("#id");
    var nickname = getVal("#nickname");
    var nicknameOriginal = ($("#nickname").data("original") || "").toString();

    // Validar disponibilidad nickname:
    // - creación: siempre
    // - edición: solo si cambió el email
    var mustCheckNickname = (id === "") || (nickname !== nicknameOriginal);

    if (!mustCheckNickname) {
      USUARIO.sendDataSave();
      return;
    }

    var check = { op: "pms_usravailable", nickname: nickname, id: id === "" ? 0 : id };

    setBusy(true);
    $.ajax({
      data: check,
      type: "GET",
      dataType: "json",
      url: "admin/ajax/rqst.php",
      success: function (data) {
        setBusy(false);
        if (data?.output?.valid) {
          USUARIO.sendDataSave();
        } else {
          UTIL.mostrarMensajeError("El usuario con el correo <b>" + nickname + "</b> ya existe.");
        }
      },
      error: function () {
        setBusy(false);
        UTIL.mostrarMensajeError("Error consultando disponibilidad del usuario. Verifica el servidor.");
      }
    });
  },

  sendDataSave: function () {
    var id = getVal("#id");
    var pass = getVal("#hashpass");
    var pass2 = getVal("#hashpass1");

    q = {};
    q.op = "pms_usrsave";
    q.id = id;
    q.nombre = getVal("#nombre");
    q.nickname = getVal("#nickname");
    q.nickname2 = getVal("#nickname2");
    q.habilitado = $("#habilitado").val();
    q.tipo = $("#tipo").val();

    q.tbl_departamento_id = $("#tbl_departamento_id").val() || UTIL.getDepartamentoPrincipal();
    q.tbl_municipio_id = $("#tbl_municipio_id").val();

    // ✅ Si el usuario escribió contraseña (creación o edición), se envía hasheada
    if (pass !== "" || pass2 !== "") {
      // ya se validó en validateData, pero por seguridad:
      if (pass === "" || pass2 === "") {
        UTIL.mostrarMensajeValidacion("Si vas a cambiar la contraseña, debes ingresar y confirmar.");
        return;
      }
      if (pass !== pass2) {
        UTIL.mostrarMensajeError("Las contraseñas no coinciden.");
        return;
      }

      q.hashpass  = md5IfNeeded(pass);
      q.hashpass1 = md5IfNeeded(pass2);
      q.change_password = 1; // 👈 para que el backend haga UPDATE de password en edición
    }

    UTIL.callAjaxRqstPOST(q, USUARIO.savedatahandler);
  },

  savedatahandler: function (data) {
    UTIL.cursorNormal();
    if (data?.output?.valid) {
      UTIL.mostrarMensajeExitoso("Información guardada correctamente");
      setTimeout(function () {
        window.location = return_page;
      }, 1000);
    } else {
      UTIL.mostrarMensajeError(data?.output?.response?.content || "No se pudo guardar la información.");
    }
  }
};

// ✅ FUERA del objeto (así no rompe el JS)
function togglePassword(fieldId, btn) {
  const input = document.getElementById(fieldId);
  const icon = btn?.querySelector('i');
  if (!input) return;

  if (input.type === "password") {
    input.type = "text";
    icon?.classList.remove('fa-eye');
    icon?.classList.add('fa-eye-slash');
  } else {
    input.type = "password";
    icon?.classList.remove('fa-eye-slash');
    icon?.classList.add('fa-eye');
  }
}
