<?php

class prospectModel extends Model
{
    public $_tabela = "prospect";

    public function consultaProspect($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaIndicacaoImportado($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->ReadPaginate(
            $top,
            [

                "prospect.codigo" => "",
                "prospect.nome_cliente" => "",
                "prospect.data_cad" => "",
                "prospect.status" => "",
                "prospect.fone" => "",
                "prospect.tipo_entidade_indicador" => "",
                "prospect.cidade_codigo" => "",
                "prospect.bairro" => "",
                "cidade.nome AS cidade" => "",
                "uf.sigla AS uf" => "",

            ],
            $tabela,
            "INNER JOIN cidade ON cidade.codigo = prospect.cidade_codigo 
            INNER JOIN uf ON uf.codigo = cidade.codigo_uf
            ",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaIndicacao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->ReadPaginate(
            $top,
            array("prospect.codigo AS codProspect" => "",
                "prospect.codigo" => "",
                "prospect.nome_cliente AS prospect" => "",
                "prospect.data_cad AS dataCadastro" => "",
                "prospect.codigo_entidade_indicador" => "",
                "prospect.codigo_unidade" => "",
                "prospect.codigo_responsavel AS codResponsavel" => "",
                "prospect.motivo_recusao AS motivoRecusao" => "",
                "prospect.codigo_vendedor AS codVendedor" => "",
                "prospect.status" => "",
                "prospect.fone" => "",
                "prospect.tipo_entidade_indicador" => "",

                "pedido.codigo AS codigoPedido" => "",
                "pedido.codigo_percepcao" => "",

                "funcionario.codigo AS codFuncionario" => "",
                "funcionario.nome AS nomeVendedor" => "",

                "unidade.nome AS unidade" => "",

                "cidade.nome AS cidade" => "",
                "uf.sigla AS uf" => "",

                "statusProspect.codigo AS codStatus" => "",
                "statusProspect.descricao AS status" => "",
                "statusProspect.cor" => "",

                "concorrentes.codigo AS codConcorrente" => "",
                "concorrentes.nome AS nomeConcorrente" => "",

            ),
            $tabela,
            "INNER JOIN funcionario ON funcionario.codigo = prospect.codigo_vendedor
            INNER JOIN pedido ON pedido.codigo_prospect = prospect.codigo
            INNER JOIN unidade ON unidade.codigo = prospect.codigo_unidade
            INNER JOIN cidade ON cidade.codigo = prospect.cidade_codigo
            INNER JOIN uf ON uf.codigo = cidade.codigo_uf
            INNER JOIN statusProspect ON statusProspect.codigo = prospect.codigo_status
            INNER JOIN concorrentes ON concorrentes.codigo = prospect.codigo_concorrente
            ",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaIndicacaoFormulario($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read(
            $top,
            array("prospect.codigo AS codProspect" => "",
                "prospect.codigo" => "",
                "prospect.nome_cliente AS prospect" => "",
                "prospect.data_cad AS dataCadastro" => "",
                "prospect.codigo_entidade_indicador" => "",
                "prospect.codigo_unidade" => "",
                "prospect.codigo_responsavel AS codResponsavel" => "",
                "prospect.motivo_recusao AS motivoRecusao" => "",
                "prospect.codigo_vendedor AS codVendedor" => "",
                "prospect.status" => "",
                "prospect.fone" => "",
                "prospect.tipo_entidade_indicador" => "",

                "pedido.codigo AS codigoPedido" => "",
                "pedido.codigo_percepcao" => "",
                "pedido.diaVencimentoMensalidade" => "",
                "pedido.data_previsao_fechamento" => "",

                "funcionario.codigo AS codFuncionario" => "",
                "funcionario.nome AS nomeVendedor" => "",

                "unidade.nome AS unidade" => "",

                "cidade.nome AS cidade" => "",
                "uf.sigla AS uf" => "",

                "statusProspect.codigo AS codStatus" => "",
                "statusProspect.descricao AS status" => "",
                "statusProspect.cor" => "",

                "concorrentes.codigo AS codConcorrente" => "",
                "concorrentes.nome AS nomeConcorrente" => "",

            ),
            $tabela,
            "INNER JOIN funcionario ON funcionario.codigo = prospect.codigo_vendedor
            INNER JOIN pedido ON pedido.codigo_prospect = prospect.codigo
            INNER JOIN unidade ON unidade.codigo = prospect.codigo_unidade
            INNER JOIN cidade ON cidade.codigo = prospect.cidade_codigo
            INNER JOIN uf ON uf.codigo = cidade.codigo_uf
            INNER JOIN statusProspect ON statusProspect.codigo = prospect.codigo_status
            INNER JOIN concorrentes ON concorrentes.codigo = prospect.codigo_concorrente
            ",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaExisteBanco($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read(
            $top,
            array("prospect.codigo AS codProspect" => "",
                "prospect.nome_cliente" => "",
                "prospect.data_cad AS dataCadastro" => "",
                "prospect.codigo_unidade" => "",
                "prospect.codigo_responsavel AS codResponsavel" => "",
                "prospect.status" => "",
                "prospect.fone" => "",
                "prospect.tipo_entidade_indicador" => "",
            ),
            $tabela,
            $inner,
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaProspectFiltro($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        $consulta = $this->readPaginate(
            $top,
            array(
                "prospect.codigo AS codProspect" => "",
                "prospect.nome_cliente AS prospect" => "",
                "prospect.data_cad AS dataCadastro" => "",
                "prospect.data_alt AS dataAlteracao" => "",
                "prospect.codigo_entidade_indicador" => "",
                "prospect.fone as telefone" => "",
                "prospect.codigo_contabilidade" => "",
                "prospect.codigo_ramo_atividade" => "",
                "prospect.codigo_responsavel AS codResponsavel" => "",
                "prospect.motivo_recusao AS motivoRecusao" => "",
                "prospect.codigo_vendedor AS codVendedor" => "",
                "prospect.status" => "",
                "prospect.regime_tributario" => "",

                "funcionario.codigo AS codFuncionario" => "",
                "funcionario.nome AS nomeVendedor" => "",

                "unidade.nome AS unidade" => "",
                "unidade.codigo AS unidadeCodigo" => "",

                "cidade.nome AS cidade" => "",
                "uf.sigla AS uf" => "",

                "statusProspect.codigo AS codStatus" => "",
                "statusProspect.descricao AS status" => "",
                "statusProspect.cor" => "",

                "ramoAtividade.nome AS ramoAtividade" => "",

                "pedido.codigo_status AS statusPedido" => "",
                "pedido.codigo AS codPedido" => "",
                "pedido.codigo_percepcao" => "",
                "pedido.total_adesao" => "",
                "pedido.total_mensalidade" => "",

            ),
            $tabela,
            "
                INNER JOIN funcionario ON funcionario.codigo = prospect.codigo_vendedor
                INNER JOIN unidade ON unidade.codigo = prospect.codigo_unidade
                INNER JOIN cidade ON cidade.codigo = prospect.cidade_codigo
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
                INNER JOIN statusProspect ON statusProspect.codigo = prospect.codigo_status
                INNER JOIN pedido ON prospect.codigo = pedido.codigo_prospect
                LEFT JOIN ramoAtividade ON ramoAtividade.codigo = prospect.codigo_ramo_atividade
            ",
            $where,
            $and,
            $orderby,
            $limit
        );

        return $consulta;
    }

    public function consultaLeadProspect($where, $tipoConsulta, $limit, $orderBy)
    {
        $join = null;

        if ($tipoConsulta == 1)
        {
            $colunasConsulta = [
                "VIEW.*" => "",

                "pedido.codigo_status AS pedido_status" => "",
                "pedido.codigo AS pedido_codigo" => "",
                "pedido.codigo_percepcao" => "",
                "pedido.total_adesao as pedido_adesao" => "",
                "pedido.total_mensalidade as pedido_mensalidade" => "",
                "pedido.data_previsao_fechamento" => "",
                "pedido.pedidoEasyRen" => "",

                "pedido.valor_previsto" => "",
                "pedido.valorPrevistroTreinamento" => "",
                "pedido.valorMenorTabelaPreco" => "",
                "pedido.codigo_plano_pagamento" => "",
            ];

            $join = "INNER JOIN pedido ON pedido.codigo_prospect = VIEW.codigo";
        }
        elseif ($tipoConsulta == 2)
        {
            $colunasConsulta = [
                "VIEW.*" => "",

                "pedido.codigo_status AS pedido_status" => "",
                "pedido.codigo AS pedido_codigo" => "",
                "pedido.codigo_percepcao" => "",
                "pedido.total_adesao as pedido_adesao" => "",
                "pedido.total_mensalidade as pedido_mensalidade" => "",
                "pedido.data_previsao_fechamento" => "",
                "pedido.pedidoEasyRen" => "",

                "pedido.valor_previsto" => "",
                "pedido.valorPrevistroTreinamento" => "",
                "pedido.valorMenorTabelaPreco" => "",
                "pedido.codigo_plano_pagamento" => "",
            ];

            $join = " 
                INNER JOIN cmmk_lead ON cmmk_lead.codigo = VIEW.codigo 
                LEFT JOIN pedido ON pedido.codigo_prospect = VIEW.codigo
            ";
        }
        else
        {
            $colunasConsulta = [
                "VIEW.*" => "",
            ];
        }

        return $this->readPaginate(
            null,
            $colunasConsulta,
            'V_LEADS_PROSPECTS as VIEW',
            $join,
            $where,
            null,
            " {$orderBy} ",
            $limit
        );
    }

    public function getOrigemIndicacao()
    {
        return $this->Read(null, ["codigo" => "", "descricao as nome" => ""], "tipoOrigemIndicacao", null, null, null, null, null, null);
    }

    public function consultaProspectFiltroImprimir($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit = 20)
    {
        $consulta = $this->read(
            $top,
            array(
                "prospect.codigo AS codProspect" => "",
                "prospect.nome_cliente AS prospect" => "",
                "prospect.data_cad AS dataCadastro" => "",
                "prospect.data_alt AS dataAlteracao" => "",
                "prospect.codigo_entidade_indicador" => "",
                "prospect.fone as telefone" => "",
                "prospect.codigo_contabilidade" => "",
                "prospect.codigo_ramo_atividade" => "",
                "prospect.codigo_responsavel AS codResponsavel" => "",
                "prospect.motivo_recusao AS motivoRecusao" => "",
                "prospect.codigo_vendedor AS codVendedor" => "",
                "prospect.status" => "",
                "prospect.regime_tributario" => "",

                "funcionario.codigo AS codFuncionario" => "",
                "funcionario.nome AS nomeVendedor" => "",

                "unidade.nome AS unidade" => "",

                "cidade.nome AS cidade" => "",
                "uf.sigla AS uf" => "",

                "statusProspect.codigo AS codStatus" => "",
                "statusProspect.descricao AS status" => "",
                "statusProspect.cor" => "",

                "ramoAtividade.nome AS ramoAtividade" => "",

                "pedido.codigo_status AS statusPedido" => "",
                "pedido.codigo AS codPedido" => "",
                "pedido.codigo_percepcao" => "",

            ),
            $tabela,
            "INNER JOIN funcionario ON funcionario.codigo = prospect.codigo_vendedor
            INNER JOIN unidade ON unidade.codigo = prospect.codigo_unidade
            INNER JOIN cidade ON cidade.codigo = prospect.cidade_codigo
            INNER JOIN uf ON uf.codigo = cidade.codigo_uf
            INNER JOIN statusProspect ON statusProspect.codigo = prospect.codigo_status
            LEFT JOIN ramoAtividade ON ramoAtividade.codigo = prospect.codigo_ramo_atividade
            INNER JOIN pedido ON prospect.codigo = pedido.codigo_prospect",
            $where,
            $and,
            $orderby,
            $limit
        );

        return $consulta;
    }

    /*public function consultaProspectFiltro( $top, $colunas, $tabela, $join, $where, $and, $limit, $orderby ){

    return $this->Read( $top,
    array(
    "prospect.codigo AS codProspect"                => "",
    "prospect.nome_cliente AS prospect"             => "",
    "prospect.data_cad AS dataCadastro"             => "",
    "prospect.data_alt AS dataAlteracao"             => "",
    "prospect.codigo_entidade_indicador"                      => "",
    "prospect.fone as telefone"                     => "",
    "prospect.codigo_contabilidade"                 => "",
    "prospect.codigo_ramo_atividade"                => "",
    "prospect.codigo_responsavel AS codResponsavel" => "",
    "prospect.motivo_recusao AS motivoRecusao"      => "",
    "prospect.codigo_vendedor AS codVendedor"       => "",
    "prospect.status"                               => "",
    "prospect.regime_tributario"                    => "",

    "funcionario.codigo AS codFuncionario"              => "",
    "funcionario.nome AS nomeVendedor"              => "",

    "unidade.nome AS unidade"             => "",

    "cidade.nome AS cidade"               => "",
    "uf.sigla AS uf"                       => "",

    "statusProspect.codigo AS codStatus"  => "",
    "statusProspect.descricao AS status"  => "",
    "statusProspect.cor"                  => "",

    "ramoAtividade.nome AS ramoAtividade" => "",

    "concorrentes.codigo AS codConcorrente"  => "",
    "concorrentes.nome AS nomeConcorrente"  => "",

    "pedido.codigo_status AS statusPedido"  => "",
    "pedido.codigo AS codPedido"            => "",
    "pedido.codigo_percepcao"               => "",

    "itensPedido.codigo_pedido"             => "",
    "itensPedido.codigo_produto"            => ""

    ),
    $tabela,
    "INNER JOIN funcionario ON funcionario.codigo = prospect.codigo_vendedor
    INNER JOIN unidade ON unidade.codigo = prospect.codigo_unidade
    INNER JOIN cidade ON cidade.codigo = prospect.cidade_codigo
    INNER JOIN uf ON uf.codigo = cidade.codigo_uf
    INNER JOIN statusProspect ON statusProspect.codigo = prospect.codigo_status
    LEFT JOIN ramoAtividade ON ramoAtividade.codigo = prospect.codigo_ramo_atividade
    LEFT JOIN concorrentes ON concorrentes.codigo = prospect.codigo_concorrente
    INNER JOIN pedido ON prospect.codigo = pedido.codigo_prospect
    LEFT OUTER JOIN itensPedido ON pedido.codigo = itensPedido.codigo_pedido",
    $where, $and, $limit, $orderby );

    }*/

    public function editarIndicacao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array("prospect.codigo AS codProspect" => "",
                "prospect.nome_cliente AS prospect" => "",
                "prospect.nome_cliente_razao AS razao" => "",
                "prospect.codigo_entidade_indicador" => "",
                "prospect.endereco AS enderecoCliente" => "",
                "prospect.numero AS numeroCliente" => "",
                "prospect.cep AS cepCliente" => "",
                "prospect.bairro AS bairroCliente" => "",
                "prospect.fone" => "",
                "prospect.email" => "",
                "prospect.observacao" => "",
                "prospect.cidade_codigo AS codCidade" => "",
                "prospect.codigo_responsavel AS codResponsavel" => "",
                "prospect.codigo_unidade AS codUnidade" => "",
                "prospect.codigo_ramo_atividade AS codigoRamoAtividade" => "",

                "pedido.codigo AS codigoPedido" => "",
                "pedido.codigo_percepcao" => "",

                "unidade.nome AS unidade" => "",

                "cidade.codigo AS cidadeCodigo" => "",
                "cidade.nome AS cidade" => "",
                "uf.codigo AS codUf" => "",
                "uf.sigla AS uf" => "",

                "responsavelProspect.codigo AS codResponsavel" => "",
                "responsavelProspect.nome_responsavel AS nomeResponsavel" => "",

                "concorrentes.codigo AS codConcorrente" => "",
                "concorrentes.nome AS nomeConcorrente" => "",

                "funcionario.codigo AS codFuncionario" => "",
                "funcionario.nome AS nomeFuncionario" => "",

            ),
            $tabela,
            "INNER JOIN unidade ON unidade.codigo = prospect.codigo_unidade
INNER JOIN pedido ON pedido.codigo_prospect = prospect.codigo
INNER JOIN cidade ON cidade.codigo = prospect.cidade_codigo
INNER JOIN uf ON uf.codigo = cidade.codigo_uf
INNER JOIN responsavelProspect ON responsavelProspect.codigo = prospect.codigo_responsavel
INNER JOIN concorrentes ON concorrentes.codigo = prospect.codigo_concorrente
INNER JOIN funcionario ON funcionario.codigo = prospect.codigo_vendedor",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function editarProspect($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array("prospect.codigo AS codigoProspect" => "",
                "prospect.nome_cliente" => "",
                "prospect.tipo_pessoa" => "",
                "prospect.nome_cliente_razao" => "",
                "prospect.fone AS foneCliente" => "",
                "prospect.cnpj_cpf AS cnpjCpfCliente" => "",
                "prospect.tipo_pessoa AS tipoPessoaCliente" => "",
                "prospect.inscricao_estadual AS ieCliente" => "",
                "prospect.endereco AS enderecoCliente" => "",
                "prospect.numero AS numeroCliente" => "",
                "prospect.cep AS cepCliente" => "",
                "prospect.bairro AS bairroCliente" => "",
                "prospect.fone AS telefoneCliente" => "",
                "prospect.fax AS faxCliente" => "",
                "prospect.email AS emailCliente" => "",
                "prospect.site AS siteCliente" => "",
                "prospect.observacao AS observacaoCliente" => "",
                "prospect.codigo_status AS codigoStatus" => "",
                "prospect.codigo_contabilidade AS codigoContabilidade" => "",
                "prospect.situacao AS situacaoProspect" => "",
                "prospect.codigo_ramo_atividade AS codigoRamoAtividade" => "",
                "prospect.regime_tributario" => "",
                "prospect.plano_site" => "",

                "pedido.codigo AS codigoPedido" => "",
                "pedido.codigo_percepcao" => "",
                "pedido.data_previsao_fechamento" => "",
                "pedido.valor_previsto" => "",
                "pedido.valorPrevistroTreinamento" => "",

                "unidade.codigo   AS codigoUnidade" => "",
                "unidade.nome     AS nomeUnidade" => "",

                "cidade.codigo AS codigoCidade" => "",
                "cidade.nome AS cidade" => "",
                "uf.codigo AS codUf" => "",
                "uf.sigla AS uf" => "",

                "responsavelProspect.codigo AS codigoResponsavelEmpresa" => "",
                "responsavelProspect.nome_responsavel AS nomeResponsavelEmpresa" => "",
                "responsavelProspect.rg_responsavel AS rgResponsavelEmpresa" => "",
                "responsavelProspect.orgao_exped_responsavel AS oeResponsavelEmpresa" => "",
                "responsavelProspect.cpf_responsavel AS cpfResponsavelEmpresa" => "",
                "responsavelProspect.endereco_responsavel AS enderecoResponsavelEmpresa" => "",
                "responsavelProspect.numero_responsavel AS numeroResponsavelEmpresa" => "",
                "responsavelProspect.cep_responsavel AS cepResponsavelEmpresa" => "",
                "responsavelProspect.bairro_responsavel AS bairroResponsavelEmpresa" => "",
                "responsavelProspect.fone_responsavel AS foneResponsavelEmpresa" => "",
                "responsavelProspect.celular_responsavel AS celularResponsavelEmpresa" => "",
                "responsavelProspect.email_responsavel AS emailResponsavelEmpresa" => "",
                "responsavelProspect.observacao_responsavel AS observacaoResponsavelEmpresa" => "",
                "responsavelProspect.procurador AS procuradorResponsavelEmpresa" => "",

                "concorrentes.codigo AS codConcorrente" => "",
                "concorrentes.nome AS nomeConcorrente" => "",

                "funcionario.codigo AS codFuncionario" => "",
                "funcionario.nome AS nomeFuncionario" => ""),
            $tabela,
            "INNER JOIN unidade ON unidade.codigo = prospect.codigo_unidade
            INNER JOIN pedido ON pedido.codigo_prospect = prospect.codigo
            INNER JOIN cidade ON cidade.codigo = prospect.cidade_codigo
            INNER JOIN uf ON uf.codigo = cidade.codigo_uf
            INNER JOIN responsavelProspect ON responsavelProspect.codigo = prospect.codigo_responsavel
            INNER JOIN concorrentes ON concorrentes.codigo = prospect.codigo_concorrente
            INNER JOIN funcionario ON funcionario.codigo = prospect.codigo_vendedor",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaProspectStepWizard($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(

                "prospect.codigo      AS codProspect" => "",
                "prospect.codigo_status AS codStatus" => "",
                "statusProspect.descricao AS status" => "",
                "statusProspect.cor" => "",

                "pedido.codigo" => "",
                "pedido.codigo_status AS statusPedido" => "",

            ),
            $tabela,
            "INNER JOIN statusProspect ON statusProspect.codigo = prospect.codigo_status
    INNER JOIN pedido ON prospect.codigo = pedido.codigo_prospect",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaEnviaEmail($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array("prospect.codigo AS codProspect" => "",
                "prospect.nome_cliente AS nomeProspect" => "",
                "prospect.codigo_entidade_indicador" => "",
                "prospect.tipo_entidade_indicador" => "",

                "unidade.codigo AS codigoUnidade" => "",
                "unidade.nome AS nomeUnidade" => "",
                "unidade.email AS emailUnidade" => "",
                "unidade.celular AS celularUnidade" => "",
            ),
            $tabela,
            "INNER JOIN unidade ON unidade.codigo = prospect.codigo_unidade",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaProspectStatus($where)
    {
        $lista = $this->Read(
            null,
            array(
                "uni.codigo as codigoUnidade" => "",
                "uni.nome as nomeUnidade" => "",
                "ped.codigo as codigoPedido" => "",
                "stp.codigo as codigoStatus" => "",
                "stp.descricao as descricaoStatus" => "",
                "sum(itPed.valor_adesao) as adesao" => "",
                "sum(itPed.valor_mensalidade * itPed.qt_licenca) as mensalidade" => "",
            ),
            'prospect pros',
            'INNER JOIN unidade uni ON uni.codigo = pros.codigo_unidade
             INNER JOIN pedido ped ON ped.codigo_prospect = pros.codigo
             INNER JOIN itensPedido itPed ON itPed.codigo_pedido = ped.codigo
             INNER JOIN statusProspect stp ON stp.codigo = ped.codigo_status',
            $where,
            "group by stp.descricao, uni.codigo",
            null,
            null
        );

        return $lista;
    }

