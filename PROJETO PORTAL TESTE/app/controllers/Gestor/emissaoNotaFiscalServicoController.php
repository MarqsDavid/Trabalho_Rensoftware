<?php

// ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

// 08/06/2020 - Thiago Barros - Implementação de notas fiscal de serviço
class emissaoNotaFiscalServico extends Controller
{
    public function index_Action()
    {
        $conversor = new conversaoHelper();
        $nfModel = new notaFiscalServicoGestorModel();
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $dados['dados'] = [];
        $where = ' c.codigo > 0 ';

        if (empty($filtro) && count($filtro) == 0)
        {
            $filtro = [
                'tipoData' => 1,
                'dataInicial' => date('Y-m-d'),
                'dataFinal' => date('Y-m-d'),
                'nome' => '',
                'situacao' => 1,
            ];
        }

        if ($filtro['situacao'] == 1)
        {
            $codigosNotasGeradas = $nfModel->getDataNotaFiscal($where, ['group_concat(c.codigo) as codigos' => ''])[0];

            if (!is_null($codigosNotasGeradas['codigos']))
            {
                $where .= " and c.codigo not in({$codigosNotasGeradas['codigos']}) ";
            }
        }

        $where .= ' and c.tipo = 1 ';
        $tipoData = ($filtro['tipoData'] == 1) ? 'c.dataPagamento' : 'c.emissao';
        $where .= " and date({$tipoData}) between '" . $conversor->convDataAmericano($filtro['dataInicial']) . "' and '" . $conversor->convDataAmericano($filtro['dataFinal']) . "' ";

        if ($filtro['tipoData'] == 2)
        {
            $where .= " and cliente.gerarNfseBoletoAberto = 'S' ";
        }

        $tipoFiltro = [
            1 => "cliente.codigo = '{$filtro['nome']}'",
            2 => "cliente.nome like '{$filtro['nome']}%'",
            3 => "unidade.codigo = '{$filtro['nome']}'",
            4 => "unidade.nome like '{$filtro['nome']}%'",
            5 => "cidade.nome like '{$filtro['nome']}%'",
            6 => "(uf.nome like '{$filtro['nome']}%' or uf.sigla = '{$filtro['nome']}')",
        ];

        if (!empty($filtro['nome']))
        {
            $where .= " and {$tipoFiltro[$filtro['tipo']]} ";
        }

        $wherePrestador = null;

        if (!empty($filtro['emissor']))
        {
            $wherePrestador = " LIMPA_CPF_CNPJ(cpf_cnpj) = {$filtro['emissor']} and ativo = 1 ";
        }

        $emissorPadrao = $this->retornaPrestador($wherePrestador);

        if (!empty($emissorPadrao) && !is_null($emissorPadrao))
        {
            $filtro['emissor'] = $emissorPadrao['cnpj'];
            $dados['emissor_codigo'] = $emissorPadrao['codigo'];
            $dados['emissor_nome'] = $emissorPadrao['nome_fantasia'];
            $dados['emissor_cnpj'] = $emissorPadrao['cnpj'];

            if ($filtro['situacao'] == 1)
            {
                $whereControleFinanceiro = "{$where} and LIMPA_CPF_CNPJ(contaBancaria.cpf_cnpj) = {$filtro['emissor']} and nfse.ativo = 1 ";
                $dados['dados'] = $nfModel->getDataNaoGeradas($whereControleFinanceiro);
            }
            else
            {
                if ($filtro['situacao'] == 2)
                {
                    $where .= " and nfse_nota_fiscal.codigo_status != 5 ";
                }
                else
                {
                    $where .= " and nfse_nota_fiscal.codigo_status = 5 ";
                }

                $where .= " and nfse.codigo = nfse_nota_fiscal.codigo_prestador and nfse.codigo = {$emissorPadrao['codigo']} and nfse.ativo = 1 ";
                $dados['dados'] = $nfModel->getDataGeradas($where);
            }
        }

        $dados['permissao_gerar_nfse'] = $this->VerificaActionGestor(5);
        $this->view('Gestor/NotaFiscalServico/emissao', $dados);
    }

    private function retornaPrestador($where)
    {
        $emissorModel = new prestadorNotaFiscalServicoModel();
        return $emissorModel->read(null, ['codigo' => '', 'nome_fantasia' => '', "LIMPA_CPF_CNPJ(cpf_cnpj) as cnpj" => ''], null, null, $where, null, ' codigo ASC ', 1)[0];
    }

