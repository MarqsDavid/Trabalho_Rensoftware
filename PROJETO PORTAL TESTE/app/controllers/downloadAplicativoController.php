<?php

// ini_set('display_startup_errors', 1); ini_set('display_errors', 1); error_reporting(-1);

class downloadAplicativo extends Controller
{
    public function index_Action()
    {
        $_ = null;
        $model = new model();
        $dados["AplicativosSendoEnviados"] = $model->read($_, ["count(1) as total"], "fila_upload_versao", $_, "status_upload = 1", $_, $_, $_);

        if ($this->auth->userData('tipo_usuario') <= 2)
        {
            $whereAplicativos = $_;
            $whereAplicativosRepresentante = $_;
        }
        if ($this->auth->userData('tipo_usuario') > 2)
        {
            if ($_SESSION['userData']['tipo_entidade'] == 1)
            {
                //$whereCidade = " and un.codCidade = liberaAplicativoCidade.codigo_cidade";
            }
            if ($_SESSION['userData']['tipo_entidade'] == 2)
            {
                //$whereCidade = " and cliente.cidade_codigo = liberaAplicativoCidade.codigo_cidade";
            }

            $whereAplicativos = " AND  pd.codigo_usuario = " . $this->auth->userData('codigo');
            $whereAplicativosRepresentante = "permissoesDownload.codigo_usuario=" . $this->auth->userData('codigo');
        }

        if ($_SESSION['userData']['tipo_entidade'] == 2)
        {
            $apps = new relClienteAplicativoModel();
            $appCliente = $apps->consulta($_, $_, $_, $_, 'codigo_cliente =' . $_SESSION['dataEntidade'][0]['codigoEntidade'], $_, $_, $_);
            $lista = array_column($appCliente, 'codigo_aplicativo');

            $codigosApp = implode(',', $lista);

            $whereAplicativos = " AND  aplicativo.codigo IN (" . $codigosApp . ")";
        }

        $aplicativo = new aplicativoModel();
        // $listaAplicativo = $aplicativo->consultaAplicativo($_, $_, $_, $_, $whereAplicativos, $_, $_, $_);
        $listaAplicativo = $aplicativo->consultaAplicativoLista($_, $_, $_, $_, $whereAplicativos, null, null, null);

        //$representanteApp = new downloadRepresentanteModel();
        //$listaAppRepresentante = $representanteApp->downloadRepresentanteApp(null, null, null, null, $whereAplicativosRepresentante, null, 'codVersao DESC', null);

        //consulta aplicativos que nao possuem anexo nem versao
        // if ($this->auth->userData('tipo_usuario') <= 2) {
        //     $whereAppSemAnexo = null;
        // }
        // else{
        //     $whereAppSemAnexo =  " and permissoesDownload.codigo_usuario = ".$this->auth->userData('codigo')."";
        // }

        //$listaAplicativoSemAnexo = $aplicativo->consultaAplicativoEntidades(null, null, null, null, "aplicativo.ativo = 1", $whereAppSemAnexo, null, null);
        //$dados['listaAplicativo'] = array_merge($listaAplicativo, $listaAppRepresentante, $listaAplicativoSemAnexo);
        $dados['listaAplicativo'] = $listaAplicativo;

        $this->view('downloadAplicativo', $dados);
    }

