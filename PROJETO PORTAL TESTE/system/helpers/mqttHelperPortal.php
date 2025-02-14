<?php

require_once(DIR_APLICACAO . "/system/lib/mqtt/phpMQTT.php");

class mqttHelperPortal
{
    public static $server;
    public static $port;
    public static $username;
    public static $password;
    public static $clientId;
    private static $conteudo;
    private static $topico;

    public function __construct(
        $server = "metainfosuperkwvs.rensoftware.com.br",
        $port = 80,
        $username = "rensoagsuninew",
        $password = "nqd#@730q/(%bf",
        $client_id = "AmbienteRensoftware"
    )
    {
        self::$server = $server;
        self::$port = $port;
        self::$username = $username;
        self::$password = $password;
        self::$clientId = $client_id . $this->HashClienteId();
        self::$topico = "";
        self::$conteudo = [
            "duracao" => 5000,
            "tipo" => "success",
        ];
    }

    private function HashClienteId()
    {
        return date("YmdHis") . rand(111, 999);
    }

    public function Enviar()
    {
        self::Conteudo();
        $mqtt = new phpMQTT(self::$server, self::$port, self::$clientId);
        $mqtt::$TimeoutMqtt = 5;

        if ($mqtt->connect(true, NULL, self::$username, self::$password))
        {
            $mqtt->publish(self::$topico, self::$conteudo);
            $mqtt->close();
            return true;
        }

        return false;
    }

    public function Topico($topico)
    {
        self::$topico = $topico;
        return $this;
    }

    public function Mensagem($msg)
    {
        self::$conteudo["mensagem"] = $msg;
        return $this;
    }

    public function Duracao($duracao = 5000)
    {
        self::$conteudo["duracao"] = $duracao;
        return $this;
    }

    public function FuncaoJS($funcao)
    {
        self::$conteudo["funcao"] = $funcao;
        return $this;
    }

    public function Redireciona($redireciona)
    {
        self::$conteudo["redireciona"] = $redireciona;
        return $this;
    }

    public function Tipo($tipo = "success")
    {
        self::$conteudo["tipo"] = $tipo;
        return $this;
    }

    public static function Conteudo($conteudo = null)
    {
        $conteudo = (!empty($conteudo) ? $conteudo : self::$conteudo);
        self::$conteudo = json_encode($conteudo);
        return self::class;
    }
}
