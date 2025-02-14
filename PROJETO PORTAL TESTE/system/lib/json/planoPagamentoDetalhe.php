<?php

ini_set('display_startup_errors', 0); ini_set('display_errors', 0); error_reporting(-1);

include_once '../../Model.php';
include_once '../../helpers/conversaoHelper.php';

$conv = new conversaoHelper();

$search = $_GET['search'];


$planoPPD = new Model;
$listaPlanoPPD = $planoPPD->Read( 
	null, 
	null, 
	'planoPagamentoDetalhe', 
	'INNER JOIN formaPagamento ON formaPagamento.codigo = planoPagamentoDetalhe.codigo_forma_pagamento', 
	'codigo_plano_pagamento ='.$search, 
	null, null, null );

foreach ($listaPlanoPPD as $pPD) {
        $ListaPlanoPDJson[] = array(
            "codigo"               => $pPD["codigo"],
            "parcela"              => $pPD["numero_parcela"],
            "codigoPlanoPagamento" => $pPD["codigo_plano_pagamento"],
            "codigoFormaPagamento" => $pPD["codigo_forma_pagamento"],
            "diaVencimento"        => $conv->ConvDate($conv->DataAddDias($pPD["dias"])),
            "descricaoFP"          => $pPD["descricao"],
        );
        }
    
    echo( json_encode( $ListaPlanoPDJson ) );

?>