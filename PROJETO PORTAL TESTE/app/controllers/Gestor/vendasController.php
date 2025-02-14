<?php

// ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class vendas extends Controller
{
    public function index_Action()
    {
        $this->relatorioHome();
    }

    public function relatorioHome()
    {
        $this->ValidaPermissaoDeAcesso(13);

        $conv = new conversaoHelper();
        $dados['dataPeriodoInicial'] = $conv->ConvDate($conv->dataInicioFimMes(date('m'))[0]);
        $dados['dataPeriodoFinal'] = $conv->ConvDate($conv->dataInicioFimMes(date('m'))[1]);
        $dados['anosPeriodos'] = $this->listaAnoFiltro(2);

        $this->view('Gestor/vendas/relatorios/relatorios', $dados);
    }

    public function relatorioAcoesConsultores()
    {
        $this->ValidaPermissaoDeAcesso(13);

        $conv = new conversaoHelper();
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $filtro['dataInicial'] = (isset($filtro['dataInicial']) && !empty($filtro['dataInicial']) ? $conv->convDataAmericano($filtro['dataInicial']) : date('Y-m-01'));
        $filtro['dataFinal'] = (isset($filtro['dataFinal']) && !empty($filtro['dataFinal']) ? $conv->convDataAmericano($filtro['dataFinal']) : date('Y-m-t'));
        $periodo = " '{$filtro['dataInicial']}' AND '{$filtro['dataFinal']}' ";
        $dados['filtro'] = $filtro;
        $revenda = null;
        $prospectModel = new prospectModel();

        $tipoPedido = '0, 2';
        if (isset($filtro['tipoPedidoMudancaCnpj']))
        {
            $tipoPedido .= ', 8';
        }

        if (!empty($filtro['revenda']))
        {
            $revenda = $filtro['revenda'];
        }

        if ($filtro['consultores'] == 1)
        {
            $dados['listaProspeccaoStatusTotais'] = $prospectModel->consultoresDesempenhoTotalizadosPorStatus($periodo, $revenda, $filtro['filtrosRelatorios'], $tipoPedido);
            $dados['listaProspeccaoStatus'] = $prospectModel->consultoresDesempenhoPorStatus($periodo, $revenda, $filtro['filtrosRelatorios'], $tipoPedido);
            $this->view('Gestor/vendas/relatorios/acoes_consultores', $dados);
        }
        else
        {
            $dados['listaProspeccaoStatusTotais'] = $prospectModel->unidadesDesempenhoTotalizadosPorStatus($periodo, $revenda, $filtro['filtrosRelatorios'], $tipoPedido);
            $dados['listaProspeccaoStatus'] = $prospectModel->unidadesDesempenhoPorStatus($periodo, $revenda, $filtro['filtrosRelatorios'], $tipoPedido);
            $this->view('Gestor/vendas/relatorios/acoes_revendas', $dados);
        }
    }

    public function selecionaRevendaRelatorio()
    {
        $tipo = $this->GetParam('tipo');
        $nome = $this->GetParam('nome');
        $financeiroModel = new contasReceberGestorModel();
        $where = "";

        if ($tipo == 'CONSULTORES')
        {
            if (!empty($nome))
            {
                $where .= " AND funcionario.nome like '%{$nome}%' ";
            }

            if (empty($this->GetParam('todosOsCargos')))
            {
                $where .= " AND funcionario.vendedor = 1 ";
            }


            $resultado = $financeiroModel->read(
                null,
                [
                    'funcionario.codigo' => '',
                    'funcionario.nome' => '',
                ],
                'funcionario',
                null,
                " funcionario.codigo_unidade = 1 AND funcionario.codigo > 1 AND funcionario.status = 1 {$where} ",
                " GROUP BY funcionario.codigo ",
                null,
                null
            );

            echo json_encode($resultado);
            return;
        }

        if (!empty($nome))
        {
            $where = " AND unidade.nome like '%{$nome}%' ";
        }

        $resultado = $financeiroModel->read(
            null,
            [
                'unidade.codigo' => '',
                'unidade.nome' => '',
            ],
            'unidade',
            null,
            " unidade.codigo > 1 AND unidade.status = 1 {$where} ",
            null,
            null,
            null
        );

        echo json_encode($resultado);
    }

    public function SelecionaRevendaRelatorioResumoVenda()
    {
        $financeiroModel = new contasReceberGestorModel();
        $resultado = $financeiroModel->read(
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

    public function relatorioResumoDeVendasPeriodo()
    {
        $this->ValidaPermissaoDeAcesso(13);

        $filtroBusca = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $ini_mes = isset($filtroBusca['_de']) ? $this->converteData->ConvDate($filtroBusca['_de']) : date("Y-m-1");
        $fim_mes = isset($filtroBusca['_ate']) ? $this->converteData->ConvDate($filtroBusca['_ate']) : date("Y-m-d");

        $resumoHoje = new unidadeModel();
        $statusPedido = "0, 2";

        if (isset($filtroBusca['tipoPedidoMudancaCnpj']))
        {
            $statusPedido = "0, 2, 8";
        }

        $where = "
            pedi.codigo_tipo_pedido IN({$statusPedido}) AND pro.codigo_vendedor > 1 AND 
            DATE(pedidoValidado.dataValidacao) BETWEEN '{$ini_mes}' AND '{$fim_mes}' AND pedi.codigo_status > 7 
        ";
        $whereRevenda = " AND uni.status = 1 ";

        if (!empty($filtroBusca['consultoresRevendaRV']))
        {
            $whereRevenda .= "  AND uni.codigo > 0 ";

            if ($filtroBusca['consultoresRV'] == 1)
            {
                $where .= " AND pro.codigo_vendedor = {$filtroBusca['consultoresRevendaRV']} ";
            }
            else
            {
                $where .= " AND uni.codigo = {$filtroBusca['consultoresRevendaRV']} ";
            }
        }
        else
        {
            if ($filtroBusca['consultoresRV'] == 1)
            {
                $whereRevenda .= "  AND uni.codigo = 1 ";
            }
        }

        $where .= $whereRevenda;
        $dados['resumoHojeList'] = $resumoHoje->resumoVendasHoje(null, null, null, null, $where, null, null, null);

        if (empty($filtroBusca['revenda']))
        {
            $whereSemClientes = " 
                pedi.status_faturamento_revenda = 1 AND DATE(pedi.data_alt) BETWEEN '{$ini_mes}' AND '{$fim_mes}' AND 
                pedi.codigo_tipo_pedido IN({$statusPedido}) AND unidade.codigo > 0 AND unidade.status = 1 
            ";
            $dados['resumoHojeListSemClientes'] = $resumoHoje->resumoVendasHojeSemCliente(null, null, null, null, $whereSemClientes, null, null, null);
        }

        $dados['ativo'] = 'index';
        $dados['filtro'] = $filtroBusca;

        return $this->view('Gestor/vendas/relatorios/resumoVendasPeriodo', $dados);
    }

    public function analiseAnualFaturamento()
    {
        $this->ValidaPermissaoDeAcesso(13);

        $filtroBusca = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "!= 0";
        $date_filtro = date('Y');

        if ($filtroBusca['periodo_faturamento'] != '')
        {
            $date_filtro = $filtroBusca['periodo_faturamento'];
        }

        if ($filtroBusca['unidade_faturamento'] != '')
        {
            $where = " = " . intval($filtroBusca['unidade_faturamento']);
        }

        $participacao = new unidadeModel();
        $analiseAnoFaturamento = $participacao->analiseAnoFaturamento(null, null, null, null, $where, null, null, null, $date_filtro);

        // $unidadesRevendas = new unidadeModel();
        // $listaUnidades = $unidadesRevendas->read(null, null, null, null, 'unidade.status = 1', null, null, null);

        $totais = [];
        $unidade = [];
        $meses = [];
        $lateral_tabela = [1 => "Contratos <br/> Recorrentes", 'Clientes', 'Ticket Médio', "Comissões <br/> Faturada"];
        $i = 1;

        foreach ($analiseAnoFaturamento as $faturamento)
        {
            $totais_meses = $faturamento['dataclient'];

            if (!isset($unidade[$lateral_tabela[1]][$totais_meses]))
            {
                $unidade[$lateral_tabela[1]][$totais_meses] = 0;
            }

            if (!isset($unidade[$lateral_tabela[2]][$totais_meses]))
            {
                $unidade[$lateral_tabela[2]][$totais_meses] = 0;
            }

            if (!isset($unidade[$lateral_tabela[3]][$totais_meses]))
            {
                $unidade[$lateral_tabela[3]][$totais_meses] = 0;
            }

            if (!isset($unidade[$lateral_tabela[4]][$totais_meses]))
            {
                $unidade[$lateral_tabela[4]][$totais_meses] = 0;
            }

            $unidade[$lateral_tabela[1]][$totais_meses] += $faturamento['mensalidade'];
            $unidade[$lateral_tabela[2]][$totais_meses] += $faturamento['totalCliente'];
            $unidade[$lateral_tabela[3]][$totais_meses] = ($unidade[$lateral_tabela[1]][$totais_meses] / $unidade[$lateral_tabela[2]][$totais_meses]);
            $unidade[$lateral_tabela[4]][$totais_meses] += $faturamento['mensalidade_cliente_comicao'];
            $totais[$lateral_tabela[1]] += $faturamento['mensalidade'];
            $totais[$lateral_tabela[2]] += $faturamento['totalCliente'];
            $totais[$lateral_tabela[3]] = ($totais[$lateral_tabela[1]] / $totais[$lateral_tabela[2]]);
            $totais[$lateral_tabela[4]] += $faturamento['mensalidade_cliente_comicao'];
            $meses[] = $faturamento['dataclient'];
            $i++;
        }

        $meses = array_unique($meses);
        sort($meses);

        $nomesmeses = [1 => 'JANEIRO', 'FEVEREIRO', 'MARÇO', 'ABRIL', 'MAIO', 'JUNHO', 'JULHO', 'AGOSTO', 'SETEMBRO', 'OUTUBRO', 'NOVEMBO', 'DEZEMBRO',];

        $dados['mesesCabecalho'] = $nomesmeses;
        $dados['mesesCabecalhoDoBancoDados'] = $meses;

        $dados['ativo'] = 'analiseAnualfaturamento';
        $dados['totais'] = $totais;
        $dados['unidades'] = $unidade;
        $dados['nome_unidade'] = $analiseAnoFaturamento;
        // $dados['listaUnidades']              = $listaUnidades;

        $dados['filtro'] = $filtroBusca;

        return $this->view('Gestor/vendas/relatorios/analiseAnualFaturamento', $dados);
    }

    public function listaAdendo()
    {
        // ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);
        $this->ValidaPermissaoDeAcesso(13);
        $conversor = new conversaoHelper();
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = ' adendo.status = 1 ';

        if (isset($filtro['dataInicial']) && !empty($filtro['dataInicial']))
        {
            $where .= " AND DATE(adendo.data_cad) >= '" . $conversor->convDataAmericano($filtro['dataInicial']) . "'";
        }

        if (isset($filtro['dataFinal']) && !empty($filtro['dataFinal']))
        {
            $where .= " AND DATE(adendo.data_cad) <= '" . $conversor->convDataAmericano($filtro['dataFinal']) . "'";
        }

        if (isset($filtro['revenda']) && !empty($filtro['revenda']))
        {
            if ($filtro['consultoresAdendo'] == '1')
            {
                $where .= " AND funcionario.codigo = {$filtro['revenda']} ";
            }
            else
            {
                $where .= " AND unidade.codigo = {$filtro['revenda']} ";
            }
        }

        if (isset($filtro['tipo']) && !empty($filtro['tipo']))
        {
            $where .= " AND tipoAdendo.codigo = {$filtro['tipo']} ";
        }

        $adendo = new adendoModel();
        $listaAdendo = $adendo->ListaRegistroParaRelatorio($where);
        $dados['listaAdendo'] = $listaAdendo;

        return $this->view('Gestor/vendas/relatorios/listaDeAdendos', $dados);
    }

    public function ListaTipoAdendo()
    {
        $where = " codigo > 0 and status = 1 ";
        $adendo = new tipoAdendoModel();
        $listaAdendo = $adendo->consultaTipoAdendo(null, ['codigo' => '', 'descricao as nome' => '',], null, null, $where, null, null, null);
        echo json_encode($listaAdendo);
    }

    public function relatorioProsoeccao()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $ini_mes = isset($filtro['_de']) ? $this->converteData->ConvDate($filtro['_de']) : date("Y-m-1");
        $fim_mes = isset($filtro['_ate']) ? $this->converteData->ConvDate($filtro['_ate']) : date("Y-m-d");
        $where = " DATE(prospect.data_cad) BETWEEN '{$ini_mes}' and '{$fim_mes}' ";

        if ($filtro['revendaListaProspeccao'] != '')
        {
            if ($filtro['consultoresRevendaProspeccao'] == 1)
            {
                $where .= " AND funcionario.codigo = {$filtro['revendaListaProspeccao']} ";
            }
            else
            {
                $where .= " AND unidade.codigo = {$filtro['revendaListaProspeccao']} ";
            }
        }
        else
        {
            if ($filtro['consultoresRevendaProspeccao'] == 1)
            {
                $where .= " AND unidade.codigo = 1 ";
            }
        }

        $pedidos = new pedidoModel();
        $listaProspeccoes = $pedidos->consultaRegistroProspeccao($where);
        $dados['resultado'] = $listaProspeccoes;

        $this->view('Gestor/vendas/relatorios/prospeccao', $dados);
    }

    public function vendaFaturada()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $filtro['dataInicial'] = !empty($filtro['dataInicial']) ? $this->converteData->ConvDate($filtro['dataInicial']) : date("Y-m-01");
        $filtro['dataFinal'] = !empty($filtro['dataFinal']) ? $this->converteData->ConvDate($filtro['dataFinal']) : date("Y-m-t");
        $where = " funcionario.codigo > 1 AND unidade.codigo = 1 AND DATE(pedido.geracaoCadastroCliente) BETWEEN '{$filtro[dataInicial]}' and '{$filtro[dataFinal]}' ";

        if (!empty($filtro["consultor"]))
        {
            $where .= " AND funcionario.codigo = {$filtro['consultor']} ";
        }

        $pedidos = new pedidoModel();
        $dados['lista'] = $pedidos->listaRelatorioVendaFaturada($where);

        $this->view('Gestor/vendas/relatorios/vendaFaturada', $dados);
    }
}
