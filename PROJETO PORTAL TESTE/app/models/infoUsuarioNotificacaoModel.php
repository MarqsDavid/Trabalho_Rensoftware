<?php

class infoUsuarioNotificacaoModel extends Model
{

    public $_tabela = "inforNotificacao";

    public function consultaInforNotificacao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }


}