<?php

class outraEntidade extends Controller
{

    public function index_Action()
    {


    }

    public function novo()
    {

        $this->VerificaAcao(1);

        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        $dados['listaEstado'] = $listaEstado;

        $this->view('outraEntidadeNova', $dados);

    }

    public function gravar()
    {

        $this->VerificaAcao(2);

        if ($_POST['nome'] == "")
        {
            echo "/Preencha o campo tipo do documento!";
            exit;
        }
        else
        {

            $token = new conversaoHelper();
            $resToken = $token->GeraToken(21);

            $dbI = new outraEntidadeModel();
            $dbI->insert(null, array(
                "data_cad" => $this->DataHora(),
                "nome" => strip_tags($_POST['nome']),
                "fone" => strip_tags($_POST['telefone']),
                "codCidade" => ($_POST['cidade']),
                "email" => ($_POST['email']),
                "observacao" => strip_tags($_POST['observacao']),
                "token" => $resToken,
                "status" => 1
            ));

            $dbP = new pessoaModel();
            $dbP->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => $this->codigoMax("outraEntidade"),
                "token_entidade" => $resToken,
                "tipo_entidade" => 5,
                "status" => 1
            ));

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVA PESSOA: ' . $_POST['nome']);

            echo "!1/Cadastro efetuado com sucesso!";

        }
    }

}