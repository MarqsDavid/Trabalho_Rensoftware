<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);
class sugestaoMelhoria extends Controller
{

    public function index_Action()
    {

        $whereTitulo = null;
        $whereConteudo = null;
        $whereAutor = null;

        $filtro = $this->getQueryStrinParametro($_SERVER[REQUEST_URI]);

        if (!is_null($filtro['busca']))
        {

            $palavras = explode(" ", $filtro['busca']);
            foreach ($palavras as $p)
            {

                $whereTitulo .= ' and sugestaoCompromisso.titulo LIKE "%' . $p . '%" COLLATE utf8_unicode_ci';
                $whereConteudo .= ' and sugestaoCompromisso.conteudo LIKE "%' . $p . '%" COLLATE utf8_unicode_ci';
                $whereAutor .= ' and funcionario.nome LIKE "%' . $p . '%" COLLATE utf8_unicode_ci';
            }

            $condicaoBusca = 'sugestaoCompromisso.status = 1' . $whereTitulo . ' or sugestaoCompromisso.status = 1' . $whereConteudo . ' or sugestaoCompromisso.status = 1' . $whereAutor;

        }
        else
        {
            $condicaoBusca = 'sugestaoCompromisso.status = 1';
        }

        $db = new sugestaoMelhoriaModel();
        $dados['sugestao'] = $db->consultaSugestao(null, null, null, null, $condicaoBusca, null, 'sugestaoCompromisso.rancking desc, sugestaoCompromisso.codigo desc', 100);

        //consulta quais itens foram concordados pelo usuario atual
        $participante = new participanteSugestaoMelhoriaModel();
        $concordadosPorMin = $participante->consultaParticipante(null, ['cod_sugestao' => ''], null, null, 'cod_funcionario =' . $_SESSION['dataEntidade'][0]['codigoFuncionario'], null, null, null);
        $dados['concordados'] = array_column($concordadosPorMin, 'cod_sugestao');

        $this->view('sugestaoMelhoria/lista', $dados);
    }

    public function novo()
    {

        $aplivativo = new aplicativoModel();

        if ($_SESSION['userData']['tipo_entidade'] == 2)
        {

            $dados['listaApp'] = $aplivativo->consultaClienteAplicativo(null, null, null, null, 'clienteAplicativo.codigo_cliente =' . $_SESSION['dataEntidade'][0]['codigoEntidade'], null, null, null);

        }
        else
        {
            $dados['listaApp'] = $aplivativo->consultaAplicativoVendaNew(null, null, null, null, 'aplicativo.ativo = 1 and aplicativo.comercial = 1', null, null, null);
            $dados['listaApp'] = $this->queryUnique($dados['listaApp'], 'codigo');
        }

        $this->view('sugestaoMelhoria/novo', $dados);
    }

