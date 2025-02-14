<?php

class configuracaoSistema extends Controller
{
    public function index_Action()
    {
        $permissaoNotificacao = new permissaoNotificacaoModel();
        $listaPermissaoNotificacao = $permissaoNotificacao->consultaPermissaoNotificacao(null, null, null, null, null, null, null, null);
        $dados['listaPermissaoNotificacao'] = $listaPermissaoNotificacao;

        $configuracao = new configuracaoSistemaModel();
        $listaConfiguracao = $configuracao->consultaConfiguracaoSistema(null, null, null, null, null, null, null, null);
        $dados['listaconfiguracao'] = $listaConfiguracao;

        $url = new urlModel();
        $listaUrl = $url->consultaUrl(null, null, null, null, "url.codigo = 1", null, null, null);
        $dados['listaUrl'] = $listaUrl;

        $model = new Model();
        $dados['parametros'] = $model->read(null, null, 'parametroSistema', null, null, null, null, null);
        $this->view('configuracaoSistema', $dados);
    }

    public function gravar()
    {

        $this->VerificaAcao(2);
        // Sistema em Geral
        if ($_POST['modulo'] == 1)
        {

            foreach ($_POST['sistema'] as $recurso => $bucket)
            {
                $valor[] = array($recurso => $bucket);
            }


            $arrayConf['sistema'] = $valor;


            $versaoStyle = $_POST['sistema']['versaoStyle'];

            // array com os diretorios a serem percorridos
            $diretorio = array(DIR_APLICACAO . '/app/views/', DIR_APLICACAO . '/app/views/inc/');
            for ($i = 0; $i < 2; $i++)
            {

                $pasta = opendir($diretorio[$i]);

                while (false !== ($nome_itens = readdir($pasta)))
                {

                    $arquivoDaPasta = pathinfo($nome_itens);
                    //se o arquivo for do tipo html a variavel arquivo recebe o arquivo que sera modificado na posição atual do loop
                    if ($arquivoDaPasta['extension'] == 'html')
                    {

                        $arquivo = $diretorio[$i] . $arquivoDaPasta['basename'];

                        $conteudo = file_get_contents($arquivo);

                        preg_match_all('/(src)=("[^"]*")/s', $conteudo, $js);

                        //o loop percorre todos os links encontrados que serão modificados
                        $contJsFiltro = 0;
                        foreach ($js[2] as $antigoSRC)
                        {
                            //verifica para ter certeza que a tag é link js
                            if (strstr($antigoSRC, ".js") != "")
                            {
                                $podeAtualizar[] = $antigoSRC;

                                $a = strstr($antigoSRC, ".js");
                                $b = '.js?v.' . $versaoStyle . '"';

                                $linkSrcNovo[] = str_replace($a, $b, $antigoSRC);
                            }
                            //substitui o que tiver depois de .js pelo conteudo da variavel "b"
                        }

                        $SrcNovo = str_replace($podeAtualizar, $linkSrcNovo, $conteudo);

                        //pega o conteudo das tags css ou link
                        preg_match_all('/<link.*?\"([^\"]*?)\".*?\/?/si', $conteudo, $css);
                        //o loop percorre todos os links encontrados que serão modificados
                        foreach ($css[1] as $antigoHREF)
                        {
                            //verifica para ter certeza que a tag é link css
                            if (strstr($antigoHREF, ".css") != "")
                            {
                                $podeAtualizarCss[] = $antigoHREF;
                                $c = strstr($antigoHREF, ".css");
                                $d = '.css?v.' . $versaoStyle . '';

                                $linkHrefNovo[] = str_replace($c, $d, $antigoHREF);
                            }
                        }

                        $hrefNovo = str_replace($podeAtualizarCss, $linkHrefNovo, $SrcNovo);

                        //aqui reescreve o arquivo com as alterações
                        $file = fopen($arquivo, "w");
                        fwrite($file, $hrefNovo);
                        fclose($file);

                    }//aqui fecha o if onde verifica se o arquivo é do tipo html
                }//aqui fecha o loop onde foi percorrido todos os arquivos da pasta

            }//aqui fecha o for onde a ação foi feita para os 2 diretorios

        }

        // Modulo Comercial
        else if ($_POST['modulo'] == 2)
        {

            foreach ($_POST['comercial'] as $recurso2 => $bucket2)
            {
                $valor2[] = array($recurso2 => $bucket2);
            }

            $arrayConf['comercial'] = $valor2;

        }


        if ($arrayConf)
        {

            $db = new configuracaoSistemaModel();
            $db->update(null, array(
                "data_alt" => $this->DataHora(),
                "codigo_usuario" => $this->auth->userData('codigo'),
                "modulo" => $_POST['modulo'],
                "parametro" => json_encode($arrayConf),
                "status" => 1
            ),
                "codigo = " . $_POST['modulo']);

            // Atualiza o arquivo de configuração "config.json"
            $configuracao = new configuracaoSistemaModel();
            $listaConfiguracao = $configuracao->consultaConfiguracaoSistema(null, null, null, null, null, null, null, null);


            $file = fopen(DIR_APLICACAO . "/app/conf/config.json", "w");
            $escrever = fwrite($file, "");
            $escrever = fwrite($file, json_encode($listaConfiguracao));
            fclose($file);

            header("Location: /configuracaoSistema/index/" . date('Y') . "/13/ac/2/msg/Configuração Salva com sucesso!/status/1");

        }
        else
        {
            header("Location: /configuracaoSistema/index/" . date('Y') . "/13/ac/2/msg/Nenhuma configuração foi alterada!/status/0");
        }

    }

