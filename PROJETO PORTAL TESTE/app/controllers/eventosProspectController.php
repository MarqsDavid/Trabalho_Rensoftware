<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class eventosProspect extends Controller
{
    public function index_Action()
    {
        $statusProspect = new statusProspectModel();
        $listaStatus = $statusProspect->consultaStatus(null, null, null, null, 'statusProspect.codigo > 1', 'and statusProspect.codigo < 4', null, null);
        $dados['listaStatus'] = $listaStatus;

        $whereEventos = 'eventoProspect.codigo_prospect =' . $this->getParam('cod');

        if ($this->authUserData('codigoEntidade') == 1)
        {
            $validaCamposVazios = $this->ValidacaoDadosProspect(false);
            $_SESSION['camposVaziosValidacaoMatriz'] = $validaCamposVazios;
        }

        if ($this->getParam('pedido'))
        {
            $codPedido = ' and eventoProspect.codigo_pedido =' . $this->getParam('pedido');
        }

        $eventos = new eventosProspectModel();
        $listaEventos = $eventos->consultaEventos(null, null, null, null, $whereEventos, $codPedido, 'data_cad DESC', null);
        $dados['listaEventos'] = $this->queryUnique($listaEventos, 'codigo');

        $listaEventoPedidoFp = $eventos->consultaEventosPedido(null, null, null, null, 'eventoProspect.codigo_prospect =' . $this->getParam('cod') . ' and pedido.codigo =' . $this->getParam('pedido'), null, null, 1);
        $dados['listaEventoPedidoFp'] = $listaEventoPedidoFp;

        $listaUsuarioEvento = $eventos->usuarioEvento(null, null, null, null, 'eventoProspect.codigo_pedido =' . $this->getParam('pedido'), null, 'eventoProspect.codigo DESC', null);
        $dados['listaUsuarioEvento'] = $listaUsuarioEvento;

        $proposta = new propostaModel();
        $listaProposta = $proposta->consultaProposta(null, null, null, null, 'prospect.codigo =' . $this->getParam('cod') . ' and pedido.codigo =' . $this->getParam('pedido'), null, 'pedido.codigo DESC', null);
        $dados['listaProposta'] = $listaProposta;

        $listaVariasPropostas = $proposta->consultaProposta(null, null, null, null, 'prospect.codigo =' . $this->getParam('cod'), null, 'pedido.codigo DESC', null);
        $dados['listaVariasProposta'] = $this->queryUnique($listaVariasPropostas, 'codigo');

        $prospectStepWizard = new prospectModel();
        $listaProspectStepWizard = $prospectStepWizard->consultaProspectStepWizard(null, null, null, null, 'prospect.codigo =' . $this->getParam('cod'), ' and pedido.codigo =' . $this->getParam('pedido'), null, null);
        $dados['listaProspectStepWizard'] = $listaProspectStepWizard;

        $this->view('eventosProspect', $dados);
    }

    public function novoEvento()
    {
        $this->VerificaAcao(2);

        if ($this->authUserData('codigoEntidade') == 1)
        {
            $this->ValidacaoDadosProspect();
        }

        if ($_SESSION['userData']['codigo'] != $this->getParam('user') && $this->VerificaAction(27) == false)
        {
            echo "/Usuário não tem permissão para criar evento nesse prospect!";
            exit;
        }

        if ($_POST['titulo'] == "")
        {
            echo "/O título está vazio!";
            exit;
        }

        if (isset($_POST['motivos']) && $_POST['motivos'] == 0)
        {
            echo "/Selecione o motivo do fechamento!";
            exit;
        }

        if ($_POST['status'] == 5 && $_POST['data'] == "" || $_POST['status'] == 6 && $_POST['data'] == "")
        {
            echo "/Favor informe a data do fechamento";
            exit;
        }
        else
        {
            if ($_POST['hora'] == "")
            {
                $horaPrevista = $this->horaAtual();
            }
            else
            {
                $horaPrevista = $_POST['hora'];
            }

            $db = new eventosProspectModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                "codigo_usuario" => $_SESSION['userData']['codigo'],
                "codigo_prospect" => $this->getParam('cod'),
                "codigo_pedido" => $this->getParam('pedido'),
                "titulo" => ($_POST['titulo']),
                "descricao" => ($_POST['descricao']),
                "codigo_status" => ($_POST['status']),
                "data_prevista" => $this->converteData->ConvDate($_POST['data']),
                "hora_prevista" => $horaPrevista,
                "tipo_evento" => 0,
                "status" => 1
            ));


            if ($this->comparaData(substr($this->horaAtual(), 0, -3), $_POST['data']) == true)
            {
                $db = new agendaCompromissoModel();
                $db->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "codigo_usuario" => $this->auth->userData('codigo'),
                    "codigo_entidade" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                    "tipo_entidade" => $_SESSION['userData']['tipo_entidade'],
                    "titulo" => ($_POST['titulo']),
                    "descricao" => strip_tags($_POST['descricao']),
                    "data_prevista" => $this->converteData->ConvDate($_POST['data']),
                    "hora_prevista" => $horaPrevista,
                    "status" => 1
                ));
            }

            if ($_POST['motivos'])
            {
                $motivoFechamento = $_POST['motivos'];
            }
            else
            {
                $motivoFechamento = "";
            }

            $db = new prospectModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_status" => ($_POST['status']),
                    "codigo_motivo_fechamento" => $motivoFechamento
                ),
                "codigo=" . $this->getParam('cod')
            );


            if (isset($_POST['codigoPedido']))
            {
                //if($_POST['status'] == 5 || $_POST['status'] == 6){

                $db = new pedidoModel();
                $db->update(
                    null,
                    array(
                        "data_alt" => $this->DataHora(),
                        "codigo_status" => ($_POST['status'])
                    ),
                    "codigo = {$_POST['codigoPedido']}"
                );

                // }
            }

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO EVENTO: ' . $_POST['titulo']);

            echo "!1/Cadastro efetuada com sucesso!";
        }
    }

    public function alterar()
    {
        if ($this->VerificaAcao(3) == true)
        {
            if ($_POST['titulo'] == "" || $_POST['descricao'] == "")
            {
                header("Location: /eventosProspect/index/" . date('Y') . "/21/ac/2/msg/Preencha todos os campos!/status/0");
                exit;
            }
            else
            {
                $db = new eventosProspectModel();
                $db->update(
                    null,
                    array(
                        "data_alt" => $this->DataHora(),
                        "titulo" => ($_POST['titulo']),
                        "descricao" => ($_POST['descricao'])
                    ),
                    "codigo=" . $this->getParam('cod')
                );

                $logs = new logsAplicacaoHelper();
                $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O EVENTO DO PROSPECT: ' . $this->getParam('cod'));
                header("Location: /eventosProspect/index/" . date('Y') . "/21/cod/" . $this->getParam('codProspect') . "/ac/3/msg/Alteração efetuada com sucesso!/status/1");
            }
        }
    }

    private function ValidacaoDadosProspect($returnMsg = true)
    {
        $conversor = new conversaoHelper();

        $prospectModel = new prospectModel();
        $validaProspect = $prospectModel->ConsultaProspectValidacaoCampos($this->getParam('cod'), $this->getParam('pedido'))[0];

        $msgRetorno = "/Correções necessárias no registro do prospect";
        $ret = '';
        $camposVazios = [];

        if (empty($validaProspect['cnpj_cpf']))
        {
            $msgRetorno .= "/O CNPJ ou CPF do prospect não foi informado";
            $ret = '/a';
            array_push($camposVazios, 'cnpj_cpf');
        }

        if (strtotime($validaProspect['data_previsao_fechamento']) < 1)
        {
            $msgRetorno .= "/A data prevista para fechamento não foi informada";
            $ret = '/b';
            array_push($camposVazios, 'data_previsao_fechamento');
        }

        if ($conversor->Moeda($validaProspect['valor_previsto']) < 1)
        {
            $msgRetorno .= "/O valor previsto não foi informado";
            $ret = '/c';
            array_push($camposVazios, 'valor_previsto');
        }

        if (!$returnMsg)
        {
            return $camposVazios;
        }

        if (!empty($ret))
        {
            echo "!carrinho/{$msgRetorno}/content/{$ret}";
            exit;
        }
    }
}
