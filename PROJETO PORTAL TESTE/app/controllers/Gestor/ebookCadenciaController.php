<?php

class ebookCadencia extends Controller
{
    public function index_Action()
    {

        $viewEbook = new viewEbookCategoriaGestorModel();

        $dados['categoria'] = $viewEbook->readPaginate(null, null, null, null, null, null, null, 25);

        $this->view('Gestor/ebookCadencia/index',$dados);
      
    }


    public function bannerGravar()
    {

      $gestorsession = new GestorSession();
  
      if ($_POST["categoria"] == "") {
        echo $gestorsession->toastErro("Erro", "Não foi informado a descrição do banner", 4000)->toastShow();
        exit;
      }
  
      if ($_FILES["imagem"]["name"] == "") {
        echo $gestorsession->toastErro("Erro", "Arquivo não informado para upload", 4000)->toastShow();
        exit;
      }

  
      // Validate imagem format Png
      $finfo = finfo_open(FILEINFO_MIME_TYPE);
      $mime = finfo_file($finfo, $_FILES["imagem"]["tmp_name"]);
      finfo_close($finfo);
  

      //variaovel Destino
      $diretorioDestino = Model::configuracao()["folderBannerConfig"]['diretorioDestino'];
  
      // variavel pagando dome do arquivo que foi feio o upload
      $nomeArquivo = basename($_FILES["imagem"]["name"]);
  
      //Salvando dentro da pasta local publica
      $caminhoCompleto = $_SERVER['DOCUMENT_ROOT'] . $diretorioDestino . $nomeArquivo;
      //$caminhoCompletoImg = "/" . $diretorioDestino . $nomeArquivo;
  
      if (move_uploaded_file($_FILES["imagem"]["tmp_name"], $caminhoCompleto)) {
        // Verificação do sucesso da operação e exibição de mensagens
      } else {
        echo "Erro ao enviar arquivo.";
      }
  
      $url = Model::configuracao()["folderBannerConfig"]['url'] . $nomeArquivo;
      // Dados para inserir no banco de dados
      $data = [
        //"url_imagem" => $nomeArquivo,
        "categoria" => $_POST["categoria"],
        // "URL" => $url,
        "data_cad" => date("Y-m-d H:i:s"),
        "ebook" => $url,
        // "urlImg" => $nomeArquivo
      ];

  
      $model = new ebookCadenciaGestorModel();
      $model->insert(null, $data);
  
      //$model = new gestorBannerSceModel();
      if (is_null($model->retornoCodigoErroBanco)) {
        echo $gestorsession->toastSucesso("Atenção", "Cadastro realizado com sucesso!")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
        exit;
      }
  
      echo $gestorsession->toastErro("Erro", $model->retornoCodigoErroBanco, 4000)->toastShow();
      exit;

    }



  //   public function gravarpdf(){
  //     $gestorsession = new GestorSession();
  //     $model = new categoriaCadenciaGestorModel();
  
  //     // Verifique se o arquivo enviado é um PDF
  //     $arquivo = $_FILES["imagem"]["name"];
  //     $extensao = strtolower(pathinfo($arquivo, PATHINFO_EXTENSION));
  
  //     // Verifique a extensão do arquivo para garantir que é um PDF
  //     if ($extensao !== 'pdf') {
  //         echo $gestorsession->toastErro("Erro", "Somente arquivos PDF são permitidos!")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
  //         exit;
  //     }
  
  //     // Realiza o upload do arquivo PDF
  //     $arquivo2 = $this->uploadFile($_FILES["imagem"]);
  
  //     // Inserir no banco de dados
  //     $model->insert(null,
  //         array(
  //             "data_cad" => $this->DataHora(),
  //             "categoria" => ($_POST['categoria']),
  //             "ebook" => $arquivo2 // Salva o nome do arquivo no banco
  //         ));
  
