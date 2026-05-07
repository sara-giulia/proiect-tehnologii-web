<?php
session_start();
define('DIRECTORY_SITE', dirname(__FILE__, 2));
define ('SLASH', DIRECTORY_SEPARATOR);

require_once __DIR__ . SLASH . '..' . SLASH . 'includes' . SLASH . 'config' . SLASH . 'autoload.php';

if(!isset($_GET['action'])){
        http_response_code(404);
        echo json_encode('Bad url');
        exit;
    }



$page = $_GET['page'] ?? 'test';

if($page == 'test'){

    if(!isset($_GET['id'])){
        http_response_code(404);
        echo json_encode('Missing id');
        exit;
    }

    new TestController($_GET['action'], $_GET['id']);
}
else{
    new CreateTestController($_GET['action'], []);
}
