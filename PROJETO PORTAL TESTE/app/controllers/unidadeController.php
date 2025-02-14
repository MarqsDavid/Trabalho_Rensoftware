<?php

class unidade extends Controller
{
    public function index_Action()
    {
        $filtroUnidade = $this->getQueryStrinParametro($_SERVER[REQUEST_URI])['filtroRevenda'];
        //* Filtros avançado *//

        if ($filtroUnidade)
        {
            $whereF = "unidade.codigo > 0";
            if ($filtroUnidade["codigo"])
            {
                $whereF = "unidade.codigo = {$filtroUnidade["codigo"]}";
            }
            else
            {
                if ($filtroUnidade["nome"] != "")
                {
                    $caracteres = explode(' ', $filtroUnidade["nome"]);
                    $whereFTemp = '';

                    foreach ($caracteres as $caractere)
                    {
                        $whereFTemp[] = "(unidade.nome LIKE '%" . addslashes($caractere) . "%')";
                    }
                    $whereF = "(" . implode(' and ', $whereFTemp) . ")";
                }
                if ($filtroUnidade["regiao"] != -1)
                {
                    $whereF .= " AND uf.regiao = '{$filtroUnidade["regiao"]}'";
                }
                if ($filtroUnidade["estado"] != -1)
                {
                    $whereF .= " AND uf.codigo = {$filtroUnidade["estado"]}";
                    if ($filtroUnidade["cidade"] != -1)
                    {
                        $whereF .= " AND unidade.codCidade = {$filtroUnidade["cidade"]}";
                    }
                }
                if ($filtroUnidade["status"] != -1)
                {
                    $whereF .= " AND unidade.status = {$filtroUnidade["status"]}";
                }
            }
        }
        else
        {
            $whereF = "unidade.codigo = -1";
        }

        $revenda = new unidadeModel();
        $listaRevenda = $revenda->consultaUnidadeAll(null, null, null, null, $whereF, null, "unidade.nome ASC", null);

        $dados['listaRevenda'] = $listaRevenda;

        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        $dados['listaEstado'] = $listaEstado;

        $listaRegiao = $estado->consultaRegiao(null, null, null, null, null, null, null, null);
        $dados['listaRegiao'] = $listaRegiao;

        $this->View('dataRevenda', $dados);
    }

    public function relatorioResumoFinanceiro()
    {
        if ($this->verificaAction(46) !== true)
        {
            header('Location: /principal/index/' . date('Y') . '/1/ac/2/msg/Você não tem permissão para acessar o relatório/status/0');
        }

        $filtro = $this->getQueryStrinParametro($_SERVER[REQUEST_URI]);
        if (count($filtro) > 0)
        {
            $financeiro = new creditoRepresentanteModel();

            //consulta o codigo da referencia referente ao periodo
            $referencia = $financeiro->getReferencia(null, ['CODI' => '', 'REF_EXTENSO' => '', 'REF_ANO' => ''], null, null, 'REF_MES = ' . $filtro['mesFiltro'] . ' and REF_ANO = ' . $filtro['anoFiltro'] . '', null, null, null);
            $dados['periodo'] = $referencia;
            //o ultimo parametro passa o codigo da revenda
            // $financeiro = $financeiro->resumoFinanceiro(null, null, null, null, null, null, null, null, $referencia[0]['CODI']);
            $whereResumo = " vrf.codigoReferencia = " . $referencia[0]['CODI'];

            $financeiro = $financeiro->resumoFinanceiro1($whereResumo);
            $dados['resumoFinanceiro'] = $financeiro;
        }

        if ($filtro["print"] == "true")
        {
            $renderiza = new renderHtmlHelper();
            $conteudo = $renderiza->render('templateRelatorio/unidade/financeiro/resumoFinanceiro', $dados);
            $exporta = new exportaDadosHelper();
            $exporta->paraPDF($conteudo, 'resumo-financeiro-revendas.pdf', 'L', 'A4', 'pt', true, 'UTF-8', 4, 'arial', 'I');
        }
        else
        {
            $this->View('unidade/relatorio/resumoFinanceiroRevenda', $dados);
        }
    }

