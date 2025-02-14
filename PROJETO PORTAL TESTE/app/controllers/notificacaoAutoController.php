<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

require_once(DIR_APLICACAO . "/system/Model.php");
require_once(DIR_APLICACAO . "/system/helpers/notificacaoHelper.php");

date_default_timezone_set('America/Belem');

$data = date("d/m/Y");
$dataDb = date("Y-m-d");
$dataTime = date("d/m/Y H:i:s");

/* 
    Váriavel $_GET["keyToken"] 
    está sendo pasada na execução do script automátioco em: "/etc/crontab"
*/

$keyToken = $_GET["keyToken"];
$start = Model::configuracao()['startNotificacaoAuto']['onOff'];
$startEmailSms = Model::configuracao()['startNotificacaoEmailSms']['enviarEmailSms'];

class notificacaoAuto
{
    // public static function teste()
    // {
    //     print_r("Teste ok");
    // }

    public static function logServ($dataTime, $infor, $status)
    {
        print_r("log");
        //$log = fopen(DIR_APLICACAO."/app/conf/logExecAutoServ.txt", "a+", 0);
        //fwrite($log, "{$dataTime} | {$infor} | {$status}\n");
        //fclose($log);
    }

    public static function startAutoEmailSms($data, $modulo)
    {
        $notificacao = new notificacaoHelper();
        $notificacao->enviar(
            $modulo,
            "Total Prospect",
            "Total Prospect de {$data}",
            emailSmsProspectDiario()[0],
            "Rensoftware informa: Total Prospect de {$data} " . emailSmsProspectDiario()[1],
            null,
            null,
            null,
            null
        );
    }
}


if ($start == true)
{

    if ($keyToken == "cb79cfab7443ecf6d400211f0098624f0db76d9e")
    {
        if ($startEmailSms == true)
        {
            notificacaoAuto::startAutoEmailSms($data, 6);
            //notificacaoAuto::logServ($dataTime, "SUCESSO NA EXECUÇÃO DO SCRIPT DE ENVIO DE EMAIL E SMS", "ADMINISTRADOR");
        }
        else
        {
            notificacaoAuto::logServ($dataTime, "EXECUÇÃO DO SCRIPT DE ENVIO DE EMAIL E SMS NEGADA", "ADMINISTRADOR");
        }
    }
    else
    {
        notificacaoAuto::logServ($dataTime, "ERRO NO keyToken", "");
    }

}
else
{
    notificacaoAuto::logServ($dataTime, "TODAS AS EXECUÇÕES DE SCRIPT ESTÃO NEGADA", "ADMINISTRADOR");
}

