<?php

class centroCustoModel extends Model
{
    public $_tabela = "centroCusto";

    public function consultacentroCusto($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top,
            [
                "centroCusto.codigo codigoCentro" => "",
                "centroCusto.nome nomeCentro" => "",

                "pc.nome nomeContabil" => "",
                "pc.numero numeroContabil" => "",
            ]
            , $tabela,
            " inner join planoContaContabil pc on pc.codigo = centroCusto.codigo_planoContaContabil"
            , $where, $and, $limit, $orderby);
    }

    public function getCentroCustoEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getCentroCustoEditarAjax($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}