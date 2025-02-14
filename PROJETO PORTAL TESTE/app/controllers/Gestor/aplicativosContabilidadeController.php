<?php

class aplicativosContabilidade extends Controller
{
    public function index_Action()
    {

        $aplicativoContabilidade = new aplicativoContabilidadeModel();
        $listaAplicativoContabilidade = $aplicativoContabilidade->consultaAplicativoContabilidade(null, null, null, null, null, null, null, null);
        $dados['listaAplicativoContabilidade'] = $listaAplicativoContabilidade;

        $this->view('Gestor/aplicativoContabilidade/index', $dados);
    }

    public function ajaxEditar()
    {
        $codigo = $_POST['codigoParametro'];
        $aplicativoContabilidade = new aplicativoContabilidadeModel();

        $wherePadrao = "aplicativoContabilidade.codigo = {$codigo}";
        $resultado = $aplicativoContabilidade->getAppContabilidade(null, null, null, null, $wherePadrao)[0];
        echo json_encode($resultado);
    }

    public function cadastrar()
    {
        $this->VerificaAcao(2);

        $gestorsession = new GestorSession();

        if (empty($_POST['nomeAplicativoCont']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 2000)->camposErros(['nomeAplicativoCont',])->toastShow();
            exit;
        }

        try
        {

            $db = new aplicativoContabilidadeModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "nome" => trim($_POST['nomeAplicativoCont']),
                "status" => 1
            ));
            $logs = new logsAplicacaoHelper();

            $url = $this->getEstadoUrl('/aplicativosContabilidade/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro cadastrado com sucesso!")->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $db->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $db->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }

    }

    public function alterar()
    {
        $this->VerificaAcao(3);

        $gestorsession = new GestorSession();

        if (empty($_POST['nomeAplicativoCont']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 2000)->camposErros(['nomeAplicativoCont',])->toastShow();
            exit;
        }

        try
        {

            $db = new aplicativoContabilidadeModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "nome" => trim($_POST['nomeAplicativoCont'])
                ),
                "codigo=" . $_POST['idAplicativoCont']
            );

            $url = $this->getEstadoUrl('/aplicativosContabilidade/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro editado com sucesso!")->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $db->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $db->retornoCodigoErroBanco, 8000)->toastShow();
            exit;
        }

    }

    public function atualizaStatus()
    {
        $this->VerificaAcao(3);

        $gestorsession = new GestorSession();

        try
        {

            $model = new Model();

            $model->update('aplicativoContabilidade',
                [
                    "data_alt" => $this->DataHora(),
                    "status" => $this->getParam('status')
                ], "codigo = " . $this->getParam('codigo'));

            $url = $this->getEstadoUrl('/aplicativosContabilidade/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Status alterado com sucesso")->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {

            $db->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $db->retornoCodigoErroBanco, 8000)->toastShow();
            exit;
        }

    }
}