<?php

class anexoAplicativoModel extends Model
{

    public $_tabela = "anexo";

    public function consultaAnexoAplicativo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}