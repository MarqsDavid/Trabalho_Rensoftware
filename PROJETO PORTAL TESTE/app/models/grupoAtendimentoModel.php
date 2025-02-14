<?php

class grupoAtendimentoModel extends Model
{

    public $_tabela = "grupoAtendimento";

    public function consultaGrupoAtendimento($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(
            $top,
            [
                "grupoAtendimento.codigo as codigo" => "",
                "grupoAtendimento.nome as nome" => "",
            ],
            $tabela,
            $join,
            $where,
            $and,
            $limit,
            $orderby
        );

    }
}