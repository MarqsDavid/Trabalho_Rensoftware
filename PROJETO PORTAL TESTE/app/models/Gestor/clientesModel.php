<?php

class clientesModel extends Model
{
    public $_tabela = "cliente";

    // Dois ultimos Valores Invertidos $limit = orderby && $orderby = limit
    public function consultaCliente($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate(
            $top,
            [
                "cliente.codigo" => "",
                "cliente.nome" => "",
                "cliente.razao" => "",
                "cliente.cnpjCpf" => "",
                "cliente.email" => "",
                "cliente.fone" => "",
                "cliente.status" => "",
                "cliente.representante_codigo" => "",
                "cliente.codigo_cliente_web" => "",
                "cliente.clienteEasyRen" => "",
                "cliente.ativo" => "",
                "cliente.dataMigracaoPlataformaHibrida" => "",
                "cliente.dataMigracao" => "",
                "cliente.statusCompraErpWeb" => "",
                "cliente.demostracaoClienteEasyRen" => "",
                "cliente.codigoGerenteComercial " => "",
                "cliente.codigoConsultorVenda" => "",
                "cliente.codigoConsultorTecnico" => "",
                "date(cliente.dataCadastroAtualizarValor) dataCadastroAtualizarValor" => "",

                "u.sigla ufsigla" => "",
                "c.nome cidadeNome" => "",

                "revenda.codigo codigoRevenda" => "",
                "revenda.nome nomeRevenda" => "",

                "clienteAmbienteDemoEasyRen.email AS emailDemo" => "",
                "clienteAmbienteDemoEasyRen.cnpjCpf AS cnpjCpfDemo" => "",
                "clienteAmbienteDemoEasyRen.senhaAcesso AS senhaAcessoDemo" => "",

                "consultorVenda.codigo AS consultorCodigo" => "",
                "consultorVenda.nome AS consultorNome" => "",

                "gerenteComercial.codigo AS gerenteComercialCodigo" => "",
                "gerenteComercial.nome AS gerenteComercialNome" => "",

                "consultorTecnico.codigo AS consultorTecnicoCodigo" => "",
                "consultorTecnico.nome AS consultorTecnicoNome" => "",

                "cliente.percentual_comissao_easyren" => "",
                "(SELECT SUM(valor_mensalidade) FROM clienteAplicativo where codigo_cliente = cliente.codigo) AS valor_mensalidade" => ""
            ],
            $tabela,
            "
                INNER JOIN cidade c ON c.codigo = cliente.cidade_codigo 
                INNER JOIN uf u ON u.codigo = c.codigo_uf 
                INNER JOIN unidade revenda ON revenda.codigo = cliente.representante_codigo
                LEFT JOIN clienteAmbienteDemoEasyRen ON cliente.codigo = clienteAmbienteDemoEasyRen.cliente_codigo
                LEFT JOIN funcionario gerenteComercial ON gerenteComercial.codigo = cliente.codigoGerenteComercial
                LEFT JOIN funcionario consultorVenda ON consultorVenda.codigo = cliente.codigoConsultorVenda
                LEFT JOIN funcionario consultorTecnico ON consultorTecnico.codigo = cliente.codigoConsultorTecnico
            ",
            $where,
            "{$and} GROUP BY cliente.codigo",
            $limit,
            $orderby
        );
    }

    public function listaAjustaMensalidade($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        $response = $this->readPaginate(
            $top,
            [
                "cliente.codigo" => "",
                "sum(clienteAplicativo.valor_mensalidade) valorTotal" => "",
                "cliente.nome" => "",
                "cliente.razao" => "",
                "cliente.cnpjCpf" => "",
                "cliente.email" => "",
                "cliente.fone" => "",
                "cliente.status" => "",
                "cliente.representante_codigo" => "",
                "cliente.codigo_cliente_web" => "",
                "cliente.clienteEasyRen" => "",
                "cliente.ativo" => "",
                "cliente.dataMigracaoPlataformaHibrida" => "",
                "cliente.dataMigracao" => "",
                "date_format(cliente.ajusteMensalidade,'%d/%m/%Y %H:%i:%s') ajusteMensalidade" => "",
                "date(cliente.dataCadastroAtualizarValor) dataCadastroAtualizarValor" => "",

                "u.sigla ufsigla" => "",
                "c.nome cidadeNome" => "",
            ],
            $tabela,
            "inner join clienteAplicativo on clienteAplicativo.codigo_cliente = cliente.codigo
            inner join cidade c on c.codigo = cliente.cidade_codigo 
            inner join uf u on u.codigo = c.codigo_uf",
            $where,
            "group by cliente.codigo",
            'cliente.nome asc',
            $limit
        );
        foreach ($response['dados'] as $key => $value)
        {
            if ($response['dados'][$key]['valorTotal'] > 0)
            {
                $response['dados'][$key] = $value;
            }
            else
            {
                unset($response['dados'][$key]);
            }
        }
        return $response;
    }

