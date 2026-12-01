<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/../core/Security.php';
require_once __DIR__ . '/../core/Middleware.php';
Security::sendHeaders();

include_once __DIR__ . '/../app/helpers/url-helper.php';
include_once __DIR__ . '/../app/helpers/settings-helper.php';
require_once __DIR__ . '/../app/config/autoload.php';

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$user   = isset($_SESSION['user']) ? $_SESSION['user'] : null;

define('ROOT', dirname(__DIR__) . DIRECTORY_SEPARATOR);

require_once __DIR__ . '/../routes/routes.php';
?>