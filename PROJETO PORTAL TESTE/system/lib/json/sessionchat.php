<?php  

        $DataAtual =  date("Y-m-d H:i:s");

        session_start();
        $CodigoPost     = $_POST['codigopost'];
        $CodigoDestino  = $_POST['codigodestino'];
        $CodigoUser     = $_POST['codigouser'];
        $NomeUser       = $_POST['nomeuser'];
        $Data           = $_POST['data'];
        $Hora           = $_POST['hora'];
        $Texto          = $_POST['texto'];


        
        $array1 = array( 
          array(
            "CodigoPost"    => "$CodigoPost", 
            "CodigoDestino" => "$CodigoDestino", 
            "CodigoUser"    => "$CodigoUser", 
            "NomeUser"      => "$NomeUser", 
            "Data"          => "$Data", 
            "Hora"          => "$Hora", 
            "Texto"         => "$Texto"
            ),
          );


        $_SESSION['ConversaTemp'] = array_merge( $array1 );
        

        
        if(isset($_SESSION['ConversaGeral'])){
          $array2 = $_SESSION['ConversaGeral'];
        }
        else{
          $array2 = array(); 
        }
        
        $_SESSION['ConversaGeral'] = array_merge( $array1, $array2 );
        
        $A = $_SESSION['ConversaTemp'];
        $B = $_SESSION['ConversaGeral'];

        
        $Chat = array_merge( $A, $B );
        unset($Chat[0]);
        $Res = str_replace('[', '', $Chat);
        
        $_SESSION['Chat'] = json_encode($Res);

?>