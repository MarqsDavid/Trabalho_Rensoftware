<?php

class metaVendaModel extends Model
{

    public $_tabela = "cm_metaVenda";

    public function listaMetas($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby, $registroPorPagina, $paginaAtual, $total)
    {

        return $this->readPaginateServico($top,
            ["codigo" => "",
                "periodo_inicial" => "",
                "codigo_unidade" => "",
                "periodo_final" => "",
                "descricao" => "",
                "meta_mensalidade" => "",
                "(SELECT SUM(pedido.total_mensalidade) FROM pedido inner join prospect on prospect.codigo = pedido.codigo_prospect where date(pedido.data_pedido) >= cm_metaVenda.periodo_inicial and date(pedido.data_pedido) <= cm_metaVenda.periodo_final and pedido.status_faturamento_revenda = 1 and pedido.codigo_tipo_pedido = 2 and prospect.codigo_unidade = cm_metaVenda.codigo_unidade and prospect.status = 1) as vendas_realizadas" => ""
            ],
            $tabela,
            $join,
            $where, $and, $limit, $orderby, $registroPorPagina, $paginaAtual, $total);
    }

    public function relatorioTodasRevendas($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        return $this->read($top,
            ["mt.codigo" => "",
                "mt.periodo_inicial" => "",
                "mt.codigo_unidade" => "",
                "mt.periodo_inicial" => "",
                "mt.periodo_final" => "",
                "mt.descricao" => "",
                "mt.meta_mensalidade" => "",
                "(SELECT SUM(pedido.total_mensalidade) FROM pedido inner join prospect on prospect.codigo = pedido.codigo_prospect where date(pedido.data_pedido) >= mt.periodo_inicial and date(pedido.data_pedido) <= mt.periodo_final and pedido.status_faturamento_revenda = 1 and pedido.codigo_tipo_pedido = 2 and prospect.codigo_unidade = mt.codigo_unidade and prospect.status = 1) as vendas_realizadas" => "",
                "un.nome" => ""
            ],
            'cm_metaVenda mt',
            "inner join unidade un on un.codigo = mt.codigo_unidade and un.status = 1",
            $where, $and, $orderby, $limit);
    }


    public function graficoMetaVendas($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        return $this->read($top,
            ["codigo" => "",
                "periodo_inicial" => "",
                "periodo_final" => "",
                "meta_mensalidade" => "",
                "(SELECT SUM(pedido.total_mensalidade) FROM pedido inner join prospect on prospect.codigo = pedido.codigo_prospect where date(pedido.data_pedido) >= cm_metaVenda.periodo_inicial and date(pedido.data_pedido) <= cm_metaVenda.periodo_final and pedido.status_faturamento_revenda = 1 and pedido.codigo_tipo_pedido = 2 and prospect.codigo_unidade = cm_metaVenda.codigo_unidade and prospect.status = 1) as vendas_realizadas" => ""
            ],
            $tabela,
            $join,
            $where, $and, $orderby, $limit);
    }

    public function graficoMesAmes($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        return $this->read($top,
            ["mt.codigo" => "",
                "mt.periodo_inicial" => "",
                "mt.periodo_final" => "",
                "mt.meta_mensalidade" => "",
                "SUM(pd.total_mensalidade) as vendas_realizadas" => "",
                "month(pd.data_pedido) as mes_pedido" => ""
            ],
            'cm_metaVenda mt',
            'inner join pedido pd on date(pd.data_pedido) >= mt.periodo_inicial and date(pd.data_pedido) <= mt.periodo_final and pd.status_faturamento_revenda = 1 and pd.codigo_tipo_pedido = 2
                 inner join prospect pr on pr.codigo = pd.codigo_prospect and pr.codigo_unidade = mt.codigo_unidade',
            $where, 'group by month(pd.data_pedido)', $orderby, $limit);
    }
}