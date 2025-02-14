<?php

class usuarioGestorModel extends Model
{

    public $_tabela = "usuario";

    public function getUsuario($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

}