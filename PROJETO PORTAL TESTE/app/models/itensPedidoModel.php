<?php

class itensPedidoModel extends Model
{
    public $_tabela = "itensPedido";

    public function consultaItensPedido($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaItensPedidoCarrinho($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top,
            array(
                "itensPedido.codigo AS codigoItem" => "",
                "itensPedido.codigo_pedido" => "",
                "itensPedido.codigo_produto" => "",
                "itensPedido.dia_vencimento" => "",
                "itensPedido.qt_licenca" => "",
                "itensPedido.valor_adesao" => "",
                "itensPedido.total_adesao" => "",
                "itensPedido.valor_mensalidade" => "",
                "itensPedido.total_mensalidade" => "",
                "itensPedido.status" => "",

                "aplicativo.codigo" => "",
                "aplicativo.nome" => "",
                "aplicativo.observacao" => "",
                "aplicativo.token" => "",
                "aplicativo.imagem" => ""
            ), $tabela,
            "INNER JOIN aplicativo ON aplicativo.token = itensPedido.codigo_produto"
            , $where, $and, $limit, $orderby
        );
    }

    // public function consultaItensPedidoCarrinho($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby) {}

    public function consultaItensPedidoAplicativo($where)
    {
        return $this->Read(null, ["itensPedido.*" => "", "aplicativo.codigo codigoApp" => ""], null, "INNER JOIN aplicativo ON aplicativo.token = itensPedido.codigo_produto", $where, null, null, null);
    }
}