/* Metodo para gerar o templante de email diário "PROSPECT" */
function emailSmsProspectDiario()
{
    $dataStart = date("Y-m-d 00:00:00");
    $dataEnd = date("Y-m-d 23:59:59");

    $q = new  Model();

    $unidade = $q->read(
        null,
        array(
            "unidade.codigo" => "",
            "unidade.nome" => "",
        ),
        'unidade',
        null,
        null,
        null, null, null
    );

    foreach ($unidade as $keyUnidade => $valorUnidade)
    {

        $revendaNome = $valorUnidade['nome'];

        $indicacaoQuery = $q->read(
            null,
            array(
                "prospect.codigo" => ""
            ),
            "prospect",
            null,
            "prospect.data_cad BETWEEN '" . $dataStart . "' ",
            "AND '" . $dataEnd . "' AND prospect.codigo_unidade = {$valorUnidade['codigo']} AND prospect.codigo_status = 1",
            null,
            null
        );

        $fPositivoQuery = $q->read(
            null,
            array(
                "prospect.codigo" => ""
            ),
            "prospect",
            null,
            "prospect.data_alt BETWEEN '" . $dataStart . "' ",
            "AND '" . $dataEnd . "' AND prospect.codigo_unidade ={$valorUnidade['codigo']} AND prospect.codigo_status = 5",
            null,
            null
        );

        $fNegativoQuery = $q->read(
            null,
            array(
                "prospect.codigo" => ""
            ),
            "prospect",
            null,
            "prospect.data_alt BETWEEN '" . $dataStart . "' ",
            "AND '" . $dataEnd . "' AND prospect.codigo_unidade ={$valorUnidade['codigo']} AND prospect.codigo_status = 6",
            null,
            null
        );

        $cReprovadoQuery = $q->read(
            null,
            array(
                "prospect.codigo" => ""
            ),
            "prospect",
            null,
            "prospect.data_alt BETWEEN '" . $dataStart . "' ",
            "AND '" . $dataEnd . "' AND prospect.codigo_unidade ={$valorUnidade['codigo']} AND prospect.codigo_status = 13",
            null,
            null
        );

        $pConcluidoQuery = $q->read(
            null,
            array(
                "prospect.codigo" => ""
            ),
            "prospect",
            null,
            "prospect.data_alt BETWEEN '" . $dataStart . "' ",
            "AND '" . $dataEnd . "' AND prospect.codigo_unidade ={$valorUnidade['codigo']} AND prospect.codigo_status = 14",
            null,
            null
        );

        $dados[] = array(
            "nomeRevenda" => $revendaNome,
            "totalIndicacao" => count($indicacaoQuery),
            "totalFPositivo" => count($fPositivoQuery),
            "totalFNegativo" => count($fNegativoQuery),
            "totalCReprovado" => count($cReprovadoQuery),
            "totalPConcluido" => count($pConcluidoQuery)
        );

    }


    $template = $q->read(
        null,
        null,
        'modeloDocumento',
        null,
        'nome = "relatorioConsolidadoDiarioEmail"',
        null,
        'codigo DESC',
        1
    );

    $htmlEmail = base64_decode($template[0]['html']);

    /*
    $file = file_get_contents(DIR_APLICACAO."/ModeloDocumentoAtual/relatorioConsolidadoProspect/relatorioConsolidadoEmailDiario.html");
    $htmlEmail = $file;
    */

    foreach ($dados as $keyDados => $valorDados)
    {

        $arrayValDados = array(
            $valorDados["totalIndicacao"],
            $valorDados["totalFPositivo"],
            $valorDados["totalFNegativo"],
            $valorDados["totalCReprovado"],
            $valorDados["totalPConcluido"]
        );


        $backgroundColor = $keyDados % 2 == 0 ? '#f3f3f3' : '#fcfcfc';

        if (array_sum($arrayValDados) > 0)
        {
            $dataTemplate =
                '<tr style="background-color:' . $backgroundColor . '; color:#333333;">
            <td style="width: 180px; padding: 6px;">' . $valorDados["nomeRevenda"] . '</td>
            <td style="text-align:center;">' . $valorDados["totalIndicacao"] . '</td>
            <td style="text-align:center;">' . $valorDados["totalFPositivo"] . '</td>
            <td style="text-align:center;">' . $valorDados["totalFNegativo"] . '</td>
            <td style="text-align:center;">' . $valorDados["totalCReprovado"] . '</td>
            <td style="text-align:center;">' . $valorDados["totalPConcluido"] . '</td>
        </tr>';
        }

        $totalIndicacao = 0;
        $totalFPositivo = 0;
        $totalFNegativo = 0;
        $totalCReprovado = 0;
        $totalPConcluido = 0;

        $totalIndicacao += $valorDados["totalIndicacao"];
        $totalFPositivo += $valorDados["totalFPositivo"];
        $totalFNegativo += $valorDados["totalFNegativo"];
        $totalCReprovado += $valorDados["totalCReprovado"];
        $totalPConcluido += $valorDados["totalPConcluido"];


    }

    $parametrosConteudo = array(
        'RitensdoEmailR' => $dataTemplate,
        'RtotalIndicacaoR' => $totalIndicacao,
        'RtotalFPositivoR' => $totalFPositivo,
        'RtotalFNegativoR' => $totalFNegativo,
        'RtotalCReprovadoR' => $totalCReprovado,
        'RtotalPConcluidoR' => $totalPConcluido
    );

    $conteudoEmail = str_replace(array_keys($parametrosConteudo), array_values($parametrosConteudo), $htmlEmail);

    $conteudoSms = array(
        "IN" => $totalIndicacao,
        "FP" => $totalFPositivo,
        "FN" => $totalFNegativo,
        "CR" => $totalCReprovado,
        "PC" => $totalPConcluido
    );

    $conteudoSmsTemplate = null;

    foreach ($conteudoSms as $keySms => $valorSms)
    {
        $conteudoSmsTemplate .= "{$keySms}: {$valorSms} ";
    }

    return array($conteudoEmail, "( {$conteudoSmsTemplate} )");

}

//print_r(emailSmsProspectDiario()[0]);
//print_r(emailSmsProspectDiario()[1]);