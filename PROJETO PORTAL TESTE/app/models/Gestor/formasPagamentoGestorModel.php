<?php

class formasPagamentoGestorModel extends Model
{

    public $_tabela = "formaPagamento";

    public function getFormasPagamento($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getFormasPagamentoEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    // Este método serve para mostrar as formas de pagamento para alimentar a tela de Contas a Pagar
    // Nesse caso ele está ligado diretamete
    public function getFormaPagamentoContasPagar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, "status = 1", $and, $limit, $orderby);
    }

}