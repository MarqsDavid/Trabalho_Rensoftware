<?php

class leadEvento extends Controller
{  

    public function index_Action()
    {


        $conversao = new conversaoHelper();
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $gestorleadEvento = new leadEventoModel();
        $dados['eventos'] = $gestorleadEvento->read(null, ["NomeEvento as nome" => ""], null, null, null, "GROUP BY NomeEvento", "NomeEvento ASC");
        $where = "LeadsClientesEventos.ID > 0";

        if (! empty($filtro["nome"])) {
            $cnpjOuCodigo = $conversao->soNumero($filtro['nome']);

            if ($cnpjOuCodigo) {
                if (strlen($cnpjOuCodigo) >= 11) {
                    $where = "(LIMPA_CPF_CNPJ(LeadsClientesEventos.Cnpj) = '{$cnpjOuCodigo}' OR LIMPA_CPF_CNPJ(LeadsClientesEventos.CpfResponsavel) = '{$cnpjOuCodigo}')";
                } else {
                    $where = "LeadsClientesEventos.ID = {$cnpjOuCodigo}";
                }
            } else {
                $nome = $filtro['nome'];
                $where = "(LeadsClientesEventos.NomeFantasia like '%{$nome}%' OR LeadsClientesEventos.RazaoSocial like '%{$nome}%' OR LeadsClientesEventos.NomeResponsavel like '%{$nome}%')";
            }
        }

        if (isset($filtro["acessoEasyren"])) {
            if ($filtro["acessoEasyren"] == 1) {
                $where .= " AND LeadsClientesEventos.SenhaInicialEasyren IS NOT NULL";
            } else {
                $where .= " AND LeadsClientesEventos.SenhaInicialEasyren IS NULL";
            }
        } else {
            $where .= " AND LeadsClientesEventos.SenhaInicialEasyren IS NULL";
        }

        // if (empty($filtro["evento"])) {
        //     $filtro["evento"] = 'EXPOARA 2023';
        // }
        
        if (!empty($filtro["evento"])) {
            $where .= " AND LeadsClientesEventos.NomeEvento = '" . $filtro["evento"] ."'";
        } else {
            $where .= " AND LeadsClientesEventos.NomeEvento = '" . $dados['eventos'][0]["nome"] ."'";
        }



        $join = '
            LEFT JOIN cidade ON cidade.codigo = LeadsClientesEventos.IDCidade
            LEFT JOIN uf ON uf.codigo = cidade.codigo_uf
        ';
        $columns = [
            "LeadsClientesEventos.*" => "",
            "cidade.nome as cidadeNome" => "",
            "uf.sigla as estadoSigla" => ""
        ];

        $dados['lista'] = $gestorleadEvento->readPaginate(null, $columns, null, $join, $where, null, null, 25);
        $dados['eventos'] = $gestorleadEvento->read(null, ["NomeEvento as nome" => ""], null, null, null, "GROUP BY NomeEvento", "NomeEvento ASC");

        $this->view('Gestor/leadEvento/index', $dados);
    }

    public function novo()
    {
        $this->view('Gestor/leadEvento/novo');
    }

    public function importar()
    {
        $leadEventoModel = new leadEventoModel();
        $resultado = $leadEventoModel->importarEmpresas();

        $msg = $this->messageConfirmacaoImportacao(count($resultado));

        $gestorsession = new GestorSession();
        echo $gestorsession->toastSucesso('Sucesso', $msg)->toastShow();

        header("Location: " . $this->getEstadoUrl('/leadEvento/index_action'));
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();
        $listaValidarFormulario = [
            'NomeFantasia' => 'Nome fantasia',
            'NomeResponsavel' => 'Nome do responsável',
            'TelefoneFixoResponsavel' => 'Telefone do responsável'
        ];
        validarFormularioHelper::validarFormulario($listaValidarFormulario);

        if (validarFormularioHelper::temErroFormulario()) {
            $validacao = validarFormularioHelper::getValidacao();
            echo $gestorsession->toastErro('Atenção', implode("<br/>", $validacao["mensagens"]), 8000)
                ->camposErros($validacao["camposComError"])
                ->toastShow();
            exit();
        }

        $dados = $_POST;
        $leadEventoModel = new leadEventoModel();

        if ($leadEventoModel->salvar($dados)) {
            $url = $this->getEstadoUrl('/leadEvento/index_action');
            echo $gestorsession->toastSucesso('Sucesso', "Registro cadastrado com sucesso!")
                ->redirect($url)
                ->toastShow();
            exit();
        }

        $msg = "Falha ao gravar registro.<br>" . $leadEventoModel->msgRetorno;
        echo $gestorsession->toastErro('Erro', $msg, 8000)->toastShow();
        exit();
    }

