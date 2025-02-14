<?php

class funcionarioGestorModel extends Model
{
    public $_tabela = "funcionario";

    public function getFuncionario($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function listaFuncionario($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate(
            $top,
            [
                "funcionario.codigo" => "",
                "funcionario.codigo_cargo" => "",
                "funcionario.imagem" => "",
                "funcionario.nome" => "",
                "funcionario.nascimento" => "",
                "funcionario.email" => "",
                "funcionario.endereco" => "",
                "funcionario.bairro" => "",
                "funcionario.cep" => "",
                "funcionario.cnpj_cpf" => "",
                "funcionario.codigo_cidade AS codigocidade" => "",
                "funcionario.fone" => "",
                "funcionario.celular" => "",
                "funcionario.codigo_cliente" => "",
                "funcionario.codigo_unidade" => "",
                "funcionario.codigo_contabilidade" => "",
                "funcionario.crc" => "",
                "funcionario.percentual_comissao" => "",
                "funcionario.observacao" => "",
                "funcionario.status" => "",
                "funcionario.tipo_entidade" => "",
                "funcionario.vendedor" => "",
                "funcionario.principal" => "",
                "funcionario.notifica_faturar_easyren" => "",
                "date(funcionario.admissao) as admissao" => "",
                "date(funcionario.demissao) as demissao" => "",

                "cargo.codigo AS codigocargo" => "",
                "cargo.nome AS nomecargo" => "",

                "cidade.nome AS nomecidade" => "",
                "cidade.codigo_uf" => "",

                "uf.sigla" => "",

                "u.nome nomeUnidade" => "",
                "u.codigo codigoUnidade" => "",
                "u.cnpjCpf cnpjCpfUnidade" => "",
                "u.email emailUnidade" => "",
                "u.contato contatoUnidade" => "",
                "u.status statusUnidade" => "",
                "u.token tokenUnidade" => "",
            ],
            $tabela,
            "
                INNER JOIN unidade u ON u.codigo = funcionario.codigo_unidade
				INNER JOIN cargo ON cargo.codigo = funcionario.codigo_cargo
				INNER JOIN cidade ON cidade.codigo = funcionario.codigo_cidade
				INNER JOIN uf ON uf.codigo = cidade.codigo_uf
            ",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaFuncionario($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read(
            $top,
            array(
                "funcionario.codigo" => "",
                "funcionario.codigo_cargo" => "",
                "funcionario.imagem" => "",
                "funcionario.nome" => "",
                "date(funcionario.nascimento) as nascimento" => "",
                "funcionario.email" => "",
                "funcionario.endereco" => "",
                "funcionario.bairro" => "",
                "funcionario.cep" => "",
                "funcionario.cnpj_cpf" => "",
                "funcionario.codigo_cidade AS codigocidade" => "",
                "funcionario.fone" => "",
                "funcionario.celular" => "",
                "funcionario.codigo_unidade" => "",
                "funcionario.codigo_contabilidade" => "",
                "funcionario.percentual_comissao percentual_comissaoF" => "",
                "funcionario.observacao" => "",
                "funcionario.status" => "",
                "funcionario.tipo_entidade" => "",
                "funcionario.vendedor" => "",
                "funcionario.rg" => "",
                "funcionario.ultimo_cargo" => "",
                "funcionario.promoces" => "",
                "funcionario.salario" => "",
                "funcionario.alt_salario" => "",
                "funcionario.ultimo_salar" => "",
                "funcionario.hist_final" => "",
                "date(funcionario.admissao) as admissao" => "",
                "date(funcionario.demissao) as demissao" => "",
                "funcionario.motivo_demis" => "",
                "funcionario.pessoaJuridica" => "",
                "funcionario.notifica_faturar_easyren" => "",

                "cargo.codigo AS codigocargo" => "",
                "cargo.nome AS nomecargo" => "",

                "cidade.nome AS nomecidade" => "",
                "cidade.codigo_uf  as estado" => "",
                "u.email  as usuarioEmail" => "",
                "u.senha  as usuarioSenha" => "",

                "uf.sigla" => "",

                "unidade.inscricaoEstadual" => "",
                "unidade.inscricaoMunicipal" => "",
                "unidade.cnae" => "",
                "unidade.regimeTributario" => "",
                "unidade.responsavelNome" => "",
                "unidade.razao" => "",
                "unidade.percentual_comissao" => "",

                "f.codigo as funcionarioCodigo" => "",
                "f.nome as funcionarioNome" => ""
            ),
            $tabela,
            "
				INNER JOIN unidade 	 ON funcionario.codigo_unidade = unidade.codigo
				INNER JOIN cargo     ON cargo.codigo   = funcionario.codigo_cargo
				INNER JOIN cidade    ON cidade.codigo  = funcionario.codigo_cidade
				INNER JOIN uf        ON uf.codigo      = cidade.codigo_uf
				INNER JOIN usuario u ON u.codigo_funcionario = funcionario.codigo
                LEFT JOIN funcionario f ON f.codigo = funcionario.codigo_funcionario_cadastro
			",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    // Este metodo serve para realizar a listagem dos contabilidades na página inicial de contabilidade
    public function getFuncionarioContabilidade($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    // Este método será responsável para realizar a edição das contabilidades, pois ele realizará junções de contabilidade, funcionario, cidades, estado e sistema conatábil
    public function getFuncionarioContabilidadeEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read(
            $top,
            [
                "c.codigo" => "",
                "c.nome" => "",
                "c.razao" => "",
                "c.tipo_pessoa" => "",
                "c.tipo_pessoa" => "",
                "c.imagem_pessoa" => "",
                "c.bairro" => "",
                "c.celular" => "",
                "c.cep" => "",
                "c.cnpjCpf" => "",
                "c.codCidade" => "",
                "c.contato" => "",
                "c.email" => "",
                "c.endereco" => "",
                "c.fone" => "",
                "c.status" => "",
                "c.contato_nome" => "",
                "c.contato_email" => "",
                "c.contato_celular" => "",
                "c.responsavel_nome" => "",
                "c.responsavel_rg" => "",
                "c.responsavel_cpf" => "",
                "c.responsavel_crc" => "",
                "c.responsavel_email" => "",
                "c.responsavel_celular" => "",
                "c.observacao" => "",
                "c.codigoSistemaContabil" => "",
            ],
            $tabela,
            " join contabilidade c ON c.codigo = funcionario.codigo_contabilidade",
            $where,
            $and,
            $limit,
            $orderby
        );
    }


    public function listaFuncionarioUnidade($whereEx, $vendedor = true, $status = 1, $unidade = null, $funcionario = null)
    {
        $where = " funcionario.codigo > 0 and funcionario.status = {$status} and unidade.status = {$status} ";

        if (!is_null($funcionario))
        {
            $where .= " and funcionario.codigo in({$funcionario}) ";
        }

        if (!is_null($funcionario))
        {
            $where .= " and unidade.codigo in({$unidade}) ";
        }

        if ($vendedor)
        {
            $where .= " and funcionario.vendedor in(1) ";
        }

        $consultores = $this->read(
            null,
            [
                'unidade.codigo unidade_codigo' => '',
                'unidade.nome unidade_nome' => '',
                'funcionario.codigo funcionario_codigo' => '',
                'funcionario.nome funcionario_nome' => '',
                'funcionario.percentual_comissao funcionario_percentual_comissao' => '',
            ],
            'funcionario',
            " inner join unidade ON unidade.codigo = funcionario.codigo_unidade ",
            $where . " {$whereEx}",
            null,
            null,
            null
        );

        return json_encode($consultores);
    }

    public function listarConsultorDeVendasInterno($where, $campo)
    {
        return $this->read(
            null,
            [
                'funcionario.codigo' => '',
                'funcionario.nome' => '',
            ],
            null,
            "
                INNER JOIN cargo ON cargo.codigo = funcionario.codigo_cargo
                INNER JOIN cliente on cliente.{$campo} = funcionario.codigo
            ",
            $where,
            'group by funcionario.codigo',
            null,
            null
        );
    }

    public function listaConsultor($param)
    {
        try 
        {
            $where = " funcionario.codigo_unidade = 1 AND funcionario.codigo_cargo = {$param['cargo']} AND funcionario.revenda = 'nao' ";

            if($param['ativo'] === null)
            {
                $where .= " AND funcionario.status = 1";
            }
            else
            {
                $where .= " AND funcionario.status IN ({$param['ativo']})";
            }

            if($param['NoSuper'] !== null && $param['NoSuper'] == true)
            {
                $where .= " AND funcionario.codigo > 1";
            }

            $funcionarioGestorModel = new funcionarioGestorModel;
            $lista = $funcionarioGestorModel->getFuncionario(null, ["nome" => "", "codigo" => ""], null, null, $where, " ORDER BY nome, codigo DESC ", null, null);

            return $lista;
        } 
        catch (\Throwable $th) 
        {
            return false;
        }
    }

    public function listaFuncionarioUnidadeMatriz($where = null)
    {
        $whereDefault = " funcionario.tipo_entidade = 1 AND funcionario.codigo > 1 AND (unidade.codigo = 1 OR (unidade.revendaVinculadaMatriz in('s', 'S') AND unidade.codigo > 1)) ";
        $whereDefault .= empty($where) ? " AND funcionario.status = 1 " : $where;

        return $this->read(
            null,
            [
                'funcionario.codigo' => '',
                'concat(funcionario.nome, " - ",  funcionario.cnpj_cpf) as nome' => '',
                "funcionario.cnpj_cpf" => ""
            ],
            "funcionario",
            "INNER JOIN unidade ON unidade.codigo = funcionario.codigo_unidade",
            $whereDefault
        );
    }
}
