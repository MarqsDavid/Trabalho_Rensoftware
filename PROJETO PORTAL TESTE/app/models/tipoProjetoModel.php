<?php

class tipoProjetoModel extends Model
{

    public $_tabela = "gp_tipoProjeto";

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