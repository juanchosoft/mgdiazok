$(document).on('ready', init);
var q;

function init() {
    q = {};
}

var return_page = 'reuniones.php';
var REUNIONES = {
    editData: function(id) {
        q = {};
        q.op = "spi_reunionget";
        q.id = id;
        UTIL.callAjaxRqstPOST(q, this.editDataHandler);
    },
    editDataHandler: function(data) {
        UTIL.cursorNormal();
        if (data.output.valid) {
            var res = data.output.response[0];
            $("#id").val(res.id);
            ("#tbl_candidato_id").val(res.tbl_candidato_id);
            $("#date").val(res.date);
            $("#tipo").val(res.tipo);
            $("#cantidad").val(res.cantidad);
            $("#temas").val(res.temas);    
             $("#observaciones").val(res.observaciones);
            $("#tbl_departamento_id").val(res.tbl_departamento_id).trigger('change');
            setTimeout(function() {
                $("#tbl_municipio_id").val(res.tbl_municipio_id).trigger('change');
            }, 1500);

       


        } else {
            UTIL.mostrarMensajeError(data.output.response.content);
        }
    },
    validateData: function() {
        var bValid = true;
        var msj = "Falta ingresar información obligatoria, marcada con asterisco.";
        if (
            $("#tbl_departamento_id").val() == "seleccione" ||
            $("#tbl_municipio_id").val() == "seleccione" ||     
            $("#tipo").val() == "" ||
            $("#cantidad").val() == "" 
    
        ) 
        {
            UTIL.mostrarMensajeValidacion(msj);
            bValid = false;
            return;
        }else{
            REUNIONES.savedata();
        }

        
    },
    
    savedata() {
        q = {};
        q.op = "reunionsave";
        q.id = $("#id").val();
        q.date = $("#date").val();
        q.tipo = $("#tipo").val();
        q.cantidad = $("#cantidad").val();
        q.temas = $("#temas").val();
        q.tbl_candidato_id = $("#tbl_candidato_id").val();         
        q.tipo = $("#tipo").val();       
        q.observaciones = $("#observaciones").val();       
        q.tbl_departamento_id = $("#tbl_departamento_id").val();
        q.tbl_municipio_id = $("#tbl_municipio_id").val(); 
        UTIL.callAjaxRqstPOST(q, REUNIONES.savedatahandler);
    },
    savedatahandler: function(data) {
        UTIL.cursorNormal();
        if (data.output.valid) {
            UTIL.mostrarMensajeExitoso('Información guardada correctamente');
            setTimeout(function() {
                window.location = return_page;
            }, 1000);
        } else {
            UTIL.mostrarMensajeError(data.output.response.content);
        }
    },

};