<?php

require(DIR_APLICACAO . '/system/lib/pagarMe/Pagarme.php');

class GatewayPagPagarmeHelper
{
    public function __construct()
    {
        PagarMe::setApiKey('');
    }

    public function AntInject($GetValor)
    {
        $GetValor = get_magic_quotes_gpc() ? stripslashes($GetValor) : $GetValor;

        return $GetValor;
    }
}
