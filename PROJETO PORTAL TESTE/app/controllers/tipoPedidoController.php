<?php

class tipoPedido extends Controller
{

    public function index_Action()
    {

        $tipoPedido = new tipoPedidoModel();
        $listaTipoPedido = $tipoPedido->consultaTipoPedido(null, null, null, null, null, null, null, null);
        $dados['listaTipoPedido'] = $listaTipoPedido;

        $this->view('dataTipoPedido', $dados);
    }

    public function gravar()
    {

        $this->VerificaAcao(2);

        if ($_POST['nome'] == "")
        {
            echo "/Preencha o campo nome!";
            exit;
        }
        else
        {
            $db = new tipoPedidoModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "nome" => strip_tags($_POST['nome']),
                "status" => 1
            ));
            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO TIPO DE PEDIDO: ' . $_POST['nome']);

            echo "!1/Cadastro efetuado com sucesso!";

        }

    }

    public function alterar()
    {

        $this->VerificaAcao(3);

        if ($_POST['nome'] == "")
        {
            echo "/Preencha o campo nome!";
            exit;
        }

        else
        {

            $db = new tipoPedidoModel();
            $db->update(null, array(
                "data_alt" => $this->DataHora(),
                "nome" => strip_tags($_POST['nome'])
            ),
                "codigo=" . $this->getParam('cod'));

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O NOME DO TIPO DO PEDIDO: ' . $this->getParam('cod'));

            echo "!2/Alteração efetuada com sucesso!";

        }
    }

    public function atualizaStatus()
    {

        $this->VerificaAcao(3);

        $db = new tipoPedidoModel();
        $db->update(null, array(
            "data_alt" => $this->DataHora(),
            "status" => $this->getParam('status')
        ),
            "codigo=" . $this->getParam('cod'));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DO TIPO DO PEDIDO: ' . $this->getParam('cod'));

        echo "!2/Alteração efetuada com sucesso!";

    }
}