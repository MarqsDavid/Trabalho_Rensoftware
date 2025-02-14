<?php

class prospectGestorModel extends Model
{
    public $_tabela = "prospect";

    // Este método será responsável para buscar um prospect e gerar um cliente atraves dele
    public function consultaProspect($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaProspectProdutosAplicativos($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $aplicativos = $this->Read($top,
            [
                "ap.codigo codigoAplicativo" => "",
                "ap.nome nomeAplicativo" => "",
                "ap.kit kitAplicativo" => "",

                "p.codigo codigoPedido" => "",
                "p.data_primeira_mensalidade data_primeira_mensalidade" => "",

                "itens.total_mensalidade mensalidadePedido" => "",
                "itens.qt_licenca quantidadeMaquinas" => "",
                "itens.total_adesao totalAdesao" => "",
                "itens.dia_vencimento" => "",
            ],
            $tabela,
            "
                INNER JOIN pedido p ON p.codigo_prospect = prospect.codigo
                INNER JOIN itensPedido itens ON itens.codigo_pedido = p.codigo
                INNER JOIN aplicativo ap ON ap.token = itens.codigo_produto
            ",
            $where,
            $and,
            $limit,
            $orderby
        );
        $listaAplicativo = [];
        $listaAplicativoKit = [];

        foreach ($aplicativos as $key => $value)
        {
            $listaAplicativo[$key]['codigoAplicativo'] = $value['codigoAplicativo'];
            $listaAplicativo[$key]['nomeAplicativo'] = $value['nomeAplicativo'];
            $listaAplicativo[$key]['kitAplicativo'] = $value['kitAplicativo'];
            $listaAplicativo[$key]['codigoPedido'] = $value['codigoPedido'];
            $listaAplicativo[$key]['mensalidadePedido'] = $value['mensalidadePedido'];
            $listaAplicativo[$key]['quantidadeMaquinas'] = $value['quantidadeMaquinas'];
            $listaAplicativo[$key]['data_primeira_mensalidade'] = $value['data_primeira_mensalidade'];
            $listaAplicativo[$key]['dia_vencimento'] = $value['dia_vencimento'];

            if ($value['kitAplicativo'] == 'sim')
            {
                $wherePadraoKitApp = "kit.codigo_aplicativo = " . $value['codigoAplicativo'];
                $appPertencenteAoKit = $this->consultaAppPertencenteAoKit(null, null, null, null, $wherePadraoKitApp, null, null, null);

                foreach ($appPertencenteAoKit as $keyAppKit => $valueAppKit)
                {
                    $listaAplicativoKit[$keyAppKit]['codigoAplicativo'] = $valueAppKit['codigoAplicativo'];
                    $listaAplicativoKit[$keyAppKit]['nomeAplicativo'] = $valueAppKit['nomeAplicativo'];
                    $listaAplicativoKit[$keyAppKit]['kitAplicativo'] = $valueAppKit['kitAplicativo'];
                    $listaAplicativoKit[$keyAppKit]['codigoPedido'] = $value['codigoPedido'];
                    $listaAplicativoKit[$keyAppKit]['principalDoKit'] = $valueAppKit['principalDoKit'];

                    if ($valueAppKit['principalDoKit'] == 'sim')
                    {
                        $listaAplicativoKit[$keyAppKit]['mensalidadePedido'] = $value['mensalidadePedido'];
                        $listaAplicativoKit[$keyAppKit]['totalAdesao'] = $value['totalAdesao'];
                        $listaAplicativoKit[$keyAppKit]['quantidadeMaquinas'] = $value['quantidadeMaquinas'];
                    }
                    else
                    {
                        $listaAplicativoKit[$keyAppKit]['mensalidadePedido'] = 0;
                        $listaAplicativoKit[$keyAppKit]['totalAdesao'] = 0;
                        $listaAplicativoKit[$keyAppKit]['quantidadeMaquinas'] = 1;
                    }

                }

                unset($listaAplicativo[$key]);
            }
        }

        foreach ($listaAplicativo as $keyFinal => $valueFinal)
        {
            foreach ($listaAplicativoKit as $keyVerifica => $valueVerifica)
            {
                if ($valueFinal['codigoAplicativo'] == $valueVerifica['codigoAplicativo'])
                {
                    $listaAplicativo[$keyFinal]['mensalidadePedido'] = ($listaAplicativo[$keyFinal]['mensalidadePedido'] + $listaAplicativoKit[$keyVerifica]['mensalidadePedido']);
                    $listaAplicativo[$keyFinal]['totalAdesao'] = ($listaAplicativo[$keyFinal]['totalAdesao'] + $listaAplicativoKit[$keyVerifica]['totalAdesao']);
                    $listaAplicativo[$keyFinal]['quantidadeMaquinas'] = ($listaAplicativo[$keyFinal]['quantidadeMaquinas'] + $listaAplicativoKit[$keyVerifica]['quantidadeMaquinas']);
                    unset($listaAplicativoKit[$keyVerifica]);
                }
            }
        }

        $arrFinal = array_merge($listaAplicativo, $listaAplicativoKit);
        return $arrFinal;
    }

    //Esta função permitirar a manipulação de busca da função anterior,
    // ou seja, ele serrvirar para buscar os aplicativos que pertecerem a intens citados acima;
    private function consultaAppPertencenteAoKit($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top,
            [
                "kit.codigo" => "",
                "ap.codigo codigoAplicativo" => "",
                "ap.nome nomeAplicativo" => "",
                "ap.kit kitAplicativo" => "",
                "ap.principalDoKit" => "",
            ],
            "kitAplicativo kit",
            "JOIN aplicativo ap ON ap.codigo = kit.codigo_kit_aplicativo"
            , $where, $and, $limit, $orderby);
    }
}