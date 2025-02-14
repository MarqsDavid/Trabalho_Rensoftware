<?php

class relGrupoEmpresaModel extends Model
{
    public $_tabela = "relGrupoEmpresa";

    public function consultaRelGrupoEmpresa($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