  //     // Verifica se a inserção foi bem-sucedida
  //     if (is_null($model->retornoCodigoErroBanco)) {
  //         echo $gestorsession->toastSucesso("Atenção", "Degustação cadastrada com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
  //         exit;
  //     }
  // }
  
  
  public function gravarpdf(){


        $gestorsession = new GestorSession();
    
        // Verifica se o arquivo foi enviado
        if ($_FILES['imagem']['name'] != '') {
            // Configurações de upload
            $app = new uploadImagemHelper();
            $pdf = $app->enviarPdf($_FILES['imagem'], 'uploads/site/tmp_banners/');
    
            require_once(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');
            $aws = new apiAws();
            // Upload do arquivo para o AWS S3
            $aws->upload($pdf['caminhoPdfTemp'], $pdf['nomePdf'], model::configuracao()['bucketAction']['noticia'], 'publico');
            
            // Exclui o arquivo temporário após o upload
            unlink($pdf['caminhoPdfTemp']);
    
            $bucket_url = model::configuracao()['bucketAction']['noticia']; // Nome do bucket
            $urlCompleta = "https://s3-sa-east-1.amazonaws.com/{$bucket_url}/" . $pdf['nomePdf']; // Gerar a URL completa
    
            // Armazena a URL do PDF
            $pdfUrl = $urlCompleta; // URL completa para o PDF
            
      
            //$pdfNome = $pdf['nomePdf'];
        } else {
            $pdfNome = ''; // Caso não haja arquivo
        }
    
        // Insere as informações no banco de dados
        $model = new categoriaCadenciaGestorModel();
        $model->insert(null, array(
            "data_cad" => $this->DataHora(),
            "categoria" => ($_POST['categoria']),
            "ebook" => $pdfUrl 
        ));
    
        if (is_null($model->retornoCodigoErroBanco)) {
            echo $gestorsession->toastSucesso("Atenção", "Degustação cadastrada com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
        }
    
  }


  // public function excluir(){
    
  //   $gestorsession = new GestorSession();
  //   $codigoCategoria = $this->getParam('codigo');



  //   $categoriaCadencia = new categoriaCadenciaGestorModel();

  //   try
  //   {
  //       $categoriaCadencia->delete("codigo = " . $codigoCategoria);

  //       $url = $this->getEstadoUrl('/categoriaCadencia/index_action');
  //       echo $gestorsession->toastSucesso('Sucesso', 'excluido com sucesso')->redirect($url)->toastShow();

  //   }
  //   catch (PDOException $e)
  //   {
  //       $categoriaCadencia->retornaCodigoDeErroBanco($e->errorInfo[1]);
  //       echo $gestorsession->toastErro('Erro', $categoriaCadencia->retornoCodigoErroBanco, 4000)->toastShow();
  //       exit;
  //   }
    
  // }

  


  


    private function uploadFile($fileUploaod, $fileDelete = null)
    {
        $diretorio = "uploads/tmp_documentos";

        if (!is_dir($diretorio))
        {
            mkdir($diretorio, 0777, true);
        }

        $novoNome = date('YmdHis') . rand(11111111111, 99999999999) . md5($this->limpaNomeArquivo($fileUploaod['name'])) . '.' . $this->extensaoFile($fileUploaod['type']);
        $caminhoArquivoSalvo = "{$diretorio}/{$novoNome}";

        $upload = new uploadArquivoHelper();
        $upload->setArquivo($fileUploaod);
        $upload->setDiretorio($diretorio . '/');
        $upload->uploadFileSimple($novoNome);

        $bucket = model::configuracao()['bucketAction']['documentosFuncionarios'];

        $aws = new awsHelper();
        $aws->setNomeBucket($bucket);

        if (!is_null($fileDelete))
        {
            $aws->setNomeArquivo($fileDelete);
            $aws->apagar();
        }

        $aws->setNomeArquivo($novoNome);
        $aws->setFile($caminhoArquivoSalvo);
        $aws->setVisibilidade('private');
        $aws->subir();

        unlink($caminhoArquivoSalvo);

        return $novoNome;
    }
   
   
}
