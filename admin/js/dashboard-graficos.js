/* =========================================================
   DASHBOARD – GRÁFICOS Y KPIs (ApexCharts)
   - KPIs Radial (4)
   - Donuts Distribución (A, B, C)
   ========================================================= */

(function () {

  // Evitar duplicados
  const kpiCharts = {};
  const donutCharts = {};

  // -----------------------------
  // Helpers
  // -----------------------------
  function getEl(selector) {
    return document.querySelector(selector);
  }

  function safeDestroy(map, key) {
    if (map[key]) {
      try { map[key].destroy(); } catch (e) {}
      delete map[key];
    }
  }

  function getChartHeight(selector, fallback = 220) {
    const el = getEl(selector);
    if (!el) return fallback;

    const rect = el.getBoundingClientRect();
    // Si el contenedor aún no tiene alto (layout no terminó), usa fallback
    return Math.max(Math.round(rect.height), fallback);
  }

  function retryRender(fn, tries = 6, delay = 180) {
    let t = 0;
    const tick = () => {
      const ok = fn();
      if (ok) return;
      t++;
      if (t >= tries) return;
      setTimeout(tick, delay);
    };
    tick();
  }

  // -----------------------------
  // KPI RADIAL
  // -----------------------------
  function renderKpiRadial(selector, value, label, color) {
    const el = getEl(selector);
    if (!el || typeof ApexCharts === 'undefined') return false;

    safeDestroy(kpiCharts, selector);

    const options = {
      series: [Number(value || 0)],
      chart: {
        type: 'radialBar',
        height: 180,
        sparkline: { enabled: true }
      },
      plotOptions: {
        radialBar: {
          startAngle: -90,
          endAngle: 90,
          hollow: { size: '65%' },
          track: { background: '#eee' },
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
              formatter: val => Number(val || 0).toLocaleString()
            }
          }
        }
      },
      labels: [label],
      colors: [color]
    };

    kpiCharts[selector] = new ApexCharts(el, options);
    kpiCharts[selector].render();
    return true;
  }

  function initDashboardKpis(data) {
    if (!data) return;

    renderKpiRadial('#chartVisitas',       data.visitas,       'CPS',       '#198754');
    renderKpiRadial('#chartColaboradores', data.colaboradores, 'Colaboradores', '#0d6efd');
    renderKpiRadial('#chartLideres',       data.lideres,       'Líderes',       '#dc3545');
    renderKpiRadial('#chartReuniones',     data.reuniones,     'Mesas Validadas',     '#ffc107');
  }

  // -----------------------------
  // DONUTS (Distribución A/B/C)
  // -----------------------------
  function renderDonut(selector, series, labels, colors) {
    const el = getEl(selector);
    if (!el || typeof ApexCharts === 'undefined') return false;

    const height = getChartHeight(selector, 220);

    safeDestroy(donutCharts, selector);

    // Normalización
    const s = Array.isArray(series) ? series.map(n => Number(n || 0)) : [0];
    const lbs = Array.isArray(labels) ? labels : [];
    const cols = Array.isArray(colors) ? colors : undefined;

    const options = {
      series: s,
      chart: {
        type: 'donut',
        height: height,
        animations: { enabled: true },
        toolbar: { show: false }
      },
      labels: lbs,
      legend: {
        show: true,
        position: 'bottom',
        fontSize: '12px',
        itemMargin: { horizontal: 10, vertical: 4 }
      },
      dataLabels: { enabled: false },
      stroke: { width: 0 },
      plotOptions: {
        pie: {
          donut: {
            size: '70%',
            labels: {
              show: true,
              name: { show: true, fontSize: '12px', fontWeight: 700, offsetY: 12 },
              value: {
                show: true,
                fontSize: '18px',
                fontWeight: 900,
                offsetY: -8,
                formatter: (val) => Number(val || 0).toLocaleString()
              },
              total: {
                show: true,
                showAlways: true,
                label: 'Total',
                fontSize: '12px',
                fontWeight: 800,
                formatter: (w) => {
                  const total = w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                  return Number(total || 0).toLocaleString();
                }
              }
            }
          }
        }
      },
      tooltip: {
        y: {
          formatter: (val) => Number(val || 0).toLocaleString()
        }
      },
      ...(cols ? { colors: cols } : {})
    };

    donutCharts[selector] = new ApexCharts(el, options);
    donutCharts[selector].render();
    return true;
  }

  /**
   * Inicializa donuts desde window.DASHBOARD_DONUTS
   * Formato esperado:
   * window.DASHBOARD_DONUTS = {
   *   donutA: { series:[..], labels:[..], colors:[..] },
   *   donutB: { series:[..], labels:[..], colors:[..] },
   *   donutC: { series:[..], labels:[..], colors:[..] }
   * }
   */
  function initDashboardDonuts(d) {
    if (!d) return;

    // Reintento por si el contenedor aún no tiene tamaño
    retryRender(() => renderDonut('#chartDonutA', d?.donutA?.series, d?.donutA?.labels, d?.donutA?.colors));
    retryRender(() => renderDonut('#chartDonutB', d?.donutB?.series, d?.donutB?.labels, d?.donutB?.colors));
    retryRender(() => renderDonut('#chartDonutC', d?.donutC?.series, d?.donutC?.labels, d?.donutC?.colors));
  }

  // -----------------------------
  // Reflow / Resize (clave para que no se corte y no haya scroll)
  // -----------------------------
  function forceResizeAll() {
    Object.values(kpiCharts).forEach(ch => {
      try { ch && ch.render && ch.updateOptions({}, false, true); } catch(e) {}
    });
    Object.values(donutCharts).forEach((ch, idx) => {
      try {
        const sel = Object.keys(donutCharts)[idx];
        const h = getChartHeight(sel, 220);
        ch.updateOptions({ chart: { height: h } }, false, true);
      } catch(e) {}
    });
  }

  window.addEventListener('resize', () => {
    setTimeout(forceResizeAll, 120);
  });

  // -----------------------------
  // API global mínima
  // -----------------------------
  window.DashboardGraficos = {
    initKpis: initDashboardKpis,
    initDonuts: initDashboardDonuts
  };

  // Auto-init donuts si existen
  document.addEventListener('DOMContentLoaded', () => {
    if (window.DASHBOARD_DONUTS) {
      window.DashboardGraficos.initDonuts(window.DASHBOARD_DONUTS);
    }
    // reflow extra para layouts con grid/cards
    setTimeout(forceResizeAll, 250);
    setTimeout(forceResizeAll, 900);
  });

})();
