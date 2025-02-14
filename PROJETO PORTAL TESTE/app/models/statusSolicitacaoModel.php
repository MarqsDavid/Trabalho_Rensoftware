<?php

class statusSolicitacaoModel extends Model
{

    public $_tabela = "gp_statusSolicitacao";

    public function lista($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

}