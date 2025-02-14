<?php

class lancamentoCaixa extends Controller
{
    public function index_Action()
    {
        $filtroLancamento = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $dataInicial = $filtroLancamento['dataInicial'] != '' ? conversaoHelper::convDataAmericano($filtroLancamento['dataInicial']) : date('Y-m-d');
        $dataFinal = $filtroLancamento['dataFinal'] != '' ? conversaoHelper::convDataAmericano($filtroLancamento['dataFinal']) : date('Y-m-d');
        $nome = $filtroLancamento['nome'];

        $wherePadrao = 'lancamentoCaixa.codigo > 0';
        if ($codigoListar != '')
        {
            $wherePadrao .= " and c.codigo = " . $codigoListar;
        }

        $wherePadrao .= " and date(lancamentoCaixa.data_cad) between '{$dataInicial}' and '{$dataFinal}'";

        if ($nome != '')
        {
            $wherePadrao .= " and (c.numero = '{$nome}' or c.nome = '{$nome}' or lancamentoCaixa.historico = '{$nome}')";
        }

        $lancamentoCaixaListar = new lancamentoCaixaGestorModel();
        $dados['listarlancamentoCaixa'] = $lancamentoCaixaListar->getLancamentoCaixa(null, null, null, null, $wherePadrao, null, null, 25);
        $this->view('Gestor/lancamentosCaixa/index', $dados);
    }

