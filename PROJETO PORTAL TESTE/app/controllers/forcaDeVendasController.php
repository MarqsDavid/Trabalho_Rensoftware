<?php

// ini_set('display_startup_errors', 1); ini_set('display_errors', 1); error_reporting(-1);

class forcaDeVendas extends Controller
{
    public function index_Action()
    {
        $tipoEntidade = $_SESSION['userData']['tipo_entidade'];
        $codigoEntidade = $_SESSION['dataEntidade'][0]['codigoEntidade'];
        // $tipoUsuario = $_SESSION['userData']['tipo_usuario'];

        if ($tipoEntidade != 2)
        {
            $cliente = new clienteModel();
            $verifica = $cliente->consultaCliente(null, [
                'representante_codigo' => ''
            ], null, null, "token = '" . $this->getParam('empresa') . "'", null, null, null);

            if ($verifica[0]['representante_codigo'] != $codigoEntidade)
            {
                if ($codigoEntidade != 1)
                {
                    header("Location: /cliente/index/" . date('Y') . "/54/ac/2/msg/Você tentou acessar um cliente que não faz parte da sua carteira!/status/0");
                    exit;
                }
            }
        }

        if ($tipoEntidade == 2)
        {
            // $whereEmpresa = ' and codigo_cliente = ' . $codigoEntidade;
            $cliente = new pessoaModel();
            $dadosPessoaCliente = $cliente->consultaPessoa(null, null, null, null, "codigo_entidade = '" . $_SESSION['dataEntidade'][0]['codigoEntidade'] . "' and tipo_entidade = 2", null, null, null);
            $tokenCliente = $dadosPessoaCliente[0]['token_entidade'];
            $whereCadatroCliente = $tokenCliente;
            // $whereGrupoEmpresa = 'cliente.token = "' . $tokenCliente . '"';
        }
        else
        {
            $cliente = new pessoaModel();
            $dadosPessoaCliente = $cliente->consultaPessoa(null, null, null, null, "token_entidade = '" . $this->getParam('empresa') . "'", null, null, null);
            // $codigoCliente = $dadosPessoaCliente[0]['codigo_entidade'];
            // $whereEmpresa = ' and codigo_cliente =' . $codigoCliente;
            $whereCadatroCliente = $this->getParam('empresa');
            // $whereGrupoEmpresa = 'cliente.token = "' . $dadosPessoaCliente[0]['token_entidade'] . '"';
        }

        $cliente = new pessoaModel();
        $dados['perfilEmpresa'] = $cliente->consultaPerfilEmpresa($whereCadatroCliente);

        $conversao = new conversaoHelper();
        $filtroAbaArquivosMobile = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $tab = empty($this->GetParam("tab")) ? "abaSincronizacao" : $this->GetParam("tab");

        $dados["listaArquivos"] = ["dados" => [], "paginacao" => null];
        $dados["resultadoMobileContraSenha"] = ["dados" => [], "paginacao" => null];
        $dados["resultadoQtdMaquinas"] = [];

        $integracaoArquivos = new IntegracaoMobileArquivosModel();

        switch ($tab)
        {
            case "abaLiberacaoPedidos":
                    $dataInicialC = empty($filtroAbaArquivosMobile['dataInicialC']) ? date('Y-m-d') : $conversao->convDataAmericano($filtroAbaArquivosMobile['dataInicialC']);
                    $dataFinalC = empty($filtroAbaArquivosMobile['dataFinalC']) ? date('Y-m-d') : $conversao->convDataAmericano($filtroAbaArquivosMobile['dataFinalC']);
                    $whereMobiContrSen = " tokenCliente IS NOT NULL AND dataCadastro IS NOT NULL AND tokenCliente = '{$dados['perfilEmpresa'][0]['token']}' AND date(dataCadastro) between '{$dataInicialC}' AND '{$dataFinalC}' ";
            
                    if (!empty($filtroAbaArquivosMobile['nomeVendedorC']))
                    {
                        $nomeVendedorC = trim($filtroAbaArquivosMobile['nomeVendedorC']);
                        $whereMobiContrSen .= " AND nomeVendedor LIKE '%{$nomeVendedorC}%'";
                    }
            
                    if (!empty($filtroAbaArquivosMobile['nomeClienteC']))
                    {
                        $nomeClienteC = trim($filtroAbaArquivosMobile['nomeClienteC']);
                        $whereMobiContrSen .= " AND nomeCliente LIKE '%{$nomeClienteC}%'";
                    }
            
                    if (!empty($filtroAbaArquivosMobile['statusC']))
                    {
                        if ($filtroAbaArquivosMobile['statusC'] != '-1')
                        {
                            $whereMobiContrSen .= " AND statusSolicitacao = '{$filtroAbaArquivosMobile['statusC']}'";
                        }
                    }
                    else
                    {
                        $whereMobiContrSen .= " AND statusSolicitacao = 'P'";
                    }

                    $colunas = [
                        "itensSolicitacao" => "",
                        "itensResposta" => "",
                        "codigoVendedor" => "",
                        "nomeVendedor" => "",
                        "dataCadastro" => "",
                        "nomeCliente" => "",
                        "totalPedido" => "",
                        "dataLiberacao" => "",
                        "origemConcluidoCancelamento" => "",
                        "statusSolicitacao" => "",
                        "itemCancelado" => "",
                        "codigo" => ""
                    ];
                    $mobileContraSenha = new Model();
                    $resultadoMobileContraSenha = $mobileContraSenha->readPaginate(null, $colunas, "mobileContraSenha", null, $whereMobiContrSen, null, "codigo DESC", 25);
                    foreach ($resultadoMobileContraSenha['dados'] as $keyCS => $contraSenha)
                    {
                        $valorTotalPedido = 0;

                        if ($contraSenha['statusSolicitacao'] == 'P')
                        {
                            $itensSolicitacao = $this->base64Json($resultadoMobileContraSenha['dados'][$keyCS]['itensSolicitacao']);
                            $totalPedidoArr = $itensSolicitacao->NVENDI2;

                            if (count($totalPedidoArr) > 0)
                            {
                                foreach ($totalPedidoArr as $keyArr => $vArr)
                                {
                                    $valorTotalPedido += $vArr->NVTOTAL;
                                }
                            }

                            $valorTotalPedido += $itensSolicitacao->NVENDA2->FRETE;
                            $resultadoMobileContraSenha['dados'][$keyCS]['totalPedido'] = $this->retornaValorTotal($valorTotalPedido);
                        }
                        else
                        {
                            $itensResposta = $this->base64Json($resultadoMobileContraSenha['dados'][$keyCS]['itensResposta']);
                            $totalPedidoArr = $itensResposta->NVENDI2;

                            if (count($totalPedidoArr) > 0)
                            {
                                foreach ($totalPedidoArr as $keyArr => $vArr)
                                {
                                    $valorTotalPedido += $vArr->NVTOTAL;
                                }
                            }

                            $valorTotalPedido += $itensResposta->NVENDA2->FRETE;
                            $resultadoMobileContraSenha['dados'][$keyCS]['totalPedido'] = $this->retornaValorTotal($valorTotalPedido);
                        }
                    }

                    $dados['resultadoMobileContraSenha'] = $resultadoMobileContraSenha;
                break;

            case "abaDispositivos":
                    $clienteDispositivoMobile = new clienteDispositivoMobileModel();
                    $whereClienteAppMobile = " tokenCliente = '{$dados['perfilEmpresa'][0]['token']}' AND status in(0, 1) ";
                    $dados['resultadoQtdMaquinas'] = $clienteDispositivoMobile->clienteVerificaQtdMaquinas(null, null, null, null, $whereClienteAppMobile, null, "codigo DESC", null);
                break;

            case "abaSincronizacao": 
                    $joinFilesErros = null;
                    $whereArquivos = " IntegracaoMobile_arquivos.tokenCliente = '{$dados['perfilEmpresa'][0]['token']}' and IntegracaoMobile_arquivos.tipoArquivo = 2 and IntegracaoMobile_arquivos.vendaSimOuNao = 1 ";
            
                    if (!empty($filtroAbaArquivosMobile['nomeVendedor']))
                    {
                        $whereArquivos .= " AND IntegracaoMobile_arquivos.nomeVendedor like '%{$filtroAbaArquivosMobile['nomeVendedor']}%' ";
                    }
            
                    if (!empty($filtroAbaArquivosMobile['nomeCliente']))
                    {
                        $whereArquivos .= " AND IntegracaoMobile_arquivos.nomeCliente like '%{$filtroAbaArquivosMobile['nomeCliente']}%' ";
                    }
            
                    if (!empty($filtroAbaArquivosMobile['dataInicial']))
                    {
                        $whereArquivos .= " AND date(IntegracaoMobile_arquivos.dataCadastro) >= '" . $conversao->convDataAmericano($filtroAbaArquivosMobile['dataInicial']) . "'";
                    }
            
                    if (!empty($filtroAbaArquivosMobile['dataFinal']))
                    {
                        $whereArquivos .= " AND date(IntegracaoMobile_arquivos.dataCadastro) <= '" . $conversao->convDataAmericano($filtroAbaArquivosMobile['dataFinal']) . "'";
                    }
            
                    if (empty($filtroAbaArquivosMobile['dataInicial']) && empty($filtroAbaArquivosMobile['dataFinal']))
                    {
                        $whereArquivos .= " AND date(IntegracaoMobile_arquivos.dataCadastro) = '" . date('Y-m-d') . "'";
                    }
            
                    if (!empty($filtroAbaArquivosMobile['sincronizado']))
                    {
                        if (intval($filtroAbaArquivosMobile['sincronizado']) == '-1')
                        {
                            $whereArquivos .= " AND IntegracaoMobile_arquivos.statusSincronizacao in(0, 1) ";
                        }
                        else
                        {
                            $whereArquivos .= " AND IntegracaoMobile_arquivos.statusSincronizacao = " . intval($filtroAbaArquivosMobile['sincronizado']);
                        }
                    }
                    else
                    {
                        $whereArquivos .= " AND IntegracaoMobile_arquivos.statusSincronizacao = 0 ";
                    }
                    
                    if (!empty($filtroAbaArquivosMobile['erros']) && $filtroAbaArquivosMobile['erros'] = 'erros')
                    {
                        $joinFilesErros = "INNER JOIN logIntegracaoMobile_arquivos lim ON IntegracaoMobile_arquivos.codigo = lim.codigoIntegracaoMobile_arquivos";
                    }

                    $dados['listaArquivos'] = $integracaoArquivos->consultaArquivosDeIntegracao(null, null, null, $joinFilesErros, $whereArquivos, null, "codigo desc", 25);
                break;

            default:
        }

        $whereArquivosSce = " tokenCliente = '" . $dados['perfilEmpresa'][0]['token'] . "' and tipoArquivo = 1";
        $dados['consultaUltimaAtualizacaoSce'] = $integracaoArquivos->consultaUltimaAtualizacaoSce(null, null, null, null, $whereArquivosSce, null, "codigo DESC", 1);

        $this->view('vendas/index', $dados);
    }