    public function consultoresDesempenhoTotalizadosPorStatus($periodo, $funcionario, $filtro, $tipoPedido)
    {
        if (is_null($funcionario))
        {
            $whereFuncionario = " funcionario.codigo > 0 and funcionario.status = 1 and unidade.status = 1 and unidade.codigo = 1 ";
        }
        else
        {
            $whereFuncionario = " funcionario.codigo in({$funcionario}) and funcionario.status = 1 and unidade.status = 1 and unidade.codigo = 1 ";
        }

        $consultores = $this->read(
            null,
            [
                'unidade.codigo unidadeCodigo' => '',
                'unidade.nome unidadeNome' => '',
                'funcionario.codigo funcionarioCodigo' => '',
                'funcionario.nome funcionarioNome' => '',
            ],
            'funcionario',
            "
                inner join unidade ON unidade.codigo = funcionario.codigo_unidade 
                inner join prospect ON prospect.codigo_vendedor = funcionario.codigo
                inner join pedido ON pedido.codigo_prospect = prospect.codigo 
            ",
            $whereFuncionario . ' and funcionario.vendedor = 1 ',
            " GROUP BY funcionario.codigo ",
            null,
            null
        );

        $detalhesRegistros = [];
        $contratos = [];

        $filtroStatus = [
            '2, 3, 4, 5, 6, 7, 9',
            '8, 10, 12, 13, 14',
            '10, 12, 13, 14',
        ];

        foreach ($consultores as $k => $consultor)
        {
            /**
             * Consulta status dos pedidos ainda não aprovados *
             */
            $colunas = [
                'pedido.codigo_status' => '',
                'count(1) qtd' => '',
            ];
            $join = " inner join prospect on prospect.codigo = pedido.codigo_prospect ";
            $whereDet = " pedido.codigo_status in({$filtroStatus[0]}) and date(pedido.data_alt) between {$periodo} and prospect.codigo_vendedor in({$consultor['funcionarioCodigo']}) and pedido.codigo_tipo_pedido in({$tipoPedido}) ";
            $groupByDet = " group by pedido.codigo_status ";

            $statusDetalhes = $this->read(null, $colunas, 'pedido', $join, $whereDet, $groupByDet, null, null);

            $detalhesRegistros[$consultor['funcionarioCodigo']] = $statusDetalhes;

            /**
             * Consulta de pedidos aprovados e valores do pedido *
             */
            $colunas = [
                'pedido.codigo_status' => '',
                'count(1) qtd' => '',
            ];
            $join = " 
                inner join prospect on prospect.codigo = pedido.codigo_prospect
                inner join pedidoValidado on pedidoValidado.codigoPedido = pedido.codigo and pedidoValidado.tipoValidacao = 3 
            ";
            $whereDet = " pedido.codigo_status in({$filtroStatus[1]}) and date(pedidoValidado.dataValidacao) between {$periodo} and prospect.codigo_vendedor in({$consultor['funcionarioCodigo']}) and pedido.codigo_tipo_pedido in({$tipoPedido}) ";
            $groupByDet = " group by pedido.codigo_status ";

            $statusDetalhes = $this->read(null, $colunas, 'pedido', $join, $whereDet, $groupByDet, null, null);

            foreach ($statusDetalhes as $status)
            {
                array_push($detalhesRegistros[$consultor['funcionarioCodigo']], $status);
            } // FOREACH

            /**
             * Consulta de contratos dos pedidos aprovados *
             */
            $colunas = [
                'pedido.codigo_status' => '',
                'count(1) qtd' => '',
            ];
            $join = " 
                inner join prospect on prospect.codigo = pedido.codigo_prospect
                inner join pedidoValidado on pedidoValidado.codigoPedido = pedido.codigo and pedidoValidado.tipoValidacao = 3 
            ";
            $whereDet = " pedido.codigo_status in({$filtroStatus[2]}) and date(pedidoValidado.dataValidacao) between {$periodo} and prospect.codigo_vendedor in({$consultor['funcionarioCodigo']}) and pedido.codigo_tipo_pedido in({$tipoPedido}) ";
            $groupByDet = " group by pedido.codigo_status ";

            $statusDetalhes = $this->read(null, $colunas, 'pedido', $join, $whereDet, $groupByDet, null, null);

            foreach ($statusDetalhes as $status)
            {
                if (!array_key_exists($consultor['funcionarioCodigo'], $contratos))
                {
                    $contratos[$consultor['funcionarioCodigo']] = [];
                }

                array_push($contratos[$consultor['funcionarioCodigo']], $status);
            } // FOREACH

            $adesaoMensalidade = $this->read(
                null,
                [
                    'pedidoValidado.dataValidacao' => '',
                    'prospect.codigo' => '',
                    'prospect.nome_cliente' => '',
                    'prospect.cnpj_cpf' => '',
                    'pedido.codigo as pedidoCodigo' => '',
                    'statusProspect.codigo as statusCodigo' => '',
                    'statusProspect.descricao' => '',
                    'aplicativo.nome as nomeAPP' => '',
                    '(select sum(itensPedido.valor_adesao) from itensPedido where codigo_pedido = pedido.codigo) as adesao' => '',
                    '(select sum(itensPedido.valor_mensalidade * itensPedido.qt_licenca) from itensPedido where codigo_pedido = pedido.codigo) as mensalidade' => '',
                ],
                'pedido',
                " 
                    inner join prospect on prospect.codigo = pedido.codigo_prospect
                    inner join statusProspect on statusProspect.codigo = prospect.codigo_status
                    inner join pedidoValidado on pedidoValidado.codigoPedido = pedido.codigo and pedidoValidado.tipoValidacao in(1, 3)
                    inner join itensPedido on itensPedido.codigo_pedido = pedido.codigo
                    inner join aplicativo on aplicativo.token = itensPedido.codigo_produto
                 ",
                " 
                    prospect.codigo_vendedor in({$consultor['funcionarioCodigo']}) and date(pedidoValidado.dataValidacao) between {$periodo} 
                    and pedido.codigo_tipo_pedido in({$tipoPedido}) and pedido.codigo_status in(8, 9, 10, 12, 13, 14)  
                ",
                " group by pedido.codigo ",
                " pedido.codigo_status ",
                null
            );

            if (!array_key_exists($consultor['funcionarioCodigo'], $retAdesaoMensalidade))
            {
                $retAdesaoMensalidade[$consultor['funcionarioCodigo']] = [];
            }

            foreach ($adesaoMensalidade as $adMen)
            {
                array_push($retAdesaoMensalidade[$consultor['funcionarioCodigo']], $adMen);
            }
        } // FOREACH

        return ['consultores' => $consultores, 'registros' => $detalhesRegistros, 'contratos' => $contratos, 'valores' => $retAdesaoMensalidade];
    }

