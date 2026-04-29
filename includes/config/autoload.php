<?php


function autoload($class) {
    $paths = [
        DIRECTORY_SITE . SLASH . 'controllers' . SLASH . $class . '.php',
        DIRECTORY_SITE . SLASH . 'models' . SLASH . $class . '.php',
        DIRECTORY_SITE . SLASH . 'views' . SLASH . $class . '.php',
        DIRECTORY_SITE . SLASH . 'bd' . SLASH . $class . '.php',
        DIRECTORY_SITE . SLASH . 'includes' . SLASH . $class . '.php',
        DIRECTORY_SITE . SLASH . 'includes' . SLASH . 'logic' . SLASH . $class . '.php',
        DIRECTORY_SITE . SLASH . 'includes' . SLASH . 'validators' . SLASH . $class . '.php',
        DIRECTORY_SITE . SLASH . 'includes' . SLASH . 'config' . SLASH . $class . '.php',

        DIRECTORY_SITE . SLASH . '..' . SLASH . 'controllers' . SLASH . $class . '.php',
        DIRECTORY_SITE . SLASH . '..' . SLASH . 'models' . SLASH . $class . '.php',
        DIRECTORY_SITE . SLASH . '..' . SLASH . 'views' . SLASH . $class . '.php',
        DIRECTORY_SITE . SLASH . '..' . SLASH . 'bd' . SLASH . $class . '.php',
        DIRECTORY_SITE . SLASH . '..' . SLASH . 'includes' . SLASH . $class . '.php',
        DIRECTORY_SITE . SLASH . '..' . SLASH . 'includes' . SLASH . 'logic' . SLASH . $class . '.php',
        DIRECTORY_SITE . SLASH . '..' . SLASH . 'includes' . SLASH . 'validators' . SLASH . $class . '.php',
        DIRECTORY_SITE . SLASH . '..' . SLASH . 'includes' . SLASH . 'config' . SLASH . $class . '.php',
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
    echo "Nu gasesc clasa $class";
    exit();
}

spl_autoload_register('autoload'); 