<?php

class percentualComissaoParceiroModel extends Model
{

    public $_tabela = "comissaoParceiro cp";

    public function percentualPorAnoDetalhado($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(
            $top,
            array(
                "par.codigo as codigoParceiro" => "",
                "par.nome nomeParceiro" => "",
                "pro.nome_cliente nomeCliente" => "",
                "pro.cnpj_cpf cnpjCliente" => "",
                "ped.valor_faturado_revenda" => "",
                "cp.valorComissao as comissaoPar" => "",
                "cp.data_lancameto dataCadastro" => "",
            ),
            $tabela,
            "join parceiro par on par.codigo = cp.codigo_parceiro
             join prospect pro on pro.codigo = cp.codigo_prospect
             join pedido ped   on ped.codigo = cp.codigo_pedido",

            $where,
            'order by cp.data_lancameto desc'
            , $limit, $orderby

        );
    }

    public function consultaPedidoComissao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(
            $top,
            array(
                "month(cp.data_lancameto) as mes" => "",
                "cp.codigo as codigoParceiro" => "",
                "ped.valor_faturado_revenda" => "",
                "sum(cp.valorComissao) as comissaoPar" => "",
                "cp.data_lancameto dataCadastro" => "",
            ),
            $tabela,
            "join parceiro par on par.codigo = cp.codigo_parceiro
            join  prospect pro on pro.codigo = cp.codigo_prospect
            join  pedido ped   on ped.codigo = cp.codigo_pedido",

            $where,
            'group by month(cp.data_lancameto) order by cp.data_lancameto desc'
            , $limit, $orderby

        );
    }
}
