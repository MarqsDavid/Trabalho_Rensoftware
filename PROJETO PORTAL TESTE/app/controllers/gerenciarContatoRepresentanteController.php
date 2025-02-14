<?php

class gerenciarContatoRepresentante extends Controller
{

    public function index_Action()
    {
        $this->VerificaAcao(1);
    }

    public function impressao()
    {

        $contato = new model();
        $listaContato = $contato->read(null, null, "contato", null, "contato.tipo_contato = 2", "AND contato.email != ''", "contato.codigo ASC", null);

        $dados['listaContato'] = $this->queryUnique($listaContato, 'email');


        $this->view('dataImpressaoContato', $dados);


    }

    public function fichaAnalise()
    {

        $contato = new contatoModel();
        $dados['contato'] = $contato->consultaContatoFicha(null, null, null, null, 'token = "' . $this->getParam('token') . '"', null, null, null);

        $ficha = new fichaAnaliseRepresentanteModel();
        $fichaPronta = $ficha->consultaFicha(null, null, null, null, 'tokenRepresentante = "' . $this->getParam('token') . '"', null, null, null);

        if ($fichaPronta[0]['conteudo'] != '')
        {
            $dados['modeloFicha'] = $fichaPronta[0];
        }
        else
        {
            $db = new modeloDocumentoModel();
            $documento = $db->consultaModeloDocumento(null, null, null, null, 'nome = "fichaAnaliseNovaRevenda"', null, 'codigo DESC', 1);
            $dados['modeloFicha'] = base64_decode($documento[0]['html']);
            $dados['modeloFicha']['conteudo'] = $dados['modeloFicha'];
        }

        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        $dados['listaEstado'] = $listaEstado;

        $this->view('fichaAnalise', $dados);
    }

    public function gravaFichaAnalise()
    {

        if ($_POST['nome'] == "")
        {
            echo "/Preencha o campo Nome!";
            exit;
        }

        if ($_POST['email'] == "")
        {
            echo "/Preencha o campo E-mail!";
            exit;
        }

        if ($_POST['telefone'] == "")
        {
            echo "/Preencha o campo Telefone!";
            exit;
        }

        if ($_POST['estado'] == "")
        {
            echo "/Favor selecione o estado!";
            exit;
        }

        if ($_POST['cidade'] == "" || $_POST['cidade'] == 0)
        {
            echo "/Favor selecione a cidade!";
            exit;
        }

        $ficha = new fichaAnaliseRepresentanteModel();
        $fichaAtual = $ficha->consultaFicha(null, null, null, null, 'tokenRepresentante = "' . $this->getParam('token') . '"', null, null, null);
        if (count($fichaAtual) > 0)
        {
            $ficha->update(null, array('data_alt' => $this->DataHora(),
                'conteudo' => $_POST['conteudoFicha']
            ), 'tokenRepresentante = "' . $this->getParam('token') . '"'
            );
        }
        else
        {
            $ficha->insert(null, array('data_cad' => $this->DataHora(),
                'tokenRepresentante' => $this->getParam('token'),
                'conteudo' => $_POST['conteudoFicha'],
                'status' => 1
            ));
        }

        $contato = new contatoModel();
        $dadosJson = $contato->consultaContatoAll(null, array('contato.codigo' => '', 'contato.email' => '', 'contato.dados' => ''), null, null, 'token = "' . $this->getParam('token') . '"', null, null, null);

        $decodifica = json_decode($dadosJson[0]['dados'], true);

        if ($decodifica[0]['nome'] != $_POST['nome'])
        {
            $nome = $_POST['nome'];
        }
        elseif ($decodifica[0]['nome'] == $_POST['nome'])
        {
            $nome = $decodifica[0]['nome'];
        }

        if ($decodifica[0]['email'] != $_POST['email'])
        {
            $email = $_POST['email'];
        }
        elseif ($decodifica[0]['email'] == $_POST['email'])
        {
            $email = $decodifica[0]['email'];
        }

        if ($decodifica[0]['telefone'] != $_POST['telefone'])
        {
            $telefone = $_POST['telefone'];
        }
        elseif ($decodifica[0]['telefone'] == $_POST['telefone'])
        {
            $telefone = $decodifica[0]['telefone'];
        }

        if ($decodifica[0]['estado'] != $_POST['estado'])
        {
            $estado = $_POST['estado'];
        }
        elseif ($decodifica[0]['estado'] == $_POST['estado'])
        {
            $estado = $decodifica[0]['estado'];
        }

        if ($decodifica[0]['cidade'] != $_POST['cidade'])
        {
            $cidade = $_POST['cidade'];
        }
        elseif ($decodifica[0]['cidade'] == $_POST['cidade'])
        {
            $cidade = $decodifica[0]['cidade'];
        }

        $consultaCidadeEstado = new model();
        $buscaCidade = $consultaCidadeEstado->read(null, array('nome' => ''), 'cidade', null, 'codigo =' . $cidade, null, null, null);
        $buscaUf = $consultaCidadeEstado->read(null, array('sigla' => ''), 'uf', null, 'codigo =' . $estado, null, null, null);


        $jsonCodificado[] = array('nome' => $nome,
            'email' => $email,
            'telefone' => $telefone,
            'assunto' => $decodifica[0]['assunto'],
            'mensagem' => $decodifica[0]['mensagem'],
            'anexo' => $decodifica[0]['anexo'],
            'produto' => $decodifica[0]['produto'],
            'cidade' => $buscaCidade[0]['nome'],
            'estado' => $buscaUf[0]['sigla']);

        $contato->update(null, array('data_alt' => $this->DataHora(),
            'nome' => $_POST['nome'],
            'email' => $_POST['email'],
            'telefone' => $_POST['telefone'],
            'codigo_estado' => $_POST['estado'],
            'codigo_cidade' => $_POST['cidade'],
            'dados' => json_encode($jsonCodificado),
        ), 'token = "' . $this->getParam('token') . '"'
        );

        $dadosCaanditatoRevenda = '
                    <p>Nome: <strong>' . $nome . '</strong></p>
                    <p>E-mail: <strong>' . $email . '</strong></p>
                    <p>Telefone: <strong>' . $telefone . '</strong></p>
                    <p>Cidade: <strong>' . $buscaCidade[0]['nome'] . ' - ' . $buscaUf[0]['sigla'] . '</strong></p>';

        $dbAtividadeContato = new atividadeContatoModel();
        $dataMod = array(
            array(
                "nome" => $_SESSION['dataEntidade'][0]['nome'],
                "email" => $this->auth->userData('email'),
                "cidade" => $_SESSION['dataEntidade'][0]['nomeCidadeFuncionario'],
                "estado" => $_SESSION['dataEntidade'][0]['siglaEstatoFuncionario']
            )
        );

        $dbAtividadeContato->insert(null,
            array(
                "data_cad" => $this->DataHora(),
                "codigo_contato" => $dadosJson[0]["codigo"],
                "tipo_atividade" => 2,
                "email" => $dadosJson[0]["codigo"],
                "email_mod" => $this->auth->userData('email'),
                "dados_mod" => json_encode($dataMod, JSON_UNESCAPED_UNICODE),
                "titulo" => "Ficha Representante",
                "descricao" => "Alterou a ficha representante {$dadosCaanditatoRevenda}",
                "codigo_status" => 16,
                "status_visivil" => 1,
                "status" => 1,
                "token_contato" => $this->getParam('token')
            )
        );

        echo "!1/Cadastro efetuado com sucesso!";
    }

