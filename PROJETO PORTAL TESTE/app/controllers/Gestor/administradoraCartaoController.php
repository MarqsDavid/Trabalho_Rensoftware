<?php

// ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class administradoraCartao extends Controller
{

    public function index_Action()
    {
        $filtroAdm = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "administradoraCartao.codigo > 0";

        if ($filtroAdm['nome'] != '')
        {
            $where .= " and administradoraCartao.nome LIKE '%" . $filtroAdm['nome'] . "%'";
        }

        $administradoraCartao = new administradoraCartaoModel();
        $dados['resultado'] = $administradoraCartao->getAdministradora(null, null, null, null, $where, null, null, 25);
        $this->view('Gestor/administradoraCartao/index', $dados);
    }

    public function novo()
    {
        $this->view('Gestor/administradoraCartao/novo');
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();

        if (empty($_POST['nome']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nome',])->toastShow();
            exit;
        }

        if (empty($_POST['contato']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Contato está vazio", 4000)->camposErros(['contato',])->toastShow();
            exit;
        }

        if (!empty($_POST['cnpj']))
        {
            if (strlen($conversor->soNumero($_POST['cnpj'])) != 14)
            {
                echo $gestorsession->toastErro('Atenção', "CNPJ inválido", 4000)->camposErros(['cnpj',])->toastShow();
                exit;
            }
        }

        if (empty($_POST['codigo_cidade']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Cidade está vazio", 4000)->camposErros(['codigo_cidade',])->toastShow();
            exit;
        }

        if (empty($_POST['logradouro']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Logradouro está vazio", 4000)->camposErros(['logradouro',])->toastShow();
            exit;
        }

        if (empty($_POST['taxa']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Taxa está vazio", 4000)->camposErros(['taxa',])->toastShow();
            exit;
        }

        if (empty($_POST['diasPrazo']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Dias prazo  está vazio", 4000)->camposErros(['diasPrazo',])->toastShow();
            exit;
        }

        $arrayDados = [
            "nome" => $_POST['nome'],
            "contato" => $_POST['contato'],
            "razao" => $_POST['razaoSacial'],
            "inscricaoMunicipal" => $_POST['inscricaoMunicipal'],
            "CNPJ" => $_POST['cnpj'],
            "telefone" => $_POST['telefone'],
            "FAX" => $_POST['fax'],
            "logradouro" => $_POST['logradouro'],
            "numero" => $_POST['numero'],
            "CEP" => $_POST['cep'],
            "codigo_cidade" => $_POST['codigo_cidade'],
            "email" => $_POST['email'],
            "taxa" => $_POST['taxa'],
            "diasPrazo" => $_POST['diasPrazo'],
            "observacao" => $_POST['observacao'],
        ];

        try
        {

            $administradoraCartao = new administradoraCartaoModel();
            $administradoraCartao->insert(null, $arrayDados);

            $url = $this->getEstadoUrl('/administradoraCartao/index_action');
            echo $gestorsession->toastSucesso('Sucesso', 'Registro cadastrado com sucesso!', 2000)->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $administradoraCartao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Atenção', $administradoraCartao->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }

    public function selecionaEstado()
    {
        $estado = new estadoModel();
        $resultado = $estado->consultaEstado(null, ['codigo' => '', 'nome' => '']);
        echo json_encode($resultado);
    }

    public function selecionaCidade()
    {
        $codigoUf = "codigo_uf = " . $this->GetParam('codigo');
        $cidade = new cidadeModel();
        $resultado = $cidade->consultaCidade(null, null, null, null, $codigoUf);
        echo json_encode($resultado);
    }

    public function editar()
    {
        $codigo = "administradoraCartao.codigo = " . $this->GetParam('codigo');

        $administradoraCartao = new administradoraCartaoModel();
        $dados['editarEdm'] = $administradoraCartao->getEditar(null, null, null, null, $codigo)[0];
        $this->view('Gestor/administradoraCartao/editar', $dados);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();

        if (empty($_POST['nome']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nome',])->toastShow();
            exit;
        }

        if (empty($_POST['contato']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Contato está vazio", 4000)->camposErros(['contato',])->toastShow();
            exit;
        }

        if (!empty($_POST['cnpj']))
        {
            if (strlen($conversor->soNumero($_POST['cnpj'])) != 14)
            {
                echo $gestorsession->toastErro('Atenção', "CNPJ inválido", 4000)->camposErros(['cnpj',])->toastShow();
                exit;
            }
        }

        if (empty($_POST['codigo_cidade']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Cidade está vazio", 4000)->camposErros(['codigo_cidade',])->toastShow();
            exit;
        }

        if (empty($_POST['logradouro']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Logradouro está vazio", 4000)->camposErros(['logradouro',])->toastShow();
            exit;
        }

        if (empty($_POST['taxa']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Taxa está vazio", 4000)->camposErros(['taxa',])->toastShow();
            exit;
        }

        if (empty($_POST['diasPrazo']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Dias prazo  está vazio", 4000)->camposErros(['diasPrazo',])->toastShow();
            exit;
        }

        $arrayDados = [
            "nome" => $_POST['nome'],
            "contato" => $_POST['contato'],
            "razao" => $_POST['razaoSacial'],
            "inscricaoMunicipal" => $_POST['inscricaoMunicipal'],
            "CNPJ" => $_POST['cnpj'],
            "telefone" => $_POST['telefone'],
            "FAX" => $_POST['fax'],
            "logradouro" => $_POST['logradouro'],
            "numero" => $_POST['numero'],
            "CEP" => $_POST['cep'],
            "codigo_cidade" => $_POST['codigo_cidade'],
            "email" => $_POST['email'],
            "taxa" => $_POST['taxa'],
            "diasPrazo" => $_POST['diasPrazo'],
            "observacao" => $_POST['observacao'],
        ];

        try
        {
            $codigo = "codigo = " . $this->GetParam('codigo');
            $administradoraCartao = new administradoraCartaoModel();
            $administradoraCartao->update(null, $arrayDados, $codigo);

            $url = $this->getEstadoUrl('/administradoraCartao/index_action');
            echo $gestorsession->toastSucesso('Sucesso', 'Registro atualizado com sucesso!', 1000)->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $administradoraCartao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Atenção', $administradoraCartao->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigo = $this->getParam('codigo');

        try
        {

            $administradoraCartao = new administradoraCartaoModel();
            $administradoraCartao->delete("codigo = " . $codigo);

            $url = $this->getEstadoUrl('/administradoraCartao/index_action');
            echo $gestorsession->toastSucesso('Sucesso', 'Registro excluido com sucesso', 2000)->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $administradoraCartao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Atenção', $administradoraCartao->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }
}