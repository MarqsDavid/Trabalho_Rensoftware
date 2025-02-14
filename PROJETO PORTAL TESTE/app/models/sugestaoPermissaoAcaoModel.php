<?php

class sugestaoPermissaoAcaoModel extends Model
{

    public $_tabela = "sugestaoPermissaoAcao";

    public function consultaPermissaoAcao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}