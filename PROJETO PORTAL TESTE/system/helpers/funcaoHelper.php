<?php

class funcaoHelper
{
    public function ConvDate($data)
    {
        if (substr($data, 2, 1) == "/")
        {
            $dd = substr($data, 0, 2);
            $mm = substr($data, 3, 2);
            $aa = substr($data, 6, 4);
            $time = substr($data, 11, 8);
            if ($time != "")
            {
                $data = $aa . "-" . $mm . "-" . $dd . " " . $time;
            }
            else
            {
                $data = $aa . "-" . $mm . "-" . $dd;
            }
        }
        else
        {
            $dd = substr($data, 8, 2);
            $mm = substr($data, 5, 2);
            $aa = substr($data, 0, 4);
            $time = substr($data, 11, 8);
            $data = $dd . "/" . $mm . "/" . $aa;
        }

        if ($data == '//')
        {
            $data = '';
        }

        return $data;
    }

    public function ConvDateTime($dataTime)
    {
        $array_dataTime = explode(" ", $dataTime);
        $data = $array_dataTime[0];
        if (substr($data, 2, 1) == "/")
        {
            $dd = substr($data, 0, 2);
            $mm = substr($data, 3, 2);
            $aa = substr($data, 6, 4);
            $time = substr($data, 11, 8);
            if ($time != "")
            {
                $data = $aa . "-" . $mm . "-" . $dd . " " . $time;
            }
            else
            {
                $data = $aa . "-" . $mm . "-" . $dd;
            }
        }
        else
        {
            $dd = substr($data, 8, 2);
            $mm = substr($data, 5, 2);
            $aa = substr($data, 0, 4);
            $time = substr($data, 11, 8);
            if ($time != "")
            {
                $data = $dd . "/" . $mm . "/" . $aa . " " . $time;
            }
            else
            {
                $data = $dd . "/" . $mm . "/" . $aa;
            }
        }
        if ($data == '//')
        {
            $data = '';
        }

        return $data . " " . $array_dataTime[1];
    }

    public function Moeda($GetValor)
    {
        $Source = array('.', ',');
        $Replace = array('', '.');
        $ValorMoeda = str_replace($Source, $Replace, $GetValor);

        return $ValorMoeda;
    }

    public function AntInject($GetValor)
    {
        $GetValor = get_magic_quotes_gpc() ? stripslashes($GetValor) : $GetValor;
        $GetValor = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($GetValor) : mysql_escape_string($GetValor);

        return $GetValor;
    }

    public function atualizaCnpjClienteIContabil()
    {
        $iContabil = new iContabilModel();
        $teste = $iContabil->raw("
            update arquivo set cnpj_cpf_cliente = SUBSTRING_INDEX(integracao.arquivo.chave, '/', 1)
            where arquivo.cnpj_cpf_cliente is null and idarquivo > 0
        ");

        return true;
    }
}
