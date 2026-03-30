<?php
/**
 * Ejemplo de uso de las funcionalidades implementadas:
 * 1. Contar líderes por código de municipio
 * 2. Manejo de fechas en formato timestamp
 */

require_once 'classes/Dashboard.php';
require_once 'classes/Reuniones.php';

// Ejemplo 1: Contar líderes por código de municipio
echo "=== EJEMPLO 1: Contar líderes por municipio ===\n";

// Supongamos que tienes el código de municipio
$codigo_municipio = 123; // Reemplaza con un código real

// Usar el método estático para contar líderes
$total_lideres = Dashboard::contarLideresPorMunicipio($codigo_municipio);
echo "Municipio {$codigo_municipio} tiene {$total_lideres} líderes\n\n";

// Ejemplo 2: Manejo de fechas para timestamp
echo "=== EJEMPLO 2: Conversión de fecha a timestamp ===\n";

// Simular datos de entrada como los que recibes
$rqst_ejemplo = [
    'id' => 0, // Nuevo registro
    'tbl_departamento_id' => 1,
    'tbl_municipio_id' => 123,
    'date' => '01/08/2025', // Fecha en formato DD/MM/YYYY
    'cantidad' => 50,
    'temas' => 'Reunión de líderes comunitarios',
    'tbl_candidato_id' => 1,
    'observaciones' => 'Primera reunión del año',
    'tipo' => 'presencial'
];

echo "Fecha original: {$rqst_ejemplo['date']}\n";

// Convertir fecha usando la lógica implementada
$date = $rqst_ejemplo['date'];
$dateObject = DateTime::createFromFormat('d/m/Y', $date);
if ($dateObject) {
    $fecha_timestamp = $dateObject->format('Y-m-d H:i:s');
    echo "Fecha convertida para timestamp: {$fecha_timestamp}\n";
    
    // También puedes obtener solo la fecha sin hora
    $fecha_solo_dia = $dateObject->format('Y-m-d') . ' 00:00:00';
    echo "Fecha solo día: {$fecha_solo_dia}\n";
} else {
    echo "Error: Formato de fecha inválido\n";
}

echo "\n=== EJEMPLO 3: Uso combinado ===\n";

// Ejemplo de cómo podrías usar ambas funcionalidades juntas
$municipios_ejemplo = [123, 456, 789]; // Códigos de municipios

foreach ($municipios_ejemplo as $municipio) {
    $lideres = Dashboard::contarLideresPorMunicipio($municipio);
    echo "Municipio {$municipio}: {$lideres} líderes\n";
    
    // Clasificar según los buckets de Dashboard.php
    if ($lideres == 0) {
        $categoria = "Sin líderes";
        $color = "#FFFFFF";
    } elseif ($lideres >= 1 && $lideres <= 2) {
        $categoria = "Bajo";
        $color = "#DC143C";
    } elseif ($lideres >= 3 && $lideres <= 4) {
        $categoria = "Medio";
        $color = "#FFFF00";
    } elseif ($lideres >= 5 && $lideres <= 6) {
        $categoria = "Alto";
        $color = "#4169E1";
    } else {
        $categoria = "Muy alto";
        $color = "#62af0a";
    }
    
    echo "  -> Categoría: {$categoria} (Color: {$color})\n";
}

echo "\n=== NOTAS IMPORTANTES ===\n";
echo "1. El campo 'created_at' en tbl_lideres es de tipo TIMESTAMP\n";
echo "2. Las fechas se convierten de DD/MM/YYYY a Y-m-d H:i:s\n";
echo "3. El método Dashboard::contarLideresPorMunicipio() es estático\n";
echo "4. Siempre valida el formato de fecha antes de procesar\n";
?>