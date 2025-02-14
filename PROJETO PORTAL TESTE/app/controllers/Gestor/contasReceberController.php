<?php

class contasReceber extends Controller
{
    public function index_Action()
    {
        $filtroContasReceber = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        // Metodo para verificar a menor data que vem do banco de dados.
        $contasReceber = new contasReceberGestorModel();
        $dataVencimentoMinimo = $contasReceber->vencimentoMinimoContasReceber(null, null, "VIEW_controleFinanceiro", null, null, null, null, null, null)[0];
        $vencimentoMinimo = ($dataVencimentoMinimo['vencimento']) ? $dataVencimentoMinimo['vencimento'] : date('Y-m-d');

        // caso exista a menor data vindo do banco de dados, ele a recupera, se não ele atribui a data atual
        $dataInicial = ($filtroContasReceber['dataInicial']) ? conversaoHelper::convDataAmericano($filtroContasReceber['dataInicial']) : $vencimentoMinimo;
        $dataAtual = date('Y-m-d');
        $dataComMaisUmAno = date('Y-m-d', strtotime('+1 year', strtotime($dataAtual)));
        $dataFinal = ($filtroContasReceber['dataFinal']) ? conversaoHelper::convDataAmericano($filtroContasReceber['dataFinal']) : $dataComMaisUmAno;
        //$dataAtual = date('Y-m-d');


        $filtroContasReceber['situacao'] = empty($filtroContasReceber) ? 1 : $filtroContasReceber['situacao'];

        $valor = $filtroContasReceber['situacao'];

        $wherePadrao = " tipo = 1";
    
        $tabelaResultado = "VIEW_controleFinanceiro";

        if ($valor == 1) {
            /*********************************************/
            $wherePadrao .= " and date(dataPagamento) is null and date(vencimento) between '{$dataInicial}' and '{$dataFinal}'";
            /*********************************************/
        } elseif ($filtroContasReceber['situacao'] == '2') {
            /*********************************************/
            $wherePadrao .= " and date(vencimento) = '{$dataAtual}' and dataPagamento is null";
            /*********************************************/
        } elseif ($filtroContasReceber['situacao'] == '3') {
            /*********************************************/
            $wherePadrao .= " and date(vencimento) < '{$dataAtual}' and dataPagamento is null";
            /*********************************************/
        } elseif ($filtroContasReceber['situacao'] == '4') {
            /*********************************************/
            $tabelaResultado = "View_baixaControleFinanceiro";
            $wherePadrao .= " and date(dataPagamento) is not null and date(dataPagamento) between '{$dataInicial}' and '{$dataFinal}'";
            /*********************************************/
        } elseif ($filtroContasReceber['situacao'] == '5') {
            /*********************************************/
            $tabelaResultado = "View_baixaControleFinanceiro";
            $wherePadrao .= " and date(dataPagamento) = '{$dataAtual}'";
            /*********************************************/
        }

        $conversao = new conversaoHelper();
        $filtroContasReceber["cliente"] = empty($filtroContasReceber["cliente"]) ? $conversao->soNumero($filtroContasReceber["nome"]) : $conversao->soNumero($filtroContasReceber["cliente"]);

        if ($filtroContasReceber['nome'] != '') {
            $filtroContasReceberNome = trim($filtroContasReceber['nome']);

            if ($conversao->isInt($filtroContasReceberNome)) {
                $qtdNumero = strlen($filtroContasReceberNome);

                // if ($qtdNumero < 11) {
                //     $wherePadrao .= " AND codigo_cliente = {$filtroContasReceberNome} ";
                // } else {
                //     $filtroContasReceber["cliente"] = $filtroContasReceberNome;
                //     $wherePadrao .= " AND nossoNumero = {$filtroContasReceberNome} ";
                // }

                $filtroContasReceber["cliente"] = $filtroContasReceberNome;
                $wherePadrao .= " AND nossoNumero = {$filtroContasReceberNome} OR codigo_cliente = {$filtroContasReceberNome} ";

            } else {
                $filtroContasReceberNome = str_replace(" ", "%", $filtroContasReceberNome);
                $wherePadrao .= " AND Pessoa LIKE '%{$filtroContasReceberNome}%' ";
            }
        }

        if (!empty($filtroContasReceber["cliente"])) {
            $clienteModel = new clientesModel();
            $cliente = $clienteModel->read(null, ["codigo" => ""], null, null, " LIMPA_CPF_CNPJ(cnpjCpf) = " . $filtroContasReceber["cliente"], null, null, null);

            if (count($cliente) > 0) {
                $wherePadrao .= "AND codigo_cliente = " . $cliente[0]["codigo"];
            }
        }

        if ($tabelaResultado == "VIEW_controleFinanceiro") {
            /*********************************************/
            $dados['resultadoContasReceber'] = $contasReceber->consultaContasReceber(null, null, "VIEW_controleFinanceiro", null, $wherePadrao, "order by vencimento asc", null, 25);
            /*********************************************/
        } elseif ($tabelaResultado == "View_baixaControleFinanceiro") {
            /*********************************************/
            $dados['resultadoContasReceber'] = $contasReceber->consultaContasReceberViewBaixa(null, null, "View_baixaControleFinanceiro", null, $wherePadrao, "order by vencimento asc", null, 25);
            /*********************************************/
        }

        /*********************************************/
        $controleDeLogDeErro = new controleDeErroEnvioBoletoClienteGestorModel();
        $dados['errosDeProcessoDeEnvioDeBoletos'] = $controleDeLogDeErro->listaErrosDeLog();
        /*********************************************/

        $dados['dataVencimentoMinimo'] = $this->converteData->ConvDate($dataInicial);
        $this->view('Gestor/contasReceber/index', $dados);
    }

    public function somarTotaisContasReceber()
    {
        $dataHoje = date('Y-m-d');
        $dataInicial = conversaoHelper::convDataAmericano($_POST['codigoParametro']['dataInicial']);
        $dataFinal = conversaoHelper::convDataAmericano($_POST['codigoParametro']['dataFinal']);

        $contasReceber = new contasReceberGestorModel();
        echo json_encode([
            "valorAberto" => $contasReceber->totalizadorEmAberto($dataInicial, $dataFinal)['ValorAberto'],
            "VencimentoHoje" => $contasReceber->totalizadorVencimentoHoje($dataHoje)['VencimentoHoje'],
            "atrasoHoje" => $contasReceber->totalizadorEmAtrazo($dataHoje)['AtrasoHoje'],
            "pago" => $contasReceber->totalizadorRecebidas($dataInicial, $dataFinal)['valorPago'],
            "pagoHoje" => $contasReceber->totalizadorRecebidasHoje($dataHoje)['pagoHoje'],
        ]);
    }

    public function baixaContaReceber()
    {
        $wherePadrao = "codigo = " . $this->GetParam('codigo');

        $contasPagar = new contasPagarGestorModel();
        $listarConta = $contasPagar->baixaContasPagar(null, null, "VIEW_controleFinanceiro", null, $wherePadrao, null, null, null)[0];
        echo json_encode($listarConta);
    }

