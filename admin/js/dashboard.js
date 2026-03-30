$(document).on("ready", initDashboard);

function initDashboard() {}
/**
 * Función para configurar y mostrar el gráfico de dona.
 * Asume que 'chartDonutA' es el ID de tu elemento canvas.
 *
 * @param {string} canvasId ID del elemento canvas.
 * @param {string} title Título del gráfico.
 * @param {Array<string>} labels Etiquetas para las secciones del gráfico (e.g., "Verde").
 * @param {Array<number>} data Valores numéricos para cada sección (porcentaje).
 * @param {Array<string>} colors Colores hexadecimales para cada sección.
 */
function opcionesDonut(canvasId, title, labels, data, colors) {
  const options = {
    series: data,
    chart: { type: "donut", height: 270 },
    labels: labels,
    colors: colors,
    legend: { position: "bottom" },
    title: {
      text: title,
      align: "center",
      style: { fontSize: "14px" },
    },
  };
  const chart = new ApexCharts(document.querySelector("#" + canvasId), options);
  chart.render();
}

/**
 * Realiza una llamada AJAX para obtener los datos del dashboard y los procesa para el gráfico.
 */
function loadChartData() {
  q = {};
  q.op = "getInformacionDashboardGraficos";
  q.codigo = $("#codigoDepartamentoSeleccionado").val();
  UTIL.cursorBusy();
  $.ajax({
    data: q,
    type: "GET",
    dataType: "json",
    url: "admin/ajax/rqst.php",
    success: function (data) {
      q = {};
      UTIL.cursorNormal();
      if (data.output.valid) {
        if (data.output.valid && data.output.response) {
          const chartDataLideres = data.output.response["lideres"];
          const chartDataCandidatos = data.output.response["candidatos"];
          const chartDataReuniones = data.output.response["reuniones"];

          const labelsLideres = [];
          const percentagesLideres = [];
          const colorsLideres = [];

          const labelsCandidatos = [];
          const percentagesCandidatos = [];
          const colorsCandidatos = [];

          const labelsReuniones = [];
          const percentagesReuniones = [];
          const colorsReuniones = [];

          // Lideres
          chartDataLideres.forEach((item) => {
            labelsLideres.push(item.label + " (" + item.desc + ")");
            percentagesLideres.push(item.percentage);
            colorsLideres.push(item.hex);
          });

          // Llamar a la función del gráfico con los datos procesados
          opcionesDonut(
            "chartDonutA",
            "Porcentaje de municipios según rango de líderes",
            labelsLideres,
            percentagesLideres,
            colorsLideres
          );

          // Candidatos
          chartDataCandidatos.forEach((item) => {
            labelsCandidatos.push(item.label + " (" + item.desc + ")");
            percentagesCandidatos.push(item.percentage);
            colorsCandidatos.push(item.hex);
          });

          // Llamar a la función del gráfico con los datos procesados
          opcionesDonut(
            "chartDonutB",
            "Porcentaje de candidatos",
            labelsCandidatos,
            percentagesCandidatos,
            colorsCandidatos
          );

          // Reuniones
          chartDataReuniones.forEach((item) => {
            labelsReuniones.push(item.label + " (" + item.desc + ")");
            percentagesReuniones.push(item.percentage);
            colorsReuniones.push(item.hex);
          });

          // Llamar a la función del gráfico con los datos procesados
          opcionesDonut(
            "chartDonutC",
            "Porcentaje de reuniones de candidatos",
            labelsReuniones,
            percentagesReuniones,
            colorsReuniones
          );
        } else {
          UTIL.mostrarMensajeError(
            "No se pudieron cargar los datos del gráfico."
          );
        }
      }
    },
  });
}
