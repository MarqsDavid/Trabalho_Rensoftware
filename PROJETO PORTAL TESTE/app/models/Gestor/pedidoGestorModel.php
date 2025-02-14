<?php

class pedidoGestorModel extends Model
{
    public $_tabela = "pedido";

    public function consultaPedido($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        $orderBy = empty($orderby) ? "pedido.codigo_status ASC, eventoProspect.codigo_status DESC, pedidoValidado.codigo DESC" : $orderby;

        return $this->readPaginate(
            $top,
            array(
                "pedido.codigo" => "",
                "pedido.data_cad" => "",
                "pedido.data_vencimento" => "",
                "pedido.codigo_status" => "",
                "pedido.status" => "",
                "pedido.total_adesao" => "",
                "pedido.total_mensalidade" => "",
                "pedidoValidado.dataValidacao" => "",
                "pedidoValidado.tipoValidacao" => "",

                "date_format(pedido.geracaoCadastroCliente, '%d/%m/%Y') AS geracaoCadastroCliente" => "",

                "prospect.codigo AS codigoProspect" => "",
                "prospect.nome_cliente" => "",
                "prospect.nome_cliente_razao" => "",
                "prospect.codigo_status AS codigoStatus" => "",
                "prospect.cnpj_cpf AS cnpj_cpfProspect" => "",

                "statusProspect.codigo AS codigoStatusProspect" => "",
                "statusProspect.descricao AS descricaoStatusProspect" => "",
                "statusProspect.cor" => "",

                "unidade.codigo AS codigoUnidade" => "",
                "unidade.nome   AS nomeUnidade" => "",

                "funcionario.codigo AS codigoFuncionario" => "",
                "funcionario.nome   AS nomeFuncionario" => "",

                "cidade.codigo AS codigoCidade" => "",
                "cidade.nome AS nomeCidade" => "",

                "uf.codigo AS codigoUf" => "",
                "uf.sigla AS siglaUf" => "",

                "eventoProspect.codigo_status" => "",

                "date_format(pedido.data_pedido, '%d/%m/%Y') AS dataPedido" => "",
                "date_format(eventoProspect.data_cad, '%d/%m/%Y') AS aprovado" => "",

                // "(select max(eventoProspect.codigo_status) from eventoProspect where codigo_pedido = pedido.codigo) as status" => "",
                "MAX(eventoProspect.codigo_status) AS status"=>"",
            ),
            $tabela,
            "
                INNER JOIN prospect           ON prospect.codigo              = pedido.codigo_prospect
                INNER JOIN statusProspect      ON statusProspect.codigo        = pedido.codigo_status
                INNER JOIN planoPagamento      ON planoPagamento.codigo        = pedido.codigo_plano_pagamento
                INNER JOIN unidade             ON unidade.codigo               = prospect.codigo_unidade
                INNER JOIN funcionario         ON funcionario.codigo           = prospect.codigo_vendedor
                INNER JOIN usuario             ON usuario.codigo_funcionario   = funcionario.codigo
                INNER JOIN cidade              ON cidade.codigo                = prospect.cidade_codigo
                INNER JOIN uf                  ON uf.codigo                    = cidade.codigo_uf
                INNER JOIN eventoProspect      ON eventoProspect.codigo_pedido = pedido.codigo
                LEFT OUTER JOIN pedidoValidado ON pedidoValidado.codigoPedido  = pedido.codigo
            ",
            $where,
            " group by pedido.codigo ",
            $orderBy,
            $limit
        );
    }
    //     return $this->readPaginate(
    //         $top,
    //         array(
    //             "pedido.codigo" => "",
    //             "pedido.data_cad" => "",
    //             "pedido.data_vencimento" => "",
    //             "pedido.codigo_status" => "",
    //             "pedido.status" => "",
    //             "pedido.total_adesao" => "",
    //             "pedido.total_mensalidade" => "",
    //             "pedidoValidado.dataValidacao" => "",
    //             "pedidoValidado.tipoValidacao" => "",

