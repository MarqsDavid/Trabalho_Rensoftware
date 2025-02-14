<?php


// ini_set("display_startup_errors", 1); ini_set("display_errors", 1); error_reporting(1);

$dir = sys_get_temp_dir();
session_save_path($dir);

if (session_status() !== PHP_SESSION_ACTIVE) {
    // ini_set("session.cookie_lifetime", 60 * 60 * 24 * 365);
    // ini_set("session.gc-maxlifetime", 60 * 60 * 24 * 365);
    $time = 60 * 24 * 365;
    session_cache_expire($time);
    session_start();
}

define("TIMEZONE", date_default_timezone_set("America/Araguaina"));

define("DIR_APLICACAO", "/var/www/html");

define("CONTROLLERS", "app/controllers/");
//Este módulo se tratará somente do módulos que farão parte do módulo SCEIn
define("CONTROLLERS_GESTOR", "app/controllers/Gestor/");
define("VIEWS", "app/views/");
//Este módulo se tratará somente do módulos que farão parte do módulo SCEIn
define("VIEWS_GESTOR", "app/views/Gestor/");
define("MODELS", "app/models/");
//Este módulo se tratará somente do módulos que farão parte do módulo SCEIn
define("MODELS_GESTOR", "app/models/Gestor/");
define("HELPERS", "system/helpers/");

define("HELPERS_GESTOR", "system/GestorSystem/gestorHelpers/");

require_once("system/System.php");
require_once("system/ControllerLogin.php");
require_once("system/Controller.php");
require_once("system/Model.php");

function my_autoloader($file)
{
    if (file_exists(MODELS . $file . ".php")) {
        require_once(MODELS . $file . ".php");
    }

    // Inclusão dos modelos de arquivos para o módulo do moduloSceIn
    if (file_exists(MODELS_GESTOR . $file . ".php")) {
        require_once(MODELS_GESTOR . $file . ".php");
    } elseif (file_exists(HELPERS . $file . ".php")) {
        require_once(HELPERS . $file . ".php");
    } elseif (file_exists(HELPERS_GESTOR . $file . ".php")) {
        require_once(HELPERS_GESTOR . $file . ".php");
    }
    /* else die("MODELS OU HELPERS não existe"); */
}

spl_autoload_register("my_autoloader");

$Start = new System;
$Start->Run();

/*
    $ws = new webSocketClienteHelper("127.0.0.1", 4444);
    $ws->statusConect();
    $ws->sendData(json_encode(["destino" => "", "msg" => "ola"]), "text", true);
*/