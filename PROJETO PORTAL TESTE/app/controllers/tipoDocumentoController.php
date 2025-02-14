<?php

class tipoDocumento extends Controller
{

    public function index_Action()
    {

        $tipoDocumento = new tipoDocumentoModel();
        $listaTipoDocumento = $tipoDocumento->consultaTipoDocumentos(null, null, null, null, null, null, null, null);
        $dados['listaTipoDocumento'] = $listaTipoDocumento;

        $this->view('dataTipoDocumento', $dados);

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
            $db = new tipoDocumentoModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "nome" => ($_POST['nome']),
                "status" => 1
            ));
            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO TIPO DE DOCUMENTO: ' . $_POST['nome']);

            echo "!1/Cadastro efetuado com sucesso!";

        }

    }

    public function alterar()
    {

        $this->VerificaAcao(3);

        if ($_POST['nome'] == "")
        {
            echo "/Preencha o campo tipo do documento!";
            exit;
        }

        else
        {

            $db = new tipoDocumentoModel();
            $db->update(null, array(
                "data_alt" => $this->DataHora(),
                "nome" => ($_POST['nome'])
            ),
                "codigo=" . $this->getParam('cod'));

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O TIPO DO DOCUMENTO: ' . $this->getParam('cod'));

            echo "!2/Alteração efetuada com sucesso!";

        }
    }

    public function atualizaStatus()
    {

        $this->VerificaAcao(3);

        $db = new tipoDocumentoModel();
        $db->update(null, array(
            "data_alt" => $this->DataHora(),
            "status" => $this->getParam('status')
        ),
            "codigo=" . $this->getParam('cod'));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DO TIPO DO DOCUMENTO: ' . $this->getParam('cod'));

        echo "!2/Alteração efetuada com sucesso!";

    }
}