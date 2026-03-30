<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require './admin/classes/DbConection.php';

echo "<h2>TEST - Verificación de Datos</h2>";
echo "<hr>";

$db = new DbConection();
$pdo = $db->openConect();

// 1. Contar registros
echo "<h3>1. Total de registros en tbl_lideres:</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM estiempo.tbl_lideres");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p><strong>Total: " . $result['total'] . "</strong></p>";

    if ($result['total'] == 0) {
        echo "<p style='color:red;'><strong>¡NO HAY DATOS EN LA TABLA!</strong></p>";
        echo "<p>Necesitas primero ingresar un líder desde el formulario.</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}

// 2. Mostrar últimos registros
echo "<h3>2. Últimos 10 registros:</h3>";
try {
    $stmt = $pdo->query("SELECT * FROM estiempo.tbl_lideres ORDER BY id DESC LIMIT 10");
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($registros) > 0) {
        echo "<table border='1' cellpadding='5' style='border-collapse:collapse; width:100%;'>";
        echo "<tr>";
        echo "<th>ID</th><th>Nombre</th><th>Apellido</th><th>Doc</th><th>Tel</th>";
        echo "<th>Tipo</th><th>Tipo Persona</th><th>Municipio ID</th><th>Usuario ID</th>";
        echo "<th>Validación</th><th>Created</th>";
        echo "</tr>";

        foreach ($registros as $r) {
            echo "<tr>";
            echo "<td>" . $r['id'] . "</td>";
            echo "<td>" . $r['nombre'] . "</td>";
            echo "<td>" . $r['apellido'] . "</td>";
            echo "<td>" . $r['identificacion_num'] . "</td>";
            echo "<td>" . $r['telefono'] . "</td>";
            echo "<td>" . ($r['tipo'] ?? 'NULL') . "</td>";
            echo "<td>" . ($r['tipo_persona'] ?? 'NULL') . "</td>";
            echo "<td>" . $r['tbl_municipio_id'] . "</td>";
            echo "<td>" . $r['tbl_usuario_id'] . "</td>";
            echo "<td>" . ($r['validacion_estado'] ?? 'NULL') . "</td>";
            echo "<td>" . $r['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p><strong>No hay registros.</strong></p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}

// 3. Probar la consulta exacta que usa cuadro_control_lideres.php
echo "<h3>3. Probando consulta con JOINs (como en cuadro_control_lideres.php):</h3>";
try {
    $sql = "
        SELECT
            L.*,
            U.nombre AS usuario,
            UV.nombre AS validado_nombre,
            C.subregion,
            C.municipio
        FROM estiempo.tbl_lideres L
        LEFT JOIN estiempo.tbl_usuarios U
            ON L.tbl_usuario_id = U.id
        LEFT JOIN estiempo.tbl_usuarios UV
            ON L.validado_por = UV.id
        LEFT JOIN estiempo.tbl_ciudades_accion_unificada C
            ON L.tbl_municipio_id = C.codigo_muncipio
        ORDER BY L.id DESC
        LIMIT 10
    ";

    echo "<pre style='background:#f0f0f0; padding:10px;'>" . htmlspecialchars($sql) . "</pre>";

    $stmt = $pdo->query($sql);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<p><strong>Resultados: " . count($resultados) . "</strong></p>";

    if (count($resultados) > 0) {
        echo "<table border='1' cellpadding='5' style='border-collapse:collapse; width:100%; font-size:12px;'>";
        echo "<tr>";
        echo "<th>ID</th><th>Nombre</th><th>Doc</th><th>Tel</th><th>Tipo</th>";
        echo "<th>Municipio</th><th>Usuario</th><th>Validación</th>";
        echo "</tr>";

        foreach ($resultados as $item) {
            echo "<tr>";
            echo "<td>" . $item['id'] . "</td>";
            echo "<td>" . $item['nombre'] . " " . $item['apellido'] . "</td>";
            echo "<td>" . $item['identificacion_num'] . "</td>";
            echo "<td>" . $item['telefono'] . "</td>";
            echo "<td>" . ($item['tipo'] ?? 'NULL') . "</td>";
            echo "<td>" . ($item['municipio'] ?? 'NULL') . "</td>";
            echo "<td>" . ($item['usuario'] ?? 'NULL') . "</td>";
            echo "<td>" . ($item['validacion_estado'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color:orange;'><strong>La consulta con JOINs no devolvió resultados.</strong></p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red'>Error ejecutando consulta: " . $e->getMessage() . "</p>";
}

// 4. Verificar archivo que se está usando
echo "<h3>4. Verificando qué archivo se incluye:</h3>";
$liderFile = './admin/classes/Lider.php';
$lideresFile = './admin/classes/Lideres.php';

echo "<p>Lider.php existe: " . (file_exists($liderFile) ? '<strong>SÍ</strong>' : 'NO') . "</p>";
echo "<p>Lideres.php existe: " . (file_exists($lideresFile) ? '<strong>SÍ</strong>' : 'NO') . "</p>";

echo "<h3>5. Probando método Lideres::getAll():</h3>";
include './admin/classes/Lider.php';
$resultado = Lideres::getAll(null);
echo "<p>Valid: " . ($resultado['output']['valid'] ? 'true' : 'false') . "</p>";
echo "<p>Cantidad: " . count($resultado['output']['response']) . "</p>";
echo "<pre>" . print_r($resultado, true) . "</pre>";

$db->closeConect();
?>
