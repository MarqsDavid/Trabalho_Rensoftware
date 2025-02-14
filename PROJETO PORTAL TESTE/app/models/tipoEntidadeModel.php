<?php

class tipoEntidadeModel extends Model
{
    public $_tabela = "tipoEntidade";

    public function consultaTipoEntidade($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
