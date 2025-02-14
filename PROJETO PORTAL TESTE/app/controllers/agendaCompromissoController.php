<?php

class agendaCompromisso extends Controller
{
    public function index_Action()
    {
        $this->VerificaAcao(1);

        $this->view('calendario');
    }

    public function agendamento()
    {
        $this->VerificaAcao(1);

        $codigoUsuario = $this->auth->userData('codigo');
        $tipoUsuario = $_SESSION['userData']['tipo_usuario'];
        $tipoEntidade = $_SESSION['dataEntidade'][0]['tipo_entidade'];
        $codigoEntidade = $_SESSION['dataEntidade'][0]['codigoEntidade'];

        //se o usuário for do tipo MASTER visualiza tudo.
        if ($tipoUsuario <= 2)
        {
            $condicaoEntidade = null;
            $codigoUsuario = null;
        }
        //se o usuário for do tipo MASTER REPRESENTANTE, MASTER CLIENTE, MASTER CONTADOR ou MASTER PARCEIRO visualiza todos os agendamentos de sua entidade.
        elseif ($tipoUsuario > 2 && $tipoUsuario < 7)
        {
            $condicaoEntidade = ' and agendaCompromisso.codigo_entidade =' . $codigoEntidade . ' and agendaCompromisso.tipo_entidade =' . $tipoEntidade;
        }
        else
        {
            $condicaoEntidade = ' and agendaCompromisso.codigo_entidade =' . $codigoEntidade . ' and agendaCompromisso.tipo_entidade =' . $tipoEntidade . ' and agendaCompromisso.codigo_usuario =' . $codigoUsuario;
        }

        $condicional = 'agendaCompromisso.status != 3' . $condicaoEntidade;

        $agendaCompromisso = new agendaCompromissoModel();
        $listaAgendaCompromisso = $agendaCompromisso->consultaagendaCompromisso(null, null, null, null, $condicional, null, 'codigo DESC', null);
        $dados['listaAgendaCompromisso'] = $listaAgendaCompromisso;

        $this->view('dataAgendaCompromisso', $dados);
    }

    public function gravar()
    {
        $this->VerificaAcao(2);

        if ($_POST['titulo'] == "" || $_POST['data'] == "" || $_POST['hora'] == "")
        {
            echo "/Todos os campos são de preenchimento obrigatório!";
            exit;
        }

        $dataAgendamento = $this->converteData->ConvDate($_POST['data']);
        $dataAtual = substr($this->DataHoraAgenda(), 0, -6);
        if ($dataAgendamento < $dataAtual)
        {
            echo "/Data não permitida!";
            exit;
        }
        else
        {
            $codigoEntidade = $_SESSION['dataEntidade'][0]['codigoEntidade'];
            $tipo_entidade = $_SESSION['dataEntidade'][0]['tipo_entidade'];

            $db = new agendaCompromissoModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_usuario" => $this->auth->userData('codigo'),
                "codigo_entidade" => $codigoEntidade,
                "tipo_entidade" => $tipo_entidade,
                "titulo" => ($_POST['titulo']),
                "descricao" => strip_tags($_POST['descricao']),
                "data_prevista" => $this->converteData->ConvDate($_POST['data']),
                "hora_prevista" => ($_POST['hora']),
                "status" => 1
            ));
            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO AGENDAMENTO: ' . $_POST['titulo']);

            echo "!1/Cadastro efetuado com sucesso!";
        }
    }

    public function editar()
    {
        $this->VerificaAcao(1);

        $agendaCompromisso = new agendaCompromissoModel();
        $listaAgendaCompromisso = $agendaCompromisso->consultaAgendaCompromisso(null, null, null, null, 'agendaCompromisso.codigo =' . $this->GetParam('cod'), null, null, null);
        $dados['listaAgendaCompromissoAlt'] = $listaAgendaCompromisso;

        $this->view('agendaCompromissoAlt', $dados);
    }

    public function alterar()
    {
        $this->VerificaAcao(3);

        if ($_POST['titulo'] == "" || $_POST['data'] == "" || $_POST['hora'] == "")
        {
            echo "/Todos os campos são de preenchimento obrigatório!";
            exit;
        }

        $dataAgendamento = $this->converteData->ConvDate($_POST['data']);
        $dataAtual = substr($this->DataHoraAgenda(), 0, -6);
        if ($dataAgendamento < $dataAtual)
        {
            echo "/Data não permitida!";
            exit;
        }
        else
        {
            $db = new agendaCompromissoModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "titulo" => ($_POST['titulo']),
                    "descricao" => strip_tags($_POST['descricao']),
                    "data_prevista" => $this->converteData->ConvDate($_POST['data']),
                    "hora_prevista" => ($_POST['hora'])
                ),
                "codigo=" . $this->getParam('cod')
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O AGENDAMENTO CÓDIGO: ' . $this->getParam('cod'));

            echo "!2/Alteração efetuada com sucesso!";
        }
    }

    public function concluir()
    {
        $this->VerificaAcao(3);

        $db = new agendaCompromissoModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "descricao" => strip_tags($_POST['cdescricao']),
                "data_conclusao" => $this->DataHora(),
                "status" => 2
            ),
            "codigo=" . $this->getParam('cod')
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'CONCLUIU O AGENDAMENTO CÓDIGO: ' . $this->getParam('cod'));

        echo "!2/Agendamento concluído com sucesso!";
    }

    public function excluir()
    {
        $this->VerificaAcao(4);

        $db = new agendaCompromissoModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status" => 3
            ),
            "codigo=" . $this->getParam('cod')
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'EXCLUSSÃO', $acao = 'EXCLUIU AGENDAMENTO CÓDIGO: ' . $this->getParam('cod'));

        echo "!3/Exclusão efetuada com sucesso!";
    }
}
