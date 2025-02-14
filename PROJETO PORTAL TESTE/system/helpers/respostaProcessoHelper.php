<?php

class respostaProcessoHelper
{
    public function sendMessage($fileProgresso)
    {
        header("Content-Type: text/event-stream");
        header("Cache-Control: no-cache");
        header("Connection: keep-alive");

        $lastId = $_SERVER["HTTP_LAST_EVENT_ID"];
        if (isset($lastId) && !empty($lastId) && is_numeric($lastId))
        {
            $lastId = intval($lastId);
            $lastId++;
        }

        $fileProgresso = base64_decode($fileProgresso);

        if (file_get_contents($fileProgresso) == true)
        {
            $data = file_get_contents($fileProgresso);
        }
        else
        {
            $data = 'stop';
        }

        $id = 1;

        $id = 2;
        echo "id: $id\n";
        echo "data: $data\n\n";
        ob_flush();
        flush();
    }
}

$status = new respostaProcessoHelper();
$status->sendMessage($_GET['file']);
