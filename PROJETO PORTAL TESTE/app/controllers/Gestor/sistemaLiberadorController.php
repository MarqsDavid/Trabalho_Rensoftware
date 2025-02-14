<?php

use ClassesWithParents\E;

class sistemaLiberador extends Controller
{
    public function index_Action()
    {
        $_ = null;
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);


        $conversao = new conversaoHelper();
        $wherePadrao = "cliente.codigo > 0 AND cliente.clienteEasyRen = 0 ";

        if (!isset($filtro['ativo']) || $filtro['ativo'] == '1') {
            $wherePadrao .= " AND cliente.status = 1";
        }
        if (isset($filtro['ativo']) && $filtro['ativo'] == '0') {
            $wherePadrao .= " AND cliente.status = 0";
        };

        if ($filtro['nome'] != '') {
            $verificaInteiro = $conversao->isInt($filtro['nome']);

            if ($verificaInteiro) {
                $filtroInt = $conversao->soNumero($filtro['nome']);
                $wherePadrao .= " and (cliente.codigo = " . $filtroInt . " or LIMPA_CPF_CNPJ(cliente.cnpjCpf) = " . $filtroInt . ")";
            } elseif (is_string($filtro['nome'])) {
                $nomeClienteBusca = addslashes(trim($filtro['nome']));
                if (filter_var($nomeClienteBusca, FILTER_VALIDATE_EMAIL)) {
                    $wherePadrao .= " AND cliente.email = '{$nomeClienteBusca}' ";
                } else {
                    $wherePadrao .= " AND (cliente.nome LIKE '%{$nomeClienteBusca}%' OR cliente.razao LIKE '%{$nomeClienteBusca}%' OR cliente.cnpjCpf LIKE '%{$nomeClienteBusca}%') ";
                }
            }
        }

