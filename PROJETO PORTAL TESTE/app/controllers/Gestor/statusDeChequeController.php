<?php

class statusDeCheque extends Controller
{
    public function index_Action()
    {
        $conversao = new conversaoHelper();
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $wherePadrao = "statusCheque.codigo > 0";
        if ($filtro['nome'] != '')
        {

            if ($conversao->isInt($filtro['nome']))
            {

                $filtroInt = $conversao->soNumero($filtro['nome']);
                $wherePadrao .= " and statusCheque.codigo = " . $filtro['nome'];

            }
            elseif (is_string($filtro['nome']))
            {

                $wherePadrao .= " and statusCheque.descricao LIKE '%" . trim($filtro['nome']) . "%'";
            }
        }

        $statusCheque = new Model();
        $innerJoin = "inner join despesaReceita dr on statusCheque.contaDespesaReceita = dr.codigo";
        $data['resultado'] = $statusCheque->readPaginate(null, [
            "statusCheque.*" => "",
            "dr.nome contaReceita" => "",
        ], "statusCheque", $innerJoin, $wherePadrao, null, null, 25);

        $this->view('Gestor/statusCheque/index', $data);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();
        if (empty($_POST['nomeStatusCheque']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 8000)->camposErros(['nomeStatusCheque',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_destino_cad']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Destino do crédito está vazio", 8000)->camposErros(['codigo_destino_cad',])->toastShow();
            exit;
        }

        if (empty($_POST['despesaReceita']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Conta Despesa Receita está vazio", 8000)->toastShow();
            exit;
        }

        $statusCheque = new Model();
        try
        {
            $codigo_destino_cad = 0;
            if ($_POST['codigo_destino_cad'] == 'caixa')
            {
                $codigo_destino_cad = 1;
            }
            if ($_POST['codigo_destino_cad'] == 'banco')
            {
                $codigo_destino_cad = 0;
            }

            $statusCheque->insert(
                "statusCheque",
                [
                    'descricao' => trim($_POST['nomeStatusCheque']),
                    'contaDespesaReceita' => $_POST['despesaReceita'],
                    'local_lancamento' => $codigo_destino_cad,
                ]
            );

            $url = $this->getEstadoUrl('/statusDeCheque/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro cadastrado com sucesso")->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $statusCheque->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $statusCheque->retornoCodigoErroBanco, 8000)->toastShow();
        }
    }

    public function ajaxEditar()
    {
        $codigo = $_POST['codigoParametro'];
        $statusCheque = new Model();
        $wherePadrao = "statusCheque.codigo = {$codigo}";
        $resultadoStat = $statusCheque->read(null, null, "statusCheque", null, $wherePadrao)[0];

        $resultado = [
            "codigo" => $resultadoStat['codigo'],
            "descricao" => $resultadoStat['descricao'],
            "contaDespesaReceita" => $resultadoStat['contaDespesaReceita'],
            "local_lancamento" => ($resultadoStat['local_lancamento'] == 1 ? 'caixa' : 'banco'),
        ];

        echo json_encode($resultado);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $codigoCargo = $_POST['idStatusCheque'];

        if (empty($_POST['nomeStatusCheque']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 8000)->camposErros(['nomeStatusCheque',])->toastShow();
            exit;
        }

        if (empty($_POST['despesaReceita']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Conta Despesa Receita está vazio", 8000)->toastShow();
            exit;
        }

        $statusCheque = new Model();

        $codigo_destino_cad = 0;
        if ($_POST['codigo_destino_edit'] == 'caixa')
        {
            $codigo_destino_cad = 1;
        }
        if ($_POST['codigo_destino_edit'] == 'banco')
        {
            $codigo_destino_cad = 0;
        }
        try
        {
            $statusCheque->update('statusCheque', [
                'descricao' => trim($_POST['nomeStatusCheque']),
                'contaDespesaReceita' => $_POST['despesaReceita'],
                'local_lancamento' => $codigo_destino_cad,
            ], "codigo = " . $codigoCargo);

            $url = $this->getEstadoUrl('/statusDeCheque/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro editado com sucesso")->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $statusCheque->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $statusCheque->retornoCodigoErroBanco, 8000)->toastShow();
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigoCargo = $this->getParam('codigo');
        $statusCheque = new Model();

        try
        {
            $statusCheque->_tabela = "statusCheque";
            $statusCheque->delete("codigo = " . $codigoCargo);
            $url = $this->getEstadoUrl('/statusDeCheque/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro excluido com sucesso")->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $statusCheque->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $statusCheque->retornoCodigoErroBanco, 8000)->toastShow();
        }
    }

}