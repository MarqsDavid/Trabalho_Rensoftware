<?php

// ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class acompanhamentoImplantacao extends Controller
{
    public function filtro()
    {
        $lista = [];
        $conversao = new conversaoHelper();
        $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);
        $filtro["situacao"] = empty($this->GetParam("situacao")) ? 1 : $this->GetParam("situacao");
        $filtro['dataInicial'] = ($filtro['dataInicial']) ? $conversao->ConvDate($filtro['dataInicial']) : date('Y-m-01');
        $filtro['dataFinal'] = ($filtro['dataFinal']) ? $conversao->ConvDate($filtro['dataFinal']) : date('Y-m-t');

        $pedidoModel = new pedidoGestorModel();
        $acompanhamentoImplantacaoModel = new acompanhamentoImplantacaoModel();

        if ($filtro["situacao"] > 2)
        {
            $where = "";

            if (in_array($filtro["situacao"], [8, 9]))
            {
                $where = " DATE(acompanhamentoImplantacao.data_habilitacao_qualificacao) BETWEEN '{$filtro[dataInicial]}' AND '{$filtro[dataFinal]}' ";
            }
            else
            {
                $where = " DATE(acompanhamentoImplantacao.data_habilitacao_implantacao) BETWEEN '{$filtro[dataInicial]}' AND '{$filtro[dataFinal]}' ";
            }

            if ($filtro['filtro'] != '')
            {
                $filtroNumero = $conversao->soNumero($filtro['filtro']);

                if ($filtroNumero && strlen($filtroNumero) > 10 && strlen($filtroNumero) < 18)
                {
                    $where .= " AND (LIMPA_CPF_CNPJ(cliente.cnpjCpf) = {$filtroNumero} OR LIMPA_CPF_CNPJ(prospect.cnpj_cpf) = {$filtroNumero})";
                }
                else
                {
                    $nomeClienteBusca = addslashes(trim($filtro['filtro']));
                    $where .= " AND (cliente.nome LIKE '%{$nomeClienteBusca}%' OR cliente.razao LIKE '%{$nomeClienteBusca}%' OR prospect.nome_cliente LIKE '%{$nomeClienteBusca}%' OR prospect.nome_cliente_razao LIKE '%{$nomeClienteBusca}%') ";
                }
            }

            if (!empty($filtro["pendencia"]) && $filtro["situacao"] == 3)
            {
                $where .= ($filtro["pendencia"] == 1) ? " AND acompanhamentoImplantacao.tem_pendencia = 1 " : " AND acompanhamentoImplantacao.tem_pendencia != 1 ";
            }

            if (!empty($filtro["status_implantacao"]) && $filtro["situacao"] == 6)
            {
                $where .= " AND acompanhamentoImplantacao.status_implantacao = " . $filtro["status_implantacao"];
            }

            $where .= " AND acompanhamentoImplantacao.codigo_status = " . ($filtro["situacao"] - 2);
            $lista = $acompanhamentoImplantacaoModel->listar($where);
        }
        else
        {
            $wherePedido = " pedido.pedidoEasyRen = 'n' AND prospect.codigo_unidade = 1 AND prospect.status = 1 AND DATE(pedidoValidado.dataValidacao) BETWEEN '{$filtro[dataInicial]}' AND '{$filtro[dataFinal]}' ";
            $whereAdendo = " adendo.status = 1 AND cliente.clienteEasyRen = 0 AND cliente.representante_codigo = 1 AND cliente.ativo = 1 AND DATE(adendo.data_alt) BETWEEN '{$filtro[dataInicial]}' AND '{$filtro[dataFinal]}' ";

            if ($filtro["situacao"] == 1)
            {
                $wherePedido .= " AND pedido.codigo_status = 8 ";
                $whereAdendo .= " AND adendo.status_adendo = 1 ";
            }
            else
            {
                $wherePedido .= " AND pedido.codigo_status > 8 AND pedido.codigo_status != 9 ";
                $whereAdendo .= " AND adendo.status_adendo = 2 ";
                $listaClienteHabilitadoImplantacao = $acompanhamentoImplantacaoModel->listarIDClienteHabilitado();
                $listarIDProspectHabilitado = $acompanhamentoImplantacaoModel->listarIDProspectHabilitado();

                if (!empty($listaClienteHabilitadoImplantacao))
                {
                    $whereAdendo .= " AND cliente.codigo NOT IN ({$listaClienteHabilitadoImplantacao}) ";
                }

                if (!empty($listarIDProspectHabilitado))
                {
                    $wherePedido .= " AND prospect.codigo NOT IN ({$listarIDProspectHabilitado}) ";
                }
            }

            if ($filtro['filtro'] != '')
            {
                $filtroNumero = $conversao->soNumero($filtro['filtro']);

                if ($filtroNumero && strlen($filtroNumero) > 10 && strlen($filtroNumero) < 18)
                {
                    $wherePedido .= " AND LIMPA_CPF_CNPJ(prospect.cnpj_cpf) = {$filtroNumero}";
                    $whereAdendo .= " AND LIMPA_CPF_CNPJ(cliente.cnpjCpf) = {$filtroNumero}";
                }
                else
                {
                    $nomeClienteBusca = addslashes(trim($filtro['filtro']));
                    $wherePedido .= " AND (prospect.nome_cliente LIKE '%{$nomeClienteBusca}%' OR prospect.nome_cliente_razao LIKE '%{$nomeClienteBusca}%') ";
                    $whereAdendo .= " AND (cliente.nome LIKE '%{$nomeClienteBusca}%' OR cliente.razao LIKE '%{$nomeClienteBusca}%') ";
                }
            }

            $registroPorPagina = 25;
            $offset = 0;

            if (!empty($filtro["pag"]))
            {
                for ($i = 0; $i < ($filtro["pag"] - 1); $i++)
                {
                    $offset += $registroPorPagina;
                }
            }

            $lista = $pedidoModel->consultaPedidoAdendoControleImplantacao($wherePedido, $whereAdendo, $registroPorPagina, $offset, $filtro);
        }

        echo json_encode($lista);
    }

    public function index_Action()
    {
        $this->view("Gestor/acompanhamentoImplantacao/index");
    }

    public function consultaTotalizadorCard()
    {
        $conversao = new conversaoHelper();
        $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);
        $filtro["situacao"] = empty($this->GetParam("situacao")) ? 1 : $this->GetParam("situacao");
        $filtro['dataInicial'] = ($filtro['dataInicial']) ? $conversao->ConvDate($filtro['dataInicial']) : date('Y-m-01');
        $filtro['dataFinal'] = ($filtro['dataFinal']) ? $conversao->ConvDate($filtro['dataFinal']) : date('Y-m-t');
        $pedidoAprovado = [
            "quantidade" => 0,
            "codigo" => "-1",
            "cor" => "#ffb22b",
            "descricao" => "Pedido Aprovado"
        ];
        $contratoAssinado = [
            "quantidade" => 0,
            "codigo" => "-2",
            "cor" => "#26c6da",
            "descricao" => "Contrato Assinado"
        ];

        $where = " DATE(IF (acompanhamentoImplantacao.codigo_status IN(6,7), acompanhamentoImplantacao.data_habilitacao_qualificacao, acompanhamentoImplantacao.data_habilitacao_implantacao)) BETWEEN '{$filtro[dataInicial]}' AND '{$filtro[dataFinal]}' ";
        $wherePedidoAprovado = " pedido.pedidoEasyRen = 'n' AND prospect.codigo_unidade = 1 AND prospect.status = 1 AND pedido.codigo_status = 8 AND DATE(pedidoValidado.dataValidacao) BETWEEN '{$filtro[dataInicial]}' AND '{$filtro[dataFinal]}' ";
        $whereAdendoCriado = " adendo.status = 1 AND cliente.clienteEasyRen = 0 AND cliente.representante_codigo = 1 AND cliente.status = 1 AND adendo.status_adendo = 1 AND DATE(adendo.data_alt) BETWEEN '{$filtro[dataInicial]}' AND '{$filtro[dataFinal]}'";
        $whereContratoAssinado = " pedido.pedidoEasyRen = 'n' AND prospect.codigo_unidade = 1 AND prospect.status = 1 AND pedido.codigo_status > 8 AND pedido.codigo_status != 9 AND DATE(pedidoValidado.dataValidacao) BETWEEN '{$filtro[dataInicial]}' AND '{$filtro[dataFinal]}' ";
        $whereAdendoAprovado = " adendo.status = 1 AND cliente.clienteEasyRen = 0 AND cliente.representante_codigo = 1 AND cliente.status = 1 AND adendo.status_adendo = 2 AND DATE(adendo.data_alt) BETWEEN '{$filtro[dataInicial]}' AND '{$filtro[dataFinal]}' ";

        if ($filtro['filtro'] != '')
        {
            $filtroNumero = $conversao->soNumero($filtro['filtro']);

            if ($filtroNumero && strlen($filtroNumero) > 10 && strlen($filtroNumero) < 18)
            {
                $where .= " AND (LIMPA_CPF_CNPJ(cliente.cnpjCpf) = {$filtroNumero} OR LIMPA_CPF_CNPJ(prospect.cnpj_cpf) = {$filtroNumero})";
                $wherePedidoAprovado .= " AND (LIMPA_CPF_CNPJ(cliente.cnpjCpf) = {$filtroNumero} OR LIMPA_CPF_CNPJ(prospect.cnpj_cpf) = {$filtroNumero})";
                $whereAdendoCriado .= " AND LIMPA_CPF_CNPJ(cliente.cnpjCpf) = {$filtroNumero}";
                $whereContratoAssinado .= " AND (LIMPA_CPF_CNPJ(cliente.cnpjCpf) = {$filtroNumero} OR LIMPA_CPF_CNPJ(prospect.cnpj_cpf) = {$filtroNumero})";
                $whereAdendoAprovado .= " AND LIMPA_CPF_CNPJ(cliente.cnpjCpf) = {$filtroNumero}";
            }
            else
            {
                $nomeClienteBusca = addslashes(trim($filtro['filtro']));
                $where .= " AND (cliente.nome LIKE '%{$nomeClienteBusca}%' OR cliente.razao LIKE '%{$nomeClienteBusca}%' OR prospect.nome_cliente LIKE '%{$nomeClienteBusca}%' OR prospect.nome_cliente_razao LIKE '%{$nomeClienteBusca}%') ";
                $wherePedidoAprovado .= " AND (cliente.nome LIKE '%{$nomeClienteBusca}%' OR cliente.razao LIKE '%{$nomeClienteBusca}%' OR prospect.nome_cliente LIKE '%{$nomeClienteBusca}%' OR prospect.nome_cliente_razao LIKE '%{$nomeClienteBusca}%') ";
                $whereAdendoCriado .= " AND (cliente.nome LIKE '%{$nomeClienteBusca}%' OR cliente.razao LIKE '%{$nomeClienteBusca}%') ";
                $whereContratoAssinado .= " AND (cliente.nome LIKE '%{$nomeClienteBusca}%' OR cliente.razao LIKE '%{$nomeClienteBusca}%' OR prospect.nome_cliente LIKE '%{$nomeClienteBusca}%' OR prospect.nome_cliente_razao LIKE '%{$nomeClienteBusca}%') ";
                $whereAdendoAprovado .= " AND (cliente.nome LIKE '%{$nomeClienteBusca}%' OR cliente.razao LIKE '%{$nomeClienteBusca}%') ";
            }
        }

        if (!empty($filtro["pendencia"]) && $filtro["situacao"] == 3)
        {
            $validacao = ($filtro["pendencia"] == 1) ? " acompanhamentoImplantacao.tem_pendencia = 1 " : " acompanhamentoImplantacao.tem_pendencia != 1 ";
            $where .= " AND IF (acompanhamentoImplantacao.codigo_status = 1, {$validacao}, acompanhamentoImplantacao.codigo > 0) ";
        }

        if (!empty($filtro["status_implantacao"]) && $filtro["situacao"] == 6)
        {
            $where .= " AND IF (acompanhamentoImplantacao.codigo_status = 4, acompanhamentoImplantacao.status_implantacao = " . $filtro["status_implantacao"] . ", acompanhamentoImplantacao.codigo > 0) ";
        }

        $acompanhamentoImplantacaoModel = new acompanhamentoImplantacaoModel();
        $lista = $acompanhamentoImplantacaoModel->listarContador($where);

        $pedidoModel = new pedidoGestorModel();
        $listaClienteHabilitadoImplantacao = $acompanhamentoImplantacaoModel->listarIDClienteHabilitado();
        $listarIDProspectHabilitado = $acompanhamentoImplantacaoModel->listarIDProspectHabilitado();

        if (!empty($listaClienteHabilitadoImplantacao))
        {
            $whereAdendoAprovado .= " AND cliente.codigo NOT IN ({$listaClienteHabilitadoImplantacao}) ";
        }

        if (!empty($listarIDProspectHabilitado))
        {
            $whereContratoAssinado .= " AND prospect.codigo NOT IN ({$listarIDProspectHabilitado}) ";
        }

        $pedidoAprovado["quantidade"] = $pedidoModel->consultaPedidoAdendoControleImplantacaoTotalizador($wherePedidoAprovado, $whereAdendoCriado);
        $contratoAssinado["quantidade"] = $pedidoModel->consultaPedidoAdendoControleImplantacaoTotalizador($whereContratoAssinado, $whereAdendoAprovado);

        array_push($lista, $pedidoAprovado);
        array_push($lista, $contratoAssinado);
        echo json_encode($lista);
    }

    public function habilitarClienteParaImplantacao()
    {
        $gestorSession = new GestorSession();
        $model = new acompanhamentoImplantacaoModel();
        $resultado = $model->habilitarClienteParaImplantacao($_POST);

        if ($resultado)
        {
            echo $gestorSession->toastSucesso('Atenção', "Cliente habilitado com sucesso", 1000)->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorSession->toastErro('Atenção', $model::$msgErro, 4000)->toastShow();
        exit;
    }

    public function voltarStatusImplantacao()
    {
        $gestorSession = new GestorSession();
        $model = new acompanhamentoImplantacaoModel();
        $codigo = $this->GetParam("codigo");
        $resultado = $model->voltarStatusImplantacao($codigo);

        if ($resultado)
        {
            echo $gestorSession->toastSucesso('Atenção', "Status da implantação alterado com sucesso", 1000)->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorSession->toastErro('Atenção', $model::$msgErro, 4000)->toastShow();
        exit;
    }

    public function habilitarClienteEmImplantacao()
    {
        $gestorSession = new GestorSession();
        $codigo = $this->GetParam("codigo");

        if (empty($codigo))
        {
            echo $gestorSession->toastErro('Atenção', "Cliente não identificado, falha ao tentar iniciar implantação para o cliente", 4000)->toastShow();
            exit;
        }

        $model = new acompanhamentoImplantacaoModel();
        $resultado = $model->habilitarClienteEmImplantacao($codigo);

        if ($resultado)
        {
            echo $gestorSession->toastSucesso('Atenção', "Implantação do cliente iniciada com sucesso", 1000)->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorSession->toastErro('Atenção', $model::$msgErro, 4000)->toastShow();
        exit;
    }

    public function finalizarImplantacaoCliente()
    {
        $gestorSession = new GestorSession();
        $codigo = $this->GetParam("codigo");

        if (empty($codigo))
        {
            echo $gestorSession->toastErro('Atenção', "Cliente não identificado, falha ao tentar finalizar implantação para o cliente", 4000)->toastShow();
            exit;
        }

        $model = new acompanhamentoImplantacaoModel();
        $resultado = $model->finalizarImplantacaoCliente($codigo);

        if ($resultado)
        {
            echo $gestorSession->toastSucesso('Atenção', "Implantação do cliente finalizada com sucesso", 1000)->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorSession->toastErro('Atenção', $model::$msgErro, 4000)->toastShow();
        exit;
    }

    public function habilitarParaQualificacao()
    {
        $gestorSession = new GestorSession();
        $codigoImplantacao = $this->GetParam("codigo");

        if (empty($codigoImplantacao))
        {
            echo $gestorSession->toastErro('Atenção', "Cliente não identificado, falha ao tentar habilitar o cliente para qualificação", 4000)->toastShow();
            exit;
        }

        $model = new acompanhamentoImplantacaoModel();
        $resultado = $model->habilitarClienteParaQualificacao($codigoImplantacao);

        if ($resultado)
        {
            echo $gestorSession->toastSucesso('Atenção', "Cliente habilitado com sucesso", 1000)->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorSession->toastErro('Atenção', $model::$msgErro, 4000)->toastShow();
        exit;
    }

    public function finalizarQualificacaoImplantacao()
    {
        $gestorSession = new GestorSession();
        $codigo = $this->GetParam("codigo");

        if (empty($codigo))
        {
            echo $gestorSession->toastErro('Atenção', "Cliente não identificado, falha ao tentar finalizar implantação para o cliente", 4000)->toastShow();
            exit;
        }

        $model = new acompanhamentoImplantacaoModel();
        $resultado = $model->finalizarQualificacaoImplantacao($codigo);

        if ($resultado)
        {
            echo $gestorSession->toastSucesso('Atenção', "Qualificação do cliente finalizada com sucesso", 1000)->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorSession->toastErro('Atenção', $model::$msgErro, 4000)->toastShow();
        exit;
    }

    public function agendarInstalacao()
    {
        $gestorSession = new GestorSession();

        $model = new acompanhamentoImplantacaoModel();
        $resultado = $model->agendarInstalacao($_POST);

        if ($resultado)
        {
            echo $gestorSession->toastSucesso('Sucesso', "Instalação agendada com sucesso", 1000)->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorSession->toastErro('Atenção', $model::$msgErro, 4000)->toastShow();
        exit;
    }

    public function agendarImplantacao()
    {
        $gestorSession = new GestorSession();

        $model = new acompanhamentoImplantacaoModel();
        $resultado = $model->agendarImplantacao($_POST);

        if ($resultado)
        {
            echo $gestorSession->toastSucesso('Atenção', "Implantação agendada com sucesso", 1000)->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorSession->toastErro('Atenção', $model::$msgErro, 4000)->toastShow();
        exit;
    }

    public function alterarStatusImplantacao()
    {
        $gestorSession = new GestorSession();

        if ($_POST["status_atual"] == $_POST["status_implantacao"])
        {
            echo $gestorSession->toastErro('Atenção', "O status da implantação não foi alterado", 4000)->toastShow();
            exit;
        }

        $model = new acompanhamentoImplantacaoModel();
        $resultado = $model->alterarStatusImplantacao($_POST);

        if ($resultado)
        {
            echo $gestorSession->toastSucesso('Atenção', "Status da implantação alterado com sucesso", 1000)->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorSession->toastErro('Atenção', $model::$msgErro, 4000)->toastShow();
        exit;
    }

    public function observacao()
    {
        $codigo = $this->GetParam("codigo");
        $where = "codigo_implantacao = {$codigo}";

        if (empty($codigo))
        {
            header("Localtion: /Gestor/inicio/index/" . date("Y") . "/134");
            exit;
        }

        $observacaoModel = new observacaoAcompanhamentoImplantacaoModel();
        $dados["lista"] = $observacaoModel->listaObservacao($where);

        $this->view("Gestor/acompanhamentoImplantacao/observacoes", $dados);
    }

    public function deletarObservacao()
    {
        $gestorSession = new GestorSession();

        if (empty($_POST["codigo"]))
        {
            echo $gestorSession->toastErro('Atenção', "Falha ao tentar remover a observação", 4000)->toastShow();
            exit;
        }

        try
        {
            $observacaoModel = new observacaoAcompanhamentoImplantacaoModel();
            $observacaoModel->delete("codigo = " . $_POST["codigo"]);

            echo $gestorSession->toastSucesso('Sucesso', "Observação removida com sucesso", 1000)->toastShow();
            exit;
        }
        catch (\Exception $e)
        {
            echo $gestorSession->toastErro('Atenção', "Falha ao tentar remover a observação", 4000)->toastShow();
            exit;
        }
    }

    public function atualizarObservacao()
    {
        $gestorSession = new GestorSession();

        if (empty($_POST["codigo"]))
        {
            echo $gestorSession->toastErro('Atenção', "Falha ao tentar atualizar a observação", 4000)->toastShow();
            exit;
        }

        $codigo = $_POST["codigo"];
        unset($_POST["codigo"]);

        try
        {
            $observacaoModel = new observacaoAcompanhamentoImplantacaoModel();
            $observacaoModel->update(null, $_POST, "codigo = {$codigo}");

            echo $gestorSession->toastSucesso('Sucesso', "Observação atualizada com sucesso", 1000)->toastShow();
            exit;
        }
        catch (\Exception $e)
        {
            echo $gestorSession->toastErro('Atenção', "Falha ao tentar atualizar a observação", 4000)->toastShow();
            exit;
        }
    }

    public function gravarObservacao()
    {
        $gestorSession = new GestorSession();

        if (empty($_POST["observacao"]))
        {
            echo $gestorSession->toastErro('Atenção', "O campo observação deve ser preenchido", 4000)->toastShow();
            exit;
        }

        try
        {
            $dados = $_POST;
            $dados["codigo_usuario"] = $_SESSION['dataEntidade'][0]["codigoFuncionario"];
            $dados["data_cad"] = date("Y-m-d H:i:s");
            $dados["data_alt"] = date("Y-m-d H:i:s");

            $observacaoModel = new observacaoAcompanhamentoImplantacaoModel();
            $observacaoModel->insert(null, $dados);

            echo $gestorSession->toastSucesso('Sucesso', "Observação gravada com sucesso", 1000)->toastShow();
            exit;
        }
        catch (\Exception $e)
        {
            echo $gestorSession->toastErro('Atenção', "Falha ao tentar gravar a observação", 4000)->toastShow();
            exit;
        }
    }

    public function consultaDadosFichaImplantacao()
    {
        $codigo = $this->GetParam("codigo");
        $tipo = $this->GetParam("tipo");

        if ($tipo == "PEDIDO")
        {
            $proposta = new propostaModel();
            $listaProsposta = $proposta->consultaPropostaImprimir(null, null, null, null, "pedido.codigo = {$codigo} AND itensPedido.status !=2", null, null, null);
        }
        else if ($tipo == "ADENDO")
        {
            $adendo = new adendoModel();
            $listaProsposta = $adendo->listaDadosAdendo("adendo.codigo = {$codigo}");
        }

        if (!empty($listaProsposta))
        {
            $listaProsposta[0]["TipoRegistro"] = $tipo;
        }

        echo json_encode($listaProsposta);
    }

    public function fichaImplantacao()
    {
        $codigo = $this->GetParam("codigo");
        $codigoProspect = $this->GetParam("codigoProspect");
        $tipo = $this->GetParam("tipo");
        $ano = date("Y");

        if ($tipo == "ADENDO")
        {
            $codigo = $this->criptografaParametro($codigo);
            header("Location: /adendo/imprimirAdendo/{$ano}/81/codigo/{$codigo}/vfr/MQ==");
            exit;
        }

        header("Location: /meusPedidos/imprimirFichaImplantacao/{$ano}/26/pedido/{$codigo}/cod/{$codigoProspect}");
        exit;
    }

    public function listaFuncionarioMatriz()
    {
        $model = new Model();
        $listaFuncionarios = $model->read(
            null,
            [
                "funcionario.codigo" => "",
                "concat(funcionario.nome, ' - ', funcionario.cnpj_cpf) as nome" => ""
            ],
            "funcionario",
            "INNER JOIN cargo ON (cargo.codigo = funcionario.codigo_cargo AND cargo.status = 1 AND cargo.nome LIKE '%suporte%')",
            "funcionario.tipo_entidade = 1 AND funcionario.status = 1 AND funcionario.codigo_unidade = 1 AND funcionario.codigo > 1"
        );

        echo json_encode($listaFuncionarios);
    }
}
