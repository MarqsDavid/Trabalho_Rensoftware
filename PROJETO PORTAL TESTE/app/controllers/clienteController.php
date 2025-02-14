<?php

// ini_set("memory_limit",-1); ini_set('display_startup_errors', 1); ini_set('display_errors', 1); error_reporting(-1);

class cliente extends Controller
{
    public function index_Action()
    {
        $this->verificaEntidade(1);
        $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);
        $filtroCliente = $filtro['filtroCliente'];
        // Ricardo Santos
        // 10/12/2020
        $clientesGestor = new clientesModel();
        $clientesGestor->UpdateStatusCliente();

        

        $whereF = "cliente.status = 1 and ativo = true";
        $filtroPEntidade = null; // Filtrar todos

        if ($filtroCliente)
        {
            $whereF = "cliente.codigo != -1 ";
            $conversao = new conversaoHelper();
            $codigoCliente = $conversao->soNumero($filtroCliente["codigo"]);

            if (!empty($filtroCliente["codigo"]) && strlen($codigoCliente) == strlen($filtroCliente["codigo"]))
            {
                $whereF = "cliente.codigo = {$filtroCliente["codigo"]}";
            }
            else if (!empty($filtroCliente["cnpjCpf"]))
            {
                $conversao = new conversaoHelper();
                $cnpj = $conversao->soNumero($filtroCliente["cnpjCpf"]);
                $whereF = "LIMPA_CPF_CNPJ(cliente.cnpjCpf) = {$cnpj}";
            }
            else if (!empty($filtroCliente["nome"]))
            {
                $caracteres = explode(' ', $filtroCliente["nome"]);
                $whereFTemp = [];

                foreach ($caracteres as $caractere)
                {
                    $cFilter = addslashes($caractere);
                    $whereFTemp[] = "(cliente.nome LIKE '%{$cFilter}%' OR cliente.razao LIKE '%{$cFilter}%')";
                }

                if (!empty($whereFTemp))
                {
                    $wSql = implode(" AND ", $whereFTemp);
                    $whereF = "({$wSql})";
                }
            }

            if ($filtroCliente["estado"] != -1)
            {
                $whereF .= " AND uf.codigo = {$filtroCliente["estado"]}";

                if ($filtroCliente["cidade"] != -1)
                {
                    $whereF .= " AND cliente.cidade_codigo = {$filtroCliente["cidade"]}";
                }
            }

            if ($filtroCliente["status"] != -1)
            {
                $whereF .= " AND cliente.status = {$filtroCliente["status"]}";
                if ($filtroCliente["status"] == 1)
                {
                    $whereF .= " AND cliente.ativo = true";
                }
                if ($filtroCliente["status"] == 0)
                {
                    $whereF .= " AND cliente.ativo = false";
                }
            }

            if ($filtroCliente["revenda"] != -1)
            {
                $whereF .= " AND cliente.representante_codigo = {$filtroCliente["revenda"]} ";
            }

            if ($filtroCliente["tipoCliente"] > 0)
            {
                $whereF .= ($filtroCliente["tipoCliente"] == 1) ? " AND cliente.clienteEasyRen = 1 " : " AND cliente.clienteEasyRen != 1 ";
            }
        }

        if ($this->VerificaAction(93) != true)
        {
            $filtroPEntidade = " AND representante_codigo = {$_SESSION['dataEntidade'][0]['codigoEntidade']}";
        }

        if (!empty($filtro["registroConsultorTecnico"]))
        {
            $whereF .= " AND codigoConsultorTecnico = {$_SESSION['dataEntidade'][0]['codigoFuncionario']}"; 
        }

        $cliente = new clienteModel();
        $dados['listaCliente'] = $cliente->consultaClienteLista(null, null, null, null, $whereF, $filtroPEntidade, "cliente.nome ASC", 15);

        $estado = new estadoModel();
        $dados['listaEstado'] = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        
        $unidadeModel = new unidadeModel();
        $dados['listaUnidades'] = $unidadeModel->consultaUnidadeAtivas(null, ['codigo' => '', 'nome' => '',], null, null, null, null, null, null);
        $dados["listaUltimosAtendimentos"] = [];

        if (!empty($dados["listaCliente"]["dados"]))
        {
            $listaCodigosPessoas = implode(",", array_values(array_column($dados["listaCliente"]["dados"], "codigoPessoa")));
            $colunasAtendimento = [
                "MAX(atendimento.protocolo) AS protocolo" => "", 
                "MAX(atendimento.data_inicio) AS data_inicio" => "", 
                "MAX(atendimento.data_fim) AS data_fim" => "", 
                "MAX(atendimento.cod_pessoa_entidade_sol) AS cod_pessoa_entidade_sol" => ""
            ];
            $whereListaAtendimentos = "atendimento.cod_pessoa_entidade_sol IN({$listaCodigosPessoas})";

            $atendimentoModel = new atendimentoModel();
            $dados["listaUltimosAtendimentos"] = $atendimentoModel->read(null, $colunasAtendimento, null, null, $whereListaAtendimentos, null, "date(atendimento.protocolo) DESC");
        }

