<?php

class contasPagar extends Controller
{
    public function index_Action()
    {
        /*********************************************/
        $filtroContasPagar = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $contasPagar = new contasPagarGestorModel();
        $filtroContasPagarPessoa = 4;

        if (isset($filtroContasPagar['pessoa']) || $filtroContasPagar['pessoa'] != '')
        {
            $filtroContasPagarPessoa = $filtroContasPagar['pessoa'];
        }

        $this->LimpaSessaoTituloUtilizante($filtroContasPagarPessoa);

        $whereVencimentoMin = " tipo = 0 and dataPagamento is null ";
        $dataVencimentoMinimo = $contasPagar->vencimentoMinimoContasPagar(null, null, "VIEW_controleFinanceiro", null, $whereVencimentoMin)[0];
        $vencimentoMinimo = ($dataVencimentoMinimo['vencimento']) ? $dataVencimentoMinimo['vencimento'] : date('Y-m-d');

        $situacao = $filtroContasPagar['situacao'];
        $dataInicial = ($filtroContasPagar['dataInicial']) ? conversaoHelper::convDataAmericano($filtroContasPagar['dataInicial']) : $vencimentoMinimo;
        $dataFinal = ($filtroContasPagar['dataFinal']) ? conversaoHelper::convDataAmericano($filtroContasPagar['dataFinal']) : date('Y-m-d');
        $dataAtual = date('Y-m-d');
        $wherePadrao = "tipo = 0";
        $tabelaResultado = "VIEW_controleFinanceiro";

        /*********************************************/
        if (empty($filtroContasPagar['dataInicial']) && empty($filtroContasPagar['dataFinal'])) {
            $dataInicial = $vencimentoMinimo;
            $dataFinal = $dataAtual;
        }
        elseif ($situacao == '1' || !isset($situacao) || $situacao == '')
        {
            /*********************************************/
            $wherePadrao .= " and dataPagamento is null and date(vencimento) between '{$dataInicial}' and '{$dataFinal}'";
            /*********************************************/
        }
        elseif ($situacao == '2')
        {
            /*********************************************/
            $wherePadrao .= " and date(vencimento) = '{$dataAtual}' and dataPagamento is null";
            /*********************************************/
        }
        elseif ($situacao == '3')
        {
            /*********************************************/
            $wherePadrao .= " and date(vencimento) < '{$dataAtual}' and dataPagamento is null";
            /*********************************************/
        }
        elseif ($situacao == '4')
        {
            /*********************************************/
            $tabelaResultado = "View_baixaControleFinanceiro";
            $wherePadrao .= " and dataPagamento is not null and date(dataPagamento) between '{$dataInicial}' and '{$dataFinal}'";
            /*********************************************/
        }
        elseif ($situacao == '5')
        {
            /*********************************************/
            $tabelaResultado = "View_baixaControleFinanceiro";
            $wherePadrao .= " and date(dataPagamento) = '{$dataAtual}'";
            /*********************************************/
        }
        /*********************************************/
        // if ($filtroContasPagar['nome'] != '')
        // {
        //     $wherePadrao .= " and Pessoa like '%{$filtroContasPagar['nome']}%'";
        // }

        if (!empty($filtroContasPagar['nome'])) {
           
            if (is_numeric($filtroContasPagar['nome'])) {
                $wherePadrao .= " and codigo = '{$filtroContasPagar['nome']}'";
            } else {
                $wherePadrao .= " and Pessoa LIKE '%{$filtroContasPagar['nome']}%'";
            }
        }
       
        /*********************************************/
        /*********************************************/
        $wherePadrao .= " and tipoPessoa = {$filtroContasPagarPessoa} ";
        /*********************************************/

        /*********************************************/
        if ($tabelaResultado == "VIEW_controleFinanceiro")
        {
            /*********************************************/
            $dados['resultadoContasPagar'] = $contasPagar->consultaContasPagar(null, null, "VIEW_controleFinanceiro", null, $wherePadrao, null, null, 25);
            /*********************************************/
        }
        elseif ($tabelaResultado == "View_baixaControleFinanceiro")
        {
            /*********************************************/
            $dados['resultadoContasPagar'] = $contasPagar->consultaContasPagarViewBaixa(null, null, "View_baixaControleFinanceiro", null, $wherePadrao, null, null, 25);
            /*********************************************/
        }

        $dados['dataVencimentoMinimo'] = $this->converteData->ConvDate($dataInicial);
        $this->view('Gestor/contasPagar/index', $dados);
    }

    public function somarTotaisContasPagar()
    {
        $dataInicial = conversaoHelper::convDataAmericano($_POST['codigoParametro']['dataInicial']);
        $dataFinal = conversaoHelper::convDataAmericano($_POST['codigoParametro']['dataFinal']);

        $whereTipoPessoa = null;
        $tipoPessoa = $_POST['codigoParametro']['tipoPessoa'];
        if ($tipoPessoa != '0' && !empty($tipoPessoa) && isset($tipoPessoa))
        {
            $whereTipoPessoa = "and tipoPessoa = {$tipoPessoa}";
        }
        else
        {
            $whereTipoPessoa = "and tipoPessoa = 4";
        }

        $contasPagar = new contasPagarGestorModel();
        $resultado = $contasPagar->somarTotalizadoresContasPagar(null, null, "VIEW_controleFinanceiro", null, $whereTipoPessoa, null, null, null, $dataInicial, $dataFinal)[0];
        echo json_encode($resultado);
    }

    public function baixaContaPagar()
    {
        $wherePadrao = "codigo = " . $this->GetParam('codigo');

        $contasPagar = new contasPagarGestorModel();
        $listarConta = $contasPagar->baixaContasPagar(null, null, "VIEW_controleFinanceiro", null, $wherePadrao, null, null, null)[0];
        echo json_encode($listarConta);
    }

    public function selecionaConta()
    {
        $contaBancaria = new contaBancariaModel();
        $listarContas = $contaBancaria->selecinaContaBancaria(null, ["codigo" => "", "CONCAT('Ag: ',agencia,' - Conta: ',conta) as nome" => ""], null, null, null, null, null, null);
        echo json_encode($listarContas);
    }

