<?php

class autenticaControllerForaHelper
{
    public function entrar($header)
    {
        $token_app = $header['token_app'];

        $db = new Model();
        $listaApp = $db->read(null, null, 'aplicativo', null, 'token = "' . $token_app . '"', null, null, null);

        if (count($listaApp) < 1)
        {
            $res = false;
        }
        else
        {
            $res = true;
        }

        return $res;
    }
}
