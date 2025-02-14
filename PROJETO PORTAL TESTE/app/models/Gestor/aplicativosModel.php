<?php

class aplicativosModel extends Model
{
    public $_tabela = "aplicativo";

    public function consultaAplicativo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top,
            [
                "aplicativo.codigo" => "",
                "aplicativo.status" => "",
                "aplicativo.codloja" => "",
                "aplicativo.vinculo_supersce" => "",
                "aplicativo.created_at" => "",
                "aplicativo.nome" => "",
                "aplicativo.observacao" => "",
                "aplicativo.token" => "",
                "aplicativo.updated_at" => "",
                "aplicativo.imagem" => "",
                "CAST(aplicativo.comercial AS unsigned int) as comercial" => "",
                "aplicativo.kit" => "",
                "aplicativo.tipoAplicativo" => "",

                // "v.nome_versao nomeVersao"=>"",
            ]
            , $tabela,
            null
            // "inner join versao v on v.aplicativo_codigo = aplicativo.codigo"
            , $where, "group by aplicativo.codigo", $limit, $orderby);
    }

    public function getAplicativoEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top,
            [
                "aplicativo.codigo" => "",
                "aplicativo.codloja" => "",
                "aplicativo.vinculo_supersce" => "",
                "aplicativo.status" => "",
                "aplicativo.created_at" => "",
                "aplicativo.nome" => "",
                "aplicativo.observacao" => "",
                "aplicativo.token" => "",
                "aplicativo.updated_at" => "",
                "aplicativo.imagem" => "",
                "CAST(aplicativo.comercial AS unsigned int) as comercial" => "",
                "aplicativo.kit" => "",
                "aplicativo.principalDoKit" => "",
                "aplicativo.tipoAplicativo" => "",

                // "v.nome_versao nomeVersao"=>"",

            ]
            , $tabela,
            null
            // "inner join versao v on v.aplicativo_codigo = aplicativo.codigo"
            , $where, "group by aplicativo.codigo", 1, $orderby);
    }

    // Esta parte será alimentada na relação de aplicativo e cliente
    // pois terá ênfaser no controller de cliente
    public function getListaDeAplicativosRelacionaCliente($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, ["codigo" => "", "nome" => ""], $tabela, $join, $where, $and, $limit, $orderby);
    }

    // Listar todos os aplicativos para relacionar com a tabela intermediaria: kitaplicativo
    public function getListarKitAplicativo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    //Este método seve para listar todos os aplicativos no modal de aplicativos para relacionamento com aplicativo do tipo 'Kit'
    public function getListarKitAplicativoEditarAjax($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, [
            "codigo" => "",
            "nome" => "",
        ], $tabela, $join, $where, $and, $limit, $orderby);
    }

    // Este metodo será consumido na listagem de aplicativo. Na tabela de preço
    // Controller: Aplicativos 
    // Metodo: tabelaPreco
    public function tabelaDePreco($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, [
            "aplicativo.nome" => "",
            "precoProduto.codigo" => "",
            "precoProduto.codigo_aplicativo" => "",
            "precoProduto.quantidade" => "",
            "precoProduto.valor" => "",
            "precoProduto.adesao" => "",
        ], "precoProduto",
            "right join aplicativo on aplicativo.codigo = precoProduto.codigo_aplicativo"
            , $where, $and, $limit, $orderby);
    }

    public function editarTabelaDePreco($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, [
            "precoProduto.codigo" => "",
            "precoProduto.quantidade" => "",
            "precoProduto.valor" => "",
            "precoProduto.adesao" => "",
        ], "precoProduto",
            "inner join aplicativo on aplicativo.codigo = precoProduto.codigo_aplicativo"
            , $where, $and, $orderby, 1);
    }

    public function ValidaAplicativoKit($codigoAplicativo)
    {
        $where = 'codigo = ' . $codigoAplicativo . ' AND kit = "sim"';
        $lista = $this->read(null, null, null, null, $where, null, null, null);

        return (count($lista) > 0) ? true : false;
    }

    public function ListaAplicativoKit($codigoAplicativo)
    {
        $campos = ["aplicativo.*" => ""];
        $where = 'kitAplicativo.codigo_aplicativo = ' . $codigoAplicativo;
        $join = "INNER JOIN aplicativo ON aplicativo.codigo = kitAplicativo.codigo_kit_aplicativo";

        return $this->read(null, $campos, "kitAplicativo", $join, $where, null, null, null);
    }
}