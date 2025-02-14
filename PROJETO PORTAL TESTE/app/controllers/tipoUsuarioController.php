<?php

class tipoUsuario extends Controller
{
    public function index_Action()
    {
        $this->VerificaAcao(1);

        $tipoUsuario = new tipousuarioModel();
        $listaTipoUsuario = $tipoUsuario->consultaTipoUsuario(null, null, null, null, null, null, null, null);
        $dados['listaTipoUsuario'] = $listaTipoUsuario;

        $listaUsuarioMaster = $tipoUsuario->consultaTipoUsuario(null, null, null, null, "tipoUsuario.nome LIKE '%MASTER%'", null, null, null);
        $dados['listaUsuarioMaster'] = $listaUsuarioMaster;

        $tipoEntidade = new tipoEntidadeModel();
        $listaTipoEntidade = $tipoEntidade->consultaTipoEntidade(null, null, null, null, 'tipoEntidade.status = 1', null, null, null);
        $dados['listaTipoEntidade'] = $listaTipoEntidade;

        $this->view('datatipousuario', $dados);

    }

    public function gravar()
    {
        if ($this->VerificaAcao(2) == true)
        {

            $tipoEntidade = $_POST['tipoGrupoEntidade'];
            if (isset($_POST['tipoGrupoEntidade']))
            {

                $tipoGrupo = $tipoEntidade;
            }
            else
            {
                $tipoGrupo = $this->auth->userData('tipo_usuario');
                //se o tipo de entidade for um mais a empresa for a matriz, ao inves de cadastrar o grupo com o tipo de entidade 1 é cadastrado com o tipo 5
                if ($tipoGrupo == 1 && $_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
                {
                    $tipoGrupo = 5;
                }

            }

            $ver = new verificaModel();
            $res = $ver->DadosVerifica('tipoUsuario', 'nome=' . '"' . $_POST['nome'] . '"');
            if ($res == TRUE)
            {

                header("Location: /tipoUsuario/index/" . date('Y') . "/9/ac/2/msg/Já existe um grupo de usuário com esse nome!/status/0");
                exit;

            }
            else
            {

                $db = new tipousuarioModel();
                $db->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "nome" => ($_POST['nome']),
                    "status" => 1,
                    "tipo_entidade" => $tipoGrupo
                ));

                header("Location: /tipoUsuario/index/" . date('Y') . "/9/ac/3/msg/Cadastro efetuada com sucesso!/status/1");
            }
        }
    }

    public function alterar()
    {
        if ($this->VerificaAcao(3) == true)
        {

            $tipoEntidade = $_POST['tipoGrupoEntidade'];
            if (isset($_POST['tipoGrupoEntidade']))
            {

                $tipoGrupo = $tipoEntidade;
            }
            else
            {
                $tipoGrupo = $this->auth->userData('tipo_usuario');
                //se o tipo de entidade for um mais a empresa for a matriz, ao inves de cadastrar o grupo com o tipo de entidade 1 é cadastrado com o tipo 5
                if ($tipoGrupo == 1 && $_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
                {
                    $tipoGrupo = 5;
                }

            }

            $db = new tipousuarioModel();
            $db->update(null, array(
                "nome" => $_POST['nome'],
                "tipo_entidade" => $tipoGrupo
            ),
                "codigo=" . $this->getParam('cod'));

            header("Location: /tipoUsuario/index/" . date('Y') . "/9/ac/3/msg/Alteração efetuada com sucesso!/status/1");
        }
    }

    public function atualizaStatus()
    {
        if ($this->VerificaAcao(3) == true)
        {

            $db = new tipousuarioModel();
            $db->update(null, array(
                "status" => $this->getParam('status')
            ),
                "codigo=" . $this->getParam('codPagina'));

            header("Location: /tipoUsuario/index/" . date('Y') . "/9/ac/3/msg/Alteração efetuada com sucesso!/status/1");
        }
    }

    public function relatorioPermissaoGeral()
    {
        $tipoUsuario = new tipousuarioModel();
        $listaTipoUsuario = $tipoUsuario->consultaGrupos(null, null, null, null, 'status = 1', null, 'nome asc', null);
        $dados['grupos'] = $listaTipoUsuario;

        $paginas = new paginaModel();
        $listaPagina = $paginas->consultaPagina(null, null, null, null, 'status = 1', null, 'codigo ASC', null);

        $acoes = new acoesModel();
        $listaAcoes = $acoes->consultaAcoes(null, null, null, null, 'acoes.status = 1', null, 'acoes.codigo ASC', null);

        $permissaoPagina = new sugestaoPermissaoGrupoModel();
        foreach ($listaPagina as $keyPagina => $pagina)
        {

            $listaPermissaoPagina = $permissaoPagina->consultaPermissaoGrupo(null,
                ['u.tipo_usuario as grupo' => '', 'count(u.codigo) as totalUsuario' => ''],
                'permissoesPagina pp',

                'inner join usuario u on u.codigo = pp.codigo_usuario
                inner join sugestaoPermissaoGrupo sp on pp.codigo_pagina = sp.codigo_pagina and u.tipo_usuario = sp.codigo_grupo
               ',

                'pp.codigo_pagina =' . $pagina['codigo'] . ' and u.status != 2',

                'group by u.tipo_usuario',
                'pp.codigo_pagina asc', null);

            $listaPagina[$keyPagina]['permissaoPagina'] = $listaPermissaoPagina;
        }

        $permissaoAcao = new sugestaoPermissaoAcaoModel();
        foreach ($listaAcoes as $keyAcao => $acao)
        {

            $listaPermissaoAcao = $permissaoPagina->consultaPermissaoGrupo(null,
                ['u.tipo_usuario as grupo' => '', 'count(u.codigo) as totalUsuario' => ''],
                'permissoesAcoes pa',

                'inner join usuario u on u.codigo = pa.codigo_usuario
                inner join sugestaoPermissaoAcao sp on pa.tipo_acao = sp.tipo_acao and u.tipo_usuario = sp.codigo_grupo
               ',

                'pa.tipo_acao =' . $acao['codigo'] . ' and u.status != 2',

                'group by u.tipo_usuario',
                'pa.tipo_acao asc', null);

            $listaAcoes[$keyAcao]['permissaoAcao'] = $listaPermissaoAcao;
        }

        $dados['listaPagina'] = $listaPagina;
        $dados['listaAcao'] = $listaAcoes;

        $this->view('templateRelatorio/permissaoUsuario/permissaoGeralGrupo', $dados);
    }
}