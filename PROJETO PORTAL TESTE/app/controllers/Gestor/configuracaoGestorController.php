<?php

// ini_set('display_startup_errors', 1); ini_set('display_errors', 1); error_reporting(-1);

class configuracaoGestor extends Controller
{
    public function index_Action()
    {
        $this->permissao(15);
        $config = new configuracaoPagamentoModel();
        $dados['configuracao'] = $config->get()[0];

        $this->view('Gestor/configuracaoFaturamento/index', $dados);
    }

    public function permissao($param)
    {
        if ($this->VerificaActionGestor($param) == false)
        {
            $gestorsession = new GestorSession();
            $date = date('Y');
            $uri = "/Gestor/inicio/index/{$date}/134";
            $gestorsession->toastAlerta("erro", "Você não tem acesso a esse recurso")->location($uri)->toastShow();
        };
    }

    public function carteiraBancaria()
    {
        $carteiraBancaria = new carteiraBancariaModel();
        $listaCarteiraBancaria = $carteiraBancaria->getCarteiraBancariaEditar(null, ['codigo' => '', 'carteira as nome' => '']);
        echo json_encode($listaCarteiraBancaria);
    }

    public function contaDespesa()
    {
        $despesaReceita = new despesaReceitaModel();
        $where = " tipo = 'C'";
        $resultadoDespesaReceita = $despesaReceita->getDespesaReceitaTelaDeContasPagar(null, ['codigo' => '', 'nome' => '',], null, null, $where);
        echo json_encode($resultadoDespesaReceita);
    }

    public function selecionaFormaPagamento()
    {
        $formaPagamento = new formasPagamentoGestorModel();
        $resultadoFormaPagamento = $formaPagamento->getFormaPagamentoContasPagar(null, ['codigo' => '', 'descricao nome' => '',]);
        echo json_encode($resultadoFormaPagamento);
    }

    public function cadastrarOuatualizar()
    {
        $this->permissao(15);
        $gestorsession = new GestorSession();
        $date = date('Y');
        $location = "/Gestor/configuracaoGestor/index/{$date}/159";

        try
        {
            /**
             * Thiago Barros - 11/10/2021
            */
            $faturamento = new configuracaoPagamentoModel();
            $arrDados = [
                "codigo_despesaReceitaFaturamentoEasyren" => $_POST['despesaReceitaEasyRen'],
                "codigo_formaPagamentoFaturamentoEasyren" => $_POST['formaPagamento'],
                "codigo_despesaReceitaFaturamentoEnterprise" => $_POST['despesaReceitaEnterprise'],
                "formaPagamentoFaturamentoEnterprise" => $_POST['formaPagamentoEnterprise'],
                "sicronizar_leads_facebook" => $_POST['sincronizarLead'],
            ];
            $msg = "";

            if (!empty($_POST['codigo']))
            {
                $faturamento->update(null, $arrDados, "codigo = " . $_POST['codigo']);
                $msg = "Configuração de faturamento editada com sucesso";
            }
            else
            {
                $resultado = $faturamento->get();
             
                if (count($resultado) > 0)
                {
                    $msg = "Já existe uma configuração de faturamento cadastrada";
                }
                else
                {
                    $faturamento->insert(null, $arrDados);
                    $msg = "Configuração de faturamento cadastrada com sucesso";
                }
            }

            echo $gestorsession->toastSucesso('Sucesso', $msg)->redirect($location)->toastShow();

        }
        catch (Exception $e)
        {
            echo $gestorsession->toastErro('Sucesso', "Mão foi possível atualizar o registro informado")->redirect($location)->toastShow();
        }
    }
}