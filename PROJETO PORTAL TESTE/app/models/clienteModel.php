<?php

class clienteModel extends Model
{
    public $_tabela = "cliente";

    public function consultaCliente($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $limit = null, $orderby = null)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaResponsavelCliente($where)
    {
        return $this->read(
            null,
            [
                'responsavelCliente.codigo' => '',
                'responsavelCliente.codigo_cliente' => '',
                'responsavelCliente.nome' => '',
                'responsavelCliente.fone' => '',
                'responsavelCliente.celular' => '',
                'responsavelCliente.email' => '',
                'responsavelCliente.cpf' => '',
                'responsavelCliente.rg' => '',
                'responsavelCliente.ssp' => '',
            ],
            'cliente',
            ' inner join responsavelCliente on responsavelCliente.codigo_cliente = cliente.codigo',
            $where,
            null,
            null,
            null
        );
    }

    public function clienteRepresentante($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "cliente.nome nomeCliente" => "",
                "cliente.email emailCliente" => "",
                "cliente.cnpjCpf cnpjCliente" => "",
                "cliente.senhaInicialEasyren senha" => "",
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

    public function getConsultaCliente($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                'cliente.nome' => '',
                'cliente.razao' => '',
                'cliente.tipo_pessoa' => '',
                'cliente.cnpjCpf' => '',
                'cliente.fone' => '',
                'cliente.endereco' => '',
                'cliente.numeroEndereco' => '',
                'cliente.codigo' => '',
                'cliente.cep' => '',
                'cliente.email' => '',

                'cidade.nome nomeCidade' => '',
                'uf.nome siglaUf' => '',

            ],
            $tabela,
            "INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
         INNER JOIN uf ON uf.codigo = cidade.codigo_uf",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaClienteFilter($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "cliente.codigo" => "",
                "cliente.nome" => "",
                "cliente.razao" => "",
                "cliente.tipo_pessoa" => "",
                "cliente.bairro" => "",
                "cliente.celular" => "",
                "cliente.cep" => "",
                "cliente.cnpjCpf" => "",
                "cliente.email" => "",
                "cliente.endereco" => "",
                "cliente.fone" => "",
                "cliente.numeroEndereco" => "",
                "CAST(cliente.ativo AS unsigned int) as ativo" => "",
                "cliente.representante_codigo" => "",
                "cliente.clienteEasyRen" => "",

                "cidade.nome AS nomeCidadecliente" => "",
                "uf.codigo   AS codigoUfcliente" => "",
                "uf.sigla    AS siglaUfcliente" => "",

                "pessoa.codigo    AS codigoPessoa" => ""

            ),
            $tabela,
            "INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
             INNER JOIN uf     ON uf.codigo     = cidade.codigo_uf
             INNER JOIN pessoa ON pessoa.token_entidade = cliente.token",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaClientedadeAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "cliente.codigo" => "",
                "cliente.data_cad" => "",
                "cliente.nome" => "",
                "cliente.razao" => "",
                "cliente.tipo_pessoa" => "",
                "cliente.bairro" => "",
                "cliente.celular" => "",
                "cliente.cep" => "",
                "cliente.cnpjCpf" => "",
                "cliente.cidade_codigo" => "",
                "cliente.email" => "",
                "cliente.endereco" => "",
                "cliente.fone" => "",
                "CAST(cliente.ativo AS unsigned int) as ativo" => "",
                "cliente.token" => "",

                "unidade.codigo AS codigoRevenda" => "",
                "unidade.nome   AS nomeRevenda" => "",

                "contabilidade.codigo AS codigoContabilidade" => "",
                "contabilidade.nome AS nomeContabilidade" => "",

