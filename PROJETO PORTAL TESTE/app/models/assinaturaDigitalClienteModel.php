<?php

class assinaturaDigitalClienteModel extends Model
{

    public $_tabela = "assinaturaDigitalCliente";

    public function consultaAssinaturaDigitalCliente($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

}