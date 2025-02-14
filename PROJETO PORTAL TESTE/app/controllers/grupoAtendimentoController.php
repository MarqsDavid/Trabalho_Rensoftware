<?php

class grupoAtendimento extends Controller
{

    public function index_Action()
    {

        $pessoa = new pessoaModel();
        $listaPessoa = $pessoa->consultaInfoEmpresa("pessoa.codigo_entidade = " . $_SESSION['dataEntidade'][0]['codigoEntidade'] . " and pessoa.tipo_entidade = " . $_SESSION['dataEntidade'][0]['tipo_entidade']);

        $grupoAtendimento = new grupoAtendimentoModel();
        $listaGrupoAtendimento = $grupoAtendimento->consultaGrupoAtendimento(null, null, null, null, 'grupoAtendimento.cod_pessoa_entidade = ' . $listaPessoa[0]["codigo"], null, null, null);
        $dados['listaGrupoAtendimento'] = $listaGrupoAtendimento;

        $this->view('grupoAtendimento/listaGrupoAtendimento', $dados);
    }

    public function gravar()
    {

        $this->VerificaAcao(2);

        if ($_POST['nome'] == "")
        {
            echo "/Preencha o campo nome do departamento!";
            exit;
        }
        else
        {

            $pessoa = new pessoaModel();
            $entidade = $pessoa->consultaInfoEmpresa("pessoa.codigo_entidade = " . $this->IdEntidade() . " and pessoa.tipo_entidade = " . $this->TipoEntidade());

            $db = new grupoAtendimentoModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "nome" => ($_POST['nome']),
                "codigo_cor" => "#334d9e",
                "cod_pessoa_entidade" => $entidade[0]['codigo'],
                "status" => 1
            ));
            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO GRUPO DE ATENDIMENTO: ' . $_POST['nome']);

            echo "!1/Cadastro efetuado com sucesso!";

        }

    }

    public function alterar()
    {

        $this->VerificaAcao(3);

        if ($_POST['nome'] == "")
        {
            echo "/Preencha o campo nome do departamento!";
            exit;
        }

        else
        {

            $db = new grupoAtendimentoModel();
            $db->update(null, array(
                "data_alt" => $this->DataHora(),
                "nome" => ($_POST['nome'])
            ),
                "codigo=" . $this->getParam('cod'));

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU GRUPO DE ATENDIMENTO: ' . $this->getParam('cod'));

            echo "!2/Alteração efetuada com sucesso!";

        }
    }

    public function atualizaStatus()
    {

        $this->VerificaAcao(3);

        $db = new grupoAtendimentoModel();
        $db->update(null, array(
            "data_alt" => $this->DataHora(),
            "status" => $this->getParam('status')
        ),
            "codigo=" . $this->getParam('cod'));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DO GRUPO DE ATENDIMENTO: ' . $this->getParam('cod'));

        echo "!2/Alteração efetuada com sucesso!";

    }


}