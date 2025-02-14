<?php

class indicacaoRevendaProspectModel extends Model
{

    public $_tabela = "indicacaoRevendasProspect";

    public function relatorioIndicacao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby, $IntervaloDatas)
    {

        return $this->read($top,
            array(
                "uf.codigo as codUf" => "",
                "uf.regiao regiao" => "",
                "unidade.nome unidade" => "",
                "unidade.codigo codUnidade" => "",
                "cidade.nome cidade" => "",
                "cidade.codigo codCidade" => "",
                "uf.nome estato" => "",

                "(select count(1) from indicacaoRevendasProspect indcRelatorio where indcRelatorio.codigoRevenda = unidade.codigo and indcRelatorio.data_cad {$IntervaloDatas})
                as indicado" => "",

                "(select count(1) from prospect prospect where prospect.codigo = indicacao.codigoProspect and 
                prospect.codigo_status = 14 and
                prospect.codigo_unidade = unidade.codigo and prospect.data_cad {$IntervaloDatas})
                as convertido" => "",
            ),
            'uf',
            "join cidade cidade on cidade.codigo_uf = uf.codigo
            join unidade unidade on unidade.codCidade = cidade.codigo and cidade.codigo_uf = uf.codigo
            join indicacaoRevendasProspect indicacao on indicacao.codigoRevenda = unidade.codigo
            ",
            $where,
            "group by unidade.nome order by uf.regiao"
            , $limit, $orderby);
    }
}

