<?php

class principal extends Controller
{
    public function index_Action()
    {   

        if ($this->auth->userData('status') == 3)
        {
            $usuario = new usuarioModel();
            $listaUsuario = $usuario->consultaUsuario(null, null, null, null, 'funcionario.codigo=' . $this->auth->userData('codigo_funcionario'), null, null, 1);
            $dados['listaUsuario'] = $listaUsuario;

            $estado = new estadoModel();
            $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
            $dados['listaEstado'] = $listaEstado;

            $this->view('perfilUsuarioAlt', $dados);
        }
        else
        {
            //se o usuário for do tipo MASTER visualiza tudo.
            if ($this->auth->userData('tipo_usuario') > 2)
            {
                $where = ' and permissaoNoticia.codigoGrupo =' . $_SESSION['userData']['tipo_usuario'];

            }
         

            $db = new noticiaModel();
            $listaNoticiaPrivado = $db->consultaNoticiaPrivado(null, null, null, null, 'noticia.status != 2 and noticia.publica = 1' . $where, null, 6, "noticia.codigo DESC");
            $listaNoticiaPublico = $db->consultaNoticiaPublica(null, null, null, null, 'status != 0 and noticia.status != 2 and noticia.publica = 0', null, 10, "noticia.codigo DESC");

            //$dados['listaTodas'] = array_merge($listaNoticiaPrivado, $listaNoticiaPublico);

            if (count($listaNoticiaPrivado) > 0)
            {   
                
             //$todos = array_merge( $listaNoticiaPrivado, $listaNoticiaPublico);
            $listaNoticias = array_merge($listaNoticiaPrivado, $listaNoticiaPublico);
            // Define a função de comparação para ordenar por data_cad em ordem decrescente
            function compararPorDataCadastro($a, $b) {
                return strtotime($b['data_cad']) - strtotime($a['data_cad']);
            }
            // Ordena o array combinado usando a função de comparação
            usort($listaNoticias, 'compararPorDataCadastro');

            $dados['listaTodas'] = $listaNoticias;

            // $dados['listaNoticia'] = $listaNoticiaPrivado;
            }
            else
            {
                $dados['listaTodas'] = $listaNoticiaPublico;
            }

            $this->view('principal', $dados);
        }
    }

    public function addPaginaAtalho()
    {
        if ($this->getParam('pag') != '')
        {
            $pagina = $this->getParam('pag');
            $usuario = $this->auth->userData('codigo');

            $verifica = new verificaModel();
            $paginaJaExiste = $verifica->DadosVerifica('atalhoMenuUsuario', "codigo_usuario = {$usuario} and codigo_pagina = {$pagina}");

            if ($paginaJaExiste != true)
            {
                $atalho = new atalhoMenuUsuarioModel();
                $atalho->insert(
                    null,
                    ['codigo_pagina' => $pagina,
                        'codigo_usuario' => $usuario
                    ]
                );

                //consulta atalhos
                $atalhosMenu = new atalhoMenuUsuarioModel();
                $novoAtalho = $atalhosMenu->consultaAtalhos(null, null, null, null, "atalhoMenuUsuario.codigo_pagina = ({$pagina}) and atalhoMenuUsuario.codigo_usuario = $usuario", null, null, null);
                array_push($_SESSION['atalhosUsuarioMenu'], $novoAtalho[0]);
            }
        }

        $url = $_SERVER['HTTP_REFERER'];
        header("Location: " . $url);
    }

    public function removePaginaAtalho()
    {
        $pagina = $this->getParam('pag');
        $usuario = $this->auth->userData('codigo');

        $atalhosMenu = new atalhoMenuUsuarioModel();
        $atalhosMenu->delete("atalhoMenuUsuario.codigo_pagina = ({$pagina}) and atalhoMenuUsuario.codigo_usuario = $usuario");

        //remove o atalho da sessao de atalhos
        foreach ($_SESSION['atalhosUsuarioMenu'] as $key => $atalho)
        {
            if ($atalho['codigo'] == $pagina && $atalho['codigo_usuario'] == $usuario)
            {
                unset($_SESSION['atalhosUsuarioMenu'][$key]);
            }
        }

        $url = $_SERVER['HTTP_REFERER'];
        header("Location: " . $url);
    }

    public function getDadosMeta()
    {
        if ($_SESSION['dataEntidade'][0]['tipo_entidade'] == 1 && $this->verificaAction(69) == true)
        {
            $codigoUnidade = $_SESSION['dataEntidade'][0]['codigoEntidade'];

            $meta = new metaVendaModel();
            $listaGraficoMetaVendas = $meta->graficoMetaVendas(null, null, null, null, 'codigo_unidade =' . $codigoUnidade, null, 'codigo desc', 1)[0];
            $percentualCumprido = ($listaGraficoMetaVendas['vendas_realizadas'] / $listaGraficoMetaVendas['meta_mensalidade']) * 100;
            $percentualCumprido = number_format($percentualCumprido, 0, '', '');

            $listaMesaMes = $meta->graficoMesAmes(null, null, null, null, 'mt.codigo_unidade =' . $codigoUnidade, null, 'mt.codigo desc', 3);
            $graficoMensal['meta'] = $listaMesaMes[0]['meta_mensalidade'] / count($listaMesaMes);
            $graficoMensal['meses'] = array_column($listaMesaMes, 'mes_pedido');
            $graficoMensal['vendas'] = array_column($listaMesaMes, 'vendas_realizadas');

            $conversao = new conversaoHelper();
            foreach ($graficoMensal['meses'] as $key => $val)
            {
                $graficoMensal['meses'][$key] = $conversao->Mes($val);
            }

            echo json_encode(['percentualAlcancado' => intval($percentualCumprido), 'graficoMensal' => $graficoMensal]);
        }
    }
}
