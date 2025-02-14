<?php

class participanteTarefaModel extends Model
{

    public $_tabela = "gp_participanteTarefa";

    public function listaParticipantes($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        $funcionario = $this->read($top,
            [
                'gp_participanteTarefa.codigo as codigoParticipacao' => '',
                'gp_participanteTarefa.id_funcionario_responsavel' => '',
                'funcionario.nome as nomeFuncionario' => '',
                'funcionario.codigo as codigoParticipante' => '',
            ]
            , $tabela,
            'inner join funcionario on funcionario.codigo = gp_participanteTarefa.id_funcionario'
            , $where, $and, $orderby, $limit);


        return $funcionario;
    }

    public function listaParticipantesPopulaFiltro($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        $funcionario = $this->read($top,
            [
                'distinct funcionario.codigo as codigoParticipante' => '',
                'funcionario.nome as nomeParticipante' => ''
            ]
            , $tabela,
            'inner join funcionario on funcionario.codigo = gp_participanteTarefa.id_funcionario'
            , $where, $and, $orderby, $limit);


        return $funcionario;
    }

}