<?php

class acoes extends Controller
{
    public function index_Action()
    {
        $acoes = new acoesModel();
        $listaAcoes = $acoes->consultaAcoes(null, null, null, null, null, null, null, null);
        $dados['listaAcoes'] = $listaAcoes;

        $this->view('dataAcoes', $dados);
    }

    public function gravar()
    {
        $this->VerificaAcao(2);

        if ($_POST['nome'] == "")
        {
            echo "/Preencha o campo tipo do documento!";
            exit;
        }
        else
        {
            $db = new acoesModel();
            $maxA = $db->read(null, array('MAX(codigo)' => ''), 'acoes', null, null, null, null, null);

            $dbI = new acoesModel();
            $dbI->insert(null, array(
                "codigo_pagina" => 1,
                "nome" => ($_POST['nome']),
                "tipo_acao" => ($maxA[0]['MAX(codigo)'] + 1),
                "status" => 1
            ));

            $dbS = new permissoesAcoesModel();
            $dbS->insert(null, array(
                "codigo_acao" => 0,
                "tipo_acao" => ($maxA[0]['MAX(codigo)'] + 1),
                "codigo_usuario" => $this->auth->userData('codigo')
            ));

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVA ação: ' . $_POST['nome']);

            echo "!1/Cadastro efetuado com sucesso!";
        }
    }

    public function alterar()
    {
        $this->VerificaAcao(3);

        if ($_POST['nome'] == "")
        {
            echo "/Preencha o campo nome da ação!";
            exit;
        }
        else
        {
            $db = new acoesModel();
            $db->update(
                null,
                array(
                    "nome" => ($_POST['nome'])
                ),
                "codigo=" . $this->getParam('cod')
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O NOME DA AÇÃO: ' . $this->getParam('cod'));

            echo "!2/Alteração efetuada com sucesso!";
        }
    }

    public function atualizaStatus()
    {
        $this->VerificaAcao(3);

        $db = new acoesModel();
        $db->update(
            null,
            array(
                "status" => $this->getParam('status')
            ),
            "codigo=" . $this->getParam('cod')
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DA AÇÃO: ' . $this->getParam('cod'));

        echo "!2/Alteração efetuada com sucesso!";
    } 
}
