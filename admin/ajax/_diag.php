<?php
declare(strict_types=1);

// MODO DIAGNÓSTICO: muestra TODO lo que está pasando
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) { @ob_clean(); }

function out($ok, $data = [], $error = null){
  echo json_encode([
    'ok' => $ok,
    'data' => $data,
    'error' => $error
  ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
  exit;
}

$base = realpath(__DIR__ . '/..'); // /admin
$tryFiles = [
  $base . '/include/generic_classes.php',
  $base . '/include/head.php',
  $base . '/include/Database.php',
  $base . '/include/database.php',
  $base . '/classes/Database.php',
  $base . '/classes/database.php',
];

// 1) Validar rutas
$exists = [];
foreach ($tryFiles as $f) $exists[$f] = is_file($f);

// 2) Intentar includes que existan
foreach ($tryFiles as $f) {
  if (is_file($f)) {
    require_once $f;
  }
}

// 3) Buscar Database.php recursivo si NO existe la clase
$found = [];
if (!class_exists('Database')) {
  $it = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS)
  );

  foreach ($it as $file) {
    $name = strtolower($file->getFilename());
    if ($name === 'database.php') {
      $found[] = $file->getPathname();
      // intenta cargar el primero que encuentre
      require_once $file->getPathname();
      if (class_exists('Database')) break;
    }
  }
}

out(true, [
  'admin_base' => $base,
  'try_files_exists' => $exists,
  'database_class_exists' => class_exists('Database'),
  'database_candidates_found' => $found,
  'loaded_files_count' => count(get_included_files()),
  'loaded_files_last_20' => array_slice(get_included_files(), -20)
]);
