<?php

class acompanhamentoImplantacaoModel extends Model
{
    public $_tabela = "acompanhamentoImplantacao";
    public static $msgErro = null;

    public function habilitarClienteParaImplantacao($dados)
    {
        $cliente = [];

        if ($dados["origem"] == "PEDIDO")
        {
            $pedidoModel = new pedidoModel();
            $pedido = $pedidoModel->read(null, null, null, null, "codigo = " . $dados["codigo_origem"]);

            if (count($pedido) < 1)
            {
                self::$msgErro = "Falha na consulta, pedido não identificado";
                return false;
            }

            $prospectModel = new prospectModel();
            $cliente = $prospectModel->read(null, null, null, null, "codigo = " . $pedido[0]["codigo_prospect"]);
        }
        else
        {
            $clienteModel = new clientesModel();
            $cliente = $clienteModel->read(null, null, null, null, "codigo = " . $dados["codigo_cliente"]);
        }

        if (count($cliente) < 1)
        {
            self::$msgErro = "Falha na consulta, cliente não identificado";
            return false;
        }

        $model = new Model();
        $model->abreTransacao();

        try
        {
            $cliente = $cliente[0];
            $codigo = null;
            $statusImplantacao = 1;
            $hoje = date("Y-m-d H:i:s");

            if (empty($dados["codigo"]))
            {
                $codigo = $model->codigoMax("acompanhamentoImplantacao") + 1;
                $create = [
                    "codigo" => $codigo,
                    "codigo_usuario" => self::codigoFuncionario(),
                    "codigo_origem" => $dados["codigo_origem"],
                    "codigo_cliente" => $dados["codigo_cliente"],
                    "origem" => $dados["origem"],
                    "codigo_status" => $statusImplantacao,
                    "tem_pendencia" => empty($dados["tem_pendencia"]) ? 0 : $dados["tem_pendencia"],
                    "data_habilitacao_implantacao" => $hoje,
                    "data_cad" => $hoje,
                    "data_alt" => $hoje
                ];

                if ($dados["origem"] == "PEDIDO")
                {
                    $create["codigo_prospect"] = $cliente["codigo"];
                }

                if (!empty($cliente["codigoConsultorTecnico"]))
                {
                    $create["codigo_consultor"] = $cliente["codigoConsultorTecnico"];
                }

                $model->insert("acompanhamentoImplantacao", $create);
            }
            else
            {
                $codigo = $dados["codigo"];
                $update = [
                    "tem_pendencia" => empty($dados["tem_pendencia"]) ? 0 : $dados["tem_pendencia"],
                    "data_alt" => $hoje
                ];

                $model->update("acompanhamentoImplantacao", $update, "codigo = {$codigo}");
            }

            if (empty($dados["codigo"]))
            {
                $conversao = new conversaoHelper();
                $dados["observacao"] = "Habilitado para Implantação \n Data: " . $conversao->ConvDate($hoje) . "\n Observação: " . $dados["observacao"];
            }

            if (!empty($dados["observacao"]) && !empty($codigo))
            {
                $dadosObservacao = [
                    "data_cad" => $hoje,
                    "data_alt" => $hoje,
                    "codigo_implantacao" => $codigo,
                    "status_implantacao" => $statusImplantacao,
                    "observacao" => $dados["observacao"],
                    "codigo_usuario" => self::codigoFuncionario()
                ];

                $model->insert("observacaoAcompanhamentoImplantacao", $dadosObservacao);
            }

            $model->Db->commit();
            return true;
        }
        catch (\Exception $e)
        {
            $model->Db->rollBack();
            self::$msgErro = "Falha ao habilitar cliente para implantação";
            return false;
        }
    }

