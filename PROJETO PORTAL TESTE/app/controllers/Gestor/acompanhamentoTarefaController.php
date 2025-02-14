<?php

class acompanhamentoTarefa extends Controller
{
    public function index_action()
    {
        $filtros = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $this->filtroPadrao($filtros);
        $where = $this->filtros($filtros); 
       
        $acompanhamentoTarefaModel = new acompanhamentoTarefaModel();
        $dados['tarefas'] = $acompanhamentoTarefaModel->listaUltimasTarefas($where);

        $this->view('Gestor/gestaoProjeto/acompanhamentoTarefa/lista', $dados);
    }

    public function listaTotalAtividadesPorStatus()
    {
        $filtros = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = $this->filtros($filtros); 
        
        $tarefaModel = new tarefaModel();
        $lista = $tarefaModel->listaTotalTarefaPorStatus($where);

        header("Content-Type: application/json");
        echo json_encode($lista);
    }

    public function consultaComentarioPeloIdTarefa() {
        $acompanhamentoTarefaModel = new acompanhamentoTarefaModel();
        $lista = $acompanhamentoTarefaModel->listaComentarioTarefa($_POST["codigoParametro"]);

        header("Content-Type: application/json");
        echo json_encode($lista);
    }

    private function filtroPadrao(array &$filtros) 
    {
        if (empty($filtros["status"])) $filtros["status"] = 2;
    }

    private function filtros(array $filtros) 
    {
        $where = "gp_tarefaGestaoProjeto.codigo > 0";

        if (!empty($filtros["status"])) {
            $where .= " AND gp_tarefaGestaoProjeto.id_status_tarefa = {$filtros['status']}";
        }

        if (!empty($filtros["filtro"])) {
            $conversor = new conversaoHelper();
            $strFiltro = $filtros['filtro'];
            $intFiltro = $conversor->soNumero($strFiltro);

            if ($intFiltro && strlen($intFiltro) == strlen($strFiltro)) $where .= " AND (gp_tarefaGestaoProjeto.codigo = {$intFiltro} OR gp_tarefaGestaoProjeto.id_solicitacao = {$intFiltro})";    
            else $where .= " AND gp_tarefaGestaoProjeto.titulo LIKE '%{$strFiltro}%'";
        }

        return $where;
    }
}
