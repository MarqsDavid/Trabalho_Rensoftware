<?php

// ini_set('display_startup_errors', 1); ini_set('display_errors', 1); error_reporting(1);

class notasDeVersao extends Controller
{
    public function index_Action()
    {
        return $this->listar();
    }

    public function mostrarItensDeNotaDeVersao() // master detelhes de notas de veresão aqui messe  método
    {
        $codigo = $this->descriptografaParametro($this->getParam('item'));
        $notaItemDeVersaoModel = new notaItemDeVersaoModel();

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($this->auth->userData('email'), 'VISIALIZAÇÃO DO DETALHE DO ITEM', $acao = 'CÓDIGO DO ITEM DA NOTA DE VERSÃO: ' . $this->descriptografaParametro($this->getParam('item')));

        $where = "gp_itemNotaVersao.codigo > 0 and gp_itemNotaVersao.codigo = " . $codigo;
        $mostrarMasterDetalhes = $notaItemDeVersaoModel->listaItemNotaBuscar(null, null, null, null, $where, null, null, null);

        $dados['buscaFiltro'] = $mostrarMasterDetalhes;

        $this->view('notaDeVersao/masterDetalhesItens', $dados);
    }

    public function listar()
    {
        $filtroBusca = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = "codigo > 0";

        $conversor = new conversaoHelper();
        $codigoBusca = !empty($filtroBusca['filtro']) ? $conversor->soNumero($filtroBusca["filtro"]) : null;

        if (!empty($codigoBusca))
        {
            $where .= " AND codigo = {$codigoBusca}";
        }
        else
        {
            $caracteres = explode(' ', $filtroBusca['filtro']);
            $whereFTemp = [];

            foreach ($caracteres as $caractere)
            {
                $whereFTemp[] = "(titulo LIKE '%" . addslashes($caractere) . "%')";
            }

            $wImplodeWhere = (count($whereFTemp) < 1) ? "" : implode(' or ', $whereFTemp);
            $where .= " AND ({$wImplodeWhere})";

            if (!empty($filtroBusca['de']))
            {
                $dataInicial = conversaoHelper::convDataAmericano($filtroBusca['de']);
                $where .= " AND date(data_publicacao) >= '{$dataInicial}' ";
            }

            if (!empty($filtroBusca['ate']))
            {
                $dataFinal = conversaoHelper::convDataAmericano($filtroBusca['ate']);
                $where .= " AND date(data_publicacao) <= '{$dataFinal}' ";
            }
        }

        $notaDeVersaoModel = new notaDeVersaoModel();
        $lista = $notaDeVersaoModel->listaVersoes(null, null, null, null, $where, null, null, null);
        $dados['lista'] = $lista;

        $codigoFuncionario = $this->authUserData("codigoFuncionario");

        $filaEmailsModel = new filaEmailsGestorModel();
        $filasDisparoEmail = $filaEmailsModel->ConsultaFilasEmAndamento(" codigo_funcionario = {$codigoFuncionario} AND status = 1 ");

        if (isset($filasDisparoEmail[0]))
        {
            $dados["filas_disparo_email"] = $filasDisparoEmail[0]["total"];
        }
        else
        {
            $dados["filas_disparo_email"] = "0";
        }

        $this->view('Gestor/gestaoProjeto/notaDeVersao/index', $dados);
    }

    public function novo()
    {
        $this->view('Gestor/gestaoProjeto/notaDeVersao/novo');
    }

