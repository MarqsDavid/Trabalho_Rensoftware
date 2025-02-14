<?php

class usuarioModel extends Model
{
    public $_tabela = "usuario";

    public function consultaUsuarioAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaUsuario($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "usuario.codigo" => "",
                "usuario.email" => "",
                "usuario.senha_temps" => "",
                "usuario.token" => "",
                "usuario.url_token" => "",
                "usuario.tipo_usuario" => "",
                "usuario.codigo_funcionario" => "",
                "usuario.status" => "",

                "tipoUsuario.codigo AS codigotipousuario" => "",
                "tipoUsuario.nome   AS nometipousuario" => "",
                "tipoUsuario.status AS statusGrupo" => "",

                "tipoEntidade.nome AS nomeTipoEntidade" => "",


                "funcionario.codigo AS codigofuncionario" => "",
                "funcionario.imagem AS imagem" => "",
                "funcionario.nome AS nomefuncionario" => "",
                "funcionario.nascimento" => "",
                "funcionario.codigo_unidade" => "",
                "funcionario.bairro" => "",
                "funcionario.cep" => "",
                "funcionario.cnpj_cpf" => "",
                "funcionario.codigo_cidade" => "",
                "funcionario.email AS emailFuncionario" => "",
                "funcionario.endereco" => "",
                "funcionario.fone" => "",
                "funcionario.codigo_contabilidade" => "",
                "funcionario.celular" => "",
                "funcionario.crc" => "",
                "funcionario.tipo_entidade" => "",
                "funcionario.observacao" => "",

                "cliente.representante_codigo" => "",
                "cliente.token as tokenCliente" => "",

                "cargo.codigo AS nomeCargo" => "",
                "cargo.nome   AS nomeCargo" => "",

                "cidade.nome AS nomeCidade" => "",
                "cidade.codigo_uf" => "",

                "uf.codigo AS codigoEstado" => "",
                "uf.sigla" => ""

            ),
            $tabela,
            "INNER JOIN tipoUsuario  ON tipoUsuario.codigo       = usuario.tipo_usuario      
                         INNER JOIN tipoEntidade ON tipoEntidade.codigo      = tipoUsuario.tipo_entidade
                         INNER JOIN funcionario ON funcionario.codigo        = usuario.codigo_funcionario
                         INNER JOIN cliente     ON cliente.codigo            = funcionario.codigo_cliente
                         INNER JOIN cargo       ON funcionario.codigo_cargo  = cargo.codigo
                         INNER JOIN cidade      ON funcionario.codigo_cidade = cidade.codigo
                         INNER JOIN uf          ON uf.codigo                 = cidade.codigo_uf",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaUsuarioAtualizaPermissao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "usuario.codigo" => "",
                "usuario.tipo_usuario" => ""
            ),
            $tabela,
            $join,
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaUsuarioAtualizaNotificacao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "usuario.codigo" => "",
                "usuario.email" => "",
                "usuario.tipo_usuario" => "",
                "usuario.codigo_funcionario" => "",

                "funcionario.tipo_entidade" => "",
                "funcionario.nome" => "",
                "funcionario.celular" => "",
                "funcionario.codigo_unidade" => "",
                "funcionario.codigo_cliente" => "",
                "funcionario.codigo_contabilidade" => "",
                "funcionario.codigo_parceiro" => "",

                "tipoUsuario.nome AS grupoUsuario" => ""
            ),
            $tabela,
            "INNER JOIN funcionario ON funcionario.codigo = usuario.codigo_funcionario
                        INNER JOIN tipoUsuario ON tipoUsuario.codigo  = usuario.tipo_usuario",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaUsuarioPerfil($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "usuario.codigo AS codigoUsuario" => "",
                "usuario.email AS emailUsuario" => "",

                "funcionario.nome AS nomefuncionario" => "",
                "funcionario.imagem" => "",
                "funcionario.celular celularFuncionario" => "",

                "tipoUsuario.codigo AS codigoTipoUsuario" => "",
                "tipoUsuario.nome AS nomeTopoUsuario" => "",
                "cargo.nome AS nomeCargo" => "",
            ),
            $tabela,
            "INNER JOIN funcionario ON funcionario.codigo = usuario.codigo_funcionario
                 INNER JOIN tipoUsuario ON tipoUsuario.codigo = usuario.tipo_usuario
                 INNER JOIN cargo       ON cargo.codigo       = funcionario.codigo_cargo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaUsuarioPaginacao($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->ReadPaginate(
            $top,
            array(
                "usuario.codigo" => "",
                "usuario.email" => "",
                "usuario.senha_temps" => "",
                "usuario.token" => "",
                "usuario.url_token" => "",
                "usuario.tipo_usuario" => "",
                "usuario.codigo_funcionario" => "",
                "usuario.status" => "",

                "tipoUsuario.codigo AS codigotipousuario" => "",
                "tipoUsuario.nome   AS nometipousuario" => "",
                "tipoUsuario.status AS statusGrupo" => "",

                "tipoEntidade.nome AS nomeTipoEntidade" => "",


                "funcionario.codigo AS codigofuncionario" => "",
                "funcionario.imagem AS imagem" => "",
                "funcionario.nome AS nomefuncionario" => "",
                "funcionario.nascimento" => "",
                "funcionario.codigo_unidade" => "",
                "funcionario.bairro" => "",
                "funcionario.cep" => "",
                "funcionario.cnpj_cpf" => "",
                "funcionario.codigo_cidade" => "",
                "funcionario.email AS emailFuncionario" => "",
                "funcionario.endereco" => "",
                "funcionario.fone" => "",
                "funcionario.codigo_contabilidade" => "",
                "funcionario.celular" => "",
                "funcionario.crc" => "",
                "funcionario.tipo_entidade" => "",
                "funcionario.observacao" => "",

                "cliente.representante_codigo" => "",
                "cliente.token as tokenCliente" => "",

                "cargo.codigo AS nomeCargo" => "",
                "cargo.nome   AS nomeCargo" => "",

                "cidade.nome AS nomeCidade" => "",
                "cidade.codigo_uf" => "",

                "uf.codigo AS codigoEstado" => "",
                "uf.sigla" => ""
            ),
            $tabela,
            "
                INNER JOIN tipoUsuario  ON tipoUsuario.codigo       = usuario.tipo_usuario
                INNER JOIN tipoEntidade ON tipoEntidade.codigo      = tipoUsuario.tipo_entidade
                INNER JOIN funcionario ON funcionario.codigo        = usuario.codigo_funcionario
                INNER JOIN cliente     ON cliente.codigo            = funcionario.codigo_cliente
                INNER JOIN cargo       ON funcionario.codigo_cargo  = cargo.codigo
                INNER JOIN cidade      ON funcionario.codigo_cidade = cidade.codigo
                LEFT JOIN uf           ON cidade.codigo_uf          = uf.codigo
            ",
            $where,
            $and,
            $orderby,
            $limit
        );
    }


    public function consultaUsuarioSemPaginacao($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->Read(
            $top,
            array(
                "usuario.codigo" => "",
                "usuario.email" => "",
                "usuario.senha_temps" => "",
                "usuario.token" => "",
                "usuario.url_token" => "",
                "usuario.tipo_usuario" => "",
                "usuario.codigo_funcionario" => "",
                "usuario.status" => "",

                "tipoUsuario.codigo AS codigotipousuario" => "",
                "tipoUsuario.nome   AS nometipousuario" => "",
                "tipoUsuario.status AS statusGrupo" => "",

                "tipoEntidade.nome AS nomeTipoEntidade" => "",


                "funcionario.codigo AS codigofuncionario" => "",
                "funcionario.imagem AS imagem" => "",
                "funcionario.nome AS nomefuncionario" => "",
                "funcionario.nascimento" => "",
                "funcionario.codigo_unidade" => "",
                "funcionario.bairro" => "",
                "funcionario.cep" => "",
                "funcionario.cnpj_cpf" => "",
                "funcionario.codigo_cidade" => "",
                "funcionario.email AS emailFuncionario" => "",
                "funcionario.endereco" => "",
                "funcionario.fone" => "",
                "funcionario.codigo_contabilidade" => "",
                "funcionario.celular" => "",
                "funcionario.crc" => "",
                "funcionario.tipo_entidade" => "",
                "funcionario.observacao" => "",

                "cliente.representante_codigo" => "",
                "cliente.token as tokenCliente" => "",

                "cargo.codigo AS nomeCargo" => "",
                "cargo.nome   AS nomeCargo" => "",

                "cidade.nome AS nomeCidade" => "",
                "cidade.codigo_uf" => "",

                "uf.codigo AS codigoEstado" => "",
                "uf.sigla" => ""
            ),
            $tabela,
            "
                INNER JOIN tipoUsuario  ON tipoUsuario.codigo       = usuario.tipo_usuario
                INNER JOIN tipoEntidade ON tipoEntidade.codigo      = tipoUsuario.tipo_entidade
                INNER JOIN funcionario ON funcionario.codigo        = usuario.codigo_funcionario
                INNER JOIN cliente     ON cliente.codigo            = funcionario.codigo_cliente
                INNER JOIN cargo       ON funcionario.codigo_cargo  = cargo.codigo
                INNER JOIN cidade      ON funcionario.codigo_cidade = cidade.codigo
                LEFT JOIN uf           ON cidade.codigo_uf          = uf.codigo
            ",
            $where,
            $and,
            $orderby,
            $limit
        );
    }








    public function getUsuarioLogado($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function selecionarUsuarioFluxoEasyRen($where)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
