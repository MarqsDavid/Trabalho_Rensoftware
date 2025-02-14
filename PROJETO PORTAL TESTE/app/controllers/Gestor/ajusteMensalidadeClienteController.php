<?php

// Ricardo Santos
// 31/12/2020
class ajusteMensalidadeCliente extends Controller
{
    public function index_Action()
    {
        $model = new Model();
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = 'ajusteMensalidade.codigo > 0';

        if (isset($filtro['ano']) && $filtro['ano'] != '')
        {
            $ano = date('Y');
            $where .= " and year(ajusteMensalidade.data_cad) = '{$filtro['ano']}'";
        }
        else
        {
            $ano = date('Y');
            $where .= " and year(ajusteMensalidade.data_cad) = '{$ano}'";
        }

        $dados['ajustes'] = $model->readPaginate(null,
            [
                "ajusteMensalidade.codigo" => "",
                "ajusteMensalidade.valorAntes" => "",
                "ajusteMensalidade.valorApos" => "",
                "ajusteMensalidade.valorTotal" => "",
                "ajusteMensalidade.percentualAjuste" => "",
                "ajusteMensalidade.qtdclientes" => "",
                "ajusteMensalidade.mesReferencia" => "",
                "ajusteMensalidade.codigoFuncionario" => "",
                "date_format(ajusteMensalidade.dataAjuste,'%d/%m/%Y') dataAjuste" => "",

                "f.nome nomeFuncionario" => "",
            ],
            'ajusteMensalidade',
            'inner join funcionario f on f.codigo = ajusteMensalidade.codigoFuncionario'
            , $where, null, 'ajusteMensalidade.codigo desc', 25);

        $this->view('Gestor/ajusteMensalidade/ajusteMensalidade', $dados);
    }

    public function novoAjuste()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $anoAtual = date('Y');

        $where = "cliente.codigo > 0 and cliente.status = 1 and clienteEasyRen = 1 and clienteAplicativo.valor_mensalidade > 0 and  YEAR(cliente.data_cad) != {$anoAtual} ";
        if (isset($filtro['mes']) && $filtro['mes'] != '')
        {
            $where .= " and month(cliente.dataCadastroAtualizarValor) = '{$filtro['mes']}'";
        }
        else
        {
            $where .= " and month(cliente.dataCadastroAtualizarValor) = '01'";
        }

        $consultaCliente = new clientesModel();
        $dados['listaClientes'] = $consultaCliente->listaAjustaMensalidade(null, null, null, null, $where, null, null, 25);

