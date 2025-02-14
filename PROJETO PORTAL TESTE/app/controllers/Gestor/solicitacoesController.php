<?php

class solicitacoes extends Controller
{

    private function filtros($queryString)
    {
        $filtroSolicitacao = $queryString;
        $ordenacao = "gp_solicitacao.codigo DESC";
        $where = " gp_solicitacao.ativo != 2 AND gp_solicitacao.id_status_solicitacao = 1 AND (gp_solicitacaoProjeto.codigo_projeto NOT IN(43) OR (gp_solicitacaoProjeto.codigo_projeto IS NULL OR gp_solicitacaoProjeto.codigo_projeto = 0))";

        if (! empty($filtroSolicitacao)) {
            $where = "gp_solicitacao.codigo > 0 AND gp_solicitacao.ativo != 2";
            $conversao = new conversaoHelper();
            $participantes = new participanteSolicitacaoModel();

            $filtroSolicitacao["nome"] = trim($filtroSolicitacao["nome"]);
            $filtroSolicitacaoNome = addslashes(trim($filtroSolicitacao["nome"]));
            $codigoConsulta = ! empty($filtroSolicitacao["nome"]) ? $conversao->soNumero($filtroSolicitacao["nome"]) : null;

            if (! empty($codigoConsulta) && strlen($codigoConsulta) == strlen($filtroSolicitacao["nome"])) {
                $where .= " AND gp_solicitacao.codigo =  {$filtroSolicitacaoNome} ";
            } else {
                if (! empty($filtroSolicitacao["nome"])) {
                    $where .= " AND (gp_solicitacao.nome LIKE '%{$filtroSolicitacaoNome}%' OR gp_textoVinculado.texto_sem_formatacao LIKE '%{$filtroSolicitacaoNome}%')";
                }

                if (! empty($filtroSolicitacao["revenda"])) {
                    $listaParticipante = $participantes->listaParticipanteRevenda(null, null, null, null, 'unidade.codigo=' . $filtroSolicitacao["revenda"], null, null, null);

                    if (count($listaParticipante) > 0) {
                        $listaSolicitacoesRevenda = array_column($listaParticipante, 'id_solicitacao');
                        $listaSolicitacoesRevenda = implode(',', $listaSolicitacoesRevenda);
                        $where .= " AND gp_solicitacao.codigo IN({$listaSolicitacoesRevenda})";
                    } else {
                        $where .= " AND gp_solicitacao.codigo < 0";
                    }
                }

                if (! empty($filtroSolicitacao["cliente"])) {
                    $listaParticipante = $participantes->listaParticipanteCliente(null, null, null, null, 'cliente.codigo=' . $filtroSolicitacao["cliente"], null, null, null);

                    if (count($listaParticipante) > 0) {
                        $listaSolicitacoesCliente = array_column($listaParticipante, 'id_solicitacao');
                        $listaSolicitacoesCliente = implode(',', $listaSolicitacoesCliente);
                        $where .= " AND gp_solicitacao.codigo in ({$listaSolicitacoesCliente})";
                    } else {
                        $where .= " AND gp_solicitacao.codigo < 0";
                    }
                }

                if (! empty($filtroSolicitacao["projeto"])) {
                    if ($filtroSolicitacao["projeto"] == "43") {
                        $where .= " AND gp_projeto.codigo IN({$filtroSolicitacao['projeto']})";
                    } else {
                        $where .= " AND (gp_projeto.codigo NOT IN(43) OR (gp_solicitacaoProjeto.codigo_projeto IS NULL OR gp_solicitacaoProjeto.codigo_projeto = 0))";
                    }
                } else {
                    $where .= " AND (gp_solicitacaoProjeto.codigo_projeto IS NULL OR gp_solicitacaoProjeto.codigo_projeto >= 0) ";
                }

                if ($filtroSolicitacao["status"] != '' && $filtroSolicitacao["status"] != 0) {
                    $where .= " AND gp_solicitacao.id_status_solicitacao = {$filtroSolicitacao["status"]}";
                }

                if ($filtroSolicitacao["prioridade"] != '' && $filtroSolicitacao["prioridade"] != 0) {
                    $where .= " AND gp_solicitacao.id_prioridade = {$filtroSolicitacao["prioridade"]}";
                }

                if ($filtroSolicitacao["eventos_solicitacao"] != '' && $filtroSolicitacao["eventos_solicitacao"] != 0) {
                    $where .= " AND gp_solicitacao.id_evento_solicitacao = {$filtroSolicitacao["eventos_solicitacao"]}";
                }

                if ($filtroSolicitacao["dataCadastroInicio"] != '' && $filtroSolicitacao["dataCadastroFinal"] != '') {
                    $where .= " AND date(gp_solicitacao.data_cadastro) >= '{$this->converteData->ConvDate($filtroSolicitacao["dataCadastroInicio"])}' AND date(gp_solicitacao.data_cadastro) <= '{$this->converteData->ConvDate($filtroSolicitacao["dataCadastroFinal"])}'";
                }

                if ($filtroSolicitacao["fimPrevistoInicio"] != '' && $filtroSolicitacao["fimPrevistoFinal"] != '') {
                    $where .= " AND date(gp_solicitacao.fim_previsto) >= '{$this->converteData->ConvDate($filtroSolicitacao["fimPrevistoInicio"])}' AND date(gp_solicitacao.fim_previsto) <= '{$this->converteData->ConvDate($filtroSolicitacao["fimPrevistoFinal"])}'";
                }

                if ($filtroSolicitacao["fimRealInicio"] != '' && $filtroSolicitacao["fimRealFinal"] != '') {
                    $where .= " AND date(gp_solicitacao.fim_real) >= '{$this->converteData->ConvDate($filtroSolicitacao["fimRealInicio"])}' AND date(gp_solicitacao.fim_real) <= '{$this->converteData->ConvDate($filtroSolicitacao["fimRealFinal"])}'";
                }
            }
        }

        // verifica se é para exibir apenas solicitacoes da entidade logada no sistema ou se é para exibir atedimento de todas as entidades
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $where .= " AND gp_solicitacao.id_entidade = {$codigoPessoaEntidadeAtendente} ";

        $projetos = $this->getProjetoPopulaNaPaginaDeSolicitacao();

        return [
            "where" => $where,
            "ordenacao" => $ordenacao,
            "projetos" => $projetos
        ];
    }

