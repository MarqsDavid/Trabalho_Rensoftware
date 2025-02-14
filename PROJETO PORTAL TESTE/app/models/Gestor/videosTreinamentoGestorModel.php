<?php

class videosTreinamentoGestorModel extends Model
{
    public $_tabela = "videosTreinamentoCliente";

    public function retornaStatusVideos()
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}