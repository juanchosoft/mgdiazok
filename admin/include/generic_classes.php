<?php
error_reporting(E_ERROR | E_PARSE);

// Ruta absoluta a /admin
$ADMIN_PATH = dirname(__DIR__);

require_once $ADMIN_PATH . '/classes/Util.php';
require_once $ADMIN_PATH . '/classes/DbConection.php';
require_once $ADMIN_PATH . '/include/generic_validate_session.php';
require_once $ADMIN_PATH . '/classes/SessionData.php';

function base_url(): string
{
    $port = $_SERVER["SERVER_PORT"] ?? '80';
    $serverName = $_SERVER['SERVER_NAME'] ?? 'localhost';
    $nameServer = ($port !== "80") ? ($serverName . ":" . $port) : $serverName;

    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $uri    = $_SERVER['REQUEST_URI'] ?? '/';

    $url = sprintf("%s://%s%s", $scheme, $nameServer, $uri);

    $script = basename($_SERVER["SCRIPT_FILENAME"] ?? '', '.php') . ".php";
    if ($script !== ".php") {
        $url = str_replace($script, "", $url);
    }
    return $url;
}
