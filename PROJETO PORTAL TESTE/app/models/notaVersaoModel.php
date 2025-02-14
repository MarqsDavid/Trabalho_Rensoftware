<?php

class notaVersaoModel extends Model
{

    public $_tabela = "notaDeVersao";

    public function itemVersao($top, $colunas, $tabela, $join, $where, $and, $orderby, $limitePorPagina)
    {

        $colunas = array(
            "i.descricao AS descricaoItem" => "",
            "i.codigo AS codigoItem" => "",

            "nt.codigo AS codigoDadosNtext" => "",
            "nt.dados" => "",

            "ap.nome AS nomeAplicativo" => "",
            "ap.token" => "",
            "ap.imagem" => "",

            "nv.codigo AS codNotaVersao" => "",
            "nv.data_cadastro" => "",
            "nv.descricao AS descricaoVersao" => "",
            "nv.numero_versao" => "",
            "nv.numero_modulo" => "",
            "nv.numero_versao_cliente" => "",
            "nv.numero_de_testes_reprovado" => "",
            "nv.data_do_executavel" => ""
        );

        $join = "INNER JOIN dadosNtext nt on nt.codigo = i.codigo_dados_ntext
                 INNER JOIN notaDeVersao nv on i.codigo_nota_de_versao = nv.codigo
                 INNER JOIN grupo_compromisso g on g.codigo = nv.codigo_compromisso
                 INNER JOIN aplicativo ap on ap.token = g.token_aplicativo
                 ";

        $itens = $this->readPaginate($top, $colunas, 'itemNotaDeVersao i', $join, $where, $and, $orderby, $limitePorPagina);
        return $itens;
    }

    public function detalheItemVersao($top, $colunas, $tabela, $join, $where, $and, $orderby, $limitePorPagina)
    {

        $colunas = array(
            "i.descricao AS descricaoItem" => "",
            "i.codigo AS codigoItem" => "",

            "nt.codigo AS codigoDadosNtext" => "",
            "nt.dados" => "",

            "ap.nome AS nomeAplicativo" => "",
            "ap.token" => "",
            "ap.imagem" => "",

            "nv.codigo AS codNotaVersao" => "",
            "nv.data_cadastro" => "",
            "nv.descricao AS descricaoVersao" => "",
            "nv.numero_versao" => "",
            "nv.numero_modulo" => "",
            "nv.numero_versao_cliente" => "",
            "nv.numero_de_testes_reprovado" => "",
            "nv.data_do_executavel" => ""
        );

        $join = "INNER JOIN dadosNtext nt on nt.codigo = i.codigo_dados_ntext
                 INNER JOIN notaDeVersao nv on i.codigo_nota_de_versao = nv.codigo
                 INNER JOIN grupo_compromisso g on g.codigo = nv.codigo_compromisso
                 INNER JOIN aplicativo ap on ap.token = g.token_aplicativo
                 ";

        $itens = $this->read($top, $colunas, 'itemNotaDeVersao i', $join, $where, $and, $orderby, $limitePorPagina);
        return $itens;
    }

    public function consultaNotaVersao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top,
            array(
                "notaDeVersao.codigo" => "",
                "notaDeVersao.descricao" => "",
                "notaDeVersao.numero_versao" => "",

                "itemNotaDeVersao.descricao AS descricaoItem" => "",

                "dados_ntext.dados" => "",

            ), $tabela,
            "INNER JOIN grupo_compromisso on grupo_compromisso.codigo = notaDeVersao.codigo_compromisso
			INNER JOIN itemNotaDeVersao on itemNotaDeVersao.codigo_notaDeVersao = notaDeVersao.codigo
			INNER JOIN dados_ntext on dados_ntext.codigo = itemNotaDeVersao.codigo_dados_ntext
			"
            , $where, $and, $limit, $orderby);
    }

}