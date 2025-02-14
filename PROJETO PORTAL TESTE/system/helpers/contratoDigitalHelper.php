<?php

class contratoDigitalHelper
{
    /**************************/
    private $header = [];
    /**************************/
    /**************************/
    private $urlBase = "";
    /**************************/
    /**************************/
    private $url = "";
    /**************************/
    /**************************/
    public $getParameter = "";
    /**************************/
    /**************************/
    private $dados = [];
    /**************************/
    /**************************/
    private $customerequest = "GET";
    /**************************/
    public $erroResponseCode = '';
    /**************************/
    // Construtor recebendo as configurarões iniciais
    public function __construct()
    {
        $this->header = [
            "Content-Type: application/json",
            "Accept: application/json",
        ];

        $this->urlBase = Model::configuracao()["d4sign"]['urlBase'];
        $this->getParameter = Model::configuracao()["d4sign"]['getParameterToken'];
    }

    // Este método tem a função de listar todos os cofres criados
    public function listandoTodosOsCofres($url)
    {
        if ($url != "") {
            return $this->consumirApi("GET", $url)->enviar();
        }
        return false;
    }

    // Este método tem a função de listar todos os documentos
    public function listandoTodosOsDocumentos($url)
    {
        if ($url != "") {
            return $this->consumirApi("GET", $url)->enviar();
        }
        return false;
    }

    public function consultarSaldoDeCreditoDaContaD4sign($url)
    {
        if ($url != "") {
            return $this->consumirApi("GET", $url)->enviar();
        }
        return false;
    }

    // obter documento específico
    public function obterDocumentoEspecifico($url)
    {
        if ($url != "") {
            return $this->consumirApi("GET", $url)->enviar();
        }
        return false;
    }

    public function baixarDocumentoEspecifico($url)
    {
        if ($url != "") {
            return $this->consumirApi("POST", $url)->enviar();
        }
        return false;
    }

    // obter todos os documentos de um cofre
    public function obterDocumentosDeUmCofre($url)
    {
        if ($url != "") {
            return $this->consumirApi("GET", $url)->enviar();
        }
        return false;
    }

    // obter todos os documentos de um determinado status
    public function obterDocumentosDeUmStatusEspecifico($url)
    {
        if ($url != "") {
            return $this->consumirApi("GET", $url)->enviar();
        }
        return false;
    }

    // Esta método tem a função de cadastrar um signatário
    public function cadastrarSignatario($url, $dados)
    {
        if ($url != "" && !empty($dados)) {
            return $this->consumirApi("POST", $url, $dados)->dadosJson()->enviar();
        }
        return false;
    }

    // Esta método tem a função de alterara um signatário
    public function alterarSignatario($url, $dados)
    {
        if ($url != "" && !empty($dados)) {
            return $this->consumirApi("POST", $url, $dados)->dadosJson()->enviar();
        }
        return false;
    }

    // Esta método tem a função de remover um signatário
    public function removerSignatario($url, $dados)
    {
        if ($url != "" && !empty($dados)) {
            return $this->consumirApi("POST", $url, $dados)->dadosJson()->enviar();
        }
        return false;
    }

    // Esta método tem a função de listar todos os signatários de um documento
    public function listarSignatarioDeUmDocumento($url)
    {
        if ($url != "") {
            return $this->consumirApi("GET", $url)->enviar();
        }
        return false;
    }

    // Esta método tem a função de enviar um documento para os signatários assinar
    public function signatarioAssinarDoc($url, $dados)
    {
        if ($url != "" && !empty($dados)) {
            return $this->consumirApi("POST", $url, $dados)->dadosJson()->enviar();
        }
        return false;
    }

    // Esta método tem a função de reenviar um link de assinatura para um determinado signatario
    public function reenviandoLinkDeAssinatura($url, $dados)
    {
        if ($url != "" && !empty($dados)) {
            return $this->consumirApi("POST", $url, $dados)->dadosJson()->enviar();
        }
        return false;
    }

