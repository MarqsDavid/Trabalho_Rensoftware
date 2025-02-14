<?php

class parceiro extends Controller
{
    public function index_Action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI'])['filtroParceiro'];

        if ($filtro != [])
        {
            $whereF = "parceiro.codigo > 0";

            if ($filtro["codigo"] != '')
            {
                $whereF .= " AND parceiro.codigo = {$filtro[codigo]}";
            }
            else
            {
                if ($filtro["nome"] != "")
                {
                    $caracteres = explode(' ', $filtro['nome']);
                    $whereFTemp = '';

                    foreach ($caracteres as $caractere)
                    {
                        $whereFTemp[] = "(parceiro.nome LIKE '%" . addslashes($caractere) . "%')";
                    }
                    $whereF .= " AND (" . implode(' AND ', $whereFTemp) . ")";
                }

                if ($filtro["estado"] != -1)
                {
                    $whereF .= " AND uf.codigo = {$filtro[estado]}";

                    if ($filtro["cidade"] != -1)
                    {
                        $whereF .= " AND cidade.codigo = {$filtro[cidade]}";
                    }
                }

                if ($filtro["status"] != -1)
                {
                    $whereF .= " AND parceiro.status = {$filtro[status]}";
                }
            }
        }
        else
        {
            $whereF = "parceiro.codigo = -1";
        }

        $parceiro = new parceiroModel();
        $listaParceiro = $parceiro->consultaParceiroLista(null, null, null, null, $whereF, null, "parceiro.nome ASC", 20);
        $dados['listaParceiro'] = $listaParceiro;

        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        $dados['listaEstado'] = $listaEstado;

