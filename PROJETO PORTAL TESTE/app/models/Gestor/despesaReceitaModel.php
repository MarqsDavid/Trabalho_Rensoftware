<?php

class despesaReceitaModel extends Model
{
    public $_tabela = "despesaReceita";

    public function consultaDespesaReceita($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top,
            [
                "despesaReceita.codigo codigoDespesa" => "",
                "despesaReceita.nome nomeDespesa" => "",
                "despesaReceita.tipo as tipoDespesa" => "",

                "c.nome nomeCentroCusto" => "",

                "pc.nome nomePlanoConta" => "",
                "pc.numero numeroPlanoConta" => "",
            ]
            , $tabela,
            "inner join centroCusto c on c.codigo = despesaReceita.codigo_centroCusto
        INNER JOIN planoContaContabil pc ON pc.codigo = c.codigo_planoContaContabil
        "
            , $where, $and, $limit, $orderby);
    }

    public function getDespesaReceitaEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    // Este Método serve para realizar buscas na tela de Contas a Pagar e popular o componente de SelectBox
    public function getDespesaReceitaTelaDeContasPagar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}