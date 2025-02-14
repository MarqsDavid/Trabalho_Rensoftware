<?php

class sceFocusModel extends Model
{
    public $origemConexao = 'sceFocusDataBase';

    public function getPaginate($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $orderby = null, $registroPorPagina = 25)
    {
        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, $orderby, $registroPorPagina);
    }

    public function get($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $orderby = null, $limit = null)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

    public function getFinanceiro($tipo, $mes, $ano, $token)
    {
        try
        {
            $where = "codigo > 0 AND Tipo = {$tipo} AND MONTH(DataPagamento) = {$mes} AND YEAR(DataPagamento) = {$ano} AND token = '{$token}'";
            return $this->get(null, ["sum(ValorLiquido) ValorLiquido" => ""], "ControleFinanceiroQuitado", null, $where, "group by Mes")[0]['ValorLiquido'];
        }
        catch (Exception $e)
        {
            return 0;
        }
    }

    public function clienteSceFocusCodigo($codigo)
    {
        try
        {
            $where = "codigo > 0 AND status = 1 AND ativo = true AND codigo = {$codigo}";
            $cliente = new clienteModel();
            return $cliente->Read(null, ['token' => '', 'tokenMatriz' => ''], null, null, $where, null, null, 1);
        }
        catch (Exception $e)
        {
            return [];
        }
    }

    public function clienteSceFocus($token, $tokenMatriz = null)
    {
        try
        {
            $where = "token = '{$token}' OR tokenMatriz = '{$token}' ";
            
            if (!empty($tokenMatriz))
            {
                $where .= " OR token = '{$tokenMatriz}' OR tokenMatriz = '{$tokenMatriz}' ";
            }
            
            $cliente = new clienteModel();
            return $cliente->Read(null, ['token' => '', 'nome' => '', 'cnpjCpf' => ''], null, null, $where);
        }
        catch (Exception $e)
        {
            return [];
        }
    }


    public function getFaturamento($token, $filter = [])
    {
        try
        {
            $where = "codigo > 0 and token = '{$token}'";
            $groupBy = "group by Dia";
            $orderBy = "Dia desc";
            $ano = date('Y');

            if (isset($filter) && !empty($filter['ano']))
            {
                $ano = $filter['ano'];
            }

            $where .= " and year(Emissao) = {$ano}";
            $colunas = [
                "Codigo" => "",
                "Id" => "",
                "CNPJ" => "",
                "Emissao" => "",
                "FormaPagamento" => "",
                "DataAtualizacao" => "",
                "sum(TotalVenda) TotalVenda" => "",
                "Dia" => "",
                "Semana" => "",
                "Mes" => "",
                "Ano" => "",
                "Token" => "",
                "DataCadastro" => "",
            ];

            if (!empty($filter['tipo']) && $filter['tipo'] == 'resumido')
            {
                if (!empty($filter['agrupamento']))
                {
                    if ($filter['agrupamento'] == 'Dia')
                    {
                        $groupBy = "group by Dia";
                        $orderBy = "Dia desc";
                    }
                    if ($filter['agrupamento'] == 'Semana')
                    {
                        $groupBy = "group by Semana";
                        $orderBy = "Semana desc";
                    }
                    if ($filter['agrupamento'] == 'Mes')
                    {
                        $groupBy = "group by Mes";
                        $orderBy = "Mes desc";
                    }
                    if ($filter['agrupamento'] == 'Ano')
                    {
                        $groupBy = "group by Ano";
                        $orderBy = "Ano desc";
                    }
                }
            }
            elseif (!empty($filter['tipo']) && $filter['tipo'] == 'detalhado')
            {
                if (!empty($filter['agrupamento']))
                {
                    if ($filter['agrupamento'] == 'Dia')
                    {
                        $groupBy = "group by Dia, FormaPagamento";
                        $orderBy = "Dia desc";
                    }
                    if ($filter['agrupamento'] == 'Semana')
                    {
                        $groupBy = "group by Semana, FormaPagamento";
                        $orderBy = "Semana desc";
                    }
                    if ($filter['agrupamento'] == 'Mes')
                    {
                        $groupBy = "group by Mes, FormaPagamento";
                        $orderBy = "Mes desc";
                    }
                    if ($filter['agrupamento'] == 'Ano')
                    {
                        $groupBy = "group by Ano, FormaPagamento";
                        $orderBy = "Ano desc";
                    }
                }
            }

            $resultado = $this->get(null, $colunas, 'Vendas', null, $where, $groupBy, $orderBy);
            return $resultado;
        }
        catch (Exception $e)
        {
            return [];
        }
    }

    public function getRecebimento($token, $filter = [])
    {
        try
        {
            $where = "codigo > 0 and token = '{$token}' and tipo = 1";
            $groupBy = "group by Dia";
            $orderBy = "Dia desc";
            $ano = date('Y');

            if (isset($filter) && !empty($filter['ano']))
            {
                $ano = $filter['ano'];
            }

            $where .= " and year(DataPagamento) = {$ano}";
            $colunas = [
                "Codigo" => "",
                "Id" => "",
                "Tipo" => "",
                "CNPJ" => "",
                "DataPagamento" => "",
                "Dia" => "",
                "Semana" => "",
                "Mes" => "",
                "Ano" => "",
                "FormaPagamento" => "",
                "DataAtualizacao" => "",
                "sum(ValorLiquido) ValorLiquido" => "",
                "Token" => "",
                "DataCadastro" => "",
            ];

            if (!empty($filter['tipo']) && $filter['tipo'] == 'resumido')
            {
                if (!empty($filter['agrupamento']))
                {
                    if ($filter['agrupamento'] == 'Dia')
                    {
                        $groupBy = "group by Dia";
                        $orderBy = "Dia desc";
                    }
                    if ($filter['agrupamento'] == 'Semana')
                    {
                        $groupBy = "group by Semana";
                        $orderBy = "Semana desc";
                    }
                    if ($filter['agrupamento'] == 'Mes')
                    {
                        $groupBy = "group by Mes";
                        $orderBy = "Mes desc";
                    }
                    if ($filter['agrupamento'] == 'Ano')
                    {
                        $groupBy = "group by Ano";
                        $orderBy = "Ano desc";
                    }
                }
            }
            elseif (!empty($filter['tipo']) && $filter['tipo'] == 'detalhado')
            {
                if (!empty($filter['agrupamento']))
                {
                    if ($filter['agrupamento'] == 'Dia')
                    {
                        $groupBy = "group by Dia, FormaPagamento";
                        $orderBy = "Dia desc";
                    }
                    if ($filter['agrupamento'] == 'Semana')
                    {
                        $groupBy = "group by Semana, FormaPagamento";
                        $orderBy = "Semana desc";
                    }
                    if ($filter['agrupamento'] == 'Mes')
                    {
                        $groupBy = "group by Mes, FormaPagamento";
                        $orderBy = "Mes desc";
                    }
                    if ($filter['agrupamento'] == 'Ano')
                    {
                        $groupBy = "group by Ano, FormaPagamento";
                        $orderBy = "Ano desc";
                    }
                }
            }

            $resultado = $this->get(null, $colunas, 'ControleFinanceiroQuitado', null, $where, $groupBy, $orderBy);
            return $resultado;
        }
        catch (Exception $e)
        {
            return [];
        }
    }

    public function getPagamento($token, $filter = [])
    {
        try
        {
            $where = "codigo > 0 and token = '{$token}' and tipo = 2";
            $groupBy = "group by Dia";
            $ano = date('Y');
            $orderBy = "Dia desc";

            if (isset($filter) && !empty($filter['ano']))
            {
                $ano = $filter['ano'];
            }

            $where .= " and year(DataPagamento) = {$ano}";
            $colunas = [
                "Codigo" => "",
                "Id" => "",
                "Tipo" => "",
                "CNPJ" => "",
                "DataPagamento" => "",
                "Dia" => "",
                "sum(ValorLiquido) ValorLiquido" => "",
                "Semana" => "",
                "Mes" => "",
                "Ano" => "",
                "FormaPagamento" => "",
                "DataAtualizacao" => "",
                "Token" => "",
                "DataCadastro" => "",
            ];

            if (!empty($filter['tipo']) && $filter['tipo'] == 'resumido')
            {
                if (!empty($filter['agrupamento']))
                {
                    if ($filter['agrupamento'] == 'Dia')
                    {
                        $groupBy = "group by Dia";
                        $orderBy = "Dia desc";
                    }
                    if ($filter['agrupamento'] == 'Semana')
                    {
                        $groupBy = "group by Semana";
                        $orderBy = "Semana desc";
                    }
                    if ($filter['agrupamento'] == 'Mes')
                    {
                        $groupBy = "group by Mes";
                        $orderBy = "Mes desc";
                    }
                    if ($filter['agrupamento'] == 'Ano')
                    {
                        $groupBy = "group by Ano";
                        $orderBy = "Ano desc";
                    }
                }
            }
            elseif (!empty($filter['tipo']) && $filter['tipo'] == 'detalhado')
            {
                if (!empty($filter['agrupamento']))
                {
                    if ($filter['agrupamento'] == 'Dia')
                    {
                        $groupBy = "group by Dia, FormaPagamento";
                        $orderBy = "Dia desc";
                    }
                    if ($filter['agrupamento'] == 'Semana')
                    {
                        $groupBy = "group by Semana, FormaPagamento";
                        $orderBy = "Semana desc";
                    }
                    if ($filter['agrupamento'] == 'Mes')
                    {
                        $groupBy = "group by Mes, FormaPagamento";
                        $orderBy = "Mes desc";
                    }
                    if ($filter['agrupamento'] == 'Ano')
                    {
                        $groupBy = "group by Ano, FormaPagamento";
                        $orderBy = "Ano desc";
                    }
                }
            }

            $resultado = $this->get(null, $colunas, 'ControleFinanceiroQuitado', null, $where, $groupBy, $orderBy);
            return $resultado;
        }
        catch (Exception $e)
        {
            return [];
        }
    }
}