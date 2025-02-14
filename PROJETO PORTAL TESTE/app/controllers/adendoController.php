<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class adendo extends Controller
{
    public function index_Action()
    {
        //recebe os paramentros get do form
        $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);
        $where = 'adendo.status = 1';

        //se a empresa que esta logada for diferente da rensoftware visualiza apenas os adendos de seus clientes
        if ($this->verificaAction(37) != true)
        {
            $where .= ' and cliente.representante_codigo =' . $_SESSION['dataEntidade'][0]['codigoEntidade'];
        }

        //filtra pelo status
        if ($filtro['status'] != '')
        {
            $where .= ' and adendo.status_adendo =' . $filtro['status'];
        }

        if ($filtro['codigo'] != '')
        {
            $where .= ' and adendo.codigo =' . $filtro['codigo'];
        }

        if ($filtro['cliente'] != '')
        {
            $cliente = trim($filtro['cliente']);
            $where .= ' and (cliente.nome LIKE "%' . $cliente . '%" OR cliente.razao LIKE "%' . $cliente . '%")';
        }

        //filtra pelo status faturamento
        if ($filtro['faturado'] != '')
        {
            if ($filtro['faturado'] == 1)
            {
                $where .= ' and valor_faturado_revenda is not null';
            }

            if ($filtro['faturado'] == 2)
            {
                $where .= ' and valor_faturado_revenda is null';
            }
        }

        //se existir parametro do codigo do cliente filtra tmb pelo cliente
        if ($this->getParam('codCliente') != '')
        {
            $where .= ' and cliente.codigo =' . $this->descriptografaParametro($this->getParam('codCliente'));
        }

        $adendo = new clienteModel();
        $listaAdendo = $adendo->consultaClienteAdendo(null, null, null, null, $where, null, 'adendo.data_cad desc, adendo.data_alt desc', 15);
        $dados['listaAdendo'] = $listaAdendo;

        $this->view('adendo/listaAdendo', $dados);
    }

    public function novo()
    {
        $dados = [];
        $codigoCliente = $this->descriptografaParametro($this->getParam('codCliente'));
        $add = null;

        $clienteAplicativo = new aplicativoModel();

        if (!isset($_SESSION["itensAdendo"][$codigoCliente]))
        {
            $dadosAplicativo = $clienteAplicativo->consultaClienteAplicativo(null, null, null, null, "clienteAplicativo.codigo_cliente = " . $codigoCliente, null, null, null);
            $dados["listaAplicativo"] = $dadosAplicativo;
            $_SESSION["itensAdendo"][$codigoCliente] = $dadosAplicativo;
        }

        if ($_SESSION["itensAdendo"][$codigoCliente])
        {
            $codigoAplicativo = array_column($_SESSION["itensAdendo"][$codigoCliente], "codigo");
            $listaCodApp = implode(",", $codigoAplicativo);

            $add = " AND aplicativo.codigo NOT IN(" . $listaCodApp . ")";
        }

        $listaAplicativo = $clienteAplicativo->consultaAplicativoVendaNew(null, null, null, null, 'aplicativo.ativo = 1 and aplicativo.comercial = 1', $add, null, null);
        $listaAplicativoUniq = $this->queryUnique($listaAplicativo, 'aplicativo_token');
        $dados['listaAplicativo'] = $listaAplicativoUniq;

        $tipoAdendo = new tipoAdendoModel();
        $listaAdendo = $tipoAdendo->consultaTipoAdendo(null, null, null, null, 'status = 1', null, null, null);
        $dados['listaTipoAdendo'] = $listaAdendo;

        $cliente = new clienteModel();
        $dados['listaCliente'] = $cliente->consultaCliente(null, null, null, null, 'cliente.codigo = ' . $codigoCliente, null, null, null);

        $this->view('adendo/novoAdendo', $dados);
    }

    public function editar()
    {
        $dados = [];
        $codigoAdendo = $this->descriptografaParametro($this->getParam('codigo'));
        $add = null;

        $clienteAplicativo = new aplicativoModel();

        if (!isset($_SESSION["itensAdendo"][$codigoAdendo]))
        {
            $dadosAplicativo = $clienteAplicativo->consultaAplicativoAdendo(null, null, null, null, "itensAdendo.codigo_adendo = " . $codigoAdendo . ' and itensAdendo.item_novo_antigo = 2', null, null, null);
            $dados["listaAplicativo"] = $dadosAplicativo;
            $_SESSION["itensAdendo"][$codigoAdendo] = $dadosAplicativo;
        }

        if ($_SESSION["itensAdendo"][$codigoAdendo])
        {
            $codigoAplicativo = array_column($_SESSION["itensAdendo"][$codigoAdendo], "codigo");
            $listaCodApp = implode(",", $codigoAplicativo);
            $add = " AND aplicativo.codigo NOT IN(" . $listaCodApp . ")";
        }

        $listaAplicativo = $clienteAplicativo->consultaAplicativoVendaNew(null, null, null, null, 'aplicativo.ativo = 1 and aplicativo.comercial = 1', $add, null, null);
        $listaAplicativoUniq = $this->queryUnique($listaAplicativo, 'aplicativo_token');
        $dados['listaAplicativo'] = $listaAplicativoUniq;

        $tipoAdendo = new tipoAdendoModel();
        $listaAdendo = $tipoAdendo->consultaTipoAdendo(null, null, null, null, 'status = 1', null, null, null);
        $dados['listaTipoAdendo'] = $listaAdendo;

        //dados do adendo
        $adendo = new adendoModel();
        $listaAdendo = $adendo->consultaAdendo(null, null, null, null, 'codigo =' . $codigoAdendo, null, null, null);
        $dados['dadosAdendo'] = $listaAdendo;

        //consulta notificações do adendo
        $notificacao = new notificacaoAdendoModel();
        $dados['notificacao'] = $notificacao->consultaNotificacao(null, null, null, null, 'notificacaoAdendo.codigo_adendo =' . $codigoAdendo, null, 'notificacaoAdendo.codigo desc', null);

        $cliente = new clienteModel();
        $dados['listaCliente'] = $cliente->consultaCliente(null, null, null, null, 'cliente.codigo = ' . $listaAdendo[0]["codigo_cliente"], null, null, null);

        $this->view('adendo/editarAdendo', $dados);
    }

    public function alterarSession()
    {
        $codigoSession = $this->descriptografaParametro($_POST["codigoSession"]);

        if (isset($_SESSION["itensAdendo"][$codigoSession]))
        {
            foreach ($_SESSION["itensAdendo"][$codigoSession] as $key => $valor)
            {
                if ($valor["codigo"] == $_POST["codigoApp"])
                {
                    $_SESSION["itensAdendo"][$codigoSession][$key][$_POST["coluna"]] = $_POST["valor"];
                }
            }
        }
    }

    public function excluirItem()
    {
        $codigoCliente = $this->descriptografaParametro($this->getParam('codCliente'));
        $codigoItem = $this->getParam('codItem');

        if (isset($_SESSION["itensAdendo"][$codigoCliente]))
        {
            unset($_SESSION["itensAdendo"][$codigoCliente][$codigoItem]);
        }

        $result = array(
            "tipo" => 2,
            "modal" => false,
            "titulo" => "Alerta",
            "descricao" => "Item removido da lista com sucesso!",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => "",
            "btnClose" => true,
            "irPara" => null
        );

        $this->setAlertMsg($result);
    }

    public function addItemCarrinho()
    {
        $codigoApp = $_POST["codigoApp"];
        $codigoCliente = $this->descriptografaParametro($this->getParam('codCliente'));

        if ($_POST["tokenApp"][$codigoApp] == '')
        {
            $msg = "Ocorreu um erro ao adicionar o produto";
            $status = "";
        }
        else
        {
            $conversao = new conversaoHelper();
            $listaItem = array(
                "codigo" => $codigoApp,
                "token" => $_POST["tokenApp"][$codigoApp],
                "nome" => $_POST["nomeApp"][$codigoApp],
                "imagem" => $_POST["imagemApp"][$codigoApp],
                "quantidade_maquinas" => $_POST["appLicenca"][$codigoApp],
                "adesao" => $conversao->Moeda($_POST["appAdesao"][$codigoApp]),
                "mensalidade" => $conversao->Moeda($_POST["appMensalidade"][$codigoApp])

            );

            $verListaApp = array_column($_SESSION["itensAdendo"][$codigoCliente], "codigo");

            if (!in_array($codigoApp, $verListaApp))
            {
                array_push($_SESSION["itensAdendo"][$codigoCliente], $listaItem);
                $msg = "Item inserido com sucesso!";
                $status = "success";
            }
            else
            {
                $msg = "O item selecionado já exite na lista";
                $status = "";
            }
        }

        $result = array(
            "tipo" => 2,
            "modal" => true,
            "titulo" => "Alerta",
            "descricao" => $msg,
            "desktop" => false,
            "tipoMsg" => $status,
            "ocultarAuto" => true,
            "tempoDuracao" => 3000,
            "redirecionamento" => "",
            "btnClose" => true,
            "irPara" => null
        );

        echo(json_encode($result));
    }

    public function salvar()
    {
        $codigoCliente = $this->descriptografaParametro($this->getParam('codCliente'));

        if ($_POST["confirmaTermo"] == 1)
        {
            if ($_POST["tipoAdendo"] == -1)
            {
                $result = array(
                    "tipo" => 2,
                    "modal" => true,
                    "titulo" => "Alerta",
                    "descricao" => "Selecione o tipo do adendo",
                    "desktop" => false,
                    "tipoMsg" => "error",
                    "ocultarAuto" => true,
                    "tempoDuracao" => 3000,
                    "redirecionamento" => false,
                    "btnClose" => true,
                    "irPara" => null
                );

                echo(json_encode($result));
                exit();
            }

            $conversao = new conversaoHelper();
            $adendoMax = $this->codigoMax("adendo") + 1;

            $clienteAplicativo = new aplicativoModel();
            $itensAdendo = new itensAdendoModel();

            $dadosAplicativo = $clienteAplicativo->consultaClienteAplicativo(null, null, null, null, "clienteAplicativo.codigo_cliente = " . $codigoCliente, null, null, null);
            $valorTotalMensalidadeItensAntigos = 0;
            $valorTotalMensalidadeItensNovos = 0;

            foreach ($dadosAplicativo as $valorItemAtual)
            {
                $valorTotalMensalidadeItensAntigos += $valorItemAtual["mensalidade"];
                $itensAdendo->insert(
                    null,
                    array(
                        "data_cad" => $this->DataHora(),
                        "data_alt" => $this->DataHora(),
                        "codigo_adendo" => $adendoMax,
                        "token_produto" => $valorItemAtual["token"],
                        "qt_licenca" => $valorItemAtual["quantidade_maquinas"],
                        "valor_adesao" => $valorItemAtual["adesao"],
                        "valor_mensalidade" => $valorItemAtual["mensalidade"],
                        "status" => 1,
                        "item_novo_antigo" => 1,
                        "Qt_licencaAntes" => $valorItemAtual["quantidade_maquinas"],
                        "Valor_mensalidedeAntes" => $valorItemAtual["mensalidade"],
                    )
                );
            }

            foreach ($_SESSION["itensAdendo"][$codigoCliente] as $chavePost => $valorPost)
            {
                $_SESSION["itensAdendo"][$codigoCliente][$chavePost]['quantidade_maquinas'] = $_POST["licenca"][$valorPost['codigo']];
                $_SESSION["itensAdendo"][$codigoCliente][$chavePost]['adesao'] = $conversao->Moeda($_POST["adesao"][$valorPost['codigo']]);
                $_SESSION["itensAdendo"][$codigoCliente][$chavePost]['mensalidade'] = $conversao->Moeda($_POST["mensalidade"][$valorPost['codigo']]);
            }

            if ($_SESSION["itensAdendo"][$codigoCliente])
            {
                foreach ($_SESSION["itensAdendo"][$codigoCliente] as $valorItem)
                {
                    $valorTotalMensalidadeItensNovos += $valorItem["mensalidade"];

                    $itensAdendo->insert(
                        null,
                        array(
                            "data_cad" => $this->DataHora(),
                            "data_alt" => $this->DataHora(),
                            "codigo_adendo" => $adendoMax,
                            "token_produto" => $valorItem["token"],
                            "qt_licenca" => $valorItem["quantidade_maquinas"],
                            "valor_adesao" => $valorItem["adesao"],
                            "valor_mensalidade" => $valorItem["mensalidade"],
                            "status" => 1,
                            "item_novo_antigo" => 2,
                        )
                    );
                }
            }

            $adendo = new adendoModel();
            $adendo->insert(
                null,
                array(
                    "codigo" => $adendoMax,
                    "data_cad" => $this->DataHora(),
                    "data_alt" => $this->DataHora(),
                    "status_adendo" => 1,
                    "status" => 1,
                    "codigo_tipo_adendo" => $_POST["tipoAdendo"],
                    "vencimento_mensalidade" => $this->converteData->ConvDataAmericano($_POST["diaVencimento"]),
                    "codigo_cliente" => $codigoCliente,
                    "observacao" => $_POST["observacao"],
                    "CodigoConsultor" => $this->authUserData('codigoFuncionario'),
                    "MensalidadeAntesAdendo" => $valorTotalMensalidadeItensAntigos,
                    "MensalidadeAposAdendo" => $valorTotalMensalidadeItensNovos,
                )
            );

            $result = array(
                "tipo" => 2,
                "modal" => false,
                "titulo" => "Alerta",
                "descricao" => "Adendo salvo com sucesso!",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true,
                "irPara" => "/adendo/detalhe/" . date('Y') . "/81/codigo/" . $this->criptografaParametro($adendoMax)
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CRIOU NOVO ADENDO: ' . $adendoMax);

            unset($_SESSION["itensAdendo"][$codigoCliente]);

            $this->setAlertMsg($result);
            echo json_encode($result);
        }
        else
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Confirme os termos do adendo!",
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true,
                "irPara" => null
            );

            echo(json_encode($result));
        }
    }

    public function alterar()
    {
        $codigoAdendo = $this->descriptografaParametro($this->getParam('codAdendo'));
        $conversao = new conversaoHelper();

        if ($_POST["confirmaTermo"] == 1)
        {
            $itensAdendo = new itensAdendoModel();

            foreach ($_SESSION["itensAdendo"][$codigoAdendo] as $chavePost => $valorPost)
            {
                $_SESSION["itensAdendo"][$codigoAdendo][$chavePost]['quantidade_maquinas'] = $_POST["licenca"][$valorPost['codigo']];
                $_SESSION["itensAdendo"][$codigoAdendo][$chavePost]['adesao'] = $conversao->Moeda($_POST["adesao"][$valorPost['codigo']]);
                $_SESSION["itensAdendo"][$codigoAdendo][$chavePost]['mensalidade'] = $conversao->Moeda($_POST["mensalidade"][$valorPost['codigo']]);
            }

            $adendo = new adendoModel();
            $statusAtual = $adendo->consultaAdendo(null, null, null, null, 'codigo =' . $codigoAdendo, null, null, null);

            if ($statusAtual[0]['status_adendo'] == 3)
            {
                $status = 4;
            }
            else
            {
                $status = $statusAtual[0]['status_adendo'];
            }

            $itensAdendo->delete('item_novo_antigo = 2 and codigo_adendo = ' . $codigoAdendo);
            $valorTotalMensalidadeItensNovos = 0;

            if ($_SESSION["itensAdendo"][$codigoAdendo])
            {
                foreach ($_SESSION["itensAdendo"][$codigoAdendo] as $valorItem)
                {
                    $valorTotalMensalidadeItensNovos += $valorItem["mensalidade"];

                    $itensAdendo->insert(
                        null,
                        array(
                            "data_cad" => $this->DataHora(),
                            "data_alt" => $this->DataHora(),
                            "codigo_adendo" => $codigoAdendo,
                            "token_produto" => $valorItem["token"],
                            "qt_licenca" => $valorItem["quantidade_maquinas"],
                            "valor_adesao" => $valorItem["adesao"],
                            "valor_mensalidade" => $valorItem["mensalidade"],
                            "status" => 1,
                            "item_novo_antigo" => 2

                        )
                    );
                }
            }

            $adendo->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_tipo_adendo" => $_POST["tipoAdendo"],
                    "vencimento_mensalidade" => $this->converteData->ConvDataAmericano($_POST["diaVencimento"]),
                    "status_adendo" => $status,
                    "observacao" => $_POST["observacao"],
                    "MensalidadeAposAdendo" => $valorTotalMensalidadeItensNovos,
                ),
                'codigo =' . $codigoAdendo
            );

            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Adendo alterado com sucesso!",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true,
                "irPara" => "/adendo/detalhe/" . date('Y') . "/81/codigo/" . $this->getParam('codAdendo')
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O ADENDO: ' . $codigoAdendo);

            unset($_SESSION["itensAdendo"][$codigoAdendo]);

            $this->setAlertMsg($result);
            echo json_encode($result);
        }
        else
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Confirme os termos do adendo!",
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true,
                "irPara" => null
            );

            echo(json_encode($result));
        }
    }

    public function detalhe()
    {
        $codigo = $this->descriptografaParametro($this->getParam('codigo'));

        $adendo = new adendoModel();
        $listaAdendo = $adendo->consultaAdendo(null, null, null, null, 'codigo =' . $codigo, null, null, null);
        $dados['listaAdendo'] = $listaAdendo;

        //consulta dados de cadastro do cliente
        $cliente = new pessoaModel();
        $token = $cliente->consultaInfoEmpresa('tipo_entidade = 2 and codigo_entidade =' . $dados['listaAdendo'][0]['codigo_cliente']);
        $dados['perfilEmpresa'] = $cliente->consultaPerfilEmpresa($token[0]['token_entidade']);

        //consulta itens do adendo
        $itemAdendo = new itensAdendoModel();
        $dados['itens'] = $itemAdendo->listaItens(null, null, null, null, 'codigo_adendo =' . $dados['listaAdendo'][0]['codigo'], null, null, null);

        //consulta notificações do adendo
        $notificacao = new notificacaoAdendoModel();
        $dados['notificacao'] = $notificacao->consultaNotificacao(null, null, null, null, 'notificacaoAdendo.codigo_adendo =' . $dados['listaAdendo'][0]['codigo'], null, 'notificacaoAdendo.codigo desc', null);

        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] != 1)
        {
            if ($dados['perfilEmpresa'][0]['codigoUnidade'] != $_SESSION['dataEntidade'][0]['codigoEntidade'])
            {
                header('Location: /adendo/index/' . date('Y') . '/81');
            }
        }

        //consulta o tipo de adendo
        $tipoAdendo = new tipoAdendoModel();
        $dados['tipoAdendo'] = $tipoAdendo->consultaTipoAdendo(null, null, null, null, 'codigo =' . $dados['listaAdendo'][0]['codigo_tipo_adendo'], null, null, null);

        $this->view('adendo/detalhe', $dados);
    }

    public function aprovaAdendo()
    {
        $dateRedirect = date('Y');
        $url = "/adendo/index/{$dateRedirect}/81";

        if (empty($_POST['valorFaturadoRevenda']))
        {
            $titulo = "Atenção";
            $msg = "Informe o valor a ser faturado para revenda!";
            $status = "error";
            $url = null;
        }
        else
        {
            $codigo = $this->descriptografaParametro($this->getParam('codigo'));
            $conversao = new conversaoHelper();

            $adendo = new adendoModel();
            $adendo->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "status_adendo" => 2,
                    "valor_faturado_revenda" => $conversao->Moeda($_POST['valorFaturadoRevenda']),
                ),
                'codigo =' . $codigo
            );

            $notificacao = new notificacaoAdendoModel();
            $notificacao->insert(
                null,
                [
                    "data_cad" => $this->DataHora(),
                    "codigo_adendo" => $codigo,
                    "tipo_notificacao" => 1,
                    "descricao" => 'Adendo aprovado com sucesso.',
                    "codigo_funcionario" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
                    "status" => 1
                ]
            );

            $titulo = "Aprovado";
            $msg = "Adendo aprovado com sucesso!";
            $status = "success";

        }

        $result = array(
            "tipo" => 2,
            "modal" => true,
            "titulo" => $titulo,
            "descricao" => $msg,
            "desktop" => false,
            "tipoMsg" => $status,
            "ocultarAuto" => true,
            "tempoDuracao" => 3000,
            "redirecionamento" => true,
            "btnClose" => true,
            "irPara" => $url
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'APROVOU O ADENDO: ' . $codigo);
        $this->setAlertMsg($result);

        echo(json_encode($result));
    }

    public function reprovaAdendo()
    {
        $codigo = $this->descriptografaParametro($this->getParam('codigo'));

        $adendo = new adendoModel();
        $adendo->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status_adendo" => 3
            ),
            'codigo =' . $codigo
        );

        $notificacao = new notificacaoAdendoModel();
        $notificacao->insert(
            null,
            [
                "data_cad" => $this->DataHora(),
                "codigo_adendo" => $codigo,
                "tipo_notificacao" => 2,
                "descricao" => $_POST['motivo'],
                "codigo_funcionario" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
                "status" => 1
            ]
        );

        $result = array(
            "tipo" => 2,
            "modal" => false,
            "titulo" => "Obrigado",
            "descricao" => "O adendo foi definido como pendente!",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => true,
            "tempoDuracao" => 3000,
            "redirecionamento" => true,
            "btnClose" => true,
            "irPara" => ''
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'REPROVOU O ADENDO: ' . $codigo);

        $this->setAlertMsg($result);
        echo json_encode($result);
    }

    public function relatorioAdendo()
    {
        if ($this->verificaAction(73) == true)
        {
            $dataInicial = null;
            $dataFinal = null;
            $valida = false;
            $getUnidade = null;

            $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);

            if (empty($filtro["dataInicio"]))
            {
                $valida[] = true;
            }

            if (empty($filtro["dataFinal"]))
            {
                $valida[] = true;
            }

            if ($valida)
            {
                $dataInicial = $this->converteData->ConvDataAmericano($filtro['dataInical']) . " 00:00:00";
                $dataFinal = $this->converteData->ConvDataAmericano($filtro['dataFinal']) . " 23:59:59";

                $adendo = new adendoModel();
                $lista = $adendo->consultaAdendoTipo("aden.data_cad BETWEEN '" . $dataInicial . "' AND '" . $dataFinal . "'");

                $listaTipoAdendo = array_column($lista, "descricaoTipoAdendo");
                $dados['listaTipoAdendo'] = array_unique($listaTipoAdendo);

                $dados['listaRevenda'] = $lista;
            }
            else
            {
                $dados['listaRevenda'] = null;
            }

            if ($filtro["print"] == "true")
            {
                $renderiza = new renderHtmlHelper();
                $conteudo = $renderiza->render('templateRelatorio/adendo/relatorioAdendoRevenda', $dados);

                $exporta = new exportaDadosHelper();

                $exporta->paraPDF($conteudo, 'relatorioAdendoRevenda.pdf', 'P', 'A4', 'pt', true, 'UTF-8', 8, 'arial', 'I');
            }
            else
            {
                $this->view('adendo/relatorio/relatorioAdendo', $dados);
            }
        }
        else
        {
            header("Location: /principal/index/" . date('Y') . "/1");
        }
    }

    public function relatorioData()
    {
        if ($this->verificaAction(73) == true)
        {
            $dataInicial = null;
            $dataFinal = null;
            $unidade = -1;
            $valida = false;
            $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);

            if (empty($filtro["dataInicio"]))
            {
                $valida[] = true;
            }

            if (empty($filtro["dataFinal"]))
            {
                $valida[] = true;
            }

            if ($valida)
            {
                $dataInicial = $this->converteData->ConvDataAmericano($filtro['dataInical']) . " 00:00:00";
                $dataFinal = $this->converteData->ConvDataAmericano($filtro['dataFinal']) . " 23:59:59";
                $unidade = $this->converteData->ConvDataAmericano($filtro['unidade']);
                $status = $filtro["st"];

                $_SESSION["linkRelatorioAdendo"] = "/adendo/relatorioAdendo/" . date(Y) . "/81/?dataInical=" . $filtro['dataInical'] . "&dataFinal=" . $filtro['dataFinal'] . "";

                $itensAdendo = new itensAdendoModel();
                $adendo = new adendoModel();
                $listaAdendo = $adendo->consultaAdendo(
                    null,
                    array(
                        "adendo.codigo as codigoAdendo" => "",
                        "adendo.data_cad as dataCadastro" => "",
                        "cliente.nome as nomeCliente" => "",
                        "unidade.codigo as codigoUnidade" => "",
                        "unidade.nome as nomeRevenda" => "",

                        "cidade.nome AS nomeCidade" => "",
                        "uf.sigla    AS   uf" => ""
                    ),
                    null,
                    "INNER JOIN cliente ON cliente.codigo = adendo.codigo_cliente
                     INNER JOIN unidade ON unidade.codigo = cliente.representante_codigo
                     INNER JOIN cidade              ON cidade.codigo              = cliente.cidade_codigo
                     INNER JOIN uf                  ON uf.codigo                  = cidade.codigo_uf",
                    "adendo.data_cad BETWEEN '" . $dataInicial . "'",
                    "AND '" . $dataFinal . "' AND unidade.codigo = " . $unidade . " AND adendo.codigo_tipo_adendo = " . $status . " AND adendo.status_adendo = 2",
                    "adendo.data_cad DESC",
                    null
                );


                /*foreach($listaAdendo as $key => $listaPro){

                    $totais = $itensAdendo->consultaItensAdendo(
                        null,
                        array(
                            "SUM(itensAdendo.valor_adesao) AS adesao"           => "",
                            "SUM(itensAdendo.valor_mensalidade * qt_licenca) AS mensalidade" => ""

                        ),
                        null,
                        null,
                        "itensAdendo.codigo_adendo = {$listaPro["codigoAdendo"]}",
                        null,
                        null,
                        null
                    );


                    $lista[] = array(
                        "revenda" => $listaPro,
                        "itens"   => array(
                            "quantidade"  => $totais[0]["qt_licenca"],
                            "adesao"      => $totais[0]["adesao"],
                            "mensalidade" => $totais[0]["mensalidade"]
                        )

                    );

                }*/

                foreach ($listaAdendo as $key => $listaPro)
                {
                    $totais = $itensAdendo->consultaItensAdendo(
                        null,
                        array(
                            "SUM(itensAdendo.valor_adesao) AS adesao" => "",
                            "SUM(itensAdendo.valor_mensalidade) AS mensalidade" => ""

                        ),
                        null,
                        null,
                        "itensAdendo.codigo_adendo = {$listaPro["codigoAdendo"]} and itensAdendo.item_novo_antigo = 2",
                        null,
                        null,
                        null
                    );

                    $lista[] = array(
                        "revenda" => $listaPro,
                        "itens" => array(
                            "quantidade" => $totais[0]["qt_licenca"],
                            "adesao" => $totais[0]["adesao"],
                            "mensalidade" => $totais[0]["mensalidade"]
                        )

                    );
                }

                $dados['listaAdendo'] = $lista;
            }
            else
            {
                $dados['listaAdendo'] = [];
            }

            if ($filtro["print"] == "true")
            {
                $renderiza = new renderHtmlHelper();
                $conteudo = $renderiza->render('templateRelatorio/adendo/relatorioAdendoRevendaItens', $dados);

                $exporta = new exportaDadosHelper();
                $exporta->paraPDF($conteudo, 'relatorioAdendoRevendaItens.pdf', 'P', 'A4', 'pt', true, 'UTF-8', 8, 'arial', 'I');
            }
            else
            {
                $this->view('adendo/relatorio/relatorioAdendoRevenda', $dados);
            }
        }
        else
        {
            header("Location: /principal/index/" . date('Y') . "/1");
        }
    }

    public function imprimirAdendo()
    {
        $codigo = $this->descriptografaParametro($this->getParam('codigo'));

        $adendo = new adendoModel();
        $listaAdendo = $adendo->consultaAdendo(null, null, null, null, 'codigo =' . $codigo, null, null, null);
        $dados['listaAdendo'] = $listaAdendo;

        //consulta dados de cadastro do cliente
        $cliente = new pessoaModel();
        $token = $cliente->consultaInfoEmpresa('tipo_entidade = 2 and codigo_entidade =' . $dados['listaAdendo'][0]['codigo_cliente']);
        $dados['perfilEmpresa'] = $cliente->consultaPerfilEmpresa($token[0]['token_entidade']);

        //consulta itens do adendo
        $itemAdendo = new itensAdendoModel();
        $dados['itens'] = $itemAdendo->listaItens(null, null, null, null, 'codigo_adendo =' . $dados['listaAdendo'][0]['codigo'], null, null, null);

        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] != 1)
        {
            if ($dados['perfilEmpresa'][0]['codigoUnidade'] != $_SESSION['dataEntidade'][0]['codigoEntidade'])
            {
                header('Location: /adendo/index/' . date('Y') . '/81');
            }
        }

        $vfr = $this->descriptografaParametro($this->getParam('vfr'));

        $verificaVFR = false;

        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1 && $vfr == 1)
        {
            $verificaVFR = true;
        }

        $dados['vfr'] = $verificaVFR;

        //consulta notificações do adendo
        $notificacao = new notificacaoAdendoModel();
        $dados['notificacao'] = $notificacao->consultaNotificacao(null, null, null, null, 'codigo_adendo =' . $dados['listaAdendo'][0]['codigo'], null, 'codigo desc', null);

        //consulta o tipo de adendo
        $tipoAdendo = new tipoAdendoModel();
        $dados['tipoAdendo'] = $tipoAdendo->consultaTipoAdendo(null, null, null, null, 'codigo =' . $dados['listaAdendo'][0]['codigo_tipo_adendo'], null, null, null);

        $renderiza = new renderHtmlHelper();
        $conteudo = $renderiza->render('adendo/relatorio/impressaoAdendo', $dados);

        $pdf = new geraPdfHelper();
        $pdf->gerar($conteudo, 'adendo' . $codigo . '-' . rand(0, 999) . '.pdf');
    }

    public function deleteSessionAdendo()
    {
        $codigoSession = $this->descriptografaParametro($this->getParam('codigoCliente'));

        if (isset($_SESSION["itensAdendo"][$codigoSession]))
        {
            unset($_SESSION["itensAdendo"][$codigoSession]);
        }
    }

    public function faturarAdendoRevenda()
    {
        $codigo = $this->descriptografaParametro($_POST['filtro']);

        $adendo = new adendoModel();
        $adendo->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status_faturamento_revenda" => 1
            ),
            "codigo=" . $codigo
        );
    }
}