    //             "date_format(pedido.geracaoCadastroCliente, '%d/%m/%Y') geracaoCadastroCliente" => "",

    //             "prospect.codigo AS codigoProspect" => "",
    //             "prospect.nome_cliente" => "",
    //             "prospect.nome_cliente_razao" => "",
    //             "prospect.codigo_status AS codigoStatus" => "",
    //             "prospect.cnpj_cpf cnpj_cpfProspect" => "",

    //             "statusProspect.codigo AS codigoStatusProspect" => "",
    //             "statusProspect.descricao AS descricaoStatusProspect" => "",
    //             "statusProspect.cor" => "",

    //             "unidade.codigo AS codigoUnidade" => "",
    //             "unidade.nome   AS nomeUnidade" => "",

    //             "funcionario.codigo AS codigoFuncionario" => "",
    //             "funcionario.nome   AS nomeFuncionario" => "",

    //             "cidade.codigo AS codigoCidade" => "",
    //             "cidade.nome AS nomeCidade" => "",

    //             "uf.codigo AS codigoUf" => "",
    //             "uf.sigla AS siglaUf" => "",

    //             "eventoProspect.codigo_status" => "",

    //             "date_format(pedido.data_pedido, '%d/%m/%Y') dataPedido" => "",
    //             "date_format(eventoProspect.data_cad, '%d/%m/%Y') aprovado" => "",

    //             "(select max(eventoProspect.codigo_status) from eventoProspect where codigo_pedido = pedido.codigo) as status" => "",
    //         ),
    //         $tabela,
    //         "
    //             INNER JOIN prospect           ON prospect.codigo              = pedido.codigo_prospect
    //             INNER JOIN statusProspect      ON statusProspect.codigo        = pedido.codigo_status
    //             INNER JOIN planoPagamento      ON planoPagamento.codigo        = pedido.codigo_plano_pagamento
    //             INNER JOIN unidade             ON unidade.codigo               = prospect.codigo_unidade
    //             INNER JOIN funcionario         ON funcionario.codigo           = prospect.codigo_vendedor
    //             INNER JOIN usuario             ON usuario.codigo_funcionario   = funcionario.codigo
    //             INNER JOIN cidade              ON cidade.codigo                = prospect.cidade_codigo
    //             INNER JOIN uf                  ON uf.codigo                    = cidade.codigo_uf
    //             INNER JOIN eventoProspect      ON eventoProspect.codigo_pedido = pedido.codigo
    //             LEFT OUTER JOIN pedidoValidado ON pedidoValidado.codigoPedido  = pedido.codigo
    //         ",
    //         $where,
    //         " group by pedido.codigo ",
    //         $orderBy,
    //         $limit
    //     );
    // }


    public function totalPedido($top, $colunas, $tabela, $join, $where, $and, $orderby)
    {
        $orderBy = empty($orderby) ? "pedido.codigo_status ASC, eventoProspect.codigo_status DESC, pedidoValidado.codigo DESC" : $orderby;


        return $this->read(
            $top,
            array(
                "COUNT(*) as totalPedidos" => "",
                "pedido.codigo" => "",
               
                // "(select max(eventoProspect.codigo_status) from eventoProspect where codigo_pedido = pedido.codigo) as status" => "",
                
            ),
            $tabela,
            "
                INNER JOIN prospect           ON prospect.codigo              = pedido.codigo_prospect
                INNER JOIN statusProspect      ON statusProspect.codigo        = pedido.codigo_status
                INNER JOIN planoPagamento      ON planoPagamento.codigo        = pedido.codigo_plano_pagamento
                INNER JOIN unidade             ON unidade.codigo               = prospect.codigo_unidade
                INNER JOIN funcionario         ON funcionario.codigo           = prospect.codigo_vendedor
                INNER JOIN usuario             ON usuario.codigo_funcionario   = funcionario.codigo
                INNER JOIN cidade              ON cidade.codigo                = prospect.cidade_codigo
                INNER JOIN uf                  ON uf.codigo                    = cidade.codigo_uf
                INNER JOIN eventoProspect      ON eventoProspect.codigo_pedido = pedido.codigo
                LEFT OUTER JOIN pedidoValidado ON pedidoValidado.codigoPedido  = pedido.codigo
            ",
            $where,
            " GROUP BY pedido.codigo",
            $orderBy
        );
    }
    

