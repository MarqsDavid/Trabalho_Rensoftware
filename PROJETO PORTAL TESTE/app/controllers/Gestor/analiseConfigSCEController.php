<?php

// Ricardo Santos
// 10/03/2021
class analiseConfigSCE extends Controller
{
    public function index_Action()
    {
        $_ = null;
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $dataInicio = ($filtro['de'] ? conversaoHelper::convDataAmericano($filtro['de']) : date('2021-01-01'));
        $dataFim = ($filtro['ate'] ? conversaoHelper::convDataAmericano($filtro['ate']) : date('Y-m-t'));

        $conversao = new conversaoHelper();

        $where = "EMPRESA.CODIGO > 0";

        if ($filtro['nome'] != '')
        {
            $verificaInteiro = $conversao->isInt($filtro['nome']);
            if ($verificaInteiro)
            {
                $filtrofiltroInt = $conversao->soNumero($filtro['nome']);
                $where .= " and EMPRESA.CNPJ = {$filtrofiltroInt}";
            }
            elseif (is_string($filtro['nome']))
            {
                $nomeClienteBusca = addslashes(trim($filtro['nome']));
                $where .= " and (EMPRESA.NOME like '%{$nomeClienteBusca}%' or EMPRESA.RAZAO like '%{$nomeClienteBusca}%' or EMPRESA.EMAIL like '{$nomeClienteBusca}'";

                $filtrofiltro = $conversao->soNumero($filtro['nome']);
                if ($filtrofiltro != '')
                {
                    $where .= " or EMPRESA.CNPJ like '%{$filtrofiltro}%'";
                }
                $where .= ")";
            }
        }

        if ($filtro['existente'] != '')
        {
            if ($filtro['existente'] == '0')
            {
                $where .= " and EMPRESA.EXISTENTE = 0";
            }
            else
            {
                if ($filtro['situacao'] != '')
                {
                    if ($filtro['situacao'] == '1')
                    {
                        $where .= " and EMPRESA.SITUACAO = 1";
                    }
                    else
                    {
                        $where .= " and (EMPRESA.SITUACAO = 0 or EMPRESA.SITUACAO = 2)";
                    }
                }
            }
        }
        else
        {
            if ($filtro['situacao'] != '')
            {
                if ($filtro['situacao'] == '1')
                {
                    $where .= " and EMPRESA.SITUACAO = 1";
                }
                else
                {
                    $where .= " and (EMPRESA.SITUACAO = 0 or EMPRESA.SITUACAO = 2)";
                }
            }
        }

        if ($filtro['statusContato'] != '')
        {
            $where .= " and EMPRESA.statusContato = {$filtro['statusContato']}";
        }

        if ($filtro['uf'] != '')
        {
            $where .= " and EMPRESA.ESTADO = '{$filtro['uf']}'";
        }

        if ($filtro['cidade'] != '')
        {
            $where .= " and EMPRESA.CIDADE = '{$filtro['cidade']}'";
        }

        if (!empty($filtro["cnpjLicenca"]))
        {
            $where .= " and EMPRESA.CNPJ_SERVIDOR_LICENCA LIKE '%" .  $filtrofiltro = $conversao->soNumero($filtro['cnpjLicenca']) . "%'";
        }

        $where .= " and date(EMPRESA.DATA_ATUALIZACAO) between '{$dataInicio}' and '{$dataFim}'";

        $analiseConfigSCE = new analiseConfigSCEModel();
        $data['empresa'] = $analiseConfigSCE->index(
            $_, 
            [
                "EMPRESA.*" => "",
                "observacaoEmpresa.*" => "",
                "observacaoEmpresa.codigo as codigoObs" => "",
            ], 
            'EMPRESA',
            "left join observacaoEmpresa on observacaoEmpresa.codigo_empresa = EMPRESA.CODIGO",
            $where, $_,
            "EMPRESA.DATA_ATUALIZACAO desc"
        );

        $resCounter = $analiseConfigSCE->read($_, ["count(*) as contador" => "",], 'EMPRESA', $_, $where);
        $data['resCounter'] = $resCounter[0]['contador'];

        $data['resUF'] = $analiseConfigSCE->read($_, ['ESTADO' => ''], "EMPRESA", $_, $_, "group by ESTADO");
        $data['resCidade'] = $analiseConfigSCE->read($_, ['CIDADE' => ''], "EMPRESA", $_, $_, "group by CIDADE");

        $this->view('Gestor/analiseConfigureSCE/index', $data);
    }

    public function atualizarDescricao()
    {
        $_ = null;
        $gestorsession = new GestorSession();
        $location = $_SERVER['HTTP_REFERER'];

        $errors = [];
        $fields = ['codigoEmpresa', 'descricao',];

        foreach ($fields as $key => $value)
        {
            if (empty($_POST[$value]))
            {
                $errors[] = $value;
            }
        }

        if (count($errors) > 0)
        {
            echo $gestorsession->toastErro('erro', 'Verifique todos os campo e tente novamente', 10000)->toastShow();
            exit;
        }

        try
        {
            $model = new analiseConfigSCEModel();

            $situacaoContato = ($_POST['situacaoContato']) ? $_POST['situacaoContato'] : 0;
            $model->update('EMPRESA', ['statusContato' => $situacaoContato,],
                "CODIGO = {$_POST['codigoEmpresa']}");

            $resOBS = $model->read($_, $_, 'observacaoEmpresa', $_, "codigo_empresa = {$_POST['codigoEmpresa']}");

            if (count($resOBS) > 0)
            {
                $model->update('observacaoEmpresa', [
                    "observacao" => $_POST['descricao'],
                    "nomeUsuario" => $_SESSION['dataEntidade'][0]['nome'],
                    "data_cad" => date('Y-m-d'),
                ], "codigo_empresa = {$_POST['codigoEmpresa']}");
            }
            else
            {
                $model->insert('observacaoEmpresa', [
                    "codigo_empresa" => $_POST['codigoEmpresa'],
                    "observacao" => $_POST['descricao'],
                    "nomeUsuario" => $_SESSION['dataEntidade'][0]['nome'],
                    "data_cad" => date('Y-m-d'),
                ]);
            }

            echo $gestorsession->toastSucesso('Sucesso', 'Informação do cliente editada com sucesso')->redirect($location)->toastShow();
        }
        catch (\Exception $e)
        {
            echo $gestorsession->toastErro('erro', 'Tente novamente', 10000)->toastShow();
        }
    }

