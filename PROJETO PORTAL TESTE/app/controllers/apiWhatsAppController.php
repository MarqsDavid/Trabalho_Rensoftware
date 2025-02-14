<?php

//use ClassesWithParents\E;

class apiWhatsApp extends ControllerLogin
{
    public function index_Action()
    {
      header("Location: /apiWhatsApp/novo/solicitar/1");
    }

    // public function novo()
    // {
    //     $this->view('adicionarTelefoneNovo');
    // }

    
    // public function enviarApi(){

    //   $enviar = new apiWhatsappHelp();

    //   $numero = "63991296741"; 

    //   $configAPI = model::configuracao();
    //   //$numero = $configAPI["notificaAPIwhats"]["numero"];

    //   //$numero = "63992690098";

    //   $data = new DateTime();
    //   $dia = $data->format('d/m/Y');
    //   $hora = $data->format('H:i:s');

    //   $msg = "Teste de notificação no dia *" . $dia . "* às *" . $hora . "*";

    //   $enviar->enviar($numero,$msg);

    // }


    public function enviarApi() {

    $enviar = new apiWhatsappHelp();

     //$numeros = ['63992690098',''];

    $numeros = ['63991062395','63992690098','63991296741'];
    //$numeros = ['63991296741'];
   

    //   $configuracao = new contatoNotificacaoWhatsAppModel();
    //   $result = $configuracao->consultaContatosWhats(null,null,null,null,"FIND_IN_SET('apiteste', tipoNotificacao) > 0",null,'codigo desc',25);

    //   $numeros = [];

    //     if ($result) {
    //         foreach ($result as $registroArray) {
    //             foreach ($registroArray as $registro) {
    //                 if (!empty($registro['numeroWhatsApp'])) {
    //                     $numeros[] = $registro['numeroWhatsApp'];
    //                 }
    //             }
    //         }
    //     }
  
      $data = new DateTime();
      $dia = $data->format('d/m/Y');
      $hora = $data->format('H:i:s');
  
      $msg = "Teste de notificação no dia *" . $dia . "* às *" . $hora . "*";
  
      foreach ($numeros as $numero) {
          $enviar->enviarMensagemAPI($numero, $msg);
      }

    }



