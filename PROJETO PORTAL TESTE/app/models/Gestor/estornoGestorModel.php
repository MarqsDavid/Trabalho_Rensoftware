<?php

class estornoGestorModel extends Model
{
    public $_tabela = "estornoControleFinanceiro";

    public function getEstornarvendas($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read(
            $top,
            [
                "cf.origem origemLancamento" => "",
                "cf.codigo_cliente cfcliente_codigo" => "",
                "bcf.codigo codigoBaixa" => "",
                "bcf.codigo_lancamentoCaixa" => "",
                "bcf.codigo_lancamentoBanco" => "",
                "bcf.codigo_controleFinanceiro" => "",
                "es.*" => "",
            ],
            "baixaControleFinanceiro bcf",
            "INNER JOIN  controleFinanceiro cf ON cf.codigo = bcf.codigo_controleFinanceiro
            LEFT JOIN  estornoControleFinanceiro es ON es.codigo_baixaControleFinanceiro = bcf.codigo",
            $where,
            $and,
            "bcf.codigo DESC",
            1
        );
    }

    // Este select serve para verificar a quantidade de estorno que existe neste lancamento
    // para que, se for a quantidade 1, ele reseta a data de vencimento2 para null
    public function getContarEstorno($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, "baixaControleFinanceiro bcf", $join, $where, $and, $limit, $orderby);
    }
}
