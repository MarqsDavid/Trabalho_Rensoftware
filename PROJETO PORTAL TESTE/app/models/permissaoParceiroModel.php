<?php

class permissaoParceiroModel extends Model
{
    public $_tabela = "parceiroRepresentante";

    public function consultaPermissaoParceiro($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
