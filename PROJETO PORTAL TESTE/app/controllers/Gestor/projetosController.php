<?php

ini_set('display_startup_errors', 1);
ini_set('display_errors', 1);
error_reporting(1);

class projetos extends Controller
{
    private function filtros($queryString)
    {
        $filtroProjeto = $queryString;
        $where = "gp_projeto.codigo > 0 AND gp_projeto.ativo != 2";

        if ($filtroProjeto)
        {
            if (!empty($filtroProjeto["filtro"]))
            {
                $filtroProjeto["filtro"] = trim($filtroProjeto["filtro"]);

                $conversor = new conversaoHelper();
                $filtroCodigo = $conversor->soNumero($filtroProjeto["filtro"]);

                if (!empty($filtroCodigo))
                {
                    $where = "gp_projeto.codigo = {$filtroCodigo}";
                }
                else
                {
                    $caracteres = explode(' ', $filtroProjeto["filtro"]);
                    $whereFTemp = [];

                    foreach ($caracteres as $caractere)
                    {
                        $whereFTemp[] = "(gp_projeto.nome LIKE '%" . addslashes($caractere) . "%')";
                    }

                    $where .= empty($whereFTemp) ? "" : " AND (" . implode(' or ', $whereFTemp) . ")";
                }
            }

            if ($filtroProjeto["ativo"] != '')
            {
                $where .= " and gp_projeto.ativo = {$filtroProjeto['ativo']}";
            }

            if ($filtroProjeto["grupoProjeto"] != '')
            {
                $where .= " and gp_projeto.id_grupo_projeto = {$filtroProjeto["grupoProjeto"]}";
            }

            if ($filtroProjeto["tipoProjeto"] != '')
            {
                $where .= " and gp_projeto.id_tipo_projeto = {$filtroProjeto["tipoProjeto"]}";
            }

            if ($filtroProjeto["responsavel"] != '')
            {
                $where .= " and gp_projeto.id_responsavel = {$filtroProjeto["responsavel"]}";
            }

            if ($filtroProjeto["dataCadastroInicio"] != '' && $filtroProjeto["dataCadastroFinal"] != '')
            {
                $where .= " and date(gp_projeto.data_cadastro) >= '{$this->converteData->ConvDate($filtroProjeto["dataCadastroInicio"])}' AND date(gp_projeto.data_cadastro) <= '{$this->converteData->ConvDate($filtroProjeto["dataCadastroFinal"])}'";
            }

            //ordenacao dos resultados
            if ($filtroProjeto['ordenacao'] == 1)
            {
                $ordenacao = "gp_projeto.codigo DESC";
            }
            else if ($filtroProjeto['ordenacao'] == 2)
            {
                $ordenacao = "gp_projeto.codigo ASC";
            }
        }
        else
        {
            $where = "gp_projeto.ativo = 1";
            $ordenacao = 'gp_projeto.codigo desc';
        }

        //veriica se é para exibir apenas solicitacoes da entidade logada no sistema ou se é para exibir atedimento de todas as entidades
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $where .= " AND gp_projeto.id_entidade = {$codigoPessoaEntidadeAtendente} ";

        return ['where' => $where, 'ordenacao' => $ordenacao];
    }

    public function index_Action()
    {
        $filtroRelease = $this->getQueryStrinParametro($_SERVER['REQUEST_URI'])['filtro'];
        $filtrosPesquisa = $this->filtros($filtroRelease);
        $where = $filtrosPesquisa['where'];

        $projeto = new projetoModel();
        $listaProjeto = $projeto->listaProjeto(null, null, null, null, $where, null, null, 15);
        $dados['projetos'] = $listaProjeto;

        $this->view('Gestor/gestaoProjeto/projeto/lista', $dados);
    }

    public function novo()
    {
        return $this->view("Gestor/gestaoProjeto/projeto/novo");
    }

