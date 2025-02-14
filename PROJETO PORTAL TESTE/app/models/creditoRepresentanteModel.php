<?php

class creditoRepresentanteModel extends Model
{
    public $_tabela = "creditoRepresentante";

    public function creditosRepresentantes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby, $codigoRevenda)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby, $codigoRevenda);
    }

    public function comissaoRepresentanteConsolidado($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby, $codigoRevenda)
    {
        return $this->Read(
            $top,
            [
                "ref.CODI as codigoReferencia" => "",
                "ref.REF_MES AS mesReferencia" => "",
                "ref.REF_ANO AS anoReferencia" => "",
                "ref.REF_EXTENSO AS mesExtenso" => "",

                "count(t.codigo) as numeroCreditos" => "",
                "sum(t.valor) as valorBoletos" => "",
                "t.percentual_comissao as percentualComissao" => "",
                "t.data_emissao as emissao" => "",
                "sum(t.valor_comissao) as valorComissao" => "",

                "(select count(titulos.codigo) from titulos where codigo_revenda  = {$codigoRevenda} AND date(data_pagamento_comissao) < 1 and titulos.codigo_referencia = ref.CODI) AS qtdComissaoNaoPaga" => "",

                "(select sum(VALORTOTAL) from debitoRepresentante where CODI_REFERENCIA = ref.CODI and CODI_REPRESENTANTE = {$codigoRevenda}) as debito" => ""
            ],
            'REF_REPRESENTANTE ref',
            "left join titulos t on ref.CODI = t.codigo_referencia and t.codigo_revenda = {$codigoRevenda} AND t.pagamento > 0",
            $where,
            "group by ref.CODI having count(t.codigo) > 0 or debito > 0",
            "ref.CODI DESC"
        );
    }

    public function comissaoRepresentanteConsolidado2($where)
    {
        return $this->Read(
            null,
            [
                "ref.codigoReferencia" => "",
                "ref.mesReferencia" => "",
                "ref.anoReferencia" => "",
                "ref.mesExtenso" => "",
                "count(ref.numeroCreditos) numeroCreditos" => "",
                "sum(ref.valorBoletos) as valorBoletos" => "",
                "ref.percentualComissao" => "",
                "ref.emissao" => "",
                "round(sum(ref.valorComissao),2) as valorComissao" => "",
                "ref.codigoRevenda" => "",
                "ref.referencia" => "",
                "ref.tipo" => "",
                "(SELECT SUM(valorBoletos) FROM view_comissaoTitulosRepresentante WHERE referencia = ref.codigoReferencia AND tipo = 1 AND codigoRevenda = ref.codigoRevenda) AS totalBoletosSCE" => "",
                "(SELECT SUM(valorBoletos) FROM view_comissaoTitulosRepresentante WHERE referencia = ref.codigoReferencia AND tipo = 0 AND codigoRevenda = ref.codigoRevenda) AS totalBoletosEasyren" => "",
                "(select count(titulos.codigo) from titulos where codigo_revenda = ref.codigoRevenda AND date(data_pagamento_comissao) < 1 and titulos.codigo_referencia = ref.codigoReferencia) AS qtdComissaoNaoPaga" => "",
                "(select sum(VALORTOTAL) from debitoRepresentante where CODI_REFERENCIA = codigoReferencia and CODI_REPRESENTANTE = ref.codigoRevenda) as debito" => "",
                "(select sum(VALORTOTAL) from creditoRepresentante where CODI_REFERENCIA = codigoReferencia and CODI_REPRESENTANTE = ref.codigoRevenda) as credito" => "",
            ],
            'view_comissaoTitulosRepresentante ref',
            null,
            $where,
            "group by ref.referencia having ( count(ref.numeroCreditos) > 0 or debito > 0 ) ",
            "ref.referencia DESC",
            null
        );
    }

    public function getCreditosRepresentantes($where, $limit)
    {
        return $this->readPaginate(
            $top,
            [
                "cr.CODI" => "",
                "c.nome NOMECLIENTE" => "",
                "u.nome nomeUnidade" => "",
                "cr.CODI_REFERENCIA" => "",
                "cr.VALORTOTAL" => "",
                "DATE_FORMAT(cr.DATA_EMISSAO, '%d/%m/%Y') DATAEMISSAO" => "",
                "DATE_FORMAT(cr.DATA_VENCIMENTO, '%d/%m/%Y') DATAVENCIMENTO" => "",
                "DATE_FORMAT(cr.DATA_PAGAMENTO_COMISSAO, '%d/%m/%Y') DATAPAGAMENTOCOMISSAO" => "",
            ],
            "creditoRepresentante cr",
            "inner join REF_REPRESENTANTE ref on cr.CODI_REFERENCIA = ref.CODI
        inner join unidade u on u.codigo = cr.CODI_REPRESENTANTE
        inner join cliente c on c.codigo = cr.CODI_CLIENTE
       ",
            $where,
            "group by cr.CODI",
            "cr.DATA_EMISSAO desc",
            $limit
        );
    }


    public function creditoRevenda($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "t.codigo_lancamento as codigoTitulo" => "",
                "t.valor as valorBoletos" => "",
                "t.percentual_comissao as percentualComissao" => "",
                "t.data_emissao as emissao" => "",
                "t.data_vencimento as vencimento" => "",
                "t.pagamento as pagamento" => "",
                "t.valor_comissao as valorComissao" => "",

                "un.codigo as codigoRevenda" => "",
                "(select sum(VALORTOTAL) from debitoRepresentante where CODI_REFERENCIA = ref.CODI and CODI_REPRESENTANTE = codigoRevenda) as debito" => "",

                "cli.nome" => "",
                "cli.cnpjCpf" => ""
            ],
            'titulos t',
            "inner join cliente cli on t.codigo_cliente = cli.codigo
             inner join unidade un on t.codigo_revenda = un.codigo
             inner join REF_REPRESENTANTE ref on t.codigo_referencia = ref.CODI",
            $where . ' and t.pagamento > 0',
            "group by t.codigo_lancamento",
            "t.data_emissao desc",
            $orderby
        );
    }

    public function creditoRevenda1($where)
    {
        return $this->Read(null, null, 'View_creditoRevenda t', null, $where . ' and t.pagamento > 0', "group by t.codigoTitulo", "t.emissao desc", null);
    }

    public function resumoFinanceiro($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby, $codigoReferencia)
    {
        return $this->Read(
            $top,
            [
                "un.codigo AS codigoRevenda" => "",
                "un.nome AS nomeRevenda" => "",
                "un.cnpjCpf AS cnpjRevenda" => "",
                "(select sum(VALORTOTAL) from debitoRepresentante where CODI_REFERENCIA = {$codigoReferencia} and CODI_REPRESENTANTE = codigoRevenda) as debito" => "",
                "sum(t.valor) as valorBoletos" => "",
                "sum(t.valor_comissao) as valorComissao" => "",

                "cd.nome AS nomeCidadeUnidade" => "",
                "est.sigla    AS siglaUfUnidade" => ""
            ],
            'unidade un',
            "
        INNER JOIN cidade cd ON cd.codigo = un.codCidade
        INNER JOIN uf est ON est.codigo     = cd.codigo_uf
        INNER JOIN titulos t on t.codigo_revenda = un.codigo
        ",
            "un.status = 1 and un.codigo != 0 and t.codigo_referencia = {$codigoReferencia} and t.pagamento > 0",
            'group by un.codigo',
            "un.nome asc",
            $orderby
        );
    }

    public function resumoFinanceiro1($where)
    {
        return $this->Read(
            null,
            [
                "vrf.codigoReferencia" => "",
                "vrf.codigoRevenda" => "",
                "vrf.nomeRevenda" => "",
                "vrf.cnpjRevenda" => "",
                "vrf.nomeCidadeUnidade" => "",
                "vrf.siglaUfUnidade" => "",
                "sum(vrf.valorBoletos) valorBoletos" => "",
                "(SELECT SUM(valorBoletos) FROM view_comissaoTitulosRepresentante WHERE tipo = 1 AND referencia = vrf.codigoReferencia AND codigoRevenda = vrf.codigoRevenda) AS totalBoletosSCE" => "", // Thiago Barros - 15/02/2021
                "(SELECT SUM(valorComissaoSCE) FROM view_comissaoTitulosRepresentante WHERE tipo = 1 AND referencia = vrf.codigoReferencia AND codigoRevenda = vrf.codigoRevenda) AS valorComissaoSCE" => "",
                "(SELECT SUM(valorBoletos) FROM view_comissaoTitulosRepresentante WHERE tipo = 0 AND referencia = vrf.codigoReferencia AND codigoRevenda = vrf.codigoRevenda) AS totalBoletosEasyren" => "", // Thiago Barros - 15/02/2021
                "(SELECT SUM(valorComissaoEasyRen) FROM view_comissaoTitulosRepresentante WHERE tipo = 0 AND referencia = vrf.codigoReferencia AND codigoRevenda = vrf.codigoRevenda) AS valorComissaoEasyRen" => "",
                "(select sum(VALORTOTAL) from debitoRepresentante where CODI_REFERENCIA = vrf.codigoReferencia and CODI_REPRESENTANTE = vrf.codigoRevenda) as debito" => "", // Thiago Barros - 17/03/2020 - Foi removido o campo and "vrf.tipo = 0" que estava fazendo filtro no where, porém ocasionava erro no relatorio pois não exite o campo "tipo" na tabela.
                "sum(vrf.valorComissao) valorComissao" => "",
            ],
            'view_resumoFinanceiro vrf',
            null,
            $where,
            "group by vrf.codigoRevenda",
            "vrf.nomeRevenda asc",
            null
        );
    }

    public function getReferencia($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, 'REF_REPRESENTANTE', $join, $where, $and, $limit, $orderby);
    }

    public function totalCreditos($where)
    {
        return $this->read(
            null,
            [
                "CODI_REPRESENTANTE as unidade" => '',
                "sum(VALORTOTAL) as total" => '',
            ],
            ' creditoRepresentante ',
            null,
            $where,
            " GROUP BY creditoRepresentante.CODI_REPRESENTANTE ",
            null,
            null
        );
    }

    public function getCredito($where)
    {
        return $this->Read(
            null,
            [
                "creditoRepresentante.CODI codigo" => "",
                "c.nome nomeCliente" => "",
                "date_format(creditoRepresentante.DATA_EMISSAO,'%d/%m/%Y') dataEmissao" => "",
                "date_format(creditoRepresentante.DATA_VENCIMENTO,'%d/%m/%Y') dataVencimento" => "",
                "creditoRepresentante.VALORTOTAL valorTotal" => "",
            ],
            null,
            "
                inner join REF_REPRESENTANTE ref on ref.CODI = creditoRepresentante.CODI_REFERENCIA
                inner join cliente c on c.codigo = creditoRepresentante.CODI_CLIENTE
            ",
            $where,
            null,
            "creditoRepresentante.CODI DESC",
            null
        );
    }

    public function creditoRelatorio($where)
    {
        return $this->Read(
            null,
            [
                "creditoRepresentante.CODI" => "",
                "c.nome cliente" => "",
                "u.nome revenda" => "",
                "ref.CODI as referencia" => "",
                "date_format(creditoRepresentante.DATA_EMISSAO, '%d/%m/%Y') emissao" => "",
                "date_format(creditoRepresentante.DATA_VENCIMENTO, '%d/%m/%Y') vencimento" => "",
                "date_format(creditoRepresentante.DATA_PAGAMENTO_COMISSAO, '%d/%m/%Y') pagamento" => "",
                "creditoRepresentante.valorTotal" => "",
            ],
            null,
            "
                INNER JOIN REF_REPRESENTANTE ref ON ref.CODI = creditoRepresentante.CODI_REFERENCIA
                INNER JOIN cliente c ON c.codigo = creditoRepresentante.CODI_CLIENTE
                INNER JOIN unidade u ON u.codigo = creditoRepresentante.CODI_REPRESENTANTE
            ",
            $where,
            null,
            "creditoRepresentante.DATA_EMISSAO, creditoRepresentante.CODI DESC",
            null
        );
    }
}
