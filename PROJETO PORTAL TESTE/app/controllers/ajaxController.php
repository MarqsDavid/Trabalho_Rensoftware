<?php

// ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class ajax extends ControllerLogin
{
    public function prospect()
    {
        $nomeCliente = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);

        $db = new Model();
        $dadosQuery = $db->read(
            null,
            array(
                "prospect.nome_cliente" => "",
                "statusProspect.descricao AS descricaoStatus" => "",
                "statusProspect.cor AS corStatus" => "",
            ),
            "prospect",
            "INNER JOIN statusProspect ON statusProspect.codigo = prospect.codigo_status",
            'prospect.nome_cliente LIKE "%' . $nomeCliente["nome"] . '%"',
            "AND statusProspect.tipo_status = 1",
            null,
            100
        );

        foreach ($dadosQuery as $prospect)
        {
            $dados[] = array("nome" => $prospect['nome_cliente'], "descricaoStatus" => $prospect['descricaoStatus'], "corStatus" => $prospect['corStatus']);
        }

        echo json_encode($dados);
    }

    public function motivoFechamento()
    {
        $db = new Model();
        $dadosQuery = $db->read(
            null,
            array(
                "motivoFechamento.codigo" => "",
                "motivoFechamento.tipo_motivo" => "",
                "motivoFechamento.descricao" => "",
            ),
            "motivoFechamento",
            null,
            'tipo_motivo = "' . $this->getParam('status') . '"',
            null,
            null,
            null
        );

        echo json_encode($dadosQuery);
    }

    public function gerenciadorContatoPrincipal()
    {
        $tipoContato = $this->GetParam('tipo');
        $tipoBusca = $this->GetParam('tipoBusca');
        $tipoFiltro = $this->GetParam('tipFi');
        $wh = $this->GetParam('wh');
        $limit = $this->GetParam('limit');

        if ($limit == "null")
        {
            $limit = 100;
        }

        if ($wh != -1 && $tipoBusca == "buscar")
        {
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

                    "atividadeContato.status_visivil" => "",
                    "statusProspect.cor" => "",
                    "statusAtendimentoRevenda.descricao AS descricaoSAR" => "",
                    "statusAtendimentoRevenda.cor AS corSAR" => "",
                    "cidade.nome AS nomeCidade" => "",
                    "uf.sigla AS nomeUf" => "",

                );

                $inner = "INNER JOIN atividadeContato ON atividadeContato.token_contato = contato.token
                INNER JOIN statusProspect   ON statusProspect.codigo          = atividadeContato.codigo_status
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
                    "contato.status" => "",

                    "atividadeContato.status_visivil" => "",
                    "statusProspect.cor" => "",
                    "statusAtendimentoRevenda.descricao AS descricaoSAR" => "",
                    "statusAtendimentoRevenda.cor AS corSAR" => "",
                );

                $inner = "INNER JOIN atividadeContato ON atividadeContato.token_contato = contato.token
                INNER JOIN statusProspect   ON statusProspect.codigo          = atividadeContato.codigo_status
                LEFT  JOIN relStatusContatoRepresentante   ON relStatusContatoRepresentante.tokenContato = contato.token
                LEFT  JOIN statusAtendimentoRevenda   ON statusAtendimentoRevenda.codigo = relStatusContatoRepresentante.codigoStatusAtendimento";
            }

            if ($tipoContato == 2)
            {
                $conversao = new conversaoHelper();
                $arrayWh = explode(" ", $wh);

                foreach ($arrayWh as $valorWh)
                {
                    $resWh .= " AND contato.nome LIKE '%" . $valorWh . "%'";
                    $resWh1 .= " AND contato.email LIKE '%" . $valorWh . "%'";
                    $resWh2 .= " AND contato.telefone LIKE '%" . $valorWh . "%'";
                    $resWh3 .= " AND cidade.nome LIKE '%" . $valorWh . "%'";
                    $resWh4 .= " AND uf.sigla LIKE '%" . $valorWh . "%'";
                    $resWh5 .= " AND contato.data_cad LIKE '%" . $conversao->ConvDataAmericano($valorWh) . "%'";
                }

                $busca = 'contato.codigo > 0' . $resWh . ' or contato.codigo > 0' . $resWh1 . ' or contato.codigo > 0' . $resWh2 . ' or contato.codigo > 0' . $resWh3 . ' or contato.codigo > 0' . $resWh4 . ' or contato.codigo > 0' . $resWh5;

                $where = $busca;
                $and = " AND contato.tipo_contato = {$tipoContato} AND contato.status != 0 AND atividadeContato.status != 0";
            }
            else
            {
                $where = "contato.nome LIKE '%" . $wh . "%'";
                $and = " AND contato.tipo_contato = {$tipoContato} AND contato.status != 0 AND atividadeContato.status != 0";
            }

            //$limit = null;
        }
        elseif ($wh == -1 && $tipoBusca == "filtro")
        {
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

                    "atividadeContato.status_visivil" => "",
                    "statusProspect.cor" => "",
                    "statusAtendimentoRevenda.descricao AS descricaoSAR" => "",
                    "statusAtendimentoRevenda.cor AS corSAR" => "",
                    "cidade.nome AS nomeCidade" => "",
                    "uf.sigla AS nomeUf" => "",

                );

                $inner = "INNER JOIN atividadeContato ON atividadeContato.token_contato = contato.token
                INNER JOIN statusProspect   ON statusProspect.codigo          = atividadeContato.codigo_status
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
                    "contato.status" => "",

                    "atividadeContato.status_visivil" => "",
                    "statusProspect.cor" => "",
                    "statusAtendimentoRevenda.descricao AS descricaoSAR" => "",
                    "statusAtendimentoRevenda.cor AS corSAR" => "",
                );

                $inner = "INNER JOIN atividadeContato ON atividadeContato.token_contato = contato.token
                INNER JOIN statusProspect   ON statusProspect.codigo          = atividadeContato.codigo_status
                LEFT  JOIN relStatusContatoRepresentante   ON relStatusContatoRepresentante.tokenContato = contato.token
                LEFT  JOIN statusAtendimentoRevenda   ON statusAtendimentoRevenda.codigo = relStatusContatoRepresentante.codigoStatusAtendimento";
            }

            $where = "statusAtendimentoRevenda.codigo = {$tipoFiltro}";
            $and = "AND contato.tipo_contato = {$tipoContato} AND contato.status != 0 AND atividadeContato.status != 0";
            //$limit = null;
        }
        elseif ($tipoBusca == "filtroUf")
        {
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

                    "atividadeContato.status_visivil" => "",
                    "statusProspect.cor" => "",
                    "statusAtendimentoRevenda.descricao AS descricaoSAR" => "",
                    "statusAtendimentoRevenda.cor AS corSAR" => "",
                    "cidade.nome AS nomeCidade" => "",
                    "uf.sigla AS nomeUf" => "",

                );

                $inner = "INNER JOIN atividadeContato ON atividadeContato.token_contato = contato.token
                INNER JOIN statusProspect   ON statusProspect.codigo          = atividadeContato.codigo_status
                LEFT  JOIN cidade   ON cidade.codigo  = contato.codigo_cidade
                LEFT  JOIN uf       ON uf.codigo      = contato.codigo_estado
                LEFT  JOIN relStatusContatoRepresentante   ON relStatusContatoRepresentante.tokenContato = contato.token
                LEFT  JOIN statusAtendimentoRevenda   ON statusAtendimentoRevenda.codigo = relStatusContatoRepresentante.codigoStatusAtendimento";

                $where = "contato.tipo_contato = {$tipoContato} AND contato.codigo_estado = " . $tipoFiltro;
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
                    "contato.status" => "",

                    "atividadeContato.status_visivil" => "",
                    "statusProspect.cor" => "",
                    "statusAtendimentoRevenda.descricao AS descricaoSAR" => "",
                    "statusAtendimentoRevenda.cor AS corSAR" => "",
                );

                $inner = "INNER JOIN atividadeContato ON atividadeContato.token_contato = contato.token
                INNER JOIN statusProspect   ON statusProspect.codigo          = atividadeContato.codigo_status
                LEFT  JOIN relStatusContatoRepresentante   ON relStatusContatoRepresentante.tokenContato = contato.token
                LEFT  JOIN statusAtendimentoRevenda   ON statusAtendimentoRevenda.codigo = relStatusContatoRepresentante.codigoStatusAtendimento";

                $where = "statusAtendimentoRevenda.codigo = {$tipoFiltro}";
            }

            $and = " AND contato.tipo_contato = {$tipoContato} AND contato.status != 0 AND atividadeContato.status != 0";
            //$limit = null;
        }
        elseif ($tipoBusca == "filtroCidade")
        {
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

                    "atividadeContato.status_visivil" => "",
                    "statusProspect.cor" => "",
                    "statusAtendimentoRevenda.descricao AS descricaoSAR" => "",
                    "statusAtendimentoRevenda.cor AS corSAR" => "",
                    "cidade.nome AS nomeCidade" => "",
                    "uf.sigla AS nomeUf" => "",

                );

                $inner = "INNER JOIN atividadeContato ON atividadeContato.token_contato = contato.token
                INNER JOIN statusProspect   ON statusProspect.codigo          = atividadeContato.codigo_status
                LEFT  JOIN cidade   ON cidade.codigo  = contato.codigo_cidade
                LEFT  JOIN uf       ON uf.codigo      = contato.codigo_estado
                LEFT  JOIN relStatusContatoRepresentante   ON relStatusContatoRepresentante.tokenContato = contato.token
                LEFT  JOIN statusAtendimentoRevenda   ON statusAtendimentoRevenda.codigo = relStatusContatoRepresentante.codigoStatusAtendimento";

                $where = "contato.tipo_contato = {$tipoContato} AND contato.codigo_cidade = " . $tipoFiltro;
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
                    "contato.status" => "",

                    "atividadeContato.status_visivil" => "",
                    "statusProspect.cor" => "",
                    "statusAtendimentoRevenda.descricao AS descricaoSAR" => "",
                    "statusAtendimentoRevenda.cor AS corSAR" => "",
                );

                $inner = "INNER JOIN atividadeContato ON atividadeContato.token_contato = contato.token
                INNER JOIN statusProspect   ON statusProspect.codigo          = atividadeContato.codigo_status
                LEFT  JOIN relStatusContatoRepresentante   ON relStatusContatoRepresentante.tokenContato = contato.token
                LEFT  JOIN statusAtendimentoRevenda   ON statusAtendimentoRevenda.codigo = relStatusContatoRepresentante.codigoStatusAtendimento";

                $where = "statusAtendimentoRevenda.codigo = {$tipoFiltro}";
            }

            $and = " AND contato.tipo_contato = {$tipoContato} AND contato.status != 0 AND atividadeContato.status != 0";
            //$limit = null;
        }
        else
        {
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

                    "atividadeContato.status_visivil" => "",
                    "statusProspect.cor" => "",
                    "statusAtendimentoRevenda.descricao AS descricaoSAR" => "",
                    "statusAtendimentoRevenda.cor AS corSAR" => "",
                    "cidade.nome AS nomeCidade" => "",
                    "uf.sigla AS nomeUf" => "",

                );

                $inner = "INNER JOIN atividadeContato ON atividadeContato.token_contato = contato.token
                INNER JOIN statusProspect   ON statusProspect.codigo          = atividadeContato.codigo_status
                LEFT  JOIN cidade   ON cidade.codigo  = contato.codigo_cidade
                LEFT  JOIN uf       ON uf.codigo      = contato.codigo_estado
                INNER  JOIN relStatusContatoRepresentante   ON relStatusContatoRepresentante.tokenContato = contato.token
                INNER  JOIN statusAtendimentoRevenda   ON statusAtendimentoRevenda.codigo = relStatusContatoRepresentante.codigoStatusAtendimento";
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
                    "contato.status" => "",

                    "atividadeContato.status_visivil" => "",
                    "statusProspect.cor" => "",
                    "statusAtendimentoRevenda.descricao AS descricaoSAR" => "",
                    "statusAtendimentoRevenda.cor AS corSAR" => "",
                );

                $inner = "INNER JOIN atividadeContato ON atividadeContato.token_contato = contato.token
                INNER JOIN statusProspect   ON statusProspect.codigo          = atividadeContato.codigo_status
                LEFT  JOIN relStatusContatoRepresentante   ON relStatusContatoRepresentante.tokenContato = contato.token
                LEFT  JOIN statusAtendimentoRevenda   ON statusAtendimentoRevenda.codigo = relStatusContatoRepresentante.codigoStatusAtendimento";
            }

            $where = "contato.tipo_contato = {$tipoContato}";
            $and = "AND contato.status != 0 AND atividadeContato.status != 0";
            $limit = null;
        }

        $conversao = new conversaoHelper();
        $db = new Model();

        $dadosQueryC = $db->read(
            'DISTINCT',
            $colunas,
            "contato",
            $inner,
            $where,
            $and,
            "atividadeContato.data_cad DESC",
            50
        );

        $dadosQueryC = $this->queryUnique($dadosQueryC, 'token');

        foreach ($dadosQueryC as $keyC => $gCC)
        {
            $dadosEmail[] = array(
                'token' => $gCC['token'],
            );

            $dadosQueryContEmail = $db->read(
                null,
                array('(COUNT(token_contato))' => ""),
                'atividadeContato',
                null,
                'atividadeContato.token_contato = ' . ' "' . $gCC['token'] . '" ',
                'AND atividadeContato.status != 0 AND atividadeContato.tipo_atividade =' . $tipoContato,
                null,
                null
            );

            $dadosC[] = array(
                "codigo" => $gCC["codigo"],
                "dataCadastro" => $conversao->ConvDateTime($gCC["data_cad"]),
                "email" => $gCC["email"],
                "aplicativo" => $gCC["aplicativo"],
                "tipoContato" => $gCC["tipo_contato"],
                "dados" => $gCC["dados"],
                "token" => $gCC["token"],
                "statusVisivil" => $gCC["status_visivil"],
                "status" => $gCC["status"],
                "contEmail" => $dadosQueryContEmail[0]['(COUNT(token_contato))'],
                "cor" => $gCC["cor"],
                "descricaoSAR" => $gCC["descricaoSAR"],
                "corSAR" => $gCC["corSAR"],
                "telefone" => $gCC["telefone"],
                "nomeCidade" => $gCC["nomeCidade"],
                "nomeUf" => $gCC["nomeUf"]
            );
        }

        //$unicEmail = array_map("unserialize", array_unique(array_map("serialize", $dadosEmail)));

        foreach ($dadosC as $keyU => $valorU)
        {
            $sVisivil = $db->read(
                null,
                array('(SUM(status_visivil))' => ""),
                'atividadeContato',
                null,
                'atividadeContato.token_contato = ' . ' "' . $valorU['token'] . '" ',
                'AND atividadeContato.tipo_atividade =' . $tipoContato,
                null,
                null
            );

            //if ($unicEmail[$keyU]['token'] == $valorU['token'] ) {
            if ($dadosEmail[$keyU]['token'] == $valorU['token'])
            {
                $dadosFilter[] = array(
                    "codigo" => $valorU["codigo"],
                    "dataCadastro" => $valorU["dataCadastro"],
                    "email" => $valorU["email"],
                    "emailCript" => base64_encode($valorU["email"]),
                    "aplicativo" => $valorU["aplicativo"],
                    "tipoContato" => $valorU["tipoContato"],
                    "dadosPost" => $valorU["dados"],
                    "token" => $valorU["token"],
                    "statusVisivil" => $sVisivil[0]['(SUM(status_visivil))'],
                    "status" => $valorU["status"],
                    "sumEmail" => $valorU['contEmail'],
                    "anoAtual" => date(Y),
                    "corStatus" => $valorU["cor"],
                    "descricaoSAR" => $valorU["descricaoSAR"],
                    "corSAR" => $valorU["corSAR"],
                    "telefone" => $gCC["telefone"],
                    "nomeCidade" => $gCC["nomeCidade"],
                    "nomeUf" => $gCC["nomeUf"]
                );
            }
        }

        echo json_encode($dadosFilter);
    }

    public function status()
    {
        $tipoStatus = $this->GetParam('tS');

        $db = new Model();
        $dadosQueryTS = $db->read($top, null, "statusProspect", $join, 'statusProspect.tipo_status =' . $tipoStatus, "AND statusProspect.status = 1", null, null);

        foreach ($dadosQueryTS as $tS)
        {
            $dadosTs[] = array(
                'codigo' => $tS['codigo'],
                'descricao' => $tS['descricao'],
                'cor' => $tS['cor'],
            );
        }

        echo json_encode($dadosTs);
    }

    public function statusRepresentacao()
    {
        $tipoStatus = $this->GetParam('tS');

        $db = new Model();
        $dadosQueryTS = $db->read(null, null, "statusAtendimentoRevenda", null, "statusAtendimentoRevenda.status = 1", null, null, null);

        foreach ($dadosQueryTS as $tS)
        {
            $dadosTs[] = array(
                'codigo' => $tS['codigo'],
                'descricao' => $tS['descricao'],
                'cor' => $tS['cor'],
            );
        }

        echo json_encode($dadosTs);
    }

    public function listaFuncionarioContato()
    {
        $email = $_REQUEST['email'];

        $db = new Model();
        $dadosQueryF = $db->read($top, array("funcionario.email" => ""), "funcionario", $join, 'email LIKE "%' . $email . '%"', "AND funcionario.status = 1", null, null);

        foreach ($dadosQueryF as $qF)
        {
            $dadosF[] = $qF['email'];
        }

        echo json_encode($dadosF);
    }

    public function listaFuncionarioAll()
    {
        $db = new Model();
        $dadosQueryF = $db->read(null, null, "funcionario", null, "funcionario.status = 1", "AND funcionario.tipo_entidade IN(1)", null, null);

        foreach ($dadosQueryF as $qF)
        {
            $dadosF[] = $qF['nome'] . ", {$qF['codigo']}";
        }

        echo json_encode($dadosF);
    }

    public function listaFuncionarioAplicacao()
    {
        $db = new Model();
        $dadosQueryF = $db->read(
            null,
            [
                "funcionario.codigo" => "",
                "funcionario.codigo_cargo" => "",
                "funcionario.imagem" => "",
                "funcionario.nome" => "",
                "funcionario.nascimento" => "",
                "funcionario.bairro" => "",
                "funcionario.cep" => "",
                "funcionario.email" => "",
                "funcionario.endereco" => "",
                "funcionario.fone" => "",
                "funcionario.celular" => "",
                "funcionario.observacao" => "",
                "funcionario.status" => "",
                "funcionario.tipo_entidade" => "",
                "departamento.nome as departamento" => "",
                "usuario.email as email_login" => "",
                "usuario.senha" => "",
            ],
            "funcionario",
            "INNER JOIN usuario ON usuario.codigo_funcionario = funcionario.codigo LEFT JOIN relFuncDept ON relFuncDept.codigo_funcionario = funcionario.codigo LEFT JOIN departamento ON departamento.codigo = relFuncDept.codigo_departamento",
            "funcionario.codigo > 1 AND funcionario.status = 1",
            "AND funcionario.tipo_entidade IN(1) AND funcionario.codigo_unidade = 1",
            null,
            null
        );

        $backet = $db::configuracao()["bucketAction"];

        foreach ($dadosQueryF as $key => $valor)
        {
            if ($valor["imagem"] != null)
            {
                $valor["imagem"] = "https://" . $backet["urlPublica"] . "/" . $backet["bucketIcone"] . "/" . "perfil/" . $valor["imagem"];
            }

            $listaFR[] = $valor;
        }

        echo json_encode($listaFR);
    }

    public function buscaEntidade()
    {
        $filtro = json_decode($_POST['filtro'], true);

        $db = new pessoaModel();
        $dataEntidade = $db->consultaPessoaEntidadeNovoAtendimento($filtro['dados'], $filtro['tipoEntidade']);

        $res = array_filter($dataEntidade);

        $resR = $this->queryUnique($res, 'codigoPessoa');

        echo json_encode($resR);
    }

    public function buscaEntidadeUser()
    {
        $tipoEntidade = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"])['tipoEntidade'];

        if ($tipoEntidade == 1)
        {
            $tab = "unidade";
            $coll = array("codigo" => "", "nome" => "");

            if ($_SESSION['dataEntidade'][0]['codigoEntidade'] != 1)
            {
                $where = "codigo = {$_SESSION['dataEntidade'][0]['codigoEntidade']} AND status = 1";
            }
            else
            {
                $where = "status = 1";
            }
        }
        else if ($tipoEntidade == 2)
        {
            $tab = "cliente";
            $coll = array("codigo" => "", "concat(nome,' - ', cnpjCpf) nome" => "");

            if ($_SESSION['dataEntidade'][0]['codigoEntidade'] != 1)
            {
                $where = "representante_codigo = {$_SESSION['dataEntidade'][0]['codigoEntidade']} and  ativo = 1";
            }
            else
            {
                $where = "ativo = 1";
            }
        }
        else if ($tipoEntidade == 3)
        {
            $tab = "contabilidade";
            $coll = array("codigo" => "", "nome" => "");
            $where = "status = 1";
        }
        else if ($tipoEntidade == 4)
        {
            $tab = "parceiro";
            $coll = array("codigo" => "", "nome" => "");
            $where = "status = 1";
        }

        $db = new Model();
        $dataEntidade = $db->read(null, $coll, $tab, null, $where, " and codigo != 0", null, null);

        echo json_encode($dataEntidade);
    }

    public function listaPessoaSolicitante()
    {
        $filtro = json_decode($_POST["filtro"], true);
        $where = "atendimento.nome_pessoa_sol != ''";
        $filtroComparacao = (!empty($filtro["naoComparar"])) ? "GROUP BY atendimento.codigo" : "GROUP BY atendimento.nome_pessoa_sol, atendimento.fone_pessoa_sol";
        $colunas =  [
            "atendimento.nome_pessoa_sol" => "",
            "atendimento.fone_pessoa_sol" => "",
            "max(atendimento.data_inicio) as data_inicio" => ""
        ];

        if ($filtro['where'] != null)
        {
            $where .= " AND atendimento.cod_pessoa_entidade_sol = {$filtro['where']}";
            $colunas["(SELECT count(1) FROM atendimento WHERE cod_pessoa_entidade_sol = {$filtro['where']}) as qtdAtendimentos"] = "";
        }

        $db = new Model();
        $lista = $db->read(
            null, 
            $colunas,
            "atendimento", 
            null, 
            $where, 
            $filtroComparacao,
            "atendimento.data_inicio DESC",
            null
        );

        header("Content-Type: application/json");
        echo json_encode($lista);
    }

    public function restaurarCancelamento()
    {
        $dbS = new eventosProspectModel();
        $listaEventos = $dbS->consultaEventosAll(null, null, null, null, 'eventoProspect.codigo_prospect =' . $this->getParam('codProspect'), 'AND eventoProspect.codigo_pedido =' . $this->getParam('codPedido'), null, null);

        foreach ($listaEventos as $valorEvento)
        {
            $list[] = $valorEvento["codigo_status"];
        }

        $unic = array_unique($list);
        $tmp = array_pop($unic);

        $statusAnt = end($unic);

        $db = new propostaModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "codigo_status" => $statusAnt,
            ),
            "codigo=" . $this->getParam('codPedido')
        );

        $dbP = new prospectModel();
        $dbP->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "codigo_status" => $statusAnt,
            ),
            "codigo=" . $this->getParam('codProspect')
        );

        $dbE = new eventosProspectModel();
        $dbE->insert(null, array(
            "data_cad" => $this->DataHora(),
            "codigo_entidade" => $this->getParam('codUnid'),
            "codigo_usuario" => $_SESSION['userData']['codigo'],
            "codigo_prospect" => $this->getParam('codProspect'),
            "codigo_pedido" => $this->getParam('codPedido'),
            "titulo" => "Restaurado",
            "descricao" => "",
            "codigo_status" => $statusAnt,
            "data_prevista" => '',
            "tipo_evento" => 1,
            "status" => 1,
        ));

        $referer = getallheaders()['Referer'];
        header("Location: {$referer}/ac/2/msg/Alteração efetuada com sucesso!/status/1");
    }

    public function listaTipoAtendimento()
    {
        $pessoa = new pessoaModel();
        $listaPessoa = $pessoa->consultaInfoEmpresa("pessoa.codigo_entidade = " . $this->GetParam('codE') . " and pessoa.tipo_entidade = " . $this->GetParam('tipE'));

        $tipoAtendimento = new tipoAtendimentoModel();
        $listaTipoAtendimento = $tipoAtendimento->consultaTipoAtendimento(null, null, null, null, 'tipoAtendimento.cod_pessoa_entidade =' . $listaPessoa[0]["codigo"], null, 'tipoAtendimento.nome ASC', null);

        foreach ($listaTipoAtendimento as $valor)
        {
            $lista[] = array(
                'codigo' => $valor["codigo"],
                'nome' => $valor["nome"],
                'codE' => $this->GetParam('codE'),
                'tipE' => $this->GetParam('tipE'),
            );
        }

        echo json_encode($lista);
    }

    public function listaDepartamento()
    {
        $pessoa = new pessoaModel();
        $listaPessoa = $pessoa->consultaInfoEmpresa("pessoa.codigo_entidade = " . $this->GetParam('codE') . " and pessoa.tipo_entidade = " . $this->GetParam('tipE'));

        $relAtenDept = new relAtendimentoDepartamentoModel();
        $listaAtenDept = $relAtenDept->consultaRelAtendDept(null, null, null, null, 'relAtendDept.cod_tipo_atendimento =' . $this->GetParam('codigo'), 'AND departamento.cod_pessoa_entidade = ' . $listaPessoa[0]["codigo"] . ' AND departamento.status = 1', 'departamento.nome ASC', null);

        foreach ($listaAtenDept as $valor)
        {
            $lista[] = array(
                'codigo' => $valor["codigo"],
                'nome' => $valor["nome"],
                'codE' => $this->GetParam('codE'),
                'tipE' => $this->GetParam('tipE'),
            );
        }

        echo json_encode($lista);
    }

    public function listaFuncionarioDepartamento()
    {
        $atendimento = new atendimentoModel();
        $pessoa = new pessoaModel();
        $listaPessoa = $pessoa->consultaInfoEmpresa("pessoa.codigo_entidade = " . $this->GetParam('codE') . " and pessoa.tipo_entidade = " . $this->GetParam('tipE'));

        $relFuncDept = new relFuncionarioDepartamentoModel();
        $listaFuncDept = $relFuncDept->consultaRelFuncDept(null, null, null, null, 'relFuncDept.codigo_departamento =' . $this->GetParam('codigo'), 'AND funcionario.codigo != 1 AND funcionario.status = 1 AND departamento.cod_pessoa_entidade = ' . $listaPessoa[0]["codigo"], 'funcionario.nome ASC', null);

        foreach ($listaFuncDept as $valor)
        {
            $sumAtenFunc = $atendimento->consultaAtendimentoAll(null, array("cod_funcionario" => ""), null, null, "atendimento.cod_funcionario = {$valor["codigo"]}", "AND atendimento.codigo_status IN(24)", null, null);

            $sumAtenFuncCont = count(array_keys($sumAtenFunc));

            if ($valor["statusFuncAtendimento"] == 1)
            {
                $icone = 'data-icon="glyphicon-certificate text-success"';
            }
            elseif ($valor["statusFuncAtendimento"] == 2)
            {
                //$icone = 'data-icon="glyphicon-certificate text-warning" disabled="disabled"';
                $icone = 'data-icon="glyphicon-certificate text-warning"';
            }
            else
            {
                //$icone = 'data-icon="glyphicon-certificate text-muted" disabled="disabled"';
                $icone = 'data-icon="glyphicon-certificate text-muted"';
            }

            $lista[] = array(
                'codigo' => $valor["codigo"],
                'nome' => $valor["nome"],
                'codE' => $this->GetParam('codE'),
                'tipE' => $this->GetParam('tipE'),
                'statusF' => $valor["statusFuncAtendimento"],
                'icone' => $icone,
                'sumAtendimento' => $sumAtenFuncCont,
            );
        }

        echo json_encode($lista);
    }

    public function relAtendimentoDepartamentoModel()
    {
        $wH = $this->GetParam('wh');
        $pessoa = new pessoaModel();
        $listaPessoa = $pessoa->consultaInfoEmpresa("pessoa.codigo_entidade = " . $_SESSION['dataEntidade'][0]['codigoEntidade'] . " and pessoa.tipo_entidade = " . $_SESSION['dataEntidade'][0]['tipo_entidade']);

        $departamento = new departamentoModel();
        $listaDepartamento = $departamento->consultaDepartamento(null, null, null, null, 'departamento.cod_pessoa_entidade = ' . $listaPessoa[0]["codigo"], null, null, null);

        $relAtenDept = new Model();

        foreach ($listaDepartamento as $keyD => $valueD)
        {
            $listaAtenDept = $relAtenDept->read(null, null, 'relAtendDept', null, 'relAtendDept.cod_tipo_atendimento =' . $wH, ' AND relAtendDept.codigo_departamento = ' . $valueD["codigo"], null, null);

            if ($listaAtenDept[0]["codigo"])
            {
                $codigoRelAtendDept = $listaAtenDept[0]["codigo"];
            }
            else
            {
                $codigoRelAtendDept = -1;
            }

            if ($listaAtenDept[0]["status_check"])
            {
                $statusCheck = $listaAtenDept[0]["status_check"];
            }
            else
            {
                $statusCheck = 0;
            }

            $queryDepartamento[] = array(
                "codigoDepartamento" => $valueD["codigo"],
                "nomeDepartamento" => $valueD["nome"],
                "codigoRelAtendDept" => $codigoRelAtendDept,
                "statusCheck" => $statusCheck,
            );
        }

        echo json_encode($queryDepartamento);
    }

    public function listaNotificacaoTopo()
    {

        if ($_SESSION['userData'])
        {
            $db = new model();
            $notifica = $db->read(null, null, "notificacaoUsuario", null, "codigoUsuario =" . $_SESSION['userData']['codigo'], null, "visualizado ASC, codigo DESC", 10);
            $contaNaoVisto = $db->read(null, array("count('codigo')" => ''), "notificacaoUsuario", null, "codigoUsuario =" . $_SESSION['userData']['codigo'] . " and visualizado = 0", null, null, null);


            foreach ($notifica as $numero)
            {
                if ($numero['visualizado'] == 0)
                {
                    $totalNaoVisto++;
                }
            }

            foreach ($notifica as $value)
            {
                if ($value['visualizado'] == 1)
                {
                    $classe = 'muted';
                }
                else
                {
                    $classe = 'success';
                }

                if (json_decode($value['msg'], true)['url'] == null || json_decode($value['msg'], true)['url'] == '')
                {
                    $url = '#';
                }
                else
                {
                    $url = json_decode($value['msg'], true)['url'];
                }

                $converte = new conversaoHelper();
                $resultado[] = array(
                    "codigo" => $value['codigo'],
                    "dataEvento" => $converte->ConvDateTime($value['data_cad']),
                    "tempo" => $converte->tempoPercorrido($value['data_cad'], $this->DataHora()),
                    "codigoUsuario" => $value['codigoUsuario'],
                    "msg" => json_decode($value['msg'], true)['texto'],
                    "url" => $url,
                    "classe" => $classe,
                    "totalNaoVisto" => $contaNaoVisto[0]["count('codigo')"],
                    "visto" => $value['visualizado'],
                );
            }

            echo json_encode($resultado);
        }
        else
        {
            echo json_encode(array(null));
        }
    }

    public function marcaNotificacaoVisualizado()
    {
        $db = new model(); //se vir o parametro marcaTodos como 1 significa q deve marcar todos as notificações para o usuario logado

        if ($_POST['marcaTodos'] == 1)
        {
            $db->update(
                "notificacaoUsuario", 
                array("visualizado" => 1,), 
                "codigoUsuario =" . $_POST['codUsuario']
            );
        }
        else
        {
            $db->update(
                "notificacaoUsuario", 
                array("visualizado" => 1,), 
                "codigoUsuario =" . $_POST['codUsuario'] . " and codigo =" . $_POST['codNotifica']
            );
        }
    }

    public function getSession()
    {
        echo json_encode($_SESSION["userData"], JSON_UNESCAPED_UNICODE);
    }

    public function getConfWebsocket()
    {
        $wSC = Model::configuracao()["webSocket"];
        echo json_encode($wSC, JSON_UNESCAPED_UNICODE);
    }

    public function listaFuncionarioCarteira()
    {
        $filtro = $_POST['filtro'];
        $funcionario = new funcionarioModel();

        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
        {
            $and = null;
        }
        else
        {
            $and = ' and funcionario.codigo_unidade =' . $_SESSION['dataEntidade'][0]['codigoEntidade'] . ' and funcionario.tipo_entidade =' . $_SESSION['userData']['tipo_entidade'];
        }

        //$listaFuncDept = $funcionario->consultaUnicoFuncionario( null, null, null, null, "funcionario.codigo_unidade = {$listaPessoa[0]["codigo_entidade"]}", "AND funcionario.tipo_entidade = {$listaPessoa[0]["tipo_entidade"]} AND funcionario.status = 1 AND funcionario.codigo != 1", "funcionario.nome ASC", null );
        $colunas = ['funcionario.codigo' => '',
            'funcionario.nome' => '',
            'funcionario.codigo_unidade' => '',

            'pessoa.codigo AS codigoPessoa' => '',
        ];
        $join = 'LEFT JOIN pessoa ON funcionario.codigo_unidade = pessoa.codigo_entidade and funcionario.tipo_entidade = pessoa.tipo_entidade';
        $listaFuncDept = $funcionario->consultaUnicoFuncionario(null, $colunas, null, $join, "funcionario.nome like '%{$filtro}%' and funcionario.status = 1 AND funcionario.codigo != 1", $and, "funcionario.nome ASC", 5);
        echo json_encode($listaFuncDept);
    }

    public function consultaSolicitante()
    {
        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] != 1)
        {
            $r = '.nome like "%' . $_POST['filtro'] . '%" and pessoa.tipo_entidade = 2';
        }
        else
        {
            $r = '.nome like "%' . $_POST['filtro'] . '%"';
        }

        $pessoa = new pessoaModel();
        $listaPessoaAll = $pessoa->consultaPessoaEntidadeCarteira($r);
        $listaPessoaAll = array_filter($listaPessoaAll);

        foreach (array_keys($listaPessoaAll) as $valorA)
        {
            foreach ($listaPessoaAll[$valorA] as $keyP => $valorP)
            {
                $arrayR[] = array(
                    "codigoPessoa" => $valorP["codigoPessoa"],
                    "nomePessoa" => $valorP["entidade"],
                );
            }
        }

        echo json_encode($arrayR);
    }

    public function alteraStatusFuncAtendimento()
    {
        $status = $_POST['filtro'];
        $statusFuncAtendimento = new statusFuncAtendimentoModel();
        $codigoFuncionario = $_SESSION['dataEntidade'][0]['codigoFuncionario'];

        if ($_SESSION['dataEntidade'][0]['status_atendimento'] == '')
        {
            $statusFuncAtendimento->insert(null, array('codigo_funcionario' => $codigoFuncionario, 'status_atendimento' => $status));
        }
        else
        {
            $statusFuncAtendimento->update(null, array('status_atendimento' => $status), 'codigo_funcionario = ' . $codigoFuncionario);
        }

        $_SESSION['dataEntidade'][0]['status_atendimento'] = $status;
    }

    public function consultaSubCategoriaItemDrive()
    {
        $subCat = new subCategoriaItemDriverModel();
        $lista = $subCat->consultaSubCategoriaItemDriver(null, null, null, null, 'subCategoriaItemDriver.codigo_categoria_item_driver =' . $this->descriptografaParametro($_POST["filtro"]), 'AND subCategoriaItemDriver.status = 1', 'subCategoriaItemDriver.descricao ASC', null);

        if (count($lista) > 0)
        {
            $listaR = $lista;
        }
        else
        {
            $listaR[0] = ["codigo" => "0", "descricao" => "Nenhum registro encontrado"];
        }

        echo json_encode($listaR);
    }

    public function listaFuncionarioApp()
    {
        header("Access-Control-Allow-Origin: *");

        $model = new Model();
        $listaFuncionario = $model->read(
            null,
            array(

                "funcionario.codigo" => "",
                "funcionario.imagem" => "",
                "funcionario.nome" => "",
                "funcionario.email" => "",
                "funcionario.celular" => "",
                "funcionario.codigo_unidade" => "",
                "funcionario.status" => "",
                "funcionario.tipo_entidade" => "",

                "unidade.nome AS nomeUnidade" => "",

                "cargo.codigo AS codigocargo" => "",
                "cargo.nome AS nomecargo" => "",

                "cidade.nome AS nomecidade" => "",
                "cidade.codigo_uf" => "",

                "uf.sigla" => "",

            ),
            null,
            "INNER JOIN unidade     ON unidade.codigo  = funcionario.codigo_unidade
            INNER JOIN cargo     ON cargo.codigo  = funcionario.codigo_cargo
                INNER JOIN cidade    ON cidade.codigo = funcionario.codigo_cidade
                INNER JOIN uf        ON uf.codigo     = cidade.codigo_uf",
            'funcionario.codigo != 1',
            "AND funcionario.status = 1 AND funcionario.tipo_entidade = 1",
            "funcionario.nome ASC",
            null
        );

        $backet = $model::configuracao()["bucketAction"];

        foreach ($listaFuncionario as $key => $valor)
        {
            if ($valor["imagem"] != null)
            {
                $valor["imagem"] = $backet["protocolo"] . $backet["bucketIcone"] . "." . $backet["urlPublica"] . "/" . "perfil/" . $valor["imagem"];
            }

            $listaFR[] = $valor;
        }

        echo json_encode($listaFR);
    }

    public function gerarConvite()
    {
        set_time_limit(30);

        $GeraQrCod = new QrCodePhpHelper();
        $model = new model();

        $listaFuncionario = $model->read(
            null,
            array(

                "funcionario.codigo" => "",
                "funcionario.nome" => "",
                "funcionario.token" => "",

            ),
            "funcionario",
            null,
            'funcionario.codigo != 1',
            "AND funcionario.status = 1 AND funcionario.tipo_entidade = 1",
            "funcionario.nome ASC",
            null
        );
        $retur = '';

        foreach ($listaFuncionario as $valor)
        {
            $GeraQrCod->gerarQrcodPng($valor["token"], "uploads/app/{$valor["token"]}.png");
            $retur .= '<img src="/uploads/app/' . $valor["token"] . '.png" />';
        }

        echo($retur);
    }

    public function setValorObjt()
    {
        $rota = $this->getParam('rota');
        $componente = $this->getParam('componente');
        $valor = $_POST["filtro"];

        $_SESSION["flash"][$rota][$componente] = $valor;
    }

    public function atualizaCnpjClienteArquivoFiscal()
    {
        $funcao = new funcaoHelper();
        return $funcao->atualizaCnpjClienteIContabil();
    }

    public function getNomeArquivoProgresso()
    {
        $ipCliente = str_replace('.', '', $_SERVER["REMOTE_ADDR"]);
        $arquivoProcesso = base64_encode("/var/www/html/uploads/{$_SESSION['userData']['codigo']}{$ipCliente}progresso.json");

        echo json_encode($arquivoProcesso, JSON_UNESCAPED_UNICODE);
    }

    public function downloadArquivo()
    {
        $nomeArquivo = $this->getParam('nomeArquivo');

        $arquivo = $this->descriptografaParametro($nomeArquivo);

        $baixar = new downloadHelper();
        $baixar->forcaDownload($arquivo);
    }

    public function getGruposUsuario()
    {
        $condicaoGrupo = 'tipoUsuario.status = 1';
        $parametroGet = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);

        if (isset($parametroGet['tipoEntidade']))
        {
            if (isset($parametroGet['codigoEntidade']) && $parametroGet['codigoEntidade'] == 1)
            {
                $condicaoGrupo .= ' and tipoEntidade.codigo = 5 and tipoUsuario.codigo > 2';
            }
            else
            {
                $condicaoGrupo .= ' and tipoEntidade.codigo =' . $parametroGet['tipoEntidade'];
            }
        }

        $tipoUsuario = new tipousuarioModel();
        $listaTipoUsuario = $tipoUsuario->consultaTipoUsuario(null, null, null, null, $condicaoGrupo, null, 'tipoUsuario.nome asc', null);

        echo json_encode($listaTipoUsuario);
    }

    public function getLogConfiguracaoPermissao()
    {
        if ($this->getParam('tipoPermissao') == 'pp')
        {
            $codigoUsuario = $this->descriptografaParametro($this->getParam('codigoUsuario'));
            $codigoPagina = $this->descriptografaParametro($this->getParam('codigoPagina'));

            $permissao = new permissoesPaginaModel();
            $info = $permissao->consultaPermissaoPagina(null, ['log_edicao' => ''], null, null, "codigo_usuario = '{$codigoUsuario}' and codigo_pagina = '{$codigoPagina}'", null, 'codigo desc', 1);
        }
        if ($this->getParam('tipoPermissao') == 'pg')
        {
            $codigoGrupo = $this->descriptografaParametro($this->getParam('codigoUsuario'));
            $codigoPagina = $this->descriptografaParametro($this->getParam('codigoPagina'));

            $permissao = new sugestaoPermissaoGrupoModel();
            $info = $permissao->consultaPermissaoGrupo(null, ['log_edicao' => ''], null, null, "codigo_grupo = '{$codigoGrupo}' and codigo_pagina = '{$codigoPagina}'", null, 'codigo desc', 1);
        }
        if ($this->getParam('tipoPermissao') == 'pa')
        {
            $codigoUsuario = $this->descriptografaParametro($this->getParam('codigoUsuario'));
            $codigoAcao = $this->descriptografaParametro($this->getParam('codigoPagina'));

            $permissao = new permissoesAcoesModel();
            $info = $permissao->consultaPermissaoAcoes(null, ['log_edicao' => ''], null, null, "codigo_usuario = '{$codigoUsuario}' and tipo_acao = '{$codigoAcao}'", null, 'codigo desc', 1);
        }
        if ($this->getParam('tipoPermissao') == 'ag')
        {
            $codigoGrupo = $this->descriptografaParametro($this->getParam('codigoUsuario'));
            $codigoAcao = $this->descriptografaParametro($this->getParam('codigoPagina'));

            $permissao = new sugestaoPermissaoAcaoModel();
            $info = $permissao->consultaPermissaoAcao(null, ['log_edicao' => ''], null, null, "codigo_grupo = '{$codigoGrupo}' and tipo_acao = '{$codigoAcao}'", null, 'codigo desc', 1);
        }

        echo json_encode($info[0]);
    }

    public function consultaJobIntegrador()
    {
        $parametroGet = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);

        $conversa = new conversaoHelper();
        $cnpjCliente = $conversa->soNumero($parametroGet['cnpj']);

        if ($cnpjCliente != '')
        {
            $integrador = new iContabilModel();
            $totalJob = $integrador->consultaTotalJobs(null, null, null, null, "payload like '%{$cnpjCliente}%'", null, null, null);

            echo json_encode(['cnpj' => $cnpjCliente, 'total' => $totalJob[0]['total']]);
        }
    }

    public function getUrlAssinada()
    {
        $aws = new awsHelper();
        $aws->setNomeBucket('vcontrol.test');
        $aws->setNomeArquivo('cdf.jpg');

        print_r($aws->urlPreAssinada());
    }

    public function getCategoriaSolicitacao()
    {
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];

        // Verifica se o código é diferente de 3008 e atribui 3008 se for o caso
        $codigoPessoaEntidadeAtendente = ($codigoPessoaEntidadeAtendente != 3008) ? 3008 : $codigoPessoaEntidadeAtendente;
        $where = "id_entidade =" . $codigoPessoaEntidadeAtendente;

        $categoriaSolicitacao = new categoriaSolicitacaoModel();
        $lista = $categoriaSolicitacao->lista(null, ['codigo' => '', 'nome' => ''], null, null, $where, null, 'nome asc', null);

        echo json_encode($lista);
    }

    public function getModuloSolicitacao()
    {
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        // Verifica se o código é diferente de 3008 e atribui 3008 se for o caso
        $codigoPessoaEntidadeAtendente = ($codigoPessoaEntidadeAtendente != 3008) ? 3008 : $codigoPessoaEntidadeAtendente;
        $where = "id_entidade =" . $codigoPessoaEntidadeAtendente;

        $moduloSolicitacao = new moduloSolicitacaoModel();
        $lista = $moduloSolicitacao->lista(null, ['codigo' => '', 'nome' => ''], null, null, $where, null, 'nome asc', null);

        echo json_encode($lista);
    }

    public function getStatusSolicitacao()
    {
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];

        // Verifica se o código é diferente de 3008 e atribui 3008 se for o caso
        $codigoPessoaEntidadeAtendente = ($codigoPessoaEntidadeAtendente != 3008) ? 3008 : $codigoPessoaEntidadeAtendente;

        $where = "id_entidade =" . $codigoPessoaEntidadeAtendente;

        $statusSolicitacao = new statusSolicitacaoModel();
        $lista = $statusSolicitacao->lista(null, ['codigo' => '', 'nome' => ''], null, null, $where, null, 'codigo asc', null);

        echo json_encode($lista);
    }

    public function getStatusTarefa()
    {
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $where = "id_entidade =" . $codigoPessoaEntidadeAtendente;

        $statusTarefa = new statusTarefaModel();
        $lista = $statusTarefa->lista(null, ['codigo' => '', 'nome' => ''], null, null, $where, null, 'codigo asc', null);

        echo json_encode($lista);
    }

    public function getStatusRelease()
    {
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $where = "id_entidade =" . $codigoPessoaEntidadeAtendente;

        $statusTarefa = new statusReleaseModel();
        $lista = $statusTarefa->lista(null, ['codigo' => '', 'nome' => ''], null, null, $where, null, 'codigo asc', null);

        echo json_encode($lista);
    }

    public function getEventosSolicitacao()
    {
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
         // Verifica se o código é diferente de 3008 e atribui 3008 se for o caso
         $codigoPessoaEntidadeAtendente = ($codigoPessoaEntidadeAtendente != 3008) ? 3008 : $codigoPessoaEntidadeAtendente;
        $where = "id_entidade =" . $codigoPessoaEntidadeAtendente;

        if ($this->verificaAction(82) == false)
        {
            $where .= " and codigo = 1";
        }

        $eventoSolicitacao = new eventoSolicitacaoModel();
        $lista = $eventoSolicitacao->lista(null, ['codigo' => '', 'descricao as nome' => ''], null, null, $where, null, null, null);

        echo json_encode($lista);
    }

    public function getPrioridadeSolicitacao()
    {
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        // Verifica se o código é diferente de 3008 e atribui 3008 se for o caso
        $codigoPessoaEntidadeAtendente = ($codigoPessoaEntidadeAtendente != 3008) ? 3008 : $codigoPessoaEntidadeAtendente;
        $where = "id_entidade =" . $codigoPessoaEntidadeAtendente;

        $prioridadeSolicitacao = new prioridadeSolicitacaoModel();
        $lista = $prioridadeSolicitacao->lista(null, ['codigo' => '', 'nome' => ''], null, null, $where, null, 'nome asc', null);

        echo json_encode($lista);
    }

    public function geteventosSolicitacaoFiltrosLista()
    {
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $where = "id_entidade =" . $codigoPessoaEntidadeAtendente;

        $eventoSolicitacao = new eventoSolicitacaoModel();
        $eventosLista = $eventoSolicitacao->lista(null, ["descricao as nome" => "", "codigo as codigo" => ""], null, null, $where, null, null, null);

        echo json_encode($eventosLista);
    }

    public function geteventosSolicitacaoFiltros()
    {
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $where = "id_entidade =" . $codigoPessoaEntidadeAtendente;

        if ($this->verificaAction(82) == false)
        {
            $where .= " and codigo = 1";
        }

        $eventoSolicitacao = new eventoSolicitacaoModel();
        $eventosLista = $eventoSolicitacao->lista(null, ["descricao as nome" => "", "codigo as codigo" => ""], null, null, $where, null, null, null);

        echo json_encode($eventosLista);
    }

    public function getFuncionarios()
    {
        $departamento = $this->GetParam('departamento');
        $carteira = $this->GetParam('carteira');
        $colunas = $this->GetParam('colunas');
        $groupBy = $this->GetParam('groupBy');

        $where = " funcionario.codigo > 1 AND funcionario.status = 1 AND funcionario.tipo_entidade = " . $_SESSION['dataEntidade'][0]['tipo_entidade'];
        $join = "";
        $and = "";

        if ($departamento != "")
        {
            $join .= "INNER JOIN relFuncDept ON funcionario.codigo = relFuncDept.codigo_funcionario";
            $where .= " AND relFuncDept.codigo_departamento in({$departamento}) ";
        }

        if ($carteira != "")
        {
            $join .= "INNER JOIN cliente ON cliente.codigoConsultorTecnico = funcionario.codigo";
            $where .= " AND cliente.representante_codigo = 1";
        }

        if ($colunas != "")
        {
            $colunas2 = explode(",", $colunas);
            $colunas = [];

            foreach($colunas2 as $coluna)
            {
                $colunas[$coluna] = "";
            }
        }

        if ($groupBy != "")
        {
            $and .= " GROUP BY {$groupBy}";
        }

        $funcionarios = new funcionarioModel();
        $lista = $funcionarios->consultaUnicoFuncionario(null, $colunas, null, $join, $where, $and, null, null);
    
        echo json_encode($lista);
    }

    public function getFuncionarioRevenda()
    {
        $filtroPesquisa = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"])['nome'];

        $codigoRevenda = $_SESSION['dataEntidade'][0]['codigoEntidade'];
        $where = "codigo_unidade =" . $codigoRevenda;
        $where .= " and status = 1";

        if ($filtroPesquisa != '')
        {
            $caracteres = explode(' ', $filtroPesquisa);
            $whereFTemp = [];

            foreach ($caracteres as $caractere)
            {
                $whereFTemp[] = "(nome LIKE '%" . addslashes($caractere) . "%')";
            }

            $where .= empty($whereFTemp) ? "" : " and (" . implode(' and ', $whereFTemp) . ")";
        }

        $funcionarios = new funcionarioModel();
        $lista = $funcionarios->consultaUnicoFuncionario(null, ['codigo' => '', 'nome' => '', 'imagem' => ''], null, null, $where, null, 'nome asc', null);

        echo json_encode($lista);
    }

    public function getRevendas()
    {
        $filtroPesquisa = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"])['nome'];

        $where = "status = 1 and codigo != 0";
        if ($filtroPesquisa != '')
        {
            $caracteres = explode(' ', $filtroPesquisa);
            $whereFTemp = [];

            foreach ($caracteres as $caractere)
            {
                $whereFTemp[] = "(nome LIKE '%" . addslashes($caractere) . "%')";
            }

            $where .= empty($whereFTemp) ? "" : " and (" . implode(' and ', $whereFTemp) . ")";
        }

        $revendas = new unidadeModel();
        $lista = $revendas->consultaUnidadeAjax(null, ['codigo' => '', "concat(codigo, ' - ', nome) nome" => ''], null, null, $where, null, 'nome asc', null);

        echo json_encode($lista);
    }

    public function getClientes()
    {
        $filtroPesquisa = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"])['nome'];
        $limite = 10;

        $where = "ativo = 1 and codigo > 0";

        if ($filtroPesquisa != '')
        {
            $caracteres = explode(' ', $filtroPesquisa);
            $whereFTemp = [];

            foreach ($caracteres as $caractere)
            {
                $whereFTemp[] = "(nome LIKE '%" . addslashes($caractere) . "%')";
            }

            $where .= empty($whereFTemp) ? "" : " and (" . implode(' and ', $whereFTemp) . ")";
            $limite = null;
        }

        $clientes = new clienteModel();
        $lista = $clientes->consultaCliente(null, ['codigo' => '', 'concat(codigo, \' - \', nome) nome' => ''], null, null, $where, null, 'nome asc', $limite);

        echo json_encode($lista);
    }

    public function getClienteCodigo()
    {
        $filtroPesquisa = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"])['codigo'];
        $limite = 10;
        $where = "ativo = 1";

        if ($filtroPesquisa != 0)
        {
            $where .= " and codigo = " . $filtroPesquisa;
            $limite = null;
        }

        $clientes = new clienteModel();
        $lista = $clientes->consultaCliente(null, ['codigo' => '', 'nome' => ''], null, null, $where, null, 'nome asc', $limite);

        echo json_encode($lista);
    }

    public function getClienteParticipacao()
    {
        $filtroPesquisa = $this->getQueryStrinParametro($_SERVER['"REQUEST_URI"'])['nome'];
        $where = "ativo = 1 and codigo > 0";

        if ($filtroPesquisa != '')
        {
            $caracteres = explode(' ', $filtroPesquisa);
            $whereFTemp = [];

            foreach ($caracteres as $caractere)
            {
                $whereFTemp[] = "(nome LIKE '%" . addslashes($caractere) . "%')";
            }

            $where .= empty($whereFTemp) ? "" : " and (" . implode(' and ', $whereFTemp) . ")";
        }

        $clientes = new clienteModel();
        $lista = $clientes->consultaCliente(null, ['codigo' => '', 'concat(codigo, \' - \', nome) nome' => ''], null, null, $where, null, 'nome asc', null);
        echo json_encode($lista);
    }

    public function uploadImgGestaoProjeto()
    {
        $nomeArquivo = date("ymdhis") . rand(0, 999) . $_FILES['file']['name'];

        $aws = new awsHelper();
        $aws->setNomeArquivo($nomeArquivo);
        $aws->setNomeBucket('portal.producao/gestaoProjetos');
        $aws->setFile($_FILES['file']['tmp_name']);
        $aws->setVisibilidade('public-read');
        $aws->subir();

        $urlArquivo = "https://s3-sa-east-1.amazonaws.com/portal.producao/gestaoProjetos/{$nomeArquivo}";

        echo json_encode(['link' => $urlArquivo]);
    }

    public function getEstados()
    {
        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        echo json_encode($listaEstado);
    }

    public function getEstadosSigla()
    {
        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, ['codigo' => '', 'sigla as nome' => '',], null, null, null, null, null, null);
        echo json_encode($listaEstado);
    }

    public function getCidades()
    {
        $uf = $this->GetParam('uf');
        $cidadeModel = new cidadeModel();
        $listacidade = $cidadeModel->consultaCidade(null, null, null, null, "codigo_uf = {$uf}", null, null, null);
        echo json_encode($listacidade);
    }

    public function getRegiao()
    {
        $estado = new estadoModel();
        $listaEstadoRegiao = $estado->consultaEstadoRegiao(null, ['regiao as codigo' => '', 'regiao as nome' => ''], null, null, null, 'group by regiao', null, null);
        echo json_encode($listaEstadoRegiao);
    }

    public function getEstadosRegiao()
    {
        $regiao = $this->GetParam('regiao');
        $where = "codigo > 0 and regiao = '{$regiao}'";
        $estado = new estadoModel();
        $listaEstadoRegiao = $estado->consultaEstadoRegiao(null, null, null, null, $where, null, null, null);
        echo json_encode($listaEstadoRegiao);
    }

    public function getUnidade()
    {
        $revendas = new unidadeModel();
        $lista = $revendas->consultaUnidade(null, ['codigo' => '', "concat(codigo ,' - ', nome) as nome" => ""], null, null, "status = 1", null, 'nome asc', null);
        echo json_encode($lista);
    }

    public function getgrupoatendimento()
    {
        $grupoAtendimento = new grupoAtendimentoModel();

        $listaGrupoAtendimento = $grupoAtendimento->consultaGrupoAtendimento(null, null, null, null, "grupoAtendimento.cod_pessoa_entidade = {$_SESSION['dataEntidade'][0]['codigoPessoaEmpresa']}", "AND grupoAtendimento.status = 1", null, null);

        echo json_encode($listaGrupoAtendimento);
    }

    public function getRelease()
    {
        $id = $this->GetParam('seleciona');
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $where = "id_entidade =" . $codigoPessoaEntidadeAtendente . ' and ativo = 1';

        if ($id != '-1')
        {
            $where .= " and id_status_release = " . intval($id);
        }

        $release = new releaseModel();
        $lista = $release->getreleaseajax(null, ['codigo' => '', 'nome' => ''], null, null, $where, null, 'codigo asc', null);
        echo json_encode($lista);
    }

    public function getReleasePopulaNaPaginaDeSolicitacao()
    {
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $where = "id_entidade =" . $codigoPessoaEntidadeAtendente . ' and ativo = 1 and id_status_release = 3';

        $release = new releaseModel();
        $lista = $release->getreleaseajax(null, ['codigo' => '', 'nome' => ''], null, null, $where, null, 'codigo asc', null);
        echo json_encode($lista);
    }

    public function getProjetoPopulaNaPaginaDeSolicitacao()
    {
        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $where = "id_entidade =" . $codigoPessoaEntidadeAtendente . ' and ativo = 1';

        $projeto = new projetoModel();
        $lista = $projeto->lista(null, ['codigo' => '', 'nome' => ''], null, null, $where, null, 'codigo asc', null);
        echo json_encode($lista);
    }

    public function getcontabilidadeCliente()
    {
        $conversao = new conversaoHelper();

        $contabilidadeValor = base64_decode($this->GetParam('cont'));
        $contabilidadeValorBuscar = $conversao->soNumero($contabilidadeValor);

        $where = "LIMPA_CPF_CNPJ(contabilidade.cnpjCpf) = '{$contabilidadeValorBuscar}' and contabilidade.status = 1 and contabilidade.codigo != 0";

        $contabilidade = new contabilidadeModel();
        $lista = $contabilidade->consultaContabilidadeTabela(null, ['codigo' => '', "concat(cnpjCpf,' - ',nome) as nome" => ""], null, null, $where, null, null, null);

        echo json_encode($lista);
    }

    // public function getEstadosGestor()
    // {
    //     $estado = new estadoModel();
    //     $listaEstado = $estado->consultaEstado(null, ["codigo" => "", "nome" => ""], null, null, null, null, null, null);
    //     echo json_encode($listaEstado);
    // }

    public function getEstadosGestor() 
    { 
        $estado = new estadoModel(); 
        $listaEstado = $estado->consultaEstado(null, ["codigo" => "", "nome" => ""], null, null, null, null, null, null);
        
        // Adiciona a opção "Selecione estado" no início da lista
        array_unshift($listaEstado, [
            "codigo" => "", 
            "nome" => "Selecione estado"
        ]);
        
        // Retorna a lista com a opção adicional em formato JSON
        echo json_encode($listaEstado); 
    }
    

    public function getCidadesGestor()
    {
        $uf = $this->GetParam('uf');
        $cidadeModel = new cidadeModel();
        $listacidade = $cidadeModel->consultaCidade(null, ["codigo" => "", "nome" => ""], null, null, 'codigo_uf = ' . $uf, null, null, null);
        echo json_encode($listacidade);
    }

    public function getCargosGestor()
    {
        $listaCargo = new cargoModel();
        $lista = $listaCargo->consultaCargo(null, ["codigo" => "", "nome" => ""], null, null, 'status = 1', null, null, null);
        echo json_encode($lista);
    }

    public function getTipoDocumentoFuncionario()
    {
        $listaDocumento = new tiposDocumentosFuncionarioGestorModel();
        $lista = $listaDocumento->consulta(null, ["codigo" => "", "nome" => ""], null, null, 'status = 1', null, null, null);
        echo json_encode($lista);
    }

    public function getEntidadeGestor()
    {
        $tipoEntidade = new tipoEntidadeModel();
        $lista = $tipoEntidade->consultaTipoEntidade(null, ["codigo" => "", "nome" => ""], null, null, 'codigo != 5 and status = 1', null, null, null);
        echo json_encode($lista);
    }

    public function getTipoEntidadeGestor()
    {
        $tipoEntidade = $this->GetParam('tipoEntidade');

        if ($tipoEntidade == 1)
        {
            $tabela = 'unidade';
            $codicional = 'codigo >= 1';
            $and = 'AND status = 1';
        }
        elseif ($tipoEntidade == 2)
        {
            $tabela = 'cliente';
            $codicional = 'codigo >= 1';
            $and = 'AND ativo = 1';
        }
        elseif ($tipoEntidade == 3)
        {
            $tabela = 'contabilidade';
            $codicional = 'codigo >= 1';
            $and = 'AND status = 1';
        }
        elseif ($tipoEntidade == 4)
        {
            $tabela = 'parceiro';
            $codicional = 'codigo >= 1';
            $and = 'AND status = 1';
        }

        $listageral = new Model;
        $lista = $listageral->read(null, ["codigo" => "", "nome" => ""], $tabela, null, $codicional, $and, null, null);

        echo json_encode($lista);
    }

    // Ricardo e Thiago
    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    public static function requestService(
        $url_request = '',
        $method = 'GET',
        $data_request = [],
        $header_request = [],
        $timeout = 30,
        $max_redirects = 10
    )
    {
        try
        {
            $service = new serviceCurlHelper();

            return $service->request($url_request, $method, $data_request, $header_request, $timeout, $max_redirects);
        }
        catch (\Exception $e)
        {
            return $e;
        }
    }
    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    // "CGC_CPF" => '03165278156',
    public function buscarCpfCnpj()
    {
        $cpfCnpj = $this->GetParam('cpfCnpj');

        $conversao = new conversaoHelper();
        $cpfCnpjNumber = $conversao->soNumero($cpfCnpj);
        $dados = [
            "CGC_CPF" => $cpfCnpjNumber,
            "TOKEN" => '5b76dd89e829f6ce1944a4d2a32b32cf',
            "JSON" => 'true'
        ];

        $urlEcliente = model::configuracao()['urlApi']['ApiEcliente'];
        $urlEcliente = trim($urlEcliente, '?') . '?' . http_build_query($dados);
        $resultado = self::requestService($urlEcliente, 'GET');
        print($resultado);
    }

    public function buscaCEP()
    {
        if (!isset($_POST['cep']) || empty($_POST['cep']))
        {
            $this->setAlertMsg(retornoProcessoHelper::erro("", "O CEP não foi informado"));
            exit;
        }

        $curlHelper = new serviceCurlHelper();
        $result = $curlHelper->request("https://viacep.com.br/ws/{$_POST['cep']}/json");
        print($result);
    }

    public function gestaoCidadePortal()
    {
        $retorno = [
            "cidadeCodigo" => null,
            "estadoCodigo" => null,
        ];

        if (!empty($_POST['estado']))
        {
            $estadoModel = new estadoModel();
            $listaEstado = $estadoModel->consultaEstado(null, ["codigo" => ""], null, null, "sigla = '" . $_POST["estado"] . "'", null, null, null);
            $retorno["estadoCodigo"] = (count($listaEstado) > 0) ? $listaEstado[0]["codigo"] : null;

            if (!empty($_POST['cidadeNome']) && !empty($_POST['cidadeIbge']))
            {
                $cidadeNome = $_POST['cidadeNome'];
                $whereFiltroCidade = "codigo_uf = {$retorno['estadoCodigo']} AND (nome LIKE '%{$cidadeNome}%' OR codigo_ibge = {$_POST['cidadeIbge']})";

                $cidadeModel = new cidadeModel();
                $listacidade = $cidadeModel->consultaCidade(null, ["codigo" => ""], null, null, $whereFiltroCidade, null, null, null);

                if (count($listacidade) > 0)
                {
                    $retorno["cidadeCodigo"] = $listacidade[0]["codigo"];
                }
                else
                {
                    try
                    {
                        $conversao = new conversaoHelper();
                        $codigoCidade = $cidadeModel->codigoMax("cidade") + 1;
                        $cidadeModel->insert(null, [
                            "codigo" => $codigoCidade,
                            "codigo_loja" => 0,
                            "codigo_rota" => 0,
                            "nome" => $cidadeNome,
                            "codigo_uf" => $retorno["estadoCodigo"],
                            "codigo_ibge" => $conversao->soNumero($_POST['cidadeIbge'])
                        ]);

                        $retorno["cidadeCodigo"] = $codigoCidade;
                    }
                    catch (\Exception $e)
                    {
                    }
                }
            }
        }

        echo json_encode($retorno);
    }

    public function getDepartamento()
    {
        $pessoa = new pessoaModel();
        $listaPessoa = $pessoa->consultaInfoEmpresa("pessoa.codigo_entidade = " . $_SESSION['dataEntidade'][0]['codigoEntidade'] . " and pessoa.tipo_entidade = " . $_SESSION['dataEntidade'][0]['tipo_entidade']);

        $departamento = new departamentoModel();
        $listaDepartamento = $departamento->consultaDepartamento(null, null, null, null, 'departamento.cod_pessoa_entidade = ' . $listaPessoa[0]["codigo"], null, null, null);

        echo json_encode($listaDepartamento);
    }

    public function getCidadesPorRevenda()
    {
        $representante = new representantesModel();
        $codigoUnidade = $this->GetParam("unidade");
        $listaCidades = $representante->getCidades(null, ["cidade.codigo codigo" => "", "cidade.nome nome" => ""], null, null, "unidade.codigo = $codigoUnidade", "GROUP BY cidade.codigo", null, null);
        echo json_encode($listaCidades);
    }
}
