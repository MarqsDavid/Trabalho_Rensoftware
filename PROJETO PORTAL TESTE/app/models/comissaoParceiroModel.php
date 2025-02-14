<?php

class comissaoParceiroModel extends Model
{

    public $_tabela = "comissaoParceiro";

    public function consultaComissaoParceiro($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
