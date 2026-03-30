$(function () {
    const urlParams = new URLSearchParams(window.location.search);
    const munParam = urlParams.get('mun');
    if (munParam) {
        MUN = munParam;
        waitForMunicipioSelectToHaveOption(munParam, () => {
            $("#tbl_municipio_id").val(munParam).trigger("change");
        });
    }
});

let updateHistoryDebounce;
let MUN;
let isUpdating = false;

function waitForMunicipioSelectToHaveOption(valueToCheck, callback) {
    const interval = setInterval(() => {
        const select = $("#tbl_municipio_id");
        if (select.length && select.find(`option[value="${valueToCheck}"]`).length > 0) {
            clearInterval(interval);
            callback();
        }
    }, 100);
}

const PAE_DASHBOARD = {

    /**
     * Metodo que obtiene las provincias que tiene problemas en sedes educativas POR PROVINCIAS
     */
    // generarGraficaBarraProvinceasEnSedeEducativasConProblemas() {
    //     q = {};
    //     q.op = "sedeEducativasConProblemas";
    //     q.nickname = $("#nickname").val();
    //     q.id = $("#id").val();
    //     UTIL.cursorBusy();
    //     $.ajax({
    //         data: q,
    //         type: "GET",
    //         dataType: "json",
    //         url: "admin/ajax/rqst.php",
    //         success: function (data) {
    //             q = {};
    //             UTIL.cursorNormal();
    //             if (data.output.valid) {
    //                 let res = data.output.response;

    //                 // Extraer provincias (categorías del eje X) y totales (valores del eje Y)
    //                 let categories = res.map(item => item.provincia);
    //                 let dataSeries = res.map(item => item.total);

    //                 // Opciones del gráfico
    //                 var options = {
    //                     chart: {
    //                         type: 'bar',
    //                         height: 350
    //                     },
    //                     series: [{
    //                         name: 'La cantidad de escuelas:',
    //                         data: dataSeries
    //                     }],
    //                     xaxis: {
    //                         categories: categories
    //                     },
    //                     title: {
    //                         text: 'Cantidad de escuelas',
    //                         align: 'center'
    //                     },
    //                     colors: ['#FF4560'],
    //                     plotOptions: {
    //                         bar: {
    //                             distributed: true,
    //                             horizontal: false,
    //                             columnWidth: '45%',
    //                             endingShape: 'rounded'
    //                         }
    //                     },
    //                     dataLabels: {
    //                         enabled: true
    //                     }
    //                 };
    //                 // Renderizar gráfico
    //                 var chart = new ApexCharts(document.querySelector("#barchartesteo"), options);
    //                 chart.render();
    //             } else {

    //             }
    //         },
    //     });
    // },
/**
 * Método que muestra una gráfica de barras con datos ficticios PARA TESTEO
 */
generarGraficaBarraProvinceasEnSedeEducativasConProblemas() {
    // Datos ficticios
    let categories = ['Sector 1', 'Sector 2', 'Sector 3'];
    let dataSeries = [10, 7, 14];

    // Opciones del gráfico
    var options = {
        chart: {
            type: 'bar',
            height: 350
        },
        series: [{
            name: 'Cantidad de escuelas:',
            data: dataSeries
        }],
        xaxis: {
            categories: categories
        },
        title: {
            text: 'Cantidad de escuelas',
            align: 'center'
        },
        colors: ['#FF4560'],
        plotOptions: {
            bar: {
                distributed: true,
                horizontal: false,
                columnWidth: '45%',
                endingShape: 'rounded'
            }
        },
        dataLabels: {
            enabled: true
        }
    };

    // Renderizar gráfico
    var chart = new ApexCharts(document.querySelector("#barchartesteo"), options);
    chart.render();
},

    updateUrlMunicipio(item) {
        const selectedMunicipio = item.value || MUN;
        // Obtiene la URL actual del navegador
        const currentUrl = new URL(window.location.href);
        const actualMun = currentUrl.searchParams.get('mun');
        // Si el municipio seleccionado es el mismo que el actual, no se realiza ninguna acción
        if (selectedMunicipio === actualMun) return;
        clearTimeout(updateHistoryDebounce);
        updateHistoryDebounce = setTimeout(() => {
            currentUrl.searchParams.set('mun', selectedMunicipio);
            // Se recarga la página con la nueva URL
            window.location.href = currentUrl.toString();
        }, 300);
    },

    updateSelectWithoutTrigger(selectId, value) {
        const selectElement = $(selectId);

        isUpdating = true;
        selectElement.off("change");
        selectElement.val(value).trigger("change");
        selectElement.on("change", (event) => this.updateUrlMunicipio(event.target));

        setTimeout(() => {
            isUpdating = false;
        }, 300);
    },

    loadContenido(url) {
        $.ajax({
            url: url.toString(),
            type: "GET",
            success(response) {
                const updatedContent = $(response).find("#containerDataPae").html();
                $("#containerDataPae").html(updatedContent);

                const nuevosDatosMenaje = [
                    parseInt($("#cantidad_platos").text().replace(/\./g, '')) || 0,
                    parseInt($("#cantidad_cucharas").text().replace(/\./g, '')) || 0,
                    parseInt($("#cantidad_tenedores").text().replace(/\./g, '')) || 0,
                    parseInt($("#cantidad_pocillos").text().replace(/\./g, '')) || 0
                ];

                const nuevosDatosCucharones = [
                    parseInt($("#posee_cucharones_pae_si").text().replace(/\./g, '')) || 0,
                    parseInt($("#posee_cucharones_pae_no").text().replace(/\./g, '')) || 0
                ];

                const nuevosPorcentajesCucharones = [
                    parseFloat($("#porcentaje_posee_cucharones_pae_si").text().replace(',', '.')) || 0,
                    parseFloat($("#porcentaje_posee_cucharones_pae_no").text().replace(',', '.')) || 0
                ];
                const nuevosDatosCuchillos = [
                    parseInt($("#posee_cuchillos_pae_si").text().replace(/\./g, '')) || 0,
                    parseInt($("#posee_cuchillos_pae_no").text().replace(/\./g, '')) || 0
                ];
                const nuevosPorcentajesCuchillos = [
                    parseFloat($("#porcentaje_posee_cuchillos_pae_si").text().replace(',', '.')) || 0,
                    parseFloat($("#porcentaje_posee_cuchillos_pae_no").text().replace(',', '.')) || 0
                ];
                const nuevosDatosOllas = [
                    parseInt($("#posee_ollas_pae_si").text().replace(/\./g, '')) || 0,
                    parseInt($("#posee_ollas_pae_no").text().replace(/\./g, '')) || 0
                ];
                const nuevosPorcentajesOllas = [
                    parseFloat($("#porcentaje_posee_ollas_pae_si").text().replace(',', '.')) || 0,
                    parseFloat($("#porcentaje_posee_ollas_pae_no").text().replace(',', '.')) || 0
                ];

                PAE_GRAFICAS.graficarOllas(nuevosDatosOllas);
                PAE_GRAFICAS.graficarOllasPorcentaje(nuevosPorcentajesOllas);
                PAE_GRAFICAS.graficarCuchillos(nuevosDatosCuchillos);
                PAE_GRAFICAS.graficarCuchillosPorcentaje(nuevosPorcentajesCuchillos);
                PAE_GRAFICAS.graficarMenaje(nuevosDatosMenaje);
                PAE_GRAFICAS.graficarCucharones(nuevosDatosCucharones);
                PAE_GRAFICAS.graficarCucharonesPorcentaje(nuevosPorcentajesCucharones);
            },
            error(error) {
                console.error("Error al cargar contenido:", error);
            }
        });
    }

};
const PAE_GRAFICAS = {
    chartMenaje: null,

    graficarMenaje(datos = []) {
        const hayDatos = datos.some(valor => valor > 0); // <<< Si hay algún dato mayor que 0

        const options = {
            chart: {
                type: 'donut',
                height: 180,
            },
            series: hayDatos ? datos : [1], // <<< para que ApexCharts no se rompa si no hay datos
            labels: hayDatos ? ['Platos', 'Cucharas', 'Tenedores', 'Pocillos'] : ['Sin datos'],
            colors: hayDatos ? ['#4CAF50', '#2196F3', '#FFC107', '#E91E63'] : ['#CCCCCC'], // <<< gris si no hay datos
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: {
                    colors: '#333'
                }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: function (val, opts) {
                    return opts.w.config.series[opts.seriesIndex].toLocaleString('es-CO');
                },
                style: {
                    fontSize: '10px',
                    colors: ["#fff"]
                }
            },
            tooltip: {
                enabled: true,
                y: {
                    formatter: function (val) {
                        return parseInt(val).toLocaleString('es-CO');
                    }
                }
            },
            noData: {
                text: 'Sin datos disponibles'
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: {
                            show: false
                        }
                    }
                }
            }
        };

        if (this.chartMenaje) {
            this.chartMenaje.destroy();
        }

        this.chartMenaje = new ApexCharts(document.querySelector("#graficoMenajeContainer"), options);
        this.chartMenaje.render();
    },
    graficarCucharones(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180,
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Instituciones con Cucharones', 'Instituciones sin Cucharones'] : ['Sin datos'],
            colors: hayDatos ? ['#28a745', '#dc3545'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: function (val, opts) {
                    return opts.w.config.series[opts.seriesIndex].toLocaleString('es-CO');
                },
                style: {
                    fontSize: '10px',
                    colors: ["#fff"]
                }
            },
            tooltip: {
                enabled: true,
                y: {
                    formatter: function (val) {
                        return parseInt(val).toLocaleString('es-CO');
                    }
                }
            },
            noData: {
                text: 'Sin datos disponibles'
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: {
                            show: false
                        }
                    }
                }
            }
        };

        if (this.chartCucharones) {
            this.chartCucharones.destroy();
        }

        this.chartCucharones = new ApexCharts(document.querySelector("#graficoCucharonesContainer"), options);
        this.chartCucharones.render();
    },
    graficarCucharonesPorcentaje(porcentajes = []) {
        const hayDatos = porcentajes.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180,
            },
            series: hayDatos ? porcentajes : [1],
            labels: hayDatos ? ['% Sí tienen', '% No tienen'] : ['Sin datos'],
            colors: hayDatos ? ['#28a745', '#dc3545'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: function (val, opts) {
                    return opts.w.config.series[opts.seriesIndex].toFixed(2) + '%';
                },
                style: {
                    fontSize: '10px',
                    colors: ["#fff"]
                }
            },
            tooltip: {
                enabled: true,
                y: {
                    formatter: function (val) {
                        return parseInt(val).toLocaleString('es-CO');
                    }
                }
            },
            noData: {
                text: 'Sin datos disponibles'
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartCucharonesPorcentaje) {
            this.chartCucharonesPorcentaje.destroy();
        }

        this.chartCucharonesPorcentaje = new ApexCharts(document.querySelector("#graficoCucharonesPorcentajeContainer"), options);
        this.chartCucharonesPorcentaje.render();
    },
    graficarCuchillos(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180,
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Instituciones con Cuchillos', 'Instituciones sin Cuchillos'] : ['Sin datos'],
            colors: hayDatos ? ['#007bff', '#dc3545'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: function (val, opts) {
                    return opts.w.config.series[opts.seriesIndex].toLocaleString('es-CO');
                },
                style: {
                    fontSize: '10px',
                    colors: ["#fff"]
                }
            },
            tooltip: {
                enabled: true,
                y: {
                    formatter: function (val) {
                        return parseInt(val).toLocaleString('es-CO');
                    }
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartCuchillos) {
            this.chartCuchillos.destroy();
        }

        this.chartCuchillos = new ApexCharts(document.querySelector("#graficoCuchillosContainer"), options);
        this.chartCuchillos.render();
    },

    graficarCuchillosPorcentaje(porcentajes = []) {
        const hayDatos = porcentajes.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180,
            },
            series: hayDatos ? porcentajes : [1],
            labels: hayDatos ? ['% Sí tienen', '% No tienen'] : ['Sin datos'],
            colors: hayDatos ? ['#007bff', '#dc3545'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: function (val, opts) {
                    return opts.w.config.series[opts.seriesIndex].toFixed(2) + '%';
                },
                style: {
                    fontSize: '10px',
                    colors: ["#fff"]
                }
            },
            tooltip: {
                enabled: true,
                y: {
                    formatter: function (val) {
                        return parseInt(val).toLocaleString('es-CO');
                    }
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartCuchillosPorcentaje) {
            this.chartCuchillosPorcentaje.destroy();
        }

        this.chartCuchillosPorcentaje = new ApexCharts(document.querySelector("#graficoCuchillosPorcentajeContainer"), options);
        this.chartCuchillosPorcentaje.render();
    },
    graficarOllas(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180,
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Instituciones con Ollas', 'Instituciones sin Ollas'] : ['Sin datos'],
            colors: hayDatos ? ['#17a2b8', '#dc3545'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: function (val, opts) {
                    return opts.w.config.series[opts.seriesIndex].toLocaleString('es-CO');
                },
                style: {
                    fontSize: '10px',
                    colors: ["#fff"]
                }
            },
            tooltip: {
                enabled: true,
                y: {
                    formatter: function (val) {
                        return parseInt(val).toLocaleString('es-CO');
                    }
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartOllas) {
            this.chartOllas.destroy();
        }

        this.chartOllas = new ApexCharts(document.querySelector("#graficoOllasContainer"), options);
        this.chartOllas.render();
    },

    graficarOllasPorcentaje(porcentajes = []) {
        const hayDatos = porcentajes.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180,
            },
            series: hayDatos ? porcentajes : [1],
            labels: hayDatos ? ['% Sí tienen', '% No tienen'] : ['Sin datos'],
            colors: hayDatos ? ['#17a2b8', '#dc3545'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: function (val, opts) {
                    return opts.w.config.series[opts.seriesIndex].toFixed(2) + '%';
                },
                style: {
                    fontSize: '10px',
                    colors: ["#fff"]
                }
            },
            tooltip: {
                enabled: true,
                y: {
                    formatter: function (val) {
                        return parseInt(val).toLocaleString('es-CO');
                    }
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartOllasPorcentaje) {
            this.chartOllasPorcentaje.destroy();
        }

        this.chartOllasPorcentaje = new ApexCharts(document.querySelector("#graficoOllasPorcentajeContainer"), options);
        this.chartOllasPorcentaje.render();
    },
    graficarNeveras(porcentajes = []) {
        const hayDatos = porcentajes.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? porcentajes : [1],
            labels: hayDatos ? ['Funcionando (%)', 'Mal estado (%)'] : ['Sin datos'],
            colors: hayDatos ? ['#28a745', '#dc3545'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: (val) => val.toFixed(2) + '%',
                style: { fontSize: '10px', colors: ["#fff"] }
            },
            tooltip: {
                enabled: true,
                y: {
                    formatter: function (val) {
                        return parseInt(val).toLocaleString('es-CO');
                    }
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartNeveras) this.chartNeveras.destroy();

        this.chartNeveras = new ApexCharts(document.querySelector("#graficoNeverasContainer"), options);
        this.chartNeveras.render();
    },
    graficarCongeladores(porcentajes = []) {
        const hayDatos = porcentajes.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? porcentajes : [1],
            labels: hayDatos ? ['Funcionando (%)', 'Mal estado (%)'] : ['Sin datos'],
            colors: hayDatos ? ['#28a745', '#dc3545'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => val.toFixed(2) + '%',
                style: { fontSize: '10px', colors: ["#fff"] }
            },
            tooltip: {
                enabled: true,
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartCongeladores) this.chartCongeladores.destroy();

        this.chartCongeladores = new ApexCharts(document.querySelector("#graficoCongeladoresContainer"), options);
        this.chartCongeladores.render();
    },
    graficarEstufas(porcentajes = []) {
        const hayDatos = porcentajes.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? porcentajes : [1],
            labels: hayDatos ? ['Quemadores Buenos (%)', 'Mal estado (%)'] : ['Sin datos'],
            colors: hayDatos ? ['#ffc107', '#dc3545'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => val.toFixed(2) + '%',
                style: { fontSize: '10px', colors: ["#fff"] }
            },
            tooltip: {
                enabled: true,
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartEstufas) this.chartEstufas.destroy();

        this.chartEstufas = new ApexCharts(document.querySelector("#graficoEstufasContainer"), options);
        this.chartEstufas.render();
    },
    graficarLicuadoras(porcentajes = []) {
        const hayDatos = porcentajes.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? porcentajes : [1],
            labels: hayDatos ? ['Industriales Buenas (%)', 'Mal estado (%)'] : ['Sin datos'],
            colors: hayDatos ? ['#ff9800', '#dc3545'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => val.toFixed(2) + '%',
                style: { fontSize: '10px', colors: ["#fff"] }
            },
            tooltip: {
                enabled: true,
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartLicuadoras) this.chartLicuadoras.destroy();

        this.chartLicuadoras = new ApexCharts(document.querySelector("#graficoLicuadorasContainer"), options);
        this.chartLicuadoras.render();
    },
    graficarTamanoNeveras(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'bar',
                height: 280
            },
            series: [{
                name: 'Cantidad',
                data: hayDatos ? datos : [0, 0, 0, 0, 0, 0, 0]
            }],
            xaxis: {
                categories: [
                    'Nevera 2200L', 'Nevera 1200L', 'Nevera 400-800L', 'Nevera <400L',
                    'Nevera Otro', 'Congelador 1400-1600L', 'Congelador <400L'
                ],
                labels: {
                    style: { fontSize: '12px', colors: '#000' }
                }
            },
            plotOptions: {
                bar: {
                    horizontal: true,
                    barHeight: '60%',
                }
            },
            dataLabels: {
                enabled: true,
                formatter: val => val.toLocaleString('es-CO'),
                style: { fontSize: '10px' }
            },
            colors: ['#4CAF50'],
            tooltip: {
                y: {
                    formatter: val => val.toLocaleString('es-CO')
                }
            },
            noData: {
                text: 'Sin datos disponibles'
            }
        };

        if (this.chartTamanoNeveras) this.chartTamanoNeveras.destroy();

        this.chartTamanoNeveras = new ApexCharts(document.querySelector("#graficoTamanoNeverasContainer"), options);
        this.chartTamanoNeveras.render();
    },
    graficarAlmacenamiento(porcentajes = []) {
        const hayDatos = porcentajes.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180,
            },
            series: hayDatos ? porcentajes : [1],
            labels: hayDatos ? ['Sí tienen', 'No tienen'] : ['Sin datos'],
            colors: hayDatos ? ['#28a745', '#dc3545'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => val.toFixed(2) + '%',
                style: {
                    fontSize: '10px',
                    colors: ['#fff']
                }
            },
            tooltip: {
                y: {
                    formatter: val => parseFloat(val).toFixed(2) + '%'
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartAlmacenamiento) this.chartAlmacenamiento.destroy();

        this.chartAlmacenamiento = new ApexCharts(document.querySelector("#graficoAlmacenamientoContainer"), options);
        this.chartAlmacenamiento.render();
    },
    graficarPreparacion(porcentajes = []) {
        const hayDatos = porcentajes.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180,
            },
            series: hayDatos ? porcentajes : [1],
            labels: hayDatos ? ['Sí tienen', 'No tienen'] : ['Sin datos'],
            colors: hayDatos ? ['#28a745', '#dc3545'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => val.toFixed(2) + '%',
                style: {
                    fontSize: '10px',
                    colors: ['#fff']
                }
            },
            tooltip: {
                y: {
                    formatter: val => parseFloat(val).toFixed(2) + '%'
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartPreparacion) this.chartPreparacion.destroy();

        this.chartPreparacion = new ApexCharts(document.querySelector("#graficoPreparacionContainer"), options);
        this.chartPreparacion.render();
    },
    graficarAlmacenamientoTarimas(porcentajes = []) {
        const hayDatos = porcentajes.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180,
            },
            series: hayDatos ? porcentajes : [1],
            labels: hayDatos ? ['Sí almacenan alto', 'No almacenan alto'] : ['Sin datos'],
            colors: hayDatos ? ['#28a745', '#dc3545'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => val.toFixed(2) + '%',
                style: {
                    fontSize: '10px',
                    colors: ['#fff']
                }
            },
            tooltip: {
                y: {
                    formatter: val => parseFloat(val).toFixed(2) + '%'
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartAlmacenamientoTarimas) this.chartAlmacenamientoTarimas.destroy();

        this.chartAlmacenamientoTarimas = new ApexCharts(document.querySelector("#graficoAlmacenamientoTarimasContainer"), options);
        this.chartAlmacenamientoTarimas.render();
    },
    graficarElementosAlmacenamiento(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180,
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Baldes', 'Canastillas', 'Estantes', 'Cajas', 'No Aplica'] : ['Sin datos'],
            colors: hayDatos ? ['#FF9800', '#8BC34A', '#03A9F4', '#9C27B0', '#795548'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: {
                    fontSize: '10px',
                    colors: ['#fff']
                }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartElementosAlmacenamiento) this.chartElementosAlmacenamiento.destroy();

        this.chartElementosAlmacenamiento = new ApexCharts(document.querySelector("#graficoElementosAlmacenamientoContainer"), options);
        this.chartElementosAlmacenamiento.render();
    },
    graficarEstadoTechoAlmacenamiento(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180,
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Bueno', 'Regular', 'Malo'] : ['Sin datos'],
            colors: hayDatos ? ['#4CAF50', '#FFC107', '#F44336'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: {
                    fontSize: '10px',
                    colors: ['#fff']
                }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartEstadoTechoAlmacenamiento) this.chartEstadoTechoAlmacenamiento.destroy();

        this.chartEstadoTechoAlmacenamiento = new ApexCharts(
            document.querySelector("#graficoEstadoTechoAlmacenamientoContainer"),
            options
        );
        this.chartEstadoTechoAlmacenamiento.render();
    },
    graficarEstadoParedesAlmacenamiento(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180,
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Bueno', 'Regular', 'Malo'] : ['Sin datos'],
            colors: hayDatos ? ['#4CAF50', '#FFC107', '#F44336'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: {
                    fontSize: '10px',
                    colors: ['#fff']
                }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartEstadoParedesAlmacenamiento) this.chartEstadoParedesAlmacenamiento.destroy();

        this.chartEstadoParedesAlmacenamiento = new ApexCharts(
            document.querySelector("#graficoEstadoParedesAlmacenamientoContainer"),
            options
        );
        this.chartEstadoParedesAlmacenamiento.render();
    },
    graficarEstadoPisoAlmacenamiento(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180,
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Bueno', 'Regular', 'Malo'] : ['Sin datos'],
            colors: hayDatos ? ['#4CAF50', '#FFC107', '#F44336'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartEstadoPisoAlmacenamiento) this.chartEstadoPisoAlmacenamiento.destroy();

        this.chartEstadoPisoAlmacenamiento = new ApexCharts(
            document.querySelector("#graficoEstadoPisoAlmacenamientoContainer"),
            options
        );
        this.chartEstadoPisoAlmacenamiento.render();
    },
    graficarEstadoTechoPreparacion(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180,
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Bueno', 'Regular', 'Malo'] : ['Sin datos'],
            colors: hayDatos ? ['#4CAF50', '#FFC107', '#F44336'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartEstadoTechoPreparacion) this.chartEstadoTechoPreparacion.destroy();

        this.chartEstadoTechoPreparacion = new ApexCharts(
            document.querySelector("#graficoEstadoTechoPreparacionContainer"),
            options
        );
        this.chartEstadoTechoPreparacion.render();
    },
    graficarEstadoParedesPreparacion(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Bueno', 'Regular', 'Malo'] : ['Sin datos'],
            colors: hayDatos ? ['#4CAF50', '#FFC107', '#F44336'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartEstadoParedesPreparacion) this.chartEstadoParedesPreparacion.destroy();

        this.chartEstadoParedesPreparacion = new ApexCharts(
            document.querySelector("#graficoEstadoParedesPreparacionContainer"),
            options
        );
        this.chartEstadoParedesPreparacion.render();
    },
    graficarEstadoPisoPreparacion(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Bueno', 'Regular', 'Malo'] : ['Sin datos'],
            colors: hayDatos ? ['#4CAF50', '#FFC107', '#F44336'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartEstadoPisoPreparacion) this.chartEstadoPisoPreparacion.destroy();

        this.chartEstadoPisoPreparacion = new ApexCharts(
            document.querySelector("#graficoEstadoPisoPreparacionContainer"),
            options
        );
        this.chartEstadoPisoPreparacion.render();
    },
    graficarMaterialTechoAlmacenamiento(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos
                ? ['Eternit', 'Teja Barro/Arcilla', 'Teja Plástica', 'Teja Zinc', 'Concreto', 'Metal', 'Paja/Madera/Tablones', 'Otros']
                : ['Sin datos'],
            colors: hayDatos
                ? ['#9E9E9E', '#FF7043', '#00BCD4', '#FFC107', '#4CAF50', '#3F51B5', '#795548', '#607D8B']
                : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartMaterialTechoAlmacenamiento)
            this.chartMaterialTechoAlmacenamiento.destroy();

        this.chartMaterialTechoAlmacenamiento = new ApexCharts(
            document.querySelector("#graficoMaterialTechoAlmacenamientoContainer"),
            options
        );
        this.chartMaterialTechoAlmacenamiento.render();
    },
    graficarMaterialParedesAlmacenamiento(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos
                ? ['Bloque', 'Drywall/Alglomerado', 'Bahareque/Madera/Tablones', 'Otros']
                : ['Sin datos'],
            colors: hayDatos
                ? ['#607D8B', '#009688', '#8D6E63', '#BDBDBD']
                : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartMaterialParedesAlmacenamiento)
            this.chartMaterialParedesAlmacenamiento.destroy();

        this.chartMaterialParedesAlmacenamiento = new ApexCharts(
            document.querySelector("#graficoMaterialParedesAlmacenamientoContainer"),
            options
        );
        this.chartMaterialParedesAlmacenamiento.render();
    },
    graficarMaterialPisoAlmacenamiento(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos
                ? ['Baldosa', 'Cemento/Gravilla', 'Ladrillo', 'Madera/Tablones', 'Otros']
                : ['Sin datos'],
            colors: hayDatos
                ? ['#9C27B0', '#4CAF50', '#FF9800', '#795548', '#BDBDBD']
                : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartMaterialPisoAlmacenamiento)
            this.chartMaterialPisoAlmacenamiento.destroy();

        this.chartMaterialPisoAlmacenamiento = new ApexCharts(
            document.querySelector("#graficoMaterialPisoAlmacenamientoContainer"),
            options
        );
        this.chartMaterialPisoAlmacenamiento.render();
    },
    graficarMaterialTechoPreparacion(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? [
                'Zinc',
                'Eternit',
                'Teja Barro/Arcilla',
                'Metal/Acero',
                'Concreto',
                'Paja/Madera',
                'Tejas Plásticas',
                'Otros',
                'Sin Techo'
            ] : ['Sin datos'],
            colors: hayDatos ? [
                '#90CAF9', '#B39DDB', '#FFCC80', '#B0BEC5',
                '#A5D6A7', '#FFE082', '#80CBC4', '#D7CCC8', '#EF9A9A'
            ] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartMaterialTechoPreparacion)
            this.chartMaterialTechoPreparacion.destroy();

        this.chartMaterialTechoPreparacion = new ApexCharts(
            document.querySelector("#graficoMaterialTechoPreparacionContainer"),
            options
        );
        this.chartMaterialTechoPreparacion.render();
    },
    graficarMaterialParedesPreparacion(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: { type: 'donut', height: 180 },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? [
                'Bloque / Ladrillo / Adobe',
                'Bahareque / Madera / Tablones',
                'Drywall / Polietileno / Aglomerado',
                'Otros'
            ] : ['Sin datos'],
            colors: hayDatos ? ['#AED581', '#FFB74D', '#4FC3F7', '#D7CCC8'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: { formatter: val => parseInt(val).toLocaleString('es-CO') }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartMaterialParedesPreparacion)
            this.chartMaterialParedesPreparacion.destroy();

        this.chartMaterialParedesPreparacion = new ApexCharts(
            document.querySelector("#graficoMaterialParedesPreparacionContainer"),
            options
        );
        this.chartMaterialParedesPreparacion.render();
    },
    graficarMaterialPisoPreparacion(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: { type: 'donut', height: 180 },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? [
                'Baldosa',
                'Cemento / Gravilla',
                'Madera / Tablones',
                'Otros'
            ] : ['Sin datos'],
            colors: hayDatos ? ['#9575CD', '#4DB6AC', '#FFD54F', '#E0E0E0'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: { formatter: val => parseInt(val).toLocaleString('es-CO') }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartMaterialPisoPreparacion)
            this.chartMaterialPisoPreparacion.destroy();

        this.chartMaterialPisoPreparacion = new ApexCharts(
            document.querySelector("#graficoMaterialPisoPreparacionContainer"),
            options
        );
        this.chartMaterialPisoPreparacion.render();
    },
    graficarAccesoAgua(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Sí', 'No', 'Intermitente'] : ['Sin datos'],
            colors: hayDatos ? ['#4CAF50', '#F44336', '#FFC107'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: { formatter: val => parseInt(val).toLocaleString('es-CO') }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartAccesoAgua) this.chartAccesoAgua.destroy();

        this.chartAccesoAgua = new ApexCharts(
            document.querySelector("#graficoAccesoAguaContainer"),
            options
        );
        this.chartAccesoAgua.render();
    },
    graficarObtencionAgua(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos
                ? ['Acueducto', 'Ríos/Quebradas', 'Embotellada', 'Lluvia', 'Carrotanque', 'Pozo', 'Otros']
                : ['Sin datos'],
            colors: ['#2196F3', '#4CAF50', '#FFC107', '#03A9F4', '#FF9800', '#9C27B0', '#607D8B'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ["#fff"] }
            },
            tooltip: {
                y: { formatter: val => parseInt(val).toLocaleString('es-CO') }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartObtencionAgua) this.chartObtencionAgua.destroy();

        this.chartObtencionAgua = new ApexCharts(
            document.querySelector("#graficoObtencionAguaContainer"),
            options
        );
        this.chartObtencionAgua.render();
    },
    graficarAccesoElectricidad(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Sí', 'No', 'Intermitente'] : ['Sin datos'],
            colors: hayDatos ? ['#4CAF50', '#F44336', '#FFC107'] : ['#CCCCCC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: { formatter: val => parseInt(val).toLocaleString('es-CO') }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartAccesoElectricidad)
            this.chartAccesoElectricidad.destroy();

        this.chartAccesoElectricidad = new ApexCharts(
            document.querySelector("#graficoAccesoElectricidadContainer"),
            options
        );
        this.chartAccesoElectricidad.render();
    },
    graficarTipoCoccion(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? [
                'Gas Natural o Pipeta',
                'Leña / Carbón',
                'Electricidad',
                'Petróleo / Gasolina',
                'Desechos',
                'No Aplica'
            ] : ['Sin datos'],
            colors: ['#FFA726', '#8D6E63', '#4FC3F7', '#FF7043', '#A1887F', '#BDBDBD'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ["#fff"] }
            },
            tooltip: {
                y: { formatter: val => parseInt(val).toLocaleString('es-CO') }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartTipoCoccion) this.chartTipoCoccion.destroy();

        this.chartTipoCoccion = new ApexCharts(
            document.querySelector("#graficoTipoCoccionContainer"),
            options
        );
        this.chartTipoCoccion.render();
    },
    graficarBasuraAlcantarillado(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? [
                'Basura: Sí',
                'Basura: No',
                'Alcantarillado: Sí',
                'Alcantarillado: No'
            ] : ['Sin datos'],
            colors: ['#66BB6A', '#EF5350', '#42A5F5', '#AB47BC'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartBasuraAlcantarillado) this.chartBasuraAlcantarillado.destroy();

        this.chartBasuraAlcantarillado = new ApexCharts(
            document.querySelector("#graficoBasuraAlcantarilladoContainer"),
            options
        );
        this.chartBasuraAlcantarillado.render();
    },
    graficarDesechosOrganicos(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? [
                'Enterrados',
                'Quemados',
                'Reciclados',
                'Lombricultura',
                'Botados en lotes u otros'
            ] : ['Sin datos'],
            colors: ['#8BC34A', '#FF7043', '#29B6F6', '#AB47BC', '#BDBDBD'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartDesechosOrganicos) this.chartDesechosOrganicos.destroy();

        this.chartDesechosOrganicos = new ApexCharts(
            document.querySelector("#graficoDesechosOrganicosContainer"),
            options
        );
        this.chartDesechosOrganicos.render();
    },
    graficarDesechosNoOrganicos(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? [
                'Enterrados',
                'Quemados',
                'Reciclados',
                'Lombricultura',
                'Botados en lotes u otros'
            ] : ['Sin datos'],
            colors: ['#81D4FA', '#E57373', '#AED581', '#BA68C8', '#BDBDBD'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartDesechosNoOrganicos) this.chartDesechosNoOrganicos.destroy();

        this.chartDesechosNoOrganicos = new ApexCharts(
            document.querySelector("#graficoDesechosNoOrganicosContainer"),
            options
        );
        this.chartDesechosNoOrganicos.render();
    },
    graficarAlmuerzoPreparado(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Sí se prepara en sitio', 'No se prepara en sitio'] : ['Sin datos'],
            colors: ['#4CAF50', '#F44336'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartAlmuerzoPreparado) this.chartAlmuerzoPreparado.destroy();

        this.chartAlmuerzoPreparado = new ApexCharts(
            document.querySelector("#graficoAlmuerzoPreparadoContainer"),
            options
        );
        this.chartAlmuerzoPreparado.render();
    },
    graficarAlmuerzoTransportado(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Sí es transportado', 'No es transportado'] : ['Sin datos'],
            colors: ['#FF9800', '#607D8B'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartAlmuerzoTransportado) this.chartAlmuerzoTransportado.destroy();

        this.chartAlmuerzoTransportado = new ApexCharts(
            document.querySelector("#graficoAlmuerzoTransportadoContainer"),
            options
        );
        this.chartAlmuerzoTransportado.render();
    },
    graficarComplementoPreparado(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Sí preparado en sitio', 'No preparado en sitio'] : ['Sin datos'],
            colors: ['#4CAF50', '#F44336'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartComplementoPreparado) this.chartComplementoPreparado.destroy();

        this.chartComplementoPreparado = new ApexCharts(
            document.querySelector("#graficoComplementoPreparadoContainer"),
            options
        );
        this.chartComplementoPreparado.render();
    },
    graficarComplementoIndustrializado(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Sí (Industrializado)', 'No (Industrializado)'] : ['Sin datos'],
            colors: ['#03A9F4', '#FF5722'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartComplementoIndustrializado) this.chartComplementoIndustrializado.destroy();

        this.chartComplementoIndustrializado = new ApexCharts(
            document.querySelector("#graficoComplementoIndustrializadoContainer"),
            options
        );
        this.chartComplementoIndustrializado.render();
    },
    graficarComedorEscolar(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: { type: 'donut', height: 180 },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Sí tiene comedor', 'No tiene comedor'] : ['Sin datos'],
            colors: ['#4CAF50', '#F44336'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: { formatter: val => parseInt(val).toLocaleString('es-CO') }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartComedorEscolar) this.chartComedorEscolar.destroy();

        this.chartComedorEscolar = new ApexCharts(
            document.querySelector("#graficoComedorEscolarContainer"),
            options
        );
        this.chartComedorEscolar.render();
    },
    graficarConceptoSanitario(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: { type: 'donut', height: 180 },
            series: hayDatos ? datos : [1],
            labels: hayDatos
                ? ['Favorable', 'Favorable con Requerimientos', 'Desfavorable', 'Sin Concepto']
                : ['Sin datos'],
            colors: ['#4CAF50', '#FFEB3B', '#F44336', '#BDBDBD'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: { formatter: val => parseInt(val).toLocaleString('es-CO') }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartConceptoSanitario) this.chartConceptoSanitario.destroy();

        this.chartConceptoSanitario = new ApexCharts(
            document.querySelector("#graficoConceptoSanitarioContainer"),
            options
        );
        this.chartConceptoSanitario.render();
    },
    graficarCantidadNinosSentados(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Sí están sentados', 'No están sentados'] : ['Sin datos'],
            colors: ['#4CAF50', '#F44336'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: { formatter: val => parseInt(val).toLocaleString('es-CO') }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartCantidadNinosSentados) this.chartCantidadNinosSentados.destroy();

        this.chartCantidadNinosSentados = new ApexCharts(
            document.querySelector("#graficoCantidadNinosSentadosContainer"),
            options
        );
        this.chartCantidadNinosSentados.render();
    },
    graficarBateriasSanitarias(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? [
                'Sanitario Manipulador - Sí',
                'Sanitario Manipulador - No',
                'Lavamanos Manipulador - Sí',
                'Lavamanos Manipulador - No'
            ] : ['Sin datos'],
            colors: ['#4CAF50', '#F44336', '#03A9F4', '#E91E63'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ["#fff"] }
            },
            tooltip: {
                y: { formatter: val => parseInt(val).toLocaleString('es-CO') }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartBateriasSanitarias) this.chartBateriasSanitarias.destroy();

        this.chartBateriasSanitarias = new ApexCharts(
            document.querySelector("#graficoBateriasSanitariasContainer"),
            options
        );
        this.chartBateriasSanitarias.render();
    },
    graficarCercaniaContaminacion(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Sí', 'No'] : ['Sin datos'],
            colors: ['#FF5722', '#4CAF50'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ["#fff"] }
            },
            tooltip: {
                y: { formatter: val => parseInt(val).toLocaleString('es-CO') }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartCercaniaContaminacion) this.chartCercaniaContaminacion.destroy();

        this.chartCercaniaContaminacion = new ApexCharts(
            document.querySelector("#graficoCercaniaContaminacionContainer"),
            options
        );
        this.chartCercaniaContaminacion.render();
    },
    graficarZonaConflicto(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Sí', 'No'] : ['Sin datos'],
            colors: ['#E53935', '#43A047'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ["#fff"] }
            },
            tooltip: {
                y: { formatter: val => parseInt(val).toLocaleString('es-CO') }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartZonaConflicto) this.chartZonaConflicto.destroy();

        this.chartZonaConflicto = new ApexCharts(
            document.querySelector("#graficoZonaConflictoContainer"),
            options
        );
        this.chartZonaConflicto.render();
    },
    graficarAfectacionConflicto(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Algo Frecuente', 'Poco Frecuente', 'No Frecuente'] : ['Sin datos'],
            colors: ['#FB8C00', '#FDD835', '#66BB6A'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartAfectacionConflicto) this.chartAfectacionConflicto.destroy();

        this.chartAfectacionConflicto = new ApexCharts(
            document.querySelector("#graficoAfectacionConflictoContainer"),
            options
        );
        this.chartAfectacionConflicto.render();
    },
    graficarEstadoSedeEducativa(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Nuevo Activo', 'Antiguo Activo', 'Cierre Temporal'] : ['Sin datos'],
            colors: ['#66BB6A', '#29B6F6', '#EF5350'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartEstadoSedeEducativa) this.chartEstadoSedeEducativa.destroy();

        this.chartEstadoSedeEducativa = new ApexCharts(
            document.querySelector("#graficoEstadoSedeEducativaContainer"),
            options
        );
        this.chartEstadoSedeEducativa.render();
    },
    graficarEstadoTechoSedeEducativa(datos = []) {
        const hayDatos = datos.some(valor => valor > 0);

        const options = {
            chart: {
                type: 'donut',
                height: 180
            },
            series: hayDatos ? datos : [1],
            labels: hayDatos ? ['Bueno', 'Regular', 'Malo'] : ['Sin datos'],
            colors: ['#4CAF50', '#FFC107', '#F44336'],
            legend: {
                position: 'bottom',
                fontSize: '13px',
                labels: { colors: '#000' }
            },
            dataLabels: {
                enabled: hayDatos,
                formatter: val => parseInt(val).toLocaleString('es-CO'),
                style: { fontSize: '10px', colors: ['#fff'] }
            },
            tooltip: {
                y: {
                    formatter: val => parseInt(val).toLocaleString('es-CO')
                }
            },
            noData: { text: 'Sin datos disponibles' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: { show: false }
                    }
                }
            }
        };

        if (this.chartEstadoTechoSedeEducativa) this.chartEstadoTechoSedeEducativa.destroy();

        this.chartEstadoTechoSedeEducativa = new ApexCharts(
            document.querySelector("#graficoEstadoTechoSedeEducativaContainer"),
            options
        );
        this.chartEstadoTechoSedeEducativa.render();
    },

    iniciar() {
        this.graficarMenaje(datosMenaje);
        this.graficarCucharones(datosCucharones);
        this.graficarCucharonesPorcentaje(datosCucharonesPorcentaje);
        this.graficarCuchillos(datosCuchillos);
        this.graficarCuchillosPorcentaje(datosCuchillosPorcentaje);
        this.graficarOllas(datosOllas);
        this.graficarOllasPorcentaje(datosOllasPorcentaje);
        this.graficarNeveras(porcentajeNeveras);
        this.graficarCongeladores(porcentajeCongeladores);
        this.graficarEstufas(porcentajeEstufas);
        this.graficarLicuadoras(porcentajeLicuadoras);
        this.graficarTamanoNeveras(datosTamanoNeveras);
        this.graficarAlmacenamiento(porcentajeAlmacenamiento);
        this.graficarPreparacion(porcentajePreparacion);
        this.graficarAlmacenamientoTarimas(porcentajeAlmacenamientoTarimas);
        this.graficarElementosAlmacenamiento(datosElementosAlmacenamiento);
        this.graficarEstadoTechoAlmacenamiento(datosEstadoTechoAlmacenamiento);
        this.graficarEstadoParedesAlmacenamiento(datosEstadoParedesAlmacenamiento);
        this.graficarEstadoPisoAlmacenamiento(datosEstadoPisoAlmacenamiento);
        this.graficarEstadoTechoPreparacion(datosEstadoTechoPreparacion);
        this.graficarEstadoParedesPreparacion(datosEstadoParedesPreparacion);
        this.graficarEstadoPisoPreparacion(datosEstadoPisoPreparacion);
        this.graficarMaterialTechoAlmacenamiento(datosMaterialTechoAlmacenamiento);
        this.graficarMaterialParedesAlmacenamiento(datosMaterialParedesAlmacenamiento);
        this.graficarMaterialPisoAlmacenamiento(datosMaterialPisoAlmacenamiento);
        this.graficarMaterialTechoPreparacion(datosMaterialTechoPreparacion);
        this.graficarMaterialParedesPreparacion(datosMaterialParedesPreparacion);
        this.graficarMaterialPisoPreparacion(datosMaterialPisoPreparacion);
        this.graficarAccesoAgua(datosAccesoAgua);
        this.graficarObtencionAgua(datosObtencionAgua);
        this.graficarAccesoElectricidad(datosAccesoElectricidad);
        this.graficarTipoCoccion(datosTipoCoccion);
        this.graficarBasuraAlcantarillado(datosBasuraAlcantarillado);
        this.graficarDesechosOrganicos(datosDesechosOrganicos);
        this.graficarDesechosNoOrganicos(datosDesechosNoOrganicos);
        this.graficarAlmuerzoPreparado(datosAlmuerzoPreparado);
        this.graficarAlmuerzoTransportado(datosAlmuerzoTransportado);
        this.graficarComplementoPreparado(datosComplementoPreparado);
        this.graficarComplementoIndustrializado(datosComplementoIndustrializado);
        this.graficarComedorEscolar(datosComedorEscolar);
        this.graficarConceptoSanitario(datosConceptoSanitario);
        this.graficarCantidadNinosSentados(datosCantidadNinosSentados);
        this.graficarBateriasSanitarias(datosBateriasSanitarias);
        this.graficarCercaniaContaminacion(datosCercaniaContaminacion);
        this.graficarZonaConflicto(datosZonaConflicto);
        this.graficarAfectacionConflicto(datosAfectacionConflicto);
        this.graficarEstadoSedeEducativa(datosEstadoSedeEducativa);
        this.graficarEstadoTechoSedeEducativa(datosEstadoTechoSedeEducativa);

    }
};

$(function () {
    PAE_GRAFICAS.iniciar();
});
