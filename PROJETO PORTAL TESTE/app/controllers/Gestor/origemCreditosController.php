<?php

class origemCreditos extends Controller
{

    public function index_Action()
    {

        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "codigo > 0";
        if (trim($filtro['nome']) != '')
        {
            $filtroNome = trim($filtro['nome']);
            $where .= " and descricao like '%{$filtroNome}%'";
        }

        $model = new Model();

        $dados['resultado'] = $model->read(null, ['codigo' => '', 'descricao' => ''], 'origemDeCredito', null, $where);

        $this->view('Gestor/origemCreditos/index', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();

        $model = new Model();

        try
        {

            $conversao = new conversaoHelper();
            $descricao = trim($_POST['descricao']);

            if (empty($descricao))
            {
                echo $gestorsession->toastErro('Atenção', "A descrição não pode ficar vazia", 8000)->camposErros(['descricao',])->toastShow();
                exit;
            }


            $model->insert('origemDeCredito', ["descricao" => $descricao]);

            $referer = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', "Registro cadastrado com sucesso")->redirect($referer)->toastShow();

        }
        catch (\Exception $e)
        {

            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('error', $model->retornoCodigoErroBanco, 8000)->redirect($referer)->toastShow();
        }
    }

    public function ajaxEditar()
    {
        try
        {

            $codigo = $_POST['codigoParametro'];
            $model = new Model();

            $wherePadrao = "codigo = {$codigo}";
            $origemResultado = $model->read(null, ['codigo' => '', 'descricao' => ''], 'origemDeCredito', null, $wherePadrao)[0];
            echo json_encode($origemResultado);

        }
        catch (\Exception $e)
        {

            return json_encode([]);
        }
    }

    public function update()
    {
        $gestorsession = new GestorSession();

        $model = new Model();

        $referer = $_SERVER['HTTP_REFERER'];

        try
        {

            $conversao = new conversaoHelper();
            $descricao = $_POST['descricaoOrigem'];

            if (empty($_POST['codigoOrigem']))
            {
                echo $gestorsession->toastErro('Atenção', "Registro inválido", 8000)->camposErros(['descricao',])->toastShow();
                exit;
            }

            if (empty($descricao))
            {
                echo $gestorsession->toastErro('Atenção', "A descrição não pode ficar vazia", 8000)->camposErros(['descricao',])->toastShow();
                exit;
            }


            $model->update('origemDeCredito', ["descricao" => $descricao], "codigo = " . $_POST['codigoOrigem']);


            echo $gestorsession->toastSucesso('Sucesso', "Registro editado com sucesso")->redirect($referer)->toastShow();

        }
        catch (\Exception $e)
        {

            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('error', $model->retornoCodigoErroBanco, 8000)->redirect($referer)->toastShow();
        }
    }

    public function excluir()
    {
        $gestorsession = new GestorSession();

        try
        {

            $codigo = $this->GetParam('codigo');

            $model = new Model();
            $model->_tabela = 'origemDeCredito';
            $model->delete("codigo = {$codigo}");

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', "Registro excluido com sucesso")->redirect($url)->toastShow();

        }
        catch (Exception $e)
        {
            echo $gestorsession->toastErro('error', "Não foi possível excluir este registro")->toastShow();
        }
    }

}