<?php

// 08/06/2020 - Thiago Barros - Implementação de notas fiscal de serviço
class notaFiscalServicoGestorModel extends Model
{
    public $_tabela = "nfse_nota_fiscal";

    public function getInfoNFSE($where)
    {
        return $this->read(
            null,
            [
                'nfse_nota_fiscal.*' => '',

                'nfse_config_prestador.codigo as nfsePrestadorCodigo' => '',
                'nfse_config_prestador.razao_social as nfsePrestadorRazao_social' => '',
                'nfse_config_prestador.nome_fantasia as nfsePrestadorNome_fantasia' => '',
                'nfse_config_prestador.cpf_cnpj as nfsePrestadorCpf_cnpj' => '',
                'nfse_config_prestador.inscricao_municipal as nfsePrestadorInscricao_municipal' => '',
                'nfse_config_prestador.email as nfsePrestadorEmail' => '',
                'nfse_config_prestador.email_contador as nfsePrestadorEmail_contador' => '',
                'nfse_config_prestador.endereco as nfsePrestadorEndereco' => '',
                'nfse_config_prestador.numero as nfsePrestadorNumero' => '',
                'nfse_config_prestador.bairro as nfsePrestadorBairro' => '',
                'nfse_config_prestador.codigo_uf as nfsePrestadorCodigo_uf' => '',
                'nfse_config_prestador.codigo_cidade as nfsePrestadorCodigo_cidade' => '',
                'nfse_config_prestador.cep as nfsePrestadorCep' => '',
                'nfse_config_prestador.codigo_ibge as nfsePrestadorCodigo_ibge' => '',
                'nfse_config_prestador.codigo_regime_tributario as nfsePrestadorCodigo_regime_tributario' => '',
                'nfse_config_prestador.senha_certificado_digital as nfsePrestadorSenha_certificado_digital' => '',
                'nfse_config_prestador.certificado_digital as nfsePrestadorCertificado_digital' => '',
                'nfse_config_prestador.cnae as nfsePrestadorCnae' => '',

                'nfse_config_nota_fiscal.codigo as nfseConfiguracaoCodigo' => '',
                'nfse_config_nota_fiscal.tipo_ambiente as nfseConfiguracaoTipo_ambiente' => '',
                'nfse_config_nota_fiscal.sequencia_rps as nfseConfiguracaoSequencia_rps' => '',
                'nfse_config_nota_fiscal.sequencia_lote as nfseConfiguracaoSequencia_lote' => '',
                'nfse_config_nota_fiscal.possue_insentivo_fiscal as nfseConfiguracaoPossue_insentivo_fiscal' => '',
                'nfse_config_nota_fiscal.opitante_simples_nacional as nfseConfiguracaoOpitante_simples_nacional' => '',
                'nfse_config_nota_fiscal.codigo_tributacao_municipal as nfseConfiguracaoCodigo_tributacao_municipal' => '',
                'nfse_config_nota_fiscal.regime_especial_tributacao as nfseConfiguracaoRegime_especial_tributacao' => '',
                'nfse_config_nota_fiscal.exigibilidade_iss as nfseConfiguracaoExigibilidade_iss' => '',
                'nfse_config_nota_fiscal.numero_processo as nfseConfiguracaoNumero_processo' => '',
                'nfse_config_nota_fiscal.iss_retido as nfseConfiguracaoIss_retido' => '',
                'nfse_config_nota_fiscal.responsavel_retencao as nfseConfiguracaoResponsavel_retencao' => '',
                'nfse_config_nota_fiscal.token as nfseConfiguracaoToken' => '',
                'nfse_config_nota_fiscal.aliquota_iss as nfseConfiguracaoAliquota_iss' => '',
                'nfse_config_nota_fiscal.codigo_servico as nfseConfiguracaoCodigo_servico' => '',
                'nfse_config_nota_fiscal.descricao_servico as nfseConfiguracaoDescricao_servico' => '',
                'nfse_config_nota_fiscal.codigo_prestador as nfseConfiguracaoCodigo_prestador' => '',

                'cliente.cnpjCpf as clienteCnpjCpf' => '',
                'cliente.inscricaoMunicipal as clienteInscricaoMunicipal' => '',
                'cliente.razao as clienteRazao' => '',
                'cliente.endereco as clienteEndereco' => '',
                'cliente.numeroEndereco as clienteNumeroEndereco' => '',
                'cliente.bairro as clienteBairro' => '',
                'cliente.cep as clienteCep' => '',
                'cliente.fone as clienteFone' => '',
                'cliente.email as clienteEmail' => '',
                'cliente.celular as clienteCelular' => '',

                'cidade.codigo as cidadeCodigo' => '',
                'cidade.nome as cidadeNome' => '',
                'cidade.codigo_ibge as cidadeIbge' => '',

                'uf.codigo as ufCodigo' => '',
                'uf.nome as ufNome' => '',
                'uf.sigla as ufSigla' => '',
            ],
            'nfse_nota_fiscal',
            "
                INNER JOIN nfse_config_prestador ON nfse_config_prestador.codigo = nfse_nota_fiscal.codigo_prestador
                INNER JOIN nfse_config_nota_fiscal ON nfse_config_nota_fiscal.codigo_prestador = nfse_config_prestador.codigo
                INNER JOIN cliente ON cliente.codigo = nfse_nota_fiscal.codigo_cliente
                INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
            ",
            $where,
            null,
            null,
            null
        )[0];
    }

