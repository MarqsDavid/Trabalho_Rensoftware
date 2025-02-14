<?php

class logIntegracaoForcaVendaMobileModel extends Model
{

    public $_tabela = "logIntegracaoMobile_arquivos";

    public function listarLogErroForcaVendas($where)
    {
        return $this->read($top, [
            "codigo" => "",
            "observacao" => "",
            "origem" => "",
            "DATE_FORMAT(data_cad, '%d/%m/%Y %H:%i:%s') as data_cad" => "",
            "codigoIntegracaoMobile_arquivos" => "",
        ], $tabela, $join, $where, $and, $orderby, $limit);
    }

}