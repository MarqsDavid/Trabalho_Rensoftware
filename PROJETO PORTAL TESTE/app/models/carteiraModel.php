<?php

class carteiraModel extends Model
{

    public $_tabela = "carteira";

    public function consultaCarteira($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }


}