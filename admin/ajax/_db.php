<?php
declare(strict_types=1);

require_once __DIR__ . '/../classes/DbConection.php';

function pdo(): PDO {
  $db = new DbConection();
  return $db->openConect(); // ya viene con BD seleccionada
}
