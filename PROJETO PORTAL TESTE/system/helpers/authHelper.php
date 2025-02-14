<?php

class authHelper
{
    protected $sessionHelper;
    protected $redirectorHelper;
    protected $tableName;
    protected $userColumn;
    protected $passColumn;
    protected $passTempColumn;
    protected $user;
    protected $pass;
    protected $loginController = 'index';
    protected $loginAction = 'index';
    protected $logoutController = 'index';
    protected $logoutAction = 'index';

    public function __construct()
    {
        $this->sessionHelper = new sessionHelper();
        $this->redirectorHelper = new redirectorHelper();
        return $this;
    }

    public function setTableName($val)
    {
        $this->tableName = $val;
        return $this;
    }

    public function setUserColumn($val)
    {
        $this->userColumn = $val;
        return $this;
    }

    public function setPassColumn($val)
    {
        $this->passColumn = $val;
        return $this;
    }

    public function setPassTempColumn($val)
    {
        $this->passTempColumn = $val;
        return $this;
    }

    public function setUser($val)
    {
        $this->user = $val;
        return $this;
    }

    public function setPass($val)
    {
        $this->pass = $val;
        return $this;
    }

    public function setTipo($val)
    {
        $this->tipo = $val;
        return $this;
    }

    public function setLoginControllerAction($controller, $action)
    {
        $this->loginController = $controller;
        $this->loginAction = $action;
        return $this;
    }

    public function setLogoutControllerAction($controller, $action)
    {
        $this->logoutController = $controller;
        $this->logoutAction = $action;
        return $this;
    }

    public function geraHash($senha)
    {
        return $this;
    }

    public function codigoMax($tabela)
    {
        $dbM = new model();
        $result = $dbM->read(null, array('MAX(codigo)' => ''), $tabela, null, null, null, null, null);

        $valor = $result[0]["MAX(codigo)"];

        if ($valor <= 1)
        {
            $max = 1;
        }
        else
        {
            $max = $valor;
        }

        return $max;
    }

    public function setAlertMsg(array $array)
    {
        if ($array)
        {
            if (!isset($_SESSION['setAlertMsg']))
            {
                $_SESSION['setAlertMsg'] = $array;
            }
            else
            {
                unset($_SESSION['setAlertMsg']);
                $_SESSION['setAlertMsg'] = $array;
            }

            $setDados = $_SESSION['setAlertMsg'];
        }
        else
        {
            $setDados = null;
        }

        return $setDados;
    }

    public function login($hashSenha = null)
    {
        $db = new Model();
        $db->_tabela = $this->tableName;
        $where = "{$this->userColumn} = '{$this->user}' AND ({$this->passColumn} = '{$this->pass}' OR {$this->passTempColumn} = '{$this->pass}')";
    
        if (strlen($hashSenha) == 128)
        {
            $where = "usuario.codigo > 1 AND {$this->userColumn} = '{$this->user}' AND ({$this->passColumn} = '{$hashSenha}' OR {$this->passTempColumn} = '{$hashSenha}')";
        }

        $innerJ = "
            INNER JOIN tipoUsuario ON tipoUsuario.codigo = usuario.tipo_usuario
            INNER JOIN tipoEntidade ON tipoEntidade.codigo = tipoUsuario.tipo_entidade
        ";
        $camposTabela = array(
            "usuario.codigo" => "",
            "usuario.email AS email" => "",
            "usuario.senha AS senha" => "",
            "usuario.senha_temp" => "",
            "usuario.senha_temps" => "",
            "usuario.url_token" => "",
            "usuario.token" => "",
            "usuario.tipo_usuario" => "",
            "usuario.tipo_entidade" => "",
            "usuario.codigo_funcionario" => "",
            "usuario.status" => "",

            "tipoUsuario.codigo AS codigotipousuario" => "",
            "tipoUsuario.nome   AS nometipousuario" => "",
            "tipoUsuario.status AS statusGrupo" => "",

            "tipoEntidade.codigo AS codigoTipoEntidade" => "",
            "tipoEntidade.nome AS nomeTipoEntidade" => ""
        );
        
        $sql = $db->read(null, $camposTabela, null, $innerJ, $where, null, null, null);
        
        /** Verifica se o usuário tem mais de um cadastro com mesmo email/login */
        if ($sql)
        {
            foreach ($sql as $key => $valor)
            {
                $user[] = $valor['token'];
            }

            if (count($user) > 1)
            {
                $result = array(
                    "tipo" => 2,
                    "modal" => true,
                    "titulo" => "Alerta",
                    "descricao" => "Acesso Negado! Procure o administrado do sistema.",
                    "desktop" => false,
                    "tipoMsg" => "error",
                    "ocultarAuto" => true,
                    "tempoDuracao" => 3000,
                    "redirecionamento" => null,
                    "btnClose" => null,
                );

                echo(json_encode($result));
                exit;
            }
        }
        else
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Acesso Negado!",
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => null,
            );

