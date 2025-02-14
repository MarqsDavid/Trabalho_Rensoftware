<?php

class atalhoMenuUsuarioModel extends Model
{
    public $_tabela = "atalhoMenuUsuario";

    public function consultaAtalhos($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "atalhoMenuUsuario.codigo as codigoAtalho" => "",
                "atalhoMenuUsuario.codigo_usuario" => "",
                "pagina.codigo" => "",
                "pagina.url" => "",
                "pagina.nome" => "",
                "pagina.icone" => "",
                "pagina.target" => ""
            ],
            $tabela,
            'inner join pagina on atalhoMenuUsuario.codigo_pagina = pagina.codigo',
            $where,
            $and,
            $limit,
            $orderby
        );
    }
}
