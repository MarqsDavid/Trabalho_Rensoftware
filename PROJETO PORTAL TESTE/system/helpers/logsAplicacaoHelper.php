<?php

class logsAplicacaoHelper
{
    public function gravarLogs($usuario, $tipoAcao, $acao)
    {
        $DataAtual = date("Y-m-d H:i:s");
        $ip = $_SERVER['REMOTE_ADDR'];

        $db = new Model;
        $db->insert(
            $tabela = 'logsAplicacao',
            array(
                "data_cadastro" => $DataAtual,
                "ip" => $ip,
                "usuario" => $usuario,
                "tipo_acao" => $tipoAcao,
                "acao" => $acao
            )
        );
    }

    public function gravarLogsFile($dirFile, $dados)
    {
        $log = fopen(DIR_APLICACAO . "/app/conf/log/logApi-" . date("d-m-Y") . ".json", "a");

        if ($log)
        {
            $log = fopen("{$dirFile}", "a+", 0);
            fwrite($log, "{$dados},\n");
            fclose($log);
        }
    }
}