            echo(json_encode($result));
            exit;
        }

        /* Pegar token do usuário logado, para ser vingulado ao socket */
        $_SESSION['tokenUserSocket'] = array("token" => $sql[0]["token"], "conecao" => 0);

        /* Thiago Barros - 11/10/2021 */
        $model = new Model();
        $model->update("forcaLoginUsuario", ["status" => 1], "status = 0 AND codigo_usuario = " . $sql[0]["codigo"]);

        foreach ($sql as $usuario)
        {
            $senhaTemporaria = $usuario['senha_temp'];
            $token = $usuario['url_token'];
            $status = $usuario['status'];
            $statusGrupo = $usuario['statusGrupo'];
        }

        if ($senhaTemporaria == $this->pass)
        {
            $result = array(
                "tipo" => 3,
                "modal" => false,
                "titulo" => "Alerta",
                "descricao" => $token,
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => true,
                "tempoDuracao" => 9000,
                "redirecionamento" => null,
                "btnClose" => null,
            );

            echo(json_encode($result));
            exit;
        }
        else
        {

            //inicia a verificaçao do tipo de usuario
            if (count($sql) != 1)
            {
                $result = array(
                    "tipo" => 2,
                    "modal" => true,
                    "titulo" => "Alerta",
                    "descricao" => "Usuário ou senha inválida!",
                    "desktop" => false,
                    "tipoMsg" => "error",
                    "ocultarAuto" => true,
                    "tempoDuracao" => 3000,
                    "redirecionamento" => null,
                    "btnClose" => null,
                );

                echo(json_encode($result));
                exit;
            }

            if ($status == 0)
            {
                $result = array(
                    "tipo" => 2,
                    "modal" => true,
                    "titulo" => "Alerta",
                    "descricao" => "Acesso negado ao seu usuário!",
                    "desktop" => false,
                    "tipoMsg" => "error",
                    "ocultarAuto" => true,
                    "tempoDuracao" => 3000,
                    "redirecionamento" => null,
                    "btnClose" => null,
                );

                echo(json_encode($result));
                exit;
            }

            if ($statusGrupo == 0)
            {
                $result = array(
                    "tipo" => 2,
                    "modal" => true,
                    "titulo" => "Alerta",
                    "descricao" => "Acesso negado ao seu grupo de usuários!",
                    "desktop" => false,
                    "tipoMsg" => "error",
                    "ocultarAuto" => true,
                    "tempoDuracao" => 3000,
                    "redirecionamento" => null,
                    "btnClose" => null,
                );

                echo(json_encode($result));
                exit;
            }

            if (count($sql) == 1)
            {
                foreach ($sql as $valor)
                {
                    $tokenUsuario = $valor['token'];
                    $codigoUsuario = $valor['codigo'];
                    $idEntidade = $valor['codigo_funcionario'];

                    /* Thiago Barros - 20/09/2021 */
                    if ($sql[0]["codigoTipoEntidade"] == 5) // Usuário matriz
                    {
                        $this->verificaValidadeSenha($codigoUsuario, $tokenUsuario);
                    }

                    switch ($valor['tipo_entidade'])
                    {
                        case 1:
                            $db->_tabela = 'funcionario';
                            $sqlEntidade = $db->read(
                                null,
                                array(
                                    "funcionario.codigo AS codigoFuncionario" => "",
                                    "funcionario.nome" => "",
                                    "funcionario.tipo_entidade" => "",
                                    "funcionario.cnpj_cpf AS cpfFuncionario" => "",
                                    "funcionario.status" => "",
                                    "funcionario.token" => "",
                                    "funcionario.principal" => "",

                                    "cidade.codigo AS codigoCidadeFuncionario" => "",
                                    "cidade.nome AS nomeCidadeFuncionario" => "",
                                    "uf.codigo AS codigoEstatoFuncionario" => "",
                                    "uf.sigla AS siglaEstatoFuncionario" => "",

                                    "unidade.codigo AS codigoEntidade" => "",
                                    "unidade.nome   AS nomeEntidade" => "",
                                    "unidade.cnpjCpf AS cnpjEntidade" => "",

                                    "pessoa.codigo AS codigoPessoaEmpresa" => "",

                                    "statusFuncionario.status_atendimento" => "",
                                ),
                                null,
                                'INNER JOIN cidade    ON cidade.codigo = funcionario.codigo_cidade
                                INNER JOIN uf        ON uf.codigo     = cidade.codigo_uf
                                INNER JOIN unidade   ON unidade.codigo  = funcionario.codigo_unidade
                                INNER JOIN pessoa    ON unidade.token  = pessoa.token_entidade
                                LEFT JOIN statusFuncionario ON funcionario.codigo = statusFuncionario.codigo_funcionario',
                                'funcionario.codigo =' . $idEntidade,
                                null,
                                null,
                                null
                            );

                            $_SESSION['dataEntidade'] = $sqlEntidade;

                            // Ricardo Santos
                            // Buscar todas as permissões de usuario que pertence ao gestor
                            // 26/06/2020
                            $db->_tabela = 'permissoes_acoes_gestor';
                            $sqlPermissoesAcoesGestor = $db->read(
                                null,
                                [
                                    "permissoes_acoes_gestor.codigo_acoes" => "",
                                    "permissoes_acoes_gestor.codigo_usuario" => ""
                                ],
                                null,
                                "INNER JOIN acoes_gestor ON acoes_gestor.codigo = permissoes_acoes_gestor.codigo_acoes",
                                'permissoes_acoes_gestor.codigo_usuario =' . $codigoUsuario,
                                null,
                                " acoes_gestor.nome ASC ",
                                null
                            );
                            $_SESSION['dataPermissoesAcoesGestor'] = $sqlPermissoesAcoesGestor;

                            break;

                        case 2:
                            $db->_tabela = 'funcionario';
                            $sqlEntidade = $db->read(
                                null,
                                array(
                                    "funcionario.codigo AS codigoFuncionario" => "",
                                    "funcionario.nome" => "",
                                    "funcionario.tipo_entidade" => "",
                                    "funcionario.cnpj_cpf AS cpfFuncionario" => "",
                                    "funcionario.token" => "",
                                    "funcionario.principal" => "",

                                    "cliente.codigo AS codigoEntidade" => "",
                                    "cliente.nome   AS nomeEntidade" => "",
                                    "cliente.cnpjCpf AS cnpjEntidade" => "",

                                    "pessoa.codigo AS codigoPessoaEmpresa" => "",
                                    "statusFuncionario.status_atendimento" => "",
                                ),
                                null,
                                'INNER JOIN cliente ON cliente.codigo = funcionario.codigo_cliente
                                INNER JOIN pessoa    ON cliente.token  = pessoa.token_entidade
                                LEFT JOIN statusFuncionario ON funcionario.codigo = statusFuncionario.codigo_funcionario',
                                'funcionario.codigo =' . $idEntidade,
                                null,
                                null,
                                null
                            );

                            $_SESSION['dataEntidade'] = $sqlEntidade;

                            break;

                        case 3:

                            $db->_tabela = 'funcionario';
                            $sqlEntidade = $db->read(
                                null,
                                array(
                                    "funcionario.codigo AS codigoFuncionario" => "",
                                    "funcionario.nome" => "",
                                    "funcionario.tipo_entidade" => "",
                                    "funcionario.cnpj_cpf AS cpfFuncionario" => "",
                                    "funcionario.token" => "",
                                    "funcionario.principal" => "",

                                    "contabilidade.codigo AS codigoEntidade" => "",
                                    "contabilidade.nome AS nomeEntidade" => "",
                                    "contabilidade.cnpjCpf AS cnpjEntidade" => "",

                                    "pessoa.codigo AS codigoPessoaEmpresa" => "",
                                    "statusFuncionario.status_atendimento" => "",
                                ),
                                null,
                                'INNER JOIN contabilidade ON contabilidade.codigo = funcionario.codigo_contabilidade
                                INNER JOIN pessoa        ON contabilidade.token  = pessoa.token_entidade
                                LEFT JOIN statusFuncionario ON funcionario.codigo = statusFuncionario.codigo_funcionario',
                                'funcionario.codigo =' . $idEntidade,
                                null,
                                null,
                                null
                            );

                            $_SESSION['dataEntidade'] = $sqlEntidade;

                            break;

                        case 4:

                            $db->_tabela = 'funcionario';
                            $sqlEntidade = $db->read(
                                null,
                                array(
                                    "funcionario.codigo AS codigoFuncionario" => "",
                                    "funcionario.nome" => "",
                                    "funcionario.tipo_entidade" => "",
                                    "funcionario.cnpj_cpf AS cpfFuncionario" => "",
                                    "funcionario.token" => "",
                                    "funcionario.principal" => "",

                                    "parceiro.codigo 	AS codigoEntidade" => "",
                                    "parceiro.nome 	 	AS nomeEntidade" => "",
                                    "parceiro.cnpjCpf 	AS cnpjEntidade" => "",

                                    "pessoa.codigo AS codigoPessoaEmpresa" => "",
                                    "statusFuncionario.status_atendimento" => "",
                                ),
                                null,
                                'INNER JOIN parceiro ON parceiro.codigo = funcionario.codigo_parceiro
                                INNER JOIN pessoa        ON parceiro.token  = pessoa.token_entidade
                                LEFT JOIN statusFuncionario ON funcionario.codigo = statusFuncionario.codigo_funcionario',
                                'funcionario.codigo =' . $idEntidade,
                                null,
                                null,
                                null
                            );

                            $_SESSION['dataEntidade'] = $sqlEntidade;

                            break;
                    }
                }

                //* Lista de permissões de página de usuário
                $db->_tabela = 'permissoesPagina';
                $sqlPermissoes = $db->read(
                    null,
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
                        "pagina.acesso_apenas_matriz" => "",
                        "pagina.ordenacao" => "",
                        "pagina.moduloGestor" => "",
                        "pagina.codigo_subcategoria" => "",

                    ),
                    null,
                    'INNER JOIN pagina ON pagina.codigo = permissoesPagina.codigo_pagina',
                    'pagina.status = 1 and permissoesPagina.codigo_usuario =' . $codigoUsuario,
                    null,
                    "pagina.ordenacao ASC, pagina.nome ASC",
                    null
                );

                $_SESSION['dataPermissoes'] = $sqlPermissoes;

                //criar um loop verificando se o usuario é diferente da matriz, se for deve remover todas as permissoes onde a pagina é apenas matriz ou gestor
                //consulta atalhos
                $codigosPaginasAtivas = implode(',', array_column($_SESSION['dataPermissoes'], 'codigo'));
                $atalhosMenu = new atalhoMenuUsuarioModel();
                $_SESSION['atalhosUsuarioMenu'] = $atalhosMenu->consultaAtalhos(null, null, null, null, "atalhoMenuUsuario.codigo_pagina in ({$codigosPaginasAtivas}) and atalhoMenuUsuario.codigo_usuario = $codigoUsuario", null, null, null);

                //* Lista de permissões ãções de usuário
                $db->_tabela = 'permissoesAcoes';
                $sqlPermissoesAcoes = $db->read(
                    null,
                    array(
                        "permissoesAcoes.tipo_acao" => "",
                        "permissoesAcoes.codigo_usuario" => "",

                    ),
                    null,
                    null,
                    'permissoesAcoes.codigo_usuario =' . $codigoUsuario,
                    null,
                    null,
                    null
                );

                $_SESSION['dataPermissoesAcoes'] = $sqlPermissoesAcoes;
                //criar um loop verificando se o usuario é diferente da matriz, se for deve remover todas as permissoes onde a acao é apenas matriz ou gestor

                //* Lista de página por categoria
                $db->_tabela = "categoriaMenu";
                $categoriaMenu = $db->read(
                    null,
                    array(
                        "DISTINCT (categoriaMenu.codigo)" => "",
                        "categoriaMenu.nome" => "",
                    ),
                    null,
                    "INNER JOIN relCategoriaPagina ON relCategoriaPagina.codigo_pai = categoriaMenu.codigo",
                    "categoriaMenu.status = 1",
                    null,
                    'ordenacao ASC',
                    null
                );

                // $db->_tabela = "categoriaMenu";
                // $categoriaMenu = $db->read(
                //     null,
                //     "DISTINCT categoriaMenu.codigo, categoriaMenu.nome",
                //     null,
                //     "INNER JOIN relCategoriaPagina ON relCategoriaPagina.codigo_pai = categoriaMenu.codigo",
                //     "categoriaMenu.status = 1",
                //     null,
                //     'ordenacao ASC',
                //     null
                // );

                foreach ($categoriaMenu as $keyCMenu => $valorCMenu)
                {
                    $categoriaPai[] = array(
                        "codigoCategoria" => $valorCMenu["codigo"],
                        "nomeCategoria" => $valorCMenu["nome"],
                    );

                    $db->_tabela = "relCategoriaPagina";
                    $relCategoriaPagina = $db->read(
                        null,
                        array(
                            "relCategoriaPagina.codigo_pai" => "",

                            "pagina.codigo" => "",
                            "pagina.codigo_visualizacao" => "",
                            "pagina.nome" => "",
                            "pagina.url" => "",
                            "pagina.icone" => "",
                            "pagina.tipo_link" => "",
                            "pagina.target" => "",
                            "pagina.status" => "",
                            "pagina.codigo_sistema_web" => "",
                            "pagina.ordenacao" => "",
                        ),
                        null,
                        "INNER JOIN pagina ON pagina.codigo = relCategoriaPagina.codigo_pagina",
                        "relCategoriaPagina.codigo_pai = {$valorCMenu["codigo"]}",
                        null,
                        'pagina.ordenacao ASC, pagina.nome ASC',
                        null
                    );

                    foreach ($relCategoriaPagina as $valorPaginas)
                    {
                        $res[] = array(
                            "codigoPagina" => $valorPaginas["codigo"],
                            "codigoVisualizacao" => $valorPaginas["codigo_visualizacao"],
                            "nomePagina" => $valorPaginas["nome"],
                            "urlPagina" => $valorPaginas["url"],
                            "iconePagina" => $valorPaginas["icone"],
                            "tipoLinkPagina" => $valorPaginas["tipo_link"],
                            "targetPagina" => $valorPaginas["target"],
                            "statusPagina" => $valorPaginas["status"],
                            "codigoSistemaWebPagina" => $valorPaginas["codigo_sistema_web"],
                            "codigoPai" => $valorPaginas["codigo_pai"],
                        );
                    }
                }

                foreach ($_SESSION['dataPermissoes'] as $valorDPE)
                {
                    $resDPer[] = $valorDPE['codigo'];
                }

                foreach ($res as $keyRes => $valorRes)
                {
                    if (in_array($valorRes['codigoPagina'], $resDPer))
                    {
                        $resData[] = $valorRes;
                    }
                }

                $_SESSION["categorias"] = $categoriaPai;
                $_SESSION["permissoesPaginaCategoria"] = $resData;

                $this->sessionHelper->createSession("userAuth", true)
                    ->createSession("userData", $sql[0]);
            }

            //fim da verificação do tipo de usuario
            //$this->redirectorHelper->goToControllerAction($this->loginController, $this->loginAction);

            /**
             *  CARREGANDO INFORMAÇÕES DO MENU GESTOR
             */
            //$db->_tabela = "pagina";


            $_SESSION['infoMenuGestor'] = $this->retornaMenuCategoriaGestor();
            /**
             *  CARREGANDO INFORMAÇÕES DO MENU GESTOR
             */

            return $this;
        }
    }

    /**
     *  CARREGANDO INFORMAÇÕES DO MENU GESTOR
     */
    private function retornaMenuCategoriaGestor()
    {
        $menuGestor = [];
        $db = new Model();
        $menuGestor = $db->read($top, $colunas, 'categoriaMenuGestor', $join, $where, $and, "ordenacao asc", $limit);

        if (count($menuGestor) > 0)
        {
            foreach ($menuGestor as $keyMenu => $menu)
            {
                $whereSubMenu = "codigo_categoria = {$menu['codigo']}";
                $menuGestor[$keyMenu]['subMenu'] = $db->read($top, $colunas, 'subcategoriaMenuGestor', $join, $whereSubMenu, $and, "ordenacao asc", $limit);

                if (count($menuGestor[$keyMenu]['subMenu']) > 0)
                {
                    foreach ($menuGestor[$keyMenu]['subMenu'] as $keySub => $subMenu)
                    {
                        $wherepaginas = "codigo_subcategoria = {$subMenu['codigo']}";
                        $menuGestor[$keyMenu]['subMenu'][$keySub]['paginas'] = $db->read($top, $colunas, 'pagina', $join, $wherepaginas, $and, "ordenacao asc", $limit);
                        // if( count($menuGestor[$keyMenu]['subMenu'][$keySub]['paginas']) < 1 ) {
                        //     unset($menuGestor[$keyMenu]['subMenu'][$keySub]);
                        // }
                    }
                }
                // if( count($menuGestor[$keyMenu]['subMenu']) < 1 ) {
                //     unset($menuGestor[$keyMenu]);
                // }
            }
        }
        return $menuGestor;
    }

    /**
     *  CARREGANDO INFORMAÇÕES DO MENU GESTOR
     */

    public function logout()
    {
        $this->sessionHelper->deleteSession("userAuth")
            ->deleteSession("userData")
            ->deleteSession("dataEntidade")
            ->deleteSession("dataPermissoes")
            ->deleteSession("dataPermissoesAcoes")
            ->deleteSession("carrinho")
            ->deleteSession("carrinhoAlt")
            ->deleteSession("carrinhoPP")
            ->deleteSession("carrinhoPPAlt")
            ->deleteSession('treinamento')
            ->deleteSession('tokenUserSocket')
            ->deleteSession('fintros')
            ->deleteSession('setAlertMsg')
            ->deleteSession('itensAdendo')
            ->deleteSession('flash')
            ->deleteSession('dadosLiberacao')
            ->deleteSession('infoMenuGestor')
            ->deleteSession('dataPermissoesAcoesGestor')
            ->deleteSession('historicoUrl');

        require_once DIR_APLICACAO . "/system/Model.php";
        $urlLogouts = model::configuracao()['urlLogautApps'];

        echo '<script src="/public/js/jquery.1.11.0.js?v.2.3"></script>';

        foreach ($urlLogouts as $url)
        {
            echo '<script type="text/javascript"> $.ajax({ url: "' . $url . '?&callback=", type: "post", dataType: "jsonp" }); </script>';
        }

        echo '<script type="text/javascript">window.location.assign("/login/index")</script>';
        //$this->redirectorHelper->goToControllerAction($this->logoutController, $this->logoutAction);
        //return $this;
    }

    protected function VerificaAcao($acao = null)
    {
        foreach ($_SESSION['dataPermissoesAcoes'] as $codigoAcao)
        {
            $tipoAcao = array($codigoAcao['tipo_acao']);

            if (in_array($acao, $tipoAcao))
            {
                $permissaoAcao = 1;
            }
        }

        if ($permissaoAcao != 1)
        {
            echo "/Voce nao tem permissao para executar essa acao!";
            exit;
        }
        else
        {
            return true;
        }
    }

    public function checkLogin($action)
    {
        switch ($action)
        {
            case 'boolean':
                if (!$this->sessionHelper->checkSession("userAuth"))
                {
                    return false;
                }
                else
                {
                    return true;
                }
                break;

            case 'redirect':
                if (!$this->sessionHelper->checkSession("userAuth"))
                {
                    if ($this->redirectorHelper->getCurrentController() != $this->loginController || $this->redirectorHelper->getCurrentAction() != $this->loginAction)
                    {
                        $this->redirectorHelper->goToControllerAction($this->loginController, $this->loginAction);
                    }
                }


                /**
                 * Thiago Barros - 11/10/2021
                */
                $forcaLoginUsuario = new forcaLoginUsuario();
                $forcaLogin = $forcaLoginUsuario->consulta();

                if (!empty($forcaLogin))
                {

                    $forcaLoginUsuario->update(null, ["status" => 1], "codigo = {$forcaLogin[0]['codigo']}");
                    $this->logout();
                }

                break;

            case 'stop':
                if (!$this->sessionHelper->checkSession("userAuth"))
                {
                    exit;
                }

                break;
        }
    }

    public function userData($key)
    {
        $s = $this->sessionHelper->selectSession("userData");
        return $s[$key];
    }

    public function lerSessao($nomeSessao, $key)
    {
        $s = $this->sessionHelper->selectSession($nomeSessao);
        return $s[0][$key];
    }

    private function verificaValidadeSenha($codigoUsuario, $tokenUsuario)
    {
        if (!empty($codigoUsuario))
        {
            $model = new Model();
            $ultimaAlteracaoSenha = $model->read(null, ['data_atualizacao' => ''], 'auth_historico_senha_usuario', null, "codigo_usuario = {$codigoUsuario}", null, 'codigo desc', 1);

            $prazoRedefineSenhaObrigatorio = $model->read(null, ['parametro' => ''], 'configuracaoSistema', null, 'modulo = 0', null, 'codigo desc', 1);
            $prazoRedefineSenhaObrigatorio = json_decode($prazoRedefineSenhaObrigatorio[0]['parametro'], true)['tempoRedefineSenha'];
            $result = [
                "login" => false,
                "irPara" => '/redefinirSenha/novo/novaSenha/1/token/' . $tokenUsuario . '/ac/2/msg/Por favor altere sua senha de acesso!/submsg/Por motivos de segurança solicitamos que sua senha de acesso seja atualizada. Obrigado.',
            ];

            if (count($ultimaAlteracaoSenha) < 1)
            {
                $usuario = new usuarioModel();
                $usuario->update(null, ['url_token' => $tokenUsuario], "codigo = {$codigoUsuario}");

                echo(json_encode($result));
                exit;
            }
            else
            {
                $usuario = new usuarioModel();
                $usuario->update(null, ['url_token' => $tokenUsuario], 'codigo =' . $codigoUsuario);

                $conversao = new conversaoHelper();
                $diferencaoEmDias = $conversao->calculaDiferencaoDiasEntreDatas($conversao->ConvDate($ultimaAlteracaoSenha[0]['data_atualizacao']), date('d/m/Y'));

                if ($diferencaoEmDias > $prazoRedefineSenhaObrigatorio)
                {
                    echo(json_encode($result));
                    exit;
                }
            }
        }
    }

    public function criarUsuario(
        $tipo_entidade = null,
        $tipo_usuario = null,
        $empresa = null,
        $email = null,
        $funcionario = null,
        $codigoCargo = null,
        $nome = null,
        $bairro = null,
        $cep = null,
        $endereco = null,
        $cpfCnpj = null,
        $telefone = null,
        $celular = null,
        $observacao = null,
        $unidadeM = null
    )
    {
        $this->VerificaAcao(2);

        if ($tipo_entidade == 1)
        {
            $unidade = $empresa;
            $cliente = 0;
            $contabilidade = 0;
            $parceiro = 0;
        }
        elseif ($tipo_entidade == 2)
        {
            $unidade = 0;
            $cliente = $empresa;
            $contabilidade = 0;
            $parceiro = 0;
        }
        elseif ($tipo_entidade == 3)
        {
            $unidade = 0;
            $cliente = 0;
            $contabilidade = $empresa;
            $parceiro = 0;
        }
        elseif ($tipo_entidade == 4)
        {
            $unidade = $unidadeM;
            $cliente = 0;
            $contabilidade = 0;
            $parceiro = $empresa;
        }

        if ($tipo_usuario == 1 && $empresa != 1)
        {
            $this->setAlertMsg(retornoProcessoHelper::erro(null, 'O grupo de usuário Master, somente e permitido para Matriz!'));
            exit;
        }

        if ($tipo_usuario == 2 && $empresa != 1)
        {
            $this->setAlertMsg(retornoProcessoHelper::erro(null, 'O grupo de usuário Master Gestão, somente e permitido para Matriz!'));
            exit;
        }

        if ($email == "")
        {
            $this->setAlertMsg(retornoProcessoHelper::erro(null, 'O e-mail está vazio!'));
            exit;
        }

        if ($_POST['senha'] == "")
        {
            $this->setAlertMsg(retornoProcessoHelper::erro(null, 'A senha está vazia!'));
            exit;
        }

        $ver = new verificaModel();

        $resEmail = $ver->ValidaEmail("{$email}");
        if ($resEmail == false)
        {
            $this->setAlertMsg(retornoProcessoHelper::erro(null, 'E-mail inválido!'));
            exit;
        }

        if (!$funcionario)
        {
            $db = new funcionarioModel();

            $codigoFuncionarioMax = $this->codigoMax('funcionario') + 1;

            $db->insert(
                null,
                array(
                    "codigo" => $codigoFuncionarioMax,
                    "data_cad" => date("Y-m-d H:i:s"),
                    "codigo_cargo" => $codigoCargo,
                    "nome" => $nome,
                    "nascimento" => date("Y-m-d H:i:s"),
                    "tipo_pessoa" => 0,
                    "email" => $email,
                    "bairro" => $bairro,
                    "cep" => $cep,
                    "cnpj_cpf" => $cpfCnpj,
                    "codigo_cidade" => 1,
                    "endereco" => $endereco,
                    "fone" => $telefone,
                    "celular" => $celular,
                    "tipo_entidade" => $tipo_entidade,
                    "codigo_cliente" => $cliente,
                    "codigo_unidade" => $unidade,
                    "codigo_contabilidade" => $contabilidade,
                    "codigo_parceiro" => $parceiro,
                    "crc" => 0,
                    "percentual_comissao" => 0,
                    "observacao" => $observacao,
                    "status" => 1,
                    "token" => $db->geraToken(21),
                )
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO FUNCIONÁRIO NOME: ' . $email);
        }
        else
        {
            $codigoFuncionarioMax = $funcionario;
        }

        //** Caso o usuário seja igual de master

        if ($this->userData('tipo_usuario') <= 2)
        {
            $res = $ver->DadosVerifica('usuario', 'email=' . '"' . $email . '"');
            if ($res == true)
            {
                $this->setAlertMsg(retornoProcessoHelper::erro(null, 'E-mail já exite no sistema para outro usuário!'));
                exit;
            }

            $res = $ver->DadosVerifica('usuario', 'codigo_funcionario=' . '"' . $funcionario . '"');
            if ($res == true)
            {
                $this->setAlertMsg(retornoProcessoHelper::erro(null, 'Funcionário já vinculado a outro usuário!'));
                exit;
            }

            if ($tipo_usuario == 0)
            {
                $this->setAlertMsg(retornoProcessoHelper::erro(null, 'Selecione o grupo de usuário!'));
                exit;
            }
        }
        //** Caso o usuário seja diferente de master
        else
        {
            if ($nome == "")
            {
                $this->setAlertMsg(retornoProcessoHelper::erro(null, 'O nome está vazio!'));
                exit;
            }

            $res = $ver->DadosVerifica('usuario', 'email=' . '"' . $email . '"');
            if ($res == true)
            {
                $this->setAlertMsg(retornoProcessoHelper::erro(null, 'E-mail já existe no sistema para outro usuário!'));
                exit;
            }

            if ($tipo_usuario == 0)
            {
                $this->setAlertMsg(retornoProcessoHelper::erro(null, 'Selecione o grupo de usuário!'));
                exit;
            }

            if ($codigoCargo == 0)
            {
                $this->setAlertMsg(retornoProcessoHelper::erro(null, 'Selecione o cargo!'));
                exit;
            }
        }

        $geraSenhaTemp = substr(md5(uniqid(rand(), true)), 3, 6);
        $senhaTemp = hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $geraSenhaTemp . '');
        $token = substr(md5(uniqid(rand(), true)), 3, 20) . 'ren';

        if ($this->userData('tipo_entidade') == 1)
        {
            $entidadeTipo = $tipo_entidade;
        }

        if ($this->userData('tipo_entidade') > 2)
        {
            $entidadeTipo = $this->userData('tipo_entidade');
        }

        $db = new usuarioModel();
        $db->insert(null, array(
            "data_cad" => date("Y-m-d H:i:s"),
            "email" => ($email),
            "senha" => (hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $_POST['senha'] . '')),
            "senha_temp" => '',
            "senha_temps" => '',
            "token" => $token,
            "url_token" => $token,
            "tipo_usuario" => ($tipo_usuario),
            "tipo_entidade" => $entidadeTipo,
            "codigo_funcionario" => $codigoFuncionarioMax, //($_POST['funcionario'])
            "status" => 1,
        ));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO USUÁRIO: ' . $email);

        $usuario = new usuarioModel();
        $listaUsuario = $usuario->consultaUsuario(null, null, null, null, null, null, 'codigo DESC', '1');

        foreach ($listaUsuario as $valor)
        {
            $codigoUsuarioAtual = $valor['codigo'];
        }

        $cont = 2;

        for ($i = 1; $i <= $cont; $i++)
        {
            $db = new permissoesPaginaModel();
            $db->insert(null, array(
                "codigo_usuario" => $codigoUsuarioAtual,
                "codigo_pagina" => $i,

            ));
        }

        $db = new permissoesAcoesModel();
        $db->insert(null, array(
            "codigo_acao" => 1,
            "tipo_acao" => 1,
            "codigo_usuario" => $codigoUsuarioAtual,
        ));

        //aqui seta as permissões do usuário de acordo com o grupo em que ele foi cadastrado
        $sugestaoPermPagina = new sugestaoPermissaoGrupoModel();
        $paginasPermitidas = $sugestaoPermPagina->consultaPermissaoGrupo(null, null, null, null, 'codigo_grupo =' . $tipo_usuario, null, null, null);

        $sugestaoPermAcao = new sugestaoPermissaoAcaoModel();
        $acoesPermitidas = $sugestaoPermAcao->consultaPermissaoAcao(null, null, null, null, 'codigo_grupo =' . $tipo_usuario, null, null, null);

        $msgLogTabelaPermissoes = $_SESSION['dataEntidade'][0][$nome] . ' | ' . date('d/m/Y h:i') . ' | Novo usuário criado';

        //consultar tipo da entidade do grupo que o usuario vai ser inserido
        $grupoUsuario = new tipousuarioModel();
        $tipoEntidade = $grupoUsuario->consultaGrupos(null, null, null, null, 'codigo =' . $tipo_usuario, null, null, null);

        //caso o grupo não pertença a matriz sera realizado a consulta das permissões que so podem ser utilizadas pela matriz
        if ($tipoEntidade[0]['tipo_entidade'] != 5)
        {
            $paginaCritica = new paginaModel();
            $listaPaginaCritica = $paginaCritica->consultaPagina(null, null, null, null, 'acesso_apenas_matriz = 1', null, null, null);
            $idPaginasCriticas = array_column($listaPaginaCritica, 'codigo');

            $acaoCritica = new acoesModel();
            $listaAcaoCritica = $acaoCritica->consultaAcoes(null, null, null, null, 'acesso_apenas_matriz = 1', null, null, null);
            $idAcoesCriticas = array_column($listaAcaoCritica, 'codigo');

            //remove as paginas indevidas e joga no array para ser mostrado para o usuario quais ele nao pode ter
            foreach (array_column($paginasPermitidas, 'codigo_pagina') as $keyPagina => $pagina)
            {

                //se o usuario não for da Matriz não deixa atribuir as permissões que apenas a matriz pode utilizar
                if (in_array($pagina, $idPaginasCriticas))
                {
                    unset($paginasPermitidas[$keyPagina]);
                }
            }

            //remove as ações indevidas e joga no array para ser mostrado para o usuario quais ele nao pode ter
            foreach (array_column($acoesPermitidas, 'tipo_acao') as $keyAcao => $acao)
            {

                //se o usuario não for da Matriz não deixa atribuir as permissões que apenas a matriz pode utilizar
                if (in_array($acao, $idAcoesCriticas))
                {
                    unset($acoesPermitidas[$keyAcao]);
                }
            }
        }

        $permi = new permissoesPaginaModel();

        foreach ($paginasPermitidas as $p)
        {
            $permi->insert(null, array(
                "codigo_usuario" => $codigoUsuarioAtual,
                "codigo_pagina" => $p['codigo_pagina'],
                "log_edicao" => $msgLogTabelaPermissoes,
            ));
        }

        $acoes = new permissoesAcoesModel();

        foreach ($acoesPermitidas as $a)
        {
            $acoes->insert(null, array(
                "codigo_acao" => $a['tipo_acao'],
                "tipo_acao" => $a['tipo_acao'],
                "codigo_usuario" => $codigoUsuarioAtual,
                "log_edicao" => $msgLogTabelaPermissoes,
            ));
        }

        $enderecoServidor = 'http://' . $_SERVER['SERVER_NAME'];

        //consulta o modelo da proposta no banco
        $db = new modeloDocumentoModel();
        $template = $db->consultaModeloDocumento(null, null, null, null, 'nome = "movimentoProspect"', null, 'codigo DESC', 1);
        $htmlEmail = base64_decode($template[0]['html']);

        $parametrosConteudo = array(
            'RtituloEmailR' => 'Olá, <b>' . $email . '</b>',
            'RcorpoEmailR' => 'Obrigado por efetuar seu cadastro no Portal WEB Rensoftware.<br>
                                                  Para sua segurança, <b>cadastre sua senha clicando no link abaixo:</b><br><br>
                                                  <a href="' . $enderecoServidor . '/redefinirSenha/novo/novaSenha/1/token/' . $token . '">Alterar senha</a>',
        );

        $conteudo = str_replace(array_keys($parametrosConteudo), array_values($parametrosConteudo), $htmlEmail);

        $this->contato = new emailHelper();
        $this->contato->setDestinatarios($email)
            ->setUsuarioEnvio('info@rensoftware.com.br')
            ->setSenha('inf1057')
            ->setNomeDestinatario($email)
            ->setNomeRemetente('Portal Rensoftware')
            ->setRemetente('info@rensoftware.com.br')
            ->setAssunto('Bem vindo ao Portal Rensoftware')
            ->setMensagem($conteudo)
            ->enviar();

        unset($_POST);
    }

    public function encerraAcessoPortal($param = 1)
    {
        $response = [
            "tipo" => 2,
            "modal" => true,
            "titulo" => "Alerta",
            "descricao" => "",
            "desktop" => false,
            "tipoMsg" => "error",
            "ocultarAuto" => true,
            "tempoDuracao" => 1500,
            "redirecionamento" => '/login/logout',
            "btnClose" => null,
            "irPara" => '/login/logout',
        ];

        if ($param == 1)
        {
            $response['descricao'] = "Acesso negado, não é permitido acesso ao Portal Força de Vendas, você não tem permissão para acessar este portal. <br/><a href='http://ambiente.rensoftware.com.br'>Acessar Portal do Cliente</a>";
        }
        else if ($param == 2)
        {
            $response['descricao'] = "Somente para cliente com acesso ao SceFocus";
        }

        echo json_encode($response);

        $this->sessionHelper->deleteSession("userAuth")
            ->deleteSession("userData")
            ->deleteSession("dataEntidade")
            ->deleteSession("dataPermissoes")
            ->deleteSession("dataPermissoesAcoes")
            ->deleteSession("carrinho")
            ->deleteSession("carrinhoAlt")
            ->deleteSession("carrinhoPP")
            ->deleteSession("carrinhoPPAlt")
            ->deleteSession('treinamento')
            ->deleteSession('tokenUserSocket')
            ->deleteSession('fintros')
            ->deleteSession('setAlertMsg')
            ->deleteSession('itensAdendo')
            ->deleteSession('flash')
            ->deleteSession('dadosLiberacao')
            ->deleteSession('infoMenuGestor')
            ->deleteSession('dataPermissoesAcoesGestor')
            ->deleteSession('historicoUrl');
        exit;
    }
}
