<?php

class usuarioPermissoes extends Controller
{
    public function index_Action()
    {
        if ($this->VerificaAction(5) == true)
        {
            $grupo = new tipousuarioModel();
            $dados['listaTipoUsuario'] = $grupo->listaGrupoPorPermissao(null, null, null, null, 'tipoUsuario.status = 1', 'group by tipoUsuario.nome', 'tipoUsuario.nome ASC', null);

            $this->view('usuarioPermissoes', $dados);
        }
        else
        {
            header("Location: /login/index/ac/2/msg/Acesso negado!/status/0");
        }
    }

    public function listaPermissoes()
    {
        $parametroGet = $this->getQueryStrinParametro($_SERVER[REQUEST_URI]);

        if (isset($parametroGet['grupo']))
        {
            $this->VerificaAcao(5);
            $idGrupo = $this->descriptografaParametro($parametroGet['grupo']);

            $usuario = new usuarioModel();
            $listaUsuario = $usuario->consultaUsuario(null, null, null, null, 'usuario.status != 2 and usuario.tipo_usuario = ' . $idGrupo, null, null, null);
            $usuarios = implode(',', array_column($listaUsuario, 'codigo'));

            //consulta permissoes de ação do grupo
            $acoes = new sugestaoPermissaoAcaoModel();
            $acoesPermitidas = $acoes->consultaPermissaoAcao(null, ['tipo_acao' => ''], null, null, "codigo_grupo =" . $idGrupo . " and moduloGestor = 'n'", null, null, null);
            $acoesPermitidas = array_column($acoesPermitidas, 'tipo_acao');

            //consulta permissoes de pagina do grupo
            $paginas = new sugestaoPermissaoGrupoModel();
            $paginasPermitidas = $paginas->consultaPermissaoGrupo(null, ['codigo_pagina' => ''], null, null, 'codigo_grupo =' . $idGrupo . " and moduloGestor = 'n'", null, null, null);
            $paginasPermitidas = array_column($paginasPermitidas, 'codigo_pagina');
        }
        else
        {
            $idUsuario = $this->descriptografaParametro($parametroGet['usuario']);
            $usuarios = $idUsuario;

            $usuario = new usuarioModel();
            $dadosUsuario = $usuario->consultaUsuarioPerfil(null, null, null, null, 'usuario.codigo = ' . $idUsuario, null, null, null);
            $dados['usuario'] = $dadosUsuario;
            $idGrupo = $dadosUsuario[0]['codigoTipoUsuario'];

            //consulta permissoes de ação do usuario
            $usuarioPermissoesAcoes = new permissoesAcoesModel();
            $listaUsuarioPermissoesAcoes = $usuarioPermissoesAcoes->consultaPermissaoAcoes(null, ['tipo_acao' => ''], null, null, 'codigo_usuario = ' . $usuarios . " and moduloGestor = 'n'", null, null, null);
            $acoesPermitidas = array_column($listaUsuarioPermissoesAcoes, 'tipo_acao');

            //consulta permissoes de pagina do usuario
            $usuarioPermissoesPagina = new permissoesPaginaModel();
            $paginasPermitidas = $usuarioPermissoesPagina->consultaPermissaoPagina(null, ['codigo_pagina' => ''], null, null, 'codigo_usuario = ' . $usuarios . " and moduloGestor = 'n'", null, null, null);
            $paginasPermitidas = array_column($paginasPermitidas, 'codigo_pagina');
        }

        //pesquisa os grupos dos usuários selecionados
        $tipoUsuario = new tipousuarioModel();
        $listaTipoUsuario = $tipoUsuario->consultaTipoUsuario(null, null, null, null, 'tipoUsuario.codigo = ' . $idGrupo, null, null, null);
        $dados['grupo'] = $listaTipoUsuario;

        //pesquisa a tabela de ações e compara pra ver quais ações os usuarios tem
        $acoes = new acoesModel();
        $listaAcoes = $acoes->consultaAcoes(null, null, null, null, " moduloGestor = 'n'", null, 'nome asc', null);

        foreach ($listaAcoes as $acaoSistema)
        {
            if (in_array($acaoSistema['tipo_acao'], $acoesPermitidas))
            {
                $listaAcaoPermitida[] = array("codigo" => $acaoSistema['codigo'], "nome" => $acaoSistema['nome']);
            }
            else
            {
                //aqui verifica para que só sejam carregadas na lista as ações que este usuario também possua setadas pra ele
                if ($this->VerificaAction($acaoSistema['codigo']) == true)
                {
                    $listaAcaoNaoPermitida[] = array("codigo" => $acaoSistema['codigo'], "nome" => $acaoSistema['nome']);
                }
            }
        }

        //consulta permissoes de paginas
        $paginas = new paginaModel();
        $listaPagina = $paginas->consultaPaginaWebApp(null, null, null, null, " moduloGestor = 'n'", null, 'nome ASC', null);

        foreach ($listaPagina as $paginasSistema)
        {
            if (in_array($paginasSistema['codigo'], $paginasPermitidas))
            {
                $listaPaginasPermitidas[] = array("codigo" => $paginasSistema['codigo'], "nome" => $paginasSistema['nome'], "icone" => $paginasSistema['icone']);
            }
            else
            {
                //aqui verifica se o usuario que esta moderando possui a pagina a ser impressa. Pois nenhum usuario pode conceder uma permissao que nem ele mesmo tenha
                if ($this->VerificaPage($paginasSistema['codigo']) == true)
                {
                    $listaPaginasNaoPermitidas[] = array("codigo" => $paginasSistema['codigo'], "nome" => $paginasSistema['nome'], "icone" => $paginasSistema['icone']);
                }
            }
        }

        //se tiver editando um usuario individual ao inves de editar um grupo, a coluna da esquerda de paginas nao permitidas sera populada apenas com as paginas que o grupo pertence
        if (isset($parametroGet['usuario']))
        {
            $acoes = new acoesModel();
            $listaAcaoGrupo = $acoes->consultaPermissaoGrupo(null, null, null, null, 'sugestaoPermissaoAcao.codigo_grupo =' . $idGrupo . " and sugestaoPermissaoAcao.moduloGestor = 'n'", null, 'nome ASC', null);

            foreach ($listaAcaoGrupo as $keyAcGrupo => $valorAcGrupo)
            {
                if (in_array($valorAcGrupo['codigo'], array_column($listaAcaoPermitida, 'codigo')))
                {
                    unset($listaAcaoGrupo[$keyAcGrupo]);
                }
            }

            $listaAcaoNaoPermitida = array_unique($listaAcaoGrupo, SORT_REGULAR);
        }

        //se tiver editando um usuario individual ao inves de editar um grupo, a coluna da esquerda de paginas nao permitidas sera populada apenas com as paginas que o grupo pertence
        if (isset($parametroGet['usuario']))
        {
            $paginas = new paginaModel();
            $listaPaginaGrupo = $paginas->consultaPermissaoGrupo(null, null, null, null, 'sugestaoPermissaoGrupo.codigo_grupo =' . $idGrupo . " and sugestaoPermissaoGrupo.moduloGestor = 'n'", null, 'nome ASC', null);

            foreach ($listaPaginaGrupo as $keyPagGrupo => $valorPagGrupo)
            {
                if (in_array($valorPagGrupo['codigo'], array_column($listaPaginasPermitidas, 'codigo')))
                {
                    unset($listaPaginaGrupo[$keyPagGrupo]);
                }
            }

            $listaPaginasNaoPermitidas = array_unique($listaPaginaGrupo, SORT_REGULAR);
        }

        //listas da ações permitidas e nao permitidas
        $dados['acoesPermitidas'] = $listaAcaoPermitida;
        $dados['acoesNaoPermitidas'] = $listaAcaoNaoPermitida;

        //listas da paginas permitidas e nao permitidas
        $dados['paginasPermitidas'] = $listaPaginasPermitidas;
        $dados['paginasNaoPermitidas'] = $listaPaginasNaoPermitidas;

        $this->view('usuarioListaPermissao', $dados);
    }

