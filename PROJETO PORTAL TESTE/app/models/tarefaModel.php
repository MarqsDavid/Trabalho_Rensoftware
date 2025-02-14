<?php

class tarefaModel extends Model
{
    public $_tabela = "gp_tarefaGestaoProjeto";

    public function listaTarefa($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit, $registroPorPagina, $paginaAtual, $total)
    {
        return $this->readPaginate($top,
            [
                "gp_release.codigo as releaseCodigo" => "",
                "gp_release.nome as nomeRelease" => "",
                
                "gp_tarefaGestaoProjeto.codigo" => "",
                "gp_tarefaGestaoProjeto.titulo" => "",
                "date(gp_tarefaGestaoProjeto.data_cadastro) as data_cadastro" => "",
                "gp_tarefaGestaoProjeto.publico" => "",
                "gp_tarefaGestaoProjeto.tempoEmAndamento" => "",
                "gp_tarefaGestaoProjeto.peso" => "",
                "gp_tarefaGestaoProjeto.id_participanteConcluiu " => "",

                "gp_statusTarefa.codigo as codigoStatus" => "",
                "gp_statusTarefa.nome as status" => "",

                "gp_solicitacao.codigo as codigoSolicitacao" => "",

                "gp_prioridade.nome as prioridade" => "",

                "(select GROUP_CONCAT(funcionario.nome SEPARATOR '; ') from gp_participanteTarefa inner join funcionario on funcionario.codigo = gp_participanteTarefa.id_funcionario where gp_participanteTarefa.id_tarefa = gp_tarefaGestaoProjeto.codigo) as participantes" => ""
            ],
            "gp_release",
            '
                left join gp_tarefaGestaoProjeto on gp_tarefaGestaoProjeto.id_release = gp_release.codigo         
                left join gp_statusTarefa on gp_tarefaGestaoProjeto.id_status_tarefa = gp_statusTarefa.codigo
                left join gp_solicitacao on gp_tarefaGestaoProjeto.id_solicitacao = gp_solicitacao.codigo
                left join gp_prioridade on gp_tarefaGestaoProjeto.id_prioridade = gp_prioridade.codigo
                left join funcionario func on func.codigo = gp_tarefaGestaoProjeto.id_participanteConcluiu
            ',
            $where, $and, $orderby, $limit, $registroPorPagina, $paginaAtual, $total);
    }

    public function dadosEditar($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read($top,
            [
                "gp_tarefaGestaoProjeto.codigo codigo" => "",
                "gp_tarefaGestaoProjeto.titulo titulo" => "",
                "gp_tarefaGestaoProjeto.id_prioridade id_prioridade" => "",
                "gp_tarefaGestaoProjeto.id_status_tarefa id_status_tarefa" => "",

                "gp_tarefaGestaoProjeto.id_solicitacao id_solicitacao" => "",
                "gp_tarefaGestaoProjeto.inicio_previsto inicio_previsto" => "",
                "gp_tarefaGestaoProjeto.fim_previsto fim_previsto" => "",
                "gp_tarefaGestaoProjeto.inicio_real inicio_real" => "",
                "gp_tarefaGestaoProjeto.fim_real fim_real" => "",
                "gp_tarefaGestaoProjeto.peso peso" => "",
                "gp_tarefaGestaoProjeto.percentualAndamento percentualAndamento" => "",
                "gp_tarefaGestaoProjeto.publico publico" => "",
                "gp_tarefaGestaoProjeto.data_cadastro data_cadastro" => "",
                "gp_tarefaGestaoProjeto.tempoEmAndamento tempoEmAndamento" => "",

                "gp_tarefaGestaoProjeto.id_projeto id_projeto" => "",

                "func.nome as funcionarioConcluiu" => "",
                "func.codigo as funcionarioConcluiuCodigo" => "",

                "gp_tarefaGestaoProjeto.id_texto_vinculado id_texto_vinculado" => "",
                "gp_tarefaGestaoProjeto.testeConcluido testeConcluido" => "",
            ]
            , $tabela,
            "left join funcionario func on func.codigo = gp_tarefaGestaoProjeto.id_participanteConcluiu"
            , $where, $and, $orderby, $limit);
    }

