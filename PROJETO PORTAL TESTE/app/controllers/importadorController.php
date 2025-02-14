<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);
header('Content-Type: text/html; charset=UTF-8');

class importador extends Controller
{
    public function index_Action()
    {
        $unidade = new unidadeModel();
        $listaUnidade = $unidade->consultaUnidade(
            null,
            array('unidade.codigo' => '',
                'unidade.nome' => ''),
            null,
            null,
            'unidade.codigo != 0',
            null,
            'codigo desc',
            null
        );
        $dados['listaUnidade'] = $listaUnidade;

        $this->view('importador', $dados);
    }

    public function importar()
    {

        //percore o array com as variaveis a serem extraidas do documento e concatena um br antes para depois ser feito o explode
        foreach ($_POST['campoColuna']['campo'] as $variaveis)
        {
            $separa[] = mb_convert_encoding($variaveis, 'UTF-8', 'ISO-8859-1');
            $separaBR[] = mb_convert_encoding('REN' . $variaveis, 'UTF-8', 'ISO-8859-1');
        }

        //realiza upload dos arquivos
        $upload = new uploadArquivoHelper();
        $upload->setArquivo($_FILES['arquivo']);
        $upload->setDiretorio('uploads/modeloDocumento/');
        $arquivosEnviados = $upload->subirAquivoRenomeia();

        //cria objeto do helper de extrair as informações
        $extraiPdf = new importaDadosHelper();

        //percorre os nomes dos arquivos enviados
        foreach ($arquivosEnviados as $arquivos)
        {
            $dadosArquivo[] = $extraiPdf->importaPdf(DIR_APLICACAO . '/uploads/modeloDocumento/' . $arquivos);
        }

        //adiciona RENTAG antes do codigo para criar um diferenciador
        $itensDocumento = str_replace(mb_convert_encoding($_POST['separador'], 'UTF-8', 'ISO-8859-1'), 'RENTAG' . mb_convert_encoding($_POST['separador'], 'UTF-8', 'ISO-8859-1'), $dadosArquivo);

        //como antes foi aqui adicionado a tag antes de cada codigo aqui é separado o mesmo criando cada cliente em um array
        foreach ($itensDocumento as $codigosDocumentoSeparados)
        {
            $variaveisDocumento[] = explode('RENTAG', $codigosDocumentoSeparados);
        }

        //aqui é adicionado um diferenciador antes dos itens que deverão ser extraidos.. estes intes são os inputs passados na view.
        foreach ($variaveisDocumento as $variaveisDocumentoDiferenciador)
        {
            $variaveisDocumentoSeparadas[] = str_replace($separa, $separaBR, $variaveisDocumentoDiferenciador);
        }

        //aqui percorre os itens que tem o diferenciador e separa item em valor cada um em um array.
        foreach ($variaveisDocumentoSeparadas as $variaveisDocumentoItens)
        {
            foreach ($variaveisDocumentoItens as $variaveisDocumentoItensSepara)
            {
                $itens[] = explode("REN", $variaveisDocumentoItensSepara);
            }
        }

        //aqui ér percorrido os itens e separada item e valor através do 2 pontos. Neste caso é considerado a string antes do 2 pontos como chave e o que vem depois como valor.
        foreach ($itens as $itemValor)
        {
            foreach ($itemValor as $separaItemValor)
            {
                $itemValorSeparado = explode(":", $separaItemValor);
                $chave[$itemValorSeparado[0]] = $itemValorSeparado[1];
            }

            $itensProntos[] = $chave;
        }

        //aqui chama o metodo que gera um arquivo do excel com o resultado da consulta
        $this->gravaComoContabilidade($separa, $itensProntos);
        //header("Location: /importador/index/".date('Y')."/46/ac/2/msg/Concluido com sucesso!/status/1");
    }

    private function exportarImportacaoExcel($cabecalho, $corpo)
    {
        $html = '<table border="1">';
        $html .= '<thead>';
        $html .= '<tr>';

        $html .= '<th></th>';

        foreach ($cabecalho as $colunasCabecalho)
        {
            $html .= '<th>' . $colunasCabecalho . '</th>';
        }

        $html .= '</tr>';
        $html .= '</thead>';

        $html .= '<tbody>';

        foreach ($corpo as $linhas)
        {
            $html .= '<tr>';

            $html .= '<td>' . $numero++ . '</td>';

            foreach ($cabecalho as $colunasCorpo)
            {
                $html .= '<td>' . $linhas[$colunasCorpo] . '</td>';
            }

            $html .= '</tr>';
        }

        $html .= '</body>';

        $html .= '</table>';

        echo $htmlPronto = mb_convert_encoding($html, 'ISO-8859-1', 'UTF-8');

        //$exporta = new exportaDadosHelper();
        //$exporta->paraEXCEL($htmlPronto, 'relatorioProspect-'.date('h:s').'.xls');
    }