    public function consultoresDesempenhoPorStatus($periodo, $funcionario, $filtro, $tipoPedido)
    {
        if (is_null($funcionario))
        {
            $whereFuncionario = " funcionario.codigo > 0 and funcionario.status = 1 and unidade.status = 1 and unidade.codigo = 1 ";
        }
        else
        {
            $whereFuncionario = " funcionario.codigo in({$funcionario}) and funcionario.status = 1 and unidade.status = 1 and unidade.codigo = 1 ";
        }

        $consultores = $this->read(
            null,
            [
                'unidade.codigo unidadeCodigo' => '',
                'unidade.nome unidadeNome' => '',
                'funcionario.codigo funcionarioCodigo' => '',
                'funcionario.nome funcionarioNome' => '',
            ],
            'funcionario',
            "
                inner join unidade ON unidade.codigo = funcionario.codigo_unidade 
                inner join prospect ON prospect.codigo_vendedor = funcionario.codigo
                inner join pedido ON pedido.codigo_prospect = prospect.codigo 
            ",
            $whereFuncionario . ' and funcionario.vendedor = 1 ',
            " GROUP BY funcionario.codigo ",
            null,
            null
        );

        //$arrayStatus = [2, 3, 4, 5, 6, 7, 8, 9, 10 ,12, 13, 14];
        $arrayStatusFiltro = [
            1 => '8, 9',
            2 => '10, 11, 12, 13, 14',
            3 => '2',
            4 => '3',
            5 => '4, 5, 6',
        ];
        $detalhesRegistros = [];

        foreach ($consultores as $k => $consultor)
        {
            /**
             *  Consultar detalhes dos pedidos
             */
            $filtroStatusMaior = '';
            $filtroStatusMenor = '';

            if (isset($filtro[0]) && $filtro[0] == 1)
            {
                $filtroStatusMenor .= '7, ';
            }

            foreach ($filtro as $f)
            {
                if ($f < 3)
                {
                    $filtroStatusMaior .= $arrayStatusFiltro[$f] . ', ';
                }
                else
                {
                    $filtroStatusMenor .= $arrayStatusFiltro[$f] . ', ';
                } // ELSE
            } // FOREACH

            $filtroStatusMenor = trim($filtroStatusMenor, ', ');
            $filtroStatusMaior = trim($filtroStatusMaior, ', ');

            if (!empty($filtroStatusMenor))
            {
                $colunas = [
                    'pedido.data_cad' => '',
                    'prospect.codigo' => '',
                    'prospect.nome_cliente' => '',
                    'prospect.cnpj_cpf' => '',
                    'pedido.codigo as pedidoCodigo' => '',
                    'statusProspect.codigo as statusCodigo' => '',
                    'statusProspect.descricao' => '',
                    'aplicativo.nome as nomeAPP' => '',
                    '(0) adesao' => '',
                    '(0) mensalidade' => '',
                ];

                $joins = "   
                            inner join prospect on prospect.codigo = pedido.codigo_prospect
                            inner join statusProspect on statusProspect.codigo = prospect.codigo_status
                            left join itensPedido on itensPedido.codigo_pedido = pedido.codigo
                            left join aplicativo on aplicativo.token = itensPedido.codigo_produto
                        ";

                $whereDet = "
                            prospect.codigo_vendedor in({$consultor['funcionarioCodigo']}) and date(pedido.data_alt) between {$periodo} 
                            and pedido.codigo_tipo_pedido in({$tipoPedido}) and prospect.codigo_status in({$filtroStatusMenor})  
                        ";

                $groupByDet = " group by pedido.codigo ";

                $statusConsultaDetalhes = $this->read(null, $colunas, 'pedido', $joins, $whereDet, $groupByDet, " pedido.codigo_status ", null);

                $detalhesRegistros[$consultor['funcionarioCodigo']] = $statusConsultaDetalhes;
            } // IF

            if (!empty($filtroStatusMaior))
            {
                $colunas = [
                    'pedidoValidado.dataValidacao' => '',
                    'prospect.codigo' => '',
                    'prospect.nome_cliente' => '',
                    'prospect.cnpj_cpf' => '',
                    'pedido.codigo as pedidoCodigo' => '',
                    'statusProspect.codigo as statusCodigo' => '',
                    'statusProspect.descricao' => '',
                    'aplicativo.nome as nomeAPP' => '',
                    '(select sum(itensPedido.valor_adesao) from itensPedido where codigo_pedido = pedido.codigo) as adesao' => '',
                    '(select sum(itensPedido.valor_mensalidade * itensPedido.qt_licenca) from itensPedido where codigo_pedido = pedido.codigo) as mensalidade' => '',
                ];

                $joins = "
                            inner join prospect on prospect.codigo = pedido.codigo_prospect
                            inner join statusProspect on statusProspect.codigo = prospect.codigo_status
                            left join pedidoValidado on pedidoValidado.codigoPedido = pedido.codigo and pedidoValidado.tipoValidacao in(1, 3)
                            left join itensPedido on itensPedido.codigo_pedido = pedido.codigo
                            left join aplicativo on aplicativo.token = itensPedido.codigo_produto
                        ";

                $whereDet = "
                            prospect.codigo_vendedor in({$consultor['funcionarioCodigo']}) and date(pedidoValidado.dataValidacao) between {$periodo} 
                            and pedido.codigo_tipo_pedido in({$tipoPedido}) and pedido.codigo_status in({$filtroStatusMaior}) 
                        ";

                $groupByDet = " group by pedido.codigo ";

                $statusConsultaDetalhes = $this->read(null, $colunas, 'pedido', $joins, $whereDet, $groupByDet, " pedido.codigo_status ", null);

                if (is_array($statusConsultaDetalhes) && !empty($statusConsultaDetalhes))
                {
                    if (!array_key_exists($consultor['funcionarioCodigo'], $detalhesRegistros))
                    {
                        $detalhesRegistros[$consultor['funcionarioCodigo']] = [];
                    }

                    foreach ($statusConsultaDetalhes as $scd)
                    {
                        array_push($detalhesRegistros[$consultor['funcionarioCodigo']], $scd);
                    } // FOREACH
                } // IF
            } // IF
        }

        return $detalhesRegistros;
    }

