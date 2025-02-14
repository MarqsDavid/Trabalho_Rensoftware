<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class gerenciarContatoGeral extends Controller
{

    public function index_Action()
    {
        $this->VerificaAcao(1);

        $tipoContato = $this->GetParam('tipo');

        if (!$tipoContato)
        {
            foreach ($_SESSION['dataPermissoes'] as $codigoPaginaC)
            {
                if ($codigoPaginaC['codigo'] == 41 || $codigoPaginaC['codigo'] == 42 || $codigoPaginaC['codigo'] == 43 || $codigoPaginaC['codigo'] == 44 || $codigoPaginaC['codigo'] == 45)
                {
                    if ($codigoPaginaC['codigo'] == 43)
                    {
                        $codigoPaginaC['codigo'] = 1;
                    }
                    if ($codigoPaginaC['codigo'] == 42)
                    {
                        $codigoPaginaC['codigo'] = 2;

                    }
                    if ($codigoPaginaC['codigo'] == 41)
                    {
                        $codigoPaginaC['codigo'] = 3;

                    }
                    if ($codigoPaginaC['codigo'] == 45)
                    {
                        $codigoPaginaC['codigo'] = 4;

                    }
                    if ($codigoPaginaC['codigo'] == 44)
                    {
                        $codigoPaginaC['codigo'] = 5;
                    }

                    $listaPermissao[] = $codigoPaginaC['codigo'];
                }
            }

            if (count($listaPermissao) <= 0)
            {
                header("Location: /principal/index/" . date('Y') . "/1/ac/3/msg/Acesso negado!/submsg/você não tem permissão para acessar a página/status/0");
            }
            else
            {
                header("Location: /gerenciarContatoGeral/index/" . date('Y') . "/33/tipo/" . $listaPermissao[0] . "/tipP/" . $listaPermissao[0] . "");
            }
        }

        $filtroContato = $this->getQueryStrinParametro($_SERVER[REQUEST_URI])['filtroContato'];
        $whereF = null;
        $andF = null;
        $limitF = 11;

        if ($filtroContato)
        {
            if ($filtroContato["nome"])
            {
                $whereF = " AND  contato.nome LIKE '%" . addslashes($filtroContato["nome"]) . "%'";
            }

            else if ($filtroContato["email"])
            {
                $whereF = " AND  contato.email LIKE '%" . addslashes($filtroContato["email"]) . "%'";
            }


            if ($tipoContato == 2)
            {
                if ($filtroContato["estado"] != -1)
                {
                    $whereF .= " AND uf.codigo = {$filtroContato["estado"]}";

                    if ($filtroContato["cidade"] != -1)
                    {
                        $whereF .= " AND contato.codigo_cidade = {$filtroContato["cidade"]}";
                    }

                    if ($filtroContato["status"] != -0)
                    {
                        $whereF .= " AND contato.status = {$filtroContato["status"]}";
                    }
                    else
                    {
                        $whereF . " AND contato.status = 1";
                    }

                }

                if ($filtroContato["status"] != -0)
                {
                    $whereF .= " AND statusAtendimentoRevenda.codigo = {$filtroContato["status"]}";

                    if ($filtroContato["estado"])
                    {
                        if ($filtroContato["estado"] != -1)
                        {
                            $whereF .= " AND uf.codigo = {$filtroContato["estado"]}";
                        }
                    }
                    if ($filtroContato["cidade"])
                    {
                        if ($filtroContato["cidade"] != -1)
                        {
                            $whereF .= " AND contato.codigo_cidade = {$filtroContato["cidade"]}";
                        }
                    }
                }
            }

            if ($filtroContato["statusVisivel"] != -1)
            {
                $whereF .= " AND contato.status = {$filtroContato["statusVisivel"]}";
            }
        }

        if ($tipoContato == 2)
        {

            $colunas = array(
                "contato.codigo" => "",
                "contato.data_cad" => "",
                "contato.nome" => "",
                "contato.email" => "",
                "contato.aplicativo" => "",
                "contato.tipo_contato" => "",
                "contato.dados" => "",
                "contato.token" => "",
                "contato.status" => "",
                "statusAtendimentoRevenda.descricao AS descricaoSAR" => "",
                "statusAtendimentoRevenda.cor AS corSAR" => "",
                "cidade.nome AS nomeCidade" => "",
                "uf.sigla AS nomeUf" => ""
            );

            $inner = "

        LEFT  JOIN cidade   ON cidade.codigo  = contato.codigo_cidade
        LEFT  JOIN uf       ON uf.codigo      = contato.codigo_estado
        LEFT  JOIN relStatusContatoRepresentante   ON relStatusContatoRepresentante.tokenContato = contato.token
        LEFT  JOIN statusAtendimentoRevenda   ON statusAtendimentoRevenda.codigo = relStatusContatoRepresentante.codigoStatusAtendimento";


        }
        else
        {

            $colunas = array(
                "contato.codigo" => "",
                "contato.data_cad" => "",
                "contato.nome" => "",
                "contato.email" => "",
                "contato.aplicativo" => "",
                "contato.tipo_contato" => "",
                "contato.dados" => "",
                "contato.token" => "",
                "contato.status" => ""

            );

            $inner = null;
        }

        $db = new Model();

        $dadosQueryC = $db->ReadPaginate(
            null,

            $colunas,

            "contato",

            $inner,

            "contato.tipo_contato = {$tipoContato} AND contato.status != 0" . $whereF,

            "group by token",

            "contato.data_cad DESC",

            $limitF
        );


        $dados['listaContato'] = $dadosQueryC;

        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        $dados['listaEstado'] = $listaEstado;

        $statusRepre = new Model();
        $dadosQueryTS = $statusRepre->read(null, null, "statusAtendimentoRevenda", null, "statusAtendimentoRevenda.status = 1", null, null, null);
        $dados['listaStatusRepre'] = $dadosQueryTS;

        $this->view('gerenciarContatoGeral', $dados);
    }

    public function atividadeContato()
    {
        $this->VerificaAcao(1);

        $tipo = $this->GetParam('tip');
        $email = base64_decode($this->GetParam('key'));
        $token = $this->GetParam('token');

        $db = new contatoModel();
        $db->update(null, array(
            "data_alt" => $this->DataHora(),
            "status" => 2,
        ),
            'contato.token = ' . ' "' . $token . '" ' . ' AND contato.tipo_contato =' . $tipo);


        $contato = new contatoModel();
        $listaContato = $contato->consultaContato(null, null, null, null, 'contato.token = ' . ' "' . $token . '" ', ' AND atividadeContato.status = 1 AND contato.tipo_contato =' . $tipo, 'dataCadAtividade DESC', null);
        //$listaContato = $contato->consultaContato( null, null, null, null, 'contato.email = '.' "'.$email.'" ', ' AND atividadeContato.status = 1 AND contato.tipo_contato ='.$tipo, 'dataCadAtividade DESC', null );
        $dados['listaContato'] = $this->queryUnique($listaContato, 'codigoAtividade');

        $listaContatoFicha = $contato->consultaContatoFicha2(null, null, null, null, 'contato.token = ' . ' "' . $token . '" ', ' AND atividadeContato.status = 1 AND contato.tipo_contato =' . $tipo, 'dataCadAtividade DESC', null);
        $dados['listaContatoFicha'] = $listaContatoFicha;

        $status = new statusContatoRevendaModel();
        $dados['listaStatus'] = $status->consultaStatus(null, null, null, null, 'status = 1', null, null, null);

        $this->view('atividadeContatoGeral', $dados);
    }

    public function novaAtividadeContato()
    {
        $this->VerificaAcao(2);
        header("Content-Type: text/html; charset=UTF-8", true);
        $mensagem = strip_tags($_POST['novaAtividade']['mensagem']);

        if ($_POST['novaAtividade'])
        {
            $data = array(
                array(
                    "nome" => $_SESSION['dataEntidade'][0]['nome'],
                    "email" => $this->auth->userData('email'),
                    "assunto" => $_POST['novaAtividade']['titulo'],
                    "mensagem" => $mensagem,
                    "cidade" => $_SESSION['dataEntidade'][0]['nomeCidadeFuncionario'],
                    "estado" => $_SESSION['dataEntidade'][0]['siglaEstatoFuncionario']
                )
            );


            $dados = json_encode($data, JSON_UNESCAPED_UNICODE);

            $db = new contatoModel();
            $contato = $db->consultaContatoAll(null, null, null, null, 'contato.token = ' . ' "' . $_POST['novaAtividade']['token'] . '" ', null, null, null);
            $db->insert(null,
                array(
                    "data_cad" => $this->DataHora(),
                    "nome" => $contato[0]['nome'],
                    "email" => $_POST['novaAtividade']['emailDestinatatio'],
                    "aplicativo" => "Portal Rensoftware",
                    "token_app" => "A4fol741q9u8g5l6nxl65",
                    "tipo_contato" => $_POST['novaAtividade']['tipo'],
                    "dados" => $dados,
                    "token" => $_POST['novaAtividade']['token'],
                    "status" => 1
                )
            );


            $codigoContato = $db->read(null, array('MAX(codigo)' => ''), 'contato', null, null, null, null, null);


            $db = new atividadeContatoModel();
            $db->insert(null,
                array(
                    "data_cad" => $this->DataHora(),
                    "codigo_contato" => $codigoContato[0]['MAX(codigo)'],
                    "tipo_atividade" => $_POST['novaAtividade']['tipo'],
                    "email" => strtolower($_POST['novaAtividade']['emailDestinatatio']),
                    "email_mod" => "",
                    "dados_mod" => "",
                    "titulo" => $_POST['novaAtividade']['titulo'],
                    "descricao" => $mensagem,
                    "codigo_status" => 19,
                    "status_visivil" => 0,
                    "status" => 1,
                    "token_contato" => $_POST['novaAtividade']['token']
                )
            );


            if ($_POST['novaAtividade']['enviarEmail'] == 1)
            {
                $listaE = $_POST['novaAtividade']['emailCC'] . ',' . $_POST['novaAtividade']['emailDestinatatio'];
                $emailCC = explode(',', $listaE);
            }
            else
            {
                $listaE = $_POST['novaAtividade']['emailCC'];
                $emailCC = explode(',', $listaE);
            }
            $notificacao = new notificacaoHelper();
            $notificacao->enviar(
                7,
                "{$_POST['novaAtividade']['titulo']}",
                "{$_POST['novaAtividade']['titulo']}",
                "{$mensagem}",
                null,
                array(""),
                null,
                null,
                null
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs("{$this->auth->userData('email')}", $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVA ATIVIDADE');
            $referer = getallheaders()['Referer'];
            header("Location: {$referer}/ac/2/msg/Atividade cadastrada com sucesso!/status/1");

        }
        else
        {
            $referer = getallheaders()['Referer'];
            header("Location: {$referer}/ac/2/msg/Preencha todos os campos!/status/0");
        }
    }

    public function marcarLido()
    {
        $this->VerificaAcao(2);
        $db = new atividadeContatoModel();
        $db->update(null, array(
            "data_alt" => $this->DataHora(),
            "codigo_status" => 17,
            "status_visivil" => 1,
            "status" => 1
        ),
            'atividadeContato.codigo = ' . $this->GetParam('codAtividade'));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs("{$this->auth->userData('email')}", $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DA ATIVIDADE PARA LIDO, CÓDIGO = ' . $this->GetParam('codAtividade') . '');

        $referer = getallheaders()['Referer'];
        header("Location: {$referer}/ac/2/msg/Atividade foi marcada como lida!/status/1");
    }

    public function responder()
    {
        $this->VerificaAcao(2);
        header("Content-Type: text/html; charset=UTF-8", true);

        if ($_POST['atividade'])
        {
            $db = new atividadeContatoModel();
            $db->update(null, array(
                "data_alt" => $this->DataHora(),
                "codigo_status" => 17,
                "status_visivil" => 1
            ),
                "codigo = {$_POST['atividade']['codigoAtividade']}");

            $dataMod = array(
                array(
                    "nome" => $_SESSION['dataEntidade'][0]['nome'],
                    "email" => $this->auth->userData('email'),
                    "cidade" => $_SESSION['dataEntidade'][0]['nomeCidadeFuncionario'],
                    "estado" => $_SESSION['dataEntidade'][0]['siglaEstatoFuncionario']
                )
            );

            $db->insert(null,
                array(
                    "data_cad" => $this->DataHora(),
                    "codigo_contato" => $_POST['atividade']['codigoContato'],
                    "tipo_atividade" => $this->GetParam('tipoAtividade'),
                    "email" => $_POST['atividade']['emailEmitente'],
                    "email_mod" => $this->auth->userData('email'),
                    "dados_mod" => json_encode($dataMod, JSON_UNESCAPED_UNICODE),
                    "titulo" => "",
                    "descricao" => $_POST['atividade']['mensagem'],
                    "codigo_status" => 18,
                    "status_visivil" => 1,
                    "status" => 1,
                    "token_contato" => $_POST['atividade']['tokenContato']
                )
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs("{$this->auth->userData('email')}", $tipoAcao = 'CADASTRO', $acao = 'INSERIU NOVA ATIVIDADE PARA O TIPO DE CONTATO = ' . $_POST['atividade']['codigoContato'] . ' ');

            $notificacao = new notificacaoHelper();
            $notificacao->enviar(
                7,
                "Contato Rensoftware",
                "Contato Rensoftware",
                "{$_POST['atividade']['mensagem']}",
                null,
                array("{$_POST['atividade']['emailEmitente']}"),
                null,
                null,
                null
            );

            $referer = getallheaders()['Referer'];
            header("Location: {$referer}/ac/2/msg/Atividade gravada com sucesso!/status/1");
        }
    }

    public function excluirContato()
    {
        $this->VerificaAcao(4);
        $keyContato = $this->getParam('keyContato');
        $db = new contatoModel();
        $db->update(null,
            array(
                "data_alt" => $this->DataHora(),
                "status" => 0,
            ),
            'contato.codigo = ' . $keyContato
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs("{$this->auth->userData('email')}", $tipoAcao = 'EXCLUSÃO', $acao = 'EXCLUIU CONTATO CÓDIGO = ' . $keyContato . '');

        $result = array(
            "tipo" => 2,
            "modal" => false,
            "titulo" => "Alerta",
            "descricao" => "Exclusão efeturada com sucesso!",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => "",
            "btnClose" => true,
            "irPara" => null
        );

        $this->setAlertMsg($result);

        $referer = getallheaders()['Referer'];
        header("Location: {$referer}");
    }

    public function excluirAtividade()
    {
        $this->VerificaAcao(4);

        $db = new atividadeContatoModel();
        $db->update(null, array(
            "data_alt" => $this->DataHora(),
            "status" => 0,
        ),
            'atividadeContato.codigo = ' . $this->GetParam('codAtividade'));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs("{$this->auth->userData('email')}", $tipoAcao = 'EXCLUSÃO', $acao = 'EXCLUIU ATIVIDADE CÓDIGO = ' . $this->GetParam('codAtividade') . '');

        $referer = getallheaders()['Referer'];
        header("Location: {$referer}/ac/2/msg/Atividade excluída com sucesso!/status/1");
    }

    public function atualizaStatusAtendimentoRevenda()
    {
        $rel = new relStatusContatoRepresentanteModel();
        //verificar se ja existe algum status cadastrado para este contato
        $verifica = $rel->consultaRelStatus(null, null, null, null, 'tokenContato = "' . $this->getParam('token') . '"', null, null, null);

        if (count($verifica) > 0)
        {
            $rel->update(null, array('codigoStatusAtendimento' => $_POST['statusAtendimentoRevenda']), 'tokenContato = "' . $this->getParam('token') . '"');
        }
        else
        {
            $rel->insert(null, array('tokenContato' => $this->getParam('token'),
                'codigoStatusAtendimento' => $_POST['statusAtendimentoRevenda']
            ));
        }

        $statusAR = new Model();
        $statusAtendimento = $statusAR->read(null, null, 'statusAtendimentoRevenda', null, 'codigo = ' . $_POST['statusAtendimentoRevenda'], null, null, null);

        $statusA = '<span class="label label-default" style="background-Color:' . $statusAtendimento[0]["cor"] . '">' . $statusAtendimento[0]["descricao"] . '</span>';


        $db = new atividadeContatoModel();
        $dataMod = array(
            array(
                "nome" => $_SESSION['dataEntidade'][0]['nome'],
                "email" => $this->auth->userData('email'),
                "cidade" => $_SESSION['dataEntidade'][0]['nomeCidadeFuncionario'],
                "estado" => $_SESSION['dataEntidade'][0]['siglaEstatoFuncionario']
            )
        );

        $db->insert(null,
            array(
                "data_cad" => $this->DataHora(),
                "codigo_contato" => $_POST['atividade']['codigoContato'],
                "tipo_atividade" => $this->GetParam('tipoAtividade'),
                "email" => $_POST['atividade']['emailEmitente'],
                "email_mod" => $this->auth->userData('email'),
                "dados_mod" => json_encode($dataMod, JSON_UNESCAPED_UNICODE),
                "titulo" => "Alterou Status do Atendimento",
                "descricao" => "Alterou status do atendimento para: {$statusA}",
                "codigo_status" => 16,
                "status_visivil" => 1,
                "status" => 1,
                "token_contato" => $_POST['atividade']['tokenContato']
            )
        );

        $referer = getallheaders()['Referer'];
        header("Location: {$referer}/ac/2/msg/Status atualizado com sucesso!/status/1");

    }

    public function atualizarCidadeEstado()
    {
        $db = new Model();

        $listaContato = $db->read(
            null,
            array(
                'codigo' => '',
                'dados' => ''
            ),
            'contato',
            null,
            'tipo_contato = 2',
            "and (dados NOT like '%\"estado\":\"TO\"%' OR dados NOT LIKE '%\"cidade\":\"araguaina\"%') and codigo_estado = 27 and codigo_cidade = 8",
            null,
            null
        );

        foreach ($listaContato as $valor)
        {
            $uf = json_decode($valor['dados'], true)[0]['estado'];
            $cidade = json_decode($valor['dados'], true)[0]['cidade'];

            $listaEC[$valor['codigo']] = $db->read(
                null,
                array(
                    'cidade.codigo as codigoCidade' => '',
                    'cidade.nome as nomeCidade' => '',
                    'uf.codigo as codigoUf' => '',
                    'uf.sigla as siglaUf' => '',
                ),
                'cidade',
                'inner join uf on uf.codigo = cidade.codigo_uf',
                'uf.sigla = "' . $uf . '"',
                'and cidade.nome = "' . $cidade . '"',
                null,
                null
            );

            $db->update(
                'contato',
                array(
                    'codigo_cidade' => $listaEC[$valor['codigo']][0]['codigoCidade'],
                    'codigo_estado' => $listaEC[$valor['codigo']][0]['codigoUf'],
                ),
                'codigo =' . $valor['codigo']
            );
        }

        print_r($listaEC);
    }
}