    // lsita todos os templates de um determinado cofre
    public function listaTodosOsTemplate($url)
    {
        if ($url != "") {
            return $this->consumirApi("POST", $url)->enviar();
        }
        return false;
    }

    // Cadastrando documentos a partir de um template
    public function cadastrarDocApartirDeUmTemplateExistente($url, $dados)
    {
        if ($url != "" && !empty($dados)) {
            return $this->consumirApi("POST", $url, $dados)->dadosJson()->enviar();
        }
        return false;
    }

    // Este método tem a função de realizar todo o fluxo de assinatura da D4sign, ou seja, todo o processo de assinatura de um contrato
    public function realizarFluxoDeAssinaturaD4sign($dadosClientes = [])
    {
        try {
            ini_set('max_execution_time', 0);

            if (count($dadosClientes) < 1) {
                return false;
            }

            //Dados de configuração padrão
            $configuracaoPadrao = [
                "contratoDigital" => [
                    "cofrePadrao" => Model::configuracao()["d4sign"]['contratoDigital']['cofrePadrao'],
                    "nomeDocumento" => Model::configuracao()["d4sign"]['contratoDigital']['nomeDocumento'],
                    "codigoTemplate" => Model::configuracao()["d4sign"]['contratoDigital']['codigoTemplate'],
                    "msgDeAssinatura" => "Olá {$dadosClientes['dadosContrato']['nome']}, temos um documento para você assinar"
                ],

                "outro" => [],
            ];

            // verifica se tem saldo para a conta atual, caso o limite de saldo seja ugual ao limite de envio atingido, isso indica que não tem mais saldo
            // nesse caso você não pode enviar um documento
            $retornoSaldo = $this->consultarSaldoDeCreditoDaContaD4sign("account/balance");
            $retornoSaldo = json_decode($retornoSaldo, true);

            if ((int)$retornoSaldo['credit'] == (int)$retornoSaldo['sent'] || (int)$retornoSaldo['credit'] == 0) {
                $msgMotivoEmail = "O limite de créditos de envios de contrato digital foi atingidos na D4Singn. Cliente: {$dadosClientes['dadosContrato']['codigo']} e revenda: {$dadosClientes['dadosContrato']['representante_codigo']}";

                $this->erroResponseCode = "codigo 50";
                $this->enviarEmailInformativoDeErroDeContratoDigita('', $msgMotivoEmail);

                return false;
            }

            $limiteQuaseAtingido = ((int)$retornoSaldo['credit'] - (int)$retornoSaldo['sent']);

            if ($limiteQuaseAtingido >= 1 && $limiteQuaseAtingido <= 5) {
                $resultadoOperacao = ($limiteQuaseAtingido + 1);
                $msgMotivoEmail = "O limite de créditos de envios de contrato digital está prestes a expirar no D4Singn com o limite de {$resultadoOperacao} envios";
                $TituloMotivoEmail = 'D4Sign - Limite de crédito prestes a atingir';
                $this->enviarEmailInformativoDeErroDeContratoDigita($TituloMotivoEmail, $msgMotivoEmail);
            }

            // //processo de buscar um documento(template) padrão em um determianado cofre
            if (count($dadosClientes['dadosContrato']) < 1) {
                $msgMotivoEmail = "Dados de contrato inválidos para o envio de assinatura digital para o D4Sign";

                $this->enviarEmailInformativoDeErroDeContratoDigita('', $msgMotivoEmail);

                return false;
            }

            $conversao = new conversaoHelper();
            $cpf_cnpj = $conversao->soNumero($dadosClientes['dadosContrato']['cnpjCpf']);
            $retornoDocumento = $this->cadastrarDocApartirDeUmTemplateExistente(
                "documents/{$configuracaoPadrao['contratoDigital']['cofrePadrao']}/makedocumentbytemplate",
                [
                    "name_document" => "{$configuracaoPadrao['contratoDigital']['nomeDocumento']}",
                    "templates" => [
                        "{$configuracaoPadrao['contratoDigital']['codigoTemplate']}" => [
                            "razaoSocialCliente" => $dadosClientes['dadosContrato']['razao'],
                            "numeroCnpjCpfCliente" => $dadosClientes['dadosContrato']['cnpjCpf'],
                            "numeroInscricaoEstadualCliente" => $dadosClientes['dadosContrato']['inscricaoEstadual'],
                            "enderecoCliente" => $dadosClientes['dadosContrato']['endereco'],
                            "numeroEnderecoCliente" => $dadosClientes['dadosContrato']['numeroEndereco'],
                            "cidadeCliente" => $dadosClientes['dadosContrato']['cidadeCliente'],
                            "estadoCliente" => $dadosClientes['dadosContrato']['ufCliente'],
                            "estadoSiglaCliente" => $dadosClientes['dadosContrato']['ufSiglaCliente'],
                            "nomeCliente" => $dadosClientes['dadosContrato']['responsavelNome'],
                            "numeroRgCliente" => $dadosClientes['dadosContrato']['responsavelRg'],
                            "numeroCpfCliente" => $dadosClientes['dadosContrato']['responsavelCpf'],
                            "dataAtual" => date("d/m/Y"),
                            "diaAssinatura" => date('d'),
                            "mesAssinaturaExtenso" => $conversao->retornarMesExtenso(date('m')),
                            "anoAssinaturaCliente" => date('Y'),
                            "cpf_cnpj" => (strlen($cpf_cnpj) == 11) ? "CPF" : "CNPJ"
                        ]
                    ]
                ]
            );
            $retornoDocumento = json_decode($retornoDocumento, true);

            if ($retornoDocumento == false) {

                $msgMotivoEmail = "Não foi possível criar um documento para assintura no D4Sign - Erro na criação de um documento com base em um template";
                $this->enviarEmailInformativoDeErroDeContratoDigita('', $msgMotivoEmail);

                $msgMotivoErro = "Não foi possível criar um contrato digital para o cliente informado, tente novamento ou entre em contato com a Matriz";
                $this->cadastrarAtividaProspect($dadosClientes['dadosContrato']['representante_codigo'], $dadosClientes['dadosContrato']['codigo_cliente_web'], $dadosClientes['dadosContrato']['codigo_pedido'], $msgMotivoErro);
                $this->erroResponseCode = "codigo 51";
                return false;
            }

            if (count($dadosClientes['dadosSignatario']) < 1) {

                $msgMotivoEmail = "Sem cliente para um envio de contrato no D4Sign";
                $this->enviarEmailInformativoDeErroDeContratoDigita('', $msgMotivoEmail);

                $msgMotivoErro = "Não foi possível criar um contrato digital para este cliente, verifique seus dados e tente novamente";
                $this->cadastrarAtividaProspect($dadosClientes['dadosContrato']['representante_codigo'], $dadosClientes['dadosContrato']['codigo_cliente_web'], $dadosClientes['dadosContrato']['codigo_pedido'], $msgMotivoErro);
                $this->erroResponseCode = "codigo 52";
                return false;
            }

            //Criando um signatário( Cliente)
            $resultadoCadastro = $this->cadastrarSignatario(
                "documents/{$retornoDocumento['uuid']}/createlist",
                [
                    "signers" => [
                        $dadosClientes['dadosSignatario']
                    ],
                ]
            );
            $resultadoCadastro = json_decode($resultadoCadastro, true);

            if ($resultadoCadastro == false) {
                $msgMotivoEmail = "Não foi possível criar um assinante no D4Sign para o cliente de codigo: {$dadosClientes['dadosContrato']['codigo']}";
                $this->enviarEmailInformativoDeErroDeContratoDigita('', $msgMotivoEmail);

                $msgMotivoErro = "Não foi possível criar um contrato digital para este cliente, verifique seus dados e tente novamente";
                $this->cadastrarAtividaProspect($dadosClientes['dadosContrato']['representante_codigo'], $dadosClientes['dadosContrato']['codigo_cliente_web'], $dadosClientes['dadosContrato']['codigo_pedido'], $msgMotivoErro);
                $this->erroResponseCode = "codigo 53";
                return false;
            }

            //Enviando um documento criado com o processo acima
            $resultadoAssinatura = $this->signatarioAssinarDoc(
                "documents/{$retornoDocumento['uuid']}/sendtosigner",
                [
                    "message" => "{$configuracaoPadrao['contratoDigital']['msgDeAssinatura']}",
                    "skip_email" => "0",
                    "workflow" => "0",
                ]
            );
            $resultadoAssinatura = json_decode($resultadoAssinatura, true);

            if ($resultadoAssinatura == false) {
                $msgMotivoEmail = "Não foi possível criar um assinante para o documento informado no D4Sing";
                $this->enviarEmailInformativoDeErroDeContratoDigita('', $msgMotivoEmail);

                $msgMotivoErro = "Este cliente está impossibilitado de receber o contrato digital, por favor entre em contato com a Matriz";
                $this->cadastrarAtividaProspect($dadosClientes['dadosContrato']['representante_codigo'], $dadosClientes['dadosContrato']['codigo_cliente_web'], $dadosClientes['dadosContrato']['codigo_pedido'], $msgMotivoErro);
                $this->erroResponseCode = "codigo 53";
                return false;
            }

            //Listando um documento criado pelo processo acima
            $retornoDocumentoUrl = $this->obterDocumentoEspecifico("documents/{$retornoDocumento['uuid']}"); // Relevância: caso queira obter o status do documento
            $retornoDocumentoUrl = json_decode($retornoDocumentoUrl, true);
            if ($retornoDocumentoUrl == false) {
                $msgMotivoEmail = "Não foi possível obter o documento informado no D4Sing";
                $this->enviarEmailInformativoDeErroDeContratoDigita('', $msgMotivoEmail);

                $msgMotivoErro = "Não foi possível gerar um contrato digital para o cliente informado, entre em contato com a Matriz";
                $this->cadastrarAtividaProspect($dadosClientes['dadosContrato']['representante_codigo'], $dadosClientes['dadosContrato']['codigo_cliente_web'], $dadosClientes['dadosContrato']['codigo_pedido'], $msgMotivoErro);
                $this->erroResponseCode = "codigo 54";
                return false;
            }

            return $arrayDadosAssinatura = [
                "chave_contrato_documento" => $retornoDocumentoUrl[0]['uuidDoc'],
                "data_geracao" => date("Y-m-d"),
                "data_assinatura" => null,
                "key_signer_d4sign_cliente" => $resultadoCadastro['message'][0]['key_signer'],
                "email_signer_d4sign_cliente" => $resultadoCadastro['message'][0]['email'],
                "status" => $retornoDocumentoUrl[0]["statusId"], //1 - Processando, 2 - Aguardando Signatários, 3 - Aguardando Assinaturas, 4 - Finalizado, 5 - Arquivado, 6 - Cancelado
            ];
        } catch (\Exception $e) {
            $msgMotivoEmail = "Erro no processo de envio de assinatura digital. Erro: {$e}";
            $this->enviarEmailInformativoDeErroDeContratoDigita('', $msgMotivoEmail);

            $msgMotivoErro = "erro ao gerar um contrato digital para o cliente informado, entre em contato com a Matriz";
            $this->cadastrarAtividaProspect($dadosClientes['dadosContrato']['representante_codigo'], $dadosClientes['dadosContrato']['codigo_cliente_web'], $dadosClientes['dadosContrato']['codigo_pedido'], $msgMotivoErro);
            $this->erroResponseCode = "codigo 55";
            return false;
        }
    }

