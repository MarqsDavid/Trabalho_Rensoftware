<?php

class pedidoModel extends Model
{
    public $_tabela = "pedido";

    public function consultaPedidoAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function ultimoPedido($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "pedido.codigo" => "",
                "pedido.codigo_status" => "",
                "prospect.codigo AS codigoProspect" => ""
            ),
            $tabela,
            "INNER JOIN prospect ON prospect.codigo = pedido.codigo_prospect",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaPedido($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "pedido.codigo" => "",
                "pedido.data_cad" => "",
                "pedido.data_vencimento" => "",
                "pedido.codigo_status" => "",
                "pedido.status" => "",
                "pedido.valor_faturado_revenda" => "",
                "pedido.status_faturamento_revenda" => "",
                "prospect.codigo AS codigoProspect" => "",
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
                "statusProspect.codigo AS codigoStatusProspect" => "",
                "statusProspect.descricao AS descricaoStatusProspect" => "",
                "statusProspect.cor" => "",
                "planoPagamento.codigo AS codigoPlanoPagamento" => "",
                "planoPagamento.descricao" => "",
                "unidade.codigo   AS codigoUnidade" => "",
                "unidade.nome     AS nomeUnidade" => "",
                "funcionario.codigo AS codigoFuncionario" => "",
                "funcionario.nome AS nomeFuncionario" => "",
                "usuario.codigo AS codigoUsuario" => "",
                "cidade.codigo AS codigoCidade" => "",
                "cidade.nome AS nomeCidade" => "",
                "uf.codigo   AS   codUf" => "",
                "uf.sigla    AS   uf" => "",
                "pedidoValidado.dataValidacao" => "",
                "pedidoValidado.tipoValidacao" => ""
            ),
            $tabela,
            "INNER JOIN prospect            ON prospect.codigo              = pedido.codigo_prospect
            INNER JOIN statusProspect      ON statusProspect.codigo        = pedido.codigo_status
            INNER JOIN planoPagamento      ON planoPagamento.codigo        = pedido.codigo_plano_pagamento
            INNER JOIN unidade             ON unidade.codigo               = prospect.codigo_unidade
            INNER JOIN funcionario         ON funcionario.codigo           = prospect.codigo_vendedor
            INNER JOIN usuario             ON usuario.codigo_funcionario   = funcionario.codigo
            INNER JOIN cidade              ON cidade.codigo                = prospect.cidade_codigo
            INNER JOIN uf                  ON uf.codigo                    = cidade.codigo_uf
            INNER JOIN eventoProspect      ON eventoProspect.codigo_pedido = pedido.codigo
            LEFT OUTER JOIN pedidoValidado ON pedidoValidado.codigoPedido = pedido.codigo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaPedidoComissao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "prospect.codigo AS codigoProspect" => "",
                "parceiro.codigo AS parceiroCodigo" => "",
                "pedido.codigo as pedidoCodigo" => "",
                "pedido.valor_faturado_revenda AS valorPedido" => "",
                "parceiro.percentualComicao as percentualComissao" => "",
            ),
            $tabela,
            "INNER JOIN prospect ON prospect.codigo = pedido.codigo_prospect
                INNER JOIN parceiro ON prospect.codigo_entidade_indicador = parceiro.codigo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaRegistroProspeccao($where)
    {
        return $this->consultaPedidoAll(
            null,
            [
                "unidade.codigo codigoUnidade" => "",
                "unidade.nome nomeUnidade" => "",

                "funcionario.codigo codigoConsultor" => "",
                "funcionario.nome nomeConsultor" => "",

                "prospect.nome_cliente cliente" => "",
                "prospect.cnpj_cpf" => "",

                "statusProspect.codigo statusCodigo" => "",
                "statusProspect.descricao statusnome" => "",

                "pedido.codigo codigoPedido" => "",
                "pedido.data_cad dataPedido" => "",
                "pedido.valor_previsto valorPrevistoPedido" => "",
                "pedido.data_previsao_fechamento dataPrevistoFechamentoPedido" => "",
            ],
            null,
            "
                INNER JOIN prospect ON pedido.codigo_prospect = prospect.codigo
                INNER JOIN statusProspect ON statusProspect.codigo = prospect.codigo_status
                INNER JOIN funcionario on funcionario.codigo = prospect.codigo_vendedor
                INNER JOIN unidade on unidade.codigo = prospect.codigo_unidade
            ",
            $where,
            " GROUP BY unidade.codigo, funcionario.codigo, pedido.codigo ",
            null,
            null,
            ' unidade.codigo, funcionario.codigo, pedido.codigo DESC '
        );
    }

    public function ClientesAguardandoConfirmacaoCOntrato($where, $limit = 25)
    {
        return $this->readPaginate(
            null,
            [
                "unidade.codigo codigoUnidade" => "",
                "unidade.nome nomeUnidade" => "",

                "funcionario.codigo codigoConsultor" => "",
                "funcionario.nome nomeConsultor" => "",

                "cliente.codigo codigo_cliente" => "",
                "cliente.nome cliente" => "",
                "cliente.cnpjCpf cnpj_cpf" => "",

                "prospect.codigo codigoCliente" => "",

                "statusProspect.codigo statusCodigo" => "",
                "statusProspect.descricao statusnome" => "",

                "pedido.codigo codigoPedido" => "",
                "pedido.codigo_status statusPedido" => "",
            ],
            null,
            "
                INNER JOIN prospect ON prospect.codigo = pedido.codigo_prospect
                INNER JOIN cliente ON cliente.codigo_cliente_web = prospect.codigo
                INNER JOIN assinaturaDigitalCliente ON assinaturaDigitalCliente.codigo_pedigo = pedido.codigo AND cliente.codigo = assinaturaDigitalCliente.codigo_cliente
                INNER JOIN statusProspect ON statusProspect.codigo = pedido.codigo_status
                INNER JOIN funcionario on funcionario.codigo = prospect.codigo_vendedor
                INNER JOIN unidade on unidade.codigo = prospect.codigo_unidade
            ",
            $where,
            " GROUP BY unidade.codigo, funcionario.codigo, pedido.codigo ",
            " unidade.codigo, funcionario.codigo, pedido.codigo DESC ",
            25
        );
    }

    public function ClientesAguardandoFaturamentoEasyren($where, $limit = 25)
    {
        return $this->readPaginate(
            null,
            [
                "unidade.codigo codigoUnidade" => "",
                "unidade.nome nomeUnidade" => "",

                "funcionario.codigo codigoConsultor" => "",
                "funcionario.nome nomeConsultor" => "",

                "prospect.codigo codigoCliente" => "",
                "prospect.codigo codigo_cliente_web" => "",
                "prospect.nome_cliente cliente" => "",
                "prospect.cnpj_cpf" => "",

                "statusProspect.codigo statusCodigo" => "",
                "statusProspect.descricao statusnome" => "",

                "pedido.codigo codigoPedido" => "",
                "pedido.codigo_status statusPedido" => "",
                "date_format(pedido.data_cad,'%d/%m/%Y') dataCadastro" => "",
            ],
            null,
            "
                INNER JOIN prospect ON pedido.codigo_prospect = prospect.codigo
                INNER JOIN statusProspect ON statusProspect.codigo = prospect.codigo_status
                INNER JOIN funcionario on funcionario.codigo = prospect.codigo_vendedor
                INNER JOIN unidade on unidade.codigo = prospect.codigo_unidade
            ",
            $where,
            " GROUP BY unidade.codigo, funcionario.codigo, pedido.codigo ",
            " unidade.codigo, funcionario.codigo, pedido.codigo DESC ",
            $limit
        );
    }

    public function TotalClientesAguardandoFaturamentoEasyren($where)
    {
        return $this->read(
            null,
            [
                "count(pedido.codigo) as total" => "",
            ],
            null,
            "
                INNER JOIN prospect ON pedido.codigo_prospect = prospect.codigo
                INNER JOIN statusProspect ON statusProspect.codigo = prospect.codigo_status
                INNER JOIN unidade on unidade.codigo = prospect.codigo_unidade
                INNER JOIN funcionario on funcionario.codigo = prospect.codigo_vendedor
            ",
            $where,
            " GROUP BY unidade.codigo, funcionario.codigo, pedido.codigo ",
            " unidade.codigo, funcionario.codigo, pedido.codigo DESC "
        );
    }

    public function TotalClientesAguardandoConfirmacaoCOntrato($where)
    {
        return $this->read(
            null,
            [
                "count(pedido.codigo) as total" => "",
            ],
            null,
            "
                INNER JOIN prospect ON prospect.codigo = pedido.codigo_prospect
                INNER JOIN cliente ON cliente.codigo_cliente_web = prospect.codigo
                INNER JOIN assinaturaDigitalCliente ON assinaturaDigitalCliente.codigo_pedigo = pedido.codigo AND cliente.codigo = assinaturaDigitalCliente.codigo_cliente
                INNER JOIN statusProspect ON statusProspect.codigo = pedido.codigo_status
                INNER JOIN funcionario on funcionario.codigo = prospect.codigo_vendedor
                INNER JOIN unidade on unidade.codigo = prospect.codigo_unidade
            ",
            $where,
            " GROUP BY unidade.codigo, funcionario.codigo, pedido.codigo ",
            " unidade.codigo, funcionario.codigo, pedido.codigo DESC ",
            null
        );
    }

    public function listaRelatorioVendaFaturada($where)
    {
        return $this->read(
            null,
            [
                "pedido.codigo" => "",
                "pedido.total_adesao" => "",
                "pedido.total_mensalidade" => "",
                "pedido.geracaoCadastroCliente" => "",

                "cliente.codigo as clienteCodigo" => "",
                "cliente.nome as clienteNome" => "",
                "cliente.cnpjCpf as clienteCnpjCpf" => "",

                "funcionario.codigo as funcionarioCodigo" => "",
                "funcionario.nome as funcionarioNome" => ""
            ],
            null,
            "
                INNER JOIN prospect ON prospect.codigo = pedido.codigo_prospect
                INNER JOIN funcionario ON funcionario.codigo = prospect.codigo_vendedor
                INNER JOIN cliente ON cliente.codigo_cliente_web = prospect.codigo
                INNER JOIN unidade ON unidade.codigo = cliente.representante_codigo
            ",
            $where,
            " GROUP BY pedido.codigo ",
            " funcionario.codigo ASC, pedido.geracaoCadastroCliente ASC ",
            null
        );
    }
}
