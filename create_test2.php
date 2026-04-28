<?php
session_start();
define ('DIRECTORY_SITE', dirname(__FILE__));
define ('SLASH', DIRECTORY_SEPARATOR);

require_once __DIR__ . SLASH . 'includes' . SLASH . 'config' . SLASH . 'autoload.php';

// rulezi direct controller-ul
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    new TestController("storeData", []);
} else {
    new TestController("renderTemplate", []);
}