    function testeapinowhats($numero){


      $horaAtual = (new DateTime())->format('H:i');
      $dataAtual = (new DateTime())->format('d-m-Y');


      header('Content-Type: text/html; charset=utf-8');

      $model = new cadenciaDegustacaoEasyrenModel();
      $leadsClientes = new leadDemostracaoModel();
      $estadoModel = new estadoModel();



      $where = "ambienteCriado = 1 and dataEnvioMensagem != '$dataAtual' and contratoFechado != 1";

      $clientes = $estadoModel->read(null, null, null, null, $where, null, "codigo DESC", 2);

      $cadencia = $model->read(null, null, null, null, "dia > 1", null, null, 31);

      foreach($clientes as $consultar){

        $dataAtual = (new DateTime());

        $dataInicioTeste = new DateTime($consultar['datacad']);
        $intervalo = $dataInicioTeste->diff($dataAtual);
        $diasRestantes = 15 - $intervalo->days;

        $total =  15 - $diasRestantes;
        $totalDias = $total + 1;
        
        // $dia = date('d', strtotime($consultar['datacad']));

        if($totalDias != $consultar['diaCadencia']){

            if($totalDias < 16){

                if ($horaAtual >= '08:00' && $horaAtual < '17:59') {

                    foreach ($cadencia as $registro) {

                    //$cliente = $consultar['nome'];
                    $cliente = "*" . $consultar['nome'] . "*";
                    $textoformatado = str_replace('[Nome do Lead]', $cliente, $registro['texto']);


                    $textoformatadobr =  nl2br(htmlspecialchars($textoformatado)) . "\n";
                        
                        if ($registro['dia'] == $totalDias) {
                            echo "será enviado";
                            echo "<br>";
                            echo "<b>Cliente:</b> ".$consultar['nome']."<br> Dia Lead <b>".$registro['dia']."</b> | Total dias <b>".$totalDias. "</b> | DiaCadencia | <b>".$consultar['diaCadencia']."</b>";
                            echo "<br>";
                            echo $textoformatadobr;
                            echo "<br>";
                            echo "<br>";
                        }

                        // $leadsClientes->update(null,
                        // array("data_update" => $this->DataHora(), "diaCadencia" => ($totalDias),"dataEnvioMensagem" => $this->DataHora()),"codigo='{$consultar['codigo']}'");
                      
                    }
                }// horario para disparo


            }//if todos registros menor do que 15 dias
          
        }//diaCadencia

      }//foreach clientes


  }





function degustacaoAPI() {


    $diretorioRaiz = $_SERVER['DOCUMENT_ROOT'];
    $model = new cadenciaDegustacaoEasyrenModel();

    $sendWAHelper = new apiWhatsappHelp();


    $leadsClientes = new leadDemostracaoModel();

    $horaAtual = (new DateTime())->format('H:i');
    $dataAtual = (new DateTime())->format('d-m-Y');

    $where = "ambienteCriado = 1 and dataEnvioMensagem != '$dataAtual' and contratoFechado != 1";
    $clientes = $leadsClientes->read(null, null, null, null, $where, null, "codigo DESC", 20);


    $cadencia = $model->read(null, null, null, null, null, null, null, 30);
    //$cadencia = $model->read(null, null, null, null, "dia > 1", null, null, 30);


    foreach ($clientes as $consultar) {

        $dataAtual = new DateTime();
        $dataInicioTeste = new DateTime($consultar['datacad']);
        $intervalo = $dataInicioTeste->diff($dataAtual);
        $diasRestantes = 15 - $intervalo->days;
        $total = 15 - $diasRestantes;
        $totalDias = $total + 1;




        if($totalDias != $consultar['diaCadencia']){

            if ($total < 16) {
                if ($horaAtual >= '08:00' && $horaAtual < '17:59') {
                    
                    foreach ($cadencia as $registro) {
                        if ($registro['dia'] == $totalDias) {

                            
                            // if($consultar['diaCadencia'] ==  ''){
                            //     $this->bemvindo($consultar['nome'], $consultar['telefone'],$consultar['codigo']);
                            // }
                           
                            $numero = $consultar['telefone'];
                            $cliente = '*'.$consultar['nome'].'*';
                            $textoformatado = str_replace('[Nome do Lead]', $cliente, $registro['texto']);

                           
                            echo "Cliente: " . $registro['dia'] = $consultar['telefone'] . " Dia Lead " . $registro['dia'];
                            echo "<br>";

                            $nomeImagem = $registro['imagem'];

                            $urlImagem = "https://s3-sa-east-1.amazonaws.com/portal.producao/imgnoticia/".$nomeImagem;
                            $destionaLocal = $diretorioRaiz."public/whatsapp/$nomeImagem";


                            $sendWAHelper->baixarImagem($urlImagem, $nomeImagem);
                            $sendWAHelper->sendWAImg($numero, $destionaLocal);
                            $sendWAHelper->sendWATexto($numero, $textoformatado);


                        }
                        // update na coluna diaCadencia para evitar o envio repetido para o cliente
                        
                        $leadsClientes->update(null,
                        array("data_update" => $this->DataHora(), "diaCadencia" => ($totalDias),"dataEnvioMensagem" => $this->DataHora()),"codigo='{$consultar['codigo']}'");

                    }
                }//horario para disparo
            } // total de dias
        }

    }

    
}



  // function teste

  public function bemvindo($nome,$numero,$codigo)
  {

    $nome = 'Rodrigo';
    $numero = '63991296741';

      $diretorioRaiz = $_SERVER['DOCUMENT_ROOT'];
  
      $gestorsession = new GestorSession();
      $leadDemoModel = new leadDemostracaoModel();
      $apiWhastapp = new apiWhatsappHelp();


          //$this->mensagemCriarLoja($numero, $texto);
  
           //envio de imagem
          $urlImagem = "https://s3-sa-east-1.amazonaws.com/portal.producao/imgnoticia/6bb790.png";
          $nomeImagem = "bemvindo.png";
          $destionaLocal = $diretorioRaiz."public/whatsapp/".$nomeImagem;
          
        //   var_dump($urlImagem);
        //   exit;
  
          $returnDownload = $apiWhastapp->baixarImagem($urlImagem, $nomeImagem);
  
          if($returnDownload !== false){
              $apiWhastapp->sendWAImg($numero, $destionaLocal);
          }
      
          //messagem de boas vindas estatica para clientes
          sleep(10);
          $textoBoasVindas = "E aí, *{$nome}*!\n\n".
          "Bem-vindo ao universo de soluções da Rensoftware! 🎉\n".
          "Estamos empolgados em ter você com a gente na degustação do Easyren.\n\n".
          "Abaixo, você encontrará todas as informações de acesso e contato para suporte, caso precise de qualquer ajuda.\n\n".
          "Vamos juntos transformar a gestão do seu negócio!\n".
          "Abraços, *Equipe Rensoftware*";
          $apiWhastapp->sendWATexto($numero, $textoBoasVindas);
        //   echo $gestorsession->toastSucesso('Sucesso', 'Loja criada com sucesso')->toastShow();
  
      }
  
  
   



function sendJson() {

    $data = new DateTime();

    echo json_encode($data);

}


}
