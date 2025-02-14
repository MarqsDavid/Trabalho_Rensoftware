<?php

class prospects extends Controller
{
    public function home()
    {
        $filtrosPesquisa = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $statusCodigo = (isset($filtrosPesquisa['statusPanel']) && !empty($filtrosPesquisa['statusPanel'])) ? $filtrosPesquisa['statusPanel'] : 0;
        $configuracao = new configuracaoGestorModel();
        $config = $configuracao->getConfiguracaoGestor()[0];
        $codigoEntidadeLogada = $this->authUserData("codigoEntidade");;

        if ($statusCodigo == 0 && $config['sicronizar_leads_facebook'] == '1') {
            $this->controleConsultaCampanhas($filtrosPesquisa);
        }

        if (!$this->verificaAction(94)) {
            $statusCodigo = ($statusCodigo == 0) ? '1,2' : $statusCodigo;
        }




        $_SESSION['ultimaRequisicaoReferer'] = $_SERVER['REQUEST_URI'];
        $limite = 20;
        $where = " VIEW.status not in(2) ";
        $whereStatus = " AND VIEW.status_codigo in({$statusCodigo}) ";
        $whereStatusConsult = false;

        if (!empty($filtrosPesquisa["statusPedidoProspect"])) {
            $validaStatus = explode(",", $statusCodigo);

            if ($filtrosPesquisa["statusPedidoProspect"] > 0 && in_array($filtrosPesquisa["statusPedidoProspect"], $validaStatus)) {
                $whereStatus = " AND VIEW.status_codigo in({$filtrosPesquisa['statusPedidoProspect']}) ";
            }
        }



        if (isset($filtrosPesquisa['tipoData']) && (!empty($filtrosPesquisa['dataCadDe']) || !empty($filtrosPesquisa['dataCadAte']))) {
            if ($filtrosPesquisa['tipoData'] == 'fechamento') {
                $campoData = " pedido.data_previsao_fechamento ";
                $orderBy = " pedido.data_previsao_fechamento DESC ";
            } else {
                $campoData = " VIEW.{$filtrosPesquisa['tipoData']} ";
                $orderBy = " VIEW.{$filtrosPesquisa['tipoData']} DESC ";
            }
        } else {
            $orderBy = " VIEW.alteracao DESC ";

            if ($statusCodigo == 0) {
                $orderBy = " VIEW.cadastro DESC ";
            }
        }



        $consultaPorCodigoOuCPF = false;

        if (isset($filtrosPesquisa["codigoPedido"]) && !empty($filtrosPesquisa["codigoPedido"])) {
            $where .= " AND pedido.codigo in({$filtrosPesquisa['codigoPedido']}) ";
            $whereStatusConsult = true;
            $consultaPorCodigoOuCPF = true;
        } elseif (isset($filtrosPesquisa["codigoProspect"]) && !empty($filtrosPesquisa["codigoProspect"])) {
            $where .= " AND VIEW.codigo in({$filtrosPesquisa['codigoProspect']}) ";
            $whereStatusConsult = true;
            $consultaPorCodigoOuCPF = true;
        } else {
            if (!empty($filtrosPesquisa['buscarProspect'])) {
                $trimFiltroNome = addslashes(trim($filtrosPesquisa["buscarProspect"]));
                $where .= " AND (VIEW.nome_cliente LIKE '%{$trimFiltroNome}%' OR VIEW.cpfCnpj = '{$trimFiltroNome}') ";
            }

            if (!empty($filtrosPesquisa['unidade'])) {
                $where .= " AND VIEW.unidade_codigo =" . $filtrosPesquisa['unidade'];
            }

            if (!empty($filtrosPesquisa['vendedor'])) {
                $where .= " AND VIEW.funcionario_codigo =" . $filtrosPesquisa['vendedor'];
            }

            if (!empty($filtrosPesquisa['dataCadDe'])) {
                $where .= " AND DATE({$campoData}) >= '" . $this->converteData->ConvDataAmericano($filtrosPesquisa['dataCadDe']) . "' ";
                $consultaPorCodigoOuCPF = true;
            }

            if (!empty($filtrosPesquisa['dataCadAte'])) {
                $where .= " AND DATE({$campoData}) <= '" . $this->converteData->ConvDataAmericano($filtrosPesquisa['dataCadAte']) . "' ";
                $consultaPorCodigoOuCPF = true;
            }

            if (!empty($filtrosPesquisa['indicacao'])) {
                $where .= " AND VIEW.origem_indicacao_codigo =" . $filtrosPesquisa['indicacao'];
            }
        }



        $whereValidacaoPermisao = '';

        if (!$this->verificaAction(86)) // Visualizar todos os prospect de todas as revendas
        {
            $whereValidacaoPermisao .= " AND VIEW.unidade_codigo = {$codigoEntidadeLogada}";

            if (!$this->verificaAction(71)) // Visualizar todos os prospects da revenda
            {
                $whereValidacaoPermisao .= " AND VIEW.codigo > 0 AND VIEW.funcionario_codigo = " . $this->auth->userData('codigo_funcionario');
            }
        }

        $whereStatusCard = $where;
        $tipoConsulta = 1;

        if ($statusCodigo === 0) {
            $tipoConsulta = 0;

            if ($filtrosPesquisa['visualizaLeadProspect'] == 'N') {
                $where .= " AND VIEW.origem_registro = 'LEAD' ";
            }

            if ($filtrosPesquisa['visualizaLeadProspect'] == '0') {
                $tipoConsulta = 2;
                $whereStatus = " AND (VIEW.status_codigo in(0) OR cmmk_lead.status_prospect IN(0,1)) ";
            } elseif ($filtrosPesquisa['visualizaLeadProspect'] == '1') {
                $tipoConsulta = 2;
                $whereStatus = " AND VIEW.status_codigo in(1) AND cmmk_lead.status_prospect IN(1) ";
            } else {
                $tipoConsulta = 2;
                $whereStatus = " AND VIEW.status_codigo IN(0) ";
            }
        } else {
            $where .= " AND VIEW.origem_registro = 'PROSPECT' ";

            if (!empty($filtrosPesquisa["statusPedidoProspect"])) {
                $validaStatus = explode(",", $statusCodigo);

                if ($filtrosPesquisa["statusPedidoProspect"] > 0 && in_array($filtrosPesquisa["statusPedidoProspect"], $validaStatus)) {
                    $whereStatusCard .= " AND VIEW.status_codigo IN({$filtrosPesquisa['statusPedidoProspect']}) ";
                }
            }
        }



        // Ricardo Santos 
        /** Caso a consulta seja realizada pelo codigo do prospect ou pedido não cosiderar ano */
        $dataAno = ($filtrosPesquisa['ano'] > 0 ? $filtrosPesquisa['ano'] : date('Y'));

        if (!$consultaPorCodigoOuCPF) {
            $where .= " AND year(VIEW.cadastro) = {$dataAno} ";
        }

        /**
         * THIAGO BARROS - 16/12/2020
         * Implementação de filtro por tipo de pedido do cliente (SCE ou EasyRen)
         */
        // Alteração das permissões de filtro
        // Ricardo Santos 08/04/2021
        $strWhere = "";



        if ($tipoConsulta == 1 && (!$this->verificaAction(104) || !$this->verificaAction(105))) {
            if ($this->verificaAction(104)) // Visualizar Prospect do SCE
            {
                $strWhere .= " AND ((pedido.codigo_status < 4) OR (pedido.codigo_status >= 4 AND pedido.pedidoEasyRen = 'n')) ";
            }

            if ($this->verificaAction(105)) // Visualizar Prospect do EasyRen
            {
                $strWhere .= " AND ((pedido.codigo_status < 4) OR (pedido.codigo_status >= 4 AND pedido.pedidoEasyRen = 's')) ";
            }
        }




        if (!empty($filtrosPesquisa['tipoCliente']) && $tipoConsulta == 1) {
            if ($filtrosPesquisa['tipoCliente'] == 1 && $this->verificaAction(104)) // Visualizar Prospect do SCE
            {
                $strWhere = " AND ((pedido.codigo_status < 4) OR (pedido.codigo_status >= 4 AND pedido.pedidoEasyRen = 'n')) ";
            } elseif ($filtrosPesquisa['tipoCliente'] == 2 && $this->verificaAction(105)) // Visualizar Prospect do EasyRen
            {
                $strWhere = " AND ((pedido.codigo_status < 4) OR (pedido.codigo_status >= 4 AND pedido.pedidoEasyRen = 's')) ";
            }
        }

        $where .= $strWhere;
        $whereStatusCard .= $strWhere;
        $where .= $whereStatus;

        $where .= $whereValidacaoPermisao;
        $whereStatusCard .= $whereValidacaoPermisao;

        $prospectModel = new prospectModel();

        $dados['listaIndicados'] = $prospectModel->consultaLeadProspect($where, $tipoConsulta, $limite, $orderBy);
        

        $dados['totalStatus'] = $prospectModel->totalPorEstatus("1,2,3,4,5,6,7,8,9,10,11,12,13,14", $whereStatusCard, $dataAno);

        if (!$consultaPorCodigoOuCPF) {
            $whereStatusCard .= " AND year(VIEW.cadastro) = {$dataAno} ";
        }



        $cols = ['VIEW.status_codigo as codigo' => '', 'count(VIEW.status_codigo) as total' => '',];
        $table = 'V_LEADS_PROSPECTS as VIEW';
        if ($filtrosPesquisa['visualizaLeadProspect'] == '0') {
            $dadosTotalStatus = $prospectModel->read(null, $cols, $table, " INNER JOIN cmmk_lead ON cmmk_lead.codigo = VIEW.codigo LEFT JOIN pedido ON pedido.codigo_prospect = VIEW.codigo ", " {$whereStatusCard} and (VIEW.status_codigo in(0) or cmmk_lead.status_prospect in(0,1)) ", " GROUP BY VIEW.status_codigo ", null, null);
        } elseif ($filtrosPesquisa['visualizaLeadProspect'] == '1') {
            $dadosTotalStatus = $prospectModel->read(null, $cols, $table, " INNER JOIN cmmk_lead ON cmmk_lead.codigo = VIEW.codigo LEFT JOIN pedido ON pedido.codigo_prospect = VIEW.codigo ", " {$whereStatusCard} and VIEW.status_codigo in(1) and cmmk_lead.status_prospect in(1) ", " GROUP BY VIEW.status_codigo ", null, null);
        } else {
            if ($whereStatusConsult || $filtrosPesquisa['tipoData'] == 'fechamento' || $filtrosPesquisa['tipoCliente'] > 0) {
                $dadosTotalStatus = $prospectModel->read(null, $cols, $table, " INNER JOIN pedido ON pedido.codigo_prospect = VIEW.codigo ", " {$whereStatusCard}  and VIEW.status_codigo > 1 ", " GROUP BY VIEW.status_codigo ", null, null);
            } else {
                $dadosTotalStatus = $prospectModel->read(null, $cols, $table, " LEFT JOIN pedido ON pedido.codigo_prospect = VIEW.codigo ", " {$whereStatusCard} AND VIEW.status_codigo in(0) ", " GROUP BY VIEW.status_codigo ", null, null);
            }
        }

        $totalStatus = []; //['codigo' => 0, 'total' => 0];

        foreach ($dadosTotalStatus as $total) {
            $totalStatus['total'] += $total['total'];
        }

        if ($dados['totalStatus'][0]['codigo'] == 0) {
            unset($dados['totalStatus'][0]);
        }

        array_push($dados['totalStatus'], $totalStatus);

        // Ricardo Santos - 03/03/2021
        $joinUnidade = " left join parceiroRepresentante ON parceiroRepresentante.codigo_representacao = unidade.codigo ";
        $whereUnidade = " unidade.codigo != 0 ";

        if ($this->verificaAction(86) == true) {
            $whereUnidade .= '';
        } else {
            $whereUnidade .= " and unidade.codigo = " . $_SESSION['dataEntidade'][0]['codigoEntidade'];
        }

        $unidade = new unidadeModel();
        $dados['listaUnidades'] = $unidade->read(null, ['unidade.codigo' => '', 'unidade.nome' => ''], 'unidade', $joinUnidade, $whereUnidade . ' and unidade.status = 1 ', ' group by email ', ' unidade.nome desc ', null);
        $dados['configuracao'] = ['status_ativo' => $statusCodigo,];

        $statusProspectModel = new statusProspectModel();
        $listaStatusProspect = $statusProspectModel->read(null, null, null, null, "status = 1", null, null, null);
        $dados["listaStatusProspect"] = $listaStatusProspect;

        $dados['configuracao_sincroniza'] = $config;


        $this->view('prospects/index', $dados);
    }