    private function retornaValorTotal($valor)
    {
        if (isset($valor) && is_numeric($valor))
        {
            return number_format($valor, 2, ',', '.');
        }

        return number_format(0, 2, ',', '.');
    }

    public function detalharPedido()
    {
        $dados = $this->ConsultaArquivoAmazon();

        $this->view('vendas/detalhesPedido', $dados);
    }

    public function detalheMobileContraSenhaDesconto()
    {
        $tokenCliente = $this->getParam('empresa');
        // $tokenCliente = $this->descriptografaParametro($this->getParam('empresa'));
        $cliente = new pessoaModel();
        $data['empresa'] = $cliente->consultaPerfilEmpresa($tokenCliente);

        $where = 'codigo = ' . $this->GetParam('codigo');
        $mobileContraSenha = new Model();
        $result = $mobileContraSenha->read(null, null, 'mobileContraSenha', null, $where)[0];
        $data['dadosTabela'] = $result;

        if ($result['statusSolicitacao'] == 'P')
        {
            $data['mobileContraSenha'] = $this->base64Json($result['itensSolicitacao']);
        }
        else
        {
            $data['mobileContraSenha'] = $this->base64Json($result['itensResposta']);
        }

        $data['mobileMsgCancelamento'] = $this->base64Json($result['itensResposta']);
        $this->view('vendas/detalhesMobileContraSenha', $data);
    }

