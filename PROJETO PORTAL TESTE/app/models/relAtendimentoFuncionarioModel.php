<?php

class relAtendimentoFuncionarioModel extends Model
{
    public $_tabela = "relAtendimentoFuncionario";

    public function consultaRelAtendimentoFuncionarioAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaAtendimentoRelFuncionario($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "atendimento.codigo" => "",
                "atendimento.data_cad" => "",
                "atendimento.protocolo" => "",
                "atendimento.data_inicio" => "",
                "atendimento.hora_inicio" => "",
                "atendimento.data_fim" => "",
                "atendimento.hora_fim" => "",
                "atendimento.codigo_grupo" => "",
                "atendimento.cod_pessoa_entidade_atend" => "",
                "atendimento.cod_pessoa_entidade_sol" => "",
                "atendimento.codigo_status" => "",
                "atendimento.prioridade" => "",
                "atendimento.statusSolucao" => "",
                "atendimento.status" => "",

                "pessoa.token_entidade AS tokenEntidade" => "",

                "departamento.codigo AS codigoDepartamento" => "",
                "departamento.nome AS nomeDepartamento" => "",

                "funcionario.codigo  AS codigoFuncionario" => "",
                "funcionario.nome  AS nomeFuncionario" => "",
                "funcionario.tipo_entidade  AS tipoEntidade" => "",

                "statusProspect.codigo     AS codigoStatus" => "",
                "statusProspect.descricao  AS descricaoStatus" => "",
                "statusProspect.cor        AS corStatus" => "",

                "grupoAtendimento.nome     AS nomeGrupoAtendimento" => ""
            ),
            $tabela,
            "INNER JOIN atendimento      ON atendimento.codigo      = relAtendimentoFuncionario.codigo_atendimento
        		 INNER JOIN pessoa           ON pessoa.codigo           = atendimento.cod_pessoa_entidade_sol
        		 LEFT  JOIN departamento     ON departamento.codigo     = atendimento.cod_departamento
        		 INNER JOIN funcionario      ON funcionario.codigo      = atendimento.cod_funcionario
        		 INNER JOIN statusProspect   ON statusProspect.codigo   = atendimento.codigo_status
                 LEFT  JOIN grupoAtendimento ON grupoAtendimento.codigo = atendimento.codigo_grupo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaAtendimentoGeral($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->readPaginate(
            $top,
            array(
                "atendimento.codigo" => "",
                "atendimento.data_cad" => "",
                "atendimento.protocolo" => "",
                "atendimento.data_inicio" => "",
                "atendimento.hora_inicio" => "",
                "atendimento.data_fim" => "",
                "atendimento.hora_fim" => "",
                "atendimento.cod_pessoa_entidade_atend" => "",
                "atendimento.cod_canal_atendimento" => "",
                "atendimento.cod_pessoa_entidade_sol" => "",
                "atendimento.codigo_status" => "",
                "atendimento.nome_pessoa_sol as funcionarioSolicitante" => "",
                "atendimento.fone_pessoa_sol" => "",
                "atendimento.prioridade" => "",
                "atendimento.statusSolucao" => "",
                "atendimento.status" => "",
                "atendimento.observacao obsAtendimento" => "",
                "atendimento.data_previsao_inicio" => "",

                "pessoa.token_entidade AS tokenEntidade" => "",

                "departamento.codigo AS codigoDepartamento" => "",
                "departamento.nome AS nomeDepartamento" => "",

                "funcionario.codigo  AS codigoFuncionario" => "",
                "funcionario.nome  AS nomeFuncionario" => "",
                "funcionario.tipo_entidade  AS tipoEntidade" => "",

                "funcionarioAbertura.codigo  AS codigoFuncionarioAbertura" => "",
                "funcionarioAbertura.nome  AS nomeFuncionarioAbertura" => "",

                "statusProspect.descricao  AS descricaoStatus" => "",
                "statusProspect.cor        AS corStatus" => "",

                "grupoAtendimento.nome     AS nomeGrupoAtendimento" => "",

                "tipoAtendimento.codigo   AS codigoTipoAtendimento" => "",
                "tipoAtendimento.nome     AS nomeTipoAtendimento" => "",

                "cliente.nome AS clienteSolicitante" => "",
                "unidade.nome AS revendaSolicitante" => ""
            ),
            $tabela,
            "
                INNER JOIN atendimento ON atendimento.codigo = relAtendimentoFuncionario.codigo_atendimento
                INNER JOIN pessoa ON pessoa.codigo = atendimento.cod_pessoa_entidade_sol
                INNER JOIN tipoAtendimento ON tipoAtendimento.codigo = atendimento.cod_tipo_atendimento
                INNER JOIN statusProspect ON statusProspect.codigo = atendimento.codigo_status
                LEFT JOIN departamento ON departamento.codigo = atendimento.cod_departamento
                LEFT JOIN funcionario ON (funcionario.codigo = atendimento.cod_funcionario)
                LEFT  JOIN grupoAtendimento ON grupoAtendimento.codigo = atendimento.codigo_grupo
                LEFT JOIN cliente ON cliente.token = pessoa.token_entidade
                LEFT JOIN unidade ON unidade.token = pessoa.token_entidade
                LEFT JOIN funcionario funcionarioAbertura ON funcionarioAbertura.codigo = atendimento.codigo_funcionario_abertura
            ",
            $where,
            "GROUP BY atendimento.codigo",
            $orderby,
            $limit
        );
    }