        $this->View('dataCliente', $dados);
    }

    public function relatorioClienteDebito()
    {
        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
        {
            $unidade = new unidadeModel();
            $listaUnidadeFiltro = $unidade->consultaUnidade(
                null,
                array(
                    'unidade.codigo' => '',
                    'unidade.nome' => ''
                ),
                null,
                null,
                'unidade.codigo != 0',
                null,
                'codigo desc',
                null
            );

            $dados['listaUnidadeFiltro'] = $listaUnidadeFiltro;
        }

        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        $dados['listaEstado'] = $listaEstado;

        $filtro = $this->getQueryStrinParametro($_SERVER[REQUEST_URI]);
        $where = 't.status = 1';
        $where .= ' and t.pagamento < 1';

        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
        {
            if ($filtro["unidade"] != '')
            {
                $where .= " and un.codigo =" . $filtro['unidade'];
            }
        }
        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] != 1)
        {
            $where .= " and un.codigo =" . $_SESSION['dataEntidade'][0]['codigoEntidade'];
        }

        if ($filtro["cidade"] != 0)
        {
            $where .= " and cd.codigo =" . $filtro['cidade'];
        }

        if ($filtro["estado"] != '')
        {
            $where .= " and cd.codigo_uf =" . $filtro['estado'];
        }

        if ($filtro["dataInicial"] != '' && $filtro["dataFinal"] != '')
        {
            $dataInicial = $this->converteData->ConvDataAmericano($filtro['dataInicial']);
            $dataFinal = $this->converteData->ConvDataAmericano($filtro['dataFinal']);
            $where .= " and date(t.data_vencimento) >= '" . $dataInicial . "' and date(t.data_vencimento) <= '" . $dataFinal . "'";
        }

        if (count($filtro) > 0)
        {
            $cliente = new clienteModel();
            $relatorioDebito = $cliente->relatorioClienteDebito(null, null, null, null, $where, 'group by c.codigo', 'c.nome asc', null);
            $dados['relatorioDebito'] = $relatorioDebito;
        }

        if ($filtro["print"] == "true")
        {
            $renderiza = new renderHtmlHelper();
            $conteudo = $renderiza->render('templateRelatorio/cliente/clientesDebitos/relatorioDebitos', $dados);
            $exporta = new exportaDadosHelper();
            $exporta->paraPDF($conteudo, 'relatorioRevenda.pdf', 'P', 'A4', 'pt', true, 'UTF-8', 8, 'arial', 'I');
        }
        else
        {
            $this->View('cliente/relatorio/situacaoFinanceira', $dados);
        }
    }

    public function detalheRelatorioClienteDebito()
    {
        if ($this->getParam('cliente') != '')
        {
            $filtro = $this->getQueryStrinParametro($_SERVER[REQUEST_URI]);

            $codigoCliente = $this->descriptografaParametro($this->getParam('cliente'));
            $where = 't.status = 1 and t.pagamento < 1 and t.codigo_cliente =' . $codigoCliente;

            if ($_SESSION['dataEntidade'][0]['codigoEntidade'] != 1)
            {
                $where .= " and un.codigo =" . $_SESSION['dataEntidade'][0]['codigoEntidade'];
            }

            if ($filtro["dataInicial"] != '' && $filtro["dataFinal"] != '')
            {
                $dataInicial = $this->converteData->ConvDataAmericano($filtro['dataInicial']);
                $dataFinal = $this->converteData->ConvDataAmericano($filtro['dataFinal']);
                $where .= " and date(t.data_vencimento) >= '" . $dataInicial . "' and date(t.data_vencimento) <= '" . $dataFinal . "'";
            }

            $cliente = new clienteModel();
            $relatorioDebito = $cliente->relatorioClienteDebito(null, null, null, null, $where, 'group by t.codigo', null, null);
            $dados['detalheDebito'] = $relatorioDebito;

            if ($filtro["print"] == "true")
            {
                $renderiza = new renderHtmlHelper();
                $conteudo = $renderiza->render('templateRelatorio/cliente/clientesDebitos/detalheDebito', $dados);
                $exporta = new exportaDadosHelper();
                $exporta->paraPDF($conteudo, 'relatorioRevenda.pdf', 'P', 'A4', 'pt', true, 'UTF-8', 8, 'arial', 'I');
            }
            else
            {
                $this->View('cliente/relatorio/detalheDebitoCliente', $dados);
            }
        }
    }

    public function solicitaLiberacaoNegociacao()
    {
        $urlE = model::configuracao()['urlApi']['solicitaChaveLiberacaoClienteE'];
        $urlA = model::configuracao()['urlApi']['solicitaChaveLiberacaoClienteA'];

        if ($this->testaUrl($urlE) == true)
        {
            $url = $urlE;
        }
        elseif ($this->testaUrl($urlA) == true)
        {
            $url = $urlA;
        }

        if ($url != '')
        {
            //se for cliente acessando cai aqui
            if ($_SESSION['userData']['tipo_entidade'] == 2)
            {
                $whereCliente = "codigo_entidade = '" . $_SESSION['dataEntidade'][0]['codigoEntidade'] . "' and tipo_entidade = 2";
            }
            //se for representante acessando cai aqui
            else
            {
                $whereCliente = "token = '" . $this->descriptografaParametro($this->getParam('empresa')) . "'";
            }

            $cliente = new clienteModel();
            $codigo = $cliente->consultaCliente(null, ['codigo' => ''], null, null, $whereCliente, null, null, null);

            $codigoCliente = $codigo[0]['codigo'];
            $observacao = 'Solicitação de liberação realizada através do Ambiente Web Rensoftware';
            $codigoUsuario = $_SESSION['userData']['codigo'];
            $nomeUsuario = $_SESSION['dataEntidade'][0]['nome'];
            $entidadeSolicitante = $_SESSION['dataEntidade'][0]['codigoEntidade'];
            $status = 0;

            $dados = [
                'Id' => $codigoCliente,
                'Observacao' => $observacao,
                'CodigoUsuario' => $codigoUsuario,
                'Usuario' => $nomeUsuario
            ];

            $data_string = json_encode($dados);

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                array(
                    'Content-Type: application/json',
                    'Authorization: Token masXgtw7R3kM7XXpd1cl'
                )
            );

            $result = curl_exec($ch);
            $resposta = json_decode($result, true);

            if ($resposta['Status'] == 0)
            {
                $statusMsg = 'error';
                $titulo = 'Liberação não autorizada';
                $msg = $resposta['Mensagem'];
                $chave = '';
            }
            elseif ($resposta['Status'] == 1)
            {
                $statusMsg = 'success';
                $titulo = 'Liberação autorizada';
                $msg = $resposta['Mensagem'] . ' *Chave de liberação: ' . $resposta['Chave'];
                $chave = $resposta['Chave'];
                $status = 1;
            }
            else
            {
                $statusMsg = 'error';
                $titulo = 'Erro na solicitação';
                $msg = 'Não foi possível realizar a solicitação no momento. Por favor tente novamente';
            }

            $liberacao = new solicitacaoLiberacaoNegociacaoModel();
            $liberacao->insert(null, [
                'data_cad' => $this->DataHora(),
                'codigo_cliente' => $codigoCliente,
                'observacao' => $observacao,
                'codigo_usuario' => $codigoUsuario,
                'nome_usuario' => $nomeUsuario,
                'entidade_solicitante' => $entidadeSolicitante,
                'tipo_entidade_solicitante' => $_SESSION['userData']['tipo_entidade'],
                'status' => $status,
                'validade_chave' => $resposta['Data'],
                'chave' => $chave
            ]);
        }
        else
        {
            $statusMsg = 'error';
            $titulo = 'Falha na solicitação';
            $msg = 'Não foi possível realizar a sua solicitação porque não foi possível conectar ao servidor de licença.';
        }

        $result = array(
            "tipo" => 1,
            "modal" => false,
            "titulo" => $titulo,
            "descricao" => $msg,
            "desktop" => false,
            "tipoMsg" => $statusMsg,
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => "",
            "btnClose" => true,
            "irPara" => ""
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    public function solicitaLiberacaoGeral()
    {
        $urlE = model::configuracao()['urlApi']['solicitaChaveLiberacaoGeralE'];
        $urlA = model::configuracao()['urlApi']['solicitaChaveLiberacaoGeralA'];

        if ($this->testaUrl($urlE) == true)
        {
            $url = $urlE;
        }
        elseif ($this->testaUrl($urlA) == true)
        {
            $url = $urlA;
        }

        if ($url != '')
        {
            //se for cliente acessando cai aqui
            if ($_SESSION['userData']['tipo_entidade'] == 2)
            {
                $whereCliente = "codigo_entidade = '" . $_SESSION['dataEntidade'][0]['codigoEntidade'] . "' and tipo_entidade = 2";
            }
            //se for representante acessando cai aqui
            else
            {
                $whereCliente = "token = '" . $this->descriptografaParametro($this->getParam('empresa')) . "'";
            }

            $cliente = new clienteModel();
            $codigo = $cliente->consultaCliente(null, ['codigo' => ''], null, null, $whereCliente, null, null, null);

            $codigoCliente = $codigo[0]['codigo'];
            $msg = 'Solicitação da chave geral realizada através do Ambiente Web Rensoftware';
            $codigoUsuario = $_SESSION['userData']['codigo'];
            $nomeUsuario = $_SESSION['dataEntidade'][0]['nome'];
            $entidadeSolicitante = $_SESSION['dataEntidade'][0]['codigoEntidade'];
            $status = 0;

            $dados = [
                'Id' => $codigoCliente,
                'CodigoUsuario' => $codigoUsuario,
                'Usuario' => $nomeUsuario
            ];

            $data_string = json_encode($dados);

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                array(
                    'Content-Type: application/json',
                    'Authorization: Token masXgtw7R3kM7XXpd1cl'
                )
            );

            $result = curl_exec($ch);
            $resposta = json_decode($result, true);

            if ($resposta['Status'] == 0)
            {
                $statusMsg = 'error';
                $titulo = 'Liberação não autorizada';
                $msg = $resposta['Mensagem'];
                $chave = '';
            }
            elseif ($resposta['Status'] == 1)
            {
                $statusMsg = 'success';
                $titulo = 'Liberação autorizada';
                $msg = $resposta['Mensagem'];
                $chave = $resposta['Chave']['ChaveLiberacao'];
                $status = 1;
                //insere o retorno na sessao para ser exibido na view
                $_SESSION['dadosLiberacao'][$this->getParam('empresa')] = $resposta['Chave'];

                //atualiza a ultima chave liberada para cada produto
                foreach ($resposta['Chave']['Produtos'] as $itemProdutoChave)
                {
                    $clienteApp = new relClienteAplicativoModel();
                    $clienteApp->update(null, ['chaveLiberacao' => $itemProdutoChave['ChaveLiberacao']], "codigo_aplicativo = {$itemProdutoChave['CodigoProduto']} and codigo_cliente = {$codigoCliente}");
                }
            }
            else
            {
                $statusMsg = 'error';
                $titulo = 'Erro na solicitação';
                $msg = 'Não foi possível realizar a solicitação no momento. Por favor tente novamente';
            }

            $liberacao = new solicitacaoLiberacaoChaveGeral();
            $liberacao->insert(null, [
                'data_cad' => $this->DataHora(),
                'codigo_cliente' => $codigoCliente,
                'observacao' => $msg,
                'codigo_usuario' => $codigoUsuario,
                'nome_usuario' => $nomeUsuario,
                'entidade_solicitante' => $entidadeSolicitante,
                'tipo_entidade_solicitante' => $_SESSION['userData']['tipo_entidade'],
                'status' => $status,
                'chave' => $chave
            ]);
        }
        else
        {
            $statusMsg = 'error';
            $titulo = 'Falha na solicitação';
            $msg = 'Não foi possível realizar a sua solicitação porque não foi possível conectar ao servidor de licença.';
        }

        $referer = $this->getEstadoUrl('/perfilEmpresa/cliente') . '/tab/liberacao';

        $result = array(
            "tipo" => 1,
            "modal" => false,
            "titulo" => $titulo,
            "descricao" => $msg,
            "desktop" => false,
            "tipoMsg" => $statusMsg,
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => "",
            "btnClose" => true,
            "irPara" => $referer
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    public function solicitaAlteracaoMac()
    {
        //ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);
        $urlE = model::configuracao()['urlApi']['solicitaAlteracaoMacE'];
        $urlA = model::configuracao()['urlApi']['solicitaAlteracaoMacA'];

        if ($this->testaUrl($urlE) == true)
        {
            $url = $urlE;
        }
        elseif ($this->testaUrl($urlA) == true)
        {
            $url = $urlA;
        }

        if ($url != '')
        {
            //se for cliente acessando cai aqui
            if ($_SESSION['userData']['tipo_entidade'] == 2)
            {
                $whereCliente = "codigo_entidade = '" . $_SESSION['dataEntidade'][0]['codigoEntidade'] . "' and tipo_entidade = 2";
            }
            //se for representante acessando cai aqui
            else
            {
                $whereCliente = "token = '" . $this->descriptografaParametro($this->getParam('empresa')) . "'";
            }

            $cliente = new clienteModel();
            $codigo = $cliente->consultaCliente(null, ['codigo' => ''], null, null, $whereCliente, null, null, null);

            $codigoCliente = $codigo[0]['codigo'];
            $msg = 'Solicitação de alteração de Mac do cliente realizada através do Ambiente Web Rensoftware';
            $codigoUsuario = $_SESSION['userData']['codigo'];
            $nomeUsuario = $_SESSION['dataEntidade'][0]['nome'];
            $entidadeSolicitante = $_SESSION['dataEntidade'][0]['codigoEntidade'];
            $status = 0;

            $dados = [
                'Id' => $codigoCliente,
                'CodigoUsuario' => $codigoUsuario,
                'Usuario' => $nomeUsuario,
                'IdServidorAtual' => str_replace('-', '', $_POST['macAtual']),
                'IdServidorNovo' => str_replace('-', '', $_POST['macNovo'])
            ];

            $data_string = json_encode($dados);

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                array(
                    'Content-Type: application/json',
                    'Authorization: Token masXgtw7R3kM7XXpd1cl'
                )
            );

            $result = curl_exec($ch);
            $resposta = json_decode($result, true);

            if ($resposta['Status'] == 0)
            {
                $statusMsg = 'error';
                $titulo = 'Alteração não autorizada';
                $msg = $resposta['Mensagem'];
                $macAtualiza = '';
            }
            elseif ($resposta['Status'] == 1)
            {
                $statusMsg = 'success';
                $titulo = 'Liberação autorizada';
                $msg = $resposta['Mensagem'];
                $macAtualiza = $_POST['macNovo'];
                $status = 1;

                //caso ele receba uma mensagem de sucesso, ele atualiza o MAC do cliente na tabela de cliente do Portal Web.
                $cliente->update(
                    null,
                    ["mac_server" => $_POST['macNovo'],],
                    "codigo = " . $codigoCliente
                );
            }
            else
            {
                $statusMsg = 'error';
                $titulo = 'Erro na solicitação';
                $msg = 'Não foi possível realizar a solicitação no momento. Por favor tente novamente';
            }

            $alteracaoMac = new solicitacaoAlteracaoMacModel();
            $alteracaoMac->insert(null, [
                'data_cad' => $this->DataHora(),
                'codigo_cliente' => $codigoCliente,
                'observacao' => $msg,
                'codigo_usuario' => $codigoUsuario,
                'nome_usuario' => $nomeUsuario,
                'entidade_solicitante' => $entidadeSolicitante,
                'tipo_entidade_solicitante' => $_SESSION['userData']['tipo_entidade'],
                'status' => $status,
                'macAtualizado' => $macAtualiza
            ]);
        }
        else
        {
            $statusMsg = 'error';
            $titulo = 'Falha na solicitação';
            $msg = 'Não foi possível realizar a sua solicitação porque não foi possível conectar ao servidor de licença.';
        }

        $referer = $this->getEstadoUrl('/perfilEmpresa/cliente') . '/tab/liberacao';

        $result = array(
            "tipo" => 1,
            "modal" => false,
            "titulo" => $titulo,
            "descricao" => $msg,
            "desktop" => false,
            "tipoMsg" => $statusMsg,
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => "",
            "btnClose" => true,
            "irPara" => $referer
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    public function getTabelaParametrosSistema()
    {
        if ($_POST['tipoDadoGetCliente'] != '')
        {
            $whereCliente = "token = '" . $this->descriptografaParametro($this->getParam('empresa')) . "'";

            $cliente = new clienteModel();
            $cnpjCliente = $cliente->consultaCliente(null, ['cnpjCpf' => ''], null, null, $whereCliente, null, null, null);

            $conversao = new conversaoHelper();
            $cnpjCliente = $conversao->soNumero($cnpjCliente[0]['cnpjCpf']);

            $tipodados = $_POST['tipoDadoGetCliente'];

            if ($tipodados == 1)
            {
                $funcao = "ScriptSQL";
                $dadosFuncao = "select * from empresa";
            }

            if ($tipodados == 2)
            {
                $funcao = "ScriptSQL";
                $dadosFuncao = "select * from PARAMETROS";
            }

            if ($tipodados == 3)
            {
                $funcao = "ScriptSQL";
                $dadosFuncao = "select * from PARAMETROS2";
            }

            if ($tipodados == 4)
            {
                $funcao = "Localizacao";
                $dadosFuncao = "";
            }

            if ($tipodados == 5)
            {
                $funcao = "InfoMaquina";
                $dadosFuncao = "";
            }

            $conteudo = [
                "tipo" => "servidor",
                "subscribe" => $cnpjCliente,
                "funcao" => $funcao,
                "dadosFuncao" => $dadosFuncao,
                "resposta" => ""
            ];

            $mqtt = new mqttHelper();
            $mqtt->enviarMsg($cnpjCliente, $conteudo);

            retornoProcessoHelper::sucesso('sucesso', 'Dados solicitados com sucesso, por favor aguarde o retorno do cliente.');
        }
        else
        {
            retornoProcessoHelper::erro('Erro', 'por favor selecione o tipo de dado que deseja consultar.');
        }
    }


    public function mudarContabilidadeDeCliente()
    {
        $token = $this->descriptografaParametro($this->getParam('empresa'));
        $clienteResultadoMobile = new clienteModel();

        $whereToken = "token = '{$token}'";
        $resultadocliente = $clienteResultadoMobile->consultaCliente(null, ['representante_codigo' => ''], null, null, $whereToken, null, null, null)[0];
        $codigoRepresentante = $resultadocliente['representante_codigo'];

        $resposta = true;
        if ($_POST['getcontabilidadeCliente'] != '-1')
        {
            $resposta = $clienteResultadoMobile->update(
                null,
                ['contabilidade_codigo' => $_POST['getcontabilidadeCliente']],
                "token = '" . $token . "'"
            );
        }

        if ($resposta)
        {
            $this->setAlertMsg(retornoProcessoHelper::sucesso("Sucesso", "Contabilidade alterada com sucesso"));
        }
        else
        {
            $this->setAlertMsg(retornoProcessoHelper::erro("Atenção", "Não foi possível alterar a contabilidade"));
        }
    }

    public function migrarParaEasyren()
    {
        set_time_limit(0);

        $gestorsession = new GestorSession();
        $conversao = new conversaoHelper();
        $urlDefault = $_SERVER['HTTP_REFERER'];

        $codigoCliente = $this->descriptografaParametro($this->getParam('cliente'));

        $cliente = new clienteModel();
        $dadosCliente = $cliente->consultaClienteFilter(null, null, null, null, "cliente.codigo = {$codigoCliente}");

        if (count($dadosCliente) < 1)
        {
            echo $gestorsession->toastErro('Atenção', "Cliente não encontrado")->redirect($urlDefault)->toastShow();
            exit;
        }
        else
        {
            $dadosCliente = $dadosCliente[0];
        }

        //verifica se o cliente já é do easyren
        if ($dadosCliente['clienteEasyRen'] == 1)
        {
            echo $gestorsession->toastErro('Atenção', "Este cliente já está ativado no Easyren, não é necessário realizar a migração")->redirect($urlDefault)->toastShow();
            exit;
        }

        $cepValido = $conversao->validarCep($dadosCliente['cep']);
        if ($cepValido == false)
        {
            echo $gestorsession->toastErro('Atenção', "O cep do cliente está inválido")->redirect($urlDefault)->toastShow();
            exit;
        }

        //verifica pendencias financeiras cliente
        $financeiro = new contasReceberGestorModel();
        $lancamentosAbertos = $financeiro->consultaPendenciaFinanceiraCliente($codigoCliente, 0);
        
        //neste caso o cliente possui pendencias financeiras
        if (count($lancamentosAbertos) > 0)
        {
            if ($lancamentosAbertos[0]['qtdControleFinanceiro'] > 0 || $lancamentosAbertos[0]['qtdTitulos'] > 0)
            {
                echo $gestorsession->toastErro('Atenção', "Não é possível realizar a migração do cliente porque o mesmo possui pendências financeiras")->redirect($urlDefault)->toastShow();
                exit;
            }
        }

        //consulta as licenças e valores e mensalidade do clientes, em seguida insere o produto easyren na tabela cliente aplicativo com os mesmos valores de mensalidade e licença
        $aplicativo = new aplicativoModel();
        $whereClienteAplicativo = "clienteAplicativo.codigo_cliente = {$codigoCliente} and aplicativo.token in('A84589rn5w8r02js4338a')";
        $clienteAplicativo = $aplicativo->consultaClienteAplicativo(null, null, null, null, $whereClienteAplicativo);

        if (count($clienteAplicativo) < 1 || $clienteAplicativo[0]['quantidade_maquinas'] < 1)
        {
            echo $gestorsession->toastErro('Atenção', "Este cliente nao possui licença do aplicativo Enterprise")->redirect($urlDefault)->toastShow();
            exit;
        }

        $configContaBancaria = new contaBancariaModel();
        $whereConfigConta = "codigo > 0 and tipo_produto_faturamento = 1";
        $resultadoConfig = $configContaBancaria->selecinaContaBancaria(null, null, null, null, $whereConfigConta, null, null, 1);

        if (count($resultadoConfig) < 1)
        {
            echo $gestorsession->toastErro('', "Não existe uma conta bancária configurada corretamente")->redirect($urlDefault)->toastShow();
            exit;
        }

        // nesta parte será enviado um contrato digital para o cliente
        $clienteD4signContrato = new clientesModel();

        $modelTranzactionOperacao = new Model();

        $urlDefault = $_SERVER['HTTP_REFERER'];
        // //Aqui ele cadastra a assinatura do cliente no d4sign
        try
        {
            $modelTranzactionOperacao->Db->beginTransaction();

            // ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
            $resultadoAssinturaContratoDigital = $clienteD4signContrato->gerarContratoDigital($codigoCliente, 0, $modelTranzactionOperacao, true, 1);

            if ($resultadoAssinturaContratoDigital == true)
            {
                $modelTranzactionOperacao->update('cliente', [
                    'clienteEasyRen' => 1,
                    "statusMigracao" => 1,
                    "status" => 1,
                    "ativo" => true,
                    "codigo_contaBancaria" => $resultadoConfig[0]['codigo'],
                ], "codigo = {$codigoCliente}");
                $modelTranzactionOperacao->Db->commit();

                // Cadastro de log de migração de cliente
                //////////////////////////////////////////////////////////////////////////////
                $historicoObservacao = new historicoObservacaoClienteModel();
                $titulo = "Migração de cliente realizada";
                $msg = "A Migração do cliente para o EasyRen foi iniciada, assim que o cliente assinar o contrato digital enviado por email, o processo será concluído!";
                $arrayDadosInsertCli = [
                    "codigoCliente" => $codigoCliente,
                    "nomeUsuario" => $_SESSION['dataEntidade'][0]['nome'],
                    "codigoAplicativo" => 1046,
                    "codigoAplicativoAlterado" => 0,
                    "titulo" => $titulo,
                    "observacao" => $msg,
                    "dataCad" => date('Y-m-d H:i'),
                ];
                $historicoObservacao->insert(null, $arrayDadosInsertCli);
                //////////////////////////////////////////////////////////////////////////////

                echo $gestorsession->toastSucesso('Sucesso', $msg)->redirect($urlDefault)->toastShow();
            }
            else
            {
                $msgComplementar = "";

                if ($clienteD4signContrato->erroResponseCodeD4sign == "codigo 50") {
                    $msgComplementar = "<br/> - Financeiro créditos expirados";
                }

                $modelTranzactionOperacao->Db->rollBack();
                echo $gestorsession->toastErro('Erro', "Não foi possível migrar o cliente para o EasyRen. " . $clienteD4signContrato->msgErro . " " . $clienteD4signContrato->erroResponseCodeD4sign . " " . $msgComplementar)
                    ->redirect($urlDefault)->toastShow();
            }
        }
        catch (\PDOException $e)
        {
            echo $gestorsession->toastErro('Erro', "Não foi possível migrar o cliente para o EasyRen")->redirect($urlDefault)->toastShow();
        }
        // FIM - nesta parte será enviado um contrato digital para o cliente
    }

    public function confirmaAssinaturaContrato()
    {
        try
        {
            $codigoCliente = $this->getParam('codigoCliente');
            $gestorsession = new GestorSession();
            $urlDefault = $_SERVER['HTTP_REFERER'];
            $where = "codigo_cliente = {$codigoCliente} and status != 1 and status != 4";
            $assinaturaDigitalCliente = new assinaturaDigitalClienteModel();
            $resultado = $assinaturaDigitalCliente->consultaAssinaturaDigitalCliente(null, null, null, null, $where, null, null, null)[0];

            if (count($resultado) > 0)
            {
                $contratoDigital = new contratoDigitalHelper();
                $retornoSucessoAssinaturaDigital = $contratoDigital->obterDocumentoEspecifico("documents/{$resultado['chave_contrato_documento']}");
                $retornoSucessoAssinaturaDigital = json_decode($retornoSucessoAssinaturaDigital, true)[0];

                if (count($retornoSucessoAssinaturaDigital) < 1 || $retornoSucessoAssinaturaDigital != true)
                {
                    echo $gestorsession->toastErro('Erro', "Não foi possível confirmar a assinatura do contrato digital para este cliente " . $contratoDigital->erroResponseCode, 5000)->redirect($urlDefault)->toastShow();
                    exit;
                }

                $arrayDados = [
                    'uuid' => $retornoSucessoAssinaturaDigital['uuidDoc'],
                    'type_post' => $retornoSucessoAssinaturaDigital['statusId'],
                ];

                $resultadoRequisicao = $contratoDigital->requisitarApiServico($arrayDados);
                $retornoRequisicaoApi = str_replace(' ', '', $resultadoRequisicao);

                if (trim($retornoRequisicaoApi) != 'Clienteimplantadocomsucesso')
                {
                    $msgApi = $resultadoRequisicao;
                    echo $gestorsession->toastErro('Erro', "Não foi possível confirmar a assinatura do contrato digital para este cliente. " . $msgApi, 8000)->redirect($urlDefault)->toastShow();
                    exit;
                }

                echo $gestorsession->toastSucesso('Sucesso', "Operação executada com sucesso")->redirect($urlDefault)->toastShow();
                exit;
            }
            else
            {
                echo $gestorsession->toastErro('Erro', "Não foi encotrado assinaturas digitais para este cliente", 8000)->redirect($urlDefault)->toastShow();
                exit;
            }
        }
        catch (\Exception $e)
        {
            echo $gestorsession->toastErro('Erro', "Não foi possível concluir a operação", 8000)->redirect($urlDefault)->toastShow();
            exit;
        }
    }

    public function reenviarContrato()
    {
        $codigoCliente = $this->getParam('codigoCliente');
        $gestorsession = new GestorSession();
        $urlDefault = $_SERVER['HTTP_REFERER'];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $where = "codigo_cliente = {$codigoCliente} and status != 1 and status != 4";
            $assinaturaDigitalCliente = new assinaturaDigitalClienteModel();
            $resultado = $assinaturaDigitalCliente->consultaAssinaturaDigitalCliente(null, null, null, null, $where, null, null, null)[0];

            if (count($resultado) < 1)
            {
                echo $gestorsession->toastErro('Erro', "Contrato digital não encontrado", 8000)->redirect($urlDefault)->toastShow();
                exit;
            }

            $clienteD4signContrato = new clientesModel();
            $resultadoAssinturaContratoDigital = $clienteD4signContrato->gerarContratoDigital($codigoCliente, $resultado['codigo_pedigo'], $modelTranzactionOperacao, false);

            if ($resultadoAssinturaContratoDigital == false)
            {
                $modelTranzactionOperacao->Db->rollBack();
                echo $gestorsession->toastErro('', "Não foi possível reenviar o contrato digital, tente novamente. " . $clienteD4signContrato->erroResponseCodeD4sign, 8000)->redirect($urlDefault)->toastShow();
                exit;
            }
            else
            {
                $modelTranzactionOperacao->Db->commit();
                echo $gestorsession->toastSucesso('', "Contrato digital reenviado com sucesso.")->redirect($urlDefault)->toastShow();
                return true;
            }
        }
        catch (\Exception $e)
        {
            echo $gestorsession->toastErro('Erro', "Não foi reenviar o contrato digital", 8000)->redirect($urlDefault)->toastShow();
            exit;
            return false;
        }
    }

    public function baixarContratoAssinado()
    {
        $codigoCliente = $this->getParam('codigoCliente');
        $gestorsession = new GestorSession();
        $urlDefault = $_SERVER['HTTP_REFERER'];

        try
        {
            $where = "codigo_cliente = {$codigoCliente} and (status = 1 or status = 4)";
            $assinaturaDigitalCliente = new assinaturaDigitalClienteModel();
            $resultado = $assinaturaDigitalCliente->consultaAssinaturaDigitalCliente(null, null, null, null, $where, "order by codigo_cliente desc", null, 1)[0];

            if (count($resultado) < 1)
            {
                return false;
            }

            $bucket = model::configuracao();
            $aws = new awsHelper();
            $aws->setNomeBucket($bucket['bucketAction']['anexoPedido']);
            $aws->setNomeArquivo($resultado['url_documento']);
            $aws->setNomeArquivo("contratodigitalcliente/" . $resultado['url_documento']);

            $resultaDownload = $aws->linkArquivo(100);

            $gestorsession->flash("contratoAssinado", $resultaDownload);

            echo $gestorsession->toastSucesso('', "Contrato assinado baixado com sucesso")->redirect($urlDefault . "?contratoAssinado=" . $resultaDownload)->toastShow();
            exit;
        }
        catch (\Exception $e)
        {
            echo $gestorsession->toastErro('Erro', "Erro ao obter o contrato assinado", 8000)->redirect($urlDefault)->toastShow();
            exit;
        }
    }

    public function criarAmbienteTesteEasyRen()
    {
        $gestorsession = new GestorSession();
        $location = $_SERVER['HTTP_REFERER'];

        try
        {
            $cliente = $this->descriptografaParametro($this->getParam('cliente'));
            $getCliente = new clienteModel();
            $whereCliente = "cliente.codigo = {$cliente}";
            $resultado = $getCliente->getConsultaCliente(null, null, null, null, $whereCliente, null, null, null);

            if (count($resultado) < 1)
            {
                echo $gestorsession->toastSucesso('Sucesso', 'O cliente informado não existe!')->redirect($location)->toastShow();
            }

            $conversao = new conversaoHelper();
            $cnpj = rand(1, 999999);
            $senha = $resultado[0]['nome'][0] . rand(9900, 999999);
            $emailDemo = "demo_{$cnpj}_{$resultado[0]['email']}";

            $dadosApiEasyren = [
                'Nome' => $resultado[0]['nome'],
                'Razao' => $resultado[0]['razao'],
                'PFJ' => ($resultado[0]['tipo_pessoa'] == 1 ? 'J' : 'F'),
                'CPF' => $cnpj,
                'Telefone' => ($resultado[0]['fone'] != '' ? $resultado[0]['fone'] : '(00) 0000-0000'),
                'Logradouro' => ($resultado[0]['endereco'] != '' ? $resultado[0]['endereco'] : 'Não informado'),
                'Numero' => ($resultado[0]['numeroEndereco'] != '' ? $resultado[0]['endereco'] : 'S/N'),
                'IDClienteGestorWeb' => $resultado[0]['codigo'],
                'CEP' => ($resultado[0]['cep'] != '' ? $resultado[0]['cep'] : '99.999-999'),
                'Email' => $emailDemo,
                'CRT' => '1',
                'LojaMatriz' => 'S',
                'SenhaAcesso' => $senha,
                "DescricaoCidade" => $resultado[0]['nomeCidade'],
                "SiglaUF" => $resultado[0]['siglaUf'],
                "clienteContador" => 0,
                "ConexaoBanco" => model::configuracao()['configBancosEasyRen']['bancoPadraoEasyRenCliente'],
            ];

            $contasReceber = new contasReceberGestorModel();
            $resultadoCadastro = $contasReceber->cadastrarNovaLojaEasyren($dadosApiEasyren);
            $model = new Model();

            if ($resultadoCadastro == true)
            {
                $model->Db->beginTransaction();

                $model->update('cliente', ['demostracaoClienteEasyRen' => 1], $whereCliente);
                $model->insert('clienteAmbienteDemoEasyRen', [
                    'cliente_codigo' => $cliente,
                    'data_cad' => date('Y-m-d H:i:s'),
                    'cnpjCpf' => $cnpj,
                    'email' => $emailDemo,
                    'senhaAcesso' => $senha,
                ]);

                $model->Db->commit();

                ///////////////////////////////////////////////////////////////////////////////////////
                $historicoObservacao = new historicoObservacaoClienteModel();
                $titulo = "Ambiente de teste EasyRen";
                $msg = "Foi criado um ambiente de teste para o cliente informado <br>Dados para acesso<br> CNPJ: {$cnpj} <br> Email: {$emailDemo} <br> Senha: {$senha}</br><br>";
                $arrayDadosInsertCli = [
                    "codigoCliente" => $cliente,
                    "nomeUsuario" => $_SESSION['dataEntidade'][0]['nome'],
                    "codigoAplicativo" => 1046,
                    "codigoAplicativoAlterado" => 0,
                    "titulo" => $titulo,
                    "observacao" => $msg,
                    "dataCad" => date('Y-m-d H:i'),
                ];
                $historicoObservacao->insert(null, $arrayDadosInsertCli);
                ///////////////////////////////////////////////////////////////////////////////////////

                echo $gestorsession->toastSucesso('Sucesso', 'Ambiente de demonstração gerado com sucesso para o cliente informado')->redirect($location)->toastShow();
                exit;
            }
            else
            {
                $model->Db->rollBack();

                $contasReceber->ApresentaErroApiEasyRen();

                echo $gestorsession->toastErro('erro', 'Não foi possível gerar o ambiente de demonstração para o cliente informado, tente novamento mais tarde!')->redirect($location)->toastShow();
                exit;
            }
        }
        catch (\Exception $e)
        {
            $contasReceber->ApresentaErroApiEasyRen();
            echo $gestorsession->toastErro('erro', 'Não foi possível gerar o ambiente de demonstração para o clietne informado')->redirect($location)->toastShow();
        }
    }    
}
