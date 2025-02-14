<?php

class videos extends Controller
{
    public function index_Action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = " status <> 2 ";

        if (!empty($filtro['nome']))
        {
            if (is_numeric($filtro['nome']))
            {
                $where .= " and codigo = {$filtro['nome']} ";
            }
            else
            {
                $where .= " and descricao like '%{$filtro['nome']}%' ";
            }
        }

        $videos = new videosGestorModel();
        $dados['videos'] = $videos->consulta($where);
        $dados['url_base_imagem'] = model::configuracao()['bucketAction']['urlS3'] . '' . model::configuracao()['bucketAction']['videosTreinamento'] . '/';

        $this->view('Gestor/treinamentos/videos/index', $dados);
    }

    public function novo()
    {
        $this->view('Gestor/videos/novo');
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();
        if (empty($_POST['url_video']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo URL Vídeo está vazio", 2000)->camposErros(['url_video',])->toastShow();
            exit;
        }

        if (empty($_FILES['url_imagem']['name']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Imagem está vazio, selecione uma imagem", 2000)->camposErros(['url_imagem',])->toastShow();
            exit;
        }
        else
        {
            $urlImg = $this->uploadFile($_FILES['url_imagem']);
        }

        $videoModel = new videosGestorModel();
        try
        {
            $_POST['url_imagem'] = $urlImg;
            $valid = $videoModel->cadastro($_POST);
            $url = $this->getEstadoUrl('/videos/index_action');

            echo $gestorsession->toastSucesso('Atenção', $valid['msg'])->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $videoModel->retornaCodigoDeErroBanco($e->errorInfo[1]);

            echo $gestorsession->toastErro('Erro', $videoModel->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    private function uploadFile($file)
    {
        $bucket = model::configuracao()['bucketAction']['videosTreinamento'];
        $aws = new awsHelper();
        $aws->setNomeArquivo($file['name']);
        $aws->setNomeBucket($bucket);
        $aws->setFile($file['tmp_name']);
        $aws->setVisibilidade('public-read');
        $aws->subir();

        return $file['name'];
    }

    private function limpaNomeArquivo($string)
    {
        $search = ['-', ' ',];
        $alter = ['', ''];

        return str_replace($search, $alter, strtolower($string));
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        if (empty($_POST['url_video']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo URL Vídeo está vazio", 2000)->camposErros(['url_video',])->toastShow();
            exit;
        }

        if (empty($_FILES['url_imagem']['name']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Imagem está vazio, selecione uma imagem", 2000)->camposErros(['url_imagem',])->toastShow();
            exit;
        }
        else
        {
            $urlImg = $this->uploadFile($_FILES['url_imagem']);
        }

        $videoModel = new videosGestorModel();
        try
        {
            $_POST['url_imagem'] = $urlImg;
            $valid = $videoModel->atualizar($_POST);
            $url = $this->getEstadoUrl('/videos/index_action');

            echo $gestorsession->toastSucesso('Atenção', $valid['msg'])->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $videoModel->retornaCodigoDeErroBanco($e->errorInfo[1]);

            echo $gestorsession->toastErro('Erro', $videoModel->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $videoModel = new videosGestorModel();
        try
        {
            $valid = $videoModel->deletar($_POST['codigo']);
            $url = $this->getEstadoUrl('/videos/index_action');

            echo $gestorsession->toastSucesso('Atenção', $valid['msg'])->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $videoModel->retornaCodigoDeErroBanco($e->errorInfo[1]);

            echo $gestorsession->toastErro('Erro', $videoModel->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }
}
