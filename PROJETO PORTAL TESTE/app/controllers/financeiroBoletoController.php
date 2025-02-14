<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class financeiroBoleto extends ControllerLogin
{
    protected $codigoCliente;
    protected $cnpjCpfCliente;
    protected $codigoTitulo;
    protected $excluirBoleto;

    public function __construct()
    {
        $conversao = new conversaoHelper();

        $this->codigoCliente = $conversao->soNumero(apache_request_headers()["codigoCliente"]); // Codigo do cliente
        $this->cnpjCpfCliente = apache_request_headers()["cnpjCpfCliente"];  // cnpjCpf do cliente
        $this->codigoTitulo = apache_request_headers()["codigoTitulo"];  // codigo do Titulo
        $this->excluirBoleto = apache_request_headers()["excluirBoleto"];
    }

    //Método que grava boleto do cliente, que foi gerado no SCEIN
    public function gravaBoletoCliente()
    {
        header('Content-Type: application/json');

        $acesso = new autenticaControllerForaHelper();
        $token = $acesso->entrar(apache_request_headers());

        $conversao = new conversaoHelper();
        $dbGravaTitulo = new tituloModel();

        if ($token == true)
        {
            if ($this->validaCliente("codigo = " . $this->codigoCliente))
            {
                if ($this->validaCliente("cnpjCpf = " . $this->cnpjCpfCliente . ""))
                {
                    $_POST = json_decode($_POST["texto"][0], true);

                    $titulo = $dbGravaTitulo->consultaTitulo(null, null, null, null, "codigo_lancamento = {$_POST["CODIGO"]}", null, null, null);

                    if ($this->excluirBoleto == "true")
                    {

                        if ($titulo[0]["boleto"])
                        {
                            $this->deleteBoletoS3($titulo[0]["boleto"]);
                        }

                        $dbGravaTitulo->update(
                            null,
                            array(
                                "data_alt" => $this->DataHora(),
                                "boleto" => null,

                            ),
                            "codigo_lancamento = {$this->codigoTitulo}"
                        );

                    }

                    if ($_FILES["arquivo"])
                    {

                        $time = date('mdyi');

                        $token = $titulo[0]["token"];

                        $nomeArquivo = "Boleto_{$time}_{$this->codigoCliente}_{$token}.pdf";

                        $this->enviarBoletoS3($_FILES["arquivo"]['tmp_name'][0], $nomeArquivo);

                        $dbGravaTitulo->update(
                            null,
                            array(
                                "data_alt" => $this->DataHora(),
                                "codigo_cliente" => $this->codigoCliente,
                                "data_emissao" => $conversao->convDataAmericano($_POST["EMISSAO"]),
                                "data_vencimento" => $conversao->convDataAmericano($_POST["VENCIMENTO"]),
                                "valor" => $conversao->Moeda($_POST["VALOR"]),
                                "desconto" => $conversao->Moeda($_POST["DESCONTO"]),
                                "juros_per" => $conversao->Moeda($_POST["JUROS_PER"]),
                                "juros_dia" => $conversao->Moeda($_POST["JUROS_DIA"]),
                                "juros_mes" => $conversao->Moeda($_POST["JUROS_MES"]),
                                "vl_juros" => $conversao->Moeda($_POST["VLJUROS"]),
                                "valor_recebido" => $conversao->Moeda($_POST["VALRECEB"]),
                                "valor_restante" => $conversao->Moeda($_POST["VLR_REST"]),
                                "situacao" => $_POST["SITUACAO"],
                                "boleto" => $nomeArquivo,
                                "carteira" => $_POST["CARTEIRA"],
                                "pagamento" => $_POST["PAGAMENTO"],
                                "tem_boleto" => 1
                            ),
                            "codigo_lancamento = {$_POST["CODIGO"]}"
                        );

                        echo json_encode(array("codigo" => 200, "result" => "Boleto salvo com sucesso."));

                    }
                    else
                    {
                        // Verifica se o titulo já existe na base de dados web, se não existe grava um novo

                        if (!$this->validaTitulo("codigo_lancamento = {$_POST["CODIGO"]}"))
                        {

                            $token = $conversao->GeraToken(22);

                            $dbGravaTitulo->insert(
                                null,
                                array(
                                    "data_cad" => $this->DataHora(),
                                    "codigo_lancamento" => $_POST["CODIGO"],
                                    "cod_tit" => $_POST["CODTIT"],
                                    "codigo_cliente" => $this->codigoCliente,
                                    "data_emissao" => $conversao->convDataAmericano($_POST["EMISSAO"]),
                                    "data_vencimento" => $conversao->convDataAmericano($_POST["VENCIMENTO"]),
                                    "valor" => $conversao->Moeda($_POST["VALOR"]),
                                    "desconto" => $conversao->Moeda($_POST["DESCONTO"]),
                                    "juros_per" => $conversao->Moeda($_POST["JUROS_PER"]),
                                    "juros_dia" => $conversao->Moeda($_POST["JUROS_DIA"]),
                                    "juros_mes" => $conversao->Moeda($_POST["JUROS_MES"]),
                                    "vl_juros" => $conversao->Moeda($_POST["VLJUROS"]),
                                    "valor_recebido" => $conversao->Moeda($_POST["VALRECEB"]),
                                    "valor_restante" => $conversao->Moeda($_POST["VLR_REST"]),
                                    "situacao" => $_POST["SITUACAO"],
                                    "origem" => $_POST["ORIGEM"],
                                    "boleto" => "",
                                    "nosso_numero" => $_POST["NOSSONUMERO"],
                                    "carteira" => $_POST["CARTEIRA"],
                                    "pagamento" => $_POST["PAGAMENTO"],
                                    "token" => $token,
                                    "status" => 1
                                )
                            );

                            //add aki

                            echo json_encode(array("codigo" => 200, "result" => "Título salvo com sucesso."));

                        }
                        // Se o título já exite, altera
                        else
                        {

                            $titulo = $dbGravaTitulo->consultaTitulo(null, null, null, null, "codigo_lancamento = {$_POST["CODIGO"]}", null, null, null);

                            if ($_POST["TEM_BOLETO"] == 0)
                            {

                                $this->deleteBoletoS3($titulo[0]["boleto"]);

                                $dbGravaTitulo->update(
                                    null,
                                    array(
                                        "data_alt" => $this->DataHora(),
                                        "boleto" => null,

                                    ),
                                    "codigo_lancamento = {$_POST["CODIGO"]}"
                                );

                            }


                            $dbGravaTitulo->update(
                                null,
                                array(
                                    "data_alt" => $this->DataHora(),
                                    "codigo_cliente" => $this->codigoCliente,
                                    "data_emissao" => $conversao->convDataAmericano($_POST["EMISSAO"]),
                                    "data_vencimento" => $conversao->convDataAmericano($_POST["VENCIMENTO"]),
                                    "valor" => $conversao->Moeda($_POST["VALOR"]),
                                    "desconto" => $conversao->Moeda($_POST["DESCONTO"]),
                                    "juros_per" => $conversao->Moeda($_POST["JUROS_PER"]),
                                    "juros_dia" => $conversao->Moeda($_POST["JUROS_DIA"]),
                                    "juros_mes" => $conversao->Moeda($_POST["JUROS_MES"]),
                                    "vl_juros" => $conversao->Moeda($_POST["VLJUROS"]),
                                    "valor_recebido" => $conversao->Moeda($_POST["VALRECEB"]),
                                    "valor_restante" => $conversao->Moeda($_POST["VLR_REST"]),
                                    "situacao" => $_POST["SITUACAO"],
                                    "origem" => $_POST["ORIGEM"],
                                    "nosso_numero" => $_POST["NOSSONUMERO"],
                                    "carteira" => $_POST["CARTEIRA"],
                                    "pagamento" => $_POST["PAGAMENTO"]
                                ),
                                "codigo_lancamento = {$_POST["CODIGO"]}"
                            );

                            echo json_encode(array("codigo" => 200, "result" => "Título alterado com sucesso."));
                        }
                    }
                }
                else
                {
                    echo json_encode(array("codigo" => 400, "result" => "CnpjCpf do cliente não encontrado."));
                }
            }
            else
            {
                echo json_encode(array("codigo" => 400, "result" => "Código do cliente não encontrado."));
            }
        }
        else
        {
            echo json_encode(array("codigo" => 400, "result" => "Token da aplicação incorreto."));
        }
    }

    public function getTituloCliente()
    {
        header('Content-Type: application/json');

        $acesso = new autenticaControllerForaHelper();
        $token = $acesso->entrar(apache_request_headers());

        if ($token == true)
        {
            if ((!empty($this->codigoCliente)) && (!empty($this->cnpjCpfCliente)) && (!empty($this->codigoTitulo)))
            {
                $dbTitulo = new tituloModel();
                $titulo = $dbTitulo->consultaTitulo(null, null, null, null, "codigo_lancamento = {$this->codigoTitulo}", "AND codigo_cliente = {$this->codigoCliente}", null, null);

                if (count($titulo[0]) > 0)
                {
                    $bucket = model::configuracao();
                    echo json_encode(array("codigo" => 200, "result" => $bucket['bucketAction']['protocolo'] . $bucket['bucketAction']['bucketBoleto'] . "." . $bucket['bucketAction']['urlPublica'] . '/' . $bucket['bucketAction']['pastaBoleto'] . '/' . $titulo[0]["boleto"]));
                }
                else
                {
                    echo json_encode(array("codigo" => 800, "result" => "Nenhum resultado encontrado."));
                }
            }
            else
            {
                echo json_encode(array("codigo" => 400, "result" => "Todos os parâmetros são obrigatorios."));
            }
        }
        else
        {
            echo json_encode(array("codigo" => 400, "result" => "Token da aplicação incorreto."));
        }
    }

    public function excluirTituloCliente()
    {
        header('Content-Type: application/json');
        
        $acesso = new autenticaControllerForaHelper();
        $token = $acesso->entrar(apache_request_headers());

        if ($token == true)
        {
            if (!empty($this->codigoTitulo))
            {
                $dbTitulo = new tituloModel();
                $titulo = $dbTitulo->consultaTitulo(null, null, null, null, "codigo_lancamento = {$this->codigoTitulo}", null, null, null);

                if (count($titulo[0]) > 0)
                {
                    $dbTitulo->delete("codigo_lancamento = {$titulo[0]['codigo_lancamento']}");
                    echo json_encode(array("codigo" => 200, "result" => "Exclusão efetuada com sucesso."));

                }
                else
                {
                    echo json_encode(array("codigo" => 400, "result" => "Titulo não encontrado."));
                }
            }
            else
            {
                echo json_encode(array("codigo" => 400, "result" => "Todos os parâmetros são obrigatorios."));
            }
        }
        else
        {
            echo json_encode(array("codigo" => 400, "result" => "Token da aplicação incorreto."));
        }
    }

    public function enviarEmailBoletoCliente()
    {
        $dbTitulo = new tituloModel();

        if (isset($_POST["texto"][0]))
        {
            $email = json_decode($_POST["texto"][0], true);

            if ($this->validaCliente("codigo = " . $this->codigoCliente))
            {
                $titulo = $dbTitulo->consultaTitulo(null, null, null, null, "codigo_lancamento = {$this->codigoTitulo}", "AND codigo_cliente = {$this->codigoCliente}", null, null);

                $bucket = model::configuracao();

                $url = $bucket['urlS3'] . $bucket['bucketAction']['bucketBoleto'] . '/' . $bucket['bucketAction']['pastaBoleto'] . '/' . $titulo[0]["boleto"];

                $urlR = file_get_contents($url);

                $boletoAnexo = $titulo[0]["boleto"];

                file_put_contents($boletoAnexo, $urlR);

                $titulo[0]["boleto"] = $url;

                $dados['titulo'] = $titulo;

                $renderiza = new renderHtmlHelper();
                $conteudo = $renderiza->render('templateEmail/financeiroBoletoCliente/boletoCliente', $dados);

                $listaDeEmail = implode(";", $email[0]['email']);

                $retornoEnvio = json_decode(
                    $this->enviarEmail(
                        strtolower($listaDeEmail), /*strtolower($email[0]['email'][0])*/
                        'Infor Rensoftware',
                        $conteudo,
                        [$boletoAnexo]
                    ), true);

                unlink($boletoAnexo);

                if ($retornoEnvio['statusCode'] != 200)
                {
                    echo json_encode(array("codigo" => 400, "result" => $retornoEnvio));
                }
                else
                {
                    echo json_encode(array("codigo" => 200, "result" => "E-mail enviado com sucesso."));
                }

            }
            else
            {
                echo json_encode(array("codigo" => 400, "result" => "Cliente não encontrado"));
            }
        }
        else
        {
            echo json_encode(array("codigo" => 400, "result" => "E-mail do cliente não encontrado"));

        }
    }

    private function validaCliente($param)
    {
        $retorno = false;

        $dbCliente = new clienteModel();
        $val = $dbCliente->consultaCliente(null, null, null, null, $param, null, null, null);

        if (count($val) >= 1)
        {
            $retorno = true;
        }

        return $retorno;
    }

    public function getListaTitulo()
    {
        header('Content-Type: application/json');

        $acesso = new autenticaControllerForaHelper();
        $token = $acesso->entrar(apache_request_headers());

        if ($token == true)
        {

            $_POST = json_decode($_POST['texto'][0], true);

            $codigoCliente = $_POST['CREDOR'];
            $codigoTitulo = $_POST['CODIGO'];

            if ((!empty($codigoCliente)) && (!empty($codigoTitulo)))
            {

                $dbTitulo = new tituloModel();
                $titulo = $dbTitulo->consultaTitulo(
                    null,
                    array(
                        "codigo_lancamento as codigo" => "",
                        "codigo_cliente as credor" => "",
                        "pagamento" => ""
                    ),
                    null,
                    null,
                    "codigo_lancamento = {$codigoTitulo}", "AND codigo_cliente = {$codigoCliente}",
                    null,
                    null
                );

                if (count($titulo[0]) > 0)
                {
                    echo json_encode(array("codigo" => 200, "codigoTitulo" => $titulo[0]['codigo'], "codigoCliente" => $titulo[0]['credor'], "pagamento" => $titulo[0]['pagamento']));
                }
                else
                {
                    echo json_encode(array("codigo" => 800, "result" => "Nenhum resultado encontrado."));
                }
            }
            else
            {
                echo json_encode(array("codigo" => 400, "result" => "Todos os parâmetros são obrigatorios."));
            }
        }
        else
        {
            echo json_encode(array("codigo" => 400, "result" => "Token da aplicação incorreto."));
        }
    }

    public function getListaTituloPeriodo()
    {
        header('Content-Type: application/json');

        $acesso = new autenticaControllerForaHelper();
        $token = $acesso->entrar(apache_request_headers());

        $conversao = new conversaoHelper();

        if ($token == true)
        {
            $periodo = json_decode($_POST['texto']['periodo'], true);

            $dataInicial = $periodo['dataInicial'];
            $dataFinal = $periodo['dataFinal'];

            if ((!empty($dataInicial)) && (!empty($dataFinal)))
            {

                $dbTitulo = new tituloModel();

                $titulo = $dbTitulo->consultaTitulo(
                    null,
                    array(
                        "codigo_lancamento as codigo" => "",
                        "codigo_cliente as credor" => "",
                        "cod_tit as codTit" => "",
                        "valor" => "",
                        "pagamento" => ""
                    ),
                    null,
                    null,
                    "data_emissao >= '" . $conversao->convDataAmericano($dataInicial) . "'",
                    "AND data_emissao <= '" . $conversao->convDataAmericano($dataFinal) . "' AND pagamento = ''",
                    null,
                    null
                );

                if (count($titulo) > 0)
                {
                    echo json_encode(array("codigo" => 200, "result" => $titulo));
                }
                else
                {
                    echo json_encode(array("codigo" => 800, "result" => "Nenhum resultado encontrado."));
                }
            }
            else
            {
                echo json_encode(array("codigo" => 400, "result" => "Todos os parâmetros são obrigatorios."));
            }
        }
        else
        {
            echo json_encode(array("codigo" => 400, "result" => "Token da aplicação incorreto."));
        }
    }

    private function validaTitulo($param)
    {
        $retorno = false;

        $dbTitulo = new tituloModel();
        $val = $dbTitulo->consultaTitulo(null, null, null, null, $param, null, null, null);

        if (count($val) >= 1)
        {
            $retorno = true;
        }

        return $retorno;
    }

    private function enviarBoletoS3($dataArquivo, $nomeArquivo)
    {
        $bucket = model::configuracao();

        require_once(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');
        $aws = new apiAws();
        $retorno = $aws->upload($dataArquivo, $nomeArquivo, $bucket['bucketAction']['bucketPastaBoleto'], 'publico');

        return $retorno;
    }

    private function deleteBoletoS3($nomeArquivo)
    {
        $bucket = model::configuracao();

        require_once(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');
        $aws = new apiAws();
        $retorno = $aws->delete($nomeArquivo, $bucket['bucketAction']['bucketPastaBoleto']);

        return $retorno;
    }

    private function enviarEmail($destinatario, $assunto, $conteudo, $anexo)
    {
        $email = new emailHelper();
        $retorno = $email->setDestinatarios($destinatario)
            ->setNomeRemetente('Portal Rensoftware')
            ->setRemetente('info@rensoftware.com.br')
            ->setAssunto($assunto)
            ->setMensagem($conteudo)
            ->setAnexo($anexo)
            ->enviar();

        return $retorno;
    }
}