        $liberador = new sistemaLiberadorGestorModel();
        $dados['listaClientes'] = $liberador->clientes("cliente", $wherePadrao);
        $this->view('Gestor/sistemaLiberador/index', $dados);
    }

    public function informacao()
    {
        $_ = null;
        $codigo = $this->GetParam('codigo');
        $tab = $this->GetParam('tab');
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        // Verifica se o parâmetro 'codigo' está presente e o atribui a uma variável
        $financeiro = $tab ? $tab : null;

        $liberador = new sistemaLiberadorGestorModel();

        $where = "cliente.codigo > 0 and cliente.codigo = {$codigo}";

        $dados['res'] = $liberador->cliente("cliente", $where);

        $dados['app'] = $liberador->produtos("clienteAplicativo", $where);

        $whereLibNeg = "CODCLIENTE = {$codigo}";

        $dados['liberacaoProNegociacao'] = $liberador->get("LIBERACAO_NEGOCIACAO", $whereLibNeg, "CODIGO desc");

        //$dados['estacoesCliente'] = $liberador->get("CLIENTES_ESTACOES", $whereLibNeg);

        $cnpjCli = $dados['res'][0]['cnpjCpf'];
        $whereCnpj = "CNPJ = '{$cnpjCli}'";

        $dados['listAcoes'] = $liberador->getGroupAction("LOG_LIBERACOES", $whereCnpj);

        $dados['logCliente'] = [];

        if (count($dados['listAcoes']) > 0) {
            $log_dataInicial = $filtro['log_dataInicial'] ? conversaoHelper::convDataAmericano($filtro['log_dataInicial']) : date('01/m/Y', strtotime('-3 month'));
            $log_dataFinal = $filtro['log_dataFinal'] ? conversaoHelper::convDataAmericano($filtro['log_dataFinal']) : date('Y-m-d');
            //$log_acao = $filtro['log_acao'] ? $filtro['log_acao'] : $dados['listAcoes'][0]['acao'];
            $log_acao = isset($filtro['log_acao']) ? $filtro['log_acao'] : '';
           
            if($log_acao == null){
                $whereCnpj .= " and date(DATA) between '{$log_dataInicial}' and '{$log_dataFinal}'";
            }else{
                $whereCnpj .= " and ACAO = '{$log_acao}'";
            }

            $dados['logCliente'] = $liberador->get("LOG_LIBERACOES", $whereCnpj, "CODIGO desc");
        }


        ///if ($financeiro == 'financeiro') {

        $whereFin = "codigo_cliente = {$codigo}";

        $mesatual = ($filtro['ano'] != '' && $filtro['mes'] != '') ? date("Y-m-t", strtotime("{$filtro['ano']}-{$filtro['mes']}-01")) : date('Y-m-t'); //Ano e mês do filtro
        $mesInit = date('Y-m-01', strtotime("-5 months", strtotime($mesatual))); // Buscando os 8 meses atrás
        $mesFim = $mesatual;

        $whereFin .= " and date(data_vencimento) between '{$mesInit}' and '{$mesFim}'";

        $dados['fin'] = [];
        $dados['fin'] = $liberador->finamceiro("VIEW_controleFinanceiro_titulos_pendencia", $whereFin);
        //}


        $this->view('Gestor/sistemaLiberador/editar', $dados);
    }

    public function consultaGraficos(){

        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $wherePadrao = "cliente.codigo > 0 AND cliente.clienteEasyRen = 0 AND cliente.ativo = 1";

        //$casepadrao = "DISTINCT CASE WHEN LOG_LIBERACOES.chave_liberacao IS NOT NULL";
        $casepadrao = "DISTINCT CASE WHEN LOG_LIBERACOES.TIPO != 3 and 6";
        
        if (isset($filtro['mes']) && !empty($filtro['mes'])) {
            $mes = (int) $filtro['mes']; 
            $casepadrao .= " AND MONTH(LOG_LIBERACOES.DATA) = $mes";
        }

        if (isset($filtro['ano']) && !empty($filtro['ano']) && $filtro['ano'] !== 'Todos') {
            $wherePadrao .= " AND YEAR(data_cad) <= " . $filtro['ano'];
            $casepadrao .= " AND YEAR(LOG_LIBERACOES.DATA) =".$filtro['ano'];
            
        }
        
        $casepadrao .= " THEN chave_liberacao  ELSE NULL END";
        // $casepadrao .= " THEN 1 ELSE NULL END";

        // if (isset($filtro['ano']) && !empty($filtro['ano']) && $filtro['ano'] !== 'Todos') {
        //     $wherePadrao .= " AND YEAR(LOG_LIBERACOES.DATA) = " . $filtro['ano'];
        // }

        $colunas = 
        ['cliente.dia_vencimento_boleto' => '',
        'cliente.cnpjCpf' => '',
        'MONTH(LOG_LIBERACOES.DATA) as mes' => '',
        'COUNT(DISTINCT cnpjCpf) as qtd' => '',
        'COUNT('.$casepadrao.') AS Liberado'=>''];

        $liberador = new sistemaLiberadorGestorModel();
        $dados['listaClientes'] = $liberador->clientesGraficos("cliente",$colunas, $wherePadrao);

        $wheremesvencimento = "cliente.dia_vencimento_boleto = 8 AND cliente.codigo > 0 and cliente.clienteEasyRen = 0";
        $dados['mes'] = $liberador->clienteMes("cliente", $wheremesvencimento);

        $this->view('Gestor/sistemaLiberador/consultaGraficos', $dados);

    }

    public function contaBancariaSelecionar()
    {
        $colunas = [
            "contaBancaria.codigo" => "",
            "CONCAT('Ag: ', contaBancaria.agencia, ' - Conta: ', contaBancaria.conta, ' - ', banco.nome, ' - ', CASE WHEN contaBancaria.tipo_produto_faturamento = 1 THEN 'EasyRen' WHEN contaBancaria.tipo_produto_faturamento = 0 THEN 'enterpryse' ELSE 'não definido' END) as nome" => ""
        ];
        $join = "INNER JOIN banco ON banco.codigo = contaBancaria.codigo_banco";
        $contaBacaria = new contaBancariaModel();
        $resultadoContaBancaria = $contaBacaria->selecinaContaBancaria(null, $colunas, 'contaBancaria', $join);
        echo json_encode($resultadoContaBancaria);
    }

    public function consultaLogs(){
        
        $_ = null;
        $model = new Model();

        $wherePendentes = "codigo > 0 and CHAVE_LIBERACAO is null";
        $resClientePendente = $model->read($_, ['count(*) qtdPendentes' => ''], "LOG_LIBERACOES", $_, $wherePendentes)[0];

        $whereLiberado = "codigo > 0 and CHAVE_LIBERACAO is not null";
        $resClienteLiberado = $model->read($_, ['count(*) qtdSucess' => ''], "LOG_LIBERACOES", $_, $whereLiberado)[0];

        echo json_encode([
            "qtdPendentes" => ($this->VerificaActionGestor(41) == true ? $resClientePendente['qtdPendentes'] : 0),
            "qtdSucess" => ($this->VerificaActionGestor(41) == true ? $resClienteLiberado['qtdSucess'] : 0),
        ]);
    }

    public function alterarDados()
    {
        $_ = null;
        $model = new Model();
        $gestorsession = new GestorSession();
        $ver = new verificaModel();

        $cliente = $this->getParam('cliente');

        $emailValido = $ver->ValidaEmail("{$_POST['email']}");

        $emailClienteW = "status != 2 and email = '{$_POST['email']}' and codigo != {$cliente}";
        $emailCliente = $ver->DadosVerifica('cliente', $emailClienteW);

        $emailFuncionarioW = "status != 2 and email = '{$_POST['email']}' and codigo_cliente != {$cliente}";
        $emailFuncionario = $ver->DadosVerifica('funcionario', $emailFuncionarioW);

        $filds = ['email', 'mecServidor'];
        $fildsEmpty = [];

        foreach ($filds as $empty) {
            if (empty($_POST[$empty])) {
                $fildsEmpty[] = $empty;
            }
        }

        $validarEmail = [$emailValido, $emailCliente, $emailFuncionario];
        foreach ($validarEmail as $mail) {
            if ($mail == false && $mail != null) {
                echo $gestorsession->toastErro('Atenção', "Este email já existe", 8000)->camposErros(['email',])->toastShow();
                exit;
            }
        }

        if (count($fildsEmpty) > 0) {
            echo $gestorsession->toastErro('Atenção', "Campos vazios", 8000)->camposErros($fildsEmpty)->toastShow();
            exit;
        }

        if (strlen($_POST['mecServidor']) != 12) {
            echo $gestorsession->toastErro('Atenção', "MAC Servidor inválido", 8000)->camposErros(['mecServidor'])->toastShow();
            exit;
        }

        $whereCliente = "codigo = {$cliente}";
        $respCliente = $model->read($_, $_, 'cliente', $_, $whereCliente);

        $descricaoLog = "Alteração do registro de cliente. MAC: {$respCliente[0]['mac_server']}\n";
        $observacao = "";
        if ($respCliente[0]['fone'] != $_POST['telefone']) {
            $descricaoLog .= "{Telefone}: a->{$respCliente[0]['fone']} n->{$_POST['telefone']}\n";
            $observacao .= "alteração de Telefone de {$respCliente[0]['fone']} para {$_POST['telefone']}\n";
        }
        if ($respCliente[0]['contato'] != $_POST['contato']) {
            $descricaoLog .= "{Contato}: a->{$respCliente[0]['contato']} n->{$_POST['contato']}\n";
            $observacao .= "alteração de Contato de {$respCliente[0]['contato']} para {$_POST['contato']}\n";
        }
        if ($respCliente[0]['email'] != $_POST['email']) {
            $descricaoLog .= "{E-mail}: a->{$respCliente[0]['email']} n->{$_POST['email']}\n";
            $observacao .= "alteração de E-mail de {$respCliente[0]['email']} para {$_POST['email']}\n";
        }
        if ($respCliente[0]['mac_server'] != $_POST['mecServidor']) {
            $descricaoLog .= "{Mac Servidor}: a->{$respCliente[0]['mac_server']} n->{$_POST['mecServidor']}\n";
            $observacao .= "alteração de Mac Servidor de {$respCliente[0]['mac_server']} para {$_POST['mecServidor']}\n";
        }
        $insertLog = [
            "CNPJ" => $respCliente[0]['cnpjCpf'],
            "ACAO" => "ALTERAÇÃO CLIENTE",
            "DESCRICAO" => $descricaoLog,
            "DATA" => date('Y-m-d'),
            "HORA" => date('H:i:s'),
            "IPCLIENTE" => $_SERVER["REMOTE_ADDR"],
            "ORIGEM" => "SISTEMA INTERNO",
            "USUARIO" => $this->authUserData('nome'),
        ];

        $historicoObservacaoCliente = [
            "codigoCliente" => $cliente,
            "nomeUsuario" => $_SESSION['dataEntidade'][0]['nome'],
            "codigoAplicativo" => 1046,
            "codigoAplicativoAlterado" => 0,
            "titulo" => "Alteração de dados Liberação SCE",
            "observacao" => $observacao,
            "dataCad" => date('Y-m-d H:i'),
        ];

        $model->Db->beginTransaction();
        try {
            $model->update('cliente', [
                "fone" => $_POST['telefone'],
                "contato" => $_POST['contato'],
                "email" => $_POST['email'],
                "mac_server" => $_POST['mecServidor'],
            ], "codigo = {$cliente}");

            $model->update('funcionario', ["email" => $_POST['email'],], "codigo_cliente = {$cliente}");

            $model->insert('LOG_LIBERACOES', $insertLog);

            if ($observacao != "") {
                $model->insert('historicoObservacaoCliente', $historicoObservacaoCliente);
            }

            $model->Db->commit();

            $url = "/Gestor/sistemaLiberador/informacao/2021/166/codigo/{$cliente}";
            echo $gestorsession->toastSucesso('Sucesso', "Registro editado com sucesso!")->redirect($url)->toastShow();
        } catch (\Exception $e) {
            $model->Db->rollBack();
            echo $gestorsession->toastErro('Erro', "Não foi possível editar o registro informado", 8000)->toastShow();
        }
    }

    public function liberacaoPorNegociacao()
    {
        $_ = null;
        $model = new Model();
        $gestorsession = new GestorSession();
        
        $where = "codigo = {$_POST['cliente']} and status = 1";
        $cliente = $model->read($_, [
            "codigo" => "",
            "cnpjCpf" => "",
            "nome" => "",
        ], 'cliente', $_, $where);

        if(empty($cliente)){
            echo $gestorsession->toastErro('Atenção', 'Cliente Inativo por favor verifica cadastro', 3000)->toastShow();
            exit;
        }
        
        $erros = [];
        $filds = ['cliente', 'tipoLiberacao', 'diasParaLiberar', 'observacao',];
        foreach ($filds as $value) {
            if (empty($_POST[$value])) {
                $erros[] = $value;
            }
        }


        if (count($erros) > 0) {
            echo $gestorsession->toastErro('Atenção', "Verifique todos os campos e tente novamente", 8000)
                ->camposErros($erros)->toastShow();
            exit;
        }

        $diasParaLiberar = intval($_POST['diasParaLiberar']);
        if ($diasParaLiberar < 1 || $diasParaLiberar > 5) {
            echo $gestorsession->toastErro('Atenção', "Números de dias para liberar inválido", 8000)
                ->camposErros(['diasParaLiberar'])->toastShow();
            exit;
        }

        $usuario = $this->authUserData('nome');
        $codigouser = $this->authUserData('codigoFuncionario');
        $dados = [
            "Id" => $_POST['cliente'],
            "DiasParaLiberar" => $_POST['diasParaLiberar'],
            "Usuario" => $usuario,
            "cnpjCpf" => $cliente[0]['cnpjCpf']
        ];

        $data_string = json_encode($dados);

        $url = model::configuracao()['urlApi']['apiServicoliberacaoSCE']."liberacaoPorNegociacao";
        $data = $this->requestApi($url, $data_string, [
            'Content-Type: application/json',
            'token_app: pidcVHuKvq2DHJWwvN9hs'
        ]);

        //cliente nao contem titulos em aberto
        if ($data['status'] == '100') {
            echo $gestorsession->toastErro('Atenção', $data['message'], 8000)
                ->camposErros($erros)->toastShow();
            exit;
        }

        //cliente nao tem aplicativos para liberaçao
        if ($data['status'] == '103') {
            echo $gestorsession->toastErro('Atenção', $data['message'], 8000)
                ->camposErros($erros)->toastShow();
            exit;
        }

        if ($data['status'] == '104') {
            echo $gestorsession->toastErro('Atenção', $data['message'], 8000)
                ->camposErros($erros)->toastShow();
            exit;
        }

        if ($data == null || (!isset($data['status']) && !isset($data['ChaveLiberacao']) && $data['message'] != "")) {
            echo $gestorsession->toastErro('Atenção', "Falha na comunicação com a API", 8000)
                ->camposErros($erros)->toastShow();
            exit;
        }


        // SE A LIBERAÇÃO FOR AUTOMATICA, ANTÃO ELE SEGUE O PROCESSO, CASO SEJA CHAVE, NO FINAL DO PROCESSO ELE RETORNA A CHAVE PARA O CLIENTE
        $msgLod =
            "Chave de liberação:" . $data['ChaveLiberacao'] . "\n" .
            "Tipo de liberação.:" . $_POST['tipoLiberacao'] . "\n" .
            "Dia(s) liberado...:" . $_POST['diasParaLiberar'] . "\n" .
            "Usuário liberação.:" . $usuario . "\n";

        $whereFinanceiro = "codigo_cliente = {$cliente[0]['codigo']} AND data_vencimento < CAST(NOW() AS DATE) AND (pagamento IS NULL || DATE(pagamento) = '0000-00-00')";
        $controleFinanceiro = $model->read($_, [
            "codigo" => "",
            "date_format(emissao, '%d/%m/%Y') AS emissao" => "",
            "valor" => "",
            "date_format(data_vencimento, '%d/%m/%Y') data_vencimento" => "",
            "date_format(pagamento, '%d/%m/%Y') pagamento" => "",
            "CAST(NOW() AS DATE) - CAST(data_vencimento AS DATE) dias" => "",
        ], 'View_controleFinanceiro_titulos', $_, $whereFinanceiro, $_, $_, 5);



        if (!empty($controleFinanceiro)) {

            $valorTituloEmAberto = 0;
            foreach ($controleFinanceiro as $titulo) {

                $msgLod .=
                    "Titulo....:" . $titulo['codigo'] . "\n" .
                    "Emissao...:" . $titulo['emissao'] . "\n" .
                    "Valor.....:" . $titulo['valor'] . "\n" .
                    "Vencimento:" . $titulo['vencimento'] . "\n" .
                    "Dias......:" . $titulo['dias'] . "\n";
                // Adicione o valor de cada título ao total
                $valorTituloEmAberto += $titulo['valor'];
            }
        }

        $ObservacaoLiberacao = "Observação:" . $_POST['observacao'] . "\n" . $msgLod;


        $this->gravarLog("LIBERACAO_NEGOCIACAO", [
            "CODCLIENTE" => $_POST['cliente'],
            "DATA" => date('Y-m-d'),
            "HORA" => date('H:i:s'),
            "OBSERVACAO" => $ObservacaoLiberacao,
            "TIPO" => $_POST['tipoLiberacao'],
            "VALOR_ABERTO" => $valorTituloEmAberto,
            "DIAS_LIBERAR" => $_POST['diasParaLiberar'],
            "JALIBEROU" => 0,
            "CODUSUARIO" => $codigouser,
            "NOMEUSUARIO" => $usuario,
            "DATA_LIBEROU" => date('Y-m-d'),
            "HORA_LIBEROU" => date('H:i:s')
        ]);


        $this->gravarLog("LOG_LIBERACOES", [
            "CNPJ" => $cliente[0]['cnpjCpf'],
            "ACAO" => "Liberação por Negociação",
            "DESCRICAO" => $ObservacaoLiberacao,
            "DATA" => date('Y-m-d'),
            "HORA" => date('H:i:s'),
            "IPCLIENTE" => $_SERVER["REMOTE_ADDR"],
            "ORIGEM" => "SISTEMA INTERNO",
            "USUARIO" => $usuario,
            "STATUS" => 1,
            "TIPO" => 7,
            "CHAVE_LIBERACAO" => $data['ChaveLiberacao']
        ]);

        $url = $_SERVER['HTTP_REFERER'];


        if ($_POST['tipoLiberacao'] == 'CHAVE') {
            echo $gestorsession->toastSucesso('Sucesso', "Chave gerada com sucesso")
                ->redirect($url)
                ->toastShow();

            $gestorsession->flash("executarliberacaoNegociacaoChave", $data['ChaveLiberacao']);
        }

        if ($_POST['tipoLiberacao'] == 'AUTOMATICA') {
            echo $gestorsession->toastSucesso('Sucesso', "Liberação automática gerada com sucesso")->redirect($url)->toastShow();
        }
    }

    public function calcularLicenca()
    {
        $_ = null;
        $model = new Model();
        $gestorsession = new GestorSession();

        $usuario = $this->authUserData('nome');
        // $data_string = json_encode([
        //     "Id" => $_POST['codigoParametro']['cliente'],
        //     "Usuario" => $usuario,
        // ]);

        $where = "codigo > 0 and codigo = {$_POST['codigoParametro']['cliente']} and status = 1 AND clienteEasyRen = 0";
        $cliente = $model->read($_, [
            "codigo" => "",
            "cnpjCpf" => "",
            "nome" => "",
            //"mac_server" => "",
        ], 'cliente', $_, $where);

        if(empty($cliente)){
            echo $gestorsession->toastErro('Atenção', 'Cliente Inativo por favor verifica cadastro', 3000)->toastShow();
            exit;
        }

       

        $dadosString = json_encode([

            "Id" => $_POST['codigoParametro']['cliente'],
            "Usuario" => $usuario,
            "cpfCnpj" => $cliente[0]['cnpjCpf'],
            "nome" => $cliente[0]['nome'],
            "origem" => "Portal",
            "usuario" => $usuario,
            "ipcliente" => $_SERVER["REMOTE_ADDR"]

        ]);

        $whereConsulta = "CNPJ = '{$cliente[0]['cnpjCpf']}' AND DATA = CURDATE() AND STATUS = 1";
        $consultarLog = $model->read($_,[
            "DATA" => "",
            "CNPJ" => "",
        ],'LOG_LIBERACOES',$_, $whereConsulta);

        if (!empty($consultarLog)) {
            echo $gestorsession->toastErro('Atenção', 'Cliente já possui uma chave de liberação gerada na data de hoje', 3000)->toastShow();
            exit;
        }


        $url = model::configuracao()['urlApi']['apiServicoliberacaoSCE']."solicitarLiberacao";
        $res = $this->requestApi($url, $dadosString, [
            'Content-Type: application/json',
            'token_app: pidcVHuKvq2DHJWwvN9hs'
        ]);


        if ($res['tipo'] == 1) {
            echo json_encode([
                "tipo" => $res['tipo'], // tipo 1: erro tipo 2: sucesso
                "msg" => "{$res['message']}",
                "dados" => [
                    "chave" => $res['KeyGerada'],
                    "nome" => $cliente[0]['nome']
                ]
            ]);
            exit;
        }

        //pendencia
        if ($res['tipo'] == 3) {
           echo json_encode([
               "tipo" => $res['tipo'], // tipo 1: erro tipo 2: sucesso
                "msg" => "{$res['message']}",
                "texto" => "Titulos pendentes total {$res['titulo'][0]['titulo_total']}"
            ]);
            exit;  
        }
        //sem aplicativos
        if ($res['tipo'] == 6) {
            echo json_encode([
                "tipo" => $res['tipo'],
                "msg" => "{$res['message']}",
                "texto" => "Cliente Não Possue aplicativos para geração de chave"
            ]);
            exit;
        }
    }
    
    public function enviarChaveApiWhats(){

        $sendWA = new apiWhatsappHelp();
        $gestorsession = new GestorSession();

        $chaveLiberacao = $_POST['chaveGerada'];
        $numero = $_POST['whatsApp'];

        $text = "*Segue sua chave de liberação*.\n" . $chaveLiberacao . "";
  
        $sendWA->enviarMensagemAPI($numero, $text);

        if (!empty($sendWA)) {
            echo $gestorsession->toastSucesso('Atenção', 'Chave enviada com sucesso', 3000)->toastShow();
            exit;
        }

      
    }

    public function gerarChaveDoProduto()
    {
        $_ = null;
        $model = new Model();
        $where = "codigo_cliente = {$_POST['codigoParametro']['cliente']} and codigo_aplicativo = {$_POST['codigoParametro']['aplicativo']}";
        $response = $model->read(
            $_,
            [
                "c.nome nomeCliente" => "",
                "c.codigo codigoCliente" => "",
                "c.cnpjCpf cnpjCpfCliente" => "",
                "c.mac_server mac_serverCliente" => "",
                "a.codigo appCodigo" => "",
                "a.nome appNome" => "",
                "ca.quantidadeLicencaLiberacao" => "",
                "ca.dia_vencimento" => "",
            ],
            "clienteAplicativo ca",
            "INNER JOIN cliente c ON c.codigo = ca.codigo_cliente
        INNER JOIN aplicativo a ON a.codigo = ca.codigo_aplicativo",
            $where
        );

        if (count($response) < 1) {
            echo json_encode([
                "tipo" => "1", // tipo 1: erro tipo 2: sucesso
                "msg" => "Cliente não encotrado"
            ]);
            exit;
        }

        $dados = [
            "Id" => $response[0]['codigoCliente'],
            "Usuario" => $this->authUserData('nome'),
            "CodigoProduto" => $response[0]['appCodigo'],
            "QuantidadeLicencaLiberada" => $response[0]['quantidadeLicencaLiberacao'],
            "DiaVencimentoLicenca" => $response[0]['dia_vencimento'],
        ];


        $fildsEmpty = [];
        foreach ($dados as $key => $value) {
            if ($value == '' || is_null($value)) {
                $fildsEmpty[] = $key;
            }
        }

        if (count($fildsEmpty) > 0) {
            $allValue = implode($fildsEmpty, ', ');
            echo json_encode([
                "tipo" => "1", // tipo 1: erro tipo 2: sucesso
                "msg" => "Verifique todos os dados informados: {$allValue}"
            ]);
            exit;
        }

        $data_string = json_encode($dados);


        $url = 'http://222.222.3.203:8085/api/ChaveLiberacaoProduto';

        $res = $this->requestApi($url, $data_string, [
            'Content-Type: application/json',
            'Authorization: Token masXgtw7R3kM7XXpd1cl'
        ]);




        // if ($res == null) {
        //     echo json_encode([
        //         "tipo" => "1", // tipo 1: erro tipo 2: sucesso
        //         "msg" => "Falha na comunicação com a API"
        //     ]);
        //     exit;
        // }

        // if ($res['Status'] == 0) {
        //     echo json_encode([
        //         "tipo" => "1", // tipo 1: erro tipo 2: sucesso
        //         "msg" => $res['Mensagem']
        //     ]);
        //     exit;
        // }

        $dataAtual = date("d/m/Y H:i:s");
        $descricaoLog = "Cliente: {$response[0]['nomeCliente']}, chave: {$res['ChaveLiberacao']} produto: {$response[0]['appCodigo']}-{$response[0]['appNome']}, quantidade de licenças: {$response[0]['quantidadeLicencaLiberacao']}, dia do vencimento: {$response[0]['dia_vencimento']}, gerou chave às {$dataAtual} MAC: {$response[0]['mac_serverCliente']}.\n";

        $whereFinanceiro = "tipo = 1 and codigo_cliente = {$response[0]['codigoCliente']} AND vencimento < CAST(NOW() AS DATE) AND (dataPagamento IS NULL || DATE(dataPagamento) = '0000-00-00')";
        $controleFinanceiro = $model->read($_, [
            "codigo" => "",
            "date_format(emissao, '%d/%m/%Y') AS emissao" => "",
            "valorRestante" => "",
            "date_format(vencimento, '%d/%m/%Y') vencimento" => "",
            "date_format(dataPagamento, '%d/%m/%Y') dataPagamento" => "",
            "CAST(NOW() AS DATE) - CAST(vencimento AS DATE) dias" => "",
        ], 'controleFinanceiro', $_, $whereFinanceiro, $_, $_, 5);

        $valorTituloEmAberto = 0;
        if (count($controleFinanceiro) > 0) {
            for ($i = 0; $i < count($controleFinanceiro) - 1; $i++) {
                $descricaoLog .= "Titulo: {$controleFinanceiro[$i]['codigo']} Emissão: {$controleFinanceiro[$i]['emissao']} Valor: {$controleFinanceiro[$i]['valorRestante']} Vencimento: {$controleFinanceiro[$i]['vencimento']} Dias: {$controleFinanceiro[$i]['dias']}.\n";
            }
        }

        $insertLogIntegracoes = [
            "CNPJ" => $response[0]['cnpjCpfCliente'],
            "ACAO" => "CHAVE PRODUTO",
            "DESCRICAO" => $descricaoLog,
            "DATA" => date("Y-m-d"),
            "HORA" => date("H:i:s"),
            "IPCLIENTE" => $_SERVER["REMOTE_ADDR"],
            "ORIGEM" => "SISTEMA INTERNO",
            "USUARIO" => $this->authUserData('nome'),
            "LIBERADO" => 1,
        ];

        $this->gravarLog("LOG_LIBERACOES", $insertLogIntegracoes);

        var_dump($res['ChaveLiberacao']);
        exit;
        echo json_encode([
            "tipo" => "2", // tipo 1: erro tipo 2: sucesso
            "msg" => "OK",
            "dados" => [
                "chave" => $res['ChaveLiberacao']
            ]
        ]);
    }

    private function requestApi($url, $data, $header)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            $header
        );
        $result = curl_exec($ch);
        return json_decode($result, true);
    }

    private function requestApiteste($url, $dados, $headers)
    {
        $curl = curl_init();
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($dados),
            CURLOPT_HTTPHEADER => $headers,
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        return $response;
    }


    public function logs()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $liberador = new sistemaLiberadorGestorModel();
        $conversao = new conversaoHelper();

        $dados['listAcoes'] = $liberador->getGroupAction("LOG_LIBERACOES", "CODIGO > 0");

        $where = "log.CODIGO > 0";

        $dataInicial = $filtro['dataInicial'] ? conversaoHelper::convDataAmericano($filtro['dataInicial']) : date('Y-m-01', strtotime('-3 month'));
        $dataFinal = $filtro['dataFinal'] ? conversaoHelper::convDataAmericano($filtro['dataFinal']) : date('Y-m-t');
        $acao = $filtro['acao'] ? $filtro['acao'] : $dados['listAcoes'][0]['acao'];

        $where .= " and log.ACAO = '{$acao}' and date(log.DATA) between '{$dataInicial}' and '{$dataFinal}'";
        

        if ($filtro['nome'] != '') {
            $verificaInteiro = $conversao->isInt($filtro['nome']);
            if ($verificaInteiro) {
                $filtroInt = $conversao->soNumero($filtro['nome']);

                $where .= " and (c.codigo = {$filtroInt} or LIMPA_CPF_CNPJ(c.cnpjCpf) = {$filtroInt})";
            } elseif (is_string($filtro['nome'])) {
                $nomeClienteBusca = addslashes(trim($filtro['nome']));
                if (filter_var($nomeClienteBusca, FILTER_VALIDATE_EMAIL)) {
                    $where .= " AND c.email = '{$nomeClienteBusca}' ";
                } else {
                    $where .= " AND (c.nome LIKE '%{$nomeClienteBusca}%' OR c.razao LIKE '%{$nomeClienteBusca}%' OR c.cnpjCpf LIKE '%{$nomeClienteBusca}%') ";
                }
            }
        }

        if ($filtro['origem'] != "") {
            $where .= " and log.ORIGEM = '{$filtro['origem']}'";
        }

        $dados['log'] = $liberador->getLogs($where);

        $this->view('Gestor/sistemaLiberador/controleLogGeral', $dados);
    }

    public function gravarLog($tabela, $dados = [], $modelo = null)
    {


        if ($modelo != null) {
            $model->insert($tabela, $dados);
        } else {
            $model = new Model();
            $model->insert($tabela, $dados);
        }
    }
}