    public function download()
    {
        $ver = new verificaModel();

        $permissaoBaixar = $ver->DadosVerifica("permissoesDownload", "codigo_usuario = {$_SESSION['userData']['codigo']} and aplicativo_token = '{$this->descriptografaParametro($this->getParam('token'))}' OR codigo_usuario = {$_SESSION['userData']['codigo']} and aplicativo_token_representante = '{$this->descriptografaParametro($this->getParam('token'))}'");
        if ($permissaoBaixar == true)
        {
            if ($this->getParam('tipoAnexo') == 1)
            {
                $link = base64_decode($this->getParam('url'));
                header("Location: " . $link);
            }
            else
            {
                if ($this->getParam('codigoVersao'))
                {
                    if ($this->getParam('codApp'))
                    {
                        $anexoRepresentante = new downloadRepresentanteAnexoModel();
                        $res = $anexoRepresentante->consultaDownloadRepresentanteAnexo(null, null, null, null, "aplicativo_token = '" . base64_decode($this->getParam('token')) . "' ", null, "codigo DESC", 1);
                        $arquivo = $res[0]['nome_arquivo'];
                    }
                    else
                    {
                        $anexo = new anexoAplicativoModel();
                        $res = $anexo->consultaAnexoAplicativo(null, null, null, null, "Versao_codigo = " . $this->getParam('codigoVersao') . " and nome LIKE '%_COMPLETO%'", null, null, null);
                        $arquivo = $res[0]['nome'];
                    }
                }
                else
                {
                    $arquivo = base64_decode($this->getParam('arquivo'));
                }

                require(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');

                $bucket = model::configuracao();

                $aws = new apiAws();
                $aws->download($bucket['bucketAction']['downloadAppPasta'] . $arquivo, $bucket['bucketAction']['downloadApp'], null);
            }

            $log = new Model();
            $log->insert('logDownload', array(
                "codigo_funcionario" => $this->auth->userData('codigo_funcionario'),
                "aplicativo_token" => $this->descriptografaParametro($this->getParam('token')),
                "versao_aplicativo" => $this->getParam('versao'),
                "created_at" => $this->DataHora()
            ));
        }
        else
        {
            header("Location: /downloadAplicativo/index/" . date('Y') . "/14/ac/2/msg/Sem permissão!/submsg/Descupe mais você não tem permissão para baixar este aplicativo./");
        }
    }

    public function baixarNotaVersao()
    {
        $notaVersao = new notaVersaoModel();
        $listaNotaVersao = $notaVersao->consultaNotaVersao(null, null, null, null, 'grupo_compromisso.token_aplicativo="' . $this->getParam('token') . '" and nota_de_versao.descricao="' . $this->getParam('versao') . '"', null, 'codigo DESC', null);

        foreach ($listaNotaVersao as $itensVersao)
        {
            $ConteudoNome = $itensVersao['descricao'];

            $ConteudoHtml = $itensVersao['dados'];
            preg_match("@<head>(.*?)</head>@si", $ConteudoHtml, $matches);
            $headHtml .= $matches[1];

            preg_match("@<body>(.*?)</body>@si", $ConteudoHtml, $matches);
            $bodyHtml .= $matches[1];
        }

        $htmlFinal = '</html><head><meta HTTP-EQUIV=""Content-Type"" CONTENT=""text/html; charset=utf-8"" /></head>' . $headHtml . '<body>' . $bodyHtml . '</body></html>';

        if ($bodyHtml == '')
        {
            header("Location: /downloadAplicativo/index/" . date('Y') . "/14/ac/2/msg/Nota de versão não disponível!/submsg/Não foi possível encontrar a nota de versão deste aplicativo. Possivelmente a mesma ainda não foi cadastrada no sistema./");
        }
        else
        {
            $exporta = new exportaDadosHelper();
            $exporta->paraPDF($htmlFinal, $this->getParam('app') . $ConteudoNome . '.pdf');
        }
    }

    public function atualizaVersao()
    {
        $this->VerificaAcao(68);

        $codigoAplicativo = $this->getParam('id');
        $extensao = strtolower(end(explode(".", $_FILES['file']['name'])));
        $nome = strtolower(explode(".", $_FILES['file']['name'])[0]);
        $novoNome = date('ymdhis') . '_' . rand(0, 999) . $nome . '_COMPLETO.' . $extensao;
        $tamanho = $_FILES['file']['size'];

        $aplicativo = new aplicativoModel();
        $tokenApp = $aplicativo->consultaAplicativoApp(null, null, null, null, "codigo = {$codigoAplicativo}", null, null, null);
        $tokenApp = $tokenApp[0]['token'];

        $gestorsession = new GestorSession();
        $anexo = new anexoAplicativoModel();
        $anexo->abreTransacao();

        try
        {
            $bucket = model::configuracao();

            $aws = new awsHelper();
            $aws->setNomeArquivo($novoNome);
            $aws->setNomeBucket($bucket['bucketAction']['arquivoApp']);
            $aws->setFile($_FILES['file']['tmp_name']);
            $aws->setVisibilidade('private');
            $aws->subir();

            $codigoVersao = $this->codigoMax('versao') + 1;

            $versao = new versaoAplicativoModel();
            $versao->insert(
                null,
                [
                    'codigo' => $codigoVersao,
                    'codigo_versao' => $codigoVersao,
                    'created_at' => $this->DataHora(),
                    'nome_versao' => '-',
                    'nota' => '-',
                    'publica' => 1,
                    'publicada' => $this->DataHora(),
                    'aplicativo_token' => $tokenApp,
                    'aplicativo_codigo' => $codigoAplicativo,
                    'aprovado_teste_soft' => 1,
                    'data_aprovado_teste_soft' => $this->DataHora(),
                    'inativa' => false,
                    'data_arquivo' => $this->DataHora(),
                    'status' => 4
                ]
            );

            $anexo->insert(
                null,
                [
                    'created_at' => $this->DataHora(),
                    'nome' => $novoNome,
                    'tamanho' => $tamanho,
                    'Versao_codigo' => $codigoVersao
                ]
            );
            $anexo->commit();
            echo $gestorsession->toastSucesso("Sucesso", "Upload foi concluído com sucesso com sucesso")
                ->toastShow();
        }
        catch (Exception $e)
        {
            $anexo->rollBack();
            echo $gestorsession->toastErro("Atenção", "Atenção houve uma falha no upload do arquivo")
                ->toastShow();
        }
    }

    public function atualizarDataVersao()
    {
        $errors = [];
        $inputs = ['tokenDataAtualizacao', 'codigoDataAtualizacao', 'versaoDataAtualizacao', 'dataDeAtualizacao'];

        $result = [
            "tipo" => 2,
            "modal" => false,
            "titulo" => "Concluído",
            "descricao" => "Versão alterada com sucesso",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => "",
            "btnClose" => true,
            "irPara" => ""
        ];

        foreach ($inputs as $value)
        {
            if (empty($_POST[$value]))
            {
                $errors[] = $value;
            }
        }

        if (count($errors) > 0)
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Data de atualização inválida!",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true
            );
            echo(json_encode($result));
            exit;
        }