    public function visualizar()
    {
        $analiseConfigSCE = new analiseConfigSCEModel();
        $codigo = $this->GetParam('codigo');
        $where = "CODIGO = {$codigo}";
        $data['empresa'] = $analiseConfigSCE->get($where);
        $this->view('Gestor/analiseConfigureSCE/empresa', $data);
    }

    public function localizacao()
    {
        $analiseConfigSCE = new analiseConfigSCEModel();
        $codigo = $this->GetParam('codigo');
        $where = "CODIGO = {$codigo}";
        $data['empresa'] = $analiseConfigSCE->get($where);
        $this->view('Gestor/analiseConfigureSCE/localizacaoEmpresa', $data);
    }

    public function getEstatus()
    {
        $analiseConfigSCE = new analiseConfigSCEModel();
        $response = $analiseConfigSCE->estatus();
        echo json_encode($response);
    }

    public function getValor()
    {
        $analiseConfigSCE = new analiseConfigSCEModel();
        $response = $analiseConfigSCE->valor();
        echo json_encode($response);
    }

    public function parametros()
    {
        $_ = null;

        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $conversao = new conversaoHelper();

        $where = "CODIGO_SCE > 0";

        if ($filtro['cnpj'] != '')
        {
            $cnpjInteiro = $conversao->isInt($filtro['cnpj']);
            if ($cnpjInteiro)
            {
                $where .= " and CNPJ = '{$filtro['cnpj']}'";
            }
            else
            {
                $nomeTrim = trim($filtro['cnpj']);
                $where .= " and (CNPJ like '%{$nomeTrim}%' or RAZAO like '%{$nomeTrim}%' )";
            }
        }

        if ($filtro['estatus'] != '')
        {
            $where .= " and estatus = '{$filtro['estatus']}'";
        }

        if ($filtro['nome'] != '')
        {
            $verificaInteiro = $conversao->isInt($filtro['nome']);
            if ($verificaInteiro)
            {
                $filtrofiltroInt = $conversao->soNumero($filtro['nome']);
                $where .= " and CODIGO_SCE = {$filtrofiltroInt}";
            }
            elseif (is_string($filtro['nome']))
            {
                $nomeClienteBusca = addslashes(trim($filtro['nome']));
                $where .= " and (DESCDETALHADA like '%{$nomeClienteBusca}%' or DESCINTERNA like '%{$nomeClienteBusca}%')";
            }
        }

        $analiseConfigSCE = new analiseConfigSCEModel();

        $data['parametros'] = $analiseConfigSCE->index($_, $_, 'PARAMETROS2', $_, $where);
        $this->view('Gestor/analiseConfigureSCE/parametros', $data);
    }

    public function configuracoes()
    {
        $_ = null;

        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $conversao = new conversaoHelper();

        $where = "CODIGO_SCE > 0";

        if ($filtro['cnpj'] != '')
        {
            $cnpjInteiro = $conversao->isInt($filtro['cnpj']);
            if ($cnpjInteiro)
            {
                $where .= " and CNPJ = '{$filtro['cnpj']}'";
            }
            else
            {
                $nomeTrim = trim($filtro['cnpj']);
                $where .= " and (CNPJ like '%{$nomeTrim}%' or RAZAO like '%{$nomeTrim}%' )";
            }
        }

        if (isset($filtro['valor']) && $filtro['valor'] != '-1')
        {
            if ($filtro['valor'] == 'sim')
            {
                $where .= " and UPPER(VALOR1) = 'SIM'";
            }
            elseif ($filtro['valor'] == 'nao')
            {
                $where .= " and UPPER(VALOR1) = 'NAO'";
            }
            else
            {
                $where .= " and UPPER(VALOR1) not in('SIM','NAO')";
            }
        }

        if ($filtro['nome'] != '')
        {
            $verificaInteiro = $conversao->isInt($filtro['nome']);
            if ($verificaInteiro)
            {
                $filtrofiltroInt = $conversao->soNumero($filtro['nome']);
                $where .= " and CODIGO_SCE = {$filtrofiltroInt}";
            }
            elseif (is_string($filtro['nome']))
            {
                $nomeClienteBusca = addslashes(trim($filtro['nome']));
                $where .= " and (BREVEDESCRITIVO like '%{$nomeClienteBusca}%' or CHAVE like '%{$nomeClienteBusca}%')";
            }
        }

        $analiseConfigSCE = new analiseConfigSCEModel();

        $data['configuracoes'] = $analiseConfigSCE->index($_, $_, 'CONFIGURACOES', $_, $where);
        $this->view('Gestor/analiseConfigureSCE/configuracoes', $data);
    }
}