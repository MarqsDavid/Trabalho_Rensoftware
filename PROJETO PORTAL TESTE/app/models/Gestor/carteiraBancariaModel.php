<?php

class carteiraBancariaModel extends Model
{
    public $_tabela = "carteiraBancaria";

    public function consultacarteiraBancaria($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top,
            [
                "carteiraBancaria.codigo" => "",
                "carteiraBancaria.codigo_contaBancaria" => "",
                "carteiraBancaria.codigo_TipoDocumentoBanco" => "",
                "carteiraBancaria.carteira" => "",
                "carteiraBancaria.cedente" => "",

                "td.descricao tipoDoc" => "",

                "cb.conta   contaBancariaConta" => "",
                "cb.agencia contaBancariaAgencia" => "",
                "cb.titular contaBancariaTitular" => "",

            ]
            , $tabela,
            "INNER JOIN tipoDocumentoBanco td ON td.codigo = carteiraBancaria.codigo_TipoDocumentoBanco
        INNER JOIN contaBancaria cb ON cb.codigo = carteiraBancaria.codigo_contaBancaria"
            , $where, $and, $limit, $orderby);
    }

    public function getCarteiraBancaria($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getCarteiraBancariaEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaContaBancaria($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, "contaBancaria", $join, $where, $and, $limit, $orderby);
    }

    public function consultaTipoDocumentoBanco($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, "tipoDocumentoBanco", $join, $where, $and, $limit, $orderby);
    }
}