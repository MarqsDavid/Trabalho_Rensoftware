<?php

class planoContas extends Controller
{
    public function index_Action()
    {
        $conversao = new conversaoHelper();
        $filtroPlano = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $wherePadrao = "planoContaContabil.codigo > 0";
        if ($filtroPlano['nome'] != '')
        {
            if ($conversao->isInt($filtroPlano['nome']))
            {
                $filtroPlanoInt = $conversao->soNumero($filtroPlano['nome']);
                $wherePadrao .= " and planoContaContabil.numero = " . $filtroPlanoInt;
            }
            elseif (is_string($filtroPlano['nome']))
            {
                $caracteres = explode(' ', trim($filtroPlano["nome"]));
                $whereFTemp = '';

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "planoContaContabil.nome LIKE '%" . addslashes($caractere) . "%'";
                }
                $wherePadrao .= " and (" . implode(' and ', $whereFTemp) . ") or planoContaContabil.nome LIKE '%" . trim($filtroPlano['nome']) . "%'";
            }
        }

        $planoContas = new planoContasModel();
        $dados['resultadoPlanoContas'] = $planoContas->consultaPlanoConta(null, null, null, null, $wherePadrao, null, null, 25);
        $this->view('Gestor/planoContas/index', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['nomePlano']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Cidade está vazio", 4000)->camposErros(['nomePlano',])->toastShow();
            exit;
        }

        if (empty($_POST['numeroPlano']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Número está vazio", 4000)->camposErros(['numeroPlano',])->toastShow();
            exit;
        }

        $planoContas = new planoContasModel();
        try
        {
            $planoContas->insert(
                null,
                [
                    'nome' => trim($_POST['nomePlano']),
                    'numero' => trim($_POST['numeroPlano']),
                ]
            );
            $url = $this->getEstadoUrl('/planoContas/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastrado realizado com sucesso!")->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $planoContas->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $planoContas->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function ajaxEditar()
    {
        $codigo = $_POST['codigoParametro'];
        $planoContas = new planoContasModel();

        $wherePadrao = "planoContaContabil.codigo = {$codigo}";
        $planoResultado = $planoContas->getPlanoContaEditar(null, null, null, null, $wherePadrao, null, null, null)[0];
        echo json_encode($planoResultado);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $codigoPlano = $_POST['idPlano'];

        if (empty($_POST['nomePlano']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nomePlano',])->toastShow();
            exit;
        }

        if (empty($_POST['numeroPlano']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Número está vazio", 4000)->camposErros(['numeroPlano',])->toastShow();
            exit;
        }

        $planoContas = new planoContasModel();
        try
        {
            $planoContas->update(null, [
                'nome' => $_POST['nomePlano'],
                'numero' => $_POST['numeroPlano'],
            ], "codigo = " . $codigoPlano);

            $url = $this->getEstadoUrl('/planoContas/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastro atualizado com sucesso!")->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $planoContas->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $planoContas->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigoPlano = $this->getParam('codigo');

        $planoContas = new planoContasModel();
        try
        {
            $planoContas->delete("codigo = " . $codigoPlano);

            $url = $this->getEstadoUrl('/planoContas/index_action');
            echo $gestorsession->toastSucesso('Sucesso', 'Excluído com sucesso!')->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $planoContas->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $planoContas->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }
}
