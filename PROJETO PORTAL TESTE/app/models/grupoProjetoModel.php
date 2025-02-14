<?php

class grupoProjetoModel extends Model
{
    public $_tabela = "gp_grupoProjeto";

    public function lista($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            $colunas,
            $tabela,
            $join,
            $where,
            $and,
            $limit,
            $orderby
        );
    }
}