    public function restauraModelo()
    {

        $db = new modeloDocumentoModel();
        $documento = $db->consultaModeloDocumento(null, null, null, null, 'nome = "fichaAnaliseNovaRevenda"', null, 'codigo DESC', 1);
        $modeloFicha = base64_decode($documento[0]['html']);

        $_SESSION['templateFichaRepresentante'] = $modeloFicha;
        $url = getallheaders()['Referer'];
        header('location: ' . $url . '');
    }

    public function uploadArquivo()
    {

        $url = getallheaders()['Referer'];
        if ($_FILES['arquivo']['name'][0] == '')
        {
            header('location: ' . $url . '/ac/2/msg/Favor selecione pelo menos um arquivo!/status/0/');
            exit;
        }

        $anexo = new anexoContatoModel();

        $bucket = model::configuracao();

        require(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');

        foreach ($_FILES['arquivo']['tmp_name'] as $keyArquivo => $valueArquivo)
        {

            $nomeAnexo = $this->converteData->DataMilisegundos('dmyi') . $_FILES['arquivo']['name'][$keyArquivo];
            $nomeAnexo = str_replace(" ", "_", $nomeAnexo);

            $nome = $nomeAnexo;
            $arquivo = $valueArquivo;

            //grava no banco informações do arquivo que foi enviado
            $anexo->insert(null, array('dataCad' => $this->DataHora(),
                'tamanho' => $_FILES['arquivo']['size'][$keyArquivo],
                'arquivo' => $nome,
                'tokenRepresentante' => $this->GetParam('token'),
                'status' => 1
            ));

            $aws = new apiAws();
            $aws->upload($arquivo, $nome, $bucket['bucketAction']['anexoPedido'], 'privado');
        }

        header('location: ' . $url . '/ac/2/msg/Arquivo anexado com sucesso!/status/1/');

    }

    public function consultaAnexo()
    {

        $anexo = new anexoContatoModel();
        $itens = $anexo->consultaAnexo(null, null, null, null, 'status = 1 and tokenRepresentante = "' . $_POST['filtro'] . '"', null, null, null);

        echo json_encode($itens);
    }

    public function verAnexo()
    {

        require(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');

        $aws = new apiAws();
        $aws->download($this->getParam('arquivo'), model::configuracao()['bucketAction']['anexoPedido'], 10);
    }

    public function removeAnexo()
    {
        $anexo = new anexoContatoModel();
        $anexo->update(null, array('status' => 0), 'codigo = ' . $this->GetParam('codigo'));

        $url = getallheaders()['Referer'];
        header('location: ' . $url . '/ac/2/msg/Arquivo excluído com sucesso!/status/1/');
    }

}