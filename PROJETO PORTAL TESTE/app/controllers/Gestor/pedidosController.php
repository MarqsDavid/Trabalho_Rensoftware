<?php

class pedidos extends Controller
{
    public function index_Action()
    {
        $filtroPedidos = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $filtroPedidos['dataDe'] = empty($filtroPedidos['dataDe']) ? "aprovacao" : $filtroPedidos['dataDe'];

        $dataInicialValida = ($filtroPedidos['de']) ? $this->converteData->ConvDate($filtroPedidos['de']) : date('Y-m-01');
        $dataFinalValida = ($filtroPedidos['ate']) ? $this->converteData->ConvDate($filtroPedidos['ate']) : date('Y-m-t');

        $odenacao = "eventoProspect.data_cad DESC";
        $wherePadrao = "pedido.codigo > 0 AND pedidoValidado.tipoValidacao != 1 AND pedidoValidado.tipoValidacao != 4 AND eventoProspect.codigo_status = 8 AND pedido.pedidoEasyRen = 'n'";

        if ($filtroPedidos['dataDe'] == 'aprovacao')
        {
            // $wherePadrao .= " AND date(eventoProspect.data_cad) >= '{$dataInicialValida}' AND date(eventoProspect.data_cad) <= '{$dataFinalValida}'";
            $wherePadrao .= " AND date(eventoProspect.data_cad) BETWEEN '{$dataInicialValida}' AND '{$dataFinalValida}'";

            if (!empty($filtroPedidos['exportado']))
            {
                if ($filtroPedidos['exportado'] == "sim")
                {
                    $odenacao = "pedido.geracaoCadastroCliente DESC";
                    $wherePadrao .= " AND pedido.geracaoCadastroCliente IS NOT NULL ";
                }
                else
                {
                    $wherePadrao .= " AND pedido.geracaoCadastroCliente IS NULL ";
                }
            }
            else
            {
                // $wherePadrao .= " AND pedido.geracaoCadastroCliente IS NULL ";
                $wherePadrao .= "AND pedido.codigo > 1";
            }
        }
        elseif ($filtroPedidos['dataDe'] == 'faturamento')
        {
            $odenacao = "pedido.geracaoCadastroCliente DESC";
            // $wherePadrao .= " AND date(pedido.geracaoCadastroCliente) >= '{$dataInicialValida}' AND date(pedido.geracaoCadastroCliente) <= '{$dataFinalValida}'";
            $wherePadrao .= " AND date(pedido.geracaoCadastroCliente) BETWEEN '{$dataInicialValida}' AND '{$dataFinalValida}'";
        }

        $conversao = new conversaoHelper();

        // if ($filtroPedidos['nome'] != '')
        // {
        //    //$filtrofiltroPedidosInt = $conversao->soNumero($filtroPedidos['nome']);
        //    $filtrofiltroPedidosInt = $filtroPedidos['nome'];


        //     if (!empty($filtrofiltroPedidosInt))
        //     {

        //         $wherePadrao .= " AND prospect.cnpj_cpf = '{$filtrofiltroPedidosInt}'";
        //         //$wherePadrao .= " AND converter_cnpj(prospect.cnpj_cpf) = {$filtrofiltroPedidosInt}";
              
        //     }
        //     else
        //     {
        //         $nomeClienteBusca = addslashes(trim($filtroPedidos['nome']));
        //         $wherePadrao .= " AND (prospect.nome_cliente LIKE '%{$nomeClienteBusca}%' OR prospect.nome_cliente_razao LIKE '%{$nomeClienteBusca}%' OR prospect.cnpj_cpf LIKE '%{$nomeClienteBusca}%') ";
        //     }
        // }

        if ($filtroPedidos['nome'] != '') {
            // Remove caracteres não numéricos
            $filtrofiltroPedidosInt = preg_replace('/\D/', '', $filtroPedidos['nome']);
        
            if (strlen($filtrofiltroPedidosInt) == 14) {
                // Se o valor tiver 14 dígitos, assume-se que é um CNPJ
                $wherePadrao .= " AND prospect.cnpj_cpf = '{$filtroPedidos['nome']}'";
            } else {
                // Se não for um CNPJ, trata como nome de cliente
                $nomeClienteBusca = addslashes(trim($filtroPedidos['nome']));
                $wherePadrao .= " AND (prospect.nome_cliente LIKE '%{$nomeClienteBusca}%' OR prospect.nome_cliente_razao LIKE '%{$nomeClienteBusca}%' OR prospect.cnpj_cpf LIKE '%{$nomeClienteBusca}%') ";
            }
           
        }

        if ($filtroPedidos['unidade'] != "")
        {
            $wherePadrao .= " AND unidade.codigo = " . $filtroPedidos['unidade'];
        }

        $pedido = new pedidoGestorModel();
        $dados['listaPedido'] = $pedido->consultaPedido(null, null, null, null, $wherePadrao, null, $odenacao, 25);
        
       //$dados['afaturar'] = $pedido->consultaPedido(null, null, null, null, "pedido.codigo > 0 AND pedidoValidado.tipoValidacao != 1 AND pedidoValidado.tipoValidacao != 4 AND eventoProspect.codigo_status = 8 AND pedido.pedidoEasyRen = 'n' AND pedido.geracaoCadastroCliente IS NULL AND date(eventoProspect.data_cad) >= '".$dataInicialValida."' AND date(eventoProspect.data_cad) <= '".$dataFinalValida."' ", null, null,120);
        //$dados['faturados'] = $pedido->consultaPedido(null, null, null, null, "pedido.codigo > 0 AND pedidoValidado.tipoValidacao != 1 AND pedidoValidado.tipoValidacao != 4 AND eventoProspect.codigo_status = 8 AND pedido.pedidoEasyRen = 'n' AND pedido.geracaoCadastroCliente IS NOT NULL AND date(eventoProspect.data_cad) >= '".$dataInicialValida."' AND date(eventoProspect.data_cad) <= '".$dataFinalValida."' ", null, $odenacao, 20);
        

    //    $dados['faturados'] = $pedido->totalPedido(null, null, null, null, "pedido.codigo > 0 AND pedidoValidado.tipoValidacao != 1 AND pedidoValidado.tipoValidacao != 4 AND eventoProspect.codigo_status = 8 AND pedido.pedidoEasyRen = 'n' AND pedido.geracaoCadastroCliente IS NOT NULL AND date(eventoProspect.data_cad) >= '".$dataInicialValida."' AND date(eventoProspect.data_cad) <= '".$dataFinalValida."' ", null, $odenacao);
    //    $dados['afaturar'] = $pedido->totalPedido(null, null, null, null, "pedido.codigo > 0 AND pedidoValidado.tipoValidacao != 1 AND pedidoValidado.tipoValidacao != 4 AND eventoProspect.codigo_status = 8 AND pedido.pedidoEasyRen = 'n' AND pedido.geracaoCadastroCliente IS NULL AND date(eventoProspect.data_cad) >= '".$dataInicialValida."' AND date(eventoProspect.data_cad) <= '".$dataFinalValida."' ", null, $odenacao);
    

    $whereFiltro = "";

    if ($filtroPedidos['nome'] != '')
    {
 
        //$filtrofiltroPedidosInt = $conversao->soNumero($filtroPedidos['nome']);
        // $filtrofiltroPedidosInt = $filtroPedidos['nome'];

    

      
        // if (!empty($filtrofiltroPedidosInt))
        // {
        //     $whereFiltro .= " AND prospect.cnpj_cpf = '{$filtrofiltroPedidosInt}'";
        //    //$whereFiltro .= " AND converter_cnpj(prospect.cnpj_cpf) = {$filtrofiltroPedidosInt}";
           
        // }
        // else
        // {
        //     $nomeClienteBusca = addslashes(trim($filtroPedidos['nome']));
        //     $whereFiltro .= " AND (prospect.nome_cliente LIKE '%{$nomeClienteBusca}%' OR prospect.nome_cliente_razao LIKE '%{$nomeClienteBusca}%' OR prospect.cnpj_cpf LIKE '%{$nomeClienteBusca}%') ";
        // }

        $filtrofiltroPedidosInt = preg_replace('/\D/', '', $filtroPedidos['nome']);

        if (strlen($filtrofiltroPedidosInt) == 14) {
            // Se o valor tiver 14 dígitos, assume-se que é um CNPJ
            $whereFiltro .= " AND prospect.cnpj_cpf = '{$filtroPedidos['nome']}'";
        } else {
            // Se não for um CNPJ, trata como nome de cliente
            $nomeClienteBusca = addslashes(trim($filtroPedidos['nome']));
            $whereFiltro .= " AND (prospect.nome_cliente LIKE '%{$nomeClienteBusca}%' OR prospect.nome_cliente_razao LIKE '%{$nomeClienteBusca}%' OR prospect.cnpj_cpf LIKE '%{$nomeClienteBusca}%') ";
        }
    }
    
    $whereBase = "pedido.codigo > 0 AND pedidoValidado.tipoValidacao != 1 AND pedidoValidado.tipoValidacao != 4 AND eventoProspect.codigo_status = 8 AND pedido.pedidoEasyRen = 'n' AND pedido.geracaoCadastroCliente IS NOT NULL AND date(eventoProspect.data_cad) >= '" . $dataInicialValida . "' AND date(eventoProspect.data_cad) <= '" . $dataFinalValida . "'";    
    $whereCompleto = $whereBase . " " . $whereFiltro;

    $whereAfaturar = "pedido.codigo > 0 AND pedidoValidado.tipoValidacao != 1 AND pedidoValidado.tipoValidacao != 4 AND eventoProspect.codigo_status = 8 AND pedido.pedidoEasyRen = 'n' AND pedido.geracaoCadastroCliente IS NULL AND date(eventoProspect.data_cad) >= '" . $dataInicialValida . "' AND date(eventoProspect.data_cad) <= '" . $dataFinalValida . "'";    
    $whereCompleto2 = $whereAfaturar . " " . $whereFiltro;

    // $dados['faturados'] = $pedido->totalPedido(null, null, null, null, "pedido.codigo > 0 AND pedidoValidado.tipoValidacao != 1 AND pedidoValidado.tipoValidacao != 4 AND eventoProspect.codigo_status = 8 AND pedido.pedidoEasyRen = 'n' AND pedido.geracaoCadastroCliente IS NOT NULL AND date(eventoProspect.data_cad) >= '".$dataInicialValida."' AND date(eventoProspect.data_cad) <= '".$dataFinalValida."'", null, $odenacao);
    // $dados['afaturar'] = $pedido->totalPedido(null, null, null, null, "pedido.codigo > 0 AND pedidoValidado.tipoValidacao != 1 AND pedidoValidado.tipoValidacao != 4 AND eventoProspect.codigo_status = 8 AND pedido.pedidoEasyRen = 'n' AND pedido.geracaoCadastroCliente IS NULL AND date(eventoProspect.data_cad) >= '".$dataInicialValida."' AND date(eventoProspect.data_cad) <= '".$dataFinalValida."'", null, $odenacao);
       
    $dados['faturados'] = $pedido->totalPedido(null, null, null, null, $whereCompleto, null, $odenacao);
    $dados['afaturar'] = $pedido->totalPedido(null, null, null, null, $whereCompleto2, null, $odenacao);
     
     
       // $dados['totalPedido'] = $pedido->totalPedido(null, null, null, null, "pedido.codigo > 0 AND pedidoValidado.tipoValidacao != 1 AND pedidoValidado.tipoValidacao != 4 AND eventoProspect.codigo_status = 8 AND pedido.pedidoEasyRen = 'n' AND date(eventoProspect.data_cad) >= '".$dataInicialValida."' AND date(eventoProspect.data_cad) <= '".$dataFinalValida."'", null, $odenacao);

    $dados['listaFaturados'] = count($dados['faturados']);
    $dados['listaAfaturar'] = count($dados['afaturar']);
    $dados['listaTotal'] = $dados['listaFaturados'] + $dados['listaAfaturar'];

        $unidade = new unidadeModel();
        $dados['listaUnidade'] = $unidade->consultaUnidade(null, null, null, null, null, null, null, null);

        $this->view('Gestor/pedidos/index', $dados);
    }

