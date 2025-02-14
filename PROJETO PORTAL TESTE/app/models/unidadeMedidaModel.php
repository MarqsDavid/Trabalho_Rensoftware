<?php

class unidadeMedidaModel extends Model
{

    public $_tabela = "unidadeMedida";

    public function consultaUnidadeMedida($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}