    public function habilitarClienteEmImplantacao($codigo)
    {
        $statusImplantacao = 4;
        $hoje = date("Y-m-d H:i:s");
        $dados = [
            "codigo_usuario" => self::codigoFuncionario(),
            "codigo_status" => $statusImplantacao,
            "data_inicio_implantacao" => $hoje,
            "data_alt" => $hoje
        ];

        $this->abreTransacao();

        try
        {
            $dadosObservacao = [
                "data_cad" => $hoje,
                "data_alt" => $hoje,
                "codigo_implantacao" => $codigo,
                "status_implantacao" => $statusImplantacao,
                "codigo_usuario" => self::codigoFuncionario(),
            ];
            $dadosObservacao["observacao"] = "Cliente em implantação \n";
            $dadosObservacao["observacao"] .= "Data: " . date("d/m/Y") . "\n";
            $dadosObservacao["observacao"] .= "Observação: " . $dados['observacao'];

            $model = new Model();
            $model->insert("observacaoAcompanhamentoImplantacao", $dadosObservacao);
            $this->update(null, $dados, "codigo = {$codigo}");
            $this->Db->commit();
            return true;
        }
        catch (\Exception $e)
        {
            $this->Db->rollBack();
            self::$msgErro = "Falha ao inicar implantação";
            return false;
        }
    }

    public function alterarStatusImplantacao($dados)
    {
        $statusImplantacao = 4;
        $hoje = date("Y-m-d H:i:s");
        $codigo = $dados["codigo"];
        $observacao = $dados["observacao"];
        $dados["codigo_usuario"] = self::codigoFuncionario();
        $dados["data_alt"] = $hoje;
        $dados["codigo_status"] = $statusImplantacao;

        $checkAlterarStatus = !empty($dados["checkAlterarStatus"]) ? true : false;

        unset($dados["codigo"], $dados["observacao"], $dados["status_atual"], $dados["checkAlterarStatus"]);
        $this->abreTransacao();

        try
        {
            $dadosObservacao = [
                "data_cad" => $hoje,
                "data_alt" => $hoje,
                "codigo_implantacao" => $codigo,
                "status_implantacao" => $statusImplantacao,
                "observacao" => "",
                "codigo_usuario" => self::codigoFuncionario(),
            ];

            if ($checkAlterarStatus)
            {
                $dadosObservacao["observacao"] = "Status implantação alterado \n Data: " . date("d/m/Y") . "\n Observação: " . $observacao;
            }
            else
            {
                $dadosObservacao["observacao"] = !empty($observacao) ? $observacao : null;
            }

            if (!empty($dadosObservacao["observacao"]))
            {
                $model = new Model();
                $model->insert("observacaoAcompanhamentoImplantacao", $dadosObservacao);
            }

            $this->update(null, $dados, "codigo = {$codigo}");
            $this->Db->commit();
            return true;
        }
        catch (\Exception $e)
        {
            $this->Db->rollBack();
            self::$msgErro = "Falha ao alterar status da implantação";
            return false;
        }
    }

    public function finalizarImplantacaoCliente($codigo)
    {
        $statusImplantacao = 5;
        $conversao = new conversaoHelper();
        $hoje = date("Y-m-d H:i:s");
        $dados = [
            "codigo_usuario" => self::codigoFuncionario(),
            "codigo_status" => $statusImplantacao,
            "status_implantacao" => 3,
            "data_conclusao_implantacao" => $hoje,
            "data_alt" => $hoje
        ];
        $dadosObservacao = [
            "data_cad" => $hoje,
            "data_alt" => $hoje,
            "codigo_implantacao" => $codigo,
            "status_implantacao" => $statusImplantacao,
            "codigo_usuario" => self::codigoFuncionario(),
            "observacao" => "Implantação finalizada \n Data: " . $conversao->ConvDate($dados['data_conclusao_implantacao'])
        ];

        $this->abreTransacao();

        try
        {
            $model = new Model();
            $model->insert("observacaoAcompanhamentoImplantacao", $dadosObservacao);
            $this->update(null, $dados, "codigo = {$codigo}");
            $this->Db->commit();
            return true;
        }
        catch (\Exception $e)
        {
            $this->Db->rollBack();
            self::$msgErro = "Falha ao finalizar implantação";
            return false;
        }
    }

