<?php

include_once "../../Model.php";

$entidade = $_REQUEST['codigoUnidade'];

$atualiza = new Model;
$listaFuncionario = $atualiza->read(null, null, 'funcionario',null, 'codigo_unidade='.$entidade, ' and status != 2', null, null, null);

foreach ($listaFuncionario as $valorFuncionario) {
		$funcionario[] = array(
			'codigo'	=> $valorFuncionario['codigo'],
			'nome'		=> $valorFuncionario['nome'],
		);
			
	}

echo json_encode($funcionario);		

?>