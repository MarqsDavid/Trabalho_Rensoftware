<?php

class aplicacaoWebModel extends Model
{
    public $_tabela = "aplicacao_web";

    public function consultaAplicacaoWeb($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}