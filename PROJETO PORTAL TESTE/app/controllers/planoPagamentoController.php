<?php

class planoPagamento extends Controller
{
    public function index_Action()
    {
        $planoPagamento = new planoPagamentoModel();
        $listaPlanoPagamento = $planoPagamento->consultaPlanoPagamento(null, null, null, null, 'planoPagamento.codigo_entidade =' . $this->IdEntidade(), 'and planoPagamento.tipo_entidade =' . $this->TipoEntidade(), null, null);
        $dados['listaPlanoPagamento'] = $listaPlanoPagamento;


        $formaPagamento = new formaPagamentoModel();
        $listaFormaPagamento = $formaPagamento->consultaFormaPagamento(null, null, null, null, 'formaPagamento.status = 1', null, null, null);
        $dados['listaFormaPagamento'] = $listaFormaPagamento;

        $this->view('dataPlanoPagamento', $dados);
    }

    public function gravar()
    {
        $this->VerificaAcao(2);

        foreach ($_POST['formaPagamento'] as $keyFPV => $valueFPV)
        {
            $formaPagamentoV = $valueFPV;
        }

        if ($_POST['descricao'] == "")
        {
            echo "/Preencha o campo descrição!";
            exit;
        }

        if ($_POST['qtParcela'] == -1)
        {
            echo "/Selecione a quantidade de parcela(s)!";
            exit;
        }

        if ($formaPagamentoV == 0)
        {
            echo "/Selecione a forma de pagamento!";
            exit;
        }
        else
        {
            if ($_POST['qtParcela'] == 0)
            {
                $qtParcela = 1;
            }
            else
            {
                $qtParcela = $_POST['qtParcela'];
            }

            $db = new planoPagamentoModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "data_alt" => "",
                "codigo_entidade" => $this->IdEntidade(),
                "tipo_entidade" => $this->TipoEntidade(),
                "descricao" => ($_POST['descricao']),
                "entrada" => ($_POST['entrada']),
                "qt_parcela" => $qtParcela,
                "estado" => "",
                "status" => 1
            ));

            $codigoPlanoPagamento = $db->consultaPlanoPagamento(null, array('codigo' => ''), null, null, null, null, 'codigo DESC', 1);

            if ($_POST['qtParcela'] == 0)
            {
                $diaVencimento = 0;
            }
            else
            {
                $diaVencimento = 30;
            }

            if ($_POST['entrada'] == 1)
            {
                $entrada = 1;
            }

            $dias = 0;
            foreach ($_POST['nParcela'] as $keyPacela => $valueParcela)
            {
                if ($_POST['qtParcela'] == 0)
                {
                    $numeroParcela = 1;
                }
                else
                {
                    $numeroParcela = $valueParcela;
                }

                foreach ($_POST['formaPagamento'] as $keyFP => $valueFP)
                {
                    $formaPagamento = $valueFP;
                }

                if ($entrada == 1)
                {
                    $dias = $dias + 0;
                    $formaPagamento = 1;
                }
                else
                {
                    $dias = $dias + $diaVencimento;
                }

                $entrada = 0;

                $db = new planoPagamentoDetalheModel();
                $db->insert(null, array(
                    "data_cad" => $this->DataHora(),
                    "data_alt" => "",
                    "numero_parcela" => $numeroParcela,
                    "codigo_plano_pagamento" => $codigoPlanoPagamento[0]['codigo'],
                    "codigo_forma_pagamento" => $formaPagamento,
                    "dias" => $dias,
                    "status" => 1
                ));
            }
        }

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO PLANO DE PAGAMENTO: ' . $_POST['descricao']);

        echo "!1/Cadastro efetuado com sucesso!";
    }

    public function editar()
    {
        $this->VerificaAcao(1);

        $planoPagamento = new planoPagamentoModel();
        $listaPlanoPagamento = $planoPagamento->consultaPlanoPagamento(null, null, null, null, 'planoPagamento.codigo =' . $this->GetParam('cod'), null, null, null);
        $dados['listaPlanoPagamento'] = $listaPlanoPagamento;

        $planoPagamentoDetalhe = new planoPagamentoDetalheModel();
        $listaPlanoPagamentoDetalhe = $planoPagamentoDetalhe->consultaPlanoPagamentoDetalhe(null, null, null, null, 'planoPagamentoDetalhe.codigo_plano_pagamento =' . $this->GetParam('cod'), null, null, null);
        $dados['listaPlanoPagamentoDetalhe'] = $listaPlanoPagamentoDetalhe;

        $this->view('planoPagamentoAlt', $dados);
    }

    public function alterar()
    {
        $this->VerificaAcao(3);

        if (isset($_POST['formaPagamento']))
        {
            foreach ($_POST['formaPagamento'] as $keyFPV => $valueFPV)
            {
                $formaPagamentoV = $valueFPV;
            }

            if ($formaPagamentoV == 0)
            {
                echo "/Selecione a forma de pagamento!";
                exit;
            }
        }

        if ($_POST['descricao'] == "")
        {
            echo "/Preencha o campo descrição!";
            exit;
        }
        else
        {
            if ($_POST['qtParcela'] == 0)
            {
                $qtParcela = 1;
            }
            else
            {
                $qtParcela = $_POST['qtParcela'];
            }

            $db = new planoPagamentoModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "descricao" => strip_tags($_POST['descricao']),
                    "entrada" => ($_POST['entrada']),
                    "qt_parcela" => $qtParcela,
                ),
                "codigo=" . $this->getParam('cod')
            );

            if (isset($_POST['nParcela']))
            {
                $db = new planoPagamentoDetalheModel();
                $db->delete("codigo_plano_pagamento =" . $this->getParam('cod'));


                if ($_POST['qtParcela'] == 0)
                {
                    $diaVencimento = 0;
                }
                else
                {
                    $diaVencimento = 30;
                }

                if ($_POST['entrada'] == 1)
                {
                    $entrada = 1;
                }

                $dias = 0;
                foreach ($_POST['nParcela'] as $keyPacela => $valueParcela)
                {
                    if ($_POST['qtParcela'] == 0)
                    {
                        $numeroParcela = 1;
                    }
                    else
                    {
                        $numeroParcela = $valueParcela;
                    }

                    foreach ($_POST['formaPagamento'] as $keyFP => $valueFP)
                    {
                        $formaPagamento = $valueFP;
                    }

                    if ($entrada == 1)
                    {
                        $dias = $dias + 0;
                        $formaPagamento = 1;
                    }
                    else
                    {
                        $dias = $dias + $diaVencimento;
                        $formaPagamento = $_POST['formaPagamento'][$keyPacela];
                    }

                    $entrada = 0;

                    $db = new planoPagamentoDetalheModel();
                    $db->insert(null, array(
                        "data_cad" => $this->DataHora(),
                        "data_alt" => "",
                        "numero_parcela" => $numeroParcela,
                        "codigo_plano_pagamento" => $this->getParam('cod'),
                        "codigo_forma_pagamento" => $formaPagamento,
                        "dias" => $dias,
                        "status" => 1
                    ));
                }
            }

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O PLANO DE PAGAMENTO CÓDIGO: ' . $this->getParam('cod'));

            echo "!2/Alteração efetuada com sucesso!";
        }
    }

    public function atualizaStatus()
    {
        $this->VerificaAcao(3);

        $db = new planoPagamentoModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status" => $this->getParam('status')
            ),
            "codigo=" . $this->getParam('cod')
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU O STATUS DO PLANO DE PAGAMENTO: ' . $this->getParam('cod'));

        echo "!2/Alteração efetuada com sucesso!";
    }
}