    public function cadastrarBaixaContasPagar()
    {
        $conversor = new conversaoHelper();
        $gestorsession = new GestorSession();

        $valor = ((float)$conversor->Moeda($_POST['ValorPago']));

        if ($valor <= 0)
        {
            echo $gestorsession->toastErro('Atenção', "O valor informado precisa ser maior que zero.", 4000)->camposErros(['ValorPago'])->toastShow();
            exit;
        }

        $wherePadrao = "codigo = " . $_POST['codigo_controleFinanceiro'];
        $contasPagar = new contasPagarGestorModel();
        $listarConta = $contasPagar->baixaContasPagar(null, null, "VIEW_controleFinanceiro", null, $wherePadrao, null, null, null)[0];

        if (count($listarConta) < 1)
        {
            echo $gestorsession->toastErro('Atenção', "Lançamento não encontrado.", 4000)->toastShow();
            exit;
        }

        if ($valor > round($listarConta['totalDebito'], 2))
        {
            echo $gestorsession->toastErro('Atenção', "O valor informado não pode ser maior que o saldo devedor.", 4000)->camposErros(['ValorPago'])->toastShow();
            exit;
        }

        if ($listarConta['dataPagamento'] != null)
        {
            echo $gestorsession->toastErro('Atenção', "Este lançamento já foi quitado.", 4000)->toastShow();
            exit;
        }

        if ($_POST['localLancamento'] == 1)
        {
            if (empty($_POST['codigo_contaBancaria']))
            {
                echo $gestorsession->toastErro('Atenção', "Não existe caixa aberto.", 4000)->camposErros(['codigo_contaBancaria'])->toastShow();
                exit;
            }
        }

        if (empty($_POST['codigo_contaBancaria']))
        {
            echo $gestorsession->toastErro('Atenção', "Campo Conta ou Caixa vazio.", 4000)->camposErros(['codigo_contaBancaria'])->toastShow();
            exit;
        }

        // Este array é para o preenchimento do controle Financeiro
        $arrayDadosControleFinanceiro = [
            "valorPago" => ($valor + $listarConta['valorPago']),
            "codigo_funcionario_logado" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
            "valorRestante" => ($listarConta['totalDebito'] - $valor),
            "codigo_formaPagamento" => $_POST['codigo_formaPagamento'],
        ];

        if ($_POST['localLancamento'] == 2)
        {
            $arrayDadosControleFinanceiro['codigo_contaBancaria'] = $_POST['codigo_contaBancaria'];
        }

        if (isset($_POST['Haver']) && $valor < round($listarConta['totalDebito'], 2))
        {
            $arrayDadosControleFinanceiro['vencimento2'] = date('Y-m-d');
            $lancamento = 1;
            $msgLancamento = "Haver realizado com sucesso!";
        }
        else
        {
            if ($valor < round($listarConta['totalDebito'], 2))
            {
                echo $gestorsession->toastErro('Atenção', "O valor informado não pode ser menor que o saldo devedor.", 4000)->camposErros(['ValorPago'])->toastShow();
                exit;
            }
            $arrayDadosControleFinanceiro['dataPagamento'] = date('Y-m-d');
            $lancamento = 0;
            $msgLancamento = "Pagamento realizado com sucesso!";
        }

        $arrayDadoEstornoControleFinanceiro = [
            "codigo_controleFinanceiro" => $listarConta['codigo'],
            "tipo" => $listarConta['tipo'],
            "origem" => $listarConta['origem'],
            // "codigo_funcionario_logado"    => $listarConta['codigo_funcionario_logado'],
            // "codigo_funcionario"           => $listarConta['codigo_funcionario'],
            // "codigo_revenda"               => $listarConta['codigo_revenda'],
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
            // "codigo_utilizanteCliente"     => $listarConta['codigo_utilizanteCliente'],
            // "codigo_utilizanteFuncionario" => $listarConta['codigo_utilizanteFuncionario'],
            // "codigo_utilizanteLoja"        => $listarConta['codigo_utilizanteLoja'],
            // "codigo_utilizanteRevenda"     => $listarConta['codigo_utilizanteRevenda'],
            // "TipoUtilizante"               => $listarConta['TipoUtilizante'],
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
            "historico" => ($listarConta['historico'] != '') ? $listarConta['historico'] : "Contas a Pagar",
            /**/
            "codigo_documentoOrigem" => $codigoBaixa,
            /**/
            "origem" => 2,
            /**/
        ];
        /**/
        if ($_POST['localLancamento'] == '1')
        {
            /**/
            $arrayDadoLancamentoCaixa['codigo_aberturaCaixa'] = $_POST['codigo_aberturaCaixa'];
            /**/
        }
        /**/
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
            "tipoLancamento" => "D",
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
            "origem" => 2,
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
            "codigo_utilizantePessoa" => $listarConta['codigoUtilizantePessoa'],
            /**/
            "tipoUtilizante" => $listarConta['TipoUtilizante'],
            /**/
            "valor" => $conversor->Moeda($_POST['valor']),
            /**/
        ];
        /****************************************************************/


        // Esta indice receberá o codigo da baixa
        $arrayDadoEstornoControleFinanceiro['codigo_baixaControleFinanceiro'] = $codigoBaixa;

        if ($_POST['localLancamento'] == 1)
        {
            $arrayDadosBaixaControleFinanceiro['codigo_lancamentoCaixa'] = $codigoAppMaxLancamentoCaixa;
        }
        elseif ($_POST['localLancamento'] == 2)
        {
            $arrayDadosBaixaControleFinanceiro['codigo_lancamentoBanco'] = $codigoAppMaxLancamentoBanco;
        }

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->update("controleFinanceiro", $arrayDadosControleFinanceiro, "codigo = " . $_POST['codigo_controleFinanceiro']);
            $modelTranzactionOperacao->insert("baixaControleFinanceiro", $arrayDadosBaixaControleFinanceiro);
            $modelTranzactionOperacao->insert("estornoControleFinanceiro", $arrayDadoEstornoControleFinanceiro);

            // Este local servira para verificar o local de lancamento de dados
            if ($_POST['localLancamento'] == '1')
            {
                $modelTranzactionOperacao->insert("lancamentoCaixa", $arrayDadoLancamentoCaixa);
            }
            else
            {
                $modelTranzactionOperacao->insert("lancamentoBanco", $arrayDadoLancamentoBanco);
                $modelTranzactionOperacao->insert("detalhesLancamentoBanco", $arrayDadoDetalhesLancamentoBanco);
            }

            /**
             * Thiago Barros 13/04/2020
             * Atualiza registros financeiros informando que comissão foi paga, referente a titulo CR.
             */
            if ($arrayDadoEstornoControleFinanceiro['origem'] == 6)
            {
                $modelTranzactionOperacao->update("controleFinanceiro", ['dataBaixaComissao' => date('Y-m-d H:i:s')], " tipo = 1 and codigoControleFinanceiroContasPagar in({$_POST['codigo_controleFinanceiro']}) ");
            }

            $modelTranzactionOperacao->Db->commit();

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', $msgLancamento)->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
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
        $resultadoContarEstorno = $estornoGestor->getContarEstorno(null, null, null, null, $wherePadrao);
        $resultadoEstorno = $estornoGestor->getEstornarvendas(null, null, null, null, $wherePadrao, null, null, null)[0];
        if (count($resultadoEstorno) < 1)
        {
            echo $gestorsession->toastSucesso('', "Desculpe, não foi possível concluir esta operação, por favor tente novamente!", 4000)->toastShow();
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

        try
        {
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
            if (count($resultadoContarEstorno) == 1)
            {
                /**/
                $modelTranzactionOperacao->delete("codigo = " . $resultadoEstorno['codigo'] . ";select setarDataPagamentoNull2({$codigoEstono})");
                /**/
            }
            else
            {
                /**/
                $modelTranzactionOperacao->delete("codigo = " . $resultadoEstorno['codigo']);
                /**/
            }
            /*********************************************************************************/

            if ($resultadoEstorno['codigo_lancamentoCaixa'] != '')
            {
                $modelTranzactionOperacao->_tabela = "lancamentoCaixa";
                $modelTranzactionOperacao->delete("codigo = " . $resultadoEstorno['codigo_lancamentoCaixa']);
            }
            elseif ($resultadoEstorno['codigo_lancamentoBanco'] != '')
            {
                $lancamentoBanco = new lancamentoBancoGestorModel();
                $resultadoDeletar = $lancamentoBanco->editar(null, null, null, null, "codigo = " . $resultadoEstorno['codigo_lancamentoBanco'], null, 'codigo desc', 1)[0];

                if (count($resultadoDeletar) > 0)
                {
                    $modelTranzactionOperacao->_tabela = "detalhesLancamentoBanco";
                    $modelTranzactionOperacao->delete("codigo_lancamentoBancario = " . $resultadoDeletar['codigo']);
                }

                $modelTranzactionOperacao->_tabela = "lancamentoBanco";
                $modelTranzactionOperacao->delete("codigo = " . $resultadoEstorno['codigo_lancamentoBanco']);
            }

            $modelTranzactionOperacao->_tabela = "baixaControleFinanceiro";
            $modelTranzactionOperacao->delete("codigo = " . $resultadoEstorno['codigoBaixa']);

            $modelTranzactionOperacao->Db->commit();

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', "Estorno realizado com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastSucesso('Erro', "Erro ao realizar o estorno!", 4000)->toastShow();
        }
    }