    public function gravar()
    {
        $gestorSession = new GestorSession();

        if (!$this->VerificaActionGestor(53))
        {
            echo $gestorSession->toastErro("Atenção", "Você não tem permissão para ação", 4000)->toastShow();
            exit;
        }

        $gestorSession = new GestorSession();

        if (empty($_POST["titulo"]))
        {
            echo $gestorSession->toastErro("Atenção", "O campos título não foi informado", 4000)->toastShow();
            exit;
        }

        try
        {
            $ultimoIdnota = $this->codigoMax('gp_notaVersao') + 1;

            $notaDeVersaoModel = new notaDeVersaoModel();
            $notaDeVersaoModel->insert(null, [
                'codigo' => $ultimoIdnota,
                'titulo' => $_POST['titulo'],
                'observacao' => $_POST['observacao'],
                'data_publicacao' => null,
                'data_cadastro' => null,
                'data_atualizacao' => null,
                'status' => 0,
            ]);

            $url = "/Gestor/notasDeVersao/listar/" . date('Y') . "/172";
            echo $gestorSession->toastSucesso("Sucesso", "Nota de versão registrada com sucesso")->redirect($url)->toastShow();
            exit;
        }
        catch (\Exception $e)
        {
            echo $gestorSession->toastErro("Atenção", "Falha ao tentar gravar nota de versão", 4000)->toastShow();
            exit;
        }
    }

    public function editar()
    {
        $notaDeVersaoModel = new notaDeVersaoModel();
        $codigo = $this->descriptografaParametro($this->GetParam('cod'));
        $editarVersao = $notaDeVersaoModel->listaEditar(null, null, null, null, 'codigo = ' . $codigo, null, null, null);
        $dados['editarVersao'] = $editarVersao;
        $this->view('Gestor/gestaoProjeto/notaDeVersao/editar', $dados);
    }

    public function enviaEmailParaUsuario()
    {
        $codigoNota = $this->descriptografaParametro($this->GetParam('codigo'));

        $where = "codigo > 0 and tipo_entidade = 1 and status = 1";
        $usuario = new usuarioModel();
        $resultadoUsuarios = $usuario->consultaUsuarioAll(null, null, null, null, $where, null, null, null);

        $notaDeVersaoModel = new notaDeVersaoModel();
        $dadosNotasDeVersao = $notaDeVersaoModel->listaEditar(null, null, null, null, 'codigo = ' . $codigoNota . ' and status = 1', null, null, null)[0];
        $dados['dadosNotaDeVersao'] = $dadosNotasDeVersao;
        $dados['dadosNotaDeVersao']['textoEmail'] = ($this->GetParam('texto') != "semTextoNoMomento") ? $this->GetParam('texto') : "";

        if (empty($dados['dadosNotaDeVersao']['textoEmail']) && !empty($_POST["texto"]))
        {
            $dados['dadosNotaDeVersao']['textoEmail'] = $_POST["texto"];
        }

        $renderiza = new renderHtmlHelper();
        $conteudo = $renderiza->render('templateEmail/gestaoProjeto/emailNotaVersao', $dados);

        $enviaEmailUsuarios = new emailHelper();

        $listaEmail = array_column($resultadoUsuarios, 'email');
        $msg = "Iniciado o envio de e-mails da nota de versão";

        $this->MqttNotifica($msg, 1);
        AsyncHelper::Start();

        $emailsComFalha = [];

        $filaModel = new filaEmailsGestorModel();
        $filaModel->Gravar([
            "status" => 1,
            "nome" => "Envio de e-mail de Nota de Versão " . date("d/m/Y H:i:s"),
            "inicio_envio" => date("Y-m-d H:i:s"),
            "tamanho" => count($listaEmail),
        ]);

        $codigoFila = $filaModel->codigoMax("fila_controle");

        try
        {
            foreach ($listaEmail as $value)
            {
                $validaEnvioEmail = $enviaEmailUsuarios
                    ->setDestinatarios($value)
                    ->setRemetente('info@rensoftware.com.br')
                    ->setAssunto('Nota de versão')
                    ->setMensagem($conteudo)
                    ->enviarSmtp();

                if (!$validaEnvioEmail)
                {
                    $emailsComFalha[] = $value;
                }
            }

            $filaModel->Atualizar(["status" => 2, "fim_envio" => date("Y-m-d H:i:s")], " codigo = {$codigoFila} ");
        }
        catch (\Exception $e)
        {
            $filaModel->Atualizar(["status" => 3, "fim_envio" => date("Y-m-d H:i:s")], " codigo = {$codigoFila} ");
        }

        $quantidadeEmailsComFalha = count($emailsComFalha);
        $situacao = 1;
        $msg = "Finalizado envio de e-mails da nota de versão";

        if ($quantidadeEmailsComFalha > 0)
        {
            $situacao = 2;
            $msg = "Finalizado envio de e-mails, {$quantidadeEmailsComFalha} e-mail(s) não foram enviados pois apresentaram falha";
        }

        $this->MqttNotifica($msg, $situacao);
        AsyncHelper::Finish();
    }

