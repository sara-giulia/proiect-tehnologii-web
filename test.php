<?php
session_start();
define ('DIRECTORY_SITE', dirname(__FILE__));
define ('SLASH', DIRECTORY_SEPARATOR);

require_once __DIR__ . SLASH . 'includes' . SLASH . 'config' . SLASH . 'autoload.php';

if(!isset($_GET['id'])){
    header("Location: " . DIRECTORY_SITE . "index.php");
    exit();
}

$action = $_REQUEST['action'] ?? 'renderTemplate';

new TestController($action, $_GET['id']);

