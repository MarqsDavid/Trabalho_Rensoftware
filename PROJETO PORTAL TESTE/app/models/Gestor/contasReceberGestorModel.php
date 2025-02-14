<?php

class contasReceberGestorModel extends Model
{
    public $_tabela = "controleFinanceiro";
    public $msgRetornoApiBoleto = '';

    /**
     * Thiago Barros - Tratando parametros recebidos api easyren
     * 16/11/2020
     */
    public $msgRetornoApiEasyren = "";

    public function consultaContasReceber($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getContasReceber($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getCliente($where)
    {
        return $this->read(
            null,
            [
                "cf.codigo codigo" => "",
                "cliente.email email" => "",
                "cliente.nome nome" => "",
                "cf.url_boleto url_boleto" => "",
            ],
            "controleFinanceiro cf",
            "inner join cliente on cliente.codigo = cf.codigo_cliente",
            $where,
            null,
            null,
            null
        );
    }

    public function consultaContasReceberViewBaixa($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, [
            "codigo" => "",
            "Pessoa" => "",
            "codigo_cliente" => "",
            "emissao" => "",
            "vencimento" => "",
            "vencimento2" => "",
            "dataPagamento" => "",
            "valor" => "",
            "sum(round(valorPago,2)) valorPago" => "",
            "valorRestante" => "",
            "percentualJuros" => "",
            "percentualMulta" => "",
            "sum(round(TotalDebito,2)) TotalDebito" => "",
            "nossoNumero" => "",
            "codigo_referencia" => "",

        ], "View_baixaControleFinanceiro", $join, $where, "group by codigo", $limit, $orderby);
    }

    // Este vencimento servirá para mostrar a data miníma do Contas a Receber
    public function vencimentoMinimoContasReceber($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, ["date(MIN(vencimento)) as vencimento" => ""], $tabela, $join, "tipo = 1", $and, $limit, $orderby);
    }

