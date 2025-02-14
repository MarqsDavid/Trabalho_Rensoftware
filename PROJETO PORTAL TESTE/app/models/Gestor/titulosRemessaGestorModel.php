<?php

class titulosRemessaGestorModel extends Model
{
    public $_tabela = "TitulosRemessa";

    public function Create(array $dados)
    {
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

    public function ListAll($where, $column = ['*' => ''])
    {
        return $this->read(
            null,
            $column,
            null,
            null, // Join 
            $where,
            null,
            null,
            null
        );
    }
}
