<?php

/**
 * ============================================
 * EMU JAPAN
 * Bootstrap
 * ============================================
 */

define('ROOT_PATH', __DIR__);
require_once ROOT_PATH . '/config/config.php';
require_once ROOT_PATH . '/config/app.php';
require_once ROOT_PATH . '/config/session.php';
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/config/functions.php';
/*
|--------------------------------------------------------------------------
| Autoload Core
|--------------------------------------------------------------------------
*/

spl_autoload_register(function ($class) {

    $directories = [

        ROOT_PATH . '/core/',
        ROOT_PATH . '/app/Controllers/',
        ROOT_PATH . '/app/Models/',

    ];

    foreach ($directories as $dir) {

        $file = $dir . $class . '.php';

        if (file_exists($file)) {

            require_once $file;
            return;

        }

    }

});