    public function update()
    {
        $gestorSession = new GestorSession();

        if (!$this->VerificaActionGestor(54))
        {
            echo $gestorSession->toastErro("Atenção", "Você não tem permissão para ação", 4000)->toastShow();
            exit;
        }

        $codigo = $this->descriptografaParametro($this->GetParam('cod'));

        if (empty($_POST["titulo"]))
        {
            echo $gestorSession->toastErro("Atenção", "O campos título não foi informado", 4000)->toastShow();
            exit;
        }
        else if ($_POST["status"] == "")
        {
            echo $gestorSession->toastErro("Atenção", "O campos status não foi informado", 4000)->toastShow();
            exit;
        }
        else
        {
            if ($_POST["status"] == "1" && empty($_POST["data_publicacao"]))
            {
                echo $gestorSession->toastErro("Atenção", "A data de publicação não foi informada", 4000)->toastShow();
                exit;
            }
        }

        try
        {
            $dados = [
                'titulo' => $_POST['titulo'],
                'observacao' => $_POST['observacao'],
                'status' => $_POST['status']
            ];

            if (!empty($_POST["data_publicacao"]) && $_POST["status"] == "1")
            {
                $dados["data_publicacao"] = conversaoHelper::convDataAmericano($_POST["data_publicacao"]);
            }

            $notaDeVersaoModel = new notaDeVersaoModel();
            $notaDeVersaoModel->update(null, $dados, 'codigo = ' . $codigo);

            $url = "/Gestor/notasDeVersao/listar/" . date('Y') . "/172";
            echo $gestorSession->toastSucesso("Sucesso", "Nota de versão atualizada com sucesso")->redirect($url)->toastShow();
            exit;
        }
        catch (\Exception $e)
        {
            echo $gestorSession->toastErro("Atenção", "Falha ao tentar atualizar nota de versão", 4000)->toastShow();
            exit;
        }
    }

