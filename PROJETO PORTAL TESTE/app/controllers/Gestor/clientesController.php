<?php

// ini_set('display_startup_errors', 1); ini_set('display_errors', 1); error_reporting(-1);

class clientes extends Controller
{
    // Ricardo Batista
    // atualização em 26/05/2020
    // Mudança de filtro
    public function index_Action()
    {
        $filtroCliente = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $conversao = new conversaoHelper();
        $wherePadrao = "cliente.codigo > 0";

        if ($filtroCliente['ativo'] == '')
        {
            $wherePadrao .= " AND cliente.status = 1";
        }
        else
        {
            $wherePadrao .= " AND cliente.status = " . $filtroCliente['ativo'] . " ";
        }

        if ($filtroCliente["clienteEasyRen"] == 1)
        {
            $wherePadrao .= " AND cliente.clienteEasyRen = 1 ";
        }
        elseif ($filtroCliente["clienteEasyRen"] == 2)
        {
            $wherePadrao .= " AND cliente.clienteEasyRen != 1 ";
        }

        if (isset($filtroCliente["fprint"]) && ($filtroCliente["fprint"] != '' && $filtroCliente["fprint"] != '-1'))
        {
            $wherePadrao .= " AND cliente.fprint = '{$filtroCliente["fprint"]}' ";
        }

        if (!empty($filtroCliente["semMensalidade"]))
        {
            $wherePadrao .= " AND (SELECT SUM(valor_mensalidade) FROM clienteAplicativo where codigo_cliente = cliente.codigo) <= 0.0 ";
        }

        if ($filtroCliente['nome'] != '')
        {
            $verificaInteiro = $conversao->isInt($filtroCliente['nome']);

            if ($verificaInteiro)
            {
                $filtrofiltroClienteInt = $conversao->soNumero($filtroCliente['nome']);
              
                //$wherePadrao .= " AND (cliente.codigo = {$filtrofiltroClienteInt} OR LIMPA_CPF_CNPJ(cliente.cnpjCpf) = {$filtrofiltroClienteInt})";
                $wherePadrao .= " AND (cliente.codigo = {$filtrofiltroClienteInt} OR (cliente.cnpjCpf) = {$filtrofiltroClienteInt})";

            }
            elseif (is_string($filtroCliente['nome']))
            {
                $nomeClienteBusca = addslashes(trim($filtroCliente['nome']));
                if (filter_var($nomeClienteBusca, FILTER_VALIDATE_EMAIL))
                {
                    $wherePadrao .= " AND cliente.email = '{$nomeClienteBusca}' ";
                }
                else
                {
                    $wherePadrao .= " AND (cliente.nome LIKE '%{$nomeClienteBusca}%' OR cliente.razao LIKE '%{$nomeClienteBusca}%' OR cliente.cnpjCpf LIKE '%{$nomeClienteBusca}%') ";
                }
            }
        }

        if ($filtroCliente["gerenteComercial"] > 0)
        {
            $wherePadrao .= " AND gerenteComercial.codigo = '" . $filtroCliente["gerenteComercial"] . "' ";
        }

        if ($filtroCliente["consultorVenda"] > 0)
        {
            $wherePadrao .= " AND consultorVenda.codigo = '" . $filtroCliente["consultorVenda"] . "' ";
        }

        if ($filtroCliente["consultorTecnico"] > 0)
        {
            $wherePadrao .= " AND consultorTecnico.codigo = '" . $filtroCliente["consultorTecnico"] . "' ";
        }

        if ($filtroCliente["revenda"] > 0)
        {
            $wherePadrao .= " AND revenda.codigo = '" . $filtroCliente["revenda"] . "' ";
        }

        if ($filtroCliente["contratoEasyren"] == 1)
        {
            $wherePadrao .= " AND cliente.statusCompraErpWeb  != 2 ";
        }
        elseif ($filtroCliente["contratoEasyren"] == 2)
        {
            $wherePadrao .= " AND cliente.statusCompraErpWeb  = 2 ";
        }

        $consultaCliente = new clientesModel();
        $consultaCliente->UpdateStatusCliente();

        $dados['listaClientes'] = $consultaCliente->consultaCliente(null, null, null, null, $wherePadrao, null, null, 25);

        $this->view('Gestor/clientes/index', $dados);
    }

    private function clienteEasyRen($codigoCliente)
    {
        $whereBucaParaDeletar = "codigo = {$codigoCliente}";

        $consultaCliente = new clientesModel();
        $emailDeletado = $consultaCliente->getClienteDeletar(null, null, null, null, $whereBucaParaDeletar, null, null, null)[0];

        return $emailDeletado['clienteEasyRen'];
    }

