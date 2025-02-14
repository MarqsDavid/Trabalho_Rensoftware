<?php

class tipoAtendimentoModel extends Model
{
    public $_tabela = "tipoAtendimento";

    public function consultaTipoAtendimento($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaTipoAtendimentoPorDepartamento($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                'tipoAtendimento.codigo' => '', 
                'tipoAtendimento.nome' => ''
            ],
            $tabela,
            'inner join relAtendDept on relAtendDept.cod_tipo_atendimento = tipoAtendimento.codigo',
            $where, 
            $and, 
            $limit, 
            $orderby
        );
    }

    public function consultaTotalizadorTipoAtendimentoPeriodo($where)
    {
        return $this->read(
            null,
            [
                "tipoAtendimento.codigo " => "",
                "tipoAtendimento.nome" => "",
                "count(tipoAtendimento.codigo) total" => ""
            ],
            null,
            "INNER JOIN atendimento ON atendimento.cod_tipo_atendimento = tipoAtendimento.codigo",
            $where, 
            "GROUP BY tipoAtendimento.codigo", 
            "total DESC",
            null
        );
    }
}