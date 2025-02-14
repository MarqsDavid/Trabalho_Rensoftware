<?php

class release extends Controller
{
    public function index_Action()
    {
        $where = "gp_release.codigo > 0";
        $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);

        if (!$filtro)
        {
            $where .= " and gp_release.id_status_release = 3";
        }
        else
        {
            if ($filtro['codigo'] != '')
            {
                $where = " gp_release.codigo =" . intval($filtro['codigo']);
            }
            else
            {
                if ($filtro['nome'] != '')
                {
                    $where .= " and gp_release.nome LIKE '%" . addslashes($filtro['nome']) . "%'";

                }
                if ($filtro['status'] != '-1')
                {
                    $where .= " and gp_release.id_status_release =" . $filtro['status'];
                }

                if ($filtro['de'] != '' && $filtro['ate'] != '')
                {
                    $ini_mes = $this->converteData->ConvDate($filtro['de']);
                    $fim_mes = $this->converteData->ConvDate($filtro['ate']);
                    $where .= " and date(gp_release.data_cadastro) BETWEEN '{$ini_mes}' AND '{$fim_mes}'";
                }
            }
        }

        $release = new releaseModel();
        $dados['getRelease'] = $release->getRelease(null, null, null, null, $where, null, null, 25);

        $this->view('gestaoProjeto/release/lista', $dados);
    }

    public function novo()
    {
        $this->view('gestaoProjeto/release/novo');
    }

    public function gravar()
    {
        $this->VerificaAcao(62);
        $camposObrigatorios =
            ['nome' => 'Nome',
                'conteudo' => 'Conteúdo'
            ];

        $validacao = retornoProcessoHelper::validaCampoVazio($camposObrigatorios);

        if ($validacao == true)
        {

            $codigoPessoaEntidadeAtual = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
            $codigoRelease = $this->codigoMax('gp_release') + 1;
            $codigoTexto = $this->codigoMax('gp_textoVinculado') + 1;

            //consulta configuracoes para saber quais funcionarios serao vinculados automaticamente no projeto
            $configuracao = new configuracaoGestaoProjetoModel();
            $listaConfiguracao = $configuracao->lista(null, null, null, null, 'codigo_tipo in (3,6) and id_entidade = ' . $codigoPessoaEntidadeAtual, null, null, null);
            $statusPadrao = 1;
            $funcionariosPadroes = [];

            foreach ($listaConfiguracao as $config)
            {
                if ($config['codigo_tipo'] == 3)
                {
                    $statusPadrao = intval($config['valor']);
                }
                else
                {
                    $funcionariosPadroes[] = $config['valor'];
                }
            }

            $release = new releaseModel();
            $textoVinculado = new textoVinculadoModel();
            $participante = new participanteReleaseModel();

            $release->abreTransacao();

            try
            {
                $textoVinculado->insert(null,
                    [
                        'codigo' => $codigoTexto,
                        'id_entidade' => $codigoPessoaEntidadeAtual,
                        'texto' => $_POST['conteudo'],
                        'texto_sem_formatacao' => strip_tags($_POST['conteudo']),
                        'data_cadastro' => $this->DataHora()
                    ]);

                $release->insert(null,
                    [
                        'codigo' => $codigoRelease,
                        'id_entidade' => $codigoPessoaEntidadeAtual,
                        'nome' => $_POST['nome'],
                        'id_texto_vinculado' => $codigoTexto,
                        'id_status_release' => $statusPadrao,
                        'data_cadastro' => $this->DataHora(),
                        'ativo' => 1,
                    ]);

                $release->commit();

                if (count($funcionariosPadroes) > 0)
                {

                    foreach ($funcionariosPadroes as $funcParticipante)
                    {

                        $participante->insert(null,
                            [
                                'id_entidade' => $codigoPessoaEntidadeAtual,
                                'id_funcionario' => $funcParticipante,
                                'id_release' => $codigoRelease,
                                'data_cadastro' => $this->DataHora()
                            ]);
                    }
                }
                $url = $this->getEstadoUrl('/release/index_action');
                $this->setAlertMsg(retornoProcessoHelper::sucesso(null, null, $url));

            }
            catch (Exception $e)
            {
                echo $e->getMessage();
                $release->rollBack();
                retornoProcessoHelper::sucesso();
            }
        }
    }

    public function editar()
    {

        $codigoRelease = $this->descriptografaParametro($this->getParam('id'));

        $release = new releaseModel();
        $listaRelease = $release->dadosEditar(null, null, null, null, 'codigo =' . $codigoRelease, null, null, null);
        $dados['release'] = $listaRelease[0];

        $textoVinculado = new textoVinculadoModel();
        $texto = $textoVinculado->listaEditar(null, null, null, null, 'codigo =' . $listaRelease[0]['id_texto_vinculado'], null, null, null, null, null);
        $dados['conteudo'] = $texto;

        $participantes = new participanteReleaseModel();
        $listaParticipante = $participantes->listaParticipantes(null, null, null, null, 'gp_participanteRelease.id_release =' . $codigoRelease, null, null, null);
        $dados['participantes'] = $listaParticipante;

        $this->view('gestaoProjeto/release/editar', $dados);
    }

    public function alterar()
    {
        $this->VerificaAcao(63);

        $camposObrigatorios = [
            'nome' => 'Nome',
            'conteudo' => 'Conteúdo'
        ];
        $validacao = retornoProcessoHelper::validaCampoVazio($camposObrigatorios);

        if ($validacao == true)
        {
            $codigoRelease = $this->descriptografaParametro($this->getParam('id'));

            $release = new releaseModel();
            $codigoTextoVinculado = $release->read(null, ['id_texto_vinculado' => ''], null, null, 'codigo =' . $codigoRelease, null, null, null);
            $codigoTexto = $codigoTextoVinculado[0]['id_texto_vinculado'];
            $textoVinculado = new textoVinculadoModel();
            $release->abreTransacao();

            try
            {
                $dadosSolicitacao = [
                    'nome' => $_POST['nome'],
                    'ativo' => (isset($_POST['ativo'])) ? $_POST['ativo'] : 0
                ];

                //verifica se o usuario tem permissao de alterar o status da release
                if ($this->VerificaAction(64) == true)
                {
                    $dadosSolicitacao['id_status_release'] = $_POST['statusRelease'];
                }

                $release->update(null, $dadosSolicitacao, 'codigo =' . $codigoRelease);

                $textoVinculado->update(null, [
                    'texto' => trim($_POST['conteudo'], '\n'),
                    'texto_sem_formatacao' => strip_tags($_POST['conteudo']),
                    'data_cadastro' => $this->DataHora()
                ],
                    'codigo =' . $codigoTexto
                );

                $release->commit();

                $url = $this->getEstadoUrl('/release/index_action');
                $this->setAlertMsg(retornoProcessoHelper::sucesso(null, null, $url));

            }
            catch (Exception $e)
            {
                echo $e->getMessage();
                $release->rollBack();
                retornoProcessoHelper::sucesso();
            }
        }
    }

    public function getStatusRelease()
    {

        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $where = "id_entidade =" . $codigoPessoaEntidadeAtendente;

        $status = new statusReleaseModel();
        $lista = $status->lista(null, ['codigo' => '', 'nome' => ''], null, null, $where, null, 'codigo asc', null);

        echo json_encode($lista);
    }

    public function adicionarParticipante()
    {
        $this->VerificaAcao(63);

        $codigoRelease = $this->descriptografaParametro($this->getParam('id'));
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $participantes = $_POST['participante'];
        $verifica = new verificaModel();

        if (count($participantes) > 0)
        {
            $partipacao = new participanteReleaseModel();

            foreach ($participantes as $participante)
            {
                $participanteJaExiste = $verifica->DadosVerifica('gp_participanteRelease', "id_funcionario = {$participante} and id_release = {$codigoRelease}");

                if ($participanteJaExiste != true)
                {
                    $partipacao->insert(null,
                        [
                            'id_entidade' => $codigoPessoaEntidadeAtendente,
                            'id_funcionario' => $participante,
                            'id_release' => $codigoRelease,
                            'data_cadastro' => $this->DataHora()
                        ]
                    );
                }
            }
        }

        $url = $_SERVER['HTTP_REFERER'];
        $this->setAlertMsg(retornoProcessoHelper::sucesso(null, null, $url));
    }

    public function removerParticipante()
    {
        $this->VerificaAcao(63);

        $codigoParticipacao = $this->descriptografaParametro($this->getParam('participacao'));
        $participantes = new participanteReleaseModel();
        $participantes->delete('codigo =' . $codigoParticipacao);

        $urlAtual = $_SERVER['REQUEST_URI'];
        $this->setAlertMsg(retornoProcessoHelper::sucesso(null, 'Participante excluído com sucesso', $urlAtual));
    }

    public function itensDeRelease()
    {
        $_SESSION['retornoParaItensDeRelease'] = $_SERVER['HTTP_REFERER'];
        $codigo = $this->descriptografaParametro($this->getParam('release'));
        $where = "gp_release.codigo = " . $codigo;

        $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);

        if ($filtro['codigo'] != '')
        {
            $where .= ' and gp_tarefaGestaoProjeto.codigo =' . intval($filtro['codigo']);
        }
        else
        {
            if ($filtro['nome'] != '')
            {
                $where .= " and gp_tarefaGestaoProjeto.titulo LIKE '%" . addslashes($filtro['nome']) . "%' ";
            }

            if ($filtro['status'] != '')
            {
                $where .= ' and gp_statusTarefa.codigo =' . intval($filtro['status']);
            }

            if ($filtro['de'] != '' && $filtro['ate'] != '')
            {
                $ini_mes = $this->converteData->ConvDate($filtro['de']);
                $fim_mes = $this->converteData->ConvDate($filtro['ate']);
                $where .= " and date(gp_tarefaGestaoProjeto.data_cadastro) BETWEEN '{$ini_mes}' AND '{$fim_mes}'";
            }
        }

        if (!isset($filtro['status']))
        {
            $where .= ' and gp_statusTarefa.codigo = 1';
        }

        $tarefa = new tarefaModel();
        $listaTarefa = $tarefa->listaTarefa(null, null, null, null, $where, null, null, 30, null, null, null);

        $dados['listaTarefa'] = $listaTarefa;

        $this->view('gestaoProjeto/tarefa/itensDeRelease', $dados);
    }

    public function incluirItemTarefa()
    {
        $this->view('gestaoProjeto/tarefa/novoItemRelease');
    }

    public function excluirItemTarefa()
    {
        $codigo = $this->descriptografaParametro($this->getParam('cod'));

        $comentarioTarefa = new comentarioTarefaModel();
        $comentarioTarefa->delete('id_tarefa =' . $codigo);

        $participanteTarefa = new participanteTarefaModel();
        $participanteTarefa->delete('id_tarefa = ' . $codigo);
        $tarefa = new tarefaModel();
        $tarefa->delete('codigo =' . $codigo);
        $urlAtual = $_SERVER['REQUEST_URI'];
        $this->setAlertMsg(retornoProcessoHelper::sucesso(null, 'Item excluido com sucesso', $urlAtual));
    }

    public function alterarStatusMultiplosTarefas()
    {
        $modelTrazcao = new Model();

        if (count($_POST['mudarMultStatusTarefasRelease']) < 1 || !isset($_POST['mudarMultStatusTarefasRelease']))
        {
            $this->setAlertMsg(retornoProcessoHelper::erro(null, 'Selecione uma tarefa para continuar'));
        }
        else
        {
            $solicitacao = new solicitacaoModel();

            try
            {
                $modelTrazcao->abreTransacao();

                $listaCodigos = implode(',', $_POST['mudarMultStatusTarefasRelease']);
                $solicitacao->update(null, ['id_status_solicitacao' => $_POST['statusTarefas']], "codigo in({$listaCodigos})");

                $modelTrazcao->commit();
                $url = $_SERVER['HTTP_REFERER'];
                $this->setAlertMsg(retornoProcessoHelper::sucesso(null, null, $url));
            }
            catch (PDOException $e)
            {
                $modelTrazcao->rollBack();
                $this->setAlertMsg(retornoProcessoHelper::erro(null, "Não foi possível atualizar o status da Solicitação"));
            }
        }
    }
}