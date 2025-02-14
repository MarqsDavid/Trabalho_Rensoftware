<?php

class planoPagamentoPersonalizadoModel extends Model
{
    public $_tabela = "planoPagamentoPersonalizado";

    public function consultaplanoPagamentoPersonalizado($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(

                "planoPagamentoPersonalizado.codigo AS CodigoPlanPer" => "",
                "planoPagamentoPersonalizado.codigo_pedido" => "",
                "planoPagamentoPersonalizado.numero_parcela" => "",
                "planoPagamentoPersonalizado.codigo_forma_pagamento" => "",
                "planoPagamentoPersonalizado.data_vencimento" => "",
                "planoPagamentoPersonalizado.valor" => "",
                "planoPagamentoPersonalizado.status" => "",

                "formaPagamento.descricao AS descricaoFormaPagamento" => ""
            ),
            $tabela,
            "INNER JOIN formaPagamento on formaPagamento.codigo = planoPagamentoPersonalizado.codigo_forma_pagamento",
            $where, $and, $limit, $orderby
        );
    }

    public function getPlanoPagamentoPersonalizado($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }
}