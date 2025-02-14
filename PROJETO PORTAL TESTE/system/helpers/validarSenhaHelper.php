<?php

class validarSenhaHelper
{
    public static $tamanhoMinimo = 6;

    public static function validaForcaSenha($pass, $forca = 0)
    {
        $count = 0;
        $len = strlen($pass);
        $arrayValidacao = [];

        if ($forca > 1)
        {
            array_push($arrayValidacao, "[[:lower:]]+");
        }

        if ($forca > 2)
        {
            array_push($arrayValidacao, "[[:upper:]]+");
        }

        if ($forca > 3)
        {
            array_push($arrayValidacao, "[[:digit:]]+");
        }

        if ($forca > 4)
        {
            if (strpos($pass, "@") > -1)
            {
                $count++;
            }
            else
            {
                array_push($arrayValidacao, "[!#_-]+");
            }
        }

        foreach ($arrayValidacao as $exp)
        {
            if (mb_ereg($exp, $pass))
            {
                $count++;
            }
        }

        if ($len > self::$tamanhoMinimo)
        {
            $count++;
        }

        return $count;
    }
}
