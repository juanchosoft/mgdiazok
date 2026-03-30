/**
 * Script para el Mapa Nacional de Líderes
 * Maneja la interactividad del mapa, gráficas y estadísticas
 */

$(document).ready(function() {

  // Objeto para almacenar los datos de todos los departamentos
  let datosNacionales = {};
  let totalNacionalSenado = 0;
  let totalNacionalCamara = 0;
  let totalDepartamentosConDatos = 0;
  let filtroActual = 'todos'; // Filtro actual: 'todos', 'senado', 'camara'
  let top5ChartInstance = null; // Instancia del gráfico Top 5

  /**
   * Inicializar datos del mapa
   */
  function inicializarDatos() {
    $('.mapaClick').each(function() {
      const codigo = $(this).data('codigo');
      const nombre = $(this).data('nombre');
      const total = parseInt($(this).data('total')) || 0;
      const senado = parseInt($(this).data('senado')) || 0;
      const camara = parseInt($(this).data('camara')) || 0;
      const lideres = parseInt($(this).data('lideres')) || 0;
      datosNacionales[codigo] = {
        nombre,
        total,
        lideres,
        senado,
        camara
      };


      totalNacionalSenado += senado;
      totalNacionalCamara += camara;
      if (total > 0) totalDepartamentosConDatos++;
    });

    // Actualizar KPIs superiores y labels de filtro
    $('#totalSenado').text(totalNacionalSenado.toLocaleString());
    $('#totalCamara').text(totalNacionalCamara.toLocaleString());
    $('#totalDepartamentos').text(totalDepartamentosConDatos);

    // Actualizar labels en los botones de filtro
    $('#totalSenadoLabel').text(totalNacionalSenado.toLocaleString() + ' líderes');
    $('#totalCamaraLabel').text(totalNacionalCamara.toLocaleString() + ' líderes');

    // Generar Top 5
    generarTop5();
    const totalNacional = totalNacionalSenado + totalNacionalCamara;

  renderKpiRadial(
    '#chartTotalNacional',
    TOTAL_NACIONAL_COLABORADORES,
    'Total Nacional',
    '#198754'
  );

  renderKpiRadial(
    '#chartSenado',
    totalNacionalSenado,
    'Senado',
    '#ffc107'
  );

  renderKpiRadial(
    '#chartCamara',
    totalNacionalCamara,
    'Cámara',
    '#dc3545'
  );

  renderKpiRadial(
    '#chartDepartamentos',
    totalDepartamentosConDatos,
    'Departamentos',
    '#0d6efd'
  );
  }

  /**
   * Función para obtener color según cantidad de líderes
   */
  function obtenerColorPorCantidad(total) {
    if (total == 0) return "#ffffff";    // gris/morado claro - sin datos
    if (total <= 50) return "#dc3545";     // rojo - Bajo (1-50)
    if (total <= 100) return "#ffc107";    // amarillo - Medio (51-100)
    if (total <= 150) return "#0d6efd";    // azul - Alto (101-150)
    return "#198754";                      // verde - Muy alto (151+)
  }

  /**
   * Aplicar filtro al mapa (repintar según filtro seleccionado)
   */
  function aplicarFiltroMapa(filtro) {
    filtroActual = filtro;

    $('.mapaClick').each(function() {
      const senado = parseInt($(this).data('senado')) || 0;
      const camara = parseInt($(this).data('camara')) || 0;
      const total = parseInt($(this).data('total')) || 0;

      let valorFiltrado = total;
      if (filtro === 'senado') {
        valorFiltrado = senado;
      } else if (filtro === 'camara') {
        valorFiltrado = camara;
      }

      // Obtener nuevo color según el valor filtrado
      const nuevoColor = obtenerColorPorCantidad(valorFiltrado);

      // Aplicar nuevo color al path del SVG
      $(this).attr('fill', nuevoColor);
    });

    // Actualizar Top 5 con el nuevo filtro
    generarTop5(filtro);
  }
let chartSenadoInstance = null;

function renderGraficoTotalSenado() {

  if (chartSenadoInstance) {
    chartSenadoInstance.destroy();
  }

  const options = {
    series: [totalNacionalSenado],
    chart: {
      type: 'radialBar',
      height: 180,
      sparkline: { enabled: true }
    },
    plotOptions: {
      radialBar: {
        startAngle: -90,
        endAngle: 90,
        hollow: {
          size: '65%'
        },
        track: {
          background: '#eee'
        },
        dataLabels: {
          name: {
            show: true,
            offsetY: 28,
            fontSize: '13px',
            fontWeight: 600
          },
          value: {
            show: true,
            offsetY: -10,
            fontSize: '28px',
            fontWeight: 800,
            formatter: val => val.toLocaleString()
          }
        }
      }
    },
    labels: ['Senado'],
    colors: ['#ffc107']
  };

  chartSenadoInstance = new ApexCharts(
    document.querySelector('#chartSenado'),
    options
  );

  chartSenadoInstance.render();
}
const kpiCharts = {};

function renderKpiRadial(selector, value, label, color) {

  if (kpiCharts[selector]) {
    kpiCharts[selector].destroy();
  }

  const options = {
    series: [value],
    chart: {
      type: 'radialBar',
      height: 180,
      sparkline: { enabled: true }
    },
    plotOptions: {
      radialBar: {
        startAngle: -90,
        endAngle: 90,
        hollow: {
          size: '65%'
        },
        track: {
          background: '#eee'
        },
        dataLabels: {
          name: {
            show: true,
            offsetY: 26,
            fontSize: '13px',
            fontWeight: 600
          },
          value: {
            show: true,
            offsetY: -10,
            fontSize: '28px',
            fontWeight: 800,
            formatter: val => val.toLocaleString()
          }
        }
      }
    },
    labels: [label],
    colors: [color]
  };

  kpiCharts[selector] = new ApexCharts(
    document.querySelector(selector),
    options
  );

  kpiCharts[selector].render();
}


  /**
   * Generar gráfica del Top 5 departamentos
   */
  function generarTop5(filtro = 'todos') {
    // Destruir gráfica anterior si existe
    if (top5ChartInstance) {
      top5ChartInstance.destroy();
    }

    // Convertir objeto a array y ordenar según filtro
    let arrayDepartamentos = Object.values(datosNacionales);

    if (filtro === 'senado') {
      arrayDepartamentos = arrayDepartamentos
        .sort((a, b) => b.senado - a.senado)
        .slice(0, 5);
    } else if (filtro === 'camara') {
      arrayDepartamentos = arrayDepartamentos
        .sort((a, b) => b.camara - a.camara)
        .slice(0, 5);
    } else {
      arrayDepartamentos = arrayDepartamentos
        .sort((a, b) => b.total - a.total)
        .slice(0, 5);
    }

    const nombres = arrayDepartamentos.map(d => d.nombre);
    const senado = arrayDepartamentos.map(d => d.senado);
    const camara = arrayDepartamentos.map(d => d.camara);

    const options = {
      series: [{
        name: 'Senado',
        data: senado
      }, {
        name: 'Cámara',
        data: camara
      }],
      chart: {
        type: 'bar',
        height: 350,
        stacked: true,
        toolbar: {
          show: false
        }
      },
      plotOptions: {
        bar: {
          horizontal: false,
          borderRadius: 8,
          dataLabels: {
            total: {
              enabled: true,
              style: {
                fontSize: '13px',
                fontWeight: 900
              }
            }
          }
        },
      },
      colors: ['#3328a7ff', '#ffc107'],
      xaxis: {
        categories: nombres,
        labels: {
          style: {
            fontSize: '11px'
          }
        }
      },
      yaxis: {
        title: {
          text: 'Cantidad de Líderes'
        }
      },
      legend: {
        position: 'top',
        horizontalAlign: 'center'
      },
      fill: {
        opacity: 1
      },
      dataLabels: {
        enabled: false
      },
      tooltip: {
        y: {
          formatter: function (val) {
            return val + " líderes"
          }
        }
      }
    };

    top5ChartInstance = new ApexCharts(document.querySelector("#top5Departamentos"), options);
    top5ChartInstance.render();
  }

  /**
   * Mostrar resultados del departamento seleccionado en modal
   */
  function mostrarResultadosDepartamento(codigo, nombre, total, lideres, senado, camara)
 {
    // Ocultar mano animada al hacer primer clic
    $('#fingerClick').addClass('hide-finger');

    // Actualizar nombre del modal
    $('#modalDepartamentoLabel').text(nombre.toUpperCase());

    // Actualizar tarjetas del modal
    $('#modalDepTotal').text(total.toLocaleString());
    $('#modalDepSenado').text(senado.toLocaleString());
    $('#modalDepCamara').text(camara.toLocaleString());
$('#modalDepLideres').text(lideres.toLocaleString());

const porcentajeLideres = total > 0
  ? ((lideres / total) * 100).toFixed(1)
  : 0;

$('#modalProgressLideres').css('width', porcentajeLideres + '%');

    // Calcular porcentajes para las barras de progreso
    const porcentajeSenado = total > 0 ? ((senado / total) * 100).toFixed(1) : 0;
    const porcentajeCamara = total > 0 ? ((camara / total) * 100).toFixed(1) : 0;

    // Actualizar porcentajes de texto
    $('#modalPorcentajeSenado').text(porcentajeSenado + '%');
    $('#modalPorcentajeCamara').text(porcentajeCamara + '%');

    // Actualizar barras de progreso
    $('#modalProgressSenado').css('width', porcentajeSenado + '%');
    $('#modalProgressCamara').css('width', porcentajeCamara + '%');

    // Calcular porcentaje nacional
    const totalNacional = totalNacionalSenado + totalNacionalCamara;
    const porcentajeNacional = totalNacional > 0 ? ((total / totalNacional) * 100).toFixed(2) : 0;

    // Actualizar porcentaje nacional
    $('#modalPorcentajeNacional').text(porcentajeNacional + '%');
    $('#modalProgressNacional').css('width', porcentajeNacional + '%');

    // Mostrar el modal
    const modal = new bootstrap.Modal(document.getElementById('modalDepartamento'));
    modal.show();
  }

  /**
   * Renderizar gráfica de distribución (Donut Chart) en modal
   */
  function renderGraficaDistribucionModal(senado, camara) {
    // Destruir gráfica anterior si existe
    const contenedor = document.querySelector("#modalGraficaDistribucion");
    if (contenedor._echarts_instance_) {
      contenedor._echarts_instance_.dispose();
    }

    const chart = echarts.init(contenedor);

    const option = {
      tooltip: {
        trigger: "item",
        formatter: "{b}: {c} ({d}%)",
      },
      legend: {
        orient: "horizontal",
        bottom: "0%",
        left: "center",
      },
      color: ["#3328a7ff", "#ffc107"],
      series: [
        {
          name: "Distribución",
          type: "pie",
          radius: ["40%", "70%"],
          avoidLabelOverlap: false,
          itemStyle: {
            borderRadius: 10,
            borderColor: "#fff",
            borderWidth: 2,
          },
          label: {
            show: true,
            formatter: "{c}",
            fontSize: 16,
            fontWeight: "bold",
          },
          emphasis: {
            label: {
              show: true,
              fontSize: 20,
              fontWeight: "bold",
            },
          },
          labelLine: {
            show: true,
          },
          data: [
            { value: senado, name: "Senado" },
            { value: camara, name: "Cámara" },
          ],
        },
      ],
    };

    chart.setOption(option);
  }

  /**
   * Renderizar gráfica de porcentaje nacional (Gauge) en modal
   */
  function renderGraficaPorcentajeModal(porcentaje, nombre) {
    // Destruir gráfica anterior si existe
    const contenedor = document.querySelector("#modalGraficaPorcentaje");
    if (contenedor._echarts_instance_) {
      contenedor._echarts_instance_.dispose();
    }

    const chart = echarts.init(contenedor);

    const option = {
      series: [
        {
          type: 'gauge',
          startAngle: 180,
          endAngle: 0,
          min: 0,
          max: 100,
          splitNumber: 10,
          itemStyle: {
            color: '#667eea'
          },
          progress: {
            show: true,
            width: 18
          },
          pointer: {
            show: false
          },
          axisLine: {
            lineStyle: {
              width: 18
            }
          },
          axisTick: {
            show: false
          },
          splitLine: {
            show: false
          },
          axisLabel: {
            distance: 20,
            color: '#999',
            fontSize: 12
          },
          anchor: {
            show: false
          },
          title: {
            show: false
          },
          detail: {
            valueAnimation: true,
            width: '60%',
            lineHeight: 40,
            borderRadius: 8,
            offsetCenter: [0, '10%'],
            fontSize: 40,
            fontWeight: 'bolder',
            formatter: '{value}%',
            color: 'inherit'
          },
          data: [
            {
              value: porcentaje,
              name: nombre
            }
          ]
        }
      ]
    };

    chart.setOption(option);
  }

  /**
   * Event handler para clicks en el mapa
   */
  $('.mapaClick').on('click', function(e) {
    e.preventDefault();

    const codigo = $(this).data('codigo');
    const nombre = $(this).data('nombre');
    const total = parseInt($(this).data('total')) || 0;
    const senado = parseInt($(this).data('senado')) || 0;
    const camara = parseInt($(this).data('camara')) || 0;
const lideres = parseInt($(this).data('lideres')) || 0;
    // Resaltar departamento seleccionado
    $('.mapaClick').css('opacity', '0.7');
    $(this).css('opacity', '1');

    // Mostrar resultados
    mostrarResultadosDepartamento(codigo, nombre, total, lideres, senado, camara);

    // Scroll suave al panel de resultados en móviles
    if ($(window).width() < 992) {
      $('html, body').animate({
        scrollTop: $('#resultadoDepartamento').offset().top - 100
      }, 500);
    }
  });

  /**
   * Botón de pantalla completa
   */
  $('#btnFullScreen').on('click', function() {
    const mapaContainer = $('#mapaContainer').html();
    $('#svg-container-full').html(mapaContainer);

    // Re-aplicar eventos a los elementos clonados
    $('#svg-container-full').find('.mapaClick').on('click', function(e) {
      e.preventDefault();
      const codigo = $(this).data('codigo');
      const nombre = $(this).data('nombre');
      const total = parseInt($(this).data('total')) || 0;
      const senado = parseInt($(this).data('senado')) || 0;
      const camara = parseInt($(this).data('camara')) || 0;

      alert(`${nombre}\nTotal: ${total}\nSenado: ${senado}\nCámara: ${camara}`);
    });

    $('#modalSvgFull').modal('show');
  });

  /**
   * Event handler para cambio de filtro
   */
  $('input[name="filtroLideres"]').on('change', function() {
    const filtroSeleccionado = $(this).val();
    aplicarFiltroMapa(filtroSeleccionado);
  });

  /**
   * Responsive: Ajustar gráficas cuando cambia el tamaño de ventana
   */
  let resizeTimeout;
  $(window).on('resize', function() {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(function() {
      // Redimensionar gráficas de ECharts
      if (document.querySelector("#graficaDistribucion")._echarts_instance_) {
        document.querySelector("#graficaDistribucion")._echarts_instance_.resize();
      }
      if (document.querySelector("#graficaPorcentaje")._echarts_instance_) {
        document.querySelector("#graficaPorcentaje")._echarts_instance_.resize();
      }
    }, 250);
  });

  // Inicializar al cargar la página
  inicializarDatos();

});