    private function getProjetoPopulaNaPaginaDeSolicitacao()
    {
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $where = "id_entidade = {$codigoPessoaEntidadeAtendente} AND ativo = 1";

        $projeto = new projetoModel();
        $lista = $projeto->lista(null, [
            'codigo' => '',
            'nome' => ''
        ], null, null, $where, null, 'codigo asc', null, null);
        return $lista;
    }

    public function index_Action()
    {
        $filtroOrdenacao = $this->getQueryStrinParametro($_SERVER['REQUEST_URI'])["ordenacao"];
        $filtroSolicitacao = $this->getQueryStrinParametro($_SERVER['REQUEST_URI'])['filtroSolicitacao'];
        $filtrosPesquisa = $this->filtros($filtroSolicitacao);
        $where = $filtrosPesquisa['where'];
        $orderBy = $filtrosPesquisa["ordenacao"];

        if ($filtroOrdenacao == "2") {
            $orderBy = "gp_solicitacao.codigo ASC";
        }

        $solicitacao = new solicitacaoModel();
        $listaSolicitacao = $solicitacao->listaSolicitacao(null, null, null, null, $where, null, $orderBy, 30);

        $dados['solicitacoes'] = $listaSolicitacao;
        $dados['projetos'] = $filtrosPesquisa['projetos'];

        $this->view('Gestor/gestaoProjeto/solicitacao/lista', $dados);
    }

