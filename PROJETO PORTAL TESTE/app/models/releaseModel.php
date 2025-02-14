<?php

class releaseModel extends Model
{

    public $_tabela = "gp_release";

    public function listaRelease($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit, $registroPorPagina, $paginaAtual, $total)
    {

        return $this->readPaginateServico($top,
            ["gp_release.codigo" => "",
                "gp_release.nome" => "",
                "DATE_FORMAT(gp_release.data_cadastro, '%d/%m/%Y') as data_cadastro" => "",
                "gp_projeto.nome as projeto" => "",
                "gp_statusRelease.codigo as codigoStatus" => "",
                "gp_statusRelease.nome as status" => ""
            ],
            $tabela,
            'inner join gp_projeto on gp_release.id_projeto = gp_projeto.codigo         
            inner join gp_statusRelease on gp_release.id_status_release = gp_statusRelease.codigo',
            $where, $and, $orderby, $limit, $registroPorPagina, $paginaAtual, $total);
    }

    public function getRelease($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        return $this->readPaginate($top, [
            "gp_release.codigo" => "",
            "gp_release.nome" => "",
            "gp_release.data_cadastro as data_cadastro" => "",
            "gp_statusRelease.codigo as codigoStatus" => "",
            "gp_statusRelease.nome as status" => ""
        ], $tabela,
            'inner join gp_statusRelease on gp_release.id_status_release = gp_statusRelease.codigo',
            $where, $and, 'gp_release.codigo desc', $limit);
    }

    public function dadosEditar($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

    public function getreleaseajax($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

}