    public function unidadesDesempenhoTotalizadosPorStatus($periodo, $unidade, $filtro, $tipoPedido)
    {
        if (is_null($unidade))
        {
            $whereUnidade = " unidade.codigo > 1 and unidade.status = 1 ";
        }
        else
        {
            $whereUnidade = " unidade.codigo in({$unidade}) and unidade.status = 1 ";
        }

        $unidades = $this->read(
            null,
            [
                'unidade.codigo unidadeCodigo' => '',
                'unidade.nome unidadeNome' => '',
                'funcionario.codigo funcionarioCodigo' => '',
                'funcionario.nome funcionarioNome' => '',
            ],
            'unidade',
            "
                inner join funcionario ON funcionario.codigo_unidade = unidade.codigo 
                inner join prospect ON prospect.codigo_vendedor = funcionario.codigo
                inner join pedido ON pedido.codigo_prospect = prospect.codigo 
            ",
            $whereUnidade,
            " GROUP BY unidade.codigo ",
            null,
            null
        );

        $detalhesRegistros = [];
        $contratos = [];

        $filtroStatus = [
            '2, 3, 4, 5, 6, 7, 9',
            '8, 10, 12, 13, 14',
            '10, 12, 13, 14',
        ];

        foreach ($unidades as $k => $unidade)
        {
            /**
             * Consulta status dos pedidos ainda não aprovados *
             */
            $colunas = [
                'pedido.codigo_status' => '',
                'count(1) qtd' => '',
            ];
            $join = " inner join prospect on prospect.codigo = pedido.codigo_prospect ";
            $whereDet = " pedido.codigo_status in({$filtroStatus[0]}) and date(pedido.data_alt) between {$periodo} and prospect.codigo_unidade in({$unidade['unidadeCodigo']}) and pedido.codigo_tipo_pedido in({$tipoPedido}) ";
            $groupByDet = " group by pedido.codigo_status ";

            $statusDetalhes = $this->read(null, $colunas, 'pedido', $join, $whereDet, $groupByDet, null, null);

            $detalhesRegistros[$unidade['unidadeCodigo']] = $statusDetalhes;

            /**
             * Consulta de pedidos aprovados e valores do pedido *
             */
            $colunas = [
                'pedido.codigo_status' => '',
                'count(1) qtd' => '',
            ];
            $join = " 
                inner join prospect on prospect.codigo = pedido.codigo_prospect
                inner join pedidoValidado on pedidoValidado.codigoPedido = pedido.codigo and pedidoValidado.tipoValidacao = 3 
            ";
            $whereDet = " pedido.codigo_status in({$filtroStatus[1]}) and date(pedidoValidado.dataValidacao) between {$periodo} and prospect.codigo_unidade in({$unidade['unidadeCodigo']}) and pedido.codigo_tipo_pedido in({$tipoPedido}) ";
            $groupByDet = " group by pedido.codigo_status ";

            $statusDetalhes = $this->read(null, $colunas, 'pedido', $join, $whereDet, $groupByDet, null, null);

            foreach ($statusDetalhes as $status)
            {
                array_push($detalhesRegistros[$unidade['unidadeCodigo']], $status);
            } // FOREACH

            /**
             * Consulta de contratos dos pedidos aprovados *
             */
            $colunas = [
                'pedido.codigo_status' => '',
                'count(1) qtd' => '',
            ];
            $join = " 
                inner join prospect on prospect.codigo = pedido.codigo_prospect
                inner join pedidoValidado on pedidoValidado.codigoPedido = pedido.codigo and pedidoValidado.tipoValidacao = 3 
            ";
            $whereDet = " pedido.codigo_status in({$filtroStatus[2]}) and date(pedidoValidado.dataValidacao) between {$periodo} and prospect.codigo_unidade in({$unidade['unidadeCodigo']}) and pedido.codigo_tipo_pedido in({$tipoPedido}) and pedidoValidado.dataValidacao = (select max(pv.dataValidacao) from pedidoValidado pv where pv.codigoPedido in(pedido.codigo)) ";
            $groupByDet = " group by pedido.codigo_status ";

            $statusDetalhes = $this->read(null, $colunas, 'pedido', $join, $whereDet, $groupByDet, null, null);

            foreach ($statusDetalhes as $status)
            {
                if (!array_key_exists($unidade['unidadeCodigo'], $contratos))
                {
                    $contratos[$unidade['unidadeCodigo']] = [];
                }

                array_push($contratos[$unidade['unidadeCodigo']], $status);
            } // FOREACH

            $adesaoMensalidade = $this->read(
                null,
                [
                    'pedidoValidado.dataValidacao' => '',
                    'prospect.codigo' => '',
                    'prospect.nome_cliente' => '',
                    'prospect.cnpj_cpf' => '',
                    'pedido.codigo as pedidoCodigo' => '',
                    'statusProspect.codigo as statusCodigo' => '',
                    'statusProspect.descricao' => '',
                    'aplicativo.nome as nomeAPP' => '',
                    '(select sum(itensPedido.valor_adesao) from itensPedido where codigo_pedido = pedido.codigo) as adesao' => '',
                    '(select sum(itensPedido.valor_mensalidade * itensPedido.qt_licenca) from itensPedido where codigo_pedido = pedido.codigo) as mensalidade' => '',
                ],
                'pedido',
                " 
                    inner join prospect on prospect.codigo = pedido.codigo_prospect
                    inner join statusProspect on statusProspect.codigo = prospect.codigo_status
                    inner join pedidoValidado on pedidoValidado.codigoPedido = pedido.codigo and pedidoValidado.tipoValidacao in(1, 3)
                    inner join itensPedido on itensPedido.codigo_pedido = pedido.codigo
                    inner join aplicativo on aplicativo.token = itensPedido.codigo_produto
                 ",
                " 
                    prospect.codigo_unidade in({$unidade['unidadeCodigo']}) and date(pedidoValidado.dataValidacao) between {$periodo} 
                    and pedido.codigo_tipo_pedido in({$tipoPedido}) and pedido.codigo_status in(8, 9, 10, 12, 13, 14)  
                ",
                " group by pedido.codigo ",
                " pedido.codigo_status ",
                null
            );

            if (!array_key_exists($unidade['unidadeCodigo'], $retAdesaoMensalidade))
            {
                $retAdesaoMensalidade[$unidade['unidadeCodigo']] = [];
            }

            foreach ($adesaoMensalidade as $adMen)
            {
                array_push($retAdesaoMensalidade[$unidade['unidadeCodigo']], $adMen);
            }
        } // FOREACH

        return ['unidades' => $unidades, 'registros' => $detalhesRegistros, 'contratos' => $contratos, 'valores' => $retAdesaoMensalidade];
    }

