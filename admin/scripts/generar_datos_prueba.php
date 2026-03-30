<?php
/**
 * Script para generar archivo Excel de prueba con datos de ejemplo
 * Ejecutar desde terminal: php generar_datos_prueba.php
 */

require_once __DIR__ . '/../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Lideres');

// Encabezados del nuevo formato (21 columnas)
$headers = [
    'A' => 'Nombre Completo *',
    'B' => 'Tipo ID *',
    'C' => 'Número ID *',
    'D' => 'Profesión',
    'E' => 'Fecha Nacimiento',
    'F' => 'Secretaría',
    'G' => 'Contratista',
    'H' => 'Email',
    'I' => 'Teléfono *',
    'J' => 'Departamento *',
    'K' => 'Municipio *',
    'L' => 'Oficina Secretaría (ID)',
    'M' => 'Oficina',
    'N' => 'Hospital',
    'O' => 'Descentralizado',
    'P' => 'Empresa Amiga',
    'Q' => 'Asesor',
    'R' => 'Líder Amigo',
    'S' => 'Senado',
    'T' => 'Cámara',
    'U' => 'Observaciones'
];

// Escribir encabezados
foreach ($headers as $col => $title) {
    $sheet->setCellValue($col . '1', $title);
}

// Estilo para encabezados
$headerStyle = [
    'font' => [
        'bold' => true,
        'color' => ['rgb' => 'FFFFFF'],
        'size' => 11
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => '0D6EFD']
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => '000000']
        ]
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER,
        'wrapText' => true
    ]
];

$sheet->getStyle('A1:U1')->applyFromArray($headerStyle);

// Datos de prueba (5 registros)
$datosPrueba = [
    // Fila 2 - Datos completos básicos
    [
        'A' => 'María Fernanda López García',
        'B' => 'CC',
        'C' => '1098765432',
        'D' => 'Ingeniera de Sistemas',
        'E' => '1990-03-15',
        'F' => 'Secretaría de Gobierno',
        'G' => 'Contratista Prueba 1',
        'H' => 'maria.lopez@correo.com',
        'I' => '3101234567',
        'J' => 'Santander',
        'K' => 'Bucaramanga',
        'L' => '',  // Oficina Secretaría
        'M' => '',  // Oficina
        'N' => '',  // Hospital
        'O' => '',  // Descentralizado
        'P' => '',  // Empresa Amiga
        'Q' => '',  // Asesor
        'R' => '',  // Líder Amigo
        'S' => 'si',
        'T' => 'no',
        'U' => 'Líder de prueba 1'
    ],
    // Fila 3 - Sin email
    [
        'A' => 'Carlos Andrés Martínez Ruiz',
        'B' => 'CC',
        'C' => '91234567',
        'D' => 'Abogado',
        'E' => '1985-07-22',
        'F' => 'Secretaría de Hacienda',
        'G' => 'Contratista Prueba 2',
        'H' => '',
        'I' => '3209876543',
        'J' => 'Santander',
        'K' => 'Floridablanca',
        'L' => '',
        'M' => '',
        'N' => '',
        'O' => '',
        'P' => '',
        'Q' => '',
        'R' => '',
        'S' => 'no',
        'T' => 'si',
        'U' => 'Líder de prueba 2 - sin email'
    ],
    // Fila 4 - Datos mínimos obligatorios (sin secretaría)
    [
        'A' => 'Ana Patricia Gómez',
        'B' => 'CC',
        'C' => '63987654',
        'D' => '',
        'E' => '',
        'F' => '',  // Sin secretaría
        'G' => '',
        'H' => '',
        'I' => '3157894561',
        'J' => 'Santander',
        'K' => 'Girón',
        'L' => '',
        'M' => '',
        'N' => '',
        'O' => '',
        'P' => '',
        'Q' => '',
        'R' => '',
        'S' => 'no',
        'T' => 'no',
        'U' => ''
    ],
    // Fila 5 - Con cédula extranjería
    [
        'A' => 'Juan Pablo Rodríguez Díaz',
        'B' => 'CE',
        'C' => '987654321',
        'D' => 'Médico',
        'E' => '1978-11-30',
        'F' => 'Secretaría de Salud',
        'G' => 'Contratista Salud',
        'H' => 'juan.rodriguez@hospital.com',
        'I' => '3184567890',
        'J' => 'Santander',
        'K' => 'Piedecuesta',
        'L' => '',
        'M' => '',
        'N' => '',
        'O' => '',
        'P' => '',
        'Q' => '',
        'R' => '',
        'S' => 'si',
        'T' => 'si',
        'U' => 'Líder médico'
    ],
    // Fila 6 - Con todos los campos llenos
    [
        'A' => 'Laura Sofía Hernández Parra',
        'B' => 'CC',
        'C' => '1102345678',
        'D' => 'Contadora',
        'E' => '1992-05-18',
        'F' => 'Secretaría de Gobierno',
        'G' => 'Contratista Completo',
        'H' => 'laura.hernandez@ejemplo.com',
        'I' => '3001112233',
        'J' => 'Santander',
        'K' => 'Bucaramanga',
        'L' => '',
        'M' => '',
        'N' => '',
        'O' => '',
        'P' => '',
        'Q' => '',
        'R' => '',
        'S' => 'no',
        'T' => 'no',
        'U' => 'Prueba completa de todos los campos básicos'
    ]
];

// Escribir datos de prueba
$row = 2;
foreach ($datosPrueba as $datos) {
    foreach ($datos as $col => $value) {
        $sheet->setCellValue($col . $row, $value);
    }
    $row++;
}

// Estilo para datos
$dataStyle = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => 'CCCCCC']
        ]
    ]
];
$sheet->getStyle('A2:U6')->applyFromArray($dataStyle);

// Ajustar anchos de columnas
$columnWidths = [
    'A' => 35, 'B' => 12, 'C' => 15, 'D' => 25, 'E' => 15,
    'F' => 30, 'G' => 25, 'H' => 35, 'I' => 15, 'J' => 15,
    'K' => 15, 'L' => 22, 'M' => 12, 'N' => 12, 'O' => 15,
    'P' => 15, 'Q' => 12, 'R' => 12, 'S' => 10, 'T' => 10, 'U' => 45
];

foreach ($columnWidths as $col => $width) {
    $sheet->getColumnDimension($col)->setWidth($width);
}

// Altura de la fila de encabezados
$sheet->getRowDimension(1)->setRowHeight(25);

// Guardar archivo
$writer = new Xlsx($spreadsheet);
$outputPath = __DIR__ . '/../formatos_excel/datos_prueba_lideres.xlsx';
$writer->save($outputPath);

echo "==============================================\n";
echo "ARCHIVO DE PRUEBA GENERADO EXITOSAMENTE\n";
echo "==============================================\n\n";
echo "Ubicación: $outputPath\n\n";
echo "Contiene 5 registros de prueba:\n";
echo "----------------------------------------------\n";
foreach ($datosPrueba as $i => $datos) {
    $num = $i + 1;
    echo "$num. {$datos['A']} - {$datos['C']} ({$datos['F']})\n";
}
echo "----------------------------------------------\n\n";
echo "Ahora puedes subir este archivo en el modal de 'Carga masiva'\n";
echo "para verificar que la importación funciona correctamente.\n";
