<?php
include_once "../../Model.php";

$cpfFuncionario = $_POST['cpfFuncionario'];
$cnpjEmpresa    = $_POST['cnpjEmpresa'];
$tipoEntidade   = $_POST['tipoEntidade'];
$token          = $_POST['token'];
//$cpfFuncionario = '031.652.512-58';
//$cnpjEmpresa = '56.872.482/0001-24';
//$tipoEntidade = 1;
//$token        = '031652512585687248200012407022014';

$Source = array('.', '-', '/');  
$Replace = array('', '', '');
$ValorCpfCnpj = str_replace($Source, $Replace, $cpfFuncionario.$cnpjEmpresa ); 

$tokenLocal = $ValorCpfCnpj.date('dmY');

if ($token == $tokenLocal) {

	if ($tipoEntidade == '1') {
		$condicao = null;
	}

	if ($tipoEntidade == '2') {
		$condicao = 'cliente.cnpjCpf ="'.$cnpjEmpresa.'"';  
	}

	elseif ($tipoEntidade == '3') {
		$condicao = 'contabilidade.cnpjCpf ="'.$cnpjEmpresa.'"';
	}

	$db = new Model();
	$dadosQuery = $db->read($top, array(
		
		"contabilidade.codigo   AS codigoContabilidade"   => "",
		"contabilidade.nome     AS nomeContabilidade"     => "",
		"contabilidade.razao    AS razaoContabilidade"    => "",
		"contabilidade.bairro   AS bairroContabilidade"   => "",
		"contabilidade.celular  AS celularContabilidade"  => "",
		"contabilidade.cep      AS cepContabilidade"      => "",
		"contabilidade.cnpjCpf  AS cnpjContabilidade"     => "",
		"contabilidade.email    AS emailContabilidade"    => "",
		"contabilidade.endereco AS enderecoContabilidade" => "",
		"contabilidade.fone     AS foneContabilidade"     => "",


		"cliente.codigo    AS codigoCliente"  	  => "",
		"cliente.cidade_codigo"                   => "",
		"cliente.bairro    AS bairroCliente"  	  => "",
		"cliente.celular   AS celularCliente"  	  => "",
		"cliente.cep       AS cepCliente"  	      => "",
		"cliente.cnpjCpf   AS cnpjCliente" 		  => "",
		"cliente.email     AS emailCliente"   	  => "",
		"cliente.endereco  AS enderecoCliente"	  => "",
		"cliente.fone      AS foneCliente"  	  => "",
		"cliente.nome      AS nomeCliente"    	  => "",
		"cliente.razao     AS razaoCliente"       => "",
		"cliente.contabilidade_codigo AS contabilidadeCliente" => "",

		"cidade.nome AS cidade"                   => "",
        "cidade.codigo_uf"                        => "",

        "uf.sigla AS uf"                          => ""), "contabilidade",
		
		"INNER JOIN cliente ON contabilidade.codigo = cliente.contabilidade_codigo
		 INNER JOIN cidade  ON cidade.codigo = cliente.cidade_codigo
		 INNER JOIN uf      ON uf.codigo     = cidade.codigo_uf", $condicao, $and, $limit, $orderby);

foreach ($dadosQuery as $dadosJson) {

	$inicio = $dadosJson['codigoContabilidade'];

	if ($inicio != $fim) {

		$contabilidade[] = array(
			"codigo"   => $dadosJson['codigoContabilidade'],
			"nome"     => $dadosJson['nomeContabilidade'],
			"razao"    => $dadosJson['razaoContabilidade'],
			"bairro"   => $dadosJson['bairroContabilidade'],
			"celular"  => $dadosJson['celularContabilidade'],
			"cep"      => $dadosJson['cepContabilidade'],
			"cnpj"     => $dadosJson['cnpjContabilidade'],
			"endereco" => $dadosJson['enderecoContabilidade'],
			"fone"     => $dadosJson['foneContabilidade'],
			"cidade"   => $dadosJson['cidade'],
			"uf"       => $dadosJson['uf']);

		$fim = $inicio;
	}

		$cliente[] = array(
			"codigo"   => $dadosJson['codigoCliente'],
			"nome"     => $dadosJson['nomeCliente'],
			"razao"    => $dadosJson['razaoCliente'],
			"bairro"   => $dadosJson['bairroCliente'],
			"celular"  => $dadosJson['celularCliente'],
			"cep"      => $dadosJson['cepCliente'],
			"cnpj"     => $dadosJson['cnpjCliente'],
			"endereco" => $dadosJson['enderecoCliente'],
			"codigoContabilidade"  => $dadosJson['contabilidadeCliente'],
			"fone"     => $dadosJson['foneCliente'],
			"cidade"   => $dadosJson['cidade'],
			"uf"       => $dadosJson['uf']);
}

$dadosUsuario = $db->read($top, array(
		
				"funcionario.codigo AS codigoFuncionario"  => "",
                "funcionario.codigo_cargo"  => "",
                "funcionario.nome AS nomeFuncionario"  => "",
                "funcionario.nascimento AS nascimentoFuncionario"  => "",
                "funcionario.email"  => "",
                "funcionario.endereco AS enderecoFuncionario" => "",
                "funcionario.bairro AS bairroFuncionario"  => "",
                "funcionario.cep AS cepFuncionario"  => "",
                "funcionario.cnpj_cpf AS cpfFuncionario"  => "",
                "funcionario.codigo_cidade AS codigocidade"  => "",
                "funcionario.fone AS foneFuncionario"  => "",
                "funcionario.celular AS celularFuncionario"  => "",
                "funcionario.codigo_cliente"  => "",
                "funcionario.codigo_unidade"  => "",
                "funcionario.codigo_contabilidade"  => "",
                "funcionario.crc AS crcFuncionario"  => "",
                "funcionario.status"      => "",
                "funcionario.tipo_entidade"      => "",

                "cargo.codigo AS codigocargo"  => "",
                "cargo.nome AS cargoFuncionario"      => "",

                "cidade.nome AS cidadeFuncionario"  => "",
                "cidade.codigo_uf"           => "",

                "uf.sigla AS ufFuncionario"  => ""), "funcionario",
		
				"INNER JOIN cargo     ON cargo.codigo  = funcionario.codigo_cargo
				 INNER JOIN cidade    ON cidade.codigo = funcionario.codigo_cidade
				 INNER JOIN uf        ON uf.codigo     = cidade.codigo_uf", 'funcionario.cnpj_cpf="'.$cpfFuncionario.'"', $and, $limit,
				 $orderby);

foreach ($dadosUsuario as $dadosJsonFuncionario) {
	
	$funcionario[] = array(
			"codigo"     =>$dadosJsonFuncionario['codigoFuncionario'],
			"nome"       =>$dadosJsonFuncionario['nomeFuncionario'],
			"nascimento" =>$dadosJsonFuncionario['nascimentoFuncionario'],
			"endereco"   =>$dadosJsonFuncionario['enderecoFuncionario'],
			"bairro"     =>$dadosJsonFuncionario['bairroFuncionario'],
			"cep"        =>$dadosJsonFuncionario['cepFuncionario'],
			"cpf"        =>$dadosJsonFuncionario['cpfFuncionario'],
			"fone"       =>$dadosJsonFuncionario['foneFuncionario'],
			"celular"    =>$dadosJsonFuncionario['celularFuncionario'],
			"crc"        =>$dadosJsonFuncionario['crcFuncionario'],
			"cargo"      =>$dadosJsonFuncionario['cargoFuncionario'],
			"cidade"     =>$dadosJsonFuncionario['cidadeFuncionario'],
			"uf"         =>$dadosJsonFuncionario['ufFuncionario']
			);
}

$infos = array("funcionario" => $funcionario,"contabilidade" => $contabilidade,"cliente" => $cliente);
echo json_encode($infos);
}
else{
echo "Token nao informado ou invalido";
}
?>