    public function alterarParametrosDoSistema()
    {
        $dados = [];
        $_POST;
        foreach ($_POST['codigo'] as $key => $value)
        {
            $dados[] = [
                "codigo" => $_POST['codigo'][$key],
                "marcado" => isset($_POST['marcado'][$key]) ? 'sim' : 'nao',
                "codigo_funcionario" => 21,
            ];
        }

        if (count($dados) > 0)
        {
            $model = new Model();
            foreach ($dados as $keyD => $valueD)
            {
                $model->update('parametroSistema', [
                    "marcado" => $valueD['marcado'],
                    "codigo_funcionario" => $_SESSION['userData']['codigo'],
                    "data_cad" => date('Y-m-d H:i:s'),
                ], "codigo = {$valueD['codigo']}");
            }
        }

        $result = array(
            "tipo" => 2,
            "modal" => false,
            "titulo" => "Alerta",
            "descricao" => "Alteração efetuada com sucesso",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => true,
            "tempoDuracao" => 3000,
            "redirecionamento" => false,
            "btnClose" => false
        );

        echo(json_encode($result));
    }

    public function gravaApi()
    {

        $this->VerificaAcao(3);

        if ($_POST['url'] == "")
        {

            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo Url de Tarefas!",
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => null
            );

            echo(json_encode($result));
            exit;

        }

        if ($_POST['time'] == "")
        {

            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo Tempo Loop!",
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => null
            );

