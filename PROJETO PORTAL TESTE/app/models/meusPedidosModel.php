<?php

class meusPedidosModel extends Model
{
    public $_tabela = "pedido";

    public function consultaMeusPedidos($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
