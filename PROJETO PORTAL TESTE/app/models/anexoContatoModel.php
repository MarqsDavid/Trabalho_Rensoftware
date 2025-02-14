<?php

class anexoContatoModel extends Model
{
    public $_tabela = "anexoContato";

    public function consultaAnexo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}