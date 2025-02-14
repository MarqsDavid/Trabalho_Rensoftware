<?php

class acompanharPedidoEasyren extends Controller
{
    public function index_Action()
    {
        $lista = $this->Filtros();
        $dados["lista"] = $lista;
        $this->view("Gestor/acompanhamentoPedidoEasyren/index", $dados);
    }

    public function Filtros()
    {
        $_ = null;
        $lista = [];
        $situacao = $this->GetParam("situacao");
        $whereTreinamento = " cliente.codigo > 0 AND cliente.clienteEasyren = 1 AND (assinaturaDigitalCliente.status = 1 OR assinaturaDigitalCliente.status = 4) and clienteParticipaTreinamentoEasyRen = 1 ";
        $wherePadrao = "";

        if ($this->VerificaActionGestor(29) == false && $situacao < 3)
        {
            $situacao = 3;
        }

        $filtros = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        if ($filtros['nome'] != "")
        {
            $conversao = new conversaoHelper();
            $validaseEInteiro = $conversao->isInt($filtros['nome']);

            if ($validaseEInteiro)
            {
                $codigoNumero = $conversao->soNumero($filtros['nome']);

                if ($situacao < 2)
                {
                    $wherePadrao .= " AND (prospect.codigo = {$codigoNumero} OR LIMPA_CPF_CNPJ(prospect.cnpj_cpf) = {$codigoNumero}) ";
                }
                else
                {
                    $wherePadrao .= " AND (cliente.codigo = {$codigoNumero} OR LIMPA_CPF_CNPJ(cliente.cnpjCpf) = {$codigoNumero}) ";
                }
            }
            elseif (is_string($filtros['nome']))
            {
                $nomeBusca = addslashes(trim($filtros['nome']));

                if ($situacao < 2)
                {
                    $wherePadrao .= " AND (prospect.nome_cliente LIKE '%{$nomeBusca}%' OR prospect.nome_cliente_razao LIKE '%{$nomeBusca}%' OR prospect.cnpj_cpf LIKE '%{$nomeBusca}%') ";
                }
                else
                {
                    $wherePadrao .= " AND (cliente.nome LIKE '%{$nomeBusca}%' OR cliente.razao LIKE '%{$nomeBusca}%' OR cliente.cnpjCpf LIKE '%{$nomeBusca}%') ";
                }
            }
        }

        if (!isset($filtros["unidade"]) || $filtros["unidade"] == "")
        {
            $wherePadrao .= " AND unidade.codigo = 1 ";
        }
        else if ($filtros["unidade"] > 0)
        {
            $wherePadrao .= " AND unidade.codigo = {$filtros["unidade"]} ";
        }

        $dataInicial = ($filtros['dataInicial']) ? conversaoHelper::convDataAmericano($filtros['dataInicial']) : date('Y-m-d', strtotime(' -5 month'));
        $dataFinal = ($filtros['dataFinal']) ? conversaoHelper::convDataAmericano($filtros['dataFinal']) : date('Y-m-d');

        $dataAtual = date('Y-m-d', strtotime(' -7 days'));
        $dataInicialDefault = $dataInicial;
        if ($dataInicialDefault < $dataAtual)
        {
            $dataInicialDefault = $dataAtual;
        }

        switch ($situacao)
        {
            case 2:
                $wherePedido2 = " cliente.codigo > 0 AND cliente.clienteEasyren = 1 AND statusCompraErpWeb = 1 and clienteParticipaTreinamentoEasyRen = 1 AND (motivoCancelamento = 0 or motivoCancelamento is null) AND assinaturaDigitalCliente.status != 1 AND assinaturaDigitalCliente.status != 4 ";
                $wherePedido2 .= $wherePadrao;
                $wherePedido2 .= " AND date(assinaturaDigitalCliente.data_geracao) between '{$dataInicial}' and '{$dataFinal}'";

                $pedidoModel = new clienteModel();
                $lista = $pedidoModel->ClientesTreinamentoEasyRen($wherePedido2);
                break;

            case 3:
                $whereTreinamento .= " AND cliente.statusTreinamento = 0 AND cliente.dataInicioTreinamento IS NULL ";
                $whereTreinamento .= $wherePadrao;
                $whereTreinamento .= " AND date(assinaturaDigitalCliente.data_geracao) between '{$dataInicial}' and '{$dataFinal}' AND cliente.status = 1 ";

                $clienteModel = new clienteModel();
                $lista = $clienteModel->ClientesTreinamentoEasyRen($whereTreinamento);

                break;

            case 4:
                if ($filtros['moduloTreinamento'] > 0)
                {
                    $wherePadrao .= " AND cliente.statusTreinamento = {$filtros['moduloTreinamento']} ";
                }

                $whereTreinamento .= " AND cliente.dataInicioTreinamento IS NOT NULL AND cliente.dataFimTreinamento IS NULL ";
                $whereTreinamento .= $wherePadrao;
                $whereTreinamento .= " AND date(assinaturaDigitalCliente.data_geracao) between '{$dataInicial}' and '{$dataFinal}' AND cliente.status = 1 ";

                $clienteModel = new clienteModel();
                $lista = $clienteModel->ClientesTreinamentoEasyRen($whereTreinamento);
                break;

            case 5:
                $whereTreinamento .= " AND cliente.dataInicioTreinamento IS NOT NULL AND cliente.dataFimTreinamento IS NOT NULL ";
                $whereTreinamento .= $wherePadrao;
                $whereTreinamento .= " AND date(assinaturaDigitalCliente.data_geracao) between '{$dataInicial}' and '{$dataFinal}' AND cliente.status = 1 ";

                $clienteModel = new clienteModel();
                $lista = $clienteModel->ClientesTreinamentoEasyRen($whereTreinamento);
                break;

            default:
                $wherePedido = " pedido.codigo > 0 AND pedido.pedidoEasyRen = 's' AND pedido.codigo_status = 7 ";
                $wherePedido .= $wherePadrao;
                $wherePedido .= " AND date(pedido.data_cad) between '{$dataInicialDefault}' and '{$dataFinal}' ";

                $pedidoModel = new pedidoModel();
                $lista = $pedidoModel->ClientesAguardandoFaturamentoEasyren($wherePedido);
                break;
        }

        return $lista;
    }

