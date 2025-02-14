<?php

// ini_set('display_startup_errors', 1); ini_set('display_errors', 1); error_reporting(-1);

class perfilEmpresa extends Controller
{
    public function index_Action()
    {
        $cliente = new pessoaModel();
        $dados['perfilEmpresa'] = $cliente->consultaPerfilEmpresa($this->descriptografaParametro($this->getParam('empresa')));
       
        $this->View('perfilEmpresa', $dados);
    }

    public function infoVersaoAplicativo()
    {
        $aplicativosMaquina = new clienteModel();
        $at = $aplicativosMaquina->consultaInfoAtualizacao(null, null, null, null, 'cliente.token = "ch865i95scxf4vxq39wqh" and maquinasAtualizada.nome_maquina = "{' . $_POST['maquina'] . '}"', null, null, null);
        echo json_encode($at);
    }

    public function cliente()
    {
        $model = new Model();
        $tipoEntidade = $_SESSION['userData']['tipo_entidade'];
        $codigoEntidade = $_SESSION['dataEntidade'][0]['codigoEntidade'];

        if ($tipoEntidade != 2)
        {
            $cliente = new clienteModel();
            $verifica = $cliente->consultaCliente(null, ['representante_codigo' => ''], null, null, "token = '" . $this->descriptografaParametro($this->getParam('empresa')) . "'", null, null, null);

            if ($verifica[0]['representante_codigo'] != $codigoEntidade)
            {
                if ($codigoEntidade != 1)
                {
                    header("Location: /cliente/index/" . date('Y') . "/54/ac/2/msg/Você tentou acessar um cliente que não faz parte da sua carteira!/status/0");
                    exit;
                }
            }
        }

        //se for cliente
        if ($tipoEntidade == 2)
        {
            $codigoCliInfoTec = $codigoEntidade; //essa informação serve para buscar o codigo do cliente para busca as informações tecnicas dele. Ricardo Santos 18/06/2021
            $whereEmpresa = ' and codigo_cliente = ' . $codigoEntidade;

            $cliente = new pessoaModel();
            $dadosPessoaCliente = $cliente->consultaPessoa(null, null, null, null, "codigo_entidade = '" . $_SESSION['dataEntidade'][0]['codigoEntidade'] . "' and tipo_entidade = 2", null, null, null);
            $tokenCliente = $dadosPessoaCliente[0]['token_entidade'];
            $whereCadatroCliente = $tokenCliente;

            $whereGrupoEmpresa = 'cliente.token = "' . $tokenCliente . '"';
        }
        else
        {
            $cliente = new pessoaModel();
            $dadosPessoaCliente = $cliente->consultaPessoa(null, null, null, null, "token_entidade = '" . $this->descriptografaParametro($this->getParam('empresa')) . "'", null, null, null);
            $codigoCliente = $dadosPessoaCliente[0]['codigo_entidade'];

            $codigoCliInfoTec = $codigoCliente; //essa informação serve para buscar o codigo do cliente para busca as informações tecnicas dele. Ricardo Santos 18/06/2021

            $whereEmpresa = ' and codigo_cliente = ' . $codigoCliente;
            $whereCadatroCliente = $this->descriptografaParametro($this->getParam('empresa'));

            $whereGrupoEmpresa = 'cliente.token = "' . $dadosPessoaCliente[0]['token_entidade'] . '"';
        }

        //consulta dos boletos
        //se existir o filtro, filtra pelo ano selecionado senao pega só os do ano atual
        if ($this->getParam('ano'))
        {
            $filtro = ' and YEAR(data_vencimento) = ' . $this->getParam('ano');
        }
        else
        {
            $filtro = ' and YEAR(data_vencimento) = ' . date('Y');
        }

        // consulta boletos de clientes
        $financeiro = new tituloModel();
        $listaVencer = $financeiro->consultaTitulo(null, ['COUNT(codigo) as total' => ''], null, null, 'DATE(data_vencimento) < "' . date('Y-m-d') . '" ', ' AND pagamento = "0000-00-00"' . $whereEmpresa, null, null);
        $dados['listaVencer'] = $listaVencer;

        $dados['financeiro'] = $financeiro->consultaTituloControleFinanceiro(null, null, null, null, "status = 1 " . $whereEmpresa . $filtro, null, null, null);

        //consulta se o cliente possui uma chave de liberação por negociacao válidade
        $liberacao = new solicitacaoLiberacaoNegociacaoModel();
        $dados['chaveLiberacao'] = $liberacao->ultimaLicencaValida(null, null, null, null, 'codigo_cliente =' . $dadosPessoaCliente[0]['codigo_entidade'] . ' and date(validade_chave) >= "' . date('Y-m-d') . '" and status = 1', null, 'codigo desc', 1);

        //consulta dados de cadastro do cliente
        $cliente = new pessoaModel();
        $dados['perfilEmpresa'] = $cliente->consultaPerfilEmpresa($whereCadatroCliente);

        //consulta aplicativos e licenças
        $clienteAplicativo = new aplicativoModel();
        $dados['aplicativos'] = $clienteAplicativo->consultaClienteAplicativo(null, null, null, null, "clienteAplicativo.codigo_cliente = " . $dados['perfilEmpresa'][0]['codEntidade'], null, null, null);

        $grupo = new grupoEmpresaModel();
        $dadosGrupo = $grupo->consultaEmpresaRelacionada(null, null, null, null, $whereGrupoEmpresa, null, null, null);
        $lista = $grupo->consultaEmpresaRelacionada(null, null, null, null, "grupoEmpresa.codigo = '" . $dadosGrupo[0]['codigoGrupo'] . "'", null, null, null);
        $dados['listaEmpresaGrupo'] = $lista;

        $adendo = new adendoModel();
        $listaAdendo = $adendo->consultaAdendo(null, null, null, null, 'status = 1 and codigo_cliente =' . $dados['perfilEmpresa'][0]['codEntidade'], null, 'adendo.codigo desc', null);
        $dados['listaAdendo'] = $listaAdendo;

        //lista dispositivos do cliente cadastrados no scefocus
        if (count($dados['listaEmpresaGrupo']) > 0)
        {
            $codigoGrupo = $dados['listaEmpresaGrupo'][0]['codigoGrupo'];

            $url_send = model::configuracao()['urlApi']['sceFocus'];
            $token = model::configuracao()['autenticaApiSceFocus']['token_app'];

            $ch = curl_init($url_send . "{$codigoGrupo}");
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json", "Authorization:" . $token));
            $result = curl_exec($ch);

            $listaDevice = json_decode($result, true);
            $dados['listaDevice'] = $listaDevice;
        }

        $filtroAbaArquivosMobile = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $whereArquivos = " tokenCliente = '" . $dados['perfilEmpresa'][0]['token'] . "' and tipoArquivo = 2";

        if (isset($filtroAbaArquivosMobile['sincronizado']) != '')
        {
            $whereArquivos .= " and statusSincronizacao = " . intval($filtroAbaArquivosMobile['sincronizado']);
        }
        else
        {
            $whereArquivos .= " and statusSincronizacao = 0";
        }

        $integracaoArquivos = new IntegracaoMobileArquivosModel();
        $dados['listaArquivos'] = $integracaoArquivos->consultaArquivosDeIntegracao(null, null, null, null, $whereArquivos, null, 'codigo desc', 25);

        $whereArquivosSce = " tokenCliente = '" . $dados['perfilEmpresa'][0]['token'] . "' and tipoArquivo = 1";
        $dados['consultaUltimaAtualizacaoSce'] = $integracaoArquivos->consultaUltimaAtualizacaoSce(null, null, null, null, $whereArquivosSce, null, 'codigo desc', 1);
        
        $clienteDispositivoMobile = new clienteDispositivoMobileModel();
        $whereClienteAppMobile = "tokenCliente = '" . $dados['perfilEmpresa'][0]['token'] . "'";
        $resultadoQtdMaquinas = $clienteDispositivoMobile->clienteVerificaQtdMaquinas(null, null, null, null, $whereClienteAppMobile, null, null, null);
        $dados['resultadoQtdMaquinas'] = $resultadoQtdMaquinas;

        $videosModel = new videosTreinamentoGestorModel();
        $dados['videosTreinamentos'] = $videosModel->retornaStatusVideos();

        $clienteResultadoMobile = new clienteModel();
        $dados['responsavelCliente'] = $clienteResultadoMobile->consultaResponsavelCliente(" responsavelCliente.status != 2 and responsavelCliente.codigo_cliente = {$dados['perfilEmpresa'][0]['codEntidade']}");

        $whereInfoTec = "codigoCliente = {$codigoCliInfoTec}";
        $dados['responseInfoTec'] = $model->read(null, null, "informacaoTecnica", null, $whereInfoTec, null, "data_cad desc", null);

        // var_dump($dados['perfilEmpresa']);
        // exit;

        $this->View('perfilCliente', $dados);
    }