    public function gravar()
    {
        $gestorSession = new GestorSession();

        if (!$this->VerificaActionGestor(59))
        {
            echo $gestorSession->toastErro("Atenção", "Você não tem permissão para ação", 4000)->toastShow();
            exit;
        }

        $camposObrigatorios = [
            'nome',
            'grupoProjeto',
            'tipoProjeto',
            'responsavel',
            'conteudo'
        ];
        $validacao = [];

        foreach ($_POST as $index => $item)
        {
            if (empty($item))
            {
                if (in_array($index, $camposObrigatorios))
                {
                    array_push($validacao, $index);
                }
            }
        }

        if (!empty($validacao))
        {
            echo $gestorSession->toastErro("Atenção", "Falha, informações incompletas", 4000)->camposErros($validacao)->toastShow();
            exit;
        }

        $codigoPessoaEntidadeAtual = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $codigoProjeto = $this->codigoMax('gp_projeto') + 1;
        $codigoTexto = $this->codigoMax('gp_textoVinculado') + 1;

        //consulta configuracoes para saber quais funcionarios serao vinculados automaticamente no projeto
        $configuracao = new configuracaoGestaoProjetoModel();
        $listaConfiguracao = $configuracao->lista(null, null, null, null, 'codigo_tipo in (4) and id_entidade = ' . $codigoPessoaEntidadeAtual, null, null, null);
        $funcionariosPadroes = [];

        foreach ($listaConfiguracao as $config)
        {
            if ($config['codigo_tipo'] == 4)
            {
                $funcionariosPadroes[] = $config['valor'];
            }
        }

        $projeto = new projetoModel();
        $textoVinculado = new textoVinculadoModel();

        $projeto->abreTransacao();

        try
        {
            $textoVinculado->insert(null, [
                'codigo' => $codigoTexto,
                'id_entidade' => $codigoPessoaEntidadeAtual,
                'texto' => $_POST['conteudo'],
                'texto_sem_formatacao' => strip_tags($_POST['conteudo']),
                'data_cadastro' => $this->DataHora()
            ]);

            $projeto->insert(null, [
                'codigo' => $codigoProjeto,
                'id_entidade' => $codigoPessoaEntidadeAtual,
                'id_grupo_projeto' => $_POST['grupoProjeto'],
                'id_tipo_projeto' => $_POST['tipoProjeto'],
                'id_responsavel' => $_POST['responsavel'],
                'id_texto_vinculado' => $codigoTexto,
                'nome' => $_POST['nome'],
                'publico' => (isset($_POST['publico'])) ? $_POST['publico'] : 0,
                'ativo' => 1,
                'data_cadastro' => $this->DataHora()
            ]);

            $projeto->commit();

            if (count($funcionariosPadroes) > 0)
            {
                foreach ($funcionariosPadroes as $funcParticipante)
                {
                    $participante = new participanteProjetoModel();
                    $participante->insert(null, [
                        'id_entidade' => $codigoPessoaEntidadeAtual,
                        'id_pessoa' => $funcParticipante,
                        'tipo' => 6,
                        'id_projeto' => $codigoProjeto,
                        'data_cadastro' => $this->DataHora()
                    ]);
                }
            }

            $url = "/Gestor/projetos/index/" . date("Y") . "/171";
            echo $gestorSession->toastSucesso("Sucesso", "Projeto gravado com sucesso")->redirect($url)->toastShow();
            exit;
        }
        catch (Exception $e)
        {
            $projeto->rollBack();
            echo $gestorSession->toastErro("Atenção", "Falha, ao tentar gravar projeto", 4000)->toastShow();
            exit;
        }
    }

