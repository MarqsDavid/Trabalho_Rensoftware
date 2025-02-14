<?php

class contabilidades extends Controller
{
    public function index_Action()
    {
        $gestorContabilidade = new contabilidadesGestorModel();
        $conversao = new conversaoHelper();
        $filtroContabilidade = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        if (count($filtroContabilidade['ativo']) < 1)
        {
            $wherePadrao = "contabilidade.status =  1 AND contabilidade.codigo > 0";
        }
        else
        {
            $wherePadrao = "contabilidade.codigo > 0";
        }

        if ($filtroContabilidade['nome'] != '')
        {
            if ($conversao->isInt($filtroContabilidade['nome']))
            {
                $filtroContabilidadeInt = $conversao->soNumero($filtroContabilidade['nome']);
                $wherePadrao .= " AND contabilidade.codigo = " . $filtroContabilidadeInt . "  AND contabilidade.status = " . $filtroContabilidade['ativo'] . " or REPLACE(REPLACE(REPLACE(contabilidade.cnpjCpf,'/',''), '-', ''), '.', '') = " . $filtroContabilidadeInt . " and contabilidade.status = " . $filtroContabilidade['ativo'];
            }
            elseif (is_string($filtroContabilidade['nome']))
            {
                $caracteres = explode(' ', trim($filtroContabilidade["nome"]));
                $whereFTemp = [];

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "contabilidade.nome LIKE '%" . addslashes($caractere) . "%'";
                }

                $wherePadrao .= empty($whereFTemp) ? "" : " AND (" . implode(' AND ', $whereFTemp) . " OR contabilidade.email LIKE '%" . trim($filtroContabilidade['nome']) . "%' OR contabilidade.cnpjCpf LIKE '%" . trim($filtroContabilidade['nome']) . "%')";
            }
        }

        if ($filtroContabilidade['ativo'] != '')
        {
            if ($filtroContabilidade['ativo'] == 1)
            {
                $wherePadrao .= " AND contabilidade.status = 1";
            }

            if ($filtroContabilidade['ativo'] == 0)
            {
                $wherePadrao .= " AND contabilidade.status = 0";
            }
        }

        if (!empty($filtroContabilidade["acessoEasyRen"]))
        {
            if ($filtroContabilidade["acessoEasyRen"] == "1")
            {
                $wherePadrao .= " AND contabilidade.acessoEasyRen = 1 ";
            }
            else if ($filtroContabilidade["acessoEasyRen"] == "2")
            {
                $wherePadrao .= " AND contabilidade.acessoEasyRen = 0 ";
            }
        }

        $dados['listaContabilidades'] = $gestorContabilidade->getContabilidadeListar(null, null, null, null, $wherePadrao, null, null, 25);