    public function origemIndicacao()
    {
        $prospectModel = new prospectModel();
        $resultado = $prospectModel->getOrigemIndicacao();
        print(json_encode($resultado));
    }

    private function controleConsultaCampanhas($filtro)
    {
        $session = new SessionHelper();

        if (isset($filtro['sincroniza'])) {
            if ($session->checkSession('hora_consulta_campanhas')) {
                $session->deleteSession('hora_consulta_campanhas');
            }
        }

        if ($session->checkSession('hora_consulta_campanhas') != true) {
            $session->createSession('hora_consulta_campanhas', date('His'));
        }

        $diferenca = intval(date('His')) - intval($session->selectSession('hora_consulta_campanhas'));

        if ((!isset($filtro['visualizaLeadProspect']) && $diferenca < 3) || $diferenca > 14999) {
            $this->atualizarRegistroBaseFacebook();
        }
    }

    public function valorMenorQueTabelaPreco()
    {
        $_ = null;
        $model = new Model();
        $pedido = $this->GetParam('codigo');
        $where = "codigo={$pedido}";
        $response = $model->read($_, $_, 'pedido', $_, $where, $_, $_, 1);

        $dados = [];

        if (count($response) && $response[0]['valorMenorTabelaPreco'] == 'n') {
            $dados = ['valorMenorTabelaPreco' => 's'];
        } else if (count($response) && $response[0]['valorMenorTabelaPreco'] == 's') {
            $dados = ['valorMenorTabelaPreco' => 'n'];
        }

        $model->update('pedido', $dados, $where);
    }

    public function index_Action()
    {
        $this->verificaEntidade(1);
        $this->home();
        exit;
        /*
        $filtro = "";
        $conversao = new conversaoHelper();

        $filtrosPesquisa = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);


        //  else { // Aqui
        if ($filtrosPesquisa['buscarProspect'] != "") {
            $filtro .= " and prospect.nome_cliente LIKE '%".addslashes(trim($filtrosPesquisa["buscarProspect"])) ."%'";
        }
        if ($filtrosPesquisa['unidade'] != "") {
            $filtro .= " and prospect.codigo_unidade =".$filtrosPesquisa['unidade'];
        }
        if ($filtrosPesquisa['vendedor'] != 0) {
            $filtro .= " and prospect.codigo_vendedor =".$filtrosPesquisa['vendedor'];
        }
        if ($filtrosPesquisa['statusProspect'] != "") {
            $filtro .= " and prospect.codigo_status =".$filtrosPesquisa['statusProspect'];
        }
        if ($filtrosPesquisa['concorrente'] != "") {
            $filtro .= " and prospect.codigo_concorrente =".$filtrosPesquisa['concorrente'];
        }
        if ($filtrosPesquisa['cidade'] != "") {
            $filtro .= " and prospect.cidade_codigo =".$filtrosPesquisa['cidade'];
        }
        if ($filtrosPesquisa['fechamentoPositivo'] != "") {
            $filtro .= " and prospect.codigo_motivo_fechamento =".$filtrosPesquisa['fechamentoPositivo'];
        }
        if ($filtrosPesquisa['fechamentoNegativo'] != "") {
            $filtro .= " and prospect.codigo_motivo_fechamento =".$filtrosPesquisa['fechamentoNegativo'];
        }
        if ($filtrosPesquisa['cliente'] != "") {
            $filtro .= " and prospect.codigo =".$filtrosPesquisa['cliente'];
        }
        if ($filtrosPesquisa['statusProposta'] != "") {
            $filtro .= " and pedido.codigo_status =".$filtrosPesquisa['statusProposta'];
        }
        if ($filtrosPesquisa['aplicativo'] != "") {
            //$filtro .= " and itensPedido.codigo_produto = '".$filtrosPesquisa['aplicativo']."'";
        }

        $tipoData = 'data_cad';
        if( $filtrosPesquisa['tipoData'] == 'dataCadastro' ){
            $tipoData = 'data_cad';
        } else if( $filtrosPesquisa['tipoData'] == 'dataMovimentacao' ){
            $tipoData = 'data_alt';
        }

        if ($filtrosPesquisa['dataCadDe'] != "") {
            $filtro .= " and DATE(prospect.{$tipoData}) >='".$this->converteData->ConvDataAmericano($filtrosPesquisa['dataCadDe'])."'";
        }
        if ($filtrosPesquisa['dataCadAte'] != "") {
            $filtro .= " and DATE(prospect.{$tipoData}) <='".$this->converteData->ConvDataAmericano($filtrosPesquisa['dataCadAte'])."'";
        }

        if ($filtrosPesquisa['validacaoDe'] != "") {
            $filtro .= " and DATE(pedidoValidado.dataValidacao) >='".$this->converteData->ConvDataAmericano($filtrosPesquisa['validacaoDe'])."'";
        }
        if ($filtrosPesquisa['validacaoAte'] != "") {
            $filtro .= " and DATE(pedidoValidado.dataValidacao) <='".$this->converteData->ConvDataAmericano($filtrosPesquisa['validacaoAte'])."'";
        }
        if ($filtrosPesquisa['tipoValidacao'] != "") {
            $filtro .= " and pedidoValidado.tipoValidacao =".$filtrosPesquisa['tipoValidacao'];
        }
        if ($filtrosPesquisa['ramoAtividade'] != "") {
            $filtro .= " and prospect.codigo_ramo_atividade =".$filtrosPesquisa['ramoAtividade'];
        }
        if ($filtrosPesquisa['percepcao'] != "") {
            $filtro .= " and pedido.codigo_percepcao =".$filtrosPesquisa['percepcao'];
        }
        if ($filtrosPesquisa['contabilidade'] != "") {
            $filtro .= " and prospect.codigo_contabilidade =".$filtrosPesquisa['contabilidade'];
        }
        if ($filtrosPesquisa['regimeTributario'] != "") {
            $filtro .= " and prospect.regime_tributario =".$filtrosPesquisa['regimeTributario'];
        }
        // } Aqui
        //fim do filtro de busca
        // print($filtro); exit;
        //se o usuário for do tipo MASTER visualiza tudo.
        if ($this->verificaAction(86) == true) {
            $where = null;
        }
        //verificar se o usuario tem permissao de visualizar todos os prospects da revenda.
        elseif ($this->verificaAction(71) == true) {
            $where = ' and prospect.codigo_unidade ='.$_SESSION['dataEntidade'][0]['codigoEntidade'];
        } else {
            $where = ' and prospect.codigo_unidade ='.$_SESSION['dataEntidade'][0]['codigoEntidade'].' and prospect.codigo_vendedor ='.$this->auth->userData('codigo_funcionario').' and prospect.codigo != 0';//só é feito a consulta se a entidade logada for parceiro e só retorna as indicações do mesmo
        }

        //esta condição serve para só carregar a lista de prospects quando o usuário clicar em atualizar
        if ($this->getParam('carregaTodos') == 'sim') {
            $limite = null;
        } elseif ($this->getParam('btFilter') == 0) {
            $limite = 20;
        } elseif ($this->getParam('btFilter') == 1) {
            $limite = null;
        } else {
            $limite = 20;
        }
        // }

        // Esta parte se refere onde tem os filtros por codigo do prospect e do codigo do pedido
        if ( $_SESSION['dataEntidade'][0]['codigoEntidade'] == 1 ) {

            if ($filtrosPesquisa["codigoPedido"] != '' && $filtrosPesquisa["codigoProspect"] != '') {
                $filtro = " and pedido.codigo = {$filtrosPesquisa["codigoPedido"]} and prospect.codigo = {$filtrosPesquisa["codigoProspect"]}";
            } elseif ($filtrosPesquisa["codigoPedido"] != '' && empty($filtrosPesquisa["codigoProspect"])) {
                $filtro = " and pedido.codigo = {$filtrosPesquisa["codigoPedido"]}";
            } elseif (empty($filtrosPesquisa["codigoPedido"]) && $filtrosPesquisa["codigoProspect"] != '') {
                $filtro = " and prospect.codigo = {$filtrosPesquisa["codigoProspect"]}";
            }

        } else {

            if ($filtrosPesquisa["codigoPedido"] != '' && $filtrosPesquisa["codigoProspect"] != '') {
                $filtro .= " and pedido.codigo = {$filtrosPesquisa["codigoPedido"]} and prospect.codigo = {$filtrosPesquisa["codigoProspect"]}";
            } elseif ($filtrosPesquisa["codigoPedido"] != '' && empty($filtrosPesquisa["codigoProspect"])) {
                $filtro .= " and pedido.codigo = {$filtrosPesquisa["codigoPedido"]}";
            } elseif (empty($filtrosPesquisa["codigoPedido"]) && $filtrosPesquisa["codigoProspect"] != '') {
                $filtro .= " and prospect.codigo = {$filtrosPesquisa["codigoProspect"]}";
            }
        }

        // indicado
        $db = new prospectModel();
        $listaIndicacao = $db->consultaProspectFiltro(null, null, null, null, 'prospect.status != 2' . $where, $filtro, 'pedido.codigo DESC', 15);
        $dados['listaIndicados'] = $listaIndicacao;

        $joinUnidade  = "INNER JOIN parceiroRepresentante ON parceiroRepresentante.codigo_representacao = unidade.codigo";

        if ($_SESSION['userData']['tipo_entidade'] == 4) {
            $whereUnidade = " and parceiroRepresentante.codigo_parceiro = ".$_SESSION['dataEntidade'][0]['codigoEntidade'];
        } else {
            if ($this->auth->userData('tipo_usuario') <= 2) {
                $whereUnidade = null;
            }
            if ($this->auth->userData('tipo_usuario') > 2) {
                $whereUnidade = " and unidade.codigo = ".$_SESSION['dataEntidade'][0]['codigoEntidade'];
            }
        }

        // if ($this->GetParam('filtrar') == 'sim') {
        $unidade = new unidadeModel();
        $listaUnidade = $unidade->consultaUnidade(
            null,
            array(
                'unidade.codigo' => '',
                'unidade.nome'   => ''
            ),
            null,
            null,
            'unidade.codigo != 0 and unidade.codigo != 2',
            $whereUnidade,
            'codigo desc',
            null
        );
        $dados['listaUnidade'] = $listaUnidade;

        $statusProspect = new statusProspectModel();
        $listaStatus = $statusProspect->consultaStatus(null, null, null, null, 'statusProspect.tipo_status = 1', null, null, null);
        $dados['listaStatus'] = $listaStatus;


        $concorrentes = new concorrentesModel();
        $listaConcorrentes = $concorrentes->consultaConcorrentes(null, null, null, null, null, null, null, null);
        $dados['listaConcorrente'] = $listaConcorrentes;

        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        $dados['listaEstado'] = $listaEstado;

        $motivoFechamentoProspect = new motivoFechamentoProspectModel();
        $listaMotivoFechamento = $motivoFechamentoProspect->consultaMotivoFechamentoProspect(null, null, null, null, null, null, null, null);
        $dados['listaMotivoFechamento'] = $listaMotivoFechamento;

        $aplicativo = new aplicativoModel();
        $listaAplicativo = $aplicativo->consultaAplicativoVendaNew(null, null, null, null, 'aplicativo.ativo = 1 and permissoesDownload.codigo_usuario='.$this->auth->userData('codigo'), null, null, null);
        $dados['listaAplicativo'] = $listaAplicativo;

        $ramoAtividade = new ramoAtividadeModel();
        $listaRamoAtividade = $ramoAtividade->consultaRamoAtividade(null, null, null, null, null, null, 'nome ASC', null);
        $dados['listaRamoAtividade'] = $listaRamoAtividade;

        $percepcao = new percepcaoPedidoModel();
        $listaPercepcaoPedido = $percepcao->consultaPercepcaoPedido(null, null, null, null, null, null, null, null);
        $dados['listaPercepcaoPedido'] = $listaPercepcaoPedido;

        $contabilidade = new contabilidadeModel();
        $listaContabilidade = $contabilidade->consultaContabilidade(null, null, null, null, 'contabilidade.status = 1', null, 'nomeContabilidade ASC', null);
        $dados['listaContabilidade'] = $listaContabilidade;
        // }
        $this->view('dataprospects', $dados);

        */
    }

