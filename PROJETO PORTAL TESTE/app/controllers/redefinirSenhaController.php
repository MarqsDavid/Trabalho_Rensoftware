<?php

class redefinirSenha extends ControllerLogin
{
    public function index_Action()
    {
        header("Location: /redefinirSenha/novo/solicitar/1");
    }

  
    public function novo()
    {
        $this->view('redefinirSenhaNovo');
    }

    public function envio()
    {
        $geraSenhaTemp = substr(md5(uniqid(rand(), true)), 3, 6);
        $senhaTemp = hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $geraSenhaTemp . '');
        $token = substr(md5(uniqid(rand(), true)), 3, 20) . 'ren';
        $whereVerifica = "email = '{$_POST[email]}' AND permitido_alterar_senha = 1";
        $ver = new verificaModel();
        $res = $ver->DadosVerifica('usuario', $whereVerifica);

        if ($res == false)
        {
            $mensagemFalhaSolicitacao = "Usuário não encontrado em nosso sistema!";

            $userModel = new Model();
            $userModel->_tabela = "usuario";
            $user = $userModel->read(null, null, null, null, "email = '{$_POST[email]}' AND permitido_alterar_senha = 0");

            if (!empty($user)) {
                $mensagemFalhaSolicitacao = "Usuário não pode ter senha redefinida, fale com o administrador do sistema!";
            }

            if (!empty($_POST["portal_url"])) {
                $this->responseApiHttp(false, $mensagemFalhaSolicitacao);
            }

            header("Location: /redefinirSenha/novo/solicitar/1/ac/2/msg/{$mensagemFalhaSolicitacao}/status/0");
        }
        else
        {
            $DataAtual = date("Y-m-d H:i:s");
            $db = new usuarioModel();
            $db->update(
                null,
                array(
                    "data_alt" => $DataAtual,
                    "senha" => '',
                    "senha_temp" => $senhaTemp,
                    "senha_temps" => $geraSenhaTemp,
                    "url_token" => $token
                ),
                "usuario.email = '{$_POST[email]}'  AND usuario.permitido_alterar_senha = 1"
            );

            $urlPortalRedirecionamento = !empty($_POST["portal_url"]) ? "?redirectUrl=" . $_POST["portal_url"] : "";
            $enderecoServidor = 'http://' . $_SERVER['SERVER_NAME'];
            $linkRedefinicao = "{$enderecoServidor}/redefinirSenha/novo/novaSenha/1/token/{$token}{$urlPortalRedirecionamento}";
            $html = $this->getHtmlEmailSolicitacao($enderecoServidor, $linkRedefinicao, $_POST['email']);
            
            $this->contato = new emailHelper();
            $this->contato->setDestinatarios($_POST['email'])
                ->setUsuarioEnvio('info@rensoftware.com.br')
                ->setSenha('inf1057')
                ->setNomeDestinatario($_POST['email'])
                ->setNomeRemetente(!empty($_POST["portal_nome"]) ? $_POST["portal_nome"] : 'Portal Rensoftware')
                ->setRemetente('info@rensoftware.com.br')
                ->setAssunto(!empty($_POST["portal_assunto_email"]) ? $_POST["portal_assunto_email"] : 'Redefinição de senha Portal Rensoftware')
                ->setMensagem($html)
                ->enviar();

            $mensagemSucessoSolicitacao = "Solicitação de redefinição da senha enviada com sucesso!";

            if (!empty($_POST["portal_url"])) {
                $this->responseApiHttp(true, $mensagemSucessoSolicitacao);
            }

            header("Location: /login/index/ac/2/msg/{$mensagemSucessoSolicitacao}/status/1");
        }
    }

    public function gravar()
    {
        $DataAtual = date("Y-m-d H:i:s");
        $ver = new verificaModel();
        $res = $ver->DadosVerifica('usuario', 'url_token=' . '"' . $this->GetParam('token') . '"');

        if ($res == false)
        {
            header("Location: /redefinirSenha/novo/redefinirSenha/1/ac/2/msg/Tempo limite da alteração de senha esgotado!/status/0");
        }
        else
        {
            $db = new usuarioModel();
            $listaUsuario = $db->consultaUsuario(null, null, null, null, 'usuario.url_token =' . '"' . $this->GetParam('token') . '"', null, null, null);
            $dados['listaUsuario'] = $listaUsuario;

            foreach ($dados['listaUsuario'] as $valor)
            {
                $email = $valor['email'];
            }

            $novaSenha = hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $_POST['novaSenha'] . '');

            $model = new Model();
            $ultimaAlteracaoSenha = $model->read(null, ['data_atualizacao' => ''], 'auth_historico_senha_usuario', null, "codigo_usuario = {$listaUsuario[0]['codigo']} and senha = '$novaSenha'", null, 'codigo desc', 1);
      
            $conversao = new conversaoHelper();
            $diferencaoEmDias = $conversao->calculaDiferencaoDiasEntreDatas($conversao->ConvDate($ultimaAlteracaoSenha[0]['data_atualizacao']), date('d/m/Y'));

            $url = $_SERVER['HTTP_REFERER'];
            $session = new GestorSession();

            if ($diferencaoEmDias > 360)
            {
                /* Thiago Barros - 20/09/2021 */
                if ($listaUsuario[0]["codigo_unidade"] == "1")
                {
                    $pontuacao = validarSenhaHelper::validaForcaSenha($_POST['novaSenha'], 5);

                    if ($pontuacao < 4 || (strlen($_POST['novaSenha']) < 6))
                    {
                        $msg = "A senha que você inseriu não segue o padrão esperado, por favor informe uma senha com o padrão apresentado como exemplo";
                        echo $session->toastAlerta('Atenção', "{$msg}.")->redirect($url)->toastShow();
                        header("Location: {$url}/ac/2/msg/{$msg}!/submsg/Por favor informe novamente a senha desejada./status/0?exemploPass=1");
                        exit;
                    }
                }

                $db->update(
                    null,
                    array(
                        "data_alt" => $DataAtual,
                        "senha" => (hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $_POST['novaSenha'] . '')),
                        "senha_temp" => "",
                        "senha_temps" => "",
                        "url_token" => "",
                        "status" => 1
                    ),
                    'url_token=' . '"' . $this->GetParam('token') . '"'
                );

                $model->insert('auth_historico_senha_usuario', [
                    'codigo_usuario' => $listaUsuario[0]['codigo'],
                    'senha' => $novaSenha,
                    'data_atualizacao' => $DataAtual
                ]);

                $logs = new logsAplicacaoHelper();
                $logs->gravarLogs($usuario = $email, $tipoAcao = 'ALTERAÇÃO DE SENHA', $acao = 'ALTEROU A SENHA DO USUÁRIO: ' . $email);

                $mensagemSucessoRedefinicao = "Senha alterada com sucesso!";

                if (!empty($_POST["redirectUrl"])) {
                    $urlRedefinicao = $this->montarUrlRedirectRedefinicao($_POST["redirectUrl"], $mensagemSucessoRedefinicao);
                    header("Location: {$urlRedefinicao}");
                    exit;
                }

                header("Location: /login/index/ac/2/msg/{$mensagemSucessoRedefinicao}/status/1");
            }
            else
            {
                echo $session->toastAlerta('Atenção', "A senha que você inseriu já foi utilizada recentimente. Por favor informe uma nova senha")->redirect($url)->toastShow();
                header("Location: {$url}/ac/2/msg/A senha que você informou já foi utilizada recentimente!/submsg/Por favor informe uma senha diferente./status/0");
            }
        }
    }

    private function montarUrlRedirectRedefinicao($urlBase, $mensagem) {
        $paramTimestamp = md5('timestamp') . "=" . strtotime(date("Ymdhms"));
        $paramMensagem = md5('msg') . "=" . base64_encode($mensagem);
        $url = "{$urlBase}?{$paramTimestamp}&{$paramMensagem}";
        return $url;
    }

    private function responseApiHttp($situacao = false, $mensagem = "", $dados = []) {
        header("Content-type:application/json");
        echo json_encode([
            "situacao" => $situacao,
            "mensagem" => $mensagem,
            "dados" => $dados
        ]);
        exit;
    }

    private function getHtmlEmailSolicitacao($enderecoServidor, $linkRedefinicao, $email) {
        $html = '
            <html>
              <head>
                <link rel="stylesheet" type="text/css" href="http://fonts.googleapis.com/css?family=helvetica">
                <meta charset="utf-8">
              </head>
              <body width="710">
                <table width="710" style="font-family: helvetica">
                  <tr>
                    <span style="font-family: arial;font-size:16px;color:#777;"><b>Caso
                      você não consiga visualizar o link corretamente, <a target="_blank" href="' . $linkRedefinicao . '"> clique aqui.</a></b>
                      <br/>
                      <br/>
                    </span>
                  </tr>
                  <tr>
                    <div class="header"><img src="' . $enderecoServidor . '/public/img/newsletter/topo.jpg"></div>
                  </tr>
                  <tr width="710">
                    <div class="corpo">
                      <td align="center">
                        <br/>
                        <br/>
                        <br/>
                        <div style="font-size: 17pt; color:#2B3990; text-decoration:none;">
                          <span>Olá,</span> <b>' . $email . '</b>
                        </div>
                      </td>
                      <tr><td align="center">
                        <div style="color: #111; line-height: 150%; margin-bottom: 30px;">
                          <span>conforme sua solicitação, você está recebendo um link para redefinir sua senha.</span>
                        </div>
                      </td></tr>
                      <tr>
                        <td align="center" height="89">
                          <div><a href="' . $linkRedefinicao . '">Alterar senha</a></div>
                        </td>
                      </tr>
                      <tr>
                        <td align="center">
                          <div style="color: #111; line-height: 150%; margin-bottom: 35px;">
                            <span>Caso não tenha solicitado, desconsidere esta mensagem.</span>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td align="center">
                          
                        </div>
                      </td>
                    </tr>
                    <br>
                  </div>
                </tr>
                <tr>
                  <td align="center">
                    <div style="padding-top: 15px; margin-top: 10px;"><a href="http://www.rensoftware.com.br"><img src="' . $enderecoServidor . '/public/img/newsletter/rodape.jpg" border="0"></a></div>
                  </td>
                </tr>
              </table>
              </body>
            </html>
        ';

        return $html;
    }
}