    public function finalizarQualificacaoImplantacao($codigo)
    {
        $conversao = new conversaoHelper();
        $hoje = date("Y-m-d H:i:s");
        $statusImplantacao = 7;
        $dados = [
            "codigo_usuario_qualificacao" => self::codigoFuncionario(),
            "codigo_status" => $statusImplantacao,
            "data_conclusao_qualificacao" => $hoje,
            "data_alt" => $hoje
        ];
        $dadosObservacao = [
            "data_cad" => $hoje,
            "data_alt" => $hoje,
            "codigo_implantacao" => $codigo,
            "status_implantacao" => $statusImplantacao,
            "codigo_usuario" => self::codigoFuncionario(),
            "observacao" => "Qualificação finalizada \n Data: " . $conversao->ConvDate($dados['data_conclusao_qualificacao'])
        ];

        $this->abreTransacao();

        try
        {
            $model = new Model();
            $model->insert("observacaoAcompanhamentoImplantacao", $dadosObservacao);
            $this->update(null, $dados, "codigo = {$codigo}");
            $this->Db->commit();
            return true;
        }
        catch (\Exception $e)
        {
            $this->Db->rollBack();
            self::$msgErro = "Falha ao finalizar qualificação";
            return false;
        }
    }

    public function habilitarClienteParaQualificacao($codigoImplantacao)
    {
        $statusImplantacao = 6;
        $hoje = date("Y-m-d H:i:s");
        $dados = [
            "codigo_usuario" => self::codigoFuncionario(),
            "codigo_status" => $statusImplantacao,
            "data_habilitacao_qualificacao" => $hoje,
            "data_cad" => $hoje,
            "data_alt" => $hoje
        ];

        $this->abreTransacao();

        try
        {
            $this->update(null, $dados, "codigo = {$codigoImplantacao}");
            $this->Db->commit();
            return true;
        }
        catch (\Exception $e)
        {
            $this->Db->rollBack();
            self::$msgErro = "Falha ao habilitar cliente para qualificacao";
            return false;
        }
    }

    public function voltarStatusImplantacao($codigoImplantacao)
    {
        $this->abreTransacao();

        try
        {
            $implantacao = $this->read(null, null, null, null, "codigo = {$codigoImplantacao}", null, null, null);

            if (empty($implantacao))
            {
                self::$msgErro = "Falha na consulta da implantação para alterar o status, favor tente novamente";
                return false;
            }

            $implantacao = $implantacao[0];
            $statusImplantacao = $implantacao["codigo_status"] - 1;
            $descricaoStatusAtual = $this->montaDescricaoStatusImplantacao($implantacao["codigo_status"]);
            $descricaoStatusNovo = $this->montaDescricaoStatusImplantacao($statusImplantacao);
            $hoje = date("Y-m-d H:i:s");
            $dados = [
                "codigo_usuario" => self::codigoFuncionario(),
                "codigo_status" => $statusImplantacao,
                "data_cad" => $hoje,
                "data_alt" => $hoje
            ];
            $dadosObservacao = [
                "data_cad" => $hoje,
                "data_alt" => $hoje,
                "codigo_implantacao" => $codigoImplantacao,
                "status_implantacao" => $statusImplantacao,
                "codigo_usuario" => self::codigoFuncionario(),
            ];
            $dadosObservacao["observacao"] = "Retorno do status da implantação \n Data: " . date("d/m/Y");
            $dadosObservacao["observacao"] .= " {$descricaoStatusNovo} <i class='fas fa-reply'></i> {$descricaoStatusAtual}";

            if ($statusImplantacao < 5)
            {
                $dados["status_implantacao"] = 1;
            }

            $model = new Model();
            $model->insert("observacaoAcompanhamentoImplantacao", $dadosObservacao);
            $this->update(null, $dados, "codigo = {$codigoImplantacao}");
            $this->Db->commit();
            return true;
        }
        catch (\Exception $e)
        {
            $this->Db->rollBack();
            self::$msgErro = "Falha ao voltar cliente para status anterior";
            return false;
        }
    }

