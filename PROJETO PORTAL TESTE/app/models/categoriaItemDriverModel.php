<?php

class categoriaItemDriverModel extends Model
{

    public $_tabela = "categoriaItemDrive";

    public function consultaCategoriaItemDriver($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}