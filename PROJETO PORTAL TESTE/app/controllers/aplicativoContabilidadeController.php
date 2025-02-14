<?php

class aplicativoContabilidade extends Controller
{
    public function index_Action()
    {
        $aplicativoContabilidade = new aplicativoContabilidadeModel();
        $listaAplicativoContabilidade = $aplicativoContabilidade->consultaAplicativoContabilidade(null, null, null, null, null, null, null, null);
        $dados['listaAplicativoContabilidade'] = $listaAplicativoContabilidade;

        $this->view('dataAplicativoContabilidade', $dados);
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
            $db = new aplicativoContabilidadeModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "nome" => ($_POST['nome']),
                "status" => 1
            ));
            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO APLICATIVO CONTABIL: ' . $_POST['nome']);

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
            $db = new aplicativoContabilidadeModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "nome" => ($_POST['nome'])
                ),
                "codigo=" . $this->getParam('cod')
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O APLICATIVO CONTABIL: ' . $this->getParam('cod'));

            echo "!2/Alteração efetuada com sucesso!";
        }
    }

    public function atualizaStatus()
    {
        $this->VerificaAcao(3);

        $db = new aplicativoContabilidadeModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status" => $this->getParam('status')
            ),
            "codigo=" . $this->getParam('cod')
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DO APLICATIVO CONTABIL: ' . $this->getParam('cod'));

        echo "!2/Alteração efetuada com sucesso!";
    }
}
