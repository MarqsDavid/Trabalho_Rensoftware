<?php

class siteRensoftwareModel extends Model
{
    public function __construct($tabela = "")
    {
        $this->_tabela = $tabela;
        $this->origemConexao = "gestao_site_rensoftware";
        parent::__construct();
    }

    private function SetTable($tabela)
    {
        $this->_tabela = $tabela;
    }

    public function GetPaginate($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $orderby = null, $registroPorPagina = 25)
    {
        return $this->readPaginate(
            $top,
            $colunas,
            $tabela,
            $join,
            $where,
            $and,
            $orderby,
            $registroPorPagina
        );
    }

    public function Get($where, $colunas = ["*" => ""], $join = null, $grouperby = null, $orderby = null)
    {
        return $this->read(
            null,
            $colunas,
            null,
            $join,
            $where,
            $grouperby,
            $orderby,
            null
        );
    }

    public function Gravar($dados, $param = true)
    {
        if ($param)
        {
            $dados["usuario_id"] = $_SESSION['dataEntidade'][0]["codigoFuncionario"];
            $dados["data_cadastro"] = date("Y-m-d H:i:s");
        }

        try
        {
            return $this->insert(null, $dados);
        }
        catch (\PDOException $e)
        {
            return $this->ErrorDB($e);
        }
    }

    public function GetFuncionalidadesPorSegmento($where)
    {
        $colunas = [
            "funcionalidades.*" => "",
            "group_concat(configuracoesPaginas.codigo) as codigosPaginas" => "",
            "group_concat(configuracoesPaginas.titulo) as titulosPaginas" => "",
        ];
        $join = "
            LEFT JOIN funcionalidadesPaginas ON funcionalidadesPaginas.funcionalidade = funcionalidades.codigo
            LEFT JOIN configuracoesPaginas ON (configuracoesPaginas.codigo = funcionalidadesPaginas.pagina AND configuracoesPaginas.tipo_pagina = 1)
        ";

        $this->SetTable("funcionalidades");

        return $this->Get($where, $colunas, $join, "GROUP BY funcionalidades.codigo");
    }

    public function Atualizar($dados, $codigo)
    {
        $dados["usuario_id"] = $_SESSION['dataEntidade'][0]["codigoFuncionario"];
        $dados["data_alteracao"] = date("Y-m-d H:i:s");

        $where = " codigo = {$codigo} ";

        try
        {
            return $this->update(null, $dados, $where);
        }
        catch (\PDOException $e)
        {
            return $this->ErrorDB($e);
        }
    }

    private function ErrorDB($exception)
    {
        $this->retornaCodigoDeErroBanco($exception->errorInfo[1]);
    }
}
