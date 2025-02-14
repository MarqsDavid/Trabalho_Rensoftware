<?php

use ClassesWithParents\E;

class GestaoBannerSce extends Controller
{

  public function index_action()
  {

    $model = new gestorBannerSceModel();
    $dados["banners"] = $model->readPaginate(null, null, null, null, null, null, "Codigo DESC", 25);
    $this->view("Gestor/gestorBannerSce/index", $dados);
  }

  function pesquisarFoto($folderPath, $oldName, $newName)
  {

    try {
      // Verifica se o diretório existe
      if (!is_dir($folderPath)) {
        throw new Exception("O diretório não existe.");
      }

      // Verifica se o arquivo antigo existe
      $oldFilePath = $folderPath . '/' . $oldName;
      if (!file_exists($oldFilePath)) {
        throw new Exception("O arquivo '$oldName' não foi encontrado na pasta.");
      }

      // Verifica se já existe um arquivo com o novo nome
      $newFilePath = $folderPath . '/' . $newName;
      if (file_exists($newFilePath)) {
        throw new Exception("Já existe um arquivo com o nome '$newName' na pasta.");
      }

      // Renomeia o arquivo antigo
      if (rename($oldFilePath, $newFilePath)) {
        return "2";
      } else {
        throw new Exception("Falha ao renomear o arquivo.");
      }
    } catch (Exception $e) {
      return "Erro: " . $e->getMessage();
    }
  }

  function renameFileInFolder($folderPath, $currentName, $newName)
  {
    // Verifica se o diretório existe
    if (!is_dir($folderPath)) {
      return "O diretório não existe.";
    }

    // Obtém uma lista de todos os arquivos no diretório
    $files = scandir($folderPath);

    // Itera sobre os arquivos
    foreach ($files as $file) {
      // Ignora . e ..
      if ($file == '.' || $file == '..') {
        continue;
      }

      // Verifica se é um arquivo
      if (is_file($folderPath . '/' . $file)) {
        // Verifica se é o arquivo que você deseja renomear
        if ($file == $currentName) {
          // Renomeia o arquivo
          $renamed = rename($folderPath . '/' . $currentName, $folderPath . '/' . $newName);
          if ($renamed) {
            return true;
          } else {
            return "Falha ao renomear o arquivo.";
          }
        }
      }
    }

    // Se o arquivo não for encontrado, retorna uma mensagem
    return "O arquivo não foi encontrado.";
  }