    public function excluir()
    {
        $gestorSession = new GestorSession();

        if (!$this->VerificaActionGestor(54))
        {
            echo $gestorSession->toastErro("Atenção", "Você não tem permissão para ação", 4000)->toastShow();
            exit;
        }

        // FILTROS PARA MOSTRAR OS REGISTROS A SEREM DELETADOS
        $codigo = $this->descriptografaParametro($this->GetParam('cod'));
        // FIM - FILTROS PARA MOSTRAR OS REGISTROS A SEREM DELETADOS

        // MOSTRANDO OS VALORES PARA SEREM DELETADOS
        $notaDeVersaoModel = new notaDeVersaoModel();
        // FIM - MOSTRANDO OS VALORES PARA SEREM DELETADOS

        // SELECIONANDO OS ITENS DE VERSÃO PARA SEREM DELETADOS
        $where = "codigo > 0 and Id_nota_versao = " . $codigo;
        $notaItemDeVersaoModel = new notaItemDeVersaoModel();
        $deletandoItensDaNota = $notaItemDeVersaoModel->listaItemNotaDelete(null, null, null, null, $where, null, null, null);

        if (!empty($deletandoItensDaNota))
        {
            $codigosTextosVinculados = implode(',', array_column($deletandoItensDaNota, 'Id_texto_vinculado'));
            // FIM - SELECIONANDO OS ITENS DE VERSÃO PARA SEREM DELETADOS
            // DELETANDO TODOS OS TEXTOS VINCULADOS AOS ITENS DE VERSÃO
            $textoVinculadoModel = new textoVinculadoModel();
            $whereTextoVinculado = "codigo > 0 and codigo in({$codigosTextosVinculados})";
            $textoVinculadoModel->delete($whereTextoVinculado);
            // FIM - DELETANDO TODOS OS TEXTOS VINCULADOS AOS ITENS DE VERSÃO
        }

        // DELETANDO DOS OS ITENS DA NOTA RESPECTIVA CLICADA
        $notaItemDeVersaoModel->delete('codigo > 0 and Id_nota_versao = ' . $codigo);
        // FIM - DELETANDO DOS OS ITENS DA NOTA RESPECTIVA CLICADA

        // DELETANDO A NOTA DE VERSÃO SELECIONADA
        $notaDeVersaoModel->delete('codigo > 0 and codigo = ' . $codigo);
        // FIM - DELETANDO A NOTA DE VERSÃO SELECIONADA

        echo $gestorSession->toastSucesso("Sucesso", "Nota de versão removida com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
        exit;
    }


    public function retornaNotaVersao()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = "codigo > 0 and year(data_publicacao) = '{$filtro[ano]}' and month(data_publicacao) = '{$filtro[mes]}' and status = 1";
        $notaDeVersaoModel = new notaDeVersaoModel();
        $listar = $notaDeVersaoModel->listaEditar(null, ['codigo' => '', 'titulo as nome' => '',], null, null, $where, null, null, null);

        echo json_encode($listar);
    }
    //public function retornaNotaVersao()
    //{
    //    $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
    //    $where = "ID > 0 and year(post_modified) = '{$filtro[ano]}' and month(post_modified) = '{$filtro[mes]}' and post_status = 'publish' and post_parent = 8";
    //    //print_r($where);exit;
    //    $notaDeVersaoModel = new notaDeVersaoModel();
    //    $listar = $notaDeVersaoModel->listaEditar(null,['ID as codigo'=>'','post_title as nome'=>'',],null,null,$where,null,null,null);
    //
    //    echo json_encode($listar);
    //}

    public function retornaItensNotaVersao()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = "gp_itemNotaVersao.codigo > 0";

        if ($filtro['nota'] != '')
        {
            $where .= " and gp_itemNotaVersao.Id_nota_versao = {$filtro[nota]}";
        }

        $listarArrayPersonalizado = [];
        $notaDeVersaoModel = new notaItemDeVersaoModel();
        $listar = $notaDeVersaoModel->listaItensNotaBuscar(null, null, null, null, $where, null, null, null);

        foreach ($listar as $key => $value)
        {
            $listarArrayPersonalizado[$value['codigo']]['codigo'] = $this->criptografaParametro($value['codigo']);
            $listarArrayPersonalizado[$value['codigo']]['titulo'] = $value['titulo'];
            $listarArrayPersonalizado[$value['codigo']]['aplicativo'][] = $value['aplicativo'];
        }

