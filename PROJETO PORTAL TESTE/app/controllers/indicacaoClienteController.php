<?php

class indicacaoCliente extends Controller
{
    public function index_Action()
    {
        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
        { //se o usuário for do tipo MASTER visualiza tudo.

            $where = "prospect.codigo_entidade_indicador != 0 AND prospect.codigo_unidade != 0";
        }
        else
        {
            $where = 'prospect.codigo_entidade_indicador != 0 AND prospect.codigo_unidade != 0 AND prospect.codigo_entidade_indicador =' . $_SESSION['dataEntidade'][0]['codigoEntidade'] . ' AND prospect.tipo_entidade_indicador =' . $_SESSION['userData']['tipo_entidade']; //só é feito a consulta se a entidade logada for parceiro e só retorna as indicações do mesmo
        }

        //definir se vai continuar mostrando as atualizações mesmo q o prospect tenha mais de um pedido
        $db = new prospectModel();
        $listaIndicacao = $db->consultaIndicacao(null, null, null, null, $where, ' and prospect.status != 2 and prospect.codigo_entidade_indicador != ""', 'prospect.codigo DESC', 30);

        $dados['listaIndicados'] = $listaIndicacao;

        $this->view('dataindicacaoCliente', $dados);
    }

    public function listaImportacaoExcel()
    {
        $this->VerificaAcao(83);
        $dbprospect = new prospectModel();
        $unidade = new unidadeModel();
        $estado = new estadoModel();

        $listaEstados = $estado->consultaEstado(null, null, null, null, null, null, null, null);

        $filtroBusca = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $whereUnidade = 'codigo != 0 and status = 1';
        $listaUnidade = $unidade->consultaUnidade(null, null, null, null, $whereUnidade, null, null, null);

        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
        { //se o usuário for do tipo MASTER visualiza tudo.

            $where = "prospect.codigo_unidade = 0";
        }
        else
        {
            $where = 'prospect.codigo_unidade = 0 AND prospect.codigo_entidade_indicador =' . $_SESSION['dataEntidade'][0]['codigoEntidade'] . ' and prospect.tipo_entidade_indicador =' . $_SESSION['userData']['tipo_entidade']; //só é feito a consulta se a entidade logada for parceiro e só retorna as indicações do mesmo
        }

        if ($filtroBusca['estado_consulta'] != '')
        {
            $where .= " and uf.codigo = " . intval($filtroBusca['estado_consulta']);
        }

        if ($filtroBusca['cidade_consulta'] != '')
        {
            $where .= "  and cidade.codigo = " . intval($filtroBusca['cidade_consulta']);
        }

        if ($filtroBusca['bairro_consulta'] != '')
        {
            $caracteres = explode(' ', $filtroBusca['bairro_consulta']);
            $whereFTemp = '';

            foreach ($caracteres as $caractere)
            {
                $whereFTemp[] = "(prospect.bairro LIKE '%" . addslashes($caractere) . "%')";
            }

            $where .= " and (" . implode(' or ', $whereFTemp) . ")";
        }

        if ($filtroBusca['datacad_consulta_de'] != '' && $filtroBusca['datacad_consulta_ate'] != '')
        {
            $where .= " and date(prospect.data_cad) >= '{$this->converteData->ConvDate($filtroBusca['datacad_consulta_de'])}' AND date(prospect.data_cad) <= '{$this->converteData->ConvDate($filtroBusca['datacad_consulta_ate'])}'";
        }

        //definir se vai continuar mostrando as atualizações mesmo q o prospect tenha mais de um pedido
        $listaIndicacao = $dbprospect->consultaIndicacaoImportado(null, null, null, null, $where, ' and prospect.status != 2', 'prospect.codigo DESC', 30);

        $dados['listaIndicados'] = $listaIndicacao;
        $dados['listaUnidade'] = $listaUnidade;
        $dados['listaEstados'] = $listaEstados;

        $this->view('indicacaoCliente/importadorExcelDados', $dados);
    }

