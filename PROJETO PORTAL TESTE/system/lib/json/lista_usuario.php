<?php

include_once '../../Model.php';

$Usuarios = new Model;
$lista_Usuarios = $Usuarios->Read( null, 'Funcionario.Codigo, Funcionario.Ativo, Funcionario.UsuarioAtivo, Funcionario.Status, Pessoa.Nome', 'Funcionario', 'INNER JOIN Pessoa ON Pessoa.Codigo = Funcionario.Codigo', 'Funcionario.Ativo = 1', 'AND Funcionario.UsuarioAtivo = 1', null, null );

foreach ($lista_Usuarios as $User) {
        $ListaUsuarioJson[] = array(
            "Codigo"      => $User["Codigo"],
            "Status"      => $User["StatusChat"],
            "Nome"        => $User["Nome"],
        );
        }
    
    echo( json_encode( $ListaUsuarioJson ) );          
?>






    



   

    



            
           
            