    public function update()
    {
        //paginas e ações adicionadas
        $PaginaAtiva = $_POST['paginasParcialAtiva'];
        $AcaoAtiva = $_POST['acaoParcialAtiva'];

        //paginas e ações que foram removidas
        $PaginaParcialInativa = $_POST['paginasParcialInativa'];
        $AcaoParcialInativa = $_POST['acaoParcialInativa'];

        if (isset($_POST['grupo']))
        {
            $idGrupo = $_POST['grupo'];

            //valida se as permissões podem ser dadas ao grupo
            $verifica = $this->consultaPermissaoDoGrupo($_POST['grupo'], $PaginaAtiva, $AcaoAtiva);

            //consulta a lista de usuarios do grupo
            $usuario = new usuarioModel();
            $listaUsuario = $usuario->consultaUsuario(null, null, null, null, 'usuario.status != 2 and usuario.tipo_usuario = ' . $idGrupo, null, null, null);
            $usuarios = array_column($listaUsuario, 'codigo');

            $msgLogTabelaPermissoes = $_SESSION['dataEntidade'][0]['nome'] . ' | ' . date('d/m/Y h:i') . ' | Configuração de grupo';

            //chama o metodo que atualiza as permissoes
            $this->atualizaPermissao($usuarios, $verifica['paginaPermitida'], $verifica['acaoPermitida'], $PaginaParcialInativa, $AcaoParcialInativa, $msgLogTabelaPermissoes);
            //metodo que atualiza as tabelas de sugestoes de permissoes do grupo
            $this->atualizaSugestao($idGrupo, $verifica['paginaPermitida'], $verifica['acaoPermitida'], $PaginaParcialInativa, $AcaoParcialInativa, $msgLogTabelaPermissoes);

            $urlRetorno = $this->getEstadoUrl('/usuarioPermissoes/index_action');
            $inicioMsgLog = "CONFIGUROU AS PERMISSÕES DO GRUPO ID: " . $_POST['grupo'] . '<br>';
        }
        elseif (isset($_POST['usuario']))
        {
            $usuario[] = $_POST['usuario'];

            $consultaUsuario = new usuarioModel();
            $dadosUsuario = $consultaUsuario->consultaUsuarioPerfil(null, null, null, null, 'usuario.codigo = ' . $_POST['usuario'], null, null, null);
            $idGrupo = $dadosUsuario[0]['codigoTipoUsuario'];

            $msgLogTabelaPermissoes = $_SESSION['dataEntidade'][0]['nome'] . ' | ' . date('d/m/Y h:i') . ' | Configuração de usuário único';

            //valida se as permissões podem ser dadas ao grupo
            $verifica = $this->consultaPermissaoDoGrupo($idGrupo, $PaginaAtiva, $AcaoAtiva, true);

            //chama o metodo que atualiza as permissoes
            $this->atualizaPermissao($usuario, $verifica['paginaPermitida'], $verifica['acaoPermitida'], $PaginaParcialInativa, $AcaoParcialInativa, $msgLogTabelaPermissoes);

            $urlRetorno = $this->getEstadoUrl('/usuario/index_action');
            $inicioMsgLog = "CONFIGUROU AS PERMISSÕES DO USUÁRIO ID: " . $_POST['usuario'] . '<br>';
        }
        else
        {
            $titulo = 'Erro';
            $msg = "Você precisa selecionar pelo menos um usuário ou grupo de usuários";
            $classe = 'error';
            $duracao = 3000;
        }

        if (count($verifica['paginaNaoPermitida']) > 0 || count($verifica['acaoNaoPermitida']) > 0)
        {
            $titulo = 'Concluído';
            $msg = "As permissões foram atualizadas, porém algumas não foram adicionadas porque o grupo não tem permissão ou porque só podem ser atribuidas a usuários da Matriz";

            if (count($verifica['paginaNaoPermitida']) > 0)
            {
                $msg .= '<br><br><strong>Paginas não adicionadas:</strong><br>';
                $msg .= '*' . implode('; *', $verifica['paginaNaoPermitida']);
            }

            if (count($verifica['acaoNaoPermitida']) > 0)
            {
                $msg .= '<br><br><strong>Ações não adicionadas:</strong><br>';
                $msg .= '*' . implode('; *', $verifica['acaoNaoPermitida']);
            }

            $classe = 'warning';
            $duracao = 10000;

            $msgLog = $inicioMsgLog;
            $msgLog .= $msg;
            $msgLog .= '<br><br><strong>Paginas adicionadas:</strong><br>';
            $msgLog .= '*' . implode('; *', $verifica['paginaNaoPermitida']);
            $msgLog .= '<br><br><strong>Ações adicionadas:</strong><br>';
            $msgLog .= '*' . implode('; *', $verifica['acaoPermitida']);
        }
        else
        {
            $titulo = 'Concluído';
            $msg = "Atualização realizada com sucesso!";
            $classe = 'success';
            $duracao = 3000;

            $msgLog = $inicioMsgLog;
            $msgLog .= $msg;
            $msgLog .= '<br><br><strong>Paginas adicionadas:</strong><br>';
            $msgLog .= '*' . implode('; *', $verifica['paginaNaoPermitida']);
            $msgLog .= '<br><br><strong>Ações adicionadas:</strong><br>';
            $msgLog .= '*' . implode('; *', $verifica['acaoPermitida']);
        }
        //grava log
        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CONFIGURACAO DE PERMISSAO DE USUARIO', $msgLog);

        $result = array(
            "tipo" => 2,
            "modal" => true,
            "titulo" => $titulo,
            "descricao" => $msg,
            "desktop" => false,
            "tipoMsg" => $classe,
            "ocultarAuto" => false,
            "tempoDuracao" => $duracao,
            "redirecionamento" => true,
            "btnClose" => true,
            "irPara" => $urlRetorno
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    //funcao que atualiza as sugestoes de permissao do usuario
    private function atualizaSugestao($grupo, $pagina, $acao, $paginaInativa, $acaoInativa, $logTabPermissao)
    {
        $paginaInativa = implode(',', $paginaInativa);
        $acaoInativa = implode(',', $acaoInativa);

        $sugestaoPagina = new sugestaoPermissaoGrupoModel();
        $sugestaoAcao = new sugestaoPermissaoAcaoModel();

        if ($paginaInativa)
        {
            $sugestaoPagina->delete('codigo_grupo=' . $grupo . " and codigo_pagina IN ({$paginaInativa})");
        }

        if ($acaoInativa)
        {
            $sugestaoAcao->delete('codigo_grupo=' . $grupo . " and tipo_acao IN ({$acaoInativa})");
        }

        if (count($pagina) > 0)
        {
            foreach ($pagina as $page)
            {
                $sugestaoPagina->insert(null, array(
                    "codigo_grupo" => $grupo,
                    "codigo_pagina" => $page,
                    "log_edicao" => $logTabPermissao,
                    "moduloGestor" => "n",
                ));
            }
        }

        if (count($acao) > 0)
        {
            foreach ($acao as $action)
            {
                $sugestaoAcao->insert(null, array(
                    "codigo_grupo" => $grupo,
                    "tipo_acao" => $action,
                    "log_edicao" => $logTabPermissao,
                    "moduloGestor" => "n",
                ));
            }
        }
    }

    //funcao que atualiza as permissões de paginas e ações
    private function atualizaPermissao($listaUsuario, $pagina, $acao, $paginaInativa, $acaoInativa, $logTabPermissao)
    {
        $paginaInativa = implode(',', $paginaInativa);
        $acaoInativa = implode(',', $acaoInativa);
        $permissaoPagina = new permissoesPaginaModel();
        $permissaoAcao = new permissoesAcoesModel();

        if (count($listaUsuario) > 0)
        {
            foreach ($listaUsuario as $usuarios)
            {
                if ($paginaInativa)
                {
                    $permissaoPagina->delete('codigo_usuario=' . $usuarios . " and codigo_pagina IN ({$paginaInativa})");
                }

                if ($acaoInativa)
                {
                    $permissaoAcao->delete('codigo_usuario=' . $usuarios . " and tipo_acao IN ({$acaoInativa})");
                }

                if (count($pagina) > 0)
                {
                    foreach ($pagina as $page)
                    {
                        $permissaoPagina->insert(null, array(
                            "codigo_usuario" => $usuarios,
                            "codigo_pagina" => $page,
                            "log_edicao" => $logTabPermissao,
                            "moduloGestor" => "n",
                        ));
                    }
                }

                if (count($acao) > 0)
                {
                    foreach ($acao as $action)
                    {
                        $permissaoAcao->insert(null, array(
                            "codigo_acao" => $action,
                            "tipo_acao" => $action,
                            "codigo_usuario" => $usuarios,
                            "log_edicao" => $logTabPermissao,
                            "moduloGestor" => "n",
                        ));
                    }
                }
            }

            /* Thiago Barros - 11/10/2021 */
            try
            {
                $model = new Model();
                $model->update("forcaLoginUsuario", ["status" => 2], "status = 0 AND codigo_usuario = {$usuarios}");
                $model->insert("forcaLoginUsuario", [
                    "status" => 0, 
                    "codigo_usuario" => $usuarios, 
                    "data_cadastro" => date("Y-m-d H:i:s"),
                    "log" => "Alterado permissão de usuário" 
                ]);
            }
            catch (Exception $e)
            {}
        }
    }

    private function getTipoUsuario($usuarios)
    {
        $usuario = new usuarioModel();
        $usuarioGrupo = $usuario->consultaUsuarioAtualizaPermissao(null, null, null, null, 'codigo IN (' . $usuarios . ')', null, null, null);

        foreach ($usuarioGrupo as $userGrupo)
        {
            $grupo[] = $userGrupo['tipo_usuario'];
        }

        return array_unique($grupo);
    }

    public function consultaPermissaoDoGrupo($idGrupo, $paginasGravar, $acoesGravar, $configurandoUsuarioIndividual = false)
    {
        $permissaoPagina = new sugestaoPermissaoGrupoModel();
        $listaPerPagina = $permissaoPagina->consultaPermissaoGrupo(null, null, null, null, "codigo_grupo =" . $idGrupo . " and moduloGestor = 'n'", null, null, null);
        $listaPerPagina = array_column($listaPerPagina, 'codigo_pagina');

        $permissaoAcao = new sugestaoPermissaoAcaoModel();
        $listaPerAcao = $permissaoAcao->consultaPermissaoAcao(null, null, null, null, "codigo_grupo =" . $idGrupo . " and moduloGestor = 'n'", null, null, null);
        $listaPerAcao = array_column($listaPerAcao, 'tipo_acao');

        //consulta dados do grupo para verificar se o grupo pertence a matriz
        $grupo = new tipousuarioModel();
        $dadosGrupo = $grupo->consultaTipoUsuario(null, null, null, null, "tipoUsuario.codigo =" . $idGrupo, null, null, null);

        //caso o grupo não pertença a matriz sera realizado a consulta das permissões que so podem ser utilizadas pela matriz
        if ($dadosGrupo[0]['codigoTipoEntidade'] != 5)
        {
            $paginaCritica = new paginaModel();
            $listaPaginaCritica = $paginaCritica->consultaPagina(null, null, null, null, "acesso_apenas_matriz = 1 and moduloGestor = 'n'", null, null, null);
            $idPaginasCriticas = array_column($listaPaginaCritica, 'codigo');

            $acaoCritica = new acoesModel();
            $listaAcaoCritica = $acaoCritica->consultaAcoes(null, null, null, null, "acesso_apenas_matriz = 1 and moduloGestor = 'n'", null, null, null);
            $idAcoesCriticas = array_column($listaAcaoCritica, 'codigo');
        }

        //remove as paginas indevidas e joga no array para ser mostrado para o usuario quais ele nao pode ter
        if (count($paginasGravar) > 0)
        {
            foreach ($paginasGravar as $keyPagina => $pagina)
            {
                //caso esteja configurando um usuario individual é validado para permitir apenas permissoes de pagina que o grupo dele possui
                if ($configurandoUsuarioIndividual == true)
                {
                    if (!in_array($pagina, $listaPerPagina))
                    {
                        $paginaNaoPermitidaParaGrupo[] = $pagina;
                        unset($paginasGravar[$keyPagina]);
                    }
                }

                //se o usuario não for da Matriz não deixa atribuir as permissões que apenas a matriz pode utilizar
                if ($dadosGrupo[0]['codigoTipoEntidade'] != 5)
                {
                    if (in_array($pagina, $idPaginasCriticas))
                    {
                        $paginaNaoPermitidaParaGrupo[] = $pagina;
                        unset($paginasGravar[$keyPagina]);
                    }
                }
            }
        }
        else
        {
            $paginasGravar = [];
        }

        if (isset($paginaNaoPermitidaParaGrupo))
        {
            //pega nome das paginas nao permitidas
            $listaPNP = implode(',', $paginaNaoPermitidaParaGrupo);
            $nomePaginaNaoPermitida = new paginaModel();
            $dadoNomePaginaNaoPermitida = $nomePaginaNaoPermitida->consultaPagina(null, null, null, null, "codigo IN({$listaPNP}) and moduloGestor = 'n'", null, null, null);
            $paginaNaoPermitidaParaGrupo = array_column($dadoNomePaginaNaoPermitida, 'nome');
        }
        else
        {
            $paginaNaoPermitidaParaGrupo = [];
        }

        if (count($acoesGravar) > 0)
        {
            //remove as paginas indevidas e joga no array para ser mostrado para o usuario quais ele nao pode ter
            foreach ($acoesGravar as $keyAcao => $acao)
            {
                //caso esteja configurando um usuario individual é validado para permitir apenas permissoes de pagina que o grupo dele possui

                if ($configurandoUsuarioIndividual == true)
                {
                    if (!in_array($acao, $listaPerAcao))
                    {
                        $acaoNaoPermitidaParaGrupo[] = $acao;
                        unset($acoesGravar[$keyAcao]);
                    }
                }
                //se o usuario não for da Matriz não deixa atribuir as permissões que apenas a matriz pode utilizar
                if ($dadosGrupo[0]['codigoTipoEntidade'] != 5)
                {
                    if (in_array($acao, $idAcoesCriticas))
                    {
                        $acaoNaoPermitidaParaGrupo[] = $acao;
                        unset($acoesGravar[$keyAcao]);
                    }
                }
            }
        }
        else
        {
            $acoesGravar = [];
        }

        if (isset($acaoNaoPermitidaParaGrupo))
        {
            //pega nome das ações nao permitidas
            $listaANP = implode(',', $acaoNaoPermitidaParaGrupo);
            $nomeAcaoNaoPermitida = new acoesModel();
            $dadoNomeAcaoNaoPermitida = $nomeAcaoNaoPermitida->consultaAcoes(null, null, null, null, "codigo IN({$listaANP}) and moduloGestor = 'n'", null, null, null);
            $acaoNaoPermitidaParaGrupo = array_column($dadoNomeAcaoNaoPermitida, 'nome');
        }
        else
        {
            $acaoNaoPermitidaParaGrupo = [];
        }

        $retorno = [
            'paginaPermitida' => $paginasGravar,
            'paginaNaoPermitida' => $paginaNaoPermitidaParaGrupo,
            'acaoPermitida' => $acoesGravar,
            'acaoNaoPermitida' => $acaoNaoPermitidaParaGrupo
        ];

        return $retorno;
    }
}
