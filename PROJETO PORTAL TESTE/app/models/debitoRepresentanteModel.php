<?php

class debitoRepresentanteModel extends Model
{

    public $_tabela = "debitoRepresentante";

    public function listaDebito($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top,
            [
                "dr.CODI" => "",
                "dr.CODI_REPRESENTANTE" => "",
                "dr.NOMECLIENTE" => "",
                "dr.CNPJ" => "",
                "dr.INFORMACOES" => "",
                "dr.DATAEMISSAO" => "",
                "dr.DATAVENCIMENTO" => "",
                "dr.QUANTIDADELICENCAS" => "",
                "dr.VALORUNITARIO" => "",
                "dr.VALORTOTAL" => "",
                "dr.TIPOLICENCA" => "",
                "dr.TIPODEBITO" => "",
                "dr.DATA_DESCONTO_COMISSAO" => "",
                "dr.USUARIO" => ""
            ]
            , 'debitoRepresentante dr',
            "inner join REF_REPRESENTANTE ref on dr.CODI_REFERENCIA = ref.CODI"
            , $where, "group by dr.CODI", "dr.DATAEMISSAO desc", $orderby);
    }

    // Ricardo 11/03/2020 Débito de revenda no gestor
    public function listaDebitoGestor($where = null, $limit = null)
    {
        return $this->readPaginate($top,
            [
                "dr.CODI" => "",
                "dr.CODI_REPRESENTANTE" => "",
                "dr.NOMECLIENTE" => "",
                "dr.CNPJ" => "",
                "dr.INFORMACOES" => "",
                "DATE_FORMAT(dr.DATAEMISSAO, '%d/%m/%Y') DATAEMISSAO" => "",
                "DATE_FORMAT(dr.DATAVENCIMENTO, '%d/%m/%Y') DATAVENCIMENTO" => "",
                "dr.QUANTIDADELICENCAS" => "",
                "dr.VALORUNITARIO" => "",
                "dr.VALORTOTAL" => "",
                "dr.TIPOLICENCA" => "",
                "dr.TIPODEBITO" => "",
                "dr.DATA_DESCONTO_COMISSAO" => "",
                "dr.USUARIO" => "",
                "dr.CODI_REFERENCIA" => "",

                "u.nome nomeUnidade" => "",
            ]
            , 'debitoRepresentante dr',
            "inner join REF_REPRESENTANTE ref on dr.CODI_REFERENCIA = ref.CODI
               inner join unidade u on u.codigo = dr.CODI_REPRESENTANTE"
            , $where, "group by dr.CODI", "dr.DATAEMISSAO desc", $limit);
    }

    // Ricardo 11/03/2020 Débito de revenda no gestor
    public function editarDebitosGestor($where)
    {
        return $this->read($top, [
            "concat(date_format(ref.DATAINICIAL,'%d/%m/%Y'), ' - ', date_format(ref.DATAFINAL,'%d/%m/%Y')) as referencia" => "",
            "debitoRepresentante.CODI_REFERENCIA" => "",
            "debitoRepresentante.CODI" => "",
            "u.nome" => "",
            "debitoRepresentante.NOMECLIENTE" => "",
            "debitoRepresentante.TIPOPESSOA" => "",
            "debitoRepresentante.CNPJ" => "",
            "debitoRepresentante.CODI_REPRESENTANTE" => "",
            "debitoRepresentante.UF" => "",
            "debitoRepresentante.CIDADE" => "",
            "date_format(debitoRepresentante.DATAVENCIMENTO,'%d/%m/%Y') AS DATAVENCIMENTO" => "",
            "debitoRepresentante.QUANTIDADELICENCAS" => "",
            "debitoRepresentante.VALORUNITARIO" => "",
            "debitoRepresentante.VALORTOTAL" => "",
            "debitoRepresentante.TIPOLICENCA" => "",
            "debitoRepresentante.TIPODEBITO" => "",
            "debitoRepresentante.INFORMACOES" => "",
            "date_format(debitoRepresentante.DATA_DESCONTO_COMISSAO,'%d/%m/%Y')  as DATA_DESCONTO_COMISSAO" => "",
        ], $tabela,
            "inner join REF_REPRESENTANTE ref on debitoRepresentante.CODI_REFERENCIA = ref.CODI
         inner join unidade u on debitoRepresentante.CODI_REPRESENTANTE = u.codigo",
            $where, $and, $orderby, $limit);
    }

    public function totalDebitos($where)
    {
        return $this->read(
            null,
            [
                "CODI_REPRESENTANTE as unidade" => '',
                "sum((VALORUNITARIO * QUANTIDADELICENCAS)) as total" => '',
            ],
            ' debitoRepresentante ',
            null,
            $where,
            " GROUP BY debitoRepresentante.CODI_REPRESENTANTE ",
            null,
            null
        );
    }

    public function debitoRelatorio($where)
    {
        return $this->Read($top, [
            "debitoRepresentante.CODI" => "",
            "debitoRepresentante.NOMECLIENTE" => "",
            "debitoRepresentante.CNPJ" => "",
            "u.nome" => "",
            "ref.CODI refCod" => "",
            "date_format(debitoRepresentante.DATAEMISSAO,'%d/%m/%Y') DATAEMISSAO" => "",
            "date_format(debitoRepresentante.DATAVENCIMENTO,'%d/%m/%Y') DATAVENCIMENTO" => "",
            "debitoRepresentante.VALORTOTAL" => "",
            "date_format(debitoRepresentante.DATA_DESCONTO_COMISSAO,'%d/%m/%Y') DATA_DESCONTO_COMISSAO" => "",
            "debitoRepresentante.CIDADE" => "",
            "debitoRepresentante.TIPOLICENCA" => "",
            "debitoRepresentante.QUANTIDADELICENCAS" => "",
            "debitoRepresentante.TIPODEBITO" => "",
        ], $tabela,
            "INNER JOIN unidade u ON u.codigo = debitoRepresentante.CODI_REPRESENTANTE
		INNER JOIN REF_REPRESENTANTE ref on ref.CODI = debitoRepresentante.CODI_REFERENCIA",
            $where, $and, "debitoRepresentante.DATAEMISSAO, debitoRepresentante.CODI DESC", $limit);
    }
}