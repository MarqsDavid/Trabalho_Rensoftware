<?php

class statusFuncAtendimentoModel extends Model
{

    public $_tabela = "statusFuncionario";

    public function consultaStatusFuncAtendimento($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}