    public function IniciarTreinamentoCliente()
    {
        $notification = new GestorSession();
        $dados = [
            "statusTreinamento" => 1,
            "dataInicioTreinamento" => date("Y-m-d"),
            "usuarioInicioTreinamento" => $this->authUserData("codigoFuncionario"),
        ];

        if ($this->VerificaActionGestor(28) == false)
        {
            echo $notification->toastErro("Erro", "Você não tem permissão para realizar esta ação", 4000)->toastShow();
            exit;
        }

        try
        {
            $clienteModel = new clienteModel();
            $clienteModel->update(null, $dados, " codigo = {$_POST['codigo_cliente']} ");

            echo $notification->toastSucesso('Sucesso', "Atualizado com sucesso")->redirect($_SERVER['HTTP_REFERER'])->toastShow();
        }
        catch (\Exception $e)
        {
            echo $notification->toastErro("Erro", "Falha ao gravar informações", 4000)->toastShow();
        }
    }

    public function buscarTitulosAbertosQuitados()
    {
        $_ = null;
        $tipo = $this->GetParam('tipo');
        $codigo = $_POST['codigoParametro']['cliente'];
        $model = new Model();
        $where = "vc.codigo_cliente = {$codigo}";

        if ($tipo == 'quitado')
        {
            $where .= " and (vc.dataPagamento IS NOT NULL) ";
        }

        if ($tipo == 'aberto')
        {
            $where .= " and (vc.dataPagamento is null or vc.dataPagamento = '0000-00-00') ";
        }

        $dados = $model->read($_, [
            "date_format(vc.emissao,'%d/%m/%Y') emissao" => "",
            "vc.valor valor" => "",
            "date_format(vc.vencimento,'%d/%m/%Y') vencimento" => "",
            "date_format(vc.dataPagamento,'%d/%m/%Y') dataPagamento" => "",
        ], "VIEW_controleFinanceiro vc", $_,
            $where);

        if (
            ($dados[0]['emissao'] == null &&
                $dados[0]['valor'] == null &&
                $dados[0]['vencimento'] == null &&
                $dados[0]['dataPagamento'] == null)
        )
        {
            echo json_encode([]);
        }
        else
        {
            foreach ($dados as $key => $value)
            {
                $dados[$key]['valor'] = number_format($value['valor'], 2, ',', '.');
                $dados[$key]['emissao'] = $value['emissao'] ? $value['emissao'] : '';
                $dados[$key]['vencimento'] = $value['vencimento'] ? $value['vencimento'] : '';
                $dados[$key]['dataPagamento'] = $value['dataPagamento'] ? $value['dataPagamento'] : '';
            }
            echo json_encode($dados);
        }
    }

