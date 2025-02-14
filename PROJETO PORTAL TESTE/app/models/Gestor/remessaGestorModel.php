<?php

class remessaGestorModel extends Model
{
    public $_tabela = "Remessa";

    public function Create(array $dados)
    {
        try
        {
            $this->insert(null, $dados);

            return $this->codigoMax($this->_tabela);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function Update(array $dados)
    {
        $codigo = $dados['codigo'];
        unset($dados['codigo']);

        try
        {
            $m = new model();
            $m->update($this->_tabela, $dados, " codigo = {$codigo} ");
            return true;
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function ListAll($where, $column = ['Remessa.*' => ''], $join = null)
    {
        return $this->read(
            null,
            $column,
            null,
            $join, // Join 
            $where,
            " GROUP BY Remessa.codigo ",
            " Remessa.dataInicioGeracao DESC ",
            null
        );
    }

    public function ListOne($where, $column = ['*' => ''])
    {
        return $this->read(
            null,
            $column,
            null,
            null, // Join 
            $where,
            null,
            null,
            1
        );
    }
}