                "cidade.nome AS nomeCidadecliente" => "",
                "uf.codigo   AS codigoUfcliente" => "",
                "uf.sigla    AS siglaUfcliente" => ""

            ),
            $tabela,
            "INNER JOIN unidade ON unidade.codigo = cliente.representante_codigo
             INNER JOIN contabilidade ON contabilidade.codigo = cliente.contabilidade_codigo
             INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
             INNER JOIN uf     ON uf.codigo     = cidade.codigo_uf",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaClienteLista($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->ReadPaginate(
            $top,
            [
                "cliente.codigo" => "",
                "cliente.data_cad" => "",
                "cliente.nome" => "",
                "cliente.razao" => "",
                "cliente.tipo_pessoa" => "",
                "cliente.bairro" => "",
                "cliente.celular" => "",
                "cliente.cep" => "",
                "cliente.cnpjCpf" => "",
                "cliente.cidade_codigo" => "",
                "cliente.email" => "",
                "cliente.endereco" => "",
                "cliente.fone" => "",
                "CAST(cliente.ativo AS unsigned int) as ativo" => "",
                "cliente.token" => "",
                "cliente.clienteEasyRen" => "",
                "cliente.demostracaoClienteEasyRen" => "",
                "cliente.senhaInicialEasyren" => "",
                "cliente.dataMigracao" => "",
                "cliente.dataMigracaoPlataformaHibrida" => "",

                "unidade.codigo AS codigoRevenda" => "",
                "unidade.nome   AS nomeRevenda" => "",

                "contabilidade.codigo AS codigoContabilidade" => "",
                "contabilidade.nome AS nomeContabilidade" => "",

                "cidade.nome AS nomeCidadecliente" => "",
                "uf.codigo   AS codigoUfcliente" => "",
                "uf.sigla    AS siglaUfcliente" => "",

                "clienteAmbienteDemoEasyRen.email AS emailDemo" => "",
                "clienteAmbienteDemoEasyRen.cnpjCpf AS cnpjCpfDemo" => "",
                "clienteAmbienteDemoEasyRen.senhaAcesso AS senhaAcessoDemo" => "",

                "pessoa.codigo AS codigoPessoa" => ""
            ],
            $tabela,
            "
                INNER JOIN unidade ON unidade.codigo = cliente.representante_codigo
                INNER JOIN contabilidade ON contabilidade.codigo = cliente.contabilidade_codigo
                INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
                INNER JOIN pessoa ON (pessoa.token_entidade = cliente.token AND pessoa.tipo_entidade = 2)
                LEFT JOIN clienteAmbienteDemoEasyRen ON cliente.codigo = clienteAmbienteDemoEasyRen.cliente_codigo
             ",
            $where,
            "{$and} GROUP BY cliente.codigo",
            $limit,
            $orderby
        );
    }

    public function consultaHardware($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $query = $this->Read(
            'distinct',
            array(
                "maquinasAtualizada.ecf" => "",
                "maquinasAtualizada.impressoras" => "",
                "maquinasAtualizada.ip" => "",
                "maquinasAtualizada.mac" => "",
                "maquinasAtualizada.memoria_ram" => "",
                "maquinasAtualizada.modelo_placaRede" => "",
                "maquinasAtualizada.nome_maquina" => "",
                "maquinasAtualizada.placa_mae" => "",
                "maquinasAtualizada.placa_rede_velocidade_mb" => "",
                "maquinasAtualizada.processador" => "",
                "maquinasAtualizada.resolucao_tela" => "",
                "maquinasAtualizada.so" => "",
                "maquinasAtualizada.tamanho_hdgb" => "",
                "maquinasAtualizada.usuario" => "",
                "maquinasAtualizada.versao_so" => "",

                "cliente.nome" => ""
            ),
            $tabela,
            "INNER JOIN maquinasAtualizada ON cliente.token = maquinasAtualizada.cliente_token",
            $where,
            $and,
            "maquinasAtualizada.codigo DESC",
            $orderby
        );

        foreach ($query as $consulta)
        {
            $maquina[$consulta['nome_maquina']] = array(

                "Nome da Maquina" => $consulta['nome_maquina'],
                "Usuário Maquina" => $consulta['usuario'],
                "SO" => $consulta['so'],
                "Versão" => $consulta['versao_so'],
                "Resolucao Tela" => $consulta['resolucao_tela'],
                "Placa Mae" => $consulta['placa_mae'],
                "Processador" => $consulta['processador'],
                "Memória ram" => $consulta['memoria_ram'],
                "HD" => $consulta['tamanho_hdgb'],
                "Modelo Placa Rede" => $consulta['modelo_placaRede'],
                "Velocidade Placa Rede" => $consulta['placa_rede_velocidade_mb'],
                "IP" => $consulta['ip'],
                "MAC" => $consulta['mac'],
                "Impressoras" => $consulta['impressoras'],
                "ECF" => $consulta['ecf']
            );

            $maquina[$consulta['nome_maquina']] = str_replace(array('{', '}'), array('', ''), $maquina[$consulta['nome_maquina']]);
        }

        //cria o array com as ecf
        foreach ($query as $key => $listaEcf)
        {
            $ecfS[] = json_decode($listaEcf['ecf'], true);
        }

        $ecf['listaECF'] = array_filter($ecfS);

        //cria o array com as impressoras
        foreach ($query as $key => $listaImpressora)
        {
            $impressoraS[] = json_decode($listaImpressora['impressoras'], true);
        }

        $impressora['listaImpressora'] = array_filter($impressoraS);

        //junta os arrays de informações de maquinas, ecfs e impressoras
        return array_merge($maquina, $ecf);
    }

    public function consultaInfoAtualizacao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $query = $this->Read(
            'distinct',
            array(
                "maquinasAtualizada.nome_aplicacao" => "",
                "maquinasAtualizada.data_cadastro" => "",
                "maquinasAtualizada.codigo" => "",
                "maquinasAtualizada.aplicativo_token" => "",
                "maquinasAtualizada.nome_maquina" => "",

                "versao.nome_versao" => "",

                "cliente.nome" => ""
            ),
            $tabela,
            "INNER JOIN maquinasAtualizada ON cliente.token = maquinasAtualizada.cliente_token
                            INNER JOIN clienteAplicativo  ON cliente.codigo = clienteAplicativo.codigo_cliente
                            INNER JOIN versao  ON versao.codigo = maquinasAtualizada.versao_codigo",
            $where,
            $and,
            'maquinasAtualizada.codigo DESC',
            $orderby
        );

        foreach ($query as $versao)
        {
            $arrayVersoes[] = array('app' => $versao['aplicativo_token'], 'versao' => $versao['nome_versao'], 'nomeApp' => $versao['nome_aplicacao']);
        }

        foreach ($arrayVersoes as $itensArrayVersoes)
        {
            if ($totalIndicesPercorridos[$itensArrayVersoes['app']] < 2)
            {
                $resultado[] = $itensArrayVersoes;
                $totalIndicesPercorridos[$itensArrayVersoes['app']] = $totalIndicesPercorridos[$itensArrayVersoes['app']] + 1;
            }
            else
            {
                $appsComDuasVersoes[$itensArrayVersoes['app']] = $resultado;
            }
        }

        foreach ($appsComDuasVersoes as $ItensAppDuasVersoes)
        {
            foreach ($ItensAppDuasVersoes as $itemAppVersao)
            {
                $aplicativoComVersao[$itemAppVersao['app']][] = $itemAppVersao['versao'];
            }
        }

        foreach ($query as $fim)
        {

            //consulta a ultima versao do aplicativo
            $ultVersao = $this->Read(null, array("nome_versao" => ""), "versao", null, "aplicativo_token = '{$fim['aplicativo_token']}'", null, 'codigo DESC', 1);

            $convert = new conversaoHelper();
            if ($convert->soNumero($aplicativoComVersao[$fim['aplicativo_token']][0]) >= $convert->soNumero($ultVersao[0]['nome_versao']))
            {
                $status = array("texto" => "Atualizado", "classe" => "success");
            }
            else
            {
                $status = array("texto" => "Versão <b>" . $ultVersao[0]['nome_versao'] . "</b> disponível", "classe" => "warning");
            }

            $appVersoes[$fim['aplicativo_token']] = array(
                "aplicativo" => $this->verificaNulo($fim['nome_aplicacao']),
                "versaoNova" => $this->verificaNulo($aplicativoComVersao[$fim['aplicativo_token']][0]),
                "versaoAntiga" => $this->verificaNulo($aplicativoComVersao[$fim['aplicativo_token']][1]),
                "dataAlt" => $convert->ConvDateTime($fim['data_cadastro']),
                "status" => $status
            );
        }

        return $appVersoes;
    }

    public function equipamentoInstalacao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            null,
            array(
                "pedido.codigo" => "",

                "equipamento.nome" => "",
                "equipamento.modelo" => "",
                "equipamento.observacao" => "",
                "equipamentoPedido.quantidade" => "",

                "marca.nome AS marca" => ""
            ),
            null,
            "inner join prospect on cliente.codigo_cliente_web = prospect.codigo
                                        inner join pedido on pedido.codigo_prospect = prospect.codigo
                                        inner join equipamentoPedido on equipamentoPedido.codigo_pedido = pedido.codigo
                                        inner join equipamento on equipamentoPedido.codigo_equipamento = equipamento.codigo
                                        inner join marca on equipamento.codigo_marca = marca.codigo",
            $where,
            null,
            null,
            null
        );
    }

    public function verificaNulo($valor)
    {
        if (is_null($valor) || $valor == '')
        {
            return 'Não Informado';
        }
        else
        {
            return $valor;
        }
    }

    public function consultaClienteRelGrupo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "cliente.codigo" => "",
                "cliente.nome" => "",
                "cliente.cnpjCpf" => "",
                "cliente.token" => "",

                "cidade.nome AS nomeCidadecliente" => "",
                "uf.sigla    AS siglaUfcliente" => ""
            ),
            $tabela,
            "INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
             INNER JOIN uf     ON uf.codigo     = cidade.codigo_uf",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaClienteAdendo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate(
            $top,
            array(
                "cliente.codigo as codigoCliente" => "",
                "cliente.nome" => "",
                "cliente.cnpjCpf" => "",
                "cliente.cidade_codigo" => "",
                "CAST(cliente.ativo AS unsigned int) as ativo" => "",
                "cliente.token" => "",

                "unidade.codigo   AS codigoRevenda" => "",
                "unidade.nome   AS nomeRevenda" => "",

                "funcionario.codigo AS codigoFuncionario" => "",
                "funcionario.nome AS nomeFuncionario" => "",

                "cidade.nome AS nomeCidadecliente" => "",
                "uf.codigo   AS codigoUfcliente" => "",
                "uf.sigla    AS siglaUfcliente" => "",

                "adendo.codigo  AS codigoAdendo" => "",
                "adendo.data_cad  AS dataAdendo" => "",
                "adendo.status_adendo" => "",
                "adendo.status_sinc_scein" => "",
                "adendo.valor_faturado_revenda" => "",
                "adendo.status_faturamento_revenda" => "",
            ),
            $tabela,
            "
                INNER JOIN unidade ON unidade.codigo = cliente.representante_codigo
                INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
                INNER JOIN uf     ON uf.codigo     = cidade.codigo_uf
                INNER JOIN adendo ON cliente.codigo = adendo.codigo_cliente
                LEFT JOIN funcionario ON funcionario.codigo = adendo.CodigoConsultor
             ",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function relatorioClienteDebito($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read(
            $top,
            array(
                "c.codigo as codigoCliente" => "",
                "c.nome" => "",
                "c.cnpjCpf" => "",
                "c.cidade_codigo" => "",
                "CAST(c.ativo AS unsigned int) as ativo" => "",
                "c.token" => "",

                "t.codigo AS codigoTitulo" => "",
                "t.codigo_lancamento" => "",
                "SUM(t.valor) AS valorTotal" => "",
                "t.valor" => "",
                "t.valor_recebido" => "",
                "t.valor_restante" => "",
                "t.data_emissao" => "",
                "t.data_vencimento" => "",
            ),
            'cliente c',
            "INNER JOIN unidade un ON un.codigo = c.representante_codigo
             INNER JOIN cidade cd ON cd.codigo = c.cidade_codigo
             INNER JOIN uf es     ON es.codigo     = cd.codigo_uf
             INNER JOIN titulos t ON c.codigo = t.codigo_cliente",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function relatorioClienteDebitoEmail($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $vencimentoLimite = date('Y-m-d', strtotime("+5 days"));
        $dataAtual = date('Y-m-d');

        return $this->read(
            $top,
            array(
                "c.codigo as codigoCliente" => "",
                "c.nome" => "",
                "c.cnpjCpf" => "",
                "CAST(c.ativo AS unsigned int) as ativo" => "",
                "c.token" => "",

                "(select sum(valor) from titulos where codigo_cliente = c.codigo and date(data_vencimento) < '{$dataAtual}' and pagamento < 1) as valorVencido" => "",
                "(select sum(valor) from titulos where codigo_cliente = c.codigo and date(data_vencimento) >= '{$dataAtual}' and date(data_vencimento) <= '{$vencimentoLimite}' and pagamento < 1) as valorProximoVencimento" => ""
            ),
            'cliente c',
            "INNER JOIN titulos t ON c.codigo = t.codigo_cliente",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function clienteAplicativo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "cliente.codigo as codigoCliente" => "",
                "cliente.email emailCliente" => "",
                "cliente.cnpjCpf cnpjCliente" => "",
                "cliente.token tokenCliente" => "",
                "CAST(cliente.ativo AS unsigned int) ativo" => "",

                "cliApp.codigo_aplicativo codigoAplicativo" => "",
                "cliApp.quantidade_maquinas" => "",

                "app.nome Aplicativo" => "",
            ],
            $tabela,
            "inner join clienteAplicativo cliApp on cliApp.codigo_cliente = cliente.codigo 
          inner join aplicativo app on app.codigo = cliApp.codigo_aplicativo
          

          INNER JOIN funcionario ON funcionario.codigo_cliente = cliente.codigo
          INNER JOIN usuario ON usuario.codigo_funcionario = funcionario.codigo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaClienteAplicativoMobile($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            $colunas,
            $tabela,
            "INNER JOIN unidade on unidade.codigo = cliente.representante_codigo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaClienteMigracaoEasyRen($where)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function selecionarClienteInativo($where)
    {
        return $this->Read($top, ["cliente.*" => ""], $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function selecionarClienteAplicativo($where)
    {
        return $this->Read(
            $top,
            $colunas,
            $tabela,
            "INNER JOIN clienteAplicativo ON cliente.codigo = clienteAplicativo.codigo_cliente
         INNER JOIN aplicativo ON aplicativo.codigo = clienteAplicativo.codigo_aplicativo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaClienteObsDebito($where)
    {
        return $this->Read(
            $top,
            [
                'cliente.codigo codigo' => '',
                'cliente.nome nome' => '',
                'cf.codigo codigoContas' => '',
            ],
            $tabela,
            "inner join controleFinanceiro cf on cf.codigo_cliente = cliente.codigo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function selecionarClienteParaValidarEmail($where)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getTokenCliente($codigo)
    {
        $token = $this->read(null, [
            'cliente.token' => ''
        ], 'cliente', "
                inner join funcionario on funcionario.codigo_cliente = cliente.codigo
            ", ' funcionario.codigo = ' . $codigo, null, null, 1);

        return $token;
    }

    public function ClientesTreinamentoEasyRen($where, $limit = 25)
    {
        return $this->readPaginate(
            null,
            [
                "unidade.codigo codigoUnidade" => "",
                "unidade.nome nomeUnidade" => "",

                "funcionario.codigo codigoConsultor" => "",
                "funcionario.nome nomeConsultor" => "",

                "cliente.codigo codigoCliente" => "",
                "cliente.nome cliente" => "",
                "cliente.cnpjCpf cnpj_cpf" => "",
                "cliente.statusTreinamento" => "",
                "cliente.dataInicioTreinamento" => "",
                "cliente.dataFimTreinamento" => "",
                "cliente.codigo_cliente_web" => "",
                "date_format(cliente.data_cad,'%d/%m/%Y') dataCadastro" => "",

                "assinaturaDigitalCliente.data_assinatura" => "",
                "assinaturaDigitalCliente.codigo_pedigo" => "",

                "pedido.codigo codigoPedido" => "",
                "pedido.codigo_status statusPedido" => "",

                "(select count(*) from VIEW_controleFinanceiro v where codigo_cliente = cliente.codigo and (v.dataPagamento is null or v.dataPagamento = '0000-00-00')) as valorAberto" => "",
                "(select count(*) from VIEW_controleFinanceiro v where codigo_cliente = cliente.codigo and (v.dataPagamento is not null and v.dataPagamento != '0000-00-00')) as valorQuitado" => "",
            ],
            null,
            "
                INNER JOIN assinaturaDigitalCliente ON cliente.codigo = assinaturaDigitalCliente.codigo_cliente
                INNER JOIN unidade on unidade.codigo = cliente.representante_codigo
                LEFT JOIN prospect ON prospect.codigo = cliente.codigo_cliente_web
                LEFT JOIN funcionario on funcionario.codigo = prospect.codigo_vendedor
                LEFT JOIN pedido ON (pedido.codigo = assinaturaDigitalCliente.codigo_pedigo AND pedido.codigo_status = 10)
            ",
            $where,
            " GROUP BY cliente.codigo ",
            " assinaturaDigitalCliente.data_assinatura DESC ",
            $limit
        );
    }

    public function TotalClientesTreinamentoEasyRen($where)
    {
        return $this->read(
            null,
            [
                "count(cliente.codigo) as total" => "",
            ],
            null,
            "
                INNER JOIN assinaturaDigitalCliente ON cliente.codigo = assinaturaDigitalCliente.codigo_cliente
                INNER JOIN unidade on unidade.codigo = cliente.representante_codigo
                LEFT JOIN pedido ON (pedido.codigo = assinaturaDigitalCliente.codigo_pedigo AND pedido.codigo_status >= 10)
                LEFT JOIN funcionario on funcionario.codigo = cliente.codigoConsultorTecnico
            ",
            $where,
            " GROUP BY cliente.codigo ",
            " unidade.codigo DESC ",
            null
        );
    }
}
