<?php

class debitosRepresentantes extends Controller
{

    public function index_Action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = 'dr.CODI > 0';

        if ($filtro['referencia'] != '')
        {
            $where .= ' and dr.CODI_REFERENCIA = ' . $filtro['referencia'];
        }

        if ($filtro['revendas'] != '')
        {
            $where .= ' and dr.CODI_REPRESENTANTE = ' . $filtro['revendas'];
        }
        else
        {

            $where .= ' and dr.CODI_REPRESENTANTE != 1';
        }

        $debitosRepresentantes = new debitoRepresentanteModel();
        $dados['listarDebitos'] = $debitosRepresentantes->listaDebitoGestor($where, 25);

        $referencia = new refRepresentantesModel();
        $dados['referencia'] = $referencia->getCodigoReferenciaGestor(date('Y-m-d', strtotime('- 2 month')), 15);

        $unidade = new unidadeModel();
        $dados['unidades'] = $unidade->consultaUnidade(null, null, null, null, null, null, null, null);

        $this->view('Gestor/debitosRepresentantes/index', $dados);
    }

    public function baixarMultiplos()
    {
        $gestorsession = new GestorSession();
        try
        {

            if ($_POST['idBaixar'] && count($_POST['idBaixar']) > 0)
            {

                $listaCodigo = implode($_POST['idBaixar'], ',');

                if ($listaCodigo != '')
                {

                    $where = "CODI in({$listaCodigo})";
                    $debitosRepresentantes = new debitoRepresentanteModel();
                    $debitosRepresentantes->update(null, [
                        'DATA_DESCONTO_COMISSAO' => date('Y-m-d H:i:s'),
                    ], $where);

                    echo $gestorsession->toastSucesso('Sucesso', "Baixa realizada com sucesso")->redirect($_SERVER['HTTP_REFERER'])->toastShow();
                }
            }
        }
        catch (Exception $e)
        {

            echo $gestorsession->toastErro('Atenção', "Não foi possível realizar a operação atual", 8000)->toastShow();
            exit;
        }
    }

    public function novo()
    {
        $referencia = new refRepresentantesModel();
        $dados['referencia'] = $referencia->getCodigoReferenciaGestor(date('Y-m-d', strtotime('- 2 month')), 15);

        $unidade = new unidadeModel();
        $dados['unidades'] = $unidade->consultaUnidade(null, null, null, null, null, null, null, null);
        $this->view('Gestor/debitosRepresentantes/novo', $dados);
    }

    public function getEstadosSigla()
    {
        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, ['sigla as codigo' => '', 'nome' => '',], null, null, null, null, null, null);
        echo json_encode($listaEstado);
    }

    public function getCidades()
    {
        $uf = $this->GetParam('uf');
        $cidadeModel = new cidadeModel();
        $listacidade = $cidadeModel->consultaCidade(null, ['cidade.nome as codigo' => '', 'cidade.nome' => ''], null, "inner join uf on uf.codigo = cidade.codigo_uf", "uf.sigla = '{$uf}'");
        echo json_encode($listacidade);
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
            if (empty($_POST['nomeCliente']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo nome do cliente vazio", 4000)->camposErros(['nomeCliente',])->toastShow();
                exit;
            }
            $validaCnpjCpfResponsavel = new validaCnpjCpfHelper($_POST['cpfCnpj']);
            if ($validaCnpjCpfResponsavel->valida() != true)
            {
                echo $gestorsession->toastErro('Atenção', "O campo CPF/CNPJ está inválido", 4000)->camposErros(['cpfCnpj',])->toastShow();
                exit;
            }
            if (empty($_POST['cpfCnpj']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo CPF/CNPJ vazio", 4000)->camposErros(['cpfCnpj',])->toastShow();
                exit;
            }
            if (empty($_POST['estado']) || empty($_POST['cidade']))
            {
                echo $gestorsession->toastErro('Atenção', "Verifique a cidade ou o estado", 4000)->camposErros(['estado', 'cidade'])->toastShow();
                exit;
            }
            if (empty($_POST['dateVencimento']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo data da vencimento vazio", 4000)->camposErros(['dateVencimento'])->toastShow();
                exit;
            }
            if (empty($_POST['valorUnitario']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo valor está vazio", 4000)->camposErros(['valorUnitario'])->toastShow();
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
                echo $gestorsession->toastErro('Atenção', "Não é possível realizar um lançamento de débito para essa Revenda com essa Referência, já foi fechado o controle de comissão com a referência informada", 15000)->toastShow();
                exit;
            }

            $debitos = new debitoRepresentanteModel();

            $conversor = new conversaoHelper();
            $valorUnitario = ((float)$conversor->Moeda($_POST['valorUnitario']));
            $arrDados = [
                'CODI_REFERENCIA' => $_POST['codigo_referencia'],
                'CODI_REPRESENTANTE' => $_POST['codigo_unidade'],
                'NOMECLIENTE' => $_POST['nomeCliente'],
                'CNPJ' => $_POST['cpfCnpj'],
                'TIPOPESSOA' => isset($_POST['pessoaJuridica']) ? 'J' : 'F',
                'CIDADE' => $_POST['cidade'],
                'UF' => $_POST['estado'],
                'INFORMACOES' => $_POST['informacoesDiversas'],
                'DATAEMISSAO' => date('Y-m-d'),
                'DATAVENCIMENTO' => conversaoHelper::convDataAmericano($_POST['dateVencimento']),
                'QUANTIDADELICENCAS' => 1,
                'VALORUNITARIO' => $valorUnitario,
                'VALORTOTAL' => $valorUnitario,
                'TIPOLICENCA' => $_POST['tipoLicenca'],
                'TIPODEBITO' => $_POST['tipoDebito'],
                'USUARIO' => $_SESSION['dataEntidade'][0]['nome'],
            ];

            $debitos->insert(null, $arrDados);

            echo $gestorsession->toastSucesso('Sucesso', "Registro cadastrado com sucesso")->redirect('/Gestor/debitosRepresentantes/index/' . date('Y') . '/142')->toastShow();

        }
        catch (Exception $e)
        {
            echo $gestorsession->toastErro('Erro', "Não foi possível cadastrar o registro informado")->redirect('/Gestor/debitosRepresentantes/index/' . date('Y') . '/142')->toastShow();
        }
    }

    public function editar()
    {
        $debitosRepresentantes = new debitoRepresentanteModel();

        $codigo = $this->GetParam('codigo');
        $where = "debitoRepresentante.CODI = {$codigo}";

        $debitoRepresentante = $debitosRepresentantes->editarDebitosGestor($where)[0];

        $verificaFechamento = new Model();
        $whereFechamento = " codigo_referencia = {$debitoRepresentante['CODI_REFERENCIA']} and codigo_revenda = {$debitoRepresentante['CODI_REPRESENTANTE']}";
        $resultFechamento = $verificaFechamento->read(null, null, 'fechamentoComissao', null, $whereFechamento);

        if (count($resultFechamento) > 0)
        {

            $gestorsession = new GestorSession();
            $url = $_SERVER['HTTP_REFERER'];
            $gestorsession->flash('erro', "Não é possível realizar a edição de débito para essa Revenda com essa Referência, já foi fechado o controle de comissão com a referência informada")->location($url);
        }

        $dados['debitoRepresentante'] = $debitoRepresentante;
        $referencia = new refRepresentantesModel();
        $dados['referencia'] = $referencia->getCodigoReferenciaGestor(date('Y-m-d', strtotime('- 2 month')), 15);

        $unidade = new unidadeModel();
        $dados['unidades'] = $unidade->consultaUnidade(null, null, null, null, null, null, null, null);

        $this->view('Gestor/debitosRepresentantes/editar', $dados);
    }

    public function selecionarUnidadeRevenda()
    {
        $conversao = new conversaoHelper();
        $codigoParametro = trim($_POST['codigoParametro']);

        $where .= "unidade.codigo > 0 and unidade.status = 1";
        if ($codigoParametro != 'TodasUnidades')
        {
            $where .= " and (unidade.nome like '{$codigoParametro}%' OR LIMPA_CPF_CNPJ(unidade.cnpjCpf) = " . intval($conversao->soNumero($codigoParametro)) . ")";
        }

        $unidade = new unidadeModel();
        $resultado = $unidade->consultaUnidadeAll(null, null, null, null, $where);
        echo json_encode($resultado);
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
            if (empty($_POST['nomeCliente']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo nome do cliente vazio", 4000)->camposErros(['nomeCliente',])->toastShow();
                exit;
            }
            $validaCnpjCpfResponsavel = new validaCnpjCpfHelper($_POST['cpfCnpj']);
            if ($validaCnpjCpfResponsavel->valida() != true)
            {
                echo $gestorsession->toastErro('Atenção', "O campo CPF/CNPJ está inválido", 4000)->camposErros(['cpfCnpj',])->toastShow();
                exit;
            }
            if (empty($_POST['cpfCnpj']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo CPF/CNPJ vazio", 4000)->camposErros(['cpfCnpj',])->toastShow();
                exit;
            }
            if (empty($_POST['estado']) || empty($_POST['cidade']))
            {
                echo $gestorsession->toastErro('Atenção', "Verifique a cidade ou o estado", 4000)->camposErros(['estado', 'cidade'])->toastShow();
                exit;
            }
            if (empty($_POST['dateVencimento']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo data da vencimento vazio", 4000)->camposErros(['dateVencimento'])->toastShow();
                exit;
            }
            if (empty($_POST['valorUnitario']))
            {
                echo $gestorsession->toastErro('Atenção', "Campo valor está vazio", 4000)->camposErros(['valorUnitario'])->toastShow();
                exit;
            }

            $debitos = new debitoRepresentanteModel();

            $codigo = $this->GetParam('codigo');
            $where = "CODI = {$codigo}";

            $conversor = new conversaoHelper();
            $valorUnitario = ((float)$conversor->Moeda($_POST['valorUnitario']));
            $arrDados = [
                'CODI_REFERENCIA' => $_POST['codigo_referencia'],
                'CODI_REPRESENTANTE' => $_POST['codigo_unidade'],
                'NOMECLIENTE' => $_POST['nomeCliente'],
                'CNPJ' => $_POST['cpfCnpj'],
                'TIPOPESSOA' => isset($_POST['pessoaJuridica']) ? 'J' : 'F',
                'CIDADE' => $_POST['cidade'],
                'UF' => $_POST['estado'],
                'INFORMACOES' => $_POST['informacoesDiversas'],
                'DATAVENCIMENTO' => conversaoHelper::convDataAmericano($_POST['dateVencimento']),
                'VALORUNITARIO' => $valorUnitario,
                'VALORTOTAL' => $valorUnitario,
                'TIPOLICENCA' => $_POST['tipoLicenca'],
                'TIPODEBITO' => $_POST['tipoDebito'],
            ];

            $debitos->update(null, $arrDados, $where);

            echo $gestorsession->toastSucesso('Sucesso', "Registro editado com sucesso")->redirect('/Gestor/debitosRepresentantes/index/' . date('Y') . '/142')->toastShow();

        }
        catch (Exception $e)
        {
            echo $gestorsession->toastErro('Erro', "Não foi possível editar o registro informado")->redirect('/Gestor/debitosRepresentantes/index/' . date('Y') . '/142')->toastShow();
        }
    }

    public function excluir()
    {
        $gestorsession = new GestorSession();

        try
        {

            $codigo = $this->GetParam('codigo');
            $debitos = new debitoRepresentanteModel();
            $whereCodigoD = " CODI = {$codigo}";
            $resultadoFechamento = $debitos->read(null, null, null, null, $whereCodigoD)[0];

            $verificaFechamento = new Model();
            $whereFechamento = " codigo_referencia = {$resultadoFechamento['CODI_REFERENCIA']} and codigo_revenda = {$resultadoFechamento['CODI_REPRESENTANTE']}";
            $resultFechamento = $verificaFechamento->read(null, null, 'fechamentoComissao', null, $whereFechamento);

            if (count($resultFechamento) > 0)
            {
                $gestorsession = new GestorSession();
                $url = $_SERVER['HTTP_REFERER'];
                echo $gestorsession->toastErro('Erro', 'Não é possível realizar a exclusão de débito para essa Revenda com essa Referência, já foi fechado o controle de comissão com a referência informada', 10000)->redirect($url)->toastShow();
                exit;
            }

            $debitos->delete("CODI = {$codigo}");
            $url = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', "Registro excluido com sucesso")->redirect($url)->toastShow();

        }
        catch (Exception $e)
        {
            echo $gestorsession->toastErro('error', "Não foi possível excluir este registro")->toastShow();
        }
    }

    public function relatoriosDebitos()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $dados['referencia'] = [];

        $where = "debitoRepresentante.CODI > 0";

        if ($filtro['referencia'] != '')
        {

            $referencia = new refRepresentantesModel();
            $dados['referencia'] = $referencia->getReferencia($filtro['referencia']);

            $where .= " and ref.CODI = " . $filtro['referencia'];
        }

        if ($filtro['revenda'] != '')
        {

            $where .= " and u.codigo = " . $filtro['revenda'];
        }
        else
        {

            $where .= " and u.codigo != 1";
        }

        $debitos = new debitoRepresentanteModel();

        $dados['resultado'] = $debitos->debitoRelatorio($where);

        $this->view('Gestor/debitosRepresentantes/relatorioDebitoRevenda', $dados);
    }
}