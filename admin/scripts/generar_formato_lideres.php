<?php
/**
 * Script para generar el nuevo formato Excel de carga masiva de líderes
 * Ejecutar desde terminal: php generar_formato_lideres.php
 */

require_once __DIR__ . '/../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Lideres');

// Definir encabezados del nuevo formato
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

// Ajustar anchos de columnas
$columnWidths = [
    'A' => 30, // Nombre Completo
    'B' => 12, // Tipo ID
    'C' => 15, // Número ID
    'D' => 20, // Profesión
    'E' => 15, // Fecha Nacimiento
    'F' => 25, // Secretaría
    'G' => 25, // Contratista
    'H' => 30, // Email
    'I' => 15, // Teléfono
    'J' => 20, // Departamento
    'K' => 20, // Municipio
    'L' => 22, // Oficina Secretaría (ID)
    'M' => 15, // Oficina
    'N' => 15, // Hospital
    'O' => 18, // Descentralizado
    'P' => 18, // Empresa Amiga
    'Q' => 15, // Asesor
    'R' => 15, // Líder Amigo
    'S' => 10, // Senado
    'T' => 10, // Cámara
    'U' => 40  // Observaciones
];

foreach ($columnWidths as $col => $width) {
    $sheet->getColumnDimension($col)->setWidth($width);
}

// Altura de la fila de encabezados
$sheet->getRowDimension(1)->setRowHeight(30);

// Agregar fila de ejemplo
$exampleData = [
    'A' => 'Juan Carlos Pérez Gómez',
    'B' => 'CC',
    'C' => '1234567890',
    'D' => 'Ingeniero',
    'E' => '1990-05-15',
    'F' => 'Secretaría de Gobierno',  // Nombre de la secretaría
    'G' => 'Contratista Ejemplo',
    'H' => 'ejemplo@correo.com',
    'I' => '3101234567',
    'J' => 'Santander',
    'K' => 'Bucaramanga',
    'L' => '',  // Oficina Secretaría (ID de tbl_oficinas_gob)
    'M' => '',  // Oficina
    'N' => '',  // Hospital
    'O' => '',  // Descentralizado
    'P' => '',  // Empresa Amiga
    'Q' => '',  // Asesor
    'R' => '',  // Líder Amigo
    'S' => 'no',
    'T' => 'no',
    'U' => 'Observación de ejemplo'
];

foreach ($exampleData as $col => $value) {
    $sheet->setCellValue($col . '2', $value);
}

// Estilo para fila de ejemplo (fondo amarillo claro)
$exampleStyle = [
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'FFFDE7']
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => 'CCCCCC']
        ]
    ]
];
$sheet->getStyle('A2:U2')->applyFromArray($exampleStyle);

// Agregar validación de datos para Tipo ID (columna B)
$validationTipoId = $sheet->getCell('B2')->getDataValidation();
$validationTipoId->setType(DataValidation::TYPE_LIST);
$validationTipoId->setErrorStyle(DataValidation::STYLE_STOP);
$validationTipoId->setAllowBlank(false);
$validationTipoId->setShowDropDown(true);
$validationTipoId->setFormula1('"CC,CE,TI,PA,NIT,RC"');
$validationTipoId->setErrorTitle('Tipo ID inválido');
$validationTipoId->setError('Seleccione un tipo de identificación válido.');

// Copiar validación para más filas
for ($row = 3; $row <= 1000; $row++) {
    $sheet->getCell('B' . $row)->setDataValidation(clone $validationTipoId);
}

// Agregar validación de datos para Senado y Cámara
$validationSiNo = new DataValidation();
$validationSiNo->setType(DataValidation::TYPE_LIST);
$validationSiNo->setErrorStyle(DataValidation::STYLE_STOP);
$validationSiNo->setAllowBlank(true);
$validationSiNo->setShowDropDown(true);
$validationSiNo->setFormula1('"si,no"');

for ($row = 2; $row <= 1000; $row++) {
    $sheet->getCell('S' . $row)->setDataValidation(clone $validationSiNo);
    $sheet->getCell('T' . $row)->setDataValidation(clone $validationSiNo);
}