    public function consultaPedidoAdendoControleImplantacao($wherePedido, $whereAdendo, $registroPorPagina = 25, $offset = 0, $filtro = null)
    {
        $sql = "
            SELECT 
                prospect.codigo AS clienteCodigo,
                prospect.nome_cliente AS clienteNome,
                prospect.nome_cliente_razao AS clienteNome_cliente_razao,
                prospect.cnpj_cpf AS clienteCnpjCpf,
                
                cliente.codigo as cliente_codigo,
                
                vendedor.codigo AS vendedorCodigo,
                vendedor.nome AS vendedorNome,
                
                cidade.nome AS cidadeNome,
                uf.sigla AS ufSigla,

                pedido.codigo,
                pedido.data_cad,
                pedido.data_alt,
                pedido.codigo_status,
                pedido.geracaoCadastroCliente,
                        
                statusProspect.codigo AS codigoStatusProspect,
                statusProspect.descricao AS descricaoStatusProspect,
                statusProspect.cor,
                'PEDIDO' AS origem,

                pedidoValidado.dataValidacao AS dataAprovacao,

                contratoAssinado.dataValidacao AS dataAssinatura
            FROM pedido
                INNER JOIN prospect ON (prospect.codigo = pedido.codigo_prospect AND prospect.status = 1)
                INNER JOIN statusProspect ON statusProspect.codigo = pedido.codigo_status
                INNER JOIN pedidoValidado AS pedidoValidado ON (pedidoValidado.codigoPedido = pedido.codigo AND pedidoValidado.tipoValidacao = 3)
                LEFT JOIN funcionario AS vendedor ON vendedor.codigo = prospect.codigo_vendedor
                LEFT JOIN cidade ON cidade.codigo = prospect.cidade_codigo
                LEFT JOIN uf ON uf.codigo = cidade.codigo_uf
                LEFT JOIN pedidoValidado AS contratoAssinado ON (contratoAssinado.codigoPedido = pedido.codigo AND contratoAssinado.tipoValidacao = 4)
                LEFT JOIN cliente ON (cliente.codigo_cliente_web = prospect.codigo AND cliente.status = 1)
            WHERE {$wherePedido}

            UNION

            SELECT 
                cliente.codigo AS clienteCodigo,
                cliente.nome AS clienteNome,
                cliente.razao AS clienteNome_cliente_razao,
                cliente.cnpjCpf AS clienteCnpjCpf,
                
                cliente.codigo as cliente_codigo,
                
                vendedor.codigo AS vendedorCodigo,
                vendedor.nome AS vendedorNome,

                cidade.nome AS cidadeNome,
                uf.sigla AS ufSigla,

                adendo.codigo,
                adendo.data_cad,
                adendo.data_alt,
                adendo.status_adendo AS codigo_status,
                adendo.data_alt AS geracaoCadastroCliente,
                null AS codigoStatusProspect,
                null AS descricaoStatusProspect,
                null AS cor,
                'ADENDO' AS origem,
                null AS dataAprovacao,
                null AS dataAssinatura
            FROM adendo
                INNER JOIN cliente ON (cliente.codigo = adendo.codigo_cliente AND cliente.status = 1)
                INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
                LEFT JOIN funcionario AS vendedor ON vendedor.codigo = adendo.CodigoConsultor
            WHERE {$whereAdendo}
        ";

        $lista["dados"] = $this->selectRaw($sql);
        $lista["dados"] = !empty($lista["dados"]) ? array_slice($lista["dados"], $offset, $registroPorPagina) : [];

        $total = $this->totalRegistro($wherePedido, $whereAdendo);
        $totalPorPagina = ($registroPorPagina > $total) ? $total : $registroPorPagina;
        $htmlListaPaginas = "";
        $quantidadePaginas = ceil($total / $totalPorPagina);
        $paginaSelecionada = (!empty($filtro["pag"])) ? $filtro["pag"] : 1;
        $url = $_SERVER["REQUEST_URI"];

        if ($paginaSelecionada == $quantidadePaginas)
        {
            $totalPorPagina = count($lista["dados"]);

            if ($paginaSelecionada == 1)
            {
                $total = count($lista["dados"]);
            }
        }

        if ($quantidadePaginas > 1)
        {
            $htmlListaPaginas = "<ul class='pagination' style='margin-top: 0 !important;'>";

            if (strpos($url, "pag") > -1)
            {
                $parteUrl = explode("pag", $url);

                if (!empty($parteUrl[1]))
                {
                    $parteUrl[1] = substr($parteUrl[1], strpos($parteUrl[1], "&"), strlen($parteUrl[1]));
                }

                $url = implode("", $parteUrl);
            }

            $htmlListaPaginas .= "<li class=''><a class='page-link btnLinkConsulta' data-url='{$url}&pag=1' aria-label='Primeiro' class='page-link'><span aria-hidden='true'>«</span></a></li>";
            $iniPaginate = ($paginaSelecionada <= 4) ? 1 : ($paginaSelecionada - 4);
            $fimPaginate = ($paginaSelecionada <= 4) ? ($paginaSelecionada + 8) : ($paginaSelecionada + 4);


            for ($i = $iniPaginate; $i <= $quantidadePaginas && $i <= $fimPaginate; $i++)
            {
                $class = ($i == $paginaSelecionada) ? "active" : "";
                $htmlListaPaginas .= "<li class='{$class}'><a class='page-link btnLinkConsulta' data-url='{$url}&pag={$i}'>{$i}</a></li>";
            }

            $htmlListaPaginas .= "<li class=''><a class='page-link btnLinkConsulta' data-url='{$url}&pag={$quantidadePaginas}' aria-label='Último' class='page-link'><span aria-hidden='true'>»</span></a></li>";
            $htmlListaPaginas .= "</ul>";
        }

        $label = ($total > 1) ? "registros" : "registro";
        $lista["paginacao"] = "<nav>{$htmlListaPaginas}<small class='pull-right'> Mostrando {$totalPorPagina} de {$total} {$label}</small></nav>";
       

        return $lista;
    }

