<?php

require_once 'config/config.php';
require_once 'core/App.php';
require_once 'core/Controller.php';
require_once 'core/Model.php';
require_once 'core/Database.php';
require_once 'core/Flasher.php';
require_once 'core/Validator.php';


spl_autoload_register(function ($class_name) {
    $file = '../app/models/' . $class_name . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});