    public function editar()
    {
        $codigoProjeto = $this->descriptografaParametro($this->getParam('id'));

        $projeto = new projetoModel();
        $listaProjeto = $projeto->lista(null, null, null, null, 'codigo =' . $codigoProjeto, null, null, null);
        $dados['projeto'] = $listaProjeto[0];

        $textoVinculado = new textoVinculadoModel();
        $texto = $textoVinculado->lista(null, null, null, null, 'codigo =' . $listaProjeto[0]['id_texto_vinculado'], null, null, null, null, null);
        $dados['conteudo'] = $texto;

        $participantes = new participanteProjetoModel();
        $listaParticipante = $participantes->listaParticipantes(null, null, null, null, 'gp_relPessoaProjeto.id_projeto =' . $codigoProjeto, null, null, null);
        $dados['participantes'] = $listaParticipante;

        $this->view('Gestor/gestaoProjeto/projeto/editar', $dados);
    }

    public function alterar()
    {
        $gestorSession = new GestorSession();

        if (!$this->VerificaActionGestor(60))
        {
            echo $gestorSession->toastErro("Atenção", "Você não tem permissão para ação", 4000)->toastShow();
            exit;
        }

        $camposObrigatorios = [
            'nome',
            'grupoProjeto',
            'tipoProjeto',
            'responsavel',
            'conteudo'
        ];
        $validacao = [];

        foreach ($_POST as $index => $item)
        {
            if (empty($item))
            {
                if (in_array($index, $camposObrigatorios))
                {
                    array_push($validacao, $index);
                }
            }
        }

        if (!empty($validacao))
        {
            echo $gestorSession->toastErro("Alerta", "Falha campos vazios", 4000)->camposErros($validacao)->toastShow();
            exit;
        }

        $codigoProjeto = $this->descriptografaParametro($this->getParam('id'));

        $projeto = new projetoModel();
        $codigoTextoVinculado = $projeto->read(null, ['id_texto_vinculado' => ''], null, null, "codigo = {$codigoProjeto}", null, null, null);
        $codigoTexto = $codigoTextoVinculado[0]['id_texto_vinculado'];

        $textoVinculado = new textoVinculadoModel();
        $projeto->abreTransacao();

        try
        {
            $_POST['publico'] = empty($_POST['publico']) ? 0 : $_POST['publico'];
            $_POST['ativo'] = empty($_POST['ativo']) ? 0 : $_POST['ativo'];

            $projeto->update(null, [
                'id_grupo_projeto' => $_POST['grupoProjeto'],
                'id_tipo_projeto' => $_POST['tipoProjeto'],
                'id_responsavel' => $_POST['responsavel'],
                'nome' => $_POST['nome'],
                'publico' => $_POST['publico'],
                'ativo' => $_POST['ativo']
            ],
                "codigo = {$codigoProjeto}"
            );


            $textoVinculado->update(null,
                [
                    'texto' => trim($_POST['conteudo'], '\n'),
                    'texto_sem_formatacao' => strip_tags($_POST['conteudo']),
                    'data_cadastro' => $this->DataHora()
                ], 'codigo =' . $codigoTexto);

            $projeto->commit();

            $url = $this->getEstadoUrl('/projetos/index_action');
            echo $gestorSession->toastSucesso("Sucesso", "Projeto gravado com sucesso")->redirect($url)->toastShow();
            exit;
        }
        catch (Exception $e)
        {
            $projeto->rollBack();
            echo $gestorSession->toastErro("Alerta", "Falha ao tentar gravar projeto", 4000)->toastShow();
            exit;
        }
    }

    public function excluir()
    {
        $gestorSession = new GestorSession();

        if (!$this->VerificaActionGestor(61))
        {
            echo $gestorSession->toastErro("Atenção", "Você não tem permissão para ação", 4000)->toastShow();
            exit;
        }

        $codigo = $this->descriptografaParametro($this->GetParam("id"));

        try
        {
            $projetoModel = new projetoModel();
            $projetoModel->update(null, ["ativo" => 2], "codigo = {$codigo}");

            $url = $this->getEstadoUrl('/projetos/index_action');
            echo $gestorSession->toastSucesso("Sucesso", "Projeto removido com sucesso")->redirect($url)->toastShow();
            exit;
        }
        catch (Exception $e)
        {
            echo $gestorSession->toastErro("Alerta", "Falha ao tentar remover projeto", 4000)->toastShow();
            exit;
        }
    }