    public function confirmarSolicitacao()
    {
        $gestorsession = new GestorSession();

        $empresa = $this->getParam('empresa');
        $codigo = $this->getParam('codigo');
        $data = date('Y');

        try
        {
            $where = "codigo = {$codigo}";
            $mobileContraSenha = new Model();
            $resultado = $mobileContraSenha->read(null, null, 'mobileContraSenha', null, $where)[0];

            if (count($resultado) < 1)
            {
                echo $gestorsession->toastErro('Atenção', "Sem resultado", 8000)->toastShow();
                exit;
            }

            $itensResposta = $this->codificaJson($this->confirmarStatusContraSenha($resultado['itensSolicitacao'], true, false));
            $arrDados = [
                "itensResposta" => $itensResposta,
                "statusSolicitacao" => "C",
                "origemConcluidoCancelamento" => 'portal',
                "dataLiberacao" => date('Y-m-d H:i:s'),
            ];

            $mobileContraSenha->update('mobileContraSenha', $arrDados, $where);

            $url = "/forcaDeVendas/detalheMobileContraSenhaDesconto/{$data}/140/empresa/{$empresa}/codigo/{$codigo}";
            echo $gestorsession->toastSucesso('Sucesso', "Pedido liberado com sucesso!")->redirect($url)->toastShow();
        }
        catch (Exception $e)
        {
            echo $gestorsession->toastErro('Atenção', "Não foi possível realizar essa operação, tente novamente")->toastShow();
            exit;
        }
    }

