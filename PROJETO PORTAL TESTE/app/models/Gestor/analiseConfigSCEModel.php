<?php

class analiseConfigSCEModel extends Model
{
    public $origemConexao = 'configuracaoCliente';

    public function index(
        $top = null,
        $colunas = null,
        $tabela = null,
        $join = null,
        $where = null,
        $and = null,
        $orderby = null,
        $registroPorPagina = 25)
    {
        return $this->readPaginate(
            $top, $colunas, $tabela, $join, $where, $and, $orderby, $registroPorPagina
        );
    }

    public function estatus()
    {
        $_ = null;
        return $this->read(
            $_, ["ESTATUS codigo" => '', 'ESTATUS nome' => ''], "PARAMETROS2", $_, $_, 'group by ESTATUS'
        );
    }

    public function valor()
    {
        $_ = null;
        return $this->read(
            $_, ["VALOR1 codigo" => '', 'VALOR1 nome' => ''], "CONFIGURACOES", $_, $_, 'group by VALOR1'
        );
    }

    public function get($where)
    {
        $_ = null;
        return $this->read(
            $_, $_, "EMPRESA", $_, $where
        );
    }

}