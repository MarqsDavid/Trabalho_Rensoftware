<?php

class contasPagarGestorModel extends Model
{
    public $_tabela = "controleFinanceiro";

    public function consultaContasPagar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaContasPagarViewBaixa($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, [
            "codigo" => "",
            "Pessoa" => "",
            "CodigoPessoa" => "",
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

        ], "View_baixaControleFinanceiro", $join, $where, "group by codigo", $limit, $orderby);
    }

    // Este método tem a função de mostrar os totalizadores de Contas a Pagar
    public function somarTotalizadoresContasPagar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby, $dataInicial, $dataFinal)
    {
        $tipoPessoa = '';
        if ($where != null)
        {
            $tipoPessoa = $where;
        }
        // Data referente aos pagamento de hoje
        $dataHoje = date('Y-m-d');
        return $this->read($top, [
            "COALESCE(SUM(totalDebito), 0) AS valorAberto" => "",
            "(select coalesce(sum(totalDebito),0) as vencimentoHoje from VIEW_controleFinanceiro where tipo = 0 {$tipoPessoa} and dataPagamento is null and date(vencimento) = '{$dataHoje}') as VencimentoHoje" => "",
            "(select coalesce(sum(TotalDebito),0) as atrasoHoje from VIEW_controleFinanceiro where tipo = 0 {$tipoPessoa} and dataPagamento is null and date(vencimento) < '{$dataHoje}') as atrasoHoje" => "",
            "(select coalesce(sum(valorPago),0) as pago from View_baixaControleFinanceiro where tipo = 0 {$tipoPessoa} and date(dataPagamento) between '{$dataInicial}' and '{$dataFinal}') as pago" => "",
            "(select coalesce(sum(ValorPago),0) as pagoHoje from View_baixaControleFinanceiro where tipo = 0 {$tipoPessoa} and date(dataPagamento) = '{$dataHoje}') as pagoHoje" => "",
        ], $tabela, $join,
            "tipo = 0 {$tipoPessoa} AND dataPagamento IS NULL
        AND DATE(vencimento) BETWEEN '{$dataInicial}' and '{$dataFinal}'"
            , $and, $limit, $orderby);
    }

    public function getEdit($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top,
            [
                "controleFinanceiro.codigo" => "",
                "controleFinanceiro.tipo" => "",
                "controleFinanceiro.codigo_funcionario" => "",
                "controleFinanceiro.codigo_cliente" => "",
                "controleFinanceiro.codigo_fornecedor" => "",
                "controleFinanceiro.codigo_revenda" => "",
                "controleFinanceiro.codigo_despesaReceita" => "",
                "controleFinanceiro.codigo_formaPagamento" => "",
                "controleFinanceiro.codigo_contaBancaria" => "",
                "controleFinanceiro.tipoPessoa" => "",
                "controleFinanceiro.numeroDocumento" => "",
                "date(controleFinanceiro.emissao) emissao" => "",
                "date(controleFinanceiro.vencimento) vencimento" => "",
                "controleFinanceiro.valor" => "",
                "controleFinanceiro.valorRestante" => "",
                "controleFinanceiro.percentualJuros" => "",
                "controleFinanceiro.percentualMulta" => "",
                "controleFinanceiro.historico" => "",
                "controleFinanceiro.codigo_faturamento" => "",
                "controleFinanceiro.origem" => "",

                "controleFinanceiro.codigo_utilizanteFuncionario" => "",
                "controleFinanceiro.codigo_utilizanteLoja" => "",
                "controleFinanceiro.codigo_utilizanteRevenda" => "",
                "controleFinanceiro.codigo_utilizanteFornecedor" => "",
                "controleFinanceiro.TipoUtilizante" => "",

                "f.codigo as codigoFuncionario" => "",
                "f.nome as nomeFuncionario" => "",

                "u.codigo as codigoUnidade" => "",
                "u.nome as nomeUnidade" => "",

                "fo.codigo as codigoFornecedor" => "",
                "fo.nome as nomeFornecedor" => "",
                /////////////////////////////////////////////////////
                "fUt.codigo as codigoFuncionarioUtiliznate" => "",
                "fUt.nome as nomeFuncionarioUtilizante" => "",

                "uUt.codigo as codigoUnidadeUtiliznate" => "",
                "uUt.nome as nomeUnidadeUtilizante" => "",

                "foUt.codigo as codigoFornecedorUtiliznate" => "",
                "foUt.nome as nomeFornecedorUtilizante" => "",

                "puUt.codigo as codigoMatrizUtiliznate" => "",
                "puUt.nome as nomeMatrizUtilizante" => "",
            ]
            , $tabela,
            "
        LEFT JOIN funcionario f ON controleFinanceiro.codigo_funcionario = f.codigo
        LEFT JOIN unidade     u ON controleFinanceiro.codigo_revenda     = u.codigo
        LEFT JOIN fornecedor fo ON controleFinanceiro.codigo_fornecedor  = fo.codigo
        
        LEFT JOIN funcionario fUt ON controleFinanceiro.codigo_utilizanteFuncionario = fUt.codigo
        LEFT JOIN unidade     uUt ON controleFinanceiro.codigo_utilizanteRevenda     = uUt.codigo
        LEFT JOIN fornecedor  foUt ON controleFinanceiro.codigo_utilizanteFornecedor = foUt.codigo
        LEFT JOIN unidade     puUt on controleFinanceiro.codigo_utilizanteLoja       = puUt.codigo 
        "
            , $where, $and, $limit, $orderby);
    }

    // Este método será responsável por buscar valores na View_Utilizante
    public function getPessoaView($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }


    // Este método será responsável pelo controle de Baixa no Conta a Pagar
    public function baixaContasPagar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    // Este método será responsável por buscar valores na View_Utilizante do tipo fornecedor, funcionarios, revendas e matriz para os relatórios
    // Este metodo está sendo utilizando no relatorio de filtro por pessoas Controller: contas Pagar: no metodo filtrarPorPessoa
    public function getClienteView($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, "View_Utilizante", $join, $where, $and, $limit, $orderby);
    }

    // Este método será responsável por mostrar os relatórios da view controle financeiro no Conta a Pagar 
    // Este método será responsável Também por mostrar os relatórios por periodos Conta a Pagar 
    // Este método será responsável Também por mostrar as formas de pagamentos nos relatórios de Conta a Pagar 
    public function getClienteViewControleFinanceiro($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read($top,
            [
                "vc.codigo" => "",
                "vc.Pessoa" => "",
                "vc.CodigoPessoa" => "",
                "vc.numeroDocumento" => "",
                "vc.emissao" => "",
                "vc.vencimento" => "",
                "vc.dataPagamento" => "",
                "vc.valor" => "",
                "vc.totalDebito" => "",
                "vc.valorPago" => "",
                "vc.valorJuros" => "",
                "vc.valorMulta" => "",
                "vc.valorRestante" => "",
            ]
            , "VIEW_controleFinanceiro vc", $join, $where, $and, $orderby, $limit);
    }

    // Este função tem a responsabilidade de mostrar os relatórios de pagamentos diarios
    public function getFiltrarPorPagamentoDiario($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read($top,
            [
                "vu.codigo codigoPessoa" => "",
                "vu.nome nomePessoa" => "",
                "bf.numeroDocumento" => "",
                "date(bf.emissao) emissao" => "",
                "date(bf.vencimento) vencimento" => "",
                "date(bf.dataPagamento) dataPagamento" => "",
                "fp.descricao formaPagamento" => "",
                "bf.valorPago valorPago" => "",
                "bf.lancamento lancamento" => "",
            ]
            , "View_baixaControleFinanceiro bf",
            "INNER JOIN formaPagamento fp ON fp.codigo = bf.codigo_formaPagamento
         INNER JOIN View_Utilizante vu on vu.codigo = bf.CodigoPessoa and vu.tipo = bf.tipoPessoa
        ", $where, $and, $orderby, $limit);
    }

    public function getContasPagar($where)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

    public function vencimentoMinimoContasPagar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, [
            " date(MIN(vencimento)) as vencimento" => ""
        ], $tabela, $join, $where, $and, $limit, $orderby);
    }
}