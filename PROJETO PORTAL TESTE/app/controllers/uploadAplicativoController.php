<?php

use Symfony\Polyfill\Util\Binary;

class uploadAplicativo extends Controller
{
    public function index_Action()
    {
        $this->view('uploadAplicativo');
    }

    public function upload()
    {
        set_time_limit(0);

        $this->VerificaAcao(2);

        $token = 'RA' . sha1(date('h:i:s'));
        $tamanhoArquivo = filesize($_FILES['file']['tmp_name']);

        //se o arquivo for maior que 80MB retorna mensagem
        if (isset($tamanhoArquivo))
        {
            $conversao = new conversaoHelper();

            if ($conversao->soNumero($conversao->tamanhoFile($tamanhoArquivo)) > 8000)
            {
                $result = array(
                    "tipo" => 1,
                    "modal" => true,
                    "titulo" => "Atenção",
                    "descricao" => "O arquivo que você está tentando enviar excede o limite máximo de 80MB",
                    "desktop" => false,
                    "tipoMsg" => "error",
                    "ocultarAuto" => true,
                    "tempoDuracao" => 5000,
                    "redirecionamento" => true,
                    "btnClose" => true,
                    "irPara" => ''
                );
                $this->setAlertMsg($result);
                echo json_encode($result);
                exit;
            }
        }

        $nomeOriginal = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        $nomeNovo = 'arquivo' . substr(md5(uniqid(rand(), true)), 3, 6) . '.' . end(explode('.', $nomeOriginal));

        $app = new uploadImagemHelper();
        $sis = $app->enviar($_FILES['arquivo'], DIR_APLICACAO . '/uploads/img/temp/');

        $novoApp = new downloadRepresentanteModel();
        $novoApp->insert(
            null,
            array(
                "ativo" => 1,
                "created_at" => $this->DataHora(),
                "nome" => $_POST['nome'],
                "observacao" => $_POST['observacao'],
                "tipo_anexo" => $_POST['tipoArquivo'],
                "token" => $token,
                "tipo_app" => 1,
                "imagem" => $sis['nomeImg']
            )
        );

        $permissao = new permissoesDownloadModel();
        $permissao->insert(null, array(
            "codigo_usuario" => $this->auth->userData('codigo'),
            "aplicativo_token_representante" => $token
        ));

        $anexo = new Model();
        $anexo->insert('download_representante_anexo', array(
            "created_at" => $this->DataHora(),
            "versao" => ($_POST['versao']),
            "url" => ($_POST['url']),
            "nome_arquivo" => ($nomeNovo),
            "tamanho" => $tamanhoArquivo,
            "aplicativo_token" => $token,
            "status_upload" => 1,
            "hora_inicio_upload" => date("Y-m-d H:i:s")
        ));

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

        if ($_POST['tipoArquivo'] == 0)
        {
            //aqui chama o metodo para upload do zip com os arquivos do aplicativo
            $aws = new awsHelper();
            $aws->setNomeBucket($bucket['bucketAction']['arquivoApp']);
            $aws->setNomeArquivo($nomeNovo);
            $aws->setFile($_FILES['file']['tmp_name']);
            $aws->setVisibilidade('private');
            $aws->subir();
        }

        $result = array(
            "tipo" => 1,
            "modal" => true,
            "titulo" => "Atenção",
            "descricao" => "Cadastro realizado com sucesso",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => true,
            "tempoDuracao" => 5000,
            "redirecionamento" => true,
            "btnClose" => true,
            "irPara" => '/downloadAplicativo/index/' . date('Y') . '/14'
        );

        $this->setAlertMsg($result);
        echo json_encode($result);
        exit;
    }

    public function atualizaVersao()
    {
        $this->VerificaAcao(68);

        $tamanhoArquivo = filesize($_FILES['arquivo']['tmp_name']);

        $nomeOriginal = strtolower(pathinfo($_FILES['arquivo']['name'], PATHINFO_EXTENSION));
        $nomeNovo = 'arquivo' . substr(md5(uniqid(rand(), true)), 3, 6) . '.' . end(explode('.', $nomeOriginal));

        $anexo = new downloadRepresentanteAnexoModel();
        $anexo->insert(null, array(
            "created_at" => $this->DataHora(),
            "versao" => ($_POST['versao']),
            "nome_arquivo" => $nomeNovo,
            "tamanho" => $tamanhoArquivo,
            "aplicativo_token" => $this->getParam('token')
        ));

        $bucket = model::configuracao();

        require_once('system/helpers/apiAwsHelper.php');
        //aqui instancia o helper q faz o upload do icone e dos dados do aplicativo
        $aws = new apiAws();
        $aws->upload($_FILES['arquivo']['tmp_name'], $nomeNovo, $bucket['bucketAction']['arquivoApp'], 'privado');

        header("Location: /downloadAplicativo/index/" . date('Y') . "/14/ac/2/msg/Aplicativo atualizado com sucesso!/status/1");
    }

    public function atualizaUrl()
    {
        $this->VerificaAcao(68);

        $anexo = new downloadRepresentanteAnexoModel();
        $anexo->update(null, array(
            "versao" => ($_POST['versao']),
            "url" => ($_POST['url'])
        ), "aplicativo_token='{$this->getParam('token')}'");

        header("Location: /downloadAplicativo/index/" . date('Y') . "/14/ac/2/msg/O link para download foi atualizado com sucesso!/status/1");
    }

    public function editarApp()
    {
        $this->VerificaAcao(68);

        if ($this->getParam('tipo') == 1)
        {
            $atualizaApp = new downloadRepresentanteModel();
        }

        if ($this->getParam('tipo') == 0)
        {
            $atualizaApp = new aplicativoModel();
        }

        $listatualizaApp = $atualizaApp->consultaAplicativoApp(null, null, null, null, "token ='{$this->getParam('t')}'", null, null, null);
        $dados['listatualizaApp'] = $listatualizaApp;

        $this->view('aplicativoAlt', $dados);
    }

    public function alterarApp()
    {
        $this->VerificaAcao(68);

        if ($this->getParam('tipo') == 1)
        {
            $atualizaApp = new downloadRepresentanteModel();
        }

        if ($this->getParam('tipo') == 0)
        {
            $atualizaApp = new aplicativoModel();
        }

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

            $colunas = array(
                "nome" => ($_POST['nome']),
                "observacao" => ($_POST['observacao']),
                "updated_at" => $this->DataHora(),
                "imagem" => $imgs['nomeImg'],
                "ativo" => ($_POST['ativo'] == 'true') ? true : false,
            );
        }
        else
        {
            $colunas = array(
                "nome" => ($_POST['nome']),
                "observacao" => ($_POST['observacao']),
                "updated_at" => $this->DataHora(),
                "ativo" => ($_POST['ativo'] == 'true') ? true : false,
            );
        }

        //dependendo da condição se foi mudado os icones ou nao a variavel coluna recebe os campos a serem alterados no banco
        $atualizaApp->update(null, $colunas, "token='{$this->getParam('t')}'");

        unlink($imgs['caminhoImgTemp']);

        header("Location: /downloadAplicativo/index/" . date('Y') . "/14/ac/2/msg/Informações do aplicativo atualizadas com sucesso!/status/1");
    }
}
