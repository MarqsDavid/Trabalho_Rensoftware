<?php

class versaoAplicativoModel extends Model
{
    public $_tabela = "versao";

    public function lista($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