    public function totalizadores()
    {
        $nfModel = new notaFiscalServicoGestorModel();
        $retorno = $nfModel->getTotalizadores($_POST['codigoParametro']);
        print(json_encode($retorno));
    }

    public function gerarNfse()
    {
        $gestorsession = new GestorSession();
        $conversao = new conversaoHelper();
        $titulos = $_POST['codigoParametro']['titulos'];

        if (count($titulos) < 1)
        {
            echo $gestorsession->toastErro('Atenção', 'Nenhum título selecionado', 4000)->camposErros([])->toastShow();
            exit;
        }

        $model = new Model();
        $nfModel = new notaFiscalServicoGestorModel();
        $dadosNFSE = [
            'tipo_nf' => '1',
            'serie' => '1',
            'data_recebimento' => '',
            'codigo_status' => '99',
            'situacao_status_atual' => 'Aguardando para envio',
            'mensagem_reduzida' => 'Aguardando solicitar autorização',
        ];
        $sucesso = null;
        $erros = null;

        foreach ($titulos as $k => $t)
        {
            $prestadorModel = new prestadorNotaFiscalServicoModel();
            $infoPrestador = $prestadorModel->retornaPrestador(" nfse_config_prestador.codigo in({$t['prestador']}) ")[0];

            $sequenciaLoteRPS = $this->geraSequenciaRPS($infoPrestador['nfse_codigo_prestador']);

            $clienteModel = new clientesModel();
            $infoCliente = $clienteModel->getCliente(null, ['*' => '',], null, null, " codigo in({$t['cliente']}) ", null, null, null)[0];

            $tituloModel = new contasReceberGestorModel();
            $infoTitulo = $tituloModel->getContasReceber(null, ['*' => '',], null, null, " codigo in({$t['codigo']}) ", null, null, null)[0];

            $valorTitulo = $infoTitulo['valor'];
            if ($infoPrestador['nfse_tipo_ambiente'] == 2)
            {
                $valorTitulo = 0.01;
            }

            $dadosNFSE['numero_nf'] = 0;
            $dadosNFSE['numero_rps'] = $sequenciaLoteRPS;
            $dadosNFSE['numero_lote'] = $sequenciaLoteRPS;
            $dadosNFSE['codigo'] = $infoTitulo['codigo'];
            $dadosNFSE['codigo_cliente'] = $infoCliente['codigo'];
            $dadosNFSE['codigo_prestador'] = $infoPrestador['codigo'];
            $dadosNFSE['data_emissao'] = date('Y-m-d H:i:s');
            $dadosNFSE['codigo_tipo_servico'] = $infoPrestador['nfse_codigo_servico'];
            $dadosNFSE['discriminacao_servico'] = $infoPrestador['nfse_descricao_servico'];
            $dadosNFSE['aliquota_iss'] = floatval($infoPrestador['nfse_aliquota_iss']);

            $dadosNFSE['valor_iss'] = floatval($valorTitulo * $conversao->divide($infoPrestador['nfse_aliquota_iss'], 100));

            $totalTributos = floatval(array_sum([
                $dadosNFSE['valor_pis'],
                $dadosNFSE['valor_cofins'],
                $dadosNFSE['valor_inss'],
                $dadosNFSE['valor_irpj'],
                $dadosNFSE['valor_csll'],
                $dadosNFSE['valor_iss'],
            ]));

            $dadosNFSE['valor_total_tributos'] = $totalTributos;
            $dadosNFSE['valor_servico'] = $valorTitulo;
            $dadosNFSE['valor_total_nf'] = $valorTitulo;

            $model->Db->beginTransaction();

            try
            {
                $nfModel->insert(null, $dadosNFSE);
                $model->Db->commit();
                $sucesso[] = [
                    'titulo' => $t['codigo'],
                ];
            }
            catch (\exception $e)
            {
                $model->Db->rollBack();
                $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
                $erros[] = [
                    'erro' => $model->retornoCodigoErroBanco,
                    'titulo' => $t['codigo'],
                ];
            }
        }

        $url = sprintf('/Gestor/notaFiscalServico/editar/%s/149/', date('Y'));

        if (is_null($erros) && !is_null($sucesso))
        {
            echo $gestorsession->toastSucesso('Sucesso', "Nota Fiscal de Serviço gerada para os títulos selecionados")->redirect($url)->toastShow();
        }
        elseif (!is_null($erros) && !is_null($sucesso))
        {
            echo $gestorsession->toastSucesso('Alerta', "Não foi possível gerar Nota Fiscal de Serviço de alguns títulos")->redirect($url)->toastShow();
        }
        else
        {
            echo $gestorsession->toastErro('Erro', "Falha ao gerar Nota Fiscal de Serviço dos títulos selecionados", 4000)->toastShow();
        }
    }