    public function novo()
    {
        $projeto = new projetoModel();
        $listaProjeto = $projeto->lista(null, null, null, null, null, null, null, null);
        $dados['projetos'] = $listaProjeto;

        $this->view('Gestor/gestaoProjeto/solicitacao/novo', $dados);
    }

    public function gravar()
    {
        $gestorSession = new GestorSession();

        if (! $this->VerificaActionGestor(47)) {
            echo $gestorSession->toastErro("Atenção", "Você não tem permissão para ação", 4000)->toastShow();
            exit();
        }

        $camposObrigatorios = [
            'nome',
            'fimPrevisto',
            'categoria',
            'modulo',
            'prioridade',
            'conteudo',
            'participantes_clientes',
            'participantes_revendas'
        ];
        $validacao = [];

        foreach ($_POST as $index => $item) {
            if (empty($item) || (is_array($item) && empty($item[0]))) {
                if (in_array($index, array_keys($camposObrigatorios))) {
                    array_push($validacao, $index);
                }
            }
        }

        if (! empty($validacao)) {
            echo $gestorSession->toastErro("Atenção", "Campos não preenchidos", 4000)
                ->camposErros($validacao)
                ->toastShow();
            exit();
        }

        $codigoPessoaEntidadeAtual = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $codigoSolicitacao = $this->codigoMax('gp_solicitacao') + 1;
        $codigoTexto = $this->codigoMax('gp_textoVinculado') + 1;

        // consulta configuracoes para saber qual o status default e quais funcionarios serao vinculados automaticamente na solicitação
        $configuracao = new configuracaoGestaoProjetoModel();
        $listaConfiguracao = $configuracao->lista(null, null, null, null, 'codigo_tipo in (1,2) and id_entidade = ' . $codigoPessoaEntidadeAtual, null, null, null);
        $statusPadrao = 1;
        $funcionariosPadroes = [];

        $funcionariosPadroes[] = $_SESSION['dataEntidade'][0]['codigoFuncionario'];

        $solicitacao = new solicitacaoModel();
        $textoVinculado = new textoVinculadoModel();

        $solicitacao->abreTransacao();

        try {
            $textoVinculado->insert(null, [
                'codigo' => $codigoTexto,
                'id_entidade' => $codigoPessoaEntidadeAtual,
                'texto' => trim($_POST['conteudo'], '\n\r'),
                'texto_sem_formatacao' => strip_tags($_POST['conteudo']),
                'data_cadastro' => $this->DataHora()
            ]);

            $solicitacao->insert(null, [
                'codigo' => $codigoSolicitacao,
                'id_entidade' => $codigoPessoaEntidadeAtual,
                'id_categoria_solicitacao' => $_POST['categoria'],
                'id_modulo_solicitacao' => $_POST['modulo'],
                'id_status_solicitacao' => $statusPadrao,
                'id_prioridade' => $_POST['prioridade'],
                'id_evento_solicitacao' => $_POST['id_evento_solicitacao'],
                'id_texto_vinculado' => $codigoTexto,
                'nome' => $_POST['nome'],
                'ativo' => 1,
                'fim_previsto' => $this->converteData->ConvDate($_POST['fimPrevisto']),
                'fim_real' => $this->converteData->ConvDate($_POST['fimPrevisto']),
                'data_cadastro' => $this->DataHora(),
                'publico' => 1, // Ricardo Batista 19/03/2020 esta alteração será por padrão pública
                'codigo_funcionario' => $_SESSION['dataEntidade'][0]["codigoFuncionario"]
            ]);

            $solicitacao->commit();
            $codigoProjetoSolicitacao = $_POST['projetos'] != '' ? $_POST['projetos'] : 0;

            if ($codigoProjetoSolicitacao > 0) {
                $whereParticipantes = "gp_relPessoaProjeto.id_projeto = {$codigoProjetoSolicitacao}";
                $dadosParticipanteProjeto = new participanteProjetoModel();
                $resutadoParticipantes = $dadosParticipanteProjeto->listaParticipanteHedados(null, null, null, null, $whereParticipantes, null, null, null);

                if (count($resutadoParticipantes) > 0) {
                    foreach ($resutadoParticipantes as $valorParticipante) {
                        $funcionariosPadroes[] = $valorParticipante['codigoParticipacao'];
                    }
                }
            }

            $funcionariosPadroes = array_unique($funcionariosPadroes);

            $gp_solicitacaoProjeto = new gp_solicitacaoProjeto();
            $gp_solicitacaoProjeto->insert(null, [
                'codigo_projeto' => $codigoProjetoSolicitacao,
                'codigo_solicitacao' => $codigoSolicitacao
            ]);

            $participante = new participanteSolicitacaoModel();

            if (count($funcionariosPadroes) > 0) {
                foreach ($funcionariosPadroes as $funcParticipante) {
                    $participante->insert(null, [
                        'id_entidade' => $codigoPessoaEntidadeAtual,
                        'id_pessoa' => $funcParticipante,
                        'tipo' => 6,
                        'id_solicitacao' => $codigoSolicitacao,
                        'data_cadastro' => $this->DataHora()
                    ]);
                }
            }

            if (count($_POST['participantes_clientes']) > 0) {
                foreach ($_POST['participantes_clientes'] as $clientesParticipante) {
                    $participante->insert(null, [
                        'id_entidade' => $codigoPessoaEntidadeAtual,
                        'id_pessoa' => $clientesParticipante,
                        'tipo' => 2,
                        'id_solicitacao' => $codigoSolicitacao,
                        'data_cadastro' => $this->DataHora()
                    ]);
                }
            }

            if (count($_POST['participantes_revendas']) > 0) {
                foreach ($_POST['participantes_revendas'] as $revendasParticipante) {
                    $participante->insert(null, [
                        'id_entidade' => $codigoPessoaEntidadeAtual,
                        'id_pessoa' => $revendasParticipante,
                        'tipo' => 1,
                        'id_solicitacao' => $codigoSolicitacao,
                        'data_cadastro' => $this->DataHora()
                    ]);
                }
            }

            $url = "/Gestor/solicitacoes/index/" . date("Y") . "/168";
            echo $gestorSession->toastSucesso('Atenção', "Registro cadastrado com sucesso!")
                ->redirect($url)
                ->toastShow();
            exit();
        } catch (Exception $e) {
            $solicitacao->rollBack();
            echo $gestorSession->toastErro("Atenção", "Falha ao tentar gravar solicitação", 2000)->toastShow();
            exit();
        }
    }

