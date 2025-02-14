<?php

include '../../Model.php';

$codigoEntidade = $_REQUEST['unidade'];
	
$lista = new Model;
$listaGeral = $lista->read(null, null, 'funcionario', null, 'codigo_unidade ='.$codigoEntidade, ' and codigo_cargo > 2 and codigo_cargo < 6 and status = 1 OR codigo_unidade ='.$codigoEntidade. ' and codigo_cargo > 2 and vendedor = 1 and status = 1', null, null);

foreach ($listaGeral as $valorLista) {
	$dados[] = array(
		'codigo'	=> $valorLista['codigo'],
		'nome'		=> $valorLista['nome'],
	);
		
}

echo( json_encode( $dados ) );		

?>