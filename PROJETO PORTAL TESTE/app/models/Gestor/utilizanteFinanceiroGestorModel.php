<?php

class utilizanteFinanceiroGestorModel extends Model
{
    public $_tabela = "UtilizanteFinanceiro";

    public function GravarAtualizarRegistro(array $dados)
    {

        try
        {
            if (isset($dados['codigo']))
            {
                return $this->Atualizar($dados);
            }

            return $this->Salvar($dados);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function Salvar(array $dados)
    {
        $dados['data_cadastro'] = date('Y-m-d H:i:s');
        $dados['data_alteracao'] = date('Y-m-d H:i:s');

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

    public function Atualizar(array $dados)
    {
        $codigo = $dados['codigo'];
        $where = " codigo = {$codigo} ";
        unset($dados['codigo']);

        $dados['data_alteracao'] = date('Y-m-d H:i:s');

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

    public function Remover($codigo)
    {
        $where = " codigo_financeiro = {$codigo} ";

        try
        {
            $this->delete($where);
            return true;
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function ListarTodos($where)
    {
        $colunas = [
            '*' => '',
        ];

        return $this->read(null, $colunas, null, null, $where, null, null, null);
    }
}
