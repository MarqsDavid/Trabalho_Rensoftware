<?php

class moduloSolicitacaoModel extends Model
{

    public $_tabela = "gp_moduloSolicitacao";

    public function lista($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

}