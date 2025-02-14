<?php

class motivoFechamentoProspect extends Controller
{

    public function index_Action()
    {

        $motivoFechamentoProspect = new motivoFechamentoProspectModel();
        $listaMotivoFechamento = $motivoFechamentoProspect->consultaMotivoFechamentoProspect(null, null, null, null, null, null, null, null);
        $dados['listaMotivoFechamento'] = $listaMotivoFechamento;

        $this->view('dataMotivoFechamentoProspect', $dados);
    }

    public function gravar()
    {

        $this->VerificaAcao(2);

        if ($_POST['descricao'] == "" || $_POST['tipoMotivo'] == 0)
        {
            echo "/Todos os campos são de preenchimento obrigatório!";
            exit;
        }
        else
        {
            $db = new motivoFechamentoProspectModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "tipo_motivo" => ($_POST['tipoMotivo']),
                "descricao" => ($_POST['descricao']),
                "status" => 1
            ));
            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO MOTIVO DE FECHAMENTO DE PROSPECT: ' . $_POST['descricao']);

            echo "!1/Cadastro efetuado com sucesso!";

        }

    }

    public function alterar()
    {

        $this->VerificaAcao(3);

        if ($_POST['descricao'] == "")
        {
            echo "/Todos os campos são de preenchimento obrigatório!";
            exit;
        }

        else
        {

            $db = new motivoFechamentoProspectModel();
            $db->update(null, array(
                "data_alt" => $this->DataHora(),
                "descricao" => ($_POST['descricao']),
            ),
                "codigo=" . $this->getParam('cod'));

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DO MOTIVO DE FECHAMENTO DO PROSPECT: ' . $this->getParam('cod'));

            echo "!2/Alteração efetuada com sucesso!";

        }
    }

    public function atualizaStatus()
    {

        $this->VerificaAcao(3);

        $db = new motivoFechamentoProspectModel();
        $db->update(null, array(
            "data_alt" => $this->DataHora(),
            "status" => $this->getParam('status')
        ),
            "codigo=" . $this->getParam('cod'));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS MOTIVO DE FECHAMENTO DO PROSPECT: ' . $this->getParam('cod'));

        echo "!2/Alteração efetuada com sucesso!";

    }
}