        $aplicativo_token = base64_decode($_POST['tokenDataAtualizacao']);
        $aplicativo_codigo = base64_decode($_POST['codigoDataAtualizacao']);

        $codigoVersao = $this->codigoMax('versao');
        $dados = [
            "codigo" => ($codigoVersao + 1),
            "codigo_versao" => ($codigoVersao + 1),
            "created_at" => date('Y-m-d H:i:s'),
            "nome_versao" => "-",
            "nota" => "-",
            "publica" => 1,
            "publicada" => conversaoHelper::convDataAmericano($_POST['dataDeAtualizacao']),

            "aplicativo_token" => $aplicativo_token,
            "aplicativo_codigo" => $aplicativo_codigo,

            "aprovado_teste_soft" => 1,
            "data_aprovado_teste_soft" => date('Y-m-d H:i:s'),
            "inativa" => false,
            "data_arquivo" => date('Y-m-d H:i:s'),
            "status" => 4
        ];

        $model = new Model();

        $codVersao = base64_decode($_POST['versaoDataAtualizacao']);
        $resAnexo = $model->read(null, null, 'anexo', null, "Versao_codigo = {$codVersao}", null, "codigo desc", 1);

        try
        {
            $model->insert('versao', $dados);
            if (count($resAnexo) > 0)
            {
                $arrAnexo = [
                    "created_at" => $resAnexo[0]['created_at'],
                    "nome" => $resAnexo[0]['nome'],
                    "tamanho" => $resAnexo[0]['tamanho'],
                    "Versao_codigo" => ($codigoVersao + 1),
                ];
                $model->insert('anexo', $arrAnexo);
            }

            $this->setAlertMsg($result);
            echo(json_encode($result));

        }
        catch (\Exception $th)
        {
            $this->setAlertMsg($result);
            echo(json_encode($result));
        }
    }
}
