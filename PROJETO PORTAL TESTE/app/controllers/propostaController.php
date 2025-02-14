<?php

// ini_set('display_startup_errors', 1); ini_set('display_errors', 1); error_reporting(1);

class proposta extends Controller
{
    public $msgValidaPreco;

    public function index_Action()
    {
        $this->verificaEntidade(1);
        $this->VerificaAcao(1);

        $codigoUsuario = $this->auth->userData('codigo');

        if ($this->auth->userData('tipo_usuario') <= 2)
        {
            if ($this->getParam('tipo'))
            {
                $condicaoEntidade = ' and unidade.codigo =' . $this->getParam('tipo');
            }
            else
            {
                $condicaoEntidade = null;
                $codigoUsuario = null;
            }
        }
        else
        {
            if ($this->VerificaAction(27) == true)
            {
                $condicaoUsuario = null;
            }
            else
            {
                $condicaoUsuario = ' and usuario.codigo =' . $codigoUsuario;
            }

            if ($this->auth->userData('tipo_entidade') == 1)
            {
                $condicaoEntidade = ' and unidade.codigo =' . $this->IdEntidade() . ' and usuario.tipo_entidade =' . $this->TipoEntidade() . $condicaoUsuario;
            }

            if ($this->auth->userData('tipo_entidade') == 2)
            {
                $condicaoEntidade = ' and unidade.codigo =' . $this->IdEntidade() . ' and usuario.tipo_entidade =' . $this->TipoEntidade() . $condicaoUsuario;
            }

            if ($this->auth->userData('tipo_entidade') == 3)
            {
                $condicaoEntidade = ' and unidade.codigo =' . $this->IdEntidade() . ' and usuario.tipo_entidade =' . $this->TipoEntidade() . $condicaoUsuario;
            }

            if ($this->auth->userData('tipo_entidade') == 4)
            {
                $condicaoEntidade = ' and unidade.codigo =' . $this->IdEntidade() . ' and usuario.tipo_entidade =' . $this->TipoEntidade() . $condicaoUsuario;
            }
        }

        $condicional = 'pedido.codigo_status > 3 and pedido.codigo_status < 7 ' . $condicaoEntidade;

        $proposta = new propostaModel();
        $listaProposta = $proposta->consultaProposta(null, null, null, null, $condicional, ' and year(pedido.data_cad) in(' . (date('Y') - 1) . ', ' . (date('Y')) . ')', 'pedido.codigo DESC', null);

        $dados['listaProposta'] = $this->queryUnique($listaProposta, 'codigo');

        $unidade = new unidadeModel();
        $listaUnidade = $unidade->consultaUnidade(null, null, null, null, 'unidade.status = 1', 'and unidade.codigo != 0', null, null);
        $dados['listaUnidade'] = $listaUnidade;

        $this->view('dataProposta', $dados);
    }

    public function novo()
    {
        $this->VerificaAcao(1);

        if ($_SESSION['userData']['codigo'] != $this->getParam('user') && $this->VerificaAction(27) == false)
        {
            header("Location: /prospects/index/" . date('Y') . "/24/ac/2/msg/Usuário não tem permissão para criar proposta nesse prospect!/status/0");
            exit;
        }

        $prospect = new prospectModel();
        $listaProspect = $prospect->consultaIndicacaoFormulario(null, null, null, null, 'prospect.codigo =' . $this->getParam('cod'), ' and pedido.codigo =' . $this->getParam('codPedido'), null, null);
        $dados['listaProspect'] = $listaProspect;

        $planoPagamento = new planoPagamentoModel();
        $listaPlanoPagamento = $planoPagamento->consultaPlanoPagamento(null, null, null, null, 'planoPagamento.status = 1', 'and planoPagamento.codigo_entidade =' . $this->IdEntidade() . ' and planoPagamento.tipo_entidade =' . $this->TipoEntidade(), null, null);
        $dados['listaPlanoPagamento'] = $listaPlanoPagamento;

        if ($this->getParam('planP'))
        {
            $listaPlanoPagamentoAtual = $planoPagamento->consultaPlanoPagamento(null, null, null, null, 'planoPagamento.codigo = ' . $this->getParam('planP'), 'and planoPagamento.status = 1 and planoPagamento.codigo_entidade =' . $this->IdEntidade() . ' and planoPagamento.tipo_entidade =' . $this->TipoEntidade(), null, null);
            $dados['listaPlanoPagamentoAtual'] = $listaPlanoPagamentoAtual;

            $planoPagamentoPersonalizado = new planoPagamentoPersonalizadoModel();
            $listaPlanoPagamentoPersonalizado = $planoPagamentoPersonalizado->consultaPlanoPagamentoPersonalizado(null, null, null, null, 'planoPagamentoPersonalizado.codigo_pedido =' . $this->GetParam('codPedido'), ' AND planoPagamentoPersonalizado.codigo_plano_pagamento =' . $this->GetParam('planP') . ' AND planoPagamentoPersonalizado.status = 1', 'planoPagamentoPersonalizado.numero_parcela ASC', null);
            $dados['listaPlanoPagamentoPersonalizado'] = $listaPlanoPagamentoPersonalizado;
        }

        $formaPagamento = new formaPagamentoModel();
        $listaFormaPagamento = $formaPagamento->consultaFormaPagamento(null, null, null, null, 'formaPagamento.status = 1', null, null, null);
        $dados['listaFormaPagamento'] = $listaFormaPagamento;

        $aplicativo = new aplicativoModel();
        $listaAplicativo = $aplicativo->consultaAplicativoVendaNew(null, null, null, null, 'aplicativo.ativo = 1 and aplicativo.comercial = 1', null, null, null);
        $listaAplicativoUniq = $this->queryUnique($listaAplicativo, 'aplicativo_token');
        $dados['listaAplicativo'] = $listaAplicativoUniq;

        $percepcao = new percepcaoPedidoModel();
        $listaPercepcaoPedido = $percepcao->consultaPercepcaoPedido(null, null, null, null, null, null, null, null);
        $dados['listaPercepcaoPedido'] = $listaPercepcaoPedido;

        $configuracao = new configuracaoSistemaModel();
        $listaConfiguracao = $configuracao->consultaConfiguracaoSistema(null, null, null, null, null, null, null, null);
        $dados['listaconfiguracao'] = $listaConfiguracao;

        if (!isset($_SESSION['treinamento'][$this->GetParam('codPedido')]['horasTreinamentoDiario']))
        {
            $_SESSION['treinamento'][$this->GetParam('codPedido')]['horasTreinamentoDiario'] = 5;
        }

        if (!isset($_SESSION['treinamento'][$this->GetParam('codPedido')]['horasTreinamentoTotal']))
        {
            $_SESSION['treinamento'][$this->GetParam('codPedido')]['horasTreinamentoTotal'] = 15;
        }

        $this->view('propostaNova', $dados);
    }

    public function novoPedido()
    {
        $pedido = new propostaModel();
        $pedido->insert(null, array(
            "data_cad" => $this->DataHora(),
            "data_alt" => date('Y-m-d') . '00:00:00',
            "codigo_prospect" => $this->getParam('cod'),
            "codigo_plano_pagamento" => 0,
            "codigo_status" => 1,
            "status" => 1,
            "codigo_percepcao" => 1
        ));

        $codigoPedidoMax = $this->codigoMax('pedido');

        header("Location: /proposta/novo/" . date('Y') . "/25/cod/" . $this->getParam('cod') . "/codPedido/" . $codigoPedidoMax . "/user/" . $_SESSION['userData']['codigo'] . "/status/3");
    }

    public function gravar()
    {
        $validaCamposName = null;
        $validaCampos = null;

        if (in_array('', $_POST['codigoProduto']))
        {
            $validaCampos .= "/Quantidade de itens divergente";
        }

        if (empty($_POST['cliente']))
        {
            $validaCamposName .= '/cliente';
        }

        if (empty($_POST['vendedor']))
        {
            $validaCamposName .= '/vendedor';
        }

        if (empty($_POST['horasTreinamentoDiario']))
        {
            $validaCamposName .= '/horasTreinamentoDiario';
        }

        if (intval($_POST['horasTreinamentoDiario']) < 1)
        {
            $validaCampos .= "/O campo Horas de Treinamento diário, não pode ser menor que 1 (um)";
            $validaCamposName .= '/horasTreinamentoDiario';
        }

        if (empty($_POST['horasTreinamentoTotal']))
        {
            $validaCamposName .= '/horasTreinamentoTotal';
        }

        if (intval($_POST['horasTreinamentoTotal']) < 15)
        {
            $validaCampos .= "/O campo Horas de treinamento total, não pode ser menor que 15 (quinze)";
            $validaCamposName .= '/horasTreinamentoTotal';
        }

        if (!isset($_POST['appQtLicenca']))
        {
            $validaCampos .= "/A sua proposta não contém item";
        }

        if (!$this->verificaItensVendaEasyren($_POST["codigoProduto"]))
        {
            $validaCampos .= "/Não é possível adicionar outros produtos ao pedido do Easyren!";
        }

        $conversao = new conversaoHelper();
        $aplicativo = new aplicativoModel();
        $ultPedido = new pedidoModel();
        $verificarValorMenor = $ultPedido->read(null, null, null, null, "pedido.codigo = {$this->getParam('codPedido')}");

        foreach ($_POST["codigoProduto"] as $keyProd => $valorProd)
        {
            if ($_POST["codigoProduto"][$keyProd] == 'pidcVHuKvq2DHJWwvN9hs')
            {
                if (!$this->validaValorParcelasEasyren($_POST["codigoProduto"][$keyProd], $_POST["appQtLicenca"][$keyProd], $conversao->Moeda($_POST["valueTotal"][$keyProd]), $conversao->Moeda($_POST["valorAdesao"][$keyProd])) && $verificarValorMenor[0]['valorMenorTabelaPreco'] != 's' || $conversao->Moeda($_POST["valueTotal"][$keyProd]) <= 0)
                {
                    $validaCampos .= $this->msgValidaPreco;
                    $validaCamposName .= '/planoPagamento';
                }
            }
            else
            {
                $validaTabelaPrecoKit = "codigo > 0 and tipoAplicativo = 1 and ativo = true and status = 1 and token = '" . $_POST["codigoProduto"][$keyProd] . "'";
                $resultadoApp = $aplicativo->consultaAplicativoApp(null, null, null, null, $validaTabelaPrecoKit, null, null, null);

                if (count($resultadoApp) > 0 && $resultadoApp[0]['kit'] == 'sim')
                {
                    $precos = $aplicativo->tabelaDePreco(null, null, null, null, "aplicativo.token='{$_POST[codigoProduto][$keyProd]}' and precoProduto.quantidade = {$_POST[appQtLicenca][$keyProd]} ", null, null, null);

                    if (count($precos) < 1)
                    {
                        $validaCampos = "/A quantidade de licenças informada não está prevista na tabela de preços do KIT Informado!";
                    }

                    foreach ($precos as $preco)
                    {
                        $postValorMensalidade = $conversao->Moeda($_POST["valueTotal"][$keyProd]);

                        if (
                            $preco['quantidade'] == $_POST["appQtLicenca"][$keyProd] &&
                            $postValorMensalidade < $preco['valor'] &&
                            $verificarValorMenor[0]['valorMenorTabelaPreco'] != 's' ||
                            $postValorMensalidade <= 0
                        )
                        {
                            $validaCampos = "/O valor da mensalidade do KIT informado não pode ser inferior ao estipulado na tabela de preços ou zerados!";
                        }
                    }
                }
            }
        }

        foreach ($_POST["codigoProduto"] as $keyProdV => $valorProdV)
        {
            if (in_array(0, $_POST["appQtLicenca"]))
            {
                $validaCampos .= "/O valor da Qt. Licença, não pode ser igual a '0'! ";
            }
        }

        if (!isset($_POST['planoPagamento']))
        {
            $validaCampos .= "/Selecione um plano de pagamento!";
            $validaCamposName .= '/planoPagamento';
        }

        $valorParcela = 0;

        foreach ($_POST["valorParcelaPlan"] as $valorP)
        {
            $valorParcela += $conversao->soNumero($valorP);
        }

        if ($conversao->Moeda($valorParcela) < $conversao->soNumero($conversao->Moeda($_POST['totalAdesao'])))
        {
            $validaCampos .= "/Somatória das parcelas é menor que o valor total do treinamento!";
            $validaCamposName .= '/planoPagamento';
        }

        if ($conversao->Moeda($valorParcela) > $conversao->soNumero($conversao->Moeda($_POST['totalAdesao'])))
        {
            $validaCampos .= "/Somatória das parcelas é maior que o valor total do treinamento!";
            $validaCamposName .= '/planoPagamento';
        }

        if (in_array("", $_POST['dataVencimentoPlan']))
        {
            $validaCampos .= "/A data de vencimento e obrigatória para todas as parcelas!";
            $validaCamposName .= '/dataVencimentoPlan';
        }

        if (empty($_POST['totalLicenca']))
        {
            $validaCampos .= "/Nehuma licença de aplicativo lançada!";
        }

        if (empty($_POST['totalAdesao']))
        {
            $validaCampos .= "/O valor total do treinamento está vazio!";
        }

        if (empty($_POST['totalMensalidade']))
        {
            $validaCampos .= "/O valor total da mensalidade está vazio!";
        }

        if (empty($_POST['data_previsao_fechamento']))
        {
            $validaCampos .= "/O campo previsão de fechamento está vazio!";
        }

        if (is_null($validaCampos) && !is_null($validaCamposName))
        {
            $validaCampos .= '/Campos não preechidos corretamente na "Proposta"';
        }

        if (is_null($validaCampos) && is_null($validaCamposName))
        {
            $this->VerificaAcao(2);
            $propostaAtual = $ultPedido->ultimoPedido(null, null, null, null, "pedido.codigo = {$this->getParam('codPedido')}", "AND pedido.codigo_status = 4", null, null);

            if (count($propostaAtual) > 0)
            {
                echo '/Proposta já exite no sistema!';
                exit;
            }

            // realiza a consulta para saber se ja existe alguma proposta em aberto.. se existir apenas atualiza. Senão cadastra uma nova
            $codigoPedido = $ultPedido->ultimoPedido(null, array('codigo' => ''), null, null, 'pedido.codigo_status != 14 and prospect.codigo =' . $this->getParam('cod'), null, null, null);

            $configuracao = new configuracaoSistemaModel();
            $listaConfiguracao = $configuracao->consultaConfiguracaoSistema(null, null, null, null, null, null, null, null);
            $confComercial = json_decode($listaConfiguracao[1]['parametro'], true);
            $dataVencimentoConf = date('d/m/Y', strtotime("+" . $confComercial['comercial'][0]['diaVencimentoPro'] . " days"));

            $dVencimento = $this->converteData->ConvDate($dataVencimentoConf);
            $dFechamento = $this->converteData->ConvDate($_POST['data_previsao_fechamento']);
            $dataVencimentoConf = $this->converteData->comparaData($dVencimento, $dFechamento, 'date');

            $db = new propostaModel();
            $arrayDadosPedido = [
                "data_alt" => $this->DataHora(),
                "data_proposta" => $this->DataHora(),
                "data_vencimento" => $dataVencimentoConf,
                "codigo_plano_pagamento" => $_POST['planoPagamento'],
                "subtotal" => 0,
                "desconto" => 0,
                "total_licenca" => $_POST['totalLicenca'],
                "total_adesao" => $conversao->Moeda($_POST['totalAdesao']),
                "total_mensalidade" => $conversao->Moeda($_POST['totalMensalidade']),
                "total" => 0,
                "codigo_status" => 4,
                "status" => 1,
                "codigo_percepcao" => $_POST['percepcao'],
                "codigo_tipo_pedido" => 0,
                "horasTreinamentoDiario" => $_POST['horasTreinamentoDiario'],
                "horasTreinamentoTotal" => $_POST['horasTreinamentoTotal'],
                "diaVencimentoMensalidade" => $_POST['diaVencimentoMensalidade'],
                "data_previsao_fechamento" => $this->converteData->ConvDate($_POST['data_previsao_fechamento']),
            ];

            $appEasyRen = 'pidcVHuKvq2DHJWwvN9hs';
            $whereApp = "codigo > 0 and ( tipoAplicativo = 1 and codigo != 1049 ) and ativo = true and status = 1";
            $resultadoApp = $aplicativo->consultaAplicativoApp(null, null, null, null, $whereApp, null, null, null);
            $estaNoArray = false;
            $contemEasyRen = false;

            foreach ($resultadoApp as $app)
            {
                if (in_array($app['token'], $_POST["codigoProduto"]))
                {
                    $estaNoArray = true;

                    if (in_array($appEasyRen, $_POST["codigoProduto"]))
                    {
                        $contemEasyRen = true;
                    }

                    if ($app['kit'] == 'sim' && $contemEasyRen == false)
                    {
                        $whereKiT = " codigo_aplicativo = {$app['codigo']} and codigo_kit_aplicativo = 1046";
                        $resultadoKiT = $aplicativo->consultaAplicativoAppOuKit(null, null, null, null, $whereKiT, null, null, null);

                        if (count($resultadoKiT) > 0)
                        {
                            $contemEasyRen = true;
                        }
                    }
                }
            }

            if ($estaNoArray == true && $contemEasyRen == false)
            {
                echo '/Sua proposta contém aplicativos vinculados ao EasyRen, mas não tem o EasyRen';
                exit;
            }

            if ($estaNoArray == true && $contemEasyRen == true)
            {
                $arrayDadosPedido['pedidoEasyRen'] = 's';
            }
            else
            {
                if (in_array($appEasyRen, $_POST["codigoProduto"]))
                {
                    $arrayDadosPedido['pedidoEasyRen'] = 's';
                }
                else
                {
                    $arrayDadosPedido['pedidoEasyRen'] = 'n';
                }
            }

            $db->update(null, $arrayDadosPedido, "codigo=" . $codigoPedido[0]['codigo']);

            $dbItens = new itensPedidoModel();

            foreach ($_POST["codigoProduto"] as $keyProd => $valorProd)
            {
                if ($valorProd == "b5eoCWEA4Zr9ZFHOHQDF4")
                {
                    $valor_adesao = 0;
                    $total_adesao = 0;
                    $valor_mensalidade = 0;
                    $total_mensalidade = 0;
                }
                else
                {
                    $valor_adesao = $conversao->Moeda($_POST["valorAdesao"][$keyProd]);
                    $total_adesao = $conversao->Moeda($_POST["valorAdesao"][$keyProd]);
                    $valor_mensalidade = $conversao->Moeda($_POST["valorMensalidade"][$keyProd]);
                    $total_mensalidade = ($conversao->Moeda($_POST["valorMensalidade"][$keyProd]) * $_POST["appQtLicenca"][$keyProd]);
                }

                $dbItens->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "data_alt" => "",
                    "codigo_pedido" => $codigoPedido[0]['codigo'],
                    "codigo_produto" => $_POST["codigoProduto"][$keyProd],
                    "dia_vencimento" => $_POST['diaVencimentoMensalidade'],
                    "qt_licenca" => $_POST["appQtLicenca"][$keyProd],
                    "valor_adesao" => $valor_adesao,
                    "total_adesao" => $total_adesao,
                    "valor_mensalidade" => $valor_mensalidade,
                    "total_mensalidade" => $total_mensalidade,
                    "status" => 1
                ));
            }

