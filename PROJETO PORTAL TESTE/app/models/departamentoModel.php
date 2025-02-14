<?php

class departamentoModel extends Model
{

    public $_tabela = "departamento";

    public function consultaDepartamento($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}