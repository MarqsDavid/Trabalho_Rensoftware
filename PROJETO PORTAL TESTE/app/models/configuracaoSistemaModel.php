<?php

class configuracaoSistemaModel extends Model
{

    public $_tabela = "configuracaoSistema";

    public function consultaConfiguracaoSistema($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}