            if (isset($_SESSION['carrinhoPP'][$this->getParam("codPedido")]))
            {
                $dbPP = new planoPagamentoPersonalizadoModel();

                foreach ($_POST["valorParcelaPlan"] as $keyParPlan => $valorParPlan)
                {
                    $dbPP->insert(
                        null,
                        array(
                            "data_cad" => $this->DataHora(),
                            "data_alt" => "",
                            "codigo_pedido" => $this->getParam("codPedido"),
                            "numero_parcela" => $_SESSION['carrinhoPP'][$this->getParam("codPedido")][$keyParPlan]["numero_parcela"],
                            "codigo_plano_pagamento" => $_SESSION['carrinhoPP'][$this->getParam("codPedido")][$keyParPlan]["codigo_plano_pagamento"],
                            "codigo_forma_pagamento" => $_SESSION['carrinhoPP'][$this->getParam("codPedido")][$keyParPlan]["codigo_forma_pagamento"],
                            "data_vencimento" => $this->converteData->ConvDate($_POST["dataVencimentoPlan"][$keyParPlan]),
                            "valor" => $conversao->Moeda($_POST["valorParcelaPlan"][$keyParPlan]),
                            "status" => 1
                        )
                    );
                }
            }

            //** Limpa o carrinho session
            unset($_SESSION['carrinho']);
            unset($_SESSION['carrinhoPP']);

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVA PROPOSTA PARA PROSPEC: ' . $this->getParam('cod'));

