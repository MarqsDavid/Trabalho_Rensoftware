<?php

class motivoDevolucaoCheque extends Controller
{
    public function index_Action()
    {
        $conversao = new conversaoHelper();
        $motivoDevolucao = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $wherePadrao = "motivoDevolucaoCheque.codigo > 0";
        if ($motivoDevolucao['nome'] != '')
        {
            if ($conversao->isInt($motivoDevolucao['nome']))
            {
                $motivoDevolucaoInt = $conversao->soNumero($motivoDevolucao['nome']);
                $wherePadrao .= " and motivoDevolucaoCheque.codigo = " . $motivoDevolucaoInt;
            }
            elseif (is_string($motivoDevolucao['nome']))
            {
                $caracteres = explode(' ', trim($motivoDevolucao["nome"]));
                $whereFTemp = '';

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "motivoDevolucaoCheque.descricao LIKE '%" . addslashes($caractere) . "%'";
                }
                $wherePadrao .= " and (" . implode(' and ', $whereFTemp) . " or motivoDevolucaoCheque.descricao LIKE '%" . trim($motivoDevolucao['nome']) . "%')";
            }
        }

        $motivoDevolucaoCheque = new motivoDevolucaoChequeModel();
        $dados['motivoDevolucaoCheque'] = $motivoDevolucaoCheque->consultamotivoDevolucaoCheque(null, null, null, null, $wherePadrao, null, null, 25);
        $this->view('Gestor/motivoDevolucaoCheque/index', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();
        if (empty($_POST['nomeDevolucaoCheque']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 5000)->camposErros(['nomeDevolucaoCheque',])->toastShow();
            exit;
        }

        $motivoDevolucaoCheque = new motivoDevolucaoChequeModel();
        try
        {
            $resultado = $motivoDevolucaoCheque->insert(
                null,
                [
                    'descricao' => $_POST['nomeDevolucaoCheque'],
                ]
            );

            $url = $this->getEstadoUrl('/motivoDevolucaoCheque/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Motivo de Devolução de Cheque cadastrado com sucesso", 2000)->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $motivoDevolucaoCheque->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $motivoDevolucaoCheque->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function ajaxEditar()
    {
        $codigo = $_POST['codigoParametro'];
        $motivoDevolucaoCheque = new motivoDevolucaoChequeModel();
        $wherePadrao = "motivoDevolucaoCheque.codigo = {$codigo}";
        $resultado = $motivoDevolucaoCheque->motivoDevolucaoChequeEditar(null, ["descricao" => "", "codigo" => ""], null, null, $wherePadrao, null, null, null)[0];
        echo json_encode($resultado);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $codigoCargo = $_POST['idDevolucaoCheque'];

        if (empty($_POST['nomeDevolucaoCheque']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 5000)->camposErros(['nomeDevolucaoCheque',])->toastShow();
            exit;
        }

        try
        {
            $motivoDevolucaoCheque = new motivoDevolucaoChequeModel();
            $motivoDevolucaoCheque->update(null, [
                'descricao' => $_POST['nomeDevolucaoCheque'],
            ], "codigo = " . $codigoCargo);

            $url = $this->getEstadoUrl('/motivoDevolucaoCheque/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Motivo de Devolução de Cheque atualizado com sucesso", 1000)->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $motivoDevolucaoCheque->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $motivoDevolucaoCheque->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigoCargo = $this->getParam('codigo');

        $motivoDevolucaoCheque = new motivoDevolucaoChequeModel();
        try
        {
            $motivoDevolucaoCheque->delete("codigo = " . $codigoCargo);
            $url = $this->getEstadoUrl('/motivoDevolucaoCheque/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro excluido com sucesso", 2000)->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $motivoDevolucaoCheque->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $motivoDevolucaoCheque->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }
}
