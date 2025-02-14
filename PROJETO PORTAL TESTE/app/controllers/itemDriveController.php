<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);
class itemDrive extends Controller
{

    public function index_Action()
    {

        $request = $this->getQueryStrinParametro($_SERVER[REQUEST_URI]);

        $categoria = new categoriaItemDriverModel();
        $listaCategoria = $categoria->consultaCategoriaItemDriver(null, null, null, null, 'categoriaItemDrive.status = 1', null, 'categoriaItemDrive.descricao ASC', null);
        $dados['categoria'] = $listaCategoria;

        if (isset($request))
        {
            if ($request['busca'] != null)
            {

                if ($request['categoria'])
                {
                    $whereCategoria = ' and c.codigo =' . $this->descriptografaParametro($request['categoria']) . ' and sc.codigo =' . $this->descriptografaParametro($request['subcategoria']);
                }

                $where = 'id.status = 1 and id.descricao LIKE "%' . $request['busca'] . '%" ' . $whereCategoria . ' OR id.status = 1 and c.descricao LIKE "%' . $request['busca'] . '%" ' . $whereCategoria . ' OR id.status = 1 and sc.descricao LIKE "%' . $request['busca'] . '%" ' . $whereCategoria . '';

            }
            else
            {
                if ($request['categoria'])
                {
                    $where = 'id.status = 1 and c.codigo =' . $this->descriptografaParametro($request['categoria']) . ' and sc.codigo =' . $this->descriptografaParametro($request['subcategoria']);
                }
            }
        }

        if (!is_null($where))
        {
            $item = new itemDriverModel();
            $listaItens = $item->consultaItemDriver(null, null, null, null, $where, null, 'id.codigo desc', null);
            $dados['listaItens'] = $listaItens;
        }

        $this->view('itemDrive/lista', $dados);
    }

    public function novo()
    {

        $categoria = new categoriaItemDriverModel();
        $listaCategoria = $categoria->consultaCategoriaItemDriver(null, null, null, null, 'categoriaItemDrive.status = 1', null, null, null);
        $dados['categoria'] = $listaCategoria;

        $this->view('itemDrive/novo', $dados);
    }

