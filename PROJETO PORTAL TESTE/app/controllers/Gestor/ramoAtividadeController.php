<?php

class ramoAtividade extends Controller
{

    public function index_Action()
    {
        $conversao = new conversaoHelper();
        $filtroRamoAtividade = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $wherePadrao = "ramoAtividade.codigo";

        if ($filtroRamoAtividade['nome'] != '')
        {

            if ($conversao->isInt($filtroRamoAtividade['nome']))
            {

                $filtroRamoAtividadeInt = $conversao->soNumero($filtroRamoAtividade['nome']);
                $wherePadrao .= " and ramoAtividade.codigo = " . $filtroRamoAtividadeInt;

            }
            else if (is_string($filtroRamoAtividade['nome']))
            {

                $caracteres = explode(' ', trim($filtroRamoAtividade["nome"]));
                $whereFTemp = '';

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "ramoAtividade.nome LIKE '%" . addslashes($caractere) . "%'";
                }
                $wherePadrao .= " and (" . implode(' and ', $whereFTemp) . " or ramoAtividade.nome LIKE '%" . trim($filtroRamoAtividade['nome']) . "%')";
            }
        }

        $ramoAtividades = new ramoAtividadeGestorModel();
        $dados['ramosAtividades'] = $ramoAtividades->consultaRamoAtividade(null, null, null, null, $wherePadrao, null, null, 25);
        $this->view('Gestor/ramoAtividade/index', $dados);
    }

    public function novo()
    {
        $this->view('Gestor/ramoAtividade/novo');
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['nomeRamoAtividade']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 2000)->camposErros(['nomeRamoAtividade',])->toastShow();
            exit;
        }

        try
        {

            $ramoAtividades = new ramoAtividadeGestorModel();
            $codigoRamoAtividadeMax = $this->codigoMax('ramoAtividade') + 1;
            $ramoAtividades->insert(null, [
                    'codigo' => $codigoRamoAtividadeMax,
                    'nome' => $_POST['nomeRamoAtividade'],
                    'data_cad' => date('Y-m-d H:i:s'),
                ]
            );

            $url = $this->getEstadoUrl('/ramoAtividade/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro cadastrado com sucesso!")->redirect($url)->toastShow();
            exit;

        }
        catch (PDOException $e)
        {
            $ramoAtividades->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $ramoAtividades->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function ajaxEditar()
    {
        $codigo = $_POST['codigoParametro'];
        $ramoAtividade = new ramoAtividadeGestorModel();

        $wherePadrao = "ramoAtividade.codigo = {$codigo}";
        $ramoAtividadeResultado = $ramoAtividade->getRamoAtividade(null, null, null, null, $wherePadrao, null, null, null)[0];
        echo json_encode($ramoAtividadeResultado);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $codigoRamoAtividade = $_POST['idRamoAtividade'];

        if (empty($_POST['nomeRamoAtividade']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 2000)->camposErros(['nome',])->toastShow();
            exit;
        }

        try
        {

            $ramoAtividade = new ramoAtividadeGestorModel();
            $ramoAtividade->update(null, [
                'nome' => $_POST['nomeRamoAtividade'],
                'data_alt' => date('Y-m-d H:i:s'),
            ], "codigo = " . $codigoRamoAtividade);

            $url = $this->getEstadoUrl('/ramoAtividade/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro editado com sucesso!")->redirect($url)->toastShow();
            exit;

        }
        catch (PDOException $e)
        {
            $ramoAtividade->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $ramoAtividade->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $ver = new verificaModel();
        $codigoRamoAtividade = $this->getParam('codigo');
        $verificaRamoAtividadeProspect = $ver->DadosVerifica('prospect', 'codigo_ramo_atividade = ' . $codigoRamoAtividade);

        if ($verificaRamoAtividadeProspect)
        {
            echo $gestorsession->toastErro('Erro', 'Esse Ramo de Atividade está atribuido em Prospect', 5000)->toastShow();
            exit;
        }

        try
        {

            $ramoAtividade = new ramoAtividadeGestorModel();
            $ramoAtividade->delete("codigo = " . $codigoRamoAtividade);

            $url = $this->getEstadoUrl('/ramoAtividade/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Registro excluido com sucesso!")->redirect($url)->toastShow();

        }
        catch (PDOException $e)
        {
            $ramoAtividade->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $ramoAtividade->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }
}