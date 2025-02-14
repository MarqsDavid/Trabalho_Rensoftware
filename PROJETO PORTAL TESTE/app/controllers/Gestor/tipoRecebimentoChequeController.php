<?php

class tipoRecebimentoCheque extends Controller
{
    public function index_Action()
    {
        $conversao = new conversaoHelper();
        $filtroTipoRecebimento = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $wherePadrao = "tipoRecebimentoCheque.codigo > 0";
        if ($filtroTipoRecebimento['nome'] != '')
        {
            if ($conversao->isInt($filtroTipoRecebimento['nome']))
            {
                $filtroTipoRecebimentoInt = $conversao->soNumero($filtroTipoRecebimento['nome']);
                $wherePadrao .= " and tipoRecebimentoCheque.codigo = " . $filtroTipoRecebimentoInt;
            }
            elseif (is_string($filtroTipoRecebimento['nome']))
            {
                $caracteres = explode(' ', trim($filtroTipoRecebimento["nome"]));
                $whereFTemp = '';

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "tipoRecebimentoCheque.descricao LIKE '%" . addslashes($caractere) . "%'";
                }
                $wherePadrao .= " and (" . implode(' and ', $whereFTemp) . " or tipoRecebimentoCheque.descricao LIKE '%" . trim($filtroTipoRecebimento['nome']) . "%')";
            }
        }

        $tipoRecebimentoCheque = new tipoRecebimentoChequeModel();
        $dados['tipoRecebimentoCheque'] = $tipoRecebimentoCheque->consultamotipoRecebimentoCheque(null, null, null, null, $wherePadrao, null, null, 25);
        $this->view('Gestor/tipoRecebimentoCheque/index', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();
        if (empty($_POST['nomeTipoRecebinmento']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 5000)->camposErros(['nomeTipoRecebinmento',])->toastShow();
            exit;
        }

        $tipoRecebimentoCheque = new tipoRecebimentoChequeModel();
        try
        {
            $tipoRecebimentoCheque->insert(
                null,
                [
                    'descricao' => $_POST['nomeTipoRecebinmento'],
                ]
            );

            $url = $this->getEstadoUrl('/tipoRecebimentoCheque/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro cadastrado com sucesso", 2000)->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $tipoRecebimentoCheque->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $tipoRecebimentoCheque->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function ajaxEditar()
    {
        $codigo = $_POST['codigoParametro'];
        $tipoRecebimentoCheque = new tipoRecebimentoChequeModel();
        $wherePadrao = "tipoRecebimentoCheque.codigo = {$codigo}";
        $resultado = $tipoRecebimentoCheque->tipoRecebimentoChequeEditar(null, ["descricao" => "", "codigo" => ""], null, null, $wherePadrao, null, null, null)[0];
        echo json_encode($resultado);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $codigoCargo = $_POST['idTipoRecebimentoCheque'];

        if (empty($_POST['nomeTipoRecebimentoCheque']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 5000)->camposErros(['nomeTipoRecebimentoCheque',])->toastShow();
            exit;
        }

        $tipoRecebimentoCheque = new tipoRecebimentoChequeModel();
        try
        {
            $tipoRecebimentoCheque->update(null, [
                'descricao' => $_POST['nomeTipoRecebimentoCheque'],
            ], "codigo = " . $codigoCargo);

            $url = $this->getEstadoUrl('/tipoRecebimentoCheque/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Tipos de Recebimento de cheque atualizado com sucesso", 1000)->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $tipoRecebimentoCheque->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $tipoRecebimentoCheque->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigoCargo = $this->getParam('codigo');
        $tipoRecebimentoCheque = new tipoRecebimentoChequeModel();

        try
        {
            $resultado = $tipoRecebimentoCheque->delete("codigo = " . $codigoCargo);
            $url = $this->getEstadoUrl('/tipoRecebimentoCheque/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro excluido com sucesso!", 2000)->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $tipoRecebimentoCheque->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $tipoRecebimentoCheque->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }
}
