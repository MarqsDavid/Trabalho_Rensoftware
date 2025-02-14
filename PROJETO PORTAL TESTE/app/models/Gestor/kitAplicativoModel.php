<?php

class kitAplicativoModel extends Model
{
    public $_tabela = "kitAplicativo";

    public function getListarAplicativoNoKit($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, ["codigo_kit_aplicativo" => ""], $tabela, $join, $where, $and, $limit, $orderby);
    }
}