    public function importarExcel()
    {
        set_time_limit(0);

        $this->VerificaAcao(83);

        $dbprospect = new prospectModel();
        $dbResponsavel = new responsavelProspectModel();
        $dbProposta = new propostaModel();
        $concorrentes = new concorrentesModel();

        if (isset($_FILES['excel_import']['tmp_name']) != "")
        {
            $xlsx = new importaExcelHelper($_FILES['excel_import']['tmp_name']);
            $arquivo = $xlsx->importar();
            unset($arquivo[0]);
            foreach ($arquivo as $key => $value)
            {
                $condicao = "prospect.nome_cliente LIKE '%{$value[0]}%' AND prospect.fone LIKE '%{$value[4]}%'";

                $verificaValor = $dbprospect->consultaExisteBanco(null, null, null, null, $condicao, ' and prospect.status != 2 and prospect.codigo_entidade_indicador != ""', 'prospect.codigo DESC', null);
                if (count($verificaValor) > 0)
                {
                    unset($arquivo[$key]);
                }
                else
                {

                    //////////////////////////////////////////////////////////////////////////////////////////////////////////////
                    $whereConcorrente = "nome like '%{$value[6]}%'";
                    $retornoConcorrente = $concorrentes->read(null, null, null, null, $whereConcorrente, null, null, null);

                    $ultimoIdConcorrenteInserir = 0;

                    if (count($retornoConcorrente) < 1)
                    {
                        if (!empty($value[6]))
                        {
                            $ultimoIdConcorrente = $concorrentes->read(null, array('MAX(codigo) codigo' => ''), null, null, null, null, null, null);
                            $ultimoIdConcorrenteInserir = ($ultimoIdConcorrente[0]['codigo'] + 1);

                            $concorrentes->insert(null, [

                                "codigo" => $ultimoIdConcorrenteInserir,
                                "data_cad" => date('Y-m-d'),
                                "nome" => $value[6],
                                "codigo_regiao" => "",
                                "status" => 1,
                            ]);
                        }
                    }
                    else
                    {
                        $ultimoIdConcorrenteInserir = $retornoConcorrente[0]['codigo'];
                    }

                    $nomeResponsavel = $value[0];
                    if (!empty($value[5]))
                    {
                        $nomeResponsavel = $value[5];
                    }

                    $maxA = $dbResponsavel->read(null, array('MAX(codigo)' => ''), null, null, null, null, null, null);
                    $dbResponsavel->insert(null, array(
                        "codigo" => ($maxA[0]['MAX(codigo)'] + 1),
                        "data_cad" => $this->DataHora(),
                        "nome_responsavel" => ($nomeResponsavel),
                        "endereco_responsavel" => ($value[1]),
                        "bairro_responsavel" => ($value[2]),
                        "fone_responsavel" => ($value[4]),
                        "status" => 1,
                    ));

                    $maxProspect = $dbprospect->read(null, array('MAX(codigo)' => ''), null, null, null, null, null, null);
                    $maxProspect = $maxProspect[0]['MAX(codigo)'] + 1;

                    $dbprospect->insert(null, array(
                        "codigo" => $maxProspect,
                        "data_cad" => $this->DataHora(),
                        "data_alt" => $this->DataHora(),
                        "nome_cliente" => ($value[0]),
                        "endereco" => strip_tags($value[1]),
                        "numero" => "",
                        "cep" => "",
                        "bairro" => $value[2],
                        "fone" => $value[4],
                        "email" => "",
                        "cidade_codigo" => $this->retornaCodigoDoEstado($value[3]),
                        "observacao" => "",
                        "codigo_ramo_atividade" => "",
                        "codigo_responsavel" => ($maxA[0]['MAX(codigo)'] + 1),
                        "codigo_unidade" => 0,
                        "codigo_entidade_indicador" => 1,
                        "codigo_status" => 1,
                        "codigo_concorrente" => $ultimoIdConcorrenteInserir,
                        "codigo_vendedor" => 1,
                        "status" => 1,
                        "situacao" => 1,
                        "tipo_entidade_indicador" => ($_SESSION['userData']['tipo_entidade']),
                        "origem_indicacao" => 1,
                    ));

                    $dbProposta->insert(null, array(
                        "data_cad" => $this->DataHora(),
                        "data_alt" => date('Y-m-d') . '00:00:00',
                        "codigo_prospect" => $maxProspect,
                        "codigo_plano_pagamento" => 0,
                        "codigo_status" => 1,
                        "status" => 1,
                        "codigo_percepcao" => 1,
                    ));
                }
            }
        }

        $url = $_SERVER['HTTP_REFERER'];
        $this->setAlertMsg(retornoProcessoHelper::sucesso(null, null, $url));
    }

