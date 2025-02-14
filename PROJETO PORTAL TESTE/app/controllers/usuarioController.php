<?php

class usuario extends Controller
{
    public function index_Action()
    {

        $this->VerificaAcao(1);
        $limite = 15;

        //caso existe o parametro com o token da empresa na url este será usado para consultar o codigo da empresa e o tipo para usar no filtro da busca
        if ($this->getParam('empresa') != null)
        {
            $idEmpresa = new pessoaModel();
            $empresa = $idEmpresa->consultaInfoEmpresa("token_entidade = '{$this->descriptografaParametro($this->getParam('empresa'))}'");
            $tipoEntidade = $this->verificaTipoEntidade($empresa[0]['tipo_entidade']);

            $filtro = ' and funcionario.codigo_' . $tipoEntidade . ' =' . $empresa[0]['codigo_entidade'];
        }
        //caso nao exista o parametro empresa ai segue os outros filtros de busca
        else
        {
            if ($this->auth->userData('tipo_usuario') <= 2)
            {
                $condicional = ' and usuario.codigo != ' . $this->auth->userData('codigo') . " and tipoUsuario.status = 1";
                $condicaoUsuario = '';
            }
            else
            {
                if ($this->auth->userData('tipo_entidade') == 1)
                {
                    $filtro = ' and funcionario.codigo_unidade =' . $this->auth->lerSessao('dataEntidade', 'codigoEntidade');

                    $condicional = ' and usuario.codigo != ' . $this->auth->userData('codigo') . ' and (funcionario.codigo_unidade =' . $this->IdEntidade() . ' or cliente.representante_codigo =' . $this->IdEntidade() . ")";
                    $condicaoUsuario = ' and funcionario.codigo_unidade=' . $this->auth->lerSessao('dataEntidade', 'codigoEntidade');

                    if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
                    {
                        $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario');
                    }
                    else
                    {
                        $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.codigo not in(1,2) and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario') . ' and tipoUsuario.tipo_entidade = 1';
                    }
                }
                elseif ($this->auth->userData('tipo_entidade') == 2)
                {
                    $condicional = ' and usuario.codigo != ' . $this->auth->userData('codigo') . ' and funcionario.codigo_cliente =' . $this->IdEntidade();
                    $condicaoUsuario = ' and funcionario.codigo_cliente=' . $this->auth->lerSessao('dataEntidade', 'codigoEntidade');
                    //$condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.nome LIKE "%cliente%"';
                    if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
                    {
                        $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario');
                    }
                    else
                    {
                        $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.codigo not in(1,2) and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario');
                    }
                }
                elseif ($this->auth->userData('tipo_entidade') == 3)
                {
                    $condicional = ' and usuario.codigo != ' . $this->auth->userData('codigo') . ' and funcionario.codigo_contabilidade =' . $this->IdEntidade();
                    $condicaoUsuario = ' and funcionario.codigo_contabilidade=' . $this->auth->lerSessao('dataEntidade', 'codigoEntidade');
                    //$condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.nome LIKE "%contador%"';
                    if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
                    {
                        $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario');
                    }
                    else
                    {
                        $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.codigo not in(1,2) and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario');
                    }
                }
                elseif ($this->auth->userData('tipo_entidade') == 4)
                {
                    $condicional = ' and usuario.codigo != ' . $this->auth->userData('codigo') . ' and funcionario.codigo_parceiro =' . $this->IdEntidade();
                    $condicaoUsuario = ' and funcionario.codigo_parceiro=' . $this->auth->lerSessao('dataEntidade', 'codigoEntidade');
                    //$condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.nome LIKE "%parceiro%"';
                    if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
                    {
                        $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario');
                    }
                    else
                    {
                        $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.codigo not in(1,2) and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario');
                    }
                }
            }
        }

        //filtros de pesquisa
        $filtroGlobal = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $filtroPesquisa = null;

        if ($filtroGlobal)
        {
            $conversao = new conversaoHelper();

            if ($filtroGlobal['nome'] != '')
            {
                if ($conversao->isInt($filtroGlobal['nome']))
                {
                    $filtroPesquisa .= ' and usuario.codigo =' . $filtroGlobal['nome'];
                }
                else
                {
                    $filtroGlobalNome = trim($filtroGlobal['nome']);
                    $filtroPesquisa .= " and (funcionario.nome LIKE '" . addslashes($filtroGlobalNome) . "%' or usuario.email LIKE '" . addslashes($filtroGlobalNome) . "%')";
                }
            }

            if ($filtroGlobal['estado'] != '')
            {
                $filtroPesquisa .= ' and uf.codigo =' . $filtroGlobal['estado'];
            }

            if ($filtroGlobal['cidade'] != '')
            {
                $filtroPesquisa .= ' and cidade.codigo =' . $filtroGlobal['cidade'];
            }

            if (isset($filtroGlobal['status']) && $filtroGlobal['status'] != '')
            {
                $filtroPesquisa .= ' and usuario.status =' . $filtroGlobal['status'];
            }

            if (isset($filtroGlobal['tipo']) && $filtroGlobal['tipo'] != 'all')
            {
                if ($filtroGlobal['tipo'] == '5')
                {
                    $filtroPesquisa .= ' and funcionario.codigo_unidade = 1';
                }
                else
                {
                    $filtroPesquisa .= ' and usuario.tipo_entidade =' . $filtroGlobal['tipo'];
                }
            }


            if ($filtroPesquisa != '')
            {
                $limite = 15;
            }
        }
        else
        {
            $filtroPesquisa .= ' and funcionario.codigo_unidade = 1';
        }

        $usuario = new usuarioModel();

        $listaUsuario = $usuario->consultaUsuarioPaginacao(null, null, null, null, 'usuario.status != 2' . $condicional . $filtro . $filtroPesquisa, null, "funcionario.nome ASC", $limite);
        $dados['listaUsuario'] = $listaUsuario;

 
        // var_dump($dados['listaUsuario']);
        // exit;

        $tipoEntidade = new tipoEntidadeModel();

        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
        {
            $whereTipoEntidade = "codigo in(1,2,3,4)";
        }
        else
        {
            $whereTipoEntidade = "codigo in(1,2)";
        }

        $listaTipoEntidade = $tipoEntidade->consultaTipoEntidade(null, null, null, null, $whereTipoEntidade, ' and status = 1', null, null);
        $dados['listaTipoEntidade'] = $listaTipoEntidade;

        $funcionario = new funcionarioModel();
        $listaFuncionario = $funcionario->consultaFuncionario(null, null, null, null, 'funcionario.status = 1' . $condicaoUsuario, null, null, null);
        $dados['listaFuncionario'] = $listaFuncionario;

        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
        {
            $tipoGrupoUsuario = null;
        }
        else
        {
            $tipoGrupoUsuario = ' AND tipoUsuario.tipo_entidade =' . $this->auth->userData('tipo_entidade');
        }

        $cargo = new cargoModel();
        $listaCargo = $cargo->consultaCargo(null, null, null, null, null, null, null, null);
        $dados['listaCargo'] = $listaCargo;

        $empresaFuncionario = new empresaModel();
        $listaEmpresaFuncionario = $empresaFuncionario->consultaEmpresaFuncionario(null, null, 'funcionario', null, 'funcionario.codigo > 0' . $filtro, null, null, null);
        $dados['listaEmpresaFuncionario'] = $listaEmpresaFuncionario;


        $this->view('datausuario', $dados);
    }






