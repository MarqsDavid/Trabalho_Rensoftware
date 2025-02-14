<?php

class representantesModel extends Model
{

    public $_tabela = "unidade";

    public function getUnidades($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, [
            "unidade.nome nomeUnidade" => "",
            "unidade.codigo codigoUnidade" => "",
            "unidade.cnpjCpf cnpjCpfUnidade" => "",
            "unidade.email emailUnidade" => "",
            "unidade.contato contatoUnidade" => "",
        ], $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaRepresentantes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}