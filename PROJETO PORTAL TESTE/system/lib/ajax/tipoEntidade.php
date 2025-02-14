<?php

include '../../Model.php';

	$tipoEntidade = $_REQUEST['tipoEntidade'];
	
	if( $tipoEntidade == 1 ){
	
		$tabela     = 'unidade';
		$codicional = 'codigo >= 1';
        $and        = 'AND status = 1';
	
	}
	
	else if( $tipoEntidade == 2 ){
		$tabela     = 'cliente';
		$codicional = 'codigo >= 1';
        $and        = 'AND ativo = 1';
	}

	else if( $tipoEntidade == 3 ){
		$tabela     = 'contabilidade';
		$codicional = 'codigo >= 1';
        $and        = 'AND status = 1';
	}
	else if( $tipoEntidade == 4 ){
		$tabela     = 'parceiro';
		$codicional = 'codigo >= 1';
        $and        = 'AND status = 1';
	}
	else{}

$lista = new Model;
$listaGeral = $lista->read(null, null, $tabela, null, $codicional, $and, null, null);


foreach ($listaGeral as $valorLista) {
		$dados[] = array(
			'codigo'	=> $valorLista['codigo'],
			'nome'		=> $valorLista['nome'],
		);
			
	}

echo( json_encode( $dados ) );		