    public function encaminharIndicacaoParaRvenda()
    {
        $this->verificaAction(92);

        if (empty($_POST['selecionarRevendaParaEncaminhar'])) {
            $this->setAlertMsg(retornoProcessoHelper::erro("", "O campo Revenda está vazio"));
            exit;
        }

        if (empty($_POST['codigoProspectEmcaminhado'])) {
            $this->setAlertMsg(retornoProcessoHelper::erro("", "Prospect inválido"));
            exit;
        }

        if (empty($_POST['selecionarVendedorParaEncaminhar'])) {
            $this->setAlertMsg(retornoProcessoHelper::erro("", "O campo Vendedor está vazio"));
            exit;
        }

        try {
            $propect = new prospectModel();
            $propect->update(
                null,
                [
                    "codigo_unidade" => $_POST['selecionarRevendaParaEncaminhar'],
                    "codigo_vendedor" => $_POST['selecionarVendedorParaEncaminhar'],
                    "codigo_entidade_indicador" => 1,
                ],
                " codigo = " . $_POST['codigoProspectEmcaminhado']
            );

            $url = $_SERVER['HTTP_REFERER'];
            $this->setAlertMsg(retornoProcessoHelper::sucesso("Sucesso", "Ecaminhado com sucesso", $url));
        } catch (PDOException $e) {
            $this->setAlertMsg(retornoProcessoHelper::erro("", "Não foi possível realizar a indicação"));
        }
    }

    public function selecionarVendedorDeUnidade()
    {
        $codigoRevenda = $this->GetParam('codigoRevenda');
        $funcionariosVendedores = new funcionarioModel();
        $resultado = $funcionariosVendedores->getFuncionario(null, ["codigo" => "", "nome" => ""], null, null, " codigo_unidade = {$codigoRevenda} and status = 1 and codigo > 0");
        echo json_encode($resultado);
    }

    public function selecionaVendedoresAtivosDeUnidade()
    {
        $codigoRevenda = $this->GetParam('codigoRevenda');
        $funcionariosVendedores = new funcionarioModel();
        $resultado = $funcionariosVendedores->getFuncionario(null, ["codigo" => "", "nome" => ""], null, null, " codigo_unidade = {$codigoRevenda} and status = 1 and codigo > 0 and vendedor = 1 ");
        echo json_encode($resultado);
    }

    public function selecionaFuncionariosAtivosDeUnidade()
    {
        $codigoRevenda = $this->GetParam('codigoRevenda');
        $funcionariosVendedores = new funcionarioModel();
        $resultado = $funcionariosVendedores->getFuncionario(null, ["codigo" => "", "nome" => ""], null, null, " codigo_unidade = {$codigoRevenda} and status = 1 and codigo > 0 ");
        echo json_encode($resultado);
    }

    public function voltarPedidoParaProposta()
    {
        header("Location: /proposta/editar/2021/25/codProposta/16975/codProspect/17357/codFP/1");
    }

    public function totalPorEstatus()
    {
        $status = [
            1 => '0,1',
            2 => '2,3',
            4 => '4,5,6',
            7 => '7,8,9',
            10 => '10,11,12,13',
            14 => '14',
        ];

        $codigoStatus = $status[$this->GetParam('codigo_status')];
        $where = " V_LEADS_PROSPECTS.codigo_status in({$codigoStatus}) and " . $this->GetParam('where');

        if ($codigoStatus === '0,1') {
            $join = " 
                INNER JOIN cidade ON cidade.codigo = V_LEADS_PROSPECTS.cidade_codigo
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
            ";
        } else {
            $join = " 
                INNER JOIN funcionario ON funcionario.codigo = V_LEADS_PROSPECTS.codigo_vendedor
                INNER JOIN unidade ON unidade.codigo = V_LEADS_PROSPECTS.codigo_unidade
                INNER JOIN cidade ON cidade.codigo = V_LEADS_PROSPECTS.cidade_codigo
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
                INNER JOIN statusProspect ON statusProspect.codigo = V_LEADS_PROSPECTS.codigo_status
                LEFT JOIN pedido ON pedido.codigo_prospect = V_LEADS_PROSPECTS.codigo
                LEFT JOIN ramoAtividade ON ramoAtividade.codigo = V_LEADS_PROSPECTS.codigo_ramo_atividade
            ";
        }

        $pModel = new prospectModel();
        $total = $pModel->read(
            null,
            [
                'V_LEADS_PROSPECTS.codigo_status as codigo' => '',
                'count(V_LEADS_PROSPECTS.codigo_status) as total' => '',
            ],
            'V_LEADS_PROSPECTS',
            $join,
            $where,
            " group by V_LEADS_PROSPECTS.codigo_status ",
            null,
            null
        );

        echo json_encode($total);
    }

    public function novo()
    {
        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        $dados['listaEstado'] = $listaEstado;

        $concorrentes = new concorrentesModel();
        $listaConcorrentes = $concorrentes->consultaConcorrentes(null, null, null, null, null, null, null, null);
        $dados['listaConcorrente'] = $listaConcorrentes;

        $funcionario = new funcionarioModel();
        $listaFuncionario = $funcionario->consultaFuncionario(null, null, null, null, 'funcionario.status = 1 and funcionario.codigo_unidade =' . $this->IdEntidade() . ' and funcionario.codigo != ' . $this->auth->userData('codigo_funcionario') . ' and funcionario.vendedor = 1', null, null, null);
        $dados['listaFuncionario'] = $listaFuncionario;

        $ramoAtividade = new ramoAtividadeModel();
        $listaRamoAtividade = $ramoAtividade->consultaRamoAtividade(null, null, null, null, null, null, 'nome ASC', null);
        $dados['listaRamoAtividade'] = $listaRamoAtividade;

        $percepcao = new percepcaoPedidoModel();
        $listaPercepcaoPedido = $percepcao->consultaPercepcaoPedido(null, null, null, null, null, null, null, null);
        $dados['listaPercepcaoPedido'] = $listaPercepcaoPedido;

        $this->view('prospectNovo', $dados);
    }