    public function relatorioUsuario()
    {

        $this->VerificaAcao(1);
        $limite = 15;

        //caso existe o parametro com o token da empresa na url este será usado para consultar o codigo da empresa e o tipo para usar no filtro da busca
        if ($this->getParam('empresa') != null)
        {
            $idEmpresa = new pessoaModel();
            $empresa = $idEmpresa->consultaInfoEmpresa("token_entidade = '{$this->descriptografaParametro($this->getParam('empresa'))}'");
            $tipoEntidade = $this->verificaTipoEntidade($empresa[0]['tipo_entidade']);

            $filtro = ' and funcionario.codigo_' . $tipoEntidade . ' =' . $empresa[0]['codigo_entidade'];
        }
        //caso nao exista o parametro empresa ai segue os outros filtros de busca
        else
        {
            if ($this->auth->userData('tipo_usuario') <= 2)
            {
                $condicional = ' and usuario.codigo != ' . $this->auth->userData('codigo') . " and tipoUsuario.status = 1";
                $condicaoUsuario = '';
            }
            else
            {
                if ($this->auth->userData('tipo_entidade') == 1)
                {
                    $filtro = ' and funcionario.codigo_unidade =' . $this->auth->lerSessao('dataEntidade', 'codigoEntidade');

                    $condicional = ' and usuario.codigo != ' . $this->auth->userData('codigo') . ' and (funcionario.codigo_unidade =' . $this->IdEntidade() . ' or cliente.representante_codigo =' . $this->IdEntidade() . ")";
                    $condicaoUsuario = ' and funcionario.codigo_unidade=' . $this->auth->lerSessao('dataEntidade', 'codigoEntidade');

                    if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
                    {
                        $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario');
                    }
                    else
                    {
                        $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.codigo not in(1,2) and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario') . ' and tipoUsuario.tipo_entidade = 1';
                    }
                }
                elseif ($this->auth->userData('tipo_entidade') == 2)
                {
                    $condicional = ' and usuario.codigo != ' . $this->auth->userData('codigo') . ' and funcionario.codigo_cliente =' . $this->IdEntidade();
                    $condicaoUsuario = ' and funcionario.codigo_cliente=' . $this->auth->lerSessao('dataEntidade', 'codigoEntidade');
                    //$condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.nome LIKE "%cliente%"';
                    if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
                    {
                        $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario');
                    }
                    else
                    {
                        $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.codigo not in(1,2) and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario');
                    }
                }
                elseif ($this->auth->userData('tipo_entidade') == 3)
                {
                    $condicional = ' and usuario.codigo != ' . $this->auth->userData('codigo') . ' and funcionario.codigo_contabilidade =' . $this->IdEntidade();
                    $condicaoUsuario = ' and funcionario.codigo_contabilidade=' . $this->auth->lerSessao('dataEntidade', 'codigoEntidade');
                    //$condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.nome LIKE "%contador%"';
                    if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
                    {
                        $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario');
                    }
                    else
                    {
                        $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.codigo not in(1,2) and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario');
                    }
                }
                elseif ($this->auth->userData('tipo_entidade') == 4)
                {
                    $condicional = ' and usuario.codigo != ' . $this->auth->userData('codigo') . ' and funcionario.codigo_parceiro =' . $this->IdEntidade();
                    $condicaoUsuario = ' and funcionario.codigo_parceiro=' . $this->auth->lerSessao('dataEntidade', 'codigoEntidade');
                    //$condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.nome LIKE "%parceiro%"';
                    if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
                    {
                        $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario');
                    }
                    else
                    {
                        $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.codigo not in(1,2) and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario');
                    }
                }
            }
        }

        //filtros de pesquisa
        $filtroGlobal = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $filtroPesquisa = null;

        if ($filtroGlobal)
        {
            $conversao = new conversaoHelper();

            if ($filtroGlobal['nome'] != '')
            {
                if ($conversao->isInt($filtroGlobal['nome']))
                {
                    $filtroPesquisa .= ' and usuario.codigo =' . $filtroGlobal['nome'];
                }
                else
                {
                    $filtroGlobalNome = trim($filtroGlobal['nome']);
                    $filtroPesquisa .= " and (funcionario.nome LIKE '" . addslashes($filtroGlobalNome) . "%' or usuario.email LIKE '" . addslashes($filtroGlobalNome) . "%')";
                }
            }

            if ($filtroGlobal['estado'] != '')
            {
                $filtroPesquisa .= ' and uf.codigo =' . $filtroGlobal['estado'];
            }

            if ($filtroGlobal['cidade'] != '')
            {
                $filtroPesquisa .= ' and cidade.codigo =' . $filtroGlobal['cidade'];
            }

            if (isset($filtroGlobal['status']) && $filtroGlobal['status'] != '')
            {
                $filtroPesquisa .= ' and usuario.status =' . $filtroGlobal['status'];
            }

            if (isset($filtroGlobal['tipo']) && $filtroGlobal['tipo'] != 'all')
            {
                if ($filtroGlobal['tipo'] == '5')
                {
                    $filtroPesquisa .= ' and funcionario.codigo_unidade = 1';
                }
                else
                {
                    $filtroPesquisa .= ' and usuario.tipo_entidade =' . $filtroGlobal['tipo'];
                }
            }


            if ($filtroPesquisa != '')
            {
                $limite = 15;
            }
        }
        else
        {
            $filtroPesquisa .= ' and funcionario.codigo_unidade = 1';
        }

        $usuario = new usuarioModel();

        $listaUsuario = $usuario->consultaUsuarioSemPaginacao(null, null, null, null, 'usuario.status != 2' . $condicional . $filtro . $filtroPesquisa, null, "funcionario.nome ASC",null);
        $dados['listaUsuario'] = $listaUsuario;

 
        // var_dump($dados['listaUsuario']);
        // exit;

        $tipoEntidade = new tipoEntidadeModel();

        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
        {
            $whereTipoEntidade = "codigo in(1,2,3,4)";
        }
        else
        {
            $whereTipoEntidade = "codigo in(1,2)";
        }

        $listaTipoEntidade = $tipoEntidade->consultaTipoEntidade(null, null, null, null, $whereTipoEntidade, ' and status = 1', null, null);
        $dados['listaTipoEntidade'] = $listaTipoEntidade;

        $funcionario = new funcionarioModel();
        $listaFuncionario = $funcionario->consultaFuncionario(null, null, null, null, 'funcionario.status = 1' . $condicaoUsuario, null, null, null);
        $dados['listaFuncionario'] = $listaFuncionario;

        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
        {
            $tipoGrupoUsuario = null;
        }
        else
        {
            $tipoGrupoUsuario = ' AND tipoUsuario.tipo_entidade =' . $this->auth->userData('tipo_entidade');
        }

        $cargo = new cargoModel();
        $listaCargo = $cargo->consultaCargo(null, null, null, null, null, null, null, null);
        $dados['listaCargo'] = $listaCargo;

        $empresaFuncionario = new empresaModel();
        $listaEmpresaFuncionario = $empresaFuncionario->consultaEmpresaFuncionario(null, null, 'funcionario', null, 'funcionario.codigo > 0' . $filtro, null, null, null);
        $dados['listaEmpresaFuncionario'] = $listaEmpresaFuncionario;


        $this->view('relatorioUsuario', $dados);
    }






