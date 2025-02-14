<?php

class gp_relProjetoItemVersaoModel extends Model
{

    public $_tabela = "gp_relProjetoItemVersao";

    public function listar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
