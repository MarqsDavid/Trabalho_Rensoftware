<?php

class dicasSolucaoModel extends Model
{

    public $_tabela = "dicasSolucoes";

    public function consultaDicaSolucoesAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

    public function consultaDicasSolucoes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top,
            array("dicasSolucoes.codigo" => "",
                "dicasSolucoes.problema" => "",
                "dicasSolucoes.data_alt" => "",
                "dicasSolucoes.data_cad" => "",
                "dicasSolucoes.status" => "",
                "dicasSolucoes.solucaoProblema" => "",
                "dicasSolucoes.editar_publico" => "",
                "relCategoriaDicaSolucao.codigo_categoria" => "",
                "relAplicativoDicaSolucao.codigo_aplicativo" => "",
                "relDicasolucaoLike.resolveu" => ""


            )
            , $tabela,
            "INNER JOIN relCategoriaDicaSolucao ON relCategoriaDicaSolucao.codigo_dica = dicasSolucoes.codigo
        	                     LEFT JOIN relAplicativoDicaSolucao ON relAplicativoDicaSolucao.codigo_dica = dicasSolucoes.codigo
        	                     LEFT JOIN relDicasolucaoLike ON relDicasolucaoLike.codigo_dica_solucao = dicasSolucoes.codigo"
            , $where, $and, $limit, $orderby);

    }

    public function detalheDicasSolucoes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top,
            array("dicasSolucoes.codigo" => "",
                "dicasSolucoes.problema" => "",
                "dicasSolucoes.data_alt" => "",
                "dicasSolucoes.solucaoProblema" => "",
                "dicasSolucoes.editar_publico" => "",

                "relCategoriaDicaSolucao.codigo_categoria" => "",
                "relAplicativoDicaSolucao.codigo_aplicativo" => "",

                "aplicativo.nome AS aplicativo" => "",

                "categoriaDicaSolucao.nome AS categoria" => ""
            )
            , $tabela,
            "LEFT JOIN relCategoriaDicaSolucao ON relCategoriaDicaSolucao.codigo_dica = dicasSolucoes.codigo
        	                     LEFT JOIN relAplicativoDicaSolucao ON relAplicativoDicaSolucao.codigo_dica = dicasSolucoes.codigo
        	                     LEFT JOIN aplicativo ON relAplicativoDicaSolucao.codigo_aplicativo = aplicativo.codigo
        	                     LEFT JOIN categoriaDicaSolucao ON relCategoriaDicaSolucao.codigo_categoria = categoriaDicaSolucao.codigo"
            , $where, $and, $limit, $orderby);

    }
}