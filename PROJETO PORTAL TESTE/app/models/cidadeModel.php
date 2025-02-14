<?php

class cidadeModel extends Model
{
    public $_tabela = "cidade";

    public function consultaCidade($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function cidadeDashBoad($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "uf.regiao" => "",
                
                "count(franquias.codigo) as franquias" => "",
                "group_concat(uf.codigo) as cod_uf" => "",
            ],
            $tabela,
            "JOIN uf uf ON  cidade.codigo_uf = uf.codigo
			JOIN unidade franquias ON franquias.codCidade = cidade.codigo

			GROUP BY uf.regiao order by uf.regiao",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function cidadeListarUF($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "cidade.codigo" => "",
                "cidade.codigo_uf" => "",
                "cidade.nome" => "",
                "uf.sigla" => "",
                "uf.codigo" => "",
            ],
            $tabela,
            "JOIN uf ON cidade.codigo_uf = uf.codigo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function clienteDashBord($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "uf.regiao" => "",
                "count(cliente.codigo) as cliente" => "",
                "group_concat(uf.codigo) as cod_uf" => "",
            ],
            $tabela,
            "JOIN uf uf ON  cidade.codigo_uf = uf.codigo
			JOIN cliente cliente ON cliente.cidade_codigo = cidade.codigo

			GROUP BY uf.regiao order by uf.regiao",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaCidadeUf($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array("cidade.codigo" => "",
                "cidade.nome" => "",
                "cidade.codigo_uf" => "",

                "uf.codigo" => "",
                "uf.sigla" => ""),
            $tabela,
            "INNER JOIN uf ON uf.codigo = cidade.codigo_uf",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    /**
     * Realiza consulta a registros levando em consideração o nome da cidada.
     */
    public function consultaCidadeNome($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "cidade.codigo" => "",
                "cidade.nome" => "",
                "cidade.codigo_uf" => "",

                "uf.codigo ufCodigo" => "",
                "uf.sigla ufSigla" => "",
            ],
            $tabela,
            " INNER JOIN uf ON uf.codigo = cidade.codigo_uf ",
            $where,
            $and,
            $limit,
            $orderby
        );
    }
}
