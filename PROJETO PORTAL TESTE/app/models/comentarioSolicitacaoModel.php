<?php

class comentarioSolicitacaoModel extends Model
{
    public $_tabela = "gp_comentarioSolicitacao";

    public function consultaComentarios($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                'gp_comentarioSolicitacao.codigo' => '',
                'gp_comentarioSolicitacao.comentario' => '',
                'gp_comentarioSolicitacao.privado' => '',
                'gp_comentarioSolicitacao.data_cadastro' => '',
                'funcionario.nome as funcionario' => ''
            ],
            $tabela,
            'inner join funcionario on funcionario.codigo = gp_comentarioSolicitacao.id_funcionario',
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function enviarEmailParticipantes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "gp_s.data_cadastro" => "",
                "gp_s.codigo" => "",
                "f.email" => "",
                "gp_comentarioSolicitacao.comentario" => "",
                "f2.nome as comentador" => "",

            ],
            $tabela,
            "join gp_solicitacao gp_s on gp_s.codigo = gp_comentarioSolicitacao.id_solicitacao
         join gp_participanteSolicitacao gp_p on gp_p.id_solicitacao = gp_s.codigo
         join funcionario f on f.codigo = gp_p.id_pessoa  and tipo = 6
         join funcionario f2 on f2.codigo = gp_comentarioSolicitacao.id_funcionario",
            $where,
            $and,
            $limit,
            $orderby
        );
    }
}