    public function gravar()
    {
        $this->VerificaAcao(2);
        $validaCnpjCpfResponsavel = new validaCnpjCpfHelper($_POST['cpfCnpj']);

        $model = new Model();
        $whereConsultor = "codigo > 0 and codigo = {$_POST['vendedor']}";
        $verificaConsultor = $model->read(null, null, 'funcionario', null, $whereConsultor);

        if (count($verificaConsultor) < 1) {
            echo "/Vendedor não informado!";
            exit;
        }

        $post_cpfCnpj = trim($_POST['cpfCnpj']);

        if ($post_cpfCnpj != "") {
            if ($validaCnpjCpfResponsavel->valida() != true) {
                echo "/Preencha corretamete o CPF-CNPJ!";
                exit;
            }
        }

        $conversor = new conversaoHelper();
        $dbPr = new prospectModel();

        /**
         * Thiago Barros - 07/10/2020
         * Solicitação para desativar validação porque estava conflitando com configuração de poder existir varios prospects com mesmo cpf
         */

        // Solicitação para ativar essa validação 07/07/2021
        if (!empty($_POST['cpfCnpj'])) {
            $verificaParamentroProspect = $model->read(null, null, 'parametroSistema', null, 'codigo = 1');

            if ($verificaParamentroProspect && $verificaParamentroProspect[0]['marcado'] == 'sim') {
                $cpfCnpjBusca = $conversor->soNumero($_POST['cpfCnpj']);
                $whereCnpj = " codigo > 0 and LIMPA_CPF_CNPJ(cnpj_cpf) = {$cpfCnpjBusca} and codigo_vendedor != {$_POST['vendedor']}";
                $resultado = $dbPr->consultaProspect(null, null, null, null, $whereCnpj, null, null, null);

                if (count($resultado) > 0) {
                    echo "/Este CPF-CNPJ já existe para outro vendedor!";
                    exit;
                }
            }
        }

        $post_cliente = trim($_POST['cliente']);

        if ($post_cliente == "") {
            echo "/Preencha o campo cliente!";
            exit;
        }

        $post_responsavel = trim($_POST['responsavel']);

        if ($post_responsavel == "") {
            echo "/Preencha o campo responsável!";
            exit;
        }

        $post_email = trim($_POST['email']);

        if ($post_email == "") {
            echo "/Preencha o campo email!";
            exit;
        }

        $post_estado = trim($_POST['estado']);

        if ($post_estado == 0) {
            echo "/Selecione um Estado!";
            exit;
        }

        $post_cidade = trim($_POST['cidade']);

        if ($post_cidade == 0) {
            echo "/Selecione uma Cidade!";
            exit;
        }

        if ($_POST['lancarAgenda'] == 1 && $_SESSION['userData']['codigo_funcionario'] != $_POST['vendedor']) {
            echo "/Você não pode inserir agendamento para outra pessoa!";
            exit;
        }

        $post_titulo = trim($_POST['titulo']);

        if ($_POST['lancarAgenda'] == 1 && $post_titulo == "") {
            echo "/Preencha o campo título!";
            exit;
        }

        $post_data = trim($_POST['data']);

        if ($_POST['lancarAgenda'] == 1 && $post_data == "") {
            echo "/Preencha o campo data!";
            exit;
        }

        $dataAgendamento = $this->converteData->ConvDate($_POST['data']);
        $dataAtual = substr($this->DataHoraAgenda(), 0, -6);

        if ($_POST['lancarAgenda'] == 1 && $dataAgendamento < $dataAtual) {
            echo "/Data não permitida!";
            exit;
        }

        $post_descricaoA = trim($_POST['descricaoA']);

        if ($_POST['lancarAgenda'] == 1 && $post_descricaoA == "") {
            echo "/Preencha o campo descricao!";
            exit;
        } else {
            $dbR = new responsavelProspectModel();
            $dbR->insert(null, array(
                "data_cad" => $this->DataHora(),
                "nome_responsavel" => ($_POST['responsavel'])
            ));

            $codigoResponsavel = $dbR->consultaResponsavelProspect(null, array('codigo' => ''), null, null, null, null, 'codigo DESC', 1);

            if ($_SESSION['userData']['codigo_funcionario'] == $_POST['vendedor']) {
                $codigoStatus = 2;
            } else {
                $codigoStatus = 1;
            }

            $dbPr->insert(null, array(
                "data_cad" => $this->DataHora(),
                "data_alt" => $this->DataHora(),
                "nome_cliente" => strip_tags($_POST['cliente']),
                "endereco" => strip_tags($_POST['endereco']),
                "numero" => strip_tags($_POST['numero']),
                "cep" => strip_tags($_POST['cep']),
                "bairro" => strip_tags($_POST['bairro']),
                "fone" => strip_tags($_POST['telefone']),
                "email" => strip_tags($_POST['email']),
                "cidade_codigo" => ($_POST['cidade']),
                "observacao" => strip_tags($_POST['observacao']),
                "codigo_ramo_atividade" => ($_POST['ramoAtividade']),
                "codigo_responsavel" => $codigoResponsavel[0]['codigo'],
                "codigo_unidade" => ($_SESSION['dataEntidade'][0]['codigoEntidade']),
                //"codigo_entidade_indicador" => ($_SESSION['dataEntidade'][0]['codigoEntidade']),
                "codigo_status" => $codigoStatus,
                "codigo_concorrente" => ($_POST['concorrente']),
                "codigo_vendedor" => ($_POST['vendedor']),
                "status" => 1,
                "situacao" => 1,
                "tipo_pessoa" => $_POST['tipo_pessoa'],
                "cnpj_cpf" => $_POST['cpfCnpj'],
                //"tipo_entidade_indicador"   => ($_SESSION['userData']['tipo_entidade'])
            ));

            $codigoProspect = $dbPr->consultaProspect(null, array('codigo' => ''), null, null, null, null, 'codigo DESC', 1);

            $dbP = new propostaModel();
            $valorPrevistoInsert = (isset($_POST['valorPrevistro']) && !empty($_POST['valorPrevistro']) ? $_POST['valorPrevistro'] : 0);
            $valorPrevistoTreinamento = (isset($_POST['valorPrevistroTreinamento']) && !empty($_POST['valorPrevistroTreinamento']) ? $_POST['valorPrevistroTreinamento'] : 0);
            $dbP->insert(null, array(
                "data_cad" => $this->DataHora(),
                "data_alt" => $this->DataHora(),
                "codigo_prospect" => $codigoProspect[0]['codigo'],
                "codigo_plano_pagamento" => 0,
                "codigo_status" => 2,
                "status" => 1,
                "codigo_percepcao" => $_POST['percepcao'],
                "data_previsao_fechamento" => $this->converteData->ConvDate($_POST['dataPrevista']),
                "valor_previsto" => $conversor->Moeda($valorPrevistoInsert),
                "valorPrevistroTreinamento" => $conversor->Moeda($valorPrevistoTreinamento),
            ));

            $ultPedido = new pedidoModel();
            $codigoPedido = $ultPedido->ultimoPedido(null, array('codigo' => ''), null, null, 'prospect.codigo =' . $codigoProspect[0]['codigo'], null, 'codigo DESC', 1);

            $dbE = new eventosProspectModel();
            $dbA = new agendaCompromissoModel();
            $logs = new logsAplicacaoHelper();

            if ($_POST["lancarAgenda"] != 0) {
                $dbA->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "codigo_usuario" => $this->auth->userData('codigo'),
                    "codigo_entidade" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                    "tipo_entidade" => $_SESSION['dataEntidade'][0]['tipo_entidade'],
                    "titulo" => ($_POST['titulo']),
                    "descricao" => strip_tags($_POST['descricaoA']),
                    "data_prevista" => $this->converteData->ConvDate($_POST['data']),
                    "hora_prevista" => ($_POST['hora']),
                    "status" => 1
                ));

                $dbE->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "codigo_entidade" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                    "codigo_usuario" => $_SESSION['userData']['codigo'],
                    "codigo_prospect" => $codigoProspect[0]['codigo'],
                    "codigo_pedido" => $codigoPedido[0]['codigo'],
                    "titulo" => "Agendamento de Prospect",
                    "descricao" => "Prospecção agendada para o dia: {$_POST['data']} {$_POST['hora']}",
                    "codigo_status" => 2,
                    "data_prevista" => '',
                    "tipo_evento" => 1,
                    "status" => 1
                ));

                $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO AGENDAMENTO: ' . $_POST['titulo']);
            }
            // exit("Este teste é para verificar o funcionamento6");

            $dbE->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                "codigo_usuario" => $_SESSION['userData']['codigo'],
                "codigo_prospect" => $codigoProspect[0]['codigo'],
                "codigo_pedido" => $codigoPedido[0]['codigo'],
                "titulo" => "Novo prospect cadastrado",
                "descricao" => "O processo de negociação já pode ser iniciado",
                "codigo_status" => 2,
                "data_prevista" => '',
                "tipo_evento" => 1,
                "status" => 1
            ));

            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'REPRESENTANTE CADASTROU NOVO PROSPECT: ' . $_POST['cliente']);

            //envia notificação por email e sms caso alguem esteja habilitado pra receber
            //consulta mensagem que ta no arquivo webconfig.json
            $notifica = model::configuracao()['msgNovoProspect'];

            //altera as variaveis da mensagem com os dados da revenda e do parceiro
            $parametrosConteudo = array(
                'RnomeRevendaR' => $_SESSION['dataEntidade'][0]['nomeEntidade'],
                'RclienteR' => strip_tags($_POST['cliente'])
            );
            $conteudoPronto = str_replace(array_keys($parametrosConteudo), array_values($parametrosConteudo), $notifica);

            //chama o helper de mandar email
            $email = new notificacaoHelper();
            $email->enviar(5, $conteudoPronto['assunto'], $conteudoPronto['titulo'], $conteudoPronto['msgEmail'], $conteudoPronto['msgSms'], null, null, null, null);
            echo "!1/Cadastro efetuado com sucesso!";
        }
    }

    public function editar()
    {
        // $joinUnidade  = "INNER JOIN parceiroRepresentante ON parceiroRepresentante.codigo_representacao = unidade.codigo";
        $whereUnidade = "";

        if (!$this->VerificaAction(100)) {
            if ($_SESSION['userData']['tipo_entidade'] == 4) {
                $whereUnidade = " and parceiroRepresentante.codigo_parceiro = " . $_SESSION['dataEntidade'][0]['codigoEntidade'];
            } else {
                if ($this->auth->userData('tipo_usuario') > 2) {
                    $whereUnidade = " and unidade.codigo = " . $_SESSION['dataEntidade'][0]['codigoEntidade'];
                }

                if ($this->auth->userData('tipo_usuario') <= 2) {
                    $whereUnidade = null;
                }
            }
        }

        $unidade = new unidadeModel();
        $listaUnidade = $unidade->consultaUnidade(null, array('unidade.codigo' => '', 'unidade.nome' => ''), null, null, 'unidade.codigo != 0 and unidade.status != 2', $whereUnidade, 'unidade.codigo desc', null);
        $dados['listaUnidade'] = $listaUnidade;

        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        $dados['listaEstado'] = $listaEstado;

        $ramoAtividade = new ramoAtividadeModel();
        $listaRamoAtividade = $ramoAtividade->consultaRamoAtividade(null, null, null, null, null, null, 'nome ASC', null);
        $dados['listaRamoAtividade'] = $listaRamoAtividade;

        $percepcao = new percepcaoPedidoModel();
        $listaPercepcaoPedido = $percepcao->consultaPercepcaoPedido(null, null, null, null, null, null, null, null);
        $dados['listaPercepcaoPedido'] = $listaPercepcaoPedido;

        $db = new prospectModel();

        if ($this->getParam('status') < 7) {
            $listaIndicacao = $db->editarProspect(null, null, null, null, 'prospect.codigo =' . $this->getParam('cod'), null, null, 1);
            $dados['listaIndicados'] = $listaIndicacao;
        }

        if ($this->getParam('status') >= 7) {
            $listaIndicacao = $db->editarProspect(null, null, null, null, 'prospect.codigo =' . $this->getParam('cod'), null, null, 1);
            $dados['listaIndicados'] = $listaIndicacao;

            $responsavelProspect = new responsavelProspectModel();
            $listaResponsavel = $responsavelProspect->consultaResponsavelProspectPedido(null, null, null, null, 'prospect.codigo =' . $this->getParam('cod'), null, null, null);
            $dados['listaResponsavel'] = $listaResponsavel;

            $contabilidade = new contabilidadeModel();
            $listaContabilidade = $contabilidade->consultaContabilidade(null, null, null, null, 'contabilidade.status = 1', null, 'nomeContabilidade ASC', null);
            $dados['listaContabilidade'] = $listaContabilidade;
        }

        $concorrentes = new concorrentesModel();
        $listaConcorrentes = $concorrentes->consultaConcorrentes(null, null, null, null, null, null, null, null);
        $dados['listaConcorrente'] = $listaConcorrentes;

        $whereFuncionario = "funcionario.status != 2 AND funcionario.codigo_unidade = {$listaIndicacao[0]['codigoUnidade']} AND (codigo_cargo = 5  OR funcionario.vendedor = 1)";
        $funcionario = new funcionarioModel();
        $listaFuncionario = $funcionario->consultaFuncionario(null, null, null, null, $whereFuncionario, null, null, null);
        $dados['listaFuncionario'] = $listaFuncionario;

        $this->view('prospectAlt', $dados);
    }

    public function alterar()
    {
        $this->VerificaAcao(3);
        $conversor = new conversaoHelper();
        $valorPrevistoInsert = (isset($_POST['valorPrevistro']) && !empty($_POST['valorPrevistro']) ? $conversor->Moeda($_POST['valorPrevistro']) : 0);
        $valorPrevistroTreinamento = (isset($_POST['valorPrevistroTreinamento']) && !empty($_POST['valorPrevistroTreinamento']) ? $conversor->Moeda($_POST['valorPrevistroTreinamento']) : 0);

        if ($this->getParam('situacao') == 1) {
            $validaCnpjCpfResponsavel = new validaCnpjCpfHelper($_POST['cpfCnpj']);
            $model = new Model();
            $whereConsultor = "codigo > 0 and codigo = {$_POST['vendedor']}";
            $verificaConsultor = $model->read(null, null, 'funcionario', null, $whereConsultor);

            if (count($verificaConsultor) < 1) {
                echo "/Vendedor não informado!";
                exit;
            }

            $post_cpfCnpj = trim($_POST['cpfCnpj']);

            if ($post_cpfCnpj != "") {
                if ($validaCnpjCpfResponsavel->valida() != true) {
                    echo "/Preencha corretamete o CPF-CNPJ!";
                    exit;
                }
            }

            $post_cliente = trim($_POST['cliente']);

            if ($post_cliente == "") {
                echo "/Preencha o campo cliente!";
                exit;
            }

            $post_responsavel = trim($_POST['responsavel']);

            if ($post_responsavel == "") {
                echo "/Preencha o campo responsável!";
                exit;
            }

            $post_email = trim($_POST['email']);

            if ($post_email == "") {
                echo "/Preencha o campo email!";
                exit;
            }

            $post_telefone = trim($_POST['telefone']);

            if ($post_telefone == "") {
                echo "/Preencha o campo telefone!";
                exit;
            } else {
                $db = new responsavelProspectModel();
                $db->update(
                    null,
                    array(
                        "data_alt" => $this->DataHora(),
                        "nome_responsavel" => strip_tags($_POST['responsavel'])
                    ),
                    "codigo=" . $this->getParam('codResp')
                );

                $camposC = array(
                    "data_alt" => $this->DataHora(),
                    "nome_cliente" => strip_tags($_POST['cliente']),
                    "tipo_pessoa" => strip_tags($_POST['tipo_pessoa']),
                    "fone" => strip_tags($_POST['telefone']),
                    "endereco" => strip_tags($_POST['endereco']),
                    "numero" => strip_tags($_POST['numero']),
                    "cep" => strip_tags($_POST['cep']),
                    "bairro" => strip_tags($_POST['bairro']),
                    "email" => strip_tags($_POST['email']),
                    "cidade_codigo" => ($_POST['cidade']),
                    "observacao" => strip_tags($_POST['observacao']),
                    "codigo_ramo_atividade" => ($_POST['ramoAtividade']),
                    "codigo_concorrente" => ($_POST['concorrente'])
                );

                if ($_POST['vendedor'] != null) {
                    $camposC["codigo_vendedor"] = $_POST['vendedor'];
                }

                //caso tenha sido selecionado uma nova revenda é acrescentado mais este dado junto com o arrays dos que serão atualizados no banco
                if (!is_null($_POST['unidade'])) {
                    $camposC["codigo_unidade"] = $_POST['unidade'];

                    $db = new eventosProspectModel();
                    $db->insert(null, array(
                        "data_cad" => $this->DataHora(),
                        "codigo_entidade" => $_POST['unidade'],
                        "codigo_usuario" => $_SESSION['userData']['codigo'],
                        "codigo_prospect" => $this->getParam('cod'),
                        "codigo_pedido" => $this->getParam('pedido'),
                        "titulo" => "Prospect Alterado",
                        "descricao" => "Foi mudado a revenda responsável por este prospect.",
                        "codigo_status" => $this->getParam('status'),
                        "data_prevista" => '',
                        "tipo_evento" => 1,
                        "status" => 1
                    ));
                }

                $db = new prospectModel();
                $camposC["cnpj_cpf"] = $_POST['cpfCnpj'];
                $db->update(null, $camposC, "codigo=" . $this->getParam('cod'));

                $db = new propostaModel();
                $db->update(
                    null,
                    array(
                        "codigo_percepcao" => $_POST['percepcao'],
                        "data_previsao_fechamento" => $this->converteData->ConvDate($_POST['dataPrevista']),
                        "valor_previsto" => $valorPrevistoInsert,
                        "valorPrevistroTreinamento" => $valorPrevistroTreinamento,
                    ),
                    "codigo=" . $this->getParam('pedido')
                );
            }
        } else if ($this->getParam('situacao') == 2) {
            //* Validações do formulário
            $ver = new verificaModel();
            $emailEmpresa = $ver->ValidaEmail($email = "{$_POST['email']}");
            $emailResponsavel = $ver->ValidaEmail($email = "{$_POST['emailResponsavel']}");

            //verifica se foi informado uma contabilidade temp
            if ($_POST['contabilidade'] == 0 && trim($_POST['contabilidadeTemp']) != '') {
                $contadorTemp = $_POST['contabilidadeTemp'];
            } else {
                $contadorTemp = '';
            }

            $validaCnpjCpfResponsavel = new validaCnpjCpfHelper($_POST['cpfCnpj']);
            $model = new Model();
            $whereConsultor = "codigo > 0 and codigo = {$_POST['vendedor']}";
            $verificaConsultor = $model->read(null, null, 'funcionario', null, $whereConsultor);

            if (count($verificaConsultor) < 1) {
                echo "/Vendedor não informado!";
                exit;
            }

            if ($verificaConsultor[0]['tipo_entidade'] == 1 && $verificaConsultor[0]['codigo_unidade'] == 1) {
                if ($validaCnpjCpfResponsavel->valida() != true) {
                    echo "/Preencha corretamete o CPF-CNPJ!";
                    exit;
                }
            } else {
                if (trim($_POST['cpfCnpj']) != "") {
                    if ($validaCnpjCpfResponsavel->valida() != true) {
                        echo "/Preencha corretamete o CPF-CNPJ!";
                        exit;
                    }
                }
            }

            $post_cliente = trim($_POST['cliente']);

            if ($post_cliente == "") {
                echo "/Preencha o campo Nome Razão Socia!";
                exit;
            }

            if (!isset($_POST['pessoa'])) {
                echo "/Selecione o tipo de Pessoa!";
                exit;
            }

            $post_cpfCnpj = trim($_POST['cpfCnpj']);

            if ($post_cpfCnpj == "") {
                echo "/Preencha o campo CNPJ ou CPF!";
                exit;
            }

            $post_endereco = trim($_POST['endereco']);

            if ($post_endereco == "") {
                echo "/Preencha o campo Endereço!";
                exit;
            }

            $post_numero = trim($_POST['numero']);

            if ($post_numero == "") {
                echo "/Preencha o campo Número!";
                exit;
            }

            $post_cep = trim($_POST['cep']);

            if ($post_cep == "") {
                echo "/Preencha o campo CEP!";
                exit;
            }

            $post_bairro = trim($_POST['bairro']);

            if ($post_bairro == "") {
                echo "/Preencha o campo Bairro!";
                exit;
            }

            $post_telefone = trim($_POST['telefone']);

            if ($post_telefone == "") {
                echo "/Preencha o campo Telefone!";
                exit;
            }

            $post_email = trim($_POST['email']);

            if ($post_email == "") {
                echo "/Preencha o campo E-mail!";
                exit;
            }

            if ($emailEmpresa == false) {
                echo "/O email da empresa está inválido!";
                exit;
            }

            $post_nomeResponsavel = trim($_POST['nomeResponsavel']);

            if ($post_nomeResponsavel == "") {
                echo "/Preencha o campo Nome Responsável!";
                exit;
            }

            $post_rgResponsavel = trim($_POST['rgResponsavel']);

            if ($post_rgResponsavel == "") {
                echo "/Preencha o campo Rg do Responsável!";
                exit;
            }

            $post_cpfResponsavel = trim($_POST['cpfResponsavel']);

            if ($post_cpfResponsavel == "") {
                echo "/Preencha o campo CPF do Responsável!";
                exit;
            }

            $post_celularResponsavel = trim($_POST['celularResponsavel']);

            if ($post_celularResponsavel == "") {
                echo "/Preencha o campo Celular do Responsável!";
                exit;
            }

            $post_emailResponsavel = trim($_POST['emailResponsavel']);

            if ($post_emailResponsavel == "") {
                echo "/Preencha o campo E-mail do Responsável!";
                exit;
            }

            if ($emailResponsavel == false) {
                echo "/O email do responsável está inválido!";
                exit;
            }

            $post_emailResponsavel = trim($_POST['emailResponsavel']);

            if ($post_emailResponsavel == "") {
                echo "/Favor informe o vendedor!";
                exit;
            }

            if (isset($_POST['cliente'])) {
                $camposC = array(
                    "data_alt" => $this->DataHora(),
                    "nome_cliente" => strip_tags($_POST['fantasia']),
                    "nome_cliente_razao" => strip_tags($_POST['cliente']),
                    "cnpj_cpf" => strip_tags($_POST['cpfCnpj']),
                    "tipo_pessoa" => strip_tags($_POST['tipo_pessoa']),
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
                    "regime_tributario" => $_POST['regimeTributario'],
                    "codigo_status" => 7,
                    "nome_contador_temp" => strip_tags($contadorTemp)
                );

                if ($_POST['vendedor'] != null) {
                    $camposC["codigo_vendedor"] = $_POST['vendedor'];
                }

                //caso tenha sido selecionado uma nova revenda é acrescentado mais este dado junto com o arrays dos que serão atualizados no banco
                if (!is_null($_POST['unidade'])) {
                    $camposC["codigo_unidade"] = $_POST['unidade'];

                    $db = new eventosProspectModel();
                    $db->insert(null, array(
                        "data_cad" => $this->DataHora(),
                        "codigo_entidade" => $revenda,
                        "codigo_usuario" => $_SESSION['userData']['codigo'],
                        "codigo_prospect" => $this->getParam('cod'),
                        "codigo_pedido" => $this->getParam('pedido'),
                        "titulo" => "Prospect Alterado",
                        "descricao" => "Foi mudado a revenda responsável por este prospect.",
                        "codigo_status" => $this->getParam('status'),
                        "data_prevista" => '',
                        "tipo_evento" => 1,
                        "status" => 1
                    ));
                }

                $db = new prospectModel();
                $camposC["cnpj_cpf"] = $_POST['cpfCnpj'];
                $db->update(null, $camposC, "codigo=" . $this->getParam('cod'));

                $db = new propostaModel();
                $db->update(
                    null,
                    array(
                        "codigo_percepcao" => $_POST['percepcao'],
                        "data_previsao_fechamento" => $this->converteData->ConvDate($_POST['dataPrevista']),
                        "valor_previsto" => $valorPrevistoInsert,
                        "valorPrevistroTreinamento" => $valorPrevistroTreinamento,
                    ),
                    "codigo=" . $this->getParam('pedido')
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
            }
        }

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($this->auth->userData('email'), 'ALTERAÇÃO', 'ALTEROU INFORMAÇÕES DO PROSPECT CÓDIGO: ' . $this->getParam('cod'));

        echo "!2/Alteração efetuada com sucesso!";
    }

    public function prospectar()
    {
        if ($this->auth->userData('codigo_funcionario') != $this->getParam('vendedor') && $this->VerificaAction(27) == false) {
            echo "/Somente o vendedor vinculado tem permissão para prospecta-lo!";
            exit;
        } else {
            $db = new prospectModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_status" => 2,
                    "codigo_vendedor" => $_SESSION['userData']['codigo_funcionario']
                ),
                "codigo=" . $this->getParam('cod')
            );

            $db = new eventosProspectModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                "codigo_usuario" => $_SESSION['userData']['codigo'],
                "codigo_prospect" => $this->getParam('cod'),
                "codigo_pedido" => $this->getParam('pedido'),
                "titulo" => "O cliente indicado foi prospectado",
                "descricao" => "A partir de agora o processo de negociação pode ser iniciado.",
                "codigo_status" => 2,
                "data_prevista" => '',
                "tipo_evento" => 1,
                "status" => 1
            ));

            $db = new propostaModel();
            $db->update(null, array(
                "data_alt" => $this->DataHora(),
                "codigo_status" => 2
            ), 'codigo =' . $this->getParam('pedido'));

            // $this->enviaEmailParceiro($this->getParam('cod'), 'aceitou', null, 2);

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'O CLIENTE CÓDIGO: ' . $this->getParam('cod') . ' FOI PROSPECTADO');

            echo "!2/Cliente prospectado com sucesso!";
        }
    }

    public function recusarIndicacao()
    {
        if ($_POST['observacao'] == "") {
            echo "/Informe o motivo da recussão!";
            exit;
        } else {
            $db = new prospectModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "motivo_recusao" => strip_tags($_POST['observacao']),
                    "codigo_status" => 15
                ),
                "codigo=" . $this->getParam('cod')
            );

            $db = new eventosProspectModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => $_SESSION['dataEntidade'][0]['codigoEntidade'],
                "codigo_usuario" => $_SESSION['userData']['codigo'],
                "codigo_prospect" => $this->getParam('cod'),
                "codigo_pedido" => $this->getParam('pedido'),
                "titulo" => "A indicação de prospect foi recusada pela revenda",
                "descricao" => strip_tags($_POST['observacao']),
                "codigo_status" => 15,
                "data_prevista" => '',
                "tipo_evento" => 1,
                "status" => 1
            ));

            $this->enviaEmailParceiro($this->getParam('cod'), 'recusou', 'msgRespostaIndicacaoProspect', 2);

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'REVENDA REJEITOU CLIENTE INDICADO PELA REVENDA: ' . $this->getParam('cod'));

            echo "!1/Ação efetuada com sucesso!";
        }
    }

    private function enviaEmailParceiro($codigoProspect, $resposta, $msgAcao, $codigoAcao)
    {

        //consulta dados do prospect
        $prospect = new prospectModel();
        $infoProspect = $prospect->consultaEnviaEmail(null, null, null, null, 'prospect.codigo=' . $codigoProspect, null, null, null);

        if ($infoProspect[0]['tipo_entidade_indicador'] == 1) {
            $tipoEntidade = 'unidade';
        }

        if ($infoProspect[0]['tipo_entidade_indicador'] == 2) {
            $tipoEntidade = 'cliente';
        }

        if ($infoProspect[0]['tipo_entidade_indicador'] == 3) {
            $tipoEntidade = 'contabilidade';
        }

        if ($infoProspect[0]['tipo_entidade_indicador'] == 4) {
            $tipoEntidade = 'parceiro';
        }

        $consultaEntidade = new Model();
        $listaconsultaEntidade = $consultaEntidade->read(
            null,
            array(
                "" . $tipoEntidade . ".nome" => ""
            ),
            $tipoEntidade,
            null,
            'codigo =' . $infoProspect[0]['codigo_entidade_indicador'],
            null,
            null,
            null
        );

        //consulta mensagem que ta no arquivo webconfig.json
        $notifica = model::configuracao()[$msgAcao];

        //altera as variaveis da mensagem com os dados da revenda e do parceiro
        $parametrosConteudo = array(
            'RnomeRevendaR' => $infoProspect[0]['nomeUnidade'],
            'RnomeParceiroR' => $listaconsultaEntidade[0]['nome'],
            'RclienteR' => $infoProspect[0]['nomeProspect'],
            'RrespostaR' => $resposta
        );

        $conteudoPronto = str_replace(array_keys($parametrosConteudo), array_values($parametrosConteudo), $notifica);

        //verifica se ta habilitado a opção de mandar email ou sms de notficacao
        if ($notifica['enviarEmail'] == true && $infoProspect[0]['emailParceiro'] != null) {
            $emailEnvia = array($infoProspect[0]['emailParceiro']);
        } else {
            $emailEnvia = null;
        }

        if ($notifica['enviarSms'] == true && $infoProspect[0]['celularParceiro'] != null) {
            $celularEnvia = array($infoProspect[0]['celularParceiro']);
        } else {
            $celularEnvia = null;
        }

        //chama o helper de mandar email
        $email = new notificacaoHelper();
        $email->enviar(
            $codigoAcao,
            $conteudoPronto['assunto'],
            $conteudoPronto['titulo'],
            $conteudoPronto['msgEmail'],
            $conteudoPronto['msgSms'],
            $emailEnvia,
            $celularEnvia
        );
    }

    public function imprimirFiltroProspect()
    {
        $filtro = "";

        //só passa pela condição dos filtros caso o filtro esteja ativo

        $conversao = new conversaoHelper();

        $filtrosPesquisa = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        if ($filtrosPesquisa["codigoPedido"] != '' && $filtrosPesquisa["codigoProspect"] != '') {
            $filtro .= " and pedido.codigo = {$filtrosPesquisa["codigoPedido"]} and prospect.codigo = {$filtrosPesquisa["codigoProspect"]}";
        } elseif ($filtrosPesquisa["codigoPedido"] != '' && empty($filtrosPesquisa["codigoProspect"])) {
            $filtro .= " and pedido.codigo = {$filtrosPesquisa["codigoPedido"]}";
        } elseif (empty($filtrosPesquisa["codigoPedido"]) && $filtrosPesquisa["codigoProspect"] != '') {
            $filtro .= " and prospect.codigo = {$filtrosPesquisa["codigoProspect"]}";
        } else {
            if ($filtrosPesquisa["buscarProspect"] != "") {
                $filtro .= " and prospect.nome_cliente LIKE '%" . trim($filtrosPesquisa["buscarProspect"]) . "%'";
            }

            if ($filtrosPesquisa['unidade'] != "") {
                $filtro .= " and prospect.codigo_unidade =" . $filtrosPesquisa['unidade'];
            }
            if ($filtrosPesquisa['vendedor'] != 0) {
                $filtro .= " and prospect.codigo_vendedor =" . $filtrosPesquisa['vendedor'];
            }
            if ($filtrosPesquisa['statusProspect'] != "") {
                $filtro .= " and prospect.codigo_status =" . $filtrosPesquisa['statusProspect'];
            }
            if ($filtrosPesquisa['concorrente'] != "") {
                $filtro .= " and prospect.codigo_concorrente =" . $filtrosPesquisa['concorrente'];
            }
            if ($filtrosPesquisa['cidade'] != "") {
                $filtro .= " and prospect.cidade_codigo =" . $filtrosPesquisa['cidade'];
            }
            if ($filtrosPesquisa['fechamentoPositivo'] != "") {
                $filtro .= " and prospect.codigo_motivo_fechamento =" . $filtrosPesquisa['fechamentoPositivo'];
            }
            if ($filtrosPesquisa['fechamentoNegativo'] != "") {
                $filtro .= " and prospect.codigo_motivo_fechamento =" . $filtrosPesquisa['fechamentoNegativo'];
            }
            if ($filtrosPesquisa['cliente'] != "") {
                $filtro .= " and prospect.codigo =" . $filtrosPesquisa['cliente'];
            }
            if ($filtrosPesquisa['statusProposta'] != "") {
                $filtro .= " and pedido.codigo_status =" . $filtrosPesquisa['statusProposta'];
            }
            if ($filtrosPesquisa['aplicativo'] != "") {
                $filtro .= " and itensPedido.codigo_produto ='" . $filtrosPesquisa['aplicativo'] . "'";
            }
            if ($filtrosPesquisa['dataCadDe'] != "") {
                $filtro .= " and DATE(prospect.data_cad) >='" . $this->converteData->ConvDataAmericano($filtrosPesquisa['dataCadDe']) . "'";
            }
            if ($filtrosPesquisa['dataCadAte'] != "") {
                $filtro .= " and DATE(prospect.data_cad) <='" . $this->converteData->ConvDataAmericano($filtrosPesquisa['dataCadAte']) . "'";
            }
            if ($filtrosPesquisa['validacaoDe'] != "") {
                $filtro .= " and DATE(pedidoValidado.dataValidacao) >='" . $this->converteData->ConvDataAmericano($filtrosPesquisa['validacaoDe']) . "'";
            }
            if ($filtrosPesquisa['validacaoAte'] != "") {
                $filtro .= " and DATE(pedidoValidado.dataValidacao) <='" . $this->converteData->ConvDataAmericano($filtrosPesquisa['validacaoAte']) . "'";
            }
            if ($filtrosPesquisa['tipoValidacao'] != "") {
                $filtro .= " and pedidoValidado.tipoValidacao =" . $filtrosPesquisa['tipoValidacao'];
            }
            if ($filtrosPesquisa['ramoAtividade'] != "") {
                $filtro .= " and prospect.codigo_ramo_atividade =" . $filtrosPesquisa['ramoAtividade'];
            }
            if ($filtrosPesquisa['percepcao'] != "") {
                $filtro .= " and pedido.codigo_percepcao =" . $filtrosPesquisa['percepcao'];
            }
            if ($filtrosPesquisa['contabilidade'] != "") {
                $filtro .= " and prospect.codigo_contabilidade =" . $filtrosPesquisa['contabilidade'];
            }
            if ($filtrosPesquisa['regimeTributario'] != "") {
                $filtro .= " and prospect.regime_tributario =" . $filtrosPesquisa['regimeTributario'];
            }
        }


        //fim do filtro de busca

        //se o usuário for do tipo MASTER visualiza tudo.
        if ($this->auth->userData('tipo_usuario') <= 2) {
            $where = null;
        }
        //se o usuário for do tipo MASTER REPRESENTANTE, MASTER CLIENTE, MASTER CONTADOR ou MASTER PARCEIRO visualiza tudo da sua representação.
        elseif ($this->auth->userData('tipo_usuario') > 2 && $this->auth->userData('tipo_usuario') < 7) {
            $where = ' and prospect.codigo_unidade =' . $_SESSION['dataEntidade'][0]['codigoEntidade'];
        } else {
            $where = ' and prospect.codigo_unidade =' . $_SESSION['dataEntidade'][0]['codigoEntidade'] . ' and prospect.codigo_vendedor =' . $this->auth->userData('codigo_funcionario') . ' and prospect.codigo != 0'; //só é feito a consulta se a entidade logada for parceiro e só retorna as indicações do mesmo
        }
        $db = new prospectModel();
        $dados['listaIndicados'] = $db->consultaProspectFiltroImprimir(null, null, null, null, 'prospect.status != 2' . $where, $filtro, 'pedido.codigo DESC', null);

        $renderiza = new renderHtmlHelper();
        $conteudo = $renderiza->render('templateRelatorio/prospect/relatorioFiltroProspect', $dados);

        $pdf = new geraPdfHelper();
        $pdf->gerar($conteudo, 'Relatório Filtro prospect.pdf', 0, 'A4', 'landscape');
    }

    public function geraPDF()
    {
        $codigos = array_unique($_SESSION['idProdutosPdf']);

        $contador = count($codigos);

        for ($i = 0; $i < $contador; $i++) {
            if ($i == 0) {
                $whereProsp .= "prospect.codigo =" . $codigos[$i];
            } else {
                $whereProsp .= " or prospect.codigo =" . $codigos[$i];
            }
        }

        unset($_SESSION['idProdutosPdf']);
        //echo $whereProsp;
        $db = new prospectModel();
        if ($whereProsp != "") { //o parametro where nao pode ser vazio senao lista todos
            $listaIndicacao = $db->consultaProspectFiltro(null, null, null, null, $whereProsp, null, 'prospect.codigo ASC', null);
        }
        foreach ($listaIndicacao as $key => $value) {
            if (!in_array($value['codProspect'], $codigoItens)) {
                $codigoItens[] = $value['codProspect'];

                $linhas .= '
                 <tr>
                   <td>' . $value['codProspect'] . '</td>
                   <td>' . $value['prospect'] . '</td>
                   <td>' . $value['unidade'] . '</td>
                   <td>' . $value['cidade'] . '</td>
                   <td>' . $value['uf'] . '</td>
                   <td>' . $value['telefone'] . '</td>
                   <td>' . $value['status'] . '</td>
                 </tr>';
            }
        }

        //consulta o modelo de relatório no banco
        $db = new modeloDocumentoModel();
        $documento = $db->consultaModeloDocumento(null, null, null, null, 'nome = "modeloRelatorio"', null, 'codigo DESC', 1);
        $template = base64_decode($documento[0]['html']);

        $variaveisDocumento = array(
            "RtituloR" => "Relatório Prospect Rensoftware",
            "RlinhasR" => $linhas
        );

        $relatorio = str_replace(array_keys($variaveisDocumento), array_values($variaveisDocumento), $template);
        //echo $relatorio;


        $exporta = new exportaDadosHelper();
        $exporta->paraPDF($relatorio, 'testeRelatorio.pdf', 'L', 'A4', 'pt', true, 'utf-8', 10, 'arial');
    }

    public function relatorio()
    {
        if ($_SESSION['userData']['codigotipousuario'] <= 2) {
            $this->view('prospect/relatorio');
        } else {
            header("Location: /principal/index/" . date('Y') . "/1");
        }
    }

    public function relatorioRevenda()
    {
        if ($_SESSION['userData']['codigotipousuario'] <= 2) {
            $dataInicial = null;
            $dataFinal = null;
            $valida = false;
            $getUnidade = null;

            $filtro = $this->getQueryStrinParametro($_SERVER[REQUEST_URI]);


            if (empty($filtro["dataInicio"])) {
                $valida[] = true;
            }

            if (empty($filtro["dataFinal"])) {
                $valida[] = true;
            }

            if ($valida) {
                $dataInicial = $this->converteData->ConvDataAmericano($filtro['dataInical']) . " 00:00:00";
                $dataFinal = $this->converteData->ConvDataAmericano($filtro['dataFinal']) . " 23:59:59";

                $prospects = new prospectModel();

                $lista = $prospects->consultaProspectStatus("ped.data_cad BETWEEN '" . $dataInicial . "' AND '" . $dataFinal . "'");

                $listaDescricaoStatus = array_column($lista, "descricaoStatus");
                $dados['listaStatus'] = array_unique($listaDescricaoStatus);

                $dados['listaRevenda'] = $lista;
            } else {
                $dados['listaRevenda'] = null;
            }

            if ($filtro["print"] == "true") {
                $renderiza = new renderHtmlHelper();
                $conteudo = $renderiza->render('templateRelatorio/prospect/relatorioRevenda', $dados);

                $exporta = new exportaDadosHelper();

                $exporta->paraPDF($conteudo, 'relatorioRevenda.pdf', 'P', 'A4', 'pt', true, 'UTF-8', 8, 'arial', 'I');
            } else {
                $this->view('prospect/relatorioLista', $dados);
            }
        } else {
            header("Location: /principal/index/" . date('Y') . "/1");
        }
    }

    public function relatorioData()
    {
        if ($_SESSION['userData']['codigotipousuario'] <= 2) {
            $dataInicial = null;
            $dataFinal = null;
            $unidade = -1;
            $valida = false;

            $filtro = $this->getQueryStrinParametro($_SERVER[REQUEST_URI]);

            if (empty($filtro["dataInicio"])) {
                $valida[] = true;
            }

            if (empty($filtro["dataFinal"])) {
                $valida[] = true;
            }

            if ($valida) {
                $dataInicial = $this->converteData->ConvDataAmericano($filtro['dataInical']) . " 00:00:00";
                $dataFinal = $this->converteData->ConvDataAmericano($filtro['dataFinal']) . " 23:59:59";
                $unidade = $this->converteData->ConvDataAmericano($filtro['unidade']);
                $status = $filtro["st"];

                $_SESSION["linkRelatorioRevenda"] = "/prospects/relatorioRevenda/" . date(Y) . "/24/?dataInical=" . $filtro['dataInical'] . "&dataFinal=" . $filtro['dataFinal'] . "";

                $prospects = new prospectModel();
                $itensPedido = new itensPedidoModel();


                $listaProspect = $prospects->consultaProspect(
                    null,
                    array(
                        "prospect.codigo as codigoProspect" => "",
                        "prospect.nome_cliente as nomeCliente" => "",
                        "prospect.codigo_status" => "",
                        "statusProspect.descricao as descricaoStatus" => "",
                        "statusProspect.cor" => "",
                        "unidade.codigo as codigoRevenda" => "",
                        "unidade.nome as nomeRevenda" => "",
                        "pedido.codigo as codigoPedido" => "",
                        "pedido.data_cad as dataCadastro" => "",


                        "cidade.nome AS nomeCidade" => "",
                        "uf.sigla    AS   uf" => ""
                    ),
                    null,
                    "INNER JOIN statusProspect ON statusProspect.codigo = prospect.codigo_status
                     INNER JOIN unidade ON unidade.codigo = prospect.codigo_unidade
                     LEFT  JOIN pedido ON pedido.codigo_prospect = prospect.codigo
                     INNER JOIN cidade              ON cidade.codigo              = prospect.cidade_codigo
                    INNER JOIN uf                  ON uf.codigo                  = cidade.codigo_uf",
                    "pedido.data_cad BETWEEN '" . $dataInicial . "'",
                    "AND '" . $dataFinal . "' AND unidade.codigo = " . $unidade . " AND pedido.codigo_status = {$status}",
                    "pedido.data_cad DESC",
                    null
                );


                foreach ($listaProspect as $key => $listaPro) {
                    $totais = $itensPedido->consultaItensPedido(
                        null,
                        array(
                            "SUM(itensPedido.valor_adesao) AS adesao" => "",
                            "SUM(itensPedido.valor_mensalidade * qt_licenca) AS mensalidade" => ""

                        ),
                        null,
                        null,
                        "itensPedido.codigo_pedido = {$listaPro["codigoPedido"]}",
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

                $dados['listaProspect'] = $lista;
            } else {
                $dados['listaProspect'] = [];
            }

            if ($filtro["print"] == "true") {
                $renderiza = new renderHtmlHelper();
                $conteudo = $renderiza->render('templateRelatorio/prospect/relatorioPedidoRevenda', $dados);

                $exporta = new exportaDadosHelper();
                $exporta->paraPDF($conteudo, 'relatorioPedidoRevenda.pdf', 'P', 'A4', 'pt', true, 'UTF-8', 8, 'arial', 'I');
            } else {
                $this->view('prospect/relatorioPedido', $dados);
            }
        } else {
            header("Location: /principal/index/" . date('Y') . "/1");
        }
    }

    public function pedidoRevenda()
    {
        if ($_SESSION['userData']['codigotipousuario'] <= 2) {
            $_SESSION["linkPedidoRevenda"] = getallheaders()['Referer'];

            $proposta = new propostaModel();
            $itensPedido = new itensPedidoModel();

            $listaPedido = $proposta->consultaPedido(
                null,
                array(
                    "pedido.codigo" => "",
                    "unidade.nome" => "",
                ),
                null,
                "INNER JOIN prospect            ON prospect.codigo            = pedido.codigo_prospect
            INNER JOIN unidade             ON unidade.codigo             = prospect.codigo_unidade",
                "pedido.codigo = {$this->getParam('codProposta')}",
                null,
                null,
                null
            );

            $listaItens = $itensPedido->consultaItensPedido(
                null,
                array(
                    "itensPedido.qt_licenca     AS qtdLicenca" => "",
                    "itensPedido.valor_adesao   AS valorAdesao" => "",
                    "itensPedido.valor_mensalidade AS valorMensalidade" => "",
                    "aplicativo.nome            AS nomeAplicativo" => "",
                ),
                null,
                "INNER JOIN aplicativo          ON aplicativo.token           = itensPedido.codigo_produto",
                "itensPedido.codigo_pedido = {$this->getParam('codProposta')}",
                null,
                null,
                null
            );


            $dados['listaPedido'] = $listaPedido;

            $dados['listaItens'] = $listaItens;

            $this->view('prospect/pedidoRevenda', $dados);
        } else {
            header("Location: /principal/index/" . date('Y') . "/1");
        }
    }

    public function relatorioMapaConcorrente()
    {
        if ($this->verificaAction(39) == true) {
            if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1) {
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

            $this->view('prospect/relatorioMapaConcorrente', $dados);
        } else {
            header("Location: /principal/index/" . date('Y') . "/1");
        }
    }

    public function relatorioMapaConcorrenteData()
    {
        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1) {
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

        if ($this->verificaAction(39) == true) {
            $dataInicial = null;
            $dataFinal = null;
            $valida = false;
            $getUnidade = null;
            $where = null;

            $filtro = $this->getQueryStrinParametro($_SERVER[REQUEST_URI]);

            $valida[] = true;
            $dataInicial = $this->converteData->ConvDataAmericano($filtro['dataInical']) . " 00:00:00";
            $dataFinal = $this->converteData->ConvDataAmericano($filtro['dataFinal']) . " 23:59:59";
            $where = "pros.data_cad BETWEEN '" . $dataInicial . "' AND '" . $dataFinal . "'";

            if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1) {
                if ($filtro["unidade"] != '') {
                    $where .= " and uni.codigo =" . $filtro['unidade'];
                }
            }

            if ($_SESSION['dataEntidade'][0]['codigoEntidade'] != 1) {
                $where .= " and uni.codigo =" . $_SESSION['dataEntidade'][0]['codigoEntidade'];
            }

            if ($filtro["cidade"] != 0) {
                $where .= " and cd.codigo =" . $filtro['cidade'];
            }

            if ($filtro["estado"] != '') {
                $where .= " and cd.codigo_uf =" . $filtro['estado'];
            }

            if ($valida) {
                $prospects = new prospectModel();

                $lista = $prospects->consultaProspectconcorrente($where);
                $dados['listaConcorrenteConsolidado'] = $prospects->consultaProspectconcorrenteConsolidado($where);

                $listaUnidade = array_column($lista, "nomeUnidade");
                $dados['listaUnidade'] = array_unique($listaUnidade);

                $dados['listaConcorrente'] = $lista;
            } else {
                $dados['listaRevenda'] = null;
            }

            if ($filtro["print"] == "true") {
                $renderiza = new renderHtmlHelper();
                $conteudo = $renderiza->render('templateRelatorio/prospect/relatorioMapaConcorrente', $dados);

                $exporta = new exportaDadosHelper();

                $exporta->paraPDF($conteudo, 'relatorioRevenda.pdf', 'P', 'A4', 'pt', true, 'UTF-8', 8, 'arial', 'I');
            } else {
                $this->view('prospect/relatorioMapaConcorrente', $dados);
            }
        } else {
            header("Location: /principal/index/" . date('Y') . "/1");
        }
    }

    public function relatorioMapaProduto()
    {
        if ($this->verificaAction(40) == true) {
            if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1) {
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

            $this->view('prospect/relatorioMapaProduto', $dados);
        } else {
            header("Location: /principal/index/" . date('Y') . "/1");
        }
    }

    public function relatorioMapaProdutoData()
    {
        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1) {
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

        if ($this->verificaAction(40) == true) {
            $dataInicial = null;
            $dataFinal = null;
            $valida = false;
            $getUnidade = null;
            $where = null;

            $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);

            $valida[] = true;
            $dataInicial = $this->converteData->ConvDataAmericano($filtro['dataInical']) . " 00:00:00";
            $dataFinal = $this->converteData->ConvDataAmericano($filtro['dataFinal']) . " 23:59:59";
            $where = "pros.data_cad BETWEEN '" . $dataInicial . "' AND '" . $dataFinal . "'";

            if ($filtro["unidade"] != '' && $_SESSION['dataEntidade'][0]['codigoEntidade'] = 1) {
                $where .= " and uni.codigo =" . $filtro['unidade'];
            }

            if ($_SESSION['dataEntidade'][0]['codigoEntidade'] != 1) {
                $where .= " and uni.codigo =" . $_SESSION['dataEntidade'][0]['codigoEntidade'];
            }

            if ($filtro["cidade"] != 0) {
                $where .= " and cd.codigo =" . $filtro['cidade'];
            }

            if ($filtro["estado"] != '') {
                $where .= " and cd.codigo_uf =" . $filtro['estado'];
            }

            if ($valida) {
                $prospects = new prospectModel();
                $lista = $prospects->consultaProspectProduto($where);
                $dados['listaProdutoConsolidado'] = $prospects->consultaProspectProdutoConsolidado($where);

                $listaUnidade = array_column($lista, "nomeUnidade");
                $dados['listaUnidade'] = array_unique($listaUnidade);
                $dados['listaConcorrente'] = $lista;
            } else {
                $dados['listaRevenda'] = null;
            }

            if ($filtro["print"] == "true") {
                $renderiza = new renderHtmlHelper();
                $conteudo = $renderiza->render('templateRelatorio/prospect/relatorioMapaProduto', $dados);

                $exporta = new exportaDadosHelper();
                $exporta->paraPDF($conteudo, 'relatorioRevenda.pdf', 'P', 'A4', 'pt', true, 'UTF-8', 8, 'arial', 'I');
            } else {
                $this->view('prospect/relatorioMapaProduto', $dados);
            }
        } else {
            header("Location: /principal/index/" . date('Y') . "/1");
        }
    }

    public function excluir()
    {
        $this->VerificaAcao(72);

        $codigoPedido = $this->descriptografaParametro($this->getParam('pedido'));

        $itemPedido = new itensPedidoModel();
        $itemPedido->delete('codigo_pedido =' . $codigoPedido);

        $anexos = new uploadAnexosModel();
        $anexos->delete('codigo_pedido =' . $codigoPedido);

        $atividadeProspect = new eventosProspectModel();
        $atividadeProspect->delete('codigo_pedido =' . $codigoPedido);

        $pedido = new pedidoModel();
        $pedido->delete('codigo =' . $codigoPedido);

        if ($this->getParam('tipo') == 'prospect') {
            $codigoProspect = $this->descriptografaParametro($this->getParam('prospect'));
            $prospect = new prospectModel();
            $prospect->delete('codigo =' . $codigoProspect);
        }

        $this->setAlertMsg(retornoProcessoHelper::sucesso('Concluído com sucesso', 'Excluído com sucesso', "/prospects/index/{date('Y')}/24"));
    }

    private function atualizarRegistroBaseFacebook()
    {
        $configuracao = model::configuracao()['urlApi']['apiServico'];
        $curlHelper = new serviceCurlHelper();
        $curlHelper->request("{$configuracao}/leadSite/consultaCadastrosFacebook", 'POST', [], ['token_app: pidcVHuKvq2DHJWwvN9hs',]);
    }
}
