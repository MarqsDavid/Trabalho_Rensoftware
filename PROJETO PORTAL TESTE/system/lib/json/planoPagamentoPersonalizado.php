<?php

include_once '../../Model.php';
include_once '../../helpers/conversaoHelper.php';

$conv = new conversaoHelper();

$search = $_GET['search'];


$planoPPD = new Model;
$listaPlanoPPD = $planoPPD->Read( 
	null, 
	null, 
	'planoPagamentoPersonalizado', 
	null, 
	'planoPagamentoPersonalizado.codigo_pedido ='.$search, 
	'AND planoPagamentoPersonalizado.status = 1', 
    null, null );

foreach ($listaPlanoPPD as $pPD) {
        $ListaPlanoPDJson[] = array(
            "codigo"               => $pPD["codigo"],
            "codigoPedido"         => $pPD["codigo_pedido"],
            "parcela"              => $pPD["numero_parcela"],
            "diaVencimento"        => $conv->ConvDate($pPD["data_vencimento"]),
            "valor"                => $conv->Moeda($pPD["valor"])
            
        );
        }
    
    echo( json_encode( $ListaPlanoPDJson ) );

?>