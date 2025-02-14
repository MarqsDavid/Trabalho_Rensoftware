<?php

class releases extends Controller
{

    public function index_Action()
    {
        $where = "gp_release.codigo > 0 AND gp_release.ativo != 2";
        $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);

        // $where = "1"; 

        if (!$filtro) {
            $where = "gp_release.id_status_release = 3";
        } else {
            if (!empty($filtro["filtro"])) {
                $filtro["filtro"] = trim($filtro["filtro"]);
                $convesor = new conversaoHelper();
                $codigo = $convesor->soNumero($filtro["filtro"]);
        
                if (!empty($codigo) && strlen($codigo) <= 3) {
                    $where .= " AND gp_release.codigo = {$codigo}";
                } else {
                    $where .= " AND  gp_release.nome LIKE '%" . addslashes($filtro['filtro']) . "%'";
                }
            }
        
            if ($filtro['status'] != '-1') {
                $where .= " AND gp_release.ativo != 2 AND gp_release.id_status_release = " . intval($filtro['status']);
            }
        
            if (!empty($filtro['de'])) {
                $de = $this->converteData->ConvDate($filtro['de']);
                $where .= " AND date(gp_release.data_cadastro) >= '{$de}'";
            }
        
            if (!empty($filtro['ate'])) {
                $ate = $this->converteData->ConvDate($filtro['ate']);
                $where .= " AND date(gp_release.data_cadastro) <= '{$ate}'";
            }
        }
        

        $release = new releaseModel();
        $dados['getRelease'] = $release->getRelease(null, null, null, null, $where, null, null, 25);

