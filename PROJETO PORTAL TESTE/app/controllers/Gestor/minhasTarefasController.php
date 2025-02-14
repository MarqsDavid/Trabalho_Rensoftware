<?php

class minhasTarefas extends Controller
{

    public function index_action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = " gp_statusTarefa.codigo = 1 AND gp_tarefaGestaoProjeto.id_projeto != 43 AND gp_tarefaGestaoProjeto.testeConcluido = 0 AND gp_r.id_status_release = 3";
        $codigoFuncionario = $_SESSION['dataEntidade'][0]['codigoFuncionario'];

        if (! empty($filtro)) {
            $where = " gp_statusTarefa.codigo > 0 ";
            $filtro["filtro"] = trim($filtro["filtro"]);
            $conversao = new conversaoHelper();
            $codigoFiltro = ! empty($filtro["filtro"]) ? $conversao->soNumero($filtro["filtro"]) : null;

            if (! empty($codigoFiltro) && strlen($codigoFiltro) == strlen($filtro["filtro"])) {
                $where .= " AND (gp_tarefaGestaoProjeto.codigo = {$codigoFiltro} OR gp_tarefaGestaoProjeto.titulo LIKE '" . addslashes($codigoFiltro) . "%')";

                if ($filtro['releaseResultado'] > '0') {
                    $where .= ' AND gp_r.codigo =' . intval($filtro['releaseResultado']);
                }
            } else {
                if ($filtro['projeto'] != '') {
                    $where .= ($filtro['projeto'] == "2") ? ' AND gp_tarefaGestaoProjeto.id_projeto != 43 ' : ' AND gp_tarefaGestaoProjeto.id_projeto = ' . $filtro['projeto'];
                } else {
                    $where .= " AND gp_tarefaGestaoProjeto.id_projeto != 43 ";
                }

                if ($filtro['participantes'] != '') {
                    $where .= ' AND gp_participanteTarefa.id_funcionario =' . $filtro['participantes'];
                }

                if ($filtro['filtro'] != '') {
                    $caracteres = explode(' ', trim($filtro["filtro"]));
                    $whereFTemp = [];

                    foreach ($caracteres as $caractere) {
                        $whereFTemp[] = " (gp_tarefaGestaoProjeto.titulo LIKE '%" . addslashes($caractere) . "%') ";
                    }

                    $where .= empty($whereFTemp) ? "" : " AND (" . implode(' or ', $whereFTemp) . ") ";
                }

                if ($filtro['statusTarefa'] != '-1') {
                    $where .= ' AND gp_statusTarefa.codigo =' . intval($filtro['statusTarefa']);
                }

                if ($filtro['testeConcluido'] != '') {
                    $where .= ' AND gp_tarefaGestaoProjeto.testeConcluido =' . intval($filtro['testeConcluido']);
                } else {
                    $where .= " AND gp_tarefaGestaoProjeto.testeConcluido = 0 ";
                }

                if ($filtro['releaseResultado'] > '0') {
                    $where .= ' AND gp_r.codigo =' . intval($filtro['releaseResultado']);
                }

                if ($filtro['de'] != '' && $filtro['ate'] != '') {
                    $ini_mes = $this->converteData->ConvDate($filtro['de']);
                    $fim_mes = $this->converteData->ConvDate($filtro['ate']);

                    if ($filtro['statusTarefa'] == 3) {
                        $filtroStatus = intval($filtro['statusTarefa']) == 0 ? 1 : $filtro['statusTarefa'];
                        $where .= " AND date(gp_tarefaGestaoProjeto.fim_real) BETWEEN '{$ini_mes}' AND '{$fim_mes}'";
                    } else {
                        $where .= " AND date(gp_tarefaGestaoProjeto.data_cadastro) BETWEEN '{$ini_mes}' AND '{$fim_mes}'";
                    }
                }

                if ($filtro["statusReleaseResult"] > 0) {
                    $where .= " AND gp_r.id_status_release = " . $filtro["statusReleaseResult"];
                } else {
                    $where .= " AND gp_r.id_status_release = 3";
                }
            }
        }

        if (! $this->VerificaActionGestor(67)) {
            $where .= " AND gp_participanteTarefa.id_funcionario = {$codigoFuncionario}";
        }

        $tarefas = new tarefaModel();
        $listaTarefa = $tarefas->minhasTarefasUsuario(null, null, null, null, $where, null, null, 30);
        $dados['listaTarefa'] = $listaTarefa;

        $participanteTarefa = new participanteTarefaModel();
        $resultado = $participanteTarefa->listaParticipantesPopulaFiltro(null, null, null, null, null, null, null, null);
        $dados['participantes'] = $resultado;
        $dados['activeAba'] = 'activeAba';

