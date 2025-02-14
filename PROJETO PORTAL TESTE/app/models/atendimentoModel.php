<?php

class atendimentoModel extends Model
{
    public $_tabela = "atendimento";

    public function consultaAtendimentoAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaAtendimento($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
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
                "atendimento.nome_pessoa_sol" => "",
                "atendimento.fone_pessoa_sol" => "",
                "atendimento.codigo_status" => "",
                "atendimento.prioridade" => "",
                "atendimento.status" => "",
                "atendimento.observacao obsAtendimento" => "",
                "atendimento.data_previsao_inicio" => "",

                "pessoa.token_entidade AS tokenEntidade" => "",

                "departamento.codigo AS codigoDepartamento" => "",
                "departamento.nome AS nomeDepartamento" => "",

                "funcionario.codigo AS codigoFuncionario" => "",
                "funcionario.nome AS nomeFuncionario" => "",
                "funcionario.tipo_entidade AS tipoEntidade" => "",

                "funcionarioAbertura.codigo AS codigoFuncionarioAbertura" => "",
                "funcionarioAbertura.nome AS nomeFuncionarioAbertura" => "",

                "statusProspect.descricao AS descricaoStatus" => "",
                "statusProspect.cor AS corStatus" => "",

                "tipoAtendimento.codigo AS codigoTipoAtendimento" => "",
                "tipoAtendimento.nome AS nomeTipoAtendimento" => "",

                "grupoAtendimento.codigo AS codigoGrupoAtendimento" => "",
                "grupoAtendimento.nome AS nomeGrupoAtendimento" => ""
            ),
            $tabela,
            "
                INNER JOIN pessoa ON pessoa.codigo = atendimento.cod_pessoa_entidade_sol
                INNER JOIN statusProspect ON statusProspect.codigo = atendimento.codigo_status
                INNER JOIN tipoAtendimento ON tipoAtendimento.codigo = atendimento.cod_tipo_atendimento
                LEFT JOIN departamento ON departamento.codigo = atendimento.cod_departamento
                LEFT JOIN funcionario ON funcionario.codigo = atendimento.cod_funcionario
                LEFT JOIN funcionario funcionarioAbertura ON funcionarioAbertura.codigo = atendimento.codigo_funcionario_abertura
                LEFT JOIN aplicativo ON aplicativo.codigo = atendimento.codigo_grupo
                LEFT JOIN grupoAtendimento ON grupoAtendimento.codigo = atendimento.codigo_grupo
            ",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaAtendimentoCliente($codPessoaSolicitanteH, $filtroH)
    {
        $where = "atendimento.cod_pessoa_entidade_sol = {$codPessoaSolicitanteH}";
        $groupBy = "GROUP BY atendimento.codigo";
        $orderBy = "atendimento.codigo DESC";
        $limit = null;

        if ($filtroH)
        {
            $arrayFiltro = json_decode($filtroH, true);
            $limit = ($arrayFiltro["limit"] != null ? "{$arrayFiltro['limit']}" : null);
            $where .= ($arrayFiltro['and'] != null ? " AND atendimento.codigo_grupo = {$arrayFiltro['and']}" : null);
        }

        $listaAtendimentoCliente = $this->consultaAtendimento(null, null, null, null, $where, $groupBy, $orderBy, $limit);
        $listaAtendimentoClienteR = [];

        foreach ($listaAtendimentoCliente as $keyAC => $valorAC)
        {
            if (empty($valorAC["codigo"]))
            {
                continue;
            }

            $pessoa = new pessoaModel();
            $entAtend = $pessoa->consultaInfoEmpresa("pessoa.codigo = {$valorAC["cod_pessoa_entidade_atend"]}");
            $dadosEntAtend = $pessoa->consultaPerfilEmpresa($entAtend[0]["token_entidade"]);

            array_push($listaAtendimentoClienteR, [
                "codigo" => $valorAC["codigo"],
                "data_cad" => $valorAC["data_cad"],
                "protocolo" => $valorAC["protocolo"],
                "data_inicio" => $valorAC["data_inicio"],
                "hora_inicio" => $valorAC["hora_inicio"],
                "data_fim" => $valorAC["data_fim"],
                "hora_fim" => $valorAC["hora_fim"],
                "codigo_grupo" => $valorAC["codigo_grupo"],
                "cod_pessoa_entidade_atend" => $valorAC["cod_pessoa_entidade_atend"],
                "cod_pessoa_entidade_sol" => $valorAC["cod_pessoa_entidade_sol"],
                "codigo_status" => $valorAC["codigo_status"],
                "prioridade" => $valorAC["prioridade"],
                "status" => $valorAC["status"],
                "tokenEntidade" => $valorAC["tokenEntidade"],
                "codigoDepartamento" => $valorAC["codigoDepartamento"],
                "nomeDepartamento" => $valorAC["nomeDepartamento"],
                "codigoFuncionario" => $valorAC["codigoFuncionario"],
                "nomeFuncionario" => $valorAC["nomeFuncionario"],
                "tipoEntidade" => $valorAC["tipoEntidade"],
                "descricaoStatus" => $valorAC["descricaoStatus"],
                "corStatus" => $valorAC["corStatus"],
                "nomeTipoAtendimento" => $valorAC["nomeTipoAtendimento"],
                "nomeGrupoAtendimento" => $valorAC["nomeGrupoAtendimento"],
                "codigoEntidadeAtend" => $dadosEntAtend[0]["codigo"],
                "nomeEntidadeAtend" => $dadosEntAtend[0]["nome"]
            ]);
        }

        return $listaAtendimentoClienteR;
    }

