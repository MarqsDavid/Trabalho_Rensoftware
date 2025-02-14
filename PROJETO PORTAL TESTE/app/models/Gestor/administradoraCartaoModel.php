<?php

class administradoraCartaoModel extends Model
{
    public $_tabela = "administradoraCartao";

    public function getAdministradora($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top,
            [
                "administradoraCartao.codigo" => "",
                "administradoraCartao.nome" => "",
                "administradoraCartao.contato" => "",
                "administradoraCartao.telefone" => "",
                "administradoraCartao.codigo_cidade" => "",
                "administradoraCartao.email" => "",

                "c.nome nomeCidade" => "",
                "uf.sigla siglaUf" => "",
            ]
            , $tabela,
            "
        INNER JOIN cidade c ON administradoraCartao.codigo_cidade = c.codigo
        INNER JOIN uf ON c.codigo_uf = uf.codigo
        ", $where, $and, $limit, $orderby);
    }

    public function getEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top,
            [
                "administradoraCartao.*" => "",
                "uf.codigo codigoUf" => "",
            ]
            , $tabela,
            "
        LEFT JOIN cidade c ON administradoraCartao.codigo_cidade = c.codigo
        LEFT JOIN uf ON c.codigo_uf = uf.codigo
        ", $where, $and, $limit, $orderby);
    }

}