    public function FinalizarTreinamentoCliente()
    {
        $notification = new GestorSession();
        $dados = [
            "statusTreinamento" => 7,
            "dataFimTreinamento" => date("Y-m-d"),
            "usuarioFimTreinamento" => $this->authUserData("codigoFuncionario"),
        ];

        if ($this->VerificaActionGestor(27) == false)
        {
            echo $notification->toastErro("Erro", "Você não tem permissão para realizar esta ação", 4000)->toastShow();
            exit;
        }

        try
        {
            $clienteModel = new clienteModel();
            $clienteModel->update(null, $dados, " codigo = {$_POST['codigo_cliente']} ");

            echo $notification->toastSucesso('Sucesso', "Atualizado com sucesso")->redirect($_SERVER['HTTP_REFERER'])->toastShow();
        }
        catch (\Exception $e)
        {
            echo $notification->toastErro("Erro", "Falha ao gravar informações", 4000)->toastShow();
        }
    }

    public function alterarStatusTreinamento()
    {
        $notification = new GestorSession();
        $codigo = $_POST["codigo_cliente"];
        $dados["statusTreinamento"] = $_POST['modulo'];

        try
        {
            $cliente = new clienteModel();
            $cliente->update(null, $dados, "codigo = {$codigo}");

            echo $notification->toastSucesso('Sucesso', "Atualizado com sucesso")->redirect($_SERVER['HTTP_REFERER'])->toastShow();
        }
        catch (\Exception $e)
        {
            echo $notification->toastErro("Erro", "Falha ao gravar informações", 4000)->toastShow();
        }
    }

    public function observacoes()
    {
        $codigo = $this->GetParam("codigo");
        $where = " observacaoAcompanhamentoPedidoEasyren.status = 1 AND ((observacaoAcompanhamentoPedidoEasyren.status_cliente < 2 AND observacaoAcompanhamentoPedidoEasyren.prospect_codigo = {$codigo}) OR (observacaoAcompanhamentoPedidoEasyren.status_cliente >= 2 AND observacaoAcompanhamentoPedidoEasyren.cliente_codigo = {$codigo})) ";
        $join = " INNER JOIN funcionario ON funcionario.codigo = observacaoAcompanhamentoPedidoEasyren.funcionario_codigo ";

        $obsModel = new observacaoAcompanhamentoPedidoEasyrenModel();
        $lista = $obsModel->ListarTodos($where, $join);

        $dados["lista"] = $lista;

        $this->view("Gestor/acompanhamentoPedidoEasyren/observacoes", $dados);
    }

    public function GravarObservacao()
    {
        $notification = new GestorSession();
        $dados = [
            "status_cliente" => $_POST["situacao"],
            "funcionario_codigo" => $this->authUserData("codigoFuncionario"),
            "observacao" => $_POST["observacao"],
            "dataCadastro" => date("Y-m-d H:i:s"),
        ];

        if (isset($_POST["cliente_codigo"]))
        {
            $dados["cliente_codigo"] = $_POST["cliente_codigo"];
        }
        else
        {
            $dados["prospect_codigo"] = $_POST["prospect_codigo"];
        }

        try
        {
            $obsModel = new observacaoAcompanhamentoPedidoEasyrenModel();
            $obsModel->insert(null, $dados);

            echo $notification->toastSucesso('Sucesso', "Registro salvo com sucesso")->redirect($_SERVER['HTTP_REFERER'])->toastShow();
        }
        catch (\Exception $e)
        {
            echo $notification->toastErro("Erro", "Falha ao salvar registro", 4000)->toastShow();
        }
    }

    public function AtualizarObservacao()
    {
        $notification = new GestorSession();
        $dados = [
            "funcionario_codigo" => $this->authUserData("codigoFuncionario"),
            "status_cliente" => $_POST["situacao"],
            "observacao" => $_POST["observacao"],
            "dataAlteracao" => date("Y-m-d H:i:s"),
        ];

        if (isset($_POST["cliente_codigo"]))
        {
            $dados["cliente_codigo"] = $_POST["cliente_codigo"];
        }
        else
        {
            $dados["prospect_codigo"] = $_POST["prospect_codigo"];
        }

        try
        {
            $obsModel = new observacaoAcompanhamentoPedidoEasyrenModel();
            $obsModel->update(null, $dados, " codigo = {$_POST['codigo']} ");

            echo $notification->toastSucesso('Sucesso', "Registro salvo com sucesso")->redirect($_SERVER['HTTP_REFERER'])->toastShow();
        }
        catch (\Exception $e)
        {
            echo $notification->toastErro("Erro", "Falha ao salvar registro", 4000)->toastShow();
            exit;
        }
    }

