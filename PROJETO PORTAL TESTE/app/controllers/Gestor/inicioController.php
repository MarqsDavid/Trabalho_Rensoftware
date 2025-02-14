<?php

class inicio extends Controller
{
    public function index_Action()
    {
        $this->view('Gestor/principal/index');
    }

    public function totalizadorDashBoard()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $dataInicial = ($filtro['dataInicial']) ? conversaoHelper::convDataAmericano($filtro['dataInicial']) : date('Y-m-d');
        $dataFinal = ($filtro['dataFinal']) ? conversaoHelper::convDataAmericano($filtro['dataFinal']) : date('Y-m-d');
        $dataAtual = date('Y-m-d');

        $ReceberHoje = $this->totalizadorVencimentoHoje($dataAtual)['VencimentoHoje'];
        $PagarHoje = $this->totalizadorPagamentoHoje($dataAtual)['PagamentoHoje'];
        $ReceberEmAtraso = $this->receberEmEmAtrazo($dataAtual)['recebimentoAtrazo'];
        $PagarEnAtraso = $this->pagarEmEmAtrazo($dataAtual)['pagamentoAtrazo'];
        $VencimentoRestante = $this->totalizadorVencimentoRestanteMes($dataAtual)['VencimentoRestante'];
        $pagamentoRestante = $this->totalizadorPagamentoRestanteMes($dataAtual)['PagamentoRestante'];