    private function geraUrlDanfeNfse($info)
    {
        if (is_null($info))
        {
            return '';
        }

        $dados = explode('_', $info);
        $url = sprintf('https://araguainato.webiss.com.br/externo/nfse/visualizar/%s/%s/%s', $dados[0], $dados[2], $dados[1]);
        return $url;
    }

    private function consultaStatusNFSE($dadosConsulta)
    {
        if (empty($dadosConsulta) || is_null($dadosConsulta))
        {
            return null;
        }

        $conversao = new conversaoHelper();
        $arrayInfo = [
            'CpfCnpj' => $conversao->soNumero($dadosConsulta['nfsePrestadorCpf_cnpj']),
            'IdNFSe' => $dadosConsulta['guidNFSe'],
            'TpAmb' => $dadosConsulta['nfseConfiguracaoTipo_ambiente'],
            'Protocolo' => $dadosConsulta['protocolo'],
            'CodigoMunicipio' => $dadosConsulta['nfsePrestadorCodigo_ibge'],
            'InscricaoMunicipal' => $dadosConsulta['nfsePrestadorInscricao_municipal'],
            'NumeroRPS' => $dadosConsulta['numero_lote'],
            'Token' => (!empty($dadosConsulta['nfse_token']) ? $dadosConsulta['nfse_token'] : ''),
            'SenhaCertificado' => $dadosConsulta['nfsePrestadorSenha_certificado_digital'],
            'Serie' => '1',
        ];
        $urlAPI = model::configuracao()['urlApi']['ApiNFSeRensoftware'] . 'ConsultaSituacaoNFSe';
        $retornoAPI = $this->comunicaAPI($urlAPI, json_encode($arrayInfo));
        $objRetorno = json_decode($retornoAPI);

        $this->atualizaNFSELoop(
            [
                'codigo_status' => $objRetorno->CodigoStatus,
                'situacao_status_atual' => $objRetorno->MsgRetorno,
                'mensagem_retorno' => $objRetorno->MsgRetorno,
                'codigo_verificacao' => $objRetorno->CodigoDeVericacao,
                'mensagem_correcao' => $objRetorno->CorrecaoRetorno,
                'numero_nf' => $objRetorno->NumeroNFSe,
                'chave_qrcode' => $objRetorno->QrCode,
                'url_danfe' => (!empty($objRetorno->UrlNFSe)) ? $objRetorno->UrlNFSe : $this->geraUrlDanfeNfse($objRetorno->QrCode),
            ],
            $dadosConsulta['codigo']
        );

        return $retornoAPI;
    }

