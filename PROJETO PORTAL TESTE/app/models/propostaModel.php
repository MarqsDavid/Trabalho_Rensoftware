<?php

class propostaModel extends Model
{
    public $_tabela = "pedido";

    public function consultaPedido($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaProposta($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "pedido.codigo" => "",
                "pedido.data_cad" => "",
                "pedido.data_vencimento" => "",
                "pedido.status" => "",
                "pedido.codigo_status" => "",
                "pedido.codigo_percepcao" => "",
                "pedido.codigo_tipo_pedido" => "",
                "pedido.data_primeira_mensalidade" => "",
                "pedido.horasTreinamentoDiario" => "",
                "pedido.horasTreinamentoTotal" => "",
                "pedido.valor_faturado_revenda" => "",
                "pedido.status_faturamento_revenda" => "",
                "pedido.diaVencimentoMensalidade" => "",
                "pedido.pedidoEasyRen" => "",
                "pedido.data_previsao_fechamento" => "",

                "prospect.codigo AS codigoProspect" => "",
                "prospect.nome_cliente" => "",
                "prospect.tipo_pessoa" => "",
                "prospect.nome_cliente_razao" => "",
                "prospect.fone AS foneCliente" => "",
                "prospect.cnpj_cpf AS cnpjCpfCliente" => "",
                "prospect.tipo_pessoa AS tipoPessoaCliente" => "",
                "prospect.inscricao_estadual AS ieCliente" => "",
                "prospect.inscricao_mul AS iMulCliente" => "",
                "prospect.inscricao_rural AS iRuralCliente" => "",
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
                "prospect.nome_contador_temp" => "",
                "prospect.codigo_ramo_atividade AS codigoRamoAtividade" => "",
                "prospect.codigo_entidade_indicador" => "",
                "prospect.tipo_entidade_indicador" => "",
                "prospect.regime_tributario" => "",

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

                "statusProspect.codigo AS codigoStatusProspect" => "",
                "statusProspect.descricao AS descricaoStatusProspect" => "",
                "statusProspect.cor" => "",

                "tipoPedido.nome AS nomeTipoPedido" => "",

                "planoPagamento.codigo AS codigoPlanoPagamento" => "",
                "planoPagamento.descricao" => "",

                "unidade.codigo   AS codigoUnidade" => "",
                "unidade.nome     AS nomeUnidade" => "",

                "funcionario.codigo AS codigoFuncionario" => "",
                "funcionario.nome AS nomeFuncionario" => "",
                "funcionario.email AS emailFuncionario" => "",
                "funcionario.fone AS foneFuncionario" => "",
                "funcionario.celular AS celularFuncionario" => "",

                "usuario.codigo AS codigoUsuario" => "",
                "usuario.tipo_usuario AS tipoUsuario" => "",
                "usuario.tipo_entidade AS tipoEntidade" => "",

                "cidade.codigo AS codigoCidade" => "",
                "cidade.nome AS   cidade" => "",

                "uf.codigo   AS   codUf" => "",
                "uf.sigla    AS   uf" => ""
            ),
            $tabela,
            "INNER JOIN prospect            ON prospect.codigo            = pedido.codigo_prospect
        	 INNER JOIN responsavelProspect ON responsavelProspect.codigo = prospect.codigo_responsavel
             INNER JOIN statusProspect      ON statusProspect.codigo      = pedido.codigo_status
             INNER JOIN tipoPedido          ON tipoPedido.codigo          = pedido.codigo_tipo_pedido
             INNER JOIN planoPagamento      ON planoPagamento.codigo      = pedido.codigo_plano_pagamento
             INNER JOIN unidade             ON unidade.codigo             = prospect.codigo_unidade
        	 INNER JOIN funcionario         ON funcionario.codigo         = prospect.codigo_vendedor
             INNER JOIN usuario             ON usuario.codigo_funcionario   = funcionario.codigo
             INNER JOIN cidade              ON cidade.codigo              = prospect.cidade_codigo
             INNER JOIN uf                  ON uf.codigo                  = cidade.codigo_uf",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaPropostaImprimir($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "pedido.codigo" => "",
                "pedido.data_cad" => "",
                "pedido.data_vencimento" => "",
                "pedido.status" => "",
                "pedido.total_adesao" => "",
                "pedido.total_mensalidade" => "",
                "pedido.data_primeira_mensalidade" => "",
                "pedido.horasTreinamentoDiario" => "",
                "pedido.horasTreinamentoTotal" => "",
                "pedido.valor_faturado_revenda" => "",
                "pedido.pedidoEasyRen" => "",

                "prospect.codigo AS codigoProspect" => "",
                "prospect.nome_cliente" => "",
                "prospect.tipo_pessoa" => "",
                "prospect.nome_cliente_razao" => "",
                "prospect.fone AS foneCliente" => "",
                "prospect.cnpj_cpf AS cnpjCpfCliente" => "",
                "prospect.tipo_pessoa AS tipoPessoaCliente" => "",
                "prospect.inscricao_estadual AS ieCliente" => "",
                "prospect.inscricao_mul AS imCliente" => "",
                "prospect.inscricao_rural AS irCliente" => "",
                "prospect.endereco AS enderecoCliente" => "",
                "prospect.numero AS numeroCliente" => "",
                "prospect.cep AS cepCliente" => "",
                "prospect.bairro AS bairroCliente" => "",
                "prospect.fax AS faxCliente" => "",
                "prospect.email AS emailCliente" => "",
                "prospect.site AS siteCliente" => "",
                "prospect.observacao AS observacaoCliente" => "",
                "prospect.codigo_ramo_atividade" => "",
                "prospect.codigo_status AS codigoStatus" => "",
                "prospect.codigo_concorrente" => "",
                "prospect.codigo_entidade_indicador" => "",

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

                "statusProspect.codigo AS codigoStatusProspect" => "",
                "statusProspect.descricao AS descricaoStatusProspect" => "",
                "statusProspect.cor" => "",

                "tipoPedido.nome AS nomeTipoPedido" => "",

                "planoPagamento.codigo AS codigoPlanoPagamento" => "",
                "planoPagamento.descricao AS planoPagamento" => "",

                "unidade.codigo   AS codigoUnidade" => "",
                "unidade.nome     AS nomeUnidade" => "",
                "unidade.codCidade AS codCidadeUnidade" => "",

                "funcionario.codigo AS codigoFuncionario" => "",
                "funcionario.nome AS nomeFuncionario" => "",
                "funcionario.email AS emailFuncionario" => "",
                "funcionario.fone AS foneFuncionario" => "",
                "funcionario.celular AS celularFuncionario" => "",

                "usuario.codigo AS codigoUsuario" => "",

                "cidade.codigo AS codigoCidade" => "",
                "cidade.nome AS nomeCidade" => "",

                "uf.codigo   AS   codUf" => "",
                "uf.sigla    AS   uf" => "",

                "itensPedido.codigo_produto" => "",
                "itensPedido.dia_vencimento AS diaVencimento" => "",
                "itensPedido.qt_licenca     AS qtdLicenca" => "",
                "itensPedido.valor_adesao   AS valorAdesao" => "",
                "itensPedido.total_adesao   AS totalAdesao" => "",
                "itensPedido.valor_mensalidade AS valorMensalidade" => "",
                "itensPedido.total_mensalidade AS totalMensalidade" => "",
                "itensPedido.status AS statusItem" => "",

                "aplicativo.nome            AS nomeAplicativo" => "",
                "aplicativo.observacao      AS observacaoAplicativo" => "",
                "aplicativo.imagem          AS imagemAplicativo" => "",

                "concorrentes.nome          AS concorrente" => "",
                "contabilidade.nome         AS nomeContabilidade" => "",

                "cargo.nome                 AS cargo" => "",

                "ramoAtividade.nome         AS ramoAtividade" => "",

                "cliente.codigo             AS clienteCodigo" => ""
            ),
            $tabela,
            "
                INNER JOIN prospect            ON prospect.codigo            = pedido.codigo_prospect
                INNER JOIN responsavelProspect ON responsavelProspect.codigo = prospect.codigo_responsavel
                INNER JOIN statusProspect      ON statusProspect.codigo      = pedido.codigo_status
                INNER JOIN planoPagamento      ON planoPagamento.codigo      = pedido.codigo_plano_pagamento
                INNER JOIN unidade             ON unidade.codigo             = prospect.codigo_unidade
                INNER JOIN funcionario         ON funcionario.codigo         = prospect.codigo_vendedor
                INNER JOIN usuario             ON usuario.codigo_funcionario = funcionario.codigo
                INNER JOIN cidade              ON cidade.codigo              = prospect.cidade_codigo
                INNER JOIN uf                  ON uf.codigo                  = cidade.codigo_uf
                INNER JOIN itensPedido         ON pedido.codigo              = itensPedido.codigo_pedido
                INNER JOIN aplicativo          ON aplicativo.token           = itensPedido.codigo_produto
                INNER JOIN concorrentes        ON concorrentes.codigo        = prospect.codigo_concorrente
                INNER JOIN contabilidade       ON contabilidade.codigo       = prospect.codigo_contabilidade
                INNER JOIN cargo               ON cargo.codigo               = funcionario.codigo_cargo
                INNER JOIN ramoAtividade       ON ramoAtividade.codigo       = prospect.codigo_ramo_atividade
                LEFT JOIN tipoPedido           ON tipoPedido.codigo          = pedido.codigo_tipo_pedido
                LEFT JOIN cliente              ON cliente.codigo_cliente_web = prospect.codigo
            ",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaPropostaImprimirContrato($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "pedido.codigo AS codPedido" => "",
                "pedido.data_cad" => "",
                "pedido.data_vencimento" => "",
                "pedido.status" => "",

