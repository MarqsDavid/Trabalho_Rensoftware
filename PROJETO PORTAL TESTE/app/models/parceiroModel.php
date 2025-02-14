<?php

class parceiroModel extends Model
{
    public $_tabela = "parceiro";

    public function consultaParceiro($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaParceiroAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "parceiro.codigo" => "",
                "parceiro.data_cad" => "",
                "parceiro.nome" => "",
                "parceiro.razao" => "",
                "parceiro.tipo_pessoa" => "",
                "parceiro.bairro" => "",
                "parceiro.celular" => "",
                "parceiro.cep" => "",
                "parceiro.cnpjCpf" => "",
                "parceiro.codCidade" => "",
                "parceiro.email" => "",
                "parceiro.endereco" => "",
                "parceiro.fone" => "",
                "parceiro.status" => "",
                "parceiro.token" => "",
                "parceiro.percentualComicao" => "",


                "cidade.nome AS nomeCidadeParceiro" => "",
                "uf.codigo   AS codigoUfParceiro" => "",
                "uf.sigla    AS siglaUfParceiro" => "",
                "funcionario.codigo_unidade    AS codigoFuncionarioUnidade" => "",

            ),
            $tabela,
            "INNER JOIN cidade ON cidade.codigo = parceiro.codCidade
                INNER JOIN uf     ON uf.codigo      = cidade.codigo_uf
                INNER JOIN funcionario ON funcionario.codigo_parceiro  = parceiro.codigo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaParceiroLista($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->readPaginate(
            $top,
            array(
                "parceiro.codigo" => "",
                "parceiro.nome" => "",
                "parceiro.celular" => "",
                "parceiro.cep" => "",
                "parceiro.cnpjCpf" => "",
                "parceiro.codCidade" => "",
                "parceiro.email" => "",
                "parceiro.fone" => "",
                "parceiro.status" => "",
                "parceiro.token" => "",

                "cidade.nome AS nomeCidadeParceiro" => "",
                "cidade.codigo AS codCidadeParceiro" => "",
                "uf.codigo   AS codigoUfParceiro" => "",
                "uf.sigla    AS siglaUfParceiro" => ""
            ),
            $tabela,
            "INNER JOIN cidade ON cidade.codigo = parceiro.codCidade
                INNER JOIN uf     ON uf.codigo      = cidade.codigo_uf",
            $where,
            $and,
            $orderby,
            $limit
        );
    }
}