    public function solicitarAutorizacaoNfse()
    {
        set_time_limit(0);
        $gestorsession = new GestorSession();
        $info = $_POST['nfse'];

        if (count($info) < 1)
        {
            echo $gestorsession->toastErro('Atenção', 'Nenhum registro selecionado', 4000)->camposErros([])->toastShow();
            exit;
        }

        $prestadorModel = new prestadorNotaFiscalServicoModel();
        $nfseModel = new notaFiscalServicoGestorModel();
        $infoNFSE = $nfseModel->getInfoNFSE(" nfse_nota_fiscal.codigo in({$info['codigo']}) ");

        if ($infoNFSE['nfseConfiguracaoIss_retido'] == '2')
        {
            $infoNFSE['nfseConfiguracaoResponsavel_retencao'] = '';
        }

        $arrayNFSE = $this->geraJsonNfse($infoNFSE, new conversaoHelper());
        $codigoRetorno = '';
        $urlAPI = model::configuracao()['urlApi']['ApiNFSeRensoftware'] . 'AutorizacaoNFSe';

        if (!empty($infoNFSE['protocolo']))
        {
            $ret = $this->consultaStatusNFSE($infoNFSE);
            $OBJ = json_decode($ret);

            $codigoRetorno = $OBJ->CodigoRetorno;
            $nfseStatus = $OBJ->NFSeOK;

            if ($nfseStatus)
            {
                echo $gestorsession->toastErro('Erro', "Falha ao tentar autorizar nota fiscal de serviço")->toastShow();
                return;
            }
            else
            {
                if ($codigoRetorno == 'E178')
                {
                    echo $gestorsession->toastErro('Erro', "Falha ao tentar autorizar nota fiscal de serviço")->toastShow();
                    return;
                }

                if ($codigoRetorno == 'E232')
                {
                    $this->atualizaNFSELoop(['protocolo' => '',], $info['codigo']);
                    echo $gestorsession->toastErro('Erro', "Falha ao tentar autorizar nota fiscal de serviço")->toastShow();
                    return;
                }
            }
        }
        else
        {
            for ($c = 0; $c < 3; $c++)
            {
                $ret = $this->comunicaAPI($urlAPI, $arrayNFSE);
                $resultadoComunicacao = json_decode($ret);
                $codigoRetorno = $resultadoComunicacao->CodigoRetorno;
                $nfseStatus = $resultadoComunicacao->NFSeOK;

                if (!empty($codigoRetorno))
                {
                    break;
                }

                sleep(3);
            }
        }

        $objRetorno = json_decode($ret);

        if ($codigoRetorno == 'E233')
        {
            $novaSequenciaRPS = $this->geraSequenciaRPS($infoNFSE['codigo_prestador']);
            $this->atualizaNFSELoop(
                [
                    'protocolo' => '',
                    'numero_lote' => $novaSequenciaRPS,
                    'numero_rps' => $novaSequenciaRPS,
                    'codigo_status' => $objRetorno->CodigoStatus,
                    'mensagem_reduzida' => $objRetorno->MsgRetorno,
                    'mensagem_retorno' => $objRetorno->MsgRetorno,
                    'mensagem_correcao' => 'Solicite novamente autorização',
                ],
                $info['codigo']
            );

            echo $gestorsession->toastErro('Erro', "Falha ao tentar autorizar nota fiscal de serviço", 4000)->toastShow();
            return;
        }

        if (!$objRetorno->NFSeOK)
        {
            if ($codigoRetorno == 'E160')
            {
                $this->atualizaNFSELoop(
                    [
                        'protocolo' => '',
                        'codigo_status' => $objRetorno->CodigoStatus,
                        'codigo_retorno' => $objRetorno->CodigoRetorno,
                        'mensagem_reduzida' => 'Informações enviadas em desacordo com o padrão',
                        'mensagem_retorno' => $objRetorno->MsgRetorno,
                        'mensagem_correcao' => $objRetorno->CorrecaoRetorno,
                    ],
                    $info['codigo']
                );

                echo $gestorsession->toastErro('Erro', "Falha ao tentar autorizar nota fiscal de serviço", 4000)->toastShow();
                return;
            }
            elseif ($codigoRetorno == 'E178')
            {
                $this->atualizaNFSELoop(
                    [
                        'protocolo' => $objRetorno->Protocolo,
                        'codigo_status' => $objRetorno->CodigoStatus,
                        'codigo_retorno' => $objRetorno->CodigoRetorno,
                        'mensagem_reduzida' => 'Lote aguardando processamento',
                        'mensagem_retorno' => $objRetorno->MsgRetorno,
                        'mensagem_correcao' => $objRetorno->CorrecaoRetorno,
                    ],
                    $info['codigo']
                );

                echo $gestorsession->toastErro('Erro', "Falha ao tentar autorizar nota fiscal de serviço", 4000)->toastShow();
                return;
            }
            elseif ($codigoRetorno == 'L999')
            {
                $this->atualizaNFSELoop(
                    [
                        'protocolo' => $objRetorno->Protocolo,
                        'codigo_status' => $objRetorno->CodigoStatus,
                        'codigo_retorno' => $objRetorno->CodigoRetorno,
                        'mensagem_reduzida' => 'Seu acesso foi bloqueado, aguarde 2 min. e tente novamente',
                        'mensagem_retorno' => $objRetorno->MsgRetorno,
                        'mensagem_correcao' => $objRetorno->CorrecaoRetorno,
                    ],
                    $info['codigo']
                );

                echo $gestorsession->toastErro('Erro', "Falha ao tentar autorizar nota fiscal de serviço", 4000)->toastShow();
                return;
            }

            if ($codigoRetorno == '')
            {
                echo $gestorsession->toastErro('Erro', "Falha ao tentar autorizar nota fiscal de serviço", 4000)->toastShow();
                return;
            }
        }
        else
        {
            $this->atualizaNFSELoop(
                [
                    'guidNFSe' => $objRetorno->IdNFSe,
                    'protocolo' => $objRetorno->Protocolo,
                    'numero_nf' => $objRetorno->NumeroNFSe,
                    'codigo_status' => $objRetorno->CodigoStatus,
                    'situacao_status_atual' => $objRetorno->MsgRetorno,
                    'codigo_retorno' => $objRetorno->CodigoRetorno,
                    'mensagem_reduzida' => 'NFS-e autorizada',
                    'mensagem_retorno' => $objRetorno->MsgRetorno,
                    'codigo_verificacao' => $objRetorno->CodigoDeVericacao,
                    'mensagem_correcao' => $objRetorno->CorrecaoRetorno,
                    'chave_qrcode' => $objRetorno->QrCode,
                    'data_recebimento' => date('Y-m-d H:i:s'),
                    'url_danfe' => (!empty($objRetorno->UrlNFSe)) ? $objRetorno->UrlNFSe : $this->geraUrlDanfeNfse($objRetorno->QrCode),
                ],
                $info['codigo']
            );

            echo $gestorsession->toastSucesso('Alerta', "Nota fiscal de serviço autorizada com sucesso")->redirect('')->toastShow();
        }

        sleep(1);
        return $this->consultaStatusNFSE($infoNFSE);
    }

