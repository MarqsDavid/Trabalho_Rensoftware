<?php

class tipoAtividade extends Controller
{

    public function index_Action()
    {

        $tipoAtividade = new tipoAtividadeModel();
        $listaTipoAtividade = $tipoAtividade->consultaTipoAtividade(null, null, null, null, "tipoAtividade.cod_pessoa_entidade = {$_SESSION["dataEntidade"][0]["codigoPessoaEmpresa"]}", null, null, null);
        $dados['listaTipoAtividade'] = $listaTipoAtividade;

        $tipoStatus = new tipoStatusModel();
        $listaTipoStatus = $tipoStatus->consultaTipoStatus(null, null, null, null, 'tipoStatus.status = 1', null, null, null);
        $dados['listaTipoStatus'] = $listaTipoStatus;

        $this->view('dataTipoAtividade', $dados);
    }

    public function gravar()
    {


        $this->VerificaAcao(2);

        if ($_POST['nome'] == "")
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo tipo atividade",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => false,
                "btnClose" => true
            );

            echo(json_encode($result));
            exit;

        }
        if ($_POST['tipoStatus'] == -1)
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Selecione o tipo do status",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => false,
                "btnClose" => true
            );

            echo(json_encode($result));
            exit;

        }
        else
        {
            $db = new tipoAtividadeModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "descricao" => ($_POST['nome']),
                "status" => 1,
                "cod_pessoa_entidade" => $_SESSION["dataEntidade"][0]["codigoPessoaEmpresa"],
                "tipo_status" => ($_POST['tipoStatus'])
            ));

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO TIPO DE ATIVIDADE: ' . $_POST['nome']);

            $result = array(
                "tipo" => 1,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Cadastro efetuada com sucesso",
                "desktop" => false,
                "tipoMsg" => "success",
                "icone" => false,
                "ocultarAuto" => false,
                "tempoDuracao" => false,
                "redirecionamento" => null,
                "btnClose" => false
            );

            echo(json_encode($result));

        }


    }

    public function editar()
    {
        $this->VerificaAcao(1);

        $tipoAtividade = new tipoAtividadeModel();
        $listaTipoAtividade = $tipoAtividade->consultaTipoAtividade(null, null, null, null, "tipoAtividade.codigo = {$this->GetParam("cod")}", null, null, null);
        $dados['listaTipoAtividade'] = $listaTipoAtividade;

        $tipoStatus = new tipoStatusModel();
        $listaTipoStatus = $tipoStatus->consultaTipoStatus(null, null, null, null, 'tipoStatus.status = 1', null, null, null);
        $dados['listaTipoStatus'] = $listaTipoStatus;

        $this->view('tipoAtividadeAlt', $dados);

    }

    public function alterar()
    {

        $this->VerificaAcao(3);

        if ($_POST['nome'] == "")
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo tipo atividade",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => false,
                "btnClose" => true
            );

            echo(json_encode($result));
            exit;

        }
        if ($_POST['tipoStatus'] == -1)
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Selecione o tipo do status",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => false,
                "btnClose" => true
            );

            echo(json_encode($result));
            exit;

        }
        else
        {

            $db = new tipoAtividadeModel();
            $db->update(null, array(
                "data_alt" => $this->DataHora(),
                "descricao" => ($_POST['nome']),
                "tipo_status" => ($_POST['tipoStatus'])
            ),
                "codigo = {$this->getParam("cod")}");

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = "ALTERAÇÃO", $acao = "ALTEROU O TIPO DE ATIVIDADE: {$this->getParam("cod")}");

            $result = array(
                "tipo" => 2,
                "modal" => false,
                "titulo" => "Alerta",
                "descricao" => "Alteração efetuada com sucesso!",
                "desktop" => false,
                "tipoMsg" => "success",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => false,
                "btnClose" => true
            );

            echo(json_encode($result));

        }
    }

    public function atualizaStatus()
    {

        $this->VerificaAcao(3);

        $db = new tipoAtividadeModel();
        $db->update(null, array(
            "data_alt" => $this->DataHora(),
            "status" => $this->getParam('status')
        ),
            "codigo = {$this->getParam("cod")}");

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DO TIPO DE ATIVIDADE: ' . $this->getParam('cod'));

        $result = array(
            "tipo" => 3,
            "modal" => true,
            "titulo" => "Alerta",
            "descricao" => "Alteração efetuada com sucesso!",
            "desktop" => false,
            "tipoMsg" => "success",
            "icone" => false,
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => false,
            "btnClose" => true
        );

        echo(json_encode($result));
    }
}