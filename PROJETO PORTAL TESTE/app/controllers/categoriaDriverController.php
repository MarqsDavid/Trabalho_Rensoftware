<?php


class categoriaDriver extends Controller
{
    public function index_Action()
    {
        $categoriaItemDriver = new categoriaItemDriverModel();
        $listaCategoriaItemDriver = $categoriaItemDriver->consultaCategoriaItemDriver(null, null, null, null, null, null, null, null);
        $dados['listaCategoriaItemDriver'] = $listaCategoriaItemDriver;

        $this->view('categoriaDriver/lista', $dados);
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
                "descricao" => "Preencha o campo nome",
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
            $db = new categoriaItemDriverModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "descricao" => ($_POST['nome']),
                "cor" => ($_POST['corhex']),
                "status" => 1

            ));

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVA CATEGORIA DRIVER: ' . $_POST['nome']);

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
                "redirecionamento" => false,
                "btnClose" => false
            );

            echo(json_encode($result));
        }
    }

    public function editar()
    {
        $this->VerificaAcao(1);

        $categoriaItemDriver = new categoriaItemDriverModel();
        $listaCategoriaItemDriver = $categoriaItemDriver->consultaCategoriaItemDriver(null, null, null, null, "categoriaItemDrive.codigo = {$this->GetParam("cod")}", null, null, null);
        $dados['listaCategoriaItemDriver'] = $listaCategoriaItemDriver;

        $this->view('categoriaDriver/editar', $dados);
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
                "descricao" => "Preencha o campo nome",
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
            $db = new categoriaItemDriverModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "descricao" => ($_POST['nome']),
                    "cor" => ($_POST['corhex'])
                ),
                "codigo = {$this->getParam("cod")}"
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = "ALTERAÇÃO", $acao = "ALTEROU A CATEGORIA DRIVER: {$this->getParam("cod")}");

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

        $db = new categoriaItemDriverModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status" => $this->getParam('status')
            ),
            "codigo = {$this->getParam("cod")}"
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU A CATEGORIA DRIVER: ' . $this->getParam('cod'));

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
