<?php

class modeloDocumento extends Controller
{

    public function index_Action()
    {

        $db = new modeloDocumentoModel();
        $documento = $db->consultaModeloDocumento(null, null, null, null, null, null, 'codigo DESC', null);

        $dados['listaDocumento'] = $documento;
        $this->view('dataModeloDocumento', $dados);
    }

    public function novo()
    {

        $this->view('novoModeloDocumento');
    }

    public function criar()
    {

        if ($_FILES['arquivo'] != "" || $_POST['nome'] != "")
        {

            $diretorio = "uploads/modeloDocumento/";
            $geraNome = 'documento' . $_SESSION['userData']['codigo'] . date('dmYhis');//gerar nome para a pasta temporaria

            mkdir($diretorio . $geraNome, 0777, true); // Cria pasta temporaria

            $upload = new uploadArquivoHelper();
            $upload->setArquivo($_FILES['arquivo']);
            $upload->setDiretorio($diretorio . $geraNome . '/');
            $upload->subirAquivoTemp();

            // abre o diretório onde acabou de ser upado o arquivo e verifica se existe um arquivo zip na pasta. Se existe extrai os arquivos
            $ponteiro = opendir($diretorio . $geraNome . '/');
            // monta os vetores com os itens encontrados na pasta
            while ($nome_itens = readdir($ponteiro))
            {

                $arquivoDaPasta = pathinfo($nome_itens);
                if ($arquivoDaPasta['extension'] == 'zip')
                {//verifica se existe um arquivo zip na pasta
                    // Criando o objeto
                    $z = new ZipArchive();
                    // Abrindo o arquivo para leitura/escrita
                    $abriu = $z->open($diretorio . $geraNome . '/' . $arquivoDaPasta['basename']);
                    if ($abriu === true)
                    {
                        // Extraindo todo conteudo no diretorio criado
                        $z->extractTo($diretorio . $geraNome . '/');
                        // Fechando o arquivo
                        $z->close();
                    }
                    else
                    {
                        echo 'Erro: ' . $abriu;
                    }
                }
            }


            // abre o diretório onde acabou de ser upado o arquivo verifica se existe um arquivo html ou htm na pasta
            $ponteiro = opendir($diretorio . $geraNome . '/');
            // monta os vetores com os itens encontrados na pasta
            while ($nome_itens = readdir($ponteiro))
            {

                $arquivoDaPasta = pathinfo($nome_itens);
                if ($arquivoDaPasta['extension'] == 'htm' || $arquivoDaPasta['extension'] == 'html')
                {
                    $htmlPasta = $arquivoDaPasta['basename'];
                }
            }

            $html = file_get_contents($diretorio . $geraNome . '/' . $htmlPasta, 0, $ctx);//conteudo do arquivo html
            preg_match_all('/(src)=("[^"]*")/i', $html, $imgsHtml);
            preg_match_all('/(?<=background-image)\s*:\s*url\s*\(\s*(\S+)\s*\);/', $html, $bgImgsHtml);

            $bucket = model::configuracao()['bucketAction'];
            $imagemDiretorio = $this->protocolo() . $bucket['bucketModeloDocumento'] . "." . $bucket['urlPublica'] . "/" . $bucket['pastaModeloDocumento'];

            //altera o caminho nas tags img
            $contador = count($imgsHtml[0]);
            for ($i = 0; $i < $contador; $i++)
            {
                $addCaminhoImagem[] = str_replace('src="', $imagemDiretorio . '/' . $geraNome . '/', $imgsHtml[0][$i]);
                $nomeImagemCompleto[] = substr($addCaminhoImagem[$i], 0, -1);
            }

            //altera o caminho nas tags background-image:url
            $contadorBg = count($bgImgsHtml[1]);
            for ($ig = 0; $ig < $contadorBg; $ig++)
            {

                //echo str_replace($bgImgsHtml[1], 'http://222.222.3.234/'.$diretorio.$geraNome.'/'.$bgImgsHtml[1], $html);
                //$nomeImagemCompleto[] = substr($addCaminhoImagem[$i],0,-1);
                $original[] = $bgImgsHtml[1][$ig];
                $nova[] = $imagemDiretorio . '/' . $geraNome . '/' . $bgImgsHtml[1][$ig];
            }

            for ($i = 0; $i < $contador; $i++)
            {

                $original[] = $imgsHtml[0][$i];
                $nova[] = 'src="' . $nomeImagemCompleto[$i] . '"';
            }

            $htmlPronto = str_replace($original, $nova, $html);
            $codificaConteudo = base64_encode($htmlPronto);

            $db = new modeloDocumentoModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "nome" => ($_POST['nome']),
                "html" => $codificaConteudo,
                "status" => 1
            ));
            //$logs = new logsAplicacaoHelper();
            //$logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO STATUS DE PROSPECT: '.$_POST['nome']);


            //$dados['modelo'] = $htmlPronto;

            //$this->view('visualizaModeloDocumento', $dados);
            // definindo um array para exibir os erros
            require_once(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');
            //aqui instancia o helper q faz o upload do icone e dos dados do aplicativo
            $aws = new apiAws();
            $aws->uploadPasta(DIR_APLICACAO . '/' . $diretorio, $bucket['bucketModeloDocumento'] . "/" . $bucket['pastaModeloDocumento'], 'publico');

            //exclui pasta temporaria
            $this->limpaPasta($diretorio . $geraNome . '/');
            rmdir($diretorio . $geraNome);

            header("Location: /modeloDocumento/novo/" . date('Y') . "/29/resultado/sucesso/doc/" . $_POST['nome']);
        }
        else
        {
            header("Location: /modeloDocumento/novo/" . date('Y') . "/29/ac/2/msg/Não cadastrado. Favor preencher todos os campos!/status/1");
        }
    }

    public function visualizar()
    {

        $db = new modeloDocumentoModel();
        $documento = $db->consultaModeloDocumento(null, null, null, null, "nome = '{$this->getParam(doc)}'", null, 'codigo DESC', 1);

        $dados['listaDocumento'] = $documento;
        $this->view('visualizaModeloDocumento', $dados);
    }

    public function gerar()
    {

        $db = new modeloDocumentoModel();
        $documento = $db->consultaModeloDocumento(null, null, null, null, "codigo = '{$this->getParam(cod)}'", null, 'codigo DESC', 1);
        $dadosHtml = base64_decode($documento[0]['html']);

        $exporta = new exportaDadosHelper();

        if ($this->getParam("tipo") == 'doc')
        {
            $exporta->paraDOC($dadosHtml, $this->getParam('nome') . '.rtf');
        }

        if ($this->getParam("tipo") == 'pdf')
        {
            $exporta->paraPDF($dadosHtml, $this->getParam('nome') . '.pdf', 'P', 'A4', 'pt', true, 'utf-8', 10, 'arial');
        }

    }

    public function apagarTudo()
    {

        $this->limpaPasta('uploads/modeloDocumento/');
        //rmdir('uploads/modeloDocumento');
    }

}