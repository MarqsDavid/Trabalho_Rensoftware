<?php

class caixa extends Controller
{
    public function index_Action()
    {
        $conversao = new conversaoHelper();
        $filtroCaixa = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $wherePadrao = "caixa.codigo > 0";
        if ($filtroCaixa['nome'] != '')
        {
            if ($conversao->isInt($filtroCaixa['nome']))
            {
                $filtroCaixaInt = $conversao->soNumero($filtroCaixa['nome']);
                $wherePadrao .= " and caixa.numero = " . $filtroCaixaInt;
            }
            elseif (is_string($filtroCaixa['nome']))
            {
                $caracteres = explode(' ', trim($filtroCaixa["nome"]));
                $whereFTemp = '';

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "caixa.nome LIKE '%" . addslashes($caractere) . "%'";
                }
                $wherePadrao .= " and (" . implode(' and ', $whereFTemp) . ") or caixa.nome LIKE '%" . trim($filtroCaixa['nome']) . "%'";
            }
        }

        $caixa = new caixaModel();
        $dados['ListaCaixa'] = $caixa->consultaCaixa(null, null, null, null, $wherePadrao, null, null, 25);
        $this->view('Gestor/caixa/index', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['nomeCaixa']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Cidade está vazio", 4000)->camposErros(['nomeCaixa',])->toastShow();
            exit;
        }

        if (empty($_POST['numeroCaixa']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Número está vazio", 4000)->camposErros(['numeroCaixa',])->toastShow();
            exit;
        }

        $caixa = new caixaModel();
        try
        {
            $caixa->insert(
                null,
                [
                    'nome' => $_POST['nomeCaixa'],
                    'numero' => $_POST['numeroCaixa'],
                ]
            );
            $url = $this->getEstadoUrl('/caixa/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastrado realizado com sucesso!", 2000)->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $caixa->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Atenção', $caixa->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }

    public function ajaxEditar()
    {
        $codigo = $_POST['codigoParametro'];
        $caixa = new caixaModel();

        $wherePadrao = "caixa.codigo = {$codigo}";
        $caixaResultado = $caixa->getCaixaEditar(null, null, null, null, $wherePadrao, null, null, null)[0];
        echo json_encode($caixaResultado);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $codigoCaixa = $_POST['idCaixa'];

        if (empty($_POST['nomeCaixa']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nomeCaixa',])->toastShow();
            exit;
        }

        if (empty($_POST['numeroCaixa']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Número está vazio", 4000)->camposErros(['numeroCaixa',])->toastShow();
            exit;
        }

        try
        {
            $caixa = new caixaModel();
            $caixa->update(null, [
                'nome' => $_POST['nomeCaixa'],
                'numero' => $_POST['numeroCaixa'],
            ], "codigo = " . $codigoCaixa);

            $url = $this->getEstadoUrl('/caixa/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Caixa atualizado Atualizado com sucesso", 1000)->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $caixa->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Atenção', $caixa->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigoCaixa = $this->getParam('codigo');

        try
        {
            $caixa = new caixaModel();
            $caixa->delete("codigo = " . $codigoCaixa);

            $url = $this->getEstadoUrl('/caixa/index_action');
            echo $gestorsession->toastSucesso('Sucesso', 'Caixa excluido com sucesso', 2000)->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $caixa->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Atenção', $caixa->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }
}
