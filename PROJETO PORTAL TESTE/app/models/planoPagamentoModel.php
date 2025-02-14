<?php

class planoPagamentoModel extends Model
{
    public $_tabela = "planoPagamento";

    public function consultaPlanoPagamento($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaPlanoPeloCodigoPedido($where)
    {
        return $this->Read(
            null,
            [
                'planoPagamento.*' => '',
            ],
            $tabela,
            ' inner join planoPagamentoPersonalizado on planoPagamentoPersonalizado.codigo_plano_pagamento = planoPagamento.codigo ',
            $where,
            ' group by planoPagamentoPersonalizado.codigo_pedido ',
            $limit,
            $orderby
        );
    }
}
