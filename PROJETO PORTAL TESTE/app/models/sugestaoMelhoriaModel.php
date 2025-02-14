<?php

class sugestaoMelhoriaModel extends Model
{

    public $_tabela = "sugestaoCompromisso";

    public function lista($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function listaParticipante($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top,
            ['sugestaoCompromisso.codigo' => '',
                'sugestaoCompromisso.rancking' => '',
                'participanteSugestaoCompromisso.cod_funcionario as votante' => ''],

            $tabela,
            'left join participanteSugestaoCompromisso on sugestaoCompromisso.codigo = participanteSugestaoCompromisso.cod_sugestao'
            , $where, $and, $limit, $orderby);
    }

    public function consultaSugestao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->ReadPaginate($top,
            ['sugestaoCompromisso.codigo' => '',
                'sugestaoCompromisso.data_cad' => '',
                'sugestaoCompromisso.titulo' => '',
                'sugestaoCompromisso.conteudo' => '',
                'sugestaoCompromisso.rancking' => '',
                'sugestaoCompromisso.cod_funcionario' => '',
                'sugestaoCompromisso.cod_aplicativo' => '',
                'sugestaoCompromisso.status' => '',

                'funcionario.nome as nomeFuncionario' => '',

                'aplicativo.nome as nomeAplicativo' => ''
            ]
            , $tabela,
            'inner join funcionario on funcionario.codigo = sugestaoCompromisso.cod_funcionario
                       inner join aplicativo on aplicativo.codigo = sugestaoCompromisso.cod_aplicativo'
            , $where, $and, $limit, $orderby);

    }
}