<?php

class classificacaoCliente extends Controller
{
    public function index_Action()
    {
        $conversao = new conversaoHelper();
        $filtroClassificacao = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $wherePadrao = "classificacaoCliente.codigo > 0";
        if ($filtroClassificacao['nome'] != '')
        {
            if ($conversao->isInt($filtroClassificacao['nome']))
            {
                $filtroClassificacaoInt = $conversao->soNumero($filtroClassificacao['nome']);
                $wherePadrao .= " and classificacaoCliente.codigo = " . $filtroClassificacaoInt;

            }
            else if (is_string($filtroClassificacao['nome']))
            {

                $caracteres = explode(' ', trim($filtroClassificacao["nome"]));
                $whereFTemp = '';

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "classificacaoCliente.descricao LIKE '%" . addslashes($caractere) . "%'";
                }
                $wherePadrao .= " and (" . implode(' and ', $whereFTemp) . " or classificacaoCliente.descricao LIKE '%" . trim($filtroClassificacao['nome']) . "%')";
            }
        }

        $classificacaoCliente = new classificacaoClienteModel();
        $dados['classificacaoCliente'] = $classificacaoCliente->consultaClassificacaoCliente(null, null, null, null, $wherePadrao, null, null, 25);
        $this->view('Gestor/classificacaoCliente/index', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['nomeClassificaCliente']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 5000)->camposErros(['nomeClassificaCliente',])->toastShow();
            exit;
        }

        try
        {

            $classificacaoCliente = new classificacaoClienteModel();
            $classificacaoCliente->insert(null, [
                    'descricao' => $_POST['nomeClassificaCliente'],
                ]
            );
            $url = $this->getEstadoUrl('/classificacaoCliente/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro cadastrado com sucesso!")->redirect($url)->toastShow();
            exit;

        }
        catch (PDOException $e)
        {
            $classificacaoCliente->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $classificacaoCliente->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }

    }

    public function ajaxEditar()
    {
        $codigo = $_POST['codigoParametro'];
        $classificacaoCliente = new classificacaoClienteModel();
        $wherePadrao = "classificacaoCliente.codigo = {$codigo}";
        $resultado = $classificacaoCliente->classificacaoClienteEditar(null, ["descricao" => "", "codigo" => ""], null, null, $wherePadrao, null, null, null)[0];
        echo json_encode($resultado);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $codigoCargo = $_POST['idClassificaCliente'];

        if (empty($_POST['nomeClassificaCliente']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 5000)->camposErros(['nomeClassificaCliente',])->toastShow();
            exit;
        }

        try
        {

            $classificacaoCliente = new classificacaoClienteModel();
            $classificacaoCliente->update(null, [
                'descricao' => $_POST['nomeClassificaCliente'],
            ], "codigo = " . $codigoCargo);

            $url = $this->getEstadoUrl('/classificacaoCliente/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Classificação de Cliente atualizada com sucesso")->redirect($url)->toastShow();
            exit;

        }
        catch (PDOException $e)
        {
            $classificacaoCliente->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $classificacaoCliente->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigo = $this->getParam('codigo');
        $classificacaoCliente = new classificacaoClienteModel();

        try
        {
            $classificacaoCliente->delete("codigo = " . $codigo);
            $url = $this->getEstadoUrl('/classificacaoCliente/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro excluido com sucesso!")->redirect($url)->toastShow();
            exit;

        }
        catch (PDOException $e)
        {
            $classificacaoCliente->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $classificacaoCliente->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }
}