    public function editar()
    {
        $dados['tipoUsuario'] = $_SESSION['userData']['tipo_usuario'];

        $codigoSolicitacao = $this->descriptografaParametro($this->getParam('id'));
        $solicitacao = new solicitacaoModel();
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
        $this->view('Gestor/gestaoProjeto/solicitacao/editar', $dados);
    }

    public function alterar()
    {
        $gestorSession = new GestorSession();

        if (! $this->VerificaActionGestor(48)) {
            echo $gestorSession->toastErro("Alerta", "Você não tem permissão para executar está ação", 4000)->toastShow();
            exit();
        }

        $camposObrigatorios = [
            'nome',
            'fimPrevisto',
            'categoria',
            'modulo',
            'prioridade',
            'conteudo',
            'publico'
        ];
        $validacao = [];

        foreach ($_POST as $index => $item) {
            if (empty($item)) {
                if (in_array($index, $camposObrigatorios)) {
                    array_push($validacao, $index);
                }
            }
        }

        if (! empty($validacao)) {
            echo $gestorSession->toastErro("Atenção", "Informações imcompletas para gravar o registro", 4000)
                ->camposErros($validacao)
                ->toastShow();
            exit();
        }

        $codigoSolicitacao = $this->descriptografaParametro($this->getParam('id'));

        $solicitacao = new solicitacaoModel();
        $codigoTextoVinculado = $solicitacao->read(null, [
            'id_texto_vinculado' => ''
        ], null, null, 'codigo =' . $codigoSolicitacao, null, null, null);
        $codigoTexto = $codigoTextoVinculado[0]['id_texto_vinculado'];

        $textoVinculado = new textoVinculadoModel();
        $solicitacao->abreTransacao();

        try {
            $dadosSolicitacao = [
                'id_categoria_solicitacao' => $_POST['categoria'],
                'id_modulo_solicitacao' => $_POST['modulo'],
                'id_prioridade' => $_POST['prioridade'],
                'nome' => $_POST['nome'],
                'ativo' => (isset($_POST['ativo'])) ? $_POST['ativo'] : 0,
                'fim_previsto' => $this->converteData->ConvDate($_POST['fimPrevisto']),
                'publico' => (isset($_POST['publico'])) ? $_POST['publico'] : 0
            ];

            if ($_SESSION['userData']['tipo_usuario'] == 57) {
                $dadosSolicitacao['fim_real'] = $this->converteData->ConvDate($_POST['fimReal']);
            }

            if ($this->VerificaAction(82) == true) {
                $dadosSolicitacao['id_evento_solicitacao'] = (isset($_POST['id_evento_solicitacao'])) ? $_POST['id_evento_solicitacao'] : 0;
            }

            // verifica se o usuario tem permissao de alterar o status da solicitacao
            if ($this->VerificaAction(59) == true) {
                $dadosSolicitacao['id_status_solicitacao'] = $_POST['status'];
            }

            $solicitacao->update(null, $dadosSolicitacao, 'codigo =' . $codigoSolicitacao);

            $textoVinculado->update(null, [
                'texto' => trim($_POST['conteudo'], '\n\r'),
                'texto_sem_formatacao' => strip_tags($_POST['conteudo']),
                'data_cadastro' => $this->DataHora()
            ], 'codigo =' . $codigoTexto);

            //
            $gp_solicitacaoProjeto = new gp_solicitacaoProjeto();
            $gp_solicitacaoProjeto->update(null, [
                'codigo_projeto' => $_POST['projetos']
            ], 'codigo_solicitacao = ' . $codigoSolicitacao);

            $solicitacao->commit();

            $url = $this->getEstadoUrl('/solicitacoes/index_action');
            echo $gestorSession->toastSucesso("Sucesso", "Alteração gravada com sucesso")
                ->redirect($url)
                ->toastShow();
            exit();
        } catch (Exception $e) {
            $solicitacao->rollBack();
            echo $gestorSession->toastErro("Atenção", "Falha ao gravar alteração na solicitação", 4000)
                ->redirect($_SERVER['REQUEST_URI'])
                ->toastShow();
            exit();
        }
    }

