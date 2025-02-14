<?php

class notaDeVersaoModel extends Model
{
    public $_tabela = "gp_notaVersao";

    public function listaVersoes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, "codigo DESC", 100);
    }

    public function listaItensNotaBuscar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function listaEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    /**
     * Exclusivo para nova implmentação do módulo de nota de versão
     */

    //public $_tabela = "NotaDeVersao.wp_posts";

    //public function listaVersoes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    //{
    //    return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    //}


    //public function listaItemNotaBuscar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    //{
    //    return $this->read($top, [
    //        'wp_pai.ID as ID'                    =>'',
    //        'wp_pai.post_title as post_title'    =>'',
    //        'wp_pai.post_content as post_content'=>'',

    //        'wep_p.post_title as post_title_pai' =>'',
    //        'wep_p.post_modified as data_pai'    =>'',

    //    ], "NotaDeVersao.wp_posts wp_pai", 
    //    "inner join NotaDeVersao.wp_posts wep_p on wep_p.ID = wp_pai.post_parent"
    //    , $where, $and, $limit, $orderby);
    //}
}
