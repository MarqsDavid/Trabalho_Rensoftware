<?php

class compartilhar extends ControllerLogin
{

    public function email()
    {
        //consulta modelo de email
        $db = new Model;
        $template = $db->read(null, null, 'modeloDocumento', null, 'nome = "templatePadraoEmail"', null, 'codigo DESC', 1);
        $htmlEmail = base64_decode($template[0]['html']);

        //pega o link do video no iframe e criar um link para caso o video nao seja carregado no email tenha a opção do usuario clicar no link para visualizar
        preg_match_all('/<iframe.*src=\"(.*)\".*><\/iframe>/isU', $_POST['conteudo'], $video);

        foreach ($video[1] as $frame)
        {
            $linksVideos .= '<a href="' . $frame . '"><img width="200" title="Clique para assistir o video" src="https://cdn.website-start.de/proxy/apps/otea5i/uploads/paypal/instances/0CCD2AC4-05BC-4AD5-9F8B-E7A9ECEB1980/wcinstances/paypalShop/76de688f-59a8-4bde-b494-051c4f2f35fa/productImage/youtube-icon-full_color.png?download" /></a>';
        }

        $conteudoVindo = str_replace('<iframe', $linksVideos . '<iframe', $_POST['conteudo']);

        $parametrosConteudo = array(
            'RtituloEmailR' => $_POST['titulo'],
            'RcorpoEmailR' => $conteudoVindo
        );

        $conteudo = str_replace(array_keys($parametrosConteudo), array_values($parametrosConteudo), $htmlEmail);

        $this->contato = new emailHelper();
        foreach ($_POST['email'] as $email)
        {
            $this->contato->setDestinatarios($email)
                ->setUsuarioEnvio('info@rensoftware.com.br')
                ->setSenha('inf1057')
                ->setNomeDestinatario($email)
                ->setNomeRemetente('Rensoftware desenvolvimento de sistemas')
                ->setRemetente('info@rensoftware.com.br')
                ->setAssunto($_POST['titulo'])
                ->setMensagem($conteudo)
                ->enviar();
        }

        $url = $_SERVER['HTTP_REFERER'];

        $result = array(
            "tipo" => 1,
            "modal" => false,
            "titulo" => "Concluído",
            "descricao" => "Email enviado com sucesso",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => true,
            "tempoDuracao" => 3000,
            "redirecionamento" => $url,
            "btnClose" => true,
            "irPara" => $url
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    public function pdf()
    {

        //pega o link do video no iframe e criar um link para caso o video nao seja carregado no email tenha a opção do usuario clicar no link para visualizar
        if (preg_match_all('/<iframe.*src=\"(.*)\".*><\/iframe>/isU', $_POST['conteudoPdf'], $video))
        {
            preg_match_all('/<iframe.*src=\"(.*)\".*><\/iframe>/isU', $_POST['conteudoPdf'], $video);

            foreach ($video[1] as $frame)
            {
                $linksVideos .= '<a href="' . $frame . '"><img width="200" title="Clique para assistir o video" src="https://cdn.website-start.de/proxy/apps/otea5i/uploads/paypal/instances/0CCD2AC4-05BC-4AD5-9F8B-E7A9ECEB1980/wcinstances/paypalShop/76de688f-59a8-4bde-b494-051c4f2f35fa/productImage/youtube-icon-full_color.png?download" /></a>';
            }

            $conteudoVindo = str_replace('<iframe', $linksVideos . '<iframe', $_POST['conteudoPdf']);

            $htmlSemIframe = $conteudoVindo;
            foreach ($video[0] as $videoRemoveTagTube)
            {

                $htmlSemIframe = str_replace($videoRemoveTagTube, '', $htmlSemIframe);
            }

            $conteudoTratado = $htmlSemIframe;
        }
        else
        {
            $conteudoTratado = $_POST['conteudoPdf'];
        }

        $conteudo = str_replace(array_keys($parametrosConteudo), array_values($parametrosConteudo), $htmlEmail);

        $bucket = model::configuracao()['bucketAction'];

        $htmlFinal = '</html>
      <head><meta HTTP-EQUIV=""Content-Type"" CONTENT=""text/html; charset=utf-8"" /></head>
      <body backtop="22mm" backbottom="25mm" backleft="15mm" backright="15mm" style="font-size:4mm;">
            <page_header>
          <img style="margin-left:10mm; margin-right:10mm; width:190mm;" src="' . $this->protocolo() . $bucket['cabecalhoDocumentos'] . "." . $bucket['urlPublica'] . "/" . $bucket['pastaCabecalhoDocumentos'] . '/topoRen.jpg">
          </page_header>

          <page_footer>
          <div style="margin-left:10mm; margin-right:10mm; width:190mm;"><img style="width:185mm;" src="' . $this->protocolo() . $bucket['cabecalhoDocumentos'] . "." . $bucket['urlPublica'] . "/" . $bucket['pastaCabecalhoDocumentos'] . '/rodapeRen.jpg"> <div style="padding-top:8mm;">[[page_cu]]</div></div>
          </page_footer>

           <div class="row">
          <div class="col-md-12">
          <h3 style="color:#4273D8;">' . $_POST['tituloPdf'] . '</h3>
         </div>
         </div>
         <br>
          ' . $conteudoTratado . '

      </body></html>';

        $nomeArquivo = 'arquivo-rensoftware' . date('i-m-d-y') . '.pdf';
        $caminho = DIR_APLICACAO . '/uploads/propostaTemp/';
        $exporta = new exportaDadosHelper();
        $exporta->paraPDF($htmlFinal, $caminho . $nomeArquivo, 'P', 'A4', 'pt', true, 'utf-8', 0, 'helvetica', 'I');

    }

}