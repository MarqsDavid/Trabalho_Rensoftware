<?php
session_start();

//* deleta imagem atual na pasta temp, caso usuario solicite alteração *//
$imagemAtual = $_POST['nameimagematual'];
$extenssaoimg = $_POST['extenssaoimg'];


if(isset($imagemAtual)){
$dirTemp = "../../uploads/img/temp/".$imagemAtual.'.'.$extenssaoimg;
unlink($dirTemp);	
}

else{


$dataImg =  $_FILES['uploadfile'];

$max_file_size = 1024 * 2048;

if ( isset($dataImg) ) {
	if ( $dataImg['size'] < $max_file_size) {
	
	$uploaddir = '../../uploads/img/temp/';

	$nome = basename($_FILES['uploadfile']['name']);
	$ext = strtolower(pathinfo($nome, PATHINFO_EXTENSION));
	
	
	$nomeRandomico = $_POST['namerand'];
	$file = $uploaddir.$nomeRandomico.'.'.$ext;
	 
	 
	if (move_uploaded_file($_FILES['uploadfile']['tmp_name'], $file)) { 
	  echo "success";
	  $_SESSION['img'] = $_FILES['uploadfile'];
	} else {
		echo "Desculpe, houve problema no envio, tente novamente.";
	}

	
	}

	else {
		
		print_r("Tamanho da imagem não suportada!");
	}
}else{
	
	print_r("Selecione uma imagem!");
}

}



?>