<?php

class compromissoModel extends Model
{

    public $_tabela = "compromisso";

    public function consultaCompromissoAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

    public function consultaCompromisso($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}