    public function DeletarObservacao()
    {
        $notification = new GestorSession();
        $dados = [
            "funcionario_codigo" => $this->authUserData("codigoFuncionario"),
            "status" => 2,
            "dataAlteracao" => date("Y-m-d H:i:s"),
        ];

        try
        {
            $obsModel = new observacaoAcompanhamentoPedidoEasyrenModel();
            $obsModel->update(null, $dados, " codigo = {$_POST['codigo']} ");

            echo $notification->toastSucesso('Sucesso', "Registro removido com sucesso")->redirect($_SERVER['HTTP_REFERER'])->toastShow();
        }
        catch (\Exception $e)
        {
            echo $notification->toastErro("Erro", "Falha ao remover registro", 4000)->toastShow();
            exit;
        }
    }

    public function TotalizadoresCards()
    {
        $lista = [
            "status" => true,
            "totalizadores" => [
                "aguardandoFaturamento" => "0",
                "aguardandoAssinatura" => "0",
                "disponivelTreinamento" => "0",
                "emTreinamento" => "0",
                "encerrouTreinamento" => "0",
            ]
        ];

        $situacao = $this->GetParam("situacao");
        if ($this->VerificaActionGestor(29) == false && $situacao < 3)
        {
            $situacao = 3;
        }

        // Área de filtros

        $filtros = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $whereModulo = '';

        if ($filtros['moduloTreinamento'] > 0)
        {
            $whereModulo .= " AND cliente.statusTreinamento = {$filtros['moduloTreinamento']} ";
        }
        else
        {
            $whereModulo = '';
        }

        $whereUnidade = "";

        if (!isset($filtros["unidade"]) || $filtros["unidade"] == "")
        {
            $whereUnidade = " AND unidade.codigo = 1 ";
        }
        else if ($filtros["unidade"] > 0)
        {
            $whereUnidade = " AND unidade.codigo = {$filtros["unidade"]} ";
        }

        $wherePadraoProspect = '';
        if ($filtros['nome'] != "")
        {
            $conversao = new conversaoHelper();
            $validaseEInteiro = $conversao->isInt($filtros['nome']);

            if ($validaseEInteiro)
            {
                $codigoNumero = $conversao->soNumero($filtros['nome']);
                $wherePadraoProspect .= " AND (prospect.codigo = {$codigoNumero} OR LIMPA_CPF_CNPJ(prospect.cnpj_cpf) = {$codigoNumero}) ";
            }
            elseif (is_string($filtros['nome']))
            {
                $nomeBusca = addslashes(trim($filtros['nome']));
                $wherePadraoProspect .= " AND (prospect.nome_cliente LIKE '%{$nomeBusca}%' OR prospect.nome_cliente_razao LIKE '%{$nomeBusca}%' OR prospect.cnpj_cpf LIKE '%{$nomeBusca}%') ";
            }
        }

        $wherePadraoCliente = '';
        if ($filtros['nome'] != "")
        {
            $conversao = new conversaoHelper();
            $validaseEInteiro = $conversao->isInt($filtros['nome']);

            if ($validaseEInteiro)
            {
                $codigoNumero = $conversao->soNumero($filtros['nome']);
                $wherePadraoCliente .= " AND (cliente.codigo = {$codigoNumero} OR LIMPA_CPF_CNPJ(cliente.cnpjCpf) = {$codigoNumero}) ";
            }
            elseif (is_string($filtros['nome']))
            {
                $nomeBusca = addslashes(trim($filtros['nome']));
                $wherePadraoCliente .= " AND (cliente.nome LIKE '%{$nomeBusca}%' OR cliente.razao LIKE '%{$nomeBusca}%' OR cliente.cnpjCpf LIKE '%{$nomeBusca}%') ";
            }
        }

        /**/
        $dataInicial = ($filtros['dataInicial']) ? conversaoHelper::convDataAmericano($filtros['dataInicial']) : date('Y-m-d', strtotime(' -5 month'));
        /**/
        $dataFinal = ($filtros['dataFinal']) ? conversaoHelper::convDataAmericano($filtros['dataFinal']) : date('Y-m-d');
        /**/
        $whereCliente = "  AND clienteParticipaTreinamentoEasyRen = 1 AND date(assinaturaDigitalCliente.data_geracao) between '{$dataInicial}' and '{$dataFinal}' AND cliente.status = 1 ";
        /**/
        $aguardandoAssinatura = " AND date(assinaturaDigitalCliente.data_geracao) between '{$dataInicial}' and '{$dataFinal}' ";

        /**/
        $pedidoModel = new pedidoModel();
        /**/
        $dataAtual = date('Y-m-d', strtotime(' -7 days'));
        /**/
        $dataInicialDefault = $dataInicial;
        /**/
        if ($dataInicialDefault < $dataAtual)
            /**/
        {
            /**/
            $dataInicialDefault = $dataAtual;
            /**/
        }
        /**/
        $wherePedidoQ = " AND date(pedido.data_cad) between '{$dataInicialDefault}' and '{$dataFinal}' ";
        // FIM - Área de filtros 

        $wherePedido = " pedido.codigo > 0 AND pedido.pedidoEasyRen = 's' AND pedido.codigo_status = 7 " . $wherePedidoQ . $wherePadraoProspect;
        $listaAguardandoFaturamento = $pedidoModel->TotalClientesAguardandoFaturamentoEasyren($wherePedido);
        $lista["totalizadores"]["aguardandoFaturamento"] = count($listaAguardandoFaturamento);

        $clienteModel = new clienteModel();

        $wherePedidoConfirmaAssinatura = " cliente.codigo > 0 AND cliente.clienteEasyren = 1 AND statusCompraErpWeb = 1 and clienteParticipaTreinamentoEasyRen = 1 AND (motivoCancelamento = 0 or motivoCancelamento is null) AND assinaturaDigitalCliente.status != 1 AND assinaturaDigitalCliente.status != 4 " . $aguardandoAssinatura . $wherePadraoCliente . $whereUnidade;
        $listaAguardandoAssinatura = $clienteModel->TotalClientesTreinamentoEasyRen($wherePedidoConfirmaAssinatura);
        $lista["totalizadores"]["aguardandoAssinatura"] = $this->RetornaSoma($listaAguardandoAssinatura);

        $whereTreinamento1 = " cliente.codigo > 0 AND cliente.clienteEasyren = 1 AND cliente.statusTreinamento = 0 AND cliente.dataInicioTreinamento IS NULL AND (assinaturaDigitalCliente.status = 1 OR assinaturaDigitalCliente.status = 4) " . $whereCliente . $wherePadraoCliente . $whereUnidade;
        $listaDisponivelTreinamento = $clienteModel->TotalClientesTreinamentoEasyRen($whereTreinamento1);
        $lista["totalizadores"]["disponivelTreinamento"] = $this->RetornaSoma($listaDisponivelTreinamento);
        //AND cliente.dataFimTreinamento IS NOT NULL AND cliente.dataFimTreinamento IS NULL 
        $whereTreinamento2 = " cliente.codigo > 0 AND cliente.clienteEasyren = 1 AND cliente.dataInicioTreinamento IS NOT NULL AND cliente.dataFimTreinamento IS NULL AND (assinaturaDigitalCliente.status = 1 OR assinaturaDigitalCliente.status = 4) " . $whereCliente . $wherePadraoCliente . $whereModulo . $whereUnidade;
        $listaEmTreinamento = $clienteModel->TotalClientesTreinamentoEasyRen($whereTreinamento2);
        $lista["totalizadores"]["emTreinamento"] = $this->RetornaSoma($listaEmTreinamento);

        $whereTreinamento3 = " cliente.codigo > 0 AND cliente.clienteEasyren = 1 AND dataInicioTreinamento IS NOT NULL AND cliente.dataFimTreinamento IS NOT NULL AND (assinaturaDigitalCliente.status = 1 OR assinaturaDigitalCliente.status = 4) " . $whereCliente . $wherePadraoCliente . $whereUnidade;
        $listaEncerrouTreinamento = $clienteModel->TotalClientesTreinamentoEasyRen($whereTreinamento3);
        $lista["totalizadores"]["encerrouTreinamento"] = $this->RetornaSoma($listaEncerrouTreinamento);

        return $this->Response($lista);
    }

    private function RetornaSoma($arr)
    {
        $soma = 0;
        foreach ($arr as $lv)
        {
            $soma += $lv["total"];
        }

        return $soma;
    }

    private function Response($lista)
    {
        header("content-type: application/json");
        echo json_encode($lista);
        exit;
    }
}
