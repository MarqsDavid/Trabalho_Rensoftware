<?php

class relContabilidadeUnidadeModel extends Model
{
    public $_tabela = "relContabilidadeUnidade";

    public function consultaRelContUni($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaRelContUniAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "relContabilidadeUnidade.codigo_contabilidade" => "",
                "unidade.codigo" => "",
                "unidade.data_cad" => "",
                "unidade.nome" => "",
                "unidade.cnpjCpf" => "",
                "unidade.email" => "",
                "unidade.status" => "",
                "unidade.token" => "",

                "cidade.nome AS nomeCidadecliente" => "",
                "uf.codigo   AS codigoUfcliente" => "",
                "uf.sigla    AS siglaUfcliente" => ""

            ),
            $tabela,
            "INNER JOIN unidade ON unidade.codigo = relContabilidadeUnidade.codigo_unidade
             INNER JOIN cidade ON cidade.codigo = unidade.codCidade
             INNER JOIN uf     ON uf.codigo     = cidade.codigo_uf",
            $where,
            $and,
            $limit,
            $orderby
        );
    }
}
