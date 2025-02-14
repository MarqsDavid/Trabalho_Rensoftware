<?php

class creditosRepresentantes extends Controller
{

    public function index_Action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "cr.CODI > 0";

        if ($filtro['referencia'] != '')
        {
            $where .= ' and cr.CODI_REFERENCIA = ' . $filtro['referencia'];
        }

        if ($filtro['revendas'] != '')
        {

            $where .= ' and cr.CODI_REPRESENTANTE = ' . $filtro['revendas'];
        }
        else
        {

            $where .= ' and cr.CODI_REPRESENTANTE != 1';
        }


        $creditoRepresentante = new creditoRepresentanteModel();
        $dados['resultadoCredito'] = $creditoRepresentante->getCreditosRepresentantes($where, 25);

        $referencia = new refRepresentantesModel();
        $dados['referencia'] = $referencia->getCodigoReferenciaGestor(date('Y-m-d', strtotime('- 2 month')), 15);

        $unidade = new unidadeModel();
        $dados['unidades'] = $unidade->consultaUnidade(null, null, null, null, null, null, null, null);

        $this->view('Gestor/creditosRepresentantes/index', $dados);
    }

    public function novo()
    {
        $referencia = new refRepresentantesModel();
        $dados['referencia'] = $referencia->getCodigoReferenciaGestor(date('Y-m-d', strtotime('- 2 month')), 15);

        $unidade = new unidadeModel();
        $dados['unidades'] = $unidade->consultaUnidade(null, null, null, null, null, null, null, null);
        $this->view('Gestor/creditosRepresentantes/novo', $dados);
    }

    public function selecionarClienteBusca()
    {
        $conversao = new conversaoHelper();
        $codigoParametro = trim($_POST['codigoParametro']);

        $resultado = [];

        if ($codigoParametro != '')
        {

            $where = "cliente.codigo > 0 and cliente.status = 1 and cliente.ativo = true and (cliente.nome like '{$codigoParametro}%' OR LIMPA_CPF_CNPJ(cliente.cnpjCpf) = " . intval($conversao->soNumero($codigoParametro)) . ")";
            $cliente = new clienteModel();
            $resultado = $cliente->consultaCliente(null, [
                "codigo" => "",
                "nome" => "",
                "razao" => "",
                "cnpjCpf" => "",
            ], null, null, $where);
        }
        echo json_encode($resultado);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();
        try
        {

            if (empty($_POST['codigo_referencia']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo de referência vazio", 4000)->camposErros(['data_referencia',])->toastShow();
                exit;
            }
            if (empty($_POST['codigo_unidade']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo de unidade vazio", 4000)->camposErros(['nome_unidade',])->toastShow();
                exit;
            }
            if (empty($_POST['codigo_cliente']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo nome do cliente vazio", 4000)->camposErros(['nome_cliente',])->toastShow();
                exit;
            }
            if (empty($_POST['origemCredito']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo Origem de credito vazio", 4000)->camposErros(['origemCredito',])->toastShow();
                exit;
            }
            if (empty($_POST['dateVencimento']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo data da vencimento vazio", 4000)->camposErros(['dateVencimento'])->toastShow();
                exit;
            }
            if (empty($_POST['dataBaixa']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo data da baixa vazio", 4000)->camposErros(['dataBaixa'])->toastShow();
                exit;
            }
            if (empty($_POST['valorTotal']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo valor está vazio", 4000)->camposErros(['valorTotal'])->toastShow();
                exit;
            }

            // Ricardo Santos
            // Esta verificação é feita da seguinte maneira
            // Caso não encontre um registro da seguinte tabela: fechamentoComissao com as colunas de codigo de refencia e codigo de revenda na
            // referencia informada, indica que a comissão não foi fechada para este representante com a referencia informada
            // o fechamento de comissão dar-se-a com a exportação de comissão para o contas a pagar, logo a comissão torna-se fechada nesse caso
            $verificaFechamento = new Model();
            $whereFechamento = " codigo_referencia = {$_POST['codigo_referencia']} and codigo_revenda = {$_POST['codigo_unidade']}";
            $resultFechamento = $verificaFechamento->read(null, null, 'fechamentoComissao', null, $whereFechamento);

            if (count($resultFechamento) > 0)
            {
                echo $gestorsession->toastErro('Atenção', "Não é possível realizar um lançamento de crédito para essa Revenda com essa Referência, já foi fechado o controle de comissão com a referência informada", 15000)->toastShow();
                exit;
            }

            $creditos = new creditoRepresentanteModel();

            $conversor = new conversaoHelper();
            $valorUnitario = ((float)$conversor->Moeda($_POST['valorTotal']));
            $arrDados = [
                "CODI_REFERENCIA" => $_POST['codigo_referencia'],
                "CODI_REPRESENTANTE" => $_POST['codigo_unidade'],
                "CODI_CLIENTE" => $_POST['codigo_cliente'],
                "DATA_EMISSAO" => date('Y-m-d H:i:s'),
                "DATA_VENCIMENTO" => conversaoHelper::convDataAmericano($_POST['dateVencimento']),
                "DATA_PAGAMENTO_COMISSAO" => conversaoHelper::convDataAmericano($_POST['dataBaixa']),
                "VALORTOTAL" => $valorUnitario,
                "CODI_ORIGEM_CREDITO" => $_POST['origemCredito'],
                "INFORMACOES_DIVERSAS" => $_POST['informacoesDiversas'],
            ];

            $creditos->insert(null, $arrDados);

            echo $gestorsession->toastSucesso('Sucesso', "Registro cadastrado com sucesso")->redirect('/Gestor/creditosRepresentantes/index/' . date('Y') . '/146')->toastShow();

        }
        catch (Exception $e)
        {
            echo $gestorsession->toastErro('Erro', "Não foi possível cadastrar o registro informado")->redirect('/Gestor/creditosRepresentantes/index/' . date('Y') . '/146')->toastShow();
        }
    }

    public function editar()
    {
        $creditos = new creditoRepresentanteModel();

        $codigo = $this->GetParam('codigo');
        $where = "creditoRepresentante.CODI = {$codigo}";
        $creditoRepresentante = $creditos->creditosRepresentantes(null,
            [
                "creditoRepresentante.CODI" => "",
                "c.nome nomeCliente" => "",
                "c.codigo codigoCliente" => "",
                "u.nome nomeUnidade" => "",
                "u.codigo codigoUnidade" => "",
                "creditoRepresentante.VALORTOTAL" => "",
                "creditoRepresentante.CODI_REFERENCIA" => "",
                "creditoRepresentante.CODI_ORIGEM_CREDITO" => "",
                "creditoRepresentante.INFORMACOES_DIVERSAS" => "",
                "concat(date_format(ref.DATAINICIAL,'%d/%m/%Y'), ' - ', date_format(ref.DATAFINAL,'%d/%m/%Y')) as referencia" => "",
                "date_format(creditoRepresentante.DATA_EMISSAO, '%d/%m/%Y') DATA_EMISSAO" => "",
                "date_format(creditoRepresentante.DATA_VENCIMENTO, '%d/%m/%Y') DATA_VENCIMENTO" => "",
                "date_format(creditoRepresentante.DATA_PAGAMENTO_COMISSAO, '%d/%m/%Y') DATA_PAGAMENTO_COMISSAO" => "",
            ], null,
            "INNER JOIN REF_REPRESENTANTE ref ON ref.CODI = creditoRepresentante.CODI_REFERENCIA
         INNER JOIN cliente c ON c.codigo = creditoRepresentante.CODI_CLIENTE
         INNER JOIN unidade u ON u.codigo = creditoRepresentante.CODI_REPRESENTANTE"
            , $where)[0];

        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $verificaFechamento = new Model();
        $whereFechamento = "codigo_referencia = {$creditoRepresentante['CODI_REFERENCIA']} and codigo_revenda = {$creditoRepresentante['codigoUnidade']}";

        $resultFechamento = $verificaFechamento->read(null, null, 'fechamentoComissao', null, $whereFechamento);

        if (count($resultFechamento) > 0)
        {

            $gestorsession = new GestorSession();
            $url = $_SERVER['HTTP_REFERER'];
            $gestorsession->flash('erro', "Não é possível realizar a edição de crédito para essa Revenda com essa Referência, já foi fechado o controle de comissão com a referência informada")->location($url);
        }
        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

        $dados['creditoRepresentante'] = $creditoRepresentante;

        $referencia = new refRepresentantesModel();
        $dados['referencia'] = $referencia->getCodigoReferenciaGestor(date('Y-m-d', strtotime('- 2 month')), 15);

        $unidade = new unidadeModel();
        $dados['unidades'] = $unidade->consultaUnidade(null, null, null, null, null, null, null, null);

        $this->view('Gestor/creditosRepresentantes/editar', $dados);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        try
        {

            if (empty($_POST['codigo_referencia']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo de referência vazio", 4000)->camposErros(['data_referencia',])->toastShow();
                exit;
            }
            if (empty($_POST['codigo_unidade']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo de unidade vazio", 4000)->camposErros(['nome_unidade',])->toastShow();
                exit;
            }
            if (empty($_POST['codigo_cliente']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo nome do cliente vazio", 4000)->camposErros(['nome_cliente',])->toastShow();
                exit;
            }
            if (empty($_POST['origemCredito']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo Origem de credito vazio", 4000)->camposErros(['origemCredito',])->toastShow();
                exit;
            }
            if (empty($_POST['dateVencimento']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo data da vencimento vazio", 4000)->camposErros(['dateVencimento'])->toastShow();
                exit;
            }
            if (empty($_POST['dataBaixa']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo data da baixa vazio", 4000)->camposErros(['dataBaixa'])->toastShow();
                exit;
            }
            if (empty($_POST['valorTotal']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo valor está vazio", 4000)->camposErros(['valorTotal'])->toastShow();
                exit;
            }

            $creditos = new creditoRepresentanteModel();

            $conversor = new conversaoHelper();
            $valorUnitario = ((float)$conversor->Moeda($_POST['valorTotal']));
            $arrDados = [
                "CODI_REFERENCIA" => $_POST['codigo_referencia'],
                "CODI_REPRESENTANTE" => $_POST['codigo_unidade'],
                "CODI_CLIENTE" => $_POST['codigo_cliente'],
                "DATA_EMISSAO" => date('Y-m-d H:i:s'),
                "DATA_VENCIMENTO" => conversaoHelper::convDataAmericano($_POST['dateVencimento']),
                "DATA_PAGAMENTO_COMISSAO" => conversaoHelper::convDataAmericano($_POST['dataBaixa']),
                "VALORTOTAL" => $valorUnitario,
                "CODI_ORIGEM_CREDITO" => $_POST['origemCredito'],
                "INFORMACOES_DIVERSAS" => $_POST['informacoesDiversas'],
            ];

            $where = "CODI = " . $this->GetParam('codigo');

            $creditos->update(null, $arrDados, $where);

            $referer = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', "Registro editado com sucesso")->redirect($referer)->toastShow();

        }
        catch (Exception $e)
        {

            echo $gestorsession->toastErro('Erro', "Não foi possível editar o registro informado")->redirect($referer)->toastShow();
        }
    }

    public function limiteCredito()
    {
        try
        {

            $model = new Model();
            $resultado = $model->read(null, ['codigo' => '', 'descricao nome' => ''], 'origemDeCredito', null, null, null, null, null);

            echo json_encode($resultado);

        }
        catch (\Throwable $th)
        {
            echo json_encode([]);
        }

    }

    public function excluir()
    {
        $gestorsession = new GestorSession();

        try
        {

            $codigo = $this->GetParam('codigo');
            ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
            $creditos = new creditoRepresentanteModel();
            $whereCodigoC = " CODI = {$codigo}";
            $resultadoFechamento = $creditos->read(null, null, null, null, $whereCodigoC)[0];

            $verificaFechamento = new Model();
            $whereFechamento = " codigo_referencia = {$resultadoFechamento['CODI_REFERENCIA']} and codigo_revenda = {$resultadoFechamento['CODI_REPRESENTANTE']}";
            $resultFechamento = $verificaFechamento->read(null, null, 'fechamentoComissao', null, $whereFechamento);

            if (count($resultFechamento) > 0)
            {
                $gestorsession = new GestorSession();
                $url = $_SERVER['HTTP_REFERER'];
                echo $gestorsession->toastErro('Erro', 'Não é possível realizar a exclusão de crédito para essa Revenda com essa Referência, já foi fechado o controle de comissão com a referência informada', 10000)->redirect($url)->toastShow();
                exit;
            }
            ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

            $debitos = new creditoRepresentanteModel();
            $debitos->delete("CODI = {$codigo}");
            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', "Registro excluido com sucesso")->redirect($url)->toastShow();

        }
        catch (Exception $e)
        {
            echo $gestorsession->toastErro('error', "Não foi possível excluir este registro")->toastShow();
        }
    }

    public function relatoriosCreditos()
    {

        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $dados['referencia'] = [];

        $where = "creditoRepresentante.CODI > 0";

        if ($filtro['referencia'] != '')
        {

            $referencia = new refRepresentantesModel();
            $dados['referencia'] = $referencia->getReferencia($filtro['referencia']);

            $where .= " and creditoRepresentante.CODI_REFERENCIA = " . $filtro['referencia'];
        }

        if ($filtro['revenda'] != '')
        {

            $where .= " and creditoRepresentante.CODI_REPRESENTANTE = " . $filtro['revenda'];
        }
        else
        {

            $where .= " and creditoRepresentante.CODI_REPRESENTANTE != 1 ";
        }

        $creditos = new creditoRepresentanteModel();

        $dados['resultado'] = $creditos->creditoRelatorio($where);

        $this->view('Gestor/creditosRepresentantes/relatorioCreditoRevenda', $dados);

    }

}