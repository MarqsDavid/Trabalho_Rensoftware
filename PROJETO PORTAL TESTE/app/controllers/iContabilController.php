<?php

// ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class iContabil extends Controller
{
    public function index_Action()
    {
        $conversao = new conversaoHelper();
        $whereUnidade = null;

        //se o tipo do usuario que esta acessando for cliente
        if ($_SESSION['userData']['tipo_entidade'] == 2)
        {
            $pessoa = new pessoaModel();
            $tokenCliente = $pessoa->consultaInfoEmpresa('tipo_entidade = 2 and codigo_entidade =' . $_SESSION['dataEntidade'][0]['codigoEntidade']);
            header('Location: /iContabil/dadosFiscais/' . date("Y") . '/11/empresa/' . $this->criptografaParametro($tokenCliente[0]['token_entidade']) . '');
        }

        if ($_SESSION['userData']['tipo_entidade'] == 1 && !$this->getParam('contabilidade'))
        {
            header('Location: /contabilidade/index/' . date("Y") . '/57/ac/2/msg/É necessário selecionar uma contabilidade antes de acessar o Integrador Contábil/status/1');
        }

        if ($this->getParam('contabilidade'))
        {
            if ($this->getParam('contabilidade') != null)
            {
                //verifica se o usuario atual pode visualizar todos os clientes da contabilidade ou só os que pertencem a ele
                $codigoContabilidade = $this->descriptografaParametro($this->getParam('contabilidade'));

                if ($this->VerificaAction(43) == true && $_SESSION['dataEntidade'][0]['codigoEntidade'] == 1)
                {
                    $whereUnidade = null;
                }
                else
                {
                    $whereUnidade = ' and cliente.representante_codigo =' . $_SESSION['dataEntidade'][0]['codigoEntidade'];
                }
            }
        }
        else
        {
            if ($_SESSION['userData']['tipo_entidade'] == 3)
            {
                $codigoContabilidade = $_SESSION['dataEntidade'][0]['codigoEntidade'];
            }
        }

        if (!is_null($codigoContabilidade))
        {
            $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);
            $whereListaCliente = "contabilidade_codigo = {$codigoContabilidade} {$whereUnidade}";

            if (!empty($filtro["nome"]))
            {
                $cnpjConsulta = $conversao->soNumero($filtro["nome"]);

                if (!empty($cnpjConsulta) && strlen($cnpjConsulta) >= (strlen($filtro["nome"]) - 4))
                {
                    $whereListaCliente .= " AND LIMPA_CPF_CNPJ(cliente.cnpjCpf) like '%{$cnpjConsulta}%'";
                }
                else 
                {
                    $whereListaCliente .= " AND (cliente.nome like '%{$filtro["nome"]}%' OR cliente.razao like '%{$filtro["nome"]}%')";
                }
            }

            $cliente = new clienteModel();
            $listaClienteContabilidade = $cliente->consultaClientedadeAll(null, null, null, null, $whereListaCliente, null, 'cliente.nome asc', null);
            $dados['listaClienteContabilidade'] = $listaClienteContabilidade;

            $listaCnpjCpfCliente = "'" . implode("','", $conversao->soNumero(array_column($dados['listaClienteContabilidade'], 'cnpjCpf'))) . "'";
            $iContabil = new iContabilModel();

            if ($this->getQueryStrinParametro($_SERVER["REQUEST_URI"])["mesAtual"] == true)
            {
                $pInicial = date('Y-m-01');
                $pFinal = date('Y-m-t');
            }
            else
            {
                $pInicial = date('Y-m-01', strtotime('-1 Month'));
                $pFinal = date('Y-m-t', strtotime('-1 Month'));
            }

            $totalClienteFinanceiroSpeed = $iContabil->consultaArquivoAll(null, ["cnpj_cpf_cliente as totalClienteArquivo" => ""], "arquivos", null, "p_inicial >= '" . $pInicial . "' and p_final <= '" . $pFinal . "'", "AND cnpj_cpf_cliente IN (" . $listaCnpjCpfCliente . ") group by cnpj_cpf_cliente", null, null);
            $totalClienteArquivoXml = $iContabil->consultaArquivoAll(null, ["cnpj_empresa_vinculada as totalClienteArquivo" => ""], "arquivos_xmls", null, "data_criacao >= '" . $pInicial . "' and data_criacao <= '" . $pFinal . "'", "AND cnpj_empresa_vinculada IN (" . $listaCnpjCpfCliente . ") group by cnpj_empresa_vinculada", null, null);

            $listaCnpjCpf = array_column(array_merge($totalClienteFinanceiroSpeed, $totalClienteArquivoXml), 'totalClienteArquivo');

            $dados['totalArquivo'] = count(array_unique($listaCnpjCpf));
        }

        $this->view('integradorContabil/dashboard', $dados);
    }

    public function totalArquivo()
    {
        $conversao = new conversaoHelper();

        $codigoContabilidade = $this->descriptografaParametro($this->getParam('codigoContabilidade'));

        $cliente = new clienteModel();
        $listaClienteContabilidade = $cliente->consultaClientedadeAll(null, null, null, null, "contabilidade_codigo =" . $codigoContabilidade, null, 'cliente.nome asc', null);

        $listaCnpjCpfCliente = "'" . implode("','", $conversao->soNumero(array_column($listaClienteContabilidade, 'cnpjCpf'))) . "'";

        $iContabil = new iContabilModel();
        $totalClienteFinanceiroSpeed = $iContabil->consultaArquivoAll(null, ["cnpj_cpf_cliente as totalClienteArquivo" => ""], "arquivos", null, "p_inicial >= '" . $this->getParam('pInicial') . "' and p_final <= '" . $this->getParam('pFinal') . "'", "AND cnpj_cpf_cliente IN (" . $listaCnpjCpfCliente . ") group by cnpj_cpf_cliente", null, null);
        $totalClienteArquivoXml = $iContabil->consultaArquivoAll(null, ["cnpj_empresa_vinculada as totalClienteArquivo" => ""], "arquivos_xmls", null, "data_criacao >= '" . $this->getParam('pInicial') . "' and data_criacao <= '" . $this->getParam('pFinal') . "'", "AND cnpj_empresa_vinculada IN (" . $listaCnpjCpfCliente . ") group by cnpj_empresa_vinculada", null, null);

        $listaCnpjCpf = array_column(array_merge($totalClienteFinanceiroSpeed, $totalClienteArquivoXml), 'totalClienteArquivo');

        foreach (array_unique($listaCnpjCpf) as $valor)
        {
            $listaCnpj[] = $conversao->maskCpfCnpj($valor);
        }

        if ($this->getParam('enviado') == 'false')
        {
            $listaCnpjArquivonaoenviado = array_diff(array_column($listaClienteContabilidade, 'cnpjCpf'), $listaCnpj);
            $listaCnpjIn = "'" . implode("','", $listaCnpjArquivonaoenviado) . "'";
        }
        else
        {
            $listaCnpjIn = "'" . implode("','", $listaCnpj) . "'";
        }

        $listaClienteFinal = $cliente->consultaClientedadeAll(null, null, null, null, "cliente.cnpjCpf IN(" . $listaCnpjIn . ")", null, "cliente.nome ASC", null);
        $dados['listaCliente'] = $listaClienteFinal;

        $this->view('integradorContabil/totalArquivoEnviado', $dados);
    }

    public function dadosXml()
    {
        $dados['ordem'] = [
            'Data de envio crescente',
            'Data de envio decrescente',
            'Nome destinatário crescente',
            'Nome destinatário decrescente',
            'Data documento crescente',
            'Data documento decrescente',
            'Tipo de documento'
        ];
        $limite = 100;
        $filtrosPesquisa = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);

        $cliente = new pessoaModel();
        $dados['perfilEmpresa'] = $cliente->consultaPerfilEmpresa($this->descriptografaParametro($this->getParam('empresa')));

        $conversao = new conversaoHelper();
        $iContabil = new iContabilModel();
        $cnpjEmpresaVinculada = $conversao->soNumero($dados['perfilEmpresa'][0]['cnpjCpf']);
        $anoPrimeiroRegistro = $iContabil->read(null, ["year(data_hora_emissao) ano" => ""], "arquivos_xmls", null, "cnpj_empresa_vinculada = '{$cnpjEmpresaVinculada}'", null, "data_hora_emissao ASC", 1);

        if (!empty($anoPrimeiroRegistro))
        {
            $dados["anoInicialFiltro"] = $anoPrimeiroRegistro[0]["ano"];
        }
        
        $filtro = "ax.cnpj_empresa_vinculada = '{$cnpjEmpresaVinculada}'";

        if ($filtrosPesquisa['buscarString'] != '') //verifica se esta sendo pesquisado pela chave do arquivo
        {
            $parametroString = $conversao->soNumero(trim($filtrosPesquisa['buscarString']));

            if (!empty($parametroString))
            {
                if (strlen($parametroString) > 14)
                {
                    $filtro .= " AND ax.chave = '{$parametroString}'";
                }
                else 
                {
                    $filtro .= " AND ax.cnpj_cpf_dest = '{$parametroString}'";
                }
            }
            else 
            {
                $filtro .= " AND ax.nome_dest LIKE '%{$filtrosPesquisa["buscarString"]}%'";
            }
        }
        else
        {
            $mesConsulta = empty($filtrosPesquisa["mesReferencia"]) ? date("m") : $filtrosPesquisa["mesReferencia"];
            $anoConsulta = empty($filtrosPesquisa["anoReferencia"]) ? date("Y") : $filtrosPesquisa["anoReferencia"];

            if (intval($mesConsulta) < 10)
            {
                $mesConsulta = "0" . intval($mesConsulta);
            }

            $filtro .= " AND ((MONTH(ax.data_entrada) = '{$mesConsulta}' AND YEAR(ax.data_entrada) = {$anoConsulta}) OR (MONTH(ax.data_hora_emissao) = '{$mesConsulta}' AND YEAR(ax.data_hora_emissao) = {$anoConsulta}))";

            if (!empty($filtrosPesquisa['tipoArquivoXml']))
            {
                $tipoArquivo = array_filter($filtrosPesquisa['tipoArquivoXml'], function ($item) { return ($item > 0) ? $item : null; });

                if (!empty($tipoArquivo))
                {
                    $tipoArquivo = implode(",", $tipoArquivo);
                    $filtro .= " AND ax.tipo_arquivo_id IN({$tipoArquivo})";
                }
            }
        }

        switch ($filtrosPesquisa['ordenacao'])
        {
            case 1:
                $ordenacao = 'ax.data_hora_emissao DESC';
                break;
            case 2:
                $ordenacao = 'ax.nome_dest ASC';
                break;
            case 3:
                $ordenacao = 'ax.nome_dest DESC';
                break;
            case 4:
                $ordenacao = 'ax.data_hora_emissao ASC';
                break;
            case 5:
                $ordenacao = 'ax.data_hora_emissao DESC';
                break;
            case 6:
                $ordenacao = 'ax.tipo_arquivo_id ASC';
                break;
            default:
                $ordenacao = 'ax.data_hora_emissao ASC';
        }

        $listaArquivoXml = $iContabil->consultaArquivoXml(null, null, null, null, $filtro, null, $ordenacao, $limite);
        $dados['arquivoXml'] = $listaArquivoXml;

        $model = new Model();
        $dados["emDownloadFila"] = $model->read(null, ["codigo" => ""], "fila_controle", null, "status = 1 AND nome = 'Fila download arquivo XML' AND codigo_funcionario = " . $this->auth->userData('codigo_funcionario'));

        $this->view('integradorContabil/dadosXml', $dados);
    }

    public function versoesArquivo()
    {
        $idArquivo = $this->descriptografaParametro($this->getParam('arquivo'));
        $tipo = $this->descriptografaParametro($this->getParam('tipo'));

        if ($tipo == 'fiscal')
        {
            $iContabil = new iContabilModel();
            $listaArquivoFiscal = $iContabil->versoesArquivoFiscal(null, null, null, null, 'a.id =' . $idArquivo, null, 'vs.numero_versao desc', 50);
            $dados['arquivoFiscal'] = $listaArquivoFiscal;
        }

        $this->view('integradorContabil/versoesArquivos', $dados);
    }

    public function eventosArquivoXml()
    {
        $chaveArquivoPai = $this->descriptografaParametro($this->getParam('chave'));

        $iContabil = new iContabilModel();
        $listaArquivoXml = $iContabil->consultaArquivoXml(null, null, null, null, 'ax.chave = "' . $chaveArquivoPai . '" ', null, null, 20);
        $dados['arquivoXml'] = $listaArquivoXml;

        $listaNomeArquivoXml = $iContabil->consultaArquivoXml(null, null, null, null, 'chave = "' . $chaveArquivoPai . '" and chave_ref = ""', null, null, 1);
        $dados['nomeArquivo'] = $listaNomeArquivoXml['dados'];
        
        $this->view('integradorContabil/eventosArquivoXml', $dados);
    }

    public function baixarArquivo()
    {
        $idArquivo = null;

        if (!empty($this->GetParam('idArquivo')))
        {
            $idArquivo = [$this->GetParam('idArquivo')];
        }
        elseif (!empty($_POST['idArquivo']))
        {
            $idArquivo = $_POST['idArquivo'];
        }

        if ($_POST['baixarTodosOuSelecuinados'] != 'todos')
        {
            if ($idArquivo[0] == '') //verifica se a variavel com os arquivos é null
            {
                $this->mqttNotifica(1, "Você precisa selecionar pelo menos um arquivo antes de clicar em baixar");
                exit;
            }
        }
        else
        {
            $this->mqttNotifica(1, "Iniciando download dos arquivos ao encerrar o processo você será notificado");
        }

        $diretorio = "uploads/arquivoDownloadTemp/";
        $subDiretorioTemp = 'subDiretorioTemp_' . date('d');
        $pastaDeOntem = scandir($diretorio);

        foreach ($pastaDeOntem as $temAntigo) //verifica se tem uma pasta de antiga
        {
            if ($temAntigo != $subDiretorioTemp && $temAntigo != '.' && $temAntigo != '..' && $temAntigo != 'Thumbs.db')
            {
                $this->limpaPasta($diretorio . $temAntigo . '/');
                rmdir($diretorio . $temAntigo . '/');
            }
        }

        if (!is_dir($diretorio . $subDiretorioTemp))
        {
            mkdir($diretorio . $subDiretorioTemp, 0777, true); // Cria pasta temporaria
        }

        $diretorio = $diretorio . $subDiretorioTemp . '/';

        foreach ($idArquivo as $ar)
        {
            $dadosDescriptografados[] = $this->descriptografaParametro($ar);
        }

        $arquivos = '"' . implode('","', $dadosDescriptografados) . '"';

        if ($arquivos == '')
        {
            header('Location: ' . $this->getEstadoUrl('/iContabil/dadosFiscais'));
            exit;
        }

        AsyncHelper::Start();

        $filaControleModel = new Model();
        $filaControleModel->_tabela = "fila_controle";
        $filaControleModel->insert(null, [
            "status" => 1,
            "nome" => "Fila download arquivo XML",
            "inicio_envio" => date("Y-m-d H:i:s"),
            "codigo_funcionario" => $this->auth->userData('codigo_funcionario'),
            "tamanho" => 0
        ]);
        $codigoFila = $filaControleModel->codigoMax("fila_controle");

        if ($this->getParam('tipo') == 'fiscal') //se for arquivos fiscais
        {
            $iContabil = new iContabilModel();
            $listaArquivoFiscal = $iContabil->listaVersaoArquivoFiscalDownload(null, null, null, null, "a.id IN ({$arquivos})", null, null, null);
            $geraNome = 'arquivoFiscal' . $_SESSION['userData']['codigo'] . date('dmYhis');//gerar nome para a pasta temporaria

            mkdir($diretorio . $geraNome, 0777, true); // Cria pasta temporaria

            $awsDownload = new awsHelper();
            $total = count($listaArquivoFiscal);
            $ii = 1;

            foreach ($listaArquivoFiscal as $arquivoLista)
            {
                $bucket = model::configuracao()['bucketAction'];

                $awsDownload->setNomeArquivo($arquivoLista['caminho_s3_versao']);
                $awsDownload->setNomeBucket($bucket['iContabil']);

                $nomeArquivo = $arquivoLista['nome'];
                $awsDownload->baixarCriarArquivoDireto($diretorio . $geraNome . '/' . $nomeArquivo);

                $arquivoCriado[] = $diretorio . $geraNome . '/' . $nomeArquivo;

                $porcento = ($ii / $total) * 100;
                $this->mqttNotifica(1, "Download em " . ceil($porcento) . "%, baixando arquivo {$ii} de {$total}");
                $ii++;
            }
        }
        else if ($this->getParam('tipo') == 'xml')
        {
            $iContabil = new iContabilModel();
            $conversao = new conversaoHelper();

            if ($_POST['baixarTodosOuSelecuinados'] == 'todos')
            {
                $resultado = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);

                $cliente = new pessoaModel();
                $dados['perfilEmpresa'] = $cliente->consultaPerfilEmpresa($this->descriptografaParametro($this->getParam('empresa')));

                $filtro = 'ax.cnpj_empresa_vinculada = "' . $conversao->soNumero($dados['perfilEmpresa'][0]['cnpjCpf']) . '"';

                //verifica se esta sendo pesquisado pela chave do arquivo
                if ($_POST['chaveArquivo'] != '')
                {
                    $filtro .= " and ax.chave = '{$_POST['chaveArquivo']}'";
                }
                else
                {
                    if ($_POST['tipoArquivoXml'] != '')
                    {
                        $filtro .= " and ax.tipo_arquivo_id = '{$_POST['tipoArquivoXml']}'";
                    }

                    $mesConsulta = empty($resultado["mesReferencia"]) ? date("m") : $resultado["mesReferencia"];
                    $anoConsulta = empty($resultado["anoReferencia"]) ? date("Y") : $resultado["anoReferencia"];
                    $dataInicial = "{$anoConsulta}-{$mesConsulta}-01";
                    $dataFinal = "{$anoConsulta}-{$mesConsulta}-31";
                    $filtro .= ' and (';

                    if ($resultado['tipoArquivoXml'][0] != '' && !in_array(-1, $resultado['tipoArquivoXml']))
                    {
                        $key = array_search(63, $resultado['tipoArquivoXml']);

                        if ($key !== false && count($resultado['tipoArquivoXml']) > 1)
                        {
                            unset($resultado['tipoArquivoXml'][$key]);

                            $tiposConsulta = implode(',', $resultado['tipoArquivoXml']);
                            $filtro .= " (tipo_arquivo_id not in(63) and ax.tipo_arquivo_id in ({$tiposConsulta}) and date(ax.data_hora_emissao) >= '" . $dataInicial . "' and date(ax.data_hora_emissao) <= '" . $dataFinal . "')";
                            $filtro .= " || (ax.tipo_arquivo_id in (63) and date(ax.data_entrada) >= '" . $dataInicial . "' and date(ax.data_entrada) <= '" . $dataFinal . "')";
                        }
                        elseif ($key !== false && count($resultado['tipoArquivoXml']) == 1)
                        {
                            $filtro .= " ax.tipo_arquivo_id in (63) and date(ax.data_entrada) >= '" . $dataInicial . "' and date(ax.data_entrada) <= '" . $dataFinal . "'";
                        }
                        elseif ($key !== true && count($resultado['tipoArquivoXml']) > 0)
                        {
                            $tiposConsulta = implode(',', $resultado['tipoArquivoXml']);
                            $filtro .= " tipo_arquivo_id not in(63) and ax.tipo_arquivo_id in({$tiposConsulta}) and date(ax.data_hora_emissao) >= '" . $dataInicial . "' and date(ax.data_hora_emissao) <= '" . $dataFinal . "'";
                        }
                    }
                    elseif (((in_array(-1, $resultado['tipoArquivoXml'])) && count($resultado['tipoArquivoXml']) == 1) || !isset($resultado['tipoArquivoXml']))
                    {
                        $filtro .= " (date(ax.data_hora_emissao) >= '" . $dataInicial . "' and date(ax.data_hora_emissao) <= '" . $dataFinal . "'  and ax.tipo_arquivo_id not in(63))";
                        $filtro .= " || (date(ax.data_entrada) >= '" . $dataInicial . "' and date(ax.data_entrada) <= '" . $dataFinal . "' and ax.tipo_arquivo_id in(63))";
                    }
                    elseif ((in_array(-1, $resultado['tipoArquivoXml'])))
                    {
                        $filtro .= " (date(ax.data_hora_emissao) >= '" . $dataInicial . "' and date(ax.data_hora_emissao) <= '" . $dataFinal . "'  and ax.tipo_arquivo_id not in(63))";
                        $filtro .= " || (date(ax.data_entrada) >= '" . $dataInicial . "' and date(ax.data_entrada) <= '" . $dataFinal . "' and ax.tipo_arquivo_id in(63))";
                    }
                    else
                    {
                        $filtro .= " (date(ax.data_hora_emissao) >= '" . $dataInicial . "' and date(ax.data_hora_emissao) <= '" . $dataFinal . "'  and ax.tipo_arquivo_id not in(63))";
                        $filtro .= " || (date(ax.data_entrada) >= '" . $dataInicial . "' and date(ax.data_entrada) <= '" . $dataFinal . "' and ax.tipo_arquivo_id in(63))";
                    }

                    $filtro .= ')';
                    $listaArquivoFiscal = $iContabil->consultaArquivoXmlDownload(null, null, null, null, $filtro, null, null, null);
                }
            }
            else
            {
                $listaArquivoFiscal = $iContabil->consultaArquivoXmlDownload(null, null, null, null, "ax.id IN ({$arquivos})", null, null, null);
            }

            $geraNome = 'arquivoXml' . $_SESSION['userData']['codigo'] . date('dmYhis');//gerar nome para a pasta temporaria

            mkdir($diretorio . $geraNome, 0777, true); // Cria pasta temporaria

            $total = count($listaArquivoFiscal);
            $ii = 1;
            $arquivoCriado = [];
            $bucket = model::configuracao()['bucketAction'];
            $awsDownload = new awsHelper();

            foreach ($listaArquivoFiscal as $arquivoLista)
            {
                $nomeArquivo = $arquivoLista['nome_arquivo'];
                $arq = $diretorio . $geraNome . '/' . $nomeArquivo;

                $awsDownload->setNomeArquivo($arquivoLista['s3_key']);
                $awsDownload->setNomeBucket($bucket['bucketPastaIContabil']);
                $awsDownload->baixarCriarArquivoDireto($arq);

                $arquivoCriado[] = $arq;
                $porcento = ($ii / $total) * 100;

                $this->mqttNotifica(2, ["mensagem" => "Download em " . ceil($porcento) . "%, baixando arquivo {$ii} de {$total}", "tipo" => "download"]);
                $ii++;
            }
        }

        if (count($arquivoCriado) == 1)
        {
            if ($this->GetParam('tipoDownload') == 'unico')
            {
                $filaControleModel->update(null, ["status" => 2, "fim_envio" => date("Y-m-d H:i:s"), "tamanho" => count($listaArquivoFiscal)], "codigo = {$codigoFila}");
                $this->mqttNotifica(2, ["mensagem" => "Arquivo baixado com sucesso!", "rota" => "linkDownload", "url" => "/" . $arquivoCriado[0]]);
                exit;
            }
            elseif ($this->GetParam('tipoDownload') != 'unico')
            {
                $filaControleModel->update(null, ["status" => 2, "fim_envio" => date("Y-m-d H:i:s"), "tamanho" => count($listaArquivoFiscal)], "codigo = {$codigoFila}");
                $this->mqttNotifica(2, ["mensagem" => "Arquivos baixados com sucesso!", "rota" => "linkDownload", "url" => "/" . $arquivoCriado[0]]);
                exit;
            }
        }

        $nomeZip = $diretorio . $geraNome . '/' . $geraNome . '_' . $arquivoLista['cnpj_empresa_vinculada'] . '.zip';
        $compctar = new exportaDadosHelper();
        $compctar->zip($nomeZip, $arquivoCriado);

        $this->mqttNotifica(2, ["mensagem" => "Pacotede arquivos baixados com sucesso!", "rota" => "linkDownload", "url" => "/" . $nomeZip]);
        
        $filaControleModel->update(null, ["status" => 2, "fim_envio" => date("Y-m-d H:i:s"), "tamanho" => count($listaArquivoFiscal)], "codigo = {$codigoFila}");

        AsyncHelper::Finish();
    }

    public function baixarVersaoArquivo()
    {
        set_time_limit(0);

        $idArquivo = null;
        $postAjax = true;

        if (!is_null($this->getParam('idArquivo')))
        {
            $idArquivo = [$this->getParam('idArquivo')];
        }
        if (isset($_POST['idArquivo']))
        {
            $idArquivo = $_POST['idArquivo'];
        }

        //verifica se a variavel com os arquivos é null
        if ($idArquivo[0] == '')
        {
            if ($this->getParam('tipo') == 'fiscal')
            {
                $urlVolta = $this->getEstadoUrl('/iContabil/versoesArquivo');
            }
            elseif ($this->getParam('tipo') == 'xml')
            {
                $urlVolta = $this->getEstadoUrl('/iContabil/eventosArquivoXml');
            }

            $result = array(
                "tipo" => 1,
                "modal" => true,
                "titulo" => "Atenção",
                "descricao" => "Você precisa selecionar pelo menos um arquivo antes de baixar",
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 5000,
                "redirecionamento" => true,
                "btnClose" => true,
                "irPara" => ''
            );
            $this->setAlertMsg($result);
            echo json_encode($result);

            header('Location: ' . $urlVolta);
            exit;
        }

        $diretorio = "uploads/arquivoDownloadTemp/";
        $subDiretorioTemp = 'subDiretorioTemp_' . date('d');
        $pastaDeOntem = scandir($diretorio);

        //verifica se tem uma pasta de antiga
        foreach ($pastaDeOntem as $temAntigo)
        {
            if ($temAntigo != $subDiretorioTemp && $temAntigo != '.' && $temAntigo != '..' && $temAntigo != 'Thumbs.db')
            {
                //apaga a pasta temp do dia anterior
                $this->limpaPasta($diretorio . $temAntigo . '/');
                rmdir($diretorio . $temAntigo . '/');
            }
        }

        if (!is_dir($diretorio . $subDiretorioTemp))
        {
            mkdir($diretorio . $subDiretorioTemp, 0777, true); // Cria pasta temporaria
        }

        $diretorio = $diretorio . $subDiretorioTemp . '/';

        foreach ($idArquivo as $ar)
        {
            $dadosDescriptografados[] = $this->descriptografaParametro($ar);
        }

        $arquivos = implode(',', $dadosDescriptografados);

        if ($arquivos == '')
        {
            header('Location: ' . $this->getEstadoUrl('/iContabil/dadosFiscais'));
        }
        else
        {
            //se for arquivos fiscais
            if ($this->getParam('tipo') == 'fiscal')
            {
                $iContabil = new iContabilModel();
                $listaArquivoFiscal = $iContabil->versoesArquivoFiscal(null, null, null, null, "vs.id IN ({$arquivos})", null, null, null);

                $geraNome = 'arquivoFiscal' . $_SESSION['userData']['codigo'] . date('dmYhis');//gerar nome para a pasta temporaria

                mkdir($diretorio . $geraNome, 0777, true); // Cria pasta temporaria

                $awsDownload = new awsHelper();

                foreach ($listaArquivoFiscal as $arquivoLista)
                {
                    $bucket = model::configuracao()['bucketAction'];

                    $awsDownload->setNomeArquivo($arquivoLista['caminho_s3_versao']);
                    $awsDownload->setNomeBucket($bucket['iContabil']);

                    $nomeArquivo = $arquivoLista['numero_versao'] . '_' . $arquivoLista['nome'];
                    $resultado = $awsDownload->baixarCriarArquivoDireto($diretorio . $geraNome . '/' . $nomeArquivo);

                    if ($resultado != false)
                    {
                        $arquivoCriado[] = $diretorio . $geraNome . '/' . $nomeArquivo;
                    }
                }
            }

            //se for arquivos fiscais
            if ($this->getParam('tipo') == 'xml')
            {
                $iContabil = new iContabilModel();
                $limiteConsultaDownload = count($idArquivo);

                $listaArquivoFiscal = $iContabil->consultaArquivoXml(null, null, null, null, "ax.id IN ({$arquivos})", null, null, $limiteConsultaDownload);
                $listaArquivoFiscal = $listaArquivoFiscal['dados'];

                $geraNome = 'arquivoXml' . $_SESSION['userData']['codigo'] . date('dmYhis');//gerar nome para a pasta temporaria

                mkdir($diretorio . $geraNome, 0777, true); // Cria pasta temporaria

                $awsDownload = new awsHelper();

                foreach ($listaArquivoFiscal as $arquivoLista)
                {
                    $bucket = model::configuracao()['bucketAction'];
                    $awsDownload->setNomeArquivo($arquivoLista['s3_key']);
                    $awsDownload->setNomeBucket($bucket['bucketPastaIContabil']);

                    $nomeArquivo = $arquivoLista['nome_arquivo'];
                    $awsDownload->baixarCriarArquivoDireto($diretorio . $geraNome . '/' . $nomeArquivo);

                    $arquivoCriado[] = $diretorio . $geraNome . '/' . $nomeArquivo;
                }
            }

            if (count($arquivoCriado) == 1)
            {
                $baixar = new downloadHelper();
                $baixar->forcaDownload($arquivoCriado[0]);
            }

            $nomeZip = $diretorio . $geraNome . '/' . $geraNome . '_' . $arquivoLista['cnpj_cpf_cliente'] . '.zip';
            $compctar = new exportaDadosHelper();
            $compctar->zip($nomeZip, $arquivoCriado);

            if ($postAjax == false)
            {
                header('Location: /' . $nomeZip);
            }
            else
            {
                $result = array(
                    "tipo" => 1,
                    "modal" => true,
                    "titulo" => "Concluído",
                    "descricao" => "Arquivos baixados com sucesso!",
                    "desktop" => false,
                    "tipoMsg" => "success",
                    "ocultarAuto" => true,
                    "tempoDuracao" => 3000,
                    "redirecionamento" => true,
                    "btnClose" => true,
                    "irPara" => '/' . $nomeZip
                );

                $this->setAlertMsg($result);
                echo json_encode($result);
            }
        }
    }

    public function getListaArquivosFiscais()
    {
        $conversao = new conversaoHelper();

        $listaCliente = explode(',', $_POST['filtro']);

        $listaCliente = $conversao->soNumero(array_values($listaCliente));

        $in = "'" . implode("','", $listaCliente) . "'";

        $iContabil = new iContabilModel();

        $periodo = 12;

        for ($i = 1; $i <= $periodo; $i++)
        {
            $listaTipoArquivoFiscal[] = $iContabil->consultaArquivoAll(
                null,
                [
                    "count(id) as total" => ""
                ],
                'arquivos',
                null,
                "cnpj_cpf_cliente in(" . $in . ")",
                "AND MONTH(created_at) = '" . $i . "' AND YEAR(created_at) = '" . date("Y") . "' ",
                null,
                null
            );
        }

        foreach ($listaTipoArquivoFiscal as $valor)
        {
            $lista[] = $valor[0]["total"];
        }

        echo json_encode(["mes" => $conversao->getMes(true), "label" => "Total de arquivos enviados  " . date("Y") . "", "data" => $lista]);
    }

    public function dadosFinanceiros()
    {
        $cliente = new pessoaModel();
        $dados['perfilEmpresa'] = $cliente->consultaPerfilEmpresa($this->descriptografaParametro($this->getParam('empresa')));

        $contabilidade = new contabilidadeModel();
        $sistemaContabil = $contabilidade->consultaSistema(null, null, null, null, 'contabilidade.codigo =' . $dados['perfilEmpresa'][0]['codigoContabilidade'], null, null, null);
        $dados['parametroConfigIntegrador']['sistemaContabil'] = $sistemaContabil[0]['codigoAppContabil'];

        $configCliente = new configuracaoClienteIntegracaoModel();
        $dados['parametroConfigIntegrador']['cliente'] = $configCliente->consultaConfiguracaoClienteIntegracao(null, null, null, null, 'codigo_cliente =' . $dados['perfilEmpresa'][0]['codEntidade'], null, null, null);

        $filtrosPesquisa = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);
        if (count($filtrosPesquisa) > 0)
        {
            $conversao = new conversaoHelper();
            $filtro = 'af.cnpj_cpf_cliente = "' . $conversao->soNumero($dados['perfilEmpresa'][0]['cnpjCpf']) . '"';
            $dataInicial = $this->converteData->ConvDataAmericano($filtrosPesquisa['dataInicial']);
            $dataFinal = $this->converteData->ConvDataAmericano($filtrosPesquisa['dataFinal']);

            if ($filtrosPesquisa['dataInicial'] != '' && $filtrosPesquisa['dataFinal'])
            {

                //filtros dos tipos de arquivos - recebimentos notas fiscais
                if ($filtrosPesquisa['tipoFinanceiro'] == '5200NF' || !$filtrosPesquisa['tipoFinanceiro'])
                {
                    $join = 'inner join registro_5200 rg on rg.arquivo_id = af.id';
                    $filtro .= ' and rg.TipoDocumento = "NOTAFISCAL" and rg.status = 1';
                    $filtro .= " and date(rg.Recebimento) >= '" . $dataInicial . "' and date(rg.Recebimento) <= '" . $dataFinal . "'";
                    $colunas = ['rg.codigoID' => '', 'DataEmissao' => '', 'rg.NomeCliente' => '', 'OrigemDocumento' => '', 'VencimentoParcela' => '', 'Recebimento' => '', 'ValorRecebido' => '', 'Historico' => ''];
                }

                //filtros dos tipos de arquivos - recebimentos cumpom fiscal
                elseif ($filtrosPesquisa['tipoFinanceiro'] == '5200CP')
                {
                    $join = 'inner join registro_5200 rg on rg.arquivo_id = af.id';
                    $filtro .= ' and rg.TipoDocumento = "CUPOM" and rg.status = 1';
                    $filtro .= " and date(rg.Recebimento) >= '" . $dataInicial . "' and date(rg.Recebimento) <= '" . $dataFinal . "'";
                    $colunas = ['rg.codigoID' => '', 'DataEmissao' => '', 'rg.NomeCliente' => '', 'OrigemDocumento' => '', 'VencimentoParcela' => '', 'Recebimento' => '', 'ValorRecebido' => '', 'Historico' => ''];
                }

                //filtros dos tipos de arquivos - recebimentos não fiscal
                elseif ($filtrosPesquisa['tipoFinanceiro'] == 4200)
                {
                    $join = 'inner join registro_4200 rg on rg.arquivo_id = af.id';
                    $filtro .= ' and rg.status = 1';
                    $filtro .= " and date(rg.Recebimento) >= '" . $dataInicial . "' and date(rg.Recebimento) <= '" . $dataFinal . "'";
                    $colunas = ['rg.codigoID' => '', 'DataEmissao' => '', 'rg.NomeCliente' => '', 'OrigemDocumento' => '', 'Vencimento as VencimentoParcela' => '', 'Recebimento' => '', 'ValorRecebido' => '', 'Historico' => ''];
                }

                //filtros dos tipos de arquivos - pagamentos fiscais
                elseif ($filtrosPesquisa['tipoFinanceiro'] == 5100)
                {
                    $join = 'inner join registro_5100 rg on rg.arquivo_id = af.id
                             left join registro_0010 forn on rg.CpfCnpj = forn.CpfCnpj';
                    $filtro .= ' and rg.status = 1';
                    $filtro .= " and date(rg.Pagamento) >= '" . $dataInicial . "' and date(rg.Pagamento) <= '" . $dataFinal . "'";
                    $colunas = ['rg.codigoID' => '', 'DataEmissao' => '', 'forn.Nome' => '', 'OrigemDocumento' => '', 'Pagamento' => '', 'ValorPago' => '', 'Historico' => ''];
                }

                //filtros dos tipos de arquivos - pagamentos não fiscais
                elseif ($filtrosPesquisa['tipoFinanceiro'] == 4100)
                {
                    $join = 'inner join registro_4100 rg on rg.arquivo_id = af.id
                             left join registro_0010 forn on rg.CpfCnpj = forn.CpfCnpj';
                    $filtro .= ' and rg.status = 1';
                    $filtro .= " and date(rg.Pagamento) >= '" . $dataInicial . "' and date(rg.Pagamento) <= '" . $dataFinal . "'";
                    $colunas = ['rg.codigoID' => '', 'DataEmissao' => '', 'forn.Nome' => '', 'OrigemDocumento' => '', 'Pagamento' => '', 'ValorPago' => '', 'Historico' => ''];
                }

                //filtros dos tipos de arquivos - pagamentos não fiscais
                elseif ($filtrosPesquisa['tipoFinanceiro'] == 6000)
                {
                    $join = 'inner join registro_6000 rg on rg.arquivo_id = af.id';
                    $filtro .= ' and rg.status = 1';
                    $filtro .= " and date(rg.DataEmissao) >= '" . $dataInicial . "' and date(rg.DataEmissao) <= '" . $dataFinal . "'";
                    $colunas = ['rg.codigoID' => '', 'DataEmissao' => '', 'OrigemDocumento' => '', 'Valor' => '', 'Historico' => '', 'Financeiro' => ''];
                }

                $iContabil = new iContabilModel();
                $listaArquivoFinanceiro = $iContabil->listaArquivoFinanceiro(null, $colunas, null, $join, $filtro, null, null, 50);
                $dados['arquivoFinanceiro'] = $listaArquivoFinanceiro;
            }
        }

        $this->view('integradorContabil/dadosFinanceiro', $dados);
    }

    public function geraArquivoIntegracaoFinanceiro()
    {
        set_time_limit(0);
        
        $cliente = new pessoaModel();
        $dadosCliente = $cliente->consultaPerfilEmpresa($this->descriptografaParametro($this->getParam('empresa')));

        $contabilidade = new contabilidadeModel();
        $sistemaContabil = $contabilidade->consultaSistema(null, null, null, null, 'contabilidade.codigo =' . $dadosCliente[0]['codigoContabilidade'], null, null, null);

        //sistemas com layouts já criados: 4,1,2,5
        $sistemaContabilSuportado = [4, 1, 2, 5];
        if (!in_array($sistemaContabil[0]['codigoAppContabil'], $sistemaContabilSuportado))
        {
            $result = array(
                "tipo" => 1,
                "modal" => true,
                "titulo" => "Atenção",
                "descricao" => "Ainda não é possível gerar o arquivo de integração para seu sistema contábil!",
                "desktop" => false,
                "tipoMsg" => "warning",
                "ocultarAuto" => true,
                "tempoDuracao" => 10000,
                "redirecionamento" => false,
                "btnClose" => true,
                "irPara" => null
            );
            $this->setAlertMsg($result);
            echo json_encode($result);
            exit;
        }

        //consulta codigo do cliente cadastrado no sistema contabil
        $configCliente = new configuracaoClienteIntegracaoModel();
        $configuracaoClienteIntegrador = $configCliente->consultaConfiguracaoClienteIntegracao(null, null, null, null, 'codigo_cliente =' . $dadosCliente[0]['codEntidade'], null, null, null);
        $codigoClienteNoSistemaContabil = $configuracaoClienteIntegrador[0]['codigo_cliente_sistema_contabil'];
        $codigoEstabelecimentoNoSistemaContabil = $configuracaoClienteIntegrador[0]['codigo_estabelecimento_sistema_contabil'];
        //valida se existem configurações pendentes na parte da integraçao para este cliente
        if ($codigoClienteNoSistemaContabil == 0 || $codigoEstabelecimentoNoSistemaContabil == 0)
        {
            $result = array(
                "tipo" => 1,
                "titulo" => "Atenção",
                "descricao" => "Não foi possível exportar os dados porque o código do cliente ou do estabelecimento ainda não foram informados nas configurações!",
                "desktop" => false,
                "tipoMsg" => "warning",
                "ocultarAuto" => true,
            );
            echo json_encode($result);
            exit;
        }

        $conversao = new conversaoHelper();
        $filtro = 'cnpj_cpf_cliente = "' . $conversao->soNumero($dadosCliente[0]['cnpjCpf']) . '" and tipos_arquivos_id = 40';
        $dataInicial = $this->converteData->ConvDataAmericano($_POST['dataInicialGeraArquivo']);
        $dataFinal = $this->converteData->ConvDataAmericano($_POST['dataFinalGeraArquivo']);

        $dataInicialFiltro = date('Y-m-01', strtotime($dataInicial));
        $ultimoDiaMes = cal_days_in_month(CAL_GREGORIAN, date('m', strtotime($dataFinal)), date('Y'));
        $dataFinalFiltro = date('Y-m-' . $ultimoDiaMes . '', strtotime($dataFinal));

        $filtro .= " and p_inicial >= '" . $dataInicialFiltro . "' and p_final <= '" . $dataFinalFiltro . "'";

        $iContabil = new iContabilModel();
        $listaArquivoFinanceiro = $iContabil->consultaArquivoAll(null, null, 'arquivos', null, $filtro, null, null, null);

        if (count($listaArquivoFinanceiro) > 0)
        {
            $diretorio = DIR_APLICACAO . "/uploads/arquivoDownloadTemp/";
            $subDiretorioTemp = 'subDiretorioTemp_' . date('d');

            $pastaDeOntem = scandir($diretorio);

            //verifica se tem uma pasta de antiga
            foreach ($pastaDeOntem as $temAntigo)
            {
                if ($temAntigo != $subDiretorioTemp && $temAntigo != '.' && $temAntigo != '..' && $temAntigo != 'Thumbs.db')
                {
                    //apaga a pasta temp do dia anterior
                    $this->limpaPasta($diretorio . $temAntigo . '/');
                    rmdir($diretorio . $temAntigo . '/');
                }
            }

            if (!is_dir($diretorio . $subDiretorioTemp))
            {
                mkdir($diretorio . $subDiretorioTemp, 0777, true); // Cria pasta temporaria
            }

            $diretorio = $diretorio . $subDiretorioTemp . '/';

            $idArquivoPeriodo = array_column($listaArquivoFinanceiro, 'id');
            $cnpjEmpresa = $conversao->soNumero($dadosCliente[0]['cnpjCpf']);

            if ($sistemaContabil[0]['codigoAppContabil'] == 4)
            {
                $geraNome = $diretorio . 'ArquivoFinanceiro-' . $dataInicial . '-' . $dataFinal . '-' . $_SESSION['userData']['codigo'] . date('dmYhis') . '.CT';//gerar nome para o arquivo

                $this->setProgresso(json_encode(['percentual' => 5, 'msg' => 'Aguarde...']));
                $integracao = new iContabilFortesHelper();
                $integracao->setNomeArquivo($geraNome);
                $integracao->setRegistroHeader(0, 8, 'AC', 'SUPERSCE Fiscal', $codigoClienteNoSistemaContabil, $codigoEstabelecimentoNoSistemaContabil, $dataInicial, $dataFinal, 'Integrador Contabil Rensoftware');
                $gerador = $integracao->gerar($idArquivoPeriodo, $cnpjEmpresa);
            }

            if ($sistemaContabil[0]['codigoAppContabil'] == 1)
            {
                $tiposArquivos = ['Nota fiscal de entrada', 'Nota fiscal de saída', 'Redução Z e cupom', 'Baixa parcela nota de entrada', 'Baixa parcela nota de saída'];

                if (count($_POST['tiposDadosDownload']) < 1)
                {
                    $result = array(
                        "titulo" => null,
                        "descricao" => "Quais dados você deseja exportar?",
                        "tipoMsg" => "info",
                        "ocultarAuto" => true,
                        "runFunc" => ['nF' => 'selecionaTiposArquivos', 'param' => $tiposArquivos]
                    );
                    echo json_encode($result);
                    exit;
                }

                $geraNome = $diretorio . 'ArquivoFinanceiro-' . $dataInicial . '-' . $dataFinal . '-' . $_SESSION['userData']['codigo'] . date('dmYhis') . '.txt';//gerar nome para o arquivo

                $this->setProgresso(json_encode(['percentual' => 5, 'msg' => 'Aguarde...']));
                $integracao = new iContabilDominioHelper();
                $integracao->setNomeArquivo($geraNome);
                $integracao->setTiposArquivos($_POST['tiposDadosDownload']);
                $gerador = $integracao->gerar($idArquivoPeriodo, $cnpjEmpresa, $dataInicial, $dataFinal, $configuracaoClienteIntegrador);
            }

            if ($sistemaContabil[0]['codigoAppContabil'] == 2)
            {
                $tiposArquivos = ['Lançamentos contábeis', 'Duplicatas'];

                if (count($_POST['tiposDadosDownload']) < 1)
                {
                    $result = array(
                        "titulo" => null,
                        "descricao" => "Quais dados você deseja exportar?",
                        "tipoMsg" => "info",
                        "ocultarAuto" => true,
                        "runFunc" => ['nF' => 'selecionaTiposArquivos', 'param' => $tiposArquivos]
                    );
                    echo json_encode($result);
                    exit;
                }

                $geraNome = $diretorio . 'ArquivoFinanceiro-' . $dataInicial . '-' . $dataFinal . '-' . $_SESSION['userData']['codigo'] . date('dmYhis') . '.txt';//gerar nome para o arquivo

                $this->setProgresso(json_encode(['percentual' => 5, 'msg' => 'Aguarde...']));
                $integracao = new iContabilJbSoftHelper();
                $integracao->setNomeArquivo($geraNome);
                $integracao->setTiposArquivos($_POST['tiposDadosDownload']);
                $gerador = $integracao->gerar($idArquivoPeriodo, $cnpjEmpresa, $dataInicial, $dataFinal, $configuracaoClienteIntegrador);
            }

            if ($sistemaContabil[0]['codigoAppContabil'] == 5)
            {
                $geraNome = $diretorio . 'ArquivoFinanceiro-' . $dataInicial . '-' . $dataFinal . '-' . $_SESSION['userData']['codigo'] . date('dmYhis') . '.xml';//gerar nome para o arquivo

                $this->setProgresso(json_encode(['percentual' => 5, 'msg' => 'Aguarde...']));
                $integracao = new iContabilTronHelper();
                $integracao->setNomeArquivo($geraNome);
                $gerador = $integracao->gerar($idArquivoPeriodo, $cnpjEmpresa, $dataInicial, $dataFinal, $configuracaoClienteIntegrador);
            }

            if ($gerador['status'] == true)
            {
                $result = array(
                    "tipo" => 1,
                    "modal" => false,
                    "titulo" => "Sucesso",
                    "descricao" => "Seu arquivo está pronto!",
                    "desktop" => false,
                    "tipoMsg" => "success",
                    "ocultarAuto" => true,
                    "tempoDuracao" => 5000,
                    "redirecionamento" => true,
                    "btnClose" => true,
                    "irPara" => '/ajax/downloadArquivo/nomeArquivo/' . $this->criptografaParametro($geraNome)
                );

                echo json_encode($result);
                exit;
            }
            else
            {
                $result = array(
                    "tipo" => 1,
                    "modal" => true,
                    "titulo" => "Atenção",
                    "descricao" => $gerador['msg'],
                    "desktop" => false,
                    "tipoMsg" => "error",
                    "ocultarAuto" => true,
                    "tempoDuracao" => 5000,
                    "redirecionamento" => true,
                    "btnClose" => true,
                    "irPara" => null
                );

                echo json_encode($result);
                exit;
            }
        }
        else
        {
            $result = array(
                "tipo" => 1,
                "modal" => true,
                "titulo" => "Atenção",
                "descricao" => "Não existem lançamentos para o período pesquisado!",
                "desktop" => false,
                "tipoMsg" => "error",
                "ocultarAuto" => true,
                "tempoDuracao" => 5000,
                "redirecionamento" => false,
                "btnClose" => true,
                "irPara" => null
            );
            $this->setAlertMsg($result);
            echo json_encode($result);
            exit;
        }
    }

    public function relatorios()
    {
        set_time_limit(0);

        $cliente = new pessoaModel();
        $dados['perfilEmpresa'] = $cliente->consultaPerfilEmpresa($this->descriptografaParametro($this->getParam('empresa')));
        $cnpjCliente = $this->converteData->soNumero($dados['perfilEmpresa'][0]['cnpjCpf']);
        $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);

        if ($filtro['tipoRelatorio'])
        {
            $dataInicial = $this->converteData->ConvDataAmericano($filtro['dataInicial']);
            $dataFinal = $this->converteData->ConvDataAmericano($filtro['dataFinal']);
            if ($filtro['tipoDoc'] == 1)
            {
                $whereTipoDoc = "TIPO_DOC = 'NF'";
            }
            elseif ($filtro['tipoDoc'] == 2)
            {
                $whereTipoDoc = "TIPO_DOC = 'CUPOM'";
            }
            else
            {
                $whereTipoDoc = null;
            }

            if ($filtro['tipoRelatorio'] == 'entradaAnalitico')
            {
                if ($filtro['visualizacao'] == 'print')
                {
                    if (!$_SESSION['cacheConsulta'])
                    {
                        $_SESSION['cacheConsulta'] = [];
                    }

                    if (!$filtro['pagAtual'])
                    {
                        $paginaAtual = 1;
                    }
                    else
                    {
                        $paginaAtual = intval($filtro['pagAtual']);
                    }

                    $integrador = new iContabilModel();
                    $relatorioAnalitico = $integrador->relatorioAnaliticoEntradas($cnpjCliente, $dataInicial, $dataFinal, 0, 'ajax', $paginaAtual);
                    $relatorioAnalitico['qtdPagina'] = ceil($relatorioAnalitico['totalRegistro'] / 400);
                    $relatorioAnalitico['pagAtual'] = $paginaAtual;

                    $_SESSION['cacheConsulta'] = array_merge($_SESSION['cacheConsulta'], $relatorioAnalitico['dados']);

                    if ($filtro['renderiza'] == 'true')
                    {
                        $relatorioConsolidado = $integrador->relatorioConsolidadoEntradas($cnpjCliente, $dataInicial, $dataFinal, 'group by RC190.CFOP', 0, 'RC190.CFOP asc');
                        $dados['relatorioConsolidado'] = $relatorioConsolidado;

                        $dados['entradas'] = $_SESSION['cacheConsulta'];
                        unset($_SESSION['cacheConsulta']);

                        $this->view('templateRelatorio/iContabil/entrada', $dados);
                        exit;
                    }

                    $relatorioAnalitico['dados'] = null;
                    echo json_encode($relatorioAnalitico, JSON_UNESCAPED_UNICODE);
                    exit;
                }
                else
                {
                    $integrador = new iContabilModel();
                    $relatorioAnalitico = $integrador->relatorioAnaliticoEntradas($cnpjCliente, $dataInicial, $dataFinal, 0);
                    $dados['relatorioAnalitico'] = $relatorioAnalitico;

                    $relatorioConsolidado = $integrador->relatorioConsolidadoEntradas($cnpjCliente, $dataInicial, $dataFinal, 'group by RC190.CFOP', 0, 'RC190.CFOP asc');
                    $dados['relatorioConsolidado'] = $relatorioConsolidado;

                    $this->view('integradorContabil/relatorios', $dados);
                }
            }
            elseif ($filtro['tipoRelatorio'] == 'saidaAnalitico')
            {
                if ($filtro['visualizacao'] == 'print')
                {
                    if (!$_SESSION['cacheConsulta'])
                    {
                        $_SESSION['cacheConsulta'] = [];
                    }

                    if (!$filtro['pagAtual'])
                    {
                        $paginaAtual = 1;
                    }
                    else
                    {
                        $paginaAtual = intval($filtro['pagAtual']);
                    }

                    $integrador = new iContabilModel();
                    $relatorioAnalitico = $integrador->relatorioAnaliticoSaidas($cnpjCliente, $dataInicial, $dataFinal, 1, $whereTipoDoc, 'ajax', $paginaAtual);
                    $relatorioAnalitico['qtdPagina'] = ceil($relatorioAnalitico['totalRegistro'] / 400);
                    $relatorioAnalitico['pagAtual'] = $paginaAtual;
                    $_SESSION['cacheConsulta'] = array_merge($_SESSION['cacheConsulta'], $relatorioAnalitico['dados']);

                    if ($filtro['renderiza'] == 'true')
                    {
                        $relatorioConsolidado = $integrador->relatorioConsolidadoSaidas($cnpjCliente, $dataInicial, $dataFinal, 'CFOP', 1, 'CFOP asc');
                        $dados['relatorioConsolidado'] = $relatorioConsolidado;

                        $dados['saidas'] = $_SESSION['cacheConsulta'];
                        unset($_SESSION['cacheConsulta']);

                        $this->view('templateRelatorio/iContabil/saida', $dados);
                        exit;
                    }

                    $relatorioAnalitico['dados'] = null;
                    echo json_encode($relatorioAnalitico, JSON_UNESCAPED_UNICODE);
                    exit;
                }
                else
                {
                    $integrador = new iContabilModel();
                    $relatorioAnalitico = $integrador->relatorioAnaliticoSaidas($cnpjCliente, $dataInicial, $dataFinal, 1, $whereTipoDoc, 'frotend');
                    $dados['relatorioAnalitico'] = $relatorioAnalitico;

                    $relatorioConsolidado = $integrador->relatorioConsolidadoSaidas($cnpjCliente, $dataInicial, $dataFinal, 'CFOP', 1, 'CFOP asc');
                    $dados['relatorioConsolidado'] = $relatorioConsolidado;

                    $this->view('integradorContabil/relatorios', $dados);
                }
            }
            elseif ($filtro['tipoRelatorio'] == 'entradaSaidaConsolidadoCfop')
            {
                $integrador = new iContabilModel();
                $relatorioConsolidadoSaida = $integrador->relatorioConsolidadoSaidas($cnpjCliente, $dataInicial, $dataFinal, 'CFOP', 1, 'CFOP asc');
                $dados['relatorioConsolidadoSaida'] = $relatorioConsolidadoSaida;

                $relatorioConsolidadoEntrada = $integrador->relatorioConsolidadoEntradas($cnpjCliente, $dataInicial, $dataFinal, 'group by RC190.CFOP', 0, 'RC190.CFOP asc');
                $dados['relatorioConsolidadoEntrada'] = $relatorioConsolidadoEntrada;

                $this->view('templateRelatorio/iContabil/entradaSaidaCfop', $dados);
            }
            elseif ($filtro['tipoRelatorio'] == 'entradaSaidaConsolidadoCst')
            {
                $integrador = new iContabilModel();
                $relatorioConsolidadoSaida = $integrador->relatorioConsolidadoSaidas($cnpjCliente, $dataInicial, $dataFinal, 'CST_ICMS', 1, 'CST_ICMS asc');
                $dados['relatorioConsolidadoSaida'] = $relatorioConsolidadoSaida;

                $relatorioConsolidadoEntrada = $integrador->relatorioConsolidadoEntradas($cnpjCliente, $dataInicial, $dataFinal, 'group by RC190.CST_ICMS', 0, 'RC190.CST_ICMS asc');
                $dados['relatorioConsolidadoEntrada'] = $relatorioConsolidadoEntrada;

                $this->view('templateRelatorio/iContabil/entradaSaidaCst', $dados);
            }
        }
        else
        {
            $this->view('integradorContabil/relatorios', $dados);
        }
    }

    public function linkDownload()
    {
        $url = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);

        if ($url["link"])
        {
            header("Location: " . $url["link"]);         
        }
    }

    public function dadosFiscais()
    {
        return $this->dadosXml();
    }

    private function mqttNotifica($tipo, $mensagem)
    {
        $topico = base64_encode($this->auth->userData('codigo') . "/icontabil");

        if ($tipo !== 1)
        {
            $tipo = "dados";
            $mensagem = json_encode($mensagem);
        }
        else 
        {
            $tipo = "success";
        }

        $mqtt = new mqttHelperPortal();
        $mqtt->Topico($topico)
            ->Mensagem($mensagem)
            ->Tipo($tipo)
            ->Enviar();
    }
}
