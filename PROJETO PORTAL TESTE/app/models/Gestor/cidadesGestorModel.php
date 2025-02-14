<?php

class cidadesGestorModel extends Model
{
    public $_tabela = "cidade";

    public function consultaCidadeListar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top,
            [
                'cidade.codigo' => "",
                'cidade.nome' => "",
                'cidade.codigo_loja' => "",
                'cidade.codigo_rota' => "",
                'cidade.codigo_uf' => "",

                'uf.codigo codigoUf' => "",
                'uf.regiao' => "",
                'uf.nome nomeUf' => "",
                'uf.sigla' => "",
            ],
            $tabela,
            "INNER JOIN uf on cidade.codigo_uf = uf.codigo"
            , $where, $and, $limit, $orderby);
    }

    public function getCidadeEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

}