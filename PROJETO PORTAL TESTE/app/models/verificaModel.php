<?php

class verificaModel extends Model
{
    public function DadosVerifica($tabela, $where)
    {
        $sql = $this->read(null, null, $tabela, null, $where);

        if (count($sql) > 0)
        {
            return true;
        }
    }

    public function ValidaEmail($email)
    {
        return (!filter_var($email, FILTER_VALIDATE_EMAIL)) ? false : true;
    }
}
