<?php

class tipoAtendimento extends Controller
{
    public function index_Action()
    {
        $pessoa = new pessoaModel();
        $listaPessoa = $pessoa->consultaInfoEmpresa("pessoa.codigo_entidade = " . $_SESSION['dataEntidade'][0]['codigoEntidade'] . " and pessoa.tipo_entidade = " . $_SESSION['dataEntidade'][0]['tipo_entidade']);

        $tipoAtendimento = new tipoAtendimentoModel();
        $listaTipoAtendimento = $tipoAtendimento->consultaTipoAtendimento(null, null, null, null, 'tipoAtendimento.cod_pessoa_entidade = ' . $listaPessoa[0]["codigo"], null, null, null);
        $dados['listaTipoAtendimento'] = $listaTipoAtendimento;

        $departamento = new departamentoModel();
        $listaDepartamento = $departamento->consultaDepartamento(null, null, null, null, 'departamento.cod_pessoa_entidade = ' . $listaPessoa[0]["codigo"], ' AND departamento.status = 1', null, null);
        $dados['listaDepartamento'] = $listaDepartamento;

        $this->view('dataTipoAtendimento', $dados);
    }

    public function gravar()
    {
        $this->VerificaAcao(2);


        if ($_POST['nome'] == "")
        {
            echo "/Preencha o campo nome do tipo do atendimento!";
            exit;
        }
        else
        {
            $pessoa = new pessoaModel();
            $entidade = $pessoa->consultaInfoEmpresa("pessoa.codigo_entidade = " . $this->IdEntidade() . " and pessoa.tipo_entidade = " . $this->TipoEntidade());

            $db = new tipoAtendimentoModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "nome" => ($_POST['nome']),
                "cod_pessoa_entidade" => $entidade[0]['codigo'],
                "status" => 1
            ));

            if (count($_POST['departamento']) > 0)
            {
                $codigoTipoAtendimento = $db->consultaTipoAtendimento(null, array('MAX(codigo)' => ''), null, null, 'tipoAtendimento.cod_pessoa_entidade = ' . $entidade[0]['codigo'], null, null, null);

                $dbD = new relAtendimentoDepartamentoModel();

                foreach ($_POST['departamento'] as $keyD => $valueD)
                {
                    $dbD->insert(null, array(
                        "data_cad" => $this->DataHora(),
                        "codigo_departamento" => $valueD,
                        "cod_tipo_atendimento" => $codigoTipoAtendimento[0]['MAX(codigo)'],
                        "status_check" => 1,
                        "status" => 1
                    ));
                }
            }

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO TIPO DE ATENDIMENTO: ' . $_POST['nome']);

            echo "!1/Cadastro efetuado com sucesso!";
        }
    }

    public function alterar()
    {
        $this->VerificaAcao(3);

        if ($_POST['nome'] == "")
        {
            echo "/Preencha o campo nome do tipo de atendimento!";
            exit;
        }
        else
        {
            $db = new tipoAtendimentoModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "nome" => ($_POST['nome'])
                ),
                "codigo=" . $this->getParam('cod')
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O DESCRIÇÃO DO TIPO DE ATENDIMENTO: ' . $this->getParam('cod'));

            echo "!2/Alteração efetuada com sucesso!";
        }
    }

    public function atualizaStatus()
    {
        $this->VerificaAcao(3);

        $db = new tipoAtendimentoModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status" => $this->getParam('status')
            ),
            "codigo=" . $this->getParam('cod')
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DO TIPO DE ATENDIMENTO: ' . $this->getParam('cod'));

        echo "!2/Alteração efetuada com sucesso!";
    }

    public function vincularDeptAtend()
    {
        $db = new relAtendimentoDepartamentoModel();

        if (count($_POST['relAtenDept']) > 0)
        {
            $db->delete('cod_tipo_atendimento = ' . $_POST["tipoAtendimento"]);

            foreach ($_POST['relAtenDept'] as $keyRelAD => $valorRelAD)
            {
                $db->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "codigo_departamento" => $keyRelAD,
                    "cod_tipo_atendimento" => $_POST["tipoAtendimento"],
                    "status_check" => 1,
                    "status" => 1
                ));

                echo "!1/Permissões atualizadas com sucesso!";
            }
        }
        else
        {
            $db->delete('cod_tipo_atendimento = ' . $_POST["tipoAtendimento"]);
            echo "!1/Permissões atualizadas com sucesso!";
        }
    }
}
