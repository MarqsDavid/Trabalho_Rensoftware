<?php

class filaEmailsGestorModel extends Model
{
    public $_tabela = "fila_controle";

    public function Listar($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $orderby = null, $limit = null)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

    public function ConsultaFilasEmAndamento($where)
    {
        return $this->Listar(
            null,
            [
                "count(1) as total" => ""
            ],
            null,
            null,
            $where,
            "GROUP BY codigo_funcionario",
            null,
            null
        );
    }

    public function Gravar($dados)
    {
        $dados["codigo_funcionario"] = $_SESSION['dataEntidade'][0]["codigoFuncionario"];

        try
        {
            $this->insert(null, $dados);

            return true;
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function GravarItemFila($dados)
    {
        try
        {
            $this->_tabela = "fila_lista_emails";
            $this->insert(null, $dados);

            return true;
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function Atualizar($dados, $where)
    {
        try
        {
            $this->update(null, $dados, $where);

            return true;
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function AtualizarItemFila($dados, $where)
    {
        try
        {
            $this->update("fila_lista_emails", $dados, $where);

            return true;
        }
        catch (\Exception $e)
        {
            return false;
        }
    }
}
