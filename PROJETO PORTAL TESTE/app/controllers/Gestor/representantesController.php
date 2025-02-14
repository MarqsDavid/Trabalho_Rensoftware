<?php

class representantes extends Controller
{
    public function index_Action()
    {
        $representante = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $conversao = new conversaoHelper();
        $funcionarioGestor = new funcionarioGestorModel();

        $whereRepresentante = "funcionario.codigo > 1 and funcionario.principal = 'sim' and funcionario.tipo_entidade = 1";

        if (isset($representante['nome']))
        {
            $representanteNome = trim($representante['nome']);

            if ($conversao->isInt($representanteNome))
            {
                $filtroRepresentanteInt = $conversao->soNumero($representanteNome);
                $whereRepresentante .= " and (u.codigo = {$filtroRepresentanteInt} or LIMPA_CPF_CNPJ(u.cnpjCpf) = {$filtroRepresentanteInt}) ";
            }
            else
            {
                $whereRepresentante .= " and (u.nome LIKE '%{$representanteNome}%' or u.cnpjCpf like '%{$representanteNome}%') ";
            }
        }

        if (isset($representante['ativo']))
        {
            $whereRepresentante .= ($representante['ativo'] == 1) ? " and u.status = 1 " : " and u.status = 0 ";
        }

        if (isset($representante['data_demissao']))
        {
            $whereRepresentante .= " AND funcionario.demissao IS NOT NULL AND funcionario.demissao != '0000-00-00' ";
        }

        $dados['representantes'] = $funcionarioGestor->listaFuncionario(null, null, null, null, $whereRepresentante, "group by u.codigo", null, 25);
        $this->view('Gestor/representantes/index', $dados);
    }

    public function novo()
    {
        $this->view('Gestor/representantes/novo');
    }

