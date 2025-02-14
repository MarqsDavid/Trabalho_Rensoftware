<?php

class tipoAdendoModel extends Model
{
    public $_tabela = "tipoAdendo";

    public function consultaTipoAdendo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