        $total = [
            "ReceberHoje" => ($this->VerificaActionGestor(36) == true ? number_format($ReceberHoje, 2, ',', '.') : '0,00'),
            "PagarHoje" => ($this->VerificaActionGestor(37) == true ? number_format($PagarHoje, 2, ',', '.') : '0,00'),
            "ReceberEmAtraso" => ($this->VerificaActionGestor(36) == true ? number_format($ReceberEmAtraso, 2, ',', '.') : '0,00'),
            "PagarEnAtraso" => ($this->VerificaActionGestor(37) == true ? number_format($PagarEnAtraso, 2, ',', '.') : '0,00'),
            "VencimentoRestante" => ($this->VerificaActionGestor(36) == true ? number_format($VencimentoRestante, 2, ',', '.') : '0,00'),
            "pagamentoRestante" => ($this->VerificaActionGestor(37) == true ? number_format($pagamentoRestante, 2, ',', '.') : '0,00'),
        ];
        echo json_encode($total);
    }

    public function totalizadorVencimentoHoje($dataAtual)
    {
        $_ = null;
        $model = new Model();
        return $model->read($_, ['COALESCE(SUM(totalDebito), 0) AS VencimentoHoje' => ''], 'VIEW_controleFinanceiro', $_,
            "tipo = 1 AND dataPagamento IS NULL AND DATE(vencimento) = '{$dataAtual}'")[0];
    }

    public function totalizadorVencimentoRestanteMes($dataAtual)
    {
        $_ = null;
        $model = new Model();
        $res = $model->read($_, ['COALESCE(SUM(totalDebito), 0) AS VencimentoRestante' => ''], 'VIEW_controleFinanceiro', $_,
            "tipo = 1 AND DAY(vencimento) > DAY('{$dataAtual}') AND MONTH(vencimento) = MONTH('{$dataAtual}') AND YEAR(vencimento) = YEAR('{$dataAtual}')")[0];
        return $res;
    }

    public function totalizadorPagamentoRestanteMes($dataAtual)
    {
        $_ = null;
        $model = new Model();
        $res = $model->read($_, ['COALESCE(SUM(totalDebito), 0) AS PagamentoRestante' => ''], 'VIEW_controleFinanceiro', $_,
            "tipo = 0 AND DAY(vencimento) > DAY('{$dataAtual}') AND MONTH(vencimento) = MONTH('{$dataAtual}') AND YEAR(vencimento) = YEAR('{$dataAtual}')")[0];
        return $res;
    }

    public function totalizadorPagamentoHoje($dataAtual)
    {
        $_ = null;
        $model = new Model();
        return $model->read($_, ['COALESCE(SUM(totalDebito), 0) AS PagamentoHoje' => ''], 'VIEW_controleFinanceiro', $_,
            "tipo = 0 AND dataPagamento IS NULL AND DATE(vencimento) = '{$dataAtual}'")[0];
    }

    public function receberEmEmAtrazo($dataAtual)
    {
        $_ = null;
        $model = new Model();
        return $model->read($_, ['COALESCE(SUM(TotalDebito), 0) AS recebimentoAtrazo' => ''], 'VIEW_controleFinanceiro', $_,
            "tipo = 1 AND dataPagamento IS NULL AND DATE(vencimento) < '{$dataAtual}'")[0];
    }

    public function pagarEmEmAtrazo($dataAtual)
    {
        $_ = null;
        $model = new Model();
        return $model->read($_, ['COALESCE(SUM(TotalDebito), 0) AS pagamentoAtrazo' => ''], 'VIEW_controleFinanceiro', $_,
            "tipo = 0 AND dataPagamento IS NULL AND DATE(vencimento) < '{$dataAtual}'")[0];
    }

    public function liberacoes()
    {
        $_ = null;
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $resultado = [
            "qtdLiberado" => 0,
            "qtdNaoLiberado" => 0
        ];

        if ($this->VerificaActionGestor(38))
        {
            $model = new Model();

            $whereLiberados = "LIBERADO = 1 AND year(DATA) = {$filtro['atualizarAnoSearch']} AND month(DATA) = '{$filtro['atualizarMesSearch']}'";
            $resLogLiberacoes = $model->read($_, ['CODIGO' => ''], "LOG_LIBERACOES", $_, $whereLiberados, "group by CNPJ");

            $whereEnterprise = "clienteEasyRen = 0 AND ativo = true";
            $resClienteLiberados = $model->read($_, ['count(*) qtdLiberado' => ''], "cliente", $_, $whereEnterprise)[0];

            $resultado["qtdLiberado"] = count($resLogLiberacoes);
            $resultado["qtdNaoLiberado"] = $resClienteLiberados['qtdLiberado'] - count($resLogLiberacoes);
        }

        echo json_encode($resultado);
    }

    public function graficoClientes()
    {

        $_ = null;
        $model = new Model();

        $whereEnterprise = "ativo = true and clienteEasyRen = 0";
        $resClienteEnterprise = $model->read($_, ['count(*) qtdEnterprise' => ''], "cliente", $_, $whereEnterprise)[0];

        $whereEasyRen = "ativo = true and clienteEasyRen = 1";
        $resClienteEasyRen = $model->read($_, ['count(*) qtdEasyRen' => ''], "cliente", $_, $whereEasyRen)[0];

        echo json_encode([
            "qtdEnterprise" => ($this->VerificaActionGestor(41) == true ? $resClienteEnterprise['qtdEnterprise'] : 0),
            "qtdEasyRen" => ($this->VerificaActionGestor(41) == true ? $resClienteEasyRen['qtdEasyRen'] : 0),
        ]);
    }

    public function graficoPedidosVendas()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $response = [
            "faturados" => 0,
            "naoFaturados" => 0
        ];

        if ($this->VerificaActionGestor(39))
        {
            $response["faturados"] = $this->graficoPedidosVendasModel($filtro, 'sim');
        }

        if ($this->VerificaActionGestor(39))
        {
            $response["naoFaturados"] = $this->graficoPedidosVendasModel($filtro, 'nao');
        }

        echo json_encode($response);
    }

    private function graficoPedidosVendasModel($filtro, $faturado = 'sim')
    {
        $_ = null;
        $model = new Model();
        $total = 0;

        if ($faturado == 'sim')
        {
            $faturado = " AND year(pedido.geracaoCadastroCliente) = {$filtro['atualizarAnoSearch']} AND month(pedido.geracaoCadastroCliente) = {$filtro['atualizarMesSearch']}";
        }

        if ($faturado == 'nao')
        {
            $faturado = " AND year(eventoProspect.data_cad) = {$filtro['atualizarAnoSearch']} AND month(eventoProspect.data_cad) = {$filtro['atualizarMesSearch']}";
            $faturado .= " AND pedido.geracaoCadastroCliente is null";
        }

        $response = $model->read(
            $_,
            ['pedido.total_mensalidade' => ''],
            "pedido",
            "INNER JOIN   prospect ON prospect.codigo = pedido.codigo_prospect
            INNER JOIN    statusProspect ON statusProspect.codigo = pedido.codigo_status
            INNER JOIN    planoPagamento ON planoPagamento.codigo = pedido.codigo_plano_pagamento
            INNER JOIN    unidade ON unidade.codigo = prospect.codigo_unidade
            INNER JOIN    funcionario ON funcionario.codigo = prospect.codigo_vendedor
            INNER JOIN    usuario ON usuario.codigo_funcionario = funcionario.codigo
            INNER JOIN    cidade ON cidade.codigo = prospect.cidade_codigo
            INNER JOIN    uf ON uf.codigo = cidade.codigo_uf
            INNER JOIN    eventoProspect ON eventoProspect.codigo_pedido = pedido.codigo
            LEFT OUTER JOIN pedidoValidado ON pedidoValidado.codigoPedido = pedido.codigo",
            "pedido.codigo > 0
            AND pedidoValidado.tipoValidacao != 1 and pedidoValidado.tipoValidacao != 4
            {$faturado}
            AND pedido.pedidoEasyRen = 'n' and eventoProspect.codigo_status = 8 ",
            "group by pedido.codigo"
        );

        return count($response);
    }

    public function outrosCadastros()
    {
        $this->view("Gestor/configGestor/outrosCadastros");
    }
}
