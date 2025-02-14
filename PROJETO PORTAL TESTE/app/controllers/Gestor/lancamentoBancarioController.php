<?php

class lancamentoBancario extends Controller
{
    public function index_Action()
    {
        $filtroLancamento = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $dataInicial = ($filtroLancamento['dataInicial']) ? conversaoHelper::convDataAmericano($filtroLancamento['dataInicial']) : date('Y-m-d');
        $dataFinal = ($filtroLancamento['dataFinal']) ? conversaoHelper::convDataAmericano($filtroLancamento['dataFinal']) : date('Y-m-d');
        $nome = $filtroLancamento['nome'];
        $wherePadrao = "lancamentoBanco.codigo > 0";
        $wherePadrao .= " and date(lancamentoBanco.emissao) between '{$dataInicial}' and '{$dataFinal}'";

        if ($filtroLancamento['nome'] != '')
        {
            $wherePadrao .= " and vu.nome like '%" . $filtroLancamento['nome'] . "%'";
        }

        $lancamentoBanco = new lancamentoBancoGestorModel();
        $dados['resultadoLancamento'] = $lancamentoBanco->getLancamentoBanco(null, null, null, null, $wherePadrao, null, null, 25);

        $this->view('Gestor/lancamentosBancario/index', $dados);
    }