    private function gravaComoContabilidade($cabecalho, $corpo)
    {
        $acento = "áàãâéêíóôõúüçÁÀÃÂÉÊÍÓÔÕÚÜÇ";
        $semAcento = "aaaaeeiooouucAAAAEEIOOOUUC";

        $cidade = new Model();
        $listaCidade = $cidade->read(null, null, 'cidade', null, null, null, null, null);

        foreach ($listaCidade as $nomesCidades)
        {
            $cidadeBanco = strtolower(str_replace($acento, $semAcento, $nomesCidades['nome']));

            $cyte[$cidadeBanco] = array("cidade" => $nomesCidades['codigo'], "uf" => $nomesCidades['codigo_uf']);
        }

        foreach ($corpo as $linhas)
        {
            if ($linhas['Empresa/Nome'] != '')
            {
                $ver = new verificaModel();
                $verificacao = $ver->DadosVerifica('contabilidade_teste', 'nome=' . '"' . $linhas['Empresa/Nome'] . '"');

                if ($verificacao == false)
                {
                    $sucesso++;

                    $cidadesEstados = explode('/', $linhas['Cidade/UF']);
                    $cidadePdf = strtolower(str_replace($acento, $semAcento, $cidadesEstados[0]));

                    $rt = str_replace(array("\n", " ", "\r"), '', $cidadePdf);

                    if ($cyte[$rt] != '')
                    {
                        $cidade = $cyte[$rt]['cidade'];
                        $uf = $cyte[$rt]['uf'];
                    }
                    else
                    {
                        $cidade = 0;
                        $uf = 0;
                    }

                    $geraCnpj = rand(1, 99) . '.' . rand(1, 999) . '.' . rand(1, 999) . '/8888-' . rand(54, 99);

                    $nomes = strtolower(mb_convert_encoding($linhas['Empresa/Nome'], 'ISO-8859-1', 'UTF-8'));
                    $nomesA = ucwords($nomes);

                    $maiusculo = array("De", "Da");
                    $minusculo = array("de", "da");

                    $nomesProntos = str_replace($maiusculo, $minusculo, $nomesA);

                    $db = new Model();
                    $db->insert(
                        'contabilidade_teste',
                        array(
                            "data_cad" => $this->DataHora(),
                            "nome" => $nomesProntos,
                            "razao" => $nomesProntos,
                            "tipo_pessoa" => 1,
                            "imagem_pessoa" => null,
                            "bairro" => $linhas['Bairro'],
                            "celular" => $linhas[''],
                            "cep" => $linhas['CEP'],
                            "cnpjCpf" => $geraCnpj,
                            "codCidade" => $cidade,
                            "email" => $linhas['e-Mail'],
                            "endereco" => $linhas['Logradouro'],
                            "fone" => $linhas['Telefone'],
                            "status" => 0,
                            "token" => 'RA' . sha1(date('h:i:s'))
                        )
                    );
                }
                elseif ($verificacao == true)
                {
                    $jaExiste[] = $linhas['Empresa/Nome'];
                }
            }
        }

        echo "<b>" . $sucesso . "</b> Registros gravados com sucesso!" . '<br>';

        foreach ($jaExiste as $erros)
        {
            if ($erros != '')
            {
                echo "Já existe no banco: " . $erros . '<br>';
            }
        }
    }

