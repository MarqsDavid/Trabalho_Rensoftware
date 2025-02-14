<?php

	foreach ($view_listaUsuario as $User) {
        $ListaUsuarioJson[] = array(
            "codigo"        => $User["codigo"],
            "email"         => $User["email"],
            "tipoUsuario"   => $User["tipo_usuario"],
            "status"        => $User["status"],
        );
        }
    
    echo( json_encode( $ListaUsuarioJson ) );  

    