<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) { @ob_clean(); }

function ajax_fail(string $msg, int $code = 500, array $extra = []): void {
  http_response_code($code);
  echo json_encode(array_merge([
    'ok' => false,
    'data' => [],
    'error' => $msg
  ], $extra), JSON_UNESCAPED_UNICODE);
  exit;
}

try {
  $adminBase = realpath(__DIR__ . '/..'); // /admin
  if (!$adminBase) ajax_fail('No se pudo resolver realpath de /admin');

  // 1) Siempre cargar generic_classes si existe
  $generic = $adminBase . '/include/generic_classes.php';
  if (!is_file($generic)) {
    ajax_fail('No existe admin/include/generic_classes.php', 500, ['path' => $generic]);
  }
  require_once $generic;

  // 2) Si no existe Database, intentar includes típicos
  if (!class_exists('Database')) {
    $candidates = [
      $adminBase . '/include/head.php',
      $adminBase . '/head.php',
      $adminBase . '/include/Database.php',
      $adminBase . '/include/database.php',
      $adminBase . '/classes/Database.php',
      $adminBase . '/classes/database.php',
      $adminBase . '/include/config/database.php',
      $adminBase . '/core/Database.php',
    ];

    foreach ($candidates as $f) {
      if (is_file($f)) {
        require_once $f;
        if (class_exists('Database')) break;
      }
    }
  }

  // 3) Si aún no existe, buscar Database.php recursivo dentro de /admin
  $found = [];
  if (!class_exists('Database')) {
    $it = new RecursiveIteratorIterator(
      new RecursiveDirectoryIterator($adminBase, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($it as $file) {
      $name = strtolower($file->getFilename());
      if ($name === 'database.php') {
        $found[] = $file->getPathname();
        require_once $file->getPathname();
        if (class_exists('Database')) break;
      }
    }
  }

  if (!class_exists('Database')) {
    ajax_fail('Class "Database" not found (ni por includes ni por búsqueda recursiva).', 500, [
      'adminBase' => $adminBase,
      'found_candidates' => $found
    ]);
  }

} catch (Throwable $e) {
  ajax_fail('Bootstrap fatal: ' . $e->getMessage(), 500, [
    'file' => $e->getFile(),
    'line' => $e->getLine()
  ]);
}
