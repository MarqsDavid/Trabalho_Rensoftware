<?php

class adendoModel extends Model
{
    public $_tabela = "adendo";

    public function consultaAdendo($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

    public function consultaAdendoTipo($where)
    {
        $lista = $this->Read(
            null,
            array(
                "aden.codigo as codigoAdendo" => "",
                "uni.codigo as codigoUnidade" => "",
                "uni.nome as nomeUnidade" => "",
                "tipAden.codigo as codigoTipoAdendo" => "",
                "tipAden.descricao as descricaoTipoAdendo" => "",
                "sum(itAden.valor_adesao) as adesao" => "",
                /*"sum(itAden.valor_mensalidade * itAden.qt_licenca) as mensalidade"  => "",*/
                "sum(itAden.valor_mensalidade) as mensalidade" => "",
            ),
            'adendo aden',
            'INNER JOIN cliente cli ON cli.codigo = aden.codigo_cliente
             INNER JOIN unidade uni ON uni.codigo = cli.representante_codigo
             INNER JOIN tipoAdendo tipAden ON tipAden.codigo = aden.codigo_tipo_adendo
             INNER JOIN itensAdendo itAden ON itAden.codigo_adendo = aden.codigo',
            $where . " AND aden.status_adendo = 2 AND itAden.item_novo_antigo = 2",
            "group by tipAden.descricao, uni.codigo",
            null,
            null
        );

        return $lista;
    }

    public function ListaRegistroParaRelatorio($where)
    {
        return $this->read(
            null,
            [
                "cliente.codigo as codigoCliente" => "",
                "cliente.nome" => "",
                "cliente.cnpjCpf" => "",
                "cliente.cidade_codigo" => "",
                "CAST(cliente.ativo AS unsigned int) as ativo" => "",
                "cliente.token" => "",

                "unidade.codigo   AS codigoRevenda" => "",
                "unidade.nome   AS nomeRevenda" => "",

                "funcionario.codigo AS codigoFuncionario" => "",
                "funcionario.nome AS nomeFuncionario" => "",

                "cidade.nome AS nomeCidadecliente" => "",
                "uf.codigo   AS codigoUfcliente" => "",
                "uf.sigla    AS siglaUfcliente" => "",

                "adendo.codigo  AS codigoAdendo" => "",
                "adendo.data_cad  AS dataAdendo" => "",
                "adendo.status_adendo" => "",
                "adendo.status_sinc_scein" => "",
                "adendo.valor_faturado_revenda" => "",
                "adendo.status_faturamento_revenda" => "",
                "(select sum(valor_adesao) from itensAdendo where codigo_adendo = adendo.codigo limit 1) adendoAdesao" => "",
                "adendo.MensalidadeAntesAdendo" => "",
                "adendo.MensalidadeAposAdendo" => "",
                "(select count(1) from itensAdendo where qt_licenca > 0 and item_novo_antigo = 2 and codigo_adendo = adendo.codigo group by codigo_adendo limit 1) quantidadeItensNovos" => "",
                "(select count(1) from itensAdendo where qt_licenca > 0 and item_novo_antigo = 1 and codigo_adendo = adendo.codigo group by codigo_adendo limit 1) quantidadeItensAntigos" => "",

                "tipoAdendo.codigo as codigoTipoAdendo" => "",
                "tipoAdendo.descricao as descricaoTipoAdendo" => "",
            ],
            null,
            "
                INNER JOIN cliente ON cliente.codigo = adendo.codigo_cliente
                INNER JOIN unidade ON unidade.codigo = cliente.representante_codigo
                INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
                INNER JOIN uf     ON uf.codigo     = cidade.codigo_uf
                INNER JOIN tipoAdendo ON tipoAdendo.codigo = adendo.codigo_tipo_adendo
                LEFT JOIN funcionario ON funcionario.codigo = adendo.CodigoConsultor
             ",
            $where,
            " GROUP BY unidade.codigo, adendo.codigo ",
            " unidade.codigo ASC ",
            null
        );
    }

    public function listaDadosAdendo($where)
    {
        return $this->read(
            null,
            [
                "cliente.codigo as clienteCodigo" => "",
                "cliente.tipo_pessoa as tipo_pessoa" => "",
                "cliente.nome as nome_cliente" => "",
                "cliente.razao as nome_cliente_razao" => "",
                "cliente.cnpjCpf as cnpjCpfCliente" => "",
                "cliente.endereco as enderecoCliente" => "",
                "cliente.bairro as bairroCliente" => "",
                "cliente.numeroEndereco as numeroCliente" => "",

                "responsavelCliente.nome  AS nomeResponsavelEmpresa" => "",
                "responsavelCliente.fone AS foneResponsavelEmpresa" => "",
                "responsavelCliente.celular AS celularResponsavelEmpresa" => "",
                "responsavelCliente.email AS emailResponsavelEmpresa" => "",

                "cidade.codigo AS codigoCidade" => "",
                "cidade.nome AS nomeCidade" => "",

                "uf.codigo AS codigoUf" => "",
                "uf.sigla AS uf" => "",

                "aplicativo.codigo AS codigoAplicativo" => "",
                "aplicativo.nome AS nomeAplicativo" => "",

                "itensAdendo.qt_licenca AS qtdLicenca" => "",
                "itensAdendo.item_novo_antigo AS tipoItemNovoAntigo" => "",

                "adendo.observacao AS observacao" => ""
            ],
            null,
            "
                INNER JOIN cliente ON cliente.codigo = adendo.codigo_cliente
                INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
                LEFT JOIN responsavelCliente ON (responsavelCliente.codigo_cliente = cliente.codigo AND responsavelCliente.status = 1)
                LEFT JOIN itensAdendo ON (itensAdendo.codigo_adendo = adendo.codigo AND itensAdendo.qt_licenca > 0)
                LEFT JOIN aplicativo ON itensAdendo.token_produto = aplicativo.token
             ",
            $where,
            null,
            null,
            null
        );
    }
}
