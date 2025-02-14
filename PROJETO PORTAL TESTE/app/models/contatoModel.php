<?php

class contatoModel extends Model
{

    public $_tabela = "contato";

    public function consultaContatoAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

    public function consultaContato($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(
            $top,

            array(
                "contato.codigo" => "",
                "contato.data_cad" => "",
                "contato.email" => "",
                "contato.aplicativo" => "",
                "contato.tipo_contato" => "",
                "contato.dados" => "",
                "contato.token" => "",
                "contato.status" => "",

                "atividadeContato.codigo AS codigoAtividade" => "",
                "atividadeContato.data_cad AS dataCadAtividade" => "",
                "atividadeContato.email_mod" => "",
                "atividadeContato.dados_mod" => "",
                "atividadeContato.tipo_atividade" => "",
                "atividadeContato.titulo" => "",
                "atividadeContato.descricao" => "",
                "atividadeContato.codigo_status" => "",
                "atividadeContato.status_visivil" => "",

                "statusProspect.cor" => ""
            ),

            $tabela,

            "INNER JOIN atividadeContato ON atividadeContato.codigo_contato = contato.codigo
           INNER JOIN statusProspect   ON statusProspect.codigo           = atividadeContato.codigo_status",

            $where,

            $and,

            $limit,

            $orderby
        );

    }

    public function consultaContatoFicha($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(
            $top,

            array(
                "contato.codigo" => "",
                "contato.data_cad" => "",
                "contato.nome" => "",
                "contato.email" => "",
                "contato.telefone" => "",
                "contato.aplicativo" => "",
                "contato.tipo_contato" => "",
                "contato.dados" => "",
                "contato.token" => "",
                "contato.status" => "",

                "statusProspect.cor" => "",

                "cidade.codigo AS codigoCidade" => "",
                "cidade.nome AS nomeCidade" => "",

                "uf.codigo AS codigoUf" => "",
                "uf.sigla" => ""
            ),

            $tabela,

            "INNER JOIN atividadeContato ON atividadeContato.codigo_contato = contato.codigo
           INNER JOIN statusProspect   ON statusProspect.codigo           = atividadeContato.codigo_status
           LEFT  JOIN cidade ON cidade.codigo = contato.codigo_cidade
           LEFT  JOIN uf ON uf.codigo = contato.codigo_estado",
            $where,

            $and,

            $limit,

            $orderby
        );

    }

    public function consultaContatoFicha2($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(
            $top,

            array(
                "contato.codigo" => "",
                "contato.data_cad" => "",
                "contato.nome" => "",
                "contato.email" => "",
                "contato.telefone" => "",
                "contato.aplicativo" => "",
                "contato.tipo_contato" => "",
                "contato.dados" => "",
                "contato.token" => "",
                "contato.status" => "",

                "cidade.codigo AS codigoCidade" => "",
                "cidade.nome AS nomeCidade" => "",

                "uf.codigo AS codigoUf" => "",
                "uf.sigla" => "",

                "atividadeContato.codigo AS codigoAtividade" => "",
                "atividadeContato.data_cad AS dataCadAtividade" => "",
                "atividadeContato.email_mod" => "",
                "atividadeContato.dados_mod" => "",
                "atividadeContato.tipo_atividade" => "",
                "atividadeContato.titulo" => "",
                "atividadeContato.descricao" => "",
                "atividadeContato.codigo_status" => "",
                "atividadeContato.status_visivil" => "",

                "statusProspect.cor" => "",

                "statusAtendimentoRevenda.codigo AS codigoSAR" => "",
                "statusAtendimentoRevenda.descricao AS descricaoSAR" => "",
                "statusAtendimentoRevenda.cor AS corSAR" => ""
            ),

            $tabela,

            "INNER JOIN atividadeContato ON atividadeContato.codigo_contato = contato.codigo
           INNER JOIN statusProspect   ON statusProspect.codigo           = atividadeContato.codigo_status
           LEFT  JOIN relStatusContatoRepresentante   ON relStatusContatoRepresentante.tokenContato = contato.token
           LEFT  JOIN statusAtendimentoRevenda   ON statusAtendimentoRevenda.codigo = relStatusContatoRepresentante.codigoStatusAtendimento
           LEFT  JOIN cidade ON cidade.codigo = contato.codigo_cidade
           LEFT  JOIN uf ON uf.codigo = contato.codigo_estado",

            $where,

            $and,

            $limit,

            $orderby
        );

    }
}



