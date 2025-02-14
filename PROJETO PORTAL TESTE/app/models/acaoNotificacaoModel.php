<?php

class acaoNotificacaoModel extends Model
{
    public $_tabela = "acaoNotificacao";

    public function consultaAcaoNotificacao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}