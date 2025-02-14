<?php

class aberturaCaixa extends Controller
{
    public function index_Action()
    {
        $filtroCaixa = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $codigoListar = $filtroCaixa['codigoListarCaixa'];
        $dataInicial = ($filtroCaixa['dataInicial']) ? conversaoHelper::convDataAmericano($filtroCaixa['dataInicial']) : date('Y-m-d');
        $dataFinal = ($filtroCaixa['dataFinal']) ? conversaoHelper::convDataAmericano($filtroCaixa['dataFinal']) : date('Y-m-d');

        $wherePadrao = 'ac.codigo > 0';
        if ($codigoListar != '')
        {
            $wherePadrao .= " and c.codigo = " . $codigoListar;
        }

        $wherePadrao .= " and date(ac.dataAbertura) between '{$dataInicial}' and '{$dataFinal}'";

        $listaCaixa = new caixaModel();
        $dados['listaCaixa'] = $listaCaixa->listarcaixaAbertura(null, null, "aberturaCaixa ac", null, $wherePadrao, null, null, 25);
        $this->view('Gestor/aberturaCaixa/index', $dados);
    }

    public function listarCaixar()
    {
        $listaCaixa = new caixaModel();
        $resultado = $listaCaixa->getCaixaAbertura(null, ['codigo' => '', 'nome' => ''], null, null, null, null, null, null);
        echo json_encode($resultado);
    }

    public function abrirCaixa()
    {
        $gestorsession = new GestorSession();

        $dataAbertura = [
            "codigo_caixa" => $_POST['IDCaixa'],
            "dataAbertura" => date('Y-m-d H:i:s'),
            "codigo_funcionarioAbertura" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
        ];

        $wherePadraoCaixaAberto = " c.codigo = " . $_POST['IDCaixa'] . " and date(ac.dataAbertura) = '" . date('Y-m-d') . "' and date(dataFechamento) is NULL"; // Este atributo não está criado => codigoAberturaCaixa
        $listaCaixaAberto = new caixaModel();
        $caixaAbertoListar = $listaCaixaAberto->verificaCaixaAberto(null, null, "aberturaCaixa ac", null, $wherePadraoCaixaAberto, null, null, null);

        if (count($caixaAbertoListar) > 0)
        {
            echo $gestorsession->toastErro('Atenção', "Este caixa já está aberto!", 4000)->redirect($url)->toastShow();
            exit;
        }

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->insert("aberturaCaixa", $dataAbertura);
            $modelTranzactionOperacao->Db->commit();

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Atenção', "Cadastrado realizado com sucesso!", 1000)->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function selecionaCaixaAberto()
    {
        $wherePadrao = "ac.codigo = " . $this->GetParam('codigo');
        $listaCaixa = new caixaModel();
        $listaCaixaAberto = $listaCaixa->listarcaixaAberto(null, null, "aberturaCaixa ac", null, $wherePadrao, null, null, null)[0];
        $listaCaixaAberto['dataAbertura'] = date('d/m/Y', strtotime($listaCaixaAberto['dataAbertura']));
        $listaCaixaAberto['horaAbertura'] = date('H:i', strtotime($listaCaixaAberto['horaAbertura']));
        $listaCaixaAberto['total'] = $listaCaixa->retornaValorTotalDebitoCredito($listaCaixaAberto['codigo']);

        echo json_encode($listaCaixaAberto);
    }

    public function fecharCaixaAberto()
    {
        $gestorsession = new GestorSession();

        $codigoAberturaCaixa = "codigo = " . $_POST['IDCaixaFechar'];

        $listaCaixa = new caixaModel();
        $valorFinal = $listaCaixa->retornaValorTotalDebitoCredito($_POST['IDCaixaFechar']);

        $arrayDados = [
            "codigo_funcionarioFechamento" => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
            "total" => $valorFinal,
            "dataFechamento" => date('Y-m-d H:i:s'),
        ];

        try
        {
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            $modelTranzactionOperacao->update("aberturaCaixa", $arrayDados, $codigoAberturaCaixa);
            $modelTranzactionOperacao->Db->commit();

            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Atenção', "Caixa fechado com sucesso!", 1000)->redirect($url)->toastShow();
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $modelTranzactionOperacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }
}