    public function getEdit($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read(
            $top,
            [
                "controleFinanceiro.codigo" => "",
                "controleFinanceiro.tipo" => "",
                "controleFinanceiro.codigo_cliente" => "",
                "controleFinanceiro.codigo_despesaReceita" => "",
                "controleFinanceiro.codigo_formaPagamento" => "",
                "controleFinanceiro.codigo_contaBancaria" => "",
                "controleFinanceiro.tipoPessoa" => "",
                "controleFinanceiro.numeroDocumento" => "",
                "date(controleFinanceiro.emissao) emissao" => "",
                "date(controleFinanceiro.vencimento) vencimento" => "",
                "date(controleFinanceiro.vencimento2) vencimento2" => "",
                "controleFinanceiro.valor" => "",
                "controleFinanceiro.valorPago" => "",
                "controleFinanceiro.valorRestante" => "",
                "controleFinanceiro.dataPagamento" => "",
                "controleFinanceiro.percentualJuros" => "",
                "controleFinanceiro.percentualMulta" => "",
                "controleFinanceiro.historico" => "",

                "cli.codigo as codigoCliente" => "",
                "cli.nome as nomeCliente" => "",
            ],
            $tabela,
            "join cliente cli on controleFinanceiro.codigo_cliente = cli.codigo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function somarTotalizadoresContasReceber($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby, $dataInicial, $dataFinal)
    {
        // Data referente aos pagamento de hoje
        $dataHoje = date('Y-m-d');

        return $this->read(
            $top,
            [
                "COALESCE(SUM(totalDebito), 0) AS valorAberto" => "",
                "(select coalesce(sum(totalDebito),0) as vencimentoHoje from VIEW_controleFinanceiro where tipo = 1 and dataPagamento is null and date(vencimento) = '{$dataHoje}') as VencimentoHoje" => "",
                "(select coalesce(sum(TotalDebito),0) as atrasoHoje from VIEW_controleFinanceiro where tipo = 1 and dataPagamento is null and date(vencimento) < '{$dataHoje}') as atrasoHoje" => "",
                // "(select coalesce(sum(valorPago),0) as pago from View_baixaControleFinanceiro where tipo = 1 and date(dataPagamento) between '{$dataInicial}' and '{$dataFinal}') as pago" => "",
                // "(select coalesce(sum(ValorPago),0) as pagoHoje from View_baixaControleFinanceiro where tipo = 1 and date(dataPagamento) = '{$dataHoje}') as pagoHoje" => "",
                "(select coalesce(sum(c_interno_3.valorPago),0) as pago from baixaControleFinanceiro b_interno inner join controleFinanceiro c_interno_3 on c_interno_3.codigo = b_interno.codigo_controleFinanceiro where c_interno_3.tipo = 1 and date(c_interno_3.dataPagamento) between '{$dataInicial}' and '{$dataFinal}') as pago" => "",
                "(select coalesce(sum(b_interno_2.valor),0) as pagoHoje from baixaControleFinanceiro b_interno_2 inner join controleFinanceiro c_interno_4 on c_interno_4.codigo = b_interno_2.codigo_controleFinanceiro where c_interno_4.tipo = 1 and date(c_interno_4.dataPagamento) = '{$dataHoje}') as pagoHoje" => "",

            ],
            $tabela,
            $join,
            "tipo = 1 AND dataPagamento IS NULL AND DATE(vencimento) BETWEEN '{$dataInicial}' and '{$dataFinal}'",
            $and,
            $limit,
            $orderby
        );
    }

    /** Totalizadores do contas a Receber*/
    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    public function totalizadorEmAberto($dataInicial, $dataFinal)
    {
        $_ = null;
        return $this->read(
            $_,
            ['COALESCE(SUM(totalDebito), 0) AS ValorAberto' => ''],
            'VIEW_controleFinanceiro',
            $_,
            "tipo = 1 AND dataPagamento IS NULL AND DATE(vencimento) BETWEEN '{$dataInicial}' AND '{$dataFinal}'"
        )[0];
    }

    public function totalizadorVencimentoHoje($dataAtual)
    {
        $_ = null;
        return $this->read(
            $_,
            ['COALESCE(SUM(totalDebito), 0) AS VencimentoHoje' => ''],
            'VIEW_controleFinanceiro',
            $_,
            "tipo = 1 AND dataPagamento IS NULL AND DATE(vencimento) = '{$dataAtual}'"
        )[0];
    }

    public function totalizadorEmAtrazo($dataAtual)
    {
        $_ = null;
        return $this->read(
            $_,
            ['COALESCE(SUM(TotalDebito), 0) AS AtrasoHoje' => ''],
            'VIEW_controleFinanceiro',
            $_,
            "tipo = 1 AND dataPagamento IS NULL AND DATE(vencimento) < '{$dataAtual}'"
        )[0];
    }

    public function totalizadorRecebidas($dataInicial, $dataFinal)
    {
        $_ = null;
        return $this->read(
            $_,
            ['COALESCE(sum(b_interno.valor), 0) valorPago' => ''],
            'baixaControleFinanceiro b_interno',
            "INNER JOIN controleFinanceiro c_interno_3 ON c_interno_3.codigo = b_interno.codigo_controleFinanceiro",
            "c_interno_3.tipo = 1 and date(b_interno.data) between '{$dataInicial}' and '{$dataFinal}'"
        )[0];
    }

    public function totalizadorRecebidasHoje($dataAtual)
    {
        $_ = null;
        return $this->read(
            $_,
            ['COALESCE(sum(b_interno.valor), 0) pagoHoje' => ''],
            'baixaControleFinanceiro b_interno',
            "INNER JOIN controleFinanceiro c_interno_3 ON c_interno_3.codigo = b_interno.codigo_controleFinanceiro",
            "c_interno_3.tipo = 1 and date(b_interno.data) = '{$dataAtual}'"
        )[0];
    }
    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    // Este método será responsável por buscar valores na View_Utilizante
    public function getPessoaView($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    // Este método será responsável por buscar valores na View_Utilizante do tipo cliente para os relatórios
    public function getClienteView($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, "View_Utilizante", $join, $where, $and, $limit, $orderby);
    }

    // Este método será responsável por mostrar os relatórios da view controle financeiro
    // Este método será responsável Também por mostrar os relatórios por periodos
    // Este método será responsável Também por mostrar as formas de pagamentos nos relatórios de contas a receber
    public function getClienteViewControleFinanceiro($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read(
            $top,
            [
                "vc.codigo" => "",
                "vc.Pessoa" => "",
                "vc.CodigoPessoa" => "",
                "vc.numeroDocumento" => "",
                "vc.nossoNumero" => "",
                "vc.emissao" => "",
                "vc.vencimento" => "",
                "vc.dataPagamento" => "",
                "vc.totalDebito" => "",
                "vc.valorJuros" => "",
                "vc.valorMulta" => "",
                "vc.valorPago" => "",
                "vc.valorRestante" => "",
            ],
            "VIEW_controleFinanceiro vc",
            $join,
            $where,
            $and,
            $orderby,
            $limit
        );
    }

    // Metodo semelhante o de cima com pequenas mundancas
    public function getClienteControleFinanceiroPorProduto($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read(
            $top,
            [
                "bcf.codigo" => "",
                "bcf.Pessoa" => "",
                "bcf.CodigoPessoa" => "",
                "bcf.numeroDocumento" => "",
                "bcf.nossoNumero" => "",
                "bcf.emissao" => "",
                "bcf.vencimento" => "",
                "bcf.dataPagamento" => "",
                "bcf.totalDebito" => "",
                "bcf.valor" => "",
                "bcf.valorJuros" => "",
                "bcf.valorMulta" => "",
                "bcf.valorPago" => "",
                "bcf.valorRestante" => "",
                "cliente.cnpjCpf" => "",
                "bcf.origem" => "",
                "bcf.historico" => "",
            ],
            "VIEW_controleFinanceiro bcf",
            'inner join cliente on cliente.codigo = bcf.codigo_cliente and bcf.tipo = 1 ',
            $where,
            $and,
            $orderby,
            $limit
        );
    }

    public function relatorioAgrupadoPorRevenda($tabela, $fields, $join, $where, $and)
    {
        return $this->read(
            null,
            $fields,
            $tabela,
            $join,
            $where,
            $and,
            null,
            null
        );
    }

    public function relatorioRevendaEasyRen($where)
    {
        return $this->read(
            null,
            [
                'u.codigo' => '',
                'u.nome' => '',
                'sum(vbf.valorPago) valor' => '',
                'f.percentual_comissao percentual' => '',
                'sum(vbf.valorPago * (f.percentual_comissao / 100)) percentual_comissao' => '',
            ],
            "View_baixaControleFinanceiro vbf",
            "inner join cliente c on vbf.codigo_cliente = c.codigo
            inner join unidade u on u.codigo = c.representante_codigo
            inner join funcionario f on (f.codigo_unidade = u.codigo and f.principal = 'sim')",
            $where,
            "group by u.codigo",
            null,
            null
        );
    }

    public function getFiltrarPorPagamentoDiario($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read(
            $top,
            [
                "c.codigo codigoCliente" => "",
                "c.nome nomeCliente" => "",
                "c.razao" => "",
                "c.cnpjCpf" => "",
                "cf.numeroDocumento" => "",
                "date(cf.emissao) emissao" => "",
                "date(cf.vencimento) vencimento" => "",
                "date(bf.dataPagamento) dataPagamento" => "",
                "fp.descricao formaPagamento" => "",
                "bf.lancamento" => "",
                "bf.valorPago" => "",
                "cf.nossoNumero" => "",
            ],
            "View_baixaControleFinanceiro bf",
            "INNER JOIN formaPagamento fp ON fp.codigo = bf.codigo_formaPagamento
            inner join controleFinanceiro cf on cf.codigo = bf.codigo
            inner join cliente c on c.codigo = bf.codigo_cliente",
            $where,
            $and,
            $orderby,
            $limit
        );
    }

    // Ricardo Santos
    // Foi adicionado mais um parâmetro no método
    // para informar o codigo do cliente
    public function consumirApiBoletoEasyRen($arrayDados, $codigoConta)
    {

        $conversao = new conversaoHelper();
        $dadosConfiguracao = new contasReceberGestorModel();
        $resultadoCofiguracao = $dadosConfiguracao->configuracaoEmissaoBoleto($codigoConta);
        $codigoTitulo = null;

        if (count($resultadoCofiguracao) < 1) {
            return false;
        }

        if (!empty($arrayDados["codigo_titulo"])) {
            $codigoTitulo = $arrayDados["codigo_titulo"];
            unset($arrayDados["codigo_titulo"]);
        }

        $percentualJuros = $arrayDados['PercentualJuros'];
        
        $valorBoleto = floatval(str_replace(',', '.', $arrayDados['Valor']));

        if (!empty($percentualJuros)) {
            
            $percentualJuros = floatval(str_replace(',', '.', $arrayDados['PercentualJuros']));

            if ($percentualJuros > 0) {
            
                // Calcula o valor dos juros diarios
                $valorJurosDiario = ($valorBoleto * $percentualJuros) / 100;
                $valorJurosDiario = round($valorJurosDiario, 2);           
                $valorJurosDiario = $conversao->MoedaPadraoBR($valorJurosDiario);
                $arrayDados['ValorJuros'] = $valorJurosDiario;

                // if($valorJurosDiario <= 0){
                //     $arrayDados["PercentualJuros"] = $percentualJuros;
                // }
                
                $arrayDados['MsgJuros'] = "Após o Vencimento Cobrar Juros de R$ {$valorJurosDiario} ao Dia";
            }
        }

        $percentualMulta = $arrayDados['PercentualMulta'];

        if (!empty($percentualMulta)) {
            
            $percentualMulta = floatval(str_replace(',', '.', $arrayDados['PercentualMulta']));

            if ($percentualMulta > 0) {
                
                 // Calcula o valor da multa
                $valorMulta = ($valorBoleto * $percentualMulta) / 100;
                $valorMulta = round($valorMulta, 2);
                $valorMulta = $conversao->MoedaPadraoBR($valorMulta);
                $arrayDados['ValorMulta'] = $valorMulta;
                // if($valorMulta<=0){
                //     $arrayDados["PercentualMulta"] = $percentualMulta;
                // }
                
                $arrayDados['MsgMulta'] = "Após o Vencimento Cobrar Multa de R$ {$valorMulta}";
            }
        }

        unset($arrayDados['codigoCliente']);

        $resultadoCofiguracao["CnpjCedente"] = $conversao->soNumero($resultadoCofiguracao["CnpjCedente"]);
        $arrayDados["NumeroCpfcnpjCliente"] = $conversao->soNumero($arrayDados["NumeroCpfcnpjCliente"]);

        $helpApiBoleto = new HelpAPIBoleto();
        $url = Model::configuracao()["urlApi"]['apiCobranca'] . "GerarBoleto";

        $resultadoCofiguracao["AmbienteApi"] = Model::configuracao()["ambienteApiCobranca"];
        $arrayMerge = array_merge($arrayDados, $resultadoCofiguracao);

        if ($codigoTitulo) {
            $this->gravarJsonEnvio([
                "codigo_titulo" => $codigoTitulo,
                "json" => json_encode($arrayMerge)
            ]);
        }



        $retorno = $helpApiBoleto->apiBoletoEasyRen($url, $arrayMerge);
        $dadosRetornoApi = json_decode($retorno, true);

        $this->msgRetornoApiBoleto = !empty($helpApiBoleto->erroRequest) ? $helpApiBoleto->erroRequest : "";
        $dadosRetornoApi['msgRetorno'] = $this->msgRetornoApiBoleto;

        if ($dadosRetornoApi['status'] == 201) {
            if (!empty($dadosRetornoApi["urlBoleto"]) && !empty($dadosRetornoApi["nossoNumero"]) && $resultadoCofiguracao["CodigoBanco"] == "001") {
                try {
                    $contabancariaModel = new contaBancariaModel();
                    $contabancariaModel->update(null, ["sequenciaNossoNumero" => $resultadoCofiguracao["NossoNumero"]], "codigo = {$codigoConta}");
                } catch (\Exception $ex) {
                }
            }

            return $dadosRetornoApi;
        } else {
            $this->gravarJsonEnvio([
                "codigo_titulo" => $codigoTitulo,
                "json" => json_encode($arrayMerge)
            ]);

            return $dadosRetornoApi;
        }
    }


    public function cadastrarNovaLojaEasyren($dadosCliente)
    {
        try {
            $dados = http_build_query($dadosCliente);
            $endPointApi = model::configuracao()['urlApi']['easyren'];
            $urlMetodo = "{$endPointApi}/api/gestaocliente/cadastrarLoja?tipoRetorno=1";

            $ch = curl_init($urlMetodo);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, "{$dados}");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                [
                    "Cache-Control: no-cache",
                    "Content-Type: application/x-www-form-urlencoded",
                    "token-app: pidcVHuKvq2DHJWwvN9hs"
                ]
            );
            $response = curl_exec($ch);
            $err = curl_error($ch);
            curl_close($ch);

            if ($err != "") {
                return false;
            } else {
                /**
                 * Thiago Barros - Tratando parametros recebidos api easyren
                 * 16/11/2020
                 */
                $resposta = json_decode($response, true);

                if (!isset($resposta["Status"]) || !isset($resposta["Mensagem"])) {
                    return false;
                }

                $this->msgRetornoApiEasyren = $resposta["Mensagem"];

                if ($resposta["Status"] == "true") {
                    return true;
                }

                return false;
            }
        } catch (\Exception $e) {
            return false;
        }
    }

