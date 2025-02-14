<?php

class tipoAtividadeModel extends Model
{

    public $_tabela = "tipoAtividade";

    public function consultaTipoAtividade($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(
            $top,
            array(
                "tipoAtividade.codigo" => "",
                "tipoAtividade.descricao" => "",
                "tipoAtividade.status" => "",

                "tipoStatus.codigo AS codigoTipoStatus" => "",
                "tipoStatus.nome" => ""
            ),
            $tabela,
            "INNER JOIN tipoStatus ON tipoStatus.codigo = tipoAtividade.tipo_status",
            $where,
            $and,
            $limit,
            $orderby
        );

    }
}