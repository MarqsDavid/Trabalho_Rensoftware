<?php

class relCategoriaPaginaModel extends Model
{
    public $_tabela = "relCategoriaPagina";

    public function consultaRelCategoriaPagina($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