            echo(json_encode($result));
            exit;

        }

        if ($_POST['email'] == "")
        {

            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo E-mail!",
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => null
            );

            echo(json_encode($result));
            exit;

        }

        if ($_POST['senha'] == "")
        {

            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo Senha!",
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => null
            );

            echo(json_encode($result));
            exit;

        }

        else
        {

            $dbUrl = new urlModel();
            $dbUrl->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "nome" => $_POST["url"],
                    "time" => (($_POST["time"] * 1000) * (60) * 60),
                    "email" => $_POST["email"],
                    "senha_email" => $_POST["senha"],
                    "status" => $_POST["status"]
                ),
                "url.codigo = {$this->GetParam("cod")}"
            );

            $result = array(
                "tipo" => 2,
                "modal" => false,
                "titulo" => "Alerta",
                "descricao" => "Alteração efetuada com sucesso",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => false,
                "btnClose" => false
            );

            echo(json_encode($result));

        }

    }

    public function permissaoNotificacao()
    {

        if ($this->getParam('lista') == 'varios' && $_POST['usuario'] == "")
        {
            header("Location: /configuracaoSistema/permissaoNotificacao/" . date('Y') . "/13/p/buscaUsuario/ac/2/msg/Selecione pelo menos um usuário!/status/0");
        }

        $tipoEntidade = new tipoEntidadeModel();
        $listaTipoEntidade = $tipoEntidade->consultaTipoEntidade(null, null, null, null, 'status = 1', null, null, null);
        $dados['listaTipoEntidade'] = $listaTipoEntidade;

        $usuario = new usuarioModel();
        $listaUsuario = $usuario->consultaUsuarioAtualizaNotificacao(null, null, null, null, 'usuario.status != 2', null, null, null);
        $dados['listaUsuario'] = $listaUsuario;

        if ($this->getParam('user'))
        {
            $permissaoNotificacao = new permissaoNotificacaoModel();
            $listaPermissaoNotificacao = $permissaoNotificacao->consultaPermissaoNotificacao(null, null, null, null, "usuario.codigo =" . $this->getParam('user'), null, null, null);
            $dados['listaPermissaoNotificacao'] = $listaPermissaoNotificacao;

            $infoCliente = new infoUsuarioNotificacaoModel();
            $listaInfoClienet = $infoCliente->consultaInforNotificacao(null, null, null, null, "codigo_usuario =" . $this->getParam('user'), null, null, null);
            $dados['listaInfoCliente'] = $listaInfoClienet;
        }

        $AcaoNotificacao = new acaoNotificacaoModel();
        $listaAcaoNotificacao = $AcaoNotificacao->consultaAcaoNotificacao(null, null, null, null, 'acaoNotificacao.status = 1', null, null, null);
        $dados['listaAcaoNotificacao'] = $listaAcaoNotificacao;

        $this->view('configuracaoSistema', $dados);
    }

    public function gravaPermissaoNotificacao()
    {

        $db = new permissaoNotificacaoModel();

        foreach ($_POST['usuarios'] as $codUsuario)
        {

            $db->delete("codigo_usuario =" . $codUsuario);

            foreach ($_POST['acao'] as $action)
            {

                if ($_POST['email'][$action] != "")
                {
                    $email = 1;
                }
                else
                {
                    $email = 0;
                }

                if ($_POST['sms'][$action] != "")
                {
                    $sms = 1;
                }
                else
                {
                    $sms = 0;
                }

                $db->insert(null,
                    array(
                        "data_cad" => $this->DataHora(),
                        "codigo_usuario" => $codUsuario,
                        "codigo_acao_notificacao" => $action,
                        "envio_email" => $email,
                        "envio_sms" => $sms
                    ));

            }

        }

        echo '!3/Permissões atualizadas com sucesso';

    }

    public function gravaPermissaoNotificacaoDados()
    {

        foreach ($_POST['email'] as $email)
        {
            $emails[] = $email;
        }

        foreach ($_POST['sms'] as $sms)
        {
            $smss[] = $sms;
        }

        $info = array("email" => $emails, "sms" => $smss);

        $db = new infoUsuarioNotificacaoModel();
        $db->delete("codigo_usuario =" . $_POST['usuario']);
        $db->insert(null,
            array(
                "data_cad" => $this->DataHora(),
                "codigo_usuario" => $_POST['usuario'],
                "dados" => json_encode($info)
            ));

        echo '!3/Dados atualizadas com sucesso';

    }

    public function limparTodasSessoesUsuario()
    {

        $path = "/tmp/";
        $diretorio = dir($path);

        while ($arquivo = $diretorio->read())
        {

            if (explode('_', $arquivo)[0] == 'sess')
            {
                unlink($path . $arquivo);
            }
        }

        $diretorio->close();
        echo '<h2>Todas as sessoes de usuarios foram encerradas!</h2>';
    }

}