            //** mudar o status para proposta gerada
            $db = new eventosProspectModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                "codigo_usuario" => $_SESSION['userData']['codigo'],
                "codigo_prospect" => $this->getParam('cod'),
                "codigo_pedido" => $codigoPedido[0]['codigo'],
                "titulo" => "Nova proposta gerada código: Nº " . $codigoPedido[0]['codigo'],
                "descricao" => "Após resposta do cliente favor informar se o fechamento foi positivo ou negativo",
                "codigo_status" => 4,
                "data_prevista" => '',
                "tipo_evento" => 1,
                "status" => 1
            ));

            $db = new prospectModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_status" => 4
                ),
                "codigo=" . $this->getParam('cod')
            );

            echo "!1/Cadastro efetuado com sucesso!";
        }
        else
        {
            echo "!carrinho/{$validaCampos}/content/{$validaCamposName}";
            exit;
        }
    }

    // Por enquanto este método vai ficar sem funcionamto, pois o "Venc. mensalidade*" foi comentado
    public function atulizarCamposAjax()
    {
        $codigoProspect = $this->GetParam("cod");
        $codigoPedido = $this->GetParam("codPedido");

        parse_str($_POST['formulario'], $camposAtualizar);

        $dadosAtualizarProspect = [
            "codigo_vendedor" => $camposAtualizar['vendedor'],
            "nome_cliente" => $camposAtualizar['cliente'],
        ];

        $dadosAtualizarPedido = [
            "codigo_percepcao" => $camposAtualizar['percepcao'],
            "horasTreinamentoDiario" => $camposAtualizar['horasTreinamentoDiario'],
            "horasTreinamentoTotal" => $camposAtualizar['horasTreinamentoTotal'],
            "diaVencimentoMensalidade" => $camposAtualizar['diaVencimentoMensalidade'],
        ];

        $dbPr = new prospectModel();
        $dbPr->update(null, $dadosAtualizarProspect, "codigo = {$codigoProspect}");

        $dbPe = new propostaModel();
        $dbPe->update(null, $dadosAtualizarPedido, "codigo = {$codigoPedido} and codigo_prospect = {$codigoProspect}");
    }

    public function editar()
    {
        $this->VerificaAcao(1);

        $proposta = new propostaModel();
        $listaProposta = $proposta->consultaProposta(null, null, null, null, 'pedido.codigo =' . $this->getParam('codProposta'), ' and prospect.codigo =' . $this->getParam('codProspect'), null, null);
        $dados['listaProposta'] = $this->queryUnique($listaProposta, 'codigo');

        $itensProposta = new itensPedidoModel();
        $listaItensProposta = $itensProposta->consultaItensPedidoCarrinho(null, null, null, null, 'itensPedido.codigo_pedido =' . $this->getParam('codProposta'), ' and itensPedido.status !=2', null, null);
        $dados['listaItens'] = $listaItensProposta;

        $aplicativo = new aplicativoModel();
        $listaAplicativo = $aplicativo->consultaAplicativoVendaNew(null, null, null, null, 'aplicativo.ativo = 1 and aplicativo.comercial = 1', null, null, null);
        $listaAplicativoUniq = $this->queryUnique($listaAplicativo, 'aplicativo_token');
        $dados['listaAplicativo'] = $listaAplicativoUniq;

        $planoPagamento = new planoPagamentoModel();
        $listaPlanoPagamento = $planoPagamento->consultaPlanoPagamento(null, null, null, null, 'planoPagamento.status = 1', 'and planoPagamento.codigo_entidade =' . $this->IdEntidade() . ' and planoPagamento.tipo_entidade =' . $this->TipoEntidade(), null, null);
        $dados['listaPlanoPagamento'] = $listaPlanoPagamento;

        $planoPagamentoDetalhe = new planoPagamentoDetalheModel();
        $listaPlanoPagamentoDetalhe = $planoPagamentoDetalhe->consultaPlanoPagamentoDetalhe(null, null, null, null, 'planoPagamentoDetalhe.codigo_plano_pagamento =' . $this->GetParam('codFP'), null, null, null);
        $dados['listaPlanoPagamentoDetalhe'] = $listaPlanoPagamentoDetalhe;

        $planoPagamentoPersonalizado = new planoPagamentoPersonalizadoModel();
        $listaPlanoPagamentoPersonalizado = $planoPagamentoPersonalizado->consultaPlanoPagamentoPersonalizado(null, null, null, null, 'planoPagamentoPersonalizado.codigo_pedido =' . $this->GetParam('codProposta'), ' AND planoPagamentoPersonalizado.status = 1', 'planoPagamentoPersonalizado.numero_parcela ASC', null);
        $dados['listaPlanoPagamentoPersonalizado'] = $listaPlanoPagamentoPersonalizado;

        $formaPagamento = new formaPagamentoModel();
        $listaFormaPagamento = $formaPagamento->consultaFormaPagamento(null, null, null, null, 'formaPagamento.status = 1', null, null, null);
        $dados['listaFormaPagamento'] = $listaFormaPagamento;

        $percepcao = new percepcaoPedidoModel();
        $listaPercepcaoPedido = $percepcao->consultaPercepcaoPedido(null, null, null, null, null, null, null, null);
        $dados['listaPercepcaoPedido'] = $listaPercepcaoPedido;

        $configuracao = new configuracaoSistemaModel();
        $listaConfiguracao = $configuracao->consultaConfiguracaoSistema(null, null, null, null, null, null, null, null);
        $dados['listaconfiguracao'] = $listaConfiguracao;

        //* Inicia sessão carrinhoAlt para alteração
        if (!isset($_SESSION['carrinhoAlt'][$this->getParam("codProposta")]))
        {
            foreach ($dados['listaItens'] as $valor)
            {
                $dadosCarrinhoAlt[] = array(
                    "codigo" => $valor["codigoItem"],
                    "codigoPedido" => $valor["codigo_pedido"],
                    "codigoProspect" => $this->getParam('codProspect'),
                    "codigoItem" => $valor["codigo_produto"],
                    "dataCadastro" => "",
                    "dataAlteracao" => "",
                    "quantidade" => $valor["qt_licenca"],
                    "dia_vencimento" => $valor["dia_vencimento"],
                    "adesao" => $valor["valor_adesao"],
                    "adesaoTotal" => $valor["total_adesao"],
                    "mensalidade" => $valor["valor_mensalidade"],
                    "mensalidadeTotal" => $valor["total_mensalidade"]
                );
            }

            $_SESSION['carrinhoAlt'][$this->getParam("codProposta")] = $dadosCarrinhoAlt;
        }

        //* Inicia sessão para
        if (!isset($_SESSION['carrinhoPPAlt'][$this->getParam("codProposta")]))
        {
            foreach ($dados['listaPlanoPagamentoPersonalizado'] as $valorPP)
            {
                $dadosPPAlt[] = array(
                    "codigo" => $valorPP["CodigoPlanPer"],
                    "data_cad" => "",
                    "data_alt" => "",
                    "codigo_pedido" => $valorPP["codigo_pedido"],
                    "numero_parcela" => $valorPP["numero_parcela"],
                    "codigo_plano_pagamento" => $this->getParam("codFP"),
                    "codigo_forma_pagamento" => $valorPP["codigo_forma_pagamento"],
                    "data_vencimento" => $valorPP["data_vencimento"],
                    "valor" => $valorPP["valor"],
                    "status" => $valorPP["status"]
                );
            }

            $_SESSION['carrinhoPPAlt'][$this->getParam("codProposta")] = $dadosPPAlt;
        }

        if (!isset($_SESSION['treinamento'][$this->GetParam('codProposta')]['horasTreinamentoDiario']))
        {
            $_SESSION['treinamento'][$this->GetParam('codProposta')]['horasTreinamentoDiario'] = $dados['listaProposta'][0]['horasTreinamentoDiario'];
        }

        if (!isset($_SESSION['treinamento'][$this->GetParam('codProposta')]['horasTreinamentoTotal']))
        {
            $_SESSION['treinamento'][$this->GetParam('codProposta')]['horasTreinamentoTotal'] = $dados['listaProposta'][0]['horasTreinamentoTotal'];
        }

        $this->view('propostaAlt', $dados);
    }

    public function alterar()
    {
        $this->VerificaAcao(3, true);

        $validaCamposName = null;
        $validaCampos = null;

        if (!isset($_SESSION['carrinhoAlt'][$this->getParam("cod")]))
        {
            $validaCampos .= '/Sua sessão expirou, por favor atualize a página';
        }

        //se o pedido conter os produtos easyren ou importador easy não pode permitir adicionar outros produtos
        if (!$this->verificaItensVendaEasyren(array_column($_SESSION['carrinhoAlt'][$this->getParam("cod")], 'codigoItem')))
        {
            $validaCampos .= "/Não é possível adicionar outros produtos ao pedido do Easyren!";
        }

        $conversao = new conversaoHelper();

        $aplicativo = new aplicativoModel();
        $ultPedido = new pedidoModel();
        $verificarValorMenor = $ultPedido->read(null, null, null, null, "pedido.codigo = {$this->getParam('cod')}");

        //valida os valor da mensalidade
        foreach ($_SESSION['carrinhoAlt'][$this->getParam("cod")] as $keyProd => $valorProd)
        {
            //valida apenas se o produto for easyren
            if ($valorProd['codigoItem'] == 'pidcVHuKvq2DHJWwvN9hs')
            {
                if (!$this->validaValorParcelasEasyren($valorProd['codigoItem'], $valorProd['quantidade'], $valorProd['mensalidadeTotal'], $valorProd['adesao']) && $verificarValorMenor[0]['valorMenorTabelaPreco'] != 's' || $valorProd['mensalidadeTotal'] <= 0)
                {
                    $validaCampos .= $this->msgValidaPreco;
                }
            }
            else
            {
                $validaTabelaPrecoKit = "codigo > 0 and tipoAplicativo = 1 and ativo = true and status = 1 and token = '{$valorProd['codigoItem']}'";
                $resultadoApp = $aplicativo->consultaAplicativoApp(null, null, null, null, $validaTabelaPrecoKit, null, null, null);

                if (count($resultadoApp) > 0 && $resultadoApp[0]['kit'] == 'sim')
                {
                    $precos = $aplicativo->tabelaDePreco(null, null, null, null, "aplicativo.token='{$valorProd[codigoItem]}' and precoProduto.quantidade = {$valorProd[quantidade]} ", null, null, null);

                    if (count($precos) < 1)
                    {
                        $validaCampos = "/A quantidade de licenças informada não está prevista na tabela de preços do KIT Informado!";
                    }

                    foreach ($precos as $preco)
                    {
                        $postValorMensalidade = $valorProd['mensalidadeTotal'];
                        if ($preco['quantidade'] == $valorProd['quantidade'] && $postValorMensalidade < $preco['valor'] && $verificarValorMenor[0]['valorMenorTabelaPreco'] != 's' || $postValorMensalidade <= 0)
                        {
                            $validaCampos = "/O valor da mensalidade do KIT informado não pode ser inferior ao estipulado na tabela de preços ou zerados!";
                        }
                    }
                }
            }
        }

        if ($_POST['horasTreinamentoDiario'] == "")
        {
            //$validaCamposName .= "/Preencha o campo Horas de treinamento diário!";
            $validaCamposName .= '/horasTreinamentoDiario';
        }
        elseif ($_POST['horasTreinamentoDiario'] < 1)
        {
            $validaCampos .= "/O campo Horas de Treinamento diário, não pode ser menor que 1 (um)!";
            $validaCamposName .= '/horasTreinamentoDiario';
        }

        if ($_POST['horasTreinamentoTotal'] == "")
        {
            //$validaCamposName .=  "/Preencha o campo Horas de treinamento total!";
            $validaCamposName .= '/horasTreinamentoTotal';
        }
        elseif ($_POST['horasTreinamentoTotal'] < 15)
        {
            $validaCampos .= "/O campo Horas de treinamento total, não pode ser menor que 15 (quinze)!";
            $validaCamposName .= '/horasTreinamentoTotal';
        }

        if (!isset($_POST['appQtLicenca']))
        {
            $validaCampos .= "/A sua proposta não contém item!";
        }

        if (empty($_POST['data_previsao_fechamento']))
        {
            $validaCampos .= "/O campo previsão de fechamento está vazio!";
        }

        foreach ($_POST["codigoProduto"] as $keyProdV => $valorProdV)
        {
            if (in_array(0, $_POST["appQtLicenca"]))
            {
                $validaCampos .= "/O valor da Qt. Licença, não pode ser igaul  a '0'! ";
            }
        }

        $valorParcela = 0;
        foreach ($_POST["valorParcelaPlan"] as $valorP)
        {
            $valorParcela += $conversao->soNumero($valorP);
        }

        if ($conversao->Moeda($valorParcela) < $conversao->soNumero($conversao->Moeda($_POST['totalAdesao'])))
        {
            $validaCampos .= "/Somatória das parcelas é menor que o valor total do treinamento!";
            $validaCamposName .= '/totalAdesao';
        }
        elseif ($conversao->Moeda($valorParcela) > $conversao->soNumero($conversao->Moeda($_POST['totalAdesao'])))
        {
            $validaCampos .= "/Somatória das parcelas é maior que o valor total do treinamento!";
            $validaCamposName .= '/totalAdesao';
        }

        if (in_array("", $_POST['dataVencimentoPlan']))
        {
            $validaCampos .= "/A data de vencimento e obrigatória para todas as parcelas!";
            $validaCamposName .= '/dataVencimentoPlan';
        }

        if (is_null($validaCamposName) && is_null($validaCampos))
        {
            $configuracao = new configuracaoSistemaModel();
            $listaConfiguracao = $configuracao->consultaConfiguracaoSistema(null, null, null, null, null, null, null, null);
            $confComercial = json_decode($listaConfiguracao[1]['parametro'], true);
            $dataVencimentoConf = date('d/m/Y', strtotime("+" . $confComercial['comercial'][0]['diaVencimentoPro'] . " days"));

            $dbItens = new itensPedidoModel();
            $dbItens->delete("codigo_pedido = {$this->getParam('cod')}");

            if (count($_SESSION['carrinhoAlt'][$this->getParam("cod")]) > 0)
            {
                foreach ($_SESSION['carrinhoAlt'][$this->getParam("cod")] as $keyProd => $valorProd)
                {
                    if ($valorProd['codigoItem'] == 'b5eoCWEA4Zr9ZFHOHQDF4')
                    {
                        $arrayShopingCart = [
                            "data_cad" => $this->DataHora(),
                            "data_alt" => $this->DataHora(),
                            "codigo_pedido" => $this->getParam('cod'),
                            "codigo_produto" => $valorProd['codigoItem'],
                            "dia_vencimento" => $_POST["diaVencimentoMensalidade"],
                            "qt_licenca" => $valorProd['quantidade'],
                            "valor_adesao" => 0,
                            "total_adesao" => 0,
                            "valor_mensalidade" => 0,
                            "total_mensalidade" => 0,
                            "status" => 1,
                        ];
                    }
                    else
                    {
                        $arrayShopingCart = [
                            "data_cad" => $this->DataHora(),
                            "data_alt" => $this->DataHora(),
                            "codigo_pedido" => $this->getParam('cod'),
                            "codigo_produto" => $valorProd['codigoItem'],
                            "dia_vencimento" => $_POST["diaVencimentoMensalidade"],
                            "qt_licenca" => $valorProd['quantidade'],
                            "valor_adesao" => ($valorProd['adesao']),
                            "total_adesao" => ($valorProd['adesao']),
                            "valor_mensalidade" => ($valorProd['mensalidade']),
                            "total_mensalidade" => ($valorProd['mensalidadeTotal']),
                            "status" => 1,
                        ];
                    }

                    $dbItens->insert(null, $arrayShopingCart);
                }
            }

            if (isset($_SESSION['carrinhoPPAlt'][$this->getParam("cod")]))
            {
                $dbPP = new planoPagamentoPersonalizadoModel();
                $dbPP->delete("codigo_pedido = {$this->getParam('cod')}");

                foreach ($_POST["valorParcelaPlan"] as $keyParPlan => $valorParPlan)
                {
                    $dbPP->insert(
                        null,
                        array(
                            "data_cad" => $this->DataHora(),
                            "data_alt" => $this->DataHora(),
                            "codigo_pedido" => $this->getParam('cod'),
                            "numero_parcela" => $_POST["codigoParcelaNovo"][$keyParPlan] + 1,
                            "codigo_plano_pagamento" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyParPlan]["codigo_plano_pagamento"],
                            "codigo_forma_pagamento" => $_POST["formaPagamentoPer"][$keyParPlan],
                            "data_vencimento" => $this->converteData->ConvDate($_POST["dataVencimentoPlan"][$keyParPlan]),
                            "valor" => $conversao->Moeda($_POST["valorParcelaPlan"][$keyParPlan]),
                            "status" => 1
                        )
                    );
                }
            }

            //** Limpa o carrinho session
            //unset( $_SESSION['carrinhoAlt'][$this->getParam("cod")] );
            //unset( $_SESSION['carrinhoPPAlt'][$this->getParam("cod")] );
            $dVencimento = $this->converteData->ConvDate($dataVencimentoConf);
            $dFechamento = $this->converteData->ConvDate($_POST['data_previsao_fechamento']);
            $dataVencimentoConf = $this->converteData->comparaData($dVencimento, $dFechamento, 'date');

            $db = new propostaModel();
            $arrayDadosPedidoUpdate = [
                "data_alt" => $this->DataHora(),
                "data_vencimento" => $dataVencimentoConf,
                "codigo_plano_pagamento" => $_POST["planoPagamentoAtual"],
                "total_licenca" => $_POST["totalLicenca"],
                "diaVencimentoMensalidade" => $_POST["diaVencimentoMensalidade"],
                "total_adesao" => $conversao->Moeda($_POST["totalAdesao"]),
                "total_mensalidade" => $conversao->Moeda($_POST["totalMensalidade"]),
                "codigo_percepcao" => $_POST['percepcao'],
                "horasTreinamentoDiario" => $_POST['horasTreinamentoDiario'],
                "horasTreinamentoTotal" => $_POST['horasTreinamentoTotal'],
                "data_previsao_fechamento" => $this->converteData->ConvDate($_POST['data_previsao_fechamento']),
            ];

            $appEasyRen = 'pidcVHuKvq2DHJWwvN9hs';
            $whereApp = "codigo > 0 and ( tipoAplicativo = 1 and codigo != 1049 ) and ativo = true and status = 1";
            $resultadoApp = $aplicativo->consultaAplicativoApp(null, null, null, null, $whereApp, null, null, null);

            $estaNoArray = false;
            $contemEasyRen = false;
            foreach ($resultadoApp as $app)
            {
                if (in_array($app['token'], $_POST["codigoProduto"]))
                {
                    $estaNoArray = true;

                    if (in_array($appEasyRen, $_POST["codigoProduto"]))
                    {
                        $contemEasyRen = true;
                    }

                    if ($app['kit'] == 'sim' && $contemEasyRen == false)
                    {

                        $whereKiT = " codigo_aplicativo = {$app['codigo']} and codigo_kit_aplicativo = 1046";
                        $resultadoKiT = $aplicativo->consultaAplicativoAppOuKit(null, null, null, null, $whereKiT, null, null, null);

                        if (count($resultadoKiT) > 0)
                        {
                            $contemEasyRen = true;
                        }
                    }
                }
            }

            if ($estaNoArray == true && $contemEasyRen == false)
            {
                echo '/Sua proposta contém aplicativos vinculados ao EasyRen, mas não tem o EasyRen';
                exit;
            }

            if ($estaNoArray == true && $contemEasyRen == true)
            {
                $arrayDadosPedido['pedidoEasyRen'] = 's';
            }
            else
            {
                if (in_array($appEasyRen, array_column($_SESSION['carrinhoAlt'][$this->getParam("cod")], 'codigoItem')))
                {
                    $arrayDadosPedidoUpdate['pedidoEasyRen'] = 's';
                }
                else
                {
                    $arrayDadosPedidoUpdate['pedidoEasyRen'] = 'n';
                }
            }

            $db->update(null, $arrayDadosPedidoUpdate, "codigo = {$this->getParam('cod')}");

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇAO', $acao = 'SALVOU AS ALTERAÇÕES DA PROPOSTA CÓDIGO: ' . $this->getParam('cod'));

            // Esta sessão foi adicionado aqui para efetuar a limpesa da sessão do carrinho
            unset($_SESSION['carrinhoAlt'][$this->getParam("cod")]);
            // FIM - Esta sessão foi adicionado aqui para efetuar a limpesa da sessão do carrinho

            echo "!2/Alteração efetuada com sucesso!";
        }
        else
        {
            echo "!carrinho/{$validaCampos}/content/{$validaCamposName}";
            exit;
        }
    }

    public function adicionarItem()
    {
        $this->VerificaAcao(2);

        $conversao = new conversaoHelper();

        $licenca = $conversao->Moeda($_POST['appLicenca']);
        $adesao = $conversao->Moeda($_POST['appAdesao']);
        $mensalidade = $conversao->Moeda($_POST['appMensalidade']);

        $db = new itensPedidoModel();
        $db->insert(null, array(
            "data_cad" => $this->DataHora(),
            "data_alt" => "",
            "codigo_pedido" => $this->getParam('codProposta'),
            "codigo_produto" => $this->getParam('codItem'),
            "qt_licenca" => $licenca,
            "valor_adesao" => $adesao,
            "total_adesao" => $adesao,
            "valor_mensalidade" => $mensalidade,
            "total_mensalidade" => $mensalidade,
            "status" => 1
        ));

        $listaItemP = $db->consultaItensPedido(null, null, null, null, 'itensPedido.codigo_pedido =' . $this->getParam('codProposta'), 'AND itensPedido.status = 1', null, null);

        foreach ($listaItemP as $keyIP => $valueIP)
        {
            $totalIP[] = $valueIP['valor_adesao'];
        }

        $dbPP = new planoPagamentoPersonalizadoModel();
        $listaFPP = $dbPP->consultaplanoPagamentoPersonalizado(null, null, null, null, 'planoPagamentoPersonalizado.codigo_pedido =' . $this->getParam('codProposta'), 'AND planoPagamentoPersonalizado.status = 1', null, null);

        $montante = array_sum($totalIP);
        $parcelas = array();
        $total = 0;
        $quantidadeParcela = count($listaFPP);

        foreach (range(1, $quantidadeParcela) as $num_parcela)
        {
            $parcelas[] = array(
                'valor' => round($montante / $quantidadeParcela, 2)
            );

            $total += $parcelas[$num_parcela - 1]['valor'];
        }

        $ultimaKey = end(array_keys($listaFPP));
        $parcelas[$ultimaKey]['valor'] = $total > $montante ? $parcelas[$ultimaKey]['valor'] - ($total - $montante) : $parcelas[$ultimaKey]['valor'] + ($montante - $total);

        if (count($listaFPP) > 0)
        {
            foreach ($listaFPP as $keyFPP => $valueFPP)
            {
                $dbPP->update(
                    null,
                    array(
                        "data_alt" => $this->DataHora(),
                        "valor" => $parcelas[$keyFPP]['valor']
                    ),
                    "codigo_pedido = {$this->getParam('codProposta')} AND numero_parcela = {$valueFPP["numero_parcela"]}"
                );
            }
        }


        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'ADICIONOU O INTEM CÓDIGO: ' . $this->getParam('codItem') . ' NA PROPOSTA CÓDIGO: ' . $this->getParam('codProposta'));
    }

    public function atualizarParcelaAll()
    {
        $this->VerificaAcao(2);

        $conversao = new conversaoHelper();
        $db = new planoPagamentoPersonalizadoModel();

        if ($this->getParam('afp') == 0)
        {
            $valorParcelaAll = $conversao->Moeda($_POST['valorParcelaAll']);

            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "valor" => $valorParcelaAll
                ),
                "codigo_pedido=" . $_POST['codigoProposta']
            );
        }
        elseif ($this->getParam('afp') == 1)
        {
            $codigoFormaPagamento = $conversao->Moeda($_POST['valorFP']);

            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_forma_pagamento" => $codigoFormaPagamento
                ),
                "codigo=" . $_POST['keyFP']
            );
        }
        elseif ($this->getParam('afp') == 2)
        {
            $valorFormaPagamento = $conversao->Moeda($_POST['valorP']);

            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "valor" => $valorFormaPagamento
                ),
                "codigo=" . $_POST['keyVP']
            );
        }
        elseif ($this->getParam('afp') == 3)
        {
            $dataFormaPagamento = $conversao->ConvDate($_POST['valorDP']);

            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "data_vencimento" => $dataFormaPagamento
                ),
                "codigo=" . $_POST['keyDP']
            );
        }
    }

    public function excluirItem()
    {
        $this->VerificaAcao(4);

        $conversao = new conversaoHelper();

        $db = new itensPedidoModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status" => 2
            ),
            "codigo = {$this->getParam('keyApp')} AND codigo_pedido = {$this->getParam('codPedido')}"
        );

        $listaItemPE = $db->consultaItensPedido(null, null, null, null, 'itensPedido.codigo_pedido =' . $this->getParam('codPedido'), 'AND itensPedido.status = 1', null, null);

        foreach ($listaItemPE as $keyIPE => $valueIPE)
        {
            $totalIPE[] = $valueIPE['valor_adesao'];
        }

        $dbPP = new planoPagamentoPersonalizadoModel();
        $listaFPPEE = $dbPP->consultaplanoPagamentoPersonalizado(null, null, null, null, 'planoPagamentoPersonalizado.codigo_pedido =' . $this->getParam('codPedido'), 'AND planoPagamentoPersonalizado.status = 1', null, null);

        if (count($listaFPPEE) > 0)
        {
            $montante = array_sum($totalIPE);
            $parcelas = array();
            $total = 0;
            $quantidadeParcela = count($listaFPPEE);

            foreach (range(1, $quantidadeParcela) as $num_parcela)
            {
                $parcelas[] = array(
                    'valor' => round($montante / $quantidadeParcela, 2)
                );

                $total += $parcelas[$num_parcela - 1]['valor'];
            }

            $ultimaKey = end(array_keys($listaFPPEE));
            $parcelas[$ultimaKey]['valor'] = $total > $montante ? $parcelas[$ultimaKey]['valor'] - ($total - $montante) : $parcelas[$ultimaKey]['valor'] + ($montante - $total);


            foreach ($listaFPPEE as $keyFPPE => $valueFPPE)
            {
                $dbPP->update(
                    null,
                    array(
                        "data_alt" => $this->DataHora(),
                        "valor" => $parcelas[$keyFPPE]['valor']
                    ),
                    "codigo_pedido = {$this->getParam('codPedido')} AND numero_parcela = {$valueFPPE["numero_parcela"]}"
                );
            }
        }

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'EXCLUSÃO', $acao = 'EXCLUIU O INTEM CÓDIGO: ' . $this->getParam('keyApp'));
    }

    public function carrinhoAdd($prospect, $pedido, $produto, $licenca, $adesao, $mensalidade, $diaVencimento)
    {
        if ($_SESSION['carrinho'] == null)
        {
            $dados = array(
                "codigoProspect" => $prospect,
                "codigoItem" => $produto,
                "dataCadastro" => "",
                "dataAlteracao" => "",
                "quantidade" => $licenca,
                "dia_vencimento" => $diaVencimento,
                "adesao" => $adesao,
                "adesaoTotal" => $adesao,
                "mensalidade" => $mensalidade,
                "mensalidadeTotal" => $mensalidade
            );

            $_SESSION['carrinho'][] = $dados;

            if (isset($_SESSION['carrinhoPP'][$pedido]))
            {
                $montante = $appAdesao;
                $parcelas = array();
                $total = 0;
                $quantidadeParcela = count($_SESSION['carrinhoPP'][$pedido]);

                foreach (range(1, $quantidadeParcela) as $num_parcela)
                {
                    $parcelas[] = array(
                        'valor' => round($montante / $quantidadeParcela, 2)
                    );

                    $total += $parcelas[$num_parcela - 1]['valor'];
                }

                $ultimaKey = end(array_keys($_SESSION['carrinhoPP'][$pedido]));
                $parcelas[$ultimaKey]['valor'] = $total > $montante ? $parcelas[$ultimaKey]['valor'] - ($total - $montante) : $parcelas[$ultimaKey]['valor'] + ($montante - $total);

                foreach ($_SESSION['carrinhoPP'][$pedido] as $keyPP => $valuePP)
                {
                    $dadosP[] = array(
                        "data_cad" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["data_cad"],
                        "data_alt" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["data_alt"],
                        "codigo_pedido" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["codigo_pedido"],
                        "numero_parcela" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["numero_parcela"],
                        "codigo_plano_pagamento" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["codigo_plano_pagamento"],
                        "codigo_forma_pagamento" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["codigo_forma_pagamento"],
                        "data_vencimento" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["data_vencimento"],
                        "valor" => $parcelas[$keyPP]['valor'],
                        "status" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["status"]
                    );
                }

                $_SESSION['carrinhoPP'][$pedido] = array();
                $_SESSION['carrinhoPP'][$pedido] = $dadosP;
            }
        }
        else
        {
            foreach ($_SESSION['carrinho'] as $key => $value)
            {
                if ($value['codigoProspect'] == $prospect && $value['codigoItem'] == $produto)
                {
                    $codigoArray = $key;
                    $codigoProspectSesion = $value['codigoProspect'];
                    $codigoItemSession = $value['codigoItem'];
                }
            }

            if (!in_array($codigoProspectSesion, $_SESSION['carrinho'][$codigoArray]) && !in_array($codigoItemSession, $_SESSION['carrinho'][$codigoArray]))
            {
                $dados = array(
                    "codigoProspect" => $prospect,
                    "codigoItem" => $produto,
                    "dataCadastro" => "",
                    "dataAlteracao" => "",
                    "quantidade" => $licenca,
                    "dia_vencimento" => $diaVencimento,
                    "adesao" => $adesao,
                    "adesaoTotal" => $adesao,
                    "mensalidade" => $mensalidade,
                    "mensalidadeTotal" => $mensalidade
                );

                $_SESSION['carrinho'][] = $dados;

                // Atualiza o plano de pagamento
                foreach ($_SESSION['carrinho'] as $keyAdd => $valueAdd)
                {
                    $totalCarrinhoAdd[] = $valueAdd['adesao'];
                }

                foreach ($_SESSION['carrinhoPP'][$pedido] as $keyPPP => $valuePPP)
                {
                    $totalCarrinhoPP[] = $valuePP['codigo_pedido'];
                }

                if (count($totalCarrinhoPP) > 0)
                {
                    $montante = array_sum($totalCarrinhoAdd);
                    $parcelas = array();
                    $total = 0;
                    $quantidadeParcela = count($totalCarrinhoPP);

                    foreach (range(1, $quantidadeParcela) as $num_parcela)
                    {
                        $parcelas[] = array(
                            'valor' => round($montante / $quantidadeParcela, 2)
                        );

                        $total += $parcelas[$num_parcela - 1]['valor'];
                    }

                    $ultimaKey = end(array_keys($totalCarrinhoPP));
                    $parcelas[$ultimaKey]['valor'] = $total > $montante ? $parcelas[$ultimaKey]['valor'] - ($total - $montante) : $parcelas[$ultimaKey]['valor'] + ($montante - $total);

                    foreach ($totalCarrinhoPP as $keyPP => $valuePP)
                    {
                        $dadosP[] = array(
                            "data_cad" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["data_cad"],
                            "data_alt" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["data_alt"],
                            "codigo_pedido" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["codigo_pedido"],
                            "numero_parcela" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["numero_parcela"],
                            "codigo_plano_pagamento" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["codigo_plano_pagamento"],
                            "codigo_forma_pagamento" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["codigo_forma_pagamento"],
                            "data_vencimento" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["data_vencimento"],
                            "valor" => $parcelas[$keyPP]['valor'],
                            "status" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["status"]
                        );
                    }

                    $_SESSION['carrinhoPP'][$pedido] = array();
                    $_SESSION['carrinhoPP'][$pedido] = $dadosP;
                }
                else
                {
                    /**
                     *  Encrementa mais uma unidade do item no carrinho
                     */

                    /**
                     * Atualiza o plano de pagamento
                     */
                    foreach ($_SESSION['carrinho'] as $keyAdd => $valueAdd)
                    {
                        $totalCarrinhoAdd[] = $valueAdd['adesaoTotal'];
                    }

                    foreach ($_SESSION['carrinhoPP'][$pedido] as $keyPP => $valuePP)
                    {
                        $totalCarrinhoPP[] = $valuePP['codigo_pedido'];
                    }

                    if (count($totalCarrinhoPP) > 0)
                    {
                        $montante = array_sum($totalCarrinhoAdd);
                        $parcelas = array();
                        $total = 0;
                        $quantidadeParcela = count($_SESSION['carrinhoPP'][$pedido]);
                        foreach (range(1, $quantidadeParcela) as $num_parcela)
                        {
                            $parcelas[] = array(
                                'valor' => round($montante / $quantidadeParcela, 2)
                            );

                            $total += $parcelas[$num_parcela - 1]['valor'];
                        }

                        $ultimaKey = end(array_keys($_SESSION['carrinhoPP'][$pedido]));
                        $parcelas[$ultimaKey]['valor'] = $total > $montante ? $parcelas[$ultimaKey]['valor'] - ($total - $montante) : $parcelas[$ultimaKey]['valor'] + ($montante - $total);

                        foreach ($_SESSION['carrinhoPP'][$pedido] as $keyPP => $valuePP)
                        {
                            $dadosP[] = array(
                                "data_cad" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["data_cad"],
                                "data_alt" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["data_alt"],
                                "codigo_pedido" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["codigo_pedido"],
                                "numero_parcela" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["numero_parcela"],
                                "codigo_plano_pagamento" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["codigo_plano_pagamento"],
                                "codigo_forma_pagamento" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["codigo_forma_pagamento"],
                                "data_vencimento" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["data_vencimento"],
                                "valor" => $parcelas[$keyPP]['valor'],
                                "status" => $_SESSION['carrinhoPP'][$pedido][$keyPP]["status"]
                            );
                        }

                        $_SESSION['carrinhoPP'][$pedido] = $dadosP;
                    }
                } // ELSE
            }
        }
    }

    /**
     * @param int $appkey Token do aplicativo
     * @param int $prospectkey Código do prospect
     */
    private function carrinhoDelete($appkey, $prospectkey)
    {
        if (isset($_SESSION['carrinho'][$appkey]))
        {
            unset($_SESSION['carrinho'][$appkey]);
        }

        foreach ($_SESSION['carrinho'] as $key => $value)
        {
            $totalCarrinho[] = $value['adesaoTotal'];
        }

        foreach ($_SESSION['carrinhoPP'][$prospectkey] as $keyPP => $valuePP)
        {
            $totalCarrinhoPP[] = $valuePP['codigo_pedido'];
        }

        if ($_SESSION['carrinho'] == null)
        {
            foreach ($_SESSION['carrinhoPP'][$prospectkey] as $keyPPZ => $valuePPZ)
            {
                $dadosPZ[] = array(
                    "data_cad" => $_SESSION['carrinhoPP'][$prospectkey][$keyPPZ]["data_cad"],
                    "data_alt" => $_SESSION['carrinhoPP'][$prospectkey][$keyPPZ]["data_alt"],
                    "codigo_pedido" => $_SESSION['carrinhoPP'][$prospectkey][$keyPPZ]["codigo_pedido"],
                    "numero_parcela" => $_SESSION['carrinhoPP'][$prospectkey][$keyPPZ]["numero_parcela"],
                    "codigo_plano_pagamento" => $_SESSION['carrinhoPP'][$prospectkey][$keyPPZ]["codigo_plano_pagamento"],
                    "codigo_forma_pagamento" => $_SESSION['carrinhoPP'][$prospectkey][$keyPPZ]["codigo_forma_pagamento"],
                    "data_vencimento" => $_SESSION['carrinhoPP'][$prospectkey][$keyPPZ]["data_vencimento"],
                    "valor" => 0.00,
                    "status" => $_SESSION['carrinhoPP'][$prospectkey][$keyPPZ]["status"]
                );
            }

            $_SESSION['carrinhoPP'][$prospectkey] = $dadosPZ;
        }

        /*
         * Atualiza o plano de pagamento
        */
        if (count($totalCarrinhoPP) > 0)
        {
            $montante = array_sum($totalCarrinho);
            $parcelas = array();
            $total = 0;
            $quantidadeParcela = count($_SESSION['carrinhoPP'][$prospectkey]);
            foreach (range(1, $quantidadeParcela) as $num_parcela)
            {
                $parcelas[] = array(
                    'valor' => round($montante / $quantidadeParcela, 2)
                );

                $total += $parcelas[$num_parcela - 1]['valor'];
            }

            $ultimaKey = end(array_keys($_SESSION['carrinhoPP'][$prospectkey]));
            $parcelas[$ultimaKey]['valor'] = $total > $montante ? $parcelas[$ultimaKey]['valor'] - ($total - $montante) : $parcelas[$ultimaKey]['valor'] + ($montante - $total);

            foreach ($_SESSION['carrinhoPP'][$prospectkey] as $keyPP => $valuePP)
            {
                $dadosP[] = array(
                    "data_cad" => $_SESSION['carrinhoPP'][$prospectkey][$keyPP]["data_cad"],
                    "data_alt" => $_SESSION['carrinhoPP'][$prospectkey][$keyPP]["data_alt"],
                    "codigo_pedido" => $_SESSION['carrinhoPP'][$prospectkey][$keyPP]["codigo_pedido"],
                    "numero_parcela" => $_SESSION['carrinhoPP'][$prospectkey][$keyPP]["numero_parcela"],
                    "codigo_plano_pagamento" => $_SESSION['carrinhoPP'][$prospectkey][$keyPP]["codigo_plano_pagamento"],
                    "codigo_forma_pagamento" => $_SESSION['carrinhoPP'][$prospectkey][$keyPP]["codigo_forma_pagamento"],
                    "data_vencimento" => $_SESSION['carrinhoPP'][$prospectkey][$keyPP]["data_vencimento"],
                    "valor" => $parcelas[$keyPP]['valor'],
                    "status" => $_SESSION['carrinhoPP'][$prospectkey][$keyPP]["status"]
                );
            }

            $_SESSION['carrinhoPP'][$prospectkey] = $dadosP;
        }

        return true;
    }

    public function carrinhoEdit($prospect, $pedido, $produto, $licenca, $adesao, $mensalidade, $diaVencimento)
    {
        foreach ($_SESSION['carrinho'] as $k => $v)
        {
            if ($v['codigoItem'] == $produto)
            {
                $_SESSION['carrinho'][$k] = [
                    'codigoProspect' => $prospect,
                    'codigoItem' => $produto,
                    'dataCadastro' => '',
                    'dataAlteracao' => '',
                    'quantidade' => $licenca,
                    'dia_vencimento' => $diaVencimento,
                    'adesao' => $adesao,
                    'adesaoTotal' => $adesao,
                    'mensalidade' => $mensalidade,
                    'mensalidadeTotal' => $mensalidade,
                ];
            }
        }

        if (isset($_SESSION['carrinhoPP']))
        {
            foreach ($_SESSION['carrinhoPP'][$pedido] as $k => $v)
            {
                $valoresParcelas[] = $v['valor'];
            }

            $qtdParcelas = count($_SESSION['carrinhoPP'][$pedido]);
            $somaParcelas = array_sum($valoresParcelas);
            $valorParcela = $somaParcelas / $qtdLicenca;

            foreach ($_SESSION['carrinhoPP'][$pedido] as $keyPP => $valuePP)
            {
                $_SESSION['carrinhoPP'][$pedido][$keyPP] = [
                    'data_cad' => $valuePP['data_cad'],
                    'data_alt' => $valuePP['data_alt'],
                    'codigo_pedido' => $valuePP['codigo_pedido'],
                    'numero_parcela' => $valuePP['numero_parcela'],
                    'codigo_plano_pagamento' => $valuePP['codigo_plano_pagamento'],
                    'codigo_forma_pagamento' => $valuePP['codigo_forma_pagamento'],
                    'data_vencimento' => $valuePP['data_vencimento'],
                    'valor' => $valorParcela,
                    'status' => $valuePP['status'],
                ];
            }
        }
    }

    public function carrinhoEditAlt($prospect, $pedido, $produto, $licenca, $adesao, $mensalidade, $diaVencimento)
    {
        $conversao = new conversaoHelper();

        foreach ($_SESSION['carrinhoAlt'][$pedido] as $k => $v)
        {
            if ($v['codigoItem'] == $produto)
            {
                $_SESSION['carrinhoAlt'][$pedido][$k] = [
                    'codigoProspect' => $prospect,
                    'codigoItem' => $produto,
                    'dataCadastro' => '',
                    'dataAlteracao' => '',
                    'quantidade' => $licenca,
                    'dia_vencimento' => $diaVencimento,
                    'adesao' => $adesao,
                    'adesaoTotal' => $adesao,
                    'mensalidade' => $conversao->divide($mensalidade, $licenca),
                    'mensalidadeTotal' => $mensalidade,
                ];
            }
        }

        if (isset($_SESSION['carrinhoPPAlt']))
        {
            foreach ($_SESSION['carrinhoPPAlt'][$pedido] as $k => $v)
            {
                $valoresParcelas[] = $v['valor'];
            }

            $qtdParcelas = count($_SESSION['carrinhoPPAlt'][$pedido]);
            $somaParcelas = array_sum($valoresParcelas);
            $valorParcela = $somaParcelas / $qtdLicenca;

            foreach ($_SESSION['carrinhoPPAlt'][$pedido] as $keyPP => $valuePP)
            {
                $_SESSION['carrinhoPPAlt'][$pedido][$keyPP] = [
                    'data_cad' => $valuePP['data_cad'],
                    'data_alt' => $valuePP['data_alt'],
                    'codigo_pedido' => $valuePP['codigo_pedido'],
                    'numero_parcela' => $valuePP['numero_parcela'],
                    'codigo_plano_pagamento' => $valuePP['codigo_plano_pagamento'],
                    'codigo_forma_pagamento' => $valuePP['codigo_forma_pagamento'],
                    'data_vencimento' => $valuePP['data_vencimento'],
                    'valor' => $valorParcela,
                    'status' => $valuePP['status'],
                ];
            }
        }
    }

    public function carrinho()
    {
        if (!$this->getParam('codItem') || $this->getParam('codItem') == '')
        {
            echo "-1/Todos os parâmetros são obrigatório!";
            exit;
        }

        if (!isset($_SESSION['carrinho']))
        {
            $_SESSION['carrinho'] = [];
        }

        $conversao = new conversaoHelper();
        $col = $this->getParam('col'); // Coluna para autalização
        $acao = $this->getParam('ac');
        $prospect = $this->getParam('codProspect');
        $pedido = $this->getParam('codPedido');
        $produto = $this->getParam('codItem');
        $licenca = strip_tags($_POST['appLicenca']);
        $adesao = (!empty($_POST['appAdesao'])) ? $conversao->Moeda($_POST['appAdesao']) : 0;
        $mensalidade = (!empty($_POST['appMensalidade'])) ? $conversao->Moeda($_POST['appMensalidade']) : 0;
        $diaVencimento = (isset($_POST['diaVencimento'])) ? strip_tags($_POST['diaVencimento']) : 5;

        if ($licenca < 1)
        {
            $licenca = 1;
        }

        if ($produto == 'b5eoCWEA4Zr9ZFHOHQDF4')
        {
            $adesao = 0;
            $mensalidade = 0;
        }


        switch ($acao)
        {
            case 'add':

                if ($produto == 'TIQk5PI4KBo6kdidCSR5s')
                {
                    if (!$this->validaValorParcelasMdeEasyRen($produto, $licenca, $mensalidade))
                    {
                        echo $this->msgValidaPreco;
                        return false;
                    }

                    // if(! $this->validarAdesaoTabelaDePreco( $produto, $licenca, $adesao, 'MD-e EasyRen' )){
                    //     echo $this->msgValidaPreco;
                    //     return false;
                    // }
                }

                $this->carrinhoAdd($prospect, $pedido, $produto, $licenca, $adesao, $mensalidade, $diaVencimento);
                break;

            case 'alt':

                if ($produto == 'TIQk5PI4KBo6kdidCSR5s')
                {
                    if (!$this->validaValorParcelasMdeEasyRen($produto, $licenca, $mensalidade))
                    {
                        echo $this->msgValidaPreco;
                        return false;
                    }

                    // if(! $this->validarAdesaoTabelaDePreco( $produto, $licenca, $adesao, 'MD-e EasyRen' )){
                    //     echo $this->msgValidaPreco;
                    //     return false;
                    // }
                }
                $this->carrinhoEdit($prospect, $pedido, $produto, $licenca, $adesao, $mensalidade, $diaVencimento);
                break;

            case 'del':
                $produto = $this->getParam('keyApp');
                $prospect = $this->getParam('cod');
                $this->carrinhoDelete($produto, $prospect);
                break;

            default:
                break;
        }
    }

    // Este metodo deve ser desativado
    public function carrinhoOld()
    {
        if (!$this->getParam('codItem') || $this->getParam('codItem') == '')
        {
            echo "-1/Todos os parâmetros são obrigatório!";
            exit;
        }

        $conversao = new conversaoHelper();

        if (!isset($_SESSION['carrinho']))
        {
            $_SESSION['carrinho'] = [];
        }

        $codigoProspect = $this->getParam('codProspect');
        $codigoPedido = $this->getParam('codPedido');
        $item = $this->getParam('codItem');
        $col = $this->getParam('col');
        $appLicenca = strip_tags($_POST['appLicenca']);

        if ($item == 'b5eoCWEA4Zr9ZFHOHQDF4')
        {
            $appAdesao = 0;
            $appMensalidade = 0;
        }
        else
        {
            $appAdesao = $conversao->Moeda($_POST['appAdesao']);
            $appMensalidade = $conversao->Moeda($_POST['appMensalidade']);
        }

        if ($_POST['diaVencimento'])
        {
            $diaVencimento = strip_tags($_POST['diaVencimento']);
        }
        else
        {
            $diaVencimento = 5;
        }

        /*
          Adiciona item no carrinho
         */
        if ($this->getParam('ac') == 'add')
        {
            if ($_SESSION['carrinho'] == null)
            {
                $dados = array(
                    "codigoProspect" => $codigoProspect,
                    "codigoItem" => $item,
                    "dataCadastro" => "",
                    "dataAlteracao" => "",
                    "quantidade" => $appLicenca,
                    "dia_vencimento" => $diaVencimento,
                    "adesao" => $appAdesao,
                    "adesaoTotal" => $appAdesao,
                    "mensalidade" => $appMensalidade,
                    "mensalidadeTotal" => $appMensalidade
                );

                $_SESSION['carrinho'][] = $dados;

                if (isset($_SESSION['carrinhoPP'][$codigoPedido]))
                {
                    $montante = $appAdesao;
                    $parcelas = array();
                    $total = 0;
                    $quantidadeParcela = count($_SESSION['carrinhoPP'][$codigoPedido]);

                    foreach (range(1, $quantidadeParcela) as $num_parcela)
                    {
                        $parcelas[] = array(
                            'valor' => round($montante / $quantidadeParcela, 2)
                        );

                        $total += $parcelas[$num_parcela - 1]['valor'];
                    }

                    $ultimaKey = end(array_keys($_SESSION['carrinhoPP'][$codigoPedido]));
                    $parcelas[$ultimaKey]['valor'] = $total > $montante ? $parcelas[$ultimaKey]['valor'] - ($total - $montante) : $parcelas[$ultimaKey]['valor'] + ($montante - $total);

                    foreach ($_SESSION['carrinhoPP'][$codigoPedido] as $keyPP => $valuePP)
                    {
                        $dadosP[] = array(
                            "data_cad" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["data_cad"],
                            "data_alt" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["data_alt"],
                            "codigo_pedido" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["codigo_pedido"],
                            "numero_parcela" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["numero_parcela"],
                            "codigo_plano_pagamento" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["codigo_plano_pagamento"],
                            "codigo_forma_pagamento" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["codigo_forma_pagamento"],
                            "data_vencimento" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["data_vencimento"],
                            "valor" => $parcelas[$keyPP]['valor'],
                            "status" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["status"]
                        );
                    }

                    $_SESSION['carrinhoPP'][$codigoPedido] = array();
                    $_SESSION['carrinhoPP'][$codigoPedido] = $dadosP;
                }
            }
            else
            {
                foreach ($_SESSION['carrinho'] as $key => $value)
                {
                    if ($value['codigoProspect'] == $codigoProspect && $value['codigoItem'] == $item)
                    {
                        $codigoArray = $key;
                        $codigoProspectSesion = $value['codigoProspect'];
                        $codigoItemSession = $value['codigoItem'];
                    }
                }

                if (!in_array($codigoProspectSesion, $_SESSION['carrinho'][$codigoArray]) && !in_array($codigoItemSession, $_SESSION['carrinho'][$codigoArray]))
                {
                    $dados = array(
                        "codigoProspect" => $codigoProspect,
                        "codigoItem" => $item,
                        "dataCadastro" => "",
                        "dataAlteracao" => "",
                        "quantidade" => $appLicenca,
                        "dia_vencimento" => $diaVencimento,
                        "adesao" => $appAdesao,
                        "adesaoTotal" => $appAdesao,
                        "mensalidade" => $appMensalidade,
                        "mensalidadeTotal" => $appMensalidade
                    );

                    $_SESSION['carrinho'][] = $dados;

                    // Atualiza o plano de pagamento
                    foreach ($_SESSION['carrinho'] as $keyAdd => $valueAdd)
                    {
                        $totalCarrinhoAdd[] = $valueAdd['adesao'];
                    }

                    foreach ($_SESSION['carrinhoPP'][$codigoPedido] as $keyPPP => $valuePPP)
                    {
                        $totalCarrinhoPP[] = $valuePP['codigo_pedido'];
                    }

                    if (count($totalCarrinhoPP) > 0)
                    {
                        $montante = array_sum($totalCarrinhoAdd);
                        $parcelas = array();
                        $total = 0;
                        $quantidadeParcela = count($totalCarrinhoPP);

                        foreach (range(1, $quantidadeParcela) as $num_parcela)
                        {
                            $parcelas[] = array(
                                'valor' => round($montante / $quantidadeParcela, 2)
                            );

                            $total += $parcelas[$num_parcela - 1]['valor'];
                        }

                        $ultimaKey = end(array_keys($totalCarrinhoPP));
                        $parcelas[$ultimaKey]['valor'] = $total > $montante ? $parcelas[$ultimaKey]['valor'] - ($total - $montante) : $parcelas[$ultimaKey]['valor'] + ($montante - $total);

                        foreach ($totalCarrinhoPP as $keyPP => $valuePP)
                        {
                            $dadosP[] = array(
                                "data_cad" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["data_cad"],
                                "data_alt" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["data_alt"],
                                "codigo_pedido" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["codigo_pedido"],
                                "numero_parcela" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["numero_parcela"],
                                "codigo_plano_pagamento" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["codigo_plano_pagamento"],
                                "codigo_forma_pagamento" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["codigo_forma_pagamento"],
                                "data_vencimento" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["data_vencimento"],
                                "valor" => $parcelas[$keyPP]['valor'],
                                "status" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["status"]
                            );
                        }

                        $_SESSION['carrinhoPP'][$codigoPedido] = array();
                        $_SESSION['carrinhoPP'][$codigoPedido] = $dadosP;
                    }
                    else
                    {
                        //encrementa mais uma unidade do item no cariinho
                        $colAlt = $col;
                        $campoAlt = $conversao->Moeda($_POST['valueAlt']);

                        $_SESSION['carrinho'][$codigoArray][$colAlt] = $campoAlt;

                        // Atualiza o plano de pagamento
                        foreach ($_SESSION['carrinho'] as $keyAdd => $valueAdd)
                        {
                            $totalCarrinhoAdd[] = $valueAdd['adesaoTotal'];
                        }

                        foreach ($_SESSION['carrinhoPP'][$codigoPedido] as $keyPP => $valuePP)
                        {
                            $totalCarrinhoPP[] = $valuePP['codigo_pedido'];
                        }

                        if (count($totalCarrinhoPP) > 0)
                        {
                            $montante = array_sum($totalCarrinhoAdd);
                            $parcelas = array();
                            $total = 0;
                            $quantidadeParcela = count($_SESSION['carrinhoPP'][$codigoPedido]);
                            foreach (range(1, $quantidadeParcela) as $num_parcela)
                            {
                                $parcelas[] = array(
                                    'valor' => round($montante / $quantidadeParcela, 2)
                                );

                                $total += $parcelas[$num_parcela - 1]['valor'];
                            }

                            $ultimaKey = end(array_keys($_SESSION['carrinhoPP'][$codigoPedido]));
                            $parcelas[$ultimaKey]['valor'] = $total > $montante ? $parcelas[$ultimaKey]['valor'] - ($total - $montante) : $parcelas[$ultimaKey]['valor'] + ($montante - $total);

                            foreach ($_SESSION['carrinhoPP'][$codigoPedido] as $keyPP => $valuePP)
                            {
                                $dadosP[] = array(
                                    "data_cad" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["data_cad"],
                                    "data_alt" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["data_alt"],
                                    "codigo_pedido" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["codigo_pedido"],
                                    "numero_parcela" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["numero_parcela"],
                                    "codigo_plano_pagamento" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["codigo_plano_pagamento"],
                                    "codigo_forma_pagamento" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["codigo_forma_pagamento"],
                                    "data_vencimento" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["data_vencimento"],
                                    "valor" => $parcelas[$keyPP]['valor'],
                                    "status" => $_SESSION['carrinhoPP'][$codigoPedido][$keyPP]["status"]
                                );
                            }

                            $_SESSION['carrinhoPP'][$codigoPedido] = $dadosP;
                        } // IF
                    } // ELSE
                }
            }
        } // IF 'add'

        //Remove o item do carrinho
        if ($this->getParam('ac') == 'del')
        {
            $keyApp = $this->getParam('keyApp');

            if (isset($_SESSION['carrinho'][$keyApp]))
            {
                unset($_SESSION['carrinho'][$keyApp]);
            }

            foreach ($_SESSION['carrinho'] as $key => $value)
            {
                $totalCarrinho[] = $value['adesaoTotal'];
            }

            foreach ($_SESSION['carrinhoPP'][$this->getParam("cod")] as $keyPP => $valuePP)
            {
                $totalCarrinhoPP[] = $valuePP['codigo_pedido'];
            }

            if ($_SESSION['carrinho'] == null)
            {
                foreach ($_SESSION['carrinhoPP'][$this->getParam("cod")] as $keyPPZ => $valuePPZ)
                {
                    $dadosPZ[] = array(
                        "data_cad" => $_SESSION['carrinhoPP'][$this->getParam("cod")][$keyPPZ]["data_cad"],
                        "data_alt" => $_SESSION['carrinhoPP'][$this->getParam("cod")][$keyPPZ]["data_alt"],
                        "codigo_pedido" => $_SESSION['carrinhoPP'][$this->getParam("cod")][$keyPPZ]["codigo_pedido"],
                        "numero_parcela" => $_SESSION['carrinhoPP'][$this->getParam("cod")][$keyPPZ]["numero_parcela"],
                        "codigo_plano_pagamento" => $_SESSION['carrinhoPP'][$this->getParam("cod")][$keyPPZ]["codigo_plano_pagamento"],
                        "codigo_forma_pagamento" => $_SESSION['carrinhoPP'][$this->getParam("cod")][$keyPPZ]["codigo_forma_pagamento"],
                        "data_vencimento" => $_SESSION['carrinhoPP'][$this->getParam("cod")][$keyPPZ]["data_vencimento"],
                        "valor" => 0.00,
                        "status" => $_SESSION['carrinhoPP'][$this->getParam("cod")][$keyPPZ]["status"]
                    );
                }

                $_SESSION['carrinhoPP'][$this->getParam("cod")] = $dadosPZ;
            }


            // Atualiza o plano de pagamento
            if (count($totalCarrinhoPP) > 0)
            {
                $montante = array_sum($totalCarrinho);
                $parcelas = array();
                $total = 0;
                $quantidadeParcela = count($_SESSION['carrinhoPP'][$this->getParam("cod")]);
                foreach (range(1, $quantidadeParcela) as $num_parcela)
                {
                    $parcelas[] = array(
                        'valor' => round($montante / $quantidadeParcela, 2)
                    );

                    $total += $parcelas[$num_parcela - 1]['valor'];
                }

                $ultimaKey = end(array_keys($_SESSION['carrinhoPP'][$this->getParam("cod")]));
                $parcelas[$ultimaKey]['valor'] = $total > $montante ? $parcelas[$ultimaKey]['valor'] - ($total - $montante) : $parcelas[$ultimaKey]['valor'] + ($montante - $total);

                foreach ($_SESSION['carrinhoPP'][$this->getParam("cod")] as $keyPP => $valuePP)
                {
                    $dadosP[] = array(
                        "data_cad" => $_SESSION['carrinhoPP'][$this->getParam("cod")][$keyPP]["data_cad"],
                        "data_alt" => $_SESSION['carrinhoPP'][$this->getParam("cod")][$keyPP]["data_alt"],
                        "codigo_pedido" => $_SESSION['carrinhoPP'][$this->getParam("cod")][$keyPP]["codigo_pedido"],
                        "numero_parcela" => $_SESSION['carrinhoPP'][$this->getParam("cod")][$keyPP]["numero_parcela"],
                        "codigo_plano_pagamento" => $_SESSION['carrinhoPP'][$this->getParam("cod")][$keyPP]["codigo_plano_pagamento"],
                        "codigo_forma_pagamento" => $_SESSION['carrinhoPP'][$this->getParam("cod")][$keyPP]["codigo_forma_pagamento"],
                        "data_vencimento" => $_SESSION['carrinhoPP'][$this->getParam("cod")][$keyPP]["data_vencimento"],
                        "valor" => $parcelas[$keyPP]['valor'],
                        "status" => $_SESSION['carrinhoPP'][$this->getParam("cod")][$keyPP]["status"]
                    );
                }

                $_SESSION['carrinhoPP'][$this->getParam("cod")] = $dadosP;
            }
        } // IF 'DEL'
    }

    public function carrinhoAlt()
    {
        $conversao = new conversaoHelper();

        $codigoProspect = $this->getParam('codProspect');
        $codigoPedido = $this->getParam('codPedido');
        $item = $this->getParam('codItem');
        $col = $this->getParam('col');
        $appLicenca = strip_tags($_POST['appLicenca']);
        $appAdesao = $conversao->Moeda($_POST['appAdesao']);
        $appMensalidade = $conversao->Moeda($_POST['appMensalidade']);

        if ($item == 'b5eoCWEA4Zr9ZFHOHQDF4')
        {
            $appAdesao = 0;
            $appMensalidade = 0;
        }
        else
        {
            $appAdesao = $conversao->Moeda($_POST['appAdesao']);
            $appMensalidade = $conversao->Moeda($_POST['appMensalidade']);
        }

        if (!isset($_SESSION['carrinhoAlt'][$codigoPedido]))
        {
            $_SESSION['carrinhoAlt'][$codigoPedido] = array();
        }

        if ($_POST['diaVencimento'])
        {
            $diaVencimento = strip_tags($_POST['diaVencimento']);
        }
        else
        {
            $diaVencimento = 5;
        }

        // Adiciona item no carrinho
        if ($this->getParam('ac') == 'add')
        {
            if ($item == 'TIQk5PI4KBo6kdidCSR5s')
            {
                if (!$this->validaValorParcelasMdeEasyRen($item, $appLicenca, $appMensalidade))
                {
                    echo $this->msgValidaPreco;
                    return false;
                }

                // if(! $this->validarAdesaoTabelaDePreco( $item, $appLicenca, $appAdesao, 'MD-e EasyRen' )){
                //     echo $this->msgValidaPreco;
                //     return false;
                // }
            }

            if ($_SESSION['carrinhoAlt'][$codigoPedido] == -1)
            {
                $dados[] = array(
                    "codigoProspect" => $codigoProspect,
                    "codigoItem" => $item,
                    "dataCadastro" => "",
                    "dataAlteracao" => "",
                    "quantidade" => $appLicenca,
                    "dia_vencimento" => $diaVencimento,
                    "adesao" => $appAdesao,
                    "adesaoTotal" => $appAdesao,
                    "mensalidade" => $conversao->divide($appMensalidade, $appLicenca),
                    "mensalidadeTotal" => $appMensalidade
                );

                $_SESSION['carrinhoAlt'][$codigoPedido] = $dados;

                if (isset($_SESSION['carrinhoPPAlt'][$codigoPedido]))
                {
                    $montante = $appAdesao;
                    $parcelas = array();
                    $total = 0;
                    $quantidadeParcela = count($_SESSION['carrinhoPPAlt'][$codigoPedido]);
                    foreach (range(1, $quantidadeParcela) as $num_parcela)
                    {
                        $parcelas[] = array(
                            'valor' => round($montante / $quantidadeParcela, 2)
                        );

                        $total += $parcelas[$num_parcela - 1]['valor'];
                    }

                    $ultimaKey = end(array_keys($_SESSION['carrinhoPPAlt'][$codigoPedido]));
                    $parcelas[$ultimaKey]['valor'] = $total > $montante ? $parcelas[$ultimaKey]['valor'] - ($total - $montante) : $parcelas[$ultimaKey]['valor'] + ($montante - $total);

                    foreach ($_SESSION['carrinhoPPAlt'][$codigoPedido] as $keyPP => $valuePP)
                    {
                        $dadosP[] = array(
                            "data_cad" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["data_cad"],
                            "data_alt" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["data_alt"],
                            "codigo_pedido" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["codigo_pedido"],
                            "numero_parcela" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["numero_parcela"],
                            "codigo_plano_pagamento" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["codigo_plano_pagamento"],
                            "codigo_forma_pagamento" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["codigo_forma_pagamento"],
                            "data_vencimento" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["data_vencimento"],
                            "valor" => $parcelas[$keyPP]['valor'],
                            "status" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["status"]
                        );
                    }

                    $_SESSION['carrinhoPPAlt'][$codigoPedido] = array();
                    $_SESSION['carrinhoPPAlt'][$codigoPedido] = $dadosP;
                }
            }
            else
            {
                foreach ($_SESSION['carrinhoAlt'][$codigoPedido] as $key => $value)
                {
                    if ($value['codigoProspect'] == $codigoProspect && $value['codigoItem'] == $item)
                    {
                        $codigoArray = $key;
                        $codigoProspectSesion = $value['codigoProspect'];
                        $codigoItemSession = $value['codigoItem'];
                    }
                }


                if (!in_array($codigoProspectSesion, $_SESSION['carrinhoAlt'][$codigoPedido][$codigoArray]) && !in_array($codigoItemSession, $_SESSION['carrinhoAlt'][$codigoPedido][$codigoArray]))
                {
                    $contArrayCarrinhoAlt = end(array_keys($_SESSION['carrinhoAlt'][$codigoPedido])) + 1;

                    $dadosA = array(
                        "codigoProspect" => $codigoProspect,
                        "codigoItem" => $item,
                        "dataCadastro" => "",
                        "dataAlteracao" => "",
                        "quantidade" => $appLicenca,
                        "dia_vencimento" => $diaVencimento,
                        "adesao" => $appAdesao,
                        "adesaoTotal" => $appAdesao,
                        "mensalidade" => $conversao->divide($appMensalidade, $appLicenca),
                        "mensalidadeTotal" => $appMensalidade
                    );

                    $_SESSION['carrinhoAlt'][$codigoPedido][$contArrayCarrinhoAlt] = $dadosA;

                    // Atualiza o plano de pagamento
                    foreach ($_SESSION['carrinhoAlt'][$codigoPedido] as $keyAdd => $valueAdd)
                    {
                        $totalCarrinhoAdd[] = $valueAdd['adesao'];
                    }

                    foreach ($_SESSION['carrinhoPPAlt'][$codigoPedido] as $keyPPP => $valuePPP)
                    {
                        $totalCarrinhoPP[] = $valuePPP['codigo_pedido'];
                    }


                    if (count($totalCarrinhoPP) > 0)
                    {
                        $montante = array_sum($totalCarrinhoAdd);
                        $parcelas = array();
                        $total = 0;
                        $quantidadeParcela = count($totalCarrinhoPP);
                        foreach (range(1, $quantidadeParcela) as $num_parcela)
                        {
                            $parcelas[] = array(
                                'valor' => round($montante / $quantidadeParcela, 2)
                            );

                            $total += $parcelas[$num_parcela - 1]['valor'];
                        }

                        $ultimaKey = end(array_keys($totalCarrinhoPP));
                        $parcelas[$ultimaKey]['valor'] = $total > $montante ? $parcelas[$ultimaKey]['valor'] - ($total - $montante) : $parcelas[$ultimaKey]['valor'] + ($montante - $total);

                        foreach ($totalCarrinhoPP as $keyPP => $valuePP)
                        {
                            $dadosP[] = array(
                                "data_cad" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["data_cad"],
                                "data_alt" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["data_alt"],
                                "codigo_pedido" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["codigo_pedido"],
                                "numero_parcela" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["numero_parcela"],
                                "codigo_plano_pagamento" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["codigo_plano_pagamento"],
                                "codigo_forma_pagamento" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["codigo_forma_pagamento"],
                                "data_vencimento" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["data_vencimento"],
                                "valor" => $parcelas[$keyPP]['valor'],
                                "status" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["status"]
                            );
                        }

                        $_SESSION['carrinhoPPAlt'][$codigoPedido] = array();
                        $_SESSION['carrinhoPPAlt'][$codigoPedido] = $dadosP;
                    }
                }
                else
                {
                    //encrementa mais uma unidade do item no cariinho
                    $colAlt = $col;
                    $campoAlt = $conversao->Moeda($_POST['valueAlt']);

                    $_SESSION['carrinhoAlt'][$codigoPedido][$codigoArray][$colAlt] = $campoAlt;

                    // Atualiza o plano de pagamento
                    foreach ($_SESSION['carrinhoAlt'][$codigoPedido] as $keyAdd => $valueAdd)
                    {
                        $totalCarrinhoAdd[] = $valueAdd['adesaoTotal'];
                    }

                    foreach ($_SESSION['carrinhoPPAlt'][$codigoPedido] as $keyPP => $valuePP)
                    {
                        $totalCarrinhoPP[] = $valuePP['codigo_pedido'];
                    }


                    if (count($totalCarrinhoPP) > 0)
                    {
                        $montante = array_sum($totalCarrinhoAdd);
                        $parcelas = array();
                        $total = 0;
                        $quantidadeParcela = count($_SESSION['carrinhoPPAlt'][$codigoPedido]);
                        foreach (range(1, $quantidadeParcela) as $num_parcela)
                        {
                            $parcelas[] = array(
                                'valor' => round($montante / $quantidadeParcela, 2)
                            );

                            $total += $parcelas[$num_parcela - 1]['valor'];
                        }

                        $ultimaKey = end(array_keys($_SESSION['carrinhoPPAlt'][$codigoPedido]));
                        $parcelas[$ultimaKey]['valor'] = $total > $montante ? $parcelas[$ultimaKey]['valor'] - ($total - $montante) : $parcelas[$ultimaKey]['valor'] + ($montante - $total);

                        foreach ($_SESSION['carrinhoPPAlt'][$codigoPedido] as $keyPP => $valuePP)
                        {
                            $dadosP[] = array(
                                "data_cad" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["data_cad"],
                                "data_alt" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["data_alt"],
                                "codigo_pedido" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["codigo_pedido"],
                                "numero_parcela" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["numero_parcela"],
                                "codigo_plano_pagamento" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["codigo_plano_pagamento"],
                                "codigo_forma_pagamento" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["codigo_forma_pagamento"],
                                "data_vencimento" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["data_vencimento"],
                                "valor" => $parcelas[$keyPP]['valor'],
                                "status" => $_SESSION['carrinhoPPAlt'][$codigoPedido][$keyPP]["status"]
                            );
                        }

                        $_SESSION['carrinhoPPAlt'][$codigoPedido] = $dadosP;
                    }
                }
            }
        } // IF 'alt'

        //Remove o item do carrinho
        if ($this->getParam('ac') == 'del')
        {
            $keyApp = $this->getParam('keyApp');

            foreach ($_SESSION['carrinhoAlt'][$this->getParam("cod")] as $key => $itensCarrinho)
            {
                if ($_SESSION['carrinhoAlt'][$this->getParam("cod")][$key]['codigoItem'] == $keyApp)
                {
                    unset($_SESSION['carrinhoAlt'][$this->getParam("cod")][$key]);
                }
            }

            foreach ($_SESSION['carrinhoAlt'][$this->getParam("cod")] as $key => $value)
            {
                $totalCarrinho[] = $value['adesaoTotal'];
            }


            foreach ($_SESSION['carrinhoPPAlt'][$this->getParam("cod")] as $keyPP => $valuePP)
            {
                $totalCarrinhoPP[] = $valuePP['codigo_pedido'];
            }

            if ($_SESSION['carrinhoAlt'][$this->getParam("cod")] == null)
            {
                foreach ($_SESSION['carrinhoPPAlt'][$this->getParam("cod")] as $keyPPZ => $valuePPZ)
                {
                    $dadosPZ[] = array(
                        "data_cad" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyPPZ]["data_cad"],
                        "data_alt" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyPPZ]["data_alt"],
                        "codigo_pedido" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyPPZ]["codigo_pedido"],
                        "numero_parcela" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyPPZ]["numero_parcela"],
                        "codigo_plano_pagamento" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyPPZ]["codigo_plano_pagamento"],
                        "codigo_forma_pagamento" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyPPZ]["codigo_forma_pagamento"],
                        "data_vencimento" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyPPZ]["data_vencimento"],
                        "valor" => 0.00,
                        "status" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyPPZ]["status"]
                    );
                }

                $_SESSION['carrinhoPPAlt'][$this->getParam("cod")] = $dadosPZ;
                $_SESSION['carrinhoAlt'] = array($this->getParam("cod") => -1);
            }

            // Atualiza o plano de pagamento
            if (count($totalCarrinhoPP) > 0)
            {
                $montante = array_sum($totalCarrinho);
                $parcelas = array();
                $total = 0;
                $quantidadeParcela = count($_SESSION['carrinhoPPAlt'][$this->getParam("cod")]);
                foreach (range(1, $quantidadeParcela) as $num_parcela)
                {
                    $parcelas[] = array(
                        'valor' => round($montante / $quantidadeParcela, 2)
                    );

                    $total += $parcelas[$num_parcela - 1]['valor'];
                }

                $ultimaKey = end(array_keys($_SESSION['carrinhoPPAlt'][$this->getParam("cod")]));
                $parcelas[$ultimaKey]['valor'] = $total > $montante ? $parcelas[$ultimaKey]['valor'] - ($total - $montante) : $parcelas[$ultimaKey]['valor'] + ($montante - $total);

                foreach ($_SESSION['carrinhoPPAlt'][$this->getParam("cod")] as $keyPP => $valuePP)
                {
                    $dadosP[] = array(
                        "data_cad" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyPP]["data_cad"],
                        "data_alt" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyPP]["data_alt"],
                        "codigo_pedido" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyPP]["codigo_pedido"],
                        "numero_parcela" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyPP]["numero_parcela"],
                        "codigo_plano_pagamento" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyPP]["codigo_plano_pagamento"],
                        "codigo_forma_pagamento" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyPP]["codigo_forma_pagamento"],
                        "data_vencimento" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyPP]["data_vencimento"],
                        "valor" => $parcelas[$keyPP]['valor'],
                        "status" => $_SESSION['carrinhoPPAlt'][$this->getParam("cod")][$keyPP]["status"]
                    );
                }

                $_SESSION['carrinhoPPAlt'][$this->getParam("cod")] = $dadosP;
            }
        } // IF 'del'

        if ($this->getParam('ac') == 'alt')
        {
            $appLicenca = strip_tags($_POST['appLicenca']);
            $appAdesao = $conversao->Moeda($_POST['adesao']);
            $appMensalidade = $conversao->Moeda($_POST['mensalidade']);

            if ($item == 'TIQk5PI4KBo6kdidCSR5s')
            {
                if (!$this->validaValorParcelasMdeEasyRen($item, $appLicenca, $appMensalidade))
                {
                    echo $this->msgValidaPreco;
                    return false;
                }

                // if(! $this->validarAdesaoTabelaDePreco( $item, $appLicenca, $appAdesao, 'MD-e EasyRen' )){
                //     echo $this->msgValidaPreco;
                //     return false;
                // }
            }

            $this->carrinhoEditAlt($codigoProspect, $codigoPedido, $item, $appLicenca, $appAdesao, $appMensalidade, $diaVencimento);
        }
    }

    public function planoPagamentoPersonalizado()
    {
        $this->VerificaAcao(2);

        $conversao = new conversaoHelper();

        if ($_POST['totalListaCar'] <= 0)
        {
            echo "/A sua proposta não contém item!";
            exit;
        }

        if (in_array("", $_POST['valorParcela']))
        {
            echo "/O valor da parcela não pode ser vazio ou zero!";
            exit;
        }


        foreach ($_POST["valorParcela"] as $valorP)
        {
            $valorParcela += $conversao->soNumero($valorP);
        }

        if ($conversao->Moeda($valorParcela) < $conversao->soNumero($conversao->Moeda($_POST['totalVenda'])))
        {
            echo "/Somatória das parcelas é menor que o valor total do treinamento!";
            exit;
        }

        if ($conversao->Moeda($valorParcela) > $conversao->soNumero($conversao->Moeda($_POST['totalVenda'])))
        {
            echo "/Somatória das parcelas é maior que o valor total do treinamento!";
            exit;
        }


        if (in_array("", $_POST['dataVencimento']))
        {
            echo "/A data de vencimento e obrigatória para todas as parcelas!";
            exit;
        }

        if (isset($_POST['parcela']))
        {
            foreach ($_POST["valorParcela"] as $valorPR)
            {
                $valorParcelaR += $conversao->Moeda($valorPR);
            }

            $codigoPedido = $this->getParam('codPedido');
            $montante = $valorParcelaR;
            $parcelas = array();
            $total = 0;

            // 29/06/2020 - Thiago Barros | Alteração para correção do problema de negociação de parcelas
            foreach (range(1, count($_POST['parcela'])) as $num_parcela)
            {
                // $parcelas[] = array('valor' => round($montante / count($_POST['parcela']), 2));
                $parcelas[] = [
                    'valor' => $_POST['valorParcela'][($num_parcela - 1)]
                ];

                $total += $parcelas[$num_parcela - 1]['valor'];
            }

            $ultimaKey = end(array_keys($_POST['parcela']));

            $parcelas[$ultimaKey]['valor'] = $total > $montante ? $parcelas[$ultimaKey]['valor'] - ($total - $montante) : $parcelas[$ultimaKey]['valor'] + ($montante - $total);

            //Se sessão carrinhoPP não existir, cria a forma de pagamento
            if (!isset($_SESSION['carrinhoPP']))
            {
                $_SESSION['carrinhoPP'] = array();
            }


            foreach ($_POST['parcela'] as $keyFPP => $valueFPP)
            {
                $valor = $parcelas[$keyFPP]['valor'];
                $dataVencimento = $conversao->ConvDate($_POST['dataVencimento'][$keyFPP]);

                if ($dataVencimento < date('Y-m-d'))
                {
                    $nParcela = ($keyFPP + 1);
                    echo "/A data de vencimento da parcela {$nParcela} não pode ser menor que a data atual!";
                    exit;
                }

                $dadosP[] = array(
                    "data_cad" => $this->DataHora(),
                    "data_alt" => "",
                    "codigo_pedido" => $this->getParam('codPedido'),
                    "numero_parcela" => $_POST['parcela'][$keyFPP],
                    "codigo_plano_pagamento" => $_POST['plano'],
                    "codigo_forma_pagamento" => $_POST['formaPagamento'][$keyFPP],
                    "data_vencimento" => $dataVencimento,
                    "valor" => $valor,
                    "status" => 1
                );
            }


            $_SESSION['carrinhoPP'][$codigoPedido] = $dadosP;

            $db = new propostaModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_plano_pagamento" => $_POST['plano']
                ),
                "codigo =" . $this->getParam('codPedido')
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇAO', $acao = 'ALTEROU O PLANO DE PAGAMENTO PARA CÓDIGO: ' . $_POST['plano']);

            echo "!1/Gravação efetuada com sucesso!";
        }

        echo "/Adicione no minimo uma percela!";
    }

    public function planoPagamentoPersonalizadoAlt()
    {
        $this->VerificaAcao(2);

        $conversao = new conversaoHelper();

        if ($_POST['totalListaCar'] <= 0)
        {
            echo "/A sua proposta não contém item!";
            exit;
        }

        if (in_array("", $_POST['valorParcela']))
        {
            echo "/O valor da parcela não pode ser vazio ou zero!";
            exit;
        }
        $valorParcela = 0;
        foreach ($_POST["valorParcela"] as $valorP)
        {
            $valorParcela += $conversao->soNumero($valorP);
        }

        if ($conversao->Moeda($valorParcela) < $conversao->soNumero($conversao->Moeda($_POST['totalVenda'])))
        {
            echo "/Somatória das parcelas é menor que o valor total do treinamento!";
            exit;
        }

        if ($conversao->Moeda($valorParcela) > $conversao->soNumero($conversao->Moeda($_POST['totalVenda'])))
        {
            echo "/Somatória das parcelas é maior que o valor total do treinamento!";
            exit;
        }

        if (in_array("", $_POST['dataVencimento']))
        {
            echo "/A data de vencimento e obrigatória para todas as parcelas!";
            exit;
        }

        if (isset($_POST['parcela']))
        {
            foreach ($_POST["valorParcela"] as $valorPR)
            {
                $valorParcelaR += $conversao->Moeda($valorPR);
            }

            $codigoPedido = $this->getParam('codPedido');
            $montante = $valorParcelaR;
            $parcelas = array();
            $total = 0;
            // 29/06/2020 - Thiago Barros | Alteração para correção do problema de negociação de parcelas
            foreach (range(1, count($_POST['parcela'])) as $num_parcela)
            {
                // $parcelas[] = array('valor' => round($montante / count($_POST['parcela']), 2));
                $parcelas[] = [
                    'valor' => $conversao->Moeda($_POST['valorParcela'][($num_parcela - 1)])
                ];

                $total += $parcelas[$num_parcela - 1]['valor'];
            }

            $ultimaKey = end(array_keys($_POST['parcela']));

            $parcelas[$ultimaKey]['valor'] = $total > $montante ? $parcelas[$ultimaKey]['valor'] - ($total - $montante) : $parcelas[$ultimaKey]['valor'] + ($montante - $total);

            //Se sessão carrinhoPP não existir, cria a forma de pagamento
            if (!isset($_SESSION['carrinhoPPAlt'][$codigoPedido]))
            {
                $_SESSION['carrinhoPPAlt'][$codigoPedido] = array();
            }


            foreach ($_POST['parcela'] as $keyFPP => $valueFPP)
            {
                $valor = $parcelas[$keyFPP]['valor'];
                $dataVencimento = $conversao->ConvDate($_POST['dataVencimento'][$keyFPP]);

                $dadosP[] = array(
                    "data_cad" => $this->DataHora(),
                    "data_alt" => "",
                    "codigo_pedido" => $codigoPedido,
                    "numero_parcela" => $_POST['parcela'][$keyFPP],
                    "codigo_plano_pagamento" => $_POST['plano'],
                    "codigo_forma_pagamento" => $_POST['formaPagamento'][$keyFPP],
                    "data_vencimento" => $dataVencimento,
                    "valor" => $valor,
                    "status" => 1
                );
            }


            $_SESSION['carrinhoPPAlt'][$codigoPedido] = $dadosP;

            $db = new propostaModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_plano_pagamento" => $this->getParam('codFP')
                ),
                "codigo =" . $codigoPedido
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇAO', $acao = 'ALTEROU O PLANO DE PAGAMENTO PARA CÓDIGO: ' . $this->getParam('codFP'));

            echo "!1/Gravação efetuada com sucesso!";
        }

        echo "/Adicione no minimo uma percela!";
    }

    public function gerarProposta()
    {
        if ($this->GetParam('versaoDoc') == 'novo')
        {
            //gera novamente
            $prop = $this->imprimirProposta($this->getParam('codProposta'));
            echo json_encode(array("urlDoc" => $prop));
            //$logs = new logsAplicacaoHelper();
            //$logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'GEROU DOCUMENTO', $acao = 'GEROU O CONTRATO PARA O PEDIDO CÓDIGO: '.$this->getParam('codProposta'));
        }
        else
        {
            $where = ' tipoDocumento = 2 and codigoPedido = ' . $this->getParam('codProposta');
            $documentoGerado = new documentoGeradoModel();
            $doc = $documentoGerado->read(null, null, null, null, $where, null, 'codigo DESC', 1);

            if (count($doc) > 0)
            {
                //retorna o codigo do contrato que ja foi gerado para ser reimprido
                if ($this->GetParam('tipoSaida') == 'email')
                {
                    //consulta dados da proposta para pegar nome do cliente e da revenda
                    $proposta = new propostaModel();
                    $listaProposta = $proposta->consultaPropostaImprimir(null, null, null, null, 'pedido.codigo = ' . $this->getParam('codProposta') . ' and itensPedido.status !=2', null, null, null);

                    // $listaDeEmail = implode(";", $_POST['email']);
                    $listaDeEmail = $_POST['email'];

                    $awsDownload = new awsHelper();
                    $awsDownload->setNomeArquivo($doc[0]['anexo']);
                    $awsDownload->setNomeBucket(model::configuracao()['bucketAction']['anexoPedido']);
                    $arquivoProposta = $awsDownload->linkArquivo();

                    $arquivoProposta = file_get_contents($arquivoProposta);

                    $caminho = DIR_APLICACAO . '/uploads/propostaTemp/';
                    $nomeArquivo = 'propostaRensoftware' . $listaProposta[0]['codigo'] . date('i-m-d-y') . '.pdf';

                    file_put_contents($caminho . $nomeArquivo, $arquivoProposta);

                    $this->enviaEmail([$caminho . $nomeArquivo], $listaDeEmail, $listaProposta[0]['nome_cliente'], $listaProposta[0]['nomeUnidade']);

                    unlink($caminho . $nomeArquivo);
                }
                else
                {
                    echo json_encode(array("codigoDoc" => $doc[0]['codigo']));
                }
            }
            else
            {
                //gera novamente
                echo json_encode(array("codigoDoc" => 0));
            }
        }
    }

    public function imprimirProposta()
    {
        $proposta = new propostaModel();
        $listaProposta = $proposta->consultaPropostaImprimir(null, null, null, null, 'pedido.codigo = ' . $this->getParam('codProposta') . ' and itensPedido.status !=2', null, null, null);

        //consulta cidade da revenda
        $cidade = new cidadeModel();
        $cidadeRevenda = $cidade->consultaCidadeUf(null, null, null, null, 'cidade.codigo =' . $listaProposta[0]['codCidadeUnidade'], null, null, null);

        $whereDocumento = 'nome = "proposta"';

        if ($listaProposta[0]['pedidoEasyRen'] == 's')
        {
            $whereDocumento = 'nome = "PropostaEasyRen"';
        }

        //consulta o modelo da proposta no banco
        $db = new modeloDocumentoModel();
        $documento = $db->consultaModeloDocumento(null, null, null, null, $whereDocumento, null, 'codigo DESC', 1);

        foreach ($documento as $modeloAnexo)
        {
            $ConteudoHtml = base64_decode($modeloAnexo['html']);
            preg_match("@<head>(.*?)</head>@si", $ConteudoHtml, $matches);
            $documentoHeadHtml .= $matches[1];

            preg_match('/<body[^>]*>(.*?)<\/body>/is', $ConteudoHtml, $matches);
            $documentoBodyHtml .= $matches[1];
        }

        //consulta a capa da proposta
        $capaDocumento = $db->consultaModeloDocumento(null, null, null, null, 'nome = "capaProposta"', null, 'codigo DESC', 1);

        foreach ($capaDocumento as $capaModeloAnexo)
        {
            $capaConteudoHtml = base64_decode($capaModeloAnexo['html']);
            preg_match("@<head>(.*?)</head>@si", $capaConteudoHtml, $matches);
            $capaHeadHtml .= $matches[1];

            preg_match('/<body[^>]*>(.*?)<\/body>/is', $capaConteudoHtml, $matches);
            $capaBodyHtml .= $matches[1];
        }

        //consulta o modelo da tabela de itens do pedido
        $modeloTabelaProdutosPedido = $db->consultaModeloDocumento(null, null, null, null, 'nome = "tabelaItensPedido"', null, 'codigo DESC', 1);

        foreach ($modeloTabelaProdutosPedido as $tabelaProdutosPedido)
        {
            $tabelaConteudoHtml = base64_decode($tabelaProdutosPedido['html']);
            preg_match("@<head>(.*?)</head>@si", $tabelaConteudoHtml, $matches);
            $tabelaHeadHtml .= $matches[1];

            preg_match('/<body[^>]*>(.*?)<\/body>/is', $tabelaConteudoHtml, $matches);
            $tabelaBodyHtml .= $matches[1];
        }

        $bucket = model::configuracao()['bucketAction'];
        //lista com os itens da proposta
        foreach ($this->queryUnique($listaProposta, 'codigo_produto') as $itemProposta)
        {
            $totalAd[] = $itemProposta['valorAdesao'];
            $totalMen[] = $itemProposta['valorMensalidade'] * $itemProposta['qtdLicenca'];
            $totalGeral[] = $itemProposta['totalAdesao'] + $itemProposta['totalMensalidade'];

            //verifica se o icone do app existe no bucket
            $testeUrl = $this->testaUrl($bucket['urlS3'] . $bucket['bucketIcone'] . "/" . $bucket['pastaIcone'] . "/" . $itemProposta['imagemAplicativo']);

            if ($testeUrl && $itemProposta['imagemAplicativo'])
            {
                $icone = '<img src="' . $bucket['urlS3'] . $bucket['bucketIcone'] . "/" . $bucket['pastaIcone'] . "/" . $itemProposta['imagemAplicativo'] . '" style="width:100px; height:100px; float:left;">';
            }
            else
            {
                $icone = '<img src="' . $bucket['urlS3'] . $bucket['bucketIcone'] . "/" . $bucket['pastaIcone'] . '/padrao.jpg" style="width:34mm; height:34mm; float:left;">';
            }

            //a variavel $itensTabela recebe uma tabela para cada item do pedido. Nesta mesma função é feito um replace para subtituir as variaveis da tabela pelo conteudo do pedido que vem do banco.
            $item = array(
                'RnomeAplicativoR' => $itemProposta['nomeAplicativo'],
                'RimagemAplicativoR' => $icone,
                'RdescricaoAplicativoR' => $itemProposta['observacaoAplicativo'],
                'RqtdLicencaAplicativoR' => $itemProposta['qtdLicenca'],
                'RtotalAdesaoAplicativoR' => number_format($itemProposta['valorAdesao'], 2, ',', '.'),
                'RmensalidadeAplicativoR' => number_format($itemProposta['valorMensalidade'], 2, ',', '.'),
                'RtotalMensalidadeAplicativoR' => number_format($itemProposta['valorMensalidade'] * $itemProposta['qtdLicenca'], 2, ',', '.')
            ); //lista de variaveis que serao subtituidas dentro do html

            $itensTabela .= str_replace(array_keys($item), array_values($item), $tabelaBodyHtml); //a variavel $itensTabela recebe todos os itens do pedido
        }

        //aqui é substituido a variavel pelo numero da proposta na capa
        $capaBodyHtml = str_replace('RnumeroPropostaR', $this->converteData->formataNumeroPedido($listaProposta[0]['codigo'], 5), $capaBodyHtml);

        $htmlFinal = '</html>
      <head><meta HTTP-EQUIV=""Content-Type"" CONTENT=""text/html; charset=utf-8"" />' . $documentoHeadHtml . '</head>
      <body>
      ' . $capaBodyHtml . '
        <page backtop="22mm" backbottom="25mm" backleft="15mm" backright="15mm" style="font-size:4mm;">

          <page_header>
          <div style="margin-left:15mm; margin-right:10mm; width:177mm; background-image:url(' . $bucket['urlS3'] . $bucket['cabecalhoDocumentos'] . "/" . $bucket['pastaCabecalhoDocumentos'] . '/topoRenProposta.jpg)">
          <br><br><br>         
          <div style="margin-left:160mm;">Nº ' . $this->converteData->formataNumeroPedido($listaProposta[0]['codigo'], 5) . '</div>
          <br>
          </div>
          
          </page_header>

          <page_footer>
          <div style="margin-left:10mm; margin-right:10mm; width:190mm;"><img style="width:185mm;" src="' . $bucket['urlS3'] . $bucket['cabecalhoDocumentos'] . "/" . $bucket['pastaCabecalhoDocumentos'] . '/rodapeRen.jpg"> <div style="padding-top:8mm;">[[page_cu]]</div></div>
          </page_footer>

          ' . $documentoBodyHtml . '
        </page>
      </body></html>';

        $dia = date('d');
        $mes = $this->converteData->mes(date('m'));
        $ano = date('Y');
        $dataAtual = $dia . ' de ' . $mes . ', ' . $ano;

        //consulta o parcelamento do pedido
        $parcelas = new planoPagamentoPersonalizadoModel();
        $itensParcelas = $parcelas->consultaplanoPagamentoPersonalizado(null, null, null, null, 'planoPagamentoPersonalizado.codigo_pedido = ' . $this->getParam('codProposta') . ' and planoPagamentoPersonalizado.status = 1', null, 'planoPagamentoPersonalizado.numero_parcela ASC', null);
        //$itensParcelas = $parcelas->consultaplanoPagamentoPersonalizado( null, null, null, null, 'codigo_pedido ='.$this->getParam('pedido')., null, null, null );
        foreach ($itensParcelas as $prestacao)
        {
            //esta variavel recebe as parcelas
            $parcelas = '<tr style="height:15.287mm;">
            <td style="border-bottom:solid 0.4mm #e9e9e9;"><div style="width:28.124mm; text-align:center; padding-top:3mm; padding-bottom:3mm;" class="linhas-parcelas-texto"><b>' . $prestacao['numero_parcela'] . '</b></div></td>
            <td style="border-bottom:solid 0.4mm #e9e9e9;"><div style="width:49.124mm; padding-top:3mm; padding-bottom:3mm;" class="linhas-parcelas-texto">R$ <b>' . number_format($prestacao['valor'], 2, ',', '.') . '</b></div></td>
            <td style="border-bottom:solid 0.4mm #e9e9e9;"><div style="width:49.124mm; padding-top:3mm; padding-bottom:3mm;" class="linhas-parcelas-texto"><b>' . $prestacao['descricaoFormaPagamento'] . '</b></div></td>
            <td style="border-bottom:solid 0.4mm #e9e9e9;"><div style="text-align:center; padding-top:3mm; padding-bottom:3mm;" class="linhas-parcelas-texto"><b>' . $this->converteData->ConvDate($prestacao['data_vencimento']) . '</b></div></td>
          </tr>';

            $itParcelas = $itParcelas . $parcelas;
        }

        $variaveisDocumento = array(
            'RnomeVendedorR' => $listaProposta[0]['nomeFuncionario'],
            'RemailVendedorR' => $listaProposta[0]['emailFuncionario'],
            'RcelularVendedorR' => $listaProposta[0]['celularFuncionario'],
            'RfoneVendedorR' => $listaProposta[0]['foneFuncionario'],
            'RdataAtualR' => $dataAtual,
            'RnomeClienteR' => $listaProposta[0]['nome_cliente'],
            'RresponsavelClienteR' => $listaProposta[0]['nomeResponsavelEmpresa'],
            'RemailClienteR' => $listaProposta[0]['emailCliente'],
            'RtelefoneClienteR' => $listaProposta[0]['foneCliente'],
            'RconcorrenteClienteR' => $listaProposta[0]['concorrente'],
            'RufClienteR' => $listaProposta[0]['uf'],
            'RcidadeClienteR' => $listaProposta[0]['nomeCidade'],
            'RatividadeClienteR' => $listaProposta[0]['ramoAtividade'],
            'RformaPagamentoR' => $listaProposta[0]['planoPagamento'],
            'RhorasTreinamentoDiarioR' => $listaProposta[0]['horasTreinamentoDiario'],
            'RhorasTreinamentoDiarioExtensoR' => str_replace(" ", "", $this->converteData->formataNumeroExtenso($listaProposta[0]['horasTreinamentoDiario'])),
            'RhorasTreinamentoTotalR' => $listaProposta[0]['horasTreinamentoTotal'],
            'RhorasTreinamentoTotalExtensoR' => str_replace(" ", "", $this->converteData->formataNumeroExtenso($listaProposta[0]['horasTreinamentoTotal'])),
            'RvalidadePropostaR' => $this->converteData->ConvDate($listaProposta[0]['data_vencimento']),
            'RvalorPropostaR' => number_format(array_sum($totalAd), 2, ',', '.'),
            'RvalorMensalidadeR' => number_format(array_sum($totalMen), 2, ',', '.'),
            'RparcelasR' => $itParcelas,
            'RtotalPropostaR' => number_format(array_sum($totalAd), 2, ',', '.'),
            'RcidadeRevendaR' => $cidadeRevenda[0]['nome'],
            'RufRevendaR' => $cidadeRevenda[0]['sigla'],
            'RcargoVendedorR' => $listaProposta[0]['cargo'],
            'RlistaDeProdutosR' => $itensTabela, //aqui é incluido a tabela de produtos do pedido
            //itens de formatação
            'RquebraPaginaR' => '<page pageset="old"></page>', //tag para forçar a quabra de pagina
            'line-height:normal' => '',
            'line-height:' => '',
            //'<style>'              => '',
            //'</style>'              => ''
        );

        $proposta = str_replace(array_keys($variaveisDocumento), array_values($variaveisDocumento), $htmlFinal);

        $nomeArquivo = 'propostaRensoftware' . $listaProposta[0]['codigo'] . date('i-m-d-y') . '.pdf';
        //se o tipo de geração do pdf for print simplesmente abre o pdf numa nova guia
        $pathArquivo = DIR_APLICACAO . '/uploads/propostaTemp/' . $nomeArquivo;
        $exporta = new exportaDadosHelper();
        $exporta->paraPDF($proposta, $pathArquivo, 'P', 'A4', 'pt', true, 'utf-8', 0, 'arial', 'F');

        if ($this->GetParam('tipoSaida') == 'email')
        {
            // $listaDeEmail = implode(";", $_POST['email']);
            $listaDeEmail = $_POST['email'];

            $this->enviaEmail([$pathArquivo], $listaDeEmail, $listaProposta[0]['nome_cliente'], $listaProposta[0]['nomeUnidade']);

            $db = new eventosProspectModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                "codigo_usuario" => $_SESSION['userData']['codigo'],
                "codigo_prospect" => $this->getParam('prospect'),
                "codigo_pedido" => $this->getParam('codProposta'),
                "titulo" => "A Proposta foi enviada ao cliente por email",
                "descricao" => "Após resposta do cliente favor informe se o fechamento foi positivo ou negativo",
                "codigo_status" => $this->getParam('status'),
                "data_prevista" => '',
                "tipo_evento" => 1,
                "status" => 1
            ));
        }

        //grava o nome da proposta gerada no banco de dados
        $documentoGerado = new documentoGeradoModel();
        $documentoGerado->insert(null, array("tipoDocumento" => 2, "codigoPedido" => $listaProposta[0]['codigo'], "dataGeracao" => $this->DataHora(), "anexo" => $nomeArquivo));

        $bucket = model::configuracao();

        require_once(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');
        $awss = new apiAws();
        $awss->upload($pathArquivo, $nomeArquivo, $bucket['bucketAction']['anexoPedido'], 'privado');
        $url = $awss->pegaLink($nomeArquivo, model::configuracao()['bucketAction']['anexoPedido'], 10);

        unlink($pathArquivo);

        return $url;
    }

    private function enviaEmail($arquivo, $email, $cliente, $revenda)
    {

        //consulta template de email no banco de dados
        $db = new modeloDocumentoModel();
        $documento = $db->consultaModeloDocumento(null, null, null, null, 'nome = "movimentoProspect"', null, 'codigo DESC', 1);
        $htmlEmail = base64_decode($documento[0]['html']);

        $parametrosConteudo = array(
            'RtituloEmailR' => '<b>Proposta de licença de software</b>',
            'RcorpoEmailR' => 'Olá sr(a) <b>' . $cliente . '</b>. Segue em anexo a proposta de licença de software enviada por parte da revenda<b> ' . $revenda . '</b>.'
        );

        $conteudo = str_replace(array_keys($parametrosConteudo), array_values($parametrosConteudo), $htmlEmail);

        //manda email para o representante
        $this->contato = new emailHelper();
        $this->contato->setDestinatarios($email)
            ->setUsuarioEnvio('info@rensoftware.com.br')
            ->setSenha('inf1057')
            ->setNomeDestinatario($email)
            ->setNomeRemetente('Rensoftware desenvolvimento de sistemas')
            ->setRemetente('info@rensoftware.com.br')
            ->setAssunto("Proposta licença de software")
            ->setMensagem($conteudo)
            ->setAnexo($arquivo)
            ->enviar();

        header("Location: /eventosProspect/index/" . date('Y') . "/21/cod/" . $this->getParam('prospect') . "/status/" . $this->getParam('status') . "/pedido/" . $this->getParam('codProposta') . "/ac/2/msg/Email enviado com sucesso!/status/1");
    }

    public function verDocumento()
    {
        $documentoGerado = new documentoGeradoModel();
        $doc = $documentoGerado->read(null, null, null, null, 'tipoDocumento =' . $this->GetParam('tipo') . ' and codigoPedido =' . $this->GetParam('pedido'), null, 'codigo DESC', 1);

        require(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');

        $aws = new apiAws();
        $aws->download($doc[0]['anexo'], model::configuracao()['bucketAction']['anexoPedido'], 10);
    }

    public function verificaDocumento()
    {
        $documentoGerado = new documentoGeradoModel();
        $doc = $documentoGerado->read(null, null, null, null, 'tipoDocumento =' . $this->GetParam('tipo') . ' and codigoPedido =' . $this->GetParam('pedido'), null, 'codigo DESC', 1);

        if (count($doc) > 0)
        {
            echo json_encode(true);
        }
        else
        {
            echo json_encode(false);
        }
    }

    public function ultimaVersaoDocumento($pedido)
    {
        $documentoGerado = new documentoGeradoModel();
        $doc = $documentoGerado->read(null, null, null, null, 'tipoDocumento = 2 and codigoPedido =' . $pedido, null, 'codigo DESC', 1);

        require(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');
        $aws = new apiAws();
        $url = $aws->pegaLink($doc[0]['anexo'], model::configuracao()['bucketAction']['anexoPedido'], 10);
        return $url;
    }

    public function setSessionTreinamento()
    {
        if ($_POST)
        {
            $codP = $_POST['codP'];
            $key = $_POST['key'];
            $val = $_POST['val'];


            $_SESSION['treinamento'][$codP][$key] = $val;
        }
    }

    // Ricardo Batista
    // 08/06/2020

    // Ricardo Santos
    // atualização em 01/07/2020
    private function verificaItensVendaEasyren($itensVenda)
    {
        $retorno = true;
        $model = new Model();

        if ($itensVenda)
        {
            $where = "tipoAplicativo = 1";

            $resultado = $model->read(null, null, 'aplicativo', null, $where);

            $resultado = array_column($resultado, 'token');

            if (in_array($resultado, $itensVenda))
            {
                $retorno = false;
            }
        }

        return $retorno;
    }

    private function validaValorParcelasEasyren($tokenProduto, $qtdLicenca, $mensalidade, $adesao)
    {
        //este produto nao possui cobranca de adesao
        /* if($adesao > 0){
          $this->msgValidaPreco = "/O Easyren não possui cobrança de treinamento!";
          return false;
        } */

        $aplicativo = new aplicativoModel();
        $precos = $aplicativo->tabelaDePreco(null, null, null, null, "aplicativo.token='{$tokenProduto}' and precoProduto.quantidade = {$qtdLicenca} ", null, null, null);

        if (count($precos) < 1)
        {
            $this->msgValidaPreco = "/A quantidade de licenças informada não está prevista na tabela de preços do Easyren!";
            return false;
        }

        foreach ($precos as $preco)
        {
            if ($preco['quantidade'] == $qtdLicenca && $mensalidade < $preco['valor'])
            {
                $this->msgValidaPreco = "/O valor da mensalidade do Easyren não pode ser inferior ao estipulado na tabela de preços ou zerados!";
                return false;
            }
        }

        $quantidadeLicencaTabela = array_column($precos, 'quantidade');
        if ($qtdLicenca > max($quantidadeLicencaTabela))
        {
            $valoresMensalidadeTabela = array_column($precos, 'valor');
            $maiorValor = max($valoresMensalidadeTabela);

            if ($mensalidade < $maiorValor / max($quantidadeLicencaTabela))
            {
                $this->msgValidaPreco = "/O valor da mensalidade do Easyren não pode ser inferior ao estipulado na tabela  de preços ou zerado!";
                return false;
            }
        }

        return true;
    }

    private function validaValorParcelasMdeEasyRen($tokenProduto, $qtdLicenca, $mensalidade)
    {
        $aplicativo = new aplicativoModel();
        $precos = $aplicativo->tabelaDePreco(null, null, null, null, "aplicativo.token='{$tokenProduto}' and precoProduto.quantidade = {$qtdLicenca}", null, null, null);

        if (count($precos) < 1)
        {
            $this->msgValidaPreco = "-10/A quantidade de licenças informada não está prevista na tabela de preços do MD-e EasyRen!";
            return false;
        }

        foreach ($precos as $preco)
        {
            if ($preco['quantidade'] == $qtdLicenca && $mensalidade < $preco['valor'])
            {
                $this->msgValidaPreco = "-20/O valor da mensalidade do MD-e EasyRen não pode ser inferior ao estipulado na tabela  de preços!";
                return false;
            }
        }

        return true;
    }

    private function validarAdesaoTabelaDePreco($tokenProduto, $qtdLicenca, $adesao, $nomeApp)
    {
        $aplicativo = new aplicativoModel();
        $precos = $aplicativo->tabelaDePreco(null, null, null, null, "aplicativo.token='{$tokenProduto}' and precoProduto.quantidade = {$qtdLicenca}", null, null, null);

        foreach ($precos as $preco)
        {
            if ($preco['quantidade'] == $qtdLicenca && $adesao < $preco['adesao'])
            {
                $this->msgValidaPreco = "-30/O valor do treinamento do {$nomeApp} não pode ser inferior ao estipulado na tabela  de preços!";
                return false;
            }
        }
        return true;
    }

    public function listaAPlicativos()
    {
        $param = $this->getParam('params');
        $listaApp = null;
        $where = " codigo > 0 and ativo = 1 and status = 1 and comercial = 1 ";
        // $where = " codigo > 0 and ativo = 1 and status = 1 and comercial = 1 and (kit = 'nao' || kit = '') ";
        $aplicativoModel = new aplicativoModel();

        if ($param == '0')
        {
            $listaApp = $aplicativoModel->consultaAplicativoApp(null, ['token as codigo' => '', 'nome' => '',], null, null, $where, null, null, null);
        }
        else
        {
            $where = " {$where} and tipoAplicativo = (select tipoAplicativo from aplicativo where token = '{$param}' limit 1) or codigo = 1049";
            $listaApp = $aplicativoModel->consultaAplicativoApp(null, ['token as codigo' => '', 'nome' => '',], null, null, $where);
        }

        echo json_encode($listaApp);
    }
}
