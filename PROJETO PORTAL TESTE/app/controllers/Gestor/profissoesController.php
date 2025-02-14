<?php

class profissoes extends Controller
{
    public function index_Action()
    {
        $conversao = new conversaoHelper();
        $filtroCargos = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        if (count($filtroCargos['ativo']) < 1)
        {
            $wherePadrao = "cargo.status =  1";
        }
        else
        {
            $wherePadrao = "cargo.codigo > 0";
        }

        if ($filtroCargos['nome'] != '')
        {
            if ($conversao->isInt($filtroCargos['nome']))
            {
                $filtroCargoInt = $conversao->soNumero($filtroCargos['nome']);
                $wherePadrao .= " and cargo.codigo = " . $filtroCargoInt;
            }
            elseif (is_string($filtroCargos['nome']))
            {
                $caracteres = explode(' ', trim($filtroCargos["nome"]));
                $whereFTemp = '';

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "cargo.nome LIKE '%" . addslashes($caractere) . "%'";
                }
                $wherePadrao .= " and (" . implode(' and ', $whereFTemp) . " or cargo.nome LIKE '%" . trim($filtroCargos['nome']) . "%')";
            }
        }

        if ($filtroCargos['ativo'] != '')
        {
            if ($filtroCargos['ativo'] == 1)
            {
                $wherePadrao .= " and cargo.status = 1";
            }

            if ($filtroCargos['ativo'] == 0)
            {
                $wherePadrao .= " and cargo.status = 0";
            }
        }

        $profissoesCargos = new profissoesGestorModel();
        $dados['listaProfissoes'] = $profissoesCargos->consultaCargos(null, null, null, null, $wherePadrao, null, null, 25);
        $this->view('Gestor/profissoes/index', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['nomeCargo']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 5000)->camposErros(['nomeCargo',])->toastShow();
            exit;
        }

        $modelTranzactionOperacao = new Model();
        try
        {
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->insert("cargo", [
                'nome' => $_POST['nomeCargo'],
                'data_cad' => date('Y-m-d H:i:s'),
                'status' => 1,
            ]);
            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/profissoes/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro cadastrado com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function ajaxEditar()
    {
        $codigo = $_POST['codigoParametro'];
        $profissoesCargos = new profissoesGestorModel();
        $wherePadrao = "cargo.codigo = {$codigo}";
        $profissaoResultado = $profissoesCargos->editarCargos(null, ["nome" => "", "codigo" => ""], null, null, $wherePadrao, null, null, null)[0];
        echo json_encode($profissaoResultado);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $codigoCargo = $_POST['idCargo'];

        if (empty($_POST['nomeCargo']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 5000)->camposErros(['cidadeGestor',])->toastShow();
            exit;
        }

        $modelTranzactionOperacao = new Model();
        try
        {
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->update("cargo", [
                'nome' => $_POST['nomeCargo'],
                'data_alt' => date('Y-m-d H:i:s'),
            ], "codigo = " . $codigoCargo);

            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/profissoes/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro editado com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();

        try
        {
            $codigoCargo = $this->getParam('codigo');
            $profissoesCargos = new profissoesGestorModel();
            $profissoesCargos->update(null, [
                "status" => 2,
            ], "codigo = " . $codigoCargo);

            $url = $this->getEstadoUrl('/profissoes/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro excluido com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $profissoesCargos->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $profissoesCargos->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }
}
