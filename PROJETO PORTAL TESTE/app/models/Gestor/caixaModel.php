<?php

class caixaModel extends Model
{
    public $_tabela = "caixa";

    public function consultaCaixa($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaCaixaAjax($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaCaixaAjax2($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getCaixaEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    // Este método serve para resolver a questão da abertura do caixa
    // Controller: aberturaCaixa
    public function getCaixaAbertura($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    // Este método serve para listar todos os caixas que tem relacionamento com a tabela de abertura de caixa
    // Controller: aberturaCaixa
    // TabelaBanco de dados: aberturaCaixa
    public function listarcaixaAbertura($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->readPaginate($top,
            [
                "ac.codigo" => "",
                "c.nome" => "",
                "DATE(ac.dataAbertura) dataAbertura" => "",
                "TIME(ac.dataAbertura) horaAbertura" => "",
                "DATE(ac.dataFechamento) dataFechamento" => "",
                "TIME(ac.dataFechamento) horaFechamento" => "",
                "ac.total" => "",
                "c.codigo AS codigoCaixa" => "",
                "c.numero" => "",
            ], $tabela,

            "inner join caixa c on c.codigo = ac.codigo_caixa"
            , $where, $and, "ac.dataAbertura desc", $limit);
    }

    public function listarcaixaAberto($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        $listarcaixaAberto = $this->read($top,
            [
                "ac.codigo" => "",
                "c.nome" => "",
                "DATE(ac.dataAbertura) dataAbertura" => "",
                "TIME(ac.dataAbertura) horaAbertura" => "",
                "DATE(ac.dataFechamento) dataFechamento" => "",
                "TIME(ac.dataFechamento) horaFechamento" => "",
                "ac.total" => "",
                "c.codigo AS codigoCaixa" => "",
                "c.numero" => "",
            ], $tabela,

            "inner join caixa c on c.codigo = ac.codigo_caixa"
            , $where, $and, "ac.dataAbertura desc", $limit);

        // foreach ($listarcaixaAberto as $valor) {
        //     $listaTotalValor = $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
        // }

        return $listarcaixaAberto;
    }

    // Este método serve para ser utilizado pelo anterior acima no vontroller de aberturaCaixa
    public function retornaValorTotalDebitoCredito($codigoAberturaCaixa)
    {
        $credito = 0;
        $debito = 0;
        $total = 0;

        $retornoTotalDebitoCredito = $this->read($top, [
            "dr.tipo" => "",
            "SUM(lc.valor) ValorTotal" => "",
        ],
            "lancamentoCaixa lc",
            "INNER JOIN despesaReceita dr ON dr.codigo = lc.codigo_depesaReceita",
            "lc.codigo_aberturaCaixa = {$codigoAberturaCaixa}",
            "GROUP BY dr.tipo",
            $limit, $orderby);

        if (count($retornoTotalDebitoCredito) > 0)
        {
            foreach ($retornoTotalDebitoCredito as $value)
            {
                if ($value['tipo'] == 'C')
                {
                    $credito = $value['ValorTotal'];
                }
                else if ($value['tipo'] == 'D')
                {
                    $debito = $value['ValorTotal'];
                }
            }
            $total = ($credito - $debito);
        }
        return $total;
    }

    // Esta funcionalidade é válida para verificar se existe um caixa aberto com a data atual, caso ele exista, não permitir a sua abertura novamente
    // Ela está sendo utilizada por: Contas a Pagar, Contas Receber e Abertura de Caixa
    public function verificaCaixaAberto($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read($top, $colunas, $tabela,
            "inner join caixa c on c.codigo = ac.codigo_caixa"
            , $where, $and, $limit, $orderby);
    }
}