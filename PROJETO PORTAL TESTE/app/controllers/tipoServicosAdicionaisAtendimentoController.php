<?php

class tipoServicosAdicionaisAtendimento extends Controller
{
    public function index_Action()
    {
        $servicos = new tipoServicosAdicionaisAtendimentoModel();
        $listaServicos = $servicos->consultaTipoServicosAdicionaisMedidas(null, null, null, null, 'tipoServicosAdicionais.status != 0', null, null, null);
        $dados['listaServicosAdicionais'] = $listaServicos;

        $unidade = new unidadeMedidaModel();
        $listaUnidade = $unidade->consultaUnidadeMedida(null, null, null, null, 'status != 0', null, null, null);
        $dados['listaUnidadeMedida'] = $listaUnidade;

        $this->view('dataTipoServicosAdicionaisAtendimento', $dados);
    }

    public function gravar()
    {
        $this->VerificaAcao(2);

        if ($_POST['descricao'] == "")
        {
            $this->msg("Preencha o campo descrição", "error");
            exit;
        }
        if ($_POST['tipo'] == "")
        {
            $this->msg("Selecione o tipo", "error");
            exit;
        }
        if ($_POST['valor'] == "")
        {
            $this->msg("Preencha o campo valor", "error");
            exit;
        }
        if ($_POST['comissao'] == "")
        {
            $this->msg("Preencha o campo comissão", "error");
            exit;
        }
        else
        {
            $db = new tipoServicosAdicionaisAtendimentoModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "descricao" => ($_POST['descricao']),
                "codigoUnidadeMedida" => ($_POST['tipo']),
                "valor" => ($_POST['valor']),
                "comissao" => str_replace("%", "", $_POST['comissao']),
                "status" => 1
            ));
            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO TIPO DE SERVIÇO ADICIONAL: ' . $_POST['descricao']);

            $this->msg("Cadastro efetuado com sucesso", "success");
        }
    }

    public function editar()
    {
        $servicos = new tipoServicosAdicionaisAtendimentoModel();
        $listaServicos = $servicos->consultaTipoServicosAdicionaisMedidas(null, null, null, null, $_POST['filtro'], null, null, null);

        echo json_encode($listaServicos[0]);
    }

    public function alterar()
    {
        $this->VerificaAcao(3);

        if ($_POST['descricao'] == "")
        {
            $this->msg("Preencha o campo descrição", "error");
            exit;
        }
        if ($_POST['tipo'] == "")
        {
            $this->msg("Selecione o tipo", "error");
            exit;
        }
        if ($_POST['valor'] == "")
        {
            $this->msg("Preencha o campo valor", "error");
            exit;
        }
        if ($_POST['comissao'] == "")
        {
            $this->msg("Preencha o campo comissão", "error");
            exit;
        }
        if ($_POST['comissao'] > 100)
        {
            $this->msg("A comissão não pode ser maior que 100%", "error");
            exit;
        }
        else
        {
            $db = new tipoServicosAdicionaisAtendimentoModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "descricao" => ($_POST['descricao']),
                    "codigoUnidadeMedida" => ($_POST['tipo']),
                    "valor" => ($_POST['valor']),
                    "comissao" => str_replace("%", "", $_POST['comissao'])
                ),
                "codigo=" . $this->getParam('cod')
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O TIPO DE SERVIÇO ADICIONAL: ' . $this->getParam('cod'));

            $this->msg("Alteração efetuada com sucesso", "success");
        }
    }

    public function apagar()
    {
        $this->VerificaAcao(3);

        $filtro = json_decode($_POST['filtro'], true);

        $db = new tipoServicosAdicionaisAtendimentoModel();
        $db->update(
            null,
            array(
                "status" => 0
            ),
            "codigo=" . $filtro
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DO SERVIÇO ADICIONAL PARA EXCLUIDO: ' . $this->getParam('cod'));

        $this->msg("Excluido com sucesso", "success");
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
