<?php

class pessoaModel extends Model
{
    public $_tabela = "pessoa";
    public $_tipoPessoa = array('unidade', 'cliente', 'contabilidade', 'parceiro', 'outraEntidade');

    public function consultaPessoa($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaPessoaAll()
    {
        foreach ($this->_tipoPessoa as $valorArray)
        {
            $queryEntidade[] = $this->Read($top, $colunas, $valorArray, $join, "codigo != 0", $and, $limit, $orderby);
        }

        return $queryEntidade;
    }

    public function consultaPessoaEntidade($where)
    {
        foreach ($this->_tipoPessoa as $valorArray)
        {
            if (!is_null($where))
            {
                $condicao = " and {$valorArray}" . $where;
            }

            if ($valorArray == 'cliente')
            {
                $colunaCidade = 'cidade_codigo';
            }
            else
            {
                $colunaCidade = 'codCidade';
            }

            $queryEntidade[] = $this->Read(
                $top,
                array(
                    "pessoa.codigo AS codigoPessoa" => "",
                    "pessoa.codigo_entidade AS codigoEntidade" => "",
                    "pessoa.tipo_entidade" => "",
                    "pessoa.token_entidade AS token" => "",
                    "{$valorArray}.nome AS entidade" => "",
                    "{$valorArray}.razao" => "",
                    "{$valorArray}.cnpjCpf" => "",
                    "{$valorArray}.endereco" => "",
                    "{$valorArray}.bairro" => "",
                    "{$valorArray}.cep" => "",
                    "{$valorArray}.celular" => "",
                    "{$valorArray}.fone" => "",
                    "cidade.nome AS cidade" => "",
                    "uf.sigla AS uf" => ""
                ),
                $tabela,
                "INNER JOIN {$valorArray} on {$valorArray}.token = pessoa.token_entidade
    										 INNER JOIN cidade on cidade.codigo = {$valorArray}.{$colunaCidade}
    										 INNER JOIN uf on cidade.codigo_uf = uf.codigo",
                "{$valorArray}.codigo != 0 {$condicao}",
                $and,
                "{$valorArray}.nome ASC",
                null
            );
        }

        return $queryEntidade;
    }

    public function consultaPessoaEntidadeCarteira($where)
    {
        foreach ($this->_tipoPessoa as $valorArray)
        {
            if (!is_null($where))
            {
                $condicao = " and {$valorArray}" . $where;
            }

            if ($valorArray == 'cliente')
            {
                $colunaCidade = 'cidade_codigo';
                if ($_SESSION['dataEntidade'][0]['codigoEntidade'] != 1)
                {
                    $and = ' and cliente.representante_codigo = 78';
                }
            }
            else
            {
                $colunaCidade = 'codCidade';
                $and = null;
            }

            $queryEntidade[] = $this->Read(
                $top,
                array(
                    "pessoa.codigo AS codigoPessoa" => "",
                    "pessoa.codigo_entidade AS codigoEntidade" => "",
                    "pessoa.tipo_entidade" => "",
                    "pessoa.token_entidade AS token" => "",
                    "{$valorArray}.nome AS entidade" => "",
                    "{$valorArray}.razao" => "",
                    "{$valorArray}.cnpjCpf" => "",
                    "{$valorArray}.endereco" => "",
                    "{$valorArray}.bairro" => "",
                    "{$valorArray}.cep" => "",
                    "{$valorArray}.celular" => "",
                    "{$valorArray}.fone" => "",
                    "cidade.nome AS cidade" => "",
                    "uf.sigla AS uf" => ""
                ),
                $tabela,
                "INNER JOIN {$valorArray} on {$valorArray}.token = pessoa.token_entidade
                         INNER JOIN cidade on cidade.codigo = {$valorArray}.{$colunaCidade}
                         INNER JOIN uf on cidade.codigo_uf = uf.codigo",
                "{$valorArray}.codigo != 0 {$condicao}",
                $and,
                "{$valorArray}.nome ASC",
                null
            );
        }

        return $queryEntidade;
    }


    public function consultaPessoaEntidadeNovoAtendimento($parametro = null, $tipoPessoa)
    {
        if ($tipoPessoa == 'clienteAtivo' || $tipoPessoa == 'clienteInativo' || $tipoPessoa == 2)
        {
            $colunaCidade = 'cidade_codigo';
        }
        else
        {
            $colunaCidade = 'codCidade';
        }

        //** se pessoa for do tipo revenda */
        if ($tipoPessoa == 'unidadeAtivo' || $tipoPessoa == 1)
        {
            $valorArray = 'unidade';

            $filtro0 = $valorArray . '.codigo != 0 and ' . $valorArray . '.token = "' . $parametro . '"';
            $filtro1 = $valorArray . '.codigo != 0 and ' . $valorArray . '.nome like "%' . $parametro . '%"';
            $filtro2 = $valorArray . '.codigo != 0 and ' . $valorArray . '.razao like "%' . $parametro . '%"';
            $filtro3 = $valorArray . '.codigo != 0 and ' . $valorArray . '.cnpjCpf like "%' . $parametro . '%"';
            $filtro4 = $valorArray . '.codigo != 0 and ' . $valorArray . '.fone like "%' . $parametro . '%"';
            $filtro5 = $valorArray . '.codigo != 0 and cidade.nome like "%' . $parametro . '%"';
            $filtro6 = $valorArray . '.codigo != 0 and relMetaInfoPessoaEntidade.valorMetaInfo like "%' . $parametro . '%"';
            $filtro7 = $valorArray . '.status = 1';

            $colunas1 = array(
                "pessoa.codigo AS codigoPessoa" => "",
                "pessoa.codigo_entidade AS codigoEntidade" => "",
                "pessoa.tipo_entidade" => "",
                "pessoa.token_entidade AS token" => "",
                "{$valorArray}.nome AS entidade" => "",
                "{$valorArray}.razao" => "",
                "{$valorArray}.cnpjCpf" => "",
                "{$valorArray}.endereco" => "",
                "{$valorArray}.bairro" => "",
                "{$valorArray}.cep" => "",
                "{$valorArray}.celular" => "",
                "{$valorArray}.fone" => "",
                "cidade.nome AS cidade" => "",
                "uf.sigla AS uf" => "",
                "relMetaInfoPessoaEntidade.valorMetaInfo AS metaInfo" => "",
                "funcionario.nome AS nomeFuncionarioResponsavel" => ""
            );
            $join1 = "INNER JOIN {$valorArray} on {$valorArray}.token = pessoa.token_entidade
                         INNER JOIN cidade on cidade.codigo = {$valorArray}.{$colunaCidade}
                         INNER JOIN uf on cidade.codigo_uf = uf.codigo
                         LEFT JOIN relMetaInfoPessoaEntidade on pessoa.codigo = relMetaInfoPessoaEntidade.codigoPessoa
                         LEFT JOIN relCarteiraPessoaSolicitante on pessoa.codigo = relCarteiraPessoaSolicitante.codigo_pessoa_solicitante
                         LEFT JOIN relCarteiraFuncionario on relCarteiraPessoaSolicitante.codigo_carteira = relCarteiraFuncionario.codigo_carteira AND relCarteiraFuncionario.responsavel_carteira = 1
                         LEFT JOIN funcionario on relCarteiraFuncionario.codigo_funcionario = funcionario.codigo";

            $ordem = "{$valorArray}.status desc, ";
        }
        elseif ($tipoPessoa == 'clienteAtivo' || $tipoPessoa == 'clienteInativo' || $tipoPessoa == 2)
        {
            $valorArray = 'cliente';

            $filtro0 = $valorArray . '.codigo != 0 and ' . $valorArray . '.token = "' . $parametro . '"';
            $filtro1 = $valorArray . '.codigo != 0 and ' . $valorArray . '.nome like "%' . $parametro . '%"';
            $filtro2 = $valorArray . '.codigo != 0 and ' . $valorArray . '.razao like "%' . $parametro . '%"';
            $filtro3 = $valorArray . '.codigo != 0 and ' . $valorArray . '.cnpjCpf like "%' . $parametro . '%"';
            $filtro4 = $valorArray . '.codigo != 0 and ' . $valorArray . '.fone like "%' . $parametro . '%"';
            $filtro5 = $valorArray . '.codigo != 0 and cidade.nome like "%' . $parametro . '%"';
            $filtro6 = $valorArray . '.codigo != 0 and relMetaInfoPessoaEntidade.valorMetaInfo like "%' . $parametro . '%"';
            if ($tipoPessoa == 'clienteAtivo' || $tipoPessoa == 2)
            {
                $filtro7 = $valorArray . '.ativo = 1';
            }
            elseif ($tipoPessoa == 'clienteInativo')
            {
                $filtro7 = $valorArray . '.ativo = 0';
            }


            $colunas1 = array(
                "pessoa.codigo AS codigoPessoa" => "",
                "pessoa.codigo_entidade AS codigoEntidade" => "",
                "pessoa.tipo_entidade" => "",
                "pessoa.token_entidade AS token" => "",
                "{$valorArray}.nome AS entidade" => "",
                "{$valorArray}.razao" => "",
                "{$valorArray}.cnpjCpf" => "",
                "{$valorArray}.endereco" => "",
                "{$valorArray}.bairro" => "",
                "{$valorArray}.cep" => "",
                "{$valorArray}.celular" => "",
                "{$valorArray}.fone" => "",
                "CAST(" . $valorArray . ".ativo AS unsigned int) as ativo" => "",
                "cidade.nome AS cidade" => "",
                "uf.sigla AS uf" => "",
                "relMetaInfoPessoaEntidade.valorMetaInfo AS metaInfo" => "",
                "funcionario.nome AS nomeFuncionarioResponsavel" => "",
                "unidade.nome AS nomeEntidadeResponsavel" => ""
            );
            $join1 = "INNER JOIN {$valorArray} on {$valorArray}.token = pessoa.token_entidade
                         INNER JOIN cidade on cidade.codigo = {$valorArray}.{$colunaCidade}
                         INNER JOIN uf on cidade.codigo_uf = uf.codigo
                         LEFT JOIN relMetaInfoPessoaEntidade on pessoa.codigo = relMetaInfoPessoaEntidade.codigoPessoa
                         LEFT JOIN relCarteiraPessoaSolicitante on pessoa.codigo = relCarteiraPessoaSolicitante.codigo_pessoa_solicitante
                         LEFT JOIN relCarteiraFuncionario on relCarteiraPessoaSolicitante.codigo_carteira = relCarteiraFuncionario.codigo_carteira AND relCarteiraFuncionario.responsavel_carteira = 1
                         LEFT JOIN funcionario on relCarteiraFuncionario.codigo_funcionario = funcionario.codigo
                        LEFT JOIN unidade on funcionario.codigo_unidade = unidade.codigo";

            $ordem = "{$valorArray}.ativo desc, ";
        }

        $queryEntidade[] = $this->Read(
            null,
            $colunas1,
            null,
            $join1,
            '(' . $filtro0 . ' or ' . $filtro1 . ' or ' . $filtro2 . ' or ' . $filtro3 . ' or ' . $filtro4 . ' or ' . $filtro5 . ' or ' . $filtro6 . ') and (' . $filtro7 . ')',
            null,
            "{$ordem} {$valorArray}.nome ASC",
            null
        );


        return $queryEntidade;
    }

    public function consultaEmpresa($tipoEntidade, $limit = null)
    {
        $controller = new controller();
        $permissao = $controller->VerificaAction(10);

        // print_r($controller->VerificaAction(5));
        if ($tipoEntidade == 'cliente')
        {
            $colunaCidade = 'cidade_codigo';

            //verifica se a pessoa que esta acessando tem permissao de visualizar todos os clientes ou apenas os que ela tem permissão.visualizar todas entidades - 10 é o codigo da acao de ver todo mundo
            if ($permissao == false)
            {

                //se for uma revenda logada nesta condição a mesma so vera seus clientes
                if ($_SESSION['userData']['tipo_entidade'] == 1)
                {
                    $filtro = " and cliente.representante_codigo = " . $_SESSION['dataEntidade'][0]['codigoEntidade'];
                }
                //se for uma contabilidade logada nesta condição a mesma so vera seus clientes
                if ($_SESSION['userData']['tipo_entidade'] == 3)
                {
                    $filtro = " and cliente.contabilidade_codigo = " . $_SESSION['dataEntidade'][0]['codigoEntidade'];
                }
            }
            else
            {
                $filtro = null;
            }
        }
        else
        {
            $colunaCidade = 'codCidade';
        }

        $queryEntidade = $this->Read(
            null,
            array(
                "pessoa.codigo AS codigoPessoa" => "",
                "pessoa.tipo_entidade" => "",
                "pessoa.token_entidade AS token" => "",
                "{$tipoEntidade}.codigo AS codigoEntidade" => "",
                "{$tipoEntidade}.nome AS empresaNome" => "",
                "{$tipoEntidade}.razao" => "",
                "{$tipoEntidade}.cnpjCpf" => "",
                "{$tipoEntidade}.endereco" => "",
                "{$tipoEntidade}.bairro" => "",
                "{$tipoEntidade}.cep" => "",
                "{$tipoEntidade}.celular" => "",
                "{$tipoEntidade}.fone" => "",
                "cidade.nome AS cidade" => "",
                "uf.sigla AS uf" => ""
            ),
            null,
            "INNER JOIN {$tipoEntidade} on {$tipoEntidade}.token = pessoa.token_entidade
                                             INNER JOIN cidade on cidade.codigo = {$tipoEntidade}.{$colunaCidade}
                                             INNER JOIN uf on cidade.codigo_uf = uf.codigo",
            "{$tipoEntidade}.codigo != 0 and {$tipoEntidade}.status = 1",
            $filtro,
            "{$tipoEntidade}.nome ASC",
            $limit
        );

        return $queryEntidade;
    }


    public function consultaInfoEmpresa($wherePessoa)
    {
        return $this->Read(null, null, null, null, $wherePessoa, null, null, null);
    }

    public function consultaPerfilEmpresa($parametro)
    {
        //$codEntidade = $this->consultaInfoEmpresa($parametro);
        $codEntidade = $this->consultaInfoEmpresa("token_entidade = '{$parametro}'");

        $controller = new controller();
        $nomeEntidade = $controller->verificaTipoEntidade($codEntidade[0]['tipo_entidade']);

        if ($nomeEntidade == 'cliente')
        {
            $colunaCidade = 'cidade_codigo';

            //caso o tipo da entidade seja cliente será adicionado algumas colunas a mais que nao existem nas outras tabelas de outras entidades
            $camposAdicionais = array(
                "cliente.codigo codigoCliente" => "",
                "cliente.status_ambiente_app" => "",
                "cliente.ambienteIntegracaoMobile" => "",
                "cliente.modeloDocumentoForcaDeVendas" => "",
                "cliente.senhaInicialEasyren" => "",
                "cliente.statusTreinamento" => "",
                "cliente.clienteEasyRen" => "",
                "cliente.tokenMatriz" => "",
                "cliente.demostracaoClienteEasyRen" => "",
                "cliente.dataMigracaoPlataformaHibrida" => "",
                "cliente.data_cad" => "",
                "cliente.fone2" => "",
                "cliente.fone3" => "",

                "cliente.contatoInfoTecResponsavel" => "",
                "cliente.contatoInfoTecTelefone" => "",

                "cliente.inscricaoEstadual" => "",
                "r.nome codigo_ramoAtividade" => "",
                "f.nome codigoConsultorTecnico" => "",
                "contabilidade.codigo AS codigoContabilidade" => "",
                "contabilidade.nome AS contabilidade" => "",
                "contabilidade.codigoSistemaContabil" => "",
                "contabilidade.cnpjCpf as cnpjCpfContabilidade" => "",
                "unidade.nome  AS unidade" => "",
                "unidade.codigo  AS codigoUnidade" => ""
            );

            $joinAdicional = "INNER JOIN contabilidade on {$nomeEntidade}.contabilidade_codigo = contabilidade.codigo
                          INNER JOIN unidade       on {$nomeEntidade}.representante_codigo = unidade.codigo";

            $joinRamoEConsultor = "LEFT JOIN ramoAtividade r ON {$nomeEntidade}.codigo_ramoAtividade = r.codigo
                                   LEFT JOIN funcionario f on f.codigo = {$nomeEntidade}.codigoConsultorTecnico";

        }
        else
        {
            $colunaCidade = 'codCidade';
        }

        $colunasQuery = array(
            "pessoa.codigo AS codigoPessoa" => "",
            "pessoa.tipo_entidade" => "",
            "pessoa.token_entidade AS token" => "",
            "{$nomeEntidade}.codigo AS codEntidade" => "",
            "{$nomeEntidade}.nome" => "",
            "{$nomeEntidade}.razao" => "",
            "{$nomeEntidade}.cnpjCpf" => "",
            "{$nomeEntidade}.endereco" => "",
            "{$nomeEntidade}.bairro" => "",
            "{$nomeEntidade}.numeroEndereco" => "",
            "{$nomeEntidade}.cep" => "",
            "{$nomeEntidade}.celular" => "",
            "{$nomeEntidade}.tipo_pessoa" => "",
            "{$nomeEntidade}.email" => "",
            "{$nomeEntidade}.fone" => "",

            "cidade.nome AS cidade" => "",
            "uf.sigla AS uf" => "",
            "tipoEntidade.nome AS nomeTipoEntidade" => ""
        );

        if (!is_null($camposAdicionais))
        {
            $colunasQuery = array_merge($colunasQuery, $camposAdicionais);
        }

        $queryEntidade = $this->Read(
            null,
            $colunasQuery,
            null,
            "
                INNER JOIN {$nomeEntidade} ON {$nomeEntidade}.token = pessoa.token_entidade
                INNER JOIN cidade ON cidade.codigo = {$nomeEntidade}.{$colunaCidade}
                INNER JOIN uf ON cidade.codigo_uf = uf.codigo
                INNER JOIN tipoEntidade ON tipoEntidade.codigo = pessoa.tipo_entidade
                {$joinAdicional}
                {$joinRamoEConsultor}
            ",
            "{$nomeEntidade}.codigo != 0 and pessoa.token_entidade = '{$parametro}'",
            null,
            null,
            null
        );

        return $queryEntidade;
    }

    public function consultaListaPessoaAtendimento($where)
    {
        $sql = "
            SELECT 
                pessoa.codigo,
                cliente.nome,
                cliente.cnpjCpf,
                cidade.nome as cidade,
                uf.sigla,
                'CLIENTE' tipo
            FROM atendimento
                INNER JOIN pessoa ON pessoa.codigo = atendimento.cod_pessoa_entidade_sol
                INNER JOIN cliente ON (cliente.token = pessoa.token_entidade AND pessoa.tipo_entidade = 2)
                INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
            GROUP BY pessoa.codigo_entidade

            UNION ALL

            SELECT 
                unidade.codigo,
                unidade.nome,
                unidade.cnpjCpf,
                cidade.nome as cidade,
                uf.sigla,
                'UNIDADE' tipo
            FROM atendimento
                INNER JOIN pessoa ON pessoa.codigo = atendimento.cod_pessoa_entidade_sol
                INNER JOIN unidade ON (unidade.token = pessoa.token_entidade AND pessoa.tipo_entidade = 1)
                INNER JOIN cidade ON cidade.codigo = unidade.codCidade
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
            GROUP BY pessoa.codigo_entidade;
        ";
        return $this->selectRaw($sql);
    }
}
