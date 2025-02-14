<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class carteira extends Controller
{
    public function index_Action()
    {
        $tipoUsuario = $_SESSION['userData']['tipo_usuario'];
        $codigoEntidade = $_SESSION['dataEntidade'][0]['codigoEntidade'];

        //se o usuário for do tipo MASTER visualiza tudo.
        if ($tipoUsuario <= 2)
        {
            $condicaoEntidade = 'unidade.status = 1';
            $and = ' AND unidade.status = 1 AND unidade.codigo != 0';
        }
        else
        {
            $condicaoEntidade = 'unidade.codigo = ' . $codigoEntidade;
            $and = ' AND unidade.codigo != 0';
        }

        $unidade = new unidadeModel();
        $listaUnidade = $unidade->consultaUnidade(null, null, null, null, $condicaoEntidade, $and, null, null);
        //$dados['listaUnidade'] = $listaUnidade;

        $pessoa = new pessoaModel();
        $listaPessoa = $pessoa->consultaInfoEmpresa("pessoa.codigo_entidade = " . $_SESSION['dataEntidade'][0]['codigoEntidade'] . " and pessoa.tipo_entidade = " . $_SESSION['dataEntidade'][0]['tipo_entidade']);

        /*$listaPessoaAll = $pessoa->consultaPessoaEntidade();

        foreach (array(0,1,2,3,4) as $valorA) {

          foreach ($listaPessoaAll[$valorA] as $keyP => $valorP) {

          $arrayR[] = array(
              "codigoPessoa" => $valorP["codigoPessoa"],
              "nomePessoa"   => $valorP["entidade"]
            );

          }

        }*/

        if ($codigoEntidade == 1)
        {
            $listaP = $arrayR;
        }
        else
        {
            $cliente = new clienteModel();
            $listaCliente = $cliente->consultaCliente(null, null, null, null, "cliente.representante_codigo = {$codigoEntidade}", null, null, null);

            foreach ($listaCliente as $keyCl => $valorCl)
            {
                $listaClienteP[] = array(
                    "codigoPessoa" => $valorCl["codigo"],
                    "nomePessoa" => $valorCl["nome"]
                );
            }

            $listaP = $listaClienteP;
        }

        //$dados['listaPessoaA'] = $listaP;

        $carteira = new carteiraModel();
        $listaCarteira = $carteira->consultaCarteira(null, null, null, null, null, null, null, null);

        //$listaCarteira = $carteira->consultaCarteira( null, null, null, null, "carteira.codigo_pessoa = {$listaPessoa[0]["codigo"]}", null, null, null );

        foreach ($listaCarteira as $valorCarteira)
        {
            $pessoaCarteria = $pessoa->consultaInfoEmpresa("pessoa.codigo = {$valorCarteira["codigo_pessoa"]}");
            $empresaAtendente = $pessoa->consultaPerfilEmpresa($pessoaCarteria[0]["token_entidade"]);

            $listaCarteiraR[] = array(
                "codigo" => $valorCarteira["codigo"],
                "descricao" => $valorCarteira["descricao"],
                "status" => $valorCarteira["status"],
                "nomeEmpresaAtendente" => $empresaAtendente[0]["nome"]
            );
        }

        $dados['listaCarteira'] = $listaCarteiraR;

        $this->view('dataCarteira', $dados);
    }

    public function novo()
    {
        $this->view('carteiraNovo');
    }

    public function gravar()
    {
        $this->VerificaAcao(2);

        if ($_POST['nome'] == "")
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo nome da carteira!",
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => null
            );

            echo(json_encode($result));
            exit;
        }
        if (count($_POST['funcResponsavel']) <= 0)
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Selecione um responsavel!",
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => null
            );

            echo(json_encode($result));
            exit;
        }
        if (count($_POST['empresaSolicitante']) <= 0)
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Selecione a Empresa Solicitante!",
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => null
            );

            echo(json_encode($result));
            exit;
        }
        else
        {
            $entidadeAtendente = $_POST['codigoPessoaAtendente'][0];
            $funcionarioAtendente = $_POST['funAtendente'];
            $funcionarioResponsavel = $_POST['funcResponsavel'][0];

            $empresaSolicitante = $_POST['empresaSolicitante'];

            $carteira = new carteiraModel();
            $carteira->insert(null, array(
                "data_cad" => $this->DataHora(),
                "descricao" => ($_POST['nome']),
                "codigo_pessoa" => $entidadeAtendente,
                "status" => 1
            ));

            $codigoCarteira = $carteira->consultaCarteira(null, array('MAX(codigo)' => ''), null, null, 'carteira.codigo_pessoa = ' . $entidadeAtendente, null, null, null);

            if (count($funcionarioAtendente) > 0)
            {
                $relCF = new relCarteiraFuncionarioModel();

                foreach ($funcionarioAtendente as $keyD => $valueD)
                {
                    if ($valueD == $funcionarioResponsavel)
                    {
                        $funcionarioResponsavelR = 1;
                    }
                    else
                    {
                        $funcionarioResponsavelR = 0;
                    }

                    $relCF->insert(null, array(
                        "data_cad" => $this->DataHora(),
                        "codigo_carteira" => $codigoCarteira[0]['MAX(codigo)'],
                        "codigo_funcionario" => $valueD,
                        "responsavel_carteira" => $funcionarioResponsavelR,
                        "status" => 1
                    ));
                }
            }

            if (count($empresaSolicitante) > 0)
            {
                $relCPS = new relCarteiraPessoaSolicitanteModel();

                foreach ($empresaSolicitante as $keyCP => $valorCP)
                {
                    $relCPS->insert(null, array(
                        "data_cad" => $this->DataHora(),
                        "codigo_carteira" => $codigoCarteira[0]['MAX(codigo)'],
                        "codigo_pessoa_solicitante" => $valorCP,
                        "status" => 1
                    ));
                }
            }

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData("email"), $tipoAcao = "CADASTRO", $acao = "CADASTROU NOVA CARTEIRA: {$codigoCarteira[0]['MAX(codigo)']}");

            $result = array(
                "tipo" => 1,
                "modal" => false,
                "titulo" => "Alerta",
                "descricao" => "Cadastro efetuada com sucesso",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true,
                "irPara" => "/carteira/index/" . date('Y') . "/71",
            );

            echo(json_encode($result));
        }
    }

    public function editar()
    {
        $pessoa = new pessoaModel();
        $carteira = new carteiraModel();
        $listaCarteira = $carteira->consultaCarteira(null, array("descricao" => "", "codigo_pessoa AS codigoPessoaAtendente" => ""), null, null, "carteira.codigo = {$this->descriptografaParametro($this->getParam("id"))}", null, null, null);
        $dados['listaCarteira'] = $listaCarteira;

        $relFC = new relCarteiraFuncionarioModel();
        $listaRelFC = $relFC->consultaRelCarteiraFuncionario(
            null,
            array(
                "relCarteiraFuncionario.codigo" => "",
                "relCarteiraFuncionario.codigo_funcionario" => "",
                "relCarteiraFuncionario.responsavel_carteira" => "",
                "funcionario.nome AS nome_funcionario" => ""
            ),
            null,
            "INNER JOIN funcionario ON funcionario.codigo = relCarteiraFuncionario.codigo_funcionario",
            "relCarteiraFuncionario.codigo_carteira = {$this->descriptografaParametro($this->getParam("id"))}",
            null,
            null,
            null
        );

        $dados['listaRelFC'] = $listaRelFC;

        $relCPS = new relCarteiraPessoaSolicitanteModel();
        $listaRelCPS = $relCPS->consultaRelCarteiraPessoaSolicitante(
            null,
            array(
                "relCarteiraPessoaSolicitante.codigo_pessoa_solicitante AS codigoPessoaSolicitante" => "",
                "pessoa.token_entidade" => ""
            ),
            null,
            "INNER JOIN pessoa ON pessoa.codigo = relCarteiraPessoaSolicitante.codigo_pessoa_solicitante",
            "relCarteiraPessoaSolicitante.codigo_carteira = {$this->descriptografaParametro($this->getParam("id"))}",
            null,
            null,
            null
        );

        $tokes = array_column($listaRelCPS, 'token_entidade');

        $tokes = "'" . implode("','", $tokes) . "'";

        $listaPessoaSol = array_filter($pessoa->consultaPessoaEntidade('.token IN(' . $tokes . ')'));

        foreach (array_keys($listaPessoaSol) as $valorA)
        {
            foreach ($listaPessoaSol[$valorA] as $keyP => $valorP)
            {
                $arrayR[] = array(
                    "codigoPessoaSol" => $valorP["codigoPessoa"],
                    "nomePessoaSol" => $valorP["entidade"]
                );
            }
        }


        $dados['listaRelCPS'] = $arrayR;

        $this->view('carteiraAlt', $dados);
    }

    public function alterar()
    {
        $this->VerificaAcao(3);

        if ($_POST['nome'] == "")
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo nome da carteira!",
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => null
            );

            echo(json_encode($result));
            exit;
        }
        if (count($_POST['funcResponsavel']) <= 0)
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Selecione um responsavel!",
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => null
            );

            echo(json_encode($result));
            exit;
        }
        if (count($_POST['empresaSolicitante']) <= 0)
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Selecione a Empresa Solicitante!",
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => null
            );

            echo(json_encode($result));
            exit;
        }
        else
        {
            $db = new carteiraModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "descricao" => ($_POST['nome'])
                ),
                "codigo = {$this->descriptografaParametro($this->getParam("id"))}"
            );

            $entidadeAtendente = $_POST['codigoPessoaAtendente'][0];
            $funcionarioAtendente = $_POST['funAtendente'];
            $funcionarioResponsavel = $_POST['funcResponsavel'][0];

            $empresaSolicitante = $_POST['empresaSolicitante'];

            if (count($funcionarioAtendente) > 0)
            {
                $relCF = new relCarteiraFuncionarioModel();

                $relCF->delete("relCarteiraFuncionario.codigo_carteira = {$this->descriptografaParametro($this->getParam("id"))}");

                foreach ($funcionarioAtendente as $keyD => $valueD)
                {
                    if ($valueD == $funcionarioResponsavel)
                    {
                        $funcionarioResponsavelR = 1;
                    }
                    else
                    {
                        $funcionarioResponsavelR = 0;
                    }

                    $relCF->insert(null, array(
                        "data_cad" => $this->DataHora(),
                        "codigo_carteira" => $this->descriptografaParametro($this->getParam("id")),
                        "codigo_funcionario" => $valueD,
                        "responsavel_carteira" => $funcionarioResponsavelR,
                        "status" => 1
                    ));
                }
            }

            if (count($empresaSolicitante) > 0)
            {
                $relCPS = new relCarteiraPessoaSolicitanteModel();

                $relCPS->delete("relCarteiraPessoaSolicitante.codigo_carteira = {$this->descriptografaParametro($this->getParam("id"))}");

                foreach ($empresaSolicitante as $keyCP => $valorCP)
                {
                    $relCPS->insert(null, array(
                        "data_cad" => $this->DataHora(),
                        "codigo_carteira" => $this->descriptografaParametro($this->getParam("id")),
                        "codigo_pessoa_solicitante" => $valorCP,
                        "status" => 1
                    ));
                }
            }

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O DESCRIÇÃO CARTEIRA: ' . $this->getParam('cod'));

            $result = array(
                "tipo" => 1,
                "modal" => false,
                "titulo" => "Alerta",
                "descricao" => "Cadastro alterado com sucesso",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true,
                "irPara" => "/carteira/index/" . date('Y') . "/71",
            );

            echo(json_encode($result));
        }
    }

    public function atualizaStatus()
    {
        $this->VerificaAcao(3);

        $db = new carteiraModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status" => $this->getParam('status')
            ),
            "codigo=" . $this->getParam('cod')
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DA CARTEIRA: ' . $this->getParam('cod'));

        echo "!2/Alteração efetuada com sucesso!";
    }

    public function consultaSolicitante()
    {
        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] != 1)
        {
            $r = '.nome like "%' . $_POST['filtro'] . '%" and pessoa.tipo_entidade = 2';
        }
        else
        {
            $r = '.nome like "%' . $_POST['filtro'] . '%"';
        }

        $pessoa = new pessoaModel();
        $listaPessoaAll = $pessoa->consultaPessoaEntidadeCarteira($r);

        $listaPessoaAll = array_filter($listaPessoaAll);

        foreach (array_keys($listaPessoaAll) as $valorA)
        {
            foreach ($listaPessoaAll[$valorA] as $keyP => $valorP)
            {
                $arrayR[] = array(
                    "codigoPessoa" => $valorP["codigoPessoa"],
                    "nomePessoa" => $valorP["entidade"]
                );
            }
        }

        echo json_encode($arrayR);
    }
}