    public function cadastrar()
    {
        //Sessão para retorno de mensgens
        $gestorsession = new GestorSession();

        //* Validações do formulário
        $ver = new verificaModel();
        $conversor = new conversaoHelper();
        // validações respctivo a funcionario e usuarios
        $resVerEmail = $ver->DadosVerifica('funcionario', 'email=' . '"' . $_POST['email'] . '"');
        $resCpf = $ver->DadosVerifica('funcionario', 'cnpj_cpf=' . '"' . $_POST['cnpj_cpf'] . '"');
        $usuarioEmail = $ver->DadosVerifica('usuario', 'email=' . '"' . $_POST['email'] . '"');

        // Validação respectiva as unidades
        $unidadeEmail = $ver->DadosVerifica('unidade', 'email=' . '"' . $_POST['email'] . '"');
        // $unidadeCpf   = $ver->DadosVerifica('unidade', 'cnpjCpf='.'"'.$_POST['cnpj_cpf'].'"');
        $resEmail = $ver->ValidaEmail("{$_POST['email']}");

        if (empty($_POST['nome']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 1000)->camposErros(['nome',])->toastShow();
            exit;
        }

        if ($resCpf == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este CPF/CNPJ já está vinculado a um funcionário", 3000)->camposErros(['cnpj_cpf',])->toastShow();
            exit;
        }

        if (empty($_POST['cnpj_cpf']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo CPF/CNPJ está vazio", 3000)->camposErros(['cnpj_cpf',])->toastShow();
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

        if ($unidadeEmail == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este Email já está vinculado a um Representante", 4000)->camposErros(['email',])->toastShow();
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

        // Dados para inserir na tabela de representantes
        $tokenRepresentante = $conversor->GeraToken();
        $codigoUnidadeMax = $this->codigoMax('unidade') + 1;
        $porcentoComicao = str_replace(",", ".", str_replace("%", "", $_POST['percentual_comissao']));
        $arrayDadosRepresentates = [
            'codigo' => $codigoUnidadeMax,
            'data_cad' => date('Y-m-d H:i:s'),
            'data_alt' => '',
            'nome' => $_POST['nome'],
            'razao' => $_POST['razao'],
            'tipo_pessoa' => '',
            'imagem_pessoa' => '',
            'bairro' => $_POST['bairro'],
            'celular' => $_POST['celular'],
            'cep' => $_POST['cep'],
            'cnpjCpf' => $_POST['cnpj_cpf'],
            'codCidade' => $_POST['codigo_cidade'],
            'contato' => '',
            'email' => $_POST['email'],
            'endereco' => $_POST['endereco'],
            'fone' => '',
            'infoAdicionais' => $_POST['observacao'],
            'status' => 1,
            'token' => $tokenRepresentante,
            'inscricaoEstadual' => $_POST['inscricaoEstadual'],
            'inscricaoMunicipal' => $_POST['inscricaoMunicipal'],
            'cnae' => $_POST['cnae'],
            'regimeTributario' => $_POST['regimeTributario'],
            'responsavelNome' => $_POST['responsavelNome'],
            'data_sincronizacao' => date('Y-m-d H:i:s'),
            'tipo_pessoa' => isset($_POST['pessoaJuridica']) ? 1 : 0,
            "percentual_comissao" => $porcentoComicao,
        ];

        //Dados estáticos
        /**/
        $tipo_entidade = 1;
        /**/
        $unidade = $codigoUnidadeMax;
        /**/
        $cliente = 0;
        /**/
        $contabilidade = 0;
        /**/
        $parceiro = 0;
        // FIM - Dados estáticos

        $codigoFuncionarioMax = $this->codigoMax('funcionario') + 1;
        $salario = $conversor->Moeda($_POST['salario']);
        $salarioFinal = $conversor->Moeda($_POST['ultimo_salar']);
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
            'tipo_entidade' => 1,
            'vendedor' => 1,
            'codigo_unidade' => $codigoUnidadeMax,
            'codigo_cliente' => $cliente,
            'codigo_contabilidade' => $contabilidade,
            'codigo_parceiro' => $parceiro,
            'token' => $tokenFuncionario,
            'rg' => $_POST['rg'],
            'status' => 1,
            'tipo_pessoa' => isset($_POST['pessoaJuridica']) ? 1 : 0,
            'pessoaJuridica' => isset($_POST['pessoaJuridica']) ? 'sim' : 'nao',
            'principal' => 'sim',
            "percentual_comissao" => $porcentoComicao,
        ];

        // Dados apara inserir na tabela de usuários do sistema
        $codigoUsuarioMax = $this->codigoMax('usuario') + 1;
        $tokenUsuario = $conversor->GeraToken();
        $arrayDadosUsuario = [
            "codigo" => $codigoUsuarioMax,
            "data_cad" => date("Y-m-d H:i:s"),
            "email" => $_POST['email'],
            "senha" => (hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $_POST['senhaUsuario'] . '')),
            "senha_temp" => "",
            "senha_temps" => "",
            "token" => $tokenUsuario,
            "tipo_usuario" => 66,
            "tipo_entidade" => $tipo_entidade,
            "codigo_funcionario" => $codigoFuncionarioMax,
            "status" => 1,
        ];

        // Inserção na tabela de pessoas
        $arrayDadosPessoa = [
            'data_cad' => date("Y-m-d H:i:s"),
            'codigo_entidade' => $codigoUnidadeMax,
            'token_entidade' => $tokenRepresentante,
            'tipo_entidade' => 1,
            'status' => 1,
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->insert("unidade", $arrayDadosRepresentates);
            $modelTranzactionOperacao->insert("funcionario", $arrayDadosFuncionario);
            $modelTranzactionOperacao->insert("usuario", $arrayDadosUsuario);
            $this->adicionarPermissaoDeGrupo($modelTranzactionOperacao, $codigoUsuarioMax, 66);
            $modelTranzactionOperacao->insert("pessoa", $arrayDadosPessoa);

            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/representantes/index_action');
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
        $codigo = $this->GetParam("codigo");
        $where = "funcionario.codigo = " . intval($codigo);
        $funcionarioGestor = new funcionarioGestorModel();
        $dados['funcionario'] = $funcionarioGestor->consultaFuncionario(null, null, null, null, $where, null, null, 1);
        $this->view('Gestor/representantes/editar', $dados);
    }

    public function update()
    {
        $conversor = new conversaoHelper();
        $gestorsession = new GestorSession();
        $codigoDeOperacaoFuncionario = $this->getParam('codigo');
        $codigoDeOperacaorevenda = $this->getParam('revenda');
        //* Validações do formulário
        $ver = new verificaModel();

        // validações respctivo a funcionario e usuarios
        $resVerEmail = $ver->DadosVerifica('funcionario', 'status != 2 and email=' . '"' . $_POST['email'] . '" and codigo != ' . $codigoDeOperacaoFuncionario . " and principal = 'sim'");
        $resCpf = $ver->DadosVerifica('funcionario', 'status != 2 and cnpj_cpf=' . '"' . $_POST['cnpj_cpf'] . '" and codigo != ' . $codigoDeOperacaoFuncionario . " and principal = 'sim'");
        $usuarioEmail = $ver->DadosVerifica('usuario', 'status != 2 and email=' . '"' . $_POST['email'] . '" and codigo_funcionario != ' . $codigoDeOperacaoFuncionario);
        $resEmail = $ver->ValidaEmail("{$_POST['email']}");

        // Validação respectiva as unidades
        // $unidadeEmail = $ver->DadosVerifica('unidade', 'email='.'"'.$_POST['email'].'"');
        // $unidadeCpf   = $ver->DadosVerifica('unidade', 'cnpjCpf='.'"'.$_POST['cnpj_cpf'].'"');

        if (empty($_POST['nome']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 1000)->camposErros(['nome',])->toastShow();
            exit;
        }

        if ($resCpf == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este CPF/CNPJ já está vinculado a um funcionário", 3000)->camposErros(['cnpj_cpf',])->toastShow();
            exit;
        }

        if (empty($_POST['cnpj_cpf']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo CPF/CNPJ está vazio", 3000)->camposErros(['cnpj_cpf',])->toastShow();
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
            echo $gestorsession->toastErro('Atenção', "Este Email já está vinculado a um funcionário", 3000)->camposErros(['email',])->toastShow();
            exit;
        }

        if ($usuarioEmail == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este Email já está vinculado a um Usuário", 3000)->camposErros(['email',])->toastShow();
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

        // Esta verificação de demissão reflete diretamente nas tabelas, caso essa data seja preenchida,
        // os status podem ser alterados para ativo ou inativos
        $statusFuncionalidades = 1;
        if ($_POST['demissao'] != '')
        {
            $statusFuncionalidades = 0;
        }


        // Alteração que envolve a revenda do funcionario principal
        $inscricaoEstadual = isset($_POST['inscricaoEstadual']) ? $_POST['inscricaoEstadual'] : "";
        $porcentoComicao = str_replace(",", ".", str_replace("%", "", $_POST['percentual_comissao']));
        $arrayDadosRepresentatesEditar = [
            'data_alt' => date('Y-m-d H:i:s'),
            'nome' => $_POST['nome'],
            'razao' => $_POST['razao'],
            'bairro' => $_POST['bairro'],
            'celular' => $_POST['celular'],
            'cep' => $_POST['cep'],
            'cnpjCpf' => $_POST['cnpj_cpf'],
            'codCidade' => $_POST['codigo_cidade'],
            'email' => $_POST['email'],
            'endereco' => $_POST['endereco'],
            'contato' => $_POST['fone'],
            'infoAdicionais' => $_POST['observacao'],
            'status' => $statusFuncionalidades,
            'inscricaoEstadual' => $inscricaoEstadual,
            'inscricaoMunicipal' => $_POST['inscricaoMunicipal'],
            'cnae' => $_POST['cnae'],
            'regimeTributario' => $_POST['regimeTributario'],
            'responsavelNome' => $_POST['responsavelNome'],
            'tipo_pessoa' => isset($_POST['pessoaJuridica']) ? 1 : 0,
            "percentual_comissao" => $porcentoComicao,
        ];

        // alteração ligada a tabela de funcioanário, este funcionário é o principal da revenda
        $conversor = new conversaoHelper();
        $rgFuncionario = isset($_POST['rg']) ? $_POST['rg'] : "";
        $salario = $conversor->Moeda($_POST['salario']);
        $salarioFinal = $conversor->Moeda($_POST['ultimo_salar']);
        $arrDadosFuncionarioEditar = [
            'data_alt' => date('Y-m-d H:i:s'),
            'nome' => $_POST['nome'],
            'nascimento' => conversaoHelper::convDataAmericano($_POST['nascimento']),
            'promoces' => $_POST['promoces'],
            'alt_salario' => $_POST['alt_salario'],
            'ultimo_cargo' => $_POST['ultimo_cargo'],
            'ultimo_salar' => $salarioFinal,
            'bairro' => $_POST['bairro'],
            'admissao' => conversaoHelper::convDataAmericano($_POST['admissao']),
            'salario' => $salario,
            'demissao' => conversaoHelper::convDataAmericano($_POST['demissao']),
            'cep' => $_POST['cep'],
            'cnpj_cpf' => $_POST['cnpj_cpf'],
            'codigo_cidade' => $_POST['codigo_cidade'],
            'email' => $_POST['email'],
            'endereco' => $_POST['endereco'],
            'fone' => $_POST['fone'],
            'celular' => $_POST['celular'],
            'observacao' => $_POST['observacao'],
            'rg' => $rgFuncionario,
            'status' => $statusFuncionalidades,
            'pessoaJuridica' => isset($_POST['pessoaJuridica']) ? 'sim' : 'nao',
            'tipo_pessoa' => isset($_POST['pessoaJuridica']) ? 1 : 0,
            "percentual_comissao" => $porcentoComicao,
        ];

        // operação que envolve a atualização do usuário do funcionário
        $arrDadosUsuarioEditar = [
            "data_alt" => date("Y-m-d H:i:s"),
            "email" => $_POST['email'],
            "status" => $statusFuncionalidades,
        ];

        $arrDadosPessoaEditar = [
            'data_alt' => date("Y-m-d H:i:s"),
            'status' => $statusFuncionalidades,
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->update("unidade", $arrayDadosRepresentatesEditar, "codigo = " . $codigoDeOperacaorevenda);
            $modelTranzactionOperacao->update("funcionario", $arrDadosFuncionarioEditar, "codigo = " . $codigoDeOperacaoFuncionario);
            $modelTranzactionOperacao->update("usuario", $arrDadosUsuarioEditar, "codigo_funcionario = " . $codigoDeOperacaoFuncionario);
            $modelTranzactionOperacao->update("pessoa", $arrDadosPessoaEditar, "codigo_entidade = " . $codigoDeOperacaorevenda);

            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/representantes/index_action');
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

    public function deletar()
    {
        $gestorsession = new GestorSession();

        // Este é o código da revenda, pois isso inplica na seguinte sutuação, caso a revenda seja excluida,
        // todos os funcionário e usuários serão excluidos junto com a mesma
        $codigo = $this->GetParam('codigo');

        $representantes = new representantesModel();
        $representantes->update(
            null,
            [
                "status" => "2",
            ],
            "codigo = " . $codigo
        );

        $funcionarioGestor = new funcionarioGestorModel();
        $whereGet = "codigo_unidade = " . $codigo;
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
        echo $gestorsession->toastSucesso('Sucesso', 'Registro excluido com sucesso!')->redirect($location)->toastShow();
    }

    public function relatorio()
    {
        $referencia = new refRepresentantesModel();
        $dados['referencia'] = $referencia->getCodigoReferenciaGestor(date('Y-m-01', strtotime('-1 months')), null);

        $this->view('Gestor/representantes/relatorios/relatorios', $dados);
    }
}