        $this->view('Gestor/gestaoProjeto/release/lista', $dados);
    }

    public function novo()
    {
        $this->view('Gestor/gestaoProjeto/release/novo');
    }

    public function gravar()
    {
        $gestorSession = new GestorSession();

        if (! $this->VerificaActionGestor(50)) {
            echo $gestorSession->toastErro("Atenção", "Você não tem permissão para ação", 4000)->toastShow();
            exit();
        }

        if (empty($_POST["nome"])) {
            echo $gestorSession->toastErro("Alerta", "Falha o campo nome está vazio", 4000)->toastShow();
            exit();
        } else if (empty($_POST["conteudo"])) {
            echo $gestorSession->toastErro("Alerta", "Falha o campo conteúdo está vazio", 4000)->toastShow();
            exit();
        }

        $codigoPessoaEntidadeAtual = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $codigoRelease = $this->codigoMax('gp_release') + 1;
        $codigoTexto = $this->codigoMax('gp_textoVinculado') + 1;

        // consulta configuracoes para saber quais funcionarios serao vinculados automaticamente no projeto
        $configuracao = new configuracaoGestaoProjetoModel();
        $listaConfiguracao = $configuracao->lista(null, null, null, null, 'codigo_tipo in (3,6) and id_entidade = ' . $codigoPessoaEntidadeAtual, null, null, null);
        $statusPadrao = 1;
        $funcionariosPadroes = [];

        foreach ($listaConfiguracao as $config) {
            if ($config['codigo_tipo'] == 3) {
                $statusPadrao = intval($config['valor']);
            } else {
                $funcionariosPadroes[] = $config['valor'];
            }
        }

        $release = new releaseModel();
        $textoVinculado = new textoVinculadoModel();
        $participante = new participanteReleaseModel();

        $release->abreTransacao();

        try {
            $textoVinculado->insert(null, [
                'codigo' => $codigoTexto,
                'id_entidade' => $codigoPessoaEntidadeAtual,
                'texto' => $_POST['conteudo'],
                'texto_sem_formatacao' => strip_tags($_POST['conteudo']),
                'data_cadastro' => $this->DataHora()
            ]);

            $release->insert(null, [
                'codigo' => $codigoRelease,
                'id_entidade' => $codigoPessoaEntidadeAtual,
                'nome' => $_POST['nome'],
                'id_texto_vinculado' => $codigoTexto,
                'id_status_release' => $statusPadrao,
                'data_cadastro' => $this->DataHora(),
                'ativo' => 1
            ]);

            $release->commit();

            if (count($funcionariosPadroes) > 0) {
                foreach ($funcionariosPadroes as $funcParticipante) {
                    $participante->insert(null, [
                        'id_entidade' => $codigoPessoaEntidadeAtual,
                        'id_funcionario' => $funcParticipante,
                        'id_release' => $codigoRelease,
                        'data_cadastro' => $this->DataHora()
                    ]);
                }
            }

            $url = $this->getEstadoUrl('/releases/index_action');
            echo $gestorSession->toastSucesso("Sucesso", "Release gravada com sucesso")
                ->redirect($url)
                ->toastShow();
            exit();
        } catch (Exception $e) {
            $release->rollBack();
            echo $gestorSession->toastErro("Alerta", "Falha ao tentar gravar release", 4000)->toastShow();
            exit();
        }
    }

    public function editar()
    {
        $codigoRelease = $this->descriptografaParametro($this->getParam('id'));

        $release = new releaseModel();
        $listaRelease = $release->dadosEditar(null, null, null, null, "codigo = {$codigoRelease}", null, null, null);
        $dados['release'] = $listaRelease[0];

        $textoVinculado = new textoVinculadoModel();
        $texto = $textoVinculado->listaEditar(null, null, null, null, 'codigo =' . $listaRelease[0]['id_texto_vinculado'], null, null, null, null, null);
        $dados['conteudo'] = $texto;

        $participantes = new participanteReleaseModel();
        $listaParticipante = $participantes->listaParticipantes(null, null, null, null, 'gp_participanteRelease.id_release =' . $codigoRelease, null, null, null);
        $dados['participantes'] = $listaParticipante;

        $this->view('Gestor/gestaoProjeto/release/editar', $dados);
    }

    public function alterar()
    {
        $gestorSession = new GestorSession();

        if (! $this->VerificaActionGestor(51)) {
            echo $gestorSession->toastErro("Atenção", "Você não tem permissão para ação", 4000)->toastShow();
            exit();
        }

        if (empty($_POST["nome"])) {
            echo $gestorSession->toastErro("Atenção", "O campo nome está vazio", 4000)->toastShow();
            exit();
        } else if (empty($_POST["conteudo"])) {
            echo $gestorSession->toastErro("Atenção", "O campo conteúdo está vazio", 4000)->toastShow();
            exit();
        }

        $codigoRelease = $this->descriptografaParametro($this->getParam('id'));

        $release = new releaseModel();
        $codigoTextoVinculado = $release->read(null, [
            'id_texto_vinculado' => ''
        ], null, null, 'codigo =' . $codigoRelease, null, null, null);
        $codigoTexto = $codigoTextoVinculado[0]['id_texto_vinculado'];
        $textoVinculado = new textoVinculadoModel();
        $release->abreTransacao();

        try {
            $dadosSolicitacao = [
                'nome' => $_POST['nome'],
                'ativo' => (isset($_POST['ativo'])) ? $_POST['ativo'] : 0
            ];

            // verifica se o usuario tem permissao de alterar o status da release
            if ($this->VerificaAction(64) == true) {
                $dadosSolicitacao['id_status_release'] = $_POST['statusRelease'];
            }

            $release->update(null, $dadosSolicitacao, 'codigo =' . $codigoRelease);
            $textoVinculado->update(null, [
                'texto' => trim($_POST['conteudo'], '\n'),
                'texto_sem_formatacao' => strip_tags($_POST['conteudo']),
                'data_cadastro' => $this->DataHora()
            ], 'codigo =' . $codigoTexto);

            $release->commit();
            $url = $this->getEstadoUrl('/releases/index_action');
            echo $gestorSession->toastSucesso("Sucesso", "Alteração gravada com sucesso")
                ->redirect($url)
                ->toastShow();
            exit();
        } catch (Exception $e) {
            $release->rollBack();
            echo $gestorSession->toastErro("Atenção", "Falha ao gravar alteração", 4000)->toastShow();
            exit();
        }
    }

    public function excluir()
    {
        $gestorSession = new GestorSession();

        if (! $this->VerificaActionGestor(52)) {
            echo $gestorSession->toastErro("Atenção", "Você não tem permissão para ação", 4000)->toastShow();
            exit();
        }

        $codigoRelease = $this->descriptografaParametro($this->getParam('id'));

        try {
            $release = new releaseModel();
            $release->update(null, [
                "ativo" => 2
            ], "codigo = {$codigoRelease}");

            $url = $this->getEstadoUrl('/releases/index_action');
            echo $gestorSession->toastSucesso("Sucesso", "Release removida com sucesso")
                ->redirect($url)
                ->toastShow();
            exit();
        } catch (Exception $e) {
            $release->rollBack();
            echo $gestorSession->toastErro("Atenção", "Falha ao excluir release", 4000)->toastShow();
            exit();
        }
    }

    public function getStatusRelease()
    {
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $where = "id_entidade =" . $codigoPessoaEntidadeAtendente;

        $status = new statusReleaseModel();
        $lista = $status->lista(null, [
            'codigo' => '',
            'nome' => ''
        ], null, null, $where, null, 'codigo asc', null);

        echo json_encode($lista);
    }

    public function adicionarParticipante()
    {
        $codigoRelease = $this->descriptografaParametro($this->getParam('id'));
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $participantes = $_POST['participante'];
        $verifica = new verificaModel();

        if (count($participantes) > 0) {
            $partipacao = new participanteReleaseModel();

            foreach ($participantes as $participante) {
                $participanteJaExiste = $verifica->DadosVerifica('gp_participanteRelease', "id_funcionario = {$participante} and id_release = {$codigoRelease}");

                if ($participanteJaExiste != true) {
                    $partipacao->insert(null, [
                        'id_entidade' => $codigoPessoaEntidadeAtendente,
                        'id_funcionario' => $participante,
                        'id_release' => $codigoRelease,
                        'data_cadastro' => $this->DataHora()
                    ]);
                }
            }
        }

        $gestorSession = new GestorSession();
        echo $gestorSession->toastSucesso("Sucesso", "Participante adicionado com sucesso")
            ->redirect($_SERVER['HTTP_REFERER'])
            ->toastShow();
        exit();
    }

    public function removerParticipante()
    {
        $codigoParticipacao = $this->descriptografaParametro($this->getParam('participacao'));
        $participantes = new participanteReleaseModel();
        $participantes->delete('codigo =' . $codigoParticipacao);

        $gestorSession = new GestorSession();
        echo $gestorSession->toastSucesso("Sucesso", "Participante excluído com sucesso")
            ->redirect($_SERVER["HTTP_REFERER"])
            ->toastShow();
        exit();
    }

    public function itensDeRelease()
    {
        $convesor = new conversaoHelper();
        $_SESSION['retornoParaItensDeRelease'] = $_SERVER['HTTP_REFERER'];
        $codigo = $this->descriptografaParametro($this->getParam('release'));
        $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);
        $where = "gp_release.codigo = {$codigo}";

        if (! empty($filtro["filtro"])) {
            $filtroCodigo = $convesor->soNumero($filtro["filtro"]);

            if (! empty($filtroCodigo)) {
                $where .= " AND (gp_tarefaGestaoProjeto.codigo = {$filtroCodigo} OR gp_tarefaGestaoProjeto.titulo LIKE '%" . addslashes($filtro['filtro']) . "%') ";
            } else {
                $where .= " AND gp_tarefaGestaoProjeto.titulo LIKE '%" . addslashes($filtro['filtro']) . "%' ";
            }
        }

        if (! empty($filtro["de"])) {
            $de = $this->converteData->ConvDate($filtro['de']);
            $where .= " AND date(gp_tarefaGestaoProjeto.data_cadastro) >= '{$de}'";
        }

        if (! empty($filtro["ate"])) {
            $ate = $this->converteData->ConvDate($filtro['ate']);
            $where .= " AND date(gp_tarefaGestaoProjeto.data_cadastro) <= '{$ate}'";
        }

        if (! empty($filtro['status'])) {
            if ($filtro['status'] > 0) {
                $where .= ' AND gp_statusTarefa.codigo =' . intval($filtro['status']);
            }
        } else {
            $where .= " AND gp_statusTarefa.codigo = 1";
        }

        $tarefa = new tarefaModel();
        $listaTarefa = $tarefa->listaTarefa(null, null, null, null, $where, null, null, 30, null, null, null);
        $dados['listaTarefa'] = $listaTarefa;

        $this->view('Gestor/gestaoProjeto/tarefa/itensDeRelease', $dados);
    }

    public function incluirItemTarefa()
    {
        $this->view('Gestor/gestaoProjeto/tarefa/novoItemRelease');
    }

    public function excluirItemTarefa()
    {
        $gestorSession = new GestorSession();

        if (! $this->VerificaActionGestor(64)) {
            echo $gestorSession->toastErro("Atenção", "Você não tem permissão para ação", 4000)->toastShow();
            exit();
        }

        $codigo = $this->descriptografaParametro($this->getParam('cod'));
        $comentarioTarefa = new comentarioTarefaModel();
        $comentarioTarefa->delete('id_tarefa =' . $codigo);

        $participanteTarefa = new participanteTarefaModel();
        $participanteTarefa->delete('id_tarefa = ' . $codigo);
        $tarefa = new tarefaModel();
        $tarefa->delete('codigo =' . $codigo);

        echo $gestorSession->toastSucesso("Sucesso", "Item excluido com sucesso")
            ->redirect($_SERVER["HTTP_REFERER"])
            ->toastShow();
        exit();
    }

    public function alterarStatusMultiplosTarefas()
    {
        $gestorSession = new GestorSession();

        if (empty($_POST['mudarMultStatusTarefasRelease'])) {
            echo $gestorSession->toastErro("Atenção", "Selecione uma tarefa para continuar", 4000)->toastShow();
            exit();
        }

        try {
            $listaCodigos = implode(',', $_POST['mudarMultStatusTarefasRelease']);

            $solicitacao = new solicitacaoModel();
            $solicitacao->update(null, [
                'id_status_solicitacao' => $_POST['statusTarefas']
            ], "codigo in({$listaCodigos})");

            echo $gestorSession->toastSucesso("Sucesso", "Status alterado com sucesso")
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
            exit();
        } catch (Exception $e) {
            echo $gestorSession->toastErro("Atenção", "Não foi possível atualizar o status", 4000)->toastShow();
            exit();
        }
    }

    public function tarefaGravar()
    {
        $gestorSession = new GestorSession();

        if (! $this->VerificaActionGestor(62)) {
            echo $gestorSession->toastErro("Atenção", "Você não tem permissão para ação", 4000)->toastShow();
            exit();
        }

        $codigoRelease = $this->descriptografaParametro($this->descriptografaParametro($this->getParam('novo')));
        $validacao = [];
        $camposObrigatorios = [
            'nome',
            'prioridade',
            'inicioPrevisto',
            'fimPrevisto',
            'solicitacao',
            'conteudo',
            'projeto'
        ];

        foreach ($_POST as $index => $item) {
            if (empty($item)) {
                if (in_array($index, $camposObrigatorios)) {
                    array_push($validacao, $index);
                }
            }
        }

        if (! empty($validacao)) {
            echo $gestorSession->toastErro("Alerta", "Falha, campos não informados", 4000)
                ->camposErros($validacao)
                ->toastShow();
            exit();
        }

        $conversao = new conversaoHelper();
        $codigoPessoaEntidadeAtual = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $codigoTarefa = $this->codigoMax('gp_tarefaGestaoProjeto') + 1;
        $codigoTexto = $this->codigoMax('gp_textoVinculado') + 1;
        $configuracao = new configuracaoGestaoProjetoModel();
        $listaConfiguracao = $configuracao->lista(null, null, null, null, 'codigo_tipo in (7,8) and id_entidade = ' . $codigoPessoaEntidadeAtual, null, null, null);
        $statusPadrao = 1;
        $funcionariosPadroes = [];

        foreach ($listaConfiguracao as $config) {
            if ($config['codigo_tipo'] == 7) {
                $statusPadrao = intval($config['valor']);
            } else {
                $funcionariosPadroes[] = $config['valor'];
            }
        }

        $funcionariosPadroes[] = $_SESSION['dataEntidade'][0]['codigoFuncionario'];
        $whereParticipanteAdd = "gp_relPessoaProjeto.id_projeto = " . $_POST['projeto'];
        $participante = new participanteProjetoModel();
        $adicionarParti = $participante->listaParticipanteHedados(null, null, null, null, $whereParticipanteAdd, null, null, null);

        foreach ($adicionarParti as $value) {
            $funcionariosPadroes[] = $value['codigoParticipacao'];
        }

        $funcionariosPadroes = array_unique($funcionariosPadroes);

        $tarefa = new tarefaModel();
        $textoVinculado = new textoVinculadoModel();
        $participante = new participanteTarefaModel();

        $tarefa->abreTransacao();

        try {
            $textoVinculado->insert(null, [
                'codigo' => $codigoTexto,
                'id_entidade' => $codigoPessoaEntidadeAtual,
                'texto' => $_POST['conteudo'],
                'texto_sem_formatacao' => strip_tags($_POST['conteudo']),
                'data_cadastro' => $this->DataHora()
            ]);

            $_SESSION['data_inicio_previsto'] = $conversao->ConvDateTime($_POST['inicioPrevisto']);
            $_SESSION['data_fim_previsto'] = $conversao->ConvDateTime($_POST['fimPrevisto']);
            $tarefa->insert(null, [
                'codigo' => $codigoTarefa,
                'id_entidade' => $codigoPessoaEntidadeAtual,
                'titulo' => strip_tags($_POST['nome']),
                'id_release' => $codigoRelease,
                'id_texto_vinculado' => $codigoTexto,
                'id_prioridade' => $_POST['prioridade'],
                'id_status_tarefa' => $statusPadrao,
                'id_solicitacao' => $_POST['solicitacao'],
                'inicio_previsto' => $conversao->ConvDateTime($_POST['inicioPrevisto']),
                'fim_previsto' => $conversao->ConvDateTime($_POST['fimPrevisto']),
                'fim_real' => '0000-00-00',
                'peso' => $_POST['peso'],
                'percentualAndamento' => $_POST['andamento'],
                'publico' => 1,
                'data_cadastro' => $this->DataHora(),
                'id_projeto' => $_POST['projeto']
            ]);

            $tarefa->commit();

            if (count($funcionariosPadroes) > 0) {
                foreach ($funcionariosPadroes as $funcParticipante) {
                    $participante->insert(null, [
                        'id_entidade' => $codigoPessoaEntidadeAtual,
                        'id_tarefa' => $codigoTarefa,
                        'id_funcionario' => $funcParticipante,
                        'data_cadastro' => $this->DataHora()
                    ]);
                }
            }

            $dataOperacao = date('Y');
            $url = "/Gestor/releases/itensDeRelease/{$dataOperacao}/169/release/" . $this->descriptografaParametro($this->getParam('novo'));
            echo $gestorSession->toastSucesso("Sucesso", "Tarefa registrada com sucesso")
                ->redirect($url)
                ->toastShow();
            exit();
        } catch (Exception $e) {
            $tarefa->rollBack();
            echo $gestorSession->toastErro("Alerta", "Falha ao tentar registrar tarefa", 4000)->toastShow();
            exit();
        }
    }

    public function tarefaEditar()
    {
        $codigoTarefa = $this->descriptografaParametro($this->getParam('id'));

        $tarefa = new tarefaModel();
        $listaTarefa = $tarefa->dadosEditar(null, null, null, null, 'gp_tarefaGestaoProjeto.codigo =' . $codigoTarefa, null, null, null);
        $dados['tarefa'] = $listaTarefa[0];

        $textoVinculado = new textoVinculadoModel();
        $texto = $textoVinculado->listaEditar(null, null, null, null, 'codigo =' . $listaTarefa[0]['id_texto_vinculado'], null, null, null, null, null);
        $dados['conteudo'] = $texto;

        $participantes = new participanteTarefaModel();
        $listaParticipante = $participantes->listaParticipantes(null, null, null, null, 'gp_participanteTarefa.id_tarefa =' . $codigoTarefa, null, null, null);
        $dados['participantes'] = $listaParticipante;

        $comentarios = new comentarioTarefaModel();
        $listaComentarios = $comentarios->consultaComentarios(null, null, null, null, 'gp_comentarioTarefa.id_tarefa =' . $codigoTarefa, null, 'codigo desc', null);
        $dados['comentarios'] = $listaComentarios;

        $anexoSolicitacaoModel = new anexoSolicitacaoModel();
        $listaAnexos = $anexoSolicitacaoModel->read(null, null, null, null, "gp_anexoSolicitacao.id_solicitacao = " . $dados['tarefa']["id_solicitacao"], null, null, null);
        $dados['anexos'] = $listaAnexos;

        $anexoTarefaModel = new anexoTarefaModel();
        $listaAnexosTarefas = $anexoTarefaModel->read(null, null, null, null, "codigo_tarefa =" . $codigoTarefa);
        $dados["anexosTarefas"] = $listaAnexosTarefas;

        $this->view('Gestor/gestaoProjeto/tarefa/editar', $dados);
    }

    public function tarefaAlterar()
    {

        
        $gestorSession = new GestorSession();
        $validacao = [];

        if (! isset($_POST['rotaVoltar'])) {
            $camposObrigatorios = [
                'nome',
                'inicioPrevisto',
                'fimPrevisto',
                'conteudo',
                'projeto'
            ];

            foreach ($_POST as $index => $item) {
                if (empty($item)) {
                    if (in_array($index, $camposObrigatorios)) {
                        array_push($validacao, $index);
                    }
                }
            }
        }

        if (! empty($validacao)) {
            echo $gestorSession->toastErro("Alerta", "Falha, não é possível gravar tarefa com campos vazios", 400)->toastShow();
            exit();
        }

        $conversao = new conversaoHelper();
        $codigoTarefa = $this->descriptografaParametro($this->getParam('id'));
        $tarefa = new tarefaModel();
        $codigoTextoVinculado = $tarefa->read(null, [
            'id_texto_vinculado' => ''
        ], null, null, 'codigo =' . $codigoTarefa, null, null, null);
        
        $codigoTexto = $codigoTextoVinculado[0]['id_texto_vinculado'];

        $participantes = new participanteTarefaModel();
        $listaParticipante = $participantes->listaParticipantes(null, null, null, null, 'gp_participanteTarefa.id_tarefa =' . $codigoTarefa, null, null, null);
        $listaParticipante = array_column($listaParticipante, 'codigoParticipante');

        $textoVinculado = new textoVinculadoModel();
        $tarefa = new tarefaModel();
        $listaTarefa = $tarefa->dadosEditar(null, null, null, null, 'gp_tarefaGestaoProjeto.codigo =' . $codigoTarefa, null, null, null);
        $tarefa->abreTransacao();

        try {
            if ($_POST['statusTarefa'] == 3) {
                $dataFimReal = date('Y-m-d');
                $dadosSolicitacao['id_participanteConcluiu'] = $_SESSION['dataEntidade'][0]['codigoFuncionario'];
            } else {
                $dataFimReal = '';
            }

            $dadosSolicitacao = [
                'fim_real' => $dataFimReal,
                'inicio_real' => $conversao->ConvDateTime($_POST['inicioReal'])
            ];

            if (! isset($_POST['rotaVoltar'])) {


                

                $dadosSolicitacao['titulo'] = strip_tags($_POST['nome']);
                $dadosSolicitacao['id_prioridade'] = $_POST['prioridade'];
                $dadosSolicitacao['id_solicitacao'] = $_POST['solicitacao'];
                $dadosSolicitacao['inicio_previsto'] = $conversao->ConvDateTime($_POST['inicioPrevisto']);
                $dadosSolicitacao['fim_previsto'] = $conversao->ConvDateTime($_POST['fimPrevisto']);
                $dadosSolicitacao['fim_real'] = $conversao->ConvDateTime($_POST['inicioReal']);
                $dadosSolicitacao['peso'] = $_POST['peso'];
                $dadosSolicitacao['percentualAndamento'] = $_POST['andamento'];
                $dadosSolicitacao['data_cadastro'] = $this->DataHora();
                $dadosSolicitacao['id_projeto'] = $_POST['projeto'];
            }
            
            // verifica se o usuario tem permissao de alterar o status da tarefa ou Alterar tarefa na release
            if ($this->VerificaAction(67) == true || $this->VerificaAction(63) ) 
            {   
                
                $dadosSolicitacao['id_status_tarefa'] = $_POST['statusTarefa'];

                if ($_POST['statusTarefa'] == 3) {
                    $dadosSolicitacao['id_participanteConcluiu'] = $_SESSION['dataEntidade'][0]['codigoFuncionario'];
                } else {
                    $dadosSolicitacao['id_participanteConcluiu'] = 0;
                }
            }

            

            if (! in_array($_SESSION['dataEntidade'][0]['codigoFuncionario'], $listaParticipante)) {
                unset($dadosSolicitacao['id_participanteConcluiu']);
            } else {
                if ($_POST['statusTarefa'] == 3) {
                    if (intval($listaTarefa[0]['funcionarioConcluiuCodigo']) != $_SESSION['dataEntidade'][0]['codigoFuncionario']) {
                        $dadosSolicitacao['id_participanteConcluiu'] = $_SESSION['dataEntidade'][0]['codigoFuncionario'];
                    }
                }
            }
            

            if (isset($_POST['testeConcluido'])) {
                $dadosSolicitacao['testeConcluido'] = $_POST['testeConcluido'];
            }
             


            $tarefa->update(null, $dadosSolicitacao, ' codigo =' . $codigoTarefa);
            
            

            if (! isset($_POST['rotaVoltar'])) {
                $textoVinculado->update(null, [
                    'texto' => trim($_POST['conteudo'], '\n'),
                    'texto_sem_formatacao' => strip_tags($_POST['conteudo'])
                ], 'codigo =' . $codigoTexto);
            } else {

                
                if ($this->VerificaActionGestor(67) || $this->VerificaAction(63)) {
                    $textoVinculado->update(null, [
                        'texto' => trim($_POST['conteudo'], '\n'),
                        'texto_sem_formatacao' => strip_tags($_POST['conteudo'])
                    ], "codigo = {$codigoTexto}");
                }
            }

            $tarefa->commit();

            if (isset($_POST['rotaVoltar'])) {
                $url = $this->getEstadoUrl('/minhasTarefas/index_action');
            } else {
                $url = $this->getEstadoUrl('/releases/itensDeRelease'); // "/Gestor/releases/itensDeRelease/" . $dataAcao . "/169/release/" . $this->getParam('rel');
            }

            echo $gestorSession->toastSucesso("Sucesso", "Tarefa gravada com sucesso")
                ->redirect($url)
                ->toastShow();
            exit();
        } catch (Exception $e) {
            $tarefa->rollBack();
            echo $gestorSession->toastErro("Alerta", "Falha ao tentar gravar tarefa", 4000)->toastShow();
            exit();
        }
    }

    public function tarefaAdicionarParticipante()
    {
        $codigoRelease = $this->descriptografaParametro($this->getParam('id'));
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $participantes = $_POST['participante'];
        $verifica = new verificaModel();

        if (count($participantes) > 0) {
            $partipacao = new participanteTarefaModel();

            foreach ($participantes as $participante) {
                $participanteJaExiste = $verifica->DadosVerifica('gp_participanteTarefa', "id_funcionario = {$participante} and id_tarefa = {$codigoRelease}");

                if ($participanteJaExiste != true) {
                    $partipacao->insert(null, [
                        'id_entidade' => $codigoPessoaEntidadeAtendente,
                        'id_funcionario' => $participante,
                        'id_tarefa' => $codigoRelease,
                        'data_cadastro' => $this->DataHora()
                    ]);
                }
            }
        }

        $gestorSession = new GestorSession();
        echo $gestorSession->toastSucesso("Sucesso", "Participante adicionado com sucesso")
            ->redirect($_SERVER['HTTP_REFERER'])
            ->toastShow();
        exit();
    }

    public function tarefaRemoverParticipante()
    {
        $codigoParticipacao = $this->descriptografaParametro($this->getParam('participacao'));
        $participantes = new participanteTarefaModel();
        $participantes->delete('codigo =' . $codigoParticipacao);

        $gestorSession = new GestorSession();
        echo $gestorSession->toastSucesso("Sucesso", "Participante excluído com sucesso")
            ->redirect($_SERVER['HTTP_REFERER'])
            ->toastShow();
        exit();
    }

    public function tarefaRemoverComentario()
    {
        $codigoComentario = $this->descriptografaParametro($this->getParam('comentario'));
        $comentario = new comentarioTarefaModel();
        $comentario->delete('codigo =' . $codigoComentario);

        $gestorSession = new GestorSession();
        echo $gestorSession->toastSucesso("Sucesso", "Comentário excluído com sucesso")
            ->redirect($_SERVER["HTTP_REFERER"])
            ->toastShow();
        exit();
    }

    public function tarefaAdicionarComentario()
    {
        $gestorSession = new GestorSession();
        if (empty($_POST["textoComentario"])) {
            echo $gestorSession->toastErro("Atenção", "O campo comentário está vazio", 4000)->toastShow();
            exit();
        }

        $codigoTarefa = $this->descriptografaParametro($this->getParam('idTarefa'));
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $codigoFuncionario = $_SESSION['dataEntidade'][0]["codigoFuncionario"];
        $comentario = new comentarioTarefaModel();
        $comentario->insert(null, [
            'id_entidade' => $codigoPessoaEntidadeAtendente,
            'id_tarefa' => $codigoTarefa,
            'id_funcionario' => $codigoFuncionario,
            'comentario' => $_POST['textoComentario'],
            'data_cadastro' => $this->DataHora()
        ]);

        echo $gestorSession->toastSucesso("Sucesso", "Comentário adicionado com sucesso")
            ->redirect($_SERVER["HTTP_REFERER"])
            ->toastShow();
        exit();
    }

    public function tarefaEditarComentario()
    {
        $gestorSession = new GestorSession();

        if (empty($_POST["textoComentario"])) {
            echo $gestorSession->toastErro("Atenção", "O campo comentário está vazio", 4000)->toastShow();
            exit();
        }

        $comentario = new comentarioTarefaModel();
        $comentario->update(null, [
            'comentario' => $_POST['textoComentario'],
            'data_alteracao' => $this->DataHora()
        ], "codigo = " . $_POST['codigo']);

        echo $gestorSession->toastSucesso("Sucesso", "Comentário adicionado com sucesso")
            ->redirect($_SERVER["HTTP_REFERER"])
            ->toastShow();
        exit();
    }

    public function getProjetos()
    {
        $where = "id_entidade = " . $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];

        $projeto = new projetoModel();
        $lista = $projeto->lista(null, [
            'codigo' => '',
            'nome' => ''
        ], null, null, $where, null, 'codigo asc', null);

        echo json_encode($lista);
    }

    public function uploadAnexoImagem()
    {
        $gestorsession = new GestorSession();
        try {
            $anexoTarefaModel = new anexoTarefaModel();
            $nomeRetorno = $anexoTarefaModel->uploadAnexoImagem($_FILES);
            $_POST['codigo_tarefa'] = $this->descriptografaParametro($_POST["codigo_tarefa"]);
            $anexoTarefaModel->gravar($_POST, $nomeRetorno);
            echo $gestorsession->toastSucesso('Sucesso', "Sucesso em fazer upload e gravar no banco")
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
            exit();
        } catch (\Exception $e) {
            echo $gestorsession->toastErro('Erro', "Falha em upload ou gravar no banco", 4000)->toastShow();
            exit();
        }
    }

    public function anexoTarefaApagar()
    {
        $gestorsession = new GestorSession();
        $codigo = $this->GetParam("codigo");
        $anexoTarefaModel = new anexoTarefaModel();
        $retorno = $anexoTarefaModel->Apagar($codigo);

        if ($retorno) {
            echo $gestorsession->toastSucesso('Sucesso', "Sucesso em apagar o arquivo")
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
            exit();
        }
        echo $gestorsession->toastErro('Erro', "Falha em apagar o arquivo", 4000)->toastShow();
        exit();
    }

    public function anexoTarefaEditar()
    {
        $gestorsession = new GestorSession();

        try {
            $anexoTarefaModel = new anexoTarefaModel();
            $_POST['codigo'] = $this->GetParam('codigo');
            $anexoTarefaModel->gravar($_POST);
            
            echo $gestorsession->toastSucesso('Sucesso', "Sucesso em fazer upload e gravar no banco")
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
            exit();
        } catch (\Exception $e) {
            echo $gestorsession->toastErro('Erro', "Falha em upload ou gravar no banco", 4000)->toastShow();
            exit();
        }
    }
    
    public function marcarFuncionarioComoResponsavel() {
        $status = false;
        $parametro = $_POST["codigoParametro"];
        $acompanhamentoTarefaModel = new acompanhamentoTarefaModel();
        $idResponsavel = ($parametro["acao"] === "true") ? $parametro["codigoFuncionario"] : NULL;
        $status = $acompanhamentoTarefaModel->updateParticipanteTarefaResponsavel($parametro["codigoFuncionario"], $parametro["codigoTarefa"], $idResponsavel);
        $gestorsession = new GestorSession();
        $mensagens = $this->mensagensFuncionarioResponsavel($parametro["acao"]);

        if ($status) {
            echo $gestorsession->toastSucesso('Sucesso', $mensagens["successo"], 2500)->toastShow(); exit();
        }

        echo $gestorsession->toastErro('Erro', $mensagens["error"], 4000)->toastShow(); exit();
    }

    private function mensagensFuncionarioResponsavel($acao) {
        if ($acao === "true") return ["successo" => "Sucesso em marcar responsável da tarefa", "error" => "Falha em marcar responsável da tarefa"];
        return ["successo" => "Sucesso em desmarcar responsável da tarefa", "error" => "Falha em desmarcar responsável da tarefa"];
    }
}