    public function alterarTokenMatriz()
    {
        $session = new GestorSession();
        $url = $_SERVER['HTTP_REFERER'];

        try
        {
            $token = $this->descriptografaParametro($this->GetParam('empresa'));
            $tokenMatriz = $_POST['tokenMatriz'];

            $where = "token = '{$token}' and codigo > 0";
            $model = new clienteModel();
            $model->update(null, ['tokenMatriz' => $tokenMatriz], $where);

            $session->toastSucesso("sucesso", "Token Matriz alterado com sucesso")->location($url)->toastShow();
        }
        catch (Exception $e)
        {
            $session->toastErro("erro", "Não foi possível gerar o Token Matriz para o cliente informado")->location($url)->toastShow();
        }
    }

    public function mostrarLogErrosForcaVendas()
    {
        $logIntegracaoForcaVenda = new logIntegracaoForcaVendaMobileModel();

        $codigoVenda = $this->GetParam('codigoVendas');
        $where = "codigoIntegracaoMobile_arquivos = {$codigoVenda}";
        $resultadoLog = $logIntegracaoForcaVenda->listarLogErroForcaVendas($where);

        $resultadoLogRetorno = [];
        if (count($resultadoLog) > 0)
        {
            foreach ($resultadoLog as $key => $valueLog)
            {
                $resultadoLogRetorno[] = [
                    "codigo" => $valueLog["codigo"],
                    "observacao" => $valueLog["observacao"],
                    "origem" => ($valueLog["origem"] == 1 ? "Desktop Integrador" : "Portal"),
                    "data_cad" => $valueLog["data_cad"],
                    "codigoIntegracaoMobile_arquivos" => $valueLog["codigoIntegracaoMobile_arquivos"],
                ];
            }
        }

        echo json_encode($resultadoLogRetorno);
    }

