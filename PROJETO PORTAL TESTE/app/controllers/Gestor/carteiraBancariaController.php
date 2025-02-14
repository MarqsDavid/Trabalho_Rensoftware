<?php

class carteiraBancaria extends Controller
{
    public function index_Action()
    {
        $filtroCarteira = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $wherePadrao = "carteiraBancaria.codigo > 0";

        if ($filtroCarteira['nome'] != '')
        {
            $caracteres = explode(' ', trim($filtroCarteira["nome"]));
            $whereFTemp = '';

            foreach ($caracteres as $caractere)
            {
                $whereFTemp[] = "carteiraBancaria.carteira LIKE '%" . addslashes($caractere) . "%'";
            }
            $wherePadrao .= " and (" . implode(' and ', $whereFTemp) . ") or carteiraBancaria.carteira LIKE '%" . trim($filtroCarteira['nome']) . "%'";
        }

        $carteiraBancaria = new carteiraBancariaModel();
        $dados['carteiraBancarialistar'] = $carteiraBancaria->consultacarteiraBancaria(null, null, null, null, $wherePadrao, null, null, 25);
        $this->view('Gestor/carteiraBancaria/index', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['carteiraBancaria']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Carteira está vazio", 4000)->camposErros(['carteiraBancaria',])->toastShow();
            exit;
        }

        if (empty($_POST['carteiraCedente']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Cedente está vazio", 4000)->camposErros(['carteiraCedente',])->toastShow();
            exit;
        }

        if (empty($_POST['carteiraTipoDoc']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Tipo Documento Banco está vazio", 4000)->camposErros(['carteiraTipoDoc',])->toastShow();
            exit;
        }

        if (empty($_POST['carteiraConta']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Conta está vazio", 4000)->camposErros(['carteiraConta',])->toastShow();
            exit;
        }

        try
        {
            $carteiraBancaria = new carteiraBancariaModel();

            $carteiraBancaria->insert(
                null,
                [
                    'carteira' => $_POST['carteiraBancaria'],
                    'codigo_TipoDocumentoBanco' => $_POST['carteiraTipoDoc'],
                    'cedente' => $_POST['carteiraCedente'],
                    'codigo_contaBancaria' => $_POST['carteiraConta'],
                ]
            );
            $url = $this->getEstadoUrl('/carteiraBancaria/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastrado realizado com sucesso!", 2000)->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $carteiraBancaria->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $carteiraBancaria->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function ajaxEditar()
    {
        $carteiraBancaria = new carteiraBancariaModel();
        $codigo = $_POST['codigoParametro'];
        $wherePadrao = "carteiraBancaria.codigo = {$codigo}";
        $listaCarteiraBancaria = $carteiraBancaria->getCarteiraBancariaEditar(null, null, null, null, $wherePadrao, null, null, null)[0];
        echo json_encode($listaCarteiraBancaria);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $codigo = $_POST['idCarteiraBancaria'];

        if (empty($_POST['carteiraBancaria']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Carteira está vazio", 4000)->camposErros(['carteiraBancaria',])->toastShow();
            exit;
        }

        if (empty($_POST['carteiraCedente']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Cedente está vazio", 4000)->camposErros(['carteiraCedente',])->toastShow();
            exit;
        }

        if (empty($_POST['tipoDocumentoCarteiraBancaria']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Tipo Documento Banco está vazio", 4000)->camposErros(['tipoDocumentoCarteiraBancaria',])->toastShow();
            exit;
        }

        if (empty($_POST['contaCarteiraBancaria']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Conta está vazio", 4000)->camposErros(['contaCarteiraBancaria',])->toastShow();
            exit;
        }

        try
        {
            $carteiraBancaria = new carteiraBancariaModel();
            $carteiraBancaria->update(null, [
                'carteira' => $_POST['carteiraBancaria'],
                'codigo_TipoDocumentoBanco' => $_POST['tipoDocumentoCarteiraBancaria'],
                'cedente' => $_POST['carteiraCedente'],
                'codigo_contaBancaria' => $_POST['contaCarteiraBancaria'],
            ], "codigo = " . $codigo);

            $url = $this->getEstadoUrl('/carteiraBancaria/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastro editado com sucesso", 1000)->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $carteiraBancaria->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $carteiraBancaria->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigoCarteira = $this->getParam('codigo');

        $carteiraBancaria = new carteiraBancariaModel();
        try
        {
            $carteiraBancaria->delete("codigo = " . $codigoCarteira);

            $url = $this->getEstadoUrl('/carteiraBancaria/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro excluido com sucesso", 2000)->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $carteiraBancaria->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $carteiraBancaria->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    // popula os tipo de documento
    public function tipoDocumentoBanco()
    {
        $carteiraBancaria = new carteiraBancariaModel();
        $listaCarteiraBancaria = $carteiraBancaria->consultaTipoDocumentoBanco(null, ["codigo" => "", "descricao nome" => ""], null, null, null, null, null, null);
        echo json_encode($listaCarteiraBancaria);
    }

    // popula os banco
    public function banco()
    {
        $contaBancaria = new carteiraBancariaModel();
        $listaContaBancaria = $contaBancaria->consultaContaBancaria(null, ["codigo" => "", "CONCAT(titular,' - Ag: ',agencia,' - C: ',conta) as nome" => ""], null, null, null, null, null, null);
        echo json_encode($listaContaBancaria);
    }
}
