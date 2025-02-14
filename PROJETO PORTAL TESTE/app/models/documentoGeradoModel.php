<?php

class documentoGeradoModel extends Model
{
    public $_tabela = "documentoGerado";

    public function consultaDocumento($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "documentoGerado.tipoDocumento" => "",
                "documentoGerado.codigoPedido" => "",
                "documentoGerado.dataGeracao" => "",

                "tipoDocumento.nome" => ""
            ),
            $tabela,
            "INNER JOIN tipoDocumento ON tipoDocumento.codigo = documentoGerado.tipoDocumento",
            $where,
            $and,
            $limit,
            $orderby
        );
    }
}
