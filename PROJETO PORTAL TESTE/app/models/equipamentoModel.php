<?php

class equipamentoModel extends Model
{

    public $_tabela = "equipamento";

    public function consultaEquipamento($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(

            $top,

            array(
                "equipamento.codigo" => "",
                "equipamento.nome" => "",
                "equipamento.modelo" => "",
                "equipamento.status" => "",

                "marca.nome AS nomeMarca" => ""
            ),

            $tabela,

            "INNER JOIN marca ON marca.codigo = equipamento.codigo_marca",

            $where, $and, $limit, $orderby

        );

    }
}