    public function agendarInstalacao($dados)
    {
        $conversao = new conversaoHelper();
        $hoje = date("Y-m-d H:i:s");
        $statusImplantacao = 2;
        $dados["data_alt"] = $hoje;
        $dados["codigo_status"] = $statusImplantacao;
        $dados["codigo_consultor_instalacao"] = $dados["codigo_consultor"];
        $dados["impressora"] = empty($dados["impressora"]) ? 0 : $dados["impressora"];
        $dados["computador"] = empty($dados["computador"]) ? 0 : $dados["computador"];
        $dados["migrar_banco"] = empty($dados["migrar_banco"]) ? 0 : $dados["migrar_banco"];
        $dados["migrar_banco_cliente"] = empty($dados["migrar_banco_cliente"]) ? 0 : $dados["migrar_banco_cliente"];
        $dados["migrar_banco_produto"] = empty($dados["migrar_banco_produto"]) ? 0 : $dados["migrar_banco_produto"];
        $dados["migrar_banco_fornecedor"] = empty($dados["migrar_banco_fornecedor"]) ? 0 : $dados["migrar_banco_fornecedor"];
        $dados["migrar_banco_financeiro"] = empty($dados["migrar_banco_financeiro"]) ? 0 : $dados["migrar_banco_financeiro"];

        if (empty($dados["codigo_consultor_instalacao"]))
        {
            self::$msgErro = "Informe o consultor da instalação";
            return false;
        }
        else if (empty($dados["data_agendamento_instalacao"]))
        {
            self::$msgErro = "Informe a data marcada para instalação";
            return false;
        }
        else if (empty($dados["hora_agendamento_instalacao"]))
        {
            self::$msgErro = "Informe a hora marcada para instalação";
            return false;
        }

        $dataAgendamento = $dados["data_agendamento_instalacao"];
        $dados["data_agendamento_instalacao"] = $conversao->ConvDate($dados["data_agendamento_instalacao"]) . " 00:00:00";
        $codigo = $dados["codigo"];
        $observacao = $dados["observacao"];

        unset($dados["codigo"], $dados["observacao"], $dados["codigo_cliente"]);
        $this->abreTransacao();

        try
        {
            $implantacao = $this->read(null, null, null, null, "codigo = {$codigo}");

            if (empty($implantacao))
            {
                $this->Db->rollBack();
                self::$msgErro = "Informações da implantação não localizada";
                return false;
            }

            $implantacao = $implantacao[0];

            if (strtotime($implantacao["data_agendamento_instalacao"]) < 1)
            {
                $text = "Instalação agendada \n";
                $text .= "Data: " . $dataAgendamento . " Hora: {$dados['hora_agendamento_instalacao']} \n";
                $text .= "Falei com: {$dados['contato']} \n";
                $observacao = "{$text} Observação: {$observacao}";
            }

            if (!empty($observacao))
            {
                $dadosObservacao = [
                    "data_cad" => $hoje,
                    "data_alt" => $hoje,
                    "codigo_implantacao" => $codigo,
                    "status_implantacao" => $statusImplantacao,
                    "observacao" => $observacao,
                    "codigo_usuario" => self::codigoFuncionario()
                ];

                $model = new Model();
                $model->insert("observacaoAcompanhamentoImplantacao", $dadosObservacao);
            }

            $this->update(null, $dados, "codigo = {$codigo}");
            $this->Db->commit();
            return true;
        }
        catch (\Exception $e)
        {
            $this->Db->rollBack();
            self::$msgErro = "Falha ao habilitar cliente para instalação";
            return false;
        }
    }

