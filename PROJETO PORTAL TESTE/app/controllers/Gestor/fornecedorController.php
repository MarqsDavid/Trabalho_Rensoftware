<?php

class fornecedor extends Controller
{
    public function index_Action()
    {
        $filtroFornecedor = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $conversao = new conversaoHelper();

        if (count($filtroFornecedor['ativo']) < 1)
        {
            $wherePadrao = "fornecedor.codigo > 0 and fornecedor.status = 1";
        }
        else
        {
            $wherePadrao = "fornecedor.codigo > 0";
        }

        if ($filtroFornecedor['nome'] != '')
        {
            if ($conversao->isInt($filtroFornecedor['nome']))
            {
                $filtroFornecedorInt = $conversao->soNumero($filtroFornecedor['nome']);
                $wherePadrao .= " and fornecedor.codigo = " . $filtroFornecedorInt . "  and fornecedor.status = " . $filtroFornecedor['ativo'] . " or LIMPA_CPF_CNPJ(fornecedor.cnpjCpf) = " . $filtroFornecedorInt . " and fornecedor.status = " . $filtroFornecedor['ativo'];
            }
            elseif (is_string($filtroFornecedor['nome']))
            {
                $caracteres = explode(' ', trim($filtroFornecedor["nome"]));
                $whereFTemp = '';

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "fornecedor.nome LIKE '%" . addslashes($caractere) . "%'";
                }
                $wherePadrao .= " and (" . implode(' and ', $whereFTemp) . " or fornecedor.email LIKE '%" . trim($filtroFornecedor['nome']) . "%' or fornecedor.cnpjCpf like '%" . trim($filtroFornecedor['nome']) . "%')";
            }
        }

        if ($filtroFornecedor['ativo'] != '')
        {
            $wherePadrao .= " and fornecedor.status = " . $filtroFornecedor['ativo'];
        }

        $fornecedor = new fornecedorModel();
        $dados['listaFornecedor'] = $fornecedor->getFornecedor(null, null, null, null, $wherePadrao, null, null, 25);

