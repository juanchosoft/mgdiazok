<?php
session_start();
require './admin/classes/DbConection.php';

echo "<h2>DEBUG - Verificación de Líderes</h2>";
echo "<hr>";

$db = new DbConection();
$pdo = $db->openConect();

// 1. Contar registros en tbl_lideres
echo "<h3>1. Total de registros en tbl_lideres:</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM " . $db->getTable('tbl_lideres'));
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p><strong>Total de registros: " . $result['total'] . "</strong></p>";
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}

// 2. Mostrar últimos 5 registros
echo "<h3>2. Últimos 5 registros:</h3>";
try {
    $stmt = $pdo->query("SELECT * FROM " . $db->getTable('tbl_lideres') . " ORDER BY id DESC LIMIT 5");
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($registros) > 0) {
        echo "<table border='1' cellpadding='5' style='border-collapse:collapse'>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Identificación</th><th>Teléfono</th><th>Municipio ID</th><th>Usuario ID</th><th>Created At</th></tr>";
        foreach ($registros as $r) {
            echo "<tr>";
            echo "<td>" . $r['id'] . "</td>";
            echo "<td>" . $r['nombre'] . "</td>";
            echo "<td>" . $r['apellido'] . "</td>";
            echo "<td>" . $r['identificacion_num'] . "</td>";
            echo "<td>" . $r['telefono'] . "</td>";
            echo "<td>" . $r['tbl_municipio_id'] . "</td>";
            echo "<td>" . $r['tbl_usuario_id'] . "</td>";
            echo "<td>" . $r['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p><strong>No hay registros en la tabla.</strong></p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}

// 3. Probar el método getAll de Lideres
echo "<h3>3. Probando Lideres::getAll(null):</h3>";
try {
    include './admin/classes/Lideres.php';
    $resultado = Lideres::getAll(null);

    echo "<p><strong>Valid:</strong> " . ($resultado['output']['valid'] ? 'true' : 'false') . "</p>";
    echo "<p><strong>Cantidad de resultados:</strong> " . count($resultado['output']['response']) . "</p>";

    if (count($resultado['output']['response']) > 0) {
        echo "<table border='1' cellpadding='5' style='border-collapse:collapse'>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Doc</th><th>Tel</th><th>Municipio</th><th>Usuario</th></tr>";
        foreach ($resultado['output']['response'] as $item) {
            echo "<tr>";
            echo "<td>" . ($item['id'] ?? 'N/A') . "</td>";
            echo "<td>" . ($item['nombre'] ?? 'N/A') . "</td>";
            echo "<td>" . ($item['apellido'] ?? 'N/A') . "</td>";
            echo "<td>" . ($item['identificacion_num'] ?? 'N/A') . "</td>";
            echo "<td>" . ($item['telefono'] ?? 'N/A') . "</td>";
            echo "<td>" . ($item['municipio'] ?? 'N/A') . "</td>";
            echo "<td>" . ($item['usuario'] ?? 'N/A') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p><strong>El método getAll() no devolvió registros.</strong></p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red'>Error al ejecutar Lideres::getAll(): " . $e->getMessage() . "</p>";
}

// 4. Verificar las tablas relacionadas
echo "<h3>4. Verificar tabla de usuarios:</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM " . $db->getTable('tbl_usuarios'));
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p><strong>Total de usuarios: " . $result['total'] . "</strong></p>";
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}

echo "<h3>5. Verificar tabla de ciudades:</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM " . $db->getTable('tbl_ciudades_accion_unificada'));
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p><strong>Total de ciudades: " . $result['total'] . "</strong></p>";
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}

// 6. Ejecutar la consulta exacta del getAll
echo "<h3>6. Ejecutar consulta SQL directa (como en getAll):</h3>";
try {
    $sql = "
        SELECT
            L.*,
            U.nombre AS usuario,
            UV.nombre AS validado_nombre,
            C.subregion,
            C.municipio
        FROM " . $db->getTable('tbl_lideres') . " L
        LEFT JOIN " . $db->getTable('tbl_usuarios') . " U
            ON L.tbl_usuario_id = U.id
        LEFT JOIN " . $db->getTable('tbl_usuarios') . " UV
            ON L.validado_por = UV.id
        LEFT JOIN " . $db->getTable('tbl_ciudades_accion_unificada') . " C
            ON L.tbl_municipio_id = C.codigo_muncipio
        ORDER BY L.id ASC
    ";

    echo "<p><strong>SQL ejecutada:</strong></p>";
    echo "<pre style='background:#f0f0f0; padding:10px; overflow:auto'>" . htmlspecialchars($sql) . "</pre>";

    $stmt = $pdo->query($sql);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<p><strong>Resultados obtenidos: " . count($resultados) . "</strong></p>";

    if (count($resultados) > 0) {
        echo "<table border='1' cellpadding='5' style='border-collapse:collapse; font-size:12px;'>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Doc</th><th>Tel</th><th>Municipio ID</th><th>Municipio Nombre</th><th>Usuario</th></tr>";
        foreach ($resultados as $item) {
            echo "<tr>";
            echo "<td>" . ($item['id'] ?? 'N/A') . "</td>";
            echo "<td>" . ($item['nombre'] ?? 'N/A') . "</td>";
            echo "<td>" . ($item['apellido'] ?? 'N/A') . "</td>";
            echo "<td>" . ($item['identificacion_num'] ?? 'N/A') . "</td>";
            echo "<td>" . ($item['telefono'] ?? 'N/A') . "</td>";
            echo "<td>" . ($item['tbl_municipio_id'] ?? 'N/A') . "</td>";
            echo "<td>" . ($item['municipio'] ?? 'N/A') . "</td>";
            echo "<td>" . ($item['usuario'] ?? 'N/A') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "<p style='color:red'>Error ejecutando SQL: " . $e->getMessage() . "</p>";
}

$db->closeConect();

echo "<hr>";
echo "<p><a href='cuadro_control_lideres.php'>Ir a Cuadro Control Líderes</a></p>";
?>
