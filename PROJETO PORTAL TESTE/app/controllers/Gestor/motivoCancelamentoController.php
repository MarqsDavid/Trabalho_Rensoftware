<?php

class motivoCancelamento extends Controller
{

    public function index_Action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = 'motivoCancelamento.codigo > 0';
        if ($filtro['nome'] != '')
        {
            $where .= " and motivoCancelamento.descricao like '%" . trim($filtro['nome']) . "%'";
        }

        $motivoCancelamento = new motivoCancelamentoModel();
        $dados['resultado'] = $motivoCancelamento->getMotivoPaginate($where, 25);
        $this->view('Gestor/motivoCancelamento/index', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['motivo']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Motivo está vazio", 10000)->camposErros(['motivo',])->toastShow();
            exit;
        }

        try
        {

            $motivoCancelamento = new motivoCancelamentoModel();
            $motivoCancelamento->insert(null, [
                "descricao" => trim($_POST['motivo'])
            ]);

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Atenção', "Registro cadastrado com sucesso")->redirect($url)->toastShow();
            exit;

        }
        catch (\Exception $e)
        {
            $motivoCancelamento->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $motivoCancelamento->retornoCodigoErroBanco, 10000)->camposErros(['motivo',])->toastShow();
            exit;
        }
    }

    public function editar()
    {
        $codigo = $_POST['codigoParametro'];
        $motivoCancelamento = new motivoCancelamentoModel();
        $wherePadrao = "motivoCancelamento.codigo = {$codigo}";
        $resultado = $motivoCancelamento->getMotivo(null, ["codigo" => "", "descricao" => "",], null, null, $wherePadrao)[0];
        echo json_encode($resultado);
    }

    public function update()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['nomeMotivoCancelamento']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Motivo está vazio", 10000)->camposErros(['nomeMotivoCancelamento',])->toastShow();
            exit;
        }

        if (empty($_POST['idMotivoCancelamento']))
        {
            echo $gestorsession->toastErro('Atenção', "Erro ao editar este registro", 10000)->camposErros(['idMotivoCancelamento',])->toastShow();
            exit;
        }

        try
        {

            $motivoCancelamento = new motivoCancelamentoModel();
            $motivoCancelamento->update(null, [
                "descricao" => trim($_POST['nomeMotivoCancelamento'])
            ], "codigo = {$_POST['idMotivoCancelamento']}");

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Atenção', "Registro editado com sucesso")->redirect($url)->toastShow();
            exit;

        }
        catch (\Exception $e)
        {
            $motivoCancelamento->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $motivoCancelamento->retornoCodigoErroBanco, 10000)->camposErros(['nomeMotivoCancelamento', 'idMotivoCancelamento'])->toastShow();
            exit;
        }
    }

    public function deletar()
    {

        $gestorsession = new GestorSession();
        try
        {

            $codigo = $this->GetParam('codigo');
            $motivoCancelamento = new motivoCancelamentoModel();
            $motivoCancelamento->delete("codigo = {$codigo}");

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Atenção', "Registro excluido com sucesso")->redirect($url)->toastShow();

        }
        catch (\Exception $e)
        {
            $motivoCancelamento->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $motivoCancelamento->retornoCodigoErroBanco, 10000)->camposErros(['nomeMotivoCancelamento', 'idMotivoCancelamento'])->toastShow();
        }
    }

}