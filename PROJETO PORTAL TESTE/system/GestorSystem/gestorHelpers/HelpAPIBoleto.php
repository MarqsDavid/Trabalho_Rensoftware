<?php

class HelpAPIBoleto
{
    private $url = "";
    private $dados = [];
    public $erroRequest = "";

    public function apiBoletoEasyRen($url = "", $dados = [])
    {

        if (empty($url) || empty($dados)) {
            return false;
        }
        $this->url = $url;
        $this->dados = $dados;
        return $this->enviar();
    }

    private function enviar()
    {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $this->url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_CONNECTTIMEOUT => 0,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($this->dados),
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "token-app: pidcVHuKvq2DHJWwvN9hs"
            ],
        ]);

        $response = curl_exec($curl);

        if ($response) {
            $dadosResposta = json_decode($response, true);

            if ($dadosResposta['status'] == 203) {
                $this->erroRequest = $dadosResposta['msgRetorno'];
            }
            return $response;
        } else {
            $this->erroRequest = $response;
            return curl_error($curl);
        }
    }
}