    public function excluir()
    {
        $gestorSession = new GestorSession();

        if (! $this->VerificaActionGestor(49)) {
            echo $gestorSession->toastErro("Alerta", "Você não tem permissão para executar está ação", 4000)->toastShow();
            exit();
        }

        $codigo = $this->descriptografaParametro($this->GetParam("id"));

        try {
            $model = new Model();
            $listaRelacionamentoSolicitacao = $model->read(null, null, "gp_tarefaGestaoProjeto", null, "id_solicitacao = {$codigo}", null, null, null);

            if (empty($listaRelacionamentoSolicitacao)) {
                $solicitacaoModel = new solicitacaoModel();
                $solicitacaoModel->update(null, [
                    "ativo" => 2
                ], "codigo = {$codigo}");

                $url = $this->getEstadoUrl('/solicitacoes/index_action');
                echo $gestorSession->toastSucesso("Sucesso", "Solicitação removida com sucesso")
                    ->redirect($url)
                    ->toastShow();
                exit();
            } else {
                echo $gestorSession->toastErro("Alerta", "Falha a solicitação está vinculada a uma release e não pode ser excluída", 4000)->toastShow();
                exit();
            }
        } catch (Exception $e) {
            echo $gestorSession->toastErro("Alerta", "Falha ao tentar remover solicitação", 4000)->toastShow();
            exit();
        }
    }