        $this->view('Gestor/fornecedor/index', $dados);
    }

    public function novo()
    {
        $this->view('Gestor/fornecedor/novo');
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();
        $ver = new verificaModel();

        $emailValido = $ver->ValidaEmail("{$_POST['email']}");

        if (empty($_POST['nome']))
        {
            echo $gestorsession->toastErro('Atenção', "Campo nome vazio", 4000)->camposErros(['nome',])->toastShow();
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

        if (!empty($_POST['email']))
        {
            if ($emailValido == false)
            {
                echo $gestorsession->toastErro('Atenção', "Email inválido", 4000)->camposErros(['email',])->toastShow();
                exit;
            }
        }

        // nessa parte realizamos a inserção dos dados na tabela de contabilidade
        $tokenFornecedor = $conversor->GeraToken();
        $juridica = (isset($_POST['pessoaJuridica']) ? "sim" : "nao");
        $dadosCadastrarFornecedor = [
            'nome' => $_POST['nome'],
            'razao' => $_POST['razao'],
            'cnpjCpf' => $_POST['cnpjCpf'],
            'pessoaJuridica' => isset($_POST['pessoaJuridica']) ? 'sim' : 'nao',
            'inscricaoMunicipal' => $_POST['inscricaoMunicipal'],
            'rg' => $_POST['rg'],
            'endereco' => $_POST['endereco'],
            'numeroEndereco' => $_POST['numeroEndereco'],
            'bairro' => $_POST['bairro'],
            'codigo_cidade' => $_POST['codigo_cidade'],
            'cep' => $_POST['cep'],
            'contato' => $_POST['contato'],
            'fone' => $_POST['fone'],
            'celular' => $_POST['celular'],
            'email' => $_POST['email'],
            'fone2' => $_POST['fone2'],
            'fone3' => $_POST['fone3'],
            'fax' => $_POST['fax'],
            'skype' => $_POST['skype'],
            'data_cad' => date('Y-m-d H:i:s'),
            'token' => $tokenFornecedor,
            'observacao' => $_POST['observacao'],
            'status' => 1,
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->insert("fornecedor", $dadosCadastrarFornecedor);
            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/fornecedor/index_action');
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

    public function editar()
    {
        $wherePadrao = "fornecedor.codigo = " . $this->GetParam('codigo');
        $fornecedor = new fornecedorModel();
        $dados['getFornecedor'] = $fornecedor->getFornecedorId(null, null, null, null, $wherePadrao, null, null, null)[0];
        $this->view('Gestor/fornecedor/editar', $dados);
    }

    public function update()
    {
        $wherePadrao = "codigo = " . $this->GetParam('codigo');

        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();
        $ver = new verificaModel();

        $emailValido = $ver->ValidaEmail("{$_POST['email']}");

        if (empty($_POST['nome']))
        {
            echo $gestorsession->toastErro('Atenção', "Campo nome vazio", 4000)->camposErros(['nome',])->toastShow();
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

        if (!empty($_POST['email']))
        {
            if ($emailValido == false)
            {
                echo $gestorsession->toastErro('Atenção', "Email inválido", 4000)->camposErros(['email',])->toastShow();
                exit;
            }
        }

        $dadosEditarFornecedor = [
            'nome' => $_POST['nome'],
            'razao' => $_POST['razao'],
            'cnpjCpf' => $_POST['cnpjCpf'],
            'pessoaJuridica' => isset($_POST['pessoaJuridica']) ? 'sim' : 'nao',
            'inscricaoMunicipal' => $_POST['inscricaoMunicipal'],
            'rg' => $_POST['rg'],
            'endereco' => $_POST['endereco'],
            'numeroEndereco' => $_POST['numeroEndereco'],
            'bairro' => $_POST['bairro'],
            'codigo_cidade' => $_POST['codigo_cidade'],
            'cep' => $_POST['cep'],
            'contato' => $_POST['contato'],
            'fone' => $_POST['fone'],
            'celular' => $_POST['celular'],
            'email' => $_POST['email'],
            'fone2' => $_POST['fone2'],
            'fone3' => $_POST['fone3'],
            'fax' => $_POST['fax'],
            'skype' => $_POST['skype'],
            'data_alt' => date('Y-m-d H:i:s'),
            'observacao' => $_POST['observacao'],
            'status' => $_POST['status'],
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->update("fornecedor", $dadosEditarFornecedor, $wherePadrao);
            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/fornecedor/index_action');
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
        $codigo = $this->getParam('codigo');

        $fornecedor = new fornecedorModel();
        try
        {
            $fornecedor->update(null, [
                "status" => 2,
            ], "codigo = " . $codigo);

            $url = $this->getEstadoUrl('/fornecedor/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro excluido com sucesso")->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $formaPagamento->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $formaPagamento->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function relatorios()
    {
        $this->view('Gestor/fornecedor/relatorios');
    }

    public function relatorioLocalidade()
    {
        $filtroFornecedor = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "fornecedor.codigo > 0";

        if ($filtroFornecedor['estado'] != '')
        {
            $where .= " and uf.sigla = '" . $filtroFornecedor['estado'] . "'";
        }

        if ($filtroFornecedor['cidade'] != '')
        {
            $where .= " and c.codigo = " . $filtroFornecedor['cidade'];
        }

        $fornecedores = new fornecedorModel();
        $dados['listarFornecedores'] = $fornecedores->getRelatoriosFornecedores(null, null, null, null, $where);
        $this->view('Gestor/fornecedor/relatorioLocalidade', $dados);
    }

    public function getEstados()
    {
        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, ["sigla codigo" => "", "nome" => ""], null, null, null, null, null, null);
        echo json_encode($listaEstado);
    }

    public function getCidades()
    {
        $fornecedores = new fornecedorModel();
        $uf = $this->GetParam('sigla');
        $cidadeModel = new cidadeModel();
        $listacidade = $fornecedores->getCidades(null, ["c.codigo codigo" => "", "c.nome nome" => ""], null, null, "uf.sigla = '" . $uf . "'", null, null, null);
        echo json_encode($listacidade);
    }
}
