<?php

class noticiaModel extends Model
{

    public $_tabela = "noticia";

    public function consultaNoticiaPublica($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

    public function allNoticia($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

    public function consultaNoticiaPrivado($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top,
            array(
                "noticia.codigo" => "",
                "noticia.data_cad " => "",
                "noticia.titulo" => "",
                "noticia.resumo" => "",
                "noticia.conteudo" => "",
                "noticia.imagem" => "",
                "noticia.autor" => "",
                "noticia.status" => "",
                "noticia.publica" => "",

                "permissaoNoticia.codigoNoticia" => "",
                "permissaoNoticia.codigoGrupo" => ""
            ),
            $tabela,
            "INNER JOIN permissaoNoticia ON noticia.codigo = permissaoNoticia.codigoNoticia",
            $where, $and, $orderby, $limit);
            
    }


//  alterado
     public function consultarTodasNoticiasPublica($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }


//  alterado
    public function consultarTodasNoticiasPrivado($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
   
        return $this->readPaginate($top,
            array(
                "noticia.codigo" => "",
                "noticia.data_cad " => "",
                "noticia.titulo" => "",
                "noticia.resumo" => "",
                "noticia.conteudo" => "",
                "noticia.imagem" => "",
                "noticia.autor" => "",
                "noticia.status" => "",
                "noticia.publica" => "",

                "permissaoNoticia.codigoNoticia" => "",
                "permissaoNoticia.codigoGrupo" => ""
            ),
            $tabela,
            "INNER JOIN permissaoNoticia ON noticia.codigo = permissaoNoticia.codigoNoticia",
            $where, $and, $orderby, $limit);

            
    }


}