<?php

class validarFormularioHelper
{
    private static  $validacao = [
        'camposComError' => [],
        'mensagens' => []
    ];

    public static function temErroFormulario()
    {
        return (empty(self::$validacao["mensagens"]) && empty(self::$validacao["camposComError"])) ? false : true;
    }

    public static function getValidacao()
    {
        if (!empty(self::$validacao["camposComError"])) {
            self::$validacao["camposComError"] = array_keys(array_flip(array_unique(self::$validacao["camposComError"])));;
        }
        return self::$validacao;
    }

    public static function validarFormulario(array $camposASeremValidados)
    {
        foreach ($_POST as $campo => $valor) {
            $camposExistente = in_array($campo, array_keys($camposASeremValidados));

            if (empty($valor) && $camposExistente) {
                array_push(self::$validacao['camposComError'], $campo);
                array_push(self::$validacao["mensagens"], "O campo {$camposASeremValidados[$campo]} está vázio.");
            }
        }
    }

    public static function validarPadraoTamanhoCampo(array $camposASeremValidados)
    {
        foreach ($camposASeremValidados as $regras) {
            $label =  empty($regras['label']) ? $regras['campo'] : $regras['label'];

            if (!empty($_POST[$regras["campo"]])) {
                $tamanhoCampoPost = strlen($_POST[$regras["campo"]]);

                if (!in_array($tamanhoCampoPost, $regras["tamanhos"])) {
                    array_push(self::$validacao['camposComError'], $regras["campo"]);
                    array_push(self::$validacao["mensagens"], "$label inválido.");
                }
            }
        }
    }

    public static function validaExistenciaRegistro(array $dados)
    {
        $model = new Model();
        $res = $model->read(null, null, $dados['tabela'], null, $dados['where']);

        if (!empty($res)) {
            $label =  empty($dados['label']) ? $dados['campo'] : $dados['label'];
            $mensagens = "
                <hr style='border-color:white'>
                Este {$label} já está vinculado a um {$dados['tabela']}.
            ";

            if (!empty($dados["detalhes"])) {
                foreach($dados["detalhes"] as $informacao) {
                    $mensagens .= "<br/>{$informacao["label"]} {$dados['tabela']}: {$res[0][$informacao["campo"]]}";
                }
            }
                
            array_push(self::$validacao['camposComError'], $dados["campo"]);
            array_push(self::$validacao["mensagens"], $mensagens);
        }
    }

    public static function validaExistenciaRegistroLista(array $dados)
    {
        foreach ($dados as $valor) {
            self::validaExistenciaRegistro($valor);
        }
    }

    public static function validaEmail(array $dados)
    {
        if(!empty($_POST[$dados['campo']])){
            if (!filter_var($_POST[$dados['campo']], FILTER_VALIDATE_EMAIL)) {
                $label =  empty($dados['label']) ? $dados['campo'] : $dados['label'];
                array_push(self::$validacao['camposComError'], $dados['campo']);
                array_push(self::$validacao["mensagens"], "$label inválido.");
            }
        }
    }

    public static function validaIgualdadeCampo(array $valoresASeremValidados)
    {
        $listaValoresValidados = array_unique($valoresASeremValidados["valores"]);

        if (count($listaValoresValidados) > 1) {
            $mensagem = "{$valoresASeremValidados["labelPrefix"]} {$valoresASeremValidados["label"]} não conferem.";
            array_push(self::$validacao['mensagens'], $mensagem);
            foreach($valoresASeremValidados['campos'] as $campo){
                array_push(self::$validacao['camposComError'], $campo);
            }
        }
    }
}
