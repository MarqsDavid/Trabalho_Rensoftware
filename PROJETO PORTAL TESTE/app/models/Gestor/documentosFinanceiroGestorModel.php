<?php

class documentosFinanceiroGestorModel extends Model
{
    public $_tabela = "documentosFinanceiro";

    public function consulta($where)
    {
        return $this->read(
            null,
            [
                '*' => '',
            ],
            null,
            null,
            $where,
            null,
            " data_cadastro DESC ",
            null
        );
    }
}