    public function ativarInativarDispositivos()
    {
        $empresa = $this->descriptografaParametro($this->getParam('empresa'));
        $whereClienteApp = " cliente.token = '{$empresa}' and cliApp.codigo_aplicativo = 28";
        $clienteResultadoMobile = new clienteModel();
        $resultadoClienteAplicativo = $clienteResultadoMobile->clienteAplicativo(null, null, null, null, $whereClienteApp, null, null, null);

        $where = "clienteDispositivoMobile.tokenCliente = '{$resultadoClienteAplicativo[0]['tokenCliente']}' and clienteDispositivoMobile.status = 1 and aparelhoFiscal = 'N'";
        $clienteDispositivoMobile = new clienteDispositivoMobileModel();
        $resultadoQtdMaquinas = $clienteDispositivoMobile->clienteVerificaQtdMaquinas(null, null, null, null, $where, null, null, null);

        $codigo = $this->descriptografaParametro($this->getParam('codigo'));
        if ((int)$resultadoClienteAplicativo[0]['quantidade_maquinas'] > count($resultadoQtdMaquinas))
        {
            $clienteDispositivoMobile->update(
                null,
                ['status' => 1, 'dataAtivacao' => date('Y-m-d')],
                "codigo = " . $codigo
            );

            $this->setAlertMsg(retornoProcessoHelper::sucesso("Sucesso", "Dispositivo ativado com sucesso"));
        }
        else
        {
            $this->setAlertMsg(retornoProcessoHelper::erro("Atenção", "Você está utilizando o número máximo de licenças contratadas, para ativar um novo disposito é necessário inativar um dos que estão em produção ou adquirir uma licença adicional."));
        }
    }

    public function inativarAtivarDispositivos()
    {
        $clienteDispositivoMobile = new clienteDispositivoMobileModel();
        $codigo = $this->descriptografaParametro($this->getParam('codigo'));
        $retorno = $clienteDispositivoMobile->update(
            null,
            ['status' => 0, 'dataAtivacao' => 0],
            "codigo = " . $codigo
        );
        if ($retorno)
        {
            $this->setAlertMsg(retornoProcessoHelper::sucesso("Sucesso", "Dispositivo inativado com sucesso"));
        }
        else
        {
            $this->setAlertMsg(retornoProcessoHelper::erro("Atenção", "Não foi possível inativar o dispositivo"));
        }
    }

    public function mudarStatusSincronizacao()
    {
        try
        {
            $codigo = $this->descriptografaParametro($this->getParam('codigo'));
            $valor = $this->getParam('sincronizado');

            $integracaoArquivos = new IntegracaoMobileArquivosModel();

            if ($valor == 'sim')
            {
                $data = [
                    "statusSincronizacao" => 0,
                    "dataIntegracao" => null,
                ];
            }
            else
            {
                $data = [
                    "statusSincronizacao" => 1,
                    "dataIntegracao" => date("Y-m-d H:i:s"),
                ];
            }

            $resultado = $integracaoArquivos->update(
                null,
                $data,
                "codigo = " . $codigo
            );

            if ($resultado == true)
            {
                $this->setAlertMsg(retornoProcessoHelper::sucesso(null, null, ""));
            }
            else
            {
                $this->setAlertMsg(retornoProcessoHelper::erro(null, null, ""));
            }
        }
        catch (Exception $e)
        {
            $resultado == false;
            $this->setAlertMsg(retornoProcessoHelper::erro(null, null, ""));
            $erro = $e->getMessage();
        }

        if ($resultado == false)
        {
            $this->erroLogAlteracaoStatusForcaDeVendas($erro, $codigo);
        }
    }

    private function erroLogAlteracaoStatusForcaDeVendas($msg, $codigo)
    {
        $logIntegracaoForcaVenda = new logIntegracaoForcaVendaMobileModel();

        $logIntegracaoForcaVenda->insert(null, [
            "observacao" => "Não foi possível alterar o status da sincronização " . $msg,
            "origem" => "2",
            "data_cad" => date('Y-m-d H:i:s'),
            "codigoIntegracaoMobile_arquivos" => $codigo,
        ]);
    }

