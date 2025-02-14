<?php

class dicasSolucao extends Controller
{
    public function index_action()
    {
        $aplicativo = new aplicativoModel();
        $listaAplicativo = $aplicativo->consultaAplicativoApp(null, null, null, null, null, null, null, null);
        $dados['listaAplicativos'] = $listaAplicativo;

        $categoria = new categoriaDicaSolucaoModel();
        $categorias = $categoria->consultaCategoria(null, null, null, null, null, null, null, null);
        $dados['listaCategorias'] = $categorias;

        $this->View('buscaDicaSolucao', $dados);
    }

    public function novo()
    {
        $aplicativo = new aplicativoModel();
        $listaAplicativo = $aplicativo->consultaAplicativoApp(null, null, null, null, null, null, null, null);
        $dados['listaAplicativos'] = $listaAplicativo;

        $categoria = new categoriaDicaSolucaoModel();
        $categorias = $categoria->consultaCategoria(null, null, null, null, null, null, null, null);
        $dados['listaCategorias'] = $categorias;

        $this->View('novaDicaSolucao', $dados);
    }

    public function gravar()
    {
        if ($_POST['problema'] == '')
        {
            $this->msgRetorno('Importante', 'Favor descreva a situação', 'error');
            exit;
        }

        if (is_null($_POST['categoria']))
        {
            $this->msgRetorno('Importante', 'Favor selecione uma ou mais categorias relacionadas à sua postagem', 'error');
            exit;
        }

        if (is_null($_POST['aplicativos']))
        {
            $this->msgRetorno('Importante', 'Favor selecione um ou mais aplicativos relacionados à dica ou solução', 'error');
            exit;
        }

        if (is_null($_POST['categoria']))
        {
            $this->msgRetorno('Importante', 'Favor descreva a solução para a situção que você citou.', 'error');
            exit;
        }

        $dicas = new dicasSolucaoModel();
        $ultimo = $dicas->read(null, null, null, null, null, null, 'dicasSolucoes.codigo DESC', 1);

        $ultimo = $ultimo[0]['codigo'] + 1;

        $dicas->insert(
            null,
            array(
                "codigo" => $ultimo,
                "data_cad" => $this->DataHora(),
                "data_alt" => $this->DataHora(),
                "problema" => $_POST['problema'],
                "solucaoProblema" => $_POST['solucao'],
                "editar_publico" => $_POST['editar_publico'],
                "status" => 0
            )
        );

        $autor = new autorDicaSolucaoModel();
        $autor->insert(
            null,
            array(
                "codigo_funcionario" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
                "codigo_dica" => $ultimo,
                "autor_ou_editor" => 1,
                "data" => $this->DataHora()
            )
        );

        $categoriaRelaciona = new relDicaCategoriaModel();
        foreach ($_POST['categoria'] as $cat)
        {
            $categoriaRelaciona->insert(
                null,
                array(
                    "codigo_categoria" => $cat,
                    "codigo_dica" => $ultimo
                )
            );
        }

        $aplicativoRelaciona = new relDicaAplicativoModel();
        foreach ($_POST['aplicativos'] as $app)
        {
            $aplicativoRelaciona->insert(
                null,
                array(
                    "codigo_aplicativo" => $app,
                    "codigo_dica" => $ultimo
                )
            );
        }

        $dbDS = new relDicaSolucaoLikeModel();
        $dbDS->insert(
            null,
            array(
                "data_cad" => $this->DataHora(),
                "codigo_atendimento" => 0,
                "codigo_dica_solucao" => $ultimo,
                "codigo_usuario" => $this->auth->userData('codigo'),
                "resolveu" => 0,
                "nao_resolveu" => 0,
                "status" => 1
            )
        );

        $msg = model::configuracao()['msgNovoDicaSolucao'];
        $msgR = array(
            'RproblemaR' => $_POST['problema']
        );

        $msgG = str_replace(array_keys($msgR), array_values($msgR), $msg);

        $notificacao = new notificacaoHelper();
        $notificacao->enviar(
            16,
            $msgG['titulo'],
            $msgG['assunto'],
            $msgG['msgEmail'],
            $msgG['msgSms'],
            null,
            null,
            null,
            json_encode(array("texto" => $msgG['msgPopUp'], "funcao" => null, "parametros" => null, "url" => null))
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVA DICA OU SOLUCAO DE PROBLEMAS: ' . $_POST['titulo']);

        $result = array(
            "tipo" => 1,
            "modal" => false,
            "titulo" => "Concluído",
            "descricao" => "Cadastro realizado com sucesso",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => "/dicasSolucao/index/" . date('Y') . "/60",
            "btnClose" => true,
            "irPara" => "/dicasSolucao/index/" . date('Y') . "/60"
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    public function editar()
    {
        $aplicativo = new aplicativoModel();
        $listaAplicativo = $aplicativo->consultaAplicativoApp(null, null, null, null, null, null, null, null);
        $dados['listaAplicativos'] = $listaAplicativo;

        $categoria = new categoriaDicaSolucaoModel();
        $categorias = $categoria->consultaCategoria();
        $dados['listaCategorias'] = $categorias;

        $dicas = new dicasSolucaoModel();
        $pesquisa = $dicas->detalheDicasSolucoes(null, null, null, null, 'dicasSolucoes.status != 2 and dicasSolucoes.codigo =' . $this->descriptografaParametro($this->getParam('id')), null, null, null);
        $dados['dicas'] = $pesquisa;

        $autor = new autorDicaSolucaoModel();
        $autorEditor = $autor->autorDicasSolucoes(null, null, null, null, 'autorDicaSolucao.codigo_dica =' . $this->descriptografaParametro($this->getParam('id')), null, null, null);
        $dados['autor'] = $autorEditor;

        $this->View('novaDicaSolucao', $dados);
    }

    public function alterar()
    {
        if ($_POST['problema'] == '')
        {
            $this->msgRetorno('Importante', 'Favor descreva a situação', 'error');
            exit;
        }

        if (is_null($_POST['categoria']))
        {
            $this->msgRetorno('Importante', 'Favor selecione uma ou mais categorias relacionadas à sua postagem', 'error');
            exit;
        }

        if (is_null($_POST['aplicativos']))
        {
            $this->msgRetorno('Importante', 'Favor selecione um ou mais aplicativos relacionados à dica ou solução', 'error');
            exit;
        }

        if (is_null($_POST['categoria']))
        {
            $this->msgRetorno('Importante', 'Favor descreva a solução para a situção que você citou.', 'error');
            exit;
        }

        $dicas = new dicasSolucaoModel();
        $dicas->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "problema" => $_POST['problema'],
                "editar_publico" => $_POST['editar_publico'],
                "solucaoProblema" => $_POST['solucao'],
                "status" => 0
            ),
            'codigo =' . $this->descriptografaParametro($this->getParam('id'))
        );

        $autor = new autorDicaSolucaoModel();
        $autor->insert(
            null,
            array(
                "codigo_funcionario" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
                "codigo_dica" => $this->descriptografaParametro($this->getParam('id')),
                "autor_ou_editor" => 2,
                "data" => $this->DataHora()
            )
        );

        $categoriaRelaciona = new relDicaCategoriaModel();
        $categoriaRelaciona->delete('codigo_dica =' . $this->descriptografaParametro($this->getParam('id')));

        foreach ($_POST['categoria'] as $cat)
        {
            $categoriaRelaciona->insert(
                null,
                array(
                    "codigo_categoria" => $cat,
                    "codigo_dica" => $this->descriptografaParametro($this->getParam('id'))
                )
            );
        }

        $aplicativoRelaciona = new relDicaAplicativoModel();
        $aplicativoRelaciona->delete('codigo_dica =' . $this->descriptografaParametro($this->getParam('id')));

        foreach ($_POST['aplicativos'] as $app)
        {
            $aplicativoRelaciona->insert(
                null,
                array(
                    "codigo_aplicativo" => $app,
                    "codigo_dica" => $this->descriptografaParametro($this->getParam('id'))
                )
            );
        }

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'ALTEROU DICA OU SOLUCAO DE PROBLEMAS: ' . $_POST['titulo']);

        $result = array(
            "tipo" => 1,
            "modal" => false,
            "titulo" => "Concluído",
            "descricao" => "Atualização realizada com sucesso",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => "/dicasSolucao/index/" . date('Y') . "/60",
            "btnClose" => true,
            "irPara" => "/dicasSolucao/index/" . date('Y') . "/60"
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    public function uploadImg()
    {
        $app = new uploadImagemHelper();
        $dimensao = $app->getDimensao(800, $_FILES['file'], 'w');
        $imgs = $app->enviar($_FILES['file'], 'uploads/img/temp/', $dimensao['largura'], $dimensao['altura']);

        $bucket = model::configuracao();

        require_once('system/helpers/apiAwsHelper.php');
        //aqui instancia o helper q faz o upload do icone e dos dados do aplicativo
        $aws = new apiAws();
        $aws->upload('uploads/img/temp/' . $imgs['nomeImg'], $imgs['nomeImg'], $bucket['bucketAction']['bucketIcone'] . '/' . $bucket['bucketAction']['arquivosDicasSolucoes'], 'publico');

        unlink('uploads/img/temp/' . $imgs['nomeImg']);

        $response = new StdClass;
        //$response->link = $bucket['bucketAction']['urlPublica']. '/' .$bucket['bucketAction']['arquivosDicasSolucoes'] .'/'. $imgs['nomeImg'];
        $response->link = $bucket['bucketAction']['urlS3'] . $bucket['bucketAction']['bucketIcone'] . '/' . $bucket['bucketAction']['arquivosDicasSolucoes'] . '/' . $imgs['nomeImg'];
        echo stripslashes(json_encode($response));
    }

    public function getCategoria()
    {
        $db = new categoriaDicaSolucaoModel();
        $categorias = $db->consultaCategoria(null, null, null, null, null, null, null, null);

        echo json_encode($categorias);
    }

    public function novaCategoria()
    {
        $categoria = new categoriaDicaSolucaoModel();
        $categoria->insert(
            null,
            array(
                "nome" => $_POST['nomeCategoria'],
                "status" => 1
            )
        );

        header("Location: /dicasSolucao/novo/" . date('Y') . "/60");
    }

    public function listaDicaSolucao()
    {
        if ($this->verificaAction(26) != true)
        {
            header("Location: /dicasSolucao/index/" . date('Y') . "60/ac/2/msg/Você não tem permissão para acessar este recurso!");
        }

        $dicas = new dicasSolucaoModel();
        $pesquisa = $dicas->consultaDicasSolucoes(null, null, null, null, 'dicasSolucoes.status != 2', null, 'codigo desc', null);
        $dados['listaDicas'] = $this->queryUnique($pesquisa, 'codigo');

        $this->View('dataDicaSolucao', $dados);
    }

    public function buscar()
    {
        if ($this->getParam('cat') != 0)
        {
            $categorias = $this->getParam('cat');
            $categoria = 'relCategoriaDicaSolucao.codigo_categoria IN (' . $categorias . ') and ';
        }

        if ($this->getParam('app') != 0)
        {
            $aplicativos = $this->getParam('app');
            $aplicativo .= 'relAplicativoDicaSolucao.codigo_aplicativo IN (' . $aplicativos . ') and ';
        }

        $palavras = explode(" ", $this->getParam('busca'));
        $maiorChave = max(array_keys($palavras));
        /*
        foreach ($palavras as $key => $palavraChave) {

          if ($key == 0) {
            $palavraProblema .= 'dicasSolucoes.problema like "%'.$palavraChave.'%"';
            $palavraSolucao .= 'dicasSolucoes.solucaoProblema like "%'.$palavraChave.'%"';
          }
          else{
            $palavraProblema .= ' and dicasSolucoes.problema like "%'.$palavraChave.'%"';
            $palavraSolucao .= ' and dicasSolucoes.solucaoProblema like "%'.$palavraChave.'%"';

          }

        }
 */

        //$where = $categoria.$aplicativo.'dicasSolucoes.problema like "%'.$this->getParam('busca').'%" COLLATE utf8_unicode_ci OR '.$categoria.$aplicativo.'dicasSolucoes.solucaoProblema LIKE "%'.$this->getParam('busca').'%" COLLATE utf8_unicode_ci;';
        //$where = $categoria.$aplicativo.$palavraProblema.' OR '.$categoria.$aplicativo.$palavraSolucao.';';
        //$where = 'dicasSolucoes.codigo != 9000'.$opa.';';

        //$where = 'dicasSolucoes.problema like "%preto%branco%"';


        $dicas = new dicasSolucaoModel();
        //$pesquisa = $dicas->consultaDicasSolucoes(null,null,null,null,'dicasSolucoes.status != 0 and dicasSolucoes.status != 2 and '.$where,null,null,null);
        $pesquisa = $dicas->consultaDicasSolucoes(null, null, null, null, "dicasSolucoes.status != 0 and dicasSolucoes.status != 2", " AND " . $categoria . $aplicativo . " MATCH(dicasSolucoes.problema, dicasSolucoes.solucaoProblema) AGAINST('" . $this->getParam('busca') . "')", "dicasSolucoes.dislikes ASC, dicasSolucoes.likes DESC", null);

        foreach ($pesquisa as $key => $itens)
        {
            $resultado[] = array("codigo" => $itens['codigo'], "data_alt" => $this->converteData->ConvDate($itens['data_alt']), "problema" => $itens['problema'], "solucaoProblema" => strip_tags(substr($itens['solucaoProblema'], 0, 550)) . ' ...', "resolveu" => $itens['resolveu']);
        }

        print_r(json_encode($this->queryUnique($resultado, 'codigo')));
    }

    public function detalhe()
    {
        $dicas = new dicasSolucaoModel();
        $pesquisa = $dicas->detalheDicasSolucoes(null, null, null, null, 'dicasSolucoes.codigo =' . $this->getParam('id'), null, null, null);
        $dados['dicas'] = $pesquisa;

        $autor = new autorDicaSolucaoModel();
        $autorEditor = $autor->autorDicasSolucoes(null, null, null, null, 'autorDicaSolucao.codigo_dica =' . $this->getParam('id'), null, "autorDicaSolucao.codigo DESC", 1);
        $dados['autor'] = $autorEditor;

        $dbTeste = new relDicaSolucaoLikeModel();
        $listaRDSRe = $dbTeste->consultaRelDicaSolucaoLike(null, array("COUNT(relDicasolucaoLike.codigo) AS totalResolvido" => ""), null, null, "relDicasolucaoLike.codigo_dica_solucao = {$this->getParam('id')}", "AND relDicasolucaoLike.resolveu = 1", null, null);
        $listaRDSNRe = $dbTeste->consultaRelDicaSolucaoLike(null, array("COUNT(relDicasolucaoLike.codigo) AS totalNResolvido" => ""), null, null, "relDicasolucaoLike.codigo_dica_solucao = {$this->getParam('id')}", "AND relDicasolucaoLike.nao_resolveu = 1", null, null);

        $dados['listaRDS'] = array("totalResolvido" => $listaRDSRe[0]["totalResolvido"], "totalNResolvido" => $listaRDSNRe[0]["totalNResolvido"]);

        $this->View('detalhesDicaSolucao', $dados);
    }

    public function deletar()
    {
        $dicas = new dicasSolucaoModel();
        $dicas->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status" => 2
            ),
            'codigo =' . $_POST['filtro']
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'DELETOU', $acao = 'DELETOU DICA OU SOLUCAO DE PROBLEMAS, CODIGO: ' . $_POST['filtro']);
    }