    public function editar()
    {
        $codigo = $this->GetParam("codigo");
        $leadEventoModel = new leadEventoModel();
        $where = "LeadsClientesEventos.ID = {$codigo}";
        $join = "
            LEFT JOIN cidade ON cidade.codigo = LeadsClientesEventos.IDCidade
            LEFT JOIN uf ON uf.codigo = cidade.codigo_uf
            LEFT JOIN cidade as cidadeResponsavel ON cidadeResponsavel.codigo = LeadsClientesEventos.IDCidade
            LEFT JOIN uf as ufResponsavel ON ufResponsavel.codigo = cidadeResponsavel.codigo_uf
         ";
        $columns = [
            "LeadsClientesEventos.*" => "",
            "cidade.codigo as cidadeCodigo" => "",
            "uf.codigo as estadoCodigo" => "",
            "cidadeResponsavel.codigo as cidadeResponsavelCodigo" => "",
            "ufResponsavel.codigo as estadoResponsavelCodigo" => ""
        ];

        $dados['leadEvento'] = $leadEventoModel->read(null, $columns, null, $join, $where, null, null, 1)[0];
        $this->view('Gestor/leadEvento/editar', $dados);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $listaValidarFormulario = [
            'NomeFantasia' => 'Nome fantasia',
            'NomeResponsavel' => 'Nome do responsável',
            'TelefoneFixoResponsavel' => 'Telefone do responsável'
        ];
        validarFormularioHelper::validarFormulario($listaValidarFormulario);

        if (validarFormularioHelper::temErroFormulario()) {
            $validacao = validarFormularioHelper::getValidacao();
            echo $gestorsession->toastErro('Atenção', implode("<br/>", $validacao["mensagens"]), 8000)
                ->camposErros($validacao["camposComError"])
                ->toastShow();
            exit();
        }

        $codigo = $this->GetParam("codigo");
        $dados = $_POST;
        leadEventoModel::validaIsecaoIEArray($dados);

        try {
            $leadEventoModel = new leadEventoModel();
            $leadEventoModel->update(NULL, $dados, "ID = {$codigo}");

            $url = $this->getEstadoUrl('/leadEvento/index_action');
            echo $gestorsession->toastSucesso('Sucesso', "Registro atualizado com sucesso!")
                ->redirect($url)
                ->toastShow();
        } catch (PDOException $e) {
            echo $gestorsession->toastErro('Erro', 'Falha ao atualizar registro.', 4000)->toastShow();
            exit();
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigo = $this->GetParam('codigo');

        try {
            $leadEventoModel = new leadEventoModel();
            $leadEventoModel->delete("ID = {$codigo}");
            $location = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', 'Registro excluido com sucesso')
                ->redirect($location)
                ->toastShow();
        } catch (PDOException $e) {
            echo $gestorsession->toastErro('Erro', 'Falha ao deletar registro.', 4000)->toastShow();
            exit();
        }
    }

    public function criarAmbienteEasyren()
    {
        $gestorsession = new GestorSession();
        $leadEventoModel = new leadEventoModel();
        $dados["codigo"] = $this->GetParam("codigo");
        $msg = "Falha ao criar loja na plataforma EasyRen.";

        try {
            if (!$leadEventoModel->criarAmbienteEasyRen($dados)) {
                if (! empty($leadEventoModel->msgRetorno)) {
                    $msg .= "<br>" . $leadEventoModel->msgRetorno;
                }

                echo $gestorsession->toastErro('Erro', $msg, 4000)->toastShow();
                exit();
            }

            echo $gestorsession->toastSucesso('Sucesso', 'Loja criada com sucesso')->toastShow();
        } catch (PDOException $e) {
            if (! empty($leadEventoModel->msgRetorno)) {
                $msg .= "<br>" . $leadEventoModel->msgRetorno;
            }

            echo $gestorsession->toastErro('Erro', $msg, 8000)->toastShow();
            exit();
        }
    }

    private function messageConfirmacaoImportacao($totalRegistrosImportados)
    {
        $msg = "Importação realizada com sucesso!";

        if ($totalRegistrosImportados == 0) {
            $msg = "Importação realizada, porém nenhum registro novo encontrado para sincronizar!";
        } else if ($totalRegistrosImportados >= 1) {
            $msg = "Importação realizada, {$totalRegistrosImportados} registros novos sincronizados!";
        }

        return $msg;
    }
}
