<?php

class relFuncionarioDepartamentoModel extends Model
{

    public $_tabela = "relFuncDept";

    public function consultaRelFuncDeptAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

    public function consultaRelFuncDept($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(
            $top,
            array(
                "relFuncDept.status_check" => "",
                "funcionario.codigo" => "",
                "funcionario.nome" => "",
                "departamento.codigo AS codigoDepartamento" => "",
                "departamento.nome AS nomeDepartamento" => "",
                "departamento.cod_pessoa_entidade" => "",
                "statusFuncionario.status_atendimento AS statusFuncAtendimento" => ""
            ),
            $tabela,
            "INNER JOIN funcionario ON funcionario.codigo = relFuncDept.codigo_funcionario
                 INNER JOIN departamento ON departamento.codigo = relFuncDept.codigo_departamento
                 LEFT JOIN statusFuncionario ON funcionario.codigo = statusFuncionario.codigo_funcionario",
            $where,
            $and,
            $limit,
            $orderby
        );

    }
}