<?php

class serviceCurlHelper
{
    private $curl;

    public function __construct()
    {
        $this->curl = curl_init();
    }

    public function request($url_request, $method = 'GET', $data_request = [], $header_request = [], $timeout = 30, $max_redirects = 10, $httpBuildQuery = true)
    {
        curl_setopt_array($this->curl, [
            CURLOPT_URL => $url_request,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => $max_redirects,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => ($httpBuildQuery) ? http_build_query($data_request) : $data_request,
            CURLOPT_HTTPHEADER => $header_request,
        ]);

        $response = curl_exec($this->curl);
        $err = curl_error($this->curl);

        $this->closed();

        if ($err)
        {
            $response = "cURL Error #: {$err}";
        }

        return $response;
    }

    private function closed()
    {
        curl_close($this->curl);
    }
}
