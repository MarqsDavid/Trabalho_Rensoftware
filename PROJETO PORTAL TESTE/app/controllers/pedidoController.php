<?php

class pedido extends Controller
{
    public function index_Action()
    {
        $this->VerificaAcao(1);

        //$where = "pedido.codigo >= 0";
        $filtro = '';
        $where = "pedido.codigo_status IN(7,11)";

        $limite = 30;

        if ($_POST['revenda'] != "")
        {
            $filtro .= " and unidade.codigo = " . $_POST['revenda'];
        }

        if ($_POST['statusPedido'] != "")
        {
            $filtro .= " and pedido.codigo_status = " . $_POST['statusPedido'];
        }
        if ($_POST['validacaoDe'] != "")
        {
            $filtro .= " and DATE(pedidoValidado.dataValidacao) >='" . $this->converteData->ConvDataAmericano($_POST['validacaoDe']) . "'";
        }
        if ($_POST['validacaoAte'] != "")
        {
            $filtro .= " and DATE(pedidoValidado.dataValidacao) <='" . $this->converteData->ConvDataAmericano($_POST['validacaoAte']) . "'";
        }
        if ($_POST['tipoValidacao'] != "")
        {
            $filtro .= " and pedidoValidado.tipoValidacao =" . $_POST['tipoValidacao'];
        }

        if (isset($this->getQueryStrinParametro($_SERVER[REQUEST_URI])["buscarPedido"]))
        {
            $filtro .= " and prospect.nome_cliente LIKE '%" . $this->getQueryStrinParametro($_SERVER[REQUEST_URI])["buscarPedido"] . "%'";
        }

        if ($this->getParam('status') == 7)
        {
            $status = ' and pedido.codigo_status = 7';
        }
        if ($this->getParam('status') == 11)
        {
            $status = ' and pedido.codigo_status = 11';
        }
        if (!$this->getParam('status'))
        {
            // $where = " pedido.codigo_status IN(7,11)";
        }

        if (isset($_POST['tipoValidacao']))
        {
            $limite = null;
            $where = "pedido.codigo_status >= 0";
        }

        // $filtro .= " and pedido.codigo_status >= 7";
        $pedido = new pedidoModel();
        $listaPedido = $pedido->consultaPedido(null, null, null, null, $where, $status . $filtro . " and pedido.pedidoEasyRen = 'n' " . ' group by pedido.codigo', 'pedido.codigo_status ASC, eventoProspect.codigo_status DESC, pedidoValidado.codigo DESC', $limite);
        $dados['listaPedido'] = $this->queryUnique($listaPedido, 'codigo');


        $unidade = new unidadeModel();
        $listaUnidade = $unidade->consultaUnidade(null, null, null, null, 'unidade.status = 1', 'and unidade.codigo != 0', null, null);
        $dados['listaUnidade'] = $listaUnidade;

        $this->view('dataPedido', $dados);
    }

