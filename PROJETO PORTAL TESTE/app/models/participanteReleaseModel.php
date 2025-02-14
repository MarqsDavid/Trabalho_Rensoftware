<?php

class participanteReleaseModel extends Model
{

    public $_tabela = "gp_participanteRelease";

    public function listaParticipantes($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        $funcionario = $this->read($top,
            [
                'gp_participanteRelease.codigo as codigoParticipacao' => '',
                'funcionario.nome as nomeFuncionario' => ''
            ]
            , $tabela,
            'inner join funcionario on funcionario.codigo = gp_participanteRelease.id_funcionario'
            , $where, $and, $orderby, $limit);


        return $funcionario;
    }

}