<?php

class lancamentoBancoGestorModel extends Model
{
    public $_tabela = "lancamentoBanco";

    public function getLancamentoBanco($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top,
            [
                "vu.nome" => "",
                "lancamentoBanco.codigo codigo" => "",
                "concat('Ag: ', cb.agencia,' - Conta: ', cb.conta) as conta" => "",
                "lancamentoBanco.numeroDocumento numero" => "",
                "date(lancamentoBanco.emissao) emissao" => "",
                "date(lancamentoBanco.vencimento) vencimento" => "",
                "lancamentoBanco.valor valor" => "",
                "lancamentoBanco.origem origem" => "",
            ]
            , $tabela,
            "
        LEFT JOIN contaBancaria cb ON lancamentoBanco.codigo_contaBancaria = cb.codigo
        INNER JOIN detalhesLancamentoBanco dl on lancamentoBanco.codigo = dl.codigo_lancamentoBancario
        INNER JOIN View_Utilizante vu on (dl.codigo_utilizantePessoa = vu.codigo and dl.tipoUtilizante = vu.tipo)
        "
            , $where, $and, $limit, $orderby);
    }

    public function editar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getDetalhesLancamentoBanco($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top,
            [
                "vu.nome nome" => "",
                "vu.codigo codigo" => "",
                "vu.tipo tipo" => ""
            ],
            "detalhesLancamentoBanco dlb",
            "INNER JOIN View_Utilizante vu ON dlb.codigo_utilizantePessoa = vu.codigo AND dlb.tipoUtilizante = vu.tipo",
            $where, $and, $limit, $orderby);
    }

    public function getFormaPagamentoContasPagar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, "status = 1", $and, $limit, $orderby);
    }

    public function getDespesaReceita($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaContaBancaria($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, "contaBancaria", $join, $where, $and, $limit, $orderby);
    }

    public function buscarUtilizante($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, "View_Utilizante", $join, $where, $and, $limit, $orderby);
    }

    public function naoEditarLancamentoViaBoletos($where)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)[0];
    }
}