    public function getDataNotaFiscal($where, $colunas = ['*' => ''])
    {
        return $this->read(
            null,
            $colunas,
            ' nfse_nota_fiscal c ',
            null,
            $where,
            null,
            null,
            null
        );
    }

    public function getDataNaoGeradas($where)
    {
        return $this->readPaginate(
            null,
            [
                'c.codigo as codigo_titulo' => '',
                'c.tipo as tipo_titulo' => '',
                'c.nossoNumero' => '',
                'c.emissao' => '',
                'c.dataPagamento' => '',
                'c.valor' => '',
                'cliente.codigo as codigo_cliente' => '',
                'cliente.nome as nome_cliente' => '',
                'cliente.cnpjCpf as cnpj_cliente' => '',
                'cidade.nome as cidade_none' => '',
                'uf.sigla as cidade_uf' => '',
                'nfse.codigo as codigo_prestador' => '',
                'nfse.nome_fantasia as prestador' => '',
                'nConfig.codigo_servico' => '',
                'nConfig.descricao_servico' => '',
                'unidade.codigo as codigo_revenda' => '',
                'unidade.nome as nome_revenda' => '',
            ],
            ' controleFinanceiro as c ',
            "
                inner join cliente on cliente.codigo = c.codigo_cliente
                inner join unidade on unidade.codigo = cliente.representante_codigo
                inner join contaBancaria on contaBancaria.codigo = cliente.codigo_contaBancaria
                inner join nfse_config_prestador nfse on LIMPA_CPF_CNPJ(nfse.cpf_cnpj) = LIMPA_CPF_CNPJ(contaBancaria.cpf_cnpj)
                inner join nfse_config_nota_fiscal nConfig on nConfig.codigo_prestador = nfse.codigo
                inner join cidade on cidade.codigo = cliente.cidade_codigo
                inner join uf on uf.codigo = cidade.codigo_uf
            ",
            $where,
            null,
            null,
            25
        );
    }

    public function getDataGeradas($where)
    {
        return $this->readPaginate(
            null,
            [
                'c.codigo as codigo_titulo' => '',
                'c.tipo as tipo_titulo' => '',
                'c.nossoNumero' => '',
                'c.emissao' => '',
                'c.dataPagamento' => '',

                'cliente.codigo as codigo_cliente' => '',
                'cliente.nome as nome_cliente' => '',
                'cliente.cnpjCpf as cnpj_cliente' => '',
                'cliente.email as email_cliente' => '',

                'cidade.nome as cidade_none' => '',

                'uf.sigla as cidade_uf' => '',

                'nfse.codigo as codigo_prestador' => '',
                'nfse.nome_fantasia as prestador' => '',

                'nfse_nota_fiscal.valor_total_nf as valor' => '',
                'nfse_nota_fiscal.codigo_status' => '',
                'nfse_nota_fiscal.situacao_status_atual' => '',
                'nfse_nota_fiscal.codigo_retorno' => '',
                'nfse_nota_fiscal.mensagem_reduzida' => '',
                'nfse_nota_fiscal.mensagem_retorno' => '',
                'nfse_nota_fiscal.mensagem_correcao' => '',
                'nfse_nota_fiscal.url_danfe' => '',
                'nfse_nota_fiscal.codigo_verificacao' => '',

                'unidade.codigo as codigo_revenda' => '',
                'unidade.nome as nome_revenda' => '',
            ],
            'nfse_nota_fiscal',
            "
                inner join controleFinanceiro c on c.codigo = nfse_nota_fiscal.codigo
                inner join cliente on cliente.codigo = nfse_nota_fiscal.codigo_cliente
                inner join unidade on unidade.codigo = cliente.representante_codigo
                inner join nfse_config_prestador nfse on nfse.codigo = nfse_nota_fiscal.codigo_prestador
                inner join nfse_config_nota_fiscal nConfig on nConfig.codigo_prestador = nfse.codigo
                inner join cidade on cidade.codigo = cliente.cidade_codigo
                inner join uf on uf.codigo = cidade.codigo_uf
                ",
            $where,
            null,
            null,
            25
        );
    }

