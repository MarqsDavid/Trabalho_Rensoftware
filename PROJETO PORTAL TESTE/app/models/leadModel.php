<?php

class leadModel extends Model
{
    public $_tabela = "cmmk_lead";

    public function listaMensagens($top, $colunas, $tabela, $join, $where, $and, $orderby, $qtdPorPagina)
    {
        $colunas = [
            "cmmk_lead.*" => "",
            "cidade.nome as cidade" => "",
            "uf.sigla as uf" => "",
        ];
        $join = "
            LEFT  JOIN cidade   ON cidade.codigo  = cmmk_lead.codigo_cidade
            LEFT  JOIN uf       ON uf.codigo      = cmmk_lead.codigo_estado
    ";

        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, $orderby, $qtdPorPagina);
    }

    public function listaLeads($where)
    {
        return $this->read(
            null,
            [
                "cmmk_lead.*" => "",
                "cidade.nome as cidade" => "",
                "uf.sigla as uf" => "",
            ],
            $tabela,
            "
                LEFT JOIN cidade ON cidade.codigo = cmmk_lead.codigo_cidade
                LEFT JOIN uf ON uf.codigo = cmmk_lead.codigo_estado
            ",
            $where,
            null,
            ' cmmk_lead.codigo desc ',
            null
        );
    }

    public function detalheMensagem($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        $colunas = [
            "cmmk_lead.*" => "",
            "cidade.nome as cidade" => "",
            "uf.sigla as uf" => "",
        ];
        $join = "
        LEFT  JOIN cidade   ON cidade.codigo  = cmmk_lead.codigo_cidade
        LEFT  JOIN uf       ON uf.codigo      = cmmk_lead.codigo_estado
    ";

        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }
}
