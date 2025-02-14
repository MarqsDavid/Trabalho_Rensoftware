<?php

class lancamentoChequeCliente extends Controller
{

    public function index_Action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $cheque = new lancamentoChequeClienteGestor();
        $dataVencimentoMinimo = $cheque->vencimentoMinimoCheque()[0];
        $vencimentoMinimo = ($dataVencimentoMinimo['vencimento']) ? $dataVencimentoMinimo['vencimento'] : date('Y-m-d');

        $dataInicial = ($filtro['dataInicial']) ? conversaoHelper::convDataAmericano($filtro['dataInicial']) : $vencimentoMinimo;
        $dataFinal = ($filtro['dataFinal']) ? conversaoHelper::convDataAmericano($filtro['dataFinal']) : date('Y-m-d');
        $dataAtual = date('Y-m-d');

        $where = "lancamentoChequeCliente.codigo > 0";

        $tabela = "lancamentoChequeCliente";

        if ($filtro['situacao'] == '1' || !isset($filtro['situacao']) || $filtro['situacao'] == '')
        {

            $where .= " and (date(lancamentoChequeCliente.pagamento) is null or lancamentoChequeCliente.pagamento = '0000-00-00 00:00:00' ) and date(lancamentoChequeCliente.vencimento) between '{$dataInicial}' and '{$dataFinal}'";
        }
        if ($filtro['situacao'] == '2')
        {

            $where .= " and date(lancamentoChequeCliente.vencimento) = '{$dataAtual}' and (lancamentoChequeCliente.pagamento is null or lancamentoChequeCliente.pagamento = '0000-00-00 00:00:00')";
        }
        if ($filtro['situacao'] == '3')
        {

            $where .= " and date(lancamentoChequeCliente.vencimento) < '{$dataAtual}' and (lancamentoChequeCliente.pagamento is null or lancamentoChequeCliente.pagamento = '0000-00-00 00:00:00')";
        }
        if ($filtro['situacao'] == '4')
        {

            $where .= " and date(lancamentoChequeCliente.pagamento) is not null and date(lancamentoChequeCliente.pagamento) between '{$dataInicial}' and '{$dataFinal}'";
            $tabela = "baixaCheque";
        }
        if ($filtro['situacao'] == '5')
        {

            $where .= " and date(lancamentoChequeCliente.pagamento) = '{$dataAtual}'";
            $tabela = "baixaCheque";
        }

        if ($filtro['nome'] != '')
        {

            $filtroNome = trim($filtro['nome']);
            $conversao = new conversaoHelper();

            if ($conversao->isInt($filtroNome))
            {
                $where .= " and (lancamentoChequeCliente.codigo = {$filtroNome} or lancamentoChequeCliente.cheque = {$filtroNome}) ";
            }
            else
            {
                $where .= " and cli.nome like '%{$filtroNome}%'";
            }
        }


        $dados['vencimento'] = $this->converteData->ConvDate($dataInicial);

        $dados['cheque'] = $cheque->getChequeAll($where, 25);

