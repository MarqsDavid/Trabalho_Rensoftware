<?php

//require_once(DIR_APLICACAO."/system/Model.php");
require_once("/var/www/html/system/Model.php");

class webSocketServeHelper
{
    private $_host;
    private $_port;
    private $_socket;
    private $_destino;
    private $_clients;
    private $_clientsToken;
    private $_tipo;
    private $_timeout;
    private $_null = null;

    public function __construct($setHost, $setPort)
    {
        $this->_host = $setHost;
        $this->_port = $setPort;

        $this->_timeout = array('sec' => 1, 'usec' => 500000);
        //Create TCP/IP sream socket
        $this->_socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
        //reuseable port
        socket_set_option($this->_socket, SOL_SOCKET, SO_RCVTIMEO, $this->_timeout);

        //bind socket to specified host
        socket_bind($this->_socket, 0, $this->_port);

        //listen to port
        socket_listen($this->_socket);

        //create & add listning socket to the list
        $this->_clients = array($this->_socket);
    }

    public function start()
    {
        //start endless loop, so that our script doesn't stop
        while (true)
        {
            //manage multipal connections
            $changed = $this->_clients;
            //returns the socket resources in $changed array
            socket_select($changed, $this->_null, $this->_null, $this->_null, 10);
            //check for new socket
            if (in_array($this->_socket, $changed))
            {
                $socket_new = socket_accept($this->_socket); //accpet new socket

                $header = socket_read($socket_new, 1024); //read data sent by the socket

                $this->_clientsToken = $this->urlGetParamete($this->getHeader($header)["GET"]);

                $this->_clients[$this->_clientsToken] = $socket_new; //add socket to client array

                $this->perform_handshaking($header, $socket_new, $this->_host, $this->_port); //perform websocket handshake

                socket_getpeername($socket_new, $ip); //get ip address of connected socket

                $response = $this->mask(
                    json_encode(
                        array(
                            "type" => "system",
                            "desktop" => false,
                            "tokenUsuario" => $this->_clientsToken,
                            "message" => "{$ip} Conectou"
                        ),
                        JSON_UNESCAPED_UNICODE
                    )
                );

                if ($this->_clientsToken != -1)
                {
                    $this->send(1, $response, null);
                }

                //make room for new socket
                $found_socket = array_search($this->_socket, $changed);
                unset($changed[$found_socket]);

                echo "{$ip}:{$this->_port} Conectou\r\n";
            }


            foreach ($changed as $changed_socket)
            {
                while (socket_recv($changed_socket, $buf, 1024, 0) >= 1)
                {
                    $received_text = $this->unmask($buf);
                    $tst_msg = json_decode($received_text, true);

                    $response = json_encode($tst_msg, JSON_UNESCAPED_UNICODE);

                    echo "{$response}\r\n";

                    if ($response != null)
                    {
                        if ($tst_msg['destino'] != "")
                        {
                            $this->_destino = $tst_msg['destino'];
                            $this->_tipo = 2;
                        }
                        else
                        {
                            $this->_destino = null;
                            $this->_tipo = 1;
                        }

                        $this->send(2, $this->mask($response), $this->_destino);
                    }

                    break 2;
                }

                $bufR = @socket_read($changed_socket, 1024, PHP_NORMAL_READ);
                if ($bufR === false)
                {
                    $found_socket = array_search($changed_socket, $this->_clients);
                    unset($this->_clients[$found_socket]);
                    $response = $this->mask(
                        json_encode(
                            array(
                                "type" => "system",
                                "desktop" => false,
                                "tokenUsuario" => $this->_clientsToken,
                                "message" => "{$ip} desconectou"
                            ),
                            JSON_UNESCAPED_UNICODE
                        )
                    );

                    if ($this->_clientsToken != -1)
                    {
                        $this->send(1, $response, null);
                    }


                    echo "{$ip}:{$this->_port} desconectou\r\n";
                }
            }
        }

        // close the listening socket
        socket_close($this->_socket);
    }

