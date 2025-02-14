<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class compraLicenca extends Controller
{
    public function index_Action()
    {
        $this->View('compraLicencaAplicativo');
    }

    public function produto()
    {
        if ($this->getParam('t') == 'Au524wmmd6f3i61r1wotk')
        {
            $this->View('landPageVendaProdutos/liteS/Revenda/lite-S-revenda');
        }
    }
}
