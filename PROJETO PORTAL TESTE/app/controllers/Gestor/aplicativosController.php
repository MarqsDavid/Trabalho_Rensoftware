<?php

class aplicativos extends Controller
{
    public function index_Action()
    {
        $conversor = new conversaoHelper();
        $filtroApp = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $wherePadrao = "aplicativo.codigo > 0";

        if (count($filtroApp['ativo']) < 1)
        {
            $wherePadrao .= " and aplicativo.ativo =  true";
        }

        if (count($filtroApp['comercial']) < 1)
        {
            $wherePadrao .= " and aplicativo.comercial =  1";
        }

        if (count($filtroApp['kit']) < 1)
        {
            $wherePadrao .= " and aplicativo.kit =  'nao'";
        }

        if ($filtroApp['nome'] != '')
        {
            if ($conversor->isInt($filtroApp['nome']))
            {
                $filtrofiltroAppInt = $conversor->soNumero($filtroApp['nome']);
                $wherePadrao .= " and aplicativo.codigo = " . $filtrofiltroAppInt;
            }
            else if (is_string($filtroApp['nome']))
            {
                $caracteres = explode(' ', trim($filtroApp["nome"]));
                $whereFTemp = [];

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "aplicativo.nome LIKE '%" . addslashes($caractere) . "%'";
                }

                $wherePadrao .= empty($whereFTemp) ? null : " and (" . implode(' and ', $whereFTemp) . " or aplicativo.nome LIKE '%" . trim($filtroApp['nome']) . "%')";
            }
        }

        if ($filtroApp['ativo'] != '')
        {
            $wherePadrao .= " and aplicativo.status = " . $filtroApp['ativo'];
        }

        if ($filtroApp['comercial'] != '')
        {
            $wherePadrao .= " and aplicativo.comercial = " . $filtroApp['comercial'];
        }

        if ($filtroApp['kit'] != '')
        {
            $wherePadrao .= " and aplicativo.kit = '" . $filtroApp['kit'] . "'";
        }

        if ($filtroApp['easyren'] == 'sim')
        {
            $wherePadrao .= " and aplicativo.tipoAplicativo = 1";
        }
        else if ($filtroApp['easyren'] == 'nao')
        {
            $wherePadrao .= " and aplicativo.tipoAplicativo = 0";
        }
        else
        {
            $wherePadrao .= " and aplicativo.tipoAplicativo = 0";
        }

        $aplicativos = new aplicativosModel();
        $dados['listaAplicativos'] = $aplicativos->consultaAplicativo(null, null, null, null, $wherePadrao, null, null, 25);

