<?php

class anexoClienteGestorModel extends Model
{
    public $_tabela = "anexoCliente";

    public function getAnexos($where)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

}