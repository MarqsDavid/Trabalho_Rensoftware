<?php

class parceiroComissao extends Controller
{

    public function index_Action()
    {

        $token = $this->getParam('empresa');
        if ($_SESSION['dataEntidade'][0]['tipo_entidade'] != 4)
        {

            $this->VerificaAcao(85);
            $whereEnt = "and par.token = '{$token}'";

        }
        else
        {
            $whereEnt = "and par.codigo = {$_SESSION['dataEntidade'][0]['codigoEntidade']}";
        }

        $filtroBusca = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $ano = (isset($filtroBusca['ano']) != '') ? $filtroBusca['ano'] : date('Y');

        $where = "year(cp.data_lancameto) = '{$ano}' {$whereEnt}";
        $percentualComissaoParceiroModel = new percentualComissaoParceiroModel();

        $lista = $percentualComissaoParceiroModel->consultaPedidoComissao(null, null, null, null, $where, null, null, null);

        $dados['percentualMensal'] = $lista;
        $this->View('relatorioParceiro/relatorioComissao', $dados);
    }

    public function relatorioComissaoDetalhado()
    {

        $token = $this->getParam('empresa');

        if ($_SESSION['dataEntidade'][0]['tipo_entidade'] != 4)
        {

            $this->VerificaAcao(85);
            $whereEnt = "and par.token = '{$token}'";
        }
        else
        {

            $whereEnt = "and par.codigo = {$_SESSION['dataEntidade'][0]['codigoEntidade']}";
        }

        $ano = $this->getParam('ano');
        $mes = $this->getParam('mes');

        $where = "year(cp.data_lancameto) = '{$ano}' and month(cp.data_lancameto) = '{$mes}' {$whereEnt}";
        $percentualComissaoParceiroModel = new percentualComissaoParceiroModel();
        $lista = $percentualComissaoParceiroModel->percentualPorAnoDetalhado(null, null, null, null, $where, null, null, null);

        $dados['percentualMensalCliente'] = $lista;

        $this->View('relatorioParceiro/relatorioComissaoDetalhado', $dados);
    }
}