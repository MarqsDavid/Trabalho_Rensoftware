<?php

class itensAdendoModel extends Model
{

    public $_tabela = "itensAdendo";

    public function consultaItensAdendo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

    public function listaItens($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top,
            ['itensAdendo.codigo' => '',
                'itensAdendo.codigo_adendo' => '',
                'itensAdendo.token_produto' => '',
                'itensAdendo.dia_vencimento' => '',
                'itensAdendo.qt_licenca' => '',
                'itensAdendo.valor_adesao' => '',
                'itensAdendo.valor_mensalidade' => '',
                'itensAdendo.status' => '',
                'itensAdendo.item_novo_antigo' => '',

                'aplicativo.nome' => '',
                'aplicativo.imagem' => ''
            ]

            , $tabela,
            'inner join aplicativo on itensAdendo.token_produto = aplicativo.token'
            , $where, $and, $limit, $orderby);
    }
}