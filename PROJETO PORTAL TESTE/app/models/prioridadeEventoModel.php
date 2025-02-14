<?php

class EventoSolicitacaoModel extends Model
{

    public $_tabela = "gp_eventoSolicitaca";

    public function lista($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

}