    public function gravar()
    {
        $this->VerificaAcao(2);

        if ($_POST['tipoEntidade'] == 1)
        {
            $unidade = $_POST['empresa'];
            $cliente = 0;
            $contabilidade = 0;
            $parceiro = 0;
        }
        elseif ($_POST['tipoEntidade'] == 2)
        {
            $unidade = 0;
            $cliente = $_POST['empresa'];
            $contabilidade = 0;
            $parceiro = 0;
        }
        elseif ($_POST['tipoEntidade'] == 3)
        {
            $unidade = 0;
            $cliente = 0;
            $contabilidade = $_POST['empresa'];
            $parceiro = 0;
        }
        elseif ($_POST['tipoEntidade'] == 4)
        {
            $unidade = 0;
            $cliente = 0;
            $contabilidade = 0;
            $parceiro = $_POST['empresa'];
        }

        if ($_POST['tipoUsuario'] == 1 && $_POST['empresa'] != 1)
        {
            echo "/O grupo de usuário Master, somente e permitido para Matriz!";
            exit;
        }

        if ($_POST['tipoUsuario'] == 2 && $_POST['empresa'] != 1)
        {
            echo "/O grupo de usuário Master Gestão, somente e permitido para Matriz!";
            exit;
        }

        if ($_POST['email'] == "")
        {
            echo "/O e-mail está vazio!";
            exit;
        }

        $ver = new verificaModel();

        $resEmail = $ver->ValidaEmail("{$_POST['email']}");

        if ($resEmail == false)
        {
            echo "/E-mail inválido!";
            exit;
        }

        if (!empty($_POST["formPortalCadusuario"]) && $_POST["empresa"] == 1)
        {
            echo "/Não é possível cadastrar usuário da matriz neste formulário.";
            exit;
        }

        if (!isset($_POST['funcionario']))
        {
            $db = new funcionarioModel();
            $listaFuncionario = $db->consultaFuncionario(null, null, null, null, null, null, 'codigo DESC', '1');

            foreach ($listaFuncionario as $valorFuncionario)
            {
                $codigoFuncionarioMax = $valorFuncionario['codigo'] + 1;
            }

            $db->insert(
                null,
                array(
                    "codigo" => $codigoFuncionarioMax,
                    "data_cad" => $this->DataHora(),
                    "codigo_cargo" => ($_POST['codigoCargo']),
                    "nome" => ($_POST['nome']),
                    "nascimento" => 0,
                    "tipo_pessoa" => 0,
                    "email" => ($_POST['email']),
                    "bairro" => ($_POST['bairro']),
                    "cep" => ($_POST['cep']),
                    "cnpj_cpf" => ($_POST['cpfCnpj']),
                    "codigo_cidade" => 0,
                    "endereco" => ($_POST['endereco']),
                    "fone" => ($_POST['telefone']),
                    "celular" => ($_POST['celular']),
                    "tipo_entidade" => ($_POST['tipoEntidade']),
                    "codigo_cliente" => $cliente,
                    "codigo_unidade" => $unidade,
                    "codigo_contabilidade" => $contabilidade,
                    "codigo_parceiro" => $parceiro,
                    "crc" => 0,
                    "percentual_comissao" => 0,
                    "observacao" => ($_POST['observacao']),
                    "status" => 1,
                    "token" => $db->geraToken(21)
                )
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO FUNCIONÁRIO NOME: ' . $_POST['nome']);
        }
        else
        {
            $codigoFuncionarioMax = $_POST['funcionario'];
        }

        //** Caso o usuário seja igual de master

        if ($this->auth->userData('tipo_usuario') <= 2)
        {
            $res = $ver->DadosVerifica('usuario', 'email=' . '"' . $_POST['email'] . '"');

            if ($res == true)
            {
                echo "/E-mail já exite no sistema para outro usuário!";
                exit;
            }

            /*if( $_POST['entidadeTipo'] == 0 ){
                echo "/Selecione a Empresa!";
                exit;
            }*/

            /*if( $_POST['funcionario'] == 0 ){
                echo "/Selecione um funcionário!";
                exit;
            }*/

            $res = $ver->DadosVerifica('usuario', 'codigo_funcionario=' . '"' . $_POST['funcionario'] . '"');

            if ($res == true)
            {
                echo "/Funcionário já vinculado a outro usuário!";
                exit;
            }

            if ($_POST['tipoUsuario'] == 0)
            {
                echo "/Selecione o grupo de usuário!";
                exit;
            }
        }
        //** Caso o usuário seja diferente de master
        else
        {
            if ($_POST['nome'] == "")
            {
                echo "/O nome está vazio!";
                exit;
            }

            $res = $ver->DadosVerifica('usuario', 'email=' . '"' . $_POST['email'] . '"');
            if ($res == true)
            {
                echo "/E-mail já exite no sistema para outro usuário!";
                exit;
            }

            if ($_POST['tipoUsuario'] == 0)
            {
                echo "/Selecione o grupo de usuário!";
                exit;
            }

            if ($_POST['codigoCargo'] == 0)
            {
                echo "/Selecione o cargo!";
                exit;
            }
        }

        $geraSenhaTemp = substr(md5(uniqid(rand(), true)), 3, 6);
        $senhaTemp = hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $geraSenhaTemp . '');
        $token = substr(md5(uniqid(rand(), true)), 3, 20) . 'ren';

        if ($this->auth->userData('tipo_entidade') == 1)
        {
            $entidadeTipo = $_POST['tipoEntidade'];
        }
        if ($this->auth->userData('tipo_entidade') > 2)
        {
            $entidadeTipo = $this->auth->userData('tipo_entidade');
        }


        $db = new usuarioModel();
        $db->insert(null, array(
            "data_cad" => $this->DataHora(),
            "email" => ($_POST['email']),
            "senha" => '',
            "senha_temp" => $senhaTemp,
            "senha_temps" => $geraSenhaTemp,
            "token" => $token,
            "url_token" => $token,
            "tipo_usuario" => ($_POST['tipoUsuario']),
            "tipo_entidade" => $entidadeTipo,
            "codigo_funcionario" => $codigoFuncionarioMax, //($_POST['funcionario']),
            "status" => 3 /* Primeiro acesso */
        ));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO USUÁRIO: ' . $_POST['email']);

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
                "codigo_pagina" => $i

            ));
        }

        $db = new permissoesAcoesModel();
        $db->insert(null, array(
            "codigo_acao" => 1,
            "tipo_acao" => 1,
            "codigo_usuario" => $codigoUsuarioAtual
        ));

        //aqui seta as permissões do usuário de acordo com o grupo em que ele foi cadastrado
        $sugestaoPermPagina = new sugestaoPermissaoGrupoModel();
        $paginasPermitidas = $sugestaoPermPagina->consultaPermissaoGrupo(null, null, null, null, 'codigo_grupo =' . $_POST['tipoUsuario'], null, null, null);

        $sugestaoPermAcao = new sugestaoPermissaoAcaoModel();
        $acoesPermitidas = $sugestaoPermAcao->consultaPermissaoAcao(null, null, null, null, 'codigo_grupo =' . $_POST['tipoUsuario'], null, null, null);

        $msgLogTabelaPermissoes = $_SESSION['dataEntidade'][0]['nome'] . ' | ' . date('d/m/Y h:i') . ' | Novo usuário criado';


        //consultar tipo da entidade do grupo que o usuario vai ser inserido
        $grupoUsuario = new tipousuarioModel();
        $tipoEntidade = $grupoUsuario->consultaGrupos(null, null, null, null, 'codigo =' . $_POST['tipoUsuario'], null, null, null);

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
                "log_edicao" => $msgLogTabelaPermissoes
            ));
        }

        $acoes = new permissoesAcoesModel();
        foreach ($acoesPermitidas as $a)
        {
            $acoes->insert(null, array(
                "codigo_acao" => $a['tipo_acao'],
                "tipo_acao" => $a['tipo_acao'],
                "codigo_usuario" => $codigoUsuarioAtual,
                "log_edicao" => $msgLogTabelaPermissoes
            ));
        }

        $enderecoServidor = 'http://' . $_SERVER['SERVER_NAME'];

        //consulta o modelo da proposta no banco
        $db = new modeloDocumentoModel();
        $template = $db->consultaModeloDocumento(null, null, null, null, 'nome = "movimentoProspect"', null, 'codigo DESC', 1);
        $htmlEmail = base64_decode($template[0]['html']);

        $parametrosConteudo = array(
            'RtituloEmailR' => 'Olá, <b>' . $_POST['email'] . '</b>',
            'RcorpoEmailR' => 'Obrigado por efetuar seu cadastro no Portal WEB Rensoftware.<br>
                                                  Para sua segurança, <b>cadastre sua senha clicando no link abaixo:</b><br><br>
                                                  <a href="' . $enderecoServidor . '/redefinirSenha/novo/novaSenha/1/token/' . $token . '">Alterar senha</a>'
        );

        $conteudo = str_replace(array_keys($parametrosConteudo), array_values($parametrosConteudo), $htmlEmail);

        $this->contato = new emailHelper();
        $this->contato->setDestinatarios($_POST['email'])
            ->setUsuarioEnvio('info@rensoftware.com.br')
            ->setSenha('inf1057')
            ->setNomeDestinatario($_POST['email'])
            ->setNomeRemetente('Portal Rensoftware')
            ->setRemetente('info@rensoftware.com.br')
            ->setAssunto('Bem vindo ao Portal Rensoftware')
            ->setMensagem($conteudo)
            ->enviar();

        unset($_POST);

        echo "!1/Cadastro efetuado com sucesso!";
    }

    public function editar()
    {
        $this->VerificaAcao(1);

        $usuario = new usuarioModel();
        $listaUsuario = $usuario->consultaUsuario(null, null, null, null, 'usuario.codigo =' . $this->GetParam('cod'), null, null, null);
        $dados['listaUsuarioAlt'] = $listaUsuario;

        if ($listaUsuario[0]['tipo_entidade'] == 1 && $listaUsuario[0]['codigo_unidade'] == 1)
        {
            $condicaoGrupo = 'tipoUsuario.status = 1 and tipoUsuario.tipo_entidade = 5 and tipoUsuario.codigo > 2';
        }
        else
        {
            $condicaoGrupo = '(tipoUsuario.status = 1 and tipoUsuario.tipo_entidade =' . $listaUsuario[0]['tipo_entidade'] . ")";

            $unidade = new unidadeModel();
            $where = " codigo = " . $listaUsuario[0]['codigo_unidade'];
            $resultado = $unidade->consultaRevendaVinculadaMatriz($where);

            if ($resultado['revendaVinculadaMatriz'] == 's')
            {
                $condicaoGrupo .= " or (tipoUsuario.tipo_entidade = 5 and tipoUsuario.codigo > 2)";
            }
        }

        $tipoUsuario = new tipousuarioModel();
        $listaTipoUsuario = $tipoUsuario->consultaTipoUsuario(null, null, null, null, $condicaoGrupo, null, 'tipoUsuario.nome asc', null);
        $dados['listaTipoUsuario'] = $listaTipoUsuario;

        $this->view('usuarioAlt', $dados);
    }



    public function alterar()
    {
        $this->VerificaAcao(3);

        $db = new usuarioModel();

        $user = $db->consultaUsuarioAtualizaNotificacao(null, null, null, null, 'usuario.codigo =' . $this->GetParam('cod'), null, null, null);


        if ($_POST['tipoUsuario'] == 1 && $user[0]['codigo_unidade'] != 1)
        {
            echo "/O grupo de usuário Master, somente e permitido para Matriz!";
            exit;
        }

        if ($_POST['tipoUsuario'] == 2 && $user[0]['codigo_unidade'] != 1)
        {
            echo "/O grupo de usuário Master Gestão, somente e permitido para Matriz!";
            exit;
        }
        else
        {
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "tipo_usuario" => ($_POST['tipoUsuario']),
                    "status" => ($_POST['status'])
                ),
                "codigo=" . $this->getParam('cod')
            );


            $dbFuncionario = new funcionarioModel();
            $funcionario = $dbFuncionario->consultaUnicoFuncionario(null, null, null, null, 'codigo =' . $user[0]['codigo_funcionario'], null, null, null);

            if (count($funcionario) > 0)
            {
                $dataDemissao = ($_POST['status'] != '1') ? date('Y-m-d H:i:s') : null;
                $dbFuncionario->update(
                    null,
                    [
                        "data_alt" => $this->DataHora(),
                        "status" => $_POST['status'],
                        'demissao' => $dataDemissao,
                    ],
                    'codigo = ' . $user[0]['codigo_funcionario']
                );
            }

            //se os input forem diferentes é porque o grupo do usuário foi mudado. Neste consulta-se as permissões sugeridas para o grupo do mesmo
            if ($_POST['grupoAtual'] != $_POST['tipoUsuario'])
            {
                $msgLogTabelaPermissoes = $_SESSION['dataEntidade'][0]['nome'] . ' | ' . date('d/m/Y h:i') . ' | Grupo do usuário foi trocado';

                //aqui seta as permissões do usuário de acordo com o grupo em que ele foi cadastrado
                $sugestaoPermPagina = new sugestaoPermissaoGrupoModel();
                $paginasPermitidas = $sugestaoPermPagina->consultaPermissaoGrupo(null, null, null, null, 'codigo_grupo =' . $_POST['tipoUsuario'], null, null, null);

                $permi = new permissoesPaginaModel();
                $permi->delete('codigo_usuario =' . $this->getParam('cod'));


                $logModel = new logsPermissoesPaginaModel();
                $logModel->delete('codigo_usuario =' . $this->getParam('cod'));

                $sugestaoPermAcao = new sugestaoPermissaoAcaoModel();
                $acoesPermitidas = $sugestaoPermAcao->consultaPermissaoAcao(null, null, null, null, 'codigo_grupo =' . $_POST['tipoUsuario'], null, null, null);

                $acoes = new permissoesAcoesModel();
                $acoes->delete('codigo_usuario =' . $this->getParam('cod'));


                //consultar tipo da entidade do grupo que o usuario vai ser inserido
                $grupoUsuario = new tipousuarioModel();
                $tipoEntidade = $grupoUsuario->consultaGrupos(null, null, null, null, 'codigo =' . $_POST['tipoUsuario'], null, null, null);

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


                foreach ($paginasPermitidas as $p)
                {
                    $permi->insert(null, array(
                        "codigo_usuario" => $this->getParam('cod'),
                        "codigo_pagina" => $p['codigo_pagina'],
                        "log_edicao" => $msgLogTabelaPermissoes
                    ));
                }

                foreach ($acoesPermitidas as $a)
                {
                    $acoes->insert(null, array(
                        "codigo_acao" => $a['tipo_acao'],
                        "tipo_acao" => $a['tipo_acao'],
                        "codigo_usuario" => $this->getParam('cod'),
                        "log_edicao" => $msgLogTabelaPermissoes
                    ));
                }
            }

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO DE CADASTRO', $acao = 'ALTEROU CADASTRO DO USUÁRIO CÓDIGO: ' . $this->getParam('cod'));

            echo "!2/Alteração efetuada com sucesso!";
        }
    }

    public function alterarEmail()
    {
        if ($_POST['novoEmail'] == '')
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo novo e-mail.",
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 5000,
                "redirecionamento" => null,
                "btnClose" => null
            );

            echo(json_encode($result));
            exit;
        }
        else
        {
            $codigoUsuario = $this->descriptografaParametro($this->GetParam('key'));

            $db = new usuarioModel();
            $dbFuncionario = new funcionarioModel();

            $verUser = $db->consultaUsuarioAll(null, null, null, null, "usuario.email = '" . $_POST['novoEmail'] . "'", null, null, null);

            $emailAtual = $db->consultaUsuarioAll(null, array("email" => "", "codigo_funcionario" => ""), null, null, "codigo = " . $codigoUsuario, null, null, null);

            if (count($verUser) >= 1)
            {
                $result = array(
                    "tipo" => 2,
                    "modal" => true,
                    "titulo" => "Alerta",
                    "descricao" => "O e-mail " . $_POST['novoEmail'] . " já exite no sistema, tente outro!",
                    "desktop" => false,
                    "tipoMsg" => "error",
                    "ocultarAuto" => true,
                    "tempoDuracao" => 5000,
                    "redirecionamento" => null,
                    "btnClose" => null
                );

                echo(json_encode($result));
                exit;
            }
            else
            {
                $novoEmail = trim(strip_tags($_POST['novoEmail']));

                $db->update(
                    null,
                    array(
                        "data_alt" => $this->DataHora(),
                        "email" => $novoEmail,
                    ),
                    "codigo = " . $codigoUsuario
                );

                $dbFuncionario->update(
                    null,
                    array(
                        "data_alt" => $this->DataHora(),
                        "email" => $novoEmail,
                    ),
                    "codigo = " . $emailAtual[0]['codigo_funcionario']
                );

                $logs = new logsAplicacaoHelper();
                $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO DE CADASTRO', $acao = 'ALTEROU O E-MAIL DO USUÁRIO CÓDIGO: ' . $codigoUsuario . ' E-MAIL ANTIGO: ' . $emailAtual[0]['email'] . ' | E-MAIL NOVO: ' . $novoEmail);

                $result = array(
                    "tipo" => 1,
                    "modal" => true,
                    "titulo" => "Alerta",
                    "descricao" => "Alteração Efetuado com Sucesso!",
                    "desktop" => false,
                    "tipoMsg" => "success",
                    "ocultarAuto" => true,
                    "tempoDuracao" => 5000,
                    "redirecionamento" => null,
                    "btnClose" => null,
                    "irPara" => "/usuario/editar/" . date('Y') . "/5/cod/" . $codigoUsuario . ""
                );

                $this->setAlertMsg($result);

                echo(json_encode($result));
            }
        }
    }

    public function gerarNovaSenhaTemporaria()
    {
        if ($this->VerificaAction(42))
        {
            $geraSenhaTemp = substr(md5(uniqid(rand(), true)), 3, 6);
            $senhaTemp = hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $geraSenhaTemp . '');
            $token = substr(md5(uniqid(rand(), true)), 3, 20) . 'ren';

            $codigoUsuario = $this->descriptografaParametro($this->GetParam('key'));
            $data = [
                "data_alt" => $this->DataHora(),
                "senha" => '',
                "senha_temp" => $senhaTemp,
                "senha_temps" => $geraSenhaTemp,
                "url_token" => $token
            ];

            try 
            {
                $db = new usuarioModel();
                $db->update(null, $data, "usuario.codigo = {$codigoUsuario}");
            }
            catch (Exception $e)
            {}
        }

        $referer = $_SERVER["HTTP_REFERER"];
        header("Location: {$referer}");
    }

    public function atualizaTokenUrl()
    {
        $this->VerificaAcao(1);

        $usuario = new usuarioModel();
        $listaUsuario = $usuario->consultaUsuario(null, null, null, null, null, null, null, null);
        $dados['listaUsuario'] = $listaUsuario;

        $this->view('atualizaTokenUrl', $dados);
    }

    public function atualizaTokenUrlGravar()
    {
        $this->VerificaAcao(2);

        foreach ($_POST['token'] as $keyToken => $valueToken)
        {
            $db = new usuarioModel();
            $db->update(null, ["url_token" => $valueToken], "token = '{$keyToken}'");
        }

        echo "!1/Atualização efetuada com sucesso!";
    }

    public function excluir()
    {
        $this->VerificaAcao(4);

        $db = new usuarioModel();
        $where = "codigo = " . $this->getParam('cod');
        $resultado = $db->consultaUsuarioAll(null, null, null, null, $where, null, null, null);

        if (count($resultado) > 0)
        {
            $db->update(
                null,
                [
                    "data_alt" => $this->DataHora(),
                    "email" => $this->getParam('email') . "E" . date('ydmHis'),
                    "status" => 2
                ],
                "codigo=" . $this->getParam('cod')
            );

            $funcionario = new funcionarioModel();
            $funcionario->update(
                null,
                [
                    "cnpj_cpf" => null,
                    "rg" => null,
                    "email" => $resultado[0]['email'] . "E",
                    "demissao" => date('Y-m-d H:i:s'),
                    "status" => 2,
                ],
                "codigo = " . $resultado[0]['codigo_funcionario']
            );
        }

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'EXCLUSSÃO DE CADASTRO', $acao = 'EXCLUIU CADASTRO DO USUÁRIO CÓDIGO: ' . $this->getParam('cod') . ' E EMAIL: ' . $this->getParam('email'));

        echo "!3/Exclusão efetuada com sucesso!";
    }

    public function testeEmail()
    {
        $this->contato = new emailHelper();
        $this->contato->setAnexo(DIR_APLICACAO . '/uploads/propostaTemp/propostaRensoftware647-08-25-14.pdf');
        $this->contato->enviardois();
    }

    public function auditoriaUsuario()
    {
        $model = new Model();
        $unidade = new unidadeModel();
        $usuario = new usuarioModel();


        $listaUnidade = $unidade->consultaUnidadeall(null, null, null, null, 'unidade.codigo > 0', null, null, null);

        foreach ($listaUnidade as $unidade)
        {
            $lista[$unidade["nome"]] = array(
                "cidade" => $unidade["nomeCidadeUnidade"],
                "uf" => $unidade["siglaUfUnidade"],
                "usuarios" => $model->read(
                    null,
                    ["usuario.codigo" => "", "funcionario.nome" => "", "usuario.email" => "", "tipoUsuario.nome as nomeTipoUsuario" => ""],
                    "usuario",
                    "INNER JOIN tipoUsuario  ON tipoUsuario.codigo        = usuario.tipo_usuario
                         INNER JOIN tipoEntidade ON tipoEntidade.codigo        = tipoUsuario.tipo_entidade
                         INNER JOIN funcionario ON funcionario.codigo        = usuario.codigo_funcionario
                         INNER JOIN cliente     ON cliente.codigo            = funcionario.codigo_cliente
                         INNER JOIN cargo       ON funcionario.codigo_cargo  = cargo.codigo
                         INNER JOIN cidade      ON funcionario.codigo_cidade = cidade.codigo
                         INNER JOIN uf          ON uf.codigo                 = cidade.codigo_uf",
                    "funcionario.codigo_unidade = {$unidade['codigo']}",
                    "AND usuario.status = 1",
                    null,
                    null
                )
            );
        }

        $dados["itens"] = $lista;

        $renderiza = new renderHtmlHelper();
        $conteudo = $renderiza->render('adendo/relatorio/impressaoListaUsuarioRevenda', $dados);


        $expot = new exportaDadosHelper();
        $expot->paraDOC($conteudo, "listaUsuario.rtf");

        //$pdf = new geraPdfHelper();
        //$pdf->gerar($conteudo,'Lista de Usuário'.rand(0,999).'.pdf');
    }
}