    private function atualizaNFSELoop($dados, $codigo)
    {
        $nfseModel = new notaFiscalServicoGestorModel();
        return $nfseModel->update('nfse_nota_fiscal', $dados, " codigo = {$codigo} ");
    }

    private function geraJsonNfse($dados, $conversao)
    {
        $dadosRetorno = [
            'IdNFSe' => $dados['guidNFSe'],
            'TpAmb' => $dados['nfseConfiguracaoTipo_ambiente'],
            'SenhaCertificado' => $dados['nfsePrestadorSenha_certificado_digital'],
            'CodigoMunicipio' => $dados['nfsePrestadorCodigo_ibge'],
            'CpfCnpj' => $conversao->soNumero($dados['nfsePrestadorCpf_cnpj']),
            'InscricaoMunicipal' => $dados['nfsePrestadorInscricao_municipal'],
            'NumeroLote' => $dados['numero_lote'],
            'QuantidadeRps' => 1,
            'listaRps' => [
                'Rps' => [
                    'InfDeclaracaoPrestacaoServico' => [
                        'Id' => 'rps1',
                        'Competencia' => date('c'),
                        'RegimeEspecialTributacao' => $dados['nfseConfiguracaoRegime_especial_tributacao'],
                        'OptanteSimplesNacional' => $dados['nfseConfiguracaoOpitante_simples_nacional'],
                        'IncentivoFiscal' => $dados['nfseConfiguracaoPossue_insentivo_fiscal'],
                        'Rps' => [
                            'IdentificacaoRps' => [
                                'Numero' => $dados['numero_lote'],
                                'Serie' => '1',
                                'Tipo' => '1',
                                'TipoDocumentoNFTS_Salvador' => '',
                                'TributacaoNFTS_Salvador' => '',
                                'DataPagamento_Salvador' => date('c'),
                            ],
                            'DataEmissao' => date('c'),
                            'Status' => '1'
                        ],
                        'Servico' => [
                            'Valores' => [
                                'ValorServicos' => floatval($dados['valor_servico']),
                                'ValorDeducoes' => 0.0,
                                'ValorPis' => 0.0,
                                'ValorCofins' => 0.0,
                                'ValorInss' => 0.0,
                                'ValorIr' => 0.0,
                                'ValorCsll' => 0.0,
                                'OutrasRetencoes' => 0.0,
                                'ValorIss' => floatval($dados['valor_iss']),
                                'Aliquota' => floatval($dados['aliquota_iss']),
                                'AliquotaPis' => 0.0,
                                'AliquotaCofins' => 0.0,
                                'AliquotaInss' => 0.0,
                                'AliquotaIr' => 0.0,
                                'AliquotaCsll' => 0.0,
                                'DescontoIncondicionado' => 0.0,
                                'DescontoCondicionado' => 0.0,
                            ],
                            'IssRetido' => $dados['nfseConfiguracaoIss_retido'],
                            'ItemListaServico' => $dados['nfseConfiguracaoCodigo_servico'],
                            'Discriminacao' => $dados['nfseConfiguracaoDescricao_servico'],
                            'CodigoMunicipio' => $dados['nfsePrestadorCodigo_ibge'],
                            'ExigibilidadeISS' => $dados['nfseConfiguracaoExigibilidade_iss'],
                            'CodigoTributacaoMunicipio' => $dados['nfseConfiguracaoCodigo_servico'],
                            'ResponsavelRetencao' => $dados['nfseConfiguracaoResponsavel_retencao'],
                            'CodigoCnae' => $dados['nfsePrestadorCnae'],
                            'CodigoPais' => '',
                            'MunicipioIncidencia' => $dados['nfsePrestadorCodigo_ibge'],
                            'NumeroProcesso' => '',
                        ],
                        'Prestador' => [
                            'IdentificacaoPrestador' => [
                                'CpfCnpj' => $conversao->soNumero($dados['nfsePrestadorCpf_cnpj']),
                                'InscricaoMunicipal' => $dados['nfsePrestadorInscricao_municipal'],
                            ],
                            'RazaoSocial' => '',
                            'NomeFantasia' => '',
                            'Endereco' => null,
                            'Contato' => null,
                        ],
                        'Tomador' => [
                            'IdentificacaoTomador' => [
                                'CpfCnpj' => $conversao->soNumero($dados['clienteCnpjCpf']),
                                'InscricaoMunicipal' => $dados['clienteInscricaoMunicipal'],
                            ],
                            "RazaoSocial" => $dados['clienteRazao'],
                            'Endereco' => [
                                'xEndereco' => $dados['clienteEndereco'],
                                'Numero' => $dados['clienteNumeroEndereco'],
                                'Complemento' => '',
                                'Bairro' => $dados['clienteBairro'],
                                'CodigoMunicipio' => (!empty($dados['cidadeIbge']) ? $dados['cidadeIbge'] : $dados['nfsePrestadorCodigo_ibge']),
                                'Uf' => $dados['ufSigla'],
                                'CodigoPais' => '',
                                'Cep' => $conversao->soNumero($dados['clienteCep']),
                            ],
                            'Contato' => [
                                'Telefone' => $conversao->soNumero($dados['clienteFone']),
                                'Email' => $dados['clienteEmail'],
                                'Celular' => $conversao->soNumero($dados['clienteCelular']),
                            ],
                        ],
                    ],
                ],
            ],
            'Token' => $dados['nfseConfiguracaoToken'],
        ];

        return json_encode($dadosRetorno);
    }

