<?php

class relCarteiraFuncionarioModel extends Model
{
    public $_tabela = "relCarteiraFuncionario";

    public function consultaRelCarteiraFuncionario($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