        $this->view('Gestor/ajusteMensalidade/index', $dados);
    }

    public function verificarReajuste()
    {
        $model = new Model();
        $where = 'codigo > 0';
        $responseJson = [];

        if (isset($_POST['codigoParametro']['mes']) && $_POST['codigoParametro']['mes'] != '')
        {
            $anoReajuste = date('Y');
            $where .= " and mesReferencia = {$_POST['codigoParametro']['mes']} and year(dataAjuste) = {$anoReajuste}";
            $response = $model->read(null, null, 'ajusteMensalidade', null, $where);
            if (count($response) > 0)
            {
                $responseJson = ['executado' => 'sim', 'msg' => 'Já foi realizado Reajuste de Mensalidade para o periodo informado'];
            }
            else
            {
                $responseJson = ['executado' => 'nao', 'msg' => ''];
            }
        }
        else
        {
            $responseJson = ['executado' => 'sim', 'msg' => ' Verifique o período informado e tente novamente'];
        }
        echo json_encode($responseJson);
    }

    public function ajustarValor()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
       
        $conversao = new conversaoHelper();
        $model = new Model();
        $model->Db->beginTransaction();

        try
        {
            if (isset($_POST['percentual']) && $_POST['percentual'] != '')
            {
                $valorPercentual = $conversao->Moeda($_POST['percentual']);
                if ($valorPercentual > 0)
                {
                    $anoAtual = date('Y');

                    $where = "cliente.codigo > 0 and cliente.status = 1 and clienteEasyRen = 1 and clienteAplicativo.valor_mensalidade > 0 and  YEAR(cliente.data_cad) != {$anoAtual} ";

                    if (isset($filtro['mes']) && $filtro['mes'] != '')
                    {
                        $mesReferencia = $filtro['mes'];
                        $where .= " and month(cliente.dataCadastroAtualizarValor) = '{$filtro['mes']}'";
                    }
                    else
                    {
                        $mesReferencia = '01';
                        $where .= " and month(cliente.dataCadastroAtualizarValor) = '01'";
                    }

                    $consultaCliente = new clientesModel();

                    $arrCliente = [];
                    $listaClientes = $consultaCliente->listaAjustaMensalidadeQuery(null, null, null, null, $where , null , null , null);


                    foreach ($listaClientes as $cliente)
                    {
                        
                        $dataAjusteMensalidade = $cliente['ajusteMensalidade'];
                        $anoAjusteMensalidade = date('Y', strtotime($dataAjusteMensalidade));
                        
                        if (is_null($cliente['ajusteMensalidade']) || $anoAjusteMensalidade < $anoAtual)
                        {
                            $arrCliente[] = $cliente;
                            
                        }
                    }

                    var_dump($arrCliente);
                    exit;

                    $arrDadosCliente = [];
                    $arrDadosAjusteMensalidade = [];
                    $arrDadosAjusteMensalidadeDetalhes = [];
                    $arrDadosAjusteMensalidadeDetalhesAplicativo = [];

                    $valorAntes = array_sum(array_column($arrCliente, 'valorTotal'));
                    $valorDepois = $this->calcularPercentual($valorAntes, (float)$valorPercentual, 'mais');
                    $valorTotal = $this->calcularPercentual($valorAntes, (float)$valorPercentual, 'valor');


                    $ultimoCodigoArrDadosAjusteMensalidade = ($model->codigoMax('ajusteMensalidade') + 1);
                    $arrDadosAjusteMensalidade = [
                        'codigo' => $ultimoCodigoArrDadosAjusteMensalidade,
                        'dataAjuste' => date('Y-m-d'),
                        'valorAntes' => $valorAntes,
                        'valorApos' => $valorDepois,
                        'valorTotal' => $valorTotal,
                        'percentualAjuste' => $valorPercentual,
                        'qtdclientes' => count($arrCliente),
                        'mesReferencia' => $mesReferencia,
                        'codigoFuncionario' => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
                        'data_cad' => date('Y-m-d H:i:s'),
                    ];



                    $model->insert("ajusteMensalidade", $arrDadosAjusteMensalidade);

                    $clienteAplicativo = new clienteAplicativoModel();
                    if (count($arrCliente) > 0)
                    {
                        foreach ($arrCliente as $clienteI)
                        {
                            $arrDadosCliente = [
                                'ajusteMensalidade' => date('Y-m-d H:i:s')
                            ];
                            $model->update(
                                "cliente",
                                $arrDadosCliente,
                                "codigo = {$clienteI['codigo']}"
                            );

                            $valorDepoisC = $this->calcularPercentual($clienteI['valorTotal'], (float)$valorPercentual, 'mais');
                            $ultimoCodigoArrDadosAjusteMensalidadeDetalhes = ($model->codigoMax('ajusteMensalidadeDetalhes') + 1);
                            $arrDadosAjusteMensalidadeDetalhes = [
                                'codigo' => $ultimoCodigoArrDadosAjusteMensalidadeDetalhes,
                                'codigoAjusteMensalidade' => $ultimoCodigoArrDadosAjusteMensalidade,
                                'codigoCliente' => $clienteI['codigo'],
                                'valorAntes' => (float)$clienteI['valorTotal'],
                                'valorDepois' => $valorDepoisC,
                            ];

                            $model->insert("ajusteMensalidadeDetalhes", $arrDadosAjusteMensalidadeDetalhes);

                            $whereAppCliente = "codigo > 0 and codigo_cliente = {$clienteI['codigo']} and valor_mensalidade > 0";
                            $resultadoAppCliente = $clienteAplicativo->read(null, null, 'clienteAplicativo', null, $whereAppCliente);
                            if (count($resultadoAppCliente) > 0)
                            {
                                foreach ($resultadoAppCliente as $key => $appCliente)
                                {
                                    $valorDepoisA = $this->calcularPercentual($appCliente['valor_mensalidade'], (float)$valorPercentual, 'mais');
                                    $arrDadosAjusteMensalidadeDetalhesAplicativo = [
                                        'codigoAjusteMenslidade' => $ultimoCodigoArrDadosAjusteMensalidade,
                                        'codigoCliente' => $appCliente['codigo_cliente'],
                                        'codigoAplicativo' => $appCliente['codigo_aplicativo'],
                                        'valorAntes' => $appCliente['valor_mensalidade'],
                                        'valorDepois' => $valorDepoisA,
                                    ];

                                    $model->insert("ajusteMensalidadeDetalhesAplicativo", $arrDadosAjusteMensalidadeDetalhesAplicativo);

                                    $dadosCliApp = [
                                        'valor_mensalidade' => $valorDepoisA
                                    ];
                                    $model->update(
                                        "clienteAplicativo",
                                        $dadosCliApp,
                                        "codigo_cliente = {$appCliente['codigo_cliente']} and codigo_aplicativo = {$appCliente['codigo_aplicativo']}"
                                    );
                                }
                            }
                        }
                    }

                    $model->Db->commit();

                    // 1° Buscar Clientes e valores na tabela de clienteAplicativo
                    // 2º na listagem dos cliente, verificar se a ultima data que foi sendo executada se está dentro do intevalo de um ano, caso sim, não pode mais atualizar o cliente escolhido pelo filtro
                    // 3º Atualizar ajusteMensalidade no cliente para a data atual que está sendo executada a ação
                    // 4° atualizar os valores da tabela de cliente aplicativo de acordo com o percentual adicionado
                    // 5º adicionar uma linha na tabela de ajusteMensalidade
                    // 6º adicionar um linha na tabela de ajusteMensalidadeDetalhes
                    // 7º adicionar uma linha na tabela de ajusteMensalidadeDetalhesAplicativo
                    $ano = date('Y');
                    echo $gestorsession->toastSucesso('Sucesso', "Ajustes de mensalidade realizada com sucesso")->redirect(
                        "/Gestor/ajusteMensalidadeCliente/index/{$ano}/163"
                    )->toastShow();
                }
                else
                {
                    echo $gestorsession->toastErro('Atenção', "Informe um valor válido", 8000)->camposErros(['percentual',])->toastShow();
                    exit;
                }
            }
            else
            {
                echo $gestorsession->toastErro('Atenção', "Informe um valor válido", 8000)->camposErros(['percentual',])->toastShow();
                exit;
            }
        }
        catch (\Exception $e)
        {
            $model->Db->rollBack();
            echo $gestorsession->toastErro('Atenção', "Não foi possível ajustar os valores de mensalidade")->toastShow();
            exit;
        }
    }

    private function calcularPercentual($valor, $percentual, $tipoRetorno = 'percentual')
    {
        try
        {
            switch ($tipoRetorno)
            {
                case 'percentual':
                    return round($percentual, 2);
                    break;
                case 'valor':
                    return $this->retornaValorDePercentual($percentual, $valor);
                    break;
                case 'mais':
                    $valorTotalMais = $this->retornaValorDePercentual($percentual, $valor);
                    return $this->somarValores($valorTotalMais, $valor);
                    break;
                default:
                    return 0;
                    break;
            }
        }
        catch (Exception $e)
        {
            return 0;
        }
    }

    public function retornaValorDePercentual($percentual = 0, $valorTotal = 0)
    {
        $retorno = 0;
        try
        {
            $retorno = round((($percentual / 100) * $valorTotal), 2);
            return $retorno;
        }
        catch (\Exception $e)
        {
            return $retorno;
        }
    }

    public function somarValores($valor = 0, $valor2 = 0)
    {
        $retornoSoma = 0;
        try
        {
            $retornoSoma = ($valor + $valor2);
            return $retornoSoma;
        }
        catch (\Exception $e)
        {
            return $retornoSoma;
        }
    }

    // public function teste()
    // {
    //     $percentual = $this->retornaValorDePercentual(10, 100);
    //     echo $this->somarValores($percentual, 100);
    // }

    public function clientes()
    {

        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $ajuste = $this->GetParam('ajuste');

        $_SESSION['redirect_cliente'] = $_SERVER['REQUEST_URI'];
        $model = new Model();
        $where = "ajusteMensalidadeDetalhes.codigo > 0";
        if ($ajuste)
        {
            $where .= " and ajusteMensalidadeDetalhes.codigoAjusteMensalidade = {$ajuste}";
        }

        $conversao = new conversaoHelper();
        if ($filtro['nome'] != '')
        {
            $verificaInteiro = $conversao->isInt($filtro['nome']);
            if ($verificaInteiro)
            {
                $filtroClienteInt = $conversao->soNumero($filtro['nome']);

                $where .= " AND (c.codigo = " . $filtroClienteInt . " OR LIMPA_CPF_CNPJ(c.cnpjCpf) = '$filtroClienteInt')";
            }
            elseif (is_string($filtro['nome']))
            {
                $nomeClienteBusca = addslashes(trim($filtro['nome']));
                if (filter_var($nomeClienteBusca, FILTER_VALIDATE_EMAIL))
                {
                    $where .= " AND c.email = '{$nomeClienteBusca}' ";
                }
                else
                {
                    $where .= " AND (c.nome LIKE '%{$nomeClienteBusca}%' OR c.razao LIKE '%{$nomeClienteBusca}%' OR c.cnpjCpf LIKE '%{$nomeClienteBusca}%') ";
                }
            }
        }

        $dados['ajustes'] = $model->readPaginate(null,
            [
                "ajusteMensalidadeDetalhes.codigo" => "",
                "ajusteMensalidadeDetalhes.codigoAjusteMensalidade" => "",
                "ajusteMensalidadeDetalhes.codigoCliente" => "",
                "ajusteMensalidadeDetalhes.valorAntes" => "",
                "ajusteMensalidadeDetalhes.valorDepois" => "",

                "c.codigo codigoCli" => "",
                "c.nome nomeCli" => "",
                "c.cnpjCpf cnpjCli" => "",

                "uf.sigla sigla" => "",
                "cidade.nome nomeCidade" => "",
            ],

            'ajusteMensalidadeDetalhes',
            'inner join cliente c on c.codigo = ajusteMensalidadeDetalhes.codigoCliente
        INNER JOIN cidade on cidade.codigo = c.cidade_codigo
        INNER JOIN uf on uf.codigo = cidade.codigo_uf'
            , $where, null, 'c.nome asc', 25);

        $this->view('Gestor/ajusteMensalidade/ajusteMensalidadeDetalhes', $dados);
    }

    public function aplicativos()
    {
        $ajuste = $this->GetParam('cliente');
        $model = new Model();

        $where = "ajusteMensalidadeDetalhesAplicativo.codigo > 0";

        if ($ajuste)
        {
            $where .= " and ajusteMensalidadeDetalhesAplicativo.codigoCliente = {$ajuste}";
        }

        $dados['responsta'] = $model->read(null, [
            'ajusteMensalidadeDetalhesAplicativo.codigo' => '',
            'a.codigo codigoApp' => '',
            'a.nome' => '',
            'cliente.nome clienteNome' => '',
            'ajusteMensalidadeDetalhesAplicativo.valorAntes' => '',
            'ajusteMensalidadeDetalhesAplicativo.valorDepois' => '',
        ],
            'ajusteMensalidadeDetalhesAplicativo',
            'INNER JOIN cliente on cliente.codigo = ajusteMensalidadeDetalhesAplicativo.codigoCliente
        INNER JOIN clienteAplicativo ca ON (ca.codigo_cliente = ajusteMensalidadeDetalhesAplicativo.codigoCliente
        AND ca.codigo_aplicativo = ajusteMensalidadeDetalhesAplicativo.codigoAplicativo)
        INNER JOIN aplicativo a on a.codigo = ajusteMensalidadeDetalhesAplicativo.codigoAplicativo'
            , $where, null, null, null);

        $this->view('Gestor/ajusteMensalidade/ajusteMensalidadeDetalhesAplicativo', $dados);
    }
}