<?php

class lancamentoCaixaGestorModel extends Model
{
    public $_tabela = "lancamentoCaixa";

    public function getLancamentoCaixa($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top,
            [
                "lancamentoCaixa.codigo" => "",
                "c.codigo codigoCaixa" => "",
                "c.numero nomeCaixa" => "",
                "c.nome descricaoCaixa" => "",
                "date(lancamentoCaixa.data_cad) dataLanc" => "",
                "d.nome despesaReceita" => "",
                "f.descricao formaPagamento" => "",
                "lancamentoCaixa.valor Valor" => "",
                "lancamentoCaixa.historico Historico" => "",
            ]
            , $tabela,
            "
		INNER JOIN formaPagamento f ON f.codigo  = lancamentoCaixa.codigo_formaPagamento
        INNER JOIN despesaReceita d ON d.codigo  = lancamentoCaixa.codigo_depesaReceita
        INNER JOIN caixa c ON c.codigo           = lancamentoCaixa.codigo_caixa
        INNER JOIN aberturaCaixa ac ON ac.codigo = lancamentoCaixa.codigo_aberturaCaixa
		",
            $where, $and, $limit, $orderby);
    }

    public function getCaixaEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getFormaPagamentoContasPagar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, "status = 1", $and, $limit, $orderby);
    }

    public function getDespesaReceita($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getCaixa($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela,
            "inner join caixa c on c.codigo = ac.codigo_caixa"
            , $where, $and, $limit, $orderby);
    }

    // Este é relatorio de lancamento caixa
    // controller: lancamentoCaixa
    // action: FiltrarHistoricoLancamentoCaixa
    public function relatorioLancamentoCaixa($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read($top,
            [
                "c.nome caixa" => "",
                "d.nome despesaReceita" => "",
                "f.descricao formaPagamento" => "",
                "date(lancamentoCaixa.data_cad) data" => "",
                "time(lancamentoCaixa.data_cad) hora" => "",
                "lancamentoCaixa.valor" => "",
                "d.tipo creditoDebito" => "",
            ]
            , $tabela,
            "
		LEFT JOIN caixa c on c.codigo = lancamentoCaixa.codigo_caixa
		LEFT JOIN despesaReceita d on d.codigo = lancamentoCaixa.codigo_depesaReceita
		LEFT JOIN formaPagamento f on f.codigo = lancamentoCaixa.codigo_formaPagamento"
            , $where, $and, "lancamentoCaixa.codigo desc", $limit);
    }

}