    public function consultaPendenciaFinanceiraCliente($codigoCliente, $diasVencimento)
    {
        $vencimentoMaximo = date('Y-m-d', strtotime(date('Y-m-d') . ' - ' + $diasVencimento + ' days'));
        $where = "cliente.codigo = {$codigoCliente}";
        $whereControleFinanceiro = "(dataPagamento is null || dataPagamento = '0000-00-00') and date(vencimento) < '{$vencimentoMaximo}'";
        $whereTitulos = "(pagamento is null || pagamento = '0000-00-00') and date(data_vencimento) < '{$vencimentoMaximo}'";

        $colunas = [
            'cliente.codigo' => '',
            'cliente.clienteIsentoCobranca' => '',
            'CAST(ativo AS UNSIGNED) as ativo' => '',
            "(select count(1) from controleFinanceiro where {$whereControleFinanceiro} and codigo_cliente = cliente.codigo) as qtdControleFinanceiro" => '',
            "(select count(*) from titulos where {$whereTitulos} and codigo_cliente = cliente.codigo) as qtdTitulos" => ''
        ];

        return $this->Read($top, $colunas, 'cliente', $join, $where, $and, $limit, $orderby);
    }

    public function consultaMensalidadeGeradaCliente($codigoCliente, $data)
    {
        $mes = date('m', strtotime($data));
        $ano = date('Y', strtotime($data));

        $where = "cliente.codigo = {$codigoCliente}";
        $whereControleFinanceiro = "(dataPagamento is null || dataPagamento = '0000-00-00') and month(vencimento) = {$mes} and year(vencimento) = {$ano}";
        $whereTitulos = "(pagamento is null || pagamento = '0000-00-00') and month(data_vencimento) = {$mes} and year(data_vencimento) = {$ano}";

        $colunas = [
            'cliente.codigo' => '',
            'cliente.clienteIsentoCobranca' => '',
            'CAST(ativo AS UNSIGNED) as ativo' => '',
            "(select count(1) from controleFinanceiro where {$whereControleFinanceiro} and codigo_cliente = cliente.codigo) as qtdControleFinanceiro" => '',
            "(select count(*) from titulos where {$whereTitulos} and codigo_cliente = cliente.codigo) as qtdTitulos" => ''
        ];

        return $this->Read($top, $colunas, 'cliente', $join, $where, $and, $limit, $orderby);
    }

    public function gerarMensalidadeCliente($mesMens, $anoMens)
    {
        set_time_limit(0);

        $gestorsession = new GestorSession();

        //consultar banco padrao produto easyren
        $contaBancaria = new contaBancariaModel();
        $whereConta =  'tipo_produto_faturamento = 1';
        $contaBancariaEsyren = $contaBancaria->ListaContasBancarias($whereConta);

        if (empty($contaBancariaEsyren)) {
            echo $gestorsession->toastErro('Erro', "Configurações de contas a receber Easyren não definida.", 8000)->redirect($urlDefault)->toastShow();
            exit;
        }

        //Atualizar todos os clientes com a conta banco easyren
        $dadosAtualizaContaBancaria = [
            "codigo_contaBancaria" => $contaBancariaEsyren[0]['codigo']
        ];

        $modelAtualizaContabancariaEasyre = new Model();
        $modelAtualizaContabancariaEasyre->update('cliente', $dadosAtualizaContaBancaria, "clienteEasyRen = 1");

        
        //limpa os logs do processo de geração de mensalidade
        $retornoLimpaLog = $this->LimparlogErroFluxoEnvioBoletoCliente(1);

        if ($retornoLimpaLog == false) {
            echo $gestorsession->flash('', "Dados de configuração não estão configurados corretamente");
            return false;
        }

        // $where = "cliente.statusCompraErpWeb = 2 and cliente.clienteEasyRen = 1 and cliente.status = 1 and cliente.ativo = true";
        $where = "cliente.clienteEasyRen = 1 and cliente.status = 1 and cliente.ativo = true and date(cliente.data_cad) < '{$anoMens}-$mesMens-01'";

        $whereOrigem = "origem = 5";
        $whereControleFinanceiro = "origem = 5 and mesGeracaoMensalidade = '{$mesMens}' and anoGeracaoMensalidade = '{$anoMens}'";
        $colunas = [
            'cliente.*' => '',
            "(select date(vencimento) from controleFinanceiro where {$whereOrigem} and codigo_cliente = cliente.codigo order by vencimento desc limit 1) as ultimaMensalidadeGerada" => '',
            "(select count(1) from controleFinanceiro where {$whereControleFinanceiro} and codigo_cliente = cliente.codigo) as qtdMensalidadeAberta" => '',
            "(select sum(valor_mensalidade) from clienteAplicativo where codigo_cliente = cliente.codigo) as valorMensalidade" => '',
            "c.nome cidadeNome" => "",
            "uf.sigla siglaEstado" => "",
        ];

        // Essa verificação de limite deve ser adicionada para todos, ou seja, nesse caso aqui está adicionando limit de um somente para teste
        $consulta = $this->Read(
            null,
            $colunas,
            'cliente',
            "INNER JOIN cidade c ON c.codigo = cliente.cidade_codigo
            inner join uf on uf.codigo = c.codigo_uf",
            $where,
            "HAVING valorMensalidade > 0",
            "cliente.codigo desc",
            null
        );


       


        $retornoSucesso = true;
        $valorBoletos = 0;
        $quantidadeBoletos = 0;
        $codigoRemessaLog = $this->GerarLogRemessa($mesMens, $anoMens, $quantidadeBoletos, $valorBoletos);

        if (is_null($codigoRemessaLog) || $codigoRemessaLog == 0) {
            return false;
        }

        if (count($consulta) > 0) {
            $selecionaContaReceber = new contasReceberGestorModel();

            // Percorre a lista clientes
            foreach ($consulta as $item) {
                $whereContaReceber = "codigo_cliente = {$item['codigo']} AND {$whereControleFinanceiro}";
                $resultadoContaReceber = $selecionaContaReceber->getContasReceber(null, null, null, null, $whereContaReceber, "order by codigo desc", null, null);

                $count_resultadoContaReceber = count($resultadoContaReceber);

                if ($count_resultadoContaReceber == 0) {
                    $valorBoletos += $item['valorMensalidade'];
                    $quantidadeBoletos++;

                    $resultadoEnvioBoleto = $this->gerarBoletosParaClientes($item, $mesMens, $anoMens, $modelTranzactionOperacao, $codigoRemessaLog);

                    if ($resultadoEnvioBoleto == false) {
                        $msgEnvio = "Não foi possível criar um contas a receber para o cliente informado";
                        $this->logErroFluxoEnvioBoletoCliente($item['codigo'], date('Y-m-d H:i:s'), $msgEnvio, 3);
                    }
                }
            }

            $this->GerarLogRemessa($mesMens, $anoMens, $quantidadeBoletos, $valorBoletos, $codigoRemessaLog);
        } else {
            $retornoSucesso = false;
        }

        $this->consultaContaAReceberGerarBoletos();
        return $retornoSucesso;
    }

