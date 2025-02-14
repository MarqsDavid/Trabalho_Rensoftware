<?php

class respostaLeadModel extends Model
{

    public $_tabela = "cmmk_respostaLead";

    public function respostaMensagem($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

}