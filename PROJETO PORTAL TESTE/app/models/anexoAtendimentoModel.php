<?php

class anexoAtendimentoModel extends Model
{
    public $_tabela = "anexoAtendimento";

    public function consultaAnexoAtendimento($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}