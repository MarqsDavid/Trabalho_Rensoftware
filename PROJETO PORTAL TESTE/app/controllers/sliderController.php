<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);
class slider extends Controller
{
    public function index_Action()
    {
        $slider = new sliderModel();
        $lista = $slider->consultaSlider(null, null, null, null, null, null, 'codigo desc', null);
        $dados['lista'] = $lista;

        $this->view('slider/lista', $dados);
    }

    public function novo()
    {
        $this->view('slider/novo');
    }

    public function gravar()
    {
        $this->VerificaAcao(2);

        if ($_POST['descricao'] == '')
        {
            $this->msgRetorno('Campo vazio', 'É necessário preencher o campo descrição', 'error');
            exit;
        }
        if ($_FILES['arquivo']['name'] == '')
        {
            $this->msgRetorno('Campo vazio', 'Favor selecione a imagem que será cadastrada', 'error');
            exit;
        }
        //faz o upload da imagem
        $app = new uploadImagemHelper();
        $banner = $app->enviar($_FILES['arquivo'], 'uploads/img/temp/', 1140, 385);

        $bucket = model::configuracao();

        $awsUpload = new awsHelper();
        $awsUpload->setNomeArquivo($banner['nomeImg']);
        $awsUpload->setNomeBucket($bucket['bucketAction']['noticia']);
        $awsUpload->setFile($banner['caminhoImgTemp']);
        $awsUpload->setVisibilidade('public-read');
        $awsUpload->subir();

        unlink($banner['caminhoImgTemp']);

        $slider = new sliderModel();
        $slider->insert(null, array(
            "data_cad" => $this->DataHora(),
            "descricao" => $_POST['descricao'],
            "imagem" => $banner['nomeImg'],
            "link" => $_POST['link'],
            "dataAtiva" => $this->converteData->convDataAmericano($_POST['dataAtiva']),
            "dataInativa" => $this->converteData->convDataAmericano($_POST['dataInativa']),
            "status" => $_POST['status']
        ));

        $result = array(
            "tipo" => 1,
            "modal" => false,
            "titulo" => "Concluído",
            "descricao" => "O seu novo banner foi cadastrado com sucesso",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => "/slider/index/" . date('Y') . "/75",
            "btnClose" => true,
            "irPara" => "/slider/index/" . date('Y') . "/75"
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    public function editar()
    {
        $slider = new sliderModel();
        $lista = $slider->consultaSlider(null, null, null, null, 'codigo = ' . $this->getParam('codigo'), null, 'codigo desc', null);
        $dados['lista'] = $lista[0];

        $this->view('slider/editar', $dados);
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

    public function alterar()
    {
        $this->VerificaAcao(2);

        if ($_POST['descricao'] == '')
        {
            $this->msgRetorno('Campo vazio', 'É necessário preencher o campo descrição', 'error');
            exit;
        }
        if ($_FILES['arquivo']['name'] == '')
        {
            $imagem = $_POST['imgAtual'];
        }

        if ($_FILES['arquivo']['name'] != '')
        {
            //faz o upload da imagem
            $app = new uploadImagemHelper();
            $banner = $app->enviar($_FILES['arquivo'], 'uploads/img/temp/', 1140, 385);

            $bucket = model::configuracao();

            $awsUpload = new awsHelper();
            $awsUpload->setNomeArquivo($banner['nomeImg']);
            $awsUpload->setNomeBucket($bucket['bucketAction']['noticia']);
            $awsUpload->setFile($banner['caminhoImgTemp']);
            $awsUpload->setVisibilidade('public-read');
            $awsUpload->subir();

            $imagem = $banner['nomeImg'];
        }

        $slider = new sliderModel();
        $slider->update(null, array(
            "data_alt" => $this->DataHora(),
            "descricao" => $_POST['descricao'],
            "imagem" => $imagem,
            "link" => $_POST['link'],
            "dataAtiva" => $this->converteData->convDataAmericano($_POST['dataAtiva']),
            "dataInativa" => $this->converteData->convDataAmericano($_POST['dataInativa']),
            "status" => $_POST['status']
        ), 'codigo =' . $this->getParam('codigo'));

        $result = array(
            "tipo" => 1,
            "modal" => false,
            "titulo" => "Concluído",
            "descricao" => "As informações do banner foram atualizadas com sucesso",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => "/slider/index/" . date('Y') . "/75",
            "btnClose" => true,
            "irPara" => "/slider/index/" . date('Y') . "/75"
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    public function deletar()
    {
        $slider = new sliderModel();
        $slider->delete('codigo =' . $_POST['filtro']);

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'DELETOU', $acao = 'DELETOU O BANNER SLIDER HOME, CODIGO: ' . $_POST['filtro']);
    }
}
