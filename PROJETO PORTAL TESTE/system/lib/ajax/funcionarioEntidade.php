<?php

include_once "../../Model.php";

$entidade = $_REQUEST['entidadeTipo'];

$atualiza = new Model;
$listaFuncionario = $atualiza->read(null, null, 'funcionario',null, 'tipo_entidade='.'"'.$entidade.'"', 'and status != 2', null, null);



foreach ($listaFuncionario as $valorFuncionario) {
		$funcionario[] = array(
			'codigo'	=> $valorFuncionario['codigo'],
			'nome'		=> $valorFuncionario['nome'],
		);
			
	}

echo( json_encode( $funcionario ) );		

?>