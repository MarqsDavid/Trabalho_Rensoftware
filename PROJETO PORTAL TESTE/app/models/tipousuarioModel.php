<?php

class tipousuarioModel extends Model
{
    public $_tabela = "tipoUsuario";

    public function consultaTipoUsuario($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "tipoUsuario.codigo" => "",
                "tipoUsuario.nome" => "",
                "tipoUsuario.status" => "",
                "tipoEntidade.codigo AS codigoTipoEntidade" => "",
                "tipoEntidade.nome AS nomeTipoEntidade" => ""
            ),
            $tabela,
            "INNER JOIN tipoEntidade ON tipoEntidade.codigo = tipoUsuario.tipo_entidade",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function listaGrupoPorPermissao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "tipoUsuario.codigo" => "",
                "tipoUsuario.nome" => "",
                "tipoUsuario.status" => "",
                "tipoEntidade.codigo AS codigoTipoEntidade" => "",
                "tipoEntidade.nome AS nomeTipoEntidade" => "",
                "count(usuario.tipo_usuario) as totalUsuario" => ""
            ),
            $tabela,
            "INNER JOIN tipoEntidade ON tipoEntidade.codigo = tipoUsuario.tipo_entidade left join usuario on tipoUsuario.codigo = usuario.tipo_usuario",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaGrupos($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