        $whereKitAppPadrao = "codigo > 0 and kit = 'nao'";
        $dados['listaAplicativosKit'] = $aplicativos->getListarKitAplicativo(null, null, null, null, $whereKitAppPadrao, null, null, null);
        $this->view('Gestor/aplicativos/index', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();

        if ($this->VerificaActionGestor(31) == false)
        {
            echo $gestorsession->toastErro('Atenção', "Você não tem permissão para cadastrar um aplicativo", 8000)
                ->toastShow();
            exit;
        }

        if (empty($_POST['nomeApp']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nomeApp',])->toastShow();
            exit;
        }

        try
        {

            if ($_FILES['arquivo']['name'] != '')
            {
                $nomeOriginal = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
                $nomeNovo = 'arquivo' . substr(md5(uniqid(rand(), true)), 3, 6) . '.' . end(explode('.', $nomeOriginal));

                $app = new uploadImagemHelper();
                $sis = $app->enviar($_FILES['arquivo'], DIR_APLICACAO . '/uploads/img/temp/');

                $bucket = model::configuracao();

                //require_once('system/helpers/apiAwsHelper.php');
                //aqui instancia o helper q faz o upload do icone e dos dados do aplicativo
                $aws = new awsHelper();
                $aws->setNomeBucket($bucket['bucketAction']['iconeApp']);
                $aws->setNomeArquivo($sis['nomeImg']);
                $aws->setFile($sis['caminhoImgTemp']);
                $aws->setVisibilidade('public-read');
                $aws->subir();

                unlink($sis['caminhoImgTemp']);
            }

            $conversor = new conversaoHelper();
            $tokenApp = $conversor->GeraToken();
            $codigoAppMax = $this->codigoMax('aplicativo') + 1;

            $arrayDadosAplicativo = [
                'codigo' => $codigoAppMax,
                'nome' => $_POST['nomeApp'],
                'observacao' => $_POST['descricaoApp'],
                "ativo" => true,
                "status" => 1,
                "codloja" => 1,
                "vinculo_supersce" => null,
                "token" => $tokenApp,
                "created_at" => date('Y-m-d H:i:s'),
                "imagem" => $sis['nomeImg'],
                "comercial" => ($_POST['comercial'] == '1') ? true : false,
                "kit" => $_POST['kit'],
                "principalDoKit" => isset($_POST['principalDoKit']) ? 'sim' : 'nao',
                "tipoAplicativo" => $_POST['easyRen'] == 'sim' ? 1 : 0,
            ];

            $arrayDadosVersao = [
                "codigo_versao" => 1,
                "created_at" => date("Y-m-d H:i:s"),
                "nome_versao" => "1.0",
                "nota" => "",
                "publica" => true,
                "publicada" => date("Y-m-d H:i:s"),
                "aplicativo_token" => $tokenApp,
                "aplicativo_codigo" => $codigoAppMax,
                "aprovado_teste_soft" => 1,
                "data_aprovado_teste_soft" => date("Y-m-d H:i:s"),
                "data_inativa" => null,
                "inativa" => false,
                "data_arquivo" => null,
                "status" => 4,
            ];

            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->insert("aplicativo", $arrayDadosAplicativo);
            $modelTranzactionOperacao->insert("versao", $arrayDadosVersao);

            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/aplicativos/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastrado realizado com sucesso!")->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $aplicativos->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $aplicativos->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }

    public function ajaxEditar()
    {
        $aplicativos = new aplicativosModel();
        $codigo = $_POST['codigoParametro'];
        $wherePadrao = "aplicativo.codigo = {$codigo}";
        $listaAplicativos = $aplicativos->getAplicativoEditar(null, null, null, null, $wherePadrao, null, null, null)[0];

        $imagem = $listaAplicativos['imagem'];
        $bucket = model::configuracao()['bucketAction'];
        if ($imagem != "")
        {
            $icone = $bucket['urlS3'] . $bucket['bucketIcone'] . "/" . $bucket['pastaIcone'] . '/' . $imagem;
        }
        else
        {
            $icone = $bucket['urlS3'] . $bucket['bucketIcone'] . "/" . $bucket['pastaIcone'] . "/padrao.jpg";
        }
        $listaAplicativos['img'] = $icone;

        echo json_encode($listaAplicativos);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $codigo = $_POST['idAppEditar'];

        if ($this->VerificaActionGestor(32) == false)
        {
            echo $gestorsession->toastErro('Atenção', "Você não tem permissão para editar um aplicativo", 8000)
                ->toastShow();
            exit;
        }

        if (empty($_POST['nomeApp']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nomeApp',])->toastShow();
            exit;
        }

        $arrayColunasDados = [
            'nome' => $_POST['nomeApp'],
            'observacao' => $_POST['descricaoApp'],
            "status" => $_POST['ativoEditar'],
            "ativo" => ($_POST['ativoEditar'] == 1) ? true : false,
            "updated_at" => date('Y-m-d H:i:s'),
            "comercial" => ($_POST['comercialEditar'] == '1') ? true : false,
            "principalDoKit" => isset($_POST['principalDoKit']) ? 'sim' : 'nao',
            "tipoAplicativo" => $_POST['easyRen'] == 'sim' ? 1 : 0,
            'kit' => $_POST['kiteditar']
        ];
        if ($_POST['kiteditar'] == 'nao')
        {
            $arrayColunasDados['principalDoKit'] = isset($_POST['principalDoKit']) ? 'sim' : 'nao';
        }
        else
        {
            $arrayColunasDados['principalDoKit'] = 'nao';
        }

        $arrayColunasDadosVersao = [
            'inativa' => ($_POST['ativoEditar'] == 1) ? false : true,
            "status" => ($_POST['ativoEditar'] == 1) ? 1 : 0,
        ];

        if ($_FILES['arquivo']['name'] != '')
        {

            $app = new uploadImagemHelper();
            $imgs = $app->enviar($_FILES['arquivo'], 'uploads/img/temp/');

            $bucket = model::configuracao();

            $aws = new awsHelper();
            $aws->setNomeArquivo($imgs['nomeImg']);
            $aws->setNomeBucket($bucket['bucketAction']['iconeApp']);
            $aws->setFile($imgs['caminhoImgTemp']);
            $aws->setVisibilidade('public-read');
            $aws->subir();
            unlink($imgs['caminhoImgTemp']);

            $arrayColunasDados['imagem'] = $imgs['nomeImg'];
        }

        try
        {

            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->update("aplicativo", $arrayColunasDados, "codigo = " . $codigo);
            $modelTranzactionOperacao->update("versao", $arrayColunasDadosVersao, "aplicativo_codigo = " . $codigo);
            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/aplicativos/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastro editado com sucesso")->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $aplicativos->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $aplicativos->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigoApp = $this->getParam('codigo');

        if ($this->VerificaActionGestor(35) == false)
        {
            echo $gestorsession->toastErro('Atenção', "Você não tem permissão para deletar um aplicativo", 8000)
                ->toastShow();
            exit;
        }

        try
        {

            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->update("aplicativo", [
                "status" => 2,
                "ativo" => false,
            ], "codigo = " . $codigoApp);

            $modelTranzactionOperacao->update("versao", [
                "status" => 2,
                "inativa" => true,
            ], "aplicativo_codigo = " . $codigoApp);

            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/aplicativos/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro excluido com sucesso")->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $aplicativos->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $aplicativos->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }

    public function buscarKitApp()
    {
        // Esta parte serve para mostrar os dados dos aplicativos do cliente
        $codigo = $this->GetParam('codigoApp');
        $tipo = $this->GetParam('tipo');
        $wherePadraoKit = "codigo_aplicativo = " . $codigo;
        $kitAplicativo = new kitAplicativoModel();
        $resultadoAplicativosKit = $kitAplicativo->getListarAplicativoNoKit(null, null, null, null, $wherePadraoKit);
        $colunasRespostaKit = array_column($resultadoAplicativosKit, 'codigo_kit_aplicativo');
        // FIM - Esta parte serve para mostrar os dados dos aplicativos do cliente

        // Mostrando todos os aplicativos para listagem
        $wherePadrao = "codigo > 0 and status = 1 and kit = 'nao' and comercial = true and ativo = true and tipoAplicativo = {$tipo}";
        $aplicativos = new aplicativosModel();
        $resultadoAplicativos = $aplicativos->getListarKitAplicativoEditarAjax(null, null, null, null, $wherePadrao);
        // FIM - Mostrando todos os aplicativos para listagem

        $arrayCodigoAplicativo = [];
        foreach ($resultadoAplicativos as $key => $value)
        {

            $arrayCodigoAplicativo[$key]['codigo'] = $value['codigo'];
            $arrayCodigoAplicativo[$key]['nome'] = $value['nome'];

            if (in_array($value['codigo'], $colunasRespostaKit))
            {
                $arrayCodigoAplicativo[$key]['relacionado'] = 'sim';
            }
            else
            {
                $arrayCodigoAplicativo[$key]['relacionado'] = 'nao';
            }
        }
        echo json_encode($arrayCodigoAplicativo);
    }

    public function tabelaPreco()
    {
        $gestorsession = new GestorSession();
        if ($this->VerificaActionGestor(33) == false)
        {
            $gestorsession->toastErro('Atenção', "Você não tem permissão na página tabela de preço")->toastShow();
            header("Location: /Gestor/aplicativos/index/2021/123");
        }
        $aplicativos = new aplicativosModel();
        $where = "aplicativo.codigo = " . $this->GetParam("codigoAplicativo");
        $dados['listarPrecoAplicativo'] = $aplicativos->tabelaDePreco(null, null, null, null, $where);
        $this->view('Gestor/aplicativos/tabelaPreco/index', $dados);
    }

    public function cadastrarTabelaPreco()
    {
        $conversor = new conversaoHelper();
        $gestorsession = new GestorSession();

        if ($this->VerificaActionGestor(33) == false)
        {
            echo $gestorsession->toastErro('Atenção', "Você não tem permissão para cadastrar uma tabela de preço", 8000)
                ->toastShow();
            exit;
        }

        if (empty($_POST['quantidade']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Quantidade está vazio", 4000)->camposErros(['quantidade',])->toastShow();
            exit;
        }
        if (empty($_POST['valor']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Valor está vazio", 4000)->camposErros(['valor',])->toastShow();
            exit;
        }
        if (empty($_POST['adesao']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Treinamento está vazio", 4000)->camposErros(['adesao',])->toastShow();
            exit;
        }

        $arrayCadastrar = [
            "codigo_aplicativo" => $this->GetParam("codigoAplicativo"),
            "quantidade" => $_POST['quantidade'],
            "valor" => $conversor->Moeda($_POST['valor']),
            "adesao" => $conversor->Moeda($_POST['adesao']),
        ];

        try
        {

            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->insert("precoProduto", $arrayCadastrar);
            $modelTranzactionOperacao->Db->commit();

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('', "Registro cadastrado com sucesso")->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }

    public function editarTabeleDePreco()
    {
        $codigo = $_POST['codigoParametro'];
        $where = "precoProduto.codigo = {$codigo}";
        $aplicativos = new aplicativosModel();
        $resultado = $aplicativos->editarTabelaDePreco(null, null, null, null, $where)[0];
        echo json_encode($resultado);
    }

    public function updateTabeleDePreco()
    {
        $gestorsession = new GestorSession();
        if ($this->VerificaActionGestor(33) == false)
        {
            echo $gestorsession->toastErro('Atenção', "Você não tem permissão para atualizar uma tabela de preço", 8000)
                ->toastShow();
            exit;
        }

        $codigoTabela = $_POST['codigoEditar'];

        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();

        if (empty($_POST['quantidadeEditar']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Quantidade está vazio", 4000)->camposErros(['quantidadeEditar',])->toastShow();
            exit;
        }

        if (empty($_POST['valorEditar']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Valor está vazio", 4000)->camposErros(['valorEditar',])->toastShow();
            exit;
        }

        if (empty($_POST['codigoEditar']))
        {
            echo $gestorsession->toastErro('Atenção', "Sem aplicativo selecionado", 4000)->camposErros(['codigoEditar',])->toastShow();
            exit;
        }
        if (empty($_POST['adesaoEditar']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Valor está vazio", 4000)->camposErros(['adesaoEditar',])->toastShow();
            exit;
        }

        $arrayEditar = [
            "quantidade" => $_POST['quantidadeEditar'],
            "valor" => $conversor->Moeda($_POST['valorEditar']),
            "adesao" => $conversor->Moeda($_POST['adesaoEditar']),
        ];

        try
        {

            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->update("precoProduto", $arrayEditar, "codigo = {$codigoTabela}");
            $modelTranzactionOperacao->Db->commit();

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('', "Registro editado com sucesso")->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }

    public function excluirTabelaPreco()
    {
        $gestorsession = new GestorSession();

        if ($this->VerificaActionGestor(33) == false)
        {
            echo $gestorsession->toastErro('Atenção', "Você não tem permissão para excluir uma tabela de preço", 8000)
                ->toastShow();
            exit;
        }

        $codigoAplicativo = $this->GetParam("codigoAplicativo");

        try
        {

            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();
            $modelTranzactionOperacao->_tabela = "precoProduto";
            $modelTranzactionOperacao->delete("precoProduto.codigo = " . $codigoAplicativo);
            $modelTranzactionOperacao->Db->commit();

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('', "Registro excluido com sucesso")->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }

    public function criarKitApp()
    {
        $gestorsession = new GestorSession();

        if ($this->VerificaActionGestor(34) == false)
        {
            echo $gestorsession->toastErro('Atenção', "Você não tem permissão para configurar um KIT", 8000)->toastShow();
            exit;
        }

        try
        {
            $kitAplicativo = new kitAplicativoModel();
            $kitAplicativo->delete("codigo_aplicativo = " . $_POST['codigoAplicativoCriarKit']);

            foreach ($_POST['aplicativoSelecionado'] as $value)
            {
                $kitAplicativo->insert(null, [
                    "codigo_aplicativo" => $_POST['codigoAplicativoCriarKit'],
                    "codigo_kit_aplicativo" => $value,
                ]);
            }

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Erro', "Kit criado com sucesso!")->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            echo $gestorsession->toastErro('Erro', "Erro ao Criar um Kit!", 4000)->toastShow();
            exit;
        }
    }

    public function atualizarVersao()
    {
        $gestorsession = new GestorSession();
        $versaoAplicativoMobileModel = new versaoAplicativoMobileModel();
        $resultado = $versaoAplicativoMobileModel->salvar($_FILES, $_POST);

        if ($resultado)
        {
            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', $versaoAplicativoMobileModel::$msgRetorno)->redirect($url)->toastShow();
            exit;
        }

        echo $gestorsession->toastErro('Erro', $versaoAplicativoMobileModel::$msgRetorno, 4000)->toastShow();
        exit;
    }

    public function listaVersao()
    {
        $codigo = $this->GetParam("codigo");

        $versaoAplicativoMobileModel = new versaoAplicativoMobileModel();
        $lista = $versaoAplicativoMobileModel->read(null, null, null, null, "codigo_aplicativo = {$codigo} AND status = 1", null, null, null);

        return $this->responseJson($lista);
    }

    public function deletarVersao()
    {
        $codigo = $this->GetParam("codigo");
        $gestorsession = new GestorSession();

        try
        {
            $versaoAplicativoMobileModel = new versaoAplicativoMobileModel();
            $versaoAplicativoMobileModel->update(null, ["status" => 2], "codigo = {$codigo}");

            echo $gestorsession->toastSucesso('Sucesso', "Versão do aplicativo removida com sucesso.")->redirect($_SERVER['HTTP_REFERER'])->toastShow();
            exit;
        }
        catch (Exception $e)
        {
            echo $gestorsession->toastErro('Erro', "Falha ao tentar remover versão aplicativo", 4000)->toastShow();
            exit;
        }
    }

    private function responseJson($lista)
    {
        header("content-type: application/json");
        echo json_encode($lista);
        exit;
    }
}