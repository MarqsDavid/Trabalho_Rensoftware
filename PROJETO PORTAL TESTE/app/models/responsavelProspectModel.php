<?php

class responsavelProspectModel extends Model
{

    public $_tabela = "responsavelProspect";

    public function consultaResponsavelProspect($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

    public function consultaResponsavelProspectExistente($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

    public function consultaResponsavelProspectPedido($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(

            $top,

            array(

                "cidade.codigo AS codigoCidadeResponsavel" => "",
                "cidade.nome AS nomeCidadeResponsavel" => "",

                "uf.codigo   AS   codUfResponsavel" => "",
                "uf.sigla    AS   ufResponsavel" => "",
            ),

            $tabela,
            "INNER JOIN prospect ON prospect.codigo_responsavel = responsavelProspect.codigo
        	 INNER JOIN cidade   ON cidade.codigo = responsavelProspect.codigo_cidade
             INNER JOIN uf       ON uf.codigo     = cidade.codigo_uf",
            $where, $and, $limit, $orderby

        );

    }

    public function selecionarResponsavelProspectCriarRespCliente($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function criarResponsavelParaClienteDeProspect($where)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
