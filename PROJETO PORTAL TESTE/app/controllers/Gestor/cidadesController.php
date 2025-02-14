<?php

class cidades extends Controller
{

    public function index_Action()
    {
        $cidades = new cidadesGestorModel();
        $conversao = new conversaoHelper();
        $filtroCidades = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $wherePadrao = "cidade.codigo";

        if ($filtroCidades['nome'] != '')
        {

            if ($conversao->isInt($filtroCidades['nome']))
            {

                $filtroCidadeInt = $conversao->soNumero($filtroCidades['nome']);
                $wherePadrao .= " and cidade.codigo = " . $filtroCidadeInt;

            }
            else if (is_string($filtroCidades['nome']))
            {

                $caracteres = explode(' ', trim($filtroCidades["nome"]));
                $whereFTemp = '';

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "cidade.nome LIKE '%" . addslashes($caractere) . "%'";
                }
                $wherePadrao .= " and (" . implode(' and ', $whereFTemp) . " or cidade.nome LIKE '%" . trim($filtroCidades['nome']) . "%') or uf.nome like '%" . trim($filtroCidades['nome']) . "%' or uf.regiao like '%" . trim($filtroCidades['nome']) . "%' or uf.sigla like '%" . trim($filtroCidades['nome']) . "%'";
            }
        }

