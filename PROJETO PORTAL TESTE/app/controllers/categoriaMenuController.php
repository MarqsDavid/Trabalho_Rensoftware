<?php

class categoriaMenu extends Controller
{
    public function index_Action()
    {
        $categoriaMenu = new categoriaMenuModel();
        $listaCategoriaMenu = $categoriaMenu->consultaCategoriaMenu(null, null, null, null, null, null, null, null);
        $dados['listaCategoriaMenu'] = $listaCategoriaMenu;

        $this->view('dataCategoriaMenu', $dados);
    }

    public function gravar()
    {
        $this->VerificaAcao(2);

        if ($_POST['nome'] == "")
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo nome",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => false,
                "btnClose" => true
            );

            echo(json_encode($result));
            exit;
        }
        else
        {
            $db = new categoriaMenuModel();
            $db->insert(null, array(
                "data_cad" => $this->DataHora(),
                "nome" => ($_POST['nome']),
                "cor" => ($_POST['corhex']),
                "status" => 1

            ));

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVA CATEGORIA: ' . $_POST['nome']);

            $result = array(
                "tipo" => 1,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Cadastro efetuada com sucesso",
                "desktop" => false,
                "tipoMsg" => "success",
                "icone" => false,
                "ocultarAuto" => false,
                "tempoDuracao" => false,
                "redirecionamento" => false,
                "btnClose" => false
            );

            echo(json_encode($result));
        }
    }

    public function editar()
    {
        $this->VerificaAcao(1);

        $categoriaMenu = new categoriaMenuModel();
        $listaCategoriaMenu = $categoriaMenu->consultaCategoriaMenu(null, null, null, null, "categoriaMenu.codigo = {$this->GetParam("cod")}", null, null, null);
        $dados['listaCategoriaMenu'] = $listaCategoriaMenu;

        $categoriaPagina = new relCategoriaPaginaModel();
        $listaCategoriaPagina = $categoriaPagina->consultaRelCategoriaPagina(null, null, null, null, "relCategoriaPagina.codigo_pai = {$this->GetParam("cod")}", null, null, null);

        foreach ($listaCategoriaPagina as $listaCP)
        {
            $paginasV[] = $listaCP['codigo_pagina'];
        }

        $paginas = new paginaModel();

        $listaPaginasAll = $paginas->consultaPaginaWebApp(null, null, null, null, null, null, 'nome ASC', null);
        $listaPaginasVinculada = $paginas->consultaPaginaVinculadaCat(null, null, null, null, "relCategoriaPagina.codigo_pai = {$this->GetParam("cod")}", null, null, null);

        foreach ($listaPaginasAll as $valorP)
        {
            if (!in_array($valorP["codigo"], $paginasV) && $valorP["codigo_visualizacao"] == 4)
            {
                $listaPaginasNVinculada[] = $valorP;
            }
        }


        $dados['listaPaginasVinculada'] = $listaPaginasVinculada;
        $dados['listaPaginasNVinculada'] = $listaPaginasNVinculada;

        $this->view('categoriaMenuAlt', $dados);
    }

    public function alterar()
    {
        $this->VerificaAcao(3);

        if ($_POST['nome'] == "")
        {
            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Alerta",
                "descricao" => "Preencha o campo nome",
                "desktop" => false,
                "tipoMsg" => "error",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => false,
                "btnClose" => true
            );

            echo(json_encode($result));
            exit;
        }
        else
        {
            $db = new categoriaMenuModel();
            $db->update(
                null,
                array(
                    "data_alt" => $this->DataHora(),
                    "nome" => ($_POST['nome']),
                    "cor" => ($_POST['corhex'])
                ),
                "codigo = {$this->getParam("cod")}"
            );

            $dbC = new relCategoriaPaginaModel();
            $dbC->delete("codigo_pai = {$this->GetParam("cod")}");

            foreach ($_POST["paginasVinculada"] as $valorP)
            {
                $dbC->insert(
                    null,
                    array(
                        "data_cad" => $this->DataHora(),
                        "codigo_pai" => $this->GetParam("cod"),
                        "codigo_pagina" => $valorP,
                        "divisor" => 0,
                        "status" => 1
                    )
                );
            }

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = "ALTERAÇÃO", $acao = "ALTEROU A CATEGORIA: {$this->getParam("cod")}");

            $result = array(
                "tipo" => 2,
                "modal" => false,
                "titulo" => "Alerta",
                "descricao" => "Alteração efetuada com sucesso!",
                "desktop" => false,
                "tipoMsg" => "success",
                "icone" => false,
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => false,
                "btnClose" => true
            );

            echo(json_encode($result));
        }
    }

    public function atualizaStatus()
    {
        $this->VerificaAcao(3);

        $db = new categoriaMenuModel();
        $db->update(
            null,
            array(
                "data_alt" => $this->DataHora(),
                "status" => $this->getParam('status')
            ),
            "codigo = {$this->getParam("cod")}"
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU A CATEGORIA: ' . $this->getParam('cod'));

        $result = array(
            "tipo" => 3,
            "modal" => true,
            "titulo" => "Alerta",
            "descricao" => "Alteração efetuada com sucesso!",
            "desktop" => false,
            "tipoMsg" => "success",
            "icone" => false,
            "ocultarAuto" => false,
            "tempoDuracao" => 3000,
            "redirecionamento" => false,
            "btnClose" => true
        );

        echo(json_encode($result));
    }
}
