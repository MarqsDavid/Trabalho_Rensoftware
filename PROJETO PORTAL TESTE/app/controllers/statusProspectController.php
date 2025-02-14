<?php

class statusProspect extends Controller
{
    public function index_Action()
    {
        $statusProspect = new statusProspectModel();
        $listaStatus = $statusProspect->consultaStatus(null, null, null, null, null, null, null, null);
        $dados['listaStatus'] = $listaStatus;

        $tipoStatus = new tipoStatusModel();
        $listaTipoStatus = $tipoStatus->consultaTipoStatus(null, null, null, null, 'tipoStatus.status = 1', null, null, null);
        $dados['listaTipoStatus'] = $listaTipoStatus;

        $this->view('dataStatusProspect', $dados);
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
            $db = new statusProspectModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "descricao" => ($_POST['nome']),
                "cor" => ($_POST['corhex']),
                "status" => 1,
                "tipo_status" => ($_POST['tipoStatus'])
            ));
            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO STATUS DE PROSPECT: ' . $_POST['nome']);

            echo "!1/Cadastro efetuado com sucesso!";
        }
    }

    public function editar()
    {
        $this->VerificaAcao(1);

        $statusProspect = new statusProspectModel();
        $listaStatus = $statusProspect->consultaStatus(null, null, null, null, 'statusProspect.codigo =' . $this->GetParam('cod'), null, null, null);
        $dados['listaStatus'] = $listaStatus;

        $tipoStatus = new tipoStatusModel();
        $listaTipoStatus = $tipoStatus->consultaTipoStatus(null, null, null, null, 'tipoStatus.status = 1', null, null, null);
        $dados['listaTipoStatus'] = $listaTipoStatus;

        $this->view('statusProspectAlt', $dados);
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
            $db = new statusProspectModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "descricao" => ($_POST['nome']),
                    "cor" => ($_POST['corhex']),
                    "tipo_status" => ($_POST['tipoStatus'])
                ),
                "codigo=" . $this->getParam('cod')
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DO STATUS DE PROSPECT: ' . $this->getParam('cod'));

            echo "!2/Alteração efetuada com sucesso!";
        }
    }

    public function atualizaStatus()
    {
        $this->VerificaAcao(3);

        $db = new statusProspectModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status" => $this->getParam('status')
            ),
            "codigo=" . $this->getParam('cod')
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DO STATUS DE PROSPECT: ' . $this->getParam('cod'));

        echo "!2/Alteração efetuada com sucesso!";
    }
}
