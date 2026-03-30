document.addEventListener('DOMContentLoaded', () => {

  /* =========================
   * FILTRO DE TABLA (BUSCADOR)
   * ========================= */
  const q = document.getElementById('q');
  const tabla = document.getElementById('tabla');

  if (q && tabla && tabla.tBodies[0]) {
    const rows = Array.from(tabla.tBodies[0].rows);
    q.addEventListener('input', () => {
      const term = q.value.toLowerCase().trim();
      rows.forEach(tr => {
        tr.style.display = tr.textContent.toLowerCase().includes(term) ? '' : 'none';
      });
    });
  }

  /* =========================
   * CARGA MUNICIPIOS
   * ========================= */
  if (
    window.DEPARTAMENTO &&
    typeof DEPARTAMENTO.getMunicipiosByDepartamentoIdV2SeteraCodigoMunicipio === 'function'
  ) {
    DEPARTAMENTO.getMunicipiosByDepartamentoIdV2SeteraCodigoMunicipio(
      DEPTO_PRINCIPAL,
      MUN_INICIAL
    );
  }

  const selMun  = document.getElementById('tbl_municipio_id');
  const selTipo = document.getElementById('filtroMapa');

  /* =========================
   * CAMBIO DE MUNICIPIO
   * ========================= */
  if (selMun) {
    selMun.addEventListener('change', () => {
      const params = new URLSearchParams({
        mun: selMun.value || '',
        dep: String(DEPTO_PRINCIPAL),
        tipo: selTipo ? selTipo.value : TIPO_ACTUAL
      });

      window.location.href =
        `${window.location.origin}${window.location.pathname}?${params.toString()}`;
    });
  }

  /* =========================
   * CAMBIO DE TIPO DE DATO
   * ========================= */
  if (selTipo) {
    selTipo.addEventListener('change', () => {
      const params = new URLSearchParams({
        mun: selMun ? selMun.value : MUN_INICIAL,
        dep: String(DEPTO_PRINCIPAL),
        tipo: selTipo.value
      });

      window.location.href =
        `${window.location.origin}${window.location.pathname}?${params.toString()}`;
    });
  }

});
