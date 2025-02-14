<?php 

class apiWhatsappHelp {


  /**
   * Envia uma mensagem via API para o n mero espec fico API renotifica.
   *
   * @param string $numero N mero do destinat rio no formato internacional (ex: 55 11 98400-1234).
   * @param string $texto  Texto da mensagem a ser enviada.
   *
   * @return string Mensagem de resultado da opera o (sucesso ou erro).
   */
  function enviarMensagemAPI($numero, $texto) {
    $configAPI = model::configuracao();
    $url = $configAPI["notificaAPIwhats"]["url"];
    
    $data = [
        "number" => $numero,
        "text" => $texto
        
    ];
    
    $options = [
        "http" => [
            "header"  => "Content-type: application/json",
            "method"  => "POST",
            "content" => json_encode($data)
        ]
    ];
    
    $context = stream_context_create($options);
    $resultado = file_get_contents($url, false, $context);

    if ($resultado !== false) {
        return "Mensagem enviada com sucesso!";
    } else {
        return "Erro ao enviar a mensagem.";
    }
}


/**
 * Sends a WhatsApp image message using the specified API Scorpions.
 *
 * @param string $numero The recipient's phone number in international format (e.g., 5511984001234).
 * @param string $caminhoImagem The file path of the image to be sent.
 * @param string $cnpjCpf The CNPJ or CPF associated with the request (not currently used in the function).
 *
 * @return string The response from the API after attempting to send the message.
 */
function sendWAImg($numero, $caminhoImagem){ 
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://api.scorpionsconnect.com.br/api/messages/send',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_SSL_VERIFYPEER => false, // Verifica o certificado SSL
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
            'number' => $numero,
            'medias' => new CURLFILE($caminhoImagem),
            'openTicket' => '0',
            'queueId' => '0'
        ),
        CURLOPT_HTTPHEADER => array(
            'Content-Type: multipart/form-data',
            'Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJvcmdhbml6YXRpb25JZCI6IjgzODhmNWIxLWJlMjAtNDg0YS04NzIyLTk0MWVjYzQ4ZmUzYyIsImlhdCI6MTcxMzM3NDQ1MSwiZXhwIjo0ODY3Mzc0NDUxfQ.Fm-9hAfFVVemr4v65svQP0lXaVMHtdz6KYyTfqDljdo'
        ),
    ));

    $response = curl_exec($curl);

    if (curl_errno($curl)) {
        echo 'Erro: ' . curl_error($curl);
    }

    curl_close($curl);
    return $response;
}



/**
 * Envia uma mensagem de texto pelo WhatsApp via API Scorpions.
 *
 * @param string $numero O número do destinatário, incluindo o DDD.
 * @param string $texto O conteúdo da mensagem a ser enviada.
 *
 * @return string A resposta da API após tentar enviar a mensagem.
 */
function sendWATexto($numero, $texto)
    {

        // Verifica se os parâmetros não estão vazios
        if (empty($numero) || empty($texto)) {
            return "Número de telefone ou mensagem vazios.";
        }

        //$openTicket = "1";
        //$queueId = "1";

        $curl = curl_init();

        // Configurações do cURL
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.scorpionsconnect.com.br/api/messages/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false, // Verifica o certificado SSL
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode(array(
                "number" => $numero,
                "openTicket" => "0",
                "queueId" => "0",
                "body" => $texto
            )),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJvcmdhbml6YXRpb25JZCI6IjgzODhmNWIxLWJlMjAtNDg0YS04NzIyLTk0MWVjYzQ4ZmUzYyIsImlhdCI6MTcxMzM3NDQ1MSwiZXhwIjo0ODY3Mzc0NDUxfQ.Fm-9hAfFVVemr4v65svQP0lXaVMHtdz6KYyTfqDljdo'
            ),
        ));

        // Executa a requisição cURL
        $response = curl_exec($curl);
        // Fecha a conexão cURL
        curl_close($curl);
        // Retorna a resposta
        return $response;

    }


/**
 * Baixa uma imagem da internet e salva em um local especificado.
 *
 * @param string $url A URL da imagem a ser baixada.
 * @param string $destino O caminho e nome do arquivo onde a imagem será salva.
 *
 * @return bool True se a imagem foi baixada e salva com sucesso, caso contrário, false.
 */
    function baixarImagem($url , $nomeImagem) {

        $diretorioRaiz = $_SERVER['DOCUMENT_ROOT'].'public/whatsapp';
        $destionaLocal = $diretorioRaiz."/".$nomeImagem;


        if (!is_dir($diretorioRaiz)) {
            mkdir($diretorioRaiz, 777, true); // Cria o subdiretório
        }

        // Verifica se o diretório é gravável
        if (is_writable($diretorioRaiz)) {
            // Verifica se a URL é válida
            if (filter_var($url, FILTER_VALIDATE_URL) === false) {
                return false;
            }
            // Obtém o conteúdo da imagem
            $imagem = file_get_contents($url);
            // Verifica se a imagem foi obtida com sucesso
            if ($imagem === false) {
                return false;
            }
            // Salva a imagem na pasta pública
            $resultado = file_put_contents($destionaLocal, $imagem);
    
            // Retorna true se a imagem foi salva com sucesso, caso contrário, false
            return $resultado !== false;
        }

        
    }
}

?>