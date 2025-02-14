<?php

class retornoProcessoHelper
{
    public static function validaCampoVazio($camposValida)
    {
        $camposObrigatorios = $camposValida;
        $camposVazios = [];

        foreach ($_POST as $nomeCampo => $valorCampo)
        {
            if (is_array($valorCampo))
            {
                $valoresInputArray = array_values($valorCampo);
                if (array_sum($valoresInputArray) < 1 && in_array($nomeCampo, array_keys($camposObrigatorios)))
                {
                    $camposVazios[] = $camposObrigatorios[$nomeCampo];
                }
            }
            else
            {
                if ($valorCampo == '' && in_array($nomeCampo, array_keys($camposObrigatorios)))
                {
                    $camposVazios[] = $camposObrigatorios[$nomeCampo];
                }
            }
        }

        $nomeCamposEnviados = array_keys($_POST);

        foreach ($camposObrigatorios as $keyObrigatorio => $valueObrigatorio)
        {
            if (!in_array($keyObrigatorio, $nomeCamposEnviados))
            {
                $camposVazios[] = $valueObrigatorio;
            }
        }

        if (count($camposVazios) > 0)
        {
            $msg = ($camposVazios > 1) ? '<strong>Por favor preencha os campos:</strong><br>' : '<strong>Por favor preencha o campo:</strong><br>';
            $msg .= implode('<br>', $camposVazios);
            $titulo = 'Campos obrigatórios';

            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => $titulo,
                "descricao" => $msg,
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 9000,
                "redirecionamento" => null,
                "btnClose" => true
            );

            echo(json_encode($result));
            exit;
        }
        else
        {
            return true;
        }
    }

    public static function sucesso($titulo = null, $msg = null, $redireciona = null, $executaFuncao = null, $manterModal = null)
    {
        if ($titulo == null)
        {
            $titulo = 'Sucesso!';
        }

        if ($msg == null)
        {
            $msg = 'Concluído com sucesso';
        }

        $statusModal = true;

        if ($manterModal == false)
        {
            $statusModal = false;
        }

        $result = array(
            "tipo" => 1,
            "modal" => $statusModal,
            "titulo" => $titulo,
            "descricao" => $msg,
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => true,
            "tempoDuracao" => 8000,
            "redirecionamento" => null,
            "btnClose" => true,
            "irPara" => $redireciona
        );

        if ($executaFuncao != null)
        {
            $result['runFunc'] = $executaFuncao;
        }

        echo(json_encode($result));
        return $result;
    }

    public static function erro($titulo = null, $msg = null, $redireciona = null)
    {
        if ($titulo == null)
        {
            $titulo = 'Tente novamente!';
        }

        if ($msg == null)
        {
            $msg = 'Descupe, não foi possível concluir a operação, por favor tente novamente';
        }

        $result = array(
            "tipo" => 1,
            "modal" => true,
            "titulo" => $titulo,
            "descricao" => $msg,
            "desktop" => false,
            "tipoMsg" => "erro",
            "ocultarAuto" => true,
            "tempoDuracao" => 8000,
            "redirecionamento" => $redireciona,
            "btnClose" => true
        );

        echo(json_encode($result));
        return $result;
    }
}
