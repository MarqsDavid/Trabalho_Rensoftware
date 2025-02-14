<?php

class tiposDocumentosFuncionarioGestorModel extends Model
{
    public $_tabela = "tipoDocumentoFuncionario";

    public function Consulta($where)
    {
        return $this->read(
            null,
            [
                '*' => '',
            ],
            null,
            null,
            $where,
            null,
            "tipoDocumentoFuncionario.nome ASC",
            null
        );
    }

    public function Gravar($arrayDados)
    {
        $arrayDados['data_cadastro'] = date('Y-m-d H:i:s');
        $arrayDados['data_alteracao'] = date('Y-m-d H:i:s');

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

    public function Atualizar($arrayDados)
    {
        $arrayDados['data_alteracao'] = date('Y-m-d H:i:s');
        $codigo = $arrayDados['codigo'];

        unset($arrayDados['codigo']);

        try
        {
            $this->update(null, $arrayDados, " codigo = {$codigo} ");
            return true;
        }
        catch (\Exception $e)
        {
            $this->retornaCodigoDeErroBanco($e->errorInfo[1]);
            return $this->retornoCodigoErroBanco;
        }
    }

    public function Remover($arrayDados)
    {
        $arrayDados['data_alteracao'] = date('Y-m-d H:i:s');
        $codigo = $arrayDados['codigo'];

        unset($arrayDados['codigo']);

        try
        {
            $this->update(null, $arrayDados, " codigo = {$codigo} ");
            return true;
        }
        catch (\Exception $e)
        {
            $this->retornaCodigoDeErroBanco($e->errorInfo[1]);
            return $this->retornoCodigoErroBanco;
        }
    }
}