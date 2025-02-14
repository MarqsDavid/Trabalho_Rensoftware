<?php

class gerenciaPagina extends Controller
{

    public function index_Action()
    {
        $this->VerificaAcao(1);

        $paginas = new paginaModel();
        $listaPagina = $paginas->consultaPaginaWebApp(null, null, null, null, null, null, 'nome ASC', null);
        $dados['listaPagina'] = $listaPagina;

        $appWeb = new aplicacaoWebModel();
        $listaApp = $appWeb->consultaAplicacaoWeb(null, null, null, null, null, null, 'codigo ASC', null);
        $dados['listaAppWeb'] = $listaApp;

        $this->view('datapagina', $dados);
    }

    public function gravar()
    {
        if ($this->VerificaAcao(2) == true)
        {

            $ver = new verificaModel();
            $res = $ver->DadosVerifica('pagina', 'url=' . '"' . $_POST['url'] . '"');
            if ($res == TRUE)
            {

                header("Location: /gerenciaPagina/index/" . date('Y') . "/8/ac/2/msg/Já existe uma página com essa URL!/status/0");
                exit;

            }
            else
            {

                $db = new paginaModel();
                $db->insert(null, array(
                    "codigo_visualizacao" => ($_POST['local']),
                    "nome" => ($_POST['nome']),
                    "url" => ($_POST['url']),
                    "icone" => ($_POST['icone']),
                    "tipo_link" => ($_POST['tipo_link']),
                    "target" => ($_POST['target']),
                    "status" => 1,
                    "codigo_sistema_web" => 1
                ));

                $listaUltimaPagina = $db->consultaPagina(null, null, null, null, null, null, 'codigo DESC', '1');
                foreach ($listaUltimaPagina as $codigoPagina)
                {
                    $codigoNova = $codigoPagina['codigo'];
                }

                $db = new permissoesPaginaModel();
                $db->insert(null, array(
                    "codigo_usuario" => $this->auth->userData('codigo'),
                    "codigo_pagina" => $codigoNova
                ));

                header("Location: /gerenciaPagina/index/" . date('Y') . "/8/ac/2/msg/Cadastro efetuado com sucesso!/submsg/as alterações terão efeito na próxima vez que você entrar no sistema/status/1");

            }

        }
    }

    public function alterar()
    {
        if ($this->VerificaAcao(3) == true)
        {

            $db = new paginaModel();
            $db->update(null, array(
                "codigo_visualizacao" => ($_POST['local']),
                "nome" => ($_POST['nome']),
                "url" => ($_POST['url']),
                "icone" => ($_POST['icone']),
                "tipo_link" => ($_POST['tipo_link']),
                "target" => ($_POST['target']),
                "codigo_sistema_web" => ($_POST['app'])
            ),
                "codigo=" . $this->getParam('codPagina'));

            header("Location: /gerenciaPagina/index/" . date('Y') . "/8/ac/3/msg/Alteração efetuada com sucesso!/submsg/as alterações terão efeito na próxima vez que você entrar no sistema/status/1");

        }
    }

    public function atualizaStatus()
    {
        if ($this->VerificaAcao(2) == true)
        {

            $db = new paginaModel();
            $db->update(null, array(
                "status" => $this->getParam('status')
            ),
                "codigo=" . $this->getParam('codPagina'));

            header("Location: /gerenciaPagina/index/" . date('Y') . "/8/ac/3/msg/Alteração efetuada com sucesso!/submsg/as alterações terão efeito na próxima vez que você entrar no sistema/status/1");
        }
    }


}