<?php

// ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

// 08/06/2020 - Thiago Barros - Implementação de notas fiscal de serviço
class notaFiscalServico extends Controller
{
    public function index_Action()
    {
        $where = ' nfse_config_prestador.codigo > 0 and nfse_config_prestador.ativo = 1 ';
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        if (isset($filtro) && !empty($filtro))
        {
            $conversao = new conversaoHelper();
            $cnpj = $conversao->soNumero($filtro['filtro']);

            if (is_numeric($cnpj))
            {
                $where .= " and (nfse_config_prestador.codigo in({$filtro['filtro']}) OR LIMPA_CPF_CNPJ(nfse_config_prestador.cpf_cnpj) = {$cnpj}) ";
            }
            else
            {
                $where .= " and (nfse_config_prestador.razao_social like '{$filtro['filtro']}%' or nfse_config_prestador.nome_fantasia like '{$filtro['filtro']}%') ";
            }
        }

        $prestadorNFSE = new prestadorNotaFiscalServicoModel();
        $dados['resultado'] = $prestadorNFSE->retornaPrestadores($where);

        $this->view('Gestor/NotaFiscalServico/index', $dados);
    }

    public function novo()
    {
        $this->view('Gestor/NotaFiscalServico/novo');
    }

    public function editar()
    {
        $cnpj = $this->GetParam('empresa');
        $prestadorNFSE = new prestadorNotaFiscalServicoModel();
        $dados['configuracao'] = $prestadorNFSE->retornaPrestador(" LIMPA_CPF_CNPJ(nfse_config_prestador.cpf_cnpj) = {$cnpj} ")[0];
        $this->view('Gestor/NotaFiscalServico/editar', $dados);
    }

