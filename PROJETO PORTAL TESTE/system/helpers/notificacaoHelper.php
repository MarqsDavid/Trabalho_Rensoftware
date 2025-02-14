<?php

require_once DIR_APLICACAO . "/system/Model.php";

class notificacaoHelper
{
    public function enviar($acao, $assunto, $tituloEmail, $msgEmail, $msgSms, $emailAlternativo, $celularAlternativo, $popUpAlternativo, $msgPopUp, $templateCuston = null)
    {
        require_once(DIR_APLICACAO . "/system/helpers/conversaoHelper.php");
        $db = new Model;

        //objeto da classe de conversao
        $convert = new conversaoHelper();

        //consulta template de email no banco de dados
        $template = $db->read(null, null, 'modeloDocumento', null, 'nome = "movimentoProspect"', null, 'codigo DESC', 1);
        $htmlEmail = base64_decode($template[0]['html']);

        $parametrosConteudo = array(
            'RtituloEmailR' => $tituloEmail,
            'RcorpoEmailR' => $msgEmail
        );

        $conteudo = str_replace(array_keys($parametrosConteudo), array_values($parametrosConteudo), $htmlEmail);

        if (isset($_SESSION['dataEntidade'][0]['codigoPessoaEmpresa']))
        {
            $codigoPessoaEmpresa = $_SESSION['dataEntidade'][0]['codigoPessoaEmpresa'];
        }
        else
        {
            $codigoPessoaEmpresa = 1;
        }

        //pesquisa os usuários que deverão receber o email. Os usuarios da entidade que estao realizando a solicitação receberam e também os q estejam vinsculados a rensoftware e que possuam esta permissao
        $listaPermissaoNotificacao = $db->read(
            null,
            array(
                "permissaoNotificacao.codigo" => "",
                "permissaoNotificacao.codigo_usuario" => "",
                "permissaoNotificacao.codigo_acao_notificacao" => "",
                "permissaoNotificacao.envio_email" => "",
                "permissaoNotificacao.envio_sms" => "",
                "permissaoNotificacao.mostrar_popup" => "",

                "inforNotificacao.dados" => ""
            ),
            'permissaoNotificacao',
            "INNER JOIN inforNotificacao ON inforNotificacao.codigo_usuario = permissaoNotificacao.codigo_usuario",
            "permissaoNotificacao.codigo_acao_notificacao = " . $acao . " and permissaoNotificacao.codigo_entidade = " . $codigoPessoaEmpresa . " OR permissaoNotificacao.codigo_acao_notificacao = " . $acao . " and permissaoNotificacao.codigo_entidade = 1",
            null,
            null,
            null
        );

        //caso exista adiciona os emails alternativos na variavel
        $listaEmailAlternativo = array();

        if (!is_null($emailAlternativo))
        {

            $listaEmailAlternativo = $emailAlternativo;
        }

        //caso exista manda sms para celulares alternativos
        if (!is_null($celularAlternativo))
        {

            foreach ($celularAlternativo as $listaCelular)
            {
                $listaDeSmsEnviar[] = ["mensagem" => $msgSms, "numero" => $convert->soNumero($listaCelular)];
            }
            $this->mandaSms($listaCelular, $msgSms);
        }

        //caso existam usuarios alternativos para receber popup
        if (!is_null($popUpAlternativo))
        {
            $usuarioNotificaPopUp = $popUpAlternativo;
        }


        $listaEmailEvento = array();
        foreach ($listaPermissaoNotificacao as $usuarios)
        {

            $infoDados = json_decode($usuarios['dados'], true);

            if ($usuarios['envio_email'] == 1)
            {

                $listaEmailEvento = $infoDados['email'];
            }

            if ($usuarios['envio_sms'] == 1)
            {

                foreach ($infoDados['sms'] as $smss)
                {

                    if ($usuarios['envio_sms'] == 1)
                    {

                        $listaDeSmsEnviar[] = ["mensagem" => $msgSms, "numero" => $convert->soNumero($smss)];
                    }
                }
            }

            if ($usuarios['mostrar_popup'] == 1)
            {

                //lista de usuarios com a permissao de receber notificacao via popup
                $usuarioNotificaPopUp[] = $usuarios['codigo_usuario'];
            }
        }

        //aqui é passo o array com todos os sms a serem enviados caso exista algum numero habilitado para receber

        if (!empty($listaDeSmsEnviar))
        {

            if (!is_null($listaDeSmsEnviar))
            {

                $this->mandaSms($listaDeSmsEnviar);
            }
        }

        //aqui é concatenado os emails consultados das permissões caso existam e os emails alternativos caso existam
        $arrayEmails = array_merge($listaEmailAlternativo, $listaEmailEvento);
        if (!empty($arrayEmails))
        {
            if (!is_null($arrayEmails))
            {

                $listaDeEmail = implode(";", $arrayEmails);

                if ($templateCuston != null)
                {
                    $conteudo = $templateCuston;
                }

                $this->mandaEmail($listaDeEmail, $assunto, $tituloEmail, $conteudo);
            }
        }

        //se existir algum usuario para receber notificacao via web socket é enviada
        if (!empty($usuarioNotificaPopUp))
        {

            if (!is_null($usuarioNotificaPopUp))
            {

                $listaUsuariosConsulta = implode(",", array_filter($usuarioNotificaPopUp));

                if ($listaUsuariosConsulta)
                {

                    $listaUsuarioSocket = $db->read(
                        null,
                        array(
                            "usuario.codigo" => "",
                            "usuario.token" => ""
                        ),
                        "usuario",
                        null,
                        'usuario.codigo IN (' . $listaUsuariosConsulta . ')',
                        null,
                        null,
                        null
                    );


                    foreach ($listaUsuarioSocket as $valorLS)
                    {

                        $listaUS[] = array('codigo' => $valorLS["codigo"], 'tokenUsuario' => $valorLS['token']);
                    }

                    $this->alertaPopup($listaUS, $msgPopUp);
                }
            }
        }
    }

