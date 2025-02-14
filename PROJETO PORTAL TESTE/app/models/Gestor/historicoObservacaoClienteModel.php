<?php

class historicoObservacaoClienteModel extends Model
{
    public $_tabela = "historicoObservacaoCliente";

    public function getHistoricoObservacao($where)
    {
        return $this->read($top, [
            "codigo" => "",
            "codigoCliente" => "",
            "nomeUsuario" => "",
            "titulo" => "",
            "observacao" => "",
            "DATE_FORMAT(dataCad, '%d/%m/%Y %h:%i') as dataCad" => "",

        ], $tabela, $join, $where, $and, "codigo desc", $limit);
    }
}
