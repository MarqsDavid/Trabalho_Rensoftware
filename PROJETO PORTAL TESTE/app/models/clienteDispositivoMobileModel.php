<?php

class clienteDispositivoMobileModel extends Model
{
    public $_tabela = "clienteDispositivoMobile";

    public function clienteVerificaQtdMaquinas($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}