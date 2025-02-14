<?php

class sugestaoPermissaoGrupoModel extends Model
{
    public $_tabela = "sugestaoPermissaoGrupo";

    public function consultaPermissaoGrupo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}