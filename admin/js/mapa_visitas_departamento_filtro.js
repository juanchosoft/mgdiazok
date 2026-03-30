$(document).on("ready", initDashboard);

let isUpdating = false;
let updateHistoryDebounce;

function initDashboard() {}

function debounce(fn, wait) {
  let t;
  return (...args) => {
    clearTimeout(t);
    t = setTimeout(() => fn.apply(null, args), wait);
  };
}

function updateUrlFiltro(eventOrValue) {
  if (isUpdating) return;
  const filtro = (eventOrValue && eventOrValue.value) || eventOrValue || "lideres";
  const currentUrl = new URL(window.location.href);
  updateSelectWithoutTrigger("#filtro", filtro);

  const run = () => {
    currentUrl.searchParams.set("filtro", filtro);
    window.history.pushState({}, "", currentUrl);
    $.ajax({
      url: currentUrl.toString(),
      type: "POST",
      success: function (response) {
        const $response = $(response);
        const updatedContent = $response.find("#contenido-mapa").html();
        if (updatedContent !== undefined) $("#contenido-mapa").html(updatedContent);
        const tablaPuntajes = $response.find("#tablaPuntajes").html();
        if (tablaPuntajes !== undefined) $("#tablaPuntajes").html(tablaPuntajes);
      },
      error: function (error) {
        console.error("Error al cargar contenido:", error);
      }
    });
  };

  clearTimeout(updateHistoryDebounce);
  updateHistoryDebounce = setTimeout(run, 500);
}

function updateSelectWithoutTrigger(selectId, value) {
  const $select = $(selectId);
  if ($select.length === 0) return;
  isUpdating = true;
  $select.off("change._programmatic");
  $select.val(value);
  setTimeout(() => { isUpdating = false; }, 0);
}

(() => {
  'use strict';

  const qs  = (sel, ctx = document) => ctx.querySelector(sel);
  const qsa = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));
  const showLoader = (on = true) => { const el = qs('.loader-bg'); if (el) el.style.display = on ? 'block' : 'none'; };

  const filtroSel = qs('#filtro');
  if (filtroSel) {
    filtroSel.addEventListener('change', (e) => {
      showLoader(true);
      try {
        const url = new URL(window.location.href);
        url.searchParams.set('filtro', e.target.value);
        window.location.replace(url.toString());
      } catch {
        window.location.href = '?filtro=' + encodeURIComponent(e.target.value);
      }
    }, { passive: true });
  }

  document.addEventListener('click', (e) => {
    const target = e.target.closest('.mapaClick');
    if (!target) return;
    const url = target.dataset.url;
    if (url) window.location.assign(url);
  }, { passive: true });

  let prefetchLink;
  document.addEventListener('mouseenter', (e) => {
    const target = e.target.closest('.mapaClick');
    if (!target || !target.dataset.url) return;
    if (prefetchLink) prefetchLink.remove();
    prefetchLink = document.createElement('link');
    prefetchLink.rel = 'prefetch';
    prefetchLink.href = target.dataset.url;
    document.head.appendChild(prefetchLink);
  }, { capture: true });

  const initTooltips = () => {
    if (window.bootstrap && typeof bootstrap.Tooltip === 'function') {
      qsa('img').forEach(img => {
        img.setAttribute('data-bs-toggle', 'tooltip');
        img.setAttribute('data-bs-placement', 'left');
        new bootstrap.Tooltip(img);
      });
    }
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initTooltips, { once: true });
  } else {
    initTooltips();
  }

  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Enter' && e.key !== ' ') return;
    const target = e.target.closest('.mapaClick');
    if (!target) return;
    e.preventDefault();
    const url = target.dataset.url;
    if (url) window.location.assign(url);
  });

  const markNavigable = () => {
    qsa('.mapaClick').forEach(el => {
      el.setAttribute('role', 'link');
      if (!el.hasAttribute('tabindex')) el.setAttribute('tabindex', '0');
    });
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', markNavigable, { once: true });
  } else {
    markNavigable();
  }
})();
