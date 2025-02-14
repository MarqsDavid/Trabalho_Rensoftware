<?php

class despesaReceita extends Controller
{

    public function index_Action()
    {
        $conversao = new conversaoHelper();
        $filtroDespesa = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $wherePadrao = "despesaReceita.codigo > 0";

        if ($filtroDespesa['nome'] != '')
        {

            $caracteres = explode(' ', trim($filtroDespesa["nome"]));
            $whereFTemp = '';

            foreach ($caracteres as $caractere)
            {
                $whereFTemp[] = "despesaReceita.nome LIKE '%" . addslashes($caractere) . "%'";
            }

            $wherePadrao .= " and (" . implode(' and ', $whereFTemp) . " or despesaReceita.nome LIKE '%" . trim($filtroDespesa['nome']) . "%')";
        }

        if ($filtroDespesa['tipo'] != '')
        {
            $wherePadrao .= " and despesaReceita.tipo = '" . $filtroDespesa['tipo'] . "'";
        }

        $despesaReceita = new despesaReceitaModel();
        $dados['resultadoDespesa'] = $despesaReceita->consultaDespesaReceita(null, null, null, null, $wherePadrao, null, null, 25);
        $this->view('Gestor/despesaReceita/index', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['nomeDespesaReceita']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Cidade está vazio", 4000)->camposErros(['nomeDespesaReceita',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_centroCustoDespesaReceita']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Centro de Custo está vazio", 4000)->camposErros(['codigo_centroCustoDespesaReceita',])->toastShow();
            exit;
        }

        $despesaReceita = new despesaReceitaModel();
        try
        {
            $despesaReceita->insert(null, [
                    'nome' => $_POST['nomeDespesaReceita'],
                    'codigo_centroCusto' => $_POST['codigo_centroCustoDespesaReceita'],
                    'tipo' => $_POST['tipoDespesaReceita'],
                ]
            );
            $url = $this->getEstadoUrl('/despesaReceita/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastrado realizado com sucesso!")->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $despesaReceita->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $despesaReceita->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function ajaxEditar()
    {
        $codigo = $_POST['codigoParametro'];
        $despesaReceita = new despesaReceitaModel();

        $wherePadrao = "despesaReceita.codigo = {$codigo}";
        $despesaReceitaResultado = $despesaReceita->getDespesaReceitaEditar(null, null, null, null, $wherePadrao, null, null, null)[0];
        echo json_encode($despesaReceitaResultado);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $codigoCentro = $_POST['idDespesaReceita'];

        if (empty($_POST['nomeDespesaReceita']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nomeDespesaReceita',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_centroCustoDespesaReceita']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Centro de Custo está vazio", 4000)->camposErros(['codigo_centroCustoDespesaReceita',])->toastShow();
            exit;
        }

        if (empty($_POST['tipoDespesaReceita']))
        {
            echo $gestorsession->toastErro('Atenção', "Selecione uma opção de Crédito ou Débito", 4000)->camposErros(['tipoDespesaReceita',])->toastShow();
            exit;
        }

        $despesaReceita = new despesaReceitaModel();
        try
        {
            $despesaReceita->update(null, [
                'nome' => $_POST['nomeDespesaReceita'],
                'codigo_centroCusto' => $_POST['codigo_centroCustoDespesaReceita'],
                'tipo' => $_POST['tipoDespesaReceita'],
            ], "codigo = " . $codigoCentro);

            $url = $this->getEstadoUrl('/despesaReceita/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastro editado com sucesso")->redirect($url)->toastShow();
            exit;

        }
        catch (PDOException $e)
        {
            $despesaReceita->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $despesaReceita->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigoCentro = $this->getParam('codigo');

        $despesaReceita = new despesaReceitaModel();
        try
        {
            $despesaReceita->delete("codigo = " . $codigoCentro);

            $url = $this->getEstadoUrl('/despesaReceita/index_action');
            echo $gestorsession->toastSucesso('Sucesso', 'excluido com sucesso')->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $despesaReceita->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $despesaReceita->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    // Este método serve para relizar busca com ajax para papular o campo Centro de Custo
    public function selecionaDespesaReceitaCentroCustoAjax()
    {
        $centroCusto = new centroCustoModel();
        $listaCentroCusto = $centroCusto->getCentroCustoEditarAjax(null, ["codigo" => "", "nome" => ""], null, null, null, null, null, null);
        echo json_encode($listaCentroCusto);
    }
}