    public function mudaStatus()
    {
        if ($_POST['filtro']['status'] == 0)
        {
            $status = 1;
        }
        if ($_POST['filtro']['status'] == 1)
        {
            $status = 0;
        }

        $dicas = new dicasSolucaoModel();
        $dicas->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status" => $status
            ),
            'codigo =' . $_POST['filtro']['codigo']
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTEROU', $acao = 'ALTEROU O STATUS DICA OU SOLUCAO DE PROBLEMAS, CODIGO: ' . $_POST['filtro']);
    }

    private function msgRetorno($titulo, $msg, $tipo)
    {
        $result = array(
            "tipo" => 2,
            "modal" => false,
            "titulo" => $titulo,
            "descricao" => $msg,
            "desktop" => false,
            "tipoMsg" => $tipo,
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => null,
            "btnClose" => true
        );

        echo(json_encode($result));
    }

    public function like()
    {
        if ($_POST['filtro'][0] == 1)
        {
            $resolveu = 1;
            $nResolveu = 0;
            $colum = array("dicasSolucoes.likes" => "");
            $columUp = "likes";
        }
        else
        {
            $resolveu = 0;
            $nResolveu = 1;
            $colum = array("dicasSolucoes.dislikes" => "");
            $columUp = "dislikes";
        }

        $dbDS = new relDicaSolucaoLikeModel();
        $dbDS->insert(
            null,
            array(
                "data_cad" => $this->DataHora(),
                "codigo_atendimento" => $this->descriptografaParametro($_POST['filtro'][2]),
                "codigo_dica_solucao" => $_POST['filtro'][1],
                "codigo_usuario" => $this->auth->userData('codigo'),
                "resolveu" => $resolveu,
                "nao_resolveu" => $nResolveu,
                "status" => 1
            )
        );

        $dbDSR = new dicasSolucaoModel();
        $listaDSR = $dbDSR->consultaDicaSolucoesAll(null, $colum, null, null, "dicasSolucoes.codigo = {$_POST['filtro'][1]}", null, null, null);

        $dbDSR->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "" . $columUp . "" => $listaDSR[0][$columUp] + 1
            ),
            "dicasSolucoes.codigo = {$_POST['filtro'][1]}"
        );


        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'GRAVOU OPNIÃO DICA E SOLUÇÃO CÓDIGO = ' . $_POST['filtro'][1] . ' - STATUS SOLUÇÃO RESOLVIDO = ' . $resolveu . ' | NÃO RESOLVIDO ' . $nResolveu);

        $result = array(
            "tipo" => 1,
            "modal" => false,
            "titulo" => "Concluído",
            "descricao" => "Opnião gravada com sucesso",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => false,
            "btnClose" => true
        );

        $this->setAlertMsg($result);
    }
}