    public function gravar()
    {

        if ($_POST['descricao'] == '')
        {
            $this->msgRetorno('Campo vazio', 'É necessário preencher o campo descrição', 'error');
            exit;
        }
        if ($_FILES['arquivoFonte']['name'] == '')
        {
            $this->msgRetorno('Campo vazio', 'Favor selecione o arquivo', 'error');
            exit;
        }
        if ($_POST['categoria'] == '')
        {
            $this->msgRetorno('Campo vazio', 'É necessário selecionar a categoria', 'error');
            exit;
        }
        if (isset($_FILES['preview']))
        {
            if ($_FILES['preview']['size'] > 1000000)
            {
                $this->msgRetorno('Alerta', 'O tamanho da imagem preview não pode ultrapassar 8000px', 'error');
                exit;
            }
        }

        /*renomeia o arquivo fonte*/
        $ext = strtolower(pathinfo($_FILES['arquivoFonte']['name'], PATHINFO_EXTENSION));
        $geraNome = str_replace('.' . $ext, md5(rand()), $_FILES['arquivoFonte']['name']);
        $novoNome = $geraNome . '.' . $ext;
        $novoNome = str_replace(' ', '', $novoNome);

        /*faz upload do arquivo fonte para aws*/
        $bucket = model::configuracao();

        $awsUpload = new awsHelper();
        $awsUpload->setNomeArquivo($novoNome);
        $awsUpload->setNomeBucket($bucket['bucketAction']['materiaisGraficos']);
        $awsUpload->setFile($_FILES['arquivoFonte']['tmp_name']);
        $awsUpload->setVisibilidade('public-read');
        $awsUpload->subir();

        /*verifica o tipo de preview*/
        if ($_POST['tipoPrevisualizacao'] == 1)
        {
            //faz o upload da imagem
            $app = new uploadImagemHelper();
            $dimensoes = $app->getDimensao('736', $_FILES['preview'], 'w');
            $banner = $app->enviar($_FILES['preview'], 'uploads/img/temp/', $dimensoes['largura'], $dimensoes['altura']);

            $awsUpload = new awsHelper();
            $awsUpload->setNomeArquivo($banner['nomeImg']);
            $awsUpload->setNomeBucket($bucket['bucketAction']['materiaisGraficos']);
            $awsUpload->setFile($banner['caminhoImgTemp']);
            $awsUpload->setVisibilidade('public-read');
            $awsUpload->subir();

            unlink($banner['caminhoImgTemp']);

            $bucket = $bucket['bucketAction'];
            $img = $bucket['urlS3'] . $bucket['bucketMateriaisGraficos'] . "/" . $bucket['pastaMateriaisGraficos'] . '/' . $banner['nomeImg'];
            $preview = $img;

        }
        else
        {
            $preview = $_POST['preview'];
        }

        $item = new itemDriverModel();
        $item->insert(null, array(
            "data_cad" => $this->DataHora(),
            "codigo_sub_cat_item_driver" => $this->descriptografaParametro($_POST['subcategoria']),
            "arquivo" => $novoNome,
            "descricao" => $_POST['descricao'],
            "preview" => $preview,
            "status" => $_POST['status'],
            "tipo_midia" => $_POST['tipoMidia']
        ));

        $result = array(
            "tipo" => 1,
            "modal" => false,
            "titulo" => "Concluído",
            "descricao" => "Item cadastrado com sucesso",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => "/itemDrive/index/" . date('Y') . "/76",
            "btnClose" => true,
            "irPara" => "/itemDrive/index/" . date('Y') . "/76"
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    public function editar()
    {

        $categoria = new categoriaItemDriverModel();
        $listaCategoria = $categoria->consultaCategoriaItemDriver(null, null, null, null, 'categoriaItemDrive.status = 1', null, null, null);
        $dados['categoria'] = $listaCategoria;

        $item = new itemDriverModel();
        $listaItens = $item->consultaItemDriver(null, null, null, null, 'id.codigo =' . $this->getParam('codigo'), null, null, null);
        $dados['itemEditar'] = $listaItens[0];

        $subCatItem = new subCategoriaItemDriverModel();
        $sub = $subCatItem->consultaSubCategoriaItemDriver(null, null, null, null, 'subCategoriaItemDriver.codigo_categoria_item_driver = ' . $listaItens[0]['codigo_categoria_item_driver'], null, null, null);
        $dados['subCatItemDrive'] = $sub;

        $this->view('itemDrive/editar', $dados);
    }

    public function alterar()
    {

        if ($_POST['descricao'] == '')
        {
            $this->msgRetorno('Campo vazio', 'É necessário preencher o campo descrição', 'error');
            exit;
        }

        if ($_POST['categoria'] == '')
        {
            $this->msgRetorno('Campo vazio', 'É necessário selecionar a categoria', 'error');
            exit;
        }

        $bucket = model::configuracao();

        if ($_FILES['arquivoFonte']['name'] != '')
        {

            /*renomeia o arquivo fonte*/
            $ext = strtolower(pathinfo($_FILES['arquivoFonte']['name'], PATHINFO_EXTENSION));
            $geraNome = str_replace('.' . $ext, md5(rand()), $_FILES['arquivoFonte']['name']);
            $novoNome = $geraNome . '.' . $ext;
            $novoNome = str_replace(' ', '', $novoNome);

            /*faz upload do arquivo fonte para aws*/
            $awsUpload = new awsHelper();
            $awsUpload->setNomeArquivo($novoNome);
            $awsUpload->setNomeBucket($bucket['bucketAction']['materiaisGraficos']);
            $awsUpload->setFile($_FILES['arquivoFonte']['tmp_name']);
            $awsUpload->setVisibilidade('public-read');
            $awsUpload->subir();

            $awsUpload->setNomeArquivo($_POST['arquivoFonteAtual']);
            $awsUpload->setNomeBucket($bucket['bucketAction']['materiaisGraficos']);
            $awsUpload->apagar();

            $arquivo = $novoNome;
        }
        else
        {
            $arquivo = $_POST['arquivoFonteAtual'];
        }

        if ($_POST['tipoPrevisualizacao'] == 1)
        {
            //faz o upload da imagem
            $app = new uploadImagemHelper();
            $dimensoes = $app->getDimensao('736', $_FILES['preview'], 'w');
            $banner = $app->enviar($_FILES['preview'], 'uploads/img/temp/', $dimensoes['largura'], $dimensoes['altura']);

            $awsUpload = new awsHelper();
            $awsUpload->setNomeArquivo($banner['nomeImg']);
            $awsUpload->setNomeBucket($bucket['bucketAction']['materiaisGraficos']);
            $awsUpload->setFile($banner['caminhoImgTemp']);
            $awsUpload->setVisibilidade('public-read');
            $awsUpload->subir();

            unlink($banner['caminhoImgTemp']);

            $bucket = $bucket['bucketAction'];
            $img = $bucket['urlS3'] . $bucket['bucketMateriaisGraficos'] . "/" . $bucket['pastaMateriaisGraficos'] . '/' . $banner['nomeImg'];
            $preview = $img;

        }
        elseif ($_POST['tipoPrevisualizacao'] == 2)
        {
            $preview = $_POST['preview'];
        }
        else
        {
            $preview = $_POST['previewAtual'];
        }

        $colunas = array(
            "data_alt" => $this->DataHora(),
            "codigo_sub_cat_item_driver" => $this->descriptografaParametro($_POST['subcategoria']),
            "arquivo" => $arquivo,
            "descricao" => $_POST['descricao'],
            "preview" => $preview,
            "status" => $_POST['status'],
            "tipo_midia" => $_POST['tipoMidia']
        );

        $item = new itemDriverModel();
        $item->update(null, $colunas, 'codigo = ' . $this->getParam('codigo'));

        $result = array(
            "tipo" => 1,
            "modal" => false,
            "titulo" => "Concluído",
            "descricao" => "Item atualizado com sucesso",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => "/itemDrive/index/" . date('Y') . "/76",
            "btnClose" => true,
            "irPara" => "/itemDrive/index/" . date('Y') . "/76"
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));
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

    public function excluir()
    {

        $item = new itemDriverModel();
        $listaItens = $item->consultaItemDriver(null, null, null, null, 'id.codigo =' . $_POST['filtro'], null, null, null);

        $bucket = model::configuracao();
        $awsUpload = new awsHelper();
        $awsUpload->setNomeArquivo($listaItens[0]['arquivo']);
        $awsUpload->setNomeBucket($bucket['bucketAction']['materiaisGraficos']);
        $awsUpload->apagar();

        $item->delete('codigo =' . $listaItens[0]['codigo']);

        /*$result = array(
            "tipo"             => 1,
            "modal"            => false,
            "titulo"           => "Concluído",
            "descricao"        => "Registro excluído com sucesso",
            "desktop"          => false,
            "tipoMsg"          => "success",
            "ocultarAuto"      => false,
            "tempoDuracao"     => 3000,
            "redirecionamento" => "/itemDrive/index/".date('Y')."/76",
            "btnClose"         => true,
            "irPara"           => "/itemDrive/index/".date('Y')."/76"
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));*/
    }

}