        echo json_encode(array_values($listarArrayPersonalizado));
    }
    //public function retornaItensNotaVersao()
    //{
    //    //ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);
    //    $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
    //    $where = "ID > 0";
    //
    //    if($filtro['nota'] != ''){
    //        $where .= " and post_parent = {$filtro[nota]}  and post_status = 'publish'";
    //    }

    //    $listarArrayPersonalizado = [];
    //    $notaDeVersaoModel = new notaDeVersaoModel();
    //    $listar = $notaDeVersaoModel->listaItensNotaBuscar(null,['ID as codigo'=>'','post_title as titulo'=>'',],null,null,$where,null,null,null);
    //    //print_r($listar);exit;
    //    echo json_encode($listar);
    //}

    private function MqttNotifica($mensagem, $situacao)
    {
        $topico = base64_encode($this->auth->userData('codigo') . "/notaDeVersao");
        $tipo = ($situacao == 1) ? "success" : "warning";

        $mqtt = new mqttHelperPortal();
        $mqtt->Topico($topico)
            ->Mensagem($mensagem)
            ->Tipo($tipo)
            ->Enviar();
    }

    public function notaItemDeVersaoLista()
    {
        $codigo = $this->descriptografaParametro($this->GetParam('cod'));
        $where = "notaV.codigo > 0 and notaV.codigo = " . $codigo;

        $conversor = new conversaoHelper();
        $filtroBusca = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $codigoConsulta = !empty($filtroBusca["filtro"]) ? $conversor->soNumero($filtroBusca["filtro"]) : null;

        if (!empty($codigoConsulta))
        {
            $where .= " AND item.codigo = {$codigoConsulta} ";
        }
        else
        {
            if (!empty($filtroBusca['filtro']))
            {
                $caracteres = explode(' ', $filtroBusca['filtro']);
                $whereFTemp = [];

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "(item.titulo LIKE '%" . addslashes($caractere) . "%')";
                }

                $where .= empty($whereFTemp) ? "" : " and (" . implode(' or ', $whereFTemp) . ")";
            }
        }

        $notaDeVersaoModel = new notaItemDeVersaoModel();
        $lista = $notaDeVersaoModel->listaItemNotaVersao(null, null, null, null, $where, null, 100, null);
        $dados['lista'] = $lista;

        $this->view('Gestor/gestaoProjeto/notaItemDeVersao/index', $dados);
    }

    public function notaItemDeVersaoNovo()
    {
        $projeto = new projetoModel();
        $listaProjeto = $projeto->lista(null, null, null, null, null, null, null, null);
        $dados['projetos'] = $listaProjeto;
        $this->view('Gestor/gestaoProjeto/notaItemDeVersao/novo', $dados);
    }

    public function notaItemDeVersaoGravar()
    {
        $gestorSession = new GestorSession();
        $camposObrigatorios = [
            'titulo',
            'Id_texto_vinculado',
            'projetos',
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
            echo $gestorSession->toastErro("Alerta", "Não foi possível gravar, informações incompletas", 4000)->camposErros($validacao)->toastShow();
            exit;
        }

        $codigo = $this->descriptografaParametro($this->GetParam('nota'));
        $codigotextoVinculado = $this->codigoMax('gp_textoVinculado') + 1;
        $codigoPessoaEntidadeAtual = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $conversaoHelper = new conversaoHelper();

        $textoVinculadoModel = new textoVinculadoModel();
        $textoVinculadoModel->insert(
            null,
            [
                'codigo' => $codigotextoVinculado,
                'texto' => $_POST['Id_texto_vinculado'],
                'texto_sem_formatacao' => strip_tags($_POST['Id_texto_vinculado']),
                'data_cadastro' => date('Y-m-d'),
                'id_entidade' => $codigoPessoaEntidadeAtual,
            ]
        );

        $codigoItemNota = $this->codigoMax('gp_itemNotaVersao') + 1;
        $notaItemDeVersaoModel = new notaItemDeVersaoModel();
        $notaItemDeVersaoModel->insert(
            null,
            [
                'codigo' => $codigoItemNota,
                'Id_nota_versao' => $codigo,
                'titulo' => $_POST['titulo'],
                'Id_texto_vinculado' => $codigotextoVinculado,
                'data_cadastro' => date('Y-m-d'),
            ]
        );

        if (count($_POST['projetos']) > 0)
        {

            $gp_relProjetoItemVersaoModel = new gp_relProjetoItemVersaoModel();

            foreach ($_POST['projetos'] as $projeto)
            {

                $gp_relProjetoItemVersaoModel->insert(
                    null,
                    [
                        'codigo_item_nota_versao' => $codigoItemNota,
                        'codigo_projeto' => $projeto,
                    ]
                );
            }
        }

        $url = "/Gestor/notasDeVersao/notaItemDeVersaoLista/" . date('Y') . "/172/cod/" . $this->criptografaParametro($codigo);
        echo $gestorSession->toastSucesso("Sucesso", "Informações gravadas com sucesso")->redirect($url)->toastShow();
        exit;
    }

    public function notaItemDeVersaoEditar()
    {
        $codigo = $this->descriptografaParametro($this->GetParam('codigo'));
        $where = "gp_itemNotaVersao.codigo > 0";
        $where .= " and gp_itemNotaVersao.codigo = " . $codigo;

        $notaItemDeVersaoModel = new notaItemDeVersaoModel();
        $lista = $notaItemDeVersaoModel->listaItemNotaEditar(null, null, null, null, $where, null, null, null);
        $dados['lista'] = $lista[0];

        $projeto = new projetoModel();
        $listaProjeto = $projeto->lista(null, null, null, null, null, null, null, null);
        $dados['projetos'] = $listaProjeto;
        // Correção - Filtrar apenas projetos ativos

        $whereProjeto = "codigo > 0 and codigo_item_nota_versao = " . $codigo;
        $gp_relProjetoItemVersaoModel = new gp_relProjetoItemVersaoModel();
        $listaProjeto = $gp_relProjetoItemVersaoModel->listar(null, null, null, null, $whereProjeto, null, null, null);
        $dados['ArrayProjetosListar'] = array_column($listaProjeto, 'codigo_projeto');

        $anexoImagemNotaItemDeVersaoModel = new anexoImagemNotaItemDeVersaoModel();
        $listaAnexos = $anexoImagemNotaItemDeVersaoModel->read(null, null, null, null, "codigo_itemNotaVersao =". $codigo);
        $dados["anexosImagem"] = $listaAnexos;

        $this->view('Gestor/gestaoProjeto/notaItemDeVersao/editar', $dados);
    }

    public function notaItemDeVersaoUpdate()
    {
        $codigo = $this->descriptografaParametro($this->GetParam('codigo'));
        $camposObrigatorios = [
            'titulo',
            'Id_texto_vinculado_codigo',
            'Id_texto_vinculado',
        ];
        $validacao = [];
        $gestorSession = new GestorSession();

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
            echo $gestorSession->toastErro("Alerta", "Não foi possível gravar, informações incompletas", 4000)->camposErros($validacao)->toastShow();
            exit;
        }
        else if (empty($_POST["projetos"]))
        {
            echo $gestorSession->toastErro("Alerta", "Não foi possível gravar, nenhum projeto foi selecionado", 4000)->camposErros($validacao)->toastShow();
            exit;
        }

        $textoVinculadoModel = new textoVinculadoModel();
        $textoVinculadoModel->update(
            null,
            [
                'texto' => trim($_POST['Id_texto_vinculado'], '\n\r'),
                'texto_sem_formatacao' => $_POST['Id_texto_vinculado'],
                // 'texto_sem_formatacao' => strip_tags($_POST['Id_texto_vinculado']),
            ],
            'codigo = ' . $_POST['Id_texto_vinculado_codigo']
        );

        $notaItemDeVersaoModel = new notaItemDeVersaoModel();
        $notaItemDeVersaoModel->update(
            null,
            [
                'titulo' => $_POST['titulo'],
            ],
            'codigo = ' . $codigo
        );

        $whereProjeto = "codigo > 0 and codigo_item_nota_versao = " . $codigo;
        $gp_relProjetoItemVersaoModel = new gp_relProjetoItemVersaoModel();
        $gp_relProjetoItemVersaoModel->delete($whereProjeto);

        foreach ($_POST['projetos'] as $projeto)
        {
            $dados = [
                "codigo_projeto" => intval($projeto),
                "codigo_item_nota_versao" => $codigo
            ];

            $gp_relProjetoItemVersaoModel->insert(null, $dados);
        }

        $url = "/Gestor/notasDeVersao/notaItemDeVersaoLista/" . date('Y') . "/172/cod/" . $_POST['nvCodigo'];
        echo $gestorSession->toastSucesso("Sucesso", "Informações gravadas com sucesso")->redirect($url)->toastShow();
        exit;
    }

    public function notaItemDeVersaoExcluir()
    {
        $codigo = $this->descriptografaParametro($this->GetParam('cod'));

        $where = "codigo > 0 and codigo = " . $codigo;
        $notaItemDeVersaoModel = new notaItemDeVersaoModel();
        $lista = $notaItemDeVersaoModel->listaItemNotaDelete(null, null, null, null, $where, null, null, null);

        $codigoTexo = $lista[0]['Id_texto_vinculado'];
        $textoVinculadoModel = new textoVinculadoModel();
        $textoVinculadoModel->delete("codigo > 0 and codigo = ({$codigoTexo})");

        $gp_relProjetoItemVersaoModel = new gp_relProjetoItemVersaoModel();
        $gp_relProjetoItemVersaoModel->delete("codigo > 0 and codigo_item_nota_versao = ({$codigo})");

        $notaItemDeVersaoModel->delete($where);

        $gestorSession = new GestorSession();
        echo $gestorSession->toastSucesso("Sucesso", "Item removido com sucesso")->redirect($_SERVER['HTTP_REFERER'])->toastShow();
        exit;
    }

    public function notaItemDeVersaoUploadImgNotaItemVersao()
    {
        $bucket = model::configuracao();

        $nomeArquivo = date(ymdhis) . rand(0, 999) . $_FILES['file']['name'];

        $aws = new awsHelper();
        $aws->setNomeArquivo($nomeArquivo);
        $aws->setNomeBucket($bucket['bucketAction']['notaVersao']);
        $aws->setFile($_FILES['file']['tmp_name']);
        $aws->setVisibilidade('public-read');
        $aws->subir();

        $urlArquivo = "https://s3-sa-east-1.amazonaws.com/{$bucket['bucketAction']['notaVersao']}/{$nomeArquivo}";

        echo $urlArquivo;
    }

    public function notaItemDeVersaoRemoveImgNotaItemVersao()
    {
        $filtroBusca = explode('/', $this->descriptografaParametro($_POST['filtro']['img']));
        $img = array_reverse($filtroBusca);

        $bucket = model::configuracao();
        $aws = new awsHelper();
        $aws->setNomeArquivo($img[0]);
        $aws->setNomeBucket($bucket['bucketAction']['notaVersao']);
        $aws->apagar();
    }

    public function uploadAnexoImagem()
    {
        $gestorsession = new GestorSession();
        try
        {
            $anexoImagemNotaItemDeVersaoModel = new anexoImagemNotaItemDeVersaoModel();
            $nomeRetorno = $anexoImagemNotaItemDeVersaoModel->uploadAnexoImagem($_FILES);
            $_POST['codigo_itemNotaVersao'] = $this->descriptografaParametro($_POST["codigo_itemNotaVersao"]);
            $anexoImagemNotaItemDeVersaoModel->gravar($_POST, $nomeRetorno);
            echo $gestorsession->toastSucesso('Sucesso', "Sucesso em fazer upload e gravar no banco")->redirect($_SERVER['HTTP_REFERER'])->toastShow();
            exit;
        }
        catch(\Exception $e)
        {
            echo $gestorsession->toastErro('Erro', "Falha em upload ou gravar no banco", 4000)->toastShow();
            exit;
        }
    }

    public function anexoImagemApagar()
    {
        $gestorsession = new GestorSession();
        $codigo = $this->GetParam("codigo");
        $anexoImagemNotaItemDeVersaoModel = new anexoImagemNotaItemDeVersaoModel();
        $retorno = $anexoImagemNotaItemDeVersaoModel->Apagar($codigo);

        if($retorno)
        {
            echo $gestorsession->toastSucesso('Sucesso', "Sucesso em apagar o arquivo")->redirect($_SERVER['HTTP_REFERER'])->toastShow();
            exit;
        }
        echo $gestorsession->toastErro('Erro', "Falha em apagar o arquivo", 4000)->toastShow();
        exit;
    }

    public function anexoImagemEditar()
    {
        $gestorsession = new GestorSession();
        try
        {
            $anexoImagemNotaItemDeVersaoModel = new anexoImagemNotaItemDeVersaoModel();
            $_POST['codigo'] = $this->GetParam('codigo');
            $anexoImagemNotaItemDeVersaoModel->gravar($_POST);
            echo $gestorsession->toastSucesso('Sucesso', "Sucesso em fazer upload e gravar no banco")->redirect($_SERVER['HTTP_REFERER'])->toastShow();
            exit;
        }
        catch(\Exception $e)
        {
            echo $gestorsession->toastErro('Erro', "Falha em upload ou gravar no banco", 4000)->toastShow();
            exit;
        }
    }
}
