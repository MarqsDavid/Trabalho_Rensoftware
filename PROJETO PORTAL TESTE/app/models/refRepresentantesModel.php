<?php

class refRepresentantesModel extends Model
{
    public $_tabela = "REF_REPRESENTANTE";

    public function getCodigoReferencia($dataRef)
    {
        $where = " DATAINICIAL <= '{$dataRef}' and DATAFINAL >= '{$dataRef}'";
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)[0];
    }

    public function getCodigoReferenciaGestor($dataRef, $limit)
    {
        $where = " DATAFINAL >= '{$dataRef}'";
        return $this->read($top, [
            "CODI" => "",
            "DATE_FORMAT(DATAINICIAL, '%d/%m/%Y') DATAINICIAL" => "",
            "DATE_FORMAT(DATAFINAL, '%d/%m/%Y') DATAFINAL" => "",
        ], $tabela, $join, $where, $and, "CODI ASC", $limit);
    }

    public function getReferencia($codigo)
    {
        $where = " CODI = {$codigo}";
        return $this->read($top, [
            "CODI" => "",
            "REF_MES" => "",
            "REF_ANO" => "",
            "REF_EXTENSO" => "",
            "date_format(DATAINICIAL,'%d/%m/%Y') DATAINICIAL" => "",
            "date_format(DATAFINAL,'%d/%m/%Y') DATAFINAL" => "",
            "DATA_ACERTO_REPRESENTANTE" => "",
        ], $tabela, $join, $where, $and, $limit, $orderby)[0];
    }
}