        $this->View('dataParceiro/dataParceiro', $dados);
    }

    public function novo()
    {
        $this->View('dataParceiro/novo');
    }

    public function gravar()
    {
        $geraTokem = new conversaoHelper();
        $token = $geraTokem->GeraToken();

        $codigoParceiroMax = $this->codigoMax('parceiro') + 1;

        $parceiro = new parceiroModel();
        $inserido = $parceiro->insert(null, [
            'codigo' => $codigoParceiroMax,
            'nome' => $_POST['nome_parceiro'],
            'cnpjCpf' => $_POST['cpf_parceiro'],
            'endereco' => $_POST['endereco_parceiro'],
            'bairro' => $_POST['bairro_parceiro'],
            'codCidade' => $_POST['cidade_parceiro'],
            'email' => $_POST['email_parceiro'],
            'percentualComicao' => 20,//$_POST['comissaoIndicacao_parceiro'],
            'tipo_pessoa' => 1,
            'imagem_pessoa' => '',
            'data_cad' => date('Y-m-d H:i:s'),
            'token' => $token,
            'status' => 1,
        ]);

        $parceiroUnidade = new permissaoParceiroModel();
        $parceiroUnidade->insert(null, [
            "codigo_representacao" => $_POST['unidade_parceiro'],
            "codigo_parceiro" => $codigoParceiroMax,
        ]);

        $pessoa = new pessoaModel();
        $pessoa->insert(null, [
            'data_cad' => date('Y-m-d H:i:s'),
            'codigo_entidade' => $codigoParceiroMax,
            'token_entidade' => $token,
            'tipo_entidade' => 4,
            'status' => 1,
        ]);

        $criarNovoUsuario = new authHelper();
        $criarNovoUsuario->criarUsuario(
            4,                           // 1  - tipo_entidade
            23,                          // 2  - tipo_usuario
            $codigoParceiroMax,          // 3  - empresa
            $_POST['email_parceiro'],    // 4  - email
            null,                        // 5  - funcionario
            6,                           // 6  - codigoCargo
            $_POST['nome_parceiro'],     // 7  - nome
            $_POST['bairro_parceiro'],   // 8  - bairro
            "",                          // 9  - cep
            $_POST['endereco_parceiro'], // 10 - endereco
            $_POST['cpf_parceiro'],      // 11 - cpfCnpj
            "",                          // 12 - telefone
            "",                          // 13 - celular
            "",                          // 14 - observacao
            $_POST['unidade_parceiro']   // 15 - unidade
        );

        $url = $_SERVER['HTTP_REFERER'];
        $this->setAlertMsg(retornoProcessoHelper::sucesso(null, null, $url));
    }

    public function editar()
    {
        $parametro = $this->descriptografaParametro($this->GetParam('parceiro'));
        $where = "parceiro.codigo > 0 and parceiro.codigo = " . $parametro;

        $parceiro = new parceiroModel();
        $listaParceiro = $parceiro->consultaParceiroAll(null, null, null, null, $where, null, null, null);
        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);

        $whereCidade = "cidade.codigo = " . $listaParceiro[0]['codCidade'];
        $cidade = new cidadeModel();
        $listaCidade = $cidade->consultaCidadeUf(null, null, null, null, $whereCidade, null, null, null);
        $listaCidadeUf = $cidade->consultaCidade(null, null, null, null, 'codigo_uf = ' . $listaCidade[0]['codigo_uf'], null, null, null);

        $unidadeM = new unidadeModel();
        $unidadesAtivas = $unidadeM->consultaUnidadeAtivas();

        $dados['parceiro'] = $listaParceiro;
        $dados['estados'] = $listaEstado;
        $dados['cidades'] = $listaCidadeUf;
        $dados['unidades'] = $unidadesAtivas;

        $this->View('dataParceiro/editar', $dados);
    }

    public function atualizar()
    {
        $parametro = $this->descriptografaParametro($this->GetParam('parceiro'));
        $where = "parceiro.codigo > 0 and parceiro.codigo = " . $parametro;

        $ver = new verificaModel();
        $resEmail = $ver->ValidaEmail($_POST['email_parceiro']);
        if ($resEmail == false)
        {
            $this->setAlertMsg(retornoProcessoHelper::erro(null, 'E-mail inválido!'));
            exit;
        }

        $parceiro = new parceiroModel();
        $parceiro->update(null, [
            "nome" => $_POST['nome_parceiro'],
            "cnpjCpf" => $_POST['cpf_parceiro'],
            "email" => $_POST['email_parceiro'],
            "endereco" => $_POST['endereco_parceiro'],
            "bairro" => $_POST['bairro_parceiro'],
            "codCidade" => $_POST['cidade_parceiro'],
            "percentualComicao" => 20,//$_POST['comissaoIndicacao_parceiro'],
            "status" => $_POST['status_parceiro'],
        ], $where);

        $funcionario = new funcionarioModel();
        $funcionario->update(null, [
            "codigo_representacao" => $_POST['unidade_parceiro'],
        ], "codigo_parceiro = " . $parametro);

        $parceiroUnidade = new permissaoParceiroModel();
        $parceiroUnidade->update(null, [
            "codigo_representacao" => $_POST['unidade_parceiro'],
        ], "codigo_parceiro = " . $parametro);

        $url = $_SERVER['HTTP_REFERER'];
        $this->setAlertMsg(retornoProcessoHelper::sucesso(null, null, $url));
    }

    public function excluir()
    {
        $parceiro = new parceiroModel();
        $parceiro->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "email" => $this->getParam('email') . "E" . date('ydmHis'),
                "status" => 2,
            ),
            "codigo =" . $this->getParam('cod')
        );

        $pessoaParceiro = new pessoaModel();
        $pessoaParceiro->update(
            null,
            [
                "status" => 2,
            ],
            "codigo_entidade = " . $this->getParam('cod')
        );

        $dbF = new funcionarioModel();
        $listaParcas = $dbF->consultaUnicoFuncionario(null, null, null, null, " funcionario.codigo_parceiro = {$this->getParam('cod')}", null, null, null);

        $delCodigosParca = [];
        foreach ($listaParcas as $value)
        {
            $delCodigosParca[] = $value['codigo'];

            $dbF->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "email" => $value['email'] . "E",
                    "status" => 2,
                ),
                "codigo_parceiro = " . $this->getParam('cod')
            );
        }

        $codigosFuncionarios = implode(',', $delCodigosParca);
        $db = new usuarioModel();
        $listaUsuarios = $db->consultaUsuarioAll(null, null, null, null, " usuario.codigo_funcionario in ({$codigosFuncionarios})", null, null, null);

        foreach ($listaUsuarios as $value)
        {
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "email" => $value['email'] . "E" . date('ydmHis'),
                    "status" => 2,
                ),
                " codigo = " . $value['codigo']
            );
        }

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'EXCLUSSÃO DE CADASTRO', $acao = 'EXCLUIU CADASTRO DO USUÁRIO CÓDIGO: ' . $this->getParam('cod'));

        echo "!3/Exclusão efetuada com sucesso!";
    }
}