    public function removerParticipante()
    {
        $codigoParticipacao = $this->descriptografaParametro($this->getParam('participacao'));
        $participantes = new participanteSolicitacaoModel();
        $participantes->delete('codigo =' . $codigoParticipacao);

        $gestorSession = new GestorSession();
        echo $gestorSession->toastSucesso("Sucesso", "Participante excluído com sucesso")
            ->redirect($_SERVER['HTTP_REFERER'])
            ->toastShow();
        exit();
    }

    public function adicionarParticipante()
    {
        $tipo = $this->getParam('tipo');
        $codigoSolicitacao = $this->descriptografaParametro($this->getParam('id'));
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $participantes = $_POST['participante'];
        $verifica = new verificaModel();

        if (count($participantes) > 0) {
            $partipacao = new participanteSolicitacaoModel();

            foreach ($participantes as $participante) {
                $participanteJaExiste = $verifica->DadosVerifica('gp_participanteSolicitacao', "id_pessoa = {$participante} and tipo = {$tipo} and id_solicitacao = {$codigoSolicitacao}");

                if ($participanteJaExiste != true) {
                    $partipacao->insert(null, [
                        'id_entidade' => $codigoPessoaEntidadeAtendente,
                        'id_pessoa' => $participante,
                        'tipo' => $tipo,
                        'id_solicitacao' => $codigoSolicitacao,
                        'data_cadastro' => $this->DataHora()
                    ]);
                }
            }
        }

        $gestorSession = new GestorSession();
        echo $gestorSession->toastSucesso("Sucesso", "Participante incluído com sucesso")
            ->redirect($_SERVER['HTTP_REFERER'])
            ->toastShow();
        exit();
    }

    public function removerComentario()
    {
        $codigoComentario = $this->descriptografaParametro($this->getParam('comentario'));
        $comentario = new comentarioSolicitacaoModel();
        $comentario->delete('codigo =' . $codigoComentario);

        $gestorSession = new GestorSession();
        echo $gestorSession->toastSucesso("Sucesso", "Comentário excluído com sucesso")
            ->redirect($_SERVER['HTTP_REFERER'])
            ->toastShow();
        exit();
    }

    public function enviarEmailParaPartivcipantes()
    {
        set_time_limit(0);

        $enviarEmail = new comentarioSolicitacaoModel();
        $solicitacao = $this->descriptografaParametro($this->GetParam('solicitacao'));
        $comentario = $this->descriptografaParametro($this->GetParam('comentario'));

        $where = "gp_s.codigo = " . intval($solicitacao) . " and gp_comentarioSolicitacao.codigo =  " . intval($comentario);

        $enviarEmailResultado = $enviarEmail->enviarEmailParticipantes(null, null, null, null, $where, null, null, null);

        $dados['comentario'] = $enviarEmailResultado[0];
        $renderiza = new renderHtmlHelper();
        $conteudo = $renderiza->render('templateEmail/comentarioSolicitacao/emailSolicitacao', $dados);

        $enviaEmailUsuarios = new emailHelper();

        $listaEmail = array_column($enviarEmailResultado, 'email');
        $enviadoSucesso = null;

        foreach ($listaEmail as $value) {
            $enviadoSucesso = $enviaEmailUsuarios->setDestinatarios($value)
                ->setRemetente('info@rensoftware.com.br')
                ->setAssunto('RENSOFTWARE: Comentário solicitação - ' . $enviarEmailResultado[0]['codigo'])
                ->setMensagem($conteudo)
                ->enviarSmtp();
        }

        $gestorSession = new GestorSession();

        if ($enviadoSucesso) {
            echo $gestorSession->toastSucesso("Sucesso", "Comentário encaminhado com sucesso")
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
            exit();
        }

        echo $gestorSession->toastErro("Sucesso", "Falha ao encaminhar e-mail para participante da solicitação", 4000)->toastShow();
        exit();
    }