    public function consultaPedidoAdendoControleImplantacaoTotalizador($wherePedido, $whereAdendo)
    {
        $sql = "
            SELECT 
                COUNT(1) AS total
            FROM pedido
                INNER JOIN prospect ON prospect.codigo = pedido.codigo_prospect
                INNER JOIN statusProspect ON statusProspect.codigo = pedido.codigo_status
                INNER JOIN funcionario AS vendedor ON vendedor.codigo = prospect.codigo_vendedor
                INNER JOIN cidade ON cidade.codigo = prospect.cidade_codigo
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
                INNER JOIN pedidoValidado ON (pedidoValidado.codigoPedido = pedido.codigo AND pedidoValidado.tipoValidacao = 3)
                LEFT JOIN pedidoValidado AS contratoAssinado ON (contratoAssinado.codigoPedido = pedido.codigo AND contratoAssinado.tipoValidacao = 4)
                LEFT JOIN cliente ON cliente.codigo_cliente_web = prospect.codigo
            WHERE {$wherePedido}
        ";

        $sql2 = "
            SELECT 
                COUNT(1) AS total 
            FROM adendo
                INNER JOIN cliente ON cliente.codigo = adendo.codigo_cliente
                INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
                LEFT JOIN funcionario AS vendedor ON vendedor.codigo = adendo.CodigoConsultor
            WHERE {$whereAdendo}
        ";

        $lista = $this->selectRaw($sql);
        $soma = (!empty($lista)) ? array_sum(array_column($lista, "total")) : 0;

        $lista2 = $this->selectRaw($sql2);
        $soma += (!empty($lista2)) ? array_sum(array_column($lista2, "total")) : 0;

        return $soma;
    }