    public function cancelarSolicitacao()
    {
        $gestorsession = new GestorSession();
        $empresa = $this->getParam('empresa');
        $codigo = $this->getParam('codigo');
        $data = date('Y');

        try
        {
            if (empty($_POST['motivoCancelamento']))
            {
                echo $gestorsession->toastErro('Atenção', "Por favor, informe um motivo de cancelamento", 8000)->camposErros(['motivoCancelamento',])->toastShow();
                exit;
            }

            $where = "codigo = {$codigo}";
            $mobileContraSenha = new Model();
            $resultado = $mobileContraSenha->read(null, null, 'mobileContraSenha', null, $where)[0];

            if (count($resultado) < 1)
            {
                echo $gestorsession->toastErro('Atenção', "Sem resultado", 8000)->toastShow();
                exit;
            }

            $itensResposta = $this->codificaJson($this->confirmarStatusContraSenha($resultado['itensSolicitacao'], false, true));
            $arrDados = [
                "itensResposta" => $itensResposta,
                "statusSolicitacao" => "C",
                "itemCancelado" => 1,
                "origemConcluidoCancelamento" => 'portal',
                "motivoCancelamento" => trim($_POST['motivoCancelamento']),
                "dataLiberacao" => date('Y-m-d H:i:s'),
            ];

            $mobileContraSenha->update('mobileContraSenha', $arrDados, $where);

            $url = "/forcaDeVendas/detalheMobileContraSenhaDesconto/{$data}/140/empresa/{$empresa}/codigo/{$codigo}";
            echo $gestorsession->toastSucesso('Sucesso', "Item negado com sucesso!")->redirect($url)->toastShow();
        }
        catch (Exception $e)
        {
            echo $gestorsession->toastErro('Atenção', "Não foi possível realizar essa operação, tente novamente")->toastShow();
            exit;
        }
    }

    private function codificaJson($param)
    {
        try
        {
            return base64_encode(json_encode($param));
        }
        catch (Exception $e)
        {
            return base64_encode(json_encode([]));
        }
    }

    private function confirmarStatusContraSenha($resultado, $resultadoOperacao = false, $PendenteDeContraSenha = false)
    {
        try
        {
            $resultadoConvertido = (array)$this->base64Json($resultado);

            $resultadoConvertido['NVENDA2']->FiscalLiberouOrcamento = $resultadoOperacao;
            $resultadoConvertido['NVENDA2']->PendenteDeContraSenha = $PendenteDeContraSenha;
            $resultadoConvertido['NVENDA2']->SincronizadoContraSenha = true;
            $resultadoConvertido['NVENDA2']->Sincronizado = true;
            $resultadoConvertido['NVENDA2']->RespostaContraSenha = true;
            //$resultadoConvertido['NVENDA2']->DATA_IMPRESSAO_ECF_DAV  = date('Y-m-d H:i:s');

            if (isset($_POST['motivoCancelamento']))
            {
                $resultadoConvertido['NVENDA2']->JustificativaOrcamentoNegado = trim($_POST['motivoCancelamento']);
            }

            if (count($resultadoConvertido['NVENDI2']) > 0)
            {
                foreach ($resultadoConvertido['NVENDI2'] as $key => $value)
                {
                    $resultadoConvertido['NVENDI2'][$key]->PendenteDeContraSenha = $PendenteDeContraSenha;
                }
            }

            return $resultadoConvertido;
        }
        catch (Exception $e)
        {
            return [];
        }
    }

    private function base64Json($param)
    {
        try
        {
            return json_decode(base64_decode($param));
        }
        catch (Exception $e)
        {
            return [];
        }
    }