        $dados['listaCidades'] = $cidades->consultaCidadeListar(null, null, null, null, $wherePadrao, null, "cidade.codigo asc", 25);
        $this->view('Gestor/cidades/index', $dados);
    }

    public function novo()
    {
        $this->view('Gestor/cidades/novo');
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['cidadeGestor']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Cidade está vazio", 2000)->camposErros(['cidadeGestor',])->toastShow();
            exit;
        }

        if (empty($_POST['estadoGestor']))
        {
            echo $gestorsession->toastErro('Atenção', "Selecione um Estado", 2000)->camposErros(['estadoGestor',])->toastShow();
            exit;
        }

        try
        {

            $cidades = new cidadesGestorModel();
            $codigoCidadeMax = $this->codigoMax('cidade') + 1;
            $cidades->insert(null, [
                    'codigo' => $codigoCidadeMax,
                    'nome' => $_POST['cidadeGestor'],
                    'codigo_uf' => $_POST['estadoGestor'],
                ]
            );

            $url = $this->getEstadoUrl('/cidades/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro cadastrado com sucesso!")->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $cidades->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $cidades->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function ajaxEditar()
    {
        $codigo = $_POST['codigoParametro'];
        $cidade = new cidadesGestorModel();

        $wherePadrao = "cidade.codigo = {$codigo}";
        $cidadeResultado = $cidade->getCidadeEditar(null, null, null, null, $wherePadrao, null, null, null)[0];
        echo json_encode($cidadeResultado);

    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $codigoCidade = $_POST['idCidade'];

        if (empty($_POST['nomeCidade']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Cidade está vazio", 2000)->camposErros(['cidadeGestor',])->toastShow();
            exit;
        }

        if (empty($_POST['idEstadoCidade']))
        {
            echo $gestorsession->toastErro('Atenção', "Selecione um Estado", 2000)->camposErros(['estadoGestor',])->toastShow();
            exit;
        }

        try
        {

            $cidade = new cidadesGestorModel();
            $cidade->update(null, [
                'nome' => $_POST['nomeCidade'],
                'codigo_uf' => $_POST['idEstadoCidade'],
            ], "codigo = " . $codigoCidade);

            $url = $this->getEstadoUrl('/cidades/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro editado com sucesso!")->redirect($url)->toastShow();
            exit;

        }
        catch (PDOException $e)
        {
            $cidade->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $cidade->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $ver = new verificaModel();
        $codigoCidade = $this->getParam('codigo');

        // verificando se não tem vinculo de alguma tabela com cidades
        $verificaCliente = $ver->DadosVerifica('cliente', 'cidade_codigo = ' . $codigoCidade);
        $verificaFuncionario = $ver->DadosVerifica('funcionario', 'codigo_cidade = ' . $codigoCidade);
        $verificaUnidade = $ver->DadosVerifica('unidade', 'codCidade = ' . $codigoCidade);
        $verificaOutraEntidade = $ver->DadosVerifica('outraEntidade', 'codCidade = ' . $codigoCidade);
        $verificaProspect = $ver->DadosVerifica('prospect', 'cidade_codigo = ' . $codigoCidade);
        $verificaContabil = $ver->DadosVerifica('contabilidade', 'codCidade = ' . $codigoCidade);
        $verificaContabilidade_teste = $ver->DadosVerifica('contabilidade_teste', 'codCidade = ' . $codigoCidade);
        $verificaParceiro = $ver->DadosVerifica('parceiro', 'codCidade = ' . $codigoCidade);
        $verificaCmmk_lead = $ver->DadosVerifica('cmmk_lead', 'codigo_cidade = ' . $codigoCidade);
        $verificaContato = $ver->DadosVerifica('contato', 'codigo_cidade = ' . $codigoCidade);
        $verificaLiberaAplicativoCidade = $ver->DadosVerifica('liberaAplicativoCidade', 'codigo_cidade = ' . $codigoCidade);
        $verificaResponsavelProspect = $ver->DadosVerifica('responsavelProspect', 'codigo_cidade = ' . $codigoCidade);

        if ($verificaCliente)
        {
            echo $gestorsession->toastErro('Sucesso', 'Esta cidade está atribuida em Clientes', 2000)->toastShow();
            exit;
        }
        if ($verificaFuncionario)
        {
            echo $gestorsession->toastErro('Sucesso', 'Esta cidade está atribuida em Funcionários', 2000)->toastShow();
            exit;
        }
        if ($verificaUnidade)
        {
            echo $gestorsession->toastErro('Sucesso', 'Esta cidade está atribuida em Unidades / Revendas', 2000)->toastShow();
            exit;
        }
        if ($verificaOutraEntidade)
        {
            echo $gestorsession->toastErro('Sucesso', 'Esta cidade está atribuida em outra Entidade', 2000)->toastShow();
            exit;
        }
        if ($verificaProspect)
        {
            echo $gestorsession->toastErro('Sucesso', 'Esta cidade está atribuida em Prospect', 2000)->toastShow();
            exit;
        }
        if ($verificaContabil)
        {
            echo $gestorsession->toastErro('Sucesso', 'Esta cidade está atribuida em Comtabilidade', 2000)->toastShow();
            exit;
        }
        if ($verificaContabilidade_teste)
        {
            echo $gestorsession->toastErro('Sucesso', 'Esta cidade está atribuida em Contabilidade de Teste', 2000)->toastShow();
            exit;
        }
        if ($verificaParceiro)
        {
            echo $gestorsession->toastErro('Sucesso', 'Esta cidade está atribuida em Parceiros', 2000)->toastShow();
            exit;
        }
        if ($verificaCmmk_lead)
        {
            echo $gestorsession->toastErro('Sucesso', 'Esta cidade está atribuida em Lead', 2000)->toastShow();
            exit;
        }
        if ($verificaContato)
        {
            echo $gestorsession->toastErro('Sucesso', 'Esta cidade está atribuida em Contatos', 2000)->toastShow();
            exit;
        }
        if ($verificaLiberaAplicativoCidade)
        {
            echo $gestorsession->toastErro('Sucesso', 'Esta cidade está atribuida em Aplicativos', 2000)->toastShow();
            exit;
        }
        if ($verificaResponsavelProspect)
        {
            echo $gestorsession->toastErro('Sucesso', 'Esta cidade está atribuida em Prospect', 2000)->toastShow();
            exit;
        }

        try
        {

            $cidade = new cidadesGestorModel();
            $cidade->delete("codigo = " . $codigoCidade);
            $url = $this->getEstadoUrl('/cidades/index_action');
            echo $gestorsession->toastSucesso('Sucesso', 'Registro excluido com sucesso!')->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $cidade->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $cidade->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }

    }
}