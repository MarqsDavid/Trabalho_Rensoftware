<?php

class fichaAnaliseRepresentanteModel extends Model
{

    public $_tabela = "fichaAnaliseRepresentante";

    public function consultaFicha($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}