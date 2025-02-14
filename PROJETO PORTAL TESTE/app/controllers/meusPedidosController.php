<?php

// ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class meusPedidos extends Controller
{
    public function index_Action()
    {
        $this->verificaEntidade(1);
        $this->VerificaAcao(1);

        $codigoUsuario = $this->auth->userData('codigo');
        $tipo_entidade = $_SESSION['dataEntidade'][0]['tipo_entidade'];

        if ($this->verificaAction(86) == true)
        {
            if ($this->getParam('tipo'))
            {
                $condicaoEntidade = ' and unidade.codigo =' . $this->getParam('tipo');
            }
            else
            {
                $condicaoEntidade = null;
                $codigoUsuario = null;
            }
        }
        else
        {
            if ($this->VerificaAction(27) == true)
            {
                $condicaoUsuario = null;
            }
            else
            {
                $condicaoUsuario = ' and usuario.codigo =' . $codigoUsuario;
            }

            if ($this->auth->userData('tipo_entidade') == 1)
            {
                $condicaoEntidade = ' and unidade.codigo =' . $this->IdEntidade() . ' and usuario.tipo_entidade =' . $this->TipoEntidade() . $condicaoUsuario;
            }

            if ($this->auth->userData('tipo_entidade') == 2)
            {
                $condicaoEntidade = ' and unidade.codigo =' . $this->IdEntidade() . ' and usuario.tipo_entidade =' . $this->TipoEntidade() . $condicaoUsuario;
            }

            if ($this->auth->userData('tipo_entidade') == 3)
            {
                $condicaoEntidade = ' and unidade.codigo =' . $this->IdEntidade() . ' and usuario.tipo_entidade =' . $this->TipoEntidade() . $condicaoUsuario;
            }

            if ($this->auth->userData('tipo_entidade') == 4)
            {
                $condicaoEntidade = ' and unidade.codigo =' . $this->IdEntidade() . ' and usuario.tipo_entidade =' . $this->TipoEntidade() . $condicaoUsuario;
            }
        }

        $condicional = 'pedido.codigo_status >= 7 ' . $condicaoEntidade;

        $proposta = new propostaModel();
        $listaProposta = $proposta->consultaProposta(null, null, null, null, $condicional, 'and year(pedido.data_cad) in(' . (date('Y') - 1) . ', ' . (date('Y')) . ')', 'pedido.codigo DESC', null);
        $dados['listaProposta'] = $this->queryUnique($listaProposta, 'codigo');

        $this->view('dataMeusPedidos', $dados);
    }

    public function novo()
    {
        $this->VerificaAcao(1);

        if ($_SESSION['userData']['codigo'] != $this->getParam('user') && $this->VerificaAction(27) == false)
        {
            header("Location: /prospects/index/" . date('Y') . "/24/ac/2/msg/Usuário não tem permissão para criar pedido neste prospect!/status/0");
            exit;
        }

        $proposta = new propostaModel();
        $listaProposta = $proposta->consultaProposta(null, null, null, null, 'pedido.codigo =' . $this->getParam('codProposta'), null, null, null);
        $dados['listaProposta'] = $this->queryUnique($listaProposta, 'codigo');

        $verifica = $proposta->consultaPedido(null, ["COUNT(codigo) AS totalDePedidos" => ""], null, null, 'pedido.codigo_prospect =' . $listaProposta[0]['codigoProspect'], null, null, null);

        if (!is_null($listaProposta[0]['codigo_entidade_indicador']) && $verifica[0]['totalDePedidos'] < 2)
        {
            $parceiro = new parceiroModel();
            $dadosParceiro = $parceiro->consultaParceiro(null, null, null, null, 'parceiro.codigo = ' . $listaProposta[0]['codigo_entidade_indicador'], null, null, null);
            $dados['parceiroIndicador'] = $dadosParceiro[0];
        }

        $responsavelProspect = new responsavelProspectModel();
        $listaResponsavel = $responsavelProspect->consultaResponsavelProspectPedido(null, null, null, null, 'prospect.codigo =' . $this->getParam('codProspect'), null, null, null);
        $dados['listaResponsavel'] = $listaResponsavel;

        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        $dados['listaEstado'] = $listaEstado;

        $contabilidade = new contabilidadeModel();
        $listaContabilidade = $contabilidade->consultaContabilidade(null, null, null, null, 'contabilidade.status = 1', null, 'nomeContabilidade ASC', null);
        $dados['listaContabilidade'] = $listaContabilidade;

        $itensProposta = new itensPedidoModel();
        $listaItensProposta = $itensProposta->consultaItensPedidoCarrinho(null, null, null, null, 'itensPedido.codigo_pedido =' . $this->getParam('codProposta'), 'and itensPedido.status !=2', null, null);
        $dados['listaItens'] = $listaItensProposta;

        $aplicativo = new aplicativoModel();
        $listaAplicativo = $aplicativo->consultaAplicativoVendaNew(null, null, null, null, 'aplicativo.ativo = 1', null, null, null);
        $dados['listaAplicativo'] = $listaAplicativo;

        $listaAplicativoItens = $aplicativo->consultaAplicativoMaster(null, null, null, null, 'aplicativo.ativo = 1', null, null, null);
        $dados['listaAplicativoItens'] = $listaAplicativoItens;

        $planoPagamento = new planoPagamentoModel();
        $listaPlanoPagamento = $planoPagamento->consultaPlanoPagamento(null, null, null, null, 'planoPagamento.status = 1', 'and planoPagamento.codigo_entidade =' . $this->IdEntidade() . ' and planoPagamento.tipo_entidade =' . $this->TipoEntidade(), null, null);
        $dados['listaPlanoPagamento'] = $listaPlanoPagamento;

        $planoPagamentoDetalhe = new planoPagamentoDetalheModel();
        $listaPlanoPagamentoDetalhe = $planoPagamentoDetalhe->consultaPlanoPagamentoDetalhe(null, null, null, null, 'planoPagamentoDetalhe.codigo_plano_pagamento =' . $this->GetParam('codFP'), null, null, null);
        $dados['listaPlanoPagamentoDetalhe'] = $listaPlanoPagamentoDetalhe;

        $planoPagamentoPersonalizado = new planoPagamentoPersonalizadoModel();
        $listaPlanoPagamentoPersonalizado = $planoPagamentoPersonalizado->consultaPlanoPagamentoPersonalizado(null, null, null, null, 'planoPagamentoPersonalizado.codigo_pedido =' . $this->GetParam('codProposta'), ' AND planoPagamentoPersonalizado.codigo_plano_pagamento =' . $this->GetParam('codFP') . ' AND planoPagamentoPersonalizado.status = 1', 'planoPagamentoPersonalizado.data_vencimento ASC', null);
        $dados['listaPlanoPagamentoPersonalizado'] = $listaPlanoPagamentoPersonalizado;

        $equipamento = new equipamentoModel();
        $listaEquipamento = $equipamento->consultaEquipamento(null, null, null, null, 'equipamento.status = 1', null, null, null);
        $dados['listaEquipamento'] = $listaEquipamento;

        $ramoAtividade = new ramoAtividadeModel();
        $listaRamoAtividade = $ramoAtividade->consultaRamoAtividade(null, null, null, null, null, null, 'nome ASC', null);
        $dados['listaRamoAtividade'] = $listaRamoAtividade;

        $percepcao = new percepcaoPedidoModel();
        $listaPercepcaoPedido = $percepcao->consultaPercepcaoPedido(null, null, null, null, null, null, null, null);
        $dados['listaPercepcaoPedido'] = $listaPercepcaoPedido;

        $tipoPedido = new tipoPedidoModel();
        $listaTipoPedido = $tipoPedido->consultaTipoPedido(null, null, null, null, "tipoPedido.status != 0", null, "tipoPedido.nome ASC", null);
        $dados['listaTipoPedido'] = $listaTipoPedido;

        $listaPlanoPagamentoPedido = $planoPagamento->consultaPlanoPeloCodigoPedido(' planoPagamentoPersonalizado.codigo_pedido = ' . $this->GetParam('codProposta'));
        $dados['listaPlanoPagamentoPedido'] = $listaPlanoPagamentoPedido;

        $detalhamentoDoParcelamento = $planoPagamentoPersonalizado->consultaPlanoPagamentoPersonalizado(null, null, null, null, 'planoPagamentoPersonalizado.codigo_pedido =' . $this->GetParam('codProposta'), ' AND planoPagamentoPersonalizado.status = 1', 'planoPagamentoPersonalizado.data_vencimento ASC', null);
        $dados['detalhamentoDoParcelamento'] = $detalhamentoDoParcelamento;

        $this->view('meusPedidosNovo', $dados);
    }

    public function gravar()
    {
        $this->VerificaAcao(2);

        //* Validações do formulário
        $ver = new verificaModel();
        $emailEmpresa = $ver->ValidaEmail($email = "{$_POST['email']}");
        $emailResponsavel = $ver->ValidaEmail($email = "{$_POST['emailResponsavel']}");

        $conversao = new conversaoHelper();

        //verifica se foi informado uma contabilidade temp
        if ($_POST['contabilidade'] == 0 && $_POST['contabilidadeTemp'] != '')
        {
            $contadorTemp = $_POST['contabilidadeTemp'];
        }
        else
        {
            $contadorTemp = '';
        }

        $retornoValidacao = null;
        $retornoValidacaoCamposForms = null;

        if ($_POST['tipoPedido'] == "" || $_POST['tipoPedido'] == -1)
        {
            //$retornoValidacao .= "/Selecione o tipo do Pedido! <br>";
            $retornoValidacaoCamposForms .= '/tipoPedido';
        }
        if ($_POST['cliente'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo Nome Razão Socia! <br>";
            $retornoValidacaoCamposForms .= '/cliente';
        }

        if ($_POST['cpfCnpj'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo CNPJ ou CPF do prospect! <br>";
            $retornoValidacaoCamposForms .= '/cpfCnpj';
        }
        else
        {
            $validaCnpjCpfProspect = new validaCnpjCpfHelper($_POST['cpfCnpj']);

            if ($validaCnpjCpfProspect->valida() != true)
            {
                $retornoValidacao .= "/CNPJ ou CPF do Cliente inválido!";
                $retornoValidacaoCamposForms .= '/cpfCnpj';
            }

            $soNumeroCnpjCpf = $conversao->soNumero($_POST['cpfCnpj']);

            if ($_POST['pessoa'] == 2 && strlen($soNumeroCnpjCpf) < 14)
            {
                $retornoValidacao .= "/CNPJ do Cliente inválido!";
            }
        }

        if ($_POST['endereco'] == "")
        {
            //$retornoValidacao .=  "/Preencha o campo Endereço!";
            $retornoValidacaoCamposForms .= '/endereco';
        }

        if ($_POST['numero'] == "")
        {
            //$retornoValidacao .=  "/Preencha o campo Número!";
            $retornoValidacaoCamposForms .= '/numero';
        }

        if ($_POST['cep'] == "")
        {
            //$retornoValidacao .=  "/Preencha o campo CEP!";
            $retornoValidacaoCamposForms .= '/cep';
        }
        else
        {
            $resultadoCepValidado = $conversao->validarCep($_POST['cep']);

            if ($resultadoCepValidado == false)
            {
                $retornoValidacao .= "/CEP do Cliente está inválido!";
                $retornoValidacaoCamposForms .= '/cep';
            }
        }

        if ($_POST['bairro'] == "")
        {
            //$retornoValidacao .=  "/Preencha o campo Bairro!";
            $retornoValidacaoCamposForms .= '/bairro';
        }
        if ($_POST['telefone'] == "")
        {
            //$retornoValidacao .=  "/Preencha o campo Telefone!";
            $retornoValidacaoCamposForms .= '/telefone';
        }
        if ($_POST['email'] == "")
        {
            //$retornoValidacao .=  "/Preencha o campo E-mail!";
            $retornoValidacaoCamposForms .= '/email';
        }

        if ($emailEmpresa == false)
        {
            $retornoValidacao .= "/O e-mail da empresa está inválido";
            $retornoValidacaoCamposForms .= '/email';
        }

        if ($_POST['regimeTributario'] == 0)
        {
            //$retornoValidacao .=  "/Selecione um regime tributário!";
            $retornoValidacaoCamposForms .= '/regimeTributario';
        }

        if ($_POST["dataPrimeiraMensalidade"] == "")
        {
            //$retornoValidacao .=  "/A data da Primeira Mensalidade é obrigatório!";
            $retornoValidacaoCamposForms .= '/dataPrimeiraMensalidade';
        }
        else
        {
            $validaPrimeiraMensalidade = $this->validaVencimentoPrimeiraMensalidadeEasyren($this->getParam('codProposta'), $_POST['dataPrimeiraMensalidade']);
            if (!$validaPrimeiraMensalidade)
            {
                $retornoValidacao .= "/A data de vencimento da primeira mensalidade não pode ser superior a 2 dias";
                $retornoValidacaoCamposForms .= '/dataPrimeiraMensalidade';
            }
        }

        $erroApresentaPorAbas = null;
        if (!is_null($retornoValidacaoCamposForms))
        {
            $erroApresentaPorAbas = '/Campos não preechidos corretamente em "Informações do Cliente"';
            $retornoValidacao = $erroApresentaPorAbas . $retornoValidacao;
        }

        if ($_POST['nomeResponsavel'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo Nome Responsável!";
            $retornoValidacaoCamposForms .= '/nomeResponsavel';
        }
        if ($_POST['rgResponsavel'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo Rg do Responsável!";
            $retornoValidacaoCamposForms .= '/rgResponsavel';
        }
        if ($_POST['cpfResponsavel'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo CPF do Responsável!";
            $retornoValidacaoCamposForms .= '/cpfResponsavel';
        }
        else
        {
            $validaCnpjCpfResponsavel = new validaCnpjCpfHelper($_POST['cpfResponsavel']);

            if ($validaCnpjCpfResponsavel->valida() != true)
            {
                $retornoValidacao .= "/CPF do Responsável está inválido!";
                $retornoValidacaoCamposForms .= '/cpfResponsavel';
            }
        }

        if ($_POST['estadoResponsavel'])
        {
            if ($_POST['estadoResponsavel'] == -1)
            {
                //$retornoValidacao .=  "/Selecione a UF do responsável!";
                $retornoValidacaoCamposForms .= '/estadoResponsavel';
            }
        }
        if ($_POST['cidadeResponsavel'] == 0)
        {
            //$retornoValidacao .=  "/Selecione a Cidade do responsável!";
            $retornoValidacaoCamposForms .= '/cidadeResponsavel';
        }
        if ($_POST['celularResponsavel'] == "")
        {
            //$retornoValidacao .=  "/Preencha o campo Celular do Responsável!";
            $retornoValidacaoCamposForms .= '/celularResponsavel';
        }
        if ($_POST['emailResponsavel'] == "")
        {
            //$retornoValidacao .=  "/Preencha o campo E-mail do Responsável!";
            $retornoValidacaoCamposForms .= '/emailResponsavel';
        }
        elseif ($emailResponsavel == false)
        {
            $retornoValidacao .= "/O e-mail do Responsável está inválido!";
            $retornoValidacaoCamposForms .= '/emailResponsavel';
        }

        if (is_null($erroApresentaPorAbas) && !is_null($retornoValidacaoCamposForms))
        {
            $erroApresentaPorAbas = '/Campos não preechidos corretamente em "Responsável Legal"';
            $retornoValidacao = $erroApresentaPorAbas . $retornoValidacao;
        }

        if (isset($_POST['cliente']) && is_null($retornoValidacao) && is_null($retornoValidacaoCamposForms))
        {
            $db = new prospectModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "nome_cliente" => strip_tags($_POST['fantasia']),
                    "nome_cliente_razao" => strip_tags($_POST['cliente']),
                    "cnpj_cpf" => strip_tags($_POST['cpfCnpj']),
                    "tipo_pessoa" => strip_tags($_POST['pessoa']),
                    "inscricao_estadual" => strip_tags($_POST['ie']),
                    "inscricao_mul" => strip_tags($_POST['iMunicipal']),
                    "inscricao_rural" => strip_tags($_POST['iRural']),
                    "endereco" => strip_tags($_POST['endereco']),
                    "numero" => strip_tags($_POST['numero']),
                    "cep" => strip_tags($_POST['cep']),
                    "bairro" => strip_tags($_POST['bairro']),
                    "cidade_codigo" => strip_tags($_POST['cidade']),
                    "fone" => strip_tags($_POST['telefone']),
                    "fax" => strip_tags($_POST['fax']),
                    "email" => strip_tags($_POST['email']),
                    "site" => strip_tags($_POST['site']),
                    "codigo_contabilidade" => strip_tags($_POST['contabilidade']),
                    "observacao" => strip_tags($_POST['observacao']),
                    "codigo_ramo_atividade" => ($_POST['ramoAtividade']),
                    "codigo_status" => 7,
                    "situacao" => 2,
                    "nome_contador_temp" => strip_tags($contadorTemp),
                    "regime_tributario" => $_POST['regimeTributario']
                ),
                "codigo=" . $this->getParam('codProspect')
            );

            $db = new responsavelProspectModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "nome_responsavel" => strip_tags($_POST['nomeResponsavel']),
                    "rg_responsavel" => strip_tags($_POST['rgResponsavel']),
                    "orgao_exped_responsavel" => strip_tags($_POST['oExpedidorResponsavel']),
                    "cpf_responsavel" => strip_tags($_POST['cpfResponsavel']),
                    "codigo_cidade" => $_POST['cidadeResponsavel'],
                    "endereco_responsavel" => strip_tags($_POST['enderecoResponsavel']),
                    "numero_responsavel" => strip_tags($_POST['numeroResponsavel']),
                    "cep_responsavel" => strip_tags($_POST['cepResponsavel']),
                    "bairro_responsavel" => strip_tags($_POST['bairroResponsavel']),
                    "fone_responsavel" => strip_tags($_POST['telefoneResponsavel']),
                    "celular_responsavel" => strip_tags($_POST['celularResponsavel']),
                    "email_responsavel" => strip_tags($_POST['emailResponsavel']),
                    "observacao_responsavel" => strip_tags($_POST['observacaoResponsavel']),
                    "procurador" => $_POST['procuradorResponsavel']
                ),
                "codigo=" . $_POST['codigoResponsavel']
            );

            $db = new meusPedidosModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "data_pedido" => $this->DataHora(),
                    "codigo_status" => 7,
                    "status" => 2,
                    "codigo_percepcao" => $_POST['percepcao'],
                    "codigo_tipo_pedido" => $_POST['tipoPedido'],
                    "data_primeira_mensalidade" => $this->converteData->ConvDate($_POST['dataPrimeiraMensalidade'])
                ),
                "codigo = {$this->getParam('codProposta')} and codigo_prospect = {$this->getParam('codProspect')}"
            );

            foreach ($_POST['diaVencimento'] as $keyPro => $valuePro)
            {
                $db = new itensPedidoModel();
                $db->update(
                    null,
                    array(
                        "dia_vencimento" => $valuePro
                    ),
                    "codigo_produto = '{$keyPro}' and codigo_pedido = {$this->getParam('codProposta')}"
                );
            }

            if (isset($_POST['equipamento']))
            {
                foreach ($_POST['equipamento'] as $keyEqui => $valueEqui)
                {
                    $db = new equipamentoPedidoModel();
                    $db->insert(null, array(
                        "data_cad" => $this->DataHora(),
                        "data_alt" => "",
                        "codigo_equipamento" => $valueEqui,
                        "codigo_pedido" => $this->getParam('codProposta'),
                        "status" => 1
                    ));
                }

                foreach ($_POST['quantidadeEqui'] as $keyQuantEqui => $valueQuantEqui)
                {
                    $db = new equipamentoPedidoModel();
                    $db->update(
                        null,
                        array(
                            "quantidade" => $valueQuantEqui
                        ),
                        "codigo_equipamento = '{$keyQuantEqui}' and codigo_pedido = {$this->getParam('codProposta')}"
                    );
                }
            }

            //consulta os dados do pedido para identificar se é do EasyRen
            $db = new meusPedidosModel();
            $dadosPedido = $db->consultaMeusPedidos(null, null, null, null, "codigo={$this->getParam('codProposta')}", null, null, null);

            if (count($dadosPedido) > 0 && $dadosPedido[0]['pedidoEasyRen'] == 's')
            {
                $msgDescricaoAtividade = 'Você pode faturar o pedido automaticamente clicando em "Faturar pedido EasyRen", assim que o contrato digital for assinado pelo cliente a ativação na plataforma EasyRen será imediata';
            }
            else
            {
                $msgDescricaoAtividade = 'Será necessário aguardar a aprovação do pedido pela matriz.';
            }

            //** mudar o status para pedido gerado
            $db = new eventosProspectModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                "codigo_usuario" => $_SESSION['userData']['codigo'],
                "codigo_prospect" => $this->getParam('codProspect'),
                "codigo_pedido" => $this->getParam('codProposta'),
                "titulo" => "Novo pedido gerado código: Nº " . $this->getParam('codProposta'),
                "descricao" => $msgDescricaoAtividade,
                "codigo_status" => 7,
                "data_prevista" => '',
                "tipo_evento" => 1,
                "status" => 1
            ));

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO PEDIDO PARA PROSPEC: ' . $this->getParam('codProposta'));


            echo "!1/Novo pedido gerado com sucesso!";
        }
        else
        {
            echo "!carrinho/{$retornoValidacao}/content/{$retornoValidacaoCamposForms}";
            exit;
        }
    }

    public function verificaCpfCnpjExistente()
    {
        $ver = new verificaModel();

        // Esta regra serve para verificar o CPF/CNPJ existente nas seguintes pessoas
        /**/
        $prospectCpfCnpj = $ver->DadosVerifica('prospect', " cnpj_cpf = '{$_POST['cpfCnpj']}' and codigo != " . $this->getParam('codProspect'));
        /**/
        $clienteCpfCnpj = $ver->DadosVerifica('cliente', " cnpjCpf = '{$_POST['cpfCnpj']}'");
        /**/
        $funcionarioCpfCnpj = $ver->DadosVerifica('funcionario', " cnpj_cpf = '{$_POST['cpfCnpj']}'");
        /**/
        $unidadeCpfCnpj = $ver->DadosVerifica('unidade', " cnpjCpf = '{$_POST['cpfCnpj']}'");
        /**/
        $contabilidadeCpfCnpj = $ver->DadosVerifica('contabilidade', " cnpjCpf = '{$_POST['cpfCnpj']}'");
        /**/
        $responsavelProspectCpfCnpj = $ver->DadosVerifica('responsavelProspect', " cpf_responsavel = '{$_POST['cpfResponsavel']}' and codigo != {$_POST['codigoResponsavel']}");
        // FIM - Esta regra serve para verificar o CPF/CNPJ existente nas seguintes pessoas

        if ($prospectCpfCnpj == true || $clienteCpfCnpj == true || $funcionarioCpfCnpj == true || $unidadeCpfCnpj == true || $contabilidadeCpfCnpj == true || $responsavelProspectCpfCnpj == true)
        {
            return true;
        }

        return false;
    }

    public function verificaEmailExistente()
    {
        $ver = new verificaModel();

        // Esta regra serve para verificar o email existente nas seguintes pessoas
        /**/
        $prospectEmail = $ver->DadosVerifica('prospect', " email = '{$_POST['email']}' and codigo != " . $this->getParam('codProspect'));
        /**/
        $clienteEmail = $ver->DadosVerifica('cliente', " email = '{$_POST['email']}'");
        /**/
        $funcionarioEmail = $ver->DadosVerifica('funcionario', " email = '{$_POST['email']}'");
        /**/
        $unidadeEmail = $ver->DadosVerifica('unidade', " email = '{$_POST['email']}'");
        /**/
        $contabilidadeEmail = $ver->DadosVerifica('contabilidade', " email = '{$_POST['email']}'");
        /**/
        $usuarioEmail = $ver->DadosVerifica('usuario', " email = '{$_POST['email']}'");
        /**/
        $responsavelProspectEmail = $ver->DadosVerifica('responsavelProspect', " email_responsavel = '{$_POST['emailResponsavel']}'  and codigo != {$_POST['codigoResponsavel']}");
        // FIM - Esta regra serve para verificar o email existente nas seguintes pessoas

        if ($prospectEmail == true || $clienteEmail == true || $funcionarioEmail == true || $unidadeEmail == true || $contabilidadeEmail == true || $usuarioEmail == true || $responsavelProspectEmail == true)
        {
            return true;
        }

        return false;
    }

    public function editar()
    {
        $this->VerificaAcao(1);

        $proposta = new propostaModel();
        $listaProposta = $proposta->consultaProposta(null, null, null, null, 'pedido.codigo =' . $this->getParam('codProposta'), ' and prospect.codigo = ' . $this->getParam('codProspect'), null, 1);
        $dados['listaProposta'] = $listaProposta;

        $verifica = $proposta->consultaPedido(null, ["COUNT(codigo) AS totalDePedidos" => ""], null, null, 'pedido.codigo_prospect =' . $listaProposta[0]['codigoProspect'], null, null, null);

        if (!is_null($listaProposta[0]['codigo_entidade_indicador']) && $verifica[0]['totalDePedidos'] < 2)
        {
            $parceiro = new parceiroModel();
            $dadosParceiro = $parceiro->consultaParceiro(null, null, null, null, 'parceiro.codigo = ' . $listaProposta[0]['codigo_entidade_indicador'], null, null, null);
            $dados['parceiroIndicador'] = $dadosParceiro[0];
        }

        $responsavelProspect = new responsavelProspectModel();
        $listaResponsavel = $responsavelProspect->consultaResponsavelProspectPedido(null, null, null, null, 'prospect.codigo =' . $this->getParam('codProspect'), null, null, null);
        $dados['listaResponsavel'] = $listaResponsavel;

        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        $dados['listaEstado'] = $listaEstado;

        $contabilidade = new contabilidadeModel();
        $listaContabilidade = $contabilidade->consultaContabilidade(null, null, null, null, 'contabilidade.status = 1', null, 'nomeContabilidade ASC', null);
        $dados['listaContabilidade'] = $listaContabilidade;

        $itensProposta = new itensPedidoModel();
        $listaItensProposta = $itensProposta->consultaItensPedidoCarrinho(null, null, null, null, 'itensPedido.codigo_pedido =' . $this->getParam('codProposta'), 'and itensPedido.status !=2', null, null);
        $dados['listaItens'] = $listaItensProposta;

        $aplicativo = new aplicativoModel();
        $listaAplicativo = $aplicativo->consultaAplicativoVendaNew(null, null, null, null, 'aplicativo.ativo = 1', null, null, null);
        $dados['listaAplicativo'] = $listaAplicativo;

        $listaAplicativoItens = $aplicativo->consultaAplicativoMaster(null, null, null, null, 'aplicativo.ativo = 1', null, null, null);
        $dados['listaAplicativoItens'] = $listaAplicativoItens;

        $planoPagamento = new planoPagamentoModel();
        $listaPlanoPagamento = $planoPagamento->consultaPlanoPagamento(null, null, null, null, 'planoPagamento.status = 1', 'and planoPagamento.codigo_entidade =' . $this->IdEntidade() . ' and planoPagamento.tipo_entidade =' . $this->TipoEntidade(), null, null);
        $dados['listaPlanoPagamento'] = $listaPlanoPagamento;

        $planoPagamentoDetalhe = new planoPagamentoDetalheModel();
        $listaPlanoPagamentoDetalhe = $planoPagamentoDetalhe->consultaPlanoPagamentoDetalhe(null, null, null, null, 'planoPagamentoDetalhe.codigo_plano_pagamento =' . $this->GetParam('codFP'), null, null, null);
        $dados['listaPlanoPagamentoDetalhe'] = $listaPlanoPagamentoDetalhe;

        $planoPagamentoPersonalizado = new planoPagamentoPersonalizadoModel();
        $listaPlanoPagamentoPersonalizado = $planoPagamentoPersonalizado->consultaPlanoPagamentoPersonalizado(null, null, null, null, 'planoPagamentoPersonalizado.codigo_pedido =' . $this->GetParam('codProposta'), ' AND planoPagamentoPersonalizado.codigo_plano_pagamento =' . $this->GetParam('codFP') . ' AND planoPagamentoPersonalizado.status = 1', 'planoPagamentoPersonalizado.data_vencimento ASC', null);
        $dados['listaPlanoPagamentoPersonalizado'] = $listaPlanoPagamentoPersonalizado;

        $equipamento = new equipamentoModel();
        $listaEquipamento = $equipamento->consultaEquipamento(null, null, null, null, 'equipamento.status = 1', null, null, null);
        $dados['listaEquipamento'] = $listaEquipamento;

        $equipamentoPedido = new equipamentoPedidoModel();
        $listaEquipamentoPedido = $equipamentoPedido->consultaEquipamentoPedidoAlt(null, null, null, null, 'equipamentoPedido.codigo_pedido =' . $this->getParam('codProposta'), null, null, null);
        $dados['listaEquipamentoPedido'] = $listaEquipamentoPedido;

        $ramoAtividade = new ramoAtividadeModel();
        $listaRamoAtividade = $ramoAtividade->consultaRamoAtividade(null, null, null, null, null, null, 'nome ASC', null);
        $dados['listaRamoAtividade'] = $listaRamoAtividade;

        $percepcao = new percepcaoPedidoModel();
        $listaPercepcaoPedido = $percepcao->consultaPercepcaoPedido(null, null, null, null, null, null, null, null);
        $dados['listaPercepcaoPedido'] = $listaPercepcaoPedido;

        $tipoPedido = new tipoPedidoModel();
        $listaTipoPedido = $tipoPedido->consultaTipoPedido(null, null, null, null, "tipoPedido.status != 0", null, "tipoPedido.nome ASC", null);
        $dados['listaTipoPedido'] = $listaTipoPedido;

        $listaPlanoPagamentoPedido = $planoPagamento->consultaPlanoPeloCodigoPedido(' planoPagamentoPersonalizado.codigo_pedido = ' . $this->GetParam('codProposta'));
        $dados['listaPlanoPagamentoPedido'] = $listaPlanoPagamentoPedido;

        $detalhamentoDoParcelamento = $planoPagamentoPersonalizado->consultaPlanoPagamentoPersonalizado(null, null, null, null, 'planoPagamentoPersonalizado.codigo_pedido =' . $this->GetParam('codProposta'), ' AND planoPagamentoPersonalizado.status = 1', 'planoPagamentoPersonalizado.data_vencimento ASC', null);
        $dados['detalhamentoDoParcelamento'] = $detalhamentoDoParcelamento;

        $this->view('meusPedidosAlt', $dados);
    }

    public function alterar()
    {
        $this->VerificaAcao(2);

        //* Validações do formulário
        $ver = new verificaModel();
        $emailEmpresa = $ver->ValidaEmail($email = "{$_POST['email']}");
        $emailResponsavel = $ver->ValidaEmail($email = "{$_POST['emailResponsavel']}");

        $conversao = new conversaoHelper();

        //verifica se foi informado uma contabilidade temp
        if ($_POST['contabilidade'] == 0 && $_POST['contabilidadeTemp'] != '')
        {
            $contadorTemp = $_POST['contabilidadeTemp'];
        }
        else
        {
            $contadorTemp = '';
        }

        $retornoValidacao = null;
        $retornoValidacaoCamposForms = null;

        if ($_POST['tipoPedido'] == "" || $_POST['tipoPedido'] == -1)
        {
            //$retornoValidacao .= "/Selecione o tipo do Pedido!";
            $retornoValidacaoCamposForms .= '/tipoPedido';
        }
        if ($_POST['cliente'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo Nome Razão Socia!";
            $retornoValidacaoCamposForms .= '/cliente';
        }
        if (!isset($_POST['pessoa']))
        {
            $retornoValidacao .= "/Selecione o tipo de Pessoa!";
            $retornoValidacaoCamposForms .= '/pessoa';
        }
        if ($_POST['cpfCnpj'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo CPF/CNPJ!";
            $retornoValidacaoCamposForms .= '/cpfCnpj';
        }
        else
        {
            $validaCnpjCpfProspect = new validaCnpjCpfHelper($_POST['cpfCnpj']);

            if ($validaCnpjCpfProspect->valida() != true)
            {
                $retornoValidacao .= "/CNPJ ou CPF do Cliente inválido!";
                $retornoValidacaoCamposForms .= '/cpfCnpj';
            }

            $soNumeroCnpjCpf = $conversao->soNumero($_POST['cpfCnpj']);

            if ($_POST['pessoa'] == '2' && strlen($soNumeroCnpjCpf) < 14)
            {
                $retornoValidacao .= "/CNPJ do Cliente inválido!";
            }
        }
        if ($_POST['endereco'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo Endereço!";
            $retornoValidacaoCamposForms .= '/endereco';
        }
        if ($_POST['numero'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo Número";
            $retornoValidacaoCamposForms .= '/numero';
        }
        if ($_POST['cep'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo CEP!";
            $retornoValidacaoCamposForms .= '/cep';
        }
        if ($_POST['bairro'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo Bairro!";
            $retornoValidacaoCamposForms .= '/bairro';
        }
        if ($_POST['telefone'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo Telefone!";
            $retornoValidacaoCamposForms .= '/telefone';
        }
        if ($_POST['email'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo e-mail!";
            $retornoValidacaoCamposForms .= '/email';
        }
        if ($emailEmpresa == false)
        {
            //$retornoValidacao .= "/O e-mail da empresa está inválido!";
            $retornoValidacaoCamposForms .= '/email';
        }

        if ($_POST["dataPrimeiraMensalidade"] == "")
        {
            //$retornoValidacao .= "/A data da Primeira Mensalidade é obrigatório!";
            $retornoValidacaoCamposForms .= '/dataPrimeiraMensalidade';
        }
        else
        {
            $validaPrimeiraMensalidade = $this->validaVencimentoPrimeiraMensalidadeEasyren($this->getParam('codProposta'), $_POST['dataPrimeiraMensalidade']);

            if (!$validaPrimeiraMensalidade)
            {
                $retornoValidacao .= "/A data de vencimento da primeira mensalidade não pode ser superior a 2 dias!";
                $retornoValidacaoCamposForms .= 'dataPrimeiraMensalidade';
            }
        }

        $erroApresentaPorAbas = null;
        if (!is_null($retornoValidacao))
        {
            $erroApresentaPorAbas = true;
        }

        if ($_POST['nomeResponsavel'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo Nome Responsável!";
            $retornoValidacaoCamposForms .= '/nomeResponsavel';
        }
        if ($_POST['rgResponsavel'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo Rg do Responsável!";
            $retornoValidacaoCamposForms .= '/rgResponsavel';
        }
        if ($_POST['cpfResponsavel'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo CPF do Responsável!";
            $retornoValidacaoCamposForms .= '/cpfResponsavel';
        }
        if ($_POST['celularResponsavel'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo Celular do Responsável!";
            $retornoValidacaoCamposForms .= '/celularResponsavel';
        }
        if ($_POST['emailResponsavel'] == "")
        {
            //$retornoValidacao .= "/Preencha o campo E-mail do Responsável!";
            $retornoValidacaoCamposForms .= '/emailResponsavel';
        }
        if ($emailResponsavel == false)
        {
            $retornoValidacao .= "/O email do responsável está inválido!";
            $retornoValidacaoCamposForms .= '/emailResponsavel';
        }

        if (is_null($erroApresentaPorAbas) && !is_null($retornoValidacaoCamposForms))
        {
            $erroApresentaPorAbas = '/Campos não preechidos na em "Responsável Legal"';
            $retornoValidacao = $erroApresentaPorAbas . $retornoValidacao;
        }

        if (is_null($retornoValidacao) && is_null($retornoValidacaoCamposForms))
        {
            $db = new prospectModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "nome_cliente" => strip_tags($_POST['fantasia']),
                    "nome_cliente_razao" => strip_tags($_POST['cliente']),
                    "cnpj_cpf" => strip_tags($_POST['cpfCnpj']),
                    "tipo_pessoa" => strip_tags($_POST['pessoa']),
                    "inscricao_estadual" => strip_tags($_POST['ie']),
                    "inscricao_mul" => strip_tags($_POST['iMunicipal']),
                    "inscricao_rural" => strip_tags($_POST['iRural']),
                    "endereco" => strip_tags($_POST['endereco']),
                    "numero" => strip_tags($_POST['numero']),
                    "cep" => strip_tags($_POST['cep']),
                    "bairro" => strip_tags($_POST['bairro']),
                    "cidade_codigo" => strip_tags($_POST['cidade']),
                    "fone" => strip_tags($_POST['telefone']),
                    "fax" => strip_tags($_POST['fax']),
                    "email" => strip_tags($_POST['email']),
                    "site" => strip_tags($_POST['site']),
                    "codigo_contabilidade" => strip_tags($_POST['contabilidade']),
                    "observacao" => strip_tags($_POST['observacao']),
                    "codigo_ramo_atividade" => ($_POST['ramoAtividade']),
                    "codigo_status" => 7,
                    "nome_contador_temp" => strip_tags($contadorTemp),
                    "regime_tributario" => $_POST['regimeTributario']
                ),
                "codigo=" . $this->getParam('codProspect')
            );

            $db = new responsavelProspectModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "nome_responsavel" => strip_tags($_POST['nomeResponsavel']),
                    "rg_responsavel" => strip_tags($_POST['rgResponsavel']),
                    "orgao_exped_responsavel" => strip_tags($_POST['oExpedidorResponsavel']),
                    "cpf_responsavel" => strip_tags($_POST['cpfResponsavel']),
                    "codigo_cidade" => $_POST['cidadeResponsavel'],
                    "endereco_responsavel" => strip_tags($_POST['enderecoResponsavel']),
                    "numero_responsavel" => strip_tags($_POST['numeroResponsavel']),
                    "cep_responsavel" => strip_tags($_POST['cepResponsavel']),
                    "bairro_responsavel" => strip_tags($_POST['bairroResponsavel']),
                    "fone_responsavel" => strip_tags($_POST['telefoneResponsavel']),
                    "celular_responsavel" => strip_tags($_POST['celularResponsavel']),
                    "email_responsavel" => strip_tags($_POST['emailResponsavel']),
                    "observacao_responsavel" => strip_tags($_POST['observacaoResponsavel']),
                    "procurador" => $_POST['procuradorResponsavel']
                ),
                "codigo=" . $_POST['codigoResponsavel']
            );


            $db = new meusPedidosModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_status" => 7,
                    "status" => 2,
                    "codigo_percepcao" => $_POST['percepcao'],
                    "codigo_tipo_pedido" => $_POST['tipoPedido'],
                    "data_primeira_mensalidade" => $this->converteData->ConvDate($_POST['dataPrimeiraMensalidade'])
                ),
                "codigo=" . $this->getParam('codProposta')
            );

            //** mudar o status para pedido gerado
            $db = new eventosProspectModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => $this->getParam('codUnid'),
                "codigo_usuario" => $_SESSION['userData']['codigo'],
                "codigo_prospect" => $this->getParam('codProspect'),
                "codigo_pedido" => $this->getParam('codProposta'),
                "titulo" => "Pedido Nº {$this->getParam('codProposta')} foi Alterado",
                "descricao" => "Será necessário aguardar a aprovação do pedido pela matriz.",
                "codigo_status" => 7,
                "data_prevista" => '',
                "tipo_evento" => 1,
                "status" => 1
            ));

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU PEDIDO CÓDIGO: ' . $this->getParam('codProposta'));

            if (!isset($_POST['botaoModal']))
            {
                echo "!car/Pedido alterado com sucesso!";
            }
            else
            {
                echo "!1/Pedido alterado com sucesso!";
            }
        }
        else
        {
            echo "!carrinho/{$retornoValidacao}/content/{$retornoValidacaoCamposForms}";
            exit;
        }
    }

    public function cancelarMeusPedidos()
    {
        $db = new propostaModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "codigo_status" => 20
            ),
            "codigo=" . $this->getParam('codPedido')
        );

        $dbP = new prospectModel();
        $dbP->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "codigo_status" => 20
            ),
            "codigo=" . $this->getParam('codProspect')
        );


        $dbS = new eventosProspectModel();
        $dbS->insert(null, array(
            "data_cad" => $this->DataHora(),
            "codigo_entidade" => $this->getParam('codUnid'),
            "codigo_usuario" => $this->auth->userData('codigo'),
            "codigo_prospect" => $this->getParam('codProspect'),
            "codigo_pedido" => $this->getParam('codPedido'),
            "titulo" => "Pedido Nº {$this->getParam('codPedido')} foi Cancelado",
            "descricao" => "",
            "codigo_status" => 20,
            "data_prevista" => '',
            "tipo_evento" => 1,
            "status" => 1
        ));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CANCELAMENTO', $acao = 'CANCELOU PEDIDO CÓDIGO: ' . $this->getParam('codPedido'));

        $referer = getallheaders()['Referer'];
        header("Location: {$referer}/ac/2/msg/Pedido cancelada com sucesso!/status/1");
    }

    public function alterarStatus()
    {
        $this->VerificaAcao(2);

        $db = new prospectModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "codigo_status" => 4
            ),
            "codigo=" . $this->getParam('codProspect')
        );

        $db = new meusPedidosModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "codigo_status" => 4,
                "status" => 1
            ),
            "codigo_prospect=" . $this->getParam('codProspect')
        );


        $db = new eventosProspectModel();
        $db->insert(null, array(
            "data_cad" => $this->DataHora(),
            "codigo_entidade" => $this->getParam('codUnid'),
            "codigo_usuario" => $this->auth->userData('codigo'),
            "codigo_prospect" => $this->getParam('codProspect'),
            "codigo_pedido" => $this->getParam('codPedido'),
            "titulo" => "O Pedido Nº {$this->getParam('codPedido')} foi Alterado para Proposta Gerada",
            "descricao" => "",
            "codigo_status" => 4,
            "data_prevista" => '',
            "tipo_evento" => 1,
            "status" => 1
        ));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU PEDIDO CÓDIGO: ' . $this->getParam('codPedido') . 'PARA PROPOSTA GERADA');

        header("Location: /proposta/editar/" . date('Y') . "/25/codProposta/" . $this->getParam('codPedido') . "/codProspect/" . $this->getParam('codProspect') . "/codFP/" . $this->getParam('codFP'));
    }

    public function adicionarEquipamento()
    {
        if (isset($_POST['equipamentoEqui']))
        {
            foreach ($_POST['equipamentoEqui'] as $keyEqui => $valueEqui)
            {
                $db = new equipamentoPedidoModel();
                $db->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "data_alt" => "",
                    "codigo_equipamento" => $valueEqui,
                    "codigo_pedido" => $this->getParam('codProposta'),
                    "status" => 1
                ));
            }

            foreach ($_POST['quantidadeEqui'] as $keyQuantEqui => $valueQuantEqui)
            {
                $db = new equipamentoPedidoModel();
                $db->update(
                    null,
                    array(
                        "quantidade" => $valueQuantEqui
                    ),
                    "codigo_equipamento = '{$keyQuantEqui}' and codigo_pedido = {$this->getParam('codProposta')}"
                );
            }
        }

        echo "!1/Cadastro efetuado com sucesso!";
    }

    public function excluirEquipamento()
    {
        $db = new equipamentoPedidoModel();
        $db->delete('codigo =' . $this->getParam('keyEquipamento'));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'EXCLUSÃO', $acao = 'EXCLUIU O EQUIPAMENTO CÓDIGO: ' . $this->getParam('keyEquipamento') . ' DO PEDIDO: ' . $this->getParam('codPedido'));

        echo "!3/Exlusão efetuado com sucesso!";
    }

    public function gerarContrato()
    {
        $this->VerificaAcao(2);

        if ($this->GetParam('versaoDoc') == 'novo')
        {
            //gera novamente
            $this->imprimirContrato($this->getParam('codProposta'));
            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'GEROU DOCUMENTO', $acao = 'GEROU O CONTRATO PARA O PEDIDO CÓDIGO: ' . $this->getParam('codProposta'));
        }
        else
        {
            $documentoGerado = new documentoGeradoModel();
            $doc = $documentoGerado->read(null, null, null, null, 'tipoDocumento = 1 and codigoPedido =' . $this->getParam('codProposta'), null, 'codigo DESC', 1);

            if (count($doc) > 0)
            {
                //retorna o codigo do contrato que ja foi gerado para ser reimprido
                echo json_encode(array("codigoDoc" => $doc[0]['codigo']));
            }
            else
            {
                //gera novamente
                echo json_encode(array("codigoDoc" => 0));
            }
        }

        if ($this->getParam('status') == 8 || $this->getParam('status') == 13)
        {
            $db = new pedidoModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_status" => $this->getParam('stp'),
                    "status" => $this->getParam('statusPedido')
                ),
                "codigo=" . $this->getParam('codProposta')
            );

            $db = new prospectModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_status" => $this->getParam('stp')
                ),
                "codigo=" . $this->getParam('codProspect')
            );

            //** mudar o status para contrato gerado
            $db = new eventosProspectModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => $this->getParam('codUnid'),
                "codigo_usuario" => $this->getParam('codUser'),
                "codigo_prospect" => $this->getParam('codProspect'),
                "codigo_pedido" => $this->getParam('codProposta'),
                "titulo" => "O contrato foi gerado e já pode ser impresso",
                "descricao" => "Será necessário imprimir e enviar o contrato assinado pelo cliente!",
                "codigo_status" => $this->getParam('stp'),
                "data_prevista" => '',
                "tipo_evento" => 1,
                "status" => 1
            ));
        }
        //* --> CHAMAR O METODO QUE GER O CONTRATO <-- *//
        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'GEROU DOCUMENTO', $acao = 'GEROU O CONTRATO PARA O PEDIDO CÓDIGO: ' . $this->getParam('codProposta'));
    }

    private function imprimirContrato($pedido)
    {
        $proposta = new propostaModel();
        $listaProposta = $proposta->consultaPropostaImprimirContrato(null, null, null, null, 'pedido.codigo = ' . $pedido, null, null, null);

        //consulta cidade da revenda
        $cidade = new cidadeModel();
        $cidadeRevenda = $cidade->consultaCidadeUf(null, null, null, null, 'cidade.codigo =' . $listaProposta[0]['codCidadeUnidade'], null, null, null);

        //consulta o modelo do contrato no banco
        $db = new modeloDocumentoModel();
        $documento = $db->consultaModeloDocumento(null, null, null, null, 'nome = "contrato"', null, 'codigo DESC', 1);

        foreach ($documento as $modeloAnexo)
        {
            $ConteudoHtml = base64_decode($modeloAnexo['html']);
            preg_match("@<head>(.*?)</head>@si", $ConteudoHtml, $matches);
            $documentoHeadHtml .= $matches[1];

            preg_match('/<body[^>]*>(.*?)<\/body>/is', $ConteudoHtml, $matches);
            $documentoBodyHtml .= $matches[1];
        }
        //consulta a capa do contrato
        $capaDocumento = $db->consultaModeloDocumento(null, null, null, null, 'nome = "capaContrato"', null, 'codigo DESC', 1);

        foreach ($capaDocumento as $capaModeloAnexo)
        {
            $capaConteudoHtml = base64_decode($capaModeloAnexo['html']);
            preg_match("@<head>(.*?)</head>@si", $capaConteudoHtml, $matches);
            $capaHeadHtml .= $matches[1];

            preg_match('/<body[^>]*>(.*?)<\/body>/is', $capaConteudoHtml, $matches);
            $capaBodyHtml .= $matches[1];
        }

        $bucket = model::configuracao()['bucketAction'];

        $htmlFinal = '</html>
      <head>' . $documentoHeadHtml . '
      <style>
        a:link{text-decoration:none;}
      </style>
      </head>
      <body>' . $capaBodyHtml . '
       <page backtop="22mm" backbottom="25mm" backright="15mm" backleft="15mm" style="width:180mm; text-decoration:none; font-size:4mm; text-decoration:none;">
       <page_header>
          <img style="margin-left:15mm; margin-right:15mm; width:180mm;" src="' . $this->protocolo() . $bucket['cabecalhoDocumentos'] . "." . $bucket['urlPublica'] . "/" . $bucket['pastaCabecalhoDocumentos'] . '/topoRen.jpg">
          </page_header>

          <page_footer>
          <div style="margin-left:15mm; margin-right:5mm; margin-bottom:10mm; width:180mm;"><small style="font-size:9.5pt; color:#999;">CONTRATO DE CESSÃO DE LICENÇA DE USO DE SOFTWARE</small> <span style="margin-left:90mm;">[[page_cu]]</span></div>
          </page_footer>
        ' . $documentoBodyHtml . '
        </page>
      </body></html>';

        $dia = date('d');
        $mes = $this->converteData->Mes(date('m'));
        $ano = date('Y');
        $anoVencimento = date('Y') + 1;
        $dataAtual = $dia . ' de ' . $mes . ', ' . $ano;

        $variaveisDocumento = array(
            'RdataAtualR' => $dataAtual,
            'RrazaoClienteR' => strtoupper($listaProposta[0]['nome_cliente_razao']),
            'RcnpjClienteR' => $listaProposta[0]['cnpjCpfCliente'],
            'RieClienteR' => $listaProposta[0]['ieCliente'],
            'RruaClienteR' => $listaProposta[0]['enderecoCliente'],
            'RnumeroRuaClienteR' => $listaProposta[0]['numeroCliente'] . ', ' . $listaProposta[0]['bairroCliente'],
            'RcidadeClienteR' => $listaProposta[0]['nomeCidade'],
            'RufClienteR' => $listaProposta[0]['uf'],

            'RnomeResponsavelClienteR' => $listaProposta[0]['nomeResponsavelEmpresa'],
            'RrgClienteR' => $listaProposta[0]['rgResponsavelEmpresa'],
            'RcpfClienteR' => $listaProposta[0]['cpfResponsavelEmpresa'],

            //informações da capa
            'RnomeClienteR' => $listaProposta[0]['nomeCliente'],
            'RnumeroPedidoR' => $this->converteData->formataNumeroPedido($listaProposta[0]['codPedido'], 5),
            'RdataContratoR' => date('d/m/Y'),
            'RvencimentoContratoR' => date('d/m/') . $anoVencimento,

            'RcidadeRevendaR' => $cidadeRevenda[0]['nome'],
            'RufRevendaR' => $cidadeRevenda[0]['sigla'],
            //formatacao
            'RquebraPaginaR' => '<page pageset="old"></page>', //tag para forçar a quabra de pagina
            'line-height:normal' => '',
            'line-height:' => '',
            '<style>' => '',
            '</style>' => ''

            //'font-size:11.0pt;'   => 'font-size:9.0pt;',
            //'height=2'            => 'height=1',
            //'font-size:10.0pt'    => 'font-size:8.8pt',
            //'<body lang=PT-BR link=blue vlink=purple>' => '<body lang=PT-BR link=blue vlink=purple style="width:120mm;">'
        );

        $proposta = str_replace(array_keys($variaveisDocumento), array_values($variaveisDocumento), $htmlFinal);

        $nomeCliente = str_replace(' ', '_', $listaProposta[0]['nomeCliente']);

        $nomeArquivo = 'Contrato_' . $listaProposta[0]['codigo'] . date('mdyi') . '.pdf';
        $pastaTemp = 'uploads/propostaTemp/';

        //Aqui, realiza a impressão do documento para PDF
        $exporta = new exportaDadosHelper();
        $exporta->paraPDF($proposta, $pastaTemp . $nomeArquivo, 'P', 'A4', 'pt', true, 'utf-8', array(0, 0, 0, 0), 'times', 'F');
        //$exporta = new geraPdfHelper();
        //$exporta->getConteudo($proposta, $nomeArquivo);

        $documentoGerado = new documentoGeradoModel();
        $documentoGerado->insert(null, array("tipoDocumento" => 1, "codigoPedido" => $pedido, "dataGeracao" => $this->DataHora(), "anexo" => $nomeArquivo));

        $bucket = model::configuracao();

        require(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');
        $aws = new apiAws();
        $aws->upload($pastaTemp . $nomeArquivo, $nomeArquivo, $bucket['bucketAction']['anexoPedido'], 'privado');
        //apaga o arquivo temporario
        unlink($pastaTemp . $nomeArquivo);

        $url = $aws->pegaLink($nomeArquivo, model::configuracao()['bucketAction']['anexoPedido']);
        echo json_encode(array("urlDoc" => $url));
        //header("Location:".$url);
    }

    public function contratoAssinado()
    {
        $uploadAnexo = new uploadAnexosModel();
        $listaUploadAnexo = $uploadAnexo->consultaUploadAnexos(null, null, null, null, 'uploadAnexos.codigo_pedido =' . $this->getParam('codPedido') . ' and uploadAnexos.tipoDocumento = 1', ' and uploadAnexos.status != 0', null, null);

        if (count($listaUploadAnexo[0]['arquivo']) > 0)
        {
            require(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');

            $aws = new apiAws();
            $aws->download($listaUploadAnexo[0]['arquivo'], model::configuracao()['bucketAction']['anexoPedido'], 10);
        }
        else
        {
            header("Location: /eventosProspect/index/" . date('Y') . "/21/cod/" . $this->getParam('cod') . "/status/" . $this->getParam('status') . "/ac/2/msg/O contrato assinado ainda não foi anexado ao pedido!/status/0");
        }
    }

    public function imprimirPedido()
    {
        $proposta = new propostaModel();
        $listaProposta = $proposta->consultaPropostaImprimir(null, null, null, null, 'pedido.codigo = ' . $this->getParam('pedido') . ' and itensPedido.status !=2', null, null, null);

        $responsavel = new responsavelProspectModel();
        $listaResponsavel = $responsavel->consultaResponsavelProspectPedido(null, null, null, null, 'prospect.codigo =' . $this->getParam('cod'), null, null, null);

        $verifica = $proposta->consultaPedido(null, ["COUNT(codigo) AS totalDePedidos" => ""], null, null, 'pedido.codigo_prospect =' . $listaProposta[0]['codigoProspect'], null, null, null);

        if (!is_null($listaProposta[0]['codigo_entidade_indicador']) && $verifica[0]['totalDePedidos'] < 2)
        {
            $parceiro = new parceiroModel();
            $dadosParceiro = $parceiro->consultaParceiro(null, null, null, null, 'parceiro.codigo = ' . $listaProposta[0]['codigo_entidade_indicador'], null, null, null);
            //se o prospect tiver sido originado por meio de uma indicação será mostrado esta tabela com os dados do parceiro que indicou
            $tabelaParceiro = '<p><h2>Parceiro que realizou a indicação</h2></p>
                       <div>
                          <table class="tabela">
                            <tbody> 
                            <tr>
                              <td><div style="padding-left:3mm; background-color:#E6E6E6; width:87mm;" class="celulas">Parceiro: <b> RnomeParceiroR
                      </b></div></td>
                              <td><div style="padding-left:3mm; background-color:#E6E6E6; width:82.5mm;" class="celulas">Cnpj/cpf: <b>RcnpjParceiroR</b></div></td>
                            </tr>
                           </tbody>
                        </table>
                      </div>';
        }
        else
        {
            $tabelaParceiro = '';
        }

        //consulta o modelo da proposta no banco
        $db = new modeloDocumentoModel();
        $documento = $db->consultaModeloDocumento(null, null, null, null, 'nome = "pedido"', null, 'codigo DESC', 1);
        $documentoHeadHtml = "";
        $documentoBodyHtml = "";

        foreach ($documento as $modeloAnexo)
        {
            $ConteudoHtml = base64_decode($modeloAnexo['html']);
            preg_match("@<head>(.*?)</head>@si", $ConteudoHtml, $matches);
            $documentoHeadHtml .= $matches[1];

            preg_match('/<body[^>]*>(.*?)<\/body>/is', $ConteudoHtml, $matches);
            $documentoBodyHtml .= $matches[1];
        }

        //consulta a capa da proposta
        $capaDocumento = $db->consultaModeloDocumento(null, null, null, null, 'nome = "capaPedido"', null, 'codigo DESC', 1);
        $capaHeadHtml = "";
        $capaBodyHtml = "";



        foreach ($capaDocumento as $capaModeloAnexo)
        {
            $capaConteudoHtml = base64_decode($capaModeloAnexo['html']);
            preg_match("@<head>(.*?)</head>@si", $capaConteudoHtml, $matches);
            $capaHeadHtml .= $matches[1];

            preg_match('/<body[^>]*>(.*?)<\/body>/is', $capaConteudoHtml, $matches);
            $capaBodyHtml .= $matches[1];

            // var_dump($capaModeloAnexo);
            // exit;
        }

        //consulta o modelo da tabela de itens do pedido
        $modeloTabelaProdutosPedido = $db->consultaModeloDocumento(null, null, null, null, 'nome = "tabelaItensPedido"', null, 'codigo DESC', 1);
        $tabelaHeadHtml = "";
        $tabelaBodyHtml = "";

        foreach ($modeloTabelaProdutosPedido as $tabelaProdutosPedido)
        {
            $tabelaConteudoHtml = base64_decode($tabelaProdutosPedido['html']);
            preg_match("@<head>(.*?)</head>@si", $tabelaConteudoHtml, $matches);
            $tabelaHeadHtml .= $matches[1];

            preg_match('/<body[^>]*>(.*?)<\/body>/is', $tabelaConteudoHtml, $matches);
            $tabelaBodyHtml .= $matches[1];
        }

        $bucket = model::configuracao()['bucketAction'];
        $itensTabela = "";

        //lista com os itens da proposta
        foreach ($listaProposta as $itemProposta)
        {
            $totalAd[] = $itemProposta['valorAdesao'];
            $totalMen[] = $itemProposta['valorMensalidade'] * $itemProposta['qtdLicenca'];
            $totalGeral[] = $itemProposta['totalAdesao'] + $itemProposta['totalMensalidade'];
            $urlImagemIconePedido = $this->protocolo() . $bucket['bucketIcone'] . "." . $bucket['urlPublica'] . "/" . $bucket['pastaIcone'];

            if ($this->testaUrl($urlImagemIconePedido . "/" . $itemProposta['imagemAplicativo']) == true)
            {
                $icone = '<img src="' . $urlImagemIconePedido . "/" . $itemProposta['imagemAplicativo'] . '" style="width:100px; height:100px; float:left;">';
                
            }
            else
            {
                $icone = '<img src="' . $urlImagemIconePedido . '/padrao.jpg" style="width:34mm; height:34mm; float:left;">';

               
            }

            //a variavel $itensTabela recebe uma tabela para cada item do pedido. Nesta mesma função é feito um replace para subtituir as variaveis da tabela pelo conteudo do pedido que vem do banco.
            $item = array(
                'RnomeAplicativoR' => $itemProposta['nomeAplicativo'],
                'RimagemAplicativoR' => $icone,
                'RdescricaoAplicativoR' => $itemProposta['observacaoAplicativo'],
                'RqtdLicencaAplicativoR' => $itemProposta['qtdLicenca'],
                'RtotalAdesaoAplicativoR' => number_format($itemProposta['valorAdesao'], 2, ',', '.'),
                'RmensalidadeAplicativoR' => number_format($itemProposta['valorMensalidade'], 2, ',', '.'),
                'RtotalMensalidadeAplicativoR' => number_format($itemProposta['valorMensalidade'] * $itemProposta['qtdLicenca'], 2, ',', '.')
            ); //lista de variaveis que serao subtituidas dentro do html

            $itensTabela .= str_replace(array_keys($item), array_values($item), $tabelaBodyHtml); //a variavel $itensTabela recebe todos os itens do pedido
        }

        $htmlFinal = '
            </html>
                <head><meta HTTP-EQUIV=""Content-Type"" CONTENT=""text/html; charset=utf-8"" />' . $documentoHeadHtml . '</head>
                <body>' . $capaBodyHtml . '
                    <page backtop="22mm" backbottom="25mm" backleft="15mm" backright="15mm" style="font-size:4mm;">
                    <page_header>
                        <img style="margin-left:10mm; margin-right:10mm; width:190mm;" src="' . $this->protocolo() . $bucket['cabecalhoDocumentos'] . "." . $bucket['urlPublica'] . "/" . $bucket['pastaCabecalhoDocumentos'] . '/topoRen.jpg">
                    </page_header>

                    <page_footer>
                        <div style="margin-left:10mm; margin-right:10mm; width:190mm;"><img style="width:185mm;" src="' . $this->protocolo() . $bucket['cabecalhoDocumentos'] . "." . $bucket['urlPublica'] . "/" . $bucket['pastaCabecalhoDocumentos'] . '/rodapeRen.jpg"> <div style="padding-top:8mm;">[[page_cu]]</div></div>
                    </page_footer>
                    ' . $documentoBodyHtml . '
                    </page>
                </body>
            </html>
        ';

        $dia = date('d');
        $mes = $this->converteData->mes(date('m'));
        $ano = date('Y');
        $dataAtual = $dia . ' de ' . $mes . ', ' . $ano;

        //consulta o parcelamento do pedido
        $parcelas = new planoPagamentoPersonalizadoModel();
        $itensParcelas = $parcelas->consultaplanoPagamentoPersonalizado(null, null, null, null, 'planoPagamentoPersonalizado.codigo_pedido = ' . $this->getParam('pedido') . ' and planoPagamentoPersonalizado.status = 1', null, null, null);
        $itParcelas = "";
        //$itensParcelas = $parcelas->consultaplanoPagamentoPersonalizado( null, null, null, null, 'codigo_pedido ='.$this->getParam('pedido')., null, null, null );
        //public $arroz;
        foreach ($itensParcelas as $prestacao)
        {
            //esta variavel recebe as parcelas
            $parcelas = '
                <tr style="height:15.287mm;">
                    <td style="border-bottom:solid 0.4mm #e9e9e9;"><div style="width:28.124mm; text-align:center; padding-top:3mm; padding-bottom:3mm;" class="linhas-parcelas-texto"><b>' . $prestacao['numero_parcela'] . '</b></div></td>
                    <td style="border-bottom:solid 0.4mm #e9e9e9;"><div style="width:49.124mm; padding-top:3mm; padding-bottom:3mm;" class="linhas-parcelas-texto">R$ <b>' . number_format($prestacao['valor'], 2, ',', '.') . '</b></div></td>
                    <td style="border-bottom:solid 0.4mm #e9e9e9;"><div style="width:49.124mm; padding-top:3mm; padding-bottom:3mm;" class="linhas-parcelas-texto"><b>' . $prestacao['descricaoFormaPagamento'] . '</b></div></td>
                    <td style="border-bottom:solid 0.4mm #e9e9e9;"><div style="text-align:center; padding-top:3mm; padding-bottom:3mm;" class="linhas-parcelas-texto"><b>' . $this->converteData->ConvDate($prestacao['data_vencimento']) . '</b></div></td>
                </tr>
            ';

            $itParcelas = $itParcelas . $parcelas;
        }

        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
        {
            $valorFaturadoRevenda = '
                <tr>
                    <td colspan="2">
                    <div style="padding-left:3mm; background-color:#E6E6E6;" class="celulas">Valor a ser faturado para revenda:
                    <b> R$ ' . number_format($listaProposta[0]['valor_faturado_revenda'], 2, ',', '.') . '
                    </b></div></td>
                </tr>
            ';
        }
        else
        {
            $valorFaturadoRevenda = '';
        }

        $variaveisDocumento = array(
            //dados do pedido
            'RnomeRevendaR' => $listaProposta[0]['nomeUnidade'],
            'RtipoPedidoR' => $listaProposta[0]['nomeTipoPedido'],
            'RnumeroPedidoR' => $listaProposta[0]['codigo'],
            'RadesaoPedidoR' => number_format(array_sum($totalAd), 2, ',', '.'),
            'RmensalidadePedidoR' => number_format(array_sum($totalMen), 2, ',', '.'),
            'RtotalPedidoR' => number_format(array_sum($totalAd), 2, ',', '.'),
            'RformaPagamentoPedidoR' => $listaProposta[0]['planoPagamento'],
            'RparcelasR' => $itParcelas,
            'RprimeiraMensalidadeR' => $this->converteData->ConvDate($listaProposta[0]['data_primeira_mensalidade']),
            //dados da empresa do cliente
            'RrazaoClienteR' => $listaProposta[0]['nome_cliente_razao'],
            'RfantasiaClienteR' => $listaProposta[0]['nome_cliente'],
            'RcnpjClienteR' => $listaProposta[0]['cnpjCpfCliente'],
            'RieClienteR' => $listaProposta[0]['ieCliente'],
            'RimulClienteR' => $listaProposta[0]['imCliente'],
            'RenderecoClienteR' => $listaProposta[0]['enderecoCliente'],
            'RnumClienteR' => $listaProposta[0]['numeroCliente'],
            'RiruralClienteR' => $listaProposta[0]['irCliente'],
            'RbairroClienteR' => $listaProposta[0]['bairroCliente'],
            'RcepClienteR' => $listaProposta[0]['cepCliente'],
            'RufClienteR' => $listaProposta[0]['uf'],
            'RcidadeClienteR' => $listaProposta[0]['nomeCidade'],
            'RfoneClienteR' => $listaProposta[0]['foneCliente'],
            'RfaxClienteR' => $listaProposta[0]['faxCliente'],
            'RemailClienteR' => $listaProposta[0]['emailCliente'],
            'RsiteClienteR' => $listaProposta[0]['siteCliente'],
            'RconcorrenteClienteR' => $listaProposta[0]['concorrente'],
            'RatividadeClienteR' => $listaProposta[0]['ramoAtividade'],
            'RcontabilidadeClienteR' => $listaProposta[0]['nomeContabilidade'],
            //dados do responsável pela empresa do cliente
            'RnomeRespClienteR' => $listaProposta[0]['nomeResponsavelEmpresa'],
            'RrgRespClienteR' => $listaProposta[0]['rgResponsavelEmpresa'],
            'RexpedidorRgRespClienteR' => $listaProposta[0]['oeResponsavelEmpresa'],
            'RcpfRespClienteR' => $listaProposta[0]['cpfResponsavelEmpresa'],
            'RendRespClienteR' => $listaProposta[0]['enderecoResponsavelEmpresa'],
            'RnumeroRespClienteR' => $listaProposta[0]['numeroResponsavelEmpresa'],
            'RcepRespClienteR' => $listaProposta[0]['cepResponsavelEmpresa'],
            'RbairroRespClienteR' => $listaProposta[0]['bairroResponsavelEmpresa'],
            'RufRespClienteR' => $listaResponsavel[0]['ufResponsavel'],
            'RcidadeRespClienteR' => $listaResponsavel[0]['nomeCidadeResponsavel'],
            'RfoneRespClienteR' => $listaProposta[0]['foneResponsavelEmpresa'],
            'RcelularRespClienteR' => $listaProposta[0]['celularResponsavelEmpresa'],
            'RemailRespClienteR' => $listaProposta[0]['emailResponsavelEmpresa'],
            'Rvalor_faturado_revendaR' => $valorFaturadoRevenda,

            'RlistaDeProdutosR' => $itensTabela, //aqui é incluido a tabela de produtos do pedido
            //itens de formatação
            'RquebraPaginaR' => '<page pageset="old"></page>', //tag para forçar a quabra de pagina
            'line-height:normal' => '',
            'line-height:' => '',
            //dados do parceiro
            'RdadosParceiroR' => $tabelaParceiro,
            'RnomeParceiroR' => $dadosParceiro[0]['nome'],
            'RcnpjParceiroR' => $dadosParceiro[0]['cnpjCpf'],
            //'<style>'              => '',
            //'</style>'              => ''
        );

        $proposta = str_replace(array_keys($variaveisDocumento), array_values($variaveisDocumento), $htmlFinal);

        $nomeArquivo = 'pedidoRensoftware' . $listaProposta[0]['codigo'] . date('i-m-d-y') . '.pdf';
        $caminho = "";
        //se o tipo de geração do pdf for print simplesmente abre o pdf numa nova guia

        $exporta = new exportaDadosHelper();
        $exporta->paraPDF($proposta, $caminho . $nomeArquivo, 'P', 'A4', 'pt', true, 'utf-8', 0, 'arial', "I");
    }

    public function verDocumento()
    {
        $documentoGerado = new documentoGeradoModel();
        $doc = $documentoGerado->read(null, null, null, null, 'tipoDocumento =' . $this->GetParam('tipo') . ' and codigoPedido =' . $this->GetParam('pedido'), null, 'codigo DESC', 1);

        require(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');

        $aws = new apiAws();
        $aws->download($doc[0]['anexo'], model::configuracao()['bucketAction']['anexoPedido'], 10);
    }

    public function faturarPedidoRevenda()
    {
        $dbMeusPedidos = new propostaModel();
        $dbMeusPedidos->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status_faturamento_revenda" => 1
            ),
            "codigo=" . $_POST['filtro']
        );
    }


    private function validaVencimentoPrimeiraMensalidadeEasyren($codigoPedido, $dataPrimeiraMensalidade)
    {
        $dadosPedido = new meusPedidosModel();
        $dados = $dadosPedido->consultaMeusPedidos(null, null, null, null, "codigo = {$codigoPedido}", null, null, null);

        if ($dados[0]['pedidoEasyRen'] == 's')
        {
            $conversao = new conversaoHelper();
            $primeiraMensalidade = $conversao->convDataAmericano($dataPrimeiraMensalidade);
            $vencimentoMaximoDois = date('Y-m-d', strtotime('+3 days'));
            $vencimentoMaximo = date('Y-m-d', strtotime('+2 days'));

            $compara = $this->comparaData($primeiraMensalidade, $vencimentoMaximo);
            return $compara;
        }

        return true;
    }

    public function faturarPedidoEasyRen()
    {
        $urlDefault = $_SERVER['HTTP_REFERER'];
        $gestorsession = new GestorSession();
        $conversao = new conversaoHelper();

        //consulta configuracao gestor
        $configuracao = new configuracaoGestorModel();
        $dadosConfiguracao = $configuracao->getConfiguracaoGestor();

        if (count($dadosConfiguracao) < 1)
        {
            echo $gestorsession->toastErro('', "Dados de configuração não estão configurados corretamente")->redirect($urlDefault)->toastShow();
            exit;
        }

        $dadosConfiguracao = $dadosConfiguracao[0];

        // Ricardo Santos
        // Adicionar a seguinte configuração para setar uma conta bancaria padrão
        $configContaBancaria = new contaBancariaModel();
        $whereConfigConta = "codigo > 0 and tipo_produto_faturamento = 1";
        $resultadoConfig = $configContaBancaria->selecinaContaBancaria(null, null, null, null, $whereConfigConta, null, null, 1);

        if (count($resultadoConfig) < 1)
        {
            echo $gestorsession->toastErro('', "Não existe uma conta bancária configurada corretamente")->redirect($urlDefault)->toastShow();
            exit;
        }

        $listaPedido = new pedidoModel();
        $wherePedido = "codigo = " . $this->GetParam('pedido');
        $dadosListarPedido = $listaPedido->consultaPedidoAll(null, null, null, null, $wherePedido, null, null, null);

        if (count($dadosListarPedido) > 0)
        {
            $dadosListarPedido = $dadosListarPedido[0];
        }
        else
        {
            echo $gestorsession->toastErro('', "Pedido não encontrado")->redirect($urlDefault)->toastShow();
            exit;
        }

        if ($dadosListarPedido['codigo_status'] != 7)
        {
            echo $gestorsession->toastErro('', "Não foi possível faturar o pedido EasyRen")->redirect($urlDefault)->toastShow();
            exit;
        }

        $selectionaDadosProspect = new prospectModel();
        $where = "codigo = " . $this->GetParam('prospect');
        $resultadoSelectionaDadosProspect = $selectionaDadosProspect->consultaProspect(null, null, null, null, $where, null, null, null);

        if (count($resultadoSelectionaDadosProspect) < 1)
        {
            echo $gestorsession->toastErro('', "Não foi possível faturar o pedido EasyRen, prospect não encontrado")->redirect($urlDefault)->toastShow();
            exit;
        }

        /******************************************************************************************************************************/
        $whereVerificaCliente = "codigo_cliente_web = " . $this->GetParam('prospect');
        $verificaCliente = new clienteModel();
        $resultadoCliente = $verificaCliente->consultaCliente(null, null, null, null, $whereVerificaCliente)[0];
        /******************************************************************************************************************************/

        if (count($resultadoCliente) < 1)
        {
            $conversao = new conversaoHelper();
            $cnpjCpf = $conversao->soNumero($resultadoSelectionaDadosProspect[0]['cnpj_cpf']);
            $selectClienteExitente = " (cliente.email = '{$resultadoSelectionaDadosProspect[0]['email']}' OR LIMPA_CPF_CNPJ(cliente.cnpjCpf) = '{$cnpjCpf}') AND cliente.codigo <> 0 ";

            $resultadoSelecionarCliente = $verificaCliente->selecionarClienteInativo($selectClienteExitente);

            if (count($resultadoSelecionarCliente) > 0)
            {
                if ($resultadoSelecionarCliente[0]['ativo'] == true && $resultadoSelecionarCliente[0]['status'] == '1')
                {
                    echo $gestorsession->toastErro('', "Não foi possível faturar o pedido EasyRen, já existe um cliente ativo com esses dados")->redirect($urlDefault)->toastShow();
                    exit;
                }

                $cnpjCpfCliente = $conversao->soNumero($resultadoSelecionarCliente[0]['cnpjCpf']);

                if ($cnpjCpf != $cnpjCpfCliente && $resultadoSelecionarCliente[0]['email'] == $resultadoSelectionaDadosProspect[0]['email'])
                {
                    echo $gestorsession->toastErro('', "Já existe um cliente cadastrado com esse E-mail")->redirect($urlDefault)->toastShow();
                    exit;
                }
                else if ($cnpjCpf == $cnpjCpfCliente)
                {
                    /**
                     * Thiago Barros - 05/01/2020
                     */
                    if ($resultadoSelecionarCliente[0]['email'] != $resultadoSelectionaDadosProspect[0]['email'])
                    {
                        $emailDaProposta = $resultadoSelectionaDadosProspect[0]['email'];
                        $verificaModel = new verificaModel();
                        $emailValido = $verificaModel->ValidaEmail($emailDaProposta);

                        if ($emailValido == false)
                        {
                            echo $gestorsession->toastErro('', "E-mail do prospect é inválido, altere o e-mail no cadastro de prospect e fature o pedido novamente")->redirect($urlDefault)->toastShow();
                            exit;
                        }

                        // $emailCliente = $verificaModel->DadosVerifica('cliente', "email = '{$emailDaProposta}'");
                        $emailUnidadeExiste = $verificaModel->DadosVerifica('unidade', "email = '{$emailDaProposta}'");
                        $emailContabilidadeExiste = $verificaModel->DadosVerifica('contabilidade', "email = '{$emailDaProposta}'");

                        if ($emailUnidadeExiste == true || $emailContabilidadeExiste == true)
                        {
                            echo $gestorsession->toastErro('', "E-mail do prospect já está vinculado a outro registro, por favor altere o e-mail no cadastro de prospect e fature o pedido novamente")->redirect($urlDefault)->toastShow();
                            exit;
                        }

                        $whereValidacaoEmail = "cliente.cnpjCpf != '{$cnpjCpfCliente}' AND (cliente.email = '{$emailDaProposta}' OR funcionario.email = '{$emailDaProposta}' OR usuario.email = '{$emailDaProposta}')";
                        $clienteValidacaoModel = new clientesModel();
                        $resultadoValidacao = $clienteValidacaoModel->ValidaExistenciaEmailTabelasFilhas($whereValidacaoEmail);

                        if ($resultadoValidacao[0]["total"] > 0)
                        {
                            echo $gestorsession->toastErro('', "E-mail do prospect já está vinculado a outro registro, altere o e-mail no cadastro de prospect e fature o pedido novamente")->redirect($urlDefault)->toastShow();
                            exit;
                        }
                    }

                    $resultadoCliente = $resultadoSelecionarCliente[0];
                    $resultadoResponsavelExistente = $this->criarResponsavelParaClienteAntigo($resultadoCliente['codigo'], $resultadoSelectionaDadosProspect[0]['codigo_responsavel'], $this->GetParam('pedido'), $resultadoCliente["clienteEasyRen"]);

                    if ($resultadoResponsavelExistente != true)
                    {
                        if ($this->mostrarErroFluxoClienteInativo != "")
                        {
                            echo $gestorsession->toastErro('', $this->mostrarErroFluxoClienteInativo)->redirect($urlDefault)->toastShow();
                            exit;
                        }
                        else
                        {
                            echo $gestorsession->toastErro('', "Não foi possível prosseguir com este processo")->redirect($urlDefault)->toastShow();
                            exit;
                        }
                    }
                }
            }
            else
            {
                $cliente = new clientesModel();
                $retorno = $cliente->gerarClienteConfirmacaoPedidoModel($this->GetParam('prospect'), $this->GetParam('pedido'), 1);

                if ($retorno['tipo'] == 'erro')
                {
                    echo $gestorsession->toastErro('', $retorno['msg'])->redirect($retorno['voltarPara'])->toastShow();
                    exit;
                }
                else
                {
                    $resultadoCliente = $verificaCliente->consultaCliente(null, null, null, null, $whereVerificaCliente)[0];
                }
            }
            /******************************************************************************************************************************/
        }

        /******************************************************************************************************************************/

        // Ricardo Batista
        // 04/05/2020
        // Esta funcionalidade foi adicionada para realizar a verificação de origem se o cliente veio normal ou de campanha
        // caso ele tenha vindo de campanha, ele será cadastrado somente com o básico para funcionar
        $whereOrigem = "codigo_origem = " . $resultadoSelectionaDadosProspect[0]['origem_indicacao'];
        $verificarOrigem = new Model();
        $resultadoOrigem = $verificarOrigem->read(null, null, 'origemDesvioContrato', null, $whereOrigem);

        $whereCidadeCliente = " cidade.codigo = " . $resultadoCliente['cidade_codigo'];
        $cidadeCliente = new cidadeModel();
        $resultadoCidadeCliente = $cidadeCliente->consultaCidadeUf(null, null, null, null, $whereCidadeCliente, null, null, null)[0];

        $itemPedido = new itensPedidoModel();
        $wherePedido = "codigo_pedido = " . $this->GetParam('pedido');
        $retornoPedido = $itemPedido->consultaItensPedido(null, null, null, null, $wherePedido, null, null, null);

        if (count($resultadoOrigem) > 0 && $resultadoOrigem[0]['gerar_contrato'] != 1)
        {
            ////////////////////////////////////////////////////////////////////////////////////////////
            $conversao = new conversaoHelper();
            $senha = $resultadoCliente['nome'][0] . rand(111111, 999999);
            $dadosApiEasyren = [
                'Nome' => $resultadoCliente['nome'],
                'Razao' => $resultadoCliente['razao'],
                'PFJ' => ($resultadoCliente['pessoaJuridica'] == 'sim') ? 'J' : 'F',
                'CPF' => $conversao->soNumero($resultadoCliente['cnpjCpf']),
                'Telefone' => (!empty($resultadoCliente['fone'])) ? $resultadoCliente['fone'] : '0',
                'Logradouro' => (!empty($resultadoCliente['endereco'])) ? $resultadoCliente['endereco'] : 'desconhecido',
                'Numero' => ($resultadoCliente['numeroEndereco'] != "") ? $resultadoCliente['numeroEndereco'] : '0',
                'IDClienteGestorWeb' => $resultadoCliente['codigo'],
                'CEP' => $resultadoCliente['cep'],
                'Email' => $resultadoCliente['email'],
                'CRT' => '1',
                'LojaMatriz' => 'S',
                'SenhaAcesso' => $senha,
                "DescricaoCidade" => $resultadoCidadeCliente['nome'],
                "SiglaUF" => $resultadoCidadeCliente['sigla'],
                "clienteContador" => 0,
                "ConexaoBanco" => model::configuracao()['configBancosEasyRen']['bancoPadraoEasyRenClienteHibrido'],
            ];

            $contasReceber = new contasReceberGestorModel();
            $retornoCadEasyRen = $contasReceber->cadastrarNovaLojaEasyren($dadosApiEasyren);

            if ($retornoCadEasyRen == false)
            {
                $contasReceber->ApresentaErroApiEasyRen();
                echo $gestorsession->toastErro('', "Não foi possível criar a loja no Easyren")->redirect($urlDefault)->toastShow();
                exit;
            }

            ////////////////////////////////////////////////////////////////////////////////////////////

            ////////////////////////////////////////////////////////////////////////////////////////////
            $arrPedidoValidado = [
                "dataValidacao" => date("Y-m-d H:i:s"),
                "codigoPedido" => $dadosListarPedido['codigo'],
                "tipoValidacao" => 3
            ];
            ////////////////////////////////////////////////////////////////////////////////////////////

            ////////////////////////////////////////////////////////////////////////////////////////////
            $regraDataVencimentoMensalidade = (date('d') == 31) ? 30 : date('d');
            $dadosCliente = [
                "clienteEasyRen" => 1,
                "statusCompraErpWeb" => 2,
                'senhaInicialEasyren' => $senha,
                'dia_vencimento_boleto' => $regraDataVencimentoMensalidade,
                "status" => 1,
                "ativo" => true,
                "codigo_contaBancaria" => $resultadoConfig[0]['codigo'],
                "percentual_comissao_easyren" => 40
            ];
            ////////////////////////////////////////////////////////////////////////////////////////////

            ////////////////////////////////////////////////////////////////////////////////////////////
            $whereItemPedido = "itensPedido.codigo_pedido = " . $this->GetParam('pedido');
            $retornoPedidoApp = $itemPedido->consultaItensPedidoAplicativo($whereItemPedido);
            $dadosAplicativo = [];

            if (count($retornoPedidoApp) > 0)
            {
                $deletarAppCliente = new relClienteAplicativoModel();
                $deletarAppCliente->delete("codigo_cliente = " . $resultadoCliente['codigo']);

                foreach ($retornoPedidoApp as $itemApp)
                {
                    $dadosAplicativo[] = [
                        "codigo_aplicativo" => $itemApp['codigoApp'],
                        "codigo_cliente" => $resultadoCliente['codigo'],
                        "numeroPedido" => $dadosListarPedido['codigo'],
                        "quantidade_maquinas" => 1,
                        "quantidadeLicencaLiberacao" => 1,
                        "valor_adesao" => 0,
                        "valor_mensalidade" => 0,
                        "dia_vencimento" => $regraDataVencimentoMensalidade,
                        "dia_vencimento_boleto" => $regraDataVencimentoMensalidade,
                        "data_cad" => date('Y-m-d H:i:s'),
                        "data_atualizacao" => date('Y-m-d H:i:s'),
                        "data_alt" => date('Y-m-d H:i:s'),
                    ];
                }
            }
            ////////////////////////////////////////////////////////////////////////////////////////////

            ////////////////////////////////////////////////////////////////////////////////////////////
            $dadosPedidos = [
                "codigo_status" => 14,
                'status' => 9
            ];
            ////////////////////////////////////////////////////////////////////////////////////////////

            ////////////////////////////////////////////////////////////////////////////////////////////
            $dadosProspect = [
                "codigo_status" => 14
            ];
            ////////////////////////////////////////////////////////////////////////////////////////////

            ////////////////////////////////////////////////////////////////////////////////////////////
            $dadosAcessoCliente = '<br>Cnpj: ' . $resultadoCliente['cnpjCpf'] . '<br>Email:' . $resultadoCliente['email'] . ' Senha:' . $senha;
            $dadosAtividadePro = [
                "data_cad" => date('Y-m-d H:i:s'),
                "codigo_entidade" => $resultadoCliente['representante_codigo'],
                "codigo_usuario" => 1,
                "codigo_prospect" => $dadosListarPedido['codigo_prospect'],
                "codigo_pedido" => $dadosListarPedido['codigo'],
                "titulo" => "Pedido concluído",
                "descricao" => 'O cliente foi gerado com sucesso no EasyRen. ' . $dadosAcessoCliente . ",<br>Não foi criado contrato digital para este cliente, pois a origem dessa ação é: {$resultadoSelectionaDadosProspect[0]['origem_indicacao']}",
                "codigo_status" => 14,
                "tipo_evento" => 1,
                "status" => 1
            ];
            ////////////////////////////////////////////////////////////////////////////////////////////
            try
            {

                $modelTranzactionOperacao = new Model();
                $modelTranzactionOperacao->Db->beginTransaction();

                $arrPedidoValidadoResult = $modelTranzactionOperacao->insert('pedidoValidado', $arrPedidoValidado);
                $dadosClienteResult = $modelTranzactionOperacao->update('cliente', $dadosCliente, "cliente.codigo = " . $resultadoCliente['codigo']);

                if (count($dadosAplicativo) > 0)
                {
                    foreach ($dadosAplicativo as $app)
                    {
                        $dadosAplicativoResult = $modelTranzactionOperacao->insert('clienteAplicativo', $app);
                    }
                }

                $dadosPedidosResult = $modelTranzactionOperacao->update('pedido', $dadosPedidos, "pedido.codigo = " . $dadosListarPedido['codigo']);
                $dadosProspectResult = $modelTranzactionOperacao->update('prospect', $dadosProspect, "prospect.codigo = " . $dadosListarPedido['codigo_prospect']);
                $dadosAtividadeProResult = $modelTranzactionOperacao->insert('eventoProspect', $dadosAtividadePro);

                if (
                    $arrPedidoValidadoResult == false ||
                    $dadosClienteResult == false ||
                    $dadosAplicativoResult == false ||
                    $dadosPedidosResult == false ||
                    $dadosProspectResult == false ||
                    $dadosAtividadeProResult == false
                )
                {
                    $modelTranzactionOperacao->Db->rollBack();
                    echo $gestorsession->toastErro('', "Não foi possível criar um cliente EasyRen")->redirect($urlDefault)->toastShow();
                    exit;
                }

                $modelTranzactionOperacao->Db->commit();

                $this->enviarNotificacaoBoasVindas($resultadoCliente['codigo']);

                echo $gestorsession->toastSucesso('', "Cliente EasyRen criado com sucesso")->redirect($urlDefault)->toastShow();
                exit;
            }
            catch (Exception $e)
            {
                echo $gestorsession->toastErro('', "Erro, Não foi possível criar um cliente EasyRen")->redirect($urlDefault)->toastShow();
                exit;
            }
        }
        else
        {
            // Este consulta está verificando se a revenda é matriz ou se ele é uma revenda vinculada a matriz
            $unidadeVinculadaMatriz = new unidadeModel();
            $whereVinculoMatriz = "codigo = " . $resultadoCliente['representante_codigo'];
            $resultadoVinculo = $unidadeVinculadaMatriz->consultaRevendaVinculadaMatriz($whereVinculoMatriz);
            // FIM - Este consulta está verificando se a revenda é matriz ou se ele é uma revenda vinculada a matriz

            /******************************************************************************************************************************/
            //entra nesta condição se o produto "Importador easyren" existir no pedido. Neste caso gera um débito para o representante
            $dadosArrayDebitoRepresentante = [];

            if (in_array('b5eoCWEA4Zr9ZFHOHQDF4', array_column($retornoPedido, 'codigo_produto')) && ($resultadoVinculo['revendaVinculadaMatriz'] == 'n' && $resultadoVinculo['codigo'] != 1))
            {
                $referenciaRepresentante = new refRepresentantesModel();
                $retornoReferencia = $referenciaRepresentante->getCodigoReferencia(date('Y-m-d'));

                foreach ($retornoPedido as $pedido)
                {
                    // se este pedido conter o Importador Easyren, gera um débito para um representate
                    if ($pedido['codigo_produto'] == 'b5eoCWEA4Zr9ZFHOHQDF4')
                    {
                        $whereAplicativo = "aplicativo.token = '" . $pedido['codigo_produto'] . "'";

                        $verificaPreco = new aplicativoModel();
                        $resultadoVerificaPrecoAplicativo = $verificaPreco->VerificaExitenciatabelaDePreco(null, null, null, null, $whereAplicativo, null, null, null)[0];

                        if (count($resultadoVerificaPrecoAplicativo) > 0)
                        {
                            $dadosArrayDebitoRepresentante = [
                                "CODI_REFERENCIA" => $retornoReferencia['CODI'],
                                "CODI_REPRESENTANTE" => $resultadoCliente['representante_codigo'],
                                "NOMECLIENTE" => $resultadoCliente['nome'],
                                "CNPJ" => $resultadoCliente['cnpjCpf'],
                                "TIPOPESSOA" => ($resultadoCliente['pessoaJuridica'] == 'sim' ? 'J' : 'F'),
                                "CIDADE" => $resultadoCidadeCliente['nome'],
                                "UF" => $resultadoCidadeCliente['sigla'],
                                "INFORMACOES" => $resultadoCliente['observacao'],
                                "DATAEMISSAO" => date('Y-m-d'),
                                "DATAVENCIMENTO" => date('Y-m-d'),
                                "TIPOLICENCA" => "NEGOCIADO",
                                "TIPODEBITO" => "LICENCA",
                                "USUARIO" => $_SESSION['dataEntidade'][0]['nome'],
                                "QUANTIDADELICENCAS" => 1,
                                "VALORUNITARIO" => $resultadoVerificaPrecoAplicativo['adesao'],
                                "VALORTOTAL" => $resultadoVerificaPrecoAplicativo['adesao'],
                                "ORIGEMLANCAMENTO" => 1,
                            ];
                        }
                        else
                        {
                            echo $gestorsession->toastErro('', "Não existe preço configurado para este produto.")->redirect($urlDefault)->toastShow();
                            exit;
                        }
                    }
                }
            }

            $arrayDadosControleFinanceiroMatrizRevendaVinculada = [];

            if ($resultadoVinculo['revendaVinculadaMatriz'] == 's' || $resultadoVinculo['codigo'] == 1)
            {
                $wherePlanoPagamento = "planoPagamentoPersonalizado.codigo_pedido = " . $this->GetParam('pedido');
                $planoPagamento = new planoPagamentoPersonalizadoModel();
                $resultadoPlanoPagamento = $planoPagamento->getPlanoPagamentoPersonalizado(null, null, null, null, $wherePlanoPagamento, null, null, null);

                if (count($resultadoPlanoPagamento) > 0)
                {
                    foreach ($resultadoPlanoPagamento as $key => $value)
                    {
                        if ($value['valor'] > 0)
                        {
                            $arrayDadosControleFinanceiroMatrizRevendaVinculada[] = [
                                "tipo" => 1,
                                "origem" => 4,
                                "codigo_funcionario_logado" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
                                "codigo_cliente" => $resultadoCliente['codigo'],
                                "tipoPessoa" => 1, // Nesse caso o tipo de pessoa será 1, pois está se tratando de cliente
                                "CodigoPessoa" => $resultadoCliente['codigo'],
                                "url_boleto" => "",
                                "nossoNumero" => "",
                                "codigo_despesaReceita" => $dadosConfiguracao['codigo_despesaReceitaFaturamentoEasyren'],
                                // "codigo_contaBancaria"      => $dadosConfiguracao['codigo_contaBancariaFaturamentoEasyren'],
                                "codigo_contaBancaria" => $resultadoConfig[0]['codigo'],
                                'codigo_formaPagamento' => $value['codigo_forma_pagamento'],
                                "numeroDocumento" => "",
                                "historico" => "Treinamento faturamento pedido Easyren",
                                'valorRestante' => $value['valor'],
                                "valorPago" => 0,
                                'valor' => $value['valor'],
                                'emissao' => date('Y-m-d'),
                                'vencimento' => $value['data_vencimento'],
                            ];
                        }
                    }
                }
            }

            $clienteD4signContrato = new clientesModel();
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            try
            {
                // ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
                // //Aqui ele cadastra a assinatura do cliente no d4sign

                $resultadoAssinturaContratoDigital = $clienteD4signContrato->gerarContratoDigital($resultadoCliente['codigo'], $this->GetParam('pedido'), $modelTranzactionOperacao, true);
                $link = $clienteD4signContrato->buscarLinkDocumentoD4sing($resultadoAssinturaContratoDigital['chave_contrato_documento']);

                if ($resultadoAssinturaContratoDigital == false)
                {
                    $modelTranzactionOperacao->Db->rollBack();
                    $respostaD4SignCodigoErro = $clienteD4signContrato->erroResponseCodeD4sign;
                    echo $gestorsession->toastErro('', "Não foi possível criar um contrato digital D4Sing para o cliente. {$respostaD4SignCodigoErro}")->redirect($urlDefault)->toastShow();
                    exit;
                }

                if (count($dadosArrayDebitoRepresentante) > 0)
                {
                    $modelTranzactionOperacao->insert("debitoRepresentante", $dadosArrayDebitoRepresentante);
                }

                if (count($arrayDadosControleFinanceiroMatrizRevendaVinculada) > 0)
                {
                    foreach ($arrayDadosControleFinanceiroMatrizRevendaVinculada as $valueContaMatriz)
                    {
                        $modelTranzactionOperacao->insert("controleFinanceiro", $valueContaMatriz);
                    }
                }

                $dadosClienteUpdate = [
                    "clienteEasyRen" => 1,
                    "statusCompraErpWeb" => 1,
                    "dia_vencimento_boleto" => $dadosListarPedido['diaVencimentoMensalidade'],
                    "ativo" => false,
                    "status" => 0,
                    "codigo_contaBancaria" => $resultadoConfig[0]['codigo'],
                    // "codigo_contaBancaria"  => $dadosConfiguracao['codigo_contaBancariaFaturamentoEasyren'],
                ];

                $modelTranzactionOperacao->update("cliente", $dadosClienteUpdate, "codigo = " . $resultadoCliente['codigo']);
                $modelTranzactionOperacao->update("prospect", ["codigo_status" => 10,], "codigo = " . $this->GetParam('prospect'));
                $modelTranzactionOperacao->update("pedido", ["codigo_status" => 10, 'status' => 9], "codigo = " . $this->GetParam('pedido'));
                $modelTranzactionOperacao->Db->commit();

                //** mudar o status para pedido gerado
                $db = new eventosProspectModel();

                // Ricardo Santos - 04/02/2021
                // caso o status seja igual a 200 ele retorna o link de assinatura do D4sig do cliente, caso contrário, ele não retorna;
                $linkStatus = '';

                if ($link['status'] == 200)
                {
                    $linkStatus = "<a href='{$link[link]}' target='_blank'>Link do Contrato Digital</a>";
                }

                $db->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "codigo_entidade" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                    "codigo_usuario" => $_SESSION['userData']['codigo'],
                    "codigo_prospect" => $this->getParam('prospect'),
                    "codigo_pedido" => $this->getParam('pedido'),
                    "titulo" => "Contrato gerado",
                    "descricao" => "O cliente deverá receber em instantes um email solicitando assinatura do contrato digital, o pedido será concluído assim que recebermos a confirmação da assinatura. {$linkStatus}",
                    "codigo_status" => 10,
                    "data_prevista" => '',
                    "tipo_evento" => 1,
                    "status" => 1
                ));

                /**
                 * Thiago Barros (27/02/2020)
                 * Enviar e-mail de notificação para colaboradores do pedidos easyren sendo faturado.
                 */
                $fModel = new funcionarioGestorModel();
                $listaEmails = $fModel->read(null, ['email' => '',], 'funcionario', null, " status = 1 AND notifica_faturar_easyren = 1 ", null, " codigo ", null);

                if (!is_null($listaEmails) && !empty($listaEmails))
                {
                    $lEmails = [];
                    foreach ($listaEmails as $e)
                    {
                        $lEmails[] = $e['email'];
                    }

                    $resultadoCliente['codigo_pedido'] = $this->GetParam("pedido");

                    $assuntoEmailFuncionarios = "Novo pedido EasyRen sendo faturado";
                    $mensagemEmailFuncionarios = $this->mensagemConteudoNotificacaoFuncionario($resultadoCliente);
                    $this->notificaFuncionarios($lEmails, $assuntoEmailFuncionarios, $mensagemEmailFuncionarios);
                }

                echo $gestorsession->toastSucesso('', "Contrato gerado com sucesso")->redirect($urlDefault)->toastShow();
            }
            catch (PDOException $e)
            {
                $modelTranzactionOperacao->Db->rollBack();
                $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
                echo $gestorsession->toastErro('', "Erro ao faturar o pedido")->redirect($urlDefault)->toastShow();
            }
        }
    }

    // Ricardo Santos
    // 13/11/2020
    // Este método serve para envio de contrado manual para o D4sign
    public function enviarAssinanteNoD4SignManual()
    {
        exit('O processo será iniciado agora...');
        $contratoDigital = new contratoDigitalHelper();

        // $model = new Model();

        // $configuracaoPadrao = [
        //     "contratoDigital" => [

        //         "cofrePadrao"     => Model::configuracao()["d4sign"]['contratoDigital']['cofrePadrao'],
        //         "nomeDocumento"   => Model::configuracao()["d4sign"]['contratoDigital']['nomeDocumento'],
        //         "codigoTemplate"  => Model::configuracao()["d4sign"]['contratoDigital']['codigoTemplate'],
        //         "msgDeAssinatura" => "1001 UTILIDADES E PAPELARIA, temos um documento para você assinar"
        //     ],

        //     "outro" => [],
        // ];

        // $conversao = new conversaoHelper();
        // $cpf_cnpj  = $conversao->soNumero('02.177.310/0001-01');

        // $url   = "documents/{$configuracaoPadrao['contratoDigital']['cofrePadrao']}/makedocumentbytemplate";
        // $dados = [
        //     "name_document" => "{$configuracaoPadrao['contratoDigital']['nomeDocumento']}",
        //     "templates" => [

        //         "{$configuracaoPadrao['contratoDigital']['codigoTemplate']}" => [

        //             "razaoSocialCliente"             => 'ORLANDO ROCHA DE MORAES 43923020163',
        //             "numeroCnpjCpfCliente"           => '02.177.310/0001-01',
        //             "numeroInscricaoEstadualCliente" => '',
        //             "enderecoCliente"                => 'AVENIDA LONGUINHO VIEIRA JUNIOR',
        //             "numeroEnderecoCliente"          => '2291',
        //             "cidadeCliente"                  => 'Colmeia',
        //             "estadoCliente"                  => 'Tocantins',
        //             "estadoSiglaCliente"             => 'TO',
        //             "nomeCliente"                    => '1001 UTILIDADES E PAPELARIA',
        //             "numeroRgCliente"                => '',
        //             "numeroCpfCliente"               => '',
        //             "dataAtual"                      => date("d/m/Y"),
        //             "diaAssinatura"                  => date('d'),
        //             "mesAssinaturaExtenso"           => $conversao->retornarMesExtenso(date('m')),
        //             "anoAssinaturaCliente"           => date('Y'),
        //             "cpf_cnpj"                       => (strlen($cpf_cnpj) == 11) ? "CPF" : "CNPJ"
        //         ]
        //     ]
        // ];

        // $retornoDocumento = $contratoDigital->cadastrarDocApartirDeUmTemplateExistente(
        //     $url,
        //     $dados
        // );

        // $dadosSignatario = [
        //     "email"                 => 'hortenciorocha@gmail.com',
        //     "act"                   => "1", // Tipo de assintura, nesse caso 1 = assinar, 2 = Aprovar, 3 = Reconhecer, 4 = Assinar como parte, 5 = Assinar como testemunha...
        //     "foreign"               => "0", // Estrangeiro ou brasileiro: 0 = Possui CPF (Brasileiro), 1 = Não possui CPF (Estrangeiro)
        //     "certificadoicpbr"      => "0", // 0 = assinatira padrão, 1 = assinatura com um certificado digital
        //     "assinatura_presencial" => "0", // assinatura presencial ao não. casso não, informar uma senha enviada para assinar via email
        //     "docauth"               => "0",
        //     "docauthandselfie"      => "0",
        //     "embed_methodauth"      => "email",
        //     "upload_allow"          => "0",
        // ];

        // $resultadoCadastro = $contratoDigital->cadastrarSignatario(
        //     "documents/8b611383-6246-4918-8adc-e74e0f5bc0e4/createlist",
        //     [
        //         "signers" => [
        //             $dadosSignatario
        //         ],
        //     ]
        // );
        // $resultadoCadastro = json_decode($resultadoCadastro, true);

        // $resultadoAssinatura = $contratoDigital->signatarioAssinarDoc(
        //     "documents/8b611383-6246-4918-8adc-e74e0f5bc0e4/sendtosigner",
        //     [
        //         "message"    => "Olá R P C CRUZ COMERCIO, temos um documento para você assinar",
        //         "skip_email" => "0",
        //         "workflow"   => "0",
        //     ]
        // );
        // $resultadoAssinatura = json_decode($resultadoAssinatura, true);

        //     $dadosCadastrarDocumetoD4sign = [
        //         "codigo_pedigo"               =>"15183",
        //         "codigo_cliente"              =>"73550139",
        //         "chave_contrato_documento"    =>"",
        //         "data_geracao"                =>date('Y-m-d H:i:s'),
        //         "data_assinatura"             =>date('Y-m-d H:i:s'),
        //         "key_signer_d4sign_cliente"   =>"",
        //         "email_signer_d4sign_cliente" =>"hortenciorocha@gmail.com",
        //         "status"                      =>"3",
        //         "url_documento"               =>"",
        //         "migracaoClienteEasyRen"      =>"0",
        //     ];

        //     $model->insert( 'assinaturaDigitalCliente', $dadosCadastrarDocumetoD4sign );

        //     $retornoSucessoAssinaturaDigital = $contratoDigital->obterDocumentoEspecifico("documents/{$resultado['chave_contrato_documento']}");
        //     $retornoSucessoAssinaturaDigital = json_decode($retornoSucessoAssinaturaDigital, true)[0];

        //     $resultadoBaixarDocumentoEspecifico = $this->baixarDocumentoEspecifico("documents/{$uuidDocumento}/download", [
        //         "type"        => "PDF",
        //         "language" => "pt",
        //     ]);

        //     $resultadoBaixarDocumentoEspecifico = json_decode($resultadoBaixarDocumentoEspecifico, true);

        //     $contratoAssinado = file_get_contents($resultadoBaixarDocumentoEspecifico['url']);
        //     $nomeArquivo      = "contrato-digital-" . time() . "-assinado-" . date('d_m_Y_H_i_s') . rand(0, 9999) . '.pdf';

        //     // // Enviando para o S3 e obtendo o link do documento
        //     $bucket = model::configuracao();

        //     $aws = new awsHelper();
        //     $aws->setNomeBucket($bucket['bucketAction']['anexoPedido'] . '/contratodigitalcliente');
        //     $aws->setNomeArquivo($nomeArquivo);
        //     $aws->setVisibilidade('private');
        //     $aws->setFile($contratoAssinado);
        //     $resultaUpload = $aws->baixarCriarArquivoDireto($nomeArquivo);

        //     print_r($resultaUpload['ObjectURL']); exit;

        //     $arrayDados = [
        //         'uuid'      => $retornoSucessoAssinaturaDigital['uuidDoc'],
        //         'type_post' => $retornoSucessoAssinaturaDigital['statusId'],
        //     ];

        //     $dadosUpdateDocumetoD4sign = [
        //         "status"          => $resultadoAssinatura['type_post'],
        //         "data_assinatura" => date('Y-m-d'),
        //         "url_documento"   => $nomeArquivo
        //     ];

        //     $model->update( 'assinaturaDigitalCliente', $dadosUpdateDocumetoD4sign, 'chave_contrato_documento = '.$retornoSucessoAssinaturaDigital['uuidDoc'] );
    }

    public function enviarNotificacaoBoasVindas($codigo)
    {
        $verificaCliente = new clienteModel();
        $whereCliente = "cliente.codigo = " . $codigo;
        $resultadoCliente = $verificaCliente->clienteRepresentante(null, null, null, null, $whereCliente);

        try
        {
            $renderiza = new renderHtmlHelper();
            $enviaEmailClienteRepresentante = new emailHelper();

            //REPRESENTANTE
            /************************************************************************************************************************************************************************************************************************************************************* */
            $dados['tituloRepresentante'] = "Pedido EasyRen faturado";
            $dados['conteudoRepresentante'] = "O acesso ao EasyRen já está disponível para o cliente {$resultadoCliente[0]['nomeCliente']} e CPF/CNPJ {$resultadoCliente[0]['cnpjCliente']}";

            $dados['dadosAcessoTemporarioCli'] = [
                "cnpjCliente" => $resultadoCliente[0]['cnpjCliente'],
                "emailCliente" => $resultadoCliente[0]['emailCliente'],
                "senha" => $resultadoCliente[0]['senha'],
            ];

            $conteudoRepresentante = $renderiza->render('templateEmail/template_email_easyren/BemVindoClienteinlineRevenda', $dados);

            $enviarParaRepresentante = $enviaEmailClienteRepresentante->setDestinatarios($resultadoCliente[0]['emailRepresentante'])
                ->setRemetente('info@rensoftware.com.br')
                ->setAssunto($dados['tituloRepresentante'])
                ->setMensagem($conteudoRepresentante)->enviarSmtp();
            /************************************************************************************************************************************************************************************************************************************************************* */

            //CLIENTE
            /************************************************************************************************************************************************************************************************************************************************************* */
            $tituloCliente = "Seja bem vindo ao EasyRen";
            $dadosCli['cliente'] = $resultadoCliente[0];
            $conteudoCliente = $renderiza->render('templateEmail/template_email_easyren/BemVindoClienteinline', $dadosCli);

            $enviarParaCliente = $enviaEmailClienteRepresentante->setDestinatarios($resultadoCliente[0]['emailCliente'])
                ->setRemetente('info@rensoftware.com.br')
                ->setAssunto($tituloCliente)
                ->setMensagem($conteudoCliente)
                ->enviarSmtp();
            /************************************************************************************************************************************************************************************************************************************************************* */
        }
        catch (\Exception $e)
        {
        }
    }

    public $mostrarErroFluxoClienteInativo = "";

    private function criarResponsavelParaClienteAntigo($codigoCliente, $codigoProspectResponsavel, $codigoPedido, $eClienteEasyren = false)
    {
        try
        {
            $model = new Model();

            /********************************************************************************************************************************/
            $resultadoCadastroRespInserir = true;
            $resultadoCadastroAppInserir = true;
            $resultadoAtualizarCliente = true;
            $resultadoLimparAplicativo = true;
            /********************************************************************************************************************************/

            $model->Db->beginTransaction();

            /********************************************************************************************************************************/
            $resultadoResponsavelCliente = new responsavelClienteModel();
            $whereCliente = "codigo_cliente = {$codigoCliente}";
            $resultadoRespCliente = $resultadoResponsavelCliente->criarResponsavelParaClienteAntigoModel($whereCliente);
            if (count($resultadoRespCliente) < 1)
            {
                $resultadoResponsavelProspect = new responsavelProspectModel();
                $whereprospect = "codigo = {$codigoProspectResponsavel}";
                $resultadoRespProspect = $resultadoResponsavelProspect->criarResponsavelParaClienteDeProspect($whereprospect);
                if (count($resultadoRespProspect) > 0)
                {
                    $dadosResponsvelCliente = [

                        "codigo_cliente" => $codigoCliente,
                        "nome" => $resultadoRespProspect[0]['nome_responsavel'],
                        "fone" => $resultadoRespProspect[0]['fone_responsavel'],
                        "celular" => $resultadoRespProspect[0]['celular_responsavel'],
                        "email" => $resultadoRespProspect[0]['email_responsavel'],
                        "codigo_cidade" => $resultadoRespProspect[0]['codigo_cidade'],
                        "data_cad" => date('Y-m-d'),
                        "status" => 1,
                    ];

                    $resultadoCadastroResp = $model->insert("responsavelCliente", $dadosResponsvelCliente);
                    if ($resultadoCadastroResp == true)
                    {
                        $resultadoCadastroRespInserir = true;
                    }
                    else
                    {
                        $this->mostrarErroFluxoClienteInativo = "Não foi possível cadastro um responsável para este cliente";
                        $resultadoCadastroRespInserir = false;
                    }
                }
                else
                {
                    $this->mostrarErroFluxoClienteInativo = "Este prospect não possue um responsável legal";
                    $resultadoCadastroRespInserir = false;
                }
            }
            /********************************************************************************************************************************/

            /********************************************************************************************************************************/
            $itemPedido = new itensPedidoModel();
            $wherePedido = "itensPedido.codigo_pedido = {$codigoPedido}";
            $retornoPedido = $itemPedido->consultaItensPedidoAplicativo($wherePedido);

            if (count($retornoPedido) > 0)
            {
                $deletarAppCliente = new relClienteAplicativoModel();
                $resultadoLimparApp = $deletarAppCliente->delete("codigo_cliente = {$codigoCliente}");

                if ($resultadoLimparApp == true)
                {
                    $resultadoLimparAplicativo = true;
                }
                else
                {
                    $this->mostrarErroFluxoClienteInativo = "Não foi possível limpar os aplicativos antigos do cliente informado";
                    $resultadoLimparAplicativo = false;
                }

                foreach ($retornoPedido as $key => $itemPedido)
                {
                    $dadosAplicativoInserir = [

                        "codigo_aplicativo" => $itemPedido['codigoApp'],
                        "codigo_cliente" => $codigoCliente,
                        "quantidade_maquinas" => 1,
                        "quantidadeLicencaLiberacao" => 1,
                        "valor_adesao" => $itemPedido['valor_adesao'],
                        "valor_mensalidade" => $itemPedido['valor_mensalidade'],
                        "dia_vencimento" => date('d'),
                        "numeroPedido" => $codigoPedido,
                        "dia_vencimento_boleto" => date('d'),
                        "data_cad" => date('Y-m-d H:i:s'),
                    ];

                    $resultadoCadastroAppCliente = $model->insert("clienteAplicativo", $dadosAplicativoInserir);

                    if ($resultadoCadastroAppCliente == true)
                    {
                        $resultadoCadastroAppInserir = true;
                    }
                    else
                    {
                        $this->mostrarErroFluxoClienteInativo = "Não foi possível cadastrar o(s) aplicativo(s) da prosposta para este cliente";
                        $resultadoCadastroAppInserir = false;
                    }
                }
            }
            else
            {
                $resultadoCadastroAppInserir = false;
            }
            /********************************************************************************************************************************/

            /********************************************************************************************************************************/
            $listaPedido = new pedidoModel();
            $wherePedido = "codigo = {$codigoPedido}";
            $dadosListarPedido = $listaPedido->consultaPedidoAll(null, null, null, null, $wherePedido)[0];

            $dadosUpdateCliente = [
                "representante_codigo" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                "ativo" => true,
                "clienteEasyRen" => 1,
                "status" => 1,
                "codigo_cliente_web" => $dadosListarPedido['codigo_prospect'],
                "percentual_comissao_easyren" => 40,
            ];

            /**
             * Thiago Barros - 29/10/2020 - Fluxo validação pedido EasyRen - Validando cliente ativo
             */
            if ($eClienteEasyren == 1)
            {
                $dadosUpdateCliente["ativo"] = false;
                $dadosUpdateCliente["status"] = 0;
            }

            /********************************************************************************************************************************/
            // selecionar Cliente para validação de email
            $selecionarCliente = new clienteModel();
            $whereValidarCliente = "codigo = {$codigoCliente}";
            $resultadoSelecionarCliente = $selecionarCliente->selecionarClienteParaValidarEmail($whereValidarCliente);

            $selecionaProspect = new prospectModel();
            $whereValidarProspect = "codigo = " . $dadosListarPedido['codigo_prospect'];
            $resultadoSelecionarProspect = $selecionaProspect->selecionarProspectParaValidarEmail($whereValidarProspect);
            // selecionar Prospect para validação de email
            /********************************************************************************************************************************/

            /********************************************************************************************************************************/
            $dadosFuncionarioInserir = [];
            $dadosFuncionarioInserirCodigo = '';
            $dadosUsuarioInserir = [];
            $dadosUsuarioInserirCodigo = '';

            if (count($resultadoSelecionarCliente) < 1 || count($resultadoSelecionarProspect) < 1)
            {
                $resultadoAtualizarCliente = false;
                return false;
            }
            else
            {
                $dadosUpdateCliente['nome'] = $resultadoSelecionarProspect[0]['nome_cliente'];
                $dadosUpdateCliente['razao'] = $resultadoSelecionarProspect[0]['nome_cliente_razao'];
                $dadosUpdateCliente['endereco'] = ($resultadoSelecionarProspect[0]['endereco'] != '') ? $resultadoSelecionarProspect[0]['endereco'] : 'Endereço desconhecido';
                $dadosUpdateCliente['numeroEndereco'] = ($resultadoSelecionarProspect[0]['numero']) ? $resultadoSelecionarProspect[0]['numero'] : '00';
                $dadosUpdateCliente['cep'] = ($resultadoSelecionarProspect[0]['cep'] != '') ? $resultadoSelecionarProspect[0]['cep'] : '00.000-000';
                $dadosUpdateCliente['bairro'] = ($resultadoSelecionarProspect[0]['bairro'] != '') ? $resultadoSelecionarProspect[0]['bairro'] : 'Bairro desconecido';

                if ($resultadoSelecionarCliente[0]['email'] != $resultadoSelecionarProspect[0]['email'])
                {
                    $dadosUpdateCliente['email'] = $resultadoSelecionarProspect[0]['email'];
                    $resultadoValidaEmailCliente = $this->validarEmailCliente('cliente', $dadosUpdateCliente['email'], $codigoCliente);
                    if ($resultadoValidaEmailCliente != true)
                    {
                        $this->mostrarErroFluxoClienteInativo = "Existe um cliente com o email informado ou os dados do cliente está inválido";
                        return false;
                    }

                    // selecionando o funcionario do cliente
                    /********************************************************************************************************************************/
                    $selecionaFuncionario = new funcionarioModel();
                    $whereFuncionario = "codigo_cliente = {$codigoCliente}";

                    $resultadoFuncionario = $selecionaFuncionario->selecionarFuncionarioFluxoEasyRen($whereFuncionario);
                    if (count($resultadoFuncionario) > 0)
                    {
                        $whereValidaFuncionarioExistente = " codigo_cliente = {$resultadoFuncionario[0]['codigo']}";
                        $resultadoValidaEmailFuncionario = $this->validaEmailDuplicados('funcionario', $dadosUpdateCliente['email'], $whereValidaFuncionarioExistente);

                        if ($resultadoValidaEmailFuncionario == true)
                        {
                            $dadosFuncionarioInserirCodigo = $resultadoFuncionario[0]['codigo'];
                            $dadosFuncionarioInserir = [
                                "nome" => $resultadoSelecionarProspect[0]['nome_cliente'],
                                "bairro" => $resultadoSelecionarProspect[0]['bairro'],
                                "email" => $dadosUpdateCliente['email'],
                                "endereco" => $resultadoSelecionarProspect[0]['numero'],
                            ];
                        }
                        else
                        {
                            $this->mostrarErroFluxoClienteInativo = "Já existe um funcionário vinculado a este email";
                            return false;
                        }

                        $selecionaUsuario = new usuarioModel();
                        $whereUsuario = "codigo_funcionario = {$resultadoFuncionario[0]['codigo']}";
                        $resultadoUsuario = $selecionaUsuario->selecionarUsuarioFluxoEasyRen($whereUsuario);

                        if (count($resultadoUsuario) > 0)
                        {
                            $whereValidaUsuarioExistente = " codigo_funcionario = {$resultadoUsuario[0]['codigo']}";
                            $resultadoValidaEmailUsuario = $this->validaEmailDuplicados('usuario', $dadosUpdateCliente['email'], $whereValidaUsuarioExistente);

                            if ($resultadoValidaEmailUsuario == true)
                            {
                                $dadosUsuarioInserirCodigo = $resultadoUsuario[0]['codigo'];
                                $dadosUsuarioInserir = [
                                    "email" => $resultadoUsuario[0]['email']
                                ];
                            }
                            else
                            {
                                $this->mostrarErroFluxoClienteInativo = "Já existe um usuário vinculado a este email";
                                return false;
                            }
                        }
                    }
                }
            }

            $resultadoCadastroAppCliente = $model->update("cliente", $dadosUpdateCliente, "codigo = {$codigoCliente}");

            if (count($dadosFuncionarioInserir) > 0)
            {
                if ($dadosFuncionarioInserirCodigo != '')
                {
                    $model->update("funcionario", $dadosFuncionarioInserir, "codigo = {$dadosFuncionarioInserirCodigo}");
                }
            }

            if (count($dadosUsuarioInserir) > 0)
            {
                if ($dadosUsuarioInserirCodigo != '')
                {
                    $model->update("usuario", $dadosUsuarioInserir, "codigo = {$dadosUsuarioInserirCodigo}");
                }
            }

            if ($resultadoCadastroAppCliente == true)
            {
                $resultadoAtualizarCliente = true;
            }
            else
            {
                $this->mostrarErroFluxoClienteInativo = "Não foi possível atualizar os dados cadastrais do cliente";
                $resultadoAtualizarCliente = false;
            }
            /********************************************************************************************************************************/

            /********************************************************************************************************************************/
            if ($resultadoCadastroRespInserir == true && $resultadoLimparAplicativo == true && $resultadoCadastroAppInserir == true && $resultadoAtualizarCliente == true)
            {
                $model->Db->commit();
                return true;
            }
            else
            {
                $model->Db->rollBack();
                return false;
            }
            /********************************************************************************************************************************/
        }
        catch (\PDOException $e)
        {

            $this->mostrarErroFluxoClienteInativo = "Tente novamente mais tarde";
            $model->Db->rollBack();
            return false;
        }
    }

    private function validarEmailCliente($tabela, $email, $codigo)
    {
        $ver = new verificaModel();
        $emailValido = $ver->ValidaEmail($email);
        $tabelaValida = $ver->DadosVerifica($tabela, " email = '{$email}' and codigo != {$codigo}");
        if ($emailValido == false || $tabelaValida == true)
        {
            return false;
        }
        else
        {
            return true;
        }
    }

    private function validaEmailDuplicados($tabela, $email, $where = '')
    {
        $ver = new verificaModel();
        $emailValido = $ver->ValidaEmail($email);

        if ($where != '')
        {
            $where .= " and " . trim($where, 'end');
        }
        $tabelaValida = $ver->DadosVerifica($tabela, " email = '{$email}' and {$where}");

        if ($emailValido == false || $tabelaValida == true)
        {
            return false;
        }
        else
        {
            return true;
        }
    }

    private function notificaFuncionarios(array $listaDestinatarios, $titulo = '', $mensagem = '')
    {
        try
        {
            $email = new emailHelper();
            $fNotificados = $email->setDestinatarios($listaDestinatarios)
                ->setRemetente('info@rensoftware.com.br')
                ->setAssunto($titulo)
                ->setMensagem($mensagem)
                ->enviarSmtp();
        }
        catch (\Exception $e)
        {
        }
    }

    private function mensagemConteudoNotificacaoFuncionario(array $dados)
    {
        $template = "
            <!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'>
            <html xmlns='http://www.w3.org/1999/xhtml'>
            <head>
                <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
                <meta charset='UTF-8'>
                <title>Novo Pedido EasyRen | Rensoftware</title>
            </head>

            <body style='font-family: Helvetica, Arial, Verdana, sans-serif; -khtml-border-radius: 6px; -moz-border-radius: 6px; -webkit-border-radius: 6px; border-radius: 6px; border:1px solid #ccc; padding:5px; max-width: 830px; margin: 10px auto;'>
                <table border='0' style='display: block; margin: 0 auto; width: 100%; min-width: 720px; max-width: 992px;'>
                    <tr>
                        <td width='100%'><img src='http://portal.producao.s3.amazonaws.com/templateEmail/topoEmailBoleto.jpg'
                                alt='topo' width='822' height='101' /></td>
                    </tr>

                    <tr>           
                        <td align='center' style='padding-top: 24px; font-family: Arial; color: #0E3E90; font-size: 20px; line-height: 32px; text-align: center; font-weight: none;'>
                            <b>Novo pedido EasyRen em faturamento</b>
                        </td>
                    </tr>

                    <tr>
                        <td align='left'>
                            <hr style='border-width: 1px; border-color: #ddd;' />

                            <table style='width: 100%;'>
                                <tr>
                                    <th colspan='6' align='left' style='background-color: #ccc; padding: 8px;'>Detalhes do pedido:</th>
                                </tr>

                                <tr style='font-size: 12pt; text-align: left;'>
                                    <th>Cliente</th>
                                    <td colspan='2'>{$dados[codigo]} - {$dados[nome]}</td>
                                    <th>Pedido</th>
                                    <td colspan='2'>{$dados[codigo_pedido]}</td>
                                </tr>

                                <tr style='font-size: 12pt; text-align: left;'>
                                    <th>CNPJ/CPF</th>
                                    <td>{$dados[cnpjCpf]}</td>
                                    <th>Fone</th>
                                    <td>{$dados[fone]}</td>
                                    <th>E-mail</th>
                                    <td>{$dados[email]}</td>
                                </tr>                    
                            </table>
                    </tr>
                    </td>
                    </tr>
                    <tr>
                        <td align='center' style='border-top: 1px solid #ccc; padding-top: 10px;'>
                            <p style='font-size: 11px; text-align: justify;'>AVISO LEGAL: Esta mensagem é destinada exclusivamente
                                para a(s) pessoa(s) a quem é dirigida, podendo conter informações confidencial e/ou legalmente
                                privilegiada. Se você não for destinatário desta mensagem, desde já fica notificado de
                                abster-se a divulgar, copiar, distribuir, examinar ou, de qualquer forma, utilizar a informação
                                contida nesta mensagem, por ser ilegal. Caso você tenha recebido esta mensagem por engano, pedimos
                                que nos retorne este e-mail, promovendo,
                                desde logo, a eliminação do seu conteúdo em sua base de dados, registros ou sistema de controle.
                                Fica desprovida de eficácia e validade a mensagem que contiver vínculos obrigacionais, expedida por
                                quem não detenha poderes de representação.<br />
                            </p>
                        </td>
                    </tr>
                </table>
            </body>

            </html>
        ";
        return $template;
    }

    public function imprimirFichaImplantacao()
    {
        $codigoPedido = $this->GetParam('pedido');
        $proposta = new propostaModel();
        $dados['listaProposta'] = $proposta->consultaPropostaImprimir(null, null, null, null, "pedido.codigo = {$codigoPedido} AND itensPedido.status !=2", null, null, null);

        $renderiza = new renderHtmlHelper();
        $conteudo = $renderiza->render('templateRelatorio/fichaInstalacao/fichaInstalacao', $dados);

        $pdf = new geraPdfHelper();
        $pdf->gerar($conteudo, 'Ficha_de_implantacao' . rand(0, 999) . date('Y-m-d') . '.pdf');
    }

    // public function teste()
    // {
        // $contratoDigital = new contratoDigitalHelper();

        // $listaDocCli  = $contratoDigital->listarSignatarioDeUmDocumento( "/documents/ecc168d9-0c24-47d3-80fb-8768571e0b40/list" );
        // print_r($listaDocCli);
        // exit;

        // $dados = [
        //     "email-before" => "thiago.barros@rensoftware.com.br",
        //     "email-after"  => "thiago.barros@rensoftware.com.br",
        //     "key-signer"   => "MTE2ODQ1MzQ=",
        // ];
        // $alterarEmail = $contratoDigital->alterarSignatario( "/documents/ecc168d9-0c24-47d3-80fb-8768571e0b40/changeemail", $dados );
        // print_r($alterarEmail);

        // Reenviar assinatura
        // $dadosRe = [
        //    "email"      => "thiago.barros@rensoftware.com.br",
        //     "key_signer"=> "MTE2ODQ1MzQ=",
        // ];
        // $reenviarAssinatura = $contratoDigital->alterarSignatario( "/documents/ecc168d9-0c24-47d3-80fb-8768571e0b40/resend", $dadosRe );
        // print_r($reenviarAssinatura);
    // }
}