    private function mandaEmail($email, $assuntoEmail, $tituloEmail, $conteudo)
    {

        if (!is_null($email))
        {

            require_once(DIR_APLICACAO . "/system/helpers/emailHelper.php");

            //aqui chama a funcao de envio de email
            $contato = new emailHelper();
            $contato->setDestinatarios($email);
            $contato->setUsuarioEnvio('info@rensoftware.com.br');
            $contato->setSenha('inf1057');
            $contato->setNomeDestinatario($email);
            $contato->setNomeRemetente('Portal Rensoftware');
            $contato->setRemetente('info@rensoftware.com.br');
            $contato->setAssunto($assuntoEmail);
            $contato->setMensagem($conteudo);
            $contato->enviar();
        }
    }

    private function mandaSms($itens)
    {

        if (!is_null($itens))
        {

            require_once(DIR_APLICACAO . "/system/helpers/smsHelper.php");

            //aqui chama a funcao de mandar sms
            $enviaMsg = new smsHelper();
            $enviaMsg->enviar($itens);
        }
    }

    public function alertaPopup($usuarios, $mensagem)
    {
        require_once(DIR_APLICACAO . "/system/helpers/webSocketClienteHelper.php");

        $dbN = new model();
        $confSocket = model::configuracao()['webSocket'];

        foreach ($usuarios as $userDestino)
        {

            $destino[] = array($userDestino['tokenUsuario']);
        }

        foreach ($usuarios as $user)
        {

            $dados = json_encode(array(
                'type' => 'usermsg',
                'grupoSocket' => null,
                'tokenGrupo' => '8cbf30e6d2eabe7b41abren',
                'origem' => '-1',
                'destino' => $destino,
                'codigoUsuario' => $user['codigo'],
                'tokenUsuario' => $user['tokenUsuario'],
                'name' => "Sistema",
                'message' => json_decode($mensagem, true)['texto'],
                'funcao' => json_encode(json_decode($mensagem, true)['funcao']),
                'parametros' => json_encode(json_decode($mensagem, true)['parametros']),
                'url' => json_decode($mensagem, true)['url'],
                'color' => "f60",
                'desktop' => json_decode($mensagem, true)['desktop'],
                'ano' => json_decode($mensagem, true)['ano']
            ));
        }

        $webSocketClient = new webSocketClienteHelper($confSocket["socketHost"], $confSocket["portaNotificacao"]);

        if ($webSocketClient->statusConect() == true)
        {

            //envia a notificacão para tela do usuário
            $webSocketClient->sendData($dados, 'text', true);

            $dbN->insert(
                'notificacaoUsuario',
                array(
                    'data_cad' => date('Y-m-d h:m:s'),
                    'codigoUsuario' => $user['codigo'],
                    'msg' => $mensagem,
                    'visualizado' => 0,
                    'status' => 1,
                )
            );
        }
        //se tiver offline apenas grava no banco com o status de nao visualizada
        else
        {
            $dbN->insert(
                'notificacaoUsuario',
                array(
                    'data_cad' => date('Y-m-d h:m:s'),
                    'codigoUsuario' => $user['codigo'],
                    'msg' => $mensagem,
                    'visualizado' => 0,
                    'status' => 1,
                )
            );
        }
    }
}
