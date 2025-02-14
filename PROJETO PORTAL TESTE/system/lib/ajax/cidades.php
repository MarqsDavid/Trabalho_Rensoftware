<?php

require_once "../../Model.php";

$estadoP = empty($_POST['estadoP']) ? null : $_POST['estadoP'];
$atualiza = new Model();

if($estadoP)
{
	$uF = $atualiza->read(null, null, "uf", null, "uf.sigla LIKE '{$estadoP}' ", null, "uf.nome ASC", null);
    $listaCidades = $atualiza->read(null, null, "cidade", null, "codigo_uf = {$uF[0]["codigo"]}", "AND cidade.codigo != 0", "cidade.nome ASC", null);
}
else
{
	$listaCidades = $atualiza->read(null, null, 'cidade',null, 'codigo_uf=' . $_REQUEST['estado'], "AND cidade.codigo != 0", 'cidade.nome ASC', null);
}


foreach ($listaCidades as $valorCidades) 
{
	$cidades[] = array(
		'codigo'	=> $valorCidades['codigo'],
		'nome'		=> $valorCidades['nome'],
		'codigoUF'  => $valorCidades['codigo_uf']
	);
}

echo json_encode($cidades);