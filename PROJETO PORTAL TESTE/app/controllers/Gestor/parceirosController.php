<?php

class parceiros extends Controller
{
    public function index_Action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = ((isset($filtro['ativo'])) ? " parceiro.status = '{$filtro['ativo']}' " : ' parceiro.status = 1 ');

        if (isset($filtro['nome']) && (!empty($filtro['nome'])))
        {
            $conversao = new conversaoHelper();

            if ($conversao->isInt($filtro['nome']))
            {
                $where .= " and parceiro.codigo = '{$filtro['nome']}' ";
            }
            else
            {
                $where .= " and (parceiro.nome like '%{$filtro['nome']}%' OR parceiro.email like '%{$filtro['nome']}%' OR parceiro.cnpjCpf like '%{$filtro['nome']}%') ";
            }
        }

        $parceiro = new parceiroGestorModel();
        $listaParceiros = $parceiro->getParceiros($where);
        $dados['resultadoParceiro'] = $listaParceiros;

        $this->view('Gestor/parceiros/index', $dados);
    }

    public function novo()
    {
        $this->view('Gestor/parceiros/novo');
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();
        $ver = new verificaModel();

        $resVerEmail = $ver->DadosVerifica('funcionario', 'email=' . '"' . $_POST['email'] . '"');
        $resCpf = $ver->DadosVerifica('funcionario', 'cnpj_cpf=' . '"' . $_POST['cnpjCpf'] . '"');
        $usuarioEmail = $ver->DadosVerifica('usuario', 'email=' . '"' . $_POST['email'] . '"');
        $unidadeEmail = $ver->DadosVerifica('unidade', 'email=' . '"' . $_POST['email'] . '"');
        $resEmail = $ver->ValidaEmail("{$_POST['email']}");

        if (empty($_POST['nome']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 1000)->camposErros(['nome',])->toastShow();
            exit;
        }

        if ($resCpf == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este CPF/CNPJ já está vinculado a um funcionário", 3000)->camposErros(['cnpjCpf',])->toastShow();
            exit;
        }

        if (empty($_POST['cnpjCpf']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo CPF/CNPJ está vazio", 3000)->camposErros(['cnpjCpf',])->toastShow();
            exit;
        }

        if (isset($_POST['pessoaJuridica']))
        {
            if (strlen($conversor->soNumero($_POST['cnpjCpf'])) != 14)
            {
                echo $gestorsession->toastErro('Atenção', "CNPJ inválido", 4000)->camposErros(['cnpjCpf',])->toastShow();
                exit;
            }
        }
        else
        {
            if (strlen($conversor->soNumero($_POST['cnpjCpf'])) != 11)
            {
                echo $gestorsession->toastErro('Atenção', "CPF inválido", 4000)->camposErros(['cnpjCpf',])->toastShow();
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

        if (empty($_POST['senha']))
        {
            echo $gestorsession->toastErro('Atenção', "Defina uma senha para o usuário", 4000)->camposErros(['senhaUsuario',])->toastShow();
            exit;
        }

        if ($_POST['senha'] !== $_POST['senha2'])
        {
            echo $gestorsession->toastErro('Atenção', "As senhas não conferem", 4000)->camposErros(['senhaUsuario', 'senhaUsuario2'])->toastShow();
            exit;
        }

        $geraTokem = new conversaoHelper();
        $token = $geraTokem->GeraToken();

        $codigoParceiroMax = $this->codigoMax('parceiro') + 1;

        $dadosCadastroParceiro = [
            'codigo' => $codigoParceiroMax,
            'nome' => $_POST['nome'],
            'razao' => (isset($_POST['razao']) ? $_POST['razao'] : ''),
            'cnpjCpf' => $_POST['cnpjCpf'],
            'endereco' => $_POST['endereco'],
            'bairro' => $_POST['bairro'],
            'codCidade' => $_POST['codigo_cidade'],
            'email' => $_POST['email'],
            'cep' => $_POST['cep'],
            'contato' => $_POST['contato'],
            'fone' => $_POST['fone'],
            'celular' => $_POST['celular'],
            'percentualComicao' => 20,
            'tipo_pessoa' => (isset($_POST['pessoaJuridica']) ? 1 : 0),
            'imagem_pessoa' => "",
            'data_cad' => date('Y-m-d H:i:s'),
            'token' => $token,
            'status' => 1,
        ];

        try
        {
            $parceiro = new parceiroGestorModel();
            $inserido = $parceiro->inserir($dadosCadastroParceiro);

            $parceiroUnidade = new permissaoParceiroModel();
            $parceiroUnidade->insert(null, [
                "codigo_representacao" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                "codigo_parceiro" => $codigoParceiroMax,
                "status" => 1,
            ]);

            $pessoa = new pessoaModel();
            $pessoa->insert(null, [
                'data_cad' => date('Y-m-d H:i:s'),
                'codigo_entidade' => $codigoParceiroMax,
                'token_entidade' => $token,
                'tipo_entidade' => 4,
                'status' => 1,
            ]);

            $criarNovoUsuario = new authHelper();
            $criarNovoUsuario->criarUsuario(
                4,                                               // 1  - tipo_entidade
                23,                                              // 2  - tipo_usuario
                $codigoParceiroMax,                              // 3  - empresa
                $_POST['email'],                                 // 4  - email
                null,                                            // 5  - funcionario
                6,                                               // 6  - codigoCargo
                $_POST['nome'],                                  // 7  - nome
                $_POST['bairro'],                                // 8  - bairro
                $_POST['cep'],                                   // 9  - cep
                $_POST['endereco'],                              // 10 - endereco
                $_POST['cnpjCpf'],                               // 11 - cpfCnpj
                $_POST['fone'],                                  // 12 - telefone
                $_POST['celular'],                               // 13 - celular
                null,                                            // 14 - observacao
                $_SESSION['dataEntidade'][0]['codigoEntidade']   // 15 - unidade
            );

            $url = $this->getEstadoUrl('/parceiros/index_action');
            echo $gestorsession->toastSucesso('Sucesso', "Registro cadastrado com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $parceiro->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $parceiro->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function editar()
    {
        $filtro = intval($this->GetParam('codigo'));
        $parceiro = new parceiroGestorModel();
        $parceiroEditar = $parceiro->getParceiro(" parceiro.codigo = {$filtro} ")[0];
        $dados['parceiro'] = $parceiroEditar;
        $this->view('Gestor/parceiros/editar', $dados);
    }

    public function update()
    {
        $gestorsession = new GestorSession();

        $parametro = $this->GetParam('codigo');
        $where = " parceiro.codigo > 0 and parceiro.codigo = {$parametro}";

        //* Validações do formulário
        $ver = new verificaModel();
        $conversor = new conversaoHelper();

        // validações respctivo a Funcionario, Usuarios, Parceiro e Unidade
        $resVerEmail = $ver->DadosVerifica('funcionario', "email = '{$_POST['email']}' and email != '{$_POST['emailAtual']}'");
        $resCpf = $ver->DadosVerifica('funcionario', "cnpj_cpf = '{$_POST['cnpjCpf']}' and codigo != '{$_POST['parceiroFuncionarioCodigo']}'");
        $usuarioEmail = $ver->DadosVerifica('usuario', "email = '{$_POST['email']}' and email != '{$_POST['emailAtual']}'");
        $parceiroEmail = $ver->DadosVerifica('parceiro', "email = '{$_POST['email']}' and email != '{$_POST['emailAtual']}'");
        $unidadeEmail = $ver->DadosVerifica('unidade', "email = '{$_POST['email']}'  and email != '{$_POST['emailAtual']}'");

        $resEmail = $ver->ValidaEmail("{$_POST['email']}");

        $tmpEmail['email'] = (($_POST['email'] != $_POST['emailAtual']) ? $_POST['email'] : null);
        $tmpSenha['senha'] = (($_POST['senha'] != $_POST['senhaAtual']) ? (hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $_POST['senha'])) : null);

        if (empty($_POST['nome']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 1000)->camposErros(['nome',])->toastShow();
            exit;
        }

        if ($resCpf == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este CPF/CNPJ já está vinculado a um funcionário", 3000)->camposErros(['cnpjCpf',])->toastShow();
            exit;
        }

        if (empty($_POST['cnpjCpf']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo CPF/CNPJ está vazio", 3000)->camposErros(['cnpjCpf',])->toastShow();
            exit;
        }

        if (isset($_POST['pessoaJuridica']))
        {
            if (strlen($conversor->soNumero($_POST['cnpjCpf'])) != 14)
            {
                echo $gestorsession->toastErro('Atenção', "CNPJ inválido", 4000)->camposErros(['cnpjCpf',])->toastShow();
                exit;
            }
        }
        else
        {
            if (strlen($conversor->soNumero($_POST['cnpjCpf'])) != 11)
            {
                echo $gestorsession->toastErro('Atenção', "CPF inválido", 4000)->camposErros(['cnpjCpf',])->toastShow();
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

        if (!empty($_POST['senha']) && is_null($tmpSenha['senha']))
        {
            echo $gestorsession->toastErro('Atenção', "A senha informada correspode a senha atual e não foi alterada.", 1000)->camposErros(['senha',])->toastShow();
            exit;
        }

        $dadosAtualizacao = [
            "nome" => $_POST['nome'],
            "cnpjCpf" => $_POST['cnpjCpf'],
            "cep" => $_POST['cep'],
            "endereco" => $_POST['endereco'],
            "bairro" => $_POST['bairro'],
            "codCidade" => $_POST['codigo_cidade'],
            "percentualComicao" => 20,
            "contato" => $_POST['contato'],
            "fone" => $_POST['fone'],
            "celular" => $_POST['celular'],
            "status" => $_POST['status'],
            'razao' => (isset($_POST['razao']) ? $_POST['razao'] : $_POST['nome']),
            'tipo_pessoa' => (isset($_POST['pessoaJuridica']) ? 1 : 0),
        ];

        $dadosPermissaoParceiro = [
            "codigo_representacao" => $_SESSION['dataEntidade'][0]['codigoEntidade']
        ];

        $modelTranzactionOperacao = new Model();

        try
        {
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->update('parceiro', $dadosAtualizacao, " codigo = '{$parametro}' ");
            $modelTranzactionOperacao->update('parceiroRepresentante', $dadosPermissaoParceiro, " codigo_parceiro = '{$parametro}' ");

            if (!is_null($tmpEmail['email']))
            {
                $modelTranzactionOperacao->update('parceiro', $tmpEmail, " codigo = '{$parametro}' ");
                $modelTranzactionOperacao->update("usuario", $tmpEmail, " codigo = '{$_POST['usuarioCodigo']}' ");
            }

            if (!is_null($tmpSenha['senha']))
            {
                $modelTranzactionOperacao->update("usuario", $tmpSenha, " codigo = '{$_POST['usuarioCodigo']}' ");
            }

            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/parceiros/index_action');
            echo $gestorsession->toastSucesso('Sucesso', "Registro atualizado com sucesso!")->redirect($url)->toastShow();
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

        $codigo = intval($this->GetParam('codigo'));
        $whereGet = " parceiro.codigo = {$codigo} ";

        $parceiroGestor = new parceiroGestorModel();
        $parceiro = $parceiroGestor->getParceiro($whereGet)[0];

        $dadosParceiroDeletar = [
            'cnpjCpf' => null,
            'email' => $parceiro['email'] . "E",
            'status' => 2,
        ];

        $dadosFuncionarioDeletar = [
            'cnpj_cpf' => null,
            'rg' => null,
            'email' => $parceiro['email'] . "E",
            'demissao' => date('Y-m-d'),
            'status' => 2,
        ];

        $dadosUsuarioDeletar = [
            'email' => $parceiro['email'] . "E",
            'status' => 2,
        ];

        $funcionarioParceiro = intval($parceiro['funcionarioCodigo']);

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->update("parceiro", $dadosParceiroDeletar, " codigo = {$codigo} ");
            $modelTranzactionOperacao->update("funcionario", $dadosFuncionarioDeletar, " codigo = {$funcionarioParceiro} ");
            $modelTranzactionOperacao->update("usuario", $dadosUsuarioDeletar, " codigo_funcionario = {$funcionarioParceiro} ");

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
}
