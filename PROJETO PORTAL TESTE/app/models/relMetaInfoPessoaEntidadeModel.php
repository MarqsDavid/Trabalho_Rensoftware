<?php

class relMetaInfoPessoaEntidadeModel extends Model
{
    public $_tabela = "relMetaInfoPessoaEntidade";

    public function consultaRelMetaInfoPessoaEntidadeAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
