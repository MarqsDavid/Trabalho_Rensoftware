<?php

class relDicaSolucaoLikeModel extends Model
{
    public $_tabela = "relDicasolucaoLike";

    public function consultaRelDicaSolucaoLike($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
