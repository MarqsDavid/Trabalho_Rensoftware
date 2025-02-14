<?php

require_once(DIR_APLICACAO . "/system/lib/mqtt/phpMQTT.php");

class mqttHelper
{
    public $server = "metainfosuperkwvs.rensoftware.com.br"; // change if necessary 
    public $port = 1883;                                     // change if necessary
    public $username = "rensoagsuninew";                     // set your username
    public $password = "nqd#@730q/(%bf";                     // set your password
    public $client_id = "phpMQTT-publisher";                 // make sure this is unique for connecting to sever - you could use uniqid()

    public function enviarMsg($topico, $conteudo)
    {
        $mqtt = new phpMQTT($this->server, $this->port, $this->client_id);

        if ($mqtt->connect(true, NULL, $this->username, $this->password))
        {
            $mqtt->publish($topico, json_encode($conteudo), 0);
            $mqtt->close();
        }
        else
        {
            echo "Time out!\n";
        }
    }
} 