                "prospect.codigo AS codigoProspect" => "",
                "prospect.nome_cliente AS nomeCliente" => "",
                "prospect.nome_cliente_razao" => "",
                "prospect.cnpj_cpf AS cnpjCpfCliente" => "",
                "prospect.inscricao_estadual AS ieCliente" => "",
                "prospect.endereco AS enderecoCliente" => "",
                "prospect.numero AS numeroCliente" => "",
                "prospect.bairro AS bairroCliente" => "",

                "responsavelProspect.codigo AS codigoResponsavelEmpresa" => "",
                "responsavelProspect.nome_responsavel AS nomeResponsavelEmpresa" => "",
                "responsavelProspect.rg_responsavel AS rgResponsavelEmpresa" => "",
                "responsavelProspect.cpf_responsavel AS cpfResponsavelEmpresa" => "",

                "unidade.codigo   AS codigoUnidade" => "",
                "unidade.nome     AS nomeUnidade" => "",
                "unidade.codCidade AS codCidadeUnidade" => "",

                "cidade.codigo AS codigoCidade" => "",
                "cidade.nome AS nomeCidade" => "",

                "uf.codigo   AS   codUf" => "",
                "uf.sigla    AS   uf" => ""
            ),
            $tabela,
            "INNER JOIN prospect            ON prospect.codigo            = pedido.codigo_prospect
             INNER JOIN responsavelProspect ON responsavelProspect.codigo = prospect.codigo_responsavel
             INNER JOIN unidade             ON unidade.codigo             = prospect.codigo_unidade
             INNER JOIN cidade              ON cidade.codigo              = prospect.cidade_codigo
             INNER JOIN uf                  ON uf.codigo                  = cidade.codigo_uf
             ",
            $where,
            $and,
            $limit,
            $orderby
        );
    }
}
