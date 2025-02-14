<?php

class planoPagamentoDetalheModel extends Model
{

    public $_tabela = "planoPagamentoDetalhe";

    public function consultaplanoPagamentoDetalhe($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(

            $top,

            array(

                "planoPagamentoDetalhe.numero_parcela" => "",
                "planoPagamentoDetalhe.dias" => "",

                "planoPagamento.descricao AS descricaoPlanoPagamento" => "",
                "formaPagamento.descricao AS descricaoFormaPagamento" => ""
            ),

            $tabela,

            "INNER JOIN planoPagamento on planoPagamento.codigo = planoPagamentoDetalhe.codigo_plano_pagamento
             INNER JOIN formaPagamento on formaPagamento.codigo = planoPagamentoDetalhe.codigo_forma_pagamento",

            $where, $and, $limit, $orderby

        );

    }
}