    public function detalhes()
    {
        $_ = null;
        $codigoPedido = $this->GetParam('pedido');
        $wherePadrao = "pedido.codigo = {$codigoPedido}";

        $pedidoDetalhe = new pedidoGestorModel();
        $dados['pedidoDetalhe'] = $pedidoDetalhe->consultaPedidoDetalhe($_, $_, $_, $_, $wherePadrao, $_, $_, $_)[0];
        $dados['listaProdutosPedido'] = $pedidoDetalhe->listarPedidosDetalhesProdutos($_, $_, $_, $_, $wherePadrao, $_, $_, $_);

        $planoPagamentoPersonalizado = new planoPagamentoPersonalizadoModel();
        $whereParcelamento = " planoPagamentoPersonalizado.codigo_pedido = {$codigoPedido} AND  planoPagamentoPersonalizado.status = 1";
        $dados['parcelamento'] = $planoPagamentoPersonalizado->consultaplanoPagamentoPersonalizado($_, $_, $_, $_, $whereParcelamento, $_, $_, $_);

        $this->view('Gestor/pedidos/detalhes', $dados);
    }

    // Esta função servirar para mostrar o tipo de pedido
    // nesse caso ela será mostrada buscada com ajax
    public function tipoDoPedido()
    {
        $tipoPedido = new tipoPedidoModel();
        $resultadoTipoPedido = $tipoPedido->consultaTipoPedido(null, ['codigo' => '', 'nome' => ''], null, null, null, null, null, null);
        echo json_encode($resultadoTipoPedido);
    }

    // Esta função servirar para mostrar o Regime tributário
    // nesse caso ela será buscada com ajax
    public function percepcaoPedido()
    {
        $percepcaoPedido = new percepcaoPedidoModel();
        $resultadoPercepcaoPedido = $percepcaoPedido->consultaPercepcaoPedido(null, ['codigo' => '', 'nome' => ''], null, null, null, null, null, null);
        echo json_encode($resultadoPercepcaoPedido);
    }
}