    public function unidadesDesempenhoPorStatus($periodo, $unidade, $filtro, $tipoPedido)
    {
        if (is_null($unidade))
        {
            $whereUnidade = " unidade.codigo > 1 and unidade.status = 1 ";
        }
        else
        {
            $whereUnidade = " unidade.codigo in({$unidade}) and unidade.status = 1 ";
        }

        $unidades = $this->read(
            null,
            [
                'unidade.codigo unidadeCodigo' => '',
                'unidade.nome unidadeNome' => '',
                'funcionario.codigo funcionarioCodigo' => '',
                'funcionario.nome funcionarioNome' => '',
            ],
            'unidade',
            "
                inner join funcionario ON funcionario.codigo_unidade = unidade.codigo 
                inner join prospect ON prospect.codigo_vendedor = funcionario.codigo
                inner join pedido ON pedido.codigo_prospect = prospect.codigo 
            ",
            $whereUnidade,
            " GROUP BY unidade.codigo ",
            null,
            null
        );

        $arrayStatusFiltro = [
            1 => '8, 9',
            2 => '10, 11, 12, 13, 14',
            3 => '2',
            4 => '3',
            5 => '4, 5, 6',
        ];
        $detalhesRegistros = [];

        foreach ($unidades as $k => $unidade)
        {
            /**
             *  Consultar detalhes dos pedidos
             */
            $filtroStatusMaior = '';
            $filtroStatusMenor = '';

            if (isset($filtro[0]) && $filtro[0] == 1)
            {
                $filtroStatusMenor .= '7, ';
            }

            foreach ($filtro as $f)
            {
                if ($f < 3)
                {
                    $filtroStatusMaior .= $arrayStatusFiltro[$f] . ', ';
                }
                else
                {
                    $filtroStatusMenor .= $arrayStatusFiltro[$f] . ', ';
                } // ELSE
            } // FOREACH

            $filtroStatusMenor = trim($filtroStatusMenor, ', ');
            $filtroStatusMaior = trim($filtroStatusMaior, ', ');

            if (!empty($filtroStatusMenor))
            {
                $colunas = [
                    'pedido.data_cad' => '',
                    'prospect.codigo' => '',
                    'prospect.nome_cliente' => '',
                    'prospect.cnpj_cpf' => '',
                    'pedido.codigo as pedidoCodigo' => '',
                    'statusProspect.codigo as statusCodigo' => '',
                    'statusProspect.descricao' => '',
                    'aplicativo.nome as nomeAPP' => '',
                    '(0) adesao' => '',
                    '(0) mensalidade' => '',
                ];

                $joins = "   
                            inner join prospect on prospect.codigo = pedido.codigo_prospect
                            inner join statusProspect on statusProspect.codigo = prospect.codigo_status
                            left join itensPedido on itensPedido.codigo_pedido = pedido.codigo
                            left join aplicativo on aplicativo.token = itensPedido.codigo_produto
                        ";

                $whereDet = "
                            prospect.codigo_unidade in({$unidade['unidadeCodigo']}) and date(pedido.data_alt) between {$periodo} 
                            and pedido.codigo_tipo_pedido in({$tipoPedido}) and prospect.codigo_status in({$filtroStatusMenor})  
                        ";

                $groupByDet = " group by pedido.codigo ";

                $statusConsultaDetalhes = $this->read(null, $colunas, 'pedido', $joins, $whereDet, $groupByDet, " pedido.codigo_status ", null);

                $detalhesRegistros[$unidade['unidadeCodigo']] = $statusConsultaDetalhes;
            } // IF

            if (!empty($filtroStatusMaior))
            {
                $colunas = [
                    'pedidoValidado.dataValidacao' => '',
                    'prospect.codigo' => '',
                    'prospect.nome_cliente' => '',
                    'prospect.cnpj_cpf' => '',
                    'pedido.codigo as pedidoCodigo' => '',
                    'statusProspect.codigo as statusCodigo' => '',
                    'statusProspect.descricao' => '',
                    'aplicativo.nome as nomeAPP' => '',
                    '(select sum(itensPedido.valor_adesao) from itensPedido where codigo_pedido = pedido.codigo) as adesao' => '',
                    '(select sum(itensPedido.valor_mensalidade * itensPedido.qt_licenca) from itensPedido where codigo_pedido = pedido.codigo) as mensalidade' => '',
                ];

                $joins = "
                            inner join prospect on prospect.codigo = pedido.codigo_prospect
                            inner join statusProspect on statusProspect.codigo = prospect.codigo_status
                            inner join pedidoValidado on pedidoValidado.codigoPedido = pedido.codigo and pedidoValidado.tipoValidacao in(1, 3)
                            inner join itensPedido on itensPedido.codigo_pedido = pedido.codigo
                            inner join aplicativo on aplicativo.token = itensPedido.codigo_produto
                        ";

                $whereDet = "
                            prospect.codigo_unidade in({$unidade['unidadeCodigo']}) and date(pedidoValidado.dataValidacao) between {$periodo} 
                            and pedido.codigo_tipo_pedido in({$tipoPedido}) and pedido.codigo_status in({$filtroStatusMaior}) 
                        ";

                $groupByDet = " group by pedido.codigo ";

                $statusConsultaDetalhes = $this->read(null, $colunas, 'pedido', $joins, $whereDet, $groupByDet, " pedido.codigo_status ", null);

                if (is_array($statusConsultaDetalhes) && !empty($statusConsultaDetalhes))
                {
                    if (!array_key_exists($unidade['unidadeCodigo'], $detalhesRegistros))
                    {
                        $detalhesRegistros[$unidade['unidadeCodigo']] = [];
                    }

                    foreach ($statusConsultaDetalhes as $scd)
                    {
                        array_push($detalhesRegistros[$unidade['unidadeCodigo']], $scd);
                    } // FOREACH
                } // IF
            } // IF
        }

        return $detalhesRegistros;
    }

