<?php

class logsPermissoesPaginaModel extends Model
{
    public $_tabela = "log_permissoes";

    public function consultaPermissaoPagina($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}