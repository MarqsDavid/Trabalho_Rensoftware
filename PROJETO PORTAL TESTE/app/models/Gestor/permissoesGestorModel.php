<?php

class permissoesGestorModel extends Model
{
    // tabela inicial, porém estará sujeitas a mudaças contantemente
    public $_tabela = "tipoUsuario";

    // listando todos os grupos
    public function listaGrupoPorPermissao($top, $colunas, $tabela, $join, $where, $and, $registroPorPagina, $orderby)
    {
        return $this->readPaginate(
            $top,
            [
                "tipoUsuario.codigo as codigo" => "", 
                "concat(tipoUsuario.nome,' - ',tipoEntidade.nome) nome" => "",
                "count(1) quantidadeUsuario" => ""
            ],
            $tabela,
            "
                INNER JOIN tipoEntidade ON tipoEntidade.codigo = tipoUsuario.tipo_entidade
                LEFT JOIN usuario ON usuario.tipo_usuario = tipoUsuario.codigo
            ",
            "tipoUsuario.status = 1 and tipoEntidade.codigo = 5 AND {$where}",
            "GROUP BY tipoUsuario.codigo",
            "tipoUsuario.nome",
            $registroPorPagina
        );
    }

    // Função responsavel para listar todos os usuário do sistema
    public function consultaUsuarioPorGrupo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "usuario.codigo codigo" => "", 
                "funcionario.nome nome" => "", 
                "usuario.tipo_usuario tipo" => ""
            ],
            "usuario", //Tabela de usuários
            "
                INNER JOIN tipoUsuario ON tipoUsuario.codigo  = usuario.tipo_usuario 
                INNER JOIN tipoEntidade ON tipoEntidade.codigo = tipoUsuario.tipo_entidade 
                INNER JOIN funcionario  ON funcionario.codigo  = usuario.codigo_funcionario
            ",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    // Este método é responsável por selecionar um usuario
    public function consultaUsuario($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "codigo" => "",
                "tipo_usuario" => ""
            ],
            "usuario", //Tabela de usuários
            $join,
            $where,
            $and,
            $orderby,
            1
        );
    }

    public function consultaUsuarioAll($colunas, $join, $where, $orderby, $registroPorPagina)
    {
        return $this->readPaginate(null, $colunas, "usuario", $join, $where, "GROUP BY usuario.codigo", $orderby, $registroPorPagina);
    }

    // Mostrando as permissões de páginas por grupos
    public function consultaPermissaoPaginaGrupo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $settinUsuario = new usuarioModel();
        $listaPaginaPorGrupo = $this->listarPagina();
        $paginasPermitidas = $this->Read($top, ['codigo_pagina' => ''], "sugestaoPermissaoGrupo", $join, 'codigo_grupo =' . $where . " and moduloGestor = 's'", $and, $limit, $orderby);
        $paginasPermitidas = array_column($paginasPermitidas, 'codigo_pagina');
        $acoesPaginas = [];

        foreach ($listaPaginaPorGrupo as $key => $paginasSistema)
        {
            $getAcoesPorPagina = $settinUsuario->read(
                null, ['codigo' => '', 'nome' => ''], 'acoes_gestor', null, " codigo_pagina = {$paginasSistema['codigo']} and status = 1"
            );

            $listaPaginaPorGrupo[$key]['acoes_gestor'] = [];

            if (count($getAcoesPorPagina) > 0)
            {
                foreach ($getAcoesPorPagina as $chave => $getAction)
                {
                    $listaPaginaPorGrupo[$key]['acoes_gestor'][] = [
                        'codigo' => $getAction['codigo'],
                        'nome' => $getAction['nome'],
                    ];

                    $acoesPermitidas = $this->Read(
                        null, ['tipo_acao' => ''], "sugestaoPermissaoAcao", null, "codigo_grupo = {$where} and tipo_acao = {$getAction['codigo']} and moduloGestor = 's'"
                    );
                    $acoesPermitidasArr = array_column($acoesPermitidas, 'tipo_acao');

                    if (in_array($getAction['codigo'], $acoesPermitidasArr))
                    {
                        $listaPaginaPorGrupo[$key]['acoes_gestor'][$chave]['checked'] = 'checked';
                    }
                    else
                    {
                        $listaPaginaPorGrupo[$key]['acoes_gestor'][$chave]['checked'] = '';
                    }
                }

            }

            if (in_array($paginasSistema['codigo'], $paginasPermitidas))
            {
                $listaPaginaPorGrupo[$key]['paginaChecada'] = "checked";
            }
            else
            {
                $listaPaginaPorGrupo[$key]['paginaChecada'] = "";
            }
        }
        return $listaPaginaPorGrupo;
    }

    // Mostrando as permissões de ações por grupos
    public function consultaPermissaoAcaoGrupo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $listaAcaoPorGrupo = $this->listarAcoes( null, null, null, null, null, null, null, null);
        $acoesPermitidas = $this->Read(null, ['tipo_acao' => ''], "sugestaoPermissaoAcao", null, "codigo_grupo =" . $where . " and moduloGestor = 's'");
        $acoesPermitidas = array_column($acoesPermitidas, 'tipo_acao');

        foreach ($listaAcaoPorGrupo as $key => $acaoSistema)
        {
            if (in_array($acaoSistema['tipo_acao'], $acoesPermitidas))
            {
                $listaAcaoPorGrupo[$key]['acaoChecada'] = "checked";
            }
            else
            {
                $listaAcaoPorGrupo[$key]['acaoChecada'] = "";
            }
        }
        return $listaAcaoPorGrupo;
    }

    // Mostrando as permissões de páginas por usuários
    public function consultaPermissaoPaginaUsuario($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $limit = null, $orderby = null)
    {
        $paginasPermitidas = $this->read(null, ["codigo_pagina" => ""], "permissoesPagina", null, "codigo_usuario = {$where} and moduloGestor = 's'", $and, $limit, $orderby);
        $paginasPermitidas = array_column($paginasPermitidas, 'codigo_pagina');
        
        $listaPaginaPorUsuario = $this->listarPagina();

        foreach ($listaPaginaPorUsuario as $key => $paginasSistema)
        {
            $listaPaginaPorUsuario[$key]['paginaChecada'] = in_array($paginasSistema['codigo'], $paginasPermitidas) ? "checked" : "";
        }

        return $listaPaginaPorUsuario;
    }

    // Mostrando as permissões de ações por usuários
    public function consultaPermissaoAcaoUsuario($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $listaAcaoPorUsuario = $this->listarAcoes();
        $acoesPermitidas = $this->Read(null, ['tipo_acao' => ''], "permissoesAcoes", null, 'codigo_usuario = ' . $where . " and moduloGestor = 's'", $and, $limit, $orderby);
        $acoesPermitidas = array_column($acoesPermitidas, 'tipo_acao');

        foreach ($listaAcaoPorUsuario as $key => $acaoSistema)
        {
            if (in_array($acaoSistema['tipo_acao'], $acoesPermitidas))
            {
                $listaAcaoPorUsuario[$key]['acaoChecada'] = "checked";
            }
            else
            {
                $listaAcaoPorUsuario[$key]['acaoChecada'] = "";
            }
        }
        return $listaAcaoPorUsuario;
    }

    public function listPermissionUser($usuario)
    {
        return $this->Read(null, ['codigo_acoes' => ''], "permissoes_acoes_gestor", null, "codigo_usuario = {$usuario}", null, null, null);
    }

    // Tabelas genericas que servirá como base para outras tabelas
    public function listarPagina($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $orderby = null, $limit = null)
    {
        return $this->Read($top, $colunas, "pagina", $join, " moduloGestor = 's' and status = 1", $and, 'ordenacao asc', $limit);
    }

    // Tabelas genericas que servirá como base para outras tabelas
    public function listarAcoes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, "acoes", $join, " moduloGestor = 's'", $and, $limit, $orderby);
    }
}
