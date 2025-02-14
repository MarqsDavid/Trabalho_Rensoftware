<?php

class acompanhamentoTarefaModel extends Model
{
    public $_tabela = "gp_comentarioTarefa";

    public function listaParticipantesDeTarefasComComentarios($where)
    {
        $join = "
            INNER JOIN gp_tarefaGestaoProjeto ON gp_tarefaGestaoProjeto.codigo = gp_comentarioTarefa.id_tarefa
            INNER JOIN funcionario ON funcionario.codigo = gp_comentarioTarefa.id_funcionario
        ";
        $colunas = [
            "funcionario.codigo" => "",
            "funcionario.nome" => ""
        ];
        $orderby = "funcionario.nome ASC";
        $and = "GROUP BY funcionario.codigo";
        return $this->read(null, $colunas, null, $join, $where, $and, $orderby, null);
    }

    public function listaUltimasTarefas($where)
    {
        $tabela = "gp_tarefaGestaoProjeto";
        $join = "INNER JOIN gp_participanteTarefa ON gp_participanteTarefa.id_tarefa = gp_tarefaGestaoProjeto.codigo AND gp_participanteTarefa.id_funcionario_responsavel > 0";
        $colunas = [
            "gp_tarefaGestaoProjeto.codigo" => "",
            "gp_tarefaGestaoProjeto.titulo" => "",
            "gp_tarefaGestaoProjeto.id_status_tarefa" => "",
            "gp_participanteTarefa.id_funcionario_responsavel AS responsavel" => "",
            "(SELECT comentario FROM gp_comentarioTarefa WHERE gp_comentarioTarefa.id_tarefa = gp_tarefaGestaoProjeto.codigo ORDER BY gp_comentarioTarefa.codigo DESC LIMIT 1) AS comentario" => ""
        ];
        $orderby = "responsavel ASC, gp_tarefaGestaoProjeto.codigo DESC";
        $and = "GROUP BY gp_tarefaGestaoProjeto.codigo, gp_participanteTarefa.codigo";
        $listaDB = $this->read(null, $colunas, $tabela, $join, $where, $and, $orderby);
        $lista = [];
        
        if (!empty($listaDB)) $this->montaArrayDadosRelacionadosFuncionario($listaDB, $lista);

        return $lista;
    }

    public function listaComentarioTarefa($codigoTarefa)
    {
        $join = "INNER JOIN funcionario ON funcionario.codigo = gp_comentarioTarefa.id_funcionario";
        $colunas = [
            "gp_comentarioTarefa.*" => "",
            "funcionario.codigo funcionario_codigo" => "",
            "funcionario.nome funcionario_nome" => ""
        ];
        $orderby = "gp_comentarioTarefa.data_cadastro DESC";
        return $this->read(null, $colunas, null, $join, "id_tarefa = {$codigoTarefa}", null, $orderby);
    }

    public function updateParticipanteTarefaResponsavel($codigo, $codigoTarefa, $idResponsavel) {
        $where = "id_tarefa = {$codigoTarefa} AND id_funcionario = {$codigo}";

        try {
            $this->update("gp_participanteTarefa", ["id_funcionario_responsavel" => $idResponsavel], $where);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function listaFuncionarioResponsavelTarefa() {
        $colunas = [
            "funcionario.codigo AS funcionario_codigo" => "",
            "funcionario.nome AS funcionario_nome" => ""
        ];
        $join = "INNER JOIN funcionario ON gp_participanteTarefa.id_funcionario_responsavel = funcionario.codigo";
        $where = "gp_participanteTarefa.codigo > 0 AND gp_participanteTarefa.id_funcionario_responsavel > 0";
        $orderby = "funcionario.nome ASC";
        return $this->read(null, $colunas, "gp_participanteTarefa", $join, $where, $groupBy, $orderby);
    }

    private function montaArrayDadosRelacionadosFuncionario(array $listaDB, array &$lista) {
        $listaResponsavelTarefa = $this->listaFuncionarioResponsavelTarefa();
        $listaResponsaveisFiltrados = [];

        foreach ($listaResponsavelTarefa as $responsavel) {
            if (in_array($responsavel["funcionario_codigo"], $listaResponsaveisFiltrados)) continue;

            $listaAtividades = array_filter($listaDB, function ($item) use ($responsavel) {
                return $item["responsavel"] === $responsavel["funcionario_codigo"];
            });
            $novoItem = ["responsavel" => $responsavel, "atividades" => $listaAtividades];

            if (!empty($listaAtividades)) array_push($lista, $novoItem);

            array_push($listaResponsaveisFiltrados, $responsavel["funcionario_codigo"]);
        }
    }
}
