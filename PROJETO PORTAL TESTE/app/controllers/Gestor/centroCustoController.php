<?php

class centroCusto extends Controller
{

    public function index_Action()
    {
        $filtroCentro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $wherePadrao = "centroCusto.codigo > 0";

        if ($filtroCentro['nome'] != '')
        {

            $caracteres = explode(' ', trim($filtroCentro["nome"]));
            $whereFTemp = '';

            foreach ($caracteres as $caractere)
            {
                $whereFTemp[] = "centroCusto.nome LIKE '%" . addslashes($caractere) . "%'";
            }
            $wherePadrao .= " and (" . implode(' and ', $whereFTemp) . ") or centroCusto.nome LIKE '%" . trim($filtroCentro['nome']) . "%'";
        }

        $centroCusto = new centroCustoModel();
        $dados['resultadocentro'] = $centroCusto->consultacentroCusto(null, null, null, null, $wherePadrao, null, null, 25);
        $this->view('Gestor/centroCusto/index', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['nomeCentroCusto']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Cidade está vazio", 4000)->camposErros(['nomeCentroCusto',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_planoContaContabilCentroCusto']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Plano de Conta Contabil está vazio", 4000)->camposErros(['codigo_planoContaContabilCentroCusto',])->toastShow();
            exit;
        }

        $centroCusto = new centroCustoModel();
        try
        {
            $centroCusto->insert(null, [
                    'nome' => $_POST['nomeCentroCusto'],
                    'codigo_planoContaContabil' => $_POST['codigo_planoContaContabilCentroCusto'],
                ]
            );
            $url = $this->getEstadoUrl('/centroCusto/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastrado realizado com sucesso!")->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $centroCusto->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $centroCusto->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function ajaxEditar()
    {
        $codigo = $_POST['codigoParametro'];
        $centroCusto = new centroCustoModel();

        $wherePadrao = "centroCusto.codigo = {$codigo}";
        $centroCustoResultado = $centroCusto->getCentroCustoEditar(null, null, null, null, $wherePadrao, null, null, null)[0];
        echo json_encode($centroCustoResultado);

    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $codigoCentro = $_POST['idCentroCusto'];

        if (empty($_POST['nomeCentroCusto']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nomeCentroCusto',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_planoContaContabilCentroCusto']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Plano de Conta Contabil está vazio", 4000)->camposErros(['codigo_planoContaContabilCentroCusto',])->toastShow();
            exit;
        }

        $centroCusto = new centroCustoModel();
        try
        {
            $centroCusto->update(null, [
                'nome' => $_POST['nomeCentroCusto'],
                'codigo_planoContaContabil' => $_POST['codigo_planoContaContabilCentroCusto'],
            ], "codigo = " . $codigoCentro);

            $url = $this->getEstadoUrl('/centroCusto/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastro editado com sucesso")->redirect($url)->toastShow();
            exit;

        }
        catch (PDOException $e)
        {
            $centroCusto->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $centroCusto->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigoCentro = $this->getParam('codigo');

        $centroCusto = new centroCustoModel();
        try
        {
            $centroCusto->delete("codigo = " . $codigoCentro);

            $url = $this->getEstadoUrl('/centroCusto/index_action');
            echo $gestorsession->toastSucesso('Sucesso', 'excluido com sucesso')->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $centroCusto->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $centroCusto->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    // Este método serve para relizar busca com ajax para papular o campo Plano de Conta Contabil
    public function selecionaCentroCustoPlanoContasAjax()
    {
        $planoContas = new planoContasModel();
        $listaPlano = $planoContas->consultaPlanoAjax(null, ["codigo" => "", "CONCAT(numero, ' ', nome) as nome " => ""], null, null, null, null, null, null);
        echo json_encode($listaPlano);
    }
}