        $this->view('Gestor/gestaoProjeto/tarefa/minhasTarefas', $dados);
    }

    public function editar()
    {
        $dados['tipoUsuario'] = $_SESSION['userData']['tipo_usuario'];

        $codigoTarefa = $this->descriptografaParametro($this->getParam('id'));
        
        $tarefa = new tarefaModel();
        $listaTarefa = $tarefa->dadosEditar(null, null, null, null, 'gp_tarefaGestaoProjeto.codigo =' . $codigoTarefa, null, null, null);
        $dados['tarefa'] = $listaTarefa[0];

        $textoVinculado = new textoVinculadoModel();
        $texto = $textoVinculado->listaEditar(null, null, null, null, 'codigo =' . $listaTarefa[0]['id_texto_vinculado'], null, null, null, null, null);
        $dados['conteudo'] = $texto;

        $participantes = new participanteTarefaModel();
        $listaParticipante = $participantes->listaParticipantes(null, null, null, null, 'gp_participanteTarefa.id_tarefa =' . $codigoTarefa, null, null, null);
        $dados['listaParticipante'] = array_column($listaParticipante, 'codigoParticipante');

        $comentarios = new comentarioTarefaModel();
        $listaComentarios = $comentarios->consultaComentarios(null, null, null, null, 'gp_comentarioTarefa.id_tarefa =' . $codigoTarefa, null, 'codigo desc', null);
        $dados['comentarios'] = $listaComentarios;
        
        $colunas = [
            "gp_anexoSolicitacao.*" => "",
            "funcionario.codigo as funcionarioCodigo" => "",
            "funcionario.nome as funcionarioNome" => "",
        ];
        $join = "LEFT JOIN funcionario ON funcionario.codigo = gp_anexoSolicitacao.id_funcionario";
        $anexos = new anexoSolicitacaoModel();
        $listaAnexos = $anexos->lista(null, $colunas, null, $join, 'gp_anexoSolicitacao.id_solicitacao =' . $dados["tarefa"]["id_solicitacao"], null, 'gp_anexoSolicitacao.codigo desc', null);
        $dados['anexos'] = $listaAnexos;


        
        
        $this->view('Gestor/gestaoProjeto/tarefa/minhasTarefasEditar', $dados);
    }

    public function tarefaAlterar()
    {
        $gestorSession = new GestorSession();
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
        //$responsalvelTarefa = $listaParticipante[3];
        $dadosSolicitacao = ["id_participanteConcluiu" => 0];

    
        $dadosSolicitacao['fim_real'] = ($_POST['statusTarefa'] == 3) ? date('Y-m-d') : null;
        $dadosSolicitacao['id_participanteConcluiu'] = ($_POST['statusTarefa'] == 3) ? $_SESSION['dataEntidade'][0]['codigoFuncionario'] : null;
        // Verifica se o usuário tem permissão (ação com código 67) para alterar o status da tarefa
        
        
        if ($this->VerificaActionGestor(66) == true)
        {  
             // Se tem permissão, atribui o status da tarefa recebido por POST à chave 'id_status_tarefa' em $dadosSolicitacao
            $dadosSolicitacao['id_status_tarefa'] = $_POST['statusTarefa'];
        }
        // Verifica se o código do funcionário atual na sessão não está na lista de participantes
        if (! in_array($_SESSION['dataEntidade'][0]['codigoFuncionario'], $listaParticipante)) {
            // Se o código do funcionário não está na lista, remove a chave 'id_participanteConcluiu' de $dadosSolicitacao
            unset($dadosSolicitacao['id_participanteConcluiu']);
        } else {
            // Se o código do funcionário está na lista
            if ($_POST['statusTarefa'] == 3) {
                // Verifica se o código do funcionário que concluiu a tarefa em $dadosSolicitacao é diferente do código do funcionário atual na sessão
                if (intval($dadosSolicitacao['id_participanteConcluiu']) != $_SESSION['dataEntidade'][0]['codigoFuncionario']) {
                     // Se são diferentes, atribui o código do funcionário atual na sessão à chave 'id_participanteConcluiu' em $dadosSolicitacao
                    $dadosSolicitacao['id_participanteConcluiu'] = $_SESSION['dataEntidade'][0]['codigoFuncionario'];
                }
            }
        }
        if (isset($_POST['testeConcluido'])) {
            $dadosSolicitacao['testeConcluido'] = $_POST['testeConcluido'];
        }
        $textoVinculado = new textoVinculadoModel();
        $textoConteudo = $textoVinculado->read(null, [
            'texto' => ''
        ], null, null, 'codigo =' . $codigoTexto, null, null, null);
        $codigoConteudo = $textoConteudo[0]['texto'];

        $tarefa = new tarefaModel();
        $listaTarefa = $tarefa->dadosEditar(null, null, null, null, 'gp_tarefaGestaoProjeto.codigo =' . $codigoTarefa, null, null, null);
        $tarefa->abreTransacao();

    
        try {
            $tarefa->update(null, $dadosSolicitacao, ' codigo =' . $codigoTarefa);
            $textoVinculado->update(null, [
                'texto' => trim($codigoConteudo, '\n'),
                'texto_sem_formatacao' => strip_tags($codigoConteudo)
            ], 'codigo =' . $codigoTexto);

            
            $tarefa->commit();
            $url = $this->getEstadoUrl('/minhasTarefas/index_action');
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

}