    public function consultaPedidoDetalhe($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read(
            $top,
            [
                "pedido.codigo codigoPedido" => "",
                "pedido.data_cad data_cadPedido" => "",
                "pedido.data_alt data_altPedido" => "",
                "pedido.data_proposta data_propostaPedido" => "",
                "pedido.data_pedido data_pedidoPedido" => "",
                "pedido.data_vencimento data_vencimentoPedido" => "",
                "pedido.codigo_prospect codigo_prospectPedido" => "",
                "pedido.codigo_plano_pagamento codigo_plano_pagamentoPedido" => "",
                "pedido.subtotal subtotalPedido" => "",
                "pedido.desconto descontoPedido" => "",
                "pedido.total_licenca total_licencaPedido" => "",
                "pedido.total_adesao total_adesaoPedido" => "",
                "pedido.total_mensalidade total_mensalidadePedido" => "",
                "pedido.total totalPedido" => "",
                "pedido.codigo_status codigo_statusPedido" => "",
                "pedido.status statusPedido" => "",
                "pedido.codigo_percepcao codigo_percepcaoPedido" => "",
                "pedido.codigo_tipo_pedido codigo_tipo_pedidoPedido" => "",
                "pedido.data_primeira_mensalidade data_primeira_mensalidadePedido" => "",
                "pedido.horasTreinamentoDiario horasTreinamentoDiarioPedido" => "",
                "pedido.horasTreinamentoTotal horasTreinamentoTotalPedido" => "",
                "pedido.valor_faturado_revenda valor_faturado_revendaPedido" => "",
                "pedido.status_faturamento_revenda status_faturamento_revendaPedido" => "",


                "p.codigo codigoPrpspect" => "",
                "p.data_cad data_cadPrpspect" => "",
                "p.nome_cliente nome_clientePrpspect" => "",
                "p.nome_cliente_razao nome_cliente_razaoPrpspect" => "",
                "p.cnpj_cpf cnpj_cpfPrpspect" => "",
                "p.tipo_pessoa tipo_pessoaPrpspect" => "",
                "p.inscricao_estadual inscricao_estadualPrpspect" => "",
                "p.inscricao_mul inscricao_mulPrpspect" => "",
                "p.inscricao_rural inscricao_ruralPrpspect" => "",
                "p.endereco enderecoPrpspect" => "",
                "p.numero numeroPrpspect" => "",
                "p.cep cepPrpspect" => "",
                "p.bairro bairroPrpspect" => "",
                "p.cidade_codigo cidade_codigoPrpspect" => "",
                "p.fone fonePrpspect" => "",
                "p.fax faxPrpspect" => "",
                "p.email emailPrpspect" => "",
                "p.site sitePrpspect" => "",
                "p.codigo_contabilidade codigo_contabilidadePrpspect" => "",
                "p.observacao observacaoPrpspect" => "",
                "p.codigo_ramo_atividade codigo_ramo_atividadePrpspect" => "",
                "p.codigo_responsavel codigo_responsavelPrpspect" => "",
                "p.codigo_unidade codigo_unidadePrpspect" => "",
                "p.codigo_entidade_indicador codigo_entidade_indicadorPrpspect" => "",
                "p.codigo_status codigo_statusPrpspect" => "",
                "p.codigo_concorrente codigo_concorrentePrpspect" => "",
                "p.codigo_motivo_fechamento codigo_motivo_fechamentoPrpspect" => "",
                "p.codigo_vendedor codigo_vendedorPrpspect" => "",
                "p.motivo_recusao motivo_recusaoPrpspect" => "",
                "p.status statusPrpspect" => "",
                "p.situacao situacaoPrpspect" => "",
                "p.nome_contador_temp nome_contador_tempPrpspect" => "",
                "p.regime_tributario regime_tributarioPrpspect" => "",
                "p.tipo_entidade_indicador tipo_entidade_indicadorPrpspect" => "",

                "uf.codigo codigoUf" => "",

                "resp.codigo codigoResp" => "",
                "resp.nome_responsavel nome_responsavelResp" => "",
                "resp.rg_responsavel rg_responsavelResp" => "",
                "resp.orgao_exped_responsavel orgao_exped_responsavelResp" => "",
                "resp.cpf_responsavel cpf_responsavelResp" => "",
                "resp.codigo_cidade codigo_cidadeResp" => "",
                "resp.endereco_responsavel endereco_responsavelResp" => "",
                "resp.numero_responsavel numero_responsavelResp" => "",
                "resp.cep_responsavel cep_responsavelResp" => "",
                "resp.bairro_responsavel bairro_responsavelResp" => "",
                "resp.fone_responsavel fone_responsavelResp" => "",
                "resp.celular_responsavel celular_responsavelResp" => "",
                "resp.email_responsavel email_responsavelResp" => "",
                "resp.observacao_responsavel observacao_responsavelResp" => "",
                "resp.procurador procuradorResp" => "",

                "cidResp.codigo codigoResp" => "",
                "cidResp.codigo_uf codigo_ufResp" => "",
            ],
            $tabela,
            "
                INNER JOIN prospect p on p.codigo                  = pedido.codigo_prospect
                INNER JOIN cidade cid ON cid.codigo                = p.cidade_codigo
                INNER JOIN uf ON uf.codigo                         = cid.codigo_uf
                INNER JOIN responsavelProspect resp on resp.codigo = p.codigo_responsavel
                INNER JOIN cidade cidResp ON cidResp.codigo        = resp.codigo_cidade
            ",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function listarPedidosDetalhesProdutos($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read(
            $top,
            [
                "app.nome" => "",
                "pedido.codigo numeroPedido" => "",
                "itens.qt_licenca" => "",
                "itens.dia_vencimento" => "",
                "itens.total_adesao" => "",
                "itens.valor_mensalidade" => "",
                "itens.total_mensalidade" => "",
                "itens.qt_licenca" => "",
            ], $tabela,
            "INNER JOIN itensPedido itens ON itens.codigo_pedido = pedido.codigo INNER JOIN aplicativo app ON app.token = itens.codigo_produto",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    private function totalRegistro($wherePedido, $whereAdendo)
    {
        $sql = "
            SELECT 
                COUNT(1) AS total
            FROM pedido
                INNER JOIN prospect ON prospect.codigo = pedido.codigo_prospect
                INNER JOIN statusProspect ON statusProspect.codigo = pedido.codigo_status
                INNER JOIN funcionario AS vendedor ON vendedor.codigo = prospect.codigo_vendedor
                INNER JOIN cidade ON cidade.codigo = prospect.cidade_codigo
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
                INNER JOIN pedidoValidado ON (pedidoValidado.codigoPedido = pedido.codigo AND pedidoValidado.tipoValidacao = 3)
                LEFT JOIN pedidoValidado AS contratoAssinado ON (contratoAssinado.codigoPedido = pedido.codigo AND contratoAssinado.tipoValidacao = 4)
                LEFT JOIN cliente ON cliente.codigo_cliente_web = prospect.codigo
            WHERE {$wherePedido}

            UNION

            SELECT 
                COUNT(1) AS total
            FROM adendo
                INNER JOIN cliente ON cliente.codigo = adendo.codigo_cliente
                INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
                LEFT JOIN funcionario AS vendedor ON vendedor.codigo = adendo.CodigoConsultor
            WHERE {$whereAdendo}
        ";

        $lista = $this->selectRaw($sql);
        $soma = array_sum(array_column($lista, "total"));
        return $soma;
    }
}