        $this->view('Gestor/lancamentoCheque/index', $dados);
    }

    public function novo()
    {
        $this->view('Gestor/lancamentoCheque/novo');
    }

    public function cadastrar()
    {
        $conversor = new conversaoHelper();
        $session = new GestorSession();

        if (empty($_POST['emissao']))
        {
            echo $session->toastErro('Atenção', "Campo Emissão vazio", 8000)->camposErros(['emissao',])->toastShow();
            exit;
        }
        if (empty($_POST['vencimento']))
        {
            echo $session->toastErro('Atenção', "Campo Vencimento vazio", 8000)->camposErros(['vencimento',])->toastShow();
            exit;
        }
        if (empty($_POST['valor']))
        {
            echo $session->toastErro('Atenção', "Campo Valor vazio", 8000)->camposErros(['valor',])->toastShow();
            exit;
        }
        if (empty($_POST['codigo_status_cheque']))
        {
            echo $session->toastErro('Atenção', "Campo Status Cheque vazio", 8000)->camposErros(['codigo_status_cheque',])->toastShow();
            exit;
        }
        if (empty($_POST['cheque']))
        {
            echo $session->toastErro('Atenção', "Campo Cheque vazio", 8000)->camposErros(['cheque',])->toastShow();
            exit;
        }
        if (empty($_POST['agencia']))
        {
            echo $session->toastErro('Atenção', "Campo Agência vazio", 8000)->camposErros(['agencia',])->toastShow();
            exit;
        }
        if (empty($_POST['banco']))
        {
            echo $session->toastErro('Atenção', "Campo Banco vazio", 8000)->camposErros(['banco',])->toastShow();
            exit;
        }
        if (empty($_POST['numero_conta']))
        {
            echo $session->toastErro('Atenção', "Número Conta vazio", 8000)->camposErros(['numero_conta',])->toastShow();
            exit;
        }
        if (empty($_POST['codigo_cidade']))
        {
            echo $session->toastErro('Atenção', "Campo Cidade vazio", 8000)->camposErros(['codigo_cidade',])->toastShow();
            exit;
        }
        if (empty($_POST['codigo_cliente']))
        {
            echo $session->toastErro('Atenção', "Campo Cidade vazio", 8000)->camposErros(['nome_cliente',])->toastShow();
            exit;
        }

        if (!empty($_POST['cnpj_cpf']))
        {

            $validaCpfCnpj = new validaCnpjCpfHelper($_POST['cnpj_cpf']);
            if ($validaCpfCnpj->valida() != true)
            {
                echo $session->toastErro('Atenção', "CPF/CNPJ inválido", 8000)->camposErros(['cnpj_cpf',])->toastShow();
                exit;
            }
        }

        $codigoFormaPag = 2;
        $resultadoFormaPagamento = $this->selecionaFormaPagamento($codigoFormaPag);
        if ($resultadoFormaPagamento == false)
        {
            echo $session->toastErro('Atenção', "Não existe a forma de pagamento cheque", 8000)->toastShow();
            exit;
        }

        $cheque = new lancamentoChequeClienteGestor();

        try
        {

            $dadosArr = [
                "emissao" => conversaoHelper::convDataAmericano($_POST['emissao']),
                "vencimento" => conversaoHelper::convDataAmericano($_POST['vencimento']),
                "valor" => (float)$conversor->Moeda($_POST['valor']),
                "codigo_status_cheque" => $_POST['codigo_status_cheque'],
                "cheque" => str_ireplace(' ', '', $_POST['cheque']),
                "agencia" => $_POST['agencia'],
                "banco" => $_POST['banco'],
                "numero_conta" => $_POST['numero_conta'],
                "codigo_cidade" => $_POST['codigo_cidade'],
                "codigo_cliente" => $_POST['codigo_cliente'],
                "emitente" => $_POST['emitente'],
                "cnpj_cpf" => $_POST['cnpj_cpf'],
                "tipo_pagamento" => $codigoFormaPag,
                "observacao" => $_POST['observacao'],
            ];

            $cheque->insert(null, $dadosArr);

            $url = $this->getEstadoUrl('/lancamentoChequeCliente/index_action');
            echo $session->toastSucesso('Atenção', "Registro cadastrado com sucesso")->redirect($url)->toastShow();

        }
        catch (\Exception $e)
        {

            $cheque->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $session->toastErro('Erro', $cheque->retornoCodigoErroBanco, 8000)->toastShow();
        }
    }

    private function selecionaFormaPagamento($codigo)
    {
        $formaPagamentos = new formasPagamentoGestorModel();
        $where = "codigo = {$codigo} and status = 1";

        $listar = $formaPagamentos->getFormasPagamentoEditar(null, null, null, null, $where);
        if (count($listar) < 1)
        {

            return false;
        }

        return true;
    }


    public function getStatusCheque()
    {
        $status = new Model();
        $resultado = $status->read(null, ['codigo' => '', 'descricao nome' => '', 'local_lancamento' => ''], "statusCheque");
        echo json_encode($resultado);
    }

    public function getStatusChequeLocalLancamento()
    {
        try
        {

            $status = new Model();
            $codigo = $this->GetParam('codigo');
            $where = "codigo = {$codigo}";
            $resultado = $status->read(null, ['codigo' => '', 'descricao nome' => '', 'local_lancamento' => ''], "statusCheque", null, $where)[0];
            echo json_encode($resultado);

        }
        catch (Exception $e)
        {

            echo json_encode([]);
        }
    }

    public function getbancos()
    {
        $status = new Model();
        $resultado = $status->read(null, ['codigo' => '', 'nome' => ''], "banco");
        echo json_encode($resultado);
    }

    public function editar()
    {
        $cheque = new lancamentoChequeClienteGestor();
        $codigo = $this->GetParam('codigo');

        $where = "lancamentoChequeCliente.codigo = {$codigo}";
        $dados['resultado'] = $cheque->getCheque($where)[0];

        $this->view('Gestor/lancamentoCheque/editar', $dados);
    }

    public function update()
    {
        $conversor = new conversaoHelper();
        $session = new GestorSession();

        $codigo = $this->GetParam('codigo');

        $resultadoBuscaCheque = $this->getCheque($codigo);

        if (strtotime($resultadoBuscaCheque['pagamento']) > 0)
        {
            echo $session->toastErro('Atenção', "Não é possível editar este lançamento, pois ele já foi baixado", 8000)->toastShow();
            exit;
        }

        if (empty($_POST['emissao']))
        {
            echo $session->toastErro('Atenção', "Campo Emissão vazio", 8000)->camposErros(['emissao',])->toastShow();
            exit;
        }
        if (empty($_POST['vencimento']))
        {
            echo $session->toastErro('Atenção', "Campo Vencimento vazio", 8000)->camposErros(['vencimento',])->toastShow();
            exit;
        }
        if (empty($_POST['valor']))
        {
            echo $session->toastErro('Atenção', "Campo Valor vazio", 8000)->camposErros(['valor',])->toastShow();
            exit;
        }
        if (empty($_POST['cheque']))
        {
            echo $session->toastErro('Atenção', "Campo Cheque vazio", 8000)->camposErros(['cheque',])->toastShow();
            exit;
        }
        if (empty($_POST['agencia']))
        {
            echo $session->toastErro('Atenção', "Campo Agência vazio", 8000)->camposErros(['agencia',])->toastShow();
            exit;
        }
        if (empty($_POST['banco']))
        {
            echo $session->toastErro('Atenção', "Campo Banco vazio", 8000)->camposErros(['banco',])->toastShow();
            exit;
        }
        if (empty($_POST['numero_conta']))
        {
            echo $session->toastErro('Atenção', "Número Conta vazio", 8000)->camposErros(['numero_conta',])->toastShow();
            exit;
        }
        if (empty($_POST['codigo_cidade']))
        {
            echo $session->toastErro('Atenção', "Campo Cidade vazio", 8000)->camposErros(['codigo_cidade',])->toastShow();
            exit;
        }
        if (empty($_POST['codigo_cliente']))
        {
            echo $session->toastErro('Atenção', "Campo Cidade vazio", 8000)->camposErros(['nome_cliente',])->toastShow();
            exit;
        }

        if (!empty($_POST['cnpj_cpf']))
        {

            $validaCpfCnpj = new validaCnpjCpfHelper($_POST['cnpj_cpf']);
            if ($validaCpfCnpj->valida() != true)
            {
                echo $session->toastErro('Atenção', "CPF/CNPJ inválido", 8000)->camposErros(['cnpj_cpf',])->toastShow();
                exit;
            }
        }

        $codigoFormaPag = 2;
        $resultadoFormaPagamento = $this->selecionaFormaPagamento($codigoFormaPag);
        if ($resultadoFormaPagamento == false)
        {
            echo $session->toastErro('Atenção', "Não existe a forma de pagamento cheque configurada", 8000)->toastShow();
            exit;
        }

        $cheque = new lancamentoChequeClienteGestor();

        try
        {

            $valorInsert = (float)$conversor->Moeda($_POST['valor']);

            $valorCompara = $resultadoBuscaCheque['valor'];
            if ($valorCompara != $valorInsert)
            {
                $arrDados = [
                    'codigo_lancamento' => $resultadoBuscaCheque['codigo'],
                    'usuario' => $_SESSION['dataEntidade'][0]['nome'],
                    'header' => 'Alteração de valor:',
                    'descricao' => "De R$ {$valorCompara} Para R$ {$valorInsert}",
                    'data_lancamento' => date('Y-m-d H:i:s'),
                ];
                $this->inserirHistoricoLancamentoCheque($arrDados);
            }

            $dadosArr = [
                "emissao" => conversaoHelper::convDataAmericano($_POST['emissao']),
                "vencimento" => conversaoHelper::convDataAmericano($_POST['vencimento']),
                "valor" => $valorInsert,
                "cheque" => str_ireplace(' ', '', $_POST['cheque']),
                "agencia" => $_POST['agencia'],
                "banco" => $_POST['banco'],
                "numero_conta" => $_POST['numero_conta'],
                "codigo_cidade" => $_POST['codigo_cidade'],
                "codigo_cliente" => $_POST['codigo_cliente'],
                "emitente" => $_POST['emitente'],
                "cnpj_cpf" => $_POST['cnpj_cpf'],
                "tipo_pagamento" => $codigoFormaPag,
                "observacao" => $_POST['observacao'],
            ];

            $cheque->update(null, $dadosArr, "codigo = {$codigo}");

            $url = $this->getEstadoUrl('/lancamentoChequeCliente/index_action');
            echo $session->toastSucesso('Atenção', "Registro editado com sucesso")->redirect($url)->toastShow();

        }
        catch (\Exception $e)
        {

            $cheque->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $session->toastErro('Erro', $cheque->retornoCodigoErroBanco, 8000)->toastShow();
        }
    }

    public function localLancamentoBanco()
    {
        $contaBancaria = new contaBancariaModel();
        $listarContas = $contaBancaria->selecinaContaBancaria(null, ["codigo" => "", "CONCAT('Ag: ',agencia,' - Conta: ',conta) as nome" => ""]);
        echo json_encode($listarContas);
    }

    public function localLancamentoCaixa()
    {
        $caixa = new caixaModel();
        $wherePadraoCaixaAberto = "date(ac.dataAbertura) = '" . date('Y-m-d') . "' and date(dataFechamento) is NULL";
        $caixaAbertoListar = $caixa->verificaCaixaAberto(null, ["c. codigo codigo_caixa" => "", "c.nome nome" => "", "ac.codigo codigo" => ""], "aberturaCaixa ac", null, $wherePadraoCaixaAberto);
        echo json_encode($caixaAbertoListar);
    }

    public function baixaCheque()
    {
        $session = new GestorSession();
        $codigo = $this->getParam('codigo');
        $url = $this->getEstadoUrl('/lancamentoChequeCliente/index_action');

        try
        {

            if ($_POST['tipo_lancamento'] == 0)
            {

                if ($_POST['listar_banco_aberto'] == '')
                {
                    echo $session->toastErro('Erro', "Não há banco selecionado", 8000)->toastShow();
                    exit;
                }

            }
            else if ($_POST['tipo_lancamento'] == 1)
            {

                if ($_POST['listar_caixa_aberto'] == '')
                {
                    echo $session->toastErro('Erro', "Não há caixa selecionado", 8000)->toastShow();
                    exit;
                }

            }
            else
            {
                echo $session->toastErro('Erro', "Operação inválida", 8000)->toastShow();
                exit;
            }

            $codigoFormaPag = 2;
            $resultadoFormaPagamento = $this->selecionaFormaPagamento($codigoFormaPag);
            if ($resultadoFormaPagamento == false)
            {
                echo $session->toastErro('Atenção', "Não existe a forma de pagamento cheque configurada", 8000)->toastShow();
                exit;
            }

            if (empty($_POST['codigo_status_cheque']))
            {
                echo $session->toastErro('Atenção', "Campo Status Cheque vazio", 8000)->toastShow();
                exit;
            }

            // // çançamento de hidtórico caso ocorra diferença entre codigo de status
            // /////////////////////////////////////////////////////////////////////////////////////////////////
            $resultadoBuscaCheque = $this->getCheque($codigo);
            $status1 = $this->selecionaStatusCheque($resultadoBuscaCheque['codigo_status_cheque']);
            if ($_POST['codigo_status_cheque'] != $resultadoBuscaCheque['codigo_status_cheque'])
            {

                $status2 = $this->selecionaStatusCheque($_POST['codigo_status_cheque']);

                $arrDadosHitorico = [
                    'codigo_lancamento' => $resultadoBuscaCheque['codigo'],
                    'usuario' => $_SESSION['dataEntidade'][0]['nome'],
                    'header' => 'Alteração de Status:',
                    'descricao' => "De: {$status1['descricao']} Para: {$status2['descricao']}",
                    'data_lancamento' => date('Y-m-d H:i:s'),
                ];
                $this->inserirHistoricoLancamentoCheque($arrDadosHitorico);
            }

            // Dados do Cheque
            ///////////////////////////////////////////////////////////////////////////////////////////////////
            $arrDadosCheque = [
                "codigo_status_cheque" => $_POST['codigo_status_cheque'],
                "pagamento" => date('Y-m-d H:i:s'),
            ];
            ///////////////////////////////////////////////////////////////////////////////////////////////////

            // Dados Baixa Cheque
            ///////////////////////////////////////////////////////////////////////////////////////////////////
            $codigoMaxBaixaCheque = ($this->codigoMax('baixaCheque') + 1);
            $arrDadosBaixa = [
                "codigo" => $codigoMaxBaixaCheque,
                "data" => date('Y-m-d H:i:s'),
                "valor" => $resultadoBuscaCheque['valor'],
                "codigo_cheque" => $resultadoBuscaCheque['codigo'],
                "codigo_formaPagamento" => $resultadoBuscaCheque['tipo_pagamento'],
                "funcionario" => $_SESSION['dataEntidade'][0]['nome'],
            ];

            ///////////////////////////////////////////////////////////////////////////////////////////////////

            // Estorno Cheque
            ///////////////////////////////////////////////////////////////////////////////////////////////////
            $arrDadosEstorno = [
                "codigo_lancamento_cheque" => $resultadoBuscaCheque['codigo'],
                "codigo_baixa_cheque" => $codigoMaxBaixaCheque,
                "emissao" => $resultadoBuscaCheque['emissao'],
                "vencimento" => $resultadoBuscaCheque['vencimento'],
                "pagamento" => $resultadoBuscaCheque['pagamento'],
                "valor" => $resultadoBuscaCheque['valor'],
                "codigo_status_cheque" => $resultadoBuscaCheque['codigo_status_cheque'],
                "cheque" => $resultadoBuscaCheque['cheque'],
                "agencia" => $resultadoBuscaCheque['agencia'],
                "banco" => $resultadoBuscaCheque['banco'],
                "numero_conta" => $resultadoBuscaCheque['numero_conta'],
                "codigo_cidade" => $resultadoBuscaCheque['codigo_cidade'],
                "codigo_cliente" => $resultadoBuscaCheque['codigo_cliente'],
                "emitente" => $resultadoBuscaCheque['emitente'],
                "cnpj_cpf" => $resultadoBuscaCheque['cnpj_cpf'],
                "observacao" => $resultadoBuscaCheque['observacao'],
                "tipo_pagamento" => $resultadoBuscaCheque['tipo_pagamento'],
            ];
            ///////////////////////////////////////////////////////////////////////////////////////////////////

            // Dados Lançamento Caixa
            ///////////////////////////////////////////////////////////////////////////////////////////////////

            $codigoMaxLancamentoCaixa = ($this->codigoMax('lancamentoCaixa') + 1);
            $arrayDadoLancamentoCaixa = [
                "codigo" => $codigoMaxLancamentoCaixa,
                "codigo_depesaReceita" => $status1['contaDespesaReceita'],
                "codigo_formaPagamento" => $resultadoBuscaCheque['tipo_pagamento'],
                "data_cad" => date('Y-m-d'),
                "valor" => $resultadoBuscaCheque['valor'],
                "historico" => "Lançamento Cheque",
                "codigo_documentoOrigem" => $codigoMaxBaixaCheque,
                "origem" => 3,
            ];
            if ($_POST['tipo_lancamento'] == '1')
            {
                $arrayDadoLancamentoCaixa['codigo_aberturaCaixa'] = $_POST['listar_caixa_aberto'];

                $resultadoCaixa = $this->selecionarCaixaAberto($_POST['listar_caixa_aberto']);

                if (count($resultadoCaixa) > 0)
                {
                    $arrayDadoLancamentoCaixa['codigo_caixa'] = $resultadoCaixa[0]['codigo_caixa'];
                }
                else
                {
                    echo $session->toastErro('Atenção', "Caixa inválido")->toastShow();
                    exit;
                }
            }
            ///////////////////////////////////////////////////////////////////////////////////////////////////

            // Dados Lançamento Banco
            ///////////////////////////////////////////////////////////////////////////////////////////////////
            $codigoMaxLancamentoBanco = ($this->codigoMax('lancamentoBanco') + 1);
            $arrayDadoLancamentoBanco = [
                "codigo" => $codigoMaxLancamentoBanco,
                "emissao" => date('Y-m-d'),
                "numeroDocumento" => 0,
                "observacao" => "Lançamento Cheque",
                "tipoLancamento" => "C",
                "valor" => $resultadoBuscaCheque['valor'],
                "codigo_contaBancaria" => $_POST['listar_banco_aberto'],
                "codigo_despesaReceita" => $status1['contaDespesaReceita'],
                "codigo_formaPagamento" => $resultadoBuscaCheque['tipo_pagamento'],
                "digitacao" => date('Y-m-d'),
                "baixa" => date('Y-m-d'),
                "processado" => 0,
                "origem" => 3,
                "codigo_documentoOrigem" => $codigoMaxBaixaCheque,
                "vencimento" => $resultadoBuscaCheque['vencimento'],
            ];
            $arrayDadoDetalhesLancamentoBanco = [
                "codigo_lancamentoBancario" => $codigoMaxLancamentoBanco,
                "codigo_utilizantePessoa" => $resultadoBuscaCheque['codigo_cliente'],
                "tipoUtilizante" => 1,
                "valor" => $resultadoBuscaCheque['valor'],
            ];

            if ($_POST['tipo_lancamento'] == 0)
            {
                $arrDadosBaixa['codigo_lancamentoBanco'] = $codigoMaxLancamentoBanco;
            }
            else if ($_POST['tipo_lancamento'] == 1)
            {
                $arrDadosBaixa['codigo_lancamentoCaixa'] = $codigoMaxLancamentoCaixa;
            }
            else
            {
                echo $session->toastAlerta('Atenção', "Não existe um local de lancamento pre-definido no status do cheque selecionado")->redirect($url)->toastShow();
            }

            $model = new Model();

            $model->Db->beginTransaction();

            $model->update('lancamentoChequeCliente', $arrDadosCheque, "codigo = {$codigo}");
            $model->insert('baixaCheque', $arrDadosBaixa);
            $model->insert('estornoChequeCliente', $arrDadosEstorno);

            if ($_POST['tipo_lancamento'] == 0)
            {
                $model->insert("lancamentoBanco", $arrayDadoLancamentoBanco);
                $model->insert("detalhesLancamentoBanco", $arrayDadoDetalhesLancamentoBanco);
            }

            if ($_POST['tipo_lancamento'] == 1)
            {
                $model->insert("lancamentoCaixa", $arrayDadoLancamentoCaixa);
            }

            $model->Db->commit();

            echo $session->toastSucesso('Atenção', "Pagamento realizado com sucesso")->redirect($url)->toastShow();

        }
        catch (\Exception $e)
        {
            $model->Db->rollBack();
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $session->toastErro('Erro', $model->retornoCodigoErroBanco, 8000)->toastShow();
        }
    }

    private function selecionarCaixaAberto($codigo)
    {
        $caixa = new caixaModel();
        $wherePadraoCaixaAberto = "date(ac.dataAbertura) = '" . date('Y-m-d') . "' and date(dataFechamento) is NULL and ac.codigo = {$codigo}";
        $caixaAbertoListar = $caixa->verificaCaixaAberto(null, ["c. codigo codigo_caixa" => "", "c.nome nome" => "",], "aberturaCaixa ac", null, $wherePadraoCaixaAberto);
        return $caixaAbertoListar;
    }

    public function estornoLancamentoCheque()
    {
        $session = new GestorSession();
        $url = $this->getEstadoUrl('/lancamentoChequeCliente/index_action');

        $codigo = $this->GetParam('codigo');

        try
        {

            $model = new Model();
            $whereBaixa = "codigo_cheque = {$codigo}";
            $resultadoBaixa = $model->read(null, null, 'baixaCheque', null, $whereBaixa, null, null, 1)[0];

            $model = new Model();
            $whereEstorno = "codigo_lancamento_cheque = {$codigo}";
            $resultadoEstorno = $model->read(null, null, 'estornoChequeCliente', null, $whereEstorno, null, null, 1)[0];

            if (count($resultadoBaixa) < 1 || count($resultadoEstorno) < 1)
            {
                echo $session->toastAlerta('Atenção', "Dados insuficiente para realizar essa operação")->redirect($url)->toastShow();
            }

            $lancamentoCheque = [
                "emissao" => $resultadoEstorno['emissao'],
                "vencimento" => $resultadoEstorno['vencimento'],
                "valor" => $resultadoEstorno['valor'],
                "codigo_status_cheque" => $resultadoEstorno['codigo_status_cheque'],
                "cheque" => $resultadoEstorno['cheque'],
                "agencia" => $resultadoEstorno['agencia'],
                "banco" => $resultadoEstorno['banco'],
                "numero_conta" => $resultadoEstorno['numero_conta'],
                "codigo_cidade" => $resultadoEstorno['codigo_cidade'],
                "codigo_cliente" => $resultadoEstorno['codigo_cliente'],
                "emitente" => $resultadoEstorno['emitente'],
                "cnpj_cpf" => $resultadoEstorno['cnpj_cpf'],
                "observacao" => $resultadoEstorno['observacao'],
                "tipo_pagamento" => $resultadoEstorno['tipo_pagamento'],
                "pagamento" => $resultadoEstorno['pagamento'],
            ];

            $model = new Model();
            $model->Db->beginTransaction();

            $model->update("lancamentoChequeCliente", $lancamentoCheque, "codigo = {$codigo};select dataPagamentoNullCheque( {$codigo} )");

            $model->_tabela = "estornoChequeCliente";
            $model->delete("codigo = " . $resultadoEstorno['codigo']);

            if ($resultadoBaixa['codigo_lancamentoCaixa'] != '')
            {
                $model->_tabela = "lancamentoCaixa";
                $model->delete("codigo = " . $resultadoBaixa['codigo_lancamentoCaixa']);
            }

            if ($resultadoBaixa['codigo_lancamentoBanco'] != '')
            {
                $lancamentoBanco = new lancamentoBancoGestorModel();
                $resultadoDeletar = $lancamentoBanco->editar(null, null, null, null, "codigo = " . $resultadoBaixa['codigo_lancamentoBanco'], null, 'codigo desc', 1)[0];

                if (count($resultadoDeletar) > 0)
                {
                    $model->_tabela = "detalhesLancamentoBanco";
                    $model->delete("codigo_lancamentoBancario = " . $resultadoDeletar['codigo']);
                }

                $model->_tabela = "lancamentoBanco";
                $model->delete("codigo = " . $resultadoBaixa['codigo_lancamentoBanco']);
            }

            $model->_tabela = "baixaCheque";
            $model->delete("codigo = " . $resultadoBaixa['codigo']);

            $model->Db->commit();

            $dataEstorno = date('d/m/Y H:i:s');
            $valorTitulo = number_format($resultadoEstorno['valor'], 2, ',', '.');
            $arrDadosHitorico = [
                'codigo_lancamento' => $codigo,
                'usuario' => $_SESSION['dataEntidade'][0]['nome'],
                'header' => 'Estorno de lançamento:',
                'descricao' => "Estorno de Cheque realizado no valor de R$ {$valorTitulo}",
                'data_lancamento' => date('Y-m-d H:i:s'),
            ];
            $this->inserirHistoricoLancamentoCheque($arrDadosHitorico);

            echo $session->toastSucesso('Atenção', "Estorno realizado com sucesso")->redirect($url)->toastShow();

        }
        catch (\Exception $e)
        {

            $model->Db->rollBack();
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $session->toastErro('Erro', $model->retornoCodigoErroBanco, 8000)->toastShow();
        }
    }

    public function totalizadoresCheque()
    {
        $cheque = new lancamentoChequeClienteGestor();

        try
        {

            $dateInit = conversaoHelper::convDataAmericano($_POST['codigoParametro']['dataInicial']);
            $dateFini = conversaoHelper::convDataAmericano($_POST['codigoParametro']['dataFinal']);

            $resultado = $cheque->totalizadores($dateInit, $dateFini)[0];

            echo json_encode($resultado);

        }
        catch (\Exception $e)
        {

            return [];
        }
    }

    public function listaHistoricoObsCliente()
    {
        try
        {

            $codigo = $this->GetParam('codigo');

            $model = new Model();
            $where = "codigo_lancamento = {$codigo}";
            $resultado = $model->read(null, [
                "codigo" => "",
                "codigo_lancamento" => "",
                "header" => "",
                "descricao" => "",
                "usuario" => "",
                "DATE_FORMAT(data_lancamento, '%d/%m/%Y %h:%i') as data_lancamento" => "",
            ], "historicoLancamentoChequeCliente", null, $where);

            echo json_encode($resultado);

        }
        catch (Exception $e)
        {

            echo json_encode([]);
        }
    }

    private function getCheque($codigo)
    {
        $cheque = new lancamentoChequeClienteGestor();

        try
        {

            $where = "lancamentoChequeCliente.codigo = {$codigo}";

            return $cheque->getCheque($where)[0];

        }
        catch (Exception $e)
        {

            return [];
        }
    }

    public function mudarStatus()
    {
        $session = new GestorSession();
        $codigo = $this->GetParam('codigo');

        if (empty($_POST['codigo_status_cheque']))
        {
            echo $session->toastErro('Atenção', "Por favor selecione um Status", 8000)->camposErros(['codigo_status_cheque',])->toastShow();
            exit;
        }

        try
        {
            $cheque = new lancamentoChequeClienteGestor();

            // çançamento de hidtórico caso ocorra diferença entre codigo de status
            /////////////////////////////////////////////////////////////////////////////////////////////////
            $resultadoBuscaCheque = $this->getCheque($codigo);

            $status1 = $this->selecionaStatusCheque($resultadoBuscaCheque['codigo_status_cheque']);
            $status2 = $this->selecionaStatusCheque($_POST['codigo_status_cheque']);

            $arrDados = [
                'codigo_lancamento' => $resultadoBuscaCheque['codigo'],
                'usuario' => $_SESSION['dataEntidade'][0]['nome'],
                'header' => 'Alteração de Status:',
                'descricao' => "De: {$status1['descricao']} Para: {$status2['descricao']}",
                'data_lancamento' => date('Y-m-d H:i:s'),
            ];
            $this->inserirHistoricoLancamentoCheque($arrDados);

            /////////////////////////////////////////////////////////////////////////////////////////////////

            $cheque->update(null, ["codigo_status_cheque" => $_POST['codigo_status_cheque']], "codigo = {$codigo}");

            $url = $this->getEstadoUrl('/lancamentoChequeCliente/index_action');
            echo $session->toastSucesso('Sucesso', "Status alterado com sucesso")->redirect($url)->toastShow();

        }
        catch (\Exception $e)
        {
            $cheque->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $session->toastErro('Erro', $cheque->retornoCodigoErroBanco, 8000)->toastShow();
        }
    }

    private function inserirHistoricoLancamentoCheque($arrDados)
    {
        try
        {

            $model = new Model();
            $model->insert("historicoLancamentoChequeCliente", $arrDados);

        }
        catch (Exception $e)
        {

        }
    }

    private function selecionaStatusCheque($codigo)
    {
        try
        {

            $model = new Model();
            $where = "codigo = {$codigo}";
            $resultado = $model->read(null, null, "statusCheque", null, $where)[0];

            return $resultado;

        }
        catch (Exception $e)
        {

            return null;
        }
    }

    public function relatorios()
    {
        $this->view('Gestor/lancamentoCheque/relatorios/relatorios');
    }

    public function relatorioPorStatus()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "lancamentoChequeCliente.codigo > 0";
        $tipoData = 'emissao';

        if ($filtro['data'] != '')
        {
            $tipoData = $filtro['data'];
        }

        if ($filtro['tipo'] != '')
        {

            if ($filtro['tipo'] == 'recebido')
            {
                $where .= " and lancamentoChequeCliente.pagamento is not null";
            }

            if ($filtro['tipo'] == 'naoRecebido')
            {
                $where .= " and lancamentoChequeCliente.pagamento is null";
            }
        }

        if ($filtro['status'] != '')
        {
            $where .= " and lancamentoChequeCliente.codigo_status_cheque = {$filtro['status']}";
        }

        if ($filtro['dataInicial'] != '' && $filtro['dataFinal'] != '')
        {
            $dataInicial = conversaoHelper::convDataAmericano($filtro['dataInicial']);
            $dataFinal = conversaoHelper::convDataAmericano($filtro['dataFinal']);
            $where .= " and date(lancamentoChequeCliente.{$tipoData}) between '{$dataInicial}' and '{$dataFinal}'";
        }

        $cheque = new lancamentoChequeClienteGestor();
        $dados['resultado'] = $cheque->getChequeRelatorio($where);

        $this->view('Gestor/lancamentoCheque/relatorios/FiltrarPorStatus', $dados);
    }

    public function relatorioPorRecebimentoDiario()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = "lancamentoChequeCliente.codigo > 0";

        if ($filtro['codigo_cliente'] != '')
        {
            $where .= " and lancamentoChequeCliente.codigo_cliente = {$filtro['codigo_cliente']}";
        }

        if ($filtro['dataInicial'] != '' && $filtro['dataFinal'] != '')
        {
            $dataInicial = conversaoHelper::convDataAmericano($filtro['dataInicial']);
            $dataFinal = conversaoHelper::convDataAmericano($filtro['dataFinal']);
            $where .= " and lancamentoChequeCliente.pagamento is not null and date(lancamentoChequeCliente.pagamento) between '{$dataInicial}' and '{$dataFinal}'";
        }

        $cheque = new lancamentoChequeClienteGestor();
        $dados['resultado'] = $cheque->getChequeRelatorio($where);

        $this->view('Gestor/lancamentoCheque/relatorios/recebimentoDiario', $dados);
    }

    public function retornarCliente()
    {
        $model = new Model();
        $where = "cliente.status = 1 and ativo = true and codigo > 0";
        $resultado = $model->read(null, ['codigo' => '', 'nome' => ''], 'cliente', null, $where);
        echo json_encode($resultado);
    }

    public function deletar()
    {
        $session = new GestorSession();
        $codigo = $this->GetParam('codigo');
        try
        {

            $resultadoBuscaCheque = $this->getCheque($codigo);
            if (strtotime($resultadoBuscaCheque['pagamento']) > 0)
            {
                echo $session->toastErro('Atenção', "Não é possível excluir este lançamento, pois ele já foi baixado", 8000)->toastShow();
                exit;
            }

            $cheque = new lancamentoChequeClienteGestor();
            $cheque->delete("codigo = {$codigo}");

            $url = $this->getEstadoUrl('/lancamentoChequeCliente/index_action');
            echo $session->toastSucesso('Atenção', "Registro excluido com sucesso")->redirect($url)->toastShow();

        }
        catch (\Exception $e)
        {
            $cheque->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $session->toastErro('Erro', $cheque->retornoCodigoErroBanco, 8000)->toastShow();
        }
    }
}