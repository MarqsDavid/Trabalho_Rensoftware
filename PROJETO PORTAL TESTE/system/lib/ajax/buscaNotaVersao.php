<?php

include '../../Model.php';
include '../../helpers/conversaoHelper.php';
include '../../helpers/funcaoHelper.php';

$funcao   = new funcaoHelper();
$data     = new conversaoHelper();

    $codUsuario = $_REQUEST['codigo'];
    $parametroConsultaData = $data->ConvDate($_REQUEST['parametroSQL']);
    $parametroConsulta     = $funcao->AntInject($_REQUEST['parametroSQL']);

    $contem = "'%{$parametroConsulta}%'";
    
    $tabela = "nota_de_versao";

    $colunas = array(

            "permissoesDownload.aplicativo_token"            => "",
            "permissoesDownload.codigo_usuario"              => "", 

            "aplicativo.nome AS nomeAplicativo"              => "",
            "aplicativo.token AS token"                      => "",
            "aplicativo.imagem"                              => "",
 
            "nota_de_versao.data_cadastro"                   => "",
            "nota_de_versao.descricao AS descricaoVersao"    => "",
            "nota_de_versao.numero_versao"                   => "",
            "nota_de_versao.codigo_compromisso"              => "",
            "nota_de_versao.data_cadastro"                   => "",
            "nota_de_versao.data_do_executavel"              => "",

            "item_nota_de_versao.descricao AS descricaoItem" => "",
            "item_nota_de_versao.codigo AS codigoItem"       => "",

            "dados_ntext.codigo AS codigoDadosNtext"         => "",
            "dados_ntext.dados"                              => "",
            "dados_ntext.texto"                              => ""

             );

    $join = "INNER JOIN grupo_compromisso on grupo_compromisso.codigo = nota_de_versao.codigo_compromisso
            INNER JOIN item_nota_de_versao on item_nota_de_versao.codigo_nota_de_versao = nota_de_versao.codigo
            INNER JOIN aplicativo on aplicativo.token = grupo_compromisso.token_aplicativo
            INNER JOIN dados_ntext on dados_ntext.codigo = item_nota_de_versao.codigo_dados_ntext
            INNER JOIN permissoesDownload ON permissoesDownload.aplicativo_token = aplicativo.token
            ";

    $where = "nota_de_versao.descricao LIKE".$contem." or item_nota_de_versao.descricao LIKE".$contem." or aplicativo.nome LIKE".$contem." or dados_ntext.dados LIKE".$contem." or nota_de_versao.data_do_executavel LIKE '%".$parametroConsultaData."%' ";

    $ordeby = "item_nota_de_versao.codigo DESC";


$lista = new Model;
$listaGeral = $lista->read(null, $colunas, $tabela, $join, $where, null, $ordeby, null);

foreach ($listaGeral as $permissoes) {
    if ($permissoes['codigo_usuario'] == $codUsuario) {

        $permitidas[] = $permissoes['aplicativo_token'];
    }
}

foreach ($listaGeral as $valorLista) {
        
        $inicio = $valorLista['codigoItem'];

        if ($inicio != $fim) {      
        
        if (in_array($valorLista['aplicativo_token'], $permitidas)) {

        $dataVersao         = $data->ConvDate($valorLista['data_cadastro']);
        $data_do_executavel = $data->ConvDate($valorLista['data_do_executavel']);
        
        $textoP =  $valorLista['texto'];
        
        
        if ($valorLista['imagem'] == "" || $valorLista['imagem'] == 0) {
            $img = "http://portalrensoftware.s3.amazonaws.com/imgaplicativo/padrao.jpg";
         } else {
            $img = "http://portalrensoftware.s3.amazonaws.com/imgaplicativo/".$valorLista['imagem'];
        }

        $dados[] = array(
            'icone'              => $img,
            'imgApp'             => $valorLista['imagem'],
            'aplicativo'         => $valorLista['nomeAplicativo'],
            'nomeVersao'         => $valorLista['descricaoVersao'],
            'descricaoItem'      => $valorLista['descricaoItem'],
            'dataVersao'         => $dataVersao,
            'data_do_executavel' => $data_do_executavel,
            'codigoDadosNtext'   => $valorLista['codigoDadosNtext'],
            'dados'              => $valorLista['dados'],
            'texto'              => $textoP
        );

         }
         $fim = $inicio;
        }   
    }

echo( json_encode( $dados ) );      

?>

            