    public function adicionarComentario()
    {
        $gestorSession = new GestorSession();

        if (empty($_POST["textoComentario"])) {
            echo $gestorSession->toastErro("Atenção", "O campo comentário está vazio", 4000)
                ->camposErros([
                "textoComentario"
            ])
                ->toastShow();
            exit();
        }

        $codigoSolicitacao = $this->descriptografaParametro($this->getParam('idSolicitacao'));
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $codigoFuncionario = $_SESSION['dataEntidade'][0]["codigoFuncionario"];

        $comentario = new comentarioSolicitacaoModel();
        $comentario->insert(null, [
            'id_entidade' => $codigoPessoaEntidadeAtendente,
            'id_solicitacao' => $codigoSolicitacao,
            'id_funcionario' => $codigoFuncionario,
            'comentario' => $_POST['textoComentario'],
            'privado' => 1,
            'data_cadastro' => $this->DataHora()
        ]);

        echo $gestorSession->toastSucesso("Sucesso", "Comentário adicionado com sucesso")
            ->redirect($_SERVER['HTTP_REFERER'])
            ->toastShow();
        exit();
    }

    public function adicionarAnexo()
    {
        set_time_limit(0);

        $url = $_SERVER['HTTP_REFERER'];
        $bucket = model::configuracao();
        $conversaoHelper = new conversaoHelper();
        $gestorSession = new GestorSession();
        $nomeArquivo = date("ymdhis") . rand(0, 999) . $conversaoHelper->removeCaracteres($_FILES['file']['name']);
        
        try {
            $aws = new awsHelper();
            $aws->setNomeArquivo($nomeArquivo);
            $aws->setNomeBucket($bucket['bucketAction']['bucketPastaGestaoProjeto']);
            $aws->setFile($_FILES['file']['tmp_name']);
            $aws->setVisibilidade('public-read');
            $aws->subir();

            $codigoSolicitacao = $this->descriptografaParametro($this->getParam('idSolicitacao'));
            $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
            $codigoFuncionario = $_SESSION['dataEntidade'][0]["codigoFuncionario"];
            $anexo = new anexoSolicitacaoModel();
            $anexo->insert(null, [
                'id_entidade' => $codigoPessoaEntidadeAtendente,
                'id_solicitacao' => $codigoSolicitacao,
                'nome_original' => $_FILES['file']['name'],
                'arquivo' => $nomeArquivo,
                'tamanho' => 1,
                "id_funcionario" => $codigoFuncionario,
                'data_cadastro' => $this->DataHora()
            ]);
            
            echo $gestorSession->toastSucesso("Sucesso", "Upload realizado com sucesso")->redirect($url)->toastShow();
            exit();
        } catch (Exception $e) {
            echo $gestorSession->toastErro("Atenção", "Falha ao tentar upload de anexo")->redirect($url)->toastShow();
            exit();
        }
    }

    public function removerAnexo()
    {
        $codigoAnexo = $this->descriptografaParametro($this->getParam('anexo'));
        $anexo = new anexoSolicitacaoModel();
        $nomeArquivo = $anexo->lista(null, [
            'arquivo' => ''
        ], null, null, 'codigo=' . $codigoAnexo, null, null, null);

        $anexo->delete('codigo =' . $codigoAnexo);

        try {
            $bucket = model::configuracao();

            $aws = new awsHelper();
            $aws->setNomeArquivo($nomeArquivo);
            $aws->setNomeBucket($bucket['bucketAction']['bucketPastaGestaoProjeto']);
            $aws->apagar();
        } catch (\Exception $e) {}

        $gestorSession = new GestorSession();
        echo $gestorSession->toastSucesso("Sucesso", "Anexo excluído com sucesso")
            ->redirect($_SERVER['HTTP_REFERER'])
            ->toastShow();
        exit();
    }

