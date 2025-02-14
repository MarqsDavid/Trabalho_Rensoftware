<?php

class smsHelper
{
    public function enviar(array $itens)
    {
        require_once(DIR_APLICACAO . "/system/Model.php");

        $url_send = model::configuracao()['urlApi']['sms'];
        $token = model::configuracao()['autenticaApiSms']['token_app'];

        $data = array("celularNumeros" => $itens);
        $data_string = json_encode($data);

        $ch = curl_init($url_send);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            array(
                "Content-Type: application/json",
                "Content-Length: " . strlen($data_string),
                "token_app:{$token}"
            )
        );

        $result = curl_exec($ch);

        return $result;
    }
}
