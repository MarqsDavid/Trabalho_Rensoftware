<?php

class contaBancaria extends Controller
{
    public function index_Action()
    {
        $filtroConta = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $status = !empty($filtroConta) ? $filtroConta["status"] : "1";
        $wherePadrao = "contaBancaria.codigo > 0 AND contaBancaria.status = {$status}";

        if ($filtroConta['nome'] != '') {
            $caracteres = explode(' ', trim($filtroConta["nome"]));
            $whereFTemp = [];

            foreach ($caracteres as $caractere) {
                $whereFTemp[] = "contaBancaria.titular LIKE '%" . addslashes($caractere) . "%'";
            }

            $wherePadrao .= empty($whereFTemp) ? "" : " and (" . implode(' and ', $whereFTemp) . ") or contaBancaria.status = '{$status}' and contaBancaria.titular LIKE '%" . trim($filtroConta['nome']) . "%'";
        }

        $contaBancariaLista = new contaBancariaModel();
        $dados['contaBancariaLista'] = $contaBancariaLista->consultaContaBancaria(null, null, null, null, $wherePadrao, null, null, 25);

        $this->view('Gestor/contaBancaria/index', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();
        $helperValidator = new conversaoHelper();

        if (empty($_POST['titularConta'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Titular está vazio", 4000)->camposErros(['titularConta',])->toastShow();
            exit;
        }

        if (empty($_POST['titularAgencia'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Agência está vazio", 4000)->camposErros(['titularAgencia',])->toastShow();
            exit;
        }

        if (empty($_POST['titularContaConta'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Conta está vazio", 4000)->camposErros(['titularContaConta',])->toastShow();
            exit;
        }

        if (empty($_POST['titularBanco'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Banco está vazio", 4000)->camposErros(['titularBanco',])->toastShow();
            exit;
        }

        if (empty($_POST['cpf_cnpj'])) {
            echo $gestorsession->toastErro("Atenção", "O campo CNPJ está vazio", 4000)->camposErros(['cpf_cnpj',])->toastShow();
            exit;
        }

        $validaCnpjCpfResponsavel = new validaCnpjCpfHelper($_POST['cpf_cnpj']);

        if ($validaCnpjCpfResponsavel->valida() != true) {
            echo $gestorsession->toastErro('Atenção', "O campo CNPJ está inválido", 4000)->camposErros(['cpf_cnpj',])->toastShow();
            exit;
        }

        if (empty($_POST['carteiraBancaria'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Carteira Bancária está vazio", 4000)->camposErros(['carteiraBancaria',])->toastShow();
            exit;
        }

        if ($_POST['titularBanco'] == 1) // Banco do Brasil
        {
            if (empty($_POST['numeroConvenio'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Número Convênio está vazio", 4000)->camposErros(['numeroConvenio',])->toastShow();
                exit;
            }

            if (empty($_POST['sequenciaNossoNumero'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Sequência Nosso Número está vazio", 4000)->camposErros(['sequenciaNossoNumero',])->toastShow();
                exit;
            }

            if (empty($_POST['ChaveAplicacao'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Developer_application_key está vazio", 4000)->camposErros(['ChaveAplicacao',])->toastShow();
                exit;
            }

            if (empty($_POST['ClientId'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Client ID Nosso Número está vazio", 4000)->camposErros(['ClientId',])->toastShow();
                exit;
            }

            if (empty($_POST['ClientSecret'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Client Secret Nosso Número está vazio", 4000)->camposErros(['ClientSecret',])->toastShow();
                exit;
            }
        }

        // verificação se e uma conta sicoob 
        if ($_POST['numeroConta'] == 756) {

            $cpfCnpj = $_POST['cpf_cnpj'];
            $cnpjCpfFormatado = $helperValidator->soNumero($cpfCnpj);

            if (empty($_POST['senhaCertificado'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Senha certificado está vazio", 4000)->camposErros(['senhaCertificado',])->toastShow();
                exit;
            }

            // O arquivo foi enviado com sucesso, verifica se o tamanho do arquivo é maior que zero
            if ($_FILES['arquivo']['size'] > 0) {
                $nomeArquivo = $_FILES['arquivo']['name'];
                $caminhoTemporario = $_FILES['arquivo']['tmp_name'];

                //$nomerCertificado = hash_hmac('sha256', $nomeArquivo, 'secret_key') . '.pfx';
                $nomerCertificado = crc32($nomeArquivo). '.pfx';
                //caminho para fazer o upload temporario do arquivo para fazer o envio para api 
                $diretorioDestino  = 'public/banner/';

                $caminhoCompleto = $_SERVER['DOCUMENT_ROOT'] . $diretorioDestino . $nomerCertificado;

                $extensaoArquivo = strtolower(pathinfo($nomerCertificado, PATHINFO_EXTENSION));

                //Verifica se a extensão do arquivo é válida
                $extensoesValidas = array('pfx');
                if (!in_array($extensaoArquivo, $extensoesValidas)) {
                    echo $gestorsession->toastErro("Atenção", "O arquivo enviado não é válido. Só é permitido arquivos com as extensões: " . implode(", ", $extensoesValidas), 4000)->camposErros(['arquivo',])->toastShow();
                    exit;
                }

                if (move_uploaded_file($caminhoTemporario, $caminhoCompleto)) {
                    // Verificação do sucesso da operação e exibição de mensagens
                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                        CURLOPT_URL => 'https://apicobrancarennovasegura.rensoftware.com.br/api/configuracao/SalvarCertificado',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS => array(
                            'cnpj' => $cnpjCpfFormatado,
                            'certificado' => new CURLFILE($caminhoCompleto) // Envia o arquivo movido
                        ),
                    ));

                    $response = curl_exec($curl);

                    // Decodifica a resposta JSON em um array associativo
                    $responseData = json_decode($response, true);

                    $msgRetorno = isset($responseData["msgRetorno"]) ? $responseData["msgRetorno"] : "Erro ao fazer upload do certificado na api";

                    if ($response === false || $responseData["status"] === false) {
                        echo $gestorsession->toastErro("Atenção", $msgRetorno, 4000)->toastShow();
                        exit;
                    }
                    curl_close($curl);

                    //faz a exclusao do arquivo da pasta 
                    unlink($caminhoCompleto);
                } else {
                    echo $gestorsession->toastErro("Atenção", "Erro ao fazer o upload do certificado", 4000)->toastShow();
                    exit;
                }
            } else {
                echo $gestorsession->toastErro("Atenção", "O Upload do certificado e Obrigatorio.", 4000)->camposErros(['arquivo',])->toastShow();
                exit;
            }
        }

        $dadosArray = [
            'titular' => $_POST['titularConta'],
            'agencia' => $_POST['titularAgencia'],
            'conta' => $_POST['titularContaConta'],
            'codigo_banco' => $_POST['titularBanco'],
            'cpf_cnpj' => $_POST['cpf_cnpj'],
            'carteira_bancaria' => $_POST['carteiraBancaria'],
            'tipo_produto_faturamento' => $_POST['tipo_produto_faturamento'],
            'numeroConvenio' => $_POST['numeroConvenio'],
            'sequenciaNossoNumero' => $_POST['sequenciaNossoNumero'],
            'variacaoCarteiraCedente' => $_POST['variacaoCarteiraCedente'],
            'ClientId' => empty($_POST['ClientId']) ? null : $_POST['ClientId'],
            'ClientSecret' => empty($_POST['ClientSecret']) ? null : $_POST['ClientSecret'],
            'ChaveAplicacao' => empty($_POST['ChaveAplicacao']) ? null : $_POST['ChaveAplicacao'],
            'senhaCertificado' => empty($_POST['senhaCertificado']) ? null : $_POST['senhaCertificado'],
            'nomeCertificado' => $nomerCertificado,
            'status' => 1
        ];
        $contaBancaria = new contaBancariaModel();

        if ($dadosArray["tipo_produto_faturamento"] < 0) {
            $menorTipoFaturamentoConfigurado = $contaBancaria->read(null, ["MIN(tipo_produto_faturamento) AS tipo" => ""], null, null, "tipo_produto_faturamento < 0");
            $dadosArray["tipo_produto_faturamento"] = ($menorTipoFaturamentoConfigurado[0]["tipo"]) ? --$menorTipoFaturamentoConfigurado[0]["tipo"] : -1;
        }

        try {
            $contaBancaria->insert(null, $dadosArray);
            $url = $this->getEstadoUrl('/contaBancaria/index_action');

            echo $gestorsession->toastSucesso('Atenção', "Cadastrado realizado com sucesso!", 2000)->redirect($url)->toastShow();
            exit;
        } catch (PDOException $e) {
            $contaBancaria->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $contaBancaria->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function ajaxEditar()
    {
        
        $codigo = $_POST['codigoParametro'];
        $wherePadrao = "cb.codigo = {$codigo}";

        $contaBancaria = new contaBancariaModel();
        $listaCentroCusto = $contaBancaria->contaBancariaEditar(
            null,
            [
                'cb.*' => '',
                'b.nome AS nomeBanco' => '',
                'b.numero AS numeroBanco' => '',
                //'b.codigo AS codigoBanco' => ''

            ],
            "contaBancaria AS cb",
            " INNER JOIN banco as b ON cb.codigo_banco = b.codigo",
            $wherePadrao,
            null,
            null,
            null
        )[0];

        echo json_encode($listaCentroCusto);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $codigoContaBancaria = $_POST['codigoConta'];
        $cpfCnpj = $_POST['cpf_cnpj'];


        if ($_POST['tipo_produto_faturamento_editar'] >= 0 && $_POST['status'] == 0 ) {
            echo $gestorsession->toastErro("Atenção", "A conta bancaria não pode ser Inativa Conta bancária vinculada a um produto para faturamento ", 4000)->toastShow();
            exit;
        }

        if (empty($_POST['numeroConta'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Titular está vazio", 4000)->camposErros(['titularConta',])->toastShow();
            exit;
        }

        if (empty($_POST['titularAgencia'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Agência está vazio", 4000)->camposErros(['titularAgencia',])->toastShow();
            exit;
        }

        if (empty($_POST['titularContaConta'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Conta está vazio", 4000)->camposErros(['titularContaConta',])->toastShow();
            exit;
        }

        if (empty($_POST['codigoConta'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Banco está vazio", 4000)->camposErros(['titularBanco',])->toastShow();
            exit;
        }

        if (empty($_POST['cpf_cnpj'])) {
            echo $gestorsession->toastErro("Atenção", "O campo CNPJ está vazio", 4000)->camposErros(['cpf_cnpj',])->toastShow();
            exit;
        }

        $validaCnpjCpfResponsavel = new validaCnpjCpfHelper($_POST['cpf_cnpj']);
        if ($validaCnpjCpfResponsavel->valida() != true) {
            echo $gestorsession->toastErro('Atenção', "O campo CNPJ está inválido", 4000)->camposErros(['cpf_cnpj',])->toastShow();
            exit;
        }

        if (empty($_POST['carteiraBancaria'])) {
            echo $gestorsession->toastErro("Atenção", "O campo Carteira Bancária está vazio", 4000)->camposErros(['carteiraBancaria',])->toastShow();
            exit;
        }


        if ($_POST['numeroConta'] == 1) // Banco do Brasil
        {
            if (empty($_POST['numeroConvenio'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Número Convênio está vazio", 4000)->camposErros(['numeroConvenio',])->toastShow();
                exit;
            }

            if (empty($_POST['sequenciaNossoNumero'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Sequência Nosso Número está vazio", 4000)->camposErros(['sequenciaNossoNumero',])->toastShow();
                exit;
            }

            if (empty($_POST['ChaveAplicacao'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Developer_application_key está vazio", 4000)->camposErros(['ChaveAplicacao',])->toastShow();
                exit;
            }

            if (empty($_POST['ClientId'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Client ID Nosso Número está vazio", 4000)->camposErros(['ClientId',])->toastShow();
                exit;
            }

            if (empty($_POST['ClientSecret'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Client Secret Nosso Número está vazio", 4000)->camposErros(['ClientSecret',])->toastShow();
                exit;
            }
        }


        if ($_POST['numeroConta'] == 756) // Banco do Sicoob
        {

            if (empty($_POST['numeroConvenio'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Número Convênio está vazio", 4000)->camposErros(['numeroConvenio',])->toastShow();
                exit;
            }

            if (empty($_POST['sequenciaNossoNumero'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Sequência Nosso Número está vazio", 4000)->camposErros(['sequenciaNossoNumero',])->toastShow();
                exit;
            }

            if (empty($_POST['ChaveAplicacao'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Developer_application_key está vazio", 4000)->camposErros(['ChaveAplicacao',])->toastShow();
                exit;
            }

            if (empty($_POST['ClientId'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Client ID Nosso Número está vazio", 4000)->camposErros(['ClientId',])->toastShow();
                exit;
            }

            if (empty($_POST['ClientSecret'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Client Secret Nosso Número está vazio", 4000)->camposErros(['ClientSecret',])->toastShow();
                exit;
            }
            if (empty($_POST['senhaCertificado'])) {
                echo $gestorsession->toastErro("Atenção", "O campo Senha Certificado está vazio", 4000)->camposErros(['senhaCertificado',])->toastShow();
                exit;
            }

            // O arquivo foi enviado com sucesso, verifica se o tamanho do arquivo é maior que zero
            if ($_FILES['arquivo']['size'] > 0) {
                $nomeArquivo = $_FILES['arquivo']['name'];
                $caminhoTemporario = $_FILES['arquivo']['tmp_name'];

                //$nomerCertificado = hash_hmac('sha256', $nomeArquivo, 'secret_key') . '.pfx';
                $nomerCertificado = crc32($nomeArquivo). '.pfx';
                $helperValidator = new conversaoHelper();
                $cnpjCpfFormatado = $helperValidator->soNumero($cpfCnpj);


                //caminho para fazer o upload temporario do arquivo para fazer o envio para api 
                $diretorioDestino  = 'public/banner/';

                $caminhoCompleto = $_SERVER['DOCUMENT_ROOT'] . $diretorioDestino . $nomerCertificado;

                $extensaoArquivo = strtolower(pathinfo($nomerCertificado, PATHINFO_EXTENSION));

                //Verifica se a extensão do arquivo é válida
                $extensoesValidas = array('pfx');
                if (!in_array($extensaoArquivo, $extensoesValidas)) {
                    echo $gestorsession->toastErro("Atenção", "O arquivo enviado não é válido. Só é permitido arquivos com as extensões: " . implode(", ", $extensoesValidas), 4000)->camposErros(['arquivo',])->toastShow();
                    exit;
                }

                if (move_uploaded_file($caminhoTemporario, $caminhoCompleto)) {
                    // Verificação do sucesso da operação e exibição de mensagens
                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                        CURLOPT_URL => 'https://apicobrancarennovasegura.rensoftware.com.br/api/configuracao/SalvarCertificado',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS => array(
                            'cnpj' => $cnpjCpfFormatado,
                            'certificado' => new CURLFILE($caminhoCompleto) // Envia o arquivo movido
                        ),
                    ));

                    $response = curl_exec($curl);

                    // Decodifica a resposta JSON em um array associativo
                    $responseData = json_decode($response, true);

                    $msgRetorno = isset($responseData["msgRetorno"]) ? $responseData["msgRetorno"] : "Erro ao fazer upload do certificado na api";

                    if ($response === false || $responseData["status"] === false) {
                        echo $gestorsession->toastErro("Atenção", $msgRetorno, 4000)->toastShow();
                        exit;
                    }
                    curl_close($curl);

                    //faz a exclusao do arquivo da pasta 
                    unlink($caminhoCompleto);
                } else {
                    echo $gestorsession->toastErro("Atenção", "Erro ao fazer o upload do certificado", 4000)->toastShow();
                    exit;
                }
            }
        }

        $dadosArray = [
            'titular' => $_POST['titularConta'],
            'agencia' => $_POST['titularAgencia'],
            'conta' => $_POST['titularContaConta'],
            'codigo_banco' => $_POST['codigoBanco'],
            'cpf_cnpj' => $_POST['cpf_cnpj'],
            'carteira_bancaria' => $_POST['carteiraBancaria'],
            'tipo_produto_faturamento' => $_POST['tipo_produto_faturamento_editar'],
            'numeroConvenio' => $_POST['numeroConvenio'],
            'sequenciaNossoNumero' => $_POST['sequenciaNossoNumero'],
            'variacaoCarteiraCedente' => $_POST['variacaoCarteiraCedente'],
            'ClientId' => empty($_POST['ClientId']) ? null : $_POST['ClientId'],
            'ClientSecret' => empty($_POST['ClientSecret']) ? null : $_POST['ClientSecret'],
            'ChaveAplicacao' => empty($_POST['ChaveAplicacao']) ? null : $_POST['ChaveAplicacao'],
            'senhaCertificado' => empty($_POST['senhaCertificado']) ? null : $_POST['senhaCertificado'],
            'nomeCertificado' => empty($nomerCertificado) ? $_POST['nomeCertificado'] :  $nomerCertificado,
            'status' => empty($_POST['status']) ? null : $_POST['status']

        ];

       

        $contaBancaria = new contaBancariaModel();

        if ($dadosArray["tipo_produto_faturamento"] < 0) {
            $menorTipoFaturamentoConfigurado = $contaBancaria->read(null, ["MIN(tipo_produto_faturamento) AS tipo" => ""], null, null, "tipo_produto_faturamento < 0");
            $dadosArray["tipo_produto_faturamento"] = ($menorTipoFaturamentoConfigurado[0]["tipo"]) ? --$menorTipoFaturamentoConfigurado[0]["tipo"] : -1;
        }

        try {
            $contaBancaria->update(null, $dadosArray, "codigo = " . $codigoContaBancaria);

            $url = $this->getEstadoUrl('/contaBancaria/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastro editado com sucesso", 1000)->redirect($url)->toastShow();
            exit;
        } catch (PDOException $e) {
            $contaBancaria->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $contaBancaria->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigoBanco = $this->getParam('codigo');

        $contaBancaria = new contaBancariaModel();
        try {
            $contaBancaria->delete("codigo = " . $codigoBanco);

            $url = $this->getEstadoUrl('/contaBancaria/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro excluido com sucesso", 2000)->redirect($url)->toastShow();
            exit;
        } catch (PDOException $e) {
            $contaBancaria->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $contaBancaria->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    // popula os banco
    public function banco()
    {
        $contaBancaria = new contaBancariaModel();
        $listaBanco = $contaBancaria->consultaBanco(null, ["codigo" => "", "nome" => "", "numero" => ""], null, null, null, null, null, null);
        echo json_encode($listaBanco);
    }

    public function listaContasBancarias()
    {
        $contaBancaria = new contaBancariaModel();
        $listaContas = $contaBancaria->read(
            null,
            [
                'cb.codigo AS codigo' => '',
                "concat('Ag: ', cb.agencia, ' - Conta: ', cb.conta, ' | ', b.nome) AS nome" => '',
            ],
            "contaBancaria AS cb",
            " INNER JOIN banco as b ON b.codigo = cb.codigo_banco ",
            " cb.conta IS NOT NULL AND cb.agencia IS NOT NULL ",
            null,
            null,
            null
        );

        echo json_encode($listaContas);
    }
}
