<?php

class outraEntidadeModel extends Model
{

    public $_tabela = "outraEntidade";

    public function consultaOutraEntidade($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}