    public function minhasTarefasUsuario($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->readPaginate(
            $top,
            [
                "DISTINCT gp_statusTarefa.codigo as codigoStatus" => "",
                "gp_statusTarefa.nome as status" => "",
                "gp_tarefaGestaoProjeto.codigo as codigo" => "",
                "gp_solicitacao.codigo as codigoSolicitacao" => "",
                "gp_tarefaGestaoProjeto.titulo" => "",
                "date(gp_tarefaGestaoProjeto.data_cadastro) as data_cadastro" => "",
                "date(gp_tarefaGestaoProjeto.fim_real) as fim_real" => "",
                "gp_tarefaGestaoProjeto.publico" => "",
                "gp_tarefaGestaoProjeto.tempoEmAndamento" => "",
                "gp_tarefaGestaoProjeto.peso" => "",
                "gp_tarefaGestaoProjeto.testeConcluido" => "",
                "gp_prioridade.nome as prioridade" => "",

                "gp_r.codigo as codigoRelease" => "",
                "gp_r.nome as nomeRelease" => "",
                "func.nome as funcionarioConcluiu" => "",
                "func.codigo as funcionarioConcluiuCodigo" => "",

                "projeto.nome as nomeProjeto" => "",

                "(select GROUP_CONCAT(funcionario.nome SEPARATOR '; ') from gp_participanteTarefa inner join funcionario on funcionario.codigo = gp_participanteTarefa.id_funcionario where gp_participanteTarefa.id_tarefa = gp_tarefaGestaoProjeto.codigo) as participantes" => "",
            ],
            $tabela,
            "
                INNER JOIN gp_participanteTarefa on gp_participanteTarefa.id_tarefa = gp_tarefaGestaoProjeto.codigo
                INNER JOIN gp_release gp_r on gp_r.codigo = gp_tarefaGestaoProjeto.id_release
                LEFT JOIN  gp_statusTarefa on gp_tarefaGestaoProjeto.id_status_tarefa = gp_statusTarefa.codigo
                LEFT JOIN  gp_solicitacao on gp_tarefaGestaoProjeto.id_solicitacao = gp_solicitacao.codigo
                LEFT JOIN  gp_prioridade on gp_tarefaGestaoProjeto.id_prioridade = gp_prioridade.codigo
                LEFT JOIN  funcionario func on func.codigo = gp_tarefaGestaoProjeto.id_participanteConcluiu
                LEFT JOIN  gp_projeto projeto on projeto.codigo = gp_tarefaGestaoProjeto.id_projeto
            ",
            $where,
            "GROUP BY gp_tarefaGestaoProjeto.id_solicitacao",
            "gp_solicitacao.codigo DESC", // DATE(gp_tarefaGestaoProjeto.fim_real) DESC
            30
        );
    }

    public function verificaSejaExiste($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

    public function selecionarTarefaParaMultiplaAtualizacao($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

    public function listaTotalTarefaPorStatus($where)
    {
        $listaStatus = [
            "1" => "Aguardando",
            "2" => "Em andamento",
            "3" => "Concluída",
            "4" => "Cancelada",
            "5" => "Pausada"
        ];
        $colunas = [
            "gp_tarefaGestaoProjeto.id_status_tarefa AS codigo" => "",
            "count(1) AS total" => ""
        ];
        $and = "GROUP BY gp_tarefaGestaoProjeto.id_status_tarefa";
        $orderby = "gp_tarefaGestaoProjeto.id_status_tarefa ASC";
        $join = "INNER JOIN gp_participanteTarefa ON gp_participanteTarefa.id_tarefa = gp_tarefaGestaoProjeto.codigo AND gp_participanteTarefa.id_funcionario_responsavel > 0";
        $lista = $this->read(null, $colunas, null, $join, $where, $and, $orderby, null); 

        if (!empty($lista)) {
            $lista = array_map(function ($item) use ($listaStatus) {
                $item["titulo"] = $listaStatus[$item["codigo"]];
                return $item;
            }, $lista);
        }

        return $lista;      
    }
}