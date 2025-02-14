<?php

class textoVinculadoModel extends Model
{
    public $_tabela = "gp_textoVinculado";

    public function lista($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

    public function listaEditar($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read($top, ['codigo' => '', 'texto' => ''], $tabela, $join, $where, $and, $orderby, $limit);
    }
}
