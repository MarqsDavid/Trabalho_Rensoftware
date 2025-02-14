<?php

class tituloModel extends Model
{

    public $_tabela = "titulos";

    public function consultaTitulo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaTituloControleFinanceiro($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "codigo" => "",
                "codigo_lancamento" => "",
                "codigo_cliente" => "",
                "documento cod_tit" => "",
                "emissao data_emissao" => "",
                "data_vencimento" => "",
                "date(pagamento) pagamento" => "",
                "totalDebito" => "",
                "valor" => "",
                "boleto" => "",
                "plataforma" => "",
                "status" => "",
                "origem_geracao_boleto" => ""
            ],
            'View_controleFinanceiro_titulos',
            $join,
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function comissaoRepresentanteConsolidado($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(
            $top,
            [
                "sum(t.valor) as valorBoletos" => "",
                "t.percentual_comissao_revenda as percentualComissao" => "",
                "t.data_emissao as emissao" => "",
                "sum(t.valor) * t.percentual_comissao_revenda / 100 as valorComissao" => "",

                "un.codigo as codigoRevenda" => "",
                "(select sum(VALORTOTAL) from debitoRepresentante where MONTH(dataemissao) = MONTH(t.data_emissao) and CODI_REPRESENTANTE = codigoRevenda) as debito" => "",
                "(select sum(status) from lotePagamentoRevenda where codigo_revenda = un.codigo and mes_referente = MONTH(t.data_emissao)) as status" => ""
            ],
            'titulos t',
            "inner join cliente cli on t.codigo_cliente = cli.codigo
             inner join unidade un on cli.representante_codigo = un.codigo",
            $where,
            "group by MONTH(t.data_emissao)",
            "t.data_emissao desc",
            $orderby
        );
    }

    public function creditoRevenda($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(
            $top,
            [
                "t.cod_tit as codigoTitulo" => "",
                "t.valor as valorBoletos" => "",
                "t.percentual_comissao_revenda as percentualComissao" => "",
                "t.data_emissao as emissao" => "",
                "t.data_vencimento as vencimento" => "",
                "t.pagamento" => "",
                "sum(t.valor) * t.percentual_comissao_revenda / 100 as valorComissao" => "",

                "un.codigo as codigoRevenda" => "",
                "(select sum(VALORTOTAL) from debitoRepresentante where MONTH(dataemissao) = MONTH(t.data_emissao) and CODI_REPRESENTANTE = codigoRevenda) as debito" => "",

                "cli.nome" => "",
                "cli.cnpjCpf" => ""
            ],
            'titulos t',
            "inner join cliente cli on t.codigo_cliente = cli.codigo
             inner join unidade un on cli.representante_codigo = un.codigo",
            $where,
            "group by t.cod_tit",
            "t.data_emissao desc",
            $orderby
        );
    }

    public function consultaTituloMensalidade($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
