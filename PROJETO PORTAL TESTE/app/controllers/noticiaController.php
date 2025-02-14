<?php

use ClassesWithParents\E;

class noticia extends Controller
{

    public function index_action()
    {
        $this->VerificaAcao(2);

        $tipoUsuario = new tipousuarioModel();
        $listaTipoUsuario = $tipoUsuario->consultaTipoUsuario(null, null, null, null, null, null, null, null);
        $dados['listaTipoUsuario'] = $listaTipoUsuario;

        $this->view('noticiaNovo', $dados);
    }

    public function gravar()
    {

        $this->VerificaAcao(2);
        //$camposObrigatorios = ['titulo' => 'titulo',];
        //$validacao = retornoProcessoHelper::validaCampoVazio($camposObrigatorios);

        $html = preg_replace('#<script(.*?)>(.*?)</script>#is', '', $_POST['conteudo']);

        $noticia = new noticiaModel();

        $listaNoticia = $noticia->consultaNoticiaPublica(null, array("codigo" => ""), null, null, null, null, 1, "codigo DESC");
        
        $codigoNovaNoticia = $listaNoticia[0]['codigo'] + 1;

        if ($_POST['titulo'] == "" || $_POST['resumo'] == "" || $_POST['conteudo'] == "")
        {
            header("Location: /noticia/novo/" . date('Y') . "/4/ac/2/msg/Não cadastrado. Favor preencher todos os campos!/status/1");
            exit;
        }

        else
        {

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVA NOTÍCIA: ' . $_POST['titulo']);
            
            if ($_FILES['imagem']['name'] != '')
            {   
               
               

                $app = new uploadImagemHelper();
                $imgs = $app->imgNoticias($_FILES['imagem'], 'uploads/site/tmp_banners/',null,null);
                
                //$imgs = $app->enviar($_FILES['imagem'], 'uploads/site/tmp_banners/',700,400);

                // if ($imgs['status'] === 'erro') {
                //     $msg = '<strong>Tamanho da imagem está fora do padrão</strong><br>';
                //     $titulo = 'Imagem invalida';

                //     $result = array(
                //         "tipo" => 2,
                //         "modal" => true,
                //         "titulo" => $titulo,
                //         "descricao" => $msg,
                //         "desktop" => false,
                //         "tipoMsg" => "alert",
                //         "ocultarAuto" => true,
                //         "tempoDuracao" => 3000,
                //         "redirecionamento" => null,
                //         "btnClose" => true
                //     );

                //     echo(json_encode($result));
                //     exit;
                // }

            
                require_once(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');
                //aqui instancia o helper q faz o upload do icone e dos dados do aplicativo
                $aws = new apiAws();
                $aws->upload($imgs['caminhoImgTemp'], $imgs['nomeImg'], model::configuracao()['bucketAction']['noticia'], 'publico');
                //$aws->upload($_FILES['imagem'], $imgs['nomeImg'], model::configuracao()['bucketAction']['noticia'], 'publico');
                
                unlink($imgs['caminhoImgTemp']);

                $imag = $imgs['nomeImg'];
            }
            else
            {
                $imag = '';
            }

            $noticia = new noticiaModel();
            $noticia->insert(null,
                array(
                    "codigo" => $codigoNovaNoticia,
                    "data_cad" => $this->DataHora(),
                    "titulo" => ($_POST['titulo']),
                    "resumo" => ($_POST['resumo']),
                    "conteudo" => $html,
                    "imagem" => ($_FILES['imagem']['name']),
                    "autor" => $_SESSION['dataEntidade'][0]['nome'],
                    "publica" => ($_POST['tipoNoticia']),
                    "status" => 1,
                    "imagem" => $imag
                    
                ));

                
            if ($_POST['tipoNoticia'] == 1)
            { 

                $permissaoNoticia = new permissaoNoticiaModel();

                foreach ($_POST['grupos'] as $key => $value)
                {

                    if ($value != "" || $value == 1)
                    {

                        $permissaoNoticia->insert(null, array(
                            "codigoNoticia" => $codigoNovaNoticia,
                            "codigoGrupo" => $key
                        ));
                    }

                }
            }

            header("Location: /verNoticia/index/" . date('Y') . "/3/ac/2/msg/Notícia cadastrada com sucesso!/status/1");
           
            // $result = array(
            //     "tipo" => 1,
            //     "modal" => true,
            //     "titulo" => "Alerta",
            //     "descricao" => "Noticia cadastrada com sucesso!",
            //     "desktop" => false,
            //     "tipoMsg" => "success",
            //     "ocultarAuto" => true,
            //     "tempoDuracao" => 5000,
            //     "redirecionamento" => null,
            //     "btnClose" => null,
            //     "irPara" => "/verNoticia/index/" . date('Y') . "/3"
            //   );
        
            //   $this->setAlertMsg($result);
            //   echo (json_encode($result));
            
        }

    }

    public function editar()
    {
        $this->VerificaAcao(3);

        $db = new noticiaModel();
        $listaNoticia = $db->consultaNoticiaPublica(null, null, null, null, 'status != 0 and codigo=' . $this->getParam('cod'), null, null, null);
        $dados['listaNoticia'] = $listaNoticia;

        $tipoUsuario = new tipousuarioModel();
        $listaTipoUsuario = $tipoUsuario->consultaTipoUsuario(null, null, null, null, null, null, null, null);
        $dados['listaTipoUsuario'] = $listaTipoUsuario;

        $permissaoNoticia = new permissaoNoticiaModel();
        $listaPermissaoNoticia = $permissaoNoticia->consultaPermissaoNoticia(null, null, null, null, 'codigoNoticia = ' . $this->getParam('cod'), null, null, null);
        $dados['listaPermissaoNoticia'] = $listaPermissaoNoticia;

        $this->view('noticiaNovo', $dados);
    }

    public function alterar()
    {
        $this->VerificaAcao(3);

        $html = preg_replace('#<script(.*?)>(.*?)</script>#is', '', $_POST['conteudo']);

        if ($_FILES['imagem']['name'] != '')
        {
            
            $app = new uploadImagemHelper();
            //$imgs = $app->enviar($_FILES['imagem'], 'uploads/img/temp/', 700, 400);
            $imgs = $app->imgNoticias($_FILES['imagem'], 'uploads/site/tmp_banners/',null,null);
           

            // if ($imgs['status'] === 'erro') {

            // $msg = '<strong>Tamanho da imagem está fora do padrão</strong><br>';
            // $titulo = 'Imagem invalida';

            // $result = array(
            //     "tipo" => 2,
            //     "modal" => true,
            //     "titulo" => $titulo,
            //     "descricao" => $msg,
            //     "desktop" => false,
            //     "tipoMsg" => "alert",
            //     "ocultarAuto" => true,
            //     "tempoDuracao" => 3000,
            //     "redirecionamento" => null,
            //     "btnClose" => true
            // );

            // echo(json_encode($result));
            // exit;

            // }
           
            $imga = $imgs['nomeImg'];


        }
        else
        {
            $imga = $_POST['iconeNoticia'];
        }

        $db = new noticiaModel();
        $db->update(null,
            array("data_alt" => $this->DataHora(),
                "titulo" => ($_POST['titulo']),
                "resumo" => ($_POST['resumo']),
                "conteudo" => ($_POST['conteudo']),
                "publica" => ($_POST['tipoNoticia']),
                "status" => ($_POST['status']),
                "imagem" => $imga
            ),
            "codigo='{$this->getParam('cod')}'");

        if ($_POST['tipoNoticia'] == 1)
        {

            $permissaoNoticia = new permissaoNoticiaModel();

            foreach ($_POST['grupos'] as $key => $value)
            {

                if ($value != "")
                {

                    if ($value == 0)
                    {
                        $permissaoNoticia->delete('codigoGrupo=' . $key);
                    }

                    elseif ($value == 1)
                    {
                        $permissaoNoticia->insert(null, array(
                            "codigoNoticia" => $this->getParam('cod'),
                            "codigoGrupo" => $key
                        ));
                    }

                }

            }
        }

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO DE CADASTRO', $acao = 'ALTEROU UMA NOTÍCIA: ' . $this->getParam('cod'));

        if ($_FILES['imagem']['name'] != '')
        {

            require_once(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');
            //aqui instancia o helper q faz o upload do icone e dos dados do aplicativo
            $aws = new apiAws();
            $aws->upload($imgs['caminhoImgTemp'], $imgs['nomeImg'], model::configuracao()['bucketAction']['noticia'], 'publico');
            $aws->delete($_POST['iconeNoticia'], model::configuracao()['bucketAction']['noticia']);

            unlink($imgs['caminhoImgTemp']);
        }

        header("Location: /verNoticia/index/" . date('Y') . "/3/ac/2/msg/Notícia atualizada com sucesso!/status/1");

          // result json class crudd
            // $result = array(
            //     "tipo" => 1,
            //     "modal" => true,
            //     "titulo" => "Alerta",
            //     "descricao" => "Noticia editada com sucesso!",
            //     "desktop" => false,
            //     "tipoMsg" => "success",
            //     "ocultarAuto" => true,
            //     "tempoDuracao" => 5000,
            //     "redirecionamento" => null,
            //     "btnClose" => null,
            //     "irPara" => "/verNoticia/index/" . date('Y') . "/3"
            //   );
        
            //   $this->setAlertMsg($result);
            //   echo (json_encode($result));
        
    }

    public function excluir()
    {
        $this->VerificaAcao(4);

        $db = new noticiaModel();
        $db->update(null, array(
            "data_alt" => $this->DataHora(),
            "status" => 2
        ),
            "codigo=" . $this->getParam('cod'));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'EXCLUSSÃO DE CADASTRO', $acao = 'EXCLUIU UMA NOTÍCIA: ' . $this->getParam('cod'));

        //echo "!3/Exclusão efetuada com sucesso!";

        $result = array(
            "tipo" => 1,
            "modal" => true,
            "titulo" => "Alerta",
            "descricao" => "Noticia Deletada Com Sucesso!",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => true,
            "tempoDuracao" => 5000,
            "redirecionamento" => null,
            "btnClose" => null,
            "irPara" => "/verNoticia/index/" . date('Y') . "/3"
          );
    
          $this->setAlertMsg($result);
          echo (json_encode($result));

    }

}