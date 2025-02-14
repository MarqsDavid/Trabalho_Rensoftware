<?php

class formaPagamentoModel extends Model
{

    public $_tabela = "formaPagamento";

    public function consultaFormaPagamento($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}