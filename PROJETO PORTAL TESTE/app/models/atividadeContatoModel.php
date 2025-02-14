<?php

class atividadeContatoModel extends Model
{

    public $_tabela = "atividadeContato";

    public function consultaAtividadeContato($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}