    private function enviarEmailInformativoDeErroDeContratoDigita($titulo = '', $msgMotivo)
    {
        try {
            $enviaEmailReportantoErroContratoDigitalD4Sign = new emailHelper();

            if ($titulo != '') {
                $tituloMsg = $titulo;
            } else {
                $tituloMsg = "Erro ao enviar um contrato digital para assinatura no D4Sing";
            }
            $conteudoMsg = $msgMotivo;
            $listaEmails = [
                "ramom@rensoftware.com.br",
                "thiago.barros@rensoftware.com.br",
                "jornilson.menezes@rensoftware.com.br"
            ];
            $enviarParaCliente = $enviaEmailReportantoErroContratoDigitalD4Sign->setDestinatarios($listaEmails)->setRemetente('info@rensoftware.com.br')->setAssunto($tituloMsg)->setMensagem($conteudoMsg)->enviarSmtp();
        } catch (\Exception $e) {

            return false;
        }
    }

    private function retornoAssinaturaWebhook()
    {
        //retorno webhook
        $arrayDadosRetornoWebhook = json_decode(file_get_contents('php://input'), true);
        return $arrayDadosRetornoWebhook;
    } // Baixar o documento, depois que finalizar o webhook

    private function cadastrarAtividaProspect($codigoRepresentante, $codigoProspect, $codigoPedido, $msg)
    {
        $AtividadeProspect = new eventosProspectModel();

        try {

            $dadosCadastrarAtividade = [
                "data_cad" => date('Y-m-d H:i:s'),
                "codigo_entidade" => $codigoRepresentante,
                "codigo_usuario" => 1,
                "codigo_prospect" => $codigoProspect,
                "codigo_pedido" => $codigoPedido,
                "titulo" => "Não foi possível enviar o contrato digital para assinatura",
                "descricao" => $msg,
                "codigo_status" => 10,
                "data_prevista" => '',
                "tipo_evento" => 1,
                "status" => 1
            ];

            $resultadoCad = $AtividadeProspect->insert(null, $dadosCadastrarAtividade);

            if ($resultadoCad == true) {
                return true;
            } else {
                return false;
            }
        } catch (\Exception $e) {

            return false;
        }
    }


