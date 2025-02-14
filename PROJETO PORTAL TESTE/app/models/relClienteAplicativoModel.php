<?php

class relClienteAplicativoModel extends Model
{
    public $_tabela = "clienteAplicativo";

    public function consulta($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
