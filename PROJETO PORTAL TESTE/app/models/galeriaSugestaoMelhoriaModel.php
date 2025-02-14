<?php

class galeriaSugestaoMelhoriaModel extends Model
{

    public $_tabela = "galeriaSugestaoCompromisso";

    public function consultaGaleria($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}