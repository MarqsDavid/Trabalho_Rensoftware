<?php

class paginaleadGestorModel extends Model
{
    public $_tabela = "paginalead";

   
    public function Consulta()
    {
        return $this->read(
            null,
            [
                '*' => '',
            ],
            null,
            null,
            null,
            null,
            "paginalead.nome DESC",
            null
        );
    }


    public function pesquisar($where)
    {
        return $this->readPaginate(
            $top = null,
            [
                '*' => '',
            ],
            null,
            null,
            $where,
            null,
            null,
            15
        );
    }
  

    public function Gravar($arrayDados)
    {
        //$arrayDados['data_cadastro'] = date('Y-m-d H:i:s');
        //$arrayDados['data_alteracao'] = date('Y-m-d H:i:s');

        try
        {
            $this->insert(null, $arrayDados);
            return true;
        }
        catch (\Exception $e)
        {
            $this->retornaCodigoDeErroBanco($e->errorInfo[1]);
            return $this->retornoCodigoErroBanco;
        }
    }
    

    
}
