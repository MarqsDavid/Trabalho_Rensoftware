<?php

class concorrentesModel extends Model
{

    public $_tabela = "concorrentes";

    public function consultaConcorrentes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}