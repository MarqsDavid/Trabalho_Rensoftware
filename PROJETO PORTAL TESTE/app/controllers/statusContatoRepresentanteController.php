<?php

class statusContatoRepresentante extends Controller
{

    public function index_Action()
    {

        $statusContato = new statusContatoRevendaModel();
        $listaStatus = $statusContato->consultaStatus(null, null, null, null, null, null, null, null);
        $dados['listaStatus'] = $listaStatus;

        $this->view('dataStatusContatoRepresentante', $dados);
    }

    public function gravar()
    {

        $this->VerificaAcao(2);

        if ($_POST['nome'] == "" || $_POST['corhex'] == "")
        {
            echo "/Todos os campos são de preenchimento obrigatório!";
            exit;
        }
        else
        {
            $db = new statusContatoRevendaModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "descricao" => ($_POST['nome']),
                "cor" => ($_POST['corhex']),
                "status" => 1
            ));
            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO STATUS DE CONTATO DE REVENDA: ' . $this->auth->userData('email'));

            echo "!1/Cadastro efetuado com sucesso!";

        }
    }

    public function editar()
    {
        $this->VerificaAcao(1);

        $statusProspect = new statusContatoRevendaModel();
        $listaStatus = $statusProspect->consultaStatus(null, null, null, null, 'codigo =' . $this->GetParam('cod'), null, null, null);
        $dados['listaStatus'] = $listaStatus;

        $this->view('statusContatoRepresentanteAlt', $dados);

    }

    public function alterar()
    {

        $this->VerificaAcao(3);

        if ($_POST['nome'] == "" || $_POST['corhex'] == "")
        {
            echo "/Todos os campos são de preenchimento obrigatório!";
            exit;
        }
        else
        {

            $db = new statusContatoRevendaModel();
            $db->update(null, array(
                "data_alt" => $this->DataHora(),
                "descricao" => ($_POST['nome']),
                "cor" => ($_POST['corhex'])
            ),
                "codigo=" . $this->getParam('cod'));

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DO STATUS DE PROSPECT: ' . $this->getParam('cod'));

            echo "!2/Alteração efetuada com sucesso!";

        }
    }

    public function atualizaStatus()
    {

        $this->VerificaAcao(3);

        $db = new statusContatoRevendaModel();
        $db->update(null, array(
            "data_alt" => $this->DataHora(),
            "status" => $this->getParam('status')
        ),
            "codigo=" . $this->getParam('cod'));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DO STATUS DE PROSPECT: ' . $this->getParam('cod'));

        echo "!2/Alteração efetuada com sucesso!";
    }
}