    public function indicarClientesSelecionados()
    {
        $this->VerificaAcao(83);
        $db = new prospectModel();
        $dbIndicRevenda = new indicacaoRevendaProspectModel();

        if (count($_POST['clienteselecionado']) > 0)
        {
            foreach ($_POST['clienteselecionado'] as $key => $value)
            {
                $db->update(
                    null,
                    array(
                        "codigo_unidade" => $_POST['unidadeSelecionada'],
                    ),
                    "codigo = " . $value
                );

                $dbIndicRevenda->insert(null, [
                    "codigoRevenda" => $_POST['unidadeSelecionada'],
                    "codigoProspect" => $value,
                    "data_cad" => date('Y-m-d'),
                ], null);
            }

            $url = $_SERVER['HTTP_REFERER'];
            $this->setAlertMsg(retornoProcessoHelper::sucesso(null, null, $url));
        }
        else
        {
            $this->setAlertMsg(retornoProcessoHelper::erro(null, "Por favor, selecione pelo menos um campo"));
        }
    }

    private function retornaCodigoDoEstado($var)
    {
        $this->VerificaAcao(83);

        $cidade = explode('/', $var);

        if (isset($cidade[1]))
        {
            $estado = new estadoModel();
            $nomeEstado = $estado->consultaEstado(null, null, null, null, "sigla = '{$cidade[1]}'", null, null, null)[0];

            $cidadeConsulta = new cidadeModel();
            $where = "nome LIKE '%{$cidade[0]}%' AND codigo_uf = {$nomeEstado['codigo']}";
            $listaCidade = $cidadeConsulta->consultaCidade(null, null, null, null, $where, null, null, null);

            return $listaCidade[0]['codigo'];
        }

        return 0;
    }

    public function novo()
    {
        $unidade = new unidadeModel();
        $listaUnidade = $unidade->consultaUnidade(
            null,
            array('unidade.codigo' => '',
                'unidade.nome' => ''),
            null,
            null,
            'unidade.codigo != 0 and unidade.codigo != 2',
            null,
            'codigo desc',
            null
        );
        $dados['listaUnidade'] = $listaUnidade;

        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        $dados['listaEstado'] = $listaEstado;

        $ramoAtividade = new ramoAtividadeModel();
        $listaRamoAtividade = $ramoAtividade->consultaRamoAtividade(null, null, null, null, null, null, 'nome ASC', null);
        $dados['listaRamoAtividade'] = $listaRamoAtividade;

        $concorrentes = new concorrentesModel();
        $listaConcorrentes = $concorrentes->consultaConcorrentes(null, null, null, null, null, null, null, null);
        $dados['listaConcorrente'] = $listaConcorrentes;

        $percepcao = new percepcaoPedidoModel();
        $listaPercepcaoPedido = $percepcao->consultaPercepcaoPedido(null, null, null, null, null, null, null, null);
        $dados['listaPercepcaoPedido'] = $listaPercepcaoPedido;

        $this->view('indicacaoClienteNovo', $dados);
    }

    public function relatorioIndicacoes()
    {
        $this->VerificaAcao(84);

        $filtroBusca = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "uf.codigo > 0";
        $ini_mes = date("Y-m-1");
        $fim_mes = date("Y-m-d");
        $IntervaloDatas = "between '{$ini_mes}' AND '{$fim_mes}' ";

        if ($filtroBusca['_de'] != "" && $filtroBusca['_ate'] != "")
        {
            $where .= " and indicacao.data_cad between '{$this->converteData->ConvDate($filtroBusca['_de'])}' AND '{$this->converteData->ConvDate($filtroBusca['_ate'])}'";
            $IntervaloDatas = "between '{$this->converteData->ConvDate($filtroBusca['_de'])}' AND '{$this->converteData->ConvDate($filtroBusca['_ate'])}'";
        }
        if ($filtroBusca['regiao'] != "")
        {
            $where .= " and uf.regiao  like '%{$filtroBusca['regiao']}%'";
        }
        if ($filtroBusca['estado'] != "")
        {
            $where .= " and uf.codigo = {$filtroBusca['estado']}";
        }
        if ($filtroBusca['cidade'] != "")
        {
            $where .= " and cidade.codigo = {$filtroBusca['cidade']}";
        }
        if ($filtroBusca['franquia'] != "")
        {
            $where .= " and unidade.codigo = {$filtroBusca['franquia']}";
        }

        $idicacaoRelatorio = new indicacaoRevendaProspectModel();
        $relatorio = $idicacaoRelatorio->relatorioIndicacao(null, null, null, null, $where, null, null, null, $IntervaloDatas);

        $data['relatorio'] = $relatorio;
        $this->view('relatorioIndicacao/relatorioIndicacao', $data);
    }