    private function send($tipo, $data, $destino)
    {
        if ($tipo == 1)
        {
            if ($this->_clients)
            {
                foreach ($this->_clients as $changed_socket)
                {
                    @socket_write($changed_socket, $data, strlen($data));
                }
            }
        }
        elseif ($tipo == 2)
        {
            if ($destino)
            {
                foreach ($destino as $valDestino)
                {
                    if ($valDestino[0])
                    {
                        @socket_write($this->_clients[$valDestino[0]], $data, strlen($data));
                    }
                }
            }
            else
            {
                foreach ($this->_clients as $changed_socket)
                {
                    @socket_write($changed_socket, $data, strlen($data));
                }
            }
        }
        elseif ($tipo == 3)
        {
        }

        return true;
    }

    private function unmask($text)
    {
        $length = ord($text[1]) & 127;
        if ($length == 126)
        {
            $masks = substr($text, 4, 4);
            $data = substr($text, 8);
        }
        elseif ($length == 127)
        {
            $masks = substr($text, 10, 4);
            $data = substr($text, 14);
        }
        else
        {
            $masks = substr($text, 2, 4);
            $data = substr($text, 6);
        }
        $text = "";
        for ($i = 0; $i < strlen($data); ++$i)
        {
            $text .= $data[$i] ^ $masks[$i % 4];
        }
        return $text;
    }

    private function mask($text)
    {
        $b1 = 0x80 | (0x1 & 0x0f);
        $length = strlen($text);

        if ($length <= 125)
        {
            $header = pack('CC', $b1, $length);
        }
        elseif ($length > 125 && $length < 65536)
        {
            $header = pack('CCn', $b1, 126, $length);
        }
        elseif ($length >= 65536)
        {
            $header = pack('CCNN', $b1, 127, $length);
        }
        return $header . $text;
    }

    private function perform_handshaking($receved_header, $client_conn, $hostH, $portH)
    {
        $headersSec = $this->getHeader($receved_header);

        $secKey = $headersSec['Sec-WebSocket-Key'];
        $secAccept = base64_encode(pack('H*', sha1($secKey . '258EAFA5-E914-47DA-95CA-C5AB0DC85B11')));

        //hand shaking header
        $upgrade = "HTTP/1.1 101 Switching Protocols\r\n";
        $upgrade .= "Upgrade: Websocket\r\n";
        $upgrade .= "Connection: Upgrade\r\n";
        $upgrade .= "WebSocket-Origin: {$hostH}\r\n";
        $upgrade .= "WebSocket-Location: ws://{$hostH}:{$portH}\r\n";
        $upgrade .= "Sec-WebSocket-Accept: $secAccept\r\n\r\n";
        socket_write($client_conn, $upgrade, strlen($upgrade));
    }

    private function getHeader($headerH)
    {
        $headers = array();
        $lines = preg_split("/\r\n/", $headerH);
        foreach ($lines as $line)
        {
            $line = chop($line);
            if (preg_match('/\A(\S+) (.*)\z/', $line, $matches))
            {
                $headers[str_replace(":", "", $matches[1])] = $matches[2];
            }
        }

        return $headers;
    }

    private function urlGetParamete($urlH)
    {
        $array = explode('/', str_replace("HTTP", "", $urlH));

        unset($array[1], $array[2], $array[3]);

        $arrayF = array_filter($array);

        array_shift($arrayF);

        array_pop($arrayF);

        $arrayR = str_replace(" ", "", $arrayF[0]);

        return $arrayR;
    }

    private function isJSON($string)
    {
        return is_string($string) && is_object(json_decode($string)) && (json_last_error() == JSON_ERROR_NONE) ? true : false;
    }
}

//* Start Websocket
$confSocket = model::configuracao()['webSocket'];
$wS = new webSocketServeHelper($confSocket["socketHostCliente"], $confSocket["portaNotificacao"]);
$wS->start();