    private function gerarBoletosParaClientes($clientesConsultados = [], $mesVenc, $anoVenc, $objConnection, $codigoRemessaLog = null)
    {
        // Esta condição deve ser analizada com o Jornilson
        if (count($clientesConsultados) < 1) {
            return false;
        }

        //consulta configuracao gestor
        $configuracao = new configuracaoGestorModel();
        $dadosConfiguracao = $configuracao->getConfiguracaoGestor();

        if (count($dadosConfiguracao) < 1) {
            return false;
        }

        $dadosConfiguracao = $dadosConfiguracao[0];

        // Ricardo Santos
        // 02/06/2020
        // adicionando a busca padrão na geração de mensalidade
        $configContaBancaria = new contaBancariaModel();
        $codigo_contaBancaria = isset($clientesConsultados['codigo_contaBancaria']) ? $clientesConsultados['codigo_contaBancaria'] : 0;


        $whereConfigConta = "codigo = {$codigo_contaBancaria}";
        $resultadoConfig = $configContaBancaria->selecinaContaBancaria(null, null, null, null, $whereConfigConta, null, null, 1);


        if (count($resultadoConfig) < 1) {
            return false;
        }

        if ($clientesConsultados['valorMensalidade'] > 0) {
            $diaVencimentoUltimaMensalidade = isset($clientesConsultados['dia_vencimento_boleto']) ? $clientesConsultados['dia_vencimento_boleto'] : 1;
            $mesVencimentoUltimaMensalidade = isset($mesVenc) ? $mesVenc : date('m');
            $anoVencimentoUltimaMensalidade = isset($anoVenc) ? $anoVenc : date('Y');

            $ultimoDiaMes = date('t', strtotime("{$anoVencimentoUltimaMensalidade}-{$mesVencimentoUltimaMensalidade}"));

            if ($diaVencimentoUltimaMensalidade > $ultimoDiaMes) {
                $diaVencimentoUltimaMensalidade = $ultimoDiaMes;
            }

            $proximoVencimento = $anoVencimentoUltimaMensalidade . '-' . $mesVencimentoUltimaMensalidade . '-' . $diaVencimentoUltimaMensalidade;

            // Quando a data de vencimento for menor que a data de emissão será adicionado 2 dias de carrencia.
            // Exemplo: Dia do vencimento do cliente = 1, e o boleto não foi gerado ante do dia do vencimento.
            // para não ser gerado com o vencimento será adiconado 2 dias.

            if (strtotime($proximoVencimento) <= strtotime(date('Y-m-d'))) {
                $proximoVencimento = date('Y-m-d', strtotime("+4 days", strtotime(date('Y-m-d'))));
            }

            $DataVencimentoBoleto = date('d/m/Y', strtotime($proximoVencimento));

            $codigoControleFinanceiro = $this->codigoMax('controleFinanceiro');
            $codigoControleFinanceiro = $codigoControleFinanceiro + 1;
            $dadosContaReceberCli = [
                "codigo" => $codigoControleFinanceiro,
                "tipo" => 1,
                "origem" => 5,
                "codigo_funcionario_logado" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
                "codigo_cliente" => $clientesConsultados['codigo'],
                "tipoPessoa" => 1, // Nesse caso o tipo de pessoa será 1, pois está se tratando de cliente
                "emissao" => date('Y-m-d'),
                "vencimento" => $proximoVencimento,
                "valor" => $clientesConsultados['valorMensalidade'],
                "CodigoPessoa" => $clientesConsultados['codigo'],
                "url_boleto" => "",
                "nossoNumero" => 0,
                "codigo_despesaReceita" => $dadosConfiguracao['codigo_despesaReceitaFaturamentoEasyren'],
                "codigo_formaPagamento" => $dadosConfiguracao['codigo_formaPagamentoFaturamentoEasyren'],
                "codigo_contaBancaria" => $resultadoConfig[0]['codigo'],
                "valorPago" => 0,
                "valorRestante" => $clientesConsultados['valorMensalidade'],
                "numeroDocumento" => "",
                "historico" => "",
                "mesGeracaoMensalidade" => $mesVenc,
                "anoGeracaoMensalidade" => $anoVenc,
                "percentualMulta" => "1,99",
                "percentualJuros" => "0,085",
            ];

            $modelTranzactionOperacao = new Model();
            $retornoInsertControleFinanceiro = $modelTranzactionOperacao->insert("controleFinanceiro", $dadosContaReceberCli);

            /**
             * Gravando log do título gerado na remessa
             * Thiago Barros - 17/09/2020
             */
            if (!is_null($codigoRemessaLog)) {
                $dataTituloRemessa = [
                    'codigoRemessa' => $codigoRemessaLog,
                    'codigoControleFinanceiro' => $codigoControleFinanceiro,
                ];

                $tituloRemessa = new titulosRemessaGestorModel();
                $tituloRemessa->Create($dataTituloRemessa);
            }

            if ($retornoInsertControleFinanceiro == false) {
                $this->logErroFluxoEnvioBoletoCliente($clientesConsultados['codigo'], date('Y-m-d H:i:s'), 'Não foi possível criar o contas a receber de mensalidade recorrente', 1);
                return false;
            }

            //chama a emissao de boleto
            $dadosBoleto = [
                "Valor" => number_format($clientesConsultados['valorMensalidade'], 2, ',', '.'),
                "NomeCliente" => $clientesConsultados['nome'],
                "LogradouroCliente" => $clientesConsultados['endereco'],
                "CepCliente" => ($clientesConsultados['cep']) ? $clientesConsultados['cep'] : '99999999',
                "NumeroCpfcnpjCliente" => $clientesConsultados['cnpjCpf'],
                "BairroCliente" => $clientesConsultados['bairro'],
                "MunicipioCliente" => $clientesConsultados['cidadeNome'],
                "UfCliente" => $clientesConsultados['siglaEstado'],
                "NumeroLogradouroCliente" => ($clientesConsultados['numeroEndereco'] != "") ? $clientesConsultados['numeroEndereco'] : '0',
                "ComplementoLogradouroCliente" => "",
                "QuantidadeDiasVencimento" => 0,
                "DataVencimento" => $DataVencimentoBoleto,
                // Esta coluna no array será somente para pegar o valor do código do cliente caso ocorra algum erro
                "MsgDemonstrativoPadrao" => "PAGAVEL SOMENTE NO DINHEIRO",
                "MsgInstrucaoPagamento" => "Pagável em qualquer agência bancaria",
                "MsgJuros" => "Após o Vencimento Cobrar Juros de R$ 0,085 ao Dia",
                "MsgMulta" => "Após o Vencimento Cobrar Multa de R$ 1,99 ao Dia",
                "codigoCliente" => $clientesConsultados['codigo'],
                "PercentualMulta" => "1,99",
                "PercentualJuros" => "0,085",
                "PrazoDiasProtesto" => "0",

            ];

            $contaBancaria_codigo = isset($clientesConsultados['codigo_contaBancaria']) ? $clientesConsultados['codigo_contaBancaria'] : 0;
            $retornoBoleto = $this->consumirApiBoletoEasyRen($dadosBoleto, $contaBancaria_codigo);

            try {
                $urlBoleto = $retornoBoleto['urlBoleto'];
                $nossoNumero = $retornoBoleto['nossoNumero'];
            } catch (\Exception $e) {
                $urlBoleto = '';
                $nossoNumero = 0;
            }

            if ($this->msgRetornoApiBoleto != '') {
                $this->logErroFluxoEnvioBoletoCliente($clientesConsultados['codigo'], date('Y-m-d H:i:s'), $this->msgRetornoApiBoleto, 1, $codigoControleFinanceiro);
            }

            $msgHistoricoControleFinanceiro = substr("Mensalidade Easyren: {$this->msgRetornoApiBoleto}", 0, 250);
            $dadosAtualizaControleFinanceiro = [
                "url_boleto" => $urlBoleto,
                "nossoNumero" => $nossoNumero,
                "historico" => $msgHistoricoControleFinanceiro,
            ];

            $modelAtualiza = new Model();
            $modelAtualiza->update('controleFinanceiro', $dadosAtualizaControleFinanceiro, "codigo={$codigoControleFinanceiro}");
        }

        return true;
    }