    public function agendarImplantacao($dados)
    {
        $hoje = date("Y-m-d H:i:s");
        $conversao = new conversaoHelper();
        $statusImplantacao = 3;
        $codigo = $dados["codigo"];
        $dados["data_alt"] = $hoje;
        $dados["codigo_status"] = $statusImplantacao;
        $dados["codigo_consultor_implantacao"] = $dados["codigo_consultor"];

        if (empty($dados["codigo_consultor_implantacao"]))
        {
            self::$msgErro = "Informe o consultor da implantação";
            return false;
        }
        else if (empty($dados["data_agendamento_implantacao"]))
        {
            self::$msgErro = "Informe a data marcada para implantação";
            return false;
        }
        else if (empty($dados["hora_agendamento_implantacao"]))
        {
            self::$msgErro = "Informe a hora marcada para implantação";
            return false;
        }

        $dataAgendamento = $dados["data_agendamento_implantacao"];
        $dados["data_agendamento_implantacao"] = $conversao->ConvDate($dados["data_agendamento_implantacao"]) . " 00:00:00";
        $observacao = $dados["observacao"];

        unset($dados["codigo"], $dados["observacao"], $dados["codigo_cliente"]);
        $this->abreTransacao();

        try
        {
            $implantacao = $this->read(null, null, null, null, "codigo = {$codigo}");

            if (empty($implantacao))
            {
                $this->Db->rollBack();
                self::$msgErro = "Informações da implantação não localizada";
                return false;
            }

            $implantacao = $implantacao[0];

            if (strtotime($implantacao["data_agendamento_implantacao"]) < 1)
            {
                $text = "Implantação agendada \n";
                $text .= "Data: " . $dataAgendamento . " Hora: {$dados['hora_agendamento_implantacao']} \n";
                $text .= "Falei com: {$dados['contato']} \n";
                $observacao = "{$text} Observação: {$observacao}";
            }

            if (!empty($observacao))
            {
                $dadosObservacao = [
                    "data_cad" => $hoje,
                    "data_alt" => $hoje,
                    "codigo_implantacao" => $codigo,
                    "status_implantacao" => $statusImplantacao,
                    "observacao" => $observacao,
                    "codigo_usuario" => self::codigoFuncionario()
                ];

                $model = new Model();
                $model->insert("observacaoAcompanhamentoImplantacao", $dadosObservacao);
            }

            $this->update(null, $dados, "codigo = {$codigo}");
            $this->Db->commit();
            return true;
        }
        catch (\Exception $e)
        {
            $this->Db->rollBack();
            self::$msgErro = "Falha ao habilitar cliente para implantação";
            return false;
        }
    }

    public function listarIDClienteHabilitado()
    {
        $lista = $this->read(null, ["codigo_cliente AS clienteCodigo" => ""], null, null, "codigo > 0", null, null, null);

        if (count($lista) > 0)
        {
            $listaIds = implode(",", array_column($lista, "clienteCodigo"));
            return $listaIds;
        }

        return null;
    }

    public function listarIDProspectHabilitado()
    {
        $lista = $this->read(null, ["codigo_prospect AS prospectCodigo" => ""], null, null, "codigo > 0", null, null, null);

        if (count($lista) > 0)
        {
            $lista = array_filter(array_column($lista, "prospectCodigo"));
            $listaIds = implode(",", $lista);
            return $listaIds;
        }

        return null;
    }

