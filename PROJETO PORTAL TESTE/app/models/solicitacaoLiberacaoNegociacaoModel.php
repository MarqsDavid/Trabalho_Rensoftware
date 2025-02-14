<?php

class solicitacaoLiberacaoNegociacaoModel extends Model
{

    public $_tabela = "solicitacaoLiberacaoNegociacao";

    public function ultimaLicencaValida($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

}