<?php

class tipoDocumentoModel extends Model
{

    public $_tabela = "tipoDocumento";

    public function consultaTipoDocumentos($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}