<?php

class unidadeModel extends Model
{
    public $_tabela = "unidade";

    public function consultaUnidade($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, "unidade.status = 1 and unidade.codigo != 0", $and, $limit, $orderby);
    }


    public function consultaUnidadeAjax($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaUnidadeAtivas($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, 'status = 1', $and, $limit, $orderby);
    }

    public function analiseRegiaoM($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "uf.regiao as regiao" => "",
                "count(distinct uf.sigla) as estados_participacao" => "",
                "count(distinct cid.codigo)as cidades_participacao" => "",
                "(select count(*) from uf subUf where subUf.regiao = uf.regiao) as estados_mercado" => "",
                "(select count(*) from cidade subCid join uf subUf on subUf.codigo = subCid.codigo_uf where subUf.regiao = uf.regiao) as cidades_mercado" => ""
            ],
            "cliente cli",
            "
            join cidade cid on cid.codigo = cli.cidade_codigo
            join uf uf on uf.codigo =  cid.codigo_uf",
            "cli.ativo = 1",
            "group by uf.regiao",
            $limit,
            $orderby
        );
    }

    public function analiseAnoFaturamento($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby, $date_filtro)
    {
        return $this->Read(
            $top,
            [
                "distinct unidade.nome as revenda" => "",
                "month(titulos.pagamento) as dataclient" => "",
                "sum(titulos.valor_recebido) as mensalidade" => "",
                "sum(titulos.valor_comissao) as mensalidade_cliente_comicao" => "",
                "(select count(1) from cliente cli where month(cli.data_cad) = dataclient and ativo = 1 and cli.representante_codigo {$where} and year(cli.data_cad) = '{$date_filtro}') as totalCliente" => "",
            ],
            "titulos",
            "inner join unidade unidade on unidade.codigo = titulos.codigo_revenda
             inner join REF_REPRESENTANTE ref_r on ref_r.CODI = titulos.codigo_referencia
            ",
            "titulos.pagamento > 0  and unidade.codigo {$where} and unidade.status = 1 and (ref_r.REF_ANO) = '{$date_filtro}'",
            "group by (ref_r.REF_MES)",
            $limit,
            $orderby
        );
    }

    public function resumoVendasHoje($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "pro.codigo as cliCod" => "",
                "pro.nome_cliente nomeCliente" => "",

                "cid.nome as cidadeCliente" => "",
                "uf.sigla as ufCliente" => "",

                "uni.codigo as revenda_codigo" => "",
                "uni.nome as revenda" => "",

                "cidRev.nome as CidadeRev" => "",
                "ufRev.sigla as ufRev" => "",

                "resp.nome_responsavel as responsavel" => "",

                "ramo.nome as ramoAtividade" => "",

                "pedi.data_cad as data_cad" => "",
                "pedi.data_alt as data_alt" => "",
                "pedi.codigo as pedido_cod" => "",
                "pedi.codigo_status as codigo_status" => "",
                "pedi.codigo_tipo_pedido as tipo_pedido" => "",
            
                "(select sum(itensPedido.valor_adesao) from itensPedido where itensPedido.codigo_pedido = pedi.codigo) as adesao" => "",
                "(select sum(itensPedido.qt_licenca) from itensPedido where itensPedido.codigo_pedido = pedi.codigo) as licenca" => "",
                "(select sum(itensPedido.valor_mensalidade * itensPedido.qt_licenca) from itensPedido where itensPedido.codigo_pedido = pedi.codigo) as mensalidade" => "",

                "pedidoValidado.codigo as aprovacaoCodigo" => "",
                "pedidoValidado.tipoValidacao as aprovacaoStatus" => "",
            
                "date(pedidoValidado.dataValidacao) as aprovacaoData" => ""
            ],
            "pedido pedi",
            "
                INNER JOIN prospect pro on pro.codigo = pedi.codigo_prospect
                INNER JOIN responsavelProspect resp on resp.codigo = pro.codigo_responsavel
                INNER JOIN cidade cid on cid.codigo = pro.cidade_codigo
                INNER JOIN uf uf on uf.codigo = cid.codigo_uf
                INNER JOIN unidade uni on uni.codigo = pro.codigo_unidade
                INNER JOIN cidade cidRev on cidRev.codigo = uni.codCidade
                INNER JOIN uf ufRev on ufRev.codigo = cidRev.codigo_uf
                INNER JOIN pedidoValidado on (pedidoValidado.codigoPedido = pedi.codigo AND pedidoValidado.tipoValidacao IN (1, 3))
                LEFT JOIN ramoAtividade ramo on ramo.codigo = pro.codigo_ramo_atividade
            ",
            $where,
            "GROUP BY pedi.codigo, pro.codigo, uni.codigo",
            "uni.codigo ASC",
            $limit
        );
    }

    public function resumoVendasHojeSemCliente($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "distinct unidade.codigo as codunidade" => "",
                "unidade.nome as nomeunidade" => "",
                "cid.nome as nomecidade" => "",
                "uf.sigla as ufsigla" => "",
                "(select count(*) from pedido pedi join prospect pro on pro.codigo = pedi.codigo_prospect where {$where} and pro.codigo_unidade = unidade.codigo) as clientes" => "",
            ],
            $tabela,
            "
                JOIN cidade cid on cid.codigo = unidade.codCidade
                JOIN uf uf on uf.codigo = cid.codigo_uf
            ",
            " unidade.codigo > 0 AND unidade.status = 1 ",
            "having clientes < 1",
            $limit,
            $orderby
        );
    }

    public function consultaUnidadeAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "unidade.codigo" => "",
                "unidade.data_cad" => "",
                "unidade.nome" => "",
                "unidade.razao" => "",
                "unidade.tipo_pessoa" => "",
                "unidade.bairro" => "",
                "unidade.celular" => "",
                "unidade.cep" => "",
                "unidade.cnpjCpf" => "",
                "unidade.codCidade" => "",
                "unidade.email" => "",
                "unidade.endereco" => "",
                "unidade.fone" => "",
                "unidade.status" => "",
                "unidade.token" => "",
                "unidade.responsavelNome" => "",

                "cidade.nome AS nomeCidadeUnidade" => "",
                "uf.codigo   AS codigoUfUnidade" => "",
                "uf.sigla    AS siglaUfUnidade" => "",
                "uf.regiao   AS regiaoUfUnidade" => "",

            ),
            $tabela,
            "INNER JOIN cidade ON cidade.codigo = unidade.codCidade
             INNER JOIN uf     ON uf.codigo  = cidade.codigo_uf",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function participacaoRegiao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $arrRegiaoMerge = [];
        $arrRegiao = [
            'Centro Oeste',
            'Nordeste',
            'Norte',
            'Sudeste',
            'Sul',
        ];

        foreach ($arrRegiao as $chave => $valor)
        {
            $resultadoPesquisa = $this->Read(
                $top,
                [
                    "uf.regiao" => "",
                    "cliente.codigo as clientesCodigos" => "",
                    "cliente.representante_codigo as RepresentantesCodigos" => "",
                ],
                "cliente",
                "inner join cidade cid on cid.codigo = cliente.cidade_codigo
             inner join uf on uf.codigo = cid.codigo_uf",
                "cliente.ativo = 1 and uf.regiao = '{$valor}'",
                $and,
                $limit,
                $orderby
            );

            $codigosRepresentantes = array_column($resultadoPesquisa, 'RepresentantesCodigos');
            $codigosClientes = array_column($resultadoPesquisa, 'clientesCodigos');

            $arrRegiaoMerge[$chave]['regiao'] = $valor;
            $arrRegiaoMerge[$chave]['totalClientes'] = count($codigosClientes);

            $revendaCodigos = implode(',', $codigosRepresentantes);
            $clienteCodigos = implode(',', $codigosClientes);

            $TotalRevendas = $this->Read(
                $top,
                [
                    "count(unidade.codigo) qtdUnidadePorRegiao" => "",
                ],
                $tabela,
                $join,
                " unidade.codigo in ({$revendaCodigos}) and unidade.status = 1",
                $and,
                $limit,
                $orderby
            );
            $arrRegiaoMerge[$chave]['totalRevendas'] = $TotalRevendas[0]['qtdUnidadePorRegiao'];

            $TotalAplicativosClientes = $this->Read(
                $top,
                [
                    "sum(cliApp.quantidade_maquinas) as qtdAplicativo" => "",
                ],
                "clienteAplicativo cliApp",
                $join,
                "cliApp.codigo_cliente in({$clienteCodigos})",
                $and,
                $limit,
                $orderby
            );
            $arrRegiaoMerge[$chave]['totalAplicativos'] = $TotalAplicativosClientes[0]['qtdAplicativo'];
        }
        return $arrRegiaoMerge;
    }

    public function participacaoRegiaoMasterDetalhes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $resultadoPesquisa = $this->Read(
            $top,
            [
                "count(cliente.codigo) as Qtdclientes" => "",
                "cliente.representante_codigo as RepresentantesCodigos" => "",
                "uni.nome as Revenda" => "",
                "uni.codigo as Revendacodigo" => "",
                "uf.sigla estado" => "",
                "uf.regiao regiaoUf" => "",
                "cid.nome cidade" => "",
            ],
            "cliente",
            "
                inner join cidade cid on cid.codigo = cliente.cidade_codigo
                inner join uf on uf.codigo = cid.codigo_uf
                inner join unidade uni on uni.codigo = cliente.representante_codigo
            ",
            "cliente.ativo = 1 and uf.regiao = {$where} and uni.status = 1",
            "group by uni.codigo",
            $limit,
            $orderby
        );

        return $resultadoPesquisa;
    }

    public function participacaoRegiaoMasterDetalhesPorRevendaRegiao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $resultadoPesquisa = $this->Read(
            $top,
            [
                "uf.sigla estadoCliente" => "",
                "cid.nome cidadeCliente" => "",
                "count(cli.codigo) as Qtdclientes" => "",
            ],
            "cliente cli",
            "
                inner join cidade cid on cid.codigo = cli.cidade_codigo
                inner join uf uf on uf.codigo = cid.codigo_uf
                inner join unidade uni on uni.codigo = cli.representante_codigo
            ",
            " cli.ativo = 1 and uf.regiao = '{$where['regiao']}' and uni.codigo = {$where['revenda']} and uni.status = 1 ",
            "group by cli.cidade_codigo",
            $limit,
            $orderby
        );


        return $resultadoPesquisa;
    }

    public function franquiasParticipantes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                'distinct unidade.nome as nome' => "",
                'unidade.codigo as unidade_codigo' => "",
                'uf.nome as estado' => "",
                'cidade.nome as cidade' => "",

                '(select count(*) from cliente sub_cli
            join cidade sub_cid on sub_cid.codigo = sub_cli.cidade_codigo
            join uf sub_uf on sub_uf.codigo = sub_cid.codigo_uf where sub_cli.representante_codigo = unidade_codigo and sub_cli.ativo = 1
            ) as qtd_cliente' => "",
            ],
            $tabela,
            "join cidade cidade on unidade.codCidade = cidade.codigo
            join uf uf on uf.codigo = cidade.codigo_uf
            ",
            $where,
            "group by unidade.codigo",
            $limit,
            $orderby
        );
    }

    public function consultaRevendaVinculadaMatriz($where)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $orderby, 1)[0];
    }
}
