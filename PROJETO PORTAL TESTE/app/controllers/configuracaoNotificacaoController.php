<?php

class configuracaoNotificacao extends Controller
{
    public function index_Action()
    {
        if ($this->verificaAction(19) == false)
        {
            $where = 'permissaoNotificacao.codigo_entidade =' . $_SESSION['dataEntidade'][0]['codigoPessoaEmpresa'];
        }
        else
        {
            $where = null;
        }

        $permissaoNotificacao = new permissaoNotificacaoModel();
        $listaPermissaoNotificacao = $permissaoNotificacao->consultaPermissaoNotificacao(null, null, null, null, $where, null, null, null);
        $dados['listaPermissaoNotificacao'] = $listaPermissaoNotificacao;

        $this->view('configuracaoNotificacao', $dados);
    }

    public function buscaUsuario()
    {
        $tipoEntidade = $this->verificaTipoEntidade($this->auth->userData('tipo_entidade'));

        if ($this->verificaAction(19) == false)
        {
            $condicaoEntidade = ' and funcionario.codigo_' . $tipoEntidade . ' =' . $this->IdEntidade();
        }
        else
        {
            $condicaoEntidade = null;
        }

        $condicional = 'usuario.status = 1 and tipoUsuario.status = 1' . $condicaoEntidade;

        $usuario = new usuarioModel();
        $listaUsuario = $usuario->consultaUsuarioAtualizaNotificacao(null, null, null, null, $condicional, null, null, null);
        $dados['listaUsuario'] = $listaUsuario;

        $this->view('configuracaoNotificacao', $dados);
    }

    public function verPermissao()
    {

        //consutal as permissões do usuario selecionado
        $permissaoNotificacao = new permissaoNotificacaoModel();
        $listaPermissaoNotificacao = $permissaoNotificacao->consultaPermissaoNotificacao(null, null, null, null, "usuario.codigo =" . $this->getParam('user'), null, null, null);
        $dados['listaPermissaoNotificacao'] = $listaPermissaoNotificacao;

        //consulta dos dados de telefone e email do usuario selecionado
        $infoCliente = new infoUsuarioNotificacaoModel();
        $listaInfoClienet = $infoCliente->consultaInforNotificacao(null, null, null, null, "codigo_usuario =" . $this->getParam('user'), null, null, null);
        $dados['listaInfoCliente'] = $listaInfoClienet;

        if ($this->verificaAction(19) == false)
        {
            $condicaoPermissao = ' and permissaoNotificacao.codigo_usuario =' . $this->auth->userData('codigo');
        }
        else
        {
            $condicaoPermissao = null;
        }

        //lista todas as ações de notificação que podem ser dadas ao usuario
        $AcaoNotificacao = new acaoNotificacaoModel();
        $listaAcaoNotificacao = $AcaoNotificacao->consultaAcaoNotificacao(null, null, null, null, 'acaoNotificacao.status = 1' . $condicaoPermissao, null, null, null);
        $final = $this->queryUnique($listaAcaoNotificacao, 'codigo');
        $dados['listaAcaoNotificacao'] = $final;

        $this->view('configuracaoNotificacao', $dados);
    }

    public function selecionaNotificacao()
    {
        if ($_POST['usuario'] == "")
        {
            header("Location: /configuracaoNotificacao/buscaUsuario/" . date('Y') . "/64/p/buscaUsuario/ac/2/msg/Selecione pelo menos um usuário!/status/0");
        }

        if ($this->verificaAction(19) == false)
        {
            $condicaoPermissao = ' and permissaoNotificacao.codigo_usuario =' . $this->auth->userData('codigo');
        }
        else
        {
            $condicaoPermissao = null;
        }

        $AcaoNotificacao = new acaoNotificacaoModel();
        $listaAcaoNotificacao = $AcaoNotificacao->consultaAcaoNotificacao(null, null, null, null, 'acaoNotificacao.status = 1' . $condicaoPermissao, null, null, null);
        $final = $this->queryUnique($listaAcaoNotificacao, 'codigo');
        $dados['listaAcaoNotificacao'] = $final;

        $this->view('configuracaoNotificacao', $dados);
    }

