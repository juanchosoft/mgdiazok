<?php
require_once __DIR__ . '/../db/colores.php';

/* Escape seguro */
function e(string $v): string {
  return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

/* Rangos */
$buckets = [
  ['key'=>'0',        'label'=>'0',        'desc'=>'Sin datos',  'range'=>[0,0],              'hex'=>getColorByNum(0)],
  ['key'=>'1-50',     'label'=>'1–50',     'desc'=>'Bajo',       'range'=>[1,50],             'hex'=>getColorByNum(1)],
  ['key'=>'51-100',   'label'=>'51–100',   'desc'=>'Medio',      'range'=>[51,100],           'hex'=>getColorByNum(51)],
  ['key'=>'101-150',  'label'=>'101–150',  'desc'=>'Alto',       'range'=>[101,150],          'hex'=>getColorByNum(101)],
  ['key'=>'151+',     'label'=>'151+',     'desc'=>'Muy alto',   'range'=>[151, PHP_INT_MAX], 'hex'=>getColorByNum(151)],
];

/* Conteo */
$counts = array_fill_keys(array_column($buckets, 'key'), 0);
$hasCounts = isset($santander) && is_array($santander) && !empty($santander);

if ($hasCounts) {
  foreach ($santander as $mun) {
    $n = isset($mun['num_val']) ? (int)$mun['num_val'] : 0;

    if ($n === 0)       $counts['0']++;
    elseif ($n <= 50)   $counts['1-50']++;
    elseif ($n <= 100)  $counts['51-100']++;
    elseif ($n <= 150)  $counts['101-150']++;
    else                $counts['151+']++;
  }
} else {
  $counts = null;
}

$total = ($counts !== null) ? array_sum($counts) : null;
?>

<style>
/* ====== LEYENDA COMPACTA / DASHBOARD ======
   Diseñada para panel pequeño (280-320px), sin romper layout */
.legend-compact{
  --bg:#ffffff;
  --soft:#f8fafc;
  --line:rgba(0,0,0,.08);
  --text:#0f172a;
  --muted:#64748b;
  --radius:14px;
  --shadow:0 10px 22px rgba(0,0,0,.08);

  width:100%;
  max-width:100%;
}

.legend-compact .box{
  background: var(--bg);
  border: 1px solid var(--line);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  overflow: hidden;
}

/* Header compacto */
.legend-compact .head{
  padding: 10px 12px;
  border-bottom: 1px solid var(--line);
  display:flex;
  justify-content:space-between;
  align-items:flex-start;
  gap:10px;
}

.legend-compact .title{
  margin:0;
  font-size:.92rem;
  font-weight:950;
  color:var(--text);
  display:flex;
  align-items:center;
  gap:.55rem;
  line-height:1.1;
}

.legend-compact .dot{
  width:9px;height:9px;border-radius:50%;
  background:#2563eb;
  box-shadow: 0 0 0 6px rgba(37,99,235,.12);
}

.legend-compact .sub{
  margin:.25rem 0 0 0;
  font-size:.78rem;
  color:var(--muted);
  line-height:1.2;
}

/* Total pill */
.legend-compact .total{
  text-align:right;
  flex:0 0 auto;
}
.legend-compact .total .pill{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  min-width: 38px;
  height: 28px;
  padding: 0 10px;
  border-radius: 999px;
  background: rgba(15,23,42,.06);
  color: var(--text);
  font-weight: 950;
  font-size: .85rem;
  border: 1px solid rgba(0,0,0,.06);
}
.legend-compact .total small{
  display:block;
  margin-top:2px;
  font-size:.7rem;
  color:var(--muted);
}

/* Body */
.legend-compact .body{
  padding: 10px 12px 12px;
  background: linear-gradient(180deg, var(--bg), var(--soft));
}

/* Tabla ultracompacta (NO rompe columnas) */
.legend-compact table{
  width:100%;
  border-collapse:separate;
  border-spacing: 0 .45rem;
  table-layout: fixed; /* clave: no se revienta */
  margin:0;
}

.legend-compact thead th{
  font-size:.68rem;
  text-transform:uppercase;
  letter-spacing:.55px;
  font-weight:950;
  color:#475569;
  padding:.25rem .35rem;
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
}

.legend-compact tbody tr{
  background:#fff;
  border:1px solid var(--line);
  box-shadow: 0 6px 14px rgba(0,0,0,.06);
  transition: transform .15s ease, box-shadow .15s ease;
}

.legend-compact tbody tr:hover{
  transform: translateY(-1px);
  box-shadow: 0 10px 22px rgba(0,0,0,.10);
}

.legend-compact td{
  padding:.48rem .35rem;
  font-size:.82rem;
  color:var(--text);
  vertical-align:middle;
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
}

.legend-compact tbody tr td:first-child{
  border-top-left-radius: 12px;
  border-bottom-left-radius: 12px;
  text-align:center;
}

.legend-compact tbody tr td:last-child{
  border-top-right-radius: 12px;
  border-bottom-right-radius: 12px;
  text-align:right;
}

/* Column widths (panel pequeño) */
.legend-compact .col-color{ width:52px; }
.legend-compact .col-range{ width:78px; }
.legend-compact .col-desc{ width:auto; } /* ocupa lo que queda */
.legend-compact .col-count{ width:74px; }

/* Chip color más pequeño pero visible */
.legend-compact .chip{
  width:22px;
  height:22px;
  border-radius:7px;
  display:inline-block;
  border:2px solid #fff;
  box-shadow: 0 0 0 1px rgba(0,0,0,.15), 0 5px 10px rgba(0,0,0,.12);
}

/* Badge rango compacto */
.legend-compact .range{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  min-width: 52px;
  padding: .22rem .45rem;
  border-radius:999px;
  background: rgba(15,23,42,.06);
  border: 1px solid rgba(0,0,0,.06);
  font-weight:950;
  font-size:.78rem;
}

/* Count pill compacto */
.legend-compact .count{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  min-width: 34px;
  padding: .22rem .5rem;
  border-radius:999px;
  background: rgba(37,99,235,.10);
  border: 1px solid rgba(37,99,235,.18);
  font-weight:950;
  font-size:.8rem;
  color:#0f172a;
}

/* Footer minimal */
.legend-compact .foot{
  padding: 8px 12px;
  border-top: 1px solid var(--line);
  display:flex;
  justify-content:space-between;
  align-items:center;
  font-size:.8rem;
  color:#475569;
  background:#fff;
}
.legend-compact .foot b{ color:var(--text); }

/* Si el panel es MUY angosto: ocultamos descripción */
@media (max-width: 340px){
  .legend-compact .col-desc,
  .legend-compact td.col-desc{ display:none; }
  .legend-compact .col-range{ width:90px; }
}
</style>

<div class="legend-compact" role="region" aria-label="Leyenda de riesgo">
  <div class="box">

    <div class="head">
      <div>
        <h6 class="title"><span class="dot"></span> Leyenda de Riesgo</h6>
        <p class="sub">Rangos y color correspondiente</p>
      </div>

      <?php if ($total !== null): ?>
        <div class="total">
          <span class="pill"><?= number_format($total) ?></span>
          <small>Total</small>
        </div>
      <?php endif; ?>
    </div>

    <div class="body">
      <table aria-label="Tabla de rangos">
        <thead>
          <tr>
            <th class="col-color">Color</th>
            <th class="col-range">Rango</th>
            <th class="col-desc">Desc.</th>
            <?php if ($total !== null): ?>
              <th class="col-count">Mun.</th>
            <?php endif; ?>
          </tr>
        </thead>

        <tbody>
          <?php foreach ($buckets as $row): ?>
            <tr>
              <td class="col-color">
                <span class="chip" style="background:<?= e($row['hex']) ?>;" title="<?= e($row['hex']) ?>"></span>
              </td>

              <td class="col-range">
                <span class="range"><?= e($row['label']) ?></span>
              </td>

              <td class="col-desc">
                <?= e($row['desc']) ?>
              </td>

              <?php if ($total !== null): ?>
                <td class="col-count">
                  <span class="count"><?= number_format((int)($counts[$row['key']] ?? 0)) ?></span>
                </td>
              <?php endif; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php if ($total !== null): ?>
      <div class="foot">
        <span>Total municipios</span>
        <b><?= number_format($total) ?></b>
      </div>
    <?php endif; ?>

  </div>
</div>
