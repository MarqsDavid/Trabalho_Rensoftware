<?php

ini_set('display_startup_errors', 0); ini_set('display_errors', 0); error_reporting(-1);
include_once "../../Model.php";

$atualiza = new Model;
$listaFormaPagamento = $atualiza->read(null, null, 'formaPagamento', null, 'status = 1', null, null, null);

foreach ($listaFormaPagamento as $valorFormaPagamento) {
    $fPagamento[] = array(
		'codigo'	=> $valorFormaPagamento['codigo'],
		'nome'		=> $valorFormaPagamento['descricao'],
    );
}

echo(json_encode($fPagamento));
