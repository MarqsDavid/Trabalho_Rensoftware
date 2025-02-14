<?php

class ticket extends Controller
{

  public function index_action()
  {

    $this->VerificaAcao(1);

    $userCodigo = $this->auth->userData('codigo_funcionario');

    // verifica se o usuario logado tem ticket com seu nome 
    $dataTicket = new ticketModel();
    $whereClause = "codigo_usuario = $userCodigo";


    $ordenar = "ticketAtendimento.statusTicket , ticketAtendimento.dataCadastro DESC";

    $dados['lista'] = $dataTicket->readPaginate(null, null, null, null, $whereClause, null, $ordenar, 25);
    $this->view('ticket/index', $dados);
  }


  public function gravar()
  {

    $this->VerificaAcao(1);

    $camposObrigatorios = ['assunto' => 'Assunto',];
    $validacao = retornoProcessoHelper::validaCampoVazio($camposObrigatorios);


    if ($validacao) {

      $userCodigo = $this->auth->userData('codigo_funcionario');
      $usuario = new usuarioModel();
      $listaUsuario = $usuario->consultaUsuario(null, null, null, null, 'funcionario.codigo=' . $userCodigo . ' AND usuario.status != 2', null, null, 1);
      $nomeUsuario = $listaUsuario[0]['nomefuncionario'];
      // Obtém a data e hora atuais
      $dataHoraAtual = date('Y-m-d H:i:s');
      // Gera um número de protocolo único com base na data e hora atual
      $protocolo = str_replace([' ', ':', '-'], '', $dataHoraAtual);

      $ticketAtendimentoModel = new ticketModel();
      $ticketAtendimentoModel->insert(null, array(
        "assunto" => ($_POST['assunto']),
        "codigo_usuario" => $userCodigo,
        "protocolo" => $protocolo,
        "statusTicket" => 1,
        "tipo" => ($_POST['tipo']),
        "prioridade" => ($_POST['prioridade']),
        "informacao" => ($_POST['informacao']),
        "usuario" => $nomeUsuario,
        "dataCadastro" => $this->DataHora()
      ));


      $data = new DateTime($this->DataHora());
      $dataFormatada = $data->format('d/m/Y H:i:s');



      $contatosNotificacoes = new contatoNotificacaoWhatsAppModel();

      $where = "FIND_IN_SET('ticket',tipoNotificacao)";
      $contatosNotificacoes = $contatosNotificacoes->getContatoNotificacao(null, null, null, null, $where, null, null, null);
      $sendWA = new apiWhatsappHelp();
      if($contatosNotificacoes > 0){
        $text = "*Protocolo:* " . $protocolo . "\n" . "*Assunto:* " . $_POST['assunto'] . "\n" . "*Solicitante:* " . $nomeUsuario . "\n" . "*Data Abertura:* " . $dataFormatada;
        foreach ($contatosNotificacoes as $contato) {

          $numero = $contato['numeroWhatsApp'];
          $sendWA->enviarMensagemAPI($numero, $text);
        }

      }

      $result = array(
        "tipo" => 1,
        "modal" => true,
        "titulo" => "Alerta",
        "descricao" => "Cadastro efetuada com sucesso!",
        "desktop" => false,
        "tipoMsg" => "success",
        "ocultarAuto" => true,
        "tempoDuracao" => 5000,
        "redirecionamento" => null,
        "btnClose" => null,
        "irPara" => "/ticket/index/" . date('Y') . "/179"
      );

      $this->setAlertMsg($result);
      echo (json_encode($result));
    }
  }
}