    public function adicionarReleaseTarefas()
    {
        $gestorSession = new GestorSession();

        if (count($_POST['adicinarReleaseNaTarefa']) < 1) {
            echo $gestorSession->toastErro("Alerta", "Por favor, selecione pelo menos um")->toastShow();
            exit();
        } else {
            $solicitacao = new solicitacaoModel();

            foreach ($_POST['adicinarReleaseNaTarefa'] as $key => $value) {
                $where = "gp_solicitacao.codigo = " . intval($value);

                $resultado[] = $solicitacao->dadosListar(null, null, null, null, $where, null, null, null);
                $resultado[$key]['inicioPrevisto'] = $_POST['inicioPrevisto'];
                $resultado[$key]['fimPrevisto'] = $_POST['fimPrevisto'];
                $resultado[$key]['release'] = $_POST['release'];
                $resultado[$key]['projeto'] = $_POST['projeto'];
            }

            // Buscando as configurações padrão;
            $codigoPessoaEntidadeAtual = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
            $configuracao = new configuracaoGestaoProjetoModel();
            $listaConfiguracao = $configuracao->lista(null, null, null, null, "codigo_tipo in (7,8) AND id_entidade = {$codigoPessoaEntidadeAtual}", null, null, null);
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
            // Buscando os últimos codigos para inserção de dados
            // Instâncias das classe nas quais vamos realizar as operações de adicionar
            $tarefaInsert = new tarefaModel();
            $textoVinculado = new textoVinculadoModel();
            $participante = new participanteTarefaModel();

            foreach ($resultado as $keyR => $valueR) {
                $codigoTarefa = $this->codigoMax('gp_tarefaGestaoProjeto') + 1;
                $codigoTexto = $this->codigoMax('gp_textoVinculado') + 1;
                $conversao = new conversaoHelper();

                $whereSeJaExiste = "codigo > 0 AND id_solicitacao = " . intval($valueR[0]['codigo']) . " AND id_release = " . intval($_POST['release']);
                $resultadoSeJaExiste = $tarefaInsert->verificaSejaExiste(null, null, null, null, $whereSeJaExiste, null, null, null);

                if (! $resultadoSeJaExiste) {
                    $textoVinculado->insert(null, [
                        'codigo' => $codigoTexto,
                        'id_entidade' => $codigoPessoaEntidadeAtual,
                        'texto' => $valueR[0]['texto'], // conteúdo
                        'texto_sem_formatacao' => strip_tags($valueR[0]['texto']),
                        'data_cadastro' => $this->DataHora()
                    ]);

                    $tarefaInsert->insert(null, [
                        'codigo' => $codigoTarefa,
                        'id_entidade' => $codigoPessoaEntidadeAtual,
                        'titulo' => $valueR[0]['codigo'] . ' - ' . $valueR[0]['nome'],
                        'id_release' => $_POST['release'],
                        'id_texto_vinculado' => $codigoTexto,
                        'id_prioridade' => 2, // Prioridade média
                        'id_status_tarefa' => 1, // status padrão
                        'id_solicitacao' => intval($valueR[0]['codigo']),
                        'inicio_previsto' => $conversao->ConvDateTime($_POST['inicioPrevisto']),
                        'fim_previsto' => $conversao->ConvDateTime($_POST['fimPrevisto']),
                        'fim_real' => '0000-00-00',
                        'peso' => 1,
                        'percentualAndamento' => 1,
                        'publico' => 1,
                        'data_cadastro' => $this->DataHora(),
                        'id_projeto' => $_POST['projeto']
                    ]);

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
                }

                $solicitacao->update(null, [
                    'id_status_solicitacao' => '7'
                ], "codigo = " . intval($valueR[0]['codigo']));
            }

            echo $gestorSession->toastSucesso("Sucesso", "Solicitações vinculada a release com sucesso")
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
            exit();
        }
    }
}
