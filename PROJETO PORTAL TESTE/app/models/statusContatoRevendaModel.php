<?php

class statusContatoRevendaModel extends Model
{

    public $_tabela = "statusAtendimentoRevenda";

    public function consultaStatus($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}