    private function geraSequenciaRPS($codigoPrestador)
    {
        $novoCodigo = $this->codigoMaxTable('nfse_config_nota_fiscal', 'sequencia_lote');
        $novoCodigo++;
        $prestadorModel = new prestadorNotaFiscalServicoModel();
        $prestadorModel->update('nfse_config_nota_fiscal', ['sequencia_lote' => $novoCodigo, 'sequencia_rps' => $novoCodigo], " codigo_prestador = {$codigoPrestador} ");
        return $novoCodigo;
    }

    private function comunicaAPI($url, $dados)
    {
        $curl = new serviceCurlHelper();
        return $curl->request($url, 'POST', $dados, ['Content-Type:application/json',], 180, 10, false);
    }

    public function listaEmissoresNFSE()
    {
        $nf = new prestadorNotaFiscalServicoModel();
        $ret = $nf->read(null, ["LIMPA_CPF_CNPJ(cpf_cnpj) as codigo" => '', 'nome_fantasia as nome' => ''], null, null, " codigo > 0 and ativo = 1 ", null, null, null);
        print(json_encode($ret));
    }

    public function listaClientesNFSE()
    {
        $where = " nfse_nota_fiscal.codigo > 0 ";

        if ($this->GetParam('emitente'))
        {
            if ($this->GetParam('emitente') > 0)
            {
                $where .= " and LIMPA_CPF_CNPJ(nfse_config_prestador.cpf_cnpj) = " . $this->GetParam('emitente');
            }
        }

        $nf = new notaFiscalServicoGestorModel();
        $ret = $nf->getClienteNFSE($where);
        print(json_encode($ret));
    }

