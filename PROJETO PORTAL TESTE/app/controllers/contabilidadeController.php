<?php

class contabilidade extends Controller
{
    private $contato;

    public function index_Action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);
        $where = "contabilidade.status != 3 and contabilidade.codigo > -1";

        /**
         * Acesso a contabilidades somente para os tipos REVENDA
         */
        if ($_SESSION['dataEntidade'][0]['tipo_entidade'] == 1)
        {

            /**
             * Caso o acesso esteja sendo feito por um usuario que nao faz parte da matriz, filtra apenas as contabilidades
             * que tem cliente em comum com a  revenda.
             */
            if ($_SESSION['dataEntidade'][0]['codigoEntidade'] != 1)
            {
                $where .= " and (unidade.codigo in({$_SESSION['dataEntidade'][0]['codigoEntidade']}) or (select count(*) from cliente where contabilidade_codigo < -1) > 0)";
            }

            if ($filtro['filtroContabilidade']["codigo"] && $filtro['filtroContabilidade']["codigo"] != "")
            {
                $where .= " and contabilidade.codigo = {$filtro['filtroContabilidade']["codigo"]}";
            }
            else
            {
                if ($filtro["filtroContabilidade"]["nome"] && $filtro["filtroContabilidade"]["nome"] != "")
                {
                    $where .= " and contabilidade.nome LIKE '%" . addslashes($filtro["filtroContabilidade"]["nome"]) . "%'";
                }

                if ($filtro["filtroContabilidade"]["cnpjCpf"] && $filtro["filtroContabilidade"]["cnpjCpf"] != "")
                {
                    $conversao = new conversaoHelper();
                    $filtroContabilidade = $conversao->soNumero($filtro['filtroContabilidade']['cnpjCpf']);
                    $where .= " AND LIMPA_CPF_CNPJ(contabilidade.cnpjCpf) = '{$filtroContabilidade}'";
                }

                if ($filtro["filtroContabilidade"]["estado"] && $filtro["filtroContabilidade"]["estado"] != "")
                {
                    if ($filtro["filtroContabilidade"]["estado"] != -1)
                    {
                        $where .= " and uf.codigo = {$filtro['filtroContabilidade']['estado']}";
                    }
                }

                if ($filtro["filtroContabilidade"]["cidade"] && $filtro["filtroContabilidade"]["cidade"] != "")
                {
                    if ($filtro["filtroContabilidade"]["cidade"] != -1)
                    {
                        $where .= " and contabilidade.codCidade = {$filtro["filtroContabilidade"]["cidade"]}";
                    }
                }

                if ($filtro["filtroContabilidade"]["status"] != "")
                {
                    $where .= " and contabilidade.status = {$filtro['filtroContabilidade']['status']}";
                }
            }

            $contabilidade = new contabilidadeModel();
            $listaContabilidade = $contabilidade->consultaContabilidadeLista(null, null, null, null, $where, null, null, 15);
            $dados['listaContabilidade'] = $listaContabilidade;
            $estado = new estadoModel();
            $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
            $dados['listaEstado'] = $listaEstado;

            $this->View('dataContabilidade', $dados);
        }
    }

    // public function novo()
    // {
    //     $this->VerificaAcao(1);

    //     $estado = new estadoModel();
    //     $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
    //     $dados['listaEstado'] = $listaEstado;

    //     $appContabil = new aplicativoContabilidadeModel();
    //     $listaAppContabil = $appContabil->consultaAplicativoContabilidade(null, null, null, null, 'status = 1', null, null, null);
    //     $dados['appContabil'] = $listaAppContabil;

    //     $this->View('novaContabilidade', $dados);
    // }

    // public function gravar()
    // {
    //     $this->VerificaAcao(2);

    //     $codigo = $this->codigoMax('contabilidade') + 1;

    //     $ver = new verificaModel();
    //     $resVerEmail = $ver->DadosVerifica('contabilidade', 'email='.'"'.$_POST['email'].'"');
    //     $resCpf      = $ver->DadosVerifica('contabilidade', 'cnpjCpf='.'"'.$_POST['cpfCnpj'].'"');

    //     if ($_POST["nome"] == "") {
    //         $result = array(
    //             "tipo"             => 2,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "Preencha o campo Nome!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "error",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 3000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //         exit;
    //     }

    //     if ($_POST["razao"] == "") {
    //         $result = array(
    //             "tipo"             => 2,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "Preencha o campo Razão Social!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "error",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 3000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //         exit;
    //     }

    //     if ($_POST["cpfCnpj"] == "") {
    //         $result = array(
    //             "tipo"             => 2,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "Preencha o campo CNPJ/CPF!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "error",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 3000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //         exit;
    //     }

    //     $validaCnpjCpf = new validaCnpjCpfHelper($_POST["cpfCnpj"]);

    //     if ($validaCnpjCpf->valida() == false) {
    //         $result = array(
    //             "tipo"             => 2,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "CNPJ/CPF inválido!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "error",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 3000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //         exit;
    //     }

    //     if ($resCpf == true) {
    //         $result = array(
    //             "tipo"             => 2,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "CNPJ já existe no sistema!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "error",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 3000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //         exit;
    //     }

    //     if ($_POST["email"] == "") {
    //         $result = array(
    //             "tipo"             => 2,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "Preencha o campo E-mail!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "error",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 3000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //         exit;
    //     }

    //     if ($resVerEmail == true) {
    //         $result = array(
    //             "tipo"             => 2,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "E-mail já existe no sistema!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "error",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 3000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //         exit;
    //     }

    //     if ($_POST["email"] == "") {
    //         $result = array(
    //             "tipo"             => 2,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "Preencha o campo E-mail!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "error",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 3000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //         exit;
    //     }

    //     if ($_POST["endereco"] == "") {
    //         $result = array(
    //             "tipo"             => 2,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "Preencha o campo Endereço!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "error",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 3000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //         exit;
    //     }

    //     if ($_POST["bairro"] == "") {
    //         $result = array(
    //             "tipo"             => 2,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "Preencha o campo Bairro!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "error",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 3000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //         exit;
    //     }

    //     if ($_POST["cep"] == "") {
    //         $result = array(
    //             "tipo"             => 2,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "Preencha o campo CEP!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "error",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 3000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //         exit;
    //     }

    //     if ($_POST["estado"] == -1) {
    //         $result = array(
    //             "tipo"             => 2,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "Selecione o Estado!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "error",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 3000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //         exit;
    //     }

    //     if ($_POST["cidade"] == -1) {
    //         $result = array(
    //             "tipo"             => 2,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "Selecione a Cidade!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "error",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 3000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //         exit;
    //     }

    //     if ($_POST["celular"] == "") {
    //         $result = array(
    //             "tipo"             => 2,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "Preencha o campo Celular!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "error",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 3000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //         exit;
    //     } else {
    //         $tokenContabilidade = "ct{$this->converteData->GeraToken(19)}";
    //         $dbContabilidade = new contabilidadeModel();

    //         $mill = "0000-00-00 00:00:01";

    //         if (!empty($_POST["dataAbertura"])) {
    //             if ($_POST["dataAbertura"] == "00/00/0000") {
    //                 $dataAbertura = $mill;
    //             } else {
    //                 $dataAbertura = $this->converteData->ConvDateTime($this->converteData->addTime($_POST["dataAbertura"]));
    //             }
    //         } else {
    //             $dataAbertura = $mill;
    //         }

    //         if (!empty($_POST["nascimentoContato"])) {
    //             if ($_POST["nascimentoContato"] == "00/00/0000") {
    //                 $nascimentoContato = $mill;
    //             } else {
    //                 $nascimentoContato = $this->converteData->ConvDateTime($this->converteData->addTime($_POST["nascimentoContato"]));
    //             }
    //         } else {
    //             $nascimentoContato = $mill;
    //         }

    //         if (!empty($_POST["nascimentoResponsavel"])) {
    //             if ($_POST["nascimentoResponsavel"] == "00/00/0000") {
    //                 $nascimentoResponsavel = $mill;
    //             } else {
    //                 $nascimentoResponsavel = $this->converteData->ConvDateTime($this->converteData->addTime($_POST["nascimentoResponsavel"]));
    //             }
    //         } else {
    //             $nascimentoResponsavel = $mill;
    //         }

    //         $dbContabilidade->insert(
    //             null,
    //             array(
    //                 "codigo"                 => $codigo,
    //                 "data_cad"               => $this->DataHora(),
    //                 "nome"                   => $_POST["nome"],
    //                 "razao" => $_POST["razao"],
    //                 "tipo_pessoa" => $_POST["tipoPessoa"],
    //                 "imagem_pessoa" => 0,
    //                 "cnpjCpf" => $_POST["cpfCnpj"],
    //                 "email" => $_POST["email"],
    //                 "endereco" => $_POST["endereco"],
    //                 "bairro" => $_POST["bairro"],
    //                 "cep" => $_POST["cep"],
    //                 "codCidade" => $_POST["cidade"],
    //                 "fone" => $_POST["telefone"],
    //                 "celular" => $_POST["celular"],
    //                 "token" => $tokenContabilidade,
    //                 "status" => 1,
    //                 "codigoSistemaContabil" => $_POST["sistemaContabil"],
    //                 "ins_estadual" => $_POST["ie"],
    //                 "ins_municipal" => $_POST["im"],
    //                 "data_abertura_empresa" => $dataAbertura,
    //                 "contato" => $_POST["contato"],
    //                 "contato_nome" => $_POST["contato"],
    //                 "contato_email" => $_POST["emailContato"],
    //                 "contato_celular" => $_POST["celularContato"],
    //                 "contato_data_nascimento" => $nascimentoContato,
    //                 "responsavel_nome" => $_POST["nomeRespon"],
    //                 "responsavel_rg" => $_POST["rgRespon"],
    //                 "responsavel_cpf" => $_POST["cpfRespon"],
    //                 "responsavel_crc" => $_POST["crcRespon"],
    //                 "responsavel_data_nascimento" => $nascimentoResponsavel,
    //                 "responsavel_email" => $_POST["emailRespon"],
    //                 "responsavel_celular" => $_POST["celularResponsavel"],
    //                 "site"         => $_POST["site"],
    //                 "observacao"   => $_POST["observacao"]
    //             )
    //         );

    //         $codigoContabilidade = $this->codigoMax('contabilidade');

    //         $pessoa = new pessoaModel();
    //         $pessoa->insert(
    //             null,
    //             array(
    //                 "data_cad"        => $this->DataHora(),
    //                 "codigo_entidade" => $codigoContabilidade,
    //                 "token_entidade"  => $tokenContabilidade,
    //                 "tipo_entidade"   => 3,
    //                 "status"          => 1
    //             )
    //         );

    //         $tokenFuncionario = "ct{$this->converteData->GeraToken(19)}";
    //         $dbFuncionario = new funcionarioModel();
    //         $dbFuncionario->insert(
    //             null,
    //             array(
    //                 "data_cad"             => $this->DataHora(),
    //                 "codigo_cargo"         => 3,
    //                 "nome"                 => ($_POST['nome']),
    //                 "nascimento"           => $this->converteData->ConvDateTime($this->converteData->addTime($_POST["nascimento"])),
    //                 "tipo_pessoa"          => $_POST["tipoPessoa"],
    //                 "email"                => ($_POST['email']),
    //                 "bairro"               => ($_POST['bairro']),
    //                 "cep"                  => ($_POST['cep']),
    //                 "cnpj_cpf"             => ($_POST['cpfCnpj']),
    //                 "codigo_cidade"        => ($_POST['cidade']),
    //                 "endereco"             => ($_POST['endereco']),
    //                 "fone"                 => ($_POST['telefone']),
    //                 "celular"              => ($_POST['celular']),
    //                 "tipo_entidade"        => 3,
    //                 "codigo_cliente"       => 0,
    //                 "codigo_unidade"       => 0,
    //                 "codigo_contabilidade" => $codigoContabilidade,
    //                 "codigo_parceiro"      => 0,
    //                 "crc"                  => 0,
    //                 "percentual_comissao"  => 0,
    //                 "observacao"           => ($_POST['observacao']),
    //                 "status"               => 1,
    //                 "token"                => $tokenFuncionario
    //             )
    //         );

    //         $codigoFuncionario = $this->codigoMax('funcionario');
    //         $geraSenhaTemp = substr(md5(uniqid(rand(), true)), 3, 6);
    //         $senhaTemp = hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e'.$geraSenhaTemp.'');
    //         $token     = substr(md5(uniqid(rand(), true)), 3, 20).'ren';

    //         $usuario = new usuarioModel();
    //         $usuario->insert(
    //             null,
    //             array(
    //                 "data_cad"            => $this->DataHora(),
    //                 "email"               => ($_POST['email']),
    //                 "senha"               => '',
    //                 "senha_temp"          => $senhaTemp,
    //                 "senha_temps"         => $geraSenhaTemp,
    //                 "token"               => $token,
    //                 "url_token"           => $token,
    //                 "tipo_usuario"        => 5,
    //                 "tipo_entidade"       => 3,
    //                 "codigo_funcionario"  => $codigoFuncionario,
    //                 "status"              => 3
    //             )
    //         );

    //         $codigoUsuarioAtual = $this->codigoMax('usuario');

    //         $cont = 1;

    //         $permissaoPagina = new permissoesPaginaModel();

    //         for ($i=1; $i <= $cont ; $i++) {
    //             $permissaoPagina->insert(
    //                 null,
    //                 array(
    //                     "codigo_usuario"           => $codigoUsuarioAtual,
    //                     "codigo_pagina"            => $i

    //                 )
    //             );
    //         }

    //         $permissaoAcao = new permissoesAcoesModel();
    //         $permissaoAcao->insert(
    //             null,
    //             array(
    //                 "codigo_acao"               => 1,
    //                 "tipo_acao"                 => 1,
    //                 "codigo_usuario"            => $codigoUsuarioAtual
    //             )
    //         );

    //         //aqui seta as permissões do usuário de acordo com o grupo em que ele foi cadastrado
    //         $sugestaoPermPagina = new sugestaoPermissaoGrupoModel();
    //         $paginasPermitidas = $sugestaoPermPagina->consultaPermissaoGrupo(null, null, null, null, 'codigo_grupo = 5', null, null, null);

    //         $permi = new permissoesPaginaModel();
    //         foreach ($paginasPermitidas as $p) {
    //             $permi->insert(null, array(
    //                 "codigo_usuario" => $codigoUsuarioAtual,
    //                 "codigo_pagina" => $p['codigo_pagina']
    //             ));
    //         }

    //         $sugestaoPermAcao = new sugestaoPermissaoAcaoModel();
    //         $acoesPermitidas = $sugestaoPermAcao->consultaPermissaoAcao(null, null, null, null, 'codigo_grupo = 5', null, null, null);

    //         $acoes = new permissoesAcoesModel();
    //         foreach ($acoesPermitidas as $a) {
    //             $acoes->insert(null, array(
    //                 "codigo_usuario" => $codigoUsuarioAtual,
    //                 "tipo_acao" => $a['tipo_acao']
    //             ));
    //         }

    //         $logs = new logsAplicacaoHelper();
    //         $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVA CONTABILIDADE: '.$codigoContabilidade);

    //         $enderecoServidor = 'http://'.$_SERVER['SERVER_NAME'];

    //         //consulta o modelo da proposta no banco
    //         $db = new modeloDocumentoModel();
    //         $template = $db->consultaModeloDocumento(null, null, null, null, 'nome = "movimentoProspect"', null, 'codigo DESC', 1);
    //         $htmlEmail = base64_decode($template[0]['html']);

    //         $parametrosConteudo = array(
    //             'RtituloEmailR' => 'Olá, <b>'.$_POST['email'].'</b>',
    //             'RcorpoEmailR'  => 'Obrigado por efetuar seu cadastro no Portal WEB Rensoftware.<br>
    //                                               Para sua segurança, <b>cadastre sua senha clicando no link abaixo:</b><br><br>
    //                                               <a href="'.$enderecoServidor.'/redefinirSenha/novo/novaSenha/1/token/'.$token.'">Alterar senha</a>'
    //         );

    //         $conteudo = str_replace(array_keys($parametrosConteudo), array_values($parametrosConteudo), $htmlEmail);

    //         $this->contato = new emailHelper();
    //         $this->contato->setDestinatarios($_POST['email'])
    //             ->setUsuarioEnvio('info@rensoftware.com.br')
    //             ->setSenha('inf1057')
    //             ->setNomeDestinatario($_POST['email'])
    //             ->setNomeRemetente('Portal Rensoftware')
    //             ->setRemetente('info@rensoftware.com.br')
    //             ->setAssunto('Bem vindo ao Portal Rensoftware')
    //             ->setMensagem($conteudo)
    //             ->enviar();

    //         $result = array(
    //             "tipo"             => 1,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "Cadastro Efetuado com Sucesso!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "success",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 3000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //     }
    // }

    // public function editar()
    // {
    //     $contabilidade = new contabilidadeModel();
    //     $listaContabilidade = $contabilidade->consultaContabilidadeAll(null, null, null, null, "contabilidade.token = '{$this->descriptografaParametro($this->GetParam('key'))}' ", null, null, null);
    //     $dados['listaContabilidadeAlt'] = $listaContabilidade;

    //     $estado = new estadoModel();
    //     $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
    //     $dados['listaEstado'] = $listaEstado;

    //     $appContabil = new aplicativoContabilidadeModel();
    //     $listaAppContabil = $appContabil->consultaAplicativoContabilidade(null, null, null, null, 'status = 1', null, null, null);
    //     $dados['appContabil'] = $listaAppContabil;

    //     $this->view('contabilidadeAlt', $dados);
    // }

    public function alterar()
    {
        $this->VerificaAcao(3);

        if ($_POST["nome"] == "")
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo Nome!",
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

        if ($_POST["razao"] == "")
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo Razão Social!",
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

        if ($_POST["endereco"] == "")
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo Endereço!",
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

        if ($_POST["bairro"] == "")
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo Bairro!",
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

        if ($_POST["cep"] == "")
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo CEP!",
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

        if ($_POST["estado"] == -1)
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Selecione o Estado!",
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

        if ($_POST["cidade"] == -1)
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Selecione a Cidade!",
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

        if ($_POST["celular"] == "")
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo Celular!",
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
            $mill = "0000-00-00 00:00:01";

            if (!empty($_POST["dataAbertura"]))
            {
                if ($_POST["dataAbertura"] == "00/00/0000")
                {
                    $dataAbertura = $mill;
                }
                else
                {
                    $dataAbertura = $this->converteData->ConvDateTime($this->converteData->addTime($_POST["dataAbertura"]));
                }
            }
            else
            {
                $dataAbertura = $mill;
            }

            if (!empty($_POST["nascimentoContato"]))
            {
                if ($_POST["nascimentoContato"] == "00/00/0000")
                {
                    $nascimentoContato = $mill;
                }
                else
                {
                    $nascimentoContato = $this->converteData->ConvDateTime($this->converteData->addTime($_POST["nascimentoContato"]));
                }
            }
            else
            {
                $nascimentoContato = $mill;
            }

            if (!empty($_POST["nascimentoResponsavel"]))
            {
                if ($_POST["nascimentoResponsavel"] == "00/00/0000")
                {
                    $nascimentoResponsavel = $mill;
                }
                else
                {
                    $nascimentoResponsavel = $this->converteData->ConvDateTime($this->converteData->addTime($_POST["nascimentoResponsavel"]));
                }
            }
            else
            {
                $nascimentoResponsavel = $mill;
            }

            $contailidade = new contabilidadeModel();
            $contailidade->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "nome" => $_POST["nome"],
                    "razao" => $_POST["razao"],
                    "endereco" => $_POST["endereco"],
                    "bairro" => $_POST["bairro"],
                    "cep" => $_POST["cep"],
                    "codCidade" => $_POST["cidade"],
                    "fone" => $_POST["telefone"],
                    "celular" => $_POST["celular"],
                    "status" => $_POST["status"],
                    "codigoSistemaContabil" => $_POST["sistemaContabil"],
                    "ins_estadual" => $_POST["ie"],
                    "ins_municipal" => $_POST["im"],
                    "data_abertura_empresa" => $dataAbertura,
                    "contato" => $_POST["contato"],
                    "contato_nome" => $_POST["contato"],
                    "contato_email" => $_POST["emailContato"],
                    "contato_celular" => $_POST["celularContato"],
                    "contato_data_nascimento" => $nascimentoContato,
                    "responsavel_nome" => $_POST["nomeRespon"],
                    "responsavel_rg" => $_POST["rgRespon"],
                    "responsavel_cpf" => $_POST["cpfRespon"],
                    "responsavel_crc" => $_POST["crcRespon"],
                    "responsavel_data_nascimento" => $nascimentoResponsavel,
                    "responsavel_email" => $_POST["emailRespon"],
                    "responsavel_celular" => $_POST["celularResponsavel"],
                    "site" => $_POST["site"],
                    "observacao" => $_POST["observacao"],
                    "status" => $_POST["status"]
                ),
                "codigo = {$this->descriptografaParametro($this->GetParam('cod'))}"
            );

            /* Se Usuario estiver permissão para alterar Tipo Peseeo CNPJ/CPF EMAIL */
            if ($this->VerificaAction(30) == true)
            {
                if ($_POST["tipoPessoa"] == "")
                {
                    $result = array(
                        "tipo" => 2,
                        "modal" => true,
                        "titulo" => "Alerta",
                        "descricao" => "Selecione o Tipo de Pessoa!",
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

                if ($_POST["cpfCnpj"] == "")
                {
                    $result = array(
                        "tipo" => 2,
                        "modal" => true,
                        "titulo" => "Alerta",
                        "descricao" => "Preencha o campo CNPJ/CPF!",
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

                $validaCnpjCpf = new validaCnpjCpfHelper($_POST["cpfCnpj"]);

                if ($validaCnpjCpf->valida() == false)
                {
                    $result = array(
                        "tipo" => 2,
                        "modal" => true,
                        "titulo" => "Alerta",
                        "descricao" => "CNPJ/CPF inválido!",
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

                if ($_POST["email"] == "")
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
                else
                {
                    $contabilidade = new contabilidadeModel();

                    $verMyCnpjCpf = $contabilidade->consultaContabilidadeTabela(null, array("cnpjCpf" => ""), null, null, 'cnpjCpf=' . '"' . $_POST['cpfCnpj'] . '"', "AND codigo = {$this->descriptografaParametro($this->GetParam('cod'))}", null, null);

                    //** Verifica se o CNPJ/CPF informado é o mesmo da contabilidade solicitada */
                    if (count($verMyCnpjCpf) <= 0)
                    {
                        $verCnpjCpf = $contabilidade->consultaContabilidadeTabela(null, array("cnpjCpf" => ""), null, null, 'cnpjCpf=' . '"' . $_POST['cpfCnpj'] . '"', null, null, null);

                        //** Verifica se o CNPJ/CPF informado já esta vinculado a outra contabilidade */
                        if (count($verCnpjCpf) > 0)
                        {
                            $result = array(
                                "tipo" => 2,
                                "modal" => true,
                                "titulo" => "Alerta",
                                "descricao" => "CNPJ/CPF já exite no sistema!",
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
                            $novoCnpjCpf = array("data_alt" => $this->DataHora(), "cnpjCpf" => $_POST['cpfCnpj']);
                        }
                    }
                    else
                    {
                        $novoCnpjCpf = array("data_alt" => $this->DataHora(), "cnpjCpf" => $_POST['cpfCnpj']);
                    }

                    $verMyEmail = $contabilidade->consultaContabilidadeTabela(null, array("email" => ""), null, null, 'email=' . '"' . $_POST['email'] . '"', "AND codigo = {$this->descriptografaParametro($this->GetParam('cod'))}", null, null);

                    //** Verifica se o EMAIL informado é o mesmo da contabilidade solicitada */
                    if (count($verMyEmail) <= 0)
                    {
                        $verEmail = $contabilidade->consultaContabilidadeTabela(null, array("email" => ""), null, null, 'email=' . '"' . $_POST['email'] . '"', null, null, null);

                        //** Verifica se o EMAIL informado já esta vinculado a outra contabilidade */
                        if (count($verEmail) > 0)
                        {
                            $result = array(
                                "tipo" => 2,
                                "modal" => true,
                                "titulo" => "Alerta",
                                "descricao" => "E-mail já exite no sistema!",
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
                            $novoEmail = array("data_alt" => $this->DataHora(), "email" => $_POST['email']);
                        }
                    }
                    else
                    {
                        $novoEmail = array("data_alt" => $this->DataHora(), "email" => $_POST['email']);
                    }

                    $contabilidade->update(
                        null,
                        array_merge($novoCnpjCpf, $novoEmail),
                        "codigo = {$this->descriptografaParametro($this->GetParam('cod'))}"
                    );

                    $logs = new logsAplicacaoHelper();
                    $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU CNPJ/CPF/EMAIL DA CONTABILIDADE: ' . $this->descriptografaParametro($this->GetParam('cod')));
                }
            }

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU CONTABILIDADE: ' . $this->descriptografaParametro($this->GetParam('cod')));

            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Alteração Efetuado com Sucesso!",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => null
            );

            echo(json_encode($result));
        }
    }

    // public function excluir()
    // {
    //     $this->VerificaAcao(4);

    //     $cliente = new clienteModel();
    //     $listaCliente = $cliente->consultaCliente(null, array("codigo" => ""), null, null, "cliente.contabilidade_codigo = {$this->descriptografaParametro($this->GetParam('cod'))}", null, null, null);

    //     if (count($listaCliente) > 0) {
    //         $result = array(
    //             "tipo"             => 2,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "Contabilidade não pode se excluída! exite vinculo com cliente!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "error",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 5000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //         exit;
    //     } else {
    //         $contabilidade = new contabilidadeModel();
    //         $contabilidade->update(
    //             null,
    //             array(
    //                 "data_alt" => $this->DataHora(),
    //                 "status"   => 3, //* Status de exclusão *//
    //             ),
    //             "codigo = {$this->descriptografaParametro($this->GetParam('cod'))}"
    //         );

    //         $logs = new logsAplicacaoHelper();
    //         $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'EXCLUSÃO', $acao = 'EXCLUIL CONTABILIDADE: '.$this->descriptografaParametro($this->GetParam('cod')));

    //         $result = array(
    //             "tipo"             => 1,
    //             "modal"            => true,
    //             "titulo"           => "Alerta",
    //             "descricao"        => "Exclusão Efetuado com Sucesso!",
    //             "desktop"          => false,
    //             "tipoMsg"          => "success",
    //             "ocultarAuto"      => true,
    //             "tempoDuracao"     => 3000,
    //             "redirecionamento" => null,
    //             "btnClose"         => null
    //         );

    //         echo(json_encode($result));
    //     }
    // }

    // public function vincularContCli()
    // {
    //     $this->VerificaAcao(1);

    //     $contabilidade = new contabilidadeModel();
    //     $listaContabilidade = $contabilidade->consultaContabilidadeTabela(null, array("codigo" => "", "nome" => ""), null, null, "codigo = {$this->descriptografaParametro($this->GetParam('key'))}", null, null, null);
    //     $dados['listaContabilidade'] = $listaContabilidade;

    //     $cliente = new clienteModel();
    //     $listaClienteContabilidade = $cliente->consultaClientedadeAll(null, null, null, null, "contabilidade_codigo = {$this->descriptografaParametro($this->GetParam('key'))}", null, null, null);
    //     $dados['listaClienteContabilidade'] = $listaClienteContabilidade;


    //     $this->View('dataVinculoContCli', $dados);
    // }

    public function consultaClienteContabilidade()
    {

        //* Acesso a contabilidade somente para os tipos REVENDA e CLIENTE */
        if ($_SESSION['dataEntidade'][0]['tipo_entidade'] == 1 || $_SESSION['dataEntidade'][0]['tipo_entidade'] == 2)
        {
            if ($_POST["filtro"])
            {
                $whereF = "(cliente.nome LIKE '%" . addslashes($_POST["filtro"]) . "%' OR cliente.cnpjCpf LIKE '%" . addslashes($_POST["filtro"]) . "%' OR cliente.email LIKE '%" . addslashes($_POST["filtro"]) . "%')";
                $andF = " AND cliente.ativo != 0";
                $limitF = 100;

                $cliente = new clienteModel();
                $contabilidade = new contabilidadeModel();

                if ($_SESSION['dataEntidade'][0]['tipo_entidade'] == 1)
                {
                    $andReve = null;

                    if ($_SESSION['dataEntidade'][0]['codigoEntidade'] != 1)
                    {
                        $andReve = " AND representante_codigo = {$_SESSION['dataEntidade'][0]['codigoEntidade']}";
                    }

                    $listaClienteContabilidade = $cliente->consultaCliente(
                        null,
                        array(
                            "cliente.codigo" => "",
                            "cliente.nome" => "",
                            "cliente.cnpjCpf" => "",
                            "cliente.email" => "",
                            "CAST(cliente.ativo AS unsigned int) as ativo" => "",
                            "contabilidade.codigo AS codigoContabilidade" => "",
                            "contabilidade.nome AS nomeContabilidade" => "",
                            "contabilidade.cnpjCpf AS cnpjCpfCont" => "",
                            "contabilidade.email AS emailCont" => "",
                            "cidade.nome AS nomeCidade" => "",
                            "uf.sigla    AS siglaUf" => ""
                        ),
                        null,
                        "LEFT JOIN contabilidade ON contabilidade.codigo = cliente.contabilidade_codigo
                        INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
                        INNER JOIN uf     ON uf.codigo     = cidade.codigo_uf",
                        $whereF,
                        $andF . $andReve,
                        null,
                        $limitF
                    );
                }
                elseif ($_SESSION['dataEntidade'][0]['tipo_entidade'] == 2)
                {
                    $listaClienteContabilidade = $cliente->consultaCliente(
                        null,
                        array(
                            "cliente.codigo" => "",
                            "cliente.nome" => "",
                            "cliente.cnpjCpf" => "",
                            "cliente.email" => "",
                            "cliente.ativo" => "",
                            "contabilidade.codigo AS codigoContabilidade" => "",
                            "contabilidade.nome AS nomeContabilidade" => "",
                            "contabilidade.cnpjCpf AS cnpjCpfCont" => "",
                            "contabilidade.email AS emailCont" => "",
                            "cidade.nome AS nomeCidade" => "",
                            "uf.sigla    AS siglaUf" => ""
                        ),
                        null,
                        "LEFT JOIN contabilidade ON contabilidade.codigo = cliente.contabilidade_codigo
                        INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
                        INNER JOIN uf     ON uf.codigo     = cidade.codigo_uf",
                        $whereF,
                        $andF . " AND codigo = {$_SESSION['dataEntidade'][0]['codigoEntidade']}",
                        null,
                        $limitF
                    );
                }

                foreach ($listaClienteContabilidade as $valor)
                {
                    $listaCidadeUfCont = $contabilidade->consultaContabilidadeTabela(
                        null,
                        array(
                            "cidade.nome AS cidadeCont" => "",
                            "uf.sigla    AS ufCont" => ""
                        ),
                        null,
                        "INNER JOIN cidade ON cidade.codigo = contabilidade.codCidade
                         INNER JOIN uf     ON uf.codigo     = cidade.codigo_uf",
                        "contabilidade.codigo = {$valor['codigoContabilidade']}",
                        null,
                        null,
                        null
                    );


                    $arrayCli[] = array(
                        "ativo" => $valor['ativo'],
                        "cnpjCpf" => $valor['cnpjCpf'],
                        "codigo" => $valor['codigo'],
                        "codigoContabilidade" => $valor['codigoContabilidade'],
                        "email" => $valor['email'],
                        "nome" => $valor['nome'],
                        "nomeCidade" => $valor['nomeCidade'],
                        "nomeContabilidade" => $valor['nomeContabilidade'],
                        "cnpjCpfCont" => $valor['cnpjCpfCont'],
                        "emailCont" => $valor['emailCont'],
                        "siglaUf" => $valor['siglaUf'],
                        "cidadeCont" => $listaCidadeUfCont[0]['cidadeCont'],
                        "ufCont" => $listaCidadeUfCont[0]['ufCont']
                    );
                }


                $resR = $arrayCli;
            }
            else
            {
                $resR = null;
            }
        }
        else
        {
            $resR = null;
        }

        echo json_encode($resR, true);
    }

    public function graverVinculoClicont()
    {
        $this->VerificaAcao(2);


        if (!isset($_POST['vinculoContCli']))
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Nenhuma alteração foi efetuada!",
                "desktop" => false,
                "tipoMsg" => null,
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
            $cliente = new clienteModel();
            $logs = new logsAplicacaoHelper();

            foreach ($_POST['vinculoContCli'] as $keyCliente => $valor)
            {
                if ($valor == 1)
                {
                    $codigoContabilidade = $this->descriptografaParametro($this->GetParam('key'));
                }
                else
                {
                    $codigoContabilidade = 0;
                }

                $cliente->update(
                    null,
                    array(
                        "data_atualizacao" => $this->DataHora(),
                        "contabilidade_codigo" => $codigoContabilidade
                    ),
                    "cliente.codigo = {$keyCliente}"
                );

                $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = "ALTEROU VINCULO DE CONTABILIDADE DO CLIENTE: {$keyCliente} PARA CONTABILIDADE: {$this->descriptografaParametro($this->GetParam('key'))}");
            }

            $result = array(
                "tipo" => 1,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Alteração Efetuado com Sucesso!",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => true,
                "tempoDuracao" => 5000,
                "redirecionamento" => null,
                "btnClose" => null,
                "irPara" => "/contabilidade/vincularContCli/" . date('Y') . "/57/key/" . $this->GetParam('key') . ""
            );

            $this->setAlertMsg($result);

            echo(json_encode($result));
        }
    }

    public function consultaRevendaContabilidade()
    {

        //* Acesso a contabilidade somente para os tipos REVENDA e CLIENTE */
        if ($_SESSION['dataEntidade'][0]['tipo_entidade'] == 1 || $_SESSION['dataEntidade'][0]['tipo_entidade'] == 2)
        {
            if ($_POST["filtro"])
            {
                $whereF = "unidade.nome LIKE '%" . addslashes($_POST["filtro"]) . "%' OR unidade.cnpjCpf LIKE '%" . addslashes($_POST["filtro"]) . "%' OR unidade.email LIKE '%" . addslashes($_POST["filtro"]) . "%'";
                $andF = " AND unidade.status != 0";
                $limitF = 100;

                $unidade = new unidadeModel();

                if ($_SESSION['dataEntidade'][0]['tipo_entidade'] == 1)
                {
                    $listaRevendaContabilidade = $unidade->consultaUnidade(
                        null,
                        array(
                            "unidade.codigo" => "",
                            "unidade.nome" => "",
                            "unidade.cnpjCpf" => "",
                            "unidade.email" => "",
                            "unidade.status" => "",
                            "cidade.nome AS nomeCidade" => "",
                            "uf.sigla    AS siglaUf" => ""
                        ),
                        null,
                        "INNER JOIN cidade ON cidade.codigo = unidade.codCidade
                         INNER JOIN uf     ON uf.codigo     = cidade.codigo_uf",
                        $whereF,
                        $andF,
                        null,
                        $limitF
                    );
                }

                $resR = $listaRevendaContabilidade;
            }
            else
            {
                $resR = null;
            }
        }
        else
        {
            $resR = null;
        }

        echo json_encode($resR, true);
    }
}