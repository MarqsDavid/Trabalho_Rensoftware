<?php

class motivoFechamentoProspectModel extends Model
{

    public $_tabela = "motivoFechamento";

    public function consultaMotivoFechamentoProspect($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}