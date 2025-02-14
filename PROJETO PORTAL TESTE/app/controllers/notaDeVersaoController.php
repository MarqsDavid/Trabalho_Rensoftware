<?php

class notaDeVersao extends Controller
{
    public function index_Action()
    {
        $filtroNota = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $dados['ano'] = $this->listaAnoFiltro(999, 'desc', 2019);
        $dados['mes'] = $this->retornaMesFiltro();

        $anoAtual = date('Y');

        if ($filtroNota == null) {
            $where = "gp_itemNotaVersao.codigo > 0 AND YEAR(gp_itemNotaVersao.data_cadastro) = " . $anoAtual;
        } else {
            $where = "gp_itemNotaVersao.codigo > 0 ";
        }
    
        if ($filtroNota != null && $filtroNota['notaVersao'] != "") {
            $where .= " AND texto_sem_formatacao like '%{$filtroNota['titulo']}%' AND year(gp_itemNotaVersao.data_cadastro) = '{$filtroNota['ano']}' and gp_itemNotaVersao.Id_nota_versao = '{$filtroNota['notaVersao']}'";
        } elseif ($filtroNota != null && $filtroNota['ano'] == "" && $filtroNota['notaVersao'] == "") {
            $where .= " AND texto_sem_formatacao like '%{$filtroNota['titulo']}%'";
        }
    
        if ($filtroNota == null || $filtroNota['ano'] == "") {
            $where .= " AND (texto_sem_formatacao like '%{$filtroNota['titulo']}%' or gp_itemNotaVersao.titulo like '%{$filtroNota['titulo']}%') ";
        } else {
            $where .= " AND texto_sem_formatacao like '%{$filtroNota['titulo']}%' AND year(gp_itemNotaVersao.data_cadastro) = '{$filtroNota['ano']}' ";
        }
        
         $notaDeVersaoModel = new notaItemDeVersaoModel();
         $dados['listagem'] = $notaDeVersaoModel->listaItensNotaBuscar(null, null, null, null, $where, null, 'Id_nota_versao desc', '40');

        $this->view('notaDeVersao/inicial', $dados);
    }

  
    public function mostrarItensDeNotaDeVersao() // master detelhes de notas de veresão aqui messe  método
    {
        $codigo = $this->descriptografaParametro($this->getParam('item'));
        $notaItemDeVersaoModel = new notaItemDeVersaoModel();

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($this->auth->userData('email'), 'VISIALIZAÇÃO DO DETALHE DO ITEM', $acao = 'CÓDIGO DO ITEM DA NOTA DE VERSÃO: ' . $this->descriptografaParametro($this->getParam('item')));

        $where = "gp_itemNotaVersao.codigo > 0 and gp_itemNotaVersao.codigo = {$codigo}";
        $dados['buscaFiltro'] = $notaItemDeVersaoModel->listaItemNotaBuscar(null, null, null, null, $where, "GROUP BY gp_itemNotaVersao.codigo", null, null);
        
        $anexoImagemNotaItemDeVersaoModel = new anexoImagemNotaItemDeVersaoModel();
        $dados["listaImagem"] = $anexoImagemNotaItemDeVersaoModel->read(null, ["titulo" => "", "link_imagem" => ""], "anexoImagemNotaItemDeVersao", null, "codigo_itemNotaVersao = {$codigo}");

        $this->view('notaDeVersao/masterDetalhesItens', $dados);
    }

 
    public function retornaNotaVersao()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        
        if ($filtro['ano'] == '') {
            $where = "codigo > 0 and status = 1";
        } else {
            $where = "codigo > 0 and year(data_publicacao) = '{$filtro['ano']}' and status = 1";
        }
    
        $notaDeVersaoModel = new notaDeVersaoModel();
        $listar = $notaDeVersaoModel->listaEditar(null,['codigo' => '', 'titulo as nome' => '','data_publicacao as data' => ''],null,null,$where,null,'codigo desc',null);
    
        // Adicionando texto fixo "Nota de Versão - " ao campo 'nome' de cada item da lista
        foreach ($listar as &$item) {
            if (isset($item['data'])) {
                $data = new DateTime($item['data']);
                $item['nome'] = 'Nota de Versão - ' . $data->format('d/m/Y');
            }
        }
        // Adicionando o item 'Todos' com o texto fixo
        $todos = array('codigo' => '', 'nome' => 'Todos');
        array_unshift($listar, $todos);
    
        echo json_encode($listar);
    }



}
