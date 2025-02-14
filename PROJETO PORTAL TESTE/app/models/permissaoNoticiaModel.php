<?php

class permissaoNoticiaModel extends Model
{

    public $_tabela = "permissaoNoticia";

    public function consultaPermissaoNoticia($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}