    public function getRelease()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);
        $where = "gp_release.ativo = 1";
        $where .= " and gp_release.id_projeto =" . $this->descriptografaParametro($filtro['idProjeto']);

        if ($filtro['status'] != '')
        {
            $where .= " and gp_release.id_status_release =" . $filtro['status'];
        }

        $orderBy = 'codigo desc';

        $release = new releaseModel();
        $listaRelease = $release->listaRelease(null, null, null, null, $where, null, $orderBy, null, 10, $filtro['pag'], null);

        foreach ($listaRelease['dados'] as $chave => $itens)
        {
            $listaRelease['dados'][$chave]['codigo_criptografado'] = $this->criptografaParametro($itens['codigo']);
        }

        echo json_encode($listaRelease);
    }

    public function getTarefa()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);
        $where = "";

        if ($filtro['tipo'] == 'codigo')
        {
            if (intval($filtro['defineCampoBuscaTarefaCampo']))
            {
                $where .= "gp_tarefaGestaoProjeto.id_solicitacao = " . intval($filtro['defineCampoBuscaTarefaCampo']);
            }
            else
            {
                $where .= "gp_tarefaGestaoProjeto.codigo < 0";
            }

            if ($filtro['status'] != '')
            {
                $where .= " and gp_tarefaGestaoProjeto.id_status_tarefa =" . $filtro['status'];
            }
        }
        else
        {
            $where = "gp_tarefaGestaoProjeto.id_release =" . $this->descriptografaParametro($filtro['idRelease']);

            if ($filtro['status'] != '')
            {
                $where .= " and gp_tarefaGestaoProjeto.id_status_tarefa =" . $filtro['status'];
            }

            if ($filtro['defineCampoBuscaTarefaCampo'] != '')
            {
                $caracteres = explode(' ', $filtro["defineCampoBuscaTarefaCampo"]);
                $whereFTemp = [];

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "(gp_tarefaGestaoProjeto.titulo LIKE '%" . addslashes($caractere) . "%')";
                }

                $where .= empty($whereFTemp) ? "" : " and (" . implode(' and ', $whereFTemp) . ")";
            }
        }

        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $where .= " and gp_tarefaGestaoProjeto.id_entidade =" . $codigoPessoaEntidadeAtendente;
        $orderBy = 'codigo desc';

        $tarefa = new tarefaModel();
        $listaTarefa = $tarefa->listaTarefa(null, null, null, null, $where, null, $orderBy, null, 50, $filtro['pag'], null);

        foreach ($listaTarefa['dados'] as $chave => $itens)
        {
            $listaTarefa['dados'][$chave]['codigo_criptografado'] = $this->criptografaParametro($itens['codigo']);

            if ($listaTarefa['dados'][$chave]['participantes'] == '')
            {
                $listaTarefa['dados'][$chave]['participantes'] = 'Nenhum participante vinculado';
            }
        }

        echo json_encode($listaTarefa);
    }

    public function getGrupoProjeto()
    {
        $codigoPessoaEntidadeAtual = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $where = "id_entidade =" . $codigoPessoaEntidadeAtual;
        $orderBy = 'codigo desc';

        $grupoProjeto = new grupoProjetoModel();
        $listaGrupoProjeto = $grupoProjeto->lista(null, null, null, null, $where, null, $orderBy, null);

        echo json_encode($listaGrupoProjeto);
    }

    public function getTipoProjeto()
    {
        $codigoPessoaEntidadeAtual = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $where = "id_entidade =" . $codigoPessoaEntidadeAtual;
        $orderBy = 'codigo desc';

        $tipoProjeto = new tipoProjetoModel();
        $listaTipoProjeto = $tipoProjeto->lista(null, null, null, null, $where, null, $orderBy, null);

        echo json_encode($listaTipoProjeto);
    }

    public function removerParticipante()
    {
        $gestorSession = new GestorSession();

        if (!$this->VerificaActionGestor(60))
        {
            echo $gestorSession->toastErro("Atenção", "Você não tem permissão para ação", 4000)->toastShow();
            exit;
        }

        $codigoParticipacao = $this->descriptografaParametro($this->getParam('participacao'));
        $participantes = new participanteProjetoModel();
        $participantes->delete('codigo =' . $codigoParticipacao);

        $urlAtual = $_SERVER['HTTP_REFERER'];
        echo $gestorSession->toastSucesso("Sucesso", "Participante excluído com sucesso")->redirect($urlAtual)->toastShow();
    }

    public function adicionarParticipante()
    {
        $gestorSession = new GestorSession();

        if (!$this->VerificaActionGestor(60))
        {
            echo $gestorSession->toastErro("Atenção", "Você não tem permissão para ação", 4000)->toastShow();
            exit;
        }

        $codigoProjeto = $this->descriptografaParametro($this->getParam('id'));
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $participantes = $_POST['participante'];
        $verifica = new verificaModel();

        $tipo = $this->getParam('tipo');

        if (count($participantes) > 0)
        {
            $partipacao = new participanteProjetoModel();

            foreach ($participantes as $participante)
            {
                $participanteJaExiste = $verifica->DadosVerifica('gp_relPessoaProjeto', "id_pessoa = {$participante} and tipo = {$tipo} and id_projeto = {$codigoProjeto}");

                if ($participanteJaExiste != true)
                {
                    $partipacao->insert(null,
                        [
                            'id_entidade' => $codigoPessoaEntidadeAtendente,
                            'id_pessoa' => $participante,
                            'tipo' => $tipo,
                            'id_projeto' => $codigoProjeto,
                            'data_cadastro' => $this->DataHora()
                        ]
                    );
                }
            }
        }

        echo $gestorSession->toastSucesso("Sucesso", "Participante adicionado com sucesso")->redirect($_SERVER['HTTP_REFERER'])->toastShow();
    }

    public function getSolicitacao()
    {
        $filtroPesquisa = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);
        $limite = 20;
        $lista = [];
        $where = "ativo = 1";

        if ($filtroPesquisa['nome'] != '')
        {
            $caracteres = explode(' ', $filtroPesquisa['nome']);
            $whereFTemp = [];

            foreach ($caracteres as $caractere)
            {
                $whereFTemp[] = "(gp_solicitacao.nome LIKE '%" . addslashes($caractere) . "%')";
            }

            if (intval($filtroPesquisa['nome']))
            {
                $where .= " and gp_solicitacao.codigo =" . $codigo = intval($caractere);
            }
            else
            {
                $where .= empty($whereFTemp) ? "" : " and (" . implode(' and ', $whereFTemp) . ")";
            }

            $limite = null;
        }

        if ($filtroPesquisa['codigo'])
        {
            $where = "gp_solicitacao.codigo =" . $codigo = $filtroPesquisa['codigo'];
        }

        $solicitacoes = new solicitacaoModel();
        $lista = $solicitacoes->dadosListar(null, null, null, null, $where, null, 'codigo desc', $limite);

        foreach ($lista as $key => $valor)
        {
            $lista[$key]['nome'] = $valor['codigo'] . ' - ' . $valor['nome'];
        }

        echo json_encode($lista);
    }

    public function getProjetos()
    {
        $where = "id_entidade = " . $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];

        $projeto = new projetoModel();
        $lista = $projeto->lista(null, ['codigo' => '', 'nome' => ''], null, null, $where, null, 'codigo asc', null);

        echo json_encode($lista);
    }
}