<?php

class formasPagamento extends Controller
{
    public function index_Action()
    {
        $formasPagamentoListar = new formasPagamentoGestorModel();
        $conversao = new conversaoHelper();
        $formasPagamento = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        if (count($formasPagamento['ativo']) < 1)
        {
            $wherePadrao = "formaPagamento.status =  1";
        }
        else
        {
            $wherePadrao = "formaPagamento.codigo > 0";
        }

        if ($formasPagamento['nome'] != '')
        {
            if ($conversao->isInt($formasPagamento['nome']))
            {
                $filtroFormaInt = $conversao->soNumero($formasPagamento['nome']);
                $wherePadrao .= " and formaPagamento.codigo = " . $filtroFormaInt;

            }
            else if (is_string($formasPagamento['nome']))
            {

                $caracteres = explode(' ', trim($formasPagamento["nome"]));
                $whereFTemp = '';

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "formaPagamento.descricao LIKE '%" . addslashes($caractere) . "%'";
                }
                $wherePadrao .= " and (" . implode(' and ', $whereFTemp) . " or formaPagamento.descricao LIKE '%" . trim($formasPagamento['nome']) . "%')";
            }
        }

        if ($formasPagamento['ativo'] != '')
        {
            if ($formasPagamento['ativo'] == 1)
            {
                $wherePadrao .= " and formaPagamento.status = 1";
            }

            if ($formasPagamento['ativo'] == 0)
            {
                $wherePadrao .= " and formaPagamento.status = 0";
            }
        }

        $dados['listaFormasPagamentos'] = $formasPagamentoListar->getFormasPagamento(null, null, null, null, $wherePadrao, null, null, 25);
        $this->view('Gestor/formasPagamento/index', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['nomeForma']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Descrição está vazio", 5000)->camposErros(['nomeForma',])->toastShow();
            exit;
        }

        $formasPagamento = new formasPagamentoGestorModel();
        try
        {
            $resultado = $formasPagamento->insert(null, [
                    'descricao' => $_POST['nomeForma'],
                    'estado' => "checked",
                    'data_cad' => date('Y-m-d H:i:s'),
                    'status' => 1,
                ]
            );

            $url = $this->getEstadoUrl('/formasPagamento/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastrado realizado com sucesso!", 2000)->redirect($url)->toastShow();
            exit;

        }
        catch (PDOException $e)
        {
            $formasPagamento->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $formasPagamento->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function ajaxEditar()
    {
        $codigo = $_POST['codigoParametro'];
        $formasPagamento = new formasPagamentoGestorModel();

        $wherePadrao = "formaPagamento.codigo = {$codigo}";
        $formaPagamentoResultado = $formasPagamento->getFormasPagamentoEditar(null, null, null, null, $wherePadrao, null, null, null)[0];
        echo json_encode($formaPagamentoResultado);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $codigoRamoAtividade = $_POST['idForma'];

        if (empty($_POST['nomeForma']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 2000)->camposErros(['nome',])->toastShow();
            exit;
        }

        $formaPagamento = new formasPagamentoGestorModel();
        try
        {
            $resultado = $formaPagamento->update(null, [
                'descricao' => $_POST['nomeForma'],
                'data_alt' => date('Y-m-d H:i:s'),
            ], "codigo = " . $codigoRamoAtividade);

            $url = $this->getEstadoUrl('/formasPagamento/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastro editado com sucesso", 1000)->redirect($url)->toastShow();
            exit;

        }
        catch (PDOException $e)
        {
            $formaPagamento->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $formaPagamento->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigoforma = $this->getParam('codigo');

        $formaPagamento = new formasPagamentoGestorModel();
        try
        {
            $formaPagamento->update(null, [
                "status" => 2,
            ], "codigo = " . $codigoforma);

            $url = $this->getEstadoUrl('/formasPagamento/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro excluido com sucesso", 2000)->redirect($url)->toastShow();
            exit;

        }
        catch (PDOException $e)
        {
            $formaPagamento->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $formaPagamento->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }
}