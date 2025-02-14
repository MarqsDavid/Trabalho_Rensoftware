<?php

class tipoAdendo extends Controller
{
    public function index_Action()
    {
        $tipoAdendo = new tipoAdendoModel();
        $listaTipoAdendo = $tipoAdendo->consultaTipoAdendo(null, null, null, null, 'status != 2', null, null, null);
        $dados['listaTipoAdendo'] = $listaTipoAdendo;

        $this->view('adendo/listaTipoAdendo', $dados);
    }

    public function gravar()
    {
        $this->VerificaAcao(2);

        if ($_POST['descricao'] == "")
        {
            echo "/Preencha o campo descrição!";
            exit;
        }
        else
        {
            $db = new tipoAdendoModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "descricao" => strip_tags($_POST['descricao']),
                "status" => $_POST['status']
            ));
            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO TIPO DE ADENDO: ' . $_POST['descricao']);

            $referer = getallheaders()['Referer'];
            $result = array(
                "tipo" => 1,
                "modal" => false,
                "titulo" => "Concluído",
                "descricao" => "Cadastro realizado com sucesso!",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => "",
                "btnClose" => true,
                "irPara" => $referer
            );

            $this->setAlertMsg($result);
            echo(json_encode($result));
        }
    }

    public function alterar()
    {
        $this->VerificaAcao(3);

        if ($_POST['descricao'] == "")
        {
            echo "/Preencha o campo descrição!";
            exit;
        }
        else
        {
            $db = new tipoAdendoModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "descricao" => $_POST['descricao'],
                    "status" => $_POST['status']
                ),
                "codigo = " . $this->getParam('codigo')
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O TIPO DE ADENDO: ' . $_POST['descricao']);

            $referer = getallheaders()['Referer'];
            $result = array(
                "tipo" => 1,
                "modal" => false,
                "titulo" => "Concluído",
                "descricao" => "Atualizado com sucesso!",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => "",
                "btnClose" => true,
                "irPara" => $referer
            );

            $this->setAlertMsg($result);
            echo(json_encode($result));
        }
    }

    public function excluir()
    {
        $this->VerificaAcao(4);

        $adendo = new adendoModel();
        $listaAdendo = $adendo->consultaAdendo(null, null, null, null, 'adendo.codigo_tipo_adendo = ' . $_POST['filtro'], null, null, null);

        if (count($listaAdendo) >= 1)
        {
            $result = array(
                "tipo" => 1,
                "modal" => false,
                "titulo" => "Alerta",
                "descricao" => "Tipo de adendo vinculado, não é permitido exluir!",
                "desktop" => false,
                "tipoMsg" => "",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => false,
                "irPara" => null
            );

            $this->setAlertMsg($result);
            echo(json_encode($result));
        }
        else
        {
            $db = new tipoAdendoModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "status" => 2
                ),
                "codigo=" . $_POST['filtro']
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'EXCLUSÃO', $acao = 'EXCLUIU O TIPO DE ADENDO: ' . $_POST['filtro']);

            $referer = getallheaders()['Referer'];
            $result = array(
                "tipo" => 1,
                "modal" => false,
                "titulo" => "Concluído",
                "descricao" => "Excluído com sucesso!",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => "",
                "btnClose" => true,
                "irPara" => $referer
            );

            $this->setAlertMsg($result);
            echo(json_encode($result));
        }
    }
}