    public function validar()
    {
        $this->VerificaAcao(2);

        if ($this->getParam('stp') == 8)
        {
            if ($_POST['valorFaturadoRevenda'] == "")
            {
                echo "/Preencha o campo Valor a ser faturado para revenda!";
                exit;
            }
        }

        $conversao = new conversaoHelper();

        $db = new pedidoModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "codigo_status" => $this->getParam('stp'),
                "status" => $this->getParam('statusPedido'),
                "valor_faturado_revenda" => $conversao->Moeda($_POST['valorFaturadoRevenda'])
            ),
            "codigo= {$this->getParam('codProposta')} AND codigo_prospect = {$this->getParam('codProspect')}"
        );

        if ($this->getParam('stp') == 8)
        {
            $tipoValidacao = 3;
        }
        elseif ($this->getParam('stp') == 9)
        {
            $tipoValidacao = 1;
        }

        $pedidoValidado = new pedidoValidadoModel();
        $pedidoValidacao = $pedidoValidado->read(
            null,
            [
                'pedidoValidado.*' => '',
            ],
            null,
            null,
            " pedidoValidado.codigoPedido in({$this->getParam('codProposta')}) AND pedidoValidado.tipoValidacao in({$tipoValidacao}) ",
            null,
            null,
            null
        );

        /** Valida se há registro de aprovação ou reprovação do pedido */
        if (is_array($pedidoValidacao) && count($pedidoValidacao) > 0)
        {
            $pedidoValidado->update(
                null,
                array(
                    "dataValidacao" => $this->DataHora(),
                ), " pedidoValidado.codigoPedido in({$this->getParam('codProposta')}) AND pedidoValidado.tipoValidacao in({$tipoValidacao}) ");
        }
        else
        {
            $pedidoValidado->insert(
                null,
                array(
                    "dataValidacao" => $this->DataHora(),
                    "codigoPedido" => $this->getParam('codProposta'),
                    "tipoValidacao" => $tipoValidacao
                ));
        }

        $db = new prospectModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "codigo_status" => $this->getParam('stp')
            ),
            "codigo=" . $this->getParam('codProspect')
        );

        $nomeProspect = $db->consultaEnviaEmail(null, null, null, null, 'prospect.codigo=' . $this->getParam('codProspect'), null, null, 1);

        if ($this->getParam('statusPedido') == 3)
        {
            $status = 'APROVADO';
            $descricao = 'O contrato já está disponivel para impressão.';
        }
        elseif ($this->getParam('statusPedido') == 4)
        {
            $status = 'REPROVADO';
            $descricao = strip_tags($_POST['motivos']);
        }

        //** mudar o status para pedido gerado
        $db = new eventosProspectModel();
        $db->insert(null, array(
            "data_cad" => $this->DataHora(),
            "codigo_entidade" => $this->getParam('codUnid'),
            "codigo_usuario" => $this->auth->userData('codigo'),
            "codigo_prospect" => $this->getParam('codProspect'),
            "codigo_pedido" => $this->getParam('codProposta'),
            "titulo" => "O pedido Nº {$this->getParam('codProposta')} foi {$status}",
            "descricao" => "{$descricao}",
            "codigo_status" => $this->getParam('stp'),
            "data_prevista" => '',
            "tipo_evento" => 1,
            "codigo_usuario_mod" => $this->auth->userData('codigo'),
            "status" => 1
        ));

        $this->enviaEmailRevenda($status, $nomeProspect[0]['nomeProspect'], $this->getParam('codProposta'), $nomeProspect[0]['emailUnidade'], $nomeProspect[0]['celularUnidade']);

        // Populando a tabela de comissão de parceiro
        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($this->auth->userData('email'), 'ALTERAÇÃO', 'ALTEROU O STATUS DO PEDIDO CÓDIGO: ' . $this->getParam('codProposta') . ' PARA ' . $status);

        echo "!2/O pedido foi " . $status . "!";
    }

    private function enviaEmailRevenda($status, $cliente, $pedido, $emailUnidade, $celularUnidade)
    {
        error_reporting(-1);

        //consulta mensagem que ta no arquivo webconfig.json
        $notifica = model::configuracao()['msgValidaPedido'];

        //altera as variaveis da mensagem com os dados da revenda e do parceiro
        $parametrosConteudo = array(
            'RstatusR' => $status,
            'RclienteR' => $cliente,
            'RnumeroPedidoR' => $pedido
        );

        $conteudoPronto = str_replace(array_keys($parametrosConteudo), array_values($parametrosConteudo), $notifica);

        //verifica se ta habilitado a opção de mandar email ou sms de notficacao
        if ($notifica['enviarEmail'] == true)
        {
            $emailEnvia = array($emailUnidade);
        }
        else
        {
            $emailEnvia = null;
        }

        if ($notifica['enviarSms'] == true)
        {
            $celularEnvia = array($celularUnidade);
        }
        else
        {
            $celularEnvia = null;
        }

        //chama o helper de mandar email
        $email = new notificacaoHelper();
        $email->enviar(
            3,
            $conteudoPronto['assunto'],
            $conteudoPronto['titulo'],
            $conteudoPronto['msgEmail'],
            $conteudoPronto['msgSms'],
            $emailEnvia,
            $celularEnvia,
            null,
            null
        );
    }
}