    public function consultaProspectconcorrente($where)
    {
        $lista = $this->Read(
            null,
            array(
                "uni.codigo as codigoUnidade" => "",
                "uni.nome as nomeUnidade" => "",
                "ped.codigo as codigoPedido" => "",
                "sum(itPed.valor_adesao) as adesao" => "",
                "sum(itPed.valor_mensalidade * itPed.qt_licenca) as mensalidade" => "",
                "conc.nome as nomeConcorrente" => "",
                "Count(Distinct pros.codigo) as contPros" => "",

            ),
            'prospect pros',
            'INNER JOIN unidade uni ON uni.codigo = pros.codigo_unidade
             LEFT JOIN pedido ped ON ped.codigo_prospect = pros.codigo
             LEFT JOIN itensPedido itPed ON itPed.codigo_pedido = ped.codigo
             INNER JOIN concorrentes conc ON conc.codigo = pros.codigo_concorrente
             INNER JOIN cidade cd ON cd.codigo = uni.codCidade
             ',
            $where . ' and uni.codigo != 0 ',
            "group by conc.codigo, uni.codigo order by Count(Distinct pros.codigo) DESC",
            null,
            null
        );

        return $lista;
    }

    public function consultaProspectconcorrenteConsolidado($where)
    {
        $lista = $this->Read(
            null,
            array(
                "sum(itPed.valor_adesao) as adesao" => "",
                "sum(itPed.valor_mensalidade * itPed.qt_licenca) as mensalidade" => "",
                "conc.nome as nomeConcorrente" => "",
                "Count(Distinct pros.codigo) as contPros" => "",

            ),
            'prospect pros',
            'INNER JOIN unidade uni ON uni.codigo = pros.codigo_unidade
             LEFT JOIN pedido ped ON ped.codigo_prospect = pros.codigo
             LEFT JOIN itensPedido itPed ON itPed.codigo_pedido = ped.codigo
             INNER JOIN concorrentes conc ON conc.codigo = pros.codigo_concorrente
             INNER JOIN cidade cd ON cd.codigo = uni.codCidade
             ',
            $where . ' and uni.codigo != 0 ',
            "group by conc.codigo order by Count(Distinct pros.codigo) DESC",
            null,
            null
        );

        return $lista;
    }