    public function getTotalizadores($filtro)
    {
        $conversor = new conversaoHelper();
        $whereA = "";
        $where = ' c.codigo > 0 and c.tipo = 1 ';
        $codigosNotasGeradas = $this->getDataNotaFiscal(null, [
            'group_concat(c.codigo) as codigos' => '',
        ])[0];

        if (!empty($codigosNotasGeradas['codigos']))
        {
            $whereA .= " and c.codigo not in({$codigosNotasGeradas['codigos']}) ";
        }

        $tipoFiltro = [
            1 => "cliente.codigo = '{$filtro['nome']}'",
            2 => "cliente.nome like '{$filtro['nome']}%'",
            3 => "unidade.codigo = '{$filtro['nome']}'",
            4 => "unidade.nome like '{$filtro['nome']}%'",
            5 => "cidade.nome like '{$filtro['nome']}%'",
            6 => "(uf.nome like '{$filtro['nome']}%' or uf.sigla = '{$filtro['nome']}')",
        ];

        if (!empty($filtro['nome']))
        {
            $where .= " and {$tipoFiltro[$filtro['tipo']]} ";
        }

        if ($filtro['tipoData'] == 2)
        {
            $where .= " and cliente.gerarNfseBoletoAberto = 'S' ";
        }

        $tipoData = ($filtro['tipoData'] == 1) ? 'c.dataPagamento' : 'c.emissao';
        $where .= " and date({$tipoData}) between '" . $conversor->convDataAmericano($filtro['dataInicial']) . "' and '" . $conversor->convDataAmericano($filtro['dataFinal']) . "' ";

        $tAguardando = $this->totalAguardandoGeracao("{$where} {$whereA} and LIMPA_CPF_CNPJ(contaBancaria.cpf_cnpj) = {$filtro['emissor']} ");
        $tNaoAutorizadas = $this->totalNaoAutorizadas($where . " and nfse_nota_fiscal.codigo_status != 5 and nfse.codigo = nfse_nota_fiscal.codigo_prestador and nfse.codigo = {$filtro['codigo_emitente']} ");
        $tAutorizadas = $this->totalAutorizadas($where . " and nfse_nota_fiscal.codigo_status = 5 and nfse.codigo = nfse_nota_fiscal.codigo_prestador and nfse.codigo = {$filtro['codigo_emitente']} ");

        return [
            'aguardando' => empty($tAguardando['totalAguardando']) ? 0 : $tAguardando['totalAguardando'],
            'naoAutorizadas' => empty($tNaoAutorizadas['totalNaoAutorizada']) ? 0 : $tNaoAutorizadas['totalNaoAutorizada'],
            'autorizadas' => empty($tAutorizadas['totalAutorizada']) ? 0 : $tAutorizadas['totalAutorizada'],
        ];
    }

    public function totalAguardandoGeracao($where)
    {
        return $this->read(
            null,
            ['sum(c.valor) as totalAguardando' => '',],
            ' controleFinanceiro as c ',
            "
                inner join cliente on cliente.codigo = c.codigo_cliente
                inner join unidade on unidade.codigo = cliente.representante_codigo
                inner join contaBancaria on contaBancaria.codigo = cliente.codigo_contaBancaria
                inner join nfse_config_prestador nfse on LIMPA_CPF_CNPJ(nfse.cpf_cnpj) = LIMPA_CPF_CNPJ(contaBancaria.cpf_cnpj)
                inner join nfse_config_nota_fiscal nConfig on nConfig.codigo_prestador = nfse.codigo
                inner join cidade on cidade.codigo = cliente.cidade_codigo
                inner join uf on uf.codigo = cidade.codigo_uf
            ",
            $where,
            null,
            null,
            null
        )[0];
    }

