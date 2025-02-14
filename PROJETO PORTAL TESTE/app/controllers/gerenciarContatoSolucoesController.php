<?php

class gerenciarContatoSolucoes extends Controller
{
    public function index_Action()
    {
        $this->VerificaAcao(1);
    }

    public function indicacaoProspect()
    {
        $this->VerificaAcao(2);

        if ($_POST["estadoC"] == "" || $_POST["estadoC"] == null || $_POST["estadoC"] == 0)
        {
            $referer = getallheaders()['Referer'];
            header("Location: {$referer}/ac/2/msg/Selecione a UF!/status/0");
            exit;
        }

        if ($_POST["cidadeC"] == "" || $_POST["cidadeC"] == null || $_POST["cidadeC"] == 0)
        {
            $referer = getallheaders()['Referer'];
            header("Location: {$referer}/ac/2/msg/Selecione a Cidade!/status/0");
            exit;
        }

        $contato = new contatoModel();
        $listaContato = $contato->consultaContato(null, null, null, null, 'contato.codigo = ' . $this->GetParam('codContato'), null, null, null);

        $j = json_decode($listaContato[0]['dados'], true)[0];

        $db = new responsavelProspectModel();
        $db->insert(null, array(
            "data_cad" => $this->DataHora(),
            "nome_responsavel" => $j['nome'],
            "status" => 1
        ));

        $codigoResponsavel = $db->consultaResponsavelProspect(null, array('codigo' => ''), null, null, null, null, 'codigo DESC', 1);

        $db = new prospectModel();
        $db->insert(null, array(
            "data_cad" => $this->DataHora(),
            "nome_cliente" => $j['nome'],
            "endereco" => "",
            "numero" => "",
            "cep" => "",
            "bairro" => "",
            "fone" => $j['telefone'],
            "email" => $j['email'],
            "cidade_codigo" => $_POST["cidadeC"],
            "observacao" => "Interessado no produto {$j['produto']}",
            "codigo_ramo_atividade" => 0,
            "codigo_responsavel" => $codigoResponsavel[0]['codigo'],
            "codigo_unidade" => 1,
            "codigo_entidade_indicador" => 1,
            "codigo_status" => 1,
            "codigo_concorrente" => 0,
            "codigo_vendedor" => 3249,
            "status" => 1,
            "situacao" => 1,
            "tipo_entidade_indicador" => 1
        ));

        $codigoProspect = $db->consultaProspect(null, array('codigo' => ''), null, null, null, null, 'codigo DESC', 1);

        $db = new propostaModel();
        $db->insert(null, array(
            "data_cad" => $this->DataHora(),
            "data_alt" => "",
            "codigo_prospect" => $codigoProspect[0]['codigo'],
            "codigo_plano_pagamento" => 0,
            "codigo_status" => 1,
            "status" => 1,
            "codigo_percepcao" => 1
        ));

        $ultPedido = new pedidoModel();
        $codigoPedido = $ultPedido->ultimoPedido(null, array('codigo' => ''), null, null, 'prospect.codigo =' . $codigoProspect[0]['codigo'], null, 'codigo DESC', 1);

        $db = new eventosProspectModel();
        $db->insert(null, array(
            "data_cad" => $this->DataHora(),
            "codigo_entidade" => 1,
            "codigo_usuario" => 3245,
            "codigo_prospect" => $codigoProspect[0]['codigo'],
            "codigo_pedido" => $codigoPedido[0]['codigo'],
            "titulo" => "Cliente indicado",
            "descricao" => "Aguardando prospecção da revenda",
            "codigo_status" => 1,
            "data_prevista" => "",
            "tipo_evento" => 1,
            "status" => 1
        ));

        $dbAC = new atividadeContatoModel();
        $dbAC->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "codigo_status" => 17,
                "status_visivil" => 1
            ),
            "codigo = " . $this->GetParam('codAtividade')
        );

        $dataMod = array(
            array(
                "nome" => $_SESSION['dataEntidade'][0]['nome'],
                "email" => $this->auth->userData('email'),
                "cidade" => $_SESSION['dataEntidade'][0]['nomeCidadeFuncionario'],
                "estado" => $_SESSION['dataEntidade'][0]['siglaEstatoFuncionario']
            )
        );

        $dbAC->insert(
            null,
            array(
                "data_cad" => $this->DataHora(),
                "codigo_contato" => $this->GetParam('codContato'),
                "tipo_atividade" => 1,
                "email" => $listaContato[0]['email'],
                "email_mod" => $this->auth->userData('email'),
                "dados_mod" => json_encode($dataMod),
                "titulo" => "Nova indicação criada",
                "descricao" => "Nova indicação criada",
                "codigo_status" => 18,
                "status_visivil" => 1,
                "status" => 1,
                "token_contato" => $listaContato[0]['token']
            )
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs("{$this->auth->userData('email')}", $tipoAcao = 'CADASTRO', $acao = 'INSERIU NOVA ATIVIDADE DE INDICAÇÃO DE PRODUTO CÓDIGO CONTATO = ' . $this->GetParam('codContato') . ' ');

        $referer = getallheaders()['Referer'];
        header("Location: {$referer}/ac/2/msg/Atividade gravada com sucesso!/status/1");
    }
}
