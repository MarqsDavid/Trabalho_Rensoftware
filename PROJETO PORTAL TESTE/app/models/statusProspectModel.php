<?php

class statusProspectModel extends Model
{
    public $_tabela = "statusProspect";

    public function consultaStatusAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaStatus($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "statusProspect.codigo" => "",
                "statusProspect.descricao" => "",
                "statusProspect.cor" => "",
                "statusProspect.status" => "",

                "tipoStatus.codigo AS codigoTipoStatus" => "",
                "tipoStatus.nome" => ""
            ),
            $tabela,
            "INNER JOIN tipoStatus ON tipoStatus.codigo = statusProspect.tipo_status",
            $where,
            $and,
            $limit,
            $orderby
        );
    }
}