    public function consultaAtendimentoGeralFuncionarioNaoAtribuido($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->readPaginate(
            $top,
            array(
                "atendimento.codigo" => "",
                "atendimento.data_cad" => "",
                "atendimento.protocolo" => "",
                "atendimento.data_inicio" => "",
                "atendimento.hora_inicio" => "",
                "atendimento.data_fim" => "",
                "atendimento.hora_fim" => "",
                "atendimento.cod_pessoa_entidade_atend" => "",
                "atendimento.cod_canal_atendimento" => "",
                "atendimento.cod_pessoa_entidade_sol" => "",
                "atendimento.codigo_status" => "",
                "atendimento.nome_pessoa_sol as funcionarioSolicitante" => "",
                "atendimento.prioridade" => "",
                "atendimento.statusSolucao" => "",
                "atendimento.status" => "",

                "pessoa.token_entidade AS tokenEntidade" => "",

                "departamento.codigo AS codigoDepartamento" => "",
                "departamento.nome AS nomeDepartamento" => "",

                "funcionario.codigo  AS codigoFuncionario" => "",
                "funcionario.nome  AS nomeFuncionario" => "",
                "funcionario.tipo_entidade  AS tipoEntidade" => "",

                "statusProspect.descricao  AS descricaoStatus" => "",
                "statusProspect.cor        AS corStatus" => "",

                "grupoAtendimento.nome     AS nomeGrupoAtendimento" => "",

                "tipoAtendimento.nome     AS nomeTipoAtendimento" => "",

                "cliente.nome AS clienteSolicitante" => "",
                "unidade.nome AS revendaSolicitante" => "",
            ),
            $tabela,
            "INNER JOIN atendimento     ON atendimento.codigo      = relAtendimentoFuncionario.codigo_atendimento
                INNER JOIN pessoa           ON pessoa.codigo           = atendimento.cod_pessoa_entidade_sol
                INNER JOIN departamento     ON departamento.codigo     = atendimento.cod_departamento
                INNER JOIN funcionario      ON (funcionario.codigo     = atendimento.cod_funcionario and atendimento.cod_funcionario = -1)
                INNER JOIN statusProspect   ON statusProspect.codigo   = atendimento.codigo_status
                LEFT  JOIN grupoAtendimento ON grupoAtendimento.codigo = atendimento.codigo_grupo

                INNER JOIN tipoAtendimento  ON tipoAtendimento.codigo  = atendimento.cod_tipo_atendimento
                LEFT JOIN cliente           ON cliente.token                     = pessoa.token_entidade
                LEFT JOIN unidade           ON unidade.token                     = pessoa.token_entidade",
            $where,
            "group by atendimento.codigo",
            $orderby,
            $limit
        );
    }

    public function consultaRelAtendFunc($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "atendimento.codigo" => "",
                "funcionario.codigo  AS codigoFuncionario" => "",
                "funcionario.nome    AS nomeFuncionario" => ""
            ),
            $tabela,
            "INNER JOIN atendimento      ON atendimento.codigo      = relAtendimentoFuncionario.codigo_atendimento
        		 INNER JOIN funcionario      ON funcionario.codigo      = relAtendimentoFuncionario.codigo_funcionario
        		",
            $where,
            $and,
            $limit,
            $orderby
        );
    }    
}
