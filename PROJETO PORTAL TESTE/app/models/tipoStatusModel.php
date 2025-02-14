<?php

class tipoStatusModel extends Model
{

    public $_tabela = "tipoStatus";

    public function consultaTipoStatus($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}