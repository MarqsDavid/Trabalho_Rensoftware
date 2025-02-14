<?php

class tipoServicosAdicionaisAtendimentoModel extends Model
{

    public $_tabela = "tipoServicosAdicionais";

    public function consultaTipoServicosAdicionais($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

    public function consultaTipoServicosAdicionaisMedidas($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, array("tipoServicosAdicionais.codigo AS codServico" => "",
                "tipoServicosAdicionais.descricao AS servico" => "",
                "tipoServicosAdicionais.valor" => "",
                "tipoServicosAdicionais.comissao" => "",
                "tipoServicosAdicionais.codigoUnidadeMedida" => "",

                "unidadeMedida.descricao AS medida" => ""
            )
            , $tabela,
            "INNER JOIN unidadeMedida on tipoServicosAdicionais.codigoUnidadeMedida = unidadeMedida.codigo"
            , $where, $and, $limit, $orderby);

    }
}