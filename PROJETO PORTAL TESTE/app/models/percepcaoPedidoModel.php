<?php

class percepcaoPedidoModel extends Model
{

    public $_tabela = "percepcaoPedido";

    public function consultaPercepcaoPedido($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}