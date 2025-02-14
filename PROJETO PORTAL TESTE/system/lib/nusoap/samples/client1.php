<?php

require_once('lib/nusoap.php');
// Definição da localização do arquivo WSDL
$wsdl = 'http://200.241.237.190:19999/RenWebServiceSendSMS.asmx?WSDL'; // ex.: http://localhost/imasters/nuSOAP/server2.php?wsdl
// criação de uma instância do cliente
$client = new soapclient($wsdl, true);
// verifica se ocorreu erro na criação do objeto
$err = $client->getError();
if ($err){
  echo "Erro no construtor<pre>".$err."</pre>";
}
// chamada do método SOAP
$result = $client->call('EnviarSMS',array('Jornilson', 'teste', '6392098019')); 
// verifica se ocorreu falha na chamada do método
if ($client->fault){
  echo "Falha<pre>".print_r($result)."</pre>";
}else{
  // verifica se ocorreu erro
  $err = $client->getError();
  if ($err){
    echo "Erro<pre>".$err."</pre>";
  } else{
      print_r($result);
  }//end_else
}//end_else
?>