    public function consultaProspectProduto($where)
    {
        $lista = $this->Read(
            null,
            array(
                "uni.codigo as codigoUnidade" => "",
                "uni.nome as nomeUnidade" => "",
                "ped.codigo as codigoPedido" => "",
                "sum(itPed.valor_adesao) as adesao" => "",
                "sum(itPed.valor_mensalidade * itPed.qt_licenca) as mensalidade" => "",
                "ap.nome as nomeAplicativo" => "",
                "Count(Distinct pros.codigo) as contPros" => "",
                "pros.situacao" => "",

            ),
            'prospect pros',
            'INNER JOIN unidade uni ON uni.codigo = pros.codigo_unidade
             INNER JOIN pedido ped ON ped.codigo_prospect = pros.codigo
             INNER JOIN itensPedido itPed ON itPed.codigo_pedido = ped.codigo
             INNER JOIN aplicativo ap ON ap.token = itPed.codigo_produto
             INNER JOIN cidade cd ON cd.codigo = uni.codCidade
             INNER JOIN statusProspect stp ON stp.codigo = ped.codigo_status
             ',
            $where . ' and uni.codigo != 0 ',
            "group by ap.codigo, uni.codigo, pros.situacao order by ap.codigo ASC, Count(Distinct pros.codigo) DESC",
            null,
            null
        );

        return $lista;
    }