    public function validarDados()
    {
        $gestorsession = new GestorSession();
        $conversao = new conversaoHelper();
        $arrValidacao = [
            'razao_social' => 'O campo Razão Social está vazio',
            'nome_fantasia' => 'O campo Nome Fantasia está vazio',
            'cpf_cnpj' => 'O campo CNPJ está vazio',
            'inscricao_municipal' => 'O campo Inscrição Municipal está vazio',
            'email' => 'O campo Email está vazio',
            'email_contador' => 'O campo Email Contabilidade está vazio',
            'cep' => 'O campo CEP está vazio',
            'codigo_uf' => 'O campo UF está vazio',
            'codigo_cidade' => 'O campo Cidade está vazio',
            'endereco' => 'O campo Endereço está vazio',
            'codigo_ibge' => 'O campo Código Cidade IBGE está vazio',
            'codigo_regime_tributario' => 'O campo Código Regime Tributario está vazio',
            'cnae' => 'O campo CNAE está vazio',
            'senha_certificado_digital' => 'O campo Senha Certificado Digital está vazio',
        ];

        $temErro = false;
        $erros = [];
        foreach ($arrValidacao as $k => $v)
        {
            if (empty($_POST[$k]))
            {
                $temErro = true;
                $erros['mensagens'][] = $v . "<br/>";
                $erros['campos'][] = $k;
            }
        }

        if ($temErro)
        {
            if (count($erros['mensagens']) > 1)
            {
                echo $gestorsession->toastErro('Atenção', 'Existem campos obrigatorios que não estão preenchidos', 6000)->camposErros($erros['campos'])->toastShow();
            }
            else
            {
                echo $gestorsession->toastErro('Atenção', $erros['mensagens'], 4000)->camposErros($erros['campos'])->toastShow();
            }
            exit;
        }

        $validaCNPJ = new validaCnpjCpfHelper($_POST['cpf_cnpj']);
        if ($validaCNPJ->valida() != true)
        {
            echo $gestorsession->toastErro('Atenção', "O campo CNPJ está inválido", 4000)->camposErros(['cpf_cnpj',])->toastShow();
            exit;
        }

        $validadorDeEmail = new verificaModel();
        $validaEmail = $validadorDeEmail->ValidaEmail("{$_POST['email']}");
        if ($validaCNPJ->valida() != true)
        {
            echo $gestorsession->toastErro('Atenção', "O Email é inválido", 4000)->camposErros(['email',])->toastShow();
            exit;
        }

        $validaEmailContabilidade = $validadorDeEmail->ValidaEmail("{$_POST['email_contador']}");
        if ($validaCNPJ->valida() != true)
        {
            echo $gestorsession->toastErro('Atenção', "O Email da contabilidade é inválido", 4000)->camposErros(['email_contador',])->toastShow();
            exit;
        }
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();
        $conversao = new conversaoHelper();
        $this->validarDados();

        $cnpj = $conversao->soNumero($_POST['cpf_cnpj']);
        $url = sprintf('/Gestor/notaFiscalServico/index/%s/148', date('Y'), $cnpj);

        $arrPrestador = [
            'razao_social' => $_POST['razao_social'],
            'nome_fantasia' => $_POST['nome_fantasia'],
            'cpf_cnpj' => $_POST['cpf_cnpj'],
            'inscricao_municipal' => $_POST['inscricao_municipal'],
            'email' => $_POST['email'],
            'email_contador' => $_POST['email_contador'],
            'codigo_uf' => $_POST['codigo_uf'],
            'codigo_cidade' => $_POST['codigo_cidade'],
            'endereco' => $_POST['endereco'],
            'numero' => $_POST['numero'],
            'bairro' => $_POST['bairro'],
            'cep' => $_POST['cep'],
            'codigo_ibge' => $_POST['codigo_ibge'],
            'codigo_regime_tributario' => $_POST['codigo_regime_tributario'],
            'cnae' => $_POST['cnae'],
            'senha_certificado_digital' => $_POST['senha_certificado_digital'],
        ];
        $arrConfiguracao = [
            "tipo_ambiente" => $_POST['tipo_ambiente'],
            "sequencia_rps" => $_POST['sequencia_rps'],
            "sequencia_lote" => $_POST['sequencia_lote'],
            "possue_insentivo_fiscal" => $_POST['possue_insentivo_fiscal'],
            "opitante_simples_nacional" => $_POST['opitante_simples_nacional'],
            "codigo_tributacao_municipal" => $_POST['codigo_tributacao_municipal'],
            "regime_especial_tributacao" => $_POST['regime_especial_tributacao'],
            "exigibilidade_iss" => $_POST['exigibilidade_iss'],
            "numero_processo" => $_POST['numero_processo'],
            "iss_retido" => $_POST['iss_retido'],
            "responsavel_retencao" => $_POST['responsavel_retencao'],
            "token" => $_POST['token'],
            "codigo_servico" => $_POST['codigo_servico'],
            "descricao_servico" => $_POST['descricao_servico'],
            "aliquota_iss" => $_POST['aliquota_iss'],
        ];

        if (isset($_FILES['certificado_digital']['name']) && !empty($_FILES['certificado_digital']['name']))
        {
            try
            {
                $certificadoDigital = $this->upCertificadoDigital($_FILES, $cnpj);
                $arrPrestador['certificado_digital'] = $certificadoDigital;
            }
            catch (\Exception $e)
            {
            }
        }

        try
        {
            $model = new Model();
            $model->Db->beginTransaction();

            $prestadorNFSE = new prestadorNotaFiscalServicoModel();
            $prestadorNFSE->insert(null, $arrPrestador);

            $arrConfiguracao["codigo_prestador"] = $prestadorNFSE->codigoMax('nfse_config_prestador');
            $configuracaoNFSE = new configuracaoNotaFiscalServicoGestorModel();
            $configuracaoNFSE->insert(null, $arrConfiguracao);
            $model->Db->commit();

            echo $gestorsession->toastSucesso('Sucesso', "Registro cadastrado com sucesso")->redirect($url)->toastShow();
        }
        catch (\exception $e)
        {
            $model->Db->rollBack();
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $model->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }

    public function alterar()
    {
        $gestorsession = new GestorSession();
        $conversao = new conversaoHelper();
        $this->validarDados();

        $cnpj = $conversao->soNumero($_POST['cpf_cnpj']);
        $url = sprintf('/Gestor/notaFiscalServico/index/%s/148', date('Y'));

        $arrPrestador = [
            'razao_social' => $_POST['razao_social'],
            'nome_fantasia' => $_POST['nome_fantasia'],
            'cpf_cnpj' => $_POST['cpf_cnpj'],
            'inscricao_municipal' => $_POST['inscricao_municipal'],
            'email' => $_POST['email'],
            'email_contador' => $_POST['email_contador'],
            'codigo_uf' => $_POST['codigo_uf'],
            'codigo_cidade' => $_POST['codigo_cidade'],
            'endereco' => $_POST['endereco'],
            'numero' => $_POST['numero'],
            'bairro' => $_POST['bairro'],
            'cep' => $_POST['cep'],
            'codigo_ibge' => $_POST['codigo_ibge'],
            'codigo_regime_tributario' => $_POST['codigo_regime_tributario'],
            'cnae' => $_POST['cnae'],
            'senha_certificado_digital' => $_POST['senha_certificado_digital'],
        ];
        $arrConfiguracao = [
            "tipo_ambiente" => $_POST['tipo_ambiente'],
            "sequencia_rps" => $_POST['sequencia_rps'],
            "sequencia_lote" => $_POST['sequencia_lote'],
            "possue_insentivo_fiscal" => $_POST['possue_insentivo_fiscal'],
            "opitante_simples_nacional" => $_POST['opitante_simples_nacional'],
            "codigo_tributacao_municipal" => $_POST['codigo_tributacao_municipal'],
            "regime_especial_tributacao" => $_POST['regime_especial_tributacao'],
            "exigibilidade_iss" => $_POST['exigibilidade_iss'],
            "numero_processo" => $_POST['numero_processo'],
            "iss_retido" => $_POST['iss_retido'],
            "responsavel_retencao" => $_POST['responsavel_retencao'],
            "token" => $_POST['token'],
            "codigo_servico" => $_POST['codigo_servico'],
            "descricao_servico" => $_POST['descricao_servico'],
            "aliquota_iss" => $_POST['aliquota_iss'],
        ];

        if (isset($_FILES['certificado_digital']['name']) && !empty($_FILES['certificado_digital']['name']))
        {
            try
            {
                $certificadoDigital = $this->upCertificadoDigital($_FILES, $cnpj);
                $arrPrestador['certificado_digital'] = $certificadoDigital;
            }
            catch (\Exception $e)
            {
            }
        }

        try
        {
            $model = new Model();
            $model->Db->beginTransaction();
            $prestadorNFSE = new prestadorNotaFiscalServicoModel();
            $prestadorNFSE->update(null, $arrPrestador, " nfse_config_prestador.codigo in({$_POST['codigo_prestador']}) ");

            $configuracaoNFSE = new configuracaoNotaFiscalServicoGestorModel();
            $configuracaoNFSE->update(null, $arrConfiguracao, " nfse_config_nota_fiscal.codigo_prestador in({$_POST['codigo_prestador']}) ");

            $model->Db->commit();
            echo $gestorsession->toastSucesso('Sucesso', "Registro alterado com sucesso")->redirect($url)->toastShow();
        }
        catch (\exception $e)
        {
            $model->Db->rollBack();
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $model->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }

    private function upCertificadoDigital($file, $cnpj)
    {
        $diretorio = "uploads/tmp_img";

        if (!is_dir($diretorio))
        {
            mkdir($diretorio, 0777, true);
        }

        $novoNome = "{$cnpj}.pfx";
        $caminhoArquivoSalvo = "{$diretorio}/{$novoNome}";

        $upload = new uploadArquivoHelper();
        $upload->setArquivo($file['certificado_digital']);
        $upload->setDiretorio($diretorio . '/');
        $upload->uploadFileSimple($novoNome);

        $bucket = model::configuracao()['bucketAction']['rensoftware.nfse'];
        $bucketURL = "{$bucket}/$cnpj/certificado";

        $aws = new awsHelper();
        $aws->setNomeArquivo($novoNome);
        $aws->setNomeBucket($bucketURL);
        $aws->setFile($caminhoArquivoSalvo);
        $aws->setVisibilidade('public-read');
        $aws->subir();

        unlink($caminhoArquivoSalvo);

        return "{$bucketURL}/{$novoNome}";
    }

    public function deletar()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $gestorsession = new GestorSession();
        $codigo = $this->GetParam('codigo');
        try
        {
            $prestadorNFSE = new prestadorNotaFiscalServicoModel();
            $prestadorNFSE->update(null, ['ativo' => 2], " codigo in({$codigo}) ");
            echo $gestorsession->toastSucesso('Sucesso', "Registro removido com sucesso")->redirect($url)->toastShow();
        }
        catch (\exception $e)
        {
            echo $gestorsession->toastErro('error', "Não foi concluir a operação", 8000)->toastShow();
        }
    }

    public function relatorios()
    {
        $this->view('Gestor/NotaFiscalServico/relatorios');
    }

    public function relatorioNFSE()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $conversao = new conversaoHelper();
        $where = " nfse_nota_fiscal.codigo > 0 ";

        if (!empty($filtro['emitente']))
        {
            $where .= " AND LIMPA_CPF_CNPJ(nfse.cpf_cnpj) = {$filtro['emitente']} ";
        }

        if (!empty($filtro['cliente']))
        {
            $where .= " AND cliente.codigo = {$filtro['cliente']} ";
        }

        if (!empty($filtro['dataInicial']))
        {
            $where .= " AND date(nfse_nota_fiscal.data_emissao) >= '" . $conversao->convDataAmericano($filtro['dataInicial']) . "' ";
        }

        if (!empty($filtro['dataFinal']))
        {
            $where .= " AND date(nfse_nota_fiscal.data_emissao) <= '" . $conversao->convDataAmericano($filtro['dataFinal']) . "' ";
        }

        if (!empty($filtro['status']))
        {
            $where .= " AND nfse_nota_fiscal.codigo_status = {$filtro['status']} ";
        }

        if (!empty($filtro['status']))
        {
            $where .= " AND nfse_nota_fiscal.codigo_status = {$filtro['status']} ";
        }

        // if ($filtro['situacao'] == 2) {
        //     $where .= " AND nfse_nota_fiscal.codigo_status != 5 ";
        // } elseif ($filtro['situacao'] == 3) {
        //     $where .= " AND nfse_nota_fiscal.codigo_status = 5 ";
        // }

        $nfModel = new notaFiscalServicoGestorModel();
        $dados['lista'] = $nfModel->getRelatorioNFSE($where);

        $this->view('Gestor/NotaFiscalServico/relatorios/relatorioNFSE', $dados);
    }
}
