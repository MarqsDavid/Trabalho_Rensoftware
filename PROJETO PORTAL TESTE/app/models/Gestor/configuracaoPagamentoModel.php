<?php

class configuracaoPagamentoModel extends Model
{
    public $_tabela = "configuracaoGestor";

    public function get(
        $top = null,
        $colunas = null,
        $tabela = null,
        $join = null,
        $where = null,
        $and = null,
        $orderby = null,
        $limit = null
    )
    {
        return $this->read(
            $top, $colunas, $tabela, $join, $where, $and, $orderby, $limit
        );
    }

    public function getAll(
        $top = null,
        $colunas = null,
        $tabela = null,
        $join = null,
        $where = null,
        $and = null,
        $orderby = null,
        $limit = null
    )
    {
        return $this->readPaginate(
            $top, $colunas, $tabela, $join, $where, $and, $orderby, 25
        );
    }
}