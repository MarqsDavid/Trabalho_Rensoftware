<?php

class ramoAtividadeModel extends Model
{

    public $_tabela = "ramoAtividade";

    public function consultaRamoAtividade($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}