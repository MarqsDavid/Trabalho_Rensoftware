<?php

class perfilUsuario extends Controller
{
    public function index_Action()
    {
        $this->VerificaAcao(1);
        $codigoUsuariodaLista = $this->getParam('codigoUsuarioLista');

        if ($codigoUsuariodaLista != "")
        {
            $userCodigo = $codigoUsuariodaLista;

            if ($this->getParam('tipoEntidade') == 1)
            {
                $tbl = 'unidade';
            }

            if ($this->getParam('tipoEntidade') == 2)
            {
                $tbl = 'cliente';
            }

            if ($this->getParam('tipoEntidade') == 3)
            {
                $tbl = 'contabilidade';
            }

            if ($this->getParam('tipoEntidade') == 4)
            {
                $tbl = 'parceiro';
            }
        }
        else
        {
            $userCodigo = $this->auth->userData('codigo_funcionario');

            if ($this->auth->userData('tipo_entidade') == 1)
            {
                $tbl = 'unidade';
            }

            if ($this->auth->userData('tipo_entidade') == 2)
            {
                $tbl = 'cliente';
            }

            if ($this->auth->userData('tipo_entidade') == 3)
            {
                $tbl = 'contabilidade';
            }

            if ($this->auth->userData('tipo_entidade') == 4)
            {
                $tbl = 'parceiro';
            }
        }


        $usuario = new usuarioModel();
        $listaUsuario = $usuario->consultaUsuario(null, null, null, null, 'funcionario.codigo=' . $userCodigo . ' AND usuario.status != 2', null, null, 1);
        $dados['listaUsuario'] = $listaUsuario;

        $empresa = new empresaModel();
        $listaEmpresa = $empresa->consultaEmpresa(null, null, $tbl, null, 'funcionario.codigo=' . $userCodigo, null, null, null);
        $dados['listaEmpresa'] = $listaEmpresa;

        if (count($listaUsuario) < 1)
        {
            header("Location: /funcionario/index/" . date('Y') . "/6/ac/3/msg/Não é possível visualizar o perfil deste funcionário porque ainda não existe um usuário criado para o mesmo!/submsg/para visualizar ou editar as informações deste funcionário clique sobre o nome ou na imagem do mesmo./status/0");
        }

        if ($listaUsuario[0]['tipo_entidade'] == 3)
        {
            $appContabil = new aplicativoContabilidadeModel();
            $listaAppContabil = $appContabil->consultaAplicativoContabilidade(null, null, null, null, 'status = 1', null, null, null);
            $dados['appContabil'] = $listaAppContabil;

            $contabilidade = new contabilidadeModel();
            $sistemaContabilAtual = $contabilidade->consultaSistema(null, null, null, null, 'contabilidade.codigo = ' . $listaUsuario[0]['codigo_contabilidade'], null, null, null);
            $dados['sistemaContabilAtual'] = $sistemaContabilAtual;
        }

        $this->view('perfilUsuario', $dados);
    }

    public function editar()
    {
        $usuario = new usuarioModel();
        $listaUsuario = $usuario->consultaUsuario(null, null, null, null, 'funcionario.codigo=' . $this->auth->userData('codigo_funcionario'), null, null, 1);
        $dados['listaUsuario'] = $listaUsuario;

        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        $dados['listaEstado'] = $listaEstado;

        $this->view('perfilUsuarioAlt', $dados);
    }

