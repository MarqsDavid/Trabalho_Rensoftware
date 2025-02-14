<?php

class configuracaoGestaoProjetoModel extends Model
{

    public $_tabela = "gp_configuracaoGestaoProjeto";

    public function lista($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

}