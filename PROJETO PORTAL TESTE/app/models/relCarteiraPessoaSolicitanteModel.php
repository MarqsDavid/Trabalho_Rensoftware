<?php

class relCarteiraPessoaSolicitanteModel extends Model
{
    public $_tabela = "relCarteiraPessoaSolicitante";

    public function consultaRelCarteiraPessoaSolicitante($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
