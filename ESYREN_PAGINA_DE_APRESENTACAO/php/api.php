<?php

require_once __DIR__ . "/constante.php";
require_once __DIR__ . "/functions.php";

$urlServidor = $_SERVER['SERVER_NAME'];
$origin = servidorOrigemRequest();

if (strpos($origin, $urlServidor) < 0)
{
    return retorno(400, 'Acesso não permitido de origem externa.');
}

if ('pidcVHuKvq2DHJWwvN9hs' != $_POST['token'])
{
    return retorno(400, 'Acesso não permitido.');
}

if (!function_exists($_POST['action']))
{
    return retorno(400, 'Função não encontrada.');
}

$action = $_POST['action'];
$action($_POST);
