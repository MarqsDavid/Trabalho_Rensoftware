<?php

class formaPagamento extends Controller
{

    public function index_Action()
    {

        $formaPagamento = new formaPagamentoModel();
        $listaFormaPagamento = $formaPagamento->consultaFormaPagamento(null, null, null, null, null, null, null, null);
        $dados['listaFormaPagamento'] = $listaFormaPagamento;

        $this->view('dataFormaPagamento', $dados);
    }

    public function gravar()
    {

        $this->VerificaAcao(2);

        if ($_POST['descricao'] == "")
        {
            echo "/Preencha o campo descrição!";
            exit;
        }
        else
        {
            $db = new formaPagamentoModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "descricao" => ($_POST['descricao']),
                "estado" => "",
                "status" => 1
            ));
            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVA FORMA DE PAGAMENTO: ' . $_POST['descricao']);

            echo "!1/Cadastro efetuado com sucesso!";

        }

    }

    public function alterar()
    {

        $this->VerificaAcao(3);

        if ($_POST['descricao'] == "")
        {
            echo "/Preencha o campo descrição!";
            exit;
        }

        else
        {

            $db = new formaPagamentoModel();
            $db->update(null, array(
                "data_alt" => $this->DataHora(),
                "descricao" => ($_POST['descricao']),
            ),
                "codigo=" . $this->getParam('cod'));

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU A DESCRIÇÃO DA FORMA DE PAGAMENTO CÓDIGO: ' . $this->getParam('cod'));

            echo "!2/Alteração efetuada com sucesso!";

        }
    }

    public function atualizaStatus()
    {

        $this->VerificaAcao(3);

        $db = new formaPagamentoModel();
        $db->update(null, array(
            "data_alt" => $this->DataHora(),
            "status" => $this->getParam('status')
        ),
            "codigo=" . $this->getParam('cod'));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DA FORMA DE PAGAMENTO CÓDIGO: ' . $this->getParam('cod'));

        echo "!2/Alteração efetuada com sucesso!";

    }
}