<?php

class siteRensoftware extends Controller
{
    public function index_action()
    {
        $this->view("Gestor/siteRensoftware/index");
    }

    public function funcionalidades()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $ativo = !empty($filtro["ativo"]) ? $filtro["ativo"] : 1;
        $where = " funcionalidades.codigo > 0 AND funcionalidades.status = '{$ativo}' ";

        if ($filtro["nome"] != "") {
            $where .= " AND (funcionalidades.descricao LIKE '%{$filtro["nome"]}%' OR configuracoesPaginas.titulo LIKE '%{$filtro["nome"]}%') ";
        }

        $model = new siteRensoftwareModel();
        $funcionalidades = $model->GetFuncionalidadesPorSegmento($where);

        $model = new siteRensoftwareModel("configuracoesPaginas");
        $paginas = $model->Get(" tipo_pagina = 1 ", ["codigo" => "", "titulo as descricao" => ""]); // tipo_pagina = 1

        $dados["funcionalidades"] = $funcionalidades;
        $dados["paginas"] = $paginas;

        $this->view("Gestor/siteRensoftware/funcionalidades/index", $dados);
    }

    public function funcionalidadesGravar()
    {
        $gestorsession = new GestorSession();
        $data = $_POST;
        unset($data["paginas"]);

        if ($data["descricao"] == "") {
            echo $gestorsession->toastErro("Erro", "Descrição não informada", 4000)->toastShow();
            exit;
        }

        if (count($_POST["paginas"]) < 1) {
            echo $gestorsession->toastErro("Erro", "Selecione pelo menos um segmento", 4000)->toastShow();
            exit;
        }

        $model = new siteRensoftwareModel("funcionalidades");
        $model->Gravar($data);

        list($codigoFuncionalidade) = $model->Get("codigo > 0", ["max(codigo) as codigo" => ""]);

        if (is_null($model->retornoCodigoErroBanco)) {
            $modelJuncao = new siteRensoftwareModel("funcionalidadesPaginas");

            foreach ($_POST["paginas"] as $k => $v) {
                $dataJuncao = [
                    "pagina" => intval($v),
                    "funcionalidade" => intval($codigoFuncionalidade["codigo"]),
                ];

                $modelJuncao->Gravar($dataJuncao, false);
            }

            echo $gestorsession->toastSucesso("Atenção", "Registro salvo com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorsession->toastErro("Erro", $model->retornoCodigoErroBanco, 4000)->toastShow();
        exit;
    }

    public function funcionalidadesAtualizar()
    {
        $gestorsession = new GestorSession();
        $data = $_POST;
        unset($data["paginas"], $data["codigo"]);

        if ($data["descricao"] == "") {
            echo $gestorsession->toastErro("Erro", "Descrição não informada", 4000)->toastShow();
            exit;
        }

        if (count($_POST["paginas"]) < 1) {
            echo $gestorsession->toastErro("Erro", "Selecione pelo menos um segmento", 4000)->toastShow();
            exit;
        }

        $model = new siteRensoftwareModel("funcionalidades");
        $model->Atualizar($data, $_POST["codigo"]);

        if (is_null($model->retornoCodigoErroBanco)) {
            $modelJuncao = new siteRensoftwareModel("funcionalidadesPaginas");
            $modelJuncao->delete(" funcionalidadesPaginas.funcionalidade = {$_POST['codigo']} ");

            foreach ($_POST["paginas"] as $k => $v) {
                $dadosJuncao = [
                    "pagina" => intval($v),
                    "funcionalidade" => intval($_POST["codigo"]),
                ];

                $modelJuncao->Gravar($dadosJuncao, false);
            }

            echo $gestorsession->toastSucesso("Atenção", "Registro atualizado com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorsession->toastErro("Erro", $model->retornoCodigoErroBanco, 4000)->toastShow();
        exit;
    }

    public function funcionalidadesInativarAtivar()
    {
        $gestorsession = new GestorSession();

        $status = (intval($_POST["status"]) == 1) ? 2 : 1;

        $model = new siteRensoftwareModel("funcionalidades");
        $model->Atualizar(["status" => $status], $_POST["codigo"]);

        if (is_null($model->retornoCodigoErroBanco)) {
            echo $gestorsession->toastSucesso("Atenção", "Registro atualizado com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorsession->toastErro("Erro", $model->retornoCodigoErroBanco, 4000)->toastShow();
        exit;
    }

    public function configuracaoPagina()
    {
        $colunas = [
            "configuracoesPaginas.*" => "",

            "paginas.codigo as paginaCodigo" => "",
            "paginas.slug as paginaSlug" => "",
        ];
        $where = " configuracoesPaginas.codigo > 0 ";
        $join = " INNER JOIN paginas ON paginas.codigo = configuracoesPaginas.pagina_codigo ";

        $model = new siteRensoftwareModel("configuracoesPaginas");
        $listaDePaginas = $model->Get($where, $colunas, $join, "GROUP BY configuracoesPaginas.codigo");

        $dados["ramos_atividades"] = $listaDePaginas;

        $this->view("Gestor/siteRensoftware/paginas/index", $dados);
    }

    public function editarPagina()
    {
        $codigo = $this->GetParam("pagina");
        $model = new siteRensoftwareModel("configuracoesPaginas");
        $configuracaoPagina = $model->Get(" codigo = {$codigo} ");

        $configuracaoPagina[0]["url_imagem"] = $this->UrlArquivos($configuracaoPagina[0]["url_imagem"]);
        $configuracaoPagina[0]["url_video"] = $this->UrlArquivos($configuracaoPagina[0]["url_video"], "videoPaginaRensoftware");

        $join = "INNER JOIN funcionalidadesPaginas ON (funcionalidadesPaginas.funcionalidade = funcionalidades.codigo AND funcionalidadesPaginas.pagina = {$codigo})";
        $modelFunc = new siteRensoftwareModel("funcionalidades");
        $funcionalidades = $modelFunc->Get(" codigo > 0 AND status = 1 ", ["funcionalidades.*" => "", "funcionalidadesPaginas.mostrar_no_site" => ""], $join);

        $dados["ramo_atividade"] = $configuracaoPagina;
        $dados["funcionalidades"] = $funcionalidades;

        $this->view("Gestor/siteRensoftware/paginas/edit", $dados);
    }

    public function paginaAtualizar()
    {
        $gestorsession = new GestorSession();
        $data = $_POST;
        $bucket = model::configuracao()["bucketAction"];

        if ($data["conteudo"] == "") {
            echo $gestorsession->toastErro("Erro", "Conteúdo da página não informado", 4000)->toastShow();
            exit;
        }

        if (isset($_FILES["arquivo"]) && $_FILES["arquivo"]["name"] != "") {
            try {
                $nomeArquivo = $this->upload($_FILES["arquivo"], $data['url_imagem'], "tmp_pagina", $bucket["imagemPaginaRensoftware"]);
                $data["url_imagem"] = $nomeArquivo;
            } catch (\Exception $e) {
                echo $gestorsession->toastErro("Erro", "Não foi possível fazer upload do arquivo", 4000)->toastShow();
                exit;
            }
        } else {
            unset($data['url_imagem']);
        }

        if (isset($_FILES["arquivo_video"])) {
            if ($_FILES["arquivo_video"]["name"] == "") {
                echo $gestorsession->toastErro("Erro", "´Vídeo não informado para upload", 4000)->toastShow();
                exit;
            }

            if (!in_array($_FILES["arquivo_video"]["type"], ["video/mp4", "video/webm", "video/ogg", "audio/ogg"])) {
                echo $gestorsession->toastErro("Erro", "Arquivo de vídeo em formato inválido", 4000)->toastShow();
                exit;
            }

            try {
                $nomeArquivoVideo = $this->upload($_FILES["arquivo_video"], $data['url_video'], "tmp_videos", $bucket["videoPaginaRensoftware"]);
                $data["url_video"] = $nomeArquivoVideo;
            } catch (\Exception $e) {
                echo $gestorsession->toastErro("Erro", "Não foi possível fazer upload do vídeo", 4000)->toastShow();
                exit;
            }
        } else {
            unset($data['url_video']);
        }

        $codigo = intval($data["codigo"]);
        $funcionalidades = $data["funcionalidades"];

        unset($data["codigo"]);
        unset($data["funcionalidades"]);

        $model = new siteRensoftwareModel("configuracoesPaginas");
        $model->Atualizar($data, $codigo);

        if (is_null($model->retornoCodigoErroBanco)) {
            $modelJuncao = new siteRensoftwareModel("funcionalidadesPaginas");
            $modelJuncao->update(null, ["mostrar_no_site" => 2], " pagina = {$codigo} ");

            foreach ($funcionalidades as $k => $v) {
                if ($v == "Selecione") {
                    continue;
                }

                $modelJuncao->update(null, ["mostrar_no_site" => 1], " funcionalidade = {$v} AND pagina = {$codigo} ");
            }

            $url = "/Gestor/siteRensoftware/configuracaoPagina/" . date("Y") . "/161";
            echo $gestorsession->toastSucesso("Atenção", "Informações atualizadas com sucesso")->redirect($url)->toastShow();
            exit;
        }

        echo $gestorsession->toastErro("Erro", $model->retornoCodigoErroBanco, 4000)->toastShow();
        exit;
    }

    public function listaFuncionalidadesPagina()
    {
        $model = new siteRensoftwareModel("funcionalidades");
        $lista = $model->Get(" codigo > 0 AND status = 1 ", ["funcionalidades.codigo" => "", "funcionalidades.descricao as nome" => ""]);
        return $this->ReturnJSON($lista);
    }

    public function banners()
    {
        $colunas = [
            "banners.*" => "",

            "paginas.codigo as paginaCodigo" => "",
            "paginas.descricao as paginaDescricao" => "",
            "paginas.slug as paginaSlug" => "",
        ];
        $where = " banners.codigo > 0 ";
        $join = " INNER JOIN paginas ON paginas.codigo = banners.pagina_codigo ";

        $model = new siteRensoftwareModel("banners");
        $listaDebanners = $model->Get($where, $colunas, $join, "GROUP BY banners.codigo", "banners.titulo");

        $model = new siteRensoftwareModel("paginas");
        $listaDePaginas = $model->Get(" codigo > 0 ");

        $dados["banners"] = $listaDebanners;
        $dados["paginas"] = $listaDePaginas;

        $this->view("Gestor/siteRensoftware/banners/index", $dados);
    }

    public function bannerGravar()
    {
        $gestorsession = new GestorSession();
        $nomeArquivo = null;

        if ($_POST["descricao"] == "") {
            echo $gestorsession->toastErro("Erro", "Não foi informado a descrição do banner", 4000)->toastShow();
            exit;
        }

        if ($_FILES["arquivo"]["name"] == "") {
            echo $gestorsession->toastErro("Erro", "Arquivo não informado para upload", 4000)->toastShow();
            exit;
        }

        try {
            $nomeArquivo = $this->upload($_FILES["arquivo"]);
        } catch (\Exception $e) {
            echo $gestorsession->toastErro("Erro", "Não foi possível fazer upload do arquivo", 4000)->toastShow();
            exit;
        }

        $data = [
            "url_imagem" => $nomeArquivo,
            "descricao" => $_POST["descricao"],
            "titulo" => $_POST["titulo"],
            "pagina_codigo" => $_POST["pagina_codigo"],
            "palavras_chaves" => $_POST["palavras_chaves"],
            "cor" => $_POST["cor"],
            "status" => 1,
        ];

        $model = new siteRensoftwareModel("banners");
        $model->Gravar($data);

        if (is_null($model->retornoCodigoErroBanco)) {
            echo $gestorsession->toastSucesso("Atenção", "Documento salvo com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorsession->toastErro("Erro", $model->retornoCodigoErroBanco, 4000)->toastShow();
        exit;
    }

    public function bannerAtualizar()
    {
        $gestorsession = new GestorSession();
        $nomeArquivo = $_POST['url_arquivo'];

        if ($_POST["descricao"] == "") {
            echo $gestorsession->toastErro("Erro", "Não foi informado a descrição do banner", 4000)->toastShow();
            exit;
        }

        if (isset($_FILES["arquivo"])) {
            if ($_FILES["arquivo"]["name"] == "") {
                echo $gestorsession->toastErro("Erro", "Arquivo não informado para upload", 4000)->toastShow();
                exit;
            }

            try {
                $nomeArquivo = $this->upload($_FILES["arquivo"], $_POST['url_arquivo']);
            } catch (\Exception $e) {
                echo $gestorsession->toastErro("Erro", "Não foi possível fazer upload do arquivo", 4000)->toastShow();
                exit;
            }
        }

        $data = [
            "url_imagem" => $nomeArquivo,
            "descricao" => $_POST["descricao"],
            "titulo" => $_POST["titulo"],
            "pagina_codigo" => $_POST["pagina_codigo"],
            "palavras_chaves" => $_POST["palavras_chaves"],
            "cor" => $_POST["cor"],
        ];

        $model = new siteRensoftwareModel("banners");
        $model->Atualizar($data, $_POST["codigo"]);

        if (is_null($model->retornoCodigoErroBanco)) {
            echo $gestorsession->toastSucesso("Atenção", "Documento salvo com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorsession->toastErro("Erro", $model->retornoCodigoErroBanco, 4000)->toastShow();
        exit;
    }

    public function bannerInativarAtivar()
    {
        $gestorsession = new GestorSession();

        $status = (intval($_POST["status"]) == 1) ? 2 : 1;

        $model = new siteRensoftwareModel("banners");
        $model->Atualizar(["status" => $status], $_POST["codigo"]);

        if (is_null($model->retornoCodigoErroBanco)) {
            echo $gestorsession->toastSucesso("Atenção", "Alteração salva com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorsession->toastErro("Erro", $model->retornoCodigoErroBanco, 4000)->toastShow();
        exit;
    }

    public function bannerVisualizar()
    {
        $codigo = $this->GetParam('arquivo');

        $model = new siteRensoftwareModel("banners");
        $documento = $model->Get(" codigo = {$codigo} ");

        $configuracao = model::configuracao()["bucketAction"];
        $urlDocumento = $configuracao["urlS3"];
        $urlDocumento .= $configuracao['arquivosSiteRensoftware'];
        $urlDocumento .= "/{$documento[0]['url_imagem']}";

        header("Location: {$urlDocumento}");
    }

    public function recursos()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $colunas = [
            "recursos.*" => "",

            "paginas.codigo as paginaCodigo" => "",
            "paginas.descricao as paginaDescricao" => "",
        ];
        $join = " LEFT JOIN paginas ON paginas.codigo = recursos.pagina_codigo ";
        $where = " recursos.codigo > 0 ";

        if ($filtro["nome"] != "") {
            $where .= " AND recursos.descricao LIKE '%{$filtro["nome"]}%' ";
        }

        $model = new siteRensoftwareModel("recursos");
        $listaRecursos = $model->Get($where, $colunas, $join, "GROUP BY recursos.codigo");

        $model = new siteRensoftwareModel("paginas");
        $listaDePaginas = $model->Get(" codigo = 1 OR tipo = 2 ");

        $dados["recursos"] = $listaRecursos;
        $dados["paginas"] = $listaDePaginas;

        $this->view("Gestor/siteRensoftware/recursos/index", $dados);
    }

    public function recursosGravar()
    {
        $gestorsession = new GestorSession();
        $bucket = model::configuracao()["bucketAction"];
        $data = $_POST;

        if ($data["titulo"] == "") {
            echo $gestorsession->toastErro("Erro", "Título do recurso não foi informado", 4000)->toastShow();
            exit;
        }

        if ($data["pagina_codigo"] > 1) {
            if ((!isset($_FILES["arquivo"]) || $_FILES["arquivo"]["name"] == "") && $data["imagem"] == "") {
                echo $gestorsession->toastErro("Erro", "A imagem do recurso não foi selecionada", 4000)->toastShow();
                exit;
            }

            $file = $this->upload($_FILES["arquivo"], null, "tmp_pagina", $bucket["imagemPaginaRensoftware"]);
            $data["imagem"] = $file;
        } else {
            $data["imagem"] = null;
        }

        $model = new siteRensoftwareModel("recursos");
        $model->Gravar($data);

        if (is_null($model->retornoCodigoErroBanco)) {
            echo $gestorsession->toastSucesso("Atenção", "Registro salvo com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorsession->toastErro("Erro", $model->retornoCodigoErroBanco, 4000)->toastShow();
        exit;
    }

    public function recursosAtualizar()
    {
        $gestorsession = new GestorSession();
        $bucket = model::configuracao()["bucketAction"];
        $data = $_POST;

        if ($data["titulo"] == "") {
            echo $gestorsession->toastErro("Erro", "Título do recurso não foi informado", 4000)->toastShow();
            exit;
        }

        if ($data["pagina_codigo"] > 1) {
            if ((!isset($_FILES["arquivo"]) || $_FILES["arquivo"]["name"] == "") && $data["imagem"] == "") {
                echo $gestorsession->toastErro("Erro", "A imagem do recurso não foi selecionada", 4000)->toastShow();
                exit;
            }

            $file = $this->upload($_FILES["arquivo"], null, "tmp_pagina", $bucket["imagemPaginaRensoftware"]);
            $data["imagem"] = $file;
        } else {
            $data["imagem"] = null;
        }

        $codigo = intval($data["codigo"]);
        unset($data["codigo"]);

        $model = new siteRensoftwareModel("recursos");
        $model->Atualizar($data, $codigo);

        if (is_null($model->retornoCodigoErroBanco)) {
            echo $gestorsession->toastSucesso("Atenção", "Registro salvo com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorsession->toastErro("Erro", $model->retornoCodigoErroBanco, 4000)->toastShow();
        exit;
    }

    public function recursosInativarAtivar()
    {
        $gestorsession = new GestorSession();

        $status = (intval($_POST["status"]) == 1) ? 2 : 1;

        $model = new siteRensoftwareModel("recursos");
        $model->Atualizar(["status" => $status], $_POST["codigo"]);

        if (is_null($model->retornoCodigoErroBanco)) {
            echo $gestorsession->toastSucesso("Atenção", "Alteração salva com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }

        echo $gestorsession->toastErro("Erro", $model->retornoCodigoErroBanco, 4000)->toastShow();
        exit;
    }

    private function ExtensaoFile($fType)
    {
        return substr($fType, strpos($fType, '.') + 1, 3);
    }

    private function RenomeiaArquivo($nameFile)
    {
        $conversor = new conversaoHelper();

        $nomeArquivo = date("YmdHis");
        $nomeArquivo .= rand(11111111111, 99999999999);
        $nomeArquivo .= md5($conversor->removeCaracteres($nameFile));
        $nomeArquivo .= rand(11111111111, 99999999999);

        $nomeArquivo = str_shuffle($nomeArquivo);
        $nomeArquivo = substr($nomeArquivo, 0, 24);

        $nomeArquivo .= "." . $this->ExtensaoFile($nameFile);

        return $nomeArquivo;
    }

    private function upload($fileUploaod, $fileDelete = null, $dir = "tmp_banners", $bucket = null)
    {
        $diretorio = "uploads/site/{$dir}";

        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0777, true);
        }

        $novoNome = $this->RenomeiaArquivo($fileUploaod["name"]);

        $caminhoArquivoSalvo = "{$diretorio}/{$novoNome}";

        $upload = new uploadArquivoHelper();
        $upload->setArquivo($fileUploaod);
        $upload->setDiretorio($diretorio . "/");
        $upload->uploadFileSimple($novoNome);

        if (is_null($bucket)) {
            $bucket = model::configuracao()["bucketAction"]["arquivosSiteRensoftware"];
        }

        $aws = new awsHelper();
        $aws->setNomeBucket($bucket);

        if ($this->ValidaSeDeleta($fileDelete)) {
            $aws->setNomeArquivo($fileDelete);
            $aws->apagar();
        }

        $aws->setNomeArquivo($novoNome);
        $aws->setFile($caminhoArquivoSalvo);
        $aws->setVisibilidade("public-read");

        $aws->subir();

        unlink($caminhoArquivoSalvo);

        return $novoNome;
    }

    private function ReturnJSON($dados)
    {
        echo json_encode($dados);
        exit;
    }

    private function UrlArquivos($arquivo, $bucket = "imagemPaginaRensoftware")
    {
        $configuracao = model::configuracao()["bucketAction"];

        $urlDocumento = $configuracao["urlS3"];
        $urlDocumento .= $configuracao[$bucket];
        $urlDocumento .= "/{$arquivo}";

        return $urlDocumento;
    }

    private function ValidaSeDeleta($file)
    {
        if (!is_null($file) && $file[strlen($file) - 1] != ".") {
            return true;
        }

        return false;
    }
}