    public function gravar()
    {
        $this->VerificaAcao(2);

        if ($_POST['cliente'] == "")
        {
            echo "/Preencha o campo cliente!";
            exit;
        }
        if ($_POST['responsavel'] == "")
        {
            echo "/Preencha o campo responsável!";
            exit;
        }
        if ($_POST['estado'] == "" || $_POST['estado'] == 0)
        {
            echo "/Selecione a UF!";
            exit;
        }
        if ($_POST['cidade'] == "" || $_POST['cidade'] == 0)
        {
            echo "/Selecione uma Cidade!";
            exit;
        }
        if ($_POST['telefone'] == "")
        {
            echo "/Preencha o campo telefone!";
            exit;
        }
        else
        {
            $db = new responsavelProspectModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "nome_responsavel" => ($_POST['responsavel']),
                "status" => 1,
            ));

            $codigoResponsavel = $db->consultaResponsavelProspect(null, array('codigo' => ''), null, null, null, null, 'codigo DESC', 1);

            if ($_POST['unidade'])
            {
                if ($_POST['unidade'] == "")
                {
                    echo "/Preencha o campo unidade!";
                    exit;
                }
                else
                {
                    $unidadeInd = $_POST['unidade'];
                }
            }
            else
            {
                $unidadeInd = 1;
            }

            if ($_POST['vendedor'])
            {
                if ($_POST['vendedor'] == "")
                {
                    echo "/Preencha o campo vendedor!";
                    exit;
                }
                else
                {
                    $vendedorInd = $_POST['vendedor'];
                }
            }
            else
            {
                $vendedorInd = 3249;
            }

