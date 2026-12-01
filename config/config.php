<?php
$httpHost = strtolower($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '');
$httpHost = preg_replace('/:\d+$/', '', $httpHost);

$isLocalHost = in_array($httpHost, ['localhost', '127.0.0.1', '::1'], true)
    || (bool) preg_match('/\.(test|local|localhost)$/', $httpHost);

$isLocalCli = (PHP_SAPI === 'cli' && (PHP_OS_FAMILY === 'Windows' || stripos(__DIR__, 'laragon') !== false));

if ($isLocalHost || $isLocalCli) {
    // Local (Laragon / localhost / *.test)
    if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
    if (!defined('DB_USER')) define('DB_USER', 'root');
    if (!defined('DB_PASS')) define('DB_PASS', '');
    if (!defined('DB_NAME')) define('DB_NAME', 'sanskriti_database');
} else {
    // Live Server
    if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
    if (!defined('DB_USER')) define('DB_USER', 'u476174015_sanskriti');
    if (!defined('DB_PASS')) define('DB_PASS', '@ifRW*Xn>2a$JUR');
    if (!defined('DB_NAME')) define('DB_NAME', 'u476174015_sanskriti_db');
}
?>