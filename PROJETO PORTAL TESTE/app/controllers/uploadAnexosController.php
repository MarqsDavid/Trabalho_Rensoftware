<?php

// ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class uploadAnexos extends Controller
{
    public function index_Action()
    {
        $this->VerificaAcao(1);
    }

    public function novo()
    {
        $this->VerificaAcao(1);

        $pedido = new pedidoModel();
        $listaPedido = $pedido->consultaPedido(null, null, null, null, 'pedido.codigo =' . $this->getParam('codPedido'), null, null, null);
        $dados['listaPedido'] = $this->queryUnique($listaPedido, 'codigo');

        $uploadAnexo = new uploadAnexosModel();
        $listaUploadAnexo = $uploadAnexo->consultaUploadAnexos(null, null, null, null, 'uploadAnexos.codigo_pedido =' . $this->getParam('codPedido'), 'and uploadAnexos.status != 0', null, null);
        $dados['listaUploadAnexo'] = $listaUploadAnexo;

        $tipoDocumento = new tipoDocumentoModel();
        $listaTipoDocumento = $tipoDocumento->consultaTipoDocumentos(null, null, null, null, "tipoDocumento.status = 1", null, null, null);
        $dados['listaTipoDocumento'] = $listaTipoDocumento;

        $this->view('uploadAnexos', $dados);
    }

    public function gravar()
    {
        $this->VerificaAcao(2);

        $ext = strtolower(end(explode(".", $_FILES['file']['name'][0])));

        if ($ext == "pdf")
        {
            if ($_FILES['file']['size'][0] > 0)
            {
                foreach ($_FILES['file']['tmp_name'] as $keyArquivo => $valueArquivo)
                {
                    $dataMilisegundos = $this->converteData->DataMilisegundos('dmyi');
                    $nomeAnexo = 'Documento_' . $_SESSION['userData']['codigo'] . $dataMilisegundos . '.' . $ext;
                    //$nomeAnexo = $_FILES['file']['name'][0];
                    //* Salvar arquivo na S3 AWS

                    $nome = $nomeAnexo;
                    $arquivo = $valueArquivo;

                    $db = new uploadAnexosModel();
                    $db->insert(null, array(
                        "data_cad" => $this->DataHora(),
                        "data_alt" => "",
                        "codigo_pedido" => $this->getParam('codPedido'),
                        "codigo_usuario" => $this->auth->userData('codigo'),
                        "nome" => substr($_POST['nomeFile'][$keyArquivo], 0, -4),
                        "arquivo" => $nomeAnexo,
                        "motivos_ar" => "",
                        "tipoDocumento" => $_POST['tipoDocumento'],
                        "status" => 1
                    ));

                    $logs = new logsAplicacaoHelper();
                    $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'ANEXOU NOVO ARQUIVO: ' . $nomeArquivo . ' AO PEDIDO ' . $this->getParam('codPedido'));
                }

                $db = new pedidoModel();
                $db->update(
                    null,
                    array(
                        "data_alt" => $this->DataHora(),
                        "codigo_status" => 11,
                        "status" => 6
                    ),
                    "codigo=" . $this->getParam('codPedido')
                );

                $db = new prospectModel();
                $db->update(
                    null,
                    array(
                        "data_alt" => $this->DataHora(),
                        "codigo_status" => 11
                    ),
                    "codigo=" . $this->getParam('codProspect')
                );

                //** mudar o status para pedido gerado
                $db = new eventosProspectModel();
                $db->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "codigo_entidade" => $this->getParam('codUnid'),
                    "codigo_usuario" => $this->getParam('codUser'),
                    "codigo_prospect" => $this->getParam('codProspect'),
                    "codigo_pedido" => $this->getParam('codPedido'),
                    "titulo" => "O contrato foi assinado e enviado para matriz",
                    "descricao" => "Aguardando validação.",
                    "codigo_status" => 11,
                    "data_prevista" => '',
                    "tipo_evento" => 1,
                    "codigo_usuario_mod" => 0,
                    "status" => 1
                ));

                $bucket = model::configuracao();

                require(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');

                $aws = new apiAws();
                $teste = $aws->upload($arquivo, $nome, $bucket['bucketAction']['anexoPedido'], 'privado');

                header("Location: /uploadAnexos/novo/" . date('Y') . "/31/codPedido/" . $this->getParam('codPedido') . "/codProspect/" . $this->getParam('codProspect') . "/codUnid/" . $this->getParam('codUnid') . "/codUser/" . $this->getParam('codUser') . "/statusPedido/" . $this->getParam('statusPedido') . "/stp/" . $this->getParam('stp') . "/ac/2/msg/Contrato anexado com sucesso!/submsg/Favor aguarde a validação do documento por parte do setor de faturamento Rensoftware/status/1/returno/1");
            }
            else
            {
                header("Location: /uploadAnexos/novo/" . date('Y') . "/31/codPedido/" . $this->getParam('codPedido') . "/codProspect/" . $this->getParam('codProspect') . "/codUnid/" . $this->getParam('codUnid') . "/codUser/" . $this->getParam('codUser') . "/statusPedido/" . $this->getParam('statusPedido') . "/stp/" . $this->getParam('stp') . "/ac/2/msg/Nenhum anexo encontrado!/status/0/returno/1");
            }
        }
        else
        {
            header("Location: /uploadAnexos/novo/" . date('Y') . "/31/codPedido/" . $this->getParam('codPedido') . "/codProspect/" . $this->getParam('codProspect') . "/codUnid/" . $this->getParam('codUnid') . "/codUser/" . $this->getParam('codUser') . "/statusPedido/" . $this->getParam('statusPedido') . "/stp/" . $this->getParam('stp') . "/ac/2/msg/Arquivo não permitido!/status/0/returno/1");
        }
    }

    public function atualizar()
    {
        $this->VerificaAcao(2);

        $db = new uploadAnexosModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "nome" => strip_tags($_POST['nome'])
            ),
            "codigo=" . $this->getParam('codAnexo')
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ATUALIZOU A DESCRIÇÃO DO ANEXO: ' . $this->getParam('codAnexo'));
    }

    public function aproRepro()
    {
        $this->VerificaAcao(2);

        if ($this->getParam('status') == 2)
        {
            $titulo = 'Contrato';
            $status = 'APROVADO';
            $descricao = 'Contrato aprovado com sucesso.';
            $motivo = strip_tags($_POST['motivos']);
            $tipoValidacao = 4;

            $pedido = new pedidoModel();
            $resultadoPedido = $pedido->consultaPedidoComissao(null, null, null, null, "pedido.codigo = {$this->getParam('codPedido')}", null, null, null);

            if (count($resultadoPedido) > 0)
            {
                $comissaoParceiroModel = new comissaoParceiroModel();
                $comissaoParceiroModel->insert(null, [
                    'codigo_parceiro' => $resultadoPedido[0]['parceiroCodigo'],
                    'codigo_prospect' => $resultadoPedido[0]['codigoProspect'],
                    'codigo_pedido' => $resultadoPedido[0]['pedidoCodigo'],
                    'valorComissao' => (($resultadoPedido[0]['percentualComissao'] / 100) * $resultadoPedido[0]['valorPedido']),
                    'data_lancameto' => date('Y-m-d'),
                    'status' => 'aguardando',
                ]);
            }
        }
        elseif ($this->getParam('status') == 3)
        {
            $titulo = 'Contrato';
            $status = 'REPROVADO';
            $descricao = 'O contrato foi reprovado pelo(s) seguinte(s) motivo(s):';
            $motivo = strip_tags($_POST['motivos']);
            $tipoValidacao = 2;
        }

        $pedidoValidado = new pedidoValidadoModel();
        $pedidoValidado->insert(null, array(
            "dataValidacao" => $this->DataHora(),
            "codigoPedido" => $this->getParam('codPedido'),
            "tipoValidacao" => $tipoValidacao
        ));


        $db = new uploadAnexosModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "motivos_ar" => $motivo,
                "status" => $this->getParam('status')
            ),
            "codigo=" . $this->getParam('codAnexo')
        );


        //* Se não exitir pendencias no(s) anexo(s), o pedido será concluído *//
        $dbAnexo = new uploadAnexosModel();

        $contAnexo = $dbAnexo->consultaUploadAnexos(null, array("status" => ""), null, null, 'uploadAnexos.status IN (1,3)', 'AND uploadAnexos.codigo_pedido =' . $this->getParam('codPedido'), null, null);

        foreach ($contAnexo as $keyContAnexo => $valueContAnexo)
        {
            $arrayStatusAnexo[] = $valueContAnexo['status'];
        }


        if (in_array(1, $arrayStatusAnexo))
        {
            $pendencia = 1;
        }
        elseif (in_array(2, $arrayStatusAnexo))
        {
            $pendencia = 2;
        }
        elseif (in_array(3, $arrayStatusAnexo))
        {
            $pendencia = 3;
        }

        //manda o email
        $this->enviaEmailRevenda($this->getParam('codPedido'), $this->getParam('codUnid'), $status, '<br>' . $motivo);

        if ($pendencia == 1)
        {
            echo "!2/Validação efetuada com sucesso, ainda existe documento para validar!";
        }
        elseif ($pendencia == 3)
        {
            //* REPROVAR DOCUMENTO *//

            $db = new pedidoModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_status" => 13,
                    "status" => 8
                ),
                "codigo=" . $this->getParam('codPedido')
            );

            $db = new prospectModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_status" => 13
                ),
                "codigo=" . $this->getParam('codProspect')
            );


            $db = new eventosProspectModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => $this->getParam('codUnid'),
                "codigo_usuario" => $this->auth->userData('codigo'),
                "codigo_prospect" => $this->getParam('codProspect'),
                "codigo_pedido" => $this->getParam('codPedido'),
                "titulo" => "{$titulo} do pedido Nº {$this->getParam('codPedido')} foi {$status}",
                "descricao" => "{$descricao} <br> {$motivo}",
                "codigo_status" => 13,
                "data_prevista" => '',
                "tipo_evento" => 1,
                "codigo_usuario_mod" => $this->auth->userData('codigo'),
                "status" => 1
            ));
            echo "!2/Validação efetuada com sucesso, exite contrato com pendencia!";
        }
        else
        {
            //* CONCLUÍ O PEDIDO *//

            $db = new pedidoModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_status" => 14,
                    "status" => 9
                ),
                "codigo=" . $this->getParam('codPedido')
            );

            $db = new prospectModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_status" => 14
                ),
                "codigo=" . $this->getParam('codProspect')
            );


            $db = new eventosProspectModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => $this->getParam('codUnid'),
                "codigo_usuario" => $this->auth->userData('codigo'),
                "codigo_prospect" => $this->getParam('codProspect'),
                "codigo_pedido" => $this->getParam('codPedido'),
                "titulo" => "Pedido CONCLUÍDO",
                "descricao" => "",
                "codigo_status" => 14,
                "data_prevista" => '',
                "tipo_evento" => 1,
                "codigo_usuario_mod" => $this->auth->userData('codigo'),
                "status" => 1
            ));
            echo "!2/PEDIDO CONCLUÍDO!";
        }
    }

    public function visualizaDocumento()
    {
        require(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');

        $aws = new apiAws();
        $aws->download($this->getParam('arquivo'), model::configuracao()['bucketAction']['anexoPedido'], 10);
    }

    public function excluir()
    {
        $this->VerificaAcao(3);

        $db = new uploadAnexosModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status" => 0
            ),
            "codigo=" . $this->getParam('codAnexo')
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'Exclusão', $acao = 'EXCLUIU O ANEXO: ' . $this->getParam('ax'));

        //deleta o arquivo do bucket na amazon
        include_once(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');

        $aws = new apiAws();
        $aws->delete($this->getParam('ax'), model::configuracao()['bucketAction']['modeloDocumento']);

        echo "!3/Exclusão efetuada com sucesso!";
    }

    private function enviaEmailRevenda($pedido, $codRevenda, $status, $motivoRecusa)
    {

        //consultar dados da unidade
        $unidade = new unidadeModel();
        $listaUnidade = $unidade->consultaUnidade(
            null,
            array(
                'unidade.nome' => '',
                'unidade.email' => '',
                'unidade.celular' => ''
            ),
            null,
            null,
            'unidade.codigo =' . $codRevenda,
            null,
            null,
            null
        );

        //consulta mensagem que ta no arquivo webconfig.json
        $notifica = model::configuracao()['msgValidaAnexo'];

        //altera as variaveis da mensagem com os dados da revenda e do parceiro
        $parametrosConteudo = array(
            'RstatusR' => $status,
            'RnomeRevendaR' => $listaUnidade[0]['nome'],
            'RnumeroPedidoR' => $pedido,
            'RmotivoReprovaR' => $motivoRecusa
        );

        $conteudoPronto = str_replace(array_keys($parametrosConteudo), array_values($parametrosConteudo), $notifica);

        //verifica se ta habilitado a opção de mandar email ou sms de notficacao
        if ($notifica['enviarEmail'] == true)
        {
            $emailEnvia = array($listaUnidade[0]['email']);
        }
        else
        {
            $emailEnvia = null;
        }

        if ($notifica['enviarSms'] == true)
        {
            $celularEnvia = array($listaUnidade[0]['celular']);
        }
        else
        {
            $celularEnvia = null;
        }

        //chama o helper de mandar email
        $email = new notificacaoHelper();
        $email->enviar(
            4,
            $conteudoPronto['assunto'],
            $conteudoPronto['titulo'],
            $conteudoPronto['msgEmail'],
            $conteudoPronto['msgSms'],
            $emailEnvia,
            $celularEnvia
        );
    }
}