    //ESTA PARTE TRATA SOMENTO DAS REQUISIÇÕES DAS URL, OU SEJA, O FUNCIONAMENTO DESTA CLASSE, ENVIO, REQUISIÇÕES, VIA API.
    //ACIMA DELA, TEMOS SOMENTO OS RECURSSOS, OS METODOS QUE REALIZARÃO AS REQUISIÇÕES.
    //ESTA PARTE NÃO PODE SER ALTERADA DE MANEIRA NENHUMA, POR CONSEQUENCIA, O MAL FUNCIONAMENTO DA CLASSE 
    //E A QUEBRA DE TODO O PROCESSO.
    private function consumirApi($type = "GET", $url = "", $dados = [])
    {
        if ($type == "") {
            return false;
        }

        $this->customerequest = $type;
        $this->url = $url;
        $this->dados = $dados;

        return $this;
    }

    public function dadosJson()
    {
        $this->dados = json_encode($this->dados);
        return $this;
    }

    public function dadosQueryBuilder()
    {
        $this->dados = http_build_query($this->dados);
        return $this;
    }

    public function headerRequest($arrayHeader)
    {
        $this->header = array_merge($this->header, $arrayHeader);
        return $this;
    }

    public function requisitarApiServico($dados = [])
    {
        $url = Model::configuracao()["urlApi"]['apiServico'];
        $this->urlBase = "{$url}/easyRen/confirmaAssinaturaContrato";
        $this->getParameter = '';

        $this->header = [
            "Content-Type: application/x-www-form-urlencoded",
        ];

        if (count($dados) < 1) {
            return false;
        }

        $resultadoRequisicao = $this->consumirApi("POST", "", $dados)->dadosQueryBuilder()->enviar();

        if ($resultadoRequisicao == false) {
            return false;
        }

        return $resultadoRequisicao;
    }

    public function enviar()
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $this->urlBase . $this->url . $this->getParameter,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $this->customerequest,
            CURLOPT_POSTFIELDS => $this->dados,
            CURLOPT_HTTPHEADER => $this->header,
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {

            return false;
        } else {

            return $response;
        }
    }
}