    public function gravarMetaVenda()
    {
        $this->VerificaAcao(69);

        $camposObrigatorios =
            [
                'descricao' => 'Descrição',
                'dataInicio' => 'Data inicial',
                'DataFinal' => 'Data final',
                'valorMeta' => 'Valor da meta',
                'idRevenda' => 'Código da revenda'
            ];

        $validacao = retornoProcessoHelper::validaCampoVazio($camposObrigatorios);

        if ($validacao == true)
        {
            $conversao = new conversaoHelper();

            $meta = new metaVendaModel();
            $meta->abreTransacao();


            try
            {
                $meta->insert(
                    null,
                    [
                        'codigo_unidade' => $_POST['idRevenda'],
                        'periodo_inicial' => $this->converteData->ConvDate($_POST['dataInicio']),
                        'periodo_final' => $this->converteData->ConvDate($_POST['dataFinal']),
                        'descricao' => $_POST['descricao'],
                        'meta_mensalidade' => $conversao->Moeda($_POST["valorMeta"])

                    ]
                );

                $meta->commit();

                $executarFuncao = ['nF' => 'listaMetas', 'param' => $this->criptografaParametro($_POST['idRevenda'])];
                $this->setAlertMsg(retornoProcessoHelper::sucesso(null, null, null, $executarFuncao), false);
            }
            catch (Exception $e)
            {
                echo $e->getMessage();
                $meta->rollBack();
                retornoProcessoHelper::erro();
            }
        }
    }

    public function getListaMeta()
    {
        $this->VerificaAcao(70);

        $filtro = $this->getQueryStrinParametro($_SERVER[REQUEST_URI]);
        $codigoRevenda = $this->descriptografaParametro($this->getParam('revenda'));

        $meta = new metaVendaModel();
        $lista = $meta->listaMetas(null, null, null, null, 'codigo_unidade=' . $codigoRevenda, null, 'codigo desc', null, 15, $filtro['pag'], null);

        foreach ($lista['dados'] as $chaveLista => $valorLista)
        {
            $lista['dados'][$chaveLista]['periodo_inicial'] = $this->converteData->ConvDate($valorLista['periodo_inicial']);
            $lista['dados'][$chaveLista]['periodo_final'] = $this->converteData->ConvDate($valorLista['periodo_final']);
            $lista['dados'][$chaveLista]['meta_mensalidade'] = number_format($valorLista['meta_mensalidade'], 2, ',', '.');
            $lista['dados'][$chaveLista]['vendas_realizadas'] = number_format($valorLista['vendas_realizadas'], 2, ',', '.');
            if ($valorLista['periodo_final'] >= date('Y-m-d'))
            {
                $lista['dados'][$chaveLista]['resultado'] = 'Em andamento';
                $lista['dados'][$chaveLista]['status'] = 'primary';
            }
            else
            {
                $lista['dados'][$chaveLista]['resultado'] = (($valorLista['vendas_realizadas'] >= $valorLista['meta_mensalidade']) ? 'Positivo' : 'Negativo');
                $lista['dados'][$chaveLista]['status'] = (($valorLista['vendas_realizadas'] >= $valorLista['meta_mensalidade']) ? 'success' : 'danger');
            }
        }

        echo json_encode($lista);
    }

    public function excluirMeta()
    {
        $this->VerificaAcao(69);

        $codigoMeta = $this->getParam('id');
        $meta = new metaVendaModel();
        $meta->delete('codigo =' . $codigoMeta);

        $urlAtual = $_SERVER['REQUEST_URI'];
        $this->setAlertMsg(retornoProcessoHelper::sucesso(null, 'Meta excluída com sucesso', $urlAtual));
    }

    public function relatorioMetaVendasConsolidadoRevendas()
    {
        $this->VerificaAcao(69);

        $filtro = $this->getQueryStrinParametro($_SERVER[REQUEST_URI])['filtro'];
        $parametro = $this->getQueryStrinParametro($_SERVER[REQUEST_URI]);
        $where = 'mt.codigo > 0';
        $ordenacao = 'un.nome asc';

        if ($filtro['dataInicial'] != '')
        {
            $where .= " and mt.periodo_inicial >= '{$this->converteData->ConvDate($filtro["dataInicial"])}'";
        }
        if ($filtro['dataFinal'] != '')
        {
            $where .= " and mt.periodo_final <= '{$this->converteData->ConvDate($filtro["dataFinal"])}'";
        }

        if ($filtro)
        {
            $meta = new metaVendaModel();
            $lista = $meta->relatorioTodasRevendas(null, null, null, null, $where, null, $ordenacao, null);
            $dados['listaMetas'] = $lista;
        }

        if ($parametro['print'] == true)
        {
            $this->view('templateRelatorio/unidade/financeiro/metasVendasUnidades', $dados);
        }
        else
        {
            $this->View('unidade/relatorio/relatorioMetaVendasUnidades', $dados);
        }
    }
}
