<?php

class uploadAnexosModel extends Model
{
    public $_tabela = "uploadAnexos";

    public function consultaUploadAnexos($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
