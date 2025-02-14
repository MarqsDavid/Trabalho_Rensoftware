<?php
include('lib/nusoap.php');

// Define path to server application
$serverpath ='http://200.241.237.190:19999/RenWebServiceSendSMS.asmx?WSDL';


// Create client object
$SOAPClient =  new soapclient($serverpath);
/***************************************************/

$SOAPACTION  = "http://tempuri.org/EnviarSMS";
$BODY='<soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
  <soap:Header>
    <AutenticationSoapHeader xmlns="http://tempuri.org/">
      <Key>ZDNKU2JtRnVjRk5LYm14dVl6SjBObVZYT1ZwS2JYUnhTbTVXTm1SSGRIcGlNM2g1WkZoNE1HRXpiSEpUYVZweVpVZGtPV1Z0ZURGbFdGSnlWMEU5UFE9PQ==</Key>
    </AutenticationSoapHeader>
  </soap:Header>
  <soap:Body>
    <EnviarSMS xmlns="http://tempuri.org/">
      <NomeDestinatario>jornilson</NomeDestinatario>
      <Mensagem>teste sms</Mensagem>
      <NumDestinatario>6392098019</NumDestinatario>
    </EnviarSMS>
  </soap:Body>
</soap:Envelope>';

 $SOAPMESSAGE =  $SOAPClient->EnviarSMS($BODY,$HEADER,array(),'document', 'literal');
 $RESULT = $SOAPClient->EnviarSMS($SOAPMESSAGE, $SOAPACTION);
 print_r($RESULT);
 

echo '<h2>Request</h2><pre>' . htmlspecialchars($SOAPClient->request, ENT_QUOTES) . '</pre>';
echo '<h2>Response</h2><pre>' . htmlspecialchars($SOAPClient->response, ENT_QUOTES) . '</pre>';
echo '<h2>Debug</h2><pre>' . htmlspecialchars($SOAPClient->debug_str, ENT_QUOTES) . '</pre>';
?>