            $db = new prospectModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "data_alt" => $this->DataHora(),
                "nome_cliente" => ($_POST['cliente']),
                "endereco" => strip_tags($_POST['endereco']),
                "numero" => strip_tags($_POST['numero']),
                "cep" => strip_tags($_POST['cep']),
                "bairro" => strip_tags($_POST['bairro']),
                "fone" => ($_POST['telefone']),
                "email" => ($_POST['email']),
                "cidade_codigo" => ($_POST['cidade']),
                "observacao" => strip_tags($_POST['observacao']),
                "codigo_ramo_atividade" => ($_POST['ramoAtividade']),
                "codigo_responsavel" => $codigoResponsavel[0]['codigo'],
                "codigo_unidade" => $unidadeInd,
                "codigo_entidade_indicador" => ($_SESSION['dataEntidade'][0]['codigoEntidade']),
                "codigo_status" => 1,
                "codigo_concorrente" => ($_POST['concorrente']),
                "codigo_vendedor" => $vendedorInd,
                "status" => 1,
                "situacao" => 1,
                "tipo_entidade_indicador" => ($_SESSION['userData']['tipo_entidade']),
                "origem_indicacao" => 1,
            ));

            $codigoProspect = $db->consultaProspect(null, array('codigo' => ''), null, null, null, null, 'codigo DESC', 1);

            $db = new propostaModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "data_alt" => $this->DataHora(),
                "codigo_prospect" => $codigoProspect[0]['codigo'],
                "codigo_plano_pagamento" => 0,
                "codigo_status" => 1,
                "status" => 1,
                "codigo_percepcao" => $_POST['percepcao'],
            ));

            $ultPedido = new pedidoModel();
            $codigoPedido = $ultPedido->ultimoPedido(null, array('codigo' => ''), null, null, 'prospect.codigo =' . $codigoProspect[0]['codigo'], null, 'codigo DESC', 1);

            $db = new eventosProspectModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                "codigo_usuario" => $_SESSION['userData']['codigo'],
                "codigo_prospect" => $codigoProspect[0]['codigo'],
                "codigo_pedido" => $codigoPedido[0]['codigo'],
                "titulo" => "Cliente indicado",
                "descricao" => "Aguardando prospecção da revenda",
                "codigo_status" => 1,
                "data_prevista" => '',
                "tipo_evento" => 1,
                "status" => 1,
            ));

            //manda o email
            $this->enviaEmailRevenda($_SESSION['dataEntidade'][0]['nome'], $unidadeInd);

            //grava log
            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'PARCEIRO CADASTROU NOVA INDICAÇÃO DE CLIENTE: ' . $_POST['cliente']);

            echo "!1/Cadastro efetuada com sucesso!";
        }
    }

    public function editar()
    {
        $unidade = new unidadeModel();
        $listaUnidade = $unidade->consultaUnidade(
            null,
            array('unidade.codigo' => '',
                'unidade.nome' => ''),
            null,
            null,
            'unidade.codigo != 0 and unidade.codigo != 2',
            null,
            'codigo desc',
            null
        );
        $dados['listaUnidade'] = $listaUnidade;

        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        $dados['listaEstado'] = $listaEstado;

        $db = new prospectModel();
        $listaIndicacao = $db->editarIndicacao(null, null, null, null, 'prospect.codigo =' . $this->getParam('cod'), null, null, null);
        $dados['listaIndicados'] = $listaIndicacao;

        $ramoAtividade = new ramoAtividadeModel();
        $listaRamoAtividade = $ramoAtividade->consultaRamoAtividade(null, null, null, null, null, null, 'nome ASC', null);
        $dados['listaRamoAtividade'] = $listaRamoAtividade;

        $concorrentes = new concorrentesModel();
        $listaConcorrentes = $concorrentes->consultaConcorrentes(null, null, null, null, null, null, null, null);
        $dados['listaConcorrente'] = $listaConcorrentes;

        $percepcao = new percepcaoPedidoModel();
        $listaPercepcaoPedido = $percepcao->consultaPercepcaoPedido(null, null, null, null, null, null, null, null);
        $dados['listaPercepcaoPedido'] = $listaPercepcaoPedido;

        $this->view('indicacaoClienteAlt', $dados);
    }

    public function alterar()
    {
        $this->VerificaAcao(3);

        if ($_POST['cliente'] == "")
        {
            echo "/Preencha o campo cliente!";
            exit;
        }

        if ($_POST['responsavel'] == "")
        {
            echo "/Preencha o campo responsável!";
            exit;
        }

        if ($_POST['estado'] == "" || $_POST['estado'] == 0)
        {
            echo "/Selecione a UF!";
            exit;
        }

        if ($_POST['cidade'] == "" || $_POST['cidade'] == 0)
        {
            echo "/Selecione uma Cidade!";
            exit;
        }

        if ($_POST['telefone'] == "")
        {
            echo "/Preencha o campo telefone!";
            exit;
        }
        else
        {
            $db = new responsavelProspectModel();
            $db->update(null, array(
                "data_alt" => $this->DataHora(),
                "nome_responsavel" => ($_POST['responsavel']),
            ), "codigo=" . $_POST['codResp']);

            $unidadeInd = ($_POST['unidade']) ? $_POST['unidade'] : 1;
            $vendedorInd = ($_POST['vendedor']) ? $_POST['vendedor'] : 3249;

            $db = new prospectModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "nome_cliente" => ($_POST['cliente']),
                    "fone" => ($_POST['telefone']),
                    "endereco" => strip_tags($_POST['endereco']),
                    "numero" => strip_tags($_POST['numero']),
                    "cep" => strip_tags($_POST['cep']),
                    "bairro" => strip_tags($_POST['bairro']),
                    "email" => ($_POST['email']),
                    "cidade_codigo" => ($_POST['cidade']),
                    "observacao" => strip_tags($_POST['observacao']),
                    "codigo_ramo_atividade" => ($_POST['ramoAtividade']),
                    "codigo_unidade" => $unidadeInd,
                    "codigo_status" => 1,
                    "codigo_concorrente" => ($_POST['concorrente']),
                    "codigo_vendedor" => $vendedorInd,
                ),
                "codigo=" . $this->getParam('cod')
            );

            $db = new propostaModel();
            $db->update(
                null,
                array(
                    "codigo_percepcao" => $_POST['percepcao'],
                ),
                "codigo=" . $this->getParam('pedido')
            );

            $indicador = new prospectModel();
            $tipoIndicador = $indicador->consultaProspect(
                null,
                array(
                    "prospect.codigo_entidade_indicador" => "",
                    "prospect.tipo_entidade_indicador" => "",
                ),
                null,
                null,
                'prospect.codigo =' . $this->getParam('cod'),
                null,
                null,
                null
            );

            if ($tipoIndicador[0]['tipo_entidade_indicador'] == 1)
            {
                $tipoEntidade = 'unidade';
            }
            else if ($tipoIndicador[0]['tipo_entidade_indicador'] == 2)
            {
                $tipoEntidade = 'cliente';
            }
            elseif ($tipoIndicador[0]['tipo_entidade_indicador'] == 3)
            {
                $tipoEntidade = 'contabilidade';
            }
            elseif ($tipoIndicador[0]['tipo_entidade_indicador'] == 4)
            {
                $tipoEntidade = 'parceiro';
            }

            $consultaEntidade = new Model();
            $listaconsultaEntidade = $consultaEntidade->read(
                null,
                array(
                    "" . $tipoEntidade . ".nome" => "",
                ),
                $tipoEntidade,
                null,
                '' . $tipoEntidade . '.codigo =' . $tipoIndicador[0]['codigo_entidade_indicador'],
                null,
                null,
                null
            );

            //manda o email
            $this->enviaEmailRevenda($listaconsultaEntidade[0]['nome'], $unidadeInd);

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($this->auth->userData('email'), 'ALTERAÇÃO', 'ALTEROU INFORMAÇÕES DA INDICAÇÃO DE CLIENTE: ' . $_POST['cliente']);

            echo "!2/Alteração efetuada com sucesso!";
        }
    }

    public function excluir()
    {
        $this->VerificaAcao(4);

        $db = new prospectModel();
        $db->update(null, array(
            "data_alt" => $this->DataHora(),
            "status" => 2,
        ), "codigo=" . $this->getParam('cod'));

        $db = new responsavelProspectModel();
        $db->update(null, array(
            "data_alt" => $this->DataHora(),
            "status" => 2,
        ), "codigo=" . $this->getParam('codResp'));

        $ultPedido = new pedidoModel();
        $ultPedido->delete('codigo_prospect =' . $this->getParam('cod'));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'EXCLUIR', $acao = 'DELETOU UMA INDICAÇÃO DE CLIENTE: ' . $this->getParam('cod'));

        echo "!3/Exclusão efetuada com sucesso!";
    }

    private function enviaEmailRevenda($nomeParceiro, $codigoRevenda)
    {
        //consultar dados da unidade
        $unidade = new unidadeModel();
        $listaUnidade = $unidade->consultaUnidade(
            null,
            array('unidade.nome' => '',
                'unidade.email' => '',
                'unidade.celular' => ''),
            null,
            null,
            'unidade.codigo =' . $codigoRevenda,
            null,
            null,
            null
        );

        //consulta mensagem que ta no arquivo webconfig.json
        $notifica = model::configuracao()['msgNovaIndicacaoProspect'];

        //altera as variaveis da mensagem com os dados da revenda e do parceiro
        $parametrosConteudo = array(
            'RnomeRevendaR' => $listaUnidade[0]['nome'],
            'RnomeParceiroR' => $nomeParceiro,
        );

        $conteudoPronto = str_replace(array_keys($parametrosConteudo), array_values($parametrosConteudo), $notifica);

        //verifica se ta habilitado a opção de mandar email ou sms de notficacao
        if ($notifica['enviarEmail'] == true)
        {
            $emailEnvia = array($listaUnidade[0]['email']);
        }
        else
        {
            $emailEnvia = null;
        }

        if ($notifica['enviarSms'] == true)
        {
            $celularEnvia = array($listaUnidade[0]['celular']);
        }
        else
        {
            $celularEnvia = null;
        }

        //chama o helper de mandar email
        $email = new notificacaoHelper();
        $email->enviar(
            1,
            $notifica['assunto'],
            $conteudoPronto['titulo'],
            $conteudoPronto['msgEmail'],
            $conteudoPronto['msgSms'],
            $emailEnvia,
            $celularEnvia,
            null,
            null
        );
    }
}