    public function novo()
    {
        $this->view('Gestor/lancamentosBancario/novo');
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();

        if (empty($_POST['codigoContaBacaria']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Conta está vazio!", 4000)->camposErros(['codigoContaBacaria',])->toastShow();
            exit;
        }

        if (empty($_POST['valor']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Valor está vazio!", 4000)->camposErros(['valor',])->toastShow();
            exit;
        }

        if (empty($_POST['dataEmissao']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Data de Emissão está vazio!", 4000)->camposErros(['dataEmissao',])->toastShow();
            exit;
        }

        if (empty($_POST['dataVencimento']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Data de Vencimento está vazio!", 4000)->camposErros(['dataVencimento',])->toastShow();
            exit;
        }

        if (empty($_POST['codigoUtilizante']) || empty($_POST['tipoUtilizante']))
        {
            echo $gestorsession->toastErro('Atenção', "Selecione um utilizante!", 4000)->toastShow();
            exit;
        }

        $dataEmissao = conversaoHelper::convDataAmericano($_POST['dataEmissao']);
        $dataVencimento = conversaoHelper::convDataAmericano($_POST['dataVencimento']);

        if ($dataEmissao > $dataVencimento)
        {
            echo $gestorsession->toastErro('Atenção', "Data de vencimento não pode ser maior que a Data de Enissão!", 4000)->camposErros(['dataEmissao', 'dataVencimento'])->toastShow();
            exit;
        }

        if (empty($_POST['selecionaFormaDePagamento']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Forma de Pagamento está vazio!", 4000)->camposErros(['selecionaFormaDePagamento',])->toastShow();
            exit;
        }

        if (empty($_POST['codidoDespesaReceita']) || empty($_POST['tipoDespesaReceita']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Conta Despesa/Receita está vazio!", 4000)->camposErros(['codidoDespesaReceita',])->toastShow();
            exit;
        }

        $codigoLancamentoBanco = ($this->codigoMax('lancamentoBanco') + 1);
        $arrayDadoLancamentoBanco = [
            "codigo" => $codigoLancamentoBanco,
            "emissao" => $dataEmissao,
            "vencimento" => $dataVencimento,
            "numeroDocumento" => $_POST['numero'],
            "observacao" => $_POST['observacao'],
            "tipoLancamento" => $_POST['tipoDespesaReceita'],
            "valor" => $conversor->Moeda($_POST['valor']),
            "codigo_contaBancaria" => $_POST['codigoContaBacaria'],
            "codigo_despesaReceita" => $_POST['codidoDespesaReceita'],
            "codigo_formaPagamento" => $_POST['selecionaFormaDePagamento'],
            "digitacao" => "",
            "baixa" => date('Y-m-d H:i:s'),
            "processado" => 0,
            "origem" => 0,
            "codigo_documentoOrigem" => 0,
        ];

        $arrayDadoDetalhesLancamentoBanco = [
            "codigo_lancamentoBancario" => $codigoLancamentoBanco,
            "codigo_utilizantePessoa" => $_POST['codigoUtilizante'],
            "tipoUtilizante" => $_POST['tipoUtilizante'],
            "valor" => $conversor->Moeda($_POST['valor']),
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->insert("lancamentoBanco", $arrayDadoLancamentoBanco);
            $modelTranzactionOperacao->insert("detalhesLancamentoBanco", $arrayDadoDetalhesLancamentoBanco);

            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/lancamentoBancario/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro cadastrado com sucesso!", 1000)->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function editar()
    {
        $lancamentoBanco = new lancamentoBancoGestorModel();
        $codigo = $this->GetParam('codigo');
        $wherePadrao = "codigo = " . $codigo;
        $resultadoEditar = $lancamentoBanco->editar(null, null, null, null, $wherePadrao, null, null, null)[0];

        // Verificando se a origem é = a 5
        /*********************************************************************************************************************/
        $gestorsession = new GestorSession();
        if ($resultadoEditar['origem'] == '5')
        {
            $location = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->flash('erro', "Não é possivel editar este lançamento.")->location($location);
        }

        $dados['resultadoEditar'] = $resultadoEditar;

        $whereDetalhes = "dlb.codigo_lancamentoBancario = " . $resultadoEditar['codigo'];
        $dados['detalhesLancamento'] = $lancamentoBanco->getDetalhesLancamentoBanco(null, null, null, null, $whereDetalhes)[0];
        $this->view('Gestor/lancamentosBancario/editar', $dados);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();

        if (empty($_POST['codigoContaBancaria']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Conta está vazio!", 4000)->camposErros(['codigoContaBancaria',])->toastShow();
            exit;
        }

        if (empty($_POST['valor']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Valor está vazio!", 4000)->camposErros(['valor',])->toastShow();
            exit;
        }

        if (empty($_POST['dataEmissao']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Data de Emissão está vazio!", 4000)->camposErros(['dataEmissao',])->toastShow();
            exit;
        }

        if (empty($_POST['dataVencimento']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Data de Vencimento está vazio!", 4000)->camposErros(['dataVencimento',])->toastShow();
            exit;
        }

        $dataEmissao = conversaoHelper::convDataAmericano($_POST['dataEmissao']);
        $dataVencimento = conversaoHelper::convDataAmericano($_POST['dataVencimento']);

        if ($dataEmissao > $dataVencimento)
        {
            echo $gestorsession->toastErro('Atenção', "Data de vencimento não pode ser maior que a Data de Enissão!", 4000)->camposErros(['dataEmissao', 'dataVencimento'])->toastShow();
            exit;
        }

        if (empty($_POST['codigoFormaPagamento']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Forma de Pagamento está vazio!", 4000)->camposErros(['codigoFormaPagamento',])->toastShow();
            exit;
        }

        if (empty($_POST['codigoDespesaReceita']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Conta Despesa/Receita está vazio!", 4000)->camposErros(['codigoDespesaReceita',])->toastShow();
            exit;
        }

        $arrayDadoLancamentoBanco = [
            "emissao" => $dataEmissao,
            "vencimento" => $dataVencimento,
            "numeroDocumento" => $_POST['numeroDocumento'],
            "observacao" => $_POST['observacao'],
            "tipoLancamento" => $_POST['tipoDespesaReceita'], // Este campo tem que realizar uma busca de acordo com o ID do DespesaReceita e capturar o tipo e passar por aqui
            "valor" => $conversor->Moeda($_POST['valor']),
            "codigo_contaBancaria" => $_POST['codigoContaBancaria'],
            "codigo_despesaReceita" => $_POST['codigoDespesaReceita'],
            "codigo_formaPagamento" => $_POST['codigoFormaPagamento'],
        ];

        $arrayDadoDetalhesLancamentoBanco = [
            "codigo_utilizantePessoa" => $_POST['codigoUtilizante'],
            "tipoUtilizante" => $_POST['tipoUtilizante'],
            "valor" => $conversor->Moeda($_POST['valor']),
        ];

        $resultado = $this->naoEditarLancamentoViaBoletos($this->GetParam('codigo'));

        if ($resultado == true)
        {
            $location = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastErro('erro', "Não é possivel editar este lançamento.", 8000)->toastShow();
            exit;
        }

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $codigo = "codigo = " . $this->GetParam('codigo');
            $modelTranzactionOperacao->update("lancamentoBanco", $arrayDadoLancamentoBanco, $codigo);

            $codigoDetalhes = "codigo_lancamentoBancario = " . $this->GetParam('codigo');
            $modelTranzactionOperacao->update("detalhesLancamentoBanco", $arrayDadoDetalhesLancamentoBanco, $codigoDetalhes);
            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/lancamentoBancario/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro atualizado com sucesso!", 1000)->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function selecionaFormaPagamento()
    {
        $lancamentoCaixa = new lancamentoBancoGestorModel();
        $resultadoLancamentoCaixa = $lancamentoCaixa->getFormaPagamentoContasPagar(null, ['codigo' => '', 'descricao nome' => '',], "formaPagamento");
        echo json_encode($resultadoLancamentoCaixa);
    }

    public function contaDespesaReceita()
    {
        $lancamentoCaixa = new lancamentoBancoGestorModel();
        $resultadoDespesaReceita = $lancamentoCaixa->getDespesaReceita(null, ['codigo' => '', 'nome' => '', 'tipo' => '',], "despesaReceita");
        echo json_encode($resultadoDespesaReceita);
    }

    public function selecionaDespesaReceita()
    {
        $lancamentoCaixa = new lancamentoBancoGestorModel();
        $wherePadrao = "codigo = " . $codigo = $this->GetParam('codigo');
        $resultadoDespesaReceita = $lancamentoCaixa->getDespesaReceita(null, ['tipo' => '',], "despesaReceita", null, $wherePadrao)[0];
        echo json_encode($resultadoDespesaReceita);
    }

    public function contaBancaria()
    {
        $contaBancaria = new lancamentoBancoGestorModel();
        $listaContaBancaria = $contaBancaria->consultaContaBancaria(null, ["codigo" => "", "CONCAT(titular,' - Ag: ',agencia,' - C: ',conta) as nome" => ""], null, null, null, null, null, null);
        echo json_encode($listaContaBancaria);
    }

    // este método não está funcionando. Verificar depois
    public function buscaUtilizante()
    {
        $wherePadrao = "nome like '%" . $this->GetParam('nome') . "%'";
        // $wherePadrao = "nome like '%".$_POST['codigoParametro']."%'";
        $lancamentoCaixa = new lancamentoBancoGestorModel();
        $resultadoUtilizante = $lancamentoCaixa->buscarUtilizante(null, ["codigo" => "", "nome" => "", "tipo" => "",], "View_Utilizante", null, $wherePadrao);
        echo json_encode($resultadoUtilizante);
    }

    public function selecionaUtilizante()
    {
        $codigo = $this->GetParam('codigo');
        $wherePadrao = "codigo = {$codigo}";
        $lancamentoCaixa = new lancamentoBancoGestorModel();
        $resultadoUtilizante = $lancamentoCaixa->buscarUtilizante(null, ["tipo" => "",], "View_Utilizante", null, $wherePadrao)[0];
        echo json_encode($resultadoUtilizante);
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigo = $this->getParam('codigo');

        $resultado = $this->naoEditarLancamentoViaBoletos($codigo);

        if ($resultado == true)
        {
            $location = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastErro('erro', "Não é possivel excluir este lançamento.", 8000)->toastShow();
            exit;
        }

        $lancamentoBanco = new lancamentoBancoGestorModel();
        try
        {
            $lancamentoBanco->delete("codigo = " . $codigo);
            $url = $this->getEstadoUrl('/lancamentoBancario/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro excluido com sucesso", 2000)->redirect($url)->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $lancamentoBanco->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $lancamentoBanco->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    private function naoEditarLancamentoViaBoletos($codigo)
    {
        $lancamentoBanco = new lancamentoBancoGestorModel();
        $where = "codigo = {$codigo}";
        $resultado = $lancamentoBanco->naoEditarLancamentoViaBoletos($where);

        if ($resultado['origem'] == '5')
        {
            return true;
        }
        return false;
    }
}