    private function consultaContaAReceberGerarBoletos()
    {
        try {
            $where = "controleFinanceiro.codigo > 0 and controleFinanceiro.origem = 5 and controleFinanceiro.nossoNumero = 0 and ( controleFinanceiro.url_boleto is null or controleFinanceiro.url_boleto = '' )";

            $controleFinanceiroCliente = $this->read(
                $top,
                [
                    // cliente
                    "c.*" => "",
                    "c.codigo_contaBancaria as codigo_contaBancariaCli" => "",
                    // controle financeiro
                    "controleFinanceiro.nossoNumero" => "",
                    "controleFinanceiro.valor" => "",
                    "controleFinanceiro.url_boleto" => "",
                    "date(controleFinanceiro.vencimento) vencimento" => "",
                    "controleFinanceiro.codigo codigoControleF" => "",
                    // cidade e estado
                    "cid.nome nomeCidade" => "",
                    "uf.sigla" => "",
                ],
                $tabela,
                "INNER JOIN cliente c ON c.codigo = controleFinanceiro.codigo_cliente
                inner join cidade cid on cid.codigo = c.cidade_codigo
                inner join uf on uf.codigo = cid.codigo_uf",
                $where,
                $and,
                $limit,
                $orderby
            );

            if (count($controleFinanceiroCliente) < 1) {
                return false;
            }

            foreach ($controleFinanceiroCliente as $controle) {
                $helperValidator = new conversaoHelper();
                $cfValidator = [
                    'valor' => $controle['valor'],
                    'nome' => $controle['nome'],
                    'endereco' => $controle['endereco'],
                    'cep' => $controle['cep'],
                    'cnpjCpf' => $helperValidator->soNumero($controle['cnpjCpf']),
                    'bairro' => $controle['bairro'],
                    'nomeCidade' => $controle['nomeCidade'],
                    'sigla' => $controle['sigla'],
                    'numeroEndereco' => $controle['numeroEndereco'],
                ];

                $resultadoValidacao = true;
                foreach ($cfValidator as $key => $value) {
                    if (empty($value) || is_null($value)) {
                        $resultadoValidacao = false;
                    }
                }

                $validaCEP = $helperValidator->validarCep($controle['cep']);

                if ($validaCEP != true) {
                    $resultadoValidacao = false;
                }

                $arrayInserirDadosBoletos = [
                    "Valor" => number_format($controle['valor'], 2, ',', '.'),
                    "NomeCliente" => $controle['nome'],
                    "LogradouroCliente" => $controle['endereco'],
                    "CepCliente" => ($controle['cep']) ? $controle['cep'] : '99999999',
                    "NumeroCpfcnpjCliente" => $controle['cnpjCpf'],
                    "BairroCliente" => $controle['bairro'],
                    "MunicipioCliente" => $controle['nomeCidade'],
                    "UfCliente" => $controle['sigla'],
                    "NumeroLogradouroCliente" => ($controle['numeroEndereco'] != "") ? $controle['numeroEndereco'] : '0',
                    "ComplementoLogradouroCliente" => "",
                    "QuantidadeDiasVencimento" => 0,
                    "DataVencimento" => date('d/m/Y', strtotime($controle['vencimento'])),
                    // Esta coluna no array será somente para pegar o valor do código do cliente caso ocorra algum erro
                    "codigoCliente" => $controle['codigo'],
                ];



                if ($resultadoValidacao == true) {
                    $retornoBoleto = $this->consumirApiBoletoEasyRen($arrayInserirDadosBoletos, $controle['codigo_contaBancariaCli']);

                    $modelTranzactionOperacao = new Model();

                    $msgHistoricoControleFinanceiro = '';
                    if ($this->msgRetornoApiBoleto != '') {
                        $msgHistoricoControleFinanceiro = substr("Mensalidade Easyren: {$this->msgRetornoApiBoleto}", 0, 250);
                    }

                    $whereContasReceber = " controleFinanceiro.codigo = {$controle['codigoControleF']}";


                    try {
                        $urlBoleto = $retornoBoleto['urlBoleto'];
                        $nossoNumero = $retornoBoleto['nossoNumero'];
                    } catch (\Exception $e) {
                        $urlBoleto = '';
                        $nossoNumero = 0;
                    }

                    $dadosControleFinanceiro = [
                        "url_boleto" => $urlBoleto,
                        "nossoNumero" => $nossoNumero,
                        "historico" => $msgHistoricoControleFinanceiro,
                    ];

                    $modelTranzactionOperacao->Db->beginTransaction();
                    $retornoDetalheBanco = $modelTranzactionOperacao->update("controleFinanceiro", $dadosControleFinanceiro, $whereContasReceber);
                    $modelTranzactionOperacao->commit();
                }
            }

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function logErroFluxoEnvioBoletoCliente($codigoCliente, $dataCad, $msg, $tipoErro, $codigoControleFinanceiro = 0)
    {
        $controleDeErro = new controleDeErroEnvioBoletoClienteGestorModel();

        // $tipoErro = 1: Erro no envio de boletos para o cliente
        // $tipoErro = 2: Erro no envio de email para o cliente
        // $tipoErro = 3: Erro no cadastro de lancamento de contas a receber para o cliente

        try {
            $dadosInserir = [
                "codigoCliente" => $codigoCliente,
                "dataHoraCad" => $dataCad,
                "mensagem" => $msg,
                "tipoMensagem" => $tipoErro,
                "codigoControleFinanceiro" => $codigoControleFinanceiro,
            ];

            $resutadoInserido = $controleDeErro->insert(null, $dadosInserir);

            if ($resutadoInserido == true) {
                return true;
            }
        } catch (\PDOException $e) {
            return false;
        }
    }

    private function LimparlogErroFluxoEnvioBoletoCliente($whereTipo = 1)
    {
        $controleDeErro = new controleDeErroEnvioBoletoClienteGestorModel();

        try {
            $resutadoInserido = $controleDeErro->delete("codigo >= 0 and tipoMensagem = {$whereTipo}");

            if ($resutadoInserido == true) {
                return true;
            } else {
                return false;
            }
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function LimparLogFluxoBoleto($where)
    {
        $controleDeErro = new controleDeErroEnvioBoletoClienteGestorModel();

        try {
            $resutadoInserido = $controleDeErro->delete($where);

            if ($resutadoInserido == true) {
                return true;
            } else {
                return false;
            }
        } catch (\PDOException $e) {
            return false;
        }
    }

    # Esta forma é para que, quando ele estiver em ambiente de produção, ele gera o envio de email de mensalidade para o email do cliente
    # caso ele esteja aqui no teste, ele envia o boleto no email do Jornilson e no meu( Ricardo Batista)...

    private function modoEnvioEmailBoleto()
    {
        return model::configuracao()['envioEmailBoleto'];
    }

    public function configuracaoEmissaoBoleto($codigoConta)
    {
        $whereConfigConta = "contaBancaria.codigo = {$codigoConta}";
        $join = "INNER JOIN banco ON banco.codigo = contaBancaria.codigo_banco";
        $colunas = [
            "contaBancaria.*" => "",
            "banco.numero as numeroBanco" => "",
            "banco.nome as nomeBanco" => "",
        ];

        $configContaBancaria = new contaBancariaModel();
        $resultadoConfig = $configContaBancaria->selecinaContaBancaria(null, $colunas, null, $join, $whereConfigConta, null, null, 1);
        $arrayDadosConfig = [];

        if (count($resultadoConfig) > 0) {
           
                $arrayDadosConfig['CnpjCedente'] = $resultadoConfig[0]['cpf_cnpj'];
                $arrayDadosConfig['NomeCedente'] = $resultadoConfig[0]['titular'];

                $tamanhoStringAgencia = strlen($resultadoConfig[0]['agencia']);
                $agencia = substr($resultadoConfig[0]['agencia'], 0, $tamanhoStringAgencia - 1);

                $tamanhoStringConta = strlen($resultadoConfig[0]['conta']);
                $conta = substr($resultadoConfig[0]['conta'], 0, $tamanhoStringConta - 1);


                if ($resultadoConfig[0]['numeroBanco'] == 756) {
                    $agencia = $resultadoConfig[0]['agencia'];
                    $conta_sem_hifen = str_replace("-", "", $resultadoConfig[0]['conta']);
                    $conta = $conta_sem_hifen;
                }

                $arrayDadosConfig['AgenciaCedenteSemDigito'] = $agencia;
                $arrayDadosConfig['ContaCedenteSemDigito'] = $conta;

                $arrayDadosConfig["NumeroCarteiraCedente"] = $resultadoConfig[0]["carteira_bancaria"];
                $arrayDadosConfig["CodigoBanco"] = str_pad($resultadoConfig[0]["numeroBanco"], 3, "0", STR_PAD_LEFT);

                //if ($resultadoConfig[0]["numeroBanco"] == 1) // Banco do Brasil
                //{
                $arrayDadosConfig["NumeroConvenio"] = $resultadoConfig[0]["numeroConvenio"];
                $arrayDadosConfig["NumeroContrato"] = $resultadoConfig[0]["numeroConvenio"];
                $arrayDadosConfig["NossoNumero"] = (intval($resultadoConfig[0]["sequenciaNossoNumero"]) + 1);
                $arrayDadosConfig["NumeroVariacaoCarteiraCedente"] = $resultadoConfig[0]["variacaoCarteiraCedente"];

                // Ricardo Santos - 25/02/2021
                // Novos campos para adicionar nas configurações dos boletos bancario, nesse caso essa regra só se aplica caso for banco do Brasil
                $arrayDadosConfig["ClientId"] = $resultadoConfig[0]["ClientId"];
                $arrayDadosConfig["ClientSecret"] = $resultadoConfig[0]["ClientSecret"];
                $arrayDadosConfig["ChaveAplicacao"] = $resultadoConfig[0]["ChaveAplicacao"];
                $arrayDadosConfig["NomeCertificado"] = $resultadoConfig[0]["nomeCertificado"];
                $arrayDadosConfig["SenhaCertificado"] = $resultadoConfig[0]["senhaCertificado"];
            
        }

        return $arrayDadosConfig;
    }

    public function enviarEmailParaClienteComBoletosObertos($where, $tabelaTitulos = false)
    {
        set_time_limit(0);
        $template = null;
        $resultadoBusca = null;

        try {
            if ($tabelaTitulos) {
                $template = "templateEmail/financeiroBoletoCliente/boletoCliente";
                $resultadoBusca = $this->read(
                    null,
                    [
                        "c.codigo" => "",
                        "c.nome" => "",
                        "c.email" => "",
                        "titulos.boleto as url_boleto" => "",
                        "titulos.codigo as codigoTitulo" => ""
                    ],
                    "titulos",
                    "inner join cliente c on c.codigo = titulos.codigo_cliente",
                    $where
                );
            } else {
                $resultadoBusca = $this->read(
                    null,
                    [
                        "c.codigo" => "",
                        "c.nome" => "",
                        "c.email" => "",
                        "cf.url_boleto" => "",
                    ],
                    "controleFinanceiro cf",
                    "inner join cliente c on c.codigo = cf.codigo_cliente",
                    $where
                );
            }

            $dataHoraInicioProcesso = date("Y-m-d H:i:s");

            $filaModel = new filaEmailsGestorModel();
            $filaModel->Gravar([
                "status" => 1,
                "nome" => "Envio de e-mail de boleto mensalidade - " . date("d/m/Y H:i:s"),
                "inicio_envio" => $dataHoraInicioProcesso,
                "tamanho" => count($resultadoBusca),
            ]);

            $codigoFila = $filaModel->codigoMax("fila_controle");

            if (count($resultadoBusca) > 0) {
                $this->LimparlogErroFluxoEnvioBoletoCliente(2);
                $statusEnvio = 0;

                foreach ($resultadoBusca as $valor) {
                    $filaModel->GravarItemFila([
                        "codigo_fila" => $codigoFila,
                        "codigo_cliente" => $valor["codigo"],
                        "status" => $statusEnvio,
                    ]);

                    $statusEnvio = 1;
                    $resultadoEnvioEmail = $this->enviarEmailConfirmacaoBoleto($valor['email'], $valor['nome'], $valor['url_boleto'], $template);

                    if ($resultadoEnvioEmail == false) {
                        $statusEnvio = 2;
                        $emailInvalido = "Não foi possível enviar o email de boleto de mensalidade para o cliente {$valor['nome']}";
                        $this->logErroFluxoEnvioBoletoCliente($valor['codigo'], date('Y-m-d H:i:s'), $emailInvalido, 2);
                    } else {
                        if ($tabelaTitulos) {
                            $model = new Model();
                            $model->update("titulos", ["email_enviado" => 1], "codigo_cliente = {$valor['codigo']} AND codigo = {$valor['codigoTitulo']}");
                        }
                    }

                    $filaModel->AtualizarItemFila(["status" => $statusEnvio], " codigo_fila = {$codigoFila} AND codigo_cliente = {$valor['codigo']} ");
                }
            }

            $filaModel->_tabela = "fila_controle";
            $filaModel->Atualizar(["status" => 2, "fim_envio" => date("Y-m-d H:i:s"),], " codigo = {$codigoFila} ");

            return true;
        } catch (\Exception $e) {
            $filaModel->_tabela = "fila_controle";
            $filaModel->Atualizar(["status" => 3, "fim_envio" => date("Y-m-d H:i:s"),], " codigo = {$codigoFila} ");

            return false;
        }
    }

    public function enviarEmailConfirmacaoBoleto($email, $nome, $boleto, $template = null)
    {
        $renderiza = new renderHtmlHelper();
        $enviaEmailClienteRepresentante = new emailHelper();

        try {
            $tituloCliente = "Boleto de cobrança Rensoftware";
            $dados['nomeCliente'] = $nome;
            $dados['linkBoleto'] = $boleto;

            if ($template) {
                $dados['titulo'][0]["boleto"] = $boleto;
            } else {
                $template = "templateEmail/templateEmailEasyRenBoletoCliente/BemVindoClienteinlineBoleto";
            }

            $conteudoCliente = $renderiza->render($template, $dados);
            $enviarParaCliente = $enviaEmailClienteRepresentante->setDestinatarios($email)
                ->setRemetente('info@rensoftware.com.br')
                ->setAssunto($tituloCliente)
                ->setMensagem($conteudoCliente)
                ->enviarSmtp();

            return ($enviarParaCliente == true) ? true : false;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function gerarBoletoManual($codigoControleFinanceiro , $controleFinanceiroCliente )
    {
        

        $helperValidator = new conversaoHelper();
        $cfValidator = [
            'valor' => $controleFinanceiroCliente[0]['valor'],
            'nome' => $controleFinanceiroCliente[0]['nome'],
            'endereco' => $controleFinanceiroCliente[0]['endereco'],
            'cep' => $controleFinanceiroCliente[0]['cep'],
            'cnpjCpf' => $helperValidator->soNumero($controleFinanceiroCliente[0]['cnpjCpf']),
            'bairro' => $controleFinanceiroCliente[0]['bairro'],
            'nomeCidade' => $controleFinanceiroCliente[0]['nomeCidade'],
            'sigla' => $controleFinanceiroCliente[0]['sigla'],
            'numeroEndereco' => $controleFinanceiroCliente[0]['numeroEndereco'],
        ];

        $resultadoValidacao = null;

        foreach ($cfValidator as $key => $value) {
            if (empty($value) || is_null($value)) {
                $resultadoValidacao .= "O campo {$key} está vazio ";
            }
        }

        $validaCEP = $helperValidator->validarCep($controleFinanceiroCliente[0]['cep']);

        if ($validaCEP != true) {
            return 'O CEP do cliente é inválido.';
        }

        if (!is_null($resultadoValidacao) && !empty($resultadoValidacao)) {
            return "Cliente com pendências no cadastro. {$resultadoValidacao}";
        }

        $proximoVencimento = date('d/m/Y', strtotime($controleFinanceiroCliente[0]['vencimento']));
        $arrayInserirDadosBoletos = [
            "Valor" => number_format($controleFinanceiroCliente[0]['valor'], 2, ',', '.'),
            "NomeCliente" => $controleFinanceiroCliente[0]['nome'],
            "LogradouroCliente" => $controleFinanceiroCliente[0]['endereco'],
            "CepCliente" => ($controleFinanceiroCliente[0]['cep']) ? $controleFinanceiroCliente[0]['cep'] : '99999999',
            "NumeroCpfcnpjCliente" => $controleFinanceiroCliente[0]['cnpjCpf'],
            "BairroCliente" => $controleFinanceiroCliente[0]['bairro'],
            "MunicipioCliente" => $controleFinanceiroCliente[0]['nomeCidade'],
            "UfCliente" => $controleFinanceiroCliente[0]['sigla'],
            "NumeroLogradouroCliente" => ($controleFinanceiroCliente[0]['numeroEndereco'] != "") ? $controleFinanceiroCliente[0]['numeroEndereco'] : '0',
            "ComplementoLogradouroCliente" => "",
            "QuantidadeDiasVencimento" => 0,
            "MsgDemonstrativoPadrao" => "PAGAVEL SOMENTE NO DINHEIRO",
            "MsgInstrucaoPagamento" => "Pagável em qualquer agência bancaria.",
            "DataVencimento" => $proximoVencimento,
            "codigoCliente" => $controleFinanceiroCliente[0]['codigoCli'],
            "PrazoDiasProtesto" => "0",
            "AmbienteApi" => "1",
        ];

        if ($controleFinanceiroCliente[0]['percentualJuros'] > 0) {
            $arrayInserirDadosBoletos['PercentualJuros'] = number_format($controleFinanceiroCliente[0]['percentualJuros'], 2, ',', '');
        }

        if ($controleFinanceiroCliente[0]['percentualMulta'] > 0) {
            $arrayInserirDadosBoletos['PercentualMulta'] = number_format($controleFinanceiroCliente[0]['percentualMulta'], 2, ',', '');
        }


        $retornoBoleto = $this->consumirApiBoletoEasyRen($arrayInserirDadosBoletos, $controleFinanceiroCliente[0]['codigo_contaBancaria']);

        if (is_array($retornoBoleto) && count($retornoBoleto) > 0) {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $whereContasReceber = " codigo = {$codigoControleFinanceiro}";
            $dadosControleFinanceiro = [
                "url_boleto" => $retornoBoleto['urlBoleto'],
                "nossoNumero" => $retornoBoleto['nossoNumero'],
            ];
            $retornoDetalheBanco = $modelTranzactionOperacao->update("controleFinanceiro", $dadosControleFinanceiro, $whereContasReceber);

            if ($retornoDetalheBanco == true) {
                $modelTranzactionOperacao->Db->commit();
                return true;
            } else {
                $modelTranzactionOperacao->Db->rollBack();
                return false;
            }
        } else {
            return 'Falha na comunicação com API Boletos';
        }

        return false;
    }

    public function selecionarContasReceberGerarBoletoCliente($where)
    {
        return $this->read(
            $top,
            [
                // cliente
                "c.*" => "",
                "c.codigo codigoCli" => "",
                // controle financeiro
                "controleFinanceiro.nossoNumero" => "",
                "controleFinanceiro.valor" => "",
                "controleFinanceiro.url_boleto" => "",
                "date(controleFinanceiro.vencimento) vencimento" => "",
                "controleFinanceiro.codigo" => "",
                "controleFinanceiro.percentualJuros" => "",
                "controleFinanceiro.percentualMulta" => "",
                "controleFinanceiro.codigo_contaBancaria" => "",

                // cidade e estado
                "cid.nome nomeCidade" => "",
                "uf.sigla" => "",

            ],
            $tabela,
            "INNER JOIN cliente c ON c.codigo = controleFinanceiro.codigo_cliente
            inner join cidade cid on cid.codigo = c.cidade_codigo
            inner join uf on uf.codigo = cid.codigo_uf",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function getContasReceberCliente($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, [
            "DATE_FORMAT(emissao, '%d/%m/%Y') emissao" => "",
            "DATE_FORMAT(vencimento, '%d/%m/%Y') vencimento" => "",
            "DATE_FORMAT(dataPagamento, '%d/%m/%Y') dataPagamento" => "",
            "valorJuros" => "",
            "valorMulta" => "",
            "valor" => "",
        ], $tabela, $join, $where, "order by codigo desc", $orderby, 50);
    }

    public function getContasReceberTitulosCliente($where)
    {
        return $this->read($top, [
            "DATE_FORMAT(emissao, '%d/%m/%Y') emissao" => "",
            "DATE_FORMAT(data_vencimento, '%d/%m/%Y') vencimento" => "",
            "DATE_FORMAT(pagamento, '%d/%m/%Y') dataPagamento" => "",
            "valorJuros" => "",
            "valorMulta" => "",
            "valor" => "",
            "sistema" => "",
            "nossoNumero" => "",
            "valorPago" => "",

        ], "View_controleFinanceiro_titulos", $join, $where, $and, $orderby, 50);
    }

    public function getClienteParaRelatorio($colunas, $where)
    {
        return $this->read(
            $top,
            $colunas,
            "View_Utilizante",
            "inner join cliente on cliente.codigo = View_Utilizante.codigo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function listaClienteDivergenciaMensalidades()
    {
        return $this->read($top, [

            "c.codigo" => "",
            "date(c.data_cad) cadastro" => "",
            "date(now()) mesRecorrente" => "",
            "TIMESTAMPDIFF( MONTH, date(c.data_cad),  date(now()) ) dtqMesCad" => "",
            "(select count(*) from controleFinanceiro where codigo_cliente = c.codigo and tipo = 1 and origem = 5) as qtdMensalidade" => "",
        ], "cliente c", $join, $where, $and, $orderby, $limit);
    }

    public function comissaoRepresentanteConsolidado($where, $groupBy)
    {
        if ($groupBy == 'percentualComissao') {
            $colunas = [
                'unidade.codigo unidade_codigo' => '',
                'unidade.nome unidade_nome' => '',
                'cliente.codigo cliente_codigo' => '',
                'cliente.nome cliente_nome' => '',
                'vcft.codigo as codigoTitulo' => '',
                'vcft.nossoNumero' => '',
                'vcft.emissao' => '',
                'vcft.data_vencimento as data_vencimento' => '',
                'vcft.pagamento as pagamento' => '',
                'sum(vcft.valor) as valor' => '',
                'sum(vcft.valorPago) as valorPago' => '',
                'sum(vcft.valorJuros) as valorJuros' => '',
                'vcft.percentualComissao' => '',
                'sum(vcft.ValorComissao) as ValorComissao' => '',
                'vcft.dataBaixaComissao' => '',
            ];
        } else {
            $colunas = [
                'unidade.codigo unidade_codigo' => '',
                'unidade.nome unidade_nome' => '',
                'cliente.codigo cliente_codigo' => '',
                'cliente.nome cliente_nome' => '',
                'vcft.codigo as codigoTitulo' => '',
                'vcft.nossoNumero' => '',
                'vcft.emissao' => '',
                'vcft.data_vencimento as data_vencimento' => '',
                'vcft.pagamento as pagamento' => '',
                'vcft.valor' => '',
                'vcft.valorPago' => '',
                'vcft.valorJuros' => '',
                'vcft.percentualComissao' => '',
                'vcft.ValorComissao' => '',
                'vcft.dataBaixaComissao' => '',
            ];
        }

        $groupBySql = " GROUP BY vcft.{$groupBy}, unidade.codigo ";

        return $this->read(
            null,
            $colunas,
            'View_controleFinanceiro_titulos vcft',
            "
                inner join cliente on (cliente.codigo = vcft.codigo_cliente)
                inner join unidade on unidade.codigo = cliente.representante_codigo
            ",
            $where,
            $groupBySql,
            " unidade.codigo, vcft.codigo ASC ",
            null
        );
    }

    public function retornarReferenciaVaziaDeRecebimentoQuitado($where)
    {
        return $this->read(
            $top,
            [
                'vcf.codigo_cliente' => '',
                'c.nome as nomeCliente' => '',
                'vcf.numeroDocumento' => '',
                'vcf.emissao' => '',
                'vcf.vencimento' => '',
                'vcf.dataPagamento' => '',
                'vcf.valor' => '',
                'vcf.valorJuros' => '',
                'vcf.valorMulta' => '',
                'vcf.valorPago' => '',
                'vcf.totalDebito' => '',
                'vcf.nossoNumero' => '',
                'u.nome as nomeRevenda' => '',
                'u.codigo as codigoRevenda' => '',
            ],
            "VIEW_controleFinanceiro vcf",
            'inner join cliente c on c.codigo = vcf.codigo_cliente
         inner join unidade u on u.codigo = c.representante_codigo',
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function conciliacaoBacaria($where)
    {
        return $this->read(
            null,
            [
                "cb.nossoNumero" => "",
                "cb.recebido" => "",
                "DATE_FORMAT(cb.dataConciliacao, '%d/%m/%Y') dataConciliacao" => "",

                "concat_ws('', vcf.codigo, t.codigo) codigoBcf" => "",
                "concat_ws('', vcf.Pessoa, c.nome) Pessoa" => "",
                "concat_ws('', vcf.valor, t.valor) valor" => "",

                "DATE_FORMAT(concat_ws('', vcf.emissao, t.data_emissao), '%d/%m/%Y') emissao" => "",
                "DATE_FORMAT(concat_ws('', vcf.vencimento, t.data_vencimento), '%d/%m/%Y') vencimento" => "",
                "concat_ws('',vcf.dataPagamento, t.pagamento) dataPagamento" => "",
            ],
            "conciliacaoBoletosGestor cb",
            "
                left join VIEW_controleFinanceiro vcf on cb.controleFinaceiro_codigo = vcf.codigo
                left join titulos t on cb.tituloSce_codigo = t.codigo
                left join cliente c on t.codigo_cliente = c.codigo
            ",
            $where
        );
    }

    public function totalizadoresCociliacaoBancaria($where)
    {
        return $this->read(
            null,
            [
                "count(*) total" => "",
                "(select count(*) from conciliacaoBoletosGestor cb inner join VIEW_controleFinanceiro vcf on vcf.nossoNumero = cb.nossoNumero where {$where} and controleFinaceiro_codigo != 0) as conciliadoControleFinanceiro" => "",
                "(select count(*) from conciliacaoBoletosGestor cb inner join titulos t on cb.tituloSce_codigo = t.codigo where {$where} and tituloSce_codigo != 0) as conciliadoTitulos" => ""
            ],
            "conciliacaoBoletosGestor"
        );
    }

    public function listaTitulosPorRevenda($where, $unidadeCodigo)
    {
        return $this->read(
            null,
            [
                'u.codigo as rev_codigo' => '',
                'u.nome as rev_nome' => '',

                'vu.nome as cli_nome' => '',
                'vu.percentualComissao' => '',

                'cf.*' => '',
            ],
            ' controleFinanceiro as cf ',
            "
                inner join View_Utilizante as vu on vu.codigo = cf.CodigoPessoa
                inner join unidade as u on u.codigo = vu.CodigoRevenda
            ",
            $where,
            null,
            " u.codigo ASC ",
            null
        );
    }

    /**
     * Thiago Barros - 01/12/2020
     * Alteração de relacionamento de tabelas antes pela coluna usuarioId - usuario, agora funcionarioId - funcionario
     */
    private function GerarLogRemessa($mesReferencia, $anoReferencia, $quantidadeTitulos, $valorTitulos, $id = null)
    {
        $remessa = new remessaGestorModel();

        if (!is_null($id)) {
            $dataRemessa = [
                'codigo' => $id,
                'totalTitulos' => $valorTitulos,
                'quantidadeTitulos' => $quantidadeTitulos,
                'dataFimGeracao' => date('Y-m-d H:i:s'),
            ];

            return $remessa->Update($dataRemessa);
        }

        $dataRemessa = [
            'dataInicioGeracao' => date('Y-m-d H:i:s'),
            'funcionarioId' => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
            'mesReferencia' => $mesReferencia,
            'anoReferencia' => $anoReferencia,
            'quantidadeTitulos' => $quantidadeTitulos,
            'totalTitulos' => $valorTitulos,
        ];

        return $remessa->Create($dataRemessa);
    }

    public function ListaPaginacaoDeTitulosDaRemessa($where, $limit)
    {
        $colunas = [
            'cliente.codigo as clienteCodigo' => '',
            'cliente.nome as clienteNome' => '',
            'cliente.dia_vencimento_boleto as clienteDiaVencimento' => '',
            'TitulosRemessa.codigoRemessa' => '',
            'controleFinanceiro.*' => '',
        ];

        $join = " 
            inner join cliente on cliente.codigo = controleFinanceiro.codigo_cliente 
            inner join TitulosRemessa on TitulosRemessa.codigoControleFinanceiro = controleFinanceiro.codigo 
        ";

        $orderBy = " controleFinanceiro.vencimento ASC ";

        return $this->readPaginate(null, $colunas, null, $join, $where, null, $orderBy, $limit);
    }

    /**
     * Thiago Barros - Tratando parametros recebidos api easyren
     * 16/11/2020
     */
    public function ApresentaErroApiEasyRen()
    {
        if (!empty($this->msgRetornoApiEasyren)) {
            $gestorsession = new GestorSession();
            echo $gestorsession->toastErro('erro', $this->msgRetornoApiEasyren)->redirect($_SERVER['HTTP_REFERER'])->toastShow();
            exit;
        }
    }

    public function ConsultaVencimentoBoletoContaBancaria($where)
    {
        return $this->read(
            null,
            [
                "date(emissao) as emissao" => "",
            ],
            null,
            null,
            $where,
            "ORDER BY date(emissao) ASC",
            null,
            1
        );
    }

    public function TitulosConciliacao($codigoConciliacao, $mesConsulta, $anoConsulta)
    {
        $conversao = new conversaoHelper();
        $dataInicial = "{$anoConsulta}-{$mesConsulta}-01";
        $dataDiaHoje = (intval($mesConsulta) != date("m")) ? date("d") : $conversao->ultimoDiaMes(intval($mesConsulta) - 1);


        if (intval($mesConsulta) == 2 && date("L", strtotime($conversao->ConvDate($dataInicial)))) {
            $dataDiaHoje = 29;
        }

        $dataDiaHoje = "{$anoConsulta}-{$mesConsulta}-$dataDiaHoje";
        
        $retorno = [
            "status" => false,
            "mensagem" => "",
            "codigoConciliacao" => $codigoConciliacao,
        ];
        // $url = model::configuracao()["urlApi"]['apiCobranca'] . "ListarBoleto";
        // $configs["AmbienteApi"] = model::configuracao()["ambienteApiCobranca"];

        // $helpApiBoleto = new HelpAPIBoleto();
        // $listaRegistroApi = [];

        // foreach ($listaContasBancarias as $contaBancaria) {
        //     $banco = str_pad($contaBancaria["bancoNumero"], 3, "0", STR_PAD_LEFT);
        //     $configs["CodigoBanco"] = $banco;
        //     $configs["AgenciaSemDigito"] = str_replace("-", "", $contaBancaria["agencia"]);
        //     $configs["Conta"] = str_replace("-", "", $contaBancaria["conta"]);
        //     $configs["DataInicio"] = $dataInicial;
        //     $configs["DataFim"] = $dataDiaHoje;
        //     $configs["Situacao"] = "2";

        //     if ($banco == "001") // Banco do Brasil
        //     {
        //         $configs["ClientId"] = $contaBancaria["ClientId"];
        //         $configs["ClientSecret"] = $contaBancaria["ClientSecret"];
        //         $configs["ChaveAplicacao"] = $contaBancaria["ChaveAplicacao"];
        //     }

        //     $resultadoApi = $helpApiBoleto->apiBoletoEasyRen($url, $configs);
        //     $dadosRetornoApi = json_decode($resultadoApi, true);

            
        //     if (!empty($dadosRetornoApi) && !empty($dadosRetornoApi["dados"]) && !empty($dadosRetornoApi["dados"]["boletos"])) {
        //         array_push($listaRegistroApi, $dadosRetornoApi["dados"]["boletos"]);
        //     } else {
        //         $retorno["mensagem"] = $dadosRetornoApi["msgRetorno"];

        //         if (empty($dadosRetornoApi["msgRetorno"])) {
        //             if (count($dadosRetornoApi["dados"]["boletos"]) < 1) {
        //                 $retorno["mensagem"] = "Nenhum registro encontrado na consulta";
        //             }
        //         }
        //     }
        // }


        //consulta boletos pagos tabela controleFinanceiro
        $where = "statusPagamentoGestor = 1 AND date(dataPagamento) IS NULL AND valorRecebidoGestor > 0 AND vencimento BETWEEN '{$dataInicial}' AND '{$dataDiaHoje}'";
        $resultcontroleFinanceiro = $this->getContasReceber(null, 
        ["codigo" => "" , 
        "nossoNumero" => "",
        "valorRecebidoGestor as valorPago" => "" 
        ], null, null, $where, null, null, null);

        // Validação do resultado de controleFinanceiro
        if (!is_array($resultcontroleFinanceiro)) {
            $resultcontroleFinanceiro = []; // Se não for um array, inicializar como array vazio
        }


        //consulta boletos pagos tabela titulos
        $whereTitulos = " AND  (date(pagamento) <= 0 OR pagamento IS NULL) AND valorRecebidoGestor > 0 AND data_vencimento BETWEEN '{$dataInicial}' AND '{$dataDiaHoje}'";
        $resultTitulos = $this->getTituloBoletos($whereTitulos);

        // Validação do resultado de titulos
        if (!is_array($resultTitulos)) {
            $resultTitulos = []; // Se não for um array, inicializar como array vazio
        }

        //fazendo a uniao do resultado dos dois array
        $resultTitulos = array_merge($resultcontroleFinanceiro, $resultTitulos);

        $arrayBoletos = [];
        $listaRegistroApi = [];
        foreach ( $resultTitulos as $result) {
            $dadosBoleto = [
                'nossoNumero' => $result['nossoNumero'],
                'valorPago' => $result['valorPago']
                

                ];
            array_push($arrayBoletos, $dadosBoleto);
            $resultadoFinalConsulta = [
                "msgRetorno" => null,
                "dados" => [
                    "boletos" => $arrayBoletos
                ]
            ];

            

            if (!empty($resultadoFinalConsulta) && !empty($resultadoFinalConsulta["dados"]) && !empty($resultadoFinalConsulta["dados"]["boletos"])) {
                       // array_push($listaRegistroApi, $resultadoFinalConsulta["dados"]["boletos"]);
                        $listaRegistroApi = $resultadoFinalConsulta["dados"];
            } else {
            $retorno["mensagem"] = $resultadoFinalConsulta["msgRetorno"];
        
                if (empty($resultadoFinalConsulta["msgRetorno"])) {
                    if (count($resultadoFinalConsulta["dados"]["boletos"]) < 1) {
                        $retorno["mensagem"] = "Nenhum registro encontrado na consulta";
                    }
                }
            }
        }


        $dadosBoletoConciliacao = [];
        $dataConciliacao = date('Y-m-d H:i:s');
        $totalTitulosVinculados = 0;

        

        // $gestorsession = new GestorSession();
        // echo $gestorsession->toastSucesso("Sucesso", "Consultando boletos, ao finalizar o processo você será redirecionado", 8000)->toastShow(); 
            
        foreach ($listaRegistroApi as $listaBoletos) {

            //echo $gestorsession->toastSucesso("Sucesso", "Realizando conciliação bancária", 8000)->toastShow();
            foreach ($listaBoletos as $boleto) {

                $numero = $boleto['nossoNumero'];
                $where = " nossoNumero = '" . intval("{$numero}") . "' AND (date(dataPagamento) <= 0 OR dataPagamento IS NULL)";
                $controleFinanceiro = $this->getContasReceber(null, ["codigo" => ""], null, null, $where, null, null, null);

                if (!empty($controleFinanceiro)) {
                    array_push($dadosBoletoConciliacao, [
                        "nossoNumero" => $boleto['nossoNumero'],
                        "recebido" => $boleto['valorPago'],
                        "dataConciliacao" => $dataConciliacao,
                        "codigoLoteCociliacao" => $codigoConciliacao,
                        "controleFinaceiro_codigo" => $controleFinanceiro[0]['codigo'],
                        "status" => 2
                    ]);
                    $totalTitulosVinculados++;
                    //$this->mqttNotifica("Conciliação {$totalTitulosVinculados} titulos vinculados", "notifica");
                } else {
                    $titulo = $this->getTituloVinculadoBoleto($boleto['nossoNumero'], "  AND (date(pagamento) <= 0 OR pagamento IS NULL)");

                    if (!empty($titulo)) {
                        array_push($dadosBoletoConciliacao, [
                            "nossoNumero" => $boleto['nossoNumero'],
                            "recebido" => $boleto['valorPago'],
                            "dataConciliacao" => $dataConciliacao,
                            "codigoLoteCociliacao" => $codigoConciliacao,
                            "tituloSce_codigo" => $titulo[0]['codigo'],
                            "status" => 2
                        ]);
                        $totalTitulosVinculados++;
                        //$this->mqttNotifica("Conciliação {$totalTitulosVinculados} titulos vinculados", "notifica");
                    }
                }
            }
        }


        return $dadosBoletoConciliacao;
    }

    public function getTituloVinculadoBoleto($nossoNumero, $whereAdd = "")
    {
        $tabela = 'titulos';
        $where = " nosso_numero = '{$nossoNumero}' " . $whereAdd;

        $dados = $this->read(null, ["codigo" => ""], $tabela, null, $where, null, null, null);

        return $dados;
    }

    public function getTituloBoletos($whereAdd = "")
    {
        $tabela = 'titulos';
        $where = "statusPagamentoGestor = 1" . $whereAdd;

        $dados = $this->read(null, ["codigo" => "" ,
        "nosso_numero as nossoNumero" => "",
        "valorRecebidoGestor as valorPago" => ""
    ], $tabela, null, $where, null, null, null);

        return $dados;
    }

    public function getTituloVinculadoBoletoPorCodigo($codigo)
    {
        $tabela = 'titulos';
        $where = "tituloSce_codigo = {$codigo}";
        $dados = $this->read(null, null, $tabela, null, $where, null, null, null);

        return $dados;
    }

    private function gravarJsonEnvio($dados)
    {
        try {
            $model = new jsonEnviadoApiBoletoModel();
            $model->salvar($dados);
        } catch (Exception $e) {
        }
    }

    private function mqttNotifica($mensagem, $tipo = "success", $duracao = 4000, $url = null)
    {
        $topico = base64_encode($_SESSION["userData"]["codigo"] . "/contasReceber");

        $mqtt = new mqttHelperPortal();
        $mqtt->Topico($topico)
            ->Mensagem($mensagem)
            ->Redireciona($url)
            ->Duracao($duracao)
            ->Tipo($tipo)
            ->Enviar();
    }
}