    public function consultaProspectProdutoConsolidado($where)
    {
        $lista = $this->Read(
            null,
            array(
                "sum(itPed.valor_adesao) as adesao" => "",
                "sum(itPed.valor_mensalidade * itPed.qt_licenca) as mensalidade" => "",
                "ap.nome as nomeAplicativo" => "",
                "Count(Distinct pros.codigo) as contPros" => "",
                "pros.situacao" => "",
            ),
            'prospect pros',
            'INNER JOIN unidade uni ON uni.codigo = pros.codigo_unidade
             LEFT JOIN pedido ped ON ped.codigo_prospect = pros.codigo
             LEFT JOIN itensPedido itPed ON itPed.codigo_pedido = ped.codigo
             INNER JOIN aplicativo ap ON ap.token = itPed.codigo_produto
             INNER JOIN cidade cd ON cd.codigo = uni.codCidade
             ',
            $where . ' and uni.codigo != 0 ',
            "group by ap.codigo, pros.situacao order by ap.codigo ASC, Count(Distinct pros.codigo) DESC",
            null,
            null
        );

        return $lista;
    }

    public function selecionarProspectParaValidarEmail($where)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function totalPorEstatus($codigoStatus, $whereConsulta, $anoParam = null)
    {
        $where = " VIEW.status_codigo in({$codigoStatus}) and {$whereConsulta} ";
        if ($anoParam != null)
        {
            $where .= " and year(VIEW.cadastro) = {$anoParam} ";
        }
        return $this->read(
            null,
            [
                'VIEW.status_codigo as codigo' => '',
                'count(VIEW.status_codigo) as total' => '',

                'sum(pedido.valor_previsto) as valor_previsto' => '',
                'sum(pedido.valorPrevistroTreinamento) as valorPrevistroTreinamento' => '',

                'sum(pedido.total_adesao) as total_adesao' => '',
                'sum(pedido.total_mensalidade) as total_mensalidade' => '',

            ],
            'V_LEADS_PROSPECTS as VIEW',
            " INNER JOIN pedido on pedido.codigo_prospect = VIEW.codigo ",
            $where,
            " GROUP BY VIEW.status_codigo ",
            null,
            null
        );
    }

    public function ConsultaProspectValidacaoCampos($codigoProspect, $codigoPedido)
    {
        $colunas = [
            'prospect.codigo_unidade' => '',
            'prospect.codigo_vendedor' => '',
            'prospect.cnpj_cpf' => '',

            'pedido.data_previsao_fechamento' => '',
            'pedido.valor_previsto' => ''
        ];

        $join = "inner join pedido on pedido.codigo_prospect = prospect.codigo";

        $where = " prospect.codigo = {$codigoProspect} AND pedido.codigo = {$codigoPedido} ";

        return $this->consultaProspect(null, $colunas, "prospect", $join, $where, null, null, null);
    }
}
