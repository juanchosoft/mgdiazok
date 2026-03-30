$(document).on('ready', init);
var q;

function init() {
    q = {};
}

var ESTADO = {
    getFactores: function() {
        q = {};
        q.op = "getfactoresbymunicNUEVO";
        // q.op = "getfactoresbymunicVersion2022";
        q.codigo_departamento = $("#tbl_departamento_id").val();
        q.codigo_muncipio = $("#tbl_municipio_id").val();
        var options = q;
        UTIL.cursorBusy();
        $.ajax({
            data: q,
            type: "POST",
            dataType: "json",
            url: "admin/ajax/rqst.php",
            success: function(data) {
                q = {};
                UTIL.cursorNormal();
                if (data.output.valid) {
                    var puntaje = data.output.puntaje;
                    var color = data.output.color;
                    var brigada = data.output.brigada;
                    var batallon = data.output.batallon;

                    $("#brigada").empty().append(brigada);
                    $("#batallon").empty().append(batallon);

                    /**================================================================================================
                     * !                                        PUNTAJES Y COLOR
                     *================================================================================================**/
                    // $("#puntajeSpan").empty().append(puntaje);
                    $("#colorSpan").empty().append(color);

                    document.getElementById("divPuntaje").style.backgroundColor = color;

                    var urlSelect = $("#tbl_municipio_id option:selected").data("mapa");

                    if (typeof urlSelect != "undefined" && urlSelect != "") {
                        $.post("admin/mapa-veredas/get_mapa.php", { url: urlSelect, color, options }, function(response, textStatus, xhr) {
                            $("#mapaDataBody").html(response);
                            setTimeout(function() {
                                $("img").each(function(index, el) {
                                    $(this).attr("data-bs-toggle", "tooltip");
                                    $(this).attr("data-bs-placement", "left");
                                    tooltip = new bootstrap.Tooltip($(this)[0], {})
                                });
                            }, 2000);
                        });
                    } else {
                        $("#mapaDataBody").html("<h2 class='text-center text-danger'> NO SE REGISTRA MAPA  </h2>");
                    }


                    /**================================================================================================
                     * !            RESULTADOS FINALES DE LOS FACTORES
                     *================================================================================================**/
                    var resultadoFinalArmado = data.output.armadoResultadoFinal;
                    var tableArmadoResultadoFinal = "";
                    for (var j in resultadoFinalArmado) {
                        if (resultadoFinalArmado[j].actual > 0) {
                            tableArmadoResultadoFinal += "<tr>";
                            tableArmadoResultadoFinal +=
                                '<td class="text-primary">' +
                                resultadoFinalArmado[j].nombre +
                                "</td>";
                            tableArmadoResultadoFinal +=
                                '<td class="text-primary">' +
                                resultadoFinalArmado[j].frente +
                                "</td>";
                            /*                                                      tableArmadoResultadoFinal +=
                                                                                    '<td class="text-primary">' +
                                                                                    resultadoFinalArmado[j].anterior +
                                                                                    "</td>"; */
                            tableArmadoResultadoFinal +=
                                '<td class="text-primary">' +
                                resultadoFinalArmado[j].actual +
                                "</td>";
                            tableArmadoResultadoFinal += "</tr>";
                        }
                    }
                    $("#tbodyConsolidadoArmadoFINAL")
                        .empty()
                        .append(tableArmadoResultadoFinal);

                    var resultadoFinalSocial = data.output.socialResultadoFinal;
                    var tableSocialResultadoFinal = "";
                    for (var j in resultadoFinalSocial) {
                        if (resultadoFinalSocial[j].actual > 0) {
                            tableSocialResultadoFinal += "<tr>";
                            tableSocialResultadoFinal +=
                                '<td class="text-primary">' +
                                resultadoFinalSocial[j].tipo +
                                "</td>";
                            /*                                                     tableSocialResultadoFinal +=
                                                                                    '<td class="text-primary">' +
                                                                                    resultadoFinalSocial[j].anterior +
                                                                                    "</td>";  */
                            tableSocialResultadoFinal +=
                                '<td class="text-primary">' +
                                resultadoFinalSocial[j].actual +
                                "</td>";

                            tableSocialResultadoFinal += "</tr>";
                        }
                    }
                    $("#tbodyConsolidadoSocialFINAL")
                        .empty()
                        .append(tableSocialResultadoFinal);

                    var resultadoFinalEconomico = data.output.economicoResultadoFinal;
                    var tableEconomicoResultadoFinal = "";
                    for (var j in resultadoFinalEconomico) {
                        if (resultadoFinalEconomico[j].actual > 0) {
                            tableEconomicoResultadoFinal += "<tr>";
                            tableEconomicoResultadoFinal +=
                                '<td class="text-primary">' +
                                resultadoFinalEconomico[j].tipo +
                                "</td>";
                            /*                                                      tableEconomicoResultadoFinal +=
                                                                                    '<td class="text-primary">' +
                                                                                    resultadoFinalEconomico[j].anterior +
                                                                                    "</td>";  */
                            tableEconomicoResultadoFinal +=
                                '<td class="text-primary">' +
                                resultadoFinalEconomico[j].actual +
                                "</td>";
                            tableEconomicoResultadoFinal += "</tr>";
                        }
                    }
                    $("#tbodyConsolidadoEconFINAL")
                        .empty()
                        .append(tableEconomicoResultadoFinal);
                    /**================================================================================================
                     * !           FIN RESULTADOS FINALES DE LOS FACTORES
                     *================================================================================================**/

                } else {
                    UTIL.mostrarMensajeError(data.output.response.content);
                    $("#tbodyConsolidadoArmadoFINAL").empty().append("");
                    $("#tbodyConsolidadoSocialFINAL").empty().append("");
                    $("#tbodyConsolidadoEconFINAL").empty().append("");
                }
            },
        });
    }
};

/**
 * Evento para direccionarlo a estado de la vereda con su puntaje e información
 */
$("body").on('click', ".veredaMun", function(event) {
    var dept = $(this).data("dept");
    var mun = $(this).data("mun");
    var vereda = $(this).data("id");

    location.href = "estado_vereda.php?mun=" + mun + "&vereda=" + vereda + "&dep=" + dept;
});