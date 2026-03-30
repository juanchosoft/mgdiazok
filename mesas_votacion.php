<?php
require './admin/include/generic_classes.php';

$pdo = Database::getCon();

$sql = "
  SELECT 
    mesa,
    puesto_votacion,
    municipio_puesto,
    direccion_puesto,
    nombre,
    apellido,
    contratista
  FROM tbl_lideres
  ORDER BY municipio_puesto, puesto_votacion, mesa, apellido, nombre
";

$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Agrupar datos
$data = [];
foreach ($rows as $r) {
  $key = $r['mesa'] . '|' . $r['puesto_votacion'] . '|' . $r['municipio_puesto'];
  $data[$key]['info'] = [
    'mesa' => $r['mesa'],
    'puesto' => $r['puesto_votacion'],
    'municipio' => $r['municipio_puesto'],
    'direccion' => $r['direccion_puesto']
  ];
  $data[$key]['personas'][] = [
    'nombre' => $r['nombre'] . ' ' . $r['apellido'],
    'contratista' => $r['contratista']
  ];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Listado por Mesa y Puesto</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
@media print {
  .no-print { display: none; }
  body { background: #fff; }
}

.section-box {
  border: 1px solid #dee2e6;
  border-radius: 12px;
  padding: 16px;
  margin-bottom: 24px;
  page-break-inside: avoid;
}

.section-title {
  font-weight: 700;
  font-size: 18px;
  margin-bottom: 4px;
}

.section-subtitle {
  color: #6c757d;
  font-size: 14px;
  margin-bottom: 12px;
}
</style>
</head>

<body class="container my-4">

<div class="d-flex justify-content-between align-items-center mb-4 no-print">
  <h3 class="mb-0">Listado por Mesa y Puesto de Votación</h3>
  <button onclick="window.print()" class="btn btn-primary">
    🖨️ Imprimir
  </button>
</div>

<?php foreach ($data as $grupo): ?>
  <div class="section-box">
    
    <div class="section-title">
      Mesa <?= htmlspecialchars($grupo['info']['mesa']) ?> – 
      <?= htmlspecialchars($grupo['info']['puesto']) ?>
    </div>

    <div class="section-subtitle">
      Municipio: <?= htmlspecialchars($grupo['info']['municipio']) ?><br>
      Dirección: <?= htmlspecialchars($grupo['info']['direccion']) ?>
    </div>

    <table class="table table-bordered table-sm">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Nombre completo</th>
          <th>Contratista</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($grupo['personas'] as $i => $p): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td><?= htmlspecialchars($p['contratista']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>
<?php endforeach; ?>

</body>
</html>