    public function alterar()
    {
        //* Validações do formulário
        $ver = new verificaModel();
        $resVerEmail = $ver->DadosVerifica('funcionario', 'status != 2 and email=' . '"' . $_POST['email'] . '" and codigo != ' . $this->getParam('cod'));
        $usuarioVerEmail = $ver->DadosVerifica('usuario', 'status != 2 and email=' . '"' . $_POST['email'] . '" and codigo_funcionario != ' . $this->getParam('cod'));
        $resCpf = $ver->DadosVerifica('funcionario', 'status != 2 and cnpj_cpf=' . '"' . $_POST['cpfCnpj'] . '" and codigo != ' . $this->getParam('cod'));
        $resEmail = $ver->ValidaEmail("{$_POST['email']}");

        if ($_POST['nome'] == "")
        {
            $this->retornoMsg('O nome está vazio!', 'error', null);
            exit;
        }

        if ($_POST['nascimento'] == "")
        {
            $this->retornoMsg('A data de nascimento está vazia!', 'error', null);
            exit;
        }

        if ($_POST['cpfCnpj'] == "")
        {
            $this->retornoMsg('O CPF está vazio!', 'error', null);
            exit;
        }

        if ($resCpf == true)
        {
            $this->retornoMsg('CPF já existe no sistema!', 'error', null);
            exit;
        }

        if ($_POST['email'] == "")
        {
            $this->retornoMsg('e-mail está vazio!', 'error', null);
            exit;
        }

        if ($resEmail == false)
        {
            $this->retornoMsg('E-mail inválido!', 'error', null);
            exit;
        }

        if ($resVerEmail == true)
        {
            $this->retornoMsg('Já existe um usuário cadastrado com esse email!', 'error', null);
            exit;
        }

        if ($usuarioVerEmail == true)
        {
            $this->retornoMsg('Já existe um usuário cadastrado com esse email!', 'error', null);
            exit;
        }

        $funcionario = new funcionarioModel();
        $funcionario->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "nome" => ($_POST['nome']),
                "nascimento" => $this->converteData->ConvDate($_POST['nascimento']),
                "email" => ($_POST['email']),
                "bairro" => ($_POST['bairro']),
                "cep" => ($_POST['cep']),
                "cnpj_cpf" => ($_POST['cpfCnpj']),
                "codigo_cidade" => ($_POST['cidade']),
                "endereco" => ($_POST['endereco']),
                "fone" => ($_POST['telefone']),
                "celular" => ($_POST['celular']),
                "crc" => ($_POST['crc'])
            ),
            "codigo=" . $this->getParam('cod')
        );

        $usuario = new usuarioModel();
        $usuario->update(null, ["email" => $_POST['email']], 'codigo_funcionario =' . $this->getParam('cod'));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO DE CADASTRO', $acao = 'ALTEROU PERFIL DO USUÁRIO CÓDIGO: ' . $this->getParam('cod'));

        $usuario = new usuarioModel();
        $usuario->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status" => 1
            ),
            "codigo=" . $this->auth->userData('codigo')
        );

        $result = array(
            "tipo" => 2,
            "modal" => true,
            "titulo" => "Concluído",
            "descricao" => 'Alteração efetuada com sucesso',
            "desktop" => false,
            "tipoMsg" => 'success',
            "ocultarAuto" => true,
            "tempoDuracao" => 5000,
            "redirecionamento" => null,
            "btnClose" => null,
            "irPara" => '/perfilUsuario/index/' . date('Y') . '/2'
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    public function alteraSenha()
    {
        $novaSenha = hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $_POST['senha'] . '');
        $usuario = $this->auth->userData('codigo');

        $model = new Model();
        $ultimaAlteracaoSenha = $model->read(null, ['data_atualizacao' => ''], 'auth_historico_senha_usuario', null, "codigo_usuario = {$usuario} and senha = '$novaSenha'", null, 'codigo desc', 1);

        $conversao = new conversaoHelper();
        $diferencaoEmDias = $conversao->calculaDiferencaoDiasEntreDatas($conversao->ConvDate($ultimaAlteracaoSenha[0]['data_atualizacao']), date('d/m/Y'));
        $url = $_SERVER['HTTP_REFERER'];

        if ($diferencaoEmDias > 360)
        {
            /* Thiago Barros - 20/09/2021 */
            if ($this->auth->userData("codigoTipoEntidade") == 5)
            {
                $pontuacao = validarSenhaHelper::validaForcaSenha($_POST['senha'], 5);

                if ($pontuacao < 4 || (strlen($_POST['senha']) < 6))
                {
                    header("Location: {$url}/ac/2/msg/A senha que você inseriu não segue o padrão esperado, por favor informe uma senha com o padrão apresentado como exemplo!/submsg/Por favor informe novamente a senha desejada./status/0?exemploPass=1");
                    exit;
                }
            }

            $db = new usuarioModel();
            $db->update(
                null,
                array(
                    "senha" => hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $_POST['senha'] . ''
                    )
                ),
                "codigo=" . $this->auth->userData('codigo')
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO DE SENHA', $acao = 'ALTEROU A SENHA DO USUÁRIO CÓDIGO: ' . $this->auth->userData('codigo'));

            $model->insert('auth_historico_senha_usuario', [
                'codigo_usuario' => $usuario,
                'senha' => $novaSenha,
                'data_atualizacao' => $this->DataHora()
            ]);

            header("Location: /perfilUsuario/index/" . date('Y') . "/2/ac/3/msg/Alteração efetuada com sucesso!/status/1");
        }
        else
        {
            header("Location: {$url}/ac/2/msg/A senha que você informou já foi utilizada recentimente!/submsg/Por favor informe uma senha diferente./status/0");
        }
    }

    public function cropimagem()
    {
        $db = new funcionarioModel();
        $listaFuncionario = $db->read(null, null, 'funcionario', null, 'codigo =' . $_POST['codigoFuncionario'], null, null, null);

        foreach ($listaFuncionario as $valor)
        {
            $imagemFuncionario = $valor["imagem"];
        }

        $nomeimg = time() . "." . end(explode('/', $_POST['extensao']));
        $exten = end(explode('/', $_POST['extensao']));

        $db->update(
            null,
            array(
                "imagem" => $nomeimg
            ),
            "codigo =" . $_POST["codigoFuncionario"]
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO DE CADASTRO', $acao = 'ALTEROU A IMAGEM DO USUÁRIO CÓDIGO: ' . $_POST["codigoFuncionario"]);

        $bucket = model::configuracao();

        $cr = new uploadImagemHelper();
        $cr->crop($_POST["codigoFuncionario"], $nomeimg, $exten, $bucket['bucketAction']['perfilUsuario'], $imagemFuncionario);
    }

    public function alteraSistemaContabil()
    {
        $funcionario = new funcionarioModel();
        $codigoContabilidade = $funcionario->consultaFuncionario(null, null, null, null, 'funcionario.codigo =' . $this->descriptografaParametro($this->GetParam('codigoFuncionario')), null, null, null);

        $contabilidade = new contabilidadeModel();
        $contabilidade->update(null, array('codigoSistemaContabil' => $_POST['sistemaContabil']), 'codigo =' . $codigoContabilidade[0]['codigo_contabilidade']);

        header("Location: {$_SERVER['HTTP_REFERER']}/ac/3/msg/Alteração efetuada com sucesso!/status/1");
    }

    private function retornoMsg($msg, $tipo, $redirecionamento)
    {
        $result = array(
            "tipo" => 2,
            "modal" => true,
            "titulo" => "Alerta",
            "descricao" => $msg,
            "desktop" => false,
            "tipoMsg" => $tipo,
            "ocultarAuto" => true,
            "tempoDuracao" => 5000,
            "redirecionamento" => null,
            "btnClose" => null,
            "irPara" => $redirecionamento
        );

        echo(json_encode($result));
    }
}