    public function novo()
    {
        $this->view('Gestor/clientes/novo');
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();
        $ver = new verificaModel();

        // validações respctivo a funcionario e usuarios
        $emailValido = $ver->ValidaEmail("{$_POST['email']}");
        $emailFuncionarioExiste = $ver->DadosVerifica('funcionario', 'email=' . '"' . $_POST['email'] . '"');
        $cpfFuncionarioExiste = $ver->DadosVerifica('funcionario', 'cnpj_cpf=' . '"' . $_POST['cnpjCpf'] . '"');
        $cpfCnpjCliente = $ver->DadosVerifica('cliente', 'cnpjCpf = ' . '"' . $_POST['cnpjCpf'] . '"');
        $emailCliente = $ver->DadosVerifica('cliente', 'email = ' . '"' . $_POST['email'] . '"');
        $emailUsuarioExiste = $ver->DadosVerifica('usuario', 'email=' . '"' . $_POST['email'] . '"');
        $emailUnidadeExiste = $ver->DadosVerifica('unidade', 'email=' . '"' . $_POST['email'] . '"');

        if (isset($_POST['pessoaJuridica']))
        {
            if (strlen($conversor->soNumero($_POST['cnpjCpf'])) != 14)
            {
                echo $gestorsession->toastErro('Atenção', "CNPJ inválido", 4000)->camposErros(['cnpjCpf',])->toastShow();
                exit;
            }
        }
        else
        {
            if (strlen($conversor->soNumero($_POST['cnpjCpf'])) != 11)
            {
                echo $gestorsession->toastErro('Atenção', "CPF inválido", 4000)->camposErros(['cnpjCpf',])->toastShow();
                exit;
            }
        }

        if (empty($_POST['nome']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nome',])->toastShow();
            exit;
        }

        if (empty($_POST['email']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Email está vazio", 4000)->camposErros(['email',])->toastShow();
            exit;
        }

        if ($emailCliente == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este Email já está vinculado a um Cliente", 4000)->camposErros(['email',])->toastShow();
            exit;
        }

        if ($emailValido == false)
        {
            echo $gestorsession->toastErro('Atenção', "Email inválido", 4000)->camposErros(['email',])->toastShow();
            exit;
        }

        if ($emailFuncionarioExiste == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este Email já está vinculado a um Funcionário", 4000)->camposErros(['email',])->toastShow();
            exit;
        }

        if ($emailUsuarioExiste == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este Email já está vinculado a um Usuário", 4000)->camposErros(['email',])->toastShow();
            exit;
        }

        if ($emailUnidadeExiste == true)
        {;
            echo $gestorsession->toastErro('Atenção', "Este Email já está vinculado a um Cliente", 4000)->camposErros(['email',])->toastShow();
            exit;
        }

        if ($cpfFuncionarioExiste == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este CPF/CNPJ já está vinculado a um funcionário", 4000)->camposErros(['cnpjCpf',])->toastShow();
            exit;
        }

        if ($cpfCnpjCliente == true)
        {
            echo $gestorsession->toastErro('Atenção', "Este CPF/CNPJ já está vinculado a um cliente", 4000)->camposErros(['cnpjCpf',])->toastShow();
            exit;
        }

        if (empty($_POST['cnpjCpf']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo CPF/CNPJ está vazio", 4000)->camposErros(['cnpjCpf',])->toastShow();
            exit;
        }

        $validaCnpjCpfResponsavel = new validaCnpjCpfHelper($_POST['cnpjCpf']);

        if ($validaCnpjCpfResponsavel->valida() != true)
        {
            echo $gestorsession->toastErro('Atenção', "O campo CPF/CNPJ está inválido", 4000)->camposErros(['cnpjCpf',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_contaBancaria']))
        {
            echo $gestorsession->toastErro('Atenção', "Selecione uma Conta Bancária para o cliente", 4000)->camposErros(['codigo_contaBancaria',])->toastShow();
            exit;
        }

        if (empty($_POST['cidade_codigo']))
        {
            echo $gestorsession->toastErro('Atenção', "Selecione uma Cidade para o cliente", 4000)->camposErros(['codigo_contaBancaria',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_ramoAtividade']))
        {
            echo $gestorsession->toastErro('Atenção', "Selecione um Ramo de Atividade para o Cliente", 4000)->camposErros(['codigo_ramoAtividade',])->toastShow();
            exit;
        }

        if (empty($_POST['numeroEndereco']))
        {
            echo $gestorsession->toastErro('Atenção', "Campo Número de endereço está vazio", 4000)->camposErros(['numeroEndereco',])->toastShow();
            exit;
        }

        // nessa parte realizamos a inserção dos dados na tabela de contabilidade
        $tokenCliente = $conversor->GeraToken();
        $juridica = (isset($_POST['pessoaJuridica']) ? "sim" : "nao");
        $codigoClienteMax = $this->codigoMax('cliente') + 1;
        $dadosCadastrarCliente = [
            'codigo' => $codigoClienteMax,
            'codigo_cliente_web' => $_POST['codigo_cliente_web'],
            'ativo' => true,
            'bairro' => $_POST['bairro'],
            'celular' => $_POST['celular'],
            'cep' => $_POST['cep'],
            'cnpjCpf' => $_POST['cnpjCpf'],
            'contato' => $_POST['contato'],
            'data_cad' => date('Y-m-d H:i:s'),
            'email' => $_POST['email'],
            'endereco' => $_POST['endereco'],
            "numeroEndereco" => $_POST['numeroEndereco'],
            'fone' => $_POST['fone'],
            'fone2' => $_POST['fone2'],
            'fone3' => $_POST['fone3'],
            'fax' => $_POST['fax'],
            'skype' => $_POST['skype'],
            'observacao' => $_POST['observacao'],
            'nome' => $_POST['nome'],
            'razao' => $_POST['razao'],
            'inscricaoMunicipal' => $_POST['IncricaoMunicipal'],
            'pessoaJuridica' => $juridica,
            'tipo_pessoa' => ($juridica == 'sim') ? 1 : 0,
            'codigo_contaBancaria' => $_POST['codigo_contaBancaria'],
            'codigoFilialGrupo' => $_POST['codigoFilialGrupo'],
            'gerarNfseBoletoAberto' => $_POST['gerarNfseBoletoAberto'],
            'token' => $tokenCliente,
            'mac_server' => $_POST['mac_server'],
            'cidade_codigo' => $_POST['cidade_codigo'],
            'representante_codigo' => $_POST['representante_codigo'],
            'codigoConsultorTecnico' => $_POST['codigoConsultorTecnico'],
            'codigoAlternativo' => $_POST['codigoAlternativo'],
            'contabilidade_codigo' => $_POST['contabilidade_codigo'],
            'codigo_ClassificacaoCliente' => $_POST['codigo_ClassificacaoCliente'],
            'data_sincronizacao' => date('Y-m-d H:i:s'),
            "RG" => $_POST['RG'],
            "inscricaoEstadual" => $_POST['inscricaoEstadual'],
            "dataPrimeiraMensalidade" => conversaoHelper::convDataAmericano($_POST['dataPrimeiraMensalidade']),
            "dataCadastroAtualizarValor" => date('Y-m-d H:i:s'),
            "codigo_ramoAtividade" => $_POST['codigo_ramoAtividade'],
            'dia_vencimento_boleto' => $_POST['dia_vencimento_boleto'],
            'status_ambiente_app' => 0,
            'ambienteIntegracaoMobile' => 0,
            'status' => 1,
        ];

        // Dados estáticos do cadastro de funcionario
        $tipo_entidade = 2;
        $unidade = 0;
        $cliente = $codigoClienteMax;
        $contabilidade = 0;
        $parceiro = 0;

        // Dados responsável pelo cadastro de Funcionário de um cliente
        $juridica = (isset($_POST['pessoaJuridica']) ? "sim" : "nao");
        $tokenFuncionario = $conversor->GeraToken();
        $codigoFuncionarioMax = $this->codigoMax('funcionario') + 1;
        $dadosCadastrarFuncionario = [
            "codigo" => $codigoFuncionarioMax,
            "data_cad" => date('Y-m-d H:i:s'),
            "nome" => $_POST['nome'],
            "nascimento" => null,
            "inf_adion" => $_POST['infoAdicionais'],
            "bairro" => $_POST['bairro'],
            "cep" => $_POST['cep'],
            "cnpj_cpf" => $_POST['cnpjCpf'],
            "codigo_cidade" => $_POST['cidade_codigo'],
            "email" => $_POST['email'],
            "endereco" => $_POST['endereco'],
            "fone" => $_POST['fone'],
            "celular" => $_POST['celular'],
            "observacao" => $_POST['observacao'],
            "tipo_entidade" => $tipo_entidade,
            "codigo_unidade" => $unidade,
            "codigo_cliente" => $cliente,
            "codigo_contabilidade" => $contabilidade,
            "codigo_parceiro" => $parceiro,
            "token" => $tokenFuncionario,
            "vendedor" => 'nao',
            "RG" => $_POST['RG'],
            "pessoaJuridica" => $juridica,
            "tipo_pessoa" => ($juridica == 'sim') ? 1 : 0,
            "principal" => "sim",
            "status" => 1,
        ];

        // Cadastro responsável pelos dados de usuário
        $codigoUsuarioMax = $this->codigoMax('usuario') + 1;
        $tokenUsuario = $conversor->GeraToken();
        $geraSenhaTemp = substr(md5(uniqid(rand(), true)), 3, 6);
        $senhaTemp = hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $geraSenhaTemp . '');

        $dadosCadastrarUsuario = [
            "codigo" => $codigoUsuarioMax,
            "data_cad" => date("Y-m-d H:i:s"),
            "email" => $_POST['email'],
            "senha" => '',
            "senha_temp" => $senhaTemp,
            "senha_temps" => $geraSenhaTemp,
            "token" => $tokenUsuario,
            "tipo_usuario" => 4,
            "tipo_entidade" => $tipo_entidade,
            "codigo_funcionario" => $codigoFuncionarioMax,
            "status" => 1,
        ];

        // Inserção na tabela de pessoas
        $dadosCadastrarPessoa = [
            'data_cad' => date("Y-m-d H:i:s"),
            'codigo_entidade' => $cliente,
            'token_entidade' => $tokenCliente,
            'tipo_entidade' => 2,
            'status' => 1,
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->insert("cliente", $dadosCadastrarCliente);
            $modelTranzactionOperacao->insert("funcionario", $dadosCadastrarFuncionario);
            $modelTranzactionOperacao->insert("usuario", $dadosCadastrarUsuario);
            $this->adicionarPermissaoDeGrupo($modelTranzactionOperacao, $codigoUsuarioMax, 4);
            $modelTranzactionOperacao->insert("pessoa", $dadosCadastrarPessoa);

            $modelTranzactionOperacao->Db->commit();

            $url = "/Gestor/clientes/editar/" . date('Y') . "/124/codigo/" . $codigoClienteMax;
            echo $gestorsession->toastSucesso('Sucesso', "Registro cadastrado com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function adicionarPermissaoDeGrupo($objConnection, $idUsuario, $idGrupo)
    {
        //aqui seta as permissões do usuário de acordo com o grupo em que ele foi cadastrado
        $sugestaoPermPagina = new sugestaoPermissaoGrupoModel();
        $paginasPermitidas = $sugestaoPermPagina->consultaPermissaoGrupo(null, null, null, null, 'codigo_grupo = ' . $idGrupo, null, null, null);

        $sugestaoPermAcao = new sugestaoPermissaoAcaoModel();
        $acoesPermitidas = $sugestaoPermAcao->consultaPermissaoAcao(null, null, null, null, 'codigo_grupo = ' . $idGrupo, null, null, null);

        $msgLogTabelaPermissoes = $_SESSION['dataEntidade'][0]['nome'] . ' | ' . date('d/m/Y h:i') . ' | Novo usuário criado';

        // $permi = new permissoesPaginaModel();
        foreach ($paginasPermitidas as $p)
        {
            $objConnection->insert("permissoesPagina", array(
                "codigo_usuario" => $idUsuario,
                "codigo_pagina" => $p['codigo_pagina'],
                "log_edicao" => $msgLogTabelaPermissoes
            ));
        }

        // $acoes = new permissoesAcoesModel();
        foreach ($acoesPermitidas as $a)
        {
            $objConnection->insert("permissoesAcoes", array(
                "codigo_acao" => $a['tipo_acao'],
                "tipo_acao" => $a['tipo_acao'],
                "codigo_usuario" => $idUsuario,
                "log_edicao" => $msgLogTabelaPermissoes
            ));
        }
    }

    public function editar()
    {
        $codigo = $this->GetParam("codigo");
        $consultaClienteEditar = new clientesModel();
        $where = "cliente.codigo = " . $codigo;
        $dados['editarClienteListar'] = $consultaClienteEditar->consultaClienteEditar(null, null, null, null, $where, null, null, null);
        $dados['listaEventos'] = [];

        if (isset($dados['editarClienteListar'][0]['codigo_cliente_webCliente']))
        {
            $whereEventos = "eventoProspect.codigo_prospect = " . $dados['editarClienteListar'][0]['codigo_cliente_webCliente'];
            $eventos = new eventosProspectModel();
            $listaEventos = $eventos->consultaEventos(null, null, null, null, $whereEventos, null, 'data_cad DESC', null);
            $dados['listaEventos'] = $this->queryUnique($listaEventos, 'codigo');
        }

        $produtoAplicativoCliente = new produtoAplicativoClienteModel();
        $wherePA = "clienteAplicativo.codigo_cliente = " . $codigo;
        $dados['produtosAplicativos'] = $produtoAplicativoCliente->getAplicativoProdutoCliente(null, null, null, null, $wherePA, null, null, null);

        $assinaturaDigitalCliente = new assinaturaDigitalClienteModel();

        $dados['dadosDeContratoAssinado'] = [];
        // verifica se o envio do contrato está pendente, se sim, ele pode realizar duas operações: renviar o contrato e verificar o status do contrato
        $where = "codigo_cliente = {$codigo} and status != 1 and status != 4";
        $dados['resultadoAssinatura'] = $assinaturaDigitalCliente->consultaAssinaturaDigitalCliente(null, null, null, null, $where, null, null, null)[0];

        if (count($dados['resultadoAssinatura']) > 0)
        {
            $dados['dadosDeContratoAssinado'] = $dados['resultadoAssinatura'];
        }
        // verifica o ultimo contrato assinado pelo cliente
        $whereContratoAssinado = "codigo_cliente = {$codigo} and (status = 1 or status = 4)";
        $dados['baixarContratoAssinado'] = $assinaturaDigitalCliente->consultaAssinaturaDigitalCliente(null, null, null, null, $whereContratoAssinado, "order by codigo_cliente desc", null, 1, null)[0];

        if (count($dados['baixarContratoAssinado']) > 0)
        {
            $dados['dadosDeContratoAssinado'] = $dados['baixarContratoAssinado'];
        }

        $whereHistoricoObservacao = "codigoCliente = {$codigo}";
        $historicoObservacao = new historicoObservacaoClienteModel();
        $dados['historicoObservacao'] = $historicoObservacao->getHistoricoObservacao($whereHistoricoObservacao);

        $anexos = new anexoClienteGestorModel();
        $whereAnexo = "codigoCliente = {$codigo}";
        $dados['resultadoAnexos'] = $anexos->getAnexos($whereAnexo);
        $dados['listaAnosFiltro'] = $this->listaAnoFiltro(2);

        $this->view('Gestor/clientes/editar', $dados);
    }

    public function retornaFinanceiroClienteTest()
    {
        $resultado = [];
        if ($_POST['codigoParametro']['cliSelecionado'] && $_POST['codigoParametro']['anoSelecionado'])
        {
            $res = $this->retornaFinanceiroCliente($_POST['codigoParametro']['cliSelecionado'], $_POST['codigoParametro']['anoSelecionado']);
            foreach ($res as $key => $value)
            {
                $res[$key]['valor'] = number_format($value['valor'], 2, ',', '.');
                $res[$key]['valorJuros'] = number_format($value['valorJuros'], 2, ',', '.');
                $res[$key]['valorMulta'] = number_format($value['valorMulta'], 2, ',', '.');
                $res[$key]['valorPago'] = number_format($value['valorPago'], 2, ',', '.');
                $res[$key]['valorPago'] = number_format($value['valorPago'], 2, ',', '.');
                $res[$key]['dataPagamento'] = is_null($value['dataPagamento']) ? '' : $value['dataPagamento'];
                $res[$key]['nossoNumero'] = is_null($value['nossoNumero']) ? '' : $value['nossoNumero'];
            }
            $resultado = $res;
        }
        echo json_encode($resultado);
    }

    //Função para mostrar o financeiro do cliente
    public function retornaFinanceiroCliente($codigo_cliente, $ano_financeiro)
    {
        try
        {
            $contasReceber = new contasReceberGestorModel();

            return $contasReceber->getContasReceberTitulosCliente(
                "codigo_cliente = {$codigo_cliente} and codigo > 0 and year(emissao) = '{$ano_financeiro}'"
            );
        }
        catch (Exception $e)
        {
            return [];
        }
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();
        $ver = new verificaModel();

        if ($this->VerificaActionGestor(5) == false)
        {
            echo $gestorsession->toastAlerta('Atenção', 'Você não tem permissão para executar esta ação', 8000)->toastShow();
            exit;
        }

        $codigoDeOperacaoCliente = $this->getParam('codigo');
        $codigoDeOperacaoFuncionario = $this->getParam('funcionario');

        $this->ClienteEmpreProcessoMigracao($codigoDeOperacaoCliente);

        // validações respctivo a funcionario e usuarios
        $emailValido = $ver->ValidaEmail("{$_POST['email']}");
        $emailUnidadeExiste = $ver->DadosVerifica('cliente', 'status != 2 and email=' . '"' . $_POST['email'] . '"' . ' and codigo != ' . $codigoDeOperacaoCliente);
        $emailFuncionarioExiste = $ver->DadosVerifica('funcionario', 'status != 2 and email=' . '"' . $_POST['email'] . '"' . ' and codigo_cliente != ' . $codigoDeOperacaoCliente);
        $cpfFuncionarioExiste = $ver->DadosVerifica('funcionario', 'status != 2 and cnpj_cpf=' . '"' . $_POST['cnpjCpf'] . '"' . ' and codigo_cliente != ' . $codigoDeOperacaoCliente);
        $cpfCnpjCliente = $ver->DadosVerifica('cliente', 'status != 2 and cnpjCpf = ' . '"' . $_POST['cnpjCpf'] . '"' . ' and codigo != ' . $codigoDeOperacaoCliente);
        $emailUsuarioExiste = $ver->DadosVerifica('usuario', 'status != 2 and email=' . '"' . $_POST['email'] . '"' . ' and codigo_funcionario != ' . $codigoDeOperacaoFuncionario);
        $ehRequestInativacao = $_POST["situacaoAtivo"] === "0" && !empty($_POST["motivoCancelamento"]);

        if (empty($_POST['nome']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nome',])->toastShow();
            exit;
        }

        if ($cpfFuncionarioExiste == true &&  !$ehRequestInativacao)
        {
            echo $gestorsession->toastErro('Atenção', "Este CPF/CNPJ já está vinculado a um funcionário", 4000)->camposErros(['cnpjCpf',])->toastShow();
            exit;
        }
        if ($cpfCnpjCliente == true && !$ehRequestInativacao)
        {
            echo $gestorsession->toastErro('Atenção', "Este CPF/CNPJ já está vinculado a um cliente", 4000)->camposErros(['cnpjCpf',])->toastShow();
            exit;
        }

        if (empty($_POST['cnpjCpf']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo CPF/CNPJ está vazio", 4000)->camposErros(['cnpjCpf',])->toastShow();
            exit;
        }

        if (isset($_POST['pessoaJuridica']))
        {
            if (strlen($conversor->soNumero($_POST['cnpjCpf'])) != 14)
            {
                echo $gestorsession->toastErro('Atenção', "CNPJ inválido", 4000)->camposErros(['cnpjCpf',])->toastShow();
                exit;
            }
        }
        else
        {
            if (strlen($conversor->soNumero($_POST['cnpjCpf'])) != 11)
            {
                echo $gestorsession->toastErro('Atenção', "CPF inválido", 4000)->camposErros(['cnpjCpf',])->toastShow();
                exit;
            }
        }

        if (empty($_POST['email']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Email está vazio", 4000)->camposErros(['email',])->toastShow();
            exit;
        }

        if ($emailValido == false)
        {
            echo $gestorsession->toastErro('Atenção', "Email inválido", 4000)->camposErros(['email',])->toastShow();
            exit;
        }

        if ($emailFuncionarioExiste == true && !$ehRequestInativacao)
        {
            echo $gestorsession->toastErro('Atenção', "Este Email já está vinculado a um Funcionário", 4000)->camposErros(['email',])->toastShow();
            exit;
        }

        if ($emailUsuarioExiste == true && !$ehRequestInativacao)
        {
            echo $gestorsession->toastErro('Atenção', "Este Email já está vinculado a um Usuário", 4000)->camposErros(['email',])->toastShow();
            exit;
        }

        if ($emailUnidadeExiste == true && !$ehRequestInativacao)
        {
            echo $gestorsession->toastErro('Atenção', "Este Email já está vinculado a um Cliente", 4000)->camposErros(['email',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_contaBancaria']))
        {
            echo $gestorsession->toastErro('Atenção', "Selecione uma Conta Bancária para o cliente", 4000)->camposErros(['codigo_contaBancaria',])->toastShow();
            exit;
        }

        if (empty($_POST['cidade_codigo']))
        {
            echo $gestorsession->toastErro('Atenção', "Selecione uma Cidade para o cliente", 4000)->camposErros(['codigo_contaBancaria',])->toastShow();
            exit;
        }

        if (empty($_POST['numeroEndereco']))
        {
            echo $gestorsession->toastErro('Atenção', "Campo Número de endereço está vazio", 4000)->camposErros(['numeroEndereco',])->toastShow();
            exit;
        }

        $clienteModel = new clienteModel();
        $whereClienteEasyRen = "codigo = {$codigoDeOperacaoCliente}";
        $resultadoClienteEasy = $clienteModel->consultaCliente(null, null, null, null, $whereClienteEasyRen);

        if ($resultadoClienteEasy[0]['clienteEasyRen'] != 1)
        {
            echo $gestorsession->toastErro('Atenção', "Não é possível editar este cliente, pois ele não é cliente EasyRen", 8000)->toastShow();
            exit;
        }

        $valorComissaoClienteEasyren = 0;
        if ($resultadoClienteEasy[0]['clienteEasyRen'] == 1 && !empty($_POST['percentual_comissao_easyren']))
        {
            $valorComissaoClienteEasyren = intval($_POST['percentual_comissao_easyren']);

            if ($valorComissaoClienteEasyren > 50 || $valorComissaoClienteEasyren < 0)
            {
                echo $gestorsession->toastErro('Atenção', "Informe um percentual de comissão válido, o mesmo deve ser entre 0 e 50", 4000)->camposErros(['percentual_comissao_easyren',])->toastShow();
                exit;
            }
        }

        // Essa verificação é para garantir a soma da quantidade de mensalidade de cada produtos
        $whereSomatoriaMensalidadeCliente = "codigo_cliente = " . $codigoDeOperacaoCliente;
        $produtoAplicativoCliente = new produtoAplicativoClienteModel();
        $resultadoDaSoma = $produtoAplicativoCliente->getSomarMensalidadeClientes(null, null, null, null, $whereSomatoriaMensalidadeCliente, null, null, null)[0]['somatoriaMensalidade'];
        // FIM - Essa verificação é para garantir a soma da quantidade de mensalidade de cada produtos

        // nessa parte realizamos a inserção dos dados na tabela de contabilidade
        $juridica = (isset($_POST['pessoaJuridica']) ? "sim" : 'nao');
        $dadosCadastrarCliente = [
            'bairro' => $_POST['bairro'],
            'celular' => $_POST['celular'],
            'cep' => $_POST['cep'],
            'cnpjCpf' => $_POST['cnpjCpf'],
            'contato' => $_POST['contato'],
            'data_atualizacao' => date('Y-m-d H:i:s'),
            'email' => $_POST['email'],
            'endereco' => $_POST['endereco'],
            "numeroEndereco" => $_POST['numeroEndereco'],
            'fone' => $_POST['fone'],
            'fone2' => $_POST['fone2'],
            'fone3' => $_POST['fone3'],
            'fax' => $_POST['fax'],
            'skype' => $_POST['skype'],
            'observacao' => $_POST['observacao'],
            'nome' => $_POST['nome'],
            'razao' => $_POST['razao'],
            'inscricaoMunicipal' => $_POST['IncricaoMunicipal'],
            'codigoFilialGrupo' => $_POST['codigoFilialGrupo'],
            'pessoaJuridica' => $juridica,
            'tipo_pessoa' => ($juridica == 'sim') ? 1 : 0,
            'codigo_contaBancaria' => $_POST['codigo_contaBancaria'],
            'gerarNfseBoletoAberto' => $_POST['gerarNfseBoletoAberto'],
            'mac_server' => $_POST['mac_server'],
            'limite_cr' => $resultadoDaSoma,
            'cidade_codigo' => $_POST['cidade_codigo'],
            'representante_codigo' => $_POST['representante_codigo'],
            'codigoConsultorTecnico' => $_POST['codigoConsultorTecnico'],
            'codigoAlternativo' => $_POST['codigoAlternativo'],
            'contabilidade_codigo' => $_POST['contabilidade_codigo'],
            'codigo_ClassificacaoCliente' => $_POST['codigo_ClassificacaoCliente'],
            "inscricaoEstadual" => $_POST['inscricaoEstadual'],
            "RG" => $_POST['RG'],
            "dataPrimeiraMensalidade" => conversaoHelper::convDataAmericano($_POST['dataPrimeiraMensalidade']),
            "codigo_ramoAtividade" => $_POST['codigo_ramoAtividade'],
            'dia_vencimento_boleto' => $_POST['dia_vencimento_boleto'],
            'motivoInativacao' => $_POST['motivoInativacao'],
            // 'statusMigracao'           => $_POST['situacaoMigrado'],
            'clienteIsentoCobranca' => $_POST['isentoPrimeiraMensalidade'],
            'dataCancelamento' => ($_POST['situacaoAtivo'] == 1 ? null : date('Y-m-d')),
            'percentual_comissao_easyren' => $valorComissaoClienteEasyren,
            'clienteParticipaTreinamentoEasyRen' => ($_POST['partivimanteTreinamentoEasyRen'] && $_POST['partivimanteTreinamentoEasyRen'] == '1'
                ? $_POST['partivimanteTreinamentoEasyRen'] : 0),
        ];

        $arrayDadosHistoricoCancelamento = [];

        // Cadastro responsável pelos dados de usuário
        $dadosCadastrarUsuario = [
            "email" => $_POST['email'],
        ];

        // Inserção na tabela de pessoas
        if ($this->VerificaActionGestor(20) == true)
        {
            if (isset($_POST['situacaoAtivo']) && $_POST['situacaoAtivo'] == '1' && $resultadoClienteEasy[0]['status'] == '0')
            {
                $dadosCadastrarCliente['ativo'] = true;
                $dadosCadastrarCliente['status'] = '1';

                $dadosCadastrarPessoa = [
                    'status' => $_POST['situacaoAtivo'],
                ];
                $dadosCadastrarUsuario['status'] = $_POST['situacaoAtivo'];
            }
        }

        if ($this->VerificaActionGestor(19) == true)
        {
            if (isset($_POST['situacaoAtivo']) && $_POST['situacaoAtivo'] == '0' && $resultadoClienteEasy[0]['status'] == '1')
            {
                if ($_POST['motivoCancelamento'] == '')
                {
                    echo $gestorsession->toastErro('Atenção', "Selecione um motivo de cancelamento", 4000)->camposErros(['motivoCancelamento',])->toastShow();
                    exit;
                }
                $dadosCadastrarCliente['ativo'] = false;
                $dadosCadastrarCliente['status'] = '0';
                $dadosCadastrarCliente['motivoCancelamento'] = $_POST['motivoCancelamento'];

                $arrayDadosHistoricoCancelamento = [
                    "codigo_cliente" => $codigoDeOperacaoCliente,
                    "codigo_motivoCancelamento" => $_POST['motivoCancelamento'],
                    "dataCancelamento" => date('Y-m-d'),
                ];

                $dadosCadastrarPessoa = [
                    'status' => $_POST['situacaoAtivo'],
                ];
                $dadosCadastrarUsuario['status'] = $_POST['situacaoAtivo'];
            }
        }

        // if (empty($_POST['situacaoAtivo'])) {
        // if ($_POST['situacaoAtivo'] == "1" && $this->VerificaActionGestor(20) == false) 
        // {
        //     echo $gestorsession->toastErro('Atenção', "Você não permissão para ativar o cliente", 4000)->camposErros([])->toastShow();
        //     exit; 
        // }

        //     if ($_POST['situacaoAtivo'] == "0" && $this->VerificaActionGestor(19) == false) {
        //         echo $gestorsession->toastErro('Atenção', "Você não tem permissão para inativar o cliente", 4000)->camposErros([])->toastShow();
        //         exit;
        //     }
        // }

        // if ($_POST['situacaoAtivo'] == 0 && $resultadoClienteEasy[0]['status'] == 1) {
        //     $arrayDadosHistoricoCancelamento = [
        //         "codigo_cliente"            => $codigoDeOperacaoCliente,
        //         "codigo_motivoCancelamento" => $_POST['motivoCancelamento'],
        //         "dataCancelamento"          => date('Y-m-d'),
        //     ];
        // }

        // Dados responsável pelo cadastro de Funcionário de um cliente
        $dadosCadastrarFuncionario = [
            "nome" => $_POST['nome'],
            "inf_adion" => $_POST['infoAdicionais'],
            "bairro" => $_POST['bairro'],
            "cep" => $_POST['cep'],
            "cnpj_cpf" => $_POST['cnpjCpf'],
            "codigo_cidade" => $_POST['cidade_codigo'],
            "email" => $_POST['email'],
            "endereco" => $_POST['endereco'],
            "fone" => $_POST['fone'],
            "celular" => $_POST['celular'],
            "observacao" => $_POST['infoAdicionais'],
            "status" => $_POST['situacaoAtivo'],
            "rg" => $_POST['RG'],
            "pessoaJuridica" => $juridica,
        ];


        $atualizarDadosProdutosAplicativos = [
            "dia_vencimento_boleto" => $this->selecionarDiaDeVencimentoDooleto($_POST['dia_vencimento_boleto']),
        ];

        if ($ehRequestInativacao && $emailUsuarioExiste) {
            $dadosCadastrarUsuario["email"] = "inativo_" . $dadosCadastrarUsuario["email"];
        }

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->update("cliente", $dadosCadastrarCliente, " codigo = " . $codigoDeOperacaoCliente);
            $modelTranzactionOperacao->update("funcionario", $dadosCadastrarFuncionario, " codigo_cliente = " . $codigoDeOperacaoCliente);
            $modelTranzactionOperacao->update("usuario", $dadosCadastrarUsuario, " codigo_funcionario = " . $codigoDeOperacaoFuncionario);

            if ($dadosCadastrarPessoa)
            {
                $modelTranzactionOperacao->update("pessoa", $dadosCadastrarPessoa, " codigo_entidade = " . $codigoDeOperacaoCliente);
            }

            $modelTranzactionOperacao->update("clienteAplicativo", $atualizarDadosProdutosAplicativos, " codigo_cliente = " . $codigoDeOperacaoCliente);

            if (count($arrayDadosHistoricoCancelamento) > 0)
            {
                $modelTranzactionOperacao->insert('historicoMotivoCancelamento', $arrayDadosHistoricoCancelamento);
            }

            // Esta função insere na tabela de historico de cliente: historicoObservacaoCliente.
            /////////////////////////////////////////////////////////////
            $this->inserirHistoricoObservacao($codigoDeOperacaoCliente);
            /////////////////////////////////////////////////////////////
            $modelTranzactionOperacao->Db->commit();


            $url = $this->getEstadoUrl('/clientes/index_action');
            echo $gestorsession->toastSucesso('Sucesso', "Registro editado com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function updateConsultor()
    {
        $gestorSession = new GestorSession();
        
        $dadosString =  $this->GetParam("dados");
        $param = json_decode($dadosString);

        $clientesModel = new clientesModel();
        $clientesModel->abreTransacao();

        try 
        {
            $clientes = implode(",", $param->clientes);   
            $clientesModel->updateConsultor($clientes, $param->tipoConsultor, $param->consultor);

            $clientesModel->commit();

            $url = $this->getEstadoUrl('/clientes/gestaoConsultorTecnico');
            echo $gestorSession->toastSucesso("Sucesso", "Alteração gravada com sucesso")->redirect($url)->toastShow();
            exit;
        } catch (\Exception $th) {
            $clientesModel->rollBack();

            $url = $this->getEstadoUrl('/clientes/gestaoConsultorTecnico');
            echo $gestorSession->toastErro("Atenção", "Falha ao gravar alteração na solicitação", 4000)->redirect($url)->toastShow();
            exit;
        }
    }

    private function inserirHistoricoObservacao($codigoCliente)
    {
        $arrayDadosInsert = [];

        try
        {
            $cliente = new clientesModel();

            $whereCliente = "codigo = {$codigoCliente}";
            $resultadoCliente = $cliente->getCliente(null, null, null, null, $whereCliente)[0];

            if (isset($_POST['informarObs']) && $_POST['informarObs'] != '')
            {
                $arrayDadosInsert[] = [
                    "titulo" => "Observação Manual:",
                    "observacao" => $_POST['informarObs'],
                ];
            }

            if (isset($_POST['isentoPrimeiraMensalidade']) && $_POST['isentoPrimeiraMensalidade'] != $resultadoCliente['clienteIsentoCobranca'])
            {
                $cobrancaIsento = ($_POST['isentoPrimeiraMensalidade'] == '1') ? 'Sim' : 'Não';
                $isentoCobranca = ($resultadoCliente['clienteIsentoCobranca'] == '1') ? 'Sim' : 'Não';

                $arrayDadosInsert[] = [
                    "titulo" => "Alteração de Isenção de Mensalidade:",
                    "observacao" => "Isenção de mensalidade de {$isentoCobranca} para {$cobrancaIsento}",
                ];
            }

            if (isset($_POST['nomeAjusteMensalidade']) && $_POST['nomeAjusteMensalidade'] != $resultadoCliente['dataCadastroAtualizarValor'])
            {
                $dataFormatInit = conversaoHelper::convDataAmericano($_POST['nomeAjusteMensalidade']);
                $dataFormatFini = date("Y-m-d", strtotime($resultadoCliente['dataCadastroAtualizarValor']));

                $resultadoDiferenca = $this->retornoDiferencaEntreDatas($dataFormatInit, $dataFormatFini);

                if ($resultadoDiferenca != 0)
                {
                    $dataConvertida = date('d/m/Y', strtotime($resultadoCliente['dataCadastroAtualizarValor']));
                    $arrayDadosInsert[] = [
                        "titulo" => "Alteração de Ajuste de Mensalidade:",
                        "observacao" => "Ajuste de mensalidade de {$dataConvertida} para {$_POST['nomeAjusteMensalidade']}",
                    ];
                }
            }

            if (isset($_POST['dia_vencimento_boleto']) && $_POST['dia_vencimento_boleto'] != $resultadoCliente['dia_vencimento_boleto'])
            {
                $arrayDadosInsert[] = [
                    "titulo" => "Alteração do dia de Vencimento:",
                    "observacao" => "Dia de vencimento de {$resultadoCliente['dia_vencimento_boleto']} para {$_POST['dia_vencimento_boleto']}",
                ];
            }

            if (isset($_POST['situacaoAtivo']) && $_POST['situacaoAtivo'] == 1 && $resultadoCliente['status'] == 0)
            {
                $AtivoInativo = ($_POST['situacaoAtivo'] == '1') ? 'Ativo' : 'Inativo';
                $InativoAtivo = ($resultadoCliente['status'] == '1') ? 'Ativo' : 'Inativo';

                $arrayDadosInsert[] = [
                    "titulo" => "Alteração de Status:",
                    "observacao" => "Ateração de status de {$InativoAtivo} para {$AtivoInativo}",
                ];
            }

            if (isset($_POST['codigo_contaBancaria']) && $_POST['codigo_contaBancaria'] != $resultadoCliente['codigo_contaBancaria'])
            {
                $whereContaBancariaAtual = "codigo = {$resultadoCliente['codigo_contaBancaria']}";
                $ContaBacariaListarAtual = $cliente->contaBancariaAjaxCadastrar(null, ["codigo" => "", "CONCAT(titular,' - Ag: ',agencia,' - C: ',conta) as nome" => ""], 'contaBancaria', null, $whereContaBancariaAtual)[0];

                $whereContaBancariaNova = "codigo = {$_POST['codigo_contaBancaria']}";
                $ContaBacariaListarNova = $cliente->contaBancariaAjaxCadastrar(null, ["codigo" => "", "CONCAT(titular,' - Ag: ',agencia,' - C: ',conta) as nome" => ""], 'contaBancaria', null, $whereContaBancariaNova)[0];

                $arrayDadosInsert[] = [
                    "titulo" => "Alteração de Conta Bancária:",
                    "observacao" => "Conta bancária de {$ContaBacariaListarAtual['nome']} para {$ContaBacariaListarNova['nome']} ",
                ];
            }

            if (isset($_POST['email']) && $_POST['email'] != $resultadoCliente['email'])
            {
                $arrayDadosInsert[] = [
                    "titulo" => "Alteração de E-mail:",
                    "observacao" => "Alteração de {$resultadoCliente['email']} para {$_POST['email']}",
                ];
            }

            if (isset($_POST['situacaoAtivo']) && $_POST['situacaoAtivo'] == 0 && $resultadoCliente['status'] != 0)
            {
                if (isset($_POST['motivoCancelamento']))
                {
                    $motivoCancelamento = new motivoCancelamentoModel();
                    $where = "codigo = {$_POST['motivoCancelamento']}";
                    $resultado = $motivoCancelamento->getMotivo(null, null, null, null, $where);

                    $arrayDadosInsert[] = [
                        "titulo" => "Motivo da inativação:",
                        "observacao" => $resultado[0]['descricao'] . ' - ' . $_POST['motivoInativacao'],
                    ];
                }
                else
                {
                    $arrayDadosInsert[] = [
                        "titulo" => "Motivo da inativação:",
                        "observacao" => "Motivo desconhecido",
                    ];
                }
            }

            if (count($arrayDadosInsert) > 0)
            {
                $historicoObservacao = new historicoObservacaoClienteModel();

                foreach ($arrayDadosInsert as $key => $value)
                {
                    $arrayDadosInsertCli = [

                        "codigoCliente" => $codigoCliente,
                        "nomeUsuario" => $this->authUserData('nome'),
                        "titulo" => $value['titulo'],
                        "observacao" => $value['observacao'],
                        "dataCad" => date('Y-m-d H:i'),
                    ];

                    $historicoObservacao->insert(null, $arrayDadosInsertCli);
                }
            }

            return true;
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    private function inserirHistoricoObservacaoClienteProdutosAplicativoCad($codigoCliente, $codigoClienteApp, $valorMensalidade, $qtdMaquina)
    {
        try
        {
            $dadosStrindInserir = "";
            $produtoAplicativo = new produtoAplicativoClienteModel();
            $where = "aplicativo.codigo = {$codigoClienteApp}";
            $resultado = $produtoAplicativo->getAplicativoProdutoClienteHistoricoObsInsert(null, null, 'aplicativo', null, $where);


            if (count($resultado) > 0)
            {
                $dadosStrindInserir .= "{$resultado[0]['nomeApp']}<br>";
                $dadosStrindInserir .= "Valor da mensalidade de R$ {$valorMensalidade} <br>";
                $dadosStrindInserir .= "Quantidade de máquina de {$qtdMaquina} <br>";
                $dadosStrindInserir .= "Quantidade de licença de {$qtdMaquina} <br>";

                if ($dadosStrindInserir != "")
                {
                    $historicoObservacao = new historicoObservacaoClienteModel();

                    $dadosStrindInserir = trim($dadosStrindInserir, '<br>');
                    $dadosArrayInserir = [
                        "codigoCliente" => $codigoCliente,
                        "codigoAplicativo" => $resultado[0]['codigoApp'],
                        "codigoAplicativoAlterado" => 0,
                        "titulo" => "Inserção de produto:",
                        "nomeUsuario" => $this->authUserData('nome'),
                        "observacao" => $dadosStrindInserir,
                        "dataCad" => date('Y-m-d H:i:s'),
                    ];
                    $historicoObservacao->insert(null, $dadosArrayInserir);
                }
            }

            return true;
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    private function inserirHistoricoObservacaoClienteProdutos($codigoClienteApp)
    {
        try
        {
            $dadosStrindInserir = "";
            $produtoAplicativo = new produtoAplicativoClienteModel();
            $where = "clienteAplicativo.codigo = {$codigoClienteApp}";
            $resultado = $produtoAplicativo->getAplicativoProdutoClienteHistoricoObs(null, null, null, null, $where);

            $codigoAplicativo = 0;
            $codigoAplicativoEditado = 0;
            $alteracaoRealizada = false;

            if (count($resultado) > 0)
            {
                $whereApp = "aplicativo.codigo = " . $_POST['codigo_aplicativoEditar'];
                $resultadoNomeApp = $produtoAplicativo->getAplicativo($whereApp)[0];

                if (isset($_POST['codigo_aplicativoEditar']) && $_POST['codigo_aplicativoEditar'] != $resultado[0]['codigo_aplicativo'])
                {
                    if ($resultadoNomeApp['codigo'] > 0 && $resultado[0]['codigoApp'] != $resultadoNomeApp['codigo'])
                    {
                        $codigoAplicativo = $resultado[0]['codigoApp'];
                        $codigoAplicativoEditado = $resultadoNomeApp['codigo'];
                        $dadosStrindInserir .= "{$resultado[0]['nomeApp']} para {$resultadoNomeApp['nome']} <br>";
                    }
                    else
                    {
                        $codigoAplicativo = $resultado[0]['codigoApp'];
                        $codigoAplicativoEditado = 0;
                        $dadosStrindInserir .= "{$resultado[0]['nomeApp']} <br>";
                    }
                    $alteracaoRealizada = true;
                }

                if (isset($_POST['valorMensalidadeProdutoAplicativoClienteEditar']) && $_POST['valorMensalidadeProdutoAplicativoClienteEditar'] != number_format($resultado[0]['valor_mensalidade'], 2, ',', '.'))
                {
                    $valorMensalidade = number_format($resultado[0]['valor_mensalidade'], 2, ',', '.');
                    $dadosStrindInserir .= "Valor da mensalidade de {$valorMensalidade} para {$_POST['valorMensalidadeProdutoAplicativoClienteEditar']} <br>";
                }

                if (isset($_POST['quantidadeMaquinasProdutoAplicativoClienteEditar']) && $_POST['quantidadeMaquinasProdutoAplicativoClienteEditar'] != $resultado[0]['quantidade_maquinas'])
                {
                    $dadosStrindInserir .= "Quantidade de máquina de {$resultado[0]['quantidade_maquinas']} para {$_POST['quantidadeMaquinasProdutoAplicativoClienteEditar']} <br>";
                }

                if (isset($_POST['quantidadeMaquinasProdutoAplicativoClienteEditar']) && $_POST['quantidadeMaquinasProdutoAplicativoClienteEditar'] != $resultado[0]['quantidadeLicencaLiberacao'])
                {
                    $dadosStrindInserir .= "Quantidade de licença de {$resultado[0]['quantidadeLicencaLiberacao']} para {$_POST['quantidadeMaquinasProdutoAplicativoClienteEditar']} <br>";
                }

                if ($dadosStrindInserir != "")
                {
                    $historicoObservacao = new historicoObservacaoClienteModel();

                    $dadosStrindInserirAux = "";
                    if ($alteracaoRealizada == false)
                    {
                        $dadosStrindInserirAux = "{$resultado[0]['nomeApp']} <br>";
                    }

                    $dadosStrindInserirAux = $dadosStrindInserirAux . '' . $dadosStrindInserir;
                    $dadosStrindInserir = trim($dadosStrindInserirAux, '<br>');
                    $dadosArrayInserir = [
                        "codigoCliente" => $resultado[0]['codigo_cliente'],
                        "titulo" => "Alteração de Produto:",
                        "nomeUsuario" => $this->authUserData('nome'),
                        "observacao" => $dadosStrindInserir,
                        "dataCad" => date('Y-m-d H:i:s'),
                    ];

                    $dadosArrayInserir['codigoAplicativo'] = $codigoAplicativo;
                    $dadosArrayInserir['codigoAplicativoAlterado'] = $codigoAplicativoEditado;

                    $historicoObservacao->insert(null, $dadosArrayInserir);
                }
            }

            return true;
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function inserirHitorioEmExclusaoDeAplicativo($clienteApp)
    {
        try
        {
            $produtoAplicativo = new produtoAplicativoClienteModel();
            $whereApp = "clienteAplicativo.codigo = {$clienteApp}";
            $resultadoNomeApp = $produtoAplicativo->getAplicativoProdutoClienteHistoricoObs(null, null, null, null, $whereApp);

            if (count($resultadoNomeApp) > 0)
            {
                $historicoObservacao = new historicoObservacaoClienteModel();

                $dadosArrayInserir = [
                    "codigoCliente" => $resultadoNomeApp[0]['codigo_cliente'],
                    "titulo" => "Exclusão de Produto:",
                    "nomeUsuario" => $this->authUserData('nome'),
                    "observacao" => "{$resultadoNomeApp[0]['nomeApp']}",
                    "dataCad" => date('Y-m-d H:i:s'),
                ];

                $dadosArrayInserir['codigoAplicativo'] = $resultadoNomeApp[0]['codigo_aplicativo'];
                $dadosArrayInserir['codigoAplicativoAlterado'] = 0;

                $historicoObservacao->insert(null, $dadosArrayInserir);
            }

            return true;
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function gestaoConsultorTecnico()
    {
        $filtroCliente = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $consultaCliente = new clientesModel();
        $dados['listaClientes'] = $consultaCliente->listaClientePorFiltro(null, null, null, null, 25, null, $filtroCliente);

        $this->view('Gestor/clientes/gestaoConsultorTecnico', $dados);
    }

    public function getBairrosComRegistro()
    {
        $filtroCliente['revenda'] = $this->GetParam("revenda");
        $filtroCliente['consultorTecnico'] = $this->GetParam("consultorTecnico");
        $filtroCliente['cidade'] = $this->GetParam("cidade");

        $consultaCliente = new clientesModel();
        $bairros = $consultaCliente->getBairrosComRegistro($filtroCliente);

        echo json_encode($bairros);
    }

    public function editarValorDiaPagamentoBoleto()
    {
        $codigoCliente = $this->GetParam('codigoCliente');
        $valorBoletoCliente = $this->GetParam('valor');

        $clientes = new clienteModel();
        $whereClienteHi = "codigo = {$codigoCliente}";
        $resultadoMensallidade = $clientes->consultaCliente(null, null, null, null, $whereClienteHi)[0];
        $gestorsession = new GestorSession();

        $dadosVencimentoBoletoCliente = [
            'dia_vencimento_boleto' => $valorBoletoCliente,
        ];
        $dadosDiaVencimentoClienteAplicativo = [
            'dia_vencimento_boleto' => $this->selecionarDiaDeVencimentoDooleto($valorBoletoCliente),
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->update("cliente", $dadosVencimentoBoletoCliente, " codigo = " . $codigoCliente);
            $modelTranzactionOperacao->update("clienteAplicativo", $dadosDiaVencimentoClienteAplicativo, " codigo_cliente = " . $codigoCliente);

            $arrayDadosInsertCli = [
                "codigoCliente" => $codigoCliente,
                "nomeUsuario" => $_SESSION['dataEntidade'][0]['nome'],
                "titulo" => "Alteração do dia de vencimento",
                "observacao" => "Aterado de {$resultadoMensallidade['dia_vencimento_boleto']} para {$valorBoletoCliente}",
                "dataCad" => date('Y-m-d H:i'),
            ];
            $modelTranzactionOperacao->insert("historicoObservacaoCliente", $arrayDadosInsertCli);

            if (clientesModel::editarClienteEafins($view_editarClienteListar[0]['clienteEasyRen']) == true)
            {
                $modelTranzactionOperacao->Db->commit();
            }

            echo json_encode($dadosDiaVencimentoClienteAplicativo['dia_vencimento_boleto']);
        }
        catch (PDOException $e)
        {
            echo $gestorsession->toastErro('Erro', 'Não foi possível atualizar o dia do vencimento do boleto', 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();

        $location = $_SERVER['HTTP_REFERER'];

        if ($this->VerificaActionGestor(4) == false)
        {
            echo $gestorsession->toastAlerta('Atenção', 'Você não tem permissão para executar esta ação', 8000)->toastShow();
            exit;
        };

        // Este é o código da revenda, pois isso inplica na seguinte sutuação, caso a revenda seja excluida,
        // todos os funcionário e usuários serão excluidos junto com a mesma
        $codigo = $this->GetParam('codigo');

        $consultaCliente = new clientesModel();
        $whereBucaParaDeletar = "codigo = " . $codigo;

        $emailDeletado = $consultaCliente->getClienteDeletar(null, null, null, null, $whereBucaParaDeletar, null, null, null)[0];

        if (clientesModel::editarClienteEafins($emailDeletado['clienteEasyRen']) == true)
        {
            $consultaCliente->update(
                null,
                [
                    "email" => $emailDeletado['email'] . "E",
                    "status" => "2",
                    "ativo" => false,
                ],
                "codigo = " . $codigo
            );

            $funcionarioGestor = new funcionarioGestorModel();
            $whereGet = "codigo_cliente = " . $codigo;
            $obterFuncionario = $funcionarioGestor->getFuncionario(null, null, null, null, $whereGet, null, null, null);

            $codigosFuncionarios = [];
            foreach ($obterFuncionario as $key => $valueFuncionario)
            {
                $codigosFuncionarios[] = $valueFuncionario['codigo'];
                $funcionarioGestor->update(
                    null,
                    [
                        'cnpj_cpf' => null,
                        'rg' => null,
                        'email' => $valueFuncionario['email'] . "E",
                        'demissao' => date('Y-m-d H:i:s'),
                        'status' => 2,
                    ],
                    "codigo = " . $valueFuncionario['codigo']
                );
            }

            $usuarioGestor = new usuarioGestorModel();
            $arrCodigosFuncionario = implode(',', $codigosFuncionarios);
            $whereGetUsuario = "codigo_funcionario in({$arrCodigosFuncionario})";
            $resultadoUsuario = $usuarioGestor->getUsuario(null, null, null, null, $whereGetUsuario, null, null, null);

            foreach ($resultadoUsuario as $key => $valueUsuario)
            {
                $usuarioGestor->update(
                    null,
                    [
                        'email' => $valueUsuario['email'] . "E",
                        'status' => 2,
                    ],
                    "codigo = " . $valueUsuario['codigo']
                );
            }

            $pessoa = new pessoaModel();
            $pessoa->update(
                null,
                [
                    'data_alt' => date("Y-m-d H:i:s"),
                    'status' => 2,
                ],
                "codigo_entidade = " . $codigo
            );

            $historicoObservacao = new historicoObservacaoClienteModel();
            $arrDadosMotivoExclusao = [
                "codigoCliente" => $codigo,
                "nomeUsuario" => $this->authUserData('nome'),
                "titulo" => "Cliente excluido",
                "observacao" => "Cliente excluido com sucesso",
                "dataCad" => date('Y-m-d H:i'),
            ];
            $historicoObservacao->insert(null, $arrDadosMotivoExclusao);

            echo $gestorsession->toastSucesso('Sucesso', 'Registro excluido com sucesso!')->redirect($location)->toastShow();
        }
        else
        {
            echo $gestorsession->toastSucesso('', 'sem permissão para esta ação!')->redirect($location)->toastShow();
        }
    }

    public function contaBancariaAjax()
    {
        $colunas = [
            "contaBancaria.codigo" => "",
            "CONCAT('Ag: ', contaBancaria.agencia, ' - Conta: ', contaBancaria.conta, ' - ', banco.nome) as nome" => ""
        ];
        $join = "INNER JOIN banco ON banco.codigo = contaBancaria.codigo_banco";
        $consultaClienteConta = new clientesModel();
        $ContaBacariaListar = $consultaClienteConta->contaBancariaAjaxCadastrar(null, $colunas, 'contaBancaria', $join, null, null, null, null);
        echo json_encode($ContaBacariaListar);
    }

    public function ramoAtividadeAjax()
    {
        $consultaClienteRamoAtividade = new clientesModel();
        $ramoAtividadeListar = $consultaClienteRamoAtividade->ramoAtividadeAjaxCadastrar(null, ["codigo" => "", "nome" => ""], 'ramoAtividade', null, null, null, null, null);
        echo json_encode($ramoAtividadeListar);
    }

    public function unidadeRevendasAjax()
    {
        $wherePadrao = "codigo > 0 and status = 1";
        $consultaClienteUnudadeRevendas = new clientesModel();
        $UnidadesRevendasListar = $consultaClienteUnudadeRevendas->unidadeRevendasAjaxCadastrar(null, ["codigo" => "", "nome " => ""], 'unidade', null, $wherePadrao, null, null, null);
        echo json_encode($UnidadesRevendasListar);
    }

    public function classificacaoClienteAjax()
    {
        $wherePadrao = "codigo > 0";
        $consultaClassificacaoCliente = new clientesModel();
        $ClassificacaoClienteListar = $consultaClassificacaoCliente->unidadeRevendasAjaxCadastrar(null, ["codigo" => "", "descricao as nome " => ""], 'classificacaoCliente', null, $wherePadrao);
        echo json_encode($ClassificacaoClienteListar);
    }

    public function filialGrupoPertencenteEmpresaAjax()
    {
        $wherePadrao = "status = 1";

        $consultaFilialGrupo = new clientesModel();
        $grupoFilialListar = $consultaFilialGrupo->filialGrupoPertencenteEmpresaAjax(null, ["codigo" => "", "nome" => ""], 'cliente', null, $wherePadrao);

        echo json_encode($grupoFilialListar);
    }

    public function consultorTecnicoAjax()
    {
        $codigoUnidade = $this->GetParam('unidade');
        $wherePadrao = " funcionario.status = 1 AND codigo_unidade = {$codigoUnidade} ";

        if ($codigoUnidade == 1)
        {
            $wherePadrao .= " AND funcionario.tipo_entidade = 1 ";
        }
        else
        {
            $wherePadrao .= " AND principal = 'sim' ";
        }

        $consultaConsultorTecnico = new clientesModel();
        $resultadoConsultorTecnico = $consultaConsultorTecnico->consultorTecnico(null, null, "funcionario", null, $wherePadrao, null, null, null);

        echo json_encode($resultadoConsultorTecnico);
    }

    public function ajusteDeMensalidadeAjax()
    {
        $codigo = $_POST['codigoParametro'];
        $wherePadrao = "codigo = " . $codigo;

        $consultaCliente = new clientesModel();
        $retornoAjusteMensalidade = $consultaCliente->editarAjusteMensalidadeAjax(null, ["codigo" => "", "date(dataCadastroAtualizarValor) mensalidadeAjuste" => ""], null, null, $wherePadrao)[0];

        echo json_encode([
            "codigo" => $retornoAjusteMensalidade['codigo'],
            "mensalidadeAjuste" => $this->converteData->ConvDate($retornoAjusteMensalidade['mensalidadeAjuste']),
        ]);
    }

    public function updateAjusteMensalidade()
    {
        $gestorsession = new GestorSession();

        if ($this->VerificaActionGestor(30) == false)
        {
            echo $gestorsession->toastErro('Atenção', "Você não tem permissão para executar esta ação", 8000)->camposErros(['nomeAjusteMensalidade',])->toastShow();
            exit;
        }

        $codigo = (int)$_POST['idAjusteMensalidade'];

        if (empty($_POST['nomeAjusteMensalidade']))
        {
            echo $gestorsession->toastErro('Atenção', "Campo Ajuste de Mensalidade vazio", 4000)->camposErros(['nomeAjusteMensalidade',])->toastShow();
            exit;
        }

        $dadosAtualizarCliente = [
            "dataCadastroAtualizarValor" => $this->converteData->ConvDate($_POST['nomeAjusteMensalidade']),
        ];

        try
        {
            $this->inserirHistoricoObservacao($codigo);

            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->update("cliente", $dadosAtualizarCliente, " codigo = " . $codigo);

            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/clientes/index_action');
            echo $gestorsession->toastSucesso('Sucesso', "Registro editado com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    // nesta parte do código fonte, será responsável pelo cadastro e edição dos dados do responsável do cliente

    public function cadastrarResponsavelCliente()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['nomeResp']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nomeResp',])->toastShow();
            exit;
        }

        $dadosResponsavelEnviar = [
            "nome" => $_POST['nomeResp'],
            "codigo_cliente" => $_POST['idClienteResp'],
            "email" => $_POST['emailResp'],
            "fone" => $_POST['telefoneResp'],
            "celular" => $_POST['celularResp'],
            "cpf" => $_POST['cpfResp'],
            "rg" => $_POST['rgResp'],
            "ssp" => $_POST['sspResp'],
            "endereco" => $_POST['enderecoResp'],
            "bairro" => $_POST['bairroResp'],
            "codigo_cidade" => $_POST['cidadeResp'],
            "cep" => $_POST['cepResp'],
            "aniversario" => conversaoHelper::convDataAmericano($_POST['aniversarioResp']),
            "responsavel" => isset($_POST['responsavelRes']) ? 1 : 0,
            "acionista" => isset($_POST['acionistaResp']) ? 1 : 0,
            "cotista" => isset($_POST['cotistaResp']) ? 1 : 0,
            "socio" => isset($_POST['socioResp']) ? 1 : 0,
            "data_cad" => date('Y-m-d H:i:s'),
            "status" => 1,
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->insert("responsavelCliente", $dadosResponsavelEnviar);

            //if( clientesModel::editarClienteEafins( $this->clienteEasyRen( $_POST['idClienteResp'] ) ) == true ){
            $modelTranzactionOperacao->Db->commit();
            //}

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', "Registro cadastrado com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function editarResponsavelCliente()
    {
        $codigoResponsavel = $_POST['codigoParametro'];
        $responsavelCliente = new responsavelClienteModel();
        $wherePadrao = "responsavelCliente.codigo = " . (int)$codigoResponsavel;
        $resultadoResponsavelCliente = $responsavelCliente->getResponsavelCliente(null, null, null, null, $wherePadrao, null, null, null)[0];
        $resultadoResponsavelCliente['aniversario'] = $this->converteData->ConvDate($resultadoResponsavelCliente['aniversario']);
        echo json_encode($resultadoResponsavelCliente);
    }

    public function editarResponsavelClienteDados()
    {
        $gestorsession = new GestorSession();
        $codigo = "codigo = " . (int)$_POST['idRespEditar'];

        if (empty($_POST['nomeRespEditar']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nomeRespEditar',])->toastShow();
            exit;
        }

        $dadosResponsavelEnviar = [
            "nome" => $_POST['nomeRespEditar'],
            "email" => $_POST['emailRespEditar'],
            "fone" => $_POST['telefoneRespEditar'],
            "celular" => $_POST['celularRespEditar'],
            "cpf" => $_POST['cpfRespEditar'],
            "rg" => $_POST['rgRespEditar'],
            "ssp" => $_POST['sspRespEditar'],
            "endereco" => $_POST['enderecoRespEditar'],
            "bairro" => $_POST['bairroRespEditar'],
            "codigo_cidade" => $_POST['cidadeRespEditar'],
            "cep" => $_POST['cepRespEditar'],
            "aniversario" => conversaoHelper::convDataAmericano($_POST['aniversarioRespEditar']),
            "responsavel" => isset($_POST['responsavelResEditar']) ? 1 : 0,
            "acionista" => isset($_POST['acionistaRespEditar']) ? 1 : 0,
            "cotista" => isset($_POST['cotistaRespEditar']) ? 1 : 0,
            "socio" => isset($_POST['socioRespEditar']) ? 1 : 0,
            "status" => $_POST['statusRespEditar'],
            "data_alt" => date('Y-m-d H:i:s'),
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->update("responsavelCliente", $dadosResponsavelEnviar, $codigo);

            $modelTranzactionOperacao->Db->commit();

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', "Registro editado com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletarResponsavel()
    {
        $codigo = "codigo = " . $this->GetParam("codigo");
        $codigoCliente = $this->GetParam("codigoCliente");
        $gestorsession = new GestorSession();

        $dadosResponsavelDeletar = [
            'status' => 2
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->update("responsavelCliente", $dadosResponsavelDeletar, $codigo);

            $modelTranzactionOperacao->Db->commit();

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', "Registro excluido com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    // desta parte em diante, serve somente para seleção, cadastro, atualização e exclusão
    // de aplicativos que estão relacionados com i cliente
    public function selecionaAppProdutoCliente()
    {
        $tipocliente = $this->GetParam('tipocliente');

        $wherePadrao = "aplicativo.codigo > 0 and aplicativo.status = 1 and comercial = true and ativo = true";

        if ($tipocliente == 'easyren')
        {
            $wherePadrao .= " and aplicativo.tipoAplicativo = 1";
        }

        $aplicativosProdutos = new aplicativosModel();
        $listarProdutos = $aplicativosProdutos->getListaDeAplicativosRelacionaCliente(null, null, null, null, $wherePadrao, null, null, null);
        echo json_encode($listarProdutos);
    }

    public function listaAplicativosFiltro($return = false)
    {
        $appExcluir = null;

        $apps = [1, 11, 16, 19, 20, 21, 23, 28, 30, 53, 33, 1059, 1046, 1048, 1049, 1051, 1052, 1060, 1059, 28 ];

        if ($this->GetParam('appExcluir') != false)
        {
            $appExcluir = explode(",", $this->GetParam('appExcluir'));
            $apps = array_diff($apps, $appExcluir);

        }

        $apps = implode(',', $apps);

        $where = " aplicativo.codigo in({$apps}) and aplicativo.status = 1 AND comercial = true AND ativo = true";

        $aplicativosProdutos = new aplicativosModel();
        $listarProdutos = $aplicativosProdutos->getListaDeAplicativosRelacionaCliente(null, null, null, null, $where, null, null, null);

        if ($return)
        {
            return $listarProdutos;
        }
        else
        {
            echo json_encode($listarProdutos);
        }
    }

    public function selecionarDiaDeVencimentoDooleto($chave)
    {
        $arrayValores = [
            "1" => "6",
            "3" => "10",
            "10" => "16",
            "15" => "21",
            "18" => "24",
        ];
        return $arrayValores[$chave];
    }

    public function cadastrarAppProdutoCliente()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();

        $dia_vencimento = $this->selecionarDiaDeVencimentoDooleto($_POST["dia_vencimentoBoletoCliente"]);

        $produtoAplicativoCliente = new produtoAplicativoClienteModel();
        $whereAppCliente = " clienteAplicativo.codigo_aplicativo = {$_POST['codigo_aplicativo']} and clienteAplicativo.codigo_cliente = {$_POST["codigo_cliente"]}";
        $resultadoApp = $produtoAplicativoCliente->getClienteAplicativo($whereAppCliente);

        if (count($resultadoApp) > 0)
        {
            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastAlerta('', "Esse aplicativo já consta em sua lista de aplicativos!", 8000)->toastShow();
            exit;
        }

        $dadosRelacaoClienteAplicativo = [
            "codigo_aplicativo" => $_POST["codigo_aplicativo"],
            "codigo_cliente" => $_POST["codigo_cliente"],
            "quantidade_maquinas" => $_POST["quantidadeMaquinasProdutoAplicativoCliente"],
            "dia_vencimento_boleto" => $dia_vencimento,
            "quantidadeLicencaLiberacao" => $_POST["quantidadeMaquinasProdutoAplicativoCliente"],
            "valor_mensalidade" => $conversor->Moeda($_POST["valorMensalidadeProdutoAplicativoCliente"]),
            "numeroPedido" => $_POST["numeroPedidoProdutoAplicativoCliente"],
            "observacao" => $_POST["obsercacaoProdutoAplicativoCliente"],
            "data_cad" => date('Y-m-d H:i:s'),
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->insert("clienteAplicativo", $dadosRelacaoClienteAplicativo);

            $this->inserirHistoricoObservacaoClienteProdutosAplicativoCad(
                $_POST["codigo_cliente"],
                $_POST["codigo_aplicativo"],
                $_POST["valorMensalidadeProdutoAplicativoCliente"],
                $_POST["quantidadeMaquinasProdutoAplicativoCliente"]
            );

            if (clientesModel::editarClienteEafins($this->clienteEasyRen($_POST["codigo_cliente"])) == true)
            {
                $modelTranzactionOperacao->Db->commit();
            }

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', "Registro cadastrado com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function selecionaAppProdutoClienteEditarAjax()
    {
        $wherePadrao = "clienteAplicativo.codigo = " . $_POST['codigoParametro'];
        $produtoAplicativoCliente = new produtoAplicativoClienteModel();
        $resultadoAaplicativo = $produtoAplicativoCliente->getAplicativoProdutoClienteEditar(null, null, null, null, $wherePadrao, null, null, null)[0];
        $resultadoAaplicativo['valor_mensalidade'] = number_format($resultadoAaplicativo['valor_mensalidade'], 2, ',', '.');
        echo json_encode($resultadoAaplicativo);
    }

    public function editarAppProdutoCliente()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();

        $wherePadrao = "codigo = " . $_POST['codigoAplicativoClienteEditar'];

        $produtoAplicativoCliente = new produtoAplicativoClienteModel();
        $whereAppCliente = " clienteAplicativo.codigo_aplicativo = {$_POST["codigo_aplicativoEditar"]} and clienteAplicativo.codigo_cliente = {$_POST['codigo_cliente_editar']}";
        $resultadoApp = $produtoAplicativoCliente->getClienteAplicativo($whereAppCliente);

        $this->ClienteEmpreProcessoMigracao($_POST['codigo_cliente_editar']);

        if ($_POST["codigo_aplicativoEditar"] != $_POST["codigo_aplicativo_editar"] && count($resultadoApp) > 0)
        {
            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastAlerta('', "Esse aplicativo já consta na lista de aplicativos do cliente informado!", 8000)->toastShow();
            exit;
        }

        $dadosRelacaoClienteAplicativo = [
            "codigo_aplicativo" => $_POST["codigo_aplicativoEditar"],
            "quantidade_maquinas" => $_POST["quantidadeMaquinasProdutoAplicativoClienteEditar"],
            // "dia_vencimento"             => $_POST["diaVencimentoLicencaProdutoAplicativoClienteEditar"],
            // "dia_vencimento_boleto"      => $_POST["diaVencimentoLicencaProdutoAplicativoClienteEditar"],
            "quantidadeLicencaLiberacao" => $_POST["quantidadeMaquinasProdutoAplicativoClienteEditar"],
            "valor_mensalidade" => $conversor->Moeda($_POST["valorMensalidadeProdutoAplicativoClienteEditar"]),
            "numeroPedido" => $_POST["numeroPedidoProdutoAplicativoClienteEditar"],
            // "" => $_POST["diaVencimentoProdutoAplicativoCliente"],
            // "" => $_POST["dataPagamentoProdutoAplicativoCliente"],
            "observacao" => $_POST["obsercacaoProdutoAplicativoClienteEditar"],
            "data_alt" => date('Y-m-d H:i:s'),
            "data_atualizacao" => date('Y-m-d H:i:s'),
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->update("clienteAplicativo", $dadosRelacaoClienteAplicativo, $wherePadrao);

            $this->inserirHistoricoObservacaoClienteProdutos($_POST['codigoAplicativoClienteEditar']);

            $modelTranzactionOperacao->Db->commit();

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', "Registro editado com sucesso!")->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletarProdutoAplicativoCliente()
    {
        $gestorsession = new GestorSession();
        $codigo = "codigo = " . $this->GetParam('codigo');

        try
        {
            $produtoAplicativoCliente = new produtoAplicativoClienteModel();
            /* 18/02/2020 - Ao deletar app do cliente, sendo o EasyRen, altera o percentual de comissão para 0 */
            $eAplicativoEasyRen = $produtoAplicativoCliente->read(null, ['clienteAplicativo.codigo_aplicativo' => '', 'clienteAplicativo.codigo_cliente' => '',], 'clienteAplicativo', null, " clienteAplicativo.codigo = " . $this->GetParam('codigo'));

            // if ($eAplicativoEasyRen[0]['codigo_aplicativo'] == '1046') {
            //     $clienteModel = new clientesModel();
            //     $dadosAltera = [
            //         'clienteEasyRen'              => 0,
            //         'compraErpWeb'                => 0,
            //         'percentual_comissao_easyren' => 0,
            //     ];
            //     $clienteModel->update("cliente", $dadosAltera, " codigo = " . $eAplicativoEasyRen[0]['codigo_cliente']);
            // } else {
            // }

            $this->ClienteEmpreProcessoMigracao($eAplicativoEasyRen[0]['codigo_cliente']);
            $url = $_SERVER['HTTP_REFERER'];

            if ($eAplicativoEasyRen[0]['codigo_aplicativo'] != '1046')
            {
                $sqlApp = " {$codigo} and clienteAplicativo.codigo_cliente = " . $eAplicativoEasyRen[0]['codigo_cliente'] . "";

                $this->inserirHitorioEmExclusaoDeAplicativo($this->GetParam('codigo'));

                $produtoAplicativoCliente->delete($sqlApp);
                echo $gestorsession->toastSucesso('Sucesso', "Registro excluido com sucesso!", 1000)->redirect($url)->toastShow();
            }
            else
            {
                echo $gestorsession->toastErro('Sucesso', "Esse aplicativo não pode ser excluido!")->redirect($url)->toastShow();
            }
        }
        catch (PDOException $e)
        {
            $produtoAplicativoCliente->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    #
    #
    #
    #
    //A partir daqui, será feito a parte de implementação de converção de clientes e suas respectivas tabelas.
    //Nesse caso, as funções serão criadas aqui e serão utilizadas no controller meusPedidosController no método de alterar
    #
    #
    #
    #
    #
    #

    //Função Responsável por criar um cliente através de uma exportação de um pedido e prospect
    public function gerarClienteConfirmacaoPedido()
    {
        $urlDefault = $_SERVER["HTTP_REFERER"];
        $codigoPedidoFaturamento = $_POST['pedidoFat'];
        $codigoProspectFaturamento = $_POST['prospectFat'];
        $gestorsession = new GestorSession();
        $model = new Model();
        $dadosPedido = $model->read(null, null, "pedido", null, "codigo = {$codigoPedidoFaturamento}");

        if (count($dadosPedido) < 1)
        {
            return $this->mensagemNotificacaoErrorPedido("Pedido não encontrado", $gestorsession);
        }

        $dadosPedido = $dadosPedido[0];

        if (strtotime($dadosPedido['geracaoCadastroCliente']) > 0)
        {
            return $this->mensagemNotificacaoErrorPedido("Esse pedido já está faturado", $gestorsession);
        }

        $dadosProspect = $model->read(null, null, "prospect", null, "codigo = {$codigoProspectFaturamento}");

        if (count($dadosProspect) < 1)
        {
            return $this->mensagemNotificacaoErrorPedido("Não foi possível faturar o pedido, prospect não encontrado", $gestorsession);
        }

        $dadosProspect = $dadosProspect[0];
        $configuracaoGestorModel = new configuracaoGestorModel();
        $dadosConfiguracao = $configuracaoGestorModel->getConfiguracaoGestor();

        if (count($dadosConfiguracao) < 1)
        {
            return $this->mensagemNotificacaoErrorPedido("Dados de configuração do sistema estão incompletos", $gestorsession);
        }

        $dadosConfiguracao = $dadosConfiguracao[0];
        $contaBancariaModel = new contaBancariaModel();
        $dadosContaBancaria = $contaBancariaModel->selecinaContaBancaria(null, null, null, null, "codigo > 0 and tipo_produto_faturamento = 1", null, null, 1);

        if (count($dadosContaBancaria) < 1)
        {
            return $this->mensagemNotificacaoErrorPedido("Não existe uma conta bancária configurada corretamente", $gestorsession);
        }

        $dadosContaBancaria = $dadosContaBancaria[0];

        try
        {
            $dadosProspectUpdate = [
                "nome_cliente" => $_POST["nome_clientePrpspect"],
                "nome_cliente_razao" => $_POST["nome_cliente_razaoPrpspect"],
                "cnpj_cpf" => $_POST["cnpj_cpfPrpspect"],
                "email" => $_POST["email"],
                "fone" => $_POST["fone"],
                "fax" => $_POST["fax"]
            ];
            $model->update("prospect", $dadosProspectUpdate, "codigo = {$codigoProspectFaturamento}");
        }
        catch (Exception $e)
        {
        }

        $arrayListaAplicativoCliente = [];
        $dadosCliente = $model->read(null, null, 'cliente', null, "codigo_cliente_web = {$codigoProspectFaturamento}");

        if (count($dadosCliente) < 1)
        {
            $dadosProspect['cnpj_cpf'] = ($_POST["cnpj_cpfPrpspect"] != $dadosProspect["cnpj_cpf"]) ? $_POST["cnpj_cpfPrpspect"] : $dadosProspect['cnpj_cpf'];
            $dadosProspect['email'] = ($_POST["email"] != $dadosProspect["email"]) ? $_POST["email"] : $dadosProspect['email'];

            $conversao = new conversaoHelper();
            $cnpjCpf = $conversao->soNumero($dadosProspect['cnpj_cpf']);
            $selectClienteExitente = " (cliente.email = '{$dadosProspect['email']}' OR LIMPA_CPF_CNPJ(cliente.cnpjCpf) = '{$cnpjCpf}') AND cliente.codigo <> 0 ";
            $resultadoSelecionarClienteExistente = $model->read(null, null, 'cliente', null, $selectClienteExitente);

            if (count($resultadoSelecionarClienteExistente) > 0)
            {
                $dadosCliente = $resultadoSelecionarClienteExistente;
                $resultadoSelecionarClienteExistente = $resultadoSelecionarClienteExistente[0];

                if ($resultadoSelecionarClienteExistente['ativo'] == true && $resultadoSelecionarClienteExistente['status'] == '1')
                {
                    $msg = "Existe um cliente ativo com os dados preenchidos";

                    if ($resultadoSelecionarClienteExistente['cnpjCpf'] == $_POST["cnpj_cpfPrpspect"])
                    {
                        $msg = "Existe um cliente ativo com o CNPJ/CPF preenchido";
                    }
                    elseif ($resultadoSelecionarClienteExistente['email'] == $_POST["email"])
                    {
                        $msg = "Existe um cliente ativo com o e-mail preenchido";
                    }

                    return $this->mensagemNotificacaoErrorPedido($msg, $gestorsession);
                }

                $cnpjCpfCliente = $conversao->soNumero($resultadoSelecionarClienteExistente['cnpjCpf']);

                if ($cnpjCpf != $cnpjCpfCliente && $resultadoSelecionarClienteExistente['email'] == $dadosProspect['email'])
                {
                    return $this->mensagemNotificacaoErrorPedido("Existe um cliente ativo com o e-mail preenchido", $gestorsession);
                }
                else if ($cnpjCpf == $cnpjCpfCliente)
                {
                    if ($resultadoSelecionarClienteExistente['email'] != $dadosProspect['email'])
                    {
                        $emailDaProposta = $dadosProspect['email'];
                        $verificaModel = new verificaModel();
                        $emailValido = $verificaModel->ValidaEmail($emailDaProposta);

                        if ($emailValido == false)
                        {
                            return $this->mensagemNotificacaoErrorPedido("E-mail do prospect é inválido, altere o e-mail no cadastro de prospect e fature o pedido novamente", $gestorsession);
                        }

                        $emailUnidadeExiste = $verificaModel->DadosVerifica("unidade", "email = '{$emailDaProposta}'");
                        $emailContabilidadeExiste = $verificaModel->DadosVerifica("contabilidade", "email = '{$emailDaProposta}'");

                        if ($emailUnidadeExiste == true || $emailContabilidadeExiste == true)
                        {
                            return $this->mensagemNotificacaoErrorPedido("E-mail do prospect já está vinculado a outro registro, por favor altere o e-mail no cadastro de prospect e fature o pedido novamente", $gestorsession);
                        }
                    }
                }
            }
            else
            {
                $clienteGestor = new clientesModel();
                $retorno = $clienteGestor->gerarClienteConfirmacaoPedidoModel($codigoProspectFaturamento, $codigoPedidoFaturamento, 1);

                if ($retorno['tipo'] == 'erro')
                {
                    $retorno["msg"] = ($retorno["campo"] == "cpfFuncionario") ? "O CPF/CNPJ do Prospect já está vinculado a um cliente" : $retorno["msg"];
                    return $this->mensagemNotificacaoErrorPedido($retorno["msg"], $gestorsession);
                }
                else
                {
                    $dadosCliente = $model->read(null, null, 'cliente', null, "codigo_cliente_web = {$codigoProspectFaturamento}");
                }
            }
        }
        else
        {
            $prospectGestor = new prospectGestorModel();
            $arrayListaAplicativoCliente = $prospectGestor->consultaProspectProdutosAplicativos(null, null, null, null, "p.codigo = {$codigoPedidoFaturamento}", null, null, null);
        }

        $dadosCliente = $dadosCliente[0];

        try
        {
            $dadosClienteUpdate = [
                "codigo_contaBancaria" => $dadosContaBancaria['codigo'],
                "dia_vencimento_boleto" => $dadosPedido['diaVencimentoMensalidade'],
                "nome" => $_POST["nome_clientePrpspect"],
                "razao" => $_POST["nome_cliente_razaoPrpspect"],
                "cnpjCpf" => $_POST["cnpj_cpfPrpspect"],
                "inscricaoMunicipal" => $_POST["inscricao_mulPrpspect"],
                "inscricaoEstadual" => $_POST["inscricao_estadualPrpspect"],
                "codigo_ramoAtividade" => $_POST["codigo_ramoAtividade"],
                "cep" => $_POST["cepPrpspect"],
                "endereco" => $_POST["enderecoPrpspect"],
                "numeroEndereco" => $_POST["numeroPrpspect"],
                "bairro" => $_POST["bairroPrpspect"],
                "observacao" => $_POST["observacao"],
                "cidade_codigo" => $_POST["cidade_codigo"],
                "fone" => $_POST["fone"],
                "fax" => $_POST["fax"],
                "email" => $_POST["email"]
            ];
            $dadosResponsavelUpdate = [
                "nome" => $_POST["nome_responsavelResp"],
                "cpf" => $_POST["cpf_responsavelResp"],
                "rg" => $_POST["rg_responsavelResp"],
                "ssp" => $_POST["orgao_exped_responsavelResp"],
                "fone" => $_POST["fone_responsavelResp"],
                "celular" => $_POST["celular_responsavelResp"],
                "email" => $_POST["email_responsavelResp"],
                "cep" => $_POST["cep_responsavelResp"],
                "bairro" => $_POST["bairro_responsavelResp"],
                "endereco" => $_POST["endereco_responsavelResp"],
                "codigo_cidade" => $_POST["cidadeGestorRespP"]
            ];

            $model->update("cliente", $dadosClienteUpdate, "codigo = " . $dadosCliente["codigo"]);
            $model->update("responsavelCliente", $dadosResponsavelUpdate, "codigo_cliente = " . $dadosCliente["codigo"]);
        }
        catch (PDOException $e)
        {
        }

        $dadosControleFinanceiroMatrizRevendaVinculada = [];
        $whereUnidadeVinculada = "codigo = " . $dadosCliente['representante_codigo'];
        $unidadeModel = new unidadeModel();
        $retornoUnidadeVinculada = $unidadeModel->consultaRevendaVinculadaMatriz($whereUnidadeVinculada);

        if ($retornoUnidadeVinculada["revendaVinculadaMatriz"] == "s" || $retornoUnidadeVinculada["codigo"] == 1)
        {
            $wherePlanoPagamento = "planoPagamentoPersonalizado.codigo_pedido = {$codigoPedidoFaturamento}";
            $planoPagamentoModel = new planoPagamentoPersonalizadoModel();
            $resultadoPlanoPagamento = $planoPagamentoModel->getPlanoPagamentoPersonalizado(null, null, null, null, $wherePlanoPagamento, null, null, null);

            if (count($resultadoPlanoPagamento))
            {
                foreach ($resultadoPlanoPagamento as $planoPagamento)
                {
                    if ($planoPagamento['valor'] <= 0)
                    {
                        continue;
                    }

                    if (strtotime($planoPagamento['data_vencimento']) <= strtotime(date("Y-m-d 23:59:59")))
                    {
                        // +5 dias a o vencimento
                        $planoPagamento['data_vencimento'] = date("Y-m-d 00:00:00", strtotime("+5days", strtotime(date("Y-m-d"))));
                    }

                    array_push($dadosControleFinanceiroMatrizRevendaVinculada, [
                        "tipo" => 1,
                        "origem" => 4,
                        "codigo_funcionario_logado" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
                        "codigo_cliente" => $dadosCliente['codigo'],
                        "tipoPessoa" => 1, // Nesse caso o tipo de pessoa será 1, pois está se tratando de cliente
                        "CodigoPessoa" => $dadosCliente['codigo'],
                        "url_boleto" => "",
                        "nossoNumero" => "",
                        "codigo_despesaReceita" => $dadosConfiguracao['codigo_despesaReceitaFaturamentoEnterprise'],
                        "codigo_contaBancaria" => $dadosContaBancaria['codigo'],
                        'codigo_formaPagamento' => $planoPagamento['codigo_forma_pagamento'],
                        "numeroDocumento" => "",
                        "historico" => "Lançamento automático faturamento pedido SCE Enterprise",
                        'valorRestante' => $planoPagamento['valor'],
                        "valorPago" => 0,
                        'valor' => $planoPagamento['valor'],
                        'emissao' => date('Y-m-d'),
                        'vencimento' => $planoPagamento['data_vencimento']
                    ]);
                }
            }
        }

        $modelTranzactionOperacao = new Model();
        $modelTranzactionOperacao->Db->beginTransaction();

        try
        {
            if (!empty($dadosControleFinanceiroMatrizRevendaVinculada))
            {
                foreach ($dadosControleFinanceiroMatrizRevendaVinculada as $financeiroContaMatriz)
                {
                    $modelTranzactionOperacao->insert("controleFinanceiro", $financeiroContaMatriz);
                }
            }

            if (!empty($arrayListaAplicativoCliente))
            {
                foreach ($arrayListaAplicativoCliente as $aplicativoCliente)
                {
                    $arrayAplicativoInsert = [
                        "codigo_aplicativo" => $aplicativoCliente['codigoAplicativo'],
                        "codigo_cliente" => $dadosCliente["codigo"],
                        "quantidade_maquinas" => $aplicativoCliente['quantidadeMaquinas'],
                        "valor_adesao" => $aplicativoCliente['totalAdesao'],
                        "valor_mensalidade" => $aplicativoCliente['mensalidadePedido'],
                        "dia_vencimento" => !empty($dadosPedido['diaVencimentoMensalidade']) ? $this->selecionarDiaDeVencimentoDooleto($dadosPedido['diaVencimentoMensalidade']) : $this->selecionarDiaDeVencimentoDooleto('3'),
                        "dia_vencimento_boleto" => $aplicativoCliente['dia_vencimento'],
                        "numeroPedido" => $aplicativoCliente['codigoPedido'],
                        "quantidadeLicencaLiberacao" => $aplicativoCliente['quantidadeMaquinas'],
                        "data_cad" => date("Y-m-d H:i:s"),
                    ];

                    $modelTranzactionOperacao->insert("clienteAplicativo", $arrayAplicativoInsert);
                }
            }

            $dadosClienteUpdate = [
                "status" => 1,
                "ativo" => true
            ];
            $dadosProspectUpdate = [
                "codigo_status" => 10
            ];
            $dadosPedidoUpdate = [
                "status" => 9,
                "codigo_status" => 10,
                "geracaoCadastroCliente" => date("Y-m-d H:i:s")
            ];

            $modelTranzactionOperacao->update("cliente", $dadosClienteUpdate, "codigo = " . $dadosCliente["codigo"]);
            $modelTranzactionOperacao->update("prospect", $dadosProspectUpdate, "codigo = {$codigoProspectFaturamento}");
            $modelTranzactionOperacao->update("pedido", $dadosPedidoUpdate, "codigo = {$codigoPedidoFaturamento}");
            $modelTranzactionOperacao->Db->commit();

            $db = new eventosProspectModel();
            $db->insert(null, [
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                "codigo_usuario" => $_SESSION['userData']['codigo'],
                "codigo_prospect" => $codigoProspectFaturamento,
                "codigo_pedido" => $codigoPedidoFaturamento,
                "titulo" => "Pedido Faturado",
                "descricao" => "Pedido SCE Enterprise faturado",
                "codigo_status" => 10,
                "data_prevista" => '',
                "tipo_evento" => 1,
                "status" => 1
            ]);

            $urlDefault = sprintf("/Gestor/pedidos/index/%s/125", date("Y"));
            echo $gestorsession->toastSucesso('', "Pedido faturado com sucesso")->redirect($urlDefault)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('', "Erro ao faturar o pedido")->redirect($urlDefault)->toastShow();
        }
    }

    // Ricardo Batista
    // 30/04/2020
    // migração do cliente para a plataforma de vendas
    public function plataformaDeVendas()
    {
        $gestorsession = new GestorSession();
        $location = $_SERVER['HTTP_REFERER'];

        if ($this->VerificaActionGestor(6) == false)
        {
            echo $gestorsession->toastAlerta('Alerta', 'Você não tem permissão para criar uma plataforma de vendas!', 8000)->redirect($location)->toastShow();
            exit;
        }

        try
        {
            $cliente = $this->getParam('codigo');
            $getCliente = new clienteModel();
            $whereCliente = "cliente.codigo = {$cliente}";
            $resultado = $getCliente->getConsultaCliente(null, null, null, null, $whereCliente, null, null, null);

            if (count($resultado) < 1)
            {
                echo $gestorsession->toastSucesso('Sucesso', 'O cliente informado não existe!')->redirect($location)->toastShow();
            }

            $senha = $resultado[0]['nome'][0] . rand(111111, 999999);
            $dadosApiEasyren = [
                'Nome' => $resultado[0]['nome'],
                'Razao' => ($resultado[0]['razao'] == true) ? $resultado[0]['razao'] : $resultado[0]['nome'],
                'PFJ' => ($resultado[0]['tipo_pessoa'] == 1 ? 'J' : 'F'),
                'CPF' => $resultado[0]['cnpjCpf'],
                'Telefone' => ($resultado[0]['fone'] != '' ? $resultado[0]['fone'] : '(00) 0000-0000'),
                'Logradouro' => ($resultado[0]['endereco'] != '' ? $resultado[0]['endereco'] : 'Não informado'),
                'Numero' => ($resultado[0]['numeroEndereco'] != '' ? $resultado[0]['endereco'] : 'S/N'),
                'IDClienteGestorWeb' => $resultado[0]['codigo'],
                'CEP' => ($resultado[0]['cep'] != '' ? $resultado[0]['cep'] : '99.999-999'),
                'Email' => $resultado[0]['email'],
                'CRT' => '1',
                'LojaMatriz' => 'S',
                'SenhaAcesso' => $senha,
                "DescricaoCidade" => $resultado[0]['nomeCidade'],
                "SiglaUF" => $resultado[0]['siglaUf'],
                "clienteContador" => 0,
                "ConexaoBanco" => model::configuracao()['configBancosEasyRen']['bancoPadraoEasyRenClienteHibrido'],
            ];

            $contasReceber = new contasReceberGestorModel();
            $resultadoCadastro = $contasReceber->cadastrarNovaLojaEasyren($dadosApiEasyren);
            $model = new Model();

            if ($resultadoCadastro == true)
            {
                $model->update('cliente', [
                    'dataMigracaoPlataformaHibrida' => date('Y-m-d H:i:s'),
                    'senhaInicialEasyren' => $senha,
                ], $whereCliente);

                ///////////////////////////////////////////////////////////////////////////////////////
                $historicoObservacao = new historicoObservacaoClienteModel();
                $titulo = "Plataforma de vendas / MD-e online";
                $msg = "Plataforma de vendas gerada com sucesso para o cliente informado";
                $arrayDadosInsertCli = [
                    "codigoCliente" => $cliente,
                    "nomeUsuario" => $_SESSION['dataEntidade'][0]['nome'],
                    "titulo" => $titulo,
                    "codigoAplicativo" => 1046,
                    "codigoAplicativoAlterado" => 0,
                    "observacao" => $msg,
                    "dataCad" => date('Y-m-d H:i'),
                ];
                $historicoObservacao->insert(null, $arrayDadosInsertCli);
                ///////////////////////////////////////////////////////////////////////////////////////

                echo $gestorsession->toastSucesso('Sucesso', 'Plataforma de vendas gerada com sucesso para o cliente informado')->redirect($location)->toastShow();
                exit;
            }
            else
            {
                $contasReceber->ApresentaErroApiEasyRen();

                echo $gestorsession->toastErro('erro', 'Não foi possível gerar a Plataforma de vendas para o cliente informado, tente novamente mais tarde')->redirect($location)->toastShow();
                exit;
            }
        }
        catch (\Exception $e)
        {
            echo $gestorsession->toastErro('erro', 'Erro, Não foi possível gerar uma loja para o cliente informado')->redirect($location)->toastShow();
        }
    }

    private function acessoRelatorios($param)
    {
        if ($this->VerificaActionGestor($param) == false)
        {
            $gestorsession = new GestorSession();
            $uri = "/Gestor/inicio/index/" . date('Y') . "/134";
            $gestorsession->toastAlerta("erro", "Você não tem acesso a esse recurso")->location($uri)->toastShow();
        };
    }

    public function relatorios()
    {
        $data['listAno'] = $this->listarAnoCliente();
        $data['listaAplicativo'] = $this->listaAplicativosFiltro(true);
        $this->view('Gestor/clientes/relatorios/relatorios', $data);
    }

    public function relatorioLocalidade()
    {
        $this->acessoRelatorios(8);
        $filtroClientes = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = " cliente.codigo > 0 and unidade.codigo > 0 ";
        $groupBy = " ORDER BY siglaEstado , nomeCidade, cliente.bairro";

        if ($filtroClientes['estado'] != '')
        {
            $where .= " AND uf.sigla = '" . $filtroClientes['estado'] . "'";
            
        }

        if ($filtroClientes['cidade'] != '')
        {
            $where .= " AND cliente.cidade_codigo = " . $filtroClientes['cidade'];
            
        }

        if ($filtroClientes['clienteAtivo'] == 1)
        {
            $where .= " AND cliente.status = 1 ";
        }
        elseif ($filtroClientes['clienteAtivo'] == 0)
        {
            $where .= " AND cliente.status = 0 ";
        }

        if ($filtroClientes['clienteEasyRen'] != '')
        {
            if ($filtroClientes['clienteEasyRen'] == 1)
            {
                $where .= " AND cliente.clienteEasyRen = 1";
            }

            if ($filtroClientes['clienteEasyRen'] != 1)
            {
                $where .= " AND cliente.clienteEasyRen != 1";
            }
        }

        if ($filtroClientes["revenda"] > 0)
        {
            $where .= " AND unidade.codigo = {$filtroClientes['revenda']}";
        }

        if ($filtroClientes["consultor"] > 0)
        {
            $where .= " AND funcionario.codigo = {$filtroClientes['consultor']}";
        }

        if (isset($filtroClientes["consultor"]) && !isset($filtroClientes["clientes_sem_consultor"]))
        {
            $where .= " AND cliente.codigoConsultorVenda IS NOT NUll ";
        }

        if (isset($filtroClientes["agrupamento_revenda"]))
        {
            $groupBy = " GROUP BY unidade.codigo, cliente.codigo";
        }

        $contaBancaria = intval($filtroClientes['conta_bancaria']);

        if ($contaBancaria == 0)
        {
            $where .= " AND cliente.codigo_contaBancaria is null ";
        }
        elseif ($contaBancaria > 0)
        {
            $where .= " AND cliente.codigo_contaBancaria in({$contaBancaria}) ";
        }

        $clientes = new clientesModel();
        $dados["listarclientes"] = $clientes->getRelatoriosClientes(null, null, null, null, $where, $groupBy);
        
        $this->view('Gestor/clientes/relatorios/relatorioLocalidade', $dados);
    }

    public function getEstados()
    {
        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, ["sigla codigo" => "", "nome" => ""], null, null, null, null, null, null);
        echo json_encode($listaEstado);
    }

    public function getCidades()
    {
        $clientes = new clientesModel();
        $uf = $this->GetParam('sigla');
        $cidadeModel = new cidadeModel();
        $listacidade = $clientes->getCidades(null, ["c.codigo codigo" => "", "c.nome nome" => ""], null, null, "uf.sigla = '" . $uf . "'", null, null, null);
        echo json_encode($listacidade);
    }

    public function relatorioClienteMigracaoEasyRen()
    {
        $filtroCliente = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "cliente.codigo > 0 and cliente.status = 1 and cliente.ativo = true";

        if ($filtroCliente['estado'] != '')
        {
            $where .= " and uf.sigla = '{$filtroCliente['estado']}' ";
        }

        if ($filtroCliente['cidade'] != '')
        {
            $where .= " and cid.codigo = " . $filtroCliente['cidade'];
        }

        if ($filtroCliente['dataInicial'] != '' && $filtroCliente['dataFinal'] != '')
        {
            $dataInicial = conversaoHelper::convDataAmericano($filtroCliente['dataInicial']);
            $dataFinal = conversaoHelper::convDataAmericano($filtroCliente['dataFinal']);

            $where .= " and date(cliente.dataMigracao) between '{$dataInicial}' and '{$dataFinal}'";
        }

        $where .= " and date(dataMigracao) is not null and clienteEasyRen = 1";

        $clientes = new clientesModel();
        $dados['resultadoCliente'] = $clientes->relatorioClienteMigracaoEasyRen($where);

        $this->view('Gestor/clientes/relatorios/relatorioLocalidadeMigracao', $dados);
    }

    public function relatorioClienteProdutos()
    {
        $this->acessoRelatorios(9);
        $filtroCliente = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = " cliente.codigo > 0 ";

        if ($filtroCliente['estado'] != '' && $filtroCliente['cidade'] != '')
        {
            $where .= " AND cliente.cidade_codigo = {$filtroCliente['cidade']}";
        }

        if ($filtroCliente['clienteAtivo'] == 1)
        {
            $where .= " AND cliente.status = 1 ";
        }
        elseif ($filtroCliente['clienteAtivo'] == 0)
        {
            $where .= " AND cliente.status = 0 ";
        }

        if ($filtroCliente['revenda'] != '')
        {
            $where .= " AND cliente.representante_codigo = {$filtroCliente['revenda']}";
        }

        if ($filtroCliente['dataInicial'] != "")
        {
            $dataInicial = conversaoHelper::convDataAmericano($filtroCliente['dataInicial']);
            $where .= " AND date(cliente.data_cad) >= '{$dataInicial}' ";
        }

        if ($filtroCliente['dataFinal'] != "")
        {
            $dataFinal = conversaoHelper::convDataAmericano($filtroCliente['dataFinal']);
            $where .= " AND date(cliente.data_cad) <= '{$dataFinal}' ";
        }

        if (!empty($filtroCliente['aplicativo']))
        {
            $listaApp = implode(",", $filtroCliente["aplicativo"]);
            $where .= " AND clienteAplicativo.codigo_aplicativo in({$listaApp}) ";
        }

        if (isset($filtroCliente['aplicativo_excluir']))
        {
            $where .= " AND (select count(1) from clienteAplicativo where codigo_cliente = cliente.codigo and codigo_aplicativo in({$filtroCliente['aplicativo_excluir']})) < 1 ";
        }

        if ($filtroCliente["diaInicial"] > 0)
        {
            $where .= " AND cliente.dia_vencimento_boleto >= " . intval($filtroCliente["diaInicial"]);
        }

        if ($filtroCliente["diaFinal"] > 0)
        {
            $where .= " AND cliente.dia_vencimento_boleto <= " . intval($filtroCliente["diaFinal"]);
        }

        if ($filtroCliente["mensalidade"] == 1)
        {
            $where .= " AND (select sum(valor_mensalidade) from clienteAplicativo where clienteAplicativo.codigo_cliente = cliente.codigo) = 0 ";
            $where .= " AND cliente.representante_codigo > 0 and clienteAplicativo.valor_mensalidade = 0 ";
        }
        elseif ($filtroCliente["mensalidade"] == 2)
        {
            $where .= " AND (select sum(valor_mensalidade) from clienteAplicativo where clienteAplicativo.codigo_cliente = cliente.codigo) > 0 ";
            $where .= " AND cliente.representante_codigo > 0 and clienteAplicativo.valor_mensalidade > 0 ";
        }

        $clientes = new clientesModel();
        $dadosResultadoCliente = $clientes->getRelatorioCliente($where);

        $dados['resultadoCliente'] = $dadosResultadoCliente;
        $dados['aplicativo'] = $filtroCliente['aplicativo'];

        $this->view('Gestor/clientes/relatorios/relatorioClienteProduto', $dados);
    }

    public function adicionarAnexo()
    {
        set_time_limit(0);

        $gestorsession = new GestorSession();

        try
        {
            $bucket = model::configuracao();
            $url = $_SERVER['HTTP_REFERER'];
            $nomeArquivo = date(ymdhis) . rand(0, 999) . $_FILES['file']['name'];

            $aws = new awsHelper();
            $aws->setNomeArquivo($nomeArquivo);
            $aws->setNomeBucket($bucket['bucketAction']['bucketPastaGestaoProjeto']);
            $aws->setFile($_FILES['file']['tmp_name']);
            $aws->setVisibilidade('public-read');
            $resultado = $aws->subir();

            $dadosArr = [
                "codigoCliente" => $this->GetParam('codigoCliente'),
                "data" => date('Y-m-d'),
                "arquivo" => $nomeArquivo,
                "nomeArquivoOriginal" => $_FILES['file']['name'],
            ];

            $anexos = new anexoClienteGestorModel();
            $anexos->insert(null, $dadosArr);

            echo $gestorsession->toastSucesso('Sucesso', "Upload realizado com sucesso!")->redirect($url)->toastShow();
        }
        catch (\Exception $e)
        {
            echo $gestorsession->toastSucesso('Sucesso', "Não foi possível realizar o upload, tente novamente!")->redirect($url)->toastShow();
        }
    }

    public function listarDivergenciaMensalidades()
    {
        $this->acessoRelatorios(10);

        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "ativo = true and status = 1 and cliente.clienteEasyRen = 1";
        $haven = null;

        if ($filtro['cliente'] == 'todos')
        {
            $where .= " and codigo > 0";
        }
        else
        {
            $where .= " and codigo = {$filtro['cliente']}";
        }

        if ($filtro['tipo'] == 'naoDiverg')
        {
            $haven = ' having (dtqMesCad = qtdMensalidade) ';
        }
        elseif ($filtro['tipo'] == 'simDiverg')
        {
            $haven = ' having (dtqMesCad != qtdMensalidade) ';
        }

        $listarClientes = new clientesModel();

        $dados['getClientelistar'] = $listarClientes->getClienteDivergente(null, [
            'cliente.codigo' => '',
            'cliente.nome' => '',
            'date(cliente.data_cad) cadastro' => '',
            'date(now()) mesRecorrente' => '',
            'TIMESTAMPDIFF( MONTH, date(cliente.data_cad),  date(now()) ) dtqMesCad' => '',
            '(select count(*) from controleFinanceiro where codigo_cliente = cliente.codigo and tipo = 1 and origem = 5) as qtdMensalidade' => '',
        ], null, null, $where, $haven);

        $this->view('Gestor/clientes/relatorios/filtrarClienteDivergente', $dados);
    }

    public function listaMotivoDeCancelamento()
    {
        $motivoCancelamento = new motivoCancelamentoModel();
        $resultado = $motivoCancelamento->getMotivo(null, ['codigo' => '', 'descricao as nome' => '']);
        echo json_encode($resultado);
    }

    public function relatorioMotivoCancelamento()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $ano = $filtro['motivoCancelamentoAno'];
        $motivo = $filtro['motivoCancelamento'];
        $where = "hmc.codigo > 0";

        if ($motivo != '' && $motivo != 'todos')
        {
            $where .= " and mc.codigo = {$motivo}";
        }

        if ($ano > 0)
        {
            $where .= " and year(hmc.dataCancelamento) = {$ano}";
        }

        $motivoCancelamento = new motivoCancelamentoModel();

        $resultado = $motivoCancelamento->getMotivoHitorio($where);

        // Montando a tabela para apresentação na tabela
        $motivoCancelardo = array_column($resultado, 'mcDescricao');

        $meses = [];
        $motivo = [];

        foreach ($resultado as $keyM => $valorM)
        {
            $totais_meses = $valorM['hmcDataCancelamento'];

            if (!isset($motivo[$motivoCancelardo[$keyM]][$totais_meses]))
            {
                $motivo[$motivoCancelardo[$keyM]][$totais_meses] = 0;
            }

            $motivo[$motivoCancelardo[$keyM]][$totais_meses] += 1;

            $meses[] = $valorM['hmcDataCancelamento'];
        }

        $meses = array_unique($meses);
        sort($meses);

        $nomesmeses = [1 => 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro',];

        $dados['mesesCabecalho'] = $nomesmeses;
        $dados['mesesCabecalhoDoBancoDados'] = $meses;
        $dados['motivo'] = $motivo;

        $this->view('Gestor/clientes/relatorios/relatorioMotivoCancelamento', $dados);
    }

    public function graficoDesempenhoDados()
    {
        try
        {
            $filtroCliente = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

            $anoList = new clientesModel();

            $colunas = [
                "year(cliente.data_cad) periodo" => "",
                "count(cliente.codigo) porAno" => "",
            ];
            $inner = null;
            $where = "cliente.codigo > 0 and cliente.status = 1 and cliente.ativo = true";
            $group = "group by year(cliente.data_cad)";
            $limit = null;
            $orderBy = null;
            $tituloG = "Por quantidade de cliente";

            if ($filtroCliente['tipoPeriodo'] == 'anual')
            {
                if (isset($filtroCliente['anoCliente']) && ($filtroCliente['anoCliente'] != '-1' && $filtroCliente['anoCliente'] != 'ultimosAnos'))
                {
                    $yearAno = $filtroCliente['anoCliente'];
                    $where .= " and year(cliente.data_cad) = {$yearAno}";
                }

                if (isset($filtroCliente['anoCliente']) && $filtroCliente['anoCliente'] == 'ultimosAnos')
                {
                    $orderBy = "year(cliente.data_cad) desc";
                    $limit = 2;
                }

                $group = "group by year(cliente.data_cad)";
                $colunas["year(cliente.data_cad) periodo"] = "";
            }

            if ($filtroCliente['tipoPeriodo'] == 'mensal')
            {
                $colunas["month(cliente.data_cad) periodo"] = "";
                $yearAno = $filtroCliente['anoCliente'];
                $where .= " and year(cliente.data_cad) = {$yearAno}";
                $group = "group by month(cliente.data_cad)";
            }


            if (isset($filtroCliente['tipoAgrupamento']) && $filtroCliente['tipoAgrupamento'] == 'qtdCli')
            {
                $colunas["count(cliente.codigo) porAno"] = "";
            }

            if (isset($filtroCliente['tipoAgrupamento']) && $filtroCliente['tipoAgrupamento'] == 'valMens')
            {
                $tituloG = "Por valor de mensalidade";
                $colunas["sum(vcft.valor_mensalidade) porAno"] = "";
                $inner = "inner join clienteAplicativo vcft on cliente.codigo = vcft.codigo_cliente";
            }

            if (isset($filtroCliente['cidade']) && $filtroCliente['cidade'] != '-1')
            {
                $cidadeCod = $filtroCliente['cidade'];
                $where .= " and cliente.cidade_codigo = {$cidadeCod}";
            }

            if (isset($filtroCliente['revenda']) && $filtroCliente['revenda'] != '-1')
            {
                $revenda = $filtroCliente['revenda'];
                $where .= " and cliente.representante_codigo = {$revenda}";
            }

            $result = $anoList->getCliente(
                null,
                $colunas,
                null,
                $inner,
                $where,
                $group,
                $orderBy,
                $limit
            );
            $result = $result;

            if ($filtroCliente['tipoPeriodo'] == 'mensal')
            {
                $helper = new conversaoHelper();
                foreach ($result as $key => $valueMes)
                {
                    $result[$key] = [
                        'periodo' => $helper->retornarMesExtenso($valueMes['periodo']),
                        'porAno' => $valueMes['porAno']
                    ];
                }
            }

            $retornoDados = [
                "titulo" => $tituloG,
                "dados" => $result
            ];
            echo json_encode($retornoDados);
        }
        catch (Exception $e)
        {
            echo json_encode($e);
        }
    }

    public function graficoDesempenho()
    {
        $this->acessoRelatorios(7);

        $this->view('Gestor/clientes/relatorios/graficoDesempenho');
    }

    public function selecionarAnual()
    {
        $result = $this->listarAnoCliente();
        echo json_encode($result);
    }

    public function selecionarMensal()
    {
        $result = $this->listarAnoCliente("");
        echo json_encode($result);
    }

    private function listarAnoCliente($param = "todos", $limit = null)
    {
        $ano = [];
        $result = [];
        $anoList = new clientesModel();
        try
        {
            if ($limit != 0)
            {
                $limit = 2;
            }

            if ($param == 'todos')
            {
                $ano[] = [
                    "codigo" => '-1',
                    "nome" => 'Todos',
                ];

                $ano[] = [
                    "codigo" => 'ultimosAnos',
                    "nome" => 'Somente Últimos dois anos',
                ];
            }

            $result = $anoList->getCliente(
                null,
                [
                    "year(data_cad) codigo" => "",
                    "year(data_cad) nome" => ""
                ],
                null,
                null,
                "codigo > 0 and status != 2 and ativo = true",
                "group by year(data_cad)",
                "year(data_cad) desc",
                $limit
            );

            foreach ($result as $value)
            {
                $ano[] = [
                    "codigo" => $value['codigo'],
                    "nome" => $value['nome'],
                ];
            }

            return $ano;
        }
        catch (Exception $e)
        {
            return [];
        }
    }

    public function ClienteEmpreProcessoMigracao($codigoCliente)
    {
        $clienteModel = new clienteModel();
        $resultado = $clienteModel->consultaCliente(null, null, null, null, " codigo = {$codigoCliente} ");

        if ($resultado[0]['clienteEasyRen'] == 1 && $resultado[0]["statusMigracao"] == 1)
        {
            if ($this->VerificaActionGestor(18) == false)
            {
                $gestorsession = new GestorSession();
                echo $gestorsession->toastErro('Atenção', "Você não tem permissão de editar um cliente onde o status de migração foi iniciado e não foi concluído", 4000)->camposErros([])->toastShow();
                exit;
            }
        }
    }

    public function marcarClienteUsaFPrint()
    {
        $codigoCliente = $_POST["codigoParametro"]["cliente_id"];
        $dadosAlteracao["fprint"] = $_POST["codigoParametro"]["fprint"];
        $retorno = [];

        try
        {
            $clienteModel = new clienteModel();
            $clienteModel->update("cliente", $dadosAlteracao, " codigo = {$codigoCliente} ");

            $retorno = [
                "status" => true,
                "code" => 200,
                "msg" => "Parâmetro habilitado com sucesso para o cliente",
            ];
        }
        catch (\Exception $e)
        {
            $retorno = [
                "status" => false,
                "code" => 401,
                "msg" => "Falha ao tentar habilitar parâmetro",
            ];
        }

        echo json_encode($retorno);
    }

    public function relatorioClienteFPrint()
    {
        $this->acessoRelatorios(21);

        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = "cliente.codigo > 0 AND cliente.clienteEasyRen != 1 ";

        if ($filtro['cidade'] != '')
        {
            $where .= " AND cliente.cidade_codigo = {$filtro['cidade']} ";
        }

        if ($filtro['estado'] != '')
        {
            $where .= " AND uf.sigla = '{$filtro['estado']}' ";
        }

        if ($filtro['fprint'] != '')
        {
            $where .= " AND cliente.fprint = '{$filtro['fprint']}' ";
        }

        if ($filtro['clienteAtivo'] == 1)
        {
            $where .= " AND cliente.status = 1 ";
        }
        elseif ($filtro['clienteAtivo'] == 0)
        {
            $where .= " AND cliente.status = 0 ";
        }

        if ($filtro['revenda'] != '')
        {
            $where .= " AND unidade.codigo = {$filtro['revenda']} ";
        }

        $clienteModel = new clientesModel();
        $dados['clientes'] = $clienteModel->ClienteComFuncaoFPrint($where);

        $this->view('Gestor/clientes/relatorios/relatorioClienteFPrint', $dados);
    }

    public function relatorioClientePorCidade()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = "cliente.codigo > 0 AND cliente.ativo = 1";
        $agrupamento = "cidade.codigo";

        if (!empty($filtro["estado"]))
        {
            $where .= " AND uf.sigla = '{$filtro[estado]}' ";
        }

        if (!empty($filtro["cidade"]) && $filtro["cidade"] > 0)
        {
            $where .= " AND cidade.codigo = {$filtro['cidade']} ";
        }

        if (!empty($filtro["tipoCliente"]))
        {
            if ($filtro["tipoCliente"] == 1)
            {
                $where .= " AND cliente.clienteEasyRen = 1 ";
            }
            else if ($filtro["tipoCliente"] == 2)
            {
                $where .= " AND cliente.clienteEasyRen = 0 ";
            }
        }

        $clienteModel = new clientesModel();
        $dados['clientes'] = $clienteModel->consultaListaClientePorCidade($where, $agrupamento);

        $this->view('Gestor/clientes/relatorios/relatorioClientePorCidade', $dados);
    }

    public function relatorioClienteRevendaPorEstado()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = "estado.codigo > 0";
        $whereCliente = "cliente.codigo > 0 AND cliente.ativo = 1";

        if (!empty($filtro["estado"]))
        {
            $where .= " AND estado.sigla = '{$filtro[estado]}' ";
        }

        if (!empty($filtro["tipoCliente"]))
        {
            if ($filtro["tipoCliente"] == 1)
            {
                $whereCliente .= " AND cliente.clienteEasyRen = 1 ";
            }
            else if ($filtro["tipoCliente"] == 2)
            {
                $whereCliente .= " AND cliente.clienteEasyRen = 0 ";
            }
        }

        $clienteModel = new clientesModel();
        $dados['clientes'] = $clienteModel->consultaClienteRevendaPorEstado($where, $whereCliente);

        $this->view('Gestor/clientes/relatorios/relatorioClienteUnidadePorEstado', $dados);
    }

    public function ListaConsultor()
    {
        $param = $this->GetParam();
        $funcionarioGestorModel = new funcionarioGestorModel();
        $lista = $funcionarioGestorModel->listaConsultor($param);

        echo json_encode($lista);
    }

    public function ListaConsultorVendaRelatorio()
    {
        $cargo = $this->GetParam("cargo");

        if ($cargo < 1)
        {
            $cargo = 5;
        }

        $arrCampoPesquisa = [
            1 => "codigoConsultorTecnico",
            2 => "codigoGerenteComercial",
            5 => "codigoConsultorVenda",
        ];

        $where = " funcionario.codigo_unidade = 1 AND funcionario.status = 1 AND funcionario.revenda = 'nao' AND funcionario.codigo_cargo = {$cargo} ";
        $join = "INNER JOIN cliente ON cliente.{$arrCampoPesquisa[$cargo]} = funcionario.codigo";

        $funcionarioModel = new funcionarioModel();
        $lista = $funcionarioModel->getFuncionario(null, ["funcionario.nome" => "", "funcionario.codigo" => ""], null, $join, $where, " GROUP BY funcionario.codigo ORDER BY funcionario.nome, funcionario.codigo DESC ");

        echo json_encode($lista);
    }

    public function VincularConsultorCliente()
    {
        $notificacao = new GestorSession();
        $clienteModel = new clientesModel();

        $url = $_SERVER["HTTP_REFERER"];
        $dados = $_POST["codigoParametro"];
        $cliente = $dados["cliente"];

        try
        {
            $clienteModel->AtualizaFuncionarioVinculado("codigoGerenteComercial", $dados["gerente"], $cliente);
            $clienteModel->AtualizaFuncionarioVinculado("codigoConsultorVenda", $dados["consultor"], $cliente);
            $clienteModel->AtualizaFuncionarioVinculado("codigoConsultorTecnico", $dados["tecnico"], $cliente);

            echo $notificacao->toastSucesso('Sucesso', "Consultor de venda vinculado com sucesso")->redirect($url)->toastShow();
        }
        catch (\Exception $e)
        {
            echo $notificacao->toastErro('Atenção', "Não foi possível vincular o consultor ao cliente selecionado", 4000)->toastShow();
        }
    }

    public function NomeConsultor($nome, $palavras = 2)
    {
        $nn = "";
        $n = explode(" ", $nome);

        foreach ($n as $k => $nm)
        {
            if ($k == $palavras)
            {
                break;
            }

            $nn .= " {$nm}";
        }

        return $nn;
    }

    public function ReenviarEmailSeAssinatura()
    {
        $notificacao = new GestorSession();
        $model = new Model();
        $contratoDigital = new contratoDigitalHelper();

        $emailCliente = $_POST['email'];
        $chaveCliente = $_POST['chaveClienteD4sign'];
        $chaveDocumen = $_POST['chaveDocumentoD4sign'];

        if (empty($emailCliente) || empty($chaveCliente) || empty($chaveDocumen))
        {
            echo $notificacao->toastErro(
                'Atenção',
                "Campo informado não pode está vazio",
                8000
            )->toastShow();
            exit;
        }

        $where = "chave_contrato_documento = '{$chaveDocumen}' AND
                  key_signer_d4sign_cliente = '{$chaveCliente}' ";
        $response = $model->read(
            null,
            ['' => '', '' => ''],
            'assinaturaDigitalCliente',
            null,
            $where
        );

        if (count($response) < 1)
        {
            echo $notificacao->toastErro(
                'Atenção',
                "Não existe contrato digital para o cliente informado",
                8000
            )->toastShow();
            exit;
        }
        try
        {
            if ($response[0]['email_signer_d4sign_cliente'] != $emailCliente)
            {
                $dadosMudarEmail = [
                    "email-before" => $response[0]['email_signer_d4sign_cliente'],
                    "email-after" => $emailCliente,
                    "key-signer" => $chaveCliente,
                ];
                $contratoDigital->alterarSignatario("/documents/{$chaveDocumen}/changeemail", $dadosMudarEmail);

                $model->update(
                    'assinaturaDigitalCliente',
                    ['email_signer_d4sign_cliente' => $emailCliente],
                    $where
                );
            }
            else
            {
                $dadosReenviarDoc = [
                    "email" => $emailCliente,
                    "key_signer" => $chaveCliente,
                ];
                $contratoDigital->alterarSignatario("/documents/{$chaveDocumen}/resend", $dadosReenviarDoc);
            }
            echo $notificacao->toastSucesso(
                'Sucesso',
                "Contrato digital reenviado com sucesso para o email informado"
            )->redirect($_SERVER['HTTP_REFERER'])->toastShow();
        }
        catch (\Exception $e)
        {
            echo $notificacao->toastErro(
                'Atenção',
                "Não foi possível reenviar o email de assinatura para o cliente informado, por favor tente novamente",
                8000
            )->toastShow();
        }
    }

    public function retornarLinkDeAssinatura()
    {
        $documento = $this->getParam('documento');
        $clientes = new clientesModel();
        $link = $clientes->buscarLinkDocumentoD4sing($documento);

        if ($link['status'] == 200)
        {
            $where = "cliente.codigo = " . $this->getParam('cliente');
            $response = $clientes->getClienteFontratoDigital(null, null, null, null, $where, null, null, null)[0];
            $response = $response;
            $dados = [
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                "codigo_usuario" => $_SESSION['userData']['codigo'],
                "codigo_prospect" => $response['codigoProspect'],
                "codigo_pedido" => $response['codigoPedido'],
                "titulo" => "O Link do Contrato digital foi acessado",
                "descricao" => "O link do contrado digital foi acessado para o processo de assinatura do cliente",
                "codigo_status" => 10,
                "data_prevista" => '',
                "tipo_evento" => 0,
                "status" => 1
            ];
            $db = new eventosProspectModel();
            $db->insert(null, $dados);
        }
        echo json_encode($link);
    }

    private function mensagemNotificacaoErrorPedido($msg, $session)
    {
        echo $session->toastErro('', $msg, 5000)
            ->executarFuncJs("destravarBotaoPagina", "falha")
            ->toastShow();
        exit;
    }

    public function clientePorConsultor()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);        

        $conversao = new conversaoHelper();
        $dataInicial = ($filtro['dataInicial']) ? $conversao->convDataAmericano($filtro['dataInicial']) : date('Y-m-d');
        $dataFinal = ($filtro['dataFinal']) ? $conversao->convDataAmericano($filtro['dataFinal']) : date('Y-m-d');

        $where = "vcft.pagamento IS NOT NULL AND (vcft.origem = 5 OR (vcft.origem = 0 AND vcft.tabela = 'titulos')) AND f.status = 1";
        $campoFuncionarioConsulta = "codigoConsultorVenda";

        switch ($filtro["agrupamentoConsultor"])
        {
            case "CV":
                $where .= " AND f.codigo_cargo = 5 ";
                $campoFuncionarioConsulta = "codigoConsultorVenda";
                break;

            case "CT":
                $where .= " AND f.codigo_cargo = 1 ";
                $campoFuncionarioConsulta = "codigoConsultorTecnico";
                break;

            default:
                $where .= " AND f.codigo_cargo = 2 ";
                $campoFuncionarioConsulta = "codigoGerenteComercial";
                break;
        }

        $tipoData = ($filtro['tipoData'] == 'vencimento') ? 'data_vencimento' : 'emissao';
        $where .= " AND date(vcft.{$tipoData}) between '{$dataInicial}' AND '{$dataFinal}'";

        if ($filtro['consultorDeVendas'] != '')
        {
            $where .= " AND f.codigo = " . $filtro['consultorDeVendas'];
        }
        else if ($filtro['gerenteComercialCliente'] != '')
        {
            $where .= " AND f.codigo = " . $filtro['gerenteComercialCliente'];
        }
        else if ($filtro['consultorTecnico'] != '')
        {
            $where .= " AND f.codigo = " . $filtro['consultorTecnico'];
        }

        $model = new Model();
        $dados['response'] = $model->read(
            null,
            [
                "f.codigo codigoFuncionario" => "",
                "f.nome nomeFuncionario" => "",
                "f.percentual_comissao percentual_comissaoFuncionario" => "",
                "c.nome nomeCliente" => "",
                "date(vcft.emissao) emissao" => "",
                "date(vcft.data_vencimento) data_vencimento" => "",
                "date(vcft.pagamento) pagamento" => "",
                "vcft.nossoNumero" => "",
                "vcft.valorPago" => "",

            ],
            "View_controleFinanceiro_titulos vcft",
            "
                INNER JOIN cliente c ON c.codigo = vcft.codigo_cliente
                LEFT JOIN funcionario f ON c.{$campoFuncionarioConsulta} = f.codigo
            ",
            $where,
            "GROUP BY vcft.codigo",
            "f.codigo ASC, vcft.{$tipoData} ASC"
        );

        $this->view('Gestor/clientes/relatorios/clientePorConsultor', $dados);
    }
}
