<?php

class equipamentoPedidoModel extends Model
{

    public $_tabela = "equipamentoPedido";

    public function consultaEquipamentoPedido($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

    public function consultaEquipamentoPedidoAlt($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(

            $top,

            array(
                "equipamentoPedido.codigo AS codigoEquipamentoPedido" => "",
                "equipamentoPedido.codigo_pedido AS codigoPedido" => "",
                "equipamentoPedido.quantidade" => "",

                "equipamento.codigo AS codigoEquipamento" => "",
                "equipamento.nome   AS nomeEquipamento" => "",
                "equipamento.modelo AS modeloEquipamento" => "",
                "equipamento.status AS statusEquipamento" => "",

                "marca.nome AS nomeMarca" => ""
            ),

            $tabela,

            "INNER JOIN equipamento ON equipamento.codigo = equipamentoPedido.codigo_equipamento
        	 INNER JOIN marca       ON marca.codigo       = equipamento.codigo_marca",

            $where, $and, $limit, $orderby

        );

    }
}