    public function selecionaFormaPagamentoBaixa()
    {
        $formaPagamentos = new formasPagamentoGestorModel();
        $listar = $formaPagamentos->getFormaPagamentoContasPagar(null, ["codigo" => "", "descricao as nome" => ""]);
        echo json_encode($listar);
    }

    public function novo()
    {

        
        $this->view('Gestor/contasPagar/novo');
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();
        $ver = new verificaModel();

        $codigoSessao = $this->CodigoDaSessaoUtilizante($_POST['tipoPessoa']);

        if (isset($_SESSION[$codigoSessao]))
        {
            $valorTitulo = $conversor->Moeda($_POST['valor']);
            $valorSessao = array_sum(array_column($_SESSION[$codigoSessao], 'valor'));

            if ($valorTitulo < $valorSessao)
            {
                echo $gestorsession->toastErro('Atenção', "O lançamento de utilizantes tem valor maior que o título", 4000)->camposErros([])->toastShow();
                exit;
            }
        }

        if (empty($_POST['emissao']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Emissão está vazio", 4000)->camposErros(['emissao',])->toastShow();
            exit;
        }

        if (empty($_POST['vencimento']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Vencimento está vazio", 4000)->camposErros(['vencimento',])->toastShow();
            exit;
        }

        $dataEmissao = conversaoHelper::convDataAmericano($_POST['emissao']);
        if ($dataEmissao < date('Y-m-d'))
        {
            echo $gestorsession->toastErro('Atenção', "Data de emissão inválida", 4000)->camposErros(['emissao',])->toastShow();
            exit;
        }

        $dataVencimento = conversaoHelper::convDataAmericano($_POST['vencimento']);
        if ($dataVencimento < date('Y-m-d'))
        {
            echo $gestorsession->toastErro('Atenção', "Data de Vencimento inválida", 4000)->camposErros(['vencimento',])->toastShow();
            exit;
        }

        if ($dataVencimento < $dataEmissao)
        {
            echo $gestorsession->toastErro('Atenção', "A data de vencimento não pode ser menor que a data de Emissão.", 4000)->camposErros(['emissao', 'vencimento',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_formaPagamento']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Forma de Pagamento está vazio", 4000)->camposErros(['codigo_formaPagamento',])->toastShow();
            exit;
        }

        if (empty($_POST['valor']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Valor está vazio", 4000)->camposErros(['valor',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_contaBancaria']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Conta Bancaria está vazio", 4000)->camposErros(['codigo_contaBancaria',])->toastShow();
            exit;
        }

        if (empty($_POST['validaPessoa']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Pessoa está vazio", 4000)->camposErros(['validaPessoa',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_despesaReceita']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Conta Despesa está vazio", 4000)->camposErros(['codigo_despesaReceita',])->toastShow();
            exit;
        }

        if (empty($_POST['validaUtilizante']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Utilizante está vazio", 4000)->camposErros(['validaUtilizante',])->toastShow();
            exit;
        }

        if (empty($_POST['tipoPessoa']))
        {
            echo $gestorsession->toastErro('Atenção', "Tipo de Pessoa Inválido", 4000)->camposErros(['tipoPessoa',])->toastShow();
            exit;
        }
        if (empty($_POST['codigotipoPessoa']))
        {
            echo $gestorsession->toastErro('Atenção', "Codigo de Pessoa Inválido", 4000)->camposErros(['codigotipoPessoa',])->toastShow();
            exit;
        }

        if (empty($_POST['utilizanteSelecionarPessoaTipo']))
        {
            echo $gestorsession->toastErro('Atenção', "Codigo de Utilizante Inválido", 4000)->camposErros(['codigotipoPessoa',])->toastShow();
            exit;
        }
        if (empty($_POST['codigoUtilizanteSelecionarPessoaTipo']))
        {
            echo $gestorsession->toastErro('Atenção', "Codigo de Utilizante Inválido", 4000)->camposErros(['codigoUtilizanteSelecionarPessoaTipo',])->toastShow();
            exit;
        }

        $percentualJuros = $conversor->Moeda($_POST['percentualJuros']);
        $percentualMulta = $conversor->Moeda($_POST['percentualMulta']);
        $dadosEnviarcontroleFinanceiro = [
            "tipo" => 0,
            "codigo_funcionario_logado" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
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
            "CodigoPessoa" => $_POST['codigotipoPessoa'],
            "codigoUtilizantePessoa" => $_POST['codigoUtilizanteSelecionarPessoaTipo'],
        ];

        // verificação do tipo de pessoa
        if ($_POST['tipoPessoa'] == 2)
        {
            $dadosEnviarcontroleFinanceiro['tipoPessoa'] = 2;
            $dadosEnviarcontroleFinanceiro['codigo_funcionario'] = $_POST['codigotipoPessoa'];
        }
        elseif ($_POST['tipoPessoa'] == 4)
        {
            $dadosEnviarcontroleFinanceiro['tipoPessoa'] = 4;
            $dadosEnviarcontroleFinanceiro['codigo_revenda'] = $_POST['codigotipoPessoa'];
        }
        elseif ($_POST['tipoPessoa'] == 5)
        {
            $dadosEnviarcontroleFinanceiro['tipoPessoa'] = 5;
            $dadosEnviarcontroleFinanceiro['codigo_fornecedor'] = $_POST['codigotipoPessoa'];
        }
        // Verificação do tipo de utilizante
        if ($_POST['utilizanteSelecionarPessoaTipo'] == 2)
        {
            $dadosEnviarcontroleFinanceiro['TipoUtilizante'] = 2;
            $dadosEnviarcontroleFinanceiro['codigo_utilizanteFuncionario'] = $_POST['codigoUtilizanteSelecionarPessoaTipo'];
        }
        elseif ($_POST['utilizanteSelecionarPessoaTipo'] == 3)
        {
            $dadosEnviarcontroleFinanceiro['TipoUtilizante'] = 3;
            $dadosEnviarcontroleFinanceiro['codigo_utilizanteLoja'] = $_POST['codigoUtilizanteSelecionarPessoaTipo'];
        }
        elseif ($_POST['utilizanteSelecionarPessoaTipo'] == 4)
        {
            $dadosEnviarcontroleFinanceiro['TipoUtilizante'] = 4;
            $dadosEnviarcontroleFinanceiro['codigo_utilizanteRevenda'] = $_POST['codigoUtilizanteSelecionarPessoaTipo'];
        }
        elseif ($_POST['utilizanteSelecionarPessoaTipo'] == 5)
        {
            $dadosEnviarcontroleFinanceiro['TipoUtilizante'] = 5;
            $dadosEnviarcontroleFinanceiro['codigo_utilizanteFornecedor'] = $_POST['codigoUtilizanteSelecionarPessoaTipo'];
        }

        $descricaoErroBanco = '';
        $codigoControleFinanceiro = 0;
        $tipo = $dadosEnviarcontroleFinanceiro['TipoUtilizante'];

        $passouNaValidacao = $this->ValidaValoresTitulosUtilizantes($dadosEnviarcontroleFinanceiro['valor'], $tipo);

        if ($passouNaValidacao == false)
        {
            echo $gestorsession->toastErro('Atenção', "A soma dos valores informados nos utilizantes é diferente do valor do título", 4000)->camposErros([])->toastShow();
            exit;
        }

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->insert("controleFinanceiro", $dadosEnviarcontroleFinanceiro);

            $codigoControleFinanceiro = $modelTranzactionOperacao->codigoMax('controleFinanceiro');

            $this->GravarUtilizantes($codigoControleFinanceiro, $tipo, $modelTranzactionOperacao);

            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/contasPagar/index_action');

            echo $gestorsession->toastSucesso('Sucesso', "Registro cadastrado com sucesso!", 1000)->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $descricaoErroBanco = $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);

            echo $gestorsession->toastErro('Erro', $descricaoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function editar()
    {
        $codigoFinanceiro = $this->GetParam('codigo');
        $_SESSION['titulo_controle_sessao'] = $codigoFinanceiro;

        $wherePadrao = " controleFinanceiro.codigo = {$codigoFinanceiro} ";
        $contasPagar = new contasPagarGestorModel();
        $resultadoContasPagar = $contasPagar->getEdit(null, null, null, null, $wherePadrao, null, null, null)[0];

        if ($resultadoContasPagar['origem'] == 6)
        {
            $gestorsession = new GestorSession();
            $url = $_SERVER['HTTP_REFERER'];

            $gestorsession->flash('erro', "Não é possível editar um lançamento de origem de comissão de revendas")->location($url);
        }
        $resultadoContasPagar['valorRestante'] = number_format($resultadoContasPagar['valorRestante'], 2, '.', '');
        $dados['resultadoEditar'] = $resultadoContasPagar;

        $this->view('Gestor/contasPagar/editar', $dados);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();
        $ver = new verificaModel();
        $_ = null;

        $model = new Model();
        $whereResPaga = "tipo = 0 and codigo = " . $this->GetParam('codigo');
        $resPagar = $model->read($_, $_, 'controleFinanceiro', $_, $whereResPaga);


        if (empty($_POST['emissao']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Emissão está vazio", 4000)->camposErros(['emissao',])->toastShow();
            exit;
        }

        if (empty($_POST['vencimento']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Vencimento está vazio", 4000)->camposErros(['vencimento',])->toastShow();
            exit;
        }

        $dataEmissao = conversaoHelper::convDataAmericano($_POST['emissao']);
        $dataVencimento = conversaoHelper::convDataAmericano($_POST['vencimento']);

        if ($dataVencimento < $dataEmissao)
        {
            echo $gestorsession->toastErro('Atenção', "A data de vencimento não pode ser menor que a data de Emissão.", 4000)->camposErros(['emissao', 'vencimento',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_formaPagamento']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Forma de Pagamento está vazio", 4000)->camposErros(['codigo_formaPagamento',])->toastShow();
            exit;
        }

        if (empty($_POST['valor']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Valor está vazio", 4000)->camposErros(['valor',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_contaBancaria']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Conta Bancaria está vazio", 4000)->camposErros(['codigo_contaBancaria',])->toastShow();
            exit;
        }

        if (empty($_POST['validaPessoa']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Fornecedor está vazio", 4000)->camposErros(['validaPessoa',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_despesaReceita']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Conta Despesa está vazio", 4000)->camposErros(['codigo_despesaReceita',])->toastShow();
            exit;
        }

        $percentualJuros = $conversor->Moeda($_POST['percentualJuros']);
        $percentualMulta = $conversor->Moeda($_POST['percentualMulta']);
        $dadosEnviarcontroleFinanceiro = [
            "numeroDocumento" => $_POST['numeroDocumento'],
            "emissao" => $dataEmissao,
            "vencimento" => $dataVencimento,
            "valor" => $conversor->Moeda($_POST['valor']),
            "codigo_contaBancaria" => $_POST['codigo_contaBancaria'],
            "codigo_formaPagamento" => $_POST['codigo_formaPagamento'],
            "percentualJuros" => ($percentualJuros),
            "percentualMulta" => ($percentualMulta),
            "codigo_despesaReceita" => $_POST['codigo_despesaReceita'],
            "historico" => $_POST['historico'],
            "CodigoPessoa" => $_POST['codigotipoPessoa'],
            "codigoUtilizantePessoa" => $_POST['codigoUtilizanteSelecionarPessoaTipo'],
        ];

        if (count($resPagar) > 0 && strtotime($resPagar[0]['vencimento2']) > 0)
        {
            echo $gestorsession->toastErro("Atenção", "Esse Lançamento não pode ser editado", 9000)->toastShow();
            exit;
        }
        else
        {
            $dadosEnviarcontroleFinanceiro['valorRestante'] = $conversor->Moeda($_POST['valor']);
        }

        // verificação do tipo de pessoa
        if ($_POST['tipoPessoa'] == 2)
        {
            $dadosEnviarcontroleFinanceiro['tipoPessoa'] = 2;
            $dadosEnviarcontroleFinanceiro['codigo_funcionario'] = $_POST['codigotipoPessoa'];
        }
        elseif ($_POST['tipoPessoa'] == 4)
        {
            $dadosEnviarcontroleFinanceiro['tipoPessoa'] = 4;
            $dadosEnviarcontroleFinanceiro['codigo_revenda'] = $_POST['codigotipoPessoa'];
        }
        elseif ($_POST['tipoPessoa'] == 5)
        {
            $dadosEnviarcontroleFinanceiro['tipoPessoa'] = 5;
            $dadosEnviarcontroleFinanceiro['codigo_fornecedor'] = $_POST['codigotipoPessoa'];
        }
        // Verificação do tipo de utilizante
        if ($_POST['utilizanteSelecionarPessoaTipo'] == 2)
        {
            $dadosEnviarcontroleFinanceiro['TipoUtilizante'] = 2;
            $dadosEnviarcontroleFinanceiro['codigo_utilizanteFuncionario'] = $_POST['codigoUtilizanteSelecionarPessoaTipo'];
        }
        elseif ($_POST['utilizanteSelecionarPessoaTipo'] == 3)
        {
            $dadosEnviarcontroleFinanceiro['TipoUtilizante'] = 3;
            $dadosEnviarcontroleFinanceiro['codigo_utilizanteLoja'] = $_POST['codigoUtilizanteSelecionarPessoaTipo'];
        }
        elseif ($_POST['utilizanteSelecionarPessoaTipo'] == 4)
        {
            $dadosEnviarcontroleFinanceiro['TipoUtilizante'] = 4;
            $dadosEnviarcontroleFinanceiro['codigo_utilizanteRevenda'] = $_POST['codigoUtilizanteSelecionarPessoaTipo'];
        }
        elseif ($_POST['utilizanteSelecionarPessoaTipo'] == 5)
        {
            $dadosEnviarcontroleFinanceiro['TipoUtilizante'] = 5;
            $dadosEnviarcontroleFinanceiro['codigo_utilizanteFornecedor'] = $_POST['codigoUtilizanteSelecionarPessoaTipo'];
        }

        $descricaoErroBanco = '';
        $codigoControleFinanceiro = $this->GetParam('codigo');
        $tipo = $dadosEnviarcontroleFinanceiro['TipoUtilizante'];

        $passouNaValidacao = $this->ValidaValoresTitulosUtilizantesEditar($dadosEnviarcontroleFinanceiro['valor'], $tipo);

        if ($passouNaValidacao == false)
        {
            echo $gestorsession->toastErro('Atenção', "A soma dos valores informados nos utilizantes é diferente do valor do título", 4000)->camposErros([])->toastShow();
            exit;
        }

        try
        {
            $wherePadrao = "codigo = {$codigoControleFinanceiro} ";
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->update("controleFinanceiro", $dadosEnviarcontroleFinanceiro, $wherePadrao);

            $this->GravarUtilizantes($codigoControleFinanceiro, $tipo, $modelTranzactionOperacao);

            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/contasPagar/index_action');

            echo $gestorsession->toastSucesso('Sucesso', "Registro editado com sucesso!", 1000)->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            $sucessoNoCadastro = false;
            $descricaoErroBanco = $modelTranzactionOperacao->retornoCodigoErroBanco;

            echo $gestorsession->toastErro('Erro', $descricaoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function selecionaFormaPagamento()
    {
        $formaPagamento = new formasPagamentoGestorModel();
        $resultadoFormaPagamento = $formaPagamento->getFormaPagamentoContasPagar(null, ['codigo' => '', 'descricao nome' => '',]);
        echo json_encode($resultadoFormaPagamento);
    }

    public function selecionaContaBancaria()
    {
        $colunas = [
            "contaBancaria.codigo" => "",
            "CONCAT('Ag: ', contaBancaria.agencia, ' - Conta: ', contaBancaria.conta, ' - ', banco.nome, ' - ', CASE WHEN contaBancaria.tipo_produto_faturamento = 1 THEN 'EasyRen' WHEN contaBancaria.tipo_produto_faturamento = 0 THEN 'enterpryse' ELSE 'não definido' END) as nome" => ""
        ];
        $join = "INNER JOIN banco ON banco.codigo = contaBancaria.codigo_banco";
        $contaBacaria = new contaBancariaModel();
        $resultadoContaBancaria = $contaBacaria->selecinaContaBancaria(null, $colunas, 'contaBancaria', $join);
        echo json_encode($resultadoContaBancaria);
    }

    public function selecionarFornecedor()
    {
        $fornecedor = new fornecedorModel();
        $resultadoFornecedor = $fornecedor->getFornecedorContasPagar(null, ['codigo' => '', 'nome' => '',], null, null, null, null, null, null);
        echo json_encode($resultadoFornecedor);
    }

    public function contaDespesa()
    {
        $despesaReceita = new despesaReceitaModel();
        $wherePadrao = "tipo = 'D'";
        $resultadoDespesaReceita = $despesaReceita->getDespesaReceitaTelaDeContasPagar(null, ['codigo' => '', 'nome' => '',], null, null, $wherePadrao, null, null, null);
        echo json_encode($resultadoDespesaReceita);
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigoContas = $this->getParam('codigo');

        $contasPagar = new contasPagarGestorModel();

        $url = $this->getEstadoUrl('/contasPagar/index_action');

        $whereContasPagar = "codigo = {$codigoContas}";
        $resultadoOrigem = $contasPagar->getContasPagar($whereContasPagar);
        if (count($resultadoOrigem) > 0 && $resultadoOrigem[0]['origem'] == 6)
        {
            echo $gestorsession->toastErro('Erro', 'Não é possível excluir um lançamento de origem de comissão de revendas', 10000)->redirect($url)->toastShow();
            exit;
        }

        try
        {
            $contasPagar->delete("codigo = " . $codigoContas);

            echo $gestorsession->toastSucesso('Sucesso', 'excluido com sucesso')->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $despesaReceita->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $despesaReceita->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    // Funções responsáveis para buscar a lista de pessoas
    public function buscarPessoaFunction()
    {
        $conversao = new conversaoHelper();
        $codigoPessoa = "codigo > 0 and ativo = 1";
        if ($conversao->isInt($_POST['codigoParametro']['valorCampo']))
        {
            $codigoPessoa .= " AND LIMPA_CPF_CNPJ(numeroDocumento) = '" . $conversao->soNumero($_POST['codigoParametro']['valorCampo']) . "'";
        }
        else
        {
            $codigoPessoa .= " and (nome like '%" . $_POST['codigoParametro']['valorCampo'] . "%' OR LIMPA_CPF_CNPJ(numeroDocumento) = '" . intval($conversao->soNumero($_POST['codigoParametro']['valorCampo'])) . "')";
        }

        if (isset($_POST['codigoParametro']['tipoPessoa']) && $_POST['codigoParametro']['tipoPessoa'] > 0)
        {
            $codigoPessoa .= " and tipo = " . $_POST['codigoParametro']['tipoPessoa'];
        }
        else
        {
            echo json_encode([]);
            exit;
        }

        // $codigoPessoa .= " and tipo in(2,4,5)";
        $contasPagar = new contasPagarGestorModel();
        $resultadoView = $contasPagar->getPessoaView(null, null, "View_Utilizante", null, $codigoPessoa, null, null, null);
        echo json_encode($resultadoView);
    }
    // FIM - Funções responsáveis para buscar a lista de pessoas

    // Função responsável para selecinar as pessoas que vieram na lista de dados para alimentar a tabela de dados
    public function selecionarPessoa()
    {
        $codigoPessoa = "codigo = " . $this->GetParam('codigo') . " and tipo = " . $this->GetParam('tipo');
        $contasPagar = new contasPagarGestorModel();

        $resultadoView = $contasPagar->getPessoaView(null, null, "View_Utilizante", null, $codigoPessoa, null, null, null)[0];
        echo json_encode($resultadoView);
    }
    // FIM - Função responsável para selecinar as pessoas que vieram na lista de dados para alimentar a tabela de dados

    //Funções responsáveis para buscar a lista de Utilizantes
    public function buscarUtilizanteFunction()
    {
        $conversao = new conversaoHelper();
        $codigoPessoa = "codigo > 0";

        if ($conversao->isInt($_POST['codigoParametro']))
        {
            $codigoPessoa .= " and LIMPA_CPF_CNPJ(numeroDocumento) = '" . $conversao->soNumero($_POST['codigoParametro']) . "'";
        }
        else
        {
            $codigoPessoa .= " and (nome like '%" . $_POST['codigoParametro'] . "%' OR LIMPA_CPF_CNPJ(numeroDocumento) = '" . intval($conversao->soNumero($_POST['codigoParametro'])) . "')";
        }

        $codigoPessoa .= " and tipo in(2,3,4,5)";

        $contasPagar = new contasPagarGestorModel();
        $resultadoView = $contasPagar->getPessoaView(null, null, "View_Utilizante", null, $codigoPessoa, null, null, null);
        echo json_encode($resultadoView);
    }

    // FIM - Funções responsáveis para buscar a lista de Utilizantes
    public function selecionarUtilizante()
    {
        $codigo = $this->GetParam('codigo');
        $tipo = $this->GetParam('tipo');
        $where = " codigo = {$codigo} AND tipo = {$tipo} ";

        $contasPagar = new contasPagarGestorModel();
        $resultadoView = $contasPagar->getPessoaView(null, null, "View_Utilizante", null, $where, null, null, null)[0];

        echo json_encode($resultadoView);
    }

    public function lancamentoLocal()
    {
        $tipoLocal = $this->GetParam('tipoLocal');
        if ($tipoLocal == '1')
        {
            $caixa = new caixaModel();

            $wherePadraoCaixaAberto = "date(ac.dataAbertura) = '" . date('Y-m-d') . "' and date(dataFechamento) is NULL";
            $caixaAbertoListar = $caixa->verificaCaixaAberto(null, ["c. codigo codigo" => "", "c.nome nome" => "", "ac.codigo codigoAbertura" => ""], "aberturaCaixa ac", null, $wherePadraoCaixaAberto);
            echo json_encode($caixaAbertoListar);
        }
        elseif ($tipoLocal == '2')
        {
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
        if ($this->VerificaActionGestor($param) == false)
        {
            $gestorsession = new GestorSession();
            $uri = "/Gestor/inicio/index/" . date('Y') . "/134";
            $gestorsession->toastAlerta("erro", "Você não tem acesso a esse recurso")->location($uri)->toastShow();
        };
    }

    // INÍCIO DOS RELATORIOS DE CONTAS A PAGAR
    public function relatorios()
    {
        $this->acessoRelatorios(11);
        $this->view('Gestor/contasPagar/relatorios/relatorios');
    }

    public function selecionaClienterelatorio()
    {
        $nome = $this->GetParam('nome');
        $where = "tipo in(2,4,5)";

        if ($nome != '')
        {
            if ($nome == 'todos')
            {
                $where .= " and nome != '' ";
            }
            else
            {
                $where .= " and nome like '%{$nome}%'";
            }
        }

        $contasPagar = new contasPagarGestorModel();
        $getClientelistar = $contasPagar->getClienteView(null, null, null, null, $where, null, null, null);
        echo json_encode($getClientelistar, true);
    }

    public function selecionaClienterelatorioPorCodigo()
    {
        $contasPagar = new contasPagarGestorModel();
        $where = "codigo = " . $this->GetParam('codigo') . " and tipo = " . $this->GetParam('tipo');
        $resultado = $contasPagar->getClienteView(null, ["tipo" => ""], null, null, $where)[0];
        echo json_encode($resultado);
    }

    public function filtrarPorPessoa()
    {
        $this->acessoRelatorios(11);
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $dataInicial = ($filtro['dataInicial']) ? conversaoHelper::convDataAmericano($filtro['dataInicial']) : date('Y-m-d');
        $dataFinal = ($filtro['dataFinal']) ? conversaoHelper::convDataAmericano($filtro['dataFinal']) : date('Y-m-d');

        $where = " vc.tipoPessoa = " . $filtro['tipoPessoa'];

        if ($filtro['pessoa'] != '')
        {
            $where .= " and vc.CodigoPessoa = " . $filtro['pessoa'];
        }

        if ($filtro['tipo'] == 'pago')
        {
            $where .= " and vc.dataPagamento is not null";
        }
        elseif ($filtro['tipo'] == 'naoPago')
        {
            $where .= " and vc.dataPagamento is null";
        }

        $where .= " and date(vc.vencimento) between '{$dataInicial}' and '{$dataFinal}'";

        $relatorio = new contasPagarGestorModel();

        $dados['relatorioListar'] = $relatorio->getClienteViewControleFinanceiro(null, null, null, null, $where, null, "date(vc.vencimento)", null);


        $this->view('Gestor/contasPagar/relatorios/FiltrarPorPessoa', $dados);
    }

    public function selecionaClienteRelatorioPeriodo()
    {
        $nome = $this->GetParam('nome');

        $where = "tipo in(2,4,5)";

        if ($nome != '')
        {
            $where .= " and nome like '%{$nome}%'";
        }

        $contasReceber = new contasReceberGestorModel();
        $getClientelistar = $contasReceber->getClienteView(null, null, null, null, $where, null, null, null);
        echo json_encode($getClientelistar);
    }

    public function filtrarPorPeriodo()
    {
        $this->acessoRelatorios(11);
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $dataInicial = ($filtro['dataInicial']) ? conversaoHelper::convDataAmericano($filtro['dataInicial']) : date('Y-m-d');
        $dataFinal = ($filtro['dataFinal']) ? conversaoHelper::convDataAmericano($filtro['dataFinal']) : date('Y-m-d');


        if ($filtro['tipoPessoa'] != '')
        {
            $where = " vc.tipoPessoa = " . $filtro['tipoPessoa'];
        }
        else
        {
            $where = " vc.tipoPessoa in(2,4,5)";
        }

        if ($filtro['pessoa'] != '')
        {
            $where .= " and vc.CodigoPessoa = " . $filtro['pessoa'];
        }

        if ($filtro['tipo'] == 'pago')
        {
            $where .= " and vc.dataPagamento is not null";
        }
        elseif ($filtro['tipo'] == 'naoPago')
        {
            $where .= " and vc.dataPagamento is null";
        }

        if ($filtro['tipoData'] == 'emissao')
        {
            $tipoData = 'emissao';
        }
        elseif ($filtro['tipoData'] == 'vencimento')
        {
            $tipoData = 'vencimento';
        }
        else
        {
            $tipoData = 'vencimento';
        }

        $where .= " and date(vc.{$tipoData}) between '{$dataInicial}' and '{$dataFinal}'";

        $relatorio = new contasPagarGestorModel();
        $dados['relatorioListar'] = $relatorio->getClienteViewControleFinanceiro(null, null, null, null, $where, null, "vc.Pessoa", null);

        $this->view('Gestor/contasPagar/relatorios/FiltrarPorPeriodo', $dados);
    }

    public function filtrarPorFormaPagamento()
    {
        $this->acessoRelatorios(11);
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $dataInicial = ($filtro['dataInicial']) ? conversaoHelper::convDataAmericano($filtro['dataInicial']) : date('Y-m-d');
        $dataFinal = ($filtro['dataFinal']) ? conversaoHelper::convDataAmericano($filtro['dataFinal']) : date('Y-m-d');

        $formaPagamentoVar = "";
        $where = "vc.tipoPessoa in(2,4,5)";

        if ($filtro['formaPagamento'] != '')
        {
            $where .= " and vc.codigo_formaPagamento = " . $filtro['formaPagamento'];

            $whereFormaPagamento = "codigo = " . $filtro['formaPagamento'];
            $formaPagamento = new formasPagamentoGestorModel();
            $listaForma = $formaPagamento->getFormasPagamentoEditar(null, null, null, null, $whereFormaPagamento)[0];
            $formaPagamentoVar = $listaForma['descricao'];
        }

        if ($filtro['tipo'] == 'pago')
        {
            $where .= " and vc.dataPagamento is not null";
        }
        elseif ($filtro['tipo'] == 'naoPago')
        {
            $where .= " and vc.dataPagamento is null";
        }

        if ($filtro['tipoData'] == 'emissao')
        {
            $tipoData = 'emissao';
        }
        elseif ($filtro['tipoData'] == 'vencimento')
        {
            $tipoData = 'vencimento';
        }
        else
        {
            $tipoData = 'vencimento';
        }

        $where .= " and date(vc.{$tipoData}) between '{$dataInicial}' and '{$dataFinal}'";

        $relatorio = new contasPagarGestorModel();
        $dados['formaPagamento'] = $formaPagamentoVar;
        $dados['relatorioListar'] = $relatorio->getClienteViewControleFinanceiro(null, null, null, null, $where, null, "vc.Pessoa", null);

        $this->view('Gestor/contasPagar/relatorios/FiltrarFormaPagamento', $dados);
    }

    public function filtrarPorPagamentoDiario()
    {
        $this->acessoRelatorios(11);
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $dataInicial = ($filtro['dataInicial']) ? conversaoHelper::convDataAmericano($filtro['dataInicial']) : date('Y-m-d');
        $dataFinal = ($filtro['dataFinal']) ? conversaoHelper::convDataAmericano($filtro['dataFinal']) : date('Y-m-d');

        $where = "bf.tipoPessoa in(2,4,5)";

        if ($filtro['pessoa'] != '')
        {
            $where .= " and bf.CodigoPessoa = " . $filtro['pessoa'];
        }

        // if ($filtro['tipoL'] == 'haver') {
        //     $where .= " and bf.lancamento = 0";
        // } else if ($filtro['tipoL'] == 'quitados') {
        //     $where .= " and bf.lancamento = 1";
        // }

        // if ($filtro['formaPagamento'] != '') {
        //     $where .= " and bf.codigo_formaPagamento = ".$filtro['formaPagamento'];
        // }

        // if ($filtro['tipoD'] == 'pago') {
        //     $where .= " and cf.dataPagamento is not null";
        // } else if ($filtro['tipoD'] == 'naoPago') {
        //     $where .= " and cf.dataPagamento is null";
        // }

        $where .= " and date(bf.dataPagamento) between '{$dataInicial}' and '{$dataFinal}'";

        $relatorio = new contasPagarGestorModel();
        $dados['relatorioListar'] = $relatorio->getFiltrarPorPagamentoDiario(null, null, null, null, $where, null, " bf.codigo desc", null);
        $this->view('Gestor/contasPagar/relatorios/FiltrarPorPagamentoDiario', $dados);
    }

    public function consultaDocumentosAnexados()
    {
        $docModel = new documentosFinanceiroGestorModel();
        $listaDocumentos = $docModel->consulta(" codigo_titulo = {$_POST['codigoParametro']} and status = 1 and tipo_titulo = 'CP' ");

        echo json_encode($listaDocumentos);
    }

    public function anexarDocumento()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();

        if (empty($_FILES['arquivo']['name']))
        {
            echo $gestorsession->toastErro('Erro', 'Não foi possível fazer upload do arquivo, nenhum arquivo encontrado', 4000)->toastShow();
            exit;
        }

        $nomeArquivo = null;

        try
        {
            $nomeArquivo = $this->uploadFile($_FILES['arquivo']);
        }
        catch (\Exception $e)
        {
            echo $gestorsession->toastErro('Erro', 'Não foi possível fazer upload do arquivo', 4000)->toastShow();
            exit;
        }

        $data = [
            'url_arquivo' => $nomeArquivo,
            'nome_arquivo' => $_FILES['arquivo']['name'],
            'codigo_titulo' => $_POST['codigo_titulo'],
            'tipo_titulo' => 'CP',
            'codigo_usuario' => $this->authUserData('codigoFuncionario'),
            'data_cadastro' => date('Y-m-d H:i:s'),
        ];

        try
        {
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
        }
        catch (\PDOException $e)
        {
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

        if (!is_dir($diretorio))
        {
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

        if (!is_null($fileDelete))
        {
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
        try
        {
            $gestorsession = new GestorSession();

            $docModel = new documentosFinanceiroGestorModel();
            $docModel->update(null, ['status' => 2], " codigo = {$_POST['codigo']} ");

            echo $gestorsession->toastSucesso('Atenção', 'Registro removido com sucesso', 3000)
                ->redirect()
                ->executarFuncJs('fNotificaUpload', [
                    'codigo_titulo' => $_POST['codigo_titulo'],
                    'acao' => 'delete'
                ])
                ->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $docModel->retornaCodigoDeErroBanco($e->errorInfo[1]);

            echo $gestorsession->toastErro('Erro', $docModel->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function retornaNomePessoa($param = '0')
    {
        if (!$this->GetParam('codigo'))
        {
            $codigoSessao = $this->CodigoDaSessaoUtilizante($param);
            unset($_SESSION[$codigoSessao]);
        }

        switch ($param)
        {
            case '2':
                return "de Funcionário";
                break;
            case '4':
                return "de Revenda";
                break;
            case '5':
                return "de Fornecedor";
                break;
            default:
                return "de Revenda";
                break;
        }
    }

    public function retornaPessoa($param = '0')
    {
        switch ($param)
        {
            case '2':
                return "Funcionário";
                break;
            case '4':
                return "Revenda";
                break;
            case '5':
                return "Fornecedor";
                break;
            default:
                return "Revenda";
                break;
        }
    }

    public function ConsultarUtilizantesLancamento()
    {
        $tipo = $this->GetParam('tipo');
        $where = " ativo = 1 AND tipo = {$tipo} ";

        if ($tipo == 2)
        {
            $where .= " AND codigo > 1 ";
        }
        else
        {
            $where .= " AND codigo > 0 ";
        }

        $colunas = [
            'codigo' => '',
            'concat(nome, " - ", numeroDocumento) as nome' => '',
        ];

        $contasPagar = new contasPagarGestorModel();
        $resultadoView = $contasPagar->getPessoaView(null, $colunas, "View_Utilizante", null, $where, null, null, null);

        echo json_encode($resultadoView);
    }

    // Ricardo Santos
    // 02/10/2020
    // Conjunto de funções para sistematizar a forma de adicionar os utilizantes.

    public function adicionarUltilizanteSessao()
    {
        $tipo = $_POST['codigoParametro']['tipo'];
        $arraySession = $_POST['codigoParametro'];
        $conversao = new conversaoHelper();
        $arraySession['valor'] = $conversao->Moeda($arraySession['valor']);
        if (empty($arraySession['codigo']))
        {
            $arraySession['codigo'] = str_replace([' ', '.'], '', microtime() . rand(1, 999999999999999999) . date('siHymd') . rand(1000000, 9999999) . md5(microtime()));
        }

        $codigoSessao = $this->CodigoDaSessaoUtilizante($tipo);

        if (isset($_SESSION[$codigoSessao]))
        {
            $codigo = $arraySession['codigo'];

            foreach ($_SESSION[$codigoSessao] as $k => $v)
            {
                if ($v['codigo'] == $codigo)
                {
                    unset($_SESSION[$codigoSessao][$codigo]);
                }
            }
        }

        $_SESSION[$codigoSessao][$arraySession['codigo']] = $arraySession;

        $this->ResponseJson('Utilizante inserido com sucesso', 200);
    }

    public function adicionarUltilizanteSessaoEditar()
    {
        $tipo = $_POST['codigoParametro']['tipo'];
        $arraySession = $_POST['codigoParametro'];
        $conversao = new conversaoHelper();
        if (empty($arraySession['codigo']))
        {
            $arraySession['codigo'] = str_replace([' ', '.'], '', microtime() . rand(1, 999999999999999999) . date('siHymd') . rand(1000000, 9999999) . md5(microtime()));
        }

        $codigoSessao = $this->CodigoDaSessaoUtilizante($tipo);

        if (isset($_SESSION[$codigoSessao]))
        {
            $codigo = $arraySession['codigo'];

            foreach ($_SESSION[$codigoSessao] as $k => $v)
            {
                if ($v['codigo'] == $codigo)
                {
                    unset($_SESSION[$codigoSessao][$codigo]);
                }
            }
        }

        $_SESSION[$codigoSessao][$arraySession['codigo']] = $arraySession;

        $this->ResponseJson('Utilizante inserido com sucesso', 200);
    }

    public function removerUltilizanteSessao()
    {
        $tipo = $_POST['codigoParametro']['tipo'];
        $codigo = $_POST['codigoParametro']['codigo'];

        $codigoSessao = $this->CodigoDaSessaoUtilizante($tipo);

        foreach ($_SESSION[$codigoSessao] as $k => $v)
        {
            if ($v['codigo'] == $codigo)
            {
                unset($_SESSION[$codigoSessao][$codigo]);
            }
        }
    }

    public function listarUltilizanteSessao()
    {
        $tipo = $_POST['codigoParametro']['tipo'];

        if (isset($_POST['codigoParametro']['consulta_banco']))
        {
            $codigoFinanceiro = $_POST['codigoParametro']['codigo_financeiro'];

            $this->ListarUtilizantesTitulo($tipo, $codigoFinanceiro);
        }

        $codigoSessao = $this->CodigoDaSessaoUtilizante($tipo);

        $this->ResponseJson('Lista de utilizantes carregada com sucesso', 200, $_SESSION[$codigoSessao]);
    }

    private function CodigoDaSessaoUtilizante($codigo)
    {
        $usuarioLogado = $this->authUserData('codigoFuncionario');

        if (isset($_SESSION['titulo_controle_sessao']))
        {
            return md5($usuarioLogado . $codigo . $this->GetParam('codigo'));
        }

        return md5($usuarioLogado . $codigo);
    }

    private function ResponseJson($msg, $status = 200, $dados = [])
    {
        echo json_encode(['status' => $status, 'mensagem' => $msg, 'dados' => $dados]);
        exit;
    }

    //FIM - Conjunto de funções para sistematizar a forma de adicionar os utilizantes.

    private function ListarUtilizantesTitulo($tipo, $codigoControleFinanceiro)
    {
        $where = " codigo > 0 AND tipo = {$tipo} AND codigo_financeiro = {$codigoControleFinanceiro} ";

        $utilizanteModel = new utilizanteFinanceiroGestorModel();
        $dadosRetorno = $utilizanteModel->ListarTodos($where);

        $codigoSessao = $this->CodigoDaSessaoUtilizante($tipo);

        unset($_SESSION[$codigoSessao]);

        foreach ($dadosRetorno as $k => $v)
        {
            $v['valor'] = number_format($v['valor'], 2, ',', '.');
            $dados = $v;
            $dados['vencimento'] = $dados['data'];
            $dados['nomePessoa'] = $dados['nome'];
            $dados['pessoa'] = $dados['codigo_utilizante'];
            $dados['financeiro'] = $dados['codigo_financeiro'];

            unset($dados['data'], $dados['nome'], $dados['codigo_utilizante'], $dados['codigo_financeiro']);

            $_SESSION[$codigoSessao][$v['codigo']] = $dados;
        }
    }

    private function GravarUtilizantes($codigoControleFinanceiro, $tipo, $objModel)
    {
        $conversao = new conversaoHelper();
        $codigoSessao = $this->CodigoDaSessaoUtilizante($tipo);

        if (isset($_SESSION[$codigoSessao]))
        {
            $objModel->raw(" DELETE FROM UtilizanteFinanceiro WHERE codigo_financeiro = {$codigoControleFinanceiro} ");

            foreach ($_SESSION[$codigoSessao] as $k => $v)
            {
                $valor = $v['valor'];

                if (strpos($valor, ',') > 0)
                {
                    $valor = $conversao->Moeda($valor);
                }

                $dados = [
                    'tipo' => $v['tipo'],
                    'codigo_utilizante' => $v['pessoa'],
                    'nome' => $v['nomePessoa'],
                    'valor' => $valor,
                    'data' => $conversao->convDataAmericano($v['vencimento']),
                    'codigo_usuario' => $this->authUserData('codigoFuncionario'),
                    'codigo_financeiro' => $codigoControleFinanceiro,
                    'data_cadastro' => date('Y-m-d H:i:s'),
                    'data_alteracao' => date('Y-m-d H:i:s'),
                ];

                $objModel->insert("UtilizanteFinanceiro", $dados);
            }

            unset($_SESSION[$codigoSessao]);

            return true;
        }
    }

    private function LimpaSessaoTituloUtilizante($tipo)
    {
        $codigoSessao = $this->CodigoDaSessaoUtilizante($tipo);

        unset($_SESSION['titulo_controle_sessao']);
        unset($_SESSION[$codigoSessao]);
    }

    private function ValidaValoresTitulosUtilizantes($valorTitulo, $tipo)
    {
        $conversor = new conversaoHelper();
        $codigoSessao = $this->CodigoDaSessaoUtilizante($tipo);

        $soma = 0;
        $valoresSessao = array_column($_SESSION[$codigoSessao], 'valor');

        foreach ($valoresSessao as $k => $v)
        {
            $soma += $v;
        }

        $valorTituloVal = round($valorTitulo, 2);
        $somaVal = round($soma, 2);

        if ($valorTituloVal != $somaVal)
        {
            return false;
        }

        return true;
    }

    private function ValidaValoresTitulosUtilizantesEditar($valorTitulo, $tipo)
    {
        $conversor = new conversaoHelper();
        $codigoSessao = $this->CodigoDaSessaoUtilizante($tipo);

        $soma = 0;
        $valoresSessao = array_column($_SESSION[$codigoSessao], 'valor');

        foreach ($valoresSessao as $k => $v)
        {
            $soma += $conversor->Moeda($v);
        }

        $valorTituloVal = round($valorTitulo, 2);
        $somaVal = round($soma, 2);

        if ($valorTituloVal != $somaVal)
        {
            return false;
        }

        return true;
    }
}
