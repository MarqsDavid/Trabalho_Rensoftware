<?php

session_start();

$codigoUsuario  = $_SESSION['userData']['codigo'];
$tipoUsuario    = $_SESSION['userData']['tipo_usuario'];
$codigoEntidade = $_SESSION['dataEntidade'][0]['codigoEntidade'];
$tipoEntidade   = $_SESSION['dataEntidade'][0]['tipo_entidade'];

date_default_timezone_set('America/Sao_Paulo');

include '../../Model.php';
include '../../helpers/conversaoHelper.php';

$calendario = new Model();
$conversao  = new conversaoHelper();

$startPost = $_REQUEST['from'] / 1000;
$endPost   = $_REQUEST['to'] / 1000;

$start = date("Y-m-d H:i:s",$startPost);
$end   = date("Y-m-d H:i:s",$endPost);

//** Condicional para filtro da consulta

    //se o usuário for do tipo MASTER visualiza tudo.
    if ($tipoUsuario <= 2) { 
        
        $condicaoEntidade = null;
        $codigoUsuario    = null;

    }
    //se o usuário for do tipo MASTER REPRESENTANTE, MASTER CLIENTE, MASTER CONTADOR ou MASTER PARCEIRO visualiza todos os agendamentos de sua entidade.
    else if ($tipoUsuario > 2 && $tipoUsuario < 7) {
       $condicaoEntidade = ' and agendaCompromisso.codigo_entidade ='.$codigoEntidade.' and agendaCompromisso.tipo_entidade ='.$tipoEntidade;
    }
    else{

        $condicaoEntidade = ' and agendaCompromisso.codigo_entidade ='.$codigoEntidade.' and agendaCompromisso.tipo_entidade ='.$tipoEntidade.' and agendaCompromisso.codigo_usuario ='.$codigoUsuario;
    
    } 

    $condicional = ' agendaCompromisso.status != 3'.$condicaoEntidade;


$listaCalendario = $calendario->read(
    null, 
    
    array(

    "agendaCompromisso.codigo"         => "",
    "agendaCompromisso.titulo"         => "",
    "agendaCompromisso.data_prevista"  => "",
    "agendaCompromisso.hora_prevista"  => "",
    "agendaCompromisso.status"         => "",

    "usuario.codigo_funcionario"       => "",
    
    "funcionario.nome"                 => ""

    ), 
    
    'agendaCompromisso', 
    
    "INNER JOIN usuario      ON usuario.codigo     = agendaCompromisso.codigo_usuario
     INNER JOIN funcionario  ON funcionario.codigo = usuario.codigo_funcionario", 

    'agendaCompromisso.data_prevista BETWEEN "'.$start.'" ', 
    
    'and "'.$end.'" and'.$condicional, 
    
    null, null);

$out = array();

foreach ($listaCalendario as $valor) {

    if($valor['hora_prevista'] == "00:00:00"){
        $horaValida = "23:59:59";
    }
    else{
        $horaValida = $valor['hora_prevista'];
    }

    $dataPrevistaConv = substr($valor['data_prevista'], 0, -8);

    $dataAtual    = strtotime(date('Y-m-d H:i'));
    $dataPrevista = strtotime($dataPrevistaConv.$horaValida);
    

    if( $dataAtual <= $dataPrevista && $valor['status'] == 1 ){
        $class = 'event-info';
    }
    else if( $dataAtual >= $dataPrevista && $valor['status'] == 1 ){
        $class = 'event-important';
    }
    else if( $valor['status'] == 2 ){
        $class = 'event-success';
    }
    else{$class = 'event-special';}

    $url = "/agendaCompromisso/editar/".date('Y')."/22/cod/{$valor['codigo']}/pag/cl";

    $dataPrevistaH = $conversao->ConvDate($valor['data_prevista']);
    $horaPrevistaH = substr($valor['hora_prevista'], 0, -3);
    
    $out[] = array(
        'id'    => $valor['codigo'],
        'title' => $valor['titulo'],
        'nome'  => $valor['nome'],
        'data'  => $dataPrevistaH,
        'hora'  => $horaPrevistaH,
        'url'   => $url,
        'class' => $class,
        'start' => $dataPrevista.'000',
        'end'   => $dataPrevista.'000'
    );
            
    
    }

   
    echo json_encode(array('success' => 1, 'result' => $out));

exit;