  public function bannerInativarAtivar()
  {

    //pesquisa pelo nome da imagem Ativa / nome do banner
    $bannerName = Model::configuracao()["folderBannerConfig"]['bannerName'];

    $wherePadrao = "Img = '$bannerName' AND Status = '1'";
    $model = new gestorBannerSceModel();
    $dadosBanner = $model->read(null, null, null, null, $wherePadrao, null, null, null);

    $resultadoCount = count($dadosBanner);

    if ($resultadoCount > 0) {

      $codigoBanner = $dadosBanner[0]['Codigo'];
      // Diretório onde deseja procurar o arquivo
      $folderPath = "public/banner";
      // Nome do arquivo antigo
      $oldName = $bannerName;
      // Novo nome do arquivo
      $newName = $dadosBanner[0]['urlImg'];
      // Realiza a busca e renomeia o arquivo
      $result = $this->pesquisarFoto($folderPath, $oldName, $newName);


      if ($result == '2') {

        $folderPath = Model::configuracao()["folderBannerConfig"]['diretorioDestino'];
        $urlName = Model::configuracao()["folderBannerConfig"]['url'];
        $newNameImage = $urlName . $dadosBanner[0]['urlImg'];

        $dados = [
          "Descricao" => $dadosBanner[0]['Descricao'],
          "URL" => $newNameImage,
          "Status" => 2,
          "Img" => $dadosBanner[0]['urlImg'],
          "urlImg" => $dadosBanner[0]['urlImg'],
          "DataAt" => date("Y-m-d H:i:s")

        ];

        $model->update(null, $dados, "Codigo = {$codigoBanner}");

        $CodigoImgBanner = $_POST["codigo"];

        if (!empty($CodigoImgBanner)) {
          //renomeando imagem com novo status de ativo
          $codigo = $CodigoImgBanner;
          $model = new gestorBannerSceModel();
          $dadosBanner = $model->dadosEditar(null, null, null, null, 'Codigo =' . $codigo, null, null, null);
          // Nome do arquivo que deseja renomear
          $currentName = $dadosBanner[0]['Img'];
          // Novo nome do arquivo
          $newName = $bannerName;
          // Realiza a busca e renomeia o arquivo
          $result = $this->renameFileInFolder($folderPath, $currentName, $newName);


          if ($result == true) {
            //diretorio amazerna imagem
            $folderPath = Model::configuracao()["folderBannerConfig"]['url'];
            $newNameImage = $folderPath . $newName;

            $dados = [
              "Descricao" => $dadosBanner[0]['Descricao'],
              "URL" => $newNameImage,
              "Status" => 1,
              "Img" => $newName,
              "DataAt" => date("Y-m-d H:i:s")

            ];

            $model->update(null, $dados, "Codigo = {$codigo}");
            $gestorsession = new GestorSession();
            echo $gestorsession->toastSucesso("Atenção", "Alteração salva com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
            exit;
          }
        }
      }
    } else {

      //diretorio amazerna imagem
      $folderPath = Model::configuracao()["folderBannerConfig"]['diretorioDestino'];

      //variaovel Destino
      $diretorioDestino = Model::configuracao()["folderBannerConfig"]['url'];
      $bannerName = Model::configuracao()["folderBannerConfig"]['bannerName'];
      $newImageName = $diretorioDestino . $bannerName;

      //Codigo do Banner
      $codigo = $_POST["codigo"];

      $model = new gestorBannerSceModel();
      $dadosBanner = $model->dadosEditar(null, null, null, null, 'Codigo =' . $codigo, null, null, null);
      // Nome do arquivo que deseja renomear
      $currentName = $dadosBanner[0]['Img'];

      $codigoBanner = $dadosBanner[0]['Codigo'];

      // Novo nome do arquivo
      $newName = $bannerName;

      // Realiza a busca e renomeia o arquivo
      $result = $this->renameFileInFolder($folderPath, $currentName, $newName);

      $dados = [
        "Descricao" => $dadosBanner[0]['Descricao'],
        "URL" => $newImageName,
        "Status" => 1,
        "Img" => $newName,
        "DataAt" => date("Y-m-d H:i:s")
      ];
      if ($result  == "sucesso") {
        $gestorsession = new GestorSession();
        $model->update(null, $dados, "Codigo = {$codigoBanner}");

        echo $gestorsession->toastSucesso("Atenção", "Alteração salva com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
        exit;
      }
    }

    $gestorsession = new GestorSession();
    if (intval($_POST["status"]) == 1) {
      echo $gestorsession->toastErro("Erro", "Banner Atual Ativo", 4000)->toastShow();
      exit;
    }

    // if (!empty($_POST["codigo"])) {
    //   $itemCodigo = $_POST["codigo"];
    //   $procedureName = 'AtualizarStatusAtivo';
    //   $model = new gestorBannerSceModel();
    //   $resultado = $model->procedure($procedureName, $itemCodigo);


    //   if ($resultado == true) {
    //     echo $gestorsession->toastSucesso("Atenção", "Alteração salva com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
    //     exit;
    //   }
    // }

    echo $gestorsession->toastErro("Erro", "Erro ao Ativa Banner", 4000)->toastShow();
    exit;
  }

  public function bannerGravar()
  {
    $gestorsession = new GestorSession();

    if ($_POST["descricao"] == "") {
      echo $gestorsession->toastErro("Erro", "Não foi informado a descrição do banner", 4000)->toastShow();
      exit;
    }

    if ($_FILES["imagem"]["name"] == "") {
      echo $gestorsession->toastErro("Erro", "Arquivo não informado para upload", 4000)->toastShow();
      exit;
    }

    if ($_FILES["imagem"]["name"] == "BannerApp.png") {
      echo $gestorsession->toastErro("Erro", "Imagem com nome existente.", 4000)->toastShow();
      exit;
    }

    // Validate imagem format Png
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES["imagem"]["tmp_name"]);
    finfo_close($finfo);

    if ($mime != "image/png") {
      echo $gestorsession->toastErro("Erro", "A imagem deve ser no formato PNG", 4000)->toastShow();
      exit;
    }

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
      "Descricao" => $_POST["descricao"],
      "URL" => $url,
      "DataCad" => date("Y-m-d H:i:s"),
      "Status" => 2, // Defina o status inicial do banner aqui
      "Img" => $nomeArquivo,
      "urlImg" => $nomeArquivo
    ];

    // Instanciação do modelo e gravação dos dados no banco de dados
    $model = new gestorBannerSceModel();
    $model->insert(null, $data);

    //$model = new gestorBannerSceModel();
    if (is_null($model->retornoCodigoErroBanco)) {
      echo $gestorsession->toastSucesso("Atenção", "Cadastro realizado com sucesso!")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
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
    if ($_FILES["arquivo"]["name"] == "BannerApp.png") {
      echo $gestorsession->toastErro("Erro", "Imagem com nome existente.", 4000)->toastShow();
      exit;
    }


    if (isset($_FILES["arquivo"])) {

      // Validate imagem format Png
      $finfo = finfo_open(FILEINFO_MIME_TYPE);
      $mime = finfo_file($finfo, $_FILES["arquivo"]["tmp_name"]);
      finfo_close($finfo);

      if ($mime != "image/png") {
        echo $gestorsession->toastErro("Erro", "A imagem deve ser no formato PNG", 4000)->toastShow();
        exit;
      }

      try {

        $diretorioDestino = Model::configuracao()["folderBannerConfig"]['diretorioDestino'];
        $nomeArquivo = basename($_FILES["arquivo"]["name"]);
        $caminhoCompleto = $_SERVER['DOCUMENT_ROOT'] . $diretorioDestino . $nomeArquivo;
        //$caminhoCompletoImg = "/" . $diretorioDestino . $nomeArquivo;
        if (move_uploaded_file($_FILES["arquivo"]["tmp_name"], $caminhoCompleto)) {
          // Verificação do sucesso da operação e exibição de mensagens
        } else {
          echo "Erro ao enviar arquivo.";
        }

        //variaovel Destino
        $diretorioDestino = Model::configuracao()["folderBannerConfig"]['url'];
        $newImageName = $diretorioDestino . $_FILES["arquivo"]["name"];

        $data = [
          //"url_imagem" => $nomeArquivo,
          "Descricao" => $_POST["descricao"],
          "URL" => $newImageName,
          "Status" => 2,
          "Img" => $_FILES["arquivo"]["name"],
          "urlImg" => $_FILES["arquivo"]["name"],
          "DataAt" => date("Y-m-d H:i:s"),
        ];

        $model = new gestorBannerSceModel();
        $model->Atualizar($data, $_POST["codigo"]);
      } catch (\Exception $e) {
        echo $gestorsession->toastErro("Erro", "Não foi possível fazer upload do arquivo", 4000)->toastShow();
        exit;
      }
    }

    $data = [
      "Descricao" => $_POST["descricao"],
      "DataAt" => date("Y-m-d H:i:s"),
    ];

    $model = new gestorBannerSceModel();
    $model->Atualizar($data, $_POST["codigo"]);

    if (is_null($model->retornoCodigoErroBanco)) {
      echo $gestorsession->toastSucesso("Atenção", "Cadastro atualizado com sucesso!")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
      exit;
    }

    echo $gestorsession->toastErro("Erro", $model->retornoCodigoErroBanco, 4000)->toastShow();
    exit;
  }

  public function excluir()
  {

    $gestorsession = new GestorSession();
    $codigoBanner = $_POST['codigo'];

    $bannerModel = new gestorBannerSceModel();
    $dadosBanner = $bannerModel->read(null, null, null, null, 'Codigo =' . $codigoBanner, null, null, null);

    try {


      if (!empty($dadosBanner)) {

        //nome da imagem a ser procurada na pasta
        $imgDelete = $dadosBanner[0]['Img'];
        $folderPath = Model::configuracao()["folderBannerConfig"]['diretorioDestino'];

        // Verifica se o arquivo existe na pasta
        $deleteFilePath = $folderPath  . $imgDelete;

        //funcao deleta imagem da pasta
        if (file_exists($deleteFilePath)) {

          // Tenta excluir o arquivo
          if (unlink($deleteFilePath)) {
            $bannerModel = new gestorBannerSceModel();
            $bannerModel->delete(" Codigo = {$codigoBanner} ");
            if (is_null($bannerModel->retornoCodigoErroBanco)) {
              echo $gestorsession->toastSucesso("Atenção", "Banner Deletado com Sucesso!!")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
              exit;
            }
          }
        } else {

          echo $gestorsession->toastErro("Erro", "Não foi possivel deleta o banner! Obs, verifica se imagem existir ba pasta banner.", 4000)->toastShow();
          exit;
        }
      }
    } catch (Exception $e) {
      echo "Erro: " . $e->getMessage();
    }
  }
}