    public function listar($where)
    {
        return $this->readPaginate(
            null,
            [
                "acompanhamentoImplantacao.*" => "",

                "statusAcompanhamentoImplantacao.codigo as statusAcompanhamentoImplantacaoCodigo" => "",
                "statusAcompanhamentoImplantacao.descricao as statusAcompanhamentoImplantacaoDescricao" => "",
                "statusAcompanhamentoImplantacao.cor as statusAcompanhamentoImplantacaoCor" => "",

                "IF (origem = 'PEDIDO',  prospect.codigo,cliente.codigo) AS clienteCodigo" => "",
                "IF (origem = 'PEDIDO',  prospect.nome_cliente,cliente.nome) AS clienteNome" => "",
                "IF (origem = 'PEDIDO',  prospect.nome_cliente_razao,cliente.razao) AS clienteNome_cliente_razao" => "",
                "IF (origem = 'PEDIDO',  prospect.cnpj_cpf,cliente.cnpjCpf) AS clienteCnpjCpf" => "",

                "cidade.codigo AS cidadeCodigo" => "",
                "cidade.nome AS cidadeNome" => "",

                "uf.codigo AS ufCodigo" => "",
                "uf.sigla AS ufSigla" => "",

                "vendedor.codigo AS vendedorCodigo" => "",
                "vendedor.nome AS vendedorNome" => "",
                "vendedor.cnpj_cpf AS vendedorCnpjCpf" => "",

                "funcionario.codigo AS funcionarioCodigo" => "",
                "funcionario.nome AS funcionarioNome" => "",
                "funcionario.cnpj_cpf AS funcionarioCnpjCpf" => "",

                "funcionarioInstalacao.codigo AS funcionarioInstalacaoCodigo" => "",
                "funcionarioInstalacao.nome AS funcionarioInstalacaoNome" => "",
                "funcionarioInstalacao.cnpj_cpf AS funcionarioInstalacaoCnpjCpf" => "",

                "funcionarioImplantacao.codigo AS funcionarioImplantacaoCodigo" => "",
                "funcionarioImplantacao.nome AS funcionarioImplantacaoNome" => "",
                "funcionarioImplantacao.cnpj_cpf AS funcionarioImplantacaoCnpjCpf" => "",

                "responsavelCliente.codigo AS responsavelProspectCodigo" => "",
                "responsavelCliente.nome AS responsavelProspectNome_responsavel" => "",
                "responsavelCliente.cpf AS responsavelProspectCpf_responsavel" => "",
                "responsavelCliente.email AS responsavelProspectEmail_responsavel" => "",

                "(SELECT data_cad FROM adendo WHERE acompanhamentoImplantacao.origem = 'ADENDO' AND acompanhamentoImplantacao.codigo_origem = adendo.codigo) AS dataAprovacaoAdendo" => "",
                "(SELECT data_alt FROM adendo WHERE acompanhamentoImplantacao.origem = 'ADENDO' AND acompanhamentoImplantacao.codigo_origem = adendo.codigo) AS dataAssinaturaAdendo" => "",

                "(SELECT dataValidacao FROM pedidoValidado WHERE tipoValidacao = 3 AND (acompanhamentoImplantacao.origem = 'PEDIDO' AND acompanhamentoImplantacao.codigo_origem = pedidoValidado.codigoPedido) ORDER BY dataValidacao DESC LIMIT 1) AS dataAprovacao" => "",
                "(SELECT dataValidacao FROM pedidoValidado WHERE tipoValidacao = 4 AND (acompanhamentoImplantacao.origem = 'PEDIDO' AND acompanhamentoImplantacao.codigo_origem = pedidoValidado.codigoPedido) ORDER BY dataValidacao DESC LIMIT 1) AS dataAssinatura" => ""
            ],
            null,
            "
                INNER JOIN statusAcompanhamentoImplantacao ON statusAcompanhamentoImplantacao.codigo = acompanhamentoImplantacao.codigo_status
                LEFT JOIN cliente ON (cliente.codigo = acompanhamentoImplantacao.codigo_cliente)
                LEFT JOIN prospect ON (prospect.codigo = acompanhamentoImplantacao.codigo_prospect)
                LEFT JOIN cidade ON IF (origem = 'PEDIDO', cidade.codigo = prospect.cidade_codigo, cidade.codigo = cliente.cidade_codigo)
                LEFT JOIN uf ON uf.codigo = cidade.codigo_uf
                LEFT JOIN funcionario ON funcionario.codigo = acompanhamentoImplantacao.codigo_consultor
                LEFT JOIN funcionario AS funcionarioInstalacao ON funcionarioInstalacao.codigo = acompanhamentoImplantacao.codigo_consultor_instalacao
                LEFT JOIN funcionario AS funcionarioImplantacao ON funcionarioImplantacao.codigo = acompanhamentoImplantacao.codigo_consultor_implantacao
                LEFT JOIN responsavelCliente ON (responsavelCliente.codigo_cliente = cliente.codigo AND responsavelCliente.status = 1)
                LEFT JOIN funcionario as vendedor ON vendedor.codigo = prospect.codigo_vendedor
            ",
            $where . " AND CASE WHEN (acompanhamentoImplantacao.codigo_cliente > 0) THEN cliente.status = 1 ELSE prospect.status = 1 END",
            null,
            "acompanhamentoImplantacao.data_habilitacao_implantacao DESC",
            25
        );
    }

