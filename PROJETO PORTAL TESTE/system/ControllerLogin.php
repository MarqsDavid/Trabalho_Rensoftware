<?php

  class ControllerLogin extends System
  {
      protected function view($Nome, $Vars = null)
      {
          if (is_array($Vars) && count($Vars > 0)) 
          {
              extract($Vars, EXTR_PREFIX_ALL, 'view');
          }

          $File = VIEWS . $Nome . '.html';

          if (!file_exists($File)) 
          {
              die("View não existe.");
          }

          require_once($File);
      }

      protected function Init()
      {}

      public function DataHora()
      {
          TIMEZONE;

          $DataAtual = date("Y-m-d H:i:s");
      
          return $DataAtual;
      }
    
      public function DataHoraBr()
      {
          TIMEZONE;

          $DataAtual = date("M d, Y H:i:s A");
      
          return $DataAtual;
      }

      public function queryUnique($query, $parametro)
      {
          $cont = count($query);

          for ($i=0; $i < $cont; $i++) 
          {
              if (!in_array($query[$i][$parametro], $start)) 
              {
                  $resultado[] = $query[$i];
              }

              $start[] = $query[$i][$parametro];
          }

          return $resultado;
      }

      public function protocolo()
      {
          $protocolo = strstr($_SERVER['SERVER_PROTOCOL'], "/", true);
          return $protocolo.'://';
      }

      public function setAlertMsg(array $array)
      {
          if ($array) 
          {
              if (!$_SESSION['setAlertMsg']) 
              {
                  $_SESSION['setAlertMsg'] = $array;
              } 
              else 
              {
                  unset($_SESSION['setAlertMsg']);
                  $_SESSION['setAlertMsg'] = $array;
              }

              $setDados = $_SESSION['setAlertMsg'];
          } 
          else 
          {
              $setDados = null;
          }

          return  $setDados;
      }

      public function criptografaParametro($parametro)
      {
          return base64_encode($parametro);
      }

      public function descriptografaParametro($parametro)
      {
          $codigoParametro = base64_decode($parametro);
          return $codigoParametro;
      }

      public function getQueryStrinParametro($requestUrl)
      {
          $Source = array('%5B', '%5D');
          $Replace = array('[', ']');

          $requestStr = str_replace($Source, $Replace, $requestUrl);

          $getString = str_replace('?', '', strstr($requestStr, "?"));

          parse_str($getString, $getArray);

          return $getArray;
      }

      public function VerificaAction($acoesVerifica)
      {
          foreach ($_SESSION['dataPermissoesAcoes'] as $codigoAcao) 
          {
              $tipoAcao[] = $codigoAcao['tipo_acao'];
          }

          if (in_array($acoesVerifica, $tipoAcao)) 
          {
              $permissao = true;
          } 
          else 
          {
              $permissao = false;
          }

          return $permissao;
      }
  }
