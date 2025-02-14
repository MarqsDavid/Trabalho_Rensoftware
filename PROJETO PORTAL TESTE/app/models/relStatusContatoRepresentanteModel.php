<?php

class relStatusContatoRepresentanteModel extends Model
{
    public $_tabela = "relStatusContatoRepresentante";

    public function consultaRelStatus($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
