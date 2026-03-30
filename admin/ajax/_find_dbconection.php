<?php
declare(strict_types=1);

ini_set('display_errors','1');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

$adminBase = realpath(__DIR__ . '/..'); // /admin
$found = [];

$it = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($adminBase, FilesystemIterator::SKIP_DOTS)
);

foreach ($it as $file) {
    if (strtolower($file->getFilename()) === 'dbconection.php') {
        $found[] = $file->getPathname();
    }
}

echo json_encode([
    'ok' => true,
    'adminBase' => $adminBase,
    'found' => $found
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
