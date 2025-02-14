<?php

class observacaoDebitoClienteModel extends Model
{

    public $_tabela = "observacaoDebitoCliente";

    public function getDebitoObs($where)
    {
        return $this->read($top, [
            "codigoCliente" => "",
            "nomeUsuario" => "",
            "titulo" => "",
            "descricao" => "",
            "codigoContasReceber" => "",
            "DATE_FORMAT(dataCad, '%d/%m/%Y %h:%i') as dataCad" => "",
        ], $tabela, $join, $where, "order by codigo desc", $limit, $orderby);
    }
}