    public function gravar()
    {
        $this->VerificaAcao(2);
        $resultado = null;

        if ($_POST['titulo'] == "")
        {
            $resultado = $this->msg('Favor informe o título', 'error');
            exit;
        }
        if ($_POST['aplicativo'] == "")
        {
            $resultado = $this->msg('Favor selecione o aplicativo relacionado', 'error');
            exit;
        }
        if ($_POST['descricao'] == "")
        {
            $resultado = $this->msg('Favor descreva sua sugestão', 'error');
            exit;
        }
        else
        {

            $db = new sugestaoMelhoriaModel();
            $codigo = $this->codigoMax('sugestaoCompromisso') + 1;

            if ($_FILES['img']['name'] != '')
            {

                $app = new uploadImagemHelper();
                $imagem = $app->uploadMultiplo($_FILES['img'], 'uploads/img/temp/', 500, 500);

                $bucket = model::configuracao();

                foreach ($imagem as $img)
                {

                    $awsUpload = new awsHelper();
                    $awsUpload->setNomeArquivo($img['nomeImg']);
                    $awsUpload->setNomeBucket($bucket['bucketAction']['bucketPastaSugestaoMelhorias']);
                    $awsUpload->setFile($img['caminhoImgTemp']);
                    $awsUpload->setVisibilidade('public-read');
                    $awsUpload->subir();

                    unlink($img['caminhoImgTemp']);

                    $galeria = new galeriaSugestaoMelhoriaModel();
                    $galeria->insert(null, array(
                        "data_cad" => $this->DataHora(),
                        "cod_sugestao" => $codigo,
                        "img" => $img['nomeImg'],
                        "status" => 1
                    ));
                }
            }

            $db->insert(null, array(
                "codigo" => $codigo,
                "data_cad" => $this->DataHora(),
                "titulo" => strip_tags($_POST['titulo']),
                "conteudo" => strip_tags($_POST['descricao']),
                "rancking" => 0,
                "cod_funcionario" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
                "cod_aplicativo" => strip_tags($_POST['aplicativo']),
                "status" => 1
            ));

            $resultado = $this->msg('Cadastrado com sucesso', 'success', '/sugestaoMelhoria/detalhe/' . date('Y') . '/83/codigo/' . $this->criptografaParametro($codigo));
        }

    }

    public function editar()
    {

        $codigo = $this->descriptografaParametro($this->getParam('codigo'));

        $aplivativo = new aplicativoModel();

        if ($_SESSION['userData']['tipo_entidade'] == 2)
        {

            $dados['listaApp'] = $aplivativo->consultaClienteAplicativo(null, null, null, null, 'clienteAplicativo.codigo_cliente =' . $_SESSION['dataEntidade'][0]['codigoEntidade'], null, null, null);

        }
        else
        {
            $dados['listaApp'] = $aplivativo->consultaAplicativoVendaNew(null, null, null, null, 'aplicativo.ativo = 1 and aplicativo.comercial = 1', null, null, null);
            $dados['listaApp'] = $this->queryUnique($dados['listaApp'], 'codigo');
        }

        $db = new sugestaoMelhoriaModel();
        $dados['sugestao'] = $db->consultaSugestao(null, null, null, null, 'sugestaoCompromisso.codigo =' . $codigo, null, null, 1);

        $galeria = new galeriaSugestaoMelhoriaModel();
        $dados['imagens'] = $galeria->consultaGaleria(null, null, null, null, 'cod_sugestao =' . $codigo, null, null, null);

        $this->view('sugestaoMelhoria/editar', $dados);
    }

    public function alterar()
    {
        $this->VerificaAcao(3);
        $resultado = null;

        if ($_POST['titulo'] == "")
        {
            $resultado = $this->msg('Favor informe o título', 'error');
            exit;
        }

        if ($_POST['descricao'] == "")
        {
            $resultado = $this->msg('Favor descreva sua sugestão', 'error');
            exit;
        }
        else
        {

            $db = new sugestaoMelhoriaModel();
            $codigo = $this->descriptografaParametro($this->getParam('codigo'));

            //verifica se o usuario que esta editando é mesmo o autor
            $autor = $db->lista(null, ['cod_funcionario' => ''], null, null, 'codigo =' . $codigo, null, null, null);
            if ($autor[0]['cod_funcionario'] == $_SESSION['dataEntidade'][0]['codigoFuncionario'])
            {

                if ($_FILES['img']['name'] != '')
                {

                    $app = new uploadImagemHelper();
                    $imagem = $app->uploadMultiplo($_FILES['img'], 'uploads/img/temp/', 500, 500);

                    $bucket = model::configuracao();

                    foreach ($imagem as $img)
                    {

                        $awsUpload = new awsHelper();
                        $awsUpload->setNomeArquivo($img['nomeImg']);
                        $awsUpload->setNomeBucket($bucket['bucketAction']['bucketPastaSugestaoMelhorias']);
                        $awsUpload->setFile($img['caminhoImgTemp']);
                        $awsUpload->setVisibilidade('public-read');
                        $awsUpload->subir();

                        unlink($img['caminhoImgTemp']);

                        $galeria = new galeriaSugestaoMelhoriaModel();
                        $galeria->insert(null, array(
                            "data_cad" => $this->DataHora(),
                            "cod_sugestao" => $codigo,
                            "img" => $img['nomeImg'],
                            "status" => 1
                        ));
                    }
                }

                foreach ($_POST['deletaImg'] as $apagar)
                {
                    $galeria = new galeriaSugestaoMelhoriaModel();
                    $galeria->delete('codigo =' . $apagar);
                }

                $db->update(null, array(
                    "data_alt" => $this->DataHora(),
                    "titulo" => strip_tags($_POST['titulo']),
                    "conteudo" => strip_tags($_POST['descricao']),
                    "cod_aplicativo" => strip_tags($_POST['aplicativo'])
                ), 'codigo =' . $codigo);

                $resultado = $this->msg('Atualizado com sucesso', 'success', '/sugestaoMelhoria/detalhe/' . date('Y') . '/83/codigo/' . $this->criptografaParametro($codigo));
            }
            else
            {
                $resultado = $this->msg('Você não pode editar este item', 'error');
            }
        }

    }