    public function listaStatusNFSE()
    {
        $nf = new notaFiscalServicoGestorModel();
        $ret = $nf->getStatusGroup(" codigo > 0 ");
        print(json_encode($ret));
    }

    public function enviarEmailNFSE()
    {
        $gestorsession = new GestorSession();
        $info = $_POST['codigoParametro'];

        if (count($info) < 1)
        {
            echo $gestorsession->toastErro('Erro', "E-mail não foi informado para envio", 4000)->toastShow();
            exit;
        }

        $listaDestinatarios = explode(',', $info['emails']);
        $listaTratada = null;

        foreach ($listaDestinatarios as $l)
        {
            $listaTratada[] = str_replace([';', ' '], ['', ''], $l);
        }

        if (is_null($listaTratada))
        {
            echo $gestorsession->toastErro('Erro', "E-mail não foi informado para envio", 4000)->toastShow();
            exit;
        }

        $listaDestinatarios = $listaTratada;
        $assunto = 'Gestor Rensoftware - NFS-e emitida';
        $dadosTemplate = [
            'assunto' => $assunto,
            'tomador_nome' => $info['tomador_nome'],
            'tomador_cnpj' => $info['tomador_cnpj'],
            'url_danfe' => $info['url_danfe'],
            'prestador_nome' => $info['prestador_nome'],
            'codigo_verificacao' => $info['codigo_verificacao'],
        ];
        $mensagem = $this->templateEmailNFSE($dadosTemplate);

        try
        {
            $email = new emailHelper();
            $email->setDestinatarios($listaDestinatarios)
                ->setRemetente('info@rensoftware.com.br')
                ->setAssunto($assunto)
                ->setMensagem($mensagem)
                ->enviarSmtp();

            echo $gestorsession->toastSucesso('Sucesso', "E-mail enviado com sucesso", 4000)->redirect('')->toastShow();
        }
        catch (\Exception $e)
        {
            echo $gestorsession->toastErro('Erro', 'Houve erros no envio dos e-mails', 4000)->toastShow();
        }
    }

