<?php

// ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class historicoRemessa extends Controller
{
    public function index_Action()
    {
        $this->ValidaPermissaoDeAcesso(17);

        $dados['lista_remessas'] = $this->Search(false);

        $codigoFuncionario = $this->authUserData("codigoFuncionario");

        $filaEmailsModel = new filaEmailsGestorModel();
        $filasDisparoEmail = $filaEmailsModel->ConsultaFilasEmAndamento(" codigo_funcionario = {$codigoFuncionario} AND status = 1 ");

        if (isset($filasDisparoEmail[0]))
        {
            $dados["filas_disparo_email"] = $filasDisparoEmail[0]["total"];
        }
        else
        {
            $dados["filas_disparo_email"] = "0";
        }

        $this->view('Gestor/historicoRemessa/index', $dados);
    }

    public function Search($buscaPorAjax = true)
    {
        $filtro = ($buscaPorAjax) ? $_POST : $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = " Remessa.codigo > 0 ";

        if (isset($filtro['remessa']) && !empty($filtro['remessa']))
        {
            $where .= " AND Remessa.codigo = {$filtro['remessa']} ";
        }
        else
        {
            if (isset($filtro['mes']) && !empty($filtro['mes']))
            {
                $p = intval($filtro['mes']);
                $where .= " AND Remessa.mesReferencia = '{$p}' ";
            }

            if (isset($filtro['ano']) && !empty($filtro['ano']))
            {
                $p = intval($filtro['ano']);
                $where .= " AND Remessa.anoReferencia = '{$p}' ";
            }
        }

        /**
         * Thiago Barros - 01/12/2020
         * Alteração de relacionamento de tabelas antes pela coluna usuarioId - usuario, agora funcionarioId - funcionario
         */
        $join = " INNER JOIN funcionario ON funcionario.codigo = Remessa.funcionarioId ";

        $remessaModel = new remessaGestorModel();
        $lista_remessas = $remessaModel->ListAll($where, ['Remessa.*' => '', 'funcionario.codigo as funcionarioCodigo' => '', 'funcionario.nome as funcionarioNome' => '',], $join);

        if ($buscaPorAjax)
        {
            echo json_encode($lista_remessas);
            exit;
        }
        else
        {
            return $lista_remessas;
        }
    }

    public function ListaTitulos()
    {
        $this->ValidaPermissaoDeAcesso(17);

        $codigo = $this->GetParam('Remessa');
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $gestorsession = new GestorSession();
        $conversao = new conversaoHelper();
        $remessaModel = new remessaGestorModel();

        $dados['remessa'] = $remessaModel->ListOne(" codigo = {$codigo} ");

        if (empty($dados['remessa']))
        {
            echo $gestorsession->toastErro('Erro', "Não foi validar o código da remessa informada, altere o valor e tente novamente")->redirect($_SERVER['HTTP_REFERER'])->toastShow();
            exit;
        }

        $where = " TitulosRemessa.codigoRemessa = {$codigo} AND TitulosRemessa.codigoControleFinanceiro > 0 ";

        if (isset($filtro['nome']) && !empty($filtro['nome']))
        {
            if ($conversao->isInt($filtro['nome']))
            {
                $where .= " AND (controleFinanceiro.nossoNumero = {$filtro['nome']} OR controleFinanceiro.codigo_cliente = {$filtro['nome']}) ";
            }
            else
            {
                $where .= " AND cliente.nome like '%{$filtro[nome]}%' ";
            }
        }

        if (isset($filtro['boleto']))
        {
            if ($filtro['boleto'] == 1)
            {
                $where .= " AND controleFinanceiro.nossoNumero > 0 AND controleFinanceiro.url_boleto != '' ";
            }

            if ($filtro['boleto'] == 2)
            {
                $where .= " AND (controleFinanceiro.nossoNumero = 0 OR controleFinanceiro.nossoNumero IS NULL) OR (controleFinanceiro.url_boleto = '' OR controleFinanceiro.url_boleto is null) ";
            }
        }


        $crModel = new contasReceberGestorModel();
        $dados['lista_titulos'] = $crModel->ListaPaginacaoDeTitulosDaRemessa($where, 25);

        $this->view('Gestor/historicoRemessa/titulos', $dados);
    }

    public function ListaRemessas()
    {
        $filtro = $this->GetParam();
        $where = " Remessa.codigo > 0 ";

        if (isset($filtro['mes']) && !empty($filtro['mes']))
        {
            $p = intval($filtro['mes']);
            $where .= " AND Remessa.mesReferencia = '{$p}' ";
        }

        if (isset($filtro['ano']) && !empty($filtro['ano']))
        {
            $p = intval($filtro['ano']);
            $where .= " AND Remessa.anoReferencia = '{$p}' ";
        }

        $remessaModel = new remessaGestorModel();
        $lista = $remessaModel->ListAll($where, [
            'Remessa.codigo' => '',
            "concat(Remessa.codigo, ' - ', DATE_FORMAT(Remessa.dataInicioGeracao, '%d/%m/%Y - %H:%i H')) as nome" => '',
        ]);

        echo json_encode($lista);
    }
}
