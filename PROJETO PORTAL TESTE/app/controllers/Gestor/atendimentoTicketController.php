<?php 
class atendimentoTicket extends Controller {

public function index_action() {

$filtroTicket = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
  $atendimentoTicketModel = new ticketModel();

   // Inicializa a lista de atendimentos
   $dados['listaAtendimento'] = [];
   $wherePadrao = "";

   $dados['contagemAguardando'] = $atendimentoTicketModel->countTicketsByStatus(null, null, null, null, $wherePadrao, null, null, null, 1);
   $dados['contagemTriagem'] = $atendimentoTicketModel->countTicketsByStatus(null, null, null, null, $wherePadrao, null, null, null , 2);
   $dados['contagemAndamento'] = $atendimentoTicketModel->countTicketsByStatus(null, null, null, null, $wherePadrao, null, null, null , 3);
   $dados['contagemConcluido'] = $atendimentoTicketModel->countTicketsByStatus(null, null, null, null, $wherePadrao, null, null, null , 4);
   $dados['contagemCancelado'] = $atendimentoTicketModel->countTicketsByStatus(null, null, null, null, $wherePadrao, null, null, null , 5);
  
   // Verifica se há filtros na URL
  if (!empty($filtroTicket)) {
    $conversao = new conversaoHelper();
    // Converte as datas para o formato americano, se fornecidas; caso contrário, usa a data atual
    $dataInicial = ($filtroTicket['dataInicial']) ? $conversao->convDataAmericano($filtroTicket['dataInicial']) : date('Y-m-d');
    $dataFinal = ($filtroTicket['dataFinal']) ? $conversao->convDataAmericano($filtroTicket['dataFinal']) : date('Y-m-d');
    
    // Inicializa a condição WHERE com o statusTicket da consulta
    $wherePadrao = 'statusTicket =' . $filtroTicket['situacao'];

    // Tratamento do nome do usuário para pesquisa
    $filtroTicketUsuarioNome = trim($filtroTicket['nome'], " '");
    
    // Verifica o valor de 'situacao' para adicionar condições ao WHERE
    if ($filtroTicket['situacao'] >= 1 && $filtroTicket['situacao'] <= 5) {
        // Adiciona condições relacionadas à data de cadastro e ao nome do usuário se fornecido
        if ($filtroTicketUsuarioNome != '') {
            $wherePadrao .= " AND DATE(dataCadastro) BETWEEN '{$dataInicial}' AND '{$dataFinal}' AND usuario LIKE '%" . $filtroTicketUsuarioNome . "%'";
        }
        $wherePadrao .= " AND DATE(dataCadastro) BETWEEN '{$dataInicial}' AND '{$dataFinal}'";
    }
  }else {
    // Define uma condição padrão caso não haja filtros na URL
    $wherePadrao = "statusTicket = 1";
  }

$dados['listaAtendimento'] = $atendimentoTicketModel->consultaAtendimentoAll(null, null, null, null,$wherePadrao, null, "ticketAtendimento.codigo DESC", 25);

$this->view('Gestor/atendimentoTicket/index', $dados );

}

public function novo()
{
    $this->view('Gestor/atendimentoTicket/novo');
}

public function selecionarUsuario(){
      //$codigoPessoa = "codigo = " . $this->GetParam('codigo') . " and tipo = 1";
      $codigoPessoa = "codigo = " . $this->GetParam('codigo');
      $contasPagar = new ticketModel();
      $resultadoView = $contasPagar->getUsuario(null, null, "funcionario", null, $codigoPessoa, null, null, null)[0];
      echo json_encode($resultadoView);
    }

// Funções responsáveis para buscar a lista de pessoas
public function buscarUsuarioFunction()
{   
    $codigoPessoa = "tipo_pessoa = 0 AND status = 1";
    $codigoPessoa .= " AND nome LIKE '%" . $_POST['codigoParametro'] . "%'";
    $contasPagar = new ticketModel();
    $resultadoView = $contasPagar->getUsuario(null, null, "funcionario", null, $codigoPessoa, null, null, null);
    echo json_encode($resultadoView);
}

// FIM - Funções responsáveis para buscar a lista de pessoas

public function cadastrar(){

  $this->VerificaAcao(1);
  $gestorsession = new GestorSession();
  
  if (empty($_POST['assunto']))
    {
        echo $gestorsession->toastErro("Atenção", "O campo Assunto está vazio", 4000)->camposErros(['assunto',])->toastShow();
        exit;
    }
  if (empty($_POST['solicitante']))
    {
        echo $gestorsession->toastErro("Atenção", "O campo Solicitante está vazio", 4000)->camposErros(['solicitante',])->toastShow();
        exit;
    }
  
          // Obtém a data e hora atuais
          $dataHoraAtual = date('Y-m-d H:i:s');
          // Gera um número de protocolo único com base na data e hora atual
          $protocolo = str_replace([' ', ':', '-'], '', $dataHoraAtual);
          $dadosForm = [
              "assunto" => ($_POST['assunto']),
              "codigo_usuario" => ($_POST['codigoUsuario']),
              "protocolo" => $protocolo,
              "statusTicket" => 1,
              "tipo" => ($_POST['tipo'] == 0 ? 10 : $_POST['tipo']),
              "prioridade" => ($_POST['prioridade'] == 0 ? 1 : $_POST['prioridade']),
              "informacao" => ($_POST['informacao']),
              "usuario" => ($_POST['solicitante']),
              "dataCadastro" => $this->DataHora()
          ];
          
          try{

            $ticketAtendimentoModel = new ticketModel();
            $ticketAtendimentoModel->insert(null, $dadosForm);

            $url = $this->getEstadoUrl('/atendimentoTicket/index_action');
                      echo $gestorsession->toastSucesso('Sucesso', "Registro atualizado com sucesso!")
                          ->redirect($url)
                          ->toastShow();
          } catch (PDOException $e){
            echo $gestorsession->toastErro('Erro', 'Falha ao atualizar registro.', 4000)->toastShow();
            exit();
          }
}

public function editar(){

  $codigoTicket = $this->descriptografaParametro($this->GetParam('id'));
  $ticketAtendimento = new ticketModel();
  $listarTicket = $ticketAtendimento->dadosEditar(null, null, null, null, 'codigo =' . $codigoTicket, null, null, null);
  $dados['ticketAtendimento'] = $listarTicket[0];
  $this->view('Gestor/atendimentoTicket/atendimentoEditar', $dados);
}

public function ticketAlterar(){
  
  $gestorSession = new GestorSession();
  $codigo = $this->GetParam("codigo");
  $dados = [
    "protocolo" => $_POST["protocolo"],
    "usuario" => $_POST["usuario"],
    "prioridade" => $_POST["prioridade"],
    "assunto" => $_POST["assunto"],
    "statusTicket" => $_POST["statusTicket"],
    "acaoTicket" => $_POST["acaoTicket"],
    "informacao" => $_POST["informacao"],
    "dataAlteracao" => date("Y-m-d H:i:s")

  ];

try{
  $ticketAtendimentoModel = new ticketModel();
  $ticketAtendimentoModel->update(null, $dados, "codigo = {$codigo}");

  $url = $this->getEstadoUrl('/atendimentoTicket/index_action');
            echo $gestorSession->toastSucesso('Sucesso', "Registro atualizado com sucesso!")
                ->redirect($url)
                ->toastShow();
} catch (PDOException $e){
  echo $gestorSession->toastErro('Erro', 'Falha ao atualizar registro.', 4000)->toastShow();
  exit();
}

}

}