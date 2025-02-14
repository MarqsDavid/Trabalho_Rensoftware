<?php

class tipoPedidoModel extends Model
{

    public $_tabela = "tipoPedido";

    public function consultaTipoPedido($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}