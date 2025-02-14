<?php

class comissaoRevenda extends Controller
{
    public function index_Action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $dados['filtros'] = $filtro;

        $referencia = new refRepresentantesModel();
        $dados['referencia'] = $referencia->getCodigoReferenciaGestor(date('Y-m-01', strtotime('-1 months')), null);

        $unidade = new unidadeModel();
        $dados['unidades'] = $unidade->consultaUnidade(null, null, null, null, null, null, null, null);

        $dados['resultado'] = [];
        if (isset($filtro['filtro_ativo']))
        {
            $conversor = new conversaoHelper();
            $where = " cf.tipo = 1 and u.codigo > 0 and cf.codigo_referencia in({$filtro['codigo_referencia']}) and cf.dataExportacaoContasPagar is null ";
            $whereDebitos = " CODI_REFERENCIA in({$filtro['codigo_referencia']}) and dataExportacaoContasPagar is null ";
            $whereCreditos = " CODI_REFERENCIA in({$filtro['codigo_referencia']}) and dataExportacaoContasPagar is null ";

            if (!empty($filtro['revenda']))
            {
                $where .= " and u.codigo = {$filtro['revenda']} ";
            }
            else
            {
                $where .= " and u.codigo != 1 ";
            }

            $crModel = new contasReceberGestorModel();
            $dados['resultado'] = $crModel->listaTitulosPorRevenda($where);

            $debitos = new debitoRepresentanteModel();
            $dados['debitos'] = $debitos->totalDebitos($whereDebitos);

            $creditos = new creditoRepresentanteModel();
            $dados['creditos'] = $creditos->totalCreditos($whereCreditos);
        }

        $this->view('Gestor/comissaoRepresentantes/index', $dados);
    }

    public function exportartComissao()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['dataVencimento']))
        {
            echo $gestorsession->toastErro('Atenção', 'O campo "Data vencimento" está vazio', 4000)
                ->camposErros(['dataVencimento',])
                ->toastShow();
            exit;
        }

        if (empty($_POST['saldo']) || $_POST['saldo'] <= 0)
        {
            echo $gestorsession->toastErro('Atenção', 'Saldo de comissão inexistente', 4000)
                ->toastShow();
            exit;
        }

        if (empty($_POST['revenda']))
        {
            echo $gestorsession->toastErro('Atenção', 'Revenda não localizada, tente novamente', 4000)
                ->toastShow();
            exit;
        }

        $dataEmissao = date('Y-m-d');
        $dataVencimento = conversaoHelper::convDataAmericano($_POST['dataVencimento']);
        $dadosCadastro = [
            "tipo" => 0,
            "origem" => 6,
            "codigo_funcionario_logado" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
            "codigo_despesaReceita" => 1,
            "codigo_formaPagamento" => 1,
            "codigo_contaBancaria" => 1,
            "numeroDocumento" => 0,
            "emissao" => $dataEmissao,
            "vencimento" => $dataVencimento,
            "valor" => $_POST['saldo'],
            "valorRestante" => $_POST['saldo'],
            "percentualJuros" => 0,
            "percentualMulta" => 0,
            "historico" => 'Exportação de comissão para revenda',
            "CodigoPessoa" => $_POST['revenda'],
            "codigo_revenda" => $_POST['revenda'],
            "codigo_utilizanteRevenda" => $_POST['revenda'],
            "TipoUtilizante" => 4,
            "tipoPessoa" => 4,
        ];

        $fechamentoComissao = [
            "codigo_revenda" => $_POST['revenda'],
            "codigo_referencia" => $_POST['referencia'],
            "data_fechamento_comissao" => date('Y-m-d H:i:s'),
        ];

        $db = new Model();

        try
        {

            $db->Db->beginTransaction();

            $db->insert("controleFinanceiro", $dadosCadastro);

            $db->insert("fechamentoComissao", $fechamentoComissao);

            $codTitulo = $db->codigoMax('controleFinanceiro');
            $db->update(
                "controleFinanceiro",
                [
                    'dataExportacaoContasPagar' => date('Y-m-d'),
                    'codigoControleFinanceiroContasPagar' => $codTitulo,
                ],
                " codigo in({$_POST['titulos']}) "
            );

            $db->update("debitoRepresentante", ['dataExportacaoContasPagar' => date('Y-m-d'),], " CODI_REFERENCIA in({$_POST['referencia']}) and dataExportacaoContasPagar is null ");
            $db->update("creditoRepresentante", ['dataExportacaoContasPagar' => date('Y-m-d'),], " CODI_REFERENCIA in({$_POST['referencia']}) and dataExportacaoContasPagar is null ");

            $db->Db->commit();

            $url = $this->getEstadoUrl('/comissaoRevenda/index_action');
            echo $gestorsession->toastSucesso('Sucesso', "Lançamento realizado com sucesso")->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {

            $db->Db->rollBack();
            $db->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $db->retornoCodigoErroBanco, 8000)->toastShow();
            exit;
        }
    }
}
