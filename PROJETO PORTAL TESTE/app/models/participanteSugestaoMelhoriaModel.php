<?php

class participanteSugestaoMelhoriaModel extends Model
{

    public $_tabela = "participanteSugestaoCompromisso";

    public function consultaParticipante($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

    public function participanteConcorda($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->ReadPaginate($top,
            ['participanteSugestaoCompromisso.codigo' => '',
                'participanteSugestaoCompromisso.data_cad' => '',

                'funcionario.nome' => '',
                'funcionario.imagem' => ''
            ],
            $tabela,
            'inner join funcionario on participanteSugestaoCompromisso.cod_funcionario = funcionario.codigo'
            , $where, $and, $limit, $orderby);

    }
}