    public function cadastrarBaixaContasReceber()
    {
        $conversor = new conversaoHelper();
        $gestorsession = new GestorSession();

        // Verificando se a origem é = a 5
        /*********************************************************************************************************************/
        $resultado = $this->verificarOrigem($_POST['codigo_controleFinanceiro']);
        /*********************************************************************************************************************/

        $valor = ((float)$conversor->Moeda($_POST['ValorPago']));

        if ($valor <= 0) {
            echo $gestorsession->toastErro("Atenção", "O valor informado precisa ser maior que zero.", 4000)->camposErros(['ValorPago'])->toastShow();
            exit;
        }

        $wherePadrao = "codigo = " . $_POST['codigo_controleFinanceiro'];
        $contasPagar = new contasPagarGestorModel();
        $listarConta = $contasPagar->baixaContasPagar(null, null, "VIEW_controleFinanceiro", null, $wherePadrao, null, null, null)[0];

        if (count($listarConta) < 1) {
            echo $gestorsession->toastErro("Atenção", "Lançamento não encontrado.", 4000)->toastShow();
            exit;
        }

        if ($this->VerificaActionGestor(2) == false) {
            if ($valor > round($listarConta['totalDebito'], 2)) {
                echo $gestorsession->toastErro("Atenção", "O valor informado não pode ser maior que o saldo devedor.", 4000)->camposErros(['ValorPago'])->toastShow();
                exit;
            }
        }

        if ($listarConta['dataPagamento'] != null) {
            echo $gestorsession->toastErro("Atenção", "Este lançamento já foi quitado.", 4000)->toastShow();
            exit;
        }

        if ($_POST['localLancamento'] == 1) {
            if (empty($_POST['codigo_contaBancaria'])) {
                echo $gestorsession->toastErro("Atenção", "Não existe caixa aberto.", 4000)->camposErros(['codigo_contaBancaria'])->toastShow();
                exit;
            }
        }

        if (empty($_POST['codigo_contaBancaria'])) {
            echo $gestorsession->toastErro("Atenção", "Campo Conta ou Caixa vazio.", 4000)->camposErros(['codigo_contaBancaria'])->toastShow();
            exit;
        }

        // Este array é para o preenchimento do controle Financeiro
        $arrayDadosControleFinanceiro = [
            "valorPago" => ($valor + $listarConta['valorPago']),
            "codigo_funcionario_logado" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
            "valorRestante" => ($listarConta['totalDebito'] - $valor),
            "codigo_formaPagamento" => $_POST['codigo_formaPagamento'],
        ];

        if ($_POST['localLancamento'] == 2) {
            $arrayDadosControleFinanceiro['codigo_contaBancaria'] = $_POST['codigo_contaBancaria'];
        }

        if (isset($_POST['Haver']) && $valor < round($listarConta['totalDebito'], 2)) {
            $arrayDadosControleFinanceiro['vencimento2'] = date('Y-m-d');
            $lancamento = 1;
            $msgLancamento = "Haver realizado com sucesso!";
        } else {
            if ($this->VerificaActionGestor(1) == false) {
                if ($valor < round($listarConta['totalDebito'], 2)) {
                    echo $gestorsession->toastErro("Atenção", "O valor informado não pode ser menor que o saldo devedor.", 4000)
                        ->camposErros(['ValorPago'])->toastShow();
                    exit;
                }
            }

            // Ricardo Batista 17/02/2020
            $obsMotivoValorMenor = [];

            if ($valor < round($listarConta['totalDebito'], 2)) {
                $arrayDadosControleFinanceiro['valorRestante'] = 0;

                if (!isset($_POST['motivoInformadoValorMenorZero']) || empty($_POST['motivoInformadoValorMenorZero'])) {
                    echo $gestorsession->toastErro("Atenção", "Será necessário informar o motivo do valor informado", 4000)
                        ->camposErros(['ValorPago'])
                        ->executarFuncJs('mostrarCampoMotivo')
                        ->toastShow();
                    exit;
                }

                $obsMotivoValorMenor = [
                    "codigoCliente" => $listarConta['codigo_cliente'],
                    "codigoContasReceber" => $listarConta['codigo'],
                    "nomeUsuario" => $_SESSION['dataEntidade'][0]['nome'],
                    "titulo" => "Motivo do pagamento:",
                    "descricao" => "Quitado com valor menor que o saldo devedor: " . $_POST['motivoInformadoValorMenorZero'],
                    "dataCad" => date('Y-m-d H:i'),
                ];
            }

            // 28/01/2020 Ricardo Batista. Esta ação de ele ser maior ou menor será comentada e ficará em standby
            $arrayDadosControleFinanceiro['dataPagamento'] = date('Y-m-d');
            $lancamento = 0;
            $msgLancamento = "Pagamento realizado com sucesso!";

            $referenciaRepresentante = new refRepresentantesModel();
            $retornoReferencia = $referenciaRepresentante->getCodigoReferencia(date('Y-m-d'));
            $arrayDadosControleFinanceiro['codigo_referencia'] = $retornoReferencia['CODI'];
        }

        $arrayDadoEstornoControleFinanceiro = [
            "codigo_controleFinanceiro" => $listarConta['codigo'],
            "tipo" => $listarConta['tipo'],
            "origem" => $listarConta['origem'],
            // "codigo_cliente"            => $listarConta['codigo_cliente'],
            // "codigo_revenda"            => $listarConta['codigo_revenda'],
            // "codigo_funcionario"        => $listarConta['codigo_funcionario'],
            "codigo_despesaReceita" => $listarConta['codigo_despesaReceita'],
            "codigo_formaPagamento" => $listarConta['codigo_formaPagamento'],
            "codigo_contaBancaria" => $listarConta['codigo_contaBancaria'],
            "tipoPessoa" => $listarConta['tipoPessoa'],
            "numeroDocumento" => $listarConta['numeroDocumento'],
            "emissao" => $listarConta['emissao'],
            "competencia" => $listarConta['competencia'],
            "vencimento" => $listarConta['vencimento'],
            "vencimento2" => $listarConta['vencimento2'],
            "valor" => $listarConta['valor'],
            "valorPago" => $listarConta['valorPago'],
            "valorRestante" => $listarConta['valorRestante'],
            "dataPagamento" => $listarConta['dataPagamento'],
            "percentualJuros" => $listarConta['percentualJuros'],
            "percentualMulta" => $listarConta['percentualMulta'],
            "historico" => $listarConta['historico'],
            "numeroCheque" => $listarConta['numeroCheque'],
            // "codigo_utilizanteCliente"  => $listarConta['codigo_utilizanteCliente'],
            // "codigo_utilizanteLoja"     => $listarConta['codigo_utilizanteLoja'],
            // "codigo_utilizanteRevenda"  => $listarConta['codigo_utilizanteRevenda'],
            "TipoUtilizante" => $listarConta['TipoUtilizante'],
        ];

        $codigoBaixa = ($this->codigoMax('baixaControleFinanceiro') + 1);
        $arrayDadosBaixaControleFinanceiro = [
            "codigo" => $codigoBaixa,
            "codigo_controleFinanceiro" => $listarConta['codigo'],
            "data" => date('Y-m-d'),
            "valor" => $valor,
            "lancamento" => $lancamento,
            "codigo_formaPagamento" => $_POST['codigo_formaPagamento'],
            "codigo_funcionario" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
        ];

        /******************************************************************/
        $codigoAppMaxLancamentoCaixa = ($this->codigoMax('lancamentoCaixa') + 1);
        /**/
        $arrayDadoLancamentoCaixa = [
            /**/
            "codigo" => $codigoAppMaxLancamentoCaixa,
            /**/
            "codigo_caixa" => $_POST['codigo_contaBancaria'],
            /**/
            "codigo_depesaReceita" => $listarConta['codigo_despesaReceita'],
            /**/
            "codigo_formaPagamento" => $_POST['codigo_formaPagamento'],
            /**/
            "data_cad" => date('Y-m-d'),
            /**/
            "valor" => $valor,
            /**/
            "historico" => ($listarConta['historico'] != '') ? $listarConta['historico'] : "Contas a Receber",
            /**/
            "codigo_documentoOrigem" => $codigoBaixa,
            /**/
            "origem" => 1,
            /**/
        ];
        /**/
        if ($_POST['localLancamento'] == '1') {
            $arrayDadoLancamentoCaixa['codigo_aberturaCaixa'] = $_POST['codigo_aberturaCaixa'];
            /**/
        }
        /**/
        $codigoAppMaxLancamentoBanco = ($this->codigoMax('lancamentoBanco') + 1);
        /**/
        $arrayDadoLancamentoBanco = [
            /**/
            "codigo" => $codigoAppMaxLancamentoBanco,
            /**/
            "emissao" => date('Y-m-d'),
            /**/
            "numeroDocumento" => ($listarConta['numeroDocumento'] == "") ? 0 : $listarConta['numeroDocumento'],
            /**/
            "observacao" => $listarConta['historico'],
            /**/
            "tipoLancamento" => "C",
            /**/
            "valor" => $valor,
            /**/
            "codigo_contaBancaria" => $_POST['codigo_contaBancaria'],
            /**/
            "codigo_despesaReceita" => $listarConta['codigo_despesaReceita'],
            /**/
            "codigo_formaPagamento" => $_POST['codigo_formaPagamento'],
            /**/
            "digitacao" => date('Y-m-d'),
            /**/
            "baixa" => date('Y-m-d'),
            /**/
            "processado" => 0,
            /**/
            "origem" => 1,
            /**/
            "codigo_documentoOrigem" => $codigoBaixa,
            /**/
            "vencimento" => $listarConta['vencimento'],
            /**/
        ];
        /**/
        $arrayDadoDetalhesLancamentoBanco = [
            /**/
            "codigo_lancamentoBancario" => $codigoAppMaxLancamentoBanco,
            /**/
            "codigo_utilizantePessoa" => $listarConta['codigo_cliente'],
            /**/
            "tipoUtilizante" => $listarConta['tipoPessoa'],
            /**/
            "valor" => $valor,
            /**/
        ];
        /****************************************************************/

        // Esta indice receberá o codigo da baixa
        $arrayDadoEstornoControleFinanceiro['codigo_baixaControleFinanceiro'] = $codigoBaixa;

        if ($_POST['localLancamento'] == 1) {
            $arrayDadosBaixaControleFinanceiro['codigo_lancamentoCaixa'] = $codigoAppMaxLancamentoCaixa;
        } elseif ($_POST['localLancamento'] == 2) {
            $arrayDadosBaixaControleFinanceiro['codigo_lancamentoBanco'] = $codigoAppMaxLancamentoBanco;
        }

        try {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->update("controleFinanceiro", $arrayDadosControleFinanceiro, "codigo = " . $_POST['codigo_controleFinanceiro']);
            $modelTranzactionOperacao->insert("baixaControleFinanceiro", $arrayDadosBaixaControleFinanceiro);

            $modelTranzactionOperacao->insert("estornoControleFinanceiro", $arrayDadoEstornoControleFinanceiro);

            // Este local servira para verificar o local de lancamento de dados
            if ($_POST['localLancamento'] == '1') {
                $modelTranzactionOperacao->insert("lancamentoCaixa", $arrayDadoLancamentoCaixa);
            } else {
                $modelTranzactionOperacao->insert("lancamentoBanco", $arrayDadoLancamentoBanco);
                $modelTranzactionOperacao->insert("detalhesLancamentoBanco", $arrayDadoDetalhesLancamentoBanco);
            }

            if (count($obsMotivoValorMenor) > 0) {
                $modelTranzactionOperacao->insert("observacaoDebitoCliente", $obsMotivoValorMenor);
            }

            $modelTranzactionOperacao->Db->commit();

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', $msgLancamento, 1000)->redirect($url)->toastShow();
        } catch (PDOException $e) {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function estornarVendas()
    {
        $gestorsession = new GestorSession();
        $estornoGestor = new estornoGestorModel();
        $wherePadrao = " bcf.codigo_controleFinanceiro = " . $this->GetParam('codigo');

        // Este select serve para verificar a quantidade de estorno que existe neste lancamento
        // para que, se for a quantidade 1, ele reseta a data de vencimento2 para null
        $resultadoContarEstorno = $estornoGestor->getContarEstorno(null, null, null, null, $wherePadrao, null, null, null, null);
        $resultadoEstorno = $estornoGestor->getEstornarvendas(null, null, null, null, $wherePadrao, null, null, null)[0];

        if (count($resultadoEstorno['codigo']) < 1) {
            echo $gestorsession->toastErro('', "Desculpe, não foi possível concluir esta operação, por favor tente novamente!", 4000)->toastShow();
            exit;
        }

        $controleFinanceiroEstorno = [
            "origem" => $resultadoEstorno['origem'],
            "vencimento2" => $resultadoEstorno['vencimento2'],
            "valor" => $resultadoEstorno['valor'],
            "valorPago" => $resultadoEstorno['valorPago'],
            "valorRestante" => $resultadoEstorno['valorRestante'],
            "percentualJuros" => $resultadoEstorno['percentualJuros'],
            "percentualMulta" => $resultadoEstorno['percentualMulta'],
            "valorJurosDia" => $resultadoEstorno['valorJurosDia'],
            "valorJurosMes" => $resultadoEstorno['valorJurosMes'],
            "valorJurosTotal" => $resultadoEstorno['valorJurosTotal'],
        ];

        try {
            $codigoParam = $this->GetParam('codigo');
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->update("controleFinanceiro", $controleFinanceiroEstorno, "codigo = {$codigoParam}; SELECT setarDataPagamentoNull({$codigoParam});");

            /*********************************************************************************/
            /**/
            $modelTranzactionOperacao->_tabela = "estornoControleFinanceiro";
            /**/
            $codigoEstono = $resultadoEstorno['codigo_controleFinanceiro'];
            /**/
            if (count($resultadoContarEstorno) == 1) {
                /**/
                $modelTranzactionOperacao->delete("codigo = " . $resultadoEstorno['codigo'] . ";select setarDataPagamentoNull2({$codigoEstono})");
                /**/
            } else {
                /**/
                $modelTranzactionOperacao->delete("codigo = " . $resultadoEstorno['codigo']);
                /**/
            }
            /*********************************************************************************/


            if ($resultadoEstorno['codigo_lancamentoCaixa'] != '') {
                $modelTranzactionOperacao->_tabela = "lancamentoCaixa";
                $modelTranzactionOperacao->delete("codigo = " . $resultadoEstorno['codigo_lancamentoCaixa']);
            } elseif ($resultadoEstorno['codigo_lancamentoBanco'] != '') {
                $lancamentoBanco = new lancamentoBancoGestorModel();
                $resultadoDeletar = $lancamentoBanco->editar(null, null, null, null, "codigo = " . $resultadoEstorno['codigo_lancamentoBanco'], null, 'codigo desc', 1)[0];

                if (count($resultadoDeletar) > 0) {
                    $modelTranzactionOperacao->_tabela = "detalhesLancamentoBanco";
                    $modelTranzactionOperacao->delete("codigo_lancamentoBancario = " . $resultadoDeletar['codigo']);
                }

                $modelTranzactionOperacao->_tabela = "lancamentoBanco";
                $modelTranzactionOperacao->delete("codigo = " . $resultadoEstorno['codigo_lancamentoBanco']);
            }

            $modelTranzactionOperacao->_tabela = "baixaControleFinanceiro";
            $modelTranzactionOperacao->delete("codigo = " . $resultadoEstorno['codigoBaixa']);

            // (24/02/2020 - Thiago Barros) - Inserir histórico no cadastro do cliente desta operação.
            $data = date('d/m/Y');
            $valorTitulo = number_format($controleFinanceiroEstorno['valor'], 2, ',', '.');
            $this->inserirHistoricoCliente($resultadoEstorno['cfcliente_codigo'], "Estorno realizado de contas a receber no valor R$ {$valorTitulo} em {$data}", "Estorno de contas a receber");

            $modelTranzactionOperacao->Db->commit();

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', "Estorno realizado com sucesso!", 1000)->redirect($url)->toastShow();
        } catch (PDOException $e) {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', "Erro ao realizar o estorno!", 4000)->toastShow();
        }
    }

    public function selecionaConta()
    {
        $contaBancaria = new contaBancariaModel();
        $listarContas = $contaBancaria->selecinaContaBancaria(null, ["codigo" => "", "CONCAT('Ag: ',agencia,' - Conta: ',conta) as nome" => ""], null, null, null, null, null, null);
        echo json_encode($listarContas);
    }

    public function selecionaFormaPagamentoBaixa()
    {
        $formaPagamentos = new formasPagamentoGestorModel();
        $listar = $formaPagamentos->getFormaPagamentoContasPagar(null, ["codigo" => "", "descricao as nome" => ""], null, null, null, null, null, null);
        echo json_encode($listar);
    }

    public function novo()
    {
        //$model = new contaBancariaModel();
        //$getAll = $model->selecinaContaBancaria();
        $contaBacaria = new contaBancariaModel();

        $colunas = [
            "contaBancaria.codigo" => "",
            "CONCAT('Ag: ', contaBancaria.agencia, ' - Conta: ', contaBancaria.conta, ' - ', banco.nome, ' - ', CASE WHEN contaBancaria.tipo_produto_faturamento = 1 THEN 'EasyRen' WHEN contaBancaria.tipo_produto_faturamento = 0 THEN 'enterpryse' ELSE 'não definido' END) as nome" => ""
        ];
        $join = "INNER JOIN banco ON banco.codigo = contaBancaria.codigo_banco";

        $where = "contaBancaria.status = '1' ";
        
        $resultadoContaBancaria = $contaBacaria->selecinaContaBancaria(null, $colunas, 'contaBancaria', $join , $where);

        $formaPagamento = new formasPagamentoGestorModel();
        $resultadoFormaPagamento = $formaPagamento->getFormaPagamentoContasPagar(null, ['codigo' => '', 'descricao nome' => '',] , null, null, null, null, null, null);

        $dados['formaPagamento'] = $resultadoFormaPagamento;

        $dados['contasBancaria'] = $resultadoContaBancaria;
        $this->view('Gestor/contasReceber/novo', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();

        if (empty($_POST['emissao'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Emissão está vazio", 4000)->camposErros(['emissao',])->toastShow();
            exit;
        }

        if (empty($_POST['vencimento'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Vencimento está vazio", 4000)->camposErros(['vencimento',])->toastShow();
            exit;
        }

        $dataEmissao = conversaoHelper::convDataAmericano($_POST['emissao']);
        if ($dataEmissao < date('Y-m-d')) {
            echo $gestorsession->toastErro("Atenção", "Data de emissão inválida", 4000)->camposErros(['emissao',])->toastShow();
            exit;
        }

        $dataVencimento = conversaoHelper::convDataAmericano($_POST['vencimento']);
        if ($dataVencimento < date('Y-m-d')) {
            echo $gestorsession->toastErro("Atenção", "Data de Vencimento inválida", 4000)->camposErros(['vencimento',])->toastShow();
            exit;
        }

        if ($dataVencimento < $dataEmissao) {
            echo $gestorsession->toastErro("Atenção", "A data de vencimento não pode ser menor que a data de Emissão.", 4000)->camposErros(['emissao', 'vencimento',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_formaPagamento'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Forma de Pagamento está vazio", 4000)->camposErros(['codigo_formaPagamento',])->toastShow();
            exit;
        }

        if (empty($_POST['valor'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Valor está vazio", 4000)->camposErros(['valor',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_contaBancaria'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Conta Bancaria está vazio", 4000)->camposErros(['codigo_contaBancaria',])->toastShow();
            exit;
        }

        if (empty($_POST['validaPessoa'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Pessoa está vazio", 4000)->camposErros(['validaPessoa',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_despesaReceita'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Conta Despesa está vazio", 4000)->camposErros(['codigo_despesaReceita',])->toastShow();
            exit;
        }

        if (empty($_POST['tipoPessoa'])) {
            echo $gestorsession->toastErro("Atenção", "Tipo de Pessoa Inválido", 4000)->camposErros(['tipoPessoa',])->toastShow();
            exit;
        }

        if (empty($_POST['codigotipoPessoa'])) {
            echo $gestorsession->toastErro("Atenção", "Codigo de Pessoa Inválido", 4000)->camposErros(['codigotipoPessoa',])->toastShow();
            exit;
        }

        $percentualJuros = $conversor->Moeda($_POST['percentualJuros']);
        $percentualMulta = $conversor->Moeda($_POST['percentualMulta']);
        $dadosEnviarcontroleFinanceiro = [
            "tipo" => 1,
            "codigo_funcionario_logado" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],

            "tipoPessoa" => 1,
            "codigo_cliente" => $_POST['codigotipoPessoa'],
            "CodigoPessoa" => $_POST['codigotipoPessoa'],

            "codigo_despesaReceita" => $_POST['codigo_despesaReceita'],
            "codigo_formaPagamento" => $_POST['codigo_formaPagamento'],
            "codigo_contaBancaria" => $_POST['codigo_contaBancaria'],
            "numeroDocumento" => $_POST['numeroDocumento'],
            "emissao" => $dataEmissao,
            "vencimento" => $dataVencimento,
            "valor" => $conversor->Moeda($_POST['valor']),
            "valorRestante" => $conversor->Moeda($_POST['valor']),
            "percentualJuros" => ($percentualJuros),
            "percentualMulta" => ($percentualMulta),
            "historico" => $_POST['historico'],

            "codigo_utilizanteCliente" => $_POST['codigotipoPessoa'],
            "codigoUtilizantePessoa" => $_POST['codigotipoPessoa'],
            "TipoUtilizante" => 1,
        ];


        try {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->insert("controleFinanceiro", $dadosEnviarcontroleFinanceiro);

            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/contasReceber/index_action');
            echo $gestorsession->toastSucesso('Sucesso', "Registro cadastrado com sucesso!", 1000)->redirect($url)->toastShow();
        } catch (PDOException $e) {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    // Funções responsáveis para buscar a lista de pessoas
    public function buscarPessoaFunction()
    {
        $conversao = new conversaoHelper();
        $codigoPessoa = "codigo > 0 and ativo = 1";
        if ($conversao->isInt($_POST['codigoParametro'])) {
            $codigoPessoa .= " and LIMPA_CPF_CNPJ(numeroDocumento) = '" . $conversao->soNumero($_POST['codigoParametro']) . "' or codigo = '" . $conversao->soNumero($_POST['codigoParametro']) . "'";
        } else {
            $codigoPessoa .= " and (razao like '" . $_POST['codigoParametro'] . "%' or nome like '%" . $_POST['codigoParametro'] . "%' OR LIMPA_CPF_CNPJ(numeroDocumento) = '" . $conversao->soNumero($_POST['codigoParametro']) . "')";
        }
        $codigoPessoa .= " and tipo in(1)";

        $contasPagar = new contasPagarGestorModel();
        $resultadoView = $contasPagar->getPessoaView(null, null, "View_Utilizante", null, $codigoPessoa, null, null, null);
        echo json_encode($resultadoView);
    }

    // FIM - Funções responsáveis para buscar a lista de pessoas

    public function selecionarPessoa()
    {
        $codigoPessoa = "codigo = " . $this->GetParam('codigo') . " and tipo = 1";
        $contasPagar = new contasPagarGestorModel();
        $resultadoView = $contasPagar->getPessoaView(null, null, "View_Utilizante", null, $codigoPessoa, null, null, null)[0];
        echo json_encode($resultadoView);
    }

    public function editar()
    {
        // Verificando se a origem é = a 5
        /*********************************************************************************************************************/
        $gestorsession = new GestorSession();
        $resultado = $this->verificarOrigem($this->GetParam('codigo'));
        if ($resultado == false) {
            $url = $_SERVER['HTTP_REFERER'];
            $gestorsession->flash('erro', "Não é possivel realizar a edição desta conta.")->location($url);
        }
        /*********************************************************************************************************************/

        $wherePadrao = "controleFinanceiro.codigo = " . $this->GetParam('codigo');
        $contasReceber = new contasReceberGestorModel();
        $resultadoEditar = $contasReceber->getEdit(null, null, null, null, $wherePadrao, null, null, null)[0];

        $resultadoEditar['valorRestante'] = number_format($resultadoEditar['valorRestante'], 2, '.', '');
        $dados['resultadoEditar'] = $resultadoEditar;

        $this->view('Gestor/contasReceber/editar', $dados);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();

        // Verificando se a origem é = a 5
        $resultado = $this->verificarOrigem($this->GetParam('codigo'));

        if ($resultado == false) {
            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastErro("Atenção", "Não é possivel realizar a edição desta conta.", 4000)->toastShow();
            exit;
        }

        if (empty($_POST['emissao'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Emissão está vazio", 4000)->camposErros(['emissao',])->toastShow();
            exit;
        }

        if (empty($_POST['vencimento'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Vencimento está vazio", 4000)->camposErros(['vencimento',])->toastShow();
            exit;
        }

        $dataEmissao = conversaoHelper::convDataAmericano($_POST['emissao']);
        $dataVencimento = conversaoHelper::convDataAmericano($_POST['vencimento']);

        if ($dataVencimento < $dataEmissao) {
            echo $gestorsession->toastErro("Atenção", "A data de vencimento não pode ser menor que a data de Emissão.", 4000)->camposErros(['emissao', 'vencimento',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_formaPagamento'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Forma de Pagamento está vazio", 4000)->camposErros(['codigo_formaPagamento',])->toastShow();
            exit;
        }

        if (empty($_POST['valor'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Valor está vazio", 4000)->camposErros(['valor',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_contaBancaria'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Conta Bancaria está vazio", 4000)->camposErros(['codigo_contaBancaria',])->toastShow();
            exit;
        }

        if (empty($_POST['validaPessoaCliente'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Pessoa está vazio", 4000)->camposErros(['validaPessoaCliente',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_despesaReceita'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Conta Despesa está vazio", 4000)->camposErros(['codigo_despesaReceita',])->toastShow();
            exit;
        }

        if (empty($_POST['tipoPessoa'])) {
            echo $gestorsession->toastErro("Atenção", "Tipo de Pessoa Inválido", 4000)->camposErros(['tipoPessoa',])->toastShow();
            exit;
        }

        if (empty($_POST['codigotipoPessoa'])) {
            echo $gestorsession->toastErro("Atenção", "Codigo de Pessoa Inválido", 4000)->camposErros(['codigotipoPessoa',])->toastShow();
            exit;
        }

        $percentualJuros = $conversor->Moeda($_POST['percentualJuros']);
        $percentualMulta = $conversor->Moeda($_POST['percentualMulta']);
        $dadosEnviarcontroleFinanceiro = [
            "codigo_cliente" => $_POST['codigotipoPessoa'],
            "codigo_despesaReceita" => $_POST['codigo_despesaReceita'],
            "codigo_formaPagamento" => $_POST['codigo_formaPagamento'],
            "codigo_contaBancaria" => $_POST['codigo_contaBancaria'],
            "numeroDocumento" => $_POST['numeroDocumento'],
            "emissao" => $dataEmissao,
            "vencimento" => $dataVencimento,
            "valor" => $conversor->Moeda($_POST['valor']),
            "percentualJuros" => ($percentualJuros),
            "percentualMulta" => ($percentualMulta),
            "historico" => $_POST['historico'],
            "CodigoPessoa" => $_POST['codigotipoPessoa'],
        ];

        $wherePadraoEditar = "controleFinanceiro.codigo = " . $this->GetParam('codigo');
        $contasReceber = new contasReceberGestorModel();
        $arrEditar = $contasReceber->getEdit(null, null, null, null, $wherePadraoEditar, null, null, null)[0];

        if (strtotime($arrEditar['vencimento2']) > 0) {
            echo $gestorsession->toastErro("Atenção", "Esse Lançamento não pode ser editado", 9000)->toastShow();
            exit;
        } else {
            $dadosEnviarcontroleFinanceiro['valorRestante'] = $conversor->Moeda($_POST['valor']);
        }

        $resultadoDiferenca = $this->retornoDiferencaEntreDatas($arrEditar['vencimento'], $dataVencimento);

        if ($resultadoDiferenca != 0) {
            $vencimentoDe = date("d/m/Y", strtotime($arrEditar['vencimento']));
            $vencimentoPara = date("d/m/Y", strtotime($dataVencimento));

            $arrayDadosInsertCli[] = [
                "codigoCliente" => $_POST['codigotipoPessoa'],
                "codigoContasReceber" => $this->GetParam('codigo'),
                "nomeUsuario" => $_SESSION['dataEntidade'][0]['nome'],
                "titulo" => "Alteração de data de vencimento:",
                "descricao" => "De: {$vencimentoDe} Para: {$vencimentoPara}",
                "dataCad" => date('Y-m-d H:i'),
            ];
        }

        // if( $arrEditar['codigo_formaPagamento'] != $_POST['codigo_formaPagamento'] ){
        //     $arrayDadosInsertCli[] = [
        //         "codigoCliente"       => $_POST['codigotipoPessoa'],
        //         "codigoContasReceber" => $this->GetParam('codigo'),
        //         "nomeUsuario"         => $_SESSION['dataEntidade'][0]['nome'],
        //         "titulo"              => "Ateração de forma de pagamento",
        //         "descricao"           => "De: {$arrEditar['codigo_formaPagamento']} Para: {$_POST['codigo_formaPagamento']}",
        //         "dataCad"             => date('Y-m-d H:i'),
        //     ];
        // }

        if ($arrEditar['valor'] != $conversor->Moeda($_POST['valor'])) {
            $valorInicial = number_format($arrEditar['valor'], 2, ',', '.');
            $arrayDadosInsertCli[] = [
                "codigoCliente" => $_POST['codigotipoPessoa'],
                "codigoContasReceber" => $this->GetParam('codigo'),
                "nomeUsuario" => $_SESSION['dataEntidade'][0]['nome'],
                "titulo" => "Alteração de valor:",
                "descricao" => "De: {$valorInicial} Para: {$_POST['valor']}",
                "dataCad" => date('Y-m-d H:i'),
            ];
        }

        if ($arrEditar['percentualJuros'] != $percentualJuros) {
            $jurosInicial = number_format($arrEditar['percentualJuros'], 2, ',', '.');
            $arrayDadosInsertCli[] = [
                "codigoCliente" => $_POST['codigotipoPessoa'],
                "codigoContasReceber" => $this->GetParam('codigo'),
                "nomeUsuario" => $_SESSION['dataEntidade'][0]['nome'],
                "titulo" => "Alteração de percetual de juros:",
                "descricao" => "De: {$jurosInicial} Para: {$percentualJuros}",
                "dataCad" => date('Y-m-d H:i'),
            ];
        }

        if ($arrEditar['percentualMulta'] != $percentualMulta) {
            $multaInicial = number_format($arrEditar['percentualMulta'], 2, ',', '.');
            $arrayDadosInsertCli[] = [
                "codigoCliente" => $_POST['codigotipoPessoa'],
                "codigoContasReceber" => $this->GetParam('codigo'),
                "nomeUsuario" => $_SESSION['dataEntidade'][0]['nome'],
                "titulo" => "Alteração de percetual de multa:",
                "descricao" => "De: {$multaInicial} Para: {$percentualMulta}",
                "dataCad" => date('Y-m-d H:i'),
            ];
        }

        // if( $arrEditar['codigo_despesaReceita'] != $_POST['codigo_despesaReceita'] ){
        //     $arrayDadosInsertCli[] = [
        //         "codigoCliente"       => $_POST['codigotipoPessoa'],
        //         "codigoContasReceber" => $this->GetParam('codigo'),
        //         "nomeUsuario"         => $_SESSION['dataEntidade'][0]['nome'],
        //         "titulo"              => "Observação:",
        //         "descricao"           => $_POST['observacao'],
        //         "dataCad"             => date('Y-m-d H:i'),
        //     ];
        // }

        try {
            $codigoEdit = "codigo = " . $this->GetParam('codigo');
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->update("controleFinanceiro", $dadosEnviarcontroleFinanceiro, $codigoEdit);

            if (count($arrayDadosInsertCli) > 0) {
                foreach ($arrayDadosInsertCli as $key => $value) {
                    $modelTranzactionOperacao->insert("observacaoDebitoCliente", $value);
                }
            }

            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/contasReceber/index_action');
            echo $gestorsession->toastSucesso('Sucesso', "Registro editado com sucesso!", 1000)->redirect($url)->toastShow();
        } catch (PDOException $e) {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function contaDespesa()
    {
        $despesaReceita = new despesaReceitaModel();
        $wherePadrao = "tipo = 'C'";
        $resultadoDespesaReceita = $despesaReceita->getDespesaReceitaTelaDeContasPagar(null, ['codigo' => '', 'nome' => '',], null, null, $wherePadrao, null, null, null);
        echo json_encode($resultadoDespesaReceita);
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigoContas = $this->getParam('codigo');

        // Verificando se a origem é = a 5
        /*********************************************************************************************************************/
        $gestorsession = new GestorSession();

        /**
         * Thiago Barros - 24/02/2020
         * Está parte abaixo foi comentada pois não precisa validar a origem do título, o mesmo pode ser excluído desde que o usuário tenha permissão.
         */

        // $resultado = $this->verificarOrigem($this->GetParam('codigo'));
        // if ($resultado == false) {
        //     $url = $_SERVER['HTTP_REFERER'];
        //     echo $gestorsession->toastErro('Erro', "Não é possível excluir esta conta", 8000)->toastShow();
        //     exit;
        // }
        /*********************************************************************************************************************/

        $titulosRemessaModel = new titulosRemessaGestorModel();
        $contasPagar = new contasPagarGestorModel();
        $titulo = $contasPagar->read(null, ['*' => '',], null, null, " codigo in({$codigoContas}) ", null, null, null)[0];

        try {
            $titulosRemessaModel->delete(" codigoControleFinanceiro = {$codigoContas} ");
            $contasPagar->delete(" codigo = {$codigoContas} ");

            // (24/02/2020 - Thiago Barros) - Inserir histórico no cadastro do cliente desta operação.
            $data = date('d/m/Y');
            $valorTitulo = number_format($titulo['valor'], 2, ',', '.');
            $this->inserirHistoricoCliente($titulo['codigo_cliente'], "Título excluído do contas a receber no valor R$ {$valorTitulo} em {$data}", "Exclusão de contas a receber");

            $url = $this->getEstadoUrl('/contasReceber/index_action');
            echo $gestorsession->toastSucesso('Sucesso', 'excluido com sucesso')->redirect($url)->toastShow();
        } catch (PDOException $e) {
            $contasPagar->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $contasPagar->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function lancamentoLocal()
    {
        $tipoLocal = $this->GetParam('tipoLocal');
        if ($tipoLocal == '1') {
            $caixa = new caixaModel();
            $wherePadraoCaixaAberto = "date(ac.dataAbertura) = '" . date('Y-m-d') . "' and date(dataFechamento) is NULL";
            $caixaAbertoListar = $caixa->verificaCaixaAberto(null, ["c. codigo codigo" => "", "c.nome nome" => "", "ac.codigo codigoAbertura" => ""], "aberturaCaixa ac", null, $wherePadraoCaixaAberto, null, null, null);
            echo json_encode($caixaAbertoListar);
        } elseif ($tipoLocal == '2') {
            $contaBancaria = new contaBancariaModel();
            $listarContas = $contaBancaria->selecinaContaBancaria(null, ["codigo" => "", "CONCAT('Ag: ',agencia,' - Conta: ',conta) as nome" => ""], null, null, null, null, null, null);
            echo json_encode($listarContas);
        }
    }

    public function lancamentoCaixaAberto()
    {
        $codigo = $this->GetParam('codigo');
        $caixa = new caixaModel();
        $wherePadraoCaixaAberto = "c.codigo = {$codigo} and date(ac.dataAbertura) = '" . date('Y-m-d') . "' and date(dataFechamento) is NULL";
        $caixaAbertoListar = $caixa->verificaCaixaAberto(null, ["ac.codigo" => "",], "aberturaCaixa ac", null, $wherePadraoCaixaAberto, null, 1, "ac.codigo desc")[0];
        echo json_encode($caixaAbertoListar);
    }

    private function acessoRelatorios($param)
    {
        if ($this->VerificaActionGestor($param) == false) {
            $gestorsession = new GestorSession();
            $uri = "/Gestor/inicio/index/" . date('Y') . "/134";
            $gestorsession->toastAlerta("erro", "Você não tem acesso a esse recurso")->location($uri)->toastShow();
        };
    }

    public function relatorios()
    {
        $this->acessoRelatorios(12);
        $conv = new conversaoHelper();
        $dados['dataPeriodoInicial'] = $conv->ConvDate($conv->dataInicioFimMes(date('m'))[0]);
        $dados['dataPeriodoFinal'] = $conv->ConvDate($conv->dataInicioFimMes(date('m'))[1]);

        $referencia = new refRepresentantesModel();
        $dados['referencia'] = $referencia->getCodigoReferenciaGestor(date('Y-m-01', strtotime('-1 months')), null);

        $this->view('Gestor/contasReceber/relatorios/relatorios', $dados);
    }

    public function selecionaClienterelatorio()
    {
        $nome = $this->GetParam('nome');

        $where = "tipo = 1";

        if ($nome != '') {
            $where .= " and nome like '%{$nome}%'";
        }

        $contasReceber = new contasReceberGestorModel();
        $getClientelistar = $contasReceber->getClienteView(null, null, null, null, $where, null, null, null);
        echo json_encode($getClientelistar);
    }

    public function filtrarPorCliente()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $dataInicial = ($filtro['dataInicial']) ? conversaoHelper::convDataAmericano($filtro['dataInicial']) : date('Y-m-d');
        $dataFinal = ($filtro['dataFinal']) ? conversaoHelper::convDataAmericano($filtro['dataFinal']) : date('Y-m-d');

        $where = "vc.tipo = 1";

        if ($filtro['cliente'] != '') {
            $where .= " and vc.codigo_cliente = " . $filtro['cliente'];
        }

        if ($filtro['tipo'] == 'pago') {
            $where .= " and vc.dataPagamento is not null";
        } elseif ($filtro['tipo'] == 'naoPago') {
            $where .= " and vc.dataPagamento is null";
        }

        $where .= " and date(vc.vencimento) between '{$dataInicial}' and '{$dataFinal}'";

        $relatorio = new contasReceberGestorModel();

        $dados['relatorioListar'] = $relatorio->getClienteViewControleFinanceiro(null, null, null, null, $where, null, "date(vc.vencimento)", null);


        $this->view('Gestor/contasReceber/relatorios/FiltrarPorCliente', $dados);
    }

    public function filtrarPorRevenda()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $whereFiltro = " vcft.pagamento is not null AND unidade.codigo > 0 and vcft.codigo_referencia in({$filtro['referencia']}) ";
        $whereCD = " CODI_REFERENCIA in('{$filtro['referencia']}') ";

        $unidade = null;
        if ($filtro['revenda'] != '') {
            $unidade = $filtro['revenda'];
            $whereFiltro .= ' and unidade.codigo = ' . $filtro['revenda'];
        } else {
            $whereFiltro .= ' and unidade.codigo != 1';
        }

        if ($filtro['tipo'] == 'pago') {
            $whereFiltro .= " and (vcft.dataBaixaComissao is not null AND date(vcft.dataBaixaComissao) <> '0000-00-00') ";
        } elseif ($filtro['tipo'] == 'naoPago') {
            $whereFiltro .= " and (vcft.dataBaixaComissao is null OR date(vcft.dataBaixaComissao) = '0000-00-00') ";
        }

        $groupBy = 'percentualComissao';
        if ($filtro['opcao'] == 'D') {
            $groupBy = 'codigo';
        }

        $relatorio = new contasReceberGestorModel();
        $lista_titulos = $relatorio->comissaoRepresentanteConsolidado($whereFiltro, $groupBy);

        $debitos = new debitoRepresentanteModel();
        $dados['debitos'] = $debitos->totalDebitos($whereCD);

        $creditos = new creditoRepresentanteModel();
        $dados['creditos'] = $creditos->totalCreditos($whereCD);

        $dados['lista'] = $lista_titulos;
        $dados['tipo'] = $filtro['opcao'];
        $dados['tipo_relatorio'] = $filtro['tipo'];
        $dados['unidade'] = $unidade;

        $this->view('Gestor/contasReceber/relatorios/FiltrarPorRevenda', $dados);
    }

    public function filtrarDebitoPorRevenda()
    {
        $this->acessoRelatorios(12);
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = " unidade.status = 1 AND unidade.codigo > 0 AND debitoRepresentante.ORIGEMLANCAMENTO = 1 AND REF_REPRESENTANTE.REF_MES = '{$filtro["mes"]}' AND REF_REPRESENTANTE.REF_ANO = '{$filtro['ano']}' ";
        if (!empty($filtro['revenda'])) {
            $where .= " AND unidade.codigo in({$filtro['revenda']}) ";
        }

        $relatorio = new contasReceberGestorModel();
        $debitos = $relatorio->getContasReceber(
            null,
            [
                'unidade.codigo unidadeCodigo' => '',
                'unidade.nome unidadeNome' => '',
                'REF_REPRESENTANTE.CODI' => '',
                'REF_REPRESENTANTE.DATAINICIAL' => '',
                'REF_REPRESENTANTE.DATAFINAL' => '',
                'debitoRepresentante.CODI' => '',
                'debitoRepresentante.CODI_REPRESENTANTE' => '',
                'debitoRepresentante.NOMECLIENTE' => '',
                'debitoRepresentante.CNPJ' => '',
                'debitoRepresentante.DATAEMISSAO' => '',
                'debitoRepresentante.VALORTOTAL' => '',
                'debitoRepresentante.TIPODEBITO' => '',
            ],
            'debitoRepresentante',
            "
                inner join REF_REPRESENTANTE on REF_REPRESENTANTE.CODI = debitoRepresentante.CODI_REFERENCIA 
                inner join unidade on unidade.codigo = debitoRepresentante.CODI_REPRESENTANTE
                inner join cliente on cliente.cnpjCpf = debitoRepresentante.CNPJ
            ",
            $where,
            " GROUP BY unidade.codigo ",
            null,
            null
        );

        $dados['debitos'] = $debitos;
        $dados['info'] = [
            date("{$filtro['ano']}-{$filtro["mes"]}-01"),
            date("{$filtro['ano']}-{$filtro["mes"]}-t")
        ];

        $this->view('Gestor/contasReceber/relatorios/FiltrarDebitorPorRevenda', $dados);
    }

    public function relatorioPromessasPagamento()
    {
        $this->acessoRelatorios(12);
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = " promensaPagamento.codigo > 0 ";

        if (isset($filtro['cliente']) && $filtro['cliente'] != '') {
            $where .= " and controleFinanceiro.codigo_cliente = {$filtro['cliente']} ";
        }

        if (isset($filtro['funcionario']) && $filtro['funcionario'] != '') {
            $where .= " and funcionario.codigo = {$filtro['funcionario']} ";
        }

        $tipo_data = 'data_previsao';

        if ($filtro['tipoData'] == 'data_cobranca') {
            $tipo_data = 'data_cobranca';
        }

        if ($filtro['dataInicial'] != '' && $filtro['dataFinal'] != '') {
            $filtroDataInicial = conversaoHelper::convDataAmericano($filtro['dataInicial']);
            $filtroDataFinal = conversaoHelper::convDataAmericano($filtro['dataFinal']);

            $where .= " and promensaPagamento.{$tipo_data} between '{$filtroDataInicial}' and '{$filtroDataFinal}' ";
        }

        if (isset($filtro['somenteAberto']) && $filtro['somenteAberto'] == 'sim') {
            $where .= " and controleFinanceiro.dataPagamento is null ";
        }

        if (isset($filtro['somenteAberto']) && $filtro['somenteAberto'] == 'nao') {
            $where .= " and controleFinanceiro.dataPagamento is not null ";
        }

        $model = new promessaPagamentoGestorModel();
        if ($filtro['modeloRelatorio'] == 'detalhado') {
            $dados['listaPromessas'] = $model->getPromessa($where);
        } else {
            $dados['listaPromessas'] = $model->getPromessaConsolidado($where);
        }

        $this->view('Gestor/contasReceber/relatorios/promessasPagamento', $dados);
    }

    public function selecionarFuncionarioPromessaPagamento()
    {
        $model = new Model();
        $resultado = $model->read(
            null,
            ['funcionario.codigo' => '', 'funcionario.nome' => ''],
            'promensaPagamento',
            'INNER JOIN controleFinanceiro on controleFinanceiro.codigo = promensaPagamento.codigo_titulo
            INNER JOIN funcionario ON funcionario.codigo = promensaPagamento.codigo_usuario',
            'funcionario.tipo_entidade = 1 and funcionario.codigo_unidade = 1',
            'group by funcionario.codigo',
            null,
            null
        );
        echo json_encode($resultado);
    }

    public function selecionaClienteRelatorioPeriodo()
    {
        $nome = $this->GetParam('nome');
        $where = " tipo = 1 ";

        switch ($nome) {
            case 'todos':
                $where .= " and codigo > 0 ";
                break;

            case 'ativo':
                $where .= " and ativo = 1 ";
                break;

            case 'inativo':
                $where .= " and ativo = 0 ";
                break;

            default:
                if (!empty($nome)) {
                    $where .= " and nome like '%{$nome}%' ";
                }
                break;
        }

        $contasReceber = new contasReceberGestorModel();
        $getClientelistar = $contasReceber->getClienteView(null, null, null, null, $where, null, null, null);
        echo json_encode($getClientelistar);
    }

    public function selecionaClientePorTipoRelatorioPeriodo()
    {
        $nome = $this->GetParam('nome');
        $where = " View_Utilizante.tipo = 1 ";

        $tipo = $this->GetParam('tipoCliente');

        if ($tipo) {
            switch ($tipo) {
                case 'easyren':
                    $where .= " and cliente.clienteEasyRen = 1 ";
                    break;

                case 'enterprise':
                    $where .= " and cliente.clienteEasyRen != 1 ";
                    break;

                default:
                    $where .= " ";
                    break;
            }
        }

        if ($nome != '') {
            $where .= " and View_Utilizante.nome like '%{$nome}%'";
        }

        $contasReceber = new contasReceberGestorModel();
        $getClientelistar = $contasReceber->getClienteParaRelatorio(['cliente.codigo' => '', 'cliente.nome' => '',], $where);
        echo json_encode($getClientelistar);
    }

    public function selecionaRevendaRelatorio()
    {
        $resultado = (new contasReceberGestorModel())->read(
            null,
            [
                'unidade.codigo' => '',
                'unidade.nome' => '',
            ],
            'unidade',
            null,
            " unidade.codigo > 0 AND unidade.status = 1 ",
            null,
            null,
            null
        );

        echo json_encode($resultado);
    }

    public function filtrarPorPeriodo()
    {
        $this->acessoRelatorios(12);
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $dataInicial = ($filtro['dataInicial']) ? conversaoHelper::convDataAmericano($filtro['dataInicial']) : date('Y-m-d');
        $dataFinal = ($filtro['dataFinal']) ? conversaoHelper::convDataAmericano($filtro['dataFinal']) : date('Y-m-d');

        $where = "bcf.tipo = 1";

        if ($filtro['cliente'] != '') {
            if ($filtro['cliente'] == 'clienteEasyRen') {
                $where .= " and cliente.clienteEasyRen = 1 ";
            } elseif ($filtro['cliente'] == 'clienteEnterprise') {
                $where .= " and cliente.clienteEasyRen != 1 ";
            } else {
                $where .= " and bcf.codigo_cliente = " . $filtro['cliente'];
            }
        }

        if ($filtro['tipo'] == 'pago') {
            $where .= " and bcf.dataPagamento is not null";
        } elseif ($filtro['tipo'] == 'naoPago') {
            $where .= " and bcf.dataPagamento is null";
        }

        if ($filtro['recorrenciaMens'] == 'recorrenciaSim') {
            $where .= " and bcf.origem in(5) ";
        } elseif ($filtro['recorrenciaMens'] == 'adesao') {
            $where .= " and bcf.origem in(4) ";
        }

        if ($filtro['tipoData'] == 'emissao') {
            $tipoData = 'emissao';
        } elseif ($filtro['tipoData'] == 'vencimento') {
            $tipoData = 'vencimento';
        } else {
            $tipoData = 'vencimento';
        }

        if ($filtro['nossoNumero'] == 'comBoletos') {
            $where .= " and bcf.nossoNumero > 0";
        } elseif ($filtro['nossoNumero'] == 'semBoletos') {
            $where .= " and (bcf.nossoNumero = 0 or bcf.nossoNumero is null)";
        }

        if ($filtro['status_cliente'] == 'ativo') {
            $where .= ' and cliente.ativo = 1 ';
        } elseif ($filtro['status_cliente'] == 'inativo') {
            $where .= ' and cliente.ativo = 0 ';
        }

        $where .= " and date(bcf.{$tipoData}) between '{$dataInicial}' and '{$dataFinal}'";

        $relatorio = new contasReceberGestorModel();
        $dados['relatorioListar'] = $relatorio->getClienteControleFinanceiroPorProduto(null, null, null, null, $where, null, "bcf.Pessoa", null);

        $this->view('Gestor/contasReceber/relatorios/FiltrarPorPeriodo', $dados);
    }

    public function filtrarPorFormaPagamento()
    {
        $this->acessoRelatorios(12);
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $dataInicial = ($filtro['dataInicial']) ? conversaoHelper::convDataAmericano($filtro['dataInicial']) : date('Y-m-d');
        $dataFinal = ($filtro['dataFinal']) ? conversaoHelper::convDataAmericano($filtro['dataFinal']) : date('Y-m-d');
        $formaPagamentoVar = "";
        $where = "bcf.tipo = 1";

        if ($filtro['formaPagamento'] != '') {
            $where .= " and bcf.codigo_formaPagamento = " . $filtro['formaPagamento'];

            $whereFormaPagamento = "codigo = " . $filtro['formaPagamento'];
            $formaPagamento = new formasPagamentoGestorModel();
            $listaForma = $formaPagamento->getFormasPagamentoEditar(null, null, null, null, $whereFormaPagamento, null, null, null)[0];
            $formaPagamentoVar = $listaForma['descricao'];
        }

        if ($filtro['tipo'] == 'pago') {
            $where .= " and bcf.dataPagamento is not null";
        } elseif ($filtro['tipo'] == 'naoPago') {
            $where .= " and bcf.dataPagamento is null";
        }

        if ($filtro['tipoData'] == 'emissao') {
            $tipoData = 'emissao';
        } elseif ($filtro['tipoData'] == 'vencimento') {
            $tipoData = 'vencimento';
        } else {
            $tipoData = 'vencimento';
        }

        if ($filtro['status_cliente'] == 'ativo') {
            $where .= ' and cliente.ativo = 1 ';
        } elseif ($filtro['status_cliente'] == 'inativo') {
            $where .= ' and cliente.ativo = 0 ';
        }

        $where .= " and date(bcf.{$tipoData}) between '{$dataInicial}' and '{$dataFinal}'";

        $relatorio = new contasReceberGestorModel();
        $dados['formaPagamento'] = $formaPagamentoVar;
        $dados['relatorioListar'] = $relatorio->getClienteControleFinanceiroPorProduto(null, null, null, null, $where, null, "bcf.Pessoa", null);

        $this->view('Gestor/contasReceber/relatorios/FiltrarFormaPagamento', $dados);
    }

    public function filtrarPorPagamentoDiario()
    {
        $this->acessoRelatorios(12);
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $dataInicial = ($filtro['dataInicial']) ? conversaoHelper::convDataAmericano($filtro['dataInicial']) : date('Y-m-d');
        $dataFinal = ($filtro['dataFinal']) ? conversaoHelper::convDataAmericano($filtro['dataFinal']) : date('Y-m-d');

        $where = " cf.tipo = 1 ";

        if ($filtro['cliente'] != '') {
            if ($filtro['cliente'] == 'clienteEasyRen') {
                $where .= " and c.clienteEasyRen = 1 ";
            } elseif ($filtro['cliente'] == 'clienteEnterprise') {
                $where .= " and c.clienteEasyRen != 1 ";
            } else {
                $where .= " and cf.codigo_cliente = " . $filtro['cliente'];
            }
        }

        $where .= " and date(bf.dataPagamento) is not null and date(bf.dataPagamento) between '{$dataInicial}' and '{$dataFinal}'";

        $relatorio = new contasReceberGestorModel();
        $dados['relatorioListar'] = $relatorio->getFiltrarPorPagamentoDiario(null, null, null, null, $where, null, " bf.codigo desc", null);

        $this->view('Gestor/contasReceber/relatorios/FiltrarPorPagamentoDiario', $dados);
    }

    public function ConsultaBoletosConciliacao()
    {

        $gestorsession = new GestorSession();
        $mesConsulta = $_POST['mes'];
        $anoConsulta = $_POST['ano'];

        $where = " banco.numero in(1 ,756) ";
        $contaBancariaModel = new contaBancariaModel();
        $listaContasBancarias = $contaBancariaModel->ListaContasBancarias($where);

        if (empty($listaContasBancarias)) {
            echo $gestorsession->toastErro("Atenção", "A nenhuma conta registrada atende a configuração necessária para consumo do serviço", 4000)->toastShow();
            exit;
        }

        
        $codigoConciliacao = ($this->codigoMaxTable('conciliacaoBoletosGestor', 'codigoLoteCociliacao') + 1);
        $this->setCookie("codigoLoteCociliacaoCookie", $codigoConciliacao, "/");

        $contasReceberModel = new contasReceberGestorModel();
        $dadosBoletoConciliacao = $contasReceberModel->TitulosConciliacao($codigoConciliacao, $mesConsulta, $anoConsulta);

        if (!empty($dadosBoletoConciliacao)) {
            //$this->mqttNotifica("Finalizando conciliação bancária", "notifica");

            $dataDelete = date('Y-m-d', strtotime('-3 days'));

            $model = new Model();
            $model->_tabela = "conciliacaoBoletosGestor";
            $model->raw("DELETE FROM {$model->_tabela} WHERE codigo > 0 AND (date(dataConciliacao) <= '{$dataDelete}' OR codigoLoteCociliacao < {$codigoConciliacao})");

            try {
                foreach ($dadosBoletoConciliacao as $conciliacao) {
                    $conciliacao["dataConciliacao"] = date('Y-m-d H:i:s');
                    $model->insert(null, $conciliacao);
                }

                $retorno["status"] = true;
                $retorno["mensagem"] = "Registros de conciliação bancária gravados com sucesso";
            } catch (\Exception $ex) {
                $retorno["status"] = false;
                $retorno["mensagem"] = "Falha ao gravar registros de conciliação bancária";
            }
        } else {
            echo $gestorsession->toastErro('Atenção', "Nenhum boleto encontrado para conciliação" )->redirect($_SERVER['HTTP_REFERER'])->toastShow();
            exit;
        }

        $urlRedirecionamento = "/Gestor/contasReceber/conciliacaoBoletos/" . date("Y") . "/128";
        if ($retorno["status"] == false) {
            echo $gestorsession->toastErro('Atenção', "{$retorno["mensagem"]}" )->redirect($urlRedirecionamento)->toastShow();
            exit;
        }

        echo $gestorsession->toastSucesso('Atenção', "Consulta realizada com sucesso!" , 8000 )->redirect($urlRedirecionamento)->toastShow();
    }

    public function importarArquivoConciliacaoBoleto()
    {
        set_time_limit(0);

        $gestorsession = new GestorSession();
        $modelTranzactionOperacao = new Model();

        try {
            if (isset($_FILES['arquivo']['tmp_name']) != "") {
                $extensao = end(explode('.', $_FILES['arquivo']['name']));
            } else {
                echo $gestorsession->toastErro('Atenção', "Por favor selecione um arquivo com a extensão .xls ou .xlsx", 7000)->toastShow();
                exit;
            }

            $xlsx = new importaExcelHelper($_FILES['arquivo']['tmp_name'], $extensao);
            $arquivo = $xlsx->importar();

            $nossoNumero = [];
            $valorNossoNumero = false;
            $posicaoNossoNumero = null;

            $valorValor = false;
            $posicaoValor = null;

            foreach ($arquivo as $chaveKey => $valorVal) {
                if ($valorNossoNumero == true && $posicaoNossoNumero != null && $valorValor == true && $posicaoValor != null) {
                    $nossoNumero[$chaveKey]['nossonumero'] = $valorVal[$posicaoNossoNumero];
                    $nossoNumero[$chaveKey]['valor'] = $valorVal[$posicaoValor];
                } else {
                    foreach ($valorVal as $k => $v) {
                        if ($v != '') {
                            $nomePosicao = str_replace('ú', 'u', str_replace(' ', '', utf8_encode($v)));

                            if (trim(strtolower($nomePosicao)) === 'nossonumero') {
                                $valorNossoNumero = true;
                                $posicaoNossoNumero = $k;
                                break;
                            }
                        }
                    }

                    foreach ($valorVal as $k1 => $v1) {
                        if ($v1 != '') {
                            $nomePosicao = str_replace(' ', '', utf8_encode($v1));
                            $nomePosicao = trim(strtolower($nomePosicao));

                            if (strpos($nomePosicao, 'valordop') === false) {
                            } else {
                                $valorValor = true;
                                $posicaoValor = $k1;
                                break;
                            }
                        }
                    }
                }
            }

            $nossoNumero = array_filter($nossoNumero, function ($arr) {
                if ($arr['nossonumero'] == '' || $arr['valor'] == '') {
                    return false;
                } else {
                    return true;
                }
            });

            if (count($nossoNumero) < 1) {
                echo $gestorsession->toastErro('Erro', "Arquivo inválido")->toastShow();
                exit;
            }

            $arrDados = [];
            $contasReceber = new contasReceberGestorModel();

            $codigoLoteCociliacao = ($this->codigoMaxTable('conciliacaoBoletosGestor', 'codigoLoteCociliacao') + 1);

            foreach ($nossoNumero as $valor) {
                $where = "codigo > 0 and tipo = 1 and nossoNumero = {$valor['nossonumero']}";

                $resultado = $contasReceber->getContasReceber(null, null, null, null, $where, null, null, null);

                if (count($resultado) > 0) {
                    $ValorMoeda = $valor['valor'];
                    $arrDados[] = [
                        "nossoNumero" => $valor['nossonumero'],
                        "recebido" => $ValorMoeda,
                        "controleFinaceiro_codigo" => $resultado[0]['codigo'],
                        "dataConciliacao" => date('Y-m-d H:i:s'),
                        "codigoLoteCociliacao" => $codigoLoteCociliacao,
                        "status" => $resultado[0]['dataPagamento'] > 0 ? 2 : 1,
                    ];
                } else {
                    $ValorMoeda = $valor['valor'];
                    $arrDados[] = [
                        "nossoNumero" => $valor['nossonumero'],
                        "recebido" => $ValorMoeda,
                        "controleFinaceiro_codigo" => null,
                        "dataConciliacao" => date('Y-m-d H:i:s'),
                        "codigoLoteCociliacao" => $codigoLoteCociliacao,
                        "status" => 1,
                    ];
                }
            }

            if (count($arrDados) > 0) {
                $modelTranzactionOperacao->Db->beginTransaction();

                $dataDelete = date('Y-m-d', strtotime('- 3 days'));
                $modelTranzactionOperacao->raw("delete from conciliacaoBoletosGestor where date(dataConciliacao) <= '{$dataDelete}' and codigo > 0;");

                foreach ($arrDados as $consiliacao) {
                    $modelTranzactionOperacao->insert("conciliacaoBoletosGestor", $consiliacao);
                }

                $modelTranzactionOperacao->Db->commit();
            }

            $this->setCookie("codigoLoteCociliacaoCookie", $codigoLoteCociliacao, '/');

            $ano = date('Y');
            $redirect = "/Gestor/contasReceber/conciliacaoBoletos/{$ano}/128";
            echo $gestorsession->toastSucesso('Lista', "Lista do arquivo de retorno")->redirect($redirect)->toastShow();
        } catch (Exception $e) {
            $modelTranzactionOperacao->Db->rollBack();
            echo $gestorsession->toastErro('Erro', "Não foi possível importar o arquivo de retorno")->toastShow();
        }
    }

    public function totalizadoresConciliacaoBoletos()
    {
        $codigoLoteConciliacao = $this->getCookie("codigoLoteCociliacaoCookie");
        $where = "codigoLoteCociliacao = {$codigoLoteConciliacao}";

        $conciliacao = new contasReceberGestorModel();
        $totalizadores = $conciliacao->totalizadoresCociliacaoBancaria($where);

        $arrDados = [
            'total' => $totalizadores[0]['total'],
            'conciliadosControleFinanceiro' => $totalizadores[0]['conciliadoControleFinanceiro'],
            'conciliadosTitulos' => $totalizadores[0]['conciliadoTitulos'],
            'naoConciliados' => ($totalizadores[0]['total'] - ($totalizadores[0]['conciliadoControleFinanceiro'] + $totalizadores[0]['conciliadoTitulos'])),
        ];

        print(json_encode($arrDados));
    }

    public function conciliacaoBoletos()
    {
        $codigoLoteConciliacao = $this->getCookie("codigoLoteCociliacaoCookie");
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = "cb.codigo > 0 and cb.codigoLoteCociliacao = {$codigoLoteConciliacao}";

        if ($filtro['situacao'] != '') {
            if ($filtro['situacao'] == '2') {
                $where .= " and cb.controleFinaceiro_codigo is not null and cb.controleFinaceiro_codigo != 0";
            } else if ($filtro['situacao'] == '4') {
                $where .= " and cb.tituloSce_codigo is not null and cb.tituloSce_codigo != 0";
            } else if ($filtro['situacao'] == '3') {
                $where .= " and (cb.controleFinaceiro_codigo is null or cb.controleFinaceiro_codigo = 0) and (cb.tituloSce_codigo is null or cb.tituloSce_codigo = 0)";
            }
        }

        $contasReceber = new contasReceberGestorModel();
        $dados['resultado'] = $contasReceber->conciliacaoBacaria($where);

        $this->view('Gestor/contasReceber/conciliacaoBoletos/index', $dados);
    }

    public function baixarAutomatica()
    {
        $gestorsession = new GestorSession();
        $modelTranzactionOperacao = new Model();

        try {
            $referenciaRepresentante = new refRepresentantesModel();
            $retornoReferencia = $referenciaRepresentante->getCodigoReferencia(date('Y-m-d'));

            $where = "cb.codigo > 0";

            $contasReceber = new contasReceberGestorModel();
            $resultado = $contasReceber->conciliacaoBacaria($where);

            foreach ($resultado as $key => $baixar) {
                $wherePadrao = "nossoNumero = '{$baixar['nossoNumero']}' AND tipo = 1 AND (dataPagamento IS NULL OR date(dataPagamento) < 1)";
                $dadosControleFinanceiro = $contasReceber->getContasReceber(null, null, null, null, $wherePadrao, null, null, null);

                if (count($dadosControleFinanceiro) > 0) {
                    $dadosControleFinanceiro = $dadosControleFinanceiro[0];
                    $codigoAppMaxLancamentoBanco = ($this->codigoMax('lancamentoBanco') + 1);
                    $codigoBaixa = ($this->codigoMax('baixaControleFinanceiro') + 1);
                    $dataAtual = date('Y-m-d');
                    $valorPagamentoBoleto = $baixar["recebido"];

                    /**
                     * Thiago Barros - 04/02/2021
                     * Alteração do valor da variavel, sendo que o indice "valorPago" não existe então estava criando registro no banco com valor 0
                     */

                    $arrayDadosControleFinanceiro = [
                        "valorPago" => $valorPagamentoBoleto,
                        "valorRestante" => 0,
                        "dataPagamento" => $dataAtual,
                        "codigo_referencia" => isset($retornoReferencia['CODI']) ? $retornoReferencia['CODI'] : NULL,
                    ];

                    $arrayDadoLancamentoBanco = [
                        "codigo" => $codigoAppMaxLancamentoBanco,
                        "emissao" => $dataAtual,
                        "numeroDocumento" => $baixar['nossoNumero'],
                        "observacao" => 'Recebimento de boleto automático',
                        "tipoLancamento" => "C",
                        "valor" => $valorPagamentoBoleto,
                        "codigo_contaBancaria" => $dadosControleFinanceiro['codigo_contaBancaria'],
                        "codigo_despesaReceita" => $dadosControleFinanceiro['codigo_despesaReceita'],
                        "codigo_formaPagamento" => $dadosControleFinanceiro['codigo_formaPagamento'],
                        "digitacao" => $dataAtual,
                        "baixa" => $dataAtual,
                        "processado" => 0,
                        "origem" => 5,
                        "codigo_documentoOrigem" => $codigoBaixa,
                        "vencimento" => $dadosControleFinanceiro['vencimento'],
                    ];

                    $arrayDadosBaixaControleFinanceiro = [
                        "codigo" => $codigoBaixa,
                        "codigo_controleFinanceiro" => $dadosControleFinanceiro['codigo'],
                        "data" => $dataAtual,
                        "valor" => $valorPagamentoBoleto,
                        "lancamento" => "",
                        "codigo_formaPagamento" => $dadosControleFinanceiro['codigo_formaPagamento'],
                        "codigo_funcionario" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
                        "codigo_lancamentoBanco" => $codigoAppMaxLancamentoBanco,
                    ];

                    $arrayDadoDetalhesLancamentoBanco = [
                        "codigo_lancamentoBancario" => $codigoAppMaxLancamentoBanco,
                        "codigo_utilizantePessoa" => $dadosControleFinanceiro['codigo_cliente'],
                        "tipoUtilizante" => $dadosControleFinanceiro['tipoPessoa'],
                        "valor" => $valorPagamentoBoleto,
                    ];

                    $modelTranzactionOperacao->Db->beginTransaction();

                    $retornoControleFinanceiro = $modelTranzactionOperacao->update("controleFinanceiro", $arrayDadosControleFinanceiro, "codigo = " . $dadosControleFinanceiro['codigo']);
                    $retornoLancamentoBanco = $modelTranzactionOperacao->insert("lancamentoBanco", $arrayDadoLancamentoBanco);
                    $retornoBaixa = $modelTranzactionOperacao->insert("baixaControleFinanceiro", $arrayDadosBaixaControleFinanceiro);
                    $retornoDetalheBanco = $modelTranzactionOperacao->insert("detalhesLancamentoBanco", $arrayDadoDetalhesLancamentoBanco);

                    if ($retornoControleFinanceiro == false || $retornoBaixa == false || $retornoLancamentoBanco == false || $retornoDetalheBanco == false) {
                        $modelTranzactionOperacao->Db->rollBack();
                        $tituloFalha[] = $baixar['nossoNumero'];
                    } else {
                        $modelTranzactionOperacao->Db->commit();
                        $tituloAtualizado[] = $baixar['nossoNumero'];
                    }
                }

                //$titulosSce = $contasReceber->getTituloVinculadoBoleto("000" . $baixar['nossoNumero']);
                $titulosSce = $contasReceber->getTituloVinculadoBoleto( $baixar['nossoNumero']);

                foreach ($titulosSce as $titulosVinculados) {
                    $modelAtualizaTitulo = new Model();
                    //$dadosAtualizaTitulos = ['statusPagamentoGestor' => 1, 'valorRecebidoGestor' => $baixar['recebido']];
                    //$retornoAtualizaTitulo = $modelAtualizaTitulo->update("titulos", $dadosAtualizaTitulos, "codigo = " . $titulosVinculados['codigo']);

                    //if ($retornoAtualizaTitulo == true) {
                        //$tituloFalha[] = $baixar['nossoNumero'];
                    ///} else {
                        $tituloAtualizado[] = $titulosSce;
                    //}
                }
            }

            $mensagemRetorno = "";
            $totalTitulosAtualizados = count( $tituloAtualizado);

            if ($totalTitulosAtualizados > 0) {
                $mensagemRetorno .= " {$totalTitulosAtualizados} título(s) atualizados com sucesso <br>";
            }

            if (count($tituloFalha) > 0) {
                $mensagemRetorno .= " {$totalTitulosAtualizados} título(s) não poderão ser atualizados <br>";
            }

            if (($totalTitulosAtualizados < 1) && count($tituloFalha) < 1) {
                $mensagemRetorno = 'Nenhum título atualizado';
            }

            $codigoLoteConciliacao = $this->getCookie("codigoLoteCociliacaoCookie");
            $modelTranzactionOperacao->raw("DELETE FROM conciliacaoBoletosGestor WHERE codigoLoteCociliacao = {$codigoLoteConciliacao} AND codigo > 0;");

            $this->delCookie("codigoLoteCociliacaoCookie");

            echo $gestorsession->toastSucesso('Sucesso', $mensagemRetorno)->toastShow();
        } catch (Exception $e) {
            $modelTranzactionOperacao->Db->rollBack();
            echo $gestorsession->toastErro('Erro', "Não foi possível importar o arquivo de retorno")->toastShow();
        }
    }

    // Este método verifica a origem para realizar as operações, caso seja de origem 5, ele não realiza as operações;
    private function verificarOrigem($codigoLancamento)
    {
        $contaReceberGestor = new contasReceberGestorModel();
        $whereOrigem = "codigo = {$codigoLancamento}";
        $resultado = $contaReceberGestor->getContasReceber(null, null, null, null, $whereOrigem, null, null, null, null)[0];

        if (($resultado['origem'] == '5' || $resultado['origem'] == '4') && $resultado['nossoNumero'] != 0) {
            return false;
        } else {
            return true;
        }
    }

    public function gerarMensalidade()
    {
        $dataMensalidadeMes = $this->GetParam("mes");
        $dataMensalidadeAno = $this->GetParam("ano");

        $urlDefault = $_SERVER['HTTP_REFERER'];

        $gestorsession = new GestorSession();

        $contasReceber = new contasReceberGestorModel();
        $retornoOperacao = $contasReceber->gerarMensalidadeCliente($dataMensalidadeMes, $dataMensalidadeAno);

        if ($retornoOperacao == true) {
            $remessa = new remessaGestorModel();
            $infoRemessa = $remessa->ListOne(" mesReferencia = {$dataMensalidadeMes} AND anoReferencia = {$dataMensalidadeAno} ", ['max(codigo) as codigo' => '',]);

            $newUrl = "/Gestor/historicoRemessa/index/" . date('Y') . "/160?mes=&ano=&remessa=" . $infoRemessa[0]['codigo'];

            echo $gestorsession->toastSucesso('Sucesso', "Operação executada com sucesso")->redirect($newUrl)->toastShow();
            exit;
        }

        echo $gestorsession->toastErro('Erro', "Não foi possível concluir esta operação.")->redirect($urlDefault)->toastShow();
        exit;
    }

    public function enviarEmailDeMensalidadeGerada()
    {
        $dataEmailMes = $this->GetParam("mes");
        $dataEmailAno = $this->GetParam("ano");
        $msg = "Iniciado envio de e-mails com boleto de mensalidade dos clientes";

        $this->MqttNotifica($msg);
        AsyncHelper::Start();

        $where = "cf.origem = 5 AND cf.tipo = 1 AND cf.dataPagamento IS NULL AND cf.url_boleto != '' AND cf.mesGeracaoMensalidade = '{$dataEmailMes}' AND cf.anoGeracaoMensalidade = '{$dataEmailAno}'";

        $contasReceber = new contasReceberGestorModel();
        $resultado = $contasReceber->enviarEmailParaClienteComBoletosObertos($where);

        $msg = "O envio de e-mails com boleto de mensalidade dos clientes foi concluído";

        if ($resultado == false) {
            $msg = "E-mails enviados, alguns apresentaram erro no envio";
        }

        $this->MqttNotifica($msg);
        AsyncHelper::Finish();
    }

    public function enviarEmailBoletoCliente()
    {
        $contasReceber = new contasReceberGestorModel();
        $codigoCliente = $this->getParam('controleFinanceiro');

        $where = "cf.codigo = {$codigoCliente}";
        $resultado = $contasReceber->getCliente($where);

        echo json_encode(["codigo" => $resultado[0]['codigo'], "email" => $resultado[0]['email']]);
    }

    public function enviarEmailBoletoClienteConfirmar()
    {
        $gestorsession = new GestorSession();
        $urlDefault = $_SERVER['HTTP_REFERER'];

        if ($_POST['emailBoleto'] == '') {
            echo $gestorsession->toastErro('Erro', "O campo email não pode ficar vazio", 8000)->redirect($urlDefault)->toastShow();
            exit;
        }

        if ($_POST['codigoCliente'] == '') {
            echo $gestorsession->toastErro('Erro', "Verifique todos os campos e tente novamente", 8000)->redirect($urlDefault)->toastShow();
            exit;
        }

        $where = "cf.codigo = {$_POST['codigoCliente']}";
        $contaReceber = new contasReceberGestorModel();
        $resultado = $contaReceber->getCliente($where);

        if (count($resultado) > 0) {
            $resultadoEnvioEmail = $contaReceber->enviarEmailConfirmacaoBoleto($_POST['emailBoleto'], $resultado[0]['nome'], $resultado[0]['url_boleto']);
            if ($resultadoEnvioEmail == true) {
                echo $gestorsession->toastSucesso('Sucesso', "Email enviado com sucesso")->redirect($urlDefault)->toastShow();
                exit;
            } else {
                echo $gestorsession->toastErro('', "Não foi possível enviar o boleto para o email informado")->redirect($urlDefault)->toastShow();
                exit;
            }
        } else {
            echo $gestorsession->toastErro('Sucesso', "Email inválido")->redirect($urlDefault)->toastShow();
            exit;
        }
    }

    public function gerarBoletoManualFianceiro()
    {
        $gestorsession = new GestorSession();
        $contasReceberModel = new contasReceberGestorModel();
        $urlDefault = $_SERVER['HTTP_REFERER'];
        $codigoControleFinanceiro = $this->GetParam('codigoControleFinanceiro');
        
        $data = date('Y-m-d');
        $where = "controleFinanceiro.codigo = '{$codigoControleFinanceiro}' AND ((controleFinanceiro.nossoNumero = 0 OR controleFinanceiro.nossoNumero is null) 
        AND (controleFinanceiro.url_boleto is null OR controleFinanceiro.url_boleto = '')) ";
        $controleFinanceiroCliente = $contasReceberModel->selecionarContasReceberGerarBoletoCliente($where);

        if($controleFinanceiroCliente[0]['vencimento'] < $data){
            $gestorsession->flash('erro', "Não é possível gerar o boleto, porque a data de vencimento esta vencida. Atualize o vencimento e tente novamente!")->location($urlDefault);
            exit;
        }

        $contaReceber = new contasReceberGestorModel();
        $resultadoBoleto = $contaReceber->gerarBoletoManual($codigoControleFinanceiro, $controleFinanceiroCliente);

        if ($resultadoBoleto == 'true') {
            $gestorsession->flash('sucesso', "Boleto gerado com sucesso")->location($urlDefault);
        } else {
            if (empty($resultadoBoleto) && !empty($contaReceber->msgRetornoApiBoleto)) {
                $resultadoBoleto = $contaReceber->msgRetornoApiBoleto;
            }

            $gestorsession->flash('erro', "Não foi possível gerar o boleto. {$resultadoBoleto}")->location($urlDefault);
        }
    }

    public function gerarCorrecaoBoletoFinanceiro()
    {
        $gestorsession = new GestorSession();
        $urlDefault = $_SERVER['HTTP_REFERER'];

        $remessa = $_POST["codigoParametro"]["remessa"];

        $where = " TitulosRemessa.codigoRemessa = {$remessa} AND TitulosRemessa.codigoControleFinanceiro > 0 AND ((controleFinanceiro.nossoNumero = 0 OR controleFinanceiro.nossoNumero IS NULL) OR (controleFinanceiro.url_boleto = '' OR controleFinanceiro.url_boleto is null)) ";
        $join = " INNER JOIN TitulosRemessa on TitulosRemessa.codigoControleFinanceiro = controleFinanceiro.codigo ";

        $contaReceber = new contasReceberGestorModel();
        $listaTitulos = $contaReceber->getContasReceber(null, ["controleFinanceiro.*" => ""], null, $join, $where, null, null, null);

        $codigosTitulos = implode(",", array_column($listaTitulos, "codigo"));

        $contaReceber->LimparLogFluxoBoleto("codigo >= 0 AND codigoControleFinanceiro in({$codigosTitulos})");

        $falhaGeracao = 0;

        foreach ($listaTitulos as $titulo) {
            $resposta = $contaReceber->gerarBoletoManual($titulo["codigo"]);

            if (is_string($resposta) && strlen($resposta) > 0) {
                $falhaGeracao++;
                $contaReceber->logErroFluxoEnvioBoletoCliente($titulo["codigo_cliente"], date("Y-m-d H:i:s"), $resposta, 1, $titulo["codigo"]);
            }
        }

        if ($falhaGeracao > 0) {
            echo $gestorsession->toastSucesso('sucesso', "Operação realizada com sucesso tendo {$falhaGeracao} títulos com falha", 3000)->redirect($urlDefault)->toastShow();
            exit;
        }

        echo $gestorsession->toastSucesso('sucesso', "Operação realizada com sucesso", 3000)->redirect($urlDefault)->toastShow();
    }

    public function listaObsercacaoCliente()
    {
        $codigoCliente = $this->GetParam('codigoCliente');
        $contasReceber = $this->GetParam('contasReceber');

        $cliente = new clienteModel();
        $where = "cliente.codigo = {$codigoCliente} and cf.codigo = {$contasReceber} ";
        $resultado = $cliente->consultaClienteObsDebito($where);

        $dadosRetorno = [
            'codigo' => $resultado[0]['codigo'],
            'codigoContas' => $resultado[0]['codigoContas'],
            'nome' => $resultado[0]['nome'],
            "obs" => []
        ];

        $observacaoDebitoCliente = new observacaoDebitoClienteModel();
        $whereObs = "codigoCliente = {$codigoCliente} and codigoContasReceber = {$contasReceber}";
        $resultadoObs = $observacaoDebitoCliente->getDebitoObs($whereObs);

        if (count($resultadoObs) > 0) {
            $dadosRetorno['obs'] = $resultadoObs;
        }

        print(json_encode($dadosRetorno));
    }

    public function cadastrarObsercacaoDebitoCliente()
    {
        $gestorsession = new GestorSession();
        $observacaoDebitoCliente = new observacaoDebitoClienteModel();

        if (empty($_POST['observacao'])) {
            echo $gestorsession->toastAlerta('Atenção', "A Observação é obrigatória", 5000)->toastShow();
            exit;
        }

        if (empty($_POST['codigoCliente'])) {
            echo $gestorsession->toastErro('Sucesso', "Erro, tente novamente", 5000)->toastShow();
            exit;
        }

        if (empty($_POST['codigoContas'])) {
            echo $gestorsession->toastErro('Sucesso', "Erro, tente novamente", 5000)->toastShow();
            exit;
        }

        try {
            $arrayDadosInsertCli = [
                "codigoCliente" => $_POST['codigoCliente'],
                "codigoContasReceber" => $_POST['codigoContas'],
                "nomeUsuario" => $_SESSION['dataEntidade'][0]['nome'],
                "titulo" => "Observação:",
                "descricao" => $_POST['observacao'],
                "dataCad" => date('Y-m-d H:i'),
            ];

            $observacaoDebitoCliente->insert(null, $arrayDadosInsertCli);

            echo $gestorsession->toastSucesso('Sucesso', "Cadastro Realizado com sucesso")->toastShow();
        } catch (\Exception $e) {
            echo $gestorsession->toastErro('Sucesso', "Erro, tente novamente", 5000)->toastShow();
            exit;
        }
    }

    public function listarClientes()
    {
        $nome = $this->GetParam('nome');
        $where = "ativo = true and status = 1";

        if ($nome == 'todos') {
            $where .= " and codigo > 0";
        } else {
            if ($nome != '' && $nome != 'todos') {
                $where .= " and nome like '%{$nome}%'";
            }
        }

        $listarClientes = new clientesModel();
        $getClientelistar = $listarClientes->getCliente(null, null, null, null, $where, null, null, null);
        echo json_encode($getClientelistar);
    }

    private function inserirHistoricoCliente($cliente_codigo, $observacao, $titulo = "Histórico", $usuario = null)
    {
        if (is_null($usuario)) {
            $usuario = $this->authUserData('nome');
        }

        $dadosHistoricoObservacao = [
            "codigoCliente" => $cliente_codigo,
            "nomeUsuario" => $usuario,
            "titulo" => $titulo,
            "observacao" => $observacao,
            "dataCad" => date('Y-m-d H:i'),
        ];

        $hOModel = new historicoObservacaoClienteModel();
        $hOModel->insert(null, $dadosHistoricoObservacao);
    }

    public function relatorioCodigoReferenciaVazio()
    {
        $this->acessoRelatorios(12);
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = 'vcf.dataPagamento is not null and (vcf.codigo_referencia is null or vcf.codigo_referencia = 0) and vcf.tipo = 1';
        if ($filtro['revenda'] != '') {
            $where .= " and u.codigo = {$filtro['revenda']}";
        }

        if ($filtro['mes'] != '' && $filtro['ano'] != '') {
            $where .= " and month(vcf.dataPagamento) = {$filtro['mes']} and year(vcf.dataPagamento) = {$filtro['ano']} ";
        }

        $relatorio = new contasReceberGestorModel();
        $dados['resultado'] = $relatorio->retornarReferenciaVaziaDeRecebimentoQuitado($where);

        $this->view('Gestor/contasReceber/relatorios/FiltrarPorCodigoReferenciaVazio', $dados);
    }

    /**
     * Thiago Barros - 05/07/2020
     * Versão modulo promessas de pagamento
     */
    public function promessasPagamentos()
    {
        $info = $this->GetParam('titulo');

        $ppModel = new promessaPagamentoGestorModel();
        $dados['listaPromessas'] = $ppModel->getPromessa(" codigo_titulo = {$info} ");

        if (is_null($dados['listaPromessas'][0])) {
            $crModel = new contasReceberGestorModel();
            $dados['dadosCabecalho'] = $crModel->getContasReceber(
                null,
                [
                    'cliente.codigo as cli_codigo' => '',
                    'cliente.nome as cli_nome' => '',

                    'controleFinanceiro.codigo as cf_codigo' => '',
                    'controleFinanceiro.vencimento as cf_vencimento' => '',
                    'controleFinanceiro.emissao as cf_emissao' => '',
                    'controleFinanceiro.valorRestante as cf_valorRestante' => '',
                    'controleFinanceiro.nossoNumero as cf_nossoNumero' => '',
                ],
                null,
                " inner join cliente on cliente.codigo = controleFinanceiro.codigo_cliente ",
                " controleFinanceiro.codigo = {$info} ",
                null,
                1,
                null
            )[0];
        } else {
            $dados['dadosCabecalho'] = $dados['listaPromessas'][0];
        }

        $this->view('Gestor/fincanceiroPromessasPagamento/index', $dados);
    }

    public function deletarPromessasPagamento()
    {
        $gestorsession = new GestorSession();
        $codigo = $this->GetParam('codigo');

        $ppModel = new promessaPagamentoGestorModel();
        $ppModel->delete(" codigo = {$codigo} ");

        echo $gestorsession->toastSucesso('Sucesso', "Registro removido com sucesso!")->redirect('')->toastShow();
        exit;
    }

    public function lancarPromessaPagamento()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();

        if (empty($_POST['data_previsao'])) {
            echo $gestorsession->toastErro('Atenção', "Preencha o campo <b>Data prometido</b> para salvar o registro", 4000)->camposErros(['data_previsao'])->toastShow();
            exit;
        }

        if (empty($_POST['observacao'])) {
            echo $gestorsession->toastErro('Atenção', "Preencha o campo <b>Observação</b> para salvar o registro", 4000)->camposErros(['observacao'])->toastShow();
            exit;
        }

        $data = [
            'codigo_titulo' => $_POST['codigo_titulo'],
            'data_cobranca' => $conversor->geraDateTimeAmericano($_POST['data_cobranca']),
            'data_previsao' => $conversor->geraDateTimeAmericano($_POST['data_previsao']),
            'contato' => $_POST['contato'],
            'observacoes' => $_POST['observacao'],
            'codigo_usuario' => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
        ];

        try {
            $ppModel = new promessaPagamentoGestorModel();
            $ppModel->insert(null, $data);

            echo $gestorsession->toastSucesso('Sucesso', "Registro cadastrado com sucesso!")->redirect('')->toastShow();
            exit;
        } catch (\PDOException $e) {
            echo $gestorsession->toastErro('Atenção', "Não foi possível gravar o registro", 4000)->camposErros([''])->toastShow();
            exit;
        }
    }

    public function editarPromessaPagamento()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();

        if (empty($_POST['data_previsao'])) {
            echo $gestorsession->toastErro('Atenção', "Preencha o campo <b>Data prometido</b> para salvar o registro", 4000)->camposErros(['data_previsao'])->toastShow();
            exit;
        }

        if (empty($_POST['observacao'])) {
            echo $gestorsession->toastErro('Atenção', "Preencha o campo <b>Observação</b> para salvar o registro", 4000)->camposErros(['observacao'])->toastShow();
            exit;
        }

        $data = [
            'data_cobranca' => $conversor->geraDateTimeAmericano($_POST['data_cobranca']),
            'data_previsao' => $conversor->geraDateTimeAmericano($_POST['data_previsao']),
            'contato' => $_POST['contato'],
            'observacoes' => $_POST['observacao'],
            'codigo_usuario' => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
        ];

        try {
            $ppModel = new promessaPagamentoGestorModel();
            $ppModel->update(null, $data, " codigo = {$_POST['codigo']} ");

            echo $gestorsession->toastSucesso('Sucesso', "Registro salvo com sucesso!")->redirect('')->toastShow();
            exit;
        } catch (\PDOException $e) {
            echo $gestorsession->toastErro('Atenção', "Não foi possível salvar o registro", 4000)->camposErros([''])->toastShow();
            exit;
        }
    }

    public function listaClientePromessaPagamento()
    {
        $m = new promessaPagamentoGestorModel();
        $lista = $m->getClientePromessa(null);
        echo json_encode($lista);
    }

    public function consultaDocumentosAnexados()
    {
        $docModel = new documentosFinanceiroGestorModel();
        $listaDocumentos = $docModel->consulta(" codigo_titulo = {$_POST['codigoParametro']} and status = 1 and tipo_titulo = 'CR' ");

        echo json_encode($listaDocumentos);
    }

    public function anexarDocumento()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();

        if (empty($_FILES['arquivo']['name'])) {
            echo $gestorsession->toastErro('Erro', 'Não foi possível fazer upload do arquivo, nenhum arquivo encontrado', 4000)->toastShow();
            exit;
        }

        $nomeArquivo = null;

        try {
            $nomeArquivo = $this->uploadFile($_FILES['arquivo']);
        } catch (\Exception $e) {
            echo $gestorsession->toastErro('Erro', 'Não foi possível fazer upload do arquivo', 4000)->toastShow();
            exit;
        }

        $data = [
            'url_arquivo' => $nomeArquivo,
            'nome_arquivo' => $_FILES['arquivo']['name'],
            'codigo_titulo' => $_POST['codigo_titulo'],
            'tipo_titulo' => 'CR',
            'codigo_usuario' => $this->authUserData('codigoFuncionario'),
            'data_cadastro' => date('Y-m-d H:i:s'),
        ];

        try {
            $docModel = new documentosFinanceiroGestorModel();
            $ret = $docModel->insert(null, $data);

            echo $gestorsession->toastSucesso('Atenção', 'Documento salvo com sucesso', 3000)
                ->redirect()
                ->executarFuncJs('fNotificaUpload', [
                    'codigo_titulo' => $_POST['codigo_titulo'],
                    'acao' => 'created'
                ])
                ->toastShow();
            exit;
        } catch (\PDOException $e) {
            echo $gestorsession->toastErro('Erro', $docModel->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    private function limpaNomeArquivo($string)
    {
        $search = ['-', ' ',];
        $alter = '';

        return str_replace($search, $alter, strtolower($string));
    }

    private function extensaoFile($fType)
    {
        return substr($fType, strpos($fType, '.') + 1, 3);
    }

    private function uploadFile($fileUploaod, $fileDelete = null)
    {
        $diretorio = "uploads/tmp_financeiro";

        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0777, true);
        }

        $novoNome = date('YmdHis') . rand(11111111111, 99999999999) . md5($this->limpaNomeArquivo($fileUploaod['name'])) . '.' . $this->extensaoFile($fileUploaod['name']);
        $caminhoArquivoSalvo = "{$diretorio}/{$novoNome}";

        $upload = new uploadArquivoHelper();
        $upload->setArquivo($fileUploaod);
        $upload->setDiretorio($diretorio . '/');
        $upload->uploadFileSimple($novoNome);

        $bucket = model::configuracao()['bucketAction']['documentosFinanceiros'];

        $aws = new awsHelper();
        $aws->setNomeBucket($bucket);

        if (!is_null($fileDelete)) {
            $aws->setNomeArquivo($fileDelete);
            $aws->apagar();
        }

        $aws->setNomeArquivo($novoNome);
        $aws->setFile($caminhoArquivoSalvo);
        $aws->setVisibilidade('private');
        $aws->subir();

        unlink($caminhoArquivoSalvo);

        return $novoNome;
    }

    public function consultaExibeArquivo()
    {
        $codigo = $this->GetParam('arquivo');

        $docModel = new documentosFinanceiroGestorModel();
        $documento = $docModel->consulta(" codigo = {$codigo} ");

        $bucket = explode('/', model::configuracao()['bucketAction']['documentosFinanceiros'])[0];

        $aws = new awsHelper();
        $aws->setNomeBucket($bucket);
        $aws->setNomeArquivo("documentosFinanceiros/{$documento[0]['url_arquivo']}");
        $link = $aws->linkArquivo(60);

        header("Location: {$link}");
    }

    public function anexarDocumentoDelete()
    {
        try {
            $gestorsession = new GestorSession();
            $docModel = new documentosFinanceiroGestorModel();
            $docModel->update(null, ['status' => 2], " codigo = {$_POST['codigo']} ");

            echo $gestorsession->toastSucesso('Atenção', 'Registro removido com sucesso', 3000)->redirect()
                ->executarFuncJs('fNotificaUpload', [
                    'codigo_titulo' => $_POST['codigo_titulo'],
                    'acao' => 'delete'
                ])->toastShow();
            exit;
        } catch (PDOException $e) {
            $docModel->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $docModel->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function listarConsultorDeVendasInterno()
    {
        return $this->ConsultaPessoaPorCargo("codigoConsultorVenda");
    }

    public function listarGerenteComercial()
    {
        return $this->ConsultaPessoaPorCargo("codigoGerenteComercial", 2);
    }

    public function listarConsultorTecnico()
    {
        return $this->ConsultaPessoaPorCargo("codigoConsultorTecnico", 1);
    }

    private function ConsultaPessoaPorCargo($campo, $cargo = 5)
    {
        $where = " funcionario.status = 1 and cargo.status = 1 and cargo.codigo = {$cargo} ";

        $funcionario = new funcionarioGestorModel();
        $response = $funcionario->listarConsultorDeVendasInterno($where, $campo);

        echo json_encode($response);
    }

    public function listarClientesPeriodo()
    {
        $where = " ativo = true AND status = 1 and codigo > 0 ";

        $listarClientes = new clientesModel();
        $getClientelistar = $listarClientes->getCliente(null, null, null, null, $where, null, null, null);

        echo json_encode($getClientelistar);
    }

    // public function clientePorConsultor()
    // {
    //     $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

    //     /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //     $dataInicial = ($filtro['dataInicial']) ? conversaoHelper::convDataAmericano($filtro['dataInicial']) : date('Y-m-d');
    //     $dataFinal = ($filtro['dataFinal']) ? conversaoHelper::convDataAmericano($filtro['dataFinal']) : date('Y-m-d');

    //     $where = "vcft.pagamento IS NOT NULL AND vcft.origem = 5 AND f.status = 1";
    //     $campoFuncionarioConsulta = "codigoConsultorVenda";

    //     switch ($filtro["agrupamentoConsultor"])
    //     {
    //         case "CV":
    //             $where .= " AND f.codigo_cargo = 5 ";
    //             $campoFuncionarioConsulta = "codigoConsultorVenda";
    //             break;

    //         case "CT":
    //             $where .= " AND f.codigo_cargo = 1 ";
    //             $campoFuncionarioConsulta = "codigoConsultorTecnico";
    //             break;

    //         default:
    //             $where .= " AND f.codigo_cargo = 2 ";
    //             $campoFuncionarioConsulta = "codigoGerenteComercial";
    //             break;
    //     }

    //     $tipoData = ($filtro['tipoData'] == 'vencimento') ? 'data_vencimento' : 'emissao';
    //     $where .= " AND date(vcft.{$tipoData}) between '{$dataInicial}' AND '{$dataFinal}'";

    //     if ($filtro['consultorDeVendas'] != '')
    //     {
    //         $where .= " AND f.codigo = " . $filtro['consultorDeVendas'];
    //     }
    //     else if ($filtro['gerenteComercialCliente'] != '')
    //     {
    //         $where .= " AND f.codigo = " . $filtro['gerenteComercialCliente'];
    //     }
    //     else if ($filtro['consultorTecnico'] != '')
    //     {
    //         $where .= " AND f.codigo = " . $filtro['consultorTecnico'];
    //     }

    //     $model = new Model();
    //     $dados['response'] = $model->read(
    //         null,
    //         [
    //             "f.codigo codigoFuncionario" => "",
    //             "f.nome nomeFuncionario" => "",
    //             "f.percentual_comissao percentual_comissaoFuncionario" => "",
    //             "c.nome nomeCliente" => "",
    //             "date(vcft.emissao) emissao" => "",
    //             "date(vcft.data_vencimento) data_vencimento" => "",
    //             "date(vcft.pagamento) pagamento" => "",
    //             "vcft.nossoNumero" => "",
    //             "vcft.valorPago" => "",

    //         ],
    //         "View_controleFinanceiro_titulos vcft",
    //         "
    //             INNER JOIN cliente c ON c.codigo = vcft.codigo_cliente
    //             LEFT JOIN funcionario f ON c.{$campoFuncionarioConsulta} = f.codigo
    //         ",
    //         $where,
    //         "GROUP BY vcft.codigo",
    //         "f.codigo ASC"
    //     );

    //     $this->view('Gestor/contasReceber/relatorios/FiltrarPorConsultor', $dados);
    // }

    // antes de exectar essa ação, primeiro realizar um bekup da tabela de titulos para uma tabela qualquer.
    public function importarTitulosNoControleFinanceiro()
    {
        exit("Não está ainda em produção");

        $_ = null;
        $model = new Model();
        $counter = $model->read($_, ["count(*) as counter" => "",], 'titulos')[0]['counter'];
        $condicao = 0;
        $limiter = 1000;
        $_where = "codigo not in(select titulos_codigo from controleFinanceiro where titulos_codigo > 0)";
        $_GET['pag'] = 0;

        while ((int)$condicao < (int)$counter) {
            $listaTitulos = $model->readPaginate($_, ["*" => "",], 'titulos', $_, $_where, $_, $_, $limiter);

            if (count($listaTitulos) > 0) {
                foreach ($listaTitulos['dados'] as $keyQ => $valueQ) {
                    $this->titulosParaControleFinanceiro($valueQ);
                }

                $model->raw("update controleFinanceiro set dataPagamento = null where dataPagamento = '0000-00-00 00:00:00' and codigo > 0;");

                $_GET['pag']++;
                $condicao += $limiter;
            } else {
                break;
            }
        }

        $listaTitulos = $model->read($_, ["*" => "",], 'titulos', $_, $_where, $_, $_, 1000);

        if (count($listaTitulos) > 0) {
            foreach ($listaTitulos as $key => $value) {
                $this->titulosParaControleFinanceiro($value);
            }
            echo "Feito com sucesso";
        } else {
            echo "Não há títulos para serem importados";
        }
    }

    private function titulosParaControleFinanceiro($valueT = [])
    {
        $model = new Model();
        $model->Db->beginTransaction();
        $_ = null;
        try {
            $whereC = "titulos_codigo = {$valueT['codigo']}";
            $listaControleFinanceiro = $model->read($_, $_, 'controleFinanceiro', $_, $whereC);
            if (count($listaControleFinanceiro) > 0) {
                $model->Db->rollBack();
            } else {
                $model->_tabela = null;
                $codigoControle = ($this->codigoMax('controleFinanceiro') + 1);
                $tablecontroleFinanceiro = [
                    "codigo" => $codigoControle,
                    "tipo" => 1,
                    "origem" => 6,
                    "codigo_funcionario_logado" => 1,
                    "CodigoPessoa" => $valueT['codigo_cliente'],
                    "codigo_cliente" => $valueT['codigo_cliente'],
                    "codigo_despesaReceita" => 1,
                    "codigo_formaPagamento" => 4,
                    "codigo_contaBancaria" => 1,
                    "tipoPessoa" => 1,
                    "numeroDocumento" => "0",
                    "emissao" => $valueT['data_emissao'],
                    "vencimento" => $valueT['data_vencimento'],
                    "valor" => $valueT['valor'],
                    "valorPago" => $valueT['valor_recebido'],
                    "valorRestante" => $valueT['valor_restante'],
                    "dataPagamento" => $valueT['pagamento'],
                    "dataBaixaComissao" => $valueT['data_pagamento_comissao'],
                    "percentualJuros" => $valueT['juros_per'],
                    "percentualMulta" => 0,
                    "valorJurosDia" => $valueT['juros_dia'],
                    "valorJurosMes" => $valueT['juros_mes'],
                    // "valorJurosTotal"           => $valueT[''],
                    "historico" => "Exportação de Títulos para o Contas a Receber",
                    "codigoUtilizantePessoa" => $valueT['codigo_cliente'],
                    "codigo_utilizanteCliente" => $valueT['codigo_cliente'],
                    "TipoUtilizante" => 1,
                    "url_boleto" => $valueT['boleto'],
                    "nossoNumero" => $valueT['nosso_numero'],
                    "mesGeracaoMensalidade" => date('m', strtotime($valueT['data_cad'])),
                    "anoGeracaoMensalidade" => date('Y', strtotime($valueT['data_cad'])),
                    "titulos_codigo" => $valueT['codigo'],
                    // "codigoControleFinanceiroContasPagar" => $valueT[''],
                    // "codigo_faturamento"        => $valueT[''],
                    // "idIntegracaoApiBoleto"     => $valueT[''],
                    // "dataExportacaoContasPagar" => $valueT[''],
                ];
                if (!empty($valueT['codigo_referencia']) && !is_null($valueT['codigo_referencia']) && $valueT['codigo_referencia'] != '0') {
                    $tablecontroleFinanceiro['codigo_referencia'] = $valueT['codigo_referencia'];
                }
                $controleFinanceiroInsert = $model->insert('controleFinanceiro', $tablecontroleFinanceiro);

                if (strtotime($valueT['pagamento']) > 0) {
                    $codigoLancamentoBanco = ($this->codigoMax('lancamentoBanco') + 1);
                    $lancamentoBancoInsert = $model->insert('lancamentoBanco', [
                        "codigo" => $codigoLancamentoBanco,
                        "codigo_contaBancaria" => 1,
                        "tipoLancamento" => "C",
                        "codigo_despesaReceita" => 1,
                        "codigo_formaPagamento" => 4,
                        "numeroDocumento" => "0",
                        "valor" => $valueT['valor_recebido'],
                        "emissao" => $valueT['data_emissao'],
                        "digitacao" => $valueT['data_emissao'],
                        "baixa" => $valueT['pagamento'],
                        "processado" => 0,
                        "observacao" => "Exportação de Títulos para o Contas a Receber",
                        "origem" => 6,
                        "codigo_documentoOrigem" => "",
                        "vencimento" => $valueT['data_vencimento'],
                    ]);

                    $detalhesLancamentoBancoInsert = $model->insert('detalhesLancamentoBanco', [
                        "codigo_lancamentoBancario" => $codigoLancamentoBanco,
                        "codigo_utilizantePessoa" => $valueT['codigo_cliente'],
                        "tipoUtilizante" => 1,
                        "valor" => $valueT['valor_recebido'],
                    ]);

                    $baixaControleFinanceiroInsert = $model->insert('baixaControleFinanceiro', [
                        "codigo_controleFinanceiro" => $codigoControle,
                        "codigo_lancamentoBanco" => $codigoLancamentoBanco,
                        "data" => $valueT['pagamento'],
                        "valor" => $valueT['valor_recebido'],
                        "codigo_formaPagamento" => 4,
                        "codigo_funcionario" => 1,
                        // "codigo_lancamentoCaixa" => "",
                    ]);
                }
                // $model->_tabela = 'titulos';
                // $model->delete("codigo = {$valueT['codigo']}");
                // $model->raw("delete from titulos where codigo = {$valueT['codigo']}");
            }

            $model->Db->commit();
        } catch (\Exception $e) {
            $model->Db->rollBack();
        }
    }

    private function MqttNotifica($mensagem, $tipo = "success", $duracao = 4000, $url = null)
    {
        $topico = base64_encode($this->auth->userData('codigo') . "/contasReceber");

        $mqtt = new mqttHelperPortal();
        $mqtt->Topico($topico)
            ->Mensagem($mensagem)
            ->Redireciona($url)
            ->Duracao($duracao)
            ->Tipo($tipo)
            ->Enviar();
    }
}
