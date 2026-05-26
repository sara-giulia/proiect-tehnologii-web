<?php
define('DIRECTORY_SITE', dirname(__FILE__, 2));
define('SLASH', DIRECTORY_SEPARATOR);

require_once DIRECTORY_SITE . SLASH . 'includes' . SLASH . 'config' . SLASH . 'Autoload.php';
require_once DIRECTORY_SITE . SLASH . 'util' . SLASH . 'vendor' . SLASH . 'autoload.php';
require_once DIRECTORY_SITE . SLASH . 'includes' . SLASH . 'auth_helper.php';

$path     = trim($_GET['path'] ?? '', '/');
$segments = $path !== '' ? explode('/', $path) : [];

$resource = $segments[0] ?? null;
$id       = $segments[1] ?? null;
$sub      = $segments[2] ?? null;

if (!$resource) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(404);
    echo json_encode(['success' => false, 'eroare' => 'Endpoint lipsă'], JSON_UNESCAPED_UNICODE);
    exit();
}

new ApiController($resource, $id, $sub);
