<?php

class permissoesAcoesModel extends Model
{

    public $_tabela = "permissoesAcoes";

    public function consultaPermissaoAcoes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }


}