    public function totalNaoAutorizadas($where)
    {
        return $this->read(
            null,
            ['sum(nfse_nota_fiscal.valor_total_nf) as totalNaoAutorizada' => '',],
            'nfse_nota_fiscal',
            "
                inner join controleFinanceiro c on c.codigo = nfse_nota_fiscal.codigo
                inner join cliente on cliente.codigo = c.codigo_cliente
                inner join unidade on unidade.codigo = cliente.representante_codigo
                inner join nfse_config_prestador nfse on nfse.codigo = nfse_nota_fiscal.codigo_prestador
                inner join nfse_config_nota_fiscal nConfig on nConfig.codigo_prestador = nfse.codigo
                inner join cidade on cidade.codigo = cliente.cidade_codigo
                inner join uf on uf.codigo = cidade.codigo_uf
                ",
            $where,
            null,
            null,
            null
        )[0];
    }

    public function totalAutorizadas($where)
    {
        return $this->read(
            null,
            ['sum(nfse_nota_fiscal.valor_total_nf) as totalAutorizada' => '',],
            'nfse_nota_fiscal',
            "
                inner join controleFinanceiro c on c.codigo = nfse_nota_fiscal.codigo
                inner join cliente on cliente.codigo = c.codigo_cliente
                inner join unidade on unidade.codigo = cliente.representante_codigo
                inner join nfse_config_prestador nfse on nfse.codigo = nfse_nota_fiscal.codigo_prestador
                inner join nfse_config_nota_fiscal nConfig on nConfig.codigo_prestador = nfse.codigo
                inner join cidade on cidade.codigo = cliente.cidade_codigo
                inner join uf on uf.codigo = cidade.codigo_uf
                ",
            $where,
            null,
            null,
            null
        )[0];
    }

    public function getClienteNFSE($where)
    {
        return $this->read(
            null,
            [
                'nfse_nota_fiscal.codigo_cliente as codigo' => '',
                'cliente.razao as nome' => '',

            ],
            'nfse_nota_fiscal',
            "
                INNER JOIN cliente ON cliente.codigo = nfse_nota_fiscal.codigo_cliente
                INNER JOIN nfse_config_prestador ON nfse_config_prestador.codigo = nfse_nota_fiscal.codigo_prestador
            ",
            $where,
            ' group by cliente.codigo ',
            null,
            null
        );
    }

    public function getStatusGroup($where)
    {
        return $this->read(
            null,
            [
                'codigo_status as codigo' => '',
                'situacao_status_atual as nome' => '',
            ],
            'nfse_nota_fiscal',
            null,
            $where,
            ' group by codigo_status ',
            null,
            null
        );
    }

    public function getRelatorioNFSE($where)
    {
        return $this->read(
            null,
            [
                'cliente.codigo as codigo_cliente' => '',
                'cliente.nome as nome_cliente' => '',

                'nfse.codigo as codigo_prestador' => '',
                'nfse.nome_fantasia as prestador' => '',

                'nfse_nota_fiscal.data_emissao' => '',
                'nfse_nota_fiscal.valor_iss' => '',
                'nfse_nota_fiscal.aliquota_iss' => '',
                'nfse_nota_fiscal.valor_total_nf' => '',
                'nfse_nota_fiscal.codigo_status' => '',
                'nfse_nota_fiscal.situacao_status_atual' => '',
            ],
            'nfse_nota_fiscal',
            "
                inner join controleFinanceiro c on c.codigo = nfse_nota_fiscal.codigo
                inner join cliente on cliente.codigo = c.codigo_cliente
                inner join unidade on unidade.codigo = cliente.representante_codigo
                inner join contaBancaria on contaBancaria.codigo = cliente.codigo_contaBancaria
                inner join cidade on cidade.codigo = cliente.cidade_codigo
                inner join uf on uf.codigo = cidade.codigo_uf
                inner join nfse_config_prestador nfse on nfse.codigo = nfse_nota_fiscal.codigo_prestador
                inner join nfse_config_nota_fiscal nConfig on nConfig.codigo_prestador = nfse.codigo
            ",
            $where,
            null,
            null,
            null
        );
    }
}
