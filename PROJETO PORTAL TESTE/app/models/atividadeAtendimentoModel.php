<?php

class atividadeAtendimentoModel extends Model
{

    public $_tabela = "atividadeAtendimento";

    public function consultaAtividadeAtendimentoAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

    public function consultaAtividadeAtendimento($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(
            $top,
            array(
                "atividadeAtendimento.codigo" => "",
                "atividadeAtendimento.data_cad" => "",
                "atividadeAtendimento.data_alt" => "",
                "atividadeAtendimento.codigo_pessoa_empresa" => "",
                "atividadeAtendimento.codigo_atendimento" => "",
                "atividadeAtendimento.codigo_funcionario" => "",
                "atividadeAtendimento.codigo_departamento" => "",
                "atividadeAtendimento.titulo" => "",
                "atividadeAtendimento.descricao" => "",
                "atividadeAtendimento.codigo_status" => "",
                "atividadeAtendimento.data_prevista" => "",
                "atividadeAtendimento.hora_prevista" => "",
                "atividadeAtendimento.tipo_evento" => "",
                "atividadeAtendimento.visibilidade" => "",
                "atividadeAtendimento.token" => "",
                "atividadeAtendimento.status" => "",

                "statusProspect.descricao  AS descricaoStatus" => "",
                "statusProspect.cor        AS corStatus" => "",

                "departamento.nome         AS nomeDepartamento" => "",

                "funcionario.nome          AS nomeFuncionario" => "",
                "funcionario.tipo_entidade  AS tipoEntidadeFuncionario" => ""
            ),
            $tabela,
            "INNER JOIN statusProspect ON statusProspect.codigo = atividadeAtendimento.codigo_status
      	 LEFT  JOIN departamento   ON departamento.codigo   = atividadeAtendimento.codigo_departamento
      	 INNER JOIN funcionario    ON funcionario.codigo    = atividadeAtendimento.codigo_funcionario",
            $where,
            $and,
            $limit,
            $orderby
        );

    }

}



