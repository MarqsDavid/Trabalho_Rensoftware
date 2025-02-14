<?php

class paginaModel extends Model
{
    public $_tabela = "pagina";

    public function consultaPagina($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaPermissaoGrupo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "pagina.codigo" => "",
                "pagina.codigo_visualizacao" => "",
                "pagina.nome" => "",
                "pagina.url" => "",
                "pagina.icone" => "",
                "pagina.tipo_link" => "",
                "pagina.target" => "",
                "pagina.status" => "",
                "pagina.acesso_apenas_matriz" => ""
            ],
            $tabela,
            'inner join sugestaoPermissaoGrupo on sugestaoPermissaoGrupo.codigo_pagina = pagina.codigo',
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaPaginaWebApp($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array("pagina.codigo" => "",
                "pagina.codigo_visualizacao" => "",
                "pagina.nome" => "",
                "pagina.url" => "",
                "pagina.icone" => "",
                "pagina.tipo_link" => "",
                "pagina.target" => "",
                "pagina.status" => "",
                "pagina.codigo_sistema_web" => "",

                "aplicacao_web.codigo AS codigoWeb" => "",
                "aplicacao_web.aplicacao" => ""
            ),
            $tabela,
            "JOIN aplicacao_web ON aplicacao_web.codigo = pagina.codigo_sistema_web",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaPaginaVinculadaCat($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "pagina.codigo" => "",
                "pagina.codigo_visualizacao" => "",
                "pagina.nome" => "",
                "pagina.url" => "",
                "pagina.icone" => "",
                "pagina.tipo_link" => "",
                "pagina.target" => "",
                "pagina.status" => "",
                "pagina.codigo_sistema_web" => "",

                "aplicacao_web.codigo AS codigoWeb" => "",
                "aplicacao_web.aplicacao" => "",
                "relCategoriaPagina.codigo_pai" => ""
            ),
            $tabela,
            "JOIN aplicacao_web ON aplicacao_web.codigo = pagina.codigo_sistema_web
            JOIN relCategoriaPagina ON relCategoriaPagina.codigo_pagina = pagina.codigo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }
}
