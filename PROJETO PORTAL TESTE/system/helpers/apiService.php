<?php


class apiService
{
    private $response;

    public function __construct()
    {
    }

    public function delete($url, $vars = [], $head = [])
    {
        return $this->request('DELETE', $url, $vars, $head);
    }

    public function get($url, $vars = [], $head = [])
    {
        if (!empty($vars))
        {
            $url .= (stripos($url, '?') !== false) ? '&' : '?';
            $url .= (is_string($vars)) ? $vars : http_build_query($vars, '', '&');
        }
        return $this->request('GET', $url, $vars, $head);
    }

    public function head($url, $vars = [], $head = [])
    {
        return $this->request('HEAD', $url, $vars, $head);
    }

    public function post($url, $vars = [], $head = [])
    {
        return $this->request('POST', $url, $vars, $head);
    }

    public function put($url, $vars = [], $head = [])
    {
        return $this->request('PUT', $url, $vars, $head);
    }

    public function request($method, $url, $vars, $head)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(

            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => $vars,
            CURLOPT_HTTPHEADER => $head,
        ));

        $this->response = curl_exec($curl);
        $err = curl_error($curl);

        $this->close($curl);

        if ($err)
        {
            $this->response = $err;
        }

        return $this->response;
    }

    public function close($curl)
    {
        return curl_close($curl);
    }
}