    public function listaAjustaMensalidadeQuery($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        $tabela = "cliente";

        $response = $this->read(
            $top,
            [
                "cliente.codigo" => "",
                "(
                    SELECT 
                    SUM(clienteAplicativo.valor_mensalidade)
                    FROM clienteAplicativo
                    WHERE codigo_cliente = cliente.codigo and clienteAplicativo.valor_mensalidade > 0
                ) valorTotal" => "",
                "(SELECT 
                    group_concat(clienteAplicativo.codigo_aplicativo)
                    FROM clienteAplicativo
                    WHERE codigo_cliente = cliente.codigo and clienteAplicativo.valor_mensalidade > 0
                ) codigosApp" => "",
                "cliente.nome" => "",
                "cliente.razao" => "",
                "cliente.cnpjCpf" => "",
                "cliente.email" => "",
                "cliente.fone" => "",
                "cliente.status" => "",
                "cliente.representante_codigo" => "",
                "cliente.codigo_cliente_web" => "",
                "cliente.clienteEasyRen" => "",
                "cliente.ativo" => "",
                "cliente.dataMigracaoPlataformaHibrida" => "",
                "cliente.dataMigracao" => "",
                "cliente.ajusteMensalidade" => "",
                "date(cliente.dataCadastroAtualizarValor) dataCadastroAtualizarValor" => "",
                "u.sigla ufsigla" => "",
                "c.nome cidadeNome" => "",
            ],
            $tabela,
            "inner join clienteAplicativo on clienteAplicativo.codigo_cliente = cliente.codigo
            inner join cidade c on c.codigo = cliente.cidade_codigo 
            inner join uf u on u.codigo = c.codigo_uf",
            $where,
            "group by cliente.codigo",
            $orderby,
            $limit
        );
        foreach ($response['dados'] as $key => $value)
        {
            if ($response['dados'][$key]['valorTotal'] > 0)
            {
                $response['dados'][$key] = $value;
            }
            else
            {
                unset($response['dados'][$key]);
            }
        }
        return $response;
    }

    public function getCliente($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function listaClientePorFiltro($top, $colunas, $join, $and, $limit, $orderby, $filtroCliente)
    {
        $wherePadrao = "cliente.codigo > 0";

        if (isset($filtroCliente["ativo"]) && ($filtroCliente["ativo"] != '' && $filtroCliente["ativo"] != '-1'))
        {
            $wherePadrao .= " AND cliente.status = " . $filtroCliente['ativo'] . " ";
        }
        else
        {
            $wherePadrao .= " AND cliente.status = 1";
        }
        
        $filtroCidadeValido = (isset($filtroCliente["cidade"]) && ($filtroCliente["cidade"] != '' && $filtroCliente["cidade"] != '-1'));

        if($filtroCidadeValido)
        {
            $wherePadrao .= " AND c.codigo = {$filtroCliente['cidade']}";
        }

        if((isset($filtroCliente["bairro"]) && ($filtroCliente["bairro"] != '' && $filtroCliente["bairro"] != '-1')) && $filtroCidadeValido)
        {
            $wherePadrao .= " AND cliente.bairro LIKE '%{$filtroCliente['bairro']}%'";
        }

        if ($filtroCliente["clienteEasyRen"] == 1)
        {
            $wherePadrao .= " AND cliente.clienteEasyRen = 1 ";
        }
        elseif ($filtroCliente["clienteEasyRen"] == 2)
        {
            $wherePadrao .= " AND cliente.clienteEasyRen != 1 ";
        }

        if ($filtroCliente['nome'] != '')
        {
            $conversao = new conversaoHelper();
            $verificaInteiro = $conversao->isInt($filtroCliente['nome']);

            if ($verificaInteiro)
            {
                $filtrofiltroClienteInt = $conversao->soNumero($filtroCliente['nome']);
                $wherePadrao .= " AND (cliente.codigo = {$filtrofiltroClienteInt} OR LIMPA_CPF_CNPJ(cliente.cnpjCpf) = {$filtrofiltroClienteInt})";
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

        if ($filtroCliente["consultorTecnico"] > 0)
        {
            $wherePadrao .= " AND cliente.codigoConsultorTecnico = '" . $filtroCliente["consultorTecnico"] . "' ";
        }
        else if ($filtroCliente['consultorTecnico'] == "-2")
        {
            $wherePadrao .= " AND (cliente.codigoConsultorTecnico IS NULL OR cliente.codigoConsultorTecnico = '' OR cliente.codigoConsultorTecnico = 1)";
        }
        else 
        {
            $wherePadrao .= " AND cliente.codigoConsultorTecnico > 1";
        }

        if ($filtroCliente["revenda"] > 0)
        {
            $wherePadrao .= " AND revenda.codigo = {$filtroCliente["revenda"]}";
        }
        else
        {
            $wherePadrao .= " AND revenda.codigo = 1";
        }

        if($colunas == null)
        {
            $colunas = [
                "cliente.codigo" => "",
                "cliente.nome" => "",
                "cliente.razao" => "",
                "cliente.cnpjCpf" => "",
                "cliente.email" => "",
                "cliente.status" => "",
                "cliente.bairro" => "",
                "cliente.representante_codigo" => "",
                "cliente.clienteEasyRen" => "",
                "cliente.ativo" => "",
                "cliente.codigoConsultorTecnico" => "",
                "date(cliente.dataCadastroAtualizarValor) dataCadastroAtualizarValor" => "",

                "u.sigla ufsigla" => "",
                "c.nome cidadeNome" => "",

                "revenda.codigo codigoRevenda" => "",
                "revenda.nome nomeRevenda" => "",

                "clienteAmbienteDemoEasyRen.email AS emailDemo" => "",
                "clienteAmbienteDemoEasyRen.cnpjCpf AS cnpjCpfDemo" => "",
                "clienteAmbienteDemoEasyRen.senhaAcesso AS senhaAcessoDemo" => "",

                "consultorTecnico.codigo AS consultorTecnicoCodigo" => "",
                "consultorTecnico.nome AS consultorTecnicoNome" => "",
            ];
        }

        if ($join == null)
        {
            $join = "
                INNER JOIN cidade c ON c.codigo = cliente.cidade_codigo 
                INNER JOIN uf u ON u.codigo = c.codigo_uf 
                INNER JOIN unidade revenda ON revenda.codigo = cliente.representante_codigo
                LEFT JOIN clienteAmbienteDemoEasyRen ON cliente.codigo = clienteAmbienteDemoEasyRen.cliente_codigo
                LEFT JOIN funcionario consultorTecnico ON consultorTecnico.codigo = cliente.codigoConsultorTecnico
            ";
        }

        $consultaCliente = new clientesModel();

        if ($limit === null)
        {
            return $consultaCliente->read($top, $colunas, null, $join, $wherePadrao, $and, $orderby, $limit);
        }
        else
        {
            return $consultaCliente->readPaginate($top, $colunas, null, $join, $wherePadrao, $and, $orderby, $limit);
        }
    }

    public function getBairrosComRegistro($filtroCliente)
    {
        $listaBairros = $this->listaClientePorFiltro("DISTINCT", [
            "UPPER(TRIM(cliente.bairro)) as codigo" => "", 
            "UPPER(TRIM(cliente.bairro)) as nome" => ""
        ], null, null, null, null, $filtroCliente);

        return $listaBairros;
    }

    public function getClienteFontratoDigital($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read(
            $top,
            [
                'cliente.codigo codigoCliente' => '',
                'p.codigo codigoProspect' => '',
                'ped.codigo codigoPedido' => '',
            ],
            $tabela,
            "INNER JOIN prospect p ON cliente.codigo_cliente_web = p.codigo
            INNER JOIN pedido ped ON ped.codigo_prospect = p.codigo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function getClienteDivergente($top, $colunas, $tabela, $join, $where, $and)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function updateConsultor($codigoCliente, $tipoConsultor, $codigoConsultor)
    {
        if($tipoConsultor == "tecnico")
        {
            return $this->update(null, ["codigoConsultorTecnico" => "{$codigoConsultor}"], "codigo in ({$codigoCliente})");
        }
    }

    public function getClienteAssinaContratoDigital($where)
    {
        return $this->read(
            $top,
            [
                "cliente.*" => "",

                "cid.nome cidadeCliente" => "",

                "uf.nome ufCliente" => "",
                "uf.sigla ufSiglaCliente" => "",

                "r.nome responsavelNome" => "",
                "r.cpf responsavelCpf" => "",
                "r.rg responsavelRg" => "",

                "cidR.nome cidadeRevend" => "",
            ],
            $tabela,
            "
                INNER JOIN cidade cid on cid.codigo = cliente.cidade_codigo
                INNER JOIN uf uf on uf.codigo = cid.codigo_uf
                INNER JOIN responsavelCliente r ON cliente.codigo = r.codigo_cliente
                INNER JOIN unidade u on u.codigo = cliente.representante_codigo
                INNER JOIN cidade cidR on cidR.codigo = u.codCidade",
            $where,
            $and,
            $orderby,
            1
        );
    }

    public function getClienteDeletar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaClienteEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read(
            $top,
            [
                "cliente.statusCompraErpWeb statusCompraErpWeb" => "",
                "cliente.codigo codigoCliente" => "",
                "cliente.ativo ativoCliente" => "",
                "cliente.bairro bairroCliente" => "",
                "cliente.celular celularCliente" => "",
                "cliente.cep cepCliente" => "",
                "cliente.cnpjCpf cnpjCpfCliente" => "",
                "cliente.contato contatoCliente" => "",
                "date(cliente.data_cad) data_cadCliente" => "",
                "cliente.email emailCliente" => "",
                "cliente.endereco enderecoCliente" => "",
                "cliente.fone foneCliente" => "",
                "cliente.infoAdicionais infoAdicionaisCliente" => "",
                "cliente.tipo_pessoa tipo_pessoaCliente" => "",
                "cliente.nome nomeCliente" => "",
                "cliente.razao razaoCliente" => "",
                "cliente.token tokenCliente" => "",
                "cliente.mac_server mac_serverCliente" => "",
                "cliente.limite_cr limite_crCliente" => "",
                "cliente.cidade_codigo cidade_codigoCliente" => "",
                "cliente.representante_codigo representante_codigoCliente" => "",
                "cliente.contabilidade_codigo contabilidade_codigoCliente" => "",
                "cliente.data_ultima_pesquisa_api data_ultima_pesquisa_apiCliente" => "",
                "cliente.codigo_cliente_web codigo_cliente_webCliente" => "",
                "cliente.data_atualizacao data_atualizacaoCliente" => "",
                "cliente.data_sincronizacao data_sincronizacaoCliente" => "",
                "cliente.dia_vencimento_boleto dia_vencimento_boletoCliente" => "",
                "cliente.status_ambiente_app status_ambiente_appCliente" => "",
                "cliente.ambienteIntegracaoMobile ambienteIntegracaoMobileCliente" => "",
                "cliente.codigoAlternativo codigoAlternativoCliente" => "",
                "cliente.pessoaJuridica pessoaJuridicaCliente" => "",
                "cliente.fone2 fone2Cliente" => "",
                "cliente.fone3 fone3Cliente" => "",
                "cliente.fax faxCliente" => "",
                "cliente.motivoInativacao motivoInativacao" => "",
                "cliente.codigo_ClassificacaoCliente codigo_ClassificacaoClienteCliente" => "",
                "cliente.codigoConsultorTecnico codigoConsultorTecnicoCliente" => "",
                "cliente.codigo_ramoAtividade codigo_ramoAtividadeCliente" => "",
                "cliente.codigoParceiro codigoParceiroCliente" => "",
                "cliente.numeroEndereco numeroEnderecoCliente" => "",
                "cliente.inscricaoMunicipal inscricaoMunicipalCliente" => "",
                "cliente.skype skypeCliente" => "",
                "cliente.codigo_contaBancaria codigo_contaBancariaCliente" => "",
                "cliente.inscricaoEstadual inscricaoEstadualCliente" => "",
                "cliente.RG RGCliente" => "",
                "cliente.gerarNfseBoletoAberto gerarNfseBoletoAbertoCliente" => "",
                "date(cliente.dataCadastroAtualizarValor) dataCadastroAtualizarValorCliente" => "",
                "cliente.observacao observacaoCliente" => "",
                "date(cliente.dataAberturaEmpresa) dataAberturaEmpresaCliente" => "",
                "date(cliente.dataPrimeiraMensalidade) dataPrimeiraMensalidadeCliente" => "",
                "cliente.codigoFilialGrupo codigoFilialGrupoCliente" => "",
                "cliente.status statusCliente" => "",
                "cliente.statusMigracao" => "",
                "cliente.dataMigracao" => "",
                "cliente.clienteIsentoCobranca" => "",
                "cliente.clienteEasyRen" => "",
                "cliente.motivoCancelamento" => "",
                "cliente.status" => "",
                "cliente.percentual_comissao_easyren" => "",
                "cliente.dataMigracaoPlataformaHibrida" => "",
                "cliente.senhaInicialEasyren" => "",
                "cliente.email as emailEasyren" => "",
                "cliente.modeloCertificado modeloCertificado" => "",
                "cliente.fprint fprint" => "",
                "date_format(cliente.ajusteMensalidade, '%d/%m/%Y %H:%i:%s') dataReajusteMensalidade" => "",
                "cliente.clienteParticipaTreinamentoEasyRen" => "",

                "motivoCancelamento.descricao as motivoInativacaoCliente" => "",
                "motivoCancelamento.codigo as motivoInativacaoClienteCodigo" => "",

                "f.codigo codigoFuncionario" => "",
                "f.data_cad data_cadFuncionario" => "",
                "f.data_alt data_altFuncionario" => "",
                "f.codigo_cargo codigo_cargoFuncionario" => "",
                "f.imagem imagemFuncionario" => "",
                "f.nome nomeFuncionario" => "",
                "f.nascimento nascimentoFuncionario" => "",
                "f.inf_adion inf_adionFuncionario" => "",
                "f.promoces promocesFuncionario" => "",
                "f.alt_salario alt_salarioFuncionario" => "",
                "f.motivo_demis motivo_demisFuncionario" => "",
                "f.ultimo_cargo ultimo_cargoFuncionario" => "",
                "f.ultimo_salar ultimo_salarFuncionario" => "",
                "f.hist_final hist_finalFuncionario" => "",
                "f.tipo_pessoa tipo_pessoaFuncionario" => "",
                "f.bairro bairroFuncionario" => "",
                "f.admissao admissaoFuncionario" => "",
                "f.demissao demissaoFuncionario" => "",
                "f.salario salarioFuncionario" => "",
                "f.cep cepFuncionario" => "",
                "f.cnpj_cpf cnpj_cpfFuncionario" => "",
                "f.codigo_cidade codigo_cidadeFuncionario" => "",
                "f.email emailFuncionario" => "",
                "f.endereco enderecoFuncionario" => "",
                "f.fone foneFuncionario" => "",
                "f.celular celularFuncionario" => "",
                "f.crc crcFuncionario" => "",
                "f.percentual_comissao percentual_comissaoFuncionario" => "",
                "f.observacao observacaoFuncionario" => "",
                "f.status statusFuncionario" => "",
                "f.tipo_entidade tipo_entidadeFuncionario" => "",
                "f.codigo_unidade codigo_unidadeFuncionario" => "",
                "f.codigo_cliente codigo_clienteFuncionario" => "",
                "f.codigo_contabilidade codigo_contabilidadeFuncionario" => "",
                "f.codigo_parceiro codigo_parceiroFuncionario" => "",
                "f.token tokenFuncionario" => "",
                "f.vendedor vendedorFuncionario" => "",
                "f.rg rgFuncionario" => "",
                "f.pessoaJuridica pessoaJuridicaFuncionario" => "",
                "f.principal principalFuncionario" => "",

                "u.email emailUsuario" => "",
                "u.senha senhaUsuario" => "",

                "c.codigo codigoCidade" => "",
                "c.codigo_uf codigoEstado" => "",

                "resp.codigo codigoResp" => "",
                "resp.codigo_cliente codigo_clienteResp" => "",
                "resp.nome nomeResp" => "",
                "resp.fone foneResp" => "",
                "resp.celular celularResp" => "",
                "resp.email emailResp" => "",
                "resp.cpf cpfResp" => "",
                "resp.rg rgResp" => "",
                "resp.ssp sspResp" => "",
                "resp.exp expResp" => "",
                "resp.endereco enderecoResp" => "",
                "resp.bairro bairroResp" => "",
                "resp.codigo_cidade codigo_cidadeResp" => "",
                "resp.cep cepResp" => "",
                "resp.responsavel responsavelResp" => "",
                "resp.acionista acionistaResp" => "",
                "resp.cotista cotistaResp" => "",
                "resp.socio socioResp" => "",
                "resp.aniversario aniversarioResp" => "",
                "resp.data_cad data_cadResp" => "",
                "resp.data_alt data_altResp" => "",
                "resp.status statusResp" => "",

                "consultorVenda.codigo consultorVendaCodigo" => "",
                "consultorVenda.nome consultorVendaNome" => "",

                "gerenteComercial.codigo AS gerenteComercialCodigo" => "",
                "gerenteComercial.nome AS gerenteComercialNome" => "",

                "consultorTecnico.codigo AS consultorTecnicoCodigo" => "",
                "consultorTecnico.nome AS consultorTecnicoNome" => "",

                "pessoa.codigo AS pessoaCodigo" => ""
            ],
            $tabela,
            "
                INNER JOIN funcionario f ON f.codigo_cliente = cliente.codigo
                INNER JOIN usuario u on u.codigo_funcionario = f.codigo
                INNER JOIN cidade c on c.codigo = cliente.cidade_codigo
                INNER JOIN pessoa ON pessoa.token_entidade = cliente.token
                LEFT JOIN motivoCancelamento on motivoCancelamento.codigo = cliente.motivoCancelamento
                LEFT JOIN responsavelCliente resp on cliente.codigo = resp.codigo_cliente and resp.status != 2
                LEFT JOIN funcionario gerenteComercial ON gerenteComercial.codigo = cliente.codigoGerenteComercial
                LEFT JOIN funcionario consultorVenda ON consultorVenda.codigo = cliente.codigoConsultorVenda
                LEFT JOIN funcionario consultorTecnico ON consultorTecnico.codigo = cliente.codigoConsultorTecnico
            ",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    // Esse método tem a função de converter um pedido para um cliente.
    // Todo o processo começa em: http://222.222.1.23:8080/Gestor/pedidos/index/2019/125
    // e finaliza ta classe Controle de cliente

    // Atualização
    // 10/06/2020
    // Adicionada a atualização referente ao tipo de conta bancária, se for cliente easyren, adicinar a conta bancaria no automatico, se for cliente
    // enterprise adicionar outra conta bancaria
    public function gerarClienteConfirmacaoPedidoModel($codigoProspect, $codigoPedido, $tipoClienteContaBancaria = 0)
    {
        $urlDefault = $_SERVER['HTTP_REFERER'];
        $wherePadraoCliente = "codigo_cliente_web = {$codigoProspect}";
        $resultadoGestorCliente = $this->verificaSeExisteClienteParaInserirProspect(null, null, null, null, $wherePadraoCliente, null, null, null)[0];

        if (count($resultadoGestorCliente) > 0)
        {
            return ["tipo" => "alerta", "msg" => "Já existe um Cliente para esse Pedido", "voltarPara" => $urlDefault];
        }
        else
        {
            $wherePadraoProspect = " codigo = {$codigoProspect} ";
            $prospectGestor = new prospectGestorModel();
            $resultadoGestorProspect = $prospectGestor->consultaProspect(null, null, null, null, $wherePadraoProspect, null, null, null)[0];

            $verificaModel = new verificaModel();
            $emailValido = $verificaModel->ValidaEmail("{$resultadoGestorProspect['email']}");
            $cpfFuncionarioExiste = $verificaModel->DadosVerifica('funcionario', 'cnpj_cpf =' . '"' . $resultadoGestorProspect['cnpj_cpf'] . '"');
            $cpfCnpjCliente = $verificaModel->DadosVerifica('cliente', 'cnpjCpf  =' . '"' . $resultadoGestorProspect['cnpj_cpf'] . '"');
            $emailFuncionarioExiste = $verificaModel->DadosVerifica('funcionario', 'email    =' . '"' . $resultadoGestorProspect['email'] . '"');
            $emailCliente = $verificaModel->DadosVerifica('cliente', 'email    =' . '"' . $resultadoGestorProspect['email'] . '"');
            $emailUsuarioExiste = $verificaModel->DadosVerifica('usuario', 'email    =' . '"' . $resultadoGestorProspect['email'] . '"');
            $emailUnidadeExiste = $verificaModel->DadosVerifica('unidade', 'email    =' . '"' . $resultadoGestorProspect['email'] . '"');
            $emailContabilidadeExiste = $verificaModel->DadosVerifica('contabilidade', 'email    =' . '"' . $resultadoGestorProspect['email'] . '"');

            if ($emailValido == false)
            {
                return ["tipo" => "erro", "msg" => "E-mail do Prospect é inválido", "voltarPara" => $urlDefault, "campo" => "email"];
            }

            if ($cpfFuncionarioExiste == true)
            {
                return ["tipo" => "erro", "msg" => "O CPF/CNPJ do Prospect já está vinculado a um funcionário", "voltarPara" => $urlDefault, "campo" => "cpfFuncionario"];
            }

            if ($cpfCnpjCliente == true)
            {
                return ["tipo" => "erro", "msg" => "O CPF/CNPJ do Prospect já está vinculado a um cliente", "voltarPara" => $urlDefault, "campo" => "cpfCnpjCliente"];
            }

            $whereConfigConta = "codigo > 0";

            if ($tipoClienteContaBancaria == 0)
            {
                $whereConfigConta .= " and tipo_produto_faturamento = 0";
            }
            else if ($tipoClienteContaBancaria == 1)
            {
                $whereConfigConta .= " and tipo_produto_faturamento = 1";
            }
            else
            {
                $whereConfigConta .= " and tipo_produto_faturamento = null";
            }

            $gestorsession = new GestorSession();
            $configContaBancaria = new contaBancariaModel();
            $resultadoConfig = $configContaBancaria->selecinaContaBancaria(null, null, null, null, $whereConfigConta, null, null, 1);

            if (count($resultadoConfig) < 1)
            {
                echo $gestorsession->toastErro('', "Não existe uma conta bancária configurada corretamente")->redirect($urlDefault)->toastShow();
                exit;
            }

            // Aqui verifica se exite esse email para qualquer uma dessa pessoas,
            //caso existe, ele altera as seguintes variáveis
            $statusPessoas = 1;
            $ativoPessoas = true;
            $emailPessoas = $resultadoGestorProspect['email'];
            /**/
            if ($emailFuncionarioExiste == true || $emailCliente == true || $emailUsuarioExiste == true || $emailUnidadeExiste == true || $emailContabilidadeExiste == true)
            {
                /**/
                // $emailPessoas  = $resultadoGestorProspect['codigo'] . "_erro_" . $resultadoGestorProspect['email'];
                // /**/
                // $usuarioFuncionarioExistente = "nao";
                // /**/
                // $statusPessoas = 0;
                // /**/
                // $ativoPessoas  = false;
                /**/

                /**
                 * Thiago Barros - 05/01/2020
                 */
                echo $gestorsession->toastErro('', "O e-mail informado já está em uso, por favor altere a informação no cadastro do prospect e tente faturar novamente")->redirect($urlDefault)->toastShow();
                exit;
            }

            // FIM - Aqui verifica se exite esse email para qualquer uma dessa pessoas,
            // FIM - caso existe, ele altera as seguintes variáveis
            // $configuracao = new configuracaoGestorModel();
            // $dadosConfiguracao = $configuracao->getConfiguracaoGestor();

            $codigoClienteMax = $this->codigoMax('cliente') + 1;
            $conversor = new conversaoHelper();
            $clienteToken = $conversor->GeraToken();
            $dadosInserirCliente = [
                "codigo" => $codigoClienteMax,
                "email" => $emailPessoas,
                "ativo" => $ativoPessoas,
                "bairro" => $resultadoGestorProspect['bairro'],
                "cep" => $resultadoGestorProspect['cep'],
                "cnpjCpf" => $resultadoGestorProspect['cnpj_cpf'],
                "endereco" => $resultadoGestorProspect['endereco'],
                "fone" => $resultadoGestorProspect['fone'],
                "tipo_pessoa" => ($resultadoGestorProspect['tipo_pessoa'] == 2) ? 1 : 0,
                "nome" => $resultadoGestorProspect['nome_cliente'],
                "razao" => $resultadoGestorProspect['nome_cliente_razao'],
                "token" => $clienteToken,
                "cidade_codigo" => $resultadoGestorProspect['cidade_codigo'],
                "representante_codigo" => $resultadoGestorProspect['codigo_unidade'],
                "contabilidade_codigo" => $resultadoGestorProspect['codigo_contabilidade'],
                "codigo_cliente_web" => $resultadoGestorProspect['codigo'],
                "dia_vencimento_boleto" => 3,
                "status_ambiente_app" => 0,
                "ambienteIntegracaoMobile" => 0,
                "codigoAlternativo" => 0,
                "pessoaJuridica" => ($resultadoGestorProspect['tipo_pessoa'] == 2) ? 'sim' : 'nao',
                "fax" => $resultadoGestorProspect['fax'],
                "codigoConsultorTecnico" => $resultadoGestorProspect['codigo_vendedor'],
                "codigo_ramoAtividade" => $resultadoGestorProspect['codigo_ramo_atividade'],
                "codigoParceiro" => 0,
                "numeroEndereco" => $resultadoGestorProspect['numero'],
                "inscricaoMunicipal" => $resultadoGestorProspect['inscricao_mul'],
                "inscricaoEstadual" => $resultadoGestorProspect['inscricao_estadual'],
                "codigo_contaBancaria" => $resultadoConfig[0]['codigo'],
                "gerarNfseBoletoAberto" => 'nao',
                "dataCadastroAtualizarValor" => date("Y-m-d H:i:s"),
                "observacao" => $resultadoGestorProspect['observacao'],
                "status" => $statusPessoas,
                "usuarioFuncionarioExistente" => "nao",
                "data_cad" => date('Y-m-d H:i:s'),
            ];

            $codigoFuncionarioMax = $this->codigoMax('funcionario') + 1;
            $funcionarioToken = $conversor->GeraToken();
            $dadosInserirFuncionario = [
                "codigo" => $codigoFuncionarioMax,
                "data_cad" => date("Y-m-d H:i:s"),
                "imagem" => "",
                "nome" => $resultadoGestorProspect['nome_cliente'],
                "bairro" => $resultadoGestorProspect['bairro'],
                "tipo_pessoa" => ($resultadoGestorProspect['tipo_pessoa'] == 2) ? 1 : 0,
                "cep" => $resultadoGestorProspect['cep'],
                "cnpj_cpf" => $resultadoGestorProspect['cnpj_cpf'],
                "codigo_cidade" => $resultadoGestorProspect['cidade_codigo'],
                "email" => $emailPessoas,
                "endereco" => $resultadoGestorProspect['endereco'],
                "fone" => $resultadoGestorProspect['fone'],
                "observacao" => $resultadoGestorProspect['observacao'],
                "tipo_entidade" => 2,
                "codigo_unidade" => "",
                "codigo_cliente" => $codigoClienteMax,
                "codigo_contabilidade" => "",
                "codigo_parceiro" => "",
                "codigo_cargo" => 31,
                "token" => $funcionarioToken,
                "vendedor" => "nao",
                "rg" => "",
                "pessoaJuridica" => ($resultadoGestorProspect['pessoa'] == 2) ? 'sim' : 'nao',
                "principal" => "sim",
                "status" => $statusPessoas,
            ];

            $usuarioToken = $conversor->GeraToken();
            $geraSenhaTemp = substr(md5(uniqid(rand(), true)), 3, 6);
            $senhaTemp = hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $geraSenhaTemp . '');
            $dadosInserirUsuario = [
                "codigo_funcionario" => $codigoFuncionarioMax,
                "email" => $emailPessoas,
                "senha" => "",
                "senha_temp" => $senhaTemp,
                "senha_temps" => $geraSenhaTemp,
                "token" => $usuarioToken,
                "tipo_usuario" => 4,
                "tipo_entidade" => 2,
                "status" => $statusPessoas,
                "data_cad" => date("Y-m-d H:i:s"),
            ];
            $dadosInserirPessoa = [
                "data_cad" => date("Y-m-d H:i:s"),
                "codigo_entidade" => $codigoClienteMax,
                "token_entidade" => $clienteToken,
                "tipo_entidade" => 2,
                "status" => $statusPessoas,
            ];

            $responsavelGestor = new responsavelProspectModel();
            $wherePadraoResponsavel = "codigo = " . $resultadoGestorProspect['codigo_responsavel'];
            $resultadoGestorresponsavelProspect = $responsavelGestor->selecionarResponsavelProspectCriarRespCliente(null, null, null, null, $wherePadraoResponsavel, null, null, null)[0];

            $codigoResponsavelClienteMax = $this->codigoMax('responsavelCliente') + 1;
            $dadosInserirResponsvelCliente = [
                "codigo" => $codigoResponsavelClienteMax,
                "codigo_cliente" => $codigoClienteMax,
                "nome" => $resultadoGestorresponsavelProspect['nome_responsavel'],
                "fone" => $resultadoGestorresponsavelProspect['fone_responsavel'],
                "celular" => $resultadoGestorresponsavelProspect['celular_responsavel'],
                "email" => $resultadoGestorresponsavelProspect['email_responsavel'],
                "cpf" => $resultadoGestorresponsavelProspect['cpf_responsavel'],
                "rg" => $resultadoGestorresponsavelProspect['rg_responsavel'],
                "ssp" => $resultadoGestorresponsavelProspect['orgao_exped_responsavel'],
                "endereco" => $resultadoGestorresponsavelProspect['endereco_responsavel'],
                "bairro" => $resultadoGestorresponsavelProspect['bairro_responsavel'],
                "codigo_cidade" => $resultadoGestorresponsavelProspect['codigo_cidade'],
                "cep" => $resultadoGestorresponsavelProspect['cep_responsavel'],
                "responsavel" => 1,
                "acionista" => 0,
                "cotista" => 0,
                "socio" => 0,
                "aniversario" => null,
                "data_cad" => date("Y-m-d H:i:s"),
                "status" => $statusPessoas,
            ];

            $wherePadraoItensPedidos = "p.codigo = " . $codigoPedido;
            $resultadoConsultaAplicativos = $prospectGestor->consultaProspectProdutosAplicativos(null, null, null, null, $wherePadraoItensPedidos, null, null, null);
            $dadosInserirCliente['dataPrimeiraMensalidade'] = $resultadoConsultaAplicativos[0]['data_primeira_mensalidade'];

            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            try
            {
                $modelTranzactionOperacao->insert("cliente", $dadosInserirCliente);
                $modelTranzactionOperacao->insert("responsavelCliente", $dadosInserirResponsvelCliente);
                $modelTranzactionOperacao->insert("funcionario", $dadosInserirFuncionario);
                $modelTranzactionOperacao->insert("usuario", $dadosInserirUsuario);
                $modelTranzactionOperacao->insert("pessoa", $dadosInserirPessoa);

                $modelTranzactionOperacao->update("pedido", [
                    "geracaoCadastroCliente" => date('Y-m-d H:i:s'),
                    "data_alt" => date('Y-m-d H:i:s'),
                    "status_faturamento_revenda" => 1
                ], " pedido.codigo = " . $codigoPedido);

                foreach ($resultadoConsultaAplicativos as $value)
                {
                    $arrayAplicativosInserir = [
                        "codigo_aplicativo" => $value['codigoAplicativo'],
                        "codigo_cliente" => $codigoClienteMax,
                        "quantidade_maquinas" => $value['quantidadeMaquinas'],
                        "valor_adesao" => $value['totalAdesao'],
                        "valor_mensalidade" => $value['mensalidadePedido'],
                        "dia_vencimento" => ($value['dia_vencimento'] != "" || $value['dia_vencimento'] != 0) ? $this->selecionarDiaDeVencimentoDooleto($value['dia_vencimento']) : $this->selecionarDiaDeVencimentoDooleto('3'),
                        "dia_vencimento_boleto" => $value['dia_vencimento'],
                        "numeroPedido" => $value['codigoPedido'],
                        "quantidadeLicencaLiberacao" => $value['quantidadeMaquinas'],
                        "data_cad" => date("Y-m-d H:i:s"),
                    ];

                    $modelTranzactionOperacao->insert("clienteAplicativo", $arrayAplicativosInserir);
                }

                $modelTranzactionOperacao->Db->commit();
                return ["tipo" => "sucesso", "msg" => "Pedido Faturado com sucesso", "voltarPara" => $urlDefault];
            }
            catch (\PDOException $e)
            {
                $modelTranzactionOperacao->Db->rollBack();
                $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
                return ["tipo" => "erro", "msg" => $modelTranzactionOperacao->retornoCodigoErroBanco, "voltarPara" => $urlDefault];
            }
        }
    }

    private function selecionarDiaDeVencimentoDooleto($chave)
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

    public function selecionarDiaVencimentoBaseadoBloqueio($chave)
    {
        $arrayValores = [
            "6" => "1",
            "10" => "3",
            "16" => "10",
            "21" => "15",
            "24" => "18",
        ];
        return $arrayValores[$chave];
    }

    public function contaBancariaAjaxCadastrar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function ramoAtividadeAjaxCadastrar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function unidadeRevendasAjaxCadastrar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function filialGrupoPertencenteEmpresaAjax($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultorTecnico($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function editarAjusteMensalidadeAjax($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function verificaSeExisteClienteParaInserirProspect($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    // Esta opção estará disponivel no relatorio de cliente
    public function getCidades($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read(
            $top,
            $colunas,
            'cidade c',
            "inner join uf on uf.codigo = c.codigo_uf",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    // Relatorios de clientes
    public function getRelatoriosClientes($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $limit = null, $orderby = null)
    {
        if (is_null($colunas))
        {
            $colunas = [
                "cliente.codigo" => "",
                "cliente.fone" => "",
                "cliente.nome" => "",
                "cliente.celular" => "",
                "cliente.endereco" => "",
                "cliente.bairro" => "",
                "cliente.clienteEasyRen" => "",

                "c.nome nomeCidade" => "",

                "uf.sigla siglaEstado" => "",

                "cb.agencia cb_agencia" => "",
                "cb.conta cb_conta" => "",

                "b.nome banco_numero" => "",
                "b.nome banco_nome" => "",

                "unidade.codigo unidadeCodigo" => "",
                "unidade.nome unidadeNome" => "",

                "funcionario.codigo funcionarioCodigo" => "",
                "funcionario.nome funcionarioNome" => "",
            ];
        }

        if (is_null($join))
        {
            $join = "
                INNER JOIN cidade c ON c.codigo = cliente.cidade_codigo
                INNER JOIN uf ON uf.codigo = c.codigo_uf
                INNER JOIN unidade on unidade.codigo = cliente.representante_codigo
                LEFT JOIN funcionario on funcionario.codigo = cliente.codigoConsultorVenda
                LEFT JOIN contaBancaria cb on cb.codigo = cliente.codigo_contaBancaria 
                LEFT JOIN banco b ON b.codigo = cb.codigo_banco 
            ";
        }

        return $this->read(
            $top,
            $colunas,
            $tabela,
            $join,
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function getClienteCadastrarNoEasyRen($where)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

    public function clienteRepresentante($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "cliente.nome nomeCliente" => "",
                "cliente.email emailCliente" => "",
                "cliente.cnpjCpf cnpjCliente" => "",
                "cliente.senhaInicialEasyren" => "",
                "u.nome nomeRepresentante" => "",
                "u.email emailRepresentante" => "",
            ],
            $tabela,
            "cliente INNER JOIN unidade u ON cliente.representante_codigo = u.codigo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function enviarNotificacaoBoasVindas($codigo)
    {
        $whereCliente = "cliente.codigo = " . $codigo;
        $resultadoCliente = $this->clienteRepresentante(null, null, null, null, $whereCliente);

        try
        {
            $renderiza = new renderHtmlHelper();
            $enviaEmailClienteRepresentante = new emailHelper();

            //CLIENTE
            /************************************************************************************************************************************************************************************************************************************************************* */
            $tituloCliente = "Seja bem vindo ao EasyRen";
            $dadosCli['cliente'] = $resultadoCliente[0];
            $conteudoCliente = $renderiza->render('templateEmail/template_email_easyren/BemVindoClienteinline', $dadosCli);
            $enviarParaCliente = $enviaEmailClienteRepresentante->setDestinatarios($resultadoCliente[0]['emailCliente'])->setRemetente('info@rensoftware.com.br')->setAssunto($tituloCliente)->setMensagem($conteudoCliente)->enviarSmtp();
            /************************************************************************************************************************************************************************************************************************************************************* */
        }
        catch (\Exception $e)
        {
        }
    }

    public $msgErro = '';
    public $erroResponseCodeD4sign = '';

    public function gerarContratoDigital($codigoCliente, $codigoPedido, $objConnection, $novoContrato = true, $migracaoClienteEasyRen = 0)
    {
        $where = "cliente.codigo = {$codigoCliente}";
        $resultadoCliente = $this->getClienteAssinaContratoDigital($where)[0];

        if (count($resultadoCliente) < 1)
        {
            $this->msgErro = 'Verifique se o cliente possui responsável vinculado, em caso de dúvidas entre em contato com a matriz';
            return false;
        }

        $resultadoCliente['codigo_pedido'] = $codigoPedido;
        //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        //Nesta parte ele trata da questão da assinatura do cliente no d4sign, que com o resultado gerado, será gravada em uma tabela do banco de dados
        $dadosGravarAssinatura = [];

        $dadosGravarAssinaturaDigitalCliente = [
            "dadosSignatario" => [
                "email" => $resultadoCliente['email'],
                "act" => "1", // Tipo de assintura, nesse caso 1 = assinar, 2 = Aprovar, 3 = Reconhecer, 4 = Assinar como parte, 5 = Assinar como testemunha...
                "foreign" => "0", // Estrangeiro ou brasileiro: 0 = Possui CPF (Brasileiro), 1 = Não possui CPF (Estrangeiro)
                "certificadoicpbr" => "0", // 0 = assinatira padrão, 1 = assinatura com um certificado digital
                "assinatura_presencial" => "1", // assinatura presencial ao não. casso não, informar uma senha enviada para assinar via email
                "docauth" => "0",
                "docauthandselfie" => "0",
                "embed_methodauth" => "email",
                "upload_allow" => "0",

            ], "dadosContrato" => $resultadoCliente
        ];

        $contratoDigital = new contratoDigitalHelper();
        $retornoSucessoAssinaturaDigital = $contratoDigital->realizarFluxoDeAssinaturaD4sign($dadosGravarAssinaturaDigitalCliente);

        if ($retornoSucessoAssinaturaDigital == false)
        {
            $this->erroResponseCodeD4sign = $contratoDigital->erroResponseCode;
            return false;
        }
        else
        {
            if (!is_array($retornoSucessoAssinaturaDigital) || count($retornoSucessoAssinaturaDigital) < 1)
            {
                return false;
            }

            $dadosGravarAssinatura = $retornoSucessoAssinaturaDigital;
            $dadosGravarAssinatura['codigo_pedigo'] = $codigoPedido;
            $dadosGravarAssinatura['codigo_cliente'] = $resultadoCliente['codigo'];

            if ($migracaoClienteEasyRen == 1)
            {
                $dadosGravarAssinatura['migracaoClienteEasyRen'] = 1;
            }
            else
            {
                $dadosGravarAssinatura['migracaoClienteEasyRen'] = 0;
            }
        }
        //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

        try
        {
            if (count($dadosGravarAssinatura) < 1)
            {
                return false;
            }

            if ($novoContrato == true)
            {
                $objConnection->insert("assinaturaDigitalCliente", $dadosGravarAssinatura);
            }
            else
            {
                $objConnection->update("assinaturaDigitalCliente", $dadosGravarAssinatura, "codigo_cliente = " . $resultadoCliente['codigo'] . " and (status != 1 and status != 4) ORDER BY codigo desc limit 1");
            }

            return $dadosGravarAssinatura;
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function relatorioClienteMigracaoEasyRen($where)
    {
        return $this->read(
            $top,
            [
                "cliente.*" => "",

                "cid.nome nomeCidade" => "",

                "uf.sigla siglaEstado" => "",

                "u.codigo codigoRevenda" => "",
                "u.nome nomeRevenda" => "",
            ],
            $tabela,
            "inner join cidade cid on cid.codigo = cliente.cidade_codigo "
            . "inner join uf on uf.codigo = cid.codigo_uf "
            . "inner join unidade u on u.codigo = cliente.representante_codigo",
            $where,
            $and,
            $orderby,
            $limit
        );
    }

    public function getRelatorioCliente($where)
    {
        return $this->read(
            $top,
            [
                "cliente.*" => "",
                "date(cliente.data_cad) dataCadastro" => "",

                "cid.nome nomeCidade" => "",

                "uf.sigla siglaEstado" => "",

                "u.codigo codigoRevenda" => "",
                "u.nome nomeRevenda" => "",

                "sum(clienteAplicativo.valor_mensalidade) as mensalidade" => "",

                "aplicativo.codigo codigoApp" => "",
                "aplicativo.nome nomeApp" => "",
            ],
            $tabela,
            "
                inner join cidade cid on cid.codigo = cliente.cidade_codigo 
                inner join uf on uf.codigo = cid.codigo_uf 
                inner join unidade u on u.codigo = cliente.representante_codigo
                left join clienteAplicativo on clienteAplicativo.codigo_cliente = cliente.codigo
                left join aplicativo on aplicativo.codigo = clienteAplicativo.codigo_aplicativo
            ",
            $where,
            ' group by cliente.codigo ',
            "cliente.representante_codigo asc",
            $limit
        );
    }

    // este método verifica a edição do cliente e das outras tabelas que tem vinculo com a tabela de cliente como responsável, aplicativos etc...
    public static function editarClienteEafins($clienteEasyren = 0)
    {
        if ($clienteEasyren == 1)
        {
            return true;
        }
        return false;
    }

    public function ClienteComFuncaoFPrint($where)
    {
        return $this->getCliente(
            null,
            [
                "cliente.codigo" => "",
                "cliente.nome" => "",
                "cliente.cnpjCpf" => "",

                "unidade.codigo as codigoUnidade" => "",
                "unidade.nome as nomeUnidade" => "",

                "cidade.codigo as codigoCidade" => "",
                "cidade.nome as nomeCidade" => "",

                "uf.codigo as codigoUF" => "",
                "uf.sigla as nomeUF" => "",
            ],
            null,
            " 
                INNER JOIN unidade ON unidade.codigo = cliente.representante_codigo 
                INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
            ",
            $where,
            null,
            " cliente.codigo ",
            null
        );
    }

    // Atualizado em:
    // 10/12/2020
    public function UpdateStatusCliente()
    {   //Esse monte de verificação foi feita por que não foi possivel comparar um valor nulo com um bit, mesmo convertendo os valores
        return $this->raw(
            "UPDATE cliente SET status = convert(ativo, signed) 
                WHERE if(status is null, -1, status) != ativo AND
                    if(status is null, -1, status) != 2"
        );
        // Expressão antiga:
        // return $this->raw("UPDATE cliente SET status = convert(ativo, signed) WHERE status != ativo AND status != 2");
    }

    public function ValidaExistenciaEmailTabelasFilhas($where)
    {
        return $this->read(
            null,
            ["count(1) as total" => "",],
            null,
            "
                inner join funcionario on funcionario.codigo_cliente = cliente.codigo
                left join usuario on usuario.codigo_funcionario = funcionario.codigo
            ",
            $where,
            null,
            null,
            null
        );
    }

    public function AtualizaFuncionarioVinculado($campo, $valor, $cliente)
    {
        try
        {
            if ($valor < 1)
            {
                $this->raw(" UPDATE cliente SET {$campo} = NULL WHERE codigo = {$cliente} ");
            }
            else
            {
                $this->update(null, [$campo => $valor], "codigo = {$cliente}");
            }
        }
        catch (\Exception $e)
        {
            throw new \Exception("Erro na atualização");
            return false;
        }
    }

    public function buscarLinkDocumentoD4sing($documento)
    {
        $contratoDigital = new contratoDigitalHelper();
        $response = $contratoDigital->listarSignatarioDeUmDocumento("documents/{$documento}/list");
        $response = json_decode($response);
        $variavel = [];

        if (!empty($response[0]->list[0]->assinatura_presencial_link))
        {
            $variavel = [
                'status' => 200,
                'link' => $response[0]->list[0]->assinatura_presencial_link,
            ];
        }
        else
        {
            $variavel = [
                'status' => 203,
                'link' => 'Não foi possível obter o link de assinatura do contrato digital para este cliente',
            ];
        }

        return $variavel;
    }

    public function consultaListaClientePorCidade($where, $agrupamento)
    {
        $lista = $this->read(
            null, 
            [
                "cidade.nome as cidadeNome" => "",
                "uf.sigla ufSigla" => "",
                "count(1) clientes" => ""
            ],
            null,
            "
                INNER JOIN cidade on cidade.codigo = cliente.cidade_codigo
                INNER JOIN uf on uf.codigo = cidade.codigo_uf
            ",
            $where,
            "GROUP BY {$agrupamento}",
            "uf.codigo, cidade.nome",
            null
        );

        return $lista;
    }

    public function consultaClienteRevendaPorEstado($where, $whereCliente)
    {
        $lista = $this->read(
            null, 
            [
                "estado.sigla" => "",
                "(SELECT count(1) FROM unidade INNER JOIN cidade ON cidade.codigo = unidade.codCidade INNER JOIN uf ON uf.codigo = cidade.codigo_uf where unidade.status = 1 AND uf.codigo = estado.codigo GROUP BY uf.codigo) as unidades" => "",
                "(SELECT count(1) FROM cliente INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo INNER JOIN uf ON uf.codigo = cidade.codigo_uf where uf.codigo = estado.codigo AND {$whereCliente} GROUP BY uf.codigo) as clientes" => ""
            ],
            "uf as estado",
            null,
            $where,
            null,
            "estado.codigo",
            null
        );

        return $lista;
    }
}
