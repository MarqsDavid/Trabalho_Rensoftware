<?php

class treinamento extends Controller
{
    /**
     * Carregando lista de vídeos para exibição de treinamento.
     */
    public function index_Action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = " status <> 2 ";

        if (!empty($filtro['descricao']))
        {
            if (is_numeric($filtro['descricao']))
            {
                $where .= " and codigo = {$filtro['descricao']} ";
            }
            else
            {
                $where .= " and descricao like '%{$filtro['descricao']}%' ";
            }
        }

        $videos = new videosGestorModel();
        $dados['videos'] = $videos->consulta($where);
        $dados['url_base_imagem'] = model::configuracao()['bucketAction']['urlS3'] . '' . model::configuracao()['bucketAction']['videosTreinamento'] . '/';

        $this->view('treinamento/index', $dados);
    }
}