    public function concordar()
    {

        $codigo = $this->descriptografaParametro($this->getParam('codigo'));

        $sugestao = new sugestaoMelhoriaModel();
        $rancking = $sugestao->listaParticipante(null, null, null, null, 'sugestaoCompromisso.codigo =' . $codigo, null, null, null);

        $gostaram = array_column($rancking, 'votante');
        if ($gostaram[0] != '')
        {
            $total = count($gostaram);
        }
        else
        {
            $total = 0;
        }

        if (!in_array($_SESSION['dataEntidade'][0]['codigoFuncionario'], $gostaram))
        {
            $sugestao->update(null, array(
                "data_alt" => $this->DataHora(),
                "rancking" => $total + 1
            ), 'codigo =' . $codigo);

            $participante = new participanteSugestaoMelhoriaModel();
            $participante->insert(null, array(
                "data_cad" => $this->DataHora(),
                "cod_sugestao" => $codigo,
                "cod_funcionario" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
                "status" => 1,
            ));
        }

        $referer = getallheaders()['Referer'];
        header('Location: ' . $referer);
    }

    public function discordar()
    {

        $codigo = $this->descriptografaParametro($this->getParam('codigo'));

        $sugestao = new sugestaoMelhoriaModel();
        $rancking = $sugestao->listaParticipante(null, null, null, null, 'sugestaoCompromisso.codigo =' . $codigo, null, null, null);

        $disgostaram = array_column($rancking, 'votante');
        $gostaram = array_column($rancking, 'votante');
        if ($gostaram[0] != '')
        {
            $total = count($gostaram);
        }
        else
        {
            $total = 0;
        }

        if (in_array($_SESSION['dataEntidade'][0]['codigoFuncionario'], $disgostaram))
        {

            if ($rancking[0]['rancking'] > 0)
            {
                $sugestao->update(null, array(
                    "data_alt" => $this->DataHora(),
                    "rancking" => $total - 1
                ), 'codigo =' . $codigo);

                $participante = new participanteSugestaoMelhoriaModel();
                $participante->delete("cod_funcionario =" . $_SESSION['dataEntidade'][0]['codigoFuncionario'] . " and cod_sugestao =" . $codigo);
            }
        }

        $referer = getallheaders()['Referer'];
        header('Location: ' . $referer);
    }

