<?php

class representantesModel extends Model
{

    public $_tabela = "unidade";

    public function consultaRepresentantes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getCidades($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read(
            $top,
            $colunas,
            $tabela,
            "inner join cliente on cliente.representante_codigo = unidade.codigo 
            inner join cidade on cidade.codigo = cliente.cidade_codigo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }
}