<?php

require_once(DIR_APLICACAO . "/system/lib/phpqrcode/qrlib.php");

class QrCodePhpHelper
{

    public function gerarQrcodPng($key, $file)
    {


        $svgCode = QRcode::png($key, $file);

        return $svgCode;

    }

}