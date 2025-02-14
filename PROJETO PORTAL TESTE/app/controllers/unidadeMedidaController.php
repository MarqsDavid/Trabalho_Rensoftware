<?php

class unidadeMedida extends Controller
{
    public function index_Action()
    {
        $unidade = new unidadeMedidaModel();
        $listaUnidade = $unidade->consultaUnidadeMedida(null, null, null, null, 'status != 0', null, null, null);
        $dados['listaUnidadeMedida'] = $listaUnidade;

        $this->view('dataUnidadeMedida', $dados);
    }

    public function gravar()
    {
        $this->VerificaAcao(2);

        if ($_POST['descricao'] == "")
        {
            $this->msg("Preencha o campo descrição", "error");
            exit;
        }
        else
        {
            $db = new unidadeMedidaModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "descricao" => ($_POST['descricao']),
                "status" => 1
            ));
            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVA UNIDADE DE MEDIDA: ' . $_POST['descricao']);

            $this->msg("Cadastro efetuado com sucesso", "success");
        }
    }

    public function alterar()
    {
        $this->VerificaAcao(3);

        if ($_POST['descricao'] == "")
        {
            $this->msg("Preencha o campo descrição", "error");
            exit;
        }
        else
        {
            $db = new unidadeMedidaModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "descricao" => ($_POST['descricao'])
                ),
                "codigo=" . $this->getParam('cod')
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU A UNIDADE DE MEDIDA: ' . $this->getParam('cod'));

            $this->msg("Alteração efetuada com sucesso", "success");
        }
    }

    public function apagar()
    {
        $this->VerificaAcao(3);

        $filtro = json_decode($_POST['filtro'], true);

        $db = new unidadeMedidaModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status" => 0
            ),
            "codigo=" . $filtro
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DA UNIDADE DE MEDIDA PARA EXCLUIDO: ' . $this->getParam('cod'));

        $this->msg("Excluído com sucesso", "success");
    }

    private function msg($msg, $classe)
    {
        $result = array(
            "tipo" => 1,
            "modal" => true,
            "titulo" => "Alerta",
            "descricao" => $msg,
            "desktop" => false,
            "tipoMsg" => $classe,
            "ocultarAuto" => true,
            "tempoDuracao" => null,
            "redirecionamento" => null,
            "btnClose" => true
        );

        echo(json_encode($result));
    }
}
