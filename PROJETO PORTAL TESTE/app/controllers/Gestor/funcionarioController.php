<?php

// ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class funcionario extends Controller
{
    public function index_Action()
    {
        $funcionarioGestor = new funcionarioGestorModel();
        $conversao = new conversaoHelper();
        $filtroFuncionario = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $filtroFuncionario['ativo'] = (!isset($filtroFuncionario['ativo']) ? 1 : (($filtroFuncionario['ativo'] == 0) ? 0 : 1));
        $wherePadrao = " funcionario.status = '{$filtroFuncionario['ativo']}' ";

        if (isset($filtroFuncionario['nome']) && !empty($filtroFuncionario['nome']))
        {
            if ($conversao->isInt($filtroFuncionario['nome']))
            {
                $filtroFuncionarioInt = $conversao->soNumero($filtroFuncionario['nome']);

               // $wherePadrao .= " and (funcionario.codigo = " . $filtroFuncionarioInt . "  and funcionario.status = " . $filtroFuncionario['ativo'] . " or LIMPA_CPF_CNPJ(funcionario.cnpj_cpf) = " . $filtroFuncionarioInt . " and funcionario.status = " . $filtroFuncionario['ativo'] . ")";
                $wherePadrao .= " and (funcionario.codigo = " . $filtroFuncionarioInt . "  and funcionario.status = " . $filtroFuncionario['ativo'] . " or (funcionario.cnpj_cpf) = " . $filtroFuncionarioInt . " and funcionario.status = " . $filtroFuncionario['ativo'] . ")";

            }
            else
            {
                $caracteres = explode(' ', trim($filtroFuncionario["nome"]));
                $whereFTemp = [];

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "funcionario.nome LIKE '%" . addslashes($caractere) . "%'";
                }

                $wherePadrao .= empty($whereFTemp) ? "" : " and (" . implode(' and ', $whereFTemp) . " or funcionario.email LIKE '%" . trim($filtroFuncionario['nome']) . "%' or funcionario.cnpj_cpf like '%" . trim($filtroFuncionario['nome']) . "%')";
            }
        }


        if ($filtroFuncionario["cargo"] > 0)
        {
            $wherePadrao .= " AND cargo.codigo = '{$filtroFuncionario["cargo"]}' ";
        }

        if (isset($filtroFuncionario['data_demissao']))
        {
            $wherePadrao .= " AND funcionario.demissao IS NOT NULL AND funcionario.demissao != '0000-00-00' ";
        }

        $wherePadrao .= " AND funcionario.tipo_entidade = 1 AND funcionario.codigo > 1 AND (u.codigo = 1 OR (u.revendaVinculadaMatriz in('s', 'S') AND u.codigo > 1))";       

        $dados['resultadoFuncionario'] = $funcionarioGestor->listaFuncionario(null, null, null, null, $wherePadrao, null, "funcionario.nome asc", 25);

        $this->view('Gestor/funcionario/index', $dados);
    }

    public function novo()
    {
        $this->view('Gestor/funcionario/novo');
    }

    public function cadastrar()
    {
        $conversor = new conversaoHelper();
        $gestorsession = new GestorSession();

        $ver = new verificaModel();
        $resVerEmail = $ver->DadosVerifica('funcionario', 'email=' . '"' . $_POST['email'] . '"');
        $resCpf = $ver->DadosVerifica('funcionario', 'cnpj_cpf=' . '"' . $_POST['cnpj_cpf'] . '"');
        $usuarioEmail = $ver->DadosVerifica('usuario', 'email=' . '"' . $_POST['email'] . '"');
        $resEmail = $ver->ValidaEmail("{$_POST['email']}");

        if (empty($_POST['nome']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nome',])->toastShow();
            exit;
        }

        if ($resCpf == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este CPF/CNPJ já está vinculado a um funcionário", 4000)->camposErros(['cnpj_cpf',])->toastShow();
            exit;
        }

        if (empty($_POST['cnpj_cpf']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo CPF/CNPJ está vazio", 4000)->camposErros(['cnpj_cpf',])->toastShow();
            exit;
        }

        if (isset($_POST['pessoaJuridica']))
        {
            if (strlen($conversor->soNumero($_POST['cnpj_cpf'])) != 14)
            {
                echo $gestorsession->toastErro('Atenção', "CNPJ inválido", 4000)->camposErros(['cnpj_cpf',])->toastShow();
                exit;
            }
        }
        else
        {
            if (strlen($conversor->soNumero($_POST['cnpj_cpf'])) != 11)
            {
                echo $gestorsession->toastErro('Atenção', "CPF inválido", 4000)->camposErros(['cnpj_cpf',])->toastShow();
                exit;
            }
        }

        if ($resVerEmail == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este Email já está vinculado a um funcionário", 4000)->camposErros(['email',])->toastShow();
            exit;
        }

        if ($usuarioEmail == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este Email já está vinculado a um Usuário", 4000)->camposErros(['email',])->toastShow();
            exit;
        }

        if (empty($_POST['email']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Email está vazio", 4000)->camposErros(['email',])->toastShow();
            exit;
        }

        if ($resEmail == false)
        {
            echo $gestorsession->toastErro('Atenção', "Email inválido", 4000)->camposErros(['email',])->toastShow();
            exit;
        }

        if (empty($_POST['senhaUsuario']))
        {
            echo $gestorsession->toastErro('Atenção', "Defina uma senha para o usuário", 4000)->camposErros(['senhaUsuario',])->toastShow();
            exit;
        }

        if ($_POST['senhaUsuario'] !== $_POST['senhaUsuario2'])
        {
            echo $gestorsession->toastErro('Atenção', "As senhas não conferem", 4000)->camposErros(['senhaUsuario', 'senhaUsuario2'])->toastShow();
            exit;
        }

        //Dados estáticos
        $tipo_entidade = 1;
        $unidade = 1;
        $cliente = 0;
        $contabilidade = 0;
        $parceiro = 0;
        $grupoUsuario = !empty($_POST["codigo_grupo"]) ? $_POST["codigo_grupo"] : 66;

        // Dados para inserir na tabela de funcionários
        // Esse dados estão sendo preparados aqui, pois eles passarão por um controle de tranzação logo em seguida
        $codigoFuncionarioMax = $this->codigoMax('funcionario') + 1;
        $salarioFinal = $conversor->Moeda($_POST['ultimo_salar']);
        $salario = $conversor->Moeda($_POST['salario']);
        $tokenFuncionario = $conversor->GeraToken();
        $arrayDadosInserirFuncionario = [
            'codigo' => $codigoFuncionarioMax,
            'data_cad' => date('Y-m-d H:i:s'),
            'codigo_cargo' => $_POST['codigo_cargo'],
            'imagem' => "Imagem",
            'nome' => $_POST['nome'],
            'nascimento' => conversaoHelper::convDataAmericano($_POST['nascimento']),
            'promoces' => $_POST['promoces'],
            'percentual_comissao' => $conversor->Moeda($_POST['percentualComissao']),
            'alt_salario' => $_POST['alt_salario'],
            'ultimo_cargo' => $_POST['ultimo_cargo'],
            'ultimo_salar' => $salarioFinal,
            'bairro' => $_POST['bairro'],
            'admissao' => conversaoHelper::convDataAmericano($_POST['admissao']),
            'salario' => $salario,
            'cep' => $_POST['cep'],
            'cnpj_cpf' => $_POST['cnpj_cpf'],
            'codigo_cidade' => $_POST['codigo_cidade'],
            'email' => $_POST['email'],
            'endereco' => $_POST['endereco'],
            'fone' => $_POST['fone'],
            'celular' => $_POST['celular'],
            'observacao' => $_POST['observacao'],
            'tipo_entidade' => $tipo_entidade,
            'vendedor' => $_POST['vendedor'],
            'codigo_unidade' => $unidade,
            'codigo_cliente' => $cliente,
            'codigo_contabilidade' => $contabilidade,
            'codigo_parceiro' => $parceiro,
            'token' => $tokenFuncionario,
            'rg' => $_POST['rg'],
            'status' => 1,
            'pessoaJuridica' => isset($_POST['pessoaJuridica']) ? 'sim' : 'nao',
            'tipo_pessoa' => isset($_POST['pessoaJuridica']) ? 1 : 0,
            'notifica_faturar_easyren' => isset($_POST['notifica_faturar_easyren']) ? 1 : 0,
            'codigo_funcionario_cadastro' => $_SESSION['dataEntidade'][0]['codigoFuncionario']
        ];
        // Fim dos dados de inserção do funcionário

        // Esse ponto será responsável para agrupar os dados do usuario respectivo ao do funcionário
        $tokenUsuario = $conversor->GeraToken();
        $codigoUsuarioMax = $this->codigoMax('usuario') + 1;
        $arrayDadosInserirUsuario = [
            "codigo" => $codigoUsuarioMax,
            "data_cad" => date("Y-m-d H:i:s"),
            "data_alt" => date("Y-m-d H:i:s"),
            "email" => $_POST['email'],
            "senha" => (hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $_POST['senhaUsuario'] . '')),
            "senha_temp" => "",
            "senha_temps" => "",
            "token" => $tokenUsuario,
            "tipo_usuario" => $grupoUsuario,
            "tipo_entidade" => $tipo_entidade,
            "codigo_funcionario" => $codigoFuncionarioMax,
            "status" => 1,
        ];
        // Fim dos dados de inserção do usuário

        try
        {            
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->insert("funcionario", $arrayDadosInserirFuncionario);
            $modelTranzactionOperacao->insert("usuario", $arrayDadosInserirUsuario);
            
            if (count($_POST['departamento']) > 0)
            {
                $relFuncionarioDepartamentoModel = new relFuncionarioDepartamentoModel();

                foreach ($_POST['departamento'] as $keyRelFD => $valorRelFD)
                {
                    $relFuncionarioDepartamentoModel->insert(null, [
                        "data_cad" => $this->DataHora(),
                        "codigo_funcionario" => $codigoFuncionarioMax,
                        "codigo_departamento" => $valorRelFD,
                        "tipo_entidade" => $_SESSION['dataEntidade'][0]['tipo_entidade'],
                        "status_check" => 1,
                        "status" => 1
                    ]);
                }
            }

            $this->adicionarPermissaoDeGrupo($modelTranzactionOperacao, $codigoUsuarioMax, $grupoUsuario);

            $arrDadosBanco['codigo'] = $codigoFuncionarioMax;
            $this->logFuncionario('cadastro', [], $arrDadosBanco, $modelTranzactionOperacao);

            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/funcionario/index_action');
            echo $gestorsession->toastSucesso('Sucesso', "Registro cadastrado com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }

    public function adicionarPermissaoDeGrupo($objConnection, $idUsuario, $idGrupo)
    {
        //aqui seta as permissões do usuário de acordo com o grupo em que ele foi cadastrado
        $sugestaoPermPagina = new sugestaoPermissaoGrupoModel();
        $paginasPermitidas = $sugestaoPermPagina->consultaPermissaoGrupo(null, null, null, null, 'codigo_grupo = ' . $idGrupo, null, null, null);

        $sugestaoPermAcao = new sugestaoPermissaoAcaoModel();
        $acoesPermitidas = $sugestaoPermAcao->consultaPermissaoAcao(null, null, null, null, 'codigo_grupo = ' . $idGrupo, null, null, null);

        $msgLogTabelaPermissoes = $_SESSION['dataEntidade'][0]['nome'] . ' | ' . date('d/m/Y h:i') . ' | Novo usuário criado';

        // $permi = new permissoesPaginaModel();
        foreach ($paginasPermitidas as $p)
        {
            $objConnection->insert("permissoesPagina", array(
                "codigo_usuario" => $idUsuario,
                "codigo_pagina" => $p['codigo_pagina'],
                "log_edicao" => $msgLogTabelaPermissoes
            ));
        }

        // $acoes = new permissoesAcoesModel();
        foreach ($acoesPermitidas as $a)
        {
            $objConnection->insert("permissoesAcoes", array(
                "codigo_acao" => $a['tipo_acao'],
                "tipo_acao" => $a['tipo_acao'],
                "codigo_usuario" => $idUsuario,
                "log_edicao" => $msgLogTabelaPermissoes
            ));
        }
    }

    public function editar()
    {
        $_ = null;
        $conversor = new conversaoHelper();

        $codigo = $this->GetParam("codigo");
        $where = "funcionario.codigo = " . intval($codigo);
        $funcionarioGestor = new funcionarioGestorModel();

        $wheregetUser = "codigo_funcionario = {$codigo}";
        $usuario = new usuarioGestorModel();
        $responseUser = $usuario->getUsuario($_, $_, $_, $_, $wheregetUser);

        $model = new Model();

        if (count($responseUser) < 1)
        {
            $getFucnionario = $funcionarioGestor->getFuncionario($_, $_, $_, $_, $where);
            if (count($getFucnionario) < 1)
            {
                $url = $_SERVER['HTTP_REFERER'];
                header("Location: {$url}");
            }

            $model->Db->beginTransaction();

            $tokenUsuario = $conversor->GeraToken();
            $codigoUsuarioMax = $this->codigoMax('usuario') + 1;
            $geraSenhaTemp = substr(md5(uniqid(rand(), true)), 3, 6);
            $senhaTemp = hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $geraSenhaTemp . '');
            $token = substr(md5(uniqid(rand(), true)), 3, 20) . 'ren';
            $arrayDadosInserirUsuario = [
                "codigo" => $codigoUsuarioMax,
                "data_cad" => date("Y-m-d H:i:s"),
                "data_alt" => date("Y-m-d H:i:s"),
                "email" => $getFucnionario[0]['email'],
                "codigo_funcionario" => $getFucnionario[0]['codigo'],
                "senha" => '',
                "senha_temps" => $geraSenhaTemp,
                "senha_temp" => $senhaTemp,
                "token" => $tokenUsuario,
                "url_token" => $token,
                "tipo_usuario" => 66,
                "tipo_entidade" => 1,
                "status" => 1,
            ];

            try
            {
                $model->insert("usuario", $arrayDadosInserirUsuario);
                $this->adicionarPermissaoDeGrupo($model, $codigoUsuarioMax, 66);
                $model->Db->commit();
            }
            catch (PDOException $e)
            {
                $model->Db->rollBack();
            }
        }

        $his = new Model();
        $dados['historicoObservacao'] = $his->read($_, $_, 'historicoObservacaoFuncionario', $_, "codigoFuncionario = {$codigo}");
        $dados['funcionario'] = $funcionarioGestor->consultaFuncionario($_, $_, $_, $_, $where);

        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $whereDocumentos = " documentosFuncionarios.status <> 2 and (documentosFuncionarios.publico = 1 or documentosFuncionarios.codigo_funcionario = {$codigo})";
        //$whereDocumentos .= " and documentosFuncionarios.tipo = 2 ";
        if (!empty($filtro['tipo']))
        {
            $whereDocumentos .= " and documentosFuncionarios.tipo = {$filtro['tipo']}";
        }
        $docModel = new documentosFuncionarioGestorModel();
        //$dados['arquivos'] = $docModel->consulta($whereDocumentos);
        $dados['arquivos'] = $docModel->consulta($whereDocumentos);

        $relFunDept = new relFuncionarioDepartamentoModel();
        $listaRelFunDept = $relFunDept->consultaRelFuncDept(null, null, null, null, "relFuncDept.codigo_funcionario = {$codigo}", null, null, null);
        $dados['listaRelFunDept'] = $listaRelFunDept;


        $this->view('Gestor/funcionario/editar', $dados);
    }

    public function update()
    {
        $codigo = $this->GetParam('codigo');
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();

        if (empty($_POST['demissao']))
        {
            $cpfFuncionario = $_POST['cnpj_cpf'];
            $emailFuncionario = $_POST["email"];

            $whereValidaUsuario = "status != 2 and email = '{$emailFuncionario}' AND codigo_funcionario != {$codigo}";
            $whereValidaFuncionario = "status != 2 AND email = '{$emailFuncionario}' AND codigo != {$codigo}";
            $whereValidaCpfFuncionario = "status != 2 AND cnpj_cpf = '{$cpfFuncionario}' AND codigo != {$codigo}";

            $ver = new verificaModel();
            $usuarioVerEmail = $ver->DadosVerifica('usuario', $whereValidaUsuario);
            $resVerEmail = $ver->DadosVerifica('funcionario', $whereValidaFuncionario);
            $resCpf = $ver->DadosVerifica('funcionario', $whereValidaCpfFuncionario);
            $resEmail = $ver->ValidaEmail("{$_POST['email']}");

            $modelConsulta = new Model();

            //* Validações do formulário
            if (empty($_POST['nome']))
            {
                echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nome',])->toastShow();
                exit;
            }

            if (empty($_POST['email']))
            {
                echo $gestorsession->toastErro('Atenção', "O campo Email está vazio", 4000)->camposErros(['email',])->toastShow();
                exit;
            }

            if ($resEmail == false)
            {
                echo $gestorsession->toastErro('Email inválido', "Por favor, verifique seu email e tente novamente", 4000)->camposErros(['email',])->toastShow();
                exit;
            }

            if ($resVerEmail == true)
            {
                $mensagemValidacao = "Este E-mail já está vinculado a um funcionário";
                $validacao = $modelConsulta->read(null, ["codigo" => "", "nome" => ""], "funcionario", null, $whereValidaFuncionario, null, "codigo DESC", 1);

                if ($validacao)
                {
                    $mensagemValidacao .= "<hr style='border-color:white'>Código funcionário: {$validacao[0]['codigo']}<br>Nome: {$validacao[0]['nome']}";
                }

                echo $gestorsession->toastErro('Atenção', $mensagemValidacao, 10000)->camposErros(['email',])->toastShow();
                exit;
            }

            if (isset($_POST['pessoaJuridica']))
            {
                if (strlen($conversor->soNumero($_POST['cnpj_cpf'])) != 14)
                {
                    echo $gestorsession->toastErro('Atenção', "CNPJ inválido", 4000)->camposErros(['cnpj_cpf',])->toastShow();
                    exit;
                }
            }
            else
            {
                if (strlen($conversor->soNumero($_POST['cnpj_cpf'])) != 11)
                {
                    echo $gestorsession->toastErro('Atenção', "CPF inválido", 4000)->camposErros(['cnpj_cpf',])->toastShow();
                    exit;
                }
            }

            if (empty($_POST['cnpj_cpf']))
            {
                echo $gestorsession->toastErro('Atenção', "O campo CPF/CNPJ está vazio", 4000)->camposErros(['cnpj_cpf',])->toastShow();
                exit;
            }

            if ($resCpf == true)
            {
                $mensagemValidacao = "Este CPF/CNPJ já está vinculado a um funcionário";
                $validacao = $modelConsulta->read(null, ["codigo" => "", "nome" => ""], "funcionario", null, $whereValidaCpfFuncionario, null, "codigo DESC", 1);

                if ($validacao)
                {
                    $mensagemValidacao .= "<hr style='border-color:white'>Código funcionário: {$validacao[0]['codigo']}<br>Nome: {$validacao[0]['nome']}";
                }

                echo $gestorsession->toastErro('Atenção', $mensagemValidacao, 10000)->camposErros(['cnpj_cpf',])->toastShow();
                exit;
            }

            if ($usuarioVerEmail == true)
            {
                $mensagemValidacao = "Este E-mail já está vinculado a um usuário";
                $inner = "INNER JOIN funcionario ON funcionario.codigo = usuario.codigo_funcionario";
                $validacao = $modelConsulta->read(null, ["funcionario.codigo" => "", "funcionario.nome" => ""], "usuario", $inner, "usuario.status != 2 and usuario.email = '{$emailFuncionario}' AND usuario.codigo_funcionario != {$codigo}", null, "codigo DESC", 1);

                if ($validacao)
                {
                    $mensagemValidacao .= "<hr style='border-color:white'>Código funcionário: {$validacao[0]['codigo']}<br>Nome: {$validacao[0]['nome']}";
                }

                echo $gestorsession->toastErro('Atenção', $mensagemValidacao, 10000)->camposErros(['email',])->toastShow();
                exit;
            }
        }

        
        $salario = $conversor->Moeda($_POST['salario']);
        $salarioFinal = $conversor->Moeda($_POST['ultimo_salar']);
        $arrdadosFuncionarioCadastro = [
            'data_alt' => date('Y-m-d H:i:s'),
            'codigo_cargo' => $_POST['codigo_cargo'],
            'imagem' => "Imagem",
            'nome' => $_POST['nome'],
            'nascimento' => conversaoHelper::convDataAmericano($_POST['nascimento']),
            'promoces' => $_POST['promoces'],
            'percentual_comissao' => $conversor->Moeda($_POST['percentualComissao']),
            'alt_salario' => $_POST['alt_salario'],
            'motivo_demis' => $_POST['motivo_demis'],
            'ultimo_cargo' => $_POST['ultimo_cargo'],
            'hist_final' => $_POST['hist_final'],
            'bairro' => $_POST['bairro'],
            'admissao' => conversaoHelper::convDataAmericano($_POST['admissao']),
            'salario' => $salario,
            'cep' => $_POST['cep'],
            'cnpj_cpf' => $_POST['cnpj_cpf'],
            'codigo_cidade' => $_POST['codigo_cidade'],
            'email' => $_POST['email'],
            'endereco' => $_POST['endereco'],
            'fone' => $_POST['fone'],
            'celular' => $_POST['celular'],
            'observacao' => $_POST['observacao'],
            'ultimo_salar' => $salarioFinal,
            'vendedor' => $_POST['vendedor'],
            'rg' => $_POST['rg'],
            'pessoaJuridica' => isset($_POST['pessoaJuridica']) ? 'sim' : 'nao',
            'tipo_pessoa' => isset($_POST['pessoaJuridica']) ? 1 : 0,
            'notifica_faturar_easyren' => isset($_POST['notifica_faturar_easyren']) ? 1 : 0,
        ];

        $arrdadosFuncionarioCadastro['status'] = 1;
        $statusUsuario = 1;
        $arrdadosFuncionarioCadastro['demissao'] = conversaoHelper::convDataAmericano($_POST['demissao']);

        if ($arrdadosFuncionarioCadastro['demissao'] != '')
        {
            $arrdadosFuncionarioCadastro['status'] = 0;
            $statusUsuario = 0;
        }

        $arrDadosUsuarioEditar = [
            'email' => $_POST['email'],
            'status' => $statusUsuario,
        ];

        $modelTranzactionOperacao = new Model();
        $getFuncioanrio = $modelTranzactionOperacao->read(null, null, 'funcionario', null, "codigo = {$codigo}", null, null, null);

        $modelTranzactionOperacao->Db->beginTransaction();

        try
        {
            $relFuncionarioDepartamentoModel = new relFuncionarioDepartamentoModel();

            if (count($_POST['departamento']) > 0)
            {
                $relFuncionarioDepartamentoModel->delete('relFuncDept.codigo_funcionario = ' . $codigo . ' AND relFuncDept.tipo_entidade =' . $_SESSION['dataEntidade'][0]['tipo_entidade']);

                foreach ($_POST['departamento'] as $keyRelFD => $valorRelFD)
                {
                    $relFuncionarioDepartamentoModel->insert(null, [
                        "data_cad" => $this->DataHora(),
                        "codigo_funcionario" => $codigo,
                        "codigo_departamento" => $valorRelFD,
                        "tipo_entidade" => $_SESSION['dataEntidade'][0]['tipo_entidade'],
                        "status_check" => 1,
                        "status" => 1
                    ]);
                }
            }
            else
            {
                $relFuncionarioDepartamentoModel->delete("relFuncDept.codigo_funcionario = " . $codigo . " AND relFuncDept.tipo_entidade = " . $_SESSION['dataEntidade'][0]['tipo_entidade']);
            }

            $modelTranzactionOperacao->update("funcionario", $arrdadosFuncionarioCadastro, "codigo = " . intval($codigo));
            $modelTranzactionOperacao->update("usuario", $arrDadosUsuarioEditar, "codigo_funcionario = " . intval($codigo));

            $this->logFuncionario('edicao', $arrdadosFuncionarioCadastro, $getFuncioanrio[0], $modelTranzactionOperacao);
            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/funcionario/index_action');
            echo $gestorsession->toastSucesso('Sucesso', "Registro editado com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigo = $this->GetParam('codigo');

        $funcionarioGestor = new funcionarioGestorModel();
        $whereGet = "codigo = " . intval($codigo);
        $obterFuncionario = $funcionarioGestor->getFuncionario(null, null, null, null, $whereGet, null, null, null)[0];

        //Edição de funcionário
        /**/
        $arrDadosFuncionarioDeletar = [
            /**/
            'cnpj_cpf' => null,
            /**/
            'rg' => null,
            /**/
            'email' => $obterFuncionario['email'] . "E",
            /**/
            'demissao' => date('Y-m-d H:i:s'),
            /**/
            'status' => 2,
            /**/
        ];
        // FIM - Edição de funcionário

        // Edição de Usuário
        /**/
        $arrDadosUsuarioDeletar = [
            /**/
            'email' => $obterFuncionario['email'] . "E",
            /**/
            'status' => 2,
            /**/
        ];
        // FIM - Edição de Usuário

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();


            $modelTranzactionOperacao->update("funcionario", $arrDadosFuncionarioDeletar, "codigo = " . intval($codigo));
            $modelTranzactionOperacao->update("usuario", $arrDadosUsuarioDeletar, "codigo_funcionario = " . intval($codigo));
            $arrDadosBanco['codigo'] = $codigo;
            $this->logFuncionario('excluido', [], $arrDadosBanco, $modelTranzactionOperacao);

            $modelTranzactionOperacao->Db->commit();

            $location = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', 'Registro excluido com sucesso!')->redirect($location)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function logFuncionario($tipo = 'edicao', $arrDadosInput, $arrDadosBanco, $transaction)
    {
        $conversor = new conversaoHelper();

        if ($tipo == 'cadastro')
        {
            $dadosInsert = [
                'codigoFuncionario' => $arrDadosBanco['codigo'],
                'titulo' => 'Cadastro de Funcionário',
                'observacao' => "Funcionario cadastrado com sucesso",
                'nomeUsuario' => $this->authUserData('nome'),
                'dataCad' => date('Y-m-d H:i:s'),
            ];
            $transaction->insert('historicoObservacaoFuncionario', $dadosInsert);
        }

        if ($tipo == 'edicao')
        {
            if ($arrDadosInput['nome'] != $arrDadosBanco['nome'])
            {
                $dadosInsertObservacao .= "Nome alterado de {$arrDadosBanco['nome']} para {$arrDadosInput['nome']} <br />";
            }

            if ($arrDadosInput['demissao'] != '')
            {
                if (strtotime($arrDadosInput['demissao']) != strtotime($arrDadosBanco['demissao']))
                {
                    $dadosInsertObservacao .= "Funcionário Demitido <br />";
                }
            }
            if ($conversor->soNumero($arrDadosInput['cnpj_cpf']) != $conversor->soNumero($arrDadosBanco['cnpj_cpf']))
            {
                $dadosInsertObservacao .= "Alteração de CPF/CNPJ de {$arrDadosBanco['cnpj_cpf']} para {$arrDadosInput['cnpj_cpf']} <br />";
            }
            if ($arrDadosInput['email'] != $arrDadosBanco['email'])
            {
                $dadosInsertObservacao .= "Alteração de email de {$arrDadosBanco['email']} para {$arrDadosInput['email']} <br />";
            }
            if ($arrDadosInput['status'] != $arrDadosBanco['status'])
            {
                $arrDadosBancoStatus = ($arrDadosBanco['status'] == 1 ? 'Ativo' : 'Inativo');
                $arrDadosInputStatus = ($arrDadosInput['status'] == 1 ? 'Ativo' : 'Inativo');
                $dadosInsertObservacao .= "Alteração de Status de {$arrDadosBancoStatus} para {$arrDadosInputStatus} <br />";
            }
            if ($arrDadosInput['vendedor'] != $arrDadosBanco['vendedor'])
            {
                $inputVendedor = $arrDadosInput['vendedor'] == 1 ? 'Vendedor' : 'Não vendedor';
                $bancoVendedor = $arrDadosBanco['vendedor'] == 1 ? 'Vendedor' : 'Não vendedor';
                $dadosInsertObservacao .= "Alteração de Vendedor de {$bancoVendedor} para {$inputVendedor} <br />";
            }
            $dadosInsert = [
                'codigoFuncionario' => $arrDadosBanco['codigo'],
                'titulo' => 'Alteração de Cadastro',
                'observacao' => $dadosInsertObservacao,
                'nomeUsuario' => $this->authUserData('nome'),
                'dataCad' => date('Y-m-d H:i:s'),
            ];
            if ($dadosInsertObservacao != '')
            {
                $transaction->insert('historicoObservacaoFuncionario', $dadosInsert);
            }
        }

        if ($tipo == 'excluido')
        {
            $dadosInsert = [
                'codigoFuncionario' => $arrDadosBanco['codigo'],
                'titulo' => 'Exclusão de Cadastro',
                'observacao' => "funcionario Excluido com sucesso",
                'nomeUsuario' => $this->authUserData('nome'),
                'dataCad' => date('Y-m-d H:i:s'),
            ];
            $transaction->insert('historicoObservacaoFuncionario', $dadosInsert);
        }
    }

    public function validaSenhaFuncionarioPortal()
    {
        $codigo = $this->descriptografaParametro($_POST["c"]);
        $senha = $this->descriptografaParametro($_POST["s"]);
        $senha = hash("sha512", "cb79cfab7443ecf6d400211f0098624f0db76d9e{$senha}");
        $where = "codigo_funcionario = {$codigo} AND senha = '{$senha}' AND status = 1";

        $model = new Model();
        $model->_tabela = "usuario";
        $usuario = $model->read(null, null, null, null, $where, null, null, null);
        $result = !empty($usuario) ? true : false;

        echo json_encode(["status" => $result]);
        exit;
    }
}