    public function detalhe()
    {

        $codigo = $this->descriptografaParametro($this->getParam('codigo'));

        $db = new sugestaoMelhoriaModel();
        $dados['sugestao'] = $db->consultaSugestao(null, null, null, null, 'sugestaoCompromisso.codigo =' . $codigo, null, 'sugestaoCompromisso.codigo desc', 100);

        $galeria = new galeriaSugestaoMelhoriaModel();
        $dados['imagens'] = $galeria->consultaGaleria(null, null, null, null, 'cod_sugestao =' . $codigo, null, null, null);

        //consulta quais itens foram concordados pelo usuario atual
        $participante = new participanteSugestaoMelhoriaModel();
        $concordadosPorMin = $participante->consultaParticipante(null, ['cod_sugestao' => ''], null, null, 'cod_funcionario =' . $_SESSION['dataEntidade'][0]['codigoFuncionario'], null, null, null);
        $dados['concordados'] = array_column($concordadosPorMin, 'cod_sugestao');

        $this->view('sugestaoMelhoria/detalhe', $dados);
    }

    public function participantes()
    {

        $codigo = $this->descriptografaParametro($this->getParam('codigo'));

        $db = new sugestaoMelhoriaModel();
        $dados['sugestao'] = $db->consultaSugestao(null, null, null, null, 'sugestaoCompromisso.codigo =' . $codigo, null, 'sugestaoCompromisso.codigo desc', 15);

        //consulta quais itens foram concordados pelo usuario atual
        $participante = new participanteSugestaoMelhoriaModel();
        $dados['concordados'] = $participante->participanteConcorda(null, null, null, null, 'participanteSugestaoCompromisso.cod_sugestao =' . $codigo, null, 'participanteSugestaoCompromisso.codigo desc', 20);

        $this->view('sugestaoMelhoria/participantes', $dados);
    }

    public function gerenciar()
    {

        if ($this->verificaAction(36) != true)
        {
            header('Location: ' . $this->getEstadoUrl('/sugestaoMelhoria/index_action'));
        }

        $whereTitulo = null;
        $whereConteudo = null;

        $filtro = $this->getQueryStrinParametro($_SERVER[REQUEST_URI]);

        if (!is_null($filtro['busca']))
        {

            $palavras = explode(" ", $filtro['busca']);
            foreach ($palavras as $p)
            {

                $whereTitulo .= ' and sugestaoCompromisso.titulo LIKE "%' . $p . '%" COLLATE utf8_unicode_ci';
                $whereConteudo .= ' and sugestaoCompromisso.conteudo LIKE "%' . $p . '%" COLLATE utf8_unicode_ci';
            }

            $condicaoBusca = 'sugestaoCompromisso.status < 3' . $whereTitulo . ' or sugestaoCompromisso.status < 3' . $whereConteudo;

        }
        else
        {
            $condicaoBusca = 'sugestaoCompromisso.status < 3';
        }

        $db = new sugestaoMelhoriaModel();
        $dados['sugestao'] = $db->consultaSugestao(null, null, null, null, $condicaoBusca, null, 'sugestaoCompromisso.rancking desc, sugestaoCompromisso.codigo desc', 15);

        $this->view('sugestaoMelhoria/gerenciar', $dados);
    }

    public function atualizaStatus()
    {

        $codigo = $this->descriptografaParametro($this->getParam('codigo'));
        $status = $this->getParam('status');

        $sugestao = new sugestaoMelhoriaModel();
        $sugestao->update(null, array(
            "data_alt" => $this->DataHora(),
            "status" => $status
        ), 'codigo =' . $codigo);

        $referer = getallheaders()['Referer'];
        header('Location: ' . $referer);
    }

    private function msg($msg, $tipo, $rota = null)
    {

        if ($tipo == 'success')
        {
            $referer = getallheaders()['Referer'];
            $titulo = 'Concluído';
        }
        else
        {
            $titulo = 'Atenção';
            $referer = null;
        }

        if (!is_null($rota))
        {
            $referer = $rota;
        }

        $result = array(
            "tipo" => 1,
            "modal" => false,
            "titulo" => $titulo,
            "descricao" => $msg,
            "desktop" => false,
            "tipoMsg" => $tipo,
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => "",
            "btnClose" => true,
            "irPara" => $referer
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

}