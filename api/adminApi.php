<?php

session_start();
define('DIRECTORY_SITE', dirname(__FILE__, 2));
define('SLASH', DIRECTORY_SEPARATOR);

require_once __DIR__ . '/../includes/config/autoload.php';

$action = $_GET['action'] ?? '';
new AdminPanelController($action);