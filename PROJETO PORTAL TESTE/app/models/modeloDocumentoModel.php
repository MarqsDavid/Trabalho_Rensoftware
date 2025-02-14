<?php

class modeloDocumentoModel extends Model
{

    public $_tabela = "modeloDocumento";

    public function consultaModeloDocumento($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}