    public function deletarDispositivo()
    {
        $codigo = $this->descriptografaParametro($this->getParam('codigo_dispositivo'));
        $tokenCliente = $this->getParam('codigo_cliente');

        $cdmModel = new clienteDispositivoMobileModel();
        $ret = $cdmModel->update(null, ['status' => 2,], " codigo = '{$codigo}' and tokenCliente = '{$tokenCliente}' ");

        if ($ret)
        {
            $this->setAlertMsg(retornoProcessoHelper::sucesso("Sucesso", "O dispositivo foi deletado com sucesso."));
        }
        else
        {
            $this->setAlertMsg(retornoProcessoHelper::erro("Atenção", "Não foi possível deletar o dispositivo."));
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
            $clienteDispositivoMobile->update(null, ['status' => 1, 'dataAtivacao' => date('Y-m-d')], "codigo = {$codigo}");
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
        $retorno = $clienteDispositivoMobile->update(null, ['status' => 0, 'dataAtivacao' => 0], "codigo = {$codigo}");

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

    public function setStatusMobile()
    {
        $tokenCliente = $this->descriptografaParametro($this->getParam('empresa'));

        try
        {
            $cliente = new clienteModel();
            $cliente->update(null, ['ambienteIntegracaoMobile' => $_POST['statusAmbiente'],], " token = '{$tokenCliente}' ");

            $this->setAlertMsg(retornoProcessoHelper::sucesso(null, null, ""));
        }
        catch (\PDOException $e)
        {
            $this->setAlertMsg(retornoProcessoHelper::erro(null, null, ""));
        }
    }

    public function arquivosDeDados()
    {
        $arquivo = $this->ConsultaArquivoAmazon(true);
        echo $arquivo;
    }

    private function ConsultaArquivoAmazon($retornaJson = false)
    {
        $arquivo = $this->getParam('arquivo');
        $cnpjCliente = $this->getParam('cliente');
        $tokenCliente = $this->descriptografaParametro($this->getParam('token'));

        $cliente = new pessoaModel();
        $dados['empresa'] = $cliente->consultaPerfilEmpresa($tokenCliente);

        $whereFile = " cnpjCliente in({$cnpjCliente}) and tokenCliente = '{$tokenCliente}' and nomeArquivo = '{$arquivo}' ";

        $arquivoIntegrado = new IntegracaoMobileArquivosModel();
        $dados['arquivo_integrado'] = $arquivoIntegrado->carregaArquivoIntegracao($whereFile)[0];

        $bucket = model::configuracao();
        $aws = new awsHelper();
        $aws->setNomeArquivo("{$cnpjCliente}/{$arquivo}");
        $aws->setNomeBucket($bucket['bucketAction']['integracaoMobile']);

        $arquivoBruto = file_get_contents($aws->linkArquivo(30));

        if ($retornaJson)
        {
            return base64_decode($arquivoBruto);
        }

        $dados['arquivo'] = $this->base64Json($arquivoBruto);
        return $dados;
    }

    public function AtualizaModeloDocumentoCliente()
    {
        $tokenCliente = $this->descriptografaParametro($this->getParam('empresa'));

        try
        {
            $cliente = new clienteModel();
            $cliente->update(null, ['modeloDocumentoForcaDeVendas' => $_POST['modelo_documento'],], " token = '{$tokenCliente}' ");

            $this->setAlertMsg(retornoProcessoHelper::sucesso(null, null, ""));
        }
        catch (\PDOException $e)
        {
            $this->setAlertMsg(retornoProcessoHelper::erro(null, null, ""));
        }
    }

    public function ImprimirDocumento()
    {
        $dados = $this->ConsultaArquivoAmazon();
        $this->view('vendas/documento', $dados);
    }

    public function downloadVersaoAplicativo()
    {
        $codigo = $this->GetParam("codigo");
        $acao = $this->GetParam("acao");

        $versaoAplicativoMobileModel = new versaoAplicativoMobileModel();
        $lista = $versaoAplicativoMobileModel->read(null, null, null, null, "codigo = {$codigo} AND status = 1", null, null, 1);

        $bucket = model::configuracao()['bucketAction']['downloadApp'];
        $bucketFile = model::configuracao()['bucketAction']['downloadAppPasta'];

        $awsDownload = new awsHelper();
        $awsDownload->setNomeArquivo($bucketFile . $lista[0]["link"]);
        $awsDownload->setNomeBucket($bucket);

        if (!empty($acao) && $acao == "link")
        {
            $link = $awsDownload->linkArquivo();
            $status = empty($link) ? false : true;

            header("Content-Type: application/json; charset=utf-8");
            echo json_encode([
                "status" => $status,
                "link" => $link
            ]);
            exit;
        }

        $awsDownload->baixar();
    }

    public function listaVersao()
    {
        $codigo = $this->GetParam("codigo");

        $versaoAplicativoMobileModel = new versaoAplicativoMobileModel();
        $lista = $versaoAplicativoMobileModel->read(null, null, null, null, "codigo_aplicativo = {$codigo} AND status = 1", null, "codigo DESC", null);

        return $this->responseJson($lista);
    }

    private function responseJson($lista)
    {
        header("content-type: application/json");
        echo json_encode($lista);
        exit;
    }
}