        $this->view('Gestor/contabilidades/index', $dados);
    }

    public function novo()
    {
        $appContabil = new aplicativoContabilidadeModel();
        $dados['appContabil'] = $appContabil->consultaAplicativoContabilidade(null, null, null, null, 'status = 1', null, null, null);

        $this->view('Gestor/contabilidades/novo', $dados);
    }

    public function cadastrar()
    {
        $conversor = new conversaoHelper();
        //Sessão para retorno de mensgens
        $gestorsession = new GestorSession();
        //Obtendo o último codigo da tabela


        //* Validações do formulário
        $ver = new verificaModel();

        // verifiacações de Funcionário
        $resCpfContabil = $ver->DadosVerifica('contabilidade', 'cnpjCpf=' . '"' . $_POST['cnpj_cpf'] . '"');
        $resVerEmaiContabil = $ver->DadosVerifica('contabilidade', 'email=' . '"' . $_POST['email'] . '"');

        // verifiacações de Funcionário
        $resVerEmail = $ver->DadosVerifica('funcionario', 'email=' . '"' . $_POST['email'] . '"');
        $resCpf = $ver->DadosVerifica('funcionario', 'cnpj_cpf=' . '"' . $_POST['cnpj_cpf'] . '"');

        // verifiacações de Usuário
        $usuarioEmail = $ver->DadosVerifica('usuario', 'email=' . '"' . $_POST['email'] . '"');
        $resEmail = $ver->ValidaEmail("{$_POST['email']}");

        if (empty($_POST['nome']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nome',])->toastShow();
            exit;
        }

        if ($resCpfContabil == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este CPF/CNPJ já está vinculado a uma contabilidade", 4000)->camposErros(['cnpj_cpf',])->toastShow();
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

        if ($resVerEmaiContabil == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este Email já está vinculado a uma contabilidade", 4000)->camposErros(['email',])->toastShow();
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

        // nessa parte realizamos a inserção dos dados na tabela de contabilidade
        $tokencontabil = $conversor->GeraToken();
        $codigoContabilidadeMax = $this->codigoMax('contabilidade') + 1;
        $arrayDadosContabilidade = [
            'codigo' => $codigoContabilidadeMax,
            'data_cad' => date('Y-m-d H:i:s'),
            'imagem_pessoa' => "Imagem",
            'nome' => $_POST['nome'],
            'razao' => $_POST['razao'],
            'tipo_pessoa' => isset($_POST['pessoaJuridica']) ? 1 : 0,
            'bairro' => $_POST['bairro'],
            'celular' => $_POST['celular'],
            'cep' => $_POST['cep'],
            'cnpjCpf' => $_POST['cnpj_cpf'],
            'codCidade' => $_POST['codigo_cidade'],
            'contato' => $_POST['fone'],
            'email' => $_POST['email'],
            'endereco' => $_POST['endereco'],
            'token' => $tokencontabil,
            'status' => 1,
            'codigoSistemaContabil' => $_POST['codigoSistemaContabil'],
            "contato_nome" => $_POST["contato_nome"],
            'contato_email' => $_POST['contato_email'],
            'responsavel_email' => $_POST['responsavel_email'],
            'contato_celular' => $_POST['contato_celular'],
            'responsavel_nome' => $_POST['responsavel_nome'],
            'responsavel_crc' => $_POST['responsavel_crc'],
            'responsavel_celular' => $_POST['responsavel_celular'],
            'observacao' => $_POST['observacao'],
            'data_sincronizacao' => date('Y-m-d H:i:s'),
        ];

        // Inserção de dados respectivo ao funcinario da contabilidade
        $codigoFuncionarioMax = $this->codigoMax('funcionario') + 1;
        $tokenFuncionario = $conversor->GeraToken();
        $arrayDadosFuncionario = [
            'codigo' => $codigoFuncionarioMax,
            'data_cad' => date('Y-m-d H:i:s'),
            'data_alt' => date('Y-m-d H:i:s'),
            'codigo_cargo' => 3,
            'imagem' => "Imagem",
            'nome' => $_POST['nome'],
            'nascimento' => conversaoHelper::convDataAmericano($_POST['nascimento']),
            'promoces' => $_POST['promoces'],
            'alt_salario' => $_POST['alt_salario'],
            'ultimo_cargo' => $_POST['ultimo_cargo'],
            'ultimo_salar' => 0,
            'tipo_pessoa' => isset($_POST['pessoaJuridica']) ? 1 : 0,
            'bairro' => $_POST['bairro'],
            'admissao' => conversaoHelper::convDataAmericano($_POST['admissao']),
            'salario' => 0,
            'cep' => $_POST['cep'],
            'cnpj_cpf' => $_POST['cnpj_cpf'],
            'codigo_cidade' => $_POST['codigo_cidade'],
            'email' => $_POST['email'],
            'endereco' => $_POST['endereco'],
            'fone' => $_POST['fone'],
            'celular' => $_POST['celular'],
            'observacao' => $_POST['observacao'],
            'tipo_entidade' => 3,
            'vendedor' => 0,
            'codigo_unidade' => 0,
            'codigo_cliente' => 0,
            'codigo_contabilidade' => $codigoContabilidadeMax,
            'codigo_parceiro' => 0,
            'token' => $tokenFuncionario,
            'rg' => $_POST['rg'],
            'status' => 1,
            'pessoaJuridica' => isset($_POST['pessoaJuridica']) ? 'sim' : 'nao',
            'principal' => 'sim',
        ];

        /**
         * Grupo padrão no cadastro da contabilidade
         * Thiago Barros 07/05/2020
         */
        $grupoContabil = 5;

        // Aqui, será onde o usuario da contbilidade será inserido
        $codigoUsuarioMax = $this->codigoMax('usuario') + 1;
        $tokenUsuario = $conversor->GeraToken();
        $senhaUsuario = round(1, 9999);
        $arrayDadosUsuario = [
            "codigo" => $codigoUsuarioMax,
            "data_cad" => date("Y-m-d H:i:s"),
            "email" => $_POST['email'],
            "senha" => (hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $senhaUsuario . '')),
            "senha_temp" => "",
            "senha_temps" => "",
            "token" => $tokenUsuario,
            "tipo_usuario" => $grupoContabil,
            "tipo_entidade" => 3,
            "codigo_funcionario" => $codigoFuncionarioMax,
            "status" => 1,
        ];

        // Inserção na tabela de pessoas
        $arrayDadosPessoa = [
            'data_cad' => date("Y-m-d H:i:s"),
            'codigo_entidade' => $codigoContabilidadeMax,
            'token_entidade' => $tokencontabil,
            'tipo_entidade' => 3,
            'status' => 1,
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->insert("contabilidade", $arrayDadosContabilidade);
            $modelTranzactionOperacao->insert("funcionario", $arrayDadosFuncionario);
            $modelTranzactionOperacao->insert("usuario", $arrayDadosUsuario);
            $this->adicionarPermissaoDeGrupo($modelTranzactionOperacao, $codigoUsuarioMax, $grupoContabil);
            $modelTranzactionOperacao->insert("pessoa", $arrayDadosPessoa);

            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/contabilidades/index_action');
            echo $gestorsession->toastSucesso('Sucesso', "Registro cadastrado com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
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

        foreach ($paginasPermitidas as $p)
        {
            $objConnection->insert("permissoesPagina", array(
                "codigo_usuario" => $idUsuario,
                "codigo_pagina" => $p['codigo_pagina'],
                "log_edicao" => $msgLogTabelaPermissoes
            ));
        }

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
        $contabilidadeGestor = new contabilidadesGestorModel();
        $codigo = $this->GetParam("codigo");
        $wherePadrao = "contabilidade.codigo = {$codigo}";
        $dados['contabilidade'] = $contabilidadeGestor->getcontabilidadeEditar(null, null, null, null, $wherePadrao, null, null, 1)[0];

        $appContabil = new aplicativoContabilidadeModel();
        $dados['appContabil'] = $appContabil->consultaAplicativoContabilidade(null, null, null, null, 'status = 1', null, null, null);
        $this->view('Gestor/contabilidades/editar', $dados);
    }

    public function update()
    {
        $conversor = new conversaoHelper();
        $gestorsession = new GestorSession();
        $codigoDeOperacaoContabilidade = $this->getParam('codigo');
        $codigoFuncionario = $this->GetParam("funcionario");

        $ver = new verificaModel();

        // validações respctivo a funcionario e usuarios

        $resVerEmail = $ver->DadosVerifica('contabilidade', "status != 2 and email ='" . $_POST['email'] . "' and codigo != " . $codigoDeOperacaoContabilidade);
        $resCpf = $ver->DadosVerifica('contabilidade', 'status != 2 and cnpjCpf=' . '"' . $_POST['cnpj_cpf'] . '" and codigo != ' . $codigoDeOperacaoContabilidade);


        $resEmail = $ver->ValidaEmail("{$_POST['email']}");

        if (empty($_POST['nome']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 1000)->camposErros(['nome',])->toastShow();
            exit;
        }

        if ($resCpf == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este CPF/CNPJ já está vinculado a uma Contabilidade", 3000)->camposErros(['cnpj_cpf',])->toastShow();
            exit;
        }

        if (empty($_POST['cnpj_cpf']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo CPF/CNPJ está vazio", 3000)->camposErros(['cnpj_cpf',])->toastShow();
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
            echo $gestorsession->toastErro('Atenção', "Este Email já está vinculado a uma Contabilidade", 3000)->camposErros(['email',])->toastShow();
            exit;
        }

        if (empty($_POST['email']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Email está vazio", 3000)->camposErros(['email',])->toastShow();
            exit;
        }

        if ($resEmail == false)
        {
            echo $gestorsession->toastErro('Atenção', "Email inválido", 3000)->camposErros(['email',])->toastShow();
            exit;
        }

        if ($codigoFuncionario != 'semFuncionario' && is_int($codigoFuncionario))
        {

            $resVerEmailFuncionario = $ver->DadosVerifica("funcionario", "status != 2 and  email = '" . $_POST['email'] . "' and codigo != " . $codigoFuncionario);
            $resCpfFuncionario = $ver->DadosVerifica('funcionario', 'status != 2 and  cnpj_cpf =' . '"' . $_POST['cnpj_cpf'] . '"  and codigo != ' . $codigoFuncionario);

            $usuarioEmail = $ver->DadosVerifica('usuario', "status != 2 and email='" . $_POST['email'] . "' and codigo_funcionario != " . $codigoFuncionario);

            if ($resVerEmailFuncionario == true)
            {
                echo $gestorsession->toastErro('Atenção', "Este Email já está vinculado a um Funcionário", 3000)->camposErros(['email',])->toastShow();
                exit;
            }

            if ($resCpfFuncionario == true)
            {
                echo $gestorsession->toastErro('Atenção', "Este CPF/CNPJ já está vinculado a um Funcionário", 3000)->camposErros(['cnpj_cpf',])->toastShow();
                exit;
            }

            if ($usuarioEmail == true)
            {
                echo $gestorsession->toastErro('Atenção', "Este Email já está vinculado a um Usuário", 3000)->camposErros(['email',])->toastShow();
                exit;
            }
        }

        // Alteração que envolve a revenda do funcionario principal
        $arrayDadosContabilidade = [
            'data_alt' => date('Y-m-d H:i:s'),
            'imagem_pessoa' => "Imagem",
            'nome' => $_POST['nome'],
            'razao' => $_POST['razao'],
            'tipo_pessoa' => isset($_POST['pessoaJuridica']) ? 1 : 0,
            'bairro' => $_POST['bairro'],
            'celular' => $_POST['celular'],
            'cep' => $_POST['cep'],
            'cnpjCpf' => $_POST['cnpj_cpf'],
            'codCidade' => $_POST['codigo_cidade'],
            'contato' => $_POST['fone'],
            'email' => $_POST['email'],
            'endereco' => $_POST['endereco'],
            'codigoSistemaContabil' => $_POST['codigoSistemaContabil'],
            "contato_nome" => $_POST["contato_nome"],
            "contato_email" => $_POST["contato_email"],
            'responsavel_email' => $_POST['responsavel_email'],
            'contato_celular' => $_POST['contato_celular'],
            'responsavel_nome' => $_POST['responsavel_nome'],
            'responsavel_crc' => $_POST['responsavel_crc'],
            'responsavel_celular' => $_POST['responsavel_celular'],
            'observacao' => $_POST['observacao'],
        ];

        // alteração ligada a tabela de funcionário, este funcionário é o principal da contabilidade
        $arrayDadosFuncionario = [
            'data_alt' => date('Y-m-d H:i:s'),
            'nome' => $_POST['nome'],
            'bairro' => $_POST['bairro'],
            'cep' => $_POST['cep'],
            'cnpj_cpf' => $_POST['cnpj_cpf'],
            'codigo_cidade' => $_POST['codigo_cidade'],
            'email' => $_POST['email'],
            'endereco' => $_POST['endereco'],
            'fone' => $_POST['fone'],
            'celular' => $_POST['celular'],
            'observacao' => $_POST['observacao'],
            'pessoaJuridica' => isset($_POST['pessoaJuridica']) ? 'sim' : 'nao',
            'tipo_pessoa' => isset($_POST['pessoaJuridica']) ? 1 : 0,
        ];


        // operação que envolve a atualização do usuário do funcionário
        $arrayDadosUsuario = [
            "data_alt" => date("Y-m-d H:i:s"),
            "email" => $_POST['email'],
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->update("contabilidade", $arrayDadosContabilidade, "codigo = " . $codigoDeOperacaoContabilidade);

            if ($codigoFuncionario != 'semFuncionario' && is_int($codigoFuncionario))
            {
                $modelTranzactionOperacao->update("funcionario", $arrayDadosFuncionario, "codigo = " . $codigoFuncionario . " and principal = 'sim'");
                $modelTranzactionOperacao->update("usuario", $arrayDadosUsuario, "codigo_funcionario = " . $codigoFuncionario);
            }

            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/contabilidades/index_action');
            echo $gestorsession->toastSucesso('Sucesso', "Registro editado com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    // Este método serve para verificar se existe um funcionario no momento da edição,
    // caso não exista, ele cria, se existir ele edita.
    // public function temNaoTemFuncionarioParaEditar(){


    // }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        // Este é o código da revenda, pois isso inplica na seguinte sutuação, caso a revenda seja excluida,
        // todos os funcionário e usuários serão excluidos junto com a mesma
        $codigo = $this->GetParam('codigo');

        $contabilidade = new contabilidadesGestorModel();
        $contabilidade->update(
            null,
            [
                "status" => "2",
            ],
            "codigo = " . $codigo
        );

        $funcionarioGestor = new funcionarioGestorModel();

        $whereGet = "codigo_contabilidade = " . $codigo;
        $obterFuncionario = $funcionarioGestor->getFuncionario(null, null, null, null, $whereGet, null, null, null);

        $codigosFuncionarios = [];
        foreach ($obterFuncionario as $key => $valueFuncionario)
        {
            $codigosFuncionarios[] = $valueFuncionario['codigo'];
            $funcionarioGestor->update(
                null,
                [
                    'cnpj_cpf' => null,
                    'rg' => null,
                    'email' => $valueFuncionario['email'] . "E",
                    'demissao' => date('Y-m-d H:i:s'),
                    'status' => 2,
                ],
                "codigo = " . $valueFuncionario['codigo']
            );
        }

        $usuarioGestor = new usuarioGestorModel();
        $arrCodigosFuncionario = implode(',', $codigosFuncionarios);
        $whereGetUsuario = "codigo_funcionario in({$arrCodigosFuncionario})";
        $resultadoUsuario = $usuarioGestor->getUsuario(null, null, null, null, $whereGetUsuario, null, null, null);

        foreach ($resultadoUsuario as $key => $valueUsuario)
        {
            $usuarioGestor->update(
                null,
                [
                    'email' => $valueUsuario['email'] . "E",
                    'status' => 2,
                ],
                "codigo = " . $valueUsuario['codigo']
            );
        }

        $pessoa = new pessoaModel();
        $pessoa->update(
            null,
            [
                'data_alt' => date("Y-m-d H:i:s"),
                'status' => 2,
            ],
            "codigo_entidade = " . $codigo
        );

        $location = $_SERVER['HTTP_REFERER'];
        echo $gestorsession->toastSucesso('Sucesso', 'Contabilidade excluida com sucesso')->redirect($location)->toastShow();
    }

    public function cadastrarContabilidadeNoEasyRenComoCliente()
    {
        $gestorsession = new GestorSession();

        try
        {

            $codigo = $this->GetParam('codigo');
            $gestorContabilidade = new contabilidadesGestorModel();
            $where = " contabilidade.codigo = {$codigo}";
            $resultado = $gestorContabilidade->getcontabilidade($where);

            if (count($resultado) < 1)
            {

                return false;
            }

            $senha = $resultado[0]['nome'][0] . rand(9900, 999999);
            $dadosApiEasyren = [
                'Nome' => $resultado[0]['nome'],
                'Razao' => $resultado[0]['razao'],
                'PFJ' => ($resultado[0]['tipo_pessoa'] == 1 ? 'J' : 'F'),
                'CPF' => $resultado[0]['cnpjCpf'],
                'Telefone' => ($resultado[0]['fone'] != '' ? $resultado[0]['fone'] : '(00) 0000-0000'),
                'Logradouro' => ($resultado[0]['endereco'] != '' ? $resultado[0]['endereco'] : 'Não informado'),
                'Numero' => '0',
                'IDClienteGestorWeb' => 73550033,// Este código está fixo, porque esse cliente é padrão para o cadastro de todas a contabilidade,
                // este codigo "73550025" de cliente serve para todas as contabilidades, pois é um cliente padrão para todas as contabilidades -> Ricardo Batista 28/08/2020
                'CEP' => ($resultado[0]['cep'] != '' ? $resultado[0]['cep'] : '00.000-000'),
                'Email' => $resultado[0]['email'],
                'CRT' => '1',
                'LojaMatriz' => 'S',
                'SenhaAcesso' => $senha,
                "DescricaoCidade" => $resultado[0]['nomeCidade'],
                "SiglaUF" => $resultado[0]['siglaUf'],
                "ContadorClienteEasyRen" => 1,
                "ConexaoBanco" => model::configuracao()['configBancosEasyRen']['bancoPadraoEasyRenContador'],
            ];

           
            $contasReceber = new contasReceberGestorModel();
            $resultadoCadastro = $contasReceber->cadastrarNovaLojaEasyren($dadosApiEasyren);

            
            if ($resultadoCadastro == true)
            {

                $dadosUpdateContabilidade = [
                    'acessoEasyRen' => 1,
                    'senhaEasyRen' => $senha,
                ];

                $contabilidade = new contabilidadesGestorModel();
                $contabilidade->update(null, $dadosUpdateContabilidade, "codigo = {$codigo}");

                $location = $_SERVER['HTTP_REFERER'];
                echo $gestorsession->toastSucesso('Sucesso', 'Contabilidade cadastrada com sucesso no EasyRen')->redirect($location)->toastShow();

            }
            else
            {

                $contasReceber->ApresentaErroApiEasyRen();

                $location = $_SERVER['HTTP_REFERER'];
                echo $gestorsession->toastErro('Sucesso', 'Não foi possível gerar uma contabilidade como cliente no EasyRen')->redirect($location)->toastShow();
                exit;
            }


        }
        catch (\Exception $e)
        {

            $contasReceber->ApresentaErroApiEasyRen();

            $location = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastErro('Sucesso', 'Não foi possível gerar uma contabilidade como cliente no EasyRen')->redirect($location)->toastShow();
        }
    }

    public function exportarListaContabilidade()
    {
        $conversao = new conversaoHelper();
        $filtroContabilidade = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $wherePadrao = "contabilidade.codigo > 0";

        if ($filtroContabilidade['nome'] != '')
        {
            if ($conversao->isInt($filtroContabilidade['nome']))
            {
                $filtroContabilidadeInt = $conversao->soNumero($filtroContabilidade['nome']);
                $wherePadrao .= " AND contabilidade.codigo = " . $filtroContabilidadeInt . "  AND contabilidade.status = " . $filtroContabilidade['ativo'] . " OR REPLACE(REPLACE(REPLACE(contabilidade.cnpjCpf,'/',''), '-', ''), '.', '') = " . $filtroContabilidadeInt . " AND contabilidade.status = " . $filtroContabilidade['ativo'];
            }
            elseif (is_string($filtroContabilidade['nome']))
            {
                $caracteres = explode(' ', trim($filtroContabilidade["nome"]));
                $whereFTemp = [];

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "contabilidade.nome LIKE '%" . addslashes($caractere) . "%'";
                }

                $wherePadrao .= empty($whereFTemp) ? "" : " AND (" . implode(' AND ', $whereFTemp) . " OR contabilidade.email LIKE '%" . trim($filtroContabilidade['nome']) . "%' OR contabilidade.cnpjCpf LIKE '%" . trim($filtroContabilidade['nome']) . "%')";
            }
        }

        if ($filtroContabilidade['ativo'] != '')
        {
            if ($filtroContabilidade['ativo'] == 1)
            {
                $wherePadrao .= " AND contabilidade.status = 1";
            }

            if ($filtroContabilidade['ativo'] == 0)
            {
                $wherePadrao .= " AND contabilidade.status = 0";
            }
        }

        if (!empty($filtroContabilidade["acessoEasyRen"]))
        {
            if ($filtroContabilidade["acessoEasyRen"] == "1")
            {
                $wherePadrao .= " AND contabilidade.acessoEasyRen = 1 ";
            }
            else if ($filtroContabilidade["acessoEasyRen"] == "2")
            {
                $wherePadrao .= " AND contabilidade.acessoEasyRen = 0 ";
            }
        }

        $gestorContabilidade = new contabilidadesGestorModel();
        $listaContabilidades = $gestorContabilidade->getcontabilidade($wherePadrao);
        $html = "
            <head>
            <meta charset='utf-8'>
            </head>
            <html><body>
            <table>
                <thead>
                    <tr>
                        <th>Codigo</th><th>Nome</th><th>CPF/CNPJ</th><th>E-mail</th><th>Telefone</th>
                    </tr>
                </thead>
                <tbody>
        ";

        foreach ($listaContabilidades as $contabilidade)
        {
            $html .= "
                    <tr>
                        <td>" . $contabilidade['codigo'] . "</td>
                        <td>" . $contabilidade['nome'] . "</td>
                        <td>" . $contabilidade['cnpjCpf'] . "</td>
                        <td>" . $contabilidade['email'] . "</td>
                        <td>" . (strlen($contabilidade['contato']) > 10 ? $contabilidade['contato'] : '') . "</td>
                    </tr>
                ";
        }
        $html .= "
                </tbody>
            </table>
            </body></html>
        ";
        $nomeArquivo = "Lista contadores - Gestor Rensoftware " . date("d-m-Y") . ".xls";

        $exportador = new exportaDadosHelper();
        return $exportador->paraEXCEL($html, $nomeArquivo);
    }

    public function gravarTokenPortalXML() {
        if (empty($_POST["codigo"])) return;
        
        $location = $_SERVER['HTTP_REFERER'];        
        $gestorsession = new GestorSession();
        $contabilidadesGestorModel = new contabilidadesGestorModel();
        $status = $contabilidadesGestorModel->cadastrarTokenPortalXml($_POST["codigo"]);

        if ($status) {
            echo $gestorsession->toastSucesso('Sucesso', 'Token contabilidade cadastrado com sucesso')->redirect($location)->toastShow();exit;
        }

        echo $gestorsession->toastErro('Atenção', 'Não foi possível cadastrar o token da contabilidade')->redirect($location)->toastShow();exit;
    }
}
