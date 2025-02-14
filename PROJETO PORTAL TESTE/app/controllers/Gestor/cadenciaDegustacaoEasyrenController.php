<?php

class leadDemostracao extends Controller
{

    public function index_Action()
    {

        // $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        // $gestorleadDemo = new leadDemostracaoModel();

        // if (!empty($filtro["nome"])) {

        //     $nome = $filtro['nome'];
        //     $whereF[] = "(leadsClientesDemo.nome like '%{$nome}%' OR leadsClientesDemo.email like '%{$nome}%' )";
        // }

        // if (empty($filtro)) {

        //     $filtro = [
        //         "acessoEasyren" => 1
        //     ];
        // }

        // if (isset($filtro["acessoEasyren"])) {
        //     if ($filtro["acessoEasyren"] == 1) {
        //         $whereF[] = "leadsClientesDemo.ambienteCriado = 1";
        //     } else if ($filtro["acessoEasyren"] == 0) {
        //         $whereF[] = "leadsClientesDemo.ambienteCriado = 0";
        //     }
        // }

        // $whereF = implode(" AND ", $whereF);
        // $columns = [
        //     "leadsClientesDemo.*" => "",

        // ];

        // $dados['lista'] = $gestorleadDemo->readPaginate(null, $columns, null, null, $whereF, null, "leadsClientesDemo.codigo DESC", 25);
        
        // $this->view('Gestor/leadDemostracao/index', $dados);
        $this->view('Gestor/leadDemostracao/index', 'teste');
    }



    public function editar()
    {
        $codigo = $this->GetParam("codigo");
        $leadDemoModel = new leadDemostracaoModel();
        $where = "leadsClientesDemo.codigo = {$codigo}";
        $columns = [
            "leadsClientesDemo.*" => ""
        ];
        $dados['leadDemo'] = $leadDemoModel->read(null, $columns, null, null, $where, null, null, 1)[0];

        $this->view('Gestor/leadDemostracao/editar', $dados);
    }

    public function update()
    {
        $gestorSession = new GestorSession();

        if (!$this->VerificaActionGestor(50)) {
            echo $gestorSession->toastErro("Atenção", "Você não tem permissão para ação", 4000)->toastShow();
            exit();
        }

        $listaValidarFormulario = [
            'nome' => 'nome',
            'cnpjCpf' => 'cnpjCpf',
            'email' => 'email',
            'telefone' => 'telefone'
        ];
        validarFormularioHelper::validarFormulario($listaValidarFormulario);

        if (validarFormularioHelper::temErroFormulario()) {
            $validacao = validarFormularioHelper::getValidacao();
            echo $gestorSession->toastErro('Atenção', implode("<br/>", $validacao["mensagens"]), 8000)
                ->camposErros($validacao["camposComError"])
                ->toastShow();
            exit();
        }

        $codigo = $this->GetParam("codigo");


        $dados = [
            "nome" => $_POST["nome"],
            "email" => $_POST["email"],
            "cnpjCpf" => $_POST["cnpjCpf"],
            "telefone" => $_POST["telefone"],
            "senha" => $_POST["senha"],
            "tipoPessoa" => $_POST["tipoPessoa"],
            "ambienteCriado" => $_POST["ambienteCriado"],
            "observacao" => $_POST["observacao"],
            "data_update" => date("Y-m-d H:i:s")

        ];

        try {
            $leadDemoModel = new leadDemostracaoModel();
            $leadDemoModel->update(NULL, $dados, "codigo = {$codigo}");

            $url = $this->getEstadoUrl('/leadDemostracao/index_action');
            echo $gestorSession->toastSucesso('Sucesso', "Registro atualizado com sucesso!")
                ->redirect($url)
                ->toastShow();
        } catch (PDOException $e) {
            echo $gestorSession->toastErro('Erro', 'Falha ao atualizar registro.', 4000)->toastShow();
            exit();
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigo = $this->GetParam('codigo');

        try {
            $leadDemoModel = new leadDemostracaoModel();
            $leadDemoModel->delete("codigo = {$codigo}");
            $location = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', 'Registro excluido com sucesso')
                ->redirect($location)
                ->toastShow();
        } catch (PDOException $e) {
            echo $gestorsession->toastErro('Erro', 'Falha ao deletar registro.', 4000)->toastShow();
            exit();
        }
    }

    
}