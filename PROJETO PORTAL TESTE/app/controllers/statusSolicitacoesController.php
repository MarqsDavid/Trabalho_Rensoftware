<?php

class statusSolicitacoes extends Controller {

  public function index_action(){

    $filtroSolicitacao = $this->getQueryStrinParametro($_SERVER['REQUEST_URI'])['filtroSolicitacao'];

    //codigo do funcionario logado
    $userCodigo = $this->auth->userData('codigo_funcionario');

    $wherePadrao = 'usuario.codigo_funcionario ='. $userCodigo .' AND unidade.codigo != 1';

    if(!empty($filtroSolicitacao)){

      $wherePadrao .= " AND (gp_solicitacao.codigo = '{$filtroSolicitacao['nome']}' OR gp_solicitacao.nome LIKE '%{$filtroSolicitacao['nome']}%')";
    
    }
    if(!empty($filtroSolicitacao['status'])){

      $wherePadrao .= " AND gp_solicitacao.id_status_solicitacao = '{$filtroSolicitacao['status']}'";
    
    }
        $solicitacao = new statusSolicitacoesModel();
        $listaSolicitacao = $solicitacao->listaSolicitacaoUser(null, null, null, null, $wherePadrao, null, null, 25);
        $dados['solicitacoes'] = $listaSolicitacao;
    
    $this->view('statusSolicitacoes/index', $dados);
  }



  public function editar()
    {
        $dados['tipoUsuario'] = $_SESSION['userData']['tipo_usuario'];

        $codigoSolicitacao = $this->descriptografaParametro($this->getParam('id'));
        $solicitacao = new statusSolicitacoesModel();
        $listaSolicitacao = $solicitacao->dadosEditar(null, null, null, null, "gp_solicitacao.codigo = {$codigoSolicitacao}", null, null, null);

        $dados['solicitacao'] = $listaSolicitacao[0];

        $textoVinculado = new textoVinculadoModel();
        $texto = $textoVinculado->lista(null, null, null, null, 'codigo =' . $listaSolicitacao[0]['id_texto_vinculado'], null, null, null, null, null);
        $dados['conteudo'] = $texto;

        $participantes = new participanteSolicitacaoModel();
        $listaParticipante = $participantes->listaParticipantes(null, null, null, null, 'gp_participanteSolicitacao.id_solicitacao =' . $codigoSolicitacao, null, null, null);
        $dados['participantes'] = $listaParticipante;

        $comentarios = new comentarioSolicitacaoModel();
        $listaComentarios = $comentarios->consultaComentarios(null, null, null, null, 'gp_comentarioSolicitacao.id_solicitacao =' . $codigoSolicitacao, null, 'codigo desc', null);
        $dados['comentarios'] = $listaComentarios;

        $colunas = [
            "gp_anexoSolicitacao.*" => "",
            "funcionario.codigo as funcionarioCodigo" => "",
            "funcionario.nome as funcionarioNome" => "",
        ];
        $join = "LEFT JOIN funcionario ON funcionario.codigo = gp_anexoSolicitacao.id_funcionario";
        $anexos = new anexoSolicitacaoModel();
        $listaAnexos = $anexos->lista(null, $colunas, null, $join, 'gp_anexoSolicitacao.id_solicitacao =' . $codigoSolicitacao, null, 'gp_anexoSolicitacao.codigo desc', null);
        $dados['anexos'] = $listaAnexos;

        $projeto = new projetoModel();
        $listaProjeto = $projeto->lista(null, null, null, null, null, null, null, null);
        $dados['projetos'] = $listaProjeto;
        $this->view('statusSolicitacoes/editar', $dados);
    }

}