    public function dadosUsuario()
    {
        $infoCliente = new infoUsuarioNotificacaoModel();
        $listaInfoClienet = $infoCliente->consultaInforNotificacao(null, null, null, null, "codigo_usuario =" . $this->getParam('user'), null, null, null);
        $dados['listaInfoCliente'] = $listaInfoClienet;

        $this->view('configuracaoNotificacao', $dados);
    }

    public function gravaPermissaoNotificacao()
    {
        $db = new permissaoNotificacaoModel();
        $dadosUsuario = new infoUsuarioNotificacaoModel();

        foreach ($_POST['usuarios'] as $codUsuario)
        {

            //consulta se existe algum email e celular definido para receber as notificações. Caso não exista é adicionado o email e cel da tabela de funcionario

            $dados = $dadosUsuario->consultaInforNotificacao(null, null, null, null, 'codigo_usuario = ' . $codUsuario, null, null, null);

            if ($dados[0]['dados'] == null)
            {
                $usuario = new usuarioModel();
                $listaUsuario = $usuario->consultaUsuarioAtualizaNotificacao(null, null, null, null, 'usuario.codigo =' . $codUsuario, null, null, null);

                $info = array("email" => [$listaUsuario[0]['email']], "sms" => [$listaUsuario[0]['celular']]);

                $dadosUsuario->delete("codigo_usuario =" . $codUsuario);
                $dadosUsuario->insert(
                    null,
                    array(
                        "data_cad" => $this->DataHora(),
                        "codigo_usuario" => $codUsuario,
                        "dados" => json_encode($info)
                    )
                );
            }

            $db->delete("codigo_usuario =" . $codUsuario);

            //se o usuario que esta fazendo a configuração tiver permissao para configurar todos será realizado uma consulta para trazer o codigo da entidade do usuario
            if ($this->verificaAction(19) == true)
            {
                $user = new usuarioModel();
                $entidadeUsuario = $user->consultaUsuarioAtualizaNotificacao(null, null, null, null, 'usuario.codigo =' . $codUsuario, null, null, null);

                $tipoEntidade = $this->verificaTipoEntidade($entidadeUsuario[0]['tipo_entidade']);
                $codigoEntidade = $entidadeUsuario[0]['codigo_' . $tipoEntidade];

                $empresa = new pessoaModel();
                $infoEmpresa = $empresa->consultaInfoEmpresa('codigo_entidade =' . $codigoEntidade);

                $codigoEntidade = $infoEmpresa[0]['codigo'];
            }
            //senao é usado o codigo da entidade que está na sessão
            else
            {
                $codigoEntidade = $_SESSION['dataEntidade'][0]['codigoPessoaEmpresa'];
            }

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

                if ($_POST['popup'][$action] != "")
                {
                    $popup = 1;
                }
                else
                {
                    $popup = 0;
                }

                $db->insert(
                    null,
                    array(
                        "data_cad" => $this->DataHora(),
                        "codigo_usuario" => $codUsuario,
                        "codigo_acao_notificacao" => $action,
                        "envio_email" => $email,
                        "envio_sms" => $sms,
                        "mostrar_popup" => $popup,
                        "codigo_entidade" => $codigoEntidade
                    )
                );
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
        $db->insert(
            null,
            array(
                "data_cad" => $this->DataHora(),
                "codigo_usuario" => $_POST['usuario'],
                "dados" => json_encode($info)
            )
        );

        echo '!3/Dados atualizadas com sucesso';
    }

    public function testaNotifica()
    {

        //$casa = new notificacaoHelper();
        //$casa->alertaPopup();
    }
}