    public function novo()
    {
        $gestorsession = new GestorSession();

        $wherePadraoCaixaAberto = "date(ac.dataAbertura) = '" . date('Y-m-d') . "' and date(dataFechamento) is NULL"; // Este atributo não está criado => codigoAberturaCaixa
        $listaCaixaAberto = new caixaModel();
        $caixaAbertoListar = $listaCaixaAberto->verificaCaixaAberto(null, ["c.codigo codigo" => "", "c.nome nome" => "", "ac.codigo codigoAbertura" => "",], "aberturaCaixa ac", null, $wherePadraoCaixaAberto, null, null, null);

        if (!$caixaAbertoListar)
        {
            $url = $_SERVER['HTTP_REFERER'];
            $gestorsession->flash('alerta', "Não existem caixas abertos para efetuarem lançamentos!")->location($url);
            exit;
        }

        $dados['caixaAbertoListar'] = $caixaAbertoListar;
        $this->view('Gestor/lancamentosCaixa/novo', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();


        if (empty($_POST['codigo_formaPagamentoLancamento']))
        {
            echo $gestorsession->toastErro('Atenção', "Campo Forma de Pagamento vazio", 4000)->camposErros(['codigo_formaPagamentoLancamento',])->toastShow();
            exit;
        }

        if (empty($_POST['valorLancamento']))
        {
            echo $gestorsession->toastErro('Atenção', "Campo Valor vazio", 4000)->camposErros(['valorLancamento',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_caixaLancamanto']))
        {
            echo $gestorsession->toastErro('Atenção', "Campo Caixa vazio", 4000)->camposErros(['codigo_caixaLancamanto',])->toastShow();
            exit;
        }

        if (empty($_POST['codigoDespesaReceitaLancamento']))
        {
            echo $gestorsession->toastErro('Atenção', "Campo Conta Despesa/Receita vazio", 4000)->camposErros(['codigoDespesaReceitaLancamento',])->toastShow();
            exit;
        }

        if (empty($_POST['historicoLancamento']))
        {
            echo $gestorsession->toastErro('Atenção', "Campo Histórico vazio", 4000)->camposErros(['historicoLancamento',])->toastShow();
            exit;
        }

        $arrayDados = [
            "codigo_caixa" => $_POST['codigo_caixaLancamanto'],
            "codigo_depesaReceita" => $_POST['codigoDespesaReceitaLancamento'],
            "codigo_formaPagamento" => $_POST['codigo_formaPagamentoLancamento'],
            "codigo_aberturaCaixa" => $_POST['codigo_caixaAbertura'],
            "data_cad" => date('Y-m-d'),
            "valor" => $_POST['valorLancamento'],
            "historico" => $_POST['historicoLancamento'],
            "codigo_documentoOrigem" => 0,
            "origem" => 0,
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->insert("lancamentoCaixa", $arrayDados);
            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/lancamentoCaixa/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastrado realizado com sucesso!!", 1000)->redirect($url)->toastShow();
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
        $gestorsession = new GestorSession();
        $codigo = $this->GetParam('codigo');
        $codigoCaixa = $this->GetParam('codigoCaixa');

        // verificando se existem caixas abertos
        // caso exista ele não deixa editar
        $wherePadraoCaixaAberto = "date(ac.dataAbertura) = '" . date('Y-m-d') . "' and date(dataFechamento) is NULL";
        $listaCaixaAberto = new caixaModel();
        $caixaAbertoListar = $listaCaixaAberto->verificaCaixaAberto(null, ["c.codigo codigo" => "", "c.nome nome" => "", "ac.codigo codigoAbertura" => "",], "aberturaCaixa ac", null, $wherePadraoCaixaAberto, null, null, null);
        if (!$caixaAbertoListar)
        {
            $url = $_SERVER['HTTP_REFERER'];
            $gestorsession->flash('alerta', "Não existem caixas abertos para efetuarem lançamentos!")->location($url);
            exit;
        }

        // Verificação se o caixa atual foi fechado.
        // caso seja, ele retorna erro e não deixa editar este registro
        $wherePadraoCaixaAbertoEditar = "c. codigo = {$codigoCaixa} and date(ac.dataAbertura) = '" . date('Y-m-d') . "' and date(dataFechamento) is NULL";
        $listaCaixaAbertoEditar = new caixaModel();
        $caixaAbertoListarEditar = $listaCaixaAbertoEditar->verificaCaixaAberto(null, null, "aberturaCaixa ac", null, $wherePadraoCaixaAbertoEditar);
        if (!$caixaAbertoListarEditar)
        {
            $url = $_SERVER['HTTP_REFERER'];
            $gestorsession->flash('alerta', "O caixa que foi realizado o lançamento está fechado!")->location($url);
        }

        $lancamentoCaixaListar = new lancamentoCaixaGestorModel();
        $wherePadrao = "codigo = " . $codigo;
        $resultadoCaixaEditar = $lancamentoCaixaListar->getCaixaEditar(null, null, null, null, $wherePadrao, null, null, null, null)[0];

        $dados['caixaAbertoListar'] = $caixaAbertoListar;
        $dados['resultadoCaixaEditar'] = $resultadoCaixaEditar;
        $this->view('Gestor/lancamentosCaixa/editar', $dados);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();

        if (empty($_POST['codigo_formaPagamentoLancamento']))
        {
            echo $gestorsession->toastErro('Atenção', "Campo Forma de Pagamento vazio", 4000)->camposErros(['codigo_formaPagamentoLancamento',])->toastShow();
            exit;
        }

        if (empty($_POST['valorLancamento']))
        {
            echo $gestorsession->toastErro('Atenção', "Campo Valor vazio", 4000)->camposErros(['valorLancamento',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_caixaLancamanto']))
        {
            echo $gestorsession->toastErro('Atenção', "Campo Caixa vazio", 4000)->camposErros(['codigo_caixaLancamanto',])->toastShow();
            exit;
        }

        if (empty($_POST['codigoDespesaReceita']))
        {
            echo $gestorsession->toastErro('Atenção', "Campo Conta Despesa/Receita vazio", 4000)->camposErros(['codigoDespesaReceita',])->toastShow();
            exit;
        }

        if (empty($_POST['codigo_caixaAbertura']))
        {
            echo $gestorsession->toastErro('Atenção', "Não há caixa aberto!", 4000)->camposErros(['codigo_caixaAbertura',])->toastShow();
            exit;
        }

        if (empty($_POST['historicoLancamento']))
        {
            echo $gestorsession->toastErro('Atenção', "Campo Histórico vazio", 4000)->camposErros(['historicoLancamento',])->toastShow();
            exit;
        }

        $codigo = "codigo = " . $this->GetParam('codigo');
        $dadosAtualizar = [
            "codigo_formaPagamento" => $_POST['codigo_formaPagamentoLancamento'],
            "valor" => $conversor->Moeda($_POST['valorLancamento']),
            "codigo_caixa" => $_POST['codigo_caixaLancamanto'],
            "codigo_depesaReceita" => $_POST['codigoDespesaReceita'],
            "codigo_aberturaCaixa" => $_POST['codigo_caixaAbertura'],
            "historico" => $_POST['historicoLancamento'],
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->update("lancamentoCaixa", $dadosAtualizar, $codigo);
            $modelTranzactionOperacao->Db->commit();

            $url = $this->getEstadoUrl('/lancamentoCaixa/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastro atualizado com sucesso!", 1000)->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
        }
    }

    public function selecionaFormaPagamento()
    {
        $lancamentoCaixa = new lancamentoCaixaGestorModel();
        $resultadoLancamentoCaixa = $lancamentoCaixa->getFormaPagamentoContasPagar(null, ['codigo' => '', 'descricao nome' => '',], "formaPagamento");
        echo json_encode($resultadoLancamentoCaixa);
    }

    public function contaDespesaReceita()
    {
        $lancamentoCaixa = new lancamentoCaixaGestorModel();
        $resultadoDespesaReceita = $lancamentoCaixa->getDespesaReceita(null, ['codigo' => '', 'nome' => '',], "despesaReceita", null, null, null, null, null);
        echo json_encode($resultadoDespesaReceita);
    }

    public function selecionaCaixa()
    {
        $codigoAbertura = $this->GetParam('codigo');
        $wherePadraoCaixaAberto = "c.codigo = {$codigoAbertura} and date(ac.dataAbertura) = '" . date('Y-m-d') . "' and date(dataFechamento) is NULL";
        $lancamentoCaixa = new lancamentoCaixaGestorModel();
        $caixaAbertoListar = $lancamentoCaixa->getCaixa(null, ['ac.codigo as codigoAbertura' => '',], "aberturaCaixa ac", null, $wherePadraoCaixaAberto, null, null, null)[0];
        echo json_encode($caixaAbertoListar);
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigo = "codigo = " . $this->GetParam('codigo');
        try
        {
            $lancamentoCaixa = new lancamentoCaixaGestorModel();
            $lancamentoCaixa->delete($codigo);
            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', "Excluído com sucesso!", 1000)->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $lancamentoCaixa->Db->rollBack();
            $lancamentoCaixa->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $lancamentoCaixa->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function FiltrarHistoricoLancamentoCaixa()
    {
        $gestorsession = new GestorSession();

        $filtroLancamento = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $dataInicial = ($filtroLancamento['dataInicial']) ? conversaoHelper::convDataAmericano($filtroLancamento['dataInicial']) : date('Y-m-d');
        $dataFinal = ($filtroLancamento['dataFinal']) ? conversaoHelper::convDataAmericano($filtroLancamento['dataFinal']) : date('Y-m-d');

        $listaCaixa = new caixaModel();
        $verificarSeexisteCaixaCadastrado = $listaCaixa->getCaixaAbertura(null, null, null, null, null, null, null, null)[0];

        if (count($verificarSeexisteCaixaCadastrado) < 1)
        {
            $urlDefault = $_SERVER['HTTP_REFERER'];
            $gestorsession->flash("alerta", "Não Existe caixa cadastrado!")->location($urlDefault);
        }

        $wherePadrao = "lancamentoCaixa.codigo > 0";

        if ($filtroLancamento['caixa'] != '')
        {
            $wherePadrao .= " and c.codigo = " . $filtroLancamento['caixa'];
        }
        else
        {
            $wherePadrao .= " and c.codigo = " . $verificarSeexisteCaixaCadastrado['codigo'];
        }

        if ($filtroLancamento['despesaReceita'] != '')
        {
            $wherePadrao .= " and d.codigo = " . $filtroLancamento['despesaReceita'];
        }

        $wherePadrao .= " and date(lancamentoCaixa.data_cad) between '{$dataInicial}' and '{$dataFinal}'";
        $lancamentoCaixa = new lancamentoCaixaGestorModel();
        $data['codigoCaixaSelecionado'] = $verificarSeexisteCaixaCadastrado['codigo'];
        $data['resultadoFiltrarHistoricoLancamentoCaixa'] = $lancamentoCaixa->relatorioLancamentoCaixa(null, null, null, null, $wherePadrao, null, null, $limit);

        $this->view('Gestor/lancamentosCaixa/resumoLancamentoCaixa', $data);
    }

    public function listarCaixar()
    {
        $listaCaixa = new caixaModel();
        $resultado = $listaCaixa->getCaixaAbertura(null, ['codigo' => '', 'nome' => ''], null, null, null, null, null, null);
        echo json_encode($resultado);
    }
}