    public function importaProspect()
    {
        $cliente = new clienteModel();
        $dbResponsavel = new responsavelProspectModel();
        $funcionario = new funcionarioModel();
        $dbProspect = new prospectModel();
        $dbProposta = new propostaModel();
        $ultPedido = new pedidoModel();
        $dbEventos = new eventosProspectModel();

        $listaCliente = $cliente->consultaCliente(null, null, null, null, 'cliente.representante_codigo != 0', ' AND cliente.representante_codigo = 1', 'cliente.representante_codigo ASC', null);

        $listaProspectAll = $dbProspect->consultaProspect(null, null, null, null, null, null, 'prospect.codigo_unidade ASC', null);

        foreach ($listaProspectAll as $keyAll => $valueAll)
        {
            $listaProspectN[] = $this->converteData->soNumero($valueAll["cnpj_cpf"]);
        }


        foreach ($listaCliente as $cli)
        {
            if (in_array($this->converteData->soNumero($cli["cnpjCpf"]), $listaProspectN))
            {
                echo "No, ";
            }
            else
            {
                $dbResponsavel->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "nome_responsavel" => ($cli['nome'])
                ));

                $codigoResponsavel = $dbResponsavel->consultaResponsavelProspect(null, array('codigo' => ''), null, null, null, null, 'codigo DESC', 1);

                $listaFuncionario = $funcionario->consultaUnicoFuncionario(null, array('funcionario.codigo' => '', 'usuario.codigo AS codUsuario' => ''), null, 'INNER JOIN usuario on funcionario.codigo = usuario.codigo_funcionario', 'funcionario.codigo_unidade = ' . $cli['representante_codigo'], null, "codigo ASC", 1);

                $dbProspect->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "nome_cliente" => $cli['nome'],
                    "cnpj_cpf" => $cli["cnpjCpf"],
                    "fone" => $cli['fone'],
                    "email" => $cli['email'],
                    "cidade_codigo" => $cli['cidade_codigo'],
                    "observacao" => '',
                    "codigo_ramo_atividade" => 1,
                    "codigo_responsavel" => $codigoResponsavel[0]['codigo'],
                    "codigo_unidade" => $cli['representante_codigo'],
                    "codigo_status" => 2,
                    "codigo_concorrente" => 0,
                    "codigo_vendedor" => $listaFuncionario[0]['codigo'],
                    "status" => 1,
                    "situacao" => 1
                ));

                $codigoProspect = $dbProspect->consultaProspect(null, array('codigo' => ''), null, null, null, null, 'codigo DESC', 1);

                $dbProposta->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "data_alt" => "",
                    "codigo_prospect" => $codigoProspect[0]['codigo'],
                    "codigo_plano_pagamento" => 1,
                    "codigo_status" => 2,
                    "status" => 1,
                    "codigo_percepcao" => 1
                ));


                $codigoPedido = $ultPedido->ultimoPedido(null, array('codigo' => ''), null, null, 'prospect.codigo =' . $codigoProspect[0]['codigo'], null, 'codigo DESC', 1);


                $dbEventos->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "codigo_entidade" => $cli['representante_codigo'],
                    "codigo_usuario" => $listaFuncionario[0]['codUsuario'],
                    "codigo_prospect" => $codigoProspect[0]['codigo'],
                    "codigo_pedido" => $codigoPedido[0]['codigo'],
                    "titulo" => "Novo prospect cadastrado",
                    "descricao" => "Prospect importado da tabela de clientes existentes",
                    "codigo_status" => 2,
                    "data_prevista" => '',
                    "tipo_evento" => 1,
                    "status" => 1
                ));
                echo "ok, ";
            }
        }
    }

    public function atualizaStatusProspect()
    {
        $prospect = new prospectModel();
        $pedido = new pedidoModel();
        $evento = new eventosProspectModel();

        $listaProspect = $prospect->consultaProspect(
            null,
            null,
            null,
            null,
            'prospect.codigo_unidade = 1',
            'AND prospect.codigo_status = 5 AND prospect.data_cad like "2014-09-02%"',
            null,
            null
        );

        foreach ($listaProspect as $keyProspect => $valorProspect)
        {
            $prospect->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_status" => 14,
                    "status" => 1,
                    "situacao" => 2
                ),
                "codigo=" . $valorProspect["codigo"]
            );

            $codigoPedido = $pedido->ultimoPedido(null, null, null, null, 'pedido.codigo_prospect =' . $valorProspect["codigo"], null, null, null);

            $pedido->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "codigo_status" => 14,
                    "status" => 9,
                ),
                "codigo=" . $codigoPedido[0]["codigo"]
            );


            $evento->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => 1,
                "codigo_usuario" => 1,
                "codigo_prospect" => $valorProspect["codigo"],
                "codigo_pedido" => $codigoPedido[0]["codigo"],
                "titulo" => "Pedido Concluído",
                "descricao" => "Pedido concluído pela apliacação",
                "codigo_status" => 14,
                "data_prevista" => '',
                "tipo_evento" => 1,
                "status" => 1
            ));
        }

        echo "Atualização Efetuada com sucesso!";
    }

    public function atualizaPlanoPagamento()
    {
        $unidade = new unidadeModel();
        $listaUnidade = $unidade->consultaUnidade(null, null, null, null, null, null, null, null);

        foreach ($listaUnidade as $uni)
        {
            if ($uni['codigo'] != 1 && $uni['codigo'] != 78 && $uni['codigo'] != 0)
            {
                $db = new planoPagamentoModel();
                $db->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "data_alt" => "",
                    "codigo_entidade" => $uni['codigo'],
                    "tipo_entidade" => 1,
                    "descricao" => "À vista",
                    "entrada" => 0,
                    "qt_parcela" => 1,
                    "estado" => "",
                    "status" => 1
                ));
            }
        }
    }

    public function geraCliente()
    {
        $cliente = new clienteModel();
        $funcionario = new funcionarioModel();
        $usuario = new usuarioModel();
        ///$pessoa = new pessoaModel();

        for ($i = 0; $i < 10000; $i++)
        {
            $max = $this->codigoMax('cliente');
            $codigoCliente = $max + 1;

            $bairro = 'bairro teste ' . $codigoCliente;
            $celular = rand(10000000, 90000000);
            $cep = rand(10, 90) . '.' . rand(100, 900) . '-' . rand(100, 900);
            $cnpj = rand(10, 90) . '.' . rand(100, 900) . '.' . rand(100, 900) . '/' . rand(1000, 9000) . '-' . rand(10, 90);
            $contato = 'Cliente Loop' . $codigoCliente;
            $email = 'clienteLoop' . $codigoCliente . '@teste' . $codigoCliente . '.com';
            $endereco = 'rua do cliente teste loop' . $codigoCliente;
            $fone = '(' . rand(10, 90) . ') ' . rand(1000, 9000) . '-' . rand(1000, 9000);
            $nome = 'cliente teste loop ' . $codigoCliente;
            $razao = 'cliente teste loop LTDA ' . $codigoCliente;
            $token = 'c' . sha1(date('h:i:s') . $i . rand(10, 300));
            $cidade = 8;
            $representante_codigo = 1;
            $contabilidade = 19;
            $tokenFuncionario = 'ct' . sha1(date('h:i:s') . $i . rand(10, 300));


            $cliente->insert(null, array(
                "codigo" => $codigoCliente,
                "ativo" => 1,
                "bairro" => $bairro,
                "celular" => $celular,
                "cep" => $cep,
                "cnpjCpf" => $cnpj,
                "contato" => $contato,
                "data_cad" => "2005-01-11 00:00:00",
                "email" => $email,
                "endereco" => $endereco,
                "fone" => $fone,
                "infoAdicionais" => "",
                "tipo_pessoa" => 1,
                "nome" => $nome,
                "razao" => $razao,
                "token" => $token,
                "cidade_codigo" => $cidade,
                "representante_codigo" => $representante_codigo,
                "contabilidade_codigo" => $contabilidade,
                "data_ultima_pesquisa_api" => "",
                "codigo_cliente_web" => $codigoCliente,
            ));

            /*$pessoa->insert(null, array(
                                    "data_cad" => "2005-01-11 00:00:00",
                                    "codigo_entidade" => $codigoCliente,
                                    "token_entidade" => $token,
                                    "tipo_entidade" => 2,
                                    "status" => 1
                                    ));*/


            $maxFunc = $this->codigoMax('funcionario');
            $codigoFunc = $maxFunc + 1;

            $funcionario->insert(
                null,
                array(
                    "codigo" => $codigoFunc,
                    "data_cad" => $this->DataHora(),
                    "codigo_cargo" => 6,
                    "nome" => 'Funcionario ' . $nome,
                    "nascimento" => '01-01-1950',
                    "tipo_pessoa" => 0,
                    "email" => $email,
                    "bairro" => $bairro,
                    "cep" => $cep,
                    "cnpj_cpf" => $cnpj,
                    "codigo_cidade" => $cidade,
                    "endereco" => $endereco,
                    "fone" => $fone,
                    "celular" => $celular,
                    "tipo_entidade" => 2,
                    "codigo_cliente" => $codigoCliente,
                    "codigo_unidade" => 0,
                    "codigo_contabilidade" => 0,
                    "codigo_parceiro" => 0,
                    "crc" => 0,
                    "percentual_comissao" => 0,
                    "observacao" => 'cliente gerado apartir do loop para teste de carga',
                    "status" => 1,
                    "token" => $tokenFuncionario
                )
            );

            $usuario->insert(null, array(
                "data_cad" => $this->DataHora(),
                "email" => $email,
                "senha" => 'd5a6f542395ba7402b1f477edf7aa826aa80252098d8bb8ead0d66d00aa96e0cb6f8f442b1396191011b3a81951f4465c943194a412eb3fb07fa3de3242eedbb',
                "senha_temp" => '',
                "senha_temps" => '',
                "token" => $tokenFuncionario,
                "url_token" => '',
                "tipo_usuario" => 4,
                "tipo_entidade" => 2,
                "codigo_funcionario" => $codigoFunc,
                "status" => 1
            ));
        }


        echo 'Concluído!';
    }

    public function relacionaContatoRepresentanteComStatus()
    {

        //consulta a tabela de relacionamemto
        $rel = new relStatusContatoRepresentanteModel();
        $verifica = $rel->consultaRelStatus(null, null, null, null, null, null, null, null);

        $jaExiste = array_column($verifica, 'tokenContato');
        $naoPrecisa = '"' . implode('","', $jaExiste) . '"';

        if (count($verifica) < 1)
        {
            $where = null;
        }
        else
        {
            $where = ' and contato.token not in (' . $naoPrecisa . ')';
        }

        $contato = new contatoModel();
        $listaContato = $contato->consultaContato(null, null, null, null, 'contato.tipo_contato = 2 and contato.status != 0', $where, null, null);

        foreach ($listaContato as $key => $value)
        {
            $rel->insert(null, array('tokenContato' => $value['token'],
                'codigoStatusAtendimento' => -1
            ));
            echo $value['token'] . ' Atualizado<br>';
        }
    }

    public function atualizaCidadeUfContato()
    {
        $contato = new contatoModel();
        $listaContato = $contato->consultaContatoAll(null, null, null, null, 'tipo_contato = 2 and contato.codigo_estado = 0 and contato.codigo_cidade = 0', null, null, null);

        foreach ($listaContato as $key => $value)
        {
            $contato->update(null, array('codigo_estado' => 27, 'codigo_cidade' => 8), 'contato.codigo > 0');

            echo $value['token'] . ' Estado Atualizado<br>';
        }
    }

    public function atualizaTelefoneContatoRepresentante()
    {

        //ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

        $contatoOrig = new Model();
        $listaOrig = $contatoOrig->read(null, null, "ContatoRepresentanteSiteOriginal", null, null, null, null, null);

        //$emmm = array_column($listaOrig, 'Email');
        //$emailWhere = '"'.implode(' ","', $emmm).'"';

        foreach ($listaOrig as $keyEm => $valueEm)
        {
            $contato = new contatoModel();
            $listaContato = $contato->consultaContatoAll(null, null, null, null, 'email = "' . $valueEm['Email'] . '"', null, null, null);

            foreach ($listaContato as $key => $value)
            {
                $tel = json_decode($value['dados'], true);

                if ($tel[0]['telefone'] == '')
                {
                    $tel[0]['telefone'] = $valueEm['Telefone'];
                    $alterado = json_encode($tel);

                    $contato->update(null, array('dados' => $alterado), 'email = "' . $valueEm['Email'] . '"');

                    echo $valueEm['Email'] . ' - alterou telefone JSON - <br>';
                }

                if ($value['telefone'] == null)
                {
                    $contato->update(null, array('telefone' => $valueEm['Telefone']), 'email = "' . $valueEm['Email'] . '"');

                    echo $valueEm['Email'] . ' - alterou telefone Campo - <br>';
                }

                /*if ($value['telefone'] == '' || $value['telefone'] == null) {
                  $contato->update(null, array('telefone' => $valueEm['Telefone']), 'email = "'.$valueEm['Email'].'"');

                  echo $valueEm['Email'].' - alterou telefone Campo - <br>';
                }*/
            }
        }
    }


    public function importaEntidadeParaPessoa()
    {
        $entidade = new Model();
        $ent = array(1 => 'unidade', 2 => 'cliente', 3 => 'contabilidade', 4 => 'parceiro');

        foreach ($ent as $key => $empresa)
        {
            $sql = $entidade->read(null, array('codigo' => '', 'token' => ''), $empresa, null, null, null, null, null);

            foreach ($sql as $dadosSql)
            {
                $verifica = new verificaModel();
                $seExiste = $verifica->DadosVerifica('pessoa', 'token_entidade = "' . $dadosSql['codigo'] . '"');
                if ($seExiste != true)
                {
                    $entidade->insert('pessoa', array('data_cad' => $this->DataHora(),
                        'codigo_entidade' => $dadosSql['codigo'],
                        'token_entidade' => $dadosSql['token'],
                        'tipo_entidade' => $key,
                        'status' => 1
                    ));
                }
                else
                {
                    print_r('NÃO GRAVOU - tipo: ' . $key . ' codigo: ' . $dadosSql['codigo'] . ' token: ' . $dadosSql['token'] . '<br>');
                }
            }
        }
    }


    public function validaComissaoRepresentante()
    {
        set_time_limit(0);

        if ($this->getParam('tipo') == 'analise')
        {
            $url = $_FILES['arquivo']['tmp_name'];
            $html = file_get_contents($url);
            $_SESSION['relatorioTempComissao'][0]['html'] = base64_encode($html);
            $_SESSION['relatorioTempComissao'][0]['referencia'] = $_POST['referencia'];
            $codigoReferencia = $_POST['referencia'];
        }
        elseif ($this->getParam('tipo') == 'correcao')
        {
            $html = base64_decode($_SESSION['relatorioTempComissao'][0]['html']);
            $codigoReferencia = $_SESSION['relatorioTempComissao'][0]['referencia'];
        }

        if ($this->getParam('tipo') == 'correcao' || $this->getParam('tipo') == 'analise')
        {
            $dom = new DOMDocument();
            @$dom->loadHTML($html);

            $chaveRevenda = '';
            foreach ($dom->getElementsByTagName('div') as $chave => $link)
            {
                $itt[] = $link->nodeValue;
            }

            foreach ($itt as $key => $valor)
            {
                if (substr($valor, 0, 2) == 'T0')
                {
                    $primeirosItens[] = $key;
                }
            }

            $itPersona = [];
            foreach ($primeirosItens as $i => $v)
            {
                $itPersona[] = null;

                for ($i = 0; $i <= 10; $i++)
                {
                    if ($i == 1)
                    {
                        $temp['titulo'] = $itt[$v];
                    }
                    if ($i == 2)
                    {
                        $temp['cod_cliente'] = str_replace('-', '', $itt[$v + 1]);
                    }
                    if ($i == 3)
                    {
                        $temp['nome_cliente'] = $itt[$v + 2];
                    }
                    if ($i == 4)
                    {
                        $temp['emissao'] = $itt[$v + 3];
                    }
                    if ($i == 5)
                    {
                        $temp['vencimento'] = $itt[$v + 4];
                    }
                    if ($i == 6)
                    {
                        $temp['pagamento'] = $itt[$v + 5];
                    }
                    if ($i == 7)
                    {
                        $temp['valor'] = $itt[$v + 6];
                    }
                    if ($i == 8)
                    {
                        $temp['valor_pago'] = $itt[$v + 7];
                    }
                    if ($i == 9)
                    {
                        $temp['percentual_comissao'] = $itt[$v + 9];
                    }
                    if ($i == 10)
                    {
                        $temp['valor_comissao'] = $itt[$v + 10];
                    }
                }

                array_push($itPersona, $temp);
                $temp = null;
            }

            $listaPronta = array_filter($itPersona);

            if ($this->getParam('tipo') == 'analise')
            {
                $where = '';
                $whereVerificaTitExiste = '';
                $cont = 0;

                $whereTitulosNaoTemIn = "pagamento is not null and pagamento != '' and codigo_referencia = {$codigoReferencia}";

                foreach ($listaPronta as $itens)
                {
                    if ($cont > 0)
                    {
                        $cond = ' or ';
                    }
                    $where .= "{$cond}(cod_tit = '{$itens['titulo']}' and (pagamento != '{$this->converteData->ConvDataAmericano($itens['pagamento'])}' or codigo_referencia != {$codigoReferencia} or percentual_comissao != {$this->converteData->Moeda($itens['percentual_comissao'])} or valor_comissao != {$this->converteData->Moeda($itens['valor_comissao'])}))";
                    $cont++;

                    //esses parametros servem para consultar se o título existe no banco web
                    $listaCodTituRelatorio[] = $itens['titulo'];
                    $whereVerificaTitExiste .= "{$cond}cod_tit = '{$itens['titulo']}'";

                    $whereTitulosNaoTemIn .= " and cod_tit != '{$itens['titulo']}'";
                }

                $colunas = 'cod_tit, codigo_cliente, codigo_revenda, valor, pagamento, codigo_referencia, percentual_comissao, valor_comissao';
                $query = "select $colunas from titulos where {$where} order by codigo_revenda asc";

                $model = new Model();
                $consulta = $model->selectRaw($query);
                $dados['titulos'] = $consulta;

                //consultar títulos que existem no scein mais nao existem na web
                $query = "select cod_tit from titulos where {$whereVerificaTitExiste}";
                $consultaExiste = $model->selectRaw($query);
                $listaTitConsulta = array_column($consultaExiste, 'cod_tit');
                $diferenca = array_diff($listaCodTituRelatorio, $listaTitConsulta);
                $dados['titulosNaoExisteWeb'] = $diferenca;

                //consulta apenas titulos que existem no portal e nao existem no relatorio do scein
                $query = "select cod_tit, codigo_cliente, codigo_revenda, valor, pagamento, codigo_referencia, percentual_comissao, valor_comissao from titulos where {$whereTitulosNaoTemIn} order by codigo_revenda";
                $titulosQueNaoTemNoRalorio = $model->selectRaw($query);
                $dados['titulosNaoExisteRelatorioIn'] = $titulosQueNaoTemNoRalorio;


            }
            elseif ($this->getParam('tipo') == 'correcao')
            {
                foreach ($listaPronta as $itens)
                {
                    $queryUpdate = "update titulos set pagamento = '{$this->converteData->ConvDataAmericano($itens['pagamento'])}', codigo_referencia = {$codigoReferencia},  percentual_comissao = {$this->converteData->Moeda($itens['percentual_comissao'])}, valor_comissao = {$this->converteData->Moeda($itens['valor_comissao'])} where cod_tit = '{$itens['titulo']}'";
                    $model = new Model();
                    $consulta = $model->raw($queryUpdate);
                }

                header("Location: /importador/validaComissaoRepresentante/" . date('Y') . "/46/ac/2/msg/Atualização efetuada com sucesso!/status/1");
            }
        }

        $this->view('importacaoDados/validaTitulos/listaDivergencias', $dados);
    }

    public function analisaPermissaoUsuario()
    {
        $db = new Model();
        $permissaoPagina = $db->read(
            null,
            ['pgn.nome' => '', 'pgn.url' => '', 'count(u.codigo) as totalUsuario' => ''],
            'permissoesPagina ppg',
            'inner join usuario u on u.codigo = ppg.codigo_usuario
             inner join funcionario f on f.codigo = u.codigo_funcionario
             inner join pagina pgn on pgn.codigo = ppg.codigo_pagina',
            'pgn.acesso_apenas_matriz = 1
             and f.codigo_unidade != 1
             and u.status != 2',
            'group by pgn.nome, pgn.url',
            null,
            null
        );

        $dados['permissaoPagina'] = $permissaoPagina;

        $permissaoAcao = $db->read(
            null,
            ['a.nome' => '', 'count(u.codigo) as totalUsuario' => ''],
            'permissoesAcoes pa',
            'inner join usuario u on u.codigo = pa.codigo_usuario
             inner join funcionario f on f.codigo = u.codigo_funcionario
             inner join acoes a on a.codigo = pa.tipo_acao',
            'a.acesso_apenas_matriz = 1
             and f.codigo_unidade != 1
             and u.status != 2',
            'group by a.nome',
            null,
            null
        );

        $dados['permissaoAcao'] = $permissaoAcao;

        $this->view('importacaoDados/validaPermissaoUsuario/listaPermissaoCritica', $dados);
    }

    public function corrigirPermissaoUsuario()
    {
        $db = new Model();
        //remove as permissoes indevidas de paginas
        $db->raw("DELETE ppg.* FROM permissoesPagina ppg
                    inner join usuario u on u.codigo = ppg.codigo_usuario
                    inner join funcionario f on f.codigo = u.codigo_funcionario
                    inner join pagina pgn on pgn.codigo = ppg.codigo_pagina
                    WHERE pgn.acesso_apenas_matriz = 1
                                                and f.codigo_unidade != 1
                                                and u.status != 2");

        //remove as permissoes indevidas de paginas dos grupos(tabela de sugestões de permissões de grupos)
        $db->raw("delete ppg.* FROM sugestaoPermissaoGrupo ppg
                    inner join usuario u on u.tipo_usuario = ppg.codigo_grupo
                    inner join funcionario f on f.codigo = u.codigo_funcionario
                    inner join pagina pgn on pgn.codigo = ppg.codigo_pagina
                    WHERE pgn.acesso_apenas_matriz = 1
                                                and f.codigo_unidade != 1
                                                and u.status != 2");

        //remove as permissoes indevidas de ações
        $db->raw("DELETE pa.* FROM permissoesAcoes pa
                    inner join usuario u on u.codigo = pa.codigo_usuario
                    inner join funcionario f on f.codigo = u.codigo_funcionario
                    inner join acoes a on a.codigo = pa.tipo_acao
                    WHERE a.acesso_apenas_matriz = 1
                                                and f.codigo_unidade != 1
                                                and u.status != 2");

        //remove as permissoes indevidas de ações do grupo(tabela de sugestao de ações de grupos)
        $db->raw("delete pa.* FROM sugestaoPermissaoAcao pa
                    inner join usuario u on u.tipo_usuario = pa.codigo_grupo
                    inner join funcionario f on f.codigo = u.codigo_funcionario
                    inner join acoes a on a.codigo = pa.tipo_acao
                    WHERE a.acesso_apenas_matriz = 1
                                                and f.codigo_unidade != 1
                                                and u.status != 2");

        header("Location: /importador/analisaPermissaoUsuario/" . date('Y') . "/46/ac/2/msg/Atualização efetuada com sucesso!/status/1");
    }

    public function analisaUsuarioPermissaDiferenteGrupo()
    {
        set_time_limit(0);

        $db = new Model();

        $dados['permissaoPagina'] = $db->selectRaw('select tipoUsuario.nome as grupo, count(*) as permissoesIndevidas from permissoesPagina
      inner join usuario on permissoesPagina.codigo_usuario = usuario.codigo
      inner join tipoUsuario on tipoUsuario.codigo = usuario.tipo_usuario
      inner join pagina on pagina.codigo = permissoesPagina.codigo_pagina
      left join sugestaoPermissaoGrupo on sugestaoPermissaoGrupo.codigo_grupo = tipoUsuario.codigo
      where sugestaoPermissaoGrupo.codigo is null
      group by tipoUsuario.nome');


        $dados['permissaoAcao'] = $db->selectRaw('select tipoUsuario.nome as grupo, count(*) as permissoesIndevidas from permissoesAcoes
      inner join usuario on permissoesAcoes.codigo_usuario = usuario.codigo
      inner join tipoUsuario on tipoUsuario.codigo = usuario.tipo_usuario
      inner join acoes on acoes.codigo = permissoesAcoes.codigo_acao
      left join sugestaoPermissaoAcao on sugestaoPermissaoAcao.codigo_grupo = tipoUsuario.codigo
      where sugestaoPermissaoAcao.codigo is null
      group by tipoUsuario.nome');

        $this->view('importacaoDados/validaPermissaoUsuario/listaPermissaoForaGrupo', $dados);
    }

    public function corrigirPermissaoUsuarioDiferenteGrupo()
    {
        set_time_limit(0);

        $db = new Model();
        $permissaoPagina = $db->selectRaw("select permissoesPagina.codigo from permissoesPagina
      inner join usuario on permissoesPagina.codigo_usuario = usuario.codigo
      inner join tipoUsuario on tipoUsuario.codigo = usuario.tipo_usuario
      inner join pagina on pagina.codigo = permissoesPagina.codigo_pagina
      left join sugestaoPermissaoGrupo on sugestaoPermissaoGrupo.codigo_grupo = tipoUsuario.codigo
      where sugestaoPermissaoGrupo.codigo is null");

        $permissaoAcao = $db->selectRaw("select permissoesAcoes.codigo from permissoesAcoes
      inner join usuario on permissoesAcoes.codigo_usuario = usuario.codigo
      inner join tipoUsuario on tipoUsuario.codigo = usuario.tipo_usuario
      inner join acoes on acoes.codigo = permissoesAcoes.codigo_acao
      left join sugestaoPermissaoAcao on sugestaoPermissaoAcao.codigo_grupo = tipoUsuario.codigo
      where sugestaoPermissaoAcao.codigo is null");

        $paginasDeleta = array_column($permissaoPagina, 'codigo');

        $paginasDeleta = implode(',', $paginasDeleta);

        $acaoDeleta = array_column($permissaoAcao, 'codigo');
        $acaoDeleta = implode(',', $acaoDeleta);

        //remove as permissoes indevidas de paginas
        $db->raw("DELETE FROM permissoesPagina where codigo in ({$paginasDeleta})");

        //remove as permissoes indevidas de ações
        $db->raw("DELETE FROM permissoesAcoes where codigo in ({$acaoDeleta})");

        header("Location: /importador/analisaUsuarioPermissaDiferenteGrupo/" . date('Y') . "/46/ac/2/msg/Atualização efetuada com sucesso!/status/1");
    }

    public function enviarEmail()
    {
        set_time_limit(0);
        echo "Enviando Email...\n\n\n";

        $arrEmail = [];
        $emails = $this->arrEmails();

        foreach ($emails as $key => $value)
        {
            if (filter_var($value['email'], FILTER_VALIDATE_EMAIL))
            {
                $arrEmail['valido'][] = $value['email'];
            }
            else
            {
                $arrEmail['invalido'][] = trim($value['email']);
            }
        }

        $arrEmail['valido'][] = 'thiago.barros@rensoftware.com.br';
        $arrEmail['valido'][] = 'jornilson.menezes@rensoftware.com.br';

        $enviaEmailUsuarios = new emailHelper();

        $conteudo = '
        <!DOCTYPE html>
        <html>
        
        <head>
            <style>
                body {
                    background-color: #eef5f9;
                }
        
                table {
                    -webkit-border-horizontal-spacing: 0px;
                    -webkit-border-vertical-spacing: 0px;
        
                    margin-inline-start: auto;
                    margin-inline-end: auto;
                    border-top-width: 0px;
                    border-right-width: 0px;
                    border-bottom-width: 0px;
                    border-left-width: 0px;
        
                    display: table;
                    border-collapse: separate;
                    white-space: normal;
                    line-height: normal;
                    font-weight: normal;
                    font-size: medium;
                    font-style: normal;
                    text-align: start;
                    border-color: grey;
                    font-variant: normal;
                }
        
                .btn-info.disabled:hover,
                .btn-info:hover {
                    background: #346ef5;
                    border: 1px solid #346ef5;
                    -webkit-box-shadow: 0 14px 26px -12px rgba(23, 105, 255, 0.42), 0 4px 23px 0 rgba(0, 0, 0, 0.12), 0 8px 10px -5px rgba(23, 105, 255, 0.2);
                    box-shadow: 0 14px 26px -12px rgba(23, 105, 255, 0.42), 0 4px 23px 0 rgba(0, 0, 0, 0.12), 0 8px 10px -5px rgba(23, 105, 255, 0.2);
                }
        
                .btn-info,
                .btn-info.disabled {
                    background: #346ef5;
                    border: 1px solid #346ef5;
                    -webkit-box-shadow: 0 2px 2px 0 rgba(66, 165, 245, 0.14), 0 3px 1px -2px rgba(66, 165, 245, 0.2), 0 1px 5px 0 rgba(66, 165, 245, 0.12);
                    box-shadow: 0 2px 2px 0 rgba(66, 165, 245, 0.14), 0 3px 1px -2px rgba(66, 165, 245, 0.2), 0 1px 5px 0 rgba(66, 165, 245, 0.12);
                    -webkit-transition: 0.2s ease-in;
                    -o-transition: 0.2s ease-in;
                    transition: 0.2s ease-in;
                }
        
                .btn {
                    padding: 7px 12px;
                    font-size: 14px;
                    cursor: pointer;
                }
        
                .btn {
                    display: inline-block;
                    font-weight: 400;
                    text-align: center;
                    white-space: nowrap;
                    vertical-align: middle;
                    -webkit-user-select: none;
                    -moz-user-select: none;
                    -ms-user-select: none;
                    user-select: none;
                    border: 1px solid transparent;
                    padding: .375rem .75rem;
                    font-size: 1rem;
                    line-height: 1.5;
                    border-radius: .25rem;
                    transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
                    text-decoration: none;
                    color: #fff;
                }
        
                .btn-centro {
                    margin: 0 auto !important;
                }
        
                .card {
                    border: 1px solid #d9d9d9;
                    border-radius: 4px;
                    -webkit-box-shadow: 0px 5px 20px rgba(0, 0, 0, 0.05);
                    box-shadow: 0px 5px 20px rgba(0, 0, 0, 0.05);
                }
            </style>
        </head>
        
        <body style="background-color: #eef5f9;">
            <table
                style="margin: 0 auto;-webkit-border-horizontal-spacing: 0px;-webkit-border-vertical-spacing: 0px;margin-inline-start: auto;margin-inline-end: auto;border-top-width: 0px;border-right-width: 0px;border-bottom-width: 0px;border-left-width: 0px;display: table;border-collapse: separate;white-space: normal;line-height: normal;font-weight: normal;font-size: medium;font-style: normal;text-align: start;border-color: grey;font-variant: normal;">
                <tr>
                    <td>
                        <table cellpadding="0" cellspacing="0" width="600" align="center" border="0" bgcolor="#ffffff"
                            class="card"
                            style="-webkit-border-horizontal-spacing: 0px;-webkit-border-vertical-spacing: 0px;margin-inline-start: auto;margin-inline-end: auto;border-top-width: 0px;border-right-width: 0px;border-bottom-width: 0px;border-left-width: 0px;display: table;border-collapse: separate;white-space: normal;line-height: normal;font-weight: normal;font-size: medium;font-style: normal;text-align: start;border-color: grey;font-variant: normal;border: 1px solid #d9d9d9;border-radius: 4px;-webkit-box-shadow: 0px 5px 20px rgba(0, 0, 0, 0.05);box-shadow: 0px 5px 20px rgba(0, 0, 0, 0.05);">
        
                            <tr>
                                <td>
                                    <table cellpadding="0" cellspacing="0" width="100%" align="center" border="0"
                                        style="-webkit-border-horizontal-spacing: 0px;-webkit-border-vertical-spacing: 0px;margin-inline-start: auto;margin-inline-end: auto;border-top-width: 0px;border-right-width: 0px;border-bottom-width: 0px;border-left-width: 0px;display: table;border-collapse: separate;white-space: normal;line-height: normal;font-weight: normal;font-size: medium;font-style: normal;text-align: start;border-color: grey;font-variant: normal;">
                                        <tbody>
                                            <tr class="topo-tabela" style="height: 80px;">
                                                <td>
                                                    <table cellpadding="0" cellspacing="0" width="100" align="center" border="0"
                                                        style="-webkit-border-horizontal-spacing: 0px;-webkit-border-vertical-spacing: 0px;margin-inline-start: auto;margin-inline-end: auto;border-top-width: 0px;border-right-width: 0px;border-bottom-width: 0px;border-left-width: 0px;display: table;border-collapse: separate;white-space: normal;line-height: normal;font-weight: normal;font-size: medium;font-style: normal;text-align: start;border-color: grey;font-variant: normal;">
                                                        <tr>
                                                            <td>
                                                                <a href="">
                                                                    <img src="https://s3-sa-east-1.amazonaws.com/portal.producao/modelosdocumentos/padrao/cabecalhoEmail.jpg"
                                                                        alt="Rensoftware" style="max-width: 800px;">
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    </table>
        
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="border-bottom-left-radius:4px;border-bottom-right-radius:4px">
                                                    <table cellpadding="0" cellspacing="0" width="570" align="center" border="0"
                                                        style="-webkit-border-horizontal-spacing: 0px;-webkit-border-vertical-spacing: 0px;margin-inline-start: auto;margin-inline-end: auto;border-top-width: 0px;border-right-width: 0px;border-bottom-width: 0px;border-left-width: 0px;display: table;border-collapse: separate;white-space: normal;line-height: normal;font-weight: normal;font-size: medium;font-style: normal;text-align: start;border-color: grey;font-variant: normal;">
                                                        <tbody>
        
                                                            <tr>
                                                                <td style="font-family: sans-serif;
                                                        font-size: 14.5px;
                                                        line-height: 150%;
                                                        text-align: left;
                                                        color: #555;padding:25px 25px 25px 25px;font-weight:lighter">
                                                                    <h4>Prezado cliente,</h4>
                                                                    <p>
                                                                        Viemos comunicar que, devido a divergência de dados em
                                                                        uma de nossas remessas, todos os boletos com vencimento
                                                                        mês 01/2022, foram excluídos e gerada uma nova remessa
                                                                        pelo Banco do Brasil, Sendo assim, solicitamos que Vossa
                                                                        Senhoria desconsidere o boleto anterior e considere para
                                                                        pagamento o encaminhado na data de hoje.
                                                                    </p>
                                                                    <p>
                                                                        Pedimos desculpas por algum transtorno e nos colocamos a
                                                                        disposição pelo tel: (63)3413-7100 e whatsapp:
                                                                        (63)99939-2548 e (63)99265-2759
                                                                    </p>
                                                                    <p>
                                                                        Desejamos a todos um Feliz 2022. Que seja cheio de paz e
                                                                        saúde!
                                                                    </p>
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
        
                        </table>
                    </td>
                </tr>
        
                <tr>
                    <td>
                        <table cellpadding="0" cellspacing="0" width="600" align="center" border="0"
                            style="-webkit-border-horizontal-spacing: 0px;-webkit-border-vertical-spacing: 0px;margin-inline-start: auto;margin-inline-end: auto;border-top-width: 0px;border-right-width: 0px;border-bottom-width: 0px;border-left-width: 0px;display: table;border-collapse: separate;white-space: normal;line-height: normal;font-weight: normal;font-size: medium;font-style: normal;text-align: start;border-color: grey;font-variant: normal;">
        
                            <tr>
                                <td>
                                    <table cellpadding="0" cellspacing="0" width="100%" align="center" border="0"
                                        style="-webkit-border-horizontal-spacing: 0px;-webkit-border-vertical-spacing: 0px;margin-inline-start: auto;margin-inline-end: auto;border-top-width: 0px;border-right-width: 0px;border-bottom-width: 0px;border-left-width: 0px;display: table;border-collapse: separate;white-space: normal;line-height: normal;font-weight: normal;font-size: medium;font-style: normal;text-align: start;border-color: grey;font-variant: normal;">
                                        <tbody>
                                            <tr>
                                                <td style="border-bottom-left-radius:4px;border-bottom-right-radius:4px">
                                                    <table cellpadding="0" cellspacing="0" width="570" align="center" border="0"
                                                        style="-webkit-border-horizontal-spacing: 0px;-webkit-border-vertical-spacing: 0px;margin-inline-start: auto;margin-inline-end: auto;border-top-width: 0px;border-right-width: 0px;border-bottom-width: 0px;border-left-width: 0px;display: table;border-collapse: separate;white-space: normal;line-height: normal;font-weight: normal;font-size: medium;font-style: normal;text-align: start;border-color: grey;font-variant: normal;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="font-family: sans-serif;
                                                        font-size: 14px;
                                                        line-height: 150%;
                                                        text-align: center;
                                                        color: #555;padding:25px 25px 25px 25px;font-weight:lighter">
                                                                    <p>
                                                                        <a href="https://rensoftware.com.br"><img
                                                                                src="https://easyren.s3-sa-east-1.amazonaws.com/templateEmailPadrao/logo-rensoftware-rodape.png"
                                                                                alt="Rensoftware"></a>
                                                                    </p>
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
        
                        </table>
                    </td>
                </tr>
            </table>
        </body>
        
        </html>
    ';

        $envioSim = 0;
        $envioNao = 0;

        foreach ($arrEmail['valido'] as $value)
        {
            $envio = $enviaEmailUsuarios
                ->setDestinatarios($value)
                ->setRemetente('info@rensoftware.com.br')
                ->setAssunto('Rensoftware - COMUNICADO URGENTE!')
                ->setMensagem($conteudo)
                ->enviarSmtp();

            if ($envio)
            {
                $envioSim = $envioSim + 1;
            }
            else
            {
                $envioNao = $envioNao + 1;
            }
        }

        echo $envioSim . " Emails enviados e " . $envioNao . " Emails não enviados";
        print_r($arrEmail['valido']);
    }

    public function arrEmails()
    {
        $_ = null;
        $model = new Model();
        $response = $model->read(
            $_,
            ['email' => ''],
            'cliente',
            "INNER JOIN titulos ON titulos.codigo_cliente = cliente.codigo",
            "cliente.ativo = 1  AND cliente.clienteEasyRen = 0 and date(titulos.data_vencimento) >= '2022-01-01' group by cliente.codigo"
        );
        return $response;
    }
}
