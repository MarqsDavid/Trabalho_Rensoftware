<?php

class concorrentes extends Controller
{
    public function index_Action()
    {
        $concorrente = new concorrentesModel();
        $listaConcorrente = $concorrente->consultaConcorrentes(null, null, null, null, null, null, null, null);
        $dados['listaConcorrente'] = $listaConcorrente;

        $this->view('dataConcorrentes', $dados);
    }

    public function gravar()
    {
        $this->VerificaAcao(2);

        if ($_POST['nome'] == "")
        {
            echo "/Preencha o campo nome do concorrente!";
            exit;
        }
        else
        {
            $db = new concorrentesModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "nome" => ($_POST['nome']),
                "codigo_regiao" => 0,
                "status" => 1
            ));
            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO CONCORRENTE: ' . $_POST['nome']);

            echo "!1/Cadastro efetuado com sucesso!";
        }
    }

    public function alterar()
    {
        $this->VerificaAcao(3);

        if ($_POST['nome'] == "")
        {
            echo "/Preencha o campo nome do concorrente!";
            exit;
        }
        else
        {
            $db = new concorrentesModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "nome" => ($_POST['nome'])
                ),
                "codigo=" . $this->getParam('cod')
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DO CONCORRENTE: ' . $this->getParam('cod'));

            echo "!2/Alteração efetuada com sucesso!";
        }
    }

    public function atualizaStatus()
    {
        $this->VerificaAcao(3);

        $db = new concorrentesModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status" => $this->getParam('status')
            ),
            "codigo=" . $this->getParam('cod')
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DO CONCORRENTE: ' . $this->getParam('cod'));

        echo "!2/Alteração efetuada com sucesso!";
    }
}