    public function listarContador($where)
    {
        return $this->read(
            null,
            [
                "count(1) AS quantidade" => "",
                "statusAcompanhamentoImplantacao.codigo AS codigo" => "",
                "statusAcompanhamentoImplantacao.descricao AS descricao" => "",
                "statusAcompanhamentoImplantacao.cor AS cor" => ""
            ],
            null,
            "
                INNER JOIN statusAcompanhamentoImplantacao ON statusAcompanhamentoImplantacao.codigo = acompanhamentoImplantacao.codigo_status
                LEFT JOIN prospect ON (prospect.codigo = acompanhamentoImplantacao.codigo_prospect)
                LEFT JOIN cliente ON (cliente.codigo = acompanhamentoImplantacao.codigo_cliente AND cliente.clienteEasyRen = 0)
            ",
            $where . " AND CASE WHEN (acompanhamentoImplantacao.codigo_cliente > 0) THEN cliente.status = 1 ELSE prospect.status = 1 END",
            " GROUP BY acompanhamentoImplantacao.codigo_status ",
            "acompanhamentoImplantacao.codigo_status ASC",
            null
        );
    }

    public function listarClienteImplantacao($codigoCliente)
    {
        return $this->read(
            null,
            [
                "acompanhamentoImplantacao.*" => "",

                "statusAcompanhamentoImplantacao.codigo as statusAcompanhamentoImplantacaoCodigo" => "",
                "statusAcompanhamentoImplantacao.descricao as statusAcompanhamentoImplantacaoDescricao" => "",
                "statusAcompanhamentoImplantacao.cor as statusAcompanhamentoImplantacaoCor" => "",

                "prospect.codigo AS clienteCodigo" => "",
                "prospect.nome_cliente AS clienteNome" => "",
                "prospect.cnpj_cpf AS clienteCnpjCpf" => "",

                "cidade.codigo AS cidadeCodigo" => "",
                "cidade.nome AS cidadeNome" => "",

                "uf.codigo AS ufCodigo" => "",
                "uf.sigla AS ufSigla" => "",

                "funcionario.codigo AS funcionarioCodigo" => "",
                "funcionario.nome AS funcionarioNome" => "",
                "funcionario.cnpj_cpf AS funcionarioCnpjCpf" => ""
            ],
            null,
            "
                INNER JOIN prospect ON prospect.codigo = acompanhamentoImplantacao.codigo_prospect
                INNER JOIN statusAcompanhamentoImplantacao ON statusAcompanhamentoImplantacao.codigo = acompanhamentoImplantacao.codigo_status
                INNER JOIN cidade ON cidade.codigo = prospect.cidade_codigo
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
                LEFT JOIN funcionario ON funcionario.codigo = acompanhamentoImplantacao.codigo_consultor
            ",
            "prospect.codigo = {$codigoCliente}",
            null,
            null,
            null,
            null
        );
    }

    public function buscaUltimoPedidoProcessoClienteProcesso($codigo)
    {
        $lista = $this->read(
            null,
            [
                "pedido.codigo" => "",
            ],
            "cliente",
            "INNER JOIN pedido ON pedido.codigo_prospect = cliente.codigo_cliente_web",
            "cliente.codigo = {$codigo}",
            null,
            "pedido.data_alt DESC",
            1
        );

        return (count($lista) > 0) ? $lista[0]["codigo"] : 0;
    }

    private static function codigoFuncionario()
    {
        return $_SESSION['dataEntidade'][0]["codigoFuncionario"];
    }

    private static function montaDescricaoStatusImplantacao($status)
    {
        $model = new acompanhamentoImplantacaoModel();
        $listaStatus = $model->read(null, null, "statusAcompanhamentoImplantacao", null, null, null, null, null);

        $descricaoStatus = array_filter($listaStatus, function ($item) use ($status)
        {
            return ($item["codigo"] == $status) ? $item : null;
        });

        $descricaoStatus = array_shift($descricaoStatus);
        $html = "<span class='label' style='padding: 1px 4px; background-color: {$descricaoStatus['cor']}'>{$descricaoStatus['descricao']}</span>";
        return $html;
    }
}