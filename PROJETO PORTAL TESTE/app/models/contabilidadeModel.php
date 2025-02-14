<?php

class contabilidadeModel extends Model
{
    public $_tabela = "contabilidade";

    public function consultaContabilidadeTabela($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaContabilidadeAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "contabilidade.codigo" => "",
                "contabilidade.data_cad" => "",
                "contabilidade.data_alt" => "",
                "contabilidade.nome" => "",
                "contabilidade.razao" => "",
                "contabilidade.tipo_pessoa" => "",
                "contabilidade.imagem_pessoa" => "",
                "contabilidade.bairro" => "",
                "contabilidade.celular" => "",
                "contabilidade.cep" => "",
                "contabilidade.cnpjCpf" => "",
                "contabilidade.codCidade" => "",
                "contabilidade.contato" => "",
                "contabilidade.email" => "",
                "contabilidade.endereco" => "",
                "contabilidade.fone" => "",
                "contabilidade.status" => "",
                "contabilidade.codigoSistemaContabil" => "",
                "contabilidade.token" => "",
                "contabilidade.codigo_loja" => "",
                "contabilidade.sequencia" => "",
                "contabilidade.site" => "",
                "contabilidade.ins_estadual" => "",
                "contabilidade.ins_municipal" => "",
                "contabilidade.data_abertura_empresa" => "",
                "contabilidade.contato_nome" => "",
                "contabilidade.contato_email" => "",
                "contabilidade.contato_celular" => "",
                "contabilidade.contato_data_nascimento" => "",
                "contabilidade.responsavel_nome" => "",
                "contabilidade.responsavel_rg" => "",
                "contabilidade.responsavel_cpf" => "",
                "contabilidade.responsavel_crc" => "",
                "contabilidade.responsavel_data_nascimento" => "",
                "contabilidade.responsavel_email" => "",
                "contabilidade.responsavel_celular" => "",
                "contabilidade.observacao" => "",

                "cidade.nome AS nomeCidadeContabilidade" => "",
                "uf.codigo   AS codigoUfContabilidade" => "",
                "uf.sigla    AS siglaUfContabilidade" => "",

                "aplicativoContabilidade.codigo AS codigoSisContabil" => "",
                "aplicativoContabilidade.nome AS nomeSisContabil" => ""


            ),
            $tabela,
            "INNER JOIN cidade ON cidade.codigo = contabilidade.codCidade
             	 INNER JOIN uf     ON uf.codigo     = cidade.codigo_uf
                 LEFT JOIN aplicativoContabilidade ON aplicativoContabilidade.codigo = contabilidade.codigoSistemaContabil",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaContabilidade($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "contabilidade.codigo AS codigoContabilidade" => "",
                "contabilidade.nome   AS nomeContabilidade" => "",

                "cidade.nome AS nomeCidadeContabilidade" => "",
                "uf.codigo   AS codigoUfContabilidade" => "",
                "uf.sigla    AS siglaUfContabilidade" => "",
            ),
            $tabela,
            "INNER JOIN cidade ON cidade.codigo = contabilidade.codCidade 
             	 INNER JOIN uf     ON uf.codigo     = cidade.codigo_uf",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaContabilidadeLista($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->readPaginate(
            $top,
            [
                "contabilidade.codigo" => "",
                "contabilidade.nome" => "",
                "contabilidade.status" => "",
                "contabilidade.token" => "",

                "uf.codigo   AS codigoUfContabilidade" => "",
                "uf.sigla    AS siglaUfContabilidade" => "",
                "cidade.nome AS nomeCidadeContabilidade" => "",
            ],
            $tabela,
            "INNER JOIN cliente ON cliente.contabilidade_codigo = contabilidade.codigo
                INNER JOIN unidade ON unidade.codigo = cliente.representante_codigo
                INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf ",
            $where,
            'GROUP BY contabilidade.codigo',
            $orderby,
            $limit
        );
    }

    public function consultaSistema($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "contabilidade.codigo AS codigoContabilidade" => "",
                "contabilidade.nome   AS nomeContabilidade" => "",

                "aplicativoContabilidade.codigo AS codigoAppContabil" => "",
                "aplicativoContabilidade.nome AS nomeAppContabil" => "",
            ),
            $tabela,
            "INNER JOIN aplicativoContabilidade ON aplicativoContabilidade.codigo = contabilidade.codigoSistemaContabil",
            $where,
            $and,
            $limit,
            $orderby
        );
    }
}