// Crear hoja de instrucciones
$instrucciones = $spreadsheet->createSheet();
$instrucciones->setTitle('Instrucciones');

$instrucciones->setCellValue('A1', 'INSTRUCCIONES PARA CARGA MASIVA DE LÍDERES');
$instrucciones->getStyle('A1')->getFont()->setBold(true)->setSize(14);

$instructions = [
    ['A3' => 'CAMPOS OBLIGATORIOS (*)'],
    ['A4' => '• Nombre Completo: Nombre y apellidos del líder'],
    ['A5' => '• Tipo ID: CC (Cédula), CE (Cédula Extranjería), TI (Tarjeta Identidad), PA (Pasaporte), NIT, RC (Registro Civil)'],
    ['A6' => '• Número ID: Número de identificación sin puntos ni comas'],
    ['A7' => '• Teléfono: Número de contacto (mínimo 10 dígitos)'],
    ['A8' => '• Departamento: Nombre exacto del departamento'],
    ['A9' => '• Municipio: Nombre exacto del municipio'],
    ['A11' => 'CAMPOS OPCIONALES'],
    ['A12' => '• Secretaría: Nombre exacto de la secretaría (debe existir en el sistema)'],
    ['A13' => '• Profesión: Ocupación o profesión del líder'],
    ['A14' => '• Fecha Nacimiento: Formato YYYY-MM-DD (ej: 1990-05-15)'],
    ['A15' => '• Contratista: Nombre del contratista asociado'],
    ['A16' => '• Email: Correo electrónico válido'],
    ['A17' => '• Oficina Secretaría (ID): ID de la oficina de la secretaría (debe existir en tbl_oficinas_gob)'],
    ['A18' => '• Oficina: ID de la oficina'],
    ['A19' => '• Hospital: ID del hospital (debe existir en tbl_hospitales)'],
    ['A20' => '• Descentralizado: ID del descentralizado (debe existir en tbl_desentralizados_gob)'],
    ['A21' => '• Empresa Amiga: ID de la empresa amiga (debe existir en tbl_empesas)'],
    ['A22' => '• Asesor: ID del asesor (debe existir en tbl_asesores)'],
    ['A23' => '• Líder Amigo: ID del líder amigo (debe existir en tbl_lideres_amigos)'],
    ['A24' => '• Senado: "si" o "no" (default: no)'],
    ['A25' => '• Cámara: "si" o "no" (default: no)'],
    ['A26' => '• Observaciones: Notas adicionales'],
    ['A28' => 'NOTAS IMPORTANTES'],
    ['A29' => '1. La primera fila (encabezados) NO debe modificarse'],
    ['A30' => '2. La fila 2 es un ejemplo, puede eliminarla antes de cargar'],
    ['A31' => '3. Los nombres de Secretaría, Departamento y Municipio deben coincidir exactamente con los del sistema'],
    ['A32' => '4. Si el número de identificación ya existe, el registro será omitido'],
    ['A33' => '5. Los campos de entidades (Oficina Secretaría, Oficina, Hospital, etc.) son opcionales y usan IDs numéricos'],
];

foreach ($instructions as $row) {
    foreach ($row as $cell => $value) {
        $instrucciones->setCellValue($cell, $value);
    }
}

$instrucciones->getStyle('A3')->getFont()->setBold(true);
$instrucciones->getStyle('A11')->getFont()->setBold(true);
$instrucciones->getStyle('A28')->getFont()->setBold(true);
$instrucciones->getColumnDimension('A')->setWidth(100);

// Guardar archivo
$writer = new Xlsx($spreadsheet);
$outputPath = __DIR__ . '/../formatos_excel/formato_ingreso_lideres.xlsx';
$writer->save($outputPath);

echo "Formato Excel generado exitosamente en: $outputPath\n";
echo "\nNuevo formato con " . count($headers) . " columnas:\n";
foreach ($headers as $col => $title) {
    echo "  $col: $title\n";
}
