<?php

class relAtividadeAtendAnexoModel extends Model
{

    public $_tabela = "relAtividadeAtendAnexo";

    public function consultaRelAtividadeAtendAnexoAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

    public function consultaRelAtividadeAtendAnexo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(
            $top,
            array(
                "relAtividadeAtendAnexo.codigo" => "",
                "relAtividadeAtendAnexo.codigo_atividade_atendimento" => "",

                "atividadeAtendimento.codigo AS codigoAtividadeAtend" => "",
                "atividadeAtendimento.token  AS tokenAtividadeAtend" => "",

                "anexoAtendimento.token      AS tokenAnexoAtend" => "",
                "anexoAtendimento.nome       AS nomeAnexoAtend" => "",
                "anexoAtendimento.arquivo    AS arquivoAnexoAtend" => "",
                "anexoAtendimento.tamanho" => ""
            ),
            $tabela,
            "INNER JOIN atividadeAtendimento ON atividadeAtendimento.codigo = relAtividadeAtendAnexo.codigo_atividade_atendimento
        	 INNER JOIN anexoAtendimento     ON anexoAtendimento.codigo     = relAtividadeAtendAnexo.codigo_anexo_atendimento
        	 INNER JOIN atendimento          ON atendimento.codigo          = atividadeAtendimento.codigo_atendimento",
            $where,
            $and,
            $limit,
            $orderby
        );

    }


}