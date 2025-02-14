<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class api extends ControllerLogin
{
    public function contato()
    {
        header("Content-Type: text/html; charset=UTF-8", true);

        $token_app = apache_request_headers()["token_app"];

        $dados = file_get_contents('php://input');
        $dados = str_replace(array('\n', '\r'), " ", $dados);
        $requestBody = json_decode($dados, true);

        foreach ($requestBody as $keyBody => $valorBody)
        {
            $requestEmail = $valorBody['email'];
            $requestNome = strip_tags($valorBody['nome']);
            $requestTelefone = strip_tags($valorBody['telefone']);
            $requestNomeProduto = strip_tags($valorBody['produto']);
            $requestAssunto = strip_tags($valorBody['assunto']);
            $requestMensagem = strip_tags($valorBody['mensagem']);
            $requestCidade = strip_tags($valorBody['cidade']);
            $requestEstado = strip_tags($valorBody['estado']);
            $requestCodCidade = $valorBody['codcidade'];
            $requestCoduf = $valorBody['coduf'];
        }

        $logs = new logsAplicacaoHelper();
        $token = new conversaoHelper();
        $db = new Model();

        $listaApp = $db->read(null, null, 'aplicativo', null, 'token = ' . '"' . $token_app . '"', null, null, null);

        if (count($listaApp) > 0)
        {
            if ($requestBody)
            {
                if ($requestEmail != "")
                {
                    if ($this->GetParam('keyPram'))
                    {
                        if ($this->GetParam('keyPram') == "produto")
                        {
                            $tipoAcaoNotficacao = 11;
                            $aba = "Soluções";
                            $tipoContato = 1;
                            $titulo = "Interessado no produto {$requestNomeProduto}";
                            $descricao = "Interessado no produto {$requestNomeProduto}";
                        }

                        if ($this->GetParam('keyPram') == "representante")
                        {
                            $tipoAcaoNotficacao = 10;
                            $aba = "Representante";
                            $tipoContato = 2;
                            $titulo = "Interessado em representar a Rensoftware";
                            $descricao = "Tenho interese em ser representante Rensoftware";
                        }

                        if ($this->GetParam('keyPram') == "contato")
                        {
                            $tipoAcaoNotficacao = 9;
                            $aba = "Contato Site";
                            $tipoContato = 3;
                            $titulo = $requestAssunto;
                            $descricao = $requestMensagem;
                            $requestCodCidade = 8;
                            $requestCoduf = 27;
                        }

                        if ($this->GetParam('keyPram') == "trabalheConosco")
                        {
                            $tipoAcaoNotficacao = 13;
                            $aba = "Trabalhe Conosco";
                            $tipoContato = 4;
                            $titulo = "Interessado a uma vaga de emprego.";
                            $descricao = "Interessado a uma vaga de emprego.";
                            $requestCodCidade = 8;
                            $requestCoduf = 27;
                        }

                        if ($this->GetParam('keyPram') == "suporte")
                        {
                            $tipoAcaoNotficacao = 12;
                            $aba = "Suporte";
                            $tipoContato = 5;
                            $titulo = "{$requestAssunto}";
                            $descricao = $requestMensagem;
                            $requestCodCidade = 8;
                            $requestCoduf = 27;
                        }

                        $aplicativo = $listaApp[0]['nome'];
                        $tokenAplicativo = $listaApp[0]['token'];
                        $valorToken = $token->GeraToken(21);

                        $db->insert(
                            "contato",
                            array(
                                "data_cad" => $this->DataHora(),
                                "nome" => $requestNome,
                                "email" => strtolower($requestEmail),
                                'codigo_estado' => $requestCoduf,
                                'codigo_cidade' => $requestCodCidade,
                                "telefone" => $requestTelefone,
                                "aplicativo" => $aplicativo,
                                "token_app" => $tokenAplicativo,
                                "tipo_contato" => $tipoContato,
                                "dados" => $dados,
                                "token" => $valorToken,
                                "status" => 1
                            )
                        );

                        $codigoContato = $db->read(null, array('MAX(codigo)' => ''), 'contato', null, null, null, null, null);

                        $db->insert(
                            "atividadeContato",
                            array(
                                "data_cad" => $this->DataHora(),
                                "codigo_contato" => $codigoContato[0]['MAX(codigo)'],
                                "tipo_atividade" => $tipoContato,
                                "email" => strtolower($requestEmail),
                                "email_mod" => strtolower($requestEmail),
                                "dados_mod" => $dados,
                                "titulo" => $titulo,
                                "descricao" => $descricao,
                                "codigo_status" => 16,
                                "status_visivil" => 0,
                                "status" => 1,
                                "token_contato" => $valorToken
                            )
                        );

                        $db->insert(
                            "relStatusContatoRepresentante",
                            array(
                                "tokenContato" => $valorToken,
                                "codigoStatusAtendimento" => -1
                            )
                        );


                        $notificacao = new notificacaoHelper();
                        $notificacao->enviar(
                            $tipoAcaoNotficacao,
                            $titulo,
                            $titulo,
                            "Rensoftware informa: {$requestNome} de {$requestCidade} - {$requestEstado}, Entrou em contato pelo site. Na aba {$aba}",
                            "Rensoftware informa: {$requestNome} de {$requestCidade} - {$requestEstado}, Entrou em contato pelo site. Na aba {$aba}",
                            null,
                            null,
                            null,
                            null
                        );


                        $retorno = array("codigo" => 200, "dataCadastro" => $this->DataHoraBr(), "verificacao" => true, "mensagem" => "Sucesso", "token" => $valorToken);
                        $logs->gravarLogs("api@rensoftware.com.br", $tipoAcao = 'ACESSO API', $acao = 'INSERIU REGISTRO - APP = ' . $token_app . ' ');
                    }
                    else
                    {
                        $retorno = array("codigo" => 400, "dataCadastro" => $this->DataHoraBr(), "verificacao" => false, "mensagem" => "keyPram null");
                        $logs->gravarLogs("api@rensoftware.com.br", $tipoAcao = 'ACESSO API', $acao = 'TENTATIVA DE INSERÇÃO DE REGISTRO "keyPram null" - APP = ' . $token_app . ' ');
                    }
                }
                else
                {
                    $retorno = array("codigo" => 400, "dataCadastro" => $this->DataHoraBr(), "verificacao" => false, "mensagem" => "email null");
                    $logs->gravarLogs("api@rensoftware.com.br", $tipoAcao = 'ACESSO API', $acao = 'TENTATIVA DE INSERÇÃO DE REGISTRO "email null" - APP = ' . $token_app . ' ');
                }
            }
            else
            {
                $retorno = array("codigo" => 400, "dataCadastro" => $this->DataHoraBr(), "verificacao" => false, "mensagem" => "array não exite");
                $logs->gravarLogs("api@rensoftware.com.br", $tipoAcao = 'ACESSO API', $acao = 'TENTATIVA DE INSERÇÃO DE REGISTRO "array não exite" - APP = ' . $token_app . ' ');
            }
        }
        else
        {
            $retorno = array("dataCadastro" => $this->DataHoraBr(), "verificacao" => false, "mensagem" => "Erro no token_app");
            $logs->gravarLogs("api@rensoftware.com.br", $tipoAcao = 'ACESSO API', $acao = 'TENTATIVA DE INSERÇÃO DE REGISTRO "Erro no token_app"');
        }

        echo json_encode($retorno);
    }

    public function getUrl()
    {
        header('Content-Type: application/json');

        $acesso = new autenticaControllerForaHelper();
        $permissao = $acesso->entrar(apache_request_headers());

        if ($permissao == true)
        {
            $url = new Model();
            $listaUrl = $url->read(
                null,
                array(
                    "url.nome" => "",
                    "url.time" => "",
                    "url.email" => "",
                    "url.senha_email" => "",
                    "url.status" => ""
                ),
                "url",
                null,
                "url.status = 1",
                null,
                null,
                1
            );
            $retorno = array("msg" => $listaUrl);
        }
        else
        {
            $retorno = array("status" => 0, "retorno" => null, "msg" => "Acesso negado!");
        }

        echo json_encode($retorno, JSON_UNESCAPED_UNICODE);
    }

    public function setCompromisso()
    {
        header('Content-Type: application/json; charset=utf-8');

        $acesso = new autenticaControllerForaHelper();
        $permissao = $acesso->entrar(apache_request_headers());

        if ($permissao == true)
        {
            if ($_POST)
            {
                $compromisso = new compromissoModel();

                if ($_POST["status"] == 'limpa-tudo')
                {
                    $compromisso->delete("codigo != -1");

                    $retorno = array("status" => 200, "retorno" => true, "msg" => "Todos os dados foram excluídos com sucesso!");
                }
                else
                {
                    if (isset($_POST["codigoCompromisso"]))
                    {
                        $verComp = $compromisso->consultaCompromissoAll(null, null, null, null, "codigo_compromisso = {$_POST["codigoCompromisso"]}", null, null, null);

                        if (count($verComp) <= 0)
                        {
                            $compromisso->insert(
                                null,
                                array(
                                    "data_cad" => $this->DataHora(),
                                    "data_alt" => $this->DataHora(),
                                    "codigo_compromisso" => $_POST["codigoCompromisso"],
                                    "titulo" => $_POST["titulo"],
                                    "data_prevista" => $_POST["dataPrivista"],
                                    "data_conclusao" => $_POST["dataConclusao"],
                                    "grupo" => $_POST["grupo"],
                                    "dados" => $_POST["dados"],
                                    "cnpjCpfSolicitante" => $_POST["cnpjCpfSolicitante"],
                                    "status" => $_POST["status"],
                                    "ativo" => 1
                                )
                            );

                            $retorno = array("status" => 200, "retorno" => true, "msg" => "Cadastro efetuado com sucesso!");
                        }
                        else
                        {
                            $compromisso->update(
                                null,
                                array(
                                    "data_alt" => $this->DataHora(),
                                    "titulo" => $_POST["titulo"],
                                    "data_prevista" => $_POST["dataPrivista"],
                                    "data_conclusao" => $_POST["dataConclusao"],
                                    "grupo" => $_POST["grupo"],
                                    "dados" => $_POST["dados"],
                                    "cnpjCpfSolicitante" => $_POST["cnpjCpfSolicitante"],
                                    "status" => $_POST["status"]
                                ),
                                "codigo_compromisso = {$_POST["codigoCompromisso"]}"
                            );

                            $retorno = array("status" => 200, "retorno" => false, "msg" => "Atualização efetuada com sucesso!");
                        }
                    }
                    else
                    {
                        $retorno = array("status" => 400, "retorno" => false, "msg" => "Parâmetro codigoCompromisso não encontrado!");
                    }
                }
            }
            else
            {
                $retorno = array("status" => 400, "retorno" => false, "msg" => "Dados incompletos!");
            }
        }
        else
        {
            $retorno = array("status" => 400, "retorno" => false, "msg" => "Acesso negado!");
        }

        echo json_encode($retorno, JSON_UNESCAPED_UNICODE);
    }

    public function updateCompromisso()
    {
        header('Content-Type: application/json');

        $acesso = new autenticaControllerForaHelper();
        $permissao = $acesso->entrar(apache_request_headers());

        if ($permissao == true)
        {
            if ($_POST)
            {
                $compromisso = new compromissoModel();

                $compromisso->update(
                    null,
                    array(
                        "data_alt" => $this->DataHora(),
                        "titulo" => $_POST["titulo"],
                        "data_prevista" => $_POST["dataPrivista"],
                        "data_conclusao" => $_POST["dataConclusao"],
                        "grupo" => $_POST["grupo"],
                        "dados" => $_POST["dados"],
                        "status" => $_POST["status"]
                    ),
                    "codigo = {$_POST["codigoCompromisso"]}"
                );

                $retorno = array("status" => 200, "retorno" => true, "msg" => "Compromisso alterado com sucesso!");
            }
            else
            {
                $retorno = array("status" => 400, "retorno" => false, "msg" => "Dados incompleto!");
            }
        }
        else
        {
            $retorno = array("status" => 400, "retorno" => false, "msg" => "Acesso negado!");
        }

        echo json_encode($retorno, JSON_UNESCAPED_UNICODE);
    }

    public function setLogWebservice()
    {
        return true;
    }

    public function documento()
    {
        $this->view('api');
    }

    public function uf()
    {
        header('Content-Type: application/json');
        $acesso = new autenticaControllerForaHelper();
        $token = $acesso->entrar(apache_request_headers());

        if ($token == true)
        {
            $estado = new estadoModel();
            $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
            echo json_encode($listaEstado);
        }
        else
        {
            echo json_encode(array("codigo" => 400, "result" => "Token da aplicação incorreto."));
        }
    }

    public function cidade()
    {
        header('Content-Type: application/json');
        $acesso = new autenticaControllerForaHelper();
        $token = $acesso->entrar(apache_request_headers());
        $codigo_uf = apache_request_headers()["codigo_uf"];

        if ($token == true)
        {
            if ($codigo_uf != '')
            {
                $cidade = new cidadeModel();
                $listaCidade = $cidade->consultaCidade(null, null, null, null, "codigo != 0 and codigo_uf =" . $codigo_uf, null, null, null);
                echo json_encode($listaCidade);
            }
            else
            {
                echo json_encode("Informe o codigo_uf");
            }
        }
        else
        {
            echo json_encode(array("codigo" => 400, "result" => "Token da aplicação incorreto."));
        }
    }
}
