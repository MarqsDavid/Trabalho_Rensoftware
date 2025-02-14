<?php

class categoriaDicaSolucaoModel extends Model
{

    public $_tabela = "categoriaDicaSolucao";

    public function consultaCategoria($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}