    public function consultaAtendimentoImprimir($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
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
                "atendimento.cod_tipo_atendimento" => "",
                "atendimento.cod_pessoa_entidade_atend" => "",
                "atendimento.cod_pessoa_entidade_sol" => "",
                "atendimento.cod_canal_atendimento" => "",
                "atendimento.nome_pessoa_sol" => "",
                "atendimento.codigo_status" => "",
                "atendimento.prioridade" => "",
                "atendimento.statusSolucao" => "",
                "atendimento.status" => "",

                "pessoa.token_entidade AS tokenEntidadeSolicitante" => "",

                "departamento.codigo AS codigoDepartamento" => "",
                "departamento.nome AS nomeDepartamento" => "",

                "funcionario.codigo  AS codigoFuncionario" => "",
                "funcionario.nome  AS nomeFuncionario" => "",
                "funcionario.tipo_entidade  AS tipoEntidade" => "",

                "statusProspect.descricao  AS descricaoStatus" => "",
                "statusProspect.cor        AS corStatus" => "",

                "tipoAtendimento.codigo   AS codigoTipoAtendimento" => "",
                "tipoAtendimento.nome     AS nomeTipoAtendimento" => "",

                "grupoAtendimento.nome     AS nomeGrupoAtendimento" => ""
            ),
            $tabela,
            "
                INNER JOIN pessoa           ON pessoa.codigo           = atendimento.cod_pessoa_entidade_sol
                LEFT JOIN departamento     ON departamento.codigo     = atendimento.cod_departamento
                INNER JOIN funcionario      ON funcionario.codigo      = atendimento.cod_funcionario
                INNER JOIN statusProspect   ON statusProspect.codigo   = atendimento.codigo_status
                INNER JOIN tipoAtendimento  ON tipoAtendimento.codigo   = atendimento.cod_tipo_atendimento
                LEFT  JOIN grupoAtendimento ON grupoAtendimento.codigo = atendimento.codigo_grupo
            ",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function atualizarParticipanteAtendimento($codigoAtendimento, $listaParticipante)
    {
        $relAtendimentoFuncionario = new relAtendimentoFuncionarioModel();
        $listaAtendimento = $this->consultaAtendimento(null, null, null, null, "atendimento.codigo = {$codigoAtendimento}", null, null, null);
        $codigoAtendenteAtual = $_SESSION['dataEntidade'][0]["codigoFuncionario"];

        if ($listaAtendimento[0]["codigo_status"] != 26)
        {
            $relAtendimentoFuncionario->delete("codigo_atendimento = {$codigoAtendimento} AND codigo_funcionario != {$codigoAtendenteAtual}");

            foreach ($listaParticipante as $item)
            {
                if ($item != $codigoAtendenteAtual)
                {
                    $dados = [
                        "data_cad" => date("Y-m-d H:i:s"), 
                        "codigo_atendimento" => $codigoAtendimento, 
                        "codigo_funcionario" => intval($item), 
                        "status" => 1
                    ];
                    $relAtendimentoFuncionario->insert(null, $dados);
                }
            }
        }
    }

    public function consultaAtendimentoGeralDashboard($where)
    {
        return $this->read(
            null,
            [
                "statusProspect.codigo AS codigoStatus" => "",
                "statusProspect.descricao AS descricaoStatus" => "",
                "statusProspect.cor AS corStatus" => "",

                "count(atendimento.codigo) total" => "",
            ],
            null,
            "INNER JOIN statusProspect ON statusProspect.codigo = atendimento.codigo_status",
            $where,
            "GROUP BY statusProspect.codigo",
            "total DESC",
            null
        );
    }

    public function consultaAtendimentoPeriodoRelatorio($where)
    {
        return $this->read(
            null,
            [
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
                "atendimento.nome_pessoa_sol" => "",
                "atendimento.codigo_status" => "",
                "atendimento.prioridade" => "",
                "atendimento.status" => "",
                "atendimento.observacao obsAtendimento" => "",
                "atendimento.data_previsao_inicio" => ""
            ],
            null,
            null,
            $where,
            null,
            "atendimento.data_inicio ASC",
            null
        );
    }
}