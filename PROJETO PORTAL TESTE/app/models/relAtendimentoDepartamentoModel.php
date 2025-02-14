<?php

class relAtendimentoDepartamentoModel extends Model
{

    public $_tabela = "relAtendDept";

    public function consultaRelAtendDept($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(
            $top,
            array(

                "relAtendDept.cod_tipo_atendimento" => "",
                "relAtendDept.status_check" => "",

                "departamento.codigo" => "",
                "departamento.nome" => "",
                "departamento.cod_pessoa_entidade" => ""
            ),
            $tabela,
            "INNER JOIN departamento ON departamento.codigo = relAtendDept.codigo_departamento",
            $where,
            $and,
            $limit,
            $orderby
        );

    }
}