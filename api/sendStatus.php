<?php
session_start();
define('DIRECTORY_SITE', dirname(__FILE__, 2));
define ('SLASH', DIRECTORY_SEPARATOR);

require_once __DIR__ . SLASH . '..' . SLASH . 'includes' . SLASH . 'config' . SLASH . 'autoload.php';

if(!isset($_GET['id'])){
    http_response_code(404);
    echo json_encode('Missing id');
    exit;
}

new CreateTestController('getStatusData', $_GET['id']);