    public function infoTecnica()
    {
        $erro = [];
        $fields = ['codigoCliente', 'contatoResponsavel', 'contatoTelefone',];
        foreach ($fields as $value)
        {
            if (empty($_POST[$value]))
            {
                $erro[] = $value;
            }
        }

        if (count($erro) > 0)
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Atenção",
                "descricao" => "Verifique todos os campos e tente novamente",
                "desktop" => false,
                "tipoMsg" => "erro",
                "ocultarAuto" => true,
                "tempoDuracao" => 8000,
                "redirecionamento" => null,
                "btnClose" => true
            );

            echo(json_encode($result));
            return $result;
            exit;
        }

        $model = new Model();
        $whereCli = "codigo = {$_POST["codigoCliente"]}";
        $resultCli = $model->read(null, null, "cliente", null, $whereCli);

        if (count($resultCli) < 1)
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Atenção",
                "descricao" => "Cliente inválido",
                "desktop" => false,
                "tipoMsg" => "erro",
                "ocultarAuto" => true,
                "tempoDuracao" => 8000,
                "redirecionamento" => null,
                "btnClose" => true
            );

            echo(json_encode($result));
            return $result;
            exit;
        }

        $dados['codigoCliente'] = $_POST["codigoCliente"];
        $dados['usuarioTecnico'] = $_SESSION['dataEntidade'][0]['codigoFuncionario'];
        $dados['nomeUsuarioTecnico'] = $_SESSION['dataEntidade'][0]['nome'];
        $dados['observacao'] = $_POST["observacao"];
        $dados['data_cad'] = date("Y-m-d H:i:s");

        $model->insert("informacaoTecnica", $dados);

        $model->update("cliente", [
            "contatoInfoTecResponsavel" => $_POST["contatoResponsavel"],
            "contatoInfoTecTelefone" => $_POST["contatoTelefone"],
        ], $whereCli);


        $url = $_SERVER['HTTP_REFERER'];
        $result = array(
            "tipo" => 2,
            "modal" => null,
            "titulo" => "Sucesso",
            "descricao" => "Informações técnica atualizadas com sucesso",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => true,
            "tempoDuracao" => 8000,
            "redirecionamento" => null,
            "btnClose" => true,
            "irPara" => $url
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    public function revenda()
    {
        //se for revenda
        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] != 1)
        {
            $cliente = new pessoaModel();
            $dadosPessoaRevenda = $cliente->consultaPessoa(null, null, null, null, "codigo_entidade = '" . $_SESSION['dataEntidade'][0]['codigoEntidade'] . "' and tipo_entidade = 1", null, null, null);
            $tokenRevenda = $dadosPessoaRevenda[0]['token_entidade'];
        }
        else
        {
            $tokenRevenda = $this->descriptografaParametro($this->getParam('empresa'));
        }

        $cliente = new pessoaModel();
        $dados['perfilEmpresa'] = $cliente->consultaPerfilEmpresa($tokenRevenda);

        //verifica se o usuario tem permissao de visualizar os dados cadastrais da revenda
        if ($this->verificaAction(44) == true)
        {
            //consulta comissao consolidado
            if ($this->getParam("ano") != '')
            {
                $ano = $this->getParam("ano");
            }
            else
            {
                $ano = date("Y");
            }

            $financeiro = new creditoRepresentanteModel();

            $whereComissao = "ref.anoReferencia = " . $ano . " and ref.codigoRevenda = " . $dados['perfilEmpresa'][0]['codEntidade'];
            $dados['financeiro'] = $financeiro->comissaoRepresentanteConsolidado2($whereComissao);
        }

        $this->View('perfilEmpresa/revenda', $dados);
    }

    public function detalheFinanceiroRevenda()
    {
        //se for cliente
        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] != 1)
        {
            $cliente = new pessoaModel();
            $dadosPessoaRevenda = $cliente->consultaPessoa(null, null, null, null, "codigo_entidade = '" . $_SESSION['dataEntidade'][0]['codigoEntidade'] . "' and tipo_entidade = 1", null, null, null);
            $tokenRevenda = $dadosPessoaRevenda[0]['token_entidade'];
        }
        else
        {
            $tokenRevenda = $this->descriptografaParametro($this->getParam('empresa'));
        }

        $cliente = new pessoaModel();
        $dados['perfilEmpresa'] = $cliente->consultaPerfilEmpresa($tokenRevenda);
        $anoConsulta = $this->getParam("ano");
        $mesConsulta = $this->getParam("mes");
        $entidadeConsulta = $dados['perfilEmpresa'][0]['codEntidade'];

        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        // $whereTitulos = 'un.codigo = '.$dados['perfilEmpresa'][0]['codEntidade']. " and ref.REF_ANO =".$this->getParam('ano'). " and ref.REF_MES =".$this->getParam('mes');
        // $listaTitulos = $tituloRevenda->creditoRevenda(null, null, null, null, $whereCredito, null, null, null);
        $tituloRevenda = new creditoRepresentanteModel();
        $whereTitulos = "t.codigoRevenda = {$entidadeConsulta} AND t.REF_ANO = '{$anoConsulta}' AND t.REF_MES = '{$mesConsulta}'";
        $dados['titulos'] = $tituloRevenda->creditoRevenda1($whereTitulos);
        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $debitoRevenda = new debitoRepresentanteModel();
        $whereDebito = "dr.CODI_REPRESENTANTE = {$entidadeConsulta} AND ref.REF_ANO = '{$anoConsulta}' AND ref.REF_MES =  '{$mesConsulta}'";
        $dados['debitoRevenda'] = $debitoRevenda->listaDebito(null, null, null, null, $whereDebito, null, null, null);
        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $creditoRevenda = new creditoRepresentanteModel();
        $whereCredito = "creditoRepresentante.CODI_REPRESENTANTE = {$entidadeConsulta} AND ref.REF_ANO = '{$anoConsulta}' AND ref.REF_MES  = '{$mesConsulta}'";
        $dados['creditoRevenda'] = $creditoRevenda->getCredito($whereCredito);
        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

        $this->View('perfilEmpresa/detalheFinanceiroRevenda', $dados);
    }

    public function downloadBoleto()
    {
        $this->statusImpressao($this->descriptografaParametro($this->getParam('codigo')));

        $bucket = model::configuracao();

        $awsDownload = new awsHelper();
        $awsDownload->setNomeArquivo($bucket['bucketAction']['pastaBoleto'] . '/' . $this->descriptografaParametro($this->getParam('arquivo')));
        $awsDownload->setNomeBucket($bucket['bucketAction']['bucketBoleto']);
        $awsDownload->baixar(60);
    }

    public function enviaBoletoEmail()
    {
        if (is_null($_POST['email']))
        {
            echo '/Favor informe pelo menos um endereço de email!';
            exit;
        }
        else
        {
            $url = null;
            $linkArquivoS3 = null;
            $nomeBoleto = null;
            $codigoBoleto = null;
            $listaDeEmail = $_POST['email'];

            if (!empty($_POST["urlBoletoSce"]))
            {
                $nomeBoleto = "Boleto_" . time() . rand(111111111, 999999999) .".pdf";
                $url = $_POST["urlBoletoSce"];
                $linkArquivoS3 = $_POST["urlBoletoSce"];
            }
            else
            {
                $nomeBoleto = $this->descriptografaParametro($_POST['nomeBoleto']);
                $codigoBoleto = $this->descriptografaParametro($_POST['codigoBoleto']);

                $bucket = model::configuracao();
                $awsDownload = new awsHelper();
                $awsDownload->setNomeArquivo($bucket['bucketAction']['pastaBoleto'] . '/' . $nomeBoleto . '');
                $awsDownload->setNomeBucket($bucket['bucketAction']['bucketBoleto']);
                $linkArquivoS3 = $awsDownload->linkArquivo();
                
                $url = $bucket["bucketAction"]['urlS3'] . $bucket['bucketAction']['bucketBoleto'] . '/' . $bucket['bucketAction']['pastaBoleto'] . '/' . $nomeBoleto;
            }

            $urlArquivo = $nomeBoleto;
            $urlR = file_get_contents($linkArquivoS3);
            file_put_contents($urlArquivo, $urlR);

            $dados['titulo'] = array(array("boleto" => $url));

            $renderiza = new renderHtmlHelper();
            $conteudo = $renderiza->render('templateEmail/financeiroBoletoCliente/boletoCliente', $dados);
            
            //manda email para o representante
            $this->contato = new emailHelper();
            $this->contato->setDestinatarios($listaDeEmail)
                ->setUsuarioEnvio('info@rensoftware.com.br')
                ->setSenha('inf1057')
                ->setNomeRemetente('Rensoftware desenvolvimento de sistemas')
                ->setRemetente('info@rensoftware.com.br')
                ->setAssunto("Infor Rensoftware")
                ->setMensagem($conteudo)
                ->setAnexo([$urlArquivo])
                ->enviar();

            unlink($urlArquivo);

            if (!empty($codigoBoleto))
            {
                $this->statusImpressao($codigoBoleto);
            }

            $result = array(
                "tipo" => 1,
                "modal" => false,
                "titulo" => "Concluído",
                "descricao" => "Boleto enviado com sucesso",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => "",
                "btnClose" => true,
                "irPara" => ""
            );

            $this->setAlertMsg($result);
            echo(json_encode($result));
        }
    }

    public function enviaSolicatacaoBoleto()
    {
        $codigoTitulo = $this->descriptografaParametro($this->getParam('key'));

        $dbTitulo = new Model();
        $dadosTitulo = $dbTitulo->read(
            null,
            array(
                'titulos.codigo as codigoTitulo' => '',
                'titulos.cod_tit' => '',
                'titulos.codigo_lancamento' => '',
                'titulos.data_emissao' => '',
                'titulos.data_vencimento' => '',
                'titulos.valor' => '',
                'cliente.codigo as codigoCliente' => '',
                'cliente.nome as nomeCliente' => '',
                'cliente.cnpjCpf' => '',
                'cidade.nome as nomeCidade' => '',
                'uf.sigla' => ''
            ),
            'titulos',
            'inner join cliente on cliente.codigo = titulos.codigo_cliente
                left  join cidade on cidade.codigo = cliente.cidade_codigo
                left  join uf on uf.codigo = cidade.codigo_uf',
            "titulos.codigo = {$codigoTitulo}",
            null,
            null,
            null
        );

        $dadosTitulo[0]['observacao'] = null;

        if ($_POST['observacao'] != '')
        {
            $dadosTitulo[0]['observacao'] = strip_tags($_POST['observacao']);
        }

        $dados['dadosTitulo'] = $dadosTitulo[0];

        //consulta o template de email padrão
        $renderiza = new renderHtmlHelper();
        $conteudo = $renderiza->render('templateEmail/financeiroBoletoCliente/solicitacaoBoleto', $dados);

        $notifica = model::configuracao()['solicitacaoBoleto'];

        //chama o helper de mandar email
        $email = new notificacaoHelper();
        $email->enviar(
            19,
            "Solicitação de boleto Rensoftware",
            "Solicitação de boleto Rensoftware",
            $conteudo,
            null,
            [$notifica['email']],
            null,
            null,
            null,
            $conteudo
        );


        $result = array(
            "tipo" => 1,
            "modal" => false,
            "titulo" => "Concluído",
            "descricao" => "Solicitação enviada com sucesso",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => "",
            "btnClose" => true,
            "irPara" => ""
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    private function statusImpressao($codigo)
    {
        //altera o status para impresso quando gerar pdf ou enviar boleto por email
        $financeiro = new tituloModel();
        $financeiro->update(
            null,
            array("data_alt" => $this->DataHora(), "status_impressao" => 1),
            "codigo_lancamento = " . $codigo
        );
    }

    public function setEmpresaGrupo()
    {
        $referer = $_SERVER["HTTP_REFERER"];

        //consulta os dados do usuario
        $senha = hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $_POST['senha']);
        $email = $_POST["email"];
        $whereUsuario = "usuario.email = '{$email}' AND usuario.senha = '{$senha}' AND cliente.cnpjCpf = '{$_POST["cnpj"]}'";

        $usuario = new usuarioModel();
        $dadosUsuario = $usuario->consultaUsuario(null, null, null, null, $whereUsuario, null, null, 1);

        if (count($dadosUsuario) > 0) //verifica se a empresa a ser adicionada ja esta vinculada a outro grupo
        {
            $relGrupo = new relGrupoEmpresaModel();
            $verifica = $relGrupo->consultaRelGrupoEmpresa(null, null, null, null, "token_empresa = '" . $dadosUsuario[0]['tokenCliente'] . "'", null, null, null);

            if (count($verifica) > 0)
            {
                $result = array(
                    "tipo" => 1,
                    "modal" => false,
                    "titulo" => "Concluído",
                    "descricao" => "A empresa que você está tentando adicionar já está vinculada a outro grupo",
                    "desktop" => false,
                    "tipoMsg" => "warning",
                    "ocultarAuto" => false,
                    "tempoDuracao" => 3000,
                    "redirecionamento" => "",
                    "btnClose" => true,
                    "irPara" => $referer
                );
            }
            else
            {
                $cliente = new clienteModel(); //verifica se empresa logada pertence a algum grupo criado
                $tokenEmpresaLogada = $cliente->consultaCliente(null, ['token' => ''], null, null, "codigo = '" . $_SESSION['dataEntidade'][0]['codigoEntidade'] . "'", null, null, null);
                $getGrupo = $relGrupo->consultaRelGrupoEmpresa(null, null, null, null, "token_empresa = '" . $tokenEmpresaLogada[0]['token'] . "'", null, null, null);

                if (count($getGrupo) > 0)
                {
                    $relGrupo->insert(null, [
                            'data_cad' => $this->DataHora(),
                            'codigo_grupo' => $getGrupo[0]['codigo_grupo'],
                            'token_empresa' => $dadosUsuario[0]['tokenCliente'],
                            'status' => 1
                    ]);

                    $result = array(
                        "tipo" => 1,
                        "modal" => false,
                        "titulo" => "Concluído",
                        "descricao" => "Empresa vinculada com sucesso",
                        "desktop" => false,
                        "tipoMsg" => "success",
                        "ocultarAuto" => false,
                        "tempoDuracao" => 3000,
                        "redirecionamento" => "",
                        "btnClose" => true,
                        "irPara" => $referer
                    );

                    $this->setApiSceFocus($dadosUsuario[0]['codigo'], $dadosUsuario[0]['tokenCliente'], 'true');
                }
                else
                {
                    $conversao = new conversaoHelper();

                    $nomeGrupo = 'Grupo ' . $_SESSION['dataEntidade'][0]['nome'];
                    $grupo = new grupoEmpresaModel();
                    $grupo->insert(null, [
                        'data_cad' => $this->DataHora(),
                        'descricao' => $nomeGrupo,
                        'token' => $conversao->GeraToken(21),
                        'status' => 1
                    ]);

                    $codigoGrupo = $this->codigoMax('grupoEmpresa');

                    $relGrupo->insert(null, [
                            'data_cad' => $this->DataHora(),
                            'codigo_grupo' => $codigoGrupo,
                            'token_empresa' => $tokenEmpresaLogada[0]['token'],
                            'status' => 1
                    ]);

                    $relGrupo->insert(null, [
                            'data_cad' => $this->DataHora(),
                            'codigo_grupo' => $codigoGrupo,
                            'token_empresa' => $dadosUsuario[0]['tokenCliente'],
                            'status' => 1
                    ]);

                    $result = array(
                        "tipo" => 1,
                        "modal" => false,
                        "titulo" => "Concluído",
                        "descricao" => "Empresa vinculada com sucesso!",
                        "desktop" => false,
                        "tipoMsg" => "success",
                        "ocultarAuto" => false,
                        "tempoDuracao" => 3000,
                        "redirecionamento" => "",
                        "btnClose" => true,
                        "irPara" => $referer
                    );
                }

                $this->setApiSceFocus($dadosUsuario[0]['codigo'], $dadosUsuario[0]['tokenCliente'], 'true');
            }
        }
        else
        {
            $result = array(
                "tipo" => 1,
                "modal" => false,
                "titulo" => "Concluído",
                "descricao" => "Dados da empresa não conferem",
                "desktop" => false,
                "tipoMsg" => "warning",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => "",
                "btnClose" => true,
                "irPara" => $referer
            );
        }

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    public function deletaEmpresaGrupo()
    {
        $referer = '/perfilEmpresa/cliente/' . date('Y') . '/58/tab/grupoEmpresa';

        $cliente = new clienteModel();
        $codigo = $cliente->consultaCliente(null, ['codigo' => ''], null, null, "token = '" . $_POST['filtro'] . "'", null, null, null);

        if ($codigo[0]['codigo'] != $_SESSION['dataEntidade'][0]['codigoEntidade'])
        {
            $relGrupo = new relGrupoEmpresaModel();
            $relGrupo->delete("token_empresa = '" . $_POST['filtro'] . "'");

            $result = array(
                "tipo" => 1,
                "modal" => false,
                "titulo" => "Concluído",
                "descricao" => "Excluido com sucesso",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => "",
                "btnClose" => true,
                "irPara" => $referer
            );

            $this->setApiSceFocus($_SESSION['userData']['codigo'], $_POST['filtro'], 'false');
        }
        else
        {
            $result = array(
                "tipo" => 1,
                "modal" => false,
                "titulo" => "Concluído",
                "descricao" => "Não é possível excluir a sua própria empresa do grupo!",
                "desktop" => false,
                "tipoMsg" => "warning",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => "",
                "btnClose" => true,
                "irPara" => $referer
            );
        }

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    private function setApiSceFocus($codigoUsuario, $tokenEmpresa, $status)
    {
        $usuario = new usuarioModel();
        $dadosUsuario = $usuario->consultaUsuario(null, null, null, null, 'usuario.codigo = ' . $codigoUsuario, null, null, 1);

        $grupo = new grupoEmpresaModel();
        $cliente = $grupo->consultaEmpresaRelacionada(null, null, null, null, 'relGrupoEmpresa.token_empresa = "' . $tokenEmpresa . '"', null, null, null);

        foreach ($dadosUsuario as $infoUsuario)
        {
            $listaUsuario[] = [
                'id' => $infoUsuario['codigo'],
                'email' => $infoUsuario['email'],
                'status' => $infoUsuario['status'],
                'codigoFuncionario' => $infoUsuario['codigofuncionario'],
                'nome' => $infoUsuario['nomefuncionario'],
                'imagem' => $infoUsuario['imagem'],
                'tokenCliente' => $infoUsuario['tokenCliente'],
                'dataAtualizacao' => $this->DataHora(),
                'grupoId' => null,
                'grupo' => null
            ];
        }

        $empresasDoGrupo = [
            [
                'codigoEmpresa' => $cliente[0]['codigoCliente'],
                'nomeEmpresa' => $cliente[0]['razao'],
                'cnpjCpfEmpresa' => $cliente[0]['cnpjCpf'],
                'ativo' => $status
            ]
        ];

        $dados = [
            'grupoEmpresa' => [
                'codigoGrupo' => $cliente[0]['codigoGrupo'],
                'nomeGrupo' => $cliente[0]['descricao'],
                'listaEmpresa' => $empresasDoGrupo,
                'listaUsuario' => $listaUsuario
            ]
        ];

        $data_string = json_encode($dados);

        $ch = curl_init('http://scefocus.rensoftware.com.br/api/SetGrupo');
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            array(
                'Content-Type: application/json',
                'Authorization: Token Ah37o18t538pkah1vs9qx'
            )
        );

        $result = curl_exec($ch);
    }

    public function statusDispositivos()
    {
        $redirect = $this->getEstadoUrl('/perfilEmpresa/cliente');

        $url_send = model::configuracao()['urlApi']['sceFocus'];
        $token = model::configuracao()['autenticaApiSceFocus']['token_app'];

        if ($_POST["Ativo"] != 1)
        {
            $Ativo = "true";
        }
        else
        {
            $Ativo = "false";
        }

        $parametros = array(
            "Id" => $_POST["Id"],
            "IdDevice" => $_POST["IdDevice"],
            "Ativo" => $Ativo,
            "Email" => $_POST["Email"]
        );

        $data = json_encode($parametros);

        $ch = curl_init($url_send);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            array(
                "Content-Type: application/json",
                "Content-Length: " . strlen($data),
                "Authorization:" . $token
            )
        );

        $result = curl_exec($ch);

        $resposta = json_decode($result, true);


        if ($resposta["status"] == true)
        {
            $result = array(
                "tipo" => 1,
                "modal" => false,
                "titulo" => "Concluído",
                "descricao" => "Dispositivo atualizado com sucesso!",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => true,
                "btnClose" => true,
                "irPara" => $redirect
            );
        }
        else
        {
            $result = array(
                "tipo" => 1,
                "modal" => false,
                "titulo" => "Alerta",
                "descricao" => "Não foi possível atualizar o dispositivo!",
                "desktop" => false,
                "tipoMsg" => "danger",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => true,
                "btnClose" => true,
                "irPara" => $redirect
            );
        }

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }
   
    public function setStatusMobile()
    {
        $this->verificaAction(48);

        $codigoCliente = $this->descriptografaParametro($this->GetParam('empresa'));

        $pessoa = new pessoaModel();
        $dadosPessoaCliente = $pessoa->consultaPessoa(null, null, null, null, "token_entidade = '" . $codigoCliente . "'", null, null, null);

        $cliente = new clienteModel();
        $cliente->update(
            null,
            ["ambienteIntegracaoMobile" => $_POST['statusAmbiente']],
            "codigo = " . $dadosPessoaCliente[0]['codigo_entidade']
        );
        retornoProcessoHelper::sucesso("Concluído", "Alteração efetuada com sucesso");
    }

    public function gerarAcessoTemporario()
    {
        $retorno = $this->acessoDadosCliente();

        $session = new GestorSession();
        $url = $_SERVER['HTTP_REFERER'];

        if ($retorno)
        {
            $session->flash('emailAcessoTempEasyRen', $retorno['Email'])->flash('senhaAcessoTempEasyRen', $retorno['Senha']);

            $session->toastSucesso("sucesso", "Acesso temporário ao EasyRen gerado com sucesso")->location($url)->toastShow();
        }
        else
        {
            $session->toastErro("erro", "Não foi possível gerar o acesso temporário ao EasyRen, tente novamente")->location($url)->toastShow();
        }
    }

    public function gerarAcessoTemporarioDemoEasyRen()
    {
        $retorno = $this->acessoDadosCliente();

        $session = new GestorSession();
        $url = $_SERVER['HTTP_REFERER'];

        if ($retorno)
        {
            $session->flash('emailAcessoTempEasyRen', $retorno['Email'])->flash('senhaAcessoTempEasyRen', $retorno['Senha']);

            $session->toastSucesso("sucesso", "Acesso temporário ao EasyRen gerado com sucesso")->location($url)->toastShow();
        }
        else
        {
            $session->toastErro("erro", "Não foi possível gerar o acesso temporário ao EasyRen, tente novamente")->location($url)->toastShow();
        }
    }

    private function acessoDadosCliente()
    {
        $endpoint = model::configuracao()['urlApi']['apiEasyRen'];
        $url = "{$endpoint}/AutenticacaoUsuarioApi/GetSenhaSuporte?";

        $param = http_build_query([
            'id' => $this->descriptografaParametro($this->GetParam('codigo')),
            'cpf' => $this->GetParam('cpfcnpj'),
        ], '', '&');

        $header = ["Content-Type: application/json", "token-app: pidcVHuKvq2DHJWwvN9hs"];

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url . $param,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_POSTFIELDS => "",
            CURLOPT_HTTPHEADER => $header,
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err)
        {
            return $err;
        }
        else
        {
            return json_decode($response, true);
        }
    }

    public function alterarStatusTreinamento()
    {
        $session = new GestorSession();
        $url = $_SERVER['HTTP_REFERER'];

        try
        {
            $codigo = $this->descriptografaParametro($this->GetParam('codigo'));
            $dados["statusTreinamento"] = $_POST['statusTreinamento'];

            if ($_POST['statusTreinamento'] == 1)
            {
                $dados["dataInicioTreinamento"] = date("Y-m-d");
                $dados["usuarioInicioTreinamento"] = $this->authUserData("codigoFuncionario");
            }

            $cliente = new clienteModel();
            $cliente->update(null, $dados, "codigo = {$codigo}");

            $session->flash('sucesso', 'Status de trinamento atualizado com sucesso')->location($url);
        }
        catch (\Exception $e)
        {
            $session->flash('erro', "Não foi atualizar o status de treinamento")->location($url);
        }
    }
}