    private function templateEmailNFSE($dados)
    {
        $ano = date('Y');
        $template = "
            <!DOCTYPE html>
            <html lang='pt-BR'>

            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>{$dados[assunto]}</title>
            </head>

            <body>

                <table align='center' border='0' cellpadding='0' cellspacing='0' height='100%' width='100%'
                    style='border-collapse: collapse; height: 100%; margin: 0; padding: 0; width: 100%; background-color: #f7f7f7'>
                    <tbody>
                        <tr>
                            <td align='center' valign='top'
                                style='height: 100%; margin: 0; padding: 40px; width: 100%; font-family: Helvetica,Arial,sans-serif; line-height: 160%'>

                                <table border='0' cellpadding='0' cellspacing='0'
                                    style='border-collapse: collapse; width: 600px; background-color: #ffffff; border: 1px solid #d9d9d9'>
                                    <tbody>
                                        <tr>
                                            <td align='center' valign='top'
                                                style='font-family: Helvetica,Arial,sans-serif; line-height: 160%'>

                                                <table align='center' border='0' cellpadding='0' cellspacing='0' width='100%'
                                                    style='border-collapse: collapse'>
                                                    <tbody>
                                                        <tr>
                                                            <td align='center'
                                                                style='background-color: #ffffff; font-family: Helvetica,Arial,sans-serif; line-height: 160%; padding-top: 40px; padding-bottom: 20px; background: #fff'>
                                                                <img src='https://rensoftware.com.br/wp-content/uploads/2018/02/rensoftware-tecnologia-em-sistemas-logo-854.png'
                                                                    alt='Rensoftware'
                                                                    style='border: 0; min-height: auto; line-height: 100%; outline: none; text-decoration: none; max-width: 200px; width: 200px'>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td style='font-family: Helvetica,Arial,sans-serif; line-height: 160%'>

                                                <table border='0' cellpadding='0' cellspacing='0' width='100%'
                                                    style='border-collapse: collapse; background-color: #ffffff; border-top: 1px solid #ffffff; border-bottom: 1px solid #ffffff'>
                                                    <tbody>
                                                        <tr>
                                                            <td valign='top'
                                                                style='font-family: Helvetica,Arial,sans-serif; line-height: 100%; color: #505050; font-size: 20px; font-weight: bold; padding-top: 0; padding-right: 0; padding-bottom: 0; padding-left: 0; text-align: left; vertical-align: middle'>
                                                                <div
                                                                    style='background-color:#1c55e0; width: 656px; height: 100px; border: 0; min-height: auto; line-height: 100%; outline: none; text-decoration: none'>
                                                                    <p
                                                                        style='font-family: Open Sans,sans-serif; line-height: 160%; padding-top: 34px; text-align: center; color: white; text-rendering: optimizeLegibility'>
                                                                        Nota Fiscal de Serviços Eletrônica – NFS-e
                                                                    </p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td
                                                style='font-family: Helvetica,Arial,sans-serif; line-height: 160%; color: #404040; font-size: 16px; padding-top: 64px; padding-bottom: 40px; padding-right: 72px; padding-left: 72px; background: #ffffff'>

                                                <table border='0' cellpadding='0' cellspacing='0' width='100%'
                                                    style='border-collapse: collapse; background-color: #ffffff'>
                                                    <tbody>

                                                        <tr>
                                                            <td
                                                                style='font-family: Helvetica,Arial,sans-serif; line-height: 160%; padding-bottom: 32px; width: 456px; height: 32px'>
                                                                <div align='justify' style='margin: 0'>
                                                                    <p>Prezado(a),</p>

                                                                    <p>{$dados[tomador_nome]}</p>

                                                                    <p>Enviamos aqui o link para acesso ao Danfe NFS-e emitida pelo
                                                                        nosso sistema</p>

                                                                    <p>
                                                                        Para visualizar o Danfe da NFS-e,
                                                                        <a href='{$dados[url_danfe]}'
                                                                            title='Validar a nota fiscal' target='_blank'
                                                                            rel='noreferrer'>clique aqui</a>
                                                                        ou acesse o site
                                                                        <a href='https://araguainato.webiss.com.br' target='_blank'
                                                                            rel='noreferrer'>https://araguainato.webiss.com.br
                                                                        </a>
                                                                    </p>

                                                                    <p>Código de Validação: {$dados[codigo_verificacao]}</p>

                                                                    <p>Atenciosamente,</p>

                                                                    <p>
                                                                        {$dados[prestador_nome]}
                                                                    </p>
                                                                </div>
                                                            </td>
                                                        </tr>

                                                    </tbody>
                                                </table>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td
                                                style='font-family: Helvetica,Arial,sans-serif; line-height: 160%; background: #ffffff'>

                                                <table border='0' cellpadding='0' cellspacing='0' width='100%'
                                                    style='border-collapse: collapse; background-color: #ffffff'>
                                                    <tbody>
                                                        <tr>
                                                            <td width='80%'
                                                                style='font-family: Helvetica,Arial,sans-serif; line-height: 160%; padding-bottom: 16px; text-align: center'>
                                                                <hr style='width: 80%; border: 0; border-top: 1px solid #ddd'>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                style='font-family: Helvetica,Arial,sans-serif; line-height: 160%; padding-bottom: 16px; text-align: center; padding-left: 12%; padding-right: 12%'>
                                                                <p style='margin: 0; color: #999; font-size: 12px'>
                                                                    E-mail enviado automaticamente, por favor não responder.
                                                                </p>

                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td
                                                                style='font-family: Helvetica,Arial,sans-serif; line-height: 160%; padding-bottom: 16px; text-align: center'>
                                                                <hr
                                                                    style='margin-right: auto; margin-left: auto; width: 30px; border: 0; border-top: 1px solid #ddd'>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                style='font-family: Helvetica,Arial,sans-serif; line-height: 160%; padding-bottom: 40px; text-align: center'>
                                                                <p style='margin: 0; color: #999; font-size: 12px'>
                                                                    © {$ano} Todos os direitos reservados.
                                                                </p>
                                                                <span style='color: #ffffff; font-size: 0; min-height: 0'></span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                            </td>
                        </tr>
                    </tbody>
                </table>

            </body>

            </html>";

        return $template;
    }
}
