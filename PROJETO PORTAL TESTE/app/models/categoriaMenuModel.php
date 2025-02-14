<?php

class categoriaMenuModel extends Model
{

    public $_tabela = "categoriaMenu";

    public function consultaCategoriaMenu($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}