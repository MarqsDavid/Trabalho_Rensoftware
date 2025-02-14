<?php

// ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class atendimento extends Controller
{
    private function filtros($filtroAtendimento)
    {
        $ordenacao = "atendimento.cod_funcionario ASC, atendimento.prioridade DESC, atendimento.data_inicio ASC";
        $codigoFuncionario = $_SESSION['dataEntidade'][0]['codigoFuncionario'];
        
        $where = "atendimento.codigo > 0 AND atendimento.codigo_status NOT IN(26, 28) AND atendimento.cod_funcionario = {$codigoFuncionario}";
        $whereDep = "funcionario.codigo = {$codigoFuncionario} and funcionario.status = 1 and dep.status = 1";

        $model = new Model();
        $resultadoDep = $model->read(
            null,
            [
                "dep.codigo" => ""
            ], 
            "funcionario",
            "
                INNER JOIN relFuncDept rfd ON rfd.codigo_funcionario = funcionario.codigo
                INNER JOIN departamento dep ON dep.codigo = rfd.codigo_departamento
            ",
            $whereDep,
            "GROUP BY dep.codigo"
        );

        if (count($resultadoDep) > 0)
        {
            $listCodigoDep = implode(',', array_column($resultadoDep, 'codigo'));
            $where .= " OR ((atendimento.cod_funcionario = '-1' AND atendimento.codigo_status NOT IN(26, 28)) AND atendimento.cod_departamento in({$listCodigoDep}))";
        }

        if ($filtroAtendimento["filtroAten"])
        {
            $filtroOrdenacao = $filtroAtendimento["ordenamento"];
            $filtroAtendimento = $filtroAtendimento["filtroAten"];
            $where = "atendimento.codigo > 0";

            if (!empty($filtroAtendimento['codigo']))
            {
                $where .= " AND atendimento.codigo = " . $filtroAtendimento['codigo'];
            }
            else
            {
                $campoData = "atendimento.data_inicio";

                switch ($filtroAtendimento["tipoDataAtendimento"])
                {
                    case 2:
                        $campoData = "atendimento.data_previsao_inicio";
                        break;
                    case 3:
                        $campoData = "atendimento.data_fim";
                        break;
                }

                if (!empty($filtroAtendimento["solicitante"]))
                {
                    $where .= " AND atendimento.nome_pessoa_sol like '%{$filtroAtendimento[solicitante]}%'";
                }

                if (!empty($filtroAtendimento["pessoa"]))
                {
                    $where .= " AND atendimento.cod_pessoa_entidade_sol = {$filtroAtendimento["pessoa"]}";
                }

                if (!empty($filtroAtendimento["formaDeAtendimeno"]))
                {
                    $where .= " AND atendimento.cod_canal_atendimento = {$filtroAtendimento["formaDeAtendimeno"]}";
                }

                if (!empty($filtroAtendimento["tipoAtendimento"]))
                {
                    $where .= " AND atendimento.cod_tipo_atendimento = {$filtroAtendimento["tipoAtendimento"]}";
                }

                if (!empty($filtroAtendimento["funcionario"]))
                {
                    $where .= " AND (atendimento.cod_funcionario = {$filtroAtendimento["funcionario"]})";
                }

                if ($filtroAtendimento["departamento"][0] != '')
                {
                    $departamentos = implode(",", $filtroAtendimento["departamento"]);
                    $where .= " AND atendimento.cod_departamento in({$departamentos})";
                }

                if ($filtroAtendimento["status"] != '')
                {
                    $where .= " AND atendimento.codigo_status = {$filtroAtendimento["status"]}";
                }

                if (!empty($filtroAtendimento["periodoInicio"]))
                {
                    $where .= " AND date({$campoData}) >= '{$this->converteData->ConvDate($filtroAtendimento["periodoInicio"])}'";
                }

                if (!empty($filtroAtendimento["periodoFinal"]))
                {
                    $where .= " AND date({$campoData}) <= '{$this->converteData->ConvDate($filtroAtendimento["periodoFinal"])}'";
                }

                switch ($filtroOrdenacao)
                {
                    case 2:
                        $ordenacao = "{$campoData} DESC";
                        break;
                    case 3:
                        $ordenacao = "{$campoData} ASC";
                        break;
                    case 4:
                        $ordenacao = "atendimento.cod_funcionario ASC, atendimento.prioridade DESC";
                        break;
                    case 5:
                        $ordenacao = "atendimento.cod_funcionario ASC, atendimento.prioridade ASC";
                        break;
                }
            }
        }

        if ($this->VerificaAction(14) != true)
        {
            $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
            $where .= " AND atendimento.cod_pessoa_entidade_atend = {$codigoPessoaEntidadeAtendente}";
        }

        $resultado = ['where' => $where, 'ordenacao' => $ordenacao];
        return $resultado;
    }

    public function index_Action()
    {
        $this->VerificaAcao(1);

        $funcionarios = new funcionarioModel();
        $listaFuncionario = $funcionarios->consultaUnicoFuncionario(
            null,
            array(
                "funcionario.codigo" => "",
                "funcionario.nome" => ""
            ),
            null,
            'inner join relFuncDept on relFuncDept.codigo_funcionario = funcionario.codigo',
            "funcionario.codigo_unidade = {$_SESSION['dataEntidade'][0]['codigoEntidade']}",
            "AND funcionario.status = 1 AND funcionario.codigo != 1 AND funcionario.tipo_entidade = 1
                 group by funcionario.codigo",
            "funcionario.nome ASC",
            null
        );
        $dados['listaFuncionario'] = $listaFuncionario;

        $statusProspect = new statusProspectModel();
        $listaStatus = $statusProspect->consultaStatus(
            null,
            null,
            null,
            null,
            "statusProspect.tipo_status = 3",
            "AND statusProspect.status = 1",
            "statusProspect.descricao ASC",
            null
        );
        $dados['listaStatus'] = $listaStatus;

        $pessoa = new pessoaModel();
        $entidade = $pessoa->consultaInfoEmpresa("pessoa.codigo_entidade = " . $this->IdEntidade() . " and pessoa.tipo_entidade = " . $this->TipoEntidade());

        $tipoAtendimento = new tipoAtendimentoModel();
        $dados['listaTipoAtendimento'] = $tipoAtendimento->consultaTipoAtendimento(null, null, null, null, 'tipoAtendimento.status = 1', 'and tipoAtendimento.cod_pessoa_entidade =' . $entidade[0]["codigo"], 'tipoAtendimento.nome ASC', null);

        $departamento = new departamentoModel();
        $dados['listaDepartamento'] = $departamento->consultaDepartamento(null, null, null, null, 'status = 1 and cod_pessoa_entidade =' . $entidade[0]["codigo"], null, 'nome asc', null);

        $pessoaModel = new pessoaModel();
        $dados['listaCliente'] = $pessoaModel->consultaListaPessoaAtendimento(null);

        $filtroAtendimento = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);
        $filtrosPesquisa = $this->filtros($filtroAtendimento);

        $atendimentoFuncionario = new relAtendimentoFuncionarioModel();
        $listaAtendimentoGeral = $atendimentoFuncionario->consultaAtendimentoGeral("DISTINCT", null, null, null, $filtrosPesquisa['where'], null, $filtrosPesquisa['ordenacao'], 50);

        $dados['totalizadores'] = $this->totalizadores($listaAtendimentoGeral);
        $dados['listaAtendimento'] = $listaAtendimentoGeral;

        $this->view('atendimento/dataAtendimento', $dados);
    }

    private function totalizadores($arrayObj)
    {
        $aberto = 0;
        $emAtendimento = 0;
        $encaminhado = 0;
        $finalizado = 0;

        if (count($arrayObj) > 0)
        {
            foreach ($arrayObj['dados'] as $valor)
            {
                if ($valor['codigo_status'] == 22)
                {
                    $aberto += 1;
                }
                if ($valor['codigo_status'] == 24)
                {
                    $emAtendimento += 1;
                }
                if ($valor['codigo_status'] == 25)
                {
                    $encaminhado += 1;
                }
                if ($valor['codigo_status'] == 26)
                {
                    $finalizado += 1;
                }
            }
            return [
                "aberto" => $aberto,
                "emAtendimento" => $emAtendimento,
                "encaminhado" => $encaminhado,
                "finalizado" => $finalizado,
            ];
        }
        else
        {
            return [
                "aberto" => "0",
                "emAtendimento" => "0",
                "encaminhado" => "0",
                "finalizado" => "0",
            ];
        }
    }

    public function pesquisaCliente()
    {
        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
        {
            $entidade = null;
        }
        else
        {
            $entidade = "AND pessoa.tipo_entidade = 2 AND representante_codigo = {$_SESSION['dataEntidade'][0]['codigoEntidade']}";
        }

        $cliente = new clienteModel();
        $listaCliente = $cliente->consultaClienteFilter(
            null,
            null,
            null,
            null,
            "cliente.nome LIKE '%" . $_POST["filtro"] . "%'",
            $entidade,
            null,
            null
        );

        echo json_encode($listaCliente);
    }

    public function dataQueryTotaisAtendimento()
    {
        $filtroAtendimento = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"])['filtroAten'];

        $filtrosPesquisa = $this->filtros($filtroAtendimento);
        $where = $filtrosPesquisa['where'];

        $atendimento = new atendimentoModel();
        $listaAtendimento = $atendimento->consultaAtendimentoAll(
            'distinct',
            ['count(atendimento.codigo) as totais' => '', 'atendimento.codigo_status' => ''],
            null,
            null,
            $where,
            'group by codigo_status',
            null,
            null
        );

        $totalAberto = 0;
        $totalEmAtendimento = 0;
        $totalEncaminhado = 0;
        $totalFinalizado = 0;

        foreach ($listaAtendimento as $total)
        {
            if ($total['codigo_status'] == 22 and $total['totais'] > 0)
            {
                $totalAberto = $total['totais'];
            }
            if ($total['codigo_status'] == 24 and $total['totais'] > 0)
            {
                $totalEmAtendimento = $total['totais'];
            }
            if ($total['codigo_status'] == 25 and $total['totais'] > 0)
            {
                $totalEncaminhado = $total['totais'];
            }
            if ($total['codigo_status'] == 26 and $total['totais'] > 0)
            {
                $totalFinalizado = $total['totais'];
            }
        }

        $listaT = array(
            "totalAberto" => $totalAberto,
            "totalEmAtendimento" => $totalEmAtendimento,
            "totalEmcaminhado" => $totalEncaminhado,
            "totalFinalizado" => $totalFinalizado,
        );

        echo json_encode($listaT);
    }

    public function dataQueryAtendimento()
    {
        $atendimentoFuncionario = new relAtendimentoFuncionarioModel();
        $pessoa = new pessoaModel();

        $codigoFuncionario = $_SESSION['dataEntidade'][0]['codigoFuncionario'];
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];

        $primeiroDiaMes = date("Y-m-01 00:00:00");
        $ultimoDiaMes = date('Y-m-t 23:59:59');
        $andF = null;
        $limit = null;

        // Filtros individuais por status
        if ($_POST["filtro"])
        {
            if ($_POST["filtro"] == "totalAbertoF")
            {
                $whereF = "atendimento.data_inicio BETWEEN '" . $primeiroDiaMes . "' ";
                $andF = "AND '" . $ultimoDiaMes . "' AND atendimento.codigo_status = 22";
            }
            elseif ($_POST["filtro"] == "totalNaoAtendidoF")
            {
                $whereF = "atendimento.data_inicio BETWEEN '" . $primeiroDiaMes . "' ";
                $andF = "AND '" . $ultimoDiaMes . "' AND atendimento.codigo_status = 28 AND atendimento.statusSolucao = 2";
            }
            elseif ($_POST["filtro"] == "totalEmAtendimentoF")
            {
                $whereF = "atendimento.data_inicio BETWEEN '" . $primeiroDiaMes . "' ";
                $andF = "AND '" . $ultimoDiaMes . "' AND atendimento.codigo_status = 24 AND atendimento.statusSolucao != 2";
            }
            elseif ($_POST["filtro"] == "totalEncaminhadoF")
            {
                $whereF = "atendimento.data_inicio BETWEEN '" . $primeiroDiaMes . "' ";
                $andF = "AND '" . $ultimoDiaMes . "' AND atendimento.codigo_status = 25 AND atendimento.statusSolucao != 2";
            }
        }
        // Filtros avançado
        elseif ($_POST['filtroAten'])
        {
            if ($_POST["filtroAten"]["codigo"])
            {
                $whereF = "atendimento.protocolo = {$_POST["filtroAten"]["codigo"]}";
                $andF = null;
            }
            elseif ($_POST["filtroAten"]["pessoa"])
            {
                $whereF = "atendimento.cod_pessoa_entidade_sol = {$_POST["filtroAten"]["pessoa"]}";

                if ($_POST["filtroAten"]["periodoInicio"])
                {
                    if ($_POST["filtroAten"]["periodoFinal"])
                    {
                        $andF = " AND atendimento.data_inicio BETWEEN '{$this->converteData->ConvDate($_POST["filtroAten"]["periodoInicio"])}' AND '{$this->converteData->ConvDate($_POST["filtroAten"]["periodoFinal"])}'";
                    }
                }
                if ($_POST["filtroAten"]["status"])
                {
                    $andF = $andF . " AND atendimento.codigo_status = {$_POST["filtroAten"]["status"]}";
                }
                if ($_POST["filtroAten"]["funcionario"])
                {
                    $andF = $andF . " AND atendimento.cod_funcionario = {$_POST["filtroAten"]["funcionario"]}";
                }
            }
            elseif ($_POST["filtroAten"]["tipoAtendimento"])
            {
                $whereF = "atendimento.cod_tipo_atendimento = {$_POST["filtroAten"]["tipoAtendimento"]}";

                if ($_POST["filtroAten"]["funcionario"])
                {
                    $andF = $andF . " AND atendimento.cod_funcionario = {$_POST["filtroAten"]["funcionario"]}";
                }

                if ($_POST["filtroAten"]["periodoInicio"])
                {
                    if ($_POST["filtroAten"]["periodoFinal"])
                    {
                        $andF = " AND atendimento.data_inicio BETWEEN '{$this->converteData->ConvDate($_POST["filtroAten"]["periodoInicio"])}' AND '{$this->converteData->ConvDate($_POST["filtroAten"]["periodoFinal"])}'";
                    }
                }
                if ($_POST["filtroAten"]["pessoa"])
                {
                    $andF = $andF . " AND atendimento.cod_pessoa_entidade_sol = {$_POST["filtroAten"]["pessoa"]}";
                }
                if ($_POST["filtroAten"]["status"])
                {
                    $andF = $andF . " AND atendimento.codigo_status = {$_POST["filtroAten"]["status"]}";
                }
            }
            elseif ($_POST["filtroAten"]["funcionario"])
            {
                $whereF = "atendimento.cod_funcionario = {$_POST["filtroAten"]["funcionario"]}";

                if ($_POST["filtroAten"]["periodoInicio"])
                {
                    if ($_POST["filtroAten"]["periodoFinal"])
                    {
                        $andF = " AND atendimento.data_inicio BETWEEN '{$this->converteData->ConvDate($_POST["filtroAten"]["periodoInicio"])}' AND '{$this->converteData->ConvDate($_POST["filtroAten"]["periodoFinal"])}'";
                    }
                }
                if ($_POST["filtroAten"]["pessoa"])
                {
                    $andF = $andF . " AND atendimento.cod_pessoa_entidade_sol = {$_POST["filtroAten"]["pessoa"]}";
                }
                if ($_POST["filtroAten"]["status"])
                {
                    $andF = $andF . " AND atendimento.codigo_status = {$_POST["filtroAten"]["status"]}";
                }
            }
            elseif ($_POST["filtroAten"]["status"])
            {
                $whereF = "atendimento.codigo_status = {$_POST["filtroAten"]["status"]}";

                if ($_POST["filtroAten"]["periodoInicio"])
                {
                    if ($_POST["filtroAten"]["periodoFinal"])
                    {
                        $andF = " AND atendimento.data_inicio BETWEEN '{$this->converteData->ConvDate($_POST["filtroAten"]["periodoInicio"])}' AND '{$this->converteData->ConvDate($_POST["filtroAten"]["periodoFinal"])}'";
                    }
                }
                if ($_POST["filtroAten"]["pessoa"])
                {
                    $andF = $andF . " AND atendimento.cod_pessoa_entidade_sol = {$_POST["filtroAten"]["pessoa"]}";
                }
                if ($_POST["filtroAten"]["funcionario"])
                {
                    $andF = $andF . " AND atendimento.cod_funcionario = {$_POST["filtroAten"]["funcionario"]}";
                }
            }
            elseif ($_POST["filtroAten"]["periodoInicio"] && $_POST["filtroAten"]["periodoFinal"])
            {
                $whereF = "atendimento.data_inicio BETWEEN '{$this->converteData->ConvDate($_POST["filtroAten"]["periodoInicio"])}' AND '{$this->converteData->ConvDate($_POST["filtroAten"]["periodoFinal"])}'";
                $andF = null;
            }
            else
            {
                $whereF = "atendimento.codigo > 0";
                $andF = "AND atendimento.codigo_status != 26";
            }
        }
        else
        {
            $whereF = "atendimento.codigo > 0";
            $andF = "AND atendimento.codigo_status NOT IN(26, 28)";
        }


        if ($this->VerificaAction(14) == true)
        {
            if ($_POST['filtro'] || $_POST['filtroAten'])
            {
                $where = $whereF;
                $and = $andF;
                $limit = 100;
            }
            else
            {
                $where = "atendimento.codigo > 0";
                $and = "AND atendimento.codigo_status NOT IN(26, 28)";
                $limit = 20;
            }
        }
        elseif ($this->VerificaAction(28) == true)
        {
            if ($_POST['filtro'] || $_POST['filtroAten'])
            {
                $where = $whereF;
                $and = $andF . " AND atendimento.cod_pessoa_entidade_atend = {$codigoPessoaEntidadeAtendente}";
                $limit = 100;
            }
            else
            {
                $where = "atendimento.codigo > 0";
                $and = "AND atendimento.codigo_status NOT IN(26, 28) AND atendimento.cod_pessoa_entidade_atend = {$codigoPessoaEntidadeAtendente}";
                $limit = 20;
            }
        }
        else
        {
            if ($_POST['filtro'] || $_POST['filtroAten'])
            {
                $where = $whereF;
                $and = $andF . " AND relAtendimentoFuncionario.codigo_funcionario = {$codigoFuncionario} AND atendimento.cod_pessoa_entidade_atend = {$codigoPessoaEntidadeAtendente}";
                $limit = 100;
            }
            else
            {
                $where = "atendimento.codigo > 0";
                $and = "AND atendimento.codigo_status NOT IN(26, 28) AND atendimento.cod_funcionario = {$codigoFuncionario} AND relAtendimentoFuncionario.codigo_funcionario = {$codigoFuncionario} AND atendimento.cod_pessoa_entidade_atend = {$codigoPessoaEntidadeAtendente}";
                $limit = 20;
            }
        }

        if ($_POST['ordenamento'] == 1)
        {
            $ordenacao = "atendimento.prioridade DESC, atendimento.data_inicio DESC";
        }
        elseif ($_POST['ordenamento'] == 2)
        {
            $ordenacao = "atendimento.data_cad DESC";
        }
        elseif ($_POST['ordenamento'] == 3)
        {
            $ordenacao = "atendimento.data_cad ASC";
        }
        elseif ($_POST['ordenamento'] == 4)
        {
            $ordenacao = "atendimento.data_fim DESC";
        }
        elseif ($_POST['ordenamento'] == 5)
        {
            $ordenacao = "atendimento.data_fim ASC";
        }


        $listaAtendimento = $atendimentoFuncionario->consultaAtendimentoRelFuncionario(
            "distinct",
            null,
            null,
            null,
            $where,
            $and . " AND atendimento.status != 0",
            $ordenacao,
            $limit
        );


        $listaAtendimentoR = $listaAtendimento;


        foreach ($listaAtendimentoR as $listaAten)
        {
            $entidadeAtendente = $pessoa->consultaInfoEmpresa("pessoa.codigo = {$listaAten["cod_pessoa_entidade_atend"]}");

            $entidadeSol = $pessoa->consultaInfoEmpresa("pessoa.codigo = {$listaAten["cod_pessoa_entidade_sol"]}");

            $li = '';

            if ($this->VerificaAction(22) == true && $listaAten['codigo_status'] != 22)
            {
                $li .= '<li><a href="/atendimento/detalheAtendimento/' . date('Y') . '/53/id/' . $this->criptografaParametro($listaAten["codigo"] . "@entra") . '/empresa/' . $this->criptografaParametro($entidadeSol[0]["token_entidade"]) . '/view/0"><span class="glyphicon glyphicon-eye-open"></span> Visualizar</a></li>';
            }

            if ($this->VerificaAction(12) == true || $listaAten['codigoFuncionario'] == $_SESSION['dataEntidade'][0]["codigoFuncionario"])
            {
                if ($listaAten['codigo_status'] != 26)
                {
                    $li .= '<li><a href="#myAtender" onClick="atender(\'' . $this->criptografaParametro($listaAten["codigo"] . "@entra") . '\', ' . date('Y') . ', \'' . $this->criptografaParametro($entidadeSol[0]["token_entidade"]) . '\', 1 )" data-toggle="modal"><span class="glyphicon glyphicon-headphones text-success"></span> Atender</a></li>';
                }
            }
            if ($this->VerificaAction(22) == true && $listaAten['codigo_status'] != 26 && $listaAten['codigo_status'] != 27)
            {
                $li .= '<li><a href="#myExcluir" onClick="excluir(\'' . $this->criptografaParametro($listaAten["codigo"] . "@entra") . '\', ' . date('Y') . ')" data-toggle="modal"><span class="glyphicon glyphicon-trash text-danger"></span> Excluir</a></li>';
            }
            if ($listaAten['statusSolucao'] == 2 && $listaAten['codigo_status'] == 26 && $listaAten['codigo_grupo'] == null)
            {
                $li .= '<li><a onclick="novoAtendimentoPerdido()" href="/atendimento/retornoAtendimentoPerdido/' . date('Y') . '/53/codigoPessoaSol/' . $listaAten["cod_pessoa_entidade_sol"] . '"><span class="glyphicon glyphicon-headphones text-success"></span> Novo Atendimento</a></li>';
            }
            else
            {
                $li .= '';
            }

            if ($listaAten['prioridade'] == 1)
            {
                $prioridade = 'btn-primary';
            }
            if ($listaAten['prioridade'] == 2)
            {
                $prioridade = 'btn-info';
            }
            if ($listaAten['prioridade'] == 3)
            {
                $prioridade = 'btn-warning';
            }
            if ($listaAten['prioridade'] == 4)
            {
                $prioridade = 'btn-danger';
            }


            $pessoaAtendimentoAten = $pessoa->consultaPerfilEmpresa($entidadeAtendente[0]["token_entidade"]);
            $pessoaAtendimentoSol = $pessoa->consultaPerfilEmpresa($listaAten["tokenEntidade"]);

            $dataInicio = $this->converteData->ConvDateTime($listaAten['data_inicio']);

            if (!isset($listaAten['data_fim']))
            {
                $dataFim = $this->converteData->ConvDateTime($this->DataHora());
            }
            else
            {
                $dataFim = $this->converteData->ConvDateTime($listaAten['data_fim']);
            }

            if ($listaAten['codigo_status'] == 26)
            {
                $dataAbert = $dataInicio;
            }
            else
            {
                $dataAbert = $dataInicio . '<p class="text-primary"><small><span class="fs1" aria-hidden="true"><small> ' . $this->converteData->tempoPercorrido($dataInicio, $dataFim) . '</small></small></p>';
            }

            if ($listaAten['statusSolucao'] == 2 && $listaAten['codigo_status'] == 28)
            {
                $corStatus = "#999999";
                $descricaoStatus = "Não Atendido";
                $totalNaoAtendido = 1;
            }
            else
            {
                $corStatus = $listaAten["corStatus"];
                $descricaoStatus = $listaAten['descricaoStatus'];
            }

            if ($listaAten['codigo_status'] != 22)
            {
                $url = '/atendimento/detalheAtendimento/' . date('Y') . '/53/id/' . $this->criptografaParametro($listaAten["codigo"] . "@entra") . '/empresa/' . $this->criptografaParametro($entidadeSol[0]["token_entidade"]) . '/view/0';
            }
            else
            {
                $url = "#";
            }


            $dadosAten[] = array(
                '<div style="width: 12px !important;"><button type="button" style="width:12px !important; height:12px !important;" class="btn btn-circle btn-timeline ' . $prioridade . '" data-toggle="popover" data-placement="bottom" ></button></div>',
                '<strong><a href="' . $url . '" >' . $this->converteData->formataNumeroPedido($listaAten['protocolo'], 8) . '</a></strong>',
                '<div>' . $dataAbert . '</div>',
                '<div>' . $pessoaAtendimentoSol[0]['nome'] . '</div>',
                '<div>' . $pessoaAtendimentoAten[0]["nome"] . '<p class="text-primary"><small>' . $listaAten['nomeDepartamento'] . '</small></p></div>',
                '<div>' . $listaAten['nomeFuncionario'] . '</div>',
                '<div>' . $this->converteData->ConvDateTime($listaAten['data_fim']) . '</div>',
                '<div class="label" style="background:' . $corStatus . '">' . $descricaoStatus . '</div>',
                '<div class="btn-group pull-right" style="width: 103px;">
            <button type="button" class="btn btn-default" data-toggle="dropdown">Opções</button>
            <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" style=" height: 34px;">
              <span class="caret"></span>
              <span class="sr-only">Toggle Dropdown</span>
            </button>
            <ul class="dropdown-menu" role="menu">
              ' . $li . '
            </ul>
          </div>'
            );
            $li = '';
        }


        $data["data"] = $dadosAten;
        echo json_encode($data);
    }

    public function dataQueryAtendimentoGrupo()
    {
        $id = $this->descriptografaParametro($this->getParam("id"));
        $codigoAtendimento = $this->converteData->soNumero($id);
        $dadosAtenG = [];

        $atendimento = new atendimentoModel();
        $listaAtendimento = $atendimento->consultaAtendimento(null, null, null, null, "atendimento.codigo = {$codigoAtendimento} AND atendimento.status != 0", "GROUP BY atendimento.codigo", null, null);

        if (!empty($listaAtendimento))
        {
            $filtro = null;

            if ($_POST["filtro"])
            {
                $filtro = $_POST["filtro"];
            }

            $listaAtendimentoCliente = $atendimento->consultaAtendimentoCliente($listaAtendimento[0]["cod_pessoa_entidade_sol"], $filtro);

            foreach ($listaAtendimentoCliente as $valorLAC)
            {
                $html = '
                    <a href="/atendimento/detalheAtendimento/' . date('Y') . '/53/id/' . $this->criptografaParametro($valorLAC["codigo"]) . '/empresa/' . $this->criptografaParametro($valorLAC["cod_pessoa_entidade_sol"]) . '/view/0" target="_blank"><div class="info-block block-info clearfix eventosProspect" style="border-left-color:' . $valorLAC["corStatus"] . ';">
                        <div class="row" style="color:#5C5B5B;">
                            <div class="col-md-9">
                                Protocolo: <strong>' . $this->converteData->formataNumeroPedido($valorLAC["protocolo"], 8) . '</strong><br>
                                Entidade atendente: <strong>' . $valorLAC["nomeEntidadeAtend"] . '</strong><br>
                                Departamento: <strong>' . $valorLAC["nomeDepartamento"] . '</strong><br>
                                Tipo Atendimento: <strong>' . $valorLAC["nomeTipoAtendimento"] . '</strong><br>
                                Grupo Atendimento: <strong class="text-primary">' . $valorLAC["nomeGrupoAtendimento"] . '</strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-primary">
                                    <span class="fs1" aria-hidden="true"></span>
                                    Início: <strong>' . $this->converteData->ConvDateTime($valorLAC['data_inicio']) . '</strong>
                                </small>
                                <br>
                                <small class="text-primary">
                                    <span class="fs1" aria-hidden="true"></span>
                                    Fim: <strong>' . $this->converteData->ConvDateTime($valorLAC['data_fim']) . '</strong>
                                </small>
                            </div>
                        </div>
                    </a>
                ';

                $dadosAtenG[] = [$html];
            }
        }

        $data["data"] = $dadosAtenG;
        echo json_encode($data);
    }

    public function novoAtendimento()
    {
        if ($this->GetParam("osnumero") && $this->GetParam("oscliente") && $this->GetParam("tipP") != "unidadeAtivo")
        {
            return $this->alterarClienteAtendimento();
        }

        $pessoa = new pessoaModel();
        $listaEntidade = $pessoa->consultaPessoaEntidadeNovoAtendimento($this->GetParam("token"), $this->GetParam("tipP"));
        $entidade = $pessoa->consultaInfoEmpresa("pessoa.codigo_entidade = " . $this->IdEntidade() . " and pessoa.tipo_entidade = " . $this->TipoEntidade());
        
        $chaveDadosFiltrado = array_keys(array_filter($listaEntidade));
        $resultado = $listaEntidade[$chaveDadosFiltrado[0]];
        $dados['listaEntidade'] = $this->queryUnique($resultado, "codigoPessoa");
        $dados['listaTelefone'] = implode(', ', array_map(function ($item) 
        { 
            return $this->converteData->maskTelefone($item); 
        },
        array_column($resultado, 'metaInfo')));

        $departamento = new departamentoModel();
        $dados['listaDepartamento'] = $departamento->consultaDepartamento(null, null, null, null, 'status = 1 and cod_pessoa_entidade =' . $entidade[0]["codigo"], null, 'nome asc', null);

        $atendimento = new atendimentoModel();
        $listaAtendimento = $atendimento->consultaAtendimento(null, null, null, null, "pessoa.token_entidade = '{$this->GetParam("token")}' AND atendimento.status != 0", "GROUP BY atendimento.codigo", "atendimento.codigo DESC", null);
        $dados['listaAtendimento'] = $listaAtendimento;

        $this->view('novoAtendimento', $dados);
    }

    public function novoGrupoAtendimento()
    {
        $grupoAtendimento = new grupoAtendimentoModel();


        $camposObrigatorios = ['nome_grupo_at' => 'Grupo de atendimento',];
        $validacao = retornoProcessoHelper::validaCampoVazio($camposObrigatorios);

        if ($validacao)
        {
            $maxCodigoInserido = $grupoAtendimento->read(null, ['MAX(grupoAtendimento.codigo) as codigo' => ''], null, null, null, null, null, null)[0]['codigo'] + 1;

            $grupoAtendimento->insert(null, [
                'codigo' => ($maxCodigoInserido),
                'cod_pessoa_entidade' => $_SESSION['dataEntidade'][0]['codigoPessoaEmpresa'],
                'nome' => $_POST['nome_grupo_at'],
                'data_cad' => date('Y-m-d H:i:s'),
                'status' => "1",
            ]);

            $executarFuncao = ['nF' => 'executaPopulaGrupoatendimento', 'param' => $maxCodigoInserido];
            retornoProcessoHelper::sucesso(null, null, null, $executarFuncao);
        }
    }

    public function buscaEntidade()
    {
        if ($this->VerificaAction(9) == true)
        {
            $estado = new estadoModel();
            $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
            $dados['listaEstado'] = $listaEstado;

            $this->view('buscaEntidade', $dados);
        }
        else
        {
            $referer = getallheaders()['Referer'];
            header("Location: {$referer}/ac/2/msg/Você não tem permissão para executar essa ação!/status/0");
        }
    }

    public function detalheAtendimento()
    {
        $id = $this->descriptografaParametro($this->GetParam("id"));
        $view = $this->GetParam("view");
        $codigoAtendimento = $this->converteData->soNumero($id);

        $pessoa = new pessoaModel();
        $atendimento = new atendimentoModel();
        $usuario = new usuarioModel();
        $grupoAtendimento = new grupoAtendimentoModel();
        $atividadeAtendimento = new atividadeAtendimentoModel();
        $tipoAtendimento = new tipoAtendimentoModel();
        $relAtividadeAtendAnexo = new relAtividadeAtendAnexoModel();
        $relAtendFunc = new relAtendimentoFuncionarioModel();

        // caso for realmente atender, o sistema altera o status para em atendimento
        $listaAtendimentoV = $atendimento->consultaAtendimento(null, null, null, null, "atendimento.codigo = {$codigoAtendimento}", null, null, null);
        $codigoFuncionario = $_SESSION['dataEntidade'][0]['codigoFuncionario'];

        if ($listaAtendimentoV[0]["codigo_status"] == 22 && ($view == 1 || $codigoFuncionario == $listaAtendimentoV[0]["codigoFuncionario"]))
        {
            $dados['statusViewer'] = 1;

            $statusFuncAtendimento = new statusFuncAtendimentoModel();
            $statusFuncAtendimento->update(null, ["status_atendimento" => 2], 'codigo_funcionario = ' . $codigoFuncionario);

            $atendimento->update(null, ["cod_funcionario" => $codigoFuncionario, "data_previsao_inicio" => null],'codigo = ' . $codigoAtendimento);

            $_SESSION['dataEntidade'][0]['status_atendimento'] = 2;
        }

        // se a permissão de acão 56 estiver habilitada para o usuário logado, automaticamente o atendimento será vinculado a ele.
        if ($this->VerificaAction(56))
        {
            if ($listaAtendimentoV[0]["codigo_status"] != 22 && $listaAtendimentoV[0]["codigo_status"] != 26)
            {
                $atendimento->update(null, ['cod_funcionario' => $codigoFuncionario],'codigo = ' . $codigoAtendimento);
            }
        }

        $listaAtendimento = $atendimento->consultaAtendimento(null, null, null, null, "atendimento.codigo = {$codigoAtendimento}", null, null, null);
        $dados['atendimento'] = $listaAtendimento;

        $entidadeAtend = $pessoa->consultaInfoEmpresa("pessoa.codigo = {$listaAtendimento[0]["cod_pessoa_entidade_atend"]}");

        $dados['perfilEmpresaAtend'] = $pessoa->consultaPerfilEmpresa($entidadeAtend[0]["token_entidade"]);

        $dados['perfilUsuarioAtend'] = [];
        if ($dados['atendimento'][0]["codigoFuncionario"] != null)
        {
            $listaUsuarioAtend = $usuario->consultaUsuarioPerfil(null, null, null, null, "funcionario.codigo = {$dados['atendimento'][0]["codigoFuncionario"]}", null, null, null);
            $dados['perfilUsuarioAtend'] = $listaUsuarioAtend;
        }

        $entidadeSol = $pessoa->consultaInfoEmpresa("pessoa.codigo = {$listaAtendimento[0]["cod_pessoa_entidade_sol"]}");

        $dados['perfilEmpresa'] = $pessoa->consultaPerfilEmpresa($entidadeSol[0]["token_entidade"]);

        $aplicativos = new aplicativoModel();
        $dados['listaAplicativo'] = $aplicativos->consultaAplicativoApp(null, null, null, null, 'ativo=1', null, null, null);

        $listaGrupoAtendimento = $grupoAtendimento->consultaGrupoAtendimento(null, null, null, null, "grupoAtendimento.cod_pessoa_entidade = {$listaAtendimentoV[0]["cod_pessoa_entidade_atend"]} AND grupoAtendimento.status = 1", null, null, null);
        $dados['grupoAtendimento'] = $listaGrupoAtendimento;

        if ($dados['perfilEmpresa'][0]['tipo_entidade'] == 2)
        {
            $clienteAplicativo = new aplicativoModel();
            $dados['aplicativos'] = $clienteAplicativo->consultaClienteAplicativo(null, null, null, null, "clienteAplicativo.codigo_cliente = " . $dados['perfilEmpresa'][0]['codEntidade'], null, null, null);
        }

        $listaAtividadeAtendimento = $atividadeAtendimento->consultaAtividadeAtendimento(null, null, null, null, "atividadeAtendimento.codigo_atendimento = {$codigoAtendimento}", "AND atividadeAtendimento.visibilidade != 3", "atividadeAtendimento.codigo DESC", null);

        $bBFun = new Model();

        foreach ($listaAtividadeAtendimento as $valorAtividade)
        {
            $tipoEntidade = $this->verificaTipoEntidade($valorAtividade['tipoEntidadeFuncionario']);
            $codigoFuncionarioAtividade = $valorAtividade['codigo_funcionario'];
            $codigoEntidade = "codigo_{$tipoEntidade}";

            $entidadeFunc = $bBFun->Read(null, array("{$codigoEntidade}" => ""), "funcionario", null, "codigo = {$codigoFuncionarioAtividade}", null, null, null);

            $entidadeNome = $bBFun->Read(null, array("nome AS nomeEntidade" => ""), $tipoEntidade, null, "codigo = {$entidadeFunc[0][$codigoEntidade]}", null, null, null);

            $listaAtividadeAtendimentoR[] = array_merge($valorAtividade, $entidadeNome[0]);
        }

        $dados['atividadeAtendimento'] = $listaAtividadeAtendimentoR;


        $listaTipoAtendimento = $tipoAtendimento->consultaTipoAtendimento(null, null, null, null, "tipoAtendimento.cod_pessoa_entidade = {$_SESSION["dataEntidade"][0]["codigoPessoaEmpresa"]}", "AND tipoAtendimento.status = 1", null, null);
        $dados['listaTipoAtendimento'] = $listaTipoAtendimento;

        $listaRelAtividadeAtendAnexo = $relAtividadeAtendAnexo->consultaRelAtividadeAtendAnexo(null, null, null, null, null, null, null, null);
        $dados['listaRelAtividadeAtendAnexo'] = $listaRelAtividadeAtendAnexo;

        $listaRelAtendFunc = $relAtendFunc->consultaRelAtendFunc(null, null, null, null, "atendimento.codigo = {$codigoAtendimento}", null, null, null);
        $dados['listaRelAtendFunc'] = $listaRelAtendFunc;

        if ($dados['perfilEmpresa'][0]['tipo_entidade'] == 2)
        {
            $clienteAplicativo = new aplicativoModel();
            $dados['aplicativos'] = $clienteAplicativo->consultaClienteAplicativo(null, null, null, null, "clienteAplicativo.codigo_cliente = " . $dados['perfilEmpresa'][0]['codEntidade'], null, null, null);

            $infoMaquinas = new clienteModel();
            $equipamentoInstalacao = $infoMaquinas->equipamentoInstalacao(null, null, null, null, 'cliente.token = "' . $this->descriptografaParametro($this->GetParam('empresa')) . '"', null, null, null);
            $dados['equipamentoInstalacao'] = $equipamentoInstalacao;
        }

        $listaPessoa = $pessoa->consultaEmpresa("unidade", null);

        $codigoEntidade = $_SESSION['dataEntidade'][0]['codigoEntidade'];

        if ($codigoEntidade == 1)
        {
            $dados['listaPessoa'] = $listaPessoa;
        }
        else
        {
            $dados['listaPessoa'] = array(array(array("codigoPessoa" => 49, "codigoEntidade" => 1, "tipo_entidade" => 1, "token" => "rucac1e092p22933u949l", "entidade" => "Rensoftware - Matriz")));
        }

        if ($dados['atendimento'][0]["codigoFuncionario"] != null)
        {
            $avaliacao = new avaliacaoAtendimentoModel();
            $nota = $avaliacao->consultaNota(null, null, null, null, 'avaliacaoAtendimento.codigoAtendente = ' . $listaAtendimento[0]['codigoFuncionario'] . ' and avaliacaoAtendimento.codigoAtendimento =' . $codigoAtendimento, null, null, null);
        }

        if ($nota < 20)
        {
            $media = 'a';
        }
        elseif ($nota == 20)
        {
            $media = 1;
        }
        elseif ($nota <= 40)
        {
            $media = 2;
        }
        elseif ($nota <= 60)
        {
            $media = 3;
        }
        elseif ($nota <= 80)
        {
            $media = 4;
        }
        elseif ($nota <= 100)
        {
            $media = 5;
        }
        elseif ($nota >= 100)
        {
            $media = 5;
        }
        else
        {
            $media = 'a';
        }

        $dados['nota'] = $media;

        $aplicativo = new aplicativoModel();
        $listaAplicativo = $aplicativo->consultaAplicativoApp(null, null, null, null, null, null, null, null);
        $dados['listaAplicativos'] = $listaAplicativo;

        $this->view('detalheAtendimento', $dados);
    }

    public function gravar()
    {
        $this->VerificaAcao(2);

        $camposObrigatorios = [
            'tipoAtendimento' => 'Tipo de atendimento',
            'departamento' => 'Departamento',
            'funcionario' => 'Funcionário',
            'formaAtendimento' => 'Forma de atendimento'
        ];

        $validacao = retornoProcessoHelper::validaCampoVazio($camposObrigatorios);

        if ($validacao == true)
        {
            $pessoa = new pessoaModel();
            $db = new atendimentoModel();
            $relMetaPE = new relMetaInfoPessoaEntidadeModel();
            $dbEvent = new atividadeAtendimentoModel();
            $relAtendFunc = new relAtendimentoFuncionarioModel();
            $relFuncDep = new relFuncionarioDepartamentoModel();
            $funcionario = new funcionarioModel();
            $usuario = new usuarioModel();

            $listaPessoa = $pessoa->consultaInfoEmpresa("pessoa.codigo_entidade = " . $_SESSION['dataEntidade'][0]['codigoEntidade'] . " and pessoa.tipo_entidade = " . $_SESSION['dataEntidade'][0]['tipo_entidade']);
            $listaProtocolo = $db->consultaAtendimentoAll(null, array('MAX(codigo)' => ''), null, null, null, null, null, null);

            if (!$listaProtocolo[0]['MAX(codigo)'])
            {
                $protocolo = 1;
            }
            else
            {
                $protocolo = $listaProtocolo[0]['MAX(codigo)'] + 1;
            }

            $arrDadosFuncionario = [
                "data_cad" => $this->DataHora(),
                "protocolo" => $protocolo,
                "data_inicio" => $this->DataHora(),
                "hora_inicio" => $this->horaAtual(),
                "data_previsao_inicio" => empty($_POST['data_previsao_inicio']) ? $this->DataHora() : $this->converteData->ConvDate($_POST['data_previsao_inicio'])  . " " . date("H:i:s"),
                "cod_departamento" => $this->descriptografaParametro($_POST['departamento']),
                "cod_funcionario" => $this->descriptografaParametro($_POST['funcionario']),
                "codigo_funcionario_abertura" => $_SESSION['dataEntidade'][0]["codigoFuncionario"],
                "cod_tipo_atendimento" => $this->descriptografaParametro($_POST['tipoAtendimento']),
                "cod_pessoa_entidade_atend" => $listaPessoa[0]["codigo"],
                "cod_pessoa_entidade_sol" => $this->getParam("id"),
                "cod_canal_atendimento" => $_POST['formaAtendimento'],
                "prioridade" => $_POST['prioridade'],
                "codigo_status" => 22,
                "token_atendimento" => $this->converteData->GeraToken(21),
                "status" => 1,
                "observacao" => $_POST['obsercacao'],
                "nome_pessoa_sol" => strtoupper($_POST["pessoaSolicitante"]),
                "fone_pessoa_sol" => $this->converteData->soNumero($_POST["telefoneSolicitante"])
            ];

            $db->insert(null, $arrDadosFuncionario);

            $atendimentoMax = $this->codigoMax("atendimento");

            if ($_POST["telefoneSolicitante"] != '' && empty($_POST["solicitante_registrado"]))
            {
                $verificarTelefone = $relMetaPE->consultaRelMetaInfoPessoaEntidadeAll(null, null, null, null, "relMetaInfoPessoaEntidade.codigoMetaInfo = 1 AND relMetaInfoPessoaEntidade.codigoPessoa = " . $this->getParam("id") . " AND relMetaInfoPessoaEntidade.valorMetaInfo = " . $this->converteData->soNumero($_POST["telefoneSolicitante"]), null, null, null);

                if (empty($verificarTelefone))
                {
                    $relMetaPE->insert(
                        null,
                        array(
                            "dataCad" => $this->DataHora(),
                            "dataAlt" => "",
                            "codigoMetaInfo" => 1,
                            "codigoPessoa" => $this->getParam("id"),
                            "valorMetaInfo" => $this->converteData->soNumero($_POST["telefoneSolicitante"]),
                            "status" => 1
                        )
                    );
                }
            }

            $codigoFuncionarioAten = $this->descriptografaParametro($_POST['funcionario']);

            if ($codigoFuncionarioAten == $_SESSION['dataEntidade'][0]["codigoFuncionario"])
            {
                $arrayPartcipantes = array($codigoFuncionarioAten);
            }
            else
            {
                $arrayPartcipantes = array($codigoFuncionarioAten, $_SESSION['dataEntidade'][0]["codigoFuncionario"]);
            }

            foreach ($arrayPartcipantes as $valueFuncParticipante)
            {
                $relAtendFunc->insert(
                    null,
                    array(
                        "data_cad" => $this->DataHora(),
                        "codigo_atendimento" => $atendimentoMax,
                        "codigo_funcionario" => $valueFuncParticipante,
                        "status" => 1
                    )
                );
            }

            $listaFuncionarioDep = $relFuncDep->consultaRelFuncDeptAll(null, null, null, null, "relFuncDept.codigo_funcionario = {$_SESSION['dataEntidade'][0]["codigoFuncionario"]}", null, null, null);

            if (count($listaFuncionarioDep[0]) > 0)
            {
                $codigoDepartamentoFCad = $listaFuncionarioDep[0]["codigo_departamento"];
            }
            else
            {
                $codigoDepartamentoFCad = 0;
            }

            $dbEvent->insert(
                null,
                array(
                    "data_cad" => $this->DataHora(),
                    "codigo_pessoa_empresa" => $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"],
                    "codigo_atendimento" => $atendimentoMax,
                    "codigo_funcionario" => $_SESSION['dataEntidade'][0]["codigoFuncionario"],
                    "codigo_departamento" => $codigoDepartamentoFCad,
                    "titulo" => "Novo atendimento cadastrado",
                    "descricao" => "Novo atendimento cadastrado",
                    "codigo_status" => 22,
                    "data_prevista" => $this->DataHora(),
                    "hora_prevista" => $this->horaAtual(),
                    "tipo_evento" => 1,
                    "visibilidade" => 1,
                    "token" => $this->converteData->GeraToken(21),
                    "status" => 1
                )
            );

            $listaFuncionario = $funcionario->consultaUnicoFuncionario(null, array('nome' => ''), null, null, "funcionario.codigo = {$codigoFuncionarioAten}", null, null, null);
            $pessoaSol = $pessoa->consultaPerfilEmpresa($this->getParam("token"));
            $msg = model::configuracao()['msgNovoAtendimento'];
            $msgR = array(
                'RprotocoloR' => $this->converteData->formataNumeroPedido($protocolo, 8),
                'RatendenteR' => isset($listaFuncionario[0]["nome"]) ? $listaFuncionario[0]["nome"] : 'Não selecionado',
                'RpessoaSolicitanteR' => isset($pessoaSol[0]["nome"]) ? $pessoaSol[0]["nome"] : 'Não selecionado',
            );

            $msgG = str_replace(array_keys($msgR), array_values($msgR), $msg);
            $listaUsuario = $usuario->consultaUsuarioAll(
                null,
                array(
                    'usuario.codigo' => '',
                    'usuario.token' => ''
                ),
                null,
                null,
                "usuario.codigo_funcionario = {$codigoFuncionarioAten}",
                null,
                null,
                null
            );

            if ($listaUsuario[0]["codigo"] == $this->auth->userData('codigo'))
            {
                $codigoUsuarioN = null;
            }
            else
            {
                $codigoUsuarioN = array($listaUsuario[0]["codigo"]);
            }

            $notificacao = new notificacaoHelper();
            $notificacao->enviar(
                16,
                $msgG['titulo'],
                $msgG['assunto'],
                $msgG['msgEmail'],
                $msgG['msgSms'],
                null,
                null,
                $codigoUsuarioN,
                json_encode(array("texto" => $msgG['msgPopUp'], "funcao" => array("fNome" => "dataSet"), "parametros" => array("datatableAtendimento", "/atendimento/dataQueryAtendimento/" . date('Y') . "/53", null), "url" => null, "ano" => date('Y')))
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO ATENDIMENTO: ' . $protocolo);
            $result = array(
                "tipo" => 1,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Cadastro efetuada com sucesso!",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => true,
                "tempoDuracao" => 5000,
                "redirecionamento" => null,
                "btnClose" => null,
                "irPara" => "/atendimento/index/" . date('Y') . "/53"
            );

            $this->setAlertMsg($result);
            echo(json_encode($result));
        }
    }

    public function novaAtividadeAnexoTemp()
    {
        require(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');
        $aws = new apiAws();
        $bucket = model::configuracao();

        foreach ($_FILES as $keyFile => $valorFile)
        {
            $ext = end(explode(".", $valorFile["name"]));
            $arquivo = $this->converteData->GeraToken(10) . "." . $ext;

            $arrayFile[] =
                array(
                    "arquivo" => $arquivo,
                    "name" => $valorFile["name"],
                    "type" => $valorFile["type"],
                    "tmp_name" => $valorFile["tmp_name"],
                    "error" => $valorFile["error"],
                    "size" => $valorFile["size"],
                    "token" => $this->converteData->GeraToken(21)
                );

            $aws->upload($valorFile["tmp_name"], $arquivo, $bucket['bucketAction']['bucketIcone'] . '/' . $bucket['bucketAction']['anexoAtendimento'], 'publico');
        }
        if (!isset($_SESSION["fileTemp"]))
        {
            $_SESSION["fileTemp"] = array();
        }

        $_SESSION["fileTemp"] = $arrayFile;
    }

    public function gavarCategoriaSolicitacao()
    {
        if (strlen($_POST["novaCategoriaSolicitacao"]) < 4)
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "É necessário informar no minímo 4 caracteres!",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true
            );

            echo(json_encode($result));
            exit;
        }

        if ($_POST["novaCategoriaSolicitacao"] == "")
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "A categoria está vazia",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true
            );

            echo(json_encode($result));
            exit;
        }
        else
        {
            $tipoAtendimento = new tipoAtendimentoModel();
            $tipoAtendimento->insert(null, array(
                "data_cad" => $this->DataHora(),
                "nome" => strip_tags($_POST["novaCategoriaSolicitacao"]),
                "status" => 1,
                "cod_pessoa_entidade" => $_SESSION["dataEntidade"][0]["codigoPessoaEmpresa"],
                "status" => 1
            ));

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData("email"), $tipoAcao = "CADASTRO", $acao = "CADASTROU NOVO TIPO DE ATENDIMENTO: {$_POST["novaCategoriaSolicitacao"]}");

            $result = array(
                "tipo" => 1,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Cadastro efetuada com sucesso!",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => false,
                "btnClose" => false
            );

            echo(json_encode($result));
        }
    }

    public function gravarNovaAtividade()
    {
        $this->VerificaAcao(2);

        if ($_POST["tipoAtividade"] == "")
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Selecione a Categoria da Solicitação",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true
            );

            echo(json_encode($result));
            exit;
        }

        if ($_POST["tipoAtividade"] == -1 && $_POST["novoTituloAtendimento"] == "")
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Selecione o título",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true
            );

            echo(json_encode($result));
            exit;
        }
        if ($_POST["descricao"] == "")
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "A descricao está vazia",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true
            );

            echo(json_encode($result));
            exit;
        }
        else
        {
            $id = $this->descriptografaParametro($this->getParam("id"));
            $codigoAtendimento = $this->converteData->soNumero($id);

            $atendimento = new atendimentoModel();
            $atividadeAtendimento = new atividadeAtendimentoModel();
            $tipoAtendimento = new tipoAtendimentoModel();
            $tipoAtividade = new tipoAtividadeModel();
            $anexoAtendimento = new anexoAtendimentoModel();
            $relAtividadeAtendAnexo = new relAtividadeAtendAnexoModel();
            $relFuncDep = new relFuncionarioDepartamentoModel();


            if ($_POST["vincularGrupo"] == -1)
            {
                $vincularGrupo = 0;
            }
            else
            {
                $vincularGrupo = $_POST["vincularGrupo"];
            }

            $atendimento->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_grupo" => $vincularGrupo
                ),
                "codigo = {$codigoAtendimento}"
            );


            $listaAtendimento = $atendimento->consultaAtendimento(null, null, null, null, "atendimento.codigo = {$codigoAtendimento}", null, null, null);
            $listaTipoAtendimento = $tipoAtendimento->consultaTipoAtendimento(null, null, null, null, "tipoAtendimento.codigo = {$_POST["tipoAtividade"]}", "AND tipoAtendimento.status = 1", null, null);

            if ($listaAtendimento[0]["codigo_status"] == 22 || $listaAtendimento[0]["codigo_status"] == 25)
            {
                $atendimento->update(
                    null,
                    array(
                        "data_alt" => $this->DataHora(),
                        "codigo_status" => 24
                    ),
                    "codigo = {$codigoAtendimento}"
                );

                $codigoStatus = 24;
            }
            else
            {
                $codigoStatus = $listaAtendimento[0]["codigo_status"];
            }


            if ($_POST["novoTituloAtendimento"] != "")
            {
                $tipoAtividadeTitulo = $_POST["novoTituloAtendimento"];
            }
            else
            {
                $tipoAtividadeTitulo = $listaTipoAtendimento[0]["nome"];
            }


            if ($_POST["novoTituloAtendimento"])
            {
                if ($_POST["novoTituloAtendimento"] != "")
                {
                    $tipoAtividade->insert(null, array(
                        "data_cad" => $this->DataHora(),
                        "descricao" => strip_tags($_POST["novoTituloAtendimento"]),
                        "status" => 1,
                        "cod_pessoa_entidade" => $_SESSION["dataEntidade"][0]["codigoPessoaEmpresa"],
                        "tipo_status" => 3
                    ));

                    $logs = new logsAplicacaoHelper();
                    $logs->gravarLogs($usuario = $this->auth->userData("email"), $tipoAcao = "CADASTRO", $acao = "CADASTROU NOVO TIPO DE ATIVIDADE: {$_POST["novoTituloAtendimento"]}");
                }
            }

            $listaFuncionarioDep = $relFuncDep->consultaRelFuncDeptAll(null, null, null, null, "relFuncDept.codigo_funcionario = {$_SESSION['dataEntidade'][0]["codigoFuncionario"]}", null, null, null);

            if (count($listaFuncionarioDep[0]) > 0)
            {
                $codigoDepartamentoFCad = $listaFuncionarioDep[0]["codigo_departamento"];
            }
            else
            {
                $codigoDepartamentoFCad = 0;
            }

            $atividadeAtendimento->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_pessoa_empresa" => $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"],
                "codigo_atendimento" => $codigoAtendimento,
                "codigo_funcionario" => $_SESSION['dataEntidade'][0]["codigoFuncionario"],
                "codigo_departamento" => $codigoDepartamentoFCad,
                "titulo" => "Nova Atividade: {$tipoAtividadeTitulo}",
                "descricao" => strip_tags($_POST["descricao"]),
                "codigo_status" => $codigoStatus,
                "data_prevista" => $this->converteData->ConvDate($_POST["data"]),
                "hora_prevista" => $_POST["hora"],
                "tipo_evento" => 1,
                "visibilidade" => $_POST["visivel"],
                "token" => $this->converteData->GeraToken(21),
                "status" => 1
            ));

            if ($this->converteData->soNumero($_POST["data"]) > $this->converteData->soNumero($this->converteData->ConvDate($this->DataHora())))
            {
                if ($_POST["hora"] == "")
                {
                    $hora = $this->horaAtual();
                    $dataA = $this->converteData->ConvDate($_POST["data"]) . " " . $hora;
                }
                else
                {
                    $hora = $_POST["hora"] . ":" . date('i');
                    $dataA = $this->converteData->ConvDate($_POST["data"]) . " " . $hora;
                }

                $agendamento = new agendaCompromissoModel();
                $agendamento->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "codigo_usuario" => $this->auth->userData('codigo'),
                    "codigo_entidade" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                    "tipo_entidade" => $_SESSION['dataEntidade'][0]['tipo_entidade'],
                    "titulo" => "{$tipoAtividadeTitulo}",
                    "descricao" => strip_tags($_POST['descricao']),
                    "data_prevista" => $dataA,
                    "hora_prevista" => $hora,
                    "status" => 1
                ));

                $logs = new logsAplicacaoHelper();
                $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = "CADASTRO", $acao = "CADASTROU NOVO AGENDAMENTO: {$tipoAtividadeTitulo}");
            }

            if (isset($_SESSION["fileTemp"]))
            {
                foreach ($_SESSION["fileTemp"] as $keyF => $valorF)
                {
                    $anexoAtendimento->insert(
                        null,
                        array(
                            "data_cad" => $this->DataHora(),
                            "token" => $valorF["token"],
                            "nome" => $valorF["name"],
                            "arquivo" => $valorF["arquivo"],
                            "tamanho" => $valorF["size"],
                            "tipo_anexo" => 1,
                            "status" => 1
                        )
                    );

                    $codigoAtividadeAtend = $atividadeAtendimento->consultaAtividadeAtendimentoAll(null, array('MAX(codigo)' => ''), null, null, null, null, null, null);
                    $codigoAnexoAtendimento = $anexoAtendimento->consultaAnexoAtendimento(null, array('MAX(codigo)' => ''), null, null, null, null, null, null);

                    $relAtividadeAtendAnexo->insert(
                        null,
                        array(
                            "data_cad" => $this->DataHora(),
                            "codigo_atividade_atendimento" => $codigoAtividadeAtend[0]["MAX(codigo)"],
                            "codigo_anexo_atendimento" => $codigoAnexoAtendimento[0]["MAX(codigo)"],
                            "status" => 1
                        )
                    );
                }

                unset($_SESSION["fileTemp"]);
            }


            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData("email"), $tipoAcao = "CADASTRO", $acao = "CADASTROU NOVA ATIVIDADE NO ATENDIMENTO: {$codigoAtendimento}");

            $result = array(
                "tipo" => 1,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Cadastro efetuada com sucesso!",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => true,
                "tempoDuracao" => 5000,
                "redirecionamento" => null,
                "btnClose" => null,
                "irPara" => "/atendimento/detalheAtendimento/" . date('Y') . "/53/id/" . $this->GetParam('id') . "/empresa/" . $this->GetParam('empresa') . ""
            );

            $this->setAlertMsg($result);

            echo(json_encode($result));
        }
    }

    public function encaminharAtendimento()
    {
        if ($_POST["entidadeDestinoE"] == -1)
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Selecione a empresa de destino!",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true
            );

            echo(json_encode($result));
            exit;
        }

        if ($_POST["tipoAtendimentoE"] == -1)
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Selecione um tipo de atendimento!",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true
            );

            echo(json_encode($result));
            exit;
        }

        if ($_POST["departamentoE"] < 1)
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Selecione um departamento!",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true
            );

            echo(json_encode($result));
            exit;
        }

        $codigoAtendimento = $this->converteData->soNumero($this->descriptografaParametro($this->GetParam("id")));

        $atendimento = new atendimentoModel();
        $atividadeAtendimento = new atividadeAtendimentoModel();
        $relAtendFunc = new relAtendimentoFuncionarioModel();
        $relFuncDep = new relFuncionarioDepartamentoModel();
        $funcionario = new funcionarioModel();
        $pessoa = new pessoaModel();
        $usuario = new usuarioModel();

        $codigoFDestino = ($_POST['funcionarioE'] == "-1") ? $_POST['funcionarioE'] : $this->converteData->soNumero($_POST['funcionarioE']);
        $listaAtendimento = $atendimento->consultaAtendimento(null, null, null, null, "atendimento.codigo = {$codigoAtendimento}", null, null, null);

        if ($listaAtendimento[0]["codigoFuncionario"] != $codigoFDestino)
        {
            $atendimento->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "cod_departamento" => $this->converteData->soNumero($_POST["departamentoE"]),
                    "cod_funcionario" => $codigoFDestino,
                    "cod_tipo_atendimento" => $this->converteData->soNumero($_POST["tipoAtendimentoE"]),
                    "cod_pessoa_entidade_atend" => $this->converteData->soNumero($_POST["entidadeDestinoE"]),
                    "codigo_status" => 25,
                    "observacao" => $_POST["descricaoE"]
                ),
                "codigo = {$codigoAtendimento}"
            );

            if ($listaAtendimento[0]['codigoFuncionario'] == $_SESSION['dataEntidade'][0]['codigoFuncionario'])
            {
                $listaAtendimentoFunc = $atendimento->consultaAtendimentoAll(null, array("codigo" => ""), null, null, "atendimento.cod_funcionario = {$_SESSION['dataEntidade'][0]['codigoFuncionario']}", "AND codigo_status = 24", null, null);

                if (!$listaAtendimentoFunc)
                {
                    $statusFuncAtendimento = new statusFuncAtendimentoModel();
                    $codigoFuncionario = $_SESSION['dataEntidade'][0]['codigoFuncionario'];
                    $statusFuncAtendimento->update(null, array('status_atendimento' => 1), 'codigo_funcionario = ' . $codigoFuncionario);

                    $_SESSION['dataEntidade'][0]['status_atendimento'] = 1;
                }
            }

            $relAtendFunc->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_atendimento" => $codigoAtendimento,
                "codigo_funcionario" => $this->converteData->soNumero($_POST["funcionarioE"]),
                "status" => 1
            ));

            if ($codigoFDestino > 0)
            {
                $listaFuncionarioDep = $relFuncDep->consultaRelFuncDeptAll(null, null, null, null, "relFuncDept.codigo_funcionario = {$_SESSION['dataEntidade'][0]["codigoFuncionario"]}", null, null, null);
                $listaFuncionario = $funcionario->consultaFuncionario(null, null, null, null, "funcionario.codigo = {$codigoFDestino}", null, null, null);

                if (count($listaFuncionarioDep[0]) > 0)
                {
                    $codigoDepartamentoFCad = $listaFuncionarioDep[0]["codigo_departamento"];
                }
                else
                {
                    $codigoDepartamentoFCad = 0;
                }

                $descricaoE = strip_tags($_POST['descricaoE']);
                $atividadeAtendimento->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "codigo_pessoa_empresa" => $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"],
                    "codigo_atendimento" => $codigoAtendimento,
                    "codigo_funcionario" => $_SESSION['dataEntidade'][0]["codigoFuncionario"],
                    "codigo_departamento" => $codigoDepartamentoFCad,
                    "titulo" => "Atendimento Encaminhado",
                    "descricao" => "Atendimento encaminhado para: <strong>{$listaFuncionario[0]["nome"]}</strong> <br> Descrição: {$descricaoE}",
                    "codigo_status" => 25,
                    "data_prevista" => $this->converteData->ConvDate($_POST["data"]),
                    "hora_prevista" => $_POST["hora"],
                    "tipo_evento" => 1,
                    "visibilidade" => 1,
                    "token" => $this->converteData->GeraToken(21),
                    "status" => 1
                ));
            }

            $listaFuncionario = $funcionario->consultaUnicoFuncionario(null, array('nome' => ''), null, null, "funcionario.codigo = {$_SESSION['dataEntidade'][0]['codigoFuncionario']}", null, null, null);
            $pessoaSol = $pessoa->consultaPerfilEmpresa($this->descriptografaParametro($this->GetParam("tokenPessoaSol")));

            $msg = model::configuracao()['msgEncaminharAtendimento'];
            $msgR = array(
                'RprotocoloR' => $this->converteData->formataNumeroPedido($listaAtendimento[0]["protocolo"], 8),
                'RatendenteR' => $listaFuncionario[0]["nome"],
                'RpessoaSolicitanteR' => $pessoaSol[0]["nome"]
            );

            $msgG = str_replace(array_keys($msgR), array_values($msgR), $msg);
            $listaUsuario = $usuario->consultaUsuarioAll(null, array('usuario.codigo' => '', 'usuario.token' => ''), null, null, "usuario.codigo_funcionario = {$this->converteData->soNumero($_POST["funcionarioE"])}", null, null, null);

            if ($listaUsuario[0]["codigo"] == $this->auth->userData('codigo'))
            {
                $codigoUsuarioN = null;
            }
            else
            {
                $codigoUsuarioN = array($listaUsuario[0]["codigo"]);
            }

            $notificacao = new notificacaoHelper();
            $notificacao->enviar(
                16,
                $msgG['titulo'],
                $msgG['assunto'],
                $msgG['msgEmail'],
                $msgG['msgSms'],
                null,
                null,
                $codigoUsuarioN,
                json_encode(array("texto" => $msgG['msgPopUp'], "funcao" => array("fNome" => "dataSet"), "parametros" => array("datatableAtendimento", "/atendimento/dataQueryAtendimento/" . date('Y') . "/53", null), "url" => null, "ano" => date('Y')))
            );

            $result = array(
                "tipo" => 2,
                "modal" => false,
                "titulo" => "Alerta",
                "descricao" => "Atendimento encaminhado com sucesso",
                "desktop" => false,
                "tipoMsg" => "success",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => false
            );

            echo(json_encode($result));
        }
        else
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "O funcionário selecionado já é o responsável pelo atendimento",
                "desktop" => false,
                "tipoMsg" => false,
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true
            );

            echo(json_encode($result));
            exit;
        }
    }

    public function vincularGrupoAtendimento()
    {
        $id = $this->descriptografaParametro($this->getParam("id"));

        $codigoAtendimento = $this->converteData->soNumero($id);

        $atendimento = new atendimentoModel();
        $atividadeAtendimento = new atividadeAtendimentoModel();
        $relFuncDep = new relFuncionarioDepartamentoModel();

        $listaAtendimento = $atendimento->consultaAtendimento(null, null, null, null, "atendimento.codigo = {$codigoAtendimento}", null, null, null);
        $listaFuncionarioDep = $relFuncDep->consultaRelFuncDeptAll(null, null, null, null, "relFuncDept.codigo_funcionario = {$_SESSION['dataEntidade'][0]["codigoFuncionario"]}", null, null, null);

        if (count($listaFuncionarioDep[0]) > 0)
        {
            $codigoDepartamentoFCad = $listaFuncionarioDep[0]["codigo_departamento"];
        }
        else
        {
            $codigoDepartamentoFCad = 0;
        }

        $aplicativo = new aplicativoModel();
        $listaAplicativo = $aplicativo->consultaAplicativoApp(null, null, null, null, "codigo = {$_POST["codigoGrupo"]}", null, null, null);

        $atendimento->update(
            null,
            [
                "data_alt" => $this->DataHora(),
                "codigo_grupo" => $_POST["codigoGrupo"]
            ],
            "codigo = {$codigoAtendimento}"
        );

        $atividadeAtendimento = new atividadeAtendimentoModel();
        $atividadeAtendimento->insert(null, array(
            "data_cad" => $this->DataHora(),
            "codigo_pessoa_empresa" => $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"],
            "codigo_atendimento" => $codigoAtendimento,
            "codigo_funcionario" => $_SESSION['dataEntidade'][0]["codigoFuncionario"],
            "codigo_departamento" => $codigoDepartamentoFCad,
            "titulo" => "Vinculo de Atendimento ao Grupo",
            "descricao" => "Vinculou Atendimento: {$this->converteData->formataNumeroPedido($codigoAtendimento, 8)} ao aplicativo: {$listaAplicativo[0]["nome"]}",
            "codigo_status" => $listaAtendimento[0]["codigo_status"],
            "data_prevista" => "",
            "hora_prevista" => "",
            "tipo_evento" => 1,
            "visibilidade" => 1,
            "token" => $this->converteData->GeraToken(21),
            "status" => 1
        ));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData("email"), $tipoAcao = "ALTERAÇÃO", $acao = "VINCULOU O APLICATIVO CÓDIGO: {$_POST["codigoGrupo"]} NO ATENDIMENTO CODIGO: {$codigoAtendimento}");

        $result = array(
            "tipo" => 2,
            "modal" => false,
            "titulo" => "Alerta",
            "descricao" => "Alteração efetuada com sucesso",
            "desktop" => false,
            "tipoMsg" => "success",
            "icone" => false,
            "ocultarAuto" => true,
            "tempoDuracao" => 3000,
            "redirecionamento" => null,
            "btnClose" => false
        );

        echo(json_encode($result));
    }

    public function vincularParticipanteAtendimento()
    {
        if (count($_POST["participante"]) == 0)
        {
            $result = array(
                "tipo" => 1,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Nenhuma alteração foi realizada",
                "desktop" => false,
                "tipoMsg" => false,
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => false,
                "btnClose" => false
            );

            echo(json_encode($result));
            exit;
        }
        else
        {
            $id = $this->descriptografaParametro($this->getParam("id"));

            $codigoAtendimento = $this->converteData->soNumero($id);

            $relAtendFunc = new relAtendimentoFuncionarioModel();
            $funcionario = new funcionarioModel();
            $atendimento = new atendimentoModel();
            $atividadeAtendimento = new atividadeAtendimentoModel();
            $usuarioI = new usuarioModel();
            $relFuncDep = new relFuncionarioDepartamentoModel();

            $listaAtendimento = $atendimento->consultaAtendimento(null, null, null, null, "atendimento.codigo = {$codigoAtendimento}", null, null, null);

            if ($listaAtendimento[0]["codigo_status"] == 26)
            {
                $result = array(
                    "tipo" => 1,
                    "modal" => true,
                    "titulo" => "Alerta",
                    "descricao" => "Atendimento já está finalizado!",
                    "desktop" => false,
                    "tipoMsg" => 'error',
                    "icone" => false,
                    "ocultarAuto" => true,
                    "tempoDuracao" => 3000,
                    "redirecionamento" => false,
                    "btnClose" => false
                );

                echo(json_encode($result));
                exit;
            }


            $relAtendFunc->delete("codigo_atendimento = {$codigoAtendimento} AND codigo_funcionario != {$this->getParam('codAtend')}");

            foreach ($_POST["participante"] as $valorP)
            {
                if ($valorP != $this->getParam("codAtend"))
                {
                    $participante = $funcionario->consultaUnicoFuncionario(
                        null,
                        array("funcionario.nome" => ""),
                        null,
                        null,
                        "funcionario.codigo = {$valorP}",
                        null,
                        null,
                        null
                    );


                    $listaParticipante[] = $participante[0]["nome"];

                    $relAtendFunc->insert(null, array(
                        "data_cad" => $this->DataHora(),
                        "codigo_atendimento" => $codigoAtendimento,
                        "codigo_funcionario" => $this->converteData->soNumero($valorP),
                        "status" => 1
                    ));
                }

                $logs = new logsAplicacaoHelper();
                $logs->gravarLogs($usuario = $this->auth->userData("email"), $tipoAcao = "CADASTRO", $acao = "VINCULOU O FUNCIONÁRIO CÓDIGO {$valorP} NO ATENDIMENTO CODIGO: {$codigoAtendimento}");
            }

            $participanteR = implode(", ", $listaParticipante);

            $codigoFuncionarioI = implode(", ", $_POST["participante"]);

            $listaUsuario = $usuarioI->consultaUsuarioAll(null, array('codigo' => '', 'usuario.token' => ''), null, null, "usuario.codigo_funcionario IN (" . $codigoFuncionarioI . ")", null, null, null);

            foreach ($listaUsuario as $valorU)
            {
                if ($valorU["codigo"] != $this->auth->userData('codigo'))
                {
                    $funcionaN[] = $valorU["codigo"];
                }
            }

            /*
            $notificacao = new notificacaoHelper();
            $notificacao->enviar(
              17,
              null,
              null,
              null,
              null,
              null,
              null,
              $funcionaN,
              json_encode(array("texto" => "Você foi vinculado ao atendimento protocolo: {$this->converteData->formataNumeroPedido($codigoAtendimento, 8)}", "funcao" => array("fNome" => "dataSet"), "parametros" => array("datatableAtendimento", "/atendimento/dataQueryAtendimento/".date('Y')."/53", null), "url" => "/atendimento/index/".date('Y')."/53"))
            );
            */

            $listaFuncionarioDep = $relFuncDep->consultaRelFuncDeptAll(null, null, null, null, "relFuncDept.codigo_funcionario = {$_SESSION['dataEntidade'][0]["codigoFuncionario"]}", null, null, null);

            if (count($listaFuncionarioDep[0]) > 0)
            {
                $codigoDepartamentoFCad = $listaFuncionarioDep[0]["codigo_departamento"];
            }
            else
            {
                $codigoDepartamentoFCad = 0;
            }

            $atividadeAtendimento->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_pessoa_empresa" => $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"],
                "codigo_atendimento" => $codigoAtendimento,
                "codigo_funcionario" => $_SESSION['dataEntidade'][0]["codigoFuncionario"],
                "codigo_departamento" => $codigoDepartamentoFCad,
                "titulo" => "Vinculo de participante",
                "descricao" => "Usuário: {$_SESSION['dataEntidade'][0]['nome']}, vinculou participante(s); <br> <strong>{$participanteR}</strong> <br> ao Atendimento <strong>{$this->converteData->formataNumeroPedido($codigoAtendimento, 8)}</strong>",
                "codigo_status" => $listaAtendimento[0]["codigo_status"],
                "data_prevista" => $this->DataHora(),
                "hora_prevista" => "",
                "tipo_evento" => 1,
                "visibilidade" => 1,
                "token" => $this->converteData->GeraToken(21),
                "status" => 1
            ));


            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Cadastro efetuada com sucesso",
                "desktop" => false,
                "tipoMsg" => "success",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => false,
                "btnClose" => false
            );

            echo(json_encode($result));
        }
    }

    public function finalizarAtendimento()
    {
        $atividadeAtendimento = new atividadeAtendimentoModel();
        $anexoAtendimento = new anexoAtendimentoModel();
        $relAtividadeAtendAnexo = new relAtividadeAtendAnexoModel();

        $id = $this->descriptografaParametro($this->GetParam("id"));
        $codigoAtendimento = $this->converteData->soNumero($id);

        $atendimento = new atendimentoModel();
        $atividadeAtendimento = new atividadeAtendimentoModel();
        $relFuncDep = new relFuncionarioDepartamentoModel();

        if (!empty($_POST["codigoGrupo"]) && $_POST["codigoGrupo"] > 0)
        {
            $atendimento->update(null, ["codigo_grupo" => $_POST["codigoGrupo"]], "codigo = {$codigoAtendimento}");
        }

        if (!empty($_POST["codigoParticipantes"]))
        {
            $atendimento->atualizarParticipanteAtendimento($codigoAtendimento, $_POST["codigoParticipantes"]);
        }

        $listaAtendimento = $atendimento->consultaAtendimento(null, null, null, null, "atendimento.codigo = {$codigoAtendimento}", null, null, null);

        if ($_SESSION['dataEntidade'][0]["codigoFuncionario"] == $listaAtendimento[0]["codigoFuncionario"] || $this->VerificaAction(25) == true)
        {
            if ($listaAtendimento[0]["codigo_status"] == 26)
            {
                $result = array(
                    "tipo" => 1,
                    "modal" => true,
                    "titulo" => "Alerta",
                    "descricao" => "Atendimento já está finalizado!",
                    "desktop" => false,
                    "tipoMsg" => false,
                    "icone" => false,
                    "ocultarAuto" => true,
                    "tempoDuracao" => 3000,
                    "redirecionamento" => null,
                    "btnClose" => false
                );

                echo(json_encode($result));
                exit;
            }

            if ($listaAtendimento[0]["codigo_grupo"] <= 0)
            {
                $result = array(
                    "tipo" => 2,
                    "modal" => true,
                    "titulo" => "Alerta",
                    "descricao" => "Atendimento não está vinculado a nenhum grupo!",
                    "desktop" => false,
                    "tipoMsg" => "error",
                    "icone" => false,
                    "ocultarAuto" => true,
                    "tempoDuracao" => 3000,
                    "redirecionamento" => null,
                    "btnClose" => false
                );

                echo(json_encode($result));
                exit;
            }
            if ($_POST["descricao"] == "")
            {
                $result = array(
                    "tipo" => 2,
                    "modal" => true,
                    "titulo" => "Alerta",
                    "descricao" => "A descrição está vazia!",
                    "desktop" => false,
                    "tipoMsg" => "error",
                    "icone" => false,
                    "ocultarAuto" => true,
                    "tempoDuracao" => 3000,
                    "redirecionamento" => null,
                    "btnClose" => false
                );

                echo(json_encode($result));
                exit;
            }
            else
            {
                $atendimento->update(
                    null,
                    array(
                        "data_alt" => $this->DataHora(),
                        "data_fim" => $this->DataHora(),
                        "hora_fim" => $this->horaAtual(),
                        "codigo_status" => 26,
                        "statusSolucao" => 1
                    ),
                    "codigo = {$codigoAtendimento}"
                );

                if ($listaAtendimento[0]['codigoFuncionario'] == $_SESSION['dataEntidade'][0]['codigoFuncionario'])
                {
                    $listaAtendimentoFunc = $atendimento->consultaAtendimentoAll(null, array("codigo" => ""), null, null, "atendimento.cod_funcionario = {$_SESSION['dataEntidade'][0]['codigoFuncionario']}", "AND codigo_status = 24", null, null);

                    if (!$listaAtendimentoFunc)
                    {
                        $statusFuncAtendimento = new statusFuncAtendimentoModel();
                        $codigoFuncionario = $_SESSION['dataEntidade'][0]['codigoFuncionario'];
                        $statusFuncAtendimento->update(null, array('status_atendimento' => 1), 'codigo_funcionario = ' . $codigoFuncionario);

                        $_SESSION['dataEntidade'][0]['status_atendimento'] = 1;
                    }
                }

                $listaFuncionarioDep = $relFuncDep->consultaRelFuncDeptAll(null, null, null, null, "relFuncDept.codigo_funcionario = {$_SESSION['dataEntidade'][0]["codigoFuncionario"]}", null, null, null);

                if (count($listaFuncionarioDep[0]) > 0)
                {
                    $codigoDepartamentoFCad = $listaFuncionarioDep[0]["codigo_departamento"];
                }
                else
                {
                    $codigoDepartamentoFCad = 0;
                }

                $atividadeAtendimento->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "codigo_pessoa_empresa" => $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"],
                    "codigo_atendimento" => $codigoAtendimento,
                    "codigo_funcionario" => $_SESSION['dataEntidade'][0]["codigoFuncionario"],
                    "codigo_departamento" => $codigoDepartamentoFCad,
                    "titulo" => "Finalizou Atendimento de Protocolo: {$this->converteData->formataNumeroPedido($codigoAtendimento, 8)}",
                    "descricao" => "{$_POST["descricao"]}",
                    "codigo_status" => 26,
                    "data_prevista" => "",
                    "hora_prevista" => "",
                    "tipo_evento" => 1,
                    "visibilidade" => 1,
                    "token" => $this->converteData->GeraToken(21),
                    "status" => 1
                ));

                if (isset($_SESSION["fileTemp"]))
                {
                    foreach ($_SESSION["fileTemp"] as $keyF => $valorF)
                    {
                        $anexoAtendimento->insert(
                            null,
                            array(
                                "data_cad" => $this->DataHora(),
                                "token" => $valorF["token"],
                                "nome" => $valorF["name"],
                                "arquivo" => $valorF["arquivo"],
                                "tamanho" => $valorF["size"],
                                "tipo_anexo" => 1,
                                "status" => 1
                            )
                        );

                        $codigoAtividadeAtend = $atividadeAtendimento->consultaAtividadeAtendimentoAll(null, array('MAX(codigo)' => ''), null, null, null, null, null, null);
                        $codigoAnexoAtendimento = $anexoAtendimento->consultaAnexoAtendimento(null, array('MAX(codigo)' => ''), null, null, null, null, null, null);

                        $relAtividadeAtendAnexo->insert(
                            null,
                            array(
                                "data_cad" => $this->DataHora(),
                                "codigo_atividade_atendimento" => $codigoAtividadeAtend[0]["MAX(codigo)"],
                                "codigo_anexo_atendimento" => $codigoAnexoAtendimento[0]["MAX(codigo)"],
                                "status" => 1
                            )
                        );
                    }

                    unset($_SESSION["fileTemp"]);
                }

                $logs = new logsAplicacaoHelper();
                $logs->gravarLogs($usuario = $this->auth->userData("email"), $tipoAcao = "ALTERAÇÃO", $acao = "FINALIZOU ATENDIMENTO CÓDIGO {$codigoAtendimento}");

                $result = array(
                    "tipo" => 2,
                    "modal" => true,
                    "titulo" => "Alerta",
                    "descricao" => "Atendimento finalizado com sucesso!",
                    "desktop" => false,
                    "tipoMsg" => "success",
                    "icone" => false,
                    "ocultarAuto" => true,
                    "tempoDuracao" => 3000,
                    "redirecionamento" => false,
                    "btnClose" => false,
                    "irPara" => "/atendimento/index/" . date('Y') . "/53"
                );

                $this->setAlertMsg($result);
                echo(json_encode($result));
            }
        }
        else
        {
            $result = array(
                "tipo" => 1,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Usuário não tem permissão para finalizar o atendimento!",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => false,
                "btnClose" => false
            );

            echo(json_encode($result));
            exit;
        }
    }

    public function excluirAtendimento()
    {
        if ($this->VerificaAction(22) == true)
        {
            $id = $this->descriptografaParametro($this->getParam("id"));

            $codigoAtendimento = $this->converteData->soNumero($id);

            $atendimento = new atendimentoModel();
            $atividadeAtendimento = new atividadeAtendimentoModel();
            $listaAtendimento = $atendimento->consultaAtendimento(null, null, null, null, "atendimento.codigo = {$codigoAtendimento}", null, null, null);

            if ($listaAtendimento[0]["codigo_status"] == 27)
            {
                $result = array(
                    "tipo" => 1,
                    "modal" => true,
                    "titulo" => "Alerta",
                    "descricao" => "Atendimento já foi excluído!",
                    "desktop" => false,
                    "tipoMsg" => false,
                    "icone" => false,
                    "ocultarAuto" => true,
                    "tempoDuracao" => 3000,
                    "redirecionamento" => false,
                    "btnClose" => false
                );

                echo(json_encode($result));
                exit;
            }
            else
            {
                $atendimento->update(
                    null,
                    array(
                        "data_alt" => $this->DataHora(),
                        "codigo_status" => 27,
                        "status" => 0
                    ),
                    "codigo = {$codigoAtendimento}"
                );

                $atividadeAtendimento->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "codigo_atendimento" => $codigoAtendimento,
                    "codigo_funcionario" => $_SESSION['dataEntidade'][0]["codigoFuncionario"],
                    "codigo_departamento" => $listaAtendimento[0]["codigoDepartamento"],
                    "titulo" => "Excluiu Atendimento de Protocolo: {$this->converteData->formataNumeroPedido($codigoAtendimento, 8)}",
                    "descricao" => strip_tags($_POST["descricao"]),
                    "codigo_status" => 27,
                    "data_prevista" => "",
                    "hora_prevista" => "",
                    "tipo_evento" => 1,
                    "visibilidade" => 1,
                    "token" => $this->converteData->GeraToken(21),
                    "status" => 1
                ));

                $logs = new logsAplicacaoHelper();
                $logs->gravarLogs($usuario = $this->auth->userData("email"), $tipoAcao = "EXCLUSSÃO", $acao = "EXCLUIO ATENDIMENTO CÓDIGO {$codigoAtendimento}");

                $result = array(
                    "tipo" => 1,
                    "modal" => true,
                    "titulo" => "Alerta",
                    "descricao" => "Atendimento excluído com sucesso!",
                    "desktop" => false,
                    "tipoMsg" => "success",
                    "icone" => false,
                    "ocultarAuto" => true,
                    "tempoDuracao" => 3000,
                    "redirecionamento" => false,
                    "btnClose" => false,
                    "irPara" => "/atendimento/index/" . date('Y') . "/53/"
                );

                $this->setAlertMsg($result);
                echo(json_encode($result));
            }
        }
        else
        {
            $result = array(
                "tipo" => 1,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Usuário não tem permissão para excluir o atendimento!",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => false,
                "btnClose" => false
            );


            echo(json_encode($result));
            exit;
        }
    }

    public function listaParticipanteAvaliar()
    {
        $bucket = model::configuracao()['bucketAction'];
        $imagemDiretorio = $this->protocolo() . $bucket['bucketPerfil'] . "." . $bucket['urlPublica'] . "/" . $bucket['pastaPerfil'];

        $filtro = $_POST['filtro'];
        $codigoAtendimento = $this->converteData->soNumero($this->descriptografaParametro($filtro));

        $avaliacaoAvaliado = new avaliacaoAtendimentoModel();
        $partiAvaliado = $avaliacaoAvaliado->listaParticipantes(null, null, null, null, 'avaliacaoAtendimento.codigoAtendimento = ' . $codigoAtendimento . ' and avaliacaoAtendimento.codigoAvaliador =' . $_SESSION['dataEntidade'][0]['codigoFuncionario'], null, null, null);

        foreach ($partiAvaliado as $chave => $codigoFunc)
        {
            $codigos[] = $codigoFunc['codigoFuncionario'];
        }

        $codigosFuncAvaliados = implode(',', $codigos);
        $whereTodos = null;;

        if (!is_null($codigosFuncAvaliados))
        {
            $whereTodos = " AND funcionario.codigo NOT IN({$codigosFuncAvaliados})";
        }

        $avaliacao = new relAtendimentoFuncionarioModel();
        $partiAvaliar = $avaliacao->consultaRelAtendFunc(null, null, null, null, 'atendimento.codigo = ' . $codigoAtendimento . ' and funcionario.codigo !=' . $_SESSION['dataEntidade'][0]['codigoFuncionario'] . $whereTodos, null, null, null);

        $resultado = array_merge($partiAvaliado, $partiAvaliar);

        foreach ($resultado as $key => $value)
        {
            if ($value['imagem'] != 0)
            {
                $resultado[$key]['imagem'] = $imagemDiretorio . '/' . $value['imagem'];
            }
            else
            {
                $resultado[$key]['imagem'] = $imagemDiretorio . '/padrao.jpg';
            }

            if ($value['nota'] == 20)
            {
                $resultado[$key]['nota'] = 1;
            }
            if ($value['nota'] == 40)
            {
                $resultado[$key]['nota'] = 2;
            }
            if ($value['nota'] == 60)
            {
                $resultado[$key]['nota'] = 3;
            }
            if ($value['nota'] == 80)
            {
                $resultado[$key]['nota'] = 4;
            }
            if ($value['nota'] == 100)
            {
                $resultado[$key]['nota'] = 5;
            }
            else
            {
                array_push($resultado[$key]['nota'], 'a');
            }
        }

        echo json_encode($this->queryUnique($resultado, 'codigoFuncionario'));
    }

    public function quemMeAvaliou()
    {
        $filtro = $_POST['filtro'];
        $codigoAtendimento = $this->converteData->soNumero($this->descriptografaParametro($filtro));

        $avaliacaoAvaliado = new avaliacaoAtendimentoModel();
        $partiAvaliado = $avaliacaoAvaliado->listaMeAvaliou(null, null, null, null, 'avaliacaoAtendimento.codigoAtendimento = ' . $codigoAtendimento . ' and codigoAtendente = ' . $_SESSION['dataEntidade'][0]['codigoFuncionario'], null, null, null);

        foreach ($partiAvaliado as $codigoFunc)
        {
            $codigos[] = $codigoFunc['codigoFuncionario'];
        }

        $codigosFuncAvaliados = implode(',', $codigos);
        $whereTodos = ' and funcionario.codigo NOT IN(' . $codigosFuncAvaliados . ')';
        if (!is_null($codigosFuncAvaliados))
        {
            $wh = $whereTodos;
        }

        $avaliacao = new relAtendimentoFuncionarioModel();
        $parti = $avaliacao->consultaRelAtendFunc(null, null, null, null, 'atendimento.codigo = ' . $codigoAtendimento . ' and funcionario.codigo !=' . $_SESSION['dataEntidade'][0]['codigoFuncionario'] . $wh, null, null, null);

        $resultado = array_merge($partiAvaliado, $parti);

        foreach ($resultado as $key => $value)
        {
            if ($value['nota'] != '')
            {
                $resultado[$key]['checa'] = 'checked';
                $resultado[$key]['disabilita'] = 'disabled';
                $resultado[$key]['icone'] = '<span class="glyphicon glyphicon-ok text-success" aria-hidden="true"></span>';
            }
            else
            {
                $resultado[$key]['checa'] = 'nao checa';
                $resultado[$key]['disabilita'] = 'nao desabilita';
                $resultado[$key]['icone'] = '';
            }
        }

        echo json_encode($this->queryUnique($resultado, 'codigoFuncionario'));
    }

    public function gravaNotaAtendimento()
    {
        $verificar = new verificaModel();
        $avaliacaoAvaliado = new avaliacaoAtendimentoModel();

        $funcionarios = $_POST['nota'];

        foreach ($funcionarios as $key => $value)
        {
            if (is_int($key))
            {
                $chave = $key;

                if ($value == 1)
                {
                    $valor = 20;
                }
                elseif ($value == 2)
                {
                    $valor = 40;
                }
                elseif ($value == 3)
                {
                    $valor = 60;
                }
                elseif ($value == 4)
                {
                    $valor = 80;
                }
                elseif ($value == 5)
                {
                    $valor = 100;
                }
                else
                {
                    $valor = 0;
                }

                $avaliacaoAvaliado->delete('codigoAvaliador = ' . $_SESSION['dataEntidade'][0]['codigoFuncionario'] . ' and codigoAtendente =' . $chave . ' and codigoAtendimento = ' . $_POST['atendimento'][0]);

                $avaliacaoAvaliado->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "codigoAvaliador" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
                    "codigoAtendente" => $chave,
                    "codigoAtendimento" => $_POST['atendimento'][0],
                    "nota" => $valor
                ));
            }
        }
        $result = array(
            "tipo" => 1,
            "modal" => false,
            "titulo" => "Concluído",
            "descricao" => "Avaliação realizada com sucesso!",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => true,
            "tempoDuracao" => null,
            "redirecionamento" => null,
            "btnClose" => true
        );

        echo(json_encode($result));
    }

    public function solicitarAvaliacao()
    {
        $funcionarios = $_POST['funcionarios'];
        $whereFunc = implode(',', $funcionarios);

        $usuario = new usuarioModel();
        $listaUser = $usuario->consultaUsuarioAll(null, array('codigo' => ''), null, null, 'codigo_funcionario IN (' . $whereFunc . ')', null, null, null);

        foreach ($listaUser as $valor)
        {
            $users[] = $valor['codigo'];
        }

        //chama o helper de notificacao
        $email = new notificacaoHelper();
        $email->enviar(
            1,
            'Solicitação de avaliação de atendimento',
            'Solicitação de avaliação de atendimento',
            'O funcionário ' . $_SESSION['dataEntidade'][0]['nome'] . ' lhe envio uma solicitação de avaliação pela participação dele no atendimento ' . $_POST['atendimento'][0] . ' do qual você também participou. Caso você tenha interagido com ele durante este atendimento favor dê a sua nota.',
            'Solicitação de avaliação do funcionario ' . $_SESSION['dataEntidade'][0]['nome'] . ' refente a participação no atendimento ' . $_POST['atendimento'][0] . '',
            null,
            null,
            $users,
            json_encode(array("texto" => 'O funcionário ' . $_SESSION['dataEntidade'][0]['nome'] . ' lhe envio uma solicitação de avaliação pela participação dele no atendimento ' . $_POST['atendimento'][0] . ' do qual você também participou. Caso você tenha interagido com ele durante este atendimento favor dê a sua nota', "url" => "#"))
        );

        $result = array(
            "tipo" => 1,
            "modal" => false,
            "titulo" => "Concluído",
            "descricao" => "Solicitação enviada com sucesso.",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => true,
            "tempoDuracao" => null,
            "redirecionamento" => null,
            "btnClose" => true
        );

        echo(json_encode($result));
    }

    public function atendimentoPerdido()
    {
        if ($_POST["funcionarioAP"] == -1)
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Selecione um Funcionário!",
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

        if (empty($_POST["descricao"]))
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "A descrição está vazia!",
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

        $this->converteData->soNumero(json_encode(json_decode($_POST['funcionarioAP'], true)['codigo']));

        $funcs = $this->converteData->soNumero(json_encode(json_decode($_POST['funcionarioAP'], true)['codigo']));

        $pessoa = new pessoaModel();
        $db = new atendimentoModel();
        $relMetaPE = new relMetaInfoPessoaEntidadeModel();
        $dbEvent = new atividadeAtendimentoModel();
        $relAtendFunc = new relAtendimentoFuncionarioModel();
        $relFuncDep = new relFuncionarioDepartamentoModel();
        $funcionario = new funcionarioModel();
        $usuario = new usuarioModel();

        $listaPessoa = $pessoa->consultaInfoEmpresa("pessoa.codigo_entidade = " . $_SESSION['dataEntidade'][0]['codigoEntidade'] . " and pessoa.tipo_entidade = " . $_SESSION['dataEntidade'][0]['tipo_entidade']);

        $listaProtocolo = $db->consultaAtendimentoAll(null, array('MAX(codigo)' => ''), null, null, null, null, null, null);

        if (!$listaProtocolo[0]['MAX(codigo)'])
        {
            $protocolo = 1;
        }
        else
        {
            $protocolo = $listaProtocolo[0]['MAX(codigo)'] + 1;
        }

        $db->insert(
            null,
            array(
                "data_cad" => $this->DataHora(),
                "protocolo" => $protocolo,
                "data_inicio" => $this->DataHora(),
                "hora_inicio" => $this->horaAtual(),
                "cod_departamento" => $this->converteData->soNumero(json_encode(json_decode($_POST['departamento'], true)['codigo'])),
                "cod_funcionario" => $funcs,
                "cod_tipo_atendimento" => $this->converteData->soNumero(json_encode(json_decode($_POST['tipoAtendimento'], true)['codigo'])),
                "cod_pessoa_entidade_atend" => $listaPessoa[0]["codigo"],
                "cod_pessoa_entidade_sol" => $this->getParam("id"),
                "cod_canal_atendimento" => $_POST['formaAtendimento'],
                "nome_pessoa_sol" => strtoupper($_POST["pessoaSolicitante"]),
                "fone_pessoa_sol" => $this->converteData->soNumero($_POST["telefoneSolicitante"]),
                "prioridade" => 2,
                "codigo_status" => 28,
                "token_atendimento" => $this->converteData->GeraToken(21),
                "statusSolucao" => 2,
                "status" => 1
            )
        );

        $atendimentoMax = $this->codigoMax("atendimento");

        if ($_POST["telefoneSolicitante"] != '')
        {
            $verificarTelefone = $relMetaPE->consultaRelMetaInfoPessoaEntidadeAll(null, null, null, null, "relMetaInfoPessoaEntidade.codigoMetaInfo = 1 AND relMetaInfoPessoaEntidade.codigoPessoa = " . $this->getParam("id") . " AND relMetaInfoPessoaEntidade.valorMetaInfo = " . $this->converteData->soNumero($_POST["telefoneSolicitante"]), null, null, null);

            if ($_POST["telefoneSolicitante"] != '' && count($verificarTelefone) < 1)
            {
                $relMetaPE->insert(
                    null,
                    array(
                        "dataCad" => $this->DataHora(),
                        "dataAlt" => "",
                        "codigoMetaInfo" => 1,
                        "codigoPessoa" => $this->getParam("id"),
                        "valorMetaInfo" => $this->converteData->soNumero($_POST["telefoneSolicitante"]),
                        "status" => 1
                    )
                );
            }
        }

        $codigoFuncionarioAten = $funcs;

        if ($codigoFuncionarioAten == $_SESSION['dataEntidade'][0]["codigoFuncionario"])
        {
            $arrayPartcipantes = array($codigoFuncionarioAten);
        }
        else
        {
            $arrayPartcipantes = array($codigoFuncionarioAten, $_SESSION['dataEntidade'][0]["codigoFuncionario"]);
        }

        foreach ($arrayPartcipantes as $valueFuncParticipante)
        {
            $relAtendFunc->insert(
                null,
                array(
                    "data_cad" => $this->DataHora(),
                    "codigo_atendimento" => $atendimentoMax,
                    "codigo_funcionario" => $valueFuncParticipante,
                    "status" => 1
                )
            );
        }

        $listaFuncionarioDep = $relFuncDep->consultaRelFuncDeptAll(null, null, null, null, null, null, null, null);
        if (count($listaFuncionarioDep[0]) > 0)
        {
            $codigoDepartamentoFCad = $listaFuncionarioDep[0]["codigo_departamento"];
        }
        else
        {
            $codigoDepartamentoFCad = 0;
        }

        $dbEvent->insert(
            null,
            array(
                "data_cad" => $this->DataHora(),
                "codigo_pessoa_empresa" => $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"],
                "codigo_atendimento" => $atendimentoMax,
                "codigo_funcionario" => $_SESSION['dataEntidade'][0]["codigoFuncionario"],
                "codigo_departamento" => $codigoDepartamentoFCad,
                "titulo" => "Novo atendimento cadastrado e Finalizado",
                "descricao" => "Atendimento finalizado com status de não atendido",
                "codigo_status" => 28,
                "data_prevista" => $this->DataHora(),
                "hora_prevista" => $this->horaAtual(),
                "tipo_evento" => 1,
                "visibilidade" => 1,
                "token" => $this->converteData->GeraToken(21),
                "status" => 1
            )
        );

        $listaFuncionario = $funcionario->consultaUnicoFuncionario(null, array('nome' => ''), null, null, "funcionario.codigo = {$funcs}", null, null, null);
        $pessoaSol = $pessoa->consultaPerfilEmpresa($this->getParam("token"));
        $msg = model::configuracao()['msgNovoAtendimento'];
        $msgR = array(
            'RprotocoloR' => $this->converteData->formataNumeroPedido($protocolo, 8),
            'RatendenteR' => $listaFuncionario[0]["nome"],
            'RpessoaSolicitanteR' => $pessoaSol[0]["nome"]
        );

        $msgG = str_replace(array_keys($msgR), array_values($msgR), $msg);

        $listaUsuario = $usuario->consultaUsuarioAll(null, array('usuario.codigo' => ''), null, null, "usuario.codigo_funcionario = {$funcs}", null, null, null);

        if ($listaUsuario[0]["codigo"] == $this->auth->userData('codigo'))
        {
            $codigoUsuarioN = null;
        }
        else
        {
            $codigoUsuarioN = array($listaUsuario[0]["codigo"]);
        }

        /*
        $notificacao = new notificacaoHelper();
        $notificacao->enviar(
          16,
          $msgG['titulo'],
          $msgG['assunto'],
          $msgG['msgEmail'],
          $msgG['msgSms'],
          null,
          null,
          $codigoUsuarioN,
          json_encode(array("texto" => $msgG['msgPopUp'], "funcao" => array("fNome" => "dataSet"), "parametros" => array("datatableAtendimento", "/atendimento/dataQueryAtendimento/".date('Y')."/53", null), "url" => null))
        );
        */

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO ATENDIMENTO: ' . $atendimentoMax);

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
            "irPara" => "/atendimento/index/" . date("Y") . "/53"
        );

        echo(json_encode($result));
    }

    public function pesquisaCategoriaSolicitacao()
    {
        $tipoAtendimento = new tipoAtendimentoModel();
        $listaTipoAtendimento = $tipoAtendimento->consultaTipoAtendimento(null, null, null, null, "tipoAtendimento.nome LIKE '%" . $_POST["filtro"] . "%' ", "AND tipoAtendimento.cod_pessoa_entidade = {$_SESSION["dataEntidade"][0]["codigoPessoaEmpresa"]} AND tipoAtendimento.status = 1", null, null);

        echo json_encode($listaTipoAtendimento);
    }

    public function pesquisaGrupoAtendimento()
    {
        $id = $this->descriptografaParametro($this->getParam("codAten"));

        $codigoAtendimento = $this->converteData->soNumero($id);

        $atendimento = new atendimentoModel();
        $grupoAtendimento = new grupoAtendimentoModel();

        $listaAtendimentoV = $atendimento->consultaAtendimento(null, array("atendimento.cod_pessoa_entidade_sol" => ""), null, null, "atendimento.codigo = {$codigoAtendimento}", null, null, null);
        $listaGrupoAtendimento = $grupoAtendimento->consultaGrupoAtendimento(null, null, null, null, "grupoAtendimento.nome LIKE '%" . $_POST["filtro"] . "%' ", "AND grupoAtendimento.cod_pessoa_entidade = {$listaAtendimentoV[0]["cod_pessoa_entidade_sol"]} AND grupoAtendimento.status = 1", null, null);

        echo json_encode($listaGrupoAtendimento);
    }

    public function retornoAtendimentoPerdido()
    {
        $pessoa = new pessoaModel();
        $db = new atendimentoModel();
        $relMetaPE = new relMetaInfoPessoaEntidadeModel();
        $dbEvent = new atividadeAtendimentoModel();
        $relAtendFunc = new relAtendimentoFuncionarioModel();
        $relFuncDep = new relFuncionarioDepartamentoModel();
        $grupoAtendimento = new grupoAtendimentoModel();
        $funcionario = new funcionarioModel();
        $usuario = new usuarioModel();

        $atendimentoPerdido = $db->consultaAtendimentoAll(null, null, null, null, "atendimento.cod_pessoa_entidade_sol = {$this->getParam("codigoPessoaSol")}", " AND atendimento.statusSolucao = 2 AND atendimento.codigo_grupo IS NULL", null, null);
        $maxAtendimentoPerdido = max(array_keys($atendimentoPerdido));

        $listaPessoa = $pessoa->consultaInfoEmpresa("pessoa.codigo_entidade = " . $_SESSION['dataEntidade'][0]['codigoEntidade'] . " and pessoa.tipo_entidade = " . $_SESSION['dataEntidade'][0]['tipo_entidade']);

        $listaProtocolo = $db->consultaAtendimentoAll(null, array('MAX(codigo)' => ''), null, null, null, null, null, null);

        if (!$listaProtocolo[0]['MAX(codigo)'])
        {
            $protocolo = 1;
        }
        else
        {
            $protocolo = $listaProtocolo[0]['MAX(codigo)'] + 1;
        }

        $grupoAtendimento->insert(null, array(
            "data_cad" => $this->DataHora(),
            "nome" => "Retorno atendimento {$this->converteData->ConvDateTime($this->DataHora())}",
            "codigo_cor" => "#334d9e",
            "cod_pessoa_entidade" => $this->getParam("codigoPessoaSol"),
            "status" => 1
        ));

        $grupoAtendimentoMax = $this->codigoMax("grupoAtendimento");

        $departamentoFunc = $relFuncDep->consultaRelFuncDeptAll(null, null, null, null, "relFuncDept.codigo_funcionario = {$_SESSION['dataEntidade'][0]['codigoFuncionario']}", null, null, null);

        $db->insert(
            null,
            array(
                "data_cad" => $this->DataHora(),
                "protocolo" => $protocolo,
                "codigo_grupo" => $grupoAtendimentoMax,
                "data_inicio" => $this->DataHora(),
                "hora_inicio" => $this->horaAtual(),
                "cod_departamento" => $departamentoFunc[0]["codigo_departamento"],
                "cod_funcionario" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
                "cod_tipo_atendimento" => $atendimentoPerdido[$maxAtendimentoPerdido]["cod_tipo_atendimento"],
                "cod_pessoa_entidade_atend" => $atendimentoPerdido[$maxAtendimentoPerdido]["cod_pessoa_entidade_atend"],
                "cod_pessoa_entidade_sol" => $this->getParam("codigoPessoaSol"),
                "nome_pessoa_sol" => strtoupper($atendimentoPerdido[$maxAtendimentoPerdido]["nome_pessoa_sol"]),
                "prioridade" => 2,
                "codigo_status" => 22,
                "token_atendimento" => $this->converteData->GeraToken(21),
                "status" => 1
            )
        );

        $atendimentoMax = $this->codigoMax("atendimento");

        $codigoFuncionarioAten = $_SESSION['dataEntidade'][0]['codigoFuncionario'];

        if ($codigoFuncionarioAten == $_SESSION['dataEntidade'][0]["codigoFuncionario"])
        {
            $arrayPartcipantes = array($codigoFuncionarioAten);
        }
        else
        {
            $arrayPartcipantes = array($codigoFuncionarioAten, $_SESSION['dataEntidade'][0]["codigoFuncionario"]);
        }

        foreach ($arrayPartcipantes as $valueFuncParticipante)
        {
            $relAtendFunc->insert(
                null,
                array(
                    "data_cad" => $this->DataHora(),
                    "codigo_atendimento" => $atendimentoMax,
                    "codigo_funcionario" => $valueFuncParticipante,
                    "status" => 1
                )
            );
        }

        $listaFuncionarioDep = $relFuncDep->consultaRelFuncDeptAll(null, null, null, null, null, null, null, null);

        if (count($listaFuncionarioDep[0]) > 0)
        {
            $codigoDepartamentoFCad = $listaFuncionarioDep[0]["codigo_departamento"];
        }
        else
        {
            $codigoDepartamentoFCad = 0;
        }

        foreach ($atendimentoPerdido as $valorAtendimentoP)
        {
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_grupo" => $grupoAtendimentoMax
                ),
                "codigo = {$valorAtendimentoP["codigo"]}"
            );

            $arrayListaProtocoloPerdido[] = $valorAtendimentoP["protocolo"];
        }

        $listaProtocoloPerdido = implode(",", $arrayListaProtocoloPerdido);

        $dbEvent->insert(
            null,
            array(
                "data_cad" => $this->DataHora(),
                "codigo_pessoa_empresa" => $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"],
                "codigo_atendimento" => $atendimentoMax,
                "codigo_funcionario" => $_SESSION['dataEntidade'][0]["codigoFuncionario"],
                "codigo_departamento" => $codigoDepartamentoFCad,
                "titulo" => "Novo atendimento cadastrado",
                "descricao" => "Novo atendimento cadastrado",
                "codigo_status" => 22,
                "data_prevista" => $this->DataHora(),
                "hora_prevista" => $this->horaAtual(),
                "tipo_evento" => 1,
                "visibilidade" => 1,
                "token" => $this->converteData->GeraToken(21),
                "status" => 1
            )
        );

        $dbEvent->insert(
            null,
            array(
                "data_cad" => $this->DataHora(),
                "codigo_pessoa_empresa" => $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"],
                "codigo_atendimento" => $atendimentoMax,
                "codigo_funcionario" => $_SESSION['dataEntidade'][0]["codigoFuncionario"],
                "codigo_departamento" => $codigoDepartamentoFCad,
                "titulo" => "Novo atendimento cadastrado",
                "descricao" => "Atendimento de retorno ao(s) atendimento(s) <br> protocolo: <strong>{$listaProtocoloPerdido}</strong>",
                "codigo_status" => 26,
                "data_prevista" => $this->DataHora(),
                "hora_prevista" => $this->horaAtual(),
                "tipo_evento" => 1,
                "visibilidade" => 1,
                "token" => $this->converteData->GeraToken(21),
                "status" => 1
            )
        );

        $listaFuncionario = $funcionario->consultaUnicoFuncionario(null, array('nome' => ''), null, null, "funcionario.codigo = {$_SESSION['dataEntidade'][0]['codigoFuncionario']}", null, null, null);

        $pessoaSolicitante = $pessoa->consultaInfoEmpresa("pessoa.codigo = {$this->getParam("codigoPessoaSol")}");
        $pessoaSol = $pessoa->consultaPerfilEmpresa($pessoaSolicitante[0]["token_entidade"]);

        $msg = model::configuracao()['msgNovoAtendimento'];
        $msgR = array(
            'RprotocoloR' => $this->converteData->formataNumeroPedido($protocolo, 8),
            'RatendenteR' => $listaFuncionario[0]["nome"],
            'RpessoaSolicitanteR' => $pessoaSol[0]["nome"]
        );

        $msgG = str_replace(array_keys($msgR), array_values($msgR), $msg);

        $listaUsuario = $usuario->consultaUsuarioAll(null, array('usuario.codigo' => ''), null, null, "usuario.codigo_funcionario = {$_SESSION['dataEntidade'][0]['codigoFuncionario']}", null, null, null);

        if ($listaUsuario[0]["codigo"] == $this->auth->userData('codigo'))
        {
            $codigoUsuarioN = null;
        }
        else
        {
            $codigoUsuarioN = array($listaUsuario[0]["codigo"]);
        }

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO ATENDIMENTO: ' . $atendimentoMax);

        header("location: /atendimento/detalheAtendimento/" . date('Y') . "/53/id/" . $this->criptografaParametro($atendimentoMax) . "/empresa/" . $this->criptografaParametro($this->getParam("codigoPessoaSol")) . "/view/0");
    }

    public function imprimir()
    {
        $atendimento = new atendimentoModel();
        $codigoAtendimento = $this->converteData->soNumero($this->descriptografaParametro($this->getParam('id')));
        $dados['infoAtendimento'] = $atendimento->consultaAtendimentoImprimir(null, null, null, null, 'atendimento.codigo =' . $codigoAtendimento, null, null, null);

        $pessoa = new pessoaModel();
        $dados['infoSolicitante'] = $pessoa->consultaPerfilEmpresa($dados['infoAtendimento'][0]['tokenEntidadeSolicitante']);

        //consulta entidade que esta realizando o atendimento
        $dados['entidadeAtendente'] = $pessoa->consultaInfoEmpresa('pessoa.codigo =' . $dados['infoAtendimento'][0]['cod_pessoa_entidade_atend']);
        $dados['entidadeAtendente'] = $dados['entidadeAtendente'][0]['token_entidade'];
        $dados['entidadeAtendente'] = $pessoa->consultaPerfilEmpresa($dados['entidadeAtendente']);

        $atividadeAtendimento = new atividadeAtendimentoModel();

        $dados['atividadesAberta'] = $atividadeAtendimento->consultaAtividadeAtendimentoAll(null, null, null, null, 'codigo_status = 24 and codigo_atendimento = ' . $codigoAtendimento, null, "codigo ASC", 1);

        $dados['atividades'] = $atividadeAtendimento->consultaAtividadeAtendimentoAll(null, null, null, null, 'codigo_status = 26 and codigo_atendimento = ' . $codigoAtendimento, null, "codigo DESC", 1);

        if ($this->getParam('tipoArquivo') == 'pdf')
        {
            $this->view('atendimento/modeloPdf/resumoAtendimento', $dados);
        }
        /*elseif ($this->getParam('tipoArquivo') == 'txt') {

          $file = DIR_APLICACAO.'/uploads/arquivo.txt';
          $stringDoArquivo = file_get_contents($file);

          $conteudo = str_replace(array_keys($variaveis), array_values($variaveis), $stringDoArquivo);
          $this->geraTxt($this->removeAcento($conteudo), $codigoAtendimento);
        }*/
        elseif ($this->getParam('tipoArquivo') == 'email')
        {
            $renderiza = new renderHtmlHelper();
            $template = $renderiza->render('atendimento/modeloPdf/resumoAtendimento', $dados);

            $emails = implode(';', $_POST['email']);
            $teste = $this->enviarEmail($emails, $template);

            $result = array(
                "tipo" => 2,
                "modal" => false,
                "titulo" => "Sucesso",
                "descricao" => "Email enviado com sucesso!",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => true,
                "btnClose" => true,
                "irPara" => ''
            );

            $this->setAlertMsg($result);
            echo json_encode($result);
        }
    }

    private function enviarEmail($destinatario, $template)
    {
        $email = new emailHelper();
        $retorno = $email->setDestinatarios($destinatario)
            ->setUsuarioEnvio('info@rensoftware.com.br')
            ->setSenha('inf1057')
            ->setNomeDestinatario($destinatario)
            ->setNomeRemetente('Rensoftware desenvolvimento de sistemas')
            ->setRemetente('info@rensoftware.com.br')
            ->setAssunto("Atendimento Rensoftware")
            ->setMensagem($template)
            ->enviar();

        return $retorno;
    }

    private function geraTxt($conteudo, $codigo)
    {
        $file = DIR_APLICACAO . '/uploads/arquivoPronto.txt';

        $arquivo = fopen($file, 'w');
        /*a função fwrite escreve o valor da variável $texto no arquivo.txt se o arquivo não existe o php cria o arquivo*/
        fwrite($arquivo, $conteudo);

        /*a função fclose retira o arquivo.txt da memória o servidor*/
        fclose($arquivo, $codigo);

        $fp = fopen($file, "r");
        header("Content-Type:text/plain");
        header("Content-Disposition:attachment; filename=Atendimento-" . $codigo . '-' . microtime() . ".txt");
        header("Content-Transfer-Encoding:binary");
        fpassthru($fp);
    }

    public function relatorio()
    {
        set_time_limit(0);
        
        $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);
        $codigoPessoaCliente = $_SESSION["dataEntidade"][0]["codigoPessoaEmpresa"];
        
        $departamento = new departamentoModel();
        $dados['listaDepartamento'] = $departamento->consultaDepartamento(null, null, null, null, "cod_pessoa_entidade = {$codigoPessoaCliente}", null, null, null);
        
        if ($filtro['tipoRelatorio'])
        {
            $dataInicial = $this->converteData->ConvDataAmericano($filtro['dataInicial']);
            $dataFinal = $this->converteData->ConvDataAmericano($filtro['dataFinal']);
            $tecnicos = null;

            if ($filtro['tecnico'][0] != -1)
            {
                $tecnicos = implode(",", $filtro['tecnico']);
            }

            if ($filtro['departamento'][0] != -1)
            {
                $departamentos = implode(",", $filtro['departamento']);
            }

            if ($filtro['cidade'][0] != -1)
            {
                $cidades = implode(",", $filtro['cidade']);
            }

            if ($filtro['tipoRelatorio'] == 'atendimentoPorTecnico')
            {
                $where = "date(a.data_fim) BETWEEN '{$dataInicial}' AND '{$dataFinal}' AND a.codigo_status = 26 AND a.cod_pessoa_entidade_atend=" . $_SESSION['dataEntidade'][0]['codigoPessoaEmpresa'];

                if ($departamentos != '')
                {
                    $where .= " AND a.cod_departamento in({$departamentos}) ";
                }

                if ($filtro['ordenamento'] == 1)
                {
                    $ordem = 'c.nome ASC';
                }
                else if ($filtro['ordenamento'] == 2)
                {
                    $ordem = 'c.nome DESC';
                }
                else if ($filtro['ordenamento'] == 3)
                {
                    $ordem = 'numero_atendimentos ASC';
                }
                else if ($filtro['ordenamento'] == 4)
                {
                    $ordem = 'numero_atendimentos DESC';
                }

                if ($filtro['atendimentos_por'] == 1)
                {
                    $where .= ' AND p.tipo_entidade = 1';
                }
                else if ($filtro['atendimentos_por'] == 2)
                {
                    $where .= ' AND p.tipo_entidade = 2';
                }

                $query = " SELECT f.codigo as cod_func, f.nome as nome_func, p.codigo as codigo_pessoa_sol, c.nome, count(a.codigo) as numero_atendimentos, 
                            (
                                SELECT data_fim 
                                FROM atendimento 
                                WHERE cod_pessoa_entidade_sol = p.codigo AND cod_funcionario = f.codigo AND 
                                codigo_status = 26 AND data_fim BETWEEN '{$dataInicial}' AND '{$dataFinal}' 
                                ORDER BY codigo DESC LIMIT 1
                            ) as ultimo_atendimento 
                            FROM atendimento a
                            INNER JOIN funcionario f on a.cod_funcionario = f.codigo
                            INNER JOIN pessoa p on a.cod_pessoa_entidade_sol = p.codigo
                            INNER JOIN cliente c on p.codigo_entidade = c.codigo AND p.tipo_entidade = 2
                            WHERE {$where}
                            GROUP BY f.codigo, c.codigo
                            ORDER BY f.nome, {$ordem}
                ";

                $model = new Model();
                $dados['atendimentos'] = $model->selectRaw($query);

                $this->view('templateRelatorio/atendimento/atendimentoPorTecnico', $dados);
            }
            else if ($filtro['tipoRelatorio'] == 'atendimentoPorTipoSolicitacao')
            {
                $where = "date(a.data_fim) BETWEEN '{$dataInicial}' AND '{$dataFinal}' AND a.codigo_status = 26 AND a.cod_pessoa_entidade_atend=" . $_SESSION['dataEntidade'][0]['codigoPessoaEmpresa'];

                if ($departamentos != '')
                {
                    $where .= " and a.cod_departamento in({$departamentos}) ";
                }

                if ($filtro['ordenamento'] == 1)
                {
                    $ordem = 't.nome asc';
                }
                else if ($filtro['ordenamento'] == 2)
                {
                    $ordem = 't.nome desc';
                }
                else if ($filtro['ordenamento'] == 3)
                {
                    $ordem = 'qtd asc';
                }
                else if ($filtro['ordenamento'] == 4)
                {
                    $ordem = 'qtd desc';
                }

                if ($filtro['atendimentos_por'] == 1)
                {
                    $where .= ' and p.tipo_entidade = 1';
                }
                else if ($filtro['atendimentos_por'] == 2)
                {
                    $where .= ' and p.tipo_entidade = 2';
                }

                $query = " SELECT t.codigo, t.nome as tipoAtendimento, count(a.codigo) as qtd FROM atendimento a
                    inner join tipoAtendimento t on a.cod_tipo_atendimento = t.codigo
                    inner join funcionario f on a.cod_funcionario = f.codigo
                    inner join pessoa p on a.cod_pessoa_entidade_sol = p.codigo
                    where {$where}
                    group by t.codigo
                    order by {$ordem}
                ";

                $model = new Model();
                $dados['atendimentos'] = $model->selectRaw($query);

                $this->view('templateRelatorio/atendimento/atendimentoPorTipoSolicitacao', $dados);
            }
            else if ($filtro['tipoRelatorio'] == 'totalAtendimentoPorTecnico')
            {
                $where = "date(IF(a.codigo_status = 26, a.data_fim, a.data_inicio)) BETWEEN '{$dataInicial}' AND '{$dataFinal}' AND a.cod_pessoa_entidade_atend=" . $_SESSION['dataEntidade'][0]['codigoPessoaEmpresa'];

                if ($departamentos != '')
                {
                    $where .= " and a.cod_departamento in({$departamentos}) ";
                }

                if ($filtro['ordenamento'] == 1)
                {
                    $ordem = 'f.nome ASC';
                }
                else if ($filtro['ordenamento'] == 2)
                {
                    $ordem = 'f.nome DESC';
                }
                else if ($filtro['ordenamento'] == 3)
                {
                    $ordem = 'fechado ASC';
                }
                else if ($filtro['ordenamento'] == 4)
                {
                    $ordem = 'fechado DESC';
                }

                if ($filtro['atendimentos_por'] == 1)
                {
                    $where .= ' and p.tipo_entidade = 1';
                }
                else if ($filtro['atendimentos_por'] == 2)
                {
                    $where .= ' and p.tipo_entidade = 2';
                }

                $query = " SELECT 
                        f.codigo as cod_func, 
                        f.nome as nome_func,
                        count(aberto.codigo) as aberto,
                        count(fechado.codigo) as fechado,
                        (   
                            SELECT count(1) as qtd 
                            FROM relAtendimentoFuncionario rel
                            INNER JOIN atendimento atend ON atend.codigo = codigo_atendimento AND atend.codigo_status = 26
                            WHERE rel.status = 1 AND rel.codigo_funcionario = f.codigo AND f.codigo != atend.cod_funcionario AND date(rel.data_cad) BETWEEN '{$dataInicial}' AND '{$dataFinal}'
                        ) as vinculado
                    FROM atendimento a
                    INNER JOIN funcionario f ON a.cod_funcionario = f.codigo 
                    INNER JOIN pessoa p ON a.cod_pessoa_entidade_sol = p.codigo 
                    LEFT JOIN statusProspect aberto ON a.codigo_status = aberto.codigo AND aberto.codigo IN(22, 23, 24, 25)
                    LEFT JOIN statusProspect fechado ON a.codigo_status = fechado.codigo AND fechado.codigo IN(26)
                    WHERE {$where}
                    GROUP BY f.codigo
                    ORDER BY {$ordem}
                ";

                $model = new Model();
                $dados['atendimentos'] = $model->selectRaw($query);

                $this->view('templateRelatorio/atendimento/totalAtendimentoPorTecnico', $dados);
            }
            else if ($filtro['tipoRelatorio'] == 'tecnicoPorTipoAtendimento')
            {
                $where = "date(a.data_fim) BETWEEN '{$dataInicial}' AND '{$dataFinal}' AND a.codigo_status = 2 AND a.cod_pessoa_entidade_atend=" . $_SESSION['dataEntidade'][0]['codigoPessoaEmpresa'];

                if ($departamentos != '')
                {
                    $where .= " and a.cod_departamento in({$departamentos}) ";
                }

                if ($filtro['ordenamento'] == 1)
                {
                    $ordem = 'f.nome asc';
                }
                else if ($filtro['ordenamento'] == 2)
                {
                    $ordem = 'f.nome desc';
                }
                else if ($filtro['ordenamento'] == 3)
                {
                    $ordem = 'f.nome asc, numero_atendimentos asc';
                }
                else if ($filtro['ordenamento'] == 4)
                {
                    $ordem = 'f.nome asc, numero_atendimentos desc';
                }

                if ($filtro['atendimentos_por'] == 1)
                {
                    $where .= ' and p.tipo_entidade = 1';
                }
                else if ($filtro['atendimentos_por'] == 2)
                {
                    $where .= ' and p.tipo_entidade = 2';
                }

                $query = "  SELECT f.codigo as cod_func, f.nome as nome_func, count(a.codigo) as numero_atendimentos, t.codigo as codigoTipo, t.nome as tipoAtendimento FROM atendimento a
                            inner join funcionario f on a.cod_funcionario = f.codigo
                            inner join tipoAtendimento t on a.cod_tipo_atendimento = t.codigo
                            inner join pessoa p on a.cod_pessoa_entidade_sol = p.codigo
                            where {$where}
                            group by f.codigo, t.codigo
                            order by {$ordem}
                ";

                $model = new Model();
                $dados['atendimentos'] = $model->selectRaw($query);

                $this->view('templateRelatorio/atendimento/tecnicoPorTipoAtendimento', $dados);
            }
            else if ($filtro['tipoRelatorio'] == 'tipoAtendimentoPorCliente')
            {
                $where = "date(a.data_fim) BETWEEN '{$dataInicial}' AND '{$dataFinal}' AND a.codigo_status = 26 AND a.cod_pessoa_entidade_atend=" . $_SESSION['dataEntidade'][0]['codigoPessoaEmpresa'];

                if ($departamentos != '')
                {
                    $where .= " and a.cod_departamento in({$departamentos}) ";
                }

                if ($filtro['ordenamento'] == 1)
                {
                    $ordem = 't.nome asc';
                } 
                else if ($filtro['ordenamento'] == 2)
                {
                    $ordem = 't.nome desc';
                } 
                else if ($filtro['ordenamento'] == 3)
                {
                    $ordem = 'numero_atendimentos asc, t.nome asc';
                } 
                else if ($filtro['ordenamento'] == 4)
                {
                    $ordem = 'numero_atendimentos desc, t.nome asc';
                }

                $query = " SELECT t.codigo as codigo_tipo, t.nome as tipo_atendimento, p.codigo as codigo_pessoa_sol, c.codigo as codigo_cliente, c.nome, count(a.codigo) as numero_atendimentos FROM atendimento a
                            inner join tipoAtendimento t on a.cod_tipo_atendimento = t.codigo
                            inner join pessoa p on a.cod_pessoa_entidade_sol = p.codigo
                            inner join funcionario f on a.cod_funcionario = f.codigo
                            inner join cliente c on p.codigo_entidade = c.codigo and p.tipo_entidade = 2
                            where {$where}
                            group by t.codigo, c.codigo
                            order by {$ordem}
                ";

                $model = new Model();
                $dados["atendimentos"] = $model->selectRaw($query);
               
                $this->view('templateRelatorio/atendimento/tipoAtendimentoPorCliente', $dados);
            }
            else if ($filtro['tipoRelatorio'] == 'rankingPorCliente')
            {
                $where = "date(a.data_fim) BETWEEN '{$dataInicial}' AND '{$dataFinal}' AND a.codigo_status = 26 AND a.cod_pessoa_entidade_atend=" . $_SESSION['dataEntidade'][0]['codigoPessoaEmpresa'];

                if ($departamentos != '')
                {
                    $where .= " and a.cod_departamento in({$departamentos}) ";
                }

                if ($filtro['ordenamento'] == 1)
                {
                    $ordem = 'c.nome asc';
                }
                else if ($filtro['ordenamento'] == 2)
                {
                    $ordem = 'c.nome desc';
                }
                else if ($filtro['ordenamento'] == 3)
                {
                    $ordem = 'qtd asc';
                }
                else if ($filtro['ordenamento'] == 4)
                {
                    $ordem = 'qtd desc';
                }

                $query = "  SELECT c.codigo as codigo_cliente, p.codigo as codigo_pessoa, c.nome, count(a.codigo) as qtd, (select data_fim from atendimento where cod_pessoa_entidade_sol = p.codigo and codigo_status = 26 and data_fim BETWEEN '{$dataInicial}' AND '{$dataFinal}' order by codigo desc limit 1) as ultimo_atendimento FROM atendimento a
                            inner join pessoa p on a.cod_pessoa_entidade_sol = p.codigo
                            inner join funcionario f on a.cod_funcionario = f.codigo
                            inner join cliente c on p.codigo_entidade = c.codigo and p.tipo_entidade = 2
                            where {$where}
                            group by c.codigo
                            order by {$ordem}
                ";

                $model = new Model();
                $dados["atendimentos"] = $model->selectRaw($query);
                
                $this->view('templateRelatorio/atendimento/rankingPorCliente', $dados);
            }
            else if ($filtro['tipoRelatorio'] == 'relatorioPorTecnicoDetalhado')
            {
                $where = "date(a.data_fim) BETWEEN '{$dataInicial}' AND '{$dataFinal}' AND a.codigo_status = 26 AND p.status != 0 AND a.cod_pessoa_entidade_atend=" . $_SESSION['dataEntidade'][0]['codigoPessoaEmpresa'];

                if ($departamentos != '')
                {
                    $where .= " and a.cod_departamento in({$departamentos}) ";
                }

                if ($tecnicos != '')
                {
                    $where .= " and f.codigo in({$tecnicos})";
                }

                if ($cidades != '')
                {
                    $where .= " and cid.codigo in({$cidades})";
                }
                
                if ($filtro['estado'] != -1)
                {
                    $where .= " and uf.codigo = {$filtro['estado']}";
                }

                if ($filtro['ordenamento'] == 1)
                {
                    $ordem = 'quantidadeAtendimento ASC';
                }

                $query = " SELECT 
                    f.codigo as cod_func, 
                    f.nome as tecnico, 
                    cli.codigo as cod_cliente, 
                    cli.nome as cliente, 
                    cli.endereco, 
                    cli.bairro, 
                    cli.fone,
                    count(cli.codigo) as quantidadeAtendimento,
                    a.codigo, 
                    cid.nome as cidade, 
                    uf.sigla 
                    FROM atendimento a
                    INNER JOIN funcionario f ON a.cod_funcionario = f.codigo
                    INNER JOIN pessoa p ON a.cod_pessoa_entidade_sol = p.codigo
                    INNER JOIN cliente cli ON p.codigo_entidade = cli.codigo
                    INNER JOIN cidade cid ON cli.cidade_codigo = cid.codigo
                    INNER JOIN uf ON cid.codigo_uf = uf.codigo
                    WHERE {$where}
                    GROUP BY cli.codigo
                    ORDER BY {$ordem}, f.nome ASC, cli.nome ASC
                ";

                $model = new Model();
                $listaAtendimentos = $model->selectRaw($query);
                
                if (!empty($listaAtendimentos))
                {
                    $listaResultados = [];

                    foreach ($listaAtendimentos as $index => $item)
                    {
                        if (in_array($item["cod_func"], array_keys($listaResultados)))
                        {
                            $listaResultados[$item["cod_func"]]["atendimentos"][] = $item;
                        }
                        else 
                        {
                            $listaResultados[$item["cod_func"]]["codigo"] = $item["cod_func"];
                            $listaResultados[$item["cod_func"]]["nome"] = $item["tecnico"];
                            $listaResultados[$item["cod_func"]]["atendimentos"] = [$item];
                        }
                    }

                    $listaAtendimentos = $listaResultados;
                }

                $dados['atendimentos'] = $listaAtendimentos;

                $this->view('templateRelatorio/atendimento/atendimentoPorTecnicoDetalhado', $dados);
            }
            else if ($filtro['tipoRelatorio'] == 'carteirizacaoPorTecnico')
            {
                $where = "cli.codigo > 0 AND cli.codigoConsultorTecnico IS NOT NULL AND cli.status = 1 AND f.status = 1";

                if ($tecnicos != '')
                {
                    $where .= " AND f.codigo in({$tecnicos})";
                }
                
                if ($filtro['estado'] != -1)
                {
                    $where .= " AND uf.codigo = {$filtro['estado']}";
                    
                    if ($cidades != '')
                    {
                        $where .= " AND cid.codigo in({$cidades})";
                    }
                }

                if ($filtro['ordenamento'] == 1)
                {
                    $ordem = 'quantidade ASC';
                }
                else if ($filtro['ordenamento'] == 2)
                {
                    $ordem = 'quantidade DESC';
                }

                $query = "SELECT 
                    f.codigo AS cod_func,
                    f.nome AS tecnico,
                    cli.codigo AS cod_cliente,
                    cli.nome AS cliente,
                    cli.endereco,
                    cli.bairro,
                    cli.fone,
                    cid.nome AS cidade,
                    uf.sigla,
                    (SELECT count(1) FROM cliente cli INNER JOIN cidade cid ON cli.cidade_codigo = cid.codigo INNER JOIN uf ON cid.codigo_uf = uf.codigo WHERE {$where} AND cli.codigoConsultorTecnico = f.codigo GROUP BY f.codigo) quantidade
                    FROM cliente cli
                    INNER JOIN funcionario f ON cli.codigoConsultorTecnico = f.codigo
                    INNER JOIN cidade cid ON cli.cidade_codigo = cid.codigo
                    INNER JOIN uf ON cid.codigo_uf = uf.codigo
                    WHERE {$where}
                    GROUP BY cli.codigo
                    ORDER BY {$ordem}, f.nome ASC, cli.nome ASC
                ";

                $model = new Model();
                $listaAtendimentos = $model->selectRaw($query);
                $dados['atendimentos'] = $listaAtendimentos;

                $this->view('templateRelatorio/atendimento/carteirizacaoPorTecnico', $dados);
            }
            else if ($filtro['tipoRelatorio'] == 'clienteNaoAtendidoPeriodo')
            {
                $query = "SELECT cli.codigo AS cod_cliente, cli.nome AS cliente, cli.endereco, cli.bairro, cli.fone, cid.nome AS cidade, uf.sigla
                    FROM cliente cli
                    INNER JOIN pessoa ON pessoa.token_entidade = cli.token
                    INNER JOIN cidade cid ON cli.cidade_codigo = cid.codigo
                    INNER JOIN uf ON cid.codigo_uf = uf.codigo    
                    WHERE cli.status = 1 AND cli.representante_codigo = " . $_SESSION['dataEntidade'][0]['codigoEntidade'] . "
                    GROUP BY cli.codigo;
                ";

                $model = new Model();   
                $listaClientes = $model->selectRaw($query);

                $query = "SELECT pessoa.codigo_entidade FROM atendimento 
                    INNER JOIN pessoa ON pessoa.codigo = atendimento.cod_pessoa_entidade_sol
                    WHERE atendimento.cod_pessoa_entidade_sol = pessoa.codigo AND DATE(atendimento.data_fim) BETWEEN '{$dataInicial}' AND '{$dataFinal}'
                ";

                $model = new Model();   
                $listaAtendimentos = $model->selectRaw($query);

                if (!empty($listaAtendimentos))
                {
                    $listaAtendimentos = array_column($listaAtendimentos, "codigo_entidade");

                    $listaClientes = array_filter($listaClientes, function ($item) use ($listaAtendimentos)
                    {
                        if (!in_array($item["cod_cliente"], $listaAtendimentos))
                        {
                            return $item;
                        }
                    });
                }

                $dados['listaClientes'] = $listaClientes;

                $this->view('templateRelatorio/atendimento/clienteNaoAtendidoPeriodo', $dados);
            }
            else if ($filtro['tipoRelatorio'] == 'atendimentosDoCliente')
            {
                $empresa = $this->descriptografaParametro($filtro['empresa']);
                $where = "date(a.data_fim) BETWEEN '{$dataInicial}' AND '{$dataFinal}' AND a.cod_pessoa_entidade_sol = {$empresa} AND a.cod_pessoa_entidade_atend=" . $_SESSION['dataEntidade'][0]['codigoPessoaEmpresa'];

                if ($departamentos != '')
                {
                    $where .= " and a.cod_departamento in({$departamentos}) ";
                }

                $query = "SELECT t.codigo, t.nome as tipoAtendimento, count(a.codigo) as qtd, c.nome as cliente, c.cnpjCpf FROM atendimento a
                    inner join tipoAtendimento t on a.cod_tipo_atendimento = t.codigo
                    inner join pessoa p on a.cod_pessoa_entidade_sol = p.codigo
                    inner join funcionario f on a.cod_funcionario = f.codigo
                    inner join cliente c on p.codigo_entidade = c.codigo and p.tipo_entidade = 2
                    where {$where}
                    group by t.codigo
                    order by qtd desc
                ";

                $model = new Model();
                $dados['atendimentos'] = $model->selectRaw($query);

                $this->view('templateRelatorio/atendimento/atendimentosDoCliente', $dados);
            }
        }
        else
        {
            $this->view('atendimento/relatorios', $dados);
        }
    }

    public function getFuncionarioDepartamento()
    {
        $relFuncDept = new relFuncionarioDepartamentoModel();
        $listaFuncDept = $relFuncDept->consultaRelFuncDept(null, null, null, null, 'relFuncDept.codigo_departamento =' . $this->descriptografaParametro($this->GetParam('id')), 'AND funcionario.codigo != 1 AND funcionario.status = 1 AND departamento.cod_pessoa_entidade = ' . $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"], 'funcionario.nome ASC', null);

        if (count($listaFuncDept) > 0)
        {
            $codigoZerado = $this->criptografaParametro(-1);
            $resultado[] = ["codigo" => $codigoZerado, "nome" => "Não selecionado"];

            foreach ($listaFuncDept as $itemDepartamento)
            {
                $resultado[] = ['codigo' => $this->criptografaParametro($itemDepartamento['codigo']), 'nome' => $itemDepartamento['nome']];
            }
        }
        else
        {
            $resultado[] = ["codigo" => '', "nome" => "Não selecionado"];
        }

        echo json_encode($resultado);
    }

    public function getTipoAtendimento()
    {
        $tipoAtendimento = new tipoAtendimentoModel();
        $listaTipoAtendimento = $tipoAtendimento->consultaTipoAtendimentoPorDepartamento(null, null, null, null, 'tipoAtendimento.status = 1', 'and tipoAtendimento.cod_pessoa_entidade =' . $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"] . ' and relAtendDept.codigo_departamento =' . $this->descriptografaParametro($this->getParam('id')), 'tipoAtendimento.nome ASC', null);

        foreach ($listaTipoAtendimento as $itemTipoAtendimento)
        {
            $resultado[] = ['codigo' => $this->criptografaParametro($itemTipoAtendimento['codigo']), 'nome' => $itemTipoAtendimento['nome']];
        }

        echo json_encode($resultado);
    }

    public function selectUnidade()
    {
        try
        {

            $model = new Model();
            $where = "p.codigo > 0 and unidade.status = 1";
            $resultado = $model->read(
                null,
                ["p.codigo" => "", "unidade.nome" => ""],
                "unidade",
                "inner join pessoa p on (p.codigo_entidade = unidade.codigo and p.tipo_entidade = 1)",
                $where
            );

            echo json_encode($resultado);
        }
        catch (Exception $e)
        {

            echo json_encode([]);
        }
    }

    public function tipoAtendimento()
    {
        try
        {

            $codigoEntidade = $this->GetParam('codigoEntidade');

            $model = new Model();
            $where = "tipoAtendimento.codigo > 0 and tipoAtendimento.status = 1";

            if ($codigoEntidade > 0)
            {
                $where .= " and tipoAtendimento.cod_pessoa_entidade = {$codigoEntidade}";
            }

            $resultado = $model->read(
                null,
                ["tipoAtendimento.codigo" => "", "tipoAtendimento.nome" => ""],
                "tipoAtendimento",
                'inner join relAtendDept on relAtendDept.cod_tipo_atendimento = tipoAtendimento.codigo',
                $where,
                'group by tipoAtendimento.codigo'
            );

            echo json_encode($resultado);
        }
        catch (Exception $e)
        {

            echo json_encode([]);
        }
    }

    public function departamento()
    {
        try
        {

            $codigoEntidade = $this->GetParam('codigoEntidade');

            $model = new Model();
            $where = "codigo > 0 and status = 1";

            if ($codigoEntidade > 0)
            {
                $where .= " and cod_pessoa_entidade = {$codigoEntidade}";
            }

            $resultado = $model->read(null, ["codigo" => "", "nome" => ""], "departamento", null, $where);

            echo json_encode($resultado);
        }
        catch (Exception $e)
        {

            echo json_encode([]);
        }
    }

    public function funcionario()
    {
        $resultado = [];
        $codigoDepartamento = $this->GetParam('codigoDepartamento');

        if ($codigoDepartamento > 0)
        {
            $relFuncDept = new relFuncionarioDepartamentoModel();
            $listaFuncDept = $relFuncDept->consultaRelFuncDept(null, null, null, null, 'relFuncDept.codigo_departamento =' . $codigoDepartamento, 'AND funcionario.codigo != 1 AND funcionario.status = 1 AND departamento.cod_pessoa_entidade = ' . $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"], 'funcionario.nome ASC', null);

            if (count($listaFuncDept) > 0)
            {
                foreach ($listaFuncDept as $itemDepartamento)
                {
                    $resultado[] = ['codigo' => $itemDepartamento['codigo'], 'nome' => $itemDepartamento['nome']];
                }
            }
            else
            {
                $resultado[] = ['codigo' => '', 'nome' => 'Selecione'];
            }

        }
        
        echo json_encode($resultado);
    }

    public function alterarClienteAtendimento()
    {
        $protocolo = $this->GetParam("osnumero");
        $cnpjCliente = $this->descriptografaParametro($this->GetParam("oscliente"));
        $tokenClienteNovo = $this->GetParam("token");

        $url = "/atendimento/buscaEntidade/" . date('Y') . "/53/cliente/" . $this->criptografaParametro($cnpjCliente) . "/os/" . $this->criptografaParametro($protocolo);
        $msg = "Cliente não localizado, por favor tente novamente.";

        $clienteModel = new clienteModel();
        $lista = $clienteModel->read(null, ["pessoa.codigo" => "", "cliente.cnpjCpf" => "", "cliente.token" => ""], null, "INNER JOIN pessoa ON pessoa.token_entidade = cliente.token", "cliente.token = '{$tokenClienteNovo}'");
        
        if (!empty($lista))
        {
            $lista = $lista[0];
            $conversor = new conversaoHelper();
            
            if ($conversor->soNumero($cnpjCliente) != $conversor->soNumero($lista["cnpjCpf"]))
            {
                try 
                {
                    $atendimentoModel = new atendimentoModel();
                    $codigoAtendimento = $atendimentoModel->read(null, ["codigo" => ""], null, null, "protocolo = {$protocolo}");
                    $atendimentoModel->update(null, ["cod_pessoa_entidade_sol" => $lista["codigo"]], "codigo = {$codigoAtendimento[0]['codigo']} AND protocolo = {$protocolo}");
            
                    $msg = "OS alterada com sucesso, atendimento registrado para novo cliente.";
                    $url = "/atendimento/detalheAtendimento/" . date('Y') . "/53/id/" . $this->criptografaParametro($codigoAtendimento[0]['codigo']) . "/empresa/" . $this->criptografaParametro($lista["cnpjCpf"]) . "/view/1";
                }
                catch(Exception $e)
                {}
            }
        }

        $url .= "/msg/" . $this->criptografaParametro($msg);
        header("Location: {$url}");
    }

    public function dashboard()
    {
        $this->VerificaAcao(1);
        $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);
        $filtroAnoBase = empty($filtro["anoBase"]) ? date("Y") : $filtro["anoBase"];
        $filtroMesBase = empty($filtro["mesBase"]) ? date("m") : $filtro["mesBase"];
        $filtro["periodoInicio"] = date("01/01/{$filtroAnoBase}");
        $filtro["periodoFinal"] = date("31/12/{$filtroAnoBase}");
        $whereAtendimento = "date(atendimento.data_inicio) between '{$filtroAnoBase}-01-01' AND '{$filtroAnoBase}-12-31'";

        if (!empty($filtroMesBase) && $filtroMesBase != "-1")
        {
            if ($filtroMesBase < 10)
            {
                $filtroMesBase = "0{$filtroMesBase}";
                $filtro["periodoInicio"] = date("01/{$filtroMesBase}/{$filtroAnoBase}");
                $filtro["periodoFinal"] = date("31/{$filtroMesBase}/{$filtroAnoBase}");
                $whereAtendimento = "date(atendimento.data_inicio) between '{$filtroAnoBase}-{$filtroMesBase}-01' AND '{$filtroAnoBase}-{$filtroMesBase}-31'";
            }
            else 
            {
                $filtro["periodoInicio"] = date("01/{$filtroMesBase}/{$filtroAnoBase}");
                $filtro["periodoFinal"] = date("31/{$filtroMesBase}/{$filtroAnoBase}");
                $whereAtendimento = "date(atendimento.data_inicio) between '{$filtroAnoBase}-{$filtroMesBase}-01' AND '{$filtroAnoBase}-{$filtroMesBase}-31'";
            }
        }
       
        $filtroBusca = [
            "periodoInicio" => $filtro["periodoInicio"],
            "periodoFinal" => $filtro["periodoFinal"]
        ];

        $filtrosPesquisa = $this->filtros($filtroBusca);
        $where = $filtrosPesquisa["where"];

        if (empty($filtro["codigo_status"]))
        {
            $where .= " AND atendimento.codigo_status in (22, 23, 24, 25, 26, 27, 28)";
        }
        else 
        {
            $where .= " AND atendimento.codigo_status in ({$filtro['codigo_status']})";
        }

        $atendimentoModel = new atendimentoModel();
        $listaAtendimentoGeral = $atendimentoModel->consultaAtendimentoGeralDashboard($where);
        $dados["listaAtendimentos"] = $listaAtendimentoGeral;

        $tipoAtendimentoModel = new tipoAtendimentoModel();
        $listaTipoAtendimento = $tipoAtendimentoModel->consultaTotalizadorTipoAtendimentoPeriodo($whereAtendimento);
        $dados["listaTipoAtendimento"] = $listaTipoAtendimento;

        $funcionarioModel = new funcionarioModel();
        $listaTecnicoAtendimento = $funcionarioModel->consultaTotalizadorAtendimentoPorTecnicoPeriodo($whereAtendimento);
        $dados["listaTecnicoAtendimento"] = $listaTecnicoAtendimento;
        
        $this->view("atendimento/dashboard", $dados);
    }

    public function consultaAtendimentos()
    {
        $this->VerificaAcao(1);

        $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);
        $filtroAnoBase = empty($filtro["anoBase"]) ? date("Y") : $filtro["anoBase"];
        $filtroMesBase = empty($filtro["mesBase"]) ? date("m") : $filtro["mesBase"];

        if ($filtro["mesBase"] == '-1')
        {
            $filtroMesBase = "01";
        }

        $filtro["periodoInicio"] = date("{$filtroAnoBase}-{$filtroMesBase}-01");
        
        if ($filtro["mesBase"] == '-1')
        {
            $filtroMesBase = "12";
        }

        $filtro["periodoFinal"] = date("{$filtroAnoBase}-{$filtroMesBase}-31");
        $where = "date(atendimento.data_inicio) between '{$filtro["periodoInicio"]}' AND '{$filtro["periodoFinal"]}' AND atendimento.codigo_status in(22, 24, 25, 26)";

        $atendimentoModel = new atendimentoModel();
        $lista = $atendimentoModel->consultaAtendimentoPeriodoRelatorio($where);

        header("Content-Type: application/json");
        echo json_encode($lista);
    }

    public function alterarPrevisaoInicioAtendimento()
    {
        if (empty($_POST["codigo"]) || empty($_POST["data_previsao_inicio"]))
        {
            $result = array(
                "tipo" => 1,
                "modal" => true,
                "titulo" => "Atenção",
                "descricao" => "O campo data está vazio",
                "desktop" => false,
                "tipoMsg" => "erro",
                "ocultarAuto" => true,
                "tempoDuracao" => 5000,
                "redirecionamento" => null,
                "btnClose" => null,
                "irPara" => null
            );

            $this->setAlertMsg($result);
            echo(json_encode($result));
            exit;
        }

        try 
        {
            $atendimentoModel = new atendimentoModel();
            $atendimentoModel->update(null, ["data_previsao_inicio" => $this->converteData->ConvDate($_POST['data_previsao_inicio']) . " " . date("H:i:s")], "codigo = " . $this->descriptografaParametro($_POST["codigo"]));
            $result = array(
                "tipo" => 1,
                "modal" => true,
                "titulo" => "Sucesso",
                "descricao" => "Data prevista para início do atendimento atualizada",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => true,
                "tempoDuracao" => 5000,
                "redirecionamento" => null,
                "btnClose" => null,
                "irPara" => $_SERVER["HTTP_REFERER"]
            );

            $this->setAlertMsg($result);
            echo(json_encode($result));
            exit;
        }
        catch (Exception $e)
        {
            $result = array(
                "tipo" => 1,
                "modal" => true,
                "titulo" => "Atenção",
                "descricao" => "Falha ao tentar alterar previsão de início do atendimento",
                "desktop" => false,
                "tipoMsg" => "erro",
                "ocultarAuto" => true,
                "tempoDuracao" => 5000,
                "redirecionamento" => null,
                "btnClose" => null,
                "irPara" => null
            );

            $this->setAlertMsg($result);
            echo(json_encode($result));
            exit;
        }
    }
}
