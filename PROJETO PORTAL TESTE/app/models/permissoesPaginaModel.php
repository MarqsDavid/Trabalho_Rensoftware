<?php

class permissoesPaginaModel extends Model
{
    public $_tabela = "permissoesPagina";

    public function consultaPermissaoPagina($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}