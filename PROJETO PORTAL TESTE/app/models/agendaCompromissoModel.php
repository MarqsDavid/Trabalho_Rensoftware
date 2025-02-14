<?php

class agendaCompromissoModel extends Model
{
    public $_tabela = "agendaCompromisso";

    public function consultaAgendaCompromisso($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "agendaCompromisso.codigo" => "",
                "agendaCompromisso.data_cad" => "",
                "agendaCompromisso.data_alt" => "",
                "agendaCompromisso.titulo" => "",
                "agendaCompromisso.descricao" => "",
                "agendaCompromisso.data_prevista" => "",
                "agendaCompromisso.hora_prevista" => "",
                "agendaCompromisso.data_conclusao" => "",
                "agendaCompromisso.status" => "",

                "funcionario.nome AS nomeFuncionario" => ""
            ),
            $tabela,
            "INNER JOIN usuario    ON usuario.codigo     = agendaCompromisso.codigo_usuario 
            INNER JOIN funcionario ON funcionario.codigo = usuario.codigo_funcionario",
            $where,
            $and,
            $limit,
            $orderby
        );
    }
}
